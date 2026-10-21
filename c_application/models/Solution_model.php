<?php

class Solution_model extends CI_Model{

  public function __construct(){
    parent::__construct();
  }

  public function getAll(){
    $lang = $this->Crud_model->getLanguage();
    $jsonPath = '$."'.$lang['id'].'"';

    $ci = & get_instance();
    $sql = "SELECT `setapp_solution`.`id`,
                `setapp_solution`.`icon_class`,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_solution`.`name`, ?)) AS name,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_solution`.`description`, ?)) AS description,
                `setapp_solution`.`priority`
            FROM `setapp_solution`
            ORDER BY `setapp_solution`.`priority` asc ";

    $query = $ci->db->query($sql, array($jsonPath, $jsonPath));
    $result = $query->result_array();

    return $result;
  }

}
