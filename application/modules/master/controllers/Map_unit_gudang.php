<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// by nanda
class Map_unit_gudang extends MY_Controller {
	private $_group_id = 122;

	public function __construct() {
		parent::__construct();
		$this->load->model(array('menu_model', 'master/mst_farmasi_model'));
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		redirect(site_url('master/map_gudang_unit'), 'refresh');
		exit;
		$this->menu['active'] = 3;
		$data = array();
		$allUnitInstalasi = $this->load_mst_unit_instalasi();
		$gudangs = array();
		$gudangOptions = array();
		foreach ($allUnitInstalasi as $vag) {
			$gudangs[$vag['MINS_KODE']] = $vag['MINS_NAMA'].' | '.$vag['MINS_KODE'];
			$gudangOptions[] = $vag['MINS_NAMA'].' | '.$vag['MINS_KODE'];
		}
		$data['user'] = $this->mst_farmasi_model->get_by('MST_USER', "MU_USERID = ".$this->session->userdata('userid'), true);
		$data['allGudangObj'] = json_encode($gudangs);
		$data['allGudangJson'] = json_encode($gudangOptions);
		$this->render('master/map_unit_gudang', $data, $this->menu);
	}

	public function load_set_gudang() {
		$sql="SELECT * FROM SET_GUDANG_BARANG_MEDIS";
		$data = $this->db->query($sql)->result_array();
		echo json_encode($data);
	}


	public function load_mst_unit_instalasi(){
		//$sql ="SELECT * FROM MST_UNIT_INSTALASI WHERE MINS_PARENT='01' or MINS_PARENT='02' or MINS_PARENT='03' or MINS_PARENT='04'";
		$sql ="SELECT * FROM MST_UNIT_INSTALASI WHERE MINS_PARENT LIKE '01%' or MINS_PARENT LIKE '02%' or MINS_PARENT LIKE '03%' or MINS_PARENT LIKE '04%'";
		$data = $this->db->query($sql)->result_array();
		return $data;

	}
	public function load_unit_instalasi() {
		$SGBRGM_KODE = $this->input->post('SGBRGM_KODE');
		$sql = "
		SELECT MAP_UNIT_GUDANG.*,MST_UNIT_INSTALASI.*, (MINS_NAMA || ' | ' || MINS_KODE) AS MINS_NAMA FROM MAP_UNIT_GUDANG 
			JOIN MST_UNIT_INSTALASI ON MST_UNIT_INSTALASI.MINS_KODE = MAP_UNIT_GUDANG.MST_UNIT_INST_MINS_KODE
			WHERE SET_GUDANG_SGBRGM_KODE='$SGBRGM_KODE'";

		$map_gudang = $this->db->query($sql)->result_array();

		echo json_encode($map_gudang);
	}

	public function simpan() {
		$inputs = $this->input->post();
		$save = $this->mst_farmasi_model->simpanMapUnitGudang($inputs);
		echo $save;
	}

}

/* End of file map_gudang_user.php */
/* Location: ./application/controllers/map_gudang_user.php */