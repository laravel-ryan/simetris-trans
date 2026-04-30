<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Setting_atasan_langsung_cuti_model extends MY_Model {

	public function __construct() {
		parent::__construct();		
		$this->db = $this->load->database('sdm', TRUE);
	}

	public function dbGetListKaSatker($params = array()) {
		$response = array(
			'msg' => "Paramater yang dikirim tidak valid.",
			'data' => array()
		);

		if(empty($params['q'])) {
			return $response;
		}

		$criteria = array();
		$key = $params['q'];
		$criteria[] = "(MP.MPG_KODE = '{$key}' OR LOWER(MP.MPG_NAMA) LIKE LOWER('%{$key}%'))";

		$addWhere = "";
		if(!empty($criteria)) {
			$addWhere .= "AND " . implode(" AND ", $criteria);
		}

		$currentDate = date("d-m-Y");

		$query = $this->db->query("
			SELECT 
				MP.MPG_KODE AS \"id\"
				,TRIM(MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || CASE WHEN MPG_GELAR_BELAKANG IS NOT NULL THEN ' ' || MPG_GELAR_BELAKANG ELSE '' END) AS \"text\"
			FROM MST_PEGAWAI MP
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY TJSP.MST_PEGAWAI_MPG_KODE ORDER BY TJSP.TJSPEG_TGL_SKMULAI DESC) AS RN
					,TJSP.*
				FROM TRANS_JAB_STRUK_PEG TJSP
				JOIN REF_JENIS_JAB_STRUKTURAL RJJS ON RJJS.RJJABS_KODE = TJSP.REF_JNS_JB_STR_RJJABS_KODE
				WHERE TJSP.TJSPEG_ISAKTIF = '1'
					AND RJJS.RJJABS_KATEGORI_JAB != '5'
						AND TO_DATE('{$currentDate}', 'DD-MM-YYYY') BETWEEN TRUNC(TJSPEG_TGL_SKMULAI) AND TRUNC(NVL(TJSPEG_TGL_SKSELESAI, TO_DATE('31-12-' || TO_CHAR(SYSDATE, 'YYYY') || ' 23:59:59', 'DD-MM-YYYY HH24:MI:SS')))
			) TJSP ON TJSP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TJSP.RN = 1
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY TJFP.MST_PEGAWAI_MPG_KODE ORDER BY TJFP.TJFPEG_TGL_SKMULAI DESC) AS RN
					,TJFP.*
				FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
				JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD		
				WHERE TJFP.TJFPEG_ISAKTIF = '1'
					AND RJJF.RJJABF_KATEGORI_JAB IN ('1', '4')
					AND TO_DATE('{$currentDate}', 'DD-MM-YYYY') BETWEEN TRUNC(TJFPEG_TGL_SKMULAI) AND TRUNC(NVL(TJFPEG_TGL_SKSELESAI, TO_DATE('31-12-' || TO_CHAR(SYSDATE, 'YYYY') || ' 23:59:59', 'DD-MM-YYYY HH24:MI:SS')))
			) TJFP ON TJFP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TJFP.RN = 1
			WHERE (TJSP.TJSPEG_ID IS NOT NULL
				OR TJFP.TJFPEG_ID IS NOT NULL)
				{$addWhere}
			ORDER BY LOWER(MP.MPG_NAMA)
		");

		if($query->num_rows() > 0) {
			$response['msg'] = '';
			$response['data'] = $query->result_array();
		} else {
			$response['msg'] = "Tidak ditemukan data berdasarkan kriteria pencarian yang dimasukkan.";
		}
		
		return $response;
	}

	public function dbGetListSatker($params = array()) {
		$response = array(
			'msg' => "Paramater yang dikirim tidak valid.",
			'data' => array(),
			'status' => FALSE
		);

		$criteria = array();
		$isAdmin = $this->session->userdata('isadmin');
		$userSupervisorCuti = explode("|", USER_SUPERVISOR_CUTI);

        if(!$isAdmin OR !in_array($this->session->userdata('userid'), $userSupervisorCuti)) {
			$criteria[] = "F_CEK_HAK_AKSES_UNIT(MU.MSU_KODE,".$this->session->userdata('userid').") = 1";
        }

		if(!empty($params['filterSatker'])) {
			$filterSatker =  "'" . implode("','", $params['filterSatker']) . "'";
			
			$criteria[] = "MU.MSU_KODE IN ({$filterSatker})";
		}


		$addWhere = "";
		if(!empty($criteria)) {
			$addWhere .= "AND " . implode(" AND ", $criteria);
		}

        
        $query = $this->db->query("
			SELECT
				MU.MSU_KODE AS KODE_SATKER
				,CASE WHEN
					(
						SELECT COUNT(SUB_MU.MSU_KODE) 
						FROM MST_UNIT SUB_MU 
						WHERE SUB_MU.MSU_PARENT = MU.MSU_KODE
					) > 0 THEN '1' 
					ELSE '0' 
				END AS IS_PARENT
				,MU.MSU_PARENT AS KODE_PARENT
				,REPLACE(
					LPAD('- ',(LENGTH( MU.MSU_PARENT ) * 2),'#')
				,'#','&nbsp;') || MU.MSU_NAMA AS NAMA_SATKER
				,MU.MST_PEGAWAI_MPG_KODE_TT_CUTI AS KODE_PEGAWAI
				,TRIM(MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
				,'0' AS SAVE_ME
			FROM MST_UNIT MU
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MU.MST_PEGAWAI_MPG_KODE_TT_CUTI
			WHERE MU.MSU_ISAKTIF = '1'
			$addWhere
			CONNECT BY NOCYCLE PRIOR MU.MSU_KODE = MU.MSU_PARENT
			START WITH MU.MSU_KODE = '00'
			ORDER SIBLINGS BY MU.MSU_KODE
		");

		if($query->num_rows() > 0) {
			$response['status'] = TRUE;
			$response['msg'] = '';
			$response['data'] = $query->result_array();
		} else {
			$response['msg'] = "Tidak ditemukan data berdasarkan kriteria pencarian yang dimasukkan.";
		}
		
		return $response;
	}

	public function dbSimpanKaSatkerCuti($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if(empty($params['data'])) {
			$response['msg'] = "Tidak ada data untuk disimpan";
			return $response;
		}

		try {
			$this->db->trans_begin();

			foreach($params['data'] as $key => $row) {
				if($row['SAVE_ME'] == '1') {
					$userId = $this->session->userdata('userid');
					$this->db->set('MSU_LASTUPDATE', "SYSDATE", FALSE);
					$this->db->set('MSU_USERUPDATE', $userId);

					$kodeSatker = $row['KODE_SATKER'];
					$kodePegawai = $row['KODE_PEGAWAI'];

					$this->db->set('MST_PEGAWAI_MPG_KODE_TT_CUTI', $kodePegawai);
					$this->db->where('MSU_KODE', $kodeSatker);
					$this->db->update('MST_UNIT');
				}

			} // end of foreach

			if($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				$response = $this->dbGetListSatker($params['filter']);
				$response['status'] = TRUE;
				$response['msg'] = "Data berhasil disimpan.";

			} else {
				$this->db->trans_rollback()();
				$response['msg'] = "Terjadi kesalahan saat menyimpan data.";
			}

		} catch(Exception $e) {
			$response['msg'] = "Terjadi kesalahan saat menyimpan data.<br> " . $e->getMessage();
		}

		return $response;
	}
}

/*
 * End of file setting_atasan_langsung_cuti_model.php
 * Location: /application/modules/sdm/models/
 */