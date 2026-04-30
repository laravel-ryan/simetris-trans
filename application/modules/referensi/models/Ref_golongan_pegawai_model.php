<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_golongan_pegawai_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

    function get_golongan_pegawai() {
		$this->db->select('RGPG_KODE, RGPG_NAMA, RGPG_GAJI_POKOK, RGPG_ISAKTIF, RGPG_LEVEL, RGPG_PARENT');
		$this->db->order_by('RGPG_NAMA','asc');
		$qry = $this->db->get('REF_GOLONGAN_PEGAWAI');
        return $qry;
    }
    
    function get_golongan_pegawai_by_id($id) {
		$this->db->select('RGPG_KODE, RGPG_NAMA, RGPG_GAJI_POKOK, RGPG_ISAKTIF, RGPG_LEVEL, RGPG_PARENT');
        $qry = $this->db->get_where('REF_GOLONGAN_PEGAWAI', array('RGPG_KODE' => $id));
        return $qry;
    }
    
	function get_golongan_pegawai_by_name($name){ 
		$this->db->select('RGPG_KODE, RGPG_NAMA, RGPG_GAJI_POKOK, RGPG_ISAKTIF, RGPG_LEVEL, RGPG_PARENT');
		$this->db->like('lower(RGPG_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_GOLONGAN_PEGAWAI');
        return $qry;
	}

    function insert($data) {
		$qry = $this->db->insert('REF_GOLONGAN_PEGAWAI', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RGPG_KODE', $id);
		$qry = $this->db->update('REF_GOLONGAN_PEGAWAI', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_GOLONGAN_PEGAWAI', array('RGPG_KODE' => $id)); 
		return "1";
    }
}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */