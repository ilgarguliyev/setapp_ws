<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Contact extends MY_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Contact_point_model');
    }

    public function index(){
        if($this->input->method() == 'post'){
            if(trim((string) $this->input->post('setapp', true)) !== ''){
                redirect(flink('contact'));
                return;
            }

            $this->load->library('form_validation');
            $this->form_validation->set_rules('fullname', label('name'),    'trim|required|max_length[100]');
            $this->form_validation->set_rules('email',    label('email'),   'trim|required|valid_email|max_length[100]');
            $this->form_validation->set_rules('subject',  label('subject'), 'trim|max_length[200]');
            $this->form_validation->set_rules('message',  label('message'), 'trim|required');

            if($this->form_validation->run() == TRUE){
                $setting  = $this->Crud_model->getSetting();
                $fullname = $this->input->post('fullname', true);
                $email    = $this->input->post('email', true);
                $subject  = $this->input->post('subject', true);
                $message  = $this->input->post('message', true);

                $body  = '<p><strong>'.label('fullname').':</strong> '.htmlspecialchars($fullname).'</p>';
                $body .= '<p><strong>'.label('email').':</strong> '.htmlspecialchars($email).'</p>';
                if($subject !== ''){
                    $body .= '<p><strong>'.label('subject').':</strong> '.htmlspecialchars($subject).'</p>';
                }
                $body .= '<hr>';
                $body .= '<p>'.nl2br(htmlspecialchars($message)).'</p>';

                $sent = emailSender(
                    $fullname,
                    $setting['email'],
                    label('contact').' — '.($subject ?: $fullname),
                    $body
                );

                if($sent){
                    $this->session->set_flashdata('contact_status',  'ok');
                    $this->session->set_flashdata('contact_message', label('alert_send'));
                } else {
                    $this->session->set_flashdata('contact_status',  'err');
                    $this->session->set_flashdata('contact_message', label('alert_not_send'));
                }
            } else {
                $this->session->set_flashdata('contact_status',  'err');
                $this->session->set_flashdata('contact_message', strip_tags(validation_errors()));
            }

            redirect(flink('contact'));
            return;
        }

        $data['page']    = $this->Crud_model->getPage('contact');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title']   = $data['page']['meta_title'].' | '.$data['setting']['name'];
        $data['points']  = $this->Contact_point_model->getAll();

        loadFrontEnd('single/contact', $data);
    }

}
