<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Admin extends Backend_Controller{

    public function __construct(){
        parent::__construct();
		if($this->session->userdata('admin')['privilege'] != 1)
			redirect(base_url(get_language().'/dashboard/panel'));
    }

    public function index(){
        $data['adminList'] = $this->Crud_model->getAll('setapp_admin',false,0,'id desc');

        $data['page'] = label('admin');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('admin').' | '.$data['setting']['name'];
        loadBackEnd('admin/index',$data);
    }

    public function create(){
        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('status',label('status'),'trim|required|in_list[0,1]');
            $this->form_validation->set_rules('privilege',label('privilege'),'trim|required|in_list[1,2]');
            $this->form_validation->set_rules('email',label('email'),'trim|required|max_length[50]|valid_email|callback__email');
            $this->form_validation->set_rules('password',label('password'),'trim|required');
            if($this->form_validation->run() == TRUE){
                $insert['status'] = $this->input->post('status',true);
                $insert['privilege'] = $this->input->post('privilege',true);
                $insert['email'] = $this->input->post('email',true);
                $insert['password'] = password_hash($this->input->post('password',true),PASSWORD_DEFAULT);
                $insert['fullname'] = $this->input->post('fullname',true);
                $insert['image'] = $this->input->post('image',true);
                $insert['phone'] = $this->input->post('phone',true);
                $insertedId = $this->Crud_model->insert('setapp_admin',$insert);

                if($insertedId){
                    $this->session->set_flashdata('alertMessage',label('alert_success'));
                    redirect(base_url(get_language().'/dashboard/admin'));
                } 

                $this->session->set_flashdata('alertType','danger');
                $this->session->set_flashdata('alertMessage',label('alert_danger'));
            }
        }

        $data['page'] = label('create');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('create').' | '.$data['setting']['name'];
        loadBackEnd('admin/create',$data);
    }

    public function update($id){
        $id = (int) $id;
        if(!$id)
            redirect(base_url(get_language().'/dashboard/admin'));

        $data['adminList'] = $this->Crud_model->getByField('setapp_admin','id',$id);
        if(!$data['adminList'])
            redirect(base_url(get_language().'/dashboard/admin'));

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('status',label('status'),'trim|required|in_list[0,1]');
            $this->form_validation->set_rules('privilege',label('privilege'),'trim|required|in_list[1,2]');
            $this->form_validation->set_rules('email',label('email'),'trim|required|max_length[50]|valid_email|callback__email['.$data['adminList']['email'].']');
            if($this->form_validation->run() == TRUE){
                $update['status'] = $this->input->post('status',true);
                $update['privilege'] = $this->input->post('privilege',true);
                $update['email'] = $this->input->post('email',true);
                if($this->input->post('password',true))
                    $update['password'] = password_hash($this->input->post('password',true),PASSWORD_DEFAULT);
                $update['fullname'] = $this->input->post('fullname',true);
                $update['image'] = $this->input->post('image',true);
                $update['phone'] = $this->input->post('phone',true);
                $success = $this->Crud_model->update('setapp_admin',$update,'id='.$id);

                if($success){
                    $this->session->set_flashdata('alertMessage',label('alert_update'));
                    redirect(base_url(get_language().'/dashboard/admin'));
                }

                $this->session->set_flashdata('alertType','danger');
                $this->session->set_flashdata('alertMessage',label('alert_danger'));
            }
        }

        $data['page'] = label('update');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('update').' | '.$data['setting']['name'];
        loadBackEnd('admin/update',$data);
    }

    public function delete($id){
        $this->output->set_content_type('application/json');

        $result['status'] = 0;
        $result['message'] = label('alert_warning');

        $id = (int) $id;
        if($id){
            $admin = $this->Crud_model->getByField('setapp_admin','id',$id);
            if($admin){
                $success = $this->Crud_model->deleteByField('setapp_admin','id',$id);
                if($success){
                    $result['status'] = 1;
                    if($admin['image'] && file_exists('uploads/admin/'.$admin['image']))
                        unlink('uploads/admin/'.$admin['image']);
                } else {
                    $result['message'] = label('alert_danger');
                }
            }
        }

        $this->output->set_output(json_encode($result));
    }

    public function status($id){
        $this->output->set_content_type('application/json');

        $result['status'] = 0;
        $result['message'] = label('alert_warning');

        $id = (int) $id;
        if($id){
            $admin = $this->Crud_model->getByField('setapp_admin','id',$id);
            if($admin){
                $update['status'] = ($admin['status']) ? 0 : 1;
                $success = $this->Crud_model->update('setapp_admin',$update,'id='.$id);
                if($success){
                    $result['status'] = 1;
                    $result['message'] = label('alert_update');
                } else {
                    $result['message'] = label('alert_danger');
                }
            }
        }

        $this->output->set_output(json_encode($result));
    }

    function _email($email,$adminEmail = null){
        if($adminEmail){
            $exist = $this->Crud_model->getByFieldWithDifference('setapp_admin','email',$email,'email',$adminEmail);
            if($exist){
                $this->form_validation->set_message('_email',label('alert_exist'));
                return false;
            }
        } else {
            $exist = $this->Crud_model->getByField('setapp_admin','email',$email);
            if($exist){
                $this->form_validation->set_message('_email',label('alert_exist'));
                return false;
            }
        }
        
        return true;
    }
	
}

?>