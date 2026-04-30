<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_perujuk_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_jenis_perujuk() {
		$this->db->select('RJP_KODE, RJP_NAMA, RJP_ISAKTIF');
		$qry = $this->db->get('REF_JENIS_PERUJUK');
        return $qry;
    }
	
	function get_jenis_perujuk_by_id($id){
		$this->db->select('RJP_KODE, RJP_NAMA, RJP_ISAKTIF');
        $qry = $this->db->get_where('REF_JENIS_PERUJUK', array('RJP_KODE' => $id));
        return $qry;
	}
	
	function get_jenis_perujuk_by_name($name){
		$this->db->select('RJP_KODE, RJP_NAMA, RJP_ISAKTIF');
		$this->db->like('RJP_NAMA', $name);
		$qry = $this->db->get('REF_JENIS_PERUJUK');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_JENIS_PERUJUK', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJP_KODE', $id);
		$qry = $this->db->update('REF_JENIS_PERUJUK', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_PERUJUK', array('RJP_KODE' => $id)); 
		return "1";
    }
}