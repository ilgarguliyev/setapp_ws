<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Language extends Backend_Controller{

    public function __construct(){
        parent::__construct();
		if($this->session->userdata('admin')['privilege'] != 1)
			redirect(base_url(get_language().'/dashboard/panel'));
    }

    public function index(){
        $data['listLanguage'] = $this->Crud_model->getAllLanguage();

        $data['page'] = label('language');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('language').' | '.$data['setting']['name'];
        loadBackEnd('language/index',$data);
    }

    public function create(){
        $data['crudLanguage'] = $this->Crud_model->getAll('crud_language',false,0,'priority asc');

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('status',label('status'),'trim|required|in_list[0,1]');
            $this->form_validation->set_rules('default',label('default'),'trim|required|in_list[0,1]');
            $this->form_validation->set_rules('name',label('name'),'trim|required|callback__name');
            if($this->form_validation->run() == TRUE){
                $insert['status'] = $this->input->post('status',true);
                $insert['default'] = $this->input->post('default',true);
                $insert['crud_id'] = $this->input->post('name',true);
                $inserted_id = $this->Crud_model->insert('setapp_language',$insert);

                if($inserted_id){
                    self::setRoute();

                    $currentLanguage = $this->Crud_model->getByField('crud_language','code',$this->session->userdata('language'));
                    $currentTranslate = file_get_contents('c_application/language/'.$currentLanguage['code'].'/'.$currentLanguage['code'].'_lang.php');

                    $language = $this->Crud_model->getByField('crud_language','id',$insert['crud_id']);
                    mkdir('c_application/language/'.$language['code'],0777,true);
                    fopen('c_application/language/'.$language['code'].'/'.$language['code'].'_lang.php','w');
                    file_put_contents('c_application/language/'.$language['code'].'/'.$language['code'].'_lang.php',$currentTranslate);
                    
                    $this->session->set_flashdata('alertMessage',label('alert_success'));
                    redirect(base_url(get_language().'/dashboard/language'));
                }

                $this->session->set_flashdata('alertType','danger');
                $this->session->set_flashdata('alertMessage',label('alert_danger'));
            }
        }

        $data['page'] = label('create');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('create').' | '.$data['setting']['name'];
        loadBackEnd('language/create',$data);
    }

    public function update($id){
        $id = (int) $id;
        if(!$id)
            redirect(base_url(get_language().'/dashboard/language'));

        $data['updateLanguage'] = $this->Crud_model->getByField('setapp_language','id',$id);
        if(!$data['updateLanguage'])
            redirect(base_url(get_language().'/dashboard/language'));

        $data['crudLanguage'] = $this->Crud_model->getAll('crud_language',false,0,'priority asc');

        if($this->input->method() == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('status',label('status'),'trim|required|in_list[0,1]');
            $this->form_validation->set_rules('default',label('default'),'trim|required|in_list[0,1]');
            if($this->form_validation->run() == TRUE){
                $update['status'] = $this->input->post('status',true);
                $update['default'] = $this->input->post('default',true);
                $success = $this->Crud_model->update('setapp_language',$update,'id='.$id);

                if($success){
                    $this->session->set_flashdata('alertMessage',label('alert_update'));
                    redirect(base_url(get_language().'/dashboard/language'));
                }

                $this->session->set_flashdata('alertType','danger');
                $this->session->set_flashdata('alertMessage',label('alert_danger'));
            }
        }

        $data['page'] = label('update');
        $data['setting'] = $this->Crud_model->getSetting();
        $data['title'] = label('update').' | '.$data['setting']['name'];
        loadBackEnd('language/update',$data);
    }

    public function delete($id){
        $this->output->set_content_type('application/json');

        $result['status'] = 0;
        $result['message'] = label('alert_warning');

        $id = (int) $id;
        if($id){
            $language = $this->Crud_model->getByField('setapp_language','id',$id);
            if($language){
                $deleteLanguage = $this->Crud_model->getByField('crud_language','id',$language['crud_id']);
                if($deleteLanguage['code'] != get_language()){
                    $success = $this->Crud_model->deleteByField('setapp_language','id',$id);
                    if($success){
                        self::setRoute();

                        unlink('c_application/language/'.$deleteLanguage['code'].'/'.$deleteLanguage['code'].'_lang.php');
                        rmdir('c_application/language/'.$deleteLanguage['code']);

                        $result['status'] = 1;
                    } else {
                        $result['message'] = label('alert_danger');
                    } 
                } else {
                    $result['message'] = label('alert_not_delete_current_language');
                }
            }
        }

        $this->output->set_output(json_encode($result));
    }

    public function status($id){
        $this->output->set_content_type('application/json');

        $result['status'] = 0;
        $result['message'] = label('alert_warning');

        $id = (int) $id;
        if($id){
            $language = $this->Crud_model->getByField('setapp_language','id',$id);
            if($language){
                $update['status'] = ($language['status']) ? 0 : 1;
                $success = $this->Crud_model->update('setapp_language',$update,'id='.$id);
                if($success){
                    $result['status'] = 1;
                    $result['message'] = label('alert_update');
                } else {
                    $result['message'] = label('alert_danger');
                }
            }
        }

        $this->output->set_output(json_encode($result));
    }

    function _name($name){
        $crud = $this->Crud_model->getByField('crud_language','id',$name);
        if(!$crud){
            $this->form_validation->set_message('_name',label('alert_not_exist_language'));
            return false;
        }

        $language = $this->Crud_model->getByField('setapp_language','crud_id',$name);
        if($language){
            $this->form_validation->set_message('_name',label('alert_exist_language'));
            return false;
        }

        return true;
    }

    function setRoute(){
        $allLang = $this->Crud_model->getAllLanguage();

        $codes = array();
        foreach($allLang as $value){
            if(!empty($value['code'])) $codes[] = $value['code'];
        }
        $langPattern = !empty($codes) ? '('.implode('|', $codes).')' : '\w{2}';

        $content  = '<?php'."\n";
        $content .= 'defined('."'BASEPATH'".') OR exit('."'No direct script access allowed'".');'."\n\n";
        $content .= '$route['."'default_controller'".'] = '."'Home'".';'."\n";
        $content .= '$route['."'404_override'".'] = '."'Error404'".';'."\n";
        $content .= '$route['."'translate_uri_dashes'".'] = FALSE;'."\n\n";

        $content .= '$route['."'sitemap\\.xml'".'] = '."'sitemap'".';'."\n\n";

        $content .= '$route["modules/(:any)"] = "modules/single/$1";'."\n";
        $content .= '$route["^'.$langPattern.'/modules/(:any)"] = "modules/single/$2";'."\n";
        $content .= '$route["^'.$langPattern.'/modules$"] = "modules";'."\n";

        foreach($codes as $code){
            $content .= "\n";
            $content .= '$route['."'^".$code."/(.+)$'".'] = "$1";'."\n";
            $content .= '$route['."'^".$code."$'".'] = $route['."'default_controller'".'];'."\n";
        }

        file_put_contents('c_application/config/routes.php', $content);

        return true;
    }
	
}

?>