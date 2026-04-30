<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class mst_paket_dijamin_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

    function get_mst_paket_dijamin() {
		$this->db->select('MPKTD_KODE, MPKTD_NAMA, MPKTD_ISAKTIF');
		$this->db->from('MST_PAKET_DIJAMIN');
		$this->db->order_by("MPKTD_NAMA", "asc"); 
		$qry = $this->db->get();
        return $qry;
    }
    
    function get_mst_paket_dijamin_by_id($id) {
		$this->db->select('MPKTD_KODE, MPKTD_NAMA, MPKTD_ISAKTIF');
		$this->db->from('MST_PAKET_DIJAMIN');
		$this->db->where('MPKTD_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
    }
    
    function get_mst_paket_dijamin_by_name($name) {
		$this->db->select('MPKTD_KODE, MPKTD_NAMA, MPKTD_ISAKTIF');
		$this->db->from('MST_PAKET_DIJAMIN');
		$this->db->like('lower(MPKTD_NAMA)', strtolower($name)); 
		$qry = $this->db->get();
        return $qry;
    }

    function insert($data) {
		$qry = $this->db->insert('MST_PAKET_DIJAMIN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MPKTD_KODE', $id);
		$qry = $this->db->update('MST_PAKET_DIJAMIN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_PAKET_DIJAMIN', array('MPKTD_KODE' => $id)); 
		return "1";
    }
}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */