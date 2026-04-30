<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_info_iku_ksm_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		
		$this->db = $this->load->database('sdm', true);
	}

	public function dbGetDataRiwayatIkuKsm($params = array()) {
		$bulan = $params['bulan'];
		$tahun = $params['tahun'];

		$addWhere = "";
		if(!empty($params['filterSmf'])) {
			$kodeSmf = $params['filterSmf'];
			$addWhere .= " AND MS.MSMF_KODE = '$kodeSmf'";
		}

		$query = $this->db->query("
			SELECT 
				TIIK_ID AS \"DT_RowId\"
				,TIIK_ID AS TR_ID
				,MS.MSMF_KODE AS KODE_KSM
				,MS.MSMF_NAMA AS NAMA_KSM
				,MSS.MSSMF_KODE AS KODE_SUB_KSM
				,NVL(MSS.MSSMF_NAMA, TIIK_NAMA_SUB_KSM) AS NAMA_SUB_KSM
				,TO_CHAR(TIIK.TIIK_BULAN, 'MM') AS BULAN
				,TO_CHAR(TIIK.TIIK_BULAN, 'YYYY') AS TAHUN
				,TO_CHAR(TIIK.TIIK_BULAN, 'MM-YYYY') AS TEXT_PERIODE
				,TO_CHAR(TIIK_TARGET, 'FM999G999G999G999') AS TARGET
				,TO_CHAR(TIIK_REG, 'FM999G999G999G999') AS REG
				,TO_CHAR(TIIK_CAPAIAN, 'FM999G999G999G999') AS CAPAIAN
				,TIIK_IKU || '%' AS IKU
				,TO_CHAR(TIIK_IKU_DIAKUI, 'FM990.00') AS IKU_DIAKUI
				,TO_CHAR(TIIK_IKU_NORMAL, 'FM990.00') AS IKU_NORMAL
			FROM TRANS_INFO_IKU_KSM TIIK
			LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = TIIK.MST_SMF_MSMF_KODE
			LEFT JOIN MST_SUB_SMF MSS ON MSS.MSSMF_KODE = TIIK.MST_SUB_SMF_MSSMF_KODE
			WHERE TO_CHAR(TIIK.TIIK_BULAN, 'MM-YYYY') = '$bulan-$tahun'
				$addWhere
		");

		return $query;

	}

	function dbSimpan($params = array()) {
		// pr($params);
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'data' => array()
		);

		$smf = $params['smf'];
		$subKsm = $params['subKsm'];
		$bulan = $params['bulan'];
		$tahun = $params['tahun'];
		$target = $params['target'];
		$reg = $params['reg'];
		$capaian = $params['capaian'];
		$iku = $params['iku'];
		$ikuDiakui = $params['ikuDiakui'];
		$ikuNormal = $params['ikuNormal'];
		$userId = $this->session->userdata('userid');

		$this->db->trans_begin();

		$this->db->set('TIIK_BULAN', "TO_DATE('$bulan-$tahun', 'MM-YYYY')", FALSE);
		$this->db->set('MST_SMF_MSMF_KODE', $smf);
		// $this->db->set('TIIK_NAMA_SUB_KSM', $namaSubKsm);
		$this->db->set('TIIK_TARGET', $target);
		$this->db->set('TIIK_REG', $reg);
		$this->db->set('TIIK_CAPAIAN', $capaian);
		$this->db->set('TIIK_IKU', $iku);
		$this->db->set('TIIK_IKU_DIAKUI', $ikuDiakui);
		$this->db->set('TIIK_IKU_NORMAL', $ikuNormal);
		$this->db->set('TIIK_INSERTDATE', 'SYSDATE', FALSE);
		$this->db->set('TIIK_USERINSERT', $userId);
		$this->db->set('TIIK_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TIIK_USERUPDATE', $userId);
		$this->db->set('MST_SUB_SMF_MSSMF_KODE', $subKsm);

		if(!empty($params['transId'])) {
			$transId = $params['transId'];
			$this->db->where('TIIK_ID', $transId);
			$this->db->update("TRANS_INFO_IKU_KSM");
		} else {
			$this->db->set('TIIK_ID', 'SC_TRANS_INFO_IKU_KSM.NEXTVAL', FALSE);
			$this->db->insert("TRANS_INFO_IKU_KSM");
		}

		if($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			$response['status'] = TRUE;
			$response['msg'] = "Data berhasil disimpan.";
		} else {
			$this->db->trans_rollback();
			$response['msg'] = "Terjadi kesalahan saat menyimpan data. Data belum disimpan.";
		}

		return $response;
	}
}

/*
 * End of file trans_info_iku_ksm_model.php
 * Location: /application/modules/sdm/models/
 */