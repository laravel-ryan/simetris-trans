<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_pemeriksaan_dokter_model extends MY_Model {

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
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!',
		);

		$this->db->trans_begin();

		
		// jika apheresis, lakukan insert data ke TRANS_PENERIMAAN_LABU_DARAH, TPLD_TGL_PENERIMAAN, TPLD_STATUS_LABU = 6, TPLD_STATUS_LOKASI_LABU = 7, TPLD_STATUS_APHERESIS = 1
		if (!empty($postData['apheresis']) && $postData['apheresis'] == '1') {
			if(empty($postData['jenisDarah'])) {
				$response['msg'] = "Jenis darah apheresis belum diisi. Silakan lengkapi isian untuk dapat melanjutkan proses simpan.";

				return $response;
			}
			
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
			$queryCekExistLabuDarah = $this->db->get("trans_penerimaan_labu_darah");

			if ($queryCekExistLabuDarah->num_rows() > 0) {
				$updateTpld = $this->dbUpdateTransPenerimaanLabuDarahApheresis($postData);
			}
		}
		

		//$this->dbUpdateMstPendonor($postData);
		$this->dbUpdateTransMedCheckPendonor($postData);

		if ($this->db->trans_status() == TRUE) {
			$this->db->trans_commit();

			$response['status'] = TRUE;
			$response['msg'] = '';

			if ($postData['aksi'] == 'create') {
				$response['msg'] = 'Data pemeriksaan dokter berhasil disimpan.';
			} else if ($postData['aksi'] == 'update') {
				$response['msg'] = 'Data pemeriksaan dokter berhasil diubah.';
			}

			$statusDiterima = '0';
			if (!empty($postData['statusDiterima']) && $postData['statusDiterima'] == '1') {
				$statusDiterima = '1';
			}

			if(!$statusDiterima) {
				$this->load->model('uptd/trans_reg_donor_model');
				$validateCekal = $this->trans_reg_donor_model->validateCekalPendonor($postData['hiddenNoKartuDonorPeriksaDarah']);
				if(!$validateCekal['status']) {
					$response['msg'] .= '<br>' . $validateCekal['msg'];
				}
			}

		} else {
			$this->db->trans_rollback();
			$response['msg'] = 'Terjadi kesalahan saat proses simpan. Data pemeriksaan darah belum disimpan.';			
		}

		return $response;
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
		$this->db->set('tpld_tgl_penerimaan', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tpld_tgl_mutasi_terakhir', "CURRENT_TIMESTAMP", FALSE);
		$sqlHitungEd = "
			(SELECT 
				CASE 
					WHEN rjdrh_jenis_waktu = '1' 
						THEN CURRENT_TIMESTAMP + (COALESCE(rjdrh_masa_ed, 0) || ' hours')::interval
					WHEN rjdrh_jenis_waktu = '2' 
						THEN CURRENT_TIMESTAMP + (COALESCE(rjdrh_masa_ed, 0) || ' days')::interval
					WHEN rjdrh_jenis_waktu = '3'
						THEN CURRENT_TIMESTAMP + (COALESCE(rjdrh_masa_ed, 0) || ' months'::text)::interval
					ELSE NULL	
				END AS ED
			FROM ref_jenis_darah rjd
			WHERE rjd.rjdrh_kode = '$jenisDarah')
		";

		$this->db->set('tpld_tgl_ed_labu', $sqlHitungEd, FALSE);
		$this->db->set('tpld_insertdate', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tpld_userinsert', $userId);
		$this->db->set('tpld_lastupdate', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tpld_userupdate', $userId);
		$this->db->set('tpld_status_apheresis', $statusApheresis);
		$this->db->set('trans_med_checkup_tmcp_id', $params['hiddenTrIdPeriksaDarah']);
	$this->db->set('tpld_is_ppk_lain', '0');
	$this->db->set('tpld_is_batal', '0');
	$this->db->set('tpld_status_release', '0');
	$this->db->set('tpld_is_for_fractionation', '0');

		$dataDonor = $params['dataDonor'];
		$golongan_darah_kode = $dataDonor['golongan_darah_kode'];
		$rhesus = $dataDonor['rhesus'];

		$this->db->set('ref_goldar_rgd_kode', $golongan_darah_kode);
		$this->db->set('tpld_rhesus', $rhesus);
		$this->db->set('ref_jns_kant_uptd_rjku_kode', $params['SaranKantongDarah']);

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

		$this->db->where('mpd_no_kartu', $params['hiddenNoKartuDonorPeriksaDarah']);
		$update = $this->db->update('mst_pendonor_darah');

		return $update;
	}

	public function dbUpdateTransMedCheckPendonor($params = array()) {
		$userId = $this->session->userdata('userid');
		$dataUser = $this->dbGetDataPegByUserId($userId);
		$kodePegawaiLogin = $dataUser['kodePegawai'];
		$namaUser = $dataUser['namaLengkap'];
		
		/*$tglDonasiTerakhir = $params['tanggalDonasiTerakhir'];
		$this->db->set('tmcp_tgl_donasi_terakhir', "TO_DATE('$tglDonasiTerakhir', 'DD-MM-YYYY')", FALSE);
		$this->db->set('tmcp_donasi_ke', $params['donasiKe']);
		$this->db->set('tmcp_uptd_muptd_kode', $params['tempatDonasiTerakhir']);
		$this->db->set('mst_kel_donor_drh_mkdd_kd', $params['kelompokDonorDarah']);
		$this->db->set('tmcp_bb', $params['beratBadan']);
		$this->db->set('tmcp_tb', $params['tinggiBadan']);
		$this->db->set('tmcp_hb', $params['hb']);
		$this->db->set('ref_goldar_rgd_kode', $params['golonganDarahPeriksa']);
		$this->db->set('tmcp_rhesus', $params['rhesus']);
		$this->db->set('mst_pegawai_mpg_kode_hb', $params['selectpegawai']);
		$dataPegawai = $this->dbGetNamaPegByKode($params['selectpegawai']);
		$namaPegawai = $dataPegawai['namaLengkap'];
		$this->db->set('tmcp_nama_petugas_hb', $namaPegawai);*/

		$statusDiterima = '0';
		if (!empty($params['statusDiterima']) && $params['statusDiterima'] == '1') {
			$statusDiterima = '1';
		}
		// 02-09-2025: update TMCP_TGL_MED_CHECK dimatikan atas permintaan UPTD
		// sudah diisi di transaksi pemeriksaan darah (pemeriksaan Hb). tidak perlu diupdate karena digunakan sebagai penanda pemeriksaan Hb
		//$this->db->set('tmcp_tgl_med_check', "SYSDATE", FALSE); 

		$this->db->set('tmcp_jenis_donor', $params['jenisDonor']);
		$this->db->set('tmcp_is_luar_rs', $params['tempatTujuanDonor']);
		$this->db->set('tmcp_norm', str_replace('.', '', $params['noRmPasien']));
		$this->db->set('tmcp_nama_pasien', $params['namaPasien']);
		$this->db->set('tmcp_nama_rs', $params['rsPenerima']);
		$this->db->set('tmcp_tekanan_darah_atas', $params['sistole'] !== '' ? $params['sistole'] : null);
		$this->db->set('tmcp_tekanan_darah_bawah', $params['diastole'] !== '' ? $params['diastole'] : null);
		$this->db->set('mst_pegawai_mpg_kode_aftap', "NULL", FALSE);
		$this->db->set('tmcp_nama_petugas_aftap', "NULL", FALSE);
		$this->db->set('mst_pegawai_mpg_kode_dkt', $params['dokterPemeriksa']);
		$this->db->set('ref_jns_kant_uptd_rjku_kode', $params['SaranKantongDarah']);
		$this->db->set('tmcp_anamnesa', $params['Anamneses']);

		$namaDokterPemeriksa = '';
		if (!empty($params['dokterPemeriksa'])) {
			$kodePegawai = $params['dokterPemeriksa'];
			$namaDokterPemeriksa = $this->dbGetNamaPegawaiById($kodePegawai);
		}

		$statusApheresis = !empty($params['apheresis']) ? $params['apheresis'] : '0';
		$this->db->set('tmcp_status_apheresis', $statusApheresis, false);
		
		if($statusApheresis) {
			// status apheresis tidak divalidasi berdasarkan no barcode, karena sudah mendapat barcode dari pemeriksaan awal sebelum masuk aftap
			$this->db->set('tmcp_status_diterima', $statusDiterima);
		} else {
			$isEmptyBarcodeKantongDarah = empty($params['hiddenBarcodeKantongDarah']); // hanya dapat diubah jika barcode kosong -> belum ditransaksikan di aftap
			if ($isEmptyBarcodeKantongDarah) {
				$this->db->set('tmcp_status_diterima', $statusDiterima);
				$this->db->set('ref_alasan_rals_kode_med_check', $params['alasanDitolak']);
				$this->db->set('tmcp_alasan', $params['keteranganDitolak']);
				#n_n
				$this->db->set("ref_als_cekal_dnr_drh_racdd_kd", $params['selectAlasanCekal']);
				$this->db->set("tmcp_is_cekal_permanen", $params['hiddenIsCekalPermanen']);
				$this->db->set("tmcp_jml_hari_cekal", $params['hiddenLamaCekal'] !== '' ? $params['hiddenLamaCekal'] : null);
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
		}

		$this->db->set('tmcp_lastupdate', "CURRENT_DATE", FALSE);
		$this->db->set('tmcp_userupdate', $userId);

		$this->db->where('tmcp_id', $params['hiddenTrIdPeriksaDarah']);
		$update = $this->db->update('trans_med_check_pendonor');

		return $update;
	}

	public function dbGetDataPegByUserId($userId) {
		$query = $this->db->query('
                    SELECT COALESCE(mp.mpg_gelar_depan || \' \', \'\') || INITCAP(mp.mpg_nama) || CASE WHEN mp.mpg_gelar_belakang IS NOT NULL THEN \', \' || mp.mpg_gelar_belakang ELSE \'\' END AS "namaLengkap"
							, mp.mpg_kode "kodePegawai"
					FROM mst_user mu
					JOIN mst_pegawai mp ON mu.mst_peg_mpg_kode = mp.mpg_kode
					WHERE mu_userid =\'' . $userId . '\'
							AND mp.mpg_isaktif = \'1\'
					GROUP BY mp.mpg_kode
							,mp.mpg_nama
							,mp.mpg_gelar_depan
							,mp.mpg_gelar_belakang
                ');

		$data['kodePegawai'] = '';
		$data['namaLengkap'] = '';

		if ($query->num_rows() > 0) {
			$data = $query->row_array();
		}

		return $data;
	}

	public function dbGetNamaPegByKode($kode) {
		$query = $this->db->query('
                    SELECT COALESCE(mp.mpg_gelar_depan || \' \', \'\') || INITCAP(mp.mpg_nama) || CASE WHEN mp.mpg_gelar_belakang IS NOT NULL THEN \', \' || mp.mpg_gelar_belakang ELSE \'\' END AS "namaLengkap"
					FROM mst_pegawai mp
					WHERE mp.mpg_kode = \'' . $kode . '\'
                ');
		$data['namaLengkap'] = '';
		if ($query->num_rows() > 0) {
			$data = $query->row_array();
		}
		return $data;
	}

	public function dbGetNamaPegawaiById($kodePegawai) {
		$query = $this->db->query('
                    SELECT COALESCE(mp.mpg_gelar_depan || \' \', \'\') || INITCAP(mp.mpg_nama) || CASE WHEN mp.mpg_gelar_belakang IS NOT NULL THEN \', \' || mp.mpg_gelar_belakang ELSE \'\' END AS "namaLengkap"
					FROM mst_pegawai mp
					WHERE mp.mpg_kode =\'' . $kodePegawai . '\'
                ');

		$namaLengkap = '';
		if ($query->num_rows() > 0) {
			$namaLengkap = $query->row()->namaLengkap;
		}

		return $namaLengkap;
	}

	public function dbGetDataPendonorPeriksaDarahById($params) {
		$trIdPeriksaDarah = $params['trIdPeriksaDarah'];

		$this->load->model('uptd/trans_reg_donor_model');
		$addWhere = 'where tmcp.tmcp_id = \'' . $trIdPeriksaDarah . '\'';
		$sql = $this->trans_reg_donor_model->sqlListDataDonor($addWhere, array('tr_id_periksa_darah' => $trIdPeriksaDarah));

		$query = $this->db->query($sql);
		return $query;
	}
	function getAmnamnesaDonor($noRegDonorOnline) {
        $this->db->select('*');
	$this->db->where('tip.trans_req_donor_darah_trdd_id', $noRegDonorOnline);
        $this->db->where('mst_tab_utm_mtu_kode', TAB_UTAMA_DONOR_DARAH_ONLINE);
	$this->db->order_by('tip.tip_urutan_isian');
	$res = $this->db->get('trans_isian_pasien tip')->result();        
        return $res;
    }

	public function dbGetDataLabuDarahSampelApheresis($params = array()) {

		$barcodeKantongDarah = $params['barcodeKantongDarah'];

		$sql = $this->db->query('
			SELECT  tpld.tpld_kode_labu "barcodeKantongDarah"
				,upper(tpld.tpld_kode_fisik) "noKantongDarah"
				,tpld.tpld_id "trIdPenerimaanLabuDarah"
				,rg.rgd_nama "golonganDarahNama"
				,tmcp.tmcp_rhesus "rhesusKode"
				,case
					when tmcp.tmcp_rhesus = \'1\' then
						\'POSITIF (+)\'
					else
						\'NEGATIF (-)\'
				end as "rhesus"
				,rjd.rjdrh_nama "jenisDarahNama"
				,case 
					when tpld.tpld_status_apheresis != \'1\' then
						tpld.ref_volume_labu_drh_rvlb_kd 
					else
						\'\' || tpld.tpld_volume_lain
				end "volumeLabuDarah"
				,substr(mpd.mpd_nama_pendonor, 1, 50) as "namaDonor"
				,to_char(mpd.mpd_tgl_lhr, \'DD-MM-YYYY\') AS "tglLahir"
				,to_char(tmcp.tmcp_tgl_registrasi, \'DD-MM-YYYY HH24:MI:SS\') AS "tglDaftar"
			FROM mst_pendonor_darah mpd
			JOIN trans_med_check_pendonor tmcp ON tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu
			JOIN trans_penerimaan_labu_darah tpld ON tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id AND COALESCE(tpld_is_batal, \'0\') = \'0\'
			LEFT JOIN ref_goldar rg ON rg.rgd_kode = tmcp.ref_goldar_rgd_kode
			LEFT JOIN ref_jenis_darah rjd ON rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
			WHERE tpld.tpld_status_apheresis = \'1\'
				AND tpld.tpld_kode_labu = \'' . $barcodeKantongDarah . '\'
		');

		return $sql;
	}

}

/*
 * End of file trans_pemeriksaan_dokter_model.php
 * Location: /application/modules/uptd/models/
 */