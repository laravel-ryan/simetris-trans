<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_kirim_berkas_cuti extends MY_Controller {
	private $userSupervisorCuti;

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$model = array('sdm/trans_kirim_berkas_cuti_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;

		$this->userSupervisorCuti = explode("|", USER_SUPERVISOR_CUTI);
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? TRUE : FALSE;
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? TRUE : FALSE;
		// $data['isGroupSupervisorCuti'] = $this->session->userdata('isadmin') ? TRUE : FALSE;
		// $data['isGroupSupervisorCuti'] = in_array($this->session->userdata['userid'], explode("|", USER_SUPERVISOR_CUTI)) ? TRUE : FALSE;
		
		$userGroupId = $this->session->userdata('usergrouplist');
		$isAdmin = $this->session->userdata('isadmin');
		$arrGroup = array(GROUP_PELAKSANA_PRESENSI, GROUP_SUPERVISOR_CUTI);
		$arrIntersect = array_intersect($userGroupId, $arrGroup);

		$isGroupSupervisorCuti = FALSE;
		if (!empty($arrIntersect) || $isAdmin == '1') {
			$isGroupSupervisorCuti = TRUE;
		}        
		$data['isGroupSupervisorCuti'] = $isGroupSupervisorCuti;
		$data['isUserSupervisorCuti'] = in_array($this->session->userdata['userid'], $this->userSupervisorCuti) ? TRUE : FALSE;

		$this->render('sdm/view_trans_kirim_berkas_cuti', $data, $this->menu, FALSE);
	}

	public function loadDataRiwayatKirimBerkas() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'data' => array()
		);
		$post = $this->input->post();

		if(!empty($post['tanggalAwalKirimBerkas']) && !empty($post['tanggalAkhirKirimBerkas'])) {
			$data = $this->trans_kirim_berkas_cuti_model->dbGetDataRiwayatKirimBerkas($post);

			if($data->num_rows() > 0) {
				$response['msg'] = "";
				$response['data'] = $data->result_array();
				$response['status'] = TRUE;
			} else {
				$response['msg'] = "Tidak ada data untuk ditampilkan";
			}
		}

		echo json_encode($response);
	}

	public function loadDetailRiwayatKirimBerkas() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'data' => array()
		);
		$post = $this->input->post();

		if(!empty($post['trIdKirimBerkas'])) {
			$data = $this->trans_kirim_berkas_cuti_model->dbGetDetailRiwayatKirimBerkas($post);

			if($data->num_rows() > 0) {
				$response['msg'] = "";
				$response['data'] = $data->result_array();
				$response['status'] = TRUE;
			} else {
				$response['msg'] = "Tidak ada data untuk ditampilkan";
			}
		}

		echo json_encode($response);
	}

	public function loadDataRiwayatUsulanCuti() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!"
		);
		
		$post = $this->input->post();
		if (!empty($post)) {
			$data = $this->trans_kirim_berkas_cuti_model->dbGetAllDataRiwayatUsulanCuti($post);

			if ($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
				$response['msg'] = "";
				$response['status'] = TRUE;
			} else {
				$response['msg'] = "Tidak ada yang cocok dengan kriteria pencarian.";
			}
		}

		echo json_encode($response);
	}

	public function simpanKirimBerkas() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'dataKirimBerkas' => array(),
			'msg' => 'Parameter yang dikirim tidak valid!',
		);

		$post = $this->input->post();

		if(!empty($post['noSurat']) && !empty($post['tanggalKirim']) && !empty($post['dataCuti'])) {
			$response = $this->trans_kirim_berkas_cuti_model->dbSimpanKirimBerkas($post);

			$response['data'] = array();
			if($response['status']) {

				// data kirim berkas (form)
				$dataKirimBerkas = $this->trans_kirim_berkas_cuti_model->dbGetDataRiwayatKirimBerkas($response);
				if($dataKirimBerkas->num_rows() > 0) {
					$response['dataKirimBerkas'] = $dataKirimBerkas->row_array();
				}

				// detail kirim berkas
				$data = $this->trans_kirim_berkas_cuti_model->dbGetDetailRiwayatKirimBerkas($response);
				if($data->num_rows() > 0) {
					$response['data'] = $data->result_array();
				}
			}
		} else {
			$response['msg'] = "Mohon isikan form dengan lengkap dan pastikan Anda memasukkan data (cuti pegawai) ke dalam Daftar Pengiriman Berkas Cuti Pegawai.";
		}

		echo json_encode($response);
	}

	public function removePegawaiKirimBerkas() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'dataKirimBerkas' => array(),
			'msg' => 'Parameter yang dikirim tidak valid!',
		);
		$post = $this->input->post();
		if(!empty($post['trId'])  && !empty($post['trIdKirimBerkas'])) {

			$response = $this->trans_kirim_berkas_cuti_model->dbRemovePegawaiKirimBerkas($post);

			// data kirim berkas (form)
			$dataKirimBerkas = $this->trans_kirim_berkas_cuti_model->dbGetDataRiwayatKirimBerkas($post);
			if($dataKirimBerkas->num_rows() > 0) {
				$response['dataKirimBerkas'] = $dataKirimBerkas->row_array();
			}
			// detail kirim berkas
			$data = $this->trans_kirim_berkas_cuti_model->dbGetDetailRiwayatKirimBerkas($post);
			if($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
			}

		}

		echo json_encode($response);
	}

	public function printPdf() {
		$response = array();
		$get = $this->input->get();
		
		if (!empty($get['trIdKirimBerkas'])) {

			$listKirimBerkas = $this->trans_kirim_berkas_cuti_model->dbGetDetailRiwayatKirimBerkas($get);
			if($listKirimBerkas->num_rows() > 0) {
				$data = $listKirimBerkas->result();

				// data berkas cuti
				$arrGroupPerJenisCuti = array();
				$tmpJenisCuti = '';

				foreach ($data as $key => $row) {
					if($tmpJenisCuti != $row->KODE_JENIS_CUTI) {
						$tmpJenisCuti = $row->KODE_JENIS_CUTI;

					}

					$arrGroupPerJenisCuti[$tmpJenisCuti][] = $row;
				}

				// data jenis cuti / status absen
				$refStatusAbsen = $this->trans_kirim_berkas_cuti_model->dbGetRefStatusAbsen();
				$arrStatusAbsen = array();

				if($refStatusAbsen->num_rows() > 0) {
					foreach ($refStatusAbsen->result() as $key => $row) {
						$arrStatusAbsen[$row->RSA_KODE] = $row->RSA_NAMA;
					}
				}
				$response['data'] = array_values($arrGroupPerJenisCuti);
				$response['tanggalKirim'] = $listKirimBerkas->row()->TANGGAL_KIRIM;
				$response['bulanTahunKirimTeks'] = $listKirimBerkas->row()->BULAN_TAHUN_KIRIM_TEKS;

				// cetak surat ijin sementara
				$this->load->model('sdm/trans_approval_cuti_model');
				$strDirSdm = $this->trans_approval_cuti_model->dbGetJabatanStrukturalByParams();
				$response['namaDirSdm'] = $strDirSdm['nama'];
				$response['nipDirSdm'] = $strDirSdm['nip'];
				$response['jabatanDirSdm'] = $strDirSdm['jabatan'];
				// end of cetak surat ijin sementara


				$this->load->view('sdm/view_pdf_pengantar_cuti_group', $response);
			}

		}
	}

}

/*
 * End of file trans_kirim_berkas_cuti.php
 * Location: /application/modules/sdm/controllers
 */