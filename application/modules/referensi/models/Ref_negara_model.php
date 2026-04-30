<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_negara_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_negara() {
		$this->db->select('RNE_KODE, RNE_NAMA, RNE_ISAKTIF');
		$qry = $this->db->get('REF_NEGARA');
        return $qry;
    }
	
	function get_negara_by_id($id){
		$this->db->select('RNE_KODE, RNE_NAMA, RNE_ISAKTIF');
        $qry = $this->db->get_where('REF_NEGARA', array('RNE_KODE' => $id));
        return $qry;
	}
	
	function get_negara_by_name($name){
		$this->db->select('RNE_KODE, RNE_NAMA, RNE_ISAKTIF');
		$this->db->like('RNE_NAMA', $name);
		$qry = $this->db->get('REF_NEGARA');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_NEGARA', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RNE_KODE', $id);
		$qry = $this->db->update('REF_NEGARA', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_NEGARA', array('RNE_KODE' => $id)); 
		return "1";
    }
}