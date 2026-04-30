<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Pengolahan_darah_lanjutan_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('uptd', true);
	}

	public function getRiwayatPenggabungan($params = array()){

	}

	public function getJenisDarah() {
		$this->db->select('RJDRH_KODE, RJDRH_NAMA');
		$this->db->from('ref_jenis_darah');
		$this->db->where('rjdrh_isaktif', '1');
		$query = $this->db->get();
		return $query->result();
	}

	public function getKantongLabuDarah(){
		$this->db->select('MKLD.MKLD_KODE, MKLD.MKLD_NAMA_BARANG');
		$this->db->from('MST_KANTONG_LABU_DARAH MKLD');
		$this->db->where('MKLD.MKLD_IS_AKTIF', '1');
		$this->db->order_by('MKLD.MKLD_NAMA_BARANG', 'ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function getDetailKantongLabuDarah($kodeKantong) { 
		$this->db->select('DMKLD.DMKLD_KODE, DMKLD.DMKLD_NO_LOT, DMKLD.MST_KANT_LABU_DARAH_MKLD_KD');
		$this->db->from('DET_MST_KANTONG_LABU_DARAH DMKLD');
		$this->db->where('DMKLD.DMKLD_IS_AKTIF', '1');
		$this->db->where('DMKLD.DMKLD_IS_BATAL', '0');
		$this->db->where('DMKLD.MST_KANT_LABU_DARAH_MKLD_KD', $kodeKantong);
		$query = $this->db->get();
		return $query->result();
	}
}