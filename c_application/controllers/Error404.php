<?php

class Error404 extends MY_Controller {

  public function __construct(){
    parent::__construct();
  }

  public function index(){
    $this->output->set_status_header(404);

    $data['page'] = $this->Crud_model->getPage('error404');
    $data['setting'] = $this->Crud_model->getSetting();
    $data['title'] = $data['page']['meta_title'].' | '.$data['setting']['name'];
    $data['noindex'] = true;

    loadFrontend('single/error404',$data);
  }
	
}

?>