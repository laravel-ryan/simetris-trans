<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_status_pasien_inos_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_status_pasien_inos() {
		$this->db->select('RSPI_KODE, RSPI_NAMA, RSPI_ISAKTIF');
		$this->db->order_by('RSPI_KODE','asc');
		$qry = $this->db->get('REF_STATUS_PASIEN_INOS');
        return $qry;
    }
	
	function get_status_pasien_inos_by_id($id){
		$this->db->select('RSPI_KODE, RSPI_NAMA, RSPI_ISAKTIF');
        $qry = $this->db->get_where('REF_STATUS_PASIEN_INOS', array('RSPI_KODE' => $id));
        return $qry;
	}
	
	function get_status_pasien_inos_by_name($name){
		$this->db->select('RSPI_KODE, RSPI_NAMA, RSPI_ISAKTIF');
		$this->db->like('lower(RSPI_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_STATUS_PASIEN_INOS');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_STATUS_PASIEN_INOS', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RSPI_KODE', $id);
		$qry = $this->db->update('REF_STATUS_PASIEN_INOS', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_STATUS_PASIEN_INOS', array('RSPI_KODE' => $id)); 
		return "1";
    }
}