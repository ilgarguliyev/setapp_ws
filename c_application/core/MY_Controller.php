<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class MY_Controller extends CI_Controller{

  public function __construct(){
    parent::__construct();
    self::loadLanguage();
    self::loadData();
    if($this->uri->segment(1) !== 'dashboard' && $this->uri->segment(2) !== 'dashboard')
        self::loadFooterNav();
  }

  public function loadLanguage(){
    $ci = get_instance();

    $languages = $ci->Crud_model->getAllActiveLanguage();
    $lang_array = array();
    $default = null;
    foreach ($languages as $value) {
      $lang_array[$value['name']] = $value['code'];
      if($value['default'] == 1) $default = $value['code'];
      if(!isset($default))       $default = $value['code'];
    }

    $rawPath  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $basePath = parse_url(base_url(), PHP_URL_PATH) ?: '/';
    if(strpos($rawPath, $basePath) === 0){
      $rawPath = substr($rawPath, strlen($basePath));
    }
    $rawPath = preg_replace('#^index\.php/?#', '', $rawPath);
    $segment = strtolower(strtok(trim($rawPath, '/'), '/'));

    $code = (in_array($segment, $lang_array, true)) ? $segment : $default;
    $name = array_search($code, $lang_array);

    $ci->config->set_item('language', $name);
    $ci->session->set_userdata('language', $code);
    $ci->session->set_userdata('default_language', $default);

    $ci->lang->load($code, $code);
  }

  public function loadData(){
    $ci = get_instance();
    $data['cache'] = config_item('cache');
    $data['language'] = $ci->Crud_model->getAllActiveLanguage();
    $data['clanguage'] = $ci->Crud_model->getLanguage();
    $ci->load->vars($data);
  }

  public function loadFooterNav(){
    $ci = get_instance();
    $ci->load->model('Module_model');
    $data = array(
        'footerModules' => $ci->Module_model->getAll(),
    );
    $ci->load->vars($data);
  }
}

class Backend_Controller extends MY_Controller{
  public function __construct(){
    parent::__construct();
    if($this->session->userdata('admin') == false)
       redirect(base_url(get_language().'/dashboard'));
    self::loadUser();
  }

  public function loadUser(){
    $ci = get_instance();
    $data['admin'] = $this->session->userdata('admin');
    $ci->load->vars($data);
  }
	
}

?>