<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_epidemiologi_imltd_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}
	public function db_get_laporan($param) {
		$clause_tanggal_aftap = "";
		$clause_join_tanggal_skrining = "";
		$clause_tanggal_skrining_utama = "";
		$clause_goldar = "";
		$clause_rhesus = "";
		$clause_jenis_kelamin = "";

		if (!empty($param['tanggal_aftap_awal']) AND !empty($param['tanggal_aftap_akhir'])) {
			$tanggal_aftap_awal = $param['tanggal_aftap_awal'];
			$tanggal_aftap_akhir = $param['tanggal_aftap_akhir'];
			$clause_tanggal_aftap = " and tpld.tpld_tgl_penerimaan between to_timestamp('$tanggal_aftap_awal', 'dd-mm-yyyy hh24:mi:ss') and to_timestamp('$tanggal_aftap_akhir.999999', 'dd-mm-yyyy hh24:mi:ss') ";
		}
		if (!empty($param['tanggal_skrining_awal']) AND !empty($param['tanggal_skrining_akhir'])) {
			$tanggal_skrining_awal = $param['tanggal_skrining_awal'];
			$tanggal_skrining_akhir = $param['tanggal_skrining_akhir'];
			$clause_join_tanggal_skrining = "
				join (
					select distinct sub_tsld.tsld_kode_labu kode_labu
					from trans_skrining_labu_darah sub_tsld
					where sub_tsld.tsld_tanggal between to_timestamp('$tanggal_skrining_awal', 'dd-mm-yyyy hh24:mi:ss') and to_timestamp('$tanggal_skrining_akhir.999999', 'dd-mm-yyyy hh24:mi:ss')
				) tsld_for_filter_tgl on tsld_for_filter_tgl.kode_labu = tpld.tpld_kode_labu
			";
			$clause_tanggal_skrining_utama = "
				and coalesce(
						greatest(
							coalesce(tabel_utama.hbsag_tanggal, tabel_utama.hcv_tanggal, tabel_utama.hiv_tanggal, tabel_utama.sifilis_tanggal),
							coalesce(tabel_utama.hcv_tanggal, tabel_utama.hiv_tanggal, tabel_utama.sifilis_tanggal, tabel_utama.hbsag_tanggal),
							coalesce(tabel_utama.hiv_tanggal, tabel_utama.sifilis_tanggal, tabel_utama.hbsag_tanggal, tabel_utama.hcv_tanggal),
							coalesce(tabel_utama.sifilis_tanggal, tabel_utama.hbsag_tanggal, tabel_utama.hcv_tanggal, tabel_utama.hiv_tanggal)
						),
						tabel_utama.utrio_tanggal,
						greatest(
							coalesce(tabel_utama.dhbv_tanggal, tabel_utama.dhcv_tanggal, tabel_utama.dhiv_tanggal),
							coalesce(tabel_utama.dhcv_tanggal, tabel_utama.dhiv_tanggal, tabel_utama.dhbv_tanggal),
							coalesce(tabel_utama.dhiv_tanggal, tabel_utama.dhbv_tanggal, tabel_utama.dhcv_tanggal)
						)
					) between to_timestamp('$tanggal_skrining_awal', 'dd-mm-yyyy hh24:mi:ss') and to_timestamp('$tanggal_skrining_akhir.999999', 'dd-mm-yyyy hh24:mi:ss')
			";
		}
		if (!empty($param['goldar'])) {
			$goldar = $param['goldar'];
			$clause_goldar = " and tmcp.ref_goldar_rgd_kode = '$goldar' ";
		}
		if (!empty($param['rhesus'])) {
			$rhesus = $param['rhesus'];
			$clause_rhesus = " and tmcp.tmcp_rhesus = '$rhesus' ";
		}
		if (!empty($param['jenis_kelamin'])) {
			$jenis_kelamin = $param['jenis_kelamin'];
			$clause_jenis_kelamin = " and mpd.mpd_gender = '$jenis_kelamin' ";
		}
		$query = $this->db->query("
			SELECT
				tabel_luar.kelompok_usia,
				tabel_luar.jenis_donor1,
				sum(tabel_luar.jumlah) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_jumlah,
				sum(tabel_luar.hbsag_reaktif) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_hbsag_reaktif,
				sum(tabel_luar.hbsag_repeated_reaktif) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_hbsag_repeated_reaktif,
				sum(tabel_luar.hbsag_utrio_reaktif) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_hbsag_utrio_reaktif,
				sum(tabel_luar.dhbv_reaktif) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_dhbv_reaktif,
				sum(tabel_luar.hcv_reaktif) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_hcv_reaktif,
				sum(tabel_luar.hcv_repeated_reaktif) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_hcv_repeated_reaktif,
				sum(tabel_luar.hcv_utrio_reaktif) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_hcv_utrio_reaktif,
				sum(tabel_luar.dhcv_reaktif) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_dhcv_reaktif,
				sum(tabel_luar.hiv_reaktif) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_hiv_reaktif,
				sum(tabel_luar.hiv_repeated_reaktif) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_hiv_repeated_reaktif,
				sum(tabel_luar.hiv_utrio_reaktif) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_hiv_utrio_reaktif,
				sum(tabel_luar.dhiv_reaktif) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_dhiv_reaktif,
				sum(tabel_luar.sifilis_reaktif) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_sifilis_reaktif,
				sum(tabel_luar.sifilis_repeated_reaktif) filter (where tabel_luar.jenis_donor2 = 'baru') as baru_sifilis_repeated_reaktif,

				sum(tabel_luar.jumlah) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_jumlah,
				sum(tabel_luar.hbsag_reaktif) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_hbsag_reaktif,
				sum(tabel_luar.hbsag_repeated_reaktif) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_hbsag_repeated_reaktif,
				sum(tabel_luar.hbsag_utrio_reaktif) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_hbsag_utrio_reaktif,
				sum(tabel_luar.dhbv_reaktif) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_dhbv_reaktif,
				sum(tabel_luar.hcv_reaktif) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_hcv_reaktif,
				sum(tabel_luar.hcv_repeated_reaktif) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_hcv_repeated_reaktif,
				sum(tabel_luar.hcv_utrio_reaktif) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_hcv_utrio_reaktif,
				sum(tabel_luar.dhcv_reaktif) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_dhcv_reaktif,
				sum(tabel_luar.hiv_reaktif) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_hiv_reaktif,
				sum(tabel_luar.hiv_repeated_reaktif) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_hiv_repeated_reaktif,
				sum(tabel_luar.hiv_utrio_reaktif) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_hiv_utrio_reaktif,
				sum(tabel_luar.dhiv_reaktif) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_dhiv_reaktif,
				sum(tabel_luar.sifilis_reaktif) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_sifilis_reaktif,
				sum(tabel_luar.SIFILIS_REPEATED_REAKTIF) filter (where tabel_luar.jenis_donor2 = 'ulang') as ulang_sifilis_repeated_reaktif
			from (
				select
					case when tabel_utama.usia < 18 then 'usia_18'
						when tabel_utama.usia <= 24 then 'usia_18_24'
						when tabel_utama.usia <= 44 then 'usia_25_44'
						when tabel_utama.usia <= 59 then 'usia_45_59'
						else 'usia_60'
						end kelompok_usia,
					case when tabel_utama.tmcp_jenis_donor = '2' then 'pengganti'
						else 'sukarela'
						end jenis_donor1,
					case when tabel_history_donor.tgl_pertama is not null and tabel_history_donor.tgl_pertama < tabel_utama.tmcp_tgl_med_check then 'ulang'
						else 'baru'
						end jenis_donor2,
					count(tabel_utama.tmcp_id) jumlah,

					sum(case when tabel_utama.hbsag_skrining >= 1 then 1 else 0 end) hbsag_reaktif,
					sum(case when tabel_utama.hbsag_skrining >= 1 and (tabel_utama.hbsag_selang1 >= 1 or tabel_utama.hbsag_selang2 >= 1) then 1 else 0 end) hbsag_repeated_reaktif,
					sum(case when tabel_utama.hbsag_skrining >= 1 and (tabel_utama.hbsag_selang1 >= 1 or tabel_utama.hbsag_selang2 >= 1) and tabel_utama.utrio_skrining >= 1 then 1 else 0 end) hbsag_utrio_reaktif,
					sum(case when tabel_utama.hbsag_skrining >= 1 and (tabel_utama.hbsag_selang1 >= 1 or tabel_utama.hbsag_selang2 >= 1) and tabel_utama.utrio_skrining >= 1 and tabel_utama.dhbv_skrining >= 1 then 1 else 0 end) dhbv_reaktif,

					sum(case when tabel_utama.hcv_skrining >= 1 then 1 else 0 end) hcv_reaktif,
					sum(case when tabel_utama.hcv_skrining >= 1 and (tabel_utama.hcv_selang1 >= 1 or tabel_utama.hcv_selang2 >= 1) then 1 else 0 end) hcv_repeated_reaktif,
					sum(case when tabel_utama.hcv_skrining >= 1 and (tabel_utama.hcv_selang1 >= 1 or tabel_utama.hcv_selang2 >= 1) and tabel_utama.utrio_skrining >= 1 then 1 else 0 end) hcv_utrio_reaktif,
					sum(case when tabel_utama.hcv_skrining >= 1 and (tabel_utama.hcv_selang1 >= 1 or tabel_utama.hcv_selang2 >= 1) and tabel_utama.utrio_skrining >= 1 and tabel_utama.dhcv_skrining >= 1 then 1 else 0 end) dhcv_reaktif,

					sum(case when tabel_utama.hiv_skrining >= 1 then 1 else 0 end) hiv_reaktif,
					sum(case when tabel_utama.hiv_skrining >= 1 and (tabel_utama.hiv_selang1 >= 1 or tabel_utama.hiv_selang2 >= 1) then 1 else 0 end) hiv_repeated_reaktif,
					sum(case when tabel_utama.hiv_skrining >= 1 and (tabel_utama.hiv_selang1 >= 1 or tabel_utama.hiv_selang2 >= 1) and tabel_utama.utrio_skrining >= 1 then 1 else 0 end) hiv_utrio_reaktif,
					sum(case when tabel_utama.hiv_skrining >= 1 and (tabel_utama.hiv_selang1 >= 1 or tabel_utama.hiv_selang2 >= 1) and tabel_utama.utrio_skrining >= 1 and tabel_utama.dhiv_skrining >= 1 then 1 else 0 end) dhiv_reaktif,

					sum(case when tabel_utama.sifilis_skrining >= 1 then 1 else 0 end) sifilis_reaktif,
					sum(case when tabel_utama.sifilis_skrining >= 1 and (tabel_utama.sifilis_selang1 >= 1 or tabel_utama.sifilis_selang2 >= 1) then 1 else 0 end) sifilis_repeated_reaktif
				from
				(
					select
						tabel_skrining.rn,
						tabel_skrining.tmcp_id,
						tabel_skrining.mst_pend_drh_mpd_no_kartu,
						tabel_skrining.mpd_gender,
						tabel_skrining.mpd_tgl_lhr,
						tabel_skrining.usia,
						tabel_skrining.tmcp_jenis_donor,
						tabel_skrining.ref_goldar_rgd_kode,
						tabel_skrining.tmcp_rhesus,
						tabel_skrining.tmcp_status_apheresis,
						tabel_skrining.tpld_kode_labu,
						tabel_skrining.tpld_kode_fisik,
						tabel_skrining.tmcp_tgl_med_check,
						tabel_skrining.tpld_tgl_penerimaan,
						tabel_skrining.ref_jenis_darah_rjdrh_kode,
						max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'HBsAg') as hbsag_tanggal,
						max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'HBsAg') as hbsag_skrining,
						max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'HBsAg') as hbsag_selang1,
						max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'HBsAg') as hbsag_selang2,
						max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_tanggal,
						max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_skrining,
						max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_selang1,
						max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_selang2,
						max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_tanggal,
						max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_skrining,
						max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_selang1,
						max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_selang2,
						max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_tanggal,
						max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_skrining,
						max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_selang1,
						max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_selang2,
						max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_tanggal,
						max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_skrining,
						max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_selang1,
						max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_selang2,
						max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_tanggal,
						max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_skrining,
						max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_selang1,
						max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_selang2,
						max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_tanggal,
						max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_skrining,
						max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_selang1,
						max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_selang2,
						max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_tanggal,
						max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_skrining,
						max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_selang1,
						max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_selang2
					from
					(
						select
							row_number() over (partition by tmcp.tmcp_id, tpld.tpld_kode_labu, tsld.ref_skrin_tes_drh_rstd_kode order by tsld.tsld_tanggal desc) rn,
							tmcp.tmcp_id,
							tmcp.mst_pend_drh_mpd_no_kartu,
							--mpd.mpd_nama_pendonor,
							mpd.mpd_gender,
							mpd.mpd_tgl_lhr,
							extract(year from age(tpld.tpld_tgl_penerimaan::date, mpd.mpd_tgl_lhr::date)) usia,
							tmcp.tmcp_jenis_donor,
							tmcp.ref_goldar_rgd_kode,
							tmcp.tmcp_rhesus,
							tmcp.tmcp_status_apheresis,
							tpld.tpld_kode_labu,
							tpld.tpld_kode_fisik,
							tmcp.tmcp_tgl_med_check,
							tpld.tpld_tgl_penerimaan,
							tpld.ref_jenis_darah_rjdrh_kode,
							rstd.rstd_nama,
							tsld.tsld_tanggal,
							tsld.tsld_nilai,
							tsld.tsld_nilai1,
							tsld.tsld_nilai2
						from trans_med_check_pendonor tmcp
						join mst_pendonor_darah mpd on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
							$clause_jenis_kelamin
						join trans_penerimaan_labu_darah tpld on tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id
							-- and tpld.ref_jenis_darah_rjdrh_kode in ('0', '6')
							and tpld.tpld_status_penerimaan = '1'
							and tpld.tpld_is_batal = '0'
							$clause_tanggal_aftap
						$clause_join_tanggal_skrining
						join trans_skrining_labu_darah tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu
						join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
						where tmcp.tmcp_isbatal = '0'
							and tmcp.tmcp_status_diterima = '1'
							and tmcp.tmcp_status_diterima_labu = '1'
							$clause_goldar
							$clause_rhesus
					) tabel_skrining
					group by tabel_skrining.rn,
						tabel_skrining.tmcp_id,
						tabel_skrining.mst_pend_drh_mpd_no_kartu,
						tabel_skrining.mpd_gender,
						tabel_skrining.mpd_tgl_lhr,
						tabel_skrining.usia,
						tabel_skrining.tmcp_jenis_donor,
						tabel_skrining.ref_goldar_rgd_kode,
						tabel_skrining.tmcp_rhesus,
						tabel_skrining.tmcp_status_apheresis,
						tabel_skrining.tpld_kode_labu,
						tabel_skrining.tpld_kode_fisik,
						tabel_skrining.tmcp_tgl_med_check,
						tabel_skrining.tpld_tgl_penerimaan,
						tabel_skrining.ref_jenis_darah_rjdrh_kode
				) tabel_utama
				left join
				(
					select
						tmcp_history.mst_pend_drh_mpd_no_kartu,
						min(tmcp_history.tmcp_tgl_med_check) tgl_pertama
					from trans_med_check_pendonor tmcp
					join mst_pendonor_darah mpd on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
						$clause_jenis_kelamin
					join trans_penerimaan_labu_darah tpld on tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id
						-- and tpld.ref_jenis_darah_rjdrh_kode in ('0', '6')
						and tpld.tpld_status_penerimaan = '1'
						and tpld.tpld_is_batal = '0'
						$clause_tanggal_aftap
					$clause_join_tanggal_skrining
					join trans_skrining_labu_darah tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu
					join trans_med_check_pendonor tmcp_history on tmcp_history.mst_pend_drh_mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
						and tmcp_history.tmcp_isbatal = '0'
						and tmcp_history.tmcp_status_diterima = '1'
						and tmcp_history.tmcp_status_diterima_labu = '1'
					where tmcp.tmcp_isbatal = '0'
						and tmcp.tmcp_status_diterima = '1'
						and tmcp.tmcp_status_diterima_labu = '1'
						$clause_goldar
						$clause_rhesus
					group by tmcp_history.mst_pend_drh_mpd_no_kartu
				) tabel_history_donor on tabel_history_donor.mst_pend_drh_mpd_no_kartu = tabel_utama.mst_pend_drh_mpd_no_kartu
				where tabel_utama.rn = 1
				$clause_tanggal_skrining_utama
				group by
					case when tabel_utama.usia < 18 then 'usia_18'
						when tabel_utama.usia <= 24 then 'usia_18_24'
						when tabel_utama.usia <= 44 then 'usia_25_44'
						when tabel_utama.usia <= 59 then 'usia_45_59'
						else 'usia_60'
						end,
					case when tabel_utama.tmcp_jenis_donor = '2' then 'pengganti'
						else 'sukarela'
						end,
					case when tabel_history_donor.tgl_pertama is not null and tabel_history_donor.tgl_pertama < tabel_utama.tmcp_tgl_med_check then 'ulang'
						else 'baru'
						end
				order by
					case when tabel_utama.tmcp_jenis_donor = '2' then 'pengganti'
						else 'sukarela'
						end desc,
					case when tabel_history_donor.tgl_pertama is not null and tabel_history_donor.tgl_pertama < tabel_utama.tmcp_tgl_med_check then 'ulang'
						else 'baru'
						end,
					case when tabel_utama.usia < 18 then 'usia_18'
						when tabel_utama.usia <= 24 then 'usia_18_24'
						when tabel_utama.usia <= 44 then 'usia_25_44'
						when tabel_utama.usia <= 59 then 'usia_45_59'
						else 'usia_60'
						end
			) tabel_luar
			group by tabel_luar.kelompok_usia,
				tabel_luar.jenis_donor1
		");
		$result = $query->result_array();
		return $result;
	}
}