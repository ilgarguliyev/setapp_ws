<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Setting extends Backend_Controller{

    public function __construct(){
        parent::__construct();
		if($this->session->userdata('admin')['privilege'] != 1)
			redirect(base_url(get_language().'/dashboard/panel'));
    }

    public function index(){
        $data['page'] = label('setting');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('setting').' | '.$data['setting']['name'];
        loadBackEnd('setting/index',$data);
    }

    public function update(){
        $data['settingList'] = $this->Crud_model->getByField('setapp_setting','id',1);

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('logo',label('logo'),'trim|required|max_length[255]');
            $this->form_validation->set_rules('white_logo',label('white_logo'),'trim|required|max_length[255]');
            $this->form_validation->set_rules('login_image',label('login_image'),'trim|required|max_length[255]');
            $this->form_validation->set_rules('hero_image',label('hero_image'),'trim|max_length[255]');
            $this->form_validation->set_rules('email',label('email'),'trim|required|max_length[50]');
            $this->form_validation->set_rules('phone',label('phone'),'trim|required|max_length[25]');
            $this->form_validation->set_rules('name[]',label('name'),'trim|required');
            $this->form_validation->set_rules('description[]',label('description'),'trim|required');
            $this->form_validation->set_rules('address[]',label('address'),'trim|required');
            $this->form_validation->set_rules('whatsapp',label('whatsapp'),'trim|required|max_length[50]');
            if($this->form_validation->run() == TRUE){
                $update['logo'] = $this->input->post('logo',true);
                $update['logo_alt'] = json_encode($this->input->post('logo_alt',true));
                $update['white_logo'] = $this->input->post('white_logo',true);
                $update['white_logo_alt'] = json_encode($this->input->post('white_logo_alt',true));
                $update['login_image'] = $this->input->post('login_image',true);
                $update['hero_image'] = $this->input->post('hero_image',true);
                $update['hero_image_alt'] = json_encode($this->input->post('hero_image_alt',true));
                $update['email'] = $this->input->post('email',true);
                $update['phone'] = $this->input->post('phone',true);
                $update['name'] = json_encode($this->input->post('name',true));
                $update['description'] = json_encode($this->input->post('description',true));
                $update['address'] = json_encode($this->input->post('address',true));
                $update['whatsapp'] = $this->input->post('whatsapp',true);
                $update['instagram'] = $this->input->post('instagram',true);
                $success = $this->Crud_model->update('setapp_setting',$update,'id=1');

                if($success){
                    $this->session->set_flashdata('alertMessage',label('alert_update'));
                    redirect(base_url(get_language().'/dashboard/setting'));
                }

                $this->session->set_flashdata('alertType','danger');
                $this->session->set_flashdata('alertMessage',label('alert_danger'));
            }
        }

        $data['page'] = label('update');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('update').' | '.$data['setting']['name'];
        loadBackEnd('setting/update',$data);
    }
}

?>