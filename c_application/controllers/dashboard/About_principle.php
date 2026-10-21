<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class About_principle extends Backend_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('About_principle_model');
    }

    public function index(){
        $data['principles'] = $this->About_principle_model->getAll();

        $data['page'] = label('about_principles');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('about_principles').' | '.$data['setting']['name'];
        loadBackEnd('about_principle/index', $data);
    }

    public function create(){
        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('icon',     label('icon'),  'trim|required|max_length[50]');
            $this->form_validation->set_rules('title[]',  label('title'), 'trim|required');
            $this->form_validation->set_rules('text[]',   label('text'),  'trim|required');
            if($this->form_validation->run() == TRUE){
                $insert['icon']     = $this->input->post('icon', true);
                $insert['title']    = json_encode($this->input->post('title', true));
                $insert['text']     = json_encode($this->input->post('text', true));
                $insert['priority'] = $this->input->post('priority', true);
                $insertedId = $this->Crud_model->insert('setapp_about_principle', $insert);

                if($insertedId){
                    $this->session->set_flashdata('alertMessage', label('alert_success'));
                    redirect(base_url(get_language().'/dashboard/about_principle'));
                }

                $this->session->set_flashdata('alertType', 'danger');
                $this->session->set_flashdata('alertMessage', label('alert_danger'));
            }
        }

        $data['page'] = label('create');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('create').' | '.$data['setting']['name'];
        loadBackEnd('about_principle/create', $data);
    }

    public function update($id){
        $id = (int) $id;
        if(!$id)
            redirect(base_url(get_language().'/dashboard/about_principle'));

        $data['principle'] = $this->Crud_model->getByField('setapp_about_principle', 'id', $id);
        if(!$data['principle'])
            redirect(base_url(get_language().'/dashboard/about_principle'));

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('icon',    label('icon'),  'trim|required|max_length[50]');
            $this->form_validation->set_rules('title[]', label('title'), 'trim|required');
            $this->form_validation->set_rules('text[]',  label('text'),  'trim|required');
            if($this->form_validation->run() == TRUE){
                $update['icon']     = $this->input->post('icon', true);
                $update['title']    = json_encode($this->input->post('title', true));
                $update['text']     = json_encode($this->input->post('text', true));
                $update['priority'] = $this->input->post('priority', true);
                $success = $this->Crud_model->update('setapp_about_principle', $update, 'id='.$id);

                if($success){
                    $this->session->set_flashdata('alertMessage', label('alert_update'));
                    redirect(base_url(get_language().'/dashboard/about_principle'));
                }

                $this->session->set_flashdata('alertType', 'danger');
                $this->session->set_flashdata('alertMessage', label('alert_danger'));
            }
        }

        $data['page'] = label('update');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('update').' | '.$data['setting']['name'];
        loadBackEnd('about_principle/update', $data);
    }

    public function delete($id){
        $this->output->set_content_type('application/json');
        $result = array('status' => 0, 'message' => label('alert_warning'));

        $id = (int) $id;
        if($id){
            $row = $this->Crud_model->getByField('setapp_about_principle', 'id', $id);
            if($row){
                $success = $this->Crud_model->deleteByField('setapp_about_principle', 'id', $id);
                if($success)
                    $result['status'] = 1;
                else
                    $result['message'] = label('alert_danger');
            }
        }

        $this->output->set_output(json_encode($result));
    }

}
