<?php

class Privacy_policy_model extends CI_Model{

  public function __construct(){
    parent::__construct();
  }

  public function getPrivacyPolicy(){
    $lang = $this->Crud_model->getLanguage();
    $jsonPath = '$."'.$lang['id'].'"';

    $ci = & get_instance();
    $sql = "SELECT JSON_UNQUOTE(JSON_EXTRACT(`setapp_privacy_policy`.`title`, ?)) AS title,
                  JSON_UNQUOTE(JSON_EXTRACT(`setapp_privacy_policy`.`text`, ?)) AS text
             FROM `setapp_privacy_policy`";
             
    $query = $ci->db->query($sql, array($jsonPath, $jsonPath));
    $result = $query->row_array();

    return $result;
  }
	
}

?>