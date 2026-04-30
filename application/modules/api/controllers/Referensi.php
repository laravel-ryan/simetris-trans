<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';

class Referensi extends BD_Controller {
	private $result="";
    public function __construct() {
        parent::__construct();
        $this->auth();
        $model = array('api/referensi_model');
        $this->load->model($model);
    }

	public function get_all_agama_post(){
		$data = $this->referensi_model->get_all_agama();
		$this->response($data->result_array());
	}
	public function getAllStatusPerkawinan_post(){
		$data = $this->referensi_model->getAllStatusPerkawinan();
		$this->response($data->result_array());
	}

	public function get_all_golongandarah_post(){
		$data = $this->referensi_model->get_all_golongandarah();
		$this->response($data->result_array());
	}

	public function getAllPendidikan_post(){
		$data = $this->referensi_model->getAllPendidikan();
		$this->response($data->result_array());
	}

	public function getAllJenisPenilaianKinerja_post(){
		$data = $this->referensi_model->getAllJenisPenilaianKinerja();
		$this->response($data->result_array());
	}

	public function getAllBahasa_post(){
		$data = $this->referensi_model->getAllBahasa();
		$this->response($data->result_array());
	}

	public function getAllNegara_post(){
		$data = $this->referensi_model->getAllNegara();
		$this->response($data->result_array());
	}

	public function get_all_propinsi_post(){
		$data = $this->referensi_model->get_all_propinsi();
		$this->response($data->result_array());
	}

	public function getAllKabupaten_post(){
		$data = $this->referensi_model->getAllKabupaten();
		$this->response($data->result_array());
	}

	public function get_kabupaten_by_propinsi_post(){
		$key = $this->input->post('key');
		$data = $this->referensi_model->get_kabupaten_by_propinsi($key);
		$this->response($data->result_array());
	}

	public function getAllKecamatan_post(){
		$data = $this->referensi_model->getAllKecamatan();
		$this->response($data->result_array());
	}

	// Snake_case endpoint for CI4: referensi/get_kecamatan_by_kabupaten (POST)
	public function get_kecamatan_by_kabupaten_post(){
		$key = $this->input->post('key');
		$data = $this->referensi_model->get_kecamatan_by_kabupaten($key);
		$this->response($data->result_array());
	}

	// Backward-compatible camelCase endpoint
	public function getKecamatanByKabupaten_post(){
		$key = $this->input->post('key');
		$data = $this->referensi_model->getKecamatanByKabupaten($key);
		$this->response($data->result_array());
	}

	public function getPPKRSByKabupaten_post(){
		$key = $this->input->post('key');
		$data = $this->referensi_model->getPPKRSByKabupaten($key);
		$this->response($data->result_array());
	}

	// Snake_case endpoint for CI4: referensi/get_kelurahan_by_kecamatan (POST)
	public function get_kelurahan_by_kecamatan_post(){
		$key = $this->input->post('key');
		$data = $this->referensi_model->get_kelurahan_by_kecamatan($key);
		$this->response($data->result_array());
	}

	// Backward-compatible camelCase endpoint
	public function getKelurahanByKecamatan_post(){
		$key = $this->input->post('key');
		$data = $this->referensi_model->getKelurahanByKecamatan($key);
		$this->response($data->result_array());
	}

	public function loadKecamatanKelurahan_post(){
		 $key = $this->input->post('key');
		$data = $this->referensi_model->loadKecamatanKelurahan($key);
		$this->response($data->row_array());
	}

	public function getAllSuku_post(){
		$data = $this->referensi_model->getAllSuku();
		$this->response($data->result_array());
	}

	public function getPoliklinik_post(){
		$params = $this->input->post(null, TRUE);
		$data = $this->referensi_model->getPoliklinik($params);
		$this->response($data->result_array());
	}

	public function getSmf_post(){
	$response = array();
		$params = $this->input->post(null, TRUE);
		$data = $this->referensi_model->dbGetSmf($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getSubSmf_post(){
	$response = array();
		$params = $this->post();
	
		$data = $this->referensi_model->dbGetSubSmf($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getStatusPegawai_post(){
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetStatusPegawai($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getJenisFasilitasPegawai_post(){
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetJenisFasilitasPegawai($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getBentukRambut_post() {
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetBentukRambut($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getBentukMuka_post() {
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetBentukMuka($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getWarnaKulit_post() {
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetWarnaKulit($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getPerguruanTinggi_post() {
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetPerguruanTinggi($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getHubunganKeluarga_post() {
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetHubunganKeluarga($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getJenisTenagaKerja_post() {
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetJenisTenagaKerja($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getJenisKonsulen_post() {
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetJenisKonsulen($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getSpesialis_post() {
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetSpesialis($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getSatkerTree_post() {
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetSatkerTree($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getJenisJabatanFungsional_post() {
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetJenisJabatanFungsional($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getGolonganPegawai_post() {
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetGolonganPegawai($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getJenisJabatanStruktural_post() {
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetJenisJabatanStruktural($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	public function getCorpGrade_post() {
	$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetCorpGrade($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	public function getRefSubKatInsPeg_post() {
	$response = array();
	$params = $this->post();
	$data = $this->referensi_model->dbGetRefSubKatInsPeg($params);
	if($data->num_rows() > 0) {
		$response = $data->result_array();
	}
	
		$this->response($response);
	}
	
	
	public function getKategoriPenghargaan_post() {
		$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetKategoriPenghargaan($params);
		if($data->num_rows() > 0) {
			$response = $data->result_array();
		}
	
		$this->response($response);
	}
	
	public function getJenisPenghargaan_post() {
		$response = array();
		$params = $this->post();
		$data = $this->referensi_model->dbGetJenisPenghargaan($params);
		if($data->num_rows() > 0) {
			$response = $data->result_array();
		}
	
		$this->response($response);
	}

	/* by Nanda */
	public function getUnitInstalasi_post() {
		$response = array(
			'status' => 1,
			'data' => array(),
			'msg' => ''
		);
		$params = $this->post();
		$data = $this->referensi_model->getUnitInstalasi($params);
		if ($data) {
			$response['data'] = $data;
		} else {
			$response['msg'] = 'Tidak ada data sesuai filter!';
		}
		$this->response($response);
	}

	/* by Nanda */
	public function getRuang_post() {
		$response = array(
			'status' => 1,
			'data' => array(),
			'msg' => ''
		);
		$params = $this->post();
		if (!empty($params['instalasi'])) {
			$params['parent_instalasi'] = $params['instalasi'];
		}
		$data = $this->referensi_model->getRuang($params);
		if ($data) {
			$response['data'] = $data;
		} else {
			$response['msg'] = 'Tidak ada data sesuai filter!';
		}
		$this->response($response);
	}

	/* by hendra untuk https://donordarah.sardjito.co.id/*/
	public function get_all_pekerjaan_post(){
		$data = $this->referensi_model->get_all_pekerjaan();
		$this->response($data->result_array());
	}

	public function get_all_kelompok_donor_darah_post(){
		$data = $this->referensi_model->get_all_kelompok_donor_darah();
		$this->response($data->result_array());
	}

	public function get_all_agenda_donor_darah_post(){
		$data = $this->referensi_model->get_all_agenda_donor_darah();
		$this->response($data->result_array());
	}

    public function getPropinsiKabupatenKecamatan_post() {
        $kel = $this->input->post('key');
        $data = $this->referensi_model->getPropinsiKabupatenKecamatan($kel);
        $this->response($data->row_array());
    }

    public function getJenisTemplateDok_post() {
        $kode = $this->input->post('key');
        $data = $this->referensi_model->getJenisTemplateDok($kode);
        $this->response($data->row_array());
    }

    public function getSemuaJenisTemplateDok_post() {
        $data = $this->referensi_model->getSemuaJenisTemplateDok();
        $this->response($data->result_array());
    }

    public function getFormatTemplateDokByJenis_post() {
        $kode = $this->input->post('key');
        $data = $this->referensi_model->getFormatTemplateDokByJenis($kode);
        $this->response($data->result_array());
    }
    
    public function getPropinsiKabupaten_post() {
        $kel = $this->input->post('key');
        $data = $this->referensi_model->getPropinsiKabupaten($kel);
        $this->response($data->row_array());
    }

    public function getProdukPNO_post() {
        // $kel = $this->input->post('key');
        $data = $this->referensi_model->getProdukPNO();
        $this->response($data->result_array());
    }

    public function getMstProduk_post() {
        $data = $this->referensi_model->getMstProduk();
        $this->response($data->result_array());
    }

    public function dataTindakanWoPenunjang_post() {
    	$post = $this->input->post('inputPoliklinik');
        $data = $this->referensi_model->dataTindakanWoPenunjang($post);
        $this->response($data->result_array());
    }

    public function loadTarifByKode_post() {
    	$post = $this->input->post('key');
        $data = $this->referensi_model->loadTarifByKode($post);
        $this->response($data->row_array());
    }
}
