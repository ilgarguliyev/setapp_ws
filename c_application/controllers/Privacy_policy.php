<?php

class Privacy_policy extends MY_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Privacy_policy_model');
	}

	public function index(){
		$data['page'] = $this->Crud_model->getPage('privacy_policy');
		$data['setting'] = $this->Crud_model->getSetting();
    	$data['title'] = $data['page']['meta_title'].' | '.$data['setting']['name'];

		$data['privacy_policy'] = $this->Privacy_policy_model->getPrivacyPolicy();

		loadFrontEnd('single/privacy_policy',$data);
	}
	
}

?>