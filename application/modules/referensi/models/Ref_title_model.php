<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_title_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_title() {
		$this->db->select('RTTL_KODE, RTTL_NAMA, RTTL_ISAKTIF, RTTL_GENDER');
		$qry = $this->db->get('REF_TITLE');
        return $qry;
    }
	
	function get_title_by_id($id){
		$this->db->select('RTTL_KODE, RTTL_NAMA, RTTL_ISAKTIF, RTTL_GENDER');
        $qry = $this->db->get_where('REF_TITLE', array('RTTL_KODE' => $id));
        return $qry;
	}
	
	function get_title_by_name($name){
		$this->db->select('RTTL_KODE, RTTL_NAMA, RTTL_ISAKTIF, RTTL_GENDER');
		$this->db->like('lower(RTTL_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_TITLE');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_TITLE', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RTTL_KODE', $id);
		$qry = $this->db->update('REF_TITLE', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_TITLE', array('RTTL_KODE' => $id)); 
		return "1";
    }
}