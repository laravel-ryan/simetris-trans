<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class trans_ubah_nokantong_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}

	public function dbUpdateTransMedCheckPendonor($params = array()) {
		$this->load->model('uptd/trans_periksa_darah_model');

		$userId = $this->session->userdata('userid');
		$dataUser = $this->trans_periksa_darah_model->dbGetDataPegByUserId($userId);
		$kodePegUser = $dataUser['kodePegawai'];
		$namaUser = $dataUser['namaLengkap'];
		$jenisKantongDarah = $params['hiddenJenisDarah'];
		// $volumeLabuDarah = $params['volumeLabuDarah'];
		// $statusLabuDarah = !empty($params['statusLabuDarah']) ? $params['statusLabuDarah'] : '0';

		$alasanDitolak = '';
		$keteranganDitolak = '';
		// if (!$statusLabuDarah) {
		// 	$alasanDitolak = '01';
		// 	$keteranganDitolak = $params['inputKeteranganDiganti'];
		// }

		// $statusApheresis = !empty($params['apheresis']) ? $params['apheresis'] : '0';

		// $volumeApheresis = '';
		// if ($statusApheresis) {
		// 	$volumeApheresis = $params['volumeApheresis'];
		// }

		// $this->db->set('tmcp_status_diterima_labu', $statusLabuDarah);
		$this->db->set('ref_alasan_rals_kode', $alasanDitolak);
		$this->db->set('tmcp_alasan_labu', $keteranganDitolak);
		$this->db->set('ref_jns_kant_uptd_rjku_kode', $jenisKantongDarah);
		// $this->db->set('tmcp_status_apheresis', $statusApheresis);
		$this->db->set('mst_pegawai_mpg_kode_aftap', $kodePegUser);
		$this->db->set('tmcp_nama_petugas_aftap', $namaUser);
		// $this->db->set('lshri_tgl_verif', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tmcp_userupdate', $userId);

		$this->db->where('tmcp_id', $params['hiddenTrIdPeriksaDarah']);
		$update = $this->db->update('trans_med_check_pendonor');

		return $update;
	}

	public function dbInsertTransUbahLabuDarah($postData){

		$idTransx = $this->ora_get_sequence("sc_trans_ubah_labu_darah");

		$data = $this->dbGetDataLabuDarah($postData);

		$row = $data->row_array();

		$hiddenIdTrans = $row['idTrans'];

		$kodeFisikLama = strtoupper($postData['noKantongDarah']);
		$noKantongDarah = $row['noKantongDarah'];
		$userId = $this->session->userdata('userid');
		$noRakSimpanDarah = $row['noRakSimpanDarah'];
		$trIdPenerimaanLabuDarah = $row['trIdPenerimaanLabuDarah'];
		$keteranganDiubah = $postData['inputKeteranganDiganti'];
		$noMr = $row['noRmPasien'];

		$this->db->set('tuld_id', $idTransx);
		$this->db->set('tuld_tpld_id', $hiddenIdTrans);
		$this->db->set('tuld_kode_fisik_lama', $kodeFisikLama);
		$this->db->set('tuld_kode_fisik_baru', $noKantongDarah);
		$this->db->set('tuld_ket_ubah', $keteranganDiubah);
		$this->db->set('tuld_updatedate', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('tuld_userupdate', $userId);
	
		$insert = $this->db->insert('trans_ubah_labu_darah');

		return $insert;
	}

	public function dbUpdateTransPenerimaanLabuDarah($params) {
		// var_dump($params); die();

		$barcodeKantongDarah = $params['barcodeKantongDarah'];
		$noKantongDarah = strtoupper($params['noKantongDarah']);
		$jenisKantongDarah = $params['hiddenJenisDarah'];
		$userId = $this->session->userdata('userid');
		// $statusApheresis = !empty($params['apheresis']) ? $params['apheresis'] : '0';

		$this->db->set('tpld_kode_fisik', $noKantongDarah);
		$this->db->set('tpld_lastupdate', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('tpld_userupdate', $userId);
		$this->db->set('ref_jns_kant_uptd_rjku_kode', $jenisKantongDarah);
		// $this->db->set('tpld_status_apheresis', $statusApheresis);
		// kasus apheresis -> barcode sudah digenerate ketika pemeriksaan awal tetapi tgl penerimaan masih kosong
		// set tanggal penerimaan jika blm ada
		$data = $this->dbGetDataLabuDarah($params);
		$row = null;

		if ($data->num_rows() > 0) {
			$row = $data->row();
			if (!$row->tglPenerimaan) {
				$this->db->set('tpld_tgl_penerimaan', "CURRENT_TIMESTAMP", FALSE);
			}
		}

		// if ($statusApheresis) {
		// 	$volumeApheresis = $params['volumeApheresis'];
		// 	$this->db->set('tpld_volume_lain', $volumeApheresis);

		// 	if ($data->num_rows() > 0) {
		// 		$row = $data->row();
		// 		// hanya jika data apheresis baru (dari trans_periksa_darah), update lokasi_labu kembali menjadi di ruang karantina
		// 		if ($row->statusLokasiLabuKode == '7') {
		// 			$this->db->set('tpld_status_labu', "1"); // '"1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah',"5"=lain-lain,"6"=apheresis
		// 			$this->db->set('tpld_status_lokasi_labu', "1"); // '"1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi', "6"=lain-lain, "7"=apheresis
		// 		}
		// 	}
		// } else {
		// 	FALSE;
		// }

		$this->db->where('tpld_kode_labu', $barcodeKantongDarah);

		if(!empty($row) && ($row->kodeJenisDarah == JENIS_DARAH_WB)) {
			$this->db->or_where('tpld_kode_labu_asal', $barcodeKantongDarah);

		}
		$update = $this->db->update('trans_penerimaan_labu_darah');

		return $update;
	}
	public function dbUpdateDetTransKirimLabuDarah($params) {
		$noKantongDarah = strtoupper($params['noKantongDarah']);
		$noKantongDarahOld = strtoupper($params['noKantongDarahOld']);
		$userId = $this->session->userdata('userid');

		$this->db->set('dtkldu_kode_fisik', $noKantongDarah);
		$this->db->set('dtkldu_lastupdate', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('dtkldu_userupdate', $userId);
		$this->db->where('dtkldu_kode_fisik', $noKantongDarahOld);
		$update = $this->db->update('det_tr_kirim_labu_darah_uptd');

		return $update;
	}
	public function dbSimpanAftap($postData) {

		$response = array(
			'status' => FALSE,
			'barcodeKantongDarah' => '',
			'msg' => ''
		);

		$this->db->trans_begin();
		if (!empty($postData['statusLabuDarah'])) {
			$postData['statusLabuDarah'] = '1';
		} else {
			$postData['statusLabuDarah'] = '0';
		}

		$noKantongDarah = trim(strtoupper($postData['noKantongDarah']));
		$refJenisDarahDefault = get_konstanta_string('jenis_darah_default_aftap');
		if(!empty($postData['jenisDarah'])) {
			$refJenisDarahDefault = $postData['jenisDarah'];
		}

		$this->db->from('trans_penerimaan_labu_darah tpld');
		$this->db->where('tpld_kode_fisik', $noKantongDarah);
		// nonaktifkan pengecekan jenis darah default atas permintaan uptd 20 juni 2025
		//$this->db->where("ref_jenis_darah_rjdrh_kode", $refJenisDarahDefault);
		$this->db->where("tpld_is_batal", '0');

		$checkExist = $this->db->get();
		if ($checkExist->num_rows() > 0) {
			$response['msg'] = "Nomor kantong darah <b>$noKantongDarah</b> sudah digunakan. Silakan gunakan nomor kantong darah yang lain.";
			return $response;
		}

		$updateTmcp = $this->dbUpdateTransMedCheckPendonor($postData);
		$updateTpld = $this->dbUpdateTransPenerimaanLabuDarah($postData);
		$updateDetTrld = $this->dbUpdateDetTransKirimLabuDarah($postData);
		$insertTulb = $this->dbInsertTransUbahLabuDarah($postData);

		$response['barcodeKantongDarah'] = $postData['barcodeKantongDarah'];

		if ($updateTmcp && $updateTpld && $updateDetTrld && $insertTulb) {
			$response['msg'] = 'Perubahan data aftap berhasil disimpan.';
		} else {
			$response['msg'] = 'Terjadi kesalahan saat menyimpan perubahan data aftap.';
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
		if (!empty($params['cbCariTglRegDonor']) && !empty($params['tglAwal']) && !empty($params['tglAkhir'])) {

			$tglAwal = $params['tglAwal'];
			$tglAkhir = $params['tglAkhir'];
			$where[] = "tmcp.tmcp_tgl_registrasi::date between to_date('$tglAwal','DD-MM-YYYY') and to_date('$tglAkhir','DD-MM-YYYY')";
		}

		if (!empty($params['cbCariNoKartuDonor']) && !empty($params['cariNoKartuDonor'])) {

			$noKartuDonor = $params['cariNoKartuDonor'];
			$where[] = "mpd_no_kartu = '$noKartuDonor'";
		}

		if (!empty($params['cbCariNamaDonor']) && !empty($params['cariNamaDonor'])) {

			$namaDonor = $params['cariNamaDonor'];
			$where[] = "LOWER(mpd_nama_pendonor) LIKE LOWER('%$namaDonor%')";
		}

		if (!empty($params['cbCariAlamatDonor']) && !empty($params['alamatDonor'])) {

			$alamatDonor = $params['alamatDonor'];
			$where[] = "LOWER(mpd_alamat) LIKE LOWER('%$alamatDonor%')";
		}
		if (!empty($params['cbCariBarcodeKantongDarah']) && !empty($params['cariBarcodeKantongDarah'])) {

			$barcodeKantongDarah = $params['cariBarcodeKantongDarah'];
			$where[] = "tpld_kode_labu = '$barcodeKantongDarah'";
		}
		if (!empty($params['cbCariNoKantongDarah']) && !empty($params['cariNoKantongDarah'])) {

			$noKantongDarah = $params['cariNoKantongDarah'];
			$where[] = "LOWER(tpld_kode_fisik) = LOWER('$noKantongDarah')";
		}

		$clause = "where tmcp.tmcp_status_diterima = '1'
				--and nvl(tpld.tpld_status_labu, '1') = '1'
				--and nvl(tpld_status_lokasi_labu, '1') = '1' 
				";

		if (count($where)) {
			$clause .= 'AND ' . implode(' AND ', $where);
		} else {
			$clause .= "and tmcp.tmcp_tgl_registrasi between to_timestamp('" . date('d-m-Y') . " 00:00:00','DD-MM-YYYY HH24:MI:SS') and to_timestamp('" . date('d-m-Y') . " 23:59:59','DD-MM-YYYY HH24:MI:SS')";
		}

		$arrAddonCriteria = array(
			'getAllRnTpld' => TRUE
		);

		$sql = $this->trans_reg_donor_model->sqlListDataDonor($clause, $arrAddonCriteria);
		$sql .= " ORDER BY tmcp.tmcp_tgl_med_check DESC";


		$query = $this->db->query($sql);

		return $query;
	}

	public function dbGetDataLabuDarah($params = array()) {

		$barcodeKantongDarah = $params['barcodeKantongDarah'];

		$sql = $this->db->query('
                SELECT  tpld.tpld_kode_labu "barcodeKantongDarah"
                		,tpld.tpld_id "idTrans"
                        ,UPPER(tpld.tpld_kode_fisik) "noKantongDarah"
                        ,tpld.tpld_id "trIdPenerimaanLabuDarah"
                        ,rg.rgd_nama "golonganDarahNama"
                        ,tmcp.tmcp_rhesus "rhesusKode"
                        ,CASE
                            WHEN tmcp.tmcp_rhesus = \'1\' THEN
                                \'POSITIF (+)\'
                            ELSE
                                \'NEGATIF (-)\'
                        END AS "rhesus"
                        ,rjd.rjdrh_nama "jenisDarahNama"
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
                    ,ref_jenis_darah_rjdrh_kode AS "kodeJenisDarah"
                FROM (
                       select
					    row_number() over (
					        partition by mst_pend_drh_mpd_no_kartu
					        order by sub_tmcp.tmcp_id desc
					    ) as rn,
					    sub_tmcp.*
					from trans_med_check_pendonor sub_tmcp
					where coalesce(sub_tmcp.tmcp_isbatal, \'0\') = \'0\'
					-- and sub_tmcp.tmcp_status_diterima_labu = \'1\'

                ) TMCP
                left join trans_penerimaan_labu_darah tpld on tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id and coalesce(tpld_is_batal,\'0\') = \'0\'
                left join ref_goldar rg on rg.rgd_kode = tmcp.ref_goldar_rgd_kode
                left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
                WHERE   tpld.tpld_kode_labu = \'' . $barcodeKantongDarah . '\'');
		return $sql;
	}

	public function dbGetRefAlasanDitolakUptd($settings = array()) {

		if (!empty($settings)) {
			if (array_key_exists('ralsKode', $settings)) {
				$ralsKode = $settings['ralsKode'];
				$this->db->where('rals_rjtrans_kode', $ralsKode);
			}
		}

		$this->db->select('RALS_KODE "id", RALS_NAMA "text"', FALSE);
		$this->db->from('ref_alasan');
		$this->db->where('rals_isaktif', '1');
		$this->db->order_by('rals_nama', 'ASC');

		$data = $this->db->get();

		return $data;
	}

	public function dbIsEditAllowed($params) {
		$trIdPeriksaDarah = $params['hiddenTrIdPeriksaDarah'];

		$query = $this->db->query("
					SELECT	CASE WHEN TSLD.TSLD_KODE_LABU IS NOT NULL THEN '1' ELSE '0' END \"sudahSkrining\"
							,CASE WHEN TPLD.TPLD_STATUS_LABU = '4' THEN '1' ELSE '0' END \"sudahOlahDarah\"
							,CASE WHEN TPLD.TPLD_STATUS_LOKASI_LABU = '3' THEN '1' ELSE '0' END \"sudahDiRuangSimpan\"
							,TMCP_STATUS_APHERESIS \"statusApheresis\"
					FROM TRANS_MED_CHECK_PENDONOR TMCP
					JOIN (
							SELECT  ROW_NUMBER()
									OVER (PARTITION BY TRANS_MED_CHECKUP_TMCP_ID ORDER BY SUB_TPLD.TPLD_ID ASC) AS RN
									, SUB_TPLD.*				
							FROM TRANS_PENERIMAAN_LABU_DARAH SUB_TPLD
					) TPLD ON TMCP.TMCP_ID = TPLD.TRANS_MED_CHECKUP_TMCP_ID AND TPLD.RN = '1'
					LEFT JOIN (
							SELECT	ROW_NUMBER()
										OVER (PARTITION BY SUB_TSLD.TSLD_KODE_LABU, SUB_TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ORDER BY SUB_TSLD.TSLD_ID DESC) AS RN
									, SUB_TSLD.*
							FROM TRANS_SKRINING_LABU_DARAH SUB_TSLD
					) TSLD ON TSLD.TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU AND TSLD.RN = '1'
					WHERE TMCP.TMCP_ID = '$trIdPeriksaDarah'
					GROUP BY TSLD.TSLD_KODE_LABU, TPLD.TPLD_STATUS_LABU, TPLD_STATUS_LOKASI_LABU, TMCP_STATUS_APHERESIS
				");

		if ($query->num_rows() > 0) {
			return $query->row_array();
		} else {
			$return = array(
				"sudahSkrining" => FALSE,
				"sudahOlahDarah" => FALSE,
				"sudahDiRuangSimpan" => FALSE,
			);
			return $return;
		}
	}

	public function dbGetSkriningByParams($params) {
		$barcodeKantongDarah = $params['barcodeKantongDarah'];

		$query = $this->db->query("
				SELECT TSLD.TSLD_KODE_LABU \"barcodeKantongDarah\"
					   ,LISTAGG(RSTD.RSTD_KODE, '#') WITHIN GROUP (ORDER BY RSTD.RSTD_KODE) \"reaktifKode\"
					   ,LISTAGG(RSTD.RSTD_NAMA, ', ') WITHIN GROUP (ORDER BY RSTD.RSTD_KODE) \"reaktifNama\"
					   ,LISTAGG(TSLD.TSLD_HASIL, '#') WITHIN GROUP (ORDER BY RSTD.RSTD_KODE) \"hasil\"
				FROM (
					SELECT	ROW_NUMBER()
								OVER (PARTITION BY SUB_TSLD.TSLD_KODE_LABU, SUB_TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ORDER BY SUB_TSLD.TSLD_ID DESC) AS RN
							, SUB_TSLD.*
					FROM TRANS_SKRINING_LABU_DARAH SUB_TSLD
				) TSLD 
				LEFT JOIN REF_SKRINING_TES_DARAH RSTD ON RSTD.RSTD_KODE = TSLD.REF_SKRIN_TES_DRH_RSTD_KODE
				WHERE 	TSLD.RN = '1'
						AND TSLD.TSLD_KODE_LABU = '$barcodeKantongDarah'
				GROUP BY TSLD.TSLD_KODE_LABU
				");

		return $query;
	}

}