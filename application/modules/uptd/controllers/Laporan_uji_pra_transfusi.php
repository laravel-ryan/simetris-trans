<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_uji_pra_transfusi extends MY_Controller {

	private $kodeMapping = array();

	public function __construct() {
		parent::__construct();
		$model = array(
			'uptd/laporan_uji_pra_transfusi_model'
		);
		$this->load->helper(array('uptd'));
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->kodeMapping = array(
			'titleMenu' => 'LAPORAN UJI PRA TRANSFUSI'
		);
	}

	public function index() {
		$this->menu['active'] = 3;
		$data['kodeMapping'] = $this->kodeMapping;
		// $data['header'] = $this->load_header();
		$this->render('view_laporan_uji_pra_transfusi', $data, $this->menu, FALSE);
	}

	public function load_data() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		
		$post = $this->input->post();
		
		// Validation
		$hasValidFilter = false;
		
		// Check if any specific field filter is used
		if (!empty($post['noWo']) || !empty($post['noSampel']) || 
		    !empty($post['noLembarKerja']) || !empty($post['noRm'])) {
			$hasValidFilter = true;
		}
		
		// Check if any date range filter is used
		if (!$hasValidFilter) {
			if ((!empty($post['tanggalAwalWo']) && !empty($post['tanggalAkhirWo'])) ||
			    (!empty($post['tanggalAwalSample']) && !empty($post['tanggalAkhirSample'])) ||
			    (!empty($post['tanggalAwalLembarKerja']) && !empty($post['tanggalAkhirLembarKerja']))) {
				$hasValidFilter = true;
			}
		}
		
		if (!$hasValidFilter) {
			$response['msg'] = 'Harap isi minimal satu filter pencarian (tanggal atau field spesifik).';
			echo json_encode($response);
			return FALSE;
		}
		
		$data = $this->laporan_uji_pra_transfusi_model->loadData($post);
		
		if (!empty($data)) {
			$response['status'] = TRUE;
			$response['data'] = $data;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data.';
		}
		
		echo json_encode($response);
	}

	public function loadSubPoliklinik() {
		$post = $this->input->post();
		if (!empty($post['key'])) {
			$key = strtolower($post['key']);
			$data = $this->laporan_uji_pra_transfusi_model->dbGetSubPoliklinik($key);
			echo '<option value="">...</option>';
			foreach ($data->result() as $row) {
				echo '<option value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
			}
		}
	}

	public function loadRuangRawat() {
		$post = $this->input->post();
		if (!empty($post['key'])) {
			$key = strtolower($post['key']);
			$data = $this->laporan_uji_pra_transfusi_model->dbGetRuangRawat($key);
			echo '<option value="">...</option>';
			foreach ($data->result() as $row) {
				echo '<option value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
			}
		}
	}

	public function download_excel() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => ''
		);
		
		$post = $this->input->post();
		
		// Validation (same as download_csv)
		$hasValidFilter = false;
		
		if (!empty($post['noWo']) || !empty($post['noSampel']) || 
		    !empty($post['noLembarKerja']) || !empty($post['noRm'])) {
			$hasValidFilter = true;
		}
		
		if (!$hasValidFilter) {
			if ((!empty($post['tanggalAwalWo']) && !empty($post['tanggalAkhirWo'])) ||
			    (!empty($post['tanggalAwalSample']) && !empty($post['tanggalAkhirSample'])) ||
			    (!empty($post['tanggalAwalLembarKerja']) && !empty($post['tanggalAkhirLembarKerja']))) {
				$hasValidFilter = true;
			}
		}
		
		if (!$hasValidFilter) {
			$response['msg'] = 'Harap isi minimal satu filter pencarian.';
			echo json_encode($response);
			return FALSE;
		}

		$data = $this->laporan_uji_pra_transfusi_model->loadData($post);
		
		if (!empty($data)) {
			foreach ($data as $i => $value) {
				$response['data'][] = array(
					($i + 1),
					$value['NORM'],
					$value['NAMA_PASIEN'],
					$value['TGL_LAHIR'],
					$value['NAMA_GOL_DARAH'],
					$value['NAMA_RHESUS'],
					$value['USIA'],
					$value['GENDER'],
					$value['NO_WO'],
					$value['NO_SAMPLE'],
					$value['NO_LEMBAR_KERJA'],
					$value['TGL_LEMBAR_KERJA'],
					$value['NAMA_JENIS_PLY'],
					$value['NAMA_POLIKLINIK'],
					$value['NAMA_SUB_KLINIK'],
					$value['WB'],
					$value['PRC'],
					$value['TC'],
					$value['FFP'],
					$value['AHF'],
					$value['WRC'],
					$value['TA'],
					$value['LP'],
					$value['PK'],
					$value['PRC_LDP'],
					$value['TOTAL'],
					$value['HASIL_RINGKAS'],
					$value['NAMA_PEG_PROSES']
				);
			}
		}
		
		$dataHeader = array(
			'NO.',
			'NO. RM',
			'NAMA PASIEN',
			'TGL. LAHIR',
			'GOLONGAN DARAH',
			'RHESUS',
			'USIA',
			'JENIS KELAMIN',
			'NO. WO',
			'NO. SAMPLE',
			'NO. LEMBAR KERJA',
			'TGL. LEMBAR KERJA',
			'JENIS PELAYANAN',
			'POLIKLINIK',
			'SUB POLIKLINIK',
			'WB',
			'PRC',
			'TC',
			'FFP',
			'AHF',
			'WRC',
			'TA',
			'LP',
			'PK',
			'PRC LDP',
			'TOTAL',
			'HASIL RINGKAS',
			'PETUGAS PROSES'
		);

		$filename = "LAPORAN_UJI_PRA_TRANSFUSI.xls";
		$this->load->library('xlsx');
		array_unshift($response['data'], $dataHeader);
		
		$objWriter = new XLSXWriter();
		$objWriter->writeSheet($response['data'], $filename, array());
		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');
		echo $objWriter->writeToString();
		exit();
	}

}


/*
 * End of file Laporan_uji_pra_transfusi.php
 * Location: /application/modules/uptd/controllers/
 */