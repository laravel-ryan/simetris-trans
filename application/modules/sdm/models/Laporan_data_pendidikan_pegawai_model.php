<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_data_pendidikan_pegawai_model extends MY_Model {

    public function __construct() {
		parent::__construct();

		$this->db = $this->load->database('sdm', true);
    }

    public function dbGetDataLaporan($params = array()) {
		$pegawai = !empty($params['pegawai']) ? $params['pegawai'] : '';
		$statusPegawai = !empty($params['statusPegawai']) ? $params['statusPegawai'] : '';
		$periode = $params['periode'];
		$jenisCuti = $params['jenisCuti'];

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

		if (!empty($params['refPendidikan'])) {
			$refPendidikan = $params['refPendidikan'];
			$criteria[] = "RPE.RPE_KODE = '{$refPendidikan}'";
		}

		$addWhere = "";
		if (!empty($criteria)) {
			$addWhere .= "AND " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
			SELECT TPENPEG.TPENPEG_ID AS TR_ID,
				TPENPEG.TPENPEG_IS_PEGAWAI AS IS_PEGAWAI,
				TPENPEG.TPENPEG_IS_LULUS AS IS_LULUS,
				(
					CASE 
						WHEN TPENPEG.TPENPEG_IS_PEGAWAI = '0' THEN MKP.MKP_NAMA 
					ELSE MPG.MPG_NAMA
				END) AS NAMA,
				MPG.MPG_NIP AS NIP,
				TPENPEG.TPENPEG_NAMA_SEKOLAH AS TEMPAT_PENDIDIKAN_VIEW,
				RPE.RPE_NAMA AS JENJANG_PENDIDIKAN_TEXT,
				RPE.RPE_KODE AS JENJANG_PENDIDIKAN,
				(
					CASE 
						WHEN RPE.RPE_TINGKAT < '4' THEN TPENPEG.TPENPEG_NAMA_SEKOLAH
					ELSE TPENPEG.MST_PERGURUAN_TINGGI_MPTI_KODE 
				END) AS TEMPAT_PENDIDIKAN,
				RPE.RPE_TINGKAT AS HIDDEN_RPE_TINGKAT,
				TPENPEG.TPENPEG_NO_IJAZAH AS NO_IJAZAH,
				(
					CASE 
						WHEN TPENPEG.TPENPEG_IS_LULUS= '0' THEN 'BELUM' 
						ELSE 'LULUS'
				END) AS STATUS_LULUS,
				TPENPEG.TPENPEG_FILE AS FILE_IJAZAH,
				TPENPEG.TPENPEG_FILE_VERIF AS FILE_VERIF,
				TPENPEG.MST_PROG_STUDI_MPS_KODE AS MPS_KODE,
				TPENPEG.REF_KAT_PEND_RKP_KODE AS KATEGORI_PENDIDIKAN,
				MPS.MPS_NAMA AS MPS_NAMA,
				TPENPEG.TPENPEG_FILE_SURAT_TUGAS_IBEL AS FILE_STATUS_BELAJAR_RIWPEN,
				TPENPEG.TPENPEG_STATUS_PENDIDIKAN AS STATUS_IJIN_BELAJAR,
				TPENPEG.TPENPEG_FILE_GELAR AS FILE_PENDIDIKAN_UPLOADGELAR,
				(
					CASE
						WHEN TPENPEG.TPENPEG_STATUS_PENDIDIKAN= '1' THEN 'Ijin Belajar' 
						WHEN TPENPEG.TPENPEG_STATUS_PENDIDIKAN= '2' THEN 'Tugas Belajar' 
						ELSE 'Lainnya' 
				END) AS STATUS_IJIN_BELAJAR_TEXT
			FROM TRANS_PENDIDIKAN_PEGAWAI TPENPEG 
			LEFT JOIN MST_KELUARGA_PEGAWAI MKP ON MKP.MKP_KODE = TPENPEG.MST_KLG_PEG_MKP_KODE 
			LEFT JOIN MST_PERGURUAN_TINGGI MPTI ON MPTI.MPTI_KODE = TPENPEG.MST_PERGURUAN_TINGGI_MPTI_KODE 
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPENPEG.MST_PEGAWAI_MPG_KODE
			LEFT JOIN REF_PENDIDIKAN RPE ON RPE.RPE_KODE = TPENPEG.REF_PENDIDIKAN_RPE_KODE
			LEFT JOIN MST_PROGRAM_STUDI MPS ON MPS.MPS_KODE = TPENPEG.MST_PROG_STUDI_MPS_KODE
			WHERE TPENPEG.TPENPEG_ISAKTIF = '1' 
				{$addWhere}
			ORDER BY TPENPEG.TPENPEG_SELESAI ASC, TPENPEG.TPENPEG_TGL_IJAZAH ASC
			");

		return $query;
	}

}

/* 
 * End of file trans_pengajuan_cuti_model.php
 * Location: /application/modules/sdm/models/
 */ 