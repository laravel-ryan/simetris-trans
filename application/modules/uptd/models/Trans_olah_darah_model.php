<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_olah_darah_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}

	public function dbSimpanOlahDarah($params) {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid!"
		);

		$frmSimpanOlahDarah = $params['frmSimpanOlahDarah'];
		$frmFilter = $params['frmFilter'];
		$parentData = $params['parentData'];

		$parentBarcode = '';
		if (!empty($frmFilter['barcodeKantongDarah'])) {
			$parentBarcode = $frmFilter['barcodeKantongDarah'];
		}

		$parentIsTambahKantong = '0';
		if (!empty($frmFilter['isTambahKantong'])) {
			$parentIsTambahKantong = $frmFilter['isTambahKantong'];
		}

		// get status labu
		$this->db->select('tpld.tpld_status_labu as kode_status_labu');
		$this->db->select('rslu.rslu_nama as nama_status_labu');
		$this->db->select('tpld.tpld_status_lokasi_labu as kode_status_lokasi');
		$this->db->select('loc.nama_lokasi_labu as nama_status_lokasi');
		$this->db->join('ref_status_labu_uptd rslu', 'rslu.rslu_kode = tpld.tpld_status_labu', 'left');
		$this->db->join("
			(
				(SELECT '1' AS kode_lokasi_labu, 'Ruang Karantina' AS nama_lokasi_labu ) UNION
				(SELECT '2' AS kode_lokasi_labu, 'Ruang Pengolahan' AS nama_lokasi_labu ) UNION
				(SELECT '3' AS kode_lokasi_labu, 'Ruang Penyimpanan' AS nama_lokasi_labu ) UNION
				(SELECT '4' AS kode_lokasi_labu, 'Ruang Cross Match' AS nama_lokasi_labu ) UNION
				(SELECT '5' AS kode_lokasi_labu, 'Distribusi' AS nama_lokasi_labu ) UNION
				(SELECT '6' AS kode_lokasi_labu, 'Lain-lain' AS nama_lokasi_labu ) UNION
				(SELECT '7' AS kode_lokasi_labu, 'Ruang Apheresis' AS nama_lokasi_labu )
			) loc
		", 'loc.kode_lokasi_labu = tpld.tpld_status_lokasi_labu', 'left');
		$this->db->where('tpld.tpld_kode_labu', $parentBarcode);
		$getStatusLabu = $this->db->get('trans_penerimaan_labu_darah tpld');

		$kodeStatusLabu = '';
		if($getStatusLabu->num_rows() > 0) {
			$rowStatusLabu = $getStatusLabu->row();
			$kodeStatusLabu = $rowStatusLabu->kode_status_labu;
			$namaStatusLabu = $rowStatusLabu->nama_status_labu;
			$kodeStatusLokasi = $rowStatusLabu->kode_status_lokasi;
			$namaStatusLokasi = $rowStatusLabu->nama_status_lokasi;

			// cek status labu
			if(!in_array($kodeStatusLabu, array(1, 4, 7))) {
				$response['msg'] = "Pengolahan tidak dapat dilanjutkan. Status kantong darah saat ini: <b>$namaStatusLabu</b>";

				return $response;
			}

			// cek status lokasi
			if(!in_array($kodeStatusLokasi, array(1, 2, 3, 4))) {
				$response['msg'] = "Perubahan jenis darah tidak diizinkan. Lokasi kantong darah saat ini berada di: <b>$namaStatusLokasi</b>";

				return $response;
			}
		} else {
			$response['msg'] = "Barcode kantong darah yang akan diolah tidak valid. Proses simpan tidak dapat dilanjutkan.";

			return $response;
		}

		// cek nomor barcode exist
		// jika barcode kantong darah statusnya tidak baru !=1 maka cek duplikat kantong darah
		if(!in_array($kodeStatusLabu, array(1, 4))) {
			foreach ($frmSimpanOlahDarah['field'] as $row) {

				// Nanank
				// 12/04/2021
				// perbaikan bug. seharusnya yg dilakukan pengecekan terhadap no Labu yg baru adalah data form yg tidak disable
				// sebelumnya data form yg disable juga ikut dicek sehingga muncul alert bahwa data komponen yg dulu pernah dipecah sudah ada
				if( !empty($row['jenisDarahKode']) ) 
				{
					$jenisDarahKode = $row['jenisDarahKode'];

					$getExistBarcode = $this->db->query("
						select tpld_id
							,tpld_kode_labu as barcode_kantong_darah
							,rjd.rjdrh_nama as nama_jenis_darah
						from trans_penerimaan_labu_darah tpld
						left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
						where tpld.tpld_kode_labu = (
							select f_get_no_labu_darah ('$jenisDarahKode', '$parentBarcode','$parentIsTambahKantong') \"barcodeKantongDarah\" 
						)
					");

					if($getExistBarcode->num_rows() > 0) {
						$existBarcode = $getExistBarcode->row();
						$response['msg'] = "Kantong darah sudah pernah diolah menjadi " . $existBarcode->nama_jenis_darah . " dengan barcode " . $existBarcode->barcode_kantong_darah;

						return $response;
					}
				}

			}
		}

		$this->db->trans_begin();
		// table olah darah -> darah turunan hasil pengolahan
		foreach ($frmSimpanOlahDarah['field'] as $row) {
			// merge parentData and post data
			$paramsPenerimaan = array_merge($parentData, $row);

			// include "paramParentBarcode" used as flag in fn dbInsertTransPenerimaanLabuDarah
			$paramsPenerimaan = array_merge($paramsPenerimaan, array('paramParentBarcode' => $parentData['barcodeKantongDarah'], 'paramParentIsTambahKantong' => $parentData['isTambahKantong']));

			// update data penerimaan labu darah
			if (!empty($row['barcodeKantongDarah'])) {
				$getJenisDarahOld = $this->dbGetDataKantongDarah($row);
				$jenisDarahOld = '';

				if($getJenisDarahOld->num_rows() > 0) {
					$rowJenisDarahOld = $getJenisDarahOld->row();
					$jenisDarahOld = $rowJenisDarahOld->jenisDarahKode;
				}

				// jika 2 digit terakhir barcode (DIAMBIL DIGIT YG DEPAN) sama dengan jenis darah, tidak perlu generate barcode baru
				if ($jenisDarahOld == $row['jenisDarahKode']) {
					$paramsDbGetDataLabuDarah = array(
						'barcodeKantongDarah' => $row['barcodeKantongDarah']
					);
					$this->dbUpdateTransPenerimaanLabuDarah($row);
				}
				// generate barcode baru karena jenis darah berubah
				else {
					$jenisDarahKode = $row['jenisDarahKode'];
					$newBarcode = $this->db->query("SELECT f_get_no_labu_darah ('$jenisDarahKode', '$parentBarcode','$parentIsTambahKantong') \"barcodeKantongDarah\"")->row()->barcodeKantongDarah;

					$this->db->select('tpld_id');
					$this->db->where('tpld_kode_labu', $newBarcode);
					$darahBaru = $this->db->get("trans_penerimaan_labu_darah");

					// lakukan update data barcode lama (dari post data)-> status batal: 1
					$row['setBatalTransPenerimaanLabuDarah'] = '1';
					$this->dbUpdateTransPenerimaanLabuDarah($row);

					unset($row['setBatalTransPenerimaanLabuDarah']);

					// jika barcode pernah ada dengan jenis darah yang dikirim oleh user dr aplikasi, maka lakukan update status batal = 0
					if ($darahBaru->num_rows() > 0) {
						// override barcodeKantongDarah. timpakan dengan value $newBarcode
						$row['barcodeKantongDarah'] = $newBarcode;
						// update data barcode baru -> status batal: 0
						$this->dbUpdateTransPenerimaanLabuDarah($row);
					} else {
						// jika barcode belum pernah ada, insert row baru
						$penerimaan = $this->dbInsertTransPenerimaanLabuDarah($paramsPenerimaan);

						$barcodeKantongDarah = $penerimaan['barcodeKantongDarah'];

						$paramsDbGetDataLabuDarah = array(
							'barcodeKantongDarah' => $barcodeKantongDarah
						);
					}
				}
			} else {
				// insert new row get data from parent
				$penerimaan = $this->dbInsertTransPenerimaanLabuDarah($paramsPenerimaan);

				$barcodeKantongDarah = $penerimaan['barcodeKantongDarah'];

				$paramsDbGetDataLabuDarah = array(
					'barcodeKantongDarah' => $barcodeKantongDarah
				);
			}

			$data = $this->dbGetDataKantongDarah($paramsDbGetDataLabuDarah)->row_array();
			// insert into history table: data hasil pengolahan
			$this->dbInsertHistTransMutasiLabuDarahSimpanLabu($data);
		} // end of foreach
		// jika TPLD_STATUS_LABU parent = 1 (baru) ubah status ke 4 (sudah diolah)
		if ($parentData['statusLabuDarahKode'] == '1') {
			$tpldId = $parentData['trIdPenerimaanLabuDarah'];

			$this->db->set('tpld_status_labu', '4');
			$this->db->set('tpld_status_lokasi_labu', '2');
			$this->db->where('tpld_id', $tpldId);
			$this->db->update("trans_penerimaan_labu_darah");

			$dataParentUpdate = $this->dbGetDataKantongDarah(array('barcodeKantongDarah' => $parentData['barcodeKantongDarah']))->row_array();
			// insert into history table: data darah asal
			$this->dbInsertHistTransMutasiLabuDarahSimpanLabu($dataParentUpdate);
		}

		if ($this->db->trans_status() == TRUE) {
			$this->db->trans_commit();
			$response['status'] = TRUE;
			$response['msg'] = 'Data labu darah berhasil disimpan.';

		} else {
			$this->db->trans_rollback();
			$response['msg'] = 'Terjadi kesalahan saat proses simpan. Data labu darah belum disimpan.';
		}

		return $response;
	}

	public function dbUpdateTransPenerimaanLabuDarah($params) {
		$userId = $this->session->userdata('userid');
		$barcodeKantongDarah = $params['barcodeKantongDarah'];
		$volumeLabuDarahManual = $params['volumeLabuDarahManual'];

		if (!empty($params['setBatalTransPenerimaanLabuDarah']) && $params['setBatalTransPenerimaanLabuDarah'] == '1') {
			$statusBatal = "1";
			$batalDate = "CURRENT_TIMESTAMP";
			$userBatal = $userId;
		} else {
			$statusBatal = "0";
			$batalDate = "NULL";
			$userBatal = "NULL";
		}

		$this->db->set("tpld_is_batal", $statusBatal);
		$this->db->set("tpld_bataldate", $batalDate, FALSE);
		$this->db->set("tpld_userbatal", $userBatal, FALSE);

		$this->db->set("tpld_userupdate", $userId);
		$this->db->set("tpld_lastupdate", "CURRENT_TIMESTAMP", FALSE);
		$this->db->set("tpld_tgl_mutasi_terakhir", "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tpld_volume_lain', $volumeLabuDarahManual);
		$this->db->set('tpld_status_lokasi_labu', "2"); // '"1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi'

		$this->db->where("tpld_kode_labu", $barcodeKantongDarah);
		$update = $this->db->update("trans_penerimaan_labu_darah");

		return $update;
	}

	public function dbInsertTransPenerimaanLabuDarah($params) {
		$idTrans = $this->ora_get_sequence("sc_trans_penerimaan_labu");

		$jenisDarahKode = $params['jenisDarahKode'];

		$parentBarcode = '';
		if (!empty($params['paramParentBarcode'])) {
			$parentBarcode = $params['paramParentBarcode'];
		}
		$parentIsTambahKantong = '0';
		if (!empty($params['paramParentIsTambahKantong'])) {
			$parentIsTambahKantong = $params['paramParentIsTambahKantong'];
		}

		$trIdPeriksaDarah = !empty($params['trIdPeriksaDarah']) ? $params['trIdPeriksaDarah'] : NULL;
		$noKantongDarah = $params['noKantongDarah'];
		$ruangSimpanDarah = $params['ruangSimpanDarahKode'];
		$jenisKantongDarah = $params['jenisKantongDarahKode'];
		$userId = $this->session->userdata('userid');
		$noRakSimpanDarah = $params['noRakSimpanDarah'];
		$statusApheresis = !empty($params['apheresis']) ? $params['apheresis'] : '0';
		$volumeLabuDarah = $params['volumeLabuDarah'];
		$volumeLabuDarahManual = !empty($params['volumeLabuDarahManual'])? $params['volumeLabuDarahManual']: NULL;
		$tanggalJamTerima = $params['tanggalJamTerima'];
		$golonganDarahKode = $params['golonganDarahKode'];
		$rhesusKode = $params['rhesusKode'];

		$durasiAftap = !empty($params['durasiAftap']) ? $params['durasiAftap'] : NULL;

		if(in_array($jenisDarahKode, array(JENIS_DARAH_WB))) {
			$jenisKantongDarahKode = $params['jenisKantongDarahKode'];
		} else {
			$jenisKantongDarahKode = JENIS_KANTONG_DARAH_SINGLE;
		}

		$noLotAftap = $params['noLotAftap']?? '';
		$merkKantong = $params['merkKantong']?? '';
		$noMixer = $params['noMixer'];
		$noBed = $params['noBed'];
		$petugasKode = $params['petugasKode'];
		$petugasNama = $params['petugasNama'];
		$kondisiKemasan = $params['kondisiKemasan'];
		$warnaAntikoagulan = $params['warnaAntikoagulan'];
		$kelembabanKantong = $params['kelembabanKantong'];
		$kondisiJarum = $params['kondisiJarum'];
		$kondisiSelang = $params['kondisiSelang'];
		$statusPenerimaan = $params['statusPenerimaan'];

		// darah dropping
		if($statusPenerimaan == '2') {
			$tanggalJamAftapDropping = $params['tanggalJamAftapDropping']; 
			$this->db->set('tpld_tgl_aftaf_drh_luar_rs', "to_date('" . $tanggalJamAftapDropping . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		}

		$this->db->set('tpld_id', $idTrans);
		$this->db->set('mst_barang_mb_kode', "NULL", FALSE);
		$this->db->set('tpld_kode_fisik', $noKantongDarah);
		$this->db->set('tpld_kode_labu', "(SELECT f_get_no_labu_darah ('$jenisDarahKode', '$parentBarcode','$parentIsTambahKantong') \"barcodeKantongDarah\")", FALSE);
		$this->db->set('ref_jenis_darah_rjdrh_kode', $jenisDarahKode);
		$this->db->set('tpld_status_penerimaan', "1"); // "1"= dari UPTD,"2"=Dari RS/Faskes lain
		$this->db->set('tpld_status_labu', "1"); // '"1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah'
		$this->db->set('tpld_status_lokasi_labu', "2"); // '"1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi'
		$this->db->set('tpld_tgl_penerimaan', "to_date('" . $tanggalJamTerima . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('tpld_tgl_olah', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tpld_tgl_mutasi_terakhir', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('mst_ruang_rs_msrrs_kode', $ruangSimpanDarah);

		$sqlHitungEd = "
			(select 
				case 
						WHEN rjdrh_jenis_waktu = '1' THEN current_timestamp + ((rjd.rjdrh_masa_ed/24)|| ' hours')::interval 
						WHEN rjdrh_jenis_waktu = '2' THEN current_timestamp + (rjd.rjdrh_masa_ed || ' days')::interval
						WHEN rjdrh_jenis_waktu = '3' THEN current_timestamp + (rjd.rjdrh_masa_ed||' months')::interval
						ELSE null
				end as ed
			from ref_jenis_darah rjd
			where rjd.rjdrh_kode = '$jenisDarahKode')
		";

		$this->db->set('tpld_tgl_ed_labu', $sqlHitungEd, FALSE);
		$this->db->set('tpld_insertdate', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tpld_userinsert', $userId);
		$this->db->set('tpld_lastupdate', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tpld_userupdate', $userId);
		$this->db->set('tpld_norak', $noRakSimpanDarah);
		// $this->db->set('ref_jns_kant_uptd_rjku_kode', $jenisKantongDarah);

		$this->db->set('tpld_status_apheresis', $statusApheresis);
		$this->db->set('tpld_volume_lain', $volumeLabuDarahManual);
		//$this->db->set('ref_volume_labu_drh_rvlb_kd', $volumeLabuDarah);

		$this->db->set('trans_med_checkup_tmcp_id', $trIdPeriksaDarah);
		$this->db->set('tpld_kode_labu_asal', $parentBarcode);
		$this->db->set('ref_goldar_rgd_kode', $golonganDarahKode);
		$this->db->set('tpld_rhesus', $rhesusKode);

		$this->db->set('tpld_durasi_aftap', $durasiAftap);
		$this->db->set('ref_jns_kant_uptd_rjku_kode', $jenisKantongDarahKode);
		$this->db->set('tpld_no_lot_aftap', $noLotAftap);
		$this->db->set('tpld_merk_kantong', $merkKantong);
		$this->db->set('tpld_no_blood_mixer', $noMixer);
		$this->db->set('tpld_no_bed_donor', $noBed);
		$this->db->set('mst_pegawai_mpg_kode_aftap', $petugasKode);
		$this->db->set('tpld_nama_petugas_aftap', $petugasNama);
		$this->db->set('tpld_kondisi_kemasan', $kondisiKemasan);
		$this->db->set('tpld_warna_antikoagulan', $warnaAntikoagulan);
		$this->db->set('tpld_kelembaban_kantong', $kelembabanKantong);
		$this->db->set('tpld_kondisi_jarum', $kondisiJarum);
		$this->db->set('tpld_kondisi_selang', $kondisiSelang);

		// Add missing mandatory fields
		$this->db->set('tpld_is_ppk_lain', '0'); 
		$this->db->set('tpld_is_batal', '0');
		$this->db->set('tpld_status_release', '0');
		$this->db->set('tpld_is_for_fractionation', '0');




		$insert = $this->db->insert('trans_penerimaan_labu_darah');

		// get generated no barcode
		$this->db->select('tpld_kode_labu');
		$this->db->where('tpld_id', $idTrans);
		$getTpld = $this->db->get('trans_penerimaan_labu_darah');
		$barcodeKantongDarah = $getTpld->row()->tpld_kode_labu;

		return array(
			'status' => $insert,
			'trId' => $idTrans,
			'barcodeKantongDarah' => $barcodeKantongDarah
		);
	}

	public function dbInsertHistTransMutasiLabuDarahSimpanLabu($params) {
		$idTrans = $this->ora_get_sequence("sc_hist_trans_mutasi_labu");

		$barcodeKantongDarah = $params['barcodeKantongDarah'];
		$ruangSimpanDarah = $params['ruangSimpanDarahKode'];
		$volumeLabuDarah = $params['volumeLabuDarah'];
		$userId = $this->session->userdata('userid');
		$noRakSimpanDarah = $params['noRakSimpanDarah'];
		$trIdPenerimaanLabuDarah = $params['trIdPenerimaanLabuDarah'];
		$statusApheresis = !empty($params['apheresis']) ? $params['apheresis'] : '0';
		$statusLabu = $params['statusLabuDarahKode'];
		$volumeLabuDarahManual = $params['volumeLabuDarahManual'];

		$this->db->set('htmld_id', $idTrans);
		$this->db->set('tr_pen_labu_drh_tpld_id', $trIdPenerimaanLabuDarah);
		$this->db->set('htmld_kode_labu', $barcodeKantongDarah);
		$this->db->set('htmld_status_labu', $statusLabu); // '"1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah'
		//$this->db->set('htmld_tgl_mutasi', "to_date('" . $params['tanggalJamTerima'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('htmld_tgl_mutasi', "CURRENT_TIMESTAMP", FALSE);

		if (!empty($params['tkpasId'])) {
			$tkpasId = $params['tkpasId'];
			$this->db->set('trans_kunj_pasien_tkpas_id', $tkpasId);
		}
		if (!empty($params['noReg'])) {
			$noReg = $params['noReg'];
			$this->db->set('htmld_noreg', $noReg);
		}
		if (!empty($params['noMr'])) {
			$noMr = $params['noMr'];
			$this->db->set('htmld_nomr', $noMr);
		}

		$this->db->set('mst_ruang_rs_msrrs_kode', $ruangSimpanDarah);
		$this->db->set('htmld_norak', $noRakSimpanDarah);
		$this->db->set('htmld_insertdate', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('htmld_userinsert', $userId);
		$this->db->set('htmld_lastupdate', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('htmld_userupdate', $userId);
		$this->db->set('htmld_status_lokasi_labu', '2'); // '"1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi'

		$this->db->set('htmld_volume_lain', $volumeLabuDarahManual);
		//$this->db->set('ref_volume_labu_drh_rvlb_kd', $volumeLabuDarah);

		$insert = $this->db->insert('hist_trans_mutasi_labu_darah');

		return $insert;
	}

	public function dbGetDataKantongDarah($params) {

		$where = array();
		if (!empty($params['tanggalAwal']) && !empty($params['tanggalAkhir'])) {

			$tglAwal = $params['tanggalAwal'];
			$tglAkhir = $params['tanggalAkhir'];
			$where[] = "DATE(tpld.tpld_tgl_penerimaan) BETWEEN to_date('$tglAwal', 'DD-MM-YYYY') AND to_date('$tglAkhir','DD-MM-YYYY')";
		}

		if (!empty($params['barcodeKantongDarah'])) {

			$barcodeKantongDarah = str_replace('_', '', $params['barcodeKantongDarah']);

			if (!empty($params['barcodeSearchOperator']) && $params['barcodeSearchOperator'] == 'like') {
				$where[] = "tpld.tpld_kode_labu LIKE SUBSTR('$barcodeKantongDarah', 1, 8) || '%'";
			} else if (!empty($params['barcodeSearchOperator']) && $params['barcodeSearchOperator'] == 'findByParent') {
				$where[] = "tpld.tpld_kode_labu_asal = '$barcodeKantongDarah'";
			} else {
				$where[] = "tpld.tpld_kode_labu = '$barcodeKantongDarah'";
			}
		}

		if (!empty($params['tpldStatusLabu'])) {
			$statusLabu = $params['tpldStatusLabu'];

			$where[] = "tpld.tpld_status_labu = '$statusLabu'";
		}

		if (!empty($params['tpldStatusLokasiLabu'])) {
			$statusLabu = $params['tpldStatusLokasiLabu'];

			$where[] = "tpld.tpld_status_lokasi_labu = '$statusLabu'";
		}

		$clause = " WHERE coalesce(tpld.tpld_is_batal::text, '0') = '0' ";

		if (count($where)) {
			$clause .= 'AND ' . implode(' AND ', $where);
		}

		$sql = $this->sqlGetDataKantongDarah();
		$sql .= "
                $clause
                order by tpld.tpld_id, tpld.tpld_tgl_penerimaan desc, rjd.rjdrh_nama
        ";

		$query = $this->db->query($sql);

		return $query;
	}

	public function dbGetDataCariKantongDarah($params) {
		$where = array();
		if (!empty($params['cbCariTglAftap']) && !empty($params['tglAwalAftap']) && !empty($params['tglAkhirAftap'])) {
			$tglAwal = $params['tglAwalAftap'];
			$tglAkhir = $params['tglAkhirAftap'];
			$where[] = "DATE(tpld.tpld_tgl_penerimaan) BETWEEN to_date('$tglAwal', 'DD-MM-YYYY') AND to_date('$tglAkhir','DD-MM-YYYY')";
		}
		if (!empty($params['cbCariBarcodeKantongDarah']) AND ! empty($params['barcodeKantongDarah'])) {
			$barcodeKantongDarah = $params['barcodeKantongDarah'];
			$where[] = "tpld.tpld_kode_labu = '$barcodeKantongDarah'";
		}

		if (!empty($params['cbCariNoKantongDarah']) && !empty($params['noKantongDarah'])) {
			$noKantongDarah = $params['noKantongDarah'];
			$where[] = "LOWER(tpld.tpld_kode_fisik) = LOWER('$noKantongDarah')";
		}

		if (!empty($params['cbCariJenisDarahKode']) AND ! empty($params['jenisDarahKode'])) {
			$jenisDarahKode = $params['jenisDarahKode'];
			$where[] = "tpld.ref_jenis_darah_rjdrh_kode = '$jenisDarahKode'";
		}

		$clause = " WHERE coalesce(tpld.tpld_is_batal::text, '0') = '0' ";

		if (count($where)) {
			$clause .= 'AND ' . implode(' AND ', $where);
		}


		$sql = $this->sqlGetDataKantongDarah();
		$sql .= "
                $clause
                order by tpld.tpld_id, tpld.tpld_tgl_penerimaan desc, rjd.rjdrh_nama
        ";

		$query = $this->db->query($sql);

		return $query;
	}

	function sqlGetDataKantongDarah() {
		$sql = '
		select
			tpld.tpld_id "trIdPenerimaanLabuDarah"
			,tpld.tpld_kode_labu "barcodeKantongDarah"
			,tpld.tpld_kode_fisik "noKantongDarah"
			,tpld.tpld_durasi_aftap::integer "durasiAftap"


			,tpld.tpld_no_lot_aftap "noLotAftap"
			,tpld.tpld_merk_kantong "merkKantong"
			,tpld.tpld_no_blood_mixer "noMixer"
			,tpld.tpld_no_bed_donor "noBed"
			,tpld.mst_pegawai_mpg_kode_aftap "petugasKode"
			,tpld.tpld_nama_petugas_aftap "petugasNama"
			,tpld.tpld_kondisi_kemasan "kondisiKemasan"
			,tpld.tpld_warna_antikoagulan "warnaAntikoagulan"
			,tpld.tpld_kelembaban_kantong "kelembabanKantong"
			,tpld.tpld_kondisi_jarum "kondisiJarum"
			,tpld.tpld_kondisi_selang "kondisiSelang"


			,rg.rgd_kode "golonganDarahKode"
			,rg.rgd_nama "golonganDarahNama"
			,rg.rgd_nama || 
				CASE
					WHEN coalesce(tpld.tpld_rhesus, tmcp.tmcp_rhesus) = \'1\' THEN
						\'(+)\'
					WHEN coalesce(tpld.tpld_rhesus, tmcp.tmcp_rhesus) = \'2\' THEN
						\'(-)\'
					ELSE
						\'\'
				END AS "golonganDarahRhesusNama"
			,rjd.rjdrh_nama "jenisDarahNama"
			,rjd.rjdrh_kode "jenisDarahKode"
			,TO_CHAR(tpld.tpld_tgl_penerimaan, \'DD-MM-YYYY\') "tanggalTerima"
			,TO_CHAR(tpld.tpld_tgl_penerimaan, \'DD-MM-YYYY HH24:MI:SS\') "tanggalJamTerima"
			,TO_CHAR(tpld.tpld_tgl_penerimaan, \'YYYY-MM-DD HH24:MI:SS\') "sortTanggalTerima"
			,TO_CHAR(tpld.tpld_tgl_penerimaan, \'HH24:MI:SS\') "jamTerima"
			,TO_CHAR(tpld.tpld_tgl_aftaf_drh_luar_rs, \'DD-MM-YYYY\') "tanggalAftapDropping"
			,TO_CHAR(tpld.tpld_tgl_aftaf_drh_luar_rs, \'DD-MM-YYYY HH24:MI:SS\') "tanggalJamAftapDropping"
			,TO_CHAR(tpld.tpld_tgl_aftaf_drh_luar_rs, \'YYYY-MM-DD HH24:MI:SS\') "sortTanggalAftapDropping"
			,TO_CHAR(tpld.tpld_tgl_aftaf_drh_luar_rs, \'HH24:MI:SS\') "jamAftapDropping"
			,TO_CHAR(tpld.tpld_tgl_olah, \'DD-MM-YYYY\') "tanggalOlahDarah"
			,TO_CHAR(tpld.tpld_tgl_olah, \'DD-MM-YYYY HH24:MI:SS\') "tanggalJamOlahDarah"
			,TO_CHAR(tpld.tpld_tgl_olah, \'YYYY-MM-DD HH24:MI:SS\') "sortTanggalOlahDarah"
			,TO_CHAR(tpld.tpld_tgl_olah, \'HH24:MI:SS\') "jamOlahDarah"
			,rjdrh_jenis_waktu "jenisWaktu"
			-- "1"=Jam,"2"=Hari,"3"=Bulan
				,TO_CHAR(
				CASE
					WHEN rjd.rjdrh_kriteria_tgl_ed = \'1\' THEN -- berdasarkan tanggal aftap
						(CASE
							WHEN rjd.rjdrh_jenis_waktu = \'1\' THEN (CASE WHEN tpld.tpld_status_penerimaan = \'1\' THEN tpld.tpld_tgl_penerimaan ELSE tpld.tpld_tgl_aftaf_drh_luar_rs END) + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval 
							WHEN rjd.rjdrh_jenis_waktu = \'2\' THEN (CASE WHEN tpld.tpld_status_penerimaan = \'1\' THEN tpld.tpld_tgl_penerimaan ELSE tpld.tpld_tgl_aftaf_drh_luar_rs END) + (rjd.rjdrh_masa_ed || \' days\')::interval
							WHEN rjd.rjdrh_jenis_waktu = \'3\' THEN (CASE WHEN tpld.tpld_status_penerimaan = \'1\' THEN tpld.tpld_tgl_penerimaan ELSE tpld.tpld_tgl_aftaf_drh_luar_rs END) + (rjd.rjdrh_masa_ed||\' months\')::interval
						END)
					WHEN rjd.rjdrh_kriteria_tgl_ed = \'2\' THEN -- berdasarkan tanggal pengolahan
						(CASE
							WHEN rjd.rjdrh_jenis_waktu = \'1\' THEN tpld.tpld_tgl_olah + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval 
							WHEN rjd.rjdrh_jenis_waktu = \'2\' THEN tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed || \' days\')::interval 
							WHEN rjd.rjdrh_jenis_waktu = \'3\' THEN tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed||\' months\')::interval
						END)
				END
			, \'DD-MM-YYYY HH24:MI:SS\') "tanggalKadaluarsa"
			-- "1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah
			,TO_CHAR (
				(
					CASE
					WHEN rjd.rjdrh_jenis_waktu = \'1\' THEN tpld.tpld_tgl_olah + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval 
					WHEN rjd.rjdrh_jenis_waktu = \'2\' THEN tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed || \' days\')::interval
					WHEN rjd.rjdrh_jenis_waktu = \'3\' THEN tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed||\' months\')::interval
					END),
				\'DD-MM-YYYY HH24:MI:SS\') "tanggalKadaluarsaOlah"
			,tpld.tpld_status_labu "statusLabuDarahKode"
			,(
					CASE
							WHEN tpld.tpld_status_labu = \'1\' THEN \'Baru\'
							WHEN tpld.tpld_status_labu = \'2\' THEN \'Dimusnahkan\'
							WHEN tpld.tpld_status_labu = \'3\' THEN \'Diberiksan ke Pasien\'
							WHEN tpld.tpld_status_labu = \'4\' THEN \'Sudah Diolah\'
							ELSE \'-\'
					END
			) "statusLabuDarahTeks"
			-- "1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi
			,tpld.tpld_status_lokasi_labu "statusLokasiLabuDarahKode"
			,(
					CASE
							WHEN tpld.tpld_status_lokasi_labu  = \'1\' THEN \'Di Ruang Karantina\'
							WHEN tpld.tpld_status_lokasi_labu  = \'2\' THEN \'Proses Pengolahan\'
							WHEN tpld.tpld_status_lokasi_labu  = \'3\' THEN \'Di Ruang Penyimpanan\'
							WHEN tpld.tpld_status_lokasi_labu  = \'4\' THEN \'Proses Cross Match\'
							WHEN tpld.tpld_status_lokasi_labu  = \'5\' THEN \'Distribusi\'
					END
			) "statusLokasiLabuDarahTeks"
			,tpld.ref_jns_kant_uptd_rjku_kode "jenisKantongDarahKode"
			,rjku.rjku_nama "jenisKantongDarahTeks"
			,rjku.rjku_jumlah "jumlahKantong"
			,tpld.mst_ruang_rs_msrrs_kode "ruangSimpanDarahKode"
			,tpld.tpld_norak "noRakSimpanDarah"
			,CASE 
				WHEN tpld.tpld_status_apheresis != \'1\' THEN
					tpld.ref_volume_labu_drh_rvlb_kd 
				ELSE
					\'\' || tpld.tpld_volume_lain
			END "volumeLabuDarah"
			,CASE 
				WHEN tpld.tpld_status_apheresis != \'1\' THEN
					(
						select rvld.rvlb_nama
						from ref_volume_labu_darah rvld
						where rvld.rvlb_kode = tpld.ref_volume_labu_drh_rvlb_kd 
					)
				ELSE
					\'\' || tpld.tpld_volume_lain
			END "volumeLabuDarahTeks"
			,tpld.tpld_volume_lain "volumeLabuDarahManual"
			,tmcp.tmcp_id "trIdPeriksaDarah"
			,case when tsld.tsld_id is not null then \'1\' ELSE \'0\' END AS "isSkrining"
			,tpld.tpld_kode_labu_asal "barcodeKantongDarahAsal"
			,rjd.rjdrh_is_tambah_kantong "isTambahKantong"
			,nvl(tpld.tpld_rhesus, tmcp.tmcp_rhesus) "rhesusKode"
			,tmcp.tmcp_nama_petugas_aftap "namaPetugasAftap"
			,tpld.tpld_status_apheresis "apheresis"
			,rjd.rjdrh_label_suhu "suhuSimpan"
			,tpld.tpld_status_penerimaan "statusPenerimaan"
			,mkld.mkld_kode "kodeMerkKantong"
			,tpld.det_mst_kant_labu_drh_dmkld_kd "kodeDetailKantong"
		FROM trans_penerimaan_labu_darah tpld
		LEFT JOIN (
					select  row_number()
						over (partition by mst_pend_drh_mpd_no_kartu order by tmcp_tgl_med_check desc) as rn
						, sub_tmcp.*
					from trans_med_check_pendonor sub_tmcp
				where 	nvl(sub_tmcp.tmcp_isbatal, \'0\') = \'0\'
						and nvl(sub_tmcp.tmcp_status_diterima, \'0\') = \'1\'
						and nvl(sub_tmcp.tmcp_status_diterima_labu, \'0\') = \'1\'
		) tmcp on tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id
		left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
		left join ref_goldar rg on rg.rgd_kode = nvl(tpld.ref_goldar_rgd_kode, tmcp.ref_goldar_rgd_kode)
		left join ref_jenis_kantong_uptd rjku on tpld.ref_jns_kant_uptd_rjku_kode = rjku.rjku_kode
		left join ( 
			select max(sub_tsld.tsld_id) tsld_id, sub_tsld.tsld_kode_labu 
			from trans_skrining_labu_darah sub_tsld
			group by sub_tsld.tsld_kode_labu
		) tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu
		left join det_mst_kantong_labu_darah dmkld on dmkld.dmkld_kode = tpld.det_mst_kant_labu_drh_dmkld_kd
		left join mst_kantong_labu_darah mkld on mkld.mkld_kode = dmkld.mst_kant_labu_darah_mkld_kd
		';

		return $sql;
	}

	public function dbGetMapOptionsJenisDarah($params) {
		$jenisDarahKode = $params['jenisDarahKode'];

		$query = $this->db->query("
				select rjd.rjdrh_kode \"id\"
					, rjd.rjdrh_nama \"text\"
				from ref_jenis_darah rjd
				where 	rjd.rjdrh_isaktif = '1'
						and '|' || rjd.rjdrh_parent || '|' like '%|' || '$jenisDarahKode' || '|%'
				order by rjd.rjdrh_nama
				");

		return $query;
	}

	public function dbGetSkriningReaktif($params = array()) {
		$barcodeKantongDarah = str_replace('_', '', $params['barcodeKantongDarah']);

		$query = $this->db->query("
							select	(string_agg(coalesce(rstd_nama::text, '-'), ', ' order by tsld.ref_skrin_tes_drh_rstd_kode)) \"listskriningreaktif\"
							from trans_skrining_labu_darah tsld
							join (
								select * from (
									select 	row_number() over (partition by sub_tsld.tsld_kode_labu, sub_tsld.ref_skrin_tes_drh_rstd_kode order by sub_tsld.tsld_id desc) as rn
											,sub_tsld.tsld_id
											,sub_tsld.tsld_hasil
											,sub_rstd.rstd_nama
									from trans_skrining_labu_darah sub_tsld	
									join ref_skrining_tes_darah sub_rstd on sub_rstd.rstd_kode = sub_tsld.ref_skrin_tes_drh_rstd_kode
									where sub_tsld.tsld_kode_labu = '$barcodeKantongDarah'
								) tmp_tsld 
								where tmp_tsld.rn = '1' and tmp_tsld.tsld_hasil = '1'
							) max_tsld on tsld.tsld_id = max_tsld.tsld_id		
				");

		return $query;
	}

	public function dbGetRefSkrining($params = array()) {
		$query = $this->db->query("
			select  rstd.rstd_kode \"jenisDarahKode\"
					,rstd.rstd_nama \"jenisDarahNama\"
			from ref_skrining_tes_darah rstd
			where rstd.rstd_isaktif = '1' and rstd.rstd_tipe = '1'
			order by rstd.rstd_nama					
		");

		return $query;
	}

	public function dbGetRefJenisDarah() {
		$query = $this->db->query('
			select  rjd.rjdrh_kode "jenisDarahKode"
					,rjd.rjdrh_nama "jenisDarahNama"
			from ref_jenis_darah rjd
			where rjd.rjdrh_isaktif = \'1\'
			order by rjd.rjdrh_nama
		');

		return $query;
	}

	public function dbGetDetailKirimLabuDarah($params = array()) {
		$this->db->select("distinct dtkl.dtkldu_id", FALSE);
		$this->db->select("dtkl.dtkldu_status_penerimaan as status_penerimaan");
		$this->db->select("tpld.tpld_status_penerimaan as status_penerimaan_dropping");
		$this->db->join("trans_penerimaan_labu_darah tpld", "tpld.tpld_kode_labu = dtkl.dtkldu_kode_labu");
		$this->db->where("dtkl.dtkldu_kode_labu", $params['barcodeKantongDarah']);
		$this->db->order_by("dtkldu_id", "DESC");
		$getStatusTerimaKantong = $this->db->get("det_tr_kirim_labu_darah_uptd dtkl");

		return $getStatusTerimaKantong;
	}

}

/*
 * End of file trans_olah_darah_model.php
 * Location: /application/modules/uptd/models/
 */