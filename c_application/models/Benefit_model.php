<?php

class Benefit_model extends CI_Model{

  public function __construct(){
    parent::__construct();
  }

  public function getAll(){
    $lang = $this->Crud_model->getLanguage();
    $jsonPath = '$."'.$lang['id'].'"';

    $ci = & get_instance();
    $sql = "SELECT `setapp_benefit`.`id`,
                `setapp_benefit`.`icon_class`,
                `setapp_benefit`.`gradient`,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_benefit`.`title`, ?)) AS title,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_benefit`.`text`, ?)) AS text,
                `setapp_benefit`.`priority`
            FROM `setapp_benefit`
            ORDER BY `setapp_benefit`.`priority` asc ";

    $query = $ci->db->query($sql, array($jsonPath, $jsonPath));
    $result = $query->result_array();

    return $result;
  }

}
