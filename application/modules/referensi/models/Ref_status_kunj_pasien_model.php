<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_status_kunj_pasien_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
	function get_statuskunjpasien() {
        $this->db->select('RSKPAS_KODE, RSKPAS_KATEGORI, RSKPAS_NAMA, RSKPAS_ISAKTIF');
		$this->db->order_by('RSKPAS_KODE','asc');
		$qry = $this->db->get('REF_STATUS_KUNJ_PASIEN');
		//$qry = $this->ora_call_procedure_cursor('VIEW_STATUS_KUNJ_PASIEN', array(":ptipe" => "all", ":pparam" => "", ":pcursor" => ""));
        return $qry;
    }
	
	function insert($data) {
		$qry = $this->db->insert('REF_STATUS_KUNJ_PASIEN', $data);
		return "1";
    }
	
	function update($data, $id) {
		$this->db->where('RSKPAS_KODE', $id);
		$qry = $this->db->update('REF_STATUS_KUNJ_PASIEN', $data); 
		return "1";
    }
	
	function get_statuskunjpasien_by_id($id) {
		$this->db->select('RSKPAS_KODE, RSKPAS_KATEGORI, RSKPAS_NAMA, RSKPAS_ISAKTIF, RSKPAS_USERUPDATE');
        $qry = $this->db->get_where('REF_STATUS_KUNJ_PASIEN', array('RSKPAS_KODE' => $id));
        return $qry;
    }
	
	// public function getAllStatusKunjPasien(){
			// $data = $this->ora_call_procedure_cursor('VIEW_STATUS_KUNJ_PASIEN', array(
				// ':pTipe' => 'all',
				// ':pParam'=>'',
				// ':pCursor'=>''
			// ));
			// return $data;
	// }
	
	function delete($id) {
        $this->db->delete('REF_STATUS_KUNJ_PASIEN', array('RSKPAS_KODE' => $id)); 
		return "1";
    }
	
	function view_statuskunjpasien($key) {
		$this->db->select('RSKPAS_KODE, RSKPAS_KATEGORI, RSKPAS_NAMA, RSKPAS_ISAKTIF, RSKPAS_USERUPDATE');
		$this->db->like('lower(RSKPAS_NAMA)', strtolower($key));
		$qry = $this->db->get('REF_STATUS_KUNJ_PASIEN');
        return $qry;
    }
	
}