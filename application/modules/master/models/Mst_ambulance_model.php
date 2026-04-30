<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_ambulance_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
    function get_mst_ambulance() {
		$this->db->select('MAMBUL_KODE, MAMBUL_NOPOL, MAMBUL_NOINVENT, MAMBUL_ISAC, MAMBUL_JENIS, MAMBUL_ISAKTIF');
		$qry = $this->db->get('MST_AMBULANCE');
        return $qry;
    }
    
    function get_mst_ambulance_by_id($id) {
		$this->db->select('MAMBUL_KODE, MAMBUL_NOPOL, MAMBUL_NOINVENT, MAMBUL_ISAC, MAMBUL_JENIS, MAMBUL_ISAKTIF');
        $qry = $this->db->get_where('MST_AMBULANCE', array('MAMBUL_KODE' => $id));
        return $qry;
    }
    
    function get_mst_ambulance_by_name($name) {
		$this->db->select('MAMBUL_KODE, MAMBUL_NOPOL, MAMBUL_NOINVENT, MAMBUL_ISAC, MAMBUL_JENIS, MAMBUL_ISAKTIF');
		$this->db->like('lower(MAMBUL_NOPOL)', strtolower($name)); 
		$qry = $this->db->get('MST_AMBULANCE');
        return $qry;
    }

    function get_last_data(){
        $this->db->select('MAMBUL_KODE');
        $qry = $this->db->get_where('MST_AMBULANCE', array('MAMBUL_KODE' => max('MAMBUL_KODE')));
        return $qry;
    }

    function getLastCode(){ 
        $this->db->select('CAST(MAX(CAST(MAMBUL_KODE AS INTEGER))+1 AS VARCHAR(10)) AS KODE ');
        $this->db->from('MST_AMBULANCE');  
        $this->db->where("REGEXP_LIKE (MAMBUL_KODE, '^[0-9]+$')"); 
        $qry = $this->db->get();
        $ret = $qry->row()->KODE;
        return $ret; 
    }

    function insert($data) {
		$qry = $this->db->insert('MST_AMBULANCE', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MAMBUL_KODE', $id);
		$qry = $this->db->update('MST_AMBULANCE', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_AMBULANCE', array('MAMBUL_KODE' => $id)); 
		return "1";
    }
}
