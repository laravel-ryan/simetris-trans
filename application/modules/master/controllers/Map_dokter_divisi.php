<?php 
/*
* Created By  : Ibnu Hermawan
* History     :   
* - Version 1.0 : 2015-01-07 - Class Added. (Ibnu Hermawan)
*/

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Map_dokter_divisi extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('master_helper','application_helper'));
		$this->load->model(array('master/map_dokter_divisi_model'));
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data = array();
		$this->menu['active'] = 1;
		$this->render('master/view_map_dokter_divisi', $data, $this->menu, FALSE);
	}

	public function load_dokter() {
		$nama_dokter = $this->input->post('nama_dokter');
		$resDokter = $this->map_dokter_divisi_model->get_by('MST_PEGAWAI',"MPG_ISAKTIF = 1 AND (LOWER(MPG_NAMA) LIKE '%".strtolower($nama_dokter)."%' OR LOWER(MPG_KODE) LIKE '%".strtolower($nama_dokter)."%')", false, array('sortBy' => array('MPG_GELAR_DEPAN' => 'asc', 'MPG_NAMA' => 'asc', 'MPG_GELAR_BELAKANG' => 'asc')));
		$res = array();
		if(!empty($resDokter)) {
			foreach ($resDokter as $val) {
				$res[] = array(
					'mpg_kode' => $val->MPG_KODE,
					'nama_dokter' => trim($val->MPG_GELAR_DEPAN.' '.$val->MPG_NAMA.' '.$val->MPG_GELAR_BELAKANG)
				);
			}
		}
		echo json_encode($res);
	}

	public function load_divisi() {
		$mpg_kode = $this->input->post('mpg_kode');
		$resDivisi = $this->map_dokter_divisi_model->getDokterDivisi($mpg_kode);
		$res = array();
		if(!empty($resDivisi)) {
			foreach ($resDivisi as $val) {
				$res[] = array(
					'mdd_id' => $val->MDD_ID,
					'mpg_kode' => $val->MST_PEGAWAI_MPG_KODE,
					'is_aktif' => $val->MDD_ISAKTIF == 1 ? true : false,
					'kode_div_plyn' => $val->MDPLY_KODE ,
					'nama_div_plyn' => $val->MDPLY_NAMA ,
					'tgl_awal' => $val->MDD_TGL_AWAL,
					'tgl_akhir' => $val->MDD_TGL_AKHIR
				);
			}
		}
		echo json_encode($res);
	}

	public function simpan() {
		$inputs = $this->input->post();
		$res = $this->map_dokter_divisi_model->simpan($inputs);
		$sukses = !empty($res['status']) ? 1 : 0;
		$this->log_activity('master save', serialize($res), $this->session->userdata('username'), 'Master Map Dokter per Divisi', 'Master', $_SERVER['REMOTE_ADDR'], $sukses);
		echo json_encode($res);
	}

}

/* End of file map_dokter_divisi.php */
/* Location: ./application/controllers/map_dokter_divisi.php */