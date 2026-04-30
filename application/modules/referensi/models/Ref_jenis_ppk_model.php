<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_ppk_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_jenis_ppk() {
		$this->db->select('RJPPK_KODE, RJPPK_NAMA, RJPPK_ISAKTIF');
		$qry = $this->db->get('REF_JENIS_PPK');
        return $qry;
    }
	
	function get_jenis_ppk_by_id($id){
		$this->db->select('RJPPK_KODE, RJPPK_NAMA, RJPPK_ISAKTIF');
        $qry = $this->db->get_where('REF_JENIS_PPK', array('RJPPK_KODE' => $id));
        return $qry;
	}
	
	function get_jenis_ppk_by_name($name){
		$this->db->select('RJPPK_KODE, RJPPK_NAMA, RJPPK_ISAKTIF');
		$this->db->like('RJPPK_NAMA', $name);
		$qry = $this->db->get('REF_JENIS_PPK');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_JENIS_PPK', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJPPK_KODE', $id);
		$qry = $this->db->update('REF_JENIS_PPK', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_PPK', array('RJPPK_KODE' => $id)); 
		return "1";
    }
}