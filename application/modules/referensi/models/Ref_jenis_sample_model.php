<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_sample_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_jenis_sample() {
		$this->db->select('RJSMPL_KODE, RJSMPL_NAMA, RJSMPL_ISAKTIF');
		$this->db->order_by('RJSMPL_KODE','asc');
		$qry = $this->db->get('REF_JENIS_SAMPLE');
        return $qry;
    }
	
	function get_jenis_sample_by_id($id){
		$this->db->select('RJSMPL_KODE, RJSMPL_NAMA, RJSMPL_ISAKTIF');
        $qry = $this->db->get_where('REF_JENIS_SAMPLE', array('RJSMPL_KODE' => $id));
        return $qry;
	}
	
	function get_jenis_sample_by_name($name){
		$this->db->select('RJSMPL_KODE, RJSMPL_NAMA, RJSMPL_ISAKTIF');
		$this->db->like('lower(RJSMPL_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_JENIS_SAMPLE');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_JENIS_SAMPLE', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJSMPL_KODE', $id);
		$qry = $this->db->update('REF_JENIS_SAMPLE', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_SAMPLE', array('RJSMPL_KODE' => $id)); 
		return "1";
    }
}