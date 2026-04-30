<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Batch_mutasi_pegawai_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('sdm', true);
	}

	function dbSimpan($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!',
		);
		
		$pegawai = $params['pegawai'];
		$satuanKerjaTujuan = $params['satuanKerjaTujuan'];
		$noSk = $params['noSk'];
		$tanggalMutasi = $params['tanggalMutasi'];
		$userId = $this->session->userdata('userid');

		$this->db->trans_begin();
		foreach ($pegawai as $row) {
			$kodePegawai = $row['kode_pegawai'];

			// update baris terakhir/terbaru dari tiap pegawai di TRANS_UNIT_PEGAWAI
			$update = $this->db->query("
				UPDATE TRANS_UNIT_PEGAWAI TUP
				SET TUP_TGL_SKAKHIR = TO_DATE('$tanggalMutasi', 'DD-MM-YYYY')-1,
					TUP_LASTUPDATE = SYSDATE,
					TUP_USERUPDATE = '$userId',
					TUP_ISAKTIF = '0'
				WHERE TUP_ID = (
					SELECT TUP_ID FROM (
						SELECT ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
							,SUB_TUP.*
						FROM TRANS_UNIT_PEGAWAI SUB_TUP
						WHERE SUB_TUP.TUP_TGL_SKMULAI IS NOT NULL
							AND SUB_TUP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
					) TUP WHERE TUP.RN = 1
				)
			");

			// insert data baru
			$this->db->set('TUP_ID', 'SC_TRANS_UNIT_PEGAWAI.NEXTVAL', FALSE);
			$this->db->set('MST_PEGAWAI_MPG_KODE', $row['kode_pegawai']);
			$this->db->set('MST_UNIT_MSU_KODE', $satuanKerjaTujuan);
			$this->db->set('TUP_NO_SK', $noSk);
			$this->db->set('TUP_TGL_SKMULAI',"TO_DATE('$tanggalMutasi', 'DD-MM-YYYY')", FALSE);
			$this->db->set('TUP_ISAKTIF', '1');
			$this->db->set('TUP_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->set('TUP_USERUPDATE', $userId);
			$this->db->set('TUP_TGL_SK_DITETAPKAN', 'SYSDATE', FALSE);
			$this->db->set('TUP_JENIS_PENUGASAN', '3');

			$this->db->insert("TRANS_UNIT_PEGAWAI");
		}

		if($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			$response['status'] = TRUE;
			$response['msg'] = "Batch data mutasi pegawai berhasil disimpan.";
		} else {
			$this->db->trans_rollback();
			$response['msg'] = "Terjadi kesalahan saat menyimpan data batch mutasi pegawai. Data mutasi pegawai belum disimpan.";
		}

		return $response;
	}
}

/*
 * End of file Batch_mutasi_pegawai_model.php
 * Location: /application/modules/sdm/models/
 */