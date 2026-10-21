<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Module extends Backend_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Module_model');
    }

    public function index(){
        $data['modules'] = $this->Module_model->getAll();

        $data['page'] = label('modules');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('modules').' | '.$data['setting']['name'];
        loadBackEnd('module/index',$data);
    }

    public function create(){
        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('slug[]',label('slug'),'trim|required');
            $this->form_validation->set_rules('icon_class',label('icon_class'),'trim|required|max_length[50]');
            $this->form_validation->set_rules('meta_title[]',label('meta_title'),'trim|required');
            $this->form_validation->set_rules('meta_description[]',label('meta_description'),'trim|required');
            $this->form_validation->set_rules('name[]',label('name'),'trim|required');
            $this->form_validation->set_rules('description[]',label('description'),'trim|required');
            if($this->form_validation->run() == TRUE){
                $insert['slug'] = json_encode(array_map('slugCreater',$this->input->post('slug',true)));
                $insert['icon_class'] = $this->input->post('icon_class',true);
                $insert['meta_title'] = json_encode($this->input->post('meta_title',true));
                $insert['meta_description'] = json_encode($this->input->post('meta_description',true));
                $insert['name'] = json_encode($this->input->post('name',true));
                $insert['description'] = json_encode($this->input->post('description',true));
                $insert['text'] = json_encode($this->input->post('text',true));
                $insert['priority'] = $this->input->post('priority',true);
                $insertedId = $this->Crud_model->insert('setapp_module',$insert);

                if($insertedId){
                    $this->session->set_flashdata('alertMessage',label('alert_success'));
                    redirect(base_url(get_language().'/dashboard/module'));
                }

                $this->session->set_flashdata('alertType','danger');
                $this->session->set_flashdata('alertMessage',label('alert_danger'));
            }
        }

        $data['page'] = label('create');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('create').' | '.$data['setting']['name'];
        loadBackEnd('module/create',$data);
    }

    public function update($id){
        $id = (int) $id;
        if(!$id)
            redirect(base_url(get_language().'/dashboard/module'));

        $data['module'] = $this->Crud_model->getByField('setapp_module','id',$id);
        if(!$data['module'])
            redirect(base_url(get_language().'/dashboard/module'));

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('slug[]',label('slug'),'trim|required');
            $this->form_validation->set_rules('icon_class',label('icon_class'),'trim|required|max_length[50]');
            $this->form_validation->set_rules('meta_title[]',label('meta_title'),'trim|required');
            $this->form_validation->set_rules('meta_description[]',label('meta_description'),'trim|required');
            $this->form_validation->set_rules('name[]',label('name'),'trim|required');
            $this->form_validation->set_rules('description[]',label('description'),'trim|required');
            if($this->form_validation->run() == TRUE){
                $update['slug'] = json_encode(array_map('slugCreater',$this->input->post('slug',true)));
                $update['icon_class'] = $this->input->post('icon_class',true);
                $update['meta_title'] = json_encode($this->input->post('meta_title',true));
                $update['meta_description'] = json_encode($this->input->post('meta_description',true));
                $update['name'] = json_encode($this->input->post('name',true));
                $update['description'] = json_encode($this->input->post('description',true));
                $update['text'] = json_encode($this->input->post('text',true));
                $update['priority'] = $this->input->post('priority',true);
                $success = $this->Crud_model->update('setapp_module',$update,'id='.$id);

                if($success){
                    $this->session->set_flashdata('alertMessage',label('alert_update'));
                    redirect(base_url(get_language().'/dashboard/module'));
                }

                $this->session->set_flashdata('alertType','danger');
                $this->session->set_flashdata('alertMessage',label('alert_danger'));
            }
        }

        $data['page'] = label('update');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('update').' | '.$data['setting']['name'];
        loadBackEnd('module/update',$data);
    }

    public function delete($id){
        $this->output->set_content_type('application/json');

        $result['status'] = 0;
        $result['message'] = label('alert_warning');

        $id = (int) $id;
        if($id){
            $module = $this->Crud_model->getByField('setapp_module','id',$id);
            if($module){
                $success = $this->Crud_model->deleteByField('setapp_module','id',$id);
                if($success)
                    $result['status'] = 1;
                else
                    $result['message'] = label('alert_danger');
            }
        }

        $this->output->set_output(json_encode($result));
    }

}
