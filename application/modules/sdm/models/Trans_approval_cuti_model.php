<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_approval_cuti_model extends MY_Model {
	private $userSupervisorCuti;
	private $kodeStatusPegawaiPns;
	private $kodeStatusPegawaiCpns;
	private $kodeStatusPegawaiP3k;
	public $arrCutiTanpaEsign;

	public function __construct() {
		parent::__construct();
		
		// perlu pengecekan library session -> dipanggil oleh sign_callback_model.php (tidak menggunakan session)
		if (!class_exists('Session')) {
			$this->load->library('session');
		}

		// $cuti_db_trans untuk keperluan transaksi insert: 
		// dbInsertDetTransUsulanCuti dipanggil di trans_pengajuan_cuti_model agar bisa rollback
		$cuti_db_trans = $this->session->tempdata("cuti_db_trans");

		if(isset($cuti_db_trans)) {
			$this->db = $cuti_db_trans;
		} else {
			$this->db = $this->load->database('sdm', TRUE);
		}

		$this->kodeStatusPegawaiPns = STATUS_PNS;
		$this->kodeStatusPegawaiCpns = STATUS_CPNS;
		$this->kodeStatusPegawaiP3k = STATUS_P3K;

		$this->userSupervisorCuti = explode("|", USER_SUPERVISOR_CUTI);
		$this->arrCutiTanpaEsign = ARR_CUTI_TANPA_ESIGN;
		
	}

	public function getRefAlasanCuti() {
		$sql = "
			SELECT  RAC_KODE
				,RAC_NAMA
			FROM REF_ALASAN_CUTI
			WHERE
				RAC_ISAKTIF = '1'
		";
		$query = $this->db->query($sql);

		return $query;
	}

	public function getRefJenisCuti($params = array()) {
		$criteria = array();
		$orderBy = "RSA_NAMA ASC";
		if(!empty($params['kodeStatusAbsen'])) {
			$kodeStatusAbsen = $params['kodeStatusAbsen'];
			$criteria[] = "RSA.RSA_KODE = '$kodeStatusAbsen'";
		}
		
		$addWhere = "";
		if(!empty($criteria)) {
			$addWhere = " AND " . implode(" AND ", $criteria);
		}

		$RSA_CUTI_SAKIT = RSA_CUTI_SAKIT;
		
		$sql = "
			SELECT DISTINCT RSA_KODE
				,RSA_NAMA
				,CASE 
					WHEN RDUC.RDUC_KODE IS NOT NULL THEN '1'
					ELSE '0'
				END AS LAMPIRAN_REQUIRED
				,CASE 
					WHEN RSA.RSA_KODE = '{$RSA_CUTI_SAKIT}' THEN '1'
					ELSE '0'
				END AS SIP_DOKTER_REQUIRED
			FROM REF_STATUS_ABSEN RSA
			JOIN REF_JENIS_CUTI RJC ON RJC.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
			LEFT JOIN REF_DOKUMEN_USULAN_CUTI RDUC ON RDUC.REF_JNS_CUTI_RJC_KODE = RJC.RJC_KODE AND RDUC.RDUC_ISAKTIF = '1'
			WHERE RSA_IS_CUTI = '1'
				AND RSA_ISAKTIF = '1'
				AND RJC_ISAKTIF = '1'
				$addWhere
			ORDER BY $orderBy
		";
		$query = $this->db->query($sql);

		return $query;
	}

	function getLabelGroupCuti($params = array()) {
		$criteria = array();
		if(!empty($params['kodeStatusAbsen'])) {
			$kodeStatusAbsen = $params['kodeStatusAbsen'];
			$criteria[] = "RSA.RSA_KODE = '$kodeStatusAbsen'";
		} else {
			$criteria[] = "RJC_URUTAN IS NOT NULL";
		}
		
		$addWhere = "";
		if(!empty($criteria)) {
			$addWhere = " AND " . implode(" AND ", $criteria);
		}

		$sql = "
			SELECT 
				TBL.*
			FROM (
				SELECT RJC.RJC_LABEL AS LABEL_CUTI
					,LISTAGG(RSA.RSA_KODE, '|') WITHIN GROUP (ORDER BY RJC.RJC_URUTAN, RJC_ID_GROUP) AS GROUP_RSA_KODE
				FROM REF_STATUS_ABSEN RSA
				JOIN REF_JENIS_CUTI RJC ON RJC.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
				WHERE RSA_IS_CUTI = '1'
					AND RJC_ISAKTIF = '1'
					AND RSA_ISAKTIF = '1'
					$addWhere
				GROUP BY RJC.RJC_LABEL
			) TBL JOIN REF_JENIS_CUTI RJC ON TBL.GROUP_RSA_KODE || '|' LIKE RJC.REF_STATUS_ABSEN_RSA_KODE || '|%'
			ORDER BY RJC.RJC_URUTAN
		";
		$query = $this->db->query($sql);

		return $query;
	}

	public function getDataPegawaiAktifByParams($postData) {
		$addWhere = "";
		if (!empty($postData)) {
			$radCariDataPegawai = $postData['radCariDataPegawai'];
			$nama = $postData['namaCariDataPegawai'];
			$handKey = $postData['handkeyCariDataPegawai'];
			$satker = !empty($postData['satkerCariDataPegawai']) ? $postData['satkerCariDataPegawai'] : '';


			if ($radCariDataPegawai == 'nama') {
				$addWhere .= " AND LOWER(MPG_NAMA) LIKE LOWER('%$nama%')";
			} else if ($radCariDataPegawai == 'handKey') {
				$addWhere .= " AND LOWER(MPG_HANDKEY) = '$handKey'";
			} else if ($radCariDataPegawai == 'satker') {
				$msuKode = msuKodeArrToStr($satker);

				$addWhere .= " AND TUP.MST_UNIT_MSU_KODE IN($msuKode)";
			}
		}

		$sql = "
		SELECT
			MPG_KODE AS KODE_PEGAWAI
			, MPG_NIP AS NIP
			, MPG_HANDKEY AS HANDKEY
			, INITCAP(MPG_NAMA) AS NAMA
			, INITCAP(MPG_TMP_LAHIR) AS TEMPAT_LAHIR
			, INITCAP(MPG_ALAMAT) AS ALAMAT
			, CASE WHEN MPG_TGL_LAHIR IS NOT NULL
				THEN
					TO_CHAR(MPG_TGL_LAHIR, 'DD-MM-YYYY') || ' / '
					  || TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12) || ' tahun '|| TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)) || ' bulan '
					  || TRUNC(SYSDATE-ADD_MONTHS(MPG_TGL_LAHIR,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12)*12+TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)))) || ' hari'
				ELSE
					NULL
			  END AS TANGGAL_LAHIR_UMUR
		FROM MST_PEGAWAI MP
		JOIN TRANS_UNIT_PEGAWAI TUP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE
		WHERE
			MP.MPG_ISAKTIF = '1'
			AND TUP.TUP_ISAKTIF = '1'
			$addWhere
		ORDER BY MPG_NAMA
		";

		$query = $this->db->query($sql);

		return $query;
	}

	public function getDataPegawaiCutiById($kodePegawai) {
		$sql = "
			SELECT
			MPG_KODE AS KODE_PEGAWAI
			, MPG_NIP AS NIP
			, MPG_HANDKEY AS HANDKEY
			, INITCAP(MPG_NAMA) AS NAMA
			, INITCAP(MPG_ALAMAT) AS ALAMAT
			FROM MST_PEGAWAI
			WHERE
			MPG_KODE = '$kodePegawai'
		";

		$query = $this->db->query($sql);

		return $query;
	}

	public function getDefaultHakCutiPegawai($params = array()) {
		$addWhere = "";
		$currentYear = date("Y");
		if (!empty($params['tahun'])) {
			$currentYear = $params['tahun'];
		}

		// $jenisCuti = JENIS_CUTI_TAHUNAN;
		if (!empty($params['jenisCuti'])) {
			$jenisCuti = $params['jenisCuti'];
			$addWhere .= "AND RSA.RSA_JENIS_CUTI = '$jenisCuti'";
		}

		$tanggalAkhir = $tanggalAwal = date("d-m") . "-". $currentYear;
		if (!empty($params['tglAwal'])) {
			$tanggalAwal = $params['tglAwal'];
		}

		if (!empty($params['tglAkhir'])) {
			$tanggalAkhir = $params['tglAkhir'];
		}

		if (!empty($params['kodeStatusAbsen'])) {
			$kodeStatusAbsen = $params['kodeStatusAbsen'];
			$addWhere .= "AND SDHCP.REF_STATUS_ABSEN_RSA_KODE = '$kodeStatusAbsen'";
		}

		$statusPegawai = '';
		if(!empty($params['statusPegawai'])) {
			$statusPegawai = $params['statusPegawai'];
		}

		$sql = "
			SELECT 
				SDHCP_HAK_CUTI AS HAK_CUTI
				,REF_STATUS_ABSEN_RSA_KODE AS KODE_STATUS_ABSEN
			FROM SET_DEFAULT_HAK_CUTI_PEG SDHCP
			JOIN REF_STATUS_ABSEN RSA ON RSA.RSA_KODE = SDHCP.REF_STATUS_ABSEN_RSA_KODE
			WHERE SDHCP.SDHCP_ISAKTIF = '1'
				AND TRUNC(SDHCP_TGL_MULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND TRUNC(SDHCP_TGL_AKHIR) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
				AND (
					'|' || SDHCP.REF_STATUS_PEG_RSPG_KODE || '|' LIKE '%|' || '$statusPegawai' || '|%'
					OR SDHCP.REF_STATUS_PEG_RSPG_KODE IS NULL
					)
				$addWhere
			ORDER BY SDHCP.REF_STATUS_PEG_RSPG_KODE ASC
		";

		$query = $this->db->query($sql);

		return $query;
	}
	
	public function dbSimpanCutiRow($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Tidak ada perubahan data untuk disimpan.'
		);
		
		$row = $params['dataCuti'];
		$rowApproval = $params['dataApproval'];

		$this->db->trans_begin();
		try {
			$trId = $row['TR_ID'];
			$kodeStatusVerif = $rowApproval['statusSetuju'];
			$keteranganVerif = $rowApproval['keteranganStatusSetuju'];

			$user = $this->session->userdata('userid');
			if(empty($user)) {
				$user = !empty($params['user_id'])? $params['user_id']: '1';
				$this->session->set_userdata('userid', $user);
			}

			
			$dataUsulan = $this->dbGetDataPegawaiUsulCutiById($trId);
			$rowDataUsulan = NULL;
			if($dataUsulan->num_rows() > 0) {
				$rowDataUsulan = $dataUsulan->row();

				$kodePegawai = $rowDataUsulan->KODE_PEGAWAI;
				$namaPegawai = $rowDataUsulan->NAMA_PEGAWAI;
				$tanggalMulai = $rowDataUsulan->TANGGAL_MULAI;
				$tanggalSelesai = $rowDataUsulan->TANGGAL_SELESAI;
				$kodeStatusAbsen = $rowDataUsulan->KODE_STATUS_ABSEN;
				$keteranganCuti = str_replace("'", "''", $rowDataUsulan->KETERANGAN);

				$expTanggalAkhir = explode('-', $tanggalSelesai);
				$tahun = $expTanggalAkhir[2];
				
				if($kodeStatusAbsen == RSA_CUTI_BERSAMA) {
					$paramsDbGetTransHakCuti = array(
						'kodePegawai' => $kodePegawai,
						'tahunCuti' => $tahun,
						'kodeStatusAbsen' => $kodeStatusAbsen,
						'rangeTahun' => 0
					);

				} else {
					$paramsDbGetTransHakCuti = array(
						'kodePegawai' => $kodePegawai,
						'tahunCuti' => $tahun,
					);
				}
				$dataCutiPerPegawai = $this->dbGetTransHakCuti($paramsDbGetTransHakCuti);

				// CEK IS BATAL
				if($rowDataUsulan->STATUS_BATAL == '1') {
					$response['status'] = FALSE;
					$response['msg'] = "Proses persetujuan cuti tidak dapat dilanjutkan. Baris yang dipilih sudah dibatalkan dari transaksi pengajuan cuti. Muat ulang data dengan klik pencarian untuk mendapatkan data terbaru.";

					return $response;
				}
			} else {
				$response['status'] = FALSE;
				$response['msg'] = "Transaksi yang dipilih tidak valid. Silakan klik ulang cari data..";

				return $response;
			}

			$currentStatusVerif = $rowDataUsulan->STATUS_VERIF;
			if ($kodeStatusVerif == '1' && $currentStatusVerif == '0') {
				
				// pindah ke aksi verif di trans approval cuti !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
				// CEK TANGGAL BERPOTONGAN DI TRANS_ABSENSI_PEGAWAI
				// $isExistTransAbsensiPegByParams = $this->isExistTransAbsensiPegByParams($kodePegawai, $tanggalMulai, $tanggalSelesai);
				// if ($isExistTransAbsensiPegByParams) {
				// 	$response['status'] = FALSE;
				// 	$response['msg'] = "Terdapat tanggal yang berpotongan terhadap data ketidakhadiran pegawai <b>$namaPegawai</b>. <br>Simpan data persetujuan cuti <b>tidak diizinkan.. <br>Silakan cek TRANSAKSI STATUS SHIFT DAN ABSENSI</b>.";

				// 	return $response;
				// }
				
				// CEK SHIFT KOSONG
				// $this->load->model('sdm/trans_pengajuan_cuti_model');
				// $paramsDbGetShiftKosong = array(
				// 	'kodePegawai' => $kodePegawai,
				// 	'tanggalAwal' => $tanggalMulai,
				// 	'tanggalAkhir' => $tanggalSelesai,
				// );
				// $shiftKosong = $this->trans_pengajuan_cuti_model->dbGetShiftKosong($paramsDbGetShiftKosong);
				// if($shiftKosong) {
				// 	$response['status'] = FALSE;
				// 	$response['msg'] = "Terdapat shift yang kosong pada tanggal $shiftKosong. <br>Harap hubungi PJ SDM agar mengisikan shift dahulu untuk keperluan perhitungan jumlah ambil cuti.";
					
				// 	return $response;
				// }

				// HITUNG JUMLAH HARI CUTI YG AKAN DIAMBIL
				$jumlahCutiDiambil = $rowDataUsulan->JUMLAH_AMBIL_CUTI;
				if($jumlahCutiDiambil == 0) {
					$response['status'] = FALSE;
					$response['msg'] = 'Tidak ditemukan hari kerja pada tanggal cuti yang diajukan. Silakan cek shift pegawai yang bersangkutan pada tanggal tersebut.';
					
					return $response;
				}

				// JIKA JENIS CUTI = CUTI TAHUNAN
				if ($kodeStatusAbsen == RSA_CUTI_TAHUNAN || $kodeStatusAbsen == RSA_CUTI_BERSAMA) {
					/**
					 *  INSERT/UPDATE TRANS_HAK_CUTI_PEGAWAI
					 */

					// jika sudah ada data stok cuti, hitung rekap
					if ($dataCutiPerPegawai->num_rows() > 0) {
						$arrDataCuti = $dataCutiPerPegawai->result_array();
						$sisaCuti = $this->dbHitungRekapSisaCuti($arrDataCuti, $jumlahCutiDiambil, $tahun); 

						// jika sisa stok cuti kurang dari jumlah cuti yang akan diambil
						if($sisaCuti < 0) {
							$this->db->trans_rollback();

							$response['msg'] = "Sisa stok cuti pegawai <b>$namaPegawai</b> ($sisaCuti hari) lebih kecil dari jumlah cuti yang akan diambil ($jumlahCutiDiambil hari). Transaksi simpan tidak dapat dilanjutkan.";
							return $response;
						}
					} else {

						$this->db->trans_rollback();

						$response['msg'] = "Simpan data cuti tidak dapat dilanjutkan.. <br>Data stok cuti pegawai <b>$namaPegawai</b> belum diisi. Untuk keterangan lebih lanjut harap hubungi administrator IT.";
						return $response;
					}
				}


				//insert into trans_absensi_pegawai
				$sqlGetAllDetailUsulanCuti = "
					SELECT TO_CHAR(DTUC.DTUC_TGL, 'DD-MM-YYYY') AS TGL_DETAIL
						,DTUC.*
					FROM DET_TRANS_USULAN_CUTI DTUC
					WHERE DTUC_IS_BATAL = '0'
						AND DTUC.TUC_ID = '$trId'
					ORDER BY DTUC.DTUC_TGL ASC
				";
				$queryGetDetailUsulanCutiAktif = $this->db->query($sqlGetAllDetailUsulanCuti);

				$paramsInsertDateGroup = array(
					'dataDetailUsulanCuti' => $queryGetDetailUsulanCutiAktif->result_array(),
					'kodePegawai' => $kodePegawai,
					'kodeStatusAbsen' => $kodeStatusAbsen,
					'keteranganCuti' => $keteranganCuti
				);
				$this->dbInsertTransAbsensiDateGroup($paramsInsertDateGroup);
				
				// set saldo cuti tahunan ke 0 ketika jenis cuti = CUTI BESAR
				if($kodeStatusAbsen == RSA_CUTI_BESAR) {
					$this->db->set('THCP_SISA_CUTI', '0'); // set saldo cuti tahun berjalan menjadi 0 (nol)
					$this->db->set('THCP_LASTUPDATE', 'SYSDATE', FALSE);
					$this->db->set('THCP_USERUPDATE', $user);
					
					$this->db->where('MST_PEGAWAI_MPG_KODE', $kodePegawai);
					$this->db->where('REF_JENIS_CUTI_RJC_KODE', REF_JENIS_CUTI_TAHUNAN);
					$this->db->where('THCP_TAHUN', "TO_CHAR(SYSDATE, 'YYYY')", FALSE);
					$this->db->update('TRANS_HAK_CUTI_PEG');
				}

			} // end if kodeStatusVerif = 1


			// get updated data hak cuti tahunan/cuti bersama
			$arrDataCuti = $dataCutiPerPegawai->result_array();
			if ($dataCutiPerPegawai->num_rows() > 0) {
				$paramsHitungSisaCuti = array(
					'tahun' => $tahun
				);
				$sisaCuti = $this->dbHitungSisaPengajuanCutiByParams($arrDataCuti, $paramsHitungSisaCuti);
				$detailSisaPengajuan = $sisaCuti['detailSisaPengajuan'];

				$sisaCutiN2 = !empty($detailSisaPengajuan[0]['sisa'])? $detailSisaPengajuan[0]['sisa'] : 0;
				$sisaCutiN1 = !empty($detailSisaPengajuan[1]['sisa'])? $detailSisaPengajuan[1]['sisa'] : 0;
				$sisaCutiN = !empty($detailSisaPengajuan[2]['sisa'])? $detailSisaPengajuan[2]['sisa'] : 0;

				$this->db->set('TUC_SISA_CUTI_TAHUN_BERJALAN', $sisaCutiN);
				$this->db->set('TUC_SISA_CUTI_TAHUN_LALU', $sisaCutiN1);
				$this->db->set('TUC_SISA_CUTI_2TAHUN_LALU', $sisaCutiN2);
			} else {
				$detailSisaPengajuan = array();
			}

			// update trans_usulan_cuti
			$this->db->set('TUC_TGL_MULAI', "TO_DATE('$tanggalMulai', 'DD-MM-YYYY')", FALSE);
			$this->db->set('TUC_TGL_SELESAI', "TO_DATE('$tanggalSelesai', 'DD-MM-YYYY')", FALSE);
			$this->db->set('TUC_STATUS_VERIF', $kodeStatusVerif);
			$this->db->set('TUC_TGL_VERIF', 'SYSDATE', FALSE);
			$this->db->set('TUC_KETERANGAN_VERIF', $keteranganVerif);
			$this->db->set('TUC_USER_VERIF', $user);
			$this->db->set('TUC_LASTUPDATE', "SYSDATE", FALSE);
			$this->db->set('TUC_USERUPDATE', $user);
			// $this->db->set('TRANS_ABS_PEG_TABPEG_ID', $trIdAbsensiPegawai); // mantis 4836: diganti di tabel DET_TRANS_USULAN_CUTI -> kolom TRANS_ABS_PEG_TABPEG_ID
			$this->db->where("TUC_ID", $trId);
			$this->db->update("TRANS_USULAN_CUTI");

			// simpan transaksi
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$response['status'] = FALSE;
				$response['msg'] = "Terjadi kesalahan saat menyimpan data cuti pegawai <b>$namaPegawai</b>. Sistem <i>rollback.</i>.";

			} else {
				$this->db->trans_commit();
				$response['status'] = TRUE;
				$response['msg'] = "Data persetujuan cuti berhasil disimpan.";
			}

		} catch(Exception $e) {
			$response['msg'] = "Terjadi kesalahan (Exception: " . $e->getMessage() . ").";
		}

		$logData = array(
			'params' => $params,
			'response' => $response,
		);

		$this->log_activity('dbSimpanCutiRow', json_encode($logData), $user, 'modul sdm', 'trans approval cuti', $_SERVER['REMOTE_ADDR'], $response['status']);

		return $response;
	}

	public function dbGetAllDataRiwayatUsulanCuti($arrParams) {

		$addWhere = "";
		$addWhereSubTup = "";
		if (!empty($arrParams['namaCariDataRiwayatUsulanCuti'])) {

			$nama = $arrParams['namaCariDataRiwayatUsulanCuti'];

			$addWhere .= " AND LOWER(MP.MPG_NAMA) LIKE LOWER('%$nama%')";
		}

		if (!empty($arrParams['handKeyCariDataRiwayatUsulanCuti'])) {

			$handKey = $arrParams['handKeyCariDataRiwayatUsulanCuti'];

			$addWhere .= " AND MP.MPG_HANDKEY = '$handKey'";
		}

		if (!empty($arrParams['satkerCariDataRiwayatUsulanCuti'])) {

			$satker = $arrParams['satkerCariDataRiwayatUsulanCuti'];

			$msuKode = msuKodeArrToStr($satker);

			$addWhere .= " AND TUP.MST_UNIT_MSU_KODE IN($msuKode)";
			$addWhereSubTup .= " AND TUP.MST_UNIT_MSU_KODE IN ($msuKode)";
		} else {
			$isAdmin = $this->session->userdata('isadmin');

			if (!$isAdmin) {
				if(!in_array($this->session->userdata('userid'), explode("|", USER_SUPERVISOR_CUTI))) {
					$userId = $this->session->userdata('userid');

					$dataUser = $this->master_model->Get_User($userId);

					$unitSatkerUser = $dataUser->MST_UNIT_USER;
					$addWhere .= " AND '#' || '$unitSatkerUser' || '#' LIKE '%#' || TUP.MST_UNIT_MSU_KODE || '#%'";
				}
			}
		}

		if(isset($arrParams['statusVerifPj'])) {
			$statusVerifPj = $arrParams['statusVerifPj'];
			if($statusVerifPj == '1') {
				$addWhere .= " AND TUC_IS_VERIF_PJ = '1'";
			} else if($statusVerifPj == '0') {
				$addWhere .= " AND TUC_IS_VERIF_PJ = '0'";
			}
		}

		if(isset($arrParams['statusDisetujui'])) {
			$statusDisetujui = $arrParams['statusDisetujui'];
			if($statusDisetujui == '1') {
				$addWhere .= " AND TUC_STATUS_VERIF = '1'";
			} else if($statusDisetujui == '0') {
				$addWhere .= " AND TUC_STATUS_VERIF = '0'";
			}
		}

		if(isset($arrParams['statusKirimBerkas'])) {
			$statusKirimBerkas = $arrParams['statusKirimBerkas'];
			$addWhere .= " AND TUC_IS_BERKAS_KIRIM = '$statusKirimBerkas'";
		}

		if(!empty($arrParams['kodeStatusPegawai'])) {
			$kodeStatusPegawai = $arrParams['kodeStatusPegawai'];
			$addWhere .= " AND REF_STATUS_PEG_RSPG_KODE = '$kodeStatusPegawai'";
		}

		if(!empty($arrParams['jenisCuti'])) {
			$jenisCuti = $arrParams['jenisCuti'];
			$addWhere .= " AND TUC.REF_STATUS_ABSEN_RSA_KODE = '$jenisCuti'";
		}

		if (!empty($arrParams['statusPegawai'])) {
			$statusPegawai = $arrParams['statusPegawai'];
			$addWhere .= " AND RSP.RJPG_KODE = '$statusPegawai'";
		}


		$tipePeriode = !empty($arrParams['tipePeriode'])? $arrParams['tipePeriode']: '';
		if($tipePeriode == 'tanggal') {
			$tanggalAwal = $arrParams['tanggalAwal'];
			$tanggalAkhir = $arrParams['tanggalAkhir'];

			$addWhere .= " AND (TRUNC(TUC.TUC_TGL_MULAI) <= TO_DATE('$tanggalAkhir','DD-MM-YYYY') AND TRUNC(TUC.TUC_TGL_SELESAI) >= TO_DATE('$tanggalAwal','DD-MM-YYYY'))";
			$addWhereSubTup .= " AND (TO_DATE('$tanggalAwal', 'DD-MM-YYYY') <=  TRUNC(NVL(TUP.TUP_TGL_SKAKHIR, TO_DATE('$tanggalAkhir', 'DD-MM-YYYY'))) AND TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') >= TRUNC(NVL(TUP.TUP_TGL_SKMULAI, SYSDATE)))";
		} else {
			$bulan = $arrParams['bulanCariDataRiwayatusulanCuti'];
			$tahun = $arrParams['tahunCariDataRiwayatusulanCuti'];

			$addWhere .= " AND (TRUNC(TUC.TUC_TGL_MULAI) <= LAST_DAY(TO_DATE('01-$bulan-$tahun','DD-MM-YYYY')) AND TRUNC(TUC.TUC_TGL_SELESAI) >= TO_DATE('01-$bulan-$tahun','DD-MM-YYYY'))";
			$addWhereSubTup .= " AND (TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY') <=  TRUNC(NVL(TUP.TUP_TGL_SKAKHIR, LAST_DAY(TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY')))) AND LAST_DAY(TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY')) >= TRUNC(NVL(TUP.TUP_TGL_SKMULAI, SYSDATE)))";
		}

		$rkddKodeCuti = RKDD_KODE_CUTI;
		
		$sql = "
			SELECT
				TUC_ID as TR_ID,
				MP.MPG_KODE as KODE_PEGAWAI,
				MP.MPG_NIP as NIP,
				MP.MPG_NAMA as NAMA_PEGAWAI,
				MP.MPG_HANDKEY as PIN_HANDKEY,
				TO_CHAR(TUC_TGL_MULAI, 'DD-MM-YYYY') as TANGGAL_MULAI,
				TO_CHAR(TUC_TGL_SELESAI, 'DD-MM-YYYY') as TANGGAL_SELESAI,
				TO_CHAR(TUC_TGL_MULAI, 'YYYYMMDD') as TANGGAL_MULAI_SORT,
				TO_CHAR(TUC_TGL_SELESAI, 'YYYYMMDD') as TANGGAL_SELESAI_SORT,
				REF_ALS_CUTI_RAC_KODE as KODE_ALASAN_CUTI,
				RAC.RAC_NAMA as NAMA_ALASAN_CUTI,
				TUC_KETERANGAN as KETERANGAN,
				(
					CASE
						WHEN TUC_IS_BATAL = '1' THEN 'true'
						ELSE
							'false'
					END
				) as STATUS_BATAL,
				REF_ALASAN_RALS_KODE as KODE_ALASAN_BATAL,
				RA.RALS_NAMA as NAMA_ALASAN_BATAL,
				TUC_KETERANGAN_BATAL as KETERANGAN_BATAL,
				TUC.TUC_KETERANGAN_VERIF_DOK AS KETERANGAN_VERIF_DOK,
				TUC_STATUS_VERIF as KODE_STATUS_VERIF,
				INITCAP(
					CASE
						WHEN TUC_STATUS_VERIF = '0' THEN 'Belum Verifikasi'
						WHEN TUC_STATUS_VERIF = '1' THEN 'Disetujui'
						ELSE
							'Tidak Disetujui'
					END
				) as STATUS_VERIF,
				TUC_KETERANGAN_VERIF as KETERANGAN_VERIF,
				REF_STATUS_ABSEN_RSA_KODE as KODE_JENIS_CUTI,
				RSA.RSA_NAMA as NAMA_JENIS_CUTI,
				TUC_ALAMAT_CUTI as ALAMAT_CUTI,
				0 as SAVEME,
				TUC.TRANS_ABS_PEG_TABPEG_ID TAP_ID,
				MU.MSU_NAMA NAMA_UNIT,
				TUC_IS_VERIF_PJ KODE_STATUS_VERIF_PJ,
				CASE WHEN (
					SELECT COUNT(TDUC.TDUC_ID)
					FROM TRANS_DOKUMEN_USULAN_CUTI TDUC 
					WHERE TDUC.TRANS_USULAN_CUTI_TUC_ID = TUC.TUC_ID
					) > 0 THEN 1 
				ELSE 0 
				END AS IS_EXIST_LAMPIRAN,
				TUC_IS_BERKAS_SAMPAI_SDM AS STATUS_SAMPAI_SDM,
				TO_CHAR(TUC_TGL_BERKAS_SAMPAI_SDM, 'DD-MM-YYYY') AS TANGGAL_SAMPAI_SDM,
				TUC_TGL_BERKAS_SAMPAI_SDM AS TANGGAL_SAMPAI_SDM_SORT,
				TUC_USER_TERIMA_BERKAS_SDM AS USER_TERIMA_BERKAS_SDM,
				TUC_IS_BERKAS_SETUJU_DIR AS STATUS_SETUJU_DIR,
				TO_CHAR(TUC_TGL_BERKAS_SETUJU_DIR, 'DD-MM-YYYY') AS TANGGAL_SETUJU_DIR,
				TUC_TGL_BERKAS_SETUJU_DIR AS TANGGAL_SETUJU_DIR_SORT,
				TUC_IS_BERKAS_KIRIM AS STATUS_KIRIM,
				TO_CHAR(TUC_TGL_BERKAS_KIRIM, 'DD-MM-YYYY') AS TANGGAL_KIRIM,
				TUC_TGL_BERKAS_KIRIM AS TANGGAL_KIRIM_SORT,
				TUC_IS_FEEDBACK_TERIMA AS STATUS_FEEDBACK,
				TO_CHAR(TUC_TGL_FEEDBACK_TERIMA, 'DD-MM-YYYY') AS TANGGAL_FEEDBACK,
				TUC_TGL_FEEDBACK_TERIMA AS TANGGAL_FEEDBACK_SORT,
				TUC_USER_TERIMA_FEEDBACK AS USER_FEEDBACK,
				TRANS_KRM_BERKAS_CUTI_TKBC_ID AS TR_ID_KIRIM,
				TO_CHAR(TUC_TGL_PENGAJUAN, 'DD-MM-YYYY') AS TANGGAL_PENGAJUAN,
				TUC_TGL_PENGAJUAN AS TANGGAL_PENGAJUAN_SORT,
				CASE WHEN (
						SELECT COUNT(TDD.TDD_ID) CT 
						FROM TRANS_DOKUMEN_DIGITAL TDD
						WHERE TDD.TDD_ID_DATA = TO_CHAR(TUC.TUC_ID)
							AND TDD.TDD_IS_BATAL = '0'
							AND TDD.REF_KAT_DOK_DIGITAL_RKDD_KODE = '{$rkddKodeCuti}'
					) > 0 THEN '1'
					ELSE '0'
				END AS IS_SIGNED,
				CASE WHEN (
						SELECT COUNT(TDD.TDD_ID) CT
						FROM TRANS_DOKUMEN_DIGITAL TDD
						WHERE TDD.TDD_ID_DATA = TO_CHAR(TUC.TUC_ID)
							AND TDD.TDD_IS_BATAL = '0'
							AND TDD.REF_KAT_DOK_DIGITAL_RKDD_KODE = '{$rkddKodeCuti}'
							AND TDD.TDD_FOLDER = 'rss'
							AND TDD.TDD_PARENT_ID IS NOT NULL
							AND TDD.TDD_IS_TANDA_TANGAN = '1'
					) > 0 THEN '1'
					ELSE '0'
				END AS IS_SIGNED_ATASAN_LANGSUNG
			FROM MST_PEGAWAI MP
			JOIN TRANS_USULAN_CUTI TUC ON MP.MPG_KODE = TUC.MST_PEGAWAI_MPG_KODE
			JOIN (
				SELECT MAX(TUP.TUP_ID) TUP_ID, TUP.MST_PEGAWAI_MPG_KODE
				FROM TRANS_UNIT_PEGAWAI TUP
				WHERE TUP.TUP_ID IS NOT NULL
					$addWhereSubTup
				GROUP BY TUP.MST_PEGAWAI_MPG_KODE
			) MAX_TUP ON MP.MPG_KODE = MAX_TUP.MST_PEGAWAI_MPG_KODE
			JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
			LEFT JOIN REF_ALASAN_CUTI RAC ON TUC.REF_ALS_CUTI_RAC_KODE = RAC.RAC_KODE
			LEFT JOIN REF_ALASAN RA ON TUC.REF_ALASAN_RALS_KODE = RA.RALS_KODE
			LEFT JOIN REF_STATUS_ABSEN RSA ON TUC.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE AND RSA.RSA_IS_CUTI = '1'
			LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
			LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
			WHERE NVL(TUC_IS_BATAL, '0') = '0'
				$addWhere
			ORDER BY MU.MSU_NAMA, MP.MPG_NAMA ASC, TUC.TUC_TGL_MULAI ASC
		";

		$query = $this->db->query($sql);

		return $query;
	}

	public function dbGetDataPegawaiUsulCutiById($kodeTrans) {
		$kodeStatusPegawaiPns = $this->kodeStatusPegawaiPns;
		$kodeStatusPegawaiCpns = $this->kodeStatusPegawaiCpns;
		
		$sql = "
			SELECT
				TUC_ID as TR_ID,
				MP.MPG_KODE as KODE_PEGAWAI,
				MP.MPG_NIP as NIP,
				TRIM(MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || CASE WHEN TRIM(MP.MPG_GELAR_BELAKANG) IS NOT NULL THEN ', ' || MP.MPG_GELAR_BELAKANG ELSE '' END) as NAMA_PEGAWAI,
				MP.MPG_HANDKEY as PIN_HANDKEY,
				TO_CHAR(TUC_TGL_MULAI, 'DD-MM-YYYY') as TANGGAL_MULAI,
				TO_CHAR(TUC_TGL_SELESAI, 'DD-MM-YYYY') as TANGGAL_SELESAI,
				REF_ALS_CUTI_RAC_KODE as KODE_ALASAN_CUTI,
				TUC_KETERANGAN as KETERANGAN,
				TUC_IS_BATAL as STATUS_BATAL,
				REF_ALASAN_RALS_KODE as KODE_ALASAN_BATAL,
				TUC_KETERANGAN_BATAL as KETERANGAN_BATAL,
				TUC_STATUS_VERIF as STATUS_VERIF,
				TUC_KETERANGAN_VERIF as KETERANGAN_VERIF,
				RJC.RJC_KODE as KODE_JENIS_CUTI,
				TUC.REF_STATUS_ABSEN_RSA_KODE as KODE_STATUS_ABSEN,
				TUC_ALAMAT_CUTI as ALAMAT_CUTI,
				TO_CHAR(TUC_TGL_PENGAJUAN, 'DD-MM-YYYY') AS TANGGAL_PENGAJUAN_NUMBER,
				INITCAP(TO_CHAR(TUC.TUC_TGL_PENGAJUAN, 'DD MONTH YYYY','NLS_DATE_LANGUAGE=indonesian')) as TANGGAL_PENGAJUAN,
				TUP.MST_UNIT_MSU_KODE as KODE_UNIT,
				RSA.RSA_KODE as KODE_CUTI,
				RSA.RSA_NAMA as NAMA_CUTI,
				RJJFNG.RJJABF_NAMA as NAMA_JABATAN_FUNGSIONAL,
				RJJFNG.RJJABF_JENIS_PEJABAT as KODE_JENIS_JABATAN_FUNGSIONAL,
				TJSP.RJJABS_NAMA as NAMA_JABATAN_STRUKTURAL,
				TJSP.RJJABS_JENIS_PEJABAT as KODE_JENIS_JABATAN_STRUKTURAL,
				--NVL(TJSP.RJJABS_NAMA, RJJFNG.RJJABF_NAMA) NAMA_JABATAN,
				--COALESCE(RJJFNG.RJJABF_NAMA, TJSP.RJJABS_NAMA, RJK.RJKTK_NAMA) NAMA_JABATAN,
				CASE 
					WHEN TJSP.RJJABS_KATEGORI_JAB IN ('1','2') THEN TJSP.RJJABS_NAMA
					ELSE
					COALESCE(RJJFNG.RJJABF_NAMA, RJK.RJKTK_NAMA) 
				END AS NAMA_JABATAN,
				RJJFNG.RJJABF_KELOMPOK_JAB AS KODE_KELOMPOK_JAB_FUNG,
				MSU.MSU_KODE as KODE_UNIT,
				MSU.MSU_NAMA as NAMA_UNIT,
				CASE 
					WHEN MSU.MST_PEGAWAI_MPG_KODE_TT_CUTI = TUC.MST_PEGAWAI_MPG_KODE THEN ( /*MSU_KODE 4 DIGIT*/
						CASE WHEN
						(SELECT MST_PEGAWAI_MPG_KODE_TT_CUTI
						FROM MST_UNIT SUB_MU 
						WHERE SUB_MU.MSU_KODE = MSU.MSU_PARENT) = TUC.MST_PEGAWAI_MPG_KODE THEN 
							(SELECT SUB_MU.MSU_KODE FROM MST_UNIT SUB_MU WHERE SUB_MU.MSU_KODE = SUBSTR(MSU.MSU_PARENT, 1, 2)) /*MSU_KODE 2 DIGIT*/
						ELSE MSU.MSU_PARENT
						END
					)
					ELSE
						MSU.MSU_KODE
				END KODE_UNIT_PARENT,
				--TRUNC(TUC_TGL_SELESAI+1) - TRUNC(TUC_TGL_MULAI) as JUMLAH_AMBIL_CUTI,
				TO_CHAR(TUC_TGL_MULAI, 'YYYY') as TAHUN_CUTI,
				(CASE
					WHEN TRUNC(TUC_TGL_SELESAI+1) - TRUNC(TUC_TGL_MULAI) > 1 THEN
						CASE
							WHEN TO_CHAR(TUC_TGL_MULAI, 'MM') = TO_CHAR(TUC_TGL_SELESAI, 'MM') THEN
								TO_CHAR(TUC_TGL_MULAI, 'DD') || ' - ' || INITCAP(TO_CHAR(TUC.TUC_TGL_SELESAI, 'DD MONTH YYYY','NLS_DATE_LANGUAGE=indonesian'))
							ELSE
								INITCAP(TO_CHAR(TUC.TUC_TGL_MULAI, 'DD MONTH YYYY','NLS_DATE_LANGUAGE=indonesian')) || ' - ' || INITCAP(TO_CHAR(TUC.TUC_TGL_SELESAI, 'DD MONTH YYYY','NLS_DATE_LANGUAGE=indonesian'))
						END
					ELSE
						INITCAP(TO_CHAR(TUC.TUC_TGL_MULAI, 'DD MONTH YYYY','NLS_DATE_LANGUAGE=indonesian'))
				END) as CONCAT_TGL_AWAL_AKHIR,
				LOWER(RAC.RAC_NAMA) as NAMA_ALASAN_CUTI,
				MP.MPG_HP NO_HP,
				(
					FLOOR((TRUNC(SYSDATE) - TRUNC(TUP_PERTAMA.TUP_TGL_SKMULAI))/365) || ' Th '
					|| FLOOR(MOD(((TRUNC(SYSDATE) - TRUNC(TUP_PERTAMA.TUP_TGL_SKMULAI))/365)*12, 12)) || ' Bln '
					|| TO_CHAR(TRUNC(SYSDATE) - ADD_MONTHS(TRUNC(TUP_PERTAMA.TUP_TGL_SKMULAI),((TRUNC(SYSDATE) - TRUNC(TUP_PERTAMA.TUP_TGL_SKMULAI))/365)*12)) || ' Hari'
				)
				AS STR_MASA_KERJA
				,(
					FLOOR((TRUNC(SYSDATE) - TO_DATE((CASE 
					WHEN RSP.RJPG_KODE IN ('$kodeStatusPegawaiPns', '$kodeStatusPegawaiCpns') THEN
						REGEXP_SUBSTR(MP.MPG_NIP, '\d{6}',9)
					ELSE 
						CASE WHEN MP.MPG_NIP LIKE '9%'
						THEN REGEXP_SUBSTR(MP.MPG_NIP, '\d{6}',10)
						ELSE
							REGEXP_SUBSTR(MP.MPG_NIP, '^\d{6}',1) --ambil karakter terdepan yang diawali angka sebanyak 6 digit
						END
					END), 'YYYYMM'))/365) || ' Tahun '
					|| FLOOR(MOD(((TRUNC(SYSDATE) - TO_DATE((CASE 
					WHEN RSP.RJPG_KODE IN ('$kodeStatusPegawaiPns', '$kodeStatusPegawaiCpns') THEN
						REGEXP_SUBSTR(MP.MPG_NIP, '\d{6}',9)
					ELSE 
						CASE WHEN MP.MPG_NIP LIKE '9%'
						THEN REGEXP_SUBSTR(MP.MPG_NIP, '\d{6}',10)
						ELSE
							REGEXP_SUBSTR(MP.MPG_NIP, '^\d{6}',1) --ambil karakter terdepan yang diawali angka sebanyak 6 digit
						END
					END), 'YYYYMM'))/365)*12, 12)) || ' Bulan '
				)
				AS MASA_KERJA_NIP
				,TUC_SISA_CUTI_TAHUN_BERJALAN AS SISA_CUTI_N
				,TUC_SISA_CUTI_TAHUN_LALU AS SISA_CUTI_N1
				,TUC_SISA_CUTI_2TAHUN_LALU AS SISA_CUTI_N2
				,TDUC_ID AS TR_ID_FILE
				,TDUC_NAMA_FILE AS NAMA_FILE
				,TDUC_LOKASI_FILE AS LOKASI_FILE
				,MP.REF_STATUS_PEG_RSPG_KODE AS KODE_STATUS_PEGAWAI
				,RDUC.RDUC_KODE AS KODE_JENIS_DOKUMEN
				,RDUC.RDUC_NAMA AS NAMA_JENIS_DOKUMEN
				,RGPG_KODE AS KODE_GOLONGAN
				,RGPG_NAMA AS NAMA_GOLONGAN
				,RGPG_KEPANGKATAN AS PANGKAT
				,TJSP.RJJABS_KATEGORI_JAB AS KATEGORI_JAB_STRUK
				,TUC_NAMA_MENKES AS NAMA_MENKES
				,(
					SELECT COUNT(DTUC.DTUC_ID)
					FROM DET_TRANS_USULAN_CUTI DTUC
					WHERE DTUC.TUC_ID = TUC.TUC_ID
						AND DTUC_IS_BATAL = '0'
				) AS JUMLAH_AMBIL_CUTI
				,TUC_IS_VERIF_PJ AS STATUS_VERIF_PJ
				,(
					SELECT 
						LISTAGG(TO_CHAR(DTUC.DTUC_TGL, 'DD-MM-YYYY'), ',') WITHIN GROUP (ORDER BY DTUC.DTUC_TGL) LST
					FROM DET_TRANS_USULAN_CUTI DTUC
					WHERE DTUC.TUC_ID = TUC.TUC_ID
						AND DTUC_IS_BATAL = '1'
						AND DTUC.DTUC_TGL BETWEEN TUC_TGL_MULAI AND TUC_TGL_SELESAI
				) LIST_TGL_BATAL_CUTI
				,TUC_NAMA_DOKTER AS NAMA_DOKTER
				,TUC_NO_SIP_DOKTER AS NO_SIP_DOKTER
				,CASE WHEN (
						SELECT COUNT(TDD.TDD_ID) CT 
						FROM TRANS_DOKUMEN_DIGITAL TDD
						WHERE TDD.TDD_ID_DATA = TO_CHAR(TUC.TUC_ID)
							AND TDD.TDD_IS_BATAL = '0'
					) > 0 THEN '1'
					ELSE '0'
				END AS IS_SIGNED
				,(
					SELECT MIN(TDD.TDD_ID)
					FROM TRANS_DOKUMEN_DIGITAL TDD
					WHERE TDD.TDD_ID_DATA = TO_CHAR(TUC.TUC_ID) 
						AND TDD.TDD_IS_BATAL = '0'
				) AS TR_ID_DIGISIGN
				,TUC_NAMA_FILE_BUKTI_PENGAJUAN AS NAMA_FILE_BUKTI_PENGAJUAN
			FROM MST_PEGAWAI MP
			JOIN TRANS_USULAN_CUTI TUC ON MP.MPG_KODE = TUC.MST_PEGAWAI_MPG_KODE
			LEFT JOIN (
				SELECT MIN(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE
				FROM TRANS_UNIT_PEGAWAI SUB_TUP
				WHERE TRUNC(NVL(SUB_TUP.TUP_TGL_SKMULAI, SYSDATE)) <= (SELECT TRUNC(SUB_TUC.TUC_TGL_SELESAI) FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans')
					AND TRUNC(NVL(SUB_TUP.TUP_TGL_SKAKHIR, (SELECT TRUNC(SUB_TUC.TUC_TGL_SELESAI) FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans'))) >= (SELECT TRUNC(SUB_TUC.TUC_TGL_MULAI) FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans')
				GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE
			) MIN_TUP ON MIN_TUP.MST_PEGAWAI_MPG_KODE  = MP.MPG_KODE
			LEFT JOIN TRANS_UNIT_PEGAWAI TUP_PERTAMA ON TUP_PERTAMA.TUP_ID = MIN_TUP.TUP_ID
			LEFT JOIN (
				SELECT MAX(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE
				FROM TRANS_UNIT_PEGAWAI SUB_TUP
				WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= (SELECT TRUNC(SUB_TUC.TUC_TGL_SELESAI) FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans')
					AND TRUNC(NVL(SUB_TUP.TUP_TGL_SKAKHIR, (SELECT TRUNC(SUB_TUC.TUC_TGL_MULAI) FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans'))) >= (SELECT TRUNC(SUB_TUC.TUC_TGL_MULAI) FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans')
				GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE
			) MAX_TUP ON MAX_TUP.MST_PEGAWAI_MPG_KODE  = MP.MPG_KODE						
			LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.TUP_ID = MAX_TUP.TUP_ID
			LEFT JOIN REF_STATUS_ABSEN RSA ON TUC.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE --AND RSA.RSA_IS_CUTI = '1'
			LEFT JOIN REF_ALASAN_CUTI RAC ON TUC.REF_ALS_CUTI_RAC_KODE = RAC.RAC_KODE
			LEFT JOIN (
				SELECT	
					MST_PEGAWAI_MPG_KODE,
					REF_JN_JB_FNG_RJJABF_KOD,
					ROW_NUMBER() OVER (PARTITION BY SUB_TJFP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TJFP.TJFPEG_TGL_SKMULAI DESC) RN
				FROM TRANS_JAB_FUNGSIONAL_PEG SUB_TJFP
				WHERE SUB_TJFP.MST_PEGAWAI_MPG_KODE = (SELECT SUB_TUC.MST_PEGAWAI_MPG_KODE FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans')
					AND SUB_TJFP.TJFPEG_TGL_SKMULAI IS NOT NULL	
					AND SUB_TJFP.TJFPEG_ISAKTIF = '1'
					AND  (
						TRUNC(SUB_TJFP.TJFPEG_TGL_SKMULAI) <= TRUNC((SELECT SUB_TUC.TUC_TGL_SELESAI FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans')) 
						AND COALESCE(TJFPEG_TGL_SKSELESAI, ADD_MONTHS(SUB_TJFP.TJFPEG_TGL_SKMULAI, 12 * SUB_TJFP.TJFPEG_MASA_JABATAN), SYSDATE) >= TRUNC((SELECT SUB_TUC.TUC_TGL_MULAI FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans'))
					)
			) TJFNG ON MP.MPG_KODE = TJFNG.MST_PEGAWAI_MPG_KODE AND TJFNG.RN = 1
			LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJFNG ON TJFNG.REF_JN_JB_FNG_RJJABF_KOD = RJJFNG.RJJABF_KODE
			LEFT JOIN (
				SELECT
					SUB_TJSP.MST_PEGAWAI_MPG_KODE,
					SUB_TJSP.REF_JNS_JB_STR_RJJABS_KODE,
					RJJS.RJJABS_NAMA,
					RJJS.RJJABS_KATEGORI_JAB,
					RJJS.RJJABS_JENIS_PEJABAT,
					ROW_NUMBER() OVER (PARTITION BY SUB_TJSP.MST_PEGAWAI_MPG_KODE ORDER BY NVL(RJJABS_JENIS_PEJABAT, '0') DESC, SUB_TJSP.TJSPEG_TGL_SKMULAI DESC) RN
				FROM TRANS_JAB_STRUK_PEG SUB_TJSP
				LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJJS ON SUB_TJSP.REF_JNS_JB_STR_RJJABS_KODE= RJJS.RJJABS_KODE
				WHERE SUB_TJSP.MST_PEGAWAI_MPG_KODE = (SELECT SUB_TUC.MST_PEGAWAI_MPG_KODE FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans')
					AND SUB_TJSP.TJSPEG_TGL_SKMULAI IS NOT NULL
					AND SUB_TJSP.TJSPEG_ISAKTIF = '1'
					AND  (
						TRUNC(SUB_TJSP.TJSPEG_TGL_SKMULAI) <= TRUNC((SELECT SUB_TUC.TUC_TGL_SELESAI FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans')) 
						AND TRUNC(NVL(TJSPEG_TGL_SKSELESAI, TRUNC((SELECT SUB_TUC.TUC_TGL_SELESAI FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans')))) >= TRUNC((SELECT SUB_TUC.TUC_TGL_MULAI FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans'))
					)
			) TJSP ON MP.MPG_KODE = TJSP.MST_PEGAWAI_MPG_KODE AND TJSP.RN = 1
			LEFT JOIN MST_UNIT MSU ON TUP.MST_UNIT_MSU_KODE = MSU.MSU_KODE
			LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
			LEFT JOIN REF_JENIS_CUTI RJC ON RJC.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
			LEFT JOIN TRANS_DOKUMEN_USULAN_CUTI TDUC ON TDUC.TRANS_USULAN_CUTI_TUC_ID = TUC.TUC_ID
			LEFT JOIN REF_DOKUMEN_USULAN_CUTI RDUC ON RDUC.RDUC_KODE = TDUC.REF_DOK_USULAN_CUTI_RDUC_KODE
			LEFT JOIN (
				SELECT TGP.*
					,ROW_NUMBER() OVER (PARTITION BY MST_PEGAWAI_MPG_KODE ORDER BY TGP_TGL_SKMULAI DESC) RN
				FROM TRANS_GOLONGAN_PEGAWAI TGP
				--WHERE SYSDATE BETWEEN TRUNC(NVL(TGP_TGL_SKMULAI, SYSDATE)) AND ADD_MONTHS(NVL(TGP_TGL_SKMULAI, SYSDATE), NVL(TGP_MASA_JABATAN, 0))
			) TGP ON TGP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TGP.RN = 1
			LEFT JOIN REF_GOLONGAN_PEGAWAI RGP ON RGP.RGPG_KODE = TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE
			LEFT JOIN (
				SELECT TK.MST_PEG_MPG_KODE
					,TK.REF_JNS_TNGKRJ_RJKTK_KODE
					,ROW_NUMBER() OVER (PARTITION BY TK.MST_PEG_MPG_KODE ORDER BY TK.TKTK_TGL_AWAL DESC) RN
				FROM TRANS_KETENAGAKERJAAN TK
				WHERE TK.MST_PEG_MPG_KODE = (SELECT SUB_TUC.MST_PEGAWAI_MPG_KODE FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans')
					AND TK.TKTK_TGL_AWAL IS NOT NULL
					AND  (
						TRUNC(TK.TKTK_TGL_AWAL) <= TRUNC((SELECT SUB_TUC.TUC_TGL_SELESAI FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans')) 
						AND TRUNC(COALESCE(TK.TKTK_TGL_AKHIR, SYSDATE)) >= TRUNC((SELECT SUB_TUC.TUC_TGL_MULAI FROM TRANS_USULAN_CUTI SUB_TUC WHERE SUB_TUC.TUC_ID = '$kodeTrans'))
					)
			) TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.RN = 1
			LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
			WHERE TUC.TUC_ID = '$kodeTrans'
			ORDER BY TDUC_ID
		";

		$query = $this->db->query($sql);

		return $query;
	}

	function dbBatalUsulanCuti($arrParams) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!'
		);
		
		
		$user = $this->session->userdata('userid');
		$alasanBatalKode = $arrParams['refAlasan'];
		$keteranganBatal = $arrParams['keteranganBatalUsulanCuti'];
		$kodeTrans = $arrParams['hiddenKodeTransBatal'];

		$cekVerifCuti = $this->dbGetDataPegawaiUsulCutiById($kodeTrans);
		if($cekVerifCuti->num_rows() > 0) {
			$rowCekVerifCuti = $cekVerifCuti->row();
			if($rowCekVerifCuti->STATUS_VERIF == '1') {
				$response['msg'] = "Pembatalan tidak dapat dilakukan karena data cuti telah disetujui. Silakan menghubungi SDM untuk meminta pembatalan cuti.";
				
				return $response;
			}

			$this->db->trans_begin();

			// update TRANS_USULAN_CUTI
			$sqlUpdateTransUsulanCuti = "
				UPDATE TRANS_USULAN_CUTI
				SET TUC_IS_BATAL = '1',
					REF_ALASAN_RALS_KODE = '$alasanBatalKode',
					TUC_KETERANGAN_BATAL = '$keteranganBatal',
					TUC_LASTUPDATE = SYSDATE,
					TUC_USERUPDATE = '$user'
				WHERE
			TUC_ID = '$kodeTrans'
				";
			$this->db->query($sqlUpdateTransUsulanCuti);

			// update data DET_TRANS_USULAN_CUTI
			$this->db->query("
				UPDATE DET_TRANS_USULAN_CUTI DTUC
				SET DTUC_IS_BATAL = '1',
					REF_ALASAN_RALS_KODE = '$alasanBatalKode',
					DTUC_KETERANGAN_BATAL = '$keteranganBatal',
					DTUC_LASTUPDATE = SYSDATE,
					DTUC_USERUPDATE = '$user'
				WHERE DTUC.TUC_ID = '$kodeTrans'
			AND DTUC_IS_BATAL = '0'
				");

			if($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();

				$response['status'] = TRUE;
				$response['msg'] = "Usulan Cuti berhasil dibatalkan";
			} else {
				$this->db->trans_rollback();

				$response['status'] = FALSE;
				$response['msg'] = "Terjadi kesalahan saat mengupdate data usulan cuti. Data usulan cuti belum berhasil dibatalkan.";
			}
		}
		
		return $response;
	}
	
	function dbBatalApprovalCuti($arrParams) {
		// pr($arrParams);die;
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!'
		);
		
		$user = $this->session->userdata('userid');
		$alasanBatalKode = $arrParams['refAlasan'];
		$keteranganBatal = $arrParams['keteranganBatalUsulanCuti'];
		$kodeTrans = $arrParams['hiddenKodeTransBatal'];
		$idDetTransTanggalBatal = !empty($arrParams['idDetTransTanggalBatal'])? $arrParams['idDetTransTanggalBatal']: '';

		$strIdDetTransTanggalBatal = "";
		if($idDetTransTanggalBatal) {
			$strIdDetTransTanggalBatal = "'". implode("','", $idDetTransTanggalBatal) . "'";
		}

		$response['kodeTransBatal'] = $kodeTrans;

		$this->db->flush_cache();
		// begin transaction
		$this->db->trans_begin();

		// get data DET_TRANS_USULAN_CUTI
		$sqlGetDetailUsulanCutiBatal = "
			SELECT TO_CHAR(DTUC.DTUC_TGL, 'DD-MM-YYYY') AS TGL_DETAIL
				,DTUC.*
			FROM DET_TRANS_USULAN_CUTI DTUC
			WHERE DTUC.DTUC_IS_BATAL = '0'
				AND DTUC.TUC_ID = '$kodeTrans'
		";

		$sqlUpdateDetailUsulanCuti = "
			UPDATE DET_TRANS_USULAN_CUTI DTUC
			SET DTUC_IS_BATAL = '1',
				REF_ALASAN_RALS_KODE = '$alasanBatalKode',
				DTUC_KETERANGAN_BATAL = '$keteranganBatal',
				DTUC_LASTUPDATE = SYSDATE,
				DTUC_USERUPDATE = '$user'
			WHERE DTUC_IS_BATAL = '0'
		";

		// batal per (pilihan) tanggal
		if(!empty($arrParams['chkBatalPerTanggal']) && !empty($arrParams['idDetTransTanggalBatal'])) {

			$sqlGetDetailUsulanCutiBatal .= "
				AND DTUC.DTUC_ID IN ($strIdDetTransTanggalBatal)";

			$sqlUpdateDetailUsulanCuti .= "
				AND DTUC.DTUC_ID IN ($strIdDetTransTanggalBatal)";

		} else {
			// batal per usulan cuti
			$sqlGetDetailUsulanCutiBatal .= "
				AND DTUC.TUC_ID = '$kodeTrans'";

			$sqlUpdateDetailUsulanCuti .= "
				AND DTUC.TUC_ID = '$kodeTrans'";

		}
		// get data DET_TRANS_USULAN_CUTI
		$queryGetDetailUsulanCutiBatal = $this->db->query($sqlGetDetailUsulanCutiBatal);

		// get data usulan cuti
		$dataUsulan = $this->dbGetDataPegawaiUsulCutiById($kodeTrans);
		$rowDataUsulan = $dataUsulan->row();
		
		$kodeStatusAbsen = $rowDataUsulan->KODE_STATUS_ABSEN;
		$kodePegawai = $rowDataUsulan->KODE_PEGAWAI;
		$keteranganCuti = $rowDataUsulan->KETERANGAN;

		// cek kodeStatusAbsen jika tidak valid return status FALSE
		$dataJenisCuti = $this->db->query("
			SELECT * 
			FROM REF_JENIS_CUTI RJC
			WHERE RJC.REF_STATUS_ABSEN_RSA_KODE = '$kodeStatusAbsen'
		");

		if($dataJenisCuti->num_rows() > 0) {
			$rowJenisCuti = $dataJenisCuti->row();
			$kodeJenisCuti = $rowJenisCuti->RJC_KODE;
			
		} else {
			$this->db->trans_rollback();

			$response['status'] = FALSE;
			$response['msg'] = "Kode jenis cuti tidak ditemukan.. Data usulan cuti tidak berhasil dibatalkan.";
			
			return $response;
		}

		// jika batal cuti adalah CUTI TAHUNAN & CUTI BERSAMA dan status cuti sudah disetujui
		// kembalikan saldo cuti
		if($rowDataUsulan->STATUS_BATAL == '0' && $rowDataUsulan->STATUS_VERIF == '1' && ($kodeStatusAbsen == RSA_CUTI_TAHUNAN || $kodeStatusAbsen == RSA_CUTI_BERSAMA)) {

			// mengembalikan saldo cuti dari jumlah row di DET_TRANS_USULAN_CUTI
			if($queryGetDetailUsulanCutiBatal->num_rows() > 0) {
				foreach ($queryGetDetailUsulanCutiBatal->result() as $row) {
					$tahunBatalCuti = $row->DTUC_TAHUN_CUTI;
					
					// update TRANS_HAK_CUTI
					$sqlUpdateTransHakCutiPegawai = "
						UPDATE TRANS_HAK_CUTI_PEG THCP
						SET THCP.THCP_SISA_CUTI = (THCP.THCP_SISA_CUTI + 1)
							,THCP_LASTUPDATE = SYSDATE
							,THCP_USERUPDATE = '$user'
						WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
							AND THCP_TAHUN = '$tahunBatalCuti'
							AND REF_JENIS_CUTI_RJC_KODE = '$kodeJenisCuti'
							AND THCP_ISBATAL = '0'
					";
					$this->db->query($sqlUpdateTransHakCutiPegawai);

					// jika tidak ditemukan row pada tahun sesuai parameter $tahunBatalCuti, tambahkan saldo pada row terakhir
					if($this->db->affected_rows() == 0 ) {
						// update TRANS_HAK_CUTI
						$sqlUpdateTransHakCutiPegawai = "
							UPDATE TRANS_HAK_CUTI_PEG THCP
							SET THCP.THCP_SISA_CUTI = (THCP.THCP_SISA_CUTI + 1)
								,THCP_LASTUPDATE = SYSDATE
								,THCP_USERUPDATE = '$user'
							WHERE THCP.THCP_ID = (
								SELECT MAX(SUB_THCP.THCP_ID)
								FROM TRANS_HAK_CUTI_PEG SUB_THCP
								WHERE SUB_THCP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
									AND SUB_THCP.REF_JENIS_CUTI_RJC_KODE = '$kodeJenisCuti'
									AND SUB_THCP.THCP_ISBATAL = '0'
									)
							";
						$this->db->query($sqlUpdateTransHakCutiPegawai);
					} // $this->db->affected_rows() == 0 
				} // end of foreach
			} else {
				// menangani data lama yang belum ada data detailnya di DET_TRANS_USULAN_CUTI
				$tanggalMulai = $rowDataUsulan->TANGGAL_MULAI;
				$tanggalSelesai = $rowDataUsulan->TANGGAL_SELESAI;
				$jumlahHariBatalCuti = $this->dbGetJumlahHariPengajuanCuti($kodePegawai, $tanggalMulai, $tanggalSelesai);
				
				// update TRANS_HAK_CUTI
				$sqlUpdateTransHakCutiPegawai = "
					UPDATE TRANS_HAK_CUTI_PEG THCP
					SET THCP.THCP_SISA_CUTI = (THCP.THCP_SISA_CUTI + $jumlahHariBatalCuti)
						,THCP_LASTUPDATE = SYSDATE
						,THCP_USERUPDATE = '$user'
					WHERE THCP.THCP_ID = (
						SELECT MAX(SUB_THCP.THCP_ID)
						FROM TRANS_HAK_CUTI_PEG SUB_THCP
						WHERE SUB_THCP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
							AND SUB_THCP.REF_JENIS_CUTI_RJC_KODE = '$kodeJenisCuti'
							AND SUB_THCP.THCP_ISBATAL = '0'
							)
					";
				$this->db->query($sqlUpdateTransHakCutiPegawai);
			}
		} // end of $rowDataUsulan->KODE_STATUS_ABSEN == RSA_CUTI_TAHUNAN && $rowDataUsulan->STATUS_VERIF == '1' 
		

		$sqlGetAllDetailUsulanCuti = "
			SELECT TO_CHAR(DTUC.DTUC_TGL, 'DD-MM-YYYY') AS TGL_DETAIL
				,DTUC.*
			FROM DET_TRANS_USULAN_CUTI DTUC
			WHERE DTUC_IS_BATAL = '0'
				AND DTUC.TUC_ID = '$kodeTrans'
			ORDER BY DTUC.DTUC_TGL ASC
		";
		$queryGetDetailUsulanCutiAktif = $this->db->query($sqlGetAllDetailUsulanCuti);

		/*
		 *  BATALKAN PENGAJUAN TRANS_ABSENSI_PEGAWAI
		 */
		$this->dbSetBatalTransAbsensiPegawai($arrParams);
		/*
		 *  BATALKAN DET_TRANS_USULAN_CUTI
		 */
		$this->db->query($sqlUpdateDetailUsulanCuti);

		// batal per (pilihan) tanggal
		if(!empty($arrParams['chkBatalPerTanggal']) && !empty($arrParams['idDetTransTanggalBatal'])) {
			
			// batal per pilihan tanggal
			if(count($idDetTransTanggalBatal) < $queryGetDetailUsulanCutiAktif->num_rows()) {

				// update tanggal MIN dan tanggal MAX di TRANS_USULAN_CUTI
				$getTglMinMax = $this->db->query("
					SELECT TO_CHAR(MIN(DTUC.DTUC_TGL), 'DD-MM-YYYY') AS TGL_MIN
						,TO_CHAR(MAX(DTUC.DTUC_TGL), 'DD-MM-YYYY') AS TGL_MAX
					FROM DET_TRANS_USULAN_CUTI DTUC
					WHERE DTUC.TUC_ID = '$kodeTrans'
						AND DTUC.DTUC_IS_BATAL = '0'
						AND DTUC.DTUC_ID NOT IN ($strIdDetTransTanggalBatal)
				");

				if($getTglMinMax->num_rows() > 0) {
					$rowTglMinMax = $getTglMinMax->row();
					$tglMin = $rowTglMinMax->TGL_MIN;
					$tglMax = $rowTglMinMax->TGL_MAX;

					// update TRANS_USULAN_CUTI
					$this->db->set('TUC_TGL_MULAI', "TO_DATE('$tglMin','DD-MM-YYYY')", FALSE);
					$this->db->set('TUC_TGL_SELESAI', "TO_DATE('$tglMax', 'DD-MM-YYYY')", FALSE);
					$this->db->set('TUC_LASTUPDATE', "SYSDATE", FALSE);
					$this->db->set('TUC_USERUPDATE', $user);
					$this->db->where('TUC_ID', $kodeTrans);
					$this->db->update("TRANS_USULAN_CUTI");
				}

				if($rowDataUsulan->STATUS_BATAL == '0' && $rowDataUsulan->STATUS_VERIF == '1') {

					//insert into trans_absensi_pegawai
					$paramsInsertDateGroup = array(
						'dataDetailUsulanCuti' => $queryGetDetailUsulanCutiAktif->result_array(),
						'idDetTransBatal' => $idDetTransTanggalBatal,
						'kodePegawai' => $kodePegawai,
						'kodeStatusAbsen' => $kodeStatusAbsen,
						'keteranganCuti' => $keteranganCuti,
					);
					$this->dbInsertTransAbsensiDateGroup($paramsInsertDateGroup);

				} // end of if($rowDataUsulan->STATUS_BATAL == '0' && $rowDataUsulan->STATUS_VERIF == '1')
			} else {
				// batal semua tanggal -> batalkan pengajuan TRANS_USULAN_CUTI
				$this->dbSetBatalTransUsulanCuti($arrParams);

			}


		} else {
			// update TRANS_USULAN_CUTI
			$this->dbSetBatalTransUsulanCuti($arrParams);
			
		}

		if($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();

			$paramsGetEsign = array(
				'kategori' => RKDD_KODE_CUTI,
				'id_data' => $kodeTrans
			);
			$getEsign = $this->dataTransDigitalSign($paramsGetEsign);
			if(!empty($getEsign)) {
				$signRssBatalCuti = $this->signRssBatalCuti($arrParams);
				if($signRssBatalCuti['status'] === FALSE) {
					return $signRssBatalCuti;
				}
			}

			$response['status'] = TRUE;
			$response['msg'] = "Usulan Cuti berhasil dibatalkan";
		} else {
			$this->db->trans_rollback();
			
			$response['status'] = FALSE;
			$response['msg'] = "Terjadi kesalahan saat mengupdate data usulan cuti. Data usulan cuti belum berhasil dibatalkan.";
		}
		
		return $response;
	}
	
	public function dbSetBatalTransUsulanCuti($params = array()) {
		$alasanBatalKode = $params['refAlasan'];
		$keteranganBatal = $params['keteranganBatalUsulanCuti'];
		$kodeTrans = $params['hiddenKodeTransBatal'];
		$user = $this->session->userdata('userid');

		// update TRANS_USULAN_CUTI
		$sqlUpdateTransUsulanCuti = "
			UPDATE TRANS_USULAN_CUTI
			SET TUC_IS_BATAL = '1',
				REF_ALASAN_RALS_KODE = '$alasanBatalKode',
				TUC_KETERANGAN_BATAL = '$keteranganBatal',
				TUC_LASTUPDATE = SYSDATE,
				TUC_USERUPDATE = '$user'
			WHERE TUC_ID = '$kodeTrans'
		";

		$query = $this->db->query($sqlUpdateTransUsulanCuti);

		$rkddKodeCuti = RKDD_KODE_CUTI;
		// SET BATAL TRANS_DOKUMEN_DIGITAL
		$sqlUpdateTransDokumenDigital = "
			UPDATE TRANS_DOKUMEN_DIGITAL
			SET TDD_IS_BATAL = '1',
				TDD_TGL_BATAL = SYSDATE,
				TDD_USER_BATAL = '$user'
			WHERE TDD_ID_DATA = '$kodeTrans'
				AND REF_KAT_DOK_DIGITAL_RKDD_KODE = '{$rkddKodeCuti}'
		";
		$queryTdd =$this->db->query($sqlUpdateTransDokumenDigital);

		return $query && $queryTdd ?? FALSE;
	}
	
	public function dbSetBatalTransAbsensiPegawai($params = array()) {
		$alasanBatalKode = $params['refAlasan'];
		$keteranganBatal = $params['keteranganBatalUsulanCuti'];
		$kodeTrans = $params['hiddenKodeTransBatal'];
		$user = $this->session->userdata('userid');

		// update TRANS_ABSENSI_PEGAWAI
		$sqlUpdateTransAbsensiPegawai = "
			UPDATE TRANS_ABSENSI_PEGAWAI TAP 
			SET TAP.TABPEG_ISBATAL = '1',
				TAP.TABPEG_RALS_KODE = '$alasanBatalKode',
				TAP.TABPEG_KET_BATAL = 'cancelled by system: $keteranganBatal',
				TAP.TABPEG_BATALDATE = SYSDATE,
				TAP.TABPEG_USERBATAL = '$user'
			WHERE TABPEG_ISBATAL = '0'
				AND TAP.TABPEG_ID IN (
				/* menangani data lama. mantis: 4836 */
				SELECT TUC.TRANS_ABS_PEG_TABPEG_ID
				FROM TRANS_USULAN_CUTI TUC
				WHERE TUC.TUC_ID = '$kodeTrans'
					AND TUC.TUC_IS_BATAL = '0'
				/* menangani data baru. mantis: 4836  */
				UNION
				SELECT DTUC.TRANS_ABS_PEG_TABPEG_ID
				FROM DET_TRANS_USULAN_CUTI DTUC
				WHERE DTUC.TUC_ID = '$kodeTrans'
					AND DTUC.DTUC_IS_BATAL = '0'			
			)
		";

		$query = $this->db->query($sqlUpdateTransAbsensiPegawai);

		return $query;
	}

	function dbGetJabatanStrukturalByParams($params = array()) {
		if(!isset($params['kodeJenisJabatan'])) {
			$kodeJenisJabatan = REF_JENIS_JAB_STRUKTURAL_SDM;
		} else {
			$kodeJenisJabatan = $params['kodeJenisJabatan'];
		}
	
		if(!isset($params['tanggal'])) {
			$tanggal = date("d-m-Y");
		} else {
			$tanggal = $params['tanggal'];
		}

		$sql = "
			SELECT
				TJS.MST_PEGAWAI_MPG_KODE
				,MP.MPG_GELAR_DEPAN
				,MP.MPG_NAMA
				,MPG_KODE
				,MPG_NIP
				,MP.MPG_GELAR_BELAKANG
				,TJS.REF_JNS_JB_STR_RJJABS_KODE
				,RJABS.RJJABS_NAMA
				,TJSPEG_IS_PLT
			FROM TRANS_JAB_STRUK_PEG TJS
			LEFT JOIN MST_PEGAWAI MP ON TJS.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
			LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJABS ON TJS.REF_JNS_JB_STR_RJJABS_KODE = RJABS.RJJABS_KODE
			WHERE
				TJS.REF_JNS_JB_STR_RJJABS_KODE = '$kodeJenisJabatan'
				--AND TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TRUNC(TJSPEG_TGL_SKMULAI) AND TRUNC(NVL(TJSPEG_TGL_SKSELESAI, SYSDATE))
				AND TJSPEG_ISAKTIF = '1'
			ORDER BY TJSPEG_TGL_SKMULAI DESC
		";

		$query = $this->db->query($sql);

		$gelarDepan = "";
		$gelarBelakang = "";
		$nama = "";
		$kodePegawai = "";
		$nip = "";
		$jabatan = "";
	
		if ($query->num_rows() > 0) {
			$row = $query->row();
			if (!empty($row->MPG_GELAR_DEPAN)) {
				$gelarDepan = $row->MPG_GELAR_DEPAN . " ";
			}
			if (!empty($row->MPG_GELAR_BELAKANG)) {
				$gelarBelakang = ", " . $row->MPG_GELAR_BELAKANG . " ";
			}
			$nama = $row->MPG_NAMA;

			$nama = $gelarDepan . $nama . $gelarBelakang;
			$kodePegawai = $row->MPG_KODE;
			$nip = $row->MPG_NIP;
		if(!empty($row->TJSPEG_IS_PLT)) {
			$jabatan .= 'Plt. ';
		}
			$jabatan .= $row->RJJABS_NAMA;
		}

		$retval = array(
			'kodePegawai' => $kodePegawai,
			'nama' => $nama,
			'nip' => $nip,
			'jabatan' => $jabatan
		);

		return $retval;
	}

	function isExistTransAbsensiPegByParams($kodePegawai, $tanggalMulai, $tanggalSelesai) {
		$sql = "
			SELECT TABPEG_ID
			FROM TRANS_ABSENSI_PEGAWAI TAP
			WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
				AND (TRUNC(TABPEG_TGL_AWAL) <= TO_DATE('$tanggalSelesai', 'DD-MM-YYYY') AND TRUNC(TABPEG_TGL_AKHIR) >= TO_DATE('$tanggalMulai', 'DD-MM-YYYY'))
				AND NVL(TABPEG_ISBATAL, '0') = '0'
		";

		$query = $this->db->query($sql);

		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	function isExistTransUsulanCutiByParams($kodePegawai, $tanggalMulai, $tanggalSelesai) {
		$sql = "
			SELECT TUC_ID
			FROM TRANS_USULAN_CUTI TUC
			WHERE TUC.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
				AND (TRUNC(TUC.TUC_TGL_MULAI) <= TO_DATE('$tanggalSelesai', 'DD-MM-YYYY') AND TRUNC(TUC.TUC_TGL_SELESAI) >= TO_DATE('$tanggalMulai', 'DD-MM-YYYY'))
				AND NVL(TUC_IS_BATAL, '0') = '0'
		";

		$query = $this->db->query($sql);

		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function dbGetTotalCutiDiambilByPeriode($kodePegawai, $arrParams = array()) {

		$this->load->model('sdm/info_sisa_cuti_model');

		$currentYear = date("Y");

		$tglAwal = "01-01-$currentYear";
		$tglAkhir = "31-12-$currentYear";
		if (!empty($arrParams['tglAwal']) && !empty($arrParams['tglAkhir'])) {
			$tglAwal = $arrParams['tglAwal'];
			$tglAkhir = $arrParams['tglAkhir'];
		}

		if (!empty($arrParams['kodeStatusAbsen'])) {
			$kodeStatusAbsen = $arrParams['kodeStatusAbsen'];
		} else {
			$kodeStatusAbsen = RSA_CUTI_TAHUNAN;
		}

		$paramsStrQuery = array(
			'kodePegawai' => $kodePegawai,
			'tglAwal' => $tglAwal,
			'tglAkhir' => $tglAkhir,
			'kodeStatusAbsen' => $kodeStatusAbsen
		);

		$strQueryTotalCuti = $this->info_sisa_cuti_model->strQueryTotalCuti($paramsStrQuery);
		$sql = "
			SELECT (
				$strQueryTotalCuti
			)  AS JUMLAH_CUTI
			FROM DUAL
		";

		$query = $this->db->query($sql);

		return $query->row_array();
	}

	public function dbGetJumlahHariPengajuanCuti($kodePegawai, $tanggalAwal, $tanggalAkhir) {
		$query = $this->db->query("
			SELECT
				SUM(CASE WHEN (
					-- CEK KETIDAKHADIRAN
					SELECT COUNT(TAP.TABPEG_ID) 
					FROM TRANS_ABSENSI_PEGAWAI TAP 
					JOIN REF_STATUS_ABSEN RSA ON RSA.RSA_KODE = TAP.REF_STATUS_ABSEN_RSA_KODE
					WHERE DT BETWEEN TAP.TABPEG_TGL_AWAL AND TAP.TABPEG_TGL_AKHIR
						AND TAP.MST_PEGAWAI_MPG_KODE = '{$kodePegawai}'
						AND RSA.RSA_JENIS = '0'
						AND NVL(TABPEG_ISBATAL, '0') = '0'
					) > 0 
					THEN 0
				ELSE
					-- CEK TERPENGARUH HARI LIBUR NASIONAL
					CASE WHEN (
						SELECT CASE WHEN MSH.MSHARI_TIPE_SHIFT = '1' THEN
							(RFS.RSK_STATUS_LIBUR_NAS)
							ELSE '0'
							END
						FROM REF_SHIFT RFS
						LEFT JOIN MST_SHIFT_HARI MSH ON MSH.REF_SHIFT_RSK_KODE = RFS.RSK_KODE 
						LEFT JOIN REF_HARI ON REF_HARI.RHARI_KODE = MSH.REF_HARI_RHARI_KODE                                                                            
						WHERE RFS.RSK_ISAKTIF = 1 
							AND RFS.RSK_KODE =
								NVL(
								(SELECT DISTINCT REF_SHIFT_RSK_KODE
								FROM TRANS_UBAH_SHIFT
								WHERE MST_PEGAWAI_MPG_KODE = '{$kodePegawai}'
								AND DT BETWEEN TUSHIFT_TGL_AWAL AND TUSHIFT_TGL_AKHIR),
	
								(SELECT DISTINCT TRANS_SHIFT_RSK_KODE
								FROM TRANS_SHIFT_PEGAWAI A
								WHERE MST_PEGAWAI_MPG_KODE = '{$kodePegawai}'
								AND DT BETWEEN TSP_TGL_AWAL AND TSP_TGL_AKHIR)
								)
								AND REF_HARI.RHARI_KODE_DB = TO_CHAR(DT, 'D')
						) = 1 THEN (
						-- CEK KEBERADAAN SETTING LIBUR NASIONAL
						CASE 
							WHEN (
							SELECT COUNT(MHLN.MHLN_ID)
							FROM MST_HARI_LIBUR_NASIONAL MHLN
							WHERE TRUNC(MHLN.MHLN_TANGGAL) = DT 
								AND MHLN.REF_JNS_LIBUR_RJHL_KODE IN ('01', '02') -- HARI LIBUR NASIONAL DAN CUTI BERSAMA
								AND MHLN.MHLN_ISAKTIF = '1'
							) = 1 
							THEN 0
							ELSE 1
						END)
					ELSE 
						(
						SELECT CASE WHEN MSH.MSHARI_TIPE_SHIFT = '1' THEN 1 ELSE 0 END AS MSHARI_TIPE_SHIFT
						FROM REF_SHIFT RFS
						LEFT JOIN MST_SHIFT_HARI MSH ON MSH.REF_SHIFT_RSK_KODE = RFS.RSK_KODE 
						LEFT JOIN REF_HARI ON REF_HARI.RHARI_KODE = MSH.REF_HARI_RHARI_KODE                                                                            
						WHERE RFS.RSK_ISAKTIF = '1'
							AND RFS.RSK_KODE =
								NVL(
								(SELECT DISTINCT REF_SHIFT_RSK_KODE
								FROM TRANS_UBAH_SHIFT
								WHERE MST_PEGAWAI_MPG_KODE = '{$kodePegawai}'
								AND DT BETWEEN TUSHIFT_TGL_AWAL AND TUSHIFT_TGL_AKHIR),
	
								(SELECT DISTINCT TRANS_SHIFT_RSK_KODE
								FROM TRANS_SHIFT_PEGAWAI A
								WHERE MST_PEGAWAI_MPG_KODE = '{$kodePegawai}'
								AND DT BETWEEN TSP_TGL_AWAL AND TSP_TGL_AKHIR)
								)
							AND REF_HARI.RHARI_KODE_DB = TO_CHAR(DT, 'D')
						)	
					END
				END) JUMLAH_CUTI
			FROM (
		 		SELECT TO_DATE('$tanggalAwal', 'dd-mm-yyyy') + LEVEL - 1 dt
		 		FROM DUAL CONNECT BY LEVEL <= TO_DATE('$tanggalAkhir', 'dd-mm-yyyy') - TO_DATE('$tanggalAwal', 'dd-mm-yyyy') + 1
			) TBL
		");

		if ($query->num_rows() > 0) {
			return $query->row()->JUMLAH_CUTI;
		} else {
			return 0;
		}
	}
	
	public function dbGetDetailTanggalCuti($kodePegawai, $tanggalAwal, $tanggalAkhir) {
		$query = $this->db->query("
			SELECT * FROM (
				SELECT
					TO_CHAR(DT, 'DD-MM-YYYY') AS TANGGAL
					,NVL(NVL(
						(
						SELECT CASE WHEN B.MSHARI_TIPE_SHIFT = '1' THEN 1
						 ELSE 0 END
						FROM TRANS_UBAH_SHIFT A
						LEFT JOIN MST_SHIFT_HARI B ON A.REF_SHIFT_RSK_KODE = B.REF_SHIFT_RSK_KODE
						LEFT JOIN REF_HARI C ON B.REF_HARI_RHARI_KODE = C.RHARI_KODE
						WHERE A.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
						AND (DT BETWEEN A.TUSHIFT_TGL_AWAL AND A.TUSHIFT_TGL_AKHIR)
						AND TO_CHAR(DT, 'D') = C.RHARI_KODE_DB),
						(
						SELECT CASE WHEN B.MSHARI_TIPE_SHIFT = '1' THEN 1
						 ELSE 0 END
						FROM TRANS_SHIFT_PEGAWAI A
						LEFT JOIN MST_SHIFT_HARI B ON A.TRANS_SHIFT_RSK_KODE = B.REF_SHIFT_RSK_KODE
						LEFT JOIN REF_HARI C ON B.REF_HARI_RHARI_KODE = C.RHARI_KODE
						WHERE A.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
						AND (DT BETWEEN A.TSP_TGL_AWAL AND A.TSP_TGL_AKHIR)
						AND TO_CHAR(DT, 'D') = C.RHARI_KODE_DB)
					),0) IS_HARI_KERJA
					,CASE WHEN (
						/* TERPENGARUH LIBUR NASIONAL? */
						SELECT CASE WHEN MSH.MSHARI_TIPE_SHIFT = '1' THEN
								(RFS.RSK_STATUS_LIBUR_NAS)
								ELSE '0'
								END
						FROM REF_SHIFT RFS
						LEFT JOIN MST_SHIFT_HARI MSH ON MSH.REF_SHIFT_RSK_KODE = RFS.RSK_KODE 
						LEFT JOIN REF_HARI ON REF_HARI.RHARI_KODE = MSH.REF_HARI_RHARI_KODE                                                                            
						WHERE RFS.RSK_ISAKTIF = 1 
								AND RFS.RSK_KODE =
								NVL(
										(SELECT DISTINCT REF_SHIFT_RSK_KODE
										FROM TRANS_UBAH_SHIFT
										WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
										AND DT BETWEEN TUSHIFT_TGL_AWAL AND TUSHIFT_TGL_AKHIR),

										(SELECT DISTINCT TRANS_SHIFT_RSK_KODE
										FROM TRANS_SHIFT_PEGAWAI A
										WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
										AND DT BETWEEN TSP_TGL_AWAL AND TSP_TGL_AKHIR)
									)
								AND REF_HARI.RHARI_KODE_DB = TO_CHAR(DT, 'D')
							) = 1 THEN  (
								CASE 
									WHEN (
										SELECT COUNT(MHLN.MHLN_ID)
										FROM MST_HARI_LIBUR_NASIONAL MHLN
										WHERE TRUNC(MHLN.MHLN_TANGGAL) = DT 
											AND MHLN.REF_JNS_LIBUR_RJHL_KODE IN ('01', '02') -- HARI LIBUR NASIONAL DAN CUTI BERSAMA
											AND MHLN.MHLN_ISAKTIF = '1'
										) = 1
										THEN 1
									ELSE 0
								END
								)
							ELSE 0
							END
							IS_TERPENGARUH_LIBUR_NAS
				FROM (
						SELECT TO_DATE('$tanggalAwal', 'dd-mm-yyyy') + LEVEL - 1 dt
						FROM DUAL CONNECT BY LEVEL <= TO_DATE('$tanggalAkhir', 'dd-mm-yyyy') - TO_DATE('$tanggalAwal', 'dd-mm-yyyy') + 1
				) TBL
			) 
			WHERE IS_HARI_KERJA = 1 AND IS_TERPENGARUH_LIBUR_NAS = 0            
		");

		return $query;

	}    

	function dbGetListDetailCuti($params) {

		$this->load->model('sdm/info_sisa_cuti_model');

		$strQueryDetailCuti = $this->info_sisa_cuti_model->strQueryDetailCuti($params);
		$query = $this->db->query($strQueryDetailCuti);

		return $query;
	}

	public function dbGetTransHakCuti($params = array()) {
		$addWhere = "";
		
		$kodePegawai = $params['kodePegawai'];
		$rangeTahun = -2;
		$tahunCuti = date('Y');
		$kodeStatusAbsen = RSA_CUTI_TAHUNAN;
		
		if(!empty($params['tahunCuti'])) {
			$tahunCuti = $params['tahunCuti'];
		}
		
		if(!empty($params['kodeStatusAbsen'])) {
			// jika cuti bersama -> cuti bersama punya form cetakan tersendiri
			// selain cuti bersama, diasumsikan sbg cetakan CUTI TAHUNAN
			if($params['kodeStatusAbsen'] == RSA_CUTI_BERSAMA) {
				$kodeStatusAbsen = $params['kodeStatusAbsen'];
			}
		}
		
		if(isset($params['rangeTahun'])) {
			$rangeTahun = $params['rangeTahun'];
		}
		
		$addWhere .= "AND THCP.THCP_TAHUN BETWEEN ($tahunCuti + ($rangeTahun)) AND $tahunCuti";
		
		$query = $this->db->query("
			SELECT
				THCP_ID \"transIdHakCuti\",
				THCP_TAHUN \"tahunCuti\",
				MST_PEGAWAI_MPG_KODE \"kodePegawai\",
				TO_CHAR(THCP_TGL_MULAI, 'DD-MM-YYYY') \"tanggalMulai\",
				THCP_HAK_CUTI \"jumlahHakCuti\",
				THCP_ISBATAL \"isBatal\",
				THCP_RALS_KODE \"alasanBatal\",
				THCP_KET_BATAL \"keteranganBatal\",
				TO_CHAR(THCP_BATALDATE, 'DD-MM-YYYY') \"tanggalBatal\",
				REF_JENIS_CUTI_RJC_KODE \"kodeJenisCuti\",
				RSA.RSA_KODE \"kodeStatusAbsen\",
				THCP_SISA_CUTI \"jumlahSisaCuti\",
				MP.REF_STATUS_PEG_RSPG_KODE \"statusPegawai\",
				RSP.RJPG_NAMA \"namaStatusPegawai\"
			FROM TRANS_HAK_CUTI_PEG THCP
			JOIN REF_JENIS_CUTI RJC ON RJC.RJC_KODE = THCP.REF_JENIS_CUTI_RJC_KODE
			JOIN REF_STATUS_ABSEN RSA ON RJC.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
			JOIN MST_PEGAWAI MP ON MP.MPG_KODE = THCP.MST_PEGAWAI_MPG_KODE
			JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
			WHERE THCP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
				AND NVL(THCP.THCP_ISBATAL, '0') = '0'
				AND RSA.RSA_KODE = '$kodeStatusAbsen'
				$addWhere
			ORDER BY THCP.THCP_TAHUN ASC /* important to keep sorting in asc by THCP_TAHUN bc used in another function -> dbHitungRekapSisaCuti */
		");

		return $query;
	}

	public function dbGetDataStokCutiPegawai($params = array()) {
		$tahunBerlalu = 1;
		$kodePegawai = $params['kodePegawai'];
		$kodeJenisCuti = REF_JENIS_CUTI_TAHUNAN;

		if (isset($params['tahunBerlalu'])) {
			$tahunBerlalu = intval($params['tahunBerlalu']);
		}

		$query = $this->db->query("
			SELECT 
				THCP_ID
				,TO_CHAR(ADD_MONTHS(SYSDATE, -(12*$tahunBerlalu)), 'YYYY') TAHUN
				,THCP.THCP_HAK_CUTI AS JUMLAH_HAK_CUTI
				,CASE 
					WHEN $tahunBerlalu > 0
					THEN 
						CASE 
						WHEN THCP.THCP_SISA_CUTI > 6 
							THEN 6 
						ELSE THCP.THCP_SISA_CUTI 
						END
					ELSE
					THCP.THCP_SISA_CUTI 
				END AS JUMLAH_SISA_CUTI
			FROM TRANS_HAK_CUTI_PEG THCP
			WHERE THCP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
					AND THCP_TAHUN = TO_CHAR(ADD_MONTHS(SYSDATE, -(12*$tahunBerlalu)), 'YYYY')
					AND NVL(THCP.THCP_ISBATAL, '0') = '0'
					AND THCP.REF_JENIS_CUTI_RJC_KODE = '$kodeJenisCuti'
			ORDER BY THCP.THCP_TAHUN ASC
		");

		return $query;
	}
	
	// dipanggil ketika simpan approval cuti
	function dbHitungRekapSisaCuti($data = array(), $jumlahCutiDiambil = 0, $tahun = 0) {
		$totalSisaCuti = 0;
		$countData = count($data);
		$lastIndex = $countData-1;
		$tmpSisaCuti= 0;
		
		if(empty($tahun)) {
			$tahun = date("Y");
		}

		$defaultHakCuti = 0;
		$row = $data[0];
		$dataDefaultHakCuti = $this->getDefaultHakCutiPegawai($row); 
		if($dataDefaultHakCuti->num_rows() > 0) {
			$defaultHakCuti = $dataDefaultHakCuti->row()->HAK_CUTI;
		}
		
		foreach ($data as $index => $currData) {
			$sisaCuti = $currData['jumlahSisaCuti'];
			$transIdHakCuti = $currData['transIdHakCuti'];
			$tahunCuti = $currData['tahunCuti'];
			$kodePegawai = $currData['kodePegawai'];
			$userId = $this->session->userdata('userid');
			
			// cek apakah pegajuan cuti di tahun berjalan? jika pengajuan cuti untuk tahun depan, maka saldo TIDAK akan dipotong maks. menjadi 6
			if($tahun == date('Y')) {
				// jika bukan tahun berjalan (CURRENT YEAR)
				if($tahunCuti < $tahun) {
					if($sisaCuti > 6) {
						$sisaCuti = 6; // set maksimal sisa cuti = 6
					}

					// hitung N-2
					// cek apakah pernah ambil cuti range 2 tahun ke belakang
					$n2 = $tahun - 2;
					if($tahunCuti == $n2) {

						$jumlahAmbilCutiN2 = $this->db->query("
							SELECT COUNT(TUC.TUC_ID) AS JUMLAH_AMBIL_CUTI_N2
							FROM TRANS_USULAN_CUTI TUC
							WHERE MST_PEGAWAI_MPG_KODE = '{$kodePegawai}'
								AND TO_CHAR(TUC_TGL_MULAI, 'YYYY') >= '{$n2}' 
								AND TO_CHAR(TUC_TGL_SELESAI, 'YYYY') < '{$tahun}'
								AND TUC_IS_BATAL = '0'
						")->row()->JUMLAH_AMBIL_CUTI_N2;

						// jika pernah ambil cuti di tahun N-2 sampai N-1, maka sisa cuti N-2 = 0
						if($jumlahAmbilCutiN2 > 0) {
							$sisaCuti = 0;
						}
					}
				}
			}
			
			/*
			 * hitung sisa cuti berjenjang:
			 * jika sisa cuti tidak mencukupi, maka akan dikurangkan dari sisa cuti tahun berikutnya
			 * data TRANS_HAK_CUTI_PEG diurutkan berdasarkan tahun (ASC)
			 */
			if($jumlahCutiDiambil > 0) {
				$tmpSisaCuti = $sisaCuti - $jumlahCutiDiambil;
				if($tmpSisaCuti < 0) {
					$sisaCuti = 0;
					$jumlahCutiDiambil = abs($tmpSisaCuti);
				} else {
					$sisaCuti = $tmpSisaCuti;
					$jumlahCutiDiambil = 0;
				}

				$this->db->set('THCP_LASTUPDATE', 'SYSDATE', FALSE);
				$this->db->set('THCP_USERUPDATE', $userId);
				$this->db->set('THCP_SISA_CUTI', $sisaCuti);
				$this->db->where('THCP_ID', $transIdHakCuti);
				$this->db->update('TRANS_HAK_CUTI_PEG');
				
				if($index == $lastIndex) {
					// jika data terakhir bukan data cuti tahun berjalan/tahun ke depan, maka insert data baru
					if ($tahunCuti != $tahun) {
						//echo 'insert data baru tahun ' . $tahun . '<br>';
						//echo 'hutang cuti dari tahun sebelumnya: ' . $jumlahCutiDiambil . '<br>';
						// tambahkan sisa hak cuti tahun sebelumnya dengan default hak cuti -> THCP_HAK_CUTI tahun berjalan
						$defaultHakCuti += intval($sisaCuti);
						$sisaCuti = $defaultHakCuti - intval($jumlahCutiDiambil);
					} else {
						$sisaCuti -= $jumlahCutiDiambil;
					}
				}
			}
			
			//echo 'transIdHakCuti: ' . $transIdHakCuti . '<br>';
			//echo 'index-' . $index . ': total sisa cuti= ' . $sisaCuti. '<br>';
			
			$totalSisaCuti += $sisaCuti;
		}
		
		return $totalSisaCuti;
	}
	
//    function dbHitungSisaCuti($data = array(), $jumlahCutiDiambil = 0, $tahun = 0) {
//        $totalSisaCuti = 0;
//        $countData = count($data);
//        $lastIndex = $countData-1;
//        $tmpSisaCuti= 0;
//        
//        if(empty($tahun)) {
//            $tahun = date("Y");
//        }
//        
//        foreach ($data as $index => $currData) {
//            $sisaCuti = $currData['jumlahSisaCuti'];
//            $tahunCuti = $currData['tahunCuti'];
//            
//            // jika bukan tahun berjalan (CURRENT YEAR)
//            if($tahunCuti != $tahun) {
//                if($sisaCuti > 6) {
//                    $sisaCuti = 6; // set maksimal sisa cuti = 6
//                }
//            }
//            
//            /*
//             * hitung sisa cuti berjenjang:
//             * jika sisa cuti tidak mencukupi, maka akan dikurangkan dari sisa cuti tahun berikutnya
//             * data TRANS_HAK_CUTI_PEG diurutkan berdasarkan tahun (ASC)
//             */
//            if($jumlahCutiDiambil > 0) {
//                $tmpSisaCuti = $sisaCuti - $jumlahCutiDiambil;
//                if($tmpSisaCuti < 0) {
//                    $sisaCuti = 0;
//                    $jumlahCutiDiambil = abs($tmpSisaCuti);
//                } else {
//                    $sisaCuti = $tmpSisaCuti;
//                    $jumlahCutiDiambil = 0;
//                }
//                
//                if($index == $lastIndex) {
//                    // jika data terakhir bukan data cuti tahun berjalan, maka insert data baru
//                    if($tahunCuti != $tahun) {
//
//                        $defaultHakCuti = $this->defaultJumlahHakCuti;
//                        // tambahkan sisa hak cuti tahun sebelumnya dengan default hak cuti -> THCP_HAK_CUTI tahun berjalan
//                        $defaultHakCuti += intval($sisaCuti);
//                        $sisaCuti = $defaultHakCuti - intval($jumlahCutiDiambil);
//                    } else {
//                        $sisaCuti -= $jumlahCutiDiambil;
//                    }
//                }
//            }
//            
//            $totalSisaCuti += $sisaCuti;
//        }
//        
//        return $totalSisaCuti;
//    }
	
	/*
	 * Untuk menghitung sisa cuti kumulatif berjenjang:
	 * jika sisa cuti tidak mencukupi, maka akan dikurangkan dari sisa cuti tahun berikutnya
	 * data TRANS_HAK_CUTI_PEG diurutkan berdasarkan tahun (ASC)
	 * @param   array $data   data cuti
	 * @param   array $params parameter yang diterima: jumlahCutiDiambil, tahunCuti
	 * 
	 * @return  array
	 */
	function dbHitungSisaCutiByParams($data = array(), $params = array()) {
		$return = array(
			'detailSisaCuti' => array(),
			'totalSisaCuti' => 0,
		);
		
		$totalSisaCuti = 0;
		$countData = count($data);
		$lastIndex = $countData-1;
		$tmpSisaCuti= 0;
		$jumlahCutiDiambil = 0;
		$tahun = date("Y");
		
		if(!empty($params['jumlahCutiDiambil'])) {
			$jumlahCutiDiambil = $params['jumlahCutiDiambil'];
		}
		
		if(!empty($params['tahunCuti'])) {
			$tahun = $params['tahunCuti'];
		}
		
		$tmpDetailSisaCuti = array();
		foreach ($data as $index => $currData) {
			$sisaCuti = $currData['jumlahSisaCuti'];
			$tahunCuti = $currData['tahunCuti'];

			// jika bukan tahun berjalan (CURRENT YEAR)
			if($tahunCuti < $tahun) {
				if($sisaCuti > 6) {
					$sisaCuti = 6; // set maksimal sisa cuti = 6
				}
			}
			
			/*
			 * hitung sisa cuti berjenjang:
			 * jika sisa cuti tidak mencukupi, maka akan dikurangkan dari sisa cuti tahun berikutnya
			 * data TRANS_HAK_CUTI_PEG diurutkan berdasarkan tahun (ASC)
			 */
			if($jumlahCutiDiambil > 0) {
				$tmpSisaCuti = $sisaCuti - $jumlahCutiDiambil;
				if($tmpSisaCuti < 0) {
					$sisaCuti = 0;
					$jumlahCutiDiambil = abs($tmpSisaCuti);
				} else {
					$sisaCuti = $tmpSisaCuti;
					$jumlahCutiDiambil = 0;
				}
				
				if($index == $lastIndex) {
					// jika data terakhir bukan data cuti tahun berjalan, maka insert data baru
					if($tahunCuti != $tahun) {

						$defaultHakCuti = 0;
						// tambahkan sisa hak cuti tahun sebelumnya dengan default hak cuti -> THCP_HAK_CUTI tahun berjalan
						$defaultHakCuti += intval($sisaCuti);
						$sisaCuti = $defaultHakCuti - intval($jumlahCutiDiambil);
					} else {
						$sisaCuti -= $jumlahCutiDiambil;
					}
				}
			} // end of jumlahCutiDiambil
			
			$totalSisaCuti += $sisaCuti;
			
			// detail sisa cuti per tahun
			$tmpDetailSisaCuti[] = array(
				'tahun' => $tahunCuti,
				'sisa' => $sisaCuti
			);

		} // end of foreach
		
		// set padding array data cuti (padding: 3 tahun)
		$detailSisaCuti = array();
		$tmpTahunSisaCuti = 0;
		$revTmpDetailSisaCuti = array_reverse($tmpDetailSisaCuti);
		
		for($i = 0; $i < 3; $i++) {
			if(!empty($revTmpDetailSisaCuti[$i])) {
				$tmpTahunSisaCuti = $revTmpDetailSisaCuti[$i]['tahun'];
				$tmpArrSisaCuti =  $revTmpDetailSisaCuti[$i];
				
			} else {
				$tmpTahunSisaCuti--;
				
				$tmpArrSisaCuti = array(
					'tahun' => $tmpTahunSisaCuti,
					'sisa' => 0
				);
			}
			
			$detailSisaCuti[] = $tmpArrSisaCuti;
		} // end of for: set padding array data cuti
		
		$return['detailSisaCuti'] = array_reverse($detailSisaCuti);
		$return['totalSisaCuti'] = $totalSisaCuti;
		
		return $return;
	}
	
	/*
	 * menghitung sisa cuti sama seperti function dbHitungSisaCutiByParams, namun mengabaikan jumlah cuti yang diambil
	 */
	
	function dbHitungSisaPengajuanCutiByParams($data = array(), $params = array()) {
		$return = array(
			'detailSisaPengajuan' => array(),
			'totalSisaPengajuan' => 0,
		);
		
		$totalSisaCuti = 0;
		$tahun = date("Y");
		
		if(!empty($params['tahun'])) {
			$tahun = $params['tahun'];
		}
		
		$tmpDetailSisaCuti = array();
		foreach ($data as $index => $currData) {
			$sisaCuti = $currData['jumlahSisaCuti'];
			$tahunCuti = $currData['tahunCuti'];
			$kodePegawai = $currData['kodePegawai'];
		
			// jika bukan tahun berjalan (CURRENT YEAR)
			if($tahunCuti < $tahun) {
				if($sisaCuti > 6) {
					$sisaCuti = 6; // set maksimal sisa cuti = 6
				}

				// hitung N-2
				// cek apakah pernah ambil cuti range 2 tahun ke belakang
				$n2 = $tahun - 2;
				if($tahunCuti == $n2) {

					$jumlahAmbilCutiN2 = $this->db->query("
						SELECT COUNT(TUC.TUC_ID) AS JUMLAH_AMBIL_CUTI_N2
						FROM TRANS_USULAN_CUTI TUC
						WHERE MST_PEGAWAI_MPG_KODE = '{$kodePegawai}'
							AND TO_CHAR(TUC_TGL_MULAI, 'YYYY') >= '{$n2}' 
							AND TO_CHAR(TUC_TGL_SELESAI, 'YYYY') < '{$tahun}'
							AND TUC_IS_BATAL = '0'
					")->row()->JUMLAH_AMBIL_CUTI_N2;

					// jika pernah ambil cuti di tahun N-2 sampai N-1, maka sisa cuti N-2 = 0
					if($jumlahAmbilCutiN2 > 0) {
						$sisaCuti = 0;
					}
				}
			}
		
			$totalSisaCuti += $sisaCuti;
			
			// detail sisa cuti per tahun
			$tmpDetailSisaCuti[] = array(
				'tahun' => $tahunCuti,
				'sisa' => $sisaCuti
			);

		} // end of foreach
		
		// set padding array data cuti (padding: 3 tahun)
		$detailSisaCuti = array();
		$tmpTahunSisaCuti = 0;
		$revTmpDetailSisaCuti = array_reverse($tmpDetailSisaCuti);
		
		for($i = 0; $i < 3; $i++) {
			if(!empty($revTmpDetailSisaCuti[$i])) {
				$tmpTahunSisaCuti = $revTmpDetailSisaCuti[$i]['tahun'];
				$tmpArrSisaCuti =  $revTmpDetailSisaCuti[$i];
				
			} else {
				$tmpTahunSisaCuti--;
				
				$tmpArrSisaCuti = array(
					'tahun' => $tmpTahunSisaCuti,
					'sisa' => 0
				);
			}
			
			$detailSisaCuti[] = $tmpArrSisaCuti;
		} // end of for: set padding array data cuti
		
		$return['detailSisaPengajuan'] = array_reverse($detailSisaCuti);
		$return['totalSisaPengajuan'] = $totalSisaCuti;
		
		return $return;
	}
	
	function dbCekIsKepalaUnit($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$tanggal = date("d-m-Y");
	
		if(!empty($params['tanggal'])) {
			$tanggal = $params['tanggal'];
		}
		
		$query = $this->db->query("
			SELECT TJSP.MST_PEGAWAI_MPG_KODE
				,MU.MSU_KODE
				,MU.MST_PEGAWAI_MPG_KODE
				,CASE 
					WHEN TJSP.MST_PEGAWAI_MPG_KODE = MU.MST_PEGAWAI_MPG_KODE
						THEN '1'
					ELSE 
						'0'
				END \"isKepalaUnit\"			
			FROM (
				SELECT ROW_NUMBER() OVER (PARTITION BY TJSP.MST_PEGAWAI_MPG_KODE ORDER BY TJSP.TJSPEG_ID DESC) RN
						,TJSP.*
				FROM TRANS_JAB_STRUK_PEG TJSP
				WHERE TJSP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
				AND TJSP.TJSPEG_ISAKTIF = '1'
				AND TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TRUNC(TJSPEG_TGL_SKMULAI) AND TRUNC(NVL(TJSPEG_TGL_SKSELESAI, SYSDATE))
			) TJSP
			LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TJSP.MST_UNIT_MSU_KODE
			WHERE TJSP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
				AND TJSP.RN = 1
		");

		if($query->num_rows() > 0) {
			if($query->row()->isKepalaUnit) {
				return TRUE;
			} else {
				return FALSE;
			}
		} else {
			return FALSE;
		}
	}
	
	function dbCekIsKepalaUnitNonStrukturalUnderTopParent($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$tanggal = date("d-m-Y");
		
		if(!empty($params['tanggal'])) {
			$tanggal = $params['tanggal'];
		}
	
		$query = $this->db->query("
			SELECT TJFP.MST_PEGAWAI_MPG_KODE
				,MU.MSU_KODE
				,MU.MST_PEGAWAI_MPG_KODE
				,CASE 
					WHEN TJFP.MST_PEGAWAI_MPG_KODE = MU.MST_PEGAWAI_MPG_KODE
						THEN '1'
					ELSE 
						'0'
				END \"isKepalaUnit\"
				,MSU_PARENT
			FROM (
				SELECT ROW_NUMBER() OVER (PARTITION BY SUB_TJFP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TJFP.TJFPEG_ID DESC) RN
						,SUB_TJFP.*
				FROM TRANS_JAB_FUNGSIONAL_PEG SUB_TJFP
				WHERE SUB_TJFP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
				AND SUB_TJFP.TJFPEG_ISAKTIF = '1'
				AND TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TRUNC(TJFPEG_TGL_SKMULAI) AND LAST_DAY(ADD_MONTHS(TJFPEG_TGL_SKMULAI,TJFPEG_MASA_JABATAN))
			) TJFP
			LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TJFP.MST_UNIT_MSU_KODE
			WHERE TJFP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
				AND TJFP.RN = 1
		");

		if($query->num_rows() > 0) {
		$row = $query->row();
			if($row->isKepalaUnit && $row->MSU_PARENT == '01') {
				return TRUE;
			} else {
				return FALSE;
			}
		} else {
			return FALSE;
		}
	}
	
	public function dbVerifPj($params) {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
		);

		$paramsDataVerif = $params['dataVerif'];
		$paramsDataCuti = $params['dataCuti'];
		$trIdUsulanCuti = $paramsDataCuti['TR_ID'];

		$userId = $this->session->userdata('userid');
		$statusFwSign = FALSE;
		$msgFwSign = "";

		$dataCuti = $this->dbGetDataPegawaiUsulCutiById($trIdUsulanCuti);
		if($dataCuti->num_rows() == 0) {
			$response['msg'] = "Data cuti tidak ditemukan. Verifikasi tidak dapat dilanjutkan.";

			return $response;
		}

		$rowCuti = $dataCuti->row();
		// jika ada lampiran, verifikasi hanya dapat dilakukan oleh userSupervisorCuti
		if(!in_array($userId, $this->userSupervisorCuti) && !empty($rowCuti->KODE_JENIS_DOKUMEN)) {
			$response['msg'] = "Verifikasi " . $rowCuti->NAMA_CUTI . " (cuti yang melampirkan dokumen pendukung) hanya dapat dilakukan oleh verifikator cuti.<br>Silakan hubungi SDM untuk melakukan verifikasi cuti ini.";

			return $response;
		}

		$this->db->trans_begin();

		// set verif = 1
		if(!empty($paramsDataVerif['statusVerifPj'])) {
			// cek status verif pj, pastikan belum diverif agar tidak meneruskan ttd secara berulang (lebih dari 1x)
			// cuti2 yg tidak perlu ttd atasan langsung & direktur:

			if((in_array($rowCuti->KODE_STATUS_ABSEN, array(RSA_CUTI_BERSAMA)) || !(in_array($rowCuti->KODE_STATUS_PEGAWAI, array($this->kodeStatusPegawaiCpns, $this->kodeStatusPegawaiPns)) && in_array($rowCuti->KODE_STATUS_ABSEN, $this->arrCutiTanpaEsign)) ) && $rowCuti->STATUS_VERIF_PJ == '0') {
				$paramsGetDataTujuanTtd = array(
					'trIdUsulanCuti' => $paramsDataCuti['TR_ID']
				);
				$dataTujuanTtd = $this->dbGetDataTujuanTtd($paramsGetDataTujuanTtd);
				// pr($dataTujuanTtd, false);

				if($dataTujuanTtd['status']) {
					
					$tanggalPengajuan = $rowCuti->TANGGAL_PENGAJUAN_NUMBER;
					$tanggalImplementasiEsign = '01-06-2023';
					if(strtotime($tanggalPengajuan) >= strtotime($tanggalImplementasiEsign)) {

						$fw = $this->forwardSignRssFormCuti($dataTujuanTtd);
						// pr($fw, false);

						$statusFwSign = $fw['status'];
						$msgFwSign = !empty($fw['message'])? "<b><i>Digital Sign service:</i></b> " . $fw['message']: '';
						if(!$statusFwSign) {
							$response['log'] = $fw['data'];
							$response['msg'] = $msgFwSign;

							if(!empty($fw['data']['data_tujuan'])) {
								foreach ($fw['data']['data_tujuan'] as $key => $value) {
									if($value['message'] == 'Data akun tidak ditemukan') {
										$response['msg'] .= "<br>Data akun <i>digital sign</i> atasan (kepala satker) tidak ditemukan/belum terdaftar.";
										break;
									}
								}
							}

							$bypassVerifCutiEsign = (BYPASS_VERIF_CUTI_ESIGN && in_array($this->session->userdata('userid'), $this->userSupervisorCuti));
							if(!$bypassVerifCutiEsign) {
								return $response;
							}

						}
					}
				} else {
					$response['msg'] = "Data tujuan tanda tangan digital tidak ditemukan. Proses verif tidak dapat dilanjutkan.";

					return $response;
				}
			}


		}
		// end of !empty($paramsDataVerif['statusVerifPj'])

		$this->db->set('TUC_TGL_VERIF_PJ', 'SYSDATE', FALSE);
		$this->db->set('TUC_USER_VERIF_PJ', $userId);

		$this->db->set('TUC_IS_VERIF_PJ', $paramsDataVerif['statusVerifPj']);
		$this->db->set('TUC_KETERANGAN_VERIF_DOK', $paramsDataVerif['keteranganStatusVerifPj']);
		$msgType = "Verifikasi";
		
		$this->db->where("TUC_ID", $trIdUsulanCuti);
		$this->db->update("TRANS_USULAN_CUTI");
		
		if($this->db->trans_status() === TRUE) {

			$response['msg'] = "$msgType pengajuan cuti berhasil disimpan.<br>";

			if(!empty($paramsDataVerif['statusVerifPj'])) {

				if($statusFwSign) {
					$response['msg'] .= $msgFwSign;
				}
			} else {
				$response['msg'] .= "Keterangan verifikasi berhasil disimpan.";

			}

			$response['status'] = TRUE;

			$this->db->trans_commit();
		} else {
			$response['msg'] = "Terjadi kesalahan. $msgFwSign <br> $msgType pengajuan cuti gagal dilakukan. Untuk keterangan lebih lanjut silakan hubungi administrator IT.";
			$response['status'] = FALSE;

			$this->db->trans_rollback();
		}
		
		return $response;
	}
	
	public function dbGetPersentaseCutiSatker($params = array()) {
		$satker = $params['satkerPersentaseCuti'];
		$bulan = $params['bulanPersentaseCuti'];
		$tahun = $params['tahunPersentaseCuti'];

		$kodeUnit = msuKodeArrToStr($satker);
		$date = DateTime::createFromFormat('d-m-Y', "01-$bulan-$tahun");
		// tgl awal dlm tiap bulan selalu dimulai dari tgl 01
		$tanggalAwal = $date->format('01-m-Y');
		// mendapatkan tgl terakhir dari parameter bulan dan tahun
		$tanggalAkhir = $date->format('t-m-Y');
		
		$query = $this->db->query("
			SELECT 
				TO_CHAR(DT, 'DD-MM-YYYY') TANGGAL
				,MHLN.MHLN_NAMA_LIBUR
				,(
					SELECT 
					LISTAGG((
						(SELECT 
						SUB_MP.MPG_NAMA
						FROM TRANS_USULAN_CUTI TUC
						JOIN DET_TRANS_USULAN_CUTI DTUC ON DTUC.TUC_ID = TUC.TUC_ID
						JOIN MST_PEGAWAI SUB_MP ON SUB_MP.MPG_KODE = TUC.MST_PEGAWAI_MPG_KODE
						WHERE TUC.MST_PEGAWAI_MPG_KODE = TBL_TUP.MST_PEGAWAI_MPG_KODE
							AND TRUNC(DTUC.DTUC_TGL) = DT
							AND NVL(DTUC.DTUC_IS_BATAL, '0') = '0'
							AND TUC.TUC_STATUS_VERIF = '1')
					), '; ') WITHIN GROUP (ORDER BY TBL_TUP.MPG_NAMA) AS NAMA_PEGAWAI_CUTI
					FROM (
						SELECT TUP.*, MP.MPG_NAMA
						FROM (
						SELECT MAX(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE 
						FROM TRANS_UNIT_PEGAWAI SUB_TUP
						WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND NVL(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), TO_DATE('$tanggalAwal', 'DD-MM-YYYY')) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
							AND SUB_TUP.MST_UNIT_MSU_KODE IN ($kodeUnit)
						GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE
						) MAX_TUP 
						JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
						JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE
					) TBL_TUP 
				)  AS NAMA_PEGAWAI_CUTI
				,(
					SELECT 
						COUNT(
							(SELECT DTUC.DTUC_ID 
							FROM TRANS_USULAN_CUTI TUC
							JOIN DET_TRANS_USULAN_CUTI DTUC ON DTUC.TUC_ID = TUC.TUC_ID
							WHERE TUC.MST_PEGAWAI_MPG_KODE = TBL_TUP.MST_PEGAWAI_MPG_KODE
								AND TRUNC(DTUC.DTUC_TGL) = DT
								AND NVL(DTUC.DTUC_IS_BATAL, '0') = '0'
								AND TUC.TUC_STATUS_VERIF = '1')
						) AS JML_PEGAWAI_CUTI
					FROM (
							SELECT TUP.*
							FROM (
								SELECT MAX(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE 
								FROM TRANS_UNIT_PEGAWAI SUB_TUP
								WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND NVL(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), TO_DATE('$tanggalAwal', 'DD-MM-YYYY')) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
										AND SUB_TUP.MST_UNIT_MSU_KODE IN ($kodeUnit)
								GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE       
							) MAX_TUP 
							JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
					) TBL_TUP
				) AS JML_PEGAWAI_CUTI
				,(
					SELECT 
						COUNT(
							(SELECT DTUC.DTUC_ID 
							FROM TRANS_USULAN_CUTI TUC
							JOIN DET_TRANS_USULAN_CUTI DTUC ON DTUC.TUC_ID = TUC.TUC_ID
							WHERE TUC.MST_PEGAWAI_MPG_KODE = TBL_TUP.MST_PEGAWAI_MPG_KODE
								AND TRUNC(DTUC.DTUC_TGL) = DT
								AND NVL(DTUC.DTUC_IS_BATAL, '0') = '0'
								AND TUC.TUC_STATUS_VERIF = '1'
								AND TUC.REF_STATUS_ABSEN_RSA_KODE = '03')
						) AS JML_PEGAWAI_CUTI
					FROM (
							SELECT TUP.*
							FROM (
								SELECT MAX(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE 
								FROM TRANS_UNIT_PEGAWAI SUB_TUP
								WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND NVL(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), TO_DATE('$tanggalAwal', 'DD-MM-YYYY')) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
										AND SUB_TUP.MST_UNIT_MSU_KODE IN ($kodeUnit)
								GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE       
							) MAX_TUP 
							JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
					) TBL_TUP
				) AS JML_CUTI_TAHUNAN
				,(
					SELECT 
						COUNT(
							(SELECT DTUC.DTUC_ID 
							FROM TRANS_USULAN_CUTI TUC
							JOIN DET_TRANS_USULAN_CUTI DTUC ON DTUC.TUC_ID = TUC.TUC_ID
							WHERE TUC.MST_PEGAWAI_MPG_KODE = TBL_TUP.MST_PEGAWAI_MPG_KODE
								AND TRUNC(DTUC.DTUC_TGL) = DT
								AND NVL(DTUC.DTUC_IS_BATAL, '0') = '0'
								AND TUC.TUC_STATUS_VERIF = '1'
								AND TUC.REF_STATUS_ABSEN_RSA_KODE = '27')
						) AS JML_PEGAWAI_CUTI
					FROM (
							SELECT TUP.*
							FROM (
								SELECT MAX(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE 
								FROM TRANS_UNIT_PEGAWAI SUB_TUP
								WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND NVL(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), TO_DATE('$tanggalAwal', 'DD-MM-YYYY')) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
										AND SUB_TUP.MST_UNIT_MSU_KODE IN ($kodeUnit)
								GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE       
							) MAX_TUP 
							JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
					) TBL_TUP
				) AS JML_CUTI_SAKIT        
				,(
					SELECT 
						COUNT(
							(SELECT DTUC.DTUC_ID 
							FROM TRANS_USULAN_CUTI TUC
							JOIN DET_TRANS_USULAN_CUTI DTUC ON DTUC.TUC_ID = TUC.TUC_ID
							WHERE TUC.MST_PEGAWAI_MPG_KODE = TBL_TUP.MST_PEGAWAI_MPG_KODE
								AND TRUNC(DTUC.DTUC_TGL) = DT
								AND NVL(DTUC.DTUC_IS_BATAL, '0') = '0'
								AND TUC.TUC_STATUS_VERIF = '1'
								AND TUC.REF_STATUS_ABSEN_RSA_KODE = '24')
						) AS JML_PEGAWAI_CUTI
					FROM (
							SELECT TUP.*
							FROM (
								SELECT MAX(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE 
								FROM TRANS_UNIT_PEGAWAI SUB_TUP
								WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND NVL(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), TO_DATE('$tanggalAwal', 'DD-MM-YYYY')) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
										AND SUB_TUP.MST_UNIT_MSU_KODE IN ($kodeUnit)
								GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE       
							) MAX_TUP 
							JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
					) TBL_TUP
				) AS JML_CUTI_PENTING
				,(
					SELECT 
						COUNT(
							(SELECT DTUC.DTUC_ID 
							FROM TRANS_USULAN_CUTI TUC
							JOIN DET_TRANS_USULAN_CUTI DTUC ON DTUC.TUC_ID = TUC.TUC_ID
							WHERE TUC.MST_PEGAWAI_MPG_KODE = TBL_TUP.MST_PEGAWAI_MPG_KODE
								AND TRUNC(DTUC.DTUC_TGL) = DT
								AND NVL(DTUC.DTUC_IS_BATAL, '0') = '0'
								AND TUC.TUC_STATUS_VERIF = '1'
								AND TUC.REF_STATUS_ABSEN_RSA_KODE = '25')
						) AS JML_PEGAWAI_CUTI
					FROM (
							SELECT TUP.*
							FROM (
								SELECT MAX(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE 
								FROM TRANS_UNIT_PEGAWAI SUB_TUP
								WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND NVL(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), TO_DATE('$tanggalAwal', 'DD-MM-YYYY')) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
										AND SUB_TUP.MST_UNIT_MSU_KODE IN ($kodeUnit)
								GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE       
							) MAX_TUP 
							JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
					) TBL_TUP
				) AS JML_CUTI_BERSAMA
				,(
					SELECT 
						COUNT(
							(SELECT DTUC.DTUC_ID 
							FROM TRANS_USULAN_CUTI TUC
							JOIN DET_TRANS_USULAN_CUTI DTUC ON DTUC.TUC_ID = TUC.TUC_ID
							WHERE TUC.MST_PEGAWAI_MPG_KODE = TBL_TUP.MST_PEGAWAI_MPG_KODE
								AND TRUNC(DTUC.DTUC_TGL) = DT
								AND NVL(DTUC.DTUC_IS_BATAL, '0') = '0'
								AND TUC.TUC_STATUS_VERIF = '1'
								AND TUC.REF_STATUS_ABSEN_RSA_KODE = '26')
						) AS JML_PEGAWAI_CUTI
					FROM (
							SELECT TUP.*
							FROM (
								SELECT MAX(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE 
								FROM TRANS_UNIT_PEGAWAI SUB_TUP
								WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND NVL(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), TO_DATE('$tanggalAwal', 'DD-MM-YYYY')) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
										AND SUB_TUP.MST_UNIT_MSU_KODE IN ($kodeUnit)
								GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE       
							) MAX_TUP 
							JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
					) TBL_TUP
				) AS JML_CUTI_BESAR
				,(
					SELECT 
						COUNT(
							(SELECT DTUC.DTUC_ID 
							FROM TRANS_USULAN_CUTI TUC
							JOIN DET_TRANS_USULAN_CUTI DTUC ON DTUC.TUC_ID = TUC.TUC_ID
							WHERE TUC.MST_PEGAWAI_MPG_KODE = TBL_TUP.MST_PEGAWAI_MPG_KODE
								AND TRUNC(DTUC.DTUC_TGL) = DT
								AND NVL(DTUC.DTUC_IS_BATAL, '0') = '0'
								AND TUC.TUC_STATUS_VERIF = '1'
								AND TUC.REF_STATUS_ABSEN_RSA_KODE = '23')
						) AS JML_PEGAWAI_CUTI
					FROM (
							SELECT TUP.*
							FROM (
								SELECT MAX(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE 
								FROM TRANS_UNIT_PEGAWAI SUB_TUP
								WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND NVL(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), TO_DATE('$tanggalAwal', 'DD-MM-YYYY')) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
										AND SUB_TUP.MST_UNIT_MSU_KODE IN ($kodeUnit)
								GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE       
							) MAX_TUP 
							JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
					) TBL_TUP
				) AS JML_CUTI_MELAHIRKAN
				,(
					SELECT 
							COUNT(TBL_TUP.MPG_NAMA)
					FROM (
							SELECT TUP.*, MP.MPG_NAMA
							FROM (
								SELECT MAX(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE 
								FROM TRANS_UNIT_PEGAWAI SUB_TUP
								WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND NVL(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), TO_DATE('$tanggalAwal', 'DD-MM-YYYY')) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
										AND SUB_TUP.MST_UNIT_MSU_KODE IN ($kodeUnit)
								GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE       
							) MAX_TUP 
							JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
							JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE
					) TBL_TUP
				) AS JML_TOTAL_PEGAWAI
				,TO_CHAR(ROUND(
				(
				(SELECT 
					COUNT(
						(SELECT DTUC.DTUC_ID 
						FROM TRANS_USULAN_CUTI TUC
						JOIN DET_TRANS_USULAN_CUTI DTUC ON DTUC.TUC_ID = TUC.TUC_ID
						WHERE TUC.MST_PEGAWAI_MPG_KODE = TBL_TUP.MST_PEGAWAI_MPG_KODE
							AND TRUNC(DTUC.DTUC_TGL) = DT
							AND NVL(DTUC.DTUC_IS_BATAL, '0') = '0'
							AND TUC.TUC_STATUS_VERIF = '1')
					) AS JML_PEGAWAI_CUTI
				FROM (
						SELECT TUP.*
						FROM (
							SELECT MAX(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE 
							FROM TRANS_UNIT_PEGAWAI SUB_TUP
							WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND NVL(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), TO_DATE('$tanggalAwal', 'DD-MM-YYYY')) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
									AND SUB_TUP.MST_UNIT_MSU_KODE IN ($kodeUnit)
							GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE       
						) MAX_TUP 
						JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
				) TBL_TUP) / 
						(SELECT 
								COUNT(TBL_TUP.MPG_NAMA)
						FROM (
								SELECT TUP.*, MP.MPG_NAMA
								FROM (
									SELECT MAX(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE 
									FROM TRANS_UNIT_PEGAWAI SUB_TUP
									WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND NVL(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), TO_DATE('$tanggalAwal', 'DD-MM-YYYY')) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
											AND SUB_TUP.MST_UNIT_MSU_KODE IN ($kodeUnit)
									GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE       
								) MAX_TUP 
								JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
								JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE
						) TBL_TUP)
				) * 100, 2), '90.99') AS PERSENTASE_PEGAWAI_CUTI    
			FROM (
				SELECT TO_DATE('$tanggalAwal', 'DD-MM-YYYY') + LEVEL - 1 DT
				FROM DUAL CONNECT BY LEVEL <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') - TO_DATE('$tanggalAwal', 'DD-MM-YYYY') + 1
			) I_TGL LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON TRUNC(MHLN.MHLN_TANGGAL) = TRUNC(I_TGL.DT)
			ORDER BY DT
			");
		
		return $query;
	}
	
	public function dbCekExistDetTransUsulanCuti($params = array()) {
		$trId = $params['TR_ID'];
		$this->db->where('DTUC.TUC_ID', $trId);
		$query = $this->db->get('DET_TRANS_USULAN_CUTI DTUC');
		
		if($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function dbInsertDetTransUsulanCuti($params = array()) {
		$dataTanggalCuti = $params['dataTanggalCuti'];
		$refJenisCuti = $params['postData']['refJenisCuti'];
		$detailSisaPengajuan = $params['detailSisaPengajuan'];
		$transIdUsulanCuti = $params['transIdUsulanCuti'];
		$transIdAbsensi = !empty($params['transIdAbsensi'])? $params['transIdAbsensi']: '';
		$user = $this->session->userdata('userid');
		
		$counter = 0;
		$tmpSisaCuti = 0;
		$tmpTahun = 0;
		$tahun = 0;

		// get init counter index
		if ($refJenisCuti == RSA_CUTI_TAHUNAN) {
			// set default value for tmpSisaCuti
			foreach ($detailSisaPengajuan as $index => $value) {
				if ($value['sisa'] > 0) {
					$tmpSisaCuti = $value['sisa'];
					$tmpTahun = $value['tahun'];
					$counter = $index;

					break;
				} else {
					continue;
				}
			}
		}

		// insert into DET_TRANS_USULAN_CUTI
		foreach ($dataTanggalCuti->result() as $row) {
			if ($refJenisCuti == RSA_CUTI_TAHUNAN) {

				if ($tmpSisaCuti <= 0) {
					$counter++;
					$tmpSisaCuti = $detailSisaPengajuan[$counter]['sisa'];
					$tmpTahun = $detailSisaPengajuan[$counter]['tahun'];
				}
				$tahun = $tmpTahun;
				$tmpSisaCuti--;
			} else {
				$tahun = date("Y");
			}

			$tanggalCuti = $row->TANGGAL;

			$this->db->set('DTUC_ID', 'SC_DET_TRANS_USULAN_CUTI.NEXTVAL', FALSE);
			$this->db->set('TUC_ID', $transIdUsulanCuti);
			$this->db->set('DTUC_TGL', "TO_DATE('$tanggalCuti', 'DD-MM-YYYY')", FALSE);
			$this->db->set('DTUC_INSERTDATE', 'SYSDATE', FALSE);
			$this->db->set('DTUC_USERINSERT', $user);
			$this->db->set('DTUC_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->set('DTUC_USERUPDATE', $user);
			$this->db->set('DTUC_TAHUN_CUTI', $tahun);
			$this->db->set('TRANS_ABS_PEG_TABPEG_ID', $transIdAbsensi);
			$this->db->insert("DET_TRANS_USULAN_CUTI");
		}
	}

	function dbGetTanggalCutiById($params = array()) {
		$trIdUsulanCuti = $params['hiddenKodeTransBatal'];

		$query = $this->db->query("
			SELECT DTUC.DTUC_ID TR_ID_DET_CUTI
				,TO_CHAR(DTUC.DTUC_TGL, 'DD-MM-YYYY') AS TGL_CUTI
			FROM DET_TRANS_USULAN_CUTI DTUC
			WHERE DTUC.TUC_ID = '$trIdUsulanCuti'
				AND DTUC.DTUC_IS_BATAL = '0'
		");

		$response = array(
			'status' => FALSE,
			'data' => array()
		);

		if($query->num_rows() > 0) {
			$response['status'] = TRUE;
			$response['data'] = $query->result_array();
		}

		return $response;
	}

	/* membentuk group per range tanggal dan insert ke trans_absensi_pegawai
	 * $params['dataDetailUsulanCuti'] -> harus menyediakan index, minimal:
	 * -- DTUC_ID
	 * -- TGL_DETAIL [TO_CHAR(DTUC.DTUC_TGL, 'DD-MM-YYYY')]
	 * 
	 * $params['idDetTransBatal']; // array
	 * return void (n/a)
	**/
	public function dbInsertTransAbsensiDateGroup($params = array()) {

		$dataDetailUsulanCuti = $params['dataDetailUsulanCuti']; 
		$idDetTransBatal = !empty($params['idDetTransBatal'])? $params['idDetTransBatal']: array(); 
		$kodePegawai = $params['kodePegawai'];
		$kodeStatusAbsen = $params['kodeStatusAbsen'];
		$keteranganCuti = $params['keteranganCuti'];
		$user = $this->session->userdata('userid');
		
		$tmpDetTransCuti = array();
		$groupTglIndex = 0;
		$tmpLastTgl = '';

		$counterDetailAktif = 0;
		foreach($dataDetailUsulanCuti as $key => $row) {
			if(!in_array($row['DTUC_ID'], $idDetTransBatal)) {

				$currentDate = $row['TGL_DETAIL'];
				if($counterDetailAktif > 0) {
					$date = DateTime::createFromFormat('d-m-Y', $tmpLastTgl);
					$nextDate = $date->add(DateInterval::createFromDateString("1 day"));
					$tmpLastTgl = $nextDate->format('d-m-Y');
				} else {
					$tmpLastTgl = $currentDate;
				}

				if($tmpLastTgl != $currentDate) {
					$tmpLastTgl = $currentDate;
					$groupTglIndex++;
				}

				$tmpDetTransCuti[$groupTglIndex][] = $row;
				$counterDetailAktif++;
			} // end of !in_array($row['DTUC_ID'], $idDetTransBatal)
		} // end of foreach

		// insert BARIS BARU TRANS_ABSENSI_PEGAWAI
		foreach ($tmpDetTransCuti as $keyGroup => $rowGroup) {
			$headGroup = $rowGroup[0];
			$tailGroup = end($rowGroup);
			$rangeTglAwal = $headGroup['TGL_DETAIL'];
			$rangeTglAkhir = $tailGroup['TGL_DETAIL'];

			$trIdAbs = $this->ora_get_sequence('SC_TRANS_ABSENSI_PEGAWAI');
			$sqlInsertTransAbsensiPegawai = "
				INSERT INTO TRANS_ABSENSI_PEGAWAI (
					TABPEG_ID ,
					MST_PEGAWAI_MPG_KODE ,
					TABPEG_TGL_AWAL ,
					TABPEG_TGL_AKHIR ,
					REF_STATUS_ABSEN_RSA_KODE , /* foreign key diganti dari ref_jenis_cuti ke ref_status_absen */
					TABPEG_NOURUT_CUTI ,
					TABPEG_ALASAN ,
					TABPEG_SISA_CUTI ,
					TPBYR_INSERTDATE ,
					TPBYR_USERINSERT ,
					TABPEG_ISBATAL ,
					TABPEG_RALS_KODE ,
					TABPEG_KET_BATAL ,
					TABPEG_BATALDATE ,
					TABPEG_USERBATAL ,
					TABPEG_LASTUPDATE ,
					TABPEG_USERUPDATE ,
					TABPEG_IS_BATCH
				)
				VALUES (
					'$trIdAbs',
					'$kodePegawai',
					TO_DATE('$rangeTglAwal', 'DD-MM-YYYY'),
					TO_DATE('$rangeTglAkhir', 'DD-MM-YYYY'),
					'$kodeStatusAbsen',
					NULL,
					'$keteranganCuti',
					NULL,
					SYSDATE,
					'$user',
					'0',
					NULL,
					NULL,
					NULL,
					NULL,
					SYSDATE,
					'$user',
					'0'
					)
			";
			$this->db->query($sqlInsertTransAbsensiPegawai);

			foreach ($rowGroup as $key => $rowDetail) {
				$trIdDetail = $rowDetail['DTUC_ID'];
				$tglDetail = $rowDetail['DTUC_TGL'];
				
				$this->db->set('TRANS_ABS_PEG_TABPEG_ID', $trIdAbs);
				$this->db->where('DTUC_ID', $trIdDetail);
				$this->db->update('DET_TRANS_USULAN_CUTI');
			}

		} // end of foreach ($tmpDetTransCuti as $keyGroup => $rowGroup)

	}

	public function dbBatchDetailTUC() {
		$response = array(
			'msg' => '',
			'data' => array()
		);
		
		$data = $this->db->query("
			SELECT TUC.TUC_ID TR_ID
				,CASE WHEN TRUNC(TUC_TGL_MULAI) =  TRUNC(TUC_TGL_SELESAI) THEN 1 ELSE 0 END TANGGAL_SAMA
				,TUC.* 
				,TO_CHAR(TUC.TUC_TGL_MULAI, 'DD-MM-YYYY') TUC_TGL_MULAI
				,TO_CHAR(TUC.TUC_TGL_SELESAI, 'DD-MM-YYYY') TUC_TGL_SELESAI
				,TO_CHAR(TUC.TUC_INSERTDATE, 'DD-MM-YYYY HH24:MI:SS') TUC_INSERTDATE
			FROM TRANS_USULAN_CUTI TUC
			LEFT JOIN DET_TRANS_USULAN_CUTI DTUC ON DTUC.TUC_ID = TUC.TUC_ID
			WHERE DTUC.TUC_ID IS NULL
				AND TUC.TUC_IS_BATAL = '0'
				AND TUC.TUC_STATUS_VERIF = '1'
				--AND CASE WHEN TRUNC(TUC_TGL_MULAI) =  TRUNC(TUC_TGL_SELESAI) THEN 1 ELSE 0 END != 1
				AND TO_CHAR(TUC.TUC_TGL_MULAI, 'YYYY') IN ('2019')
				--AND TUC.REF_STATUS_ABSEN_RSA_KODE = '03'
			ORDER BY TUC.TUC_TGL_MULAI DESC
				,TANGGAL_SAMA DESC
		");
		
		if($data->num_rows() > 0) {
			$this->db->trans_begin();
			
			$arrTuc = array();
			foreach ($data->result_array() as $row) {
				$kodePegawai = $row['MST_PEGAWAI_MPG_KODE'];
				$tanggalMulai = $row['TUC_TGL_MULAI'];
				$tanggalSelesai = $row['TUC_TGL_SELESAI'];
				$tanggalInsert = $row['TUC_INSERTDATE'];
				//$kodeJenisCuti = $row['REF_STATUS_ABSEN_RSA_KODE'];
				$expTanggalAkhir = explode('-', $tanggalSelesai);
				$tahun = $expTanggalAkhir[2];
				$user = $row['TUC_USERINSERT'];
						
				
				if(!$this->dbCekExistDetTransUsulanCuti($row)) {
					$dataTanggalCuti = $this->dbGetDetailTanggalCuti($kodePegawai, $tanggalMulai, $tanggalSelesai);
					
					foreach ($dataTanggalCuti->result() as $val) {
					$arrTmpTanggalCuti = array();
					$tanggalCuti = $val->TANGGAL;

					$this->db->set('DTUC_ID', 'SC_DET_TRANS_USULAN_CUTI.NEXTVAL', FALSE);
					$this->db->set('TUC_ID', $row['TR_ID']);
					$this->db->set('DTUC_TGL', "TO_DATE('$tanggalCuti', 'DD-MM-YYYY')", FALSE);
					$this->db->set('DTUC_INSERTDATE', "TO_DATE('$tanggalInsert', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
					$this->db->set('DTUC_USERINSERT', $user);
					$this->db->set('DTUC_LASTUPDATE', "TO_DATE('$tanggalInsert', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
					$this->db->set('DTUC_USERUPDATE', $user);
					$this->db->set('DTUC_TAHUN_CUTI', $tahun);
					$this->db->insert("DET_TRANS_USULAN_CUTI");
					
					$arrTmpTanggalCuti[] = $tanggalCuti;
					}
					$arrTuc[] = array(
					'TUC_ID' => $row['TR_ID'],
					'TGL_CUTI' => $arrTmpTanggalCuti
					);
				} // end of foreach dataTanggalCuti
			
			} // end of foreach data
			
			$response['data'] = $arrTuc;
			
			if($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				$response['msg'] = "batch data berhasil dilakukan";
			
			} else {
				$this->db->trans_rollback();
				$response['msg'] = "batch data GAGAL";
			}
		} else {
			$response['msg'] = 'tidak ditemukan data.';
		}
		
		return $response;
	}

	function dbBatchUpdateHakCutiByParams($params = array()) {
		//pr($params);
		$this->benchmark->mark('code_start');

		$response = array(
			'msg' => '',
			'data' => array()
		);

		$kodeStatusAbsen = RSA_CUTI_TAHUNAN;
		if(!empty($params['kodeStatusAbsen'])) {
			$kodeStatusAbsen = $params['kodeStatusAbsen'];
		}

		$tahunCuti = $params['tahunCuti'];
		$saldoBaru = $params['saldoBaru'];
		$debugMode = TRUE;
		if(isset($params['debugMode']) && $params['debugMode'] == FALSE) {
			$debugMode = FALSE;
		}

		$query = $this->db->query("
			SELECT 
				CASE 
					WHEN AMBIL_CUTI IS NOT NULL THEN 
						CASE WHEN AMBIL_CUTI >= $saldoBaru THEN 0 ELSE $saldoBaru - AMBIL_CUTI END
					ELSE $saldoBaru
				END	SISA_CUTI_UPDATE
				,TMP.*
			FROM (
				SELECT 
					NVL((SELECT COUNT(DTUC.DTUC_TGL)
					FROM TRANS_USULAN_CUTI TUC
					JOIN DET_TRANS_USULAN_CUTI DTUC ON DTUC.TUC_ID = TUC.TUC_ID
					WHERE TUC.REF_STATUS_ABSEN_RSA_KODE = '$kodeStatusAbsen'
						AND TUC.TUC_IS_BATAL = '0'					
						AND TUC.TUC_STATUS_VERIF = '1'
						AND DTUC.DTUC_IS_BATAL = '0'
						AND DTUC_TAHUN_CUTI = '$tahunCuti'
						AND TUC.MST_PEGAWAI_MPG_KODE = THCP.MST_PEGAWAI_MPG_KODE
					GROUP BY TUC.MST_PEGAWAI_MPG_KODE
					), 0) AMBIL_CUTI
					,THCP.*
					,RSA.*
				FROM TRANS_HAK_CUTI_PEG THCP
				JOIN REF_JENIS_CUTI RJC ON RJC.RJC_KODE = THCP.REF_JENIS_CUTI_RJC_KODE
				JOIN REF_STATUS_ABSEN RSA ON RSA.RSA_KODE = RJC.REF_STATUS_ABSEN_RSA_KODE
				WHERE THCP.THCP_TAHUN = '$tahunCuti'
					AND RSA.RSA_KODE = '$kodeStatusAbsen'
					AND THCP.MST_PEGAWAI_MPG_KODE NOT IN (
						--exclude: PKWT
						SELECT 
							MP.MPG_KODE 
						FROM MST_PEGAWAI MP
						JOIN (
							SELECT 
								ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI) RN
								,SUB_TUP.* 
							FROM TRANS_UNIT_PEGAWAI SUB_TUP
							WHERE TRUNC(SYSDATE) BETWEEN TRUNC(SUB_TUP.TUP_TGL_SKMULAI) AND TRUNC(NVL(SUB_TUP.TUP_TGL_SKAKHIR, SYSDATE))
						) TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP.RN = 1
						WHERE MP.REF_STATUS_PEG_RSPG_KODE = '21' --PKWT
							AND NVL(MP.MPG_IS_MENINGGAL, '0') = '0'
							AND MP.MPG_ISAKTIF = '1'
					)
			) TMP
		");

		echo "<code>";
		echo $this->db->last_query();
		echo "</code>";
		echo '<br>';

		if($query->num_rows() > 0) {
			$this->db->trans_begin();

			$arrTHCP = array();
			foreach ($query->result() as $row) {
				$hakCutiBaru = 0;
				if($kodeStatusAbsen == RSA_CUTI_BERSAMA) {
					$hakCutiBaru = $saldoBaru;
				}
				
				if($kodeStatusAbsen == RSA_CUTI_TAHUNAN) {
					$hakCutiOld = $row->THCP_HAK_CUTI;
					$selisihSaldoLamaBaru = 0;
					if(!empty($params['saldoLama'])) {
						$saldoLama = $params['saldoLama'];
						$selisihSaldoLamaBaru = $saldoLama - $saldoBaru;
					}
					$hakCutiBaru = $hakCutiOld - $selisihSaldoLamaBaru;
				}

				if(!$debugMode) {
					$userId = $this->session->userdata('userid');

					$this->db->set("THCP_HAK_CUTI", $hakCutiBaru);
					$this->db->set('THCP_LASTUPDATE', 'SYSDATE', FALSE);
					$this->db->set("THCP_USERUPDATE", $userId);
					$this->db->set('THCP_SISA_CUTI', $row->SISA_CUTI_UPDATE);
					$this->db->where('THCP_ID', $row->THCP_ID);
					$update = $this->db->update("TRANS_HAK_CUTI_PEG");
				}

				$arrTHCP[] = array(
					'THCP_ID' => $row->THCP_ID,
					'THCP_HAK_CUTI_AWAL' => $row->THCP_HAK_CUTI,
					'THCP_HAK_CUTI_UPDATE' => $hakCutiBaru,
					'THCP_SISA_CUTI_AWAL' => $row->THCP_SISA_CUTI,
					'AMBIL_CUTI' => $row->AMBIL_CUTI,
					'SISA_CUTI_UPDATE' => $row->SISA_CUTI_UPDATE
				);
			}
			
			$row = $query->row();
			// pr($row);
			$namaStatusAbsen = $row->RSA_NAMA;
			$response['data'] = $arrTHCP;
			echo str_repeat("*", 32) . '<br>';
			echo str_pad($namaStatusAbsen, 32, "*", STR_PAD_BOTH) . '<br>';
			echo str_repeat("*", 32) . '<br>';
			echo "Total Rows: ". $query->num_rows() . "<br>";
			echo "DEBUG MODE: ";
			echo $debugMode?'TRUE': 'FALSE';
			echo "<br>";
			echo "<br>";

			if($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				$response['msg'] = "update batch data saldo <b>$namaStatusAbsen</b> berhasil dilakukan";
			} else {
				$this->db->trans_rollback();
				$response['msg'] = "update batch data saldo <b>$namaStatusAbsen</b> GAGAL";
			}
		} else {
			$response['msg'] = 'tidak ditemukan data.';
		}

		$this->benchmark->mark('code_end');
		echo '<b>Execution time: ' . $this->benchmark->elapsed_time('code_start', 'code_end') . '</b>';

		return $response;
	}

	function simpanPdfFormCuti($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => "Simpan file pengajuan cuti gagal."
		);
		// set pdf output to FILE
		$params['pdfDest'] = 'F';
		$params['generateQrCode'] = !empty($params['passphrase'])? TRUE: FALSE;
		//$dataCuti = array();
		$dataCuti = $this->generateFormCutiPdf($params, TRUE);

		if($dataCuti['useEsign']) {
			// jika passphrase isi: cuti diinput oleh user ybs; jika kosong, cuti diinput oleh pjsdm
			// passphrase terisi otomatis lakukan tanda tangan digital
			if(!empty($params['passphrase'])) {
				// add params passphrase to dataCuti
				$dataCuti['passphrase'] = $params['passphrase'];

				$sign = $this->signRssFormCuti($dataCuti);
				$digisignMsg = "Proses tanda tangan digital ";

				if($sign['valid_account'] == '1') {
					$response['status'] = $sign['status'];
					$response['msg'] = $digisignMsg . '(akun valid): ' . $sign['message'];

				} else {
					$response['msg'] = $digisignMsg . '(akun tidak valid): ' . $sign['message'];
				}

			} else {
				$response['msg'] = "Passphrase kosong. Proses simpan tidak dapat dilanjutkan tanpa ttd digital.";
			}
		} else {
			$response['status'] = TRUE;
			$response['msg'] = "File pengajuan cuti berhasil disimpan.";
		}

		return $response;
	}

	function generateFormCutiPdf($params = array(), $returnData = FALSE) {
		if(!empty($params)) {
			$get = $params;
		} else {
			if($this->input->post('requestFromSimetrisNet')){
				$get = $this->input->post();
				$returnData = TRUE;
			} else {
				$get = $this->input->get();
			}
		}

		$data = array();
		$namaFile = '';

		if (!empty($get['trId'])) {
			$kodeTrans = $get['trId'];
			$models = array('sdm/trans_pengajuan_cuti_model');
			$this->load->model($models);

			// SELECT DATA
			$dataCuti = $this->dbGetDataPegawaiUsulCutiById($kodeTrans);
			
			if ($dataCuti->num_rows()) {

				$fieldData = $dataCuti->row_array();
				$kodePegawai = $fieldData['KODE_PEGAWAI'];
				$tanggalMulai = $fieldData['TANGGAL_MULAI'];
			
				$data['data'] = $fieldData;

				$arrStatusPegawai = array($this->kodeStatusPegawaiPns , $this->kodeStatusPegawaiCpns, $this->kodeStatusPegawaiP3k);
				$strStatusPegawai = '';
				if(in_array($fieldData['KODE_STATUS_PEGAWAI'], $arrStatusPegawai)) {
					$strStatusPegawai = 'pns';
				} else {
					$strStatusPegawai = 'nonpns';
				}
				$data = array_merge($data, array_combine(array('kodeStatusPegawaiPns', 'kodeStatusPegawaiCpns', 'kodeStatusPegawaiP3k'), $arrStatusPegawai));

				// set nama File
				if(!empty($get['namaFile'])) {
					$namaFile = $get['namaFile'];
				} else {
					$namaFile = 'rss_' . RKDD_KODE_CUTI . '_' . $fieldData['TR_ID'] . '_' . $fieldData['KODE_PEGAWAI'] . '_' . $strStatusPegawai . '.pdf';
				}
				$data['namaFile'] = $namaFile;

				// set token qrcode untuk esign
				$data['tokenQrcode'] = sha1(RKDD_KODE_CUTI . $fieldData['TR_ID'] . time());

				if(!empty($get['localFilePath'])) {
					$localFilePath = $get['localFilePath'];
				} else {
					$localFilePath = ESIGN_UNSIGNED_PATH;
				}
				$fullPathNamaFile = $localFilePath . '/' . $namaFile;
				$data['fullPathNamaFile'] = $fullPathNamaFile;

				// pdf destination: see /application/libraries/tcpdf/tcpdf.php function Output()
				$pdfDest = !empty($get['pdfDest'])? $get['pdfDest']: 'I';
				$data['pdfDest'] = $pdfDest;

				// untuk menghandle data lama (belum mekakai qrcode)
				if(isset($get['generateQrCode'])) {

					// KHUSUS PNS: RSA_CUTI_ALASAN_PENTING, RSA_CUTI_BESAR, RSA_CUTI_LUAR_TN cetak form & tidak memakai e-sign
					if(in_array($fieldData['KODE_STATUS_PEGAWAI'], array($this->kodeStatusPegawaiCpns, $this->kodeStatusPegawaiPns)) && in_array($fieldData['KODE_STATUS_ABSEN'], array(RSA_CUTI_LUAR_TN))) {
						$data['generateQrCode'] = FALSE;
					} else {
						$data['generateQrCode'] = $get['generateQrCode'];
					}
				} else {
						$data['generateQrCode'] = FALSE;
				}
				
				// get data pimpinan
				$dataPimpinan = $this->dbGetDataTujuanTtd(array('trIdUsulanCuti' => $get['trId']));
				$namaUnit = $fieldData['NAMA_UNIT'];

				$data['namaUnit'] = $namaUnit;
				$data['namaKaUnit'] = $dataPimpinan['dataKaUnit']['namaKaUnit'];
				$data['nipKaUnit'] = $dataPimpinan['dataKaUnit']['nipKaUnit'];
				$data['kodePegawaiKaUnit'] = $dataPimpinan['dataKaUnit']['kodePegawaiKaUnit'];
				$data['jabatanKaUnit'] = $dataPimpinan['dataKaUnit']['jabatanKaUnit'];

				$data['tokenQrcodeAtasanLangsung'] = '';
				if(!empty($get['tokenQrcodeAtasanLangsung'])) {
					$data['tokenQrcodeAtasanLangsung'] = $get['tokenQrcodeAtasanLangsung'];
				}

				$data['namaDir'] = $dataPimpinan['dataDir']['nama'];
				$data['nipDir'] = $dataPimpinan['dataDir']['nip'];
				$data['kodePegawai'] = $dataPimpinan['dataDir']['kodePegawai'];
				$data['jabatanDir'] = $dataPimpinan['dataDir']['jabatan'];

				$arrLampiran = array();
				foreach($dataCuti->result() as $lampiran) {
					if($lampiran->NAMA_FILE) {

						$arrLampiran[] = array(
							'namaFile' => $lampiran->NAMA_FILE,
							'lokasiFile' => $lampiran->LOKASI_FILE
						);
					}
				} // end of foreach $dataCuti->result()
				$data['lampiran'] = $arrLampiran;				
				
				$date = DateTime::createFromFormat('d-m-Y', $tanggalMulai);
				$fdate = $date->add(DateInterval::createFromDateString('-1 day'));
				$flagTanggalAkhir = $fdate->format('d-m-Y');
				
				// ambil data cuti sakit sebelum tanggal awal cuti yang diajukan
				$dataAmbilCutiSakit = $this->dbGetTotalCutiDiambilByPeriode($kodePegawai, array('tglAwal' => date("01-01-Y"), 'tglAkhir' => $flagTanggalAkhir, 'kodeStatusAbsen' => RSA_CUTI_SAKIT));
				$data['jumlahCutiSakit'] = $dataAmbilCutiSakit['JUMLAH_CUTI'];
				$dataAmbilCutiAlasanPenting = $this->dbGetTotalCutiDiambilByPeriode($kodePegawai, array('tglAwal' => date("01-01-Y"), 'tglAkhir' => $flagTanggalAkhir, 'kodeStatusAbsen' => RSA_CUTI_ALASAN_PENTING));
				$data['jumlahCutiAlasanPenting'] = $dataAmbilCutiAlasanPenting['JUMLAH_CUTI'];
				$data['userSupervisorCuti'] = $this->userSupervisorCuti;

				$paramsAturanCuti = array(
					'refJenisCuti' => $fieldData['KODE_STATUS_ABSEN'],
					'refAlasanCuti' => $fieldData['KODE_ALASAN_CUTI'],
					'hiddenKodePegawai' => $kodePegawai
				);
				$dataAturanCuti = $this->trans_pengajuan_cuti_model->dbGetAturanCuti($paramsAturanCuti);
				$isCetakIjinSementara = FALSE;

				if($dataAturanCuti->num_rows() > 0) {
					$tmpCetakIjinSementara = $dataAturanCuti->row()->isCetakIjinSementara;
					$isCetakIjinSementara = ($tmpCetakIjinSementara == '1')? TRUE: FALSE;
				}
				$data['isCetakIjinSementara'] = $isCetakIjinSementara;
				$data['dataRs'] = $this->dbGetDataRs(); 
				$data['tddId'] = $params['tddId'];
				$data['buktiIzinCuti'] = $fieldData['NAMA_FILE_BUKTI_PENGAJUAN'];

				// if($fieldData['KODE_CUTI'] == RSA_CUTI_BERSAMA || $fieldData['KODE_STATUS_PEGAWAI'] == STATUS_PKWT) {
				if($fieldData['KODE_CUTI'] == RSA_CUTI_BERSAMA) {
					$data['refJenisCuti'] = $this->getLabelGroupCuti(array('kodeStatusAbsen' => $fieldData['KODE_CUTI']));

					// if(!$this->input->post('requestFromSimetrisNet')) {
						$this->load->view('sdm/view_pdf_pengajuan_cuti_bersama', $data);
					// }
					
				// } else if(in_array($fieldData['KODE_CUTI'], array(RSA_CUTI_BESAR)) && in_array($fieldData['KODE_STATUS_PEGAWAI'], array($this->kodeStatusPegawaiCpns, $this->kodeStatusPegawaiPns))){
				// 	$data['refJenisCuti'] = $this->getLabelGroupCuti();
					
				// 	// if(in_array($fieldData['KODE_STATUS_PEGAWAI'], $arrStatusPegawai)) {
				// 	// 	$this->load->view('sdm/view_pdf_pengajuan_cuti_aturan_2020_pns', $data);
				// 	// } else {
				// 	// 	// $this->load->view('sdm/view_pdf_pengajuan_cuti', $data);
				// 	// 	$this->load->view('sdm/view_pdf_pengajuan_cuti_aturan_2017', $data);
				// 	// }
				// 	// if(!$this->input->post('requestFromSimetrisNet')) {
				// 		$this->load->view('sdm/view_pdf_pengajuan_cuti_besar', $data);
					// }
				} else {
					$data['refJenisCuti'] = $this->getLabelGroupCuti();
					
					// if(in_array($fieldData['KODE_STATUS_PEGAWAI'], $arrStatusPegawai)) {
					// 	$this->load->view('sdm/view_pdf_pengajuan_cuti_aturan_2020_pns', $data);
					// } else {
					// 	// $this->load->view('sdm/view_pdf_pengajuan_cuti', $data);
					// 	$this->load->view('sdm/view_pdf_pengajuan_cuti_aturan_2017', $data);
					// }
					// if(!$this->input->post('requestFromSimetrisNet')) {
						$this->load->view('sdm/view_pdf_pengajuan_cuti_aturan_2022', $data);
					// }
				}
			}

			// return data?
			if($returnData) {
				return array_merge($data, array('localFilePath' => $localFilePath, 'namaFile' => $namaFile, 'useEsign' => !empty($data['generateQrCode'])? TRUE: FALSE));
			} // end of return data

		} // end of !empty($get['trId'])
	}

	function signRssFormCuti($params = array()) {
		$idData = $params['data']['TR_ID'];
		$kodePegawai = $params['data']['KODE_PEGAWAI'];
		$namaFile = $params['namaFile'];
		$token = $params['tokenQrcode']; // sha1(RKDD_KODE_CUTI . $idData . time())
		$trIdDigisign = !empty($params['data']['TR_ID_DIGISIGN'])? $params['data']['TR_ID_DIGISIGN']: '';

		$data = array(
			'kode_pegawai' => $kodePegawai,
			'tipe_pegawai' => 'pegawai',
			'password' => $params['passphrase'],
			'kode_kategori_dokumen' => RKDD_KODE_CUTI,
			'jenis_dokumen' => '1',
			'id_data' => $idData,
			'path_file_rss' => 'tmp_mount/unsigned/' . $namaFile,
			'token_qrcode' => $token,
			'status_dokumen' => '0',
			// 'id_trans_digisign' => $trIdDigisign,
		);

		// set batal transaksi yg sudah ada di tabel trans_dokumen_digital
		if($trIdDigisign) {
			$this->db->set('TDD_IS_BATAL', '1');
			$this->db->set('TDD_USER_BATAL', $this->session->userdata('userid'));
			$this->db->set('TDD_TGL_BATAL', 'SYSDATE', FALSE);
			$this->db->where('TDD_ID', $trIdDigisign);
			$this->db->update('TRANS_DOKUMEN_DIGITAL');
		}

		// $url = site_url("api/sign/proses_sign_rss");

		// $header = array();
		// $header[] = 'app-code: 1';

		// $paramCurl = array(
		// 	'url' => $url,
		// 	'header' => $header,
		// 	'data' => $data,
		// );
		// return $this->getCurl($paramCurl);

		// PERHATIAN: mengganti curl dengan library dapat menggagalkan rollback karena instance $this->db berbeda
		// pemanggilan $this->db = $this->load->database('sdm', TRUE); menyebabkan perbedaan instance $this->db sehingga mengakibatkan gagal rollback
		$this->load->library('Digisign');
		$configSign = array('app_code'=> '1');
		$sign = new Digisign($configSign);

		//$_POST['input'] = 1;

		return $sign->proses_sign_rss($data);
	}

	function getCurl($params = array()) {
		$url = $params['url'];
		$header = $params['header'];
		$data = $params['data'];

		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		curl_setopt($ch, CURLOPT_POST, TRUE);
		curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_HEADER, false);

		$response = curl_exec($ch);
		$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$xml = simplexml_load_string($response);
		$json = json_encode($xml);

		$result = json_decode($json, TRUE);
		curl_close($ch);
		
		return $result;
	}

	function forwardSignRssFormCuti($params = array()) {
		$idData = $params['dataCuti']['TR_ID'];
		$kodePegawai = $params['dataCuti']['KODE_PEGAWAI'];
		$dataTujuan = $params['dataTujuan'];

		$data = array(
			'kode_kategori_dokumen' => RKDD_KODE_CUTI,
			'id_data' => $idData,
			'kode_pegawai_pengirim' => $kodePegawai,
			'data_tujuan' => $dataTujuan,
		);

		// $url = site_url("api/sign/teruskan_tanda_tangan");

		// $header = array();
		// $header[] = 'app-code: 1';

		// $paramCurl = array(
		// 	'url' => $url,
		// 	'header' => $header,
		// 	'data' => $data,
		// );
		// return $this->getCurl($paramCurl);

		$this->load->library('Digisign');
		$configSign = array('app_code'=> '1');
		$sign = new Digisign($configSign);

		return $sign->teruskan_tanda_tangan($data);
	}

	function dataInfoRS() {
		$where = "";
		if (defined('MRS_ID')) {
			$where .= " AND MRS_ID = ". MRS_ID;
		} else {
			$where .= " AND MRS_ID = 1";
		}
		$query = $this->db->query("
			 SELECT 
			 MRS_NAMA, 
			 MRS_ALAMAT, 
			 MRS_TELP1, 
			 MRS_FAX1,
			 MRS_KOTA,
			 MRS_EMAIL,
			 MRS_WEBSITE
			 FROM MST_RS 
			 WHERE MRS_ISAKTIF = 1 $where
			 ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return NULL;
		}
	}

	function dbGetDataRs() {
		$dataInfoRs = $this->dataInfoRS();
		if ($dataInfoRs) {
			$namaRs = '';
			$kota = '';
			$alamat = '';
			$kontak = '';
			$email = '';
			$laman = '';

			$namaRs = $dataInfoRs->MRS_NAMA;
			$alamat = $dataInfoRs->MRS_ALAMAT;
			if ($dataInfoRs->MRS_KOTA) {
				$alamat .= ' ' . $dataInfoRs->MRS_KOTA;
			}
			if ($dataInfoRs->MRS_TELP1) {
				$kontak .= 'Telp. ' . $dataInfoRs->MRS_TELP1;
			}

			if ($dataInfoRs->MRS_FAX1) {
				$kontak .= ', Fax. ' . $dataInfoRs->MRS_FAX1;
			}

			$kota = $dataInfoRs->MRS_KOTA;
			$email = $dataInfoRs->MRS_EMAIL;
			$laman = $dataInfoRs->MRS_WEBSITE;
		}

		return array(
			'namaRs' => $namaRs,
			'kota' => $kota,
			'alamat' => $alamat,
			'kontak' => $kontak,
			'email' => $email,
			'laman' => $laman
		);
	}

	function dbGetDataTujuanTtd($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'dataCuti' => array(),
			'dataTujuan' => array()
		);
		$trIdUsulanCuti = $params['trIdUsulanCuti'];
		
		$dataCuti = $this->dbGetDataPegawaiUsulCutiById($trIdUsulanCuti);

		if ($dataCuti->num_rows()) {

			$fieldData = $dataCuti->row_array();
			$kodeUnitParent = $fieldData['KODE_UNIT_PARENT'];
			$tanggalMulai = $fieldData['TANGGAL_MULAI'];
			$arrDataPimpinan = array();

 
			$strDir = array();
			$paramsGetJabatanStruktural = array();
			$paramsGetJabatanStruktural['tanggal'] = $tanggalMulai;

			// get atasan langsung
			if(in_array($fieldData['KODE_STATUS_PEGAWAI'], array($this->kodeStatusPegawaiCpns, $this->kodeStatusPegawaiPns)) && in_array($fieldData['KODE_CUTI'], array(RSA_CUTI_BESAR, RSA_CUTI_ALASAN_PENTING))) {

				// jika pns & jenis cuti besar, atasan langsung adalah dirut
				$paramsGetJabatanStruktural['kodeJenisJabatan'] = REF_JENIS_JAB_STRUKTURAL_DIRUT;
				$strDir = $this->dbGetJabatanStrukturalByParams($paramsGetJabatanStruktural);
				$arrDataPimpinan[] = array(
					'kode_pegawai' => $strDir['kodePegawai'], // kode pegawai yg akan tanda tangan
					'tipe_pegawai' => "pegawai", // {pegawai, residen}
					'aplikasi_sign' => "3", // {1=simetris; 2=efs; 3=digisign;}
					'jenis_sign' => "rss" // {bsre=ditanda tangani oleh server bsre; rss=ditanda tangani oleh server rss;}
				);

				$strKaUnit = array(
					'kodePegawaiKaUnit' => $strDir['kodePegawai'],
					'namaKaUnit' => $strDir['nama'],
					'nipKaUnit' => $strDir['nip'],
					'jabatanKaUnit' => $strDir['jabatan'],
					'kategoriJabatanKaUnit' => '',
				);
			} else {
				$strKaUnit = $this->getKaUnitCutiByKodeUnit($kodeUnitParent, $tanggalMulai);

				$arrDataPimpinan[] = array(
					'kode_pegawai' => $strKaUnit['kodePegawaiKaUnit'], // kode pegawai yg akan tanda tangan
					'tipe_pegawai' => "pegawai", // {pegawai, residen}
					'aplikasi_sign' => "3", // {1=simetris; 2=efs; 3=digisign;}
					'jenis_sign' => "rss" // {bsre=ditanda tangani oleh server bsre; rss=ditanda tangani oleh server rss;}
				);
			}
			
			// status pegawai: PNS
			if(in_array($fieldData['KODE_STATUS_PEGAWAI'], array($this->kodeStatusPegawaiCpns, $this->kodeStatusPegawaiPns)) OR in_array($fieldData['KATEGORI_JAB_STRUK'], array(KATEGORI_JAB_STRUK_DIREKTUR))) {

				// jika dirut
				if(in_array($fieldData['KATEGORI_JAB_STRUK'], array(KATEGORI_JAB_STRUK_DIRUT))) {

					$strKaUnit = array(
						'kodePegawaiKaUnit' => '',
						'namaKaUnit' => PEJABAT_BERWENANG_PEMBERI_CUTI['nama'],
						'nipKaUnit' => PEJABAT_BERWENANG_PEMBERI_CUTI['nip'],
						'jabatanKaUnit' => 'Direktur Jenderal Pelayanan Kesehatan',
					);

					$strDir = array(
						'kodePegawai' => '',
						'nama' => '',
						'nip' => '',
						'jabatan' => ''
					);
				} 
				// jika direksi selain dirut
				else if(in_array($fieldData['KATEGORI_JAB_STRUK'], array(KATEGORI_JAB_STRUK_DIREKTUR))) {

					// ttd direksi oleh dirut
					$paramsGetJabatanStruktural['kodeJenisJabatan'] = REF_JENIS_JAB_STRUKTURAL_DIRUT;
					$strDir = $this->dbGetJabatanStrukturalByParams($paramsGetJabatanStruktural);

					$arrDataPimpinan[] = array(
						'kode_pegawai' => $strDir['kodePegawai'], // kode pegawai yg akan tanda tangan
						'tipe_pegawai' => "pegawai", // {pegawai, residen}
						'aplikasi_sign' => "3", // {1=simetris; 2=efs; 3=digisign;}
						'jenis_sign' => "bsre" // {bsre=ditanda tangani oleh server bsre; rss=ditanda tangani oleh server rss;}
					);

					// $strDir = array(
					// 	'kodePegawai' => '',
					// 	'nama' => '',
					// 	'nip' => '',
					// 	'jabatan' => 'Direktur Jenderal Pelayanan Kesehatan'
					// );

				}
				// pegawai selain dirut dan jajaran direksi
				else {

					// jab fungsional ahli utama ttd pejabat yg berwenang oleh dirut
					if(in_array($fieldData['KODE_KELOMPOK_JAB_FUNG'], array(KELOMPOK_JAB_FUNG_AHLI_UTAMA))) {
						$paramsGetJabatanStruktural['kodeJenisJabatan'] = REF_JENIS_JAB_STRUKTURAL_DIRUT;
					}
					
					if(in_array($strKaUnit['kategoriJabatanKaUnit'], array(KATEGORI_JAB_STRUK_DIRUT))) {
						$paramsGetJabatanStruktural['kodeJenisJabatan'] = REF_JENIS_JAB_STRUKTURAL_DIRUT;
					}
				
					// default ttd pejabat yg berwenang oleh dir sdm
					// ubah ttd pejabat diarahkan semua ke dirut atas permintaan sdm pada 22 janurai 2025: berlaku mulai 1 februari 2025
					$tglBerlakuTtdDirut = '01-02-2025';
					$tglPengajuan = $fieldData['TANGGAL_PENGAJUAN_NUMBER'];
					if(strtotime(dateReverse($tglPengajuan)) >= strtotime(dateReverse($tglBerlakuTtdDirut))) {
						$paramsGetJabatanStruktural['kodeJenisJabatan'] = REF_JENIS_JAB_STRUKTURAL_DIRUT;
					}
					$strDir = $this->dbGetJabatanStrukturalByParams($paramsGetJabatanStruktural);

					$arrDataPimpinan[] = array(
						'kode_pegawai' => $strDir['kodePegawai'], // kode pegawai yg akan tanda tangan
						'tipe_pegawai' => "pegawai", // {pegawai, residen}
						'aplikasi_sign' => "3", // {1=simetris; 2=efs; 3=digisign;}
						'jenis_sign' => "bsre" // {bsre=ditanda tangani oleh server bsre; rss=ditanda tangani oleh server rss;}
					);
				}


				// override $strDir values
				// untuk semua PNS jika cuti di luar tanggungan negara ttd pejabat yg berwenang oleh Kepala Biro Organisasi dan SDM
				if(in_array($fieldData['KODE_STATUS_PEGAWAI'], array($this->kodeStatusPegawaiCpns, $this->kodeStatusPegawaiPns))) {
					if(in_array($fieldData['KODE_CUTI'], array(RSA_CUTI_LUAR_TN))) {
						$strDir = array(
							'kodePegawai' => '',
							'nama' => KA_BIRO_ORG_SDM['nama'],
							'nip' => KA_BIRO_ORG_SDM['nip'],
							'jabatan' => !empty(KA_BIRO_ORG_SDM['jabatan'])? KA_BIRO_ORG_SDM['jabatan']: 'Kepala Biro Organisasi dan SDM'
						);

						// unset last index of $arrDataPimpinan: dirut - bsre
						if(!empty($arrDataPimpinan[1])) {
							array_pop($arrDataPimpinan);
						}
					} 
					else if(in_array($fieldData['KODE_CUTI'], array(RSA_CUTI_ALASAN_PENTING, RSA_CUTI_BESAR))) {
						// untuk PNS "jab struk dirut & direksi" dan "jab fung ahli utama" ttd cuti alasan penting & besar oleh Sekretaris Jendral
						$strDir = array(
							'kodePegawai' => '',
							'nama' => PEJABAT_BERWENANG_PEMBERI_CUTI['nama'],
							'nip' => PEJABAT_BERWENANG_PEMBERI_CUTI['nip'],
							'jabatan' => 'Sekretaris Jenderal'
						);

						// pns selain "jab struk dirut & direksi" dan "jab fung ahli utama" ttd cuti alasan penting & besar oleh Kepala Biro Organisasi dan SDM
						if(!(in_array($fieldData['KODE_KELOMPOK_JAB_FUNG'], array(KELOMPOK_JAB_FUNG_AHLI_UTAMA)) OR in_array($fieldData['KATEGORI_JAB_STRUK'], array(KATEGORI_JAB_STRUK_DIRUT, KATEGORI_JAB_STRUK_DIREKTUR))) ) {
							$strDir = array(
								'kodePegawai' => '',
								'nama' => KA_BIRO_ORG_SDM['nama'],
								'nip' => KA_BIRO_ORG_SDM['nip'],
								'jabatan' => !empty(KA_BIRO_ORG_SDM['jabatan'])? KA_BIRO_ORG_SDM['jabatan']: 'Kepala Biro Organisasi dan SDM'
							);						
						}

						// unset last index of $arrDataPimpinan: dirut - bsre
						if(!empty($arrDataPimpinan[1])) {
							array_pop($arrDataPimpinan);
						}
					}
				}

			} else {

				// NONPNS: ttd dir sdm
				$strDir = $this->dbGetJabatanStrukturalByParams($paramsGetJabatanStruktural);

				$arrDataPimpinan[] = array(
					'kode_pegawai' => $strDir['kodePegawai'], // kode pegawai yg akan tanda tangan
					'tipe_pegawai' => "pegawai", // {pegawai, residen}
					'aplikasi_sign' => "3", // {1=simetris; 2=efs; 3=digisign;}
					'jenis_sign' => "bsre" // {bsre=ditanda tangani oleh server bsre; rss=ditanda tangani oleh server rss;}
				);				
			}

			$response['status'] = TRUE;
			$response['msg'] = "";
			$response['dataCuti'] = $fieldData;
			$response['dataTujuan'] = $arrDataPimpinan;
			$response['dataKaUnit'] = $strKaUnit;
			$response['dataDir'] = $strDir;

		}

		return $response;
	}

	function useDigisign($params = array()) {
		$trId = $params['trId'];
		$rkddCuti = RKDD_KODE_CUTI;

		$query = $this->db->query("
			SELECT COUNT(TDD.TDD_ID) CT 
			FROM TRANS_DOKUMEN_DIGITAL TDD
			WHERE TDD.REF_KAT_DOK_DIGITAL_RKDD_KODE = '{$rkddCuti}'
				AND TDD.TDD_IS_BATAL = '0'
				AND TDD.TDD_ID_DATA = '$trId'

		");

		$row = $query->row();
		if($row->CT > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	function signRssBatalCuti($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid."
		);

		$trIdCuti = $params['hiddenKodeTransBatal'];
		
		$paramsGetInfoDok['id_data'] = $trIdCuti;
		$paramsGetInfoDok['kategori'] = RKDD_KODE_CUTI;
		
		$dataDok = $this->dataTransDigitalSign($paramsGetInfoDok);
		$dokumenCuti = '';

		if(empty($dataDok)) {
			$response['msg'] = "Data dokumen digital tidak ditemukan.";
			return $response;
		}

		$setting = getSettingFileSharingServer('digital_sign_rss');
		$ftpKode = $setting['SFSSERV_KODE'];
		$ftpIp = $setting['SFSSERV_LOKASI_SERVER'];
		$ftpUser = $setting['SFSSERV_USERNAME'];
		$ftpPass = $setting['SFSSERV_PASSWORD'];
		$ftpPort = $setting['SFSSERV_PORT'];
		$ftpDir = $setting['SFSSERV_FOLDER'];

		$response['status'] = TRUE;
		$response['msg'] = '';

		$this->load->library("import_pdf");
		$dokSetting = $dataDok[0]->SET_FILE_SHAR_SERV_SFSSERV_KOD;
		$dokPath = $dataDok[0]->TDD_LOKASI_DOKUMEN;
		$fileName = $dataDok[0]->TDD_NAMA_DOKUMEN;

		if(!empty($dokPath)){
			$fullPath = $dokPath."/".$fileName;
		}
		$doc = getContentFileServer($dokSetting, $fullPath, 'base64', 'kodeVar');

		$data = base64_decode($doc);
		$dokumenCuti = FCPATH . 'tmp_mount/tmp/' . $fileName;
		file_put_contents($dokumenCuti, $data);

		$sourceFileNumPages = $this->import_pdf->setSourceFile($dokumenCuti);
		$stempelBatalCuti = $this->stempelBatalCuti(array('trIdCuti' => $trIdCuti));

		for($page = 1; $page <= $sourceFileNumPages; $page++) {

			$tplIdx = $this->import_pdf->importPage($page);
			$this->import_pdf->AddPage();
			$this->import_pdf->useTemplate($tplIdx);
			// pr($stempelBatalCuti);
			if($page == 1) {
				$this->import_pdf->setPrintFooter(false);
				$bMargin = $this->import_pdf->getBreakMargin();
				// get current auto-page-break mode
				$auto_page_break = $this->import_pdf->getAutoPageBreak();
				// disable auto-page-break
				$this->import_pdf->SetAutoPageBreak(false, 0);
				// set bacground image
				$this->import_pdf->Image($stempelBatalCuti['filePath'], 40, 258, 48, 35, 'png', '', 'bottom-left', true, 150, '', false, false, 0, false, false, false);
				// restore auto-page-break status
				$this->import_pdf->SetAutoPageBreak($auto_page_break, $bMargin);
				// set the starting point for the page content
				$this->import_pdf->setPageMark();
			}
		}

		$pathInfoDokumenCuti = pathinfo($dokumenCuti);
		$fileNameBatalCuti = $pathInfoDokumenCuti['filename'] . '_batal' . '.' . $pathInfoDokumenCuti['extension'];
		//$fileNameBatalCuti = $pathInfoDokumenCuti['filename'] . '.' . $pathInfoDokumenCuti['extension'];
		$dokumenBatalCuti = FCPATH . 'tmp_mount/tmp' . '/' . $fileNameBatalCuti;
		$this->import_pdf->Output($dokumenBatalCuti, 'F'); // F: download File

		// delete temp files
		// @unlink($dokumenCuti);
		@unlink($stempelBatalCuti['filePath']);

		foreach($dataDok as $keyInfo => $infoDok) {
			$trIdTDD = $infoDok->TDD_ID;
			$dokSetting = $infoDok->SET_FILE_SHAR_SERV_SFSSERV_KOD;
			$dokPath = $infoDok->TDD_LOKASI_DOKUMEN;
			$fileName = $infoDok->TDD_NAMA_DOKUMEN;

			if (!empty($setting)) {
				if(!empty($infoDok->TDD_LOKASI_DOKUMEN)) {
					$ftpDir .= '/' . $infoDok->TDD_LOKASI_DOKUMEN;
				}
			}else{
				$response['status'] = FALSE;
				$response['msg'] = "Setting FTP Data dokumen digital tidak ditemukan.";

				return $response;
			}

			$deleteLocalFile = FALSE;
			if($keyInfo == count($dataDok) - 1) {
				$deleteLocalFile = TRUE;
			}

			$sendFTP = sendToFTP($ftpIp, $ftpUser, $ftpPass, $ftpPort, $ftpDir, $fileNameBatalCuti, $dokumenBatalCuti, $deleteLocalFile, TRUE, FALSE);
			if ($sendFTP['status'] === FALSE) {
				$response['status'] = FALSE;
				$response['msg'] = "FTP Server: " . $sendFTP['message'];

				return $response;

			}

			// update last row file to file_batal
			$this->db->set('TDD_NAMA_DOKUMEN', $fileNameBatalCuti);
			$this->db->where('TDD_ID', $trIdTDD);
			$this->db->update('TRANS_DOKUMEN_DIGITAL');

		}

		$paramsLog = array(
			'aksi' => 'signRssBatalCuti',
			'data' => json_encode($params),
			'user' => $this->session->userdata('userid'),
			'modul' => 'sdm',
			'aplikasi' => 'trans_approval_cuti',
			'ipaddress' => $_SERVER['SERVER_ADDR'],
			'issukses' => '1'
		);
		$this->load->model('sys/sys_model');
		$this->sys_model->saveToSysLog($paramsLog);

		return $response;
	}

	public function stempelBatalCuti($params = array()) {
		$trIdCuti = $params['trIdCuti'];

		$arrDataBatalCuti = $this->dbGetDataBatalCuti($params);
		$arrTanggalBatalCuti = array_column($arrDataBatalCuti, 'TANGGAL_BATAL');
		$arrKodePegawai = array_column($arrDataBatalCuti, 'MST_PEGAWAI_MPG_KODE');

		$response = array(
			'filePath' => '',
			'tokenQrCode' => ''
		);

		//define the width and height of our images
		$width = 700;
		$height = 520;

		$canvas = imagecreatetruecolor($width, $height);

		// set the flag to save full transparency information
		imagesavealpha($canvas, true);

		//create a fully transparent background (127 means fully transparent)
		$transBackground = imagecolorallocatealpha($canvas, 0, 0, 0, 127);

		//fill the image with a transparent background
		imagefill($canvas, 0, 0, $transBackground);

		//take create image resources out of the 3 pngs we want to merge into destination image
		$this->load->library('image_lib');
		$destiPath = FCPATH .'tmp_mount/tmp/';

		$logoBatal = FCPATH .'assets/img/logo-batal-cuti.png';
		$logoBatalResized = $destiPath . 'logo-batal-cuti.png';

		// resize logo batal
		$config['image_library'] = 'gd2';
		$config['maintain_ratio'] = TRUE;
		$config['width']         = 400;
		$config['height']       = 400;
		// $config['quality']       = '100%';

		$config['source_image'] = $logoBatal;
		$config['new_image'] = $logoBatalResized;

		$this->image_lib->initialize($config);
		$this->image_lib->resize();
		$logoBatalImg = imagecreatefrompng($logoBatalResized);
		$this->image_lib->clear();

		// generate qrcode
		// set token qrcode untuk esign
		$tokenQrcode = sha1(RKDD_KODE_CUTI . $trIdCuti . time());

		// $this->load->library('ciqrcode');

		$ci = & get_instance();
		$ci->load->library('Ciqrcode');
		$paramsQrcode = array();
		$paramsQrcode['data'] = $tokenQrcode;
		$paramsQrcode['base64'] = TRUE;
		$paramsQrcode['size'] = $config['height'];
		$img = $ci->ciqrcode->generate($paramsQrcode);
		
		$data = base64_decode($img);
		$rand = generateKodeUnix(5);
		$postfix = $trIdCuti . '_' . $rand;
		$qrCodeFileName = 'qrcode_batal_cuti_' . $postfix . '.png';
		$qrCodePath = $destiPath . $qrCodeFileName;
		file_put_contents($qrCodePath, $data);

		// resize qrcode to match to logo batal
		$expQrFileName = explode('.', $qrCodeFileName);
		$qrcodeResized = $destiPath . $expQrFileName[0] . '-resized' . '.' . $expQrFileName[1];

		$config['source_image'] = $qrCodePath;
		$config['new_image'] = $qrcodeResized;

		$this->image_lib->initialize($config);
		$this->image_lib->resize();

		$qrcodeImg = imagecreatefrompng($qrcodeResized);
		$this->image_lib->clear();

		//copy each png file on top of the destination (result) png
		imagecopy($canvas, $logoBatalImg, 0, 0, 0, 0, 400, 113);
		imagecopy($canvas, $qrcodeImg, 0, 120, 0, 0, 400, 400);

		$saveFileTo = $destiPath . 'merged_logo_batal_qrcode_' . $postfix . '.png';
		// imagepng($canvas);
		imagepng($canvas, $saveFileTo);

		// write down cancelled dates
		$txtColor = imagecolorallocate($canvas, 0, 0, 0); //for font color
		$font = FCPATH . "assets/fonts/Regular/OpenSans-Regular.ttf"; //font path
		$text="Tanggal:"; // text which to show in image
		$fontsize = 36; // size of your font
		$x = 410; // x- position
		$y = 190; // y- position
		$angle = 0; //angle 
		imagettftext($canvas, $fontsize,$angle , $x, $y, $txtColor, $font, $text); //fill text in your image

		$spacing = (15 * 4);
		foreach($arrTanggalBatalCuti as $row) {
			$y += $spacing;
			imagettftext($canvas, $fontsize,$angle , $x, $y, $txtColor, $font, $row); //fill text in your image
		}
		

		$stempel ="stempel_batal_cuti_" . $postfix . ".png"; //path of target where you want to save image
		//send the appropriate headers and output the image in the browser
		// header('Content-Type: image/png');		
		// imagepng($canvas);
		imagepng($canvas, $destiPath . $stempel); //save your image at new location $stempel

		//destroy all the image resources to free up memory
		imagedestroy($qrcodeImg);
		imagedestroy($logoBatalImg);
		imagedestroy($canvas);

		@unlink($saveFileTo);
		@unlink($logoBatalResized);
		@unlink($qrCodePath);
		@unlink($qrcodeResized);

		$response['filePath'] = $destiPath . $stempel;
		$response['tokenQrcode'] = $tokenQrcode;

		return $response;
	}
	
	public function dbGetDataBatalCuti($params) {
		$trIdCuti = $params['trIdCuti'];
		$data = array();

		$query = $this->db->query("
			SELECT DISTINCT TO_CHAR(DTUC.DTUC_TGL, 'DD-MM-YYYY') AS TANGGAL_BATAL
				,TUC.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
			FROM TRANS_USULAN_CUTI TUC
			JOIN DET_TRANS_USULAN_CUTI DTUC ON DTUC.TUC_ID = TUC.TUC_ID
			WHERE DTUC.DTUC_IS_BATAL = '1'
				AND TUC.TUC_ID = '$trIdCuti'
		");

		if($query->num_rows() > 0) {
			$data = $query->result_array();
		}

		return $data;
	}

	function getKaUnitCutiByKodeUnit($msuKode, $tanggal = '') {

		if (is_array($msuKode)) {
			$msuKode = $msuKode[0];
		}

		if(empty($tanggal)) {
			$tanggal = date("d-m-Y");
		}

		$query = $this->db->query("
			SELECT
				TRIM(MP.MPG_GELAR_DEPAN) MPG_GELAR_DEPAN
				,MP.MPG_GELAR_BELAKANG
				,MP.MPG_NAMA
				,MP.MPG_KODE
				,MP.MPG_NIP
				,(
					SELECT LISTAGG(RJJABS_KATEGORI_JAB, '|') WITHIN GROUP (ORDER BY TJSP.TJSPEG_ID DESC) NAMA_JABATAN
					FROM TRANS_JAB_STRUK_PEG TJSP
					JOIN REF_JENIS_JAB_STRUKTURAL RJJS ON RJJS.RJJABS_KODE = TJSP.REF_JNS_JB_STR_RJJABS_KODE
					WHERE TJSP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
						AND TJSP.TJSPEG_ISAKTIF = '1'
						--AND '$msuKode' LIKE TJSP.MST_UNIT_MSU_KODE || '%'
						AND RJJS.RJJABS_KATEGORI_JAB != '5'
						AND TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TRUNC(TJSPEG_TGL_SKMULAI) AND TRUNC(NVL(TJSPEG_TGL_SKSELESAI, TO_DATE('31-12-' || TO_CHAR(SYSDATE, 'YYYY') || ' 23:59:59', 'DD-MM-YYYY HH24:MI:SS')))
				) AS KATEGORI_JAB_STRUK
				,NVL((
					SELECT LISTAGG((CASE WHEN TJSPEG_IS_PLT = '1' THEN 'Plt. ' WHEN TJSPEG_IS_PLT = '2' THEN 'Plh. ' ELSE '' END || RJJS.RJJABS_NAMA), '; ') WITHIN GROUP (ORDER BY TJSP.TJSPEG_ID DESC) NAMA_JABATAN
					FROM TRANS_JAB_STRUK_PEG TJSP
					JOIN REF_JENIS_JAB_STRUKTURAL RJJS ON RJJS.RJJABS_KODE = TJSP.REF_JNS_JB_STR_RJJABS_KODE
					WHERE TJSP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
						AND TJSP.TJSPEG_ISAKTIF = '1'
						--AND '$msuKode' LIKE TJSP.MST_UNIT_MSU_KODE || '%'
						AND RJJS.RJJABS_KATEGORI_JAB != '5'
						AND TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TRUNC(TJSPEG_TGL_SKMULAI) AND TRUNC(NVL(TJSPEG_TGL_SKSELESAI, TO_DATE('31-12-' || TO_CHAR(SYSDATE, 'YYYY') || ' 23:59:59', 'DD-MM-YYYY HH24:MI:SS')))
				), (
				--SELECT NAMA_JABATAN FROM (
				--	SELECT 
				--		--LISTAGG(CASE WHEN TJFPEG_IS_PLT = '1' THEN 'Plt. ' WHEN TJFPEG_IS_PLT = '2' THEN 'Plh. ' ELSE '' END || RJJF.RJJABF_NAMA, '; ') WITHIN GROUP (ORDER BY TJFP.TJFPEG_ID DESC) NAMA_JABATAN
				--		CASE WHEN TJFPEG_IS_PLT = '1' THEN 'Plt. ' WHEN TJFPEG_IS_PLT = '2' THEN 'Plh. ' ELSE '' END || RJJF.RJJABF_NAMA AS NAMA_JABATAN
				--		,ROW_NUMBER() OVER (PARTITION BY TJFP.MST_PEGAWAI_MPG_KODE ORDER BY RJJF.RJJABF_KATEGORI_JAB ASC) AS RN
				--	FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
				--	JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD		
				--	WHERE TJFP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
				--		AND TJFP.TJFPEG_ISAKTIF = '1'
				--		--AND '$msuKode' LIKE TJFP.MST_UNIT_MSU_KODE || '%'
				--		AND RJJF.RJJABF_KATEGORI_JAB IN ('1', '4')
				--		AND TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TRUNC(TJFPEG_TGL_SKMULAI) AND TRUNC(NVL(TJFPEG_TGL_SKSELESAI, TO_DATE('31-12-' || TO_CHAR(SYSDATE, 'YYYY') || ' 23:59:59', 'DD-MM-YYYY HH24:MI:SS')))
				--) SUB_TJFP WHERE SUB_TJFP.RN = 1
				--)) NAMA_JABATAN

				SELECT 
					LISTAGG(CASE WHEN TJFPEG_IS_PLT = '1' THEN 'Plt. ' WHEN TJFPEG_IS_PLT = '2' THEN 'Plh. ' ELSE '' END || RJJF.RJJABF_NAMA, '; ') WITHIN GROUP (ORDER BY TJFP.TJFPEG_ID DESC) NAMA_JABATAN
				FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
				JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD		
				WHERE TJFP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
					AND TJFP.TJFPEG_ISAKTIF = '1'
					AND '$msuKode' LIKE TJFP.MST_UNIT_MSU_KODE || '%'
					AND RJJF.RJJABF_KATEGORI_JAB IN ('1', '4')
					AND TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TRUNC(TJFPEG_TGL_SKMULAI) AND TRUNC(NVL(TJFPEG_TGL_SKSELESAI, TO_DATE('31-12-' || TO_CHAR(SYSDATE, 'YYYY') || ' 23:59:59', 'DD-MM-YYYY HH24:MI:SS')))
				)) NAMA_JABATAN
			FROM MST_PEGAWAI MP
			--JOIN MST_UNIT MU ON MP.MPG_KODE = MU.MST_PEGAWAI_MPG_KODE
			JOIN MST_UNIT MU ON MP.MPG_KODE = MU.MST_PEGAWAI_MPG_KODE_TT_CUTI
			WHERE MU.MSU_KODE = '$msuKode'
			--AND MP.MPG_ISAKTIF = '1'
	");

		$gelarDepan = "";
		$nama = "";
		$gelarBelakang = "";
		$namaKaUnit = "";
		$kodePegawaiKaUnit = "";
		$nipKaUnit = "";
		$jabatanKaUnit = "";
		$kategoriJabatanKaUnit = "";
		if ($query->num_rows() > 0) {
			$row = $query->row();
			if (!empty($row->MPG_GELAR_DEPAN)) {
				$gelarDepan = $row->MPG_GELAR_DEPAN . " ";
			}
			if (!empty($row->MPG_GELAR_BELAKANG)) {
				$gelarBelakang = ", " . $row->MPG_GELAR_BELAKANG;
			}
			$nama = $row->MPG_NAMA;

			$namaKaUnit = $gelarDepan . $nama . $gelarBelakang;
			$kodePegawaiKaUnit = $row->MPG_KODE;
			$nipKaUnit = $row->MPG_NIP;
			$jabatanKaUnit = $row->NAMA_JABATAN;
			$kategoriJabatanKaUnit = $row->KATEGORI_JAB_STRUK;
		}

		$retval = array(
			'kodePegawaiKaUnit' => $kodePegawaiKaUnit,
			'namaKaUnit' => $namaKaUnit,
			'nipKaUnit' => $nipKaUnit,
			'jabatanKaUnit' => $jabatanKaUnit,
			'kategoriJabatanKaUnit' => $kategoriJabatanKaUnit,
		);

		return $retval;
	}

	public function dbGetDataTddByParams($params = array()) {
		$data = array();

		// if(empty($params['id_data'])) {
		// 	return $data;
		// }

		$criteria = array();
		$kodeDokumenCuti = RKDD_KODE_CUTI;
		$kodeStatusAbsen = RSA_CUTI_TAHUNAN;

		if(!empty($params['id_data'])) {
			$idData = $params['id_data'];
			if(is_array($idData)) {
				$idData = "'" . implode("','", $idData) . "'";
			} else {
				$idData = "'" . $idData . "'";
			}
			
			$criteria[] = "TDD_ID_DATA IN ({$idData})";
		}

		if(!empty($params['kodeStatusAbsen'])) {
			$kodeStatusAbsen = $params['kodeStatusAbsen'];
		}

		$addWhere = "";
		if(!empty($criteria)) {
			$addWhere .= "AND " . implode(' AND ', $criteria);
		}


		$query = $this->db->query("
			SELECT 
				MP.MPG_NAMA
				,TDD_IS_TANDA_TANGAN
				,TDD_PARENT_ID
				,TDD.* 
				,TUC.* 
			FROM TRANS_USULAN_CUTI TUC
			JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TUC.MST_PEGAWAI_MPG_KODE
			JOIN (
				SELECT TDD.*
				FROM TRANS_DOKUMEN_DIGITAL TDD
				WHERE 
					TDD_IS_BATAL = '0'
					AND TDD_FOLDER = 'rss'
					AND REF_KAT_DOK_DIGITAL_RKDD_KODE = '{$kodeDokumenCuti}'
					AND NOT EXISTS (
						SELECT SUB_TDD.TDD_IS_TANDA_TANGAN
						FROM TRANS_DOKUMEN_DIGITAL SUB_TDD	
						WHERE SUB_TDD.TDD_FOLDER = 'bsre'
							AND SUB_TDD.TDD_ID_DATA = TDD.TDD_ID_DATA
							AND SUB_TDD.TDD_IS_TANDA_TANGAN = '1'
					)
					$addWhere
			) TDD ON TDD.TDD_ID_DATA = TUC.TUC_ID
			LEFT JOIN (
				SELECT ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) AS RN
					,SUB_TUP.*
				FROM TRANS_UNIT_PEGAWAI SUB_TUP
				WHERE SUB_TUP.TUP_ISAKTIF = '1'
			) TUP ON TUP.MST_PEGAWAI_MPG_KODE = TUC.MST_PEGAWAI_MPG_KODE AND TUP.RN = 1
			WHERE TUC.TUC_IS_BATAL = '0'
				--AND TUC.REF_STATUS_ABSEN_RSA_KODE = '{$kodeStatusAbsen}'
				--AND TUC_STATUS_VERIF = '0'
				--AND TUP.MST_UNIT_MSU_KODE LIKE '0320%'
				--AND TO_CHAR(TUC_TGL_PENGAJUAN, 'YYYYMMDD') >= '20230701'
				--AND '202307' <= TO_CHAR(TUC.TUC_TGL_MULAI, 'YYYYMM')
				--AND '202307' BETWEEN TO_CHAR(TUC.TUC_TGL_MULAI, 'YYYYMM') AND TO_CHAR(TUC_TGL_SELESAI, 'YYYYMM')
			ORDER BY MP.MPG_NAMA, TDD_ID_DATA, NVL(TDD.TDD_PARENT_ID, 0) DESC
		");

		if($query->num_rows() > 0) {
			$data = $query->result_array();
		}

		return $data;
	}

	public function updateTddFormCuti($params = array()) {
		$tddId = $params['TDD_ID'];
		// ka unit
		$namaUnit = $params['namaUnit'];
		$namaKaUnit = $params['namaKaUnit'];
		$nipKaUnit = $params['nipKaUnit'];
		$kodePegawaiKaUnit = $params['kodePegawaiKaUnit'];
		$jabatanKaUnit = $params['jabatanKaUnit'];

		// dir
		$namaDir = $params['namaDir'];
		$nipDir = $params['nipDir'];
		$kodePegawai = $params['kodePegawai'];
		$jabatanDir = $params['jabatanDir'];

		$kodePegawaiAtasan = $kodePegawaiKaUnit;
		$jenisAkun = '2'; // rs
		if($params['isDir']) {
			$kodePegawaiAtasan =$kodePegawai;
			$jenisAkun = '1'; // bsre
		}

		$update = $this->db->query("
			UPDATE TRANS_DOKUMEN_DIGITAL TDD
			SET TDD.MST_PROFIL_DS_MPDS_KODE = 
				CASE 
					WHEN TDD.TDD_PARENT_ID IS NOT NULL THEN (
						SELECT MPS.MPDS_KODE 
						FROM MST_PROFIL_DS MPS
						WHERE MPS.MST_PEGAWAI_MPG_KODE = '{$kodePegawaiAtasan}'
							AND MPS.MPDS_JENIS_AKUN = '{$jenisAkun}'
					) 
					ELSE TDD.MST_PROFIL_DS_MPDS_KODE
				END
			WHERE TDD_ID = {$tddId}
		");

		return $update;

	}

	public function dbGetDataSignedBsreNotVerifYet() {
		$query = $this->db->query("
			SELECT 
				TUC.* 
				,TDD.*
			FROM TRANS_USULAN_CUTI TUC
			JOIN (
				SELECT 
					TDD.* 
				FROM TRANS_DOKUMEN_DIGITAL TDD
				WHERE TDD.REF_KAT_DOK_DIGITAL_RKDD_KODE = '120'
					AND TRUNC(TDD.TDD_TANGGAL_TTD) >= TO_DATE('01-06-2023', 'DD-MM-YYYY')
					AND TDD.TDD_FOLDER = 'bsre'
					AND TDD.TDD_IS_TANDA_TANGAN = '1'
					AND TDD.TDD_IS_BATAL = '0'
					--AND TDD.TDD_ID_DATA = '87587'
			) TDD ON TDD.TDD_ID_DATA = TUC.TUC_ID
			WHERE TRUNC(TUC.TUC_TGL_PENGAJUAN) >= TO_DATE('01-06-2023', 'DD-MM-YYYY')
				AND TUC.TUC_IS_BATAL = '0'
				AND TUC.TUC_STATUS_VERIF = '0'
		");

		$data = array();
		if($query->num_rows() > 0) {
			$data = $query->result_array();
		}

		return $data;
	}

	function dataTransDigitalSign($params = array()){
		$id_bsre = isset($params['id_bsre'])?$params['id_bsre']:'';
		$id_trans = isset($params['id_trans'])?$params['id_trans']:'';
		$token = isset($params['token'])?$params['token']:'';

		$kategori = isset($params['kategori'])?$params['kategori']:'';
		$id_data = isset($params['id_data'])?$params['id_data']:'';
		$id_data_detail = isset($params['id_data_detail'])?$params['id_data_detail']:'';
		
		$addWhere = "";
		if(!empty($kategori) && !empty($id_data)){
			$addWhere .= " AND TDD.REF_KAT_DOK_DIGITAL_RKDD_KODE = " . $this->db->escape($kategori);
			$addWhere .= " AND TDD.TDD_ID_DATA = " . $this->db->escape($id_data);
			if(!empty($id_data_detail)){
				$addWhere .= " AND LOWER(TDD.TDD_ID_DATA_DETAIL) = ".$this->db->escape(strtolower($id_data_detail));
			}
		}
		if(!empty($token)){
			$addWhere .= " AND TDD.TDD_ID_DOKUMEN_LOKAL = " . $this->db->escape($token);
		}
		if(!empty($id_trans) && !empty($id_bsre)){
			$addWhere .= " AND TDD.TDD_ID = " . $this->db->escape($id_trans) . " AND TDD.TDD_ID_DOKUMEN = " . $this->db->escape($id_bsre);
		}else if(!empty($id_trans)){
			$addWhere .= " AND TDD.TDD_ID = " . $this->db->escape($id_trans);
		}else if(!empty($id_bsre)){
			$addWhere .= " AND TDD.TDD_ID_DOKUMEN = " . $this->db->escape($id_bsre);
		}
		if(isset($params['is_ttd'])){
			$addWhere .= " AND TDD.TDD_IS_TANDA_TANGAN = " . $this->db->escape($params['is_ttd']);
		}
		if(!empty($addWhere)){
			$query = $this->db->query("
				SELECT 
				TDD.*, MPD.*, TO_CHAR(TDD_TANGGAL_TTD, 'YYYY-MM-DD HH24:MI:SS') AS TGL_TTD 
				FROM TRANS_DOKUMEN_DIGITAL TDD
				JOIN MST_PROFIL_DS MPD ON MPD.MPDS_KODE = TDD.MST_PROFIL_DS_MPDS_KODE
				WHERE TDD.TDD_ID IS NOT NULL 
					AND TDD.TDD_IS_BATAL = '0'
					$addWhere
				ORDER BY TDD.TDD_ID DESC
				");
			if ($query->num_rows() > 0) {
				return $query->result();
			} else {
				return NULL;
			}
		}else{
			return NULL;
		}		
	}
}

/*
 * End of file trans_approval_cuti_model.php
 * Location: /application/modules/sdm/models/
 */