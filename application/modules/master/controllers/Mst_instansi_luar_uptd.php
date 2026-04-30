<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Mst_instansi_luar_uptd extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model(array('master/mst_instansi_luar_uptd_model'));
		$this->menu['top_menu'] = TRUE;
	}
	public function index() {
		$data['title'] = 'MASTER - MASTER INSTANSI LUAR UPTD';
		$data['option_negara'] = $this->get_option_negara();
		$this->render('master/view_mst_instansi_luar_uptd', $data, $this->menu, FALSE);
	}
	function get_option_negara() {
		$negara = $this->mst_instansi_luar_uptd_model->get_negara();
		$string_negara = '<option value="">...</option>';
		foreach ($negara as $row) {
			$string_negara .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_negara;
	}
	public function get_option_provinsi() {
		$response = '<option value="">...</option>';
		$kode_negara = $this->input->post('kode_negara');
		if (empty($kode_negara)) {
			echo json_encode($response);
			return FALSE;
		}
		$provinsi = $this->mst_instansi_luar_uptd_model->get_provinsi($kode_negara);
		foreach ($provinsi as $row) {
			$response .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		echo json_encode($response);
	}
	public function get_option_kabupaten_kota() {
		$response = '<option value="">...</option>';
		$kode_provinsi = $this->input->post('kode_provinsi');
		if (empty($kode_provinsi)) {
			echo json_encode($response);
			return FALSE;
		}
		$kabupaten_kota = $this->mst_instansi_luar_uptd_model->get_kabupaten_kota($kode_provinsi);
		foreach ($kabupaten_kota as $row) {
			$response .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		echo json_encode($response);
	}
	public function get_instansi_luar() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$kode_instansi = $this->input->post('kode_instansi');
		$data_instansi_luar = $this->mst_instansi_luar_uptd_model->get_instansi_luar($kode_instansi);
		if (!empty($data_instansi_luar)) {
			$response['status'] = TRUE;
			$response['data'] = $data_instansi_luar;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data master instansi luar.';
		}
		echo json_encode($response);
	}
	public function simpan_instansi_luar() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['nama'])) {
			$response['msg'] = 'Nama tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$simpan = $this->mst_instansi_luar_uptd_model->simpan_instansi_luar($post);
		if ($simpan) {
			$response['status'] = TRUE;
			$response['msg'] = 'Berhasil simpan instansi luar.';
		} else {
			$response['msg'] = 'Gagal simpan database.';
		}
		echo json_encode($response);
	}
}