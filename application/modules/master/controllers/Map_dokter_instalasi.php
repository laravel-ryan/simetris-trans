<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// by nanda
class Map_dokter_instalasi extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('master_helper','application_helper'));
		$this->load->model(array('master/map_dokter_instalasi_model'));
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data = array();
		$this->menu['active'] = 1;
		$this->render('master/view_map_dokter_instalasi', $data, $this->menu, FALSE);
	}

	public function load_dokter() {
		$nama_dokter = $this->input->post('nama_dokter');
		$resDokter = $this->map_dokter_instalasi_model->get_by('MST_PEGAWAI',"MPG_ISAKTIF = 1 AND (LOWER(MPG_NAMA) LIKE '%".
			strtolower($nama_dokter)."%' OR LOWER(MPG_KODE) LIKE '%".strtolower($nama_dokter)."%')", false,
			array('sortBy' => array('MPG_NAMA' => 'asc')));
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

	public function load_instalasi() {
		$mpg_kode = $this->input->post('mpg_kode');
		$resInstalasi = $this->map_dokter_instalasi_model->getDokterInstalasi($mpg_kode);
		$res = array();
		if(!empty($resInstalasi)) {
			foreach ($resInstalasi as $val) {
				$res[] = array(
					'mdui_id' => $val->MDUI_ID,
					'mdui_jenis' => $val->MDUI_JENIS ? $val->MDUI_JENIS : '0',
					'mins_kode' => $val->MST_INSTALASI_MINS_KODE,
					'mpg_kode' => $val->MST_PEGAWAI_MPG_KODE,
					'is_aktif' => $val->MDUI_ISAKTIF == 1 ? true : false,
					'nama_instalasi' => $val->MINS_NAMA.' - '.$val->MST_INSTALASI_MINS_KODE,
					'jenis_dokter' => refJenisDokter($val->MDUI_JENIS),
					'tgl_awal' => $val->MDUI_TGL_AWAL,
					'tgl_akhir' => $val->MDUI_TGL_AKHIR
				);
			}
		}
		echo json_encode($res);
	}

	public function simpan() {
		$inputs = $this->input->post();
		$res = $this->map_dokter_instalasi_model->simpan($inputs);
		$sukses = !empty($res['status']) ? 1 : 0;
		$this->log_activity('master save', serialize($res), $this->session->userdata('username'), 'Master Map Dokter Unit Instalasi', 'Farmasi', $_SERVER['REMOTE_ADDR'], $sukses);
		echo json_encode($res);
	}

}

/* End of file map_dokter_instalasi.php */
/* Location: ./application/controllers/map_dokter_instalasi.php */