<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_diagnosa_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_jenis_diagnosa() {
		$this->db->select('RJDIAG_KODE, RJDIAG_NAMA, RJDIAG_ISAKTIF');
		$qry = $this->db->get('REF_JENIS_DIAGNOSA');
        return $qry;
    }
	
	function get_jenis_diagnosa_by_id($id){
		$this->db->select('RJDIAG_KODE, RJDIAG_NAMA, RJDIAG_ISAKTIF');
        $qry = $this->db->get_where('REF_JENIS_DIAGNOSA', array('RJDIAG_KODE' => $id));
        return $qry;
	}
	
	function get_jenis_diagnosa_by_name($name){
		$this->db->select('RJDIAG_KODE, RJDIAG_NAMA, RJDIAG_ISAKTIF');
		$this->db->like('lower(RJDIAG_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_JENIS_DIAGNOSA');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_JENIS_DIAGNOSA', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJDIAG_KODE', $id);
		$qry = $this->db->update('REF_JENIS_DIAGNOSA', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_DIAGNOSA', array('RJDIAG_KODE' => $id)); 
		return "1";
    }
}