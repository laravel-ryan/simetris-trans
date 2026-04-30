<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// by nanda
class Map_gudang_user extends MY_Controller {
	// private $_group_id = 122;

	public function __construct() {
		parent::__construct();
		$this->load->model(array('menu_model', 'master/mst_farmasi_model'));
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$this->menu['active'] = 3;
		$data = array();
		$allGudang = $this->mst_farmasi_model->get_by('SET_GUDANG_BARANG_MEDIS', "SGBRGM_ISAKTIF = 1", false, array('sortBy' => array('SGBRGM_NAMA' => 'asc')));
		$gudangs = array();
		$gudangOptions = array();
		foreach ($allGudang as $vag) {
			$gudangs[$vag->MST_UNIT_INSTALASI_MINS_KODE] = $vag->SGBRGM_KODE.' ~ '.$vag->SGBRGM_NAMA;
			$gudangOptions[] = $vag->SGBRGM_KODE.' ~ '.$vag->SGBRGM_NAMA;
		}
		$data['user'] = $this->mst_farmasi_model->get_by('MST_USER', "MU_USERID = ".$this->session->userdata('userid'), true);
		$data['allGudangObj'] = json_encode($gudangs);
		$data['allGudangJson'] = json_encode($gudangOptions);
		$this->render('master/map_gudang_user', $data, $this->menu);
	}

	public function persediaan() {
		$this->menu['active'] = 3;
		$data = array();
		$allGudang = $this->mst_farmasi_model->get_by('MST_GUDANG_BARANG_PERSEDIAAN', "MGBP_ISAKTIF = 1 AND MGBP_IS_INTERNAL = '1'", false, array('sortBy' => array('MGBP_NAMA' => 'asc')));
		$gudangs = array();
		$gudangOptions = array();
		foreach ($allGudang as $vag) {
			$gudangs[$vag->MGBP_KODE] = trim($vag->MGBP_NAMA);
			$gudangOptions[] = trim($vag->MGBP_NAMA);
		}
		$data['user'] = $this->mst_farmasi_model->get_by('MST_USER', "MU_USERID = ".$this->session->userdata('userid'), true);
		$data['allGudangObj'] = json_encode($gudangs);
		$data['allGudangJson'] = json_encode($gudangOptions);
		$this->render('master/map_gudang_user_persediaan', $data, $this->menu);
	}

	public function load_user() {
		$q = $this->input->post('q', TRUE);
		$users = $this->mst_farmasi_model->get_by('MST_USER', "MU_ISAKTIF = 1 AND (LOWER(MU_USERNAME) LIKE '%".$q."%' OR LOWER(MU_NAMALENGKAP) LIKE '%".$q."%' OR MU_USERID LIKE '%".$q."%')", false, array('sortBy' => array('MU_USERNAME' => 'asc')));
		$allUser = array();
		foreach ($users as $val) {
			$allUser[] = array(
				'username' => $val->MU_USERNAME,
				'userid' => $val->MU_USERID,
				'nama' => $val->MU_NAMALENGKAP
			);
		}
		echo json_encode($allUser);
	}

	public function load_gudang() {
		$userid = $this->input->post('userid');
		$old_identifier = $this->db->_protect_identifiers;
		$this->db->_protect_identifiers = FALSE;
		$gudangs = $this->mst_farmasi_model->get_by('MAP_UNIT_INS_GUDANG_USER M INNER JOIN SET_GUDANG_BARANG_MEDIS S ON S.MST_UNIT_INSTALASI_MINS_KODE = M.MST_UNIT_INS_MINS_KODE', "MUINSGU_ISAKTIF = 1 AND MST_USER_MU_ID = ".$userid, false, array('sortBy' => array('MST_UNIT_INS_MINS_KODE' => 'asc')));
		$this->db->_protect_identifiers = $old_identifier;
		$gudang = array();
		if($gudangs) {
			foreach ($gudangs as $val) {
				$gudang[] = array(
					'mins_kode' => $val->MST_UNIT_INS_MINS_KODE,
					'nama_gudang' => $val->SGBRGM_KODE .' ~ ' . $val->MST_UNIT_INS_MINS_KODE,
					'is_aktif' => $val->MUINSGU_ISAKTIF == 1 ? true : false,
					'is_default' => $val->MUINSGU_ISDEFAULT == 1 ? true : false,
					'userid' => $val->MST_USER_MU_ID,
					'muigu' => $val->MUINSGU_KODE
				);
			}
		}
		echo json_encode($gudang);
	}

	public function load_gudang_persediaan() {
		$userid = $this->input->post('userid');
		$gudangs = $this->mst_farmasi_model->get_by('MAP_GUDANG_SEDIA_USER', "MGSU_ISAKTIF = 1 AND MST_USER_MU_ID = ".$userid, false, array('sortBy' => array('MGSU_MGBP_KODE' => 'asc')));
		$gudang = array();
		if($gudangs) {
			foreach ($gudangs as $val) {
				$gudang[] = array(
					'mgbp_kode' => $val->MGSU_MGBP_KODE,
					'nama_gudang' => $val->MGSU_MGBP_KODE,
					'is_aktif' => $val->MGSU_ISAKTIF == 1 ? true : false,
					'is_default' => $val->MGSU_ISDEFAULT == 1 ? true : false,
					'userid' => $val->MST_USER_MU_ID,
					'mgsu_kode' => $val->MGSU_KODE
				);
			}
		}
		echo json_encode($gudang);
	}

	public function simpan($tipe='') {
		$inputs = $this->input->post();
		if ($tipe == 'persediaan') {
			$this->load->model('aset/persediaan_model');
			$save = $this->persediaan_model->simpanMapGudangUser($inputs['gudang'], $inputs['user']['userid']);
			echo json_encode($save);
		} else {
			$save = $this->mst_farmasi_model->simpanMapGudangUser($inputs['gudang'], $inputs['user']['userid']);
			$this->load->model('referensi/set_gudang_barang_medis');
			$gudang = $this->set_gudang_barang_medis->get_gudang_barang_medis_by_userid($inputs['user']['userid']);
			$this->_currentGudang = $gudang[0];
			$this->session->set_userdata('currentGudang', $gudang[0]);
			echo $save;
		}
	}

}

/* End of file map_gudang_user.php */
/* Location: ./application/controllers/map_gudang_user.php */