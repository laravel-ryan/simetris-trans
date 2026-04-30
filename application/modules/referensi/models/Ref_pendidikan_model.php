<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_pendidikan_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

    function get_kode_status_rm() {
		$this->db->select('RSR_KODE, RSR_NAMA');
		$qry = $this->db->get_where('REF_STATUS_RM', 'RSR_RKATS_KODE = 01');
        return $qry;
    }
    
    function get_pendidikan() {
		$this->db->select('RPE_KODE, RPE_NAMA, RPE_NOURUT, RPE_ISAKTIF, REF_STATUS_RM_RSR_KODE, RSR_NAMA');
		$this->db->from('REF_PENDIDIKAN');
		$this->db->join('REF_STATUS_RM', 'REF_PENDIDIKAN.REF_STATUS_RM_RSR_KODE = REF_STATUS_RM.RSR_KODE');
		$this->db->order_by('RPE_KODE','asc');
		$qry = $this->db->get();
        return $qry;
    }
    
    function get_pendidikan_by_id($id) {
		$this->db->select('RPE_KODE, RPE_NAMA, RPE_NOURUT, RPE_ISAKTIF, REF_STATUS_RM_RSR_KODE');
        $qry = $this->db->get_where('REF_PENDIDIKAN', array('RPE_KODE' => $id));
        return $qry;
    }
    
	function get_pendidikan_by_name($name){ 
		$this->db->select('RPE_KODE, RPE_NAMA, RPE_NOURUT, RSR_NAMA, RPE_ISAKTIF');
		$this->db->join('REF_STATUS_RM', 'REF_PENDIDIKAN.REF_STATUS_RM_RSR_KODE = REF_STATUS_RM.RSR_KODE');
		$this->db->like('lower(RPE_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_PENDIDIKAN');
        return $qry;
	}

    function insert($data) {
		$qry = $this->db->insert('REF_PENDIDIKAN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RPE_KODE', $id);
		$qry = $this->db->update('REF_PENDIDIKAN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_PENDIDIKAN', array('RPE_KODE' => $id)); 
		return "1";
    }
}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */