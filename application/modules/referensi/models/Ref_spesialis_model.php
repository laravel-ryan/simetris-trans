<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class ref_spesialis_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
	function get_spesialis() {
		$this->db->select('RPPS_KODE, RPPS_NAMA, RPPS_ISAKTIF');
		$this->db->order_by('RPPS_KODE','asc');
		$qry = $this->db->get('REF_SPESIALIS');
        return $qry;
    }
	
    function get_spesialis_by_id($id) {
		$this->db->select('RPPS_KODE, RPPS_NAMA, RPPS_ISAKTIF');
		$qry = $this->db->get_where ('REF_SPESIALIS',array('RPPS_KODE' => $id));
		return $qry;
	}
	
	function get_spesialis_by_name($name){ 
		$this->db->select('RPPS_KODE, RPPS_NAMA, RPPS_ISAKTIF');
		$this->db->like('lower(RPPS_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_SPESIALIS');
        return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_SPESIALIS', $data);
    	return "1";
	}
    
	function update($data, $id) {
		$this->db->where('RPPS_KODE', $id);
		$qry = $this->db->update('REF_SPESIALIS', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_SPESIALIS', array('RPPS_KODE' => $id)); 
		return "1";
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */