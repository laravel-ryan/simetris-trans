<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_kategori_status_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_kategori_status() {
		$this->db->select('RKATS_KODE, RKATS_NAMA, RKATS_ISAKTIF');
		$this->db->order_by('RKATS_KODE','asc');
		$qry = $this->db->get('REF_KATEGORI_STATUS');
        return $qry;
    }
	
	function get_kategori_status_by_id($id){
		$this->db->select('RKATS_KODE, RKATS_NAMA, RKATS_ISAKTIF');
        $qry = $this->db->get_where('REF_KATEGORI_STATUS', array('RKATS_KODE' => $id));
        return $qry;
	}
	
	function get_ategori_status_by_name($name){
		$this->db->select('RKATS_KODE, RKATS_NAMA, RKATS_ISAKTIF');
		$this->db->like('lower(RKATS_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_KATEGORI_STATUS');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_KATEGORI_STATUS', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RKATS_KODE', $id);
		$qry = $this->db->update('REF_KATEGORI_STATUS', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_KATEGORI_STATUS', array('RKATS_KODE' => $id)); 
		return "1";
    }
}