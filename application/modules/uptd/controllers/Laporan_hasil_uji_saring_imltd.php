<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_hasil_uji_saring_imltd extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$models = array('uptd/laporan_hasil_uji_saring_imltd_model');
		$this->load->model($models);
		$this->menu['top_menu'] = TRUE;
		$this->menu['title'] = 'Laporan Hasil Uji Saring IMLTD';
	}
	public function index() {
		$data['menu'] = $this->menu;
		$data['goldar'] = $this->load_goldar();
		$this->render('uptd/view_laporan_hasil_uji_saring_imltd', $data, $this->menu, FALSE);
	}
	public function load_laporan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid'
		);
		$post = $this->input->post();
		$cek = $this->cek_param($post);
		if ($cek['isValid']) {
			$data = $this->laporan_hasil_uji_saring_imltd_model->db_get_laporan($cek['newParam']);
			$response['data'] = $data;
			if ($data) {
				$response['status'] = TRUE;
				$response['msg'] = '';
			} else {
				$response['status'] = FALSE;
				$response['msg'] = 'Tidak ditemukan data';
			}
		} else {
			$response['status'] = FALSE;
			$response['msg'] = $cek['msgValid'];
		}
		echo json_encode($response);
	}
	public function download_csv() {
		$response = array(
			'status' => FALSE,
			'msg' => ''
		);
		$post = $this->input->post();
		$cek = $this->cek_param($post);

		$title = 'Laporan Hasil Uji Saring IMLTD';
		$fileName = 'laporan_hasil_uji_saring_imltd.csv';
		if ($cek['isValid']) {
			$data = $this->laporan_hasil_uji_saring_imltd_model->db_get_laporan($cek['newParam']);
			$header = array();
			$header[] = array($title);
			$header[] = array('');
			$header[] = array(
				'NO',
				'TGL. AFTAP',
				// 'TGL. AFTAP SORT',
				'TGL. SKRINING',
				// 'TGL. SKRINING SORT',
				'NO. KARTU',
				'NO. BARCODE',
				'NO. KANTONG',
				'GOLDAR',
				'GENDER',
				'USIA',
				'HBSAG',
				'HCV',
				'HIV',
				'SIFILIS',
				'DUPLO HBSAG',
				'',
				'DUPLO HCV',
				'',
				'DUPLO HIV',
				'',
				'DUPLO SIFILIS',
				'',
				'ULTRIO',
				'DHBV',
				'DHCV',
				'DHIV'
			);
			$header[] = array(
				'',
				'',
				// '',
				'',
				// '',
				'',
				'',
				'',
				'',
				'',
				'',
				'',
				'',
				'',
				'',
				'SELANG 1',
				'SELANG 2',
				'SELANG 1',
				'SELANG 2',
				'SELANG 1',
				'SELANG 2',
				'SELANG 1',
				'SELANG 2',
				'',
				'',
				'',
				''
			);

			$outputfile = FCPATH . 'tmp_mount/' . $fileName;
			$fp = fopen($outputfile, 'w');
			foreach ($header as $fields) {
				fputcsv($fp, $fields, ";");
			}
			if (!empty($data)) {
				foreach ($data as $fields) {
					unset($fields['tgl_aftap_sort']);
					unset($fields['tgl_skrining_sort']);
					fputcsv($fp, $fields, ";");
				}
			}
			fclose($fp);

			$response = array(
				'status' => TRUE, 
				'file_name' => $fileName,
				'file_url' => base_url('tmp_mount/' . $fileName),
			);
			echo json_encode($response);
		} else {
			$response = array(
				'status' => FALSE, 
				'msg' => $cek['msgValid']
			);
			echo json_encode($response);
		}
	}
	public function unlink() {
		$file_name = $this->input->post('file_name');
		unlink(FCPATH . 'tmp_mount/' . $file_name);
		header('Content-Type: application/json');
		echo json_encode(array('status' => true));
	}
	function cek_param($param) {
		$isValid = TRUE;
		$msgValid = '';
		if (empty($param['no_kartu']) AND empty($param['no_barcode']) AND empty($param['no_kantong'])) {
			if ((empty($param['tanggal_aftap_awal']) OR empty($param['tanggal_aftap_akhir'])) AND (empty($param['tanggal_skrining_awal']) OR empty($param['tanggal_skrining_akhir']))) {
				$isValid = FALSE;
				$msgValid = 'Pencarian tanpa <b>No. Kartu</b> / <b>No. Barcode</b> / <b>No. Kantong</b>, harus melilih <b>Tgl. Aftap</b> / <b>Tgl. Skrining</b>.';
			}
		}
		$cek = array(
			'isValid' => $isValid,
			'msgValid' => $msgValid,
			'newParam' => $param
		);
		return $cek;
	}
	function load_goldar() {
		$optionGoldar = '<option value="">- SEMUA -</option>';
		$data = $this->laporan_hasil_uji_saring_imltd_model->db_get_ref_goldar();
		foreach ($data as $value) {
			$optionGoldar .= '<option value="' . $value['kode'] . '">' . $value['text'] . '</option>';
		}
		return $optionGoldar;
	}
}