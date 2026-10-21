<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Contact_point extends Backend_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Contact_point_model');
    }

    public function index(){
        $data['points'] = $this->Contact_point_model->getAll();

        $data['page'] = label('contact_points');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('contact_points').' | '.$data['setting']['name'];
        loadBackEnd('contact_point/index', $data);
    }

    public function create(){
        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('text[]', label('text'), 'trim|required');
            if($this->form_validation->run() == TRUE){
                $insert['text'] = json_encode($this->input->post('text', true));
                $insert['priority'] = $this->input->post('priority', true);
                $insertedId = $this->Crud_model->insert('setapp_contact_point', $insert);

                if($insertedId){
                    $this->session->set_flashdata('alertMessage', label('alert_success'));
                    redirect(base_url(get_language().'/dashboard/contact_point'));
                }

                $this->session->set_flashdata('alertType', 'danger');
                $this->session->set_flashdata('alertMessage', label('alert_danger'));
            }
        }

        $data['page'] = label('create');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('create').' | '.$data['setting']['name'];
        loadBackEnd('contact_point/create', $data);
    }

    public function update($id){
        $id = (int) $id;
        if(!$id)
            redirect(base_url(get_language().'/dashboard/contact_point'));

        $data['point'] = $this->Crud_model->getByField('setapp_contact_point', 'id', $id);
        if(!$data['point'])
            redirect(base_url(get_language().'/dashboard/contact_point'));

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('text[]', label('text'), 'trim|required');
            if($this->form_validation->run() == TRUE){
                $update['text'] = json_encode($this->input->post('text', true));
                $update['priority'] = $this->input->post('priority', true);
                $success = $this->Crud_model->update('setapp_contact_point', $update, 'id='.$id);

                if($success){
                    $this->session->set_flashdata('alertMessage', label('alert_update'));
                    redirect(base_url(get_language().'/dashboard/contact_point'));
                }

                $this->session->set_flashdata('alertType', 'danger');
                $this->session->set_flashdata('alertMessage', label('alert_danger'));
            }
        }

        $data['page'] = label('update');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('update').' | '.$data['setting']['name'];
        loadBackEnd('contact_point/update', $data);
    }

    public function delete($id){
        $this->output->set_content_type('application/json');
        $result = array('status' => 0, 'message' => label('alert_warning'));

        $id = (int) $id;
        if($id){
            $point = $this->Crud_model->getByField('setapp_contact_point', 'id', $id);
            if($point){
                $success = $this->Crud_model->deleteByField('setapp_contact_point', 'id', $id);
                if($success)
                    $result['status'] = 1;
                else
                    $result['message'] = label('alert_danger');
            }
        }

        $this->output->set_output(json_encode($result));
    }

}
