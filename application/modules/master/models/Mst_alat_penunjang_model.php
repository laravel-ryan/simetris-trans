<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_alat_penunjang_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
    function get_mst_alat_penunjang() {
		$this->db->select('MAPEN_KODE, MAPEN_KODE_LIS, MAPEN_NAMA, MAPEN_TIPE, MAPEN_SPESIFIKASI, MAPEN_INVENT_KODE, MAPEN_ISAKTIF');
		$qry = $this->db->get('MST_ALAT_PENUNJANG');
        return $qry;
    }
    
    function get_mst_alat_penunjang_by_id($id) {
		$this->db->select('MAPEN_KODE, MAPEN_KODE_LIS, MAPEN_NAMA, MAPEN_TIPE, MAPEN_SPESIFIKASI, MAPEN_INVENT_KODE, MAPEN_ISAKTIF');
        $qry = $this->db->get_where('MST_ALAT_PENUNJANG', array('MAPEN_KODE' => $id));
        return $qry;
    }
    
    function get_mst_alat_penunjang_by_name($name) {
		$this->db->select('MAPEN_KODE, MAPEN_KODE_LIS, MAPEN_NAMA, MAPEN_TIPE, MAPEN_SPESIFIKASI, MAPEN_INVENT_KODE, MAPEN_ISAKTIF');
        $this->db->like('lower(MAPEN_NAMA)', strtolower($name)); 
        /*$this->db->or_like('lower(MAPEN_KODE)', strtolower($name)); 
        $this->db->or_like('lower(MAPEN_KODE_LIS)', strtolower($name)); 
        $this->db->or_like('lower(MAPEN_TIPE)', strtolower($name)); 
        $this->db->or_like('lower(MAPEN_SPESIFIKASI)', strtolower($name)); 
        $this->db->or_like('lower(MAPEN_INVENT_KODE)', strtolower($name)); 
        $this->db->or_like('lower(MAPEN_ISAKTIF)', strtolower($name)); */
		$qry = $this->db->get('MST_ALAT_PENUNJANG');
        return $qry;
    }
    
    function insert($data) {
		$qry = $this->db->insert('MST_ALAT_PENUNJANG', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MAPEN_KODE', $id);
		$qry = $this->db->update('MST_ALAT_PENUNJANG', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_ALAT_PENUNJANG', array('MAPEN_KODE' => $id)); 
		return "1";
    }
}
