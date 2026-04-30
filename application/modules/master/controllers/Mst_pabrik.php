<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');
/* ardhitya was here */
class mst_pabrik extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi_helper'));
		$model = array('master/mst_pabrik_model');
		$this->load->model($model);
		$this->load->library('form_validation');
		$this->menu['top_menu'] = TRUE;

	}

	public function index() {
		$this->menu['active'] = 3;
		$data['user_id'] = $this->session->userdata('userid') ;
		$data['fullname'] = $this->session->userdata('fullname') ;
		$this->render('mst_pabrik', $data, $this->menu, FALSE);

	}

	public function get_all_pabrik(){
		$args['filter'] = !empty($this->input->post("filter"))?$this->input->post("filter"):'';
		$data = $this->mst_pabrik_model->get_all_pabrik_data($args)->result_array();
		echo json_encode($data);
	}

	public function save_pabrik(){
		$response  = array(
			"status"=>0,
			"msg"=>""
		);
		if($_POST['status']=="tambah"){
			$where = array("MPBRK_KODE"=> strtoupper($_POST['kode_pabrik']));
			$is_exist = $this->mst_pabrik_model->get_data_pabrik_where($where);
			if($is_exist->num_rows()){
				$response  = array(
					"status"=>0,
					"msg"=>"Kode master telah digunakan, silakan ganti kode dan simpan ulang."
				);
			}else{
				$data = $this->mst_pabrik_model->simpan_data($_POST);
			}
		}else{
			$data = $this->mst_pabrik_model->update_data($_POST);
		}

		if(!empty($data)){
			$response  = array(
				"status"=>1,
				"msg"=>"Data master berhasil disimpan. Terima kasih!"
			);
		}
		echo json_encode($response);
	}


}