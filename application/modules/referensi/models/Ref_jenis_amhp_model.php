<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_amhp_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_jenis_amhp() {
		$this->db->select('RJAMHP_KODE, RJAMHP_NAMA, RJAMHP_ISAKTIF');
		$this->db->order_by('RJAMHP_KODE','asc');
		$qry = $this->db->get('REF_JENIS_AMHP');
        return $qry;
    }
	
	function get_jenis_amhp_by_id($id){
		$this->db->select('RJAMHP_KODE, RJAMHP_NAMA, RJAMHP_ISAKTIF');
        $qry = $this->db->get_where('REF_JENIS_AMHP', array('RJAMHP_KODE' => $id));
        return $qry;
	}
	
	function get_jenis_amhp_by_name($name){
		$this->db->select('RJAMHP_KODE, RJAMHP_NAMA, RJAMHP_ISAKTIF');
		$this->db->like('lower(RJAMHP_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_JENIS_AMHP');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_JENIS_AMHP', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJAMHP_KODE', $id);
		$qry = $this->db->update('REF_JENIS_AMHP', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_AMHP', array('RJAMHP_KODE' => $id)); 
		return "1";
    }
}