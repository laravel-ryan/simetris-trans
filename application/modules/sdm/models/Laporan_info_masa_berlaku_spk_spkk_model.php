<?php

/*
 * Created By  : Rivai Ashari
 * History     :
 */

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_info_masa_berlaku_spk_spkk_model extends MY_Model {

	public function __construct() {
		parent::__construct();

		$this->db = $this->load->database('sdm', true);
	}

	public function dbGetDataMasaAktifSpk($params = array()) {
		$where = "";
		$addWhere = array();	
		$kodePegawai = '';

		$addWhere[] = "MP.MPG_TIPE_PEGAWAI = '1' AND MP.MPG_ISAKTIF = '1' AND MP.MPG_IS_MENINGGAL = '0'";
		if (!empty($params['periodeFilter'])) {
			$periodeFilter = $params['periodeFilter'];

			$orWhereTglIsNull = "OR (TK.TKTK_TGL_AKHIR IS NULL OR TK.TKTK_TGL_AWAL IS NULL)";
			if($periodeFilter == 'beluminput'){
				unset($params['tipeNaker']);
				$addWhere[] = '(TK.TKTK_ID IS NULL ' . $orWhereTglIsNull.')';
			}
			else{
				$addWhere[] = "( ((TRUNC(TK.TKTK_TGL_AKHIR) BETWEEN TRUNC(SYSDATE) AND ADD_MONTHS(TRUNC(SYSDATE), $periodeFilter)) OR (TRUNC(TK.TKTK_TGL_AKHIR) < TRUNC(SYSDATE) AND TRUNC(TK.TKTK_TGL_AKHIR) > ADD_MONTHS(TRUNC(SYSDATE), -36) ) OR TK.TKTK_NO_SURAT_VERIF IS NOT NULL) " . $orWhereTglIsNull. ')';
			}

		}
		if (!empty($params['tglAwal']) && !empty($params['tglAkhir'])) {
			$tglAwal = $params['tglAwal'];
			$tglAkhir = $params['tglAkhir'];
			$addWhere[] = "(TRUNC(TK.TKTK_TGL_AKHIR) BETWEEN TO_DATE('$tglAwal','DD-MM-YYYY') AND TO_DATE('$tglAkhir','DD-MM-YYYY') OR TK.TKTK_NO_SURAT_VERIF IS NOT NULL)";
		}
		if (isset($params['tipeNaker'])) {
			$tipeNaker = $params['tipeNaker'];
			
			$addWhere[] = "TK.RJKTK_TIPE = '$tipeNaker'";
		}
		if (!empty($params['satker'])) {
			$satker = "'" . implode("', '", $params['satker']) . "'";
			
			$addWhere[] = "TUP.MST_UNIT_MSU_KODE IN ({$satker})";
		}
		if (!empty($params['pegawai'])) {
			$pegawai = $params['pegawai'];
			
			$addWhere[] = "MP.MPG_KODE = '{$pegawai}'";
		}
		if (!empty($params['jenisKfk'])) {
			$jenisKfk = $params['jenisKfk'];
			
			$addWhere[] = "TK.MST_KFK_MKFK_KODE = '{$jenisKfk}'";
		}
	
		if(!empty($addWhere)) {
			$where = "WHERE " . implode(" AND ", $addWhere);
		}

		$query = $this->db->query("
			SELECT TK.TKTK_ID \"id\"
				,MP.MPG_KODE \"kodePegawai\"
				,MP.MPG_NIP \"nip\"
				,TRIM(NVL(MP.MPG_GELAR_DEPAN || ' ', '') || INITCAP(MP.MPG_NAMA) || ' ' || MP.MPG_GELAR_BELAKANG) AS \"nama\"
				,CASE 
					WHEN MP.MPG_JK = '0'
						OR lower(MP.MPG_JK) = 'p'
						THEN 'P'
					ELSE 'L'
					END \"jenisKelamin\"
				,CASE 
				WHEN MP.MST_SMF_MSMF_KODE IS NOT NULL THEN RS.RPPS_NAMA 
				ELSE '-'
				END AS \"spesialis\"
				,RS.RPPS_KODE AS \"spesialis_kode\"
				,NVL(MS.MSMF_NAMA, '-') AS \"smf\"
				,MS.MSMF_KODE
				,TO_CHAR(TK.TKTK_TGL_AWAL, 'DD-MM-YYYY') \"tglAwal\"
				,TO_CHAR(TK.TKTK_TGL_AKHIR, 'DD-MM-YYYY') \"tglAkhir\"
				,CASE 
					WHEN TK.TKTK_ISAKTIF = '1'
						THEN 'Aktif'
					WHEN TK.TKTK_ISAKTIF = '0'
						THEN 'Tidak Aktif'
					ELSE '-'
					END AS \"statusAktifData\"
				,CASE 
					WHEN TRUNC(TK.TKTK_TGL_AKHIR) BETWEEN TRUNC(SYSDATE)
							AND ADD_MONTHS(SYSDATE, 3)
						THEN 'Akan Berakhir'
					WHEN TRUNC(TK.TKTK_TGL_AKHIR) < TRUNC(SYSDATE)
						THEN 'Berakhir'
					ELSE 'Masih Berlaku'
					END AS \"statusAktif\"
				,FLOOR(TRUNC(TK.TKTK_TGL_AKHIR) - TRUNC(SYSDATE)) AS \"sisaMasaAktif\"
				,MP.MPG_TMP_LAHIR \"tempatLahir\"
				,TO_CHAR(MP.MPG_TGL_LAHIR, 'DD-MM-YYYY') \"tanggalLahir\"
				,FLOOR((SYSDATE - MP.MPG_TGL_LAHIR) / 365) AS \"umur\"
				,MP.REF_AGAMA_RAG_KODE \"kodeAgama\"
				,MP.MPG_HP \"noHp\"
				,MP.MPG_NO_TELP \"noTelp\"
				,CASE 
					WHEN MP.MST_SMF_MSMF_KODE IS NOT NULL THEN RS.RPPS_NAMA 
					ELSE TK.RJKTK_NAMA
				END AS \"spesialis\"
				,TKTK_NO_SURAT_VERIF \"noRekomendasi\"
				,TO_CHAR(TK.TKTK_TGL_SURAT_VERIF, 'DD-MM-YYYY') \"tglRekomendasi\"
				,TK.MST_KFK_MKFK_KODE AS \"kodeJenisKfk\"
				,MK.MKFK_NAMA AS \"namaJenisKfk\"
				,MU.MSU_KODE \"kodeSatker\"
				,MU.MSU_NAMA \"namaSatker\"
			FROM 
			MST_PEGAWAI MP
			LEFT JOIN (
				SELECT SUB_TK.*
					,RJK.*
					,ROW_NUMBER() OVER (
						PARTITION BY SUB_TK.MST_PEG_MPG_KODE ORDER BY SUB_TK.TKTK_TGL_AWAL DESC, SUB_TK.TKTK_TGL_SURAT_VERIF DESC
						) RN
				FROM TRANS_KETENAGAKERJAAN SUB_TK
				LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = SUB_TK.REF_JNS_TNGKRJ_RJKTK_KODE
				WHERE SUB_TK.TKTK_NO_SK IS NOT NULL
					--WHERE TRUNC(SYSDATE) BETWEEN TRUNC(SUB_TK.TKTK_TGL_AWAL) AND TRUNC(NVL(SUB_TK.TKTK_TGL_AKHIR, SYSDATE))
					--AND SUB_TK.TKTK_ISAKTIF = '1'
			) TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.RN = 1
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI DESC) AS RN
					,TUP.* 
				FROM TRANS_UNIT_PEGAWAI TUP
				WHERE TUP.TUP_ISAKTIF = '1'
					AND (TRUNC(TUP.TUP_TGL_SKMULAI) <= TRUNC(SYSDATE) AND TRUNC(COALESCE(TUP.TUP_TGL_SKAKHIR, SYSDATE)) >= TRUNC(SYSDATE))
				
			) TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP.RN = 1
			LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MP.MST_SMF_MSMF_KODE
			LEFT JOIN REF_SPESIALIS RS ON RS.RPPS_KODE = TK.REF_SPESIALIS_RPPS_KODE
			LEFT JOIN MST_KFK MK ON MK.MKFK_KODE = TK.MST_KFK_MKFK_KODE
			LEFT JOIN MST_UNIT MU ON MSU_KODE = TUP.MST_UNIT_MSU_KODE
			$where    
			ORDER BY \"sisaMasaAktif\" ASC
		");
		return $query;
	}

	public function dbGetMstKfk($params = array()) {

		$criteria = array();
		if(isset($params['jenisKfk'])) {
			$jenisKfk = $params['jenisKfk'];

			$criteria[] = "MKFK_JENIS = '{$jenisKfk}'";
		}

		$addWhere = "";
		if(!empty($criteria)) {
			$addWhere .= "AND " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
			SELECT MK.MKFK_KODE AS KODE_KFK
				,MK.MKFK_NAMA AS NAMA_KFK
			FROM MST_KFK MK
			WHERE MKFK_ISAKTIF = '1'
				$addWhere
		");

		return $query;
	}

}
/* 
 * End of file Laporan_info_masa_berlaku_spk_spkk_model.php 
 * Location: /application/modules/sdm/models/
 */ 
