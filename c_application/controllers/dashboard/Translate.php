<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Translate extends Backend_Controller{

    public function __construct(){
        parent::__construct();
		if($this->session->userdata('admin')['privilege'] != 1)
			redirect(base_url(get_language().'/dashboard/panel'));
    }

    public function index(){
        $language = $this->Crud_model->getAllLanguage();

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('key[]',label('key'),'required');
            if($this->form_validation->run() == TRUE){
                $keys = $this->input->post('key',true);
                foreach($language as $fkey => $fvalue){
                    file_put_contents('c_application/language/'.$fvalue['code'].'/'.$fvalue['code'].'_lang.php',"<?php \n");
                    foreach($keys as $skey => $svalue){
                        $newTranslate = '$lang['."'".$skey."'".'] = '."'".$svalue[$fvalue['id']]."';"."\n";
                        file_put_contents('c_application/language/'.$fvalue['code'].'/'.$fvalue['code'].'_lang.php',$newTranslate,FILE_APPEND);
                    }
                }

                $this->session->set_flashdata('alertMessage',label('alert_update'));
                redirect(base_url(get_language().'/dashboard/translate'));
            } else {
                $this->session->set_flashdata('alertMessage',validation_errors());
                redirect(base_url(get_language().'/dashboard/translate'));
            }
        }    

        foreach($language as $fkey => $fvalue){
            $translate = $this->lang->load($fvalue['code'],$fvalue['code'],true);
            foreach($translate as $skey => $svalue)
                $data['translate'][$skey][$fvalue['id']] = $svalue;
        }

        $data['page'] = label('translate');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('translate').' | '.$data['setting']['name'];
        loadBackEnd('translate/index',$data);
    }
	
}

?>