<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_kasus_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_jenis_kasus() {
		$this->db->select('RJKS_KODE, RJKS_NAMA, RJKS_ISAKTIF');
		$qry = $this->db->get('REF_JENIS_KASUS');
        return $qry;
    }
	
	function get_jenis_kasus_by_id($id){
		$this->db->select('RJKS_KODE, RJKS_NAMA, RJKS_ISAKTIF');
        $qry = $this->db->get_where('REF_JENIS_KASUS', array('RJKS_KODE' => $id));
        return $qry;
	}
	
	function get_jenis_kasus_by_name($name){
		$this->db->select('RJKS_KODE, RJKS_NAMA, RJKS_ISAKTIF');
		$this->db->like('RJKS_NAMA', $name);
		$qry = $this->db->get('REF_JENIS_KASUS');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_JENIS_KASUS', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJKS_KODE', $id);
		$qry = $this->db->update('REF_JENIS_KASUS', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_KASUS', array('RJKS_KODE' => $id)); 
		return "1";
    }
}