<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_shift_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_jenis_shift() {
		$this->db->select('RJS_KODE, RJS_NAMA, RJS_ISAKTIF');
		$this->db->order_by('RJS_KODE','asc');
		$qry = $this->db->get('REF_JENIS_SHIFT');
        return $qry;
    }
	
	function get_jenis_shift_by_id($id){
		$this->db->select('RJS_KODE, RJS_NAMA, RJS_ISAKTIF');
        $qry = $this->db->get_where('REF_JENIS_SHIFT', array('RJS_KODE' => $id));
        return $qry;
	}
	
	function get_jenis_shift_by_name($name){
		$this->db->select('RJS_KODE, RJS_NAMA, RJS_ISAKTIF');
		$this->db->like('lower(RJS_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_JENIS_SHIFT');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_JENIS_SHIFT', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJS_KODE', $id);
		$qry = $this->db->update('REF_JENIS_SHIFT', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_SHIFT', array('RJS_KODE' => $id)); 
		return "1";
    }
}