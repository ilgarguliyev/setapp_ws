<?php
function get_language(){
  $ci = & get_instance();
  
  if($ci->session->userdata('default_language') == $ci->session->userdata('language'))
    return '';

  return $ci->session->userdata('language');
}

function label($label) {
  $ci = & get_instance();
  $lang = $ci->lang->line($label);
  if($lang)
    return $lang;
  else
    return $label;
}

function labelload($label,$code) {
  $ci = & get_instance();
  $ci->lang->load($code,$code);
  $lang = $ci->lang->line($label);
  if($lang)
    return $lang;
  else
    return $label;
}

function debug($data){
  echo "<pre>";
  print_r($data);
  echo "</pre>";
  die();
}

function loadFrontEnd($where,$data){
  $ci = & get_instance();
  $ci->load->view("frontend/common/header",$data);
  $ci->load->view("frontend/page/$where");
  $ci->load->view("frontend/common/footer");
}

function loadBackEnd($where,$data){
  $ci = & get_instance();
  $ci->load->view("backend/common/header",$data);
  $ci->load->view("backend/common/sidebar");
  $ci->load->view("backend/page/$where");
  $ci->load->view("backend/common/script");
  $ci->load->view("backend/common/footer");
}

function emailSender($name,$email,$subject,$message){
  $ci = & get_instance();

  $ci->load->library('email');

  $config['protocol']     = 'smtp';
  $config['smtp_host']    = 'ssl://smtp.yandex.com';
  $config['smtp_port']    = 465;
  $config['smtp_timeout'] = 30;
  $config['smtp_user']    = 'mail@setapp.az';
  $config['smtp_pass']    = 'sqmhstpsgketjjyn';
  $config['charset']      = 'UTF-8';
  $config['mailtype']     = 'html';
  $config['newline']      = "\r\n";
  $config['crlf']         = "\r\n";
  $config['validation']   = TRUE;

  $ci->email->initialize($config);

  $ci->email->from('mail@setapp.az', $name);
  $ci->email->to($email);
  $ci->email->subject($subject);
  $ci->email->message($message);

  return $ci->email->send();
}

function slugCreater($text){
  if($text){
    $search  = array('Ç','ç','Ğ','ğ','ı','İ','Ö','ö','Ş','ş','Ü','ü','Ə','ə');
    $replace = array('C','c','G','g','i','I','O','o','S','s','U','u','E','e');

    $text = str_replace($search,$replace,$text);
    $text = mb_strtolower($text);

    $text = preg_replace('/\s+/',' ', $text);
    $text = trim($text);

    $text = preg_replace('/[^A-Za-z0-9 ]/','-',$text);

    $text = str_replace(' ','-',$text);
    $text = preg_replace('/\-+/','-', $text);

    $text = trim($text,'-');
  }

  return $text;
}

function stringLimiter($text,$length){
  if(strlen($text) <= $length){
    return $text;
  } else {
    $text=mb_substr($text,0,$length,"UTF-8").'...';
    return $text;
  }
}

function getMonth($month){
  for($i=1;$i<=9;$i++){
    if ($month == "0".$i)
        $date['month'] = label("month_$month");
  }

  for($i=10;$i<=12;$i++){
    if($month == $i)
      $date['month'] = label("month_$month");
  }

  return $date['month'];
}

function generateRandomString(){
  $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
  $charactersLength = strlen($characters);
  $randomString = '';
  for ($i = 0; $i < $length; $i++) {
      $randomString .= $characters[rand(0, $charactersLength - 1)];
  }
  return $randomString;
}

function flink($path = ''){
  $lang = get_language();
  $prefix = $lang ? $lang . '/' : '';
  return base_url($prefix . ltrim($path, '/'));
}

function breadcrumbHtml($items){
  $parts = array();
  $i = 0;
  $total = count($items);
  foreach($items as $name => $url){
    $i++;
    $isLast = ($i === $total);
    $safeName = htmlspecialchars($name);
    if($url !== null && !$isLast){
      $parts[] = '<li class="breadcrumb-item"><a href="'.htmlspecialchars($url).'">'.$safeName.'</a></li>';
    } else {
      $parts[] = '<li class="breadcrumb-item active" aria-current="page">'.$safeName.'</li>';
    }
  }
  return '<nav aria-label="breadcrumb" class="breadcrumb-nav container"><ol class="breadcrumb">'.implode('', $parts).'</ol></nav>';
}

function breadcrumbJsonLd($items){
  $list = array();
  $i = 1;
  foreach($items as $name => $url){
    $entry = array('@type' => 'ListItem', 'position' => $i++, 'name' => $name);
    if($url !== null) $entry['item'] = $url;
    $list[] = $entry;
  }
  $schema = array(
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => $list,
  );
  return '<script type="application/ld+json">'.json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES).'</script>';
}

function langUrl($newCode){
  $ci = & get_instance();
  $languages = $ci->Crud_model->getAllActiveLanguage();

  $codes = array();
  $defaultCode = '';
  foreach($languages as $l){
    $codes[] = $l['code'];
    if($l['default'] == 1) $defaultCode = $l['code'];
  }

  $rawPath  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
  $basePath = parse_url(base_url(), PHP_URL_PATH) ?: '/';
  if(strpos($rawPath, $basePath) === 0){
    $rawPath = substr($rawPath, strlen($basePath));
  }
  $rawPath = preg_replace('#^index\.php/?#', '', $rawPath);
  $rawPath = trim($rawPath, '/');

  $segments = $rawPath === '' ? array() : explode('/', $rawPath);
  if(!empty($segments) && in_array(strtolower($segments[0]), $codes)){
    array_shift($segments);
  }
  $path = implode('/', $segments);

  $parts = array();
  if($newCode !== $defaultCode) $parts[] = $newCode;
  if($path !== '')              $parts[] = $path;

  return base_url(implode('/', $parts));
}