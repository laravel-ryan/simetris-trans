<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_info_iku_ksm extends MY_Controller {
	private $userSupervisorCuti;
	private $isGroupSupervisorCuti;

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$model = array('sdm/trans_info_iku_ksm_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? TRUE : FALSE;

		$this->render('sdm/view_trans_info_iku_ksm', $data, $this->menu, FALSE);
	}
	

	public function loadDataRiwayatIkuKsm() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!"
		);
		
		$post = $this->input->post();
		if (!empty($post)) {
			$data = $this->trans_info_iku_ksm_model->dbGetDataRiwayatIkuKsm($post);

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
	
	public function simpan() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Tidak ada data untuk disimpan!'
		);
		
		$post = $this->input->post();
		$response = $this->trans_info_iku_ksm_model->dbSimpan($post);

		echo json_encode($response);
	}

}

/*
 * End of file trans_info_iku_ksm.php
 * Location: /application/modules/sdm/controllers
 */