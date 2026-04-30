<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_pemeriksaan_darah_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('uptd', true);
	}

	public function dbGetDataDropdownUptd() {
		$this->db->select('muptd_kode AS "id"
                , muptd_nama "text"
                , ref_propinsi_rpr_kode "propinsiKode"
                , ref_kotakab_rko_kode "kotaKode"
            ', FALSE);
		$this->db->from('mst_uptd');
		$this->db->where("muptd_isaktif", "1");
		$query = $this->db->get();

		return $query;
	}

	public function dbGetDataDropdownJenisDarah($filterByColumns = array()) {
		$this->db->select('rjdrh_kode AS "id"
                , rjdrh_nama "text"
            ', FALSE);
		$this->db->from('ref_jenis_darah');
		$this->db->where("rjdrh_isaktif", "1");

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

	public function dbGetAllGolongandarah() {
		$this->db->select('rgd_kode "id", rgd_nama "text"', FALSE);
		$this->db->from('ref_goldar');
		$this->db->where("rgd_isaktif", "1");
		$this->db->order_by("rgd_nourut", "ASC");
		$data = $this->db->get();

		return $data;
	}

	public function dbGetAllKelompokDonorDarah() {
		$query = $this->db->query('
					SELECT 	mkdd.mkdd_kode "id"
							,mkdd.mkdd_nama "text"
					FROM mst_kelompok_donor_darah mkdd
					WHERE mkdd.mkdd_isaktif = \'1\'
					ORDER BY LOWER(mkdd.mkdd_nama)			
				');

		return $query;
	}



	public function dbSimpanPeriksaDarah($postData) {
		// Validasi field yang diperlukan
		if (empty($postData['selectPegawai'])) {
			return FALSE; // Tidak bisa simpan jika nama petugas tidak dipilih
		}
		
		$this->db->trans_begin();

		/* apheresis
		// jika apheresis, lakukan insert data ke TRANS_PENERIMAAN_LABU_DARAH, TPLD_TGL_PENERIMAAN = NULL, TPLD_STATUS_LABU = 6, TPLD_STATUS_LOKASI_LABU = 7, TPLD_STATUS_APHERESIS = 1
		if (!empty($postData['apheresis']) && $postData['apheresis'] == '1') {
			$isEmptyBarcodeKantongDarah = empty($postData['hiddenBarcodeKantongDarah']);

			// jika apheresis dan parameter post barcodeKantongDarah masih kosong, lakukan update TMCP_STATUS_DITERIMA_LABU = '1'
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
		end of apheresis */

		$this->dbUpdateMstPendonor($postData);
		$updateResult = $this->dbUpdateTransMedCheckPendonor($postData);
		
		// Jika update gagal karena validasi, rollback dan return FALSE
		if ($updateResult === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		}

		if ($this->db->trans_status() == TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	public function dbInsertTransPenerimaanLabuDarahApheresis($params) {
		$jenisDarah = $params['jenisDarah'];
		$userId = $this->session->userdata('userid');
		$statusApheresis = !empty($params['apheresis']) ? $params['apheresis'] : '0';
		
		$idTrans = $this->ora_get_sequence("SC_TRANS_PENERIMAAN_LABU");

		$this->db->set('tpld_id', $idTrans);
		$this->db->set('tpld_kode_labu', "(SELECT f_get_no_labu_darah ('$jenisDarah', NULL, NULL) \"barcodeKantongDarah\")", FALSE);
		$this->db->set('ref_jenis_darah_rjdrh_kode', $jenisDarah);
		$this->db->set('tpld_status_penerimaan', "1"); // "1"= dari UPTD,"2"=Dari RS/Faskes lain
		$this->db->set('tpld_status_labu', "6"); // '"1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah' "5"=lain-lain, "6"=Apheresis'
		$this->db->set('tpld_status_lokasi_labu', "7"); // '"1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi' "6"=lain-lain, "7"= Apheresis'
		$this->db->set('tpld_tgl_penerimaan', "NULL", FALSE);
		$this->db->set('tpld_tgl_mutasi_terakhir', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tpld_tgl_ed_labu', "NULL", FALSE);
		$this->db->set('tpld_insertdate', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tpld_userinsert', $userId);
		$this->db->set('tpld_lastupdate', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tpld_userupdate', $userId);
		$this->db->set('tpld_status_apheresis', $statusApheresis);
		$this->db->set('trans_med_checkup_tmcp_id', $params['hiddenTrIdPeriksaDarah']);

		$insert = $this->db->insert('trans_penerimaan_labu_darah');

		// get generated no barcode
		$this->db->select('tpld_kode_labu');
		$this->db->where('tpld_id', $idTrans);
		$getTpld = $this->db->get('trans_penerimaan_labu_darah');
		$barcodeKantongDarah = $getTpld->row()->tpld_kode_labu;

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

		$this->db->set('tpld_lastupdate', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tpld_userupdate', $userId);
		//$this->db->set('tpld_status_apheresis', $statusApheresis);
		if (!empty($jenisDarah)) {
			$this->db->set('ref_jenis_darah_rjdrh_kode', $jenisDarah);
		}

		if (!$statusApheresis) {
			$this->db->set('tpld_is_batal', '1');
			$this->db->set('tpld_status_apheresis', '0');
			$this->db->set('tpld_bataldate', 'CURRENT_TIMESTAMP', FALSE);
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
	
	public function dbUpdateMstPendonor($params = array()) {
		$this->db->set('ref_goldar_rgd_kode', $params['golonganDarahPeriksa']);
		$rhesus = $params['rhesus']?? '';
		$this->db->set('mpd_rhesus', $rhesus);

		$this->db->where('mpd_no_kartu', $params['hiddenNoKartuDonorPeriksaDarah']);
		$update = $this->db->update('mst_pendonor_darah');
		return $update;
	}

	public function dbUpdateTransMedCheckPendonor($params = array()) {
		// Validasi kode pegawai
		if (empty($params['selectPegawai'])) {
			return FALSE; // Tidak bisa update jika nama petugas tidak dipilih
		}

		//pr($params); exit;
		
		$userId = $this->session->userdata('userid');
		$dataUser = $this->dbGetDataPegByUserId($userId);
		$kodePegawaiLogin = $dataUser['kodepegawai'];
		$namaUser = $dataUser['namalengkap'];

		if (!empty($params['tanggalDonasiTerakhir'])) {
			$tglDonasiTerakhir = date_reverse($params['tanggalDonasiTerakhir']);
			$this->db->set('tmcp_tgl_donasi_terakhir', $tglDonasiTerakhir);
		} else {
			$this->db->set('tmcp_tgl_donasi_terakhir', NULL);
		}
		$this->db->set('tmcp_donasi_ke', $params['donasiKe']);
		$this->db->set('tmcp_uptd_muptd_kode', $params['tempatDonasiTerakhir']);
		$this->db->set('mst_kel_donor_drh_mkdd_kd', $params['kelompokDonorDarah']);
		$this->db->set('tmcp_bb', $params['beratBadan']);
		$this->db->set('tmcp_tb', $params['tinggiBadan']);
		$this->db->set('tmcp_hb', $params['hb']);
		$this->db->set('ref_goldar_rgd_kode', $params['golonganDarahPeriksa']);
		$this->db->set('tmcp_rhesus', $params['rhesus']);
		$this->db->set('mst_pegawai_mpg_kode_hb', $params['selectPegawai']);
		$dataPegawai = $this->dbGetNamaPegByKode($params['selectPegawai']);

		// Validasi apakah data pegawai ditemukan
		if (empty($dataPegawai) || empty($dataPegawai['namalengkap'])) {
			return FALSE; // Data pegawai tidak valid
		}
		
		$namaPegawai = $dataPegawai['namalengkap'];
		$this->db->set('tmcp_nama_petugas_hb', $namaPegawai);
		$this->db->set('tmcp_no_lot_reagensia', $params['reagensiaGolonganDarah']);

		// Validate and convert date for reagensia golongan darah
		if (!empty($params['tanggalReagensiaGolonganDarah']) && strlen($params['tanggalReagensiaGolonganDarah']) == 10) {
			$tglReagensiaGolonganDarah = date_reverse($params['tanggalReagensiaGolonganDarah']);
			$this->db->set('tmcp_ed_lot_reagensia', $tglReagensiaGolonganDarah);
		} else {
			$this->db->set('tmcp_ed_lot_reagensia', NULL);
		}

		$this->db->set('tmcp_no_lot_reagen_rhesus', $params['reagensiaRhesus']);

		// Validate and convert date for reagensia rhesus
		if (!empty($params['tanggalReagensiaRhesus']) && strlen($params['tanggalReagensiaRhesus']) == 10) {
			$tglReagensiaRhesus = date_reverse($params['tanggalReagensiaRhesus']);
			$this->db->set('tmcp_ed_lot_reagen_rhesus', $tglReagensiaRhesus);
		} else {
			$this->db->set('tmcp_ed_lot_reagen_rhesus', NULL);
		}

		// 02-09-2025: update TMCP_TGL_MED_CHECK ditambahkan atas permintaan UPTD
		$this->db->set('tmcp_tgl_med_check', "CURRENT_TIMESTAMP", FALSE);

		/*$statusDiterima = '0';
		if (!empty($params['statusDiterima']) && $params['statusDiterima'] == '1') {
			$statusDiterima = '1';
		}
		$this->db->set('tmcp_tgl_med_check', "SYSDATE", FALSE);
		$this->db->set('tmcp_jenis_donor', $params['jenisDonor']);
		$this->db->set('tmcp_is_luar_rs', $params['tempatTujuanDonor']);
		$this->db->set('tmcp_norm', $params['noRmPasien']);
		$this->db->set('tmcp_nama_pasien', $params['namaPasien']);
		$this->db->set('tmcp_nama_rs', $params['rsPenerima']);
		$this->db->set('tmcp_tekanan_darah_atas', $params['sistole']);
		$this->db->set('tmcp_tekanan_darah_bawah', $params['diastole']);
		$this->db->set('mst_pegawai_mpg_kode_aftap', "NULL", FALSE);
		$this->db->set('tmcp_nama_petugas_aftap', "NULL", FALSE);
		$this->db->set('mst_pegawai_mpg_kode_dkt', $params['dokterPemeriksa']);

		$namaDokterPemeriksa = '';
		if (!empty($params['dokterPemeriksa'])) {
			$kodePegawai = $params['dokterPemeriksa'];
			$namaDokterPemeriksa = $this->dbGetNamaPegawaiById($kodePegawai);
		}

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
		}*/

		$this->db->set('tmcp_lastupdate', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tmcp_userupdate', $userId);

		$this->db->where('tmcp_id', $params['hiddenTrIdPeriksaDarah']);
		$update = $this->db->update('trans_med_check_pendonor');

		return $update;
	}

	public function dbGetDataPegByUserId($userId) {
		$query = $this->db->query("select trim(concat(mp.mpg_gelar_depan,' ',mp.mpg_nama,' ',mp.mpg_gelar_belakang)) as namaLengkap
                            , mp.mpg_kode kodePegawai
                    from mst_user mu
                    join mst_pegawai mp on mu.mst_peg_mpg_kode = mp.mpg_kode
                    where mu_userid ='{$userId}'
                            and mp.mpg_isaktif = '1'
                    group by mp.mpg_kode
                            ,mp.mpg_nama
							,mp.mpg_gelar_depan
							,mp.mpg_gelar_belakang
                ");

		$data['kodePegawai'] = '';
		$data['namaLengkap'] = '';

		if ($query->num_rows() > 0) {
			$data = $query->row_array();
		}

		return $data;
	}

	public function dbGetNamaPegByKode($kode) {
		$query = $this->db->query("select trim(concat(mp.mpg_gelar_depan,' ',mp.mpg_nama,' ',mp.mpg_gelar_belakang)) as namaLengkap
                    from mst_pegawai mp
                    where mp.mpg_kode = '{$kode}'
                ");
		$data['namaLengkap'] = '';
		if ($query->num_rows() > 0) {
			$data = $query->row_array();
		}
		return $data;
	}

	public function dbGetNamaPegawaiById($kodePegawai) {
		$query = $this->db->query("select trim(concat(mp.mpg_gelar_depan,' ',mp.mpg_nama,' ',mp.mpg_gelar_belakang)) as namaLengkap
                    from mst_pegawai mp
                    where mp.mpg_kode = '{$kodePegawai}'
                ");

		$namaLengkap = '';
		if ($query->num_rows() > 0) {
			$namaLengkap = $query->row()->namaLengkap;
		}

		return $namaLengkap;
	}

	public function dbGetDataPendonorPeriksaDarahById($params) {

		$trIdPeriksaDarah = $params['trIdPeriksaDarah'];
		$noKartuDonor = $params['noKartuDonor'];

		$this->load->model('uptd/trans_reg_donor_model');
		$addWhere = "where tmcp.tmcp_id = '" . $trIdPeriksaDarah . "'";
		$sql = $this->trans_reg_donor_model->sqlListDataDonor($addWhere, array('tr_id_periksa_darah' => $trIdPeriksaDarah, 'no_kartu_donor' => $noKartuDonor));

		$query = $this->db->query($sql);
		return $query;
	}

	public function dbIsEditAllowed($params = array()) {
		$trIdPeriksaDarah = $params['hiddenTrIdPeriksaDarah'];

		$sql = "
				SELECT	tmcp.tmcp_id,
						tpld.tpld_id,
						tpld.tpld_kode_labu,
						tpld.tpld_tgl_penerimaan,
						tpld.tpld_status_apheresis,
						tpld.tpld_no_bed_donor,
						tpld.tpld_durasi_aftap,
						tpld.tpld_is_batal,
						CASE
							-- Untuk non-apheresis: cek jika tpld_kode_labu dan tpld_tgl_penerimaan terisi dan bukan apheresis
							WHEN (tpld.tpld_status_apheresis = '0' OR tpld.tpld_status_apheresis IS NULL)
								 AND tpld.tpld_kode_labu IS NOT NULL
								 AND tpld.tpld_tgl_penerimaan IS NOT NULL
							THEN '1'
							-- Untuk apheresis: cek jika sudah diisi data aftap (no_bed_donor atau durasi_aftap)
							WHEN tpld.tpld_status_apheresis = '1'
								 AND (tpld.tpld_no_bed_donor IS NOT NULL OR tpld.tpld_durasi_aftap IS NOT NULL)
							THEN '1'
							ELSE '0'
						END as \"sudahAftap\"
				FROM trans_med_check_pendonor tmcp
				LEFT JOIN (
						SELECT  ROW_NUMBER()
								OVER (PARTITION BY trans_med_checkup_tmcp_id ORDER BY sub_tpld.tpld_id ASC) AS rn
								, sub_tpld.*
						FROM trans_penerimaan_labu_darah sub_tpld
						WHERE COALESCE(sub_tpld.tpld_is_batal, '0') = '0'
				) tpld ON tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id AND tpld.rn = 1
				WHERE tmcp.tmcp_id = '$trIdPeriksaDarah'
				";

		$query = $this->db->query($sql);

		if ($query->num_rows() > 0) {
			$result = $query->row_array();

			// Debug log
			log_message('debug', 'dbIsEditAllowed - tmcp_id: ' . $result['tmcp_id'] .
						', tpld_id: ' . ($result['tpld_id'] ?? 'NULL') .
						', tpld_kode_labu: ' . ($result['tpld_kode_labu'] ?? 'NULL') .
						', tpld_tgl_penerimaan: ' . ($result['tpld_tgl_penerimaan'] ?? 'NULL') .
						', tpld_status_apheresis: ' . ($result['tpld_status_apheresis'] ?? 'NULL') .
						', tpld_no_bed_donor: ' . ($result['tpld_no_bed_donor'] ?? 'NULL') .
						', tpld_durasi_aftap: ' . ($result['tpld_durasi_aftap'] ?? 'NULL') .
						', sudahAftap: ' . $result['sudahAftap']);

			// Jika sudahAftap = '1' atau TRUE, berarti tidak boleh edit
			if ($result['sudahAftap'] == '1') {
				return array("sudahAftap" => TRUE);
			} else {
				return array("sudahAftap" => FALSE);
			}
		} else {
			log_message('debug', 'dbIsEditAllowed - No rows found for tmcp_id: ' . $trIdPeriksaDarah);
			return array("sudahAftap" => FALSE);
		}
	}

}

/*
 * End of file trans_pemeriksaan_darah_model.php
 * Location: /application/modules/uptd/models/
 */