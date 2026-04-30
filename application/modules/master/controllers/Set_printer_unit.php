<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Set_printer_unit extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model(array('menu_model', 'master/set_printer_unit_model'));
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$this->menu['active'] = 3;
		$data = array();
		$printer = $this->set_printer_unit_model->get_by('REF_PRINTER',"RPRINT_ISAKTIF = '1'",false, array('sortBy' => array('RPRINT_KODE' => 'asc')));
		$dokumen = $this->set_printer_unit_model->get_by('REF_CETAK_DOK',"RCDOK_ISAKTIF = '1'",false, array('sortBy' => array('RCDOK_NAMA' => 'asc')));
		$unitSatker = $this->set_printer_unit_model->get_by('MST_UNIT',"LENGTH(MSU_KODE) = 6 AND MSU_ISAKTIF = '1'",false, array('sortBy' => array('MSU_NAMA' => 'asc')));
		$unitInstalasi = $this->set_printer_unit_model->get_by('MST_UNIT_INSTALASI',"MINS_LEVEL = '3' AND MINS_ISAKTIF = '1'",false, array('sortBy' => array('MINS_NAMA' => 'asc')));
		$allPrinter = $allDokumen = $allUnit = $allUnitInstalasi = array();
		foreach ($printer as $row) {
			$allPrinter[] = $row->RPRINT_KODE.' ~ '.$row->RPRINT_IPADDR;
		}
		foreach ($dokumen as $row) {
			$allDokumen[] = $row->RCDOK_KODE.' ~ '.$row->RCDOK_NAMA;
		}
		foreach ($unitSatker as $row) {
			$allUnit[] = strtoupper($row->MSU_KODE.' ~ '.$row->MSU_NAMA);
		}
		foreach ($unitInstalasi as $row) {
			$allUnitInstalasi[] = strtoupper($row->MINS_KODE.' ~ '.$row->MINS_NAMA);
		}
		$data['allPrinter'] = json_encode($allPrinter);
		$data['allDokumen'] = json_encode($allDokumen);
		$data['allUnit'] = json_encode($allUnit);
		$data['allUnitInstalasi'] = json_encode($allUnitInstalasi);
		$this->render('master/view_set_printer_unit', $data, $this->menu);
	}

	public function load() {
		$allPrinterUnit = $this->set_printer_unit_model->getAllPrinterUnit();
		foreach ($allPrinterUnit as &$row) {
			$row->UNIT_INSTALASI = strtoupper($row->MST_UNIT_INSTALASI_MINS_KODE.' ~ '.$row->MINS_NAMA);
			$row->UNIT_SATKER = strtoupper($row->MST_UNIT_MSU_KODE.' ~ '.$row->MSU_NAMA);
			$row->PRINTER = strtoupper($row->REF_PRINTER_RPRINT_KODE.' ~ '.$row->RPRINT_NAMA);
			$row->DOKUMEN = strtoupper($row->REF_CTK_DOK_RCDOK_KODE.' ~ '.$row->RCDOK_NAMA);
		}
		echo json_encode($allPrinterUnit);
	}

	public function simpan() {
		$printer_unit = $this->input->post('printer_unit');
		$edited = $this->input->post('edited');
		$deleted = $this->input->post('deleted');
		$res = $this->set_printer_unit_model->simpanPrinterUnit($printer_unit, $edited, $deleted);
		$this->log_activity('master simpan set printer per unit', serialize($res), $this->session->userdata('username'), 'Master Set Printer Unit', 'Farmasi', $_SERVER['REMOTE_ADDR'], $res['status']);
		echo json_encode($res);
	}

}

/* End of file set_printer_unit.php */
/* Location: ./controllers/set_printer_unit.php */