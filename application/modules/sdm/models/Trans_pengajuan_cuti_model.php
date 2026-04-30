<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_pengajuan_cuti_model extends MY_Model {

	private $defaultJumlahHakCutiTahunan;
	private $defaultJumlahHakCutiBersama;
	private $ftpServer;
	private $kodeStatusPegawaiPns;
	private $kodeStatusPegawaiCpns;
	private $kodeStatusPegawaiP3k;
	private const kodeAlasanCutiLahirAnakKe4 = '30';
	public $arrCutiTanpaEsign;

	public function __construct() {
		parent::__construct();

		// $this->db = $this->load->database('sdm', true);

		// set session cuti_db_trans
		// $cuti_db_trans = $this->session->tempdata("cuti_db_trans");

		// if(isset($cuti_db_trans)) {
		// 	$this->db = $cuti_db_trans;
		// } else {
		// 	$this->db = $this->load->database('sdm', TRUE);
		// 	$this->session->set_tempdata('cuti_db_trans', $this->db, 10); // expired in 10 seconds
		// }

		$this->db = $this->load->database('sdm', TRUE);
		
		$this->load->model(array('sdm/trans_approval_cuti_model'));

		$this->defaultJumlahHakCutiTahunan = 0;
		$this->defaultJumlahHakCutiBersama = 0;

		$this->userSupervisorCuti = explode("|", USER_SUPERVISOR_CUTI);
		$this->userBypassAturanCuti = explode("|", USER_BYPASS_ATURAN_CUTI); // permintaan dari SDM tanggal 7 juni 2022
		$this->ftpServer = getSettingFileSharingServer(FILE_SHARING_SERVER_LAMPIRAN_CUTI);

		$this->kodeStatusPegawaiPns = STATUS_PNS;
		$this->kodeStatusPegawaiCpns = STATUS_CPNS;
		$this->kodeStatusPegawaiP3k = STATUS_P3K;

		$this->arrCutiTanpaEsign = ARR_CUTI_TANPA_ESIGN;
		

		//$this->db->commit_mode = OCI_NO_AUTO_COMMIT;
	}

	public function dbGetUserDataById() {

		$userid = $this->session->userdata('userid');

		$sql = "
				SELECT 
					MPG_KODE AS KODE_PEGAWAI
					,MPG_NIP AS NIP
					,MPG_HANDKEY AS HANDKEY
					,INITCAP(MPG_NAMA) AS NAMA
					,INITCAP (
						  TRANSLATE ( MPG_ALAMAT
							  ,'X' || CHR (9) || CHR (10) || CHR (13)
							  ,'X'
						  )
					  ) AS ALAMAT
					,REF_STATUS_PEG_RSPG_KODE AS KODE_STATUS_PEG
					,(
						SELECT CASE WHEN COUNT(MU.MSU_KODE) > 0 THEN '1' ELSE '0' END IS_SEKDIR
						FROM MST_UNIT MU
						WHERE MU.MSU_JENIS_UNIT = '1'
							AND MU.MSU_ISAKTIF = '1'
							AND MU.MST_PEGAWAI_MPG_KODE_SEKDIR = MP.MPG_KODE
					) IS_SEKDIR
				FROM MST_PEGAWAI MP
				JOIN MST_USER MU ON MP.MPG_KODE = MU.MST_PEG_MPG_KODE
				WHERE 
					MU.MU_USERID = '$userid'
					";

		$query = $this->db->query($sql);

		if ($query->num_rows() > 0) {
			return $query->row_array();
		} else {
			return array();
		}
	}

	public function dbGetAllDataRiwayatPengajuanCutiPerPegawai($arrParams) {

		$addWhere = "";
		if (!empty($arrParams['tanggalHistory']) && !empty($arrParams['tanggalAwalHistory']) && !empty($arrParams['tanggalAkhirHistory'])) {

			$tanggalAwal = $arrParams['tanggalAwalHistory'];
			$tanggalAkhir = $arrParams['tanggalAkhirHistory'];
		} else {
			// $tanggalAwal = date("01-01-Y");
			$tahunLalu = strtotime('-1 year');
			$tanggalAwal = '01-12-' . date("Y", $tahunLalu);
			$tanggalAkhir = date("31-12-Y");
		}
		
		$addFilterTanggal = '';
		if(!empty($arrParams['requestFromSimetrisNet'])) {
			$addFilterTanggal = " OR TUC.TUC_TGL_MULAI >= TRUNC(SYSDATE)";
		}

		$addWhere .= " AND (TRUNC(TUC.TUC_TGL_MULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND TRUNC(TUC.TUC_TGL_SELESAI) >= TO_DATE('$tanggalAwal','DD-MM-YYYY') $addFilterTanggal)";

		if (!empty($arrParams['kodeStatusAbsen'])) {
			$kodeStatusAbsen = $arrParams['kodeStatusAbsen'];
			
			$addWhere .= " AND TAP.REF_STATUS_ABSEN_RSA_KODE = '$kodeStatusAbsen'";
		}

		if (!empty($arrParams['getDataAktif'])) {
			$addWhere .= " AND TUC.TUC_IS_BATAL = '0'";
		}
		$kodePegawai = $arrParams['kodePegawai'];
		$rkddKodeCuti = RKDD_KODE_CUTI;

		$sql = "
			SELECT
				TAP.TABPEG_ID TR_ID_ABSENSI,
				TUC_ID as TR_ID,
				MP.MPG_KODE as KODE_PEGAWAI,
				MP.MPG_NIP as NIP,
				MP.MPG_NAMA as NAMA_PEGAWAI,
				MP.MPG_HANDKEY as PIN_HANDKEY,
				TO_CHAR(TUC_TGL_PENGAJUAN, 'DD-MM-YYYY') as TANGGAL_PENGAJUAN,
				TO_CHAR(TUC_TGL_MULAI, 'DD-MM-YYYY') as TANGGAL_MULAI,
				TO_CHAR(TUC_TGL_SELESAI, 'DD-MM-YYYY') as TANGGAL_SELESAI,
				REF_ALS_CUTI_RAC_KODE as KODE_ALASAN_CUTI,
				RAC.RAC_NAMA as NAMA_ALASAN_CUTI,
				TUC.TUC_KETERANGAN as KETERANGAN,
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
				TUC_IS_VERIF_PJ as KODE_STATUS_VERIF_PJ,
				TUC.TUC_KETERANGAN_VERIF_DOK AS KETERANGAN_VERIF_DOK,
				TUC_STATUS_VERIF as KODE_STATUS_VERIF,
				(
				CASE
					WHEN TUC_STATUS_VERIF = '0' THEN 'Menunggu Persetujuan'
					WHEN TUC_STATUS_VERIF = '1' THEN 'Disetujui'
					WHEN TUC_STATUS_VERIF = '2' THEN 'Tidak Disetujui'
					ELSE
					'Lainnya/Manual'
				END
				) as STATUS_VERIF,
				TUC_KETERANGAN_VERIF as KETERANGAN_VERIF,
				TUC.REF_STATUS_ABSEN_RSA_KODE as KODE_JENIS_CUTI,
				RSA.RSA_NAMA as NAMA_JENIS_CUTI,
				TUC_ALAMAT_CUTI as ALAMAT_CUTI,
				CASE WHEN (
						SELECT COUNT(TDD.TDD_ID) CT 
						FROM TRANS_DOKUMEN_DIGITAL TDD
						WHERE TDD.TDD_ID_DATA = TO_CHAR(TUC.TUC_ID)
							AND TDD.TDD_IS_BATAL = '0'
							AND TDD.REF_KAT_DOK_DIGITAL_RKDD_KODE = '{$rkddKodeCuti}'
							AND TDD.TDD_IS_TANDA_TANGAN = '1'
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
			FROM TRANS_USULAN_CUTI TUC 
			JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TUC.MST_PEGAWAI_MPG_KODE
			LEFT JOIN TRANS_ABSENSI_PEGAWAI TAP ON TUC.TRANS_ABS_PEG_TABPEG_ID = TAP.TABPEG_ID
			LEFT JOIN REF_STATUS_ABSEN RSA ON RSA_KODE = TUC.REF_STATUS_ABSEN_RSA_KODE AND RSA.RSA_IS_CUTI = '1'
			JOIN (
				SELECT MAX(TUP.TUP_ID) TUP_ID, TUP.MST_PEGAWAI_MPG_KODE
				FROM TRANS_UNIT_PEGAWAI TUP
				WHERE (TO_DATE('$tanggalAwal', 'DD-MM-YYYY') <=  TRUNC(NVL(TUP.TUP_TGL_SKAKHIR, TO_DATE('$tanggalAkhir', 'DD-MM-YYYY'))) AND TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') >= TRUNC(TUP.TUP_TGL_SKMULAI))
					AND TUP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
				GROUP BY TUP.MST_PEGAWAI_MPG_KODE
			) MAX_TUP ON MP.MPG_KODE = MAX_TUP.MST_PEGAWAI_MPG_KODE
			JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
			LEFT JOIN REF_ALASAN_CUTI RAC ON RAC.RAC_KODE = TUC.REF_ALS_CUTI_RAC_KODE
			LEFT JOIN REF_ALASAN RA ON TUC.REF_ALASAN_RALS_KODE = RA.RALS_KODE
			WHERE   MP.MPG_KODE = '$kodePegawai'
				$addWhere
			ORDER BY TUC_TGL_MULAI DESC
			,TUC_ID DESC
		";

		$query = $this->db->query($sql);

		return $query;
	}

	public function getDataPegawaiAktifByParams($postData) {
		$addWhere = "";

		$isAdmin = $this->session->userdata('isadmin');
		$userId = $this->session->userdata('userid');
		$dataUser = $this->master_model->Get_User($userId);

		$unitSatkerUser = $dataUser->MST_UNIT_USER;
		
		if(!in_array($userId, explode("|", USER_SUPERVISOR_CUTI))) {
			if (!$isAdmin) {

				$arrUnitSatkerUser = explode("#", $unitSatkerUser);

				$tmpUnitParent = '';
				foreach ($arrUnitSatkerUser as $row) {

					$currentUnit = substr($row, 0, 4);

					if ($tmpUnitParent != $currentUnit) {
					// used as flag
					$tmpUnitParent = $currentUnit;

					// store the data
					$unitSatkerUser .= '#' . $currentUnit;
					}
				}


				// $addWhere .= "AND '#' || '$unitSatkerUser' || '#' LIKE '%#' || MSU_KODE || '#%'";
				$addWhere .= "AND F_CEK_HAK_AKSES_UNIT(MSU_KODE,".$this->session->userdata('userid').") = 1";
			}
		}

		if (!empty($postData)) {
			$radCariDataPegawai = $postData['radCariDataPegawai'];
			$nama = !empty($postData['namaCariDataPegawai']) ? $postData['namaCariDataPegawai'] : '';
			$nip = !empty($postData['nipCariDataPegawai']) ? $postData['nipCariDataPegawai'] : '';
			$satker = !empty($postData['satkerCariDataPegawai']) ? $postData['satkerCariDataPegawai'] : '';
			$excludePegawaiOS = isset($postData['excludePegawaiOS']) ? $postData['excludePegawaiOS'] : '';

			if ($radCariDataPegawai == 'nama') {
				$addWhere .= " AND LOWER(MPG_NAMA) LIKE LOWER('%$nama%')";
			} else if ($radCariDataPegawai == 'nip') {
				$addWhere .= " AND MPG_NIP = '$nip'";
			} else if ($radCariDataPegawai == 'satker') {
				$addWhere .= " AND TUP.MST_UNIT_MSU_KODE LIKE '$satker%'";
			}
			
			// cek pegawai OS
			if ($excludePegawaiOS) {
				$addWhere .= " AND NVL(RSP.RSPG_IS_OUTSOURCHING, '0') = '0'";
			}
		}

		$chkLoginSekdir = $this->dbGetUserDataById();
		if(!empty($chkLoginSekdir) && $chkLoginSekdir['IS_SEKDIR'] == '1') {
			$kodePegawaiSekdir = $chkLoginSekdir['KODE_PEGAWAI'];

			$addWhere .= "AND TUP.MST_UNIT_MSU_KODE IN (
							SELECT MU.MSU_KODE
							FROM MST_UNIT MU
							WHERE MU.MSU_JENIS_UNIT = '1'
								AND MU.MSU_ISAKTIF = '1'
								AND MU.MST_PEGAWAI_MPG_KODE_SEKDIR = '{$kodePegawaiSekdir}'
						)
			";

		}

		$sql = '
			SELECT
			MP.MPG_KODE as "DT_RowId"
			, MP.MPG_KODE as "kode_pegawai"
			, MPG_NIP as "nip"
			, MPG_HANDKEY as "handkey"
			, INITCAP(MPG_NAMA) as "nama"
			, INITCAP(MPG_TMP_LAHIR) as "tempat_lahir"
			, INITCAP(MPG_ALAMAT) as "alamat"
			, CASE WHEN MPG_TGL_LAHIR IS NOT NULL
				THEN 
					TO_CHAR(MPG_TGL_LAHIR, \'DD-MM-YYYY\') || \' / \'
					  || TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12) || \' tahun \'|| TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)) || \' bulan \' 
					  || TRUNC(SYSDATE-ADD_MONTHS(MPG_TGL_LAHIR,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12)*12+TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)))) || \' hari\' 
				ELSE
					NULL
			  END as "tanggal_lahir_umur"
			, MSU_NAMA as "satuan_kerja"
			, RJKTK_NAMA as "jenis_tenaga_kerja"
			, RGPG_NAMA as "golongan_pegawai"
			FROM MST_PEGAWAI MP
			JOIN TRANS_UNIT_PEGAWAI TUP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE
			JOIN MST_UNIT MSU ON TUP.MST_UNIT_MSU_KODE = MSU.MSU_KODE
			LEFT JOIN (
			SELECT  SUB_TKJ.MST_PEG_MPG_KODE
				, REF_JNS_TNGKRJ_RJKTK_KODE
				, RJKJ.RJKTK_NAMA
				,ROW_NUMBER() OVER (PARTITION BY SUB_TKJ.MST_PEG_MPG_KODE ORDER BY SUB_TKJ.TKTK_TGL_AWAL DESC) AS RN
			FROM TRANS_KETENAGAKERJAAN SUB_TKJ
			JOIN REF_JENIS_KETENAGAKERJAAN RJKJ ON SUB_TKJ.REF_JNS_TNGKRJ_RJKTK_KODE = RJKJ.RJKTK_KODE
			WHERE   TKTK_ISAKTIF = \'1\'
				AND TRUNC(SYSDATE) BETWEEN TRUNC(SUB_TKJ.TKTK_TGL_AWAL) AND TRUNC(NVL(SUB_TKJ.TKTK_TGL_AKHIR, SYSDATE))
			) TKJ ON MP.MPG_KODE = TKJ.MST_PEG_MPG_KODE AND TKJ.RN = 1
			LEFT JOIN (
			SELECT  SUB_TGP.MST_PEGAWAI_MPG_KODE
				, REF_GOLONGAN_PEGAWAI_RGPG_KODE
				, RGP.RGPG_NAMA
				, ROW_NUMBER() OVER (PARTITION BY SUB_TGP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TGP.TGP_TGL_SKMULAI) AS RN
			FROM TRANS_GOLONGAN_PEGAWAI SUB_TGP
			JOIN REF_GOLONGAN_PEGAWAI RGP ON SUB_TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE = RGP.RGPG_KODE
			WHERE   TGP_ISAKTIF = \'1\'
			) TGP ON MP.MPG_KODE = TGP.MST_PEGAWAI_MPG_KODE AND TGP.RN = 1
			LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
			WHERE
				MP.MPG_ISAKTIF = \'1\'
				AND TUP.TUP_ISAKTIF = \'1\'
				' . $addWhere . '
			ORDER BY LOWER(MPG_NAMA)
		';

		$query = $this->db->query($sql);

		return $query;
	}

	public function dbSimpanCuti($arrParams = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Terjadi Kesalahan saat memproses simpan data. Data belum disimpan.'
		);

		$user = $this->session->userdata('userid');

		$hiddenKodePegawai = $arrParams['hiddenKodePegawai'];
		$tanggalAwal = $arrParams['tanggalAwal'];
		$tanggalAkhir = $arrParams['tanggalAkhir'];
		$jumlahCutiDiambil = $this->trans_approval_cuti_model->dbGetJumlahHariPengajuanCuti($hiddenKodePegawai, $tanggalAwal, $tanggalAkhir);
		$keteranganCuti = $arrParams['keteranganCuti'];
		$refAlasanCuti = $arrParams['refAlasanCuti'];
		$refJenisCuti = $arrParams['refJenisCuti'];
		$jenisDokumen = !empty($arrParams['jenisDokumen'])? $arrParams['jenisDokumen']: '';
		$alamatCuti = $arrParams['alamatCuti'];
		$expTanggalAkhir = explode('-', $tanggalAkhir);
		$tahun = $expTanggalAkhir[2];
		$detailSisaPengajuan = array(
			0 => '',
			1 => '',
			2 => '',
		);
		$currentDate = date("d-m-Y");
		$kodeStatusPegawaiPns = STATUS_PNS;
		$dataMenkes = PERSON_MENKES;

		// Validasi range tanggalAwal dan tanggalAkhir
		$startDate = new DateTime($tanggalAwal);
		$endDate = new DateTime($tanggalAkhir);
		$interval = $startDate->diff($endDate);

		if ($interval->y > 1) {
			$response['msg'] = "Range tanggal awal dan tanggal akhir tidak dapat lebih besar daripada 1 tahun";
			return $response;
		}

		// Nanang nambahi validasi tanggal awal tidak boleh lebih besar dari tanggal akhir
		if (strtotime($tanggalAwal) > strtotime($tanggalAkhir)) {
			$response['msg'] = "Tanggal awal cuti tidak boleh lebih besar dari tanggal akhir";
			return $response;
		}

		$shiftKosong = $this->dbGetShiftKosong(array_merge($arrParams, array('kodePegawai' => $hiddenKodePegawai)));
		if ($shiftKosong) {
			$response['msg'] = "Terdapat shift yang kosong pada tanggal $shiftKosong. <br>Harap hubungi PJ SDM agar mengisikan shift dahulu untuk keperluan perhitungan jumlah ambil cuti.";
			return $response;
		}

		if (!$jumlahCutiDiambil) {
			$response['msg'] = "Jumlah hari cuti yang diambil tidak diperkenankan sama dengan 0.<br>Silakan cek kalender, pastikan tanggal cuti tidak berada pada hari libur.";
			return $response;
		}
		
		$isExistTransAbsensiPegByParams = $this->trans_approval_cuti_model->isExistTransAbsensiPegByParams($hiddenKodePegawai, $tanggalAwal, $tanggalAkhir);
		if ($isExistTransAbsensiPegByParams) {
			$response['msg'] = "Terdapat tanggal yang beririsan dengan transaksi ketidakhadiran pegawai antara tanggal $tanggalAwal s/d $tanggalAkhir.";

			return $response;
		}

		$dataTanggalCuti = $this->trans_approval_cuti_model->dbGetDetailTanggalCuti($hiddenKodePegawai, $tanggalAwal, $tanggalAkhir);

		if ($refJenisCuti == RSA_CUTI_BERSAMA) {
			$paramsDbGetTransHakCuti = array(
				'kodePegawai' => $hiddenKodePegawai,
				'tahunCuti' => $tahun,
				'kodeStatusAbsen' => $refJenisCuti,
				'rangeTahun' => 0
			);
		} else {
			$paramsDbGetTransHakCuti = array(
				'kodePegawai' => $hiddenKodePegawai,
				'tahunCuti' => $tahun,
			);
		}
		$dataHakCutiPegawai = $this->trans_approval_cuti_model->dbGetTransHakCuti($paramsDbGetTransHakCuti);

		$arrDataCuti = array();
		if ($dataHakCutiPegawai->num_rows() > 0) {
			$arrDataCuti = $dataHakCutiPegawai->result_array();
		}

		$paramsHitungSisaCuti = array(
			'jumlahCutiDiambil' => $jumlahCutiDiambil,
			'tahun' => $tahun
		);
		$sisaCuti = $this->trans_approval_cuti_model->dbHitungSisaPengajuanCutiByParams($arrDataCuti, $paramsHitungSisaCuti);
		
		// set default $sisaCuti[totalSisaCuti]
		$sisaCuti['totalSisaCuti'] = $sisaCuti['totalSisaPengajuan'];
		$currentYear = date("Y");
		
		// GET DATA SHIFT PEGAWAI
		$paramsDbGetLastShift = array(
			'kodePegawai' => $hiddenKodePegawai,
			'tanggalAwal' => $tanggalAwal,
			'tanggalAkhir' => $tanggalAkhir
		);
		$dataLastShift = $this->dbGetLastShiftPegawai($paramsDbGetLastShift);
		$rowDataLastCuti = $dataLastShift->row();
		
		// GET DATA MASA KERJA & STATUS PEGAWAI
		$arrParamsCekMasaKerja = array(
			'kodePegawai' => $hiddenKodePegawai,
			'tanggal' => $tanggalAwal
		);
		$dataMasaKerja = $this->dbGetMasaKerjaPegawai($arrParamsCekMasaKerja);
		$rowMasaKerja = $dataMasaKerja->row_array();

		// status pegawai P3K tidak mempunyai hak cuti alasan penting, cuti besar dan cuti di luar tanggungan negara
		if((in_array($rowMasaKerja['kodeStatusPegawai'], array($this->kodeStatusPegawaiP3k)) && in_array($refJenisCuti, $this->arrCutiTanpaEsign))) {
			$response['msg'] = "Pegawai dengan status P3K tidak mempunyai hak mempunyai hak cuti alasan penting, cuti besar dan cuti di luar tanggungan negara";

			return $response;
		}

		// status pegawai PNS, CPNS dan P3K
		if(strtotime($tanggalAwal) > strtotime('30-09-2024') && 
			(in_array($rowMasaKerja['kodeStatusPegawai'], array($this->kodeStatusPegawaiP3k, $this->kodeStatusPegawaiCpns, $this->kodeStatusPegawaiPns)))) {
				if(!(in_array($this->session->userdata('userid'), $this->userSupervisorCuti))) {
					$response['msg'] = "Pegawai dengan status PNS, CPNS dan P3K silakan mengajukan cuti melalui portal e-office kemkes.";

					return $response;
				}
		}

		// sanitasi $keteranganCuti: hanya alphanumeric, spasi dan tanda baca yang diperbolehkan
		$keteranganCuti = preg_replace('/[^a-zA-Z0-9\s,\.\/:]/', '', $keteranganCuti);
		$keteranganCuti = trim($keteranganCuti);

		// validasi keterangan cuti
		if($keteranganCuti == '') {
			$response['msg'] = "Keterangan cuti tidak boleh kosong.";
			return $response;
		} else if(strlen($keteranganCuti) > 125) {
			$response['msg'] = "Keterangan cuti tidak boleh lebih dari 125 karakter.";
			return $response;
		}

		// setting cuti tanpa esign
		$isCutiTanpaEsign = (in_array($rowMasaKerja['kodeStatusPegawai'], array($this->kodeStatusPegawaiCpns, $this->kodeStatusPegawaiPns)) && in_array($refJenisCuti, $this->arrCutiTanpaEsign));

		// set aturan cuti tidak berlaku untuk user khusus: permintaan analis tanggal 20-02-2019
		if (!(in_array($this->session->userdata('userid'), $this->userSupervisorCuti) || in_array($this->session->userdata('userid'), $this->userBypassAturanCuti))) {
			// BEGIN LARANGAN CUTI
			$paramsGetLaranganCuti = array(
				'tanggalAwal' => $tanggalAwal,
				'tanggalAkhir' => $tanggalAkhir,
				'kodeStatusAbsen' => $refJenisCuti
			);
			$laranganCuti = $this->dbGetLaranganCuti($paramsGetLaranganCuti);

			if($laranganCuti->num_rows() > 0) {
				$rowLaranganCuti = $laranganCuti->row();
				$alasanLaranganCuti = $rowLaranganCuti->alasan;
				$namaStatusAbsenLaranganCuti = $rowLaranganCuti->namaStatusAbsen;
				$tanggalMulaiLaranganCuti = $rowLaranganCuti->tanggalMulai;
				$tanggalSelesaiLaranganCuti = $rowLaranganCuti->tanggalSelesai;
				$statusShiftLaranganCuti = $rowLaranganCuti->statusShift;

				// cek IS_SHIFT_REGULER?
				$isSetLaranganCuti = FALSE;
				// '"1"= Shift, "2"= Non Shift, "0"=All'
				if(empty($statusShiftLaranganCuti)) {
					$isSetLaranganCuti = TRUE;
				} else {
					// SHIFT REGULER
					if(($rowDataLastCuti->IS_SHIFT_REGULER == '1' && $statusShiftLaranganCuti == '2')) {
						$isSetLaranganCuti = TRUE;
					} else if(($rowDataLastCuti->IS_SHIFT_REGULER != '1' && $statusShiftLaranganCuti == '1')) {
					// SHIFT NON-REGULER
						$isSetLaranganCuti = TRUE;
					}
				}

				if($isSetLaranganCuti) {
					//$response['msg'] = "Tidak diperkenankan mengambil $namaStatusAbsenLaranganCuti pada tanggal $tanggalMulaiLaranganCuti s/d $tanggalSelesaiLaranganCuti: $alasanLaranganCuti";
					$response['msg'] = "Tidak diperkenankan mengambil $namaStatusAbsenLaranganCuti: $alasanLaranganCuti";

					return $response;
				}
			} // end of laranganCuti
			
			// validasi SET_ATURAN_CUTI

			$aturanCuti = $this->dbGetAturanCuti($arrParams);

			if ($aturanCuti->num_rows() > 0) {
				$rowAturanCuti = $aturanCuti->row();
				$namaJenisCuti = $rowAturanCuti->namaJenisCuti;
				$batasMinMasaKerjaBulan = $rowAturanCuti->bulanMasaKerjaPegawai;
				$date = DateTime::createFromFormat('d-m-Y', $currentDate);
				
				$dataAmbilCutiTahunan = $this->trans_approval_cuti_model->dbGetTotalCutiDiambilByPeriode($hiddenKodePegawai, array('tglAwal' => date("01-01-Y"), 'tglAkhir' => date('31-12-Y')));
				$ambilCutiTahunan = $dataAmbilCutiTahunan['JUMLAH_CUTI'];

				// jika tanggal awal cuti lebih BESAR dari tanggal sekarang
				if (strtotime($tanggalAwal) > strtotime($currentDate) && strtotime($tanggalAkhir) > strtotime($currentDate)) {

					$cekMinHariAjukanCuti = TRUE;
					$minHariAjukanCutiMendadak = $rowAturanCuti->minHariAjukanCutiMendadak;

					//cek cuti mendadak sebelum hari H
					if($minHariAjukanCutiMendadak) {
						$getBatasTanggalAwalCutiMendadak = $this->db->query("SELECT F_WORK_DAY_INTERVAL('$currentDate', $minHariAjukanCutiMendadak) BATAS_TANGGAL_AWAL FROM DUAL");
						$flagBatasTanggalAwalCutiMendadak = $getBatasTanggalAwalCutiMendadak->row()->BATAS_TANGGAL_AWAL;

						if ((strtotime($tanggalAwal) <= strtotime($flagBatasTanggalAwalCutiMendadak))) {
							$cekMinHariAjukanCuti = FALSE;
						}
					}

					if($cekMinHariAjukanCuti) {
						$minHariAjukanCuti = $rowAturanCuti->minHariAjukanCuti;
						$namaAlasanCuti = $rowAturanCuti->namaAlasanCuti;

						if ($minHariAjukanCuti) {

							$getBatasTanggalAwal = $this->db->query("SELECT F_WORK_DAY_INTERVAL('$currentDate', $minHariAjukanCuti) BATAS_TANGGAL_AWAL FROM DUAL");
							$flagBatasTanggalAwal = $getBatasTanggalAwal->row()->BATAS_TANGGAL_AWAL;
							if (strtotime($tanggalAwal) < strtotime($flagBatasTanggalAwal)) {
								$namaAlasanCuti = !empty($namaAlasanCuti)? " - $namaAlasanCuti " : "";
								$response['msg'] = "Pengajuan <b>$namaJenisCuti</b>$namaAlasanCuti minimal $minHariAjukanCuti hari kerja sebelumnya (Hari Kerja Reguler).<br>Tanggal cuti yang boleh diambil mulai tanggal $flagBatasTanggalAwal";

								return $response;
							}
						}
					} // end of $cekMinHariAjukanCuti



					$minHariAmbilCuti = $rowAturanCuti->minAmbilCuti;
					if ($jumlahCutiDiambil < $minHariAmbilCuti) {
						$response['msg'] = "<b>$namaJenisCuti</b> dapat diambil minimal sejumlah $minHariAmbilCuti hari.";
						return $response;
					}

					$maxHariAmbilCuti = $rowAturanCuti->maxAmbilCuti;
					// aturan cuti besar: maksimal cuti besar yg dapat diambil = setting cuti besar maksimal hari - jumlah cuti yang sudah diambil
					if($refJenisCuti == RSA_CUTI_BESAR) {
						$maxHariAmbilCuti -= $ambilCutiTahunan;
					}
					
					
					if ($jumlahCutiDiambil > $maxHariAmbilCuti) {
						$response['msg'] = "<b>$namaJenisCuti</b> hanya dapat diambil maksimal sebanyak $maxHariAmbilCuti hari.";

						return $response;
					}
				}
				// jika tanggal cuti lebih KECIL atau sama dengan tanggal sekarang
				else {
					// pr($rowAturanCuti);

					$cekMaxHariAjukanCuti = TRUE;
					$maxHariAjukanCutiMendadak = $rowAturanCuti->maxHariAjukanCutiMendadak;

					//cek cuti mendadak setelah hari H
					if(!is_null($maxHariAjukanCutiMendadak)) {

						// deprecated -> replaced by F_WORK_DAY_INTERVAL
						// $arrParamsBatasTanggalMaxMendadak = array(
						// 	'kodePegawai' => $hiddenKodePegawai,
						// 	'tanggal' => $currentDate,
						// 	'tambahHariKerja' => -$maxHariAjukanCutiMendadak // minus
						// );
						// $flagBatasTanggalMaxMendadak = $this->dbGetTanggalHariKerja($arrParamsBatasTanggalMaxMendadak);
						if($maxHariAjukanCutiMendadak == 0) {
							$flagBatasTanggalMaxMendadak = $currentDate;
						} else {
							$getBatasTanggalMaxMendadak = $this->db->query("SELECT F_WORK_DAY_INTERVAL('$currentDate', -$maxHariAjukanCutiMendadak) BATAS_TANGGAL_MAX_MENDADAK FROM DUAL");
							$flagBatasTanggalMaxMendadak = $getBatasTanggalMaxMendadak->row()->BATAS_TANGGAL_MAX_MENDADAK;

						}
						
						if ((strtotime($tanggalAwal) >= strtotime($flagBatasTanggalMaxMendadak))) {
							$cekMaxHariAjukanCuti = FALSE;
						}
					}

					// validasi ubah data cuti yang sudah melewati hari pelaksanaan cuti untuk ubah lampiran
					if(!empty($arrParams['hiddenKodeTrans'])) {
						$getTUC = $this->db->query("
							SELECT 
								TO_CHAR(TUC.TUC_TGL_MULAI, 'DD-MM-YYYY') AS TGL_MULAI
								,TO_CHAR(TUC.TUC_TGL_SELESAI, 'DD-MM-YYYY') AS TGL_SELESAI
							FROM TRANS_USULAN_CUTI TUC
							WHERE TUC.TUC_IS_BATAL = '0'
								AND TUC.TUC_ID = '{$arrParams['hiddenKodeTrans']}'
						");

						if($cekMaxHariAjukanCuti && $getTUC->num_rows() > 0) {
							$tuc = $getTUC->row();
							$tanggalAwalCuti = $tuc->TGL_MULAI;
							$tanggalAkhirCuti = $tuc->TGL_SELESAI;

							// cek apakah ada perubahan tanggal? jika tidak ada, maka lewati validasi (set $cekMaxHariAjukanCuti = FALSE)
							if($tanggalAwalCuti == $tanggalAwal && $tanggalAkhirCuti == $tanggalAkhir) {
								$cekMaxHariAjukanCuti = FALSE;
							}
						}
					}


					if($cekMaxHariAjukanCuti) {
						$maxHariSetelahCuti = $rowAturanCuti->maxHariSetelahCuti;

						if (!is_null($maxHariSetelahCuti)) {
							if($maxHariSetelahCuti == 0) {
								$response['msg'] = "Tidak diperkenankan mengajukan <b>$namaJenisCuti</b> setelah melewati hari pengambilan cuti.";

								return $response;								
							}							
							// $fdate = $date->add(DateInterval::createFromDateString("-$maxHariSetelahCuti day"));
							// $flagBatasTanggalMax = $fdate->format('d-m-Y');

							// deprecated -> replaced by F_WORK_DAY_INTERVAL
							// $arrParamsBatasTanggalMax = array(
							// 	'kodePegawai' => $hiddenKodePegawai,
							// 	'tanggal' => $currentDate,
							// 	'tambahHariKerja' => -$maxHariSetelahCuti // minus
							// );
							// $flagBatasTanggalMax = $this->dbGetTanggalHariKerja($arrParamsBatasTanggalMax);

							$getBatasTanggalMax = $this->db->query("SELECT F_WORK_DAY_INTERVAL('$currentDate', -$maxHariSetelahCuti) BATAS_TANGGAL_MAX FROM DUAL");
							$flagBatasTanggalMax = $getBatasTanggalMax->row()->BATAS_TANGGAL_MAX;
							// cari shift pegawai, lihat hari libur
							// jika tanggal akhir cuti < batas tanggal diperbolehkan backdate
							if (strtotime($tanggalAkhir) < strtotime($flagBatasTanggalMax)) {
								$response['msg'] = "Input <b>$namaJenisCuti</b> tanggal ke belakang hanya diperbolehkan $maxHariSetelahCuti hari sesudah diambil.";

								return $response;
							} else {
								$maxJumlahAmbilSetelahCuti = $rowAturanCuti->maxJumlahAmbilSetelahCuti;
								// jika jumlah hari ambil setelah cuti diisi dan tidak 0
								if (!is_null($maxJumlahAmbilSetelahCuti) && $maxJumlahAmbilSetelahCuti >= 0) {
									/*
									$dtAwal = DateTime::createFromFormat('d-m-Y', $tanggalAwal);
									$dtAkhir = DateTime::createFromFormat('d-m-Y', $tanggalAkhir);
									$dateInterval = $dtAwal->diff($dtAkhir);
									$dateDiff = $dateInterval->format('%a');

									if($dateDiff > $maxJumlahAmbilSetelahCuti) {
									$response['msg'] = "Input <b>$namaJenisCuti</b> tanggal ke belakang hanya boleh diambil maksimal $maxJumlahAmbilSetelahCuti hari";
									return $response;
									}
									*/
									
									// aturan cuti besar: maksimal cuti besar yg dapat diambil = setting cuti besar maksimal hari - jumlah cuti yang sudah diambil
									if($refJenisCuti == RSA_CUTI_BESAR) {
										$maxJumlahAmbilSetelahCuti -= $ambilCutiTahunan;
									}				    

									if ($jumlahCutiDiambil > $maxJumlahAmbilSetelahCuti) {
										$response['msg'] = "Input <b>$namaJenisCuti</b> tanggal ke belakang hanya boleh diambil maksimal sebanyak $maxJumlahAmbilSetelahCuti hari";

										return $response;
									}
								} // end of $maxJumlahAmbilSetelahCuti
							} // end of else of strtotime($tanggalAkhir) < strtotime($flagBatasTanggalMax
						} // end of if $maxHariSetelahCuti
					} // end of cekMaxHariAjukanCuti
				}

				// cek masa kerja
				$masaKerja = $rowMasaKerja['masaKerjaBulan'];
				$isPegawaiOutsource = $rowMasaKerja['isPegawaiOutsource'];
				
				if(!empty($batasMinMasaKerjaBulan)) {
					// cek masa kerja jika bukan pegawai outsource
					if ($isPegawaiOutsource != '1') {
						$batasMinMasaKerjaTahun = round($batasMinMasaKerjaBulan / 12);
						// pada bulan ke-12 sudah boleh ambil cuti
						if (!$masaKerja || $masaKerja < round($batasMinMasaKerjaBulan)) {
							$response['msg'] = "Masa kerja belum memenuhi persyaratan minimal ($batasMinMasaKerjaTahun tahun) untuk ambil <b>$namaJenisCuti</b>.";

							return $response;
						}
					}
				} // end of !empty($batasMinMasaKerjaBulan)
			} // end of if $aturanCuti->num_rows()
		} // end of !in_array $this->session->userdata['userid']

		/*
		 *  insert saldo cuti di TRANS_HAK_CUTI_PEG
		 */
		// INSERT CUTI TAHUNAN
		$paramsCekHakCutiTahunan = array(
			'kodePegawai' => $hiddenKodePegawai,
			'tahun' => $tahun,
			'kodeJenisCuti' => REF_JENIS_CUTI_TAHUNAN
		);
		$isExistCutiTahunan = $this->dbCekIsExistRowHakCuti($paramsCekHakCutiTahunan);

		// cek if not exist row hak cuti tahunan: diaktifkan kembali per tanggal 04-03-2020
		if (!$isExistCutiTahunan) {
			// get default hak cuti tahunan
			$paramsGetDefaultCutiTahunan = array(
				'tahun' => $tahun,
				'kodeStatusAbsen' => RSA_CUTI_TAHUNAN,
				'statusPegawai' => $rowMasaKerja['kodeStatusPegawai']
			);
			$dataDefaultHakCutiTahunan = $this->trans_approval_cuti_model->getDefaultHakCutiPegawai($paramsGetDefaultCutiTahunan);

			if ($dataDefaultHakCutiTahunan->num_rows() > 0) {
				$rowDefaultCutiTahunan = $dataDefaultHakCutiTahunan->row();
				$this->defaultJumlahHakCutiTahunan = $rowDefaultCutiTahunan->HAK_CUTI;
				$defaultHakCutiTahunan = $this->defaultJumlahHakCutiTahunan + intval($sisaCuti['totalSisaPengajuan']);
				// pada pengajuan, sisa cuti belum dipotong oleh jumlah pengajuan yang akan diambil
				$defaultSisaCutiTahunan = $this->defaultJumlahHakCutiTahunan;

				// INSERT CUTI TAHUNAN
				$this->db->set('THCP_ID', "SC_TRANS_HAK_CUTI_PEG.NEXTVAL", FALSE);
				$this->db->set('THCP_TAHUN', $tahun, FALSE);
				$this->db->set('MST_PEGAWAI_MPG_KODE', $hiddenKodePegawai);
				//$this->db->set('THCP_TGL_MULAI', "TO_DATE('01-01-' || TO_CHAR(SYSDATE, 'YYYY'), 'DD-MM-YYYY')", FALSE);
				$this->db->set('THCP_TGL_MULAI', "SYSDATE", FALSE); // untuk mengetahui tanggal insert TRANS_HAK_CUTI_PEG
				$this->db->set('THCP_ISBATAL', '0');
				$this->db->set('REF_JENIS_CUTI_RJC_KODE', REF_JENIS_CUTI_TAHUNAN);
				$this->db->set('THCP_LASTUPDATE', "SYSDATE", FALSE);
				$this->db->set('THCP_USERUPDATE', $user);
				$this->db->set('THCP_HAK_CUTI', $defaultHakCutiTahunan);
				$this->db->set('THCP_SISA_CUTI', $defaultSisaCutiTahunan);

				$this->db->insert('TRANS_HAK_CUTI_PEG');
			}
		} // end if !$isExistCutiTahunan

		// INSERT CUTI BERSAMA
		$paramsCekHakCutiBersama = array(
			'kodePegawai' => $hiddenKodePegawai,
			'tahun' => $currentYear,
			'kodeJenisCuti' => REF_JENIS_CUTI_BERSAMA
		);
		$isExistCutiBersama = $this->dbCekIsExistRowHakCuti($paramsCekHakCutiBersama);

		// cek if not exist row hak cuti bersama
		if (!$isExistCutiBersama) {
			// cek IS_SHIFT_REGULER?
			if($rowDataLastCuti->IS_SHIFT_REGULER == '1') {
				$defaultHakCutiBersama = 0;
				$defaultSisaCutiBersama = 0;
			} else {
				// get default hak cuti bersama
				$paramsGetDefaultCutiBersama = array(
					'tahun' => $tahun,
					'kodeStatusAbsen' => RSA_CUTI_BERSAMA,
					'statusPegawai' => $rowMasaKerja['kodeStatusPegawai']
				);
				$dataDefaultHakCutiBersama = $this->trans_approval_cuti_model->getDefaultHakCutiPegawai($paramsGetDefaultCutiBersama);

				if ($dataDefaultHakCutiBersama->num_rows() > 0) {
					$rowDefaultCutiBersama = $dataDefaultHakCutiBersama->row();
					$this->defaultJumlahHakCutiBersama = $rowDefaultCutiBersama->HAK_CUTI;
				}
				$defaultHakCutiBersama = $this->defaultJumlahHakCutiBersama;
				// pada pengajuan, sisa cuti belum dipotong oleh jumlah pengajuan yang akan diambil
				$defaultSisaCutiBersama = $defaultHakCutiBersama; 
			}

			if($defaultHakCutiBersama > 0) {
				// INSERT CUTI BERSAMA
				$this->db->set('THCP_ID', "SC_TRANS_HAK_CUTI_PEG.NEXTVAL", FALSE);
				$this->db->set('THCP_TAHUN', "TO_CHAR(SYSDATE, 'YYYY')", FALSE);
				$this->db->set('MST_PEGAWAI_MPG_KODE', $hiddenKodePegawai);
				//$this->db->set('THCP_TGL_MULAI', "TO_DATE('01-01-' || TO_CHAR(SYSDATE, 'YYYY'), 'DD-MM-YYYY')", FALSE);
				$this->db->set('THCP_TGL_MULAI', "SYSDATE", FALSE);
				$this->db->set('THCP_ISBATAL', '0');
				$this->db->set('REF_JENIS_CUTI_RJC_KODE', REF_JENIS_CUTI_BERSAMA);
				$this->db->set('THCP_LASTUPDATE', "SYSDATE", FALSE);
				$this->db->set('THCP_USERUPDATE', $user);
				$this->db->set('THCP_HAK_CUTI', $defaultHakCutiBersama);
				$this->db->set('THCP_SISA_CUTI', $defaultSisaCutiBersama);

				$this->db->insert('TRANS_HAK_CUTI_PEG');
			}
		} // end if !$isExistCutiBersama


		/*
		 *  hitung ulang sisaCuti setelah insert data hak cuti baru
		 */
		if ($refJenisCuti == RSA_CUTI_BERSAMA) {
			if(!$isExistCutiBersama) {
				$sisaCuti['totalSisaCuti'] = $defaultSisaCutiBersama;

				$dataHakCutiPegawai = $this->trans_approval_cuti_model->dbGetTransHakCuti($paramsDbGetTransHakCuti);
				// set data $arrDataCuti yang baru (setalah insert)
				$arrDataCuti = $dataHakCutiPegawai->result_array();
			}
		} else {
			if(!$isExistCutiTahunan) {
				$sisaCuti['totalSisaCuti'] = $defaultSisaCutiTahunan;

				$dataHakCutiPegawai = $this->trans_approval_cuti_model->dbGetTransHakCuti($paramsDbGetTransHakCuti);
				// set data $arrDataCuti yang baru (setalah insert)
				$arrDataCuti = $dataHakCutiPegawai->result_array(); 
			}
		}
		/*
		 * end of hitung ulang sisaCuti setelah insert data hak cuti baru
		 */

		$paramsGetRefJenisCuti = array('kodeStatusAbsen' => $refJenisCuti);
		$dataJenisCuti = $this->trans_approval_cuti_model->getRefJenisCuti($paramsGetRefJenisCuti);			

		/*
		 * validasi upload lampiran cuti
		 */ 
		$arrTrIdDokumen = !empty($arrParams['trIdDokumen'])? $arrParams['trIdDokumen']: array();
		$arrTmpUploadedFileData = array();
		$isLampiranRequired = '0';
		if($dataJenisCuti->num_rows() > 0) {
			$rowDataJenisCuti = $dataJenisCuti->row();

			$isLampiranRequired = $rowDataJenisCuti->LAMPIRAN_REQUIRED;
			if($isLampiranRequired == '1') {
				$arrKodeLampiranCuti = !empty($arrParams['kodeLampiranCuti'])? $arrParams['kodeLampiranCuti']: array();
				$arrFileLampiranCuti = !empty($arrParams['arrFileLampiranCuti'])? $arrParams['arrFileLampiranCuti']: array();

				// validasi kode lampiran / file lampiran kosong
				$arrNotEmptyValTrIdDokumen = array_filter($arrTrIdDokumen); // remove empty key-val from array
				$arrNotEmptyValKodeLampiranCuti = array_filter($arrKodeLampiranCuti); // remove empty key-val from array
				$arrNotEmptyValFileLampiranCuti = array_filter($arrFileLampiranCuti); // remove empty key-val from array

				if(empty($arrNotEmptyValTrIdDokumen) && (count($arrTrIdDokumen) > count($arrNotEmptyValKodeLampiranCuti) + count($arrNotEmptyValFileLampiranCuti))) {

					$response['msg'] = "Pengajuan " . trim($rowDataJenisCuti->RSA_NAMA) . " wajib menyertakan dokumen lampiran pendukung.<br>Harap mengisi dokumen lampiran pendukung cuti.";

					return $response;
				} // end of count($arrTrIdDokumen)

				// upload lampiran cuti
				foreach($arrTrIdDokumen as $key => $trIdLampiranCuti) {

					$upload = array();
					if(!empty($arrKodeLampiranCuti[$key])) {
						$paramsUpload['kodeLampiranCuti'] = $arrKodeLampiranCuti[$key];
						
						$upload = $this->dbUploadLampiranCuti($paramsUpload);
						if(!$upload['status']) {
							$response['msg'] = "Lampiran gagal disimpan. FTP Server:" . $upload['msg'];

							return $response;
						}
					}
					$arrTmpUploadedFileData[$key] = $upload;

					// file sudah diupload melalui aplikasi online
					if(!empty($arrFileLampiranCuti[$key])) {
						$fileLampiranCuti = $arrFileLampiranCuti[$key];

						$arrTmpUploadedFileData[$key] = $fileLampiranCuti;
					} // end of !empty($arrFileLampiranCuti[$key])

				} // end of foreach
			} // end of isLampiranRequired == 1
		} // end of $dataJenisCuti->num_rows()
		
		/*
		 * validasi upload bukti izin cuti
		 */ 
		// validasi kode bukti izin cuti / file bukti izin cuti kosong
		if(empty($arrParams['hiddenKodeTrans']) && empty($arrParams['kodeBuktiIzinCuti']) && empty($arrParams['fileBuktiIzinCuti'])) {

			$response['msg'] = "Harap melampirkan dokumen bukti izin cuti.";

			return $response;
		} // end of count($arrTrIdDokumen)

		$tmpUploadedFileBuktiIzinCutiData = array();
		$kodeBuktiIzinCuti = !empty($arrParams['kodeBuktiIzinCuti'])? $arrParams['kodeBuktiIzinCuti']: '';
		$fileBuktiIzinCuti = !empty($arrParams['fileBuktiIzinCuti'])? $arrParams['fileBuktiIzinCuti']: '';

		// upload bukti izin cuti
		$upload = array();
		if(!empty($kodeBuktiIzinCuti)) {
			$paramsUpload['kodeBuktiIzinCuti'] = $kodeBuktiIzinCuti;
			
			$upload = $this->dbUploadBuktiIzinCuti($paramsUpload);
			if(!$upload['status']) {
				$response['msg'] = "Bukti izin cuti gagal disimpan. FTP Server:" . $upload['msg'];

				return $response;
			}
		}
		$tmpUploadedFileBuktiIzinCutiData = $upload;

		// file sudah diupload melalui aplikasi online
		if(!empty($fileBuktiIzinCuti)) {

			$tmpUploadedFileBuktiIzinCutiData = $fileBuktiIzinCuti;
		} // end of !empty($fileBuktiIzinCuti)		

		// BEGIN TRANSACTION
		$this->db->trans_begin();
		// insert trans_usulan_cuti
		if (empty($arrParams['hiddenKodeTrans'])) {
			$isExistTransUsulanCutiByParams = $this->trans_approval_cuti_model->isExistTransUsulanCutiByParams($hiddenKodePegawai, $tanggalAwal, $tanggalAkhir);
			if ($isExistTransUsulanCutiByParams) {
				$response['msg'] = "Terdapat tanggal yang beririsan dengan cuti yang telah diajukan sebelumnya di antara tanggal $tanggalAwal s/d $tanggalAkhir. Proses simpan tidak dapat dilanjutkan";

				return $response;
			}		
			
			// jika jenis cuti = cuti tahunan || cuti bersama
			if ($refJenisCuti == RSA_CUTI_TAHUNAN || $refJenisCuti == RSA_CUTI_BERSAMA) {

				$paramsExistDataCutiBelumVerif = array(
					'kodePegawai' => $hiddenKodePegawai,
					'kodeStatusAbsen' => $refJenisCuti
				);
				$existDataCutiBelumVerif = $this->dbExistDataCutiBelumVerif($paramsExistDataCutiBelumVerif);
				
				if(!in_array($this->session->userdata('userid'), $this->userSupervisorCuti)) {
					if ($existDataCutiBelumVerif->num_rows() > 0) {
						$rowCutiBelumVerif = $existDataCutiBelumVerif->row();
						$tanggalAwalCutiBelumVerif = $rowCutiBelumVerif->TANGGAL_MULAI;
						$tanggalAkhirCutiBelumVerif = $rowCutiBelumVerif->TANGGAL_SELESAI;

						$this->db->trans_rollback();
						
						$response['msg'] = "Terdapat data cuti yang belum disetujui (tanggal $tanggalAwalCutiBelumVerif s.d. $tanggalAkhirCutiBelumVerif). Pengajuan cuti baru harus menunggu persetujuan cuti sebelumnya. Transaksi simpan tidak dapat dilanjutkan.";
						return $response;
					}
				}

				if ($refJenisCuti == RSA_CUTI_BERSAMA) {
					if ($tahun != $currentYear) {
						$this->db->trans_rollback();
						
						$response['msg'] = "Pengganti Cuti Bersama hanya dapat digunakan pada tahun berjalan (Th. $currentYear). Transaksi simpan tidak dapat dilanjutkan.";    
						return $response;
					}
				} else if ($refJenisCuti == RSA_CUTI_TAHUNAN) {
					// cek keberadaan CUTI BESAAAR
					$arrParamsDataRiwayatPengajuanCuti = array(
						'kodePegawai' => $hiddenKodePegawai,
						'kodeStatusAbsen' => RSA_CUTI_BESAR,
						'getDataAktif' => TRUE
					);
					
					// jika pengajuan tahun depan, cek di tahun depan sesuai parameter tanggal yang dikirim oleh user
					if($tahun > date("Y")) {
						$arrParamsDataRiwayatPengajuanCuti['tanggalHistory'] = TRUE;
						$arrParamsDataRiwayatPengajuanCuti['tanggalAwalHistory'] = '01-01-' . $tahun;
						$arrParamsDataRiwayatPengajuanCuti['tanggalAkhirHistory'] = '31-12-' . $tahun;
					}
					$dataCutiBesar = $this->dbGetAllDataRiwayatPengajuanCutiPerPegawai($arrParamsDataRiwayatPengajuanCuti);
					if($dataCutiBesar->num_rows() > 0) {
						$this->db->trans_rollback();
						
						$response['msg'] = "Hak Cuti Tahunan belum dapat diambil karena Cuti Besar sudah diambil pada tahun ini. Transaksi simpan tidak dapat dilanjutkan.";
						return $response;
					}
				}

				$paramsHitungSisaCutiReal = array(
					'jumlahCutiDiambil' => $jumlahCutiDiambil,
					'tahun' => $tahun
				);
				$sisaCutiReal = $this->trans_approval_cuti_model->dbHitungSisaCutiByParams($arrDataCuti, $paramsHitungSisaCutiReal);
				// jika sisa stok cuti kurang dari jumlah cuti yang akan diambil
				if (empty($arrDataCuti) || $sisaCutiReal['totalSisaCuti'] < 0) {
					$this->db->trans_rollback();

					$response['msg'] = "Sisa stok cuti lebih kecil dari jumlah cuti yang akan diambil. Transaksi simpan tidak dapat dilanjutkan.";
					return $response;
				}

			}

			$sisaPengajuanCuti = $this->trans_approval_cuti_model->dbHitungSisaPengajuanCutiByParams($arrDataCuti, $paramsHitungSisaCuti);
			$detailSisaPengajuan = $sisaPengajuanCuti['detailSisaPengajuan'];

			$sisaCutiN2 = !empty($detailSisaPengajuan[0]['sisa']) ? $detailSisaPengajuan[0]['sisa'] : 0;
			$sisaCutiN1 = !empty($detailSisaPengajuan[1]['sisa']) ? $detailSisaPengajuan[1]['sisa'] : 0;
			$sisaCutiN = !empty($detailSisaPengajuan[2]['sisa']) ? $detailSisaPengajuan[2]['sisa'] : 0;

			$kodeTrans = $this->ora_get_sequence("SC_TRANS_USULAN_CUTI");

			$this->db->set('TUC_SISA_CUTI_TAHUN_BERJALAN', $sisaCutiN);
			$this->db->set('TUC_SISA_CUTI_TAHUN_LALU', $sisaCutiN1);
			$this->db->set('TUC_SISA_CUTI_2TAHUN_LALU', $sisaCutiN2);

			if($rowMasaKerja['kodeStatusPegawai'] == $kodeStatusPegawaiPns) {
				$namaMenkes = $dataMenkes['nama'];
				$this->db->set('TUC_NAMA_MENKES', $namaMenkes);
			}
			// insert into trans_usulan_cuti
			$this->db->set('TUC_ID', $kodeTrans);
			$this->db->set('MST_PEGAWAI_MPG_KODE', $hiddenKodePegawai);
			$this->db->set('TUC_TGL_MULAI', "TO_DATE('$tanggalAwal', 'DD-MM-YYYY')", FALSE);
			$this->db->set('TUC_TGL_SELESAI', "TO_DATE('$tanggalAkhir', 'DD-MM-YYYY')", FALSE);
			$this->db->set('REF_ALS_CUTI_RAC_KODE', $refAlasanCuti);
			$this->db->set('TUC_KETERANGAN', $keteranganCuti);

			// tanggal pengajuan
			if (strtotime($tanggalAwal) < strtotime($currentDate) && in_array($this->session->userdata('userid'), $this->userSupervisorCuti) && in_array($refJenisCuti, array(RSA_CUTI_TAHUNAN, RSA_CUTI_BERSAMA))) {
				$this->db->set('TUC_TGL_PENGAJUAN', "TO_DATE('$tanggalAwal', 'DD-MM-YYYY')", FALSE);
			} else {
				$this->db->set('TUC_TGL_PENGAJUAN', "SYSDATE", FALSE);
			}

			$this->db->set('TUC_IS_BATAL', '0');
			$this->db->set('TUC_STATUS_VERIF', '0');
			$this->db->set('TUC_INSERTDATE', "SYSDATE", FALSE);
			$this->db->set('TUC_USERINSERT', $user);
			$this->db->set('TUC_LASTUPDATE', "SYSDATE", FALSE);
			$this->db->set('TUC_USERUPDATE', $user);
			$this->db->set('REF_STATUS_ABSEN_RSA_KODE', $refJenisCuti);
			$this->db->set('TUC_ALAMAT_CUTI', $alamatCuti);

			if(!empty($arrParams['namaDokterSKD'])) {
				$this->db->set('TUC_NAMA_DOKTER', $arrParams['namaDokterSKD']);
			}
			if(!empty($arrParams['noSipDokterSKD'])) {
				$this->db->set('TUC_NO_SIP_DOKTER', $arrParams['noSipDokterSKD']);
			}

			if(!empty($tmpUploadedFileBuktiIzinCutiData)) {

				$fileName = $tmpUploadedFileBuktiIzinCutiData['fileName'];
				$fileLocation = $tmpUploadedFileBuktiIzinCutiData['fileLocation'];

				$this->db->set('TUC_NAMA_FILE_BUKTI_PENGAJUAN', $fileName);
			}

			$this->db->insert("TRANS_USULAN_CUTI");

			// insert into det_trans_usulan_cuti
			if ($dataTanggalCuti->num_rows() > 0) {
				$paramsInsertDetTransUsulanCuti = array(
					'dataTanggalCuti' => $dataTanggalCuti,
					'postData' => $arrParams,
					'detailSisaPengajuan' => $detailSisaPengajuan,
					'transIdUsulanCuti' => $kodeTrans,
				);
				$this->trans_approval_cuti_model->dbInsertDetTransUsulanCuti($paramsInsertDetTransUsulanCuti);

			} // end of $dataTanggalCuti->num_rows()
			else {
				$this->db->trans_rollback();
				$response['msg'] = "Terdapat shift yang belum diisi pada tanggal yang akan diambil untuk cuti. Harap hubungi PJ SDM agar mengisikan shift dahulu untuk keperluan perhitungan jumlah ambil cuti.";

				return $response;
			}
		
		} // end of empty($arrParams['hiddenKodeTrans'])
		// is exist trans_usulan_cuti: UPDATE
		else {

			$kodeTrans = $arrParams['hiddenKodeTrans'];

			if(!$isExistTransAbsensiPegByParams) { // jika sudah disetujui/approve ($isExistTransAbsensiPegByParams == TRUE && TUC_STATUS_VERIF = 1), ubah data disable tetapi bisa untuk upload/ubah dokumen lampiran cuti (susulan)
				// hitung sisa cuti jika data merupakan cuti tahunan atau cuti bersama
				if ($refJenisCuti == RSA_CUTI_TAHUNAN || $refJenisCuti == RSA_CUTI_BERSAMA) {
					// jika sudah ada data stok cuti, hitung sisa cuti
					if ($dataHakCutiPegawai->num_rows() > 0) {

						$paramsHitungSisaCutiReal = array(
							'jumlahCutiDiambil' => $jumlahCutiDiambil,
							'tahun' => $tahun
						);
						$sisaCutiReal = $this->trans_approval_cuti_model->dbHitungSisaCutiByParams($arrDataCuti, $paramsHitungSisaCutiReal);
						// jika sisa stok cuti kurang dari jumlah cuti yang akan diambil
						if ($sisaCutiReal['totalSisaCuti'] < 0) {
							$this->db->trans_rollback();
							$response['msg'] = "Sisa stok cuti lebih kecil dari jumlah cuti yang akan diambil. Transaksi simpan tidak dapat dilanjutkan.";

							return $response;
						}
					}
				}

				$sisaPengajuanCuti = $this->trans_approval_cuti_model->dbHitungSisaPengajuanCutiByParams($arrDataCuti, $paramsHitungSisaCuti);
				$detailSisaPengajuan = $sisaPengajuanCuti['detailSisaPengajuan'];

				$sisaCutiN2 = !empty($detailSisaPengajuan[0]['sisa']) ? $detailSisaPengajuan[0]['sisa'] : 0;
				$sisaCutiN1 = !empty($detailSisaPengajuan[1]['sisa']) ? $detailSisaPengajuan[1]['sisa'] : 0;
				$sisaCutiN = !empty($detailSisaPengajuan[2]['sisa']) ? $detailSisaPengajuan[2]['sisa'] : 0;

				// update det_trans_usulan_cuti
				$this->db->set('DTUC_IS_BATAL', '1');
				$this->db->set('DTUC_LASTUPDATE', 'SYSDATE', FALSE);
				$this->db->set('DTUC_USERUPDATE', $user);
				$this->db->where('TUC_ID', $kodeTrans);
				$this->db->update("DET_TRANS_USULAN_CUTI");

				// insert into det_trans_usulan_cuti		
				if ($dataTanggalCuti->num_rows() > 0) {
					$paramsInsertDetTransUsulanCuti = array(
						'dataTanggalCuti' => $dataTanggalCuti,
						'postData' => $arrParams,
						'detailSisaPengajuan' => $detailSisaPengajuan,
						'transIdUsulanCuti' => $kodeTrans,
					);
					$this->trans_approval_cuti_model->dbInsertDetTransUsulanCuti($paramsInsertDetTransUsulanCuti);

				} // end of $dataTanggalCuti->num_rows()
				else {
					$this->db->trans_rollback();
					$response['msg'] = "Terdapat shift yang belum diisi pada tanggal yang akan diambil untuk cuti. Harap hubungi PJ SDM agar mengisikan shift dahulu untuk keperluan perhitungan jumlah ambil cuti.";

					return $response;
				}

				// set val data TRANS_USULAN_CUTI
				$this->db->set('TUC_SISA_CUTI_TAHUN_BERJALAN', $sisaCutiN);
				$this->db->set('TUC_SISA_CUTI_TAHUN_LALU', $sisaCutiN1);
				$this->db->set('TUC_SISA_CUTI_2TAHUN_LALU', $sisaCutiN2);

				$this->db->set('TUC_TGL_MULAI', "TO_DATE('$tanggalAwal', 'DD-MM-YYYY')", FALSE);
				$this->db->set('TUC_TGL_SELESAI', "TO_DATE('$tanggalAkhir', 'DD-MM-YYYY')", FALSE);
				$this->db->set('REF_ALS_CUTI_RAC_KODE', $refAlasanCuti);
				$this->db->set('TUC_KETERANGAN', $keteranganCuti);
				$this->db->set('REF_STATUS_ABSEN_RSA_KODE', $refJenisCuti);
				$this->db->set('TUC_ALAMAT_CUTI', $alamatCuti);

				if(!empty($arrParams['namaDokterSKD'])) {
					$this->db->set('TUC_NAMA_DOKTER', $arrParams['namaDokterSKD']);
				}
				if(!empty($arrParams['noSipDokterSKD'])) {
					$this->db->set('TUC_NO_SIP_DOKTER', $arrParams['noSipDokterSKD']);
				}

			} // end of if(!$isExistTransAbsensiPegByParams) !empty $kodeTrans

			// update bukti izin cuti
			if(!empty($tmpUploadedFileBuktiIzinCutiData)) {

				$fileName = $tmpUploadedFileBuktiIzinCutiData['fileName'];
				$fileLocation = $tmpUploadedFileBuktiIzinCutiData['fileLocation'];

				$this->db->set('TUC_NAMA_FILE_BUKTI_PENGAJUAN', $fileName);
			}

			$this->db->set('TUC_LASTUPDATE', "SYSDATE", FALSE);
			$this->db->set('TUC_USERUPDATE', $user);
			$this->db->where("TUC_ID", $kodeTrans);
			$this->db->update("TRANS_USULAN_CUTI");

		} // end of update trans_usulan_cuti

		/*
		 * insert/update lampiran cuti
		 */ 
		if($arrTrIdDokumen) {
			// upload lampiran cuti
			foreach($arrTrIdDokumen as $key => $trIdDokumen) {

				if(!empty($arrTmpUploadedFileData[$key])) {
					$uploadedFile = $arrTmpUploadedFileData[$key];

					$fileName = $uploadedFile['fileName'];
					$fileLocation = $uploadedFile['fileLocation'];
					
					$this->db->set('REF_DOK_USULAN_CUTI_RDUC_KODE', $jenisDokumen[$key]);
					$this->db->set('TDUC_NAMA_FILE', $fileName);
					$this->db->set('TDUC_LOKASI_FILE', $fileLocation);
					$this->db->set('TDUC_LASTUPDATE', 'SYSDATE', FALSE);
					$this->db->set('TDUC_USERUPDATE ', $user);

					if(!empty($trIdDokumen)) {
						/*
						*  update dokumen cuti
						*/
						$this->db->where('TDUC_ID',$trIdDokumen);
						$this->db->update('TRANS_DOKUMEN_USULAN_CUTI');

					} else {
						/*
						*  insert dokumen cuti
						*/
						$this->db->set('TDUC_ID','SC_TRANS_DOKUMEN_USULAN_CUTI.NEXTVAL', FALSE);
						$this->db->set('TRANS_USULAN_CUTI_TUC_ID', $kodeTrans);
						$this->db->set('TDUC_INSERTDATE', 'SYSDATE', FALSE);
						$this->db->set('TDUC_USERINSERT', $user);
						$this->db->insert('TRANS_DOKUMEN_USULAN_CUTI');

					} // end of else of !empty($arrTmpUploadedFileData[$key])
				} // end of if(!empty($arrTmpUploadedFileData)) {
			} // end of foreach
		} // end of !empty($arrTrIdDokumen)

		if($isLampiranRequired == '1') {
				// hapus dokumen lapiran cuti
			if(!empty($arrParams['trIdHapusDokumen'])) {
				$arrHapusDokumenCuti = $arrParams['trIdHapusDokumen'];
				foreach($arrHapusDokumenCuti as $key => $trIdHapusDokumen) {
					$this->db->where('TDUC_ID', $trIdHapusDokumen);
					$this->db->delete('TRANS_DOKUMEN_USULAN_CUTI');
				} // end of foreach

			} // end of if(!empty($arrParams['trIdHapusDokumen']))

		} // end of isLampiranRequired == 1
		else {

			// hapus berdasarkan kode usulan cuti (asumsi: ganti jenis cuti yg tidak memerlukan lampiran)
			$this->db->where('TRANS_USULAN_CUTI_TUC_ID', $kodeTrans);
			$this->db->delete('TRANS_DOKUMEN_USULAN_CUTI');
		}
		// end of insert/update lampiran cuti

		// // create/recreate file pdf lembar pengajuan cuti
		$passPhrase = !empty($arrParams['passphrase'])? $arrParams['passphrase']: '';

		// cuti khusus tanpa esign: pns-cpns & jenis cuti alasan penting, cuti besar, cuti di luar tanggungan negara
		// if(!$isCutiTanpaEsign) {
		// 	if(!$passPhrase && empty($arrParams['hiddenKodeTrans'])) {
		// 		$this->db->trans_rollback();

		// 		$response['msg'] = "Proses simpan tidak dapat dilanjutkan.<br><br>Saat ini pengajuan cuti menggunakan tanda tangan elektronik. Pengajuan cuti hanya dapat dilakukan oleh pegawai yang bersangkutan secara mandiri.";

		// 		return $response;
		// 	} 
		// }

		$msg = "";
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();

			$response['status'] = TRUE;
			$msg = "Data berhasil disimpan.";
			if(in_array($refJenisCuti, $this->arrCutiTanpaEsign)) {
				$msg .= "<br>Harap cetak berkas pengajuan cuti jika jenis cuti adalah Cuti Alasan Penting, Cuti Besar, atau Cuti Di Luar Tanggungan Negara (Khusus PNS).";
			}

			$response['msg'] = $msg;
		} else {
			$msg .= "Terjadi kesalahan saat menyimpan data pengajuan cuti. Silakan ulangi beberapa saat lagi.";
			$this->db->trans_rollback();
		}

		// jika tanpa esign jalankan atau transaksi update, return  response
		// if($isCutiTanpaEsign || !empty($arrParams['hiddenKodeTrans'])) {
		if($isCutiTanpaEsign) {
			return $response;
		}

		// create/recreate file pdf lembar pengajuan cuti
		$passPhrase = !empty($arrParams['passphrase'])? $arrParams['passphrase']: '';
		$paramsSimpanPdfFormCuti = array(
			'trId' => $kodeTrans,
			'passphrase' => $passPhrase
		);
		$simpanFile = $this->trans_approval_cuti_model->simpanPdfFormCuti($paramsSimpanPdfFormCuti);

		// #e-sign #esign #tanda tangan digital
		// jika tanda tangan gagal, beri informasi tambahan
		if($passPhrase) {
			if(!$simpanFile['status']) {
				$msg .= '<br><br>Perhatian! Tanda tangan digital belum berhasil dibuat: ' . $simpanFile['msg'];
				$msg .= "<br><br>Silakan melakukan tanda tangan ulang pada melalui daftar riwayat pengajuan cuti.";

				$response['msg'] = $msg;
			}
		}

		return $response;
	}

	public function dbGetMasaKerjaPegawai($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$tanggal = '01-'. date("m-Y");
		
		if(!empty($params['tanggal'])) {
			$tanggal = $params['tanggal'];
			$expTanggal = explode("-", $tanggal);
			$tanggal = '01-' . $expTanggal[1] . '-' . $expTanggal[2];
		}
		$kodeStatusPegawaiPns = STATUS_PNS;
		$kodeStatusPegawaiCpns = STATUS_CPNS;

		if (!empty($kodePegawai)) {
			$query = $this->db->query("
				SELECT MP.MPG_KODE \"kodePegawai\"
					,MP.MPG_NAMA \"namaPegawai\"
					,RSP.RJPG_KODE \"kodeStatusPegawai\"
					,RSP.RJPG_NAMA \"namaStatusPegawai\"
					,MP.MPG_NIP \"nip\"
					,CASE 
					WHEN RSP.RJPG_KODE IN ('$kodeStatusPegawaiPns', '$kodeStatusPegawaiCpns') THEN
						REGEXP_SUBSTR(MP.MPG_NIP, '\d{6}',9) --jika PNS dimulai dari karakter ke-9 sebanyak 6 digit
					ELSE 
						CASE WHEN MP.MPG_NIP LIKE '9%'
						THEN REGEXP_SUBSTR(MP.MPG_NIP, '\d{6}',2)
						ELSE
							REGEXP_SUBSTR(MP.MPG_NIP, '^\d{6}',1) --ambil karakter terdepan yang diawali angka sebanyak 6 digit
						END
					END \"substrNip\"
					--,FLOOR((TO_DATE('$tanggal', 'DD-MM-YYYY') - TO_DATE((CASE 
					--WHEN RSP.RJPG_KODE IN ('$kodeStatusPegawaiPns', '$kodeStatusPegawaiCpns') THEN
					--	REGEXP_SUBSTR(MP.MPG_NIP, '\d{6}',9)
					--ELSE 
					--	CASE WHEN MP.MPG_NIP LIKE '9%'
					--	THEN REGEXP_SUBSTR(MP.MPG_NIP, '\d{6}',2)
					--	ELSE
					--		REGEXP_SUBSTR(MP.MPG_NIP, '^\d{6}',1) --ambil karakter terdepan yang diawali angka sebanyak 6 digit
					--	END
					--END), 'YYYYMM'))/30) \"masaKerjaBulan\"
					--,FLOOR((TO_DATE('$tanggal', 'DD-MM-YYYY') - TO_DATE((CASE 
					--WHEN RSP.RJPG_KODE IN ('$kodeStatusPegawaiPns', '$kodeStatusPegawaiCpns') THEN
					--	REGEXP_SUBSTR(MP.MPG_NIP, '\d{6}',9)
					--ELSE 
					--	CASE WHEN MP.MPG_NIP LIKE '9%'
					--	THEN REGEXP_SUBSTR(MP.MPG_NIP, '\d{6}',2)
					--	ELSE
					--		REGEXP_SUBSTR(MP.MPG_NIP, '^\d{6}',1) --ambil karakter terdepan yang diawali angka sebanyak 6 digit
					--	END
					--END), 'YYYYMM'))/365) \"masaKerjaTahun\"
					,FLOOR(
						(TO_DATE('$tanggal', 'DD-MM-YYYY') - 
							COALESCE(
								(
									SELECT MAX(TSPEG_TGL_MULAI_SK) AS TGL_MULAI_SK
									FROM TRANS_STATUS_PEGAWAI TSP
									WHERE TSP.MST_PEG_MPG_KODE = MP.MPG_KODE
										AND TSP.TSPEG_ISAKTIF = '1'
								),							
								(
								TO_DATE((CASE 
								WHEN RSP.RJPG_KODE IN ('$kodeStatusPegawaiPns', '$kodeStatusPegawaiCpns') THEN
									REGEXP_SUBSTR(MP.MPG_NIP, '\d{6}',9)
								ELSE 
									CASE WHEN MP.MPG_NIP LIKE '9%'
									THEN REGEXP_SUBSTR(MP.MPG_NIP, '\d{6}',2)
									ELSE
										REGEXP_SUBSTR(MP.MPG_NIP, '^\d{6}',1) --ambil karakter terdepan yang diawali angka sebanyak 6 digit
									END
								END), 'YYYYMM')
								)
							)
						)/30
					) AS \"masaKerjaBulan\"
					,FLOOR(
						(TO_DATE('$tanggal', 'DD-MM-YYYY') - 
							COALESCE(
								(
									SELECT MAX(TSPEG_TGL_MULAI_SK) AS TGL_MULAI_SK
									FROM TRANS_STATUS_PEGAWAI TSP
									WHERE TSP.MST_PEG_MPG_KODE = MP.MPG_KODE
										AND TSP.TSPEG_ISAKTIF = '1'
								),							
								(
								TO_DATE((CASE 
								WHEN RSP.RJPG_KODE IN ('$kodeStatusPegawaiPns', '$kodeStatusPegawaiCpns') THEN
									REGEXP_SUBSTR(MP.MPG_NIP, '\d{6}',9)
								ELSE 
									CASE WHEN MP.MPG_NIP LIKE '9%'
									THEN REGEXP_SUBSTR(MP.MPG_NIP, '\d{6}',2)
									ELSE
										REGEXP_SUBSTR(MP.MPG_NIP, '^\d{6}',1) --ambil karakter terdepan yang diawali angka sebanyak 6 digit
									END
								END), 'YYYYMM')
								)
							)
						)/365
					) AS \"masaKerjaTahun\"
					,RSPG_IS_OUTSOURCHING \"isPegawaiOutsource\"
				FROM MST_PEGAWAI MP
				LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
				WHERE MP.MPG_KODE = '$kodePegawai'
			");

			return $query;
		} else {
			return FALSE;
		}
	}

	public function dbGetShiftKosong($params = array()) {
		$tanggalAwal = $params['tanggalAwal'];
		$tanggalAkhir = $params['tanggalAkhir'];
		$kodePegawai = $params['kodePegawai'];

		$sql = "
			SELECT LISTAGG(TANGGAL, '; ') WITHIN GROUP (ORDER BY TANGGAL) \"tanggalShiftKosong\"
			FROM (
				SELECT 
					TO_CHAR(dt,'DD-MM-YYYY') AS TANGGAL
					,NVL(
					(
							SELECT LISTAGG(TAP.REF_STATUS_ABSEN_RSA_KODE, ';') WITHIN GROUP (ORDER BY TAP.TABPEG_TGL_AWAL DESC) 
							FROM TRANS_ABSENSI_PEGAWAI TAP
							WHERE TAP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
									AND NVL(TAP.TABPEG_ISBATAL, 0) = 0
									AND DT BETWEEN TAP.TABPEG_TGL_AWAL AND TAP.TABPEG_TGL_AKHIR
					)
					,NVL((
						SELECT LISTAGG(TUS.REF_SHIFT_RSK_KODE, ';') WITHIN GROUP (ORDER BY TUS.TUSHIFT_TGL_AWAL DESC)
						FROM TRANS_UBAH_SHIFT TUS
						WHERE TUS.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
						AND DT BETWEEN TUS.TUSHIFT_TGL_AWAL AND TUS.TUSHIFT_TGL_AKHIR

					), (
						SELECT LISTAGG(TSP.TRANS_SHIFT_RSK_KODE, ';') WITHIN GROUP (ORDER BY TSP.TSP_TGL_AWAL DESC)
						FROM TRANS_SHIFT_PEGAWAI TSP
						WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
						AND DT BETWEEN TSP_TGL_AWAL AND TSP_TGL_AKHIR
					)        
					)) AS SHIFT_ABSEN_KODE
					,(
					SELECT MPG_NAMA
					FROM MST_PEGAWAI
					WHERE MPG_KODE = '$kodePegawai'
					) AS NAMA_PEGAWAI
				FROM (
					SELECT TO_DATE('$tanggalAwal', 'DD-MM-YYYY') + LEVEL - 1 dt
					FROM DUAL CONNECT BY LEVEL <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') - TO_DATE('$tanggalAwal', 'DD-MM-YYYY') + 1
				)
			)
			WHERE SHIFT_ABSEN_KODE IS NULL
		";

		$query = $this->db->query($sql);
		if ($query->num_rows() > 0) {
			$tanggalShiftKosong = $query->row()->tanggalShiftKosong;
			if (!empty($tanggalShiftKosong)) {
				return $tanggalShiftKosong;
			} else {
				return FALSE;
			}
		} else {
			return FALSE;
		}
	}

	public function dbGetLastPrevRowPengajuanCuti($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$tanggalAwal = $params['tanggalAwal'];
		$rsaKodeCutiTahunan = RSA_CUTI_TAHUNAN;

		$query = $this->db->query("
			SELECT TUC_ID \"transIdUsulanCuti\"
			,TO_CHAR(TUC_TGL_MULAI, 'DD-MM-YYYY') \"tanggalAwal\"
			,TO_CHAR(TUC_TGL_SELESAI, 'DD-MM-YYYY') \"tanggalAkhir\"
			,TUC_SISA_CUTI_TAHUN_BERJALAN \"sisaCutiN\"
			,TUC_SISA_CUTI_TAHUN_LALU \"sisaCutiN1\"
			,TUC_SISA_CUTI_2TAHUN_LALU \"sisaCutiN2\"
			FROM (
			SELECT TUC.*
			FROM TRANS_USULAN_CUTI TUC
			WHERE TUC_IS_BATAL = '0'
				AND REF_STATUS_ABSEN_RSA_KODE = '$rsaKodeCutiTahunan'
				AND TUC.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
				AND TRUNC(TUC.TUC_TGL_MULAI) < TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
			ORDER BY AND TUC.TUC_TGL_MULAI DESC
			) WHERE ROWNUM = 1
		");

		return $query;
	}

	public function dbGetNextRowPengajuanCuti($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$tanggalAwal = $params['tanggalAwal'];
		$rsaKodeCutiTahunan = RSA_CUTI_TAHUNAN;

		$query = $this->db->query("
			SELECT TUC_ID \"transIdUsulanCuti\"
			,TO_CHAR(TUC_TGL_MULAI, 'DD-MM-YYYY') \"tanggalAwal\"
			,TO_CHAR(TUC_TGL_SELESAI, 'DD-MM-YYYY') \"tanggalAkhir\"
			,TUC_SISA_CUTI_TAHUN_BERJALAN \"sisaCutiN\"
			,TUC_SISA_CUTI_TAHUN_LALU \"sisaCutiN1\"
			,TUC_SISA_CUTI_2TAHUN_LALU \"sisaCutiN2\"
			FROM TRANS_USULAN_CUTI TUC
			WHERE TUC_IS_BATAL = '0'
			AND REF_STATUS_ABSEN_RSA_KODE = '$rsaKodeCutiTahunan'
			AND TUC.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
			AND TRUNC(TUC.TUC_TGL_MULAI) > TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
			ORDER BY AND TUC.TUC_TGL_MULAI ASC
			");

		return $query;
	}

	function dbExistDataCutiBelumVerif($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$kodeStatusAbsen = RSA_CUTI_TAHUNAN;
		if (!empty($params['kodeStatusAbsen'])) {
			$kodeStatusAbsen = $params['kodeStatusAbsen'];
		}

		$query = $this->db->query("
					SELECT TUC.* 
						,TO_CHAR(TUC_TGL_MULAI, 'DD-MM-YYYY') AS TANGGAL_MULAI
						,TO_CHAR(TUC_TGL_SELESAI, 'DD-MM-YYYY') AS TANGGAL_SELESAI
					FROM TRANS_USULAN_CUTI TUC
					WHERE TUC_IS_BATAL = '0'
						AND REF_STATUS_ABSEN_RSA_KODE = '$kodeStatusAbsen'
						AND TUC.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
						AND TUC_STATUS_VERIF = 0
				");

		return $query;
	}

	function dbGetAturanCuti($params = array()) {
		$kodeStatusAbsen = !empty($params['refJenisCuti'])? $params['refJenisCuti']: '';
		$kodeAlasanCuti = !empty($params['refAlasanCuti'])? $params['refAlasanCuti']: '';
		$hiddenKodePegawai = !empty($params['hiddenKodePegawai'])? $params['hiddenKodePegawai']: '';
		$kodeAlasanCutiLahirAnakKe4 = self::kodeAlasanCutiLahirAnakKe4;

		$query = $this->db->query("
			SELECT RJC.RJC_NAMA \"namaJenisCuti\"
				,SAC.SAC_MIN_HARI_CUTI \"minHariCuti\"
				,SAC.SAC_MAX_HARI_CUTI \"maxHariCuti\"
				,SAC.SAC_STATUS_CUTI_TAHUNAN \"statusCutiTahunan\"
				,SAC.SAC_MIN_AMBIL_CUTI \"minAmbilCuti\"
				,SAC.SAC_MAX_AMBIL_CUTI \"maxAmbilCuti\"
				,SAC.SAC_PERIODE_CUTI_BERIKUTNYA \"periodeCutiBerikutnya\"
				,SAC.SAC_MASA_KERJA_PEGAWAI \"bulanMasaKerjaPegawai\"
				,SAC.SAC_MAX_CUTI_TAHUN_SEBELUM \"maxCutiTahunSebelum\"
				,CASE 
					WHEN '{$kodeAlasanCuti}' = '{$kodeAlasanCutiLahirAnakKe4}' THEN NULL
					ELSE NVL(RAC.RAC_MIN_HARI_PENGAJUAN, SAC.SAC_MIN_HARI_AJUKAN_CUTI) 
				END	\"minHariAjukanCuti\"
				,CASE 
					WHEN '{$kodeAlasanCuti}' = '{$kodeAlasanCutiLahirAnakKe4}' THEN NULL
					ELSE SAC.SAC_MAX_HARI_SETELAH_CUTI
				END \"maxHariSetelahCuti\"
				,SAC.SAC_IS_CEK_HARI_LIBUR \"isCekHariLibur\"
				,SAC.SAC_STATUS_CUTI_BESAR \"statusCutiBesar\"
				,SAC.SAC_MAX_HARI_CUTI_SETELAH_REAL \"maxJumlahAmbilSetelahCuti\"
				,SAC.REF_STATUS_PEG_RSPG_KODE_EXC \"exclude\"
				,SAC.SAC_MAX_CUTI_MENDADAK \"jmlMaxCutiMendadak\"
				,SAC.SAC_MIN_HARI_AJU_CUTI_MENDADAK \"minHariAjukanCutiMendadak\"
				,SAC.SAC_MAX_HARI_AJU_CUTI_MENDADAK \"maxHariAjukanCutiMendadak\"
				,SAC.SAC_IS_CETAK_IJIN_SEMENTARA \"isCetakIjinSementara\"
				,RAC.RAC_NAMA \"namaAlasanCuti\"
			FROM SET_ATURAN_CUTI SAC
			LEFT JOIN REF_JENIS_CUTI RJC ON RJC.RJC_KODE = SAC.REF_JNS_CUTI_RJC_KODE
			LEFT JOIN REF_STATUS_ABSEN RSA ON RSA.RSA_KODE = RJC.REF_STATUS_ABSEN_RSA_KODE
			LEFT JOIN REF_ALASAN_CUTI RAC ON RAC.REF_JENIS_CUTI_RJC_KODE = RJC.RJC_KODE AND RAC.RAC_KODE = '$kodeAlasanCuti'
			WHERE TRUNC(SYSDATE) BETWEEN TRUNC(SAC.SAC_TGL_AWAL) AND TRUNC(SAC.SAC_TGL_AKHIR)
				AND 0 = NVL((
					SELECT COUNT(*)
					FROM MST_PEGAWAI SUB_MP 
					WHERE 
						SUB_MP.MPG_KODE = '$hiddenKodePegawai'
					AND '|' || SAC.REF_STATUS_PEG_RSPG_KODE_EXC || '|' LIKE '%|' || SUB_MP.REF_STATUS_PEG_RSPG_KODE || '|%'
					), 0)
				AND RSA.RSA_KODE = '$kodeStatusAbsen'
		");

		return $query;
	}

	function dbCekIsHariKerja($params = array()) {
		$kodePegawai = $params['kodePegawai'];

		$addWhere = '';
		if (!empty($params['tanggalAwal']) && !empty($params['tanggalAkhir'])) {
			$tglAwal = $params['tanggalAwal'];
			$tglAkhir = $params['tanggalAkhir'];
		} else {
			$tglAkhir = $tglAwal = $params['tanggal'];
		}
		if (!empty($params['kodeStatusAbsen'])) {
			$kodeStatusAbsen = $params['kodeStatusAbsen'];

			$addWhere .= "AND RSA.RSA_KODE = '$kodeStatusAbsen'";
		}

		$strQuery = "
				SELECT 
					TO_CHAR(DT, 'DD-MM-YYYY') TANGGAL
					,NVL((
					SELECT --JIKA SHIFT TIDAK TRPENGARUH LIBUR NASIONAL -> HITUNG HARI KERJA
						CASE 
							WHEN MSH.MSHARI_TIPE_SHIFT = '1' THEN 
								CASE 
									WHEN MHLN.MHLN_ID IS NOT NULL THEN 
										CASE WHEN RS.RSK_STATUS_LIBUR_NAS = '0'
											THEN (
												CASE 
														WHEN RSK_STATUS_CUTI_BERSAMA = '1'
																THEN 0
														ELSE 1
												END
												)
										ELSE 0
										END
									ELSE 1
								END
							ELSE 0
						END IS_HARI_KERJA
					FROM REF_SHIFT RS
					LEFT JOIN MST_SHIFT_HARI MSH ON MSH.REF_SHIFT_RSK_KODE = RS.RSK_KODE
					LEFT JOIN REF_HARI RH ON RH.RHARI_KODE = MSH.REF_HARI_RHARI_KODE
					WHERE (DT BETWEEN RS.RSK_TGL_AWAL AND RS.RSK_TGL_AKHIR)
						AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB
						AND RS.RSK_KODE =  (
								SELECT NVL((
									SELECT DISTINCT TUS.REF_SHIFT_RSK_KODE
									FROM TRANS_UBAH_SHIFT TUS
									LEFT JOIN MST_SHIFT_HARI MSH ON TUS.REF_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
									LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
									WHERE TUS.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
											AND (DT BETWEEN TUS.TUSHIFT_TGL_AWAL AND TUS.TUSHIFT_TGL_AKHIR)
											AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB
									), (
									SELECT DISTINCT TSP.TRANS_SHIFT_RSK_KODE
									FROM TRANS_SHIFT_PEGAWAI TSP
									LEFT JOIN MST_SHIFT_HARI MSH ON TSP.TRANS_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
									LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
									WHERE TSP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
											AND (DT BETWEEN TSP.TSP_TGL_AWAL AND TSP.TSP_TGL_AKHIR)
											AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB
									)) REF_SHIFT_KODE
								FROM DUAL
								)
					), 0) AS IS_HARI_KERJA
					,MHLN.MHLN_NAMA_LIBUR
				FROM (
					SELECT TO_DATE('$tglAwal', 'DD-MM-YYYY') + LEVEL - 1 DT
					FROM DUAL CONNECT BY LEVEL <= TO_DATE('$tglAkhir', 'DD-MM-YYYY') - TO_DATE('$tglAwal', 'DD-MM-YYYY') + 1
				) I_TGL LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON TRUNC(MHLN.MHLN_TANGGAL) = TRUNC(I_TGL.DT)
				ORDER BY DT
			";

		$query = $this->db->query($strQuery);

		return $query;
	}

	/*
	 * Accepted params:
	 * 'kodePegawai'
	 * 'tanggalAwal'
	 * 'tanggalAkhir'
	 * 'tambahHariKerja' : integer (can be plus or minus)
	 */

	public function dbGetTanggalHariKerjaPerPegawai($params = array()) {
		$tanggal = $params['tanggal'];
		$tambahHariKerja = $params['tambahHariKerja'];
		$backDate = FALSE;

		$date = DateTime::createFromFormat('d-m-Y', $tanggal);

		// cek backdate atau tidak
		if ($tambahHariKerja < 0) {
			$backDate = TRUE;

			$fdate = $date->add(DateInterval::createFromDateString("-1 day"));
			$tanggalNext = $fdate->format('d-m-Y');
		} else {
			$fdate = $date->add(DateInterval::createFromDateString("1 day"));
			$tanggalNext = $fdate->format('d-m-Y');
		}

		$paramsCekHariKerja = array(
			'kodePegawai' => $params['kodePegawai'],
			'tanggal' => $tanggalNext
		);
		$query = $this->dbCekIsHariKerja($paramsCekHariKerja);
		$row = $query->row();
		
		$tanggalKerja = $row->TANGGAL;
		$isHariKerja = $row->IS_HARI_KERJA;

		// proses counter $tmpTambahHariKerja jika $tambahHariKerja tidak sama dengan 0
		if ($tambahHariKerja != 0) {
			// jika ketemu tanggal hari kerja, kurangi counter tambah hari kerja
			if ($isHariKerja == 1) {
				// jika backdate (tambahHariKerja == minus), tambahkan dengan nilai plus
				if ($backDate) {
					$tmpTambahHariKerja = $tambahHariKerja + 1;
				} else {
					// jika tidak backdate, kurangi counter tambahHariKerja
					$tmpTambahHariKerja = $tambahHariKerja - 1;
				}
			} else {
				$tmpTambahHariKerja = $tambahHariKerja;
			}

			$arrParams = array(
				'kodePegawai' => $params['kodePegawai'],
				'tanggal' => $tanggalKerja,
				'tambahHariKerja' => $tmpTambahHariKerja
			);
			return $this->dbGetTanggalHariKerjaPerPegawai($arrParams);
		} else {
			return $tanggal;
		}
	}

	public function dbCekIsExistRowHakCuti($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$tahun = $params['tahun'];
		$kodeJenisCuti = $params['kodeJenisCuti'];

		$this->db->select("THCP_ID");
		$this->db->where("MST_PEGAWAI_MPG_KODE", $kodePegawai);
		$this->db->where("THCP_TAHUN", $tahun);
		$this->db->where("REF_JENIS_CUTI_RJC_KODE", $kodeJenisCuti);
		$query = $this->db->get("TRANS_HAK_CUTI_PEG");

		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}
		
	public function dbGetLaranganCuti($params = array()) {
		$tanggalAwal = $params['tanggalAwal'];
		$tanggalAkhir = $params['tanggalAkhir'];
		$kodeStatusAbsen = $params['kodeStatusAbsen'];
		
		$query = $this->db->query("
			SELECT SLC.SLC_ID \"transId\"
				,SLC.SLC_TAHUN \"tahun\"
				,SLC.REF_JNS_CUTI_RJC_KODE \"kodeJenisCuti\"
				,SLC.SLC_STATUS_SHIFT \"statusShift\"
				,SLC.SLC_IS_CEK_HARI_LIBUR \"isCekHariLibur\"
				,TO_CHAR(SLC.SLC_TGL_MULAI, 'DD-MM-YYYY') \"tanggalMulai\"
				,TO_CHAR(SLC.SLC_TGL_SELESAI, 'DD-MM-YYYY') \"tanggalSelesai\"
				,SLC.SLC_ISAKTIF \"isAktif\"
				,SLC.SLC_ALASAN \"alasan\"
				,RSA.RSA_KODE \"kodeStatusAbsen\"
				,RSA.RSA_NAMA \"namaStatusAbsen\"
			FROM SET_LARANGAN_CUTI SLC
			JOIN REF_JENIS_CUTI RJC ON RJC.RJC_KODE = SLC.REF_JNS_CUTI_RJC_KODE
			JOIN REF_STATUS_ABSEN RSA ON RSA.RSA_KODE = RJC.REF_STATUS_ABSEN_RSA_KODE
			WHERE SLC.SLC_ISAKTIF = '1'
				AND TRUNC(SLC.SLC_TGL_MULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND TRUNC(SLC.SLC_TGL_SELESAI) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
				AND RSA.RSA_KODE = '$kodeStatusAbsen'
		");
		
		return $query;
	}
	
	/* get last SHIFT KODE from TRANS_UBAH_SHIFT and TRANS_SHIFT PEGAWAI
	 * where MSH.MSHARI_TIPE_SHIFT = '1'
	 * order by TGL_AKHIR
	 */
	public function dbGetLastShiftPegawai($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$tanggalAwal = $params['tanggalAwal'];
		$tanggalAkhir = $params['tanggalAkhir'];
		
		$query = $this->db->query("
			SELECT * FROM (
				SELECT 
					TUS.REF_SHIFT_RSK_KODE
					,TUS.TUSHIFT_TGL_AWAL
					,TUS.TUSHIFT_TGL_AKHIR
					,CASE WHEN TUS.REF_SHIFT_RSK_KODE IN (
						SELECT RS.RSK_KODE FROM REF_SHIFT RS
						WHERE RSK_ISAKTIF = '1'
							AND NVL(RSK_STATUS_CUTI_BERSAMA, '0') = '0'
						) THEN '0' -- NON REGULER
					ELSE '1' -- SHIFT REGULER
					END AS IS_SHIFT_REGULER
					,ROW_NUMBER() OVER (PARTITION BY TUS.MST_PEGAWAI_MPG_KODE ORDER BY TUS.TUSHIFT_TGL_AWAL DESC) RN
				FROM TRANS_UBAH_SHIFT TUS
				LEFT JOIN MST_SHIFT_HARI MSH ON MSH.REF_SHIFT_RSK_KODE = TUS.REF_SHIFT_RSK_KODE
				WHERE TUS.TUSHIFT_TGL_AWAL <= TO_DATE('$tanggalAkhir' || ' 23:59:59', 'DD-MM-YYYY HH24:MI:SS') AND TUS.TUSHIFT_TGL_AKHIR >= TO_DATE('$tanggalAwal' || '00:00:00', 'DD-MM-YYYY HH24:MI:SS')
					AND TUS.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
					AND MSH.MSHARI_TIPE_SHIFT = '1'
				GROUP BY TUS.REF_SHIFT_RSK_KODE 
					,TUS.TUSHIFT_TGL_AWAL
					,TUS.TUSHIFT_TGL_AKHIR
					,TUS.MST_PEGAWAI_MPG_KODE
				ORDER BY TUSHIFT_TGL_AKHIR DESC
			) TBL_LAST_SHIFT 
			WHERE RN = 1

			UNION

			SELECT * FROM (
				SELECT 
					TSP.TRANS_SHIFT_RSK_KODE
					,TSP.TSP_TGL_AWAL
					,TSP.TSP_TGL_AKHIR
					,CASE WHEN TSP.TRANS_SHIFT_RSK_KODE IN (
						SELECT RS.RSK_KODE FROM REF_SHIFT RS
						WHERE RSK_ISAKTIF = '1'
							AND NVL(RSK_STATUS_CUTI_BERSAMA, '0') = '0'
						) THEN '0' -- NON REGULER
					ELSE '1' -- SHIFT REGULER
					END AS IS_SHIFT_REGULER
					,ROW_NUMBER() OVER (PARTITION BY TSP.MST_PEGAWAI_MPG_KODE ORDER BY TSP.TSP_TGL_AWAL DESC) RN
				FROM TRANS_SHIFT_PEGAWAI TSP
				LEFT JOIN MST_SHIFT_HARI MSH ON MSH.REF_SHIFT_RSK_KODE = TSP.TRANS_SHIFT_RSK_KODE
				WHERE TSP.TSP_TGL_AWAL <= TO_DATE('$tanggalAkhir' || ' 23:59:59', 'DD-MM-YYYY HH24:MI:SS') AND TSP.TSP_TGL_AKHIR >= TO_DATE('$tanggalAwal' || '00:00:00', 'DD-MM-YYYY HH24:MI:SS')
					AND TSP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
					AND MSH.MSHARI_TIPE_SHIFT = '1'
				GROUP BY TSP.MST_PEGAWAI_MPG_KODE
						,TSP.TRANS_SHIFT_RSK_KODE
						,TSP.TSP_TGL_AWAL
					,TSP.TSP_TGL_AKHIR
					,TSP.MST_PEGAWAI_MPG_KODE
				ORDER BY TSP_TGL_AKHIR DESC
			) TBL_LAST_SHIFT 
			WHERE RN = 1
		");
		
		return $query;
	}
	
	/*
	 * function dbGetDataImage
	 * Returns image data from webservice "scan"
	 * @params string
	 * @return object REST responses as given format below:
	 * {
	 *	status: '',
	 *	    data: {
	 *		image: '',
	 *		thumbnail: '',
	 *		caption: '',
	 *		type: '',
	 *		header: ''
	 *	    },
	 *	message: '',
	 *	error: ''
	 * }
	 */
	public function dbGetDataImage($code = '') {
		$result = array(
			'status' => 0,
			'data' => NULL,
			'message' => ''
		);
		if(!empty($code)){
			$this->load->library('Rest');
			Requests::register_autoloader();

			$url = WS_DOMAIN_SCAN . 'api/files/get_file/' . $code;
			$headers = array(
				'Accept' => 'application/json',
			);
			$request = Requests::get($url, $headers);
			$result = json_decode($request->body, 1);
		}else{
			$result['message'] = 'kode kosong';
		}

		return $result;
	}
	
	public function dbSaveImageDataUrl($params = array()) {
		$dataUrl = "";
		if(!empty($params['fullDataUrl'])) {
			$dataUrl = $params['fullDataUrl'];
			$dataUrl = str_replace('data:image/png;base64,', '', $dataUrl);
		} else {
			$dataUrl = $params['dataUrl'];
		}
		
		$dataUrl = str_replace(' ', '+', $dataUrl);
		$decodedImg = base64_decode($dataUrl);
		$image = imagecreatefromstring($decodedImg);
		
		$imgType = $params['imgType'];
		$expImgType = explode("/", $imgType);
		$extension = end($expImgType);
		$userId = $this->session->userdata('userid');

		$filename = 'lampiran_cuti_' . uniqid($userId . '_', true) . '.' . $extension;
		$fileurl = FCPATH . 'uploads/lampiran_cuti/' . $filename;
		
		$quality = 80; // 0 = worst / smaller file, 100 = better / bigger file 
		$createFile = imagejpeg($image, $fileurl, $quality);
		imagedestroy($image);
		
		return array(
			'fileName' => $filename,
			'fileUrl' => $fileurl,
			'status' => $createFile
		);
	}
	
	public function dbUploadLampiranCuti($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => "",
			'fileName' => '',
			'fileLocation' => ''
		);
		
		
		if(empty($params['kodeLampiranCuti'])) {
			$response['msg'] = 'Kode lampiran cuti tidak boleh kosong..';
			return $response;
		}

		$ftpServer = $this->ftpServer;
		$kodeLampiranCuti = $params['kodeLampiranCuti'];
		$dataLampiran = $this->dbGetDataImage($kodeLampiranCuti);

		// jika status response == 0 dari webserver 
		if(empty($dataLampiran['status'])) {
			$errorDataLampiran = $dataLampiran['error'];
			$response['msg'] = "<b>SCAN Webserver's response: $kodeLampiranCuti - $errorDataLampiran</b>. Mohon isikan file lampiran untuk melanjutkan proses simpan..";
			return $response;
		}
		
		// save image dataUrl
		$paramsDbSaveImageDataUrl = array(
			'dataUrl' => $dataLampiran['data']['image'],
			'imgType' => $dataLampiran['data']['type'],
		);
		$createLocalFile = $this->dbSaveImageDataUrl($paramsDbSaveImageDataUrl);
		
		if($createLocalFile['status']) {
			$fileName = $createLocalFile['fileName'];
			$fileUrl = $createLocalFile['fileUrl'];
			
			$saveFTP = sendToFTP($ftpServer['SFSSERV_LOKASI_SERVER'], $ftpServer['SFSSERV_USERNAME'], $ftpServer['SFSSERV_PASSWORD'], $ftpServer['SFSSERV_PORT'], $ftpServer['SFSSERV_FOLDER'], $fileName, $fileUrl, $delete_local_file = TRUE, $isMultiDir = FALSE, $isTextFile = FALSE);
			if ($saveFTP['status'] == 1) {
				$response['status'] = TRUE;
				$response['msg'] = 'Gambar berhasil disimpan. ';
				$response['fileName'] = $fileName;
				$response['fileLocation'] = $ftpServer['SFSSERV_FOLDER'];
				
			} else {
				$response['msg'] = $saveFTP['message'];
			}
		} else {
			$response['msg'] = "Terjadi kesalahan di <i>web server</i> saat menyimpan file lampiran.";
			return $response;
		}
	
		return $response;
	
	}

	public function dbUploadBuktiIzinCuti($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => "",
			'fileName' => '',
			'fileLocation' => ''
		);
		
		
		if(empty($params['kodeBuktiIzinCuti'])) {
			$response['msg'] = 'Kode lampiran cuti tidak boleh kosong..';
			return $response;
		}

		$ftpServer = $this->ftpServer;
		$kodeBuktiIzinCuti = $params['kodeBuktiIzinCuti'];
		$dataLampiran = $this->dbGetDataImage($kodeBuktiIzinCuti);

		// jika status response == 0 dari webserver 
		if(empty($dataLampiran['status'])) {
			$errorDataLampiran = $dataLampiran['error'];
			$response['msg'] = "<b>SCAN Webserver's response: $kodeBuktiIzinCuti - $errorDataLampiran</b>. Mohon isikan file lampiran untuk melanjutkan proses simpan..";
			return $response;
		}
		
		// save image dataUrl
		$paramsDbSaveImageDataUrl = array(
			'dataUrl' => $dataLampiran['data']['image'],
			'imgType' => $dataLampiran['data']['type'],
		);
		$createLocalFile = $this->dbSaveImageDataUrl($paramsDbSaveImageDataUrl);
		
		if($createLocalFile['status']) {
			$fileName = $createLocalFile['fileName'];
			$fileUrl = $createLocalFile['fileUrl'];
			
			$saveFTP = sendToFTP($ftpServer['SFSSERV_LOKASI_SERVER'], $ftpServer['SFSSERV_USERNAME'], $ftpServer['SFSSERV_PASSWORD'], $ftpServer['SFSSERV_PORT'], $ftpServer['SFSSERV_FOLDER'], $fileName, $fileUrl, $delete_local_file = TRUE, $isMultiDir = FALSE, $isTextFile = FALSE);
			if ($saveFTP['status'] == 1) {
				$response['status'] = TRUE;
				$response['msg'] = 'Gambar berhasil disimpan. ';
				$response['fileName'] = $fileName;
				$response['fileLocation'] = $ftpServer['SFSSERV_FOLDER'];
				
			} else {
				$response['msg'] = $saveFTP['message'];
			}
		} else {
			$response['msg'] = "Terjadi kesalahan di <i>web server</i> saat menyimpan file lampiran.";
			return $response;
		}
	
		return $response;
	
	}
	
	public function dbGetDataLampiranByIdUsulanCuti($transIdUsulanCuti = '') {
		$this->db->select("*");
		$this->db->where("TRANS_USULAN_CUTI_TUC_ID", $transIdUsulanCuti);
		$query = $this->db->get("TRANS_DOKUMEN_USULAN_CUTI");
		
		return $query;
	}

	public function dbGetAlasanByJenisCuti($params = array()) {
		$refJenisCuti = !empty($params['refJenisCuti'])? $params['refJenisCuti']: '';

		$query = $this->db->query("
			SELECT DISTINCT RAC.*
				, RSA.RSA_KODE
			FROM REF_ALASAN_CUTI RAC
			LEFT JOIN REF_JENIS_CUTI RJC ON RJC.RJC_KODE = RAC.REF_JENIS_CUTI_RJC_KODE
			LEFT JOIN REF_STATUS_ABSEN RSA ON RSA.RSA_KODE = RJC.REF_STATUS_ABSEN_RSA_KODE AND RSA.RSA_IS_CUTI = '1'
			WHERE RAC.RAC_ISAKTIF = '1'
			ORDER BY RAC_NAMA
		");

		$filteredData = array();
		$data = array();
		if($query->num_rows() > 0) {

			foreach ($query->result() as $row) {
				// jika jenis cuti != NULL
				if($row->RSA_KODE) {
					if($row->RSA_KODE == $refJenisCuti) {
						$filteredData[] = array(
							'id' => $row->RAC_KODE,
							'text' => $row->RAC_NAMA,
						);
					}
				} else {
					$data[] = array(
						'id' => $row->RAC_KODE,
						'text' => $row->RAC_NAMA,
					);
				}
			} // end foreach
		} else {
			$data[] = array(
				'id' => '',
				'text' => '--'
			);
		}

		$result = !empty($filteredData)? $filteredData: $data;
		$emptyOpt = array();
		if(count($result) > 1) {
			$emptyOpt = array(
				'id' => '',
				'text' => '--'
			);
			array_unshift($result, $emptyOpt);		
		}
		return $result;
	}

	public function dbGetJenisDokumenByJenisCuti($params = array()) {
		$refJenisCuti = !empty($params['refJenisCuti'])? $params['refJenisCuti']: '';

		$query = $this->db->query("
			SELECT RDUC.RDUC_KODE \"id\"
				,RDUC.RDUC_NAMA \"text\"
			FROM REF_DOKUMEN_USULAN_CUTI RDUC
			LEFT JOIN REF_JENIS_CUTI RJC ON RJC.RJC_KODE = RDUC.REF_JNS_CUTI_RJC_KODE
			LEFT JOIN REF_STATUS_ABSEN RSA ON RSA.RSA_KODE = RJC.REF_STATUS_ABSEN_RSA_KODE AND RSA.RSA_IS_CUTI = '1'
			WHERE RSA.RSA_KODE = '$refJenisCuti'
				AND RDUC.RDUC_ISAKTIF = '1'
			ORDER BY RDUC.RDUC_NAMA
		");

		$data = array();
		if($query->num_rows() > 0) {
			$data = $query->result_array();
			$emptyOpt = array();
			if($query->num_rows() > 1) {
				$emptyOpt = array(
					'id' => '',
					'text' => '--'
				);
				array_unshift($data, $emptyOpt);
			}

		} else {
			$data[] = array(
				'id' => '',
				'text' => '--'
			);
		}

		return $data;
	}

}

/* 
 * End of file trans_pengajuan_cuti_model.php
 * Location: /application/modules/sdm/models/
 */ 