<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');
// by nanda
class Map_unit_instalasi_produk extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$model = array('menu_model', 'master/map_unit_instalasi_produk_model');
		$this->load->helper('master_helper');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->db->_protect_identifiers = false;
	}

	public function index() {
		$this->menu['active'] = 3;
		$data = array();
		$this->render('master/view_map_unit_instalasi_produk', $data, $this->menu);
	}

	public function load_unit() {
		$nama_unit = $this->input->post('nama_unit');
		$resUnit = $this->map_unit_instalasi_produk_model->get_by('MST_UNIT_INSTALASI',"MINS_ISAKTIF = 1 AND (LOWER(MINS_NAMA) LIKE '%".strtolower($nama_unit)."%' OR LOWER(MINS_KODE) LIKE '%".strtolower($nama_unit)."%')", false, array('sortBy' => array('MINS_NAMA' => 'asc')));
		$res = array();
		if(!empty($resUnit)) {
			foreach ($resUnit as $val) {
				$res[] = array(
					'mins_kode' => $val->MINS_KODE,
					'nama_unit' => trim($val->MINS_NAMA)
				);
			}
		}
		echo json_encode($res);
	}

	public function load_produk_by_unit() {
		$mins_kode = $this->input->post('mins_kode');
		$resTarif = $this->map_unit_instalasi_produk_model->getProdukByUnit($mins_kode);
		$res = array();
		if(!empty($resTarif)) {
			foreach ($resTarif as $val) {
				$res[] = array(
					'mpin_id' => $val->MPIN_ID,
					'mins_kode' => $val->MPIN_MINS_KODE,
					'mpro_kode' => $val->MPIN_MPRO_KODE,
					'nama_produk' => $val->MPRO_NAMA,
					'total_tarif' => 0,
					'parent1' => '',
					'parent2' => '',
					'is_aktif' => $val->MPIN_ISAKTIF == 1 ? true : false
				);
			}
		}
		echo json_encode($res);
	}

	public function simpan() {
		$inputs = $this->input->post();
		$res = $this->map_unit_instalasi_produk_model->simpan($inputs);
		$sukses = !empty($res['status']) ? 1 : 0;
		$this->log_activity('master save', serialize($res), $this->session->userdata('username'), 'Map Unit Instalasi Produk', 'Master', $_SERVER['REMOTE_ADDR'], $sukses);
		echo json_encode($res);
	}
}
