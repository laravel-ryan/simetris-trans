<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_kirim_eksternal extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model(array('uptd/trans_kirim_eksternal_model'));
		$this->menu['top_menu'] = TRUE;
	}
	public function index() {
		$data['title'] = 'UPTD - PENGIRIMAN DISTRIBUSI EKSTERNAL';
		$data['option_petugas'] = $this->get_option_petugas();
		$data['option_instansi_luar'] = $this->get_option_instansi_luar();
		$data['option_cara_bayar'] = $this->get_option_cara_bayar();
		$this->render('uptd/view_trans_kirim_eksternal', $data, $this->menu, FALSE);
	}
	function get_option_petugas() {
		$petugas = $this->trans_kirim_eksternal_model->get_petugas();
		$string_petugas = '<option value="">...</option>';
		foreach ($petugas as $row) {
			$string_petugas .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_petugas;
	}
	function get_option_instansi_luar() {
		$instansi_luar = $this->trans_kirim_eksternal_model->get_instansi_luar();
		$string_instansi_luar = '<option value="">...</option>';
		foreach ($instansi_luar as $row) {
			$string_instansi_luar .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_instansi_luar;
	}
	function get_option_cara_bayar() {
		$cara_bayar = $this->trans_kirim_eksternal_model->get_cara_bayar();
		$string_cara_bayar = '<option value="">...</option>';
		foreach ($cara_bayar as $row) {
			$string_cara_bayar .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_cara_bayar;
	}
	public function get_distribusi() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['noreg_distribusi']) AND empty($post['no_barcode']) AND empty($post['no_kantong']) AND empty($post['box_barcode']) AND (empty($post['waktu_distribusi_awal']) OR empty($post['waktu_distribusi_akhir']))) {
			$response['msg'] = 'Pencarian tanpa noreg pencatatan / barcode / no. kantong / box barcode harus memasukkan tanggal distribusi.';
			echo json_encode($response);
			return FALSE;
		}
		$data_distribusi = $this->trans_kirim_eksternal_model->get_distribusi($post);
		if (!empty($data_distribusi)) {
			$response['status'] = TRUE;
			$response['data'] = $data_distribusi;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data.';
		}
		echo json_encode($response);
	}
	public function get_detail_distribusi() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$box_barcode = $this->input->post('box_barcode');
		if (empty($box_barcode)) {
			echo json_encode($response);
			return FALSE;
		}
		$data_distribusi = $this->trans_kirim_eksternal_model->get_distribusi_detail($box_barcode);
		if (!empty($data_distribusi)) {
			if (empty($data_distribusi['no_bol'])) {
				$response['status'] = TRUE;
				$response['data'] = $data_distribusi;
				$response['msg'] = '';
			}else{
				$response['status'] = FALSE;
				$response['msg'] = 'Transaksi distribusi dengan box barcode <b>' . $box_barcode . '</b> telah dikirim dengan No. BOL <b>' . $data_distribusi['no_bol'] . '</b>.';
			}	
		} else {
			$response['msg'] = 'Data distribusi tidak ditemukan.';
		}
		echo json_encode($response);
	}
	public function simpan_pengiriman() {
		$response = array(
			'status' => FALSE,
			'no_bol' => '',
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['pengiriman']['no_bol'])) {
			$response['msg'] = 'No. BOL tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['pengiriman']['petugas'])) {
			$response['msg'] = 'Petugas tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['pengiriman']['dikirim_kepada'])) {
			$response['msg'] = 'Penerima tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		// if (empty($post['pengiriman']['ditagihkan_kepada'])) {
		// 	$response['msg'] = 'Tertagih tidak boleh kosong.';
		// 	echo json_encode($response);
		// 	return FALSE;
		// }
		if (empty($post['list_distribusi'])) {
			$response['msg'] = 'Data distribusi tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$flag_new = TRUE;
		if ($post['pengiriman']['no_bol'] == $post['list_distribusi'][0]['no_bol']) {
			$flag_new = FALSE;
		}
		$flag_exist = TRUE;
		$data_pengiriman_exist = $this->trans_kirim_eksternal_model->get_pengiriman_detail($post['pengiriman']['no_bol']);
		if (empty($data_pengiriman_exist)) {
			$flag_exist = FALSE;
		}
		if ($flag_exist AND $flag_new) {
			$response['msg'] = 'No. BOL <b>' . $post['pengiriman']['no_bol'] . '</b> sudah ada. Masukkan No. BOL yang lain.';
			echo json_encode($response);
			return FALSE;
		}
		$simpan = $this->trans_kirim_eksternal_model->simpan_pengiriman($post);
		if ($simpan['status']) {
			$response['status'] = TRUE;
			$response['no_bol'] = $simpan['no_bol'];
			$response['msg'] = 'Berhasil simpan pengiriman.';
		} else {
			$response['msg'] = 'Gagal simpan database.';
		}
		echo json_encode($response);
	}
	public function get_pengiriman() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['no_bol']) AND empty($post['petugas']) AND empty($post['dikirim_kepada']) AND empty($post['ditagihkan_kepada']) AND (empty($post['waktu_pengiriman_awal']) OR empty($post['waktu_pengiriman_akhir']))) {
			$response['msg'] = 'Pencarian tanpa no. BOL / petugas / penerima / tertagih harus memasukkan tanggal pengiriman.';
			echo json_encode($response);
			return FALSE;
		}
		$data_pengiriman = $this->trans_kirim_eksternal_model->get_pengiriman($post);
		if (!empty($data_pengiriman)) {
			$response['status'] = TRUE;
			$response['data'] = $data_pengiriman;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data.';
		}
		echo json_encode($response);
	}
	public function get_detail_pengiriman() {
		$response = array(
			'status' => FALSE,
			'data_pengiriman' => array(),
			'data_distribusi' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$no_bol = $this->input->post('no_bol');
		if (empty($no_bol)) {
			echo json_encode($response);
			return FALSE;
		}
		$data_pengiriman = $this->trans_kirim_eksternal_model->get_pengiriman_detail($no_bol);
		$data_distribusi = $this->trans_kirim_eksternal_model->get_pengiriman_list_distribusi($no_bol);
		if (!empty($data_pengiriman) AND !empty($data_distribusi)) {
			$data_pengiriman['jumlah_total'] = 0;
			$data_pengiriman['jumlah_volume'] = 0;
			foreach ($data_distribusi as $key => $distribusi) {
				$data_pengiriman['jumlah_total'] += $distribusi['jumlah'];
				$data_pengiriman['jumlah_volume'] += $distribusi['volume'];
				$data_distribusi[$key]['volume'] /= 1000;
			}
			$data_pengiriman['jumlah_volume'] /= 1000;
			$response['status'] = TRUE;
			$response['data_pengiriman'] = $data_pengiriman;
			$response['data_distribusi'] = $data_distribusi;
			$response['msg'] = '';
		}
		echo json_encode($response);
	}
	public function download_packing_slip($no_bol) {
		if (!empty($no_bol)) {
			$this->load->library('pdf');
				$param = array(
					'detail_pengiriman' => $this->trans_kirim_eksternal_model->get_packing_detail_pengiriman($no_bol),
					'list_distribusi' => $this->trans_kirim_eksternal_model->get_pengiriman_list_distribusi($no_bol),
					'list_kantong' => $this->trans_kirim_eksternal_model->get_packing_list_kantong($no_bol)
				);
				$param['detail_pengiriman']['volume'] = 0;
				$param['detail_pengiriman']['volume_liter'] = 0;
				$param['detail_pengiriman']['jumlah_kantong'] = 0;
				if (!empty($param['list_distribusi'])) {
					foreach ($param['list_distribusi'] as $value) {
						$param['detail_pengiriman']['volume'] += (int)$value['volume'];
						$param['detail_pengiriman']['jumlah_kantong'] += (int)$value['jumlah_kantong'];
					}
					$param['detail_pengiriman']['volume_liter'] = $param['detail_pengiriman']['volume'] / 1000;
				}
				if (!empty($param['detail_pengiriman'])) {
					$param['detail_pengiriman']['volume_liter'] = number_format((float)$param['detail_pengiriman']['volume_liter'], 3, '.', '');
					$this->load->view('uptd/view_cetak_packing_slip', $param, TRUE);
				} else {
					echo 'Data pengiriman tidak ditemukan.';
				}
		} else {
			echo 'Parameter tidak valid. No. BOL tidak boleh kosong.';
		}
	}
	public function cetak_alamat() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid.'
		);
		$no_bol = $this->input->post('no_bol');
		$custom_awal = $this->input->post('custom_awal');
		$custom_akhir = $this->input->post('custom_akhir');
		$custom_jumlah = $this->input->post('custom_jumlah');
		if (empty($no_bol)) {
			$response['msg'] = 'Bo. BOL tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$data_cetak = $this->trans_kirim_eksternal_model->get_cetak_alamat($no_bol);
		if (empty($data_cetak)) {
			$response['msg'] = 'Data tidak ditemukan.';
			echo json_encode($response);
			return FALSE;
		}
		$flag_custom = FALSE;
		if ($custom_jumlah != NULL AND $custom_jumlah != '') {
			if ((int)$custom_jumlah < 1) {
				$response['msg'] = 'Jumlah box minimal 1.';
				echo json_encode($response);
				return FALSE;
			}
			if ((int)$custom_awal < 1) {
				$response['msg'] = 'Box awal minimal 1.';
				echo json_encode($response);
				return FALSE;
			}
			if ((int)$custom_akhir < 1) {
				$response['msg'] = 'Box akhir minimal 1.';
				echo json_encode($response);
				return FALSE;
			}
			if ((int)$custom_awal > (int)$custom_jumlah) {
				$response['msg'] = 'Box awal tidak boleh melebihi jumlah box.';
				echo json_encode($response);
				return FALSE;
			}
			if ((int)$custom_akhir > (int)$custom_jumlah) {
				$response['msg'] = 'Box akhir tidak boleh melebihi jumlah box.';
				echo json_encode($response);
				return FALSE;
			}
			if ((int)$custom_awal > (int)$custom_akhir) {
				$response['msg'] = 'Box awal tidak boleh melebihi box akhir.';
				echo json_encode($response);
				return FALSE;
			}
			$flag_custom = TRUE;
			$data_cetak['jumlah'] = $custom_jumlah;
		}
		if (empty((int)$data_cetak['jumlah'])) {
			$response['msg'] = 'Data tidak ditemukan.';
			echo json_encode($response);
			return FALSE;
		}
		$ip = $_SERVER['REMOTE_ADDR'];
		// testing only
		// if ($ip == '10.1.1.50') {
		// 	$ip = '10.1.1.135';
		// }
		$kode_cetak = 'CETAK_LABEL_BESAR_LABU_DARAH_UPTD';
		$printer = $this->getKodePrinterByKodeCetakDok($ip, $kode_cetak, TRUE);
		if (empty($printer)) {
			$response['msg'] = 'Komputer yang digunakan (IP: ' . $ip . ') belum terdaftar untuk melakukan cetak label.';
			echo json_encode($response);
			return FALSE;
		}
		$flag_cetak = TRUE;
		$index_awal = 0;
		$index_akhir = (int)$data_cetak['jumlah'];
		if ($flag_custom) {
			$index_awal = (int)$custom_awal - 1;
			$index_akhir = (int)$custom_akhir;
		}
		// $testing = '';
		for ($index_awal; $index_awal < $index_akhir; $index_awal ++) {
			$content = '';
			$content .= 'SIZE 75 mm,55 mm' . "\n";
			$content .= 'DIRECTION 1' . "\n";
			$content .= 'CLS' . "\n";
			$content .= 'TEXT 10,10,"0",0,12,12,"' . 'BOL NO.: ' . $data_cetak['no_bol'] . '"' . "\n";
			$content .= 'TEXT 10,80,"0",0,11,11,"' . 'Shipped To:' . '"' . "\n";
			$content .= 'TEXT 10,115,"0",0,11,11,"' . $data_cetak['nama'] . '"' . "\n";
			$content .= 'BLOCK 10,150,575,75,"0",0,8,8,"' . $data_cetak['alamat'] . '"' . "\n";
			$content .= 'TEXT 10,225,"0",0,11,11,"' . 'Shipped From:' . '"' . "\n";
			$content .= 'TEXT 10,260,"0",0,11,11,"' . $data_cetak['dari'] . '"' . "\n";
			$content .= 'BLOCK 10,295,575,75,"0",0,8,8,"' . $data_cetak['dari_alamat'] . '"' . "\n";
			$content .= 'TEXT 40,375,"0",0,12,12,"' . 'Box' . '"' . "\n";
			$content .= 'BLOCK 90,375,180,50,"0",0,12,12,0,2,"' . ($index_awal + 1) . '"' . "\n";
			$content .= 'TEXT 290,375,"0",0,12,12,"' . 'of' . '"' . "\n";
			$content .= 'BLOCK 315,375,135,50,"0",0,12,12,0,2,"' . $data_cetak['jumlah'] . '"' . "\n";
			$content .= 'TEXT 470,375,"0",0,12,12,"' . 'Boxes' . '"' . "\n";
			$content .= 'PRINT 1,1' . "\n";
			$cetak = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $content);
			// $testing .= 'mencetak ' . ($index_awal + 1) . ' dari ' . $data_cetak['jumlah'] . '<br>';
			if ($cetak) {
			} else {
				$flag_cetak = FALSE;
			}
		}
		// echo json_encode($testing);
		if ($flag_cetak) {
			$response['status'] = TRUE;
			$response['msg'] = 'Label alamat berhasil dicetak.';
		} else {
			$response['msg'] = 'Terjadi kesalahan saat mengirim perintah cetak ke printer.';
		}
		echo json_encode($response);
	}
	public function validasi_password() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid'
		);
		$password = $this->input->post('password');
		if (empty($password)) {
			$response['msg'] = 'Password tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$cek_password = $this->trans_kirim_eksternal_model->cek_password($password);
		if ($cek_password) {
			$response['status'] = TRUE;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Password salah.';
		}
		echo json_encode($response);
	}
	public function download_pengiriman() {
		$no_bol = $this->input->post('no_bol');
		$data_pengiriman = $this->trans_kirim_eksternal_model->get_pengiriman_detail($no_bol);
		$data_distribusi = $this->trans_kirim_eksternal_model->get_pengiriman_list_distribusi($no_bol);
		if (!empty($data_pengiriman) AND !empty($data_distribusi)) {
			$data_pengiriman['jumlah_total'] = 0;
			$data_pengiriman['jumlah_volume'] = 0;
			foreach ($data_distribusi as $key => $distribusi) {
				$data_pengiriman['jumlah_total'] += $distribusi['jumlah'];
				$data_pengiriman['jumlah_volume'] += $distribusi['volume'];
			}
			$this->load->library('excel');
			$filename = 'data_pengiriman.xls';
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
			$this->excel->getActiveSheet()->setCellValue('A1', 'DATA PENGIRIMAN');
			$this->excel->setActiveSheetIndex(0)->mergeCells('A1:L1');
			$this->excel->getActiveSheet()
					->getStyle('A1:L1')
					->getAlignment()
					->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			$this->excel->getActiveSheet()
					->getStyle('A1:L1')
					->getAlignment()
					->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
			$this->excel->getActiveSheet()->getStyle('A1:L1')->getFont()->setBold(true);

			$this->excel->getActiveSheet()->setCellValue('B3', 'Waktu Pengiriman');
			$this->excel->getActiveSheet()->setCellValue('C3', $data_pengiriman['tgl_kirim']);
			$this->excel->getActiveSheet()->setCellValue('B4', 'No. BOL');
			$this->excel->getActiveSheet()->setCellValue('C4', $data_pengiriman['no_bol']);
			$this->excel->getActiveSheet()->setCellValue('B5', 'Petugas Pengiriman');
			$this->excel->getActiveSheet()->setCellValue('C5', $data_pengiriman['petugas']);
			$this->excel->getActiveSheet()->setCellValue('B6', 'Dikirimankan Kepada');
			$this->excel->getActiveSheet()->setCellValue('C6', $data_pengiriman['dikirim_kepada']);
			$this->excel->getActiveSheet()->setCellValue('B7', 'Ditagihkan Kepada');
			$this->excel->getActiveSheet()->setCellValue('C7', $data_pengiriman['ditagihkan_kepada']);
			$this->excel->getActiveSheet()->setCellValue('B8', 'Catatan');
			$this->excel->getActiveSheet()->setCellValue('C8', $data_pengiriman['catatan']);
			$this->excel->getActiveSheet()->setCellValue('B9', 'Jumlah Total');
			$this->excel->getActiveSheet()->setCellValue('C9', $data_pengiriman['jumlah_total']);
			$this->excel->getActiveSheet()->setCellValue('B10', 'Volume Total (mL)');
			$this->excel->getActiveSheet()->setCellValue('C10', $data_pengiriman['jumlah_volume']);

			$this->excel->getActiveSheet()->setCellValue('A12', 'NO.');
			$this->excel->getActiveSheet()->setCellValue('B12', 'BOX BARCODE');
			$this->excel->getActiveSheet()->setCellValue('C12', 'TGL. AFTAP PERTAMA');
			$this->excel->getActiveSheet()->setCellValue('D12', 'TGL. AFTAP PERTAMA SORT');
			$this->excel->getActiveSheet()->setCellValue('E12', 'TGL. AFTAP TERAKHIR');
			$this->excel->getActiveSheet()->setCellValue('F12', 'TGL. AFTAP TERAKHIR SORT');
			$this->excel->getActiveSheet()->setCellValue('G12', 'NOREG DISTRIBUSI');
			$this->excel->getActiveSheet()->setCellValue('H12', 'TGL. DISTRIBUSI');
			$this->excel->getActiveSheet()->setCellValue('I12', 'TGL. DISTRIBUSI SORT');
			$this->excel->getActiveSheet()->setCellValue('J12', 'PETUGAS DISTRIBUSI');
			$this->excel->getActiveSheet()->setCellValue('K12', 'JUMLAH');
			$this->excel->getActiveSheet()->setCellValue('L12', 'VOLUME (mL)');

			$this->excel->getActiveSheet()
					->getStyle('A12:L12')
					->getAlignment()
					->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			$this->excel->getActiveSheet()
					->getStyle('A12:L12')
					->getAlignment()
					->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
			$this->excel->getActiveSheet()->getStyle('A12:L12')->getFont()->setBold(true);

			$baris = 12;
			foreach ($data_distribusi as $key => $distribusi) {
				$baris++;
				$this->excel->getActiveSheet()->setCellValue('A' . $baris, $key + 1);
				$this->excel->getActiveSheet()->setCellValueExplicit('B' . $baris, $distribusi['box_barcode'], PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueExplicit('C' . $baris, $distribusi['tgl_aftap_pertama']);
				$this->excel->getActiveSheet()->setCellValueExplicit('D' . $baris, $distribusi['tgl_aftap_pertama_sort']);
				$this->excel->getActiveSheet()->setCellValueExplicit('E' . $baris, $distribusi['tgl_aftap_terakhir']);
				$this->excel->getActiveSheet()->setCellValueExplicit('F' . $baris, $distribusi['tgl_aftap_terakhir_sort']);
				$this->excel->getActiveSheet()->setCellValueExplicit('G' . $baris, $distribusi['noreg_distribusi'], PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueExplicit('H' . $baris, $distribusi['waktu_distribusi']);
				$this->excel->getActiveSheet()->setCellValueExplicit('I' . $baris, $distribusi['waktu_distribusi_sort']);
				$this->excel->getActiveSheet()->setCellValueExplicit('J' . $baris, $distribusi['petugas']);
				$this->excel->getActiveSheet()->setCellValue('K' . $baris, $distribusi['jumlah']);
				$this->excel->getActiveSheet()->setCellValue('L' . $baris, $distribusi['volume']);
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