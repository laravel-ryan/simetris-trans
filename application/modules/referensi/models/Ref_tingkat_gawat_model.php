<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_tingkat_gawat_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_tingkat_gawat() {
		$this->db->select('RTGWT_KODE, RTGWT_NAMA, RTGWT_RGB, RTGWT_ISAKTIF, RTGWT_SEVERITY');
		$this->db->order_by('RTGWT_KODE','asc');
		$qry = $this->db->get('REF_TINGKAT_GAWAT');
        return $qry;
    }
	
	function get_tingkat_gawat_by_id($id){
		$this->db->select('RTGWT_KODE, RTGWT_NAMA, RTGWT_RGB, RTGWT_ISAKTIF, RTGWT_SEVERITY');
        $qry = $this->db->get_where('REF_TINGKAT_GAWAT', array('RTGWT_KODE' => $id));
        return $qry;
	}
	
	function get_tingkat_gawat_by_name($name){
		$this->db->select('RTGWT_KODE, RTGWT_NAMA, RTGWT_RGB, RTGWT_ISAKTIF, RTGWT_SEVERITY');
		$this->db->like('lower(RTGWT_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_TINGKAT_GAWAT');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_TINGKAT_GAWAT', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RTGWT_KODE', $id);
		$qry = $this->db->update('REF_TINGKAT_GAWAT', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_TINGKAT_GAWAT', array('RTGWT_KODE' => $id)); 
		return "1";
    }
}