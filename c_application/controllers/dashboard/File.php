<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class File extends Backend_Controller {

    public function __construct(){
        parent::__construct();
    }

    public function set(){
        $this->output->set_content_type('application/json');

        $result['status'] = 0;
        $result['message'] = label('alert_warning');

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('path',label('path'),'trim|required');
            $this->form_validation->set_rules('file',label('file'),'trim|required');
            if($this->form_validation->run() == TRUE){
                unset($result['message']);

                $file = base64_decode($this->input->post('file'),true);

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $file_type = $finfo->buffer($file);

                $file_name = $this->input->post('file_name',true);
                if($file_name){
                    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                    if($ext === 'svg')
                        $file_type = 'image/svg+xml';
                }

                if(empty(config_item('file_type')[$file_type]))
                    $result['message'] = label('alert_file_type');

                $file_size = round(strlen($file) / 1024 / 1000, 4);
                if(config_item('file_size') < $file_size)
                    $result['message'] = label('alert_file_size');
                
                if(empty($result['message'])){
                    $path = $this->input->post('path',true);

                    $file_old = $this->input->post('file_old',true);
                    if(!empty($file_old))
                        if(file_exists($path.$file_old))
                            unlink($path.$file_old);
                    
                    $fileName = md5(time().rand(1,100000000)).config_item('file_type')[$file_type];
                    file_put_contents($path.$fileName,$file);
                    if($fileName){
                        $result['status'] = 1;
                        $result['file'] = $fileName;
                        $result['html'] = '<a href="'.base_url().$path.$fileName.'" target="_blank">'.label('show_file').'</a>';
                    } else {
                        $result['message'] = label('alert_danger');
                    }
                }
            }   
        }

        $this->output->set_output(json_encode($result));
    }
}    
?>