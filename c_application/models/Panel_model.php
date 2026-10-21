<?php

class Panel_model extends CI_Model{

    public function __construct(){
        parent::__construct();
    }

    public function getOverview(){
        $ci = & get_instance();

        $overview = [];
        $overview['module_total']   = (int) $ci->db->count_all('setapp_module');
        $overview['solution_total'] = (int) $ci->db->count_all('setapp_solution');
        $overview['faq_total']      = (int) $ci->db->count_all('setapp_faq');

        return $overview;
    }
}
