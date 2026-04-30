<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Monitoring_cuti extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$model = array('sdm/monitoring_cuti_model', 'sdm/trans_approval_cuti_model', 'sdm/laporan_ringkas_kehadiran_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? TRUE : FALSE;
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? TRUE : FALSE;
		
		$userGroupId = $this->session->userdata('usergrouplist');
		$isAdmin = $this->session->userdata('isadmin');
		$arrGroup = array(GROUP_PELAKSANA_PRESENSI, GROUP_SUPERVISOR_CUTI);
		$arrIntersect = array_intersect($userGroupId, $arrGroup);

		$userIsSupervisorCuti = FALSE;
		if (!empty($arrIntersect) || $isAdmin == '1') {
			$userIsSupervisorCuti = TRUE;
		}        
		$data['loginAsSupervisorCuti'] = $userIsSupervisorCuti;
		$data['userBatalCuti'] = in_array($this->session->userdata['userid'], explode("|", USER_SUPERVISOR_CUTI)) ? TRUE : FALSE;

		$this->render('sdm/view_monitoring_cuti', $data, $this->menu, FALSE);
	}

	public function loadDataRiwayatUsulanCuti() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!"
		);
		
		$post = $this->input->post();
		if (!empty($post)) {

			// add filter params
			$post['kodeStatusPegawai'] = STATUS_PNS;
			$data = $this->trans_approval_cuti_model->dbGetAllDataRiwayatUsulanCuti($post);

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

	public function simpanStatus() {
		
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid!",
			'data' => array()
		);
		$post = $this->input->post();
		$response = $this->monitoring_cuti_model->dbSimpanStatus($post);

		echo json_encode($response);
	}

	public function printPengantarCuti() {
		$get = $this->input->get();

		if(!empty($get['trId'])) {
			$trId = $get['trId'];
			$getData = $qLaporan = $this->trans_approval_cuti_model->dbGetDataPegawaiUsulCutiById($trId);
			
			if ($getData->num_rows()) {
				$fieldData = $getData->row_array();
				if(!in_array($fieldData['KODE_STATUS_PEGAWAI'], array(STATUS_PNS, STATUS_CPNS))) {
					echo "Pegawai selain PNS tidak memerlukan lampiran Surat Pengantar Permohonan Cuti Alasan Penting.";
					return FALSE;
				}

				$kodeUnit = $fieldData['KODE_UNIT'];
				$kodePegawai = $fieldData['KODE_PEGAWAI'];
				$tanggalMulai = $fieldData['TANGGAL_MULAI'];
				$tanggalSelesai = $fieldData['TANGGAL_SELESAI'];
				
				// $namaUnit = $this->laporan_ringkas_kehadiran_model->getUnitTextLv2($kodeUnit);
				// $data['namaUnit'] = $namaUnit;

				$labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $kodeUnit));
				$namaUnit = $labelTtd['NAMA_SATKER'];
				$data['namaUnit'] = $namaUnit;

				$fieldData['JUMLAH_AMBIL_CUTI'] = $this->trans_approval_cuti_model->dbGetJumlahHariPengajuanCuti($kodePegawai, $tanggalMulai, $tanggalSelesai);
				$data['data'] = $fieldData;
				$paramsGetJabatanStruktural = array();
				if(empty($fieldData['NAMA_JABATAN_FUNGSIONAL'])) {
					// cek keberadaan jabatan struktural
					// untuk debugging: bandingkan TABLE: MST_UNIT kolom MSU_KODE dan MST_PEGAWAI_MPG_KODE dengan TABLE: TRANS_JAB_STRUK_PEG kolom MST_PEGAWAI_MPG_KODE dan MST_UNIT_MSU_KODE AND 
					if(!empty($fieldData['NAMA_JABATAN_STRUKTURAL'])) {
						// jika pegawai bersangkutan adalah kepala unit sebuah instalasi, penanda tangan lini atasan langsung adalah DIRUT
						if($this->trans_approval_cuti_model->dbCekIsKepalaUnit(array('kodePegawai' => $kodePegawai, 'tanggal' => $tanggalMulai))) {
							$paramsGetJabatanStruktural = array(
								'kodeJenisJabatan' => REF_JENIS_JAB_STRUKTURAL_DIRUT
							);
						}
					}
				} 
				else {
					// jika pegawai bersangkutan adalah kepala unit yg berada langsung di bawah direktorat utama
					if($this->trans_approval_cuti_model->dbCekIsKepalaUnitNonStrukturalUnderTopParent(array('kodePegawai' => $kodePegawai, 'tanggal' => $tanggalMulai))) {
						$paramsGetJabatanStruktural = array(
							'kodeJenisJabatan' => REF_JENIS_JAB_STRUKTURAL_DIRUT
						);
					}
				}

				$paramsGetJabatanStruktural['tanggal'] = $tanggalMulai;
				$strDir = $this->trans_approval_cuti_model->dbGetJabatanStrukturalByParams($paramsGetJabatanStruktural);
				$data['namaDir'] = $strDir['nama'];
				$data['nipDir'] = $strDir['nip'];
				$data['jabatanDir'] = $strDir['jabatan'];				


				$this->load->view('sdm/view_pdf_pengantar_cuti', $data);
			} else {
				echo "Data kosong...";
			}
		}
	}

	public function printIzinSementara() {
		$get = $this->input->get();

		if(!empty($get['trId'])) {
			$trId = $get['trId'];
			$getData = $qLaporan = $this->trans_approval_cuti_model->dbGetDataPegawaiUsulCutiById($trId);
			
			if ($getData->num_rows()) {
				$fieldData = $getData->row_array();
				if(!in_array($fieldData['KODE_STATUS_PEGAWAI'], array(STATUS_PNS, STATUS_CPNS))) {
					echo "Pegawai selain PNS tidak memerlukan lampiran Surat Pengantar Permohonan Cuti Alasan Penting.";
					return FALSE;
				}

				$kodeUnit = $fieldData['KODE_UNIT'];
				$kodePegawai = $fieldData['KODE_PEGAWAI'];
				$tanggalMulai = $fieldData['TANGGAL_MULAI'];
				$tanggalSelesai = $fieldData['TANGGAL_SELESAI'];
				
				// $namaUnit = $this->laporan_ringkas_kehadiran_model->getUnitTextLv2($kodeUnit);
				// $data['namaUnit'] = $namaUnit;

				$labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $kodeUnit));
				$namaUnit = $labelTtd['NAMA_SATKER'];
				$data['namaUnit'] = $namaUnit;

				$fieldData['JUMLAH_AMBIL_CUTI'] = $this->trans_approval_cuti_model->dbGetJumlahHariPengajuanCuti($kodePegawai, $tanggalMulai, $tanggalSelesai);
				$data['data'] = $fieldData;
				$paramsGetJabatanStruktural = array();
				if(empty($fieldData['NAMA_JABATAN_FUNGSIONAL'])) {
					// cek keberadaan jabatan struktural
					// untuk debugging: bandingkan TABLE: MST_UNIT kolom MSU_KODE dan MST_PEGAWAI_MPG_KODE dengan TABLE: TRANS_JAB_STRUK_PEG kolom MST_PEGAWAI_MPG_KODE dan MST_UNIT_MSU_KODE AND 
					if(!empty($fieldData['NAMA_JABATAN_STRUKTURAL'])) {
						// jika pegawai bersangkutan adalah kepala unit sebuah instalasi, penanda tangan lini atasan langsung adalah DIRUT
						if($this->trans_approval_cuti_model->dbCekIsKepalaUnit(array('kodePegawai' => $kodePegawai, 'tanggal' => $tanggalMulai))) {
							$paramsGetJabatanStruktural = array(
								'kodeJenisJabatan' => REF_JENIS_JAB_STRUKTURAL_DIRUT
							);
						}
					}
				} 
				else {
					// jika pegawai bersangkutan adalah kepala unit yg berada langsung di bawah direktorat utama
					if($this->trans_approval_cuti_model->dbCekIsKepalaUnitNonStrukturalUnderTopParent(array('kodePegawai' => $kodePegawai, 'tanggal' => $tanggalMulai))) {
						$paramsGetJabatanStruktural = array(
							'kodeJenisJabatan' => REF_JENIS_JAB_STRUKTURAL_DIRUT
						);
					}
				}

				$paramsGetJabatanStruktural['tanggal'] = $tanggalMulai;
				$strDir = $this->trans_approval_cuti_model->dbGetJabatanStrukturalByParams($paramsGetJabatanStruktural);
				$data['namaDir'] = $strDir['nama'];
				$data['nipDir'] = $strDir['nip'];
				$data['jabatanDir'] = $strDir['jabatan'];				


				$this->load->view('sdm/view_pdf_izin_sementara_cuti', $data);
			} else {
				echo "Data kosong...";
			}
		}
	}

}

/*
 * End of file monitoring_cuti.php
 * Location: /application/modules/sdm/controllers
 */