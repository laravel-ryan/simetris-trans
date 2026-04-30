<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_kewenangan_profesi_peg extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper')); 
		$model = array('menu_model', 'master/Mst_kewenangan_profesi_peg_model');
		$this->load->model($model);
		$this->current_model = $this->Mst_kewenangan_profesi_peg_model;
		$this->menu['top_menu'] = TRUE;
		$this->menu['bootstrap3'] = TRUE;
		$this->menu['bootstrap3_simplex'] = TRUE;
		$this->user = $this->session->userdata('userid') ;
	}

	public function index()
	{
		$data=array();
		$data['listLogBookObj'] = json_encode($this->getLogBookName('return','assoc'));
		$data['listLogBook'] = json_encode($this->getLogBookName('return'));
		$data['listProdukObj'] = json_encode($this->getProdukName('return','assoc'));
		$data['listProduk'] = json_encode($this->getProdukName('return'));
		$this->render('master/view_mst_kewenangan_profesi_peg', $data, $this->menu, FALSE);
	}
	public function getLogBookName($type = 'return', $array_type = 'array')
	{
		$dataLogBookName = $this->current_model->getLogBookName();
		$ret = array();
		foreach($dataLogBookName as $key => $value) {
			$ret['assoc'][$value['MKL_KODE']] = $value['MKL_NAMA'] . ' - ' . $value['MKL_KODE'];
            $ret['array'][] = $value['MKL_NAMA'] . ' - ' . $value['MKL_KODE'];
		}
		if($type == 'return'){
			return $ret[$array_type];
		}
		else{
			echo json_encode($ret[$array_type]);
		}
	}
	public function getProdukName($type = 'return', $array_type = 'array')
	{
		$dataProdukName = $this->current_model->getProdukName();
		$ret = array();
		foreach($dataProdukName as $key => $value) {
			$ret['assoc'][$value['MPRO_KODE']] = $value['MPRO_NAMA'] . ' - ' . $value['MPRO_KODE'];
            $ret['array'][] = $value['MPRO_NAMA'] . ' - ' . $value['MPRO_KODE'];
		}
		if($type == 'return'){
			return $ret[$array_type];
		}
		else{
			echo json_encode($ret[$array_type]);
		}
	}
	public function loadDataKewenangan()
	{
		$jenisTenagaKerja = $this->input->post('jenisTenagaKerja');
		$kategoriKewenangan = $this->input->post('kategoriKewenangan');
		$loadDataKewenangan = $this->current_model->loadDataKewenangan($jenisTenagaKerja, $kategoriKewenangan);
		if($loadDataKewenangan){
			foreach ($loadDataKewenangan as $key => $value) {
				$loadDataKewenangan[$key]['is_aktif'] = $value['is_aktif'] == '1' ? TRUE : FALSE;
			}
		}
		echo json_encode($loadDataKewenangan);
	}
	public function loadDataLogBook()
	{
		$idKewenangan = $this->input->post('idKewenangan');
		$loadDataLogBook = $this->current_model->loadDataLogBook($idKewenangan);
		echo json_encode($loadDataLogBook);
	}
	public function loadDataProduk()
	{
		$idKewenangan = $this->input->post('idKewenangan');
		$loadDataProduk = $this->current_model->loadDataProduk($idKewenangan);
		echo json_encode($loadDataProduk);
	}
	public function simpanDataKewenangan()
	{
		$post = $this->input->post();
		//var_dump($post);
		$jenisTenagaKerja = $this->input->post('jenisTenagaKerja');
		$kategoriKewenangan = $this->input->post('kategoriKewenangan');
		$kewenangan = $this->input->post('kewenangan');
		$logbook = $this->input->post('logbook');
		$produk = $this->input->post('produk');
		$user = $this->user;

		$errormsg = '';
		if(!$jenisTenagaKerja){
			$errormsg = 'Jenis Tenaga Kerja harus diisi';
		}
		if(!$kategoriKewenangan){
			if($errormsg != ''){
				$errormsg .= ', Kategori Kewenangan harus diisi';
			}
			else{
				$errormsg = 'Kategori Kewenangan harus diisi';
			}
			
		}
		if(!isset($kewenangan['nama_kewenangan']) || $kewenangan['nama_kewenangan'] == ''){
			if($errormsg != ''){
				$errormsg .= ', kolom NAMA pada tabel KEWENANGAN KLINIS harus diisi';
			}
			else{
				$errormsg = 'kolom NAMA pada tabel KEWENANGAN KLINIS harus diisi';
			}
		}


		if($errormsg == ''){
			$stringLogbook = '';
			if($logbook){
				foreach ($logbook as $row) {
					if($row['id_log_book'] != ''){
						if($stringLogbook != ''){
							$stringLogbook .= '|'.$row['id_log_book'];
						}
						else{
							$stringLogbook = $row['id_log_book'];
						}
					}
				}
			}
			$stringproduk = '';
			if($produk){
				foreach ($produk as $row) {
					if($row['id_produk'] != ''){
						if($stringproduk != ''){
							$stringproduk .= '|'.$row['id_produk'];
						}
						else{
							$stringproduk = $row['id_produk'];
						}
					}
				}
			}
			$simpan = $this->Mst_kewenangan_profesi_peg_model->simpanDataKewenangan($user, $jenisTenagaKerja, $kategoriKewenangan, $kewenangan, $stringLogbook, $stringproduk);
			if($simpan){
				$return = array('status'=>TRUE,
							'msg'=>'Berhasil Menyimpan.');
			}
			else{
				$return = array('status'=>TRUE,
							'msg'=>'Gagal simpan, terjadi kesalahan saat simpan.');
			}
		}
		else{
			$return = array('status'=>FALSE,
							'msg'=>$errormsg);
		}
		echo json_encode($return);
	}
}