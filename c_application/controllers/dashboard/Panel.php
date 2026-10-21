<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Panel extends Backend_Controller{

	public function __construct(){
		parent::__construct();
		$this->load->model('Panel_model');
	}

	// Panel
	public function index(){
		$data['overview']  = $this->Panel_model->getOverview();

		$data['page']    = label('panel');
		$data['setting'] = $this->Crud_model->getSetting();
		$data['title']   = label('panel').' | '.$data['setting']['name'];
		loadBackEnd('panel/index',$data);
	}
	
}

?>