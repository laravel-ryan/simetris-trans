<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class ref_hub_keluarga_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
    function get_hub_keluarga() {
		$this->db->select('RHK_KODE, RHK_NAMA, RHK_ISAKTIF');
		$this->db->order_by('RHK_KODE','asc');
		$qry = $this->db->get('REF_HUBUNGAN_KELUARGA');
        return $qry;
    }

    function get_hub_keluarga_by_id($id) {
		$this->db->select('RHK_KODE, RHK_NAMA, RHK_ISAKTIF');
        $qry = $this->db->get_where('REF_HUBUNGAN_KELUARGA', array('RHK_KODE' => $id));
        return $qry;
    }

	function get_hub_keluarga_by_name($name){ 
		$this->db->select('RHK_KODE, RHK_NAMA, RHK_ISAKTIF');
		$this->db->like('lower(RHK_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_HUBUNGAN_KELUARGA');
        return $qry;
	}

    function insert($data) {
		$qry = $this->db->insert('REF_HUBUNGAN_KELUARGA', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RHK_KODE', $id);
		$qry = $this->db->update('REF_HUBUNGAN_KELUARGA', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_HUBUNGAN_KELUARGA', array('RHK_KODE' => $id)); 
		return "1";
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */