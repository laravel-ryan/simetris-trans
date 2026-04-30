<?php

/*
 * set session default ambil rujukan
 */
if (!function_exists('setDefaultRujukan')) {

	function setDefaultRujukan() {
		if (!empty($_POST['defaultRujukanPelayanan']) || !empty($_POST['defaultCaraBayar'])) {
			$pelayanan = !empty($_POST['defaultRujukanPelayanan']) ? $_POST['defaultRujukanPelayanan'] : '';
			$poli = '';
			$subPoli = '';
			$statusBayar = '';
			$caraBayar = '';
			if (!empty($pelayanan)) {
				if (!empty($_POST['defaultRujukanPoli'])) {
					$poli = $_POST['defaultRujukanPoli'];
					if (!empty($_POST['defaultRujukanSubPoli'])) {
						$subPoli = $_POST['defaultRujukanSubPoli'];
					}
				}
			}
			if (!empty($_POST['defaultRujukanStatusBayar'])) {
				$statusBayar = $_POST['defaultRujukanStatusBayar'];
			}
			if (!empty($_POST['defaultCaraBayar'])) {
				$caraBayar = $_POST['defaultCaraBayar'];
			}
			$newDefaultRujukan = array(
				'defaultRujukanPelayanan' => $pelayanan,
				'defaultRujukanPoli' => $poli,
				'defaultRujukanSubPoli' => $subPoli,
				'defaultRujukanStatusBayar' => $statusBayar,
				'defaultCaraBayar' => $caraBayar
			);
			$ci = &get_instance();
			$ci->session->set_userdata($newDefaultRujukan);
		}
	}

}

/*
 * get session default ambil rujukan
 */
if (!function_exists('getDefaultRujukan')) {

	function getDefaultRujukan() {
		$ci = &get_instance();
		$data['defaultRujukanPelayanan'] = $ci->session->userdata('defaultRujukanPelayanan');
		$data['defaultRujukanPoli'] = $ci->session->userdata('defaultRujukanPoli');
		$data['defaultRujukanSubPoli'] = $ci->session->userdata('defaultRujukanSubPoli');
		$data['defaultRujukanStatusBayar'] = $ci->session->userdata('defaultRujukanStatusBayar');
		$data['defaultCaraBayar'] = $ci->session->userdata('defaultCaraBayar');
		return $data;
	}

}

/*
 * proses create file untuk koneksi alat Roche
 */
if (!function_exists('createFileToAlatByIdKunjRoche')) {

	function createFileToAlatByIdKunjRoche($idKunj = '', $userid = '') {
		$result = array(
			'status' => FALSE,
			'message' => NULL,
			'backup' => NULL
		);
		if (!empty($idKunj)) {
			$ci = & get_instance();
			$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
			$noReg = NULL;
			$dataKunjungan = $ci->reg_penunjang_model->dataKoneksiAlat($idKunj);
			if ($dataKunjungan != NULL) {
				$headerAlatRs = $ci->reg_penunjang_model->namaRs();
				$timeSave = date('YmdHis') . '0000';
				$noRM = !empty($dataKunjungan->NO_RM) ? $dataKunjungan->NO_RM : '';
				$noReg = !empty($dataKunjungan->NO_REG) ? $dataKunjungan->NO_REG : '';
				$namaPasien = !empty($dataKunjungan->NAMA_PASIEN) ? $dataKunjungan->NAMA_PASIEN : '';
				$tanggalLahir = !empty($dataKunjungan->TGL_LAHIR) ? $dataKunjungan->TGL_LAHIR : '00000000';
				$jk = !empty($dataKunjungan->JK) ? $dataKunjungan->JK : 'M';
				$alamat = !empty($dataKunjungan->ALAMAT_RT) ? $dataKunjungan->ALAMAT_RT : '';
				$propinsi = !empty($dataKunjungan->NAMA_PROPINSI) ? $dataKunjungan->NAMA_PROPINSI : '';
				$kota = !empty($dataKunjungan->NAMA_KOTAKAB) ? $dataKunjungan->NAMA_KOTAKAB : '';
				$kecamatan = !empty($dataKunjungan->NAMA_KECAMATAN) ? $dataKunjungan->NAMA_KECAMATAN : '';
				$kelurahan = !empty($dataKunjungan->NAMA_KELURAHAN) ? $dataKunjungan->NAMA_KELURAHAN : '';
				$kodeInstalasiAwal = !empty($dataKunjungan->KODE_INSTALASI_ASAL) ? $dataKunjungan->KODE_INSTALASI_ASAL : '';
				$namaInstalasiAwal = !empty($dataKunjungan->NAMA_INSTALASI_ASAL) ? $dataKunjungan->NAMA_INSTALASI_ASAL : '';
				$kodeDokter = !empty($dataKunjungan->KODE_DOKTER) ? $dataKunjungan->KODE_DOKTER : '';
				$gDepan = '';
				if (!empty($dataKunjungan->GELAR_DEPAN)) {
					$gDepan = $dataKunjungan->GELAR_DEPAN . ' ';
				}
				$gBelakang = '';
				if (!empty($dataKunjungan->GELAR_BELAKANG)) {
					$gBelakang = ' ' . $dataKunjungan->GELAR_BELAKANG;
				}
				$namaDokter = '';
				if (!empty($dataKunjungan->NAMA_DOKTER)) {
					$namaDokter = $gDepan . $dataKunjungan->NAMA_DOKTER . $gBelakang;
				}
				$kodeInstalasiPenunjang = !empty($dataKunjungan->KODE_INSTALASI_PENUNJANG) ? $dataKunjungan->KODE_INSTALASI_PENUNJANG : '';
				$namaInstalasiPenunjang = !empty($dataKunjungan->NAMA_INSTALASI_PENUNJANG) ? $dataKunjungan->NAMA_INSTALASI_PENUNJANG : '';
				$keteranganKlinis = !empty($dataKunjungan->KETERANGAN_KLINIS) ? $dataKunjungan->KETERANGAN_KLINIS : '';

				/*
				 * Order Roche
				 */
				$dataDetailTindakan = $ci->reg_penunjang_model->dataDetailKoneksiAlatByVendor($idKunj, array(VENDOR_ROCHE, VENDOR_PRAMITA, VENDOR_CITO));
				if ($dataDetailTindakan != NULL) {
					$stringFormat = '';
					$stringFormat .= 'MSH|^~\&|SIMETRIS|' . $headerAlatRs . '|CIT5K|Laboratory|||ORM^O01|' . $timeSave . '|||||ER|ER|' . "\n";
					$stringFormat .= 'PID|||' . $noRM . '||' . $namaPasien . '^' . $namaPasien . '||' . $tanggalLahir . '|' . $jk . '|||' . $alamat . '^' . $kelurahan . '^' . $kecamatan . '^' . $kota . '^' . $propinsi . '||' . "\n";
					$stringFormat .= 'PV1|||' . $kodeInstalasiAwal . '^^^' . $namaInstalasiAwal . '||||' . $kodeDokter . '^' . $namaDokter . '||||||||||||' . $noReg . '|' . "\n";
					$sampleIDAsli = '';
					$sampleIDRS = '';
					$i = 1;
					$stringDetail = '';
					foreach ($dataDetailTindakan as $row) {
						$kodeTindakan = $row->KODE_PRODUK;
						if ($row->VENDOR == VENDOR_PRAMITA || $row->VENDOR == VENDOR_CITO) {
							$kodeTindakan = $row->KODE_PRODUK . 'R';
						}
						$namaTindakan = $row->NAMA_PRODUK;
						$isCito = $row->IS_CITO;
						$sampleIDAsli = $row->SAMPLE_ID;
						if (!empty($row->SAMPLE_RS)) {
							$sampleIDRS = $row->SAMPLE_RS;
						}
						$stringDetail .= 'OBR|' . $i . '|||' . $kodeTindakan . '|' . $namaTindakan . '||' . $timeSave . '|||' . $isCito . '|A' . "\n";
						$i++;
					}
					$sampleID = $sampleIDAsli;
					$stringFormat .= 'ORC|NW|' . $sampleID . '|||||||' . $timeSave . '|' . $kodeInstalasiPenunjang . '^' . $namaInstalasiPenunjang . '|||||01||' . "\n";
					if(!empty($keteranganKlinis)){
						$stringFormat .= 'NTE|1||'.$keteranganKlinis.'|KETERANGAN KLINIS|'. "\n";
					}
					$stringFormat .= $stringDetail;					

					$arrSample = explode('A', $sampleIDAsli);
					$fileName = "new" . date('Y') . $arrSample[0] . '.txt';

					$setting = $ci->reg_penunjang_model->getFileSharing('kirim_order_lis');
					if ($setting != NULL) {
						$ip = $setting->IP_FTP;
						$user = $setting->USER_FTP;
						$pass = $setting->PASS_FTP;
						$port = $setting->PORT_FTP;
						$dir_ftp = $setting->DIR_FTP;
						$dir_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/' . $fileName;
						$path_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/';
						//create directory jika belum ada
						if (!file_exists('tmp/document_lis/' . $setting->DIR_LOKAL . '')) {
							mkdir('tmp/document_lis/' . $setting->DIR_LOKAL . '', 0777, true);
						}
						//write file lokal
						$handle = fopen($dir_local, 'w');
						if (fwrite($handle, $stringFormat)) {
							chmod($dir_local, 0777);
							fclose($handle);
							//insert log FILE
							$dataLog = array(
								'TFSLIS_NAMA_FILE' => $fileName,
								'TFSLIS_JENIS' => '1',
								'TFSLIS_STATUS' => '2',
								'TFSLIS_LOKASI_FILE' => $path_local,
								'TFSLIS_USERUPDATE' => $userid,
								'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
								'TFSLIS_NOREG' => $noReg,
								'TFSLIS_NOMR' => $noRM,
								'TFSLIS_KETERANGAN' => '',
								'MST_VENDOR_APP_MVA_KODE' => VENDOR_ROCHE
							);
							$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendor($dataLog);
							if ($resutlLog['status'] == TRUE) {
								//copy to ftp
								$sendFTP = sendToFTP($ip, $user, $pass, $port, $dir_ftp, $fileName, $dir_local);
								if ($sendFTP['status'] == TRUE) {
									$result['status'] = TRUE;
									$result['message'] = $sendFTP['message'];
									//update status terkirim
									$dataLog = array(
										'TFSLIS_JENIS' => '1',
										'TFSLIS_STATUS' => '1',
										'TFSLIS_USERUPDATE' => $userid,
										'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
										'MST_VENDOR_APP_MVA_KODE' => VENDOR_ROCHE
									);
									$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendor($dataLog);
									$ci->reg_penunjang_model->updateTglKirimPenunjang($idKunj);
									$result['backup'] = backupLocalFileLISByVendor('backup_order_lis', $fileName, $dir_local, $dataLog);
								} else {
									$result['status'] = FALSE;
									$result['message'] = $sendFTP['message'];
								}
							} else {
								$result['status'] = FALSE;
								$result['message'] = 'Bermasalah saat insert Log File';
							}
						} else {
							fclose($handle);
							$result['status'] = FALSE;
							$result['message'] = 'Bermasalah saat create file lokal';
						}
					} else {
						$result['status'] = FALSE;
						$result['message'] = 'Seting File Sharing tidak ditemukan';
					}
				} else {
					$result['status'] = TRUE;
					$result['message'] = 'Tidak ada data tindakan';
				}
			} else {
				$result['status'] = FALSE;
				$result['message'] = 'Data Kunjungan tidak ditemukan';
			}
		} else {
			$result['status'] = FALSE;
			$result['message'] = 'Identitas kunjungan kosong';
		}
		return $result;
	}

}

/*
 * proses update file untuk koneksi alat Roche
 */
if (!function_exists('updateFileToAlatByIdKunjRoche')) {

	function updateFileToAlatByIdKunjRoche($idKunj = '', $userid = '') {
		$result = array(
			'status' => FALSE,
			'message' => NULL,
			'backup' => NULL
		);
		if (!empty($idKunj)) {
			$ci = & get_instance();
			$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
			$noReg = NULL;
			$dataKunjungan = $ci->reg_penunjang_model->dataKoneksiAlat($idKunj);
			if ($dataKunjungan != NULL) {
				$headerAlatRs = $ci->reg_penunjang_model->namaRs();
				$timeSave = date('YmdHis') . '0000';
				$noRM = !empty($dataKunjungan->NO_RM) ? $dataKunjungan->NO_RM : '';
				$noReg = !empty($dataKunjungan->NO_REG) ? $dataKunjungan->NO_REG : '';
				$namaPasien = !empty($dataKunjungan->NAMA_PASIEN) ? $dataKunjungan->NAMA_PASIEN : '';
				$tanggalLahir = !empty($dataKunjungan->TGL_LAHIR) ? $dataKunjungan->TGL_LAHIR : '00000000';
				$jk = !empty($dataKunjungan->JK) ? $dataKunjungan->JK : 'M';
				$alamat = !empty($dataKunjungan->ALAMAT_RT) ? $dataKunjungan->ALAMAT_RT : '';
				$propinsi = !empty($dataKunjungan->NAMA_PROPINSI) ? $dataKunjungan->NAMA_PROPINSI : '';
				$kota = !empty($dataKunjungan->NAMA_KOTAKAB) ? $dataKunjungan->NAMA_KOTAKAB : '';
				$kecamatan = !empty($dataKunjungan->NAMA_KECAMATAN) ? $dataKunjungan->NAMA_KECAMATAN : '';
				$kelurahan = !empty($dataKunjungan->NAMA_KELURAHAN) ? $dataKunjungan->NAMA_KELURAHAN : '';
				$kodeInstalasiAwal = !empty($dataKunjungan->KODE_INSTALASI_ASAL) ? $dataKunjungan->KODE_INSTALASI_ASAL : '';
				$namaInstalasiAwal = !empty($dataKunjungan->NAMA_INSTALASI_ASAL) ? $dataKunjungan->NAMA_INSTALASI_ASAL : '';
				$kodeDokter = !empty($dataKunjungan->KODE_DOKTER) ? $dataKunjungan->KODE_DOKTER : '';
				$gDepan = '';
				if (!empty($dataKunjungan->GELAR_DEPAN)) {
					$gDepan = $dataKunjungan->GELAR_DEPAN . ' ';
				}
				$gBelakang = '';
				if (!empty($dataKunjungan->GELAR_BELAKANG)) {
					$gBelakang = ' ' . $dataKunjungan->GELAR_BELAKANG;
				}
				$namaDokter = '';
				if (!empty($dataKunjungan->NAMA_DOKTER)) {
					$namaDokter = $gDepan . $dataKunjungan->NAMA_DOKTER . $gBelakang;
				}
				$kodeInstalasiPenunjang = !empty($dataKunjungan->KODE_INSTALASI_PENUNJANG) ? $dataKunjungan->KODE_INSTALASI_PENUNJANG : '';
				$namaInstalasiPenunjang = !empty($dataKunjungan->NAMA_INSTALASI_PENUNJANG) ? $dataKunjungan->NAMA_INSTALASI_PENUNJANG : '';
				$keteranganKlinis = !empty($dataKunjungan->KETERANGAN_KLINIS) ? $dataKunjungan->KETERANGAN_KLINIS : '';

				$dataDetailTindakan = $ci->reg_penunjang_model->dataDetailKoneksiAlatByVendor($idKunj, array(VENDOR_ROCHE, VENDOR_PRAMITA, VENDOR_CITO));
				if ($dataDetailTindakan != NULL) {
					$stringFormat = '';
					$stringFormat .= 'MSH|^~\&|SIMETRIS|' . $headerAlatRs . '|CIT5K|Laboratory|||ORM^O01|' . $timeSave . '||||ER||ER|' . "\n"; //ok
					$stringFormat .= 'PID|||' . $noRM . '||' . $namaPasien . '^' . $namaPasien . '||' . $tanggalLahir . '|' . $jk . '|||' . $alamat . '^' . $kelurahan . '^' . $kecamatan . '^' . $kota . '^' . $propinsi . '||' . "\n";
					$stringFormat .= 'PV1|||' . $kodeInstalasiAwal . '^^^' . $namaInstalasiAwal . '||||' . $kodeDokter . '^' . $namaDokter . '||||||||||||' . $noReg . '|' . "\n";
					$sampleIDAsli = '';
					$sampleIDRS = '';
					$i = 1;
					$stringDetail = '';
					foreach ($dataDetailTindakan as $row) {
						$kodeTindakan = $row->KODE_PRODUK;
						if ($row->VENDOR == VENDOR_PRAMITA || $row->VENDOR == VENDOR_CITO) {
							$kodeTindakan = $row->KODE_PRODUK . 'R';
						}
						$namaTindakan = $row->NAMA_PRODUK;
						$isCito = $row->IS_CITO;
						$sampleIDAsli = $row->SAMPLE_ID;
						if (!empty($row->SAMPLE_RS)) {
							$sampleIDRS = $row->SAMPLE_RS;
						}
						$stringDetail .= 'OBR|' . $i . '|||' . $kodeTindakan . '|' . $namaTindakan . '||' . $timeSave . '|||' . $isCito . '|R' . "\n"; //ok
						$i++;
					}
					$sampleID = $sampleIDAsli;
					$stringFormat .= 'ORC|XO|' . $sampleID . '|||||||' . $timeSave . '|' . $kodeInstalasiPenunjang . '^' . $namaInstalasiPenunjang . '|||||01||' . "\n";
					if(!empty($keteranganKlinis)){
						$stringFormat .= 'NTE|1||'.$keteranganKlinis.'|KETERANGAN KLINIS|'. "\n";
					}
					$stringFormat .= $stringDetail;

					$arrSample = explode('A', $sampleIDAsli);
					$fileName = "replace" . date('Y') . $arrSample[0] . '.txt';

					$setting = $ci->reg_penunjang_model->getFileSharing('kirim_order_lis');
					if ($setting != NULL) {
						$ip = $setting->IP_FTP;
						$user = $setting->USER_FTP;
						$pass = $setting->PASS_FTP;
						$port = $setting->PORT_FTP;
						$dir_ftp = $setting->DIR_FTP;
						$dir_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/' . $fileName;
						$path_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/';
						//create directory jika belum ada
						if (!file_exists('tmp/document_lis/' . $setting->DIR_LOKAL . '')) {
							mkdir('tmp/document_lis/' . $setting->DIR_LOKAL . '', 0777, true);
						}
						//write file lokal
						$handle = fopen($dir_local, 'w');
						if (fwrite($handle, $stringFormat)) {
							chmod($dir_local, 0777);
							fclose($handle);
							//insert log FILE
							$dataLog = array(
								'TFSLIS_NAMA_FILE' => $fileName,
								'TFSLIS_JENIS' => '3',
								'TFSLIS_STATUS' => '2',
								'TFSLIS_LOKASI_FILE' => $path_local,
								'TFSLIS_USERUPDATE' => $userid,
								'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
								'TFSLIS_NOREG' => $noReg,
								'TFSLIS_NOMR' => $noRM,
								'TFSLIS_KETERANGAN' => '',
								'MST_VENDOR_APP_MVA_KODE' => VENDOR_ROCHE
							);
							$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendor($dataLog);
							if ($resutlLog['status'] == TRUE) {
								//copy to ftp
								$sendFTP = sendToFTP($ip, $user, $pass, $port, $dir_ftp, $fileName, $dir_local);
								if ($sendFTP['status'] == TRUE) {
									$result['status'] = TRUE;
									$result['message'] = $sendFTP['message'];
									//update status terkirim
									$dataLog = array(
										'TFSLIS_JENIS' => '3',
										'TFSLIS_STATUS' => '1',
										'TFSLIS_USERUPDATE' => $userid,
										'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
										'MST_VENDOR_APP_MVA_KODE' => VENDOR_ROCHE
									);
									$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendor($dataLog);
									$ci->reg_penunjang_model->updateTglKirimPenunjang($idKunj);
									$result['backup'] = backupLocalFileLISByVendor('backup_order_lis', $fileName, $dir_local, $dataLog);
								} else {
									$result['status'] = FALSE;
									$result['message'] = $sendFTP['message'];
								}
							} else {
								$result['status'] = FALSE;
								$result['message'] = 'Bermasalah saat insert Log File';
							}
						} else {
							fclose($handle);
							$result['status'] = FALSE;
							$result['message'] = 'Bermasalah saat create file lokal';
						}
					} else {
						$result['status'] = FALSE;
						$result['message'] = 'Seting File Sharing tidak ditemukan';
					}
				} else {
					$result['status'] = TRUE;
					$result['message'] = 'Tidak ada data tindakan';
				}
			} else {
				$result['status'] = FALSE;
				$result['message'] = 'Data Kunjungan tidak ditemukan';
			}
		} else {
			$result['status'] = FALSE;
			$result['message'] = 'Identitas kunjungan kosong';
		}
		return $result;
	}

}

/*
 * proses batal request file untuk koneksi alat roche
 */
if (!function_exists('deleteFileToAlatByIdKunjRoche')) {

	function deleteFileToAlatByIdKunjRoche($idKunj = '', $userid = '') {
		$result = array(
			'status' => FALSE,
			'message' => NULL,
			'backup' => NULL
		);
		if (!empty($idKunj)) {
			$ci = & get_instance();
			$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
			$noReg = NULL;
			$dataKunjungan = $ci->reg_penunjang_model->dataKoneksiAlat($idKunj);
			if ($dataKunjungan != NULL) {
				$headerAlatRs = $ci->reg_penunjang_model->namaRs();
				$timeSave = date('YmdHis') . '0000';
				$noRM = !empty($dataKunjungan->NO_RM) ? $dataKunjungan->NO_RM : '';
				$noReg = !empty($dataKunjungan->NO_REG) ? $dataKunjungan->NO_REG : '';
				$namaPasien = !empty($dataKunjungan->NAMA_PASIEN) ? $dataKunjungan->NAMA_PASIEN : '';
				$tanggalLahir = !empty($dataKunjungan->TGL_LAHIR) ? $dataKunjungan->TGL_LAHIR : '00000000';
				$jk = !empty($dataKunjungan->JK) ? $dataKunjungan->JK : 'M';
				$alamat = !empty($dataKunjungan->ALAMAT_RT) ? $dataKunjungan->ALAMAT_RT : '';
				$propinsi = !empty($dataKunjungan->NAMA_PROPINSI) ? $dataKunjungan->NAMA_PROPINSI : '';
				$kota = !empty($dataKunjungan->NAMA_KOTAKAB) ? $dataKunjungan->NAMA_KOTAKAB : '';
				$kecamatan = !empty($dataKunjungan->NAMA_KECAMATAN) ? $dataKunjungan->NAMA_KECAMATAN : '';
				$kelurahan = !empty($dataKunjungan->NAMA_KELURAHAN) ? $dataKunjungan->NAMA_KELURAHAN : '';
				$kodeInstalasiAwal = !empty($dataKunjungan->KODE_INSTALASI_ASAL) ? $dataKunjungan->KODE_INSTALASI_ASAL : '';
				$namaInstalasiAwal = !empty($dataKunjungan->NAMA_INSTALASI_ASAL) ? $dataKunjungan->NAMA_INSTALASI_ASAL : '';
				$kodeDokter = !empty($dataKunjungan->KODE_DOKTER) ? $dataKunjungan->KODE_DOKTER : '';
				$gDepan = '';
				if (!empty($dataKunjungan->GELAR_DEPAN)) {
					$gDepan = $dataKunjungan->GELAR_DEPAN . ' ';
				}
				$gBelakang = '';
				if (!empty($dataKunjungan->GELAR_BELAKANG)) {
					$gBelakang = ' ' . $dataKunjungan->GELAR_BELAKANG;
				}
				$namaDokter = '';
				if (!empty($dataKunjungan->NAMA_DOKTER)) {
					$namaDokter = $gDepan . $dataKunjungan->NAMA_DOKTER . $gBelakang;
				}
				$kodeInstalasiPenunjang = !empty($dataKunjungan->KODE_INSTALASI_PENUNJANG) ? $dataKunjungan->KODE_INSTALASI_PENUNJANG : '';
				$namaInstalasiPenunjang = !empty($dataKunjungan->NAMA_INSTALASI_PENUNJANG) ? $dataKunjungan->NAMA_INSTALASI_PENUNJANG : '';

				$dataDetailTindakan = $ci->reg_penunjang_model->dataDetailKoneksiAlatByVendor($idKunj, array(VENDOR_ROCHE, VENDOR_PRAMITA, VENDOR_CITO));
				if ($dataDetailTindakan != NULL) {
					$stringFormat = '';
					$stringFormat .= 'MSH|^~\&|SIMETRIS|' . $headerAlatRs . '|CIT5K|Laboratory|||ORM^O01|' . $timeSave . '||||ER||ER|' . "\n"; //ok
					$stringFormat .= 'PID|||' . $noRM . '||' . $namaPasien . '^' . $namaPasien . '||' . $tanggalLahir . '|' . $jk . '|||' . $alamat . '^' . $kelurahan . '^' . $kecamatan . '^' . $kota . '^' . $propinsi . '||' . "\n";
					$stringFormat .= 'PV1|||' . $kodeInstalasiAwal . '^^^' . $namaInstalasiAwal . '||||' . $kodeDokter . '^' . $namaDokter . '||||||||||||' . $noReg . '|' . "\n";
					$sampleIDAsli = '';
					$sampleIDRS = '';
					$i = 1;
					$stringDetail = '';
					foreach ($dataDetailTindakan as $row) {
						$kodeTindakan = $row->KODE_PRODUK;
						if ($row->VENDOR == VENDOR_PRAMITA || $row->VENDOR == VENDOR_CITO) {
							$kodeTindakan = $row->KODE_PRODUK . 'R';
						}
						$namaTindakan = $row->NAMA_PRODUK;
						$isCito = $row->IS_CITO;
						$sampleIDAsli = $row->SAMPLE_ID;
						if (!empty($row->SAMPLE_RS)) {
							$sampleIDRS = $row->SAMPLE_RS;
						}
						$stringDetail .= 'OBR|' . $i . '|||' . $kodeTindakan . '|' . $namaTindakan . '||' . $timeSave . '|||' . $isCito . '|R' . "\n"; //ok
						$i++;
					}
					$sampleID = $sampleIDAsli;
					$stringFormat .= 'ORC|CA|' . $sampleID . '|||||||' . $timeSave . '|' . $kodeInstalasiPenunjang . '^' . $namaInstalasiPenunjang . '|||||01||' . "\n";

					$stringFormat .= $stringDetail;

					$arrSample = explode('A', $sampleIDAsli);
					$fileName = "delete" . date('Y') . $arrSample[0] . '.txt';

					$setting = $ci->reg_penunjang_model->getFileSharing('kirim_order_lis');
					if ($setting != NULL) {
						$ip = $setting->IP_FTP;
						$user = $setting->USER_FTP;
						$pass = $setting->PASS_FTP;
						$port = $setting->PORT_FTP;
						$dir_ftp = $setting->DIR_FTP;
						$dir_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/' . $fileName;
						$path_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/';
						//create directory jika belum ada
						if (!file_exists('tmp/document_lis/' . $setting->DIR_LOKAL . '')) {
							mkdir('tmp/document_lis/' . $setting->DIR_LOKAL . '', 0777, true);
						}
						//write file lokal
						$handle = fopen($dir_local, 'w');
						if (fwrite($handle, $stringFormat)) {
							chmod($dir_local, 0777);
							fclose($handle);
							//insert log FILE
							$dataLog = array(
								'TFSLIS_NAMA_FILE' => $fileName,
								'TFSLIS_JENIS' => '4',
								'TFSLIS_STATUS' => '2',
								'TFSLIS_LOKASI_FILE' => $path_local,
								'TFSLIS_USERUPDATE' => $userid,
								'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
								'TFSLIS_NOREG' => $noReg,
								'TFSLIS_NOMR' => $noRM,
								'TFSLIS_KETERANGAN' => '',
								'MST_VENDOR_APP_MVA_KODE' => VENDOR_ROCHE
							);
							$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendor($dataLog);
							if ($resutlLog['status'] == TRUE) {
								//copy to ftp
								$sendFTP = sendToFTP($ip, $user, $pass, $port, $dir_ftp, $fileName, $dir_local);
								if ($sendFTP['status'] == TRUE) {
									$result['status'] = TRUE;
									$result['message'] = $sendFTP['message'];
									//update status terkirim
									$dataLog = array(
										'TFSLIS_JENIS' => '4',
										'TFSLIS_STATUS' => '1',
										'TFSLIS_USERUPDATE' => $userid,
										'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
										'MST_VENDOR_APP_MVA_KODE' => VENDOR_ROCHE
									);
									$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendor($dataLog);
									$result['backup'] = backupLocalFileLISByVendor('backup_order_lis', $fileName, $dir_local, $dataLog);
								} else {
									$result['status'] = FALSE;
									$result['message'] = $sendFTP['message'];
								}
							} else {
								$result['status'] = FALSE;
								$result['message'] = 'Bermasalah saat insert Log File';
							}
						} else {
							fclose($handle);
							$result['status'] = FALSE;
							$result['message'] = 'Bermasalah saat create file lokal';
						}
					} else {
						$result['status'] = FALSE;
						$result['message'] = 'Seting File Sharing tidak ditemukan';
					}
				} else {
					$result['status'] = TRUE;
					$result['message'] = 'Tidak ada data tindakan';
				}
			} else {
				$result['status'] = FALSE;
				$result['message'] = 'Data Kunjungan tidak ditemukan';
			}
		} else {
			$result['status'] = FALSE;
			$result['message'] = 'Identitas kunjungan kosong';
		}
		return $result;
	}

}

/*
 * proses new order summit
 */
if (!function_exists('createFileToAlatByIdKunjSummit')) {

	function createFileToAlatByIdKunjSummit($idKunj = '', $userid = '') {
		return sendFileToAlatByIdKunjSummit($idKunj, $userid, '1');
	}

}

/*
 * proses update order summit
 */
if (!function_exists('updateFileToAlatByIdKunjSummit')) {

	function updateFileToAlatByIdKunjSummit($idKunj = '', $userid = '') {
		return sendFileToAlatByIdKunjSummit($idKunj, $userid, '3');
	}

}

/*
 * proses batal order summit
 */
if (!function_exists('deleteFileToAlatByIdKunjSummit')) {

	function deleteFileToAlatByIdKunjSummit($idKunj = '', $userid = '') {
		return sendFileToAlatByIdKunjSummit($idKunj, $userid, '4');
	}

}

if (!function_exists('replaceKarakterBaris')) {

	function replaceKarakterBaris($str = '') {
		$str = str_replace("\r","",$str);
		$str = str_replace("\n","",$str);
		return $str;
	}

}

/*
 * create file untuk koneksi alat ke summit
 * $jenisOrder : 
 * 1 new order
 * 3 update order
 * 4 delete order
 */
if (!function_exists('sendFileToAlatByIdKunjSummit')) {

	function sendFileToAlatByIdKunjSummit($idKunj = '', $userid = '', $jenisOrder = '1') {
		$result = array(
			'status' => FALSE,
			'message' => NULL,
			'backup' => NULL
		);
		if (!empty($idKunj)) {
			$ci = & get_instance();
			$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
			$noReg = NULL;
			$dataKunjungan = $ci->reg_penunjang_model->dataKoneksiAlat($idKunj);
			if ($dataKunjungan != NULL) {
				$headerAlatRs = $ci->reg_penunjang_model->namaRs();
				$timeSave = date('YmdHis') . '0000';
				$noRM = !empty($dataKunjungan->NO_RM) ? $dataKunjungan->NO_RM : '';
				$noReg = !empty($dataKunjungan->NO_REG) ? $dataKunjungan->NO_REG : '';
				$namaPasien = !empty($dataKunjungan->NAMA_PASIEN) ? $dataKunjungan->NAMA_PASIEN : '';
				$tanggalLahir = !empty($dataKunjungan->TGL_LAHIR) ? $dataKunjungan->TGL_LAHIR : '00000000';
				$jk = !empty($dataKunjungan->JK) ? $dataKunjungan->JK : 'M';
				$alamat = !empty($dataKunjungan->ALAMAT_RT) ? $dataKunjungan->ALAMAT_RT : '';
				$propinsi = !empty($dataKunjungan->NAMA_PROPINSI) ? $dataKunjungan->NAMA_PROPINSI : '';
				$kota = !empty($dataKunjungan->NAMA_KOTAKAB) ? $dataKunjungan->NAMA_KOTAKAB : '';
				$kecamatan = !empty($dataKunjungan->NAMA_KECAMATAN) ? $dataKunjungan->NAMA_KECAMATAN : '';
				$kelurahan = !empty($dataKunjungan->NAMA_KELURAHAN) ? $dataKunjungan->NAMA_KELURAHAN : '';
				$kodeInstalasiAwal = !empty($dataKunjungan->KODE_INSTALASI_ASAL) ? $dataKunjungan->KODE_INSTALASI_ASAL : '';
				$namaInstalasiAwal = !empty($dataKunjungan->NAMA_INSTALASI_ASAL) ? $dataKunjungan->NAMA_INSTALASI_ASAL : '';
				$kodeDokter = !empty($dataKunjungan->KODE_DOKTER) ? $dataKunjungan->KODE_DOKTER : '';
				$gDepan = '';
				if (!empty($dataKunjungan->GELAR_DEPAN)) {
					$gDepan = $dataKunjungan->GELAR_DEPAN . ' ';
				}
				$gBelakang = '';
				if (!empty($dataKunjungan->GELAR_BELAKANG)) {
					$gBelakang = ' ' . $dataKunjungan->GELAR_BELAKANG;
				}
				$namaDokter = '';
				if (!empty($dataKunjungan->NAMA_DOKTER)) {
					$namaDokter = $gDepan . $dataKunjungan->NAMA_DOKTER . $gBelakang;
				}
				$kodeInstalasiPenunjang = !empty($dataKunjungan->KODE_INSTALASI_PENUNJANG) ? $dataKunjungan->KODE_INSTALASI_PENUNJANG : '';
				$namaInstalasiPenunjang = !empty($dataKunjungan->NAMA_INSTALASI_PENUNJANG) ? $dataKunjungan->NAMA_INSTALASI_PENUNJANG : '';

				/*
				 * Order Summit
				 */
				$dataDetailTindakan2 = $ci->reg_penunjang_model->dataDetailKoneksiAlatByVendor($idKunj, array(VENDOR_SUMMIT), TRUE);
				if ($dataDetailTindakan2 != NULL) {
					$kodeLokasi = $kodeInstalasiAwal;
					$namaLokasi = $namaInstalasiAwal;
					if (empty($kodeLokasi)) {
						$kodeLokasi = $kodeInstalasiPenunjang;
						$namaLokasi = $namaInstalasiPenunjang;
					}
					if (empty($kodeDokter)) {
						$kodeDokter = 'APS';
					}
					$stringFormat = '';
					$stringFormat .= 'MSH|^~\&|HOST|' . $headerAlatRs . '|TDR|Laboratory|||ORM^O01|' . $timeSave . '|||||ER|ER|' . "\n";
					$stringFormat .= 'PID|||' . $noRM . '^^^^PATNUMBER||' . $namaPasien . '^' . $namaPasien . '^^^^^L||' . $tanggalLahir . '|' . $jk . '|||' . $alamat . '^' . $kelurahan . '^' . $kecamatan . '^' . $kota . '^' . $propinsi . '||' . "\n";
					$stringFormat .= 'PV1|||' . $kodeLokasi . '||||' . $kodeDokter . '||||||||||||' . $idKunj . '|' . "\n";

					$sampleIDAsli = '';
					$sampleIDRS = '';
					$i = 1;
					$stringDetail = '';
					foreach ($dataDetailTindakan2 as $row) {
						$kodeTindakan = $row->KODE_PRODUK;
						$isCito = $row->IS_CITO_MICRO;
						$sampleIDAsli = $row->SAMPLE_ID;
						if (!empty($row->SAMPLE_RS)) {
							$sampleIDRS = $row->SAMPLE_RS;
						}
						$typeOrder = 'ORC|NW|';
						if ($row->IS_BATAL == '1') {
							$typeOrder = 'ORC|CA|';
						}
						if ($jenisOrder == '4') {/* delete */
							$typeOrder = 'ORC|CA|';
						}
						$sampleID = $sampleIDAsli;
						$stringDetail .= $typeOrder . $sampleID . '||' . $sampleID . '|||||' . $timeSave . '|' . $kodeInstalasiPenunjang . '^' . $namaInstalasiPenunjang . '||' . $kodeDokter . '|' . $kodeLokasi . '||01||' . "\n";
						$stringDetail .= 'OBR|' . $i . '|||' . $kodeTindakan . '|||' . $timeSave . '||||A||||||||||||||||^^^^^' . $isCito . '|' . "\n";
						$i++;
					}

					$cekFormMikro = $ci->reg_penunjang_model->cekFormDataMikro($idKunj, array(VENDOR_SUMMIT));
					if($cekFormMikro == 1){
						$mikro = $ci->reg_penunjang_model->dataFormMikro($dataKunjungan->ID_WO);
						if($mikro){
							$obxNo = 1;
							$stringDetail .= 'OBX|' . $obxNo++ . '|TX|TGL_PM^Tanggal Permintaan|1|'.replaceKarakterBaris($mikro->TGL_PERMINTAAN).'||||||F||||||||'.$timeSave. "\n";
							$stringDetail .= 'OBX|' . $obxNo++ . '|TX|JNS_SP^Jenis Spesimen|1|'.replaceKarakterBaris($mikro->JENIS_SPESIMEN).'||||||F||||||||'.$timeSave. "\n";
							$stringDetail .= 'OBX|' . $obxNo++ . '|TX|DESC_SP^Deskripsi Sampling|1|'.replaceKarakterBaris($mikro->DESKRIPSI_SAMPLING).'||||||F||||||||'.$timeSave. "\n";
							$stringDetail .= 'OBX|' . $obxNo++ . '|TX|SUHU^Suhu|1|'.replaceKarakterBaris($mikro->SUHU).'||||||F||||||||'.$timeSave. "\n";
							$stringDetail .= 'OBX|' . $obxNo++ . '|TX|DIAG_INF^Diagnosa Infeksi|1|'.replaceKarakterBaris($mikro->DIAGNOSA_INFEKSI).'||||||F||||||||'.$timeSave. "\n";
							$stringDetail .= 'OBX|' . $obxNo++ . '|TX|STS_INOS^Status Inos|1|'.replaceKarakterBaris($mikro->STATUS_INOS).'||||||F||||||||'.$timeSave. "\n";
							$stringDetail .= 'OBX|' . $obxNo++ . '|TX|KET_LAIN^Keterangan Lain|1|'.replaceKarakterBaris($mikro->KETERANGAN_LAIN).'||||||F||||||||'.$timeSave. "\n";
							$stringDetail .= 'OBX|' . $obxNo++ . '|TX|DR_KRM^Dokter Pengirim|1|'.replaceKarakterBaris($mikro->DOKTER_PENGIRIM).'||||||F||||||||'.$timeSave. "\n";

							$antibiotik = $ci->reg_penunjang_model->dataFormMikroAntibiotik($mikro->ID_FORM_MIKRO);
							if(!empty($antibiotik)){
								$antiNo = 1;
								foreach ($antibiotik as $key => $anti) {
									$stringDetail .= 'OBX|' . $obxNo++ . '|TX|ATB'.$antiNo.'^Antibiotik|1|'.replaceKarakterBaris($anti->ANTIBIOTIK).'||||||F||||||||'.$timeSave. "\n";
									$stringDetail .= 'OBX|' . $obxNo++ . '|TX|TGL_ATB'.$antiNo.'^Tanggal|1|'.replaceKarakterBaris($anti->TGL_PERMINTAAN).'||||||F||||||||'.$timeSave. "\n";
									$stringDetail .= 'OBX|' . $obxNo++ . '|TX|DOS'.$antiNo.'^Dosis|1|'.replaceKarakterBaris($anti->DOSIS).'||||||F||||||||'.$timeSave. "\n";
									$stringDetail .= 'OBX|' . $obxNo++ . '|TX|ROUS'.$antiNo.'^RoutebySystem|1|'.replaceKarakterBaris($anti->ROUTE_SYSTEM).'||||||F||||||||'.$timeSave. "\n";
									$stringDetail .= 'OBX|' . $obxNo++ . '|TX|ROUP'.$antiNo.'^RoutePemberian|1|'.replaceKarakterBaris($anti->ROUTE).'||||||F||||||||'.$timeSave. "\n";

									$antiNo++;
								}
							}

							$alatmedis = $ci->reg_penunjang_model->dataFormMikroAlatMedis($mikro->ID_FORM_MIKRO);
							if(!empty($alatmedis)){
								$altNo = 1;
								foreach ($alatmedis as $key => $alt) {
									$stringDetail .= 'OBX|' . $obxNo++ . '|TX|ALT'.$altNo.'^Alat Medis|1|'.replaceKarakterBaris($alt->ALAT).'||||||F||||||||'.$timeSave. "\n";
									$stringDetail .= 'OBX|' . $obxNo++ . '|TX|ALT_LAIN'.$altNo.'^Alat Medis Lain|1|'.replaceKarakterBaris($alt->ALAT_MEDIS_LAIN).'||||||F||||||||'.$timeSave. "\n";
									$stringDetail .= 'OBX|' . $obxNo++ . '|TX|TGL_ALT'.$altNo.'^Tanggal Penggunaan Alat|1|'.replaceKarakterBaris($alt->TGL_PERMINTAAN).'||||||F||||||||'.$timeSave. "\n";

									$altNo++;
								}
							}
						}
					}

					$stringFormat .= $stringDetail;

					$arrSample = explode('A', $sampleIDAsli);
					$prefex = 'new';
					if ($jenisOrder == '3') {
						$prefex = 'rep';
					} else if ($jenisOrder == '4') {
						$prefex = 'del';
					}
					$fileName = $prefex . $arrSample[0] . '.hl7';

					$setting = $ci->reg_penunjang_model->getFileSharing('kirim_order_micro');
					if ($setting != NULL) {
						$ip = $setting->IP_FTP;
						$user = $setting->USER_FTP;
						$pass = $setting->PASS_FTP;
						$port = $setting->PORT_FTP;
						$dir_ftp = $setting->DIR_FTP;
						$dir_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/' . $fileName;
						$path_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/';
						//create directory jika belum ada
						if (!file_exists('tmp/document_lis/' . $setting->DIR_LOKAL . '')) {
							mkdir('tmp/document_lis/' . $setting->DIR_LOKAL . '', 0777, true);
						}
						//write file lokal
						$handle = fopen($dir_local, 'w');
						if (fwrite($handle, $stringFormat)) {
							chmod($dir_local, 0777);
							fclose($handle);
							//insert log FILE
							$dataLog = array(
								'TFSLIS_NAMA_FILE' => $fileName,
								'TFSLIS_JENIS' => $jenisOrder,
								'TFSLIS_STATUS' => '2',
								'TFSLIS_LOKASI_FILE' => $path_local,
								'TFSLIS_USERUPDATE' => $userid,
								'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
								'TFSLIS_NOREG' => $noReg,
								'TFSLIS_NOMR' => $noRM,
								'TFSLIS_KETERANGAN' => '',
								'MST_VENDOR_APP_MVA_KODE' => VENDOR_SUMMIT
							);
							$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendor($dataLog);
							if ($resutlLog['status'] == TRUE) {
								//copy to ftp
								$sendFTP = sendToFTP($ip, $user, $pass, $port, $dir_ftp, $fileName, $dir_local);
								if ($sendFTP['status'] == TRUE) {
									$result['status'] = TRUE;
									$result['messageSummit'] = $sendFTP['message'];
									//update status terkirim
									$dataLog = array(
										'TFSLIS_JENIS' => $jenisOrder,
										'TFSLIS_STATUS' => '1',
										'TFSLIS_USERUPDATE' => $userid,
										'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
										'MST_VENDOR_APP_MVA_KODE' => VENDOR_SUMMIT
									);
									$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendor($dataLog);
									$ci->reg_penunjang_model->updateTglKirimPenunjang($idKunj);
									$result['backup'] = backupLocalFileLISByVendor('backup_order_micro', $fileName, $dir_local, $dataLog);
								} else {
									$result['status'] = FALSE;
									$result['message'] = $sendFTP['message'];
								}
							} else {
								$result['status'] = FALSE;
								$result['message'] = 'Bermasalah saat insert Log File';
							}
						} else {
							fclose($handle);
							$result['status'] = FALSE;
							$result['message'] = 'Bermasalah saat create file lokal';
						}
					} else {
						$result['status'] = FALSE;
						$result['message'] = 'Seting File Sharing tidak ditemukan';
					}
				} else {
					$result['status'] = TRUE;
					$result['message'] = 'Tidak ada data tindakan';
				}
			} else {
				$result['status'] = FALSE;
				$result['message'] = 'Data Kunjungan tidak ditemukan';
			}
		} else {
			$result['status'] = FALSE;
			$result['message'] = 'Identitas kunjungan kosong';
		}
		return $result;
	}

}

/*
 * back up file LIS
 */
if (!function_exists('backupLocalFileLISByVendor')) {

	function backupLocalFileLISByVendor($function_name, $file_name, $local_file, $dataLog = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
		$response = array(
			'status' => FALSE,
			'message' => NULL
		);
		$setting = $ci->reg_penunjang_model->getFileSharing($function_name);
		if ($setting != NULL) {
			$ip = $setting->IP_FTP;
			$user = $setting->USER_FTP;
			$pass = $setting->PASS_FTP;
			$port = $setting->PORT_FTP;
			$dir_ftp = $setting->DIR_FTP;
			$add_dir = date("Ymd");
			if ($function_name == 'backup_order_lis' || $function_name == 'backup_order_micro') {
				$add_dir = date("Ymd");
			} else if ($function_name == 'backup_pasien_lis' || $function_name == 'backup_pasien_micro') {
				$add_dir = date("Ym");
			}
			$dir_ftp = $dir_ftp . '/' . $add_dir;
			$sendFTP = sendToFTP($ip, $user, $pass, $port, $dir_ftp, $file_name, $local_file, TRUE, TRUE);
			if ($sendFTP['status'] == TRUE) {
				$response['status'] = TRUE;
				$response['message'] = $sendFTP['message'];
				/*
				 * update file backup
				 */
				if (!empty($dataLog)) {
					$locationBackUp = $ip . '/' . $dir_ftp;
					$dataLog['TFSLIS_LOKASI_FILE'] = $locationBackUp;
					$dataLog['TFSLIS_NAMA_FILE'] = $file_name;
					if ($dataLog['TFSLIS_JENIS'] == '1' || $dataLog['TFSLIS_JENIS'] == '3' || $dataLog['TFSLIS_JENIS'] == '4' || $dataLog['TFSLIS_JENIS'] == '6') {
						$ci->reg_penunjang_model->logFileSharingByVendor($dataLog);
					} else if ($dataLog['TFSLIS_JENIS'] == '5') {
						$ci->reg_penunjang_model->logFileSharingByFileNameByVendor($dataLog);
					}
				}
			} else {
				$response['status'] = FALSE;
				$response['message'] = $sendFTP['message'];
			}
		}
		return $response;
	}

}

/*
 * back up file LIS by Modality
 */
if (!function_exists('backupLocalFileLISByVendorByAlat')) {

	function backupLocalFileLISByVendorByAlat($function_name, $file_name, $local_file, $dataLog = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
		$response = array(
			'status' => FALSE,
			'message' => NULL
		);
		$setting = $ci->reg_penunjang_model->getFileSharing($function_name);
		if ($setting != NULL) {
			$ip = $setting->IP_FTP;
			$user = $setting->USER_FTP;
			$pass = $setting->PASS_FTP;
			$port = $setting->PORT_FTP;
			$dir_ftp = $setting->DIR_FTP;
			$add_dir = date("Ymd");
			if ($function_name == 'backup_order_lis' || $function_name == 'backup_order_micro' || $function_name == 'backup_order_radiologi') {
				$add_dir = date("Ymd");
			} else if ($function_name == 'backup_pasien_lis' || $function_name == 'backup_pasien_micro') {
				$add_dir = date("Ym");
			}
			$dir_ftp = $dir_ftp . '/' . $add_dir;
			$sendFTP = sendToFTP($ip, $user, $pass, $port, $dir_ftp, $file_name, $local_file, TRUE, TRUE);
			if ($sendFTP['status'] == TRUE) {
				$response['status'] = TRUE;
				$response['message'] = $sendFTP['message'];
				/*
				 * update file backup
				 */
				if (!empty($dataLog)) {
					$locationBackUp = $ip . '/' . $dir_ftp;
					$dataLog['TFSLIS_LOKASI_FILE'] = $locationBackUp;
					$dataLog['TFSLIS_NAMA_FILE'] = $file_name;
					if ($dataLog['TFSLIS_JENIS'] == '1' || $dataLog['TFSLIS_JENIS'] == '3' || $dataLog['TFSLIS_JENIS'] == '4' || $dataLog['TFSLIS_JENIS'] == '6') {
						$ci->reg_penunjang_model->logFileSharingByVendorByAlat($dataLog);
					} else if ($dataLog['TFSLIS_JENIS'] == '5') {
						$ci->reg_penunjang_model->logFileSharingByFileNameByVendor($dataLog);
					}
				}
			} else {
				$response['status'] = FALSE;
				$response['message'] = $sendFTP['message'];
			}
		}
		return $response;
	}

}

/*
 * proses update data pasien lab penunjang
 */
if (!function_exists('updateDataPasienLabPenunjangRoche')) {

	function updateDataPasienLabPenunjangRoche($noRm = '', $userId = '') {
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
		$result = array(
			'status' => FALSE,
			'message' => NULL
		);
		if (!empty($noRm)) {
			if ($ci->reg_penunjang_model->isKunjunganLabPenunjangByNoRm($noRm) == TRUE) {
				$dataUpdate = $ci->reg_penunjang_model->dataPasienByNoRm($noRm);
				if ($dataUpdate != NULL) {
					$noRM = !empty($dataUpdate->NO_RM) ? $dataUpdate->NO_RM : '';
					$namaPasien = !empty($dataUpdate->NAMA_PASIEN) ? $dataUpdate->NAMA_PASIEN : '';
					$tanggalLahir = !empty($dataUpdate->TGL_LAHIR) ? $dataUpdate->TGL_LAHIR : '00000000';
					$jk = !empty($dataUpdate->JK) ? $dataUpdate->JK : 'M';
					$alamat = !empty($dataUpdate->ALAMAT_RT) ? $dataUpdate->ALAMAT_RT : '';
					$propinsi = !empty($dataUpdate->NAMA_PROPINSI) ? $dataUpdate->NAMA_PROPINSI : '';
					$kota = !empty($dataUpdate->NAMA_KOTAKAB) ? $dataUpdate->NAMA_KOTAKAB : '';
					$kecamatan = !empty($dataUpdate->NAMA_KECAMATAN) ? $dataUpdate->NAMA_KECAMATAN : '';
					$kelurahan = !empty($dataUpdate->NAMA_KELURAHAN) ? $dataUpdate->NAMA_KELURAHAN : '';
					$headerAlatRs = $ci->reg_penunjang_model->namaRs();
					$timeSave = date('YmdHis') . '0000';
					$stringFormat = '';
					$stringFormat .= 'MSH|^~\&|SIMETRIS|' . $headerAlatRs . '|CIT5K|Laboratory|||ADT^A08|' . $timeSave . '|||1||ER||ER|' . "\n";
					$stringFormat .= 'PID|||' . $noRM . '||' . $namaPasien . '^' . $namaPasien . '||' . $tanggalLahir . '|' . $jk . '|||' . $alamat . '^' . $kelurahan . '^' . $kecamatan . '^' . $kota . '^' . $propinsi . '|' . "\n";
					$stringFormat .= 'IN1||||' . "\n";

					$fileName = "updatePatient" . date('Ymd') . $noRM . '.pat';

					$setting = $ci->reg_penunjang_model->getFileSharing('kirim_order_lis');
					if ($setting != NULL) {
						$ip = $setting->IP_FTP;
						$user = $setting->USER_FTP;
						$pass = $setting->PASS_FTP;
						$port = $setting->PORT_FTP;
						$dir_ftp = $setting->DIR_FTP;
						$dir_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/' . $fileName;
						$path_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/';
						//create directory jika belum ada
						if (!file_exists('tmp/document_lis/' . $setting->DIR_LOKAL . '')) {
							mkdir('tmp/document_lis/' . $setting->DIR_LOKAL . '', 0777, true);
						}
						//write file lokal
						$handle = fopen($dir_local, 'w');
						if (fwrite($handle, $stringFormat)) {
							chmod($dir_local, 0777);
							fclose($handle);
							//insert log FILE
							$dataLog = array(
								'TFSLIS_NAMA_FILE' => $fileName,
								'TFSLIS_JENIS' => '5',
								'TFSLIS_STATUS' => '2',
								'TFSLIS_LOKASI_FILE' => $path_local,
								'TFSLIS_USERUPDATE' => $userId,
								'TRANS_KUNJ_PASIEN_TKPAS_ID' => NULL,
								'TFSLIS_NOREG' => NULL,
								'TFSLIS_NOMR' => $noRM,
								'TFSLIS_KETERANGAN' => '',
								'MST_VENDOR_APP_MVA_KODE' => VENDOR_ROCHE
							);
							$resutlLog = $ci->reg_penunjang_model->logFileSharingByFileNameByVendor($dataLog);
							if ($resutlLog['status'] == TRUE) {
								//copy to ftp 
								$sendFTP = sendToFTP($ip, $user, $pass, $port, $dir_ftp, $fileName, $dir_local);
								if ($sendFTP['status'] == TRUE) {
									$result['status'] = TRUE;
									$result['message'] = $sendFTP['message'];
									//update status terkirim
									$dataLog = array(
										'TFSLIS_NAMA_FILE' => $fileName,
										'TFSLIS_JENIS' => '5',
										'TFSLIS_STATUS' => '1',
										'TFSLIS_USERUPDATE' => $userId,
										'TRANS_KUNJ_PASIEN_TKPAS_ID' => NULL,
										'MST_VENDOR_APP_MVA_KODE' => VENDOR_ROCHE
									);
									$resutlLog = $ci->reg_penunjang_model->logFileSharingByFileNameByVendor($dataLog);
									$result['backup'] = backupLocalFileLISByVendor('backup_pasien_lis', $fileName, $dir_local, $dataLog);
								} else {
									$result['status'] = FALSE;
									$result['message'] = $sendFTP['message'];
								}
							} else {
								$result['status'] = FALSE;
								$result['message'] = 'Bermasalah saat insert Log File';
							}
						} else {
							fclose($handle);
							$result['status'] = FALSE;
							$result['message'] = 'Bermasalah saat create file lokal';
						}
					} else {
						$result['status'] = FALSE;
						$result['message'] = 'Seting File Sharing tidak ditemukan';
					}
				} else {
					$result['status'] = FALSE;
					$result['message'] = 'Data Mutasi tidak ditemukan';
				}
			} else {
				$result['status'] = TRUE;
				$result['message'] = 'Tidak ada kunjungan Lab Penunjang';
			}
		} else {
			$result['status'] = FALSE;
			$result['message'] = 'Identitas kunjungan kosong';
		}
		return $result;
	}

}

/*
 * proses update ruang rawat lab
 */
if (!function_exists('updateRuangRawatLabPenunjangRoche')) {

	function updateRuangRawatLabPenunjangRoche($idKunj = '', $userId = '') {
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
		$result = array(
			'status' => FALSE,
			'message' => NULL
		);
		if (!empty($idKunj)) {
			if ($ci->reg_penunjang_model->isDiRujukanLabPenunjang($idKunj) == TRUE) {
				$dataMutasi = $ci->reg_penunjang_model->dataMutasiRuangRawatTerakhirByIdKunj($idKunj);
				if ($dataMutasi != NULL) {
					$noRM = !empty($dataMutasi->NO_RM) ? $dataMutasi->NO_RM : '';
					$noRegAsal = !empty($dataMutasi->NO_REG_ASAL) ? $dataMutasi->NO_REG_ASAL : '';
					$namaPasien = !empty($dataMutasi->NAMA_PASIEN) ? $dataMutasi->NAMA_PASIEN : '';
					$tanggalLahir = !empty($dataMutasi->TGL_LAHIR) ? $dataMutasi->TGL_LAHIR : '00000000';
					$jk = !empty($dataMutasi->JK) ? $dataMutasi->JK : 'M';
					$kodeInstalasiAwal = !empty($dataMutasi->KODE_RUANG) ? $dataMutasi->KODE_RUANG : '';
					$namaInstalasiAwal = !empty($dataMutasi->NAMA_RUANG) ? $dataMutasi->NAMA_RUANG : '';
					$kodeDokter = !empty($dataMutasi->KODE_DOKTER) ? $dataMutasi->KODE_DOKTER : '';
					$gDepan = '';
					if (!empty($dataMutasi->GELAR_DEPAN)) {
						$gDepan = $dataMutasi->GELAR_DEPAN . ' ';
					}
					$gBelakang = '';
					if (!empty($dataMutasi->GELAR_BELAKANG)) {
						$gBelakang = ' ' . $dataMutasi->GELAR_BELAKANG;
					}
					$namaDokter = '';
					if (!empty($dataMutasi->NAMA_DOKTER)) {
						$namaDokter = $gDepan . $dataMutasi->NAMA_DOKTER . $gBelakang;
					}
					$headerAlatRs = $ci->reg_penunjang_model->namaRs();
					$timeSave = date('YmdHis') . '0000';
					$stringFormat = '';
					$stringFormat .= 'MSH|^~\&|SIMETRIS|' . $headerAlatRs . '|CIT5K|Laboratory|||ADT^A02|' . $timeSave . '||||ER||ER|' . "\n";
					$stringFormat .= 'PID|||' . $noRM . '||' . $namaPasien . '^' . $namaPasien . '||' . $tanggalLahir . '|' . $jk . '|' . "\n";
					$stringFormat .= 'PV1|||' . $kodeInstalasiAwal . '^^^' . $namaInstalasiAwal . '||||' . $kodeDokter . '^' . $namaDokter . '|||||||||||||' . "\n";

					$fileName = "transferPatient" . date('Ymd') . $noRM . '.txt';

					$setting = $ci->reg_penunjang_model->getFileSharing('kirim_order_lis');
					if ($setting != NULL) {
						$ip = $setting->IP_FTP;
						$user = $setting->USER_FTP;
						$pass = $setting->PASS_FTP;
						$port = $setting->PORT_FTP;
						$dir_ftp = $setting->DIR_FTP;
						$dir_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/' . $fileName;
						$path_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/';
						//create directory jika belum ada
						if (!file_exists('tmp/document_lis/' . $setting->DIR_LOKAL . '')) {
							mkdir('tmp/document_lis/' . $setting->DIR_LOKAL . '', 0777, true);
						}
						//write file lokal
						$handle = fopen($dir_local, 'w');
						if (fwrite($handle, $stringFormat)) {
							chmod($dir_local, 0777);
							fclose($handle);
							//insert log FILE
							$dataLog = array(
								'TFSLIS_NAMA_FILE' => $fileName,
								'TFSLIS_JENIS' => '6',
								'TFSLIS_STATUS' => '2',
								'TFSLIS_LOKASI_FILE' => $path_local,
								'TFSLIS_USERUPDATE' => $userId,
								'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
								'TFSLIS_NOREG' => $noRegAsal,
								'TFSLIS_NOMR' => $noRM,
								'TFSLIS_KETERANGAN' => '',
								'MST_VENDOR_APP_MVA_KODE' => VENDOR_ROCHE
							);
							$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendor($dataLog);
							if ($resutlLog['status'] == TRUE) {
								//copy to ftp 
								$sendFTP = sendToFTP($ip, $user, $pass, $port, $dir_ftp, $fileName, $dir_local);
								if ($sendFTP['status'] == TRUE) {
									$result['status'] = TRUE;
									$result['message'] = $sendFTP['message'];
									//update status terkirim
									$dataLog = array(
										'TFSLIS_JENIS' => '6',
										'TFSLIS_STATUS' => '1',
										'TFSLIS_USERUPDATE' => $userId,
										'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
										'MST_VENDOR_APP_MVA_KODE' => VENDOR_ROCHE
									);
									$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendor($dataLog);
									$result['backup'] = backupLocalFileLISByVendor('backup_pasien_lis', $fileName, $dir_local, $dataLog);
								} else {
									$result['status'] = FALSE;
									$result['message'] = $sendFTP['message'];
								}
							} else {
								$result['status'] = FALSE;
								$result['message'] = 'Bermasalah saat insert Log File';
							}
						} else {
							fclose($handle);
							$result['status'] = FALSE;
							$result['message'] = 'Bermasalah saat create file lokal';
						}
					} else {
						$result['status'] = FALSE;
						$result['message'] = 'Seting File Sharing tidak ditemukan';
					}
				} else {
					$result['status'] = FALSE;
					$result['message'] = 'Data Mutasi tidak ditemukan';
				}
			} else {
				$result['status'] = TRUE;
				$result['message'] = 'Tidak ada kunjungan Lab Penunjang';
			}
		} else {
			$result['status'] = FALSE;
			$result['message'] = 'Identitas kunjungan kosong';
		}
		return $result;
	}

}

/*
 * kirim order radiologi by modality
 */
if (!function_exists('sendFileToAlatByIdKunjRadiologiModalityLama')) {

	function sendFileToAlatByIdKunjRadiologiModalityLama($idKunj, $userid, $jenisOrder, $alatModality, $cekDouble = TRUE) {
		$result = array(
			'status' => FALSE,
			'message' => NULL,
			'backup' => NULL
		);
		if ($alatModality == 'null') {
			$alatModality = '';
		}
		if (!empty($idKunj)) {
			$ci = & get_instance();
			$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
			$noReg = NULL;
			$dataKunjungan = $ci->reg_penunjang_model->dataKoneksiAlat($idKunj);
			if ($dataKunjungan != NULL) {
				$headerAlatRs = $ci->reg_penunjang_model->namaRs();
				$noRM = !empty($dataKunjungan->NO_RM) ? $dataKunjungan->NO_RM : '';
				$noReg = !empty($dataKunjungan->NO_REG) ? $dataKunjungan->NO_REG : '';
				$namaPasien = !empty($dataKunjungan->NAMA_PASIEN) ? $dataKunjungan->NAMA_PASIEN : '';
				$tanggalLahir = !empty($dataKunjungan->TGL_LAHIR) ? $dataKunjungan->TGL_LAHIR : '00000000';
				$jk = !empty($dataKunjungan->JK) ? $dataKunjungan->JK : 'M';
				$alamat = !empty($dataKunjungan->ALAMAT_RT) ? $dataKunjungan->ALAMAT_RT : '';
				$propinsi = !empty($dataKunjungan->NAMA_PROPINSI) ? $dataKunjungan->NAMA_PROPINSI : '';
				$kota = !empty($dataKunjungan->NAMA_KOTAKAB) ? $dataKunjungan->NAMA_KOTAKAB : '';
				$kecamatan = !empty($dataKunjungan->NAMA_KECAMATAN) ? $dataKunjungan->NAMA_KECAMATAN : '';
				$kelurahan = !empty($dataKunjungan->NAMA_KELURAHAN) ? $dataKunjungan->NAMA_KELURAHAN : '';
				$kodeInstalasiAwal = !empty($dataKunjungan->KODE_INSTALASI_ASAL) ? $dataKunjungan->KODE_INSTALASI_ASAL : '';
				$namaInstalasiAwal = !empty($dataKunjungan->NAMA_INSTALASI_ASAL) ? $dataKunjungan->NAMA_INSTALASI_ASAL : '';
				$kodeDokter = !empty($dataKunjungan->KODE_DOKTER) ? $dataKunjungan->KODE_DOKTER : '';
				$gDepan = '';
				if (!empty($dataKunjungan->GELAR_DEPAN)) {
					$gDepan = $dataKunjungan->GELAR_DEPAN . ' ';
				}
				$gBelakang = '';
				if (!empty($dataKunjungan->GELAR_BELAKANG)) {
					$gBelakang = ' ' . $dataKunjungan->GELAR_BELAKANG;
				}
				$namaDokter = '';
				if (!empty($dataKunjungan->NAMA_DOKTER)) {
					$namaDokter = $gDepan . $dataKunjungan->NAMA_DOKTER . $gBelakang;
				}
				$kodeInstalasiPenunjang = !empty($dataKunjungan->KODE_INSTALASI_PENUNJANG) ? $dataKunjungan->KODE_INSTALASI_PENUNJANG : '';
				$namaInstalasiPenunjang = !empty($dataKunjungan->NAMA_INSTALASI_PENUNJANG) ? $dataKunjungan->NAMA_INSTALASI_PENUNJANG : '';
				$sampleOrder = $dataKunjungan->SAMPLE_ID;

				$kodeLokasi = $kodeInstalasiAwal;
				$namaLokasi = $namaInstalasiAwal;
				if (empty($kodeLokasi)) {
					$kodeLokasi = $kodeInstalasiPenunjang;
					$namaLokasi = $namaInstalasiPenunjang;
				}
				$timeSave = date('YmdHis');
				/*
				 * 
				 */
				$dataDetailTindakan = $ci->reg_penunjang_model->dataDetailKoneksiAlatRadiologiBYModality($idKunj, $alatModality);
				if (empty($dataDetailTindakan)) {
					/*
					 * jika tidak ada data tindakan by modality
					 * maka itu berarti data tindakan dibatalkan
					 * ambil data dibatalkan 
					 * dan ganti proses menjadi batal order
					 */
					$dataDetailTindakan = $ci->reg_penunjang_model->dataDetailKoneksiAlatRadiologiBYModality($idKunj, $alatModality, TRUE);
					$jenisOrder = '4';
				}
				if ($dataDetailTindakan != NULL) {
					$patientRefSeq = '';
					if ($alatModality == 'US') {
						$patientRefSeq = $noRM;
					}

					$stringFormat = '';
					$stringFormat .= 'MSH|^~\&|SIMETRIS|' . $headerAlatRs . '|PACS|RADIOLOGY|' . $timeSave . '||ORM^O01|' . $timeSave . '-' . $sampleOrder . '|P|2.3|||||' . "\r"; //oke
					$stringFormat .= 'PID|' . $patientRefSeq . '||' . $noRM . '||' . $namaPasien . '||' . $tanggalLahir . '|' . $jk . '|||' . $alamat . '^' . $kelurahan . '^' . $kecamatan . '^' . $kota . '^' . $propinsi . '||' . "\r"; //oke
					$stringFormat .= 'PV1|||' . $kodeLokasi . '^' . $namaLokasi . '||||' . $kodeDokter . '^' . $namaDokter . '||||||||||||' . $noReg . '|' . "\r"; //oke

					$typeOrder = 'XO';
					$statusOrder = 'SC';
					$prefex = 'new-';
					if ($jenisOrder == '3') {
						$typeOrder = 'XO';
						$statusOrder = 'SC';
						$prefex = 'rep-';
					} else if ($jenisOrder == '4') {
						$prefex = 'del-';
						$typeOrder = 'CA';
						$statusOrder = '';
					}

					$i = 1;
					foreach ($dataDetailTindakan as $row) {
						$kodeProduk = $row->KODE_PRODUK;
//                        $namaProduk = $row->NAMA_PRODUK;
//                        if ($alatModality == 'CT') {
//                            $namaProduk = 'BRAIN';
//                        } else if ($alatModality == 'MG') {
//                            $namaProduk = '';
//                        }
						$namaProduk = '';
						if ($alatModality == 'CR' || $alatModality == 'DX') {
							if(!empty($row->NAMA_PRODUK_LABEL)){
								$namaProduk = $row->NAMA_PRODUK_LABEL;
							}else{
								$namaProduk = $row->NAMA_PRODUK;
							}
						}
//                        $listOrder = $row->NAMA_ORDER;
//                        $kodeRis = $row->KODE_PRODUK_RIS;
//                        $namaRis = $row->NAMA_PRODUK_RIS;
//                        $listOrderRis = $row->NAMA_ORDER_RIS;
						$modality = $row->MODALITY;
						$sampleID = $row->SAMPLE_ID . '.' . $modality;
						$reqProcSeq = '';
						if ($alatModality == 'US') {
							$reqProcSeq = $i;
						}
						// $reqProcSeq = $i;

						$stringFormat .= 'ORC|' . $typeOrder . '|' . $sampleID . '|||' . $statusOrder . '||' . $timeSave . '.0000||' . $timeSave . '|' . $kodeInstalasiPenunjang . '^' . $namaInstalasiPenunjang . '||' . $kodeDokter . '^' . $namaDokter . '|' . $kodeLokasi . '^' . $namaLokasi . '||||' . "\r";
//                        $stringFormat .= 'OBR|' . $i . '|' . $sampleID . '||' . $kodeProduk . '^' . $namaProduk . '^' . $namaProduk . '^' . $kodeProduk . '^' . $namaProduk . '^' . $namaProduk . '||' . $timeSave . '||||||||||' . $kodeDokter . '^' . $namaDokter . '||' . $sampleID . '|' . $sampleID . '|' . $sampleID . '||||' . $modality . '||||' . "\r";
						$stringFormat .= 'OBR|' . $reqProcSeq . '|||' . $kodeProduk . '^' . $namaProduk . '^' . $namaProduk . '^' . $kodeProduk . '^' . $namaProduk . '^' . $namaProduk . '||' . $timeSave . '||||||||||' . $kodeDokter . '^' . $namaDokter . '||' . $sampleID . '|' . $sampleID . '|' . $sampleID . '||||' . $modality . '||||' . "\r";

						$i++;
					}
					if ($alatModality == 'CR') {
						//$studyId = $noReg . '.' . $alatModality;
						//$stringFormat .= 'ZDS|' . $studyId . '^100^Application^DICOM';
					}
					if ($alatModality == 'US') {
						$studyId = '1.2.3404015.' . $kodeInstalasiPenunjang . '.' . $idKunj . '002' . $timeSave . '.' . rand(10, 10000);
						$stringFormat .= 'ZDS|' . $studyId . '^100^Application^DICOM';
					}

					$fileName = $prefex . $sampleOrder . '-' . $alatModality . '.hl7';

					$setting = $ci->reg_penunjang_model->getFileSharing('order_radiologi');
					if ($setting != NULL) {
						$ip = $setting->IP_FTP;
						$user = $setting->USER_FTP;
						$pass = $setting->PASS_FTP;
						$port = $setting->PORT_FTP;
						$dir_ftp = $setting->DIR_FTP;
						$dir_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/' . $fileName;
						$path_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/';
						//create directory jika belum ada
						if (!file_exists('tmp/document_lis/' . $setting->DIR_LOKAL . '')) {
							mkdir('tmp/document_lis/' . $setting->DIR_LOKAL . '', 0777, true);
						}
						//write file lokal
						$handle = fopen($dir_local, 'w');
						if (fwrite($handle, $stringFormat)) {
							chmod($dir_local, 0777);
							fclose($handle);
							//insert log FILE
							$dataLog = array(
								'TFSLIS_NAMA_FILE' => $fileName,
								'TFSLIS_JENIS' => $jenisOrder,
								'TFSLIS_STATUS' => '2',
								'TFSLIS_LOKASI_FILE' => $path_local,
								'TFSLIS_USERUPDATE' => $userid,
								'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
								'TFSLIS_NOREG' => $noReg,
								'TFSLIS_NOMR' => $noRM,
								'TFSLIS_KETERANGAN' => '',
								'MST_VENDOR_APP_MVA_KODE' => VENDOR_PACS,
								'MST_MODAL_RIS_MMRIS_KODE' => $alatModality
							);
							$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendorByAlat($dataLog);
							if ($resutlLog['status'] == TRUE) {
								/*
								 * cek double data pasien
								 */
								$noRm = '';
								$namaPasien = '';
								$dataPasien = $ci->reg_penunjang_model->dataPasienByKunjugan($idKunj);
								if (!empty($dataPasien)) {
									$noRm = $dataPasien->NO_RM;
									$namaPasien = $dataPasien->NAMA_PASIEN;
								}
								$ciPacs = & get_instance();
								$ciPacs->load->model('pelayanan_penunjang/sinkron_dcm4chee_model');
								$isDoublePasien = $ciPacs->sinkron_dcm4chee_model->isDoublePatient($noRm);
								if ($isDoublePasien == TRUE && $cekDouble == TRUE) {
									/*
									 * update data pasien ke temporary
									 */
									$ciPacs->sinkron_dcm4chee_model->setTempDataPasien($noRm, $namaPasien);
								}
								/*
								 * start proses kirim order
								 */
								$via = 'FTP'; //FTP - CMD
								if ($via == 'FTP') {
									//copy to ftp
									$sendFTP = sendToFTP($ip, $user, $pass, $port, $dir_ftp, $fileName, $dir_local);
									if ($sendFTP['status'] == TRUE) {
										$result['status'] = TRUE;
										$result['message'] = $sendFTP['message'];
										//update status terkirim
										$triger = trigerSendOrder($fileName);
										if ($triger['status'] == TRUE) {
											//mengambil 999 karakter terakhir dari report
											$strReportTriger = str_replace("'", "", $triger['report']);
											$startKet = (strlen($strReportTriger) - 999);
											if ($startKet < 0) {
												$startKet = 0;
											}
											$keteranganTriger = substr($strReportTriger, $startKet, 999);
											$dataLog = array(
												'TFSLIS_JENIS' => $jenisOrder,
												'TFSLIS_STATUS' => '1',
												'TFSLIS_USERUPDATE' => $userid,
												'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
												'MST_VENDOR_APP_MVA_KODE' => VENDOR_PACS,
												'MST_MODAL_RIS_MMRIS_KODE' => $alatModality,
												'TFSLIS_KETERANGAN' => $keteranganTriger
											);
											$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendorByAlat($dataLog);
											$ci->reg_penunjang_model->updateTglKirimPenunjang($idKunj);
											// try{
											// 	/*kirim ke server demo synapse*/
											// 	//sendHl7('10.100.254.148', '2121', $dir_local);
											// } catch (Exception $exc) {
											// }
											// try{
											// 	/*kirim ke server demo ge*/
											// 	//$result['ge'] = sendHl7('192.168.23.234', '6002', $dir_local);
											// } catch (Exception $exc) {
											// }
											try{
												/*kirim ke server pacs baru*/
												$cmd = '';
												$result['pacsrss'] = sendHl7('10.100.254.62', '2575', $dir_local, $cmd);
											} catch (Exception $exc) {
											}
											$result['backup'] = backupLocalFileLISByVendorByAlat('backup_order_radiologi', $fileName, $dir_local, $dataLog);
										} else {
											$result['status'] = FALSE;
											$result['message'] = $triger['message'];
										}
									} else {
										$result['status'] = FALSE;
										$result['message'] = $sendFTP['message'];
									}																	
								} else {
									//send hl7snd
									//$path_hl7snd = 'D:\dcm4chee\dcm4che-3.3.7\bin\hl7snd -c 10.100.253.60:2575';
//                                    $path_hl7snd = '\home\dcm4che-3.3.7\bin\hl7snd -c 10.100.253.60:2575';
									//$path_hl7snd = '\var\www\html\plugins\dcm4che-3.3.7\bin\hl7snd -c 10.100.254.44:2575';
									$path_hl7snd = '\var\www\html\plugins\dcm4che-3.3.7\bin\hl7snd -c 10.100.254.144:2121';
									$cmd = '';
									if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
										$rootApp = str_replace('application\helpers', '', dirname(__FILE__));
										$cmd = $path_hl7snd . ' ' . $rootApp . '' . str_replace('/', '\\', $dir_local);
									} else {
										$rootApp = str_replace('application/helpers', '', dirname(__FILE__));
										$cmd = str_replace('\\', '/', $path_hl7snd) . ' ' . $rootApp . '' . $dir_local;
									}
//                                    $c = shell_exec($cmd . ' 2>&1');
									$c = shell_exec($cmd);
									if (!$c) {
										$result['status'] = FALSE;
										$result['message'] = 'Gagal kirim server hl7' . $cmd . '- ' . $c;
									} else {
										$result['status'] = TRUE;
										$result['message'] = 'Berhasil kirim hl7' . $cmd . '- ' . $c;
										//update status terkirim
										$dataLog = array(
											'TFSLIS_JENIS' => $jenisOrder,
											'TFSLIS_STATUS' => '1',
											'TFSLIS_USERUPDATE' => $userid,
											'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
											'MST_VENDOR_APP_MVA_KODE' => VENDOR_PACS,
											'MST_MODAL_RIS_MMRIS_KODE' => $alatModality
										);
										$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendorByAlat($dataLog);
										$ci->reg_penunjang_model->updateTglKirimPenunjang($idKunj);
										$result['backup'] = backupLocalFileLISByVendorByAlat('backup_order_radiologi', $fileName, $dir_local, $dataLog);
									}
								}
								/*
								 * end proses kirim order
								 */

								/*
								 * kembalikan data pasien temp
								 */
								if ($isDoublePasien == TRUE && $cekDouble == TRUE) {
									/*
									 * kembalikan data pasien temporary
									 */
									$ciPacs->sinkron_dcm4chee_model->deleteTempDataPasien($noRm);
								}
							} else {
								$result['status'] = FALSE;
								$result['message'] = 'Bermasalah saat insert Log File';
							}
						} else {
							fclose($handle);
							$result['status'] = FALSE;
							$result['message'] = 'Bermasalah saat create file lokal';
						}
					} else {
						$result['status'] = FALSE;
						$result['message'] = 'Seting File Sharing tidak ditemukan';
					}
				} else {
					$result['status'] = TRUE;
					$result['message'] = 'Tidak ada data tindakan';
				}
			} else {
				$result['status'] = FALSE;
				$result['message'] = 'Data Kunjungan tidak ditemukan';
			}
		} else {
			$result['status'] = FALSE;
			$result['message'] = 'Identitas kunjungan kosong';
		}
		return $result;
	}

}


/*
 * kirim order radiologi by modality
 */
if (!function_exists('sendFileToAlatByIdKunjRadiologiModality')) {

	function sendFileToAlatByIdKunjRadiologiModality($idKunj, $userid, $jenisOrder, $alatModality, $cekDouble = TRUE) {
		$result = array(
			'status' => FALSE,
			'message' => NULL,
			'backup' => NULL
		);
		if ($alatModality == 'null') {
			$alatModality = '';
		}
		if (!empty($idKunj)) {
			$ci = & get_instance();
			$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
			$noReg = NULL;
			$dataKunjungan = $ci->reg_penunjang_model->dataKoneksiAlat($idKunj);
			if ($dataKunjungan != NULL) {
				$headerAlatRs = $ci->reg_penunjang_model->namaRs();
				$noRM = !empty($dataKunjungan->NO_RM) ? $dataKunjungan->NO_RM : '';
				$noReg = !empty($dataKunjungan->NO_REG) ? $dataKunjungan->NO_REG : '';
				$dateReg =  !empty($dataKunjungan->DATE_REG) ? $dataKunjungan->DATE_REG : '';
				$namaPasien = !empty($dataKunjungan->NAMA_PASIEN) ? $dataKunjungan->NAMA_PASIEN : '';
				$tanggalLahir = !empty($dataKunjungan->TGL_LAHIR) ? $dataKunjungan->TGL_LAHIR : '00000000';
				$jk = !empty($dataKunjungan->JK) ? $dataKunjungan->JK : 'M';
				$alamat = !empty($dataKunjungan->ALAMAT_RT) ? $dataKunjungan->ALAMAT_RT : '';
				$propinsi = !empty($dataKunjungan->NAMA_PROPINSI) ? $dataKunjungan->NAMA_PROPINSI : '';
				$kota = !empty($dataKunjungan->NAMA_KOTAKAB) ? $dataKunjungan->NAMA_KOTAKAB : '';
				$kecamatan = !empty($dataKunjungan->NAMA_KECAMATAN) ? $dataKunjungan->NAMA_KECAMATAN : '';
				$kelurahan = !empty($dataKunjungan->NAMA_KELURAHAN) ? $dataKunjungan->NAMA_KELURAHAN : '';
				$kodeInstalasiAwal = !empty($dataKunjungan->KODE_INSTALASI_ASAL) ? $dataKunjungan->KODE_INSTALASI_ASAL : '';
				$namaInstalasiAwal = !empty($dataKunjungan->NAMA_INSTALASI_ASAL) ? $dataKunjungan->NAMA_INSTALASI_ASAL : '';
				$kodeDokter = !empty($dataKunjungan->KODE_DOKTER) ? $dataKunjungan->KODE_DOKTER : '';
				$gDepan = '';
				if (!empty($dataKunjungan->GELAR_DEPAN)) {
					$gDepan = $dataKunjungan->GELAR_DEPAN . ' ';
				}
				$gBelakang = '';
				if (!empty($dataKunjungan->GELAR_BELAKANG)) {
					$gBelakang = ' ' . $dataKunjungan->GELAR_BELAKANG;
				}
				$namaDokter = '';
				if (!empty($dataKunjungan->NAMA_DOKTER)) {
					$namaDokter = $gDepan . $dataKunjungan->NAMA_DOKTER . $gBelakang;
				}
				$kodeInstalasiPenunjang = !empty($dataKunjungan->KODE_INSTALASI_PENUNJANG) ? $dataKunjungan->KODE_INSTALASI_PENUNJANG : '';
				$namaInstalasiPenunjang = !empty($dataKunjungan->NAMA_INSTALASI_PENUNJANG) ? $dataKunjungan->NAMA_INSTALASI_PENUNJANG : '';
				$sampleOrder = $dataKunjungan->SAMPLE_ID;
				$kodeUser = !empty($dataKunjungan->KODE_USER) ? $dataKunjungan->KODE_USER : '';
				$namaUser = !empty($dataKunjungan->NAMA_USER) ? $dataKunjungan->NAMA_USER : '';

				$kodeLokasi = $kodeInstalasiAwal;
				$namaLokasi = $namaInstalasiAwal;
				if (empty($kodeLokasi)) {
					$kodeLokasi = $kodeInstalasiPenunjang;
					$namaLokasi = $namaInstalasiPenunjang;
				}
				$timeSave = date('YmdHis');
				/*
				 * 
				 */
				$dataDetailTindakan = $ci->reg_penunjang_model->dataDetailKoneksiAlatRadiologiBYModality($idKunj, $alatModality);
				if (empty($dataDetailTindakan)) {
					/*
					 * jika tidak ada data tindakan by modality
					 * maka itu berarti data tindakan dibatalkan
					 * ambil data dibatalkan 
					 * dan ganti proses menjadi batal order
					 */
					$dataDetailTindakan = $ci->reg_penunjang_model->dataDetailKoneksiAlatRadiologiBYModality($idKunj, $alatModality, TRUE);
					$jenisOrder = '4';
				}
				if ($dataDetailTindakan != NULL) {
					$patientRefSeq = $noRM;
					// if ($alatModality == 'US') {
					// 	$patientRefSeq = $noRM;
					// }

					$stringFormat = '';
					$stringFormat .= 'MSH|^~\&|SIMETRIS|' . $headerAlatRs . '|PACS|RADIOLOGY|' . $timeSave . '||ORM^O01|' . $timeSave . '-' . $sampleOrder . '|P|2.3|||||' . "\r"; //oke
					$stringFormat .= 'PID|' . $patientRefSeq . '||' . $noRM . '||' . $namaPasien . '||' . $tanggalLahir . '|' . $jk . '|||' . $alamat . '^' . $kelurahan . '^' . $kecamatan . '^' . $kota . '^' . $propinsi . '||' . "\r"; //oke
					$stringFormat .= 'PV1|||' . $kodeLokasi . '^' . $namaLokasi . '||||' . $kodeDokter . '^' . $namaDokter . '||||||||||||' . $noReg . '|' . "\r"; //oke

					$typeOrder = 'XO';
					$statusOrder = 'SC';
					$prefex = 'new-';
					if ($jenisOrder == '3') {
						$typeOrder = 'XO';
						$statusOrder = 'SC';
						$prefex = 'rep-';
					} else if ($jenisOrder == '4') {
						$prefex = 'del-';
						$typeOrder = 'CA';
						$statusOrder = '';
					}

					$i = 1;
					foreach ($dataDetailTindakan as $row) {
						$kodeProduk = $row->KODE_PRODUK;
//                        $namaProduk = $row->NAMA_PRODUK;
//                        if ($alatModality == 'CT') {
//                            $namaProduk = 'BRAIN';
//                        } else if ($alatModality == 'MG') {
//                            $namaProduk = '';
//                        }
						$namaProduk = '';
						//if ($alatModality == 'CR' || $alatModality == 'DX') {
						if(!empty($row->NAMA_PRODUK_LABEL)){
							$namaProduk = $row->NAMA_PRODUK_LABEL;
						}else{
							$namaProduk = $row->NAMA_PRODUK;
						}
						//}
//                        $listOrder = $row->NAMA_ORDER;
//                        $kodeRis = $row->KODE_PRODUK_RIS;
//                        $namaRis = $row->NAMA_PRODUK_RIS;
//                        $listOrderRis = $row->NAMA_ORDER_RIS;
						$modality = $row->MODALITY;
						$accessionNumber = $row->SAMPLE_ID;
						if(!empty($row->KODE_MODALITY)){
							$accessionNumber = $row->SAMPLE_ID . '.' . $row->KODE_MODALITY;
						}
						//$reqProcSeq = '';
						//if ($alatModality == 'US') {
						//	$reqProcSeq = $i;
						//}
						$reqProcSeq = $i;

						$stringFormat .= 'ORC|' . $typeOrder . '|' . $accessionNumber . '|||' . $statusOrder . '||' . $timeSave . '.0000||' . $timeSave . '|' . $kodeInstalasiPenunjang . '^' . $namaInstalasiPenunjang . '||' . $kodeDokter . '^' . $namaDokter . '|' . $kodeLokasi . '^' . $namaLokasi . '||||' . "\r";
//                        $stringFormat .= 'OBR|' . $i . '|' . $accessionNumber . '||' . $kodeProduk . '^' . $namaProduk . '^' . $namaProduk . '^' . $kodeProduk . '^' . $namaProduk . '^' . $namaProduk . '||' . $timeSave . '||||||||||' . $kodeDokter . '^' . $namaDokter . '||' . $accessionNumber . '|' . $accessionNumber . '|' . $accessionNumber . '||||' . $modality . '||||' . "\r";
						$stringFormat .= 'OBR|' . $reqProcSeq . '|||' . $kodeProduk . '^' . $namaProduk . '^' . $namaProduk . '^' . $kodeProduk . '^' . $namaProduk . '^' . $namaProduk . '||' . $timeSave . '||||||||||' . $kodeDokter . '^' . $namaDokter . '||' . $accessionNumber . '|' . $accessionNumber . '|' . $accessionNumber . '||||' . $modality . '||||' . "\r";

						$i++;
					}
					if ($alatModality == 'CR') {
						//$studyId = $noReg . '.' . $alatModality;
						//$stringFormat .= 'ZDS|' . $studyId . '^100^Application^DICOM';
					}
					// if ($alatModality == 'US') {
					// 	$studyId = '1.2.3404015.' . $kodeInstalasiPenunjang . '.' . $idKunj . '002' . $timeSave . '.' . rand(10, 10000);
					// 	$stringFormat .= 'ZDS|' . $studyId . '^100^Application^DICOM';
					// }
					$studyId = '1.2.840.10008.3404015'.'.1' . $noRM . '.'.$dateReg.'.1'.$accessionNumber;
					$stringFormat .= 'ZDS|' . $studyId . '^100^Application^DICOM|'.$kodeUser.'|'.$namaUser.'|||';
					$stringFormat .= 'NTE|' . $studyId . '^100^Application^DICOM|'.$kodeUser.'|'.$namaUser.'|||';

					$fileName = $prefex . $accessionNumber . '-' . $alatModality . '.hl7';

					$setting = $ci->reg_penunjang_model->getFileSharing('order_radiologi');
					if ($setting != NULL) {
						$ip = $setting->IP_FTP;
						$user = $setting->USER_FTP;
						$pass = $setting->PASS_FTP;
						$port = $setting->PORT_FTP;
						$dir_ftp = $setting->DIR_FTP;
						$dir_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/' . $fileName;
						$path_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/';
						//create directory jika belum ada
						if (!file_exists('tmp/document_lis/' . $setting->DIR_LOKAL . '')) {
							mkdir('tmp/document_lis/' . $setting->DIR_LOKAL . '', 0777, true);
						}
						//write file lokal
						$handle = fopen($dir_local, 'w');
						if (fwrite($handle, $stringFormat)) {
							chmod($dir_local, 0777);
							fclose($handle);
							//insert log FILE
							$dataLog = array(
								'TFSLIS_NAMA_FILE' => $fileName,
								'TFSLIS_JENIS' => $jenisOrder,
								'TFSLIS_STATUS' => '2',
								'TFSLIS_LOKASI_FILE' => $path_local,
								'TFSLIS_USERUPDATE' => $userid,
								'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
								'TFSLIS_NOREG' => $noReg,
								'TFSLIS_NOMR' => $noRM,
								'TFSLIS_KETERANGAN' => '',
								'MST_VENDOR_APP_MVA_KODE' => VENDOR_PACS,
								'MST_MODAL_RIS_MMRIS_KODE' => $alatModality
							);
							$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendorByAlat($dataLog);
							if ($resutlLog['status'] == TRUE) {
								/*
								 * cek double data pasien
								 */
								$noRm = '';
								$namaPasien = '';
								$dataPasien = $ci->reg_penunjang_model->dataPasienByKunjugan($idKunj);
								if (!empty($dataPasien)) {
									$noRm = $dataPasien->NO_RM;
									$namaPasien = $dataPasien->NAMA_PASIEN;
								}
								$ciPacs = & get_instance();
								$ciPacs->load->model('pelayanan_penunjang/sinkron_dcm4chee_model');
								$isDoublePasien = $ciPacs->sinkron_dcm4chee_model->isDoublePatient($noRm);
								if ($isDoublePasien == TRUE && $cekDouble == TRUE) {
									/*
									 * update data pasien ke temporary
									 */
									$ciPacs->sinkron_dcm4chee_model->setTempDataPasien($noRm, $namaPasien);
								}
								/*
								 * start proses kirim order
								 */
								$via = 'FTP'; //FTP - CMD
								if ($via == 'FTP') {
									//copy to ftp
									$sendFTP = sendToFTP($ip, $user, $pass, $port, $dir_ftp, $fileName, $dir_local);
									if ($sendFTP['status'] == TRUE) {
										$result['status'] = TRUE;
										$result['message'] = $sendFTP['message'];
										//update status terkirim
										$triger = trigerSendOrder($fileName);
										if ($triger['status'] == TRUE) {
											//mengambil 999 karakter terakhir dari report
											$strReportTriger = str_replace("'", "", $triger['report']);
											$startKet = (strlen($strReportTriger) - 999);
											if ($startKet < 0) {
												$startKet = 0;
											}
											$keteranganTriger = substr($strReportTriger, $startKet, 999);
											$dataLog = array(
												'TFSLIS_JENIS' => $jenisOrder,
												'TFSLIS_STATUS' => '1',
												'TFSLIS_USERUPDATE' => $userid,
												'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
												'MST_VENDOR_APP_MVA_KODE' => VENDOR_PACS,
												'MST_MODAL_RIS_MMRIS_KODE' => $alatModality,
												'TFSLIS_KETERANGAN' => $keteranganTriger
											);
											$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendorByAlat($dataLog);
											$ci->reg_penunjang_model->updateTglKirimPenunjang($idKunj);
											// try{
											// 	/*kirim ke server demo synapse*/
											// 	//sendHl7('10.100.254.148', '2121', $dir_local);
											// } catch (Exception $exc) {
											// }
											// try{
											// 	/*kirim ke server demo ge*/
											// 	//$result['ge'] = sendHl7('192.168.23.234', '6002', $dir_local);
											// } catch (Exception $exc) {
											// }
											try{
												/*kirim ke server pacs baru*/
												$cmd= '';
												$result['pacssynapse'] = sendHl7('10.100.254.74', '2121', $dir_local, $cmd);
											} catch (Exception $exc) {
											}
											try{
												/*kirim ke server pacs baru*/
												$result['pacsrss'] = '';//sendHl7('10.100.254.62', '2575', $dir_local);
											} catch (Exception $exc) {
											}
											try{
												/*kirim ke server pacs baru*/
												$result['pacsarc'] = sendHl7('10.100.254.70', '2575', $dir_local);
											} catch (Exception $exc) {
											}
											$result['backup'] = backupLocalFileLISByVendorByAlat('backup_order_radiologi', $fileName, $dir_local, $dataLog);
										} else {
											$result['status'] = FALSE;
											$result['message'] = $triger['message'];
										}
									} else {
										$result['status'] = FALSE;
										$result['message'] = $sendFTP['message'];
									}																	
								} else {
									//send hl7snd
									//$path_hl7snd = 'D:\dcm4chee\dcm4che-3.3.7\bin\hl7snd -c 10.100.253.60:2575';
//                                    $path_hl7snd = '\home\dcm4che-3.3.7\bin\hl7snd -c 10.100.253.60:2575';
									//$path_hl7snd = '\var\www\html\plugins\dcm4che-3.3.7\bin\hl7snd -c 10.100.254.44:2575';
									$path_hl7snd = '\var\www\html\plugins\dcm4che-3.3.7\bin\hl7snd -c 10.100.254.144:2121';
									$cmd = '';
									if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
										$rootApp = str_replace('application\helpers', '', dirname(__FILE__));
										$cmd = $path_hl7snd . ' ' . $rootApp . '' . str_replace('/', '\\', $dir_local);
									} else {
										$rootApp = str_replace('application/helpers', '', dirname(__FILE__));
										$cmd = str_replace('\\', '/', $path_hl7snd) . ' ' . $rootApp . '' . $dir_local;
									}
//                                    $c = shell_exec($cmd . ' 2>&1');
									$c = shell_exec($cmd);
									if (!$c) {
										$result['status'] = FALSE;
										$result['message'] = 'Gagal kirim server hl7' . $cmd . '- ' . $c;
									} else {
										$result['status'] = TRUE;
										$result['message'] = 'Berhasil kirim hl7' . $cmd . '- ' . $c;
										//update status terkirim
										$dataLog = array(
											'TFSLIS_JENIS' => $jenisOrder,
											'TFSLIS_STATUS' => '1',
											'TFSLIS_USERUPDATE' => $userid,
											'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
											'MST_VENDOR_APP_MVA_KODE' => VENDOR_PACS,
											'MST_MODAL_RIS_MMRIS_KODE' => $alatModality
										);
										$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendorByAlat($dataLog);
										$ci->reg_penunjang_model->updateTglKirimPenunjang($idKunj);
										$result['backup'] = backupLocalFileLISByVendorByAlat('backup_order_radiologi', $fileName, $dir_local, $dataLog);
									}
								}
								/*
								 * end proses kirim order
								 */

								/*
								 * kembalikan data pasien temp
								 */
								if ($isDoublePasien == TRUE && $cekDouble == TRUE) {
									/*
									 * kembalikan data pasien temporary
									 */
									$ciPacs->sinkron_dcm4chee_model->deleteTempDataPasien($noRm);
								}
							} else {
								$result['status'] = FALSE;
								$result['message'] = 'Bermasalah saat insert Log File';
							}
						} else {
							fclose($handle);
							$result['status'] = FALSE;
							$result['message'] = 'Bermasalah saat create file lokal';
						}
					} else {
						$result['status'] = FALSE;
						$result['message'] = 'Seting File Sharing tidak ditemukan';
					}
				} else {
					$result['status'] = TRUE;
					$result['message'] = 'Tidak ada data tindakan';
				}
			} else {
				$result['status'] = FALSE;
				$result['message'] = 'Data Kunjungan tidak ditemukan';
			}
		} else {
			$result['status'] = FALSE;
			$result['message'] = 'Identitas kunjungan kosong';
		}
		return $result;
	}

}

function sendHl7($ip, $port, $dir_local, &$cmdR = ''){
	$path_hl7snd = '\var\dcm4che-3.3.7\bin\hl7snd -c '.$ip.':'.$port;
	$cmd = '';
	if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
		$rootApp = str_replace('application\helpers', '', dirname(__FILE__));
		$cmd = $path_hl7snd . ' ' . $rootApp . '' . str_replace('/', '\\', $dir_local);
	} else {
		$rootApp = str_replace('application/helpers', '', dirname(__FILE__));
		$cmd = str_replace('\\', '/', $path_hl7snd) . ' ' . $rootApp . '' . $dir_local;
	}
	$cmdR = $cmd;
	$c = shell_exec($cmd);
	return $c;
}

/*
 * kirim order radiologi by kunjungan (looping modality)
 */
if (!function_exists('sendFileToAlatByIdKunjRadiologiLoopModality')) {

	function sendFileToAlatByIdKunjRadiologiLoopModality($idKunj = '', $userid = '', $jenisOrder = '1') {
		$result = array(
			'status' => FALSE,
			'message' => NULL,
			'backup' => NULL,
			'log' => array()
		);
		if (!empty($idKunj)) {
			$ci = & get_instance();
			$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
			$dataOrderModality = $ci->reg_penunjang_model->dataModalityKoneksiAlatRadiologi($idKunj);
			if ($dataOrderModality != NULL) {
				/*
				 * cek double data pasien
				 */
				$noRm = '';
				$namaPasien = '';
				$dataPasien = $ci->reg_penunjang_model->dataPasienByKunjugan($idKunj);
				if (!empty($dataPasien)) {
					$noRm = $dataPasien->NO_RM;
					$namaPasien = $dataPasien->NAMA_PASIEN;
				}

				$ciPacs = & get_instance();
				$ciPacs->load->model('pelayanan_penunjang/sinkron_dcm4chee_model');
				$isDoublePasien = $ciPacs->sinkron_dcm4chee_model->isDoublePatient($noRm);
				if ($isDoublePasien == TRUE) {
					/*
					 * update data pasien ke temporary
					 */
					$ciPacs->sinkron_dcm4chee_model->setTempDataPasien($noRm, $namaPasien);
				}
				/*
				 * end cek double
				 */

				$status = TRUE;
				$message = '';
				foreach ($dataOrderModality as $row) {
					$loopResult = sendFileToAlatByIdKunjRadiologiModality($idKunj, $userid, $jenisOrder, $row->MODALITY, FALSE);
					$result['log'][] = $loopResult;
					if ($loopResult['status'] == FALSE) {
						$status = FALSE;
						$message .= $loopResult['message'];
					}
				}
				$result['status'] = $status;
				$result['message'] = $message;

				/*
				 * kembalikan data pasien temp
				 */
				if ($isDoublePasien == TRUE) {
					/*
					 * kembalikan data pasien temporary
					 */
					$ciPacs->sinkron_dcm4chee_model->deleteTempDataPasien($noRm);
				}
			} else {
				$result['status'] = FALSE;
				$result['message'] = 'tidak ada data order';
			}
		} else {
			$result['status'] = FALSE;
			$result['message'] = 'Identitas kunjungan kosong';
		}
		return $result;
	}

}

if (!function_exists('sendFileToAlatByIdKunjRadiologiLoopTindakan')) {

	function sendFileToAlatByIdKunjRadiologiLoopTindakan($idKunj = '', $userid = '', $jenisOrder = '1') {
		$result = array(
			'status' => FALSE,
			'message' => NULL,
			'log' => array()
		);
		if (!empty($idKunj)) {
			$ci = & get_instance();
			$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
			/*
			 * cek double data pasien
			 */
			$noRm = '';
			$namaPasien = '';
			$dataPasien = $ci->reg_penunjang_model->dataPasienByKunjugan($idKunj);
			if (!empty($dataPasien)) {
				$noRm = $dataPasien->NO_RM;
				$namaPasien = $dataPasien->NAMA_PASIEN;
			}

			$ciPacs = & get_instance();
			$isDoublePasien = FALSE;
			$isDoublePasienNew = FALSE;
			try {
				//$ciPacs->load->model('pelayanan_penunjang/sinkron_dcm4chee_model');
				//$isDoublePasien = $ciPacs->sinkron_dcm4chee_model->isDoublePatient($noRm);

				if ($isDoublePasien == TRUE) {
					/*
					 * update data pasien ke temporary
					 */
					//$ciPacs->sinkron_dcm4chee_model->setTempDataPasien($noRm, $namaPasien);
				}
			} catch (Exception $e) {
				
			}
			try {
				$ciPacs->load->model('pelayanan_penunjang/pacs_arc_model');
				$isDoublePasienNew = $ciPacs->pacs_arc_model->isDoublePatient($noRm);
				if ($isDoublePasienNew == TRUE) {
					/*
					 * update data pasien ke temporary
					 */
					$ciPacs->pacs_arc_model->setTempDataPasien($noRm, $namaPasien);
				}
			} catch (Exception $e) {
				
			}
			/*
			 * end cek double
			 */


			$status = TRUE;
			$message = '';
			$loopResult = sendHl7Pacs($idKunj, $userid, $jenisOrder);
			$result['log'] = $loopResult;
			$result['status'] = $status;
			$result['message'] = $message;

			/*
			 * kembalikan data pasien temp
			 */
			if ($isDoublePasien == TRUE) {
				/*
				 * kembalikan data pasien temporary
				 */
				// try {
				// 	$ciPacs->sinkron_dcm4chee_model->deleteTempDataPasien($noRm);	
				// } catch (Exception $e) {

				// }
			}
			if ($isDoublePasienNew == TRUE) {
				/*
				 * kembalikan data pasien temporary
				 */
				try {
					$ciPacs->pacs_arc_model->deleteTempDataPasien($noRm);	
				} catch (Exception $e) {
					
				}
			}
		} else {
			$result['status'] = FALSE;
			$result['message'] = 'Identitas kunjungan kosong';
		}
		return $result;
	}

}

if (!function_exists('sendHl7Pacs')) {
	function sendHl7Pacs($idKunj, $userid, $jenisOrderAll){
		$log = array();
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
		$dataKunjungan = $ci->reg_penunjang_model->dataKoneksiAlat($idKunj);

		if(!empty($dataKunjungan)){
			$headerAlatRs = $ci->reg_penunjang_model->namaRs();
			$noRM = !empty($dataKunjungan->NO_RM) ? $dataKunjungan->NO_RM : '';
			$noReg = !empty($dataKunjungan->NO_REG) ? $dataKunjungan->NO_REG : '';
			$dateReg =  !empty($dataKunjungan->DATE_REG) ? $dataKunjungan->DATE_REG : '';
			$namaPasien = !empty($dataKunjungan->NAMA_PASIEN) ? $dataKunjungan->NAMA_PASIEN : '';
			$tanggalLahir = !empty($dataKunjungan->TGL_LAHIR) ? $dataKunjungan->TGL_LAHIR : '00000000';
			$jk = !empty($dataKunjungan->JK) ? $dataKunjungan->JK : 'M';
			$alamat = !empty($dataKunjungan->ALAMAT_RT) ? $dataKunjungan->ALAMAT_RT : '';
			$propinsi = !empty($dataKunjungan->NAMA_PROPINSI) ? $dataKunjungan->NAMA_PROPINSI : '';
			$kota = !empty($dataKunjungan->NAMA_KOTAKAB) ? $dataKunjungan->NAMA_KOTAKAB : '';
			$kecamatan = !empty($dataKunjungan->NAMA_KECAMATAN) ? $dataKunjungan->NAMA_KECAMATAN : '';
			$kelurahan = !empty($dataKunjungan->NAMA_KELURAHAN) ? $dataKunjungan->NAMA_KELURAHAN : '';
			$kodeInstalasiAwal = !empty($dataKunjungan->KODE_INSTALASI_ASAL) ? $dataKunjungan->KODE_INSTALASI_ASAL : '';
			$namaInstalasiAwal = !empty($dataKunjungan->NAMA_INSTALASI_ASAL) ? $dataKunjungan->NAMA_INSTALASI_ASAL : '';
			$kodeDokter = !empty($dataKunjungan->KODE_DOKTER) ? $dataKunjungan->KODE_DOKTER : '';
			$namaDokter = !empty($dataKunjungan->NAMA_DOKTER_FULL) ? $dataKunjungan->NAMA_DOKTER_FULL : '';
			$kodeInstalasiPenunjang = !empty($dataKunjungan->KODE_INSTALASI_PENUNJANG) ? $dataKunjungan->KODE_INSTALASI_PENUNJANG : '';
			$namaInstalasiPenunjang = !empty($dataKunjungan->NAMA_INSTALASI_PENUNJANG) ? $dataKunjungan->NAMA_INSTALASI_PENUNJANG : '';
			$sampleOrder = $dataKunjungan->SAMPLE_ID;
			$kodeUser = !empty($dataKunjungan->KODE_USER) ? $dataKunjungan->KODE_USER : '';
			$namaUser = !empty($dataKunjungan->NAMA_USER) ? $dataKunjungan->NAMA_USER : '';

			$kodeLokasi = $kodeInstalasiAwal;
			$namaLokasi = $namaInstalasiAwal;
			if (empty($kodeLokasi)) {
				$kodeLokasi = $kodeInstalasiPenunjang;
				$namaLokasi = $namaInstalasiPenunjang;
			}
			$timeSave = date('YmdHis');
			$dataDetailTindakan = $ci->reg_penunjang_model->dataTindakanKirimRadiologi($idKunj);
			if (!empty($dataDetailTindakan)) {
				foreach ($dataDetailTindakan as $row) {
					$idDetWo = $row->ID_DET_WO;
					$idKirimWo = $row->ID_KIRIM_WO;
					$idxLog = $idDetWo;
					$kodeProduk = $row->KODE_PRODUK;
					$namaProduk = '';
					if(!empty($row->NAMA_PRODUK_LABEL)){
						$namaProduk = $row->NAMA_PRODUK_LABEL;
					}else{
						$namaProduk = $row->NAMA_PRODUK;
					}
					$modality = $row->MODALITY;
					$accessionNumber = $row->SAMPLE_ID;

					$log[$idxLog][] = $kodeProduk.' : '.$namaProduk;
					if(empty($idKirimWo)){
						$jenisOrder = $jenisOrderAll;
						if($row->IS_BATAL == '1'){
							$jenisOrder = '4';
						}
						$patientRefSeq = $noRM;
						$stringFormat = '';
						$stringFormat .= 'MSH|^~\&|SIMETRIS|' . $headerAlatRs . '|PACS|RADIOLOGY|' . $timeSave . '||ORM^O01|' . $timeSave . '-' . $sampleOrder . '|P|2.3|||||' . "\r";
						$stringFormat .= 'PID|' . $patientRefSeq . '||' . $noRM . '||' . $namaPasien . '||' . $tanggalLahir . '|' . $jk . '|||' . $alamat . '^' . $kelurahan . '^' . $kecamatan . '^' . $kota . '^' . $propinsi . '||' . "\r";
						$stringFormat .= 'PV1|||' . $kodeLokasi . '^' . $namaLokasi . '||||' . $kodeDokter . '^' . $namaDokter . '||||||||||||' . $noReg . '|' . "\r";

						$typeOrder = 'XO';
						$statusOrder = 'SC';
						$prefex = 'new-';
						if ($jenisOrder == '3') {
							$jenisOrder = '1';
							// $typeOrder = 'XO';
							// $statusOrder = 'SC';
							// $prefex = 'rep-';
						} else if ($jenisOrder == '4') {
							$prefex = 'del-';
							$typeOrder = 'CA';
							$statusOrder = '';
						}
						
						$reqProcSeq = 1;
						$stringFormat .= 'ORC|' . $typeOrder . '|' . $accessionNumber . '|||' . $statusOrder . '||' . $timeSave . '.0000||' . $timeSave . '|' . $kodeInstalasiPenunjang . '^' . $namaInstalasiPenunjang . '||' . $kodeDokter . '^' . $namaDokter . '|' . $kodeLokasi . '^' . $namaLokasi . '||||' . "\r";
						$stringFormat .= 'OBR|' . $reqProcSeq . '|||' . $kodeProduk . '^' . $namaProduk . '^' . $namaProduk . '^' . $kodeProduk . '^' . $namaProduk . '^' . $namaProduk . '||' . $timeSave . '||||||||||' . $kodeDokter . '^' . $namaDokter . '||' . $accessionNumber . '|' . $accessionNumber . '|' . $accessionNumber . '||||' . $modality . '||||' . "\r";

						$studyId = '1.2.840.10008.3404015'.'.1' . str_replace('x', '', $noRM) . '.'.$dateReg.'.1'.$accessionNumber;

						$stringFormat .= 'ZDS|' . $studyId . '^100^Application^DICOM|'.$kodeUser.'|'.$namaUser.'|||'. "\r";
						$stringFormat .= 'NTE|' . $studyId . '^100^Application^DICOM|'.$kodeUser.'|'.$namaUser.'|||'. "\r";

						$fileName = $prefex . $accessionNumber . '-' . $modality . '.hl7';
						
						$setting = $ci->reg_penunjang_model->getFileSharing('order_radiologi');
						if ($setting != NULL) {
							$ip = $setting->IP_FTP;
							$user = $setting->USER_FTP;
							$pass = $setting->PASS_FTP;
							$port = $setting->PORT_FTP;
							$dir_ftp = $setting->DIR_FTP;
							$dir_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/' . $fileName;
							$path_local = 'tmp/document_lis/' . $setting->DIR_LOKAL . '/';
							//create directory jika belum ada
							if (!file_exists('tmp/document_lis/' . $setting->DIR_LOKAL . '')) {
								mkdir('tmp/document_lis/' . $setting->DIR_LOKAL . '', 0777, true);
							}
							//write file lokal
							$handle = fopen($dir_local, 'w');
							if (fwrite($handle, $stringFormat)) {
								chmod($dir_local, 0777);
								fclose($handle);
								$log[$idxLog][] = 'Berhasil create file';

								$dataLog = array(
									'TFSLIS_ID' => $idKirimWo,
									'TFSLIS_NAMA_FILE' => $fileName,
									'TFSLIS_JENIS' => $jenisOrder,
									'TFSLIS_STATUS' => '2',
									'TFSLIS_LOKASI_FILE' => $path_local,
									'TFSLIS_USERUPDATE' => $userid,
									'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
									'TFSLIS_NOREG' => $noReg,
									'TFSLIS_NOMR' => $noRM,
									'TFSLIS_KETERANGAN' => '',
									'MST_VENDOR_APP_MVA_KODE' => VENDOR_PACS,
									'MST_MODAL_RIS_MMRIS_KODE' => $modality,
									'TR_DET_WO_PNJNG_TDWPEN_ID' => $idDetWo
								);
								$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendorByAlat($dataLog);
								if ($resutlLog['status'] == TRUE) {
									$log[$idxLog][] = 'Berhasil log kirim';
									$log[$idxLog][] = 'Kirim pacssynapse';
									$ketSynapse = '';
									$isSend = 0;
									try{
										$cmd = '';
										/*kirim ke server synapse*/
										$pacssynapse = sendHl7('10.100.254.74', '2121', $dir_local, $cmd);
										$log[$idxLog][] = $pacssynapse;
										$log[$idxLog][] = $cmd;
										$posisisynapse= strpos($pacssynapse,"MSA|AA|");
										if ($posisisynapse){
											$ketSynapse = 'synapse berhasil';
											$log[$idxLog][] = 'Berhasil kirim pacssynapse';
											$isSend = 1;
										}else{
											$ketSynapse = 'synapse gagal';
											$log[$idxLog][] = 'Gagal kirim ke pacssynapse';
										}
										$ketSynapse .= $pacssynapse;
									} catch (Exception $exc) {
										$log[$idxLog][] = 'Error kirim pacssynapse';
									}
									$log[$idxLog][] = 'Kirim pacsrss';
									$log[$idxLog][] = 'Kirim pacs';
									try{
										/*kirim ke server pacs*/
										$cmd='';
										$pacs = '';
										//$pacs = sendHl7('10.100.253.60', '2575', $dir_local, $cmd);
										// $pacs = sendHl7('10.100.253.62', '2575', $dir_local);
										$log[$idxLog][] = $pacs;

										$posisi= strpos($pacs,"MSA|AA|");
										if ($posisi){
											$isSend = 1;
											$log[$idxLog][] = 'Berhasil kirim pacs';											
										}else{
											$log[$idxLog][] = 'Gagal kirim pacs';
										}
									} catch (Exception $exc) {
										$log[$idxLog][] = 'Error kirim pacs';
									}

									$log[$idxLog][] = 'Kirim pacs arc';
									try{
										/*kirim ke server pacs*/
										$cmd='';
										$pacs = sendHl7('10.100.254.70', '2575', $dir_local, $cmd);
										// $pacs = sendHl7('10.100.253.62', '2575', $dir_local);
										$log[$idxLog][] = $pacs;

										$posisi= strpos($pacs,"MSA|AA|");
										if ($posisi){
											$isSend = 1;
											$log[$idxLog][] = 'Berhasil kirim pacs arc';											
										}else{
											$log[$idxLog][] = 'Gagal kirim pacs arc';
										}
									} catch (Exception $exc) {
										$log[$idxLog][] = 'Error kirim pacs arc';
									}
									
									try{
										/*kirim ke server pacs baru*/
										// $pacsrss = sendHl7('10.100.253.62', '2575', $dir_local);
										// $log[$idxLog][] = $pacsrss;
										// $posisirss= strpos($pacsrss,"MSA|AA|");
										// if ($posisirss){
										// 	$log[$idxLog][] = 'Berhasil kirim pacsrss';
										// }else{
										// 	$log[$idxLog][] = 'Gagal kirim ke pacsrss';
										// }
									} catch (Exception $exc) {
										$log[$idxLog][] = 'Error kirim pacsrss';
									}
									if($isSend == 1){
										$dataLog = array(
											'TFSLIS_ID' => $idKirimWo,
											'TFSLIS_JENIS' => $jenisOrder,
											'TFSLIS_STATUS' => '1',
											'TFSLIS_USERUPDATE' => $userid,
											'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
											'MST_VENDOR_APP_MVA_KODE' => VENDOR_PACS,
											'MST_MODAL_RIS_MMRIS_KODE' => $modality,
											'TFSLIS_KETERANGAN' => substr($ketSynapse, 0, 999),
											'TR_DET_WO_PNJNG_TDWPEN_ID' => $idDetWo
										);
										$resutlLog = $ci->reg_penunjang_model->logFileSharingByVendorByAlat($dataLog);
										$updateDetWo = array(
											'TDWPEN_ID_ORDER_RADIOLOGI' => $studyId
										);
										$ci->reg_penunjang_model->updateKirimDetWOPenunjang($idDetWo, $updateDetWo);
									}
									$result['backup'][] = backupLocalFileLISByVendorByAlat('backup_order_radiologi', $fileName, $dir_local, $dataLog);
								}else{
									$log[$idxLog][] = 'Gagal log kirim';
								}
							} else {
								fclose($handle);
								$log[$idxLog][] = 'Gagal create file';
							}
						}else{
							$log[$idxLog][] = 'Tidak ada seting file';
						}
					}else{
						$log[$idxLog][] = 'Sudah kirim wo';
					}					
				}
			}else{
				$log[] = 'Tidak ada tindakan';
			}
		}else{
			$log[] = 'Tidak ada Kunjungan';
		}
		return $log;
	}
}

if (!function_exists('trigerSendOrder')) {

	function trigerSendOrder($filename) {
		$url = URL_TRIGER_DCM4CHEE;
		$data = http_build_query(array('file' => $filename));

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		$output = curl_exec($ch);
		curl_close($ch);

		$jsonResult = json_decode($output);

		$status = FALSE;
		if (!empty($jsonResult[0]->status)) {
			$status = TRUE;
		}
		$message = !empty($jsonResult[0]->message) ? $jsonResult[0]->message : '';
		$report = !empty($jsonResult[0]->report) ? $jsonResult[0]->report : '';
		$result = array(
			'status' => $status,
			'message' => 'triger file ' . $filename . ' ' . $message,
			'report' => $report
		);
		return $result;
	}

}

if (!function_exists('trigerSendOrderAll')) {
	/*
	 * $prefixFile = new, rep, del
	 */

	function trigerSendOrderAll($prefixFile = 'new') {
		$url = URL_TRIGER_DCM4CHEE;
		$data = http_build_query(array('all' => $prefixFile));

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		$output = curl_exec($ch);
		curl_close($ch);

		echo $output;
		echo '<br>';
		$jsonResult = json_decode($output);
		pr($jsonResult);
		return 1;
	}

}

if (!function_exists('sendToSFTP')) {

	function sendToSFTP($ip, $user, $pass, $port, $dir_ftp, $file_name, $local_file, $delete_local_file = FALSE) {
		$result = array();
		$connection = ssh2_connect($ip, $port);
		if (!$connection) {
			$result['status'] = FALSE;
			$result['message'] = "Connection attempt failed!";
			echo $result['message'];
		} else {
			$login = @ssh2_auth_password($connection, $user, $pass);
			$isClose = FALSE;
			if (!$login) {
				$result['status'] = FALSE;
				$result['message'] = "Login attempt failed!";
				echo $result['message'];
			} else {
				if (!empty($dir_ftp)) {
					$remote_file = $dir_ftp . '/' . $file_name;
				} else {
					$remote_file = $file_name;
				}
				$sftp = @ssh2_sftp($connection);
				$stream = @fopen("ssh2.sftp://$sftp$remote_file", 'w');
				if (!$stream) {
					$result['status'] = FALSE;
					$result['message'] = "Could not open file: $remote_file";
				} else {
					$data_to_send = @file_get_contents($local_file);
					if ($data_to_send === false) {
						$result['status'] = FALSE;
						$result['message'] = "Could not open local file: $local_file";
					} else {
						if (@fwrite($stream, $data_to_send) === false) {
							$result['status'] = FALSE;
							$result['message'] = "Could not send data from file: $local_file";
						} else {
							@ftp_close($connection);
							$isClose = TRUE;
							$result['status'] = TRUE;
							$result['message'] = "Upload success";
							if ($delete_local_file == TRUE) {
								$result['message'] = "Upload success and source file deleted";
								@unlink($local_file);
							} else {
								$result['message'] = "Upload success";
							}
						}
					}
				}
			}
			if ($isClose == FALSE) {
				@ftp_close($connection);
			}
		}
		return $result;
	}

}

/*
 * set session default ambil rujukan
 */
if (!function_exists('addLogBatalRegistrasi')) {

	function addLogBatalRegistrasi($idKunj, $alasan, $keterangan, $modul, $aplikasi, $userId, $userName) {
		$dataLog = array(
			'IP_CLIENT' => $_SERVER['REMOTE_ADDR'],
			'USER_AGENT' => $_SERVER['HTTP_USER_AGENT'],
			'IP_SERVER' => $_SERVER['SERVER_ADDR'],
			'HOST' => $_SERVER['SERVER_NAME'],
			'DATE_TIME' => date('Y-m-d H:i:s'),
			'USER_ID' => $userId,
			'USER_NAME' => $userName,
			'ID_KUNJ' => $idKunj,
			'KODE_ALASAN' => $alasan,
			'KETERANGAN' => $keterangan
		);

		$params = array(
			':paksi' => 'batal registrasi',
			':pdata' => json_encode($dataLog),
			':puser' => $userId,
			':pmodul' => $modul,
			':paplikasi' => $aplikasi,
			':pipaddress' => $_SERVER['REMOTE_ADDR'],
			':pissukses' => '1'
		);

		$ci = & get_instance();
		$ci->load->model('activity_model');
		$ci->activity_model->add_activity($params);
	}

}

if (!function_exists('optionsDropdownSatkerByUserPrivilege')) {

	function optionsDropdownSatkerByUserPrivilege() {
		$ci = & get_instance();
		$ci->load->model(array('administrasi/instalasi_model', 'administrasi/master_model'));
		$isAdmin = $ci->session->userdata('isadmin');
		$userId = $ci->session->userdata('userid');
		$dataUser = $ci->master_model->Get_User($userId);

		$unitSatkerUser = $dataUser->MST_UNIT_USER;

		$list_ins = $ci->instalasi_model->getSatkerByUnitSatkerUser($unitSatkerUser, $isAdmin);

		$options = '';
		if (!empty($list_ins)) {
			if (count($list_ins) > 1) {
				$options .= '<option value="">...</option>';
			}
			foreach ($list_ins as $row) {
				$options .= '<option value="' . $row['MSU_KODE'] . '">' . $row['MSU_NAMA'] . '</option>';
			}
		} else {
			$options .= '<option value="">...</option>';
		}
		return $options;
	}

}

if (!function_exists('optionsDropdownSatker')) {

	function optionsDropdownSatker() {
		$ci = & get_instance();
		$ci->load->model('rekam_medik/input_rujuk_parsial_model');
		$list_ins = $ci->input_rujuk_parsial_model->dataSatker();

		$options = '';
		if (!empty($list_ins)) {
			if (count($list_ins) > 1) {
				$options .= '<option value="">...</option>';
			}
			foreach ($list_ins as $row) {
				$options .= '<option value="' . $row['KODE'] . '">' . $row['NAME'] . '</option>';
			}
		} else {
			$options .= '<option value="">...</option>';
		}
		return $options;
	}

}

//mengembalikan dropdown tahun
if (!function_exists('dropdownTahun')) {

	function dropdownTahun($attribute = 'id="tahun" name="tahun"', $tahunAwal = '', $tahunAkhir = '', $selectedVal = '', $order = 'ASC') {
		if ($tahunAwal == '') {
			$tahunAwal = '2013';
		}
		if ($tahunAkhir == '') {
			$tahunAkhir = strval(date('Y'));
		}
		$jmlThn = intval($tahunAkhir) - intval($tahunAwal);
		$option = '<select ' . $attribute . '>';
		if ($jmlThn > 0) {
			$option .= '<option value="">...</option>';
		}
		if ($order == 'ASC') {
			for ($i = 0; $i <= $jmlThn; $i++) {
				if (strval(intval($tahunAwal) + $i) == $selectedVal) {
					$option .= '<option value="' . strval(intval($tahunAwal) + $i) . '" selected>' . strval(intval($tahunAwal) + $i) . '</option>';
				} else {
					$option .= '<option value="' . strval(intval($tahunAwal) + $i) . '">' . strval(intval($tahunAwal) + $i) . '</option>';
				}
			}
		} else {
			for ($i = 0; $i <= $jmlThn; $i++) {
				if (strval(intval($tahunAkhir) - $i) == $selectedVal) {
					$option .= '<option value="' . strval(intval($tahunAkhir) - $i) . '" selected>' . strval(intval($tahunAkhir) - $i) . '</option>';
				} else {
					$option .= '<option value="' . strval(intval($tahunAkhir) - $i) . '">' . strval(intval($tahunAkhir) - $i) . '</option>';
				}
			}
		}
		$option .= '</select>';
		return $option;
	}

}

//mengembalikan dropdown bulan
if (!function_exists('dropdownBulan')) {

	function dropdownBulan($attribute = 'id="bulan" name="bulan"', $value = '') {
		$option = '<select ' . $attribute . '>';
		$option .= '<option value="">...</option>';
		if ($value == '01') {
			$option .= '<option value="01" selected>Januari</option>';
		} else {
			$option .= '<option value="01">Januari</option>';
		}
		if ($value == '02') {
			$option .= '<option value="02" selected>Februari</option>';
		} else {
			$option .= '<option value="02">Februari</option>';
		}
		if ($value == '03') {
			$option .= '<option value="03" selected>Maret</option>';
		} else {
			$option .= '<option value="03">Maret</option>';
		}
		if ($value == '04') {
			$option .= '<option value="04" selected>April</option>';
		} else {
			$option .= '<option value="04">April</option>';
		}
		if ($value == '05') {
			$option .= '<option value="05" selected>Mei</option>';
		} else {
			$option .= '<option value="05">Mei</option>';
		}
		if ($value == '06') {
			$option .= '<option value="06" selected>Juni</option>';
		} else {
			$option .= '<option value="06">Juni</option>';
		}
		if ($value == '07') {
			$option .= '<option value="07" selected>Juli</option>';
		} else {
			$option .= '<option value="07">Juli</option>';
		}
		if ($value == '08') {
			$option .= '<option value="08" selected>Agustus</option>';
		} else {
			$option .= '<option value="08">Agustus</option>';
		}
		if ($value == '09') {
			$option .= '<option value="09" selected>September</option>';
		} else {
			$option .= '<option value="09">September</option>';
		}
		if ($value == '10') {
			$option .= '<option value="10" selected>Oktober</option>';
		} else {
			$option .= '<option value="10">Oktober</option>';
		}
		if ($value == '11') {
			$option .= '<option value="11" selected>November</option>';
		} else {
			$option .= '<option value="11">November</option>';
		}
		if ($value == '12') {
			$option .= '<option value="12" selected>Desember</option>';
		} else {
			$option .= '<option value="12">Desember</option>';
		}
		$option .= '</select>';
		return $option;
	}

}


//COMBO PROSEDUR MASUK
if (!function_exists('showDropdownProsedurMasukPenunjang')) {

	function showDropdownProsedurMasukPenunjang($unit_instalasi = '', $attribute = 'name="prosedurmasuk" id="inputProsedurMasuk"') {
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
		$ci->reg_penunjang_model->getFileSharing('kirim_order_lis');
		$list_prosedurmasuk = $ci->reg_penunjang_model->getAllProsedurMasuk($unit_instalasi);

		echo '<select ' . $attribute . '>';
		foreach ($list_prosedurmasuk->result() as $row) {
			echo '<option value="' . $row->RPM_KODE . '">' . $row->RPM_NAMA . '</option>';
		}
		echo '</select>';
	}

}


if (!function_exists('sendOrderSimlis')) {

	function sendOrderSimlis($idKunj = '', $jenisOrder = '', $userid = '') {
		$status = 0;
		$message = '';
		$log = array();		

		if (!empty($idKunj)) {
			$ci = & get_instance();
			$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
			$kunj = $ci->reg_penunjang_model->dataKunjunganSimlis($idKunj);
			if (!empty($kunj)) {
				$data_kunjungan = array(
					'tkl_tanggal' => !empty($kunj->TKL_TANGGAL)?$kunj->TKL_TANGGAL:'',
					'tkl_mp_norm' => !empty($kunj->TKL_MP_NORM)?$kunj->TKL_MP_NORM:'',
					'tkl_jenis_kedatangan' => !empty($kunj->TKL_JENIS_KEDATANGAN)?$kunj->TKL_JENIS_KEDATANGAN:'',
					'tkl_asal_rujukan' => !empty($kunj->TKL_ASAL_RUJUKAN)?$kunj->TKL_ASAL_RUJUKAN:'',
					'tkl_asal_rujukan_nama' => !empty($kunj->TKL_ASAL_RUJUKAN_NAMA)?$kunj->TKL_ASAL_RUJUKAN_NAMA:'',
					'tkl_id_kunj_sync' => !empty($kunj->TKL_ID_KUNJ_SYNC)?$kunj->TKL_ID_KUNJ_SYNC:'',
					'noreg_sync' => !empty($kunj->NOREG_SYNC)?$kunj->NOREG_SYNC:'',
					'tkl_dr_perujuk' => !empty($kunj->TKL_DR_PERUJUK)?$kunj->TKL_DR_PERUJUK:'',
					'tkl_dr_perujuk_kode' => !empty($kunj->TKL_DR_PERUJUK_KODE)?$kunj->TKL_DR_PERUJUK_KODE:'',
					'tkl_no_surat_rujukan' => !empty($kunj->TKL_NO_SURAT_RUJUKAN)?$kunj->TKL_NO_SURAT_RUJUKAN:'',
					'mst_instalasi_mins_kode' => !empty($kunj->MST_INSTALASI_MINS_KODE)?$kunj->MST_INSTALASI_MINS_KODE:'',
					'mst_instalasi_mins_nama' => !empty($kunj->MST_INSTALASI_MINS_NAMA)?$kunj->MST_INSTALASI_MINS_NAMA:'',
					'tkl_catatan' => !empty($kunj->TKL_CATATAN)?$kunj->TKL_CATATAN:'',
					'tkl_no_sod_rs' => !empty($kunj->SOD)?$kunj->SOD:'',
					'twol_keterangan_shk' => !empty($kunj->KETERANGAN_SHK)?$kunj->KETERANGAN_SHK:'',
				);

				$data_pasien = array();
				$pasien = $ci->reg_penunjang_model->dataPasienSimlis($kunj->TKL_MP_NORM);
				if(!empty($pasien)){
					$data_pasien = array(
						"mp_norm" => !empty($pasien->MPAS_NORM)?$pasien->MPAS_NORM:'',
						"mp_norm_lain" => !empty($pasien->MPAS_NORM_LAIN)?$pasien->MPAS_NORM_LAIN:'',
						"mp_tgl_daftar" => !empty($pasien->TGL_DAFTAR)?$pasien->TGL_DAFTAR:'',
						"mp_nama" => !empty($pasien->MPAS_NAMA)?$pasien->MPAS_NAMA:'',
						"mp_tempat_lahir" => !empty($pasien->MPAS_TMP_LHR)?$pasien->MPAS_TMP_LHR:'',
						"mp_tgl_lahir" => !empty($pasien->TGL_LAHIR)?$pasien->TGL_LAHIR:'',
						"mp_gender" => !empty($pasien->MPAS_GENDER)?$pasien->MPAS_GENDER:'',
						"mp_notelp" => !empty($pasien->MPAS_NOTELP)?$pasien->MPAS_NOTELP:'',
						"mp_no_identitas" => !empty($pasien->MPAS_NOIDENT)?$pasien->MPAS_NOIDENT:'',
						"mp_status_wni" => !empty($pasien->MPAS_STATUS_WNI)?$pasien->MPAS_STATUS_WNI:'1',
						"mp_alamat" => !empty($pasien->MPAS_ALAMAT)?$pasien->MPAS_ALAMAT:'',
						"mp_rt" => !empty($pasien->MPAS_RT)?$pasien->MPAS_RT:'',
						"mp_rw" => !empty($pasien->MPAS_RW)?$pasien->MPAS_RW:'',
						"mp_kodepos" => !empty($pasien->MPAS_KODEPOS)?$pasien->MPAS_KODEPOS:'',
						"mst_negara_mn_kode" => !empty($pasien->REF_NEGARA_RNE_KODE)?$pasien->REF_NEGARA_RNE_KODE:null,
						"mst_provinsi_mprov_kode" => !empty($pasien->REF_PROPINSI_RPR_KODE)?$pasien->REF_PROPINSI_RPR_KODE:null,
						"mst_kotakab_mko_kode" => !empty($pasien->REF_KOTAKAB_RKO_KODE)?$pasien->REF_KOTAKAB_RKO_KODE:null,
						"mst_kecamatan_mkec_kode" => !empty($pasien->REF_KECAMATAN_RKC_KODE)?$pasien->REF_KECAMATAN_RKC_KODE:null,
						"mst_kelurahan_mkel_kode" => !empty($pasien->REF_KELURAHAN_RKL_KODE)?$pasien->REF_KELURAHAN_RKL_KODE:null,
						"ref_marital_status_rma_id" => !empty($pasien->REF_MARITAL_RMA_KODE)?$pasien->REF_MARITAL_RMA_KODE:null,
						"ref_agama_rag_id" => !empty($pasien->REF_AGAMA_RAG_KODE)?$pasien->REF_AGAMA_RAG_KODE:null,
						"ref_pendidikan_rpend_id" => !empty($pasien->REF_PENDIDIKAN_RPE_KODE)?$pasien->REF_PENDIDIKAN_RPE_KODE:null,
						"ref_pekerjaan_rpek_id" => !empty($pasien->REF_PEKERJAAN_RPK_KODE)?$pasien->REF_PEKERJAAN_RPK_KODE:null,
						"ref_golongan_darah_rgd_kode" => !empty($pasien->REF_GOLDAR_RGD_KODE)?$pasien->REF_GOLDAR_RGD_KODE:null,
						"mp_email" => !empty($pasien->MPAS_EMAIL)?$pasien->MPAS_EMAIL:null
					);
				}

				$data_tindakan = array();
				$tindakan = $ci->reg_penunjang_model->dataTindakanSimlis($idKunj, IS_SIMLIS_ONLY);
				if(!empty($tindakan)){
					foreach ($tindakan as $row) {
						$data_tindakan[] = array(
							"twol_mp_norm" => !empty($kunj->TKL_MP_NORM)?$kunj->TKL_MP_NORM:'',
							"twol_tgl_order" => !empty($kunj->TKL_TANGGAL)?$kunj->TKL_TANGGAL:'',
							"twol_no_sid_sync" => !empty($kunj->SOD)?$kunj->SOD:'',
							"twol_sid_rs" => !empty($row->SAMPLE_RS)?$row->SAMPLE_RS:'',
							"mst_instalasi_mins_kode_asal" => !empty($kunj->TKL_ASAL_RUJUKAN)?$kunj->TKL_ASAL_RUJUKAN:'',
							"twol_nama_instalasi_asal" => '',
							"mst_instalasi_mins_kode_lab" => !empty($kunj->MST_INSTALASI_MINS_KODE)?$kunj->MST_INSTALASI_MINS_KODE:'',
							"mst_produk_lis_mpl_kode" => !empty($row->KODE_PRODUK)?$row->KODE_PRODUK:'',
							"nama_tindakan" =>  !empty($row->NAMA_PRODUK)?$row->NAMA_PRODUK:'',
							"twol_keterangan_lain" =>  !empty($row->KETERANGAN)?$row->KETERANGAN:'',
							"ref_grup_prod_lis_rgpl_id" => '',
							"twol_is_cito" => !empty($row->IS_CITO)?$row->IS_CITO:'0',
							"twol_is_batal" => !empty($row->IS_BATAL)?$row->IS_BATAL:'0',
							"twol_ket_batal" => !empty($row->KET_BATAL)?$row->KET_BATAL:'',
							"twol_tgl_verif" => !empty($row->TGL_VERIF)?$row->TGL_VERIF:''
						);
					}
				}
				if(!empty($data_tindakan)){
					$dataRequest = array(
						'pasien' => $data_pasien,
						'kunjungan' => $data_kunjungan,
						'tindakan' => $data_tindakan
					);
					$log[] = $dataRequest;
					$url = WS_SIMPLIS.'/trans_kunj_lab';
					try {
						$ci->load->library('rest');
						Requests::register_autoloader();
						$header = array(
							'Accept' => 'application/json'
						);
						$request = Requests::post($url, $header, $dataRequest);
						$log[] = $request;
						if ($request->status_code == 200) {
							if (!empty($request->body)) {
								$body = $request->body;
								if (json_decode($body)) {
									$response = json_decode($body);
									$log[] = $response;
									if(isset($response->status) && $response->status == '1'){
										$status = 1;
										$message = 'Berhasil kirim order';
									}else{
										$message = 'Gagal kirim order';
										$message .= "#".json_encode($response)."#".json_encode($dataRequest)."#";
									}							
								} else {
									$log[] = 'Response format json salah';
									$message = 'Response format json salah';
								}
							} else {
								$log[] = 'Tidak ada response dari service';
								$message = 'Tidak ada response dari service';
							}
						} else {
							$log[] = 'Gagal request code ' . $request->status_code;
							$message = 'Gagal request code ' . $request->status_code;
						}
					} catch (Exception $exc) {
						$log[] = $exc->getMessage();
						$message = 'Gagal request';
					}
					$statusKirim = '2';
					if($status == 1){
						$statusKirim = '1';
					}
					$dataLog = array(
						'TFSLIS_NAMA_FILE' => NULL,
						'TFSLIS_JENIS' => $jenisOrder,
						'TFSLIS_STATUS' => $statusKirim,
						'TFSLIS_LOKASI_FILE' => NULL,
						'TFSLIS_USERUPDATE' => $userid,
						'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
						'TFSLIS_NOREG' => !empty($kunj->NOREG_SYNC)?$kunj->NOREG_SYNC:'',
						'TFSLIS_NOMR' => !empty($kunj->TKL_MP_NORM)?$kunj->TKL_MP_NORM:'',
						'TFSLIS_KETERANGAN' => substr($message, 0, 999),
						'MST_VENDOR_APP_MVA_KODE' => VENDOR_SIMLIS
					);
					$ci->reg_penunjang_model->logFileSharingByVendorByAlat($dataLog);
				}else{
					$status = 1;
					$log[] = 'Tidak ada tindakan yang dikirim';
					$message = 'Tidak ada tindakan yang dikirim';
				}
			}else{
				$message = 'Data kunjungan tidak ditemukan';	
			}
		} else {
			$message = 'Identitas kunjungan kosong';
		}
		$result = array(
			'status' => $status,
			'message' => $message,
			'log' => $log
		);
		return $result;
	}

}

if (!function_exists('cancelOrderSimlis')) {

	function cancelOrderSimlis($idKunj = '', $alasan = '', $userid = '') {
		$status = 0;
		$message = '';
		$log = array();
		if (!empty($idKunj)) {
			$ci = & get_instance();
			$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
			$dataRequest = array(
				'tkl_id_kunj_sync' => $idKunj,
				'alasan_batal' => $alasan
			);
			$log[] = $dataRequest;
			$url = WS_SIMPLIS.'/trans_kunj_lab';
			try {
				$ci->load->library('rest');
				Requests::register_autoloader();
				$header = array(
					'Accept' => 'application/json'
				);
				$request = Requests::put($url, $header, $dataRequest);
				$log[] = $request;
				if ($request->status_code == 200) {
					if (!empty($request->body)) {
						$body = $request->body;
						if (json_decode($body)) {
							$response = json_decode($body);
							$log[] = $response;
							if(isset($response->status) && $response->status == '1'){
								$status = 1;
								$message = 'Berhasil kirim cancel';
							}else{
								$message = 'Gagal kirim cancel';
							}
						} else {
							$log[] = 'Response format json salah';
							$message = 'Response format json salah';
						}
					} else {
						$log[] = 'Tidak ada response dari service';
						$message = 'Tidak ada response dari service';
					}
				} else {
					$log[] = 'Gagal request code ' . $request->status_code;
					$message = 'Gagal request code ' . $request->status_code;
				}
			} catch (Exception $exc) {
				$log[] = $exc->getMessage();
				$message = 'Gagal request';
			}
			$statusKirim = '2';
			if($status == 1){
				$statusKirim = '1';
			}
			$noReg = NULL;
			$noRm = NULL;
			$kunj = $ci->reg_penunjang_model->dataKunjunganSimlis($idKunj);
			if (!empty($kunj)) {
				$noReg = !empty($kunj->NOREG_SYNC)?$kunj->NOREG_SYNC:NULL;
				$noRm = !empty($kunj->TKL_MP_NORM)?$kunj->TKL_MP_NORM:NULL;
			}
			$dataLog = array(
				'TFSLIS_NAMA_FILE' => NULL,
				'TFSLIS_JENIS' => '4',
				'TFSLIS_STATUS' => $statusKirim,
				'TFSLIS_LOKASI_FILE' => NULL,
				'TFSLIS_USERUPDATE' => $userid,
				'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunj,
				'TFSLIS_NOREG' => $noReg,
				'TFSLIS_NOMR' => $noRm,
				'TFSLIS_KETERANGAN' => substr($message, 0, 999),
				'MST_VENDOR_APP_MVA_KODE' => VENDOR_SIMLIS
			);
			$ci->reg_penunjang_model->logFileSharingByVendorByAlat($dataLog);
		} else {
			$message = 'Identitas kunjungan kosong';
		}
		$result = array(
			'status' => $status,
			'message' => $message,
			'log' => $log
		);
		return $result;
	}

}

if (!function_exists('cetak_radiologi_pdf')) {
	function cetak_radiologi_pdf($idHasil = '', $idDetWo = '', $ttd = 1) {
		$html = '';
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/pelayanan_penunjang_model');
		if (!empty($idHasil) && !empty($idDetWo)) {
			$ci->load->library('Pdf');
			$hasil = $ci->pelayanan_penunjang_model->printRadioligi($idHasil);
			if ($hasil !== NULL) {
				$hasilVitalSign = $ci->pelayanan_penunjang_model->dataCetakVitalSignByTindakan($idDetWo);
				$keteranganKlinis = !empty($hasil->KETERANGAN_KLINIS) ? trim(str_replace('<', "&lt;", $hasil->KETERANGAN_KLINIS)) : '-';
				$uraian = !empty($hasil->DTHPRKS_RKURAI_DESC) ? trim(str_replace('<', "&lt;", $hasil->DTHPRKS_RKURAI_DESC)) : '-';
				$kesan = !empty($hasil->DTHPRKS_RKKESAN_DESC) ? trim(str_replace('<', "&lt;", $hasil->DTHPRKS_RKKESAN_DESC)) : '-';
				$jumlahRow = 0;
				//keterangan klinis
				$stringDataKlinis = '';
				$dataKlinis = str_replace("\n", '<br/>', $keteranganKlinis);
				if (substr($dataKlinis, strlen($dataKlinis) - 5, 5) == '<br/>') {
					$dataKlinis .= substr($dataKlinis, 0, strlen($dataKlinis) - 5);
				}
				$stringDataKlinis .= $dataKlinis;
				$arrKlinis = explode("<br/>", $dataKlinis);
				foreach ($arrKlinis as $value) {
					$splitWord = wordwrap($value, 130, '||');
					$arrSplit = explode('||', $splitWord);
					foreach ($arrSplit as $row) {
						if (!empty($row)) {
							$jumlahRow++;
						}
					}
				}
				//end klinis
				//vital sgin
				$strStatusVitalSign = '';
				$strVitalSign = '';
				if ($hasilVitalSign != NULL) {
					$strStatusVitalSign = 'Dilakukan';
					$no = 0;
					foreach ($hasilVitalSign as $vs) {
						$no++;
						$namaWaktuPeriksa = !empty($vs->NAMA_WAKTU_PERIKSA) ? $vs->NAMA_WAKTU_PERIKSA : '';
						$keadaanUmum = !empty($vs->KEADAAN_UMUM) ? str_replace('<', "&lt;", $vs->KEADAAN_UMUM) : '';
						$tekananDarah = !empty($vs->TEKANAN_DARAH) ? $vs->TEKANAN_DARAH : '';
						$frekNadi = !empty($vs->FREK_NADI) ? $vs->FREK_NADI : '';
						$frekNafas = !empty($vs->FREK_NAFAS) ? $vs->FREK_NAFAS : '';
						$namaVital = !empty($vs->NAMA_VITAL) ? $vs->NAMA_VITAL : '';
						$skorAwal = $vs->SKOR_AWAL != NULL ? $vs->SKOR_AWAL : '';
						$skorAkhir = $vs->SKOR_AKHIR != NULL ? $vs->SKOR_AKHIR : '';
						if ($no == 1) {
							$strVitalSign .= $no . '. ' . $namaWaktuPeriksa . ' = ';
						} else {
							$strVitalSign .= '<br/>' . $no . '. ' . $namaWaktuPeriksa . ' = ';
						}
						$strVitalSign .= 'KU : ' . $keadaanUmum . ', &nbsp; T : ' . $tekananDarah . ', &nbsp; N: ' . $frekNadi . ', &nbsp; RR : ' . $frekNafas . '';
						if (!empty($namaVital)) {
							$strVitalSign .= '&nbsp;Vital Sign : ' . $namaVital . ' (' . $skorAwal . ' - ' . $skorAkhir . ')';
						} else {
							$strVitalSign .= '&nbsp;Vital Sign :';
						}
						$jumlahRow++;
					}
				} else {
					$strStatusVitalSign = 'Tidak Dilakukan';
					$strVitalSign = '<br>';
					$jumlahRow++;
				}
				//end vital sign
				//kesan
				$stringUraian = '';
				$dataUraian = str_replace("\n", '<br/>', $uraian);
				if (substr($dataUraian, strlen($dataUraian) - 5, 5) == '<br/>') {
					$dataUraian .= substr($dataUraian, 0, strlen($dataUraian) - 5);
				}
				$stringUraian .= $dataUraian;
				$arrUraian = explode("<br/>", $dataUraian);
				foreach ($arrUraian as $value) {
					$splitWord = wordwrap($value, 130, '||');
					$arrSplit = explode('||', $splitWord);
					foreach ($arrSplit as $row) {
						if (!empty($row)) {
							$jumlahRow++;
						}
					}
				}
				//uraian
				$stringKesan = '';
				$dataKesan = str_replace("\n", '<br/>', $kesan);
				if (substr($dataKesan, strlen($dataKesan) - 5, 5) == '<br/>') {
					$dataKesan .= substr($dataKesan, 0, strlen($dataKesan) - 5);
				}
				$stringKesan .= $dataKesan;
				$arrKesan = explode("<br/>", $dataKesan);
				foreach ($arrKesan as $value) {
					$splitWord = wordwrap($value, 130, '||');
					$arrSplit = explode('||', $splitWord);
					foreach ($arrSplit as $row) {
						if (!empty($row)) {
							$jumlahRow++;
						}
					}
				}
				//jarak
				$space = 1;
				if ($jumlahRow < 29) {
					$space = intval((29 - $jumlahRow) / 4);
				} else {
					$space = 0;
				}
				$strSpace = '';
				for ($i = 0; $i < $space; $i++) {
					$strSpace .= '<br>';
				}
				$data = array(
					'NO_REG' => $hasil->THPRKS_NOREG != NULL ? $hasil->THPRKS_NOREG : '-',
					'NO_RM' => $hasil->THPRKS_NOMR != NULL ? $hasil->THPRKS_NOMR : '-',
					'TGL_HASIL' => $hasil->DTHPRKS_TGL != NULL ? $hasil->DTHPRKS_TGL : '-',
					'TGL_VERIF_HASIL' => $hasil->TGL_VERIF_HASIL != NULL ? $hasil->TGL_VERIF_HASIL : '',
					'KETERANGAN_KLINIS' => $stringDataKlinis . $strSpace,
					'STATUS_VITAL_SIGN' => $strStatusVitalSign, // . '#' . $space . '#' . $jumlahRow,
					'DATA_VITAL_SIGN' => $strVitalSign . $strSpace,
					'URAIAN' => $stringUraian . $strSpace,
					'KESAN' => $stringKesan . $strSpace,
					'PHOTO' => $hasil->PHOTO != NULL ? $hasil->PHOTO : '',
					'NAMA_PASIEN' => $hasil->MPAS_NAMA != NULL ? $hasil->MPAS_NAMA : '-',
					'SEX' => $hasil->MPAS_GENDER == 'L' ? 'Laki-laki' : 'Perempuan',
					'TGL_LAHIR' => $hasil->MPAS_TGL_LHR != NULL ? $hasil->MPAS_TGL_LHR : '',
					'UMUR' => $hasil->UMUR,
					'ALAMAT' => $hasil->ALAMAT_LENGKAP != NULL ? $hasil->ALAMAT_LENGKAP : '-',
					'DR_PENGIRIM' => ($hasil->DR_PENGIRIM != '  ' ? $hasil->DR_PENGIRIM : '-'),
					'RUANG_POLI' => $hasil->RUANG_POLI != NULL ? $hasil->RUANG_POLI : '-',
					'RUJUKAN' => $hasil->PELAYANAN != NULL ? $hasil->PELAYANAN : '-',
					'KELAS' => $hasil->KELAS != NULL ? $hasil->KELAS : '-',
					'TGL_REG' => $hasil->TKPAS_TGL_REG != NULL ? $hasil->TKPAS_TGL_REG : '-',
					'KELAS' => $hasil->KELAS != NULL ? $hasil->KELAS : '-',
					'DR_KONS' => $hasil->DR_KONS != '  ' ? $hasil->DR_KONS : '-',
					'DR_PERIKSA' => $hasil->DR_PERIKSA != '  ' ? $hasil->DR_PERIKSA : '-',
					'NAMA_TINDAKAN' => $hasil->MPRO_NAMA != NULL ? $hasil->MPRO_NAMA : '-',
					'TGL_PRINT' => dateIndonesiaLable(tglsekarang())
				);
				$data['isEnableTtd'] = 1;
				if ($ttd != 1) {
					$data['isEnableTtd'] = 0;
				}
			} else {
				$data = array();
			}
			
			$infoRs = dataInfoRs();

			//Generate HTML 


			// $html .= '<br>';
			// $html .= '<table border="0">';
			// $html .= '<tr>';
			// $html .= '<td style="width: 30mm;text-align: left;">';
			// $html .= '<img src="' .base_url('assets/img/logo_kemenkes_2016.png'). '" style="height:80px;">';
			// $html .= '</td>';
			// $html .= '<td style="width: 130mm;line-height: 1px;">';
			// $html .= '<div style="text-align: center;font-size:18px;line-height:12px;"><b>KEMENTERIAN KESEHATAN RI</b></div>';
			// $html .= '<div style="text-align: center;font-size:15px;line-height:10px;"><b>DIREKTORAT JENDERAL PELAYANAN KESEHATAN</b></div>';
			// $html .= '<div style="text-align: center;font-size:15px;line-height:10px;"><b>' .$infoRs->MRS_NAMA .'</b></div>';
			// $html .= '<div style="font-size: 10px;text-align: center;line-height: 10px;">';
			// $html .=  $infoRs->MRS_ALAMAT .' Telepone : ' .$infoRs->MRS_TELP1 .' Fax : ' .$infoRs->MRS_FAX1 .' <br>';
			// $html .= 'Email : <span style="color:#067AD1;">' .$infoRs->MRS_EMAIL .'</span> ';
			// $html .= 'website : <span style="color:#067AD1;">' .$infoRs->MRS_WEBSITE .'</span><br>';
			// $html .= '</div>';
			// $html .= '</td>';
			// $html .= '<td style="width: 30mm;text-align: right;">';
			// $html .= '<img src="' .base_url('assets/img/logo.png') .'"  style="height:80px;">';
			// $html .= '</td>';
			// $html .= '</tr>';
			// $html .= '</table>';
			// $html .= '<br>';

			$html .= "<br>";
	        $html .= '<table border="0">';
	        $html .= '<tr>';
	        $html .= '<td style="width: 60mm;text-align: left;">';
	        $html .= '<img src="/assets/img/'.APP_LOGO2.'" style="height:80px;">';
	        $html .= '</td>';
	        $html .= '<td style="width: 10mm;text-align: right;">';
	        $html .= '';
	        $html .= '</td>';
	        $html .= '<td style="width: 130mm;line-height: 1px;">';
	        $html .= '<br>';
	        $html .= '<div style="text-align: left;font-size:15px;line-height:10px;"><b>' .$infoRs->MRS_NAMA .'</b></div>';
	        $html .= '<div style="font-size: 12px;text-align: left;line-height: 13px;">';
	        $html .= $infoRs->MRS_ALAMAT .' Telp : ' .$infoRs->MRS_TELP1 .' Fax : ' .$infoRs->MRS_FAX1;
	        $html .= '<br>Email : <span style="color:#067AD1;">' .$infoRs->MRS_EMAIL .'</span> ';
	        $html .= '<br>website : <span style="color:#067AD1;">' .$infoRs->MRS_WEBSITE .'</span>';
	        $html .= '</div>';
	        $html .= '</td>';
	        $html .= '</tr>';
	        $html .= '</table>';
	        $html .= '<br />';
			
			$html .= '<table border="0">
			<thead>
			<tr>
			<td colspan="4" style="text-align: center"><b>HASIL PEMERIKSAAN</b></td>
			</tr>
			<tr>
			<td colspan="4" style="text-align: center"><b>Rajal Radiologi / '.$data['NAMA_TINDAKAN'] .'</b></td>
			</tr>
			<tr>
			<td colspan="4">&nbsp;</td>
			</tr>
			<tr>
			<td class="label-td">No. Reg</td>
			<td class="isi-td">: ' .$data['NO_REG'] . '</td>
			<td class="label-td">Rujukan</td>
			<td class="isi-td">: ' .$data['RUJUKAN'] . '</td>
			</tr>
			<tr>
			<td class="label-td">No RM</td>
			<td class="isi-td">: ' .$data['NO_RM'] . '</td>
			<td class="label-td">Ruang Rawat/ Poli</td>
			<td class="isi-td">: ' .$data['RUANG_POLI'] .'</td>
			</tr>
			<tr>
			<td class="label-td">Nama</td>
			<td class="isi-td">: ' . $data['NAMA_PASIEN'] .'</td>
			<td class="label-td">Kelas</td>
			<td class="isi-td">: ' . $data['KELAS'] . '</td>
			</tr>
			<tr>
			<td class="label-td">Sex / Tanggal Lahir</td>
			<td class="isi-td">: '. $data['SEX'] .' / ' .$data['TGL_LAHIR'] . '</td> 
			<td class="label-td">Tanggal Pendaftaran</td>
			<td class="isi-td">: '. $data['TGL_REG'] .'</td>
			</tr>
			<tr>
			<td class="label-td">Dr. Pengirim</td>
			<td class="isi-td">: '. $data['DR_PENGIRIM'] .'</td>   
			<td class="label-td">Tanggal Hasil</td>
			<td class="isi-td">: '. $data['TGL_HASIL'] .'</td>
			</tr>
			<tr>
			<td class="label-td bottomBorder">Alamat</td>
			<td class="isi-td bottomBorder">: '. $data['ALAMAT'] .'</td>   
			<td class="label-td bottomBorder">Tanggal Verif Hasil</td>
			<td class="isi-td bottomBorder">: '. $data['TGL_VERIF_HASIL'] .'</td>
			</tr>
			<tr>
			<td class="label-td">&nbsp;</td>
			<td class="isi-td">&nbsp;</td>
			<td class="label-td">&nbsp;</td>
			<td class="isi-td">&nbsp;</td>
			</tr>
			</thead>
			<tbody>
			<tr>
			<td colspan="4" class="bottomBorder"><b>Keterangan Klinis</b></td>
			</tr>
			<tr>
			<td colspan="4" class="tulisan">' .$data['KETERANGAN_KLINIS'] . '</td>
			</tr>
			<tr>
			<td colspan="4" class="bottomBorder"><b>Vital Sign & Assesment Nyeri (<i>' .$data['STATUS_VITAL_SIGN'] . '</i>)</b></td>
			</tr>
			<tr>
			<td colspan="4" class="tulisan">' .$data['DATA_VITAL_SIGN'] . '</td>
			</tr>
			<tr>
			<td colspan="4" class="bottomBorder"><b>Uraian Hasil Pemeriksaan</b></td>
			</tr>
			<tr>
			<td colspan="4" class="tulisan">' .$data['URAIAN'] . '</td>
			</tr>
			<tr>
			<td colspan="4" class="bottomBorder"><b>Kesan</b></td>
			</tr>
			<tr>
			<td colspan="4" class="tulisan">' .$data['KESAN'] . '</td>
			</tr>
			<tr>
			<td colspan="4" class="tulisan"></td>
			</tr>
			<tr>
			<td colspan="4">
			Catatan:
			<br>&nbsp;&nbsp;Jika sekiranya ada keraguan tentang hasil 
			<br>&nbsp;&nbsp;pemeriksaan diharap segera menghubungi 
			<br>&nbsp;&nbsp;Instalasi Radiologi ' . $data['RS_NAMA'] . '
			</td>
			</tr>';

			if (isset($isEnableTtd) && $isEnableTtd == 1) {
				if (IS_RESINEN_RADIOLOGI == '1') {
					
					$html .= '
					<tr>
					<td colspan="4">
					<table>
					<tr>
					<td style="width: 40%; text-align: center">
					&nbsp;<br>
					Ahli/Konsulen Radiologi
					<br>
					<br>
					<br>
					<br>
					'. $data['DR_KONS'] . '
					</td>
					<td style="width: 20%; text-align: center">
					</td>
					<td style="width: 40%; text-align: center">
					' .$data['RS_KOTA'] .','. $data['TGL_PRINT'] . '<br>
					Pemeriksa/Residen
					<br>
					<br>
					<br>
					<br>
					'.$data['DR_PERIKSA'] .'
					</td>
					</tr>
					</table>
					</td>
					</tr>';
					
				} else {
					$html .= '
					<tr>
					<td colspan="4">
					<table>
					<tr>
					<td style="width: 40%; text-align: center">
					&nbsp;<br>
					</td>
					<td style="width: 20%; text-align: center">
					</td>
					<td style="width: 40%; text-align: center">
					' .$data['RS_KOTA'] . ','. $data['TGL_PRINT'] . '<br>
					Ahli/Konsulen Radiologi
					<br>
					<br>
					<br>
					<br>
					'. $data['DR_KONS'] .' 
					</td>
					</tr>
					</table>
					</td>
					</tr>';
				}
			}
			$html .= '</tbody></table>';
		}
		return $html;
	}
}


if (!function_exists('LabelSIDTSCDouble')) {
	function LabelSIDTSCDouble($dataStringCetak, $strAdd = '', $jenisTabung = '', $strLabelTindakan = '', $sodAd = '', $isCito = '0') {
		$arrData = explode('#', $dataStringCetak);
		$sampleBarcode = $arrData[0];
		$sampleLabel = $arrData[1];
		if(!empty($sodAd)){
			$sampleBarcode .= $sodAd;
			$sampleLabel .= $sodAd;
		}
		
		if(!empty($isCito) && $isCito == '1'){
			$sampleLabel .= " (C)";
		}

		$content = '';
		$content .= 'SIZE 100 mm,25 mm' . "\n"; //ukuran kertas
		$content .= 'DIRECTION 1' . "\n";

		$content .= 'CLS' . "\n";
		$content .= 'TEXT 20,28,"0",0,10,10,"' . strval($sampleLabel) . '"' . "\n";
		if (!empty($jenisTabung)) {
			$content .= 'TEXT 270,28,"0",0,10,10,"' . $jenisTabung . '"' . "\n";
		}
		$content .= 'BARCODE 20,56,"128",70,0,0,2,2,"' . strval($sampleBarcode) . '"' . "\n";
		if(empty($strLabelTindakan)){
			$content .= 'TEXT 325,56,"0",0,30,30,"' . $strAdd . '"' . "\n";
		}
		$content .= 'TEXT 20,130,"0",0,8,8,"' . strval($arrData[3]) . '"' . "\n";
		$content .= 'TEXT 210,130,"0",0,8,8,"' . substr(strval($arrData[4]), 0, 18) . '"' . "\n";
		$content .= 'TEXT 20,152,"0",0,10,10,"' . strval($arrData[5]) . '"' . "\n";
		$content .= 'TEXT 20,181,"0",0,8,8,"' . strval($arrData[6]) . '"' . "\n";
		$content .= 'TEXT 210,181,"0",0,8,8,"' . strval($arrData[2]) . '"' . "\n";

		if(!empty($strLabelTindakan)){
			$arrLabelTindakan = explode('#', $strLabelTindakan);

			$loopLine = 56;
			$strLT = "";
			$conterLT = 0;
			$resetLT = 3;
			$loopLineX = 215;
			if(!empty($sodAd)){
				$loopLineX = 265;
				$resetLT = 2;
			}
			for ($i = 0; $i < count($arrLabelTindakan); $i++) { 
				if(empty($strLT)){
					$strLT .= $arrLabelTindakan[$i];
				}else{
					$strLT .= ", ".$arrLabelTindakan[$i];
				}
				$conterLT++;
				if($conterLT >= $resetLT){
					$content .= 'TEXT '.$loopLineX.','.$loopLine.',"0",0,7,7,"' . substr(strval($strLT), 0, 19) . '"' . "\n";
					$strLT = "";
					$conterLT = 0;
					$loopLine += 18;
				}
			}
			$content .= 'TEXT '.$loopLineX.','.$loopLine.',"0",0,7,7,"' . substr(strval($strLT), 0, 19) . '"' . "\n";
		}

		$content .= 'TEXT 450,28,"0",0,10,10,"' . strval($sampleLabel) . '"' . "\n";
		if (!empty($jenisTabung)) {
			$content .= 'TEXT 700,28,"0",0,10,10,"' . $jenisTabung . '"' . "\n";
		}
		$content .= 'BARCODE 450,56,"128",70,0,0,2,2,"' . strval($sampleBarcode) . '"' . "\n";
		if(empty($strLabelTindakan)){
			$content .= 'TEXT 745,56,"0",0,30,30,""' . "\n";
		}
		$content .= 'TEXT 450,130,"0",0,8,8,"' . strval($arrData[3]) . '"' . "\n";
		$content .= 'TEXT 640,130,"0",0,8,8,"' . substr(strval($arrData[4]), 0, 18) . '"' . "\n";
		$content .= 'TEXT 450,152,"0",0,10,10,"' . strval($arrData[5]) . '"' . "\n";
		$content .= 'TEXT 450,181,"0",0,8,8,"' . strval($arrData[6]) . '"' . "\n";
		$content .= 'TEXT 640,181,"0",0,8,8,"' . strval($arrData[2]) . '"' . "\n";

		if(!empty($strLabelTindakan)){
			$arrLabelTindakan = explode('#', $strLabelTindakan);

			$loopLine = 56;
			$strLT = "";
			$conterLT = 0;
			$resetLT = 3;
			$loopLineX = 645;
			if(!empty($sodAd)){
				$loopLineX = 695;
				$resetLT = 2;
			}
			for ($i = 0; $i < count($arrLabelTindakan); $i++) { 
				if(empty($strLT)){
					$strLT .= $arrLabelTindakan[$i];
				}else{
					$strLT .= ", ".$arrLabelTindakan[$i];
				}
				$conterLT++;
				if($conterLT >= $resetLT){
					$content .= 'TEXT '.$loopLineX.','.$loopLine.',"0",0,7,7,"' . substr(strval($strLT), 0, 19) . '"' . "\n";
					$strLT = "";
					$conterLT = 0;
					$loopLine += 19;
				}
			}
			$content .= 'TEXT '.$loopLineX.','.$loopLine.',"0",0,7,7,"' . substr(strval($strLT), 0, 19) . '"' . "\n";
		}

		$content .= 'PRINT 1,1' . "\n";
		return $content;
	}
}

if (!function_exists('LabelSIDTSC')) {
	function LabelSIDTSC($dataStringCetak, $strAdd = '', $jenisTabung = '', $strLabelTindakan = '', $sodAd = '', $isCito = '0') {
		$arrData = explode('#', $dataStringCetak);
		$sampleBarcode = $arrData[0];
		$sampleLabel = $arrData[1];
		if(!empty($sodAd)){
			$sampleBarcode .= $sodAd;
			$sampleLabel .= $sodAd;
		}

		if(!empty($isCito) && $isCito == '1'){
			$sampleLabel .= " (C)";
		}
		$content = '';
		$content .= 'SIZE 52 mm,25 mm' . "\n"; //ukuran kertas
		$content .= 'DIRECTION 1' . "\n";

		$content .= 'CLS' . "\n";
		$content .= 'TEXT 30,28,"0",0,10,10,"' . strval($sampleLabel) . '"' . "\n";
		if (!empty($jenisTabung)) {
			$content .= 'TEXT 300,28,"0",0,10,10,"' . $jenisTabung . '"' . "\n";
		}
		$content .= 'BARCODE 30,56,"128",70,0,0,2,2,"' . strval($sampleBarcode) . '"' . "\n";
		if(empty($strLabelTindakan)){
			$content .= 'TEXT 325,56,"0",0,30,30,"' . $strAdd . '"' . "\n";
		}
		$content .= 'TEXT 30,130,"0",0,8,8,"' . strval($arrData[3]) . '"' . "\n";
		$content .= 'TEXT 220,130,"0",0,8,8,"' . substr(strval($arrData[4]), 0, 18) . '"' . "\n";
		$content .= 'TEXT 30,152,"0",0,10,10,"' . strval($arrData[5]) . '"' . "\n";
		$content .= 'TEXT 30,181,"0",0,8,8,"' . strval($arrData[6]) . '"' . "\n";
		$content .= 'TEXT 220,181,"0",0,8,8,"' . strval($arrData[2]) . '"' . "\n";

		if(!empty($strLabelTindakan)){
			$arrLabelTindakan = explode('#', $strLabelTindakan);

			$loopLine = 56;
			$strLT = "";
			$conterLT = 0;
			$resetLT = 3;
			$loopLineX = 225;
			if(!empty($sodAd)){
				$loopLineX = 270;
				$resetLT = 2;
			}
			for ($i = 0; $i < count($arrLabelTindakan); $i++) { 
				if(empty($strLT)){
					$strLT .= $arrLabelTindakan[$i];
				}else{
					$strLT .= ", ".$arrLabelTindakan[$i];
				}
				$conterLT++;
				if($conterLT >= $resetLT){
					$content .= 'TEXT '.$loopLineX.','.$loopLine.',"0",0,7,7,"' . substr(strval($strLT), 0, 19) . '"' . "\n";
					$strLT = "";
					$conterLT = 0;
					$loopLine += 18;
				}
			}
			$content .= 'TEXT '.$loopLineX.','.$loopLine.',"0",0,7,7,"' . substr(strval($strLT), 0, 19) . '"' . "\n";
		}

		$content .= 'PRINT 1,1' . "\n";
		return $content;
	}
}

if (!function_exists('LabelSID')) {
	function LabelSID($dataStringCetak, $strAdd = '', $jenisTabung = '', $strLabelTindakan = '', $sodAd = '', $isCito = '0') {
		$arrData = explode('#', $dataStringCetak);
		$sampleBarcode = $arrData[0];
		$sampleLabel = $arrData[1];
		if(!empty($sodAd)){
			$sampleBarcode .= $sodAd;
			$sampleLabel .= $sodAd;
		}
		
		if(!empty($isCito) && $isCito == '1'){
			$sampleLabel .= " (C)";
		}
		$stringX = "~NORMAL\n";
		$stringX .= "~DENSITY;15\n";
		$stringX .= "~PAPER;PORTRAIT\n";
		$stringX .= "~CREATE;LABELSID;288\n";

		$stringX .= "BARCODE\n";
		$stringX .= "C128C;XRD2:2:4:4:6:6:8:8;H6;1.6;1\n";
		$stringX .= "*" . strval($sampleBarcode) . "*\n"; //SID kiri
		$stringX .= "STOP\n";

		$stringX .= "BARCODE\n";
		$stringX .= "C128C;XRD2:2:4:4:6:6:8:8;H6;1.6;22\n";
		$stringX .= "*" . strval($sampleBarcode) . "*\n"; //SID kanan
		$stringX .= "STOP\n";

		$stringX .= "FONT;FACE 93952;BOLD 0\n";
		$stringX .= "ALPHA\n";

		$stringX .= "C15;1.2;1;0;0;*" . strval($sampleLabel) . "*\n"; //SID kiri
		if (!empty($jenisTabung)) {
			$stringX .= "C15;1.2;15;0;0;*" . strval($jenisTabung) . "*\n"; //SID kiri
		}
		if(!empty($strAdd)){
			$stringX .= "3.4;16;3;3;*".$strAdd."*\n"; //Label A
		}else if(!empty($strLabelTindakan)){
			$arrLabelTindakan = explode('#', $strLabelTindakan);

			$maxKarakter = 15;
			$loopLine = 1.9;
			$strLT = "";
			$conterLT = 0;
			$resetLT = 3;
			$loopLineX = 10.5;
			if(!empty($sodAd)){
				$loopLineX = 12.5;
				$resetLT = 2;
			}
			for ($i = 0; $i < count($arrLabelTindakan); $i++) {
				if(strlen($strLT.",".$arrLabelTindakan[$i]) > $maxKarakter){
					$stringX .= "C17;".$loopLine.";".$loopLineX.";0;0;*" . substr(strval($strLT), 0, $maxKarakter) . "*\n"; //Kode Tindakan
					$strLT = "";
					$conterLT = 0;
					$loopLine += 0.6;
				}
				if(empty($strLT)){
					$strLT .= $arrLabelTindakan[$i];
				}else{
					$strLT .= ",".$arrLabelTindakan[$i];
				}
				$conterLT++;
				if($conterLT >= $resetLT){
					$stringX .= "C17;".$loopLine.";".$loopLineX.";0;0;*" . substr(strval($strLT), 0, $maxKarakter) . "*\n"; //Kode Tindakan
					$strLT = "";
					$conterLT = 0;
					$loopLine += 0.6;
				}
			}
			$stringX .= "C17;".$loopLine.";".$loopLineX.";0;0;*" . substr(strval($strLT), 0, $maxKarakter) . "*\n"; //Kode Tindakan
		}

		$stringX .= "C17;4.5;1;0;0;*" . strval($arrData[3]) . "*\n"; //No RM kiri
		$stringX .= "C19;4.5;10;0;0;*" . substr(strval($arrData[4]), 0, 18) . "*\n"; //Tgl Reg kiri
		$stringX .= "C15;5.3;1;0;0;*" . strval($arrData[5]) . "*\n"; //Nama kiri
		$stringX .= "C19;6.0;1;0;0;*" . strval($arrData[6]) . "*\n"; //Umur
		$stringX .= "C17;6.0;10;0;0;*" . strval($arrData[2]) . "*\n"; //rs kiri

		$stringX .= "C15;1.2;22;0;0;*" . strval($sampleLabel) . "*\n"; //SID kanan
		if (!empty($jenisTabung)) {
			$stringX .= "C15;1.2;35;0;0;*" . strval($jenisTabung) . "*\n"; //SID kiri
		}
		if(!empty($strAdd)){
			$stringX .= "3.4;37;3;3;*".$strAdd."*\n"; //Label A
		}else if(!empty($strLabelTindakan)){
			$arrLabelTindakan = explode('#', $strLabelTindakan);

			$maxKarakter = 15;
			$loopLine = 1.9;
			$strLT = "";
			$conterLT = 0;
			$resetLT = 3;
			$loopLineX = 31.5;
			if(!empty($sodAd)){
				$loopLineX = 33.5;
				$resetLT = 2;
			}
			for ($i = 0; $i < count($arrLabelTindakan); $i++) {
				if(strlen($strLT.",".$arrLabelTindakan[$i]) > $maxKarakter){
					$stringX .= "C17;".$loopLine.";".$loopLineX.";0;0;*" . substr(strval($strLT), 0, $maxKarakter) . "*\n"; //Kode Tindakan
					$strLT = "";
					$conterLT = 0;
					$loopLine += 0.6;
				}
				if(empty($strLT)){
					$strLT .= $arrLabelTindakan[$i];
				}else{
					$strLT .= ",".$arrLabelTindakan[$i];
				}
				$conterLT++;
				if($conterLT >= $resetLT){
					$stringX .= "C17;".$loopLine.";".$loopLineX.";0;0;*" . substr(strval($strLT), 0, $maxKarakter) . "*\n"; //Kode Tindakan
					$strLT = "";
					$conterLT = 0;
					$loopLine += 0.6;
				}
			}
			$stringX .= "C17;".$loopLine.";".$loopLineX.";0;0;*" . substr(strval($strLT), 0, $maxKarakter) . "*\n"; //Kode Tindakan
		}
		$stringX .= "C17;4.5;22;0;0;*" . strval($arrData[3]) . "*\n"; //No RM kanan
		$stringX .= "C19;4.5;31;0;0;*" . substr(strval($arrData[4]), 0, 18) . "*\n"; //Tgl reg kanan
		$stringX .= "C15;5.3;22;0;0;*" . strval($arrData[5]) . "*\n"; //Nama kanan
		$stringX .= "C19;6.0;22;0;0;*" . strval($arrData[6]) . "*\n"; //Umur
		$stringX .= "C17;6.0;31;0;0;*" . strval($arrData[2]) . "*\n"; //rs kanan

		$stringX .= "STOP\n";
		$stringX .= "END\n";
		$stringX .= "~EXECUTE;LABELSID\n";
		$stringX .= "~NORMAL\n";

		return $stringX;
	}
}