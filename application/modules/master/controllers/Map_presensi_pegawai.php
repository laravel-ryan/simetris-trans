<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Map_presensi_pegawai
 *
 * @author arbudt
 */
class Map_presensi_pegawai extends MY_Controller {

	//put your code here
	var $modulId = '100074';

	//put your code here
	function __construct() {
		parent::__construct();
		$this->load->library('form_validation');
		$model = array('master/map_presensi_pegawai_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	function index() {
		$this->menu['active'] = 3;
		$data = array();
		$data['previllage'] = privilages(array('modul_id' => $this->modulId));
		$this->render('view_map_presensi_pegawai', $data, $this->menu, FALSE);
	}

	public function load_data() {
		$data = $this->map_presensi_pegawai_model->dataMappingByParams();
		$message = "";
		if(empty($data)){
			$message = "Tidak ada data";
		}
		$result = array(
			'data' => $data,
			'message' => $message
		);
		echo json_encode($result);
	}

	public function load_mesin_presensi() {
		$data = array();
		if (!empty($_GET['q'])) {
			$key = $_GET['q'];
			$result = $this->map_presensi_pegawai_model->dataMesinPresensi($key);
			if ($result != NULL) {
				foreach ($result as $row) {
					$data[] = array(
						"id" => $row->KODE,
						"text" => $row->TEXT,
						"kode" => $row->KODE
					);
				}
			} else {
				$data[] = array("id" => $key, "text" => $key);
			}
		} else {
			$data[] = array("id" => '', "text" => 'ketik minimal 3 karakter');
		}
		echo json_encode($data);
	}

	public function load_pegawai() {
		$data = array();
		if (!empty($_GET['q'])) {
			$key = $_GET['q'];
			$result = $this->map_presensi_pegawai_model->dataPegawai($key);
			if ($result != NULL) {
				foreach ($result as $row) {
					$data[] = array(
						"id" => $row->KODE,
						"text" => $row->TEXT,
						"kode" => $row->KODE
					);
				}
			} else {
				$data[] = array("id" => $key, "text" => $key);
			}
		} else {
			$data[] = array("id" => '', "text" => 'ketik minimal 3 karakter');
		}
		echo json_encode($data);
	}

	public function load_unit() {
		$data = array();
		if (!empty($_GET['q'])) {
			$key = $_GET['q'];
			$result = $this->map_presensi_pegawai_model->dataUnit($key);
			if ($result != NULL) {
				foreach ($result as $row) {
					$data[] = array(
						"id" => $row->KODE,
						"text" => $row->TEXT,
						"kode" => $row->KODE
					);
				}
			} else {
				$data[] = array("id" => $key, "text" => $key);
			}
		} else {
			$data[] = array("id" => '', "text" => 'ketik minimal 3 karakter');
		}
		echo json_encode($data);
	}

	public function load_instalasi() {
		$data = array();
		if (!empty($_GET['q'])) {
			$key = $_GET['q'];
			$result = $this->map_presensi_pegawai_model->dataInstalasi($key);
			if ($result != NULL) {
				foreach ($result as $row) {
					$data[] = array(
						"id" => $row->KODE,
						"text" => $row->TEXT,
						"kode" => $row->KODE
					);
				}
			} else {
				$data[] = array("id" => $key, "text" => $key);
			}
		} else {
			$data[] = array("id" => '', "text" => 'ketik minimal 3 karakter');
		}
		echo json_encode($data);
	}

	public function save_mapping() {
		$result = array(
			'status' => 0,
			'id' => NULL,
			'message' => NULL
		);
		if (!empty($_POST['inputMesinPresensi'])) {
			$userId = $this->session->userdata('userid');
			$idMapping = $this->input->post('inputIdMapping');
			$isAktif = $this->input->post('inputStatusAktif');

			$mesin = $this->input->post('inputMesinPresensi');
			$pegawai = $this->input->post('inputPegawai');
			$unit = $this->input->post('inputUnit');
			$instalasi = $this->input->post('inputInstalasi');

			if(!empty($pegawai) || !empty($unit) || !empty($instalasi)){
				$newMapping = array(
					'MPPKA_ID' => $idMapping,
					'MST_PEGAWAI_MPG_KODE' => $pegawai,
					'MST_PEG_RESIDENT_MPRES_KODE' => NULL,
					'REF_MSN_PRESENSI_RMPRE_KODE' => $mesin,
					'MST_UNIT_MSU_KODE' => $unit,
					'MST_UNIT_INSTALASI_MINS_KODE' => $instalasi,
					'MPPKA_ISAKTIF' => !empty($isAktif)?1:0,
					'MPPKA_USERINSERT' => $userId,
					'MPPKA_USERUPDATE' => $userId
				);
				$map = $this->map_presensi_pegawai_model->dataMappingByParams($newMapping, $idMapping);
				if(empty($map)){
					$proses = $this->map_presensi_pegawai_model->saveMapping($newMapping);
					if ($proses['status'] == 1) {
						$result['status'] = 1;
						$result['id'] = $proses['id'];
						$result['message'] = !empty($proses['message']) ? $proses['message'] : 'Proses Berhasil';
					} else {
						$result['status'] = 0;
						$result['message'] = !empty($proses['message']) ? $proses['message'] : 'Proses Gagal';
					}
				}else{
					$result['status'] = 0;
					$result['message'] = 'Mapping sudah ada';
				}
			}else{
				$result['status'] = 0;
				$result['message'] = 'Isikan peruntukan maping (pegawi / unit / instalasi)';
			}
		} else {
			$result['message'] = 'Mohon isikan mesin presensi';
		}
		echo json_encode($result);
	}

}
