<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

/**
 * Description of Set_lokasi_eprens
 *
 * @author arbudt
 */
class Set_lokasi_eprens extends MY_Controller {

	var $modulId = '4241';

	//put your code here
	function __construct() {
		parent::__construct();
		$this->load->library('form_validation');
		$model = array(
			'master/mst_paket_produk_model',
			'master/set_lokasi_eprens_model'
		);
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	function index() {
		$this->menu['active'] = 3;
		$data = array();

//		$data['previllage'] = privilages(array('modul_id' => $this->modulId));

		$data['previllage'] = array(
			'view' => TRUE,
			'add' => TRUE,
			'edit' => TRUE,
			'delete' => TRUE,
			'cetak' => TRUE,
			'validasi' => TRUE,
			'batal_validasi' => TRUE
		);

        //optionsInstalasi
		$arrayInstalasi = array();
		$data['dataInstalasi'] = '';
		$data['optionsInstalasi'] = '';
		$dataInstalasi = $this->mst_paket_produk_model->dataInstalasi();
		if (!empty($dataInstalasi)) {
			foreach ($dataInstalasi as $row) {
				array_push($arrayInstalasi, $row->NAMA);
			}
		}
		$data['dataInstalasi'] = json_encode($dataInstalasi);
		array_push($arrayInstalasi, 'hapus instalasi');
		$data['optionsInstalasi'] = json_encode($arrayInstalasi);

        //options TipePaket Produk
		$arrayTipeTindakan = array();
		$data['dataTipeTindakan'] = '';
		$data['optionsTipeTindakan'] = '';
		$dataTipeTindakan = $this->mst_paket_produk_model->dataTipeTindakan(); 
		if (!empty($dataTipeTindakan)) {
			foreach ($dataTipeTindakan as $row) {
				 array_push($arrayTipeTindakan, $row['TIPE_TIND_NAMA'] ."(". $row['TIPE_TIND_KODE'] .")"); 
			}
		} 
		$data['dataTipeTindakan'] = json_encode($dataTipeTindakan); 
		$data['optionsTipeTindakan'] = json_encode($arrayTipeTindakan);

        
        //options StatusCetakKwitansi
		$arrayStatusCetakKwitansi = array();
		$data['dataStatusCetakKwitansi'] = '';
		$data['optionsStatusCetakKwitansi'] = '';
		$dataStatusCetakKwitansi = $this->mst_paket_produk_model->dataStatusCetakKwitansi(); 
		if (!empty($dataStatusCetakKwitansi)) {
			foreach ($dataStatusCetakKwitansi as $row) {
				 array_push($arrayStatusCetakKwitansi, $row['STATUS_CETAK_KWITANSI_NAMA']."(". $row['STATUS_CETAK_KWITANSI_KODE'] .")"); 
			}
		} 
		$data['dataStatusCetakKwitansi'] = json_encode($dataStatusCetakKwitansi); 
		$data['optionsStatusCetakKwitansi'] = json_encode($arrayStatusCetakKwitansi);

 
 

		$arrayPenunjang = array();
		$data['dataPenunjang'] = '';
		$data['optionsPenunjang'] = '';
		$dataPenunjang = $this->mst_paket_produk_model->dataPenunjang();
		if (!empty($dataPenunjang)) {
			foreach ($dataPenunjang as $row) {
				array_push($arrayPenunjang, $row->RGTPEN_NAMA);
			}
		}
		$data['dataPenunjang'] = json_encode($dataPenunjang);
		array_push($arrayPenunjang, 'hapus vendor');
        $data['optionsPenunjang'] = json_encode($arrayPenunjang); 

		$this->render('master/view_set_lokasi_eprens', $data, $this->menu);
	}

	/*
	 * mengambil dat reg groupPaket Produk
	 */

	public function load_data_lokasi_eprens() {
		$result = array(
			'data' => NULL,
			'message' => ''
		);
		$instalasi = !empty($_POST['instalasi']) ? $_POST['instalasi'] : NULL;
		$key = !empty($_POST['key']) ? $_POST['key'] : NULL;
		$filter = array(
			'instalasi' => $instalasi,
			'key' => $key
		);
		$data = $this->mst_paket_produk_model->dataRegGroupByFilter($filter);
		if (!empty($data)) {
            
            $TIPE_TIND_NAMA="";
            $STATUS_CETAK_KWITANSI_NAMA="";
            foreach ($data as $row) {
                $TIPE_TIND_NAMA=$this->mst_paket_produk_model->dataTipeTindakanNamaByCode($row->TIPE_TIND_KODE);
                $TIPE_TIND_NAMA .= "(". $row->TIPE_TIND_KODE .")";
                $row->TIPE_TIND_NAMA=$TIPE_TIND_NAMA;
                $STATUS_CETAK_KWITANSI_NAMA=$this->mst_paket_produk_model->dataStatusCetakKwitansiNamaByCode($row->STATUS_CETAK_KWITANSI);;
                $STATUS_CETAK_KWITANSI_NAMA .= "(". $row->STATUS_CETAK_KWITANSI .")";
                $row->STATUS_CETAK_KWITANSI_NAMA=$STATUS_CETAK_KWITANSI_NAMA;
            }

			$result['data'] = $data;
			$result['message'] = 'Data ditemukan sebanyak ' . count($data);
		} else {
			$result['message'] = 'Tidak ada data ditemukan';
		}
		echo json_encode($result);
	}

}
