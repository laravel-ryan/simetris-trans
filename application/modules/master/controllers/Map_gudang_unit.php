<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// by nanda
class Map_gudang_unit extends MY_Controller {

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
		$allRefPrinter = $this->mst_farmasi_model->get_by('REF_PRINTER',"RPRINT_ISAKTIF = '1'",false);
		$printerOptions = array();
		foreach ($allRefPrinter as $row) {
			$printerOptions[] = $row->RPRINT_KODE.' ~ '.$row->RPRINT_NAMA.' ~ '.$row->RPRINT_IPADDR;
		}
		$data['unit'] = $this->mst_farmasi_model->get_by('MST_UNIT_INSTALASI', "MINS_KODE = '$mins_kode'", true);
		$data['allGudangJson'] = json_encode($gudangOptions);
		$data['allPrinterJson'] = json_encode($printerOptions);
		$this->render('master/map_gudang_unit', $data, $this->menu);
	}

	public function load_set_gudang() {
		$sql="SELECT * FROM SET_GUDANG_BARANG_MEDIS";
		$data = $this->db->query($sql)->result_array();
		echo json_encode($data);
	}

	public function load_mst_unit_instalasi($output='return'){
		$keyword = $this->input->post('q', TRUE);
		$where = '';
		if ($keyword) {
			$keyword = strtolower($keyword);
			$where = "MINS_KODE = '$keyword' OR LOWER(MINS_NAMA) LIKE '%$keyword%'";
		} else {
			// $where = "MINS_PARENT LIKE '01%' or MINS_PARENT LIKE '02%' or MINS_PARENT LIKE '03%' or MINS_PARENT LIKE '04%'";
			$where = "MINS_ISAKTIF = '1'";
		}
		$data = $this->mst_farmasi_model->get_by('MST_UNIT_INSTALASI',$where,false,array('sortBy' => array('MINS_KODE')),false,true);
		if ($output == 'json') {
			header('Content-Type: application/json');
			echo json_encode($data);
		} else {
			return $data;
		}
	}

	public function load_map() {
		$MINS_KODE = $this->input->post('MINS_KODE');
		$sql = "
			SELECT 
				MAP_UNIT_GUDANG.*,
				(SGBM.SGBRGM_KODE || ' ~ ' || SGBM.SGBRGM_NAMA) AS OPSI_GUDANG, 
				(SGBM_LAIN.SGBRGM_KODE || ' ~ ' || SGBM_LAIN.SGBRGM_NAMA) AS OPSI_GUDANG_LAIN, 
				(RPRINT_KODE || ' ~ ' || RPRINT_NAMA || ' ~ ' || RPRINT_IPADDR) AS OPSI_PRINTER,
				NVL(MUG_IS_DEFAULT,'0') AS IS_DEFAULT
			FROM MAP_UNIT_GUDANG 
			INNER JOIN MST_UNIT_INSTALASI ON MST_UNIT_INSTALASI.MINS_KODE = MAP_UNIT_GUDANG.MST_UNIT_INST_MINS_KODE
			LEFT JOIN SET_GUDANG_BARANG_MEDIS SGBM ON SGBM.SGBRGM_KODE = MAP_UNIT_GUDANG.SET_GUDANG_SGBRGM_KODE
			LEFT JOIN SET_GUDANG_BARANG_MEDIS SGBM_LAIN ON SGBM_LAIN.SGBRGM_KODE = MAP_UNIT_GUDANG.SET_GUDANG_SGBRGM_KODE_LAIN
			LEFT JOIN REF_PRINTER ON REF_PRINTER.RPRINT_KODE = MAP_UNIT_GUDANG.REF_PRINTER_RPRINT_KODE
			WHERE MST_UNIT_INST_MINS_KODE='$MINS_KODE'";

		$data_map = $this->db->query($sql)->result_array();

		echo json_encode($data_map);
	}

	public function simpan() {
		$inputs = $this->input->post();
		$save = $this->mst_farmasi_model->simpanMapUnitGudangPrinter($inputs);
		header('Content-Type: application/json');
		echo json_encode($save);
	}

}

/* End of file map_gudang_unit.php */
/* Location: ./application/controllers/map_gudang_unit.php */