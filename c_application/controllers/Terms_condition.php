<?php

class Terms_condition extends MY_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Terms_condition_model');
	}

	public function index(){
		$data['page'] = $this->Crud_model->getPage('terms_condition');
		$data['setting'] = $this->Crud_model->getSetting();
    	$data['title'] = $data['page']['meta_title'].' | '.$data['setting']['name'];

		$data['terms_condition'] = $this->Terms_condition_model->getTermsCondition();

		loadFrontEnd('single/terms_condition',$data);
	}
	
}

?>