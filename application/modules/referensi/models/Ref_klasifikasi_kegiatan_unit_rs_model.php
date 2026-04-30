<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_klasifikasi_kegiatan_unit_rs_model extends MY_Model {
	public function __construct() {
    parent::__construct();
	}

	function get_klasifikasi_kegiatan_unit_rs() {
		$this->db->select('RKKURS_KODE, RKKURS_NAMA, RKKURS_ISAKTIF');
		$this->db->order_by('RKKURS_KODE','asc');
		$qry = $this->db->get('REF_KLASIFIKASI_KEG_UNIT_RS');
        return $qry;
    }
	
	function get_klasifikasi_kegiatan_unit_rs_by_id($id) {
		$this->db->select('RKKURS_KODE, RKKURS_NAMA, RKKURS_ISAKTIF');
		$qry = $this->db->get_where ('REF_KLASIFIKASI_KEG_UNIT_RS',array('RKKURS_KODE' => $id));
		return $qry;
	}

	function get_klasifikasi_kegiatan_unit_rs_by_name($name){ 
		$this->db->select('RKKURS_KODE, RKKURS_NAMA, RKKURS_ISAKTIF');
		$this->db->like('lower(RKKURS_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_KLASIFIKASI_KEG_UNIT_RS');
        return $qry;
	}

	function insert($data) {
		$qry = $this->db->insert('REF_KLASIFIKASI_KEG_UNIT_RS', $data);
		return "1";
    }

    function update($data, $id) {
		$this->db->where('RKKURS_KODE', $id);
		$qry = $this->db->update('REF_KLASIFIKASI_KEG_UNIT_RS', $data); 
		return "1";
    }

     function delete($id) {
        $this->db->delete('REF_KLASIFIKASI_KEG_UNIT_RS', array('RKKURS_KODE' => $id)); 
		return "1";
    }

}

