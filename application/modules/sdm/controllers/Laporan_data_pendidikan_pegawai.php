<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_data_pendidikan_pegawai extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$model = array('sdm/laporan_data_pendidikan_pegawai_model', 'sdm/trans_penugasan_pegawai_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? '1' : '0';
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';

		$this->render('sdm/view_laporan_data_pendidikan_pegawai', $data, $this->menu, FALSE);
	}

	public function loadData() {
		$post = $this->input->post();

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if (!empty($post)) {
			$data = $this->laporan_data_pendidikan_pegawai_model->dbGetDataLaporan($post);
			if ($data->num_rows() > 0) {
			$response['status'] = TRUE;
			$response['msg'] = "";
			$response['data'] = $data->result_array();
			} else {
			$response['msg'] = "Tidak ada data untuk ditampilkan.";
			}
		}

		echo json_encode($response);
	}

	function downloadSingleFile() {
		$post = $this->input->post();

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'mainPath' => '',
			'tipeLaporan' => ''
		);

		if (!empty($post['idTrans'])) {

			$post['TPENPEG_ID'] = $post['idTrans'];
			$data = $this->trans_penugasan_pegawai_model->getFileIjazahName($post);
			if($data) {
				$row = $data;
			}

			$ftpVarName = 'upload_ijazah';
			$tipeLaporan = 'ijazah_pegawai';

			$getMilliseconds = round(microtime(TRUE) * 1000);
			$mainPath = !empty($post['mainPath'])? $post['mainPath']: FCPATH . "/tmp_mount/{$getMilliseconds}_{$tipeLaporan}";
			$path = "{$mainPath}/";

			if ($data) {
					$namaFile = $row['TPENPEG_FILE'];

				if (!is_dir($path)) {
					// dir doesn't exist, make it
					mkdir($path, 0777, true);
				}

				if ($namaFile) {

					$mediaData = @getContentFileServer($ftpVarName, $namaFile, 'base64');
					$file = $path . $namaFile;
					

					file_put_contents($file, base64_decode($mediaData));
					$response['status'] = TRUE;
					$response['msg'] = "File berhasil diunduh.";
				} else {
					$response['msg'] = 'Belum ada file yang di<i>upload.<i>';
				}

				$response['mainPath'] = $mainPath;
				$response['tipeLaporan'] = $tipeLaporan;
			} else {
				$response['msg'] = 'Data transaksi tidak ditemukan berdasarkan parameter yang dikirimkan.';
			}
		}

		echo json_encode($response);
	}

	function getZipStrSipDokter() {
		$response = array(
			'status' => TRUE,
			'msg' => "File berhasil diunduh."
		);

		$post = $this->input->post();
		$path = !empty($post['mainPath'])? $post['mainPath']: '';
		
		if(empty($path)) {
			die("empty path! download failed.");
		}

		$this->load->library('zip');
		$expMainPath = explode('/', $path);
		$filename = end($expMainPath) . '.zip';
		$readDir = $this->zip->read_dir($path, FALSE);

		rrmdir($path);
		
		// echo json_encode($response);
		header('Set-Cookie: fileDownload=true; path=/');
		$this->zip->download($filename);
	}

}

/*
 * End of file laporan_data_pendidikan_pegawai.php
 * Location: /application/modules/sdm/controllers
 */