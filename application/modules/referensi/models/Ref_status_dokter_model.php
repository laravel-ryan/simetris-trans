<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_status_dokter_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_status_dokter() {
		$this->db->select('RSD_KODE, RSD_NAMA, RSD_ISAKTIF');
		$this->db->order_by('RSD_KODE','asc');
		$qry = $this->db->get('REF_STATUS_DOKTER');
        return $qry;
    }
	
	function get_status_dokter_by_id($id){
		$this->db->select('RSD_KODE, RSD_NAMA, RSD_ISAKTIF');
        $qry = $this->db->get_where('REF_STATUS_DOKTER', array('RSD_KODE' => $id));
        return $qry;
	}
	
	function get_status_dokter_by_name($name){
		$this->db->select('RSD_KODE, RSD_NAMA, RSD_ISAKTIF');
		$this->db->like('lower(RSD_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_STATUS_DOKTER');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_STATUS_DOKTER', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RSD_KODE', $id);
		$qry = $this->db->update('REF_STATUS_DOKTER', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_STATUS_DOKTER', array('RSD_KODE' => $id)); 
		return "1";
    }
}