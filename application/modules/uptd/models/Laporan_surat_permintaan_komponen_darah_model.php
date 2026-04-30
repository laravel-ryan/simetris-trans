<?php

/**
 * @author yuridibp bejo
 */
class Laporan_surat_permintaan_komponen_darah_model extends MY_Model {

	public function __construct() {
		parent::__construct();
	}

	function cariLaporanModel($inputs = array()) {
        $where = "WHERE 1 = 1";
        $JAM_REQ = " ";
        $sudah = "(select count(*) from det_trans_labu_darah where trans_labu_darah_tlabudrh_id = tl.tlabudrh_id and dtlabudrh_is_retur = '0')";
        $all = "coalesce((select sum(coalesce(tld.tlabudrh_jumlah_permintaan, 0)) from trans_labu_darah tld where tld.trans_kunj_pasien_tkpas_id = tl.trans_kunj_pasien_tkpas_id), 0)";

        if($inputs['inputCariTglAwal'] != '' AND $inputs['inputCariTglAkhir'] != ''){
            $where .= " and tl.tlabudrh_tgl_req between to_date('".$inputs['inputCariTglAwal']."', 'DD-MM-YYYY HH24:MI') AND TO_DATE('".$inputs['inputCariTglAkhir']."', 'DD-MM-YYYY HH24:MI')";
        }

        if ($inputs['inputCariNoRm']) {
            $where .= " and tl.tlabudrh_nomr like '%" . $inputs['inputCariNoRm']."%'";
        }
        if ($inputs['inputCariGoldar']) {
            $where .= " and tl.ref_goldar_rgd_kode = '".$inputs['inputCariGoldar']."'";
        }
        if ($inputs['inputCariKomponen']) {
            $where .= " and tpp.mst_produk_mpro_kode = '" . $inputs['inputCariKomponen'] . "'";
        }


        if ($inputs['inputStatus']=='1') {
            $JAM_REQ .= "TO_CHAR(tl.tlabudrh_tgl_req, ' HH24:MI') AS JAM_REQ,";
            $where .= " and ".$all." > 0";
        }
        else if($inputs['inputStatus']=='2'){
            $JAM_REQ .= "TO_CHAR(tl.tlabudrh_tgl_req, ' HH24:MI') AS JAM_REQ,";
            $where .= " and ".$sudah." > 0";
        }
        else if($inputs['inputStatus']=='3'){
          $JAM_REQ .= "NULL AS JAM_REQ,";
            $where .= " and ".$all." - ".$sudah." > 0"; 
        }
            // $JAM_REQ .= "".$all." - ".$sudah." AS JUMLAH,";

        $query = $this->db->query("
        select
        to_char(tl.tlabudrh_tgl_req, 'dd-mm-yyyy') as tgl_req,
        to_char(tl.tlabudrh_tgl_req, ' hh24:mi') as jam_req,
        mr.msr_nama as bangsal,
        mp.mpas_norm as no_rm,
        mp.mpas_nama as nama,
        rk.rkls_nama as kelas,
        tl.tlabudrh_rhesus as rhesus,
        case when tl.tlabudrh_rhesus = '2' then 'negatif' else 'positif' end as rhesus,
        rg.rgd_nama as goldar,
        tl.tlabudrh_pengambil as pengambil,
        coalesce(mpro.mpro_nama, rjd.rjdrh_nama) as komponen,
        tpp.mst_produk_mpro_kode as kode_jenisdarah,
        tl.tlabudrh_jumlah_permintaan as jumlah_permintaan,
        (select count(*) from det_trans_labu_darah where trans_labu_darah_tlabudrh_id = tl.tlabudrh_id and dtlabudrh_is_retur = '0') as jumlah_diterima
        from trans_labu_darah tl
        left join trans_pelayanan_pasien tpp on tpp.tppas_id = tl.tlabudrh_tppas_id
        left join mst_produk mpro on mpro.mpro_kode = tpp.mst_produk_mpro_kode
        left join trans_ruang_rawat trr on trr.trrwt_id = tl.trans_ruang_rawat_trrwt_id
        left join mst_ruang mr on mr.msr_kode = trr.mst_ruang_msr_kode
        left join mst_pasien mp on mp.mpas_norm = tl.tlabudrh_nomr--tpp.tppas_nomr
        left join ref_kelas rk on rk.rkls_kode = trr.ref_kelas_rkls_kode
        left join ref_goldar rg on rg.rgd_kode = tl.ref_goldar_rgd_kode
        left join ref_jenis_darah rjd on rjd.rjdrh_kode = tl.ref_jenis_darah_rjdrh_kode
        $where
        and coalesce(tl.tlabudrh_isbatal, '0') = '0'");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

}

/*
 * End of file laporan_registrasi_pendonor_model.php
 * Location: /application/modules/uptd/models/
 */