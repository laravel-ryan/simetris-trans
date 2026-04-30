<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_distribusi_eksternal extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model(array('uptd/trans_distribusi_eksternal_model'));
		$this->menu['top_menu'] = TRUE;
	}
	public function index() {
		$data['title'] = 'UPTD - PENGEPAKAN DISTRIBUSI EKSTERNAL';
		$data['option_petugas'] = $this->get_option_petugas();
		$data['option_jenis_darah'] = $this->get_option_jenis_darah();
		$this->render('uptd/view_trans_distribusi_eksternal', $data, $this->menu, FALSE);
	}
	function get_option_petugas() {
		$petugas = $this->trans_distribusi_eksternal_model->get_petugas();
		$string_petugas = '<option value="">...</option>';
		foreach ($petugas as $row) {
			$string_petugas .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_petugas;
	}
	function get_option_jenis_darah() {
		$jenis_darah = $this->trans_distribusi_eksternal_model->get_jenis_darah();
		$string_jenis_darah = '<option value="">...</option>';
		foreach ($jenis_darah as $row) {
			$string_jenis_darah .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_jenis_darah;
	}
	public function simpan_distribusi() {
		$response = array(
			'status' => FALSE,
			'id' => '',
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['distribusi']['petugas'])) {
			$response['msg'] = 'Petugas tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$simpan = $this->trans_distribusi_eksternal_model->simpan_distribusi($post);
		if ($simpan['status']) {
			$response['status'] = TRUE;
			$response['id'] = $simpan['id'];
			$response['msg'] = 'Berhasil simpan distribusi.';
		} else {
			$response['msg'] = 'Gagal simpan database.';
		}
		echo json_encode($response);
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
		$data_distribusi = $this->trans_distribusi_eksternal_model->get_distribusi($post);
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
			'status_distribusi' => FALSE,
			'data_distribusi' => array(),
			'status_kantong' => FALSE,
			'data_kantong' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$id = $this->input->post('id');
		if (empty($id)) {
			echo json_encode($response);
			return FALSE;
		}
		$data_distribusi = $this->trans_distribusi_eksternal_model->get_distribusi_detail($id);
		if (!empty($data_distribusi)) {
			$response['status_distribusi'] = TRUE;
			$response['data_distribusi'] = $data_distribusi;
			$response['msg'] = '';

			$data_kantong = $this->trans_distribusi_eksternal_model->get_distribusi_list_kantong($id);
			if (!empty($data_kantong)) {
				foreach ($data_kantong as $key => $kantong) {
					$data_kantong[$key]['volume'] = filter_var($kantong['volume'], FILTER_SANITIZE_NUMBER_INT);
					$data_kantong[$key]['sifilis_sco'] = $kantong['sifilis_sco'] ? (float) $kantong['sifilis_sco'] : '-';
					$data_kantong[$key]['hbsag_sco'] = $kantong['hbsag_sco'] ? (float) $kantong['hbsag_sco'] : '-';
					$data_kantong[$key]['hcv_sco'] = $kantong['hcv_sco'] ? (float) $kantong['hcv_sco'] : '-';
					$data_kantong[$key]['hiv_sco'] = $kantong['hiv_sco'] ? (float) $kantong['hiv_sco'] : '-';
					$data_kantong[$key]['nat_sco'] = $kantong['nat_sco'] ? (float) $kantong['nat_sco'] : '-';
				}
				$response['data_kantong'] = $data_kantong;
				$response['status_kantong'] = TRUE;
			}
		} else {
			$response['msg'] = 'Tidak ditemukan data.';
		}
		echo json_encode($response);
	}
	public function get_detail_labu_distribusi() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$no_barcode = $this->input->post('no_barcode');
		if (!empty($no_barcode)) {
			$data_pengecekan = $this->trans_distribusi_eksternal_model->cek_barcode_all($no_barcode);
			if (empty($data_pengecekan)) {
				$response['msg'] = 'Kantong tidak ditemukan.';
				echo json_encode($response);
				return FALSE;
			}
			if (empty($data_pengecekan['is_pencatatan_eksternal'])) {
				$response['msg'] = 'Kantong darah dengan barcode <b>' . $data_pengecekan['no_barcode'] . '</b> belum dicatatat di transaksi pencatatan.';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_distribusi_eksternal'])) {
				$response['msg'] = 'Kantong darah dengan barcode <b>' . $data_pengecekan['no_barcode'] . '</b> sudah ada dalam transaksi distribusi dengan noreg <b>' . $data_pengecekan['noreg_distribusi'] . '</b>.';
				echo json_encode($response);
				return FALSE;
			}
			$data_cut_off = $this->trans_distribusi_eksternal_model->get_cut_off();
			if (!empty($data_pengecekan['is_cut_off_tanggal'])) {
				$response['msg'] = 'Tanggal aftap (<b>' . $data_pengecekan['tgl_aftap'] . '</b>) lebih dari tanggal cut off (<b>' . $data_cut_off['cut_off_tanggal'] . '</b>).';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_cut_off_jenis_darah'])) {
				$response['msg'] = 'Kantong darah berjenis <b>' . $data_pengecekan['jenis_darah'] . '</b>.';
				$response['msg'] .= '<br>Jenis darah yang diperbolehkan hanya <b>'. $data_cut_off['cut_off_jenis_darah_nama'] . '</b>.';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_cut_off_volume'])) {
				$string_keterangan_volume = '';
				if (!empty($data_cut_off['cut_off_volume_min']) AND !empty($data_cut_off['cut_off_volume_max'])) {
					$string_keterangan_volume = 'antara ' . $data_cut_off['cut_off_volume_min'] . ' dan ' . $data_cut_off['cut_off_volume_max'];
				} else if (!empty($data_cut_off['cut_off_volume_min'])) {
					$string_keterangan_volume = 'lebih dari ' . $data_cut_off['cut_off_volume_min'];
				} else if (!empty($data_cut_off['cut_off_volume_max'])) {
					$string_keterangan_volume = 'kurang dari ' . $data_cut_off['cut_off_volume_max'];
				}
				$response['msg'] = 'Kantong darah memiliki volume <b>' . $data_pengecekan['volume'] . '</b>.<br>Volume yang diperbolehkan <b>' . $string_keterangan_volume . '</b>.';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_cut_off_is_nat'])) {
				$response['msg'] = 'Kantong darah <b>tidak memiliki hasil</b> pada pemeriksaan NAT atau memiliki <b>hasil Reaktif</b>.';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_cut_off_is_not_expired'])) {
				$response['msg'] = 'Kantong telah expired pada <b>' . $data_pengecekan['tgl_expired'] . '</b>.';
				echo json_encode($response);
				return FALSE;
			}
			$data_detail = $this->trans_distribusi_eksternal_model->get_detail_barcode($no_barcode, TRUE);
			if (!empty($data_detail)) {
				$data_detail['volume'] = filter_var($data_detail['volume'], FILTER_SANITIZE_NUMBER_INT);
				$data_detail['sifilis_sco'] = $data_detail['sifilis_sco'] ? (float) $data_detail['sifilis_sco'] : '-';
				$data_detail['hbsag_sco'] = $data_detail['hbsag_sco'] ? (float) $data_detail['hbsag_sco'] : '-';
				$data_detail['hcv_sco'] = $data_detail['hcv_sco'] ? (float) $data_detail['hcv_sco'] : '-';
				$data_detail['hiv_sco'] = $data_detail['hiv_sco'] ? (float) $data_detail['hiv_sco'] : '-';
				$data_detail['nat_sco'] = $data_detail['nat_sco'] ? (float) $data_detail['nat_sco'] : '-';
				$response['status'] = TRUE;
				$response['data'] = $data_detail;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Tidak ditemukan data.';
			}
		}
		echo json_encode($response);
	}
	public function download_distribusi() {
		$id = $this->input->post('id');
		$data_distribusi = $this->trans_distribusi_eksternal_model->get_distribusi_detail($id);
		if (!empty($data_distribusi)) {
			$this->load->library('excel');
			$filename = 'data_distribusi.xls';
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
			$this->excel->getActiveSheet()->setCellValue('B1', 'DATA DISTRIBUSI');
			$this->excel->getActiveSheet()->getStyle('B1')->getFont()->setBold(true);

			$this->excel->getActiveSheet()->setCellValue('B3', 'Waktu Distribusi');
			$this->excel->getActiveSheet()->setCellValue('C3', $data_distribusi['waktu_distribusi']);
			$this->excel->getActiveSheet()->setCellValue('B4', 'Noreg Distribusi');
			$this->excel->getActiveSheet()->setCellValue('C4', $data_distribusi['noreg_distribusi']);
			$this->excel->getActiveSheet()->setCellValue('B5', 'Petugas');
			$this->excel->getActiveSheet()->setCellValue('C5', $data_distribusi['petugas']);
			$this->excel->getActiveSheet()->setCellValue('B6', 'Box Barcode');
			$this->excel->getActiveSheet()->setCellValue('C6', $data_distribusi['box_barcode']);

			$this->excel->getActiveSheet()->setCellValue('A8', 'NO.');
			$this->excel->setActiveSheetIndex(0)->mergeCells('A8:A9');
			$this->excel->getActiveSheet()->setCellValue('B8', 'NO. BARCODE');
			$this->excel->setActiveSheetIndex(0)->mergeCells('B8:B9');
			$this->excel->getActiveSheet()->setCellValue('C8', 'NO. KANTONG');
			$this->excel->setActiveSheetIndex(0)->mergeCells('C8:C9');
			$this->excel->getActiveSheet()->setCellValue('D8', 'GOLDAR');
			$this->excel->setActiveSheetIndex(0)->mergeCells('D8:D9');
			$this->excel->getActiveSheet()->setCellValue('E8', 'TANGGAL AFTAP');
			$this->excel->setActiveSheetIndex(0)->mergeCells('E8:F8');
			$this->excel->getActiveSheet()->setCellValue('E9', 'DD-MM-YYYY');
			$this->excel->getActiveSheet()->setCellValue('F9', 'YYYY-MM-DD');
			$this->excel->getActiveSheet()->setCellValue('G8', 'TANGGAL EXPIRED');
			$this->excel->setActiveSheetIndex(0)->mergeCells('G8:H8');
			$this->excel->getActiveSheet()->setCellValue('G9', 'DD-MM-YYYY');
			$this->excel->getActiveSheet()->setCellValue('H9', 'YYYY-MM-DD');
			$this->excel->getActiveSheet()->setCellValue('I8', 'JENIS');
			$this->excel->setActiveSheetIndex(0)->mergeCells('I8:I9');
			$this->excel->getActiveSheet()->setCellValue('J8', 'VOLUME');
			$this->excel->setActiveSheetIndex(0)->mergeCells('J8:J9');
			$this->excel->getActiveSheet()->setCellValue('K8', 'SIFILIS');
			$this->excel->setActiveSheetIndex(0)->mergeCells('K8:L8');
			$this->excel->getActiveSheet()->setCellValue('K9', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('L9', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('M8', 'HBSAG');
			$this->excel->setActiveSheetIndex(0)->mergeCells('M8:N8');
			$this->excel->getActiveSheet()->setCellValue('M9', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('N9', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('O8', 'HCV');
			$this->excel->setActiveSheetIndex(0)->mergeCells('O8:P8');
			$this->excel->getActiveSheet()->setCellValue('O9', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('P9', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('Q8', 'HIV');
			$this->excel->setActiveSheetIndex(0)->mergeCells('Q8:R8');
			$this->excel->getActiveSheet()->setCellValue('Q9', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('R9', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('S8', 'NAT');
			$this->excel->setActiveSheetIndex(0)->mergeCells('S8:T8');
			$this->excel->getActiveSheet()->setCellValue('S9', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('T9', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('U8', 'PENGIRIMAN');
			$this->excel->setActiveSheetIndex(0)->mergeCells('U8:U9');
			$this->excel->getActiveSheet()->setCellValue('V8', 'NO. BOL');
			$this->excel->setActiveSheetIndex(0)->mergeCells('V8:V9');

			$this->excel->getActiveSheet()
					->getStyle('A8:V9')
					->getAlignment()
					->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			$this->excel->getActiveSheet()
					->getStyle('A8:V9')
					->getAlignment()
					->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
			$this->excel->getActiveSheet()->getStyle('A8:V9')->getFont()->setBold(true);

			$data_kantong = $this->trans_distribusi_eksternal_model->get_distribusi_list_kantong($id);
			$baris = 9;
			if (!empty($data_kantong)) {
				foreach ($data_kantong as $key => $kantong) {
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
					$this->excel->getActiveSheet()->setCellValueExplicit('U' . $baris, $kantong['status_pengiriman']);
					$this->excel->getActiveSheet()->setCellValueExplicit('V' . $baris, $kantong['no_bol']);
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
	public function set_default() {
		$result = array(
			'default_no_bol' => ''
		);
		$post = $this->input->post();
		if (!empty($post['default_no_bol'])) {
			$result['default_no_bol'] = $post['default_no_bol'];
		}
		$this->session->set_userdata($result);
		return TRUE;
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
		$cek_password = $this->trans_distribusi_eksternal_model->cek_password($password);
		if ($cek_password) {
			$response['status'] = TRUE;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Password salah.';
		}
		echo json_encode($response);
	}
	public function cetak_box_barcode() {
		echo json_encode(array('status' => FALSE, 'msg' => 'Fitur ini belum dapat digunakan, printer perlu disetting terlebih dahulu.'));
		return FALSE;

		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid.'
		);
		$box_barcode = $this->input->post('box_barcode');
		if (empty($box_barcode)) {
			$response['msg'] = 'Box barcode tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$data_cetak = $this->trans_distribusi_eksternal_model->get_detail_cetak_box_barcode($box_barcode);
		if (empty($data_cetak)) {
			$response['msg'] = 'Data tidak ditemukan.';
			echo json_encode($response);
			return FALSE;
		}
		// No. BOL sementara direplace dengan inputan manual
		$no_bol_cetak = $this->input->post('no_bol_cetak');
		$data_cetak['no_bol'] = $no_bol_cetak;
		$jumlah_cetak = (int)$this->input->post('jumlah_cetak');
		if (empty($jumlah_cetak) OR $jumlah_cetak < 1) {
			$jumlah_cetak = 1;
		}
		$ip = $_SERVER['REMOTE_ADDR'];
		$kode_cetak = 'CETAK_LABEL_BESAR_LABU_DARAH_UPTD';
		$printer = $this->getKodePrinterByKodeCetakDok($ip, $kode_cetak, TRUE);
		if (empty($printer)) {
			$response['msg'] = 'Komputer yang digunakan (IP: ' . $ip . ') belum terdaftar untuk melakukan cetak label.';
			echo json_encode($response);
			return FALSE;
		}
		$flag_cetak = TRUE;
		for ($i = 0; $i < $jumlah_cetak; $i ++) {
			$content = '';
			$content .= 'SIZE 75 mm,55 mm' . "\n";
			$content .= 'DIRECTION 1' . "\n";
			$content .= 'CLS' . "\n";
			$content .= 'TEXT 10,20,"0",0,11,11,"' . 'SARDJITO HOSPITAL BLOOD ESTABLISHMENT' . '"' . "\n";
			if (!empty($data_cetak['no_bol'])) {
				$content .= 'BLOCK 10,65,575,100,"0",0,11,11,0,2,"BOL No.: ' . $data_cetak['no_bol'] . '"' . "\n";
			}
			$content .= 'BARCODE 70,110,"128",90,2,0,3,3,"' . $data_cetak['box_barcode'] . '"' . "\n";
			$content .= 'TEXT 40,260,"0",0,12,12,"' . $data_cetak['tgl_aftap_pertama'] . '"' . "\n";
			$content .= 'TEXT 410,260,"0",0,12,12,"' . $data_cetak['tgl_aftap_terakhir'] . '"' . "\n";
			$content .= 'TEXT 50,290,"0",0,8,8,"' . 'First Donation' . '"' . "\n";
			$content .= 'TEXT 425,290,"0",0,8,8,"' . 'Last Donation' . '"' . "\n";
			$content .= 'BLOCK 10,330,575,100,"0",0,11,11,0,2,"Product: ' . $data_cetak['komponen'] . '"' . "\n";
			$content .= 'TEXT 90,365,"0",0,9,9,"' . 'Unit Qty: ' . $data_cetak['jumlah_kantong'] . '"' . "\n";
			$content .= 'TEXT 340,365,"0",0,9,9,"' . 'Box Vol (mL): ' . $data_cetak['volume'] . '"' . "\n";
			$content .= 'PRINT 1,1' . "\n";
			$cetak = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $content);
			if ($cetak) {
			} else {
				$flag_cetak = FALSE;
			}
		}
		if ($flag_cetak) {
			$response['status'] = TRUE;
			$response['msg'] = 'Label Box Barcode berhasil dicetak.';
		} else {
			$response['msg'] = 'Terjadi kesalahan saat mengirim perintah cetak ke printer.';
		}
		echo json_encode($response);
	}
	public function set_default_no_bol_cetak() {
		$post = $this->input->post();
		$default_no_bol_cetak = '';
		$default_jumlah_cetak = 1;
		if (isset($post['default_no_bol_cetak'])) {
			$default_no_bol_cetak = $post['default_no_bol_cetak'];
		}
		if (isset($post['default_jumlah_cetak'])) {
			if ((int)$post['default_jumlah_cetak'] > 0) {
				$default_jumlah_cetak = (int)$post['default_jumlah_cetak'];
			}
		}
		$session_default = array(
			'default_no_bol_cetak' => $default_no_bol_cetak,
			'default_jumlah_cetak' => $default_jumlah_cetak
		);
		$this->session->set_userdata($session_default);
		return TRUE;
	}
	public function simpan_cut_off() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		$simpan = $this->trans_distribusi_eksternal_model->simpan_cut_off($post);
		if ($simpan) {
			$response['status'] = TRUE;
			$response['data'] = $this->trans_distribusi_eksternal_model->get_cut_off();
			$response['msg'] = 'Cut off berhasil disimpan.';
		} else {
			$response['msg'] = 'Gagal simpan pada database.';
		}
		echo json_encode($response);
	}
	public function get_cut_off() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$data = $this->trans_distribusi_eksternal_model->get_cut_off();
		if (!empty($data)) {
			$response['status'] = TRUE;
			$response['data'] = $data;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data cut off.';
		}
		echo json_encode($response);
	}
}