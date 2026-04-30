<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Setting_atasan_langsung_cuti extends MY_Controller {
	private $userSupervisorCuti;
	private $isGroupSupervisorCuti;

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$model = array('sdm/setting_atasan_langsung_cuti_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data = array();
		$this->render('sdm/view_setting_atasan_langsung_cuti', $data, $this->menu, FALSE);
	}

	public function listKaSatker() {
		$response = array(
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid!'
		);
		$post = $this->input->post();

		if (!empty($post['q'])) {
			$response = $this->setting_atasan_langsung_cuti_model->dbGetListKaSatker($post);
		}

		echo json_encode($response);
	}

	public function listSatker() {
		$post = $this->input->post();
		$response = $this->setting_atasan_langsung_cuti_model->dbGetListSatker($post);

		echo json_encode($response);
	}

	public function simpan() {
		$post = $this->input->post();
		$response = $this->setting_atasan_langsung_cuti_model->dbSimpanKaSatkerCuti($post);

		echo json_encode($response);
	}
}

/*
 * End of file setting_atasan_langsung_cuti.php
 * Location: /application/modules/sdm/controllers
 */