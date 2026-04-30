<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Dashboard_ikt_rs_model extends MY_Model {

    function __construct() {
        parent::__construct();
    }
    public function get_parent_mst_ikt_rs($kategori_ikt)
	{
		$sql = "SELECT *
				FROM MST_IKT_RS
				WHERE MIKTRS_KATEGORI = '".$kategori_ikt."'
					AND MIKTRS_PARENT IS NULL
					AND MIKTRS_ISAKTIF ='1'
				ORDER BY MIKTRS_NO_URUT ASC";
		$query = $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}
    public function get_mst_ikt_by_tahun($tahun, $id_parent)
	{
		$sql = "SELECT * 
    	FROM MST_IKT_RS 
    	WHERE (TO_CHAR(MIKTRS_TGL_AWAL,'YYYY') <= '".$tahun."' AND TO_CHAR(MIKTRS_TGL_AKHIR, 'YYYY') >= '".$tahun."')
    	AND MIKTRS_ISAKTIF = '1'
    	AND MIKTRS_PARENT = '".$id_parent."'
    	ORDER BY MIKTRS_NO_URUT ASC";
    	$query = $this->db->query($sql);
    	$result = $query->result_array();
    	return $result;
	}
    public function get_waktu_pelaporan($id_mst_ikt_rs)
	{
		$sql = "SELECT 
    				MIKTRS_WAKTU_PELAPORAN_DATA AS WAKTU_PELAPORAN_KODE
					,CASE 
					WHEN MIKTRS_WAKTU_PELAPORAN_DATA = '1' THEN 'TAHUNAN'
					WHEN MIKTRS_WAKTU_PELAPORAN_DATA = '2' THEN 'SEMESTERAN'
					WHEN MIKTRS_WAKTU_PELAPORAN_DATA = '3' THEN 'TRIWULAN'
					WHEN MIKTRS_WAKTU_PELAPORAN_DATA = '4' THEN 'BULANAN'
					END AS WAKTU_PELAPORAN_TEXT
					FROM MST_IKT_RS 
    				WHERE MIKTRS_KODE = '".$id_mst_ikt_rs."'";
    		$query = $this->db->query($sql);
    		$result = $query->row_array();
    		return $result;
	}
    public function get_standart_ikt($id_mst_ikt_rs, $tahun)
	{
		$sql = "SELECT * 
		FROM SET_IKT_RS 
		WHERE MST_IKT_RS_MIKTRS_KODE = '".$id_mst_ikt_rs."' 
		AND TO_CHAR(SIKTRS_TAHUN, 'YYYY') = '".$tahun."'";
		$query = $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}
    public function get_periode_analisa($id_mst_ikt_rs)
	{
		$sql = "SELECT 
    				MIKTRS_PERIODE_ANALISA AS PERIODE_ANALISA_KODE
					,CASE 
					WHEN MIKTRS_PERIODE_ANALISA = '1' THEN 'TAHUNAN'
					WHEN MIKTRS_PERIODE_ANALISA = '2' THEN 'SEMESTERAN'
					WHEN MIKTRS_PERIODE_ANALISA = '3' THEN 'TRIWULAN'
					WHEN MIKTRS_PERIODE_ANALISA = '4' THEN 'BULANAN'
					END AS PERIODE_ANALISA_TEXT
					FROM MST_IKT_RS 
    				WHERE MIKTRS_KODE = '".$id_mst_ikt_rs."'";
    		$query = $this->db->query($sql);
    		$result = $query->row_array();
    		return $result;
	}
    public function get_tiktrs_by_id_mst_and_bulan_tahun($id_mst_ikt_rs, $bulan_tahun)
	{
		$sql = "SELECT 
		TIKTRS.TIKTRS_ID AS ID,
		TO_CHAR(TIKTRS.TIKTRS_BULAN, 'MONTH YYYY', 'nls_date_language = INDONESIAN') AS BULAN_TEXT,
		TO_CHAR(TIKTRS.TIKTRS_BULAN, 'MM-YYYY') AS BULAN,
		TO_CHAR(TIKTRS.TIKTRS_BULAN, 'MM') AS BULAN_DUA_DIGIT,
		TO_CHAR(TIKTRS.TIKTRS_BULAN, 'YYYY') AS TAHUN,
		TIKTRS.MST_IKT_RS_MIKTRS_KODE AS KODE_IKT_RS,
		MIKTRS.MIKTRS_NAMA AS NAMA_IKT_RS,
		TO_CHAR(TIKTRS.TIKTRS_TANGGAL_INPUT, 'DD-MM-YYYY') AS TGL_INPUT,
		TIKTRS.TIKTRS_NILAI AS NILAI,
		TO_CHAR(TIKTRS.TGC_INSERTDATE, 'DD-MM-YYYY') AS INSERDATE,
		TIKTRS.TGC_USERINSERT,
		TO_CHAR(TIKTRS.TGC_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE,
		TIKTRS.TGC_USERUPDATE,
		MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA AS WAKTU_PELAPORAN,
		TIKTRS.TIKTRS_KET_JUSTIFIKASI_ANALISA AS KETERANGAN_JUSTIFIKASI,
		TIKTRS.TIKTRS_FILE_JUSTIFIKASI AS FILE_JUSTIFIKASI,
		TO_CHAR(TIKTRS.TIKTRS_TGL_JUSTIFIKASI, 'DD-MM-YYYY') AS TGL_JUSTIFIKASI,
		TIKTRS.TIKTRS_USER_JUSTIFIKASI AS USER_JUSTIFIKASI,
		CASE 
			WHEN MU.MST_PEG_MPG_KODE IS NOT NULL
				THEN (MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ', ' || MP.MPG_GELAR_BELAKANG)
			ELSE MU.MU_NAMALENGKAP
			END AS USERINSERT_JUSTIFIKASI_TEXT
		FROM TRANS_IKT_RS TIKTRS
		LEFT JOIN MST_IKT_RS MIKTRS ON TIKTRS.MST_IKT_RS_MIKTRS_KODE = MIKTRS.MIKTRS_KODE
		LEFT JOIN MST_USER MU ON MU.MU_USERID = TIKTRS.TIKTRS_USER_JUSTIFIKASI
		LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MU.MST_PEG_MPG_KODE
		WHERE MST_IKT_RS_MIKTRS_KODE = '".$id_mst_ikt_rs."'
		--AND TIKTRS.TIKTRS_STATUS_VERIF = '1'
		AND TO_CHAR(TIKTRS.TIKTRS_BULAN, 'MM-YYYY') = '".$bulan_tahun."'
		";
    	$query = $this->db->query($sql);
    	$result = $query->result_array();
    	return $result;
	}
    public function get_metode_analisa($id_MST_IKT_RS)
	{
		$sql = "SELECT 
				MIKTRS_METODE_ANALISA AS METODE_ANALISA_KODE
				,CASE 
				WHEN MIKTRS_METODE_ANALISA = '1' THEN 'AKUMULATIF'
				WHEN MIKTRS_METODE_ANALISA = '2' THEN 'RERATA'
				WHEN MIKTRS_METODE_ANALISA = '3' THEN 'INPUT TERBESAR'
				WHEN MIKTRS_METODE_ANALISA = '4' THEN 'INPUT TERAKHIR'
				END AS METODE_ANALISA_TEXT
				FROM MST_IKT_RS 
				WHERE MIKTRS_KODE = '".$id_MST_IKT_RS."'";
		$query = $this->db->query($sql);
		$result = $query->row_array();
		return $result;
	}
    public function get_data_hc_line_ikt_by_mst_ikt($id_mst_ikt_rs, $tahun = '')
	{
		$where = '';
		if($tahun){
			$where = " AND TO_CHAR(TIKTRS_BULAN, 'YYYY') = '".$tahun."'";
		}
		$sql = "SELECT 
		TIKTRS.TIKTRS_ID AS ID,
		TO_CHAR(TIKTRS.TIKTRS_BULAN, 'MONTH YYYY', 'nls_date_language = INDONESIAN') AS BULAN_TEXT,
		TO_CHAR(TIKTRS.TIKTRS_BULAN, 'MM-YYYY') AS BULAN,
		TO_CHAR(TIKTRS.TIKTRS_BULAN, 'MM') AS BULAN_DUA_DIGIT,
		TO_CHAR(TIKTRS.TIKTRS_BULAN, 'YYYY') AS TAHUN,
		TIKTRS.MST_IKT_RS_MIKTRS_KODE AS KODE_IKT_RS,
		MIKTRS.MIKTRS_NAMA AS NAMA_IKT_RS,
		TO_CHAR(TIKTRS.TIKTRS_TANGGAL_INPUT, 'DD-MM-YYYY') AS TGL_INPUT,
		TIKTRS.TIKTRS_NILAI AS NILAI,
		TO_CHAR(TIKTRS.TGC_INSERTDATE, 'DD-MM-YYYY') AS INSERDATE,
		TIKTRS.TGC_USERINSERT,
		TO_CHAR(TIKTRS.TGC_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE,
		TIKTRS.TGC_USERUPDATE,
		MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA AS WAKTU_PELAPORAN
		FROM TRANS_IKT_RS TIKTRS
		LEFT JOIN MST_IKT_RS MIKTRS ON TIKTRS.MST_IKT_RS_MIKTRS_KODE = MIKTRS.MIKTRS_KODE
		WHERE MST_IKT_RS_MIKTRS_KODE = '".$id_mst_ikt_rs."'
		AND TIKTRS.TIKTRS_STATUS_VERIF = '1'
		".$where;
		
    	$query = $this->db->query($sql);
    	$result = $query->result_array();
    	return $result;
	}
    public function get_trans_ikt_by_trans_id($id_trans_ikt_rs)
	{
		$sql = "SELECT 
		TIKTRS.TIKTRS_ID AS ID,
		TO_CHAR(TIKTRS.TIKTRS_BULAN, 'MONTH YYYY', 'nls_date_language = INDONESIAN') AS BULAN_TEXT,
		TO_CHAR(TIKTRS.TIKTRS_BULAN, 'MM-YYYY') AS BULAN,
		TO_CHAR(TIKTRS.TIKTRS_BULAN, 'MM') AS BULAN_DUA_DIGIT,
		TO_CHAR(TIKTRS.TIKTRS_BULAN, 'YYYY') AS TAHUN,
		TIKTRS.MST_IKT_RS_MIKTRS_KODE AS KODE_IKT_RS,
		MIKTRS.MIKTRS_NAMA AS NAMA_IKT_RS,
		TO_CHAR(TIKTRS.TIKTRS_TANGGAL_INPUT, 'DD-MM-YYYY') AS TGL_INPUT,
		TIKTRS.TIKTRS_NILAI AS NILAI,
		TO_CHAR(TIKTRS.TGC_INSERTDATE, 'DD-MM-YYYY') AS INSERDATE,
		TIKTRS.TGC_USERINSERT,
		TO_CHAR(TIKTRS.TGC_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE,
		TIKTRS.TGC_USERUPDATE,
		MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA AS WAKTU_PELAPORAN,
		TIKTRS.TIKTRS_KET_JUSTIFIKASI_ANALISA AS KETERANGAN_JUSTIFIKASI,
		TIKTRS.TIKTRS_FILE_JUSTIFIKASI AS FILE_JUSTIFIKASI,
		TO_CHAR(TIKTRS.TIKTRS_TGL_JUSTIFIKASI, 'DD-MM-YYYY') AS TGL_JUSTIFIKASI,
		TIKTRS.TIKTRS_USER_JUSTIFIKASI AS USER_JUSTIFIKASI,
		CASE 
			WHEN MU.MST_PEG_MPG_KODE IS NOT NULL
				THEN (MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ', ' || MP.MPG_GELAR_BELAKANG)
			ELSE MU.MU_NAMALENGKAP
			END AS USERINSERT_JUSTIFIKASI_TEXT
		FROM TRANS_IKT_RS TIKTRS
		LEFT JOIN MST_IKT_RS MIKTRS ON TIKTRS.MST_IKT_RS_MIKTRS_KODE = MIKTRS.MIKTRS_KODE
		LEFT JOIN MST_USER MU ON MU.MU_USERID = TIKTRS.TIKTRS_USER_JUSTIFIKASI
		LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MU.MST_PEG_MPG_KODE
		WHERE
		TIKTRS.TIKTRS_ID = '".$id_trans_ikt_rs."' 
		";
		
    	$query = $this->db->query($sql);
    	$result = $query->row_array();
    	return $result;
	}
    public function get_file_justifikasi($id_trans_ikt)
	{
			$sql = "SELECT 
					TIKTRS_FILE_JUSTIFIKASI 
					FROM TRANS_IKT_RS 
					WHERE TIKTRS_ID = '".$id_trans_ikt."'";
			$query = $this->db->query($sql);
			$result = $query->row_array();
			return $result;
	}
}