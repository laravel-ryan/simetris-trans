<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_registrasi_pendonor extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->helper(array('all_registrasi'));
		$this->load->helper(array('uptd_helper'));
		$this->load->helper('pelayanan_irj_helper', 'menu_helper');
		$this->load->library('form_validation');
		$model = array('menu_model', 'uptd/laporan_registrasi_pendonor_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index()
	{
		$this->menu['active'] = 3;
		$this->render('uptd/view_laporan_registrasi_pendonor', '', $this->menu);
	}

	function cari_laporan()
	{
		$data_array = array();

		$inputs = $this->input->post();
		$data = $this->laporan_registrasi_pendonor_model->cari_laporan_model($inputs);
		if ($data->num_rows() > 0) {
			foreach ($data->result() as $i => $row) {
				$data_array[] = array(
					'noKartu' => $row->MPD_NO_KARTU,
					'tgl_registrasi' => $row->TGL_REG,
					'namaPendonor' => $row->MPD_NAMA_PENDONOR,
					'gender' => $row->MPD_GENDER,
					'golonganDarah' => $row->GOLDAR,
					'tglLahir' => $row->TGL_LAHIR,
					'umur' => $row->USIA,
					'alamat' => $row->ALAMAT,
					'noTlp' => $row->MPD_NOTELP,
					'hb' => $row->HB,
					'status_kantong' => $row->STATUS_KANTONG,
					'ket_status_kantong' => $row->KET_STATUS_KANTONG,
					'bb' => $row->BB,
					'status_donor' => $row->STATUS_DONOR,
					'status_terima' => $row->STATUS_TERIMA,
					'ket_status_terima' => $row->KET_STATUS_TERIMA
				);
			}
		}
		$allArray = array(
			'detail_data' => $data_array,
		);
		echo json_encode($allArray);
	}

	function cari_laporan_online()
	{
		$data_array = array();

		$inputs = $this->input->post();
		$data = $this->laporan_registrasi_pendonor_model->cari_laporan_online_model($inputs);
		if ($data->num_rows() > 0) {
			foreach ($data->result() as $i => $row) {
				$data_array[] = array(
					'tglRencana' => $row->TGL_RENCANA,
					'nik' => $row->TRDD_NO_IDENT,
					'namaPendonor' => $row->TRDD_NAMA,
					'gender' => $row->TRDD_GENDER,
					'golonganDarah' => $row->GOLDAR,
					'tglLahir' => $row->TGL_LAHIR,
					'umur' => $row->USIA,
					'alamat' => $row->ALAMAT,
					'noTlp' => $row->TRDD_TELP,
					'donorKe' => $row->TRDD_DONOR_KE,
					'tglDonorTerakhir' => $row->TGL_DONOR_TERAKHIR,
					'namaKegiatan' => $row->NAMA_KEGIATAN,
					'lokasi' => $row->LOKASI,
					'tglMendaftar' => $row->TGL_REQUEST
				);
			}
		}
		$allArray = array(
			'detail_data' => $data_array,
		);
		echo json_encode($allArray);
	}

	public function cariKantongDarah()
	{
		if ($this->input->post()) {
			$postdata = $this->input->post();
			$dbResult = $this->laporan_penerimaan_kantong_darah_model->getKantongTerima($postdata);
			$response = array();
			if ($dbResult->num_rows() > 0) {
				foreach ($dbResult->result() as $i => $row) {
					$row->NO = ($i + 1);
					$response[] = $row;
				}
			}
			echo json_encode($response);
			exit;
		}
	}

	function download_excel()
	{
		$inputs = $this->input->post();
		$this->load->library('excel');
		$filename = "laporan_registrasi_pendonor.xls";

		$tanggal_registrasi_1 = !empty($inputs['tanggalRegistrasi1']) ? $inputs['tanggalRegistrasi1'] : '';
		$tanggal_registrasi_2 = !empty($inputs['tanggalRegistrasi2']) ? $inputs['tanggalRegistrasi2'] : '';

		$style_array = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$center_align = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			)
		);

		$header_style = array(
			'font' => array(
				'bold' => true,
				'size' => 11
			)
		);

		$this->excel->getActiveSheet()
			->getStyle('A5:Q5')
			->getAlignment()
			->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$this->excel->getActiveSheet()
			->getStyle('A5:Q5')
			->getAlignment()
			->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);   //NO
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(10);  //MPD_NO_KARTU
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);  //TGL_REG
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(36);  //MPD_NAMA_PENDONOR
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(8);  //MPD_GENDER
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(18);  //GOLDAR
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);  //TGL LAHIR
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);  //UMUR
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(76);  //ALAMAT
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);  //MPD_NOTELP
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(10);  //HB
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(18);  //STATUS KANTONG
		$this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(36);  //KET. STATUS KANTONG
		$this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(18);  //BB
		$this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(18);  //STATUS DONOR
		$this->excel->getActiveSheet()->getColumnDimension('P')->setWidth(18);  //STATUS TERIMA
		$this->excel->getActiveSheet()->getColumnDimension('Q')->setWidth(36);  //KET. STATUS TERIMA

		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:J1'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:J2'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:J3'); // mergeCell

		$this->excel->getActiveSheet()->getStyle('A1:Q5')->applyFromArray($centerAlign);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN REGISTRASI PENDONOR');
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', $tanggal_registrasi_1 . ' s/d ' . $tanggal_registrasi_2);
		$this->excel->getActiveSheet()->setCellValueExplicit('A3', 'UPTD');
		$this->excel->getActiveSheet()->setCellValueExplicit('A5', 'NO');
		$this->excel->getActiveSheet()->setCellValueExplicit('B5', 'NO KARTU');
		$this->excel->getActiveSheet()->setCellValueExplicit('C5', 'TGL. REGISTRASI');
		$this->excel->getActiveSheet()->setCellValueExplicit('D5', 'NAMA PENDONOR');
		$this->excel->getActiveSheet()->setCellValueExplicit('E5', 'GENDER');
		$this->excel->getActiveSheet()->setCellValueExplicit('F5', 'GOLONGAN DARAH');
		$this->excel->getActiveSheet()->setCellValueExplicit('G5', 'TGL. LAHIR', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('H5', 'UMUR');
		$this->excel->getActiveSheet()->setCellValueExplicit('I5', 'ALAMAT');
		$this->excel->getActiveSheet()->setCellValueExplicit('J5', 'NO. TLP');
		$this->excel->getActiveSheet()->setCellValueExplicit('K5', 'HB');
		$this->excel->getActiveSheet()->setCellValueExplicit('L5', 'STATUS KANTONG');
		$this->excel->getActiveSheet()->setCellValueExplicit('M5', 'KET. STATUS KANTONG');
		$this->excel->getActiveSheet()->setCellValueExplicit('N5', 'BB');
		$this->excel->getActiveSheet()->setCellValueExplicit('O5', 'STATUS DONOR');
		$this->excel->getActiveSheet()->setCellValueExplicit('P5', 'STATUS TERIMA');
		$this->excel->getActiveSheet()->setCellValueExplicit('Q5', 'KET. STATUS TERIMA');
		$this->excel->getActiveSheet()->getStyle('A5:Q5')->applyFromArray($style_array);
		$this->excel->getActiveSheet()->getStyle('A5:Q5')->applyFromArray($center_align);
		$this->excel->getActiveSheet()->getStyle('A5:Q5')->applyFromArray($header_style);
		$this->excel->getActiveSheet()->getStyle('A1:J3')->applyFromArray($header_style);

		$data = $this->laporan_registrasi_pendonor_model->cari_laporan_model($inputs);
		$baris = 5;
		if ($data->num_rows() > 0) {
			$key = 0;
			foreach ($data->result() as $i => $row) {
				$baris++;
				$rowBorder = $baris + 1;
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $baris, $key + 1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $baris, $row->MPD_NO_KARTU);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $baris, $row->TGL_REG);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $baris, $row->MPD_NAMA_PENDONOR);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $baris, $row->MPD_GENDER);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $baris, $row->GOLDAR);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $baris, $row->TGL_LAHIR, PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $baris, $row->USIA, PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $baris, $row->ALAMAT);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $baris, ' ' . $row->MPD_NOTELP . ' ', PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $baris, ' ' . $row->HB . ' ', PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $baris, $row->STATUS_KANTONG);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $baris, $row->KET_STATUS_KANTONG);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(13, $baris, $row->BB);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(14, $baris, $row->STATUS_DONOR);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(15, $baris, $row->STATUS_TERIMA);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(16, $baris, $row->KET_STATUS_TERIMA);

				$this->excel->getActiveSheet()->getStyle('A' . $baris . ':Q' . $baris)->applyFromArray($style_array);
				$this->excel->getActiveSheet()->getStyle('A' . $baris . ':C' . $baris)->applyFromArray($center_align);
				$this->excel->getActiveSheet()->getStyle('E' . $baris . ':G' . $baris)->applyFromArray($center_align);
				$this->excel->getActiveSheet()->getStyle('Q' . $baris)->applyFromArray($center_align);

				$key++;
			}
			$addOnRow1 = $rowBorder + 1;
			$addOnRow2 = $rowBorder + 2;
			// $this->excel->setActiveSheetIndex(0)->mergeCells('A' . $rowBorder . ':I' . $rowBorder); // mergeCell 
			// $this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':I' . $rowBorder)->applyFromArray($styleArray);
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow1, 'Tanggal Download: ' . Date("d-m-Y h:m:s"));
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow2, 'Petugas: ' . $this->session->userdata('fullname'));
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($center_align);
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($header_style);
			$this->excel->getActiveSheet()->getStyle('C' . $rowBorder . ':Q' . $rowBorder)->applyFromArray($center_align);
		}

		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
		header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
	}

	function download_excel_online()
	{
		$inputs = $this->input->post();
		$this->load->library('excel');
		$filename = "laporan_registrasi_online.xls";

		$tanggal_registrasi_1_online = !empty($inputs['tanggalRegistrasi1Online']) ? $inputs['tanggalRegistrasi1Online'] : '';
		$tanggal_registrasi_2_online = !empty($inputs['tanggalRegistrasi2Online']) ? $inputs['tanggalRegistrasi2Online'] : '';

		$style_array = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$center_align = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			)
		);

		$header_style = array(
			'font' => array(
				'bold' => true,
				'size' => 11
			)
		);

		$this->excel->getActiveSheet()
			->getStyle('A5:Q5')
			->getAlignment()
			->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$this->excel->getActiveSheet()
			->getStyle('A5:Q5')
			->getAlignment()
			->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);   //NO
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(10);  //TGL_RENCANA
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);  //TRDD_NO_IDENT
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(36);  //TRDD_NAMA
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(8);  //TRDD_GENDER
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(18);  //GOLDAR
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);  //TGL LAHIR
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);  //UMUR
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(76);  //ALAMAT
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);  //TRDD_TELP
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(10);  //TRDD_DONOR_KE
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(18);  //TGL_DONOR_TERAKHIR
		$this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(36);  //TKU_NAMA_KEGIATAN
		$this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(18);  //TKU_LOKASI
		$this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(18);  //TGL_REQUEST

		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:J1'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:J2'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:J3'); // mergeCell

		$this->excel->getActiveSheet()->getStyle('A1:Q5')->applyFromArray($center_align);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN REGISTRASI ONLINE');
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', $tanggal_registrasi_1_online . ' s/d ' . $tanggal_registrasi_2_online);
		$this->excel->getActiveSheet()->setCellValueExplicit('A3', 'UPTD');
		$this->excel->getActiveSheet()->setCellValueExplicit('A5', 'NO');
		$this->excel->getActiveSheet()->setCellValueExplicit('B5', 'TGL. RENCANA');
		$this->excel->getActiveSheet()->setCellValueExplicit('C5', 'NIK');
		$this->excel->getActiveSheet()->setCellValueExplicit('D5', 'NAMA PENDONOR');
		$this->excel->getActiveSheet()->setCellValueExplicit('E5', 'GENDER');
		$this->excel->getActiveSheet()->setCellValueExplicit('F5', 'GOLONGAN DARAH');
		$this->excel->getActiveSheet()->setCellValueExplicit('G5', 'TGL. LAHIR', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('H5', 'UMUR');
		$this->excel->getActiveSheet()->setCellValueExplicit('I5', 'ALAMAT');
		$this->excel->getActiveSheet()->setCellValueExplicit('J5', 'NO. HP/TLP');
		$this->excel->getActiveSheet()->setCellValueExplicit('K5', 'DONOR KE');
		$this->excel->getActiveSheet()->setCellValueExplicit('L5', 'TGL. DONOR TERAKHIR');
		$this->excel->getActiveSheet()->setCellValueExplicit('M5', 'NAMA KEGIATAN');
		$this->excel->getActiveSheet()->setCellValueExplicit('N5', 'LOKASI');
		$this->excel->getActiveSheet()->setCellValueExplicit('O5', 'TGL. MENDAFTAR');
		$this->excel->getActiveSheet()->getStyle('A5:O5')->applyFromArray($style_array);
		$this->excel->getActiveSheet()->getStyle('A5:O5')->applyFromArray($center_align);
		$this->excel->getActiveSheet()->getStyle('A5:O5')->applyFromArray($header_style);
		$this->excel->getActiveSheet()->getStyle('A1:J3')->applyFromArray($header_style);

		$data = $this->laporan_registrasi_pendonor_model->cari_laporan_online_model($inputs);
		$baris = 5;
		if ($data->num_rows() > 0) {
			$key = 0;
			foreach ($data->result() as $i => $row) {
				$baris++;
				$rowBorder = $baris + 1;
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $baris, $key + 1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $baris, $row->TGL_RENCANA, PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $baris, $row->TRDD_NO_IDENT, PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $baris, $row->TRDD_NAMA);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $baris, $row->TRDD_GENDER);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $baris, $row->GOLDAR);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $baris, $row->TGL_LAHIR, PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $baris, $row->USIA, PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $baris, $row->ALAMAT);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $baris, $row->TRDD_TELP . ' ', PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $baris, $row->TRDD_DONOR_KE . ' ', PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $baris, $row->TGL_DONOR_TERAKHIR . ' ', PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $baris, $row->NAMA_KEGIATAN);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(13, $baris, $row->LOKASI);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(14, $baris, $row->TGL_REQUEST . ' ', PHPExcel_Cell_DataType::TYPE_STRING);

				$this->excel->getActiveSheet()->getStyle('A' . $baris . ':O' . $baris)->applyFromArray($style_array);
				$this->excel->getActiveSheet()->getStyle('A' . $baris . ':C' . $baris)->applyFromArray($center_align);
				$this->excel->getActiveSheet()->getStyle('E' . $baris . ':G' . $baris)->applyFromArray($center_align);
				$this->excel->getActiveSheet()->getStyle('O' . $baris)->applyFromArray($center_align);

				$key++;
			}
			$addOnRow1 = $rowBorder + 1;
			$addOnRow2 = $rowBorder + 2;
			// $this->excel->setActiveSheetIndex(0)->mergeCells('A' . $rowBorder . ':I' . $rowBorder); // mergeCell 
			// $this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':I' . $rowBorder)->applyFromArray($styleArray);
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow1, 'Tanggal Download: ' . Date("d-m-Y h:m:s"));
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow2, 'Petugas: ' . $this->session->userdata('fullname'));
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($center_align);
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($header_style);
			$this->excel->getActiveSheet()->getStyle('C' . $rowBorder . ':Q' . $rowBorder)->applyFromArray($center_align);
		}

		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
		header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
	}
}
