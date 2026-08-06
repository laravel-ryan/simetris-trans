<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_reg_donor extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi'));
		$model = array('uptd/trans_reg_donor_model');
		$this->load->model($model);
		$this->menu['top_menu'] = true;
	}

	public function index() {

		$data['username'] = $this->session->userdata('username');
		$data['login_as_super_admin'] = $this->session->userdata('isadmin') ? '1' : '0';

		$this->render('uptd/view_trans_reg_donor', $data, $this->menu, false);

	}

	public function set_kota_kab_by_propinsi() {
		@header('Content-Type: application/json');

		$response = array();

		try {
			$post = $this->input->post();
			if (!empty($post['id'])) {
				$id = $post['id'];
				$data = $this->trans_reg_donor_model->dbGetKotaKabByPropinsi($id);

				if ($data->num_rows() > 0) {
					$response = $data->result_array();
				}
			}
		} catch (Exception $e) {
			$response = array('error' => $e->getMessage());
		}

		echo json_encode($response);
		exit();
	}

	public function set_kecamatan_by_kota() {
		@header('Content-Type: application/json');

		$response = array();

		try {
			$post = $this->input->post();
			if (!empty($post['id'])) {
				$id = $post['id'];
				$data = $this->trans_reg_donor_model->dbGetKecamatanByKota($id);

				if ($data->num_rows() > 0) {
					$response = $data->result_array();
				}
			}
		} catch (Exception $e) {
			$response = array('error' => $e->getMessage());
		}

		echo json_encode($response);
		exit();
	}

	public function set_kelurahan_by_kecamatan() {
		@header('Content-Type: application/json');

		$response = array();

		try {
			$post = $this->input->post();
			if (!empty($post['id'])) {
				$id = $post['id'];
				$data = $this->trans_reg_donor_model->dbGetKelurahanByKecamatan($id);

				if ($data->num_rows() > 0) {
					$response = $data->result_array();
				}
			}
		} catch (Exception $e) {
			$response = array('error' => $e->getMessage());
		}

		echo json_encode($response);
		exit();
	}

	public function get_nama_pegawai_select2() {
		@header('Content-Type: application/json');

		$response = array(
			'results' => array(),
		);

		try {
			$get = $this->input->get();
			$data = $this->trans_reg_donor_model->dbGetNamaPegawaiForSelect2($get);

			if ($data->num_rows() > 0) {
				$response['results'] = $data->result_array();
			}
		} catch (Exception $e) {
			$response['error'] = 'Terjadi kesalahan: ' . $e->getMessage();
		}

		echo json_encode($response);
		exit();
	}

	public function load_data_pendonor_by_id() {
		$response = array(
			'status' => false,
			'kunjungan_ulang' => false,
			'data' => array(),
			'msg' => "parameter yang dikirim tidak valid!",
		);
		$post = $this->input->post();

		if (!empty($post['no_kartu']) or !empty($post['nik'])) {

			if(!empty($post['nik'])) {
				$nik = $post['nik'];
				$data = $this->trans_reg_donor_model->dbGetDataDonorByNik($nik)->row_array();
				
			} else {
				$no_kartu = $post['no_kartu'];
				$data = $this->trans_reg_donor_model->dbGetDataDonorById($no_kartu)->row_array();

			}

			//pr($data);
			# n_n
			# 01/12/2024
			# valdiasi pencekalan saat registrasi donor 
			$no_kartu = $data['no_kartu']?? '';
			if($no_kartu) {
				$validate_cekal = $this->trans_reg_donor_model->validateCekalPendonor( $no_kartu );
				if(!$validate_cekal['status']) {
					
					echo json_encode($validate_cekal);
					return;
				}
				# n_n

				$data_penangguhan = $this->trans_reg_donor_model->dbGetDataPenangguhanById($no_kartu)->row_array();
				if (!empty($data_penangguhan)) {
					$data = array_merge($data, $data_penangguhan);
				}
			}

			if (!empty($data)) {
				$response['status'] = true;
				$response['kunjungan_ulang'] = true;
				$response['data'] = $data;
				$response['msg'] = '';
			} else {
				$response['status'] = true;
				$response['kunjungan_ulang'] = false;
				$response['msg'] = "data pendonor tidak ditemukan. apakah akan meregistrasikan data baru?";
			}
		}

		echo json_encode($response);
	}

	public function simpan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid!',
		);

		$post = $this->input->post();

		// Validasi field selectpegawai (Nama Petugas)
		if (empty($post['selectpegawai']) || $post['selectpegawai'] === '') {
			$response['msg'] = 'Nama Petugas harus dipilih!';
			echo json_encode($response);
			return;
		}

		$validateCekal = $this->trans_reg_donor_model->validateCekalPendonor( $post['noKartuDonor'] );
		if(!$validateCekal['status']) {

			echo json_encode($validateCekal);
			return;
		}

		if ($post['aksi'] == 'create') {
			/*
			 *  kunjungan ulang (donor lama)
			 */
			if (!empty($post['noKartuDonor'])) {
				$noKartuDonor = $post['noKartuDonor'];
				$idRegisterOnline = $post['idRegisterOnline'];
				$lokasiAgendaUPTD = $post['lokasiAgendaUPTD'];
				$idKelDonorDarah = $post['idKelDonorDarah'];
				$idAgendaDonor = $post['idAgendaDonor'];
				$dataDonor = $this->trans_reg_donor_model->dbGetDataDonorById($noKartuDonor);
				if ($dataDonor->num_rows() > 0) {
					$arrDataDonor = $dataDonor->row_array();
					if ($this->allow_register($noKartuDonor)) {
						$arrDataDonor = array_merge($arrDataDonor, array('tglDaftar' => $post['tglDaftar']));
						$arrDataDonor = array_merge($arrDataDonor, array('idRegisterOnline' => $idRegisterOnline, 'lokasiAgendaUPTD' => $lokasiAgendaUPTD, 'idAgendaDonor'=> $idAgendaDonor, 'idKelDonorDarah'=>$idKelDonorDarah));
						$reg = $this->trans_reg_donor_model->dbInsertTransMedCheckPendonor($arrDataDonor);
						if ($reg) {
							$response['status'] = TRUE;
							$response['msg'] = 'Registrasi pendonor berhasil disimpan.';
						} else {
							$response['msg'] = 'Terjadi kesalahan saat proses simpan. Data registrasi donor belum disimpan.';
						}
					} else {
						$response['msg'] = 'Satu pendonor tidak boleh diregistrasikan berulang pada hari yang sama.';
					}
				}
			} else {
				/*
				 *  pendonor baru
				 */
				$tglLahir = $post['tanggalLahir'];
				$exp = explode("-", $tglLahir);
				if (!empty($exp[0]) && !empty($exp[1]) && !empty($exp[2])) {
					$tglLahir = mktime(0, 0, 0, $exp[1], $exp[0], $exp[2] + 17); // <- tambah 17 pada tahun: minimal umur yang diijinkan 17 tahun
					$today = mktime(0, 0, 0, date('m'), date('d'), date('Y'));
					if ($today - $tglLahir >= 0) {
						$insertDonorBaru = $this->trans_reg_donor_model->dbInsertDonor($post);
						if ($insertDonorBaru) {
							$noKartuDonor = $insertDonorBaru['noKartu'];
							$data = $this->trans_reg_donor_model->dbGetDataDonorById($noKartuDonor);
							if ($data->num_rows() > 0) {
								$response['data'] = $data->row_array();
							}
							$response['status'] = TRUE;
							$response['msg'] = 'Data registrasi pendonor baru berhasil disimpan.';
						} else {
							$response['msg'] = 'Terjadi kesalahan saat proses simpan. Data registrasi donor belum disimpan.';
						}
					} else {
						$response['msg'] = 'Pendonor belum berumur 17 tahun. Registrasi tidak dapat dilanjutkan.';
					}
				} else {
					$response['msg'] = 'Tanggal lahir tidak valid. Mohon diisi dengan benar.';
				}
			}
		} else if ($post['aksi'] == 'update') {
			// update 2025-03-10 wendy
			// if (!empty($post['noKartuDonor']) && !empty($post['tmcpId'])) {
			if (!empty($post['noKartuDonor'])) {
				$noKartuDonor = $post['noKartuDonor'];
				$update = $this->trans_reg_donor_model->dbUpdateDonor($post);
				if ($update) {
					$data = $this->trans_reg_donor_model->dbGetDataDonorById($noKartuDonor);
					if ($data->num_rows() > 0) {
						$response['data'] = $data->row_array();
					}
					$response['status'] = TRUE;
					$response['msg'] = 'Perubahan data pendonor berhasil disimpan.';
				} else {
					$response['msg'] = 'Terjadi kesalahan saat proses simpan. Perubahan data registrasi donor belum disimpan.';
				}
			}
		}
		echo json_encode($response);
	}

	public function load_data_reg_today() {
		@header('Content-Type: application/json');

		$response = array('data' => array());

		try {
			$start_time = microtime(true); // FIX: Define start_time
			$log_file = APPPATH . 'logs/trans_reg_donor_' . date('Y-m-d') . '.log';
			$log_start = date('H:i:s') . " - REQUEST START\n";
			@file_put_contents($log_file, $log_start, FILE_APPEND);

			$tgl_akhir = $tgl_awal = date("d-m-Y");

			$params = array(
				'cb_cari_tgl_reg_donor' => 'on',
				'tgl_awal' => $tgl_awal,
				'tgl_akhir' => $tgl_akhir,
				'limit' => 200,
				'offset' => 0
			);

			$log_before_query = date('H:i:s.u') . " - BEFORE QUERY\n";
			@file_put_contents($log_file, $log_before_query, FILE_APPEND);

			$query_start = microtime(true);
			$data = $this->trans_reg_donor_model->dbGetDataDonorByParams($params);
			$query_time = microtime(true) - $query_start;

			$log_after_query = date('H:i:s.u') . " - AFTER QUERY (" . round($query_time * 1000, 2) . "ms)\n";
			@file_put_contents($log_file, $log_after_query, FILE_APPEND);

			if ($data && $data->num_rows() > 0) {
				$response['data'] = $data->result_array();
			}

			$total_time = microtime(true) - $start_time;
			$log_end = date('H:i:s.u') . " - REQUEST END (" . round($total_time * 1000, 2) . "ms)\n\n";
			@file_put_contents($log_file, $log_end, FILE_APPEND);

			if (ENVIRONMENT == 'development') {
				$response['_profiling'] = array(
					'query_time' => round($query_time * 1000, 2) . 'ms',
					'total_time' => round($total_time * 1000, 2) . 'ms',
					'rows' => $data ? $data->num_rows() : 0
				);
			}
		} catch (Exception $e) {
			$response['error'] = 'Terjadi kesalahan: ' . $e->getMessage();
		}

		echo json_encode($response);
		exit();
	}

	public function cari_data_donor() {
		@header('Content-Type: application/json');

		$response = array(
			'status' => false,
			'data' => array(),
			'msg' => "silakan klik centang pada kolom yang akan digunakan untuk kunci pencarian"
		);

		try {
			$post = $this->input->post();

			if (!empty($post['cb_cari_tgl_reg_donor']) or ! empty($post['cb_cari_no_kartu_donor']) or ! empty($post['cb_cari_nama_donor']) or ! empty($post['cb_cari_alamat_donor']) or ! empty($post['cb_cari_tgl_lahir_donor']) or ! empty($post['cb_cari_no_kantong']) or ! empty($post['cb_cari_barcode_kantong']) or ! empty($post['cb_cari_rhesus']) or ! empty($post['cb_cari_nik'])) {

					// Validasi untuk pencarian berdasarkan tanggal registrasi
					if (!empty($post['cb_cari_tgl_reg_donor'])) {
						if (empty($post['cari_tgl_reg_donor_awal']) || empty($post['cari_tgl_reg_donor_akhir'])) {
							$response['msg'] = 'Untuk pencarian berdasarkan tanggal registrasi, mohon lengkapi kedua tanggal (awal dan akhir).';
							echo json_encode($response);
							return;
						}
					}

				if (!empty($post['cari_no_kartu_donor']) or ! empty($post['cari_nama_donor']) or ! empty($post['cari_alamat_donor']) or ! empty($post['cari_tgl_lahir_donor']) or ! empty($post['cari_no_kantong']) or ! empty($post['cari_barcode_kantong']) or ! empty($post['cari_rhesus'])) {

					$data = $this->trans_reg_donor_model->dbGetDataDonorByParams($post);
					if ($data) {
						$response['data'] = $data->result_array();
						$response['status'] = true;
						$response['msg'] = '';
					} else {
						$response['msg'] = 'tidak ditemukan data yang cocok dengan kriteria pencarian.';
					}
				} else {
					$response['msg'] = 'silakan masukkan kata kunci pencarian.';
				}
			}
		} catch (Exception $e) {
			$response['status'] = false;
			$response['msg'] = 'Terjadi kesalahan: ' . $e->getMessage();
		}

		echo json_encode($response);
		exit();
	}
	public function cari_data_reg_online_donor() {
		// Set JSON header immediately
		@header('Content-Type: application/json');

		$response = array(
			'status' => false,
			'data' => array(),
			'msg' => "silakan klik centang pada kolom yang akan digunakan untuk kunci pencarian"
		);

		try {
			$post = $this->input->post();

			// Check if any search checkbox is checked
			$hasSearchCriteria = false;

			// Validate date range searches - require both start and end dates
			if (!empty($post['cb_cari_tgl_rencana_donor'])) {
				if (!empty($post['cari_tgl_rencana_donor_awal']) && !empty($post['cari_tgl_rencana_donor_akhir'])) {
					$hasSearchCriteria = true;
				}
			}

			if (!empty($post['cb_cari_tgl_req_donor'])) {
				if (!empty($post['cari_tgl_req_donor_awal']) && !empty($post['cari_tgl_req_donor_akhir'])) {
					$hasSearchCriteria = true;
				}
			}

			// Check other search fields
			if (!empty($post['cb_cari_no_kartu_donor_reg_online']) && !empty($post['cari_no_kartu_donor'])) {
				$hasSearchCriteria = true;
			}

			if (!empty($post['cb_cari_nama_donor_reg_online']) && !empty($post['cari_nama_donor'])) {
				$hasSearchCriteria = true;
			}

			if (!empty($post['cb_cari_alamat_donor_reg_online']) && !empty($post['cari_alamat_donor'])) {
				$hasSearchCriteria = true;
			}

			if (!empty($post['cb_cari_tgl_lahir_donor_reg_online']) && !empty($post['cari_tgl_lahir_donor'])) {
				$hasSearchCriteria = true;
			}

			if (!empty($post['cb_cari_kegiatan_online_donor']) && !empty($post['cari_kegiatan_donor'])) {
				$hasSearchCriteria = true;
			}

			if (!empty($post['tr_id_pendonor_online'])) {
				$hasSearchCriteria = true;
			}

			if ($hasSearchCriteria) {
				$data = $this->trans_reg_donor_model->dbGetDataRegOnlineDonorByParams($post);
				if ($data) {
					if ($data->num_rows() > 0) {
						$response['data'] = $data->result_array();
						$response['status'] = true;
						$response['msg'] = '';
					} else {
						$response['msg'] = 'tidak ditemukan data yang cocok dengan kriteria pencarian.';
					}
				} else {
					$response['msg'] = 'tidak ada kriteria pencarian yang valid.';
				}
			} else {
				$response['msg'] = 'silakan masukkan kata kunci pencarian dengan lengkap.';
			}
		} catch (Exception $e) {
			$response["status"] = false;
			$response["msg"] = "Terjadi kesalahan: " . $e->getMessage();
		}

		echo json_encode($response); exit();
	}
	public function get_kegiatan_donor() {
		@header('Content-Type: application/json');

		$response = array(
			'status' => false,
			'data' => array(),
			'msg' => null,
		);

		try {
			$data_kegiatan = $this->trans_reg_donor_model->dbGetDataKegiatanDonor();
			if ($data_kegiatan->num_rows() > 0) {
				$response['data'] = $data_kegiatan->result_array();
				$response['status'] = true;
			} else {
				$response['msg'] = "data kegiaan donor tidak ditemukan (belum ada).";
			}
		} catch (Exception $e) {
			$response['status'] = false;
			$response['msg'] = 'Terjadi kesalahan: ' . $e->getMessage();
		}

		echo json_encode($response);
		exit();
	}

	public function allow_register($no_kartu_donor) {
		$data_donor = $this->trans_reg_donor_model->db_get_donor_by_id_today($no_kartu_donor);

		if ($data_donor->num_rows() > 0) {
			return false;
		} else {
			return true;
		}
	}

	public function check_exist_before_reg() {
		$response = array(
			'status' => false,
			'data' => array(),
			'msg' => 'parameter yang dikirim tidak valid!'
		);
		$post = $this->input->post();

		// Support both camelCase (from AJAX) and snake_case (from form submit)
		$namaDonor = !empty($post['namaDonor']) ? $post['namaDonor'] : (!empty($post['nama_donor']) ? $post['nama_donor'] : '');
		$tanggalLahir = !empty($post['tanggalLahir']) ? $post['tanggalLahir'] : (!empty($post['tanggal_lahir']) ? $post['tanggal_lahir'] : '');

		if (!empty($namaDonor) && !empty($tanggalLahir)) {
			// Normalize parameter names for model
			$post['nama_donor'] = $namaDonor;
			$post['tanggal_lahir'] = $tanggalLahir;

			$data = $this->trans_reg_donor_model->dbGetDataExistBeforeReg($post);

			if ($data->num_rows() > 0) {
				$response['status'] = true;
				$response['data'] = $data->result_array();
				$response['msg'] = 'ditemukan data dengan nama dan tanggal lahir yang (mungkin) sama.';
			} else {
				$response['msg'] = '';
			}
		}

		echo json_encode($response);
	}

    public function uploadfoto() {
		if (!empty($_files['photo']['tmp_name'])) {
			$data_server = get_setting_file_sharing_server('upload_foto_pendonor');
			// $data_server['sfsserv_lokasi_server'] = '10.100.254.70';
			// $data_server['sfsserv_username'] = 'uptd';
			// $data_server['sfsserv_password'] = 'uptd123';
			// $data_server['sfsserv_port'] = '21';
			// $data_server['sfsserv_folder'] = '';

			$file = $_files['photo'];
			$tmp_file = $file['tmp_name'];

			$no_kartu = $_post['text_no_kartu_upload'];
			$no_time = round(microtime(true));
			$file_type = $this->get_file_type($file['name']);

			$file_name = $no_kartu . ' - ' . $no_time . '.' . $file_type;
			$put_file = send_to_ftp($data_server['sfsserv_lokasi_server'], $data_server['sfsserv_username'], $data_server['sfsserv_password'], $data_server['sfsserv_port'], $data_server['sfsserv_folder'], $file_name, $tmp_file, false, false, false);
            if ($put_file['status']) {
                $status_simpan_file = true;
                $response['msg'] = 'simpan ok';
                $response['file_name'] = $file_name;
            } else {
                $response['msg'] = $put_file['message'];
                echo json_encode($response);
                return false;
            }
            echo json_encode($response);
		}
    }

    public function db_update_foto () {
    	$no_kartu = $_post['no_kartu'];
    	$file_name = $_post['file_name'];
    	$update = $this->trans_reg_donor_model->update_foto($no_kartu,$file_name);
    	echo json_encode($update);
    }

    public function get_file_type($nama_file) {
        $file_type = strtolower(substr(strrchr($nama_file, "."), 1));
        return $file_type;
    }

    public function loadfoto () {

		$cache_file = APPPATH . 'cache/default_donor_photo.png';
		$cache_time = 3600; // Cache for 1 hour

		// Serve from cache if exists and fresh
		if (file_exists($cache_file) && (time() - filemtime($cache_file)) < $cache_time) {
			header('Content-Type: image/png');
			header('Cache-Control: public, max-age=3600');
			readfile($cache_file);
			return;
		}

		// Fetch from FTP with HARD 3-second timeout using curl
		try {
			$data_server = get_setting_file_sharing_server('upload_foto_pendonor');
			$ftp_url = 'ftp://' . $data_server['sfsserv_username'] . ':' . $data_server['sfsserv_password'] . '@' . $data_server['sfsserv_lokasi_server'] . '/' . $data_server['sfsserv_folder'] . '/default.png';

			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $ftp_url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_TIMEOUT, 3); // HARD 3 second timeout
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2); // 2 second connect timeout
			
			$file = curl_exec($ch);
			$curl_error = curl_error($ch);
			curl_close($ch);

			if ($file === false || empty($file)) {
				throw new Exception('FTP timeout or failed: ' . $curl_error);
			}

			// Save to cache
			@file_put_contents($cache_file, $file);

			// Serve the file
			header('Content-Type: image/png');
			header('Cache-Control: public, max-age=3600');
			echo $file;

		} catch (Exception $e) {
			// Fallback: serve transparent 1x1 PNG
			header('Content-Type: image/png');
			header('Cache-Control: public, max-age=300');
			echo base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');
		}
    }
    public function loadfoto2 () {
		$data_server = get_setting_file_sharing_server('upload_foto_pendonor');
		$alamat = 'ftp://' . $data_server['sfsserv_username'] . ':' . $data_server['sfsserv_password'] . '@' . $data_server['sfsserv_lokasi_server'] . '/' . $data_server['sfsserv_folder'] . '/';
    	// $alamat = 'ftp://uptd:uptd123@10.100.254.70/';
    	$nama = $_post['namafoto'];
    	if ($nama == null) {
    		$nama = 'default.png';
    	}
    	$foto = $alamat;
    	$foto .= $nama;
    	$file = file_get_contents($foto);
    	$base64 = base64_encode($file);
		//header('content-type: image/png');
		echo $base64;
    }

	public function load_data_history_pendonor_by_id() {
		$response = array(
			'status' => false,
			'data' => array(),
			'msg' => "parameter yang dikirim tidak valid!",
		);
		$post = $this->input->post();
		// echo '<pre>';var_dump($post);echo '</pre>';die();
		if (!empty($post['noKartuDonor'])) {
			$no_kartu = $post['noKartuDonor'];
			$data_history = $this->trans_reg_donor_model->dbGetDataHistoryDonorById($no_kartu);
			if ($data_history->num_rows() > 0) {
				$response['data'] = $data_history->result_array();
			} else {
				$response['msg'] = "data riwayat donor tidak ditemukan (belum ada).";
			}
			$response['status'] = true;
		}
		echo json_encode($response);
	}

	public function check_duplicate_donor() {
		@header('Content-Type: application/json');

		$response = array(
			'status' => false,
			'isDuplicate' => false,
			'data' => array(),
			'msg' => "parameter yang dikirim tidak valid!",
		);

		$post = $this->input->post();

		// Check berdasarkan NIK
		if (!empty($post['nik'])) {
			$nik = $post['nik'];
			$data = $this->trans_reg_donor_model->dbGetDataDonorByNik($nik);
			
			if ($data->num_rows() > 0) {
				$response['status'] = true;
				$response['isDuplicate'] = true;
				$response['data'] = $data->row_array();
				$response['msg'] = "Data pendonor dengan NIK ini sudah terdaftar.";
			} else {
				$response['status'] = true;
				$response['isDuplicate'] = false;
				$response['msg'] = "Data pendonor tidak ditemukan.";
			}
		}
		

		echo json_encode($response);
		exit();
	}

	

}

/*
 * end of file trans_reg_donor.php
 * location: /application/modules/uptd/controllers
 */
