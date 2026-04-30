<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class ref_jenis_tarif_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
	function get_jenis_tarif() {
		$this->db->select('RJT_KODE, RJT_NAMA');
		$this->db->order_by('RJT_KODE');
		$qry = $this->db->get('REF_JENIS_TARIF');
        return $qry;
    }
	
    function get_jenis_tarif_by_id($id) {
		$this->db->select('RJT_KODE, RJT_NAMA');
		$qry = $this->db->get_where ('REF_JENIS_TARIF',array('RJT_KODE' => $id));
		return $qry;
	}
	
	function get_jenis_tarif_by_name($name){ 
		$this->db->select('RJT_KODE, RJT_NAMA');
		$this->db->like('RJT_NAMA', $name);
		$qry = $this->db->get('REF_JENIS_TARIF');
        return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_JENIS_TARIF', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJT_KODE', $id);
		$qry = $this->db->update('REF_JENIS_TARIF', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_TARIF', array('RJT_KODE' => $id)); 
		return "1";
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */