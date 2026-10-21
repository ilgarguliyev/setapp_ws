<?php

class Terms_condition_model extends CI_Model{

  public function __construct(){
    parent::__construct();
  }

  public function getTermsCondition(){
    $lang = $this->Crud_model->getLanguage();
    $jsonPath = '$."'.$lang['id'].'"';

    $ci = & get_instance();
    $sql = "SELECT JSON_UNQUOTE(JSON_EXTRACT(`setapp_terms_condition`.`title`, ?)) AS title,
                  JSON_UNQUOTE(JSON_EXTRACT(`setapp_terms_condition`.`text`, ?)) AS text
             FROM `setapp_terms_condition`";
             
    $query = $ci->db->query($sql, array($jsonPath, $jsonPath));
    $result = $query->row_array();

    return $result;
  }
	
}

?>