<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_periksa_darah_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}

	public function dbGetDataDropdownUptd() {
		$this->db->select('muptd_kode AS "id",
                   muptd_nama AS "text",
                   ref_propinsi_rpr_kode AS "propinsiKode",
                   ref_kotakab_rko_kode AS "kotaKode"', 
                   FALSE);

		$this->db->from('mst_uptd');
		$this->db->where("muptd_isaktif", "1");
		$query = $this->db->get();

		return $query;
	}

	public function dbGetDataDropdownJenisDarah($filterByColumns = array()) {
		$this->db->select('rjdrh_kode AS "id", rjdrh_nama AS "text"', FALSE);
		$this->db->from('ref_jenis_darah');
		$this->db->where('rjdrh_isaktif', '1');


		if (!empty($filterByColumns)) {
			foreach ($filterByColumns as $row) {

				if (!empty($row['type'])) {
					$type = $row['type'];
				} else {
					$type = 'and';
				}

				if (strtolower($type) == 'and') {
					$this->db->where($row['column'], $row['value']);
				} else if (strtolower($type) == 'or') {
					$this->db->or_where($row['column'], $row['value']);
				}
			}
		}

		$this->db->order_by("LOWER(rjdrh_nama)", "ASC");
		$query = $this->db->get();

		return $query;
	}

	public function dbGetDataDokterUptd() {

		$query = $this->db->query('
                    SELECT  mpg_kode AS "id",
                            COALESCE(mpg_gelar_depan || \' \', \'\') || INITCAP(mpg_nama) || CASE WHEN mpg_gelar_belakang IS NOT NULL THEN \', \' || mpg_gelar_belakang ELSE \'\' END AS "text"
                    FROM mst_pegawai
                    WHERE TRIM(mpg_isaktif) = \'1\'
                          AND TRIM(mpg_tipe_pegawai) = \'1\'
                    ORDER BY mpg_nama
                ');

		return $query;
	}

	public function dbGetDataPegByUserId($userId) {
		$query = $this->db->query("
		    SELECT 
		        COALESCE(mp.mpg_gelar_depan || ' ', '') ||
		        INITCAP(mp.mpg_nama) ||
		        CASE 
		            WHEN mp.mpg_gelar_belakang IS NOT NULL 
		            THEN ', ' || mp.mpg_gelar_belakang 
		            ELSE '' 
		        END AS \"namaLengkap\",
		        mp.mpg_kode AS \"kodePegawai\"
		    FROM mst_user mu
		    JOIN mst_pegawai mp 
		        ON mu.mst_peg_mpg_kode = mp.mpg_kode
		    WHERE mu_userid = '{$userId}'
		      AND mp.mpg_isaktif = '1'
		    GROUP BY 
		        mp.mpg_kode,
		        mp.mpg_nama,
		        mp.mpg_gelar_depan,
		        mp.mpg_gelar_belakang
		");

		$data['kodePegawai'] = '';
		$data['namaLengkap'] = '';

		if ($query->num_rows() > 0) {
			$data = $query->row_array();
		}

		return $data;
	}

	public function dbGetNamaPegawaiById($kodePegawai) {
		$query = $this->db->query("
		    SELECT 
		        COALESCE(mp.mpg_gelar_depan || ' ', '') ||
		        INITCAP(mp.mpg_nama) ||
		        CASE 
		            WHEN mp.mpg_gelar_belakang IS NOT NULL 
		            THEN ', ' || mp.mpg_gelar_belakang 
		            ELSE '' 
		        END AS \"namaLengkap\"
		    FROM mst_pegawai mp
		    WHERE mp.mpg_kode = '{$kodePegawai}'
		");


		$namaLengkap = '';
		if ($query->num_rows() > 0) {
			$namaLengkap = $query->row()->namaLengkap;
		}

		return $namaLengkap;
	}

	public function dbUpdateTransMedCheckPendonor($params = array()) {

		$statusDiterima = '0';
		if (!empty($params['statusDiterima']) && $params['statusDiterima'] == '1') {
			$statusDiterima = '1';
		}

		$userId = $this->session->userdata('userid');
		$dataUser = $this->dbGetDataPegByUserId($userId);
		$kodePegawaiLogin = $dataUser['kodePegawai'];
		$namaUser = $dataUser['namaLengkap'];
		$tglDonasiTerakhir = $params['tanggalDonasiTerakhir'];

		$namaDokterPemeriksa = '';
		if (!empty($params['dokterPemeriksa'])) {
			$kodePegawai = $params['dokterPemeriksa'];
			$namaDokterPemeriksa = $this->dbGetNamaPegawaiById($kodePegawai);
		}

		$this->db->set('tmcp_tgl_med_check', "SYSDATE", FALSE);
		$this->db->set('tmcp_jenis_donor', $params['jenisDonor']);
		$this->db->set('tmcp_is_luar_rs', $params['tempatTujuanDonor']);
		$this->db->set('tmcp_norm', $params['noRmPasien']);
		$this->db->set('tmcp_nama_pasien', $params['namaPasien']);
		$this->db->set('tmcp_nama_rs', $params['rsPenerima']);
		$this->db->set('tmcp_bb', $params['beratBadan']);
		$this->db->set('tmcp_tb', $params['tinggiBadan']);
		$this->db->set('ref_goldar_rgd_kode', $params['golonganDarahPeriksa']);
		$this->db->set('tmcp_rhesus', $params['rhesus']);
		$this->db->set('tmcp_tekanan_darah_atas', $params['sistole']);
		$this->db->set('tmcp_tekanan_darah_bawah', $params['diastole']);
		$this->db->set('tmcp_tgl_donasi_terakhir', "TO_DATE('$tglDonasiTerakhir', 'DD-MM-YYYY')", FALSE);
		$this->db->set('tmcp_donasi_ke', $params['donasiKe']);
		$this->db->set('tmcp_uptd_muptd_kode', $params['tempatDonasiTerakhir']);
		$this->db->set('mst_kel_donor_drh_mkdd_kd', $params['kelompokDonorDarah']);
		$this->db->set('mst_pegawai_mpg_kode_hb', $kodePegawaiLogin);
		$this->db->set('tmcp_nama_petugas_hb', $namaUser);
		$this->db->set('mst_pegawai_mpg_kode_aftap', "NULL", FALSE);
		$this->db->set('tmcp_nama_petugas_aftap', "NULL", FALSE);
		$this->db->set('mst_pegawai_mpg_kode_dkt', $params['dokterPemeriksa']);

		$this->db->set('tmcp_lastupdate', "SYSDATE", FALSE);
		$this->db->set('tmcp_userupdate', $userId);
		
		$statusApheresis = !empty($params['apheresis']) ? $params['apheresis'] : '0';
		$this->db->set('tmcp_status_apheresis', $statusApheresis);
		
		if($statusApheresis) {
			// status apheresis tidak divalidasi berdasarkan no barcode, karena sudah mendapat barcode dari pemeriksaan awal sebelum masuk aftap
			$this->db->set('tmcp_status_diterima', $statusDiterima);
		} else {
			$isEmptyBarcodeKantongDarah = empty($params['hiddenBarcodeKantongDarah']); // hanya dapat diubah jika barcode kosong -> belum ditransaksikan di aftap
			if ($isEmptyBarcodeKantongDarah) {
				$this->db->set('tmcp_status_diterima', $statusDiterima);
				$this->db->set('ref_alasan_rals_kode_med_check', $params['alasanDitolak']);
				$this->db->set('tmcp_alasan', $params['keteranganDitolak']);
			}
		}

		$this->db->set('tmcp_hb', $params['hb']);

		$isResiden = '0';
		if (isset($params['cbDokterResiden']) && $params['cbDokterResiden'] == '1') {
			$isResiden = '1';
			$namaDokterPemeriksa = $params['dokterResiden'];
		}
		$this->db->set('tmcp_is_resident', $isResiden);
		$this->db->set('tmcp_nama_petugas_dkt', $namaDokterPemeriksa);


		// jika apheresis dan parameter post barcodeKantongDarah masih kosong, lakukan update TMCP_STATUS_DITERIMA_LABU = '1'
		if ($statusApheresis) {
			$isEmptyBarcodeKantongDarah = empty($params['hiddenBarcodeKantongDarah']);
			if ($isEmptyBarcodeKantongDarah) {
				$this->db->set('tmcp_status_diterima_labu', '1');
			}
		}

		$this->db->where('tmcp_id', $params['hiddenTrIdPeriksaDarah']);
		$update = $this->db->update('trans_med_check_pendonor');

		return $update;
	}

	public function dbUpdateMstPendonor($params = array()) {
		$this->db->set('ref_goldar_rgd_kode', $params['golonganDarahPeriksa']);

		$this->db->where('mpd_no_kartu', $params['hiddenNoKartuDonorPeriksaDarah']);
		$update = $this->db->update('mst_pendonor_darah');

		return $update;
	}

	public function dbSimpanPeriksaDarah($postData) {
		$this->db->trans_begin();

		// jika apheresis, lakukan insert data ke TRANS_PENERIMAAN_LABU_DARAH, TPLD_TGL_PENERIMAAN = NULL, TPLD_STATUS_LABU = 6, TPLD_STATUS_LOKASI_LABU = 7, TPLD_STATUS_APHERESIS = 1
		if (!empty($postData['apheresis']) && $postData['apheresis'] == '1') {
			$isEmptyBarcodeKantongDarah = empty($postData['hiddenBarcodeKantongDarah']);
			if ($isEmptyBarcodeKantongDarah) {
				$insertTpld = $this->dbInsertTransPenerimaanLabuDarahApheresis($postData);
			} else {
				$updateTpld = $this->dbUpdateTransPenerimaanLabuDarahApheresis($postData);
			}
		} else {
			// jika bukan apheresis, cek apakah sudah pernah ada data di TRANS_PENERIMAAN_LABU_DARAH
			$this->db->select("tpld_id");
			$this->db->where('trans_med_checkup_tmcp_id', $postData['hiddenTrIdPeriksaDarah']);
			$queryCekExistLabuDarah = $this->db->get("TRANS_PENERIMAAN_LABU_DARAH");

			if ($queryCekExistLabuDarah->num_rows() > 0) {
				$updateTpld = $this->dbUpdateTransPenerimaanLabuDarahApheresis($postData);
			}
		}

		// jika apheresis dan parameter post barcodeKantongDarah masih kosong, lakukan update TMCP_STATUS_DITERIMA_LABU = '1'
		$this->dbUpdateTransMedCheckPendonor($postData);
		$this->dbUpdateMstPendonor($postData);

		if ($this->db->trans_status() == TRUE) {
			$this->db->trans_commit();

			return TRUE;
		} else {
			$this->db->trans_rollback();

			return FALSE;
		}
	}

	public function dbGetDataPendonorPeriksaDarahById($params) {

		$trIdPeriksaDarah = $params['trIdPeriksaDarah'];

		$this->load->model('uptd/trans_reg_donor_model');
		$addWhere = 'WHERE TMCP.TMCP_ID = \'' . $trIdPeriksaDarah . '\'';
		$sql = $this->trans_reg_donor_model->sql_list_data_donor($addWhere, array('trIdPeriksaDarah' => $trIdPeriksaDarah));

		$query = $this->db->query($sql);

		return $query;
	}

	public function dbGetAllGolongandarah() {
	    $this->db->select('rgd_kode AS "id",
	                       rgd_nama AS "text"', FALSE);
	    $this->db->from('ref_goldar');
	    $this->db->where('rgd_isaktif', '1');
	    $this->db->order_by('rgd_nourut', 'ASC');
	    $data = $this->db->get();

	    return $data;
	}


	public function dbGetAllKelompokDonorDarah() {
	    $query = $this->db->query("
	        SELECT 
	            mkdd.mkdd_kode AS \"id\",
	            mkdd.mkdd_nama AS \"text\"
	        FROM mst_kelompok_donor_darah mkdd
	        WHERE mkdd.mkdd_isaktif = '1'
	        ORDER BY LOWER(mkdd.mkdd_nama)
	    ");

	    return $query;
	}


	public function dbInsertTransPenerimaanLabuDarahApheresis($params) {
		$jenisDarah = $params['jenisDarah'];
		$userId = $this->session->userdata('userid');
		$statusApheresis = !empty($params['apheresis']) ? $params['apheresis'] : '0';
		
		$idTrans = $this->ora_get_sequence("SC_TRANS_PENERIMAAN_LABU");

		$this->db->set('tpld_id', $idTrans);
		$this->db->set('tpld_kode_labu', "(SELECT F_GET_NO_LABU_DARAH ('$jenisDarah', NULL, NULL) \"barcodeKantongDarah\" FROM DUAL)", FALSE);
		$this->db->set('ref_jenis_darah_rjdrh_kode', $jenisDarah);
		$this->db->set('tpld_status_penerimaan', "1"); // "1"= dari UPTD,"2"=Dari RS/Faskes lain
		$this->db->set('tpld_status_labu', "6"); // '"1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah' "5"=lain-lain, "6"=Apheresis'
		$this->db->set('tpld_status_lokasi_labu', "7"); // '"1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi' "6"=lain-lain, "7"= Apheresis'
		$this->db->set('tpld_tgl_penerimaan', "NULL", FALSE);
		$this->db->set('tpld_tgl_mutasi_terakhir', "SYSDATE", FALSE);
		$this->db->set('tpld_tgl_ed_labu', "NULL", FALSE);
		$this->db->set('tpld_insertdate', "SYSDATE", FALSE);
		$this->db->set('tpld_userinsert', $userId);
		$this->db->set('tpld_lastupdate', "SYSDATE", FALSE);
		$this->db->set('tpld_userupdate', $userId);
		$this->db->set('tpld_status_apheresis', $statusApheresis);
		$this->db->set('trans_med_checkup_tmcp_id', $params['hiddenTrIdPeriksaDarah']);

		$insert = $this->db->insert('trans_penerimaan_labu_darah');

		// get generated no barcode
		$this->db->select('tpld_kode_labu');
		$this->db->where('tpld_id', $idTrans);
		$getTpld = $this->db->get('TRANS_PENERIMAAN_LABU_DARAH');
		$barcodeKantongDarah = $getTpld->row()->TPLD_KODE_LABU;

		if (!$insert) {
			$msg = "Terjadi kesalahan saat proses simpan. Data pemeriksaan aftap belum disimpan. Silakan klik simpan lagi.";
		} else {
			$msg = 'Data pemeriksaan aftap berhasil disimpan.';
		}

		return array(
			'status' => $insert,
			'msg' => $msg,
			'trId' => $idTrans,
			'barcodeKantongDarah' => $barcodeKantongDarah
		);
	}

	public function dbUpdateTransPenerimaanLabuDarahApheresis($params) {
		$jenisDarah = $params['jenisDarah'];
		$userId = $this->session->userdata('userid');
		$statusApheresis = !empty($params['apheresis']) ? $params['apheresis'] : '0';

		$msg = '';

		$this->db->set('tpld_lastupdate', "SYSDATE", FALSE);
		$this->db->set('tpld_userupdate', $userId);
		//$this->db->set('tpld_status_apheresis', $statusApheresis);
		if (!empty($jenisDarah)) {
			$this->db->set('ref_jenis_darah_rjdrh_kode', $jenisDarah);
		}

		if (!$statusApheresis) {
			$this->db->set('tpld_is_batal', '1');
			$this->db->set('tpld_status_apheresis', '0');
			$this->db->set('tpld_bataldate', 'SYSDATE', FALSE);
			$this->db->set('tpld_userbatal', $userId);
		} else {
			$this->db->set('tpld_is_batal', "0");
			$this->db->set('tpld_status_apheresis', '1');
			$this->db->set('tpld_bataldate', "NULL", FALSE);
			$this->db->set('tpld_userbatal', "NULL", FALSE);
		}
		$this->db->where('trans_med_checkup_tmcp_id', $params['hiddenTrIdPeriksaDarah']);
		$update = $this->db->update('trans_penerimaan_labu_darah');

		if (!$update) {
			$msg = "Terjadi kesalahan saat proses simpan. Data pemeriksaan aftap belum disimpan. Silakan klik simpan lagi.";
		} else {
			$msg = 'Data pemeriksaan aftap berhasil disimpan.';
		}

		return array(
			'status' => $update,
			'msg' => $msg
		);
	}
	
	public function dbIsEditAllowed($params = array()) {
		$trIdPeriksaDarah = $params['hiddenTrIdPeriksaDarah'];
		
		$query = $this->db->query("
		    SELECT 
		        CASE 
		            WHEN (tpld.tpld_kode_labu IS NOT NULL 
		              AND tpld.tpld_tgl_penerimaan IS NOT NULL) 
		            THEN '1' 
		            ELSE '0' 
		        END AS \"sudahAftap\"
		    FROM trans_med_check_pendonor tmcp
		    JOIN (
		        SELECT 
		            ROW_NUMBER() OVER (
		                PARTITION BY trans_med_checkup_tmcp_id 
		                ORDER BY sub_tpld.tpld_id ASC
		            ) AS rn,
		            sub_tpld.*
		        FROM trans_penerimaan_labu_darah sub_tpld
		    ) tpld
		        ON tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
		       AND tpld.rn = 1
		    WHERE tmcp.tmcp_id = '$trIdPeriksaDarah'
		");

		
		if ($query->num_rows() > 0) {
			return $query->row_array();
		} else {
			$return = array(
				"sudahAftap" => FALSE
			);
			return $return;
		}		
	}

}

/*
 * End of file trans_periksa_darah_model.php
 * Location: /application/modules/uptd/models/
 */
