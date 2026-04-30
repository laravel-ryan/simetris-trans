<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_jab_fungsional_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_jenis_jab_fungsional() {
		$this->db->select('RJJABF_KODE, RJJABF_NAMA, RJJABF_ISAKTIF');
		$this->db->order_by('RJJABF_KODE','asc');
		$qry = $this->db->get('REF_JENIS_JAB_FUNGSIONAL');
        return $qry;
    }
	
	function get_jenis_jab_fungsional_by_id($id){
		$this->db->select('RJJABF_KODE, RJJABF_NAMA, RJJABF_ISAKTIF');
        $qry = $this->db->get_where('REF_JENIS_JAB_FUNGSIONAL', array('RJJABF_KODE' => $id));
        return $qry;
	}
	
	function get_jenis_jab_fungsional_by_name($name){
		$this->db->select('RJJABF_KODE, RJJABF_NAMA, RJJABF_ISAKTIF');
		$this->db->like('lower(RJJABF_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_JENIS_JAB_FUNGSIONAL');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_JENIS_JAB_FUNGSIONAL', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJJABF_KODE', $id);
		$qry = $this->db->update('REF_JENIS_JAB_FUNGSIONAL', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_JAB_FUNGSIONAL', array('RJJABF_KODE' => $id)); 
		return "1";
    }
}