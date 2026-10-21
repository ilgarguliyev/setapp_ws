<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Solutions extends MY_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Solution_model');
    }

    public function index(){
        $data['page'] = $this->Crud_model->getPage('solutions');
        if(!$data['page'])
            $data['page'] = array('meta_title' => 'Solutions', 'meta_description' => '');
        $data['setting']   = $this->Crud_model->getSetting();
        $data['title']     = $data['page']['meta_title'].' | '.$data['setting']['name'];
        $data['solutions'] = $this->Solution_model->getAll();
        loadFrontEnd('single/solutions', $data);
    }

}
