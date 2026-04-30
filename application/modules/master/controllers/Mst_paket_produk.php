<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of mst_paket_produk
 *
 * @author arbudt
 */
class Mst_paket_produk extends MY_Controller {

	var $modulId = '4241';

	//put your code here
	function __construct() {
		parent::__construct();
		$this->load->library('form_validation');
		$model = array(
			'master/mst_paket_produk_model'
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

		$this->render('master/mst_paket_produk', $data, $this->menu);
	}

	/*
	 * mengambil dat reg groupPaket Produk
	 */

	public function load_data_ref_group() {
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

	/*
	 * proses simpan ref group tindakna penunjang
	 */

	public function proses_simpan_group_tindakan() {
		$result = array(
			'status' => FALSE,
			'message' => ''
		);
		$this->form_validation->set_rules('dataDetail[]', 'Detail Group', 'required');
		if ($this->form_validation->run() == TRUE) {
			$detailGroup = !empty($_POST['dataDetail']) ? $_POST['dataDetail'] : NULL;
			$save = $this->mst_paket_produk_model->simpanDataGroupTindakanPenunjang($detailGroup);
			if ($save['status'] == TRUE) {
				$result['status'] = TRUE;
				$result['message'] = 'Proses simpan berhasil';
			} else {
				$result['status'] = FALSE;
				$result['message'] = !empty($save['message']) ? $save['message'] : 'Proses simpan gagal';
			}
		} else {
			$result['message'] = validation_errors();
		}
		echo json_encode($result);
	}

	/*
	 * mengambil data produk by group
	 */

	public function load_data_produk_by_group() {
		$result = array(
			'data' => NULL,
			'message' => ''
		);
		if (!empty($_POST['kodeGroup'])) {
			$kode = $_POST['kodeGroup'];
			$key = !empty($_POST['key']) ? $_POST['key'] : NULL;
			$filter = array(
				'kodeGroup' => $kode,
				'key' => $key
			);
			$data = $this->mst_paket_produk_model->dataProdukByFilter($filter);
			if (!empty($data)) {
				$result['data'] = $data;
				$result['message'] = 'Data ditemukan sebanyak ' . count($data);
			} else {
				$result['message'] = 'Tidak ada data ditemukan';
			}
		} else {
			$result['message'] = 'Kode ref group kosong';
		}
		echo json_encode($result);
	}

	/*
	 * mengambil data produk
	 */

	public function cari_data_produk() {
		$result = array(
			'data' => NULL,
			'dataKode' => NULL,
			'message' => ''
		);
		if (!empty($_POST['key'])) {
			$key = $_POST['key'];
			$dataProduk = $this->mst_paket_produk_model->dataProdukByKey($key);
			if (!empty($dataProduk)) {
				$arrProduk = array();
				foreach ($dataProduk as $row) {
					array_push($arrProduk, $row->NAMA);
				}
				$result['data'] = $arrProduk;
				$result['dataKode'] = $dataProduk;
			} else {
				$result['message'] = 'tidak ditemukan produk berdasarkan key';
			}
		} else {
			$result['message'] = 'mohon masukkan key';
		}
		echo json_encode($result);
	}

	/*
	 * mengambil data detailPaket Produk 
	 */

	public function load_data_paket_produk() {
		$result = array(
			'data' => NULL,
			'message' => ''
		);
		if (!empty($_POST['kodeGroup'])) {
			$kodeGroup = !empty($_POST['kodeGroup']) ? $_POST['kodeGroup'] : NULL;
			$key = !empty($_POST['key']) ? $_POST['key'] : NULL;
			$filter = array(
				'kodeGroup' => $kodeGroup,
				'key' => $key
			);
			$data = $this->mst_paket_produk_model->dataPaketProdukByFilter($filter);
			if (!empty($data)) {
				$result['data'] = $data;
				$result['message'] = 'Data ditemukan sebanyak ' . count($data);
			} else {
				$result['message'] = 'Tidak ada data ditemukan';
			}
		} else {
			$result['message'] = 'Kode ref group kosong';
		}

		echo json_encode($result);
	}

	/*
	 * proses simpan data detailPaket Produk
	 */

	public function proses_simpan_paket_produk() {
		$result = array(
			'status' => FALSE,
			'message' => ''
		);
		$this->form_validation->set_rules('dataForm[kodeGroupPaketProduk]', 'GroupPaket Produk', 'required');
		$this->form_validation->set_rules('dataDetail[]', 'DetailPaket Produk', 'required');
		if ($this->form_validation->run() == TRUE) {
			$kodeGroup = !empty($_POST['dataForm']['kodeGroupPaketProduk']) ? $_POST['dataForm']['kodeGroupPaketProduk'] : NULL;
			$detailPaketProduk = !empty($_POST['dataDetail']) ? $_POST['dataDetail'] : NULL;
			$save = $this->mst_paket_produk_model->simpanDataPaketProduk($kodeGroup, $detailPaketProduk);
			if ($save['status'] == TRUE) {
				$result['status'] = TRUE;
				$result['message'] = 'Proses simpan berhasil';
			} else {
				$result['status'] = FALSE;
				$result['message'] = !empty($save['message']) ? $save['message'] : 'Proses simpan gagal';
			}
		} else {
			$result['message'] = validation_errors();
		}
		echo json_encode($result);
	}

}
