<?php
/*
 * Wendy
 * 06-05-2021
 */
class Laporan_penerimaan_kantong_darah_model extends MY_Model {

	public function __construct() {
		parent::__construct();
	}

	public function getPegawaiPenerima($params=array()){
		$string_msu_kode = MSU_KODE_UPTD;
		$query = $this->db->query("
			select
				mpg.mpg_kode as kode_pegawai,
				trim(concat(mpg.mpg_gelar_depan,' ',initcap(mpg.mpg_nama),' ',mpg.mpg_gelar_belakang)) as nama_pegawai
			from (
				select 
					row_number() over (partition by tup.mst_pegawai_mpg_kode order by tup.tup_tgl_skmulai desc) rn,
					tup.*							
				from trans_unit_pegawai tup
				where tup.mst_unit_msu_kode in $string_msu_kode
				and coalesce(tup.tup_tgl_skakhir,now()) >= now()
			) tup
			join mst_pegawai mpg on mpg.mpg_kode = tup.mst_pegawai_mpg_kode
			where mpg.mst_smf_msmf_kode is null
			order by mpg_nama asc
		");
		return $query;
	}

	public function getKantongTerima($params = array()){
		extract($params);
		$where = "";
		if(!empty($inputCariTglAwalPenerimaan) && !empty($inputCariTglAkhirPenerimaan) ){
			$tglAwal  = $inputCariTglAwalPenerimaan;
			$tglAkhir = $inputCariTglAkhirPenerimaan;
			$where .= " and ttldu.ttldu_tgl_dokumen_terima between to_date('{$tglAwal}','DD-MM-YYYY HH24:MI') AND TO_DATE('{$tglAkhir}','DD-MM-YYYY HH24:MI')";
		}
		if(!empty($inputCariKodePegawaiPenerima) ){
			$where .= " and ttldu.mst_pegawai_mpg_kode_terima = '" .$inputCariKodePegawaiPenerima. "'";
		}
		if(!empty($inputCariNoRegistrasiPenerimaan) ){
			$where .= " and ttldu.ttldu_no_dokumen_terima = '" .$inputCariNoRegistrasiPenerimaan. "'";
		}
		if(!empty($inputCariNoBarcodePenerimaan) ){
			$where .= " and dtkldu.dtkldu_kode_labu = '" . trim($inputCariNoBarcodePenerimaan) . "'";
		}

		$query = $this->db->query("
			select
			 	dtkldu.dtkldu_id as id_transaksi,
			 	dtkldu.dtkldu_kode_labu as no_barcode,
			 	dtkldu.dtkldu_kode_fisik as no_kantong,
			 	rgd.rgd_nama as golongan_darah,
			 	case
			 		when dtkldu.dtkldu_rhesus = '1' then 'Positif'
			 		when dtkldu.dtkldu_rhesus = '2' then 'Negatif'
			 		else ''
			 	end rhesus,
			 	rgd.rgd_nama || 
			 	case
			 		when dtkldu.dtkldu_rhesus = '1' then '+'
			 		when dtkldu.dtkldu_rhesus = '2' then '-'
			 		else ''
			 	end golongan_darah_rhesus,
			 	rjd.rjdrh_nama as jenis_komponen,
			 	rjku.rjku_nama as jenis_kantong,
			 	rvld.rvlb_nama as volume_darah,

			 	tkldu.tkldu_id as id_pengiriman,
			 	tkldu.tkldu_no_dokumen_kirim as no_reg_pengiriman,
			 	to_char(tkldu.tkldu_tgl_dokumen_kirim,'dd-mm-yyyy hh24:mi') as tgl_pengiriman,
			 	tkldu.mst_pegawai_mpg_kode_kirim as kode_pegawai_pengirim,
			 	trim(concat(mpg.mpg_gelar_depan,' ',trim(initcap(mpg.mpg_nama)),' ',mpg.mpg_gelar_belakang)) as nama_pegawai_pengirim,
			 	case
			 		when dtkldu.dtkldu_kondisi_kemasan = '1' then 'Baik'
			 		when dtkldu.dtkldu_kondisi_kemasan = '2' then 'Rusak'
			 		else ''
			 	end kondisi_kemasan_kirim,
			 	dtkldu.dtkldu_suhu_kemasan as suhu_kemasan_kirim,
			 	
			 	dtkldu.tr_trm_labu_drh_uptd_ttldu_id as id_penerimaan,
			 	ttldu.ttldu_no_dokumen_terima as no_reg_penerimaan,
			 	to_char(ttldu.ttldu_tgl_dokumen_terima,'dd-mm-yyyy hh24:mi') as tgl_penerimaan,
			 	to_char(ttldu.ttldu_tgl_dokumen_terima,'dd-mm-yyyy') as tgl_penerimaan_tgl,
			 	to_char(ttldu.ttldu_tgl_dokumen_terima,'hh24:mi') as tgl_penerimaan_jam,
			 	ttldu.mst_pegawai_mpg_kode_terima as kode_pegawai_penerima,
			 	trim(mpg2.mpg_gelar_depan||' '||trim(initcap(mpg2.mpg_nama))||' '||mpg2.mpg_gelar_belakang) as nama_pegawai_penerima,
			 	case
			 		when dtkldu.dtkldu_kondisi_kemasan_terima = '1' then 'Baik'
			 		when dtkldu.dtkldu_kondisi_kemasan_terima = '2' then 'Rusak'
			 		else ''
			 	end kondisi_kemasan_terima,
			 	dtkldu.dtkldu_suhu_kemasan_terima as suhu_kemasan_terima,
			 	case
			 		when coalesce(dtkldu.dtkldu_status_penerimaan,'1') = '1' then 0
			 		when coalesce(dtkldu.dtkldu_status_penerimaan,'1') = '2' then 1
			 		else 0
			 	end status_penerimaan,
			 	case
			 		when coalesce(dtkldu.dtkldu_status_penerimaan,'1') = '1' then 'Belum diterima'
			 		when coalesce(dtkldu.dtkldu_status_penerimaan,'1') = '2' then 'Sudah diterima'
			 		else ''
			 	end text_status_penerimaan

			from det_tr_kirim_labu_darah_uptd dtkldu
			inner join trans_kirim_labu_darah_uptd tkldu on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
				and coalesce(tkldu.tkldu_isbatal,'0') = '0'
			inner join trans_terima_labu_darah_uptd ttldu on ttldu.ttldu_id = dtkldu.tr_trm_labu_drh_uptd_ttldu_id
				and coalesce(ttldu.ttldu_isbatal,'0') = '0'
				and ttldu.ttldu_jenis_terima = '1'
			left join mst_pegawai mpg on mpg.mpg_kode = tkldu.mst_pegawai_mpg_kode_kirim
			left join mst_pegawai mpg2 on mpg2.mpg_kode = ttldu.mst_pegawai_mpg_kode_terima
			left join ref_lokasi_proses_uptd rlkpu on rlkpu.rlpu_kode = dtkldu.ref_lok_proses_uptd_rlpu_kode
			left join ref_jenis_darah rjd on rjd.rjdrh_kode = dtkldu.ref_jenis_darah_rjdrh_kode
			left join ref_jenis_kantong_uptd rjku on rjku.rjku_kode = dtkldu.ref_jns_kant_uptd_rjku_kode
			left join ref_goldar rgd on rgd.rgd_kode = dtkldu.ref_goldar_rgd_kode
			left join ref_volume_labu_darah rvld on rvld.rvlb_kode = dtkldu.ref_volume_labu_drh_rvlb_kd
			where coalesce(dtkldu.dtkldu_isbatal,'0') = '0'
			and coalesce(dtkldu.dtkldu_status_penerimaan,'1') = '2' 
			{$where}");
		return $query;
	}
}

/*
 * end of file laporan_penerimaan_labu_darah_model.php
 * location: /application/modules/uptd/models/
 */