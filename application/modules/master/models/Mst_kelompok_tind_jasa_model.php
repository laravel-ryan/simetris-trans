<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_kelompok_tind_jasa_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_kelompok_tind_jasa() {
		$this->db->select('MKTINDJ_KODE, MKTINDJ_NAMA, MKTINDJ_ISAKTIF');
		$this->db->order_by('MKTINDJ_KODE','asc');
		$qry = $this->db->get('MST_KELOMPOK_TIND_JASA');
        return $qry;
    }
	
	function get_kelompok_tind_jasa_by_id($id){
		$this->db->select('MKTINDJ_KODE, MKTINDJ_NAMA, MKTINDJ_ISAKTIF');
        $qry = $this->db->get_where('MST_KELOMPOK_TIND_JASA', array('MKTINDJ_KODE' => $id));
        return $qry;
	}
	
	function get_kelompok_tind_jasa_by_name($name){
		$this->db->select('MKTINDJ_KODE, MKTINDJ_NAMA, MKTINDJ_ISAKTIF');
		$this->db->like('lower(MKTINDJ_NAMA)', strtolower($name));
		$qry = $this->db->get('MST_KELOMPOK_TIND_JASA');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('MST_KELOMPOK_TIND_JASA', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MKTINDJ_KODE', $id);
		$qry = $this->db->update('MST_KELOMPOK_TIND_JASA', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_KELOMPOK_TIND_JASA', array('MKTINDJ_KODE' => $id)); 
		return "1";
    }
}