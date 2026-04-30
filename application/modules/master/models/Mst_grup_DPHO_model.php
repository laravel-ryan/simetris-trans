<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class mst_grup_dpho_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

    function get_mst_grup_dpho() {
		$this->db->select('MGDPHO_KODE, MGDPHO_NAMA, MGDPHO_ISAKTIF');
		$this->db->from('MST_GRUP_DPHO');
		$this->db->order_by("MGDPHO_NAMA", "asc"); 
		$qry = $this->db->get();
        return $qry;
    }
    
    function get_mst_grup_dpho_by_id($id) {
		$this->db->select('MGDPHO_KODE, MGDPHO_NAMA, MGDPHO_ISAKTIF');
		$this->db->from('MST_GRUP_DPHO');
		$this->db->where('MGDPHO_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
    }
    
    function get_mst_grup_dpho_by_name($name) {
		$this->db->select('MGDPHO_KODE, MGDPHO_NAMA, MGDPHO_DESKRIPSI, MGDPHO_ISAKTIF');
		$this->db->from('MST_PGRUP_DPHO');
		$this->db->like('lower(MGDPHO_NAMA)', strtolower($name)); 
		$qry = $this->db->get();
        return $qry;
    }

    function insert($data) {
		$qry = $this->db->insert('MST_GRUP_DPHO', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MGDPHO_KODE', $id);
		$qry = $this->db->update('MST_GRUP_DPHO', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_GRUP_DPHO', array('MGDPHO_KODE' => $id)); 
		return "1";
    }
}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */