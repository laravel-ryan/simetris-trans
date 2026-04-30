<?php

class Master_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

    //grup//
    public function add_group($params=''){
        $data = implode("','", $params);
		$query = $this->ora_call_procedure("add_trans_action_privileges",$params);
        //$query = $this->db->query("call add_trans_action_privileges('".$data."')",false,false);
        return true;
    }

    public function edit_group($params=''){
        $data = implode("','", $params);
        $query = $this->db->query("call edit_trans_action_privileges('".$data."')",false,false);
//        $this->ora_call_procedure('edit_trans_action_privileges', array(
//            ':p_group_id' => 'edit', 
//            ':p_name_group' => $data['kode'], 
//            ':p_ket_group' => $data['nama'], 
//            ':p_kode_instalasi' => $data['kode_propinsi'], 
//            ':p_instalasi_ply' => $data['is_aktif'], 
//            ':p_parameter' => $data['is_aktif'], 
//            ':p_data_length' => $data['is_aktif'], 
//            ':puserupdate' => $data['user_update']));
        return true;
    }

    public function get_group($groupid=''){
        if (!empty($groupid)) {
            $this->db->where('mg_id',$groupid);    
        }
        $this->db->select('*');
        $this->db->from('mst_group');
        $this->db->join('trans_privileges', 'mst_group.mg_id = trans_privileges.mst_group_mg_id','left');
        $this->db->join('mst_application', 'mst_application.ma_id = trans_privileges.mst_application_ma_id','left');
        $sql = $this->db->get()->result();
        return $sql;
    }

    public function list_group(){
        $sql = $this->db->get('mst_group')->result();
        return $sql;   
    }

    //user//
    public function proc_user($params){
        $query = $this->ora_call_procedure('sp_user', $params);
        if ($query) {
            return true;
        }else{
            return false;
        }
    }

    public function get_users(){
        $this->db->select('*');
        $this->db->from('mst_user');
        $this->db->join('mst_group', 'mst_group.mg_id = mst_user.mst_group_mg_id');
        $sql = $this->db->get()->result();
        return $sql;
    }

    public function get_user($id){
        $this->db->select('mu.*');
        $this->db->select("1 as total_days", false);
        $this->db->from('mst_user mu');
        // $this->db->join('hist_ubah_password_user hupu', 'mu.mu_userid = hupu.mst_user_mu_userid', 'left');
        $this->db->where('mu.mu_userid',$id);
        $sql = $this->db->get()->result();
        return $sql;
    }

    //unit//
    public function list_unit(){
        $sql = $this->db->get('mst_unit')->result();
        return $sql;   
    }

    //application//
    public function list_application(){
        $sql = $this->db->get('mst_application')->result();
        return $sql;   
    }

    public function list_modul($id_app){
        $this->db->where('mm_ma_id',$id_app);
        $this->db->where('mm_parent',0);
        $sql = $this->db->get('mst_modul')->result();
        return $sql;   
    }

    public function list_sub_modul($id_modul){
        $this->db->where('mm_parent',$id_modul);
        $sql = $this->db->get('mst_modul')->result();
        return $sql;   
    }
}