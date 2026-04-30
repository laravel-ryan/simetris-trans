<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class mst_kode_cetak_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

    function get_mst_kode_cetak() {
		$this->db->select('MKCTK_KODE, MKCTK_NAMA_VAR, MKCTK_ISAKTIF');
		$this->db->from('MST_KODE_CETAK');
		$this->db->order_by("MKCTK_NAMA_VAR", "asc"); 
		$qry = $this->db->get();
        return $qry;
    }
    
    function get_mst_kode_cetak_by_id($id) {
		$this->db->select('MKCTK_KODE, MKCTK_NAMA_VAR, MKCTK_ISAKTIF');
		$this->db->from('MST_KODE_CETAK');
		$this->db->where('MKCTK_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
    }
    
    function get_mst_kode_cetak_by_name($name) {
		$this->db->select('MKCTK_KODE, MKCTK_NAMA_VAR, MKCTK_ISAKTIF');
		$this->db->from('MST_KODE_CETAK');
		$this->db->like('lower(MKCTK_NAMA_VAR)', strtolower($name)); 
		$qry = $this->db->get();
        return $qry;
    }

    function insert($data) {
		$qry = $this->db->insert('MST_KODE_CETAK', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MKCTK_KODE', $id);
		$qry = $this->db->update('MST_KODE_CETAK', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_KODE_CETAK', array('MKCTK_KODE' => $id)); 
		return "1";
    }
}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */