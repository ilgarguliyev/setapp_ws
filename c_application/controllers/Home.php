<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Home extends MY_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Module_model');
        $this->load->model('Step_model');
        $this->load->model('Benefit_model');
    }

    public function index(){
        $data['page']    = $this->Crud_model->getPage('home');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title']   = $data['page']['meta_title'].' | '.$data['setting']['name'];

        $data['modules']  = $this->Module_model->getAll();
        $data['steps']    = $this->Step_model->getAll();
        $data['benefits'] = $this->Benefit_model->getAll();

        loadFrontEnd('single/index', $data);
    }

}
