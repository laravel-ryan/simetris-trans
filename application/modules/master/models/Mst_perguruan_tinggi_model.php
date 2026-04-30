<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_perguruan_tinggi_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_perguruan_tinggi() {
		$this->db->select('MPTI_KODE, MPTI_NAMA, MPTI_ISAKTIF');
		$this->db->order_by('MPTI_KODE','asc');
		$qry = $this->db->get('MST_PERGURUAN_TINGGI');
        return $qry;
    }
	
	function get_perguruan_tinggi_by_id($id){
		$this->db->select('MPTI_KODE, MPTI_NAMA, MPTI_ISAKTIF');
        $qry = $this->db->get_where('MST_PERGURUAN_TINGGI', array('MPTI_KODE' => $id));
        return $qry;
	}
	
	function get_perguruan_tinggi_by_name($name){
		$this->db->select('MPTI_KODE, MPTI_NAMA, MPTI_ISAKTIF');
		$this->db->like('lower(MPTI_NAMA)', strtolower($name));
		$qry = $this->db->get('MST_PERGURUAN_TINGGI');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('MST_PERGURUAN_TINGGI', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MPTI_KODE', $id);
		$qry = $this->db->update('MST_PERGURUAN_TINGGI', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_PERGURUAN_TINGGI', array('MPTI_KODE' => $id)); 
		return "1";
    }
}