<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_simpan_labu_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}

	public function dbSimpanLabu($data) {
		$this->db->trans_begin();

		$this->dbUpdateTransMedCheckPendonor($data);
		$this->dbUpdateTransPenerimaanLabuDarah($data);
		$this->dbInsertHistTransMutasiLabuDarahSimpanLabu($data);

		if ($this->db->trans_status() == TRUE) {
			$this->db->trans_commit();

			return TRUE;
		} else {
			$this->db->trans_rollback();

			return FALSE;
		}
	}

	public function dbUpdateTransMedCheckPendonor($params) {
		$data = $params->row_array();
		$userId = $this->session->userdata('userid');

		$this->db->set("tmcp_status_diterima_labu", '1');
		$this->db->set("tmcp_userupdate", $userId);
		$this->db->set("tmcp_lastupdate", "current_timestamp", false);

		$this->db->where("tmcp_id", $data['trIdPeriksaDarah']);
		$update = $this->db->update("trans_med_check_pendonor");

		return $update;
	}

	public function dbUpdateTransPenerimaanLabuDarah($params) {
		$data = $params->row_array();
		$userId = $this->session->userdata('userid');
		$barcodeKantongDarah = $data['barcodeKantongDarah'];

		//$this->db->set("tpld_status_labu", '4'); // "1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah
		$this->db->set("tpld_status_lokasi_labu", '3'); // "1"=di ruang karantina,"2"=pengolahan,"3"=di ruang penyimpanan,"4"=cross match,"5"=distribusi
		$this->db->set("tpld_userupdate", $userId);
		$this->db->set("tpld_lastupdate", "current_timestamp", false);
		$this->db->set("tpld_tgl_mutasi_terakhir", "current_timestamp", false);

		$this->db->where("tpld_kode_labu", $barcodeKantongDarah);
		$update = $this->db->update("trans_penerimaan_labu_darah");

		return $update;
	}

	public function dbInsertHistTransMutasiLabuDarahSimpanLabu($params) {
		$idTrans = $this->ora_get_sequence("sc_hist_trans_mutasi_labu");

		$data = $params->row_array();

		$barcodeKantongDarah = $data['barcodeKantongDarah'];
		$ruangSimpanDarah = $data['ruangSimpanDarahKode'];
		$volumeLabuDarah = $data['volumeLabuDarah'];
		$userId = $this->session->userdata('userid');
		$noRakSimpanDarah = $data['noRakSimpanDarah'];
		$trIdPenerimaanLabuDarah = $data['trIdPenerimaanLabuDarah'];
		$statusApheresis = !empty($data['apheresis']) ? $data['apheresis'] : '0';

		$this->db->set('htmld_id', $idTrans);
		$this->db->set('tr_pen_labu_drh_tpld_id', $trIdPenerimaanLabuDarah);
		$this->db->set('htmld_kode_labu', $barcodeKantongDarah);
		$this->db->set('htmld_status_labu', '4'); // '"1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah'
		$this->db->set('htmld_tgl_mutasi', "CURRENT_TIMESTAMP", FALSE);

		if (!empty($data['tkpasId'])) {
			$tkpasId = $data['tkpasId'];
			$this->db->set('trans_kunj_pasien_tkpas_id', $tkpasId);
		}
		if (!empty($data['noReg'])) {
			$noReg = $data['noReg'];
			$this->db->set('htmld_noreg', $noReg);
		}
		if (!empty($data['noMr'])) {
			$noMr = $data['noMr'];
			$this->db->set('htmld_nomr', $noMr);
		}

		$this->db->set('mst_ruang_rs_msrrs_kode', $ruangSimpanDarah);
		$this->db->set('htmld_norak', $noRakSimpanDarah);
		$this->db->set('htmld_insertdate', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('htmld_userinsert', $userId);
		$this->db->set('htmld_lastupdate', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('htmld_userupdate', $userId);
		$this->db->set('htmld_status_lokasi_labu', '3'); // '"1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi'

		if ($statusApheresis) {
			$this->db->set('htmld_volume_lain', $volumeLabuDarah);
		} else {
			$this->db->set('ref_volume_labu_drh_rvlb_kd', $volumeLabuDarah);
		}

		$insert = $this->db->insert('hist_trans_mutasi_labu_darah');

		return $insert;
	}

	public function dbGetDataLabuDarah($params = array()) {

		$where = array();

		$where[] = "tpld.tpld_is_batal = '0'";
		if (!empty($params['cbCariTanggalTerima']) && !empty($params['tanggalAwal']) && !empty($params['tanggalAkhir'])) {

			$tglAwal = $params['tanggalAwal'];
			$tglAkhir = $params['tanggalAkhir'];
			$where[] = "tpld.tpld_tgl_penerimaan BETWEEN TO_TIMESTAMP('$tglAwal', 'DD-MM-YYYY HH24:MI') AND TO_TIMESTAMP('$tglAkhir','DD-MM-YYYY HH24:MI')";
		}

		if (!empty($params['cbCariBarcodeKantongDarah']) && !empty($params['barcodeKantongDarah'])) {

			$barcodeKantongDarah = $params['barcodeKantongDarah'];

			$where[] = "tpld.tpld_kode_labu = '$barcodeKantongDarah'";
		}

		if (!empty($params['cbCariGolDarah']) && !empty($params['golDarah'])) {

			$golDarah = $params['golDarah'];

			$where[] = "tpld.ref_goldar_rgd_kode = '$golDarah'";
		}

		if (!empty($params['cbCariKomponenDarah']) && isset($params['komponenDarah'])) {

			$komponenDarah = $params['komponenDarah'];
			if($komponenDarah != '') {
				$where[] = "tpld.ref_jenis_darah_rjdrh_kode = '$komponenDarah'";
			}
		}

		if (!empty($params['cbCariNoKantongDarah']) && !empty($params['noKantongDarah'])) {

			$noKantongDarah = $params['noKantongDarah'];
			$where[] = "LOWER(tpld.tpld_kode_fisik) = LOWER('$noKantongDarah')";
		}

		if (!empty($params['statusLokasiLabu'])) {
			$statusLokasiLabu = $params['statusLokasiLabu'];
			$where[] = "tpld.tpld_status_lokasi_labu = '$statusLokasiLabu'";
		}

		if (!empty($params['cbStatusCrossMatch']) && !empty($params['statusCrossMatch'])) {
			$statusCrossMatch = $params['statusCrossMatch'];
			$where[] = "tpld.tpld_status_lokasi_labu = '$statusCrossMatch'";
		}

		//$clause = "WHERE TPLD_STATUS_LOKASI_LABU = '3' ";
		$clause = "";

		if (count($where)) {
			//$clause .= 'AND ' . implode(' AND ', $where);
			$clause .= 'WHERE ' . implode(' AND ', $where);
		}


		if (isset($params['statusDiterimaLabu'])) {
			$statusDiterimaLabu = $params['statusDiterimaLabu'];
		} else {
			$statusDiterimaLabu = '1';
		}

		$addLimitSelectHead = '';
		$addLimitSelectTail = '';
		if (isset($params['start']) && isset($params['length'])) {
			$start = intval($params['start']); // datatable start row from 0
			$length = intval($params['length']);

			$addLimitSelectTail = " LIMIT $length OFFSET $start";
		}

		if (isset($params['selectSqlCount']) && $params['selectSqlCount']) {
			$sql = '';
			$sql .= $addLimitSelectHead;
			$sql .= '
					select	count(tpld.tpld_kode_labu) AS "totalRows"
					from trans_penerimaan_labu_darah tpld
					left join (
							select  row_number()
									over (partition by mst_pend_drh_mpd_no_kartu order by tmcp_tgl_med_check desc) as rn
									, sub_tmcp.*
							from trans_med_check_pendonor sub_tmcp
							where 	coalesce(sub_tmcp.tmcp_isbatal::text, \'0\') = \'0\'
											and coalesce(sub_tmcp.tmcp_status_diterima::text, \'0\') = \'1\'
											and coalesce(sub_tmcp.tmcp_status_diterima_labu::text, \'0\') = \'' . $statusDiterimaLabu . '\'
					) tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
					left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
					left join ref_goldar rg on rg.rgd_kode = coalesce(tpld.ref_goldar_rgd_kode, tmcp.ref_goldar_rgd_kode)
				';
			$sql .= $clause;
			$sql .= $addLimitSelectTail;
		} else {

			$orderBy = '';
			if (isset($params['order'][0]['column']) && isset($params['order'][0]['dir'])) {
				$tblColSetting = array(
					1 => 'barcodeKantongDarah',
					2 => 'noKantongDarah',
					3 => 'golonganDarahNama',
					4 => 'jenisDarahNama',
					5 => 'tanggalTerima',
					6 => 'tanggalKadaluarsa'
				);
				// get from index: 0 -> only single order
				$orderColumnIndex = $params['order'][0]['column'];
				$orderDirection = $params['order'][0]['dir'];

				$orderBy .= 'ORDER BY "' . $tblColSetting[$orderColumnIndex] . '" ' . $orderDirection;
			}

			$sql = '';
			$sql .= $addLimitSelectHead;
			$sql .= '
				SELECT ROW_NUMBER() OVER (ORDER BY tpld.tpld_id DESC) as "rowNumber",
					tpld.tpld_id AS "trIdPenerimaanLabuDarah",
					tmcp_id AS "trIdPeriksaDarah",
					tpld.tpld_kode_labu AS "barcodeKantongDarah",
					UPPER(tpld.tpld_kode_fisik) AS "noKantongDarah",
					rg.rgd_kode AS "golonganDarahKode",
					rg.rgd_nama AS "golonganDarahNama",
					coalesce(tpld.tpld_rhesus, tmcp.tmcp_rhesus) AS "rhesusKode",
					CASE WHEN coalesce(tpld.tpld_rhesus, tmcp.tmcp_rhesus) = \'1\' THEN \'(+)\' WHEN coalesce(tpld.tpld_rhesus, tmcp.tmcp_rhesus) = \'2\' THEN \'(-)\' END AS "rhesus",
					rg.rgd_kode_warna "kodeWarnaGolonganDarah",
					rjd.rjdrh_nama "jenisDarahNama",
					rjd.rjdrh_kode "jenisDarahKode",
					TO_CHAR(tpld.tpld_tgl_penerimaan, \'DD-MM-YYYY HH24:MI:SS\') "tanggalTerima"
					,rjd.rjdrh_jenis_waktu "jenisWaktu"
					-- "1"=Jam,"2"=Hari,"3"=Bulan
					-- ,TO_CHAR((CASE
					-- 		WHEN RJD.RJDRH_JENIS_WAKTU = \'1\' THEN TPLD.TPLD_TGL_PENERIMAAN + (RJD.RJDRH_MASA_ED/24)
					-- 		WHEN RJD.RJDRH_JENIS_WAKTU = \'2\' THEN TPLD.TPLD_TGL_PENERIMAAN + RJD.RJDRH_MASA_ED
					-- 		WHEN RJD.RJDRH_JENIS_WAKTU = \'3\' THEN ADD_MONTHS(TPLD.TPLD_TGL_PENERIMAAN, RJD.RJDRH_MASA_ED)
					-- 	END), \'DD-MM-YYYY HH24:MI:SS\') "tanggalKadaluarsa"

					,to_char((case when tpld.tpld_kode_labu_asal is not null then 
						case
							when rjd.rjdrh_kriteria_tgl_ed = \'1\' and tpld2.tpld_tgl_aftaf_drh_luar_rs is not null then -- berdasarkan tanggal aftap
								(case
								   	when rjd.rjdrh_jenis_waktu = \'1\' then tpld2.tpld_tgl_aftaf_drh_luar_rs + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval
									when rjd.rjdrh_jenis_waktu = \'2\' then tpld2.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || \' days\')::interval
									when rjd.rjdrh_jenis_waktu = \'3\' then tpld2.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || \' months\')::interval
								end)
							
							when rjd.rjdrh_kriteria_tgl_ed = \'1\' and tpld2.tpld_tgl_aftaf_drh_luar_rs is null then -- berdasarkan tanggal aftap
								(case
									when rjd.rjdrh_jenis_waktu = \'1\' then tpld.tpld_tgl_penerimaan + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval
									when rjd.rjdrh_jenis_waktu = \'2\' then tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed || \' days\')::interval
									when rjd.rjdrh_jenis_waktu = \'3\' then tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed || \' months\')::interval
								end)
							when rjd.rjdrh_kriteria_tgl_ed = \'2\' then -- berdasarkan tanggal pengolahan
								(case
									when rjd.rjdrh_jenis_waktu = \'1\' then tpld.tpld_tgl_olah + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval  
									when rjd.rjdrh_jenis_waktu = \'2\' then tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed || \' days\')::interval
									when rjd.rjdrh_jenis_waktu = \'3\' then tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed || \' months\')::interval
								end)
						end
					else 
						case
							when rjd.rjdrh_kriteria_tgl_ed = \'1\' and tpld.tpld_tgl_aftaf_drh_luar_rs is not null then -- berdasarkan tanggal aftap
								(case
									when rjd.rjdrh_jenis_waktu = \'1\' then tpld.tpld_tgl_aftaf_drh_luar_rs + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval
									when rjd.rjdrh_jenis_waktu = \'2\' then tpld.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || \' days\')::interval
									when rjd.rjdrh_jenis_waktu = \'3\' then tpld.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || \' months\')::interval
								end)
							when rjd.rjdrh_kriteria_tgl_ed = \'1\' and tpld.tpld_tgl_aftaf_drh_luar_rs is null then -- berdasarkan tanggal aftap
								(case
									when rjd.rjdrh_jenis_waktu = \'1\' then tpld.tpld_tgl_penerimaan + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval
									when rjd.rjdrh_jenis_waktu = \'2\' then tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed || \' days\')::interval
									when rjd.rjdrh_jenis_waktu = \'3\' then tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed || \' months\')::interval
								end)
							when rjd.rjdrh_kriteria_tgl_ed = \'2\' then -- berdasarkan tanggal pengolahan
								(case
									when rjd.rjdrh_jenis_waktu = \'1\' then tpld.tpld_tgl_olah + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval 
									when rjd.rjdrh_jenis_waktu = \'2\' then tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed || \' days\')::interval
									when rjd.rjdrh_jenis_waktu = \'3\' then tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed || \' months\')::interval
								end)
						end
					end), \'DD-MM-YYYY HH24:MI:SS\') AS "tanggalKadaluarsa"

					,case when current_timestamp > 
							(case when tpld.tpld_kode_labu_asal is not null then 
								case
									when rjd.rjdrh_kriteria_tgl_ed = \'1\' and tpld2.tpld_tgl_aftaf_drh_luar_rs is not null then -- berdasarkan tanggal aftap
										(case
											when rjd.rjdrh_jenis_waktu = \'1\' then tpld2.tpld_tgl_aftaf_drh_luar_rs + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval 
											when rjd.rjdrh_jenis_waktu = \'2\' then tpld2.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || \' days\')::interval
											when rjd.rjdrh_jenis_waktu = \'3\' then tpld2.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || \' months\')::interval
										end)
									
									when rjd.rjdrh_kriteria_tgl_ed = \'1\' and tpld2.tpld_tgl_aftaf_drh_luar_rs is null then -- berdasarkan tanggal aftap
										(case
											when rjd.rjdrh_jenis_waktu = \'1\' then tpld.tpld_tgl_penerimaan + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval 
											when rjd.rjdrh_jenis_waktu = \'2\' then tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed || \' days\')::interval
											when rjd.rjdrh_jenis_waktu = \'3\' then tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed || \' months\')::interval
										end)
									when rjd.rjdrh_kriteria_tgl_ed = \'2\' then -- berdasarkan tanggal pengolahan
										(case
											when rjd.rjdrh_jenis_waktu = \'1\' then tpld.tpld_tgl_olah + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval  
											when rjd.rjdrh_jenis_waktu = \'2\' then tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed || \' days\')::interval
											when rjd.rjdrh_jenis_waktu = \'3\' then tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed || \' months\')::interval
										end)
								end
							else 
								case
									when rjd.rjdrh_kriteria_tgl_ed = \'1\' and tpld.tpld_tgl_aftaf_drh_luar_rs is not null then -- berdasarkan tanggal aftap
										(case
											when rjd.rjdrh_jenis_waktu = \'1\' then tpld.tpld_tgl_aftaf_drh_luar_rs + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval 
											when rjd.rjdrh_jenis_waktu = \'2\' then tpld.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || \' days\')::interval
											when rjd.rjdrh_jenis_waktu = \'3\' then tpld.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed || \' months\')::interval
										end)
									when rjd.rjdrh_kriteria_tgl_ed = \'1\' and tpld.tpld_tgl_aftaf_drh_luar_rs is null then -- berdasarkan tanggal aftap
										(case
											when rjd.rjdrh_jenis_waktu = \'1\' then tpld.tpld_tgl_penerimaan + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval 
											when rjd.rjdrh_jenis_waktu = \'2\' then tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed || \' days\')::interval
											when rjd.rjdrh_jenis_waktu = \'3\' then tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed || \' months\')::interval
										end)
									when rjd.rjdrh_kriteria_tgl_ed = \'2\' then -- berdasarkan tanggal pengolahan
										(case
											when rjd.rjdrh_jenis_waktu = \'1\' then tpld.tpld_tgl_olah + ((rjd.rjdrh_masa_ed/24)|| \' hours\')::interval 
											when rjd.rjdrh_jenis_waktu = \'2\' then tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed || \' days\')::interval
											when rjd.rjdrh_jenis_waktu = \'3\' THEN tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed || \' months\')::interval
										end)
								end
							end)
						then \'1\'
					else \'0\' END AS "isKadaluarsa"
					-- "1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah
					,tpld.tpld_status_labu "statusLabuDarahKode"
					,(
							CASE
									WHEN tpld.tpld_status_labu = \'1\' THEN \'Baru dari Aftap\'
									WHEN tpld.tpld_status_labu = \'2\' THEN \'Dimusnahkan\'
									WHEN tpld.tpld_status_labu = \'3\' THEN \'Diberiksan ke Pasien\'
									WHEN tpld.tpld_status_labu = \'4\' THEN \'Sudah Diolah\'
									WHEN tpld.tpld_status_labu = \'7\' THEN \'Release Stock\'
									ELSE \'-\'
							END
					) "statusLabuDarahTeks"
					-- "1"=di ruang karantina,"2"=pengolahan "3"= di ruang penyimpanan, "4"=Cross match,"5"=distribusi
					,tpld.tpld_status_lokasi_labu "statusLokasiLabuDarahKode"
					,(
							CASE
									WHEN tpld.tpld_status_lokasi_labu  = \'1\' THEN \'Di Ruang Karantina\'
									WHEN tpld.tpld_status_lokasi_labu  = \'2\' THEN \'Pengolahan\'
									WHEN tpld.tpld_status_lokasi_labu  = \'3\' THEN \'Di Ruang Penyimpanan\'
									WHEN tpld.tpld_status_lokasi_labu  = \'4\' THEN \'Cross Match\'
									WHEN tpld.tpld_status_lokasi_labu  = \'5\' THEN \'Distribusi\'
							END
					) "statusLokasiLabuDarahTeks"
					,tpld.mst_ruang_rs_msrrs_kode "ruangSimpanDarahKode"
					,tpld.tpld_norak "noRakSimpanDarah"
					,CASE 
						WHEN tpld.tpld_status_apheresis != \'1\' THEN
							tpld.ref_volume_labu_drh_rvlb_kd 
						ELSE
							\'\' || tpld.tpld_volume_lain
					END "volumeLabuDarah"
					,CASE WHEN tslD.tsld_id IS NOT NULL THEN \'1\' ELSE \'0\' END AS "isSkrining"
					,tpld.tpld_kode_labu_asal "barcodeKantongDarahAsal"
					,tpld.tpld_volume_lain "volumeLabuDarahManual"
					,tpld.tpld_status_apheresis "apheresis"
					,tpld.tpld_is_for_fractionation "isForFractionation"
				FROM trans_penerimaan_labu_darah tpld
				LEFT JOIN (
						select  row_number()
								over (partition by mst_pend_drh_mpd_no_kartu order by tmcp_tgl_med_check desc) as rn
								, sub_tmcp.*
						from trans_med_check_pendonor sub_tmcp
						where 	coalesce(sub_tmcp.tmcp_isbatal::text, \'0\') = \'0\'
										and coalesce(sub_tmcp.tmcp_status_diterima::text, \'0\') = \'1\'
										and coalesce(sub_tmcp.tmcp_status_diterima_labu::text, \'0\') = \'' . $statusDiterimaLabu . '\'
				) tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
				left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
				left join ref_goldar rg on rg.rgd_kode = coalesce(tpld.ref_goldar_rgd_kode, tmcp.ref_goldar_rgd_kode)
				left join ( 
					select max(sub_tsld.tsld_id) tsld_id, sub_tsld.tsld_kode_labu 
					from trans_skrining_labu_darah sub_tsld
					group by sub_tsld.tsld_kode_labu
				) tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu
				left join trans_penerimaan_labu_darah tpld2 on tpld2.tpld_kode_labu = tpld.tpld_kode_labu_asal
				inner join det_tr_kirim_labu_darah_uptd dtkldu on dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu
					and dtkldu.ref_lok_proses_uptd_rlpu_kode = \'12\' -- harus yg sudah status release
			';
			$sql .= $clause;
			$sql .= $orderBy;
			$sql .= $addLimitSelectTail;
		}
		die($sql);
		$query = $this->db->query($sql);

		return $query;
	}

	public function dbGetGolonganDarahDisimpanByNama($golongandarahnama = '') {
	    $addwhere = array();
	    $addwhere[] = "tpld.tpld_is_batal = '0'";
	    $addwhere[] = "tpld.tpld_status_lokasi_labu in ('3','4')";
	    if (!empty($golongandarahnama)) {
	        $addwhere[] = "lower(rg.rgd_nama) = lower('" . $this->db->escape_str($golongandarahnama) . "')";
	    }

	    $clause = '';
	    if (count($addwhere) > 0) {
	        $clause = 'WHERE ' . implode(' AND ', $addwhere);
	    }

	    $sql = "
	        SELECT
	            coalesce(sum(case when tpld.ref_jenis_darah_rjdrh_kode = '0' then 1 else 0 end),0) as whole_blood,
	            coalesce(sum(case when tpld.ref_jenis_darah_rjdrh_kode = '1' then 1 else 0 end),0) as prc,
	            coalesce(sum(case when tpld.ref_jenis_darah_rjdrh_kode = '2' then 1 else 0 end),0) as tc,
	            coalesce(sum(case when tpld.ref_jenis_darah_rjdrh_kode = '3' then 1 else 0 end),0) as ffp,
	            coalesce(sum(case when tpld.ref_jenis_darah_rjdrh_kode = '4' then 1 else 0 end),0) as ahf,
	            coalesce(sum(case when tpld.ref_jenis_darah_rjdrh_kode = '5' then 1 else 0 end),0) as wrc,
	            coalesce(sum(case when tpld.ref_jenis_darah_rjdrh_kode = '6' then 1 else 0 end),0) as ta,
	            coalesce(sum(case when tpld.ref_jenis_darah_rjdrh_kode = '7' then 1 else 0 end),0) as plasma,
	            coalesce(sum(case when tpld.ref_jenis_darah_rjdrh_kode = '8' then 1 else 0 end),0) as plasma_konvalesen
	        FROM trans_penerimaan_labu_darah tpld
	        LEFT JOIN (
	            SELECT
	                row_number() over (partition by mst_pend_drh_mpd_no_kartu order by tmcp_tgl_med_check desc) as rn,
	                sub_tmcp.*
	            FROM trans_med_check_pendonor sub_tmcp
	            WHERE coalesce(sub_tmcp.tmcp_isbatal::text,'0') = '0'
	              AND coalesce(sub_tmcp.tmcp_status_diterima_labu::text,'0') = '1'
	        ) tmcp ON tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
	        LEFT JOIN ref_goldar rg ON rg.rgd_kode = coalesce(tpld.ref_goldar_rgd_kode, tmcp.ref_goldar_rgd_kode)
	        $clause
	    ";

	    $query = $this->db->query($sql);
	    return $query;
	}


	public function dbGetAllRefGolDar() {
		$query = $this->db->query('
			select
			    rg.rgd_kode as "id",
			    rg.rgd_nama as "text",
			    rg.rgd_kode_warna as "warna"
			from ref_goldar rg
			where rg.rgd_isaktif = \'1\'
			order by rg.rgd_nourut
		');

		return $query;
	}

	public function loadAlasan() {
		$this->db->select('rals_kode AS kode, rals_nama AS nama');
		$this->db->from('ref_alasan');
		$this->db->where('rals_isaktif', '1'); 
		$this->db->where('rals_rjtrans_kode', '16');
		$this->db->order_by('rals_nama', 'asc');

		$data = $this->db->get();
		return $data;
	}

	public function dbUpdateMusnahkan($params) {
		$userId = $this->session->userdata('userid');

		//$this->db->set("tpld_status_labu", '4'); // "1"= Baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah
		$this->db->set("tpld_status_lokasi_labu", '6'); // "1"=di ruang karantina,"2"=pengolahan,"3"=di ruang penyimpanan,"4"=cross match,"5"=distribusi
		$this->db->set("tpld_status_labu", '2');
		$this->db->set("ref_alasan_rals_kode", $params['alasan']);
		$this->db->set("tpld_userupdate", $userId);
		$this->db->set("tpld_lastupdate", "current_timestamp", false);
		$this->db->set("tpld_tgl_mutasi_terakhir", "current_timestamp", false);

		$this->db->where("tpld_kode_labu", $params['id']);
		$update = $this->db->update("trans_penerimaan_labu_darah");


		return $update;
	}

	public function dbCekLokasiLabuDarah($barcodeKantongDarah) {
		$query = $this->db
			->select('tpld.tpld_kode_labu, dtkldu.ref_lok_proses_uptd_rlpu_kode, rlpu.rlpu_nama')
			->from('trans_penerimaan_labu_darah tpld')
			->join('det_tr_kirim_labu_darah_uptd dtkldu', 'dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu', 'INNER')
			->join('ref_lokasi_proses_uptd rlpu', 'rlpu.rlpu_kode = dtkldu.ref_lok_proses_uptd_rlpu_kode', 'INNER')
			->where("coalesce(tpld.tpld_is_batal,'0') = '0'")
			->where("coalesce(dtkldu.dtkldu_isbatal,'0') = '0'")
			->where('tpld.tpld_kode_labu', $barcodeKantongDarah)
			->get();

		return $query;

	}
}

/*
 * End of file trans_simpan_labu_model.php
 * Location: /application/modules/uptd/models/
 */