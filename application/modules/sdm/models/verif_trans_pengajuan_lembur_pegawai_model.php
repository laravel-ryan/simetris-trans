<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Verif_trans_pengajuan_lembur_pegawai_model extends MY_Model {

	public function __construct() {
		parent::__construct();

		$this->db = $this->load->database('sdm', true);
	}
	public function getPengajuanById($id_pengajuan)
	{
		$sql = "SELECT TPLP.TPLP_ID
					,TO_CHAR(TPLP.TPLP_TGL, 'DD-MM-YYYY') AS TPLP_TGL
					,TPLP.TPLP_NO
					,TPLP.TPLP_KEPERLUAN
					,TPLP.MST_UNIT_MSU_KODE AS UNIT_KODE
					,MU.MSU_NAMA AS UNIT_TEXT
					,TPLP.MST_PEGAWAI_MPG_KODE
					,MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG AS NAMA_PEGAWAI
					,TPLP.TPLP_STATUS_VERIF
					,TPLP.TPLP_ALASAN_VERIF
					,TPLP.TPLP_TGL_VERIF
					,TPLP.MST_PEGAWAI_MPG_KODE_VERIF
					,TPLP.TPLP_NOMINAL_PENGAJUAN
					,TPLP.TPLP_NOMINAL_SETUJUI
					,TPLP.TPLP_IS_BATAL
					,TPLP.TPLP_TGL_BATAL
					,TPLP.TPLP_ALASAN_BATAL
					,TPLP.TPLP_BATALDATE
					,TPLP.TPLP_USERBATAL
					,TPLP.TPLP_INSERTDATE
					,TPLP.TPLP_USERINSERT
					,TPLP.TPLP_LASTUPDATE
					,TPLP.TPLP_USERUPDATE
					,TPLP.TPLP_BULAN_PENGAJUAN
					,TO_CHAR(TPLP.TPLP_BULAN_PENGAJUAN, 'MONTH YYYY','nls_date_language = INDONESIAN') AS BULAN_PENGAJUAN_TEXT
					,TPLP.TPLP_IS_DENGAN_MAKAN
				FROM TRANS_PENGAJUAN_LEMBUR_PEG TPLP
				LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TPLP.MST_UNIT_MSU_KODE
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPLP.MST_PEGAWAI_MPG_KODE
				WHERE TPLP.TPLP_ID = '".$id_pengajuan."'";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
	public function verifPengajuan($id_pengajuan, $alasan_verif, $mpgKodeUser, $userId)
	{
		$this->db->trans_begin();

		$this->db->set('TPLP_STATUS_VERIF', 1);
		$this->db->set('TPLP_ALASAN_VERIF', $alasan_verif);
		$this->db->set('TPLP_TGL_VERIF', 'SYSDATE', FALSE);
		$this->db->set('MST_PEGAWAI_MPG_KODE_VERIF', $mpgKodeUser);
		$this->db->set('TPLP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TPLP_USERUPDATE', $userId);
		$this->db->where('TPLP_ID', $id_pengajuan);
		$this->db->update('TRANS_PENGAJUAN_LEMBUR_PEG');

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}
	public function tolakPengajuan($id_pengajuan, $alasan_verif, $mpgKodeUser, $userId)
	{
		$this->db->trans_begin();

		$this->db->set('TPLP_STATUS_VERIF', 2);
		$this->db->set('TPLP_ALASAN_VERIF', $alasan_verif);
		$this->db->set('TPLP_TGL_VERIF', 'SYSDATE', FALSE);
		$this->db->set('MST_PEGAWAI_MPG_KODE_VERIF', $mpgKodeUser);
		$this->db->set('TPLP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TPLP_USERUPDATE', $userId);
		$this->db->where('TPLP_ID', $id_pengajuan);
		$this->db->update('TRANS_PENGAJUAN_LEMBUR_PEG');

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}
	public function batalVerifPengajuan($id_pengajuan, $mpgKodeUser, $userId)
	{
		$this->db->trans_begin();

		$this->db->set('TPLP_STATUS_VERIF', 0);
		$this->db->set('TPLP_ALASAN_VERIF', 'batal verif');
		$this->db->set('TPLP_TGL_VERIF', '');
		//$this->db->set('MST_PEGAWAI_MPG_KODE_VERIF', $mpgKodeUser);
		$this->db->set('TPLP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TPLP_USERUPDATE', $userId);
		$this->db->where('TPLP_ID', $id_pengajuan);
		$this->db->update('TRANS_PENGAJUAN_LEMBUR_PEG');

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function getListPeserta($id_pengajuan)
	{
		$sql = "SELECT 
				MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS NAMA
				,MP.MPG_NIP AS NIP
				,TLP.DETAIL_KEGIATAN AS KEGIATAN
				FROM 
				(
				SELECT
				TLP.MST_PEGAWAI_MPG_KODE
				,LISTAGG(TLP_KETERANGAN||' ('||TO_CHAR(TLP_TANGGAL, 'DD-MM-YYYY')||')', ',<br /> ') WITHIN GROUP (ORDER BY TLP_TANGGAL DESC) AS DETAIL_KEGIATAN
				FROM TRANS_LEMBUR_PEGAWAI TLP
				WHERE TLP.TRANS_PENGAJU_LEMB_PEG_TPLP_ID = '".$id_pengajuan."'
				AND TLP.TLP_IS_BATAL = '0'
				GROUP BY TLP.MST_PEGAWAI_MPG_KODE
				)TLP 
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TLP.MST_PEGAWAI_MPG_KODE";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
}