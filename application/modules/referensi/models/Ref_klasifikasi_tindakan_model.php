<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_klasifikasi_tindakan_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_klasifikasi_tindakan() {
		$this->db->select('RKTIND_KODE, RKTIND_NAMA, RKTIND_ISAKTIF');
		$this->db->order_by('RKTIND_KODE','asc');
		$qry = $this->db->get('REF_KLASIFIKASI_TINDAKAN');
        return $qry;
    }
	
	function get_klasifikasi_tindakan_by_id($id){
		$this->db->select('RKTIND_KODE, RKTIND_NAMA, RKTIND_ISAKTIF');
        $qry = $this->db->get_where('REF_KLASIFIKASI_TINDAKAN', array('RKTIND_KODE' => $id));
        return $qry;
	}
	
	function get_klasifikasi_tindakan_by_name($name){
		$this->db->select('RKTIND_KODE, RKTIND_NAMA, RKTIND_ISAKTIF');
		$this->db->like('lower(RKTIND_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_KLASIFIKASI_TINDAKAN');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_KLASIFIKASI_TINDAKAN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RKTIND_KODE', $id);
		$qry = $this->db->update('REF_KLASIFIKASI_TINDAKAN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_KLASIFIKASI_TINDAKAN', array('RKTIND_KODE' => $id)); 
		return "1";
    }
}