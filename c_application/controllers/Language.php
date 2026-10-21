<?php

class Language extends MY_Controller {

	public function __construct() {
		parent::__construct();
	}

	public function switcher($code){
		$ci = get_instance();
        
        $languages = $ci->Crud_model->getAllActiveLanguage();
        foreach ($languages as $key => $value)
            $langs[$value['name']] = $value['code'];
        
        $url = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : base_url();
        if(array_search($code,$langs)){
            $without_base_url = str_replace(base_url(),'',$url);
            $segments = explode("/",$without_base_url);

            $url = '';
            for($i = 0; $i < count($segments); $i++){
                if(array_search($segments[$i],$langs)) continue;
                $url .= '/'.$segments[$i];
            }
            
            if($ci->session->userdata('default_language') != $code)
                $url = base_url().$code.$url;

            $ci->session->set_userdata('language',$code);
        }

        redirect($url);
	}
	
}

?>