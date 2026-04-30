<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_suku_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_suku() {
		$this->db->select('RSUKU_KODE, RSUKU_NAMA, RSUKU_ISAKTIF');
		$this->db->order_by('RSUKU_KODE','asc');
		$qry = $this->db->get('REF_SUKU');
        return $qry;
    }
	
	function get_suku_by_id($id){
		$this->db->select('RSUKU_KODE, RSUKU_NAMA, RSUKU_ISAKTIF');
        $qry = $this->db->get_where('REF_SUKU', array('RSUKU_KODE' => $id));
        return $qry;
	}
	
	function get_suku_by_name($name){
		$this->db->select('RSUKU_KODE, RSUKU_NAMA, RSUKU_ISAKTIF');
		$this->db->like('lower(RSUKU_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_SUKU');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_SUKU', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RSUKU_KODE', $id);
		$qry = $this->db->update('REF_SUKU', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_SUKU', array('RSUKU_KODE' => $id)); 
		return "1";
    }
}