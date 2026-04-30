<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_grup_akun_anggaran_model extends MY_Model {
	public function __construct() {
    parent::__construct();
	}

	function get_grup_akun_anggaran() {
		$this->db->select('RGAA_KODE, RGAA_NAMA, RGAA_ISAKTIF');
		$this->db->order_by('RGAA_KODE','asc');
		$qry = $this->db->get('REF_GRUP_AKUN_ANGGARAN');
        return $qry;
    }
	
	function get_grup_akun_anggaran_by_id($id) {
		$this->db->select('RGAA_KODE, RGAA_NAMA, RGAA_ISAKTIF');
		$qry = $this->db->get_where ('REF_GRUP_AKUN_ANGGARAN',array('RGAA_KODE' => $id));
		return $qry;
	}

	function get_grup_akun_anggaran_by_name($name){ 
		$this->db->select('RGAA_KODE, RGAA_NAMA, RGAA_ISAKTIF');
		$this->db->like('lower(RGAA_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_GRUP_AKUN_ANGGARAN');
        return $qry;
	}

	function insert($data) {
		$qry = $this->db->insert('REF_GRUP_AKUN_ANGGARAN', $data);
		return "1";
    }

    function update($data, $id) {
		$this->db->where('RGAA_KODE', $id);
		$qry = $this->db->update('REF_GRUP_AKUN_ANGGARAN', $data); 
		return "1";
    }

     function delete($id) {
        $this->db->delete('REF_GRUP_AKUN_ANGGARAN', array('RGAA_KODE' => $id)); 
		return "1";
    }

}

