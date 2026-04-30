<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_pengajuan_pensiun extends MY_Controller{
	public function __construct() {
		parent::__construct();
		$models = array('sdm/trans_pengajuan_pensiun_model');
		$this->load->model($models);
		$this->menu['top_menu'] = TRUE;
		$this->menu['title'] = 'Trans Pengajuan Pensiun';
		$this->menu['bootstrap3'] = TRUE;
		$this->menu['bootstrap3_simplex'] = TRUE;
	}

	public function index() {
		$data['menu'] = $this->menu;
		$data['detailUser'] = $this->loadUser();
		$data['kategoriPensiun'] = $this->loadKategoriPensiun();
		$this->render('sdm/view_trans_pengajuan_pensiun', $data, $this->menu, FALSE);
	}

	// tab Pencarian
	function loadUser() {
		$data = $this->trans_pengajuan_pensiun_model->loadUser()->row_array();
		return $data;
	}

	function loadKategoriPensiun() {
		$data = $this->trans_pengajuan_pensiun_model->loadKategoriPensiunAll()->result_array();
		$html = '<option value="">- pilih kategori pensiun -</option>';
		foreach($data as $row) {
			$html .= '<option value="' . $row['kodePensiun'] . '">' . $row['kategoriPensiun'] . '</option>';
		}
		return $html;
	}

	public function loadSatuanKerja() {
		$response = array(
			'status' => FALSE,
			'results' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		$key = $this->input->post('key');
		if (!empty($key)) {
			$data = $this->trans_pengajuan_pensiun_model->loadSatuanKerja($key);
			if ($data->num_rows() > 0) {
				$response['status'] = TRUE;
				$response['results'] = $data->result_array();
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Satuan kerja tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}


	// tab Pengajuan
	public function cariPengajuanPensiun() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if (!empty($post['selectCariSatuanKerja']) OR !empty($post['inputCariNamaPegawai']) OR !empty($post['selectCariKategoriPensiun']) OR (!empty($post['inputCariTanggalPengajuanAwal']) AND !empty($post['inputCariTanggalPengajuanAkhir'])) OR !empty($post['inputCariBulanPensiun']) OR !empty($post['selectCariStatusPengajuan']) OR !empty($post['tppenId'])) {
			if (!empty($post['tppenId'])) {
				$data = $this->trans_pengajuan_pensiun_model->cariPegajuanPensiun($post);
				if ($data->num_rows() > 0) {
					$response['status'] = TRUE;
					$response['data'] = $data->row_array();
					$response['msg'] = '';
				} else {
					$response['msg'] = 'Data tidak ditemukan.';				
				}
			} else {
				$data = $this->trans_pengajuan_pensiun_model->cariPegajuanPensiun($post);
				if ($data->num_rows() > 0) {
					$response['status'] = TRUE;
					$response['data'] = $data->result_array();
					$response['msg'] = '';
				} else {
					$response['msg'] = 'Data tidak ditemukan.';				
				}
			}
		}
		echo json_encode($response);
	}

	public function simpanPengajuan() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if (!empty($post['inputTambahKodePegawai']) AND !empty($post['selectTambahKategoriPensiun']) AND !empty($post['inputTambahTanggalPengajuan']) AND !empty($post['hiddenKodePengaju'])) {
			$cekPengajuan = $this->trans_pengajuan_pensiun_model->cekPengajuanPegawai($post['inputTambahKodePegawai']);
			if ($cekPengajuan OR !empty($post['hiddenTambahIdPengajuan'])) {
				if (!empty($post['hiddenTambahIdPengajuan'])) {
					$update = $this->trans_pengajuan_pensiun_model->updatePengajuanPensiun($post);
					if ($update) {
						$response['status'] = TRUE;
						$response['msg'] = 'Proses simpan berhasil.';
					} else {
						$response['msg'] = 'Terjadi kesalahan pada database saat simpan.';
					}
				} else {
					$simpan = $this->trans_pengajuan_pensiun_model->insertPengajuanPensiun($post);
					if ($simpan['status']) {
						$response['status'] = TRUE;
						$response['msg'] = 'Proses simpan berhasil.';
						if ($post['selectTambahKategoriPensiun'] == '3') {
							$insertDokumen108 = $this->trans_pengajuan_pensiun_model->insertDokumen($simpan['tppenId'], '108', 'form_default_108.docx', '1');
							$insertDokumen111 = $this->trans_pengajuan_pensiun_model->insertDokumen($simpan['tppenId'], '111', 'form_default_111.docx', '1');
						} else if ($post['selectTambahKategoriPensiun'] == '4') {
							$insertDokumen109 = $this->trans_pengajuan_pensiun_model->insertDokumen($simpan['tppenId'], '109', 'form_default_109.docx', '1');
							$insertDokumen112 = $this->trans_pengajuan_pensiun_model->insertDokumen($simpan['tppenId'], '112', 'form_default_112.docx', '1');
						} else if ($post['selectTambahKategoriPensiun'] == '5') {
							$insertDokumen110 = $this->trans_pengajuan_pensiun_model->insertDokumen($simpan['tppenId'], '110', 'form_default_110.docx', '1');
							$insertDokumen113 = $this->trans_pengajuan_pensiun_model->insertDokumen($simpan['tppenId'], '113', 'form_default_113.docx', '1');
						}
					} else {
						$response['msg'] = 'Terjadi kesalahan database pada saat simpan.';
					}
				}
			} else {
				$response['msg'] = 'Terdapat pengajuan pensiun atas nama pegawai tersebut.';
			}
		}
		echo json_encode($response);
	}

	public function verifPengajuanPensiun() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if (!empty($post['tppenId'])) {
			$updateVerif = $this->trans_pengajuan_pensiun_model->verifPengajuanPensiun($post['tppenId']);
			if ($updateVerif) {
				$response['status'] = TRUE;
				$response['msg'] = 'Proses simpan berhasil.';
			} else {
				$response['msg'] = 'Terjadi kesalahan database pada saat verifikasi.';
			}
		}
		echo json_encode($response);
	}

	public function batalPengajuanPensiun() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if (!empty($post['tppenId'])) {
			$updateBatal = $this->trans_pengajuan_pensiun_model->batalPengajuanPensiun($post);
			if ($updateBatal) {
				$response['status'] = TRUE;
				$response['msg'] = 'Proses pembatalan berhasil.';
			} else {
				$response['msg'] = 'Terjadi kesalahan database pada saat pembatalan.';
			}
		}
		echo json_encode($response);
	}

	public function loadNamaPegawai() {
		$response = array(
			'status' => FALSE,
			'results' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		$post = $this->input->post();
		if (!empty($post['key'])) {
			$data = $this->trans_pengajuan_pensiun_model->loadNamaPegawai($post);
			if ($data->num_rows() > 0) {
				$response['status'] = TRUE;
				$response['results'] = $data->result_array();
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Pegawai tidak ditemukan.';
			}
		}
		echo json_encode($response);		
	}

	public function loadKodeNamaNip() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		$post = $this->input->post();
		if (!empty($post['kodePegawai']) OR !empty($post['nip'])) {
			$data = $this->trans_pengajuan_pensiun_model->loadKodeNamaNip($post);
			if ($data->num_rows() > 0) {
				$response['status'] = TRUE;
				$response['data'] = $data->row_array();
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Pegawai tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function simpanDetailSk () {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if (!empty($post['hiddenSkIdPengajuan']) AND !empty($post['inputSkNoSk'])) {
			$tppenId = $post['hiddenSkIdPengajuan'];
			$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_dokumen_pengajuan_pensiun');
			$file = $_FILES['inputSkFileSk'];
			$tmpFile = $file['tmp_name'];
			if ($tmpFile) {
				$no_time = round(microtime(TRUE));
				$fileType = strtolower(substr(strrchr($file['name'], "."), 1));
				// $fileName = 'demo_' . $tppenId . '_SK_-_' . $no_time . '.' . $fileType;
				$fileName = $tppenId . '_SK_-_' . $no_time . '.' . $fileType;
				$post['fileName'] = $fileName;
				$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);
		        if ($putFile['status']) {
					$response = $this->simpanDbDetailSk($post);
		        } else {
		            $response['msg'] = $putFile['message'];
		        }
			} else {
				$response = $this->simpanDbDetailSk($post);
			}
		}
		echo json_encode($response);
	}

	function simpanDbDetailSk($param) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if (!empty($param['inputSkNoSk']) AND $param['inputSkNoSk'] != '' AND !empty($param['inputSkTanggalSk']) AND $param['inputSkTanggalSk'] != '' AND !empty($param['inputSkTanggalBerlaku']) AND $param['inputSkTanggalBerlaku'] != '') {
	    	$simpan = $this->trans_pengajuan_pensiun_model->simpanDetailSk($param);
			if ($simpan['status']) {
				$response['status'] = TRUE;
	            $response['msg'] = 'SK berhasil disimpan.';
			} else {
				$response['status'] = FALSE;
	            $response['msg'] = $simpan['msg'];
			}
		}
		return $response;
	}

	public function viewUploadSk() {
		$get = $this->input->get();
		$tppenId = $get['tppenId'];
		if ($tppenId) {
			$namaFile = $this->trans_pengajuan_pensiun_model->loadNamaFileSk($tppenId);
			$fileType = strtolower(substr(strrchr($namaFile, "."), 1));
			if ($namaFile) {
				$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_dokumen_pengajuan_pensiun');
				$dataServer['SFSSERV_PASSWORD'] = str_replace('?', '%3F', $dataServer['SFSSERV_PASSWORD']);
				$dataServer['SFSSERV_PASSWORD'] = str_replace('$', '%24', $dataServer['SFSSERV_PASSWORD']);
				$url = "ftp://" . $dataServer['SFSSERV_USERNAME'] . ":" . $dataServer['SFSSERV_PASSWORD'] . "@" . $dataServer['SFSSERV_LOKASI_SERVER'] . "/" . $dataServer['SFSSERV_FOLDER'] . "/";
				$url .= $namaFile;
			    $content = file_get_contents($url);
			    if ($content) {
			    	if ($fileType == 'pdf') {
					    header('Content-Type: application/pdf');
			    	} else {
					    header('Content-Type: image');
			    	}
				    header('Content-Length: ' . strlen($content));
			    	header('Content-Disposition: inline; filename="SK_Pensiun.pdf"');
				    header('Cache-Control: private, max-age=0, must-revalidate');
				    header('Pragma: public');
				    ini_set('zlib.output_compression','0');
				    die($content);
			    } else {
					echo 'File tidak ditemukan.';
			    }
			} else {
				echo 'File tidak ditemukan.';
			}
		} else {
			echo 'Parameter tidak valid.';
		}
	}


	// tab Info Pegawai
	public function loadInfoPegawai() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		$post = $this->input->post();
		if (!empty($post['tppenId'])) {
			$data = $this->trans_pengajuan_pensiun_model->loadInfoPegawai($post['tppenId']);
			if ($data->num_rows() > 0) {
				$response['status'] = TRUE;
				$response['data'] = $data->row_array();
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Pegawai tidak ditemukan.';
			}
		}
		echo json_encode($response);		
	}


	// tab Dokumen
	public function loadDokumen() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if (!empty($post['tppenId'])) {
			$listDokumen = $this->trans_pengajuan_pensiun_model->loadDokumen($post['tppenId']);
			if ($listDokumen->num_rows() > 0) {
				$response['status'] = TRUE;
				$response['data'] = $listDokumen->result_array();
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Dokumen tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function uploadDokumen() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);

		if ($post['hiddenTppenIdUpload'] AND $post['hiddenKodeDokumenUpload']) {
			$tppenId = $post['hiddenTppenIdUpload'];
			$kodeDokumen = $post['hiddenKodeDokumenUpload'];
			$dtdpId = $post['hiddenDtdpIdUpload'];
			$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_dokumen_pengajuan_pensiun');
			$file = $_FILES['inputUploadFileDokumen'];
			if ($post['radioUploadDokumen'] == 'file') {
				$tmpFile = $file['tmp_name'];
				$fileType = strtolower(substr(strrchr($file['name'], "."), 1));
			} else if ($post['radioUploadDokumen'] == 'simetris') {
				$getUrlFile = $this->getUrlFile($post['hiddenJenisFileUpload'], $post['idDokumen']);
				$tmpFile = $getUrlFile['url'];
				$fileType = strtolower(substr(strrchr($getUrlFile['namaFile'], "."), 1));
			} else if ($post['radioUploadDokumen'] == 'simetrisAll') {
				$getUrlFile = $this->getUrlFileAll($post['idDokumen']);
				$tmpFile = $getUrlFile['url'];
				$fileType = strtolower(substr(strrchr($getUrlFile['namaFile'], "."), 1));
			}
			$no_time = round(microtime(TRUE));
			// $fileName = 'demo_' . $tppenId . '_' . $kodeDokumen . '_-_' . $no_time . '.' . $fileType;
			$fileName = $tppenId . '_' . $kodeDokumen . '_-_' . $no_time . '.' . $fileType;

			$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);
	        if ($putFile['status']) {
	        	if ($dtdpId) {
					$updateDokumen = $this->trans_pengajuan_pensiun_model->updateDokumen($dtdpId, $fileName);
					if ($updateDokumen) {
						$response['status'] = TRUE;
			            $response['msg'] = 'File dokumen berhasil disimpan.';
					} else {
			            $response['msg'] = 'Terjadi kesalahan database pada saat simpan status dokumen.';
					}
	        	} else {
					$insertDokumen = $this->trans_pengajuan_pensiun_model->insertDokumen($tppenId, $kodeDokumen, $fileName);
					if ($insertDokumen) {
						$response['status'] = TRUE;
			            $response['msg'] = 'File dokumen berhasil disimpan.';
					} else {
			            $response['msg'] = 'Terjadi kesalahan database pada saat simpan status dokumen.';
					}
	        	}
	        } else {
	            $response['msg'] = $putFile['message'];
	        }
		}
        echo json_encode($response);
	}

	function getUrlFile($jenisFile, $id) {
		$result = array(
			'url' => '',
			'namaFile' => ''
		);
		if ($jenisFile == '04' || $jenisFile == '05' || $jenisFile == '07' || $jenisFile == '38' || $jenisFile == '01' || $jenisFile == '31') {
			$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_file_pegawai_sdm');
			$result['namaFile'] = $this->trans_pengajuan_pensiun_model->getFileDokumenLain($id);
		} else if ($jenisFile == 'skKenaikan') {
			$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_skkenaikanpangkat');
			$result['namaFile'] = $this->trans_pengajuan_pensiun_model->getFileSkKenaikan($id);
		} else if ($jenisFile == 'skKgb') {
			$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_kgb');
			$result['namaFile'] = $this->trans_pengajuan_pensiun_model->getFileSkKgb($id);
		} else if ($jenisFile == 'penilaian') {
			$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_penilaian_kinerja');
			$result['namaFile'] = $this->trans_pengajuan_pensiun_model->getFilePenilaian($id);
		} else if ($jenisFile == 'aktaKelahiran') {
			$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_akta_kelahiran_keluarga_pegawai');
			$result['namaFile'] = $this->trans_pengajuan_pensiun_model->getFileAktaKelahiran($id);
		}
		$dataServer['SFSSERV_PASSWORD'] = str_replace('?', '%3F', $dataServer['SFSSERV_PASSWORD']);
		$dataServer['SFSSERV_PASSWORD'] = str_replace('$', '%24', $dataServer['SFSSERV_PASSWORD']);
		$result['url'] = "ftp://" . $dataServer['SFSSERV_USERNAME'] . ":" . $dataServer['SFSSERV_PASSWORD'] . "@" . $dataServer['SFSSERV_LOKASI_SERVER'] . "/" . $dataServer['SFSSERV_FOLDER'] . "/";
		$result['url'] .= $result['namaFile'];
		return $result;
	}

	function getUrlFileAll($id) {
		$result = array(
			'url' => '',
			'namaFile' => ''
		);
		$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_file_pegawai_sdm');
		$dataServer['SFSSERV_PASSWORD'] = str_replace('?', '%3F', $dataServer['SFSSERV_PASSWORD']);
		$dataServer['SFSSERV_PASSWORD'] = str_replace('$', '%24', $dataServer['SFSSERV_PASSWORD']);
		$result['namaFile'] = $this->trans_pengajuan_pensiun_model->getFileDokumenLain($id);
		$result['url'] = "ftp://" . $dataServer['SFSSERV_USERNAME'] . ":" . $dataServer['SFSSERV_PASSWORD'] . "@" . $dataServer['SFSSERV_LOKASI_SERVER'] . "/" . $dataServer['SFSSERV_FOLDER'] . "/";
		$result['url'] .= $result['namaFile'];
		return $result;
	}

	public function uploadDokumenPendukung() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);

		if ($post['hiddenTppenIdUploadPendukung'] AND $post['hiddenKodeDokumenUploadPendukung']) {
			$tppenId = $post['hiddenTppenIdUploadPendukung'];
			$kodeDokumen = $post['hiddenKodeDokumenUploadPendukung'];
			$dtdpId = $post['hiddenDtdpIdUploadPendukung'];
			$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_dokumen_pengajuan_pensiun');
			$file = $_FILES['inputUploadFileDokumenPendukung'];
			$tmpFile = $file['tmp_name'];
			$fileType = strtolower(substr(strrchr($file['name'], "."), 1));
			$no_time = round(microtime(TRUE));
			// $fileName = 'form_demo_' . $tppenId . '_' . $kodeDokumen . '_-_' . $no_time . '.' . $fileType;
			$fileName = 'form_' . $tppenId . '_' . $kodeDokumen . '_-_' . $no_time . '.' . $fileType;

			$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);
	        if ($putFile['status']) {
	        	if ($dtdpId) {
					$updateDokumen = $this->trans_pengajuan_pensiun_model->updateDokumen($dtdpId, $fileName);
					if ($updateDokumen) {
						$response['status'] = TRUE;
			            $response['msg'] = 'File dokumen berhasil disimpan.';
					} else {
			            $response['msg'] = 'Terjadi kesalahan database pada saat simpan status dokumen.';
					}
	        	} else {
					$insertDokumen = $this->trans_pengajuan_pensiun_model->insertDokumen($tppenId, $kodeDokumen, $fileName, '1');
					if ($insertDokumen) {
						$response['status'] = TRUE;
			            $response['msg'] = 'File dokumen berhasil disimpan.';
					} else {
			            $response['msg'] = 'Terjadi kesalahan database pada saat simpan status dokumen.';
					}
	        	}
	        } else {
	            $response['msg'] = $putFile['message'];
	        }
		}
        echo json_encode($response);
	}

	public function viewUploadDokumen() {
		$get = $this->input->get();
		$dtdpId = $get['dtdpId'];
		if ($dtdpId) {
			$dataFile = $this->trans_pengajuan_pensiun_model->loadNamaFileDokumen($dtdpId);
			if (!empty($dataFile)) {
				$namaFile = $dataFile['namaFile'];
				if (!empty($namaFile)) {
					$fileType = strtolower(substr(strrchr($namaFile, '.'), 1));
					$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_dokumen_pengajuan_pensiun');
					$dataServer['SFSSERV_PASSWORD'] = str_replace('?', '%3F', $dataServer['SFSSERV_PASSWORD']);
					$dataServer['SFSSERV_PASSWORD'] = str_replace('$', '%24', $dataServer['SFSSERV_PASSWORD']);
					$url = "ftp://" . $dataServer['SFSSERV_USERNAME'] . ":" . $dataServer['SFSSERV_PASSWORD'] . "@" . $dataServer['SFSSERV_LOKASI_SERVER'] . "/" . $dataServer['SFSSERV_FOLDER'] . "/";
					$url .= $namaFile;
				    $content = file_get_contents($url);
				    if ($content) {
				    	if ($fileType == 'pdf') {
						    header('Content-Type: application/pdf');
				    	} else if ($fileType == 'png') {
						    header('Content-Type: image/png');
				    	} else if ($fileType == 'jpg' OR $fileType == 'jpeg') {
						    header('Content-Type: image/jpeg');
				    	} else if ($fileType == 'gif' ) {
						    header('Content-Type: image/gif');
				    	} else if ($fileType == 'docx') {
				    		header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
				    	}
					    header('Content-Length: ' . strlen($content));
				    	header('Content-Disposition: inline; filename="' . $dataFile['kodePegawai'] . '_dok.' . $fileType . '"');
					    header('Cache-Control: private, max-age=0, must-revalidate');
					    header('Pragma: public');
					    ini_set('zlib.output_compression','0');
					    die($content);
				    } else {
						echo 'File tidak ditemukan.';
				    }
				} else {
					echo 'File tidak ditemukan.';
				}
			} else {
				echo 'File tidak ditemukan.';
			}
		} else {
			echo 'Parameter tidak valid.';
		}
	}

	public function verifDokumen() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if (!empty($post['dtdpId'])) {
			$verif = $this->trans_pengajuan_pensiun_model->verifDokumen($post);
			if ($verif) {
				$response['status'] = TRUE;
				$response['msg'] = 'Verifikasi dokumen berhasil.';
			} else {
				$response['msg'] = 'Terjadi kesalahan database pada saat verifikasi.';
			}
		}
		echo json_encode($response);
	}

	public function lengkapDokumen() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if (!empty($post['tppenId'])) {
			$lengkap = $this->trans_pengajuan_pensiun_model->lengkapDokumen($post['tppenId']);
			if ($lengkap) {
				$response['status'] = TRUE;
				$response['msg'] = 'Status dokumen berhasil disimpan.';
			} else {
				$response['msg'] = 'Terjadi kesalahan database pada saat simpan status dokumen.';
			}
		}
		echo json_encode($response);
	}

	public function kirimPesan() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		$post = $this->input->post();
		$tppenId = $post['tppenId'];
		$pesanWa = "*PENGAJUAN PENSIUN*\n\n";
		$pesanWa .= $post['pesan'];
		$pesanWa .= "\n\nPesan ini dikirim oleh Bagian SDM. Terima kasih dan semoga sehat selalu.";
		$pesanWa .= "\n_Mohon tidak membalas pesan ini._";

		$pesanDb = '<b>PENGAJUAN PENSIUN</b><br><br>';
		$pesanDb .= $post['pesan'];
		$pesanDb .= '<br><br>Pesan ini dikirim oleh Bagian SDM. Terima kasih dan semoga sehat selalu.';
		$pesanDb .= '<br><i>Mohon tidak membalas pesan ini.<i>';
		if (!empty($tppenId)) {
			$data = $this->trans_pengajuan_pensiun_model->loadInfoPegawai($tppenId);
			if ($data->num_rows() > 0) {
				$dataPegawai = $data->row_array();
				$noHp = $dataPegawai['noHp'];
				if(strtoupper(ENVIRONMENT) != 'PRODUCTION'){
					// $noHp = '085642148734';
				}
				if ($noHp AND $noHp != '') {
					$kirimWa = simetris_wa($noHp, $pesanWa, '', $server_wa = 3, 'data', $nama_aplikasi = 'trans_pengajuan_pensiun');
					$param = array(
						'tppenId' => $tppenId,
						'pesan' => $pesanDb
					);
					$simpanPesan = $this->trans_pengajuan_pensiun_model->simpanTransKirimMessage($param);
					if ($simpanPesan) {
						$response['status'] = TRUE;
						$response['msg'] = 'Pesan telah disimpan dan sedang dikirim.';
					} else {
						$response['msg'] = 'Pesan gagal disimpan dan sedang dicoba kirim.';
					}
				} else {
					$response['msg'] = 'No. HP tidak ditemukan.';
				}
			} else {
				$response['msg'] = 'Pegawai tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function loadRiwayatPesan() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'isBatalPengajuan' => NULL,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if (!empty($post['tppenId'])) {
			$isBatalPengajuan = $this->trans_pengajuan_pensiun_model->getStatusBatal($post['tppenId']);
			$listPesan = $this->trans_pengajuan_pensiun_model->loadRiwayatKirimMessage($post['tppenId']);
			if ($listPesan->num_rows() > 0) {
				$response['status'] = TRUE;
				$response['isBatalPengajuan'] = $isBatalPengajuan;
				$response['data'] = $listPesan->result_array();
				$response['msg'] = '';
			} else {
				$response['isBatalPengajuan'] = $isBatalPengajuan;
				$response['msg'] = 'Pesan tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function downloadAllDokumenVerif() {
		$post = $this->input->post();
		$tppenId = $post['tppenId'];
		$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_dokumen_pengajuan_pensiun');
		$dataServer['SFSSERV_PASSWORD'] = str_replace('?', '%3F', $dataServer['SFSSERV_PASSWORD']);
		$dataServer['SFSSERV_PASSWORD'] = str_replace('$', '%24', $dataServer['SFSSERV_PASSWORD']);
		if ($tppenId) {
			$dataPengajuan = $this->trans_pengajuan_pensiun_model->cariPegajuanPensiun($post)->row_array();
			$listDokumen = $this->trans_pengajuan_pensiun_model->loadDokumen($post['tppenId'])->result_array();

            if (is_dir(FCPATH . 'tmp_mount/pensiun')) {
            } else {
                mkdir(FCPATH . 'tmp_mount/pensiun');
            }
            if (is_dir(FCPATH . 'tmp_mount/pensiun/' . $dataPengajuan['nipPegawaiPensiun'])) {
                $this->rrmdir(FCPATH . 'tmp_mount/pensiun/' . $dataPengajuan['nipPegawaiPensiun']);
            }
            $flagAdaFile = FALSE;
            $zipName = FCPATH . 'tmp_mount/pensiun/' . $dataPengajuan['nipPegawaiPensiun'] . '.zip';
            $zip = new ZipArchive();
            $zip->open($zipName, ZipArchive::CREATE);
            mkdir(FCPATH . 'tmp_mount/pensiun/' . $dataPengajuan['nipPegawaiPensiun']);
			foreach ($listDokumen as $dokumen) {
				$fileType = strtolower(substr(strrchr($dokumen['namaFile'], "."), 1));
				if (!empty($dokumen['namaFile']) AND $dokumen['namaFile'] != '' AND $dokumen['kodeStatusVerif'] == '1') {
					$url = "ftp://" . $dataServer['SFSSERV_USERNAME'] . ":" . $dataServer['SFSSERV_PASSWORD'] . "@" . $dataServer['SFSSERV_LOKASI_SERVER'] . "/" . $dataServer['SFSSERV_FOLDER'] . "/";
					$url .= $dokumen['namaFile'];
				    $content = file_get_contents($url);
					$saveFileTo = FCPATH . 'tmp_mount/pensiun/' . $dataPengajuan['nipPegawaiPensiun'] . '/' . substr(str_replace('/', '-', $dokumen['kategoriDokumen']), 0, 190) . (($dokumen['dokKe'] > 1) ? $dokumen['dokKe'] : '') . ((strlen($dokumen['kategoriDokumen']) > 190) ? '_' : '') . '.' . $fileType;
					@file_put_contents($saveFileTo, $content);
					if ($content) {
						$flagAdaFile = TRUE;
	                    $zip->addFile($saveFileTo, $dataPengajuan['namaPegawaiPensiun'] . '_' . $dataPengajuan['nipPegawaiPensiun'] . '/' . substr(str_replace('/', '-', $dokumen['kategoriDokumen']), 0, 190) . (($dokumen['dokKe'] > 1) ? $dokumen['dokKe'] : '') . ((strlen($dokumen['kategoriDokumen']) > 190) ? '_' : '') . '.' . $fileType);
					}
				}
			}
            $zip->close();
            $this->rrmdir(FCPATH . 'tmp_mount/pensiun/' . $dataPengajuan['nipPegawaiPensiun']);
            if ($flagAdaFile) {
                header('Set-Cookie: fileDownload=true; path=/');
                header('Content-Type: application/zip');
                header('Content-disposition: attachment; filename=' . $dataPengajuan['namaPegawaiPensiun'] . '_' . $dataPengajuan['nipPegawaiPensiun'] . '.zip');
                header('Cache-Control: max-age=0');
                readfile($zipName);
                unlink($zipName);
            }
		} else {
			echo 'Parameter tidak valid.';
		}
	}

	public function cekDownloadAllDokumenVerif() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		$post = $this->input->post();
		$tppenId = $post['tppenId'];
		if ($tppenId) {
			$listDokumen = $this->trans_pengajuan_pensiun_model->loadDokumen($post['tppenId'])->result_array();
			$flagAdaFile = FALSE;
			foreach ($listDokumen as $dokumen) {
				if (!empty($dokumen['namaFile']) AND $dokumen['namaFile'] != '' AND $dokumen['kodeStatusVerif'] == '1') {
					$flagAdaFile = TRUE;
				}
			}
			if ($flagAdaFile) {
				$response['status'] = TRUE;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Belum ada dokumen yang diverif.';
			}
		}
		echo json_encode($response);
	}

    function rrmdir($dir) {
		if (is_dir($dir)) {
			$objects = scandir($dir);
			foreach ($objects as $object) {
				if ($object != "." && $object != "..") {
					if (filetype($dir."/".$object) == "dir") {
						$this->rrmdir($dir."/".$object);
					} else {
						unlink($dir."/".$object);
					}
				}
			}
			reset($objects);
			rmdir($dir);
		}
    }
}