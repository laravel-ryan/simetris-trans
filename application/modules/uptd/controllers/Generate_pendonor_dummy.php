<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Generate_pendonor_dummy extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('uptd/generate_pendonor_dummy_model');
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data = array(
			'username' => $this->session->userdata('username'),
			'login_as_super_admin' => $this->session->userdata('isadmin') ? '1' : '0',
		);

		$this->render('uptd/view_generate_pendonor_dummy', $data, $this->menu, FALSE);
	}

	public function generate() {
		@header('Content-Type: application/json');

		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Jumlah pendonor tidak valid.',
		);

		$jumlah = (int) $this->input->post('jumlah');
		if ($jumlah < 1 || $jumlah > 200) {
			echo json_encode($response);
			return;
		}

		$namaPendonor = $this->loadNamaPendonor();
		if (empty($namaPendonor)) {
			$response['msg'] = 'File database/nama_pendonor_dummy.json tidak ditemukan atau tidak valid.';
			echo json_encode($response);
			return;
		}

		try {
			$hasil = $this->generate_pendonor_dummy_model->generate(
				$jumlah,
				$namaPendonor,
				$this->session->userdata('userid')
			);

			if ($hasil['status']) {
				$response['status'] = TRUE;
				$response['data'] = $hasil['data'];
				$response['msg'] = $jumlah . ' pendonor dummy beserta pemeriksaan HB/golongan darah dan pemeriksaan dokter berhasil dibuat.';
			} else {
				$response['msg'] = $hasil['msg'];
			}
		} catch (Exception $e) {
			log_message('error', 'Generate pendonor dummy gagal: ' . $e->getMessage());
			$response['msg'] = 'Generator gagal memproses data. Tidak ada data yang disimpan.';
		}

		echo json_encode($response);
	}

	private function loadNamaPendonor() {
		$file = FCPATH . 'database/nama_pendonor_dummy.json';
		if (!is_file($file) || !is_readable($file)) {
			return array();
		}

		$data = json_decode(file_get_contents($file), TRUE);
		if (!is_array($data)) {
			return array();
		}

		$nama = array();
		foreach ($data as $item) {
			$item = trim(preg_replace('/\s+/', ' ', $item));
			if ($item !== '') {
				$nama[] = strtoupper($item);
			}
		}

		return array_values(array_unique($nama));
	}
}

/*
 * End of file Generate_pendonor_dummy.php
 * Location: application/modules/uptd/controllers
 */
