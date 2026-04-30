<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Monitoring_pengajuan_kredensial_model extends MY_Model {
	private $userSupervisorCuti;
	private $kodeStatusPegawaiPns;
	private $kodeStatusPegawaiCpns;
	private $kodeStatusPegawaiP3k;
	public $arrCutiTanpaEsign;

	public function __construct() {
		parent::__construct();
		
		// perlu pengecekan library session -> dipanggil oleh sign_callback_model.php (tidak menggunakan session)
		if (!class_exists('Session')) {
			$this->load->library('session');
		}

		// $cuti_db_trans untuk keperluan transaksi insert: 
		// dbInsertDetTransUsulanCuti dipanggil di trans_pengajuan_cuti_model agar bisa rollback
		$cuti_db_trans = $this->session->tempdata("cuti_db_trans");

		if(isset($cuti_db_trans)) {
			$this->db = $cuti_db_trans;
		} else {
			$this->db = $this->load->database('sdm', TRUE);
		}

		$this->kodeStatusPegawaiPns = STATUS_PNS;
		$this->kodeStatusPegawaiCpns = STATUS_CPNS;
		$this->kodeStatusPegawaiP3k = STATUS_P3K;

		$this->userSupervisorCuti = explode("|", USER_SUPERVISOR_CUTI);
		$this->arrCutiTanpaEsign = ARR_CUTI_TANPA_ESIGN;
		
	}

	public function submitPersetujuanKredensial($post= array()) {
		$response = array(
			'status' => FALSE,
			'msg' => '',
		);

		$data = $post['dataKredensial'];
		$status = TRUE;

		$this->db->trans_start();
		if (count($data) > 0){
		 	$idPengajuanSK = $this->ora_get_guid();
		 	$this->db->set('TPSKK_ID', $idPengajuanSK);	
		 	$this->db->set('TPSKK_NO', 'test_no_pengajuan_sk');
		 	$this->db->set('TPSKK_TANGGAL', 'SYSDATE', FALSE);		
		 	$this->db->set('TPSKK_INSERTDATE','SYSDATE', FALSE);
		 	$this->db->set('TPSKK_USERINSERT', $this->session->userdata('userid'));
		 	$this->db->set('TPSKK_LASTUPDATE', 'SYSDATE', FALSE);
		 	$this->db->set('TPSKK_USERUPDATE', $this->session->userdata('userid'));
		 	$this->db->insert('TRANS_PENGAJUAN_SK_KREDENSIAL');

		 	if ($this->db->affected_rows() < 1) {
		 		$status = FALSE;
			} else {
				foreach ($data as $row) {
					$this->db->set('TPE_IS_PENGAJUAN_SK_SDM', '1');
					$this->db->set('TPE_TANGGAL_PENGAJUAN_SK_SDM', 'SYSDATE', FALSE);
					$this->db->set('MST_PEGAWAI_MPG_KODE_AJU', $post['MPG_KODE']);
					$this->db->set('TPE_NO_SURAT_BATCH_PENGAJUAN', 'test_no_battch');
					$this->db->where('TPE_ID', $row['TPE_ID']);
					$this->db->update('TRANS_PENGAJUAN_EKREDENSIAL');

					if ($this->db->affected_rows() < 1) {
						$status = FALSE;
					}
				}
			}
			
		} else {
			$response['msg'] .= 'Tidak ada data kredensial yang dikirim';
		}

        if ($this->db->trans_status() === TRUE && empty($response['msg']) && $status === TRUE) {
			$this->db->trans_commit();
			$response['msg'] .= 'Data berhasil disimpan/diubah.';
			$response['status'] = TRUE;
		} else {
			$this->db->trans_rollback();
			$response['msg'] .= 'Data gagal disimpan/diubah.';
		}
		return $response;
    }
}

/*
 * End of file trans_approval_cuti_model.php
 * Location: /application/modules/sdm/models/
 */