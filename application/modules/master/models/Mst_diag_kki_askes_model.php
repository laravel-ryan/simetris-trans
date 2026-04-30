<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_diag_kki_askes_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_diag_kki_askes() {
		$this->db->select('MDKKIA_KODE, MDKKIA_NAMA, MDKKIA_ISAKTIF');
		$this->db->order_by('MDKKIA_KODE','asc');
		$qry = $this->db->get('MST_DIAG_KKI_ASKES');
        return $qry;
    }
	
	function get_diag_kki_askes_by_id($id){
		$this->db->select('MDKKIA_KODE, MDKKIA_NAMA, MDKKIA_ISAKTIF');
        $qry = $this->db->get_where('MST_DIAG_KKI_ASKES', array('MDKKIA_KODE' => $id));
        return $qry;
	}
	
	function get_diag_kki_askes_by_name($name){
		$this->db->select('MDKKIA_KODE, MDKKIA_NAMA, MDKKIA_ISAKTIF');
		$this->db->like('lower(MDKKIA_NAMA)', strtolower($name));
		$qry = $this->db->get('MST_DIAG_KKI_ASKES');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('MST_DIAG_KKI_ASKES', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MDKKIA_KODE', $id);
		$qry = $this->db->update('MST_DIAG_KKI_ASKES', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_DIAG_KKI_ASKES', array('MDKKIA_KODE' => $id)); 
		return "1";
    }
}