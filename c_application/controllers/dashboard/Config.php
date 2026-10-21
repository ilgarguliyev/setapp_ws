<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Config extends Backend_Controller{

    public function __construct(){
        parent::__construct();
    }

    public function menu(){
        if($this->session->userdata('menu') == false)
            $this->session->set_userdata('menu',true);
        else 
            $this->session->unset_userdata('menu');
        
        $redirect = $this->input->get('redirect') ? $this->input->get('redirect') : $_SERVER['HTTP_REFERER'];
        redirect($redirect);
    }
}

?>