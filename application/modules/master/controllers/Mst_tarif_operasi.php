<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_tarif_operasi extends MY_Controller {

	public $tipe = 'simple';

	public function __construct() {
		parent::__construct();
		$model = array('menu_model', 'master/mst_tarif_model');
		$this->load->helper('master_helper');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->db->_protect_identifiers = false;
	}

	public function index() {
		$this->menu['active'] = 3;
		$data = array();
		$data['produk'] = $this->mst_tarif_model->get_by('MST_PRODUK', "MPRO_ISGROUP = '1' AND MPRO_TIPE_TIND = '1'", false, array('sortBy' => array('MPRO_NAMA' => 'asc')));
		$data['klasifikasi'] = $this->mst_tarif_model->get_by('REF_KLASIFIKASI_TINDAKAN', "RKTIND_ISAKTIF = 1", false, array('sortBy' => array('RKTIND_KODE' => 'asc')));
		$this->render('master/view_mst_tarif_operasi', $data, $this->menu);
	}

	// by nanda
	public function load_produk() {
		$q = $this->input->post('q');
		$resProduk = $this->mst_tarif_model->get_by('MST_PRODUK LEFT JOIN REF_KATEGORI_PLY ON REF_KATEGORI_PLY.RKPL_KODE = MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE',"MPRO_ISAKTIF = 1 AND (LOWER(MPRO_NAMA) LIKE '%".strtolower($q)."%' OR LOWER(MPRO_KODE) LIKE '%".strtolower($q)."%' OR LOWER(RKPL_NAMA) LIKE '%".strtolower($q)."%')", false, array('sortBy' => array('MPRO_NAMA' => 'asc')));
		$res = array();
		if(!empty($resProduk)) {
			foreach ($resProduk as $val) {
				$res[] = array(
					'mpro_kode' => $val->MPRO_KODE,
					'nama_produk' => trim($val->MPRO_NAMA),
					'kat_pelayanan' => $val->RKPL_NAMA
				);
			}
		}
		echo json_encode($res);
	}

	// by nanda
	public function load_tarif() {
		$mpro_kode = $this->input->post('mpro_kode');
		$resTarif = $this->mst_tarif_model->getTarif($mpro_kode);
		$res = array();
		if(!empty($resTarif)) {
			foreach ($resTarif as $val) {
				settype($val->MT_TARIF, 'float');
				settype($val->MT_JSRS, 'float');
				settype($val->MT_JSBHP, 'float');
				settype($val->MT_JSALAT, 'float');
				settype($val->MT_JPOPERATOR, 'float');
				settype($val->MT_JPANESTHESI, 'float');
				settype($val->MT_JPPARAMEDIK, 'float');
				$res[] = array(
					'mt_kode' => $val->MT_KODE,
					'mpro_kode' => $val->MST_PRODUK_MPRO_KODE,
					'rlks_kode' => $val->RKLS_KODE,
					'kelas' => $val->RKLS_NAMA,
					'total_tarif' => $val->MT_TARIF,
					'jasa_rs' => $val->MT_JSRS,
					'jasa_bhp' => $val->MT_JSBHP,
					'jasa_alat' => $val->MT_JSALAT,
					'jasa_operator' => $val->MT_JPOPERATOR,
					'jasa_anesthesi' => $val->MT_JPANESTHESI,
					'jasa_paramedik' => $val->MT_JPPARAMEDIK,
					'tgl_awal' => $val->MT_TGL_AWAL,
					'tgl_akhir' => $val->MT_TGL_AKHIR,
					'is_aktif' => $val->MT_ISAKTIF == 1 ? true : false
				);
			}
		}
		echo json_encode($res);
	}
	// by nanda
	public function load_tarif_kosong() {
		$mpro_kode = $this->input->post('mpro_kode');
		// $resTarif = $this->mst_tarif_model->getTarif($mpro_kode);
		$resTarif = $this->mst_tarif_model->get_by('REF_KELAS', "RKLS_ISAKTIF = 1", false, array('sortBy' => array('RKLS_LEVEL' => 'asc','RKLS_KODE' => 'asc')));
		$res = array();
		if(!empty($resTarif)) {
			foreach ($resTarif as $val) {
				$res[] = array(
					'rkls_kode' => $val->RKLS_KODE,
					'kelas' => $val->RKLS_NAMA,
					'total_tarif' => 0,
					'jasa_rs' => 0,
					'jasa_bhp' => 0,
					'jasa_alat' => 0,
					'jasa_operator' => 0,
					'jasa_anesthesi' => 0,
					'jasa_paramedik' => 0,
					'tgl_awal' => '',
					'tgl_akhir' => '',
					'is_aktif' => false
				);
			}
		}
		echo json_encode($res);
	}

	public function load_tarif_terakhir() {
		$mpro_kode_parent = $this->input->post('mpro_kode');
		$rktind_kode = $this->input->post('rktind_kode');
		$resTarif = $this->mst_tarif_model->getLastTarif($mpro_kode_parent, $rktind_kode);
		// $resTarif = $this->mst_tarif_model->get_by('REF_KELAS', "RKLS_ISAKTIF = 1", false, array('sortBy' => array('RKLS_LEVEL' => 'asc','RKLS_KODE' => 'asc')));
		$res = array();
		if(!empty($resTarif)) {
			foreach ($resTarif as $val) {
				settype($val->MT_TARIF, 'float');
				settype($val->MT_JSRS, 'float');
				settype($val->MT_JSBHP, 'float');
				settype($val->MT_JSALAT, 'float');
				settype($val->MT_JPOPERATOR, 'float');
				settype($val->MT_JPANESTHESI, 'float');
				settype($val->MT_JPPARAMEDIK, 'float');
				$res[] = array(
					'mpro_kode' => $val->MST_PRODUK_MPRO_KODE,
					'rlks_kode' => $val->RKLS_KODE,
					'rkls_kode' => $val->RKLS_KODE,
					'kelas' => $val->RKLS_NAMA,
					'total_tarif' => $val->MT_TARIF,
					'jasa_rs' => $val->MT_JSRS,
					'jasa_bhp' => $val->MT_JSBHP,
					'jasa_alat' => $val->MT_JSALAT,
					'jasa_operator' => $val->MT_JPOPERATOR,
					'jasa_anesthesi' => $val->MT_JPANESTHESI,
					'jasa_paramedik' => $val->MT_JPPARAMEDIK,
					'tgl_awal' => $val->MT_TGL_AWAL,
					'tgl_akhir' => $val->MT_TGL_AKHIR,
					'is_aktif' => false
				);
			}
		}
		echo json_encode($res);
	}

	public function simpan() {
		$inputs = $this->input->post();
		$res = $this->mst_tarif_model->simpanTarifOperasi($inputs);
		$sukses = !empty($res['status']) ? 1 : 0;
		$this->log_activity('master save', serialize($res), $this->session->userdata('username'), 'Master Tarif Operasi', 'Master', $_SERVER['REMOTE_ADDR'], $sukses);
		echo json_encode($res);
	}
}
