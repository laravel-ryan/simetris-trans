<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jns_kartu_nontunai_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_jns_kartu_nontunai() {
		$this->db->select('JKN_KODE, JKN_NAMA, JKN_TIPE, JKN_PERSEN_CHARGE, JKN_ISAKTIF');
		/*$this->db->join('REF_STATUS_RM', 'REF_CARA_KELUAR.REF_STATUS_RM_RSR_KODE=REF_STATUS_RM.RSR_KODE');*/
		$this->db->order_by('JKN_KODE','asc');
		$qry = $this->db->get('REF_JNS_KARTU_NONTUNAI');
        return $qry;
    }
		
	function get_jns_kartu_nontunai_by_id($id){
		$this->db->select('JKN_KODE, JKN_NAMA, JKN_TIPE, JKN_PERSEN_CHARGE, JKN_ISAKTIF');
        $qry = $this->db->get_where('REF_JNS_KARTU_NONTUNAI', array('JKN_KODE' => $id));
        return $qry;
	}
	
	function get_jns_kartu_nontunai_by_name($name){
		$this->db->select('JKN_KODE, JKN_NAMA, JKN_TIPE, JKN_PERSEN_CHARGE, JKN_ISAKTIF');
		/*$this->db->join('REF_STATUS_RM', 'REF_CARA_KELUAR.REF_STATUS_RM_RSR_KODE=REF_STATUS_RM.RSR_KODE');*/
		$this->db->like('lower(JKN_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_JNS_KARTU_NONTUNAI');
        return $qry;
	}
    
	/*function get_kode_status_rm() {
		$this->db->select('RSR_KODE, RSR_NAMA');
		$qry = $this->db->get_where('REF_STATUS_RM',array('RSR_RKATS_KODE' => '04'));
        return $qry;
	}*/
		
    function insert($data) {
		$qry = $this->db->insert('REF_JNS_KARTU_NONTUNAI', $data);
		return "1";
    }
	
    function update($data, $id) {
		$this->db->where('JKN_KODE', $id);
		$qry = $this->db->update('REF_JNS_KARTU_NONTUNAI', $data); 
		return "1";
    }
	
    function delete($id) {
        $this->db->delete('REF_JNS_KARTU_NONTUNAI', array('JKN_KODE' => $id)); 
		return "1";
    }
}