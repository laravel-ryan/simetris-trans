<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_jumlah_pendonor extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		$this->load->helper(array('uptd_helper'));
		$this->load->helper('pelayanan_irj_helper', 'menu_helper');
		$this->load->library('form_validation');
		$model = array('menu_model', 'uptd/laporan_jumlah_pendonor_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index()
	{
		$this->menu['active'] = 3;
		$this->render('uptd/view_laporan_jumlah_pendonor', '', $this->menu);
	}

	function cari_laporan_b1()
	{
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
		$data_array = array();

		$inputs = $this->input->post();
		$data = $this->laporan_jumlah_pendonor_model->cari_laporan_b1_model($inputs);
		if ($data && $data->num_rows() > 0) {
			foreach ($data->result_array() as $val) {
				$data_array[] = array(
					'kelompokUmur' => $val['USIA'],
					'jumlahTotalDonor(orang)' => $val['TOTALDONOR'],
					'lakiLaki' => $val['LAKI'],
					'perempuan' => $val['PEREMPUAN'],
					'lainLain' => $val['LAIN'],
					'sukarelaJD' => $val['SUKARELA'],
					'penggantiJD' => $val['PENGGANTI'],
					'sukarelaJDCP' => $val['SUKARELACEKALPERMANEN'],
					'penggantiJDCP' => $val['PENGGANTICEKALPERMANEN'],
					'sukarelaJDCS' => $val['SUKARELACEKALSEMENTARA'],
					'penggantiJDCS' => $val['PENGGANTICEKALSEMENTARA'],
				);

				$total_1 += $val['TOTALDONOR'];
				$total_2 += $val['LAKI'];
				$total_3 += $val['PEREMPUAN'];
				$total_4 += $val['LAIN'];
				$total_5 += $val['SUKARELA'];
				$total_6 += $val['PENGGANTI'];
				$total_7 += $val['SUKARELACEKALPERMANEN'];
				$total_8 += $val['PENGGANTICEKALPERMANEN'];
				$total_9 += $val['SUKARELACEKALSEMENTARA'];
				$total_10 += $val['PENGGANTICEKALSEMENTARA'];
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
		);
		echo json_encode($allArray);
	}

	function download_pdf_b1()
	{
		$inputs = $this->input->get();
		$data_array = array();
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
		$tanggalRegistrasi1 = !empty($inputs['tanggalRegistrasi1']) ? $inputs['tanggalRegistrasi1'] : '';
		$tanggalRegistrasi2 = !empty($inputs['tanggalRegistrasi2']) ? $inputs['tanggalRegistrasi2'] : '';
		$data_pdf = $this->laporan_jumlah_pendonor_model->cari_laporan_b1_model($inputs);

		if ($data_pdf && $data_pdf->num_rows() > 0) {
			foreach ($data_pdf->result_array() as $val) {
				$data_array[] = array(
					'kelompokUmur' => $val['USIA'],
					'jumlahTotalDonor(orang)' => $val['TOTALDONOR'],
					'lakiLaki' => $val['LAKI'],
					'perempuan' => $val['PEREMPUAN'],
					'lainLain' => $val['LAIN'],
					'sukarelaJD' => $val['SUKARELA'],
					'penggantiJD' => $val['PENGGANTI'],
					'sukarelaJDCP' => $val['SUKARELACEKALPERMANEN'],
					'penggantiJDCP' => $val['PENGGANTICEKALPERMANEN'],
					'sukarelaJDCS' => $val['SUKARELACEKALSEMENTARA'],
					'penggantiJDCS' => $val['PENGGANTICEKALSEMENTARA'],
				);
				$total_1 += !empty($val['TOTALDONOR']) ? $val['TOTALDONOR'] : 0;
				$total_2 += !empty($val['LAKI']) ? $val['LAKI'] : 0;
				$total_3 += !empty($val['PEREMPUAN']) ? $val['PEREMPUAN'] : 0;
				$total_4 += !empty($val['LAIN']) ? $val['LAIN'] : 0;
				$total_5 += !empty($val['SUKARELA']) ? $val['SUKARELA'] : 0;
				$total_6 += !empty($val['PENGGANTI']) ? $val['PENGGANTI'] : 0;
				$total_7 += !empty($val['SUKARELACEKALPERMANEN']) ? $val['SUKARELACEKALPERMANEN'] : 0;
				$total_8 += !empty($val['PENGGANTICEKALPERMANEN']) ? $val['PENGGANTICEKALPERMANEN'] : 0;
				$total_9 += !empty($val['SUKARELACEKALSEMENTARA']) ? $val['SUKARELACEKALSEMENTARA'] : 0;
				$total_10 += !empty($val['PENGGANTICEKALSEMENTARA']) ? $val['PENGGANTICEKALSEMENTARA'] : 0;
			}
		}
		$data['header'] = 'LAPORAN JUMLAH PENDONOR';
		$data['title'] = 'LAPORAN JUMLAH PENDONOR';
		$data['periode'] = $tanggalRegistrasi1 . ' s/d ' . $tanggalRegistrasi2;
		$data['nama_rs'] = RS_NAMA_CAPS;
		$data['total_1 '] = $total_1;
		$data['total_2 '] = $total_2;
		$data['total_3 '] = $total_3;
		$data['total_4 '] = $total_4;
		$data['total_5 '] = $total_5;
		$data['total_6 '] = $total_6;
		$data['total_7 '] = $total_7;
		$data['total_8 '] = $total_8;
		$data['total_9 '] = $total_9;
		$data['total_10'] = $total_10;
		$data['data_array'] = $data_array;
		$this->load->view('uptd/view_pdf_laporan_jumlah_pendonor', $data);
	}

	function download_excel_b1()
	{
		$inputs = $this->input->post();
		$this->load->library('excel');
		$filename = "laporan_jumlah_pendonor.xls";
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

		$this->excel->getActiveSheet()->getStyle('A5:L6')->getAlignment()->setWrapText(true);

		$this->excel->getActiveSheet()
			->getStyle('A5:L6')
			->getAlignment()
			->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$this->excel->getActiveSheet()
			->getStyle('A5:L6')
			->getAlignment()
			->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);   //NO
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);  //kelompok umur
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);  //jumlah total donor
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);  //laki laki
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);  //lain lain
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);  //sukarela jd
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);  //pengganti jd
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);  //sukarela jdcp
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);  //pengganti jdcp
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);  //sukarela jdcs
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);  //sukarela jdcs
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);  //pengganti jdcs

		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:L1'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:L2'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:L3'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A5:A6'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('B5:B6'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('C5:C6'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('D5:D6'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('E5:E6'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('F5:F6'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('G5:H5'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('I5:J5'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('K5:L5'); // mergeCell
		$this->excel->getActiveSheet()->getStyle('A1:L6')->applyFromArray($centerAlign);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN JUMLAH PENDONOR (ORANG)');
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', $tanggalRegistrasi1 . ' s/d ' . $tanggalRegistrasi2);
		$this->excel->getActiveSheet()->setCellValueExplicit('A3', 'UPTD');
		$this->excel->getActiveSheet()->setCellValueExplicit('A5', 'NO');
		$this->excel->getActiveSheet()->setCellValueExplicit('B5', 'KELOMPOK UMUR');
		$this->excel->getActiveSheet()->setCellValueExplicit('C5', 'JUMLAH TOTAL DONOR (ORANG)');
		$this->excel->getActiveSheet()->setCellValueExplicit('D5', 'LAKI-LAKI');
		$this->excel->getActiveSheet()->setCellValueExplicit('E5', 'PEREMPUAN');
		$this->excel->getActiveSheet()->setCellValueExplicit('F5', 'LAIN-LAIN');
		$this->excel->getActiveSheet()->setCellValueExplicit('G5', 'JENIS DONOR');
		$this->excel->getActiveSheet()->setCellValueExplicit('G6', 'SUKARELA');
		$this->excel->getActiveSheet()->setCellValueExplicit('H6', 'PENGANTI');
		$this->excel->getActiveSheet()->setCellValueExplicit('I5', 'JUMLAH DONOR CEKAL PERMANEN');
		$this->excel->getActiveSheet()->setCellValueExplicit('I6', 'SUKARELA)');
		$this->excel->getActiveSheet()->setCellValueExplicit('J6', 'PENGGANTI');
		$this->excel->getActiveSheet()->setCellValueExplicit('K5', 'JUMLAH DONOR CEKAL SEMENTARA (ORANG)');
		$this->excel->getActiveSheet()->setCellValueExplicit('K6', 'SUKARELA');
		$this->excel->getActiveSheet()->setCellValueExplicit('L6', 'PENGGANTI');
		$this->excel->getActiveSheet()->getStyle('A5:L6')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A5:L6')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A5:L6')->applyFromArray($headerStyle);
		$this->excel->getActiveSheet()->getStyle('A1:L3')->applyFromArray($headerStyle);


		$data = $this->laporan_jumlah_pendonor_model->cari_laporan_b1_model($inputs);
		$row = 6;
		if ($data && $data->num_rows() > 0) {
			$key = 0;
			foreach ($data->result_array() as $val) {
				$row++;
				$rowBorder = $row + 1;
				$total_1 += $val['TOTALDONOR'];
				$total_2 += $val['LAKI'];
				$total_3 += $val['PEREMPUAN'];
				$total_4 += $val['LAIN'];
				$total_5 += $val['SUKARELA'];
				$total_6 += $val['PENGGANTI'];
				$total_7 += $val['SUKARELACEKALPERMANEN'];
				$total_8 += $val['PENGGANTICEKALPERMANEN'];
				$total_9 += $val['SUKARELACEKALSEMENTARA'];
				$total_10 += $val['PENGGANTICEKALSEMENTARA'];
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $key + 1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $val['USIA']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $val['TOTALDONOR']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $val['LAKI']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $val['PEREMPUAN']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $row, $val['LAIN']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $row, $val['SUKARELA']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $row, $val['PENGGANTI']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $row, $val['SUKARELACEKALPERMANEN']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $row, $val['PENGGANTICEKALPERMANEN']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $row, $val['SUKARELACEKALSEMENTARA']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $row, $val['PENGGANTICEKALSEMENTARA']);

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

				$this->excel->getActiveSheet()->getStyle('A' . $row . ':L' . $row)->applyFromArray($styleArray);
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':L' . $row)->applyFromArray($centerAlign);

				$key++;
			}
			$addOnRow1 = $rowBorder + 1;
			$addOnRow2 = $rowBorder + 2;
			$this->excel->setActiveSheetIndex(0)->mergeCells('A' . $rowBorder . ':B' . $rowBorder); // mergeCell                                        
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':L' . $rowBorder)->applyFromArray($styleArray);
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $rowBorder, 'JUMLAH');
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow1, 'Tanggal Download: ' . Date("d-m-Y h:m:s"));
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow2, 'Petugas: ' . $this->session->userdata('fullname'));
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($centerAlign);
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($headerStyle);
			$this->excel->getActiveSheet()->getStyle('C' . $rowBorder . ':L' . $rowBorder)->applyFromArray($centerAlign);
		}

		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
		header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
	}

	function cari_laporan_b2()
	{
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
		$data = $this->laporan_jumlah_pendonor_model->cari_laporan_b2_model($inputs);

		if ($data && $data->num_rows() > 0) {
			foreach ($data->result_array() as $val) {
				$data_array[] = array(
					'kelompokUmur' => $val['USIA'],
					'jumlahTotalDonor(orang)' => $val['TOTALDONOR'],
					'baruOpos' => $val['OPOSBARU'],
					'baruOneg' => $val['ONEGBARU'],
					'baruApos' => $val['APOSBARU'],
					'baruAneg' => $val['ANEGBARU'],
					'baruBpos' => $val['BPOSBARU'],
					'baruBneg' => $val['BNEGBARU'],
					'baruABpos' => $val['ABPOSBARU'],
					'baruABneg' => $val['ABNEGBARU'],
					'baruXpos' => $val['TDKTAHUPOSBARU'],
					'baruXneg' => $val['TDKTAHUNEGBARU'],
					'ulangOpos' => $val['OPOS'],
					'ulangOneg' => $val['ONEG'],
					'ulangApos' => $val['APOS'],
					'ulangAneg' => $val['ANEG'],
					'ulangBpos' => $val['BPOS'],
					'ulangBneg' => $val['BNEG'],
					'ulangABpos' => $val['ABPOS'],
					'ulangABneg' => $val['ABNEG'],
					'ulangXpos' => $val['TDKTAHUPOS'],
					'ulangXneg' => $val['TDKTAHUNEG'],
				);

				$total_1 += $val['TOTALDONOR'];
				$total_2 += $val['OPOSBARU'];
				$total_3 += $val['ONEGBARU'];
				$total_4 += $val['APOSBARU'];
				$total_5 += $val['ANEGBARU'];
				$total_6 += $val['BPOSBARU'];
				$total_7 += $val['BNEGBARU'];
				$total_8 += $val['ABPOSBARU'];
				$total_9 += $val['ABNEGBARU'];
				$total_10 += $val['TDKTAHUPOSBARU'];
				$total_11 += $val['TDKTAHUNEGBARU'];
				$total_12 += $val['OPOS'];
				$total_13 += $val['ONEG'];
				$total_14 += $val['APOS'];
				$total_15 += $val['ANEG'];
				$total_16 += $val['BPOS'];
				$total_17 += $val['BNEG'];
				$total_18 += $val['ABPOS'];
				$total_19 += $val['ABNEG'];
				$total_20 += $val['TDKTAHUPOS'];
				$total_21 += $val['TDKTAHUNEG'];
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

	function download_excel_b2()
	{
		$inputs = $this->input->post();
		$this->load->library('excel');
		$filename = "laporan_jumlah_pendonor_baru_ulang.xls";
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

		$data = $this->laporan_jumlah_pendonor_model->cari_laporan_b2_model($inputs);
		$row = 8;
		if ($data && $data->num_rows() > 0) {
			$key = 0;
			foreach ($data->result_array() as $val) {
				$row++;
				$rowBorder = $row + 1;
				$total_1 += $val['TOTALDONOR'];
				$total_2 += $val['OPOSBARU'];
				$total_3 += $val['ONEGBARU'];
				$total_4 += $val['APOSBARU'];
				$total_5 += $val['ANEGBARU'];
				$total_6 += $val['BPOSBARU'];
				$total_7 += $val['BNEGBARU'];
				$total_8 += $val['ABPOSBARU'];
				$total_9 += $val['ABNEGBARU'];
				$total_10 += $val['TDKTAHUPOSBARU'];
				$total_11 += $val['TDKTAHUNEGBARU'];
				$total_12 += $val['OPOS'];
				$total_13 += $val['ONEG'];
				$total_14 += $val['APOS'];
				$total_15 += $val['ANEG'];
				$total_16 += $val['BPOS'];
				$total_17 += $val['BNEG'];
				$total_18 += $val['ABPOS'];
				$total_19 += $val['ABNEG'];
				$total_20 += $val['TDKTAHUPOS'];
				$total_21 += $val['TDKTAHUNEG'];
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $key + 1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $val['USIA']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $val['TOTALDONOR']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $val['OPOSBARU']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $val['ONEGBARU']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $row, $val['APOSBARU']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $row, $val['ANEGBARU']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $row, $val['BPOSBARU']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $row, $val['BNEGBARU']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $row, $val['ABPOSBARU']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $row, $val['ABNEGBARU']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $row, $val['TDKTAHUPOSBARU']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $row, $val['TDKTAHUNEGBARU']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(13, $row, $val['OPOS']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(14, $row, $val['ONEG']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(15, $row, $val['APOS']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(16, $row, $val['ANEG']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(17, $row, $val['BPOS']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(18, $row, $val['BNEG']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(19, $row, $val['ABPOS']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(20, $row, $val['ABNEG']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(21, $row, $val['TDKTAHUPOS']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(22, $row, $val['TDKTAHUNEG']);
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
