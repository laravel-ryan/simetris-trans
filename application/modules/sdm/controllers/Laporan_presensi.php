<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_presensi extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$model = array('sdm/laporan_presensi_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? '1' : '0';
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';

		$this->render('sdm/view_laporan_presensi', $data, $this->menu, FALSE);
	}

    public function loadData() {
		$post = $this->input->post();

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if (!empty($post)) {
			$data = $this->laporan_presensi_model->dbGetDataLaporan($post);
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

    function exportExcel() {
		$params = $this->input->post();
		
		if (!empty($params['tanggalAwal']) && !empty($params['tanggalAkhir'])) {
			$tanggalAwal = $params['tanggalAwal'];
			$tanggalAkhir = $params['tanggalAkhir'];

			// get data
			$laporan = $this->laporan_presensi_model->dbGetDataLaporan($params);

			$response['header'] = array();
			$response['data'] = array();

			if ($laporan->num_rows()) {
				foreach ($laporan->result() as $key => $row) {
					$response['data'][] = array(
						($key+1),
						$row->NAMA_SATKER,
						$row->TANGGAL,
						$row->NAMA_STATUS_PRESENSI,
						$row->HANDKEY,
						$row->NAMA_PEGAWAI,
						$row->NAMA_JENIS_TENAGA,
						$row->NAMA_MESIN,
						$row->NAMA_LOKASI,
					);
				}

				$response['header'] = array(
					'NO.',
					'SATUAN KERJA',
					'TANGGAL',
					'STATUS PRESENSI',
					'HANDKEY',
					'NAMA PEGAWAI',
					'JENIS TENAGA',
					'NAMA MESIN',
					'LOKASI',
				);
				array_unshift($response['data'], $response['header']);

				$fileName = "laporan_presensi " . $tanggalAwal . " - " . $tanggalAkhir . "_" . rand();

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

	function loadMesinPresensi() {
		$params = $this->input->get();
		$response = $this->laporan_presensi_model->dbGetRefMesinPresensi($params);

		echo json_encode($response);
	}

}

/*
 * End of file laporan_presensi.php
 * Location: /application/modules/sdm/controllers
 */