<?php

class Home extends MY_Controller{

  public function __construct(){
     parent::__construct();
  }

  public function index(){
    if($this->session->userdata('admin'))
      redirect(base_url(get_language().'/dashboard/panel'));

    $data['setting'] = $this->Crud_model->getSetting();
    $data['title'] = label('login').' | '.$data['setting']['name'];

    if($this->input->method() == 'post'){
      $this->load->library('form_validation');
      $this->form_validation->set_rules('email',label('email'),'trim|required|max_length[50]|callback__email');
      $this->form_validation->set_rules('password',label('password'),'trim|required');
      if($this->form_validation->run() == TRUE){
        $email= $this->input->post('email');
        $password = $this->input->post('password');
        $this->load->model('Auth_model');
        $result = $this->Auth_model->getLogin($email,$password);
        if($result){
          $this->session->set_userdata('admin',$result);
          redirect(base_url(get_language().'/dashboard/panel'));
        } else {
          $this->session->set_flashdata('alert','danger');
          $this->session->set_flashdata('flash',label('alert_password'));
        }
      } else {
        $this->session->set_flashdata('alert','warning');
        $this->session->set_flashdata('flash',validation_errors());
      }
    }

    $this->load->view('backend/login',$data);
  }

  function _email($email){
    $exist = $this->Crud_model->getByField('setapp_admin','email',$email);
    if($exist)
      return true;
    
    $this->form_validation->set_message('_email',label('alert_not_exist'));
    return false;
  }

  public function logout(){
    $this->session->unset_userdata('admin');
    redirect(base_url(get_language().'/dashboard'));
  }

}

?>