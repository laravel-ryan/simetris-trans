<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Monitoring_berkas_verif_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('sdm', true);
	}

	public function loadDataSipSik($param = array()) {
		$tipeNakes = '';
		if (!empty($param['tipeNakes'])) {
			$tipeNakes = $param['tipeNakes'];
		}
		$kodeTipeNakes = '';
		if (!empty($param['tipeNakes']) AND $param['tipeNakes'] == 'dokter') {
			$kodeTipeNakes = '1';
		} else if (!empty($param['tipeNakes']) AND $param['tipeNakes'] == 'perawat') {
			$kodeTipeNakes = '3';
		} else if (!empty($param['tipeNakes']) AND $param['tipeNakes'] == 'nakesLain') {
			$kodeTipeNakes = '4';
		}

		$where = "";
		if ($kodeTipeNakes != '') {
			$where = "AND RJK.RJKTK_TIPE = '" . $kodeTipeNakes . "'";
		}

		$select = "
			TSD.TSD_ID \"idTransSipDokter\",
			MP.MPG_KODE \"kodePegawai\",
			TK.REF_JNS_TNGKRJ_RJKTK_KODE \"jenisKetenagakerjaan\",
			MP.MPG_NIP \"nip\",
			CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ') THEN MP.MPG_GELAR_DEPAN END ||
				CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ') THEN ' ' END ||
				INITCAP(MP.MPG_NAMA) ||
				CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' ||
				MP.MPG_GELAR_BELAKANG ELSE '' END AS \"namaLengkap\",
			CASE WHEN RJK.RJKTK_TIPE = 1 THEN RS.RPPS_KODE
				WHEN RJK.RJKTK_TIPE = 3 THEN RJK.RJKTK_KODE
				WHEN RJK.RJKTK_KODE = 4 THEN RJK.RJKTK_KODE
				END AS \"spesialis\",
			CASE WHEN RJK.RJKTK_TIPE = 1 THEN RS.RPPS_NAMA
				WHEN RJK.RJKTK_TIPE = 3 THEN RJK.RJKTK_NAMA
				WHEN RJK.RJKTK_KODE = 4 THEN RJK.RJKTK_NAMA
				END AS \"spesialisText\",			
			CASE WHEN RJK.RJKTK_TIPE = 1 THEN MS.MSMF_KODE
				WHEN RJK.RJKTK_TIPE = 3 THEN '-'
				WHEN RJK.RJKTK_KODE = 4 THEN '-'
				END AS \"smf\",
			CASE WHEN RJK.RJKTK_TIPE = 1 THEN MS.MSMF_NAMA
				WHEN RJK.RJKTK_TIPE = 3 THEN '-'
				WHEN RJK.RJKTK_KODE = 4 THEN '-'
				END AS \"smfText\",
			TO_CHAR(TSD.TSD_TGL_AWAL, 'DD-MM-YYYY') \"tglAwal\",
			TO_CHAR(TSD.TSD_TGL_AKHIR, 'DD-MM-YYYY') \"tglAkhir\",
			CASE WHEN TSD.TSD_ISVERIF_DATA_SDM = '1' THEN 'true'
				ELSE 'false' END \"isVerif\"
		";
		if (!empty($param['count']) && $param['count'] == '1') {
			$select = "count(*) as JUMLAH";
		}

		$query = $this->db->query("
			SELECT
				$select
			FROM MST_PEGAWAI MP 
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY TKsub.MST_PEG_MPG_KODE ORDER BY TKsub.TKTK_TGL_AWAL DESC) RN,
					TKsub.* 
				FROM TRANS_KETENAGAKERJAAN TKsub
				WHERE TKsub.TKTK_TGL_AWAL IS NOT NULL
				) TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.RN = 1
			LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
			INNER JOIN (
				SELECT 
					TSDsub.TSD_ID,
					TSDsub.MST_PEGAWAI_MPG_KODE,
					TSDsub.TSD_TGL_AWAL,
					TSDsub.TSD_TGL_AKHIR,
					TSDsub.MST_SMF_MSMF_KODE,
					TSDsub.REF_SPESIALIS_RPPS_KODE,
					TSDsub.TSD_ISVERIF_DATA_SDM,
					ROW_NUMBER() OVER (PARTITION BY TSDsub.MST_PEGAWAI_MPG_KODE ORDER BY TSDsub.TSD_TGL_AKHIR DESC) AS RN
				FROM TRANS_SIP_DOKTER TSDsub 
				WHERE TSDsub.TSD_IS_AKTIF = '1'
				) TSD ON MP.MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE AND TSD.RN = '1'
			LEFT JOIN (
				SELECT 
					TGPsub.*,
					RGPsub.RGPG_KODE, 
					RGPsub.RGPG_NAMA, 
					RGPsub.RGPG_LASTUPDATE, 
					RGPsub.RGPG_USERUPDATE, 
					RGPsub.RGPG_PARENT, 
					RGPsub.RGPG_LEVEL, 
					RGPsub.RGPG_ISAKTIF, 
					RGPsub.RGPG_KODE_LAIN, 
					RGPsub.RGPG_KEPANGKATAN, 
					RGPsub.RGPG_NO_URUT,
					ROW_NUMBER() OVER (PARTITION BY TGPsub.MST_PEGAWAI_MPG_KODE ORDER BY TGPsub.TGP_ID DESC) RN
				FROM TRANS_GOLONGAN_PEGAWAI TGPsub
				JOIN REF_GOLONGAN_PEGAWAI RGPsub ON RGPsub.RGPG_KODE = TGPsub.REF_GOLONGAN_PEGAWAI_RGPG_KODE
				) TGP ON TGP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TGP.RN = '1'
			LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = TSD.MST_SMF_MSMF_KODE
			LEFT JOIN REF_SPESIALIS RS ON RS.RPPS_KODE = TSD.REF_SPESIALIS_RPPS_KODE
			WHERE MP.MPG_ISAKTIF = '1' AND MP.MPG_IS_MENINGGAL = '0' AND TK.TKTK_ISAKTIF = '1'
			AND nvl(TSD.TSD_ISVERIF_DATA_SDM, '0') = '0'
			$where
		");
		return $query;
	}

	public function loadDataStr($param = array()) {
		$tipeNakes = '';
		if (!empty($param['tipeNakes'])) {
			$tipeNakes = $param['tipeNakes'];
		}
		$kodeTipeNakes = '';
		if ($tipeNakes == 'dokter') {
			$kodeTipeNakes = '1';
		} else if ($tipeNakes == 'perawat') {
			$kodeTipeNakes = '3';
		} else if ($tipeNakes == 'nakesLain') {
			$kodeTipeNakes = '4';
		}

		$where = "";
		if ($kodeTipeNakes != '') {
			$where = "AND TK.RJKTK_TIPE = '" . $kodeTipeNakes . "'";
		}

		$select = "
			TSP.TSTRP_ID \"idStr\",
			MP.MPG_KODE \"kodePegawai\",
			MP.MPG_NIP \"nip\",
			CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ') THEN MP.MPG_GELAR_DEPAN END ||
				CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ') THEN ' ' END ||
				INITCAP(MP.MPG_NAMA) ||
				CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' ||
				MP.MPG_GELAR_BELAKANG ELSE '' END AS \"namaLengkap\",
			CASE WHEN MP.MST_SMF_MSMF_KODE IS NOT NULL THEN RS.RPPS_NAMA 
				ELSE TK.RJKTK_NAMA END AS \"profesiSpesialis\",
			NVL(MS.MSMF_NAMA, '-') AS \"ksm\",
			TO_CHAR(TSP.TSTRP_TGL_AWAL, 'DD-MM-YYYY') \"tglAwal\",
			TO_CHAR(TSP.TSTRP_TGL_AKHIR, 'DD-MM-YYYY') \"tglAkhir\",
			CASE WHEN TSP.TSTRP_ISVERIF_DATA_SDM = '1' THEN 'true'
				ELSE 'false' END \"isVerif\"
		";
		if (!empty($param['count']) && $param['count'] == '1') {
			$select = "count(*) as JUMLAH";
		}

		$query = $this->db->query("
			SELECT 
				$select
			FROM (
				SELECT
					row_number() over (PARTITION BY TSPsub.MST_PEGAWAI_MPG_KODE ORDER BY TSPsub.TSTRP_TGL_AWAL DESC) RN,
					TSPsub.*
				FROM TRANS_STR_PEGAWAI TSPsub
				WHERE TSPsub.TSTRP_IS_AKTIF = 	'1') TSP
			JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TSP.MST_PEGAWAI_MPG_KODE AND TSP.RN = 1
			LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MP.MST_SMF_MSMF_KODE
			LEFT JOIN REF_SPESIALIS RS ON RS.RPPS_KODE = TSP.REF_SPESIALIS_RPPS_KODE
			LEFT JOIN (
				SELECT
					SUB_TK.*,
					RJK.*,
					ROW_NUMBER() OVER (PARTITION BY SUB_TK.MST_PEG_MPG_KODE ORDER BY SUB_TK.TKTK_TGL_AWAL DESC) RN
				FROM TRANS_KETENAGAKERJAAN SUB_TK
				LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = SUB_TK.REF_JNS_TNGKRJ_RJKTK_KODE
				) TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.RN = 1	 
			WHERE nvl(TSP.TSTRP_ISVERIF_DATA_SDM, '0') = '0'
			$where
			ORDER BY TK.RJKTK_TIPE ASC
		");
		return $query;
	}

	public function loadDataPendidikan($param = array()) {
		$rpeKode = '1';
		if ($param['rpeKode'] != '') {
			$rpeKode = $param['rpeKode'];
			$where = "AND RPE.RPE_KODE = '". $rpeKode. "'";
		}

		$select = "
			TPENPEG.TPENPEG_ID \"id\", 
			TPENPEG.TPENPEG_IS_PEGAWAI \"isPegawai\",
			MPG.MPG_NIP \"nip\",
			CASE WHEN TPENPEG.TPENPEG_IS_PEGAWAI = '0' THEN MKP.MKP_NAMA
				ELSE MPG.MPG_NAMA END \"nama\",
			RPE.RPE_KODE \"jenjangPendidikan\",
			RPE.RPE_TINGKAT \"rpeTingkat\",
			RPE.RPE_NAMA \"jenjangPendidikanText\",
			CASE WHEN RPE.RPE_TINGKAT < '4' THEN TPENPEG.TPENPEG_NAMA_SEKOLAH
				ELSE TPENPEG.MST_PERGURUAN_TINGGI_MPTI_KODE END \"tempatPendidikan\",
			TPENPEG.TPENPEG_NAMA_SEKOLAH \"tempatPendidikanText\",
			TPENPEG.MST_PROG_STUDI_MPS_KODE \"mpsKode\",
			TPENPEG.REF_KAT_PEND_RKP_KODE \"kategoriPendidikan\",
			MPS.MPS_NAMA \"mpsNama\",
			TPENPEG.TPENPEG_IS_LULUS \"isLulus\",
			CASE WHEN TPENPEG.TPENPEG_IS_LULUS= '0' THEN 'BELUM'
				ELSE 'LULUS' END \"isLulusText\",
			TO_CHAR(TPENPEG.TPENPEG_SELESAI, 'DD-MM-YYYY') \"tglSelesai\",
			TPENPEG.TPENPEG_NO_IJAZAH \"noIjazah\",
			TO_CHAR(TPENPEG.TPENPEG_TGL_IJAZAH, 'DD-MM-YYYY') \"tglIjazah\",
			CASE WHEN TPENPEG.TPENPEG_ISVERIF_DATA_SDM = '1' THEN 'true'
				ELSE 'false' END \"isVerif\"
		";
		if (!empty($param['count']) && $param['count'] == '1') {
			$select = "count(*) as JUMLAH";
		}

		$query = $this->db->query("
			SELECT
				$select
			FROM TRANS_PENDIDIKAN_PEGAWAI TPENPEG 
			LEFT JOIN MST_KELUARGA_PEGAWAI MKP ON MKP.MKP_KODE = TPENPEG.MST_KLG_PEG_MKP_KODE 
			LEFT JOIN MST_PERGURUAN_TINGGI MPTI ON MPTI.MPTI_KODE = TPENPEG.MST_PERGURUAN_TINGGI_MPTI_KODE 
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPENPEG.MST_PEGAWAI_MPG_KODE
			LEFT JOIN REF_PENDIDIKAN RPE ON RPE.RPE_KODE = TPENPEG.REF_PENDIDIKAN_RPE_KODE
			LEFT JOIN MST_PROGRAM_STUDI MPS ON MPS.MPS_KODE = TPENPEG.MST_PROG_STUDI_MPS_KODE
			WHERE nvl(TPENPEG.TPENPEG_ISVERIF_DATA_SDM, '0') = '0'
			$where
			ORDER BY RPE.RPE_NOURUT ASC, TPENPEG.TPENPEG_SELESAI ASC, TPENPEG.TPENPEG_TGL_IJAZAH ASC
		");
		return $query;
	}

	public function loadJenjangPendidikan() {
		$query = $this->db->query("
			SELECT
				RP.RPE_KODE \"rpeKode\",
				RP.RPE_NAMA \"rpeText\",
				RP.RPE_TINGKAT \"rpeTingkat\"
			FROM REF_PENDIDIKAN RP
			WHERE RP.RPE_ISAKTIF = '1'
			ORDER BY RPE_NOURUT ASC
		");
		return $query;
	}
}

/*
 * Patrick
 * End of file monitoring_berkas_verif_model.php
 * Location: /application/modules/sdm/models/
 */