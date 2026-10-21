<?php

class Step_model extends CI_Model{

  public function __construct(){
    parent::__construct();
  }

  public function getAll(){
    $lang = $this->Crud_model->getLanguage();
    $jsonPath = '$."'.$lang['id'].'"';

    $ci = & get_instance();
    $sql = "SELECT `setapp_step`.`id`,
                `setapp_step`.`icon_class`,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_step`.`title`, ?)) AS title,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_step`.`text`, ?)) AS text,
                `setapp_step`.`priority`
            FROM `setapp_step`
            ORDER BY `setapp_step`.`priority` asc ";

    $query = $ci->db->query($sql, array($jsonPath, $jsonPath));
    $result = $query->result_array();

    return $result;
  }

}
