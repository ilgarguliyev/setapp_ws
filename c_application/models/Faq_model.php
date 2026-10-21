<?php

class Faq_model extends CI_Model{

  public function __construct(){
    parent::__construct();
  }

  public function getFaq(){
    $lang = $this->Crud_model->getLanguage();
    $jsonPath = '$."'.$lang['id'].'"';

    $ci = & get_instance();
    $sql = "SELECT `setapp_faq`.`id`,
                  JSON_UNQUOTE(JSON_EXTRACT(`setapp_faq`.`question`, ?)) AS question,
                  JSON_UNQUOTE(JSON_EXTRACT(`setapp_faq`.`answer`, ?)) AS answer,
                `setapp_faq`.`priority`
            FROM `setapp_faq`
            ORDER BY `setapp_faq`.`priority` asc ";
            
    $query = $ci->db->query($sql, array($jsonPath, $jsonPath));
    $result = $query->result_array();

    return $result;
  }
	
}

?>