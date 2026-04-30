<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_icd_o_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_icd_o() {
		$this->db->select('MICDO_KODE, MICDO_NAMA, MICDO_DESC, MICDO_ISAKTIF');
		$this->db->order_by('MICDO_KODE','asc');
		$qry = $this->db->get('MST_ICD_O');
        return $qry;
    }
	
	function get_icd_o_by_id($id){
		$this->db->select('MICDO_KODE, MICDO_NAMA, MICDO_DESC, MICDO_ISAKTIF');
        $qry = $this->db->get_where('MST_ICD_O', array('MICDO_KODE' => $id));
        return $qry;
	}
	
	function get_icd_o_by_name($name){
		$this->db->select('MICDO_KODE, MICDO_NAMA, MICDO_DESC MICDO_ISAKTIF');
		$this->db->like('lower(MICDO_NAMA)', strtolower($name));
		$qry = $this->db->get('MST_ICD_O');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('MST_ICD_O', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MICDO_KODE', $id);
		$qry = $this->db->update('MST_ICD_O', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_ICD_O', array('MICDO_KODE' => $id)); 
		return "1";
    }
}