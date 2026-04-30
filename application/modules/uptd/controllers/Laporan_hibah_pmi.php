<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');
/**
* 
*/
class Laporan_hibah_pmi extends MY_Controller
{
	private $kodeMapping = array();

	public function __construct() {
		parent::__construct();

		$this->load->helper(array('uptd_helper'));
		$this->load->helper('pelayanan_irj_helper', 'menu_helper');
		$this->load->library('form_validation');
		$model = array('menu_model', 'uptd/laporan_hibah_pmi_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->kodeMapping = array(
			'titleMenu' => 'LAPORAN HASIL SKRINING'
		);
	}

	public function index() {
		$this->render('uptd/view_laporan_hibah_pmi', '', $this->menu);
	}

	public function load_data()
	{
		$response = array(
				'valid' => false,
				'data' =>array(),
				'msg' => ''
			);
		
		if ((!empty($_POST['inputTglAwalPenerimaan']) && !empty($_POST['inputTglAkhirPenerimaan'])) || !empty($_POST['inputNoBarcode']) || !empty($_POST['inputNoKantong'])) {
			
			$response['valid'] = true;
			$dataResult = $this->laporan_hibah_pmi_model->loadData($this->input->post())->result();
			if (!empty($dataResult)) {
				foreach ($dataResult as $key => $value) {
					$TGL_PENERIMAAN =  date('d-m-Y', strtotime($value->TGL_PENERIMAAN));
					$TGL_AFTAF =  date('d-m-Y', strtotime($value->TGL_AFTAF));
					$TGL_ED =  date('d-m-Y', strtotime($value->TGL_ED));
					$GOLONGAN_DARAH_RHESUS = $value->GOLDAR_NAMA." ".$value->RHESUS;
					$response['data'][] = array(
						'TGL_PENERIMAAN' => $TGL_PENERIMAAN,
						// 'NOMR' => $value->NOMR,
						'NAMA_PENERIMA' => $value->NAMA_PEG_TERIMA,
						'NOMOR_KANTONG' => $value->TPLD_KODE_FISIK,
						'BARCODE' => $value->TPLD_KODE_LABU,
						// 'JENIS_KANTONG' => $value->JNS_KANT_DARAH_NAMA,
						'JENIS_KOMPONEN' => $value->JENIS_DARAH_NAMA,
						'TGL_AFTAF' => $TGL_AFTAF,
						'GOLONGAN_DARAH_RHESUS' => $GOLONGAN_DARAH_RHESUS,
						'TGL_ED' => $TGL_ED,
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

	public function load_header() {
		$header = array(
			'NO.',
			'TGL PENERIMAAN',
			// 'NO.RM',
			'NAMA PENERIMA',
			'NOMOR KANTONG',
			'BARCODE',
			// 'JENIS KANTONG',
			'JENIS KOMPONEN',
			'TGL AFTAF',
			'GOLONGAN DARAH',
			'TGL ED',
		);
		return $header;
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
		if ((!empty($_GET['inputTglAwalPenerimaan']) && !empty($_GET['inputTglAkhirPenerimaan'])) || !empty($_GET['inputNoBarcode']) || !empty($_GET['inputNoKantong'])) {
			$response['valid'] = true;
			$dataResult = $this->laporan_hibah_pmi_model->loadData($this->input->get())->result();
			if (!empty($dataResult)) {
				foreach ($dataResult as $row => $value) {
					$TGL_PENERIMAAN =  date('d-m-Y', strtotime($value->TGL_PENERIMAAN));
					$TGL_AFTAF =  date('d-m-Y', strtotime($value->TGL_AFTAF));
					$TGL_ED =  date('d-m-Y', strtotime($value->TGL_ED));
					$GOLONGAN_DARAH_RHESUS = $value->GOLDAR_NAMA." ".$value->RHESUS;
					$response['data'][] = array(
						($row + 1),
						$TGL_PENERIMAAN,
						// $value->NOMR,
						$value->NAMA_PEG_TERIMA,
						$value->TPLD_KODE_FISIK,
						$value->TPLD_KODE_LABU,
						// $value->JNS_KANT_DARAH_NAMA,
						$value->JENIS_DARAH_NAMA,
						$TGL_AFTAF,
						$GOLONGAN_DARAH_RHESUS,
						$TGL_ED,
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan kriteria pencarian';
		}

		$maxData = 4 + count($response['data']);
		$rangeOrder = 'A4:' . 'I' . $maxData;
		/*$this->excel->setActiveSheetIndex(0)->mergeCells('A2:O2');*/
		$this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		$this->excel->getActiveSheet()->setCellValue('A1', $this->kodeMapping['titleMenu']);
		$this->excel->getActiveSheet()->setCellValue('A2', $_GET['inputTglAwalPenerimaan'].' s/d '.$_GET['inputTglAkhirPenerimaan']);
		$this->excel->getActiveSheet()->getStyle('A1:I1')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A2:I2')->getFont()->setBold(true);
		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:I1');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:I2');
		$this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->getStyle('A4:I4')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A4:I4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->getStyle($rangeOrder)->applyFromArray($response['style']);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$this->excel->getActiveSheet()->fromArray($response['header'], NULL, 'A4');
		$this->excel->getActiveSheet()->fromArray($response['data'], NULL, 'A5');
		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="' . $response['fileName'] . '"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
		die;
	}
	
}
?>