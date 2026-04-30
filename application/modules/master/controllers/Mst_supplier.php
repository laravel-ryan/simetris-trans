<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');
/* ardhitya was here */
class mst_supplier extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi_helper'));
		$model = array('master/mst_supplier_model');
        $this->load->model($model);
		$this->load->library('form_validation');
		$this->menu['top_menu'] = TRUE;
	
	}

	public function index() {
		$this->menu['active'] = 3;
		$data['user_id'] = $this->session->userdata('userid') ;
		$data['fullname'] = $this->session->userdata('fullname') ;
		$this->render('view_mst_supplier', $data, $this->menu, FALSE);

	}

	public function get_all_supplier(){
		$data = $this->mst_supplier_model->get_all_supplier_data()->result_array();
		echo json_encode($data);
	}

	public function simpan(){
		if(empty($_POST['kode_supplier'])){
			//echo "<pre>"; print_r($_POST); echo "</pre>"; die;
			$data = $this->mst_supplier_model->simpanSupplier($_POST);
		}else{
			$data = $this->mst_supplier_model->update_data($_POST);
		}
		echo $data ;
	}


}