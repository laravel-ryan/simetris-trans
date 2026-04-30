<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_ruang_ipkomputer extends MY_Controller {

	public $tipe = 'simple';

	public function __construct() {
		parent::__construct();
		$model = array('menu_model', 'master/mst_tarif_model', 'master/mst_ruang_ipkomputer_model');
		$this->load->helper('master_helper');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->db->_protect_identifiers = false;
	}

	public function index() {
		$this->menu['active'] = 3;
		$data = array();
		if ($this->tipe == 'simple') {
			$this->render('master/view_mst_ruang_ipkomputer', $data, $this->menu);
		} else {
			$data['group'] = '0';
			$data['listTglEntry'] = $this->mst_tarif_model->getTglEntry();
			$data['tarifProduk'] = $this->mst_tarif_model->getTarifByProduk();
			$data['kategoriProduk'] = $this->mst_tarif_model->getProdukTree();
			$this->render('master/view_mst_ruang_ipkomputer', $data, $this->menu);
		}
	}

	public function load_produk() {
		$q = $this->input->post('q');
		$resProduk = $this->mst_ruang_ipkomputer_model->getLoad_RuanganBy($q);
		$res = array();
		if(!empty($resProduk)) {
			foreach ($resProduk as $val) {
				$res[] = array(
					'mpro_kode' => $val->MSR_KODE,
					'nama_produk' => trim($val->MSR_NAMA),
					'kat_pelayanan' => $val->MST_UNIT_INSTALASI_MINS_KODE,
					'is_aktif' => $val->MSR_ISAKTIF,
				);
			}
		}
		echo json_encode($res);
	}

	public function load_ipkomputer() {
		$mpro_kode = $this->input->post('mpro_kode');
		$resIP = $this->mst_ruang_ipkomputer_model->getIPKomputer($mpro_kode);
     
		$res = array();
		if(!empty($resIP)) {
			$resIP2 = '';
			foreach ($resIP as $val) {
				if(!empty($val->MSR_IP_KOMPUTER_EPRENS)){
					$linksArray = explode("|" , $val->MSR_IP_KOMPUTER_EPRENS);
					$resIP2 = array_filter($linksArray, 'strlen');
					foreach ($resIP2 as $val2) {
						$res[] = array(
							'mt_kode' => $val2,
						);
					}
				}
			}
		}
		echo json_encode($res);
	}

	public function simpan() {
		$res = array();
		$inputs = $this->input->post();
		$mpro_kode = $inputs['produk']['mpro_kode'];
		if (!empty($mpro_kode)) {
			$data_ip = '';
			if(!empty($inputs['tarif'])){
				$sequences[] = '';
				foreach ($inputs['tarif'] as $key => $value) {
					if(!empty($value['mt_kode'])){
						$sequences[] = $value['mt_kode'];
					}
				}
				if( isset($sequences) ){
					$data_ip =  implode("|", $sequences);
				}
			}
			
			$d_ip = !empty($data_ip) ? $data_ip: NULL;
			$res['status'] = $this->mst_ruang_ipkomputer_model->simpan($mpro_kode, $d_ip);
			$res['msg'] = 'data berhasil di perbaharui';
		}else{
			$res['status'] = false;
			$res['msg'] = 'tidak ada data yang di rubah';
		}
		echo json_encode($res);
	}
	// end ip ruangan
}
