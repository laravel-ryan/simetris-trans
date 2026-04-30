<?php

if (!defined('BASEPATH')) {
	exit('No direct script access allowed');
}

class Laporan_pegawai_lapor_spt extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->helper(array('sdm_helper', 'application_helper'));
		$model = array('sdm/laporan_pegawai_lapor_spt_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->userId = $this->session->userdata('userid');
	}
	public function index()
	{
		$data = array();
		$this->render('sdm/view_laporan_pegawai_lapor_spt', $data, $this->menu, FALSE);
	}
	public function loadData($is_from_local = FALSE)
	{
		$post['tanggalAwal'] = $this->input->post("tanggalAwal");
		$post['tanggalAkhir'] = $this->input->post("tanggalAkhir");
		$post['satuanKerja'] = $this->input->post("satuanKerja");

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if (!empty($post)) {
			$data = $this->laporan_pegawai_lapor_spt_model->dbGetDataLaporan($post);
			if ($data) {
				$response['status'] = TRUE;
				$response['msg'] = "";
				$response['data'] = $data;
			} else {
				$response['msg'] = "Tidak ada data untuk ditampilkan.";
			}
		}

		if($is_from_local){
			return $response['data'];
		}
		else{
			echo json_encode($response);
		}
	}
	function getZipFileLaporanSpt()
	{
		$response = array(
			'status' => TRUE,
			'msg' => "File berhasil diunduh."
		);

		$post = $this->input->post();
		$path = !empty($post['mainPath']) ? $post['mainPath'] : '';

		if (empty($path)) {
			die("empty path! download failed.");
		}

		$this->load->library('zip');
		$expMainPath = explode('/', $path);
		$filename = end($expMainPath) . '.zip';
		$readDir = $this->zip->read_dir($path, FALSE);

		rrmdir($path);

		// echo json_encode($response);
		header('Set-Cookie: fileDownload=true; path=/');
		$this->zip->download($filename);
	}

	function downloadSingleFile()
	{
		$post = $this->input->post();

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'mainPath' => ''
		);

		$getMilliseconds = round(microtime(TRUE) * 1000);
		$mainPath = !empty($post['mainPath']) ? $post['mainPath'] : FCPATH . "/tmp_mount/{$getMilliseconds}_laporan_pegawai_lapor_spt";

		$file_laporan_spt = $this->laporan_pegawai_lapor_spt_model->getNamaFile($post['id']);

		if ($file_laporan_spt) {
			if (!is_dir($mainPath)) {
				// dir doesn't exist, make it
				mkdir($mainPath, 0777, true);
			}

			$mediaData = @getContentFileServer('upload_file_pegawai_sdm', $file_laporan_spt['LOKASI'].'/'.$file_laporan_spt['NAMA'], 'base64');
			$ext = pathinfo($file_laporan_spt['NAMA'], PATHINFO_EXTENSION);

			$nama_file = $file_laporan_spt['NIP'].'_'.$file_laporan_spt['NAMA_PEGAWAI'];
			$nama_file = str_replace(array('\'','.',',','"',''), '', $nama_file);
			$nama_file = str_replace(' ', '_', $nama_file);
			$nama_file = $nama_file.'.'.$ext;
			$file = $mainPath.'/'.$nama_file;


			file_put_contents($file, base64_decode($mediaData));
			$response['status'] = TRUE;
			$response['msg'] = "File berhasil diunduh.";
		} else {
			$response['msg'] = 'Gagal Download. Terdapat file yang tidak ditemukan.';
		}

		$response['mainPath'] = $mainPath;

		echo json_encode($response);
	}

	function downloadExcel(){
		$data = $this->loadData(TRUE);

		$this->load->library('excel');
		$filename = "laporan_pegawai_lapor_spt.xls";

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

		// $this->excel->getActiveSheet()
		// 		->getStyle('A4:H4')
		// 		->getAlignment()
		// 		->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		// $this->excel->getActiveSheet()
		// 		->getStyle('A4:H4')
		// 		->getAlignment()
		// 		->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);   //NO
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(45);  //NAMA
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);  //NIP
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(30);  //SATKER
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);  //TGL_LAPOR


		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:E1'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:E2'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:E3'); // mergeCell

		$this->excel->getActiveSheet()->getStyle('A1:E4')->applyFromArray($centerAlign);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN PEGAWAI LAPOR SPT');
		$this->excel->getActiveSheet()->setCellValueExplicit('A4', 'NO');
		$this->excel->getActiveSheet()->setCellValueExplicit('B4', 'NAMA');
		$this->excel->getActiveSheet()->setCellValueExplicit('C4', 'NIP', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('D4', 'SATKER');
		$this->excel->getActiveSheet()->setCellValueExplicit('E4', 'TGL LAPOR');
		$this->excel->getActiveSheet()->getStyle('A4:E4')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A4:E4')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A4:E4')->applyFromArray($headerStyle);
		$this->excel->getActiveSheet()->getStyle('A1:E3')->applyFromArray($headerStyle);

		$no = 0;
		$row = 4;
		foreach ($data as $key => $value) {
			$no++;
			$row++;
			$nip= str_pad($value['NIP'], 20, ' ', STR_PAD_BOTH);
			$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $no);
			$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $value['NAMA']);
			$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $nip, PHPExcel_Cell_DataType::TYPE_STRING);
			$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $value['SATKER']);
			$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $value['TGL_LAPOR']);
		}

		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
		header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
	}
}
