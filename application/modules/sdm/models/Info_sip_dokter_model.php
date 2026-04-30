<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Info_sip_dokter_model extends MY_Model {

	public function __construct() {
		parent::__construct();

		$this->db = $this->load->database('sdm', true);
	}

	function getDataLaporan($params) {
		$where = "";
		$addWhere = array();
		$kolomSpesialis = 'RS.RPPS_NAMA AS "spesialis"';
		$smf = 'MS.MSMF_NAMA AS "smf"';

		$addWhere[] = "MP.MPG_ISAKTIF = '1' AND MP.MPG_IS_MENINGGAL = '0' AND TK.TKTK_ISAKTIF = '1'";
		$addWhere[] = "RJK.RJKTK_TIPE = '1'"; // dokter

		if (!empty($params['kodeSmf'])) {
			$kodeSmf = $params['kodeSmf'];
			$addWhere[] = "MS.MSMF_KODE = '$kodeSmf'";
		}
		if (!empty($params['kodePegawai'])) {
			$kodePegawai = $params['kodePegawai'];
			$addWhere[] = "MP.MPG_KODE = '$kodePegawai'";
		}

		if(!empty($addWhere)) {
		    $where = "WHERE " . implode("AND ", $addWhere);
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
				TO_CHAR(TSD.TSD_TGLSK, \'DD-MM-YYYY\') "tglSk",
				TSD.TSD_NOSK "noSip",
				TSD.RN,
				TGP.RGPG_NAMA "golongan"
			FROM MST_PEGAWAI MP 
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY TK.MST_PEG_MPG_KODE ORDER BY TK.TKTK_TGL_AWAL DESC) RN
					,TK.* 
				FROM TRANS_KETENAGAKERJAAN TK
				WHERE TK.TKTK_TGL_AWAL IS NOT NULL
			) TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.RN = 1
			LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
			INNER JOIN
			(
				SELECT A.TSD_ID
					,A.MST_PEGAWAI_MPG_KODE
					,A.TSD_TGL_AWAL
					,A.TSD_TGL_AKHIR
					,A.MST_SMF_MSMF_KODE
					,A.REF_SPESIALIS_RPPS_KODE
					,A.TSD_TGLSK
					,A.TSD_NOSK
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
						SUB_RGP.RGPG_NO_URUT,
						ROW_NUMBER() OVER (PARTITION BY MST_PEGAWAI_MPG_KODE ORDER BY TGP_ID DESC) SUB_RN
					FROM TRANS_GOLONGAN_PEGAWAI SUB_TGP
					JOIN REF_GOLONGAN_PEGAWAI SUB_RGP ON REF_GOLONGAN_PEGAWAI_RGPG_KODE = RGPG_KODE
			) TGP ON TGP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND SUB_RN = \'1\'
			LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = TSD.MST_SMF_MSMF_KODE
			LEFT JOIN REF_SPESIALIS RS ON RS.RPPS_KODE = TSD.REF_SPESIALIS_RPPS_KODE
			' . $where . '
			ORDER BY MP.MPG_NAMA ASC
			');

		return $query;
	}

}

/* 
 * End of file laporan_masa_aktif_sip_model.php 
 * Location: /application/modules/sdm/models/mst_pegawai_model.php 
 */ 