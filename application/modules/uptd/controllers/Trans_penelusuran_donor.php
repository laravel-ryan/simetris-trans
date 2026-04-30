<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_penelusuran_donor extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi'));
		$model = array('uptd/trans_penelusuran_donor_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';

		$this->render('uptd/view_trans_penelusuran_donor', $data, $this->menu, FALSE);
	}

	public function loadDataHistoryPendonorById() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!",
		);
		$post = $this->input->post();

		if (!empty($post['noKartuDonor'])) {
			$noKartu = $post['noKartuDonor'];

			$dataHistory = $this->trans_penelusuran_donor_model->dbGetDataHistoryDonorById($noKartu);
			if ($dataHistory->num_rows() > 0) {
				$response['data'] = $dataHistory->result_array();
			} else {
				$response['msg'] = "Data riwayat donor tidak ditemukan (belum ada).";
			}
			$response['status'] = TRUE;
		}
		
		echo json_encode($response);
	}

}

/*
 * End of file trans_penelusuran_donor.php
 * Location: /application/modules/uptd/controllers
 */