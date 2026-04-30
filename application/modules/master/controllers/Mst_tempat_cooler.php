<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Mst_tempat_cooler extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model(array('master/mst_tempat_cooler_model'));
		$this->menu['top_menu'] = TRUE;
	}
	public function index() {
		$data['title'] = 'MASTER - MASTER TEMPAT COOLER';
		$this->render('master/view_mst_tempat_cooler', $data, $this->menu, FALSE);
	}
	public function get_master_penyimpanan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$kode_alat = $this->input->post('kode_alat');
		$data_penyimpanan = $this->mst_tempat_cooler_model->get_master_penyimpanan($kode_alat);
		if (!empty($data_penyimpanan)) {
			$response['status'] = TRUE;
			$response['data'] = $data_penyimpanan;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data master penyimpanan.';
		}
		echo json_encode($response);
	}
	public function simpan_master_penyimpanan() {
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
		if (empty($post['label'])) {
			$response['msg'] = 'Label tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['ruangan'])) {
			$response['msg'] = 'Ruangan tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$simpan = $this->mst_tempat_cooler_model->simpan_master_penyimpanan($post);
		if ($simpan) {
			$response['status'] = TRUE;
			$response['msg'] = 'Berhasil simpan alat penyimpanan.';
		} else {
			$response['msg'] = 'Gagal simpan database.';
		}
		echo json_encode($response);
	}
}