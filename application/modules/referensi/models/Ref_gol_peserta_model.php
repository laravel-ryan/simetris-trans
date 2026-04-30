<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class ref_gol_peserta_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
    function view($params) {
		$this->db->select('RGP_KODE, RGP_NAMA, RGP_ISAKTIF, RGP_KODE_ASKES');
		$qry = $this->db->get('REF_GOL_PESERTA');
        return $qry;
    }

    function get_gol_peserta() {
		$this->db->select('RGP_KODE, RGP_NAMA, RGP_ISAKTIF, RGP_KODE_ASKES');
		$this->db->order_by('RGP_NAMA', 'asc');
		$qry = $this->db->get('REF_GOL_PESERTA');
        return $qry;
    }
    
    function get_gol_peserta_by_id($id) {
		$this->db->select('RGP_KODE, RGP_NAMA, RGP_ISAKTIF, RGP_KODE_ASKES');
        $qry = $this->db->get_where('REF_GOL_PESERTA', array('RGP_KODE' => $id));
        return $qry;
    }
    
	function get_gol_peserta_by_name($name){ 
		$this->db->select('RGP_KODE, RGP_NAMA, RGP_ISAKTIF, RGP_KODE_ASKES');
		$this->db->like('lower(RGP_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_GOL_PESERTA');
        return $qry;
	}

    function insert($data) {
		$qry = $this->db->insert('REF_GOL_PESERTA', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RGP_KODE', $id);
		$qry = $this->db->update('REF_GOL_PESERTA', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_GOL_PESERTA', array('RGP_KODE' => $id)); 
		return "1";
    }
}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */