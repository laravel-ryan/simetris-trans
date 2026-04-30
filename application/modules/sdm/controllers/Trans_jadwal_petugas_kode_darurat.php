<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_jadwal_petugas_kode_darurat extends MY_Controller{
	public function __construct() {
		parent::__construct();
		$this->load->model(array('sdm/trans_jadwal_petugas_kode_darurat_model'));
		$this->menu['top_menu'] = TRUE;
		$this->menu['title'] = 'TRANS JADWAL PETUGAS KODE DARURAT';
	}

	public function index() {
		$data['menu'] = $this->menu;
		// $data['option_unit'] = $this->get_option_unit();
		$data['arr_unit'] = $this->trans_jadwal_petugas_kode_darurat_model->get_unit();
		$data['arr_kode_darurat'] = $this->trans_jadwal_petugas_kode_darurat_model->get_kode_darurat();
		$this->render('sdm/view_trans_jadwal_petugas_kode_darurat', $data, $this->menu, FALSE);
	}

	/* function get_option_unit() {
		$data = $this->trans_jadwal_petugas_kode_darurat_model->get_unit();
		$string_option = '<option value="">- SEMUA -</option>';
		foreach ($data as $row) {
			$string_option .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_option;
	} */

	public function get_ruang() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Paramter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['unit'])) {
			echo json_encode($response);
			return FALSE;
		}
		$data_ruang = $this->trans_jadwal_petugas_kode_darurat_model->get_ruang($post);
		if (!empty($data_ruang)) {
			$response['status'] = TRUE;
			$response['data'] = $data_ruang;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan ruangan.';
		}
		echo json_encode($response);
	}

	public function get_pegawai() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Paramter tidak valid.'
		);
		$get = $this->input->get();
		if (empty($get['kode_pegawai'])) {
			echo json_encode($response['data']);
			return FALSE;
		}
		if (empty($get['kode_unit'])) {
			echo json_encode($response['data']);
			return FALSE;
		}
		$data_pegawai = $this->trans_jadwal_petugas_kode_darurat_model->get_pegawai($get);
		if (!empty($data_pegawai)) {
			$response['status'] = TRUE;
			$response['data'] = $data_pegawai;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan ruangan.';
		}
		echo json_encode($response['data']);
	}

	public function simpan_jadwal() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['kode_unit'])) {
			$response['msg'] = 'Unit tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['tabel_ruang'])) {
			$response['msg'] = 'Ruangan tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['kode_ruang'])) {
			$response['msg'] = 'Ruangan tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$msr = '';
		$msrrs = '';
		if ($post['tabel_ruang'] == 'msr') {
			$msr = $post['kode_ruang'];
		} else if ($post['tabel_ruang'] == 'msrrs') {
			$msrrs = $post['kode_ruang'];
		}
		if (empty($msr) AND empty($msrrs)) {
			$response['msg'] = 'Ruangan tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['data'])) {
			$response['msg'] = 'Data Jadwal tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$simpan = $this->trans_jadwal_petugas_kode_darurat_model->simpan_jadwal($post);
		if ($simpan) {
			$response['status'] = TRUE;
			$response['msg'] = 'Berhasil simpan jadwal.';
		} else {
			$response['msg'] = 'Gagal simpan database.';
		}
		echo json_encode($response);
	}

	public function get_jadwal() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['kode_unit'])) {
			$response['msg'] = 'Unit tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['tabel_ruang'])) {
			$response['msg'] = 'Ruangan tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['kode_ruang'])) {
			$response['msg'] = 'Ruangan tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$msr = '';
		$msrrs = '';
		if ($post['tabel_ruang'] == 'msr') {
			$msr = $post['kode_ruang'];
		} else if ($post['tabel_ruang'] == 'msrrs') {
			$msrrs = $post['kode_ruang'];
		}
		if (empty($msr) AND empty($msrrs)) {
			$response['msg'] = 'Ruangan tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$data_jadwal = $this->trans_jadwal_petugas_kode_darurat_model->get_jadwal($post);
		if (!empty($data_jadwal)) {
			$result = array();
			foreach ($data_jadwal as $index => $jadwal) {
				$result[$jadwal['tanggal']]['tanggal'] = $jadwal['tanggal'];
				$result[$jadwal['tanggal']]['arr_jadwal'][] = $jadwal;
			}
			$response['status'] = TRUE;
			$response['data'] = $result;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data jadwal.';
		}
		echo json_encode($response);
	}

	public function cek_shift_pegawai() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['tanggal'])) {
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['kode_pegawai'])) {
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['jam_awal'])) {
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['jam_akhir'])) {
			echo json_encode($response);
			return FALSE;
		}
		$response['status'] = TRUE;
		$response['msg'] = '';
		$data_shift = $this->trans_jadwal_petugas_kode_darurat_model->get_shift($post);
		if (empty($data_shift)) {
			$response['status'] = FALSE;
			$response['msg'] = 'Shift Petugas yang dipilih tidak ditemukan pada tanggal <b>' . $post['tanggal'] . '</b>';
		}
		if (!empty($data_shift['is_libur_nasional']) AND !empty($data_shift['shif_is_libur_nasional'])) {
			$response['status'] = FALSE;
			$response['msg'] = 'Petugas yang dipilih tidak masuk pada Libur Nasional.';
		}
		if (!empty($data_shift['is_cuti_bersama']) AND !empty($data_shift['shif_is_cuti_bersama'])) {
			$response['status'] = FALSE;
			$response['msg'] = 'Petugas yang dipilih tidak masuk pada Cuti Bersama.';
		}
		if ($post['jam_awal'] < $data_shift['shif_jam_mulai']) {
			$response['status'] = FALSE;
			$response['msg'] = 'Waktu mulai tidak boleh <b>lebih awal</b> dari waktu mulai shift.';
		}
		if ($post['jam_akhir'] > $data_shift['shif_jam_selesai']) {
			$response['status'] = FALSE;
			$response['msg'] = 'Waktu selesai tidak boleh <b>lebih</b> dari waktu selesai shift.';
		}
		echo json_encode($response);
	}
}