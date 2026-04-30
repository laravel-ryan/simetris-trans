<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class ref_status_medis_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

	function get_status_medis() {
		$this->db->select('RSMDS_KODE, RSMDS_NAMA, RSMDS_ISAKTIF');
		$this->db->order_by('RSMDS_KODE','asc');
		$qry = $this->db->get('REF_STATUS_MEDIS');
        return $qry;
    }
    
	function get_status_medis_by_id($id) {
		$this->db->select('RSMDS_KODE, RSMDS_NAMA, RSMDS_ISAKTIF');
		$qry = $this->db->get_where ('REF_STATUS_MEDIS', array('RSMDS_KODE' => $id));
		return $qry;
	}
	
	function get_status_medis_by_name($key){ 
		$this->db->select('RSMDS_KODE, RSMDS_NAMA, RSMDS_ISAKTIF');
		$this->db->like('lower(RSMDS_NAMA)', strtolower($key));
		$qry = $this->db->get('REF_STATUS_MEDIS');
        return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_STATUS_MEDIS', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RSMDS_KODE', $id);
		$qry = $this->db->update('REF_STATUS_MEDIS', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_STATUS_MEDIS', array('RSMDS_KODE' => $id)); 
		return "1";
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */