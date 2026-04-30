<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class mst_smf_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

    function get_mst_smf() {
		$this->db->select('MSMF_KODE, MSMF_NAMA, MSMF_DESKRIPSI, MSMF_ISAKTIF');
		$this->db->from('MST_SMF');
		$this->db->order_by("MSMF_NAMA", "asc"); 
		$qry = $this->db->get();
        return $qry;
    }
    
    function get_mst_smf_by_id($id) {
		$this->db->select('MSMF_KODE, MSMF_NAMA, MSMF_DESKRIPSI, MSMF_ISAKTIF');
		$this->db->from('MST_SMF');
		$this->db->where('MSMF_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
    }
    
    function get_mst_smf_by_name($name) {
		$this->db->select('MSMF_KODE, MSMF_NAMA, MSMF_DESKRIPSI, MSMF_ISAKTIF');
		$this->db->from('MST_SMF');
		$this->db->like('lower(MSMF_NAMA)', strtolower($name)); 
		$qry = $this->db->get();
        return $qry;
    }

    function insert($data) {
		$qry = $this->db->insert('MST_SMF', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MSMF_KODE', $id);
		$qry = $this->db->update('MST_SMF', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_SMF', array('MSMF_KODE' => $id)); 
		return "1";
    }
}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */