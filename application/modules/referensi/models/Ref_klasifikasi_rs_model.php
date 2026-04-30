<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_klasifikasi_rs_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_klasifikasi_rs() {
		$this->db->select('RKRS_KODE, RKRS_NAMA, RKRS_ISAKTIF');
		$this->db->order_by('RKRS_KODE','asc');
		$qry = $this->db->get('REF_KLASIFIKASI_RS');
        return $qry;
    }
	
	function get_klasifikasi_rs_by_id($id){
		$this->db->select('RKRS_KODE, RKRS_NAMA, RKRS_ISAKTIF');
        $qry = $this->db->get_where('REF_KLASIFIKASI_RS', array('RKRS_KODE' => $id));
        return $qry;
	}
	
	function get_klasifikasi_rs_by_name($name){
		$this->db->select('RKRS_KODE, RKRS_NAMA, RKRS_ISAKTIF');
		$this->db->like('lower(RKRS_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_KLASIFIKASI_RS');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_KLASIFIKASI_RS', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RKRS_KODE', $id);
		$qry = $this->db->update('REF_KLASIFIKASI_RS', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_KLASIFIKASI_RS', array('RKRS_KODE' => $id)); 
		return "1";
    }
}