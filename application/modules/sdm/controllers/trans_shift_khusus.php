<?php

/**
 * @author Esa Dwi Suryanta 
 * @global validasi_presensi
 * @since 4/7/2020
 * @return type
 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_shift_khusus extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model(array('sdm/trans_shift_khusus_model',));
		$this->load->helper(array('logbook_helper', 'pelayanan_irj_helper'));
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data = array(
			'mst_shift' => array()
		);
		$db_ref_shift = $this->trans_shift_khusus_model->getRefShift();
		if($db_ref_shift){
			$data['mst_shift'] = $db_ref_shift->result_array();
		}
		$this->render('view_trans_shift_khusus', $data, $this->menu, FALSE);
	}

	public function get_ref_shift() {
		$response = array(
			'incomplete_result' => FALSE,
			'total_count' => 0,
			'items' => array(),
		);
		$get = $this->input->get();
		$response['items'][] = array(
			"id" => $get['nama_shift'],
			"text" => $get['nama_shift'],
			"is_residen" => '',
		);
		$db = $this->trans_shift_khusus_model->getRefShift($get);
		if ($db) {
			foreach ($db->result() as $value) {
				$response['items'][] = array(
					"id" => $value->KODE,
					"text" => $value->NAMA
				);
			}
		}
		echo json_encode($response);
	}

	public function get_pegawai() {
		$response = array(
			'incomplete_result' => FALSE,
			'total_count' => 0,
			'items' => array(),
		);
		$get = $this->input->get();
		$response['items'][] = array(
			"id" => $get['nama_pegawai'],
			"text" => $get['nama_pegawai'],
			"is_residen" => '',
		);
		$db = $this->trans_shift_khusus_model->getPegawai($get);
		if ($db) {
			foreach ($db->result() as $value) {
				$response['items'][] = array(
					"id" => $value->KODE_PEGAWAI,
					"text" => $value->NAMA_PEGAWAI_LKP
				);
			}
		}
		echo json_encode($response);
	}

	public function save_shift(){
		$response = array(
			'sukses' => FALSE,
			'msg' => ''
		);
		$post = $this->input->post();
		$db = $this->trans_shift_khusus_model->saveShift($post);
		if($db){
			$response['msg'] = $db['msg'];
			$response['sukses'] = $db['sukses'];
		}else{
			$response['msg'] = 'Data gagal disimpan/diubah.';
		}
		echo json_encode($response);
	}

	public function get_shift(){
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		$db = $this->trans_shift_khusus_model->getShift($post);
		if($db){
			$response['data'] = $db->result_array();
		}else{
			$response['msg'] = 'Data tidak ditemukan.';
		}
		echo json_encode($response);
	}
}