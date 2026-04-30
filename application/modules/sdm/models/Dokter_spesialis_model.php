<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of dokter_spesialis_model
 *
 * @author arbudt
 */
class Dokter_spesialis_model extends MY_Model {

//put your code here
	function __construct() {
		parent::__construct();
	}

	function dataSmf() {
		$query = $this->db->query("
			SELECT MSMF_KODE KODE, MSMF_NAMA AS NAMA FROM MST_SMF WHERE MSMF_ISAKTIF = '1' ORDER BY MSMF_NAMA ASC
		");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	function dataFile($idFile){
		$query = $this->db->query("
			SELECT TKTK_FILE AS NAMA_FILE FROM TRANS_KETENAGAKERJAAN WHERE TKTK_ID = '$idFile'
		");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return NULL;
		}
	}

	function dataDokter($params) {
		$addWhere = '';
		if (!empty($params['namaDokter'])) {
			$addWhere .= " AND LOWER(MPG.MPG_NAMA) LIKE '%" . $params['namaDokter'] . "%'";
		}
		if (!empty($params['smf'])) {
			$addWhere .= " AND MS.MSMF_KODE = '" . $params['smf'] . "'";
		}

		$query = $this->db->query("
			SELECT 
			MPG.MPG_KODE AS KODE_DOKTER,
			TRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) AS NAMA_DOKTER,
			MPG.MPG_NIP AS NIP,
			MS.MSMF_NAMA AS NAMA_SMF,
			TK.TKTK_NO_SK AS NO_SK,
			TO_CHAR(TK.TKTK_TGL_SK, 'DD-MM-YYYY') AS TGL_SK,
			TO_CHAR(TK.TKTK_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL,
			TO_CHAR(TK.TKTK_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR,
			TK.TKTK_FILE_VERIF AS NAMA_FILE,
			TK.TKTK_ID AS ID_FILE
			FROM MST_PEGAWAI MPG
			JOIN MST_SMF MS ON MS.MSMF_KODE = MPG.MST_SMF_MSMF_KODE
			LEFT JOIN TRANS_KETENAGAKERJAAN TK ON TK.MST_PEG_MPG_KODE = MPG.MPG_KODE AND TK.TKTK_ISAKTIF = '1'
			WHERE NVL(MPG.MPG_ISAKTIF, '0') = '1'
			AND MPG.MPG_TIPE_PEGAWAI = '1'
			$addWhere
			ORDER BY TRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) ASC, TK.TKTK_TGL_SK DESC
		");

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

}
