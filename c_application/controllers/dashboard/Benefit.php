<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Benefit extends Backend_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Benefit_model');
    }

    public function index(){
        $data['benefits'] = $this->Benefit_model->getAll();

        $data['page'] = label('benefits');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('benefits').' | '.$data['setting']['name'];
        loadBackEnd('benefit/index', $data);
    }

    public function create(){
        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('icon_class', label('icon_class'), 'trim|required|max_length[50]');
            $this->form_validation->set_rules('gradient',   label('gradient'),   'trim|required|max_length[20]');
            $this->form_validation->set_rules('title[]',    label('title'),      'trim|required');
            $this->form_validation->set_rules('text[]',     label('text'),       'trim|required');
            if($this->form_validation->run() == TRUE){
                $insert['icon_class'] = $this->input->post('icon_class', true);
                $insert['gradient']   = $this->input->post('gradient', true);
                $insert['title']      = json_encode($this->input->post('title', true));
                $insert['text']       = json_encode($this->input->post('text', true));
                $insert['priority']   = $this->input->post('priority', true);
                $insertedId = $this->Crud_model->insert('setapp_benefit', $insert);

                if($insertedId){
                    $this->session->set_flashdata('alertMessage', label('alert_success'));
                    redirect(base_url(get_language().'/dashboard/benefit'));
                }

                $this->session->set_flashdata('alertType', 'danger');
                $this->session->set_flashdata('alertMessage', label('alert_danger'));
            }
        }

        $data['page'] = label('create');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('create').' | '.$data['setting']['name'];
        loadBackEnd('benefit/create', $data);
    }

    public function update($id){
        $id = (int) $id;
        if(!$id)
            redirect(base_url(get_language().'/dashboard/benefit'));

        $data['benefit'] = $this->Crud_model->getByField('setapp_benefit', 'id', $id);
        if(!$data['benefit'])
            redirect(base_url(get_language().'/dashboard/benefit'));

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('icon_class', label('icon_class'), 'trim|required|max_length[50]');
            $this->form_validation->set_rules('gradient',   label('gradient'),   'trim|required|max_length[20]');
            $this->form_validation->set_rules('title[]',    label('title'),      'trim|required');
            $this->form_validation->set_rules('text[]',     label('text'),       'trim|required');
            if($this->form_validation->run() == TRUE){
                $update['icon_class'] = $this->input->post('icon_class', true);
                $update['gradient']   = $this->input->post('gradient', true);
                $update['title']      = json_encode($this->input->post('title', true));
                $update['text']       = json_encode($this->input->post('text', true));
                $update['priority']   = $this->input->post('priority', true);
                $success = $this->Crud_model->update('setapp_benefit', $update, 'id='.$id);

                if($success){
                    $this->session->set_flashdata('alertMessage', label('alert_update'));
                    redirect(base_url(get_language().'/dashboard/benefit'));
                }

                $this->session->set_flashdata('alertType', 'danger');
                $this->session->set_flashdata('alertMessage', label('alert_danger'));
            }
        }

        $data['page'] = label('update');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('update').' | '.$data['setting']['name'];
        loadBackEnd('benefit/update', $data);
    }

    public function delete($id){
        $this->output->set_content_type('application/json');
        $result = array('status' => 0, 'message' => label('alert_warning'));

        $id = (int) $id;
        if($id){
            $row = $this->Crud_model->getByField('setapp_benefit', 'id', $id);
            if($row){
                $success = $this->Crud_model->deleteByField('setapp_benefit', 'id', $id);
                if($success)
                    $result['status'] = 1;
                else
                    $result['message'] = label('alert_danger');
            }
        }

        $this->output->set_output(json_encode($result));
    }

}
