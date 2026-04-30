<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Ref_kat_kewenangan_profesi extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper')); 
		$model = array('menu_model', 'sdm/ref_kat_kewenangan_profesi_model');
		$this->load->model($model);
		$this->current_model = $this->ref_kat_kewenangan_profesi_model;
		$this->menu['top_menu'] = TRUE;
		$this->menu['bootstrap3'] = TRUE;
		$this->menu['bootstrap3_simplex'] = TRUE;
		$this->user = $this->session->userdata('userid') ;
	}
	function index(){
		$data=array();
		$this->render('view_ref_kat_kewenangan_profesi', $data, $this->menu, FALSE);
	}
	public function listParentKategoriKewenangan()
	{
		$q = $this->input->post('q');
		$idKategoriKewenangan = $this->input->post('idKategoriKewenangan');
		
		$kategori_kewenangan = $this->current_model->listParentKategoriKewenangan($q['term'], $idKategoriKewenangan);
		echo json_encode($kategori_kewenangan);
	}
	public function loadKategoriKewenangan()
	{	
		$response = $this->loadAllKategoriKewenangan();
		echo json_encode($response);
	}
	public function loadAllKategoriKewenangan()
	{
		$response = array('status'=>false, 'msg'=>'gagal load kategori kewenangan', 'dataKategoriKewenangan'=>array());
		try {
			$kategori_kewenangan = $this->current_model->listKategoriKewenangan();	
			if($kategori_kewenangan || $kategori_kewenangan == array()){
				foreach ($kategori_kewenangan as $key => $row) {
					if($row['jenis_ketenagakerjaan_kode'] != ''){
						$arrJenisTenagaKerjaKode =  explode('|', $row['jenis_ketenagakerjaan_kode']);
						$jenis_tenaga_kerja_text_all = '';
						foreach ($arrJenisTenagaKerjaKode as $value) {
							$jenis_tenaga_kerja_text = $this->current_model->getJenisTenagaKerjaNama($value);
							$jenis_tenaga_kerja_text_komplit = $jenis_tenaga_kerja_text.' ('.$value.')';
							if($jenis_tenaga_kerja_text_all != ''){
						 		$jenis_tenaga_kerja_text_all .= ', '.$jenis_tenaga_kerja_text_komplit;
							}
							else{
								$jenis_tenaga_kerja_text_all = $jenis_tenaga_kerja_text_komplit;	
							}
						}
						$kategori_kewenangan[$key]['jenis_tenaga_kerja_text'] = $jenis_tenaga_kerja_text_all; 
					}
				}


				$response = array('status'=>true, 'msg'=>'Berhasil load data kategori kewenangan', 'dataKategoriKewenangan'=>$kategori_kewenangan);
			}
		} catch (Exception $e) {
			$response['msg'] = 'gagal load kategori kewenangan dengan pesan : '.$e;
		}
		return $response;
	}
	public function listJenisTenagaKerja()
	{
		$q = $this->input->post('q');
		$jenisTenagaKerja = $this->current_model->getListJenisTenagaKerja($q['term']);
		echo json_encode($jenisTenagaKerja);
	}
	public function simpanKategoriKewenangan()
	{
		$namaKategoriKewenangan = $this->input->post('namaKategoriKewenangan');
		$parentKategoriKewenangan = $this->input->post('parentKategoriKewenangan');
		$statusAktifKategoriKewenangan = $this->input->post('statusAktifKategoriKewenangan');
		$jenisTenagaKerja = $this->input->post('jenisTenagaKerja');
		$response = array('status'=>false,
						  'dataKategoriKewenangan'=>array(),
						  'msg'=>'Ada kesalahan. Simpan kategori kewenangan gagal.');
		$errorMsg = array();
		if($namaKategoriKewenangan  && ($statusAktifKategoriKewenangan == 0 || $statusAktifKategoriKewenangan == 1)){
			$post = $this->input->post();
			$post['user'] = $this->user;
			if(!empty($jenisTenagaKerja)){
				$post['jenisTenagaKerja'] = implode("|", $post['jenisTenagaKerja']);
			}
			else{
				$post['jenisTenagaKerja'] = '';	
			}
			$qSimpanKategoriKewenangan = $this->current_model->simpanKategoriKewenangan($post);
			if($qSimpanKategoriKewenangan['status'] ){
				$loadAllKategori = $this->loadAllKategoriKewenangan();
				$dataKategoriKewenangan = $loadAllKategori['dataKategoriKewenangan'];
				$response = array('status'=>true,
				  'dataKategoriKewenangan'=>$dataKategoriKewenangan,
				  'msg'=>$qSimpanKategoriKewenangan['msg']);
			}
			else{

			}
		}
		elseif(!$namaKategoriKewenangan){
			$errorMsg[] = 'Nama kategori harus diisi';
		}
		elseif($statusAktifKategoriKewenangan != 0 && $statusAktifKategoriKewenangan != 1){
			$errorMsg[] = 'Status aktif harus diisi';
		}
		else{
			$errorMsg[] = 'Error tidak diketahui';
		}

		$errorMsgAll = '';
		foreach ($errorMsg as $key => $value) {
			if($errorMsgAll != ''){
				$errorMsgAll .= ', '.$value;
			}
			else{
				$errorMsgAll = $value;				
			}
		}
		if($errorMsgAll != ''){
			$response['msg'] = 'Ada kesalahan dengan pesan : '.$errorMsgAll;
		}
		echo json_encode($response);
	}
}