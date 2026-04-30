<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_olah_darah extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi', 'pelayanan_irj', 'uptd'));
		$model = array('uptd/trans_olah_darah_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';

		$this->render('uptd/view_trans_olah_darah', $data, $this->menu, FALSE);
	}

	public function simpan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Data yang dikirim tidak valid!',
		);

		$post = $this->input->post();

		if (!empty($post['frmSimpanOlahDarah']) && !empty($post['frmFilter'])) {

			$filterPost = $this->input->post('frmFilter');

			$data = $this->trans_olah_darah_model->dbGetDataKantongDarah($filterPost);

			if ($data->num_rows() > 0) {

				$paramsOlahDarah = array_merge($post, array('parentData' => $data->row_array()));
				$response = $this->trans_olah_darah_model->dbSimpanOlahDarah($paramsOlahDarah);

				if ($response['status']) {	
					//$paramsFilter = array_merge($filterPost, array('barcodeSearchOperator' => 'findByParent', 'tpldStatusLabu' => '1'));
					$paramsFilter = array_merge($filterPost, array('barcodeSearchOperator' => 'findByParent'));
					$response['data'] = $this->trans_olah_darah_model->dbGetDataKantongDarah($paramsFilter)->result_array();

				}

			} else {
				$response['msg'] = 'Nomor labu tidak dapat ditemukan. Pengolahan data kantong tidak dapat disimpan.';
			}
		}

		echo json_encode($response);
	}

	function loadDataKantongDarahByNoBarcode() {
		$response = array(
			'status' => FALSE,
			'dataKey' => array(),
			'dataOptions' => array(),
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!"
		);

		$post = $this->input->post();

		if (!empty($post['barcodeKantongDarah'])) {


			$data = $this->trans_olah_darah_model->dbGetDataKantongDarah($post);

			if ($data->num_rows() > 0) {

				// // jika jenis darah WB atau status lokasi darah dari aftap -> harus melalui transaksi penerimaan kantong dan sampel
				// if(in_array($data->row()->jenisDarahKode, array(JENIS_DARAH_WB)) || in_array($data->row()->statusLokasiLabuDarahKode, array('1'))) {

				// penyesuaian validasi tgl. 8 november 2022: jika darah dari aftap (bukan darah dropping) -> harus melalui transaksi penerimaan kantong dan sampel
				if(in_array($data->row()->statusPenerimaan, array('1'))) {
					// cek status penerimaan labu darah 
					$getStatusTerimaKantong = $this->trans_olah_darah_model->dbGetDetailKirimLabuDarah($post);


					if($getStatusTerimaKantong->num_rows() > 0) {
						$rowStatusTerimaKantong = $getStatusTerimaKantong->row();

						// jika bukan darah dropping cek status transaksi penerimaan kantong
						if($rowStatusTerimaKantong->status_penerimaan_dropping != '2') {
							
							// DTKLDU_STATUS_PENERIMAAN IS '"1"= belum terima,"2"=sudah terima';
							if($rowStatusTerimaKantong->status_penerimaan != '2') { 
								$response['msg'] = "Status labu darah belum diterima di transaksi penerimaan kantong.<br>Pengolahan darah tidak dapat dilanjutkan.";
								echo json_encode($response);
								return FALSE;
							}
						}
					} else {
						$response['msg'] = "Labu darah belum tercatat di transaksi penerimaan kantong.<br>Pengolahan darah tidak dapat dilanjutkan.";
						echo json_encode($response);
						return FALSE;
					}
				}

				$isSkrining = TRUE;
				$rowParent = $data->row();
				if (empty($rowParent->barcodeKantongDarahAsal)) {
					if (!$rowParent->isSkrining) {
						// $isSkrining = FALSE;
					}
				}

				if ($isSkrining) {

					$skriningReaktif = $this->trans_olah_darah_model->dbGetSkriningReaktif($post);
					$listSkriningReaktif = $skriningReaktif->row()->listSkriningReaktif;

					if ($listSkriningReaktif) {

						$response['msg'] = "Terdapat skrining reaktif $listSkriningReaktif. Pengolahan darah tidak dapat dilanjutkan.";
						echo json_encode($response);
						return FALSE;
					}

					/*
					 * 1. generate jeniDarahOptions
					 */
					// get options by params: jenisDarahKode
					$paramsGetMapOptionsJenisDarah = array(
						'jenisDarahKode' => $data->row()->jenisDarahKode
					);
					$dataOptions = $this->trans_olah_darah_model->dbGetMapOptionsJenisDarah($paramsGetMapOptionsJenisDarah);
					if ($dataOptions->num_rows() > 0) {
						$arrFirstOpt = array(
							array(
								'id' => '',
								'text' => '...'
							)
						);

						$response['dataOptions'] = array_merge($arrFirstOpt, $dataOptions->result_array());
					}

					/*
					 * 2.  parent data/ dataKey
					 */
					$dataKey = $data->row_array();
					$response['dataKey'] = $dataKey;

					/*
					 * 3. for datatable
					 */
					//$paramsFilter = array_merge($dataKey, array('barcodeSearchOperator' => 'findByParent', 'tpldStatusLabu' => '1'));
					$paramsFilter = array_merge($dataKey, array('barcodeSearchOperator' => 'findByParent'));
					$data = $this->trans_olah_darah_model->dbGetDataKantongDarah($paramsFilter);

					$jmlKantongDarah = !empty($dataKey['jumlahKantong']) ? $dataKey['jumlahKantong'] : 1;

					if ($data->num_rows() > 0) {
						$response['data'] = $data->result_array();
					} else {
						$arrData = array();

						$i = 0;
						while ($i < $jmlKantongDarah) {

							//$barcodeKantongDarah = $dataKey['barcodeKantongDarah'];
							//$jenisDarahKode = $dataKey['jenisDarahKode'];
							$barcodeKantongDarah = '';
							$jenisDarahKode = '';
							$statusLabuDarahKode = '1';
							$statusLabuDarahTeks = '';
							$noKantongDarah = $dataKey['noKantongDarah'];
							$golonganDarahNama = $dataKey['golonganDarahNama'];
							$tanggalTerima = $dataKey['tanggalTerima'];
							$golonganDarahRhesusNama = $dataKey['golonganDarahRhesusNama'];
							$volumeLabuDarahManual = $dataKey['volumeLabuDarahManual'];

							/*
							 * ARRAY tambahKantongDarah = loadDataKantongDarahByNoBarcode
							 */
							$arrData[] = array(
								'barcodeKantongDarah' => $barcodeKantongDarah,
								'noKantongDarah' => $noKantongDarah,
								'golonganDarahRhesusNama' => $golonganDarahNama,
								'tanggalJamOlahDarah' => '',
								'tanggalJamTerima' => $tanggalTerima,
								'jenisDarahKode' => $jenisDarahKode,
								'statusLabuDarahKode' => $statusLabuDarahKode,
								'statusLabuDarahTeks' => $statusLabuDarahTeks,
								'golonganDarahRhesusNama' => $golonganDarahRhesusNama,
								'volumeLabuDarahManual' => $volumeLabuDarahManual,
							);
							$i++;
						}

						$response['data'] = $arrData;
					}

					$response['status'] = TRUE;
					$response['msg'] = '';
				} else {
					$response['msg'] = 'Kantong darah belum melalui proses skrining. Silakan lakukan skrining dahulu sebelum masuk ke proses pengolahan darah.';
				}
			} else {
				$response['msg'] = 'Tidak ditemukan data untuk ditampilkan.';
			}
		}

		echo json_encode($response);
	}

	function cariDataKantongDarah() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Silakan pilih kriteria yang akan digunakan untuk pencarian data."
		);

		$post = $this->input->post();

		if (!empty($post['cbCariTglAftap']) OR !empty($post['cbCariBarcodeKantongDarah']) OR !empty($post['cbCariNoKantongDarah']) OR !empty($post['cbCariJenisDarahKode'])) {
			if ((empty($post['cbCariTglAftap']) || empty($post['tglAwalAftap']) || empty($post['tglAkhirAftap'])) &&
				(empty($post['cbCariBarcodeKantongDarah']) || empty($post['barcodeKantongDarah'])) &&
				(empty($post['cbCariNoKantongDarah']) || empty($post['noKantongDarah'])) &&
				(empty($post['cbCariJenisDarahKode']) || empty($post['jenisDarahKode']))) {
				$response['msg'] = 'Masukkan kriteria yang akan digunakan untuk pencarian data.';
			} else {
				$response['msg'] = 'jalan.';
				$data = $this->trans_olah_darah_model->dbGetDataCariKantongDarah($post);
			}
			if ($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
				$response['status'] = TRUE;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Tidak ditemukan data untuk ditampilkan.';
			}
		}

		echo json_encode($response);
	}

// cetak label besar versi 1
//	function labelBesarOlahDarahTsc($params = array(), $qty = 1) {
//		$content = '';
//
//		$noKantongDarah = $params['noKantongDarah'];
//		$barcodeKantongDarah = $params['barcodeKantongDarah'];
//		$jenisDarahKode = $params['jenisDarahKode'];
//		$tglPenerimaan = $params['tanggalTerima'];
//		$jamPenerimaan = $params['jamTerima'];
//		$tglKadaluarsa = $params['tanggalKadaluarsa'];
//		$volumeLabuDarah = $params['volumeLabuDarahTeks'];
//
//		$content .= 'SIZE 75 mm,55 mm' . "\n"; //ukuran kertas
//		$content .= 'DIRECTION 1' . "\n";
//		$content .= 'CLS' . "\n";
//
//		$content .= 'TEXT 20,30,"0",0,10,10,"' . 'No. Kantong: ' . $noKantongDarah . '"' . "\n";
//		$content .= 'BARCODE 20,58,"128",50,1,0,2,2,"' . $barcodeKantongDarah . '"' . "\n";
//		$content .= 'TEXT 20,140,"0",0,8,8,"' . 'Tanggal Pengambilan: ' . $tglPenerimaan . '"' . "\n";
//		$content .= 'TEXT 400,140,"0",0,8,8,"' . 'Jam: ' . $jamPenerimaan . '"' . "\n";
//		$content .= 'TEXT 20,162,"0",0,8,8,"' . 'Volume: ' . $volumeLabuDarah . '"' . "\n";
//		$content .= 'TEXT 20,182,"0",0,8,8,"' . 'Tanggal Kadaluwarsa: ' . $tglKadaluarsa . '"' . "\n";
//		$content .= 'TEXT 20,210,"0",0,8,8,"' . 'Jenis Darah:"' . "\n";
//
//		$refJenisDarah = $this->dbGetRefJenisDarah();
//
//		if ($refJenisDarah->num_rows() > 0) {
//			$yPosInitJenisDarah = 210;
//			foreach ($refJenisDarah->result() as $row) {
//				if ($row->jenisDarahKode == $jenisDarahKode) {
//					$strChecked = '';
//					$logoChecked = getTSCDataFromDB('checked');
//					if ($logoChecked) {
//						$strChecked .= 'BITMAP 140,' . $yPosInitJenisDarah . ' ,' . $logoChecked['tscwidth'] . ',' . $logoChecked['height'] . ',1,' . $logoChecked['datastring'] . "\n";
//					}
//
//					$content .= $strChecked;
//				} else {
//					$strUnchecked = '';
//					$logoUnchecked = getTSCDataFromDB('unchecked');
//					if ($logoUnchecked) {
//						$strUnchecked .= 'BITMAP 140,' . $yPosInitJenisDarah . ' ,' . $logoUnchecked['tscwidth'] . ',' . $logoUnchecked['height'] . ',1,' . $logoUnchecked['datastring'] . "\n";
//					}
//
//					$content .= $strUnchecked;
//				}
//
//				$content .= 'TEXT 165,' . $yPosInitJenisDarah . ',"0",0,8,8,"' . $row->jenisDarahNama . '"' . "\n";
//
//				// jarak antar baris jenis darah
//				$yPosInitJenisDarah += 30;
//			}
//		}
//
//		$content .= 'PRINT 1,' . $qty . "\n";
//
//		return $content;
//	}
	// cetak label besar versi revisi
	function labelBesarOlahDarahTsc($params = array(), $qty = 1) {
		$content = '';

		$noKantongDarah = $params['noKantongDarah'];
		$barcodeKantongDarah = $params['barcodeKantongDarah'];
		$golonganDarahNama = $params['golonganDarahRhesusNama'];
		$jenisDarahNama = $params['jenisDarahNama'];
		$tglJamTerima = $params['tanggalJamTerima'];
		$tglJamOlah = $params['tanggalJamOlahDarah'];
		$tglKadaluarsa = $params['tanggalKadaluarsa'];
		$volumeLabuDarah = !empty($params['volumeLabuDarahManual']) ? $params['volumeLabuDarahManual'] . ' ml' : $params['volumeLabuDarahTeks'];
		$namaPetugasAftap = $params['namaPetugasAftap'];
		$suhuSimpan = $params['suhuSimpan'];

		$content .= 'SIZE 75 mm,55 mm' . "\n"; //ukuran kertas
		$content .= 'DIRECTION 1' . "\n";
		$content .= 'CLS' . "\n";

		$content .= 'TEXT 20,30,"0",0,8,8,"' . 'No. Kantong:"' . "\n";
		$content .= 'TEXT 140,30,"0",0,12,12,"' . $noKantongDarah . '"' . "\n";
		$content .= 'BARCODE 20,60,"128",90,1,0,3,3,"' . $barcodeKantongDarah . '"' . "\n";
		$content .= 'TEXT 430,60,"0",0,8,8,"' . 'Gol, Rh. D: ' . '"' . "\n";
		$content .= 'TEXT 430,85,"0",0,20,20,"' . $golonganDarahNama . '"' . "\n";
		$content .= 'TEXT 400,150,"0",0,8,8,"' . 'Volume: ' . $volumeLabuDarah . '"' . "\n";
		$content .= 'TEXT 20,185,"0",0,8,8,"' . 'Tanggal Aftap"' . "\n";
		$content .= 'TEXT 170,185,"0",0,8,8,"' . ': ' . $tglJamTerima . '"' . "\n";
		$content .= 'TEXT 20,210,"0",0,8,8,"' . 'Tanggal Olah"' . "\n";
		$content .= 'TEXT 170,210,"0",0,8,8,"' . ': ' . $tglJamOlah . '"' . "\n";
		$content .= 'TEXT 20,235,"0",0,8,8,"' . 'Tanggal Exp."' . "\n";
		$content .= 'TEXT 170,235,"0",0,8,8,"' . ': ' . $tglKadaluarsa . '"' . "\n";
		$content .= 'TEXT 20,270,"0",0,8,8,"' . 'Jenis Darah"' . "\n";
		$content .= 'TEXT 170,270,"0",0,8,8,"' . ':"' . "\n";
		$content .= 'TEXT 185,270,"0",0,12,12,"' . $jenisDarahNama . '"' . "\n";
		$content .= 'TEXT 20,320,"0",0,8,8,"Darah non-reaktif terhadap:"' . "\n";

		$refSkrining = $this->trans_olah_darah_model->dbGetRefSkrining();

		if ($refSkrining->num_rows() > 0) {

			$yPosInitJenisDarah = 325;
			$no = 1;
			foreach ($refSkrining->result() as $row) {
				// ganjil
				if ($no % 2 != 0) {
					$yPosInitJenisDarah += 20;
					$xPositionJenisDarah = 20;
				} else {
					$xPositionJenisDarah = 170;
				}
				$jenisDarahNama = $row->jenisDarahNama;
				$content .= 'TEXT ' . $xPositionJenisDarah . ',' . $yPosInitJenisDarah . ',"0",0,8,8,"' . $no . '. ' . $jenisDarahNama . '"' . "\n";

				$no++;
			}
		}

		$yPosInitJenisDarah += 40;

		$content .= 'TEXT 20,' . $yPosInitJenisDarah . ',"0",0,8,8,"Simpan pada Suhu"' . "\n";
		$content .= 'TEXT 170,' . $yPosInitJenisDarah . ',"0",0,8,8,"' . ':"' . "\n";
		$content .= 'TEXT 178,' . $yPosInitJenisDarah . ',"0",0,8,8," ' . $suhuSimpan . '"' . "\n";

		$content .= 'PRINT 1,' . $qty . "\n";

		return $content;
	}

	function cetakLabelBesarOlahDarahTsc() {
		$response = array(
			'status' => FALSE,
			'msg' => 'No. labu darah tidak ditemukan.'
		);

		$arrBarcodeKantongDarah = $this->input->post('arrBarcodeKantongDarah');

		if (!empty($arrBarcodeKantongDarah)) {

			$ip = $_SERVER['REMOTE_ADDR'];
			$kodeCetak = 'CETAK_LABEL_BESAR_LABU_DARAH_UPTD';

			$printer = $this->getKodePrinterByKodeCetakDok($ip, $kodeCetak, true);

			if ($printer) {

				$dataPrint = '';

				foreach ($arrBarcodeKantongDarah as $row) {
					$params = array(
						'barcodeKantongDarah' => $row
					);

					$data = $this->trans_olah_darah_model->dbGetDataKantongDarah($params);
					if ($data->num_rows() > 0) {
						$dataPrint .= $this->labelBesarOlahDarahTsc($data->row_array());
					}
				}

				if (strlen($dataPrint) > 0) {
					$ret = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $dataPrint);
					if ($ret) {
						$response['status'] = TRUE;
						$response['msg'] = "Label labu darah berhasil dicetak";
					} else {
						$response['msg'] = "Terjadi kesalahan saat mengirim perintah cetak ke printer.";
					}
				} else {
					$response['msg'] = "Tidak ada data ditemukan untuk dicetak.";
				}
			} else {
				$response['msg'] = "Komputer yang digunakan (IP: $ip) belum terdaftar untuk melakukan cetak label.";
			}
		} else {
			$response['msg'] = "Kantong darah yang akan dicetak belum disimpan.";
		}

		echo json_encode($response);
	}

	function tambahKantongDarah() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!"
		);

		$post = $this->input->post();

		if (!empty($post['barcodeKantongDarah'])) {


			$data = $this->trans_olah_darah_model->dbGetDataKantongDarah($post);

			if ($data->num_rows() > 0) {
				$barcodeKantongDarah = $post['barcodeKantongDarah'];
				$row = $data->row_array();

				if (in_array($row['statusLokasiLabuDarahKode'], array(5))) {
					$response['msg'] = "Kantong darah <b>$barcodeKantongDarah</b> telah masuk transaksi distribusi.<br>Penambahan kantong darah tidak diijinkan.";

					echo json_encode($response);
					return FALSE;
				} else {

					$response['status'] = TRUE;
					$response['msg'] = "";


					//$barcodeKantongDarah = $dataKey['barcodeKantongDarah'];
					//$jenisDarahKode = $dataKey['jenisDarahKode'];
					$barcodeKantongDarah = '';
					$jenisDarahKode = '';
					$statusLabuDarahKode = '1';
					$statusLabuDarahTeks = '';
					$noKantongDarah = $row['noKantongDarah'];
					$golonganDarahNama = $row['golonganDarahNama'];
					$tanggalTerima = $row['tanggalTerima'];
					$golonganDarahRhesusNama = $row['golonganDarahRhesusNama'];
					$volumeLabuDarahManual = '';

					/*
					 * ARRAY tambahKantongDarah = loadDataKantongDarahByNoBarcode
					 */
					$response['data'] = array(
						'barcodeKantongDarah' => $barcodeKantongDarah,
						'noKantongDarah' => $noKantongDarah,
						'golonganDarahRhesusNama' => $golonganDarahNama,
						'tanggalJamOlahDarah' => '',
						'tanggalJamTerima' => $tanggalTerima,
						'jenisDarahKode' => $jenisDarahKode,
						'statusLabuDarahKode' => $statusLabuDarahKode,
						'statusLabuDarahTeks' => $statusLabuDarahTeks,
						'golonganDarahRhesusNama' => $golonganDarahRhesusNama,
						'volumeLabuDarahManual' => $volumeLabuDarahManual,
					);
				}
			} else {
				$response['msg'] = "Data kantong darah tidak ditemukan. Silakan cek kembali <i>barcode</i> yang Anda masukkan.";
			}
		}

		echo json_encode($response);
	}

}

/*
 * End of file trans_olah_darah.php
 * Location: /application/modules/uptd/controllers
 */