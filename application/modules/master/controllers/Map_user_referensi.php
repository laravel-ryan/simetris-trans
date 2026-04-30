<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// by nanda
class Map_user_referensi extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model(array('menu_model', 'master/map_user_referensi_model'));
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		die('Method is invalid');
	}

	public function persediaan() {
		$this->menu['active'] = 3;
		$data = array(
			'title' => 'MASTER JENIS PERSEDIAAN PER USER',
			'tipe_ref' => 'jenis_persediaan',
		);
		$data['user'] = $this->map_user_referensi_model->get_by('MST_USER', "MU_USERID = ".$this->session->userdata('userid'), true);

		$allReferensi = $this->map_user_referensi_model->get_by('REF_JENIS_TRANS_PERSEDIAAN', "RJTP_ISAKTIF = 1", false, array('sortBy' => array('RJTP_KODE' => 'asc')));
		$refs = array();
		$refOptions = array();
		foreach ($allReferensi as $vr) {
			$refs[$vr->RJTP_KODE] = trim($vr->RJTP_NAMA);
			$refOptions[] = $vr->RJTP_KODE.' ~ '.trim($vr->RJTP_NAMA);
		}
		$data['allReferensiObj'] = json_encode($refs);
		$data['allReferensiJson'] = json_encode($refOptions);
		$this->render('master/map_user_referensi_default', $data, $this->menu);
	}

	public function load_user() {
		$q = $this->input->post('q', TRUE);
		$users = $this->map_user_referensi_model->get_by('MST_USER', "MU_ISAKTIF = 1 AND (LOWER(MU_USERNAME) LIKE '%".$q."%' OR LOWER(MU_NAMALENGKAP) LIKE '%".$q."%' OR MU_USERID LIKE '%".$q."%')", false, array('sortBy' => array('MU_USERNAME' => 'asc')));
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

	public function load_referensi($tipe='') {
		$userid = $this->input->post('userid');
		$ret = array();
		switch ($tipe) {
			case 'jenis_persediaan':
				$ret = $this->loadMapRefJenisPersediaan($userid);
				break;
			
			default:
				break;
		}
		echo json_encode($ret);
	}

	public function loadMapRefJenisPersediaan($userid) {
		$old_identifier = $this->db->_protect_identifiers;
		$this->db->_protect_identifiers = FALSE;
		$refs = $this->map_user_referensi_model->get_by('MAP_USER_JENIS_PERSEDIAAN M INNER JOIN REF_JENIS_TRANS_PERSEDIAAN R ON R.RJTP_KODE = M.REF_JNS_TRPERS_RJTP_KODE', "MST_USER_MU_ID = ".$userid, false, array('sortBy' => array('REF_JNS_TRPERS_RJTP_KODE' => 'asc')));
		$this->db->_protect_identifiers = $old_identifier;
		$ref = array();
		if($refs) {
			foreach ($refs as $val) {
				$ref[] = array(
					'kode_referensi' => $val->REF_JNS_TRPERS_RJTP_KODE,
					'nama_referensi' => $val->RJTP_NAMA,
					'label_referensi' => $val->REF_JNS_TRPERS_RJTP_KODE.' ~ '.trim($val->RJTP_NAMA),
					'is_aktif' => $val->MUJP_ISAKTIF == 1 ? true : false,
					'userid' => $val->MST_USER_MU_ID,
					'id_map' => $val->MUJP_ID
				);
			}
		} else {
			$ref[] = array(
				'kode_referensi' => '',
				'nama_referensi' => '',
				'label_referensi' => '',
				'is_aktif' => true,
				'userid' => $userid,
				'id_map' => null
			);
		}
		return $ref;
	}

	public function simpan($tipe='') {
		$inputs = $this->input->post();
		$save = array();
		switch ($tipe) {
			case 'jenis_persediaan':
				$save = $this->map_user_referensi_model->simpanUserJenisPersediaan($inputs['referensi'], $inputs['user']['userid']);
				break;
			
			default:
				break;
		}
		echo json_encode($save);
	}

}

/* End of file map_gudang_user.php */
/* Location: ./application/controllers/map_gudang_user.php */