<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_distribusi_eksternal extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model(array('uptd/laporan_distribusi_eksternal_model'));
		$this->menu['top_menu'] = TRUE;
	}
	public function index() {
		$data['title'] = 'UPTD - LAPORAN DISTRIBUSI EKSTERNAL';
		$data['option_petugas'] = $this->get_option_petugas();
		$data['option_master_penyimpanan_all'] = $this->get_option_master_penyimpanan(TRUE);
		$data['option_jenis_komponen'] = $this->get_option_jenis_komponen();
		$data['option_kategori_volume'] = $this->get_option_kategori_volume();
		$data['option_golongan_darah'] = $this->get_option_golongan_darah();
		$this->render('uptd/view_laporan_distribusi_eksternal', $data, $this->menu, FALSE);
	}
	function get_option_petugas() {
		$petugas = $this->laporan_distribusi_eksternal_model->get_petugas();
		$string_petugas = '<option value="">...</option>';
		foreach ($petugas as $row) {
			$string_petugas .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_petugas;
	}
	function get_option_master_penyimpanan($all = TRUE) {
		$master_penyimpanan = $this->laporan_distribusi_eksternal_model->get_master_penyimpanan();
		$string_master_penyimpanan = '<option value="">...</option>';
		foreach ($master_penyimpanan as $row) {
			if ($all OR $row['status_kode'] == '1') {
				$string_master_penyimpanan .= '<option value="' . $row['alat_kode'] . '">' . $row['alat'] . '</option>';
			}
		}
		return $string_master_penyimpanan;
	}
	function get_option_jenis_komponen() {
		$jenis_komponen = $this->laporan_distribusi_eksternal_model->get_jenis_komponen();
		$string_jenis_komponen = '<option value="">...</option>';
		foreach ($jenis_komponen as $row) {
			$string_jenis_komponen .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_jenis_komponen;
	}
	function get_option_kategori_volume() {
		$kategori_volume = $this->laporan_distribusi_eksternal_model->get_kategori_volume();
		$string_kategori_volume = '<option value="">...</option>';
		foreach ($kategori_volume as $row) {
			$string_kategori_volume .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_kategori_volume;
	}
	function get_option_golongan_darah() {
		$golongan_darah = $this->laporan_distribusi_eksternal_model->get_golongan_darah();
		$string_golongan_darah = '<option value="">...</option>';
		foreach ($golongan_darah as $row) {
			$string_golongan_darah .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_golongan_darah;
	}
	public function get_rekapitulasi() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'total_volume' => 0,
			'total_harga' => 0,
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['no_bol']) AND empty($post['box_barcode']) AND (empty($post['waktu_pencatatan_awal']) OR empty($post['waktu_pencatatan_akhir'])) AND (empty($post['waktu_aftap_awal']) OR empty($post['waktu_aftap_akhir']))) {
			$response['msg'] = 'Pencarian tanpa No. BOL / atau Box Barcode, harap masukkan waktu pencatatan atau waktu aftap.';
			echo json_encode($response);
			return FALSE;
		}
		$data_rekapitulasi = $this->laporan_distribusi_eksternal_model->get_rekapitulasi($post);
		if (!empty($data_rekapitulasi)) {
			$harga_per_liter = 1152000;
			$total_volume = 0;
			foreach ($data_rekapitulasi as $key => $kantong) {
				$data_rekapitulasi[$key]['volume'] = filter_var($kantong['volume'], FILTER_SANITIZE_NUMBER_INT);
				$data_rekapitulasi[$key]['sifilis_sco'] = $kantong['sifilis_sco'] ? (float) $kantong['sifilis_sco'] : '-';
				$data_rekapitulasi[$key]['hbsag_sco'] = $kantong['hbsag_sco'] ? (float) $kantong['hbsag_sco'] : '-';
				$data_rekapitulasi[$key]['hcv_sco'] = $kantong['hcv_sco'] ? (float) $kantong['hcv_sco'] : '-';
				$data_rekapitulasi[$key]['hiv_sco'] = $kantong['hiv_sco'] ? (float) $kantong['hiv_sco'] : '-';
				$data_rekapitulasi[$key]['nat_sco'] = $kantong['nat_sco'] ? (float) $kantong['nat_sco'] : '-';
				$total_volume += (int)$kantong['volume'];
			}
			$response['status'] = TRUE;
			$response['data'] = $data_rekapitulasi;
			$response['total_volume'] = (float)($total_volume / 1000);
			$response['total_harga'] = (int)($total_volume / 1000 * $harga_per_liter);
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data.';
		}
		echo json_encode($response);
	}
	public function download_rekapitulasi() {
		$post = $this->input->post();
		$data_rekapitulasi = $this->laporan_distribusi_eksternal_model->get_rekapitulasi($post);
		if (!empty($data_rekapitulasi)) {
			$this->load->library('excel');
			$filename = 'data_rekapitulasi.xls';
			$styleArrayBorder = array(
				'borders' => array(
					'allborders' => array(
						'style' => PHPExcel_Style_Border::BORDER_THIN
					)
				)
			);
			$styleArrayAlignment = array(
				'alignment' => array(
					'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
			$this->excel->getActiveSheet()->setCellValue('B1', 'REKAPITULASI');
			$this->excel->getActiveSheet()->getStyle('B1')->getFont()->setBold(true);

			$this->excel->getActiveSheet()->setCellValue('A3', 'NO.');
			$this->excel->setActiveSheetIndex(0)->mergeCells('A3:A4');
			$this->excel->getActiveSheet()->setCellValue('B3', 'NO. BARCODE');
			$this->excel->setActiveSheetIndex(0)->mergeCells('B3:B4');
			$this->excel->getActiveSheet()->setCellValue('C3', 'NO. KANTONG');
			$this->excel->setActiveSheetIndex(0)->mergeCells('C3:C4');
			$this->excel->getActiveSheet()->setCellValue('D3', 'GOLDAR');
			$this->excel->setActiveSheetIndex(0)->mergeCells('D3:D4');
			$this->excel->getActiveSheet()->setCellValue('E3', 'TANGGAL AFTAP');
			$this->excel->setActiveSheetIndex(0)->mergeCells('E3:F3');
			$this->excel->getActiveSheet()->setCellValue('E4', 'DD-MM-YYYY');
			$this->excel->getActiveSheet()->setCellValue('F4', 'YYYY-MM-DD');
			$this->excel->getActiveSheet()->setCellValue('G3', 'TANGGAL EXPIRED');
			$this->excel->setActiveSheetIndex(0)->mergeCells('G3:H3');
			$this->excel->getActiveSheet()->setCellValue('G4', 'DD-MM-YYYY');
			$this->excel->getActiveSheet()->setCellValue('H4', 'YYYY-MM-DD');
			$this->excel->getActiveSheet()->setCellValue('I3', 'JENIS');
			$this->excel->setActiveSheetIndex(0)->mergeCells('I3:I4');
			$this->excel->getActiveSheet()->setCellValue('J3', 'VOLUME');
			$this->excel->setActiveSheetIndex(0)->mergeCells('J3:J4');
			$this->excel->getActiveSheet()->setCellValue('K3', 'SIFILIS');
			$this->excel->setActiveSheetIndex(0)->mergeCells('K3:L3');
			$this->excel->getActiveSheet()->setCellValue('K4', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('L4', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('M3', 'HBSAG');
			$this->excel->setActiveSheetIndex(0)->mergeCells('M3:N3');
			$this->excel->getActiveSheet()->setCellValue('M4', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('N4', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('O3', 'HCV');
			$this->excel->setActiveSheetIndex(0)->mergeCells('O3:P3');
			$this->excel->getActiveSheet()->setCellValue('O4', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('P4', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('Q3', 'HIV');
			$this->excel->setActiveSheetIndex(0)->mergeCells('Q3:R3');
			$this->excel->getActiveSheet()->setCellValue('Q4', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('R4', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('S3', 'NAT');
			$this->excel->setActiveSheetIndex(0)->mergeCells('S3:T3');
			$this->excel->getActiveSheet()->setCellValue('S4', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('T4', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('U3', 'DISTRIBUSI');
			$this->excel->setActiveSheetIndex(0)->mergeCells('U3:U4');
			$this->excel->getActiveSheet()->setCellValue('V3', 'BOX BARCODE');
			$this->excel->setActiveSheetIndex(0)->mergeCells('V3:V4');
			$this->excel->getActiveSheet()->setCellValue('W3', 'PENGIRIMAN');
			$this->excel->setActiveSheetIndex(0)->mergeCells('W3:W4');
			$this->excel->getActiveSheet()->setCellValue('X3', 'NO. BOL');
			$this->excel->setActiveSheetIndex(0)->mergeCells('X3:X4');

			$this->excel->getActiveSheet()
					->getStyle('A3:X4')
					->getAlignment()
					->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			$this->excel->getActiveSheet()
					->getStyle('A3:X4')
					->getAlignment()
					->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
			$this->excel->getActiveSheet()->getStyle('A3:X4')->getFont()->setBold(true);

			$baris = 4;
			if (!empty($data_rekapitulasi)) {
				foreach ($data_rekapitulasi as $key => $kantong) {
					$baris++;
					$this->excel->getActiveSheet()->setCellValueExplicit('A' . $baris, (float) ($key + 1));
					$this->excel->getActiveSheet()->setCellValueExplicit('B' . $baris, $kantong['no_barcode'], PHPExcel_Cell_DataType::TYPE_STRING);
					$this->excel->getActiveSheet()->setCellValueExplicit('C' . $baris, $kantong['no_kantong'], PHPExcel_Cell_DataType::TYPE_STRING);
					$this->excel->getActiveSheet()->setCellValueExplicit('D' . $baris, $kantong['goldar']);
					$this->excel->getActiveSheet()->setCellValueExplicit('E' . $baris, $kantong['tgl_aftap']);
					$this->excel->getActiveSheet()->setCellValueExplicit('F' . $baris, $kantong['tgl_aftap_sort']);
					$this->excel->getActiveSheet()->setCellValueExplicit('G' . $baris, $kantong['tgl_expired']);
					$this->excel->getActiveSheet()->setCellValueExplicit('H' . $baris, $kantong['tgl_expired_sort']);
					$this->excel->getActiveSheet()->setCellValueExplicit('I' . $baris, $kantong['jenis_lengkap']);
					$this->excel->getActiveSheet()->setCellValueExplicit('J' . $baris, (float) (filter_var($kantong['volume'], FILTER_SANITIZE_NUMBER_INT)));
					$this->excel->getActiveSheet()->setCellValueExplicit('K' . $baris, $kantong['sifilis_sco'] ? number_format((float)$kantong['sifilis_sco'], 2, '.', '') : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('L' . $baris, $kantong['sifilis_hasil'] ? $kantong['sifilis_hasil'] : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('M' . $baris, $kantong['hbsag_sco'] ? number_format((float)$kantong['hbsag_sco'], 2, '.', '') : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('N' . $baris, $kantong['hbsag_hasil'] ? $kantong['hbsag_hasil'] : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('O' . $baris, $kantong['hcv_sco'] ? number_format((float)$kantong['hcv_sco'], 2, '.', '') : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('P' . $baris, $kantong['hcv_hasil'] ? $kantong['hcv_hasil'] : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('Q' . $baris, $kantong['hiv_sco'] ? number_format((float)$kantong['hiv_sco'], 2, '.', '') : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('R' . $baris, $kantong['hiv_hasil'] ? $kantong['hiv_hasil'] : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('S' . $baris, $kantong['nat_sco'] ? number_format((float)$kantong['nat_sco'], 2, '.', '') : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('T' . $baris, $kantong['nat_hasil'] ? $kantong['nat_hasil'] : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('U' . $baris, $kantong['status_distribusi']);
					$this->excel->getActiveSheet()->setCellValueExplicit('V' . $baris, $kantong['box_barcode']);
					$this->excel->getActiveSheet()->setCellValueExplicit('W' . $baris, $kantong['status_pengiriman']);
					$this->excel->getActiveSheet()->setCellValueExplicit('X' . $baris, $kantong['no_bol']);
				}
			}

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
			$this->excel->getActiveSheet()->getColumnDimension('W')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('X')->setAutoSize(true);

			$this->excel->getActiveSheet()->setCellValueExplicit('B' . ($baris + 2), 'Tanggal Download: ' . Date('d-m-Y h:m:s'));
			$this->excel->getActiveSheet()->setCellValueExplicit('B' . ($baris + 3), 'Petugas: ' . $this->session->userdata('fullname'));

			header('Set-Cookie: fileDownload=true; path=/');
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment;filename="' . $filename . '"');
			header('Cache-Control: max-age=0');
			$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
			$objWriter->save('php://output');
			exit;
		}
	}
}