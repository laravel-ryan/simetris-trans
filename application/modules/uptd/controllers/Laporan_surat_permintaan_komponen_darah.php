<?php

/**
 * @author Yuridibp
 * @since 13/04/2018
 */

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class laporan_surat_permintaan_komponen_darah extends MY_Controller {
	private $kodeMapping = array();
	public function __construct(){
		parent::__construct();
		$this->menu['top_menu'] = TRUE;
		$this->kodeMapping = array(
			'titleMenu' => 'LAPORAN SURAT PERMINTAAN KOMPONEN DARAH'
			);
		$model = array(
			'menu_model',
			'uptd/laporan_surat_permintaan_komponen_darah_model',
			);
		$this->load->model($model);
	}

	public function index() {
		$this->menu['active'] = 3;
		$data['kodeMapping'] = $this->kodeMapping;
		$data['header'] = $this->load_header();
		$this->render('uptd/view_laporan_surat_permintaan_komponen_darah', $data, $this->menu, false);
	}

	public function load_header(){
		$header = array(
			'NO.',
			'TGL WO',
			'NO RM',
			'NAMA',
			'GOL DARAH',
			'RHESUS',
			'BANGSAL',
			'KOMPONEN',
			'JUMLAH DITERIMA',
			'JUMLAH PERMINTAAN',
			'JAM PENERIMAAN',
			'PENERIMA',
			);
		return $header;
	}

	function cariData() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
			);

		if (!empty($_POST['inputCariGoldar']) || !empty($_POST['inputCariKomponen']) || !empty($_POST['inputStatus']) || !empty($_POST['inputCariNoRm']) || !empty($_POST['inputCariTglAwal']) && !empty($_POST['inputCariTglAkhir'])) {

			$response['valid'] = true;
			$data = $this->laporan_surat_permintaan_komponen_darah_model->cariLaporanModel($this->input->post());
			if ($data) {
				$x = $data->result();
				foreach ($x as $key => $val) {
					$TANGGAL_REQUEST = date('d-m-y', strtotime($val->TGL_REQ));
					if($_POST['inputStatus']!='3'){
						$JAM_REQUEST = date('h:i:s A', strtotime($val->JAM_REQ)); 
					}
					else{
						$JAM_REQUEST = ' '; 
					}
					$response['data'][] = array(
						'TGL_REQ' => $TANGGAL_REQUEST,
						'JAM_REQ' => $JAM_REQUEST,
						'BANGSAL' => $val->BANGSAL,
						'NO_RM' => $val->NO_RM,
						'NAMA' => $val->NAMA,
						'KELAS' => $val->KELAS,
						'RHESUS' => $val->RHESUS,
						'GOLDAR' => $val->GOLDAR,
						'PENGAMBIL' => $val->PENGAMBIL,
						'KOMPONEN' => $val->KOMPONEN,
						'JUMLAH' => $val->JUMLAH_PERMINTAAN,
						'PERMINTAAN' => $val->JUMLAH_DITERIMA,
						);
				}

			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		}
		else{
			$response['msg'] = 'Data tidak valid, silahkan memasukkan kriteria pencarian';
		}
		echo json_encode($response);
	}
	public function load_data_excel() {
		$this->load->library('excel');
		$response = array(
			'valid' => false,
			'fileName' => $this->kodeMapping['titleMenu'] . '.xls',
			'header' => $this->load_header(),
			'style' => array(
				'borders' => array(
					'allborders' => array(
						'style' => PHPExcel_Style_Border::BORDER_THIN
						)
					)
				),
			'data' => array(),
			'msg' => ''
			);
		if (!empty($_GET['inputCariGoldar']) || !empty($_GET['inputCariKomponen']) || !empty($_GET['inputStatus']) || !empty($_GET['inputCariNoRm']) || !empty($_GET['inputCariTglAwal']) && !empty($_GET['inputCariTglAkhir'])) {
			$response['valid'] = true;
			$data = $this->laporan_surat_permintaan_komponen_darah_model->cariLaporanModel($this->input->get());
			if ($data) {
				$x = $data->result();
				foreach ($x as $row => $val) {
					$TANGGAL_REQUEST = date('d-m-y', strtotime($val->TGL_REQ));
					if($_GET['inputStatus']!='3'){
						$JAM_REQUEST = date('h:i:s A', strtotime($val->JAM_REQ)); 
					}
					else{
						$JAM_REQUEST = ' '; 
					}
					$response['data'][] = array(
						($row + 1),
						$TANGGAL_REQUEST,
						$val->NO_RM,
						$val->NAMA,
						$val->GOLDAR,
						$val->RHESUS,
						$val->BANGSAL,
						$val->KOMPONEN,
						$val->JUMLAH_DITERIMA,
						$val->JUMLAH_PERMINTAAN,
						$JAM_REQUEST,
						str_replace("=", "-", $val->PENGAMBIL),
						);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan kriteria pencarian';
		}


		$maxData = 4 + count($response['data']);
		$rangeOrder = 'A4:' . 'L' . $maxData;
		$this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
		$this->excel->getActiveSheet()->setCellValue('A1', $this->kodeMapping['titleMenu']);
		$this->excel->getActiveSheet()->setCellValue('A2', $_GET['inputCariTglAwal'].' s/d '.$_GET['inputCariTglAkhir']);
		$this->excel->getActiveSheet()->getStyle('A1:M1')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A2:M2')->getFont()->setBold(true);
		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:L1');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:L2');
		$this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->getStyle('A4:O4')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A4:O4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->getStyle($rangeOrder)->applyFromArray($response['style']);
		// $this->excel->getActiveSheet()->setTitle($this->kodeMapping['titleMenu']);
		// $this->excel->getActiveSheet()->setTitle($_GET['inputTglAwalPengolahan'].' s/d '.$_GET['inputTglAkhirPengolahan']);

		$this->excel->getActiveSheet()->setCellValueExplicit('A2',$_GET['inputCariTglAwal'].' s/d '.$_GET['inputCariTglAkhir']);
		$this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$this->excel->getActiveSheet()->fromArray($response['header'], NULL, 'A4');
		$this->excel->getActiveSheet()->fromArray($response['data'], NULL, 'A5');
		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="' . $response['fileName'] . '"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
	}
}
