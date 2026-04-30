<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class ref_stat_inaktif_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
	function get_stat_inaktif() {
		$this->db->select('RSIN_KODE, RSIN_NAMA');
		$this->db->order_by('RSIN_KODE');
		$qry = $this->db->get('REF_STATUS_INAKTIF');
        return $qry;
    }
	
    function get_stat_inaktif_by_id($id) {
		$this->db->select('RSIN_KODE, RSIN_NAMA');
		$qry = $this->db->get_where ('REF_STATUS_INAKTIF',array('RSIN_KODE' => $id));
		return $qry;
	}
	
	function get_stat_inaktif_by_name($name){ 
		$this->db->select('RSIN_KODE, RSIN_NAMA');
		$this->db->like('lower(RSIN_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_STATUS_INAKTIF');
        return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_STATUS_INAKTIF', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RSIN_KODE', $id);
		$qry = $this->db->update('REF_STATUS_INAKTIF', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_STATUS_INAKTIF', array('RSIN_KODE' => $id)); 
		return "1";
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */