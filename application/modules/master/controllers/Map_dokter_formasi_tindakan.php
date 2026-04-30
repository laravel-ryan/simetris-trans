<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// by nanda
class Map_dokter_formasi_tindakan extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('master_helper');
		$this->load->model(array('master/map_dokter_formasi_tindakan_model'));
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data = array();
		$this->menu['active'] = 1;
		$this->render('master/view_map_dokter_formasi_tindakan', $data, $this->menu, FALSE);
	}

	public function load_dokter() {
		$q = $this->input->post('q');
		$resDokter = $this->map_dokter_formasi_tindakan_model->get_by('MST_PEGAWAI',"MPG_ISAKTIF = 1 AND (LOWER(MPG_NAMA) LIKE '%".strtolower($q)."%' OR LOWER(MPG_KODE) LIKE '%".strtolower($q)."%')", false, array('sortBy' => array('MPG_GELAR_DEPAN' => 'asc', 'MPG_NAMA' => 'asc', 'MPG_GELAR_BELAKANG' => 'asc')));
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

	public function load_formasi_tindakan() {
		$mpg_kode = $this->input->post('mpg_kode');
		$resFormasiTindakan = $this->map_dokter_formasi_tindakan_model->getFormasiTindakanByDokter($mpg_kode);
		$res = array();
		if(!empty($resFormasiTindakan)) {
			foreach ($resFormasiTindakan as $val) {
				$res[] = array(
					'mpg_kode' => $val->MST_PEGAWAI_MPG_KODE,
					'mfdr_id' => $val->MFDR_ID,
					'rftind_kode' => $val->REF_FORMASI_TIND_RFTIND_KODE,
					'nama_tindakan' => $val->RFTIND_NAMA,
					'is_aktif' => $val->MFDR_ISAKTIF == 1 ? true : false
				);
			}
		}
		echo json_encode($res);
	}

	public function simpan() {
		$inputs = $this->input->post();
		$res = $this->map_dokter_formasi_tindakan_model->simpan($inputs);
		$sukses = !empty($res['status']) ? 1 : 0;
		$this->log_activity('master save', serialize($res), $this->session->userdata('username'), 'Map Dokter Formasi Tindakan', 'Master', $_SERVER['REMOTE_ADDR'], $sukses);
		echo json_encode($res);
	}

}

/* End of file map_dokter_formasi_tindakan.php */
/* Location: ./application/controllers/map_dokter_formasi_tindakan.php */