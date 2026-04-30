<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Polling extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$model = array('services/polling_model');
		$this->load->model($model);
	}

	public function index(){
		echo 1000;die;
	}

	public function getDataPoling(){
		$datapost['pemilih'] = $_POST['pemilih'];
		$data = $this->polling_model->getDataPoling($datapost);
		if($data->num_rows()){
			echo json_encode($data->result_array());
		}
	}

	public function getPilihanPoling(){

		$params['MEPOL_ID'] = $_POST['MEPOL_ID'];
		$params['keyword'] = $_POST['keyword'];
		$params['tipe_pegawai'] = $_POST['tipe_pegawai'];


		$result = $this->polling_model->getPegawai($params);
		// echo "<pre>"; print_r($result->result_array()); echo "</pre>"; die;

		
		foreach ($result->result_array() as $key => $value) {
			$data[] = array(
				"value" => $value['VALUE'],
				"name" => $value['NAME']
			);
		}

		echo json_encode($data);
		
	}	
	

	public function simpan(){
		$datapost['DMEPOL_ID'] = $_POST['DMEPOL_ID'];
		$datapost['pilihan'] = $_POST['pilihan'];
		$datapost['pemilih'] = $_POST['pemilih'];
		$datapost['REF_PERTANYAAN_POL_RPPOL_KODE'] = $_POST['REF_PERTANYAAN_POL_RPPOL_KODE'];
		$success = 0;
		$success = $this->polling_model->simpan($datapost);
		echo $success;
	}

	public function getResult(){
		$datapost['REF_PERTANYAAN_POL_RPPOL_KODE'] = $_POST['REF_PERTANYAAN_POL_RPPOL_KODE'];
		$result = $this->polling_model->getResult($datapost);
		echo json_encode($result->result_array());
	}

	public function getJumlahVoter(){
		$result = $this->polling_model->jumlahVoter();
		echo json_encode($result->num_rows());
	}

	

}