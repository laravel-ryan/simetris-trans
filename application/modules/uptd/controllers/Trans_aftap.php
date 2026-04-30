<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_aftap extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi', 'pelayanan_irj', 'uptd'));
		$model = array('uptd/trans_reg_donor_model', 'uptd/trans_aftap_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
		$data['namapegawai'] = $this->trans_reg_donor_model->dbGetNamaPegawai();
		$this->render('uptd/view_trans_aftap', $data, $this->menu, FALSE);
	}

	public function kirimWaManual() {
		$x = $this->trans_aftap_model->kirimWaManual();
		$y = 0;
		foreach ($x as $key => $value) {
			$msgWa = $x[$key]['MPD_NAMA_PENDONOR']." yang budiman. \nHari ini Anda telah menyumbang darah demi kemanusiaan. \nKami atas nama pasien mengucapkan terima kasih";
			$msgWa .=" atas sumbangannya. \nTeruskanlah cita-cita luhur ini dan kami harapkan kedatangan berikutnya setelah tanggal : \n*26 Agustus 2020* \n\nJangan lupa"; 
			$msgWa .=" ajaklah teman, kerabat Anda untuk menyumbangkan darah. Semoga amal baik Anda diterima oleh Tuhan Yang Maha Mengasihi.";

			$msgWa .="\n\nShare Live, Give Blood.";
			$msgWa .="\nTerimakasih, Salam Donor.";
			$msgWa .="\nUPTD ".RS_NAMA_CAPS." 24 JAM";
			$msgWa .="\n".RS_ALAMAT;
			$msgWa .="\nTelepon ".RS_TELP;

			$noHp = $x[$key]['MPD_NOTELP'];
			if($noHp != ''){
				$z = send_via_wa($noHp, $msgWa, FALSE, 'async');
				if($z){
					$y++;
				}
			}
		}
		var_dump($y);
	}

	public function simpan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Data yang dikirim tidak valid!',
		);

		$post = $this->input->post();

		if (!empty($post['hiddenNoKartuDonorAftap']) && !empty($post['hiddenTrIdPeriksaDarah'])) {
			$noKartuDonor = $post['hiddenNoKartuDonorAftap'];
			$dataDonor = $this->trans_reg_donor_model->dbGetDataDonorById($noKartuDonor);
			if ($dataDonor->num_rows() > 0) {
				$arrSimpan = $this->trans_aftap_model->dbSimpanAftap($post);
				if ($arrSimpan['status']) {
					$resultDataDonor = $dataDonor->result_array();
					$tglBolehDonorLagi = date('d-m-Y', strtotime(date('d-m-Y'). ' + 70 days'));
					$expTglBolehDonorLagi = explode('-', $tglBolehDonorLagi);
					$arrBulan = array (
									'01'=>'Januari',
									'02'=>'Februari',
									'03'=>'Maret',
									'04'=>'April',
									'05'=>'Mei',
									'06'=>'Juni',
									'07'=>'Juli',
									'08'=>'Agustus',
									'09'=>'September',
									'10'=>'Oktober',
									'11'=>'November',
									'12'=>'Desember'
								);
					$textTglBolehDonorLagi = $expTglBolehDonorLagi[0].' '.$arrBulan[$expTglBolehDonorLagi[1]].' '.$expTglBolehDonorLagi[2];
					$noHp = $resultDataDonor[0]['noHp'];
					if(strtoupper(ENVIRONMENT) != 'PRODUCTION'){
						//$noHp = '08170214602';
						$noHp = '085642148734';
						//$noHp = '085743863981';
						//$noHp = '0817261615';
					}
					$msgWa = $resultDataDonor[0]['namaDonor']." pendonor yang budiman. \nHari ini Anda telah menyumbangkan darah demi kemanusiaan yang ke *".$resultDataDonor[0]['donasiKeForWaBlast'].".* \nKami atas nama pasien mengucapkan terima kasih";
					$msgWa .=" atas sumbangannya. \nAnda sudah dapat donor kembali pada tanggal : \n*".$textTglBolehDonorLagi."* \n\nJangan lupa"; 
					$msgWa .=" ajaklah teman, kerabat Anda untuk menyumbangkan darah. \nSemoga amal baik Anda diterima oleh Tuhan Yang Maha Mengasihi.";
					$msgWa .="\n\nSafe Blood, Saves Lives";
					$msgWa .="\nTerimakasih, Salam Donor.";
					$msgWa .="\nUPTD ".RS_NAMA_CAPS." 24 JAM";
					$msgWa .="\n".RS_ALAMAT;
					$msgWa .="\nTelepon ".RS_TELP;
					// $msgWa = '_Terimakasih Anda telah berkenan menyumbangkan darah untuk kemanusiaan bagi pasien di RSUP Dr. Sardjito._';
					// $msgWa .= '_\nAnda diperkenankan mendonorkan darah kembali setelah tanggal '.$textTglBolehDonorLagi.'._';
					// $msgWa .= '_\n\nManfaatkan Layanan Privilege RSUP Dr. Sardjito untuk layanan yang lebih customized dan memuaskan. Hubungi:_';
					if($arrSimpan['isKirimWa'] && $noHp != ''){
						//simetris_wa($noHp, $msgWa, '', '9', 'boolean', 'UPTD');
						// $kirimWa = send_via_wa($noHp, $msgWa, FALSE, 'async');
						//send_via_wa(, $msgWa, FALSE, 'async');
					}
					// $response['wa'] = $kirimWa;
					$response['data'] = $this->trans_aftap_model->dbGetDataLabuDarah($arrSimpan)->row_array();
					$response['status'] = TRUE;
				}
				$response['msg'] = $arrSimpan['msg'];
			}
		}

		echo json_encode($response);
	}

	function cariDataKunjunganAftap() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Silakan klik centang pada kolom yang akan digunakan untuk kunci pencarian"
		);

		$post = $this->input->post();

		if (!empty($post['cbCariNoKartuDonor']) OR ! empty($post['cbCariNamaDonor']) OR ! empty($post['cbCariAlamatDonor']) OR ! empty($post['cbCariTglRegDonor']) OR ! empty($post['cbCariBarcodeKantongDarah']) OR ! empty($post['cbCariNoKantongDarah'])) {

			if (!empty($post['cariNoKartuDonor']) OR ! empty($post['cariNamaDonor']) OR ! empty($post['cariAlamatDonor']) OR ! empty($post['tglAwal']) OR ! empty($post['barcodeKantongDarah']) OR ! empty($post['cariNoKantongDarah'])) {

				$data = $this->trans_aftap_model->dbGetDataKunjunganAftapByParams($post);

				if ($data->num_rows() > 0) {
					$response['data'] = $data->result_array();
					$response['status'] = TRUE;
					$response['msg'] = '';
				} else {
					$response['msg'] = 'Tidak ditemukan data kunjungan yang cocok dengan kriteria pencarian.';
				}
			} else {
				$response['msg'] = 'Silakan masukkan kata kunci pencarian.';
			}
		}

		echo json_encode($response);
	}

	function dataKunjunganDiterimaPeriksaDarah() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => ""
		);

		$post = $this->input->post();

		$tglAwal = $tglAkhir = date("d-m-Y");
		$arrParamsTgl = array('cbCariTglRegDonor' => '1', 'tglAwal' => $tglAwal, 'tglAkhir' => $tglAkhir);

		if (is_array($post)) {
			$post = array_merge($post, $arrParamsTgl);
		} else {
			$post = $arrParamsTgl;
		}

		$data = $this->trans_aftap_model->dbGetDataKunjunganAftapByParams($post);

		if ($data->num_rows() > 0) {
			$response['data'] = $data->result_array();
			$response['status'] = TRUE;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ada data kunjungan untuk ditampilkan.';
		}

		echo json_encode($response);
	}

	/* --------------------------
	 * PRINTER: TSC TTP-244 PLUS
	 * --------------------------
	 * params: array
	 * return: string
	 * --------------------------
	 */

	function labelKecilLabuDarahTsc($params = array(), $qty = 1) {
		$content = '';

		$noKantongDarah = $params['noKantongDarah'];
		$barcodeKantongDarah = $params['barcodeKantongDarah'];
		$golonganDarahNama = $params['golonganDarahNama'];
		$rhesus = $params['rhesus'];
		$jenisDarahNama = $params['jenisDarahNama'];
		$tglPenerimaan = $params['tglPenerimaan'];
		$jamPenerimaan = $params['jamPenerimaan'];
		$tglKadaluarsa = $params['tglKadaluarsa'];

		if ($params['rhesusKode'] == '1') {
			$rhesusSimbol = '(+)';
		} else if ($params['rhesusKode'] == '2') {
			$rhesusSimbol = '(-)';
		}

		$content .= 'SIZE 52 mm,25 mm' . "\n"; //ukuran kertas
		$content .= 'DIRECTION 1' . "\n";

		$content .= 'CLS' . "\n";
		$content .= 'TEXT 20,30,"0",0,10,10,"' . $noKantongDarah . '"' . "\n";
		$content .= 'BARCODE 20,58,"128",70,1,0,2,2,"' . $barcodeKantongDarah . '"' . "\n";
		$content .= 'TEXT 260,58,"0",0,8,8,"Gol, Rh. D:"' . "\n";
		$content .= 'TEXT 260,85,"0",0,20,20,"' . $golonganDarahNama . '' . $rhesusSimbol . '"' . "\n";
		$content .= 'TEXT 20,165,"0",0,8,8,"' . 'TGL. AFTAP : ' . $tglPenerimaan . ' ' . $jamPenerimaan . '"' . "\n";

		$content .= 'PRINT 1,' . $qty . "\n";

		return $content;
	}

	function cetakLabelKecilLabuDarahTsc() {
		$response = array(
			'status' => FALSE,
			'msg' => 'No. labu darah tidak ditemukan.'
		);

		$barcodeKantongDarah = $this->input->post('barcodeKantongDarah');
		$jumlahCetak = $this->input->post('jumlahCetak');
		$ip = $_SERVER['REMOTE_ADDR'];
		$kodeCetak = 'CETAK_LABEL_KECIL_LABU_DARAH_UPTD';

		$printer = $this->get_kode_printer_by_kode_cetak_dok($ip, $kodeCetak, true);

		if ($printer) {
			$params = array(
				'barcodeKantongDarah' => $barcodeKantongDarah
			);
			$data = $this->trans_aftap_model->dbGetDataLabuDarah($params);
			$rhesus = $data->row()->rhesusKode;
			if (!empty($rhesus)) {
				if ($data->num_rows() > 0) {
					// Use jumlahCetak from POST if available, otherwise use database setting, default to 1
					if (!empty($jumlahCetak) && is_numeric($jumlahCetak) && $jumlahCetak > 0 && $jumlahCetak <= 8) {
						$jmlCetak = (int)$jumlahCetak;
					} else {
						$getSettingJmlCetak = getStatusSettingGeneral('jumlah_cetak_label_kecil_labu_darah_aftap');
						$jmlCetak = !empty($getSettingJmlCetak) ? $getSettingJmlCetak : 1;
					}

					$ret = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $this->labelKecilLabuDarahTsc($data->row_array(), $jmlCetak)); // rangkap n. N merupakan setting dari database
					if ($ret) {
						$response['status'] = TRUE;
						$response['msg'] = "Label labu darah berhasil dicetak sebanyak {$jmlCetak} rangkap";
					} else {
						$response['msg'] = "Terjadi kesalahan saat mengirim perintah cetak ke printer.";
					}
				} else {
					$response['msg'] = "Tidak ada data ditemukan untuk dicetak.";
				}
			} else {
				$response['msg'] = "Rhesus belum ditentukan, tidak dapat melakukan cetak.";
			}
		} else {
			$response['msg'] = "Komputer yang digunakan (IP: $ip) belum terdaftar untuk melakukan cetak label.";
		}



		echo json_encode($response);
	}

	function cetakPdf() {
		// Load TCPDF library
		$this->load->library('pdf');
		
		$barcodeKantongDarah = $this->input->get('barcodeKantongDarah');
		
		if (empty($barcodeKantongDarah)) {
			show_error('Barcode kantong darah tidak ditemukan.', 400);
			return;
		}
		
		$params = array('barcodeKantongDarah' => $barcodeKantongDarah);
		$data = $this->trans_aftap_model->dbGetDataLabuDarah($params);
		
		if ($data->num_rows() == 0) {
			show_error('Data labu darah tidak ditemukan.', 404);
			return;
		}
		
		$rowData = $data->row();
		
		// Prepare data for PDF
		$noKantongDarah = $rowData->noKantongDarah;
		$barcodeKantongDarah = $rowData->barcodeKantongDarah;
		$golonganDarahNama = $rowData->golonganDarahNama;
		$rhesusSimbol = ($rowData->rhesusKode == '1') ? '(+)' : (($rowData->rhesusKode == '2') ? '(-)' : '');
		$tglPenerimaan = $rowData->tglPenerimaan;
		$jamPenerimaan = $rowData->jamPenerimaan;
		
		// Create new PDF document with custom page size (25mm x 52mm)
		$customPageSize = array(25, 52); // width x height in mm
		$pdf = new TCPDF('L', 'mm', $customPageSize, true, 'UTF-8', false);
		
		// Set document information
		$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor('SIMRS UPTD');
		$pdf->SetTitle('Label Kantong Darah');
		$pdf->SetSubject('Label Kantong Darah - ' . $noKantongDarah);
		
		// Remove header and footer for small label
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(false);
		
		// Set margins - very small for label printing
		$pdf->SetMargins(1, 1, 1); // left, top, right margins 1mm
		$pdf->SetAutoPageBreak(FALSE); // Disable auto page break for small labels
		
		// Set image scale factor
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
		
		// Add a page
		$pdf->AddPage();
		
		// No. Kantong Darah at top left (like TSC format)
		$pdf->SetFont('helvetica', 'B', 10);
		$pdf->SetXY(1, 2);
		$pdf->Cell(23, 4, $noKantongDarah, 0, 0, 'L');
		
		// "Gol, Rh. D:" label at top right
		$pdf->SetFont('helvetica', '', 7);
		$pdf->SetXY(37, 7);
		$pdf->Cell(7, 3, 'Gol, Rh. D:', 0, 0, 'L');
		
		// Blood type value at right (large, bold)
		$pdf->SetFont('helvetica', 'B', 16);
		$pdf->SetXY(37, 10);
		$pdf->Cell(7, 6, $golonganDarahNama . $rhesusSimbol, 0, 0, 'L');
		
		// Generate barcode at left side (vertical position similar to TSC)
		$pdf->SetXY(1, 8);
		ini_set('display_errors', 0);
		$style = array(
			'position' => '',
			'bgcolor' => false,
			'text' => false, // Don't show text below barcode
		);
		$pdf->write1DBarcode($barcodeKantongDarah, 'C128', 2, 8, 32, 8, 0.6, $style, 'N');
		
		// Barcode number below the barcode
		$pdf->SetFont('helvetica', '', 10);
		$pdf->SetXY(1, 16);
		$pdf->Cell(21, 2, $barcodeKantongDarah, 0, 0, 'C');
		
		// Date and time at bottom
		$pdf->SetFont('helvetica', '', 6);
		$pdf->SetXY(1, 21);
		$pdf->Cell(23, 2, 'TGL. AFTAP : ' . $tglPenerimaan . ' ' . $jamPenerimaan, 0, 0, 'L');
		
		// Output PDF
		$filename = 'Label_Kantong_Darah_' . $noKantongDarah . '_' . date('YmdHis') . '.pdf';
		$pdf->Output($filename, 'I'); // 'I' = Inline display in browser
	}

	function editAllowed() {
		$response = array(
			"sudahSkrining" => FALSE,
			"sudahOlahDarah" => FALSE,
			"sudahDiRuangSimpan" => FALSE,
		);

		$post = $this->input->post();
		if (!empty($post['hiddenTrIdPeriksaDarah'])) {

			$response = $this->trans_aftap_model->dbIsEditAllowed($post);
		}

		echo json_encode($response);
	}

	function cekSkriningApheresis() {
		$response = array(
			'lolosSkrining' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);

		$post = $this->input->post();

		if (!empty($post['barcodeKantongDarah'])) {
			$data = $this->trans_aftap_model->dbGetSkriningByParams($post);

			if ($data->num_rows() > 0) {
				$row = $data->row();

				$hasil = $row->hasil;
				// terdapat hasil reaktif
				if (strpos($hasil, '1') !== FALSE) {

					$explodeReaktifNama = explode(',', $row->reaktifNama);
					$explodeHasil = explode('#', $hasil);

					$tmpReaktif = array();
					foreach ($explodeHasil as $key => $value) {

						if ($value == '1') {
							$tmpReaktif[] = $explodeReaktifNama[$key];
						}
					}

					$reaktif = implode(', ', $tmpReaktif);
					$response['msg'] = "Terdapat hasil reaktif: $reaktif. Transaksi aftap tidak dapat dilanjutkan.";
				} else {
					$response['lolosSkrining'] = TRUE;
					$response['msg'] = 'OK';
				}
			} else {
				$response['msg'] = "Darah belum melalui proses <i>screening</i>. Transaksi aftap tidak dapat dilanjutkan.";
			}
		}

		echo json_encode($response);
	}

	public function loadDataPendonorPeriksaDarahById() {
		$response = array(
			'status' => FALSE,
			'kunjunganUlang' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!",
		);
		$post = $this->input->post();

		if (!empty($post['trIdPeriksaDarah'])) {
			$arrParamsPeriksaDarah = array('trIdPeriksaDarah' => $post['trIdPeriksaDarah']);
			$data = $this->trans_aftap_model->dbGetDataPendonorPeriksaDarahById($arrParamsPeriksaDarah);
			if ($data->num_rows() > 0) {
				if ($data->row()->rhesus && $data->row()->hb) {
					$response['status'] = TRUE;
					$response['data'] = $data->row();
					$response['msg'] = '';
				} else if ($data->row()->hb) {
					$response['status'] = FALSE;
					$response['msg'] = 'Rhesus belum ditentukan. Silahkan lakukan Pemeriksaan HB & Golongan Darah';
				} else if ($data->row()->rhesus) {
					$response['status'] = FALSE;
					$response['msg'] = 'HB belum ditentukan. Silahkan lakukan Pemeriksaan HB & Golongan Darah';
				} else {
					$response['status'] = FALSE;
					$response['msg'] = 'HB & Rhesus belum ditentukan. Silahkan lakukan Pemeriksaan HB & Golongan Darah';
				}
			} else {
				$response['status'] = FALSE;
				$response['msg'] = "Data pendonor tidak ditemukan.";
			}
		}
		echo json_encode($response);
	}

	public function getNoLotKantong() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid!',
		);

		$post = $this->input->post();

		if (!empty($post['kodeMerkKantong']) OR !empty($post['kodeKantong'])) {
			$dataLot = $this->trans_aftap_model->dbGetNoLotKantong($post);
			if ($dataLot) {
				$response['status'] = TRUE;
				$response['data'] = $dataLot;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'No. kantong darah tidak ditemukan.';
			}
		}

		echo json_encode($response);
	}
}

/*
 * End of file trans_aftap.php
 * Location: /application/modules/uptd/controllers
 */