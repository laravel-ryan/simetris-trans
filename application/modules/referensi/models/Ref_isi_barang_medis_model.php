<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_isi_barang_medis_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_isi_barang_medis() {
		$this->db->select('RISBRGM_KODE, RISBRGM_ISI, RISBRGM_ISAKTIF');
		$this->db->order_by('RISBRGM_KODE','asc');
		$qry = $this->db->get('REF_ISI_BARANG_MEDIS');
        return $qry;
    }
	
	function get_isi_barang_medis_by_id($id){
		$this->db->select('RISBRGM_KODE, RISBRGM_ISI, RISBRGM_ISAKTIF');
        $qry = $this->db->get_where('REF_ISI_BARANG_MEDIS', array('RISBRGM_KODE' => $id));
        return $qry;
	}
	
	function get_isi_barang_medis_by_name($name){
		$this->db->select('RISBRGM_KODE, RISBRGM_ISI, RISBRGM_ISAKTIF');
		$this->db->like('lower(RISBRGM_ISI)', strtolower($name));
		$qry = $this->db->get('REF_ISI_BARANG_MEDIS');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_ISI_BARANG_MEDIS', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RISBRGM_KODE', $id);
		$qry = $this->db->update('REF_ISI_BARANG_MEDIS', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_ISI_BARANG_MEDIS', array('RISBRGM_KODE' => $id)); 
		return "1";
    }
}