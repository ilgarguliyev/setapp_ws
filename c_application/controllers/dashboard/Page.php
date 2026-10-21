<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Page extends Backend_Controller{

    public function __construct(){
        parent::__construct();
        $this->load->model('Page_model');
    }

    public function index(){
        $data['pageList'] = $this->Page_model->getPage();

        $data['page'] = label('page');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('page').' | '.$data['setting']['name'];
        loadBackEnd('page/index',$data);
    }

    public function update($id){
        $id = (int) $id;
        if(!$id)
            redirect(base_url(get_language().'/dashboard/page'));

        $data['pageList'] = $this->Crud_model->getByField('setapp_page','id',$id);
        if(!$data['pageList'])
            redirect(base_url(get_language().'/dashboard/page'));

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('meta_keywords[]',label('meta_keywords'),'trim');
            $this->form_validation->set_rules('meta_title[]',label('meta_title'),'trim|required');
            $this->form_validation->set_rules('meta_description[]',label('meta_description'),'trim|required');
            if($this->form_validation->run() == TRUE){
                $update['meta_keywords'] = json_encode($this->input->post('meta_keywords',true));
                $update['meta_title'] = json_encode($this->input->post('meta_title',true));
                $update['meta_description'] = json_encode($this->input->post('meta_description',true));
                $success = $this->Crud_model->update('setapp_page',$update,'id='.$id);

                if($success){
                    $this->session->set_flashdata('alertMessage',label('alert_update'));
                    redirect(base_url(get_language().'/dashboard/page'));
                }

                $this->session->set_flashdata('alertType','danger');
                $this->session->set_flashdata('alertMessage',label('alert_danger'));
            }
        }

        $data['page'] = label('update');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('update').' | '.$data['setting']['name'];
        loadBackEnd('page/update',$data);
    }
	
}

?>