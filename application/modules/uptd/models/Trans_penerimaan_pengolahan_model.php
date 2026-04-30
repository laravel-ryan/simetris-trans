<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_penerimaan_pengolahan_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('uptd', true);
	}

	function dbGetNamaPegByKode() {
		$query = $this->db->query("
            SELECT MP.MPG_NAMA \"namaLengkap\"
            FROM MST_PEGAWAI MP
            WHERE MP.MPG_KODE = '22251'
        ");
		$ret = $query->row()->namaLengkap;
		return $ret;
	}

	function idBaru() {
		$query = $this->db->query("
			SELECT max(TTLDU_ID) \"kode\"
			FROM TRANS_TERIMA_LABU_DARAH_UPTD
		");
		$ret = $query->row()->kode + 1;
		return $ret;
	}

	function getIdTerimaByIdKirim($params) {
		$query = $this->db->query("
			SELECT DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID \"idTerima\"
			FROM DET_TR_KIRIM_LABU_DARAH_UPTD DTKLDU
			LEFT JOIN TRANS_TERIMA_LABU_DARAH_UPTD TTLDU ON TTLDU_ID = DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID
			WHERE NVL(DTKLDU.DTKLDU_ISBATAL, 0) = 0
			AND DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID IS NOT NULL
			AND NVL(TTLDU.TTLDU_ISBATAL, 0) = 0
			AND DTKLDU_ID = '$params'
		");
		$ret = $query->row()->idTerima;
		return $ret;
	}

	function getIdKirimByBarcode($params) {
		$query = $this->db->query("
			SELECT
				DTKLDU.DTKLDU_ID \"idKirim\"
			FROM DET_TR_KIRIM_LABU_DARAH_UPTD DTKLDU
			LEFT JOIN TRANS_TERIMA_LABU_DARAH_UPTD TTLDU ON TTLDU_ID = DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID
			WHERE NVL(DTKLDU.DTKLDU_ISBATAL, 0) = 0
			AND DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID IS NOT NULL
			-- AND NVL(TTLDU.TTLDU_ISBATAL, 0) = 0
			AND DTKLDU.DTKLDU_KODE_LABU = '$params'
		");
		$ret = $query->row()->idKirim;
		return $ret;
	}

	function dbSimpan($params) {
		$response;
		$barcode = $params['barcode'];
		$idKirim = $this->getIdKirimByBarcode($barcode);
		if ($idKirim) {
			$params['idKirim'] = $idKirim;
			$idTerima = $this->getIdTerimaByIdKirim($idKirim);
			if($idTerima) {
				$params['idTerima'] = $idTerima;
				$update = $this->dbUpdate($params);
				$response['updateUpdTabelTerima'] = $update['updTabelTerima'];
				$response['updateUpdTabelKirim'] = $update['updTabelKirim'];
				$response['aksi'] = 'update';
			} else {
				$insert = $this->dbInsert($params);
				$response['insertUpdTabelTerima'] = $insert['updTabelTerima'];
				$response['insertUpdTabelKirim'] = $insert['updTabelKirim'];
				$response['aksi'] = 'simpan';
			}
		} else {
			$response['msg'] = 'Kantong tidak ditemukan';
		}
		return $response;
	}

	function dbInsert($params) {
		$idKirim = $params['idKirim'];
		$dataKirim = $this->dbLoadDetailKirimByIdKirim($idKirim)->row_array();
		$dataTerima = $this->dbLoadDetailTerimaByIdKirim($idKirim)->row_array();		

		$noDokumenTerima;
		if(!empty($dataKirim)) {
			$noDokumenTerima = $dataKirim['noDokumenKirim'];
		}
		$kodePegawai = $params['kodePetugasTerima'];
		$userInsert = $this->session->userdata('userid');
		$userUpdate = $this->session->userdata('userid');
		$kondisiTerima = $params['kondisiTerima'];
		$suhuTerima = $params['suhuTerima'];
		$jenisTerima = 1;
		$isBatal = 0;

		$qry;
		if(!empty($dataKirim) && empty($dataTerima)) 
		{
			/**
			 * Nanank 25/03/2021
			 * Mas Wendy, aku edit sedikit scriptnya. 
			 * Untuk mendapatkan ID baru di Oracle caranya pake Sequence (create sequence dulu di SqlDbx). Nama sequence untuk transaksi penerimaan labu darah adalah SC_TRANS_TERIMA_LABU_DARAH.
			 * Soalnya di oracle tidak ada Auto Increment seperti di MySql
			 * Cara pakainya pake function $this->ora_get_sequence("SC_TRANS_TERIMA_LABU_DARAH") atau kalo di SqlDbx tinggal panggil SELECT SC_TRANS_TERIMA_LABU_DARAH.NEXTVAL FROM DUAL;;
			 */

			//$id = $this->idBaru();
			$id = $this->ora_get_sequence("SC_TRANS_TERIMA_LABU_DARAH");

			//Nanank 26/03/2021
			//NO DOKUMEN TERIMA harusnya generate code  tanggal hari ini + jml record + 1
			$noDokumenTerima = $this->generateKodePenerimaanLabuDarah();

			$this->db->set('ttldu_id', $id);
			$this->db->set('ttldu_no_dokumen_terima', $noDokumenTerima);
			$this->db->set('ttldu_tgl_dokumen_terima', "SYSDATE", FALSE);
			$this->db->set('ttldu_jenis_terima', $jenisTerima);
			$this->db->set('mst_pegawai_mpg_kode_terima', $kodePegawai);
			$this->db->set('ttldu_isbatal', $isBatal);
			$this->db->set('ttldu_insertdate', "SYSDATE", FALSE);
			$this->db->set('ttldu_userinsert', $userInsert);
			$this->db->set('ttldu_lastupdate', "SYSDATE", FALSE);
			$this->db->set('ttldu_userupdate', $userUpdate);
			$qry['updTabelTerima'] = $this->db->insert('trans_terima_labu_darah_uptd');
		}

		if($qry['updTabelTerima']) {
			$statusTerima = 2;
			$this->db->set('dtkldu_status_penerimaan', $statusTerima);
			$this->db->set('mst_pegawai_mpg_kode_terima', $kodePegawai);
			$this->db->set('dtkldu_tgl_terima', "SYSDATE", FALSE);
			$this->db->set('tr_trm_labu_drh_uptd_ttldu_id', $id);
			$this->db->set('dtkldu_kondisi_kemasan_terima', $kondisiTerima);
			$this->db->set('dtkldu_suhu_kemasan_terima', $suhuTerima);
			$this->db->set('dtkldu_lastupdate', "SYSDATE", FALSE);
			$this->db->set('dtkldu_userupdate', $userUpdate);
			$this->db->where('dtkldu_id', $idKirim);
			$qry['updTabelKirim'] = $this->db->update('det_tr_kirim_labu_darah_uptd');
		}
		return $qry;
	}

	function dbUpdate ($params) {
		$idTerima = $params['idTerima'];
		$idKirim = $params['idKirim'];
		$dataKirim = $this->dbLoadDetailKirimByIdKirim($idKirim)->row_array();
		$dataTerima = $this->dbLoadDetailTerimaByIdKirim($idKirim)->row_array();

		$noDokumenTerima;
		if(!empty($dataKirim)) {
			$noDokumenTerima = $dataKirim['noDokumenKirim'];
		}
		$kodePegawai = $params['kodePetugasTerima'];
		$userUpdate = $this->session->userdata('userid');
		$kondisiTerima = $params['kondisiTerima'];
		$suhuTerima = $params['suhuTerima'];
		$jenisTerima = 1;
		$isBatal = 0;

		if(!empty($dataKirim) && !empty($dataTerima)) {
			$this->db->set('ttldu_no_dokumen_terima', $noDokumenTerima);
			$this->db->set('ttldu_jenis_terima', $jenisTerima);
			$this->db->set('mst_pegawai_mpg_kode_terima', $kodePegawai);
			$this->db->set('ttldu_isbatal', $isBatal);
			$this->db->set('ttldu_lastupdate', "SYSDATE", FALSE);
			$this->db->set('ttldu_userupdate', $userUpdate);
			$this->db->where('ttldu_id', $idTerima);
			$qry['updTabelTerima'] = $this->db->update('trans_terima_labu_darah_uptd');
		}

		if($qry['updTabelTerima']) {
			$statusTerima = 2;
			$this->db->set('dtkldu_status_penerimaan', $statusTerima);
			$this->db->set('mst_pegawai_mpg_kode_terima', $kodePegawai);
			$this->db->set('dtkldu_kondisi_kemasan_terima', $kondisiTerima);
			$this->db->set('dtkldu_suhu_kemasan_terima', $suhuTerima);
			$this->db->set('dtkldu_lastupdate', "SYSDATE", FALSE);
			$this->db->set('dtkldu_userupdate', $userUpdate);
			$this->db->where('dtkldu_id', $idKirim);
			$qry['updTabelKirim'] = $this->db->update('det_tr_kirim_labu_darah_uptd');
		}
		return $qry;
	}

	function dbLoadDetailKirimBelumDiterimaByBarcode($params) {
		$query = $this->db->query("
			SELECT
				DTKLDU.DTKLDU_ID \"idKirim\",
				DTKLDU.DTKLDU_KODE_LABU \"noBarcode\",
				DTKLDU.DTKLDU_KODE_FISIK \"noKantong\",
				DTKLDU.REF_GOLDAR_RGD_KODE \"golonganDarah\",
				REF_GOLDAR.RGD_NAMA \"namaGolonganDarah\",
				DTKLDU.REF_JENIS_DARAH_RJDRH_KODE \"jenisDarah\",
				REF_JENIS_DARAH.RJDRH_NAMA \"namaJenisDarah\",
				DTKLDU.REF_JNS_KANT_UPTD_RJKU_KODE \"jenisKantong\",
				REF_JENIS_KANTONG_UPTD.RJKU_NAMA \"namaJenisKantong\",
				DTKLDU.REF_VOLUME_LABU_DRH_RVLB_KD \"volumeLabu\",
				REF_VOLUME_LABU_DARAH.RVLB_NAMA  \"namaVolumeLabu\",
				DTKLDU.DTKLDU_KONDISI_KEMASAN_TERIMA \"kondisiKemasanTerima\",
				CASE
					WHEN DTKLDU.DTKLDU_KONDISI_KEMASAN_TERIMA = '1' THEN 'Baik'
					WHEN DTKLDU.DTKLDU_KONDISI_KEMASAN_TERIMA = '2' THEN 'Rusak'
				END \"namaKondisiKemasanTerima\",
				DTKLDU.DTKLDU_SUHU_KEMASAN_TERIMA \"suhuKemasanTerima\",
				TKLDU.TKLDU_NO_DOKUMEN_KIRIM \"noDokumenKirim\"
			FROM DET_TR_KIRIM_LABU_DARAH_UPTD DTKLDU
			LEFT JOIN REF_GOLDAR ON RGD_KODE = DTKLDU.REF_GOLDAR_RGD_KODE
			LEFT JOIN REF_JENIS_DARAH ON RJDRH_KODE = DTKLDU.REF_JENIS_DARAH_RJDRH_KODE
			LEFT JOIN REF_JENIS_KANTONG_UPTD ON RJKU_KODE = DTKLDU.REF_JNS_KANT_UPTD_RJKU_KODE
			LEFT JOIN REF_VOLUME_LABU_DARAH ON RVLB_KODE = DTKLDU.REF_VOLUME_LABU_DRH_RVLB_KD
			LEFT JOIN TRANS_KIRIM_LABU_DARAH_UPTD TKLDU ON TKLDU_ID = DTKLDU.TR_KRM_LABU_DRH_UPTD_TKLDU_ID
			LEFT JOIN TRANS_TERIMA_LABU_DARAH_UPTD TTLDU ON TTLDU_ID = DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID
			WHERE NVL(DTKLDU.DTKLDU_ISBATAL, 0) = 0
			AND
				((DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID IS NOT NULL AND NVL(TTLDU.TTLDU_ISBATAL, 0) = 1)
				OR (DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID IS NULL))
			AND DTKLDU.DTKLDU_KODE_LABU = '$params'
		");
		return $query;
	}

	function dbLoadDetailKirimByIdKirim($params) {
		$query = $this->db->query("
			SELECT
				DTKLDU.DTKLDU_ID \"idKirim\",
				DTKLDU.DTKLDU_KODE_LABU \"noBarcode\",
				DTKLDU.DTKLDU_KODE_FISIK \"noKantong\",
				DTKLDU.MST_PEGAWAI_MPG_KODE_TERIMA \"kodePegawaiTerima\",
				MP.MPG_GELAR_DEPAN ||
					CASE WHEN MP.MPG_GELAR_DEPAN IS NOT NULL THEN ' ' END ||
					INITCAP(MP.MPG_NAMA) ||
					CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' ||
					MP.MPG_GELAR_BELAKANG ELSE '' END \"namaPegawaiTerima\",
				DTKLDU.DTKLDU_TGL_TERIMA \"dateTerima\",
				to_char(DTKLDU.DTKLDU_TGL_TERIMA, 'dd-mm-yyyy') \"tanggalTerima\",
				to_char(DTKLDU.DTKLDU_TGL_TERIMA, 'hh24:mi:ss') \"jamTerima\",
				DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID \"idTerima\",
				DTKLDU.REF_GOLDAR_RGD_KODE \"golonganDarah\",
				REF_GOLDAR.RGD_NAMA \"namaGolonganDarah\",
				DTKLDU.REF_JENIS_DARAH_RJDRH_KODE \"jenisDarah\",
				REF_JENIS_DARAH.RJDRH_NAMA \"namaJenisDarah\",
				DTKLDU.REF_JNS_KANT_UPTD_RJKU_KODE \"jenisKantong\",
				REF_JENIS_KANTONG_UPTD.RJKU_NAMA \"namaJenisKantong\",
				DTKLDU.REF_VOLUME_LABU_DRH_RVLB_KD \"volumeLabu\",
				REF_VOLUME_LABU_DARAH.RVLB_NAMA  \"namaVolumeLabu\",
				DTKLDU.DTKLDU_KONDISI_KEMASAN_TERIMA \"kondisiKemasanTerima\",
				DTKLDU.DTKLDU_SUHU_KEMASAN_TERIMA \"suhuKemasanTerima\",
				TKLDU.TKLDU_NO_DOKUMEN_KIRIM \"noDokumenKirim\"
			FROM DET_TR_KIRIM_LABU_DARAH_UPTD DTKLDU
			LEFT JOIN REF_GOLDAR ON RGD_KODE = DTKLDU.REF_GOLDAR_RGD_KODE
			LEFT JOIN REF_JENIS_DARAH ON RJDRH_KODE = DTKLDU.REF_JENIS_DARAH_RJDRH_KODE
			LEFT JOIN REF_JENIS_KANTONG_UPTD ON RJKU_KODE = DTKLDU.REF_JNS_KANT_UPTD_RJKU_KODE
			LEFT JOIN REF_VOLUME_LABU_DARAH ON RVLB_KODE = DTKLDU.REF_VOLUME_LABU_DRH_RVLB_KD
			LEFT JOIN TRANS_KIRIM_LABU_DARAH_UPTD TKLDU ON TKLDU_ID = DTKLDU.TR_KRM_LABU_DRH_UPTD_TKLDU_ID
			LEFT JOIN TRANS_TERIMA_LABU_DARAH_UPTD TTLDU ON TTLDU_ID = DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID
			LEFT JOIN MST_PEGAWAI MP ON MPG_KODE =  DTKLDU.MST_PEGAWAI_MPG_KODE_TERIMA
			WHERE NVL(DTKLDU.DTKLDU_ISBATAL, 0) = 0
			-- AND NVL(TTLDU.TTLDU_ISBATAL, 0) = 0
			AND DTKLDU.DTKLDU_ID = '$params'
		");
		return $query;
	}

	function dbLoadDetailTerimaByIdKirim($params) {
		$query = $this->db->query("
			SELECT
				TTLDU.TTLDU_ID \"idTerima\",
				TTLDU.TTLDU_NO_DOKUMEN_TERIMA \"noDokumenTerima\",
				TTLDU.TTLDU_TGL_DOKUMEN_TERIMA \"tanggalDokumenTerima\",
				TTLDU.TTLDU_JENIS_TERIMA \"jenisTerima\",
				TTLDU.MST_PEGAWAI_MPG_KODE_TERIMA \"kodePegawaiTerima\",
				TTLDU.TTLDU_ISBATAL \"isBatal\",
				TTLDU.TTLDU_KET_BATAL \"ketBatal\",
				TTLDU.TTLDU_BATALDATE \"dateBatal\"
			FROM TRANS_TERIMA_LABU_DARAH_UPTD TTLDU
			LEFT JOIN DET_TR_KIRIM_LABU_DARAH_UPTD DTKLDU ON TR_TRM_LABU_DRH_UPTD_TTLDU_ID = TTLDU.TTLDU_ID
			WHERE NVL(TTLDU.TTLDU_ISBATAL,0) = 0
			AND DTKLDU.DTKLDU_ID = '$params'
		");
		return $query;
	}

	function dbLoadKantongTerimaHariIni() {
		$query = $this->db->query("
			SELECT
				DTKLDU.DTKLDU_ID \"idKirim\",
				DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID \"idTerima\",
				DTKLDU.DTKLDU_KODE_LABU \"noBarcode\",
				DTKLDU.DTKLDU_KODE_FISIK \"noKantong\",
				MP.MPG_GELAR_DEPAN ||
					CASE WHEN MP.MPG_GELAR_DEPAN IS NOT NULL THEN ' ' END ||
					INITCAP(MP.MPG_NAMA) ||
					CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' ||
					MP.MPG_GELAR_BELAKANG ELSE '' END \"namaPegawaiTerima\",
				to_char(DTKLDU.DTKLDU_TGL_TERIMA, 'dd-mm-yyyy') \"tanggalTerima\",
				to_char(DTKLDU.DTKLDU_TGL_TERIMA, 'hh24:mi:ss') \"jamTerima\",
				DTKLDU.REF_GOLDAR_RGD_KODE \"golonganDarah\",
				REF_GOLDAR.RGD_NAMA \"namaGolonganDarah\",
				DTKLDU.REF_JENIS_DARAH_RJDRH_KODE \"jenisDarah\",
				REF_JENIS_DARAH.RJDRH_NAMA \"namaJenisDarah\",
				DTKLDU.REF_JNS_KANT_UPTD_RJKU_KODE \"jenisKantong\",
				REF_JENIS_KANTONG_UPTD.RJKU_NAMA \"namaJenisKantong\",
				DTKLDU.REF_VOLUME_LABU_DRH_RVLB_KD \"volumeLabu\",
				REF_VOLUME_LABU_DARAH.RVLB_NAMA  \"namaVolumeLabu\",
				DTKLDU.DTKLDU_KONDISI_KEMASAN_TERIMA \"kondisiKemasanTerima\",
				CASE
					WHEN DTKLDU.DTKLDU_KONDISI_KEMASAN_TERIMA = '1' THEN 'Baik'
					WHEN DTKLDU.DTKLDU_KONDISI_KEMASAN_TERIMA = '2' THEN 'Rusak'
				END \"namaKondisiKemasanTerima\",
				DTKLDU.DTKLDU_SUHU_KEMASAN_TERIMA \"suhuKemasanTerima\",
				TKLDU.TKLDU_NO_DOKUMEN_KIRIM \"noDokumenKirim\"
			FROM DET_TR_KIRIM_LABU_DARAH_UPTD DTKLDU
			LEFT JOIN REF_GOLDAR ON RGD_KODE = DTKLDU.REF_GOLDAR_RGD_KODE
			LEFT JOIN REF_JENIS_DARAH ON RJDRH_KODE = DTKLDU.REF_JENIS_DARAH_RJDRH_KODE
			LEFT JOIN REF_JENIS_KANTONG_UPTD ON RJKU_KODE = DTKLDU.REF_JNS_KANT_UPTD_RJKU_KODE
			LEFT JOIN REF_VOLUME_LABU_DARAH ON RVLB_KODE = DTKLDU.REF_VOLUME_LABU_DRH_RVLB_KD
			LEFT JOIN TRANS_KIRIM_LABU_DARAH_UPTD TKLDU ON TKLDU_ID = DTKLDU.TR_KRM_LABU_DRH_UPTD_TKLDU_ID
			LEFT JOIN TRANS_TERIMA_LABU_DARAH_UPTD TTLDU ON TTLDU_ID = DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID
			LEFT JOIN MST_PEGAWAI MP ON MPG_KODE =  DTKLDU.MST_PEGAWAI_MPG_KODE_TERIMA
			WHERE NVL(DTKLDU.DTKLDU_ISBATAL, 0) = 0
			AND DTKLDU.DTKLDU_STATUS_PENERIMAAN = 2
			AND NVL(TTLDU.TTLDU_ISBATAL, 0) = 0
			AND to_char(DTKLDU.DTKLDU_TGL_TERIMA, 'dd-mm-yyyy') = to_char(SYSDATE, 'dd-mm-yyyy')
			ORDER BY DTKLDU.DTKLDU_TGL_TERIMA DESC
		");
		return $query;
	}

	function dbLoadKantongTerima($params) {
		$query = "
			SELECT
				DTKLDU.DTKLDU_ID \"idKirim\",
				DTKLDU.DTKLDU_KODE_LABU \"noBarcode\",
				DTKLDU.DTKLDU_KODE_FISIK \"noKantong\",
				DTKLDU.REF_GOLDAR_RGD_KODE \"golonganDarah\",
				REF_GOLDAR.RGD_NAMA \"namaGolonganDarah\",
				DTKLDU.REF_JENIS_DARAH_RJDRH_KODE \"jenisDarah\",
				REF_JENIS_DARAH.RJDRH_NAMA \"namaJenisDarah\",
				DTKLDU.REF_JNS_KANT_UPTD_RJKU_KODE \"jenisKantong\",
				REF_JENIS_KANTONG_UPTD.RJKU_NAMA \"namaJenisKantong\",
				DTKLDU.REF_VOLUME_LABU_DRH_RVLB_KD \"volumeLabu\",
				REF_VOLUME_LABU_DARAH.RVLB_NAMA  \"namaVolumeLabu\",
				DTKLDU.DTKLDU_KONDISI_KEMASAN_TERIMA \"kondisiKemasanTerima\",
				CASE
					WHEN DTKLDU.DTKLDU_KONDISI_KEMASAN_TERIMA = '1' THEN 'Baik'
					WHEN DTKLDU.DTKLDU_KONDISI_KEMASAN_TERIMA = '2' THEN 'Rusak'
				END \"namaKondisiKemasanTerima\",
				DTKLDU.DTKLDU_SUHU_KEMASAN_TERIMA \"suhuKemasanTerima\",
				TKLDU.TKLDU_NO_DOKUMEN_KIRIM \"noDokumenKirim\"
			FROM DET_TR_KIRIM_LABU_DARAH_UPTD DTKLDU
			LEFT JOIN REF_GOLDAR ON RGD_KODE = DTKLDU.REF_GOLDAR_RGD_KODE
			LEFT JOIN REF_JENIS_DARAH ON RJDRH_KODE = DTKLDU.REF_JENIS_DARAH_RJDRH_KODE
			LEFT JOIN REF_JENIS_KANTONG_UPTD ON RJKU_KODE = DTKLDU.REF_JNS_KANT_UPTD_RJKU_KODE
			LEFT JOIN REF_VOLUME_LABU_DARAH ON RVLB_KODE = DTKLDU.REF_VOLUME_LABU_DRH_RVLB_KD
			LEFT JOIN TRANS_KIRIM_LABU_DARAH_UPTD TKLDU ON TKLDU_ID = DTKLDU.TR_KRM_LABU_DRH_UPTD_TKLDU_ID
			LEFT JOIN TRANS_TERIMA_LABU_DARAH_UPTD TTLDU ON TTLDU_ID = DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID
			WHERE NVL(DTKLDU.DTKLDU_ISBATAL, 0) = 0
			AND DTKLDU.DTKLDU_STATUS_PENERIMAAN = 2
			AND NVL(TTLDU.TTLDU_ISBATAL, 0) = 0
		";
		if (!empty($params['cbCariTglKantongTerima']) && !empty($params['tglAwal']) && !empty($params['tglAkhir'])) {
			$tglAwal = $params['tglAwal'];
			$tglAkhir = $params['tglAkhir'];
			$query .= " AND TRUNC(DTKLDU.DTKLDU_TGL_TERIMA) BETWEEN TO_DATE('" . $tglAwal . "', 'DD-MM-YYYY') AND TO_DATE('" . $tglAkhir . "','DD-MM-YYYY')";
		}
		if (!empty($params['cbCariBarcodeKantongTerima']) && !empty($params['barcodeKantongTerima'])) {
			$barcodeKantongTerima = $params['barcodeKantongTerima'];
			$query .= " AND DTKLDU.DTKLDU_KODE_LABU = '" . $barcodeKantongTerima . "'";
		}
		$load = $this->db->query($query);
		return $load;
	}

	function dbLoadKantongKirim($params) {
		$query = "
			SELECT
				DTKLDU.DTKLDU_ID \"idKirim\",
				DTKLDU.DTKLDU_KODE_LABU \"noBarcode\",
				DTKLDU.DTKLDU_KODE_FISIK \"noKantong\",
				DTKLDU.REF_GOLDAR_RGD_KODE \"golonganDarah\",
				REF_GOLDAR.RGD_NAMA \"namaGolonganDarah\",
				DTKLDU.REF_JENIS_DARAH_RJDRH_KODE \"jenisDarah\",
				REF_JENIS_DARAH.RJDRH_NAMA \"namaJenisDarah\",
				DTKLDU.REF_JNS_KANT_UPTD_RJKU_KODE \"jenisKantong\",
				REF_JENIS_KANTONG_UPTD.RJKU_NAMA \"namaJenisKantong\",
				DTKLDU.REF_VOLUME_LABU_DRH_RVLB_KD \"volumeLabu\",
				REF_VOLUME_LABU_DARAH.RVLB_NAMA  \"namaVolumeLabu\",
				DTKLDU.DTKLDU_KONDISI_KEMASAN \"kondisiKemasanKirim\",
				CASE
					WHEN DTKLDU.DTKLDU_KONDISI_KEMASAN = '1' THEN 'Baik'
					WHEN DTKLDU.DTKLDU_KONDISI_KEMASAN = '2' THEN 'Rusak'
				END \"namaKondisiKemasanKirim\",
				DTKLDU.DTKLDU_SUHU_KEMASAN \"suhuKemasanKirim\",
				TKLDU.TKLDU_NO_DOKUMEN_KIRIM \"noDokumenKirim\"
			FROM DET_TR_KIRIM_LABU_DARAH_UPTD DTKLDU
			LEFT JOIN REF_GOLDAR ON RGD_KODE = DTKLDU.REF_GOLDAR_RGD_KODE
			LEFT JOIN REF_JENIS_DARAH ON RJDRH_KODE = DTKLDU.REF_JENIS_DARAH_RJDRH_KODE
			LEFT JOIN REF_JENIS_KANTONG_UPTD ON RJKU_KODE = DTKLDU.REF_JNS_KANT_UPTD_RJKU_KODE
			LEFT JOIN REF_VOLUME_LABU_DARAH ON RVLB_KODE = DTKLDU.REF_VOLUME_LABU_DRH_RVLB_KD
			LEFT JOIN TRANS_KIRIM_LABU_DARAH_UPTD TKLDU ON TKLDU_ID = DTKLDU.TR_KRM_LABU_DRH_UPTD_TKLDU_ID
			LEFT JOIN TRANS_TERIMA_LABU_DARAH_UPTD TTLDU ON TTLDU_ID = DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID
			WHERE NVL(DTKLDU.DTKLDU_ISBATAL, 0) = 0
			AND
				((DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID IS NOT NULL AND NVL(TTLDU.TTLDU_ISBATAL, 0) = 1)
				OR (DTKLDU.TR_TRM_LABU_DRH_UPTD_TTLDU_ID IS NULL))
		";
		if (!empty($params['cbCariTglKantongKirim']) && !empty($params['tglAwal']) && !empty($params['tglAkhir'])) {
			$tglAwal = $params['tglAwal'];
			$tglAkhir = $params['tglAkhir'];
			$query .= " AND TRUNC(DTKLDU.DTKLDU_INSERTDATE) BETWEEN TO_DATE('" . $tglAwal . "', 'DD-MM-YYYY') AND TO_DATE('" . $tglAkhir . "','DD-MM-YYYY')";
		}
		if (!empty($params['cbCariBarcodeKantongKirim']) && !empty($params['barcodeKantongKirim'])) {
			$barcodeKantongKirim = $params['barcodeKantongKirim'];
			$query .= " AND DTKLDU.DTKLDU_KODE_LABU = '" . $barcodeKantongKirim . "'";
		}
		$load = $this->db->query($query);
		return $load;
	}

	function dbBatal($params) {
		$idTerima = $this->getIdTerimaByIdKirim($params);
		$ketBatal = '';
		$userBatal = $this->session->userdata('userid');
		$userUpdate = $this->session->userdata('userid');
		$isBatal = 1;

		if (!empty($idTerima)) {
			$this->db->set('ttldu_isbatal', $isBatal);
			$this->db->set('ttldu_ket_batal', $ketBatal);
			$this->db->set('ttldu_bataldate', "SYSDATE", FALSE);
			$this->db->set('ttldu_userbatal', $userBatal);
			$this->db->set('ttldu_lastupdate', "SYSDATE", FALSE);
			$this->db->set('ttldu_userupdate', $userUpdate);
			$this->db->where('ttldu_id', $idTerima);
			$batal = $this->db->update('trans_terima_labu_darah_uptd');
		}
		return $batal;
	}

	function hapus() {
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '1'));
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '2'));
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '3'));
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '4'));
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '5'));
		$detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '6'));
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '7'));
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '8'));
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '9'));
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '10'));
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '11'));
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '12'));
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '13'));
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '14'));
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '15'));
		// $detele = $this->db->delete('TRANS_TERIMA_LABU_DARAH_UPTD', array('TTLDU_ID' => '16'));
		return $delete;
	}

	public function generateKodePenerimaanLabuDarah( $prefix = '06' ){
		$query = $this->db->query("SELECT 
			TO_CHAR(SYSDATE,'YYYYMMDD')||LPAD((COUNT(*)+1),4,'0') AS KODE_REG_PENERIMAAN 
		FROM TRANS_TERIMA_LABU_DARAH_UPTD  WHERE TO_CHAR(TTLDU_TGL_DOKUMEN_TERIMA,'YYYY-MM-DD') = TO_CHAR(SYSDATE,'YYYY-MM-DD')");
		$row = $query->row();

		//1 Labu darah
		//2 Sample
		return $prefix.$row->KODE_REG_PENERIMAAN;
	}
}

/*
 * End of file trans_penerimaan_pengolahan_model.php
 * Location: /application/modules/uptd/models/
 */