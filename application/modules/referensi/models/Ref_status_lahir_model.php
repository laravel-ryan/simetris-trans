<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_status_lahir_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_status_lahir() {
		$this->db->select('RSL_KODE, RSL_NAMA, RSL_ISAKTIF');
		$this->db->order_by('RSL_KODE','asc');
		$qry = $this->db->get('REF_STATUS_LAHIR');
        return $qry;
    }
	
	function get_status_lahir_by_id($id){
		$this->db->select('RSL_KODE, RSL_NAMA, RSL_ISAKTIF');
        $qry = $this->db->get_where('REF_STATUS_LAHIR', array('RSL_KODE' => $id));
        return $qry;
	}
	
	function get_status_lahir_by_name($name){
		$this->db->select('RSL_KODE, RSL_NAMA, RSL_ISAKTIF');
		$this->db->like('lower(RSL_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_STATUS_LAHIR');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_STATUS_LAHIR', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RSL_KODE', $id);
		$qry = $this->db->update('REF_STATUS_LAHIR', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_STATUS_LAHIR', array('RSL_KODE' => $id)); 
		return "1";
    }
}