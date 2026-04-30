<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_tindakan_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_jenis_tindakan() {
		$this->db->select('RJTIND_KODE, RJTIND_NAMA, RJTIND_ISAKTIF');
		$this->db->order_by('RJTIND_KODE','asc');
		$qry = $this->db->get('REF_JENIS_TINDAKAN');
        return $qry;
    }
	
	function get_jenis_tindakan_by_id($id){
		$this->db->select('RJTIND_KODE, RJTIND_NAMA, RJTIND_ISAKTIF');
        $qry = $this->db->get_where('REF_JENIS_TINDAKAN', array('RJTIND_KODE' => $id));
        return $qry;
	}
	
	function get_jenis_tindakan_by_name($name){
		$this->db->select('RJTIND_KODE, RJTIND_NAMA, RJTIND_ISAKTIF');
		$this->db->like('lower(RJTIND_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_JENIS_TINDAKAN');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_JENIS_TINDAKAN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJTIND_KODE', $id);
		$qry = $this->db->update('REF_JENIS_TINDAKAN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_TINDAKAN', array('RJTIND_KODE' => $id)); 
		return "1";
    }
}