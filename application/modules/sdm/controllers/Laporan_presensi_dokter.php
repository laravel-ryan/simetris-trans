<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_presensi_dokter extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$model = array('sdm/laporan_presensi_dokter_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? '1' : '0';
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
		$this->data['data_ksm'] = $this->laporan_presensi_dokter_model->getDataKSM();

		$this->render('sdm/view_laporan_presensi_dokter', $data, $this->menu, FALSE);
	}

	public function loadData() {
		$post = $this->input->post();

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if (!empty($post)) {
			$data = $this->laporan_presensi_dokter_model->dbGetDataLaporan($post);
			if ($data->num_rows() > 0) {
				$response['status'] = TRUE;
				$response['msg'] = "";
				$response['data'] = $data->result_array();
			} else {
				$response['msg'] = "Tidak ada data untuk ditampilkan.";
			}
		}

		echo json_encode($response);
	}

	public function loadDetailPresensi() {
		$post = $this->input->post();

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if (!empty($post)) {
			$post['getDetailPerPegawai'] = TRUE;
			$response = $this->laporan_presensi_dokter_model->dbGetDataDetail($post);
		}

		echo json_encode($response);
	}

	function exportExcel() {
		$params = $this->input->post();
		
		if(isset($params['bulan']) && isset($params['tahun'])) {
			$bulan = $params['bulan'];
			$tahun = $params['tahun'];				
			$tanggalAwal = '01-'.$bulan.'-'.$tahun;
			// Mengubah objek DateTime ke tanggal akhir bulan
			$dtAwal = new DateTime("{$tahun}-{$bulan}-01");
			$tanggalAkhir = $dtAwal->modify('last day of this month')->format('d-m-Y');

			// get data
			$laporan = $this->laporan_presensi_dokter_model->dbGetDataLaporan($params);

			$response['header'] = array();
			$response['data'] = array();

			if ($laporan->num_rows()) {
				foreach ($laporan->result() as $key => $row) {
					$response['data'][] = array(
						($key+1),
						' ' .$row->NIP . ' ',
						$row->NAMA,
						$row->NAMA_KSM,
						$row->NAMA_STATUS_PEGAWAI,
						$row->HANDKEY,
						$row->TANGGAL_PRESENSI,
						$row->JAM_IN_FINAL,
						$row->JAM_OUT_FINAL,
						$row->DURASI,
					);
				}

				$response['header'] = array(
					'NO.',
					'NIP',
					'NAMA',
					'NAMA KSM',
					'NAMA STATUS PEGAWAI',
					'HANDKEY',
					'TANGGAL PRESENSI',
					'JAM IN',
					'JAM OUT',
					'DURASI',
				);
				array_unshift($response['data'], $response['header']);

				$fileName = "laporan_presensi_dokter " . $tanggalAwal . " - " . $tanggalAkhir . "_" . microtime();

				$this->load->library('xlsx');

				$objWriter = new XLSXWriter();
				$objWriter->writeSheet($response['data'], "Sheet1", array());
				header('Set-Cookie: fileDownload=true; path=/');
				header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
				header('Content-Disposition: attachment;filename="' . $fileName . '.xlsx"');
				header('Cache-Control: max-age=0'); //no cache
				echo $objWriter->writeToString();
				return TRUE;
			} else {
				echo 'Data Kosong';
			}
		} else {
			echo 'Periode tanggal harus diisi.';
		}
	}

	function exportDetailExcel() {
		$params = $this->input->post();
		
		if(isset($params['bulan']) && isset($params['tahun'])) {
			$bulan = $params['bulan'];
			$tahun = $params['tahun'];				
			$tanggalAwal = '01-'.$bulan.'-'.$tahun;
			// Mengubah objek DateTime ke tanggal akhir bulan
			$dtAwal = new DateTime("{$tahun}-{$bulan}-01");
			$tanggalAkhir = $dtAwal->modify('last day of this month')->format('d-m-Y');

			// get data
			$laporan = $this->laporan_presensi_dokter_model->dbGetDataDetail($params);

			$response['header'] = array();
			$response['data'] = array();

			if ($laporan['data']) {
				foreach ($laporan['data'] as $key => $row) {
					$response['data'][] = array(
						($key+1),
						' ' .$row['NIP'] . ' ',
						$row['NAMA'],
						$row['NAMA_KSM'],
						$row['NAMA_STATUS_PEGAWAI'],
						$row['HANDKEY'],
						$row['TANGGAL_PRESENSI'],
						$row['JAM_IN_FINAL'],
						$row['JAM_OUT_FINAL'],
						$row['DURASI'],
						$row['STATUS_PRESENSI']
					);
				}

				$response['header'] = array(
					'NO.',
					'NIP',
					'NAMA',
					'NAMA KSM',
					'NAMA STATUS PEGAWAI',
					'HANDKEY',
					'TANGGAL PRESENSI',
					'JAM IN',
					'JAM OUT',
					'DURASI',
					'STATUS PRESENSI',
				);
				array_unshift($response['data'], $response['header']);

				$fileName = "laporan_detail_presensi_dokter " . $tanggalAwal . " - " . $tanggalAkhir . "_" . microtime();

				$this->load->library('xlsx');

				$objWriter = new XLSXWriter();
				$objWriter->writeSheet($response['data'], "Sheet1", array());
				header('Set-Cookie: fileDownload=true; path=/');
				header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
				header('Content-Disposition: attachment;filename="' . $fileName . '.xlsx"');
				header('Cache-Control: max-age=0'); //no cache
				echo $objWriter->writeToString();
				return TRUE;
			} else {
				echo 'Data Kosong';
			}
		} else {
			echo 'Periode tanggal harus diisi.';
		}
	}

	function getPegawaiBySmf() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid.ss"
		);

		$post = $this->input->post();

		if(isset($post['smf']) && isset($post['bulan']) && isset($post['tahun'])) {	
			$response = $this->laporan_presensi_dokter_model->dbGetPegawaiBySmf($post);
		}

		echo json_encode($response);
	}

}

/*
 * End of file laporan_presensi_dokter.php
 * Location: /application/modules/sdm/controllers
 */