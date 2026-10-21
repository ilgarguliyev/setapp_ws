<?php

class Crud_model extends CI_Model{

  public function __construct(){
     parent::__construct();
  }

  public function getAll($table,$limit = false, $offset = 0, $orderby = false){
    $ci = get_instance();
    if($limit != false) {
        $ci->db->limit($limit, $offset);
    }
    if ($orderby != false) {
        $ci->db->order_by($orderby);
    }
    $ci->db->from($table);
    $query = $ci->db->get();
    $result = $query->result_array();

    return $result;
  }

  public function getAllFor($table,$field,$value,$limit = false, $offset = 0, $orderby = false){
    $ci = get_instance();
	  if($limit != false) {
        $ci->db->limit($limit, $offset);
    }
    if ($orderby != false) {
        $ci->db->order_by($orderby);
    }
    $ci->db->from($table);
    $ci->db->where($field,$value);
    $query = $ci->db->get();
    $result = $query->result_array();

    return $result;
  }

  public function getByField($table,$field,$value){
    $ci = get_instance();
    $ci->db->select('*');
    $ci->db->from($table);
    $ci->db->where($field,$value);
    $query = $ci->db->get();
    $result = $query->row_array();

    return $result;
  }

  public function getByTwoField($table,$field1,$value1,$field2,$value2){
    $ci = get_instance();
    $ci->db->select('*');
    $ci->db->from($table);
    $ci->db->where($field1,$value1);
    $ci->db->where($field2,$value2);
    $query = $ci->db->get();
    $result = $query->row_array();

    return $result;
  }

  public function getByFieldWithDifference($table,$field1,$value1,$field2,$value2){
    $ci = get_instance();
    $ci->db->select('*');
    $ci->db->from($table);
    $ci->db->where($field1,$value1);
    $ci->db->where($field2.'!=',$value2);
    $query = $ci->db->get();
    $result = $query->row_array();

    return $result;
  }

  public function insert($table,$data){
    $ci = & get_instance();
    $ci->db->insert($table, $data);

    return $ci->db->insert_id();
  }

  public function update($table,$data,$condition){
    $ci = & get_instance();
    $query = $ci->db->update($table, $data, $condition);

    return $query;
  }

  public function deleteByField($table,$field,$value){
    $ci = get_instance();
    $ci->db->where($field,$value);
    $ci->db->delete($table);

    return true;
  }
  
  public function count($table){
    $ci = get_instance();
    $ci->db->from($table);
    $result = $ci->db->count_all_results();

    return $result;
  }

  public function countByField($table,$field,$value){
   $ci = get_instance();
   $ci->db->where($field,$value);
   $ci->db->from($table);
   $result = $ci->db->count_all_results();

   return $result;
  }

  public function getAllLanguage(){
    $ci = get_instance();
    $sql = "SELECT `setapp_language`.*,
                    `crud_language`.`name`,
                    `crud_language`.`code`
              FROM `setapp_language`
              INNER JOIN `crud_language`
              ON `crud_language`.`id` = `setapp_language`.`crud_id`
              ORDER BY `setapp_language`.`default` desc ";
    $query = $ci->db->query($sql);
    $result = $query->result_array();

    return $result;
  }

  public function getAllActiveLanguage(){
    $ci = get_instance();
    $sql = "SELECT `setapp_language`.*,
                    `crud_language`.`name`,
                    `crud_language`.`code`
              FROM `setapp_language`
              INNER JOIN `crud_language`
              ON `crud_language`.`id` =  `setapp_language`.`crud_id`
              WHERE `setapp_language`.`status` = 1
              ORDER BY `setapp_language`.`default` desc ";
    $query = $ci->db->query($sql);
    $result = $query->result_array();

    return $result;
  }

  public function getLanguage(){
    $ci = get_instance();
    $sql = "SELECT `setapp_language`.`id`,
                    `crud_language`.`name`,
                    `crud_language`.`code`
              FROM `setapp_language`
              INNER JOIN `crud_language`
              ON `crud_language`.`id` =  `setapp_language`.`crud_id`
              WHERE `setapp_language`.`status` = 1
              AND `crud_language`.`code` = ? ";
    $query = $ci->db->query($sql,$ci->session->userdata('language'));
    $result = $query->row_array();

    return $result;
  }

  public function getPage($page){
    $lang = $this->Crud_model->getLanguage();
    $jsonPath = '$."'.$lang['id'].'"';

    $ci = & get_instance();
    $sql = "SELECT JSON_UNQUOTE(JSON_EXTRACT(`setapp_page`.`meta_title`, ?)) AS meta_title,
                  JSON_UNQUOTE(JSON_EXTRACT(`setapp_page`.`meta_description`, ?)) AS meta_description,
                  JSON_UNQUOTE(JSON_EXTRACT(`setapp_page`.`meta_keywords`, ?)) AS meta_keywords
             FROM `setapp_page`
             WHERE `setapp_page`.`page` = ?";
    $query = $ci->db->query($sql, array($jsonPath, $jsonPath, $jsonPath, $page));
    $result = $query->row_array();

    // Always return a usable array — header.php reads meta_title / meta_description / meta_keywords.
    if(!$result)
        $result = array('meta_title' => ucfirst(str_replace('_', ' ', $page)), 'meta_description' => '', 'meta_keywords' => '');

    if(!isset($result['meta_image'])) $result['meta_image'] = '';

    return $result;
  }
	
  public function getSetting(){
    $lang = $this->Crud_model->getLanguage();
    $jsonPath = '$."'.$lang['id'].'"';

    $ci = & get_instance();
    $sql = "SELECT `setapp_setting`.`logo`,
                  JSON_UNQUOTE(JSON_EXTRACT(`setapp_setting`.`logo_alt`, ?)) AS logo_alt,
                  `setapp_setting`.`white_logo`,
                  JSON_UNQUOTE(JSON_EXTRACT(`setapp_setting`.`white_logo_alt`, ?)) AS white_logo_alt,
                  `setapp_setting`.`login_image`,
                  `setapp_setting`.`hero_image`,
                  JSON_UNQUOTE(JSON_EXTRACT(`setapp_setting`.`hero_image_alt`, ?)) AS hero_image_alt,
                  `setapp_setting`.`email`,
                  `setapp_setting`.`phone`,
                  JSON_UNQUOTE(JSON_EXTRACT(`setapp_setting`.`name`, ?)) AS name,
                  JSON_UNQUOTE(JSON_EXTRACT(`setapp_setting`.`description`, ?)) AS description,
                  JSON_UNQUOTE(JSON_EXTRACT(`setapp_setting`.`address`, ?)) AS address,
                  `setapp_setting`.`whatsapp`,
                  `setapp_setting`.`instagram`
             FROM `setapp_setting`";
    $query = $ci->db->query($sql, array($jsonPath, $jsonPath, $jsonPath, $jsonPath, $jsonPath, $jsonPath));
    $result = $query->row_array();

    return $result;
  }
}

?>