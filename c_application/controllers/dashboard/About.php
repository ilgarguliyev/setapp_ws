<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class About extends Backend_Controller{

    public function __construct(){
        parent::__construct();
        $this->load->model('About_model');
    }

    public function index(){
        $data['about'] = $this->About_model->getAbout();

        $data['page'] = label('about');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('about').' | '.$data['setting']['name'];
        loadBackEnd('about/index',$data);
    }

    public function update(){
        $data['about'] = $this->Crud_model->getByField('setapp_about','id',1);

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('title[]',label('title'),'trim|required');
            $this->form_validation->set_rules('text[]',label('text'),'trim|required');
            if($this->form_validation->run() == TRUE){
                $update['title'] = json_encode($this->input->post('title',true));
                $update['text'] = json_encode($this->input->post('text',true));
                $success = $this->Crud_model->update('setapp_about',$update,'id=1');

                if($success){
                    $this->session->set_flashdata('alertMessage',label('alert_update'));
                    redirect(base_url(get_language().'/dashboard/about'));
                }

                $this->session->set_flashdata('alertType','danger');
                $this->session->set_flashdata('alertMessage',label('alert_danger'));
            }
        }

        $data['page'] = label('update');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('update').' | '.$data['setting']['name'];
        loadBackEnd('about/update',$data);
    }
	
}

?>