<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of dokter_spesialis
 *
 * @author arbudt
 */
class Dokter_spesialis extends MY_Controller {

	//put your code here
	function __construct() {
		parent::__construct();
		$this->load->library('form_validation');
		$model = array('sdm/dokter_spesialis_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	function index() {
		$this->menu['active'] = 3;
		$data = array();

		$optionsSmf['0'] = 'Semua';
		$dataSmf = $this->dokter_spesialis_model->dataSmf();
		if ($dataSmf != NULL) {
			foreach ($dataSmf as $row) {
				$optionsSmf[$row->KODE] = $row->NAMA;
			}
		}
		$data['optionsSmf'] = $optionsSmf;

		$this->render('view_dokter_spesialis', $data, $this->menu, FALSE);
	}

	public function load_data() {
		$result = array(
			'data' => NULL,
			'message' => NULL
		);
//		if (
//				(!empty($_POST['cekSmf']) && !empty($_POST['smf'])) ||
//				(!empty($_POST['cekNamaDokter']) && !empty($_POST['namaDokter']))
//		) {
		$nama = NULL;
		if (!empty($_POST['cekNamaDokter']) && !empty($_POST['namaDokter'])) {
			$nama = strtolower(trim($_POST['namaDokter']));
		}
		$smf = NULL;
		if (!empty($_POST['cekSmf']) && !empty($_POST['smf'])) {
			$smf = $_POST['smf'];
		}
		$filter = array(
			'namaDokter' => $nama,
			'smf' => $smf
		);

		$dataPegawai = $this->dokter_spesialis_model->dataDokter($filter);
		if (!empty($dataPegawai)) {
			$result['data'] = $dataPegawai;
			$result['message'] = 'Data ditemukan sebanyak ' . count($dataPegawai);
		} else {
			$result['message'] = 'Tidak ada data ditemukan';
		}
//		} else {
//			$result['message'] = 'Masukkan filter pencarian';
//		}
		echo json_encode($result);
	}

	function preview_file($idFile) {
		if (!empty($idFile)) {
			$dataFile = $this->dokter_spesialis_model->dataFile($idFile);
			if (!empty($dataFile->NAMA_FILE)) {
				$header = '';
				$type = 'pdf';
				if ($type == 'pdf') {
					$header = 'Content-Type: application/pdf';
				} else if ($type == 'gif') {
					$header = 'Content-Type: image/gif';
				} else if ($type == 'jpg') {
					$header = 'Content-Type: image/jpg';
				} else if ($type == 'png') {
					$header = 'Content-Type: image/png';
				} else if ($type == 'jpeg') {
					$header = 'Content-Type: image/jpeg';
				} else {
					$header = 'Content-Type: image/png';
				}
				// tadinya set file servernya upload_spk_dokter
				getContentFileServer('upload_skketenagakerjaan', $dataFile->NAMA_FILE, $header);
			} else {
				echo 'File Tidak ditemukan';
			}
		} else {
			echo 'Id file kosong';
		}
	}

	function test() {
		getContentFileServer('upload_spk_dokter', '1510990268591_dr.bambang_hariwiyanto,sp.tht-kl(k).pdf', 'Content-Type: application/pdf');
	}

	public function get_file($idDetHasil = '') {
		if (!empty($idDetHasil)) {
			$file = $this->ekspedisi_rujuk_parsial_model->getFileEkspedisi($idDetHasil);
			if (!empty($file->DATA_HASIL)) {
				$header = '';
				$type = 'pdf';
				if ($type == 'pdf') {
					$header = 'Content-Type: application/pdf';
				} else if ($type == 'gif') {
					$header = 'Content-Type: image/gif';
				} else if ($type == 'jpg') {
					$header = 'Content-Type: image/jpg';
				} else if ($type == 'png') {
					$header = 'Content-Type: image/png';
				} else if ($type == 'jpeg') {
					$header = 'Content-Type: image/jpeg';
				} else {
					$header = 'Content-Type: image/png';
				}
				// tadinya set file servernya upload_spk_dokter
				getContentFileServer('upload_skketenagakerjaan', $file->DATA_HASIL, $header);
			}
		}
	}

}
