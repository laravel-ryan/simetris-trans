<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class mst_paket_tarif_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
    function get_mst_paket_tarif() {
		$this->db->select('MPT_KODE, MPT_NAMA, REF_KELAS_RKLS_KODE, RKLS_NAMA, MPT_TARIF, MPT_ISAKTIF, MPT_JNS_PAKET');
		$this->db->from('MST_PAKET_TARIF');
		$this->db->join('REF_KELAS', 'MST_PAKET_TARIF.REF_KELAS_RKLS_KODE = REF_KELAS.RKLS_KODE', 'left');
		$qry = $this->db->get();
        return $qry;
    }

    function get_kelas() {
		$this->db->select('RKLS_KODE, RKLS_NAMA');
		$this->db->from('REF_KELAS');
		$this->db->where('RKLS_ISAKTIF', '1'); 
		$qry = $this->db->get();
        return $qry;
    }

    function get_mst_paket_tarif_by_id($id) {
		$this->db->select('MPT_KODE, MPT_NAMA, REF_KELAS_RKLS_KODE, RKLS_NAMA, MPT_TARIF, MPT_ISAKTIF, MPT_JNS_PAKET');
		$this->db->from('MST_PAKET_TARIF');
		$this->db->join('REF_KELAS', 'MST_PAKET_TARIF.REF_KELAS_RKLS_KODE = REF_KELAS.RKLS_KODE', 'left');
		$this->db->where('MST_PAKET_TARIF.MPT_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
    }
	
    function get_mst_paket_tarif_by_name($name) {
		$this->db->select('MPT_KODE, MPT_NAMA, REF_KELAS_RKLS_KODE, RKLS_NAMA, MPT_TARIF, MPT_ISAKTIF, MPT_JNS_PAKET');
		$this->db->from('MST_PAKET_TARIF');
		$this->db->join('REF_KELAS', 'MST_PAKET_TARIF.REF_KELAS_RKLS_KODE = REF_KELAS.RKLS_KODE', 'left');
		$this->db->like('lower(MPT_NAMA)', strtolower($name)); 
		$qry = $this->db->get();
        return $qry;
    }

    function insert($data) {
		$qry = $this->db->insert('MST_PAKET_TARIF', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MPT_KODE', $id);
		$qry = $this->db->update('MST_PAKET_TARIF', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_PAKET_TARIF', array('MPT_KODE' => $id)); 
		return "1";
    }
}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */