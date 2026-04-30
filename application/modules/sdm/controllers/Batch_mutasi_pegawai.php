<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Batch_mutasi_pegawai extends MY_Controller {
	private $userSupervisorCuti;
	private $isGroupSupervisorCuti;

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$model = array('sdm/batch_mutasi_pegawai_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');

		$this->render('sdm/view_batch_mutasi_pegawai', $data, $this->menu, FALSE);
	}

	public function listPegawaiAktif() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid!',
		);

		$post = $this->input->post();
		if (!empty($post['radCariDataPegawai'])) {
			$this->load->model('sdm/trans_pengajuan_cuti_model');
			$data = $this->trans_pengajuan_cuti_model->getDataPegawaiAktifByParams($post);

			if ($data->num_rows() > 0) {
				$response['status'] = TRUE;
				$response['msg'] = '';
				$response['data'] = $data->result_array();
			} else {
				$response['msg'] = 'Tidak ada data yang ditemukan.';
			}
		}

		echo json_encode($response);
	}
	
	public function simpan() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Tidak ada data untuk disimpan!'
		);
		
		$post = $this->input->post();
		
		if (!empty($post)) {
			if(empty($post['pegawai'])) {
				$response['status'] = "Daftar mutasi masih kosong. Silakan pilih pegawai untuk dimutasikan.";

				json_encode($response);
				return FALSE;
			}

			$response = $this->batch_mutasi_pegawai_model->dbSimpan($post);
		}

		echo json_encode($response);
	}

}

/*
 * End of file Batch_mutasi_pegawai.php
 * Location: /application/modules/sdm/controllers
 */