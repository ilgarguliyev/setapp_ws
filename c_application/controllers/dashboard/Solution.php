<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Solution extends Backend_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Solution_model');
    }

    public function index(){
        $data['solutions'] = $this->Solution_model->getAll();

        $data['page'] = label('solutions');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('solutions').' | '.$data['setting']['name'];
        loadBackEnd('solution/index',$data);
    }

    public function create(){
        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('icon_class',label('icon_class'),'trim|required|max_length[50]');
            $this->form_validation->set_rules('name[]',label('name'),'trim|required');
            $this->form_validation->set_rules('description[]',label('description'),'trim|required');
            if($this->form_validation->run() == TRUE){
                $insert['icon_class'] = $this->input->post('icon_class',true);
                $insert['name'] = json_encode($this->input->post('name',true));
                $insert['description'] = json_encode($this->input->post('description',true));
                $insert['priority'] = $this->input->post('priority',true);
                $insertedId = $this->Crud_model->insert('setapp_solution',$insert);

                if($insertedId){
                    $this->session->set_flashdata('alertMessage',label('alert_success'));
                    redirect(base_url(get_language().'/dashboard/solution'));
                }

                $this->session->set_flashdata('alertType','danger');
                $this->session->set_flashdata('alertMessage',label('alert_danger'));
            }
        }

        $data['page'] = label('create');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('create').' | '.$data['setting']['name'];
        loadBackEnd('solution/create',$data);
    }

    public function update($id){
        $id = (int) $id;
        if(!$id)
            redirect(base_url(get_language().'/dashboard/solution'));

        $data['solution'] = $this->Crud_model->getByField('setapp_solution','id',$id);
        if(!$data['solution'])
            redirect(base_url(get_language().'/dashboard/solution'));

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('icon_class',label('icon_class'),'trim|required|max_length[50]');
            $this->form_validation->set_rules('name[]',label('name'),'trim|required');
            $this->form_validation->set_rules('description[]',label('description'),'trim|required');
            if($this->form_validation->run() == TRUE){
                $update['icon_class'] = $this->input->post('icon_class',true);
                $update['name'] = json_encode($this->input->post('name',true));
                $update['description'] = json_encode($this->input->post('description',true));
                $update['priority'] = $this->input->post('priority',true);
                $success = $this->Crud_model->update('setapp_solution',$update,'id='.$id);

                if($success){
                    $this->session->set_flashdata('alertMessage',label('alert_update'));
                    redirect(base_url(get_language().'/dashboard/solution'));
                }

                $this->session->set_flashdata('alertType','danger');
                $this->session->set_flashdata('alertMessage',label('alert_danger'));
            }
        }

        $data['page'] = label('update');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('update').' | '.$data['setting']['name'];
        loadBackEnd('solution/update',$data);
    }

    public function delete($id){
        $this->output->set_content_type('application/json');

        $result['status'] = 0;
        $result['message'] = label('alert_warning');

        $id = (int) $id;
        if($id){
            $solution = $this->Crud_model->getByField('setapp_solution','id',$id);
            if($solution){
                $success = $this->Crud_model->deleteByField('setapp_solution','id',$id);
                if($success)
                    $result['status'] = 1;
                else
                    $result['message'] = label('alert_danger');
            }
        }

        $this->output->set_output(json_encode($result));
    }

}
