<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Modules extends MY_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Module_model');
    }

    public function index(){
        $data['page'] = $this->Crud_model->getPage('modules');
        if(!$data['page'])
            $data['page'] = array('meta_title' => 'Modules', 'meta_description' => '');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title']   = $data['page']['meta_title'].' | '.$data['setting']['name'];
        $data['modules'] = $this->Module_model->getAll();
        loadFrontEnd('modules/index', $data);
    }

    public function single($slug = ''){
        $module = $this->Module_model->getBySlug($slug);
        if(!$module)
            show_404();

        $data['page'] = array(
            'meta_title'       => !empty($module['meta_title'])       ? $module['meta_title']       : $module['name'],
            'meta_description' => !empty($module['meta_description']) ? $module['meta_description'] : $module['description'],
        );
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title']   = $data['page']['meta_title'].' | '.$data['setting']['name'];
        $data['module']  = $module;
        $data['modules'] = $this->Module_model->getAll();

        $slugsByLang = $this->Module_model->getSlugsByModuleId($module['id']);
        $data['hreflangPaths'] = array();
        foreach($slugsByLang as $code => $s){
            $data['hreflangPaths'][$code] = 'modules/'.$s;
        }

        loadFrontEnd('modules/single', $data);
    }

}
