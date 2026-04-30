<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class mst_kelompok_dijamin_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

    function get_mst_kelompok_dijamin() {
		$this->db->select('MKELD_KODE, MKELD_NAMA, MKELD_ISAKTIF');
		$this->db->from('MST_KELOMPOK_DIJAMIN');
		$this->db->order_by("MKELD_KODE", "asc"); 
		$qry = $this->db->get();
        return $qry;
    }
    
    function get_mst_kelompok_dijamin_by_id($id) {
		$this->db->select('MKELD_KODE, MKELD_NAMA, MKELD_ISAKTIF');
		$this->db->from('MST_KELOMPOK_DIJAMIN');
		$this->db->where('MKELD_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
    }
    
    function get_mst_kelompok_dijamin_by_name($name) {
		$this->db->select('MKELD_KODE, MKELD_NAMA, MKELD_ISAKTIF');
		$this->db->from('MST_KELOMPOK_DIJAMIN');
		$this->db->like('lower(MKELD_NAMA)', strtolower($name)); 
		$qry = $this->db->get();
        return $qry;
    }

    function insert($data) {
		$qry = $this->db->insert('MST_KELOMPOK_DIJAMIN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MKELD_KODE', $id);
		$qry = $this->db->update('MST_KELOMPOK_DIJAMIN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_KELOMPOK_DIJAMIN', array('MKELD_KODE' => $id)); 
		return "1";
    }
}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */