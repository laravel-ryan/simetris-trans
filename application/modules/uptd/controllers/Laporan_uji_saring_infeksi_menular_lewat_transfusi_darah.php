<?php

/**
 * @author Fajaris Ridho Al Haris
 * @author Dody Naftali (PACK_UPTD.LAP_C1_IMLTD)
 * @since 07/08/2017
 */

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_uji_saring_infeksi_menular_lewat_transfusi_darah extends MY_Controller {

	public function __construct() {
		parent::__construct();

		$this->load->helper(array('uptd_helper'));
		$this->load->helper('pelayanan_irj_helper', 'menu_helper');
		$this->load->library('form_validation');
		$model = array('menu_model', 'uptd/laporan_uji_saring_infeksi_menular_lewat_transfusi_darah_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$this->menu['active'] = 3;
		$this->render('uptd/view_laporan_uji_saring_infeksi_menular_lewat_transfusi_darah', '', $this->menu);
	}

	function cariLaporanC1() {
		$total_1 = 0;
		$total_2 = 0;
		$total_3 = 0;
		$total_4 = 0;
		$total_5 = 0;
		$total_6 = 0;
		$total_7 = 0;
		$total_8 = 0;
		$total_9 = 0;
		$total_10 = 0;
		$total_11 = 0;
		$total_12 = 0;
		$data_array = array();

		$inputs = $this->input->post();
		$data = $this->laporan_uji_saring_infeksi_menular_lewat_transfusi_darah_model->cariLaporanC1Model($inputs);
		if ($data) {
			foreach ($data as $val) {
				$data_array[] = array(
					'kelompokUmur' => $val['usia'],
					'HepatitisBT' => $val['hbsagtotal'],
					'HepatitisBR' => $val['hbsagreaktif'],
					'HepatitisBRU' => $val['hbsagreaktifulang'],
					'HepatitisCT' => $val['hcvtotal'],
					'HepatitisCR' => $val['hcvreaktif'],
					'HepatitisCRU' => $val['hcvreaktifulang'],
					'HIVT' => $val['hivtotal'],
					'HIVTR' => $val['hivreaktif'],
					'HIVTRU' => $val['hivreaktifulang'],
					'SifilisT' => $val['sifilistotal'],
					'SifilisR' => $val['sifilisreaktif'],
					'SifilisRU' => $val['sifilisreaktifulang'],
				);

				$total_1 += $val['hbsagtotal'];
				$total_2 += $val['hbsagreaktif'];
				$total_3 += $val['hbsagreaktifulang'];
				$total_4 += $val['hcvtotal'];
				$total_5 += $val['hcvreaktif'];
				$total_6 += $val['hcvreaktifulang'];
				$total_7 += $val['hivtotal'];
				$total_8 += $val['hivreaktif'];
				$total_9 += $val['hivreaktifulang'];
				$total_10 += $val['sifilistotal'];
				$total_11 += $val['sifilisreaktif'];
				$total_12 += $val['sifilisreaktifulang'];
			}
		}
		$allArray = array(
			'detail_data' => $data_array,
			'total_1' => $total_1,
			'total_2' => $total_2,
			'total_3' => $total_3,
			'total_4' => $total_4,
			'total_5' => $total_5,
			'total_6' => $total_6,
			'total_7' => $total_7,
			'total_8' => $total_8,
			'total_9' => $total_9,
			'total_10' => $total_10,
			'total_11' => $total_11,
			'total_12' => $total_12,
		);
		echo json_encode($allArray);
	}

	function downloadExcelC1() {
		$inputs = $this->input->post();
		$this->load->library('excel');
		$filename = "laporan_uji_saring_infeksi_menular_lewat_transfusi_darah.xls";
		$total_1 = 0;
		$total_2 = 0;
		$total_3 = 0;
		$total_4 = 0;
		$total_5 = 0;
		$total_6 = 0;
		$total_7 = 0;
		$total_8 = 0;
		$total_9 = 0;
		$total_10 = 0;
		$total_11 = 0;
		$total_12 = 0;

		$tanggalRegistrasi1 = !empty($inputs['tanggalRegistrasi1']) ? $inputs['tanggalRegistrasi1'] : '';
		$tanggalRegistrasi2 = !empty($inputs['tanggalRegistrasi2']) ? $inputs['tanggalRegistrasi2'] : '';

		$styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$centerAlign = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			)
		);

		$headerStyle = array(
			'font' => array(
				'bold' => true,
				'size' => 11
			)
		);

		$this->excel->getActiveSheet()->getStyle('A5:N8')->getAlignment()->setWrapText(true);

		$this->excel->getActiveSheet()
				->getStyle('A5:N8')
				->getAlignment()
				->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$this->excel->getActiveSheet()
				->getStyle('A5:N8')
				->getAlignment()
				->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);   //NO
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);  //kelompokUmur
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(13);  //HepatitisBT
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(13);  //HepatitisBR
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(13);  //HepatitisBRU
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(13);  //HepatitisCT
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(13);  //HepatitisCR
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(13);  //HepatitisCRU
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(13);  //HIVT
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(13);  //HIVTR
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(13);  //HIVTRU
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(13);  //SifilisT
		$this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(13);  //SifilisR
		$this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(13);  //SifilisRU

		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:O1'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:O2'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:O3'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A5:A8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('B5:B8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('C5:N5'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('C6:E6'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('C7:C8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('D7:D8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('E7:E8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('F6:H6'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('F7:F8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('G7:G8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('H7:H8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('I6:K6'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('I7:I8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('J7:J8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('K7:K8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('L6:N6'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('L7:L8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('M7:M8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('N7:N8'); // mergeCell
		$this->excel->getActiveSheet()->getStyle('A1:N8')->applyFromArray($centerAlign);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN UJI SARING INFEKSI MENULAR LEWAT TRANSFUSI DARAH');
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', $tanggalRegistrasi1 . ' s/d ' . $tanggalRegistrasi2);
		$this->excel->getActiveSheet()->setCellValueExplicit('A3', 'UPTD - C.1.UJI SARING INFEKSI MENULAR LEWAT TRANSFUSI DARAH (IMLTD)');
		$this->excel->getActiveSheet()->setCellValueExplicit('A5', 'NO');
		$this->excel->getActiveSheet()->setCellValueExplicit('B5', 'KELOMPOK UMUR');
		$this->excel->getActiveSheet()->setCellValueExplicit('C5', 'Hasil Pemeriksaan Uji Saring**');
		$this->excel->getActiveSheet()->setCellValueExplicit('C6', 'Hepatitis B');
		$this->excel->getActiveSheet()->setCellValueExplicit('C7', 'Total diperiksa(1)');
		$this->excel->getActiveSheet()->setCellValueExplicit('D7', 'Reaktif(2)');
		$this->excel->getActiveSheet()->setCellValueExplicit('E7', 'Reaktif Ulang(3)');
		$this->excel->getActiveSheet()->setCellValueExplicit('F6', 'Hepatitis C');
		$this->excel->getActiveSheet()->setCellValueExplicit('F7', 'Total diperiksa(1)');
		$this->excel->getActiveSheet()->setCellValueExplicit('G7', 'Reaktif(2)');
		$this->excel->getActiveSheet()->setCellValueExplicit('H7', 'Reaktif Ulang(3)');
		$this->excel->getActiveSheet()->setCellValueExplicit('I6', 'HIV');
		$this->excel->getActiveSheet()->setCellValueExplicit('I7', 'Total diperiksa(1)');
		$this->excel->getActiveSheet()->setCellValueExplicit('J7', 'Reaktif(2)');
		$this->excel->getActiveSheet()->setCellValueExplicit('K7', 'Reaktif Ulang(3)');
		$this->excel->getActiveSheet()->setCellValueExplicit('L6', 'Sifilis');
		$this->excel->getActiveSheet()->setCellValueExplicit('L7', 'Total diperiksa(1)');
		$this->excel->getActiveSheet()->setCellValueExplicit('M7', 'Reaktif(2)');
		$this->excel->getActiveSheet()->setCellValueExplicit('N7', 'Reaktif Ulang(3)');
		$this->excel->getActiveSheet()->getStyle('A5:N8')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A5:N8')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A5:N8')->applyFromArray($headerStyle);
		$this->excel->getActiveSheet()->getStyle('A1:N3')->applyFromArray($headerStyle);


		$data = $this->laporan_uji_saring_infeksi_menular_lewat_transfusi_darah_model->cariLaporanC1Model($inputs);
		$row = 8;
		if ($data) {
			$key = 0;
			foreach ($data as $val) {
				$row++;
				$rowBorder = $row + 1;
				$total_1 += $val['hbsagtotal'];
				$total_2 += $val['hbsagreaktif'];
				$total_3 += $val['hbsagreaktifulang'];
				$total_4 += $val['hcvtotal'];
				$total_5 += $val['hcvreaktif'];
				$total_6 += $val['hcvreaktifulang'];
				$total_7 += $val['hivtotal'];
				$total_8 += $val['hivreaktif'];
				$total_9 += $val['hivreaktifulang'];
				$total_10 += $val['sifilistotal'];
				$total_11 += $val['sifilisreaktif'];
				$total_12 += $val['sifilisreaktifulang'];
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $key + 1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $val['usia']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $val['hbsagtotal']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $val['hbsagreaktif']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $val['hbsagreaktifulang']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $row, $val['hcvtotal']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $row, $val['hcvreaktif']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $row, $val['hcvreaktifulang']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $row, $val['hivtotal']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $row, $val['hivreaktif']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $row, $val['hivreaktifulang']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $row, $val['sifilistotal']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $row, $val['sifilisreaktif']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(13, $row, $val['sifilisreaktifulang']);

				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row + 1, $total_1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row + 1, $total_2);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row + 1, $total_3);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $row + 1, $total_4);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $row + 1, $total_5);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $row + 1, $total_6);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $row + 1, $total_7);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $row + 1, $total_8);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $row + 1, $total_9);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $row + 1, $total_10);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $row + 1, $total_11);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(13, $row + 1, $total_12);

				$this->excel->getActiveSheet()->getStyle('A' . $row . ':N' . $row)->applyFromArray($styleArray);
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':N' . $row)->applyFromArray($centerAlign);

				$key++;
			}
			$addOnRow1 = $rowBorder + 1;
			$addOnRow2 = $rowBorder + 2;
			$addOnRow3 = $rowBorder + 3;
			$addOnRow4 = $rowBorder + 4;
			$addOnRow5 = $rowBorder + 5;
			$this->excel->setActiveSheetIndex(0)->mergeCells('A' . $rowBorder . ':B' . $rowBorder); // mergeCell                                        
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':N' . $rowBorder)->applyFromArray($styleArray);
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $rowBorder, 'JUMLAH');
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow1, 'Tanggal Download: ' . Date("d-m-Y h:m:s"));
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow2, 'Petugas: ' . $this->session->userdata('fullname'));
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow3, '** :');
			$this->excel->getActiveSheet()->setCellValueExplicit('B' . $addOnRow3, '(1) Merupakan jumlah total kantong darah yang diperiksa uji saring IMLTD dengan semua metode yang digunakan (sama dengan jumlah donasi).');
			$this->excel->getActiveSheet()->setCellValueExplicit('B' . $addOnRow4, '(2) Merupakan jumlah total kantong darah dengan hasil uji saring yang reaktif pertama kali  dari semua metode yang digunakan.');
			$this->excel->getActiveSheet()->setCellValueExplicit('B' . $addOnRow5, '(3) Merupakan jumlah total kantong darah dengan hasil uji saring yang reaktif ulang (pemeriksaan IMLTD induplicat) dari semua metode yang digunakan (sampel yang diperiksa adalah sampel reaktif pertama kali).');
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($centerAlign);
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($headerStyle);
			$this->excel->getActiveSheet()->getStyle('C' . $rowBorder . ':N' . $rowBorder)->applyFromArray($centerAlign);
		}

		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
		header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
	}

	function cariLaporanB2() {
		$total_1 = 0;
		$total_2 = 0;
		$total_3 = 0;
		$total_4 = 0;
		$total_5 = 0;
		$total_6 = 0;
		$total_7 = 0;
		$total_8 = 0;
		$total_9 = 0;
		$total_10 = 0;
		$total_11 = 0;
		$total_12 = 0;
		$total_13 = 0;
		$total_14 = 0;
		$total_15 = 0;
		$total_16 = 0;
		$total_17 = 0;
		$total_18 = 0;
		$total_19 = 0;
		$total_20 = 0;
		$total_21 = 0;
		$data_array = array();

		$inputs = $this->input->post();
		$data = $this->laporan_uji_saring_infeksi_menular_lewat_transfusi_darah_model->cariLaporanB2Model($inputs);

		if ($data) {
			foreach ($data as $val) {
				$data_array[] = array(
					'kelompokUmur' => $val['usia'],
					'jumlahTotalDonor(orang)' => $val['totaldonor'],
					'baruOpos' => $val['oposbaru'],
					'baruOneg' => $val['onegbaru'],
					'baruApos' => $val['aposbaru'],
					'baruAneg' => $val['anegbaru'],
					'baruBpos' => $val['bposbaru'],
					'baruBneg' => $val['bnegbaru'],
					'baruABpos' => $val['abposbaru'],
					'baruABneg' => $val['abnegbaru'],
					'baruXpos' => $val['tdktahuposbaru'],
					'baruXneg' => $val['tdktahunegbaru'],
					'ulangOpos' => $val['opos'],
					'ulangOneg' => $val['oneg'],
					'ulangApos' => $val['apos'],
					'ulangAneg' => $val['aneg'],
					'ulangBpos' => $val['bpos'],
					'ulangBneg' => $val['bneg'],
					'ulangABpos' => $val['abpos'],
					'ulangABneg' => $val['abneg'],
					'ulangXpos' => $val['tdktahupos'],
					'ulangXneg' => $val['tdktahuneg'],
				);

				$total_1 += $val['totaldonor'];
				$total_2 += $val['oposbaru'];
				$total_3 += $val['onegbaru'];
				$total_4 += $val['aposbaru'];
				$total_5 += $val['anegbaru'];
				$total_6 += $val['bposbaru'];
				$total_7 += $val['bnegbaru'];
				$total_8 += $val['abposbaru'];
				$total_9 += $val['abnegbaru'];
				$total_10 += $val['tdktahuposbaru'];
				$total_11 += $val['tdktahunegbaru'];
				$total_12 += $val['opos'];
				$total_13 += $val['oneg'];
				$total_14 += $val['apos'];
				$total_15 += $val['aneg'];
				$total_16 += $val['bpos'];
				$total_17 += $val['bneg'];
				$total_18 += $val['abpos'];
				$total_19 += $val['abneg'];
				$total_20 += $val['tdktahupos'];
				$total_21 += $val['tdktahuneg'];
			}
		}
		$allArray = array(
			'detail_data' => $data_array,
			'total_1' => $total_1,
			'total_2' => $total_2,
			'total_3' => $total_3,
			'total_4' => $total_4,
			'total_5' => $total_5,
			'total_6' => $total_6,
			'total_7' => $total_7,
			'total_8' => $total_8,
			'total_9' => $total_9,
			'total_10' => $total_10,
			'total_11' => $total_11,
			'total_12' => $total_12,
			'total_13' => $total_13,
			'total_14' => $total_14,
			'total_15' => $total_15,
			'total_16' => $total_16,
			'total_17' => $total_17,
			'total_18' => $total_18,
			'total_19' => $total_19,
			'total_20' => $total_20,
			'total_21' => $total_21,
		);
		echo json_encode($allArray);
	}

	function downloadExcelB2() {
		$inputs = $this->input->post();
		$this->load->library('excel');
		$filename = "laporan_uji_saring_infeksi_menular_lewat_transfusi_darah_baru_ulang.xls";
		$total_1 = 0;
		$total_2 = 0;
		$total_3 = 0;
		$total_4 = 0;
		$total_5 = 0;
		$total_6 = 0;
		$total_7 = 0;
		$total_8 = 0;
		$total_9 = 0;
		$total_10 = 0;
		$total_11 = 0;
		$total_12 = 0;
		$total_13 = 0;
		$total_14 = 0;
		$total_15 = 0;
		$total_16 = 0;
		$total_17 = 0;
		$total_18 = 0;
		$total_19 = 0;
		$total_20 = 0;
		$total_21 = 0;
		$tanggalRegistrasi1B = !empty($inputs['tanggalRegistrasi1B']) ? $inputs['tanggalRegistrasi1B'] : '';
		$tanggalRegistrasi2B = !empty($inputs['tanggalRegistrasi2B']) ? $inputs['tanggalRegistrasi2B'] : '';

		$styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$centerAlign = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			)
		);

		$headerStyle = array(
			'font' => array(
				'bold' => true,
				'size' => 11
			)
		);

		$this->excel->getActiveSheet()->getStyle('A5:W8')->getAlignment()->setWrapText(true);

		$this->excel->getActiveSheet()
				->getStyle('A5:W8')
				->getAlignment()
				->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$this->excel->getActiveSheet()
				->getStyle('A5:W8')
				->getAlignment()
				->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);   //NO
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);  //kelompok umur
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);  //jumlah total donor
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('P')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('Q')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('R')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('S')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('T')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('U')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('V')->setWidth(8);  //
		$this->excel->getActiveSheet()->getColumnDimension('W')->setWidth(8);  //

		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:W1'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:W2'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:W3'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A5:A8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('B5:B8'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('C5:C8'); // mergeCell 
		$this->excel->setActiveSheetIndex(0)->mergeCells('D5:M5'); // mergeCell Jumlah Donor Darah Menurut Golongan dan Rh Darah
		$this->excel->setActiveSheetIndex(0)->mergeCells('D6:M6'); // mergeCell Baru
		$this->excel->setActiveSheetIndex(0)->mergeCells('D7:E7'); // mergeCell O
		$this->excel->setActiveSheetIndex(0)->mergeCells('F7:G7'); // mergeCell A
		$this->excel->setActiveSheetIndex(0)->mergeCells('H7:I7'); // mergeCell B
		$this->excel->setActiveSheetIndex(0)->mergeCells('J7:K7'); // mergeCell AB
		$this->excel->setActiveSheetIndex(0)->mergeCells('L7:M7'); // mergeCell TIDAK TAHU
		$this->excel->setActiveSheetIndex(0)->mergeCells('N5:W5'); // mergeCell Jumlah Donor Darah Menurut Golongan dan Rh Darah
		$this->excel->setActiveSheetIndex(0)->mergeCells('N6:W6'); // mergeCell ULANG
		$this->excel->setActiveSheetIndex(0)->mergeCells('N7:O7'); // mergeCell O
		$this->excel->setActiveSheetIndex(0)->mergeCells('P7:Q7'); // mergeCell A
		$this->excel->setActiveSheetIndex(0)->mergeCells('R7:S7'); // mergeCell B
		$this->excel->setActiveSheetIndex(0)->mergeCells('T7:U7'); // mergeCell AB
		$this->excel->setActiveSheetIndex(0)->mergeCells('V7:W7'); // mergeCell TIDAK TAHU
		$this->excel->getActiveSheet()->getStyle('A1:W6')->applyFromArray($centerAlign);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN JUMLAH PENDONOR BARU/ULANG (ORANG)');
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', $tanggalRegistrasi1B . ' s/d ' . $tanggalRegistrasi2B);
		$this->excel->getActiveSheet()->setCellValueExplicit('A3', 'UPTD');
		$this->excel->getActiveSheet()->setCellValueExplicit('A5', 'NO');
		$this->excel->getActiveSheet()->setCellValueExplicit('B5', 'KELOMPOK UMUR');
		$this->excel->getActiveSheet()->setCellValueExplicit('C5', 'JUMLAH TOTAL DONOR (ORANG)');
		$this->excel->getActiveSheet()->setCellValueExplicit('D5', 'Jumlah Donor Darah Menurut Golongan dan Rh Darah');
		$this->excel->getActiveSheet()->setCellValueExplicit('D6', 'Baru');
		$this->excel->getActiveSheet()->setCellValueExplicit('D7', 'O');
		$this->excel->getActiveSheet()->setCellValueExplicit('D8', 'POS');
		$this->excel->getActiveSheet()->setCellValueExplicit('E8', 'NEG');
		$this->excel->getActiveSheet()->setCellValueExplicit('F7', 'A');
		$this->excel->getActiveSheet()->setCellValueExplicit('F8', 'POS');
		$this->excel->getActiveSheet()->setCellValueExplicit('G8', 'NEG');
		$this->excel->getActiveSheet()->setCellValueExplicit('H7', 'B');
		$this->excel->getActiveSheet()->setCellValueExplicit('H8', 'POS');
		$this->excel->getActiveSheet()->setCellValueExplicit('I8', 'NEG');
		$this->excel->getActiveSheet()->setCellValueExplicit('J7', 'AB');
		$this->excel->getActiveSheet()->setCellValueExplicit('J8', 'POS');
		$this->excel->getActiveSheet()->setCellValueExplicit('K8', 'NEG');
		$this->excel->getActiveSheet()->setCellValueExplicit('L7', 'TIDAK TAHU');
		$this->excel->getActiveSheet()->setCellValueExplicit('L8', 'POS');
		$this->excel->getActiveSheet()->setCellValueExplicit('M8', 'NEG');
		$this->excel->getActiveSheet()->setCellValueExplicit('N5', 'Jumlah Donor Darah Menurut Golongan dan Rh Darah');
		$this->excel->getActiveSheet()->setCellValueExplicit('N6', 'Baru');
		$this->excel->getActiveSheet()->setCellValueExplicit('N7', 'O');
		$this->excel->getActiveSheet()->setCellValueExplicit('N8', 'POS');
		$this->excel->getActiveSheet()->setCellValueExplicit('O8', 'NEG');
		$this->excel->getActiveSheet()->setCellValueExplicit('P7', 'A');
		$this->excel->getActiveSheet()->setCellValueExplicit('P8', 'POS');
		$this->excel->getActiveSheet()->setCellValueExplicit('Q8', 'NEG');
		$this->excel->getActiveSheet()->setCellValueExplicit('R7', 'B');
		$this->excel->getActiveSheet()->setCellValueExplicit('R8', 'POS');
		$this->excel->getActiveSheet()->setCellValueExplicit('S8', 'NEG');
		$this->excel->getActiveSheet()->setCellValueExplicit('T7', 'AB');
		$this->excel->getActiveSheet()->setCellValueExplicit('T8', 'POS');
		$this->excel->getActiveSheet()->setCellValueExplicit('U8', 'NEG');
		$this->excel->getActiveSheet()->setCellValueExplicit('V7', 'TIDAK TAHU');
		$this->excel->getActiveSheet()->setCellValueExplicit('V8', 'POS');
		$this->excel->getActiveSheet()->setCellValueExplicit('W8', 'NEG');
		$this->excel->getActiveSheet()->getStyle('A5:W8')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A5:W8')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A5:W8')->applyFromArray($headerStyle);
		$this->excel->getActiveSheet()->getStyle('A1:W3')->applyFromArray($headerStyle);

		$data = $this->laporan_uji_saring_infeksi_menular_lewat_transfusi_darah_model->cariLaporanB2Model($inputs);
		$row = 8;
		if ($data) {
			$key = 0;
			foreach ($data as $val) {
				$row++;
				$rowBorder = $row + 1;
				$total_1 += $val['totaldonor'];
				$total_2 += $val['oposbaru'];
				$total_3 += $val['onegbaru'];
				$total_4 += $val['aposbaru'];
				$total_5 += $val['anegbaru'];
				$total_6 += $val['bposbaru'];
				$total_7 += $val['bnegbaru'];
				$total_8 += $val['abposbaru'];
				$total_9 += $val['abnegbaru'];
				$total_10 += $val['tdktahuposbaru'];
				$total_11 += $val['tdktahunegbaru'];
				$total_12 += $val['opos'];
				$total_13 += $val['oneg'];
				$total_14 += $val['apos'];
				$total_15 += $val['aneg'];
				$total_16 += $val['bpos'];
				$total_17 += $val['bneg'];
				$total_18 += $val['abpos'];
				$total_19 += $val['abneg'];
				$total_20 += $val['tdktahupos'];
				$total_21 += $val['tdktahuneg'];
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $key + 1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $val['usia']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $val['totaldonor']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $val['oposbaru']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $val['onegbaru']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $row, $val['aposbaru']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $row, $val['anegbaru']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $row, $val['bposbaru']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $row, $val['bnegbaru']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $row, $val['abposbaru']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $row, $val['abnegbaru']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $row, $val['tdktahuposbaru']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $row, $val['tdktahunegbaru']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(13, $row, $val['opos']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(14, $row, $val['oneg']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(15, $row, $val['apos']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(16, $row, $val['aneg']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(17, $row, $val['bpos']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(18, $row, $val['bneg']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(19, $row, $val['abpos']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(20, $row, $val['abneg']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(21, $row, $val['tdktahupos']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(22, $row, $val['tdktahuneg']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row + 1, $total_1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row + 1, $total_2);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row + 1, $total_3);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $row + 1, $total_4);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $row + 1, $total_5);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $row + 1, $total_6);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $row + 1, $total_7);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $row + 1, $total_8);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $row + 1, $total_9);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $row + 1, $total_10);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $row + 1, $total_11);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(13, $row + 1, $total_12);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(14, $row + 1, $total_13);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(15, $row + 1, $total_14);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(16, $row + 1, $total_15);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(17, $row + 1, $total_16);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(18, $row + 1, $total_17);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(19, $row + 1, $total_18);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(20, $row + 1, $total_19);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(21, $row + 1, $total_20);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(22, $row + 1, $total_21);
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':W' . $row)->applyFromArray($styleArray);
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':W' . $row)->applyFromArray($centerAlign);

				$key++;
			}

			$addOnRow1 = $rowBorder + 1;
			$addOnRow2 = $rowBorder + 2;
			$this->excel->setActiveSheetIndex(0)->mergeCells('A' . $rowBorder . ':B' . $rowBorder); // mergeCell                                        
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':W' . $rowBorder)->applyFromArray($styleArray);
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $rowBorder, 'JUMLAH');
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow1, 'Tanggal Download: ' . Date("d-m-Y h:m:s"));
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow2, 'Petugas: ' . $this->session->userdata('fullname'));
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($centerAlign);
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($headerStyle);
			$this->excel->getActiveSheet()->getStyle('C' . $rowBorder . ':W' . $rowBorder)->applyFromArray($centerAlign);
		}

		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
		header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
	}

}

/*
 * End of file laporan_uji_saring_infeksi_menular_lewat_transfusi_darah.php
 * Location: /application/modules/uptd/controllers/
 */