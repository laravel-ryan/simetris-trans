<?php

/**
 * (PACK_UPTD.LAP_PERIKSA_ULANG_IMLTD)
 */

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_skrinning_ulang extends MY_Controller {

	public function __construct() {
		parent::__construct();

		$this->load->helper(array('uptd_helper'));
		$this->load->helper('pelayanan_irj_helper', 'menu_helper');
		$this->load->library('form_validation');
		$model = array('menu_model', 'uptd/laporan_skrinning_ulang_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$this->menu['active'] = 3;
		$this->render('uptd/view_laporan_skrinning_ulang', '', $this->menu);
	}

	public function load_data_laporan()
	{
		if( $this->input->post() )
		{
			$rowdata = array();
			$postdata = $this->input->post();
			$getData = $this->laporan_skrinning_ulang_model->getLaporanSkrinningUlang( $postdata );

			if( $getData->num_rows() > 0 ){
				foreach($getData->result() as $i => $row){
					$row->NO = ($i+1);
					$rowdata[] = array(
						"NO" => $row->NO,
						"NO_BARCODE" => $row->KODE_BARCODE,
						"NO_KANTONG" => $row->NOMOR_KANTONG,
						"GOLDAR" => $row->GOLONGAN_DARAH,
						"ASSAY_REAKTIF" => $row->ASSAY_REAKTIF,
						"HASIL_SKRINNING" => $row->HASIL_SKRINNING,
						"NAMA_DONOR" => $row->NAMA_PENDONOR,
						"ALAMAT" => $row->ALAMAT,
						"PEKERJAAN" => $row->PEKERJAAN,
						"UMUR" => $row->UMUR,
						"JENIS_DONOR" => $row->JENIS_DONOR,
						"GENDER" => $row->GENDER,
						"TGL_AFTAP" => $row->TANGGAL_AFTAP,
						"BLN_AFTAP" => $row->BULAN_AFTAP,
						"THN_AFTAP" => $row->TAHUN_AFTAP,
						"SELANG_I" => $row->SELANG1,
						"SELANG_II" => $row->SELANG2,
						"TABUNG_I" => $row->TABUNG1,
						"TABUNG_II" => $row->TABUNG2,
						"TGL_LAHIR" => $row->TGL_LAHIR,
						"BLN_LAHIR" => $row->BLN_LAHIR,
						"THN_LAHIR" => $row->THN_LAHIR
					);
				}

				$response["status"] = 1;
				$response["data"] = $rowdata;
			}
			else
			{
				$response["status"] = 0;
				$response["data"] = $rowdata;
			}
			echo json_encode( $response );
			exit;
		}
	}

	public function export_excel()
	{
		$inputs = $this->input->get();
		$this->load->library('excel');
		$filename = "laporan_skrinning_ulang.xls";

		$tanggalRegistrasi1 = !empty($inputs['tanggalRegistrasi1']) ? $inputs['tanggalRegistrasi1'] : '';
		$tanggalRegistrasi2 = !empty($inputs['tanggalRegistrasi2']) ? $inputs['tanggalRegistrasi2'] : '';

		$this->load->library('excel');

		$styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$rowdata = array();
		$getData = $this->laporan_skrinning_ulang_model->getLaporanSkrinningUlang( $inputs );
		$data = array();
		if( $getData->num_rows() > 0 )
		{
			foreach($getData->result() as $i => $row)
			{
				$row->NO = ($i+1);
				$data[] = array(
					"NO" => $row->NO,
					"NO_BARCODE" => ' ' .$row->KODE_BARCODE,
					"NO_KANTONG" => ' ' .$row->NOMOR_KANTONG,
					"GOLDAR" => $row->GOLONGAN_DARAH,
					"TGL_AFTAP" => ' ' .$row->TANGGAL_AFTAP,
					"BLN_AFTAP" => ' ' .$row->BULAN_AFTAP,
					"THN_AFTAP" => ' ' .$row->TAHUN_AFTAP,
					"ASSAY_REAKTIF" => $row->ASSAY_REAKTIF,
					"HASIL_SKRINNING" => $row->HASIL_SKRINNING,
					"SELANG_I" => $row->SELANG1,
					"SELANG_II" => $row->SELANG2,
					"TABUNG_I" => $row->TABUNG1,
					"TABUNG_II" => $row->TABUNG2,
					"NAMA_DONOR" => $row->NAMA_PENDONOR,
					"TGL_LAHIR" => ' ' .$row->TGL_LAHIR,
					"BLN_LAHIR" => ' ' .$row->BLN_LAHIR,
					"THN_LAHIR" => ' ' .$row->THN_LAHIR,
					"UMUR" => ' ' .$row->UMUR,
					"JENIS_DONOR" => $row->JENIS_DONOR,
					"GENDER" => $row->GENDER,
					"ALAMAT" => $row->ALAMAT,
					"PEKERJAAN" => $row->PEKERJAAN,
				);
			}
		}

		$countData = count($data);

		$this->excel->getActiveSheet()->setCellValue('A1', "LAPORAN HASIL SKRINNING ULANG");
		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:E1');
		$this->excel->getActiveSheet()->getStyle('A1:E1')->getFont()->setBold(true);

		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:E3');
		$this->excel->getActiveSheet()->setCellValue('A3', "Tanggal : " . $tanggalRegistrasi1.' s/d '.$tanggalRegistrasi2);

		$this->excel->setActiveSheetIndex(0)->mergeCells('A5:A6');
		$this->excel->setActiveSheetIndex(0)->mergeCells('B5:B6');
		$this->excel->setActiveSheetIndex(0)->mergeCells('C5:C6');
		$this->excel->setActiveSheetIndex(0)->mergeCells('D5:F5');
		$this->excel->setActiveSheetIndex(0)->mergeCells('G5:G6');
		$this->excel->setActiveSheetIndex(0)->mergeCells('H5:H6');
		$this->excel->setActiveSheetIndex(0)->mergeCells('I5:L5');
		$this->excel->setActiveSheetIndex(0)->mergeCells('M5:M6');
		$this->excel->setActiveSheetIndex(0)->mergeCells('N5:P5');
		$this->excel->setActiveSheetIndex(0)->mergeCells('Q5:Q6');
		$this->excel->setActiveSheetIndex(0)->mergeCells('R5:R6');
		$this->excel->setActiveSheetIndex(0)->mergeCells('S5:S6');
		$this->excel->setActiveSheetIndex(0)->mergeCells('T5:T6');
		$this->excel->setActiveSheetIndex(0)->mergeCells('U5:U6');
		$this->excel->setActiveSheetIndex(0)->mergeCells('V5:V6');

		$rangeBorder = 'A5:' . 'V' . ($countData+6);
		$this->excel->getActiveSheet()->getStyle( $rangeBorder )->applyFromArray($styleArray);

		$this->excel->getActiveSheet()->setCellValue('A5', "NO");
		$this->excel->getActiveSheet()->setCellValue('B5', "NO BARCODE");
		$this->excel->getActiveSheet()->setCellValue('C5', "NO KANTONG");
		$this->excel->getActiveSheet()->setCellValue('D5', "GOLDAR");
		$this->excel->getActiveSheet()->setCellValue('E5', "TGL AFTAP");
		$this->excel->getActiveSheet()->setCellValue('E6', "TGL");
		$this->excel->getActiveSheet()->setCellValue('F6', "BLN");
		$this->excel->getActiveSheet()->setCellValue('G6', "THN");
		$this->excel->getActiveSheet()->setCellValue('H5', "ASSAY REAKTIF");
		$this->excel->getActiveSheet()->setCellValue('I5', "HASIL SKRINNING");
		$this->excel->getActiveSheet()->setCellValue('J5', "HASIL DUPLO SAMPLE");
		$this->excel->getActiveSheet()->setCellValue('J6', "SELANG I");
		$this->excel->getActiveSheet()->setCellValue('K6', "SELANG II");
		$this->excel->getActiveSheet()->setCellValue('L6', "TABUNG I");
		$this->excel->getActiveSheet()->setCellValue('M6', "TABUNG II");

		$this->excel->getActiveSheet()->setCellValue('N5', "NAMA DONOR");
		$this->excel->getActiveSheet()->setCellValue('O5', "TGL LAHIR");
		$this->excel->getActiveSheet()->setCellValue('O6', "TGL");
		$this->excel->getActiveSheet()->setCellValue('P6', "BLN");
		$this->excel->getActiveSheet()->setCellValue('Q6', "THN");
		$this->excel->getActiveSheet()->setCellValue('R5', "UMUR");
		$this->excel->getActiveSheet()->setCellValue('S5', "DS/DL");
		$this->excel->getActiveSheet()->setCellValue('T5', "L/P");
		$this->excel->getActiveSheet()->setCellValue('U5', "ALAMAT");
		$this->excel->getActiveSheet()->setCellValue('V5', "PEKERJAAN");

		$this->excel->getActiveSheet()->getStyle('A5:V6')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->fromArray($data, NULL, 'A7');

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
		$this->excel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('S')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('T')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('U')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('V')->setAutoSize(true);

		$filename = "LAPORAN_SKRINNING_ULANG.xls";
		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
		exit;


	}

	function downloadExcelC1() {
		$inputs = $this->input->post();
		$this->load->library('excel');
		$filename = "laporan_skrinning_ulang.xls";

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
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);  //kodeFisik
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(13);  //kodeLabu
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(13);  //golDarah
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(13);  //rhesus
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(13);  //tanggal
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(13);  //bulan
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(13);  //tahun
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(13);  //namaHasil
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(13);  //nilai
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(13);  //selang1
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(13);  //selang2
		$this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(13);  //kantong1
		$this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(13);  //kantong2
		$this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(13);  //namaPendonr
		$this->excel->getActiveSheet()->getColumnDimension('P')->setWidth(13);  //tglLahir
		$this->excel->getActiveSheet()->getColumnDimension('Q')->setWidth(13);  //blnLahir
		$this->excel->getActiveSheet()->getColumnDimension('R')->setWidth(13);  //thnLahir
		$this->excel->getActiveSheet()->getColumnDimension('S')->setWidth(13);  //umur
		$this->excel->getActiveSheet()->getColumnDimension('T')->setWidth(13);  //jenisDonor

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


		$this->load->model('uptd/laporan_uji_saring_infeksi_menular_lewat_transfusi_darah_model');
		$data = $this->laporan_uji_saring_infeksi_menular_lewat_transfusi_darah_model->cariLaporanC1Model($inputs);
		$row = 8;
		if ($data) {
			$key = 0;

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

}

/*
 * End of file laporan_uji_saring_infeksi_menular_lewat_transfusi_darah.php
 * Location: /application/modules/uptd/controllers/
 */