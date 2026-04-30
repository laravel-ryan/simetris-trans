<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_jenis_operasi_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_jenis_operasi() {
		$this->db->select('MJOPR_KODE, MJOPR_NAMA, MJOPR_DESC, MJOPR_ISAKTIF');
		$this->db->order_by('MJOPR_KODE','asc');
		$qry = $this->db->get('MST_JENIS_OPERASI');
        return $qry;
    }
	
	function get_jenis_operasi_by_id($id){
		$this->db->select('MJOPR_KODE, MJOPR_NAMA, MJOPR_DESC, MJOPR_ISAKTIF');
        $qry = $this->db->get_where('MST_JENIS_OPERASI', array('MJOPR_KODE' => $id));
        return $qry;
	}
	
	function get_jenis_operasi_by_name($name){
		$this->db->select('MJOPR_KODE, MJOPR_NAMA, MJOPR_DESC, MJOPR_ISAKTIF');
		$this->db->like('lower(MJOPR_NAMA)', strtolower($name));
		$qry = $this->db->get('MST_JENIS_OPERASI');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('MST_JENIS_OPERASI', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MJOPR_KODE', $id);
		$qry = $this->db->update('MST_JENIS_OPERASI', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_JENIS_OPERASI', array('MJOPR_KODE' => $id)); 
		return "1";
    }
}