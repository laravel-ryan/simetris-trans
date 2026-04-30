<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_kode_kesan_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_kode_kesan() {
		$this->db->select('RKKESAN_KODE, RKKESAN_NAMA, RKKESAN_DESC, RKKESAN_ISAKTIF');
		$this->db->order_by('RKKESAN_KODE','asc');
		$qry = $this->db->get('REF_KODE_KESAN');
        return $qry;
    }
	
	function get_kode_kesan_by_id($id){
		$this->db->select('RKKESAN_KODE, RKKESAN_NAMA, RKKESAN_DESC, RKKESAN_ISAKTIF');
        $qry = $this->db->get_where('REF_KODE_KESAN', array('RKKESAN_KODE' => $id));
        return $qry;
	}
	
	function get_kode_kesan_by_name($name){
		$this->db->select('RKKESAN_KODE, RKKESAN_NAMA, RKKESAN_DESC, RKKESAN_ISAKTIF');
		$this->db->like('lower(RKKESAN_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_KODE_KESAN');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_KODE_KESAN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RKKESAN_KODE', $id);
		$qry = $this->db->update('REF_KODE_KESAN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_KODE_KESAN', array('RKKESAN_KODE' => $id)); 
		return "1";
    }
}