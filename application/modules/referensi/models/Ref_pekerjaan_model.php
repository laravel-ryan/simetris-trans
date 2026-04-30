<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_pekerjaan_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

    function get_kode_status_rm() {
		$this->db->select('RSR_KODE, RSR_NAMA');
		$qry = $this->db->get_where('REF_STATUS_RM', 'RSR_RKATS_KODE = 02');
		//$qry = $this->db->get('REF_STATUS_RM');
        return $qry;
    }
    
    function get_pekerjaan() {
		$this->db->select('RPK_KODE, RPK_NAMA, RPK_NOURUT, RPK_ISAKTIF, REF_STATUS_RM_RSR_KODE, RSR_NAMA');
		$this->db->from('REF_PEKERJAAN');
		$this->db->join('REF_STATUS_RM', 'REF_PEKERJAAN.REF_STATUS_RM_RSR_KODE = REF_STATUS_RM.RSR_KODE');
		$this->db->order_by('RPK_KODE','asc');
		$qry = $this->db->get();
        return $qry;
    }
    
    function get_pekerjaan_by_id($id) {
		$this->db->select('RPK_KODE, RPK_NAMA, RPK_NOURUT, RPK_ISAKTIF, REF_STATUS_RM_RSR_KODE');
        $qry = $this->db->get_where('REF_PEKERJAAN', array('RPK_KODE' => $id));
        return $qry;
    }
    
	function get_pekerjaan_by_name($name){ 
		$this->db->select('RPK_KODE, RPK_NAMA, RPK_NOURUT, RSR_NAMA, RPK_ISAKTIF');
		$this->db->join('REF_STATUS_RM', 'REF_PEKERJAAN.REF_STATUS_RM_RSR_KODE = REF_STATUS_RM.RSR_KODE');
		$this->db->like('lower(RPK_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_PEKERJAAN');
        return $qry;
	}

    function insert($data) {
		$qry = $this->db->insert('REF_PEKERJAAN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RPK_KODE', $id);
		$qry = $this->db->update('REF_PEKERJAAN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_PEKERJAAN', array('RPK_KODE' => $id)); 
		return "1";
    }
}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */