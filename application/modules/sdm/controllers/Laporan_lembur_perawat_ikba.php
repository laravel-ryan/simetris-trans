<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_lembur_perawat_ikba extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$model = array('sdm/laporan_lembur_perawat_ikba_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? '1' : '0';
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';

		$this->render('sdm/view_laporan_lembur_perawat_ikba', $data, $this->menu, FALSE);
	}

	public function loadData() {
		$post = $this->input->post();

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if (!empty($post)) {
			$response = $this->laporan_lembur_perawat_ikba_model->dbGetDataLaporan($post);
		}

		echo json_encode($response);
	}

	public function loadDetailLembur() {
		$post = $this->input->post();

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if (!empty($post)) {
			$response = $this->laporan_lembur_perawat_ikba_model->dbGetDetailLembur($post);
		}

		echo json_encode($response);
	}

	function exportExcel() {
		$post = $this->input->post();
		if (!empty($post['periode'])) {

			// get data
			$data = $this->laporan_lembur_perawat_ikba_model->dbGetDataLaporan($post);

			$response['header'] = array();
			$response['data'] = array();

			if (!empty($data['data'])) {
				foreach ($data['data'] as $key => $row) {
					$response['data'][] = array(
						($key+1),
						$row['NAMA_PERAWAT'],
						"'".$row['NIP'],
						$row['NAMA_SATKER'],
						$row['JML_PASIEN_LEMBUR'],
						$row['JML_JAM_LEMBUR'],
						$row['JML_JAM_OPERASI'],
					);
				}

				$periode = $post['periode'];
				$namaPeriode = '';
				if($periode) {
					$namaPeriode = "periode ";
				}
				switch ($periode) {
					case 'periodeBulanTahun':
						$tahun = $post['tahun'];

						$namaPeriode .= "bulan ". bulanIndonesia($post['bulan']) . " " . $tahun;

						break;
					case 'periodeTanggal':
						$tanggalAkhir = $tanggalAwal = date("d-m-Y");

						if (!empty($post['tanggalAwal'])) {
							$tanggalAwal = $post['tanggalAwal'];
						}

						if (!empty($post['tanggalAkhir'])) {
							$tanggalAkhir = $post['tanggalAkhir'];
						}
						$namaPeriode .= "tanggal " . $tanggalAwal . " - " . $tanggalAkhir;

						break;

					default:
						$namaPeriode .= '';

						break;
				}

				$response['title'] = array("Laporan Lembur Perawat IKBA {$namaPeriode}");
				$response['emptyLine'] = array();
				$response['header'] = array(
					'NO.',
					'Nama Perawat',
					strtoupper(LABEL_NIP),
					'Instalasi',
					'Jml. Pasien',
					'Jml. Jam Lembur',
					'Durasi Operasi',
				);

				array_unshift($response['data'], $response['title'], $response['emptyLine'], $response['header']);

				$fileName = "laporan_lembur_perawat_ikba_{$namaPeriode}_" . rand();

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
			echo 'Periode waktu harus dipilih.';
		}
	}

	public function loadDataRr() {
		$post = $this->input->post();

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if (!empty($post)) {
			$response = $this->laporan_lembur_perawat_ikba_model->dbGetDataLaporanRr($post);
		}

		echo json_encode($response);
	}

	public function loadDetailLemburRr() {
		$post = $this->input->post();

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if (!empty($post)) {
			$response = $this->laporan_lembur_perawat_ikba_model->dbGetDetailLemburRr($post);
		}

		echo json_encode($response);
	}

	function exportExcelRr() {
		$post = $this->input->post();
		if (!empty($post['periode'])) {

			// get data
			$data = $this->laporan_lembur_perawat_ikba_model->dbGetDataLaporanRr($post);

			$response['header'] = array();
			$response['data'] = array();

			if (!empty($data['data'])) {
				foreach ($data['data'] as $key => $row) {
					$response['data'][] = array(
						($key+1),
						$row['NAMA_PERAWAT'],
						"'".$row['NIP'],
						$row['NAMA_SATKER'],
						$row['JML_PASIEN_LEMBUR'],
						$row['JML_JAM_LEMBUR'],
					);
				}

				$periode = $post['periode'];
				$namaPeriode = '';
				if($periode) {
					$namaPeriode = "periode ";
				}
				switch ($periode) {
					case 'periodeBulanTahun':
						$tahun = $post['tahun'];

						$namaPeriode .= "bulan ". bulanIndonesia($post['bulan']) . " " . $tahun;

						break;
					case 'periodeTanggal':
						$tanggalAkhir = $tanggalAwal = date("d-m-Y");

						if (!empty($post['tanggalAwal'])) {
							$tanggalAwal = $post['tanggalAwal'];
						}

						if (!empty($post['tanggalAkhir'])) {
							$tanggalAkhir = $post['tanggalAkhir'];
						}
						$namaPeriode .= "tanggal " . $tanggalAwal . " - " . $tanggalAkhir;

						break;

					default:
						$namaPeriode .= '';

						break;
				}

				$response['title'] = array("Laporan Lembur Ruang RR {$namaPeriode}");
				$response['emptyLine'] = array();
				$response['header'] = array(
					'NO.',
					'Nama Perawat',
					strtoupper(LABEL_NIP),
					'Instalasi',
					'Jml. Pasien',
					'Jml. Jam Lembur',
				);

				array_unshift($response['data'], $response['title'], $response['emptyLine'], $response['header']);

				$fileName = "laporan_lembur_ruang_rr_{$namaPeriode}_" . rand();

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
			echo 'Periode waktu harus dipilih.';
		}
	}

}

/*
 * End of file laporan_lembur_perawat_ikba.php
 * Location: /application/modules/sdm/controllers
 */