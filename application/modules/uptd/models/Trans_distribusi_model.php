<?php

/**
 * Model for Transaksi Distribusi Labu Darah
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 17-01-2017  Tri Adi          Initial
 */

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_distribusi_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		//$this->db = $this->load->database('uptd', true);
		//$this->load->model('pelayanan_penunjang/reg_penunjang_model');
	}

	/** Show DropDown Poliklini by Parent. */
	public function getPoliklinikByParent($unit) {
		$data = $this->db->query("
		    SELECT mins_kode, mins_nama
		    FROM mst_unit_instalasi
		    WHERE mins_parent = '{$unit}'
		    ORDER BY mins_nama
		");
		return $data;

//        AND MINS_ISAKTIF = 1
	}

	/** Show DropDown Poliklini by Level. */
	public function getPoliklinikByLvl($lvl) {
		$data = $this->db->query("
		    SELECT mins_kode, mins_nama
		    FROM mst_unit_instalasi
		    WHERE mins_level = '?'
		    ORDER BY mins_nama
		", [$lvl]);
		return $data;

//            AND MINS_ISAKTIF = 1
	}

	/** Show DropDown Kamar By Ruang. */
	public function getKamarByRuang($ruang = '') {
		$where = '';
		if (!empty($ruang)) {
			$where = "and mkr.mst_ruang_msr_kode = '". $ruang. "'";
		}
		$data = $this->db->query("select distinct 
				mkr.mkrwt_kode 
				,mkr.mkrwt_nama 
			from mst_kamar_rawat mkr 
			where mkr.mkrwt_isaktif = '1'
			$where
			order by mkr.mkrwt_nama");
		return $data;
	}    

	/** Cari data transaksi WO labu darah */
	public function getDataTransWo( $post )
	{
		$kodeJenisPelayanan = $post['inputCariPelayanan'];
		if (!empty($post['inputCariTglRegAwal']) || !empty($post['inputCariTglRegAkhir'])) {
			if (empty($post['inputCariTglRegAwal'])) {
				$where[] = " tkp.tkpas_tgl_reg = TO_TIMESTAMP('" . $post['inputCariTglRegAkhir'] . " 00:00','DD-MM-YYYY HH24:MI')";
			} else if (empty($post['inputCariTglRegAkhir'])) {
				$where[] = " tkp.tkpas_tgl_reg = TO_TIMESTAMP('" . $post['inputCariTglRegAwal'] . " 00:00','DD-MM-YYYY HH24:MI')";
			} else {
				$where[] = " tkp.tkpas_tgl_reg BETWEEN TO_TIMESTAMP('" . $post['inputCariTglRegAwal'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_TIMESTAMP('" . $post['inputCariTglRegAkhir'] . " 23:59','DD-MM-YYYY HH24:MI')";
			}

			$clause_sub[] = " tkp.tkpas_tgl_reg BETWEEN TO_TIMESTAMP('" . $post['inputCariTglRegAwal'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_TIMESTAMP('" . $post['inputCariTglRegAkhir'] . " 23:59','DD-MM-YYYY HH24:MI')";
		}
		if (!empty($post['inputCariNoRm'])) {
			$where[] = " tld.tlabudrh_nomr = '" . formatRealNumber($post['inputCariNoRm']) . "'";
			$clause_sub[] = " tld.tlabudrh_nomr = '" . formatRealNumber($post['inputCariNoRm']) . "'";
		}
		if (!empty($post['inputCariNoReg'])) {
			$where[] = " tld.tlabudrh_noreg = '" . formatRealNumber($post['inputCariNoReg']) . "'";
			$clause_sub[] = " tld.tlabudrh_noreg = '" . formatRealNumber($post['inputCariNoReg']) . "'";
		}
		if (!empty($post['inputCariNama'])) {
			$where[] = " lower(mp.mpas_nama) = '" . str_replace("'", "", strtolower($post['inputCariNama'])) . "'";
			$clause_sub[] = " lower(mpas.mpas_nama) = '" . str_replace("'", "", strtolower($post['inputCariNama'])) . "'";
		}
		if (!empty($post['inputCariPelayanan'])) {
			$where[] = " tkp.ref_jenis_pelayanan_rjply_kode = '" . $post['inputCariPelayanan'] . "'";
			$clause_sub[] = " tkp.ref_jenis_pelayanan_rjply_kode = '" . $post['inputCariPelayanan'] . "'";
		}
		if (!empty($post['inputCariInstalasi'])) {
			$where[] = " muip.mins_kode = '" . $post['inputCariInstalasi'] . "'";
		}
		if (!empty($post['inputCariPoli'])) {
			$where[] = " tkp.mst_unit_instalasi_mins_kode = '" . $post['inputCariPoli'] . "'";
			$clause_sub[] = " tkp.mst_unit_instalasi_mins_kode = '" . $post['inputCariPoli'] . "'";
		}
		if (!empty($post['inputCariKamar'])) {
			$where[] = " mk.mkrwt_kode = '" . $post['inputCariKamar'] . "'";
			$clause_sub[] = " mk.mkrwt_kode = '" . $post['inputCariKamar'] . "'";
		}

		if (!empty($post['inputNoWo'])) {
			$where[] = " tld.tlabudrh_no_wo = '" . intval($post['inputNoWo']) . "'";
		}

		if (!empty($post['inputNoBarcode'])) {
			$clause_sub[] = " dtuc.dtucru_kode_labu = '" . intval($post['inputNoBarcode']) . "'";
		}

		$criteria = "";
		$criteria_sub = "";
		if( isset($where) ){
			$criteria = "WHERE " . implode(" AND ", $where);
		}

		if( isset($clause_sub) ){
			$criteria_sub = " AND " . implode(" AND ", $clause_sub);
		}

		$query = $this->db->query("select 
			tld.tlabudrh_no_wo as \"NOMOR_WO\"
			,(select min(tlabudrh_id) from trans_labu_darah where trans_kunj_pasien_tkpas_id = tld.trans_kunj_pasien_tkpas_id and tlabudrh_no_wo = tld.tlabudrh_no_wo) as \"ID_WO\"
			,tld.tlabudrh_noreg as \"NOREG\"
			,ref_jenis_pelayanan_rjply_kode as \"JENIS_PELAYANAN\"
			,tskp.ref_status_kunj_kode_byr as \"STATUS_BAYAR\"
			,trk.tregkel_id as \"TREGKEL_ID\"
			,tshr.tshrwt_id as \"TSHRWT_ID\"
			,tld.trans_kunj_pasien_tkpas_id as \"TKPAS_ID\"
			,tld.trans_ruang_rawat_trrwt_id as \"TRRWT_ID\"
			,tld.tlabudrh_nomr as \"NORM\"
			,tld.tlabudrh_no as \"NO_PERMINTAAN\"
			,initcap(mp.mpas_nama) as \"NAMA\"
			,tkp.ref_kelas_rkls_kode as \"KODE_KELAS\"
			,to_char(tld.tlabudrh_tgl_req,'dd-mm-yyyy') as \"TGL_WO\"
			,to_char(tld.tlabudrh_tgl_req,'hh24:mi') as \"JAM_WO\"
			,to_char(mp.mpas_tgl_lhr,'dd-mm-yyyy') as \"TGL_LAHIR\"
			,AGE(now(), mp.mpas_tgl_lhr) as \"UMUR\"
			,mp.mpas_alamat as \"ALAMAT\"
			,to_char(tkp.tkpas_tgl_reg,'dd-mm-yyyy hh24:mi:ss') as \"TGL_REG\"
			,coalesce(tld.ref_goldar_rgd_kode_konf,tld.ref_goldar_rgd_kode) as \"GOLDAR\"
			,COALESCE(tld.tlabudrh_rhesus_konf,tld.tlabudrh_rhesus) as \"RHESUS\"
			,case when coalesce(tld.tlabudrh_rhesus_konf,tld.tlabudrh_rhesus) = '1' then '(+)' when coalesce(tld.tlabudrh_rhesus_konf,tld.tlabudrh_rhesus) = '2' then '(-)' end as \"RHESUS\"
			,coalesce(tld.mst_pegawai_mpg_kode,'') as \"DOKTER\"
			,tld.id_labu_darah
			,coalesce(mp.mpas_status_wni,'0') as \"IS_WNA\"
			,coalesce(tdld.tdld_id,'0') as \"ID_DISTRIBUSI\"
			,coalesce(tdld.dtlabudrh_is_batal,'0') as \"IS_BATAL\"
			,'search_wo' as \"PUTFROM\"
			,case
				when coalesce(tdld.dtlabudrh_is_batal,'0') = '1' then 'batal'
				when coalesce(tdld.tdld_id,'0') != '0' and coalesce(tdld.dtlabudrh_is_batal,'0') != '1' then 'new'
				else 'distribusi'
			end \"STATUS_WO\"
			,rgd.rgd_nama as \"NAMA_GOLDAR\"
		from (
			select 
				tld.tlabudrh_no_wo
				,tld.tlabudrh_nomr
				,tld.tlabudrh_noreg
				,tld.trans_kunj_pasien_tkpas_id
				,tld.trans_ruang_rawat_trrwt_id
				,string_agg(tld.tlabudrh_id::text, ',' order by tld.tlabudrh_id asc) as id_labu_darah
				,tld.tlabudrh_tgl_req
				,tld.tlabudrh_no
				,tld.ref_goldar_rgd_kode
				,tld.tlabudrh_rhesus
				,tld.mst_pegawai_mpg_kode
				,tld.mst_unit_instalasi_mins_kode
				,tld.ref_goldar_rgd_kode_konf
				,tld.tlabudrh_rhesus_konf
				,string_agg(dtuc.dtucru_kode_labu, '|' order by tld.tlabudrh_no_wo ) as no_barcode
			from trans_labu_darah tld
			left join trans_kunj_pasien tkp on tkp.tkpas_id = tld.trans_kunj_pasien_tkpas_id
			left join trans_distribusi_labu_darah tdld on tdld.tdld_no_wo = tld.tlabudrh_no_wo and coalesce(tdld.tdld_is_batal,'0') =' 1'
			left join trans_ruang_rawat trr on trr.trrwt_id = tld.trans_ruang_rawat_trrwt_id
			left join mst_pasien mpas on mpas.mpas_norm = tkp.tkpas_nomr
			left join mst_kamar_rawat mkr on mkr.mkrwt_kode = trr.mst_kmr_rwt_mkrwt_kode
			left join trans_sample_pasien_labu_darah tsp on tsp.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id and coalesce(tsp.tspld_isbatal,'0') = '0'
			left join trans_crossmatch_uptd tcu on tcu.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id
				and tcu.tr_smpl_pas_labu_drh_tspld_id = tsp.tspld_id and coalesce(tcu.tcu_isbatal,'0') = '0'
			left join trans_uji_cocok_serasi_uptd tuc on tuc.trans_crossmatch_uptd_tcu_id = tcu.tcu_id and coalesce(tuc.tucru_isbatal,'0') = '0'
			left join det_tr_uji_cocok_serasi_uptd dtuc on dtuc.tr_uji_cocok_serasi_tucru_id = tuc.tucru_id
				and dtuc.dtucru_kode_labu is not null
			left join trans_penerimaan_labu_darah tpl on tpl.tpld_kode_labu = dtuc.dtucru_kode_labu 
			where COALESCE(tld.tlabudrh_isbatal,'0') = '0'
				and tld.tlabudrh_status_verif != '3'
				and tld.tlabudrh_no_wo is not null
				{$criteria_sub}
			group by tld.tlabudrh_no_wo
				,tld.tlabudrh_nomr
				,tld.trans_kunj_pasien_tkpas_id
				,tld.trans_ruang_rawat_trrwt_id
				,tld.tlabudrh_noreg
				,tld.tlabudrh_tgl_req
				,tld.tlabudrh_no
				,tld.ref_goldar_rgd_kode
				,tld.tlabudrh_rhesus
				,tld.mst_pegawai_mpg_kode
				,tld.mst_unit_instalasi_mins_kode
				,tld.ref_goldar_rgd_kode_konf
				,tld.tlabudrh_rhesus_konf
		) tld 
		join mst_pasien mp on tld.tlabudrh_nomr = mp.mpas_norm
		join trans_kunj_pasien tkp on tkp.tkpas_id = tld.trans_kunj_pasien_tkpas_id
		left join ref_goldar rgd on rgd.rgd_kode = tld.ref_goldar_rgd_kode
		left join (
			select 
				max(tdld_id) as tdld_id,
				a.dtlabudrh_is_retur,
				a.dtlabudrh_is_batal,
				b.tdld_is_reaksi,
				b.tdld_no_wo
			from det_trans_labu_darah a
			left join trans_distribusi_labu_darah b on b.tdld_id = a.tr_dist_labu_drh_tdld_id
			where (b.tdld_id is null or coalesce(b.tdld_is_batal,'0') = '1')
			group by 
				a.dtlabudrh_is_retur,
				a.dtlabudrh_is_batal,
				b.tdld_is_reaksi,
				b.tdld_no_wo
		) tdld on tdld.tdld_no_wo = tld.tlabudrh_no_wo
		left join trans_status_kunj_pasien tskp on tskp.tskpas_noreg = tld.tlabudrh_noreg
		left join trans_registrasi_keluar trk on trk.tregkel_noreg = tld.tlabudrh_noreg
		left join trans_stop_hari_rawat tshr on tshr.tshrwt_noreg = tld.tlabudrh_noreg
		{$criteria_sub}
		order by tld.tlabudrh_tgl_req desc");

		return $query;
	}

	public function getDataTransWo_2( $post )
	{
		$kodeJenisPelayanan = $post['inputCariPelayanan'];
		if (!empty($post['inputCariTglRegAwal']) || !empty($post['inputCariTglRegAkhir'])) {
			if (empty($post['inputCariTglRegAwal'])) {
				$where[] = " tkp.tkpas_tgl_reg = TO_TIMESTAMP('" . $post['inputCariTglRegAkhir'] . " 00:00','DD-MM-YYYY HH24:MI')";
			} else if (empty($post['inputCariTglRegAkhir'])) {
				$where[] = " tkp.tkpas_tgl_reg = TO_TIMESTAMP('" . $post['inputCariTglRegAwal'] . " 00:00','DD-MM-YYYY HH24:MI')";
			} else {
				$where[] = " tkp.tkpas_tgl_reg BETWEEN TO_TIMESTAMP('" . $post['inputCariTglRegAwal'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_TIMESTAMP('" . $post['inputCariTglRegAkhir'] . " 23:59','DD-MM-YYYY HH24:MI')";
			}

			$clause_sub[] = " tkp.tkpas_tgl_reg BETWEEN TO_TIMESTAMP('" . $post['inputCariTglRegAwal'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_TIMESTAMP('" . $post['inputCariTglRegAkhir'] . " 23:59','DD-MM-YYYY HH24:MI')";
		}
		if (!empty($post['inputCariNoRm'])) {
			$where[] = " tld.tlabudrh_nomr = '" . formatRealNumber($post['inputCariNoRm']) . "'";
			$clause_sub[] = " tld.tlabudrh_nomr = '" . formatRealNumber($post['inputCariNoRm']) . "'";
		}
		if (!empty($post['inputCariNoReg'])) {
			$where[] = " tld.tlabudrh_noreg = '" . formatRealNumber($post['inputCariNoReg']) . "'";
			$clause_sub[] = " tld.tlabudrh_noreg = '" . formatRealNumber($post['inputCariNoReg']) . "'";
		}
		if (!empty($post['inputCariNama'])) {
			$where[] = " lower(mp.mpas_nama) = '" . str_replace("'", "", strtolower($post['inputCariNama'])) . "'";
			$clause_sub[] = " lower(mpas.mpas_nama) = '" . str_replace("'", "", strtolower($post['inputCariNama'])) . "'";
		}
		if (!empty($post['inputCariPelayanan'])) {
			$where[] = " tkp.ref_jenis_pelayanan_rjply_kode = '" . $post['inputCariPelayanan'] . "'";
			$clause_sub[] = " tkp.ref_jenis_pelayanan_rjply_kode = '" . $post['inputCariPelayanan'] . "'";
		}
		if (!empty($post['inputCariInstalasi'])) {
			$where[] = " muip.mins_kode = '" . $post['inputCariInstalasi'] . "'";
		}
		if (!empty($post['inputCariPoli'])) {
			$where[] = " tkp.mst_unit_instalasi_mins_kode = '" . $post['inputCariPoli'] . "'";
			$clause_sub[] = " tkp.mst_unit_instalasi_mins_kode = '" . $post['inputCariPoli'] . "'";
		}
		if (!empty($post['inputCariKamar'])) {
			$where[] = " mk.mkrwt_kode = '" . $post['inputCariKamar'] . "'";
			$clause_sub[] = " mk.mkrwt_kode = '" . $post['inputCariKamar'] . "'";
		}

		if (!empty($post['inputNoWo'])) {
			$where[] = " tld.tlabudrh_no_wo = '" . intval($post['inputNoWo']) . "'";
		}

		if (!empty($post['inputNoBarcode'])) {
			$clause_sub[] = " dtuc.dtucru_kode_labu = '" . intval($post['inputNoBarcode']) . "'";
		}

		$criteria = "";
		$criteria_sub = "";
		if( isset($where) ){
			$criteria = "WHERE " . implode(" AND ", $where);
		}

		if( isset($clause_sub) ){
			$criteria_sub = " AND " . implode(" AND ", $clause_sub);
		}

		$query = $this->db->query("select 
			tld.tlabudrh_no_wo as \"NOMOR_WO\"
			,(select min(tlabudrh_id) from trans_labu_darah where trans_kunj_pasien_tkpas_id = tld.trans_kunj_pasien_tkpas_id and tlabudrh_no_wo = tld.tlabudrh_no_wo) as \"ID_WO\"
			,tld.tlabudrh_noreg as \"NOREG\"
			,ref_jenis_pelayanan_rjply_kode as \"JENIS_PELAYANAN\"
			,tskp.ref_status_kunj_kode_byr as \"STATUS_BAYAR\"
			,trk.tregkel_id as \"TREGKEL_ID\"
			,tshr.tshrwt_id as \"TSHRWT_ID\"
			,tld.trans_kunj_pasien_tkpas_id as \"TKPAS_ID\"
			,tld.trans_ruang_rawat_trrwt_id as \"TRRWT_ID\"
			,tld.tlabudrh_nomr as \"NORM\"
			,tld.tlabudrh_no as \"NO_PERMINTAAN\"
			,initcap(mp.mpas_nama) as \"NAMA\"
			,muip.mins_nama as \"INST\"
			,case when tkp.ref_jenis_pelayanan_rjply_kode = '02' then mr.msr_kode  else mui.mins_kode end as \"RUANG_KODE\"
			--,decode(tkp.ref_jenis_pelayanan_rjply_kode,'02',mr.mst_unit_inst_mins_kd_ref,mui.mins_kode) as \"RUANG_KODE\"
			--,decode(tkp.ref_jenis_pelayanan_rjply_kode,'02',mr.msr_nama,mui.mins_nama) as \"RUANG\"
			,case when tkp.ref_jenis_pelayanan_rjply_kode = '02' then mr.msr_nama else mui.mins_nama end as \"RUANG\"
			,coalesce(mk.mkrwt_nama,'-') as \"KAMAR\"
			,coalesce(rki.rkls_nama,rk.rkls_nama) as \"KELAS\"
			,tkp.ref_kelas_rkls_kode as \"KODE_KELAS\"
			,to_char(tld.tlabudrh_tgl_req,'dd-mm-yyyy') as \"TGL_WO\"
			,to_char(tld.tlabudrh_tgl_req,'hh24:mi') as \"JAM_WO\"
			,to_char(mp.mpas_tgl_lhr,'dd-mm-yyyy') as \"TGL_LAHIR\"
			,AGE(now(), mp.mpas_tgl_lhr) as \"UMUR\"
			,mp.mpas_alamat as \"ALAMAT\"
			,to_char(tkp.tkpas_tgl_reg,'dd-mm-yyyy hh24:mi:ss') as \"TGL_REG\"
			,coalesce(tld.ref_goldar_rgd_kode_konf,tld.ref_goldar_rgd_kode) as \"GOLDAR\"
			--,COALESCE(tld.tlabudrh_rhesus_konf,tld.tlabudrh_rhesus) as \"RHESUS\"
			,case when coalesce(tld.tlabudrh_rhesus_konf,tld.tlabudrh_rhesus) = '1' then '(+)' when coalesce(tld.tlabudrh_rhesus_konf,tld.tlabudrh_rhesus) = '2' then '(-)' end as \"RHESUS\"
			,coalesce(tld.mst_pegawai_mpg_kode,'') as \"DOKTER\"
			,tld.id_labu_darah
			,coalesce(mp.mpas_status_wni,'0') as \"IS_WNA\"
			,coalesce(tdld.tdld_id,'0') as \"ID_DISTRIBUSI\"
			,coalesce(tdld.dtlabudrh_is_batal,'0') as \"IS_BATAL\"
			,'search_wo' as \"PUTFROM\"
			,case
				when coalesce(tdld.dtlabudrh_is_batal,'0') = '1' then 'batal'
				when coalesce(tdld.tdld_id,'0') != '0' and coalesce(tdld.dtlabudrh_is_batal,'0') != '1' then 'new'
				else 'distribusi'
			end \"STATUS_WO\"
			,rgd.rgd_nama as \"NAMA_GOLDAR\"
		from (
			select 
				tld.tlabudrh_no_wo
				,tld.tlabudrh_nomr
				,tld.tlabudrh_noreg
				,tld.trans_kunj_pasien_tkpas_id
				,tld.trans_ruang_rawat_trrwt_id
				,string_agg(tld.tlabudrh_id::text, ',' order by tld.tlabudrh_id asc) as id_labu_darah
				,tld.tlabudrh_tgl_req
				,tld.tlabudrh_no
				,tld.ref_goldar_rgd_kode
				,tld.tlabudrh_rhesus
				,tld.mst_pegawai_mpg_kode
				,tld.mst_unit_instalasi_mins_kode
				,tld.ref_goldar_rgd_kode_konf
				,tld.tlabudrh_rhesus_konf
				,string_agg(dtuc.dtucru_kode_labu, '|' order by tld.tlabudrh_no_wo ) as no_barcode
			from trans_labu_darah tld
			left join trans_kunj_pasien tkp on tkp.tkpas_id = tld.trans_kunj_pasien_tkpas_id
			left join trans_distribusi_labu_darah tdld on tdld.tdld_no_wo = tld.tlabudrh_no_wo and coalesce(tdld.tdld_is_batal,'0') =' 1'
			left join trans_ruang_rawat trr on trr.trrwt_id = tld.trans_ruang_rawat_trrwt_id
			left join mst_pasien mpas on mpas.mpas_norm = tkp.tkpas_nomr
			left join mst_kamar_rawat mkr on mkr.mkrwt_kode = trr.mst_kmr_rwt_mkrwt_kode
			left join trans_sample_pasien_labu_darah tsp on tsp.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id and coalesce(tsp.tspld_isbatal,'0') = '0'
			left join trans_crossmatch_uptd tcu on tcu.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id
				and tcu.tr_smpl_pas_labu_drh_tspld_id = tsp.tspld_id and coalesce(tcu.tcu_isbatal,'0') = '0'
			left join trans_uji_cocok_serasi_uptd tuc on tuc.trans_crossmatch_uptd_tcu_id = tcu.tcu_id and coalesce(tuc.tucru_isbatal,'0') = '0'
			left join det_tr_uji_cocok_serasi_uptd dtuc on dtuc.tr_uji_cocok_serasi_tucru_id = tuc.tucru_id
				and dtuc.dtucru_kode_labu is not null
			left join trans_penerimaan_labu_darah tpl on tpl.tpld_kode_labu = dtuc.dtucru_kode_labu 
			where COALESCE(tld.tlabudrh_isbatal,'0') = '0'
				and tld.tlabudrh_status_verif != '3'
				and tld.tlabudrh_no_wo is not null
				{$criteria_sub}
			group by tld.tlabudrh_no_wo
				,tld.tlabudrh_nomr
				,tld.trans_kunj_pasien_tkpas_id
				,tld.trans_ruang_rawat_trrwt_id
				,tld.tlabudrh_noreg
				,tld.tlabudrh_tgl_req
				,tld.tlabudrh_no
				,tld.ref_goldar_rgd_kode
				,tld.tlabudrh_rhesus
				,tld.mst_pegawai_mpg_kode
				,tld.mst_unit_instalasi_mins_kode
				,tld.ref_goldar_rgd_kode_konf
				,tld.tlabudrh_rhesus_konf
		) tld 
		join mst_pasien mp on tld.tlabudrh_nomr = mp.mpas_norm
		join trans_kunj_pasien tkp on tkp.tkpas_id = tld.trans_kunj_pasien_tkpas_id
		join ref_kelas rk on rk.rkls_kode = tkp.ref_kelas_rkls_kode
		join mst_unit_instalasi mui on mui.mins_kode = tkp.mst_unit_instalasi_mins_kode
		join mst_unit_instalasi muip on muip.mins_kode = mui.mins_parent
		left join trans_ruang_rawat trr on trr.trrwt_id = tld.trans_ruang_rawat_trrwt_id
		left join mst_ruang mr on mr.msr_kode = trr.mst_ruang_msr_kode
		left join mst_kamar_rawat mk on mk.mkrwt_kode = trr.mst_kmr_rwt_mkrwt_kode
		left join ref_kelas rki on rki.rkls_kode = trr.ref_kelas_rkls_kode
		left join ref_goldar rgd on rgd.rgd_kode = tld.ref_goldar_rgd_kode
		left join (
			select 
				max(tdld_id) as tdld_id,
				a.dtlabudrh_is_retur,
				a.dtlabudrh_is_batal,
				b.tdld_is_reaksi,
				b.tdld_no_wo
			from det_trans_labu_darah a
			left join trans_distribusi_labu_darah b on b.tdld_id = a.tr_dist_labu_drh_tdld_id
			where (b.tdld_id is null or coalesce(b.tdld_is_batal,'0') = '1')
			group by 
				a.dtlabudrh_is_retur,
				a.dtlabudrh_is_batal,
				b.tdld_is_reaksi,
				b.tdld_no_wo
		) tdld on tdld.tdld_no_wo = tld.tlabudrh_no_wo
		left join trans_status_kunj_pasien tskp on tskp.tskpas_noreg = tld.tlabudrh_noreg
		left join trans_registrasi_keluar trk on trk.tregkel_noreg = tld.tlabudrh_noreg
		left join trans_stop_hari_rawat tshr on tshr.tshrwt_noreg = tld.tlabudrh_noreg
		{$criteria_sub}
		order by tld.tlabudrh_tgl_req desc");

	
		return $query;
	}

	
	/** Cari data distribusi */
	public function getDataDistribusi($post) 
	{

		$noWo = $post['no_wo'];
		$query = $this->db->query("select distinct 
					case
					when id_comp is not null then '1'
					when id_incomp is not null then '2'
					else '0'
					end as hasil
					,case
					when a.id_comp is not null then 'compatible'
					when a.id_incomp is not null then 'incompatible'
					else 'in process'
					end as stat_cross
					,case
						when b.tdld_id is not null then 
							case
								when coalesce(b.dtlabudrh_is_retur ,'0') = '1' then 'retur'
								when coalesce(b.tdld_is_batal,'0') = '1' then 'batal distribusi'
								else 'sudah distribusi'
							end
						when coalesce(b.dtlabudrh_is_retur ,'0') = '1' then 'retur'
						when coalesce(b.tdld_is_batal,'0') = '1' then 'batal distribusi'
						else 'belum'
					end stat_dist
					,a.batal_labu
					,a.stat_verif
					,a.id_wo
					,a.id_sample
					,a.no_labu as barcode
					,a.no_kantong
					,a.no_labu
					,case
						when b.tdld_id is not null then '1'
						else '0'
					end is_distribusi
					,coalesce(b.dtlabudrh_is_retur,'0') as is_retur
					,to_char(b.dtlabudrh_tgl_retur,'dd-mm-yyyy') as tgl_retur
					,d.rjdrh_nama as jenis_darah
					,c.trans_ruang_rawat_trrwt_id as ruang_rawat_id
					,b.dtlabudrh_id as detail_id
					,a.ref_jenis_darah_rjdrh_kode as kode_jenis_darah
					,c.trans_kunj_pasien_tkpas_id as id_kunjungan
					,c.tlabudrh_noreg as noreg
					,e.mplabu_mpro_kode as kode_produk
					,c.mst_unit_instalasi_mins_kode as kode_instalasi
					,b.trans_ply_pasien_tppas_id as tppas_id
					,coalesce(b.tdld_is_batal::text,'0') as status_batal
					--,a.tcu_id as id_crosmatch
					,coalesce(b.tdld_id::text,'0') as id_distribusi
					--,a.tlabudrh_no_wo
					,c.tlabudrh_id
					,case
						when coalesce(b.tdld_id,'0') != '0' and coalesce(b.tdld_is_batal,'0') = '0' and b.dtlabudrh_is_retur = '0' then '1' -- distribusi
						when b.tdld_is_batal = '1' then '3' -- batal
						when b.dtlabudrh_is_retur = '1' then '2' -- retur
						else '0'
					end status_akhir
					,a.asal_darah
					,a.nama_goldar
					,case when a.rhesus = '1' then '(+)' when a.rhesus = '2' then '(-)' end as rhesus
			from 
			(
				select * from (
					select distinct
						tld.tlabudrh_id as id_wo
						,tld.tlabudrh_status_verif as stat_verif
						,tsp.tspld_id as id_sample
						,dtuc.dtucru_kode_labu as no_labu
						,tpl.tpld_kode_fisik as no_kantong
						,tld.tlabudrh_no_wo
						,tpl.ref_jenis_darah_rjdrh_kode
						,coalesce(dist.is_batal_labu,'0') as batal_labu
						,row_number() over (partition by dtuc.dtucru_kode_labu order by to_char(tcu.tcu_tgl_crossmatch,'yyyy-mm-dd hh24:mi:ss') desc) as urutan
						,dist.tdld_id
						,coalesce(dist.is_batal_distribusi,'0') as is_batal_distribusi
						,'crossmatch' as asal_darah
						,string_agg(tuc.tucru_id::text,'|' order by tuc.tucru_id) id_tug
						,string_agg((CASE WHEN tuc.tucru_hasil::text = '1' THEN tuc.tucru_id::text ELSE NULL END),'|' order by tuc.tucru_id) id_comp
						,string_agg((CASE WHEN tuc.tucru_hasil::text = '2' THEN tuc.tucru_id::text ELSE NULL END),'|' order by tuc.tucru_id) id_incomp
						,rgd.rgd_nama as nama_goldar
						,coalesce(tpl.tpld_rhesus, tmcp.tmcp_rhesus) as rhesus
					from trans_labu_darah tld
					join trans_sample_pasien_labu_darah tsp on tsp.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id and coalesce(tsp.tspld_isbatal,'0') = '0'
					join trans_crossmatch_uptd tcu on tcu.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id
						and tcu.tr_smpl_pas_labu_drh_tspld_id = tsp.tspld_id and coalesce(tcu.tcu_isbatal,'0') = '0'
					join trans_uji_cocok_serasi_uptd tuc on tuc.trans_crossmatch_uptd_tcu_id = tcu.tcu_id and coalesce(tuc.tucru_isbatal,'0') = '0'
					join det_tr_uji_cocok_serasi_uptd dtuc on dtuc.tr_uji_cocok_serasi_tucru_id = tuc.tucru_id
						and dtuc.dtucru_kode_labu is not null
					join trans_penerimaan_labu_darah tpl on tpl.tpld_kode_labu = dtuc.dtucru_kode_labu 
						and coalesce(tpl.tpld_is_batal,'0') = '0'
						and tpl.tpld_status_penerimaan = '1'
						and tpl.tr_pnrm_drh_lrs_tpdlrs_id is null
					inner join det_tr_kirim_labu_darah_uptd dtkldu on dtkldu.dtkldu_kode_labu = dtuc.dtucru_kode_labu
						and dtkldu.ref_lok_proses_uptd_rlpu_kode = '12'
					left join(
						select 
							dtdld.dtlabudrh_is_batal as is_batal_labu,
							dtdld.dtlabudrh_kode_labu,
							tdld.tdld_id,
							tdld.tdld_is_batal as is_batal_distribusi,
							row_number() over (partition by dtdld.dtlabudrh_kode_labu order by to_char(tdld.tdld_tgl_distribusi,'yyyy-mm-dd hh24:mi:ss') desc) as urutan
						from det_trans_labu_darah dtdld
						inner join trans_distribusi_labu_darah tdld on tdld.tdld_id = dtdld.tr_dist_labu_drh_tdld_id
						where tdld.tdld_no_wo = '{$noWo}' 
						and tdld.tdld_is_batal = '0'
					) dist on dist.dtlabudrh_kode_labu = dtuc.dtucru_kode_labu and dist.urutan = 1
					left join (
						select  row_number()
								over (partition by mst_pend_drh_mpd_no_kartu order by tmcp_tgl_med_check desc) as rn
								, sub_tmcp.*
						from trans_med_check_pendonor sub_tmcp
						where 	coalesce(sub_tmcp.tmcp_isbatal, '0') = '0'
										and coalesce(sub_tmcp.tmcp_status_diterima, '0') = '1'
										and coalesce(sub_tmcp.tmcp_status_diterima_labu, '0') = '1'
					) tmcp on tmcp.tmcp_id = tpl.trans_med_checkup_tmcp_id
					left join ref_goldar rgd on rgd.rgd_kode = coalesce(tpl.ref_goldar_rgd_kode, tmcp.ref_goldar_rgd_kode)
					where tld.tlabudrh_no_wo = '{$noWo}' and tld.tlabudrh_isbatal = '0' 
					group by tld.tlabudrh_id
							,tld.tlabudrh_status_verif
							,tsp.tspld_id
							,dtuc.dtucru_kode_labu
							,tpl.tpld_kode_fisik
							,tcu.tcu_id
							,tld.tlabudrh_no_wo
							,tpl.ref_jenis_darah_rjdrh_kode
							,to_char(tcu.tcu_tgl_crossmatch,'yyyy-mm-dd hh24:mi:ss')
							,dist.is_batal_labu
							,dist.tdld_id
							,dist.is_batal_distribusi
							,rgd.rgd_nama
							,coalesce(tpl.tpld_rhesus, tmcp.tmcp_rhesus)
					) tbl 
				where tbl.urutan = 1 and tbl.tdld_id is null
				
				union
				
				select * from (
					select distinct
						tld.tlabudrh_id as id_wo
						,tld.tlabudrh_status_verif as stat_verif
						,tsp.tspld_id as id_sample
						,dtuc.dtucru_kode_labu as no_labu
						,tpl.tpld_kode_fisik as no_kantong
						,tld.tlabudrh_no_wo
						,tpl.ref_jenis_darah_rjdrh_kode
						,coalesce(dist.is_batal_labu,'0') as batal_labu
						,row_number() over (partition by dtuc.dtucru_kode_labu order by to_char(tcu.tcu_tgl_crossmatch,'yyyy-mm-dd hh24:mi:ss') desc) as urutan
						,dist.tdld_id
						,coalesce(dist.is_batal_distribusi,'0') as is_batal_distribusi
						,'dropping' as asal_darah
						,string_agg(tuc.tucru_id::text,'|' order by tuc.tucru_id) id_tug
						,string_agg((CASE WHEN tuc.tucru_hasil::text = '1' THEN tuc.tucru_id::text ELSE NULL END),'|' order by tuc.tucru_id) id_comp
						,string_agg((CASE WHEN tuc.tucru_hasil::text = '2' THEN tuc.tucru_id::text ELSE NULL END),'|' order by tuc.tucru_id) id_incomp
						,rgd.rgd_nama as nama_goldar
						,coalesce(tpl.tpld_rhesus, tmcp.tmcp_rhesus) as rhesus
					from trans_labu_darah tld
					join trans_sample_pasien_labu_darah tsp on tsp.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id and coalesce(tsp.tspld_isbatal,'0') = '0'
					join trans_crossmatch_uptd tcu on tcu.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id
						and tcu.tr_smpl_pas_labu_drh_tspld_id = tsp.tspld_id and coalesce(tcu.tcu_isbatal,'0') = '0'
					join trans_uji_cocok_serasi_uptd tuc on tuc.trans_crossmatch_uptd_tcu_id = tcu.tcu_id and coalesce(tuc.tucru_isbatal,'0') = '0'
					join det_tr_uji_cocok_serasi_uptd dtuc on dtuc.tr_uji_cocok_serasi_tucru_id = tuc.tucru_id
						and dtuc.dtucru_kode_labu is not null
					join trans_penerimaan_labu_darah tpl on tpl.tpld_kode_labu = dtuc.dtucru_kode_labu 
						and coalesce(tpl.tpld_is_batal,'0') = '0'
						and tpl.tpld_status_penerimaan = '2'
						and tpl.tr_pnrm_drh_lrs_tpdlrs_id is not null
					-- inner join det_tr_kirim_labu_darah_uptd dtkldu on dtkldu.dtkldu_kode_labu = dtuc.dtucru_kode_labu and dtkldu.ref_lok_proses_uptd_rlpu_kode = '12'
					left join(
						select 
							dtdld.dtlabudrh_is_batal as is_batal_labu,
							dtdld.dtlabudrh_kode_labu,
							tdld.tdld_id,
							tdld.tdld_is_batal as is_batal_distribusi,
							row_number() over (partition by dtdld.dtlabudrh_kode_labu order by to_char(tdld.tdld_tgl_distribusi,'yyyy-mm-dd hh24:mi:ss') desc) as urutan
						from det_trans_labu_darah dtdld
						inner join trans_distribusi_labu_darah tdld on tdld.tdld_id = dtdld.tr_dist_labu_drh_tdld_id
						where tdld.tdld_no_wo = '{$noWo}' 
						and tdld.tdld_is_batal = '0'
					) as dist on dist.dtlabudrh_kode_labu = dtuc.dtucru_kode_labu and dist.urutan = 1
					left join (
						select  
							row_number() over (partition by mst_pend_drh_mpd_no_kartu order by tmcp_tgl_med_check desc) as rn
							, sub_tmcp.*
						from trans_med_check_pendonor sub_tmcp
						where 	coalesce(sub_tmcp.tmcp_isbatal, '0') = '0'
										and coalesce(sub_tmcp.tmcp_status_diterima, '0') = '1'
										and coalesce(sub_tmcp.tmcp_status_diterima_labu, '0') = '1'
					) as tmcp on tmcp.tmcp_id = tpl.trans_med_checkup_tmcp_id
					left join ref_goldar rgd on rgd.rgd_kode = coalesce(tpl.ref_goldar_rgd_kode, tmcp.ref_goldar_rgd_kode)
					where tld.tlabudrh_no_wo = '{$noWo}' and tld.tlabudrh_isbatal = '0' 
					group by tld.tlabudrh_id
							,tld.tlabudrh_status_verif
							,tsp.tspld_id
							,dtuc.dtucru_kode_labu
							,tpl.tpld_kode_fisik
							,tcu.tcu_id
							,tld.tlabudrh_no_wo
							,tpl.ref_jenis_darah_rjdrh_kode
							,to_char(tcu.tcu_tgl_crossmatch,'yyyy-mm-dd hh24:mi:ss')
							,dist.is_batal_labu
							,dist.tdld_id
							,dist.is_batal_distribusi
							,rgd.rgd_nama
							,coalesce(tpl.tpld_rhesus, tmcp.tmcp_rhesus)
					) as tbl 
				where tbl.urutan = 1 and tbl.tdld_id is null
			)a
			left join (
				select 
					b.tdld_id,
					b.tdld_no_wo,
					a.dtlabudrh_kode_labu,
					a.trans_labu_darah_tlabudrh_id,
					a.dtlabudrh_id,
					a.dtlabudrh_is_batal,
					b.tdld_is_batal,
					b.tdld_is_reaksi,
					a.dtlabudrh_is_retur,
					a.dtlabudrh_tgl_retur,
					a.trans_ply_pasien_tppas_id
				from det_trans_labu_darah a
				left join trans_distribusi_labu_darah b on b.tdld_id = a.tr_dist_labu_drh_tdld_id
				where b.tdld_no_wo = '{$noWo}' 
				and b.tdld_id = ( select max(tdld_id) from trans_distribusi_labu_darah where tdld_no_wo = '{$noWo}' )
			) b on b.tdld_no_wo = a.tlabudrh_no_wo and b.dtlabudrh_kode_labu = a.no_labu
			left join trans_labu_darah c on c.tlabudrh_no_wo = a.tlabudrh_no_wo and c.ref_jenis_darah_rjdrh_kode = a.ref_jenis_darah_rjdrh_kode
			left join ref_jenis_darah d on d.rjdrh_kode = a.ref_jenis_darah_rjdrh_kode
			left join mst_produk_labu_darah e on e.ref_jenis_darah_rjdrh_kode = d.rjdrh_kode
			left join ref_goldar f on f.rgd_kode = c.ref_goldar_rgd_kode
			where a.urutan = 1 
			order by a.id_wo asc");
		return $query;
	}

	public function getHistoryDataDistribusi($noWo, $idDistribusi)
	{
		$query = $this->db->query("select
			tbl_a.kode_hasil as hasil
			,tbl_a.hasil as stat_cross
			,case
				when tbl_a.id_distribusi is not null and coalesce(tbl_a.is_retur::text,'0') = '0' and tbl_a.is_batal_distribusi = '0' then 'Sudah Distribusi'
				when tbl_a.id_distribusi is not null and coalesce(tbl_a.is_retur::text,'0') = '1' then 'Retur'
				when tbl_a.id_distribusi is not null and coalesce(tbl_a.is_batal_distribusi::text,'0') = '1' then 'Batal Distribusi'
				when tbl_a.id_distribusi is null then 'Belum'
				else 'Belum'
			end stat_dist
			,tbl_a.tdld_no as no_distribusi
			,tbl_a.stat_verif
			,tbl_a.id_wo
			,tbl_a.id_sample
			,tbl_a.id_distribusi
			,tbl_a.no_labu as barcode
			,tbl_a.dtlabudrh_no_kantong as no_kantong
			,tbl_a.no_labu
			,tbl_a.stat_verif
			,case
				when tbl_a.id_distribusi is not null and coalesce(tbl_a.is_retur,'0') = '0' and tbl_a.is_batal_distribusi = '0' then '1'
				else '0'
			end is_distribusi
			,coalesce(tbl_a.is_retur,'0') as is_retur
			,to_char(tbl_a.tgl_retur,'DD-MM-YYYY HH24:MI') as tgl_retur
			,tbl_a.jenis_darah
			,tbl_a.trans_ruang_rawat_trrwt_id as ruang_rawat_id
			,tbl_a.dtlabudrh_id as detail_id
			,tbl_a.ref_jenis_darah_rjdrh_kode as kode_jenis_darah
			,tbl_a.trans_kunj_pasien_tkpas_id as id_kunjungan
			,tbl_a.tlabudrh_noreg as noreg
			,tbl_a.mplabu_mpro_kode as kode_produk
			,tbl_a.mst_unit_instalasi_mins_kode as kode_instalasi
			,tbl_a.trans_ply_pasien_tppas_id as tppas_id
			,coalesce(tbl_a.tdld_is_batal,'0') as status_batal
			,tbl_a.tlabudrh_no_wo as no_wo
			,case
				when tbl_a.id_distribusi is not null and coalesce(tbl_a.is_retur,'0') = '0' and tbl_a.is_batal_distribusi = '0' then '1'
				when tbl_a.id_distribusi is not null and tbl_a.is_batal_distribusi = '1' then '2'
				when tbl_a.id_distribusi is not null and coalesce(tbl_a.is_retur,'0') = '1' then '3'
				when tbl_a.id_distribusi is null then '0'
				else '0'
			end status_akhir
			,tbl_a.tawld_tgl_rencana_ambil
			,tbl_a.pegawai_pengambil
			,tbl_a.nama_goldar
			,tbl_a.rhesus
		from(
			select distinct
				tld.tlabudrh_id as id_wo
				,tld.tlabudrh_status_verif as stat_verif
				,tsp.tspld_id as id_sample
				,dtuc.dtucru_kode_labu as no_labu
				,tpl.tpld_kode_fisik as no_kantong
				,tld.tlabudrh_no_wo as nomor_wo
				,tuc.tucru_hasil as kode_hasil
				,case
					when tuc.tucru_hasil = '1' then 'Compatible'
					when tuc.tucru_hasil = '2' then 'InCompatible'
					else 'In Process'
				end hasil
				,tdld.tdld_id as id_distribusi
				,dtld.dtlabudrh_is_retur as is_retur
				,coalesce(tdld.tdld_is_batal,'0') as is_batal_distribusi
				,dtld.dtlabudrh_tgl_retur as tgl_retur
				,rjd.rjdrh_nama as jenis_darah
				,tld.trans_ruang_rawat_trrwt_id
				,dtld.dtlabudrh_id
				,tpl.ref_jenis_darah_rjdrh_kode
				,tld.trans_kunj_pasien_tkpas_id
				,tld.tlabudrh_noreg
				,mpl.mplabu_mpro_kode
				,tld.mst_unit_instalasi_mins_kode
				,dtld.trans_ply_pasien_tppas_id
				,tdld.tdld_is_batal
				,tld.tlabudrh_no_wo
				,tdld.tdld_no
				,dtld.dtlabudrh_no_kantong
				,tawld.tawld_tgl_rencana_ambil
				,mpad.mpg_nama as pegawai_pengambil
				,rg.rgd_nama as nama_goldar
				,case when coalesce(tpl.tpld_rhesus, tmcp.tmcp_rhesus) = '1' then '(+)' when coalesce(tpl.tpld_rhesus, tmcp.tmcp_rhesus) = '2' then '(-)' end as rhesus
			from trans_labu_darah tld
			join trans_sample_pasien_labu_darah tsp on tsp.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id 
				and coalesce(tsp.tspld_isbatal,'0') = '0'
			join trans_crossmatch_uptd tcu on tcu.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id
				and tcu.tr_smpl_pas_labu_drh_tspld_id = tsp.tspld_id 
				and coalesce(tcu.tcu_isbatal,'0') = '0'
			join trans_uji_cocok_serasi_uptd tuc on tuc.trans_crossmatch_uptd_tcu_id = tcu.tcu_id 
				and coalesce(tuc.tucru_isbatal,'0') = '0'
			join det_tr_uji_cocok_serasi_uptd dtuc on dtuc.tr_uji_cocok_serasi_tucru_id = tuc.tucru_id
				and dtuc.dtucru_kode_labu is not null
			join trans_penerimaan_labu_darah tpl on tpl.tpld_kode_labu = dtuc.dtucru_kode_labu 
				and coalesce(tpl.tpld_is_batal,'0') = '0'
			left join det_trans_labu_darah dtld on dtld.dtlabudrh_kode_labu = dtuc.dtucru_kode_labu
			left join trans_distribusi_labu_darah tdld on tdld.tdld_id = dtld.tr_dist_labu_drh_tdld_id and coalesce(tdld.tdld_is_batal,'0') = '0'
			left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpl.ref_jenis_darah_rjdrh_kode
			left join mst_produk_labu_darah mpl on mpl.mplabu_mpro_kode = tld.ref_jenis_darah_rjdrh_kode
			left join trans_ambil_wo_labu_darah tawld on tawld.trans_labu_darah_tlabudrh_id = tld.tlabudrh_id
			left join mst_pegawai mpad on mpad.mpg_kode = tawld.mst_pegawai_mpg_kode_ambil
			left join (
					select  row_number()
							over (partition by mst_pend_drh_mpd_no_kartu order by tmcp_tgl_med_check desc) as rn
							, sub_tmcp.*
					from trans_med_check_pendonor sub_tmcp
					where 	coalesce(sub_tmcp.tmcp_isbatal, '0') = '0'
									and coalesce(sub_tmcp.tmcp_status_diterima, '0') = '1'
									and coalesce(sub_tmcp.tmcp_status_diterima_labu, '0') = '1'
			) tmcp on tmcp.tmcp_id = tpl.trans_med_checkup_tmcp_id
			left join ref_goldar rg on rg.rgd_kode = coalesce(tpl.ref_goldar_rgd_kode, tmcp.ref_goldar_rgd_kode)
			where tld.tlabudrh_no_wo = '{$noWo}'
			and tdld.tdld_id = '{$idDistribusi}'
		) tbl_a");
		return $query;
	}

	/*
		Simpan data distribusi
		Edited by Nanank
		02/05/2017
		Menyesuaikan fitur distribusi lebih dari satu kali atau distribusi lebih dari satu komponen
		- Insert ke Trans Distribusi
		- Insert ke Trans pelayanan untuk dapat tppas_id per komponen
		- insert ke det trans labu darah
	 */
	public function simpanDataDistribusi($data)
	{
		$response = array("status" => FALSE, "msg" => "Gagal simpan data distribusi");

		if( !empty( $data['formdata']['data_distribusi'] ) )
		{
			$userid 			= $this->session->userdata('userid');
			$idWo 				= $data['id_wo'];
			$noWo 				= $data['no_wo'];
			$pengambil 			= $data['distribusi']['pengambil'];
			$tglDist 			= $data['distribusi']['tgl_distribusi'];
			$jamDist 			= $data['distribusi']['jam_distribusi'];
			$jmlDist 			= count( $data['formdata']['data_distribusi'] );

			$dataDistribusi 	= $data['formdata']['data_distribusi'];
			$noRm 				= $data['data_pasien']['norm'];
			$isWna 				= $data['data_pasien']['is_wna'];
			$kdKelas 			= $data['data_pasien']['id_kelas_rawat'];
			$tglReg 			= $data['data_pasien']['tgl_registrasi'];
			$ruangRawatId 		= $data['data_pasien']['id_ruang_rawat'];
			$jmlMinta 			= $this->db->query("SELECT SUM(tlabudrh_jumlah_permintaan) AS jml_minta FROM trans_labu_darah WHERE TLABUDRH_NO_WO = '" .$noWo. "'")->row()->jml_minta;
			$updateKunjungan 	= $data['update_kunjungan'];

			if( empty($pengambil) )
			{
				$response = array(
					"status" => FALSE, 
					"msg" => "Proses distribusi tidak bisa disimpan. Silahkan isi nama Pengambil", 
					"id_distribusi" => "",
					"no_distribusi" => "",
					"no_wo" => "",
					"action" => 'save_distribusi'
				);
				return $response;
			}

			foreach($dataDistribusi as $row)
			{
				list($barcode,$idRuangRawat,$noKantong,$idJenisDarah,$idKunjungan,$noReg,$idProduk,$idUnit) = explode("|",$row);
				if( empty($idProduk) || $idProduk == 'null' )
				{
					$response = array(
						"status" => FALSE, 
						"msg" => "Proses distribusi tidak bisa disimpan. Terdapat kode produk labu yang kosong. Silahkan cek mapping produk labu darah", 
						"id_distribusi" => "",
						"no_distribusi" => "",
						"no_wo" => "",
						"action" => 'save_distribusi'
					);
					return $response;
					break;
				}
			}



			//Begin transaction
			$this->db->trans_begin();
			$idDistribusi = $this->ora_get_sequence('SC_TRANS_DIST_LABU_DARAH');
			$noDistribusi = $this->getFormatKodeDistribusi();

			# Insert Distribusi Darah
			$this->db->set('tdld_id', $idDistribusi); 
			$this->db->set('tdld_no', $noDistribusi); 
			//$this->db->set('trans_ruang_rawat_trrwt_id', $ruangRawatId); 
			$this->db->set('tdld_tgl_distribusi', 'NOW()',FALSE); 
			$this->db->set('tdld_pengambil', $pengambil); 
			$this->db->set('tdld_is_batal', '0');
			$this->db->set('tdld_is_reaksi', '0');
			$this->db->set('tdld_insertdate', 'NOW()', FALSE); 
			$this->db->set('tdld_userinsert', $userid); 
			$this->db->set('tdld_lastupdate', 'NOW()', FALSE); 
			$this->db->set('tdld_userupdate', $userid); 
			$this->db->set('tdld_no_wo', $noWo); 
			$this->db->insert('trans_distribusi_labu_darah');

			# Insert Ke Trans pelayanan			
			$sumKomponen = array();
			$dataDistribusiLabuDarah = array();
			foreach($dataDistribusi as $row)
			{
				list($barcode,$idRuangRawat,$noKantong,$idJenisDarah,$idKunjungan,$noReg,$idProduk,$idUnit) = explode("|",$row);
				$dataDistribusiLabuDarah[$idProduk][] = array(
					"noreg" 			=> $noReg,
					"id_ruang_rawat" 	=> $idRuangRawat,
					"id_kunjungan" 		=> $idKunjungan,
					"norm" 				=> $noRm,
					"id_unit" 			=> $idUnit,
					"id_pelayanan"		=> null,
					"no_kantong"		=> $noKantong,
					"id_jenis_darah"	=> $idJenisDarah,
					"id_produk"			=> $idProduk,
					"kode_labu"			=> $barcode
				);
			}

			# Insert ke Trans Pelayanan Pasien untuk mendapatkan Id Pelayanan
			# 28/01/2022 
			# Jika distribusi dilakukan pada kunjungan berikutnya, maka noreg yang dipakai adalh noreg kunjungan ketika dilakukan distribusi
			# noreg yg diinsert ke trans_pelayanan_pasien adalah noreg kunjungan ketika distribusi
			# secara default noreg yg diinsput adalah noreg permintaan

			$pelayananIds = array();
			foreach($dataDistribusiLabuDarah as $kodeProduk => $distribusi)
			{
				//$dataTarif		= $this->reg_penunjang_model->getTarifProduk($kodeProduk, $isWna, '0', $kdKelas, $tglReg);
				$countProduk 	= count($dataDistribusiLabuDarah[$kodeProduk]);
				//$totaltarif 	= ((int)$dataTarif*$countProduk);

				$totaltarif = 0;

				//$noreg = !empty($updateKunjungan['noreg_tujuan']) ? $updateKunjungan['noreg_tujuan'] : $distribusi[0]['noreg'];
				//$tkpas_id = !empty($updateKunjungan['tkpasid_tujuan']) ? $updateKunjungan['tkpasid_tujuan'] : $distribusi[0]['id_kunjungan'];

				$noreg = $distribusi[0]['noreg'];
				$tkpas_id = $distribusi[0]['id_kunjungan'];

				$idPly = $this->ora_get_sequence('sc_trans_ply_pasien');
				$this->db->set('tppas_id', $idPly, FALSE);
				$this->db->set('tppas_status_batal', '0');
				$this->db->set('tppas_nomr', $distribusi[0]['norm']);
				$this->db->set('tppas_noreg', $noreg);
				$this->db->set('mst_unit_instalasi_mins_kode', $distribusi[0]['id_unit']);
				$this->db->set('mst_produk_mpro_kode', $kodeProduk);
				$this->db->set('tppas_qty', $countProduk);
				$this->db->set('tppas_is_cito','0');
				$this->db->set('tppas_harga', $totaltarif, FALSE);
				$this->db->set('trans_ruang_rawat_trrwt_id', $distribusi[0]['id_ruang_rawat'], FALSE);
				$this->db->set('trans_kunj_pasien_tkpas_id', $distribusi[0]['id_kunjungan'], FALSE);
				$this->db->set('tppas_tgl_ply', "NOW()", FALSE);
				$this->db->set('tppas_userinsert', $userid, FALSE);
				$this->db->set('tppas_insertdate', "NOW()", FALSE);
				$this->db->insert('trans_pelayanan_pasien');
				
				foreach($distribusi as $det)
				{
					$pelayananIds[$kodeProduk] = array(
						"id_pelayanan" => $idPly, 
						"id_jenis_darah" => $det['id_jenis_darah']
					);
				}
			}

			# Update Trans Labu Darah
			foreach( $pelayananIds as $kodeProduk => $detailProduk )
			{
				$this->db->set('mst_produk_mpro_kode',$kodeProduk);
				$this->db->where('tlabudrh_no_wo', $noWo);
				$this->db->where('ref_jenis_darah_rjdrh_kode', $detailProduk['id_jenis_darah']);
				$this->db->update('trans_labu_darah');
			}

			# Insert ke Detail Trans Labu Darah
			foreach($dataDistribusiLabuDarah as $idProduk => $detail)
			{
				$idWo = $this->getIdLabuDarahByWo($noWo, $idProduk );
				$pelayananId = $pelayananIds[$idProduk]['id_pelayanan'];
				foreach($detail as $row)
				{
					$detailLabuDarahId = $this->ora_get_sequence('SC_DET_TRANS_LABU_DARAH');
					$this->db->set('dtlabudrh_id', $detailLabuDarahId);
					$this->db->set('dtlabudrh_no_kantong', $row['no_kantong']);
					$this->db->set('dtlabudrh_is_retur', '0');
					$this->db->set('trans_labu_darah_tlabudrh_id', $idWo[$idProduk], FALSE);
					$this->db->set('dtlabudrh_kode_labu', $row['kode_labu']); 
					$this->db->set('trans_ply_pasien_tppas_id', $pelayananId); 
					$this->db->set('tr_dist_labu_drh_tdld_id', $idDistribusi);
					$this->db->set('dtlabudrh_userupdate', $userid, FALSE);
					$this->db->set('dtlabudrh_lastupdate', "NOW()", FALSE);
					$this->db->insert('det_trans_labu_darah');
				}
			}

			# Update Trans penerimaan Labu Darah
			$qty = 0;
			foreach($dataDistribusiLabuDarah as $kdProd => $detaildata)
			{
				foreach($detaildata as $r)
				{
					$this->db->set('tpld_status_labu', STATUS_LABU_DIST);
					$this->db->set('tpld_status_lokasi_labu', LOKASI_LABU_DIST);
					$this->db->set('tpld_userupdate', $userid, FALSE);
					$this->db->set('tpld_lastupdate', "NOW()", FALSE);
					$this->db->where('tpld_kode_labu', $r['kode_labu']);
					$this->db->update('trans_penerimaan_labu_darah');

					if( $this->db->affected_rows() ){
						$this->insertHistMutasi($r['kode_labu']);
					}
					$qty++;
				}
			}

			if ($data['is_selesai_wo'] === 'true') //dianggap selesai
			{ 
				$this->db->set('tlabudrh_status_verif', STAT_VERIF_LABU_SELESAI);
				$this->db->set('tlabudrh_userupdate', $userid, FALSE);
				$this->db->set('tlabudrh_lastupdate', "NOW()", FALSE);
				$this->db->where('tlabudrh_id', $idWo);
				$this->db->update('trans_labu_darah');
			} 
			else if ($jmlDist > 0) 
			{
				if ($jmlMinta === $jmlDist) { //selesai
					$this->db->set('tlabudrh_status_verif', STAT_VERIF_LABU_SELESAI);
				}
				$this->db->set('tlabudrh_tgl_pakai', "TO_TIMESTAMP('$tglDist $jamDist','DD-MM-YYYY HH24:MI:SS')", FALSE);
				$this->db->set('tlabudrh_pengambil', $pengambil);
				$this->db->set('tlabudrh_userupdate', $userid, FALSE);
				$this->db->set('tlabudrh_lastupdate', "NOW()", FALSE);
				$this->db->where('tlabudrh_id', $noWo);
				$this->db->update('trans_labu_darah');
			}

			if( $this->db->trans_status() === TRUE )
			{
				$response = array(
					"status" => TRUE, 
					"msg" => "Berhasil simpan data distribusi", 
					"id_distribusi" => $idDistribusi,
					"no_distribusi" => $noDistribusi,
					"no_wo" => $noWo,
					"id_wo" => $idWo,
					"action" => 'save_distribusi',
					//"update_kunjungan" => $responseTagihan
				);
				$this->db->trans_commit();
			}else{
				$response = array(
					"status" => FALSE, 
					"msg" => "Gagal simpan data distribusi", 
					"id_distribusi" => "",
					"no_distribusi" => "",
					"no_wo" => $noWo,
					"id_wo" => $idWo,
					"action" => 'save_distribusi'
				);
				$this->db->trans_rollback();
			}
		}
		return $response;
	}

	public function getIdLabuDarahByWo( $noWo, $kodeProduk )
	{
		$return = array();
		$this->db->select('mst_produk_mpro_kode, tlabudrh_id');
		$this->db->where('mst_produk_mpro_kode', $kodeProduk);
		$this->db->where('tlabudrh_no_wo', $noWo);
		$query = $this->db->get('trans_labu_darah') -> result();
		foreach($query as $row){
			$return[$row->mst_produk_mpro_kode] = $row->tlabudrh_id;
		}
		return $return;
	}

	public function simpanDataRetur($data)
	{
		$status = false;
		$response = array("status" => FALSE, "msg" => "Gagal simpan data retur");
		if( !empty($data['formdata']['data_retur']) )
		{
			$isWna 		= $data['data_pasien']['is_wna'];
			$kdKelas 	= $data['data_pasien']['id_kelas_rawat'];
			$tglReg 	= $data['data_pasien']['tgl_registrasi'];
			$postRetur	= $data['formdata']['data_retur'];

			$arrRetur = array();
			foreach( $postRetur as $i => $dataretur )
			{
				list($detailId,$tppasId,$jenisDarahId,$noReg,$kdProduk,$kdLabu) = explode("|",$dataretur);
				$arrRetur[$tppasId][] = array(
					"id_detail" => $detailId, 
					"id_jenis_darah" => $jenisDarahId,
					"id_produk" => $kdProduk,
					"id_labu" => $kdLabu
				);
			}

			$this->db->trans_begin();
			foreach($arrRetur as $tppas_id => $rowretur)
			{
				$currentQty 	= $this->getQtyDataPelayananPasien( $tppas_id );
				$countRetur 	= count($arrRetur[$tppas_id]);

				$updatedRetur 	= ($currentQty-$countRetur);
				$kodeProduk 	= $rowretur[0]['id_produk'];
				$dataTarif 		= $this->reg_penunjang_model->getTarifProduk($kodeProduk, $isWna, '0', $kdKelas, $tglReg);
				$totaltarif 	= ($dataTarif * $updatedRetur);

				$this->db->set('tppas_qty',$updatedRetur);
				$this->db->set('tppas_harga',$totaltarif);
				$this->db->where('tppas_id', $tppas_id);
				$status = $this->db->update('trans_pelayanan_pasien');

				foreach($rowretur as $row)
				{
					# Update Detail Trans Labu Darah
					$this->db->set('dtlabudrh_is_retur','1');
					$this->db->set('dtlabudrh_tgl_retur','NOW()',FALSE);
					$this->db->set('dtlabudrh_userupdate', $this->session->userdata('userid'), FALSE);
					$this->db->set('dtlabudrh_lastupdate', "NOW()", FALSE);
					$this->db->where('dtlabudrh_id', $row['id_detail']);
					$status = $this->db->update('det_trans_labu_darah');

					# Update Trans Penerimaan Labu Darah
					$this->db->set('tpld_status_labu','1');
					$this->db->set('tpld_status_lokasi_labu','3');
					$this->db->set('tpld_lastupdate','NOW()', FALSE);
					$this->db->set('tpld_userupdate',$this->session->userdata('userid'));
					$this->db->where('tpld_kode_labu', $row['id_labu']);
					$this->db->update('trans_penerimaan_labu_darah');

					# Insert History Trans Mutasi Labu Darah
					$this->insertHistMutasi( $row['id_labu'], array('STAT_LOKASI' => 3) );
				}
			}

			if($status && $this->db->trans_status() === TRUE ){
				$this->db->trans_commit();
				$response = array(
					"status" => TRUE, 
					"msg" => "Berhasil simpan data retur", 
					"id_distribusi" => $data['distribusi']['id_distribusi'], 
					"no_distribusi" => $data['distribusi']['no_distribusi'],
					"action" => 'retur_distribusi'
				);
			}else{
				$this->db->trans_rollback();
				$response = array(
					"status" => FALSE, 
					"msg" => "Gagal simpan data retur", 
					"id_distribusi" => $data['distribusi']['id_distribusi'], 
					"no_distribusi" => $data['distribusi']['no_nistribusi'],
					"action" => 'retur_distribusi'
				);
			}
		}
		echo json_encode( $response );
		exit;
	}

	public function getQtyDataPelayananPasien( $tppasid )
	{
		$this->db->select('tppas_qty');
		$this->db->where('tppas_id',$tppasid);
		return $this->db->get('TRANS_PELAYANAN_PASIEN') -> row() -> TPPAS_QTY;
	}

	public function getDataTransLabuDarah( $idWo )
	{
		$query = $this->db->query("
				SELECT 
					TLD.TLABUDRH_NOMR 
					,TLD.TLABUDRH_NOREG
					,TLD.TRANS_KUNJ_PASIEN_TKPAS_ID
					,TLD.MST_UNIT_INSTALASI_MINS_KODE
					,TLD.TLABUDRH_JUMLAH_PERMINTAAN
					,COALESCE(TLD.TRANS_RUANG_RAWAT_TRRWT_ID,0) AS trans_ruang_rawat_trrwt_id
					,COALESCE(TLD.TLABUDRH_TPPAS_ID,0) AS tlabudrh_tppas_id
					,MPL.MPLABU_MPRO_KODE
					,MT.REF_KELAS_RLKS_KODE
					,MT.MT_TARIF
					,COALESCE(TPP.TPPAS_QTY,0) AS tppas_qty
				FROM TRANS_LABU_DARAH TLD
				JOIN MST_PRODUK_LABU_DARAH MPL ON MPL.REF_JENIS_DARAH_RJDRH_KODE = TLD.REF_JENIS_DARAH_RJDRH_KODE
				JOIN MST_TARIF MT ON MT.MST_PRODUK_MPRO_KODE = MPL.MPLABU_MPRO_KODE
					AND MT.MT_ISAKTIF = '1'
					AND MT.REF_KELAS_RLKS_KODE = '00'
					AND NOW() BETWEEN MT_TGL_AWAL AND MT_TGL_AKHIR
				LEFT JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_ID = TLD.TLABUDRH_TPPAS_ID
				WHERE TLD.TLABUDRH_ID = $idWo
			");
		return $query;
	}

	/** Simpan histori labu darah */
	public function insertHistMutasi($noLabu, $data = array()) {
		
		$datalabu = $this->getDataLabuDarah($noLabu);
		$row = $datalabu->row_array();

		$userId = $this->session->userdata('userid');
		$idTrans = $this->ora_get_sequence("sc_hist_trans_mutasi_labu");
		$lokasiLabu = ( !empty($data['stat_lokasi']) ) ? $data['stat_lokasi'] : $row['stat_lokasi'];

		$this->db->set('htmld_id', $idTrans);
		$this->db->set('tr_pen_labu_drh_tpld_id', $row['id_labu']);
		$this->db->set('htmld_kode_labu', $row['kode_labu']);
		$this->db->set('htmld_status_labu', $row['stat_labu']);
		$this->db->set('htmld_status_lokasi_labu', $lokasiLabu);
		$this->db->set('htmld_tgl_mutasi', 'NOW()', FALSE);
		$this->db->set('htmld_nomr', $row['norm']);
		$this->db->set('mst_ruang_rs_msrrs_kode', $row['kode_ruang']);
		$this->db->set('htmld_norak', $row['norak']);
		if($row['is_volume_lain'] == 1){
			$this->db->set('htmld_volume_lain', $row['ref_vol']);
		}else{
			$this->db->set('ref_volume_labu_drh_rvlb_kd', $row['ref_vol']);
		}
		$this->db->set('htmld_insertdate', 'NOW()', FALSE);
		$this->db->set('htmld_userinsert', $userId);
		$this->db->set('htmld_lastupdate', 'NOW()', FALSE);
		$this->db->set('htmld_userupdate', $userId);
		$insert = $this->db->insert('hist_trans_mutasi_labu_darah');

		return $insert;
	}

	/** Get Data detail labu darah */
	public function getDataLabuDarah($noLabu) {

		$sql = $this->db->query("
			select
				tpld.tpld_kode_labu as kode_labu
				,tpld.tpld_id as id_labu
				,tmcp.tmcp_norm as norm
				,tpld.mst_ruang_rs_msrrs_kode as kode_ruang
				,tpld.tpld_norak as norak
				,tpld.tpld_status_labu as stat_labu
				,tpld.tpld_status_lokasi_labu as stat_lokasi
				,case 
					when tpld.tpld_status_apheresis != '1' then tpld.ref_volume_labu_drh_rvlb_kd 
					else '' || tpld.tpld_volume_lain
				end ref_vol
				,case 
					when tpld.tpld_status_apheresis != '1' then 0 
					else 1
				end is_volume_lain
			from trans_penerimaan_labu_darah tpld
			left join trans_med_check_pendonor tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
			where tpld.tpld_kode_labu = '" . $noLabu . "'
		");

		return $sql;
	}

	public function simpanReaksiTransfusi( $post )
	{
		$response = array(
			"status" => FALSE, 
			"msg" => "Gagal simpan data", 
			"id_distribusi" => $post['distribusi']['id_distribusi'], 
			"no_distribusi" => $post['distribusi']['no_distribusi'],
			"action" => 'reaksi_transfusi'
		);
		$tglReaksi = $post['reaksi_transfusi']['tgl_reaksi']." ".$post['reaksi_transfusi']['jam_reaksi'];
		$this->db->set('tdld_is_reaksi','1');
		$this->db->set('ref_reak_transf_drh_rrtd_kode', $post['reaksi_transfusi']['alasan_reaksi']);
		$this->db->set('tdld_tgl_reaksi',"TO_TIMESTAMP('$tglReaksi','DD-MM-YYYY HH24:MI:SS')",FALSE);
		$this->db->set('tdld_user_input_reaksi',$this->session->userdata('userid'));
		$this->db->set('tdld_lastupdate', 'NOW()', FALSE); 
		$this->db->set('tdld_userupdate', $this->session->userdata('userid')); 
		$this->db->where('tdld_id', $post['distribusi']['id_distribusi']);
		$this->db->update('trans_distribusi_labu_darah');

		if($this->db->affected_rows() ){
			$response = array(
				"status" => TRUE, 
				"msg" => "Berhasil simpan data",
				"id_distribusi" => $post['distribusi']['id_distribusi'],
				"no_distribusi" => $post['distribusi']['no_distribusi'],
				"action" => 'reaksi_transfusi'
			);
		}
		return $response;
	}

	public function getFormatKodeDistribusi()
	{
		$query = $this->db->query("SELECT f_get_no_dist_labu_darah() AS kode_distribusi") -> row();
		return $query->kode_distribusi;
	}

	public function getAlasanReaksi()
	{
		$query = $this->db->query("SELECT 
		    rrtd_kode AS kode,
		    rrtd_nama AS nama
		FROM ref_reaksi_transfusi_darah
		WHERE COALESCE(rrtd_isaktif, '0') = '1';
		");
		return $query->result();
	}

	/* update 2021-12-24
	goldar rhesus:
	ambil TLD.REF_GOLDAR_RGD_KODE_KONF (UPTD),
	jika kosong ambil TUGDU.REF_GOLDAR_RGD_KODE (hasil crossmatch),
	jika kosong ambil TLD.REF_GOLDAR_RGD_KODE (Pelayanan) */
	public function getDataHasilDistribusi( $post )
	{
		$where = "";
		if (!empty($post['inputCariTglRegAwalDistribusi']) || !empty($post['inputCariTglRegAkhirDistribusi'])) {
			if (empty($post['inputCariTglRegAwalDistribusi'])) {
				$where .= " and tkp.tkpas_tgl_reg = TO_TIMESTAMP('" . $post['inputCariTglRegAkhirDistribusi'] . " 00:00','DD-MM-YYYY HH24:MI')";
			} else if (empty($post['inputCariTglRegAkhirDistribusi'])) {
				$where .= " and tkp.tkpas_tgl_reg = TO_TIMESTAMP('" . $post['inputCariTglRegAwalDistribusi'] . " 00:00','DD-MM-YYYY HH24:MI')";
			} else {
				$where .= " and tkp.tkpas_tgl_reg BETWEEN TO_TIMESTAMP('" . $post['inputCariTglRegAwalDistribusi'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_TIMESTAMP('" . $post['inputCariTglRegAkhirDistribusi'] . " 23:59','DD-MM-YYYY HH24:MI')";
			}
		}

		if (!empty($post['inputCariTglDistAwal']) || !empty($post['inputCariTglDistAkhir'])) {
			if (empty($post['inputCariTglDistAwal'])) {
				$where .= " and tdld.tdld_tgl_distribusi = TO_TIMESTAMP('" . $post['inputCariTglDistAkhir'] . " 00:00','DD-MM-YYYY HH24:MI')";
			} else if (empty($post['inputCariTglDistAkhir'])) {
				$where .= " and tdld.tdld_tgl_distribusi = TO_TIMESTAMP('" . $post['inputCariTglDistAwal'] . " 00:00','DD-MM-YYYY HH24:MI')";
			} else {
				$where .= " and tdld.tdld_tgl_distribusi BETWEEN TO_TIMESTAMP('" . $post['inputCariTglDistAwal'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_TIMESTAMP('" . $post['inputCariTglDistAkhir'] . " 23:59','DD-MM-YYYY HH24:MI')";
			}
		}

		if (!empty($post['inputCariNoRmDistribusi'])) {
			$where .= " and tld.tlabudrh_nomr = '" . formatRealNumber($post['inputCariNoRmDistribusi']) . "'";
		}

		$where_sub = "";
		if (!empty($post['inputCariNoBarcodeDistribusi'])) {
			$where_sub .= " where dtld.dtlabudrh_kode_labu  = '" . $post['inputCariNoBarcodeDistribusi'] . "'";
		}

		if (!empty($post['inputCariNoRegDistribusi'])) {
			$where .= " and tld.tlabudrh_noreg = '" . formatRealNumber($post['inputCariNoRegDistribusi']) . "'";
		}
		if (!empty($post['inputCariNamaDistribusi'])) {
			$where .= " and lower(mp.mpas_nama) LIKE '%" . str_replace("'", "", strtolower($post['inputCariNamaDistribusi'])) . "%'";
		}
		if (!empty($post['inputCariPelayananDistribusi'])) {
			$where .= " and tkp.ref_jenis_pelayanan_rjply_kode = '" . $post['inputCariPelayananDistribusi'] . "'";
		}
		if (!empty($post['inputCariInstalasiDistribusi'])) {
			$where .= " and muip.mins_kode = '" . $post['inputCariInstalasiDistribusi'] . "'";
		}
		if (!empty($post['inputCariPoliDistribusi'])) {
			$where .= " and tkp.mst_unit_instalasi_mins_kode = '" . $post['inputCariPoliDistribusi'] . "'";
		}
		if (!empty($post['inputCariKamarDistribusi'])) {
			$where .= " and mk.mkrwt_kode = '" . $post['inputCariKamarDistribusi'] . "'";
		}
		if (!empty($post['inputCariNoWoDistribusi'])) {
			$where .= " and tld.tlabudrh_no_wo = '" . $post['inputCariNoWoDistribusi'] . "'";
		}

		$query = $this->db->query("select * from (
				select distinct  
					tld.tlabudrh_no_wo as nomor_wo
					,tld.tlabudrh_noreg as noreg
					,tld.trans_kunj_pasien_tkpas_id as tkpas_id
					,tld.trans_ruang_rawat_trrwt_id as trrwt_id
					,tld.tlabudrh_nomr as norm
					,tld.tlabudrh_no as no_permintaan
					,mp.mpas_nama as nama
					,tkp.ref_kelas_rkls_kode as kode_kelas
					,to_char(tld.tlabudrh_tgl_req,'dd-mm-yyyy') as tgl_wo
					,to_char(tld.tlabudrh_tgl_req,'hh24:mi') as jam_wo
					,to_char(mp.mpas_tgl_lhr,'dd-mm-yyyy') as tgl_lahir
					,(
						EXTRACT(YEAR FROM AGE(NOW(),mp.mpas_tgl_lhr))::TEXT || ' th'
						|| ' ' || EXTRACT(MONTH FROM AGE(NOW(),mp.mpas_tgl_lhr))::TEXT || ' bl'
						|| ' ' || EXTRACT(DAY FROM AGE(NOW(),mp.mpas_tgl_lhr))::TEXT || ' hari'
					) as umur
					,mp.mpas_alamat as alamat
					,to_char(tkp.tkpas_tgl_reg,'dd-mm-yyyy hh24:mi:ss') as tgl_reg
					,case when tld.ref_goldar_rgd_kode_konf is not null then tld.ref_goldar_rgd_kode_konf
						when goldar_cross.goldar_kode is not null then goldar_cross.goldar_kode
						else tld.ref_goldar_rgd_kode
					end as goldar
					,case when tld.ref_goldar_rgd_kode_konf is not null then case when tld.tlabudrh_rhesus_konf = '2' then 'negatif' when tld.tlabudrh_rhesus_konf = '1' then 'positif' end
						when goldar_cross.goldar_kode is not null then goldar_cross.rhesus_nama
						else case when tld.tlabudrh_rhesus = '2' then 'negatif' when tld.tlabudrh_rhesus = '1' then 'positif' end
					end as rhesus
					,case 
						when tdld.tdld_id is not null then '1'
						else '0'
					end stat_dist
					,COALESCE(tld.mst_pegawai_mpg_kode,'') as dokter
					,tdld.tdld_pengambil as pengambil
					,tdld.tdld_id as id_distribusi
					,tdld.tdld_no as no_distribusi
					,to_char(tdld.tdld_tgl_distribusi ,'dd-mm-yyyy') as tgl_distribusi
					,tdld.tdld_tgl_distribusi
					,COALESCE(tdld.tdld_is_reaksi,'0') as stat_reaksi
					,tdld.ref_reak_transf_drh_rrtd_kode as kode_jenis_reaksi
					,to_char(tdld.tdld_tgl_reaksi,'dd-mm-yyyy') as tanggal_reaksi
					,to_char(tdld.tdld_tgl_reaksi,'hh24:mi:ss') as jam_reaksi
					,COALESCE(mp.mpas_status_wni,'0') as is_wna
					,dst.total_retur
					-- ,dst.total_data
					,case
						when COALESCE(dst.total_retur,0) < COALESCE(dst.total_data,0) then 1 
						else 0
					end allow_input_reaksi
					,COALESCE(tdld.tdld_is_batal,'0') as status_batal
					,tdld.tdld_ket_batal as keterangan_batal
					,tdld.ref_alasan_rals_kode as kode_alasan_batal
					,to_char(tdld.tdld_bataldate,'dd-mm-yyyy') as tgl_batal
					,to_char(tdld.tdld_bataldate,'hh24:mi:ss') as jam_batal
					,case
						when COALESCE(tdld.tdld_is_batal,'0') = '1' then 'batal'
						else 'distribusi'
					end status_wo
					,'search_distribusi' as putfrom
					,(select count(*) from det_trans_labu_darah where tr_dist_labu_drh_tdld_id = tdld.tdld_id and dtlabudrh_is_retur = '0') as jml_distribusi
					,(select min(tlabudrh_id) from trans_labu_darah where tlabudrh_no_wo = tld.tlabudrh_no_wo) as id_wo
				from trans_distribusi_labu_darah tdld
				left join trans_labu_darah tld on tld.tlabudrh_no_wo = tdld.tdld_no_wo
				join mst_pasien mp on tld.tlabudrh_nomr = mp.mpas_norm
				join trans_kunj_pasien tkp on tkp.tkpas_id = tld.trans_kunj_pasien_tkpas_id
				inner join(
					select 
						dtld.trans_labu_darah_tlabudrh_id,
						dtld.tr_dist_labu_drh_tdld_id,
						STRING_AGG(DISTINCT dtld.dtlabudrh_kode_labu, '|') as no_barcode
					from det_trans_labu_darah dtld
					inner join trans_distribusi_labu_darah tdld on tdld.tdld_id = dtld.tr_dist_labu_drh_tdld_id
					inner join trans_labu_darah tld on tld.tlabudrh_id = dtld.trans_labu_darah_tlabudrh_id
					{$where_sub}
					group by dtld.trans_labu_darah_tlabudrh_id,
						dtld.tr_dist_labu_drh_tdld_id,
						tld.tlabudrh_no_wo
				) dist on dist.tr_dist_labu_drh_tdld_id = tdld.tdld_id

				left join(
					select
						tld.tlabudrh_no_wo,
						sum(case when COALESCE(dtld.dtlabudrh_is_retur,'0') = '1' then 1 else 0 end) as total_retur,
						count(*) as total_data,
						dtld.dtlabudrh_kode_labu
					from det_trans_labu_darah dtld
					left join trans_labu_darah tld on tld.tlabudrh_id = dtld.trans_labu_darah_tlabudrh_id
					where dtld.tr_dist_labu_drh_tdld_id is not null
					group by tld.tlabudrh_no_wo,
						dtld.dtlabudrh_kode_labu
				) dst on dst.tlabudrh_no_wo = tld.tlabudrh_no_wo
				left join (
				    select
				        sub_tcu.trans_labu_drh_tlabudrh_id,
				        tugdu.ref_goldar_rgd_kode goldar_kode,
				        rgd.rgd_nama goldar_nama,
				        tugdu.tugdu_rhesus rhesus_kode,
				        case when tugdu.tugdu_rhesus = '1' then 'positif' when tugdu.tugdu_rhesus = '2' then 'negatif' end as rhesus_nama,
				        row_number() over (partition by sub_tcu.trans_labu_drh_tlabudrh_id order by sub_tcu.tcu_id desc) rn
				    from trans_crossmatch_uptd sub_tcu
				    left join(
				        select
				            sub_tugdu.trans_crossmatch_uptd_tcu_id,
				            sub_tugdu.tugdu_id,
				            sub_tugdu.ref_goldar_rgd_kode,
				            sub_tugdu.tugdu_rhesus,
				            row_number() over (partition by sub_tugdu.trans_crossmatch_uptd_tcu_id order by sub_tugdu.tugdu_id desc) rn
				        from trans_uji_golongan_darah_uptd sub_tugdu
				        where COALESCE(sub_tugdu.tugdu_isbatal, '0') = '0'
				        ) tugdu on tugdu.trans_crossmatch_uptd_tcu_id = sub_tcu.tcu_id and tugdu.rn = '1'
				    left join ref_goldar rgd on rgd.rgd_kode = tugdu.ref_goldar_rgd_kode
				    where COALESCE(sub_tcu.tcu_isbatal, '0') = '0'
				) goldar_cross on goldar_cross.trans_labu_drh_tlabudrh_id = tld.tlabudrh_id and goldar_cross.rn = '1'
				where tdld.tdld_id is not null and COALESCE(tdld.tdld_is_batal,'0') = '0' $where 
			) dist
			order by dist.id_distribusi desc

		");
		return $query;
	}

	public function getAlasanBatal()
	{
		$query = $this->db->query("
		    SELECT rals_kode AS kode,
		           rals_nama AS nama
		    FROM ref_alasan
		    WHERE COALESCE(rals_isaktif, '0') = '1'
		      AND rals_rjtrans_kode = '15'
		    ORDER BY rals_kode
		");
		return $query->result();
	}

	public function simpanBatalDistribusi( $post )
	{
		if( empty($post['batal_distribusi']['id_alasan_batal'])  ){
			$response["status"] = 0;
			$response["msg"] = "Alasan batal harus diisi";
			return $response;
		}

		$this->db->trans_begin();
		$this->db->set('tdld_is_batal', '1'); 
		$this->db->set('tdld_ket_batal', strip_tags($post['batal_distribusi']['keterangan_batal']) ); 
		$this->db->set('tdld_bataldate', "TO_TIMESTAMP('" .$post['batal_distribusi']['tgl_batal']." ".$post['batal_distribusi']['jam_batal']. "','DD-MM-YYYY HH24-MI-SS')", FALSE); 
		$this->db->set('tdld_userbatal', $this->session->userdata('userid') ); 
		$this->db->set('tdld_lastupdate', 'NOW()', FALSE); 
		$this->db->set('tdld_userupdate', $this->session->userdata('userid') ); 
		$this->db->set('ref_alasan_rals_kode', $post['batal_distribusi']['id_alasan_batal']);
		$this->db->where('tdld_id', $post['distribusi']['id_distribusi']);
		$update = $this->db->update('trans_distribusi_labu_darah');

		if( $this->db->affected_rows() )
		{
			# Update Detail Trans Labu Darah
			$this->db->set('dtlabudrh_is_batal','1');
			$this->db->set('dtlabudrh_bataldate','NOW()', FALSE);
			$this->db->set('dtlabudrh_userbatal',$this->session->userdata('userid'));
			$this->db->where('tr_dist_labu_drh_tdld_id', $post['distribusi']['id_distribusi']);
			$this->db->update('det_trans_labu_darah');

			# Update Trans Pelayanan pasien
			$tppas_id = $this->getTppasId( $post['distribusi']['id_distribusi'] );
			if($tppas_id->num_rows() > 0){
				foreach($tppas_id->result() as $tppasid)
				{
					$batal['kode_alasan_batal'] = $post['batal_distribusi']['id_alasan_batal'];
					$batal['keterangan_batal'] 	= strip_tags($post['batal_distribusi']['keterangan_batal']);
					$batal['tppas_id'] 			= $tppasid->TRANS_PLY_PASIEN_TPPAS_ID;
					$this->saveBatalPelayananPasien($batal);
				}
			}

			# Update Trans Penerimaan Labu Darah
			$detailDistribusi = $this->getDetailDataLabuDarah( $post['distribusi']['id_distribusi'] );
			if($detailDistribusi->num_rows() > 0){
				foreach($detailDistribusi->result() as $dist){
					$this->db->set('tpld_status_labu','1');
					$this->db->set('tpld_status_lokasi_labu','3');
					$this->db->set('tpld_lastupdate','NOW()', FALSE);
					$this->db->set('tpld_userupdate',$this->session->userdata('userid'));
					$this->db->where('tpld_kode_labu', $dist->DTLABUDRH_KODE_LABU);
					$this->db->update('trans_penerimaan_labu_darah');
				}
			}
		}

		if( $update && $this->db->trans_status() === TRUE ){
			$this->db->trans_commit();
			$response["status"] = 1;
			$response["msg"] = "Batal distribusi berhasil disimpan";
			$response["id_distribusi"] = $post['distribusi']["id_distribusi"];
			$response["no_distribusi"] = $post['distribusi']["no_distribusi"];
			$response['action'] = 'batal_distribusi';
		}else{
			$this->db->trans_rollback();
			$response["status"] = 0;
			$response["msg"] = "Batal distribusi gagal disimpan. Silahkan ulangi";
			$response["id_distribusi"] = $post['distribusi']["id_distribusi"];
			$response["no_distribusi"] = $post['distribusi']["no_distribusi"];
			$response['action'] = 'batal_distribusi';
		}
		return $response;
	}

	public function saveBatalPelayananPasien( $post )
	{
		$this->db->set('tppas_status_batal', '1'); 
		$this->db->set('ref_alasan_rals_kode', $post['kode_alasan_batal']); 
		$this->db->set('tppas_ket_batal', $post['keterangan_batal']); 
		$this->db->set('tppas_lastupdate', 'NOW()', FALSE); 
		$this->db->set('tppas_userupdate', $this->session->userdata('userid')); 
		$this->db->set('tppas_bataldate', 'NOW()', FALSE); 
		$this->db->set('tppas_userbatal', $this->session->userdata('userid'));
		$this->db->where('tppas_id', $post['tppas_id']); 
		return $this->db->update('trans_pelayanan_pasien');
	}

	public function getTppasId( $idDistribusi )
	{
		$query = $this->db->query("SELECT
			DTLD.TRANS_PLY_PASIEN_TPPAS_ID,
			TDLD.TDLD_ID,
			TDLD.TDLD_NO
		FROM DET_TRANS_LABU_DARAH DTLD
		JOIN TRANS_DISTRIBUSI_LABU_DARAH TDLD ON TDLD.TDLD_ID = DTLD.TR_DIST_LABU_DRH_TDLD_ID 
		WHERE TDLD.TDLD_ID = $idDistribusi");
		return $query;
	}

	public function getDetailDataLabuDarah( $idDistribusi )
	{
		$query = $this->db->query("SELECT
			TRANS_LABU_DARAH_TLABUDRH_ID,
			TR_DIST_LABU_DRH_TDLD_ID,
			DTLABUDRH_KODE_LABU
		FROM DET_TRANS_LABU_DARAH WHERE TR_DIST_LABU_DRH_TDLD_ID = $idDistribusi");
		return $query;
	}

	public function loadDataKomponenDarahTerdistribusi($noWo, $idWoJenisDarah="")
	{
		$addwhere = "";
		if (!empty($idWoJenisDarah) AND $idWoJenisDarah != '') {
			$addwhere = "AND TLABUDRH_ID = '".$idWoJenisDarah."'";
		}
		$query = $this->db->query("SELECT 
			TLABUDRH_ID \"idWoJenisDarah\",
			TLD.REF_JENIS_DARAH_RJDRH_KODE \"jenisDarahKode\"
			,RJD.RJDRH_NAMA \"jenisDarahNama\"
			,TLD.TLABUDRH_JUMLAH_PERMINTAAN \"jumlahPermintaan\"
			-- ,SUM((
			-- 		SELECT COUNT( DISTINCT DTUCRU.DTUCRU_KODE_LABU) JML_COMPATIBLE 
			-- 		FROM TRANS_UJI_COCOK_SERASI_UPTD TUCRU
			-- 		JOIN DET_TR_UJI_COCOK_SERASI_UPTD DTUCRU ON DTUCRU.TR_UJI_COCOK_SERASI_TUCRU_ID = TUCRU.TUCRU_ID
			-- 		INNER JOIN DET_TR_KIRIM_LABU_DARAH_UPTD DTKLDU ON DTKLDU.DTKLDU_KODE_LABU = DTUCRU.DTUCRU_KODE_LABU
			-- 			--AND DTKLDU.REF_LOK_PROSES_UPTD_RLPU_KODE = '12'
			-- 		LEFT JOIN TRANS_PENERIMAAN_LABU_DARAH TPLD ON TPLD.TPLD_KODE_LABU = DTUCRU.DTUCRU_KODE_LABU
			-- 		WHERE COALESCE(TUCRU.TUCRU_ISBATAL,'0') = '0'
			-- 				AND TUCRU.TUCRU_HASIL = '1'
			-- 				AND TUCRU.TRANS_CROSSMATCH_UPTD_TCU_ID = TMP_WO.TCU_ID
			-- 				AND TPLD.REF_JENIS_DARAH_RJDRH_KODE = TLD.REF_JENIS_DARAH_RJDRH_KODE
			-- )+(
			-- 	SELECT 
			-- 		COUNT(DISTINCT DTUC.DTUCRU_KODE_LABU)
			-- 	FROM TRANS_LABU_DARAH TLD
			-- 	JOIN TRANS_SAMPLE_PASIEN_LABU_DARAH TSP ON TSP.TRANS_LABU_DRH_TLABUDRH_ID = TLD.TLABUDRH_ID AND COALESCE(TSP.TSPLD_ISBATAL,'0') = '0'
			-- 	JOIN TRANS_CROSSMATCH_UPTD TCU ON TCU.TRANS_LABU_DRH_TLABUDRH_ID = TLD.TLABUDRH_ID
			-- 		AND TCU.TR_SMPL_PAS_LABU_DRH_TSPLD_ID = TSP.TSPLD_ID AND COALESCE(TCU.TCU_ISBATAL,'0') = '0'
			-- 	JOIN TRANS_UJI_COCOK_SERASI_UPTD TUC ON TUC.TRANS_CROSSMATCH_UPTD_TCU_ID = TCU.TCU_ID AND COALESCE(TUC.TUCRU_ISBATAL,'0') = '0'
			-- 	JOIN DET_TR_UJI_COCOK_SERASI_UPTD DTUC ON DTUC.TR_UJI_COCOK_SERASI_TUCRU_ID = TUC.TUCRU_ID
			-- 		AND DTUC.DTUCRU_KODE_LABU IS NOT NULL
			-- 	JOIN TRANS_PENERIMAAN_LABU_DARAH TPL ON TPL.TPLD_KODE_LABU = DTUC.DTUCRU_KODE_LABU AND COALESCE(TPL.TPLD_IS_BATAL,'0') = '0'
			-- 		AND TPL.TPLD_STATUS_PENERIMAAN = '2'
			-- 		AND TPL.TR_PNRM_DRH_LRS_TPDLRS_ID IS NOT NULL
			-- 	WHERE TLD.TLABUDRH_NO_WO = $noWo
			--		AND TPLD.REF_JENIS_DARAH_RJDRH_KODE = TLD.REF_JENIS_DARAH_RJDRH_KODE
			-- )) \"jumlahTerpenuhi\"
			,(
				SELECT 
					COUNT(DISTINCT DTUC.DTUCRU_KODE_LABU)
				FROM TRANS_LABU_DARAH SUB_TLD
				JOIN TRANS_SAMPLE_PASIEN_LABU_DARAH TSP ON TSP.TRANS_LABU_DRH_TLABUDRH_ID = SUB_TLD.TLABUDRH_ID AND COALESCE(TSP.TSPLD_ISBATAL, '0') = '0'
				JOIN TRANS_CROSSMATCH_UPTD TCU ON TCU.TRANS_LABU_DRH_TLABUDRH_ID = SUB_TLD.TLABUDRH_ID
					AND TCU.TR_SMPL_PAS_LABU_DRH_TSPLD_ID = TSP.TSPLD_ID AND COALESCE(TCU.TCU_ISBATAL, '0') = '0'
				JOIN TRANS_UJI_COCOK_SERASI_UPTD TUC ON TUC.TRANS_CROSSMATCH_UPTD_TCU_ID = TCU.TCU_ID AND COALESCE(TUC.TUCRU_ISBATAL, '0') = '0'
				JOIN DET_TR_UJI_COCOK_SERASI_UPTD DTUC ON DTUC.TR_UJI_COCOK_SERASI_TUCRU_ID = TUC.TUCRU_ID
					AND DTUC.DTUCRU_KODE_LABU IS NOT NULL
				JOIN TRANS_PENERIMAAN_LABU_DARAH TPL ON TPL.TPLD_KODE_LABU = DTUC.DTUCRU_KODE_LABU AND COALESCE(TPL.TPLD_IS_BATAL, '0') = '0'
					AND TPL.TPLD_STATUS_PENERIMAAN IN ('1', '2')
				WHERE SUB_TLD.TLABUDRH_NO_WO = $noWo
					AND TPL.REF_JENIS_DARAH_RJDRH_KODE = TLD.REF_JENIS_DARAH_RJDRH_KODE
			) \"jumlahTerpenuhi\"
			,
				(
					SELECT
						COUNT(*)
					FROM DET_TRANS_LABU_DARAH DTDLD
					LEFT JOIN TRANS_DISTRIBUSI_LABU_DARAH TDLD ON TDLD.TDLD_ID = DTDLD.TR_DIST_LABU_DRH_TDLD_ID
					LEFT JOIN TRANS_PENERIMAAN_LABU_DARAH TPLD ON TPLD.TPLD_KODE_LABU  = DTDLD.DTLABUDRH_KODE_LABU
						AND TPLD.TPLD_IS_BATAL = '0'
					WHERE TDLD.TDLD_NO_WO = $noWo 
					AND COALESCE(TDLD.TDLD_IS_BATAL,'0') = '0' 
					AND TPLD.REF_JENIS_DARAH_RJDRH_KODE = TLD.REF_JENIS_DARAH_RJDRH_KODE
					AND DTDLD.TRANS_LABU_DARAH_TLABUDRH_ID = TLD.TLABUDRH_ID
				
			) \"jumlahDistribusi\"
			,SUM((
					SELECT COUNT( DISTINCT DTUCRU.DTUCRU_KODE_LABU) JML_COMPATIBLE 
					FROM TRANS_UJI_COCOK_SERASI_UPTD TUCRU
					JOIN DET_TR_UJI_COCOK_SERASI_UPTD DTUCRU ON DTUCRU.TR_UJI_COCOK_SERASI_TUCRU_ID = TUCRU.TUCRU_ID
					LEFT JOIN TRANS_PENERIMAAN_LABU_DARAH TPLD ON TPLD.TPLD_KODE_LABU  = DTUCRU.DTUCRU_KODE_LABU
						AND TPLD.TPLD_IS_BATAL = '0'
					WHERE COALESCE(TUCRU.TUCRU_ISBATAL,'0') = '0'
							AND TUCRU.TUCRU_HASIL = '1'
							AND TUCRU.TRANS_CROSSMATCH_UPTD_TCU_ID = TMP_WO.TCU_ID
							AND TPLD.REF_JENIS_DARAH_RJDRH_KODE = TLD.REF_JENIS_DARAH_RJDRH_KODE
							--AND DTKLDU.REF_LOK_PROSES_UPTD_RLPU_KODE = '12'
			)) \"jumlahCrosmatch\"
		FROM TRANS_LABU_DARAH TLD 
		LEFT JOIN REF_JENIS_DARAH RJD ON RJD.RJDRH_KODE = TLD.REF_JENIS_DARAH_RJDRH_KODE
		LEFT JOIN (
			SELECT SUB_TCU.*, SUB_TLD.TLABUDRH_NO_WO
			FROM TRANS_LABU_DARAH SUB_TLD
			JOIN TRANS_CROSSMATCH_UPTD SUB_TCU ON SUB_TCU.TRANS_LABU_DRH_TLABUDRH_ID = SUB_TLD.TLABUDRH_ID
			WHERE SUB_TLD.TLABUDRH_NO_WO = $noWo
		) TMP_WO ON TLD.TLABUDRH_NO_WO = TMP_WO.TLABUDRH_NO_WO
		WHERE COALESCE(TLD.TLABUDRH_ISBATAL, '0') = '0'
				AND TLD.TLABUDRH_IS_KOMPONEN = '1'
				AND TLD.TLABUDRH_NO_WO = $noWo
				$addwhere
			
		GROUP BY TLABUDRH_ID,
				TLD.REF_JENIS_DARAH_RJDRH_KODE
				,RJD.RJDRH_NAMA
				,TLD.TLABUDRH_JUMLAH_PERMINTAAN
		ORDER BY TLD.TLABUDRH_ID");
			return $query;
	}

	public function updateDataPengambil( $data )
	{
		$response = array(
			"status" => 0,
			"msg" => "Data gagal diubah",
			"id_distribusi" => $data['distribusi']['id_distribusi'],
			"no_distribusi" => $data['distribusi']['no_distribusi']
		);

		$this->db->set('tdld_tgl_distribusi', "TO_TIMESTAMP('" .$data['distribusi']['tgl_distribusi']." ".$data['distribusi']['jam_distribusi']. "','DD-MM-YYYY HH24-MI-SS')", FALSE);
		$this->db->set('tdld_pengambil', $data['distribusi']['pengambil']); 
		$this->db->set('tdld_lastupdate', 'NOW()', FALSE); 
		$this->db->set('tdld_userupdate', $this->session->userdata('userid'));
		$this->db->where('tdld_id', $data['distribusi']['id_distribusi']);
		$update = $this->db->update('trans_distribusi_labu_darah');
		if( $update )
		{
			$response = array(
				"status" => 1,
				"id_wo" => $data['id_wo'],
				"no_wo" => $data['no_wo'],
				"msg" => "Data berhasil diubah",
				"id_distribusi" => $data['distribusi']['id_distribusi'],
				"no_distribusi" => $data['distribusi']['no_distribusi']
			);
		}

		return $response;
	}

	public function getResumeDistribusi( $idDistribusi )
	{
		$this->db->select("TDLD_ID ID_DISTRIBUSI");
		$this->db->select("TDLD_NO AS NO_DISTRIBUSI");
		$this->db->select("TO_CHAR(TDLD_TGL_DISTRIBUSI,'DD-MM-YYYY') TGL_DISTRIBUSI", FALSE);
		$this->db->select("TO_CHAR(TDLD_TGL_DISTRIBUSI,'HH24-MI-SS') JAM_DISTRIBUSI", FALSE);
		$this->db->select("COALESCE(TDLD_IS_BATAL,'0') STATUS_BATAL", FALSE);
		$this->db->select('REF_ALASAN_RALS_KODE AS alasan_batal');
		$this->db->select("TDLD_KET_BATAL KETERANGAN_BATAL");
		$this->db->select("TO_CHAR(TDLD_BATALDATE,'DD-MM-YYYY') TGL_BATAL", FALSE);
		$this->db->select("TO_CHAR(TDLD_BATALDATE,'HH24:MI:SS') JAM_BATAL", FALSE);
		$this->db->select("COALESCE(TDLD_IS_REAKSI,'0') STATUS_REAKSI", FALSE);
		$this->db->select("REF_REAK_TRANSF_DRH_RRTD_KODE ALASAN_REAKSI");
		$this->db->select("TO_CHAR(TDLD_TGL_REAKSI,'DD-MM-YYYY') TGL_REAKSI", FALSE);
		$this->db->select("TO_CHAR(TDLD_TGL_REAKSI,'HH24-MI-SS') JAM_REAKSI", FALSE);
		$this->db->select("TDLD_PENGAMBIL NAMA_PENGAMBIL");
		return $this->db->get('TRANS_DISTRIBUSI_LABU_DARAH') -> row();
	}

	public function getInfoDistribusi($noWo, $idDistribusi)
	{
		$query = $this->db->query("SELECT
			TDLD.TDLD_ID AS ID_DISTRIBUSI
			,TDLD.TDLD_NO AS NO_DISTRIBUSI
			,TDLD.TRANS_RUANG_RAWAT_TRRWT_ID AS id_ruang_rawat
			,CASE WHEN TDLD.TDLD_ID IS NOT NULL THEN '1' ELSE '0' END IS_DISTRIBUSI
			,TO_CHAR(TDLD.TDLD_TGL_DISTRIBUSI,'DD-MM-YYYY') AS TGL_DISTRIBUSI
			,TO_CHAR(TDLD.TDLD_TGL_DISTRIBUSI,'HH24:MI:SS') AS jam_distribusi
			,TDLD.TDLD_PENGAMBIL AS PENGAMBIL
			,COALESCE(TDLD.TDLD_IS_BATAL,'0') AS is_batal
			,TDLD.REF_ALASAN_RALS_KODE AS id_alasan_batal
			,TDLD.TDLD_KET_BATAL AS KETERANGAN_BATAL
			,TO_CHAR(TDLD.TDLD_BATALDATE,'DD-MM-YYYY') AS TGL_BATAL
			,TO_CHAR(TDLD.TDLD_BATALDATE,'HH24:MI:SS') AS JAM_BATAL
			,COALESCE(TDLD.TDLD_IS_REAKSI,'0') AS is_reaksi
			,TDLD.REF_REAK_TRANSF_DRH_RRTD_KODE AS id_alasan_reaksi
			,TO_CHAR(TDLD.TDLD_TGL_REAKSI,'DD-MM-YYYY') AS tgl_reaksi
			,TO_CHAR(TDLD.TDLD_TGL_REAKSI,'HH24:MI:SS') AS JAM_REAKSI
		FROM TRANS_DISTRIBUSI_LABU_DARAH TDLD
		WHERE TDLD.TDLD_NO_WO = '$noWo' AND TDLD.TDLD_ID = " . $idDistribusi );
		return $query;
	}

	public function checkDistribusi( $noWo )
	{
		$query = $this->db->query("SELECT
			A.TDLD_ID,
			A.TDLD_NO,
			A.TDLD_NO_WO,
			COALESCE(A.TDLD_IS_BATAL,'0') AS is_batal
		FROM TRANS_DISTRIBUSI_LABU_DARAH A
		INNER JOIN (
			SELECT 
				MAX(TDLD_ID) AS tdld_id
			FROM TRANS_DISTRIBUSI_LABU_DARAH 
			WHERE TDLD_NO_WO = $noWo
		) B ON A.TDLD_ID = B.TDLD_ID");

		if( $query->num_rows() > 0 ){
			return $query->row();
		}
		return FALSE;
	}

	public function getDistribusiCetak( $idDistribusi )
	{
		$query = $this->db->query("
			SELECT
			TLD.TLABUDRH_NO_WO AS NOMOR_WO
			,TLD.TLABUDRH_NOREG AS NOREG
			,TLD.TRANS_KUNJ_PASIEN_TKPAS_ID AS TKPAS_ID
			,TLD.TRANS_RUANG_RAWAT_TRRWT_ID AS TRRWT_ID
			,TLD.TLABUDRH_NOMR AS NORM
			,TLD.TLABUDRH_NO AS NO_PERMINTAAN
			,MP.MPAS_NAMA AS NAMA
			,MUIP.MINS_NAMA AS INST
			,CASE WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_INAP . "' THEN MR.MST_UNIT_INST_MINS_KD_REF ELSE MUI.MINS_KODE END AS RUANG_KODE
			,CASE WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_INAP . "' THEN MR.MSR_NAMA ELSE MUI.MINS_NAMA END AS RUANG
			,COALESCE(MK.MKRWT_NAMA,'-') AS KAMAR
			,COALESCE(RKI.RKLS_NAMA,RK.RKLS_NAMA) AS KELAS
			,TKP.REF_KELAS_RKLS_KODE AS KODE_KELAS
			,TO_CHAR(TLD.TLABUDRH_TGL_REQ,'DD-MM-YYYY') AS TGL_WO
			,TO_CHAR(TLD.TLABUDRH_TGL_REQ,'HH24:MI') AS JAM_WO
			,TO_CHAR(MP.MPAS_TGL_LHR,'DD-MM-YYYY') AS TGL_LAHIR
			,(
				EXTRACT(YEAR FROM AGE(NOW(),MP.MPAS_TGL_LHR))::TEXT || ' th'
				|| ' ' || EXTRACT(MONTH FROM AGE(NOW(),MP.MPAS_TGL_LHR))::TEXT || ' bl'
				|| ' ' || EXTRACT(DAY FROM AGE(NOW(),MP.MPAS_TGL_LHR))::TEXT || ' hari'
			) AS UMUR
			,MP.MPAS_ALAMAT AS ALAMAT
			,TO_CHAR(TKP.TKPAS_TGL_REG,'DD-MM-YYYY HH24:MI:SS') AS TGL_REG
			,TLD.REF_GOLDAR_RGD_KODE AS GOLDAR
			,RGOD.RGD_NAMA AS goldar_nama
			,TUGD.TUGDU_RHESUS AS RHESUS
			,CASE 
				WHEN TDLD.TDLD_ID IS NOT NULL THEN '1'
				ELSE '0'
			END STAT_DIST
			,COALESCE(TLD.MST_PEGAWAI_MPG_KODE,'') AS DOKTER
			,COALESCE(MPEG.MPG_GELAR_DEPAN ||  ' ', ' ') || INITCAP(MPEG.MPG_NAMA) || CASE WHEN MPEG.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' || MPEG.MPG_GELAR_BELAKANG ELSE ' ' END AS nama_dokter
			,TDLD.TDLD_PENGAMBIL AS PENGAMBIL
			,TDLD.TDLD_ID AS ID_DISTRIBUSI
			,TDLD.TDLD_NO AS NO_DISTRIBUSI
			,TO_CHAR(TDLD.TDLD_TGL_DISTRIBUSI,'DD-MM-YYYY') AS TGL_DISTRIBUSI
			,TO_CHAR(TDLD.TDLD_TGL_DISTRIBUSI,'HH24:MI:SS') AS jam_distribusi
			,TDLD.TDLD_TGL_DISTRIBUSI
			,COALESCE(TDLD.TDLD_IS_REAKSI,'0') AS STAT_REAKSI
			,TDLD.REF_REAK_TRANSF_DRH_RRTD_KODE AS KODE_JENIS_REAKSI
			,TO_CHAR(TDLD.TDLD_TGL_REAKSI,'DD-MM-YYYY') AS TANGGAL_REAKSI
			,TO_CHAR(TDLD.TDLD_TGL_REAKSI,'HH24:MI:SS') AS JAM_REAKSI
			,COALESCE(MP.MPAS_STATUS_WNI,'0') AS IS_WNA
			,COALESCE(TPPAS.TPPAS_HARGA,0) AS harga
			,COALESCE(TDLD.TDLD_IS_BATAL,'0') AS STATUS_BATAL
			,TDLD.TDLD_KET_BATAL AS KETERANGAN_BATAL
			,TDLD.REF_ALASAN_RALS_KODE AS KODE_ALASAN_BATAL
			,TO_CHAR(TDLD.TDLD_BATALDATE,'DD-MM-YYYY') AS TGL_BATAL
			,TO_CHAR(TDLD.TDLD_BATALDATE,'HH24:MI:SS') AS JAM_BATAL
			,CASE
				WHEN COALESCE(TDLD.TDLD_IS_BATAL,'0') = '1' THEN 'batal'
				ELSE 'distribusi'
			END STATUS_WO
		FROM TRANS_DISTRIBUSI_LABU_DARAH TDLD
		LEFT JOIN TRANS_LABU_DARAH TLD ON TLD.TLABUDRH_NO_WO = TDLD.TDLD_NO_WO
		JOIN MST_PASIEN MP ON TLD.TLABUDRH_NOMR = MP.MPAS_NORM
		JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TLD.TRANS_KUNJ_PASIEN_TKPAS_ID
		JOIN REF_KELAS RK ON RK.RKLS_KODE = TKP.REF_KELAS_RKLS_KODE
		JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
		JOIN MST_UNIT_INSTALASI MUIP ON MUIP.MINS_KODE = MUI.MINS_PARENT
		LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TLD.TRANS_RUANG_RAWAT_TRRWT_ID
		LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
		LEFT JOIN MST_KAMAR_RAWAT MK ON MK.MKRWT_KODE = TRR.MST_KMR_RWT_MKRWT_KODE
		LEFT JOIN REF_KELAS RKI ON RKI.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
		LEFT JOIN MST_PEGAWAI MPEG ON TLD.MST_PEGAWAI_MPG_KODE = MPEG.MPG_KODE
		LEFT JOIN TRANS_PELAYANAN_PASIEN TPPAS ON TPPAS.TPPAS_ID = TLD.TLABUDRH_TPPAS_ID
		LEFT JOIN (
			SELECT MAX(TUGDU_ID) TUGDU_ID, TDLD.TDLD_ID, TUGDU.REF_GOLDAR_RGD_KODE,TUGDU.TUGDU_RHESUS
			FROM TRANS_DISTRIBUSI_LABU_DARAH TDLD
			LEFT JOIN TRANS_LABU_DARAH TLD ON TLD.TLABUDRH_NO_WO = TDLD.TDLD_NO_WO
			LEFT JOIN TRANS_CROSSMATCH_UPTD TCU ON TCU.TRANS_LABU_DRH_TLABUDRH_ID = TLD.TLABUDRH_ID
			LEFT JOIN TRANS_UJI_GOLONGAN_DARAH_UPTD TUGDU ON TUGDU.TRANS_CROSSMATCH_UPTD_TCU_ID = TCU.TCU_ID
			WHERE TDLD.TDLD_ID = '$idDistribusi'
			GROUP BY TDLD.TDLD_ID, TUGDU.REF_GOLDAR_RGD_KODE, TUGDU.TUGDU_RHESUS
		) TUGD ON TUGD.TDLD_ID = TDLD.TDLD_ID
		LEFT JOIN REF_GOLDAR RGOD ON TUGD.REF_GOLDAR_RGD_KODE = RGOD.RGD_KODE
		WHERE TDLD.TDLD_ID IS NOT NULL
		AND TDLD.TDLD_ID = ".$idDistribusi);

		if( $query->num_rows() > 0 ){
			return $query->row();
		}else{
			return FALSE;
		}
	}

	public function getHistoryDataDistribusiCetak($noWo, $idDistribusi)
	{
		$query = $this->db->query("SELECT * FROM (SELECT DISTINCT
			CASE
			   WHEN ID_COMP IS NOT NULL THEN '1'
			   WHEN ID_INCOMP IS NOT NULL THEN '2'
			   ELSE '0'
			END AS hasil
			,CASE
			   WHEN ID_COMP IS NOT NULL THEN 'Compatible'
			   WHEN ID_INCOMP IS NOT NULL THEN 'Incompatible'
			   ELSE 'In Process'
			END AS stat_cross
			,CASE
				WHEN B.TLBD_ID IS NOT NULL THEN 
					CASE
						WHEN COALESCE(B.IS_RETUR,'0') = '1' THEN 'Retur'
						WHEN COALESCE(E.TDLD_IS_BATAL,'0') = '1' THEN 'Batal Distribusi'
						ELSE 'Sudah Distribusi'
					END
				WHEN COALESCE(B.IS_RETUR,'0') = '1' THEN 'Retur'
				WHEN COALESCE(E.TDLD_IS_BATAL,'0') = '1' THEN 'Batal Distribusi'
				ELSE 'Belum'
			END STAT_DIST
			,STAT_VERIF
			,ID_DET_LABU
			,ID_WO
			,ID_SAMPLE
			,NO_LABU AS barcode
			,NO_KANTONG
			,NO_LABU
			,CASE
				WHEN B.TLBD_ID IS NOT NULL THEN '1'
				ELSE '0'
			END IS_DISTRIBUSI
			,COALESCE(B.IS_RETUR,'0') AS is_retur
			,COALESCE(B.TGL_RETUR,'-') AS tgl_retur
			,D.RJDRH_NAMA AS jenis_darah
			,C.TRANS_RUANG_RAWAT_TRRWT_ID AS ruang_rawat_id
			,B.DETAIL_ID
			,A.REF_JENIS_DARAH_RJDRH_KODE AS kode_jenis_darah
			,C.TRANS_KUNJ_PASIEN_TKPAS_ID AS id_kunjungan
			,C.TLABUDRH_NOREG AS NOREG
			,F.MPLABU_MPRO_KODE AS kode_produk
			,C.MST_UNIT_INSTALASI_MINS_KODE AS kode_instalasi
			,B.TPPAS_ID
			,COALESCE(E.TDLD_IS_BATAL,'0') AS STATUS_BATAL
			,A.TCU_ID AS id_crosmatch
			,B.DISTRIBUSI_ID AS ID_DISTRIBUSI
			,A.TLABUDRH_NO_WO
			--,C.TLABUDRH_ID
			,G.TPPAS_HARGA AS harga
			,CASE
				WHEN COALESCE(E.TDLD_ID,0) != 0 AND COALESCE(E.TDLD_IS_BATAL,'0') = '0' AND B.IS_RETUR = '0' THEN '1'
				WHEN COALESCE(B.IS_BATAL,'0') = '1' THEN '3'
				WHEN COALESCE(B.IS_RETUR,'0') = '1' THEN '2'
				ELSE '0'
			END STATUS_AKHIR,
			--CASE
			--	WHEN I.REF_JENIS_PELAYANAN_RJPLY_KODE = '02' THEN H.REF_KELAS_RKLS_KODE
			--	ELSE I.REF_KELAS_RKLS_KODE
			--END KODE_KELAS,
			I.REF_KELAS_RKLS_KODE AS KODE_KELAS,
			TO_CHAR(G.TPPAS_TGL_PLY ,'DD-MM-YYYY HH24:MI:SS') AS tgl_pelayanan,
			G.TRANS_KUNJ_PASIEN_TKPAS_ID AS TKPAS_ID,
			(SELECT MPAS_STATUS_WNI FROM MST_PASIEN WHERE MPAS_NORM = G.TPPAS_NOMR) AS IS_WNA,
			C.TLABUDRH_NOMR AS NORM
			FROM (
				SELECT DISTINCT
					TLD.TLABUDRH_ID AS ID_WO
					,TLD.TLABUDRH_STATUS_VERIF AS stat_verif
					,TSP.TSPLD_ID AS id_sample
					,DTUC.DTUCRU_KODE_LABU AS no_labu
					,TPL.TPLD_KODE_FISIK AS no_kantong
					,COALESCE(DTL.DTLABUDRH_ID,0) AS id_det_labu
					,STRING_AGG(TCU.TCU_ID::TEXT, '|' ORDER BY TCU.TCU_ID) ID_CROSS
					,STRING_AGG(DTUC.DTUCRU_ID::TEXT, '|' ORDER BY DTUC.DTUCRU_ID) AS id_det_uji
					,STRING_AGG(TUC.TUCRU_ID::TEXT, '|' ORDER BY TUC.TUCRU_ID) ID_TUG
					,STRING_AGG(CASE WHEN TUC.TUCRU_HASIL='1' THEN TUC.TUCRU_ID::TEXT ELSE NULL END,'|' ORDER BY TUC.TUCRU_ID) ID_COMP
					,STRING_AGG(CASE WHEN TUC.TUCRU_HASIL='2' THEN TUC.TUCRU_ID::TEXT ELSE NULL END,'|' ORDER BY TUC.TUCRU_ID) ID_INCOMP
					,DTLD.TR_DIST_LABU_DRH_TDLD_ID AS ID_DISTRIBUSI
					,TCU.TCU_ID
					,TLD.TLABUDRH_NO_WO
					,TPL.REF_JENIS_DARAH_RJDRH_KODE
				FROM TRANS_LABU_DARAH TLD
				JOIN TRANS_SAMPLE_PASIEN_LABU_DARAH TSP ON TSP.TRANS_LABU_DRH_TLABUDRH_ID = TLD.TLABUDRH_ID AND COALESCE(TSP.TSPLD_ISBATAL,'0') = '0'
				JOIN TRANS_CROSSMATCH_UPTD TCU ON TCU.TRANS_LABU_DRH_TLABUDRH_ID = TLD.TLABUDRH_ID
					AND TCU.TR_SMPL_PAS_LABU_DRH_TSPLD_ID = TSP.TSPLD_ID AND COALESCE(TCU.TCU_ISBATAL,'0') = '0'
				JOIN TRANS_UJI_COCOK_SERASI_UPTD TUC ON TUC.TRANS_CROSSMATCH_UPTD_TCU_ID = TCU.TCU_ID AND COALESCE(TUC.TUCRU_ISBATAL,'0') = '0'
				JOIN DET_TR_UJI_COCOK_SERASI_UPTD DTUC ON DTUC.TR_UJI_COCOK_SERASI_TUCRU_ID = TUC.TUCRU_ID
					AND DTUC.DTUCRU_KODE_LABU IS NOT NULL
				JOIN TRANS_PENERIMAAN_LABU_DARAH TPL ON TPL.TPLD_KODE_LABU = DTUC.DTUCRU_KODE_LABU AND COALESCE(TPL.TPLD_IS_BATAL,'0') = '0'
				LEFT JOIN DET_TRANS_LABU_DARAH DTL ON DTL.DTLABUDRH_NO_KANTONG = DTUC.DTUCRU_KODE_LABU
				LEFT JOIN DET_TRANS_LABU_DARAH  DTLD ON DTLD.TRANS_LABU_DARAH_TLABUDRH_ID = TLD.TLABUDRH_ID
				WHERE TLD.TLABUDRH_NO_WO = '$noWo' 
					-- AND COALESCE(TLD.TLABUDRH_ISBATAL,'0') = '0'
				GROUP BY TLD.TLABUDRH_ID
						,TLD.TLABUDRH_STATUS_VERIF
						,TSP.TSPLD_ID
						,DTUC.DTUCRU_KODE_LABU
						,DTL.DTLABUDRH_ID
						,TPL.TPLD_KODE_FISIK
						,TCU.TCU_ID
						,DTLD.TR_DIST_LABU_DRH_TDLD_ID
						,TLD.TLABUDRH_NO_WO
						,TPL.REF_JENIS_DARAH_RJDRH_KODE
				ORDER BY TSP.TSPLD_ID
			) A
			JOIN (
				SELECT
					DTLD.DTLABUDRH_ID AS detail_id,
					DTLD.TRANS_LABU_DARAH_TLABUDRH_ID AS tlbd_id,
					DTLD.DTLABUDRH_KODE_LABU AS kode_labu,
					DTLD.TR_DIST_LABU_DRH_TDLD_ID AS distribusi_id,
					COALESCE(DTLD.DTLABUDRH_IS_RETUR,'0') AS is_retur,
					TO_CHAR(DTLD.DTLABUDRH_TGL_RETUR,'DD-MM-YYYY') AS tgl_retur,
					COALESCE(DTLD.TRANS_PLY_PASIEN_TPPAS_ID,0) AS tppas_id,
					COALESCE(TDLD.TDLD_IS_BATAL,'0') AS is_batal
				FROM DET_TRANS_LABU_DARAH DTLD
				LEFT JOIN TRANS_DISTRIBUSI_LABU_DARAH TDLD ON TDLD.TDLD_ID = DTLD.TR_DIST_LABU_DRH_TDLD_ID
				-- WHERE COALESCE(TDLD.TDLD_IS_BATAL,'0') = '0'
			) B ON A.NO_LABU = B.KODE_LABU
			LEFT JOIN TRANS_LABU_DARAH C ON C.TLABUDRH_NO_WO = A.TLABUDRH_NO_WO AND C.REF_JENIS_DARAH_RJDRH_KODE = A.REF_JENIS_DARAH_RJDRH_KODE
			LEFT JOIN REF_JENIS_DARAH D ON D.RJDRH_KODE = A.REF_JENIS_DARAH_RJDRH_KODE
			LEFT JOIN TRANS_DISTRIBUSI_LABU_DARAH E ON E.TDLD_NO_WO = C.TLABUDRH_NO_WO AND E.TDLD_ID = $idDistribusi
			LEFT JOIN MST_PRODUK_LABU_DARAH F ON F.REF_JENIS_DARAH_RJDRH_KODE = D.RJDRH_KODE
			INNER JOIN TRANS_PELAYANAN_PASIEN G ON G.TPPAS_ID = B.TPPAS_ID
			LEFT JOIN TRANS_RUANG_RAWAT H ON H.TRRWT_ID = G.TRANS_RUANG_RAWAT_TRRWT_ID
			LEFT JOIN TRANS_KUNJ_PASIEN I ON I.TKPAS_ID = C.TRANS_KUNJ_PASIEN_TKPAS_ID
			WHERE B.DISTRIBUSI_ID = $idDistribusi
			ORDER BY A.REF_JENIS_DARAH_RJDRH_KODE ASC) A");
		return $query;
	}

	public function loadMstRs() {
		$where = "";
		if (defined('MRS_ID')) {
			$where .= " AND mrs_id = ". MRS_ID;
		} else {
			$where .= " AND mrs_id = 1";
		}
		$query = $this->db->query("
            select mr.mrs_kode as kode_rs
				,mr.mrs_nama as nama_rs
				,mr.mrs_alamat as alamat_rs
				,mr.ref_kelurahan_rkl_kode as kode_kelurahan_rs
				,rk.rkl_nama as nama_kelurahan_rs
				,mr.mrs_telp1 as no_telp_1_rs
				,mr.mrs_telp2 as mo_telp_2_rs
				,mr.mrs_fax1 as no_fax_1_rs
				,mr.mrs_fax2 as no_fax_2_rs
				,mr.mrs_email as email_rs
				,mr.mrs_website as website_rs
				,mr.ref_jenis_rs_rjrs_kode as kode_jenis_rs
				,rjs.rjrs_nama as nama_jenis_rs
				,mr.ref_kelas_rs_rkrs_kode as kode_kelas_rs
				,mr.mrs_kota as nama_kota
				,mr.mrs_file_logo as logo_rs
				,mr.mrs_kode_institusi as kode_institusi
				,mr.mrs_nama_institusi as nama_institusi
				,mp.mppkrs_kode as kode_ppkrs
				,mp.mppkrs_nama as nama_ppkrs
			from mst_rs mr
			left join ref_kelurahan rk on rk.rkl_kode = mr.ref_kelurahan_rkl_kode
			left join ref_jenis_rs rjs on rjs.rjrs_kode = mr.ref_jenis_rs_rjrs_kode
			left join mst_ppkrs mp on mp.mppkrs_kode = mr.mrs_kode
			where COALESCE(mr.mrs_isaktif::text, '0') = '1' $where
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getUserLogin() {
		$this->db->select("MPG.MPG_NAMA AS mpg_nama");
		$this->db->where("MU.MU_USERID",$this->session->userdata('userid'));
		$this->db->join("MST_PEGAWAI MPG","MPG.MPG_KODE = MU.MST_PEG_MPG_KODE","LEFT");
		$query = $this->db->get("MST_USER MU");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getKunjunganPasien( $params = array() )
	{

		$where_inner = "";
		if (!empty($params['inputSearchTglRegAwal']) && !empty($params['inputSearchTglRegAkhir'])) {
		    $tglAwal  = $this->db->escape_str($params['inputSearchTglRegAwal']);
		    $tglAkhir = $this->db->escape_str($params['inputSearchTglRegAkhir']);
		    $where_inner .= " AND tkp.tkpas_tgl_reg::date BETWEEN TO_DATE('{$tglAwal}', 'DD-MM-YYYY') AND TO_DATE('{$tglAkhir}', 'DD-MM-YYYY')";
		}

		if (!empty($params['inputSearchNoReg'])) {
		    $noReg = $this->db->escape_str($params['inputSearchNoReg']);
		    $where_inner .= " AND tkp.tkpas_noreg = '{$noReg}'";
		}

		if (!empty($params['inputSearchPelayanan'])) {
		    $pelayanan = $this->db->escape_str($params['inputSearchPelayanan']);
		    $where_inner .= " AND tkp.ref_jenis_pelayanan_rjply_kode = '{$pelayanan}'";
		}

		$where_outer = "";
		if (!empty($params['inputSearchInstalasi'])) {
		    $instalasi = $this->db->escape_str(substr($params['inputSearchInstalasi'], 0, 4));
		    $where_outer .= " AND (
		        CASE
		            WHEN tkps.ref_jenis_pelayanan_rjply_kode = '" . JNS_PLY_JALAN . "' THEN mui.mins_kode
		            WHEN tkps.ref_jenis_pelayanan_rjply_kode = '" . JNS_PLY_INAP . "' THEN mr.msr_kode
		            WHEN tkps.ref_jenis_pelayanan_rjply_kode = '" . JNS_PLY_DARURAT . "' THEN mui.mins_kode
		            ELSE ''
		        END
		    ) LIKE '{$instalasi}%'";
		}

		if (!empty($params['inputSearchPoli'])) {
		    $poli = $this->db->escape_str($params['inputSearchPoli']);
		    $where_outer .= " AND (
		        CASE
		            WHEN tkps.ref_jenis_pelayanan_rjply_kode = '" . JNS_PLY_JALAN . "' THEN mui.mins_kode
		            WHEN tkps.ref_jenis_pelayanan_rjply_kode = '" . JNS_PLY_INAP . "' THEN mr.msr_kode
		            WHEN tkps.ref_jenis_pelayanan_rjply_kode = '" . JNS_PLY_DARURAT . "' THEN mui.mins_kode
		            ELSE ''
		        END
		    ) = '{$poli}'";
		}




		$query = $this->db->query("SELECT 
		    tkps.tkpas_id,
		    TO_CHAR(tkps.tkpas_tgl_reg, 'DD-MM-YYYY HH24:MI:SS') AS tgl_registrasi,
		    tkps.mpas_nama AS nama_pasien,
		    tkps.tkpas_noreg AS NOREG,
		    tkps.tkpas_nomr AS nomr,
		    tkps.rjply_nama AS jenis_pelayanan,
		    CASE
		        WHEN tkps.ref_jenis_pelayanan_rjply_kode = '" . JNS_PLY_JALAN . "' THEN mui.mins_nama
		        WHEN tkps.ref_jenis_pelayanan_rjply_kode = '" . JNS_PLY_INAP . "' THEN mr.msr_nama
		        WHEN tkps.ref_jenis_pelayanan_rjply_kode = '" . JNS_PLY_DARURAT . "' THEN mui.mins_nama
		        ELSE ''
		    END AS nama_ruang
		FROM (
		    SELECT
		        tkp.tkpas_id,
		        mpas.mpas_nama,
		        tkp.tkpas_noreg,
		        tkp.tkpas_nomr,
		        tkp.tkpas_tgl_reg,
		        tkp.mst_unit_instalasi_mins_kode,
		        tkp.ref_jenis_pelayanan_rjply_kode,
		        CASE tkp.ref_jenis_pelayanan_rjply_kode
		            WHEN '01' THEN 'Rawat Jalan'
		            WHEN '02' THEN 'Rawat Inap'
		            WHEN '03' THEN 'Gawat Darurat'
		            ELSE tkp.ref_jenis_pelayanan_rjply_kode
		        END AS rjply_nama,
		        (
		            SELECT MAX(trrwt_id)
		            FROM trans_ruang_rawat trr
		            JOIN mst_ruang mr2 ON mr2.msr_kode = trr.mst_ruang_msr_kode
		            WHERE trr.trans_kunj_pasien_tkpas_id = tkp.tkpas_id
		              AND COALESCE(trr.trrwt_isbatal, '0') = '0'
		        ) AS TRRWT_ID
		    FROM trans_kunj_pasien tkp
		    INNER JOIN mst_pasien mpas ON mpas.mpas_norm = tkp.tkpas_nomr
		    WHERE tkp.tkpas_isbatal = '0'
		      AND tkp.tkpas_nomr = '" . $this->db->escape_str($params['inputSearchNorm']) . "'
		      AND tkp.ref_jenis_pelayanan_rjply_kode IN ('" . JNS_PLY_JALAN . "','" . JNS_PLY_INAP . "','" . JNS_PLY_DARURAT . "')
		      {$where_inner}
		    ORDER BY tkp.tkpas_tgl_reg
		) tkps
		LEFT JOIN trans_kunj_pasien tkpu ON tkpu.tkpas_id = tkps.tkpas_id
		LEFT JOIN mst_unit_instalasi mui ON mui.mins_kode = tkps.mst_unit_instalasi_mins_kode
		LEFT JOIN mst_unit_instalasi mui2 ON mui2.mins_kode = SUBSTRING(tkps.mst_unit_instalasi_mins_kode FROM 1 FOR 2)
		LEFT JOIN trans_ruang_rawat trr3 ON trr3.trrwt_id = tkps.trrwt_id
		LEFT JOIN mst_ruang mr ON mr.msr_kode = trr3.mst_ruang_msr_kode
		LEFT JOIN mst_unit_instalasi mui3 ON mui3.mins_kode = mui.mins_parent
		WHERE tkpu.tkpas_isbatal = '0'
		{$where_outer}
		ORDER BY tkps.tkpas_tgl_reg ASC");
		return $query;
	}

	public function updateDataKunjungan( $params )
	{
		$getTkpasID = $this->getTppasIdByDistribusiId( $params['inputSearchIdDistribusi'] );
		if( !empty($getTkpasID) )
		{
			$this->db->trans_begin();
			foreach($getTkpasID as $tppas_id)
			{
				$this->db->set("trans_kunj_pasien_tkpas_id", $params['inputTkpasIdTujuan']);
				$this->db->set("tppas_noreg", $params['inputNoRegTujuan']);
				$this->db->where("tppas_id", $tppas_id);
				$this->db->update("trans_pelayanan_pasien");
			}

			if( $this->db->trans_status() === TRUE ){
				$this->db->trans_commit();
				return TRUE;
			}else{
				$this->db->trans_rollback();
				return FALSE;
			}
		}
	}

	public function getTppasIdByDistribusiId( $idDistribusi )
	{
		$query = $this->db->query("SELECT
			DISTINCT DTLD.TRANS_PLY_PASIEN_TPPAS_ID
		FROM DET_TRANS_LABU_DARAH DTLD WHERE DTLD.TR_DIST_LABU_DRH_TDLD_ID = '{$idDistribusi}'");

		$rowdata = array();
		foreach($query->result() as $row){
			$rowdata[] = $row->TRANS_PLY_PASIEN_TPPAS_ID;
		}

		return $rowdata;
	}

	public function checkDataTagihan( $idDistribusi )
	{
		$queryGetTppas = $this->db->query("SELECT DISTINCT
			TPP.TPPAS_ID,
			TTGH.TRANS_PLY_PASIEN_TPPAS_ID,
			TTGH.TTGH_TPBYR_NOBAYAR
		FROM DET_TRANS_LABU_DARAH DTLD 
		INNER JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_ID = DTLD.TRANS_PLY_PASIEN_TPPAS_ID
		LEFT JOIN TRANS_TAGIHAN TTGH ON TTGH.TRANS_PLY_PASIEN_TPPAS_ID = TPP.TPPAS_ID
		WHERE DTLD.TR_DIST_LABU_DRH_TDLD_ID = '{$idDistribusi}' ");

		$listTppasBlmBayar = array();
		$listTppasBayar = array();

		if($queryGetTppas->num_rows() > 0)
		{
			foreach($queryGetTppas->result() as $tppas)
			{

				if( !empty($tppas->TRANS_PLY_PASIEN_TPPAS_ID) )
				{
					if( empty($tppas->TTGH_TPBYR_NOBAYAR) )	{
						$listTppasBlmBayar[] = $tppas->TPPAS_ID;
					}else{
						$listTppasBayar[] = $tppas->TPPAS_ID;
					}	
				}
				else
				{
					$listTppasBlmBayar[] = $tppas->TPPAS_ID;
				}
					
			}


			if( count($listTppasBayar) > 0 ){
				$response = array("status" => true, "message" => "Data tagihan sudah dibayar. Tidak bisa ubah data kunjungan", $resp => $queryGetTppas->result());
				return $response;
			}

			if( count($listTppasBlmBayar) > 0 ){
				$response = array("status" => false, "message" => "ok", "tppas_tagihan" => $listTppasBlmBayar, $resp => $queryGetTppas->result());
				return $response;
			}
				
		}
		
	}

	public function deleteDataTagihan($idDistribusi)
	{
		$queryGetTppas = $this->db->query("SELECT DISTINCT
			TPP.TPPAS_ID,
			TTGH.TRANS_PLY_PASIEN_TPPAS_ID,
			TTGH.TTGH_TPBYR_NOBAYAR
		FROM DET_TRANS_LABU_DARAH DTLD 
		INNER JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_ID = DTLD.TRANS_PLY_PASIEN_TPPAS_ID
		INNER JOIN TRANS_TAGIHAN TTGH ON TTGH.TRANS_PLY_PASIEN_TPPAS_ID = TPP.TPPAS_ID
		WHERE DTLD.TR_DIST_LABU_DRH_TDLD_ID = '{$idDistribusi}' ");

		$dataTppasId = array();
		if($queryGetTppas->num_rows() > 0)
		{
			$this->db->trans_begin();
			foreach($queryGetTppas->result() as $tppas)
			{
				$this->db->where("trans_ply_pasien_tppas_id", $tppas->TPPAS_ID);
			 	$this->db->delete("TRANS_TAGIHAN");
			}

			if($this->db->trans_status() === TRUE)
			{
				$this->db->trans_commit();
				return TRUE;
			}
			else
			{
				$this->db->trans_rollback();
				return FALSE;
			}
		}
	}

	public function updateTppasNoreg($tppasId, $tkpasIdBaru, $noregBaru)
	{
		$this->db->trans_begin();
		$this->db->set("trans_kunj_pasien_tkpas_id", $tkpasIdBaru);
		$this->db->set("tppas_noreg", $noregBaru);
		$this->db->where("tppas_id", $tppasId);
		$this->db->update("trans_pelayanan_pasien");

		if($this->db->trans_status() === TRUE){
			$this->db->trans_commit();
			return TRUE;
		}else{
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	public function getDetailDistribusi($idDistribusi)
	{
		$query = $this->db->query("SELECT DISTINCT
			TO_CHAR(TKP.TKPAS_TGL_REG,'DD-MM-YYYY HH24:MI:SS') AS tg_reg,
			TPP.TPPAS_NOREG AS NOREG,
			COALESCE(MSR.MSR_NAMA,MINS.MINS_NAMA) AS nama_ruang,
			TPP.TRANS_KUNJ_PASIEN_TKPAS_ID AS TKPAS_ID
		FROM TRANS_PELAYANAN_PASIEN TPP 
		INNER JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
		LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TPP.TRANS_RUANG_RAWAT_TRRWT_ID
		LEFT JOIN MST_RUANG MSR ON MSR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
		LEFT JOIN MST_UNIT_INSTALASI MINS ON MINS.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
		WHERE TPP.TPPAS_ID IN(SELECT DTLD.TRANS_PLY_PASIEN_TPPAS_ID FROM DET_TRANS_LABU_DARAH DTLD
		INNER JOIN TRANS_DISTRIBUSI_LABU_DARAH TDLD ON TDLD.TDLD_ID = DTLD.TR_DIST_LABU_DRH_TDLD_ID
		WHERE TDLD.TDLD_ID = {$idDistribusi})");
		return $query;	
	}

}

/*
 * End of file trans_distribusi_model.php
 * Location: /application/modules/uptd/models/
 */