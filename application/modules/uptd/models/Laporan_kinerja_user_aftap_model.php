<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_kinerja_user_aftap_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}
	function cari_laporan($param) {
		$where = "";
		$sub_where = "";
		$sub_where_tmcp = "";
		if(!empty($param['tanggalRegistrasi1']) && !empty($param['tanggalRegistrasi2']) ){
			$tgl_awal = $param['tanggalRegistrasi1'];
			$tgl_akhir = $param['tanggalRegistrasi2'];
			$where .= " and tpld.tpld_tgl_penerimaan between to_timestamp('{$tgl_awal}:00','dd-mm-yyyy hh24:mi:ss') and to_timestamp('{$tgl_akhir}:59.999999','dd-mm-yyyy hh24:mi:ss')";
			$sub_where .= " and sub_tpld.tpld_tgl_penerimaan between to_timestamp('{$tgl_awal}:00','dd-mm-yyyy hh24:mi:ss') and to_timestamp('{$tgl_akhir}:59.999999','dd-mm-yyyy hh24:mi:ss')";
			$sub_where_tmcp .= " and sub_tmcp.tmcp_tgl_med_check between to_timestamp('{$tgl_awal}:00','dd-mm-yyyy hh24:mi:ss') and to_timestamp('{$tgl_akhir}:59.999999','dd-mm-yyyy hh24:mi:ss')";
		}

		if(!empty($param['golonganDarah'])){
			$golongan_darah = $param['golonganDarah'];
			$where .= " and tmcp.ref_goldar_rgd_kode = '{$golongan_darah}'";
		}

		if(isset($param['statusDiterima'])){
			if($param['statusDiterima'] != '') {
				$status_diterima = $param['statusDiterima'];
				$where .= " and tmcp.tmcp_status_diterima_labu = '{$status_diterima}'";
			}
		}

		if(!empty($param['jenisKantongDarah'])){
			$jenis_kantong_darah = $param['jenisKantongDarah'];
			$where .= " and tmcp.ref_jns_kant_uptd_rjku_kode = '{$jenis_kantong_darah}'";
		}

		if(isset($param['statusApheresis'])){
			$status_apheresis = '1';
			$where .= " and coalesce(tpld.tpld_status_apheresis, tmcp.tmcp_status_apheresis) = '{$status_apheresis}'";
		}

		if(!empty($param['rhesus'])){
			$rhesus = $param['rhesus'];
			$where .= " and tmcp.tmcp_rhesus = '{$rhesus}'";
		}

		if(!empty($param['noRmPasien'])){
			$no_rm_pasien = str_replace('.', '', $this->db->escape_str($param['noRmPasien']));
			$where .= " and replace(tmcp.tmcp_norm, '.', '') = '{$no_rm_pasien}'";
		}

		$query = $this->db->query("
			select
				to_char(tpld.tpld_tgl_penerimaan, 'dd-mm-yyyy hh24:mi:ss') as \"tgl_aftap\",
				mpd.mpd_no_kartu as \"mpd_no_kartu\",
				initcap(mpd.mpd_nama_pendonor) as \"mpd_nama_pendonor\",
				tpld.tpld_kode_labu as \"no_barcode\",
				tpld.tpld_kode_fisik as \"no_kantong\",
				tmcp.ref_goldar_rgd_kode \"goldar_kode\",
				rg.rgd_nama as \"goldar\",
				tpld.ref_volume_labu_drh_rvlb_kd \"volume_labu_kode\",
				rvld.rvlb_nama \"volume_labu\",
				tpld.ref_jns_kant_uptd_rjku_kode \"jenis_kantong_kode\",
				rjku.rjku_nama \"jenis_kantong\",
				tmcp.tmcp_jenis_donor as \"jenis_donor_kode\",
				case when tmcp.tmcp_jenis_donor = '1' then 'sukarela'
					when tmcp.tmcp_jenis_donor = '2' then 'pengganti'
					else '' end as \"jenis_donor\",
				tmcp.tmcp_norm as \"no_rm_pasien\",
				initcap(tmcp.tmcp_nama_pasien) as \"nama_pasien\",
				mpd.mst_pegawai_mpg_kode_petugas as \"peg_reg_kode\",
				mpmpd.mpg_gelar_depan || case when mpmpd.mpg_gelar_depan is not null then ' ' end ||
					initcap(mpmpd.mpg_nama) ||
					case when mpmpd.mpg_gelar_belakang is not null then ', ' || mpmpd.mpg_gelar_belakang else '' end as \"peg_reg_nama\",
				tmcp.mst_pegawai_mpg_kode_hb as \"peg_hb_kode\",
				mptmcp.mpg_gelar_depan || case when mptmcp.mpg_gelar_depan is not null then ' ' end ||
					initcap(mptmcp.mpg_nama) ||
					case when mptmcp.mpg_gelar_belakang is not null then ', ' || mptmcp.mpg_gelar_belakang else '' end as \"peg_hb_nama\",
				tpld.mst_pegawai_mpg_kode_aftap \"peg_aftap_kode\",
				mptpld.mpg_gelar_depan || case when mptpld.mpg_gelar_depan is not null then ' ' end ||
					initcap(mptpld.mpg_nama) ||
					case when mptpld.mpg_gelar_belakang is not null then ', ' || mptpld.mpg_gelar_belakang else '' end as \"peg_aftap_nama\",
				tmcp.tmcp_status_diterima_labu as \"status_diterima_labu\",
				to_char(tpld.tpld_tgl_penerimaan, 'dd-mm-yyyy') as \"tgl_terima\",
				coalesce(tpld.tpld_is_batal, '0') as \"tpld_is_batal\",
				case when tmcp.tmcp_status_diterima_labu = '1' then 'diterima'
					else 'ditolak'
					end as \"status_diterima_labu_teks\",
				ra.rals_nama as \"nama_alasan_ditolak\",
				tmcp.tmcp_alasan_labu as \"keterangan_ditolak\",
				case when tmcp.tmcp_rhesus = '1' then 'positif' 
					when tmcp.tmcp_rhesus = '2' then 'negatif' 
					else 'tidak diketahui' 
				end as \"nama_rhesus\"
			from mst_pendonor_darah mpd
			left join (
				select row_number() over (partition by sub_tmcp.mst_pend_drh_mpd_no_kartu order by sub_tmcp.tmcp_id desc) as rn,
					sub_tmcp.*
				from trans_med_check_pendonor sub_tmcp
				where coalesce(sub_tmcp.tmcp_isbatal, '0') = '0'
					$sub_where_tmcp
			) tmcp on tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu
			left join (
				select
					row_number() over (partition by sub_tpld.trans_med_checkup_tmcp_id order by sub_tpld.tpld_id asc) as rn,
					sub_tpld.*
				from trans_penerimaan_labu_darah sub_tpld
				where sub_tpld.tpld_id is not null
					$sub_where
			) tpld on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
			left join ref_goldar rg on rg.rgd_kode = tmcp.ref_goldar_rgd_kode
			left join ref_jenis_kantong_uptd rjku on rjku.rjku_kode = tpld.ref_jns_kant_uptd_rjku_kode
			left join ref_volume_labu_darah rvld on rvld.rvlb_kode = tpld.ref_volume_labu_drh_rvlb_kd
			left join mst_pegawai mpmpd on mpmpd.mpg_kode = mpd.mst_pegawai_mpg_kode_petugas
			left join mst_pegawai mptmcp on mptmcp.mpg_kode = tmcp.mst_pegawai_mpg_kode_hb
			left join mst_pegawai mptpld on mptpld.mpg_kode = tpld.mst_pegawai_mpg_kode_aftap
			left join ref_alasan ra on ra.rals_kode = tmcp.ref_alasan_rals_kode
			left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
			where (tpld.ref_jenis_darah_rjdrh_kode = '0' or rjd.rjdrh_is_metode_apheresis = '1')
				and tmcp.tmcp_status_diterima = '1'
				and tpld.tpld_kode_labu_asal is null
				and not tpld.tpld_status_lokasi_labu = '7'
				$where"
		);
		return $query;
	}
}