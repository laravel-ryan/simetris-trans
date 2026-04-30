<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_kinerja_user_aftap extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi', 'uptd_helper'));
		$this->load->model(array('uptd/laporan_kinerja_user_aftap_model'));
		$this->menu['top_menu'] = TRUE;
	}
	public function index() {
		$this->menu['active'] = 3;
		$this->render('uptd/view_laporan_kinerja_user_aftap', '', $this->menu);
	}
	function load_data_laporan() {
		$response = array(
			'detail_data' => array()
		);
		$post = $this->input->post();
		$data = $this->laporan_kinerja_user_aftap_model->cari_laporan($post);
		if($data->num_rows() > 0){
			foreach($data->result() as $i => $row){
				$btl = '';
				if($row->tpld_is_batal == 1){
					$btl = '<spam class="btl_js"></spam>';
				}
				$response['detail_data'][] = array(
					'no'=> ($i + 1) . '' . $btl,
					'tgl_aftap' => $row->tgl_aftap,
					'no_kartu' => $row->mpd_no_kartu,
					'nama_pendonor' => $row->mpd_nama_pendonor,
					'no_kantong' => $row->no_barcode,
					'no_fisik' => $row->no_kantong,
					'jenis_kantong' => $row->jenis_kantong,
					'golongan_darah' => $row->goldar,
					'vol_darah' => $row->volume_labu,
					'jenis_donor' => $row->jenis_donor,
					'no_rm_pasien' => $row->no_rm_pasien,
					'nama_pasien' => $row->nama_pasien,
					'status_diterima_labu_teks' => $row->status_diterima_labu_teks,
					'keterangan_ditolak' => $row->keterangan_ditolak,
					'petugas_regis' => $row->peg_reg_nama,
					'petugas_awal' => $row->peg_hb_nama,
					'petugas_aftap' => $row->peg_aftap_nama,
					'nama_rhesus' => $row->nama_rhesus
				);
			}
		}
		echo json_encode($response);
	}
	function download_excel() {
		$post = $this->input->post();
		$this->load->library('excel');
		$filename = 'Laporan_kinerja_user_aftap.xls';

		$tanggal_registrasi1 = !empty($post['tanggalRegistrasi1']) ? $post['tanggalRegistrasi1'] : '';
		$tanggal_registrasi2 = !empty($post['tanggalRegistrasi2']) ? $post['tanggalRegistrasi2'] : '';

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
				->getStyle('A5:R5')
				->getAlignment()
				->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$this->excel->getActiveSheet()
				->getStyle('A5:R5')
				->getAlignment()
				->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);   //NO
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);  //TGL/JAM
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);  //NO KARTU DONOR
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(36);  //MPD_NAMA_PENDONOR
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);  //NO. Barcode
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);  //NO. Fisik
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(19);  //Jenis Kantong
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);  //RHESUS
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(17);  //volume darah
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(20);  //jenis donor
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);  //NO. RM PASIEN
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(33);  //nama pasien
		$this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(33);  //petugas Reg Donor
		$this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(33);  //Petugas Pemeriksa awal
		$this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(33);  //petugas aftap
		$this->excel->getActiveSheet()->getColumnDimension('P')->setWidth(15);  //batal status
		$this->excel->getActiveSheet()->getColumnDimension('Q')->setWidth(15);  //status diterima
		$this->excel->getActiveSheet()->getColumnDimension('R')->setWidth(20);  //keterangan ditolak

		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:R1'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:R2'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:R3'); // mergeCell

		$this->excel->getActiveSheet()->getStyle('A1:R5')->applyFromArray($center_align);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN KINERJA USER AFTAP');
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', $tanggal_registrasi1 . ' s/d ' . $tanggal_registrasi2);
		$this->excel->getActiveSheet()->setCellValueExplicit('A3', 'UPTD - LAPORAN AFTAP');
		$this->excel->getActiveSheet()->setCellValueExplicit('A5', 'NO');
		$this->excel->getActiveSheet()->setCellValueExplicit('B5', 'TANGGAL/JAM', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('C5', 'NO. KARTU DONOR');
		$this->excel->getActiveSheet()->setCellValueExplicit('D5', 'NAMA PENDONOR');
		$this->excel->getActiveSheet()->setCellValueExplicit('E5', 'NO. BARCODE');
		$this->excel->getActiveSheet()->setCellValueExplicit('F5', 'NO. FISIK');
		$this->excel->getActiveSheet()->setCellValueExplicit('G5', 'JENIS KANTONG');
		$this->excel->getActiveSheet()->setCellValueExplicit('H5', 'RHESUS');
		$this->excel->getActiveSheet()->setCellValueExplicit('I5', 'VOLUME DARAH', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('J5', 'JENIS DONOR');
		$this->excel->getActiveSheet()->setCellValueExplicit('K5', 'NO. RM PASIEN');
		$this->excel->getActiveSheet()->setCellValueExplicit('L5', 'NAMA PASIEN');
		$this->excel->getActiveSheet()->setCellValueExplicit('M5', 'PETUGAS REGISTER DONOR');
		$this->excel->getActiveSheet()->setCellValueExplicit('N5', 'PETUGAS PEMERIKSAAN AWAL');
		$this->excel->getActiveSheet()->setCellValueExplicit('O5', 'PETUGAS AFTAP');
		$this->excel->getActiveSheet()->setCellValueExplicit('P5', 'STATUS BATAL');
		$this->excel->getActiveSheet()->setCellValueExplicit('Q5', 'STATUS DITERIMA');
		$this->excel->getActiveSheet()->setCellValueExplicit('R5', 'KETERANGAN DITOLAK');
		$this->excel->getActiveSheet()->getStyle('A5:R5')->applyFromArray($style_array);
		$this->excel->getActiveSheet()->getStyle('A5:R5')->applyFromArray($center_align);
		$this->excel->getActiveSheet()->getStyle('A5:R5')->applyFromArray($header_style);
		$this->excel->getActiveSheet()->getStyle('A1:R3')->applyFromArray($header_style);

		$data = $this->laporan_kinerja_user_aftap_model->cari_laporan($post);
		$baris = 5;
		if($data->num_rows() > 0){
			$key = 0;
			foreach($data->result() as $i => $row){
				$baris++;
				$row_border = $baris + 1;
				$status_aftap = '';
				if($row->tpld_is_batal == 1){
					$status_aftap = 'Batal';
				}
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $baris, $key + 1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $baris, $row->tgl_aftap, PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $baris, $row->mpd_no_kartu);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $baris, $row->mpd_nama_pendonor);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $baris, $row->no_barcode, PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $baris, $row->no_kantong, PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $baris, $row->jenis_kantong);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $baris, $row->nama_rhesus);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $baris, $row->volume_labu, PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $baris, $row->jenis_donor);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $baris, $row->no_rm_pasien, PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $baris, $row->nama_pasien);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $baris, $row->peg_reg_nama);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(13, $baris, $row->peg_hb_nama);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(14, $baris, $row->peg_aftap_nama);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(15, $baris, $status_aftap);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(16, $baris, $row->status_diterima_labu_teks);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(17, $baris, $row->keterangan_ditolak);

				$this->excel->getActiveSheet()->getStyle('A' . $baris . ':R' . $baris)->applyFromArray($style_array);
				$this->excel->getActiveSheet()->getStyle('A' . $baris . ':C' . $baris)->applyFromArray($center_align);
				$this->excel->getActiveSheet()->getStyle('E' . $baris . ':K' . $baris)->applyFromArray($center_align);
				$this->excel->getActiveSheet()->getStyle('O' . $baris . ':R' . $baris)->applyFromArray($center_align);

				$key++;
			}
			$add_on_row1 = $row_border + 1;
			$add_on_row2 = $row_border + 2;
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $add_on_row1, 'Tanggal Download: ' . Date("d-m-Y h:m:s"));
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $add_on_row2, 'Petugas: ' . $this->session->userdata('fullname'));
			$this->excel->getActiveSheet()->getStyle('A' . $row_border)->applyFromArray($center_align);
			$this->excel->getActiveSheet()->getStyle('A' . $row_border)->applyFromArray($header_style);
			$this->excel->getActiveSheet()->getStyle('C' . $row_border . ':R' . $row_border)->applyFromArray($center_align);
		}

		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
		header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache
		$obj_writer = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$obj_writer->save('php://output');
	}
}
