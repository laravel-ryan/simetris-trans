<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_status_pegawai_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_statuspegawai() {
		$this->db->select();
		$this->db->from('REF_STATUS_PEGAWAI');
		$this->db->order_by('RJPG_KODE','asc');
		$qry = $this->db->get();
		return $qry;
    }
	
	function insert($data) {
		$qry = $this->db->insert('REF_STATUS_PEGAWAI', $data);
		return "1";
    }
	
	function update($data, $id) {
		$this->db->where('RJPG_KODE', $id);
		$qry = $this->db->update('REF_STATUS_PEGAWAI', $data); 
		return "1";
    }
	
	//UNTUK TAMPIL DATA EDIT
	function get_statuspegawai_by_id($id) {
		$this->db->select();
		$qry = $this->db->get_where ('REF_STATUS_PEGAWAI',array('RJPG_KODE' => $id));
		return $qry;
	}
	
	//untuk delete
	function delete($id) {
        $this->db->delete('REF_STATUS_PEGAWAI', array('RJPG_KODE' => $id)); 
		return "1";
    }
	
	function view_statuspegawai($key) {
		$this->db->select();
		$this->db->from('REF_STATUS_PEGAWAI');
		$this->db->like('lower(RJPG_NAMA)', strtolower($key));
		$qry = $this->db->get();
		return $qry;
    }
	
}