<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class ref_kondisi_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
    function get_kondisi() {
		$this->db->select('RKON_KODE, RKON_NAMA, RSR_NAMA, MINS_NAMA, RKON_ISAKTIF');
		$this->db->join('REF_STATUS_RM', 'REF_KONDISI.RKON_RSR_KODE=REF_STATUS_RM.RSR_KODE');
		$this->db->join('MST_UNIT_INSTALASI', 'REF_KONDISI.RKON_MINS_KODE=MST_UNIT_INSTALASI.MINS_KODE');
		$this->db->order_by('RKON_KODE','asc');
		$qry = $this->db->get('REF_KONDISI');
        return $qry;
    }

    function get_kondisi_by_id($id) {
		$this->db->select('RKON_KODE, RKON_NAMA, RKON_RSR_KODE, RKON_MINS_KODE, RKON_ISAKTIF');
        $qry = $this->db->get_where('REF_KONDISI', array('RKON_KODE' => $id));
        return $qry;
    }
	
	function get_kondisi_by_name($name){ 
		$this->db->select('RKON_KODE, RKON_NAMA, RSR_NAMA, MINS_NAMA, RKON_ISAKTIF');
		$this->db->join('REF_STATUS_RM', 'REF_KONDISI.RKON_RSR_KODE=REF_STATUS_RM.RSR_KODE');
		$this->db->join('MST_UNIT_INSTALASI', 'REF_KONDISI.RKON_MINS_KODE=MST_UNIT_INSTALASI.MINS_KODE');
		$this->db->like('lower(RKON_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_KONDISI');
        return $qry;
	}
	
	function get_kode_status_rm() {
		$this->db->select('RSR_KODE, RSR_NAMA');
		$qry = $this->db->get_where('REF_STATUS_RM',array('RSR_RKATS_KODE' => '07'));
        return $qry;
	}
	
	function get_instalasi() {
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->order_by('MINS_KODE');
		$qry = $this->db->get('MST_UNIT_INSTALASI');
        return $qry;
    }
    
	function insert($data) {
		$qry = $this->db->insert('REF_KONDISI', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RKON_KODE', $id);
		$qry = $this->db->update('REF_KONDISI', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_KONDISI', array('RKON_KODE' => $id)); 
		return "1";
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */