<?php

class Master_model extends CI_Model {
    public function __construct() {
        parent::__construct();
        $this->db = $this->load->database('postgre', true);
    }

    public function add_group($params=''){
        $this->db->query("call add_group('".$params[0]."','".$params[1]."','".$params[2]."')",false,false);
        return true;
    }

    public function get_group(){
        $sql = $this->db->query('select *
				from mst_group a
				join trans_privileges b on a.mg_id = b.mst_group_mg_id
				join mst_application c on b.mst_application_ma_id = c.ma_id')->result();
        return $sql;
    }
}