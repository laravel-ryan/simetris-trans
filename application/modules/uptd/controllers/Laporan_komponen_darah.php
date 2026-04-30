<?php

/**
 * @author M Umar Al Hafidz
 * @since 29/03/2021
 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class laporan_komponen_darah extends MY_Controller {

	private $kodeMapping = array();

	public function __construct() {
		parent::__construct();
		$model = array(
			'menu_model',
			'uptd/laporan_komponen_darah_model',
		);
		$this->load->helper(array('uptd_helper'));
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->kode_mapping = array(
			'title_menu' => 'LAPORAN DISTRIBUSI KOMPONEN DARAH'
		);
	}

	public function index() {
		$this->menu['active'] = 3;
		$data['kodeMapping'] = $this->kode_mapping;
		$this->render('view_laporan_komponen_darah', $data, $this->menu, FALSE);
	}
	public function get_detail() {
		$filter = $this->input->post();
		if(!isset($filter['filterDistribusi']) && !isset($filter['filterPermintaan'])) {
			echo json_encode(null);
		} 
		// $res = dateReverse($filter['tgl_awal_distribusi']);
		$res = $this->laporan_komponen_darah_model->getLaporanKomponenDarah($filter);
		if ($res) {
			echo json_encode($res);
		} else {
			echo json_encode(null);
		}
	}
	public function load_data_excel() {
		$this->load->library('excel');
		$response = array(
			'valid' => false,
			'fileName' => 'LAPORAN DISTRIBUSI KOMPONEN DARAH.xls',
			'style' => array(
				'borders' => array(
					'allborders' => array(
						'style' => PHPExcel_Style_Border::BORDER_THIN
					)
				)
			),
			'tglDistribusi' => '',
			'tglPermintaan' => '',
			'data' => array(),
			'msg' => ''
		);

		$filter = $this->input->post();
		if (!empty($filter['filterDistribusi']) || !empty($filter['filterPermintaan'])) {
			$response['valid'] = true;
			if ($filter['filterDistribusi'] == 'on'){
				$response['tglDistribusi']  = ''.$filter['tgl_awal_distribusi'].' s/d '.$filter['tgl_akhir_distribusi'].'';
			}
			if ($filter['filterPermintaan'] === 'on'){
				$response['tglPermintaan'] =  ''.$filter['tgl_awal_permintaan'].' s/d '.$filter['tgl_akhir_permintaan'].'';
			}
			$namaGolonganDarah = 'Semua Golongan Darah';
			if(!empty($filter['golonganDarah'])) {
				$kodeGolonganDarah = $filter['golonganDarah'];
				$namaGolonganDarah = $this->laporan_komponen_darah_model->getGolonganDarahById($kodeGolonganDarah);
			}


			$dataResult = $this->laporan_komponen_darah_model->getLaporanKomponenDarah($filter);
			if ($dataResult) {
				foreach ($dataResult as $row => $value) {
					$response['data'][] = array(
						($row + 1),						
						$value->RUANG,
						$value->WHOLE_BLOOD,
						$value->PACKED_RED_CELLS,
						$value->THROMBOCYTE_CONCENTRATE,
						$value->FRESH_FROZEN_PLASMA,
						$value->APHERESIS,
						$value->WASHED_RED_CELL,
						$value->PLASMA_KONVALESEN,
						$value->PRC_LEUCODEPLETED,			
						$value->TOTAL,
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan kriteria pencarian';
		}

		$countData = count($response['data']);
		$this->excel->getActiveSheet()->setCellValue('A1', "LAPORAN DISTRIBUSI KOMPONEN DARAH");
		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:J1');
		$this->excel->getActiveSheet()->getStyle('A1:J1')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:C3');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A4:C4');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A5:C5');
		$this->excel->setActiveSheetIndex(0)->mergeCells('D3:J3');
		$this->excel->setActiveSheetIndex(0)->mergeCells('D4:J4');
		$this->excel->setActiveSheetIndex(0)->mergeCells('D5:J5');

		$this->excel->getActiveSheet()->setCellValue('A3', "Tanggal Distribusi");
		$this->excel->getActiveSheet()->setCellValue('A4', "Tanggal Permintaan");
		$this->excel->getActiveSheet()->setCellValue('A5', "Golongan Darah");
		$this->excel->getActiveSheet()->setCellValue('A6', "Tanggal Cetak");
		$this->excel->getActiveSheet()->setCellValue('D3', $response['tglDistribusi'] );
		$this->excel->getActiveSheet()->setCellValue('D4', '');
		$this->excel->getActiveSheet()->setCellValue('D5', $namaGolonganDarah);
		$this->excel->getActiveSheet()->setCellValue('D6', date('d-m-Y H:i'));

		$this->excel->getActiveSheet()->getStyle('A8:K8')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A8:K8')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$rangeBorder = 'A8:' . 'K' . ($countData+8);
		$this->excel->getActiveSheet()->getStyle( $rangeBorder )->applyFromArray($response['style']);

		$this->excel->getActiveSheet()->setCellValue('A8', "NO");
		$this->excel->getActiveSheet()->setCellValue('B8', "Ruang");
		$this->excel->getActiveSheet()->setCellValue('C8', "WB");
		$this->excel->getActiveSheet()->setCellValue('D8', "PRC");
		$this->excel->getActiveSheet()->setCellValue('E8', "TC");
		$this->excel->getActiveSheet()->setCellValue('F8', "FFP");
		$this->excel->getActiveSheet()->setCellValue('G8', "Apheresis");
		$this->excel->getActiveSheet()->setCellValue('H8', "WRC");
		$this->excel->getActiveSheet()->setCellValue('I8', "PK");
		$this->excel->getActiveSheet()->setCellValue('J8', "PRC LEUCODEPLETED");
		$this->excel->getActiveSheet()->setCellValue('K8', "TOTAL");

		$this->excel->getActiveSheet()->getStyle('A8:K8')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->fromArray($response['data'], NULL, 'A9');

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
		
		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="' . $response['fileName'] . '"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
		die;
	}
}
