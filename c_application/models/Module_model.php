<?php

class Module_model extends CI_Model{

  public function __construct(){
    parent::__construct();
  }

  public function getAll(){
    $lang = $this->Crud_model->getLanguage();
    $jsonPath = '$."'.$lang['id'].'"';

    $ci = & get_instance();
    $sql = "SELECT `setapp_module`.`id`,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_module`.`slug`, ?)) AS slug,
                `setapp_module`.`icon_class`,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_module`.`name`, ?)) AS name,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_module`.`description`, ?)) AS description,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_module`.`text`, ?)) AS text,
                `setapp_module`.`priority`
            FROM `setapp_module`
            ORDER BY `setapp_module`.`priority` asc ";

    $query = $ci->db->query($sql, array($jsonPath, $jsonPath, $jsonPath, $jsonPath));
    $result = $query->result_array();

    return $result;
  }

  public function getSlugsByModuleId($id){
    $ci = & get_instance();
    $sql = "SELECT `slug` FROM `setapp_module` WHERE `id` = ? LIMIT 1";
    $query = $ci->db->query($sql, array($id));
    $row = $query->row_array();
    if(!$row || empty($row['slug'])) return array();

    $slugs = json_decode($row['slug'], true);
    if(!is_array($slugs)) return array();

    $languages = $ci->Crud_model->getAllActiveLanguage();
    $out = array();
    foreach($languages as $l){
      if(!empty($slugs[$l['id']])) $out[$l['code']] = $slugs[$l['id']];
    }
    return $out;
  }

  public function getAllSlugsPerLanguage(){
    $ci = & get_instance();
    $sql = "SELECT `id`, `slug` FROM `setapp_module` ORDER BY `priority` ASC";
    $query = $ci->db->query($sql);
    $rows = $query->result_array();

    $languages = $ci->Crud_model->getAllActiveLanguage();
    $out = array();
    foreach($rows as $r){
      $slugs = json_decode($r['slug'], true);
      if(!is_array($slugs)) continue;
      $perLang = array();
      foreach($languages as $l){
        if(!empty($slugs[$l['id']])) $perLang[$l['code']] = $slugs[$l['id']];
      }
      if(!empty($perLang)) $out[$r['id']] = $perLang;
    }
    return $out;
  }

  public function getBySlug($slug){
    $lang = $this->Crud_model->getLanguage();
    $jsonPath = '$."'.$lang['id'].'"';

    $ci = & get_instance();
    $sql = "SELECT `setapp_module`.`id`,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_module`.`slug`, ?)) AS slug,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_module`.`meta_title`, ?)) AS meta_title,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_module`.`meta_description`, ?)) AS meta_description,
                `setapp_module`.`icon_class`,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_module`.`name`, ?)) AS name,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_module`.`description`, ?)) AS description,
                JSON_UNQUOTE(JSON_EXTRACT(`setapp_module`.`text`, ?)) AS text
            FROM `setapp_module`
           HAVING `slug` = ?
            LIMIT 1 ";

    $query = $ci->db->query($sql, array($jsonPath, $jsonPath, $jsonPath, $jsonPath, $jsonPath, $jsonPath, $slug));
    $result = $query->row_array();

    return $result;
  }

}
