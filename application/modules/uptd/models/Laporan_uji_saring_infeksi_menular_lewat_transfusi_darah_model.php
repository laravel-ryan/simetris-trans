<?php

/**
 * @author Fajaris Ridho Al Haris
 * @author Dody Naftali (PACK_UPTD.LAP_C1_IMLTD)
 * @since 07/08/2017
 * Migrated from Oracle stored procedures to PostgreSQL native queries
 */

class Laporan_uji_saring_infeksi_menular_lewat_transfusi_darah_model extends MY_Model {

	public function __construct() {
		parent::__construct();
	}

	/**
	 * LAP_C1_IMLTD — Laporan Uji Saring IMLTD per Kelompok Umur
	 * Kolom output: USIA, HBSAGTOTAL, HBSAGREAKTIF, HBSAGREAKTIFULANG,
	 *               HCVTOTAL, HCVREAKTIF, HCVREAKTIFULANG,
	 *               HIVTOTAL, HIVREAKTIF, HIVREAKTIFULANG,
	 *               SIFILISTOTAL, SIFILISREAKTIF, SIFILISREAKTIFULANG
	 */
	function cariLaporanC1Model($inputs) {
		$tanggalAwal  = !empty($inputs['tanggalRegistrasi1']) ? $inputs['tanggalRegistrasi1'] : '';
		$tanggalAkhir = !empty($inputs['tanggalRegistrasi2']) ? $inputs['tanggalRegistrasi2'] : '';

		$clause_tanggal = '';
		if ($tanggalAwal !== '' AND $tanggalAkhir !== '') {
			$clause_tanggal = "and tpld.tpld_tgl_penerimaan between to_timestamp('$tanggalAwal', 'DD-MM-YYYY HH24:MI:SS') and to_timestamp('$tanggalAkhir', 'DD-MM-YYYY HH24:MI:SS')";
		}

		$query = $this->db->query("
			select
				case
					when usia < 18             then '< 18 Tahun'
					when usia between 18 and 24 then '18 - 24 Tahun'
					when usia between 25 and 44 then '25 - 44 Tahun'
					when usia between 45 and 59 then '45 - 59 Tahun'
					else                             '>= 60 Tahun'
				end as usia,
				sum(hbsagtotal)        as hbsagtotal,
				sum(hbsagreaktif)      as hbsagreaktif,
				sum(hbsagreaktifulang) as hbsagreaktifulang,
				sum(hcvtotal)          as hcvtotal,
				sum(hcvreaktif)        as hcvreaktif,
				sum(hcvreaktifulang)   as hcvreaktifulang,
				sum(hivtotal)          as hivtotal,
				sum(hivreaktif)        as hivreaktif,
				sum(hivreaktifulang)   as hivreaktifulang,
				sum(sifilistotal)      as sifilistotal,
				sum(sifilisreaktif)    as sifilisreaktif,
				sum(sifilisreaktifulang) as sifilisreaktifulang
			from (
				select
					extract(year from age(tpld.tpld_tgl_penerimaan::date, mpd.mpd_tgl_lhr::date)) as usia,
					1 as hbsagtotal,
					case when max(tsld_nilai) filter (where rstd.rstd_nama = 'HBsAg') >= 1 then 1 else 0 end as hbsagreaktif,
					case when max(tsld_nilai) filter (where rstd.rstd_nama = 'HBsAg') >= 1
						and (max(tsld_nilai1) filter (where rstd.rstd_nama = 'HBsAg') >= 1
						  or max(tsld_nilai2) filter (where rstd.rstd_nama = 'HBsAg') >= 1)
						then 1 else 0 end as hbsagreaktifulang,
					1 as hcvtotal,
					case when max(tsld_nilai) filter (where rstd.rstd_nama = 'HCV') >= 1 then 1 else 0 end as hcvreaktif,
					case when max(tsld_nilai) filter (where rstd.rstd_nama = 'HCV') >= 1
						and (max(tsld_nilai1) filter (where rstd.rstd_nama = 'HCV') >= 1
						  or max(tsld_nilai2) filter (where rstd.rstd_nama = 'HCV') >= 1)
						then 1 else 0 end as hcvreaktifulang,
					1 as hivtotal,
					case when max(tsld_nilai) filter (where rstd.rstd_nama = 'HIV') >= 1 then 1 else 0 end as hivreaktif,
					case when max(tsld_nilai) filter (where rstd.rstd_nama = 'HIV') >= 1
						and (max(tsld_nilai1) filter (where rstd.rstd_nama = 'HIV') >= 1
						  or max(tsld_nilai2) filter (where rstd.rstd_nama = 'HIV') >= 1)
						then 1 else 0 end as hivreaktifulang,
					1 as sifilistotal,
					case when max(tsld_nilai) filter (where rstd.rstd_nama = 'SIFILIS') >= 1 then 1 else 0 end as sifilisreaktif,
					case when max(tsld_nilai) filter (where rstd.rstd_nama = 'SIFILIS') >= 1
						and (max(tsld_nilai1) filter (where rstd.rstd_nama = 'SIFILIS') >= 1
						  or max(tsld_nilai2) filter (where rstd.rstd_nama = 'SIFILIS') >= 1)
						then 1 else 0 end as sifilisreaktifulang
				from trans_penerimaan_labu_darah tpld
				join trans_med_check_pendonor tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
					and tmcp.tmcp_isbatal = '0'
					and tmcp.tmcp_status_diterima = '1'
					and tmcp.tmcp_status_diterima_labu = '1'
				join mst_pendonor_darah mpd on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
				join trans_skrining_labu_darah tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu
				join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
				where tpld.tpld_status_penerimaan = '1'
					and tpld.tpld_is_batal = '0'
					$clause_tanggal
				group by
					extract(year from age(tpld.tpld_tgl_penerimaan::date, mpd.mpd_tgl_lhr::date)),
					tpld.tpld_id
			) tabel_kantong
			group by
				case
					when usia < 18             then '< 18 Tahun'
					when usia between 18 and 24 then '18 - 24 Tahun'
					when usia between 25 and 44 then '25 - 44 Tahun'
					when usia between 45 and 59 then '45 - 59 Tahun'
					else                             '>= 60 Tahun'
				end
			order by
				case
					when usia < 18             then 1
					when usia between 18 and 24 then 2
					when usia between 25 and 44 then 3
					when usia between 45 and 59 then 4
					else                             5
				end
		");
		return $query->result_array();
	}

	/**
	 * LAP_B2_DONOR — Laporan Jumlah Pendonor Baru/Ulang per Kelompok Umur per Golongan+Rhesus
	 * Kolom output: USIA, TOTALDONOR,
	 *   OPOSBARU, ONEGBARU, APOSBARU, ANEGBARU, BPOSBARU, BNEGBARU, ABPOSBARU, ABNEGBARU, TDKTAHUPOSBARU, TDKTAHUNEGBARU,
	 *   OPOS, ONEG, APOS, ANEG, BPOS, BNEG, ABPOS, ABNEG, TDKTAHUPOS, TDKTAHUNEG
	 */
	function cariLaporanB2Model($inputs) {
		$tanggalAwal  = !empty($inputs['tanggalRegistrasi1B']) ? $inputs['tanggalRegistrasi1B'] : '';
		$tanggalAkhir = !empty($inputs['tanggalRegistrasi2B']) ? $inputs['tanggalRegistrasi2B'] : '';

		$clause_tanggal = '';
		if ($tanggalAwal !== '' AND $tanggalAkhir !== '') {
			$clause_tanggal = "and tmcp.tmcp_tgl_med_check between to_timestamp('$tanggalAwal', 'DD-MM-YYYY HH24:MI:SS')::date and to_timestamp('$tanggalAkhir', 'DD-MM-YYYY HH24:MI:SS')::date";
		}

		$query = $this->db->query("
			select
				case
					when usia < 18             then '< 18 Tahun'
					when usia between 18 and 24 then '18 - 24 Tahun'
					when usia between 25 and 44 then '25 - 44 Tahun'
					when usia between 45 and 59 then '45 - 59 Tahun'
					else                             '>= 60 Tahun'
				end as usia,
				count(*)                                                                                    as totaldonor,
				count(*) filter (where jenis_donor = 'BARU' and rgd_kode = '4' and rhesus = '1')          as oposbaru,
				count(*) filter (where jenis_donor = 'BARU' and rgd_kode = '4' and rhesus = '2')          as onegbaru,
				count(*) filter (where jenis_donor = 'BARU' and rgd_kode = '1' and rhesus = '1')          as aposbaru,
				count(*) filter (where jenis_donor = 'BARU' and rgd_kode = '1' and rhesus = '2')          as anegbaru,
				count(*) filter (where jenis_donor = 'BARU' and rgd_kode = '2' and rhesus = '1')          as bposbaru,
				count(*) filter (where jenis_donor = 'BARU' and rgd_kode = '2' and rhesus = '2')          as bnegbaru,
				count(*) filter (where jenis_donor = 'BARU' and rgd_kode = '3' and rhesus = '1')          as abposbaru,
				count(*) filter (where jenis_donor = 'BARU' and rgd_kode = '3' and rhesus = '2')          as abnegbaru,
				count(*) filter (where jenis_donor = 'BARU' and (rgd_kode is null or rgd_kode not in ('1','2','3','4')) and rhesus = '1') as tdktahuposbaru,
				count(*) filter (where jenis_donor = 'BARU' and (rgd_kode is null or rgd_kode not in ('1','2','3','4')) and rhesus = '2') as tdktahunegbaru,
				count(*) filter (where jenis_donor = 'ULANG' and rgd_kode = '4' and rhesus = '1')         as opos,
				count(*) filter (where jenis_donor = 'ULANG' and rgd_kode = '4' and rhesus = '2')         as oneg,
				count(*) filter (where jenis_donor = 'ULANG' and rgd_kode = '1' and rhesus = '1')         as apos,
				count(*) filter (where jenis_donor = 'ULANG' and rgd_kode = '1' and rhesus = '2')         as aneg,
				count(*) filter (where jenis_donor = 'ULANG' and rgd_kode = '2' and rhesus = '1')         as bpos,
				count(*) filter (where jenis_donor = 'ULANG' and rgd_kode = '2' and rhesus = '2')         as bneg,
				count(*) filter (where jenis_donor = 'ULANG' and rgd_kode = '3' and rhesus = '1')         as abpos,
				count(*) filter (where jenis_donor = 'ULANG' and rgd_kode = '3' and rhesus = '2')         as abneg,
				count(*) filter (where jenis_donor = 'ULANG' and (rgd_kode is null or rgd_kode not in ('1','2','3','4')) and rhesus = '1') as tdktahupos,
				count(*) filter (where jenis_donor = 'ULANG' and (rgd_kode is null or rgd_kode not in ('1','2','3','4')) and rhesus = '2') as tdktahuneg
			from (
				select
					tmcp.tmcp_id,
					extract(year from age(tmcp.tmcp_tgl_med_check::date, mpd.mpd_tgl_lhr::date)) as usia,
					tmcp.ref_goldar_rgd_kode  as rgd_kode,
					tmcp.tmcp_rhesus          as rhesus,
					case when tgl_pertama.tgl_pertama is not null
						 and tgl_pertama.tgl_pertama < tmcp.tmcp_tgl_med_check
						then 'ULANG'
						else 'BARU'
					end as jenis_donor
				from trans_med_check_pendonor tmcp
				join mst_pendonor_darah mpd on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
				join trans_penerimaan_labu_darah tpld on tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id
					and tpld.tpld_status_penerimaan = '1'
					and tpld.tpld_is_batal = '0'
				left join (
					select
						mst_pend_drh_mpd_no_kartu,
						min(tmcp_tgl_med_check) as tgl_pertama
					from trans_med_check_pendonor
					where tmcp_isbatal = '0'
						and tmcp_status_diterima = '1'
						and tmcp_status_diterima_labu = '1'
					group by mst_pend_drh_mpd_no_kartu
				) tgl_pertama on tgl_pertama.mst_pend_drh_mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
				where tmcp.tmcp_isbatal = '0'
					and tmcp.tmcp_status_diterima = '1'
					and tmcp.tmcp_status_diterima_labu = '1'
					$clause_tanggal
			) tabel_donor
			group by
				case
					when usia < 18             then '< 18 Tahun'
					when usia between 18 and 24 then '18 - 24 Tahun'
					when usia between 25 and 44 then '25 - 44 Tahun'
					when usia between 45 and 59 then '45 - 59 Tahun'
					else                             '>= 60 Tahun'
				end
			order by
				case
					when usia < 18             then 1
					when usia between 18 and 24 then 2
					when usia between 25 and 44 then 3
					when usia between 45 and 59 then 4
					else                             5
				end
		");
		return $query->result_array();
	}

}

/*
 * End of file laporan_uji_saring_infeksi_menular_lewat_transfusi_darah_model.php
 * Location: /application/modules/uptd/models/
 */
