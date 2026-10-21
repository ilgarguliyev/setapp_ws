<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Faq extends MY_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Faq_model');
    }

    public function index(){
        $data['page'] = $this->Crud_model->getPage('faq');
        if(!$data['page'])
            $data['page'] = array('meta_title' => 'FAQ', 'meta_description' => 'Frequently asked questions about Setapp.');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title']   = $data['page']['meta_title'].' | '.$data['setting']['name'];

        $data['faq'] = $this->Faq_model->getFaq();

        loadFrontEnd('single/faq', $data);
    }

}
