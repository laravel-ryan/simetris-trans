<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// by nanda
class Map_generik_antibiotik extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model(array('menu_model', 'master/mst_farmasi_model'));
		$this->menu['top_menu'] = TRUE;
	}

	public function index($mins_kode='') {
		$this->menu['active'] = 3;
		$data = array();
		$allGudangFarmasi = $this->mst_farmasi_model->get_by('SET_GUDANG_BARANG_MEDIS',"SGBRGM_ISAKTIF = '1'",false);
		$gudangOptions = array();
		foreach ($allGudangFarmasi as $row) {
			$gudangOptions[] = $row->SGBRGM_KODE.' ~ '.$row->SGBRGM_NAMA;
		}
		$data['unit'] = $this->mst_farmasi_model->get_by('MST_UNIT_INSTALASI', "MINS_KODE = '$mins_kode'", true);
		$allJenisAntibiotik = array(
			'1 ~ Access',
			'2 ~ Watch',
			'3 ~ Reserve',
			'4 ~ Profilaksis',
		);
		$data['allJenisAntibiotikJson'] = json_encode($allJenisAntibiotik);
		$this->render('master/map_generik_antibiotik', $data, $this->menu);
	}

	public function load_set_gudang() {
		$sql="SELECT * FROM SET_GUDANG_BARANG_MEDIS";
		$data = $this->db->query($sql)->result_array();
		echo json_encode($data);
	}

	public function load_ref_generik($output='return'){
		$keyword = $this->input->post('q', TRUE);
		$where = '';
		if ($keyword) {
			$keyword = strtolower($keyword);
			$where = "RGBRGM_KODE = '$keyword' OR LOWER(RGBRGM_NAMA) LIKE '%$keyword%' AND RGBRGM_ISAKTIF = '1'";
		} else {
			// $where = "MINS_PARENT LIKE '01%' or MINS_PARENT LIKE '02%' or MINS_PARENT LIKE '03%' or MINS_PARENT LIKE '04%'";
			$where = "RGBRGM_ISAKTIF = '1'";
		}
		$data = $this->mst_farmasi_model->get_by('REF_GENERIK_BARANG_MEDIS',$where,false,array('sortBy' => array('RGBRGM_NAMA')),false,true);
		if ($output == 'json') {
			header('Content-Type: application/json');
			echo json_encode($data);
		} else {
			return $data;
		}
	}

	public function load_map() {
		$rgbrgm_kode = $this->input->post('rgbrgm_kode');
		$sql = "
			SELECT 
				MAP_GENERIK_ANTIBIOTIK_BRG_MDS.MGABM_ID,
				TO_CHAR(MAP_GENERIK_ANTIBIOTIK_BRG_MDS.MGABM_TGL_AWAL,'DD/MM/YYYY') AS MGABM_TGL_AWAL,
				TO_CHAR(MAP_GENERIK_ANTIBIOTIK_BRG_MDS.MGABM_TGL_AKHIR,'DD/MM/YYYY') AS MGABM_TGL_AKHIR,
				(MGABM_JENIS_ANTIBIOTIK || ' ~ ' || CASE MGABM_JENIS_ANTIBIOTIK 
					WHEN '1' THEN 'Access'
					WHEN '2' THEN 'Watch'
					WHEN '3' THEN 'Reserve'
					WHEN '4' THEN 'Profilaksis'
					ELSE ''
				END) AS JENIS_ANTIBIOTIK, 
				NVL(MGABM_IS_PERLU_APPROVAL,'0') AS IS_PERLU_APPROVAL
			FROM MAP_GENERIK_ANTIBIOTIK_BRG_MDS 
			INNER JOIN REF_GENERIK_BARANG_MEDIS ON REF_GENERIK_BARANG_MEDIS.RGBRGM_KODE = MAP_GENERIK_ANTIBIOTIK_BRG_MDS.REF_GNRK_BR_MEDIS_RGBRGM_KOD
			WHERE RGBRGM_KODE='$rgbrgm_kode'";

		$data_map = $this->db->query($sql)->result_array();

		echo json_encode($data_map);
	}

	public function simpan() {
		$inputs = $this->input->post();
		$save = $this->mst_farmasi_model->simpanMapGenerikAntibiotik($inputs);
		header('Content-Type: application/json');
		echo json_encode($save);
	}

}

/* End of file map_gudang_unit.php */
/* Location: ./application/controllers/map_gudang_unit.php */