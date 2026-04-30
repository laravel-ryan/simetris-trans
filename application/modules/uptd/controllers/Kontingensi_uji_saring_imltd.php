<?php

/**
 * @author Deffi Alfiani M
 * @since 05/03/2024
 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class kontingensi_uji_saring_imltd extends MY_Controller {

	private $kodeMapping = array();

	public function __construct() {
		parent::__construct();
		$model = array(
			'menu_model',
			'uptd/trans_hasil_skrinning_model',
			'uptd/kontingensi_uji_saring_imltd_model'
		);
		$this->load->helper(array('uptd_helper'));
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->kodeMapping = array(
			'titleMenu' => 'KONTINGENSI UJI SARING IMLTD'
		);
	}

	public function index() {
		$this->menu['active'] = 3;
		$data['kodeMapping'] = $this->kodeMapping;
		$data['header'] = $this->load_header();
		$this->render('view_kontingensi_uji_saring_imltd', $data, $this->menu, FALSE);
	}

	public function load_header() {
		$header = array(
			'NO.',
			'NO. BARCODE',
			'NO. KANTONG',
			'NAMA PENDONOR',
			'TANGGAL LAHIR',
			'TANGGAL SKRINING',
		);
		$dataResultRefSkrinning = $this->trans_hasil_skrinning_model->loadRefSkrinning();
		if ($dataResultRefSkrinning) {
			foreach ($dataResultRefSkrinning->result() as $value) {
				$header[] = 'STATUS ' . $value->NAMA;
			}
		}
		return $header;
	}

	public function load_data() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if ((!empty($_POST['inputTglAwalAFTAPKontingensi']) && !empty($_POST['inputTglAkhirAFTAPKontingensi'])) ||
				(!empty($_POST['inputTglAwalSkrinningKontingensi']) && !empty($_POST['inputTglAkhirSkrinningKontingensi'])) ||
				!empty($_POST['inputGoldarKontingensi']) || !empty($_POST['inputRhesusKontingensi']) ||
				!empty($_POST['inputJenisKelaminKontingensi']) || !empty($_POST['inputUsiaKontingensi']) ||
				!empty($_POST['inputDonorKontingensi']) || !empty($_POST['inputPendonorKontingensi'])) {
			$response['valid'] = true;
			$dataResult = $this->kontingensi_uji_saring_imltd_model->loadData($this->input->post());
			if ($dataResult) {
				// foreach ($dataResult->result() as $i => $value) {
				// 	$value->NO = ($i+1);
				// 	$tgl_skrinning = explode(',', $value->TGL_SKRINNING);
				// 	$date=date_create($tgl_skrinning[0]);
				// 	$jam = date_format($date," H:i");
				// 	$tgl = date_format($date," d/m/Y");
				// 	// $cleanKode = str_replace("0","",$value->KODE_REF_SKRINNING);
				// 	$cleanKode = str_replace("0","",$value->URUT);
				// 	$kode = explode(',', $cleanKode);					
				// 	$status_hasil = array('-', '-', '-', '-');
				// 	$nilai_hasil =  array('-', '-', '-', '-');
				// 	$status = explode(',', $value->STATUS_HASIL);
				// 	$nilai = explode(',', $value->NILAI);
				// 	$metode = (int)$_POST['selectMetode'];
				// 	foreach ($kode as $k => $v) {
				// 		if ($metode===2){
				// 			$idx = ((int)$v)-5;
				// 			$status_hasil[$idx] = $status[$k];
				// 			$nilai_hasil[$idx] =  (float)$nilai[$k];
				// 		}else{
				// 			$idx = ((int)$v)-1;
				// 			$status_hasil[$idx] = $status[$k];
				// 			$nilai_hasil[$idx] =  (float)$nilai[$k];
				// 		}
						
				// 	}
				// 	$response['data'][] = array(
				// 		"NO" => $value->NO,
				// 		'TGL_SKRINNING' => $tgl,
				// 		'JAM_SKRINNING' => $jam,
				// 		'KODE_LABU' => $value->KODE_LABU,
				// 		'NO_FISIK' => $value->NO_FISIK,
				// 		'GOLDAR' => $value->GOLONGAN_DARAH,
				// 		'HASIL1' => $status_hasil[0],
				// 		'HASIL2' => $status_hasil[1],
				// 		'HASIL3' => $status_hasil[2],
				// 		'HASIL4' => $status_hasil[3],
				// 		'NILAI1' => $nilai_hasil[0],
				// 		'NILAI2' => $nilai_hasil[1],
				// 		'NILAI3' => $nilai_hasil[2],
				// 		'NILAI4' => $nilai_hasil[3],						
				// 		'DIPERIKSA_OLEH'=> $value->PEGAWAI_PERIKSA,
				// 		'DICEK_OLEH'=> $value->PEGAWAI_CEK
				// 	);
				// }
				$response['data'] = $dataResult->row();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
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
		$metode = 1;
		if (!empty($_GET['selectMetode'])) {$metode = (int)$_GET['selectMetode'];}
		if ($metode === 1){
			$hasil1= "SIFILIS";
			$hasil2= "HBsAg";
			$hasil3= "ANTI HCV";
			$hasil4= "HIV Ag/Ab";
		}else{
			$hasil1= "Ultrio Elite";
			$hasil2= "dHIV";
			$hasil3= "dHBV";
			$hasil4= "dHCV";
		}
		if ((!empty($_POST['inputTglAwalAFTAPKontingensi']) && !empty($_POST['inputTglAkhirAFTAPKontingensi'])) ||
				(!empty($_POST['inputTglAwalSkrinningKontingensi']) && !empty($_POST['inputTglAkhirSkrinningKontingensi'])) ||
				!empty($_POST['inputGoldarKontingensi']) || !empty($_POST['inputRhesusKontingensi']) ||
				!empty($_POST['inputJenisKelaminKontingensi']) || !empty($_POST['inputUsiaKontingensi']) ||
				!empty($_POST['inputDonorKontingensi']) || !empty($_POST['inputPendonorKontingensi'])) {
			$response['valid'] = true;
			$dataResult = $this->kontingensi_uji_saring_imltd_model->loadData($this->input->get());
			if ($dataResult) {
				$response['data'] = $dataResult->row();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan kriteria pencarian';
		}

		$countData = count($response['data']);
		$this->excel->getActiveSheet()->setCellValue('A1', "TABEL KONTINGENSI UJI SARING IMLTD");
		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:R1')->setsize(14);
		$this->excel->getActiveSheet()->getStyle('A1:R1')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->setCellValue('A2', "Tanggal & Jam AFTAP");
		$this->excel->getActiveSheet()->setCellValue('A3', "Tanggal & Jam Skrining");
		$this->excel->getActiveSheet()->setCellValue('A4', "Golongan Darah");
		$this->excel->getActiveSheet()->setCellValue('A5', "Rhesus");
		$this->excel->getActiveSheet()->setCellValue('A6', "Jenis kelamin");
		$this->excel->getActiveSheet()->setCellValue('A7', "Usia");
		$this->excel->getActiveSheet()->setCellValue('A8', "Jenis Donor");
		$this->excel->getActiveSheet()->setCellValue('A9', "Jenis Pendonor");

		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:B2');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:B3');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A4:B4');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A5:B5');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A6:B6');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A7:B7');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A8:B8');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A9:B9');

		$this->excel->getActiveSheet()->getStyle('A2:B2')->getFont()->setBold(true)->setsize(10);
		$this->excel->getActiveSheet()->getStyle('A3:B3')->getFont()->setBold(true)->setsize(10);
		$this->excel->getActiveSheet()->getStyle('A4:B4')->getFont()->setBold(true)->setsize(10);
		$this->excel->getActiveSheet()->getStyle('A5:B5')->getFont()->setBold(true)->setsize(10);
		$this->excel->getActiveSheet()->getStyle('A6:B6')->getFont()->setBold(true)->setsize(10);
		$this->excel->getActiveSheet()->getStyle('A7:B7')->getFont()->setBold(true)->setsize(10);
		$this->excel->getActiveSheet()->getStyle('A8:B8')->getFont()->setBold(true)->setsize(10);
		$this->excel->getActiveSheet()->getStyle('A9:B9')->getFont()->setBold(true)->setsize(10);

		$this->excel->setActiveSheetIndex(0)->mergeCells('C2:F2');
		$this->excel->setActiveSheetIndex(0)->mergeCells('C3:F3');
		$this->excel->setActiveSheetIndex(0)->mergeCells('C4:F4');
		$this->excel->setActiveSheetIndex(0)->mergeCells('C5:F5');
		$this->excel->setActiveSheetIndex(0)->mergeCells('C6:F6');
		$this->excel->setActiveSheetIndex(0)->mergeCells('C7:F7');
		$this->excel->setActiveSheetIndex(0)->mergeCells('C8:F8');
		$this->excel->setActiveSheetIndex(0)->mergeCells('C9:F9');

		$this->excel->getActiveSheet()->setCellValue('C2', ""  . $_POST['inputTglAwalAFTAPKontingensi'] . " s/d " . $_POST['inputTglAkhirAFTAPKontingensi']);
		$this->excel->getActiveSheet()->setCellValue('C3', $_POST['inputTglAwalSkrinningKontingensi'] . ' s/d ' . $_POST['inputTglAkhirSkrinningKontingensi']);
		$this->excel->getActiveSheet()->setCellValue('C4', $_POST['input']);
		$this->excel->getActiveSheet()->setCellValue('C5', $_POST['input']);
		$this->excel->getActiveSheet()->setCellValue('C6', $_POST['input']);
		$this->excel->getActiveSheet()->setCellValue('C7', $_POST['input']);
		$this->excel->getActiveSheet()->setCellValue('C8', $_POST['input']);
		$this->excel->getActiveSheet()->setCellValue('C9', $_POST['input']);
		$this->excel->getActiveSheet()->getStyle('A2:F9')->applyFromArray($response['style']);

		// $this->excel->getActiveSheet()->getStyle('A3:P3')->getFont()->setBold(true);
		// $this->excel->getActiveSheet()->getStyle('A3:P3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		// $rangeBorder = 'A3:' . 'P' . ($countData+4);
		// $this->excel->getActiveSheet()->getStyle( $rangeBorder )->applyFromArray($response['style']);

		// $this->excel->getActiveSheet()->setCellValue('A3', "NO");
		// $this->excel->getActiveSheet()->setCellValue('B3', "TGL SKRINNING");
		// $this->excel->getActiveSheet()->setCellValue('C3', "JAM");
		// $this->excel->getActiveSheet()->setCellValue('D3', "NO BARCODE");
		// $this->excel->getActiveSheet()->setCellValue('E3', "NO KANTONG");
		// $this->excel->getActiveSheet()->setCellValue('F3', "GOLDAR");
		// $this->excel->getActiveSheet()->setCellValue('G3', $hasil1);
		// $this->excel->getActiveSheet()->setCellValue('G4', "S/CO");
		// $this->excel->getActiveSheet()->setCellValue('H4', "HASIL");
		// $this->excel->getActiveSheet()->setCellValue('I3', $hasil2);
		// $this->excel->getActiveSheet()->setCellValue('I4', "S/CO");
		// $this->excel->getActiveSheet()->setCellValue('J4', "HASIL");	
		// $this->excel->getActiveSheet()->setCellValue('K3', $hasil3);	
		// $this->excel->getActiveSheet()->setCellValue('K4', "S/CO");
		// $this->excel->getActiveSheet()->setCellValue('L4', "HASIL");
		// $this->excel->getActiveSheet()->setCellValue('M3', $hasil4);	
		// $this->excel->getActiveSheet()->setCellValue('M4', "S/CO");
		// $this->excel->getActiveSheet()->setCellValue('N4', "HASIL");
		// $this->excel->getActiveSheet()->setCellValue('O3', "DIPERIKSA OLEH");
		// $this->excel->getActiveSheet()->setCellValue('P3', "DICEK OLEH");

		// $this->excel->getActiveSheet()->getStyle('A3:P4')->getFont()->setBold(true);
		// $this->excel->getActiveSheet()->fromArray($response['data'], NULL, 'A5');

		// $this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
		// $this->excel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
		
		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="' . $response['fileName'] . '"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
		die;
	}

}
