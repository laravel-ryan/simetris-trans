<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_approval_cuti extends MY_Controller {
	private $userSupervisorCuti;
	private $isGroupSupervisorCuti;

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$model = array('sdm/trans_approval_cuti_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;

		$this->userSupervisorCuti = explode("|", USER_SUPERVISOR_CUTI);

		// user group
		$userGroupId = $this->session->userdata('usergrouplist');
		$isAdmin = $this->session->userdata('isadmin');
		$arrGroup = array(GROUP_PELAKSANA_PRESENSI, GROUP_SUPERVISOR_CUTI);
		
		$arrIntersect = array();
		if($userGroupId && $arrGroup) {
			$arrIntersect = array_intersect($userGroupId, $arrGroup);
		}

		$isGroupSupervisorCuti = FALSE;
		if (!empty($arrIntersect) || $isAdmin == '1') {
			$isGroupSupervisorCuti = TRUE;
		}        
		$this->isGroupSupervisorCuti = $isGroupSupervisorCuti;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? TRUE : FALSE;
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? TRUE : FALSE;
		// $data['isGroupSupervisorCuti'] = $this->session->userdata('isadmin') ? TRUE : FALSE;
		// $data['isGroupSupervisorCuti'] = in_array($this->session->userdata['userid'], explode("|", USER_SUPERVISOR_CUTI)) ? TRUE : FALSE;
		
		$data['isGroupSupervisorCuti'] = $this->isGroupSupervisorCuti;
		$data['isUserSupervisorCuti'] = in_array($this->session->userdata['userid'], $this->userSupervisorCuti) ? TRUE : FALSE;
		$data['arrCutiTanpaEsign'] = json_encode($this->trans_approval_cuti_model->arrCutiTanpaEsign);

		$this->render('sdm/view_trans_approval_cuti', $data, $this->menu, FALSE);
	}

	public function listPegawaiAktif() {
		$response = array(
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid!'
		);

		if (!empty($_POST['radCariDataPegawai'])) {
			$data = $this->trans_approval_cuti_model->getDataPegawaiAktifByParams($_POST);

			if ($data->num_rows() > 0) {
				$response['msg'] = '';
				$response['data'] = $data->result_array();
			}
		} else {
			$response['msg'] = 'Tidak ada data ditemukan. Silakan coba dengan kriteria pencarian yang lain.';
		}

		echo json_encode($response);
	}

	public function simpanCutiBatch() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Tidak ada data untuk disimpan!'
		);
		
		$post = $this->input->post();
		if (!empty($post['dataCuti']) && !empty($post['dataApproval'])) {

			if(in_array($this->session->userdata['userid'], $this->userSupervisorCuti)) {
				$response = $this->trans_approval_cuti_model->dbSimpanCutiBatch($post);
			} else {
				$response['msg'] = "User tidak memiliki hak akses untuk menyimpan persetujuan cuti.";
			}
		}

		echo json_encode($response);
	}
	
	public function simpanCutiRow() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Tidak ada data untuk disimpan!'
		);
		
		$post = $this->input->post();
		
		if (!empty($post)) {
			$approveCutiBersama = FALSE;
			if($post['dataCuti']['KODE_JENIS_CUTI'] == RSA_CUTI_BERSAMA) {
				if ($this->isGroupSupervisorCuti) {
					$approveCutiBersama = TRUE;
				}

			}

			if(in_array($this->session->userdata['userid'], $this->userSupervisorCuti) || $approveCutiBersama) {
				$response = $this->trans_approval_cuti_model->dbSimpanCutiRow($post);
			} else {
				$response['msg'] = "User tidak memiliki hak akses untuk menyimpan persetujuan cuti.";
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

	public function loadDataPegawaiUsulCutiById() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'ext' => array(
				'jumlahAmbilCuti' => ''
			),
			'msg' => "Parameter yang dikirim tidak valid!"
		);
		$post = $this->input->post();

		if (!empty($post['kodeTrans'])) {
			$kodeTrans = $post['kodeTrans'];
			$data = $this->trans_approval_cuti_model->dbGetDataPegawaiUsulCutiById($kodeTrans);

			if ($data->num_rows() > 0) {
				$row = $data->row_array();
				$response['data'] = $row;
				$response['dataLampiran'] = $data->result_array();
				$jumlahAmbilCuti = $this->trans_approval_cuti_model->dbGetJumlahHariPengajuanCuti($row['KODE_PEGAWAI'], $row['TANGGAL_MULAI'], $row['TANGGAL_SELESAI']);		
				$response['ext']['jumlahAmbilCuti'] = $jumlahAmbilCuti;
				$response['msg'] = "";
				$response['status'] = TRUE;
			} else {
				$response['msg'] = "Tidak ada yang cocok.";
			}
		}

		echo json_encode($response);
	}

	public function batalUsulanCuti() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!'
		);
		$post = $this->input->post();
		
		if (!empty($post['hiddenKodeTransBatal'])) {

			$response = $this->trans_approval_cuti_model->dbBatalUsulanCuti($post);

		}

		echo json_encode($response);
	}
	
	public function batalApprovalCuti() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!'
		);
		$post = $this->input->post();

		if (!empty($post['hiddenKodeTransBatal'])) {
			$transIdUsulanCuti = $post['hiddenKodeTransBatal'];
			$getDataCuti = $this->trans_approval_cuti_model->dbGetDataPegawaiUsulCutiById($transIdUsulanCuti);
			$rowDataCuti = $getDataCuti->row();

			if($rowDataCuti->STATUS_VERIF == '1') {
				if(!in_array($this->session->userdata['userid'], $this->userSupervisorCuti)) {
					$response['msg'] = "Cuti tidak dapat dibatalkan karena sudah disetujui oleh direksi.<br>Silakan konsultasi ke SDM untuk bantuan lebih lanjut.";

					return $response;
				}

			}

			// $batalCutiBersama = FALSE;
			// if($rowDataCuti->KODE_STATUS_ABSEN == RSA_CUTI_BERSAMA) {
			// 	if ($this->isGroupSupervisorCuti) {
			// 		$batalCutiBersama = TRUE;
			// 	}

			// }

			// if(in_array($this->session->userdata['userid'], $this->userSupervisorCuti) || $batalCutiBersama) {
				$response = $this->trans_approval_cuti_model->dbBatalApprovalCuti($post);
			// } else {
			// 	$response['msg'] = "User tidak memiliki hak akses untuk menghapus persetujuan cuti";
			// }

		}

		echo json_encode($response);
	}

	function printPdf() {
		$response = array();
		if($this->input->post('requestFromSimetrisNet')){
			$get = $this->input->post();
		} else {
			$get = $this->input->get();
		}

		if($this->trans_approval_cuti_model->useDigisign($get)) {
			$this->load->library('Digisign');
			$configSign = array('app_code'=> '1');
			$sign = new Digisign($configSign);

			$_GET['kode_kategori_dokumen'] = RKDD_KODE_CUTI;
			$_GET['id_data'] = $get['trId'];
			
			$sign->load_dokumen();
		} else {
			$this->trans_approval_cuti_model->generateFormCutiPdf($get);
		}

	}
	
	public function  verifPj() {
		$post = $this->input->post();
		
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid!"
		);
		
		if(!empty($post['dataVerif']) && !empty($post['dataCuti'])) {
			$response = $this->trans_approval_cuti_model->dbVerifPj($post);
			
		}
		
		echo json_encode($response);
	}
	
	public function  batalVerifPj() {
		$post = $this->input->post();
		
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid!"
		);
		
		if(!empty($post['trIdUsulanCuti'])) {
			$post['statusVerifPj'] = '0';
			$response = $this->trans_approval_cuti_model->dbVerifPj($post);
			
		}
		
		echo json_encode($response);
	}
	
	public function loadDataPersentaseCuti() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!',
			'data' => array()
		);
		
		$post = $this->input->post();
		if (!empty($post['satkerPersentaseCuti'])) {
			$data = $this->trans_approval_cuti_model->dbGetPersentaseCutiSatker($post);

			if ($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
				$response['msg'] = "";
				$response['status'] = TRUE;
			} else {
				$response['msg'] = "Tidak ada yang cocok dengan kriteria pencarian.";
			}
		} else {
			$response['msg'] = "Silakan pilih satker dahulu.";
		}

		echo json_encode($response);
	}
	
	public function getLampiranCuti($params = array()) {
		// Content-Type: image/jpeg
		if(empty($params)) {
			$params = $this->input->get();
		}

		if($params['namaFile']) {
			$namaFile = $params['namaFile'];
			$mediaType = $this->getMediaType($namaFile);
			@getContentFileServer(FILE_SHARING_SERVER_LAMPIRAN_CUTI, $namaFile, 'Content-Type: '. $mediaType);
		}
	}
		
	public function getFileType($namaFile) {
		$fileType = strtolower(substr(strrchr($namaFile, "."), 1));

		return $fileType;
	}

	public function getMediaType($namaFile) {
		$fileType = $this->getFileType($namaFile);
		if ($fileType == 'gif' || $fileType == 'png' || $fileType == 'jpg' || $fileType == 'jpeg') {
			$mediaType = "image/$fileType";
		} else {
			$mediaType = "application/$fileType";
		}

		return $mediaType;
	}

	public function viewLampiranCuti() {
		$get = $this->input->get();
		if(!empty($get['trId'])) {
			$kodeTrans = $get['trId'];
			$data = $this->trans_approval_cuti_model->dbGetDataPegawaiUsulCutiById($kodeTrans);

			if($data->num_rows() > 0) {
				$row = $data->row();

				$namaFile = $row->NAMA_FILE;
				if($namaFile) {
					$params = array(
						'namaFile' => $namaFile
					);
					// output file get content
					$this->getLampiranCuti($params);
				} else {
				echo 'Tidak ada file lampiran';
			}

			} 
		}
	}

	public function loadTanggalCutiById() {
		$params = $this->input->post();
		$response = array(
			'status' => FALSE,
			'data' => array()
		);

		if(!empty($params['hiddenKodeTransBatal'])) {
			$response = $this->trans_approval_cuti_model->dbGetTanggalCutiById($params);
		}

		echo json_encode($response);
	}

	
	// THE HELPERS -- PLEASE UNCOMMENT FUNCTION FOR TEMPORARY USE ONLY
	// public function batchDetailTUC() {
	// 	$response = $this->trans_approval_cuti_model->dbBatchDetailTUC();
	// 	pr($response, false);
	// 	echo json_encode($response);
	// }
	
	
	// THE HELPERS -- PLEASE UNCOMMENT FUNCTION FOR TEMPORARY USE ONLY
	// public function batchBatalApprovalCuti() {
	// 	$response = array();
	// 	$arrParams = array();
	// 	$arrKodeTransBatal = array(
	// 		//31829,
	// 		//32031, 
	// 	);
		
	// 	if(!empty($arrKodeTransBatal)) {
	// 		foreach ($arrKodeTransBatal as $row) {
	// 			$arrParams['refAlasan'] = '99'; // alasan lain
	// 			$arrParams['keteranganBatalUsulanCuti'] = 'nota dinas dari SDM';
	// 			$arrParams['hiddenKodeTransBatal'] = $row;

	// 			$response[] = $this->trans_approval_cuti_model->dbBatalApprovalCuti($arrParams);
	// 		}
	// 	}
		
	// 	pr($response, false);
	// 	echo json_encode($response);
	// }
	

	// THE HELPERS -- PLEASE UNCOMMENT FUNCTION FOR TEMPORARY USE ONLY
	// public function batchUpdateHakCutiTahunan() {
	// 	$response = array();
	// 	$arrParams = array(
	// 		'kodeStatusAbsen' => RSA_CUTI_TAHUNAN,
	// 		'tahunCuti' => '2023',
	// 		'saldoLama' => 4,
	// 		'saldoBaru' => 12,
	// 		'debugMode' => TRUE,
	// 	);
	// 	$response = $this->trans_approval_cuti_model->dbBatchUpdateHakCutiByParams($arrParams);
		
	// 	pr($response, false);
	// 	//echo json_encode($response);
	// }
	

	// THE HELPERS -- PLEASE UNCOMMENT FUNCTION FOR TEMPORARY USE ONLY	
	// public function batchUpdateHakCutiBersama() {
	// 	$response = array();
	// 	$arrParams = array(
	// 		'kodeStatusAbsen' => RSA_CUTI_BERSAMA,
	// 		'tahunCuti' => '2021',
	// 		'saldoBaru' => 2,
	// 		'debugMode' => TRUE,
	// 	);
	// 	$response = $this->trans_approval_cuti_model->dbBatchUpdateHakCutiByParams($arrParams);
		
	// 	pr($response, false);
	// 	//echo json_encode($response);
	// }

	function regeneratePdfCuti() {
		session_write_close();

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		$params = $this->input->post();
		if(empty($params['id_data'])) {

			echo json_encode($response);
			return FALSE;
		}

		$dataTDD = $this->trans_approval_cuti_model->dbGetDataTddByParams($params);
		// pr($dataTDD);
		if(empty($dataTDD)) {
			$response = array(
				'status' => FALSE,
				'msg' => "Data tidak ditemukan."
			);

			echo json_encode($response);
			return FALSE;
		}

		$setting = getSettingFileSharingServer('digital_sign_rss');
		// pr($setting);
		if (!empty($setting)) {
			$ftpKode = $setting['SFSSERV_KODE'];
			$ftpIp = $setting['SFSSERV_LOKASI_SERVER'];
			$ftpUser = $setting['SFSSERV_USERNAME'];
			$ftpPass = $setting['SFSSERV_PASSWORD'];
			$ftpPort = $setting['SFSSERV_PORT'];

		} else {
			$response = array(
				'status' => FALSE,
				'msg' => "Setting FTP Data dokumen digital tidak ditemukan."
			);

			echo json_encode($response);
			return FALSE;
		}

		foreach ($dataTDD as $key => $value) {
			$namaFile = $value['TDD_NAMA_DOKUMEN'];
			$ftpDir = $setting['SFSSERV_FOLDER'];
			if(!empty($value['TDD_LOKASI_DOKUMEN'])) {
				$ftpDir .= '/' . $value['TDD_LOKASI_DOKUMEN'];
			}

			$localFilePath = FCPATH . '/uploads';
			$paramsGeneratePdf = array(
				'trId' => $value['TDD_ID_DATA'],
				'tddId' => $value['TDD_ID'],
				'generateQrCode' => TRUE,
				'namaFile' => $namaFile,
				'localFilePath' => $localFilePath,
			);

			// sudah ditandatangani oleh ka satker
			if(!empty($value['TDD_PARENT_ID']) && $value['TDD_IS_TANDA_TANGAN'] == '1') {
				$paramsGeneratePdf['tokenQrcodeAtasanLangsung'] = $value['TDD_ID_DOKUMEN_LOKAL'];
			}

			$paramsGeneratePdf['pdfDest'] = 'F';
			$pdf = $this->trans_approval_cuti_model->generateFormCutiPdf($paramsGeneratePdf, TRUE);

			$paramsUpdateTdd = array_merge($pdf, $value);
			$this->trans_approval_cuti_model->updateTddFormCuti($paramsUpdateTdd);

			$sourceFile = $pdf['fullPathNamaFile'];
			$sendFTP = sendToFTP($ftpIp, $ftpUser, $ftpPass, $ftpPort, $ftpDir, $namaFile, $sourceFile, TRUE, TRUE, FALSE);
			$response[$key]['status'] = $sendFTP['status'];
			$response[$key]['msg'] = $sendFTP['message'];

			$response[$key]['data'] = $value;

			if(!$sendFTP['status']) {

				$response['msg'] = $sendFTP['message'];
				return FALSE;
			} else {
				$response['status'] = TRUE;
				$response['msg'] = "Generate ulang pdf cuti <b>" . $value['MPG_NAMA'] . "</b> berhasil dilakukan";
			}
		}

		echo json_encode($response);
	}

	function batchRegenerateFormCuti() {
		session_write_close();

		$get = !empty($this->input->get())? $this->input->get(): array();

		// pr($get);
		if(!empty($get['id_data'])) {
			$params = $get;
		} else {

			$params = array(
				'id_data' => array(
				),
				// 'kodeStatusAbsen' => RSA_CUTI_ALASAN_PENTING
			);
		}

		if(empty($params['id_data'])) {
			$response[] = array(
				'status' => FALSE,
				'msg' => "parameter id_data harus diisi"
			);

			pr($response);
			return FALSE;
		}

		$dataTDD = $this->trans_approval_cuti_model->dbGetDataTddByParams($params);
		// pr($dataTDD);
		if(empty($dataTDD)) {
			$response[] = array(
				'status' => FALSE,
				'msg' => "Data tidak ditemukan."
			);

			pr($response);
			return FALSE;
		}

		$response[] = array(
			'status' => FALSE,
			'msg' => 'init msg',
			'data' => array()
		);
		$setting = getSettingFileSharingServer('digital_sign_rss');
		// pr($setting);
		if (!empty($setting)) {
			$ftpKode = $setting['SFSSERV_KODE'];
			$ftpIp = $setting['SFSSERV_LOKASI_SERVER'];
			$ftpUser = $setting['SFSSERV_USERNAME'];
			$ftpPass = $setting['SFSSERV_PASSWORD'];
			$ftpPort = $setting['SFSSERV_PORT'];

		} else {
			$response[] = array(
				'status' => FALSE,
				'msg' => "Setting FTP Data dokumen digital tidak ditemukan."
			);

			pr($response);
			return FALSE;
		}

		foreach ($dataTDD as $key => $value) {
			$namaFile = $value['TDD_NAMA_DOKUMEN'];
			$ftpDir = $setting['SFSSERV_FOLDER'];
			if(!empty($value['TDD_LOKASI_DOKUMEN'])) {
				$ftpDir .= '/' . $value['TDD_LOKASI_DOKUMEN'];
			}

			$localFilePath = FCPATH . '/uploads';
			$paramsGeneratePdf = array(
				'trId' => $value['TDD_ID_DATA'],
				'tddId' => $value['TDD_ID'],
				'generateQrCode' => TRUE,
				// 'pdfDest' => 'I',
				// 'pdfDest' => 'F',
				'namaFile' => $namaFile,
				'localFilePath' => $localFilePath,
				// 'tokenQrcodeAtasanLangsung' => ''
			);

			// sudah ditandatangani oleh ka satker
			if(!empty($value['TDD_PARENT_ID']) && $value['TDD_IS_TANDA_TANGAN'] == '1') {
				$paramsGeneratePdf['tokenQrcodeAtasanLangsung'] = $value['TDD_ID_DOKUMEN_LOKAL'];
			}

			// pr($paramsGeneratePdf, false);

			$aksi = FALSE;
			if(isset($_GET['aksi'])) {
				$aksi = ($_GET['aksi'] == '1')? TRUE: FALSE;
				if($aksi) {
					$paramsGeneratePdf['pdfDest'] = 'F';
				} else {
					$paramsGeneratePdf['pdfDest'] = 'I';
				}
			}

			if(!$aksi) {
				$response[$key]['status'] = FALSE;
				$response[$key]['msg'] = 'debug mode is ON: file not uploaded yet.';

				$pdf = $this->trans_approval_cuti_model->generateFormCutiPdf($paramsGeneratePdf, TRUE);
				// pr($pdf);
				return FALSE;
			} else {
				// pr($paramsGeneratePdf, false);

				$pdf = $this->trans_approval_cuti_model->generateFormCutiPdf($paramsGeneratePdf, TRUE);

				$paramsUpdateTdd = array_merge($pdf, $value);
				// pr($paramsUpdateTdd, false);
				$this->trans_approval_cuti_model->updateTddFormCuti($paramsUpdateTdd);

				$sourceFile = $pdf['fullPathNamaFile'];
				$sendFTP = sendToFTP($ftpIp, $ftpUser, $ftpPass, $ftpPort, $ftpDir, $namaFile, $sourceFile, TRUE, TRUE, FALSE);
				$response[$key]['status'] = $sendFTP['status'];
				$response[$key]['msg'] = $sendFTP['message'];
			}

			$response[$key]['data'] = $value;
		}

		if(isset($_GET['stempel_batal']) && $_GET['stempel_batal'] = '1') {
			$params['hiddenKodeTransBatal'] = $params['id_data'];
			$this->trans_approval_cuti_model->signRssBatalCuti($params);
		}

		pr($response);
	}

	public function batchVerifCutiAfterSign() {
		$this->load->model('sign/sign_callback_model');

		$data = $this->trans_approval_cuti_model->dbGetDataSignedBsreNotVerifYet();
		$afterSign = array();
		pr($data);
		foreach($data as $row) {
			$params = array(
				'kode_kategori_dokumen' => RKDD_KODE_CUTI,
				'id_data' => $row['TUC_ID'],
				'id_trans' => $row['TDD_ID']

			);

			// $isTtdTerakhirFormCuti = $this->sign_callback_model->isTtdTerakhirFormCuti($params);
			// pr($isTtdTerakhirFormCuti);
			$afterSign[] = $this->sign_callback_model->afterSign($params);

		}

		pr($afterSign);

	}

}

/*
 * End of file trans_approval_cuti.php
 * Location: /application/modules/sdm/controllers
 */