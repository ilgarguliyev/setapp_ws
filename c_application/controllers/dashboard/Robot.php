<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Robot extends Backend_Controller{

    public function __construct(){
        parent::__construct();
        if($this->session->userdata('admin')['privilege'] != 1)
			redirect(base_url(get_language().'/dashboard/panel'));
    }

    public function index(){
        $data['page'] = label('robot');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('robot').' | '.$data['setting']['name'];
        loadBackEnd('robot/index',$data);
    }

    public function set(){
        $this->output->set_content_type('application/json');

        $result['status'] = 0;
        $result['message'] = label('alert_warning');

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('file',label('file'),'trim|required');
            if($this->form_validation->run() == TRUE){
                unset($result['message']);

                $file = base64_decode($this->input->post('file'),true);
                
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $file_type = $finfo->buffer($file);
                if($file_type != 'text/plain')
                    $result['message'] = label('alert_file_type');

                if(empty($result['message'])){
                    if(file_exists(base_url('robots.txt')))
                        unlink(base_url('robots.txt'));

                    file_put_contents('./robots.txt',$file);

                    $result['status'] = 1;
                    $result['message'] = label('alert_update');
                    $result['html'] = '<a href="'.base_url('robots.txt').'" target="_blank">'.label('show_file').'</a>';
                }
            }   
        }

        $this->output->set_output(json_encode($result));
    }
	
}

?> 