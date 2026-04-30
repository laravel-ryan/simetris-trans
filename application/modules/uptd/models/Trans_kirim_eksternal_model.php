<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_kirim_eksternal_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}
	public function get_petugas() {
		$query = $this->db->query("
			select
				mpg.mpg_kode \"kode\",
				case when (mpg.mpg_gelar_depan is not null and not mpg.mpg_gelar_depan = ' ' and not mpg.mpg_gelar_depan = '-') then mpg.mpg_gelar_depan || ' ' else '' end ||
					initcap(mpg.mpg_nama) ||
					case when (mpg.mpg_gelar_belakang is not null and not mpg.mpg_gelar_belakang = ' ' and not mpg.mpg_gelar_belakang = '-') then ', ' || mpg.mpg_gelar_belakang else '' end as \"nama\"
			from mst_pegawai mpg
			order by mpg.mpg_nama asc
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_instansi_luar() {
		$query = $this->db->query("
			select
				mil.mil_kode \"kode\",
				mil.mil_nama \"nama\"
			from mst_instansi_luar mil
			where mil.mil_isaktif = '1'
				and mil.mst_application_ma_id = '31'
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_cara_bayar() {
		$query = $this->db->query("
			select
				rcb.rcb_kode \"kode\",
				rcb.rcb_kode  || ' - ' || rcb.rcb_nama \"nama\"
			from ref_cara_bayar rcb
			where rcb.rcb_isaktif = '1'
		");
		$result = $query->result_array();
		return $result;
	}

	public function simpan_pengiriman($param) {
		$result = array(
			'status' => FALSE,
			'no_bol' => ''
		);
		if (empty($param['pengiriman']['no_bol'])) {
			return $result;
		}
		if (empty($param['pengiriman']['petugas'])) {
			return $result;
		}
		if (empty($param['pengiriman']['dikirim_kepada'])) {
			return $result;
		}
		if (empty($param['list_distribusi'])) {
			return $result;
		}
		$this->db->trans_start();
		if (!empty($param['list_distribusi_hapus'])) {
			foreach ($param['list_distribusi_hapus'] as $distribusi_hapus) {
				if (!empty($distribusi_hapus['id_distribusi']) AND !empty($distribusi_hapus['box_barcode']) AND !empty($distribusi_hapus['noreg_distribusi'])) {
					$this->db->set('tklde_nomor_bol', 'null', FALSE);
					$this->db->set('mst_pegawai_mpg_kode_kirim', 'null', FALSE);
					$this->db->set('mst_inst_luar_mil_kode', 'NULL', FALSE);
					$this->db->set('ref_cara_bayar_rcb_kode', 'NULL', FALSE);
					$this->db->set('tklde_tgl_kirim', 'null', FALSE);
					$this->db->set('tklde_catatan', 'null', FALSE);
					$this->db->set('tklde_is_kirim', '0');
					$this->db->where('tklde_id', $distribusi_hapus['id_distribusi']);
					$this->db->where('tklde_nomor_barcode', $distribusi_hapus['box_barcode']);
					$this->db->where('tklde_no_transaksi', $distribusi_hapus['noreg_distribusi']);
					$this->db->update('trans_kirim_labu_darah_ekst');
				}
			}
		}
		if (!empty($param['list_distribusi'])) {
			foreach ($param['list_distribusi'] as $distribusi) {
				if (!empty($distribusi['id_distribusi']) AND !empty($distribusi['box_barcode']) AND !empty($distribusi['noreg_distribusi'])) {
					$this->db->set('tklde_nomor_bol', $param['pengiriman']['no_bol']);
					$this->db->set('mst_pegawai_mpg_kode_kirim', $param['pengiriman']['petugas']);
					$this->db->set('mst_inst_luar_mil_kode', $param['pengiriman']['dikirim_kepada']);
					$this->db->set('ref_cara_bayar_rcb_kode', $param['pengiriman']['ditagihkan_kepada']);
					if ($param['pengiriman']['tgl_kirim']) {
						$tgl_kirim = $param['pengiriman']['tgl_kirim'];
						$this->db->set("tklde_tgl_kirim", "to_timestamp('$tgl_kirim', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
					}
					$this->db->set('tklde_catatan', $param['pengiriman']['catatan']);
					$this->db->set('tklde_is_kirim', '1');
					$this->db->where('tklde_id', $distribusi['id_distribusi']);
					$this->db->where('tklde_nomor_barcode', $distribusi['box_barcode']);
					$this->db->where('tklde_no_transaksi', $distribusi['noreg_distribusi']);
					$this->db->update('trans_kirim_labu_darah_ekst');
				}
			}
		}
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$result['status'] = FALSE;
		} else {
			$this->db->trans_commit();
			$result['no_bol'] = $param['pengiriman']['no_bol'];
			$result['status'] = TRUE;
		}
		return $result;
	}
	public function get_pengiriman($param) {
		$clause = "";
		if (!empty($param['noreg_distribusi'])) {
			$noreg_distribusi = $param['noreg_distribusi'];
			$clause .= " and tklde.tklde_no_transaksi = '$noreg_distribusi' ";
		}
		if (!empty($param['box_barcode'])) {
			$box_barcode = $param['box_barcode'];
			$clause .= " and tklde.tklde_nomor_barcode = '$box_barcode' ";
		}
		if (!empty($param['waktu_pengiriman_awal']) AND !empty($param['waktu_pengiriman_akhir'])) {
			$waktu_pengiriman_awal = $param['waktu_pengiriman_awal'];
			$waktu_pengiriman_akhir = $param['waktu_pengiriman_akhir'];
			$clause .= " and tklde.tklde_tgl_kirim between to_timestamp('$waktu_pengiriman_awal', 'dd-mm-yyyy') and to_timestamp('$waktu_pengiriman_akhir 23:59:59.999999', 'dd-mm-yyyy hh24:mi:ss') ";
		}
		if (!empty($param['no_bol'])) {
			$no_bol = $param['no_bol'];
			$clause .= " and tklde.tklde_nomor_bol = '$no_bol' ";
		}
		if (!empty($param['petugas'])) {
			$petugas = $param['petugas'];
			$clause .= " and tklde.mst_pegawai_mpg_kode_kirim = '$petugas' ";
		}
		if (!empty($param['dikirim_kepada'])) {
			$dikirim_kepada = $param['dikirim_kepada'];
			$clause .= " and tklde.mst_inst_luar_mil_kode = '$dikirim_kepada' ";
		}
		if (!empty($param['ditagihkan_kepada'])) {
			$ditagihkan_kepada = $param['ditagihkan_kepada'];
			$clause .= " and tklde.ref_cara_bayar_rcb_kode = '$ditagihkan_kepada' ";
		}
		$query = $this->db->query("
			select distinct
				tklde.tklde_nomor_bol \"no_bol\",
				tklde.tklde_catatan \"catatan\",
				to_char(tklde.tklde_tgl_kirim, 'dd-mm-yyyy hh24:mi:ss') \"tgl_kirim\",
				to_char(tklde.tklde_tgl_kirim, 'yyyy-mm-dd hh24:mi:ss') \"tgl_kirim_sort\",
				tklde.mst_pegawai_mpg_kode_kirim \"petugas_kode\",
				case when (mpg.mpg_gelar_depan is not null and not mpg.mpg_gelar_depan = ' ' and not mpg.mpg_gelar_depan = '-') then mpg.mpg_gelar_depan || ' ' else '' end ||
					initcap(mpg.mpg_nama) ||
					case when (mpg.mpg_gelar_belakang is not null and not mpg.mpg_gelar_belakang = ' ' and not mpg.mpg_gelar_belakang = '-') then ', ' || mpg.mpg_gelar_belakang else '' end as \"petugas\",
				tklde.mst_inst_luar_mil_kode \"dikirim_kepada_kode\",
				mil.mil_nama \"dikirim_kepada\",
				tklde.ref_cara_bayar_rcb_kode \"ditagihkan_kepada_kode\",
				rcb.rcb_nama \"ditagihkan_kepada\",
				tklde.tklde_is_kirim \"is_kirim\"
			from trans_kirim_labu_darah_ekst tklde
			left join mst_pegawai mpg on mpg.mpg_kode = tklde.mst_pegawai_mpg_kode_kirim
			left join mst_instansi_luar mil on mil.mil_kode = tklde.mst_inst_luar_mil_kode
			left join ref_cara_bayar rcb on rcb.rcb_kode = tklde.ref_cara_bayar_rcb_kode
			where tklde.tklde_is_batal = '0'
				and tklde.tklde_is_kirim = '1'
				and tklde.tklde_nomor_bol is not null
				$clause
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_pengiriman_detail($no_bol) {
		if (empty($no_bol)) {
			return NULL;
		}
		$query = $this->db->query("
			select distinct
				tklde.tklde_nomor_bol \"no_bol\",
				tklde.tklde_catatan \"catatan\",
				to_char(tklde.tklde_tgl_kirim, 'dd-mm-yyyy hh24:mi:ss') \"tgl_kirim\",
				to_char(tklde.tklde_tgl_kirim, 'yyyy-mm-dd hh24:mi:ss') \"tgl_kirim_sort\",
				tklde.mst_pegawai_mpg_kode_kirim \"petugas_kode\",
				case when (mpg.mpg_gelar_depan is not null and not mpg.mpg_gelar_depan = ' ' and not mpg.mpg_gelar_depan = '-') then mpg.mpg_gelar_depan || ' ' else '' end ||
					initcap(mpg.mpg_nama) ||
					case when (mpg.mpg_gelar_belakang is not null and not mpg.mpg_gelar_belakang = ' ' and not mpg.mpg_gelar_belakang = '-') then ', ' || mpg.mpg_gelar_belakang else '' end as \"petugas\",
				tklde.mst_inst_luar_mil_kode \"dikirim_kepada_kode\",
				mil.mil_nama \"dikirim_kepada\",
				tklde.ref_cara_bayar_rcb_kode \"ditagihkan_kepada_kode\",
				rcb.rcb_nama \"ditagihkan_kepada\",
				tklde.tklde_is_kirim \"is_kirim\"
			from trans_kirim_labu_darah_ekst tklde
			left join mst_pegawai mpg on mpg.mpg_kode = tklde.mst_pegawai_mpg_kode_kirim
			left join mst_instansi_luar mil on mil.mil_kode = tklde.mst_inst_luar_mil_kode
			left join ref_cara_bayar rcb on rcb.rcb_kode = tklde.ref_cara_bayar_rcb_kode
			where tklde.tklde_is_batal = '0'
				and tklde.tklde_is_kirim = '1'
				and tklde.tklde_nomor_bol = '$no_bol'
		");
		$result = $query->row_array();
		return $result;
	}
	public function get_pengiriman_list_distribusi($no_bol) {
		if (empty($no_bol)) {
			return NULL;
		}
		$query = $this->db->query("
			select
				tklde.tklde_id \"id_distribusi\",
				tklde.tklde_no_transaksi \"noreg_distribusi\",
				to_char(tklde.tklde_tanggal, 'dd-mm-yyyy hh24:mi:ss') \"waktu_distribusi\",
				to_char(tklde.tklde_tanggal, 'yyyy-mm-dd hh24:mi:ss') \"waktu_distribusi_sort\",
				to_char(tklde.tklde_tanggal, 'dd-mm-yyyy') \"waktu_distribusi_tgl\",
				to_char(tklde.tklde_tanggal, 'hh24:mi:ss') \"waktu_distribusi_jam\",
				tklde.mst_pegawai_mpg_kode \"petugas_kode\",
				case when (mpg.mpg_gelar_depan is not null and not mpg.mpg_gelar_depan = ' ' and not mpg.mpg_gelar_depan = '-') then mpg.mpg_gelar_depan || ' ' else '' end ||
					initcap(mpg.mpg_nama) ||
					case when (mpg.mpg_gelar_belakang is not null and not mpg.mpg_gelar_belakang = ' ' and not mpg.mpg_gelar_belakang = '-') then ', ' || mpg.mpg_gelar_belakang else '' end as \"petugas\",
				tklde.tklde_nomor_barcode \"box_barcode\",
				(
					select count(sub_dtdlde.dtdlde_id)
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"jumlah\",
				(
					select count(sub_dtdlde.dtdlde_id)
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"jumlah_kantong\",
				(
					select
						sum(volume::integer)
					from (
						select
							dtkldu.dtkldu_volume_verif as volume,
							row_number() over (
								partition by tpld.tpld_kode_labu
								order by dtkldu.dtkldu_lastupdate desc
							) rn
						from det_trans_dist_labu_darah_ekst sub_dtdlde
						join trans_penerimaan_labu_darah tpld
							on tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
						join det_tr_kirim_labu_darah_uptd dtkldu
							on dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu
						   and dtkldu.dtkldu_isbatal = '0'
						   and dtkldu.dtkldu_jenis_release = '1'
						join trans_kirim_labu_darah_uptd tkldu
							on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
						   and tkldu.tkldu_isbatal = '0'
						where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						  and sub_dtdlde.dtdlde_is_batal = '0'
					) temp
					where temp.rn = 1
				) \"volume\",
				tklde.tklde_nomor_bol \"no_bol\",
				(
					select
						to_char(min(
							case when sub_tpld.tpld_status_penerimaan = '1' then sub_tpld.tpld_tgl_penerimaan
								when sub_tpld.tpld_status_penerimaan = '2' then sub_tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							), 'dd-mm-yyyy hh24:mi:ss')
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					join trans_penerimaan_labu_darah sub_tpld on sub_tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"tgl_aftap_pertama\",
				(
					select
						to_char(min(
							case when sub_tpld.tpld_status_penerimaan = '1' then sub_tpld.tpld_tgl_penerimaan
								when sub_tpld.tpld_status_penerimaan = '2' then sub_tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							), 'yyyy-mm-dd hh24:mi:ss')
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					join trans_penerimaan_labu_darah sub_tpld on sub_tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"tgl_aftap_pertama_sort\",
				(
					select
						to_char(max(
							case when sub_tpld.tpld_status_penerimaan = '1' then sub_tpld.tpld_tgl_penerimaan
								when sub_tpld.tpld_status_penerimaan = '2' then sub_tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							), 'dd-mm-yyyy hh24:mi:ss')
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					join trans_penerimaan_labu_darah sub_tpld on sub_tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"tgl_aftap_terakhir\",
				(
					select
						to_char(max(
							case when sub_tpld.tpld_status_penerimaan = '1' then sub_tpld.tpld_tgl_penerimaan
								when sub_tpld.tpld_status_penerimaan = '2' then sub_tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							), 'yyyy-mm-dd hh24:mi:ss')
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					join trans_penerimaan_labu_darah sub_tpld on sub_tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"tgl_aftap_terakhir_sort\"
			from trans_kirim_labu_darah_ekst tklde
			left join mst_pegawai mpg on mpg.mpg_kode = tklde.mst_pegawai_mpg_kode
			where tklde.tklde_is_batal = '0'
				and tklde.tklde_is_kirim = '1'
				and tklde.tklde_nomor_bol = '$no_bol'
			order by tklde.tklde_nomor_barcode
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_distribusi($param) {
		$join = "";
		$clause = "";
		if (!empty($param['waktu_distribusi_awal']) AND !empty($param['waktu_distribusi_akhir'])) {
			$waktu_distribusi_awal = $param['waktu_distribusi_awal'];
			$waktu_distribusi_akhir = $param['waktu_distribusi_akhir'];
			$clause .= " and tklde.tklde_tanggal between to_timestamp('$waktu_distribusi_awal', 'dd-mm-yyyy') and to_timestamp('$waktu_distribusi_akhir 23:59:59.999999', 'dd-mm-yyyy hh24:mi:ss') ";
		}
		if (!empty($param['noreg_distribusi'])) {
			$noreg_distribusi = $param['noreg_distribusi'];
			$clause .= " and tklde.tklde_no_transaksi = '$noreg_distribusi' ";
		}
		if (!empty($param['petugas'])) {
			$petugas = $param['petugas'];
			$clause .= " and tklde.mst_pegawai_mpg_kode = '$petugas' ";
		}
		if (!empty($param['box_barcode'])) {
			$box_barcode = $param['box_barcode'];
			$clause .= " and tklde.tklde_nomor_barcode = '$box_barcode' ";
		}
		if (!empty($param['no_barcode']) OR !empty($param['no_kantong'])) {
			$join = "
				join det_trans_dist_labu_darah_ekst dtdlde on dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
					and dtdlde.dtdlde_is_batal = '0'
				join trans_penerimaan_labu_darah tpld on tpld.tpld_id = dtdlde.tr_pnrm_labu_darah_tpld_id
			";
			if (!empty($param['no_barcode'])) {
				$no_barcode = $param['no_barcode'];
				$join .= " and tpld.tpld_kode_labu = '$no_barcode' ";
			}
			if (!empty($param['no_kantong'])) {
				$no_kantong = $param['no_kantong'];
				$join .= " and tpld.tpld_kode_fisik = '$no_kantong' ";
			}
		}
		$query = $this->db->query("
			select
				tklde.tklde_id \"id_distribusi\",
				tklde.tklde_no_transaksi \"noreg_distribusi\",
				to_char(tklde.tklde_tanggal, 'dd-mm-yyyy hh24:mi:ss') \"waktu_distribusi\",
				to_char(tklde.tklde_tanggal, 'yyyy-mm-dd hh24:mi:ss') \"waktu_distribusi_sort\",
				to_char(tklde.tklde_tanggal, 'dd-mm-yyyy') \"waktu_distribusi_tgl\",
				to_char(tklde.tklde_tanggal, 'hh24:mi:ss') \"waktu_distribusi_jam\",
				tklde.mst_pegawai_mpg_kode \"petugas_kode\",
				case when (mpg.mpg_gelar_depan is not null and not mpg.mpg_gelar_depan = ' ' and not mpg.mpg_gelar_depan = '-') then mpg.mpg_gelar_depan || ' ' else '' end ||
					initcap(mpg.mpg_nama) ||
					case when (mpg.mpg_gelar_belakang is not null and not mpg.mpg_gelar_belakang = ' ' and not mpg.mpg_gelar_belakang = '-') then ', ' || mpg.mpg_gelar_belakang else '' end as \"petugas\",
				tklde.tklde_nomor_barcode \"box_barcode\",	
				(
					select count(sub_dtdlde.dtdlde_id)
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"jumlah\",
				(
					select
						sum(volume::integer)
					from (
						select
							dtkldu.dtkldu_volume_verif as volume,
							row_number() over (
								partition by tpld.tpld_kode_labu
								order by dtkldu.dtkldu_lastupdate desc
							) rn
						from det_trans_dist_labu_darah_ekst sub_dtdlde
						join trans_penerimaan_labu_darah tpld
							on tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
						join det_tr_kirim_labu_darah_uptd dtkldu
							on dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu
						   and dtkldu.dtkldu_isbatal = '0'
						   and dtkldu.dtkldu_jenis_release = '1'
						join trans_kirim_labu_darah_uptd tkldu
							on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
						   and tkldu.tkldu_isbatal = '0'
						where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						  and sub_dtdlde.dtdlde_is_batal = '0'
					) temp
					where temp.rn = 1
				) \"volume\",
				tklde.tklde_nomor_bol \"no_bol\",
				(
					select
						to_char(min(
							case when sub_tpld.tpld_status_penerimaan = '1' then sub_tpld.tpld_tgl_penerimaan
								when sub_tpld.tpld_status_penerimaan = '2' then sub_tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							), 'dd-mm-yyyy hh24:mi:ss')
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					join trans_penerimaan_labu_darah sub_tpld on sub_tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"tgl_aftap_pertama\",
				(
					select
						to_char(min(
							case when sub_tpld.tpld_status_penerimaan = '1' then sub_tpld.tpld_tgl_penerimaan
								when sub_tpld.tpld_status_penerimaan = '2' then sub_tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							), 'yyyy-mm-dd hh24:mi:ss')
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					join trans_penerimaan_labu_darah sub_tpld on sub_tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"tgl_aftap_pertama_sort\",
				(
					select
						to_char(max(
							case when sub_tpld.tpld_status_penerimaan = '1' then sub_tpld.tpld_tgl_penerimaan
								when sub_tpld.tpld_status_penerimaan = '2' then sub_tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							), 'dd-mm-yyyy hh24:mi:ss')
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					join trans_penerimaan_labu_darah sub_tpld on sub_tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"tgl_aftap_terakhir\",
				(
					select
						to_char(max(
							case when sub_tpld.tpld_status_penerimaan = '1' then sub_tpld.tpld_tgl_penerimaan
								when sub_tpld.tpld_status_penerimaan = '2' then sub_tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							), 'yyyy-mm-dd hh24:mi:ss')
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					join trans_penerimaan_labu_darah sub_tpld on sub_tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"tgl_aftap_terakhir_sort\"
			from trans_kirim_labu_darah_ekst tklde
			$join
			left join mst_pegawai mpg on mpg.mpg_kode = tklde.mst_pegawai_mpg_kode
			where tklde.tklde_is_batal = '0'
				and tklde.tklde_is_kirim = '0'
				and tklde.tklde_nomor_bol is null
				$clause
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_distribusi_detail($box_barcode) {
		if (empty($box_barcode)) {
			return NULL;
		}
		$query = $this->db->query("
			select
				tklde.tklde_id \"id_distribusi\",
				tklde.tklde_no_transaksi \"noreg_distribusi\",
				to_char(tklde.tklde_tanggal, 'dd-mm-yyyy hh24:mi:ss') \"waktu_distribusi\",
				to_char(tklde.tklde_tanggal, 'yyyy-mm-dd hh24:mi:ss') \"waktu_distribusi_sort\",
				to_char(tklde.tklde_tanggal, 'dd-mm-yyyy') \"waktu_distribusi_tgl\",
				to_char(tklde.tklde_tanggal, 'hh24:mi:ss') \"waktu_distribusi_jam\",
				tklde.mst_pegawai_mpg_kode \"petugas_kode\",
				case when (mpg.mpg_gelar_depan is not null and not mpg.mpg_gelar_depan = ' ' and not mpg.mpg_gelar_depan = '-') then mpg.mpg_gelar_depan || ' ' else '' end ||
					initcap(mpg.mpg_nama) ||
					case when (mpg.mpg_gelar_belakang is not null and not mpg.mpg_gelar_belakang = ' ' and not mpg.mpg_gelar_belakang = '-') then ', ' || mpg.mpg_gelar_belakang else '' end as \"petugas\",
				tklde.tklde_nomor_barcode \"box_barcode\",
				(
					select count(sub_dtdlde.dtdlde_id)
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"jumlah\",
				(
					select
						sum(volume::integer)
					from (
						select
							dtkldu.dtkldu_volume_verif as volume,
							row_number() over (
								partition by tpld.tpld_kode_labu
								order by dtkldu.dtkldu_lastupdate desc
							) rn
						from det_trans_dist_labu_darah_ekst sub_dtdlde
						join trans_penerimaan_labu_darah tpld
							on tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
						join det_tr_kirim_labu_darah_uptd dtkldu
							on dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu
						   and dtkldu.dtkldu_isbatal = '0'
						   and dtkldu.dtkldu_jenis_release = '1'
						join trans_kirim_labu_darah_uptd tkldu
							on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
						   and tkldu.tkldu_isbatal = '0'
						where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						  and sub_dtdlde.dtdlde_is_batal = '0'
					) temp
					where temp.rn = 1
				) \"volume\",
				tklde.tklde_nomor_bol \"no_bol\",
				(
					select
						to_char(min(
							case when sub_tpld.tpld_status_penerimaan = '1' then sub_tpld.tpld_tgl_penerimaan
								when sub_tpld.tpld_status_penerimaan = '2' then sub_tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							), 'dd-mm-yyyy hh24:mi:ss')
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					join trans_penerimaan_labu_darah sub_tpld on sub_tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"tgl_aftap_pertama\",
				(
					select
						to_char(min(
							case when sub_tpld.tpld_status_penerimaan = '1' then sub_tpld.tpld_tgl_penerimaan
								when sub_tpld.tpld_status_penerimaan = '2' then sub_tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							), 'yyyy-mm-dd hh24:mi:ss')
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					join trans_penerimaan_labu_darah sub_tpld on sub_tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"tgl_aftap_pertama_sort\",
				(
					select
						to_char(max(
							case when sub_tpld.tpld_status_penerimaan = '1' then sub_tpld.tpld_tgl_penerimaan
								when sub_tpld.tpld_status_penerimaan = '2' then sub_tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							), 'dd-mm-yyyy hh24:mi:ss')
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					join trans_penerimaan_labu_darah sub_tpld on sub_tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"tgl_aftap_terakhir\",
				(
					select
						to_char(max(
							case when sub_tpld.tpld_status_penerimaan = '1' then sub_tpld.tpld_tgl_penerimaan
								when sub_tpld.tpld_status_penerimaan = '2' then sub_tpld.tpld_tgl_aftaf_drh_luar_rs
								end
							), 'yyyy-mm-dd hh24:mi:ss')
					from det_trans_dist_labu_darah_ekst sub_dtdlde
					join trans_penerimaan_labu_darah sub_tpld on sub_tpld.tpld_id = sub_dtdlde.tr_pnrm_labu_darah_tpld_id
					where sub_dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
						and sub_dtdlde.dtdlde_is_batal = '0'
				) \"tgl_aftap_terakhir_sort\"
			from trans_kirim_labu_darah_ekst tklde
			left join mst_pegawai mpg on mpg.mpg_kode = tklde.mst_pegawai_mpg_kode
			where tklde.tklde_is_batal = '0'
				and tklde.tklde_nomor_barcode = '$box_barcode'
		");
		$result = $query->row_array();
		return $result;
	}
	public function get_packing_detail_pengiriman($no_bol) {
		if (empty($no_bol)) {
			return FALSE;
		}
		$query = $this->db->query("
			select
				tklde.tklde_nomor_bol \"no_bol\",
				to_char(tklde.tklde_tgl_kirim, 'yyyy-mm-dd hh24:mi:ss') \"tgl_kirim\",
				tklde.mst_inst_luar_mil_kode \"kepada_kode\",
				mil.mil_nama \"kepada\",
				mil.mil_alamat \"kepada_alamat\",
				min(
					case when tpld.tpld_status_penerimaan = '1' then to_char(tpld.tpld_tgl_penerimaan, 'yyyy-mm-dd hh24:mi:ss')
						when tpld.tpld_status_penerimaan = '2' then to_char(tpld.tpld_tgl_aftaf_drh_luar_rs, 'yyyy-mm-dd hh24:mi:ss')
						end
					) \"tgl_aftap_pertama\",
				max(
					case when tpld.tpld_status_penerimaan = '1' then to_char(tpld.tpld_tgl_penerimaan, 'yyyy-mm-dd hh24:mi:ss')
						when tpld.tpld_status_penerimaan = '2' then to_char(tpld.tpld_tgl_aftaf_drh_luar_rs, 'yyyy-mm-dd hh24:mi:ss')
						end
					) \"tgl_aftap_terakhir\",
				sum(dtkldu.dtkldu_volume_verif) \"volume\",
				sum(dtkldu.dtkldu_volume_verif) / 1000 \"volume_liter\",
				count(distinct tklde.tklde_nomor_barcode) \"jumlah_box_barcode\",
				count(dtdlde.tr_pnrm_labu_darah_tpld_id) \"jumlah_kantong\"
			from trans_kirim_labu_darah_ekst tklde
			join det_trans_dist_labu_darah_ekst dtdlde on dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
				and dtdlde.dtdlde_is_batal = '0'
			join trans_penerimaan_labu_darah tpld on tpld.tpld_id = dtdlde.tr_pnrm_labu_darah_tpld_id
			join det_tr_kirim_labu_darah_uptd dtkldu on dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu
				and dtkldu.dtkldu_isbatal = '0'
				and dtkldu.dtkldu_jenis_release = '1'
			join trans_kirim_labu_darah_uptd tkldu on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
				and tkldu.tkldu_isbatal = '0'
			left join mst_instansi_luar mil on mil.mil_kode = tklde.mst_inst_luar_mil_kode
			where tklde.tklde_is_batal = '0'
				and tklde.tklde_is_kirim = '1'
				and tklde.tklde_nomor_bol = '$no_bol'
			group by tklde.tklde_nomor_bol,
				to_char(tklde.tklde_tgl_kirim, 'yyyy-mm-dd hh24:mi:ss'),
				tklde.mst_inst_luar_mil_kode,
				mil.mil_nama,
				mil.mil_alamat
		");
		$result = $query->row_array();
		return $result;
	}
	public function get_packing_list_distribusi($no_bol) {
		if (empty($no_bol)) {
			return FALSE;
		}
		$query = $this->db->query("
			select
				tklde.tklde_nomor_bol \"no_bol\",
				tklde.tklde_no_transaksi \"noreg_distribusi\",
				tklde.tklde_nomor_barcode \"box_barcode\",
				count(dtdlde.tr_pnrm_labu_darah_tpld_id) \"jumlah_kantong\",
				sum(dtkldu.dtkldu_volume_verif) \"volume\"
			from trans_kirim_labu_darah_ekst tklde
			join det_trans_dist_labu_darah_ekst dtdlde on dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
				and dtdlde.dtdlde_is_batal = '0'
			join trans_penerimaan_labu_darah tpld on tpld.tpld_id = dtdlde.tr_pnrm_labu_darah_tpld_id
			join det_tr_kirim_labu_darah_uptd dtkldu on dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu
				and dtkldu.dtkldu_isbatal = '0'
				and dtkldu.dtkldu_jenis_release = '1'
			join trans_kirim_labu_darah_uptd tkldu on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
				and tkldu.tkldu_isbatal = '0'
			where tklde.tklde_is_batal = '0'
				and tklde.tklde_is_kirim = '1'
				and tklde.tklde_nomor_bol = '$no_bol'
			group by tklde.tklde_nomor_bol,
				tklde.tklde_no_transaksi,
				tklde.tklde_nomor_barcode
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_packing_list_kantong($no_bol) {
		if (empty($no_bol)) {
			return FALSE;
		}
		if (empty($no_bol)) {
			return FALSE;
		}
		$query = $this->db->query("
			select *
			from (
				select
					row_number() over (partition by tklde.tklde_id, dtdlde.dtdlde_id, tpld.tpld_id order by dtkldu.dtkldu_lastupdate desc) rn,
					tklde.tklde_nomor_bol \"no_bol\",
					tklde.tklde_no_transaksi \"noreg_distribusi\",
					tklde.tklde_nomor_barcode \"box_barcode\",
					dtdlde.tr_pnrm_labu_darah_tpld_id \"tpld_id\",
					tpld.tpld_kode_labu \"no_barcode\",
					tpld.tpld_kode_fisik \"no_kantong\",
					tpld.ref_jenis_darah_rjdrh_kode \"jenis_kode\",
					rjdrh.rjdrh_singkatan \"jenis\",
					case when tpld.tpld_status_penerimaan = '1' then to_char(tpld.tpld_tgl_penerimaan, 'yyyy-mm-dd')
						when tpld.tpld_status_penerimaan = '2' then to_char(tpld.tpld_tgl_aftaf_drh_luar_rs, 'yyyy-mm-dd')
						end \"tgl_aftap_singkat\",
					case when tpld.tpld_status_penerimaan = '1' then to_char(tpld.tpld_tgl_penerimaan, 'yyyy-mm-dd hh24:mi:ss')
						when tpld.tpld_status_penerimaan = '2' then to_char(tpld.tpld_tgl_aftaf_drh_luar_rs, 'yyyy-mm-dd hh24:mi:ss')
						end \"tgl_aftap\",
					case when tpld.ref_goldar_rgd_kode is not null then
						rgd.rgd_nama || case when tpld.tpld_rhesus = '1' then '+' when tpld.tpld_rhesus = '2' then '-' end
						else rgd2.rgd_nama || case when tmcp.tmcp_rhesus = '1' then '+' when tmcp.tmcp_rhesus = '2' then '-' end
						end \"goldar\",
					dtkldu.dtkldu_volume_verif \"volume\"
				from trans_kirim_labu_darah_ekst tklde
				join det_trans_dist_labu_darah_ekst dtdlde on dtdlde.tr_krm_labu_drh_ekst_tklde_id = tklde.tklde_id
					and dtdlde.dtdlde_is_batal = '0'
				join trans_penerimaan_labu_darah tpld on tpld.tpld_id = dtdlde.tr_pnrm_labu_darah_tpld_id
				join ref_jenis_darah rjdrh on rjdrh.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
				left join trans_med_check_pendonor tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
				left join ref_goldar rgd on rgd.rgd_kode = tpld.ref_goldar_rgd_kode
				left join ref_goldar rgd2 on rgd2.rgd_kode = tmcp.ref_goldar_rgd_kode
				join det_tr_kirim_labu_darah_uptd dtkldu on dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu
					and dtkldu.dtkldu_isbatal = '0'
					and dtkldu.dtkldu_jenis_release = '1'
				join trans_kirim_labu_darah_uptd tkldu on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
					and tkldu.tkldu_isbatal = '0'
				where tklde.tklde_is_batal = '0'
					and tklde.tklde_is_kirim = '1'
					and tklde.tklde_nomor_bol = '$no_bol'
				order by
					case when tpld.tpld_status_penerimaan = '1' then to_char(tpld.tpld_tgl_penerimaan, 'yyyy-mm-dd hh24:mi:ss')
						when tpld.tpld_status_penerimaan = '2' then to_char(tpld.tpld_tgl_aftaf_drh_luar_rs, 'yyyy-mm-dd hh24:mi:ss')
						end asc
			) tbl_duplicate_vol
			where tbl_duplicate_vol.rn = 1
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_cetak_alamat($no_bol) {
		if (empty($no_bol)) {
			return FALSE;
		}
		$query = $this->db->query("
			select
				tklde.tklde_nomor_bol \"no_bol\",
				tklde.mst_inst_luar_mil_kode \"kode\",
				mil.mil_nama \"nama\",
				mil.mil_alamat \"alamat\",
				'sardjito hospital blood establishment' \"dari\",
				'kesehatan street no. 1, sinduadi, mlati, sleman, daerah istimewa yogyakarta, 55281, indonesia' \"dari_alamat\",
				count(tklde.tklde_nomor_barcode) \"jumlah\"
			from trans_kirim_labu_darah_ekst tklde
			join mst_instansi_luar mil on mil.mil_kode = tklde.mst_inst_luar_mil_kode
			where tklde.tklde_nomor_bol = '$no_bol'
				and tklde.tklde_is_batal = '0'
			group by tklde.tklde_nomor_bol,
				tklde.mst_inst_luar_mil_kode,
				mil.mil_nama,
				mil.mil_alamat
		");
		$result = $query->row_array();
		return $result;
	}
	public function cek_password($password) {
		if (empty($password)) {
			return FALSE;
		}
		$userid = $this->session->userdata('userid');
		$sha1 = sha1($password);
		$query = $this->db->query("
			select mu.mu_password
			from mst_user mu
			where mu.mu_userid = $userid
				and mu.mu_isaktif = '1'
				and mu.mu_password = '$sha1'
		");
		$result = $query->row_array();
		if (!empty($result)) {
			return TRUE;
		} else {
			return FALSE;
		}
	}
}