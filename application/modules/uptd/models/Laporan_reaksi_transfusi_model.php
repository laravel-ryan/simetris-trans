<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_reaksi_transfusi_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}
	public function load_laporan($param) {
		$tanggal_awal = $param['input_tgl_awal'];
		$tanggal_akhir = $param['input_tgl_akhir'];
		$clause_tanggal = "between to_timestamp('$tanggal_awal 00:00:00', 'dd-mm-yyyy hh24:mi:ss') and to_timestamp('$tanggal_akhir 23:59:59.999999', 'dd-mm-yyyy hh24:mi:ss')";
		$query = $this->db->query("
			SELECT
				ttu.ttu_noreg \"noreg\",
				to_char(dttu.dttu_tgl_jam_diterima, 'dd-mm-yyyy hh24:mi') \"tgl_diterima\",
				to_char(dttu.dttu_tgl_jam_diterima, 'yyyy-mm-dd hh24:mi') \"tgl_diterima_sort\",
				to_char(ttu.ttu_jam_mulai_transfusi, 'dd-mm-yyyy hh24:mi') \"tgl_pemakaian\",
				to_char(ttu.ttu_jam_mulai_transfusi, 'yyyy-mm-dd hh24:mi') \"tgl_pemakaian_sort\",
				mpas.mpas_nama \"nama_pasien\",
				ttu.ttu_nomr \"no_rm\",
				rgd.rgd_nama || case when mpas.mpas_rhesus = '1' then '+' when mpas.mpas_rhesus = '2' then '-' end as \"goldar\",
				nvl(trr.nama_ruang, mui.mins_nama) \"ruang\",
				rrtd2.rrtd_nama \"reaksi2\",
				rrtd3.rrtd_nama \"reaksi3\",
				rrtd4.rrtd_nama \"reaksi4\",
				rjd.rjdrh_nama \"jenis_darah\",
				case when (mpg2.mpg_gelar_depan is not null and not mpg2.mpg_gelar_depan = ' ' and not mpg2.mpg_gelar_depan = '-') then mpg2.mpg_gelar_depan else '' end ||
					case when (mpg2.mpg_gelar_depan is not null and not mpg2.mpg_gelar_depan = ' ' and not mpg2.mpg_gelar_depan = '-') then ' ' else '' end ||
					initcap(mpg2.mpg_nama) ||
					case when (mpg2.mpg_gelar_belakang is not null and not mpg2.mpg_gelar_belakang = ' ' and not mpg2.mpg_gelar_belakang = '-') then ', ' || mpg2.mpg_gelar_belakang else '' end
					as \"pelapor2\",
				case when (mpg3.mpg_gelar_depan is not null and not mpg3.mpg_gelar_depan = ' ' and not mpg3.mpg_gelar_depan = '-') then mpg3.mpg_gelar_depan else '' end ||
					case when (mpg3.mpg_gelar_depan is not null and not mpg3.mpg_gelar_depan = ' ' and not mpg3.mpg_gelar_depan = '-') then ' ' else '' end ||
					initcap(mpg3.mpg_nama) ||
					case when (mpg3.mpg_gelar_belakang is not null and not mpg3.mpg_gelar_belakang = ' ' and not mpg3.mpg_gelar_belakang = '-') then ', ' || mpg3.mpg_gelar_belakang else '' end
					as \"pelapor3\",
				case when (mpg4.mpg_gelar_depan is not null and not mpg4.mpg_gelar_depan = ' ' and not mpg4.mpg_gelar_depan = '-') then mpg4.mpg_gelar_depan else '' end ||
					case when (mpg4.mpg_gelar_depan is not null and not mpg4.mpg_gelar_depan = ' ' and not mpg4.mpg_gelar_depan = '-') then ' ' else '' end ||
					initcap(mpg4.mpg_nama) ||
					case when (mpg4.mpg_gelar_belakang is not null and not mpg4.mpg_gelar_belakang = ' ' and not mpg4.mpg_gelar_belakang = '-') then ', ' || mpg4.mpg_gelar_belakang else '' end
					as \"pelapor4\",
				case when (mpg_dpjp.mpg_gelar_depan is not null and not mpg_dpjp.mpg_gelar_depan = ' ' and not mpg_dpjp.mpg_gelar_depan = '-') then mpg_dpjp.mpg_gelar_depan else '' end ||
					case when (mpg_dpjp.mpg_gelar_depan is not null and not mpg_dpjp.mpg_gelar_depan = ' ' and not mpg_dpjp.mpg_gelar_depan = '-') then ' ' else '' end ||
					initcap(mpg_dpjp.mpg_nama) ||
					case when (mpg_dpjp.mpg_gelar_belakang is not null and not mpg_dpjp.mpg_gelar_belakang = ' ' and not mpg_dpjp.mpg_gelar_belakang = '-') then ', ' || mpg_dpjp.mpg_gelar_belakang else '' end
					as \"dpjp\",
				dtld.dtlabudrh_no_kantong \"no_kantong\",
				dtld.dtlabudrh_kode_labu \"no_barcode\",
				case when dttu.dttu_is_label_sesuai = '1' then 'Sesuai' end \"is_identitas_sesuai\",
				dtugdu.dtugdu_kode_labu \"kode_labu_uji\",
				rgd_uji_goldar.rgd_nama || case when tugdu.tugdu_rhesus = '1' then '+' when tugdu.tugdu_rhesus = '2' then '-' end as \"goldar_uji_kantong\",
				dtugdu_sampel.dtugdu_id_sample \"kode_sampel\",
				rgd_uji_sampel.rgd_nama || case when tugdu_sampel.tugdu_rhesus = '1' then '+' when tugdu_sampel.tugdu_rhesus = '2' then '-' end as \"goldar_uji_sampel\",
				to_char(tcu.tcu_tgl_crossmatch, 'dd-mm-yyyy hh24:mi') \"tgl_uji\",
				to_char(tcu.tcu_tgl_crossmatch, 'yyyy-mm-dd hh24:mi') \"tgl_uji_sort\",
				tcu.tcu_noreg \"noreg_uji\",
				case when tucru.tucru_hasil = '1' then 'Compatible' when tucru.tucru_hasil = '2' then 'Incompatible' end as \"hasil_uji_serasi\"
			from trans_transfusi_uptd ttu
			join det_trans_transfusi_uptd dttu on dttu.trans_transfusi_uptd_ttu_id = ttu.ttu_id and dttu.dttu_is_batal = '0'
			join mst_pasien mpas on mpas.mpas_norm = ttu.ttu_nomr 
			left join ref_goldar rgd on rgd.rgd_kode = mpas.ref_goldar_rgd_kode
			left join trans_kunj_pasien tkpas on tkpas.tkpas_id = ttu.trans_kunj_pasien_tkpas_id
			left join mst_unit_instalasi mui on mui.mins_kode = tkpas.mst_unit_instalasi_mins_kode
			left join (
				select
					row_number() over (partition by sub_trr.trans_kunj_pasien_tkpas_id order by sub_trr.trrwt_tgl_masuk desc nulls last) rn,
					sub_trr.trans_kunj_pasien_tkpas_id tkpas_id,
					msr.msr_nama nama_ruang
				from trans_ruang_rawat sub_trr
				join trans_transfusi_uptd sub_ttu on sub_ttu.trans_kunj_pasien_tkpas_id = sub_trr.trans_kunj_pasien_tkpas_id
					and sub_ttu.ttu_jam_mulai_transfusi $clause_tanggal
				left join mst_ruang msr on msr.msr_kode = sub_trr.mst_ruang_msr_kode
				where sub_trr.trrwt_isbatal = '0'
			) trr on trr.tkpas_id = ttu.trans_kunj_pasien_tkpas_id and rn = 1

			left join ref_reaksi_transfusi_darah rrtd2 on rrtd2.rrtd_kode = ttu.ref_reak_transf_drh_rrtd_kode2
			left join ref_reaksi_transfusi_darah rrtd3 on rrtd3.rrtd_kode = ttu.ref_reak_transf_drh_rrtd_kode3
			left join ref_reaksi_transfusi_darah rrtd4 on rrtd4.rrtd_kode = ttu.ref_reak_transf_drh_rrtd_kode4
			left join det_trans_labu_darah dtld on dtld.dtlabudrh_id = dttu.det_tr_labu_drh_dtlabudrh_id
			left join trans_penerimaan_labu_darah tpld on tpld.tpld_kode_labu = dtld.dtlabudrh_kode_labu

			left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
			left join trans_mr_pj_dokter_ply tmpdp on tmpdp.trans_kunj_tkpas_id = ttu.trans_kunj_pasien_tkpas_id
			left join mst_pegawai mpg_dpjp on mpg_dpjp.mpg_kode = tmpdp.mst_peg_mpg_kode

			left join trans_mr_vital_sign tmvs2 on tmvs2.trans_transfusi_uptd_ttu_id = ttu.ttu_id and tmvs2.tmrvs_tahapan_transfusi = '2' and ttu.ttu_reaksi_transfusi_2 is not null
			left join mst_user mu2 on mu2.mu_userid = tmvs2.tmrvs_userinsert
			left join mst_pegawai mpg2 on mpg2.mpg_kode = mu2.mst_peg_mpg_kode

			left join trans_mr_vital_sign tmvs3 on tmvs3.trans_transfusi_uptd_ttu_id = ttu.ttu_id and tmvs3.tmrvs_tahapan_transfusi = '3' and ttu.ttu_reaksi_transfusi_3 is not null
			left join mst_user mu3 on mu3.mu_userid = tmvs3.tmrvs_userinsert
			left join mst_pegawai mpg3 on mpg3.mpg_kode = mu3.mst_peg_mpg_kode

			left join trans_mr_vital_sign tmvs4 on tmvs4.trans_transfusi_uptd_ttu_id = ttu.ttu_id and tmvs4.tmrvs_tahapan_transfusi = '4' and ttu.ttu_reaksi_transfusi_4 is not null
			left join mst_user mu4 on mu4.mu_userid = tmvs4.tmrvs_userinsert
			left join mst_pegawai mpg4 on mpg4.mpg_kode = mu4.mst_peg_mpg_kode

			left join det_trans_uji_gol_darah_uptd dtugdu on dtugdu.dtugdu_kode_labu = dtld.dtlabudrh_kode_labu
			left join trans_uji_golongan_darah_uptd tugdu on tugdu.tugdu_id = dtugdu.tr_uji_gol_darah_uptd_tugdu_id
			left join ref_goldar rgd_uji_goldar on rgd_uji_goldar.rgd_kode = tugdu.ref_goldar_rgd_kode
			left join trans_crossmatch_uptd tcu on tcu.tcu_id = tugdu.trans_crossmatch_uptd_tcu_id
			left join trans_uji_golongan_darah_uptd tugdu_sampel on tugdu_sampel.trans_crossmatch_uptd_tcu_id = tugdu.trans_crossmatch_uptd_tcu_id
			left join ref_goldar rgd_uji_sampel on rgd_uji_sampel.rgd_kode = tugdu_sampel.ref_goldar_rgd_kode
			left join det_trans_uji_gol_darah_uptd dtugdu_sampel on dtugdu_sampel.tr_uji_gol_darah_uptd_tugdu_id = tugdu_sampel.tugdu_id
			left join trans_uji_cocok_serasi_uptd tucru on tucru.trans_crossmatch_uptd_tcu_id = tugdu.trans_crossmatch_uptd_tcu_id
			left join (
				select
					row_number() over (partition by sub_dtucru.tr_uji_cocok_serasi_tucru_id, sub_dtucru.dtucru_kode_labu order by sub_dtucru.dtucru_id desc nulls last) rn,
					sub_dtucru.tr_uji_cocok_serasi_tucru_id tucru_id,
					sub_dtucru.dtucru_kode_labu kode_labu
				from det_tr_uji_cocok_serasi_uptd sub_dtucru
				join det_trans_labu_darah sub_dtld on sub_dtld.dtlabudrh_kode_labu = sub_dtucru.dtucru_kode_labu and sub_dtld.dtlabudrh_is_batal = '0'
				join det_trans_transfusi_uptd sub_dttu on sub_dttu.det_tr_labu_drh_dtlabudrh_id = sub_dtld.dtlabudrh_id
				join trans_transfusi_uptd sub_ttu on sub_ttu.ttu_id = sub_dttu.trans_transfusi_uptd_ttu_id
					and sub_ttu.ttu_jam_mulai_transfusi $clause_tanggal
			) dtucru on dtucru.tucru_id = tucru.tucru_id
			where ttu.ttu_jam_mulai_transfusi $clause_tanggal
				and (ttu.ref_reak_transf_drh_rrtd_kode2 is not null or ttu.ref_reak_transf_drh_rrtd_kode3 is not null or ttu.ref_reak_transf_drh_rrtd_kode4 is not null)
				and (dtugdu.dtugdu_id is null or dtugdu.dtugdu_jenis_baca = '3')
				and (tugdu.tugdu_id is null or tugdu.tugdu_isbatal = '0')
				and (tcu.tcu_id is null or (tcu.tcu_isbatal = '0' and ttu.ttu_nomr = tcu.tcu_nomr))
				and (tugdu_sampel.tugdu_id is null or tugdu_sampel.tugdu_isbatal = '0')
				and (dtugdu_sampel.dtugdu_id is null or (dtugdu_sampel.dtugdu_jenis_baca = '3' and dtugdu_sampel.dtugdu_kode_labu is null and dtugdu_sampel.dtugdu_id_sample is not null))
				and dtucru.kode_labu = dtld.dtlabudrh_kode_labu
				and dtucru.rn = 1
			order by dtugdu.dtugdu_kode_labu
		");
		$result = $query->result_array();
		return $result;
	}
}