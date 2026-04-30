<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_cuti_model extends MY_Model {

    public function __construct() {
		parent::__construct();
		$this->load->model(array('sdm/trans_approval_cuti_model'));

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

		if (!empty($statusPegawai)) {
			$criteria[] = "RSP.RJPG_KODE = '$statusPegawai'";
		}

		switch ($periode) {
			case 'periodeBulanTahun':
			$tahun = $params['tahun'];

			if (!empty($params['bulan'])) {
				$bulan = $params['bulan'];
				$criteria[] = "$tahun$bulan BETWEEN TO_CHAR(TUC.TUC_TGL_MULAI, 'YYYYMM') AND TO_CHAR(TUC.TUC_TGL_SELESAI, 'YYYYMM')";
			} else {
				$criteria[] = "$tahun BETWEEN TO_CHAR(TUC.TUC_TGL_MULAI, 'YYYY') AND TO_CHAR(TUC.TUC_TGL_SELESAI, 'YYYY')";
			}

			break;
			case 'periodeTanggal':
			if (!empty($params['tanggalAwal'])) {
				$tanggalAwal = $params['tanggalAwal'];
			}

			if (!empty($params['tanggalAkhir'])) {
				$tanggalAkhir = $params['tanggalAkhir'];
			}
			$criteria[] = "(TO_DATE('$tanggalAwal', 'DD-MM-YYYY') <= TUC.TUC_TGL_SELESAI AND TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') >= TUC_TGL_MULAI)";

			break;

			default:
			$criteria[] = "(TO_DATE('$tanggalAwal', 'DD-MM-YYYY') <= TUC.TUC_TGL_SELESAI AND TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') >= TUC_TGL_MULAI)";

			break;
		}

		if (!empty($jenisCuti)) {
			$criteria[] = "RSA.RSA_KODE = '$jenisCuti'";
		}

		if(isset($params['statusVerifPj'])) {
			$statusVerifPj = $params['statusVerifPj'];
			if($statusVerifPj == '1') {
				$criteria[] = "TUC.TUC_IS_VERIF_PJ = '1'";
			} else if($statusVerifPj == '0') {
				$criteria[] = "TUC.TUC_IS_VERIF_PJ = '0'";
			}
		}

		if (isset($params['statusDisetujui'])) {

			$statusDisetujui = $params['statusDisetujui'];
			if($statusDisetujui == '1') {
				$criteria[] = "TUC.TUC_STATUS_VERIF = '1'";
			} else if($statusDisetujui == '0') {
				$criteria[] = "TUC.TUC_STATUS_VERIF = '0'";
			}
		}

		$addWhere = "";
		if (!empty($criteria)) {
			$addWhere .= "AND " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
			SELECT TUC.TUC_ID TR_ID_CUTI
				,MU.MSU_NAMA AS SATUAN_KERJA
				,MP.MPG_NAMA AS NAMA
				,MP.MPG_NIP AS NIP
				,MP.MPG_KODE AS KODE_PEGAWAI
				,MP.MPG_HANDKEY AS HANDKEY
				,RSP.RJPG_NAMA AS STATUS_PEGAWAI
				,TO_CHAR(TUC.TUC_TGL_PENGAJUAN, 'DD-MM-YYYY') AS TANGGAL_PENGAJUAN
				,TO_CHAR(TUC.TUC_TGL_MULAI, 'DD-MM-YYYY') AS TANGGAL_MULAI
				,TO_CHAR(TUC.TUC_TGL_SELESAI, 'DD-MM-YYYY') AS TANGGAL_SELESAI
				,TUC.TUC_TGL_MULAI AS TANGGAL_MULAI_SORT
				,TUC.TUC_TGL_SELESAI AS TANGGAL_SELESAI_SORT
				,COUNT(NVL(DTUC.DTUC_ID, 0)) AS LAMA_CUTI
				,RSA.RSA_KODE AS KODE_CUTI
				,RSA.RSA_NAMA AS NAMA_CUTI
				,CASE WHEN TUC.TUC_STATUS_VERIF = '1' THEN 'Disetujui' ELSE 'Belum Disetujui' END AS NAMA_STATUS_VERIF
			FROM TRANS_USULAN_CUTI TUC
			LEFT JOIN DET_TRANS_USULAN_CUTI DTUC ON DTUC.TUC_ID = TUC.TUC_ID AND DTUC.DTUC_IS_BATAL = '0'
			JOIN REF_STATUS_ABSEN RSA ON RSA.RSA_KODE = TUC.REF_STATUS_ABSEN_RSA_KODE
			JOIN (
				SELECT SUB_TUC.*
					,ROW_NUMBER() OVER (PARTITION BY SUB_TUC.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUC.TUP_ID DESC) RN 
				FROM TRANS_UNIT_PEGAWAI SUB_TUC
				/*WHERE SUB_TUC.TUP_ISAKTIF = '1'*/
			) TUP ON TUP.MST_PEGAWAI_MPG_KODE = TUC.MST_PEGAWAI_MPG_KODE AND RN = 1
			JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
			JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TUC.MST_PEGAWAI_MPG_KODE
			LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
			WHERE TUC.TUC_IS_BATAL = '0'
				$addWhere
			GROUP BY TUC.TUC_ID
				,MU.MSU_NAMA
				,MP.MPG_NAMA 
				,MP.MPG_NIP
				,MP.MPG_KODE
				,MP.MPG_HANDKEY 
				,RSP.RJPG_NAMA
				,TUC.TUC_TGL_PENGAJUAN
				,TUC.TUC_TGL_MULAI 
				,TUC.TUC_TGL_SELESAI
				,RSA.RSA_KODE
				,RSA.RSA_NAMA
				,TUC.TUC_STATUS_VERIF
			ORDER BY MU.MSU_NAMA
				,MP.MPG_NAMA
				,TUC.TUC_TGL_MULAI
				,RSA.RSA_NAMA
			");

		return $query;
	}

}

/* 
 * End of file trans_pengajuan_cuti_model.php
 * Location: /application/modules/sdm/models/
 */ 