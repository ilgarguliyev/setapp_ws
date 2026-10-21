<?php

class About_principle_model extends CI_Model{

  public function __construct(){
    parent::__construct();
  }

  public function getAll(){
    $lang = $this->Crud_model->getLanguage();
    $jsonPath = '$."'.$lang['id'].'"';

    $ci = & get_instance();
    $sql = "SELECT `setapp_about_principle`.`id`,
                `setapp_about_principle`.`icon`,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_about_principle`.`title`, ?)) AS title,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_about_principle`.`text`, ?)) AS text,
                `setapp_about_principle`.`priority`
            FROM `setapp_about_principle`
            ORDER BY `setapp_about_principle`.`priority` asc ";

    $query = $ci->db->query($sql, array($jsonPath, $jsonPath));
    $result = $query->result_array();

    return $result;
  }

}
