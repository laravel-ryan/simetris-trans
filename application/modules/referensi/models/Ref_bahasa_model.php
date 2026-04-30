<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_bahasa_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_bahasa() {
		$this->db->select('RBHS_KODE, RBHS_NAMA, RBHS_ISAKTIF');
		$this->db->order_by('RBHS_KODE','asc');
		$qry = $this->db->get('REF_BAHASA');
        return $qry;
    }
	
	function get_bahasa_by_id($id){
		$this->db->select('RBHS_KODE, RBHS_NAMA, RBHS_ISAKTIF');
        $qry = $this->db->get_where('REF_BAHASA', array('RBHS_KODE' => $id));
        return $qry;
	}
	
	function get_bahasa_by_name($name){
		$this->db->select('RBHS_KODE, RBHS_NAMA, RBHS_ISAKTIF');
		$this->db->like('lower(RBHS_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_BAHASA');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_BAHASA', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RBHS_KODE', $id);
		$qry = $this->db->update('REF_BAHASA', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_BAHASA', array('RBHS_KODE' => $id)); 
		return "1";
    }
}