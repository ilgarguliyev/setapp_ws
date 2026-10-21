<?php

class Contact_point_model extends CI_Model{

  public function __construct(){
    parent::__construct();
  }

  public function getAll(){
    $lang = $this->Crud_model->getLanguage();
    $jsonPath = '$."'.$lang['id'].'"';

    $ci = & get_instance();
    $sql = "SELECT `setapp_contact_point`.`id`,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_contact_point`.`text`, ?)) AS text,
                `setapp_contact_point`.`priority`
            FROM `setapp_contact_point`
            ORDER BY `setapp_contact_point`.`priority` asc ";

    $query = $ci->db->query($sql, array($jsonPath));
    $result = $query->result_array();

    return $result;
  }

}
