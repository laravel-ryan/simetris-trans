<?php

/**
 * @author M Umar Al Hafidz
 * @since 14/06/2021
 */

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class laporan_product_release extends MY_Controller {

	public function __construct() {
		parent::__construct();

		$this->load->helper(array('uptd_helper'));
		$this->load->helper('pelayanan_irj_helper', 'menu_helper');
		$this->load->library('form_validation');
		$model = array('menu_model','uptd/trans_product_release_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$this->render('uptd/view_laporan_product_release', '', $this->menu);
	}

	function cariLaporan() {
		$response = array(
			'valid' => false,
			'msg' => ''
		);
		$data_array = array();
		$inputs = $this->input->post();
		$dataResult = $this->trans_product_release_model->getLaporanPengiriman($inputs);
		if ($dataResult) {
			$response['valid'] = true;
			foreach ($dataResult as $row => $value) {
				$durasi = '';
				if($value->tpld_durasi_aftap){
					$durasi = $value->tpld_durasi_aftap." menit";
				}
				$response['data'][] = array(
					$value->tgl_release,
					$value->dtkldu_kode_labu,
					$value->tpld_kode_fisik,
					$value->goldar_rhesus,
					$value->tgl_penerimaan,
					$durasi,
					$value->tgl_olah_darah,				
					$value->rjdrh_nama,
					$value->dtkldu_volume_verif,
					$value->jenis_release,
					$value->dtkldu_ket_release,
					$value->pegawai_release,
					$value->pegawai_cek,
				);
			}
		}else{
			$response['data'] = null;
			$response['msg'] = 'Data tidak ditemukan';
		}
		echo json_encode($response);
	}

	public function load_data_excel() {
		$this->load->library('excel');
		$response = array(
			'valid' => false,
			'fileName' =>'LAPORAN PRODUCT RELEASE_'.date('Y-m-d_H-i-s').'.xls',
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
		$data = $this->input->post();
		if ($data) {
			$response['valid'] = true;
			$dataResult = $this->trans_product_release_model->getLaporanPengiriman($data);
			if ($dataResult) {
				foreach ($dataResult as $row => $value) {
					$durasi = '';
					if($value->tpld_durasi_aftap){
						$durasi = $value->tpld_durasi_aftap." menit";
					}
					$response['data'][] = array(
						($row + 1),
						$value->tgl_status_release,
						$value->jam_status_release,
						$value->dtkldu_kode_labu,
						$value->tpld_kode_fisik,
						$value->goldar_rhesus,
						$value->tgl_penerimaan,
						$durasi,
						$value->tgl_olah_darah,				
						$value->rjdrh_nama,
						$value->dtkldu_volume_verif,
						$value->jenis_release,
						$value->dtkldu_ket_release,
						$value->pegawai_release,
						$value->pegawai_cek,
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		$countData = count($response['data']);
		$this->excel->getActiveSheet()->setCellValue('A1', "UPTD ".RS_NAMA_CAPS."");
		$this->excel->getActiveSheet()->setCellValue('A2', "LAPORAN PRODUCT RELEASE");
		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:O1');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:O2');
		$this->excel->getActiveSheet()->getStyle('A1:O1')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A2:O2')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getStyle('A4:O4')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A4:O4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$rangeBorder = 'A4:' . 'O' . ($countData+4);
		$this->excel->getActiveSheet()->getStyle( $rangeBorder )->applyFromArray($response['style']);

		$this->excel->getActiveSheet()->setCellValue('A4', "No.");
		$this->excel->getActiveSheet()->setCellValue('B4', "Tanggal");
		$this->excel->getActiveSheet()->setCellValue('C4', "Jam");
		$this->excel->getActiveSheet()->setCellValue('D4', "No. Barcode");
		$this->excel->getActiveSheet()->setCellValue('E4', "No. Kantong");
		$this->excel->getActiveSheet()->setCellValue('F4', "Gol. Darah");
		$this->excel->getActiveSheet()->setCellValue('G4', "Tgl & Jam AFTAP");
		$this->excel->getActiveSheet()->setCellValue('H4', "Durasi AFTAP (menit)");
		$this->excel->getActiveSheet()->setCellValue('I4', "Tgl & Jam Olah");		
		$this->excel->getActiveSheet()->setCellValue('J4', "Jenis Komponen");
		$this->excel->getActiveSheet()->setCellValue('K4', "Volume (ml)");
		$this->excel->getActiveSheet()->setCellValue('L4', "Status");	
		$this->excel->getActiveSheet()->setCellValue('M4', "Alasan Hold/Reject");
		$this->excel->getActiveSheet()->setCellValue('N4', "Petugas Release");	
		$this->excel->getActiveSheet()->setCellValue('O4', "Dicek Oleh");

		$this->excel->getActiveSheet()->getStyle('A4:O4')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->fromArray($response['data'], NULL, 'A5');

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
		$this->excel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
		
		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="' . $response['fileName'] . '"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
		die;
	}
}

/*
 * End of file laporan_uji_saring_infeksi_menular_lewat_transfusi_darah.php
 * Location: /application/modules/uptd/controllers/
 */