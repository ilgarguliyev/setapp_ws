<?php

class Auth_model extends CI_Model{

  public function __construct(){
    parent::__construct();
  }

  public function getLogin($email,$password){
    $ci = get_instance();
    $sql = " SELECT `setapp_admin`.* 
            FROM `setapp_admin` 
            WHERE `setapp_admin`.`status` = 1 
            AND `setapp_admin`.`email` = ? ";
    $query = $ci->db->query($sql,$email);
    $result = $query->row_array();

    if($result)
     if(password_verify($password,$result['password']))
       return $result;

    return false;
  }
}

?>