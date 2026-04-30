<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Input_ikt_rs_model extends MY_Model {

    function __construct() {
        parent::__construct();
    }

    public function getMstIkt()
    {
    	$sql = "SELECT * FROM MST_IKT_RS WHERE MIKTRS_ISAKTIF = 1 ORDER BY MIKTRS_NAMA";
    	$query = $this->db->query($sql);
    	$result = $query->result_array();
    	return $result;
    }
    public function getMstIktByTahun($tahun, $id_parent)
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
    public function getTransIktByMstIkt($id_mst_ikt_rs, $tahun)
    {
		$sql = "
		SELECT TIKTRS.TIKTRS_ID AS ID
			,TO_CHAR(TIKTRS.TIKTRS_BULAN, 'MONTH YYYY', 'nls_date_language = INDONESIAN') AS BULAN_TEXT
			,TO_CHAR(TIKTRS.TIKTRS_BULAN, 'MM-YYYY') AS BULAN
			,TO_CHAR(TIKTRS.TIKTRS_BULAN, 'YYYY') AS TAHUN
			,TIKTRS.MST_IKT_RS_MIKTRS_KODE AS KODE_IKT_RS
			,MIKTRS.MIKTRS_NAMA AS NAMA_IKT_RS
			,TO_CHAR(TIKTRS.TIKTRS_TANGGAL_INPUT, 'DD-MM-YYYY') AS TGL_INPUT
			,TIKTRS.TIKTRS_NILAI AS NILAI
			,TO_CHAR(TIKTRS.TGC_INSERTDATE, 'DD-MM-YYYY') AS INSERDATE
			,TIKTRS.TGC_USERINSERT
			,TO_CHAR(TIKTRS.TGC_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE
			,TIKTRS.TGC_USERUPDATE
			,MIKTRS.MIKTRS_WAKTU_PELAPORAN_DATA AS WAKTU_PELAPORAN
			,TIKTRS.TIKTRS_STATUS_VERIF AS STATUS_VERIF
			,TIKTRS.TIKTRS_CATATAN_VERIF AS CATATAN_VERIF
			,TO_CHAR(TIKTRS.TIKTRS_TGL_VERIF, 'DD-MM-YYYY') AS TGL_VERIF
			,TIKTRS.TIKTRS_KET_JUSTIFIKASI_ANALISA AS KETERANGAN_JUSTIFIKASI
			,TIKTRS.TIKTRS_FILE_JUSTIFIKASI AS TIKTRS_FILE_JUSTIFIKASI
			,TO_CHAR(TIKTRS.TIKTRS_TGL_JUSTIFIKASI, 'DD-MM-YYYY') AS TGL_JUSTIFIKASI
			,TIKTRS.TIKTRS_USER_JUSTIFIKASI AS USERINSERT_JUSTIFIKASI
			,CASE 
				WHEN MU.MST_PEG_MPG_KODE IS NOT NULL
					THEN (MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG)
				ELSE MU.MU_NAMALENGKAP
				END AS USERINSERT_JUSTIFIKASI_TEXT
			,TIKTRS.TIKTRS_FILE_KKP AS FILE_KKP
		FROM TRANS_IKT_RS TIKTRS
		LEFT JOIN MST_IKT_RS MIKTRS ON TIKTRS.MST_IKT_RS_MIKTRS_KODE = MIKTRS.MIKTRS_KODE
		LEFT JOIN MST_USER MU ON MU.MU_USERID = TIKTRS.TIKTRS_USER_JUSTIFIKASI
		LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MU.MST_PEG_MPG_KODE
		WHERE MST_IKT_RS_MIKTRS_KODE = '".$id_mst_ikt_rs."'
		AND TO_CHAR(TIKTRS.TIKTRS_BULAN, 'YYYY') = ".$tahun."
		ORDER BY TIKTRS.TIKTRS_BULAN DESC";

		$query = $this->db->query($sql);
		$result = $query->result_array();
		return $result;
    }

    public function isExistTransIktRsBulan($id_mst_ikt_rs, $bulan_ikt)
    {
		$sql = "SELECT * 
				FROM TRANS_IKT_RS 
				WHERE 
				MST_IKT_RS_MIKTRS_KODE = '".$id_mst_ikt_rs."' AND
				TO_CHAR(TIKTRS_BULAN, 'MM-YYYY') = '".$bulan_ikt."'";
		$query = $this->db->query($sql);
		$result = $query->row_array();
		if($result){
			return TRUE;
		}
		else{
			return FALSE;
		}
    }

    public function getTransIktRsByMstIktBulan($id_mst_ikt_rs, $bulan_ikt)
    {
    	$sql = "SELECT * 
				FROM TRANS_IKT_RS
				JOIN MST_IKT_RS ON MST_IKT_RS.MIKTRS_KODE = TRANS_IKT_RS.MST_IKT_RS_MIKTRS_KODE 
				WHERE 
				MST_IKT_RS_MIKTRS_KODE = '".$id_mst_ikt_rs."' AND
				TO_CHAR(TIKTRS_BULAN, 'MM-YYYY') = '".$bulan_ikt."'";
		$query = $this->db->query($sql);
		$result = $query->row_array();
		return $result;
    }

    public function simpanInputIktRsDefault($data)
    {
    	$this->db->trans_begin();

		$this->db->set('TIKTRS_BULAN', "TO_DATE('01-".$data['bulan_ikt']."', 'DD-MM-YYYY')", FALSE);
		$this->db->set('MST_IKT_RS_MIKTRS_KODE', $data['id_mst_ikt_rs']);
		$this->db->set('TIKTRS_NILAI', $data['nilai_ikt']);
		$this->db->set('TGC_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TGC_USERUPDATE', $data['user']);
		if($data['isAnyFile']){
			$this->db->set('TIKTRS_FILE_KKP', $data['namaFile']);
		}

		if($data['id_trans_ikt_rs']){
			$this->db->where('TIKTRS_ID', $data['id_trans_ikt_rs']);
			$this->db->update('TRANS_IKT_RS');
		}
		else{
			$this->db->set('TIKTRS_TANGGAL_INPUT', 'SYSDATE', FALSE);
			$this->db->set('TGC_INSERTDATE', 'SYSDATE', FALSE);
			$this->db->set('TGC_USERINSERT', $data['user']);
			$nextValSc = $this->ora_get_sequence('SC_TRANS_IKT_RS');
			$this->db->set('TIKTRS_ID', $nextValSc);
			$this->db->insert('TRANS_IKT_RS');
		}
		
		if ($this->db->trans_status() === FALSE) {
		    $this->db->trans_rollback();
		    return FALSE;
		} else {
		    $this->db->trans_commit();
		    return TRUE;
		}
    }
    public function loadDataHcIktByMstIkt($id_mst_ikt_rs, $tahun)
    {
    	$sql = "SELECT * 
				FROM TRANS_IKT_RS 
				WHERE MST_IKT_RS_MIKTRS_KODE = '".$id_mst_ikt_rs."'
				AND TO_CHAR(TIKTRS_BULAN, 'YYYY') = '".$tahun."'
				ORDER BY TO_CHAR(TIKTRS_BULAN, 'YYYYMM') DESC
				";
    	$query = $this->db->query($sql);
    	$result = $query->result_array();
    	return $result;
    }
    public function loadDataHcIktByMstIktBackup($id_mst_ikt_rs, $jenis_waktu_hc)
    {
    	if($jenis_waktu_hc != 'triWulan' AND $jenis_waktu_hc != 'semester'){
    		$result = array();
    	}
    	else{
    		$where = "WHERE MST_IKT_RS_MIKTRS_KODE = '".$id_mst_ikt_rs."'";
	    	if($jenis_waktu_hc == 'triWulan'){
	    		$number_last_month = 3;
	    	}
	    	elseif($jenis_waktu_hc == 'semester'){
	    		$number_last_month = 6;	
	    	}
	    	$my_last = date("Ym", strtotime("-".$number_last_month." months", strtotime(date("Y-m")."-01"))); //avoid fail start on 31
			$curr_my = date("Ym");
			$where .= " AND TIKTRS_BULAN between TO_DATE('".$my_last."', 'YYYYMM') AND TO_DATE('".$curr_my."', 'YYYYMM')";

			$sql = "SELECT 
					TO_CHAR(TIKTRS_BULAN, 'MM-YYYY') AS BULAN,
					TIKTRS_NILAI AS NILAI 
					FROM TRANS_IKT_RS ".$where;
			$query = $this->db->query($sql);
			$result = $query->result_array();	
    	}	

		return $result;
    }
    public function getNavTahun()
    {
    	$sql = "SELECT TO_CHAR(SIKTRS_TAHUN, 'YYYY') AS TAHUN
				FROM SET_IKT_RS 
				GROUP BY TO_CHAR(SIKTRS_TAHUN, 'YYYY')
				ORDER BY TO_CHAR(SIKTRS_TAHUN, 'YYYY')";
    	$query = $this->db->query($sql);
    	$result = $query->result_array();
    	return $result;
    }
    public function getWaktuPelaporan($id_MST_IKT_RS)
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
    				WHERE MIKTRS_KODE = '".$id_MST_IKT_RS."'";
    		$query = $this->db->query($sql);
    		$result = $query->row_array();
    		return $result;
    }
    public function getPeriodeAnalisa($id_MST_IKT_RS)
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
    				WHERE MIKTRS_KODE = '".$id_MST_IKT_RS."'";
    		$query = $this->db->query($sql);
    		$result = $query->row_array();
    		return $result;
    }
    public function getMetodeAnalisa($id_MST_IKT_RS)
    {

    	// '"1"= Akumulatif, "2"=Rerata, "3"= input Terbesar, "4"= Input terakhir';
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
	public function getStatusAmbilData($id_MST_IKT_RS)
    {

		$this->db->select("MIKTRS_STATUS_AMBIL_DATA AS STATUS_AMBIL_DATA");
		$this->db->select("
		CASE
		WHEN MIKTRS_STATUS_AMBIL_DATA = '1' THEN 'Query Data'
		WHEN MIKTRS_STATUS_AMBIL_DATA = '2' THEN 'Ambil Standart Lain'
		WHEN MIKTRS_STATUS_AMBIL_DATA = '3' THEN 'Manual'
		ELSE 'Manual'
		END AS STATUS_AMBIL_DATA_TEXT", FALSE);
		$this->db->where('MIKTRS_KODE', $id_MST_IKT_RS);
		$query = $this->db->get('MST_IKT_RS');
		return $query->row_array();
    }
	public function getKategoriIktByIdMst($id_MST_IKT_RS)
	{
		$this->db->select("MIKTRS_KATEGORI AS KATEGORI_KODE");
		$this->db->where('MIKTRS_KODE', $id_MST_IKT_RS);
		$query = $this->db->get('MST_IKT_RS');
		$res = $query->row_array();
		if($res){
			return $res['KATEGORI_KODE'];
		}
		else{
			return '0';
		}
	}
    public function getDataHcLineIktByMstIkt($id_mst_ikt_rs, $tahun ='')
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
	public function getStandartIkt($id_mst_ikt_rs, $tahun)
	{
		$sql = "SELECT * 
		FROM SET_IKT_RS 
		WHERE MST_IKT_RS_MIKTRS_KODE = '".$id_mst_ikt_rs."' 
		AND TO_CHAR(SIKTRS_TAHUN, 'YYYY') = '".$tahun."'";
		$query = $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}
	public function isExistTransIkt($idTransIkt)
	{
		$sql = "SELECT * FROM TRANS_IKT_RS WHERE TIKTRS_ID = '".$idTransIkt."'";
		$query = $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}
	public function verifInputIkt($post)
	{
		if(!$post['idTransIkt']){
			return FALSE;
		}
		else{
			$this->db->trans_begin();

			$this->db->set('TIKTRS_CATATAN_VERIF', $post['catatanVerif']);
			$this->db->set('TIKTRS_TGL_VERIF', 'SYSDATE', FALSE);
			$this->db->set('TIKTRS_STATUS_VERIF', $post['statusVerif']);
			$this->db->set('TIKTRS_USER_VERIF', $post['user']);

			$this->db->where('TIKTRS_ID', $post['idTransIkt']);
			$this->db->update('TRANS_IKT_RS');
			if ($this->db->trans_status() === FALSE) {
			    $this->db->trans_rollback();
			    return FALSE;
			} else {
			    $this->db->trans_commit();
			    return TRUE;
			}
		}
	}
	public function batalVerifInputIkt($post)
	{
		$this->db->trans_begin();

		$this->db->set('TIKTRS_CATATAN_VERIF', '');
		$this->db->set('TIKTRS_TGL_VERIF', '');
		$this->db->set('TIKTRS_STATUS_VERIF', '0');
		$this->db->set('TIKTRS_USER_VERIF', '');

		$this->db->where('TIKTRS_ID', $post['id_trans_ikt']);
		$this->db->update('TRANS_IKT_RS');
		if ($this->db->trans_status() === FALSE) {
		    $this->db->trans_rollback();
		    return FALSE;
		} else {
		    $this->db->trans_commit();
		    return TRUE;
		}
	}
	public function getParentMstIktRs($kategori_ikt, $tahun = '')
	{
		$add_where = '';
		if($tahun != ''){
			$add_where = " AND ((TO_CHAR(MIKTRS_TGL_AWAL,'YYYY') <= '".$tahun."' AND TO_CHAR(MIKTRS_TGL_AKHIR, 'YYYY') >= '".$tahun."'))";
		}

		$sql = "SELECT *
				FROM MST_IKT_RS
				WHERE MIKTRS_KATEGORI = '".$kategori_ikt."'
					AND MIKTRS_PARENT IS NULL
					AND MIKTRS_ISAKTIF ='1'".$add_where."
					ORDER BY MIKTRS_NO_URUT ASC";
		$query = $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}
	public function getFileJustifikasi($id_trans_ikt)
	{
			$sql = "SELECT 
					TIKTRS_FILE_JUSTIFIKASI 
					FROM TRANS_IKT_RS 
					WHERE TIKTRS_ID = '".$id_trans_ikt."'";
			$query = $this->db->query($sql);
			$result = $query->row_array();
			if($result){
				return $result['TIKTRS_FILE_JUSTIFIKASI'];
			}
			else{
				return '';
			}
	}
	public function getFileKKP($id_trans_ikt)
	{
			$sql = "SELECT 
					TIKTRS_FILE_KKP 
					FROM TRANS_IKT_RS 
					WHERE TIKTRS_ID = '".$id_trans_ikt."'";
			$query = $this->db->query($sql);
			$result = $query->row_array();
			if($result){
				return $result['TIKTRS_FILE_KKP'];
			}
			else{
				return '';
			}
	}
	public function simpanJustifikasi($params)
	{
		$this->db->trans_begin();
		$this->db->set('TIKTRS_KET_JUSTIFIKASI_ANALISA', $params['catatanJustifikasi']);
		if($params['isAnyFile']){
			$this->db->set('TIKTRS_FILE_JUSTIFIKASI', $params['namaFile']);	
		}
		$this->db->set('TIKTRS_TGL_JUSTIFIKASI', 'SYSDATE', FALSE);
		$this->db->set('TIKTRS_USER_JUSTIFIKASI', $params['userid']);

		$this->db->where('TIKTRS_ID', $params['idTransIktForJustifikasi']);
		$this->db->update('TRANS_IKT_RS');

		if ($this->db->trans_status() === FALSE) {
		    $this->db->trans_rollback();
		    return FALSE;
		} else {
		    $this->db->trans_commit();
		    return TRUE;
		}
	}
	public function getOnlyDataByQuery($query)
	{
		$query = $this->db->query($query);
		$result = $query->row_array();
		$nilai = 0;
		if($result){
			$column_name = array_keys($result);
			$nilai = $result[$column_name[0]];
		}
		return $nilai;
	}
}