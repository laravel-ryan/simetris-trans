<?php

/**
 * (PACK_UPTD.LAP_PERIKSA_ULANG_IMLTD)
 */

class Laporan_skrinning_ulang_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->getDBLaporan();
		$this->db = $this->db_laporan;
		$this->db->_protect_identifiers = true;
	}

	public function getLaporanSkrinningUlang_backup( $params )
	{
		$tglAwal  = $params['tanggalRegistrasi1'];
		$tglAkhir = $params['tanggalRegistrasi2'];
		$tglSkrinningAwal  = $params['tanggalSkrinning1'];
		$tglSkrinningAkhir = $params['tanggalSkrinning2'];

		$strSQL = "
		select distinct
			tpld.tpld_kode_fisik as nomor_kantong,
			tpld.tpld_kode_labu as kode_barcode,
			to_char(tpld.tpld_tgl_penerimaan, 'dd') as tanggal_aftap,
			to_char(tpld.tpld_tgl_penerimaan, 'mm') as bulan_aftap,
			to_char(tpld.tpld_tgl_penerimaan, 'yyyy') as tahun_aftap,
			case when tmcp.tmcp_rhesus='1' then rgd.rgd_nama||' pos' else rgd.rgd_nama||'neg' end as golongan_darah,
			rstd.rstd_nama as assay_reaktif,
			tsld.tsld_nilai as hasil_skrinning,
			tsld.tsld_nilai1 as selang1,
			tsld.tsld_nilai2 as selang2,
			tsld.tsld_nilai3 as tabung1,
			tsld.tsld_nilai4 as tabung2,
			mpd.mpd_nama_pendonor as nama_pendonor,
			rpk.rpk_nama as pekerjaan,
			mpd.mpd_alamat as alamat,
			to_char(mpd.mpd_tgl_lhr, 'dd') as tgl_lahir,
			to_char(mpd.mpd_tgl_lhr, 'mm') as bln_lahir,
			to_char(mpd.mpd_tgl_lhr, 'yyyy') as thn_lahir,
			extract(year from age(mpd.mpd_tgl_lhr)) as umur,
			mpd.mpd_gender as gender,
			case when tmcp.tmcp_jenis_donor = '1' then 'Sukarela' else 'Pengganti' end as jenis_donor
		from trans_skrining_labu_darah tsld
		inner join trans_penerimaan_labu_darah tpld on tsld.tsld_kode_labu = tpld.tpld_kode_labu
		inner join trans_med_check_pendonor tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
		inner join mst_pendonor_darah mpd on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
		inner join ref_pekerjaan rpk on rpk.rpk_kode = mpd.ref_pekerjaan_rpk_kode
		inner join ref_goldar rgd on rgd.rgd_kode = tmcp.ref_goldar_rgd_kode
		inner join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
		where tsld.tsld_hasil = '1' ";

		if (isset($params['checkboxTanggalRegistrasi'])) {
			$strSQL .= " and tmcp.tmcp_tgl_med_check::date BETWEEN to_timestamp('" . $tglAwal . "', 'DD-MM-YYYY HH24:MI')::date AND to_timestamp('" . $tglAkhir . "', 'DD-MM-YYYY HH24:MI')::date ";
		}
		if (isset($params['checkboxTanggalSkrinning'])) {
			$strSQL .= " and tsld.tsld_tanggal::date between to_timestamp('" . $tglSkrinningAwal . "', 'DD-MM-YYYY HH24:MI')::date AND to_timestamp('" . $tglSkrinningAkhir . "', 'DD-MM-YYYY HH24:MI')::date ";
		}

		$query = $this->db->query($strSQL);
		return $query;
	}

	public function getLaporanSkrinningUlang($param) {
		$clause_tgl_registrasi = "";
		$clause_tgl_aftap = "";
		$clause_join_tgl_skrining = "";
		if (isset($param['checkboxTanggalRegistrasi']) AND !empty($param['tanggalRegistrasi1']) AND !empty($param['tanggalRegistrasi2'])) {
			$tgl_registrasi_awal = $param['tanggalRegistrasi1'];
			$tgl_registrasi_akhir = $param['tanggalRegistrasi2'];
			$clause_tgl_registrasi = " and tmcp.tmcp_tgl_med_check between to_date('$tgl_registrasi_awal:00', 'DD-MM-YYYY HH24:MI:SS') AND to_date('$tgl_registrasi_akhir:59', 'DD-MM-YYYY HH24:MI:SS') ";
		}
		if (isset($param['checkboxTanggalAftap']) AND !empty($param['tanggalAftap1']) AND !empty($param['tanggalAftap2'])) {
			$tgl_aftap_awal = $param['tanggalAftap1'];
			$tgl_aftap_akhir = $param['tanggalAftap2'];
			$clause_tgl_aftap = " and tpld.tpld_tgl_penerimaan between to_date('$tgl_aftap_awal:00', 'DD-MM-YYYY HH24:MI:SS') AND to_date('$tgl_aftap_akhir:59', 'DD-MM-YYYY HH24:MI:SS') ";
		}
		if (isset($param['checkboxTanggalSkrinning']) AND !empty($param['tanggalSkrinning1']) AND !empty($param['tanggalSkrinning2'])) {
			$tgl_skrining_awal = $param['tanggalSkrinning1'];
			$tgl_skrining_akhir = $param['tanggalSkrinning2'];
			$clause_join_tgl_skrining = "
				join (
					select
						row_number() over (
							partition by sub_tmcp.tmcp_id, sub_tsld.tsld_kode_labu
							order by
								case when sub_tsld.ref_skrin_tes_drh_rstd_kode in ('01', '02', '03', '04') then 1
									when sub_tsld.ref_skrin_tes_drh_rstd_kode = '05' then 2
									when sub_tsld.ref_skrin_tes_drh_rstd_kode in ('06', '07', '08') then 3
								end asc,
								sub_tsld.tsld_tanggal desc
							) rn,
						sub_tmcp.tmcp_id,
						sub_tsld.tsld_kode_labu kode_labu,
						sub_tsld.ref_skrin_tes_drh_rstd_kode rstd_kode,
						sub_tsld.tsld_tanggal
					from trans_skrining_labu_darah sub_tsld
					join trans_penerimaan_labu_darah sub_tpld on sub_tsld.tsld_kode_labu = sub_tpld.tpld_kode_labu
					join (
						select distinct
							sub_tsld2.tsld_kode_labu kode_labu
						from trans_skrining_labu_darah sub_tsld2
						where sub_tsld2.tsld_tanggal between to_date('$tgl_skrining_awal:00', 'dd-mm-yyyy hh24:mi:ss') and to_date('$tgl_skrining_akhir:59', 'dd-mm-yyyy hh24:mi:ss')
					) tsld_filter2 on tsld_filter2.kode_labu = sub_tpld.tpld_kode_labu
					join trans_med_check_pendonor sub_tmcp on sub_tmcp.tmcp_id = sub_tpld.trans_med_checkup_tmcp_id
				) tbl_filter_tgl_skrining on tbl_filter_tgl_skrining.rn = 1
					and tbl_filter_tgl_skrining.tmcp_id = tmcp.tmcp_id
					and tbl_filter_tgl_skrining.kode_labu = tsld.tsld_kode_labu
					and tbl_filter_tgl_skrining.tsld_tanggal between to_date('$tgl_skrining_awal:00', 'dd-mm-yyyy hh24:mi:ss') and to_date('$tgl_skrining_akhir:59', 'dd-mm-yyyy hh24:mi:ss')
			";
		}
		$query = $this->db->query("
			select
				tpld.tpld_kode_fisik nomor_kantong,
				tpld.tpld_kode_labu kode_barcode,
				to_char(tpld.tpld_tgl_penerimaan, 'dd') tanggal_aftap,
				to_char(tpld.tpld_tgl_penerimaan, 'mm') bulan_aftap,
				to_char(tpld.tpld_tgl_penerimaan, 'yyyy') tahun_aftap,
				case when tmcp.tmcp_rhesus = '1' then rgd.rgd_nama || '+'
					when tmcp.tmcp_rhesus = '2' then rgd.rgd_nama || '-'
					end golongan_darah,
				rstd.rstd_nama assay_reaktif,
				tsld.tsld_nilai hasil_skrinning,
				tsld.tsld_nilai1 selang1,
				tsld.tsld_nilai2 selang2,
				tsld.tsld_nilai3 tabung1,
				tsld.tsld_nilai4 tabung2,
				mpd.mpd_nama_pendonor nama_pendonor,
				rpk.rpk_nama pekerjaan,
				mpd.mpd_alamat alamat,
				to_char(mpd.mpd_tgl_lhr, 'dd') tgl_lahir,
				to_char(mpd.mpd_tgl_lhr, 'mm') bln_lahir,
				to_char(mpd.mpd_tgl_lhr, 'yyyy') thn_lahir,
				-- floor(months_between(trunc(tpld.tpld_tgl_penerimaan), trunc(mpd.mpd_tgl_lhr)) / 12) umur,
				age(now(),mpd.mpd_tgl_lhr) as umur,
				mpd.mpd_gender as gender,
				case when tmcp.tmcp_jenis_donor = '1' then 'Sukarela' else 'Pengganti' end jenis_donor
			from trans_skrining_labu_darah tsld
			join trans_penerimaan_labu_darah tpld on tsld.tsld_kode_labu = tpld.tpld_kode_labu
			$clause_tgl_aftap
			join trans_med_check_pendonor tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
				$clause_tgl_registrasi
			$clause_join_tgl_skrining
			join mst_pendonor_darah mpd on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
			join ref_pekerjaan rpk on rpk.rpk_kode = mpd.ref_pekerjaan_rpk_kode
			join ref_goldar rgd on rgd.rgd_kode = tmcp.ref_goldar_rgd_kode
			join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
			where tsld.tsld_hasil = '1'
		");
		return $query;
	}
}

/*
 * End of file laporan_skrinning_ulang_model.php
 * Location: /application/modules/uptd/models/
 */