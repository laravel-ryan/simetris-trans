<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_kirim_berkas_cuti_model extends MY_Model {

	public function __construct() {
		parent::__construct();

		$this->db = $this->load->database('sdm', true);
		//$this->db->commit_mode = OCI_NO_AUTO_COMMIT;
		
	}

	public function dbGetDataRiwayatKirimBerkas($params = array()) {
		$criteria = array();

		if(!empty($params['trIdKirimBerkas'])) {
			$trIdKirimBerkas = $params['trIdKirimBerkas'];
			$criteria[] = "TKBC_ID = '$trIdKirimBerkas'";

		} else {
			if(!empty($params['namaCariDataKirimBerkas'])) {
				$namaCariDataKirimBerkas = str_replace("'", "\'", trim($params['namaCariDataKirimBerkas']));

				$criteria[] = "LOWER(MP.MPG_NAMA) LIKE LOWER('%$namaCariDataKirimBerkas%')";
			}

			if(!empty($params['handKeyCariDataKirimBerkas'])) {
				$handKeyCariDataKirimBerkas = str_replace("'", "\'", trim($params['handKeyCariDataKirimBerkas']));

				$criteria[] = "MP.MPG_HANDKEY = '$handKeyCariDataKirimBerkas'";
			}

			if(!empty($params['handKeyCariDataKirimBerkas'])) {
				$satker = $params['satkerCariDataRiwayatUsulanCuti'];

				$msuKode = msuKodeArrToStr($satker);

				$criteria[] = " AND TUP.MST_UNIT_MSU_KODE IN($msuKode)";
			}

			if(!empty($params['tanggalAwalKirimBerkas']) && !empty($params['tanggalAkhirKirimBerkas'])) {
				$tanggalAwalKirimBerkas = $params['tanggalAwalKirimBerkas'];
				$tanggalAkhirKirimBerkas = $params['tanggalAkhirKirimBerkas'];

				$criteria[] = "TRUNC(TKBC.TKBC_TGL_KIRIM) BETWEEN TO_DATE('$tanggalAwalKirimBerkas' ,'DD-MM-YYYY') AND TO_DATE('$tanggalAkhirKirimBerkas' ,'DD-MM-YYYY')";
			} else {
				$criteria[] = "TRUNC(TKBC.TKBC_TGL_KIRIM) = TRUNC(SYSDATE)";
			}
		}

		$addWhere = "";
		if(!empty($criteria)) {
			$addWhere .= "WHERE " . implode(" AND ", $criteria);
		}
		$query = $this->db->query("
			SELECT TKBC_ID AS TR_ID_KIRIM_BERKAS,
				TKBC_NO_SURAT AS NO_SURAT,
				TO_CHAR(TKBC_TGL_KIRIM, 'DD-MM-YYYY') AS TANGGAL_KIRIM,
				TKBC_JUMLAH_BERKAS AS JUMLAH_BERKAS,
				INITCAP(TO_CHAR(TKBC.TKBC_TGL_KIRIM, 'MONTH YYYY','NLS_DATE_LANGUAGE=indonesian')) AS BULAN_TAHUN_KIRIM_TEKS
			FROM TRANS_KIRIM_BERKAS_CUTI TKBC
			LEFT JOIN TRANS_USULAN_CUTI TUC ON TUC.TRANS_KRM_BERKAS_CUTI_TKBC_ID = TKBC.TKBC_ID AND TUC.TUC_IS_BATAL = '0' AND TUC.TUC_STATUS_VERIF = '1'
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TUC.MST_PEGAWAI_MPG_KODE
			LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP.TUP_TGL_SKMULAI <= TUC.TUC_TGL_SELESAI AND NVL(TUP.TUP_TGL_SKAKHIR, TUC.TUC_TGL_MULAI) >= TUC.TUC_TGL_MULAI
			LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE			
			$addWhere
			GROUP BY TKBC.TKBC_ID, TKBC.TKBC_NO_SURAT, TKBC.TKBC_TGL_KIRIM, TKBC.TKBC_JUMLAH_BERKAS
		");

		return $query;
	}

	public function dbGetDetailRiwayatKirimBerkas($params = array()) {
		$criteria = array();
		if(!empty($params['trIdKirimBerkas'])) {
			$trIdKirimBerkas = $params['trIdKirimBerkas'];

			$criteria[] = "TKBC.TKBC_ID = '$trIdKirimBerkas'";
		}

		$addWhere = "";
		if(!empty($criteria)) {
			$addWhere .= "WHERE " . implode(" AND", $criteria);
		}
		$sql = "
			SELECT
				TUC_ID AS TR_ID,
				TKBC_ID AS TR_ID_KIRIM_BERKAS,
				TKBC_NO_SURAT AS NO_SURAT,
				MP.MPG_KODE AS KODE_PEGAWAI,
				MP.MPG_NIP AS NIP,
				TRIM(MP.MPG_GELAR_DEPAN || ' ' || INITCAP(LOWER(MP.MPG_NAMA)) || CASE WHEN TRIM(MP.MPG_GELAR_BELAKANG) IS NOT NULL THEN ', ' || MP.MPG_GELAR_BELAKANG ELSE '' END) as NAMA_PEGAWAI,
				MP.MPG_HANDKEY AS PIN_HANDKEY,
				TO_CHAR(TUC_TGL_MULAI, 'DD-MM-YYYY') AS TANGGAL_MULAI,
				TO_CHAR(TUC_TGL_SELESAI, 'DD-MM-YYYY') AS TANGGAL_SELESAI,
				TO_CHAR(TUC_TGL_MULAI, 'YYYYMMDD') AS TANGGAL_MULAI_SORT,
				TO_CHAR(TUC_TGL_SELESAI, 'YYYYMMDD') AS TANGGAL_SELESAI_SORT,
				REF_ALS_CUTI_RAC_KODE AS KODE_ALASAN_CUTI,
				RAC.RAC_NAMA AS NAMA_ALASAN_CUTI,
				INITCAP(LOWER(TUC_KETERANGAN)) AS KETERANGAN,
				REF_STATUS_ABSEN_RSA_KODE AS KODE_JENIS_CUTI,
				RSA.RSA_NAMA AS NAMA_JENIS_CUTI,
				TUC_ALAMAT_CUTI AS ALAMAT_CUTI,
				TO_CHAR(TUC_TGL_PENGAJUAN, 'DD-MM-YYYY') AS TANGGAL_PENGAJUAN,
				TUC_TGL_PENGAJUAN AS TANGGAL_PENGAJUAN_SORT,
				MU.MSU_NAMA AS NAMA_UNIT,
				TO_CHAR(TKBC_TGL_KIRIM, 'DD-MM-YYYY') AS TANGGAL_KIRIM,
				INITCAP(TO_CHAR(TKBC.TKBC_TGL_KIRIM, 'MONTH YYYY','NLS_DATE_LANGUAGE=indonesian')) AS BULAN_TAHUN_KIRIM_TEKS,
				(
					SELECT COUNT(TDUC.TDUC_ID)
					FROM TRANS_DOKUMEN_USULAN_CUTI TDUC
					WHERE TDUC.TRANS_USULAN_CUTI_TUC_ID = TUC.TUC_ID
				) + 1 AS JML_LAMPIRAN /* +1 SURAT IJIN SEMENTARA CUTI */
			FROM TRANS_KIRIM_BERKAS_CUTI TKBC
			JOIN TRANS_USULAN_CUTI TUC ON TUC.TRANS_KRM_BERKAS_CUTI_TKBC_ID = TKBC.TKBC_ID
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TUC.MST_PEGAWAI_MPG_KODE
			LEFT JOIN REF_STATUS_ABSEN RSA ON TUC.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE AND RSA.RSA_IS_CUTI = '1'
			LEFT JOIN REF_ALASAN_CUTI RAC ON TUC.REF_ALS_CUTI_RAC_KODE = RAC.RAC_KODE
			LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP.TUP_TGL_SKMULAI <= TUC.TUC_TGL_SELESAI AND NVL(TUP.TUP_TGL_SKAKHIR, TUC.TUC_TGL_MULAI) >= TUC.TUC_TGL_MULAI
			LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
			$addWhere
			ORDER BY RSA.RSA_NAMA, MU.MSU_NAMA, MP.MPG_NAMA ASC, TUC.TUC_TGL_MULAI ASC
		";

		$query = $this->db->query($sql);

		return $query;
	}

	public function dbGetAllDataRiwayatUsulanCuti($params = array()) {
		$this->load->model('sdm/trans_approval_cuti_model');

		$kodeStatusPegawaiPns = STATUS_PNS;
		$addParams  = array(
			'statusDisetujui' => '1', 
			'kodeStatusPegawai' => $kodeStatusPegawaiPns,
			'statusKirimBerkas' => '0'
		);
		
		$extParams = array_merge($params, $addParams);
		$data = $this->trans_approval_cuti_model->dbGetAllDataRiwayatUsulanCuti($extParams);

		return $data;

	}

	public function dbSimpanKirimBerkas($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!',
			'trIdKirimBerkas' => 0
		);

		$trIdKirimBerkas = $params['trIdKirimBerkas'];
		$noSurat = $params['noSurat'];
		$tanggalKirim = $params['tanggalKirim'];
		$jumlahBerkas = $params['jumlahBerkas'];
		$dataCuti = $params['dataCuti'];
		$userId = $this->session->userdata('userid');

		// begin transaction
		$this->db->trans_begin();

		$this->db->set('TKBC_NO_SURAT', $noSurat);
		$this->db->set('TKBC_TGL_KIRIM', "TO_DATE('$tanggalKirim', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TKBC_JUMLAH_BERKAS', $jumlahBerkas);
		$this->db->set('TKBC_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TKBC_USERUPDATE', $userId);

		if(empty($trIdKirimBerkas)) {
			$trIdKirimBerkas = $this->ora_get_sequence('SC_TRANS_KIRIM_BERKAS_CUTI');
			$response['trIdKirimBerkas'] = $trIdKirimBerkas;

			$this->db->set('TKBC_ID', $trIdKirimBerkas);
			$this->db->set('TKBC_INSERTDATE', 'SYSDATE', FALSE);
			$this->db->set('TKBC_USERINSERT', $userId);

			$this->db->insert('TRANS_KIRIM_BERKAS_CUTI');
		} else {
			$response['trIdKirimBerkas'] = $trIdKirimBerkas;

			$this->db->where('TKBC_ID', $trIdKirimBerkas);
			$this->db->update('TRANS_KIRIM_BERKAS_CUTI');
		}

		foreach($dataCuti as $key => $row) {
			$trIdUsulanCuti = $row['TR_ID'];

			$this->db->set('TUC_IS_BERKAS_KIRIM', '1');
			$this->db->set('TUC_TGL_BERKAS_KIRIM', 'SYSDATE', FALSE);
			$this->db->set('TRANS_KRM_BERKAS_CUTI_TKBC_ID', $trIdKirimBerkas);

			$this->db->where('TUC_ID', $trIdUsulanCuti);
			$this->db->update('TRANS_USULAN_CUTI');
		}

		if($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();

			$response['status'] = TRUE;
			$response['msg'] = "Data pengiriman berkas cuti berhasil disimpan";
		} else {
			$this->db->trans_rollback();

			$response['status'] = FALSE;
			$response['msg'] = "Terjadi kesalahan saat menyimpan pengiriman berkas cuti. Data pengiriman berkas cuti belum berhasil disimpan.";
		}

		return $response;
	}

	public function dbRemovePegawaiKirimBerkas($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!'
		);

		if(!empty($params['trId']) && !empty($params['trIdKirimBerkas'])) {
			$trId = $params['trId'];
			$trIdKirimBerkas = $params['trIdKirimBerkas'];

			$this->db->trans_begin();

			// TRANS_USULAN_CUTI
			$this->db->set("TUC_IS_BERKAS_KIRIM", '0');
			$this->db->set("TUC_TGL_BERKAS_KIRIM", "NULL", FALSE);
			$this->db->set('TRANS_KRM_BERKAS_CUTI_TKBC_ID', "NULL", FALSE);

			$this->db->where("TUC_ID", $trId);
			$this->db->update("TRANS_USULAN_CUTI");


			// TRANS_KIRIM_BERKAS
			$this->db->set("TKBC_JUMLAH_BERKAS", "(TKBC_JUMLAH_BERKAS - 1)", FALSE);
			$this->db->where("TKBC_ID", $trIdKirimBerkas);
			$this->db->update("TRANS_KIRIM_BERKAS_CUTI");

			if($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();

				$response['status'] = TRUE;
				$response['msg'] = "Pegawai berhasil dihapus dari daftar pengiriman berkas cuti.";

			} else {
				$this->db->trans_rollback()();
				$response['msg'] = "Terjadi kesalahan saat memproses data. Pegawai belum berhasil dihapus dari daftar pengiriman berkas cuti.";

			}
		}

		return $response;

	}

	public function dbGetRefStatusAbsen() {
		$query = $this->db->query("
			SELECT * 
			FROM REF_STATUS_ABSEN RSA
			WHERE RSA.RSA_IS_CUTI = '1'
			ORDER BY RSA.RSA_NAMA
		");

		return $query;
	}
}

/*
 * End of file trans_kirim_berkas_cuti_model.php
 * Location: /application/modules/sdm/models/
 */