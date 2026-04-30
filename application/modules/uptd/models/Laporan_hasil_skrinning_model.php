<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_hasil_skrinning_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}
	public function load_data($param) {
		if (empty($param['selectMetode'])) {
			return NULL;
		}
		if ($param['selectMetode'] != '1' AND $param['selectMetode'] != '2') {
			return NULL;
		}

		$select_tgl_skrining = "";
		$select_pegawai = "";
		$clause_metode = "";
		$clause_no_kartu = "";
		$clause_nama_pendonor = "";
		$clause_alamat_pendonor = "";
		$clause_tanggal_aftap = "";
		$clause_no_barcode = "";
		$clause_no_kantong = "";
		$clause_apheresis = "";
		$clause_join_tanggal_skrining = "";
		$clause_tanggal_skrining_utama = "";
		$clause_join_is_reaktif = "";
		$clause_is_non_reaktif = "";
		$clause_cekal_imltd = "";
		$clause_diterima_aftap = "";
		$clause_wb = "";
		$clause_no_kantong_isi_kosong = "";

		if ($param['selectMetode'] == '1') {
			$select_tgl_skrining = "
				to_char(greatest(
					coalesce(TABEL_UTAMA.HBSAG_TANGGAL, TABEL_UTAMA.HCV_TANGGAL, TABEL_UTAMA.HIV_TANGGAL, TABEL_UTAMA.SIFILIS_TANGGAL),
					coalesce(TABEL_UTAMA.HCV_TANGGAL, TABEL_UTAMA.HIV_TANGGAL, TABEL_UTAMA.SIFILIS_TANGGAL, TABEL_UTAMA.HBSAG_TANGGAL),
					coalesce(TABEL_UTAMA.HIV_TANGGAL, TABEL_UTAMA.SIFILIS_TANGGAL, TABEL_UTAMA.HBSAG_TANGGAL, TABEL_UTAMA.HCV_TANGGAL),
					coalesce(TABEL_UTAMA.SIFILIS_TANGGAL, TABEL_UTAMA.HBSAG_TANGGAL, TABEL_UTAMA.HCV_TANGGAL, TABEL_UTAMA.HIV_TANGGAL)
				), 'DD-MM-YYYY HH24:MI:SS') \"tgl_skrining\",
				to_char(greatest(
					coalesce(TABEL_UTAMA.HBSAG_TANGGAL, TABEL_UTAMA.HCV_TANGGAL, TABEL_UTAMA.HIV_TANGGAL, TABEL_UTAMA.SIFILIS_TANGGAL),
					coalesce(TABEL_UTAMA.HCV_TANGGAL, TABEL_UTAMA.HIV_TANGGAL, TABEL_UTAMA.SIFILIS_TANGGAL, TABEL_UTAMA.HBSAG_TANGGAL),
					coalesce(TABEL_UTAMA.HIV_TANGGAL, TABEL_UTAMA.SIFILIS_TANGGAL, TABEL_UTAMA.HBSAG_TANGGAL, TABEL_UTAMA.HCV_TANGGAL),
					coalesce(TABEL_UTAMA.SIFILIS_TANGGAL, TABEL_UTAMA.HBSAG_TANGGAL, TABEL_UTAMA.HCV_TANGGAL, TABEL_UTAMA.HIV_TANGGAL)
				), 'HH24:MI:SS') \"jam_skrining\",
				to_char(greatest(
					coalesce(TABEL_UTAMA.HBSAG_TANGGAL, TABEL_UTAMA.HCV_TANGGAL, TABEL_UTAMA.HIV_TANGGAL, TABEL_UTAMA.SIFILIS_TANGGAL),
					coalesce(TABEL_UTAMA.HCV_TANGGAL, TABEL_UTAMA.HIV_TANGGAL, TABEL_UTAMA.SIFILIS_TANGGAL, TABEL_UTAMA.HBSAG_TANGGAL),
					coalesce(TABEL_UTAMA.HIV_TANGGAL, TABEL_UTAMA.SIFILIS_TANGGAL, TABEL_UTAMA.HBSAG_TANGGAL, TABEL_UTAMA.HCV_TANGGAL),
					coalesce(TABEL_UTAMA.SIFILIS_TANGGAL, TABEL_UTAMA.HBSAG_TANGGAL, TABEL_UTAMA.HCV_TANGGAL, TABEL_UTAMA.HIV_TANGGAL)
				), 'YYYY-MM-DD HH24:MI:SS') \"tgl_skrining_sort\",
			";
			$select_pegawai = "
				CASE WHEN TABEL_UTAMA.HBSAG_TANGGAL > coalesce(TABEL_UTAMA.HCV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.HBSAG_TANGGAL > coalesce(TABEL_UTAMA.HIV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.HBSAG_TANGGAL > coalesce(TABEL_UTAMA.SIFILIS_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) THEN TABEL_UTAMA.HBSAG_PEGAWAI_PERIKSA
					WHEN TABEL_UTAMA.HCV_TANGGAL > coalesce(TABEL_UTAMA.HIV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.HCV_TANGGAL > coalesce(TABEL_UTAMA.SIFILIS_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.HCV_TANGGAL > coalesce(TABEL_UTAMA.HBSAG_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) THEN TABEL_UTAMA.HCV_PEGAWAI_PERIKSA
					WHEN TABEL_UTAMA.HIV_TANGGAL > coalesce(TABEL_UTAMA.SIFILIS_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.HIV_TANGGAL > coalesce(TABEL_UTAMA.HBSAG_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.HIV_TANGGAL > coalesce(TABEL_UTAMA.HCV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) THEN TABEL_UTAMA.HIV_PEGAWAI_PERIKSA
					WHEN TABEL_UTAMA.SIFILIS_TANGGAL > coalesce(TABEL_UTAMA.HBSAG_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.SIFILIS_TANGGAL > coalesce(TABEL_UTAMA.HCV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.SIFILIS_TANGGAL > coalesce(TABEL_UTAMA.HIV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) THEN TABEL_UTAMA.SIFILIS_PEGAWAI_PERIKSA
					END \"pegawai_periksa\",
				CASE WHEN TABEL_UTAMA.HBSAG_TANGGAL > coalesce(TABEL_UTAMA.HCV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.HBSAG_TANGGAL > coalesce(TABEL_UTAMA.HIV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.HBSAG_TANGGAL > coalesce(TABEL_UTAMA.SIFILIS_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) THEN TABEL_UTAMA.HBSAG_PEGAWAI_CEK
					WHEN TABEL_UTAMA.HCV_TANGGAL > coalesce(TABEL_UTAMA.HIV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.HCV_TANGGAL > coalesce(TABEL_UTAMA.SIFILIS_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.HCV_TANGGAL > coalesce(TABEL_UTAMA.HBSAG_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) THEN TABEL_UTAMA.HCV_PEGAWAI_CEK
					WHEN TABEL_UTAMA.HIV_TANGGAL > coalesce(TABEL_UTAMA.SIFILIS_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.HIV_TANGGAL > coalesce(TABEL_UTAMA.HBSAG_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.HIV_TANGGAL > coalesce(TABEL_UTAMA.HCV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) THEN TABEL_UTAMA.HIV_PEGAWAI_CEK
					WHEN TABEL_UTAMA.SIFILIS_TANGGAL > coalesce(TABEL_UTAMA.HBSAG_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.SIFILIS_TANGGAL > coalesce(TABEL_UTAMA.HCV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.SIFILIS_TANGGAL > coalesce(TABEL_UTAMA.HIV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) THEN TABEL_UTAMA.SIFILIS_PEGAWAI_CEK
					END \"pegawai_cek\"
			";
			$select_tgl_skrining = "
				to_char((
					select max(temp.tanggal)
					from (
						values
							(tabel_utama.hbsag_tanggal),
							(tabel_utama.hcv_tanggal),
							(tabel_utama.hiv_tanggal),
							(tabel_utama.sifilis_tanggal)
					) temp(tanggal)
					where temp.tanggal is not null
				), 'dd-mm-yyyy hh24:mi:ss') \"tgl_skrining\",
				to_char((
					select max(temp.tanggal)
					from (
						values
							(tabel_utama.hbsag_tanggal),
							(tabel_utama.hcv_tanggal),
							(tabel_utama.hiv_tanggal),
							(tabel_utama.sifilis_tanggal)
					) temp(tanggal)
					where temp.tanggal is not null
				), 'hh24:mi:ss') \"jam_skrining\",
				to_char((
					select max(temp.tanggal)
					from (
						values
							(tabel_utama.hbsag_tanggal),
							(tabel_utama.hcv_tanggal),
							(tabel_utama.hiv_tanggal),
							(tabel_utama.sifilis_tanggal)
					) temp(tanggal)
					where temp.tanggal is not null
				), 'yyyy-mm-dd hh24:mi:ss') \"tgl_skrining_sort\",
			";
			$select_pegawai = "
				(
					select temp.pegawai
					from (
						values
							(tabel_utama.hbsag_tanggal, tabel_utama.hbsag_pegawai_periksa),
							(tabel_utama.hcv_tanggal, tabel_utama.hcv_pegawai_periksa),
							(tabel_utama.hiv_tanggal, tabel_utama.hiv_pegawai_periksa),
							(tabel_utama.sifilis_tanggal, tabel_utama.sifilis_pegawai_periksa)
					) temp(tanggal, pegawai)
					where temp.tanggal is not null
					order by temp.tanggal desc
					limit 1
				) \"pegawai_periksa\",
				(
					select temp.pegawai
					from (
						values
							(tabel_utama.hbsag_tanggal, tabel_utama.hbsag_pegawai_cek),
							(tabel_utama.hcv_tanggal, tabel_utama.hcv_pegawai_cek),
							(tabel_utama.hiv_tanggal, tabel_utama.hiv_pegawai_cek),
							(tabel_utama.sifilis_tanggal, tabel_utama.sifilis_pegawai_cek)
					) temp(tanggal, pegawai)
					where temp.tanggal is not null
					order by temp.tanggal desc
					limit 1
				) \"pegawai_cek\"
			";
			$clause_metode = " and tsld.ref_skrin_tes_drh_rstd_kode  in ('01', '02', '03', '04') ";
		} else if ($param['selectMetode'] == '2') {
			$select_tgl_skrining = "
				to_char(coalesce(
					TABEL_UTAMA.UTRIO_TANGGAL,
					greatest(
						coalesce(TABEL_UTAMA.DHBV_TANGGAL, TABEL_UTAMA.DHCV_TANGGAL, TABEL_UTAMA.DHIV_TANGGAL),
						coalesce(TABEL_UTAMA.DHCV_TANGGAL, TABEL_UTAMA.DHIV_TANGGAL, TABEL_UTAMA.DHBV_TANGGAL),
						coalesce(TABEL_UTAMA.DHIV_TANGGAL, TABEL_UTAMA.DHBV_TANGGAL, TABEL_UTAMA.DHCV_TANGGAL)
					)
				), 'DD-MM-YYYY HH24:MI:SS') \"tgl_skrining\",
				to_char(coalesce(
					TABEL_UTAMA.UTRIO_TANGGAL,
					greatest(
						coalesce(TABEL_UTAMA.DHBV_TANGGAL, TABEL_UTAMA.DHCV_TANGGAL, TABEL_UTAMA.DHIV_TANGGAL),
						coalesce(TABEL_UTAMA.DHCV_TANGGAL, TABEL_UTAMA.DHIV_TANGGAL, TABEL_UTAMA.DHBV_TANGGAL),
						coalesce(TABEL_UTAMA.DHIV_TANGGAL, TABEL_UTAMA.DHBV_TANGGAL, TABEL_UTAMA.DHCV_TANGGAL)
					)
				), 'HH24:MI:SS') \"jam_skrining\",
				to_char(coalesce(
					TABEL_UTAMA.UTRIO_TANGGAL,
					greatest(
						coalesce(TABEL_UTAMA.DHBV_TANGGAL, TABEL_UTAMA.DHCV_TANGGAL, TABEL_UTAMA.DHIV_TANGGAL),
						coalesce(TABEL_UTAMA.DHCV_TANGGAL, TABEL_UTAMA.DHIV_TANGGAL, TABEL_UTAMA.DHBV_TANGGAL),
						coalesce(TABEL_UTAMA.DHIV_TANGGAL, TABEL_UTAMA.DHBV_TANGGAL, TABEL_UTAMA.DHCV_TANGGAL)
					)
				), 'YYYY-MM-DD HH24:MI:SS') \"tgl_skrining_sort\",
			";
			$select_pegawai = "
				CASE WHEN TABEL_UTAMA.UTRIO_TANGGAL IS NOT NULL THEN UTRIO_PEGAWAI_PERIKSA
					WHEN TABEL_UTAMA.DHBV_TANGGAL > coalesce(TABEL_UTAMA.DHCV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.DHBV_TANGGAL > coalesce(TABEL_UTAMA.DHIV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) THEN DHBV_PEGAWAI_PERIKSA
					WHEN TABEL_UTAMA.DHCV_TANGGAL > coalesce(TABEL_UTAMA.DHIV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.DHCV_TANGGAL > coalesce(TABEL_UTAMA.DHBV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) THEN DHCV_PEGAWAI_PERIKSA
					WHEN TABEL_UTAMA.DHIV_TANGGAL > coalesce(TABEL_UTAMA.DHBV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.DHIV_TANGGAL > coalesce(TABEL_UTAMA.DHCV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) THEN DHIV_PEGAWAI_PERIKSA
					END \"pegawai_periksa\",
				CASE WHEN TABEL_UTAMA.UTRIO_TANGGAL IS NOT NULL THEN UTRIO_PEGAWAI_CEK
					WHEN TABEL_UTAMA.DHBV_TANGGAL > coalesce(TABEL_UTAMA.DHCV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.DHBV_TANGGAL > coalesce(TABEL_UTAMA.DHIV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) THEN DHBV_PEGAWAI_CEK
					WHEN TABEL_UTAMA.DHCV_TANGGAL > coalesce(TABEL_UTAMA.DHIV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.DHCV_TANGGAL > coalesce(TABEL_UTAMA.DHBV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) THEN DHCV_PEGAWAI_CEK
					WHEN TABEL_UTAMA.DHIV_TANGGAL > coalesce(TABEL_UTAMA.DHBV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) AND TABEL_UTAMA.DHIV_TANGGAL > coalesce(TABEL_UTAMA.DHCV_TANGGAL, to_timestamp('16-03-1995', 'DD-MM-YYYY')) THEN DHIV_PEGAWAI_CEK
					END \"pegawai_cek\"
			";
			$select_tgl_skrining = "
				to_char(
					coalesce(
						tabel_utama.utrio_tanggal,
						(
							select max(temp.tanggal)
							from (
								values
									(tabel_utama.dhbv_tanggal),
									(tabel_utama.dhcv_tanggal),
									(tabel_utama.dhiv_tanggal)
							) temp(temp.tanggal)
							where temp.tanggal is not null
						)
				), 'dd-mm-yyyy hh24:mi:ss') \"tgl_skrining\",
				to_char(
					coalesce(
						tabel_utama.utrio_tanggal,
						(
							select max(temp.tanggal)
							from (
								values
									(tabel_utama.dhbv_tanggal),
									(tabel_utama.dhcv_tanggal),
									(tabel_utama.dhiv_tanggal)
							) temp(temp.tanggal)
							where temp.tanggal is not null
						)
				), 'hh24:mi:ss') \"jam_skrining\",
				to_char(
					coalesce(
						tabel_utama.utrio_tanggal,
						(
							select max(temp.tanggal)
							from (
								values
									(tabel_utama.dhbv_tanggal),
									(tabel_utama.dhcv_tanggal),
									(tabel_utama.dhiv_tanggal)
							) temp(temp.tanggal)
							where temp.tanggal is not null
						)
				), 'yyyy-mm-dd hh24:mi:ss') \"tgl_skrining_sort\",
			";
			$select_pegawai = "
				case when tabel_utama.utrio_tanggal is not null then tabel_utama.utrio_pegawai_periksa
					else (
						select temp.pegawai
						from (
							values
								(tabel_utama.dhbv_tanggal, tabel_utama.dhbv_pegawai_periksa),
								(tabel_utama.dhcv_tanggal, tabel_utama.dhcv_pegawai_periksa),
								(tabel_utama.dhiv_tanggal, tabel_utama.dhiv_pegawai_periksa)
						) temp(tanggal, pegawai)
						where temp.tanggal is not null
						order by temp.tanggal desc
						limit 1
					)
					end \"pegawai_periksa\",
				case when tabel_utama.utrio_tanggal is not null then tabel_utama.utrio_pegawai_cek
					else (
						select temp.pegawai
						from (
							values
								(tabel_utama.dhbv_tanggal, tabel_utama.dhbv_pegawai_cek),
								(tabel_utama.dhcv_tanggal, tabel_utama.dhcv_pegawai_cek),
								(tabel_utama.dhiv_tanggal, tabel_utama.dhiv_pegawai_cek)
						) temp(tanggal, pegawai)
						where temp.tanggal is not null
						order by temp.tanggal desc
						limit 1
					)
					end \"pegawai_cek\"
			";
			$clause_metode = " and tsld.ref_skrin_tes_drh_rstd_kode  in ('05', '06', '07', '08') ";
		}
		if (!empty($param['inputNoKartuDonor'])) {
			$no_kartu = $param['inputNoKartuDonor'];
			$clause_no_kartu = " and mpd.mpd_no_kartu = '$no_kartu' ";
		}
		if (!empty($param['inputNamaDonor'])) {
			$nama_pendonor = $param['inputNamaDonor'];
			$clause_nama_pendonor = " and lower(mpd.mpd_nama_pendonor) like lower('%$nama_pendonor%') ";
		}
		if (!empty($param['inputAlamatDonor'])) {
			$alamat_pendonor = $param['inputAlamatDonor'];
			$clause_alamat_pendonor = " and lower(mpd.mpd_alamat) like lower('%$alamat_pendonor%') ";
		}
		if (!empty($param['cbxTglPenerimaan']) AND !empty($param['inputTglAwalPenerimaan']) AND !empty($param['inputTglAkhirPenerimaan'])) {
			$tanggal_aftap_awal = $param['inputTglAwalPenerimaan'];
			$tanggal_aftap_akhir = $param['inputTglAkhirPenerimaan'];
			$clause_tanggal_aftap = " and tpld.tpld_tgl_penerimaan between to_timestamp('$tanggal_aftap_awal', 'dd-mm-yyyy hh24:mi:ss') and to_timestamp('$tanggal_aftap_akhir.999999', 'dd-mm-yyyy hh24:mi:ss') ";
		}
		if (!empty($param['inputNoBarcode'])) {
			$no_barcode = $param['inputNoBarcode'];
			$clause_no_barcode = " and tpld.tpld_kode_labu = '$no_barcode' ";
		}
		if (!empty($param['inputNoKantongDonor'])) {
			$no_kantong = $param['inputNoKantongDonor'];
			$clause_no_kantong = " and tpld.tpld_kode_fisik = '$no_kantong' ";
		}
		if (!empty($param['inputIsApheresis']) AND !empty($param['inputIsNotApheresis'])) {
			$clause_apheresis = "";
		} else if (!empty($param['inputIsApheresis'])) {
			$clause_apheresis = " and tmcp.tmcp_status_apheresis = '1' ";
		} else if (!empty($param['inputIsNotApheresis'])) {
			$clause_apheresis = " and not tmcp.tmcp_status_apheresis = '1' ";
		}
		if (!empty($param['cbxTglSkrinning']) AND !empty($param['inputTglAwalSkrinning']) AND !empty($param['inputTglAkhirSkrinning'])) {
			$tanggal_skrining_awal = $param['inputTglAwalSkrinning'];
			$tanggal_skrining_akhir = $param['inputTglAkhirSkrinning'];
			$sub_clause_metode = "";
			if ($param['selectMetode'] == '1') {
				$sub_clause_metode = " and sub_tsld.ref_skrin_tes_drh_rstd_kode  in ('01', '02', '03', '04') ";
				$clause_tanggal_skrining_utama = "
					and (
						select max(temp.tanggal)
						from (
							values
								(tabel_utama.hbsag_tanggal),
								(tabel_utama.hcv_tanggal),
								(tabel_utama.hiv_tanggal),
								(tabel_utama.sifilis_tanggal)
						) temp(tanggal)
						where temp.tanggal is not null
						) between to_timestamp('$tanggal_skrining_awal', 'dd-mm-yyyy hh24:mi:ss') and to_timestamp('$tanggal_skrining_akhir.999999', 'dd-mm-yyyy hh24:mi:ss')
				";
			} else if ($param['selectMetode'] == '2') {
				$sub_clause_metode = " and sub_tsld.ref_skrin_tes_drh_rstd_kode  in ('05', '06', '07', '08') ";
				$clause_tanggal_skrining_utama = "
					and coalesce(
						tabel_utama.utrio_tanggal,
						(
							select max(temp.tanggal)
							from (
								values
									(tabel_utama.dhbv_tanggal),
									(tabel_utama.dhcv_tanggal),
									(tabel_utama.dhiv_tanggal)
							) temp(temp.tanggal)
							where temp.tanggal is not null
						) between to_timestamp('$tanggal_skrining_awal', 'dd-mm-yyyy hh24:mi:ss') and to_timestamp('$tanggal_skrining_akhir.999999', 'dd-mm-yyyy hh24:mi:ss')
				";
			}
			$clause_join_tanggal_skrining = "
				join (
					select distinct sub_tsld.tsld_kode_labu kode_labu
					from trans_skrining_labu_darah sub_tsld
					where sub_tsld.tsld_tanggal between to_timestamp('$tanggal_skrining_awal', 'dd-mm-yyyy hh24:mi:ss') and to_timestamp('$tanggal_skrining_akhir.999999', 'dd-mm-yyyy hh24:mi:ss')
						$sub_clause_metode
				) tsld_for_filter_tgl on tsld_for_filter_tgl.kode_labu = tpld.tpld_kode_labu
			";
		}
		if (!empty($param['inputHasilReactive']) AND !empty($param['inputHasilNonReactive'])) {
			$clause_join_is_reaktif = "";
		} else if (!empty($param['inputHasilReactive'])) {
			$sub_clause_metode = "";
			if ($param['selectMetode'] == '1') {
				$sub_clause_metode = " and sub_tsld.ref_skrin_tes_drh_rstd_kode  in ('01', '02', '03', '04') ";
			} else if ($param['selectMetode'] == '2') {
				$sub_clause_metode = " and sub_tsld.ref_skrin_tes_drh_rstd_kode  in ('05', '06', '07', '08') ";
			}
			$clause_join_is_reaktif = "
				join (
					select distinct	sub_tsld.tsld_kode_labu kode_labu
					from trans_skrining_labu_darah sub_tsld
					where sub_tsld.tsld_hasil = '1'
						$sub_clause_metode
				) tsld_for_filter_reaktif on tsld_for_filter_reaktif.kode_labu = tpld.tpld_kode_labu
			";
		} else if (!empty($param['inputHasilNonReactive'])) {
			$sub_clause_metode = "";
			if ($param['selectMetode'] == '1') {
				$sub_clause_metode = " and sub_tsld.ref_skrin_tes_drh_rstd_kode  in ('01', '02', '03', '04') ";
			} else if ($param['selectMetode'] == '2') {
				$sub_clause_metode = " and sub_tsld.ref_skrin_tes_drh_rstd_kode  in ('05', '06', '07', '08') ";
			}
			$clause_join_is_reaktif = "
				left join (
					select distinct	sub_tsld.tsld_kode_labu kode_labu
					from trans_skrining_labu_darah sub_tsld
					where sub_tsld.tsld_hasil = '1'
						$sub_clause_metode
				) tsld_for_filter_reaktif on tsld_for_filter_reaktif.kode_labu = tpld.tpld_kode_labu
			";
			$clause_is_non_reaktif = " and tsld_for_filter_reaktif.kode_labu is null ";
		}
		if (!empty($param['inputIsCekalImltd']) AND !empty($param['inputIsTidakCekalImltd'])) {
			$clause_cekal_imltd = "";
		} else if (!empty($param['inputIsCekalImltd'])) {
			$clause_cekal_imltd = "
				and not (
					coalesce(tabel_utama.hbsag_is_cekal, '0') = '0'
						and coalesce(tabel_utama.dhbv_is_cekal, '0') = '0'
						and coalesce(tabel_utama.hcv_is_cekal, '0') = '0'
						and coalesce(tabel_utama.dhcv_is_cekal, '0') = '0'
						and coalesce(tabel_utama.hiv_is_cekal, '0') = '0'
						and coalesce(tabel_utama.dhiv_is_cekal, '0') = '0'
						and coalesce(tabel_utama.sifilis_is_cekal, '0') = '0'
						and coalesce(tabel_utama.utrio_is_cekal, '0') = '0'
					)
			";
		} else if (!empty($param['inputIsTidakCekalImltd'])) {
			$clause_cekal_imltd = "
				and (
					coalesce(tabel_utama.hbsag_is_cekal, '0') = '0'
						and coalesce(tabel_utama.dhbv_is_cekal, '0') = '0'
						and coalesce(tabel_utama.hcv_is_cekal, '0') = '0'
						and coalesce(tabel_utama.dhcv_is_cekal, '0') = '0'
						and coalesce(tabel_utama.hiv_is_cekal, '0') = '0'
						and coalesce(tabel_utama.dhiv_is_cekal, '0') = '0'
						and coalesce(tabel_utama.sifilis_is_cekal, '0') = '0'
						and coalesce(tabel_utama.utrio_is_cekal, '0') = '0'
					)
			";
		}
		if (!empty($param['inputIsDiterimaAftap']) AND !empty($param['inputIsTidakDiterimaAftap'])) {
			$clause_diterima_aftap = "";
		} else if (!empty($param['inputIsDiterimaAftap'])) {
			$clause_diterima_aftap = " and tmcp.tmcp_status_diterima_labu = '1' ";
		} else if (!empty($param['inputIsTidakDiterimaAftap'])) {
			$clause_diterima_aftap = " and not tmcp.tmcp_status_diterima_labu = '1' ";
		}
		if (!empty($param['inputIsWb']) AND !empty($param['inputIsNonWb'])) {
			$clause_wb = "";
		} else if (!empty($param['inputIsWb'])) {
			$clause_wb = " and tpld.ref_jenis_darah_rjdrh_kode = '0' ";
		} else if (!empty($param['inputIsNonWb'])) {
			$clause_wb = " and not tpld.ref_jenis_darah_rjdrh_kode = '0' ";
		}
		if (!empty($param['inputIsNoKantongIsi']) AND !empty($param['inputIsNoKantongKosong'])) {
			$clause_no_kantong_isi_kosong = "";
		} else if (!empty($param['inputIsNoKantongIsi'])) {
			$clause_no_kantong_isi_kosong = " and tpld.tpld_kode_fisik is not null ";
		} else if (!empty($param['inputIsNoKantongKosong'])) {
			$clause_no_kantong_isi_kosong = " and tpld.tpld_kode_fisik is null ";
		}

		$query = $this->db->query("
			SELECT
				row_number() over () \"row_number\",
				to_char(tabel_utama.tmcp_tgl_med_check, 'dd-mm-yyyy hh24:mi') \"tgl_reg\",
				to_char(tabel_utama.tpld_tgl_penerimaan, 'dd-mm-yyyy hh24:mi') \"tgl_aftap\",
				to_char(tabel_utama.tpld_tgl_penerimaan, 'yyyy-mm-dd hh24:mi') \"tgl_aftap_sort\",
				$select_tgl_skrining
				tabel_utama.tpld_kode_labu \"no_barcode\",
				tabel_utama.tpld_kode_fisik \"no_kantong\",
				rgd.rgd_nama \"goldar\",
				case when tabel_utama.tmcp_rhesus = '1' then 'Positif'
					when tabel_utama.tmcp_rhesus = '2' then 'Negatif'
					end \"rhesus\",
				rgd.rgd_nama || case when tabel_utama.tmcp_rhesus = '1' then '+' when tabel_utama.tmcp_rhesus = '2' then '-' end \"goldar_rhesus\",
				tabel_utama.mst_pend_drh_mpd_no_kartu \"no_kartu\",
				initcap(tabel_utama.mpd_nama_pendonor) \"nama_pendonor\",
				tabel_utama.mpd_alamat \"alamat\",
				tabel_utama.mpd_gender \"gender\",
				tabel_utama.usia \"usia\",
				case when tabel_utama.tmcp_jenis_donor = '2' then 'Pengganti'
					else 'Sukarela'
					end \"jenis_donor1\",
				case when tabel_utama.tmcp_status_apheresis = '1' then 'Ya'
					else 'Tidak'
					end \"status_apheresis\",
				tabel_utama.hbsag_skrining \"hbsag_skrining\",
				case when tabel_utama.hbsag_hasil = '0' then 'Tidak Reaktif'
					when tabel_utama.hbsag_hasil = '1' then 'Reaktif'
					else '-'
					end \"hbsag_hasil\",
				tabel_utama.hcv_skrining \"hcv_skrining\",
				case when tabel_utama.hcv_hasil = '0' then 'Tidak Reaktif'
					when tabel_utama.hcv_hasil = '1' then 'Reaktif'
					else '-'
					end \"hcv_hasil\",
				tabel_utama.hiv_skrining \"hiv_skrining\",
				case when tabel_utama.hiv_hasil = '0' then 'Tidak Reaktif'
					when tabel_utama.hiv_hasil = '1' then 'Reaktif'
					else '-'
					end \"hiv_hasil\",
				tabel_utama.sifilis_skrining \"sifilis_skrining\",
				case when tabel_utama.sifilis_hasil = '0' then 'Tidak Reaktif'
					when tabel_utama.sifilis_hasil = '1' then 'Reaktif'
					else '-'
					end \"sifilis_hasil\",
				tabel_utama.dhbv_skrining \"dhbv_skrining\",
				case when tabel_utama.dhbv_hasil = '0' then 'Tidak Reaktif'
					when tabel_utama.dhbv_hasil = '1' then 'Reaktif'
					else '-'
					end \"dhbv_hasil\",
				tabel_utama.dhcv_skrining \"dhcv_skrining\",
				case when tabel_utama.dhcv_hasil = '0' then 'Tidak Reaktif'
					when tabel_utama.dhcv_hasil = '1' then 'Reaktif'
					else '-'
					end \"dhcv_hasil\",
				tabel_utama.dhiv_skrining \"dhiv_skrining\",
				case when tabel_utama.dhiv_hasil = '0' then 'Tidak Reaktif'
					when tabel_utama.dhiv_hasil = '1' then 'Reaktif'
					else '-'
					end \"dhiv_hasil\",
				tabel_utama.utrio_skrining \"utrio_skrining\",
				case when tabel_utama.utrio_hasil = '0' then 'Tidak Reaktif'
					when tabel_utama.utrio_hasil = '1' then 'Reaktif'
					else '-'
					end \"utrio_hasil\",
				case when coalesce(tabel_utama.hbsag_is_cekal, '0') = '0'
					and coalesce(tabel_utama.dhbv_is_cekal, '0') = '0'
					and coalesce(tabel_utama.hcv_is_cekal, '0') = '0'
					and coalesce(tabel_utama.dhcv_is_cekal, '0') = '0'
					and coalesce(tabel_utama.hiv_is_cekal, '0') = '0'
					and coalesce(tabel_utama.dhiv_is_cekal, '0') = '0'
					and coalesce(tabel_utama.sifilis_is_cekal, '0') = '0'
					and coalesce(tabel_utama.utrio_is_cekal, '0') = '0' then '0'
					else '1'
					end \"is_cekal_imltd\",
				$select_pegawai
			from
			(
				select
					tabel_skrining.rn,
					tabel_skrining.tmcp_id,
					tabel_skrining.mst_pend_drh_mpd_no_kartu,
					tabel_skrining.mpd_nama_pendonor,
					tabel_skrining.mpd_alamat,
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
					tabel_skrining.pegawai_periksa,
					tabel_skrining.pegawai_cek,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'HBsAg') as hbsag_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'HBsAg') as hbsag_skrining,
					max(tabel_skrining.tsld_hasil) filter (where tabel_skrining.rstd_nama = 'HBsAg') as hbsag_hasil,
					max(tabel_skrining.pegawai_periksa) filter (where tabel_skrining.rstd_nama = 'HBsAg') as hbsag_pegawai_periksa,
					max(tabel_skrining.pegawai_cek) filter (where tabel_skrining.rstd_nama = 'HBsAg') as hbsag_pegawai_cek,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'HBsAg') as hbsag_is_cekal,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_skrining,
					max(tabel_skrining.tsld_hasil) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_hasil,
					max(tabel_skrining.pegawai_periksa) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_pegawai_periksa,
					max(tabel_skrining.pegawai_cek) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_pegawai_cek,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_is_cekal,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_skrining,
					max(tabel_skrining.tsld_hasil) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_hasil,
					max(tabel_skrining.pegawai_periksa) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_pegawai_periksa,
					max(tabel_skrining.pegawai_cek) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_pegawai_cek,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_is_cekal,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_skrining,
					max(tabel_skrining.tsld_hasil) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_hasil,
					max(tabel_skrining.pegawai_periksa) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_pegawai_periksa,
					max(tabel_skrining.pegawai_cek) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_pegawai_cek,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_is_cekal,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_skrining,
					max(tabel_skrining.tsld_hasil) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_hasil,
					max(tabel_skrining.pegawai_periksa) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_pegawai_periksa,
					max(tabel_skrining.pegawai_cek) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_pegawai_cek,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_is_cekal,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_skrining,
					max(tabel_skrining.tsld_hasil) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_hasil,
					max(tabel_skrining.pegawai_periksa) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_pegawai_periksa,
					max(tabel_skrining.pegawai_cek) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_pegawai_cek,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_is_cekal,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_skrining,
					max(tabel_skrining.tsld_hasil) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_hasil,
					max(tabel_skrining.pegawai_periksa) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_pegawai_periksa,
					max(tabel_skrining.pegawai_cek) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_pegawai_cek,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_is_cekal,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_skrining,
					max(tabel_skrining.tsld_hasil) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_hasil,
					max(tabel_skrining.pegawai_periksa) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_pegawai_periksa,
					max(tabel_skrining.pegawai_cek) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_pegawai_cek,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_is_cekal
				from
				(
					select
						row_number() over (partition by tmcp.tmcp_id, tpld.tpld_kode_labu, tsld.ref_skrin_tes_drh_rstd_kode order by tsld.tsld_tanggal desc) rn,
						tmcp.tmcp_id,
						tmcp.mst_pend_drh_mpd_no_kartu,
						mpd.mpd_nama_pendonor,
						mpd.mpd_alamat,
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
						case when (mpg_periksa.mpg_gelar_depan is not null and not mpg_periksa.mpg_gelar_depan = ' ' and not mpg_periksa.mpg_gelar_depan = '-') then mpg_periksa.mpg_gelar_depan || ' ' end ||
							initcap(mpg_periksa.mpg_nama) ||
							case when (mpg_periksa.mpg_gelar_belakang is not null and not mpg_periksa.mpg_gelar_belakang = ' ' and not mpg_periksa.mpg_gelar_belakang = '-') then ', ' || mpg_periksa.mpg_gelar_belakang else '' end as pegawai_periksa,
						case when (mpg_cek.mpg_gelar_depan is not null and not mpg_cek.mpg_gelar_depan = ' ' and not mpg_cek.mpg_gelar_depan = '-') then mpg_cek.mpg_gelar_depan || ' ' end ||
							initcap(mpg_cek.mpg_nama) ||
							case when (mpg_cek.mpg_gelar_belakang is not null and not mpg_cek.mpg_gelar_belakang = ' ' and not mpg_cek.mpg_gelar_belakang = '-') then ', ' || mpg_cek.mpg_gelar_belakang else '' end as pegawai_cek,
						rstd.rstd_nama,
						tsld.tsld_tanggal,
						tsld.tsld_nilai,
						tsld.tsld_hasil,
						coalesce(tsld.tsld_is_cekal, '0') tsld_is_cekal
					from trans_med_check_pendonor tmcp
					join mst_pendonor_darah mpd on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
						$clause_no_kartu
						$clause_nama_pendonor
						$clause_alamat_pendonor
					join trans_penerimaan_labu_darah tpld on tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id
						and tpld.tpld_status_penerimaan = '1'
						and tpld.tpld_is_batal = '0'
						$clause_no_kantong_isi_kosong
						$clause_wb
						$clause_tanggal_aftap
						$clause_no_barcode
						$clause_no_kantong
					$clause_join_tanggal_skrining
					$clause_join_is_reaktif
					join trans_skrining_labu_darah tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu
						$clause_metode
					join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
					left join mst_pegawai mpg_periksa on mpg_periksa.mpg_kode = tsld.mst_pegawai_mpg_kode_periksa
					left join mst_pegawai mpg_cek on mpg_cek.mpg_kode = tsld.mst_pegawai_mpg_kode_cek
					where tmcp.tmcp_isbatal = '0'
						and tmcp.tmcp_status_diterima = '1'
						$clause_diterima_aftap
						$clause_apheresis
						$clause_is_non_reaktif
				) tabel_skrining
				group by tabel_skrining.rn,
					tabel_skrining.tmcp_id,
					tabel_skrining.mst_pend_drh_mpd_no_kartu,
					tabel_skrining.mpd_nama_pendonor,
					tabel_skrining.mpd_alamat,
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
					tabel_skrining.pegawai_periksa,
					tabel_skrining.pegawai_cek
			) tabel_utama
			join ref_goldar rgd on rgd.rgd_kode = tabel_utama.ref_goldar_rgd_kode
			where tabel_utama.rn = 1
				$clause_cekal_imltd
				$clause_tanggal_skrining_utama
		");
		$result = array();
		$data = $query->result_array();
		foreach ($data as $key => $value) {
			$temp = $value;
			$temp['hbsag_skrining'] = $value['hbsag_skrining'] ? (float)$value['hbsag_skrining'] : '-';
			$temp['hcv_skrining'] = $value['hcv_skrining'] ? (float)$value['hcv_skrining'] : '-';
			$temp['hiv_skrining'] = $value['hiv_skrining'] ? (float)$value['hiv_skrining'] : '-';
			$temp['sifilis_skrining'] = $value['sifilis_skrining'] ? (float)$value['sifilis_skrining'] : '-';
			$temp['dhbv_skrining'] = $value['dhbv_skrining'] ? (float)$value['dhbv_skrining'] : '-';
			$temp['dhcv_skrining'] = $value['dhcv_skrining'] ? (float)$value['dhcv_skrining'] : '-';
			$temp['dhiv_skrining'] = $value['dhiv_skrining'] ? (float)$value['dhiv_skrining'] : '-';
			$temp['utrio_skrining'] = $value['utrio_skrining'] ? (float)$value['utrio_skrining'] : '-';
			$result[] = $temp;
		}
		return $result;
	}
}
