<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_pemeriksaan_darah extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi', 'pelayanan_irj', 'uptd'));
		$model = array('uptd/trans_reg_donor_model', 'uptd/trans_pemeriksaan_darah_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
		$data['namapegawai'] = $this->trans_reg_donor_model->dbGetNamaPegawai();
		$this->render('uptd/view_trans_pemeriksaan_darah', $data, $this->menu, FALSE);
	}

	public function simpan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Data yang dikirim tidak valid!',
		);
		$post = $this->input->post();
		if (!empty($post['hiddenNoKartuDonorPeriksaDarah']) && !empty($post['hiddenTrIdPeriksaDarah']) && !empty($post['aksi'])) {

			$arrParamsGetDataPeriksa = array(
				'trIdPeriksaDarah' => $post['hiddenTrIdPeriksaDarah']
			);

			$dataDonor = $this->trans_pemeriksaan_darah_model->dbGetDataPendonorPeriksaDarahById($arrParamsGetDataPeriksa);

			if (!empty($post['rhesus']) && !empty($post['hb']) && !empty($post['golonganDarahPeriksa']) && !empty($post['selectPegawai'])) {
				if ($dataDonor->num_rows() > 0) {
					$simpanPeriksaDarah = $this->trans_pemeriksaan_darah_model->dbSimpanPeriksaDarah($post);
					if ($simpanPeriksaDarah) {
						// get updated data
						$dataDonor = $this->trans_pemeriksaan_darah_model->dbGetDataPendonorPeriksaDarahById($arrParamsGetDataPeriksa);
						$response['data'] = $dataDonor->row_array();
						$response['status'] = TRUE;
						if ($post['aksi'] == 'create') {
							$response['msg'] = 'Data pemeriksaan darah berhasil disimpan.';
						} else if ($post['aksi'] == 'update') {
							$response['msg'] = 'Data pemeriksaan darah berhasil diubah.';
						}
					} else {
						$response['msg'] = 'Terjadi kesalahan saat proses simpan. Data pemeriksaan darah belum disimpan.';
					}
				}
			} else if(empty($post['selectPegawai'])) {
				$response['msg'] = 'Nama Petugas belum dipilih. Data pemeriksaan darah belum disimpan.';
			} else if(empty($post['rhesus'])) {
				$response['msg'] = 'Rhesus belum diisi. Data pemeriksaan darah belum disimpan.';
			} else if(empty($post['beratBadan'])) {
				$response['msg'] = 'Berat badan belum diisi. Data pemeriksaan darah belum disimpan.';
			} else if(empty($post['tinggiBadan'])) {
				$response['msg'] = 'Tinggi badan belum diisi. Data pemeriksaan darah belum disimpan.';
			} else if(empty($post['hb'])) {
				$response['msg'] = 'HB belum diisi. Data pemeriksaan darah belum disimpan.';
			} else if(empty($post['golonganDarahPeriksa'])) {
				$response['msg'] = 'Golongan darah belum diisi. Data pemeriksaan darah belum disimpan.';
			} else {
				$response['msg'] = 'Nama Petugas, Golongan Darah, Rhesus dan HB belum diisi. Data pemeriksaan darah belum disimpan.';
			}
		}
		echo json_encode($response);
	}

	function cariDataKunjunganDonor() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Silakan klik centang pada kolom yang akan digunakan untuk kunci pencarian"
		);

		$post = $this->input->post();

		if (!empty($post['cbCariTglRegDonor']) OR ! empty($post['cbCariNoKartuDonor']) OR ! empty($post['cbCariNamaDonor']) OR ! empty($post['cbCariAlamatDonor']) OR ! empty($post['cbCariTglLahirDonor']) OR ! empty($post['cbCariTglRegDonor'])) {

			if (!empty($post['cariNoKartuDonor']) OR ! empty($post['cariNamaDonor']) OR ! empty($post['cariAlamatDonor']) OR ! empty($post['cariTglLahirDonor']) OR ( !empty($post['tglAwal']) && !empty($post['tglAkhir']))) {
				$map = [
				    'cariNoKartuDonor' => 'cari_no_kartu_donor',
				    'cariNamaDonor'    => 'cari_nama_donor',
				    'cariAlamatDonor'  => 'cari_alamat_donor',
				    'cariTglLahirDonor'=> 'cari_tgl_lahir_donor',
				    'tglAwal'          => 'tgl_awal',
				    'tglAkhir'         => 'tgl_akhir',
				];

				$param = [];
				foreach ($map as $postKey => $paramKey) {
				    if (!empty($post[$postKey])) {
				        $param[$paramKey] = $post[$postKey];
				    }
				}
				
				$data = $this->trans_reg_donor_model->db_get_list_data_donor_by_params($param);

				if ($data->num_rows() > 0) {
					$response['data'] = $data->result_array();
					$response['status'] = TRUE;
					$response['msg'] = '';
				} else {
					$response['msg'] = 'Tidak ditemukan data kunjungan yang cocok dengan kriteria pencarian.';
				}
			} else {
				$response['msg'] = 'Silakan masukkan kata kunci pencarian.';
			}
		}

		echo json_encode($response);
	}

	public function loadDataPendonorPeriksaDarahById() {
		$response = array(
			'status' => FALSE,
			'kunjunganUlang' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!",
		);
		$post = $this->input->post();

		if (!empty($post['trIdPeriksaDarah'])) {
			$arrParamsPeriksaDarah = array(
				'trIdPeriksaDarah' => $post['trIdPeriksaDarah'],
				'noKartuDonor' => isset($post['noKartuDonor']) ? $post['noKartuDonor'] : ''
			);

			$data = $this->trans_pemeriksaan_darah_model->dbGetDataPendonorPeriksaDarahById($arrParamsPeriksaDarah);

			if ($data->num_rows() > 0) {
				$response['status'] = TRUE;
				$response['kunjunganUlang'] = TRUE;
				$response['data'] = $data->row();
				$response['msg'] = '';
			} else {
				$response['status'] = TRUE;
				$response['kunjunganUlang'] = FALSE;
				$response['msg'] = "Data pendonor tidak ditemukan. Apakah akan meregistrasikan data baru?";
			}
		}

		echo json_encode($response);
	}

	public function setDefaultVal() {
		$posts = $this->input->post();

		$defaultKdd = '';
		if (isset($posts['kelompokDonorDarahDefault'])) {
			$defaultKdd = $posts['kelompokDonorDarahDefault'];
		}

		$defaultReagensiaGoldar = '';
		if (isset($posts['reagensiaGolonganDarahDefault'])) {
			$defaultReagensiaGoldar = $posts['reagensiaGolonganDarahDefault'];
		}
		$defaultTanggalReagensiaGoldar = '';
		if (isset($posts['tanggalReagensiaGolonganDarahDefault'])) {
			$defaultTanggalReagensiaGoldar = $posts['tanggalReagensiaGolonganDarahDefault'];
		}

		$defaultReagensiaRhesus = '';
		if (isset($posts['reagensiaRhesusDefault'])) {
			$defaultReagensiaRhesus = $posts['reagensiaRhesusDefault'];
		}
		$defaultTanggalReagensiaRhesus = '';
		if (isset($posts['tanggalReagensiaRhesusDefault'])) {
			$defaultTanggalReagensiaRhesus = $posts['tanggalReagensiaRhesusDefault'];
		}

		$sessDef = array(
			'defaultKdd' => $defaultKdd,
			'defaultReagensiaGoldar' => $defaultReagensiaGoldar,
			'defaultTanggalReagensiaGoldar' => $defaultTanggalReagensiaGoldar,
			'defaultReagensiaRhesus' => $defaultReagensiaRhesus,
			'defaultTanggalReagensiaRhesus' => $defaultTanggalReagensiaRhesus,
		);
		$this->session->set_userdata($sessDef);

		return TRUE;
	}
	
	public function editAllowed() {
		$response = array(
			"status" => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'

		);

		$post = $this->input->post();
		if (!empty($post['hiddenTrIdPeriksaDarah'])) {

			$result = $this->trans_pemeriksaan_darah_model->dbIsEditAllowed($post);
			if($result['sudahAftap']) {
				$response['status'] = FALSE;
				$response['msg'] = "Kantong darah sudah masuk transaksi aftap. Data tidak dapat diubah.";
			} else {
				$response['status'] = TRUE;
				$response['msg'] = "";
			}
		}

		echo json_encode($response);
	}
}

/*
 * End of file trans_pemeriksaan_darah.php
 * Location: /application/modules/uptd/controllers
 */