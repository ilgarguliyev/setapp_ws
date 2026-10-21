<?php

class Page_model extends CI_Model{

  public function __construct(){
    parent::__construct();
  }

  public function getPage(){
    $lang = $this->Crud_model->getLanguage();
    $jsonPath = '$."'.$lang['id'].'"';

    $ci = & get_instance();
    $sql = "SELECT `setapp_page`.`id`,
                    `setapp_page`.`page`,
                    JSON_UNQUOTE(JSON_EXTRACT(`setapp_page`.`meta_title`, ?)) AS meta_title,
                    JSON_UNQUOTE(JSON_EXTRACT(`setapp_page`.`meta_description`, ?)) AS meta_description,
                    JSON_UNQUOTE(JSON_EXTRACT(`setapp_page`.`meta_keywords`, ?)) AS meta_keywords
            FROM `setapp_page`";

    $query = $ci->db->query($sql, array($jsonPath, $jsonPath, $jsonPath));
    $result = $query->result_array();

    return $result;
  }
	
}

?>