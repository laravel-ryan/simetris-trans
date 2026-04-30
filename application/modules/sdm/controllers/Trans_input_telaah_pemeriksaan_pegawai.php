<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_input_telaah_pemeriksaan_pegawai extends MY_Controller{
	public function __construct() {
		parent::__construct();
		$models = array(
			'sdm/trans_input_telaah_pemeriksaan_pegawai_model',
			'sdm/trans_pengajuan_pensiun_model',
			'pelayanan/global_pelayanan_model'
		);
		$this->load->model($models);
		$this->menu['top_menu'] = TRUE;
		$this->menu['title'] = 'Trans Input Telaah Pemeriksaan Pegawai';
		$this->menu['bootstrap3'] = TRUE;
		$this->menu['bootstrap3_simplex'] = TRUE;
	}

	public function index() {
		$data['menu'] = $this->menu;
		$data['detailUser'] = $this->loadUser();
		$data['pegawai'] = $this->get_pegawai(FALSE);
		$this->render('sdm/view_trans_input_telaah_pemeriksaan_pegawai', $data, $this->menu, FALSE);
	}

	function loadUser() {
		$data = $this->trans_pengajuan_pensiun_model->loadUser()->row_array();
		return $data;
	}

	public function cari_pegawai() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		$post = $this->input->post();
		$pegawai = $this->trans_input_telaah_pemeriksaan_pegawai_model->cariPegawai($post);
		if ($pegawai) {
			$response['status'] = TRUE;
			$response['data'] = $pegawai;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Data tidak ditemukan.';
		}
		echo json_encode($response);
	}

	public function load_riwayat_pemeriksaan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		$post = $this->input->post();
		if (!empty($post['kodePegawai'])) {
			$riwayat = $this->trans_input_telaah_pemeriksaan_pegawai_model->loadRiwayatPemeriksaan($post['kodePegawai']);
			if ($riwayat) {
				$response['status'] = TRUE;
				$response['data'] = $riwayat;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	function loadRiwayatHasilPemeriksaanK3(){
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		$post = $this->input->post();
		if (!empty($post['kodePegawai'])) {
			$riwayat = $this->trans_input_telaah_pemeriksaan_pegawai_model->loadRiwayatHasilPemeriksaanK3($post['kodePegawai']);
			if ($riwayat) {
				$response['status'] = TRUE;
				$response['data'] = $riwayat;
				$response['msg'] = '';
			} else {
				$response['status'] = TRUE;
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	function loadRiwayatHasilPemeriksaanK3ById(){
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		$id = $this->input->post('id');
		if ($id) {
			$riwayat = $this->trans_input_telaah_pemeriksaan_pegawai_model->loadRiwayatHasilPemeriksaanK3ById($id);
			if ($riwayat) {
				$response['status'] = TRUE;
				$response['data'] = $riwayat;
				$response['msg'] = '';
			} else {
				$response['status'] = FALSE;
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function simpan_hasil_pemeriksaan_k3() {
		$post = $this->input->post();
		$response = array(
			'status'=>FALSE,
			'msg'=>'Terjadi Kesalahan'
			);

		if (!empty($post['THPK_SISTOLE']) AND !empty($post['THPK_DIASTOLE'])) {

			$simpan = $this->trans_input_telaah_pemeriksaan_pegawai_model->simpanTHasilPemeriksaani($post);
			if ($simpan) {
				$response['status'] = TRUE;
				$response['msg'] = 'Telaah berhasil disimpan.';
			} else {
				$response['msg'] = 'Proses simpan ke database gagal.';
			}
		} else {
			$response['msg'] = 'Setikdaknya Sistole & Diastole harus diisi.';
		}
		echo json_encode($response);
	}

	function loadRiwayatPemeriksaanTelaahMandiri(){
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		$post = $this->input->post();
		if (!empty($post['kodePegawai'])) {
			$riwayat = $this->trans_input_telaah_pemeriksaan_pegawai_model->loadRiwayatPemeriksaanTelaahMandiri($post['kodePegawai']);
			if ($riwayat) {
				$response['status'] = TRUE;
				$response['data'] = $riwayat;
				$response['msg'] = '';
			} else {
				$response['status'] = TRUE;
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	function loadRiwayatPemeriksaanTelaahMandiriById(){
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		$id = $this->input->post('id');
		if ($id) {
			$riwayat = $this->trans_input_telaah_pemeriksaan_pegawai_model->loadRiwayatPemeriksaanTelaahMandiriById($id);
			if ($riwayat) {
				$response['status'] = TRUE;
				$response['data'] = $riwayat;
				$response['msg'] = '';
			} else {
				$response['status'] = FALSE;
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function simpan_telaah_mandiri() {
		$post = $this->input->post();
		$response = array(
			'status'=>FALSE,
			'msg'=>'Terjadi Kesalahan'
		);

		if (!empty($post['kesimpulanTelaahMandiri']) AND !empty($post['rekomendasiTelaahMandiri'])) {
			$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_telaah_pemeriksaan_pegawai');
			if (strtoupper(ENVIRONMENT) != 'PRODUCTION') {
				$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_telaah_pemeriksaan_pegawai');
			}
			// $dataServer['SFSSERV_PASSWORD'] = str_replace('?', '%3F', $dataServer['SFSSERV_PASSWORD']);
			// $dataServer['SFSSERV_PASSWORD'] = str_replace('$', '%24', $dataServer['SFSSERV_PASSWORD']);
			$post['kodeSettingFtp'] = $dataServer['SFSSERV_KODE'];
			$file = $_FILES['fileTelaahMandiri'];
			$tmpFile = $file['tmp_name'];
			$putFile = array();
			$status_simpan_ftp = TRUE;
			$post['fileName'] = '';
			if ($tmpFile) {
				$dmyhis = date('d-m-Y H-i-s');
				$no_time = round(microtime(TRUE));
				$fileType = strtolower(substr(strrchr($file['name'], "."), 1));
				$fileName = $dmyhis . '_' . $no_time . '.' . $fileType;
				$post['fileName'] = $fileName;
				$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

				if(!$putFile['status']){
					$status_simpan_ftp = FALSE;
					$response['msg'] = 'Terjadi kesalahan saat upload file. Pesan error : '.$putFile['message'];
				}
			}
			if($status_simpan_ftp){
				$simpan = $this->trans_input_telaah_pemeriksaan_pegawai_model->simpanTelaahMandiri($post);
				if ($simpan) {
					$response['status'] = TRUE;
					$response['msg'] = 'Telaah berhasil disimpan.';
				} else {
					$response['msg'] = 'Proses simpan ke database gagal.';
				}
			}
		} else {
			$response['msg'] = 'Kesimpulan & Rekomendasi harus diisi.';
		}
		echo json_encode($response);
	}

	public function simpan_telaah() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if (!empty($post['hiddenTelaahIdKunjungan']) AND !empty($post['hiddenTelaahRs'])) {
			if (!empty($post['telaahKesimpulan']) AND !empty($post['telaahRekomendasi'])) {
				$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_telaah_pemeriksaan_pegawai');
				if (strtoupper(ENVIRONMENT) != 'PRODUCTION') {
					$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_telaah_pemeriksaan_pegawai');
				}
				// $dataServer['SFSSERV_PASSWORD'] = str_replace('?', '%3F', $dataServer['SFSSERV_PASSWORD']);
				// $dataServer['SFSSERV_PASSWORD'] = str_replace('$', '%24', $dataServer['SFSSERV_PASSWORD']);
				$post['kodeSettingFtp'] = $dataServer['SFSSERV_KODE'];
				$file = $_FILES['telaahInputFile'];
				$tmpFile = $file['tmp_name'];
				$putFile = array();
				if ($tmpFile) {
					$no_time = round(microtime(TRUE));
					$fileType = strtolower(substr(strrchr($file['name'], "."), 1));
					$fileName = $post['hiddenTelaahRs'] . '_' . $post['hiddenTelaahIdKunjungan'] . '_' . $no_time . '.' . $fileType;
					$post['fileName'] = $fileName;
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);
				}
				$simpan = $this->trans_input_telaah_pemeriksaan_pegawai_model->simpanTelaah($post);
				if ($simpan) {
					$response['status'] = TRUE;
					$response['msg'] = 'Telaah berhasil disimpan.';
				} else {
			        if ($putFile['status']) {
						$response['msg'] = 'Proses simpan database gagal.';
			        } else {
			            $response['msg'] = $putFile['message'];
			        }
				}
			} else {
				$response['msg'] = 'Kesimpulan & Rekomendasi harus diisi.';
			}
		}
		echo json_encode($response);
	}

	public function view_telaah() {
		$get = $this->input->get();
		$id = $get['id'];
		if ($id) {
			$namaFile = $this->trans_input_telaah_pemeriksaan_pegawai_model->getNamaFileTelaah($id);
			if ($namaFile) {
				// $fileType = strtolower(substr(strrchr($namaFile, "."), 1));
				// $dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_telaah_pemeriksaan_pegawai');
				// if (strtoupper(ENVIRONMENT) != 'PRODUCTION') {
				// 	$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_telaah_pemeriksaan_pegawai');
				// }
				// $dataServer['SFSSERV_PASSWORD'] = str_replace('?', '%3F', $dataServer['SFSSERV_PASSWORD']);
				// $dataServer['SFSSERV_PASSWORD'] = str_replace('$', '%24', $dataServer['SFSSERV_PASSWORD']);
				// $url = "ftp://" . $dataServer['SFSSERV_USERNAME'] . ":" . $dataServer['SFSSERV_PASSWORD'] . "@" . $dataServer['SFSSERV_LOKASI_SERVER'] . "/" . $dataServer['SFSSERV_FOLDER'] . "/";
				// $url .= $namaFile;
			    // $content = file_get_contents($url);
				$mediaType = $this->getMediaType($namaFile);
				$content = @getContentFileServer('upload_telaah_pemeriksaan_pegawai', $namaFile, 'Content-Type: '. $mediaType);
			    if (!$content) {
			    	echo 'File tidak ditemukan.';
			    }
			} else {
				echo 'File tidak ditemukan di database.';
			}
		} else {
			echo 'Parameter tidak valid.';
		}
	}

	public function view_telaah_mandiri() {
		$get = $this->input->get();
		$id = $get['id'];
		if ($id) {
			$namaFile = $this->trans_input_telaah_pemeriksaan_pegawai_model->getNamaFileTelaah($id);
			if ($namaFile) {
				$mediaType = $this->getMediaType($namaFile);
				$content = @getContentFileServer('upload_telaah_pemeriksaan_pegawai', $namaFile, 'Content-Type: '. $mediaType);
			    if (!$content) {
			    	echo 'File tidak ditemukan.';
			    }
			} else {
				echo 'File tidak ditemukan di database.';
			}
		} else {
			echo 'Parameter tidak valid.';
		}
	}

	function getNamaFileTelaah($id=''){
		$requestFromSimetrisNet = $this->input->post("requestFromSimetrisNet");
		if($requestFromSimetrisNet){
			$id = $this->input->post("id");
		}
		$namaFile = $this->trans_input_telaah_pemeriksaan_pegawai_model->getNamaFileTelaah($id);
		if($requestFromSimetrisNet){
			echo json_encode(array('file_telaah'=>$namaFile));
		}
		else{
			return $namaFile;
		}

	}

	public function getFileType($namaFile) {
		$fileType = strtolower(substr(strrchr($namaFile, "."), 1));

		return $fileType;
	}

	public function getMediaType($namaFile) {
		$fileType = $this->getFileType($namaFile);
		if ($fileType == 'gif' || $fileType == 'png' || $fileType == 'jpg' || $fileType == 'jpeg' || $fileType == 'GIF' || $fileType == 'PNG' || $fileType == 'JPG' || $fileType == 'JPEG') {
			$mediaType = "image/$fileType";
		} else {
			$mediaType = "application/$fileType";
		}

		return $mediaType;
	}

	public function view_hasil_luar() {
		$get = $this->input->get();
		$id = $get['id'];
		if ($id) {
			$namaFile = $this->trans_input_telaah_pemeriksaan_pegawai_model->getNamaFileHasilPemeriksaanLuar($id);
			if ($namaFile) {
				$fileType = strtolower(substr(strrchr($namaFile, "."), 1));
				$dataServer = $this->trans_pengajuan_pensiun_model->getSettingFtp('upload_hasil_pemeriksaan_luar_pegawai');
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
			    	}
				    header('Content-Length: ' . strlen($content));
			    	header('Content-Disposition: inline; filename="hasil_luar.' . $fileType . '"');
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

	public function get_kunjungan_lab() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if ($post['id']) {
			$kunjunganLab = $this->trans_input_telaah_pemeriksaan_pegawai_model->getKunjunganLab($post['id']);
			if ($kunjunganLab) {
				$response['status'] = TRUE;
				$response['data'] = $kunjunganLab;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function get_kunjungan_radiologi() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if ($post['id']) {
			$kunjunganRadiologi = $this->trans_input_telaah_pemeriksaan_pegawai_model->getKunjunganRadiologi($post['id']);
			if ($kunjunganRadiologi) {
				$response['status'] = TRUE;
				$response['data'] = $kunjunganRadiologi;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function get_tindakan() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if ($post['id']) {
			$tindakan = $this->global_pelayanan_model->load_general_input_tindakan(array('kode_kunjungan' => $post['id']));
			if ($tindakan) {
				foreach ($tindakan as $key => $value) {
					$tindakan[$key]['PELAKSANA_ARRAY'] = array();
					$tindakan[$key]['PELAKSANA_TEXT'] = '';
					if ($value['IS_MANUAL'] == '0') {
						$data_result_pelaksana_jasa = $this->global_pelayanan_model->load_general_pelaksana_jasa(array('kode_pelayanan' => $value['KODE_PELAYANAN']));
						if ($data_result_pelaksana_jasa) {
							foreach ($data_result_pelaksana_jasa as $key2 => $value2) {
								$tindakan[$key]['PELAKSANA_ARRAY'][] = ($value2['NAMA_DOKTER']) ? $value2['NAMA_DOKTER'] : (($value2['NAMA_DOKTER_RESIDEN']) ? $value2['NAMA_DOKTER_RESIDEN'] : (($value2['NAMA_DOKTER_RESIDEN_MANUAL']) ? $value2['NAMA_DOKTER_RESIDEN_MANUAL'] : ''));
							}
							$tindakan[$key]['PELAKSANA_TEXT'] = implode(', ', $tindakan[$key]['PELAKSANA_ARRAY']);
						}
					}
					if ($tindakan[$key]['KODE_STATUS_BATAL'] == '1') {
						unset($tindakan[$key]);
					}
				}
				$response['status'] = TRUE;
				$response['data'] = $tindakan;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function get_telaah_by_id() {
		$id_telaah = $this->input->post("id_telaah");
		$data_telaah = $this->trans_input_telaah_pemeriksaan_pegawai_model->getTelaahById($id_telaah);
		if($data_telaah){
			$return = array(
				'data'=>$data_telaah,
				'msg'=>'',
				'status'=>TRUE
			);
		}
		else{
			$return = array(
				'data'=>array(),
				'msg'=>'',
				'status'=>FALSE
			);
		}
		echo json_encode($return);
	}

	public function get_pegawai($ajax = TRUE) {
		$satker = $this->input->post('satker');
        $option = '<option value="">- SEMUA -</option>';
        $dataPegawai = $this->trans_input_telaah_pemeriksaan_pegawai_model->cariNamaPegawai($satker);
        foreach ($dataPegawai as $pegawai) {
            $option .= '<option value="' . $pegawai['kode'] . '" norm="' . $pegawai['norm'] . '">' . $pegawai['nama'] . '</option>';
        }
        if ($ajax) {
        	echo json_encode($option);
        } else {
	        return $option;
        }
	}
}