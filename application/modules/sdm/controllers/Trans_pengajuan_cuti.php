<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_pengajuan_cuti extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$model = array('sdm/trans_pengajuan_cuti_model', 'sdm/trans_approval_cuti_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;

		$this->userSupervisorCuti = explode("|", USER_SUPERVISOR_CUTI);
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? '1' : '0';
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
		$data['userdata'] = $this->trans_pengajuan_cuti_model->dbGetUserDataById();
		$isLoginSekdir = $data['userdata']['IS_SEKDIR'];
		$data['isUserSupervisorCuti'] = in_array($this->session->userdata['userid'], $this->userSupervisorCuti) || ($isLoginSekdir == '1') ? TRUE : FALSE;
		$data['arrCutiTanpaEsign'] = json_encode($this->trans_pengajuan_cuti_model->arrCutiTanpaEsign);
		$data['arrStatusPegTanpaEsign'] = json_encode(array(STATUS_PNS, STATUS_CPNS,STATUS_P3K));

		$this->render('sdm/view_trans_pengajuan_cuti', $data, $this->menu, FALSE);
	}

	public function simpanCuti() {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid!"
		);
		
		$arrParam = $this->input->post();
		if (!empty($arrParam['hiddenKodePegawai'])) {
			$arrParam['statusVerifikasi'] = '0'; // set status pengajuan cuti: belum diverifikasi (0)

			$response = $this->trans_pengajuan_cuti_model->dbSimpanCuti($arrParam);
		}

		echo json_encode($response);
	}

	public function loadSisaHakCutiById() {
		$response = array(
			'status' => FALSE,
			'hakCutiTahunan' => '',
			'ambilCutiTahunan' => '',
			'sisaCutiTahunan' => '',
			'hakCutiBersama' => '',
			'ambilCutiBersama' => '',
			'sisaCutiBersama' => '',
			'msg' => "Parameter yang dikirim tidak valid!"
		);

		$post = $this->input->post();
		if (!empty($post['kodePegawai'])) {
			$kodePegawai = $post['kodePegawai'];

			/*
			 * CUTI TAHUNAN
			 */
			$jumlahHakCuti = 0; // hak cuti
			$jumlahSisaCuti = array(); // sisa cuti
			// get data cuti tahunan pegawai (TRANS_HAK_CUTI_PEG)
			$paramsDbGetTransHakCuti = array(
				'kodePegawai' => $kodePegawai
			);
			$dataCutiPegawai = $this->trans_approval_cuti_model->dbGetTransHakCuti($paramsDbGetTransHakCuti);
			if ($dataCutiPegawai->num_rows() > 0) {
				$arrDataCutiPegawai = $dataCutiPegawai->result_array();
				$jumlahSisaCuti = $this->trans_approval_cuti_model->dbHitungSisaCutiByParams($arrDataCutiPegawai);

				$getLastDataCutiPegawai = end($arrDataCutiPegawai);
				if($getLastDataCutiPegawai['tahunCuti'] == date("Y")) {
					$jumlahHakCuti = $getLastDataCutiPegawai['jumlahHakCuti'];
				}
			}

			$dataAmbilCutiTahunan = $this->trans_approval_cuti_model->dbGetTotalCutiDiambilByPeriode($kodePegawai, array('tglAwal' => date("01-01-Y"), 'tglAkhir' => date('31-12-Y')));
			$ambilCutiTahunan = $dataAmbilCutiTahunan['JUMLAH_CUTI'];

			$response['hakCutiTahunan'] = $jumlahHakCuti;
			$response['ambilCutiTahunan'] = $ambilCutiTahunan;
			$response['sisaCutiTahunan'] = $jumlahSisaCuti;
			
			/*
			 * CUTI BERSAMA
			 */
			$jumlahHakCutiBersama = 0; // hak cuti
			$jumlahSisaCutiBersama = array(); // sisa cuti
			// get data cuti tahunan pegawai (TRANS_HAK_CUTI_PEG)
			$paramsDbGetTransHakCutiBersama = array(
				'kodePegawai' => $kodePegawai,
				'kodeStatusAbsen' => RSA_CUTI_BERSAMA,
				'rangeTahun' => 0,
			);
			$dataCutiBersama = $this->trans_approval_cuti_model->dbGetTransHakCuti($paramsDbGetTransHakCutiBersama);
			if ($dataCutiBersama->num_rows() > 0) {
				$arrDataCutiBersama = $dataCutiBersama->result_array();
				$jumlahSisaCutiBersama = $this->trans_approval_cuti_model->dbHitungSisaCutiByParams($arrDataCutiBersama);
				$getLastDataCutiBersama = end($arrDataCutiBersama);
				$jumlahHakCutiBersama = $getLastDataCutiBersama['jumlahHakCuti'];
			}

			$dataAmbilCutiBersama = $this->trans_approval_cuti_model->dbGetTotalCutiDiambilByPeriode($kodePegawai, array('kodeStatusAbsen' => RSA_CUTI_BERSAMA,'tglAwal' => date("01-01-Y"), 'tglAkhir' => date('31-12-Y')));
			$ambilCutiBersama = $dataAmbilCutiBersama['JUMLAH_CUTI'];

			$response['hakCutiBersama'] = $jumlahHakCutiBersama;
			$response['ambilCutiBersama'] = $ambilCutiBersama;
			$response['sisaCutiBersama'] = $jumlahSisaCutiBersama;

			$response['msg'] = "";
			$response['status'] = TRUE;
		}

		echo json_encode($response);
	}

	public function loadRiwayatPengajuanCuti() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!"
		);

		$post = $this->input->post();
		$dataRiwayatCuti = $this->trans_pengajuan_cuti_model->dbGetAllDataRiwayatPengajuanCutiPerPegawai($post);

		if ($dataRiwayatCuti->num_rows() > 0) {
			$response['data'] = $dataRiwayatCuti->result_array();
			$response['msg'] = "";
			$response['status'] = TRUE;
		} else {
			$response['msg'] = "Tidak ada riwayat cuti untuk ditampilkan.";
		}

		echo json_encode($response);
	}

	public function loadCutiDiambilByParams() {
		$postData = $this->input->post();
		$response = array(
			'status' => FALSE,
			'jumlahAmbilCuti' => 0,
			'msg' => ''
		);

		if (!empty($postData['kodePegawai']) && !empty($postData['tanggalAwal']) && !empty($postData['tanggalAkhir'])) {

			$kodePegawai = $postData['kodePegawai'];
			$tanggalAwal = $postData['tanggalAwal'];
			$tanggalAkhir = $postData['tanggalAkhir'];

			$shiftKosong = $this->trans_pengajuan_cuti_model->dbGetShiftKosong($postData);
			if (!$shiftKosong) {
				$jmlCuti = $this->trans_approval_cuti_model->dbGetJumlahHariPengajuanCuti($kodePegawai, $tanggalAwal, $tanggalAkhir);
				$response['jumlahAmbilCuti'] = $jmlCuti;
				$response['status'] = TRUE;
			} else {
				$response['msg'] = "Terdapat shift yang kosong pada tanggal $shiftKosong. <br>Harap hubungi PJ SDM agar mengisikan shift dahulu untuk keperluan perhitungan jumlah ambil cuti.";
			}
		} else {
			$response['msg'] = "Range tanggal tidak valid";
		}

		echo json_encode($response);
	}

	public function listPegawaiAktif() {
		$response = array(
			'data' => array(),
			'msg' => 'Kriteria pencarian harap diisi.'
		);

	$post = $this->input->post();
		if (!empty($post['radCariDataPegawai'])) {
			$doSearch = FALSE;
			if (!empty($post['namaCariDataPegawai']) || !empty($post['nipCariDataPegawai'])) {
				$doSearch = TRUE;
			}

			if ($doSearch) {
				$post = array_merge($post, array('excludePegawaiOS' => TRUE));
				$data = $this->trans_pengajuan_cuti_model->getDataPegawaiAktifByParams($post);
				if ($data->num_rows() > 0) {
					$response['msg'] = '';
					$response['data'] = $data->result_array();
				}
			}
		} else {
			$response['msg'] = 'Tidak ada data ditemukan. Silakan coba dengan kriteria pencarian yang lain.';
		}

		echo json_encode($response);
	}

	public function loadAlasanJenisDokumenByJenisCuti() {
		$params = $this->input->post();
		$data['alasan'] = $this->trans_pengajuan_cuti_model->dbGetAlasanByJenisCuti($params);
		$data['jenisDokumen'] = $this->trans_pengajuan_cuti_model->dbGetJenisDokumenByJenisCuti($params);

		echo json_encode($data);
	}

	public function ttdUlang() {
		$params = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);

		if(!empty($params['trId'])) {

			if(empty($params['passphrase'])) {
				$response['msg'] = "Passphare tidak boleh kosong.";
				echo json_encode($response);

				return FALSE;
			}

			$simpanFile = $this->trans_approval_cuti_model->simpanPdfFormCuti($params);
			$msg = "";
			if(!$simpanFile['status']) {
				$msg .= 'Proses penandatanganan digital belum berhasil dilakukan: <br><br>' . $simpanFile['msg'];

			} else {
				$msg = "Proses penandatanganan digital lembar pengajuan cuti berhasil dilakukan.<br><br>" . $simpanFile['msg'];
			}
			$response['msg'] = $msg;
			$response['status'] = $simpanFile['status'];
		}

		echo json_encode($response);
	}

}

/*
 * End of file trans_pengajuan_cuti.php
 * Location: /application/modules/sdm/controllers
 */