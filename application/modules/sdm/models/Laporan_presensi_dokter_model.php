<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_presensi_dokter_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->load->model(array('sdm/trans_approval_cuti_model'));

		$this->db = $this->load->database('db_laporan', true);
	}

	public function dbGetDataLaporan($params = array()) {
		$bulan = $params['bulan']?? date("m");
		$tahun = $params['tahun']?? date("Y");

		$tanggalAwal = '01-'.$bulan.'-'.$tahun;
		// Mengubah objek DateTime ke tanggal akhir bulan
		$dtAwal = new DateTime("{$tahun}-{$bulan}-01");
		$tanggalAkhir = $dtAwal->modify('last day of this month')->format('d-m-Y');
		
		$criteria = array();
		$criteria[] = "TRUNC(TBL_TGL.DT) BETWEEN TO_DATE('$tanggalAwal', 'DD-MM-YYYY') AND TO_DATE('$tanggalAkhir', 'DD-MM-YYYY')";
		
		if(!empty($params['smf'])) {
			$kodeSmf = $params['smf'];
			$criteria[] = "MS.MSMF_KODE = '{$kodeSmf}'";
		}

		if(!empty($params['pegawai'])) {
			$kodePegawai = $params['pegawai'];
			$criteria[] = "MP.MPG_KODE = '{$kodePegawai}'";
		}

		$addWhere = "";
		if (!empty($criteria)) {
			$addWhere .= "AND " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
			SELECT /*+ CURSOR_SHARING_EXACT */
				MPG_KODE AS KODE_PEGAWAI
				,NIP
				,NAMA
				,NAMA_UNIT
				,NAMA_KSM
				,NAMA_STATUS_PEGAWAI
				,HANDKEY
				,TO_CHAR(DT, 'DD-MM-YYYY') TANGGAL_PRESENSI
				,TO_CHAR(MIN(JAM_IN), 'HH24:MI:SS') AS JAM_IN_FINAL
				,TO_CHAR(MAX(JAM_OUT), 'HH24:MI:SS') AS JAM_OUT_FINAL
				,ROUND((MAX(JAM_OUT) - MIN(JAM_IN)) * 24, 2) AS DURASI
			FROM (

				SELECT 
					MPG_KODE
					,NIP
					,NAMA_TG
					,NAMA
					,NAMA_UNIT
					,NAMA_KSM
					,NAMA_STATUS_PEGAWAI
					,HANDKEY
					,DT
					,MIN(JAM_IN) AS JAM_IN
					,MAX(JAM_OUT) AS JAM_OUT
				FROM (
					SELECT 
						MP.MPG_KODE
						,MP.MPG_NIP AS NIP
						,MP.MPG_NAMA AS NAMA_TG
						,TRIM(MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG) AS NAMA
						,MU.MSU_NAMA AS NAMA_UNIT
						,MS.MSMF_NAMA AS NAMA_KSM
						,RSP.RJPG_NAMA AS NAMA_STATUS_PEGAWAI
						,MP.MPG_HANDKEY AS HANDKEY
						,TBL_TGL.DT
						,(
							SELECT MIN(H.TR_DATE)
							FROM HABSEN H 
							WHERE H.EMPL_CODE = LPAD(MP.MPG_HANDKEY, 4,'0')
								AND TRUNC(H.TR_DATE) = TBL_TGL.DT							
						) AS JAM_IN
						,(
							SELECT MAX(H.TR_DATE)
							FROM HABSEN H 
							WHERE H.EMPL_CODE = LPAD(MP.MPG_HANDKEY, 4,'0')
								AND TRUNC(H.TR_DATE) = TBL_TGL.DT
						) AS JAM_OUT
					FROM MST_PEGAWAI MP
					JOIN (
						SELECT 
							ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY NVL(SUB_TUP.TUP_TGL_SKAKHIR, SYSDATE)) AS RN
							,SUB_TUP.* 
						FROM TRANS_UNIT_PEGAWAI SUB_TUP
						WHERE SUB_TUP.TUP_TGL_SKMULAI <= TO_DATE('{$tanggalAkhir}', 'DD-MM-YYYY') AND NVL(SUB_TUP.TUP_TGL_SKAKHIR, TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')) >= TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')
					) TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP.RN = 1
					LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
					LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MP.MST_SMF_MSMF_KODE
					LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
					LEFT JOIN (
						SELECT TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') + LEVEL -1 DT
						FROM DUAL
						CONNECT BY LEVEL <= TO_DATE('{$tanggalAkhir}', 'DD-MM-YYYY') - TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')+1
					) TBL_TGL ON 1 = 1
					JOIN REF_HARI RH ON RH.RHARI_KODE_DB = TO_CHAR(TBL_TGL.DT, 'D') AND RH.RHARI_KODE NOT IN ('06', '07')
					LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON MHLN.MHLN_TANGGAL = TBL_TGL.DT AND MHLN.MHLN_ISAKTIF = '1'
					WHERE MP.MST_SMF_MSMF_KODE IS NOT NULL
						AND MHLN.MHLN_ID IS NULL
						{$addWhere}
				) T_MAIN
				WHERE (T_MAIN.JAM_IN IS NOT NULL OR T_MAIN.JAM_OUT IS NOT NULL)
				GROUP BY 
					MPG_KODE
					,NIP
					,NAMA_TG
					,NAMA
					,NAMA_UNIT
					,NAMA_KSM
					,NAMA_STATUS_PEGAWAI
					,HANDKEY
					,DT
				
				-- INPUT MANUAL
				UNION 
				
				SELECT 
					MPG_KODE
					,NIP
					,NAMA_TG
					,NAMA
					,NAMA_UNIT
					,NAMA_KSM
					,NAMA_STATUS_PEGAWAI
					,HANDKEY
					,DT
					,MIN(JAM_IN) AS JAM_IN
					,MAX(JAM_OUT) AS JAM_OUT
				FROM (
					SELECT DISTINCT 
						MP.MPG_KODE
						,MP.MPG_NIP AS NIP
						,MP.MPG_NAMA AS NAMA_TG
						,TRIM(MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG) AS NAMA
						,MU.MSU_NAMA AS NAMA_UNIT
						,MS.MSMF_NAMA AS NAMA_KSM
						,RSP.RJPG_NAMA AS NAMA_STATUS_PEGAWAI
						,MP.MPG_HANDKEY AS HANDKEY
						,TBL_TGL.DT
						,TVK.TVK_TANGGAL_DATANG AS JAM_IN
						,TVK.TVK_TANGGAL_PULANG AS JAM_OUT
					FROM MST_PEGAWAI MP
					JOIN (
						SELECT 
							ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY NVL(SUB_TUP.TUP_TGL_SKAKHIR, SYSDATE)) AS RN
							,SUB_TUP.* 
						FROM TRANS_UNIT_PEGAWAI SUB_TUP
						WHERE SUB_TUP.TUP_TGL_SKMULAI <= TO_DATE('{$tanggalAkhir}', 'DD-MM-YYYY') AND NVL(SUB_TUP.TUP_TGL_SKAKHIR, TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')) >= TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')
					) TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP.RN = 1
					LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
					LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MP.MST_SMF_MSMF_KODE
					LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
					LEFT JOIN (
						SELECT TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') + LEVEL -1 DT
						FROM DUAL
						CONNECT BY LEVEL <= TO_DATE('{$tanggalAkhir}', 'DD-MM-YYYY') - TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')+1
					) TBL_TGL ON 1 = 1
					JOIN REF_HARI RH ON RH.RHARI_KODE_DB = TO_CHAR(TBL_TGL.DT, 'D') AND RH.RHARI_KODE NOT IN ('06', '07')
					LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON MHLN.MHLN_TANGGAL = TBL_TGL.DT AND MHLN.MHLN_ISAKTIF = '1'
					JOIN TRANS_VALIDASI_KEDATANGAN TVK ON TVK.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
						AND TRUNC(TVK.TVK_TANGGAL_DATANG) = DT 
						AND TVK.TVK_IS_BATAL = '0'
					WHERE MP.MST_SMF_MSMF_KODE IS NOT NULL
						AND MHLN.MHLN_ID IS NULL
						{$addWhere}
				) T_MANUAL
				GROUP BY 
					MPG_KODE
					,NIP
					,NAMA
					,NAMA_TG
					,NAMA_UNIT
					,NAMA_KSM
					,NAMA_STATUS_PEGAWAI
					,HANDKEY
					,DT
			) TBL
			GROUP BY 
				MPG_KODE
				,NIP
				,NAMA
				,NAMA_UNIT
				,NAMA_KSM
				,NAMA_STATUS_PEGAWAI
				,HANDKEY
				,DT
			ORDER BY NAMA, DT
		");

		return $query;
	}

	public function dbGetDataDetail($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if(!empty($params['getDetailPerPegawai']) && $params['getDetailPerPegawai'] === TRUE) {
			if(empty($params['KODE_PEGAWAI'])) {
				$response['msg'] = "Parameter pegawai tidak boleh kosong.";
				return $response;
			}

			if(empty($params['TANGGAL_PRESENSI'])) {
				$response['msg'] = "Parameter tanggal tidak boleh kosong.";
				return $response;
			}
			$kodePegawai = $params['KODE_PEGAWAI'];
			$criteria[] = "MP.MPG_KODE = '{$kodePegawai}'";

			$tanggalAwal = $tanggalAkhir = $params['TANGGAL_PRESENSI'];

		} else {

			$bulan = $params['bulan']?? date("m");
			$tahun = $params['tahun']?? date("Y");

			$tanggalAwal = '01-'.$bulan.'-'.$tahun;
			// Mengubah objek DateTime ke tanggal akhir bulan
			$dtAwal = new DateTime("{$tahun}-{$bulan}-01");
			$tanggalAkhir = $dtAwal->modify('last day of this month')->format('d-m-Y');

			if(!empty($params['pegawai'])) {
				$kodePegawai = $params['pegawai'];
				$criteria[] = "MP.MPG_KODE = '{$kodePegawai}'";
			}
		}

		$criteria[] = "TRUNC(TBL_TGL.DT) BETWEEN TO_DATE('$tanggalAwal', 'DD-MM-YYYY') AND TO_DATE('$tanggalAkhir', 'DD-MM-YYYY')";
	

		$addWhere = "";
		if (!empty($criteria)) {
			$addWhere .= "AND " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
			SELECT 
				NIP
				,NAMA
				,NAMA_KSM
				,NAMA_STATUS_PEGAWAI
				,TO_CHAR(DT, 'DD-MM-YYYY') TANGGAL_PRESENSI
				,TO_CHAR(JAM_IN, 'HH24:MI:SS') AS JAM_IN_FINAL
				,TO_CHAR(JAM_OUT, 'HH24:MI:SS') AS JAM_OUT_FINAL
				,DT
				,CASE WHEN LOC_CODE = '127.0.0.1' AND REMOTENO = '995' THEN 'INPUT_MANUAL' ELSE 'OTOMATIS' END AS STATUS_PRESENSI
				,MPG_KODE
			FROM (

				SELECT 
					MP.MPG_KODE
					,MP.MPG_NIP AS NIP
					--,MP.MPG_NAMA
					,TRIM(MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG) AS NAMA
					,MU.MSU_NAMA AS NAMA_UNIT
					,MS.MSMF_NAMA AS NAMA_KSM
					,RSP.RJPG_NAMA AS NAMA_STATUS_PEGAWAI
					,MP.MPG_HANDKEY AS HANDKEY
					,TBL_TGL.DT
					,H.TR_DATE AS JAM_IN
					,H.TR_DATE AS JAM_OUT
					,H.*
				FROM MST_PEGAWAI MP
				JOIN (
					SELECT 
						ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY NVL(SUB_TUP.TUP_TGL_SKAKHIR, SYSDATE)) AS RN
						,SUB_TUP.* 
					FROM TRANS_UNIT_PEGAWAI SUB_TUP
					WHERE SUB_TUP.TUP_TGL_SKMULAI <= TO_DATE('{$tanggalAkhir}', 'DD-MM-YYYY') AND NVL(SUB_TUP.TUP_TGL_SKAKHIR, TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')) >= TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')
				) TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP.RN = 1
				LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
				LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MP.MST_SMF_MSMF_KODE
				LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
				LEFT JOIN (
					SELECT TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') + LEVEL -1 DT
					FROM DUAL
					CONNECT BY LEVEL <= TO_DATE('{$tanggalAkhir}', 'DD-MM-YYYY') - TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')+1
				) TBL_TGL ON 1 = 1
				JOIN REF_HARI RH ON RH.RHARI_KODE_DB = TO_CHAR(TBL_TGL.DT, 'D') AND RH.RHARI_KODE NOT IN ('06', '07')
				LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON MHLN.MHLN_TANGGAL = TBL_TGL.DT AND MHLN.MHLN_ISAKTIF = '1'
				JOIN HABSEN H ON H.EMPL_CODE = LPAD(MP.MPG_HANDKEY, 4,'0') AND TRUNC(H.TR_DATE) = TBL_TGL.DT
				WHERE MP.MST_SMF_MSMF_KODE IS NOT NULL
					AND MHLN.MHLN_ID IS NULL
					{$addWhere}
			) T_MAIN
			WHERE (T_MAIN.JAM_IN IS NOT NULL OR T_MAIN.JAM_OUT IS NOT NULL)

			-- INPUT MANUAL
			UNION 
			SELECT 
				NIP
				,NAMA
				,NAMA_KSM
				,NAMA_STATUS_PEGAWAI
				,TO_CHAR(DT, 'DD-MM-YYYY') TANGGAL_PRESENSI
				,TO_CHAR(JAM_IN, 'HH24:MI:SS') AS JAM_IN_FINAL
				,TO_CHAR(JAM_OUT, 'HH24:MI:SS') AS JAM_OUT_FINAL
				,DT
				,CASE WHEN TVK_IS_MANUAL = '1' THEN 'INPUT_MANUAL' ELSE 'OTOMATIS' END AS STATUS_PRESENSI
				,MPG_KODE
			FROM (
				SELECT 
					MP.MPG_KODE
					,MP.MPG_NIP AS NIP
					--,MP.MPG_NAMA
					,TRIM(MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG) AS NAMA
					,MU.MSU_NAMA AS NAMA_UNIT
					,MS.MSMF_NAMA AS NAMA_KSM
					,RSP.RJPG_NAMA AS NAMA_STATUS_PEGAWAI
					,MP.MPG_HANDKEY AS HANDKEY
					,TBL_TGL.DT
					,TVK.TVK_TANGGAL_DATANG AS JAM_IN
					,TVK.TVK_TANGGAL_PULANG AS JAM_OUT
					,TVK.TVK_IS_MANUAL
				FROM MST_PEGAWAI MP
				JOIN (
					SELECT 
						ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY NVL(SUB_TUP.TUP_TGL_SKAKHIR, SYSDATE)) AS RN
						,SUB_TUP.* 
					FROM TRANS_UNIT_PEGAWAI SUB_TUP
					WHERE SUB_TUP.TUP_TGL_SKMULAI <= TO_DATE('{$tanggalAkhir}', 'DD-MM-YYYY') AND NVL(SUB_TUP.TUP_TGL_SKAKHIR, TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')) >= TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')
				) TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP.RN = 1
				LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
				LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MP.MST_SMF_MSMF_KODE
				LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
				LEFT JOIN (
					SELECT TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') + LEVEL -1 DT
					FROM DUAL
					CONNECT BY LEVEL <= TO_DATE('{$tanggalAkhir}', 'DD-MM-YYYY') - TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')+1
				) TBL_TGL ON 1 = 1
				JOIN REF_HARI RH ON RH.RHARI_KODE_DB = TO_CHAR(TBL_TGL.DT, 'D') AND RH.RHARI_KODE NOT IN ('06', '07')
				LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON MHLN.MHLN_TANGGAL = TBL_TGL.DT AND MHLN.MHLN_ISAKTIF = '1'
				JOIN TRANS_VALIDASI_KEDATANGAN TVK ON TVK.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
					AND TRUNC(TVK.TVK_TANGGAL_DATANG) = DT 
					AND TVK.TVK_IS_BATAL = '0'
				WHERE MP.MST_SMF_MSMF_KODE IS NOT NULL
					AND MHLN.MHLN_ID IS NULL
					{$addWhere}
			) T_MANUAL

			-- ABSEN
			UNION

			SELECT 
				NIP
				,NAMA
				,NAMA_KSM
				,NAMA_STATUS_PEGAWAI
				,TO_CHAR(DT, 'DD-MM-YYYY') TANGGAL_PRESENSI
				,TO_CHAR(JAM_IN, 'HH24:MI:SS') AS JAM_IN_FINAL
				,TO_CHAR(JAM_OUT, 'HH24:MI:SS') AS JAM_OUT_FINAL
				,DT
				,STATUS_PRESENSI
				,MPG_KODE
			FROM (

				SELECT 
					MP.MPG_KODE
					,MP.MPG_NIP AS NIP
					--,MP.MPG_NAMA
					,TRIM(MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG) AS NAMA
					,MU.MSU_NAMA AS NAMA_UNIT
					,MS.MSMF_NAMA AS NAMA_KSM
					,RSP.RJPG_NAMA AS NAMA_STATUS_PEGAWAI
					,MP.MPG_HANDKEY AS HANDKEY
					,TBL_TGL.DT
					,NULL AS JAM_IN
					,NULL AS JAM_OUT
					,RSA.RSA_NAMA || ': ' || TAP.TABPEG_ALASAN AS STATUS_PRESENSI
				FROM MST_PEGAWAI MP
				JOIN (
					SELECT 
						ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY NVL(SUB_TUP.TUP_TGL_SKAKHIR, SYSDATE)) AS RN
						,SUB_TUP.* 
					FROM TRANS_UNIT_PEGAWAI SUB_TUP
					WHERE SUB_TUP.TUP_TGL_SKMULAI <= TO_DATE('{$tanggalAkhir}', 'DD-MM-YYYY') AND NVL(SUB_TUP.TUP_TGL_SKAKHIR, TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')) >= TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')
				) TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP.RN = 1
				LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
				LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MP.MST_SMF_MSMF_KODE
				LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
				LEFT JOIN (
					SELECT TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY') + LEVEL -1 DT
					FROM DUAL
					CONNECT BY LEVEL <= TO_DATE('{$tanggalAkhir}', 'DD-MM-YYYY') - TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')+1
				) TBL_TGL ON 1 = 1
				JOIN REF_HARI RH ON RH.RHARI_KODE_DB = TO_CHAR(TBL_TGL.DT, 'D') AND RH.RHARI_KODE NOT IN ('06', '07')
				LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON MHLN.MHLN_TANGGAL = TBL_TGL.DT AND MHLN.MHLN_ISAKTIF = '1'
				JOIN TRANS_USULAN_CUTI TUC ON TUC.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
				JOIN TRANS_ABSENSI_PEGAWAI TAP ON TAP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
					AND TBL_TGL.DT BETWEEN TAP.TABPEG_TGL_AWAL AND TAP.TABPEG_TGL_AKHIR
				JOIN REF_STATUS_ABSEN RSA ON RSA.RSA_KODE = TAP.REF_STATUS_ABSEN_RSA_KODE   
				WHERE MP.MST_SMF_MSMF_KODE IS NOT NULL
					AND MHLN.MHLN_ID IS NULL
					{$addWhere}
			) T_ABSEN

			ORDER BY 
				NAMA_KSM
				,NAMA
				,DT
		");

		if($query->num_rows() > 0) {
			$response['data'] = $query->result_array();
			$response['status'] = TRUE;
			$response['msg'] = "";
		} else {
			$response['msg'] = "Tidak ada data untuk ditampilkan.";
		}

		return $response;
	}

	public function getDataKSM()
	{
		$where = "";
		$isAdmin = $this->session->userdata('isadmin');
		$userId = $this->session->userdata('userid');

		if(!$isAdmin) {
			$where .= "AND F_CEK_HAK_AKSES_UNIT(MS.MST_UNIT_MSU_KODE, {$userId}) = 1";
		}

		$query = $this->db->query("
			SELECT MSMF_KODE AS KODE_SMF
				,MSMF_NAMA AS NAMA_SMF 
			FROM MST_SMF MS
			WHERE NVL(MSMF_ISAKTIF,0) = 1 
			{$where}
			ORDER BY MSMF_NAMA ASC
		");
		return $query;
	}

	public function dbGetPegawaiBySmf($params = array()) {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid.",
		);

		$kodeSmf = $params['smf'];
		$bulan = $params['bulan'];
		$tahun = $params['tahun'];	

		$tanggalAwal = '01-'.$bulan.'-'.$tahun;
		// Mengubah objek DateTime ke tanggal akhir bulan
		$dtAwal = new DateTime("{$tahun}-{$bulan}-01");
		$tanggalAkhir = $dtAwal->modify('last day of this month')->format('d-m-Y');

		$query = $this->db->query("
			SELECT MP.MPG_KODE AS \"kodePegawai\"
				,TRIM(MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG) AS \"namaPegawai\"
			FROM MST_PEGAWAI MP
			JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY NVL(SUB_TUP.TUP_TGL_SKAKHIR, SYSDATE)) AS RN
					,SUB_TUP.* 
				FROM TRANS_UNIT_PEGAWAI SUB_TUP
				WHERE SUB_TUP.TUP_ISAKTIF = '1'
					AND SUB_TUP.TUP_TGL_SKMULAI <= TO_DATE('{$tanggalAkhir}', 'DD-MM-YYYY') AND NVL(SUB_TUP.TUP_TGL_SKAKHIR, TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')) >= TO_DATE('{$tanggalAwal}', 'DD-MM-YYYY')
			) TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP.RN = 1
			LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
			LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MP.MST_SMF_MSMF_KODE
			WHERE MP.MST_SMF_MSMF_KODE IS NOT NULL
				AND MP.MST_SMF_MSMF_KODE = '{$kodeSmf}'
			ORDER BY LOWER(MP.MPG_NAMA)
		");

		if($query->num_rows() > 0) {
			$response['data'] = $query->result_array();
			$response['status'] = TRUE;
			$response['msg'] = "Ok";

		} else {
			$response['msg'] = "Tidak ada data untuk ditampilkan.";

		}

		return $response;

	}

	function validateMaxDateRange($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
		);

		$tanggalAwal = $params['tanggalAwal'];
		$tanggalAkhir = $params['tanggalAkhir'];

		// Mengubah string tanggal menjadi objek DateTime
		$start = new DateTime(dateReverse($tanggalAwal));
		$end = new DateTime(dateReverse($tanggalAkhir));

		// Menghitung selisih bulan antara dua tanggal
		$interval = $start->diff($end);

		// Memeriksa apakah selisih bulan lebih dari 1 bulan
		if ($interval->m > 1 || ($interval->m == 1 && $interval->d > 0) || $interval->y > 0) {
			$response['msg'] = "Maksimal rentang tanggal yang diizinkan adalah 31 hari.";

			return $response;
		}

		$response['status'] = TRUE;
		$response['msg'] = "Ok";
		return $response;
		
	}

}

/* 
 * End of file trans_pengajuan_presensi_dokter_model.php
 * Location: /application/modules/sdm/models/
 */ 