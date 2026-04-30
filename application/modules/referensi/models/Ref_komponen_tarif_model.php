<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_komponen_tarif_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
	function get_komponen_tarif() {
		$this->db->select('RKTRF_KODE, RKTRF_NAMA, RKTRF_ISAKTIF');
		$this->db->order_by('RKTRF_KODE','asc');
		$qry = $this->db->get('REF_KOMPONEN_TARIF');
        return $qry;
    }
	
    function get_komponen_tarif_by_id($id) {
		$this->db->select('RKTRF_KODE, RKTRF_NAMA, RKTRF_ISAKTIF');
		$qry = $this->db->get_where ('REF_KOMPONEN_TARIF',array('RKTRF_KODE' => $id));
		return $qry;
	}
	
	function get_komponen_tarif_by_name($name){ 
		$this->db->select('RKTRF_KODE, RKTRF_NAMA, RKTRF_ISAKTIF');
		$this->db->like('lower(RKTRF_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_KOMPONEN_TARIF');
        return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_KOMPONEN_TARIF', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RKTRF_KODE', $id);
		$qry = $this->db->update('REF_KOMPONEN_TARIF', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_KOMPONEN_TARIF', array('RKTRF_KODE' => $id)); 
		return "1";
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */