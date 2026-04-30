<?php

/*
 * Created By  : Rivai Ashari
 * History     :
 */

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_info_masa_berlaku_str_dokter_model extends MY_Model {

	public function __construct() {
		parent::__construct();

		$this->db = $this->load->database('sdm', true);
	}

	public function dbGetDataMasaAktifStr($params = array()) {
		$where = "";
		$addWhere = array();	
		$kodePegawai = '';
		
		$addWhere[] = "MP.MPG_ISAKTIF = '1' AND MP.MPG_IS_MENINGGAL = '0'";
		
		if (!empty($params['kodePegawai'])) {
			$kodePegawai = $params['kodePegawai'];
			$addWhere[] = "MP.MPG_KODE = '$kodePegawai'";
		}
		$tbl_select = "(
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY TSP.MST_PEGAWAI_MPG_KODE ORDER BY TSP.TSTRP_TGL_AWAL DESC) RN
					,TSP.*
				FROM TRANS_STR_PEGAWAI TSP
				WHERE TSP.TSTRP_IS_AKTIF = '1'
			) TSP
			JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TSP.MST_PEGAWAI_MPG_KODE AND TSP.RN = 1";

		if (!empty($params['periodeFilter'])) {
			$periodeFilter = $params['periodeFilter'];
			if($periodeFilter == 'beluminput'){
				$tbl_select = "MST_PEGAWAI MP
							LEFT JOIN (
								SELECT ROW_NUMBER() OVER (
										PARTITION BY TSP.MST_PEGAWAI_MPG_KODE ORDER BY TSP.TSTRP_TGL_AWAL DESC
										) RN
									,TSP.*
								FROM TRANS_STR_PEGAWAI TSP
								WHERE TSP.TSTRP_IS_AKTIF = '1'
							) TSP ON MP.MPG_KODE = TSP.MST_PEGAWAI_MPG_KODE
							AND TSP.RN = 1";

				$addWhere[] = "TSP.TSTRP_ID IS NULL";
			}
			else{
				$addWhere[] = "((TRUNC(TSP.TSTRP_TGL_AKHIR) BETWEEN TRUNC(SYSDATE) AND ADD_MONTHS(TRUNC(SYSDATE), $periodeFilter)) OR (TRUNC(TSP.TSTRP_TGL_AKHIR) < TRUNC(SYSDATE) AND TRUNC(TSP.TSTRP_TGL_AKHIR) > ADD_MONTHS(TRUNC(SYSDATE), -6) ))";
			}
		}
		if (!empty($params['tglAwal']) && !empty($params['tglAkhir'])) {
			$tglAwal = $params['tglAwal'];
			$tglAkhir = $params['tglAkhir'];
			$addWhere[] = "(TRUNC(TSP.TSTRP_TGL_AKHIR) BETWEEN TO_DATE('$tglAwal','DD-MM-YYYY') AND TO_DATE('$tglAkhir','DD-MM-YYYY'))";
		}
		if (isset($params['tipeNaker'])) {
			$tipeNaker = $params['tipeNaker'];
			
			$addWhere[] = "TK.RJKTK_TIPE = '$tipeNaker'";
		}
		if(!empty($params['detailJenisNaker'])) {
			$detailJenisNaker = $params['detailJenisNaker'];
			$addWhere[] = "TK.RJKTK_KODE = '{$detailJenisNaker}'";
		}
	
		if(!empty($addWhere)) {
			$where = "WHERE " . implode(" AND ", $addWhere);
		}
		
		$query = $this->db->query("
			SELECT TSP.TSTRP_ID \"id\"
				,MP.MPG_KODE \"kodePegawai\"
				,MP.MPG_NIP \"nip\"
				,NVL(MP.MPG_GELAR_DEPAN || ' ', '') || INITCAP(MP.MPG_NAMA) || ' ' || MP.MPG_GELAR_BELAKANG AS \"nama\"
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
				,TO_CHAR(TSP.TSTRP_TGL_AWAL, 'DD-MM-YYYY') \"tglAwal\"
				,TO_CHAR(TSP.TSTRP_TGL_AKHIR, 'DD-MM-YYYY') \"tglAkhir\"
				,CASE 
					WHEN TRUNC(TSP.TSTRP_TGL_AKHIR) BETWEEN TRUNC(SYSDATE)
							AND ADD_MONTHS(SYSDATE, 3)
						THEN 'Akan Berakhir'
					WHEN TRUNC(TSP.TSTRP_TGL_AKHIR) < TRUNC(SYSDATE)
						THEN 'Berakhir'
					WHEN TSP.TSTRP_ID IS NULL
						THEN 'Belum input'
					ELSE 'Masih Berlaku'
					END AS \"statusAktif\"
				,FLOOR(TRUNC(TSP.TSTRP_TGL_AKHIR) - TRUNC(SYSDATE)) AS \"sisaMasaAktif\"
				,MP.MPG_TMP_LAHIR \"tempatLahir\"
				,TO_CHAR(MP.MPG_TGL_LAHIR, 'DD-MM-YYYY') \"tanggalLahir\"
				,FLOOR((SYSDATE - MP.MPG_TGL_LAHIR) / 365) AS \"umur\"
				,MP.REF_AGAMA_RAG_KODE \"kodeAgama\"
				,MP.MPG_HP \"noHp\"
				,MP.MPG_NO_TELP \"noTelp\"
				,CASE 
					WHEN MP.MST_SMF_MSMF_KODE IS NOT NULL THEN RS.RPPS_NAMA 
					ELSE TK.RJKTK_NAMA
				END AS \"spesialis\",
				TSP.TSTRP_NOSK AS \"no_str_sip\"
			FROM 
			$tbl_select
			LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MP.MST_SMF_MSMF_KODE
			LEFT JOIN REF_SPESIALIS RS ON RS.RPPS_KODE = TSP.REF_SPESIALIS_RPPS_KODE
			LEFT JOIN (
				SELECT SUB_TK.*
						,RJK.*
						,ROW_NUMBER() OVER (PARTITION BY SUB_TK.MST_PEG_MPG_KODE ORDER BY SUB_TK.TKTK_TGL_AWAL DESC) RN
				FROM TRANS_KETENAGAKERJAAN SUB_TK
				LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = SUB_TK.REF_JNS_TNGKRJ_RJKTK_KODE
				--WHERE TRUNC(SYSDATE) BETWEEN TRUNC(SUB_TK.TKTK_TGL_AWAL) AND TRUNC(NVL(SUB_TK.TKTK_TGL_AKHIR, SYSDATE))
					--AND SUB_TK.TKTK_ISAKTIF = '1'
			) TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.RN = 1	    
			$where    
			ORDER BY \"sisaMasaAktif\" ASC
			");
		
		return $query;
	}

	function dbGetDataMasaAktifSip($params) {
		$where = "";
		$addWhere = array();
		$kolomSpesialis = 'RS.RPPS_NAMA AS "spesialis"';
		$smf = 'MS.MSMF_NAMA AS "smf"';

		if (!empty($params['pilihanIjinSSK'])) {
			$pilihanIjinSSK = $params['pilihanIjinSSK'];
			if($pilihanIjinSSK == 'perawat'){
				$addWhere[] = "RJK.RJKTK_TIPE = '3'";
				$kolomSpesialis = 'RJK.RJKTK_NAMA AS "spesialis"';
				$smf = '\'-\' AS "smf"';
			}
			elseif($pilihanIjinSSK == 'dokter'){
				$addWhere[] = "RJK.RJKTK_TIPE = '1'";
			}
			elseif($pilihanIjinSSK == 'nakes_lain'){
				$addWhere[] = "RJK.RJKTK_TIPE = '4'";
				$kolomSpesialis = 'RJK.RJKTK_NAMA AS "spesialis"';
				$smf = '\'-\' AS "smf"';
			}
		}

		if(!empty($params['detailJenisNaker'])) {
			$detailJenisNaker = $params['detailJenisNaker'];
			$addWhere[] = "RJKTK_KODE = '{$detailJenisNaker}'";
		}

		if (!empty($params['kodeSmf'])) {
			$kodeSmf = $params['kodeSmf'];
			$addWhere[] = "MS.MSMF_KODE = '$kodeSmf'";
		}
		if (!empty($params['kodePegawai'])) {
			$kodePegawai = $params['kodePegawai'];
			$addWhere[] = "MP.MPG_KODE = '$kodePegawai'";
		}
		$jenisJoinMpTsd = 'INNER';
		if (!empty($params['periodeFilter'])) {
			$periodeFilter = $params['periodeFilter'];
			if($periodeFilter == 'beluminput'){
				$jenisJoinMpTsd = 'LEFT';
				$addWhere[] = "TSD.TSD_ID IS NULL
				AND MP.MPG_TIPE_PEGAWAI = '1'";
			}
			else{
				$addWhere[] = "((TRUNC(TSD.TSD_TGL_AKHIR) BETWEEN TRUNC(SYSDATE) AND ADD_MONTHS(TRUNC(SYSDATE), $periodeFilter)) OR (TRUNC(TSD.TSD_TGL_AKHIR) < TRUNC(SYSDATE)))";
			}			
		}
		if (!empty($params['tglAwal']) && !empty($params['tglAkhir'])) {
			$tglAwal = $params['tglAwal'];
			$tglAkhir = $params['tglAkhir'];
			$addWhere[] = "(TRUNC(TSD.TSD_TGL_AKHIR) BETWEEN TO_DATE('$tglAwal','DD-MM-YYYY') AND TO_DATE('$tglAkhir','DD-MM-YYYY'))";
		}
		
		if(!empty($addWhere)) {
		    $where = "WHERE " . implode("AND ", $addWhere);
		}

		if($where == ''){
			$where = "WHERE MP.MPG_ISAKTIF = '1' AND MP.MPG_IS_MENINGGAL = '0' AND TK.TKTK_ISAKTIF = '1'";
		}
		else{
			$where .= " AND MP.MPG_ISAKTIF = '1' AND MP.MPG_IS_MENINGGAL = '0' AND TK.TKTK_ISAKTIF = '1'";
		}

		$query = $this->db->query('
			SELECT 
				TSD.TSD_ID "idTransSipDokter",
				MP.MPG_KODE "kodePegawai",
				TK.REF_JNS_TNGKRJ_RJKTK_KODE "jenisKetenagakerjaan",
				MP.MPG_NIP "nip",
				NVL(MP.MPG_GELAR_DEPAN || \' \', \'\') || INITCAP(MP.MPG_NAMA) || \' \' || MP.MPG_GELAR_BELAKANG AS "nama",
				CASE WHEN MP.MPG_JK = \'0\' OR lower(MP.MPG_JK) = \'p\' THEN \'P\' ELSE \'L\' END "jenisKelamin",
				'.$kolomSpesialis.',
				RS.RPPS_KODE AS "spesialis_kode",
				'.$smf.',
				MS.MSMF_KODE,
				TO_CHAR(TSD.TSD_TGL_AWAL, \'DD-MM-YYYY\') "tglAwal",
				TO_CHAR(TSD.TSD_TGL_AKHIR, \'DD-MM-YYYY\') "tglAkhir",
				CASE 
					WHEN TSD.TSD_TGL_AKHIR BETWEEN SYSDATE AND ADD_MONTHS(SYSDATE, 3) THEN \'Akan Berakhir\' 
					WHEN TSD.TSD_TGL_AKHIR <= SYSDATE THEN \'Berakhir\'
					WHEN TSD.TSD_ID IS NULL THEN \'Belum Input\'
					ELSE \'Masih Berlaku\'
				END AS "statusAktif",
				FLOOR(TRUNC(TSD.TSD_TGL_AKHIR) - TRUNC(SYSDATE)) AS "sisaMasaAktif",
				TSD.RN,
				\'-\' "pangkat",
				RGPG_NAMA "golongan",
				MP.MPG_TMP_LAHIR "tempatLahir",
				TO_CHAR(MP.MPG_TGL_LAHIR, \'DD-MM-YYYY\') "tanggalLahir",
				FLOOR((SYSDATE - MP.MPG_TGL_LAHIR)/365) AS "umur",
				MP.REF_AGAMA_RAG_KODE "kodeAgama",
				MP.MPG_HP "noHp",
				MP.MPG_NO_TELP "noTelp",
				TSD.TSD_FILE AS "file",
				TSD.TSD_NOSK AS "no_str_sip"
			FROM MST_PEGAWAI MP 
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY TK.MST_PEG_MPG_KODE ORDER BY TK.TKTK_TGL_AWAL DESC) RN
					,TK.* 
				FROM TRANS_KETENAGAKERJAAN TK
				WHERE TK.TKTK_TGL_AWAL IS NOT NULL
			) TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.RN = 1
			LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
			'.$jenisJoinMpTsd.' JOIN
			(
				SELECT 
					A.TSD_ID, A.MST_PEGAWAI_MPG_KODE, A.TSD_TGL_AWAL, A.TSD_TGL_AKHIR, A.MST_SMF_MSMF_KODE, A.REF_SPESIALIS_RPPS_KODE
					,A.TSD_FILE, A.TSD_NOSK
					,ROW_NUMBER() OVER (PARTITION BY A.MST_PEGAWAI_MPG_KODE ORDER BY A.TSD_TGL_AKHIR DESC) AS RN
				FROM TRANS_SIP_DOKTER A 
				WHERE   A.TSD_IS_AKTIF = \'1\'
			) TSD ON MP.MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE AND TSD.RN = \'1\'
			LEFT JOIN (
					SELECT  SUB_TGP.*,
						SUB_RGP.RGPG_KODE, 
						SUB_RGP.RGPG_NAMA, 
						SUB_RGP.RGPG_LASTUPDATE, 
						SUB_RGP.RGPG_USERUPDATE, 
						SUB_RGP.RGPG_PARENT, 
						SUB_RGP.RGPG_LEVEL, 
						SUB_RGP.RGPG_ISAKTIF, 
						SUB_RGP.RGPG_KODE_LAIN, 
						SUB_RGP.RGPG_KEPANGKATAN, 
						SUB_RGP.RGPG_NO_URUT
						, ROW_NUMBER() OVER (PARTITION BY MST_PEGAWAI_MPG_KODE ORDER BY TGP_ID DESC) SUB_RN
					FROM TRANS_GOLONGAN_PEGAWAI SUB_TGP
					JOIN REF_GOLONGAN_PEGAWAI SUB_RGP ON REF_GOLONGAN_PEGAWAI_RGPG_KODE = RGPG_KODE
			) TGP ON TGP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND SUB_RN = \'1\'
			LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = TSD.MST_SMF_MSMF_KODE
			LEFT JOIN REF_SPESIALIS RS ON RS.RPPS_KODE = TSD.REF_SPESIALIS_RPPS_KODE
			' . $where . '
			ORDER BY "sisaMasaAktif" ASC
			');

		return $query;
	}

	function dbGetJenisNaker($params = array()) {
		$criteria = array();
		if(!empty($params['arr_kelompok_ppa'])) {
			if(!is_array($params['arr_kelompok_ppa'])) {
				$params['arr_kelompok_ppa'] = array($params['arr_kelompok_ppa']);
			}

			$criteria[] = "RJK.REF_KEL_PPA_RKPPA_KODE IN ('" . implode("','", $params['arr_kelompok_ppa']) . "')";
		}

		if(!empty($params['arr_exclude_kelompok_ppa'])) {
			if(!is_array($params['arr_exclude_kelompok_ppa'])) {
				$params['arr_exclude_kelompok_ppa'] = array($params['arr_exclude_kelompok_ppa']);
			}

			$criteria[] = "RJK.REF_KEL_PPA_RKPPA_KODE NOT IN ('" . implode("','", $params['arr_exclude_kelompok_ppa']) . "')";
		}

		if(!empty($params['tipe_naker'])) {
			if(!is_array($params['tipe_naker'])) {
				$params['tipe_naker'] = array($params['tipe_naker']);
			}

			$criteria[] = "RJK.RJKTK_TIPE IN ('" . implode("','", $params['tipe_naker']) . "')";
		}

		$where = "";
		if(!empty($criteria)) {
			$where = "WHERE RJKTK_ISAKTIF = '1' AND " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
			SELECT RJKTK_KODE AS \"id\"
				,RJKTK_NAMA AS \"text\"
			FROM REF_JENIS_KETENAGAKERJAAN RJK
			{$where}
			ORDER BY LOWER(RJKTK_NAMA)
		");

		$data = array(
			array('id' => '', 'text' => '--Semua--')
		);
		if($query->num_rows() > 0) {
			$data = array_merge($data, $query->result_array());
		}

		return $data;
	}

}
/* 
 * End of file Laporan_info_masa_berlaku_str_dokter_model.php 
 * Location: /application/modules/sdm/models/
 */ 
