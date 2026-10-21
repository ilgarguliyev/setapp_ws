<?php

class About_model extends CI_Model{

  public function __construct(){
    parent::__construct();
  }

  public function getAbout(){
    $lang = $this->Crud_model->getLanguage();
    $jsonPath = '$."'.$lang['id'].'"';

    $ci = & get_instance();
    $sql = "SELECT JSON_UNQUOTE(JSON_EXTRACT(`setapp_about`.`title`, ?)) AS title,
                    JSON_UNQUOTE(JSON_EXTRACT(`setapp_about`.`text`, ?)) AS text
            FROM `setapp_about`";

    $query = $ci->db->query($sql, array($jsonPath, $jsonPath));
    $result = $query->row_array();

    return $result;
  }

}
