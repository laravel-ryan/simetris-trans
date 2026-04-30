<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_rs_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_jenis_rs() {
		$this->db->select('RJRS_KODE, RJRS_NAMA, RJRS_ISAKTIF');
		$this->db->order_by('RJRS_KODE','asc');
		$qry = $this->db->get('REF_JENIS_RS');
        return $qry;
    }
	
	function get_jenis_rs_by_id($id){
		$this->db->select('RJRS_KODE, RJRS_NAMA, RJRS_ISAKTIF');
        $qry = $this->db->get_where('REF_JENIS_RS', array('RJRS_KODE' => $id));
        return $qry;
	}
	
	function get_jenis_rs_by_name($name){
		$this->db->select('RJRS_KODE, RJRS_NAMA, RJRS_ISAKTIF');
		$this->db->like('lower(RJRS_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_JENIS_RS');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_JENIS_RS', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJRS_KODE', $id);
		$qry = $this->db->update('REF_JENIS_RS', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_RS', array('RJRS_KODE' => $id)); 
		return "1";
    }
}