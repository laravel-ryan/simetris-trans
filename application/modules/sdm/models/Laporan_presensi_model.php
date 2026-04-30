<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_presensi_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->load->model(array('sdm/trans_approval_cuti_model'));

		$this->db = $this->load->database('sdm', true);
	}

	public function dbGetDataLaporan($params = array()) {
		$pegawai = !empty($params['pegawai']) ? $params['pegawai'] : '';
		$tanggalAkhir = $tanggalAwal = date("d-m-Y");
		$criteria = array();

		if (!empty($params['satuanKerja'])) {
			$satuanKerja = $params['satuanKerja'];
			
			$strSatuanKerja = msuKodeArrToStr($satuanKerja);
			$criteria[] = "MU.MSU_KODE IN($strSatuanKerja)";
		}

		if (!empty($pegawai)) {
			$criteria[] = "MP.MPG_KODE = '$pegawai'";
		}

		if (!empty($params['tanggalAwal'])) {
			$tanggalAwal = $params['tanggalAwal'];
		}

		if (!empty($params['tanggalAkhir'])) {
			$tanggalAkhir = $params['tanggalAkhir'];
		}
		$criteria[] = "TRUNC(H.TR_DATE) BETWEEN TO_DATE('$tanggalAwal', 'DD-MM-YYYY') AND TO_DATE('$tanggalAkhir', 'DD-MM-YYYY')";

		if (!empty($params['mesinPresensi'])) {
			$mesinPresensi = $params['mesinPresensi'];
			$criteria[] = "RMP.RMPRE_KODE = '$mesinPresensi'";
		}

		$addWhere = "";
		if (!empty($criteria)) {
			$addWhere .= "WHERE " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
			SELECT MU.MSU_NAMA AS NAMA_SATKER
				,TO_CHAR(H.TR_DATE, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL
				,H.TR_DATE AS TANGGAL_SORT
				,(
					/* FINGERKEY */
					CASE
						WHEN RMP.RMPRE_TIPE = '1' THEN
							CASE
								WHEN H.ACC_CODE = '0' THEN 'Datang'
								WHEN H.ACC_CODE = '1' THEN 'Pulang'
								ELSE 'Invalid'
							END
						ELSE
							CASE 
								WHEN H.ACC_CODE = '1' THEN 'Datang'
								WHEN H.ACC_CODE = '2' THEN 'Pulang'
								ELSE 'Invalid'
							END
					END
				) AS NAMA_STATUS_PRESENSI
				,MP.MPG_KODE AS KODE_PEGAWAI
				,MP.MPG_HANDKEY AS HANDKEY
				,TRIM(MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || CASE WHEN TRIM(MP.MPG_GELAR_BELAKANG) IS NOT NULL THEN ', ' || TRIM(MP.MPG_GELAR_BELAKANG) ELSE '' END) NAMA_PEGAWAI
				,RJK.RJKTK_NAMA AS NAMA_JENIS_TENAGA
				,RMP.RMPRE_NAMA AS NAMA_MESIN
				,RMP.RMPRE_LOKASI AS NAMA_LOKASI
			FROM HABSEN H 
			JOIN MST_PEGAWAI MP ON MP.MPG_HANDKEY = CASE WHEN LENGTH(H.EMPL_CODE) > 4 THEN H.EMPL_CODE ELSE LPAD(H.EMPL_CODE, 4, '0') END
			LEFT JOIN (
				SELECT SUB_TK.MST_PEG_MPG_KODE
					,SUB_TK.REF_JNS_TNGKRJ_RJKTK_KODE
					,ROW_NUMBER() OVER (PARTITION BY SUB_TK.MST_PEG_MPG_KODE ORDER BY SUB_TK.TKTK_TGL_AWAL DESC) RN
				FROM TRANS_KETENAGAKERJAAN SUB_TK
				WHERE SUB_TK.TKTK_TGL_AWAL <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND COALESCE(SUB_TK.TKTK_TGL_AKHIR, SYSDATE) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
			) TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.RN = 1
			LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE AND TK.RN = 1
			LEFT JOIN (
				SELECT SUB_TUP.MST_PEGAWAI_MPG_KODE
					,SUB_TUP.MST_UNIT_MSU_KODE
					,ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
				FROM TRANS_UNIT_PEGAWAI SUB_TUP
				WHERE SUB_TUP.TUP_TGL_SKMULAI <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND COALESCE(SUB_TUP.TUP_TGL_SKAKHIR, SYSDATE) >= TO_DATE('$tanggalAwal', 'DD-MM-YYYY')
			) TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP.RN = 1
			LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
			LEFT JOIN REF_MESIN_PRESENSI RMP ON H.REMOTENO = RMP.RMPRE_REMOTE_NO AND H.LOC_CODE = RMP.RMPRE_LOC_CODE 
			JOIN MAP_STATUS_MESIN_PRESENSI MSMP ON MSMP.REF_MSN_PRESENSI_RMPRE_KODE = RMP.RMPRE_KODE
				AND (TRUNC(H.TR_DATE) BETWEEN RMP.RMPRE_TGL_AWAL AND RMP.RMPRE_TGL_AKHIR)
				AND MSMP_STATUS_MESIN IN ('1', '5', '6')
			$addWhere
			ORDER BY MSU_NAMA, MP.MPG_NAMA, H.TR_DATE, H.ACC_CODE
		");

		return $query;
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

	function dbGetRefMesinPresensi($params = array()) {
		$response = array(
			'incomplete_result' => FALSE,
			'total_count' => 0,
			'items' => array(),
		);

		$page = intval($params['page']); // datatable start row from 0
		$length = 30;
		$start = ($page * $length) - $length + 1;
		$end = $page * $length;

		$key = $params['q'];

		$criteria = array();
		if(!empty($key)) {
			$criteria[] = "(LOWER(RMP.RMPRE_NAMA) LIKE LOWER('%$key%') OR RMP.RMPRE_KODE LIKE LOWER('%$key%'))";
		}

		$addWhere = "WHERE MSMP.MSMP_STATUS_MESIN IN ('1', '5', '6')";
		if(!empty($criteria)) {
			$addWhere .= " AND " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
			SELECT \"id\", \"text\", RN
			FROM (
				SELECT RMP.RMPRE_KODE AS \"id\"
					,COALESCE(TRIM(BOTH '-' FROM RMP.RMPRE_NAMA), '(Tanpa Nama)') || ' - ' || RMP.RMPRE_KODE  AS \"text\"
					,COALESCE(RMP.RMPRE_NAMA, '(Tanpa Nama)') AS NAMA_MESIN
					,ROW_NUMBER() OVER (ORDER BY LOWER(TRIM(BOTH '-' FROM RMP.RMPRE_NAMA)), RMP.RMPRE_KODE) AS RN
				FROM REF_MESIN_PRESENSI RMP
				LEFT JOIN MAP_STATUS_MESIN_PRESENSI MSMP ON MSMP.REF_MSN_PRESENSI_RMPRE_KODE = RMP.RMPRE_KODE
				$addWhere
				GROUP BY RMP.RMPRE_KODE, RMP.RMPRE_NAMA
			) TBL
			WHERE TBL.RN BETWEEN $start AND $end
		");

		if ($query->num_rows() > 0) {
			$response['items'] = $query->result_array();

			$queryTotalNoLimit = $this->db->query("
				SELECT COUNT(RMP.RMPRE_KODE) \"count\"
				FROM REF_MESIN_PRESENSI RMP
				LEFT JOIN MAP_STATUS_MESIN_PRESENSI MSMP ON MSMP.REF_MSN_PRESENSI_RMPRE_KODE = RMP.RMPRE_KODE
				WHERE MSMP.MSMP_STATUS_MESIN IN ('1', '5', '6')
			");

			$totalCount = $queryTotalNoLimit->row()->count;
			$response['total_count'] = $totalCount;
		}

		return $response;
	}

}

/* 
 * End of file trans_pengajuan_presensi_model.php
 * Location: /application/modules/sdm/models/
 */ 