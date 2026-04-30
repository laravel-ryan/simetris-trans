<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class det_kelompok_kelas_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_det_kelompok_kelas() {
		$this->db->select('MKTIND_KODE, REF_CR_BYR_RCB_KD, RCB_NAMA, MST_KEL_DJM_MKELD_KD, MKELD_NAMA, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MKTIND_ISAKTIF, MKTIND_USERUPDATE');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = DET_KELOMPOK_TINDAKAN.REF_CR_BYR_RCB_KD');
		$this->db->join ('MST_KELOMPOK_DIJAMIN', 'MST_KELOMPOK_DIJAMIN.MKELD_KODE = DET_KELOMPOK_TINDAKAN.MST_KEL_DJM_MKELD_KD');
		$this->db->join ('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = DET_KELOMPOK_TINDAKAN.MST_PRODUK_MPRO_KODE');
		$this->db->order_by('MKTIND_KODE','asc');
		$qry = $this->db->get('DET_KELOMPOK_TINDAKAN');
        return $qry;
    }
	
	function get_det_kelompok_kelas_by_id($id){
		$this->db->select();
        $qry = $this->db->get_where('DET_KELOMPOK_TINDAKAN', array('MKTIND_KODE' => $id));
        return $qry;
	}
	
	function get_det_kelompok_kelas_by_name($name){
		$this->db->select('MKTIND_KODE, REF_CR_BYR_RCB_KD, RCB_NAMA, MST_KEL_DJM_MKELD_KD, MKELD_NAMA, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MKTIND_ISAKTIF, MKTIND_USERUPDATE');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = DET_KELOMPOK_TINDAKAN.REF_CR_BYR_RCB_KD');
		$this->db->join ('MST_KELOMPOK_DIJAMIN', 'MST_KELOMPOK_DIJAMIN.MKELD_KODE = DET_KELOMPOK_TINDAKAN.MST_KEL_DJM_MKELD_KD');
		$this->db->join ('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = DET_KELOMPOK_TINDAKAN.MST_PRODUK_MPRO_KODE');
		$this->db->like ('lower(MPRO_NAMA)', strtolower($name));
		$qry = $this->db->get('DET_KELOMPOK_TINDAKAN');
        return $qry;
	}
    
	function get_kode_cara_bayar() {
		$this->db->select('RCB_KODE, RCB_NAMA');
		$this->db->order_by('RCB_KODE','asc');
		$qry = $this->db->get_where('REF_CARA_BAYAR', 'RCB_LEVEL = 1');
        return $qry;
	}
	
	function get_kode_kelompok_dijamin() {
		$this->db->select('MKELD_KODE, MKELD_NAMA');
		$this->db->order_by('MKELD_KODE','asc');
        $qry = $this->db->get('MST_KELOMPOK_DIJAMIN');
		return $qry;
	}
		
	function get_kode_produk() {
		$this->db->select('MPRO_KODE, MPRO_NAMA');
		$this->db->order_by('MPRO_KODE','asc');
        $qry = $this->db->get_where('MST_PRODUK', 'REF_KATEGORI_PLY_RKPL_KODE = 1');
		return $qry;
	}		

    function insert($data) {
		$qry = $this->db->insert('DET_KELOMPOK_TINDAKAN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MKTIND_KODE', $id);
		$qry = $this->db->update('DET_KELOMPOK_TINDAKAN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('DET_KELOMPOK_TINDAKAN', array('MKTIND_KODE' => $id)); 
		return "1";
    }
}