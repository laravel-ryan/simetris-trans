<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_uji_serasi extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi', 'pelayanan_irj', 'uptd'));
		$model = array('uptd/trans_uji_serasi_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';

		$headerUjiGolonganDarah = $this->trans_uji_serasi_model->dbGetSampleTableHeader('1');
		$arrHeaderUjiGolonganDarah = $this->buildArrSampleTableHeader($headerUjiGolonganDarah);

		$headerUjiSerasi = $this->trans_uji_serasi_model->dbGetSampleTableHeader('2');
		$arrHeaderUjiSerasi = $this->buildArrSampleTableHeader($headerUjiSerasi);

		$data['arrHeaderUjiGolonganDarah'] = json_encode($arrHeaderUjiGolonganDarah);
		$data['arrHeaderUjiSerasi'] = json_encode($arrHeaderUjiSerasi);

		/*
		 * options uji golongan darah
		 */
		$arrGradeUjiGolDarah = array();
		$dataGradeUjiGolDarah = $this->trans_uji_serasi_model->dbGetDataGradeUjiGolDarah();

		$firstGradeOpt[] = array(
			'id' => '',
			'text' => '...'
		);

		if ($dataGradeUjiGolDarah->num_rows() > 0) {
			$arrGradeUjiGolDarah = array_merge($firstGradeOpt, $dataGradeUjiGolDarah->result_array());
		}
		$data['arrGradeUjiGolDarah'] = json_encode($arrGradeUjiGolDarah);

		/*
		 * options uji serasi
		 */
		$arrGradeUjiSerasi = array();
		$dataGradeUjiSerasi = $this->trans_uji_serasi_model->dbGetDataGradeUjiSerasi();

		$firstGradeOptUjiSerasi[] = array(
			'id' => '',
			'text' => '...'
		);

		if ($dataGradeUjiSerasi->num_rows() > 0) {
			$arrGradeUjiSerasi = array_merge($firstGradeOptUjiSerasi, $dataGradeUjiSerasi->result_array());
		}
		$data['arrGradeUjiSerasi'] = json_encode($arrGradeUjiSerasi);

		$userData = $this->getUserData();
		$data['userData'] = json_encode($userData);

		$this->render('uptd/view_trans_uji_serasi', $data, $this->menu, FALSE);
	}

	public function buildArrSampleTableHeader($data) {
		$arrHeader = array();

		if ($data->num_rows() > 0) {

			$tmpKodeKategori = '';
			$tmpCounterKategori = -1; // agar index array dimulai dari 0

			foreach ($data->result() as $row) {
				if ($tmpKodeKategori != $row->kodeKategori) {
					$tmpKodeKategori = $row->kodeKategori;
					$tmpCounterKategori++;
				}

				$arrHeader[$tmpCounterKategori]['kodeKategori'] = $row->kodeKategori;
				$arrHeader[$tmpCounterKategori]['namaKategori'] = $row->namaKategori;
				$arrHeader[$tmpCounterKategori]['child'][] = array(
					'kodeUjiSampel' => $row->kodeUjiSampel,
					'namaUjiSampel1' => $row->namaUjiSampel1,
					'namaUjiSampel2' => $row->namaUjiSampel2,
				);
			}
		}

		return $arrHeader;
	}

	public function getPoliklinik() {
		$post = $this->input->post();

		$response = array();
		if (isset($post['key'])) {
			$key = $post['key'];

			$params = array(
				'key' => $key,
				'level' => '2'
			);
			$data = $this->trans_uji_serasi_model->dbGetPoliklinik($params);

			$firstOpt[] = array(
				'id' => '',
				'text' => '...'
			);

			if ($data->num_rows() > 0) {
				$response = array_merge($firstOpt, $data->result_array());
			}
		}

		echo json_encode($response);
	}

	public function getSubPoliklinik() {
		$post = $this->input->post();

		$response = array();
		if (isset($post['key'])) {
			$key = $post['key'];

			$params = array(
				'key' => $key,
				'level' => '3'
			);
			$data = $this->trans_uji_serasi_model->dbGetPoliklinik($params);

			$firstOpt[] = array(
				'id' => '',
				'text' => '...'
			);

			if ($data->num_rows() > 0) {
				$response = array_merge($firstOpt, $data->result_array());
			}
		}

		echo json_encode($response);
	}

	public function cariPasien() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Silakan pilih kriteria pencarian dengan mencentang pilihan yang tersedia.',
			'data' => array()
		);

		$post = $this->input->post();

		if (!empty($post['cbCariTglReg']) || !empty($post['cbCariNoRm']) || !empty($post['cbCariNoReg']) || !empty($post['cbCariNama']) || !empty($post['cbCariJenisPelayanan']) || !empty($post['cbCariPoliklinik']) || !empty($post['cbCariSubPoliklinik']) || !empty($post['cbCariNoSpkd'])) {

			$post = $this->input->post();
			$data = $this->trans_uji_serasi_model->dbCariPasienUjiSerasi($post);
			if ($data) {
				if ($data->num_rows() > 0) {

					$response['data'] = $data->result_array();
					$response['msg'] = '';
					$response['status'] = TRUE;
				} else {
					$response['msg'] = "Tidak ada data untuk ditampilkan.";
				}
			} else {
				$response['msg'] = "Silakan isi kriteria pencarian kata kunci untuk menampilkan data yang sesuai.";
			}
		}

		echo json_encode($response);
	}

	public function cariLembarKerjaUjiSerasi() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Silakan pilih kriteria pencarian dengan mencentang pilihan yang tersedia.',
			'data' => array()
		);

		$post = $this->input->post();

		if (!empty($post['cbCariTglLembarKerja']) || !empty($post['cbCariNoRm']) || !empty($post['cbCariNoReg']) || !empty($post['cbCariNama']) || !empty($post['cbCariJenisPelayanan']) || !empty($post['cbCariPoliklinik']) || !empty($post['cbCariSubPoliklinik'])) {

			$post = $this->input->post();
			$data = $this->trans_uji_serasi_model->dbCariLembarKerjaUjiSerasi($post);
			if ($data) {
				if ($data->num_rows() > 0) {

					$response['data'] = $data->result_array();
					$response['msg'] = '';
					$response['status'] = TRUE;
				} else {
					$response['msg'] = "Tidak ada data untuk ditampilkan.";
				}
			} else {
				$response['msg'] = "Silakan isi kriteria pencarian kata kunci untuk menampilkan data yang sesuai.";
			}
		}

		echo json_encode($response);
	}

	public function simpanUjiGolDarah() {
		$response = array(
			'status' => FALSE,
			'bedaGolDarah' => FALSE,
			'data' => array(),
			'msg' => 'Data yang dikirim tidak valid!',
		);

		$post = $this->input->post();

		if (!empty($post['frmInfoDataPasien'])) {

			if(!empty($post['frmUjiGolDarah']) && empty($post['confirmBedaGolDarah'])) {
				$frmInfoDataPasien = $post['frmInfoDataPasien'];
				$infoGolDarah = $frmInfoDataPasien['golDarahKode'];

				$frmUjiGolDarah = $post['frmUjiGolDarah'];
				$arrKesimpulanGolDarah = $frmUjiGolDarah['fieldKesimpulanGolDarah'];

				foreach($arrKesimpulanGolDarah as $row) {
					if($infoGolDarah != $row) {
						$response['msg'] = "Terdapat kesimpulan golongan darah yang berbeda antara data pasien dengan tabel pemeriksaan golongan darah.<br>Apakah yakin akan melanjutkan proses simpan?";
						$response['bedaGolDarah'] = TRUE;

						echo json_encode($response);
						return FALSE;						
					}
				}
			}

			$totalRows = count($post['frmUjiGolDarah']['fieldSampelKantong']);
			if ($totalRows < 2) {
				$response['msg'] = 'Data uji golongan darah belum diisi. Silakan lengkapi data untuk melanjutkan penyimpanan.';

				echo json_encode($response);
				return FALSE;
			}

			$simpan = $this->trans_uji_serasi_model->dbSimpanUjiGolDarah($post);
			$response = $simpan;
		} else {
			$response['msg'] = 'Data pasien tidak ditemukan. Pastikan pasien sudah dipilih sebelumnya.';
		}

		echo json_encode($response);
	}

	public function loadDataUjiGolDarah() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!',
			'dataUjiGolDarah' => array(),
			'dataUjiSerasi' => array()
		);

		$post = $this->input->post();
		if (!empty($post['trIdCrossMatch'])) {

			$dataUjiGolDarah = $this->trans_uji_serasi_model->dbGetDataUjiGolDarah($post);
			$dataUjiSerasi = $this->trans_uji_serasi_model->dbGetDataUjiSerasi($post);

			$arrDataUjiGolDarah = array();
			$arrDataUjiSerasi = array();
			if ($dataUjiGolDarah->num_rows() > 0) {

				/*
				 * UJI GOL DARAH
				 */
				$tmpUrutan = 0;
				foreach ($dataUjiGolDarah->result() as $row) {
					if ($tmpUrutan != $row->noUrutDetTr) {
						$tmpUrutan = $row->noUrutDetTr;
					}

					$arrDataUjiGolDarah[$tmpUrutan]['fieldParentTrIdUjiGolDarah'] = $row->parentTrId;
					$arrDataUjiGolDarah[$tmpUrutan]['kesimpulanGolDarahKode'] = $row->kesimpulanGolDarahKode;
					$arrDataUjiGolDarah[$tmpUrutan]['kesimpulanRhesusKode'] = $row->kesimpulanRhesusKode;
					$arrDataUjiGolDarah[$tmpUrutan]['kesimpulanHasil'] = $row->kesimpulanHasil;
					$arrDataUjiGolDarah[$tmpUrutan]['kesimpulanKeterangan'] = $row->kesimpulanKeterangan;
					$arrDataUjiGolDarah[$tmpUrutan]['fieldJenisDarahNama'] = $row->jenisDarahNama;
					$arrDataUjiGolDarah[$tmpUrutan]['isDistribusi'] = $row->isDistribusi;

					if ($row->jenisBacaDetTr == '1') {
						if ($tmpUrutan == 0) {
							$arrDataUjiGolDarah[$tmpUrutan]['isSampel'] = '1';
							$arrDataUjiGolDarah[$tmpUrutan]['fieldSampelKantong'] = $row->noSampel;
						} else {
							$arrDataUjiGolDarah[$tmpUrutan]['isSample'] = '0';
							$arrDataUjiGolDarah[$tmpUrutan]['fieldSampelKantong'] = $row->noKantongDarah;
							$arrDataUjiGolDarah[$tmpUrutan]['fieldNoFisikKantongDarah'] = $row->noFisikKantongDarah;
						}
						$arrDataUjiGolDarah[$tmpUrutan]['fieldDetTrIdSampelKantong'] = $row->detTrId;
					} else if ($row->jenisBacaDetTr == '2') {

						$strIdxDetTrId = 'detTrIdTblUji_' . $row->refKatUjiKode . '_' . $row->refUjiKode;
						$strIdxStatusBaca = 'statusBaca_' . $row->refKatUjiKode . '_' . $row->refUjiKode;
						$strIdxRefGrade = 'refGrade_' . $row->refKatUjiKode . '_' . $row->refUjiKode;

						$arrDataUjiGolDarah[$tmpUrutan][$strIdxDetTrId] = $row->detTrId;
						$arrDataUjiGolDarah[$tmpUrutan][$strIdxStatusBaca] = $row->statusBaca;
						$arrDataUjiGolDarah[$tmpUrutan][$strIdxRefGrade] = $row->gradeUjiKode;
					} else if ($row->jenisBacaDetTr == '3') {
						$arrDataUjiGolDarah[$tmpUrutan]['fieldDetTrIdHasilUjiGolDarah'] = $row->detTrId;
						$arrDataUjiGolDarah[$tmpUrutan]['fieldHasilUjiGolDarah'] = $row->statusBaca;
					}
				}

				$response['status'] = TRUE;
				$response['msg'] = '';
				/*
				 * using array_values -> to handle the error in case the array index is not sequential
				 * http://stackoverflow.com/questions/11195692/json-encode-sparse-php-array-as-json-array-not-json-object
				 */
				$response['dataUjiGolDarah'] = array_values($arrDataUjiGolDarah);

				/*
				 * UJI SERASI
				 */
				$tmpUrutan = 0;

				foreach ($dataUjiSerasi->result() as $row) {
					if ($tmpUrutan != $row->noUrutDetTr) {
						$tmpUrutan = $row->noUrutDetTr;
					}

					$arrDataUjiSerasi[$tmpUrutan]['fieldParentTrIdUjiSerasi'] = $row->parentTrId;
					$arrDataUjiSerasi[$tmpUrutan]['fieldNoLot'] = $row->noLot;
					$arrDataUjiSerasi[$tmpUrutan]['kesimpulanInkubasi'] = $row->kesimpulanInkubasi;
					$arrDataUjiSerasi[$tmpUrutan]['kesimpulanCentrifuge'] = $row->kesimpulanCentrifuge;
					$arrDataUjiSerasi[$tmpUrutan]['kesimpulanReaksi'] = $row->kesimpulanReaksi;
					$arrDataUjiSerasi[$tmpUrutan]['kesimpulanHasil'] = $row->kesimpulanHasil;
					$arrDataUjiSerasi[$tmpUrutan]['kesimpulanKeterangan'] = $row->kesimpulanKeterangan;
					$arrDataUjiSerasi[$tmpUrutan]['fieldJenisDarahNama'] = $row->jenisDarahNama;
					$arrDataUjiSerasi[$tmpUrutan]['isDistribusi'] = $row->isDistribusi;

					if ($row->jenisBacaDetTr == '1') {
						$arrDataUjiSerasi[$tmpUrutan]['isSample'] = '0';
						$arrDataUjiSerasi[$tmpUrutan]['fieldSampelKantong'] = $row->noKantongDarah;
						$arrDataUjiSerasi[$tmpUrutan]['fieldDetTrIdSampelKantong'] = $row->detTrId;
						$arrDataUjiSerasi[$tmpUrutan]['fieldNoFisikKantongDarah'] = $row->noFisikKantongDarah;
					} else if ($row->jenisBacaDetTr == '2') {

						$strIdxDetTrId = 'detTrIdTblUji_' . $row->refKatUjiKode . '_' . $row->refUjiKode;
						$strIdxStatusBaca = 'statusBaca_' . $row->refKatUjiKode . '_' . $row->refUjiKode;
						$strIdxRefGrade = 'refGrade_' . $row->refKatUjiKode . '_' . $row->refUjiKode;
						$strTextRefGrade = 'textGrade_' . $row->refKatUjiKode . '_' . $row->refUjiKode;

						$arrDataUjiSerasi[$tmpUrutan][$strIdxDetTrId] = $row->detTrId;
						$arrDataUjiSerasi[$tmpUrutan][$strIdxStatusBaca] = $row->statusBaca;
						$arrDataUjiSerasi[$tmpUrutan][$strIdxRefGrade] = $row->gradeUjiKode;
						$arrDataUjiSerasi[$tmpUrutan][$strTextRefGrade] = $row->gradeUjiNama;
					} else if ($row->jenisBacaDetTr == '3') {
						$arrDataUjiSerasi[$tmpUrutan]['fieldDetTrIdHasilUjiSerasi'] = $row->detTrId;
						$arrDataUjiSerasi[$tmpUrutan]['fieldHasilUjiSerasi'] = $row->statusBaca;
					}
				}

				$response['status'] = TRUE;
				$response['msg'] = '';
				/*
				 * using array_values -> to handle the error in case the array index is not sequential
				 * http://stackoverflow.com/questions/11195692/json-encode-sparse-php-array-as-json-array-not-json-object
				 */
				$response['dataUjiSerasi'] = array_values($arrDataUjiSerasi);
			} else {
				$response['msg'] = 'Tidak ada data untuk ditampilkan.';
			}
		}

		echo json_encode($response);
	}

	public function loadKantongDarahInfo() {
		$post = $this->input->post();

		$response = array(
			'status' => FALSE,
			'msg' => 'Barcode kantong darah tidak ditemukan.'
		);
		if (!empty($post['barcodeKantongDarah']) && !empty($post['idWo'])) {
			$barcodeKantongDarah = str_replace('_', '', $post['barcodeKantongDarah']);

			$paramsDbGetDataLabuDarah = array(
				'cbCariBarcodeKantongDarah' => '1',
				'barcodeKantongDarah' => $barcodeKantongDarah
			);

			$this->load->model('uptd/trans_simpan_labu_model');
			$data = $this->trans_simpan_labu_model->dbGetDataLabuDarah($paramsDbGetDataLabuDarah);

			if ($data->num_rows() > 0) {
				if($data->row()->isKadaluarsa == '1') {
					$tanggalKadaluarsa = $data->row()->tanggalKadaluarsa;
					$response['msg'] = "Darah dengan barcode <b> $barcodeKantongDarah </b> sudah kadaluarsa pada: $tanggalKadaluarsa.<br>Silakan gunakan kantong lain untuk melanjutkan transaksi.";

					echo json_encode($response);
					return FALSE;
				}

				if($data->row()->isForFractionation == '1') {
					$response['msg'] = "Darah dengan barcode <b> $barcodeKantongDarah </b> sudah ditandai sebagai <b>fraksionasi</b>.<br>Silakan gunakan kantong lain untuk melanjutkan transaksi.";

					echo json_encode($response);
					return FALSE;
				}

				// cek kantong darah apakah berada di ruang penyimpanan
				if (in_array($data->row()->statusLabuDarahKode, array(1, 7)) && in_array($data->row()->statusLokasiLabuDarahKode, array(3))) {

					$barcodeKantongDarahTerpakai = FALSE;
					if (!empty($post['tipeUji'])) {
						$tipeUji = $post['tipeUji'];

						switch ($tipeUji) {
							case 'uji_serasi':
								$getBarcodeFromUjiSerasi = $this->trans_uji_serasi_model->dbGetBarcodeKantongUjiSerasi($post);
								if ($getBarcodeFromUjiSerasi->num_rows() > 0) {

									// untuk menangani kondisi jika user melakukan copy paste pada baris yg sudah terisi dengan barcode yg sama (dirinya sendiri)
									if ($getBarcodeFromUjiSerasi->row()->TLABUDRH_ID != $post['idWo']) {
										$barcodeKantongDarahTerpakai = TRUE;
									}
								}
								break;
							case 'uji_golongan_darah':
								$getBarcodeFromUjiGolonganDarah = $this->trans_uji_serasi_model->dbGetBarcodeKantongUjiGolonganDarah($post);
								if ($getBarcodeFromUjiGolonganDarah->num_rows() > 0) {
									if ($getBarcodeFromUjiGolonganDarah->row()->TLABUDRH_ID != $post['idWo']) {
										$barcodeKantongDarahTerpakai = TRUE;
									}
								}
								break;
							default:
								break;
						}
					} else {
						$response['msg'] = 'Parameter tipe pengujian tidak ditemukan. Input kantong darah tidak diizinkan.';
						echo json_encode($response);
						return FALSE;
					}

					if (!$barcodeKantongDarahTerpakai) {
						$komponenSesuai = FALSE;
						$infoPermintaan = $this->trans_uji_serasi_model->dbGetInfoJmlKomponenDarahTerpenuhi($post);
						// cek kesesuaian komponen darah yang diminta dengan yang diujiserasikan
						if ($infoPermintaan->num_rows() > 0) {
							$kodeJenisDarah = $data->row()->jenisDarahKode;

							foreach ($infoPermintaan->result() as $item) {
								if ($item->jenisDarahKode == $kodeJenisDarah) {
									$komponenSesuai = TRUE;
									break;
								}
							}
						}

						// jika komponen darah yang diminta sesuai dengan yg diujikan
						if ($komponenSesuai) {
							$response['data'] = $data->row_array();
							$response['status'] = TRUE;
							$response['msg'] = '';
						} else {
							$response['msg'] = 'Jenis darah yang dimasukkan tidak sesuai dengan komponen darah yang diminta.';
						}
					} else {
						$response['msg'] = "Kantong darah <b> $barcodeKantongDarah </b> sudah digunakan untuk transaksi uji serasi. Silakan gunakan kantong lain untuk transaksi baru.";
					}
				} else {

					$response['msg'] = "Status kantong darah <b> $barcodeKantongDarah </b> tidak berada di ruang penyimpanan labu darah.";
				}
			} else {
				$response['msg'] = 'Tidak ditemukan data kantong darah yang sesuai dengan <i>barcode</i> yang dimasukkan.';
			}
		}

		echo json_encode($response);
	}

	function loadInfoJmlKomponenDarahTerpenuhi() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim untuk mendapatkan info jumlah komponen darah tidak valid!'
		);

		$post = $this->input->post();
		if (!empty($post['idWo']) OR ! empty($post['noWo'])) {
			$data = $this->trans_uji_serasi_model->dbGetInfoJmlKomponenDarahTerpenuhi($post);

			if ($data->num_rows() > 0) {
				$response['status'] = TRUE;
				$response['data'] = $data->result_array();
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Tidak ditemukan data info jumlah komponen darah.';
			}
		}

		echo json_encode($response);
	}

	public function getUserData() {
		$this->load->model('uptd/trans_periksa_darah_model');
		$userId = $this->session->userdata('userid');
		$data = $this->trans_periksa_darah_model->dbGetDataPegByUserId($userId);

		return $data;
	}

	public function cekStatusDistribusi() {
		$response = array(
			'isDistribusi' => FALSE
		);

		$post = $this->input->post();

		if (!empty($post)) {
			$data = $this->trans_uji_serasi_model->dbCekStatusDistribusi($post);

			if ($data->num_rows() > 0) {
				$row = $data->row();

				if (!empty($row->trIdDistribusi)) {
					$response['isDistribusi'] = TRUE;
				}
			}
		}

		echo json_encode($response);
	}

	public function loadInfoReaksiTransfusi() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid',
			'data' => array()
		);
		$post = $this->input->post();

		if (!empty($post['noRm'])) {

			$dataReaksiTransfusi = $this->trans_uji_serasi_model->dbGetInfoReaksiTransfusi($post);

			if ($dataReaksiTransfusi->num_rows() > 0) {
				$rowReaksi = $dataReaksiTransfusi->row();

				$response['status'] = TRUE;
				$response['msg'] = 'Pasien pernah mengalami reaksi transfusi pada distribusi ' . $rowReaksi->noDistribusi . ' tgl. ' . $rowReaksi->tglReaksi . ' dengan gejala ' . $rowReaksi->reaksiTeks;
			} else {
				$response['msg'] = 'Tidak ada reaksi';
			}
		}

		echo json_encode($response);
	}
	function CetakLabelUjiSerasi() {
		$response = array(
			'status' => FALSE,
			'msg' => 'No. labu darah tidak ditemukan.'
		);

		$dataLabelCetak = $this->input->post('dataLabelCetak');

		if (!empty($dataLabelCetak)) {			
			$ip = $_SERVER['REMOTE_ADDR'];
			$kodeCetak = 'CETAK_LABEL_BESAR_UJI_SERASI_UPTD';
			$printer = $this->getKodePrinterByKodeCetakDok($ip, $kodeCetak, true);
			if ($printer) {
				$dataPrint = '';
				foreach ($dataLabelCetak['sample'] as $x => $val) {			
					$dataPrint .= $this->labelBesarUjiSerasiTsc($dataLabelCetak,1,$x );
				}
				// $tmpdir ="E:/xampp/htdocs/simrsapp/tmp_mount/";
				// $filename = $tmpdir . '/' . 'ctk' . str_pad(mt_rand(1, 99999), 5, '0'); // 
				// $handle = fopen($filename, 'w');
	            // fwrite($handle, $dataPrint);
	            // exit();
				if (strlen($dataPrint) > 0) {
					$ret = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $dataPrint);
					if ($ret) {
						$response['status'] = TRUE;
						$response['msg'] = "Label uji serasi berhasil dicetak";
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
			$response['msg'] = "Data tidak ditemukan";
		}

		echo json_encode($response);
	}
	function labelBesarUjiSerasiTsc($params = array(), $qty = 1, $key) {
		$content = '';

		$noKantongDarah = $params['sample'][$key]['fieldNoFisikKantongDarah'];
		$barcodeKantongDarah = $params['sample'][$key]['fieldSampelKantong'];
		$kesimpulanHasil = '';
		if (!empty($params['sample'][$key]['kesimpulanHasil'])){
			if ($params['sample'][$key]['kesimpulanHasil'] == '1') {
				$kesimpulanHasil = 'Compatible';
			} else if ($params['sample'][$key]['kesimpulanHasil'] == '2'){
				$kesimpulanHasil = 'Incompatible';
			}
		}
		$mayor =  $params['sample'][$key]['textGrade_05_09'];
		$Minor =  $params['sample'][$key]['textGrade_06_10'];
		$Kontrol =  $params['sample'][$key]['textGrade_07_11'];
		
		$nama = $params['nama'];
		$noRm = $params['noRm'];
		$golDarah = $params['golDarah'];
		$golonganDarahRhesus = '';
		if(!empty($params['rhesus_kode'])){
			if ($params['rhesus_kode'] == '1') {
				$golonganDarahRhesus = '(+)';
			} else if ($params['rhesus_kode'] == '2'){
				$golonganDarahRhesus = '(-)';
			}
		}
		$tanggalLahir = $params['infoTanggalLahir'];
		$tempatLahir = ucfirst(strtolower($params['infoTempatLahir']));
		$subPoliklinikNama = $params['infosubPoliklinikNama'];
		

		$content .= 'SIZE 75 mm,55 mm' . "\n"; //ukuran kertas
		$content .= 'DIRECTION 1' . "\n";
		$content .= 'CLS' . "\n";
		$content .= 'TEXT 85,5,"0",0,10,10,"' . 'UNIT PELAYANAN TRANSFUSI DARAH"' . "\n";
		$content .= 'TEXT 190,35,"0",0,10,10,"'.RS_NAMA_CAPS.'"'."\n";
		$content .= 'BOX 10,65,584,63,2'."\n";
		$content .= 'TEXT 430,100,"0",0,8,8,"' . 'Gol, Rh. D: ' . '"' . "\n";
		$content .= 'TEXT 430,125,"0",0,20,20,"' . $golDarah . '"' . "\n";
		$content .= 'TEXT 495,125,"0",0,20,20,"' . $golonganDarahRhesus . '"' . "\n";
		$content .= 'TEXT 20,70,"0",0,8,8,"' . 'Nama Pasien"' . "\n";
		$content .= 'TEXT 170,70,"0",0,10,10,"' .': ' . $nama . '"' . "\n";
		$content .= 'TEXT 20,100,"0",0,8,8,"' . 'No CM' . '"' . "\n";
		$content .= 'TEXT 170,100,"0",0,8,8,"' .': ' . $noRm . '"' . "\n";
		$content .= 'TEXT 20,130,"0",0,8,8,"' . 'TTL"' . "\n";
		$content .= 'TEXT 170,130,"0",0,8,8,"' .': ' . $tempatLahir . ',' . $tanggalLahir . '"' . "\n";
		$content .= 'TEXT 20,160,"0",0,8,8,"' . 'Bangsal"' . "\n";
		$content .= 'TEXT 170,160,"0",0,8,8,"' . ': ' . $subPoliklinikNama . '"' . "\n";
		$content .= 'TEXT 20,190,"0",0,8,8,"' . 'Hasil Crosstest"' . "\n";
		$content .= 'TEXT 170,190,"0",0,8,8,"' . ': ' . $kesimpulanHasil . '"' . "\n";
		$content .= 'TEXT 20,220,"0",0,8,8,"' . 'Mayor"' . "\n";
		$content .= 'TEXT 170,220,"0",0,8,8,"' . 'Minor"' . "\n";
		$content .= 'TEXT 320,220,"0",0,8,8,"' . 'Kontrol"' . "\n";


		$content .= 'TEXT 20,250,"0",0,8,8,"' . $mayor . '"' . "\n";
		$content .= 'TEXT 170,250,"0",0,8,8,"' . $Minor . '"' . "\n";
		$content .= 'TEXT 320,250,"0",0,8,8,"' . $Kontrol . '"' . "\n";
		$content .= 'TEXT 20,280,"0",0,8,8,"' . 'No Kantong"' . "\n";
		$content .= 'TEXT 170,280,"0",0,12,12,"' . ': ' . $noKantongDarah . '"' . "\n";
		$content .= 'BARCODE 20,310,"128",40,1,0,3,3,"' . $barcodeKantongDarah . '"' . "\n";
		$content .= 'PRINT 1,' . $qty . "\n";

		return $content;
	}

	public function loadDataCitoTanpaCrossmatch() {
		$post = $this->input->post();

		$data = $this->trans_uji_serasi_model->dbLoadDataCitoTanpaCrossmatch();

		echo json_encode($data);
	}
}

/*
 * End of file trans_uji_serasi.php
 * Location: /application/modules/uptd/controllers
 */