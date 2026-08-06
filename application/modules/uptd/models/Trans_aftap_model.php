<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_aftap_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('uptd', true);
	}

	function dbGetDataRuangSimpanDarah() {
		$query = $this->db->query('
			select  mst_ruang_rs_msrrs_kode "id"
					,msrrs_nama "text"
					,coalesce(sdrk_isdefault::text, \'0\') "isdefault"
			from set_default_ruang_karantina sdrk
			join mst_ruang_rs mrr on sdrk.mst_ruang_rs_msrrs_kode = mrr.msrrs_kode
			where   msrrs_isaktif = \'1\'
					and sdrk_isaktif = \'1\'
			order by msrrs_nama asc
		');

		return $query;
	}

	function dbGetDataVolumeLabuDarah() {
		$query = $this->db->query('
			select  rvld.rvlb_kode "id"
					,rvld.rvlb_nama "text"
					,coalesce(rvld.rvlb_is_default::text, \'0\') "isdefault"
			from ref_volume_labu_darah rvld
			where   rvld.rvlb_isaktif = \'1\'
			order by rvld.rvlb_nama asc
		');

		return $query;
	}

	public function kirimWaManual() {
		$sql = "select a.mpd_nama_pendonor, a.mpd_notelp from mst_pendonor_darah a
				left join trans_med_check_pendonor b on b.mst_pend_drh_mpd_no_kartu = a.mpd_no_kartu
				left join trans_penerimaan_labu_darah c on c.trans_med_checkup_tmcp_id = b.tmcp_id
				where to_char(c.tpld_tgl_penerimaan, 'dd/mm/yyyy') = '17/06/2020'
				and a.mpd_notelp not in ('0811258746', '0816688236', '08129488280', '0811994200')";
		$query = $this->db->query($sql);
		$ret = $query->result_array($query);
		return $ret;
	}

	function dbGetDataJenisKantongDarah() {
		$query = $this->db->query('
			select  rjku.rjku_kode "id"
					,rjku.rjku_nama "text"
					,coalesce(rjku.rjku_isdefault::text, \'0\') "isdefault"
			from ref_jenis_kantong_uptd rjku
			where   rjku.rjku_isaktif = \'1\'
			order by rjku.rjku_nama asc
		');

		return $query;
	}

	public function dbInsertTransPenerimaanLabuDarah($params) {
		$refJenisDarahDefault = empty(JENIS_DARAH_DEFAULT_AFTAP) ? 0 : JENIS_DARAH_DEFAULT_AFTAP;
		$noKantongDarah = trim(strtoupper($params['noKantongDarah']));
		//$ruangSimpanDarah = $params['ruangSimpanDarahKode'];
		$volumeLabuDarah = !empty($params['volumeLabuDarah']) ? $params['volumeLabuDarah'] : NULL;
		$jenisKantongDarah = $params['jenisKantongDarah'];
		$userId = $this->session->userdata('userid');
		//$noRakSimpanDarah = $params['noRakSimpanDarah'];
		$statusApheresis = !empty($params['apheresis']) ? $params['apheresis'] : '0';
		$volumeApheresis = '';
		if ($statusApheresis !== '0') {
			$volumeApheresis = !empty($params['volumeApheresis']) ? $params['volumeApheresis'] : NULL;
		}else{
			$volumeApheresis = 0;
		}


		$noBedDonor = !empty($params['noBedDonor']) ? $params['noBedDonor'] : NULL;
		$noBloodMixer = !empty($params['noBloodMixer']) ? $params['noBloodMixer'] : NULL;
		$durasiAftap = !empty($params['durasiAftap']) ? $params['durasiAftap'] : NULL;
		$namaPetugasKode = $params['namaPetugasKode'];
		$dataPetugas = $this->dbGetNamaPegByKode($params['namaPetugasKode']);
		$namaPetugasNama = $dataPetugas['namaLengkap'];
		$merkKantong = $params['merkKantong']?? null;
		$noLotKantong = $params['noLotKantong']?? null;
		$kemasanKantong = $params['kemasanKantong'];
		$warnaAntikoagulan = $params['warnaAntikoagulan'];
		$kelembababKantong = $params['kelembababKantong'];
		$jarum = $params['jarum'];
		$selang = $params['selang'];
		$kodeDetailKantong = !empty($params['kodeDetailKantong']) ? $params['kodeDetailKantong'] : NULL;


		// cek kantong darah empty?
		if(empty($jenisKantongDarah)) {
			return array(
				'status' => FALSE,
				'msg' => "Jenis kantong darah tidak boleh kosong. Silakan pilih jenis kantong darah untuk dapat melanjutkan proses simpan.",
				'trId' => '',
				'barcodeKantongDarah' => ''
			);
		}

		$this->db->select('tpld_kode_labu');
		$this->db->where('trans_med_checkup_tmcp_id', $params['hiddenTrIdPeriksaDarah']);
		$this->db->where('coalesce(tpld_is_batal::text, \'0\') = \'0\'', NULL, FALSE);
		$getExistTpld = $this->db->get('trans_penerimaan_labu_darah');

		$insert = FALSE;
		$msg = '';
		$idTrans = '';
		$barcodeKantongDarah = '';
		if ($getExistTpld->num_rows() == 0) {
			$idTrans = $this->ora_get_sequence("sc_trans_penerimaan_labu");

			$this->db->set('tpld_id', $idTrans);
			$this->db->set('mst_barang_mb_kode', "NULL", FALSE);
			$this->db->set('tpld_kode_fisik', $noKantongDarah);
			$this->db->set('tpld_kode_labu', "(SELECT f_get_no_labu_darah ('$refJenisDarahDefault', NULL, NULL) as \"barcodeKantongDarah\")", FALSE);
			$this->db->set('ref_jenis_darah_rjdrh_kode', $refJenisDarahDefault);
			$this->db->set('tpld_status_penerimaan', "1"); // "1"= dari UPTD,"2"=Dari RS/Faskes lain
			$this->db->set('tpld_status_labu', "1"); // '"1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah',"5"=lain-lain,"6"=apheresis
			$this->db->set('tpld_status_lokasi_labu', "1"); // '"1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi', "6"=lain-lain, "7"=apheresis
			$this->db->set('tpld_tgl_penerimaan', "CURRENT_TIMESTAMP", FALSE);
			$this->db->set('tpld_tgl_mutasi_terakhir', "CURRENT_TIMESTAMP", FALSE);
			//$this->db->set('mst_ruang_rs_msrrs_kode', $ruangSimpanDarah);
			//$this->db->set('tpld_tgl_ed_labu', "NULL", FALSE);
			$this->db->set('tpld_insertdate', "CURRENT_TIMESTAMP", FALSE);
			$this->db->set('tpld_userinsert', $userId);
			$this->db->set('tpld_lastupdate', "CURRENT_TIMESTAMP", FALSE);
			$this->db->set('tpld_userupdate', $userId);
			//$this->db->set('tpld_norak', $noRakSimpanDarah);
			if ($statusApheresis === '0') {
				$this->db->set('ref_volume_labu_drh_rvlb_kd', $volumeLabuDarah);
			}
			$this->db->set('ref_jns_kant_uptd_rjku_kode', $jenisKantongDarah);
			$this->db->set('tpld_status_apheresis', $statusApheresis);
			$this->db->set('tpld_volume_lain', $volumeApheresis);
			$this->db->set('trans_med_checkup_tmcp_id', $params['hiddenTrIdPeriksaDarah']);


			$this->db->set('tpld_no_bed_donor', $noBedDonor);
			$this->db->set('tpld_no_blood_mixer', $noBloodMixer);
			$this->db->set('tpld_durasi_aftap', $durasiAftap);
			$this->db->set('mst_pegawai_mpg_kode_aftap', $namaPetugasKode);
			$this->db->set('tpld_nama_petugas_aftap', $namaPetugasNama);
			$this->db->set('tpld_merk_kantong', $merkKantong);
			$this->db->set('tpld_no_lot_aftap', $noLotKantong);
			$this->db->set('tpld_kondisi_kemasan', $kemasanKantong);
			$this->db->set('tpld_warna_antikoagulan', $warnaAntikoagulan);
			$this->db->set('tpld_kelembaban_kantong', $kelembababKantong);
			$this->db->set('tpld_kondisi_jarum', $jarum);
			$this->db->set('tpld_kondisi_selang', $selang);
			$this->db->set('det_mst_kant_labu_drh_dmkld_kd', $kodeDetailKantong);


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
		} else {
			$barcodeKantongDarah = $getExistTpld->row()->tpld_kode_labu;
			$msg = "Transaksi aftap terhadap data dengan barcode: <b>$barcodeKantongDarah</b> sudah dilakukan.";
		}

		return array(
			'status' => $insert,
			'msg' => $msg,
			'trId' => $idTrans,
			'barcodeKantongDarah' => $barcodeKantongDarah
		);
	}

	public function dbUpdateTransMedCheckPendonor($params = array()) {
		$this->load->model('uptd/trans_periksa_darah_model');

		$userId = $this->session->userdata('userid');
		$dataUser = $this->trans_periksa_darah_model->dbGetDataPegByUserId($userId);
		$kodePegUser = $dataUser['kodePegawai'];
		$namaUser = $dataUser['namaLengkap'];
		$jenisKantongDarah = $params['jenisKantongDarah'];
		$volumeLabuDarah = $params['volumeLabuDarah'];
		$statusLabuDarah = !empty($params['statusLabuDarah']) ? $params['statusLabuDarah'] : '0';
		$alasanDitolak = '';
		$keteranganDitolak = '';
		if (!$statusLabuDarah) {
			$alasanDitolak = $params['alasanDitolak'];
			$keteranganDitolak = $params['keteranganDitolak'];
		}
		$statusApheresis = !empty($params['apheresis']) ? $params['apheresis'] : '0';
		$volumeApheresis = '';
		if ($statusApheresis !== 0) {
			$volumeApheresis = $params['volumeApheresis'];
		}


		$this->db->set('tmcp_status_diterima_labu', $statusLabuDarah);
		$this->db->set('ref_alasan_rals_kode', $alasanDitolak);
		$this->db->set('tmcp_alasan_labu', $keteranganDitolak);
		if(isset($jenisKantongDarah) && $jenisKantongDarah != '') {
			$this->db->set('ref_jns_kant_uptd_rjku_kode', $jenisKantongDarah);
		}
		$this->db->set('ref_volume_labu_drh_rvlb_kd', $volumeLabuDarah);
		$this->db->set('tmcp_status_apheresis', $statusApheresis);
		if(isset($volumeApheresis) && $volumeApheresis != '') {
			$this->db->set('tmcp_volume_labu', $volumeApheresis);
		}
		$this->db->set('tmcp_lastupdate', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tmcp_userupdate', $userId);



		$this->db->where('tmcp_id', $params['hiddenTrIdPeriksaDarah']);
		$update = $this->db->update('trans_med_check_pendonor');

		return $update;
	}

	public function dbInsertHistTransMutasiLabuDarahAftap($params) {

		$idTrans = $this->ora_get_sequence("sc_hist_trans_mutasi_labu");

		$data = $this->dbGetDataLabuDarah($params);

		$row = $data->row_array();

		$barcodeKantongDarah = $row['barcodeKantongDarah'];
		//$ruangSimpanDarah = $row['ruangSimpanDarahKode'];
		$volumeLabuDarah = $row['volumeLabuDarah'];
		$userId = $this->session->userdata('userid');
		//$noRakSimpanDarah = $row['noRakSimpanDarah'];
		$trIdPenerimaanLabuDarah = $row['trIdPenerimaanLabuDarah'];
		$noMr = $row['noRmPasien'];

		$this->db->set('htmld_id', $idTrans);
		$this->db->set('tr_pen_labu_drh_tpld_id', $trIdPenerimaanLabuDarah);
		$this->db->set('htmld_kode_labu', $barcodeKantongDarah);
		$this->db->set('htmld_status_labu', '1'); // '"1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah'
		$this->db->set('htmld_tgl_mutasi', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('trans_kunj_pasien_tkpas_id', "NULL", FALSE);
		$this->db->set('htmld_noreg', "NULL", FALSE);
		$this->db->set('htmld_nomr', $noMr);

		//$this->db->set('mst_ruang_rs_msrrs_kode', $ruangSimpanDarah);
		//$this->db->set('htmld_norak', $noRakSimpanDarah);
		$this->db->set('htmld_insertdate', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('htmld_userinsert', $userId);
		$this->db->set('htmld_lastupdate', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('htmld_userupdate', $userId);
		$this->db->set('ref_volume_labu_drh_rvlb_kd', $volumeLabuDarah);
		$this->db->set('htmld_status_lokasi_labu', '1'); // '"1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi', "6"=lain lain, "7"="apheresis"

		$insert = $this->db->insert('hist_trans_mutasi_labu_darah');

		return $insert;
	}

	public function dbGetNamaPegByKode($kode) {
		$query = $this->db->query('select 
                    trim(concat(mp.mpg_gelar_depan,\' \',mp.mpg_nama, \' \',mp.mpg_gelar_belakang)) AS "namalengkap"
                    FROM mst_pegawai mp
                    WHERE mp.mpg_kode = \'' . $kode . '\'
                ');
		$data['namaLengkap'] = '';
		if ($query->num_rows() > 0) {
			$data = $query->row_array();
		}
		return $data;
	}


	// param values collected from post data
	public function dbUpdateTransPenerimaanLabuDarah($params) {

		$barcodeKantongDarah = $params['barcodeKantongDarah'];
		$noKantongDarah = trim(strtoupper($params['noKantongDarah']));
		//$ruangSimpanDarah = $params['ruangSimpanDarahKode'];
		$volumeLabuDarah = !empty($params['volumeLabuDarah']) ? $params['volumeLabuDarah'] : NULL;
		$jenisKantongDarah = $params['jenisKantongDarah'];
		$userId = $this->session->userdata('userid');
		//$noRakSimpanDarah = $params['noRakSimpanDarah'];
		$statusApheresis = !empty($params['apheresis']) ? $params['apheresis'] : '0';


		$noBedDonor = !empty($params['noBedDonor']) ? $params['noBedDonor'] : NULL;
		$noBloodMixer = !empty($params['noBloodMixer']) ? $params['noBloodMixer'] : NULL;
		$durasiAftap = !empty($params['durasiAftap']) ? $params['durasiAftap'] : NULL;
		$namaPetugasKode = $params['namaPetugasKode'];
		$dataPetugas = $this->dbGetNamaPegByKode($params['namaPetugasKode']);
		$namaPetugasNama = $dataPetugas['namaLengkap'];
		$merkKantong = $params['merkKantong']?? '';
		$noLotKantong = $params['noLotKantong']?? '';
		$kemasanKantong = $params['kemasanKantong'];
		$warnaAntikoagulan = $params['warnaAntikoagulan'];
		$kelembababKantong = $params['kelembababKantong'];
		$jarum = $params['jarum'];
		$selang = $params['selang'];
		$kodeDetailKantong = !empty($params['kodeDetailKantong']) ? $params['kodeDetailKantong'] : NULL;


		$this->db->set('mst_barang_mb_kode', "NULL", FALSE);
		//$this->db->set('mst_ruang_rs_msrrs_kode', $ruangSimpanDarah);
		$this->db->set('tpld_lastupdate', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tpld_userupdate', $userId);
		//$this->db->set('tpld_norak', $noRakSimpanDarah);
		if(isset($jenisKantongDarah) && $jenisKantongDarah != '') {
			$this->db->set('ref_jns_kant_uptd_rjku_kode', $jenisKantongDarah);
		}
		$this->db->set('tpld_status_apheresis', $statusApheresis);
		// kasus apheresis -> barcode sudah digenerate ketika pemeriksaan awal tetapi tgl penerimaan masih kosong
		// set tanggal penerimaan jika blm ada
		$data = $this->dbGetDataLabuDarah($params);
		if ($data->num_rows() > 0) {
			$row = $data->row();
			if (!$row->tglPenerimaan) {
				$this->db->set('tpld_tgl_penerimaan', "CURRENT_TIMESTAMP", FALSE);
			}

			// update kode fisik hanya boleh dilakukan jika belum diolah
			if (!in_array($row->statusLabuDarahKode, array('4'))) {
				$this->db->set('tpld_kode_fisik', $noKantongDarah);
			}
		}
		if ($statusApheresis !== '0') {
			$volumeApheresis = !empty($params['volumeApheresis']) ? $params['volumeApheresis'] : NULL;
			$this->db->set('tpld_volume_lain', $volumeApheresis);
			if ($data->num_rows() > 0) {
				$row = $data->row();
				// hanya jika data apheresis baru (dari trans_periksa_darah), update lokasi_labu kembali menjadi di ruang karantina
				if ($row->statusLokasiLabuKode == '7') {
					$this->db->set('tpld_status_labu', "1"); // '"1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah',"5"=lain-lain,"6"=apheresis
					$this->db->set('tpld_status_lokasi_labu', "1"); // '"1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi', "6"=lain-lain, "7"=apheresis
				}

				if(!empty($params['tanggalAftap'])) {
					$tanggalAftap = $params['tanggalAftap'];
					$this->db->set('tpld_tgl_penerimaan', "TO_DATE('{$tanggalAftap}', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				}
			}
		} else {
			$this->db->set('ref_volume_labu_drh_rvlb_kd', $volumeLabuDarah);
		}


		$this->db->set('tpld_no_bed_donor', $noBedDonor);
		$this->db->set('tpld_no_blood_mixer', $noBloodMixer);
		$this->db->set('tpld_durasi_aftap', $durasiAftap);
		$this->db->set('mst_pegawai_mpg_kode_aftap', $namaPetugasKode);
		$this->db->set('tpld_nama_petugas_aftap', $namaPetugasNama);
		$this->db->set('tpld_merk_kantong', $merkKantong);
		$this->db->set('tpld_no_lot_aftap', $noLotKantong);
		$this->db->set('tpld_kondisi_kemasan', $kemasanKantong);
		$this->db->set('tpld_warna_antikoagulan', $warnaAntikoagulan);
		$this->db->set('tpld_kelembaban_kantong', $kelembababKantong);
		$this->db->set('tpld_kondisi_jarum', $jarum);
		$this->db->set('tpld_kondisi_selang', $selang);
		$this->db->set('det_mst_kant_labu_drh_dmkld_kd', $kodeDetailKantong);


		$this->db->where('tpld_kode_labu', $barcodeKantongDarah);
		$update = $this->db->update('trans_penerimaan_labu_darah');

		return $update;
	}

	public function dbSimpanAftap($postData) {

		$response = array(
			'status' => FALSE,
			'barcodeKantongDarah' => '',
			'msg' => '',
			'isKirimWa'=>FALSE,
		);

		if(empty($postData['kodeMerkKantong'])) {
			$response['msg'] = "Merk kantong tidak boleh kosong. Silakan pilih merk kantong untuk dapat melanjutkan proses simpan.";
			return $response;
		}

		if(empty($postData['kodeDetailKantong'])) {
			$response['msg'] = "No. LOT kantong tidak boleh kosong. Silakan pilih No. LOT kantong untuk dapat melanjutkan proses simpan.";
			return $response;
		}

		if(empty($postData['noKantongDarah'])) {
			$response['msg'] = "Nomor kantong darah tidak boleh kosong. Silakan isi nomor kantong darah untuk dapat melanjutkan proses simpan.";
			return $response;
		}

		if(empty($postData['namaPetugasKode'])) {
			$response['msg'] = "Nama petugas tidak boleh kosong. Silakan pilih nama petugas untuk dapat melanjutkan proses simpan.";
			return $response;
		}

		$this->db->trans_begin();

		if (!empty($postData['statusLabuDarah'])) {
			$postData['statusLabuDarah'] = '1';
		} else {
			$postData['statusLabuDarah'] = '0';
		}

		// !empty barcode from input post
		// insert new data
		if (empty($postData['barcodeKantongDarah'])) {

			$noKantongDarah = trim(strtoupper($postData['noKantongDarah']));
			$refJenisDarahDefault = get_konstanta_string('jenis_darah_default_aftap');
			if(!empty($postData['jenisDarah'])) {
				$refJenisDarahDefault = $postData['jenisDarah'];
			}

			$this->db->from('trans_penerimaan_labu_darah TPLD');
			$this->db->where('tpld_kode_fisik', $noKantongDarah);
			// nonaktifkan pengecekan jenis darah default atas permintaan uptd 20 juni 2025
			//$this->db->where("ref_jenis_darah_rjdrh_kode", $refJenisDarahDefault);
			$this->db->where("tpld_is_batal", '0');

			$checkExist = $this->db->get();
			if ($checkExist->num_rows() > 0) {
				$this->db->trans_rollback();
				$response['msg'] = "Nomor kantong darah <b>$noKantongDarah</b> sudah digunakan. Silakan gunakan nomor kantong darah yang lain.";
				return $response;
			}

			$insertTpld = $this->dbInsertTransPenerimaanLabuDarah($postData);

			if ($insertTpld['status']) {
				$response['isKirimWa'] = TRUE;

				// barcode from database
				$barcodeKantongDarah = $insertTpld['barcodeKantongDarah'];
				$arrBarcodeKantongDarah = array('barcodeKantongDarah' => $barcodeKantongDarah);

				$updateData = array_merge($postData, $arrBarcodeKantongDarah);
				$this->dbUpdateTransMedCheckPendonor($updateData);

				// insert to hist_trans_mutasi_labu_darah
				$this->dbInsertHistTransMutasiLabuDarahAftap($arrBarcodeKantongDarah);

				$response['barcodeKantongDarah'] = $barcodeKantongDarah;
			}

			$response['msg'] = $insertTpld['msg'];
		} else {
			// update data
			$updateTmcp = $this->dbUpdateTransMedCheckPendonor($postData);
			$updateTpld = $this->dbUpdateTransPenerimaanLabuDarah($postData);

			$response['barcodeKantongDarah'] = $postData['barcodeKantongDarah'];
			if ($updateTmcp && $updateTpld) {
				$response['msg'] = 'Perubahan data aftap berhasil disimpan.';
			} else {
				$response['msg'] = 'Terjadi kesalahan saat menyimpan perubahan data aftap.';
			}
		}
		if ($this->db->trans_status() == TRUE) {
			$this->db->trans_commit();
			$response['status'] = TRUE;
		} else {
			$this->db->trans_rollback();
		}
		return $response;
	}

	public function dbGetDataKunjunganAftapByParams($params) {
		$this->load->model('uptd/trans_reg_donor_model');

		$where = array();
		$where_sub = "";
		if (!empty($params['cbCariTglRegDonor']) && !empty($params['tglAwal']) && !empty($params['tglAkhir'])) {

			$tglAwal = date_reverse($params['tglAwal']);
			$tglAkhir = date_reverse($params['tglAkhir']);
			$where[] = "tmcp.tmcp_tgl_registrasi::date BETWEEN TO_DATE('$tglAwal', 'YYYY-MM-DD') AND TO_DATE('$tglAkhir','YYYY-MM-DD')";
			$where_sub .= "and tmcp.tmcp_tgl_registrasi::date BETWEEN TO_DATE('$tglAwal', 'YYYY-MM-DD') AND TO_DATE('$tglAkhir','YYYY-MM-DD')";
		}

		if (!empty($params['cbCariNoKartuDonor']) && !empty($params['cariNoKartuDonor'])) {

			$noKartuDonor = $params['cariNoKartuDonor'];
			$where[] = "mpd_no_kartu = '$noKartuDonor'";
		}

		if (!empty($params['cbCariNamaDonor']) && !empty($params['cariNamaDonor'])) {

			$namaDonor = $params['cariNamaDonor'];
			 $where[] = "mpd_nama_pendonor ILIKE '%$namaDonor%'";
		}

		if (!empty($params['cbCariAlamatDonor']) && !empty($params['alamatDonor'])) {

			$alamatDonor = $params['alamatDonor'];
			$where[] = "mpd_alamat ILIKE '%$alamatDonor%'";
		}
		if (!empty($params['cbCariBarcodeKantongDarah']) && !empty($params['cariBarcodeKantongDarah'])) {

			$barcodeKantongDarah = $params['cariBarcodeKantongDarah'];
			$where[] = "tpld_kode_labu = '$barcodeKantongDarah'";
		}
		if (!empty($params['cbCariNoKantongDarah']) && !empty($params['cariNoKantongDarah'])) {

			$noKantongDarah = trim($params['cariNoKantongDarah']);
			 $where[] = "TRIM(LOWER(tpld_kode_fisik)) = LOWER('$noKantongDarah')";
		}
		if (!empty($params['cbCariApheresis'])) {
			$where[] = "tpld.tpld_status_apheresis = '1'";
		}

		$clause = "WHERE tmcp.tmcp_status_diterima = '1' ";

		if (count($where)) {
			$clause .= 'AND ' . implode(' AND ', $where);
		} else {
			$clause .= "AND tmcp.tmcp_tgl_registrasi BETWEEN TO_TIMESTAMP('" . date('d-m-Y') . "', 'DD-MM-YYYY') AND TO_TIMESTAMP('" . date('d-m-Y') . " 23:59:59', 'DD-MM-YYYY HH24:MI:SS') ";
		}

		//$sql = $this->trans_reg_donor_model->sqlListDataDonor($clause);
		//$sql .= "ORDER BY tmcp_tgl_med_check DESC";

		$sql =  $sql = '
                select
                    mpd_no_kartu as "noKartu"
                    ,initcap(mpd_nama_pendonor) as "namaDonor"
                    ,to_char(mpd_tgldaftar, \'dd-mm-yyyy\') as "tglDaftar"
                    ,to_char(mpd_tgldaftar, \'yyyy-mm-dd\') as "sortTglDaftar"
                    ,mpd_userdaftar as "userDaftar"
                    ,initcap(mpd_tmp_lhr) as "tempatLahir"
                    ,to_char(mpd_tgl_lhr, \'dd-mm-yyyy\') as "tglLahir"
                    ,to_char(mpd_tgl_lhr, \'yyyy-mm-dd\') as "sortTglLahir"
                    ,(
                        EXTRACT(YEAR FROM age(current_date, mpd_tgl_lhr)) || \' th\' ||
                        \' \' || EXTRACT(MONTH FROM age(current_date, mpd_tgl_lhr)) || \' bl\' ||
                        \' \' || EXTRACT(DAY FROM age(current_date, mpd_tgl_lhr)) || \' hari\'
                    ) AS "umur"
                    ,to_char(mpd_tgl_lhr, \'DD-MM-YYYY\') || \' / \' ||
                    (
                        EXTRACT(YEAR FROM age(current_date, mpd_tgl_lhr)) || \' th\' ||
                        \' \' || EXTRACT(MONTH FROM age(current_date, mpd_tgl_lhr)) || \' bl\' ||
                        \' \' || EXTRACT(DAY FROM age(current_date, mpd_tgl_lhr)) || \' hari\'
                    ) AS "tglLahirUmur"
                    ,upper(mpd_gender) as "jenisKelamin"
                    ,mpd_notelp as "noHp"
                    ,mpd_noident as "noIdentitas"
                    ,mpd_status_wni as "statusWargaNegara"
                    ,initcap(mpd_alamat) as "alamat"
                    ,mpd_rt as "rt"
                    ,mpd_rw as "rw"
                    ,mpd_kodepos as "kodePos"
                    ,mpd.ref_goldar_rgd_kode  as  "golonganDarahKode"
                    ,mpd_file_photo as "filephoto"
                    ,rg.rgd_nama  as  "golonganDarahNama"
                    ,mpd.ref_negara_rne_kode as "negaraKode"
                    ,mpd.ref_propinsi_rpr_kode as "propinsiKode"
                    ,mpd.ref_kotakab_rko_kode as "kotaKode"
                    ,rkokab.rko_nama as "kotaNama"
                    ,mpd.ref_kecamatan_rkc_kode as "kecamatanKode"
                    ,mpd.ref_kelurahan_rkl_kode as "kelurahanKode"
                    ,mpd.ref_pekerjaan_rpk_kode as "pekerjaanKode"
                    ,mpd.mpd_lastupdate as "lastUpdate"
                    ,mpd.mpd_userupdate as "userUpdate"
                    ,tmcp.tmcp_id "trIdPeriksaDarah"
                    ,tmcp.trans_req_donor_darah_trdd_id  as "trIdPendonorOnline"
                    ,case when tmcp.trans_req_donor_darah_trdd_id is not null then (select to_char(trdd.trdd_tgl_request, \'DD Month YYYY\') from trans_request_donor_darah trdd where trdd.trdd_id = tmcp.trans_req_donor_darah_trdd_id) else null end as "tglRegisterDonorOnline"
                    ,to_char(tmcp_tgl_med_check, \'dd-mm-yyyy hh24:mi:ss\') as "tglCheckUp"
                    ,to_char(tmcp_tgl_med_check, \'yyyy-mm-dd hh24:mi:ss\') as "sortTglCheckUp"
                    ,to_char(tmcp_tgl_registrasi, \'dd-mm-yyyy hh24:mi:ss\') as "tglRegKunjungan"
                    ,to_char(tmcp_tgl_registrasi, \'yyyy-mm-dd hh24:mi:ss\') as "sortTglRegKunjungan"
                    ,to_char(tmcp.tmcp_tgl_donasi_terakhir, \'dd-mm-yyyy\') as "tglDonasiTerakhir"
                    ,tmcp.tmcp_donasi_ke as "donasiKe"
                    ,tmcp.tmcp_uptd_muptd_kode as "tempatDonasiTerakhirKode"
                    ,tmcp.mst_kel_donor_drh_mkdd_kd as "kelompokDonorDarahKode"
                    ,tmcp.tmcp_bb as "beratBadan"
                    ,tmcp.tmcp_tb as "tinggiBadan"
                    ,tmcp.tmcp_hb as "hb"
                    ,tmcp.tmcp_tekanan_darah_atas as "sistole"
                    ,tmcp.tmcp_tekanan_darah_bawah as "diastole"
                    ,tmcp.tmcp_jenis_donor as "jenisDonor"
                    ,tmcp.tmcp_is_luar_rs as "isLuarRs"
                    ,tmcp.tmcp_norm as "noRmPasien"
                    ,tmcp.tmcp_nama_pasien as "namaPasien"
                    ,tmcp.tmcp_nama_rs as "rsPenerima"
                    ,tmcp.ref_goldar_rgd_kode as "golonganDarahPeriksaKode"
                    ,tmcp.tmcp_rhesus as "rhesus"
                    ,tmcp.tmcp_status_diterima as "statusDiterimaKode"
                    ,tmcp.mst_pegawai_mpg_kode_hb as "petugasHb"
                    ,tmcp.tmcp_nama_petugas_hb as "namaPetugasHb"
                    ,tmcp.ref_jns_kant_uptd_rjku_kode as "jenisKantong"
                    ,tmcp.tmcp_no_lot_reagensia as "noReagensiaGoldar"
                    ,to_char(tmcp.tmcp_ed_lot_reagensia, \'dd-mm-yyyy\') as "edReagensiaGoldar"
                    ,tmcp.tmcp_no_lot_reagen_rhesus as "noReagensiaRhesus"
                    ,to_char(tmcp.tmcp_ed_lot_reagen_rhesus, \'dd-mm-yyyy\') as "edReagensiaRhesus"
                    ,tmcp.tmcp_anamnesa as "anamneses"
                    ,case when tmcp.tmcp_status_diterima is not null then
                            (case when tmcp.tmcp_status_diterima = \'1\' then
                                    \'diterima\'
                                else
                                    \'ditolak\'
                            end)
                        else
                            \'belum diproses\'
                    end as "statusDiterimaTeks"
                    ,tmcp.tmcp_alasan as "keteranganDitolak"
                    ,tmcp.ref_alasan_rals_kode_med_check as "alasanDitolak"
                    ,tmcp.tmcp_is_resident as "isResidenPeriksaDarah"
                    ,tmcp.mst_pegawai_mpg_kode_dkt as "kodeDokterPeriksaDarah"
                    ,initcap(tmcp_nama_petugas_dkt) as "namaDokterPeriksaDarah"
                    ,tpld.tpld_kode_labu as "barcodeKantongDarah"
                    ,tpld.tpld_kode_fisik as "noKantongDarah"
                    ,tpld.mst_ruang_rs_msrrs_kode "ruangSimpanDarahKode"
                    ,tpld.tpld_norak "noRakSimpanDarah"
                    ,tpld.ref_volume_labu_drh_rvlb_kd "volumeLabuDarah"
                    ,tpld.tpld_status_apheresis "statusApheresis"
                    ,tpld.tpld_volume_lain "volumeApheresis"
                    ,tpld.ref_jns_kant_uptd_rjku_kode "jenisKantongDarahKode"

                    ,tpld.tpld_no_bed_donor "noBedDonor"
                    ,tpld.tpld_no_blood_mixer "noBloodMixer"
                    ,tpld.tpld_durasi_aftap "durasiAftap"
                    ,tpld.mst_pegawai_mpg_kode_aftap "namaPetugasKode"
                    ,tpld.tpld_nama_petugas_aftap "namaPetugasNama"
                    ,tpld.tpld_merk_kantong "merkKantong"
                    ,tpld.tpld_no_lot_aftap "noLotKantong"
                    ,tpld.tpld_kondisi_kemasan "kemasanKantong"
                    ,tpld.tpld_warna_antikoagulan "warnaAntikoagulan"
                    ,tpld.tpld_kelembaban_kantong "kelembababKantong"
                    ,tpld.tpld_kondisi_jarum "jarum"
                    ,tpld.tpld_kondisi_selang "selang"

                    ,tmcp.tmcp_status_diterima_labu "statusLabuDarah"
                    ,tmcp.ref_alasan_rals_kode "alasanDitolakLabu"
                    ,tmcp.tmcp_alasan_labu "keteranganDitolakLabu"
                    ,rag.rag_kode "agamaKode"
                    ,rag.rag_nama "agamaTeks"
                    ,to_char(tpld.tpld_tgl_penerimaan, \'dd-mm-yyyy\') "tglTerimaDarah"
                    ,to_char(tpld.tpld_tgl_penerimaan, \'dd-mm-yyyy hh24:mi:ss\') "tglJamTerimaDarah"
                    ,(
                        select to_char(tpld_tgl_penerimaan, \'dd-mm-yyyy\') from (
                            select  row_number()
                                    over (partition by mst_pend_drh_mpd_no_kartu order by tmcp_tgl_med_check desc) as rn
                                    , sub_tpld.*
                            from trans_med_check_pendonor sub_tmcp
                            join trans_penerimaan_labu_darah sub_tpld on sub_tmcp.tmcp_id = sub_tpld.trans_med_checkup_tmcp_id
                            where COALESCE(sub_tmcp.tmcp_isbatal::text, \'0\') = \'0\'
                                    and sub_tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu
                            ) tmp_tmcp where tmp_tmcp.rn = 1
                    ) "tglTerimaDarahSebelumnya"
                    ,(
                        --select  count(sub_tmcp.tmcp_id) + 1
                        select case when subdonasike is null or subdonasike = 0 then 1 else subdonasike end as outtersubdonasike from(
                       select (coalesce(max(tmcp_donasi_ke),0)+1) as "subdonasike"
                        from trans_med_check_pendonor sub_tmcp
                        where COALESCE(sub_tmcp.tmcp_isbatal::text, \'0\') = \'0\'
                                and sub_tmcp.tmcp_status_diterima = \'1\'
                                and sub_tmcp.tmcp_status_diterima_labu = \'1\'
                                and sub_tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu
                        )
                ) "jmlDonorDarahSebelumnya"
                ,tpld.ref_jenis_darah_rjdrh_kode "jenisDarahKode"
                ,coalesce(tpld.tpld_is_batal::text, \'0\') "isBatalPenerimaan"
                ,tmcp.ref_als_cekal_dnr_drh_racdd_kd "alasanCekalKode"
                ,racd.racdd_nama "alasanCekal"
                ,mkld.mkld_kode "kodeMerkKantong"
                ,tpld.det_mst_kant_labu_drh_dmkld_kd "kodeDetailKantong"
                from mst_pendonor_darah mpd
                left join (
                        select  row_number()
                                over (partition by mst_pend_drh_mpd_no_kartu order by sub_tmcp.tmcp_tgl_registrasi desc) as rn
                                , sub_tmcp.*
                        from trans_med_check_pendonor sub_tmcp
                        where COALESCE(sub_tmcp.tmcp_isbatal::text, \'0\') = \'0\'
                ) tmcp on tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu --and tmcp.rn = \'1\'
                left join (
                        select  row_number()
                                over (partition by trans_med_checkup_tmcp_id order by sub_tpld.tpld_id asc) as rn
                                , sub_tpld.*				
                        from trans_penerimaan_labu_darah sub_tpld
						inner join trans_med_check_pendonor tmcp ON tmcp.tmcp_id = sub_tpld.trans_med_checkup_tmcp_id
                        where COALESCE(sub_tpld.tpld_is_batal::text, \'0\') = \'0\'
						'.$where_sub.'
                ) tpld on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id and tpld.rn = \'1\'
                left join ref_goldar rg on rg.rgd_kode = mpd.ref_goldar_rgd_kode
                left join ref_agama rag on rag.rag_kode = mpd.ref_agama_rag_kode
                left join ref_kotakab rkokab on rkokab.rko_kode = mpd.ref_kotakab_rko_kode
                left join ref_alasan_cekal_donor_darah racd on racd.racdd_kode = tmcp.ref_als_cekal_dnr_drh_racdd_kd
                left join det_mst_kantong_labu_darah dmkld on dmkld.dmkld_kode = tpld.det_mst_kant_labu_drh_dmkld_kd
                left join mst_kantong_labu_darah mkld on mkld.mkld_kode = dmkld.mst_kant_labu_darah_mkld_kd
                ' . $clause . '

        ';


		$query = $this->db->query($sql);

		return $query;
	}

	public function dbGetDataLabuDarah($params = array()) {

		$barcodeKantongDarah = $params['barcodeKantongDarah'];

		$sql = $this->db->query('
			SELECT  tpld.tpld_kode_labu "barcodeKantongDarah"
				,TRIM(UPPER(tpld.tpld_kode_fisik)) "noKantongDarah"
				,tpld.tpld_id "trIdPenerimaanLabuDarah"
				,rg.rgd_nama "golonganDarahNama"
				,tmcp.tmcp_rhesus "rhesusKode"
				,CASE
					WHEN tmcp.tmcp_rhesus = \'1\' THEN
						\'POSITIF (+)\'
					ELSE
						\'NEGATIF (-)\'
				END AS "rhesus"
				,RJD.RJDRH_NAMA "jenisDarahNama"
				,TO_CHAR(tmcp.tmcp_tgl_registrasi, \'DD-MM-YYYY\') "tglRegKunjungan"
				,TO_CHAR(tmcp.tmcp_tgl_registrasi, \'HH24:MI:SS\') "jamRegKunjungan"
				,TO_CHAR(tpld.tpld_tgl_penerimaan, \'DD-MM-YYYY\') "tglPenerimaan"
				,TO_CHAR(tpld.tpld_tgl_penerimaan, \'HH24:MI:SS\') "jamPenerimaan"
				,TO_CHAR(tpld.tpld_tgl_ed_labu, \'DD-MM-YYYY\') "tglKadaluarsa"
				,TO_CHAR(tpld.tpld_tgl_ed_labu, \'HH24:MI:SS\') "jamKadaluarsa"
				,tmcp.tmcp_norm AS "noRmPasien"
				,tpld.mst_ruang_rs_msrrs_kode "ruangSimpanDarahKode"
				,tpld.tpld_norak "noRakSimpanDarah"
				,CASE 
					WHEN tpld.tpld_status_apheresis != \'1\' THEN
						tpld.ref_volume_labu_drh_rvlb_kd 
					ELSE
						\'\' || tpld.tpld_volume_lain
				END "volumeLabuDarah"
				,tpld.tpld_status_lokasi_labu "statusLokasiLabuKode"
				,tpld.tpld_status_labu "statusLabuDarahKode"
			FROM (
				select  row_number()
						over (partition by mst_pend_drh_mpd_no_kartu order by sub_tmcp.tmcp_id desc) as rn
						, sub_tmcp.*
				from trans_med_check_pendonor sub_tmcp
				where   coalesce(sub_tmcp.tmcp_isbatal, \'0\') = \'0\'
						--and sub_tmcp.tmcp_status_diterima_labu = \'1\'
			) TMCP
			left join trans_penerimaan_labu_darah tpld on tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id and coalesce(tpld_is_batal::text, \'0\') = \'0\'
			left join ref_goldar rg on rg.rgd_kode = tmcp.ref_goldar_rgd_kode
			left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
			WHERE   tpld.tpld_kode_labu = \'' . $barcodeKantongDarah . '\'
		');

		return $sql;
	}

	public function dbGetRefAlasanDitolakUptd($settings = array()) {

		if (!empty($settings)) {
			if (array_key_exists('ralsKode', $settings)) {
				$ralsKode = $settings['ralsKode'];
				$this->db->where('rals_rjtrans_kode', $ralsKode);
			}
		}

		$this->db->select('rals_kode "id", rals_nama "text"', FALSE);
		$this->db->from('ref_alasan');
		$this->db->where('rals_isaktif', '1');
		$this->db->order_by('rals_nama', 'ASC');

		$data = $this->db->get();

		return $data;
	}

	public function dbGetRefAlasanCekal() {

		$this->db->select('racdd_kode as id, racdd_nama as "text", racdd_is_cekal_permanen "isCekalPermanen", racdd_lama_cekal "lamaCekal"', FALSE);
		$this->db->from('ref_alasan_cekal_donor_darah');
		$this->db->where('racdd_isaktif', '1');
		$this->db->order_by('racdd_nama', 'asc');

		$data = $this->db->get();

		return $data;
	}

	public function dbIsEditAllowed($params = array()) {
		$trIdPeriksaDarah = $params['hiddenTrIdPeriksaDarah'];

		$sql = "
			select	tmcp.tmcp_id,
					tpld.tpld_id,
					tpld.tpld_kode_labu,
					tpld.tpld_status_labu,
					tpld.tpld_status_lokasi_labu,
					tmcp.tmcp_status_apheresis,
					case when tsld.tsld_kode_labu is not null then '1' else '0' end as \"sudahSkrining\",
					case when tpld.tpld_status_labu = '4' then '1' else '0' end as \"sudahOlahDarah\",
					case when tpld.tpld_status_lokasi_labu = '3' then '1' else '0' end as \"sudahDiRuangSimpan\",
					tmcp.tmcp_status_apheresis as \"statusApheresis\"
			from trans_med_check_pendonor tmcp
			left join (
					select  row_number()
							over (partition by trans_med_checkup_tmcp_id order by sub_tpld.tpld_id asc) as rn
							, sub_tpld.*
					from trans_penerimaan_labu_darah sub_tpld
					where coalesce(sub_tpld.tpld_is_batal, '0') = '0'
			) tpld on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id and tpld.rn = 1
			left join (
					select	row_number()
								over (partition by sub_tsld.tsld_kode_labu, sub_tsld.ref_skrin_tes_drh_rstd_kode order by sub_tsld.tsld_id desc) as rn
							, sub_tsld.*
					from trans_skrining_labu_darah sub_tsld
			) tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu and tsld.rn = 1
			where tmcp.tmcp_id = '$trIdPeriksaDarah'
		";

		$query = $this->db->query($sql);

		if ($query->num_rows() > 0) {
			$result = $query->row_array();

			// Debug log
			log_message('debug', 'Trans_aftap dbIsEditAllowed - tmcp_id: ' . $result['tmcp_id'] .
						', tpld_id: ' . ($result['tpld_id'] ?? 'NULL') .
						', tpld_kode_labu: ' . ($result['tpld_kode_labu'] ?? 'NULL') .
						', tpld_status_labu: ' . ($result['tpld_status_labu'] ?? 'NULL') .
						', tpld_status_lokasi_labu: ' . ($result['tpld_status_lokasi_labu'] ?? 'NULL') .
						', sudahSkrining: ' . ($result['sudahSkrining'] ?? 'NULL') .
						', sudahOlahDarah: ' . ($result['sudahOlahDarah'] ?? 'NULL') .
						', sudahDiRuangSimpan: ' . ($result['sudahDiRuangSimpan'] ?? 'NULL'));

			return $result;
		} else {
			log_message('debug', 'Trans_aftap dbIsEditAllowed - No rows found for tmcp_id: ' . $trIdPeriksaDarah);
			return array(
				"sudahSkrining" => '0',
				"sudahOlahDarah" => '0',
				"sudahDiRuangSimpan" => '0',
			);
		}
	}

	public function dbGetSkriningByParams($params = array()) {
		$barcodeKantongDarah = $params['barcodeKantongDarah'];

		$query = $this->db->query("
			select tsld.tsld_kode_labu \"barcodekantongdarah\"
					,string_agg(rstd.rstd_kode::text, '#' order by rstd.rstd_kode) \"reaktifkode\"
					,string_agg(rstd.rstd_nama::text, ', ' order by rstd.rstd_kode) \"reaktifnama\"
					,string_agg(tsld.tsld_hasil::text, '#' order by rstd.rstd_kode) \"hasil\"
			from (
				select	row_number()
							over (partition by sub_tsld.tsld_kode_labu, sub_tsld.ref_skrin_tes_drh_rstd_kode order by sub_tsld.tsld_id desc) as rn
						, sub_tsld.*
				from trans_skrining_labu_darah sub_tsld
			) tsld 
			left join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
			where 	tsld.rn = '1'
					and tsld.tsld_kode_labu = '$barcodeKantongDarah'
			group by tsld.tsld_kode_labu
		");

		return $query;
	}
	
	public function dbGetDataPendonorPeriksaDarahById($params = array()) {

		$trIdPeriksaDarah = $params['trIdPeriksaDarah'];
		$this->load->model('uptd/trans_reg_donor_model');
		$addWhere = 'WHERE tmcp.tmcp_id = \'' . $trIdPeriksaDarah . '\'';


		$sql = $this->trans_reg_donor_model->sqlListDataDonor($addWhere, array('tr_id_periksa_darah' => $trIdPeriksaDarah));
		$query = $this->db->query($sql);
		return $query;
	}
	
	public function dbGetMstKantongDarah($params = array()) {
		$this->db->where('mkld.mkld_is_aktif', '1');
		$this->db->where('mkld.mkld_is_batal', '0');
		$this->db->join('ref_antikogulan_labu_darah rald', 'rald.rald_kode = mkld.ref_antikog_labu_darah_rald_kd', 'left');
		$this->db->order_by('LOWER(mkld.mkld_nama_barang)', 'ASC');
		$query = $this->db->get('mst_kantong_labu_darah mkld');

		$data = array();
		if ($query->num_rows() > 0) {
			$data = $query->result_array();
		}

		return $data;
	}
	
	public function dbGetNoLotKantong($params = array()) {
		$kodeMerkKantong = !empty($params['kodeMerkKantong'])? $params['kodeMerkKantong'] : ($params['kodeKantong']?? '');
		if(empty($kodeMerkKantong)) {
			return array();
		}

		// First check if mkld_kode exists
		$checkSql = "
			SELECT mkld.mkld_kode,
				   mkld.mkld_is_aktif,
				   mkld.mkld_is_batal,
				   mkld.mkld_nama_barang
			FROM mst_kantong_labu_darah mkld
			WHERE mkld.mkld_kode = '$kodeMerkKantong'
		";
		log_message('debug', 'dbGetNoLotKantong - Check mkld_kode SQL: ' . $checkSql);
		$checkQuery = $this->db->query($checkSql);
		log_message('debug', 'dbGetNoLotKantong - mkld found: ' . $checkQuery->num_rows());
		if ($checkQuery->num_rows() > 0) {
			log_message('debug', 'dbGetNoLotKantong - mkld data: ' . json_encode($checkQuery->row_array()));
		}

		// Then check detail without filter
		$sqlNoFilter = "
			SELECT dmkld.dmkld_kode,
				   dmkld.dmkld_no_lot,
				   dmkld.dmkld_tgl_ed,
				   dmkld.mst_kant_labu_darah_mkld_kd,
				   dmkld.dmkld_is_aktif,
				   dmkld.dmkld_is_batal
			FROM det_mst_kantong_labu_darah dmkld
			LEFT JOIN mst_kantong_labu_darah mkld ON mkld.mkld_kode = dmkld.mst_kant_labu_darah_mkld_kd
			WHERE mkld.mkld_kode = '$kodeMerkKantong'
		";
		log_message('debug', 'dbGetNoLotKantong - No filter SQL: ' . $sqlNoFilter);
		$queryNoFilter = $this->db->query($sqlNoFilter);
		log_message('debug', 'dbGetNoLotKantong - detail found (no filter): ' . $queryNoFilter->num_rows());
		if ($queryNoFilter->num_rows() > 0) {
			log_message('debug', 'dbGetNoLotKantong - detail data (no filter): ' . json_encode($queryNoFilter->result_array()));
		}

		// Final query - remove filter to allow all data
		$sql = "
			SELECT dmkld.dmkld_kode as \"kodeDetailKantong\",
				   dmkld.dmkld_no_lot as \"noLotKantong\",
				   to_char(dmkld.dmkld_tgl_ed, 'DD-Mon-YYYY') as \"tglKadaluarsaLotKantong\"
			FROM det_mst_kantong_labu_darah dmkld
			LEFT JOIN mst_kantong_labu_darah mkld ON mkld.mkld_kode = dmkld.mst_kant_labu_darah_mkld_kd
			WHERE mkld.mkld_kode = '$kodeMerkKantong'
		";

		log_message('debug', 'dbGetNoLotKantong - Final SQL (no filter): ' . $sql);
		$query = $this->db->query($sql);
		log_message('debug', 'dbGetNoLotKantong - num_rows: ' . $query->num_rows());

		$data = array();
		if ($query->num_rows() > 0) {
			$data = $query->result_array();
			log_message('debug', 'dbGetNoLotKantong - final data: ' . json_encode($data));
		}

		return $data;
	}

}

/*
 * End of file trans_aftap_model.php
 * Location: /application/modules/uptd/models/
 */
