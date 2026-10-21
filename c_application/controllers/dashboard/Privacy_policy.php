<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Privacy_policy extends Backend_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Privacy_policy_model');
    }

    public function index(){
        $data['privacy_policy'] = $this->Privacy_policy_model->getPrivacyPolicy();

        $data['page'] = label('privacy_policy');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('privacy_policy').' | '.$data['setting']['name'];
        loadBackEnd('privacy_policy/index',$data);
    }

    public function update(){
        $data['privacy_policy'] = $this->Crud_model->getByField('setapp_privacy_policy','id',1);

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('title[]',label('title'),'trim|required');
            $this->form_validation->set_rules('text[]',label('text'),'trim|required');
            if($this->form_validation->run() == TRUE){
                $update['title'] = json_encode($this->input->post('title',true));
                $update['text'] = json_encode($this->input->post('text',true));
                $success = $this->Crud_model->update('setapp_privacy_policy',$update,'id=1');

                if($success){
                    $this->session->set_flashdata('alertMessage',label('alert_update'));
                    redirect(base_url(get_language().'/dashboard/privacy_policy'));
                }

                $this->session->set_flashdata('alertType','danger');
                $this->session->set_flashdata('alertMessage',label('alert_danger'));
            }
        }

        $data['page'] = label('update');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('update').' | '.$data['setting']['name'];
        loadBackEnd('privacy_policy/update',$data);
    }
	
}

?>