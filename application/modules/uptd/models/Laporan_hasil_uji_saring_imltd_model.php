<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_hasil_uji_saring_imltd_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}
	public function db_get_ref_goldar() {
		$query = $this->db->query("
			select
				rgd.rgd_kode \"kode\",
				rgd.rgd_nama \"text\"
			from ref_goldar rgd
			where rgd_isaktif = '1'
		");
		$data = $query->result_array();
		return $data;
	}
	public function db_get_laporan($param) {
		$clause_tanggal_aftap = "";
		$clause_join_tanggal_skrining = "";
		$clause_tanggal_skrining_utama = "";
		$clause_goldar = "";
		$clause_rhesus = "";
		$clause_jenis_kelamin = "";
		$clause_jenis_donor = "";
		$clause_jenis_pendonor = "";
		$clause_no_barcode = "";
		$clause_no_kantong = "";
		$clause_is_apheresis = "";
		$clause_is_chlia = "";
		$clause_is_utrio = "";
		$clause_join_is_utrio = "";
		$clause_no_kartu = "";
		$clause_usia = "";
		$clause_join_is_reaktif = "";
		$clause_is_hbsag_reaktif = "";
		$clause_is_hcv_reaktif = "";
		$clause_is_hiv_reaktif = "";
		$clause_is_sifilis_reaktif = "";
		$clause_is_duplo_hbsag_reaktif = "";
		$clause_is_duplo_hcv_reaktif = "";
		$clause_is_duplo_hiv_reaktif = "";
		$clause_is_duplo_sifilis_reaktif = "";
		$clause_is_dhbv_reaktif = "";
		$clause_is_dhcv_reaktif = "";
		$clause_is_dhiv_reaktif = "";
		$clause_is_utrio_reaktif = "";
		$clause_join_basis_data_pendonor = "";
		$clause_is_cekal_imltd = "";
		$clause_is_penerimaan_aftap = "";
		$clause_is_wb = "";
		$clause_is_sampling_aphe = "";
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
		if (!empty($param['jenis_donor'])) {
			$jenis_donor = $param['jenis_donor'];
			if ($jenis_donor == '1') {
				$clause_jenis_donor = " and not tmcp.tmcp_jenis_donor = '2' ";
			} else if ($jenis_donor == '2') {
				$clause_jenis_donor = " and tmcp.tmcp_jenis_donor = '2' ";
			}
		}
		if (!empty($param['jenis_pendonor'])) {
			$jenis_pendonor = $param['jenis_pendonor'];
			if ($jenis_pendonor == '1') {
				$clause_jenis_pendonor = " and not (tabel_history_donor.tgl_pertama is not null and tabel_history_donor.tgl_pertama < tabel_utama.tmcp_tgl_med_check) ";
			} else if ($jenis_pendonor == '2') {
				$clause_jenis_pendonor = " and (tabel_history_donor.tgl_pertama is not null and tabel_history_donor.tgl_pertama < tabel_utama.tmcp_tgl_med_check) ";
			}
		}
		if (!empty($param['no_barcode'])) {
			$no_barcode = $param['no_barcode'];
			$clause_no_barcode = " and tpld.tpld_kode_labu = '$no_barcode' ";
		}
		if (!empty($param['no_kantong'])) {
			$no_kantong = $param['no_kantong'];
			$clause_no_kantong = " and tpld.tpld_kode_fisik = '$no_kantong' ";
		}
		if (!empty($param['is_apheresis'])) {
			$is_apheresis = $param['is_apheresis'];
			if ($is_apheresis == '1') {
				$clause_is_apheresis = " and tmcp.tmcp_status_apheresis = '1' ";
			} else if ($is_apheresis == '2') {
				$clause_is_apheresis = " and not tmcp.tmcp_status_apheresis = '1' ";
			}
		}
		if (!empty($param['is_chlia'])) {
			$is_chlia = $param['is_chlia'];
			if ($is_chlia == '1') {
				$clause_is_chlia = "
					and tabel_utama.hbsag_skrining is not null
					and tabel_utama.hcv_skrining is not null
					and tabel_utama.hiv_skrining is not null
					and tabel_utama.sifilis_skrining is not null
				";
			} else if ($is_chlia == '2') {
				$clause_is_chlia = "
					and (
						tabel_utama.hbsag_skrining is null
						or tabel_utama.hcv_skrining is null
						or tabel_utama.hiv_skrining is null
						or tabel_utama.sifilis_skrining is null
					)
				";
			}
		}
		if (!empty($param['is_utrio'])) {
			$is_utrio = $param['is_utrio'];
			if ($is_utrio == '1') {
				$clause_is_utrio = " and tabel_utama.utrio_skrining is not null ";
				$clause_join_is_utrio = "
					join (
						select distinct sub_tsld.tsld_kode_labu kode_labu
						from trans_skrining_labu_darah sub_tsld
						where sub_tsld.ref_skrin_tes_drh_rstd_kode = '05'
					) tsld_for_filter_is_utrio on tsld_for_filter_is_utrio.kode_labu = tpld.tpld_kode_labu
				";
			} else if ($is_utrio == '2') {
				$clause_is_utrio = " and tabel_utama.utrio_tanggal is null ";
				$clause_join_is_utrio = "";
			}
		}
		if (!empty($param['no_kartu'])) {
			$no_kartu = $param['no_kartu'];
			$clause_no_kartu = " and mpd.mpd_no_kartu = '$no_kartu' ";
		}
		if (!empty($param['usia_awal'])) {
			$usia_awal = (int)$param['usia_awal'];
			$clause_usia .= " and extract(year from age(tpld.tpld_tgl_penerimaan::date, mpd.mpd_tgl_lhr::date)) >= $usia_awal ";
		}
		if (!empty($param['usia_akhir'])) {
			$usia_akhir = (int)$param['usia_akhir'];
			$clause_usia .= " and extract(year from age(tpld.tpld_tgl_penerimaan::date, mpd.mpd_tgl_lhr::date)) <= $usia_akhir ";
		}
		$flag_reaktif = FALSE;
		if (!empty($param['is_hbsag_reaktif'])) {
			$is_hbsag_reaktif = $param['is_hbsag_reaktif'];
			if ($is_hbsag_reaktif == '1') {
				$flag_reaktif = TRUE;
				$clause_is_hbsag_reaktif = " and tabel_utama.hbsag_skrining >= 1 ";
			} else if ($is_hbsag_reaktif == '2') {
				$clause_is_hbsag_reaktif = " and coalesce(tabel_utama.hbsag_skrining, 0) < 1 ";
			}
		}
		if (!empty($param['is_hcv_reaktif'])) {
			$is_hcv_reaktif = $param['is_hcv_reaktif'];
			if ($is_hcv_reaktif == '1') {
				$flag_reaktif = TRUE;
				$clause_is_hcv_reaktif = " and tabel_utama.hcv_skrining >= 1 ";
			} else if ($is_hcv_reaktif == '2') {
				$clause_is_hcv_reaktif = " and coalesce(tabel_utama.hcv_skrining, 0) < 1 ";
			}
		}
		if (!empty($param['is_hiv_reaktif'])) {
			$is_hiv_reaktif = $param['is_hiv_reaktif'];
			if ($is_hiv_reaktif == '1') {
				$flag_reaktif = TRUE;
				$clause_is_hiv_reaktif = " and tabel_utama.hiv_skrining >= 1 ";
			} else if ($is_hiv_reaktif == '2') {
				$clause_is_hiv_reaktif = " and coalesce(tabel_utama.hiv_skrining, 0) < 1 ";
			}
		}
		if (!empty($param['is_sifilis_reaktif'])) {
			$is_sifilis_reaktif = $param['is_sifilis_reaktif'];
			if ($is_sifilis_reaktif == '1') {
				$flag_reaktif = TRUE;
				$clause_is_sifilis_reaktif = " and tabel_utama.sifilis_skrining >= 1 ";
			} else if ($is_sifilis_reaktif == '2') {
				$clause_is_sifilis_reaktif = " and coalesce(tabel_utama.sifilis_skrining, 0) < 1 ";
			}
		}
		if (!empty($param['is_duplo_hbsag_reaktif'])) {
			$is_duplo_hbsag_reaktif = $param['is_duplo_hbsag_reaktif'];
			if ($is_duplo_hbsag_reaktif == '1') {
				$flag_reaktif = TRUE;
				$clause_is_duplo_hbsag_reaktif = " and (tabel_utama.hbsag_selang1 >= 1 or tabel_utama.hbsag_selang2 >= 1) ";
			} else if ($is_duplo_hbsag_reaktif == '2') {
				$clause_is_duplo_hbsag_reaktif = " and (coalesce(tabel_utama.hbsag_selang1, 0) < 1 and coalesce(tabel_utama.hbsag_selang2, 0) < 1) ";
			}
		}
		if (!empty($param['is_duplo_hcv_reaktif'])) {
			$is_duplo_hcv_reaktif = $param['is_duplo_hcv_reaktif'];
			if ($is_duplo_hcv_reaktif == '1') {
				$flag_reaktif = TRUE;
				$clause_is_duplo_hcv_reaktif = " and (tabel_utama.hcv_selang1 >= 1 or tabel_utama.hcv_selang2 >= 1) ";
			} else if ($is_duplo_hcv_reaktif == '2') {
				$clause_is_duplo_hcv_reaktif = " and (coalesce(tabel_utama.hcv_selang1, 0) < 1 and coalesce(tabel_utama.hcv_selang2, 0) < 1) ";
			}
		}
		if (!empty($param['is_duplo_hiv_reaktif'])) {
			$is_duplo_hiv_reaktif = $param['is_duplo_hiv_reaktif'];
			if ($is_duplo_hiv_reaktif == '1') {
				$flag_reaktif = TRUE;
				$clause_is_duplo_hiv_reaktif = " and (tabel_utama.hiv_selang1 >= 1 or tabel_utama.hiv_selang2 >= 1) ";
			} else if ($is_duplo_hiv_reaktif == '2') {
				$clause_is_duplo_hiv_reaktif = " and (coalesce(tabel_utama.hiv_selang1, 0) < 1 and coalesce(tabel_utama.hiv_selang2, 0) < 1) ";
			}
		}
		if (!empty($param['is_duplo_sifilis_reaktif'])) {
			$is_duplo_sifilis_reaktif = $param['is_duplo_sifilis_reaktif'];
			if ($is_duplo_sifilis_reaktif == '1') {
				$flag_reaktif = TRUE;
				$clause_is_duplo_sifilis_reaktif = " and (tabel_utama.sifilis_selang1 >= 1 or tabel_utama.sifilis_selang2 >= 1) ";
			} else if ($is_duplo_sifilis_reaktif == '2') {
				$clause_is_duplo_sifilis_reaktif = " and (coalesce(tabel_utama.sifilis_selang1, 0) < 1 and coalesce(tabel_utama.sifilis_selang2, 0) < 1) ";
			}
		}
		if (!empty($param['is_dhbv_reaktif'])) {
			$is_dhbv_reaktif = $param['is_dhbv_reaktif'];
			if ($is_dhbv_reaktif == '1') {
				$flag_reaktif = TRUE;
				$clause_is_dhbv_reaktif = " and tabel_utama.dhbv_skrining >= 1 ";
			} else if ($is_dhbv_reaktif == '2') {
				$clause_is_dhbv_reaktif = " and coalesce(tabel_utama.dhbv_skrining, 0) < 1 ";
			}
		}
		if (!empty($param['is_dhcv_reaktif'])) {
			$is_dhcv_reaktif = $param['is_dhcv_reaktif'];
			if ($is_dhcv_reaktif == '1') {
				$flag_reaktif = TRUE;
				$clause_is_dhcv_reaktif = " and tabel_utama.dhcv_skrining >= 1 ";
			} else if ($is_dhcv_reaktif == '2') {
				$clause_is_dhcv_reaktif = " and coalesce(tabel_utama.dhcv_skrining, 0) < 1 ";
			}
		}
		if (!empty($param['is_dhiv_reaktif'])) {
			$is_dhiv_reaktif = $param['is_dhiv_reaktif'];
			if ($is_dhiv_reaktif == '1') {
				$flag_reaktif = TRUE;
				$clause_is_dhiv_reaktif = " and tabel_utama.dhiv_skrining >= 1 ";
			} else if ($is_dhiv_reaktif == '2') {
				$clause_is_dhiv_reaktif = " and coalesce(tabel_utama.dhiv_skrining, 0) < 1 ";
			}
		}
		if (!empty($param['is_utrio_reaktif'])) {
			$is_utrio_reaktif = $param['is_utrio_reaktif'];
			if ($is_utrio_reaktif == '1') {
				$flag_reaktif = TRUE;
				$clause_is_utrio_reaktif = " and tabel_utama.utrio_skrining >= 1 ";
			} else if ($is_utrio_reaktif == '2') {
				$clause_is_utrio_reaktif = " and coalesce(tabel_utama.utrio_skrining, 0) < 1 ";
			}
		}
		if ($flag_reaktif) {
			$clause_join_is_reaktif = "
				join (
					select distinct	sub_tsld.tsld_kode_labu kode_labu
					from trans_skrining_labu_darah sub_tsld
					where sub_tsld.tsld_nilai >= 1
						or sub_tsld.tsld_nilai1 >= 1
						or sub_tsld.tsld_nilai2 >= 1
				) tsld_for_filter_reaktif on tsld_for_filter_reaktif.kode_labu = tpld.tpld_kode_labu
			";
		}
		if (!empty($param['is_cekal_imltd'])) {
			if ($param['is_cekal_imltd'] == '1') {
				$clause_is_cekal_imltd = "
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
			} else if ($param['is_cekal_imltd'] == '2') {
				$clause_is_cekal_imltd = "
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
		}
		if (!empty($param['is_penerimaan_aftap'])) {
			if ($param['is_penerimaan_aftap'] == '1') {
				$clause_is_penerimaan_aftap = " and tmcp.tmcp_status_diterima_labu = '1' ";
			} else if ($param['is_penerimaan_aftap'] == '2') {
				$clause_is_penerimaan_aftap = " and not tmcp.tmcp_status_diterima_labu = '1' ";
			}
		}
		if (!empty($param['is_wb'])) {
			if ($param['is_wb'] == '1') {
				$clause_is_wb = " and tpld.ref_jenis_darah_rjdrh_kode = '0' ";
			} else if ($param['is_wb'] == '2') {
				$clause_is_wb = " and not tpld.ref_jenis_darah_rjdrh_kode = '0' ";
			}
		}
		if (!empty($param['is_sampling_aphe'])) {
			if ($param['is_sampling_aphe'] == '1') {
				$clause_is_sampling_aphe = " and tpld.tpld_kode_fisik is not null ";
			} else if ($param['is_sampling_aphe'] == '2') {
				$clause_is_sampling_aphe = " and tpld.tpld_kode_fisik is null ";
			}
		}
		if ($param['basis_data'] == 'pendonor') {
			$clause_join_basis_data_pendonor = "
				join (
					select
						row_number() over (partition by tbl_history_filtered.mst_pend_drh_mpd_no_kartu order by tbl_history_filtered.tmcp_tgl_med_check desc) rn,
						tbl_history_filtered.mst_pend_drh_mpd_no_kartu,
						tbl_history_filtered.tmcp_id,
						tbl_history_filtered.tmcp_tgl_med_check
					from
					(
						select
							tmcp.mst_pend_drh_mpd_no_kartu,
							tmcp.tmcp_id,
							max(tmcp.tmcp_tgl_med_check) tmcp_tgl_med_check
						from trans_med_check_pendonor tmcp
						join mst_pendonor_darah mpd on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
							$clause_jenis_kelamin
							$clause_no_kartu
						join trans_penerimaan_labu_darah tpld on tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id
							-- and tpld.ref_jenis_darah_rjdrh_kode in ('0', '6')
							and tpld.tpld_status_penerimaan = '1'
							and tpld.tpld_is_batal = '0'
							$clause_is_sampling_aphe
							$clause_is_wb
							$clause_tanggal_aftap
							$clause_no_barcode
							$clause_no_kantong
							$clause_usia
						$clause_join_tanggal_skrining
						$clause_join_is_utrio
						$clause_join_is_reaktif
						join trans_skrining_labu_darah tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu
						join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
						where tmcp.tmcp_isbatal = '0'
							and tmcp.tmcp_status_diterima = '1'
							$clause_is_penerimaan_aftap
							$clause_goldar
							$clause_rhesus
							$clause_jenis_donor
							$clause_is_apheresis
						group by tmcp.mst_pend_drh_mpd_no_kartu, tmcp.tmcp_id
					) tbl_history_filtered
				) tbl_history_filtered_rn on tbl_history_filtered_rn.tmcp_id = tmcp.tmcp_id
					and tbl_history_filtered_rn.rn = 1
			";
		}
		$query = $this->db->query("
			select
				row_number() over () \"row_number\",
				to_char(tabel_utama.tmcp_tgl_med_check, 'dd-mm-yyyy hh24:mi') \"tgl_reg\",
				to_char(tabel_utama.tpld_tgl_penerimaan, 'dd-mm-yyyy hh24:mi') \"tgl_aftap\",
				to_char(tabel_utama.tpld_tgl_penerimaan, 'yyyy-mm-dd hh24:mi') \"tgl_aftap_sort\",
				to_char(coalesce(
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
				), 'dd-mm-yyyy hh24:mi:ss') \"tgl_skrining\",
				to_char(coalesce(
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
				), 'yy-mm-dd hh24:mi:ss') \"tgl_skrining_sort\",
				tabel_utama.tpld_kode_labu \"no_barcode\",
				tabel_utama.tpld_kode_fisik \"no_kantong\",
				rgd.rgd_nama \"goldar\",
				case when tabel_utama.tmcp_rhesus = '1' then 'Positif'
					when tabel_utama.tmcp_rhesus = '2' then 'Negatif'
					end \"rhesus\",
				rgd.rgd_nama || case when tabel_utama.tmcp_rhesus = '1' then '+' when tabel_utama.tmcp_rhesus = '2' then '-' end \"goldar_rhesus\",
				tabel_utama.mst_pend_drh_mpd_no_kartu \"no_kartu\",
				initcap(tabel_utama.mpd_nama_pendonor) \"nama_pendonor\",
				tabel_utama.mpd_gender \"gender\",
				tabel_utama.usia \"usia\",
				case when tabel_utama.tmcp_jenis_donor = '2' then 'Pengganti'
					else 'Sukarela'
					end \"jenis_donor1\",
				case when tabel_history_donor.tgl_pertama is not null and tabel_history_donor.tgl_pertama < tabel_utama.tmcp_tgl_med_check then 'Ulang'
					else 'Baru'
					end \"jenis_donor2\",
				case when tabel_utama.tmcp_status_apheresis = '1' then 'Ya'
					else 'Tidak'
					end \"status_apheresis\",
				tabel_utama.hbsag_skrining \"hbsag_skrining\",
				tabel_utama.hcv_skrining \"hcv_skrining\",
				tabel_utama.hiv_skrining \"hiv_skrining\",
				tabel_utama.sifilis_skrining \"sifilis_skrining\",
				tabel_utama.hbsag_selang1 \"hbsag_selang1\",
				tabel_utama.hbsag_selang2 \"hbsag_selang2\",
				tabel_utama.hcv_selang1 \"hcv_selang1\",
				tabel_utama.hcv_selang2 \"hcv_selang2\",
				tabel_utama.hiv_selang1 \"hiv_selang1\",
				tabel_utama.hiv_selang2 \"hiv_selang2\",
				tabel_utama.sifilis_selang1 \"sifilis_selang1\",
				tabel_utama.sifilis_selang2 \"sifilis_selang2\",
				tabel_utama.dhbv_skrining \"dhbv_skrining\",
				tabel_utama.dhcv_skrining \"dhcv_skrining\",
				tabel_utama.dhiv_skrining \"dhiv_skrining\",
				tabel_utama.utrio_skrining \"utrio_skrining\",
				case when coalesce(tabel_utama.hbsag_is_cekal, '0') = '0'
					and coalesce(tabel_utama.dhbv_is_cekal, '0') = '0'
					and coalesce(tabel_utama.hcv_is_cekal, '0') = '0'
					and coalesce(tabel_utama.dhcv_is_cekal, '0') = '0'
					and coalesce(tabel_utama.hiv_is_cekal, '0') = '0'
					and coalesce(tabel_utama.dhiv_is_cekal, '0') = '0'
					and coalesce(tabel_utama.sifilis_is_cekal, '0') = '0'
					and coalesce(tabel_utama.utrio_is_cekal, '0') = '0' then '0'
					else '1'
					end \"is_cekal_imltd\"
			from
			(
				select
					tabel_skrining.rn,
					tabel_skrining.tmcp_id,
					tabel_skrining.mst_pend_drh_mpd_no_kartu,
					tabel_skrining.mpd_nama_pendonor,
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
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'HBsAg') as hbsag_is_cekal,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_skrining,
					max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_selang1,
					max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_selang2,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'dHBV') as dhbv_is_cekal,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_skrining,
					max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_selang1,
					max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_selang2,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'HCV') as hcv_is_cekal,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_skrining,
					max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_selang1,
					max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_selang2,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'dHCV') as dhcv_is_cekal,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_skrining,
					max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_selang1,
					max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_selang2,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'HIV') as hiv_is_cekal,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_skrining,
					max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_selang1,
					max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_selang2,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'dHIV') as dhiv_is_cekal,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_skrining,
					max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_selang1,
					max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_selang2,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'SIFILIS') as sifilis_is_cekal,
					max(tabel_skrining.tsld_tanggal) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_tanggal,
					max(tabel_skrining.tsld_nilai) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_skrining,
					max(tabel_skrining.tsld_nilai1) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_selang1,
					max(tabel_skrining.tsld_nilai2) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_selang2,
					max(tabel_skrining.tsld_is_cekal) filter (where tabel_skrining.rstd_nama = 'Ultrio Elite') as utrio_is_cekal
				from
				(
					select
						row_number() over (partition by tmcp.tmcp_id, tpld.tpld_kode_labu, tsld.ref_skrin_tes_drh_rstd_kode order by tsld.tsld_tanggal desc) rn,
						tmcp.tmcp_id,
						tmcp.mst_pend_drh_mpd_no_kartu,
						mpd.mpd_nama_pendonor,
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
						tsld.tsld_nilai2,
						coalesce(tsld.tsld_is_cekal, '0') tsld_is_cekal
					from trans_med_check_pendonor tmcp
					$clause_join_basis_data_pendonor
					join mst_pendonor_darah mpd on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
						$clause_jenis_kelamin
						$clause_no_kartu
					join trans_penerimaan_labu_darah tpld on tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id
						-- and tpld.ref_jenis_darah_rjdrh_kode in ('0', '6')
						and tpld.tpld_status_penerimaan = '1'
						and tpld.tpld_is_batal = '0'
						$clause_is_sampling_aphe
						$clause_is_wb
						$clause_tanggal_aftap
						$clause_no_barcode
						$clause_no_kantong
						$clause_usia
					$clause_join_tanggal_skrining
					$clause_join_is_utrio
					$clause_join_is_reaktif
					join trans_skrining_labu_darah tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu
					join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
					where tmcp.tmcp_isbatal = '0'
						and tmcp.tmcp_status_diterima = '1'
						$clause_is_penerimaan_aftap
						$clause_goldar
						$clause_rhesus
						$clause_jenis_donor
						$clause_is_apheresis
				) tabel_skrining
				group by tabel_skrining.rn,
					tabel_skrining.tmcp_id,
					tabel_skrining.mst_pend_drh_mpd_no_kartu,
					tabel_skrining.mpd_nama_pendonor,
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
			join ref_goldar rgd on rgd.rgd_kode = tabel_utama.ref_goldar_rgd_kode
			left join
			(
				select
					tmcp_history.mst_pend_drh_mpd_no_kartu,
					min(tmcp_history.tmcp_tgl_med_check) tgl_pertama
				from trans_med_check_pendonor tmcp
				join mst_pendonor_darah mpd on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
					$clause_jenis_kelamin
					$clause_no_kartu
				join trans_penerimaan_labu_darah tpld on tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id
					-- and tpld.ref_jenis_darah_rjdrh_kode in ('0', '6')
					and tpld.tpld_status_penerimaan = '1'
					and tpld.tpld_is_batal = '0'
					$clause_is_sampling_aphe
					$clause_is_wb
					$clause_tanggal_aftap
					$clause_no_barcode
					$clause_no_kantong
					$clause_usia
				$clause_join_tanggal_skrining
				$clause_join_is_utrio
				$clause_join_is_reaktif
				join trans_skrining_labu_darah tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu
				join trans_med_check_pendonor tmcp_history on tmcp_history.mst_pend_drh_mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
					and tmcp_history.tmcp_isbatal = '0'
					and tmcp_history.tmcp_status_diterima = '1'
					and tmcp_history.tmcp_status_diterima_labu = '1'
				where tmcp.tmcp_isbatal = '0'
					and tmcp.tmcp_status_diterima = '1'
					$clause_is_penerimaan_aftap
					$clause_goldar
					$clause_rhesus
					$clause_jenis_donor
					$clause_is_apheresis
				group by tmcp_history.mst_pend_drh_mpd_no_kartu
			) tabel_history_donor on tabel_history_donor.mst_pend_drh_mpd_no_kartu = tabel_utama.mst_pend_drh_mpd_no_kartu
			where tabel_utama.rn = 1
				$clause_jenis_pendonor
				$clause_is_chlia
				$clause_is_utrio
				$clause_is_hbsag_reaktif
				$clause_is_hcv_reaktif
				$clause_is_hiv_reaktif
				$clause_is_sifilis_reaktif
				$clause_is_duplo_hbsag_reaktif
				$clause_is_duplo_hcv_reaktif
				$clause_is_duplo_hiv_reaktif
				$clause_is_duplo_sifilis_reaktif
				$clause_is_dhbv_reaktif
				$clause_is_dhcv_reaktif
				$clause_is_dhiv_reaktif
				$clause_is_utrio_reaktif
				$clause_tanggal_skrining_utama
				$clause_is_cekal_imltd
		");
		$result = array();
		$data = $query->result_array();
		foreach ($data as $key => $value) {
			$result[] = array(
				'row_number' => $value['row_number'],
				'tgl_aftap' => $value['tgl_aftap'],
				'tgl_aftap_sort' => $value['tgl_aftap_sort'],
				'tgl_skrining' => $value['tgl_skrining'],
				'tgl_skrining_sort' => $value['tgl_skrining_sort'],
				'no_kartu' => $value['no_kartu'],
				'no_barcode' => $value['no_barcode'],
				'no_kantong' => $value['no_kantong'],
				'goldar_rhesus' => $value['goldar_rhesus'],
				'gender' => $value['gender'],
				'usia' => $value['usia'],
				'hbsag_skrining' => $value['hbsag_skrining'] ? (float)$value['hbsag_skrining'] : '-',
				'hcv_skrining' => $value['hcv_skrining'] ? (float)$value['hcv_skrining'] : '-',
				'hiv_skrining' => $value['hiv_skrining'] ? (float)$value['hiv_skrining'] : '-',
				'sifilis_skrining' => $value['sifilis_skrining'] ? (float)$value['sifilis_skrining'] : '-',
				'hbsag_selang1' => $value['hbsag_selang1'] ? (float)$value['hbsag_selang1'] : '-',
				'hbsag_selang2' => $value['hbsag_selang2'] ? (float)$value['hbsag_selang2'] : '-',
				'hcv_selang1' => $value['hcv_selang1'] ? (float)$value['hcv_selang1'] : '-',
				'hcv_selang2' => $value['hcv_selang2'] ? (float)$value['hcv_selang2'] : '-',
				'hiv_selang1' => $value['hiv_selang1'] ? (float)$value['hiv_selang1'] : '-',
				'hiv_selang2' => $value['hiv_selang2'] ? (float)$value['hiv_selang2'] : '-',
				'sifilis_selang1' => $value['sifilis_selang1'] ? (float)$value['sifilis_selang1'] : '-',
				'sifilis_selang2' => $value['sifilis_selang2'] ? (float)$value['sifilis_selang2'] : '-',
				'utrio_skrining' => $value['utrio_skrining'] ? (float)$value['utrio_skrining'] : '-',
				'dhbv_skrining' => $value['dhbv_skrining'] ? (float)$value['dhbv_skrining'] : '-',
				'dhcv_skrining' => $value['dhcv_skrining'] ? (float)$value['dhcv_skrining'] : '-',
				'dhiv_skrining' => $value['dhiv_skrining'] ? (float)$value['dhiv_skrining'] : '-'
			);
		}
		return $result;
	}
}