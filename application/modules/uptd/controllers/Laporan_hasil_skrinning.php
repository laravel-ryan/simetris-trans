<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_hasil_skrinning extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->helper(array('uptd_helper'));
		$this->load->model(array('uptd/trans_hasil_skrinning_model', 'uptd/laporan_hasil_skrinning_model'));
		$this->menu['top_menu'] = TRUE;
	}
	public function index() {
		$this->menu['active'] = 3;
		$data['title'] = 'LAPORAN HASIL SKRINING';
		$this->render('view_laporan_hasil_skrinning', $data, $this->menu, FALSE);
	}
	public function load_data() {
		$response = array(
			'valid' => TRUE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		$cek = $this->cek_param($post);
		if (!$cek['is_valid']) {
			$response['msg'] = $cek['msg_valid'];
			echo json_encode($response);
			return FALSE;
		}
		$data = $this->laporan_hasil_skrinning_model->load_data($cek['new_param']);
		if (!empty($data)) {
			$response['status'] = TRUE;
			$response['data'] = $data;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data.';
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
		$title = 'Laporan Hasil Skrining';
		$file_name = 'laporan_hasil_skrining.csv';
		if ($cek['is_valid']) {
			$data = $this->laporan_hasil_skrinning_model->load_data($cek['new_param']);
			$header = array();
			$header[] = array($title);
			$header[] = array('');
			if ($cek['new_param']['selectMetode'] == '1') {
				$header[] = array(
					'NO',
					'TGL. AFTAP',
					'TGL. SKRINING',
					'JAM SKRINING',
					'NO. BARCODE',
					'NO. KANTONG',
					'GOLDAR',
					'SIFILIS',
					'',
					'HBsAg',
					'',
					'ANTI HCV',
					'',
					'HIV Ag/Ab',
					'',
					'DIPERIKSA OLEH',
					'DICEK OLEH'
				);
				$header[] = array(
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'S/CO',
					'Hasil',
					'S/CO',
					'Hasil',
					'S/CO',
					'Hasil',
					'S/CO',
					'Hasil',
					'',
					''
				);
			} else if ($cek['new_param']['selectMetode'] == '2') {
				$header[] = array(
					'NO',
					'TGL. AFTAP',
					'TGL. SKRINING',
					'JAM SKRINING',
					'NO. BARCODE',
					'NO. KANTONG',
					'GOLDAR',
					'Ultrio Elite',
					'',
					'dHIV',
					'',
					'dHBV',
					'',
					'dHCV',
					'',
					'DIPERIKSA OLEH',
					'DICEK OLEH'
				);
				$header[] = array(
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'S/CO',
					'Hasil',
					'S/CO',
					'Hasil',
					'S/CO',
					'Hasil',
					'S/CO',
					'Hasil',
					'',
					''
				);
			}

			$outputfile = FCPATH . 'tmp_mount/' . $file_name;
			$fp = fopen($outputfile, 'w');
			foreach ($header as $fields) {
				fputcsv($fp, $fields, ";");
			}
			if (!empty($data)) {
				foreach ($data as $fields) {
					if ($cek['new_param']['selectMetode'] == '1') {
						$temp = array(
							'row_number' => $fields['row_number'],
							'tgl_aftap' => $fields['tgl_aftap'],
							'tgl_skrining' => $fields['tgl_skrining'],
							'jam_skrining' => $fields['jam_skrining'],
							'no_barcode' => $fields['no_barcode'],
							'no_kantong' => $fields['no_kantong'],
							'goldar_rhesus' => $fields['goldar_rhesus'],
							'sifilis_skrining' => $fields['sifilis_skrining'],
							'sifilis_hasil' => $fields['sifilis_hasil'],
							'hbsag_skrining' => $fields['hbsag_skrining'],
							'hbsag_hasil' => $fields['hbsag_hasil'],
							'hcv_skrining' => $fields['hcv_skrining'],
							'hcv_hasil' => $fields['hcv_hasil'],
							'hiv_skrining' => $fields['hiv_skrining'],
							'hiv_hasil' => $fields['hiv_hasil'],
							'pegawai_periksa' => $fields['pegawai_periksa'],
							'pegawai_cek' => $fields['pegawai_cek']
						);
						fputcsv($fp, $temp, ";");
					} else if ($cek['new_param']['selectMetode'] == '2') {
						$temp = array(
							'row_number' => $fields['row_number'],
							'tgl_aftap' => $fields['tgl_aftap'],
							'tgl_skrining' => $fields['tgl_skrining'],
							'jam_skrining' => $fields['jam_skrining'],
							'no_barcode' => $fields['no_barcode'],
							'no_kantong' => $fields['no_kantong'],
							'goldar_rhesus' => $fields['goldar_rhesus'],
							'utrio_skrining' => $fields['utrio_skrining'],
							'utrio_hasil' => $fields['utrio_hasil'],
							'dhiv_skrining' => $fields['dhiv_skrining'],
							'dhiv_hasil' => $fields['dhiv_hasil'],
							'dhbv_skrining' => $fields['dhbv_skrining'],
							'dhbv_hasil' => $fields['dhbv_hasil'],
							'dhcv_skrining' => $fields['dhcv_skrining'],
							'dhcv_hasil' => $fields['dhcv_hasil'],
							'pegawai_periksa' => $fields['pegawai_periksa'],
							'pegawai_cek' => $fields['pegawai_cek']
						);
						fputcsv($fp, $temp, ";");
					}
				}
			}
			fclose($fp);

			$response = array(
				'status' => TRUE, 
				'file_name' => $file_name,
				'file_url' => base_url('tmp_mount/' . $file_name),
			);
			echo json_encode($response);
		} else {
			$response = array(
				'status' => FALSE, 
				'msg' => $cek['msg_valid']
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
		$is_valid = TRUE;
		$msg_valid = '';
		if (empty($param['inputNoKartuDonor']) AND empty($param['inputNoBarcode']) AND empty($param['inputNoKantongDonor'])) {
			if ((empty($param['inputTglAwalPenerimaan']) OR empty($param['inputTglAkhirPenerimaan'])) AND (empty($param['inputTglAwalSkrinning']) OR empty($param['inputTglAkhirSkrinning']))) {
				$is_valid = FALSE;
				$msg_valid = 'Pencarian tanpa <b>No. Barcode</b> / <b>No. Kantong</b>, harus melilih <b>Tgl. Aftap</b> / <b>Tgl. Skrining</b>.';
			}
		}
		$cek = array(
			'is_valid' => $is_valid,
			'msg_valid' => $msg_valid,
			'new_param' => $param
		);
		return $cek;
	}
}
