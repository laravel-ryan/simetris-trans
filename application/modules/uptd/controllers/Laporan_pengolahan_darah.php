<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_pengolahan_darah extends MY_Controller
{
	private $kode_mapping = array();

	public function __construct()
	{
		parent::__construct();

		$this->load->helper(array('uptd_helper'));
		$this->load->helper('pelayanan_irj_helper', 'menu_helper');
		$this->load->library('form_validation');
		$model_list = array('menu_model', 'uptd/laporan_pengolahan_darah_model');
		$this->load->model($model_list);
		$this->kode_mapping = array('titleMenu' => 'LAPORAN PENGOLAHAN DARAH');
		$this->menu['top_menu'] = TRUE;
	}

	public function index()
	{
		$data['kodeMapping'] = $this->kode_mapping;
		$data['header'] = $this->load_header();
		$this->render('uptd/view_laporan_pengolahan_darah', '', $this->menu);
	}

	public function load_header()
	{
		$header_list = array(
			'NO.',
			'Barcode',
			'No. Kantong',
			'Tanggal Aftap',
			'Tanggal Mutasi Terakhir',
			'Golongan Darah',
			'Rhesus',
			'Jenis Darah',
		);
		return $header_list;
	}

	public function load_data()
	{
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);

		if ((!empty($_POST['inputTglAwalPengolahan']) && !empty($_POST['inputTglAkhirPengolahan'])) || !empty($_POST['inputNoBarcode']) || !empty($_POST['inputNoKantong'])) {
			$response['valid'] = true;
			$data_result = $this->laporan_pengolahan_darah_model->loadData($this->input->post());
			if ($data_result) {
				$data_rows = $data_result->result();
				foreach ($data_rows as $key => $value) {
					$tgl_pengolahan =  date('d-m-Y', strtotime($value->tgl_pengolahan));
					$tpld_tgl_penerimaan =  date('d-m-Y', strtotime($value->tgl_aftap));
					$response['data'][] = array(
						'TGL_AFTAP' => $tpld_tgl_penerimaan,
						'TGL_PENGOLAHAN' => $tgl_pengolahan,
						'BARCODE' => $value->barcode,
						'KANTONG' => $value->nomor_kantong,
						'A' => $value->gol_a,
						'B' => $value->gol_b,
						'O' => $value->gol_o,
						'AB' => $value->gol_ab,
						'RH' => $value->rh,
						'PRC' => $value->prc,
						'TC' => $value->tc,
						'FFP' => $value->ffp,
						'AHF' => $value->ahf,
						'TA' => $value->ta,
						'FP' => $value->fp,
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan kriteria pencarian';
		}
		echo json_encode($response);
	}
	public function load_data_excel()
	{
		$this->load->library('excel');
		$response = array(
			'valid' => false,
			'fileName' => $this->kode_mapping['titleMenu'] . '.xls',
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
		if ((!empty($_POST['inputTglAwalPengolahan']) && !empty($_POST['inputTglAkhirPengolahan'])) || !empty($_POST['inputNoKantong']) || !empty($_POST['inputNoBarcode'])) {
			$response['valid'] = true;
			$data_result = $this->laporan_pengolahan_darah_model->loadData($this->input->post());
			if ($data_result) {
				$data_rows = $data_result->result();
				foreach ($data_rows as $row => $value) {
					$tgl_aftap =  date('d-m-Y', strtotime($value->tgl_aftap));
					$tgl_pengolahan =  date('d-m-Y', strtotime($value->tgl_pengolahan));
					$response['data'][] = array(
						($row + 1),
						$value->barcode,
						$value->nomor_kantong,
						$tgl_aftap,
						$tgl_pengolahan,
						$value->golongan,
						$value->rh,
						$value->tipe,
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan kriteria pencarian';
		}

		$max_data = 4 + count($response['data']);
		$range_order = 'A4:' . 'H' . $max_data;
		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:K1');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:K2');
		$this->excel->getActiveSheet()->setCellValue('A1', $this->kode_mapping['titleMenu']);
		$this->excel->getActiveSheet()->setCellValue('A2', $_POST['inputTglAwalPengolahan'] . ' s/d ' . $_POST['inputTglAkhirPengolahan']);
		$this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$this->excel->getActiveSheet()->getStyle('A1:K1')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A2:K2')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->getStyle('A4:K4')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A4:K4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->getStyle($range_order)->applyFromArray($response['style']);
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
