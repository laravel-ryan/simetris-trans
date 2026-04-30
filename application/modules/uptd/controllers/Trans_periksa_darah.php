<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_periksa_darah extends my_controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi', 'pelayanan_irj', 'uptd'));
		$model = array('uptd/trans_reg_donor_model', 'uptd/trans_periksa_darah_model');
		$this->load->model($model);
		$this->menu['top_menu'] = true;
	}

	public function index() {
		// transaksi dipecah menjadi 2: pemeriksaan darah dan pemeriksaan dokter
		// dengan beberapa fungsi masih tetap menggunakan fungsi dari controller ini
		// redirect ke pemeriksaan darah
		redirect('uptd/trans_pemeriksaan_darah/');

		$data['username'] = $this->session->userdata('username');
		$data['login_as_super_admin'] = $this->session->userdata('isadmin') ? '1' : '0';

		$this->render('uptd/view_trans_periksa_darah', $data, $this->menu, false);
	}

	public function simpan() {
		$response = array(
			'status' => false,
			'data' => array(),
			'msg' => 'data yang dikirim tidak valid!',
		);

		$post = $this->input->post();

		if (!empty($post['hidden_no_kartu_donor_periksa_darah']) && !empty($post['hidden_tr_id_periksa_darah']) && !empty($post['aksi'])) {

			$arr_params_get_data_periksa = array(
				'tr_id_periksa_darah' => $post['hidden_tr_id_periksa_darah']
			);

			$data_donor = $this->trans_periksa_darah_model->db_get_data_pendonor_periksa_darah_by_id($arr_params_get_data_periksa);

			if ($data_donor->num_rows() > 0) {

				$simpan_periksa_darah = $this->trans_periksa_darah_model->db_simpan_periksa_darah($post);

				if ($simpan_periksa_darah) {
					// get updated data
					$data_donor = $this->trans_periksa_darah_model->db_get_data_pendonor_periksa_darah_by_id($arr_params_get_data_periksa);

					$response['data'] = $data_donor->row_array();
					$response['status'] = true;

					if ($post['aksi'] == 'create') {
						$response['msg'] = 'data pemeriksaan darah berhasil disimpan.';
					} else if ($post['aksi'] == 'update') {
						$response['msg'] = 'data pemeriksaan darah berhasil diubah.';
					}
				} else {
					$response['msg'] = 'terjadi kesalahan saat proses simpan. data pemeriksaan darah belum disimpan.';
				}
			}
		}

		echo json_encode($response);
	}

	function cari_data_kunjungan_donor() {
		$response = array(
			'status' => false,
			'data' => array(),
			'msg' => "silakan klik centang pada kolom yang akan digunakan untuk kunci pencarian"
		);

		$post = $this->input->post();

		// Check if any search checkbox is checked and validate criteria
		$hasSearchCriteria = false;
		$param = [];

		// Validate date range search - require both start and end dates
		if (!empty($post['cb_cari_tgl_reg_donor'])) {
			if (!empty($post['tgl_awal']) && !empty($post['tgl_akhir'])) {
				$param['tgl_awal'] = $post['tgl_awal'];
				$param['tgl_akhir'] = $post['tgl_akhir'];
				$hasSearchCriteria = true;
			}
		}

		// Check other search fields
		if (!empty($post['cb_cari_no_kartu_donor']) && !empty($post['cari_no_kartu_donor'])) {
			$param['cari_no_kartu_donor'] = $post['cari_no_kartu_donor'];
			$hasSearchCriteria = true;
		}

		if (!empty($post['cb_cari_nama_donor']) && !empty($post['cari_nama_donor'])) {
			$param['cari_nama_donor'] = $post['cari_nama_donor'];
			$hasSearchCriteria = true;
		}

		if (!empty($post['cb_cari_alamat_donor']) && !empty($post['cari_alamat_donor'])) {
			$param['cari_alamat_donor'] = $post['cari_alamat_donor'];
			$hasSearchCriteria = true;
		}

		if (!empty($post['cb_cari_tgl_lahir_donor']) && !empty($post['cari_tgl_lahir_donor'])) {
			$param['cari_tgl_lahir_donor'] = $post['cari_tgl_lahir_donor'];
			$hasSearchCriteria = true;
		}

		if (!empty($post['cb_cari_rhesus']) && !empty($post['cari_rhesus'])) {
			$param['cari_rhesus'] = $post['cari_rhesus'];
			$hasSearchCriteria = true;
		}

		if ($hasSearchCriteria) {
			$data = $this->trans_reg_donor_model->dbGetListDataDonorByParams($param);

			if ($data && $data->num_rows() > 0) {
				$response['data'] = $data->result_array();
				$response['status'] = true;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'tidak ditemukan data kunjungan yang cocok dengan kriteria pencarian.';
			}
		} else {
			$response['msg'] = 'silakan masukkan kata kunci pencarian dengan lengkap.';
		}

		echo json_encode($response);
	}

	public function load_data_pendonor_periksa_darah_by_id() {
		$response = array(
			'status' => false,
			'kunjungan_ulang' => false,
			'data' => array(),
			'msg' => "parameter yang dikirim tidak valid!",
		);
		$post = $this->input->post();

		if (!empty($post['tr_id_periksa_darah'])) {
			$arr_params_periksa_darah = array('tr_id_periksa_darah' => $post['tr_id_periksa_darah']);

			$data = $this->trans_periksa_darah_model->db_get_data_pendonor_periksa_darah_by_id($arr_params_periksa_darah);

			if ($data->num_rows() > 0) {
				$response['status'] = true;
				$response['kunjungan_ulang'] = true;
				$response['data'] = $data->row();
				$response['msg'] = '';
			} else {
				$response['status'] = true;
				$response['kunjungan_ulang'] = false;
				$response['msg'] = "data pendonor tidak ditemukan. apakah akan meregistrasikan data baru?";
			}
		}

		echo json_encode($response);
	}

	public function set_default_val() {
		$posts = $this->input->post();

		$default_kdd = '';
		if (isset($posts['kelompok_donor_darah_default'])) {
			$default_kdd = $posts['kelompok_donor_darah_default'];
		}

		$sess_def = array(
			'default_kdd' => $default_kdd,
		);
		$this->session->set_userdata($sess_def);

		return true;
	}
	
	public function edit_allowed() {
		$response = array(
			"sudah_aftap" => false,
		);

		$post = $this->input->post();
		if (!empty($post['hidden_tr_id_periksa_darah'])) {

			$response = $this->trans_periksa_darah_model->db_is_edit_allowed($post);
		}

		echo json_encode($response);		
	}

}

/*
 * End of file trans_periksa_darah.php
 * Location: /application/modules/uptd/controllers
 */