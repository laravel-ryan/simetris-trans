<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_goldar_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_goldar() {
		$this->db->select('RGD_KODE, RGD_NAMA, RGD_NOURUT, RGD_ISAKTIF');
		$qry = $this->db->get('REF_GOLDAR');
        return $qry;
    }
	
	function get_goldar_by_id($id){
		$this->db->select('RGD_KODE, RGD_NAMA, RGD_NOURUT, RGD_ISAKTIF');
        $qry = $this->db->get_where('REF_GOLDAR', array('RGD_KODE' => $id));
        return $qry;
	}
	
	function get_goldar_by_name($name){
		$this->db->select('RGD_KODE, RGD_NAMA, RGD_NOURUT, RGD_ISAKTIF');
		$this->db->like('lower(RGD_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_GOLDAR');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_GOLDAR', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RGD_KODE', $id);
		$qry = $this->db->update('REF_GOLDAR', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_GOLDAR', array('RGD_KODE' => $id)); 
		return "1";
    }
}
