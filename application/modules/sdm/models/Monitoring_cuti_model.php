<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Monitoring_cuti_model extends MY_Model {

	public function __construct() {
		parent::__construct();

		$this->db = $this->load->database('sdm', true);
		//$this->db->commit_mode = OCI_NO_AUTO_COMMIT;
		
	}
	
	public function dbSimpanStatus($params) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!',
			'data' => array()
		);
		
		$dataCuti = $params['dataCuti'];
		$dataMonitoring = $params['dataMonitoring'];

		try {
			$this->db->trans_begin();

			// data cuti
			$trId = $dataCuti['TR_ID'];
			$trIdAbsensiPegawai = $dataCuti['TAP_ID'];
			$kodePegawai = $dataCuti['KODE_PEGAWAI'];
			$namaPegawai = $dataCuti['NAMA_PEGAWAI'];
			$tanggalMulai = $dataCuti['TANGGAL_MULAI'];
			$tanggalSelesai = $dataCuti['TANGGAL_SELESAI'];
			$kodeJenisCuti = $dataCuti['KODE_JENIS_CUTI'];
			$keteranganCuti = $dataCuti['KETERANGAN'];

			// data monitoring
			$jenisStatus = $dataMonitoring['jenisStatus']; // acceptable params: datang | setuju_dir | umpan_balik
			$nilaiStatus = '1'; // 0: unchecked | 1: checked
			$tanggalStatus = $dataMonitoring['tanggalStatus'];

			$user = $this->session->userdata('userid');

			$msg = "Tidak ada data yang diupdate.";
			if($jenisStatus == 'datang') {
				$this->db->set("TUC_IS_BERKAS_SAMPAI_SDM", $nilaiStatus);
				$this->db->set("TUC_TGL_BERKAS_SAMPAI_SDM", "TO_DATE('$tanggalStatus' , 'DD-MM-YYYY')", FALSE);
				$this->db->set("TUC_USER_TERIMA_BERKAS_SDM", $user);
				
				$msg = "Data <b>berkas sampai</b> berhasil disimpan.";
			} else if($jenisStatus == 'setuju_dir') {
				$this->db->set("TUC_IS_BERKAS_SETUJU_DIR", $nilaiStatus);
				$this->db->set("TUC_TGL_BERKAS_SETUJU_DIR", "TO_DATE('$tanggalStatus' , 'DD-MM-YYYY')", FALSE);
				
				$msg = "Data <b>berkas disetujui direktur</b> berhasil disimpan.";
			} else if($jenisStatus == 'umpan_balik') {
				$this->db->set("TUC_IS_FEEDBACK_TERIMA", $nilaiStatus);
				$this->db->set("TUC_TGL_FEEDBACK_TERIMA", "TO_DATE('$tanggalStatus' , 'DD-MM-YYYY')", FALSE);
				$this->db->set("TUC_USER_TERIMA_FEEDBACK", $user);
				
				$msg = "Data <b>berkas <i>feedback</i></b> berhasil disimpan.";
			} else {
				// do nothing
			}

			$this->db->where("TUC_ID", $trId);
			$this->db->update("TRANS_USULAN_CUTI");

			// simpan transaksi
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$response['status'] = FALSE;
				$response['msg'] = "Terjadi kesalahan saat menyimpan data cuti pegawai <b>$namaPegawai</b>. Sistem <i>rollback.</i>.";

			} else {
				$this->db->trans_commit();
				$response['status'] = TRUE;
				$response['msg'] = $msg;
			}

		} catch(Exception $e) {
			$response['msg'] = "Terjadi kesalahan (Exception: " . $e->getMessage() . ").";
		}

		return $response;
	}

}

/*
 * End of file monitoring_cuti_model.php
 * Location: /application/modules/sdm/models/
 */