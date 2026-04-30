<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Monitoring_labu_dimusnahkan_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}
	public function load_data($param = array()) {
		$where_paging = "";
		if (isset($param['start']) && isset($param['length'])) {
			$start = intval($param['start']) + 1;
			$length = intval($param['length']);
			$end = $start + $length - 1;
			$where_paging .= " where \"no\">=" . $start . " and \"no\"<=" . $end;
		}

		// count
		$head = "";
		if(isset($param['sql_count']) && $param['sql_count']) {
			$head .= "count(\"no\") as \"total_rows\" ";
		} else {
			$head .= "* ";
		}

		// filter jenis pemusnahan
		$where1 = array();
		$where1[] = "1=2";
		if (!empty($param['cbCariGagalAftap'])) {
			$clause_gagal_aftap = "tmcp.tmcp_status_diterima_labu = '0'";
			if (!empty($param['selectCariAlasanGagalAftap'])) {
				$alasan = $param['selectCariAlasanGagalAftap'];
				$clause_gagal_aftap .= " and ra.rals_kode = '$alasan'";
			}
			$where1[] = $clause_gagal_aftap;
		}
		if (!empty($param['cbCariGagalPengolahan'])) {
			$clause_gagal_pengolahan = "dtkldu.dtkldu_isreject = '1'";
			if (!empty($param['selectCariAlasanGagalPengolahan'])) {
				$alasan = $param['selectCariAlasanGagalPengolahan'];
				$clause_gagal_pengolahan .= " and dtkldu.ref_alasan_rals_kode = '$alasan'";
			}
			$where1[] = $clause_gagal_pengolahan;
		}
		if (!empty($param['cbCariRejectProductRelease'])) {
			$clause_reject_product_release = "tpld.tpld_status_release = '2'";
			if (!empty($param['selectCariAlasanRejectProductRelease'])) {
				$alasan = $param['selectCariAlasanRejectProductRelease'];
				$clause_reject_product_release .= " and dtkldu.ref_alasan_rals_kode_release = '$alasan'";
			}
			$where1[] = $clause_reject_product_release;
		}
		if (!empty($param['cbCariMusnahPenyimpanan'])) {
			$clause_musnah_penyimpanan = "tpld.tpld_status_labu = '2'";
			if (!empty($param['selectCariAlasanMusnahPenyimpanan'])) {
				$alasan = $param['selectCariAlasanMusnahPenyimpanan'];
				$clause_musnah_penyimpanan .= " and raa.rals_kode = '$alasan'";
			}
			$where1[] = $clause_musnah_penyimpanan;
		}
		$clause1 = "";
		if (count($where1)) {
			$clause1 .= 'where (' . implode(') or (', $where1) . ')';
		}

		// filter lain lain
		$where2 = array();
		if (!empty($param['cbCariTglLabuMusnah']) && !empty($param['tglAwal']) && !empty($param['tglAkhir'])) {
			$tgl_awal = $param['tglAwal'];
			$tgl_akhir = $param['tglAkhir'];
			$where2[] = "\"tgl_musnah\" between to_timestamp('" . $tgl_awal . "', 'dd-mm-yyyy hh24:mi:ss') and to_timestamp('" . $tgl_akhir . ".999999','dd-mm-yyyy hh24:mi:ss')";
		}
		if (!empty($param['cbCariTglHariIni'])) {
			$where2[] = "to_char(\"tgl_musnah\", 'dd-mm-yyyy') = to_char(current_timestamp, 'dd-mm-yyyy')";
		}
		if (!empty($param['cbCariKomponenDarah']) && !empty($param['selectCariKomponenDarah'])) {
			$jenis_darah = $param['selectCariKomponenDarah'];
			$where2[] = "\"jenis_darah\" = '" . $jenis_darah . "'";
		} else if (!empty($param['cbCariKomponenDarah']) && $param['selectCariKomponenDarah'] == '0') {
			$where2[] = "\"jenis_darah\" = '0'";
		}
		if (!empty($param['cbCariNoKantong']) && !empty($param['inputCariNoKantong'])) {
			$no_kantong = $param['inputCariNoKantong'];
			$where2[] = "\"no_kantong\" = '" . $no_kantong . "'";
		}
		if (!empty($param['cbCariNoBarcode']) && !empty($param['inputCariNoBarcode'])) {
			$no_barcode = $param['inputCariNoBarcode'];
			$where2[] = "\"no_barcode\" = '" . $no_barcode . "'";
		}
		$clause2 = "";
		if (count($where2)) {
			$clause2 .= 'where ' . implode(' and ', $where2);
		}

		// order datatable
		$order_by = 'order by "sort_tgl_musnah" desc nulls last';
		if (isset($param['order'][0]['column']) && isset($param['order'][0]['dir'])) {
			$tbl_col_setting = array(
				1 => 'no_barcode',
				2 => 'no_kantong',
				3 => 'gol_darah',
				4 => 'jenis_darah',
				5 => 'sort_tgl_aftap',
				6 => 'keterangan',
				7 => 'sort_tgl_musnah',
				8 => 'alasan',
				9 => 'petugas_kode'
			);
			$order_column_index = $param['order'][0]['column'];
			$order_direction = $param['order'][0]['dir'];
			$order_by = 'order by "' . $tbl_col_setting[$order_column_index] . '" ' . $order_direction . ' nulls last';
		}

		$query = $this->db->query("
			select $head
			from (
				select
					tbl_musnah.*,
					row_number() over ($order_by) as \"no\"
				from (
					select
						tpld.tpld_id as \"id\",
						tpld.tpld_kode_labu as \"no_barcode\",
						tpld.tpld_kode_fisik as \"no_kantong\",
						rg.rgd_nama as \"gol_darah\",
						tpld.ref_jenis_darah_rjdrh_kode as \"jenis_darah\",
						rjd.rjdrh_nama as \"jenis_darah_str\",
						to_char(tpld.tpld_tgl_penerimaan, 'dd-mm-yyyy hh24:mi:ss') as \"tgl_aftap\",
						to_char(tpld.tpld_tgl_penerimaan, 'yyyy-mm-dd hh24:mi:ss') as \"sort_tgl_aftap\",
						case
							when tmcp.tmcp_status_diterima_labu = '0' then 'gagal aftap'
							when dtkldu.dtkldu_isreject = '1' then 'reject pengolahan'
							when tpld.tpld_status_labu = '2' then 'musnah penyimpanan'
							when tpld.tpld_status_release = '2' then 'reject product release'
							end as \"keterangan\",
						case
							when tmcp.tmcp_status_diterima_labu = '0' then tmcp.tmcp_lastupdate
							when dtkldu.dtkldu_isreject = '1' then tkldu.tkldu_tgl_dokumen_kirim
							when tpld.tpld_status_labu = '2' then tpld.tpld_tgl_mutasi_terakhir
							when tpld.tpld_status_release = '2' then tpld.tpld_tgl_status_release
							end as \"tgl_musnah\",
						case
							when tmcp.tmcp_status_diterima_labu = '0' then to_char(tmcp.tmcp_lastupdate, 'dd-mm-yyyy hh24:mi:ss')
							when dtkldu.dtkldu_isreject = '1' then to_char(tkldu.tkldu_tgl_dokumen_kirim, 'dd-mm-yyyy hh24:mi:ss')
							when tpld.tpld_status_labu = '2' then to_char(tpld.tpld_tgl_mutasi_terakhir, 'dd-mm-yyyy hh24:mi:ss')
							when tpld.tpld_status_release = '2' then to_char(tpld.tpld_tgl_status_release, 'dd-mm-yyyy hh24:mi:ss')
							end as \"tgl_musnah_str\",
						case
							when tmcp.tmcp_status_diterima_labu = '0' then to_char(tmcp.tmcp_lastupdate, 'yyyy-mm-dd hh24:mi:ss')
							when dtkldu.dtkldu_isreject = '1' then to_char(tkldu.tkldu_tgl_dokumen_kirim, 'yyyy-mm-dd hh24:mi:ss')
							when tpld.tpld_status_labu = '2' then to_char(tpld.tpld_tgl_mutasi_terakhir, 'yyyy-mm-dd hh24:mi:ss')
							when tpld.tpld_status_release = '2' then to_char(tpld.tpld_tgl_status_release, 'yyyy-mm-dd hh24:mi:ss')
							end as \"sort_tgl_musnah\",
						case
							when tmcp.tmcp_status_diterima_labu = '0' then
								ra.rals_nama || case when tmcp.tmcp_alasan_labu is not null then ' ('||lower(tmcp.tmcp_alasan_labu)||')' end
							when dtkldu.dtkldu_isreject = '1' then dtkldu.dtkldu_ket_reject
							when tpld.tpld_status_labu = '2' then raa.rals_nama
							when tpld.tpld_status_release = '2' then dtkldu.dtkldu_ket_release
							end as \"alasan\",
						case
							when tmcp.tmcp_status_diterima_labu = '0' then tpld.mst_pegawai_mpg_kode_aftap
							when dtkldu.dtkldu_isreject = '1' then muu.mst_peg_mpg_kode
							when tpld.tpld_status_labu = '2' then mu.mst_peg_mpg_kode
							when tpld.tpld_status_release = '2' then muu.mst_peg_mpg_kode
							end as \"petugas_kode\",
						case
							when tmcp.tmcp_status_diterima_labu = '0' then
								case when mp.mpg_gelar_depan is not null then mp.mpg_gelar_depan || ' ' end ||
								initcap(mp.mpg_nama) ||
								case when mp.mpg_gelar_belakang is not null then ', ' || mp.mpg_gelar_belakang end
							when dtkldu.dtkldu_isreject = '1' then
								case when mppp.mpg_gelar_depan is not null then mppp.mpg_gelar_depan || ' ' end ||
								initcap(mppp.mpg_nama) ||
								case when mppp.mpg_gelar_belakang is not null then ', ' || mppp.mpg_gelar_belakang end
							when tpld.tpld_status_labu = '2' then
								case when mpp.mpg_gelar_depan is not null then mpp.mpg_gelar_depan || ' ' end ||
								initcap(mpp.mpg_nama) ||
								case when mpp.mpg_gelar_belakang is not null then ', ' || mpp.mpg_gelar_belakang end
							when tpld.tpld_status_release = '2' then
								case when mppp.mpg_gelar_depan is not null then mppp.mpg_gelar_depan || ' ' end ||
								initcap(mppp.mpg_nama) ||
								case when mppp.mpg_gelar_belakang is not null then ', ' || mppp.mpg_gelar_belakang end
							end as \"petugas_nama\"
					from trans_penerimaan_labu_darah tpld
					left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
					left join trans_med_check_pendonor tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
					left join ref_goldar rg on rg.rgd_kode = tmcp.ref_goldar_rgd_kode
					left join ref_alasan ra on ra.rals_kode = tmcp.ref_alasan_rals_kode
					left join ref_alasan raa on raa.rals_kode = tpld.ref_alasan_rals_kode
					left join det_tr_kirim_labu_darah_uptd dtkldu on dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu
					left join trans_kirim_labu_darah_uptd tkldu on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
					left join mst_pegawai mp on mp.mpg_kode = tpld.mst_pegawai_mpg_kode_aftap
					left join mst_user mu on mu.mu_userid = tpld.tpld_userupdate
					left join mst_pegawai mpp on mpp.mpg_kode = mu.mst_peg_mpg_kode
					left join mst_user muu on muu.mu_userid = dtkldu.dtkldu_user_release
					left join mst_pegawai mppp on mppp.mpg_kode = muu.mst_peg_mpg_kode
					$clause1
					) tbl_musnah
				$clause2
			)
			$where_paging
		");
		return $query;
	}
}