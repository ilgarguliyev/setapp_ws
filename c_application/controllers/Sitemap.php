<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Sitemap extends MY_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Module_model');
    }

    public function index(){
        while(ob_get_level() > 0){
            ob_end_clean();
        }
        if(function_exists('header_remove')){
            header_remove('Content-Type');
            header_remove('X-Powered-By');
        }
        header('Content-Type: application/xml; charset=utf-8');
        header('Cache-Control: public, max-age=3600');

        $languages = $this->Crud_model->getAllActiveLanguage();

        $codes = array();
        $defaultCode = '';
        foreach($languages as $l){
            $codes[] = $l['code'];
            if($l['default'] == 1) $defaultCode = $l['code'];
        }
        if($defaultCode === '' && !empty($codes)){
            $defaultCode = $codes[0];
        }

        $modules       = $this->Module_model->getAll();
        $slugsPerLang  = $this->Module_model->getAllSlugsPerLanguage();

        // Static paths: path => [priority, changefreq]
        $staticPaths = array(
            ''                => array('1.0', 'weekly'),
            'modules'         => array('0.9', 'weekly'),
            'solutions'       => array('0.8', 'monthly'),
            'about'           => array('0.7', 'monthly'),
            'faq'             => array('0.6', 'monthly'),
            'contact'         => array('0.7', 'yearly'),
            'terms_condition' => array('0.4', 'yearly'),
            'privacy_policy'  => array('0.4', 'yearly'),
        );

        // Use application mtime as fallback lastmod (closer to real freshness than now())
        $appMtime = @filemtime(APPPATH);
        $defaultLastmod = date('c', $appMtime ?: time());

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<?xml-stylesheet type="text/xsl" href="'.base_url('sitemap.xsl').'"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" '
              . 'xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";

        foreach($staticPaths as $path => $meta){
            list($priority, $changefreq) = $meta;
            foreach($codes as $code){
                $xml .= $this->buildUrl($code, $defaultCode, $codes, array_fill_keys($codes, $path), $defaultLastmod, $priority, $changefreq);
            }
        }

        // Dynamic: modules — per language slug (hreflang-accurate)
        if(!empty($modules)){
            foreach($modules as $mod){
                if(empty($mod['id'])) continue;
                $perLang = isset($slugsPerLang[$mod['id']]) ? $slugsPerLang[$mod['id']] : array();
                if(empty($perLang)) continue;

                $pathsByLang = array();
                foreach($codes as $c){
                    if(!empty($perLang[$c])) $pathsByLang[$c] = 'modules/'.$perLang[$c];
                }
                if(empty($pathsByLang)) continue;

                foreach($codes as $code){
                    if(!isset($pathsByLang[$code])) continue;
                    $xml .= $this->buildUrl($code, $defaultCode, $codes, $pathsByLang, $defaultLastmod, '0.7', 'monthly');
                }
            }
        }

        $xml .= '</urlset>';

        echo $xml;
        exit;
    }

    /**
     * $pathsByLang: array<code,path> — same path for all codes for static URLs,
     * or per-code paths for URLs with language-specific slugs.
     */
    private function buildUrl($code, $defaultCode, $codes, $pathsByLang, $lastmod, $priority, $changefreq){
        $path = isset($pathsByLang[$code]) ? $pathsByLang[$code] : '';
        $loc  = $this->urlFor($code, $defaultCode, $path);

        $out  = '  <url>'."\n";
        $out .= '    <loc>'.htmlspecialchars($loc, ENT_XML1).'</loc>'."\n";
        $out .= '    <lastmod>'.$lastmod.'</lastmod>'."\n";
        $out .= '    <changefreq>'.$changefreq.'</changefreq>'."\n";
        $out .= '    <priority>'.$priority.'</priority>'."\n";
        foreach($codes as $alt){
            if(!isset($pathsByLang[$alt])) continue;
            $altLoc = $this->urlFor($alt, $defaultCode, $pathsByLang[$alt]);
            $out .= '    <xhtml:link rel="alternate" hreflang="'.$alt.'" href="'
                  . htmlspecialchars($altLoc, ENT_XML1).'" />'."\n";
        }
        if(isset($pathsByLang[$defaultCode])){
            $out .= '    <xhtml:link rel="alternate" hreflang="x-default" href="'
                  . htmlspecialchars($this->urlFor($defaultCode, $defaultCode, $pathsByLang[$defaultCode]), ENT_XML1).'" />'."\n";
        }
        $out .= '  </url>'."\n";

        return $out;
    }

    private function urlFor($code, $defaultCode, $path){
        $prefix = ($code === $defaultCode) ? '' : $code;
        $parts  = array();
        if($prefix !== '') $parts[] = $prefix;
        if($path   !== '') $parts[] = $path;
        return base_url(implode('/', $parts));
    }

}
