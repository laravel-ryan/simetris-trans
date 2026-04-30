<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_kantong_darah extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model(array('master/mst_kantong_darah_model'));
		$this->menu['top_menu'] = TRUE;
	}
	public function index() {
		$data['title'] = 'MASTER - MASTER KANTONG DARAH';
		$data['option_jenis_kantong'] = $this->get_option_jenis_kantong();
		$data['option_antikoagulan'] = $this->get_option_antikoagulan();
		$this->render('master/view_mst_kantong_darah', $data, $this->menu, FALSE);
	}
	public function get_master_merk_kantong_darah() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		$data_merk = $this->mst_kantong_darah_model->get_master_merk_kantong_darah($post);
		if (!empty($data_merk)) {
			$response['status'] = TRUE;
			$response['data'] = $data_merk;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data master merk kantong darah.';
		}
		echo json_encode($response);
	}
	public function simpan_master_merk_kantong_darah() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['merk'])) {
			$response['msg'] = 'Nama Merk tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['antikoagulan'])) {
			$response['msg'] = 'antikoagulan tidak boleh kosong';
			echo json_encode($response);
			return FALSE;
		}
		$simpan = $this->mst_kantong_darah_model->simpan_master_merk_kantong_darah($post);
		if ($simpan) {
			$response['status'] = TRUE;
			$response['msg'] = 'Berhasil simpan data master merk kantong darah.';
		} else {
			$response['msg'] = 'Gagal simpan pada database.';
		}
		echo json_encode($response);
	}
	public function batal_master_merk_kantong_darah() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['merk_kode'])) {
			$response['msg'] = 'Data merk tidak valid.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['password'])) {
			$response['msg'] = 'Password tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$cek_password = $this->mst_kantong_darah_model->cek_password($post['password']);
		if ($cek_password) {
			$simpan = $this->mst_kantong_darah_model->batal_master_merk_kantong_darah($post);
			if ($simpan) {
				$response['status'] = TRUE;
				$response['msg'] = 'Berhasil menghapus data master merk kantong darah.';
			} else {
				$response['msg'] = 'Gagal simpan pada database.';
			}
		} else {
			$response['msg'] = 'Password salah.';
		}
		echo json_encode($response);
	}

	public function get_lot() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['merk_kode'])) {
			echo json_encode($response);
			return FALSE;
		}
		$data_lot = $this->mst_kantong_darah_model->get_lot($post);
		if (!empty($data_lot)) {
			$response['status'] = TRUE;
			$response['data'] = $data_lot;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data lot.';
		}
		echo json_encode($response);
	}
	public function simpan_lot() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['merk_kode'])) {
			$response['msg'] = 'Merk tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['lot'])) {
			$response['msg'] = 'No. Lot tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['tgl_expired'])) {
			$response['msg'] = 'Tgl. Expired tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$cek_lot = $this->mst_kantong_darah_model->cek_lot($post);
		if (!empty($cek_lot)) {
			$response['msg'] = 'No. Lot harus berbeda pada setiap merk kantong darah.';
			echo json_encode($response);
			return FALSE;
		}
		$simpan = $this->mst_kantong_darah_model->simpan_lot($post);
		if ($simpan) {
			$response['status'] = TRUE;
			$response['msg'] = 'Berhasil simpan data lot.';
		} else {
			$response['msg'] = 'Gagal simpan pada database.';
		}
		echo json_encode($response);
	}
	public function batal_lot() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['merk_kode'])) {
			$response['msg'] = 'Data merk tidak valid.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['lot_kode'])) {
			$response['msg'] = 'Data lot tidak valid.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['password'])) {
			$response['msg'] = 'Password tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$cek_password = $this->mst_kantong_darah_model->cek_password($post['password']);
		if ($cek_password) {
			$simpan = $this->mst_kantong_darah_model->batal_lot($post);
			if ($simpan) {
				$response['status'] = TRUE;
				$response['msg'] = 'Berhasil menghapus data lot.';
			} else {
				$response['msg'] = 'Gagal simpan pada database.';
			}
		} else {
			$response['msg'] = 'Password salah.';
		}
		echo json_encode($response);
	}

	function get_option_jenis_kantong() {
		$jenis_kantong = $this->mst_kantong_darah_model->get_jenis_kantong();
		$string_jenis_kantong = '<option value="">...</option>';
		foreach ($jenis_kantong as $row) {
			$string_jenis_kantong .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_jenis_kantong;
	}
	function get_option_antikoagulan() {
		$antioagulan = $this->mst_kantong_darah_model->get_antikoagulan();
		$string_antioagulan = '<option value="">...</option>';
		foreach ($antioagulan as $row) {
			$string_antioagulan .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_antioagulan;
	}
	public function get_barang() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Paramter tidak valid.'
		);
		$kode = $this->input->get('kode');
		if (empty($kode)) {
			echo json_encode($response['data']);
			return FALSE;
		}
		$data_barang = $this->mst_kantong_darah_model->get_barang($kode);
		if (!empty($data_barang)) {
			$response['status'] = TRUE;
			$response['data'] = $data_barang;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan Barang.';
		}
		echo json_encode($response['data']);
	}
	public function get_pabrikan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Paramter tidak valid.'
		);
		$kode = $this->input->get('kode');
		if (empty($kode)) {
			echo json_encode($response['data']);
			return FALSE;
		}
		$data_pabrikan = $this->mst_kantong_darah_model->get_pabrikan($kode);
		if (!empty($data_pabrikan)) {
			$response['status'] = TRUE;
			$response['data'] = $data_pabrikan;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan Pabrikan.';
		}
		echo json_encode($response['data']);
	}
}