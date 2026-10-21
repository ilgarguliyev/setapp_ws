<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class About extends MY_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('About_model');
        $this->load->model('About_principle_model');
    }

    public function index(){
        $data['page'] = $this->Crud_model->getPage('about');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = $data['page']['meta_title'].' | '.$data['setting']['name'];

        $data['about']      = $this->About_model->getAbout();
        $data['principles'] = $this->About_principle_model->getAll();

        if(!empty($data['about']['image']))
            $data['meta_image'] = base_url('uploads/'.$data['about']['image']);

        loadFrontEnd('single/about', $data);
    }

}
