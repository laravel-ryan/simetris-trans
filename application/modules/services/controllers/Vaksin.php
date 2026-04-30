<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Vaksin extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$model = array('services/vaksin_model');
		$this->load->model($model);
	}

	public function index(){
		echo 1000;die;
	}

	public function getRefVaksin(){
		$datapost['pemilih'] = $_POST['pemilih'];
		$data = $this->vaksin_model->getRefVaksin($datapost);
		if($data->num_rows()){
			echo json_encode($data->result_array());
		}
	}
	
	public function simpan(){

		$datapost['TVCP_ID'] = !empty($_POST['TVCP_ID'])?$_POST['TVCP_ID']:'';
		$datapost['MST_PEGAWAI_MPG_KODE'] = !empty($_POST['MST_PEGAWAI_MPG_KODE'])?$_POST['MST_PEGAWAI_MPG_KODE']:'';
		$datapost['REF_JNS_VAKSIN_COV_RJVC_KODE'] = !empty($_POST['REF_JNS_VAKSIN_COV_RJVC_KODE'])?$_POST['REF_JNS_VAKSIN_COV_RJVC_KODE']:'';
		$datapost['TVCP_STATUS_VAKSIN_1'] = !empty($_POST['TVCP_STATUS_VAKSIN_1'])?$_POST['TVCP_STATUS_VAKSIN_1']:'';
		$datapost['TVCP_TGL_VAKSIN_1'] = !empty($_POST['TVCP_TGL_VAKSIN_1'])?$_POST['TVCP_TGL_VAKSIN_1']:'';
		$datapost['TVCP_STATUS_VAKSIN_2'] = !empty($_POST['TVCP_STATUS_VAKSIN_2'])?$_POST['TVCP_STATUS_VAKSIN_2']:'';
		$datapost['TVCP_TGL_VAKSIN_2'] = !empty($_POST['TVCP_TGL_VAKSIN_2'])?$_POST['TVCP_TGL_VAKSIN_2']:'';
		$datapost['TVCP_ALASAN_1'] = !empty($_POST['TVCP_ALASAN_1'])?$_POST['TVCP_ALASAN_1']:'';
		$datapost['TVCP_ALASAN_2'] = !empty($_POST['TVCP_ALASAN_2'])?$_POST['TVCP_ALASAN_2']:'';
		$datapost['TVCP_INSERTDATE'] = !empty($_POST['TVCP_INSERTDATE'])?$_POST['TVCP_INSERTDATE']:'';
		$datapost['TVCP_USERINSERT'] = !empty($_POST['TVCP_USERINSERT'])?$_POST['TVCP_USERINSERT']:'';
		$datapost['TVCP_LASTUPDATE'] = !empty($_POST['TVCP_LASTUPDATE'])?$_POST['TVCP_LASTUPDATE']:'';
		$datapost['TVCP_USERUPDATE'] = !empty($_POST['TVCP_USERUPDATE'])?$_POST['TVCP_USERUPDATE']:'';

		$success = 0;
		$success = $this->vaksin_model->simpan($datapost);
		echo $success;
	}

	public function getDataVaksin(){
		$datapost['MST_PEGAWAI_MPG_KODE'] = !empty($_POST['MST_PEGAWAI_MPG_KODE'])?$_POST['MST_PEGAWAI_MPG_KODE']:'';
		$data = $this->vaksin_model->getDataVaksin($datapost);
		if($data->num_rows()){
			echo json_encode($data->row());
		}
	}

}