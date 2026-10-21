<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Faq extends Backend_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Faq_model');
    }

    public function index(){
        $data['faq'] = $this->Faq_model->getFaq();

        $data['page'] = label('faq');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('faq').' | '.$data['setting']['name'];
        loadBackEnd('faq/index',$data);
    }

    public function create(){
        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('question[]',label('question'),'trim|required');
            $this->form_validation->set_rules('answer[]',label('answer'),'trim|required');
            if($this->form_validation->run() == TRUE){
                $insert['question'] = json_encode($this->input->post('question',true));
                $insert['answer'] = json_encode($this->input->post('answer',true));
                $insert['priority'] = $this->input->post('priority',true);
                $insertedId = $this->Crud_model->insert('setapp_faq',$insert);

                if($insertedId){
                    $this->session->set_flashdata('alertMessage',label('alert_success'));
                    redirect(base_url(get_language().'/dashboard/faq'));
                }

                $this->session->set_flashdata('alertType','danger');
                $this->session->set_flashdata('alertMessage',label('alert_danger'));
            }
        }

        $data['page'] = label('create');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('create').' | '.$data['setting']['name'];
        loadBackEnd('faq/create',$data);
    }

    public function update($id){
        $id = (int) $id;
        if(!$id)
            redirect(base_url(get_language().'/dashboard/faq'));

        $data['faq'] = $this->Crud_model->getByField('setapp_faq','id',$id);
        if(!$data['faq'])
            redirect(base_url(get_language().'/dashboard/faq'));

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('question[]',label('question'),'trim|required');
            $this->form_validation->set_rules('answer[]',label('answer'),'trim|required');
            if($this->form_validation->run() == TRUE){
                $update['question'] = json_encode($this->input->post('question',true));
                $update['answer'] = json_encode($this->input->post('answer',true));
                $update['priority'] = $this->input->post('priority',true);
                $success = $this->Crud_model->update('setapp_faq',$update,'id='.$id);

                if($success){
                    $this->session->set_flashdata('alertMessage',label('alert_update'));
                    redirect(base_url(get_language().'/dashboard/faq'));
                }

                $this->session->set_flashdata('alertType','danger');
                $this->session->set_flashdata('alertMessage',label('alert_danger'));
            }
        }

        $data['page'] = label('update');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('update').' | '.$data['setting']['name'];
        loadBackEnd('faq/update',$data);
    }

    public function delete($id){
        $this->output->set_content_type('application/json');

        $result['status'] = 0;
        $result['message'] = label('alert_warning');

        $id = (int) $id;
        if($id){
            $faq = $this->Crud_model->getByField('setapp_faq','id',$id);
            if($faq){
                $success = $this->Crud_model->deleteByField('setapp_faq','id',$id);
                if($success)
                    $result['status'] = 1;
                else
                    $result['message'] = label('alert_danger');
            }
        }

        $this->output->set_output(json_encode($result));
    }
	
}

?>