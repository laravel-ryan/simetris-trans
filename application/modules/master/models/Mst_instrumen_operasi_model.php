<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_instrumen_operasi_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_instrumen_operasi() {
		$this->db->select('MIOPR_KODE, MIOPR_NAMA, MIOPR_DESC, MIOPR_FUNGSI, MIOPR_ISAKTIF');
		$this->db->order_by('MIOPR_KODE','asc');
		$qry = $this->db->get('MST_INSTRUMEN_OPERASI');
        return $qry;
    }
	
	function get_instrumen_operasi_by_id($id){
		$this->db->select('MIOPR_KODE, MIOPR_NAMA, MIOPR_DESC, MIOPR_FUNGSI, MIOPR_ISAKTIF');
        $qry = $this->db->get_where('MST_INSTRUMEN_OPERASI', array('MIOPR_KODE' => $id));
        return $qry;
	}
	
	function get_instrumen_operasi_by_name($name){
		$this->db->select('MIOPR_KODE, MIOPR_NAMA, MIOPR_DESC, MIOPR_FUNGSI, MIOPR_ISAKTIF');
		$this->db->like('lower(MIOPR_NAMA)', strtolower($name));
		$qry = $this->db->get('MST_INSTRUMEN_OPERASI');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('MST_INSTRUMEN_OPERASI', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MIOPR_KODE', $id);
		$qry = $this->db->update('MST_INSTRUMEN_OPERASI', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_INSTRUMEN_OPERASI', array('MIOPR_KODE' => $id)); 
		return "1";
    }
}