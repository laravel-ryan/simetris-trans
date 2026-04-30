<?php

class Reg_rawat_jalan_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        // $this->db = $this->load->database('registrasi', TRUE);
    }

    public function getNoUrutDokter($param=array()) {
        $ret = 0;
        if (!empty($param['id_kunjungan'])) {
            $this->db->select('tkpas_no_urut_dokter as no_urut');
            $this->db->where('tkpas_id',$param['id_kunjungan']);
            $res = $this->db->get('trans_kunj_pasien')->row();

            $ret = !empty($res->NO_URUT) ? $res->NO_URUT : 0;
        }
        return $ret;
    }

    public function getListInstalasiDivisi()
    {
        $res = array();
        $sql = "select
                trim(mins.mins_nama||' - '||mdp.mdply_nama) as text,
                mdp.mdply_kode as kode,
                mdp.mst_unit_ins_mins_kode as kode_poliklinik,
                mdp.mdply_kode_jkn as kode_divisi_jkn,
                mins.mins_parent as kode_parent_poliklinik,
                mins.mins_max_regirj_with_reservasi as max_reg_reservasi
            from mst_divisi_pelayanan mdp
            join mst_unit_instalasi mins on mins.mins_kode = mdp.mst_unit_ins_mins_kode
            where mdp.mdply_isaktif = 1
            and mdp.mst_unit_ins_mins_kode like '01%'
            and mins.mins_isaktif = 1
            order by mins.mins_nama asc, mdp.mdply_nama asc";
        $res = $this->db->query($sql)->result();

        return $res;
    }

    public function getKodeDivisiBPJS($kode='')
    {
        $this->db->select('mdply_kode_jkn as kode_divisi_jkn');
        $this->db->where('mdply_kode',$kode);
        $this->db->where('mdply_isaktif','1');
        $res = $this->db->get('mst_divisi_pelayanan')->row();

        $ret = !empty($res->kode_divisi_jkn) ? $res->kode_divisi_jkn : '';
        return $ret;
    }

    public function getRequestConsentData($param=array()) {
        $res = array();
        if (!empty($param['id_kunjungan'])) {
            $sql = "select
                        tkp.tkpas_id as id,
                        to_char(tkp.tkpas_tgl_reg, 'DD MONTH YYYY','nls_date_language = INDONESIAN') as tgl_registrasi,
                        mp.mpas_nama as nama,
                        mp.mpas_alamat as alamat,
                        trim(rkl.rkl_nama||', '||rkc.rkc_nama||', '||rko.rko_nama||', '||rpr.rpr_nama||' '||mp.mpas_kodepos) as wilayah,
                        rp.rpk_nama as pekerjaan,
                        mp.mpas_notelp as notelp,
                        mp.mpas_norm as norm
                    from trans_kunj_pasien tkp
                    join mst_pasien mp on mp.mpas_norm = tkp.tkpas_nomr
                    left join ref_pekerjaan rp on rp.rpk_kode = mp.ref_pekerjaan_rpk_kode
                    left join ref_kelurahan rkl on rkl.rkl_kode = mp.ref_kelurahan_rkl_kode
                    left join ref_kecamatan rkc on rkc.rkc_kode = mp.ref_kecamatan_rkc_kode
                    left join ref_kotakab rko on rko.rko_kode = mp.ref_kotakab_rko_kode
                    left join ref_propinsi rpr on rpr.rpr_kode = mp.ref_propinsi_rpr_kode
                    where tkp.tkpas_id = ".$param['id_kunjungan'];
            $res = $this->db->query($sql)->row();
        }

        return $res;
    }

    public function getKunjunganBPJSTerakhir($param=array()) {
        $where = (!empty($param['no_rujukan'])) ? " and tkp.tkpas_nosurat = '".$param['no_rujukan']."' " : '';
        $where .= (!empty($param['jenis_pelayanan'])) ? " and tkp.ref_jenis_pelayanan_rjply_kode = '".$param['jenis_pelayanan']."' " : " and tkp.ref_jenis_pelayanan_rjply_kode in ('01','02','03') ";
        $where .= (!empty($param['not_noreg'])) ? " and tkp.tkpas_noreg != '".$param['not_noreg']."' " : '';
        $sql = "select tcbyr_nomr, tcb.tcbyr_noreg as noreg,
                    tcb.tcbyr_nosjp as sep,
                    tkp.tkpas_nosurat as no_rujukan,
                    to_char(tkp.tkpas_tgl_reg,'YYYY-MM-DD') as tgl_registrasi,
                    tkp.mst_pegawai_mpg_kode as kode_dokter
                from trans_cara_bayar tcb
                inner join trans_kunj_pasien tkp on tkp.tkpas_id = tcb.trans_kunj_pasien_tkpas_id and tkp.tkpas_isbatal = '0'
                where tcbyr_nomr = '".$param['norm']."'
                    $where
                    and tcb.tcbyr_jns_bayar = '04.06'
                    and tcb.tcbyr_nosjp is not null
                    and tcb.tcbyr_nosjp not like 'RSS%'
                order by tkp.tkpas_id desc";
        if(!empty($param['result_list'])){
            $res = $this->db->query($sql)->result();
        }else{
            $res = $this->db->query($sql)->row();
        }
        return $res;
    }

    public function getParamUpdateSEP($param=array()) {
        $res = array();
        if (!empty($param['no_sep'])) {
            $sql = "select mpas.mpas_notelp as nohp, tkp.tkpas_nomr as norm, tkp.tkpas_micd10_kode_perujuk as diagnosa_awal from trans_cara_bayar tcb
                    inner join trans_kunj_pasien tkp on tkp.tkpas_id = tcb.trans_kunj_pasien_tkpas_id and tkp.tkpas_isbatal = '0'
                    inner join mst_pasien mpas on mpas.mpas_norm = tkp.tkpas_nomr
                    where tcb.tcbyr_nosjp = '".$param['no_sep']."'";
            $res = $this->db->query($sql)->row();
        }
        return $res;
    }

    public function setStatusFinger($param=array()) {
        if (!empty($param['kunj_id']) && isset($param['status'])) {
            $this->db->set('tkpas_is_finger',$param['status']);
            $this->db->where('tkpas_id',$param['kunj_id']);
            $this->db->update('trans_kunj_pasien');
        }
    }

    public function getParamTambahAntreanOnline($param=array()) {
        $res = array('status'=>0);
        if (!empty($param['tkpas_id']) || !empty($param['kode_booking'])) {
            $where = !empty($param['kode_booking']) ? "where tkp.tkpas_kode_booking = '".$param['kode_booking']."'" : '';
            $where = !empty($param['tkpas_id']) ? "where tkp.tkpas_id = '".$param['tkpas_id']."'" : $where;
            $sql2 = "SELECT
                    (CASE WHEN TKP.TKPAS_IS_SISTEM = 2 THEN 1 ELSE 0 END) AS IS_PASIEN_BARU,
                    (CASE WHEN TKP.TKPAS_KODE_BOOKING IS NOT NULL THEN TKP.TKPAS_KODE_BOOKING ELSE TO_CHAR(TKP.TKPAS_TGL_REG,'YYMMDD')||MINS.MINS_KODE||MP.MPAS_NORM END) AS KODEBOOKING,
                    (CASE WHEN TCB.TCBYR_JNS_BAYAR = '04.06' THEN 'JKN' ELSE 'NON JKN' END) JENISPASIEN,
                    (CASE WHEN TCB.TCBYR_JNS_BAYAR = '04.06' THEN TCB.TCBYR_NOPST ELSE '' END) AS NOMORKARTU,
                    MP.MPAS_NOIDENT AS NIK,
                    MP.MPAS_NOTELP AS NOHP,
                    MDB.MDBPJS_SPESIALISASI_BPJS AS KODEPOLI,
                    MINS.MINS_NAMA AS NAMAPOLI,
                    MINS.MINS_KODE AS KODEPOLIRS,
                    MPG.MPG_KODE AS KODEDOKTERRS,
                    TO_CHAR(TKP.TKPAS_TGL_REG,'DD-MM-YYYY') AS TANGGALPERIKSA_DMY,
                    0 AS PASIENBARU,
                    MP.MPAS_NORM AS NORM,
                    TO_CHAR(TKP.TKPAS_TGL_REG,'YYYY-MM-DD') AS TANGGALPERIKSA,
                    TO_CHAR(TKP.TKPAS_TGL_REG,'YYYY-MM-DD HH24:MI:SS') AS TANGGALJAMPERIKSA,
                    TO_CHAR(TKP.TKPAS_TGL_ANTRIAN,'YYYY-MM-DD HH24:MI:SS') AS TANGGALJAMANTREAN,
                    MDB.MDBPJS_KODE_BPJS AS KODEDOKTER,
                    TRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) NAMADOKTER,
                    (SELECT TO_CHAR(MPDKR_JAM_AWAL,'HH24:MI')||'-'||TO_CHAR(MPDKR_JAM_AKHIR,'HH24:MI') JAMPRAKTEK
                        FROM MST_PRAKTEK_DOKTER
                        WHERE MST_INSTALASI_MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE AND MST_PEG_MPG_KODE = MPG.MPG_KODE
                        AND UPPER(MPDKR_HARI) =
                        (SELECT UPPER(RHARI_NAMA) FROM REF_HARI WHERE RHARI_KODE_DB = TO_CHAR(TKP.TKPAS_TGL_REG,'D'))
                        AND SYSDATE BETWEEN NVL(MPDKR_TGL_MULAI,TKP.TKPAS_TGL_REG-1) AND NVL(MPDKR_TGL_AKHIR,TKP.TKPAS_TGL_REG+1)
                        AND MPDKR_ISAKTIF = 1 AND ROWNUM = 1
                    ) AS JAMPRAKTEK,
                    (CASE WHEN
                        (SELECT MPPKRS.REF_JENIS_PPK_RJPPK_KODE FROM MST_PPKRS MPPKRS WHERE MPPKRS.MPPKRS_KODE = TKP.MST_PPKRS_MPPKRS_KODE) = 1
                    THEN 4 ELSE 1 END) AS JENISKUNJUNGAN,
                    (CASE WHEN TCB.TCBYR_JNS_BAYAR = '04.06' THEN TKP.TKPAS_NOSURAT ELSE '' END) NOMORREFERENSI,
                    TKP.TKPAS_NO_URUT_DOKTER AS ANGKAANTREAN,
                    TKP.TKPAS_NO_URUT_DOKTER||'-'||NVL(TKP.TKPAS_SHIFT,1) AS NOMORANTREAN,
                    ((TKP.TKPAS_TGL_REG-TO_DATE('01/01/1970','MM/DD/YYYY'))*24*60*60*1000) - (6*3600000) AS ESTIMASIDILAYANI,
                    (50-(SELECT MAX(TKPAS_NO_URUT_DOKTER) FROM TRANS_KUNJ_PASIEN TKPX WHERE TKPX.MST_UNIT_INSTALASI_MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE AND TKPX.MST_PEGAWAI_MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE)) AS SISAKUOTAJKN,
                    50 AS KUOTAJKN,
                    (50-(SELECT MAX(TKPAS_NO_URUT_DOKTER) FROM TRANS_KUNJ_PASIEN TKPX WHERE TKPX.MST_UNIT_INSTALASI_MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE AND TKPX.MST_PEGAWAI_MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE)) AS SISAKUOTANONJKN,
                    50 AS KUOTANONJKN
                FROM TRANS_KUNJ_PASIEN TKP
                INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE
                INNER JOIN MST_UNIT_INSTALASI MINS ON MINS.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
                INNER JOIN TRANS_CARA_BAYAR TCB ON TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID AND TCB.TCBYR_NO_URUT = 1
                INNER JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
                INNER JOIN MAP_DOKTER_BPJS MDB ON MDB.MST_PEGAWAI_MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE AND MDB.MDBPJS_ISAKTIF = 1 AND MDB.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
                $where";

            $res = $this->db->query($sql2)->row();

            if (!empty($res)) {
                $tgl_jam_periksa = $this->countJamPeriksa($res->TANGGALPERIKSA_DMY,$res->KODEPOLIRS,$res->ANGKAANTREAN,$res->KODEDOKTERRS);
                date_default_timezone_set(DEFAULT_TIMEZONE);
                $res->ESTIMASIDILAYANI = 1000 * strtotime($tgl_jam_periksa['jam_periksa']);
                $res->TGL_JAM_DILAYANI = $tgl_jam_periksa;
            }
        }

        return $res;
    }

    public function getParamTambahAntreanOnlineSebelumCreateSEP($param=array())
    {
        $kode_poli = !empty($param['dataRS']['kodePoli']) ? $param['dataRS']['kodePoli'] : '';
        $tgl_sep = !empty($param['tglSep']) ? $param['tglSep'] : '';
        $kode_dokter_bpjs = !empty($param['dpjpLayan']) ? $param['dpjpLayan'] : '';
        $nomor_peserta_bpjs = !empty($param['noKartu']) ? $param['noKartu'] : '';
        $norm = !empty($param['noMR']) ? $param['noMR'] : '';
        $no_rujukan = !empty($param['rujukan']['noRujukan']) ? $param['rujukan']['noRujukan'] : '';
        $res = array();
	
		// $res = $this->db->query("select count(*) as kunjungan_rujukan_ke from trans_kunj_pasien where tkpas_nosurat = '$no_rujukan'")->row();
        $cek = $this->db->query("select count(*) as jumlah_kodebooking_terkirim from log_kirim_antrol where lka_no_peserta = '$nomor_peserta_bpjs' and lka_insertdate > trunc(sysdate)")->row();

        if ($cek->JUMLAH_KODEBOOKING_TERKIRIM == 0) {
            $cek_kode_dokter_reservasi_tgl_sep = $this->db->query("select mst_pegawai_mpg_kode as kode_dokter from trans_reservasi where trsv_nomr = '$norm' and mst_unit_instalasi_mins_kode = '$kode_poli' and to_char(trsv_tgl_rencana,'YYYY-MM-DD') = '$tgl_sep' and trsv_isbatal = '0'")->row();

            if (!empty($cek_kode_dokter_reservasi_tgl_sep->KODE_DOKTER)) {
                $kode_dokter_rs = "'".$cek_kode_dokter_reservasi_tgl_sep->KODE_DOKTER."'";
            } else {
                $kode_dokter_rs = "(select mst_pegawai_mpg_kode from map_dokter_bpjs where mdbpjs_kode_bpjs = '$kode_dokter_bpjs' and mdbpjs_isaktif = 1 and rownum = 1)";
            }

            if (!empty($kode_poli) && !empty($tgl_sep)) {
                $res = $this->cekJadwalDokterHariIni($param);
                if (empty($res) && !empty($param['dataRS']['kodeDokter'])) {
                    $param['dataRS']['gunakanDataRS'] = TRUE;
                    $res = $this->cekJadwalDokterHariIni($param);
                }

                if (!empty($res)) {
                    $reservasi_pribadi = $this->db->query("select trsv_shift as sesi, trsv_urut_dokter as urutan from trans_reservasi where trsv_nomr = '$norm' and mst_unit_instalasi_mins_kode = '$kode_poli' and to_char(trsv_tgl_rencana,'YYYY-MM-DD') = '$tgl_sep' and trsv_isbatal = '0'")->row();
                    $kunjungan = $this->db->query("select max(tkpas_shift) as sesi, max(nvl(tkpas_no_urut_dokter,0))+1 as urutan from trans_kunj_pasien where mst_unit_instalasi_mins_kode = '$kode_poli' and mst_pegawai_mpg_kode = $kode_dokter_rs
                        and to_char(tkpas_tgl_reg,'YYYY-MM-DD') = '$tgl_sep'")->row();
                    $reservasi = $this->db->query("select max(trsv_shift) as sesi, max(nvl(trsv_urut_dokter,0))+1 as urutan from trans_reservasi where trsv_nomr = '$norm' and mst_unit_instalasi_mins_kode = '$kode_poli' and to_char(trsv_tgl_rencana,'YYYY-MM-DD') = '$tgl_sep' and trsv_isbatal = '0'")->row();
                    $divisi = $this->db->query("select max(tdp_shift) as sesi, max(nvl(tdp.tdp_no_urut_dokter,0))+1 as urutan from trans_divisi_pasien tdp
                        where tdp.tdp_is_batal = '0'
                        and tdp.mst_pegawai_mpg_kode = $kode_dokter_rs
                        and to_char(tdp.tdp_insertdate,'YYYY-MM-DD') = '$tgl_sep'
                        and tdp.mst_div_ply_mdply_kode in (select mdply_kode from mst_divisi_pelayanan where mst_unit_ins_mins_kode = '$kode_poli')")->row();

                    if (!empty($reservasi_pribadi->URUTAN)) {
                        $nomor_antrean = $reservasi_pribadi->URUTAN;
                        $sesi_antrean = $reservasi_pribadi->SESI;
                    } else {
                        $nomor_antrean = $kunjungan->URUTAN;
                        $nomor_antrean = ($reservasi->URUTAN > $nomor_antrean) ? $reservasi->URUTAN : $nomor_antrean;
                        $nomor_antrean = ($divisi->URUTAN > $nomor_antrean) ? $divisi->URUTAN : $nomor_antrean;

                        $sesi_antrean = $kunjungan->SESI;
                        $sesi_antrean = ($reservasi->SESI > $sesi_antrean) ? $reservasi->SESI : $sesi_antrean;
                        $sesi_antrean = ($divisi->SESI > $sesi_antrean) ? $divisi->SESI : $sesi_antrean;
                    }

                    $tgl_jam_periksa = $this->countJamPeriksa($res->TANGGALPERIKSA_DMY,$res->KODEPOLIRS,$nomor_antrean,$res->KODEDOKTERRS);
                    date_default_timezone_set(DEFAULT_TIMEZONE);
                    $res->ESTIMASIDILAYANI = 1000 * strtotime($tgl_jam_periksa['jam_periksa']);
                    $res->TGL_JAM_DILAYANI = $tgl_jam_periksa;
                    $res->ANGKAANTREAN = $nomor_antrean;
                    $res->NOMORANTREAN = $nomor_antrean.'-'.$sesi_antrean;
    				$rujukan = $this->db->query("select count(*) as total from trans_kunj_pasien where tkpas_nosurat = '$no_rujukan'")->row();
    				$res->KUNJUNGAN_RUJUKAN_KE = !empty($rujukan->TOTAL) ? $rujukan->TOTAL : 0;
                }
            }
        }

        return $res;
    }

    public function cekJadwalDokterHariIni($param=array())
    {
        $kode_poli = !empty($param['dataRS']['kodePoli']) ? $param['dataRS']['kodePoli'] : '';
        $tgl_sep = !empty($param['tglSep']) ? $param['tglSep'] : '';
        $kode_dokter_bpjs = !empty($param['dpjpLayan']) ? $param['dpjpLayan'] : '';
        $nomor_peserta_bpjs = !empty($param['noKartu']) ? $param['noKartu'] : '';
        $norm = !empty($param['noMR']) ? $param['noMR'] : '';
        $no_rujukan = !empty($param['rujukan']['noRujukan']) ? $param['rujukan']['noRujukan'] : '';
        $res = array();

        $cek_kode_dokter_reservasi_tgl_sep = $this->db->query("select mst_pegawai_mpg_kode as kode_dokter from trans_reservasi where trsv_nomr = '$norm' and mst_unit_instalasi_mins_kode = '$kode_poli' and to_char(trsv_tgl_rencana,'YYYY-MM-DD') = '$tgl_sep' and trsv_isbatal = '0'")->row();
        if (!empty($cek_kode_dokter_reservasi_tgl_sep->KODE_DOKTER)) {
            $kode_dokter_rs = "'".$cek_kode_dokter_reservasi_tgl_sep->KODE_DOKTER."'";
        } elseif (!empty($param['dataRS']['kodeDokter']) && !empty($param['dataRS']['gunakanDataRS']) && $param['dataRS']['gunakanDataRS'] == TRUE) {
            $kode_dokter_rs = "'".$param['dataRS']['kodeDokter']."'";
        } else {
            $kode_dokter_rs = "(select mst_pegawai_mpg_kode from map_dokter_bpjs where mdbpjs_kode_bpjs = '$kode_dokter_bpjs' and mdbpjs_isaktif = 1 and rownum = 1)";
        }

        $sql = "select 
                (select max(trsv_id) from trans_reservasi
                        where mst_unit_instalasi_mins_kode = '$kode_poli'
                        and trsv_isbatal = '0'
                        and trsv_nopst = '$nomor_peserta_bpjs'
                        and mst_pegawai_mpg_kode = $kode_dokter_rs
                        and trsv_isbatal = '0'
                        and to_char(trsv_tgl_rencana, 'YYYY-MM-DD') = '$tgl_sep') as kode_booking,
                pegawai.*,
                mdp.mdply_nama as nama_divisi,
            (select mins_nama from mst_unit_instalasi where mins_kode = '$kode_poli') as namapoli,
            '$kode_poli' as kodepolirs,
            (select mpas_noident from mst_pasien where mpas_norm  = '$norm') as nik_pasien,
            $kode_dokter_rs as kodedokterrs,
            to_char(to_date('$tgl_sep', 'YYYY-MM-DD'),'DD-MM-YYYY') as tanggalperiksa_dmy,
            (
                select count(*) as terdaftar from (
                    select trsv_nomr as norm from trans_reservasi
                        where mst_unit_instalasi_mins_kode = '$kode_poli'
                        and mst_pegawai_mpg_kode = $kode_dokter_rs
                        and trsv_isbatal = '0'
                        and to_char(trsv_tgl_rencana, 'YYYY-MM-DD') = '$tgl_sep'
                    union
                    select tdp.tdp_nomr as norm from trans_divisi_pasien tdp
                        join mst_divisi_pelayanan mdp on mdp.mdply_kode = tdp.mst_div_ply_mdply_kode
                        where tdp_is_batal = '0'
                        and mdp.mst_unit_ins_mins_kode = '$kode_poli'
                        and tdp.mst_pegawai_mpg_kode = $kode_dokter_rs
                        and to_char(tdp.tdp_tanggal_dirujuk, 'YYYY-MM-DD') = '$tgl_sep'
                )
            ) as terdaftar
            from
            (
                select
                    (case when b.nama is null then a.nama else b.nama end) as namadokter,
                    (case when b.mst_peg_mpg_kode is null then a.mst_peg_mpg_kode else b.mst_peg_mpg_kode end) as mpg_kode,
                    (case when a.jam_awal is null then b.jam_awal else a.jam_awal end) as jam_awal,
                    (case when a.jam_akhir is null then b.jam_akhir else a.jam_akhir end) as jam_akhir,
                    (case when a.jam_awal is null then b.jam_awal else a.jam_awal end) ||'-'||(case when a.jam_akhir is null then b.jam_akhir else a.jam_akhir end) as jampraktek,
                    (case when a.kuota is null then b.kuota else a.kuota end) as kuota,
                    nvl((case when a.kuota_online is null then b.kuota_online else a.kuota_online end),0) as kuota_online,
                    b.kode_divisi
                from (
                    select
                        (mpg_gelar_depan || ' ' || mpg_nama || ' ' || mpg_gelar_belakang) as nama,
                        tpd.mst_peg_mpg_kode,
                        to_char(tpd.tpdkr_jam_awal,'HH24:MI') as jam_awal,
                        to_char(tpd.tpdkr_jam_akhir,'HH24:MI') as jam_akhir,
                        tpd.tpdkr_kuota as kuota,
                        tpd.tpdkr_kuota_online as kuota_online
                    from trans_praktek_dokter  tpd
                    join mst_pegawai mp on mp.mpg_kode = tpd.mst_peg_mpg_kode and mp.mpg_isaktif = 1
                    where tpdkr_tgl = to_date('$tgl_sep', 'YYYY-MM-DD')
                    and tpd.mst_instalasi_mins_kode = '$kode_poli'
                ) a
                right join
                (
                    select
                        (mpg_gelar_depan || ' ' || mpg_nama || ' ' || mpg_gelar_belakang) as nama, 
                        mpd.mst_peg_mpg_kode,
                        to_char(mpd.mpdkr_jam_awal,'hh24:mi') as jam_awal,
                        to_char(mpd.mpdkr_jam_akhir,'hh24:mi') as jam_akhir,
                        to_char(mpd.mpdkr_jam_awal,'hh24:mi')||'-'||to_char(mpd.mpdkr_jam_akhir,'hh24:mi') as jampraktek,
                        mpd.mpdkr_kuota as kuota,
                        mpd.mpdkr_kuota_online as kuota_online,
                        mpd.mst_div_ply_mdply_kode as kode_divisi
                    from mst_praktek_dokter mpd
                    join ref_hari rh on rh.rhari_nama = upper(mpd.mpdkr_hari)
                    join mst_pegawai mp on mp.mpg_kode = mpd.mst_peg_mpg_kode and mp.mpg_isaktif = 1
                    where mpd.mpdkr_isaktif = 1
                    and to_char(to_date('$tgl_sep', 'yyyy-mm-dd'), 'd') = rh.rhari_kode_db
                    and to_date('$tgl_sep', 'yyyy-mm-dd') between nvl(mpd.mpdkr_tgl_mulai,to_date('20210101','yyyymmdd')) and nvl(mpd.mpdkr_tgl_akhir,sysdate+90)
                    and mpd.mst_instalasi_mins_kode = '$kode_poli'
                ) b
                on a.mst_peg_mpg_kode = b.mst_peg_mpg_kode
                union
                select
                    (mpg_gelar_depan || ' ' || mpg_nama || ' ' || mpg_gelar_belakang) as nama,
                    tpd.mst_peg_mpg_kode,
                    to_char(tpd.tpdkr_jam_awal,'hh24:mi') as jam_awal,
                    to_char(tpd.tpdkr_jam_akhir,'hh24:mi') as jam_akhir,
                    to_char(tpd.tpdkr_jam_awal,'hh24:mi')||'-'||to_char(tpd.tpdkr_jam_akhir,'hh24:mi') as jampraktek,
                    nvl(tpd.tpdkr_kuota,0) as kuota,
                    nvl(tpd.tpdkr_kuota_online,0) as kuota_online,
                    (select mst_div_ply_mdply_kode from mst_praktek_dokter where mst_peg_mpg_kode = mp.mpg_kode and mst_instalasi_mins_kode = '$kode_poli' and mpdkr_isaktif = 1 and rownum = 1) as kode_divisi
                from trans_praktek_dokter  tpd
                join mst_pegawai mp on mp.mpg_kode = tpd.mst_peg_mpg_kode and mp.mpg_isaktif = 1
                where tpdkr_tgl = to_date('$tgl_sep', 'yyyy-mm-dd')
                and tpd.mst_instalasi_mins_kode = '$kode_poli'
                minus
                select
                    (mpg_gelar_depan || ' ' || mpg_nama || ' ' || mpg_gelar_belakang) as nama,
                    tpd.mst_peg_mpg_kode,
                    to_char(tpd.tpdkr_jam_awal,'hh24:mi') as jam_awal,
                    to_char(tpd.tpdkr_jam_akhir,'hh24:mi') as jam_akhir,
                    to_char(tpd.tpdkr_jam_awal,'hh24:mi')||'-'||to_char(tpd.tpdkr_jam_akhir,'hh24:mi') as jampraktek,
                    nvl(tpd.tpdkr_kuota,0) as kuota,
                    nvl(tpd.tpdkr_kuota_online,0) as kuota_online,
                    (select mst_div_ply_mdply_kode from mst_praktek_dokter where mst_peg_mpg_kode = mp.mpg_kode and mst_instalasi_mins_kode = '$kode_poli' and mpdkr_isaktif = 1 and rownum = 1) as kode_divisi
                from trans_praktek_dokter  tpd
                join mst_pegawai mp on mp.mpg_kode = tpd.mst_peg_mpg_kode and mp.mpg_isaktif = 1
                where tpdkr_tgl = to_date('$tgl_sep', 'yyyy-mm-dd')
                and tpd.ref_stat_dok_rsd_kode = 2
                and tpd.mst_instalasi_mins_kode = '$kode_poli'
            ) pegawai
            inner join trans_sip_dokter tsd on tsd.mst_pegawai_mpg_kode = pegawai.mpg_kode and tsd.tsd_is_aktif = 1 and to_date('$tgl_sep', 'yyyy-mm-dd') between tsd.tsd_tgl_awal and tsd.tsd_tgl_akhir
            left join mst_divisi_pelayanan mdp on mdp.mdply_kode = pegawai.kode_divisi
            where pegawai.kode_divisi is not null
            and pegawai.mpg_kode = $kode_dokter_rs";
        $res = $this->db->query($sql)->row();

        return $res;
    }

    public function countJamPeriksa($tgl_awal = '', $instalasi = '', $no_urut = '1', $kode_dokter = '')
    {
        date_default_timezone_set("Asia/Bangkok");
        $ret = array('tgl_periksa' => $tgl_awal, 'jam_periksa' => '');
        $array_tgl = explode(" ", $tgl_awal);
        $kuota_per_jam_jadwal = 0;
        if (!empty($kode_dokter)) {
            //cari kuota per jam di jadwal dokter
            $kuota_jadwal_dokter = $this->db->query("select tpd.tpdkr_kuota_per_jam as kuota_per_jam, to_char(tpdkr_jam_awal,'HH24:MI') as jam_awal from trans_praktek_dokter tpd
                                                where
                                                tpd.mst_peg_mpg_kode = '$kode_dokter'
                                                and tpd.mst_instalasi_mins_kode = '$instalasi'
                                                and to_char(tpd.tpdkr_tgl,'DD-MM-YYYY') = '" . $array_tgl[0] . "'")->row();

            if (!empty($kuota_jadwal_dokter->KUOTA_PER_JAM)) {
                $kuota_per_jam_jadwal = $kuota_jadwal_dokter->KUOTA_PER_JAM;
                $jam_awal_jadwal = !empty($kuota_jadwal_dokter->JAM_AWAL) ? $kuota_jadwal_dokter->JAM_AWAL : '';
            } else {
                $kuota_jadwal_dokter = $this->db->query("select mpd.mpdkr_kuota_per_jam as kuota_per_jam, to_char(mpdkr_jam_awal,'HH24:MI') as jam_awal from mst_praktek_dokter mpd
                                                left join ref_hari rh on lower(rh.rhari_nama) = lower(mpd.mpdkr_hari)
                                                where mpd.mst_instalasi_mins_kode = '$instalasi'
                                                and mpd.mpdkr_isaktif = 1
                                                and rh.rhari_kode_db = to_char(to_date('" . $array_tgl[0] . "', 'DD-MM-YYYY'),'D')
                                                and to_date('" . $array_tgl[0] . "', 'DD-MM-YYYY') between nvl(mpd.mpdkr_tgl_mulai,to_date('20210101','YYYYMMDD')) and nvl(mpd.mpdkr_tgl_akhir,sysdate+90)
                                                and mpd.mst_peg_mpg_kode = '$kode_dokter'")->row();
                $kuota_per_jam_jadwal = !empty($kuota_jadwal_dokter->KUOTA_PER_JAM) ? $kuota_jadwal_dokter->KUOTA_PER_JAM : 0;
                $jam_awal_jadwal = !empty($kuota_jadwal_dokter->JAM_AWAL) ? $kuota_jadwal_dokter->JAM_AWAL : '';
            }
        }
        
        $tgl_awal = $tgl_awal . ' ' . $jam_awal_jadwal;

        $sql = "select skpd_kuota_perjam from set_kuota_perjam_dokter
                where mst_unit_instalasi_mins_kode = '$instalasi'
                and sysdate between skpd_tgl_awal and skpd_tgl_akhir";
        $res = $this->db->query($sql)->row();
        if (!empty($res->SKPD_KUOTA_PERJAM)) {
            $kuota_per_jam = $res->SKPD_KUOTA_PERJAM;
        } else {
            $sql = "select skpd_kuota_perjam from set_kuota_perjam_dokter
                where mst_unit_instalasi_mins_kode = substr('$instalasi',0,4)
                and sysdate between skpd_tgl_awal and skpd_tgl_akhir";
            $res = $this->db->query($sql)->row();

            if (!empty($res->SKPD_KUOTA_PERJAM)) {
                $kuota_per_jam = $res->SKPD_KUOTA_PERJAM;
            } else {
                $sql = "select skpd_kuota_perjam from set_kuota_perjam_dokter
                    where mst_unit_instalasi_mins_kode = substr('$instalasi',0,2)
                    and sysdate between skpd_tgl_awal and skpd_tgl_akhir";
                $res = $this->db->query($sql)->row();

                if (!empty($res->SKPD_KUOTA_PERJAM)) {
                    $kuota_per_jam = $res->SKPD_KUOTA_PERJAM;
                } else {
                    $kuota_per_jam = 0;
                }
            }
        }

        if ($kuota_per_jam > 0 || $kuota_per_jam_jadwal > 0) {
            $kuota_per_jam = !empty($kuota_per_jam_jadwal) ? $kuota_per_jam_jadwal : $kuota_per_jam;
            $minutes_to_add = round(60 / intval($kuota_per_jam)) * ($no_urut - 1);
            //$tgl_awal = d-m-Y H:i
            if (strlen(trim($tgl_awal)) == 16) {
                $text_format = 'd-m-Y H:i';
            } else {
                $text_format = 'd-m-Y';
            }
            $time = DateTime::createFromFormat($text_format, trim($tgl_awal));
            $time->add(new DateInterval('PT' . abs($minutes_to_add) . 'M'));

            $tgl_periksa = $time->format('d-m-Y H:i');

            //======================================================================================
            $time2 = DateTime::createFromFormat($text_format, trim($tgl_awal));
            $shift = (floor($no_urut / $kuota_per_jam) + 1) * 60;

            if ($no_urut % $kuota_per_jam == 0) {
                $shift = (floor($no_urut / $kuota_per_jam)) * 60;
            } else {
                $shift = (floor($no_urut / $kuota_per_jam) + 1) * 60;
            }

            $time2->add(new DateInterval('PT' . $shift . 'M'));
            $jam_shift_akhir = $time2->format('H:i');

            $time2->sub(new DateInterval('PT60M'));
            $jam_shift_awal = $time2->format('H:i');
            // $ret['jam_periksa'] = $array_tgl[0] . ' jam ' . $jam_shift_awal . ' s/d ' . $jam_shift_akhir . ' WIB';
            $ret['jam_periksa'] = $array_tgl[0] . ' ' . $jam_shift_awal;
        } else {
            $ret['tgl_periksa'] = $tgl_awal;
        }

        return $ret;
    }

    public function getLastSuratKontroldariLog($param=array()) {
        $dblog = $this->load->database('dblog', true);
        $sql = "select /*+ CURSOR_SHARING_EXACT */ * from(
                    select substr(regexp_substr(tlws.tlwss_response,'noSuratKontrol\":\"[0-9A-Z]+'),18) as no_surat_kontrol_bpjs,
                    substr(regexp_substr(tlws.tlwss_parameter_kirim,'kode_dokter_bpjs\":\"[0-9A-Z]+'),20) as kode_dokter,
                    substr(regexp_substr(tlws.tlwss_parameter_kirim,'kode_poli_bpjs\":\"[0-9A-Z]+'),18) as kode_poli,
                    substr(regexp_substr(tlws.tlwss_parameter_kirim,'tgl_rencana_kontrol\":\"[0-9-]+'),23) as tgl_rencana_kontrol,
                    tlws.tlwss_parameter_kirim as parameter_kirim
                    from trans_log_ws_sistem tlws
                    where tlws.tlwss_fungsi_server like 'insertRencanaKontrolBPJS%'
                    and to_char(tlws.tlwss_tanggal,'YYYYMMDD') = to_char(sysdate,'YYYYMMDD')
                    and tlws.tlwss_response like '%".$param['no_kartu_bpjs']."%' order by tlws.tlwss_id desc
                )";
        $res = $dblog->query($sql)->row();
        $this->db = $this->load->database('default', true);

        if (empty($res)) {
            $sql1 = "select tskb_no_surat_kontrol as no_surat_kontrol_bpjs
                        ,tskb_dokter_bpjs as kode_dokter
                        ,tskb_poli_bpjs as kode_poli
                        ,to_char(tskb_tgl_rencana, 'YYYY-MM-DD') as tgl_rencana_kontrol
                        ,null as parameter_kirim
                    from trans_surat_kontrol_bpjs
                    where tskb_nomr = (
                            select *
                            from (
                                select mpasiks_nomr
                                from mst_pasien_iks
                                where mpasiks_nopst = '".$param['no_kartu_bpjs']."'
                                order by mpasiks_id desc
                                )
                            where rownum = 1
                            )
                            and tskb_tgl_rencana > sysdate-7 order by tskb_id desc";
            $res = $this->db->query($sql1)->row();
        }
        return $res;
    }

    public function getLocalSuratKontrol($param=array()) {
        $sql = "select tskb_no_surat_kontrol as nomor_surkon, tskb_dokter_bpjs as kode_dpjp from trans_surat_kontrol_bpjs
                where tskb_sep = '".$param['sep']."'
                and tskb_poli_bpjs = '".$param['kode_poli_bpjs']."'
                and to_char(tskb_tgl_rencana,'YYYY-MM-DD') = '".$param['tgl_rencana_kontrol']."'
                order by tskb_id desc";
        $res = $this->db->query($sql)->row();
    }

    public function checkIsRujukanPertama($param=array()) {
        $sql = "select count(*) as total from trans_kunj_pasien where tkpas_nosurat = '".$param['no_rujukan']."' and tkpas_isbatal = '0'";
        $res = $this->db->query($sql)->row();

        if ($res->TOTAL > 0) {
            return False;
        } else {
            return true;
        }
    }

    public function getDataDokterBPJS($param=array()) {
        $res = array();
        if (!empty($param['tkpasid'])) {
            $res = $this->db->query("select
                (select tcbyr_nopst from trans_cara_bayar where tcbyr_noreg = tkp.tkpas_noreg and tcbyr_no_urut = 1) as no_peserta,
                mp.mpas_noident as nik,
                mp.mpas_notelp as no_hp,
                (select max(tkpas_no_urut_dokter) from trans_kunj_pasien where tkp.tkpas_isbatal = '0' and mst_unit_instalasi_mins_kode = tkp.mst_unit_instalasi_mins_kode and tkpas_tgl_reg > sysdate-1) as terdaftar,
                tkpas_no_urut_dokter as nomor_antrean,
                (select distinct mdb.mdbpjs_kode_bpjs from map_dokter_bpjs mdb where mdb.mst_pegawai_mpg_kode = tpj.mst_peg_mpg_kode) as kode_dokter,
                (select distinct mdb.mdbpjs_spesialisasi_bpjs from map_dokter_bpjs mdb where mdb.mst_pegawai_mpg_kode = tpj.mst_peg_mpg_kode) as kode_poli,
                trim(mpg.mpg_gelar_depan||' '||mpg.mpg_nama||' '||mpg.mpg_gelar_belakang) as nama_dokter,
                (
                    select
                        tpdkr_kuota as kuota
                    from trans_praktek_dokter
                    where mst_peg_mpg_kode = tpj.mst_peg_mpg_kode
                    and trim(tpdkr_tgl) = trim(tkp.tkpas_tgl_reg)
                    and mst_instalasi_mins_kode = tkp.mst_unit_instalasi_mins_kode
                    union
                    select
                        mpdkr_kuota as kuota
                    from mst_praktek_dokter mpd
                    join ref_hari rh on rh.rhari_nama = upper(mpd.mpdkr_hari)
                    where to_char(tkp.tkpas_tgl_reg, 'd') = rh.rhari_kode_db
                    and mpd.mpdkr_isaktif = 1
                    and tkp.tkpas_tgl_reg between mpd.mpdkr_tgl_mulai and mpd.mpdkr_tgl_akhir
                    and mpd.mst_peg_mpg_kode = tpj.mst_peg_mpg_kode
                    and mpd.mst_instalasi_mins_kode = tkp.mst_unit_instalasi_mins_kode
                ) as kuota,
                (
                    select
                        (to_char(tpdkr_jam_awal,'hh24:mi')||'-'||to_char(tpdkr_jam_akhir,'hh24:mi')) as jam_praktek
                    from trans_praktek_dokter
                    where mst_peg_mpg_kode = tpj.mst_peg_mpg_kode
                    and trim(tpdkr_tgl) = trim(tkp.tkpas_tgl_reg)
                    and mst_instalasi_mins_kode = tkp.mst_unit_instalasi_mins_kode
                    union
                    select (to_char(mpd.mpdkr_jam_awal,'hh24:mi')||'-'||to_char(mpd.mpdkr_jam_akhir,'hh24:mi')) as jam_praktek
                    from mst_praktek_dokter mpd
                    join ref_hari rh on rh.rhari_nama = upper(mpd.mpdkr_hari)
                    where to_char(tkp.tkpas_tgl_reg, 'd') = rh.rhari_kode_db
                    and mpd.mpdkr_isaktif = 1
                    and tkp.tkpas_tgl_reg between mpd.mpdkr_tgl_mulai and mpd.mpdkr_tgl_akhir
                    and mpd.mst_peg_mpg_kode = tpj.mst_peg_mpg_kode
                    and mpd.mst_instalasi_mins_kode = tkp.mst_unit_instalasi_mins_kode
                ) as jam_praktek
            from trans_kunj_pasien tkp
            join trans_mr_pj_dokter_ply tpj on tpj.trans_kunj_tkpas_id = tkp.tkpas_id
            join mst_pegawai mpg on mpg.mpg_kode = tpj.mst_peg_mpg_kode
            join mst_pasien mp on mp.mpas_norm = tkp.tkpas_nomr
            where tkp.tkpas_id = ".$param['tkpasid'])->row();
        }
        return $res;
    }

    public function getLocation($param) {
        $key = !empty($param['search']) ? $param['search'] : '';
        if (!empty($key)) {
            $arkey = explode(" ", $key);
            foreach ($arkey as $akey => $aval) {
                if (!empty($aval)) {
                    $where[] = "LOWER(\"text\") LIKE '%" . strtolower($aval) . "%'";
                }
            }
            $where = "where (" . implode(" and ", $where) . ")";
        }

        $sql = "select * from (
                    select
                        rkec.rkc_kode as \"id\",
                        rprop.rpr_nama||', '||rkot.rko_nama||', '||rkec.rkc_nama as \"text\"
                    from ref_kecamatan rkec
                    join ref_kotakab rkot on rkot.rko_kode = rkec.ref_kotakab_rko_kode
                    join ref_propinsi rprop on rprop.rpr_kode = rkot.ref_propinsi_rpr_kode
                    where rkec.rkc_isaktif = 1
                    and rkot.rko_isaktif = 1
                    and rprop.rpr_isaktif = 1
                ) a " . $where;

        $res = $this->db->query($sql)->result_array();
        return $res;
    }

    public function simetrisWA($param) {
        $res = 0;
        if (!empty($param['destination']) && !empty($param['messages'])) {
            $this->db_simetris_wa = $this->load->database('simetris_wa', TRUE);
            $data = array(
                    'type' => 1,
                    'client_id' => 1,
                    'destination' => $param['destination'],
                    'messages' => $param['messages'],
                    'status' => 0,
                    'Priority' => 0,
                    'insertDateTime' => date('Y-m-d H:i:s')
                );
            if (!empty($param['destination']) && strlen($_POST['notelp']) > 9 && substr($_POST['notelp'], 0, 2) !== '02') {
                $res = $this->db_simetris_wa->insert('outbox', $data);
            }
        }
        return $res;
    }

    public function getSMFbyPoli($poli) {
        $this->db->select('mins_msmf_kode');
        $this->db->where('mins_kode', $poli);
        $res = $this->db->get('mst_unit_instalasi')->row();
        if (!empty($res->MINS_MSMF_KODE)) {
            $ret = $res->MINS_MSMF_KODE;
        } else {
            $ret = null;
        }
        return $ret;
    }

    public function preCetakKwitansi($kode_kunjungan = '', $id_reservasi = '', $user_id = '', $nominal_bayar = 0, $nominal_total_bayar = 0) {
        $response = array(
            'sukses' => true,
            'msg' => array(),
            'report' => array()
        );

        $is_edit_auto_charge = true;
        $is_reservasi_lunas = false;
        $default_keterangan = 'pembayaran auto charge';
        $default_slip = NULL;
        $default_tipe_bayar = TIPE_BAYAR_TUNAI;
        $default_waktu_bayar = date('d-m-Y H:i:s');
        //$nominal_bayar = 0;
        //$nominal_total_bayar = 0;

        $this->db->select('mui.mins_status_byr_otomatis');
        $this->db->join('mst_unit_instalasi mui', 'mui.mins_kode = tkp.mst_unit_instalasi_mins_kode', 'inner');
        $this->db->where('tkp.tkpas_id', $kode_kunjungan);
        $check = $this->db->get('trans_kunj_pasien tkp')->row();

        $this->db->trans_begin();

        if (!empty($kode_kunjungan)) {
            if(!empty($id_reservasi)){
                 $queryReservasi = $this->db->query("
                    select 
                    trp.trpo_status_bayar as is_bayar_lunas_reservasi,
                    trp.trko_nominal as nominal_bayar,
                    to_char(trp.trpo_tgl_bayar, 'DD-MM-YYYY HH24:MI:SS') as tgl_bayar,
                    trp.trpo_no_va as no_va,
                    tr.trsv_id as no_reservasi
                    from trans_reservasi tr
                    join trans_reservasi_penunj_online trp on trp.tr_reservasi_trsv_id = tr.trsv_id
                    where tr.trsv_id = '$id_reservasi'
                    and tr.trans_kunj_pas_tkpas_id_reg = '$kode_kunjungan'
                    ");
                 if ($queryReservasi->num_rows() > 0) {
                    $rowReservasi = $queryReservasi->row();
                    if($rowReservasi->IS_BAYAR_LUNAS_RESERVASI == '1'){
                        $is_reservasi_lunas = true;
                        $nominal_bayar = $rowReservasi->NOMINAL_BAYAR;
                        $nominal_total_bayar = $nominal_bayar;

                        $default_tipe_bayar = TIPE_BAYAR_TRANSFER;
                        $default_keterangan = $rowReservasi->NO_VA;
                        $default_slip = $rowReservasi->NO_RESERVASI;
                        $default_waktu_bayar = $rowReservasi->TGL_BAYAR;

                        $response['report'][] = '#reservasi penunjang lunas '.$nominal_bayar;
                    }
                 }else{
                    $queryReservasi = $this->db->query("
                        select 
                        trko.trko_status_bayar as is_bayar_lunas_reservasi,
                        trko.trko_nominal as nominal_bayar,
                        to_char(trko.trko_tgl_bayar, 'DD-MM-YYYY HH24:MI:SS') as tgl_bayar,
                        trko.trko_no_va as no_va,
                        tr.trsv_id as no_reservasi
                        from trans_reservasi tr
                        join trans_reservasi_konsul_online trko on trko.tr_reservasi_trsv_id = tr.trsv_id
                        where tr.trsv_id = '$id_reservasi'
                        and tr.trans_kunj_pas_tkpas_id_reg = '$kode_kunjungan'
                        ");
                     if ($queryReservasi->num_rows() > 0) {
                        $rowReservasi = $queryReservasi->row();
                        if($rowReservasi->IS_BAYAR_LUNAS_RESERVASI == '1'){
                            $is_reservasi_lunas = true;
                            $nominal_bayar = $rowReservasi->NOMINAL_BAYAR;
                            $nominal_total_bayar = $nominal_bayar;

                            $default_tipe_bayar = TIPE_BAYAR_TRANSFER;
                            $default_keterangan = $rowReservasi->NO_VA;
                            $default_slip = $rowReservasi->NO_RESERVASI;
                            $default_waktu_bayar = $rowReservasi->TGL_BAYAR;

                            $response['report'][] = '#reservasi konsultasi lunas '.$nominal_bayar;
                        }
                     }else{
                        $queryReservasi = $this->db->query("
                            select 
                            tr.trsv_status_bayar as is_bayar_lunas_reservasi,
                            tr.trsv_nominal as nominal_bayar,
                            to_char(tr.trsv_tgl_bayar, 'DD-MM-YYYY HH24:MI:SS') as tgl_bayar,
                            tr.trsv_no_va as no_va,
                            tr.trsv_id as no_reservasi
                            from trans_reservasi tr
                            where tr.trsv_id = '$id_reservasi'
                            and tr.trans_kunj_pas_tkpas_id_reg = '$kode_kunjungan'
                            ");
                         if ($queryReservasi->num_rows() > 0) {
                            $rowReservasi = $queryReservasi->row();
                            if($rowReservasi->IS_BAYAR_LUNAS_RESERVASI == '1'){
                                $is_reservasi_lunas = true;
                                $nominal_bayar = $rowReservasi->NOMINAL_BAYAR;
                                $nominal_total_bayar = $nominal_bayar;

                                $default_tipe_bayar = TIPE_BAYAR_TRANSFER;
                                $default_keterangan = $rowReservasi->NO_VA;
                                $default_slip = $rowReservasi->NO_RESERVASI;
                                $default_waktu_bayar = $rowReservasi->TGL_BAYAR;

                                $response['report'][] = '#reservasi transfer '.$nominal_bayar;
                            }
                         }
                     }
                 }
            }
            $data_result_kunjungan = $this->db->query("
                select tkp.tkpas_id as kode_kunjungan
                        ,tkp.tkpas_noreg as noreg
                        ,tkp.tkpas_nomr as norm
                        ,tkp.ref_jenis_pelayanan_rjply_kode as kode_jenis_pelayanan
                        ,tskp.ref_status_kunj_kode_ply as kode_status_pelayanan
                        ,tkp.mst_unit_instalasi_mins_kode as kode_unit_instalasi
                        ,nvl(tbl_tpp.jumlah_pelayanan, 0) as jumlah_pelayanan
                        ,mp.mpas_nama as nama_pasien
                        ,tbl_mru.mst_rekening_mrek_kode as no_rekening
                from trans_kunj_pasien tkp
                left join mst_pasien mp on mp.mpas_norm = tkp.tkpas_nomr
                left join trans_status_kunj_pasien tskp on tskp.tskpas_noreg = tkp.tkpas_noreg
                left join (
                        select mru.mst_unit_instalasi_mins_kode
                                ,max(mru.mst_rekening_mrek_kode) as mst_rekening_mrek_kode
                        from map_rekening_unit mru
                        where nvl(mru.mrunit_isaktif, 0) = 1
                                and sysdate >= mru.mrunit_tgl_awal_va
                                and sysdate <= mru.mrunit_tgl_akhir_va
                        group by mru.mst_unit_instalasi_mins_kode
                        ) tbl_mru on tbl_mru.mst_unit_instalasi_mins_kode = substr(tkp.mst_unit_instalasi_mins_kode, 1, 4)
                left join (
                        select tpp.trans_kunj_pasien_tkpas_id
                                ,count(tpp.tppas_id) as jumlah_pelayanan
                        from trans_pelayanan_pasien tpp
                        inner join mst_produk mp on mp.mpro_kode = tpp.mst_produk_mpro_kode
                        where nvl(tpp.tppas_status_batal, 0) = 0
                                and mp.ref_kategori_ply_rkpl_kode = '1'
                                and tpp.trans_kunj_pasien_tkpas_id = '" . $kode_kunjungan . "'
                        group by tpp.trans_kunj_pasien_tkpas_id
                        ) tbl_tpp on tbl_tpp.trans_kunj_pasien_tkpas_id = tkp.tkpas_id
                where tkp.tkpas_isbatal = '0'
                        and tkp.tkpas_id = '" . $kode_kunjungan . "'
            ");

            if ($data_result_kunjungan->num_rows() > 0) {
                $response['report'][] = '#ada data kunjungan';
                $data_kunjungan = $data_result_kunjungan->row();
                $user_klik_bayar = $this->session->userdata('userid');
                if(!empty($user_id)){
                    $user_klik_bayar = $user_id;
                }

                if ($is_edit_auto_charge == TRUE && $response['sukses'] === true) {
                    $data_result_bayar = $this->db->query("select tp.* from trans_pembayaran tp where nvl(tp.tpbyr_isbatal, 0) = 0 and tp.trans_kunj_pasien_tkpas_id = '" . $kode_kunjungan . "' ");
                    if ($data_result_bayar->num_rows() > 0) {
                        $data_bayar = $data_result_bayar->row();
                        $user_klik_bayar = !empty($data_bayar->TPBYR_USERUPDATE) ? $data_bayar->TPBYR_USERUPDATE : $data_bayar->TPBYR_USERINSERT;
                        $param_bayar = array(
                            ':pNoReg' => $data_bayar->TPBYR_NOREG,
                            ':pNobayar' => $data_bayar->TPBYR_NOBAYAR,
                            ':pJenisByr' => $data_bayar->TPBYR_JENIS_PEMBAYARAN . '',
                            ':pIdKunj' => $data_bayar->TRANS_KUNJ_PASIEN_TKPAS_ID,
                            ':pRefAlasan' => !empty($kode_alasan_batal) ? $kode_alasan_batal : '03',
                            ':pKetBatal' => !empty($keterangan_batal) ? $keterangan_batal : 'pre cetak kwitansi rawat jalan',
                            ':pUserId' => $user_klik_bayar,
                            ':o_out' => ''
                        );
                        $batal_bayar = $this->ora_call_procedure('BAYAR.BATAL_BAYAR_TGH', $param_bayar);
                        if ($batal_bayar == '1') {
                            $response['report'][] = 'Berhasil simpan batal bayar';
                        } else {
                            $response['report'][] = 'Gagal simpan batal bayar';
                            $response['sukses'] = FALSE;
                        }
                    }
                }

                if ($this->db->trans_status() === TRUE && $response['sukses'] === true) {
                    $this->db->trans_commit();
                    array_splice($response['msg'], 0, 0, 'Data berhasil disimpan/diubah');

                    if ($is_edit_auto_charge === TRUE) {
                        
                        $hitung_tagihan = $this->ora_call_procedure('PACK_PELAYANAN.P_HITUNG_TAGIHAN', array(':pNoReg' => $data_kunjungan->KODE_KUNJUNGAN,':note' => 'registrasi'));
                        $hitung_tagihan_paket = $this->ora_call_procedure('PACK_PERHITUNGAN_PAKET.P_HITUNG_TAGIHAN_PAKET', array(':jenisPly' => $data_kunjungan->KODE_JENIS_PELAYANAN, ':pNoReg' => $data_kunjungan->NOREG, ':pReturn' => ''));

                        $data_result_total_tagihan = $this->db->query("
                            select ttt.ttottgh_noreg
                                    ,sum(nvl(ttt.ttottgh_total_tag_harus_byr, 0)) as total_tagihan_bayar
                            from trans_total_tagihan ttt
                            where ttt.ttottgh_noreg = '" . $data_kunjungan->NOREG . "'
                            group by ttt.ttottgh_noreg
                        ");
                        if ($data_result_total_tagihan->num_rows() > 0) {
                            $response['report'][] = '#total tagihan ada';
                            $data_total_tagihan = $data_result_total_tagihan->row();

                            $data_rekening = $this->db->query("select distinct mr.mrek_norek
                                                                    ,mr.mrek_nama_pemilik
                                                                    ,mru.mst_rekening_mrek_kode
                                                                    ,mr.mst_bank_mba_kode
                                                                    ,mb.mba_nama
                                                                    ,mru.instalasi
                                                                    ,mru.mst_unit_instalasi_mins_kode
                                                                    ,mru.mrunit_nourut
                                                                    ,mru.ruang_rawat
                                                                    ,mru.tanggal
                                                            from (
                                                                    select distinct 
                                                                            tkp.mst_unit_instalasi_mins_kode as instalasi
                                                                            ,null as ruang_rawat
                                                                            ,mru.mst_rekening_mrek_kode 
                                                                            ,mru.mrunit_isaktif
                                                                            ,mru.mst_unit_instalasi_mins_kode
                                                                            ,tkp.tkpas_tgl_reg as tanggal
                                                                            ,mru.mrunit_nourut
                                                                    from map_rekening_unit mru
                                                                    join trans_kunj_pasien tkp on (
                                                                        (
                                                                            mru.mst_unit_instalasi_mins_kode = tkp.mst_unit_instalasi_mins_kode
                                                                            or mru.mst_unit_instalasi_mins_kode = substr(tkp.mst_unit_instalasi_mins_kode,0,4)
                                                                            or mru.mst_unit_instalasi_mins_kode = substr(tkp.mst_unit_instalasi_mins_kode,0,2)
                                                                        ) 
                                                                        and mru.mst_ruang_msr_kode is null
                                                                        and tkp.tkpas_noreg = '$data_kunjungan->noreg' 
                                                                        and tkp.tkpas_isbatal = '0'
                                                                    )
                                                                    where mru.mrunit_isaktif = '1'
                                                                    and sysdate between mru.mrunit_tgl_awal_va and mru.mrunit_tgl_akhir_va
                                                            ) mru
                                                            join mst_rekening mr on mr.mrek_kode = mru.mst_rekening_mrek_kode and mr.mrek_isaktif = '1'
                                                                    and nvl(mr.mrek_status_rek,'4') != '" . status_rek_penerimaan . "'
                                                            join mst_bank mb on mb.mba_kode = mr.mst_bank_mba_kode
                                                            order by mru.mst_unit_instalasi_mins_kode desc
                                                                    ,nvl(mru.mrunit_nourut,0)
                                                                    ,mru.tanggal desc
                                                                    ,mr.mst_bank_mba_kode
                                                                    ,mr.mrek_norek")->row();
                        
                            if (!empty($check->MINS_STATUS_BYR_OTOMATIS) && $check->MINS_STATUS_BYR_OTOMATIS == 1) {
                                $response['report'][] = '#pembayaran otomatis instalasi';
                                if ($data_total_tagihan->TOTAL_TAGIHAN_BAYAR == 0 || $is_reservasi_lunas == true) {
                                    $response['report'][] = '#tagihan 0 atau reservasi lunas';
                                    //cek apakah cara bayar support bayar di depan
                                    $this->db->select('rcb.rcb_status_jenis_pembayaran');
                                    $this->db->join('ref_cara_bayar rcb', 'rcb.rcb_kode = tcb.ref_cr_byr_rcb_kode', 'inner');
                                    $this->db->where('tcb.tcbyr_noreg', $data_kunjungan->NOREG);
                                    $this->db->where('tcb.tcbyr_no_urut', '1');
                                    $is_bayar_depan = $this->db->get('trans_cara_bayar tcb')->row();

                                    if ((!empty($is_bayar_depan->RCB_STATUS_JENIS_PEMBAYARAN) && $is_bayar_depan->RCB_STATUS_JENIS_PEMBAYARAN == '1') || $is_reservasi_lunas == true) {
                                        $response['report'][] = '#jenis pembayaran 1 atau reservasi lunas';
                                        $param_tagihan = array(
                                            ':pNoReg' => $data_kunjungan->NOREG,
                                            ':pNoRM' => $data_kunjungan->NORM,
                                            ':pIdKunj' => $data_kunjungan->KODE_KUNJUNGAN,
                                            ':pNorek' => $data_rekening->MST_REKENING_MREK_KODE,
                                            ':pJenisByr' => JENIS_BAYAR_LUNAS,
                                            ':pTipeByr' => $default_tipe_bayar,
                                            ':pKodeByr' => STATUS_PASIEN_LUNAS,
                                            ':pNamaByr' => $data_kunjungan->NAMA_PASIEN,
                                            ':pNoSlip' => $default_slip,
                                            ':pCharge' => 0,
                                            ':pJmlByr' => $nominal_bayar,
                                            ':pByrTot' => $nominal_total_bayar,
                                            ':pBank' => NULL,
                                            ':pJnsKartu' => NULL,
                                            ':pNamaKartu' => NULL,
                                            ':pNoKartu' => NULL,
                                            ':pNoRef' => NULL,
                                            ':pIdKasir' => NULL,
                                            ':pUserId' => $user_klik_bayar,
                                            ':pSubPoli' => $data_kunjungan->KODE_UNIT_INSTALASI,
                                            ':pWaktuByr' => $default_waktu_bayar,
                                            ':pKeterangan' => $default_keterangan,
                                            ':o_out' => ''
                                        );
                                        $bayar = $this->ora_call_procedure('BAYAR.BAYAR_TGH', $param_tagihan);
                                        $response['report'][] = $param_tagihan;
                                        $response['report'][] = $bayar;
                                    }
                                } else {
                                    array_push($response['msg'], 'Ada tagihan yang harus dibayar pasien, silahkan cek di modul pembayaran');
                                }
                            } else {
                                array_push($response['msg'], 'Unit Instalasi tidak terdaftar sebagai instalasi dengan sistem otomatis pembayaran');
                            }
                        }else{
                             $response['report'][] = '#tidak ada total tagihan';
                        }
                    }

                    array_push($response['msg'], $hitung_tagihan . '---' .$hitung_tagihan_paket);
                } else {
                    $this->db->trans_rollback();
                    array_splice($response['msg'], 0, 0, 'Data gagal disimpan/diubah');
                }
            }
        } else {
            $this->db->trans_rollback();
            array_splice($response['msg'], 0, 0, 'Data gagal disimpan/diubah');
        }

        return $response;
    }

    public function hitungTagihan($kode_kunjungan = '') {
        $response = array(
            'sukses' => TRUE,
            'dataKunjungan' => array(),
            'msg' => array(),
            'report' => array()
        );

        if (!empty($kode_kunjungan)) { 
            $sql = "
                select 
                    tkp.tkpas_id as kode_kunjungan
                    ,tkp.tkpas_noreg as noreg
                    ,tkp.tkpas_nomr as norm
                    ,tkp.ref_jenis_pelayanan_rjply_kode as kode_jenis_pelayanan
                    ,rjply.rjply_nama as nama_jenis_pelayanan
                    ,tskp.ref_status_kunj_kode_ply as kode_status_pelayanan
                    ,tkp.mst_unit_instalasi_mins_kode as kode_instalasi
                    ,mins.mins_nama as nama_instalasi
                    ,nvl(tbl_tpp.jumlah_pelayanan, 0) as jumlah_pelayanan
                    ,mp.mpas_nama as nama_pasien
                    ,tbl_mru.mst_rekening_mrek_kode as no_rekening
                from trans_kunj_pasien tkp
                left join mst_pasien mp on mp.mpas_norm = tkp.tkpas_nomr
                left join trans_status_kunj_pasien tskp on tskp.tskpas_noreg = tkp.tkpas_noreg
                left join (
                        select mru.mst_unit_instalasi_mins_kode
                                ,max(mru.mst_rekening_mrek_kode) as mst_rekening_mrek_kode
                        from map_rekening_unit mru
                        where nvl(mru.mrunit_isaktif, 0) = 1
                                and sysdate >= mru.mrunit_tgl_awal_va
                                and sysdate <= mru.mrunit_tgl_akhir_va
                        group by mru.mst_unit_instalasi_mins_kode
                        ) tbl_mru on tbl_mru.mst_unit_instalasi_mins_kode = substr(tkp.mst_unit_instalasi_mins_kode, 1, 4)
                left join (
                        select tpp.trans_kunj_pasien_tkpas_id
                                ,count(tpp.tppas_id) as jumlah_pelayanan
                        from trans_pelayanan_pasien tpp
                        inner join mst_produk mp on mp.mpro_kode = tpp.mst_produk_mpro_kode
                        where nvl(tpp.tppas_status_batal, 0) = 0
                                and mp.ref_kategori_ply_rkpl_kode = '1'
                                and tpp.trans_kunj_pasien_tkpas_id = '" . $kode_kunjungan . "'
                        group by tpp.trans_kunj_pasien_tkpas_id
                        ) tbl_tpp on tbl_tpp.trans_kunj_pasien_tkpas_id = tkp.tkpas_id
                left join ref_jenis_pelayanan rjply on rjply.rjply_kode = tkp.ref_jenis_pelayanan_rjply_kode
                left join mst_unit_instalasi mins on mins.mins_kode = tkp.mst_unit_instalasi_mins_kode
                where 
                    tkp.tkpas_isbatal = '0'
                        and tkp.tkpas_id = '" . $kode_kunjungan . "'";

            $data_result_kunjungan = $this->db->query($sql);

            if ($data_result_kunjungan->num_rows() > 0) {

                $data_kunjungan = $data_result_kunjungan->row();
                $response['dataKunjungan'] = $data_kunjungan;

                $this->ora_call_procedure('PACK_PELAYANAN.P_HITUNG_TAGIHAN', array(':pNoReg' => $data_kunjungan->KODE_KUNJUNGAN,':note' => 'registrasi'));
                $this->ora_call_procedure('PACK_PERHITUNGAN_PAKET.P_HITUNG_TAGIHAN_PAKET', array(':jenisPly' => $data_kunjungan->KODE_JENIS_PELAYANAN, ':pNoReg' => $data_kunjungan->NOREG, ':pReturn' => ''));

            }else{
                $response['sukses'] = FALSE;
                $response['msg'] = 'Data Registrasi tidak ditemukan.';                
            }

        } else {
            $response['sukses'] = FALSE;
            $response['msg'] = 'Hitung Tagihan Gagal.';
        }

        return $response;
    }

    public function cariPasienList($sql2 = '', $batasBawah = 0, $jumlahTampil = 300) {
        $batasBawah = $batasBawah + 1;
        $jumlahTampil = $jumlahTampil + $batasBawah;
        $sql = "select 
                    mpas_norm
                    ,mpas_nama
                    ,mpas_gender
                    ,alamat
                    ,mpas_nama_ayah
                    ,mpas_nama_ibu
                    ,tgl_lahir
                    ,rnum
                from (
                    select a.mpas_norm
                        ,a.mpas_nama
                        ,a.mpas_gender
                        ,a.alamat
                        ,a.mpas_nama_ayah
                        ,a.mpas_nama_ibu
                        ,a.tgl_lahir
                        ,rownum rnum
                    from (
                        select mpas_norm
                            ,mpas_nama
                            ,mpas_gender
                            ,(mpas_alamat 
                            ||' '||(select rkl_nama from ref_kelurahan where rkl_kode = mp.ref_kelurahan_rkl_kode)
                            ||' '||(select rkc_nama from ref_kecamatan where rkc_kode = mp.ref_kecamatan_rkc_kode)
                            ||' '||(select rko_nama from ref_kotakab where rko_kode = mp.ref_kotakab_rko_kode)
                            ||' '||(select rpr_nama from ref_propinsi where rpr_kode = mp.ref_propinsi_rpr_kode)) alamat
                            ,mpas_nama_ayah
                            ,mpas_nama_ibu
                            ,to_char(mpas_tgl_lhr, 'dd-mm-yyyy') as tgl_lahir
                        from mst_pasien mp
                        where " . $sql2 . "
                        order by mpas_norm asc
                        ) a
                    where rownum <= " . $jumlahtampil . "
                    )
                where rnum >= " . $batasBawah;
        $res = $this->db->query($sql)->result();

        $iTotalRecords = "select nvl(count(*),0) as total_record
                            from mst_pasien mp";
        $iTotalRecords = $this->db->query($iTotalRecords)->row();
        $iTotalRecords = $iTotalRecords->TOTAL_RECORD;

        $iFilteredTotal = "select nvl(count(*),0) as total_filtered
                            from mst_pasien mp
                            where " . $sql2;
        $iFilteredTotal = $this->db->query($iFilteredTotal)->row();
        $iFilteredTotal = $iFilteredTotal->TOTAL_FILTERED;

        $data['res'] = $res;
        $data['iFilteredTotal'] = $iFilteredTotal;
        $data['iTotalRecords'] = $iTotalRecords;

        return $data;
    }

    public function insertHistCreateSEPManual($param) {
        if (!empty($param['nosep'])) {
            $id = $this->ora_get_sequence('SC_HIST_CREATE_SEP_MANUAL');

            $this->db->set('HCSM_ID', $id);
            // $this->db->set('TRANS_KUNJ_PASIEN_TKPAS_ID', $param['']);
            // $this->db->set('HCSM_NOREG', $param['']);
            $this->db->set('HCSM_NOMR', $param['nomr']);
            $this->db->set('HCSM_NO_JAMINAN', $param['nosep']);
            $this->db->set('HCSM_NOPST', $param['nopeserta']);
            $this->db->set('HCSM_GENDERPST', $param['gender']);
            $this->db->set('HCSM_NAMAPST', $param['nama']);
            $this->db->set('HCSM_TGL_LAHIR_PST', "TO_DATE('" . $param['tgllahir'] . "','DD-MM-YYYY')", FALSE);
            $this->db->set('HCSM_NAMA_JNS_PESERTA', $param['namajenispeserta']);
            $this->db->set('HCSM_CATATAN', $param['catatan']);
            $this->db->set('HCSM_KODE_PPK_I', $param['kodeppk1']);
            $this->db->set('HCSM_NAMA_PPK_I', $param['namappk1']);
            $this->db->set('MST_PPKRS_MPPKRS_KODE', $param['kodemppkrs']);
            $this->db->set('HCSM_PPK_NAMA', $param['namappk']);
            $this->db->set('HCSM_TGL_RUJUK', "TO_DATE('" . $param['tglrujuk'] . "','DD-MM-YYYY')", FALSE);
            $this->db->set('HCSM_NO_RUJUKAN', $param['norujukan']);
            $this->db->set('MST_UNIT_INSTALASI_MINS_KODE', $param['poli']);
            $this->db->set('MST_UNIT_INST_MINS_KODE_SEP', $param['polisep']);
            $this->db->set('MST_ICD10CODE_MICD10_KODE', $param['icd10']);
            $this->db->set('HCSM_KET_DIAGNOSA', $param['keterangandiagnosa']);
            // $this->db->set('HCSM_IS_AMBIL', $param['']);
            $this->db->set('hcsm_insertdate', 'sysdate', FALSE);
            $this->db->set('hcsm_userinsert', $this->session->userdata('userid'));
            $this->db->set('hcsm_lastupdate', 'sysdate', FALSE);
            $this->db->set('hcsm_userupdate', $this->session->userdata('userid'));
            $this->db->set('ref_kelas_rkls_kode', $param['kelas']);
            $this->db->set('ref_cara_bayar_rcb_kode', $param['carabayar']);
            $this->db->set('hcsm_tgl_jaminan', "to_date('" . $param['tgljaminan'] . "','DD-MM-YYYY')", FALSE);
            $this->db->set('hcsm_is_apm', $param['isapm']);
            $this->db->set('mst_pegawai_mpg_kode', $param['kodedokter']);
            $this->db->insert('hist_create_sep_manual');

            if (!empty($param['idreservasi'])) {
                $this->db->where('trsv_id', $param['idreservasi']);
                $this->db->set('trsv_is_verif', '2');
                $this->db->set('hist_create_sep_man_hcsm_id', $id);
                $this->db->update('trans_reservasi');
            }
        }
    }

    public function getAllPekerjaan() {
        $this->db->select('rpk_kode, rpk_nama, rpk_nourut, rpk_isaktif');
        $this->db->from('ref_pekerjaan');
        $this->db->order_by("rpk_nourut", "asc");
        $this->db->order_by("rpk_nama", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function checkIsBackDate($minsKode) {
        $this->db->select('mins_backdate_reg');
        $this->db->from('mst_unit_instalasi');
        $this->db->where("mins_kode", $minsKode);
        $data = $this->db->get()->row();
        if (!empty($data->MINS_BACKDATE_REG)) {
            return $data->MINS_BACKDATE_REG;
        } else {
            return '0';
        }
    }

    public function getAllStatusPerkawinan() {
        $this->db->select('rma_kode, rma_nama, rma_nourut, rma_isaktif');
        $this->db->from('ref_marital');
        $this->db->order_by("rma_nourut", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllAgama() {
        $this->db->select('rag_kode, rag_nama, rag_nourut, rag_isaktif');
        $this->db->from('ref_agama');
        $this->db->where('rag_isaktif','1');
        $this->db->order_by("rag_nourut", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllGolongandarah() {
        $this->db->select('rgd_kode, rgd_nama, rgd_nourut, rgd_isaktif');
        $this->db->from('ref_goldar');
        $this->db->order_by("rgd_nourut", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllPendidikan() {
        $this->db->select('rpe_kode, rpe_nama, rpe_nourut, rpe_isaktif');
        $this->db->from('ref_pendidikan');
        $this->db->order_by("rpe_nourut", "asc");
        $data = $this->db->get();
        return $data;
    }

    //JENIS CARA BAYAR UMUM (ALL)
    public function getAllJenisCaraBayarUmum() {
        $this->db->select('rcb_kode, rcb_nama, rcb_isaktif, rcb_level, rcb_group, rcb_parent');
        $this->db->from('REF_CARA_BAYAR');
        $this->db->where('RCB_LEVEL', '1');
        $this->db->order_by("RCB_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    //JENIS CARA BAYAR (JAMINAN)
    public function getAllJeniscarabayar() {
        $this->db->select('rcb_kode, rcb_nama, rcb_isaktif, rcb_level, rcb_group, rcb_parent');
        $this->db->from('REF_CARA_BAYAR');
        $this->db->where('RCB_GROUP !=', '2');
        $this->db->where('RCB_LEVEL', '2');
        $this->db->where('RCB_ISAKTIF', '1');
        $this->db->order_by("RCB_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    //PAKET JAMINAN (TAB JAMINAN)
    public function getPaketJaminanByJeniscarabayar($key = '', $instalasi = '') {
        if (!empty($instalasi)) {
            $exclude = $this->db->query("SELECT REF_CARA_BAYAR_RCB_KODE_EXC FROM MST_UNIT_INSTALASI WHERE MINS_KODE = '$instalasi'")->row();
            if (!empty($exclude->REF_CARA_BAYAR_RCB_KODE_EXC)) {
                $exclude_cara_bayar = explode('|', $exclude->REF_CARA_BAYAR_RCB_KODE_EXC);
            }
        }
        $this->db->select('rcb_kode, rcb_tipe_jaminan, rcb_nama, rcb_isaktif, rcb_level, rcb_group, rcb_parent, mcbina_is_bridging_sep');
        $this->db->from('REF_CARA_BAYAR');
        $this->db->join('MAP_CARA_BAYAR_INACBG', 'MAP_CARA_BAYAR_INACBG.REF_CR_BYR_RCB_KODE = REF_CARA_BAYAR.RCB_KODE', 'left');
        $this->db->where("LOWER(RCB_PARENT) = LOWER('" . $key . "')", null, false);
        $this->db->where('RCB_ISAKTIF', '1');
        if (!empty($exclude_cara_bayar)) {
            $this->db->where_not_in('RCB_KODE', $exclude_cara_bayar);
        }
        $this->db->where("SYSDATE BETWEEN RCB_TGL_AWAL AND RCB_TGL_AKHIR", null, FALSE);
        $this->db->order_by("RCB_NO_URUT", "asc");
        $this->db->order_by("RCB_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    //JENIS CARA BAYAR (JAMINAN)
    public function getAllJeniscarabayarJaminan() {
        $this->db->select('rcb_kode, rcb_nama, rcb_isaktif, rcb_level, rcb_group, rcb_parent');
        $this->db->from('REF_CARA_BAYAR');
        $this->db->where('RCB_GROUP !=', '1');
        $this->db->where('RCB_GROUP !=', '2');
        $this->db->where('RCB_LEVEL', '1');
        $this->db->where('RCB_ISAKTIF', '1');
        $this->db->order_by("RCB_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    //PAKET JENIS CARA BAYAR (TAB FASILITAS)
    public function getAllJeniscarabayarFasilitas() {
        $this->db->select('rcb_kode, rcb_nama, rcb_isaktif, rcb_level, rcb_group, rcb_parent');
        $this->db->from('REF_CARA_BAYAR');
        $this->db->where('RCB_GROUP', '2');
        $this->db->where('RCB_LEVEL', '2');
        $this->db->where('RCB_ISAKTIF', '1');
        $this->db->order_by("RCB_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    //PAKET JAMINAN (TAB FASILITAS)
    public function getPaketJaminanFasilitasByJeniscarabayar($key) {
        $this->db->select('rcb_kode, rcb_nama, rcb_isaktif, rcb_level, rcb_group, rcb_parent');
        $this->db->from('REF_CARA_BAYAR');
        $this->db->where('RCB_PARENT', $key);
        $this->db->where('RCB_ISAKTIF', '1');
        $this->db->order_by("RCB_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllBahasa() {
        $this->db->order_by('RBHS_KODE', 'ASC');
        $data = $this->db->get('REF_BAHASA');
        return $data;
    }

    public function getAllNegara() {
        $this->db->select('rne_kode, rne_nama, rne_isaktif');
        $this->db->from('ref_negara');
        $this->db->order_by("rne_nama", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllPropinsi() {
        $this->db->select('rpr_kode, rpr_nama, ref_negara_rne_kode, rpr_isaktif');
        $this->db->from('ref_propinsi');
        $this->db->order_by("rpr_nama", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllKabupaten() {
        $this->db->select('rko_kode, rko_nama, ref_propinsi_rpr_kode, rko_isaktif');
        $this->db->from('ref_kotakab');
        $this->db->order_by("rko_nama", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getKabupatenByPropinsi($key) {
        $this->db->select('rko_kode, rko_nama, ref_propinsi_rpr_kode, rko_isaktif');
        $this->db->from('ref_kotakab');
        $this->db->where('ref_propinsi_rpr_kode', $key);
        $this->db->order_by("rko_nama", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllKecamatan() {
        $this->db->select('rkc_kode, rkc_nama, rkc_isaktif, ref_kotakab_rko_kode');
        $this->db->from('ref_kecamatan');
        $this->db->order_by("rkc_nama", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getKecamatanByKabupaten($key) {
        $this->db->select('rkc_kode, rkc_nama, rkc_isaktif, ref_kotakab_rko_kode');
        $this->db->from('ref_kecamatan');
        $this->db->where('ref_kotakab_rko_kode', $key);
        $this->db->order_by("rkc_nama", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getKelurahanByKecamatan($key) {
        $this->db->select('rkl_kode, rkl_nama, ref_kecamatan_rkc_kode, rkl_isaktif');
        $this->db->from('ref_kelurahan');
        $this->db->where('ref_kecamatan_rkc_kode', $key);
        $this->db->order_by("rkl_nama", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllSuku() {
        $this->db->select('rsuku_kode, rsuku_nama, rsuku_isaktif');
        $this->db->from('ref_suku');
        $this->db->order_by("rsuku_nama", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllProsedurMasuk($unit_instalasi) {
        $this->db->select('distinct(ref_prosedur_masuk.rpm_kode), ref_prosedur_masuk.rpm_nama, ref_prosedur_masuk.rpm_isaktif', false);
        $this->db->from('ref_prosedur_masuk');
        $this->db->join('map_kedatangan_pasien', 'map_kedatangan_pasien.ref_prosedur_masuk_rpm_kode = ref_prosedur_masuk.rpm_kode', 'RIGTH');
        $this->db->where('map_kedatangan_pasien.mst_unit_instalasi_mins_kode', $unit_instalasi);
        $this->db->where('rpm_isaktif', '1');
        $this->db->order_by("RPM_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllCaraMasuk($params = array()) {
        $where = '';
        if (!empty($params['instalasi'])) {
            $where = " WHERE MST_UNIT_INSTALASI_MINS_KODE = '".$params['instalasi']."' AND a1.MKPAS_ISAKTIF = 1 ";
        }
        $sql = "SELECT rcm_kode, rcm_nama, mkpas_isi_rujukan
                FROM map_kedatangan_pasien a1
                    INNER JOIN
                        ref_cara_masuk b1
                    ON A1.REF_CARA_MASUK_RCM_KODE = B1.RCM_KODE
                $where
                GROUP BY RCM_KODE, RCM_NAMA, MKPAS_ISI_RUJUKAN
                ORDER BY RCM_NAMA ASC";
        $res = $this->db->query($sql);

        return $res;
    }

    //AKSI KHUSUS REG RAWAT JALAN
    public function getAllTujuanPoliklinik() {
        $this->db->select('mins_kode, mins_nama, mins_label, mins_deskripsi, mins_resetno, mins_resetkwi, mins_parent');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->order_by("MINS_NAMA", "asc");
        $this->db->where('MINS_PARENT', '0');
        $data = $this->db->get();
        return $data;
    }

    //AKSI ALL JENIS PELAYANAN (POLIKLINIK)
    public function getAllJenisPelayanan() {
        $this->db->select('mins_kode, mins_nama, mins_label, mins_deskripsi, mins_resetno, mins_resetkwi, mins_parent, mins_level');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->order_by("MINS_NAMA", "asc");
        $this->db->where('MINS_LEVEL', '1');
        $data = $this->db->get();
        return $data;
    }

    //COMBO DINAMIS POLIKLINIK BY JENIS PELAYANAN REPORT
    public function getPoliklinikByJenisPelayananReport($idPelayanan = '') {
        $this->db->select('mins_kode, mins_nama, mins_label, mins_deskripsi, mins_resetno, mins_resetkwi, mins_parent, mins_level');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->order_by("MINS_NAMA", "asc");
        $this->db->where('MINS_PARENT', $idPelayanan);
        $data = $this->db->get();
        return $data;
    }

    //COMBO DINAMIS POLIKLINIK BY JENIS PELAYANAN
    public function getPoliklinikByJenisPelayanan($idPelayanan = '', $groupUnit = array()) {
        $this->db->select('mins_kode, mins_nama, mins_label, mins_deskripsi, mins_resetno, mins_resetkwi, mins_parent, mins_level');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->order_by("MINS_NAMA", "asc");
        $this->db->where_in('MINS_KODE', $groupUnit);
        $this->db->where('MINS_PARENT', $idPelayanan);
        $this->db->where('MINS_ISAKTIF', '1');
        $data = $this->db->get();
        return $data;
    }

    //COMBO KHUSUS RAWAT JALAN
    public function getAllRawatJalan() {
        $privileges_to_show_unit_group = $this->session->userdata('group_all_unit');
        $privileges_to_show_unit_group = explode("#", $privileges_to_show_unit_group);
        $subpoli = array('');
        foreach ($privileges_to_show_unit_group as $pkey => $pval) {
            if (strlen($pval) == 4) {
                $subpoli[] = $pval;
            }
        }
        $this->db->select('mins_kode, mins_nama, mins_label, mins_deskripsi, mins_resetno, mins_resetkwi, mins_parent, mins_level');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->order_by("MINS_NAMA", "asc");
        $this->db->where('MINS_PARENT', '01');
        $this->db->where('MINS_ISAKTIF', '1');
        $this->db->where_in('MINS_KODE', $subpoli);
        $data = $this->db->get();
        return $data;
    }

    //COMBO DINSAMIS SUB POLIKLINIK BY JENIS POLIKLINIK
    public function getSubPoliklinikByPoliklinik($key) {
        $this->db->select('mins_kode, mins_nama, mins_label, mins_deskripsi, mins_resetno, mins_resetkwi, mins_parent, mins_level, mins_max_regirj_with_reservasi');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->order_by("MINS_NO_URUT_TAMPIL,MINS_NAMA", "asc");
        $this->db->where('MINS_PARENT', $key);
        $this->db->where('MINS_ISAKTIF', '1');
        $data = $this->db->get();
        return $data;
    }

    public function getAllTitle() {
        $this->db->select('rttl_kode, rttl_nama, rttl_gender, rttl_isaktif');
        $this->db->from('REF_TITLE');
        $this->db->order_by("RTTL_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllSmf() {
        $this->db->select('msmf_kode, msmf_nama, msmf_deskripsi, msmf_isaktif');
        $this->db->from('MST_SMF');
        $this->db->order_by("MSMF_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function caripasien($sql) {
        $this->db->query($sql);
        $data = $this->db->get();
        return $data;
    }

    public function carilistpasien($sql) {
        $this->db->query($sql);
        $data = $this->db->get();
        return $data;
    }

    public function getDokter() {
        $kode = getKonstanta('cari_dokter');
        $this->db->select('distinct(mpg_kode),mpg_nama,mpg_gelar_depan,mpg_gelar_belakang');
        $this->db->where_in('RJJABF_KODE', $kode);
        $this->db->join('TRANS_JAB_FUNGSIONAL_PEG', 'MST_PEGAWAI.MPG_KODE=TRANS_JAB_FUNGSIONAL_PEG.MST_PEGAWAI_MPG_KODE');
        $this->db->join('REF_JENIS_JAB_FUNGSIONAL', 'REF_JENIS_JAB_FUNGSIONAL.RJJABF_KODE=TRANS_JAB_FUNGSIONAL_PEG.REF_JN_JB_FNG_RJJABF_KOD');
        $data = $this->db->get('MST_PEGAWAI');
        return $data;
    }

    //AKSI PENCARIAN DATA PASIEN
    public function getPasienByNorm($key) {
        $this->db->select("MPAS_NORM, to_char(MPAS_TGLDAFTAR, 'DD-MM-YYYY') as MPAS_TGLDAFTAR, MPAS_NAMA, MPAS_TMP_LHR, to_char(MPAS_TGL_LHR, 'DD-MM-YYYY') as MPAS_TGL_LHR, MPAS_GENDER, MPAS_NOTELP, MPAS_NOIDENT, MPAS_NOIDENT_2, MPAS_STATUS_WNI, MPAS_ALAMAT, MPAS_RT, MPAS_RW, MPAS_KODEPOS, MPAS_NAMA_SUTRI, MPAS_NAMA_AYAH, MPAS_NAMA_IBU, MPAS_FOTO, REF_SUKU_RSUKU_KODE, REF_BAHASA_RBHS_KODE, REF_TITLE_RTTL_KODE, REF_MARITAL_RMA_KODE, REF_AGAMA_RAG_KODE, REF_GOLDAR_RGD_KODE, REF_NEGARA_RNE_KODE, REF_PROPINSI_RPR_KODE, REF_KOTAKAB_RKO_KODE, REF_KECAMATAN_RKC_KODE, REF_KELURAHAN_RKL_KODE, REF_PEKERJAAN_RPK_KODE, REF_PENDIDIKAN_RPE_KODE, REF_PEKERJAAN_RPK_KODE_SUTRI, REF_PENDIDIKAN_RPE_KODE_SUTRI, REF_PEKERJAAN_RPK_KODE_AYAH, REF_PENDIDIKAN_RPE_KODE_AYAH, REF_PEKERJAAN_RPK_KODE_IBU, REF_PENDIDIKAN_RPE_KODE_IBU, MPAS_KODEBAYI, MPAS_NORM_IBU, MPAS_UMUR_PERKIRAAN, MPAS_STATUS_RM_PASIEN,MPAS_IS_MENINGGAL,MPAS_EMAIL,MPAS_FOTO, MPAS_IS_HAMBATAN_KOMUNIKASI, MPAS_NAMA_HAMBATAN, REF_PROPINSI_RPR_KODE_KTP, REF_KOTAKAB_RKO_KODE_KTP, REF_KECAMATAN_RKC_KODE_KTP, REF_KELURAHAN_RKL_KODE_KTP, MPAS_ALAMAT_KTP, MPAS_RT_KTP, MPAS_RW_KTP, MPAS_KODEPOS_KTP", FALSE);
        $this->db->from('MST_PASIEN');
        $this->db->order_by("MPAS_NORM", "asc");
        $this->db->where('MPAS_NORM', $key);
        $this->db->where("SUBSTR(MPAS_NORM,1,1) != 'x'", NULL, FALSE);
        $data = $this->db->get();
        return $data;
    }

    public function getStatusRegistrasiKeluar($norm='') {
        $res = $this->db->query("SELECT
                            REF_CARA_KELUAR_RCK_KODE, TREGKEL_NOMR, RCK.RCK_NAMA
                        FROM TRANS_REGISTRASI_KELUAR TRK
                        JOIN REF_CARA_KELUAR RCK ON RCK.RCK_KODE = TRK.REF_CARA_KELUAR_RCK_KODE
                        WHERE REF_CARA_KELUAR_RCK_KODE IN ('04','05')
                        AND TREGKEL_NOMR = '$norm'
                        ORDER BY TREGKEL_ID DESC")->row();
        return $res;
    }

    public function inputBiayaKartu($kunjId = '', $alasan = NULL) {
        $kunjungan = "SELECT TO_CHAR(TKPAS_TGL_REG,'DD-MM-YYYY HH24:MI:SS') AS TGL_REG,REF_JENIS_PELAYANAN_RJPLY_KODE, TKPAS_NOREG, TKPAS_NOMR, MST_UNIT_INSTALASI_MINS_KODE 
                        FROM TRANS_KUNJ_PASIEN 
                        WHERE TKPAS_ID = " . $kunjId;
        $kunjungan = $this->db->query($kunjungan)->row();
        $instalasi = $kunjungan->MST_UNIT_INSTALASI_MINS_KODE;
        $jenispelayanan = $kunjungan->REF_JENIS_PELAYANAN_RJPLY_KODE;
        $noreg = $kunjungan->TKPAS_NOREG;
        $nomr = $kunjungan->TKPAS_NOMR;
        $tgl_reg = $kunjungan->TGL_REG;

        $carabayar = "SELECT REF_CR_BYR_RCB_KODE FROM TRANS_CARA_BAYAR WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = " . $kunjId . " AND TCBYR_NO_URUT = 1";
        $carabayar = $this->db->query($carabayar)->row();
        $carabayar = $carabayar->REF_CR_BYR_RCB_KODE;

        $carabayar = explode('.', $carabayar);
        $carabayar = !empty($carabayar[0]) ? $carabayar[0] : $carabayar;

        $kartu = "SELECT
                        c1.MT_TARIF, c1.MST_PRODUK_MPRO_KODE 
                    FROM MAP_KARTU_PASIEN a1
                    INNER JOIN MAP_PEMERIKSAAN_PRODUK b1 ON a1.MAP_PMRKSN_PROD_MPPR_ID = b1.MPPR_ID
                    INNER JOIN MST_TARIF c1 ON b1.MST_PRODUK_MPRO_KODE = c1.MST_PRODUK_MPRO_KODE 
                    WHERE
                        a1.MST_UNIT_INTLS_MINS_KD = '" . $jenispelayanan . "' AND
                        a1.REF_CR_BYR_RCB_KD = '" . $carabayar . "' AND
                        SYSDATE BETWEEN c1.MT_TGL_AWAL AND c1.MT_TGL_AKHIR";
        $kartu = $this->db->query($kartu)->row();
        $tarif = $kartu->MT_TARIF;
        $produk = $kartu->MST_PRODUK_MPRO_KODE;

        //cek jika sudah ada kartu tidak batal di trans_pelayanan
        $sqlCheck = "SELECT
                    NVL(COUNT(TRANS_PELAYANAN_PASIEN.TPPAS_ID),0) AS EXIST
                FROM TRANS_PELAYANAN_PASIEN 
                JOIN MST_PRODUK ON MST_PRODUK.MPRO_KODE = TRANS_PELAYANAN_PASIEN.MST_PRODUK_MPRO_KODE
                WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = $kunjId
                AND MST_PRODUK.MPRO_PARENT = '09.00' --kartu
                AND NVL(TRANS_PELAYANAN_PASIEN.TPPAS_STATUS_BATAL,0) != 1";
        $isExist = $this->db->query($sqlCheck)->row();

        if (!empty($isExist->EXIST) && $isExist->EXIST != 0) {
            $tgl_ply = "SYSDATE";
        } else {
            $tgl_ply = "TO_DATE('" . $tgl_reg . "','DD-MM-YYYY HH24:MI:SS')";
        }
        //SELECT  FROM dual;
        $this->db->select('sc_trans_ply_pasien.nextval as trans_pelayanan_pasien_id');
        $this->db->from('DUAL');
        $plyPasien = $this->db->get()->row();
        $id = $plyPasien->TRANS_PELAYANAN_PASIEN_ID;

        $sql = "INSERT INTO TRANS_PELAYANAN_PASIEN (
                    TPPAS_ID, TPPAS_NOREG, TPPAS_NOMR, 
                    TPPAS_QTY, TPPAS_TGL_PLY, TPPAS_HARGA, 
                    TPPAS_STATUS_BATAL, TPPAS_LASTUPDATE, TRANS_KUNJ_PASIEN_TKPAS_ID, 
                    MST_PRODUK_MPRO_KODE, TPPAS_USERUPDATE,
                    MST_UNIT_INSTALASI_MINS_KODE) 
                VALUES ( 
                    '" . $id . "',
                    '" . $noreg . "',
                    '" . $nomr . "',
                    '1',
                    " . $tgl_ply . ",
                    '" . $tarif . "',
                    '0',
                    SYSDATE,
                    '" . $kunjId . "',
                    '" . $produk . "',
                    '" . $this->session->userdata('userid') . "',
                    '" . $jenispelayanan . "')";

        $this->db->query($sql);

        $sql = "INSERT INTO TRANS_CETAK_ULANG_KARTU 
                (
                    TCUK_ID, 
                    TRANS_KUNJ_TKPAS_ID, 
                    TCUK_NOREG, 
                    TCUK_NOMR, 
                    TCUK_TGL, 
                    REF_ALASAN_RALS_KODE, 
                    TCUK_KET_CETAK, 
                    TCUK_LASTUPDATE, 
                    TCUK_USERUPDATE
                )
                VALUES
                (
                    SC_TRANS_CETAK_ULANG_KARTU.nextval,
                    '" . $kunjId . "',
                    '" . $noreg . "',
                    '" . $nomr . "',
                    " . $tgl_ply . ",
                    '08',
                    NULL,
                    SYSDATE,
                    '" . $this->session->userdata('userid') . "'
                )";
        $this->db->query($sql);
    }

    public function getPasienByKunj($kunjId = '') {
        $sql = "SELECT
                    TKPAS_NOMR
                    ,KODE_POLI
                    ,POLI
                    ,TKPAS_NOURUT_INST
                    ,GOLDAR
                    ,AGAMA
                    ,MARITAL_STATUS
                    ,POLI_PERUJUK
                    ,TGL_MASUK
                    ,TGL_RUJUK
                    ,TKPAS_RUJUK_STATUS
                    ,TKPAS_NOREG
                    ,TKPAS_NOURUT_PAS
                    ,TKPAS_NOURUT_INST
                    ,TKPAS_NAMA_DR
                    ,MPAS_NAMA
                    ,CARA_MASUK
                    ,MPAS_TMP_LHR
                    ,TGL_DAFTAR_REVERSE
                    ,TGL_DAFTAR
                    ,JAM_DAFTAR
                    ,TGL_LAHIR
                    ,MPAS_ALAMAT
                    ,MPAS_GENDER
                    ,MPAS_RT
                    ,MPAS_RW
                    ,MPAS_NAMA_SUTRI
                    ,MPAS_NAMA_AYAH
                    ,MPAS_NAMA_IBU
                    ,PEND_PASIEN
                    ,PEND_AYAH
                    ,PEND_IBU
                    ,PEND_SUTRI
                    ,PEK_PASIEN
                    ,PEK_AYAH
                    ,PEK_IBU
                    ,PEK_SUTRI
                    ,PROPINSI
                    ,KABUPATEN
                    ,KECAMATAN
                    ,KELURAHAN
                    ,CARA_BAYAR
                    ,NAMA_PPKRS
                    ,ALAMAT_PPKRS
                    ,TKPAS_PPK_NAMA
                    ,NAMA_PEGAWAI
                    ,KODE_CARA_BAYAR
                    ,NOSJP
                    ,YEAR
                    ,MONTH
                    ,DAY
                    ,PETUGAS
                    ,CARA_KELUAR
                    ,KODE_CARA_KELUAR
                    ,TKPAS_IS_PRO_OPNAME
                    ,NAMA_DOKTER
                    ,PEMERIKSAAN
                    ,KODE_PEMERIKSAAN
                    ,MPAS_STATUS_RM_PASIEN
                    ,TGL_RUJUK_POLI
                    ,IS_ALLOW_PRINT_KARTU
                FROM (
                    SELECT TRANS_KUNJ_PASIEN.TKPAS_NOMR
                        ,(SELECT CASE WHEN MINS_STATUS_BYR = 1 THEN 0 ELSE 1 END FROM MST_UNIT_INSTALASI WHERE MINS_KODE = TRANS_KUNJ_PASIEN.MST_UNIT_INSTALASI_MINS_KODE) AS IS_ALLOW_PRINT_KARTU
                        ,(  
                            SELECT MINS_NAMA
                            FROM MST_UNIT_INSTALASI
                            WHERE MINS_KODE = TRANS_KUNJ_PASIEN.MST_UNIT_INSTALASI_MINS_KODE
                            ) AS POLI
                        ,(
                            SELECT MINS_NAMA
                            FROM MST_UNIT_INSTALASI
                            WHERE MINS_KODE = TRANS_KUNJ_PASIEN.MST_UNIT_INS_MINS_KODE_PERUJUK
                            ) AS POLI_PERUJUK
                        ,(
                            SELECT RCM_NAMA
                            FROM REF_CARA_MASUK
                            WHERE RCM_KODE = TRANS_KUNJ_PASIEN.REF_CARA_MASUK_RCM_KODE
                            ) AS CARA_MASUK
                        ,(
                            SELECT RGD_NAMA
                            FROM REF_GOLDAR
                            WHERE RGD_KODE = MST_PASIEN.REF_GOLDAR_RGD_KODE
                            ) AS GOLDAR
                        ,(
                            SELECT RAG_NAMA
                            FROM REF_AGAMA
                            WHERE RAG_KODE = MST_PASIEN.REF_AGAMA_RAG_KODE
                            ) AS AGAMA
                        ,(
                            SELECT RMA_NAMA
                            FROM REF_MARITAL
                            WHERE RMA_KODE = MST_PASIEN.REF_MARITAL_RMA_KODE
                            ) AS MARITAL_STATUS
                        ,(
                            SELECT MPPR_NAMA
                            FROM MAP_PEMERIKSAAN_PRODUK MPP
                            WHERE MPP.MPPR_ID = TRANS_KUNJ_PASIEN.MAP_PEMERIKSAAN_PRODUK_MPPR_ID) AS PEMERIKSAAN
			,TRANS_KUNJ_PASIEN.MAP_PEMERIKSAAN_PRODUK_MPPR_ID AS KODE_PEMERIKSAAN
                        ,TO_CHAR(TRANS_KUNJ_PASIEN.TKPAS_TGL_RUJUK, 'DD-MM-YYYY') AS TGL_RUJUK
                        ,TKPAS_RUJUK_STATUS
                        ,TRANS_KUNJ_PASIEN.MST_UNIT_INSTALASI_MINS_KODE AS KODE_POLI
                        ,TRANS_KUNJ_PASIEN.TKPAS_NOREG
                        ,TRANS_KUNJ_PASIEN.TKPAS_NOURUT_PAS
                        ,TRANS_KUNJ_PASIEN.TKPAS_NOURUT_INST
                        ,TRANS_KUNJ_PASIEN.TKPAS_PPK_NAMA
                        ,TRANS_KUNJ_PASIEN.TKPAS_NAMA_DR
                        ,TRANS_KUNJ_PASIEN.TKPAS_IS_PRO_OPNAME
                        ,(SELECT TRIM(MPG_GELAR_DEPAN||' '||MPG_NAMA||' '||MPG_GELAR_BELAKANG) FROM MST_PEGAWAI WHERE MPG_KODE = TRANS_KUNJ_PASIEN.MST_PEGAWAI_MPG_KODE) AS NAMA_DOKTER
                        ,MST_PASIEN.MPAS_NAMA
                        ,MST_PASIEN.MPAS_TMP_LHR
                        ,TO_CHAR(TRANS_KUNJ_PASIEN.TKPAS_TGL_REG, 'YYYYMMDD') AS TGL_DAFTAR_REVERSE
                        ,TO_CHAR(TRANS_KUNJ_PASIEN.TKPAS_TGL_REG, 'DD/MM/YYYY') AS TGL_DAFTAR
                        ,TO_CHAR(TRANS_KUNJ_PASIEN.TKPAS_TGL_REG, 'HH24:mi') AS JAM_DAFTAR
                        ,TO_CHAR(MST_PASIEN.MPAS_TGL_LHR, 'DD/MM/YYYY') AS TGL_LAHIR
                        ,TO_CHAR(MST_PASIEN.MPAS_TGLDAFTAR, 'DD/MM/YYYY') AS TGL_MASUK
                        ,MST_PASIEN.MPAS_ALAMAT
                        ,MST_PASIEN.MPAS_GENDER
                        ,MST_PASIEN.MPAS_RT
                        ,MST_PASIEN.MPAS_RW
                        ,MST_PASIEN.MPAS_NAMA_SUTRI
                        ,MST_PASIEN.MPAS_NAMA_AYAH
                        ,MST_PASIEN.MPAS_NAMA_IBU
                        ,MST_PASIEN.MPAS_STATUS_RM_PASIEN
                        ,(
                            SELECT RPE_NAMA
                            FROM REF_PENDIDIKAN
                            WHERE RPE_KODE = MST_PASIEN.REF_PENDIDIKAN_RPE_KODE
                            ) AS PEND_PASIEN
                        ,(
                            SELECT RPE_NAMA
                            FROM REF_PENDIDIKAN
                            WHERE RPE_KODE = MST_PASIEN.REF_PENDIDIKAN_RPE_KODE_AYAH
                            ) AS PEND_AYAH
                        ,(
                            SELECT RPE_NAMA
                            FROM REF_PENDIDIKAN
                            WHERE RPE_KODE = MST_PASIEN.REF_PENDIDIKAN_RPE_KODE_IBU
                            ) AS PEND_IBU
                        ,(
                            SELECT RPE_NAMA
                            FROM REF_PENDIDIKAN
                            WHERE RPE_KODE = MST_PASIEN.REF_PENDIDIKAN_RPE_KODE_SUTRI
                            ) AS PEND_SUTRI
                        ,(
                            SELECT RPK_NAMA
                            FROM REF_PEKERJAAN
                            WHERE RPK_KODE = MST_PASIEN.REF_PEKERJAAN_RPK_KODE_SUTRI
                            ) AS PEK_SUTRI
                        ,(
                            SELECT RPK_NAMA
                            FROM REF_PEKERJAAN
                            WHERE RPK_KODE = MST_PASIEN.REF_PEKERJAAN_RPK_KODE
                            ) AS PEK_PASIEN
                        ,(
                            SELECT RPK_NAMA
                            FROM REF_PEKERJAAN
                            WHERE RPK_KODE = MST_PASIEN.REF_PEKERJAAN_RPK_KODE_AYAH
                            ) AS PEK_AYAH
                        ,(
                            SELECT RPK_NAMA
                            FROM REF_PEKERJAAN
                            WHERE RPK_KODE = MST_PASIEN.REF_PEKERJAAN_RPK_KODE_IBU
                            ) AS PEK_IBU
                        ,(
                            SELECT REF_KOTAKAB.RKO_NAMA
                            FROM REF_KOTAKAB
                            WHERE REF_KOTAKAB.RKO_KODE = MST_PASIEN.REF_KOTAKAB_RKO_KODE
                            ) AS KABUPATEN
                        ,(
                            SELECT REF_PROPINSI.RPR_NAMA
                            FROM REF_PROPINSI
                            WHERE REF_PROPINSI.RPR_KODE = MST_PASIEN.REF_PROPINSI_RPR_KODE
                            ) AS PROPINSI
                        ,(
                            SELECT REF_KECAMATAN.RKC_NAMA
                            FROM REF_KECAMATAN
                            WHERE REF_KECAMATAN.RKC_KODE = MST_PASIEN.REF_KECAMATAN_RKC_KODE
                            ) AS KECAMATAN
                        ,(
                            SELECT REF_KELURAHAN.RKL_NAMA
                            FROM REF_KELURAHAN
                            WHERE REF_KELURAHAN.RKL_KODE = MST_PASIEN.REF_KELURAHAN_RKL_KODE
                            ) AS KELURAHAN
                        ,(
                            SELECT REF_CARA_BAYAR.RCB_NAMA
                            FROM TRANS_CARA_BAYAR
                            JOIN REF_CARA_BAYAR ON REF_CARA_BAYAR.RCB_KODE = TRANS_CARA_BAYAR.REF_CR_BYR_RCB_KODE
                            WHERE TRANS_CARA_BAYAR.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kunjId . "'
                                AND TRANS_CARA_BAYAR.TCBYR_NO_URUT = 1
                            ) AS CARA_BAYAR
                        ,(
                            SELECT TRANS_CARA_BAYAR.TCBYR_NAMA_PEG
                            FROM TRANS_CARA_BAYAR
                            WHERE TRANS_CARA_BAYAR.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kunjId . "'
                                AND TRANS_CARA_BAYAR.TCBYR_NO_URUT = 1
                            ) AS NAMA_PEGAWAI
                        ,(
                            SELECT TRANS_CARA_BAYAR.REF_CR_BYR_RCB_KODE
                            FROM TRANS_CARA_BAYAR
                            WHERE TRANS_CARA_BAYAR.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kunjId . "'
                                AND TRANS_CARA_BAYAR.TCBYR_NO_URUT = 1
                            ) AS KODE_CARA_BAYAR
                        ,(
                            SELECT TRANS_CARA_BAYAR.TCBYR_NOSJP
                            FROM TRANS_CARA_BAYAR
                            WHERE TRANS_CARA_BAYAR.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kunjId . "'
                                AND TRANS_CARA_BAYAR.TCBYR_NO_URUT = 1
                            ) AS NOSJP
                        ,(
                            SELECT MST_PPKRS.MPPKRS_NAMA
                            FROM MST_PPKRS
                            JOIN TRANS_KUNJ_PASIEN ON TRANS_KUNJ_PASIEN.MST_PPKRS_MPPKRS_KODE = MST_PPKRS.MPPKRS_KODE
                            WHERE TRANS_KUNJ_PASIEN.TKPAS_RUJUK_STATUS = 1      
                                AND TRANS_KUNJ_PASIEN.TKPAS_ID = '" . $kunjId . "'
                            ) AS NAMA_PPKRS
                        ,(
                            SELECT MST_PPKRS.MPPKRS_ALAMAT
                            FROM MST_PPKRS
                            JOIN TRANS_KUNJ_PASIEN ON TRANS_KUNJ_PASIEN.MST_PPKRS_MPPKRS_KODE = MST_PPKRS.MPPKRS_KODE
                            WHERE TRANS_KUNJ_PASIEN.TKPAS_RUJUK_STATUS = 1      
                                AND TRANS_KUNJ_PASIEN.TKPAS_ID = '" . $kunjId . "'
                            ) AS ALAMAT_PPKRS 
                        ,(
                            SELECT trunc(months_between(sysdate, MST_PASIEN.MPAS_TGL_LHR) / 12)
                            FROM DUAL
                            ) AS YEAR
                        ,(
                            SELECT trunc(mod(months_between(sysdate, MST_PASIEN.MPAS_TGL_LHR), 12))
                            FROM DUAL
                            ) AS MONTH
                        ,(
                            SELECT trunc(sysdate - add_months(MST_PASIEN.MPAS_TGL_LHR, trunc(months_between(sysdate, MST_PASIEN.MPAS_TGL_LHR) / 12) * 12 + trunc(mod(months_between(sysdate, MST_PASIEN.MPAS_TGL_LHR), 12))))
                            FROM DUAL
                            ) AS DAY
                        ,(
                            SELECT MU_NAMALENGKAP
                            FROM MST_USER
                            WHERE MU_USERID = TKPAS_USERINSERT
                            ) AS PETUGAS
                        ,(
                            SELECT RCK.RCK_NAMA 
                            FROM TRANS_REGISTRASI_KELUAR TRK 
                            JOIN REF_CARA_KELUAR RCK ON RCK.RCK_KODE = TRK.REF_CARA_KELUAR_RCK_KODE
                            WHERE TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kunjId . "') CARA_KELUAR
                        ,(
                            SELECT RCK.RCK_KODE 
                            FROM TRANS_REGISTRASI_KELUAR TRK 
                            JOIN REF_CARA_KELUAR RCK ON RCK.RCK_KODE = TRK.REF_CARA_KELUAR_RCK_KODE
                            WHERE TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kunjId . "') KODE_CARA_KELUAR
                        ,ROWNUM AS RNM
                        ,CASE 
                            WHEN MST_UNIT_INS_MINS_KODE_PERUJUK IS NOT NULL THEN 
                                (
                                    SELECT TO_CHAR(MAX(TKPAS_TGL_REG), 'DD-MM-YYYY')
                                    FROM TRANS_KUNJ_PASIEN SUB_TKP
                                    WHERE TRANS_KUNJ_PASIEN.TKPAS_NOREG_ASAL = SUB_TKP.TKPAS_NOREG
                                            AND TKPAS_ISBATAL = '0'
                                            AND REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_JALAN . "'
                                )
                            ELSE NULL
                        END AS TGL_RUJUK_POLI                        
                    FROM TRANS_KUNJ_PASIEN
                    INNER JOIN MST_PASIEN ON MST_PASIEN.MPAS_NORM = TRANS_KUNJ_PASIEN.TKPAS_NOMR
                    WHERE TKPAS_ID = '" . $kunjId . "'
                    )
                WHERE RNM = 1";
        $data = $this->db->query($sql)->row();
        return $data;
    }

    //AKSI GET KELAS KEPERAWATAN
    public function getKelasFasilitas($inst, $gol) {
        $data = $this->ora_call_procedure('GET_KELAS_KEPERAWATAN_FAS', array(
            ':pKodeUnitInsts' => $inst,
            ':pKodeGolPegawai' => $gol,
            ':retval' => ''
        ));
        return $data;
    }

    public function getKelasFasilitasWithHubPst($inst, $jnsPeg, $gol, $hubPst, $tglRegistrasi) {
        $this->db->join('REF_KELAS', 'MST_DISPENSASI_FASILITAS.REF_KELAS_RKLS_KODE=REF_KELAS.RKLS_KODE');
        $this->db->where('REF_JENIS_PEGAWAI_RJPG_KODE', $jnsPeg);
        $this->db->where('REF_GOLONGAN_PEGAWAI_RGPG_KODE', $gol);
        $this->db->where('REF_HUB_PST_RHPST_KODE', $hubPst);
        $this->db->where('MDFAS_TGL_AKHIR >', "TO_DATE('" . $tglRegistrasi . "','DD-MM-YYYY HH24:MI:SS')", FALSE);
        $this->db->where('MDFAS_TGL_AWAL <', "TO_DATE('" . $tglRegistrasi . "','DD-MM-YYYY HH24:MI:SS')", FALSE);
        $qry = $this->db->get('MST_DISPENSASI_FASILITAS');

        return $qry;
    }

    //AKSI STATUS PESERTA
    public function getAllStatusPeserta() {
        $this->db->select('rhpst_kode, rhpst_nama, rhpst_isaktif, rhpst_kode_bpjs');
        $this->db->from('REF_HUBUNGAN_PESERTA');
        $this->db->where('RHPST_ISAKTIF', '1');
        $this->db->order_by("RHPST_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    //AKSI GOLONGAN PESERTA
    public function getAllGolonganPeserta($unitInstalasi) {
        $this->db->select('distinct(rgp_kode), rgp_nama, rgp_isaktif, rgp_kode_askes');
        $this->db->from('REF_GOL_PESERTA');
        $this->db->join('MST_PLYRWT_DIJAMIN', 'MST_PLYRWT_DIJAMIN.REF_GOL_PESERTA_RGP_KODE=REF_GOL_PESERTA.RGP_KODE');
        $this->db->where('RGP_ISAKTIF', '1');
        $this->db->where('MST_UNIT_INSTALASI_MINS_KODE', $unitInstalasi);
        $this->db->order_by("RGP_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    //AKSI GOLONGAN PEGAWAI
    public function getAllGolonganPegawai($unitInstalasi) {
        $this->db->select('distinct(rgpg_kode), rgpg_nama, rgpg_parent, rgpg_level');
        $this->db->from('REF_GOLONGAN_PEGAWAI');
        $this->db->join('MST_DISPENSASI_FASILITAS', 'MST_DISPENSASI_FASILITAS.REF_GOLONGAN_PEGAWAI_RGPG_KODE=REF_GOLONGAN_PEGAWAI.RGPG_KODE');
        $this->db->order_by("RGPG_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getGolonganPegawaiLevel0() {
        $this->db->where('RGPG_LEVEL', '0');
        $data = $this->db->get('REF_GOLONGAN_PEGAWAI');
        return $data;
    }

    public function getKelasRawat($jp, $crBayar, $gol) {
        $data = $this->ora_call_procedure('GET_KELAS_KEPERAWATAN', array(
            ':pKodeCaraBayar' => $crBayar,
            ':pKodeInstalasi' => $jp,
            ':pGolonganPsrta' => $gol,
            ':retval' => ''
        ));
        return $data;
    }

    //AKSI PEMERIKSAN PRODUK
    public function getAllPemeriksaan() {
        $this->db->select('mppr_id, mppr_nama');
        $this->db->join('MST_PRODUK', 'MST_PRODUK.MPRO_KODE=MAP_PEMERIKSAAN_PRODUK.MST_PRODUK_MPRO_KODE');
        $this->db->where('REF_KATEGORI_PLY_RKPL_KODE', '1');
        $data = $this->db->get('MAP_PEMERIKSAAN_PRODUK');
        return $data;
    }

    //AKSI HUBUNGAN PESERTA
    public function getAllHubPeserta($unitInstalasi) {
        $this->db->select('distinct(rhpst_kode), rhpst_nama');
        $this->db->from('REF_HUBUNGAN_PESERTA');
        $this->db->join('MST_DISPENSASI_FASILITAS', 'MST_DISPENSASI_FASILITAS.REF_HUB_PST_RHPST_KODE=REF_HUBUNGAN_PESERTA.RHPST_KODE');
        $data = $this->db->get();
        return $data;
    }

    //AKSI HUBUNGAN KELUARGA
    public function getAllHubKeluarga() {
        $data = $this->db->get('REF_HUBUNGAN_KELUARGA');
        return $data;
    }

    //AKSI PENCARIAN PEGAWAI
    public function getCariPegawai($key) {
        $data = $this->ora_call_procedure_cursor('VIEW_PEGAWAI', array(
            ':pTipe' => 'byidname',
            ':pParam' => '%' . $key . '%',
            ':pCursor' => ''
        ));
        return $data;
    }

    //AKSI UBAH POLIKLINIK
    function ubahpoli($ubahpoli) {
        $data = $this->ora_call_procedure('SP_UBAH_POLI', $ubahpoli);
        return $data;
    }

    function getPemeriksaanByKlinik($subKlinik) {
        $this->db->join('MAP_PEMERIKSAAN_PRODUK', 'MAP_PEMERIKSAAN_INSTALASI.MAP_PMRKS_PROD_MPPR_ID=MAP_PEMERIKSAAN_PRODUK.MPPR_ID');
        $this->db->where('MST_INSTALASI_MINS_KODE', $subKlinik);
        $this->db->where('MAP_PEMERIKSAAN_INSTALASI.MPINS_ISAKTIF', 1);
        $this->db->order_by("MAP_PEMERIKSAAN_INSTALASI.MPINS_URUTAN", "ASC");
        // $this->db->order_by("CAST(MPPR_ID AS NUMBER(10))", "ASC");
        $rowSubklinik = $this->db->get('MAP_PEMERIKSAAN_INSTALASI');

        if ($rowSubklinik->num_rows() > 0) {
            return $rowSubklinik;
        } else {
            $klinik = substr($subKlinik, 0, 4);

            $this->db->join('MAP_PEMERIKSAAN_PRODUK', 'MAP_PEMERIKSAAN_INSTALASI.MAP_PMRKS_PROD_MPPR_ID=MAP_PEMERIKSAAN_PRODUK.MPPR_ID');
            $this->db->where('MST_INSTALASI_MINS_KODE', $klinik);
            $this->db->order_by("MAP_PEMERIKSAAN_INSTALASI.MPINS_URUTAN", "ASC");
            // $this->db->order_by("CAST(MPPR_ID AS NUMBER(10))", "ASC");
            $rowKlinik = $this->db->get('MAP_PEMERIKSAAN_INSTALASI');

            if ($rowKlinik->num_rows() > 0) {
//                return $rowKlinik->row()->MAP_PMRKS_PROD_MPPR_ID;
                return $rowKlinik;
            } else {
                $pelayanan = substr($subKlinik, 0, 2);

                $this->db->join('MAP_PEMERIKSAAN_PRODUK', 'MAP_PEMERIKSAAN_INSTALASI.MAP_PMRKS_PROD_MPPR_ID=MAP_PEMERIKSAAN_PRODUK.MPPR_ID');
                $this->db->where('MST_INSTALASI_MINS_KODE', $pelayanan);
                $this->db->order_by("MAP_PEMERIKSAAN_INSTALASI.MPINS_URUTAN", "ASC");
                // $this->db->order_by("CAST(MPPR_ID AS NUMBER(10))", "ASC");
                $rowPelayanan = $this->db->get('MAP_PEMERIKSAAN_INSTALASI');

                if ($rowPelayanan->num_rows() > 0) {
//                    return $rowPelayanan->row()->MAP_PMRKS_PROD_MPPR_ID;
                    return $rowPelayanan;
                } else {
                    return FALSE;
                }
            }
        }
    }

    function getPemeriksaanBySmf($kode_smf,$kode_poliklinik='') {
        $res = array();
        $sql = "SELECT TK.REF_JNS_TNGKRJ_RJKTK_KODE FROM TRANS_KETENAGAKERJAAN TK
                WHERE TK.MST_PEG_MPG_KODE = '" . $kode_smf . "'
                AND TK.TKTK_ISAKTIF = 1";
        $kode = $this->db->query($sql)->row();
        if (!empty($kode->REF_JNS_TNGKRJ_RJKTK_KODE)) {
            if (!empty($kode_poliklinik)) {
                $sql2 = "SELECT MPP.MPPR_ID FROM MAP_PEMERIKSAAN_PRODUK MPP WHERE MPP.REF_JNS_TNGKRJ_RJKTK_KODE LIKE '%".$kode->REF_JNS_TNGKRJ_RJKTK_KODE."%'
                    AND MPP.MPPR_JENIS_SHIFT = (SELECT MINS_JENIS_SHIFT FROM MST_UNIT_INSTALASI WHERE MINS_KODE = '".$kode_poliklinik."')";
            } else {
                $sql2 = "SELECT MPP.MPPR_ID, MPP.MPPR_NAMA FROM MAP_PEMERIKSAAN_PRODUK MPP
                    WHERE MPP.REF_JNS_TNGKRJ_RJKTK_KODE LIKE '%" . $kode->REF_JNS_TNGKRJ_RJKTK_KODE . "%'";
            }
            $res = $this->db->query($sql2)->result();
        }
        return $res;
    }

    function getPemeriksaanBySmfByKlinik($kode_smf='',$klinik='') {
        $res = array();
        $sql = "SELECT TK.REF_JNS_TNGKRJ_RJKTK_KODE FROM TRANS_KETENAGAKERJAAN TK
                WHERE TK.MST_PEG_MPG_KODE = '" . $kode_smf . "'
                AND TK.TKTK_ISAKTIF = 1";
        $kode = $this->db->query($sql)->row();
        if (!empty($kode->REF_JNS_TNGKRJ_RJKTK_KODE)) {
            $sql2 = "SELECT MPP.MPPR_ID, MPP.MPPR_NAMA FROM MAP_PEMERIKSAAN_PRODUK MPP
                    JOIN MAP_PEMERIKSAAN_INSTALASI MPI ON MPI.MAP_PMRKS_PROD_MPPR_ID = MPP.MPPR_ID AND MPI.MST_INSTALASI_MINS_KODE = '".$klinik."' AND MPI.MPINS_ISAKTIF = 1
                    WHERE MPP.REF_JNS_TNGKRJ_RJKTK_KODE LIKE '%" . $kode->REF_JNS_TNGKRJ_RJKTK_KODE . "%'";
            $res = $this->db->query($sql2)->result();
        }
        return $res;
    }

    function getSmfDmy() {
        // PEMERIKSAAN REGULER
        $this->db->select('mpg_kode,mpg_nama,mst_smf_msmf_kode');
        $this->db->where('MPG_TIPE_PEGAWAI', '3');
//        $this->db->or_where('MPG_TIPE_PEGAWAI', '5');
        $this->db->or_where('MPG_TIPE_PEGAWAI', '6');
        $this->db->order_by('MPG_NAMA', 'ASC');
        $data = $this->db->get('MST_PEGAWAI');
        return $data;
    }

    function getSmfDmyByParams($kdPemeriksaan, $subUnitInst, $enableFilterByActiveDate = FALSE, $param = array()) {
        $ret = FALSE;
        if (!empty($param['tgl_periksa'])) {
            $tanggal = $param['tgl_periksa'];
            $mst_instalasi_mins_kode = $subUnitInst;
            $sql_jadwal_dokter = "SELECT PEGAWAI.*, MDP.MDPLY_NAMA AS NAMA_DIVISI FROM
                (
                    SELECT
                        (CASE WHEN B.NAMA IS NULL THEN A.NAMA ELSE B.NAMA END) AS NAMA_DOKTER,
                        (CASE WHEN B.MST_PEG_MPG_KODE IS NULL THEN A.MST_PEG_MPG_KODE ELSE B.MST_PEG_MPG_KODE END) AS MPG_KODE,
                        (CASE WHEN A.JAM_AWAL IS NULL THEN B.JAM_AWAL ELSE A.JAM_AWAL END) AS JAM_AWAL,
                        (CASE WHEN A.JAM_AKHIR IS NULL THEN B.JAM_AKHIR ELSE A.JAM_AKHIR END) AS JAM_AKHIR,
                        (CASE WHEN A.KUOTA IS NULL THEN B.KUOTA ELSE A.KUOTA END) AS KUOTA,
                        NVL((CASE WHEN A.KUOTA_ONLINE IS NULL THEN B.KUOTA_ONLINE ELSE A.KUOTA_ONLINE END),0) AS KUOTA_ONLINE,
                        (CASE WHEN A.SHIFT IS NULL THEN B.SHIFT ELSE A.SHIFT END) AS SHIFT,
                        B.KODE_DIVISI
                    FROM (
                        SELECT
                            (MPG_GELAR_DEPAN || ' ' || MPG_NAMA || ' ' || MPG_GELAR_BELAKANG) AS NAMA,
                            TPD.MST_PEG_MPG_KODE,
                            TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                            TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                            TPD.TPDKR_KUOTA AS KUOTA,
                            TPD.TPDKR_KUOTA_ONLINE AS KUOTA_ONLINE,
                            NVL(TPD.TPDKR_SHIFT,1) AS SHIFT
                        FROM TRANS_PRAKTEK_DOKTER  TPD
                        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = 1
                        WHERE TO_CHAR(TPDKR_TGL,'DD-MM-YYYY') = '$tanggal'
                        AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                    ) A
                    RIGHT JOIN
                    (
                        SELECT
                            (MPG_GELAR_DEPAN || ' ' || MPG_NAMA || ' ' || MPG_GELAR_BELAKANG) AS NAMA, 
                            MPD.MST_PEG_MPG_KODE,
                            TO_CHAR(MPD.MPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                            TO_CHAR(MPD.MPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR, 
                            MPD.MPDKR_KUOTA AS KUOTA,
                            MPD.MPDKR_KUOTA_ONLINE AS KUOTA_ONLINE,
                            MPD.MST_DIV_PLY_MDPLY_KODE AS KODE_DIVISI,
                            MPD.MPDKR_SHIFT AS SHIFT
                        FROM MST_PRAKTEK_DOKTER MPD
                        JOIN REF_HARI RH ON RH.RHARI_NAMA = UPPER(MPD.MPDKR_HARI)
                        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = 1
                        WHERE MPD.MPDKR_ISAKTIF = 1
                        AND TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY'), 'D') = RH.RHARI_KODE_DB
                        AND TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN NVL(MPD.MPDKR_TGL_MULAI,TO_DATE('20210101','YYYYMMDD')) AND NVL(MPD.MPDKR_TGL_AKHIR,SYSDATE+90)
                        AND MPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                        MINUS
                        SELECT
                            (MPG_GELAR_DEPAN || ' ' || MPG_NAMA || ' ' || MPG_GELAR_BELAKANG) AS NAMA,
                            TPD.MST_PEG_MPG_KODE,
                            TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                            TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                            NVL(TPD.TPDKR_KUOTA,0) AS KUOTA,
                            NVL(TPD.TPDKR_KUOTA_ONLINE,0) AS KUOTA_ONLINE,
                            (SELECT MST_DIV_PLY_MDPLY_KODE FROM MST_PRAKTEK_DOKTER WHERE MST_PEG_MPG_KODE = MP.MPG_KODE AND MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode' AND MPDKR_ISAKTIF = 1 AND ROWNUM = 1) AS KODE_DIVISI,
                            NVL(TPD.TPDKR_SHIFT,1) AS SHIFT
                        FROM TRANS_PRAKTEK_DOKTER  TPD
                        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = 1
                        WHERE TO_CHAR(TPDKR_TGL,'DD-MM-YYYY') = '$tanggal'
                        AND TPD.REF_STAT_DOK_RSD_KODE IN (2,3)
                        AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                    ) B
                    ON A.MST_PEG_MPG_KODE = B.MST_PEG_MPG_KODE AND A.SHIFT = B.SHIFT
                    UNION
                    SELECT
                        (MPG_GELAR_DEPAN || ' ' || MPG_NAMA || ' ' || MPG_GELAR_BELAKANG) AS NAMA,
                        TPD.MST_PEG_MPG_KODE,
                        TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                        TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                        NVL(TPD.TPDKR_KUOTA,0) AS KUOTA,
                        NVL(TPD.TPDKR_KUOTA_ONLINE,0) AS KUOTA_ONLINE,
                        NVL(TPD.TPDKR_SHIFT,1) AS SHIFT,
                        (SELECT MST_DIV_PLY_MDPLY_KODE FROM MST_PRAKTEK_DOKTER WHERE MST_PEG_MPG_KODE = MP.MPG_KODE AND MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode' AND MPDKR_ISAKTIF = 1 AND ROWNUM = 1) AS KODE_DIVISI
                    FROM TRANS_PRAKTEK_DOKTER  TPD
                    JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = 1
                    WHERE TO_CHAR(TPDKR_TGL,'DD-MM-YYYY') = '$tanggal'
                    AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                    AND TPD.REF_STAT_DOK_RSD_KODE = 1
                    UNION
                    SELECT
                        (MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG) AS NAMA, --pengganti
                        TPD.MST_PEG_MPG_KODE_GANTI,
                        TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                        TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                        NVL(TPD.TPDKR_KUOTA,0) AS KUOTA,
                        NVL(TPD.TPDKR_KUOTA_ONLINE,0) AS KUOTA_ONLINE,
                        NVL(TPD.TPDKR_SHIFT,1) AS SHIFT,
                        (SELECT MST_DIV_PLY_MDPLY_KODE FROM MST_PRAKTEK_DOKTER WHERE MST_PEG_MPG_KODE = TPD.MST_PEG_MPG_KODE
                         AND MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode' AND MPDKR_ISAKTIF = 1 AND ROWNUM = 1) AS KODE_DIVISI
                    FROM TRANS_PRAKTEK_DOKTER  TPD
                    JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE_GANTI AND MP.MPG_ISAKTIF = 1
                    JOIN MST_PEGAWAI MP2 ON MP2.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP2.MPG_ISAKTIF = 1
                    WHERE TO_CHAR(TPDKR_TGL,'DD-MM-YYYY') = '$tanggal'
                    AND TPD.REF_STAT_DOK_RSD_KODE = 3
                    AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                    MINUS
                    SELECT
                        (MPG_GELAR_DEPAN || ' ' || MPG_NAMA || ' ' || MPG_GELAR_BELAKANG) AS NAMA,
                        TPD.MST_PEG_MPG_KODE,
                        TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                        TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                        NVL(TPD.TPDKR_KUOTA,0) AS KUOTA,
                        NVL(TPD.TPDKR_KUOTA_ONLINE,0) AS KUOTA_ONLINE,
                        NVL(TPD.TPDKR_SHIFT,1) AS SHIFT,
                        (SELECT MST_DIV_PLY_MDPLY_KODE FROM MST_PRAKTEK_DOKTER WHERE MST_PEG_MPG_KODE = MP.MPG_KODE AND MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode' AND MPDKR_ISAKTIF = 1 AND ROWNUM = 1) AS KODE_DIVISI
                    FROM TRANS_PRAKTEK_DOKTER  TPD
                    JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = 1
                    WHERE TO_CHAR(TPDKR_TGL,'DD-MM-YYYY') = '$tanggal'
                    AND TPD.REF_STAT_DOK_RSD_KODE = 2
                    AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                ) PEGAWAI
                INNER JOIN TRANS_SIP_DOKTER TSD ON TSD.MST_PEGAWAI_MPG_KODE = PEGAWAI.MPG_KODE AND TSD.TSD_IS_AKTIF = 1 AND to_date('$tanggal', 'DD-MM-YYYY') BETWEEN TSD.TSD_TGL_AWAL AND TSD.TSD_TGL_AKHIR
                LEFT JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = PEGAWAI.KODE_DIVISI
                WHERE PEGAWAI.KODE_DIVISI IS NOT NULL";
        }

        if ($kdPemeriksaan != '19') {
            $this->db->select('ref_frm_tnd_rftind_kd');
            $this->db->select('mppr_jenis');
            $this->db->where('REF_FRM_TND_RFTIND_KD', '01');
            $this->db->where('MPPR_ID', $kdPemeriksaan);
            $formasi = $this->db->get('MAP_PEMERIKSAAN_PRODUK')->row();
            if (!empty($formasi->REF_FRM_TND_RFTIND_KD) && $formasi->REF_FRM_TND_RFTIND_KD == '01') {
                $is_have_sip = 1;
                $jenisDokter = !empty($formasi->MPPR_JENIS) ? $formasi->MPPR_JENIS : 0;
            } else {
                $is_have_sip = 0;
                $jenisDokter = 0;
            }
            // IF REGULER -> TAMPILKAN SMF DUMMY
            $tipePegawai = array();
            if ($kdPemeriksaan == '1') {
                $tipePegawai = getKonstanta('cari_resident');
                $jenisTenagaKerja = '01'; // kode jenis tenaga kerja umum
            } else if ($kdPemeriksaan == '11') {
                $tipePegawai = 3; // KODE SMF DUMMY: 3
                $jenisTenagaKerja = '';
            } else if ($kdPemeriksaan == '3') {
                $jenisTenagaKerja = '23'; //Dokter Konsulen
            } else if ($kdPemeriksaan == '2') {
                $jenisTenagaKerja = '02'; //Dokter Spesialis
            } else {
                $tipePegawai = getKonstanta('tipe_pegawai_dokter'); // kode: 1
                $jenisTenagaKerja = '';
            }

            $this->db->select('mp1.mpg_kode');
            $this->db->select('mp1.mpg_nama');
            $this->db->select('mp1.mpg_gelar_belakang');
            $this->db->select("(CASE WHEN (MP1.MPG_TIPE_PEGAWAI = 1 AND MP1.MST_SMF_MSMF_KODE IS NOT NULL) THEN 1 ELSE 0 END) AS IS_DOKTER", FALSE);
            $this->db->join('MAP_PEMERIKSAAN_INSTALASI MPI1', 'MDUI1.MST_INSTALASI_MINS_KODE=MPI1.MST_INSTALASI_MINS_KODE');
            $this->db->join('MST_PEGAWAI MP1', 'MDUI1.MST_PEGAWAI_MPG_KODE=MP1.MPG_KODE');
            $this->db->join('MAP_PEMERIKSAAN_PRODUK MPP1', 'MPI1.MAP_PMRKS_PROD_MPPR_ID=MPP1.MPPR_ID AND MPP1.REF_FRM_TND_RFTIND_KD IS NOT NULL', FALSE);
            if ($jenisDokter == 1 || $jenisDokter == 2) {
                $this->db->select("(SELECT COUNT(TSD.TSD_ID) FROM TRANS_SIP_DOKTER TSD WHERE TSD.MST_PEGAWAI_MPG_KODE = MP1.MPG_KODE AND TO_CHAR(TSD.TSD_TGL_AWAL,'YYYYMMDD') <= TO_CHAR(SYSDATE,'YYYYMMDD') AND TO_CHAR(TSD.TSD_TGL_AKHIR,'YYYYMMDD') >= TO_CHAR(SYSDATE,'YYYYMMDD') AND TSD.TSD_IS_AKTIF = 1) AS SIP_AKTIF", FALSE);
            } else {
                $this->db->select("(CASE WHEN (TO_CHAR(TSD.TSD_TGL_AWAL,'YYYYMMDD') <= TO_CHAR(SYSDATE,'YYYYMMDD') AND TSD.TSD_TGL_AKHIR > SYSDATE) THEN 1 ELSE 0 END) AS SIP_AKTIF", FALSE);
                $this->db->join('TRANS_SIP_DOKTER TSD', 'MDUI1.MST_PEGAWAI_MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE AND TSD.TSD_IS_AKTIF = 1', 'left');
            }
            $this->db->where('MPI1.MAP_PMRKS_PROD_MPPR_ID', $kdPemeriksaan);
            $this->db->where('MDUI1.MST_INSTALASI_MINS_KODE', $subUnitInst);
            $this->db->where('MDUI1.MDUI_ISAKTIF', 1);
            $this->db->where('NVL(MDUI1.MDUI_JENIS,0)', $jenisDokter, FALSE);
            $this->db->where('MDUI1.MDUI_ISAKTIF', '1');
            $this->db->where('MP1.MPG_ISAKTIF', '1');
            
            // mulai mantis #1255 diganti
            // if ($enableFilterByActiveDate) {
            //         $where = "TRUNC(SYSDATE) BETWEEN TRUNC(MDUI1.MDUI_TGL_AWAL) AND TRUNC(MDUI1.MDUI_TGL_AKHIR)";
            //         $this->db->where($where);
            // }
            
            $this->db->where_in('MP1.MPG_TIPE_PEGAWAI', $tipePegawai);
            $this->db->from('MAP_DOKTER_UNIT_INSTALASI MDUI1',FALSE);
            $subQuery1 = $this->db->_compile_select();

            $this->db->_reset_select();

            $this->db->select('mp.mpg_kode');
            $this->db->select('mp.mpg_nama');
            $this->db->select('mp.mpg_gelar_belakang');
            $this->db->select("(CASE WHEN (MP.MPG_TIPE_PEGAWAI = 1 AND MP.MST_SMF_MSMF_KODE IS NOT NULL) THEN 1 ELSE 0 END) AS IS_DOKTER", FALSE);
            $this->db->select("(CASE WHEN (TSD.TSD_TGL_AWAL < SYSDATE AND TSD.TSD_TGL_AKHIR > SYSDATE) THEN 1 ELSE 0 END) AS SIP_AKTIF", FALSE);
            $this->db->from('MAP_DOKTER_UNIT_INSTALASI MDUI');
            $this->db->join('TRANS_KETENAGAKERJAAN TK', 'TK.MST_PEG_MPG_KODE = MDUI.MST_PEGAWAI_MPG_KODE');
            $this->db->join('MST_PEGAWAI MP', 'MP.MPG_KODE = TK.MST_PEG_MPG_KODE');
            if ($jenisDokter == 1) {
                $this->db->join('TRANS_SIP_DOKTER TSD', 'MDUI.MST_PEGAWAI_MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE AND TSD.TSD_IS_AKTIF = 1', 'inner');
            } else {
                $this->db->join('TRANS_SIP_DOKTER TSD', 'MDUI.MST_PEGAWAI_MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE AND TSD.TSD_IS_AKTIF = 1', 'left');
            }
            // $this->db->where("TSD.TSD_TGL_AKHIR", "(SELECT MAX(TSD2.TSD_TGL_AKHIR) FROM TRANS_SIP_DOKTER TSD2 WHERE TSD2.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE)", FALSE);
            $this->db->where("TSD.TSD_TGL_AWAL < SYSDATE AND TSD.TSD_TGL_AKHIR > SYSDATE", null, FALSE);
            $this->db->where('MDUI.MST_INSTALASI_MINS_KODE', $subUnitInst);
            // if ($kdPemeriksaan !== '25') { //poli sore tampilkan semua dokter
            //     $this->db->where('TK.REF_JNS_TNGKRJ_RJKTK_KODE', $jenisTenagaKerja);
            // }
            $this->db->where("TK.REF_JNS_TNGKRJ_RJKTK_KODE IN (
                        SELECT
                            trim(COLUMN_VALUE) AS RJKTK_KODE
                        FROM MAP_PEMERIKSAAN_PRODUK,
                            xmltable(('\"'
                            || REPLACE(REF_JNS_TNGKRJ_RJKTK_KODE, '|', '\",\"')
                            || '\"'))
                        WHERE MPPR_ID = $kdPemeriksaan
                    )", null, FALSE);
            $this->db->where('MDUI.MDUI_ISAKTIF', '1');
            $this->db->where('TK.TKTK_ISAKTIF', '1');
            $this->db->where('MP.MPG_ISAKTIF', '1');
            $subQuery2 = $this->db->_compile_select();

            $this->db->_reset_select();

            if ($kdPemeriksaan == '1') {
                $sql = "SELECT MPG_KODE, MPG_NAMA, MPG_GELAR_BELAKANG, IS_DOKTER, (CASE WHEN SUM(SIP_AKTIF) > 0 THEN 1 ELSE 0 END) AS SIP_AKTIF
                    FROM (
                        ($subQuery1 UNION $subQuery2)
                    ) GROUP BY MPG_KODE, MPG_NAMA, MPG_GELAR_BELAKANG, IS_DOKTER
                    ORDER BY MPG_NAMA ASC";
            } else {
                $sql = "SELECT MPG_KODE, MPG_NAMA, MPG_GELAR_BELAKANG, IS_DOKTER, (CASE WHEN SUM(SIP_AKTIF) > 0 THEN 1 ELSE 0 END) AS SIP_AKTIF
                    FROM (
                        ($subQuery2)
                    ) GROUP BY MPG_KODE, MPG_NAMA, MPG_GELAR_BELAKANG, IS_DOKTER
                    ORDER BY MPG_NAMA ASC";
            }

            if (!empty($sql_jadwal_dokter)) {
                $where_baca_jadwal = (PEMERIKSAAN_IRJ_BACA_JADWAL_DOKTER) ? 'WHERE NAMA_DOKTER IS NOT NULL' : '';
                $sql = "SELECT * FROM ($sql_jadwal_dokter) X RIGHT JOIN ($sql) Y ON X.MPG_KODE = Y.MPG_KODE $where_baca_jadwal ORDER BY MPG_NAMA";
            }

            $qry = $this->db->query($sql);

            if ($qry->num_rows() > 0) {
                $ret = $qry;
            } else {
                $unitInst = substr($subUnitInst, 0, 4);
                $this->db->select('mp1.mpg_kode');
                $this->db->select('mp1.mpg_nama');
                $this->db->select('mp1.mpg_gelar_belakang');
                $this->db->select("(CASE WHEN (MP1.MPG_TIPE_PEGAWAI = 1 AND MP1.MST_SMF_MSMF_KODE IS NOT NULL) THEN 1 ELSE 0 END) AS IS_DOKTER", FALSE);
                $this->db->join('MAP_PEMERIKSAAN_INSTALASI MPI1', 'MDUI1.MST_INSTALASI_MINS_KODE=MPI1.MST_INSTALASI_MINS_KODE');
                $this->db->join('MST_PEGAWAI MP1', 'MDUI1.MST_PEGAWAI_MPG_KODE=MP1.MPG_KODE');
                $this->db->join('MAP_PEMERIKSAAN_PRODUK MPP1', 'MPI1.MAP_PMRKS_PROD_MPPR_ID=MPP1.MPPR_ID AND MPP1.REF_FRM_TND_RFTIND_KD IS NOT NULL', FALSE);
                if ($jenisDokter == 1 || $jenisDokter == 2) {
                    $this->db->select("(SELECT COUNT(TSD.TSD_ID) FROM TRANS_SIP_DOKTER TSD WHERE TSD.MST_PEGAWAI_MPG_KODE = MP1.MPG_KODE AND TO_CHAR(TSD.TSD_TGL_AWAL,'YYYYMMDD') <= TO_CHAR(SYSDATE,'YYYYMMDD') AND TO_CHAR(TSD.TSD_TGL_AKHIR,'YYYYMMDD') >= TO_CHAR(SYSDATE,'YYYYMMDD') AND TSD.TSD_IS_AKTIF = 1) AS SIP_AKTIF", FALSE);
                } else {
                    $this->db->select("(CASE WHEN (TO_CHAR(TSD.TSD_TGL_AWAL,'YYYYMMDD') <= TO_CHAR(SYSDATE,'YYYYMMDD') AND TSD.TSD_TGL_AKHIR > SYSDATE) THEN 1 ELSE 0 END) AS SIP_AKTIF", FALSE);
                    $this->db->join('TRANS_SIP_DOKTER TSD', 'MDUI1.MST_PEGAWAI_MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE AND TSD.TSD_IS_AKTIF = 1', 'left');
                }
                $this->db->where('MPI1.MAP_PMRKS_PROD_MPPR_ID', $kdPemeriksaan);
                $this->db->where('MDUI1.MST_INSTALASI_MINS_KODE', $unitInst);
                $this->db->where('MDUI1.MDUI_ISAKTIF', 1);
                $this->db->where('NVL(MDUI1.MDUI_JENIS,0)', $jenisDokter, FALSE);
                $this->db->where('MDUI1.MDUI_ISAKTIF', '1');
                $this->db->where('MP1.MPG_ISAKTIF', '1');
                $this->db->where_in('MP1.MPG_TIPE_PEGAWAI', $tipePegawai);
                $this->db->from('MAP_DOKTER_UNIT_INSTALASI MDUI1',FALSE);
                $subQuery1 = $this->db->_compile_select();

                $this->db->_reset_select();

                $this->db->select('mp.mpg_kode');
                $this->db->select('mp.mpg_nama');
                $this->db->select('mp.mpg_gelar_belakang');
                $this->db->select("(CASE WHEN (MP.MPG_TIPE_PEGAWAI = 1 AND MP.MST_SMF_MSMF_KODE IS NOT NULL) THEN 1 ELSE 0 END) AS IS_DOKTER", FALSE);
                $this->db->select("(CASE WHEN (TSD.TSD_TGL_AWAL < SYSDATE AND TSD.TSD_TGL_AKHIR > SYSDATE) THEN 1 ELSE 0 END) AS SIP_AKTIF", FALSE);
                $this->db->from('MAP_DOKTER_UNIT_INSTALASI MDUI');
                $this->db->join('TRANS_KETENAGAKERJAAN TK', 'TK.MST_PEG_MPG_KODE = MDUI.MST_PEGAWAI_MPG_KODE');
                $this->db->join('MST_PEGAWAI MP', 'MP.MPG_KODE = TK.MST_PEG_MPG_KODE');
                if ($jenisDokter == 1) {
                    $this->db->join('TRANS_SIP_DOKTER TSD', 'MDUI.MST_PEGAWAI_MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE AND TSD.TSD_IS_AKTIF = 1', 'inner');
                } else {
                    $this->db->join('TRANS_SIP_DOKTER TSD', 'MDUI.MST_PEGAWAI_MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE AND TSD.TSD_IS_AKTIF = 1', 'left');
                }
                // $this->db->where("TSD.TSD_TGL_AKHIR", "(SELECT MAX(TSD2.TSD_TGL_AKHIR) FROM TRANS_SIP_DOKTER TSD2 WHERE TSD2.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE)", FALSE);
                $this->db->where("TSD.TSD_TGL_AWAL < SYSDATE AND TSD.TSD_TGL_AKHIR > SYSDATE", null, FALSE);
                $this->db->where('MDUI.MST_INSTALASI_MINS_KODE', $unitInst);
                // if ($kdPemeriksaan !== '25') { //poli sore tampilkan semua dokter
                //     $this->db->where('TK.REF_JNS_TNGKRJ_RJKTK_KODE', $jenisTenagaKerja);
                // }
                $this->db->where("TK.REF_JNS_TNGKRJ_RJKTK_KODE IN (
                        SELECT
                            trim(COLUMN_VALUE) AS RJKTK_KODE
                        FROM MAP_PEMERIKSAAN_PRODUK,
                            xmltable(('\"'
                            || REPLACE(REF_JNS_TNGKRJ_RJKTK_KODE, '|', '\",\"')
                            || '\"'))
                        WHERE MPPR_ID = $kdPemeriksaan
                    )", null, FALSE);
                $this->db->where('MDUI.MDUI_ISAKTIF', '1');
                $this->db->where('TK.TKTK_ISAKTIF', '1');
                $this->db->where('MP.MPG_ISAKTIF', '1');
                $subQuery2 = $this->db->_compile_select();

                $this->db->_reset_select();

                if ($kdPemeriksaan == '1') {
                    $sql = "SELECT MPG_KODE, MPG_NAMA, MPG_GELAR_BELAKANG, IS_DOKTER, (CASE WHEN SUM(SIP_AKTIF) > 0 THEN 1 ELSE 0 END) AS SIP_AKTIF
                        FROM (
                            ($subQuery1 UNION $subQuery2)
                        ) GROUP BY MPG_KODE, MPG_NAMA, MPG_GELAR_BELAKANG, IS_DOKTER
                        ORDER BY MPG_NAMA ASC";
                } else {
                    $sql = "SELECT MPG_KODE, MPG_NAMA, MPG_GELAR_BELAKANG, IS_DOKTER, (CASE WHEN SUM(SIP_AKTIF) > 0 THEN 1 ELSE 0 END) AS SIP_AKTIF
                        FROM (
                            ($subQuery2)
                        ) GROUP BY MPG_KODE, MPG_NAMA, MPG_GELAR_BELAKANG, IS_DOKTER
                        ORDER BY MPG_NAMA ASC";
                }

                if (!empty($sql_jadwal_dokter)) {
                    $where_baca_jadwal = (PEMERIKSAAN_IRJ_BACA_JADWAL_DOKTER) ? 'WHERE NAMA_DOKTER IS NOT NULL' : '';
                    $sql = "SELECT * FROM ($sql_jadwal_dokter) X RIGHT JOIN ($sql) Y ON X.MPG_KODE = Y.MPG_KODE $where_baca_jadwal ORDER BY MPG_NAMA";
                }

                $qry = $this->db->query($sql);

                if ($qry->num_rows() > 0) {
                    $ret = $qry;
                } else {
                    $instalasi = substr($subUnitInst, 0, 2);
                    $this->db->select('mp1.mpg_kode');
                    $this->db->select('mp1.mpg_nama');
                    $this->db->select('mp1.mpg_gelar_belakang');
                    $this->db->select("(CASE WHEN (MP1.MPG_TIPE_PEGAWAI = 1 AND MP1.MST_SMF_MSMF_KODE IS NOT NULL) THEN 1 ELSE 0 END) AS IS_DOKTER", FALSE);
                    $this->db->join('MAP_PEMERIKSAAN_INSTALASI MPI1', 'MDUI1.MST_INSTALASI_MINS_KODE=MPI1.MST_INSTALASI_MINS_KODE');
                    $this->db->join('MST_PEGAWAI MP1', 'MDUI1.MST_PEGAWAI_MPG_KODE=MP1.MPG_KODE');
                    $this->db->join('MAP_PEMERIKSAAN_PRODUK MPP1', 'MPI1.MAP_PMRKS_PROD_MPPR_ID=MPP1.MPPR_ID AND MPP1.REF_FRM_TND_RFTIND_KD IS NOT NULL', FALSE);
                    if ($jenisDokter == 1 || $jenisDokter == 2) {
                        $this->db->select("(SELECT COUNT(TSD.TSD_ID) FROM TRANS_SIP_DOKTER TSD WHERE TSD.MST_PEGAWAI_MPG_KODE = MP1.MPG_KODE AND TO_CHAR(TSD.TSD_TGL_AWAL,'YYYYMMDD') <= TO_CHAR(SYSDATE,'YYYYMMDD') AND TO_CHAR(TSD.TSD_TGL_AKHIR,'YYYYMMDD') >= TO_CHAR(SYSDATE,'YYYYMMDD') AND TSD.TSD_IS_AKTIF = 1) AS SIP_AKTIF", FALSE);
                    } else {
                        $this->db->select("(CASE WHEN (TO_CHAR(TSD.TSD_TGL_AWAL,'YYYYMMDD') <= TO_CHAR(SYSDATE,'YYYYMMDD') AND TSD.TSD_TGL_AKHIR > SYSDATE) THEN 1 ELSE 0 END) AS SIP_AKTIF", FALSE);
                        $this->db->join('TRANS_SIP_DOKTER TSD', 'MDUI1.MST_PEGAWAI_MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE AND TSD.TSD_IS_AKTIF = 1', 'left');
                    }
                    $this->db->where('MPI1.MAP_PMRKS_PROD_MPPR_ID', $kdPemeriksaan);
                    $this->db->where('MDUI1.MST_INSTALASI_MINS_KODE', $instalasi);
                    $this->db->where('MDUI1.MDUI_ISAKTIF', 1);
                    $this->db->where('NVL(MDUI1.MDUI_JENIS,0)', $jenisDokter, FALSE);
                    $this->db->where('MDUI1.MDUI_ISAKTIF', '1');
                    $this->db->where('MP1.MPG_ISAKTIF', '1');
                    $this->db->where_in('MP1.MPG_TIPE_PEGAWAI', $tipePegawai);
                    $this->db->from('MAP_DOKTER_UNIT_INSTALASI MDUI1',FALSE);
                    $subQuery1 = $this->db->_compile_select();

                    $this->db->_reset_select();

                    $this->db->select('mp.mpg_kode');
                    $this->db->select('mp.mpg_nama');
                    $this->db->select('mp.mpg_gelar_belakang');
                    $this->db->select("(CASE WHEN (MP.MPG_TIPE_PEGAWAI = 1 AND MP.MST_SMF_MSMF_KODE IS NOT NULL) THEN 1 ELSE 0 END) AS IS_DOKTER", FALSE);
                    $this->db->select("(CASE WHEN (TSD.TSD_TGL_AWAL < SYSDATE AND TSD.TSD_TGL_AKHIR > SYSDATE) THEN 1 ELSE 0 END) AS SIP_AKTIF", FALSE);
                    $this->db->from('MAP_DOKTER_UNIT_INSTALASI MDUI');
                    $this->db->join('TRANS_KETENAGAKERJAAN TK', 'TK.MST_PEG_MPG_KODE = MDUI.MST_PEGAWAI_MPG_KODE');
                    $this->db->join('MST_PEGAWAI MP', 'MP.MPG_KODE = TK.MST_PEG_MPG_KODE');
                    if ($jenisDokter == 1) {
                        $this->db->join('TRANS_SIP_DOKTER TSD', 'MDUI.MST_PEGAWAI_MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE AND TSD.TSD_IS_AKTIF = 1', 'inner');
                    } else {
                        $this->db->join('TRANS_SIP_DOKTER TSD', 'MDUI.MST_PEGAWAI_MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE AND TSD.TSD_IS_AKTIF = 1', 'left');
                    }
                    // $this->db->where("TSD.TSD_TGL_AKHIR", "(SELECT MAX(TSD2.TSD_TGL_AKHIR) FROM TRANS_SIP_DOKTER TSD2 WHERE TSD2.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE)", FALSE);
                    $this->db->where("TSD.TSD_TGL_AWAL < SYSDATE AND TSD.TSD_TGL_AKHIR > SYSDATE", null, FALSE);
                    $this->db->where('MDUI.MST_INSTALASI_MINS_KODE', $instalasi);
                    // if ($kdPemeriksaan !== '25') { //poli sore tampilkan semua dokter
                    //     $this->db->where('TK.REF_JNS_TNGKRJ_RJKTK_KODE', $jenisTenagaKerja);
                    // }
                    $this->db->where("TK.REF_JNS_TNGKRJ_RJKTK_KODE IN (
                        SELECT
                            trim(COLUMN_VALUE) AS RJKTK_KODE
                        FROM MAP_PEMERIKSAAN_PRODUK,
                            xmltable(('\"'
                            || REPLACE(REF_JNS_TNGKRJ_RJKTK_KODE, '|', '\",\"')
                            || '\"'))
                        WHERE MPPR_ID = $kdPemeriksaan
                    )", null, FALSE);
                    $this->db->where('MDUI.MDUI_ISAKTIF', '1');
                    $this->db->where('TK.TKTK_ISAKTIF', '1');
                    $this->db->where('MP.MPG_ISAKTIF', '1');
                    $subQuery2 = $this->db->_compile_select();

                    $this->db->_reset_select();

                    if ($kdPemeriksaan == '1') {
                        $sql = "SELECT MPG_KODE, MPG_NAMA, MPG_GELAR_BELAKANG, IS_DOKTER, (CASE WHEN SUM(SIP_AKTIF) > 0 THEN 1 ELSE 0 END) AS SIP_AKTIF
                            FROM (
                                ($subQuery1 UNION $subQuery2)
                            ) GROUP BY MPG_KODE, MPG_NAMA, MPG_GELAR_BELAKANG, IS_DOKTER
                            ORDER BY MPG_NAMA ASC";
                    } else {
                        $sql = "SELECT MPG_KODE, MPG_NAMA, MPG_GELAR_BELAKANG, IS_DOKTER, (CASE WHEN SUM(SIP_AKTIF) > 0 THEN 1 ELSE 0 END) AS SIP_AKTIF
                            FROM (
                                ($subQuery2)
                            ) GROUP BY MPG_KODE, MPG_NAMA, MPG_GELAR_BELAKANG, IS_DOKTER
                            ORDER BY MPG_NAMA ASC";
                    }

                    if (!empty($sql_jadwal_dokter)) {
                        $where_baca_jadwal = (PEMERIKSAAN_IRJ_BACA_JADWAL_DOKTER) ? 'WHERE NAMA_DOKTER IS NOT NULL' : '';
                        $sql = "SELECT * FROM ($sql_jadwal_dokter) X RIGHT JOIN ($sql) Y ON X.MPG_KODE = Y.MPG_KODE $where_baca_jadwal ORDER BY MPG_NAMA";
                    }

                    $qry = $this->db->query($sql);

                    if ($qry->num_rows() > 0) {
                        $ret = $qry;
                    } else {
                        $ret = FALSE;
                    }
                }
            }
        } else {
            $ret = FALSE;
        }
        
        return $ret;
    }

//    function getSmfDmyByParams($kdPemeriksaan, $unitInst) {
//        // PEMERIKSAAN REGULER
//        if ($kdPemeriksaan == '1') {
//            $this->db->select('mpg_kode,mpg_nama,mst_smf_msmf_kode');
//            $this->db->join('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_MSMF_KODE=MST_PEGAWAI.MST_SMF_MSMF_KODE');
//            $this->db->where('MST_UNIT_INSTALASI.MINS_KODE', $unitInst);
////            $this->db->where('MPG_TIPE_PEGAWAI', '3');
//            $data = $this->db->get('MST_PEGAWAI');
//            return $data;
//        } else {
//            if($kdPemeriksaan == '6' || $kdPemeriksaan == '7') {
//                $kodeFormasiTindakan = getKonstanta('cari_ahli_gizi');
//                
//                $this->db->select('mpg_kode,mpg_nama,mst_smf_msmf_kode');
//                $this->db->from('MST_PEGAWAI');
//                $this->db->join('MAP_FORMASI_DKT', 'MST_PEGAWAI.MPG_KODE=MAP_FORMASI_DKT.MST_PEGAWAI_MPG_KODE');
//                $this->db->where_in('REF_FORMASI_TIND_RFTIND_KODE', $kodeFormasiTindakan);
//                $data = $this->db->get();
//                
//                return $data;
//            } else {
//                $this->db->select('mpg_kode,mpg_nama,mst_smf_msmf_kode');
//                $this->db->where('MPG_TIPE_PEGAWAI', '5');
//                $this->db->or_where('MPG_TIPE_PEGAWAI', '6');
//                $data = $this->db->get('MST_PEGAWAI');
//                return $data;
//            }
//        }
//    }

    function getOptionsAlasan($ralsKode = '') {
        if (!empty($ralsKode)) {
            $this->db->where('RALS_RJTRANS_KODE', $ralsKode);
        }
        $this->db->order_by('RALS_NAMA', 'ASC');
        $data = $this->db->get('REF_ALASAN');

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $ret[$row->RALS_KODE] = $row->RALS_NAMA;
            }
        } else {
            $ret[] = '- empty -';
        }
        return $ret;
    }

    function pRegistrasi($dataReg) {
        $data = $this->ora_call_procedure('pack_registrasi.P_REGISTRASI', $dataReg);
        return $data;
    }

    function pKunjunganPasien($dataKunjungan) {
        $data = $this->ora_call_procedure('pack_registrasi.P_KUNJUNGAN_PASIEN', $dataKunjungan);
        return $data;
    }

    function pCaraBayar($dataPembayaran) {
        $data = $this->ora_call_procedure('pack_registrasi.P_CARA_BAYAR', $dataPembayaran);
        return $data;
    }

    function pDeleteCaraBayar($idCarabayar) {
        $data = $this->ora_call_procedure('pack_registrasi.P_DELETE_TRANS_CARA_BAYAR', $idCarabayar);
        return $data;
    }

    function pUpdateKelas($params) {
        $data = $this->ora_call_procedure('pack_registrasi.P_UPDATE_KELAS', $params);
        return $data;
    }

    function pAutoCharge($params) {
        $data = $this->ora_call_procedure('pack_registrasi.P_AUTOCHARGE', $params);
        return $data;
    }

    function isiPgwCek($jenisPegawaiKode) {
        $data = $this->db->get_where('REF_JENIS_PEGAWAI', array('RJPG_KODE' => $jenisPegawaiKode));
        return $data;
    }

    function getKunjunganSebelumnya($param) {
        $sql = "SELECT TKP.TKPAS_ID, TKP.MST_UNIT_INSTALASI_MINS_KODE, TKP.TKPAS_NOSURAT, TSKDP.TSKDP_NO_SURAT, TCB.TCBYR_NOSJP, TO_CHAR(TCB.TCBYR_TGL_JAMINAN,'DD-MM-YYYY') AS TGL_JAMINAN, TRK.TREGKEL_STATUS_KUNJ_BERIKUTNYA FROM TRANS_KUNJ_PASIEN TKP
                LEFT JOIN TRANS_SKDP TSKDP ON TSKDP.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
                LEFT JOIN TRANS_CARA_BAYAR TCB ON TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID AND TCB.TCBYR_JNS_BAYAR = '04.06'
                LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                WHERE TKP.TKPAS_ISBATAL = '0'
                AND TKP.TKPAS_NOMR = '".$param['norm']."'
                AND TKP.REF_JENIS_PELAYANAN_RJPLY_KODE IN ('01','02')
                AND TKP.TKPAS_NOSURAT = '".$param['no_rujukan']."'
                ORDER BY TKP.TKPAS_ID DESC";
        $res = $this->db->query($sql)->row();
        return $res;
    }

    function cekStatusIsPelayanan($noReg) {
        $this->db->select('nvl(count(*),0) as total', false);
        $this->db->from('TRANS_PELAYANAN_PASIEN');
        $this->db->where('TPPAS_NOREG', $noReg);
        $this->db->where('TPPAS_STATUS_BATAL', '0');
        $this->db->where('TPPAS_IS_AUTOCHARGE', '0');
        $isPelayanan = $this->db->get()->row();

        $this->db->where('TPBRGM_NOREG', $noReg);
        $this->db->where('TPBRGM_ISBATAL !=', 1);
        $this->db->select('nvl(count(*),0) as total_penjualan', false);
        $this->db->from('TRANS_PENJUALAN_BRG_MEDIS');
        $isPenjualan = $this->db->get()->row();

        $this->db->select('nvl(count(*),0) as total', false);
        $this->db->from('TRANS_EMR_PASIEN');
        $this->db->where_not_in('REF_TRANS_EMR_RTE_KODE', array('1','2'));
        $this->db->where('TEPAS_DR_INSERTDATE IS NOT NULL', null);
        $this->db->where('TEPAS_DR_USERINSERT IS NOT NULL', null);
        $this->db->where('TEPAS_NOREG', $noReg);
        $isEMR = $this->db->get()->row();

        if ($isPelayanan->TOTAL == 0 && $isPenjualan->TOTAL_PENJUALAN == 0 && $isEMR->TOTAL == 0) {
            return 0; //data pasien boleh diubah
        } else {
            return 1; //data pasien tidak boleh diubah
        }
    }

    function cekDataKunjunganPenunjang($noreg='')
    {
        $this->db->select('count(*) as total');
        $this->db->where('TWPEN_NOREG',$noreg);
        $this->db->where('TWPEN_ISBATAL','0');
        $res = $this->db->get('TRANS_WO_PENUNJANG')->row();
        $ret = !empty($res->TOTAL) ? $res->TOTAL : 0;
        return $ret;
    }

    function cekStatusIsBatalPelayanan($noReg) {
        $this->db->select('tppas_status_batal');
        $this->db->where('TPPAS_NOREG', $noReg);
        $this->db->where('TPPAS_STATUS_BATAL', '0');
        $this->db->join('TRANS_PELAKSANA_PLY', 'TRANS_PELAYANAN_PASIEN.TPPAS_ID = TRANS_PELAKSANA_PLY.TRN_PLYNN_PSN_TPPAS_ID');
        $isBatal = $this->db->get('TRANS_PELAYANAN_PASIEN');
        if ($isBatal->num_rows() > 0) {
//            return $isBatal->row()->TPPAS_STATUS_BATAL;
            return TRUE;
        } else {
            return FALSE;
        }
    }

    function cekStatusIsBayar($noReg) {
        $this->db->select('ref_status_kunj_kode_byr');
        $this->db->where('TSKPAS_NOREG', $noReg);
        $isBayarKode = $this->db->get('TRANS_STATUS_KUNJ_PASIEN');
        if ($isBayarKode->num_rows() > 0) {
            return $isBayarKode->row()->REF_STATUS_KUNJ_KODE_BYR; // kode belum bayar: 08
        } else {
            return FALSE;
        }
    }

    function cekStatusIsBatalBayar($noReg) {
        $this->db->select('tpbyr_isbatal');
        $this->db->where('TPBYR_ISBATAL', '0');
        $this->db->where('TPBYR_NOREG', $noReg);
        $isBatal = $this->db->get('TRANS_PEMBAYARAN');
        if ($isBatal->num_rows() > 0) {
            return FALSE;
        } else {
            return TRUE;
        }
    }

    function pReportProcedure($procedureName, $params) {
        $data = $this->ora_call_procedure($procedureName, $params);
        return $data;
    }

    function getGolonganByCaraBayar($params) {
        $data = $this->ora_call_procedure('GET_GOLONGAN_BY_CRBYR', $params);
        return $data;
    }

    //AKSI ALL LIST OF IRNA
    public function getAllIrna() {
//		$this->db->query("SELECT MINS_KODE, MINS_NAMA, MINS_LABEL, MINS_DESKRIPSI, MINS_RESETNO, MINS_RESETKWI, MINS_PARENT, MINS_LEVEL FROM MST_UNIT_INSTALASI WHERE MINS_LEVEL = '2' AND MINS_KODE LIKE '02%' ORDER BY MINS_NAMA ASC");
        $this->db->select('mins_kode, mins_nama, mins_label, mins_deskripsi, mins_resetno, mins_resetkwi, mins_parent, mins_level');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->order_by("MINS_NAMA", "asc");
        $where = "MINS_KODE LIKE '02%' AND MINS_LEVEL='2' ";
        $this->db->where($where);
        $data = $this->db->get();
        return $data;
    }

    // asumsi: $idSubInst adl 6 DIGIT -- pencarian hirarki unit instalasi
    /* public function getKelasPelayananByCaraBayar($idSubInst, $idCaraBayar) {
      $this->db->select('ref_kelas_rkls_kode');
      $this->db->where('MST_UNIT_INSTALASI_MINS_KODE', $idSubInst);
      $this->db->where('REF_CARA_BAYAR_RCB_KODE', $idCaraBayar);
      $data = $this->db->get('MAP_STANDAR_TARIF');
      if ($data->num_rows() > 0) {
      return $data->row()->REF_KELAS_RKLS_KODE;
      } else {
      $inst = substr($idSubInst, 0, 4);
      $this->db->select('ref_kelas_rkls_kode');
      $this->db->where('MST_UNIT_INSTALASI_MINS_KODE', $inst);
      $this->db->where('REF_CARA_BAYAR_RCB_KODE', $idCaraBayar);
      $data = $this->db->get('MAP_STANDAR_TARIF');

      if ($data->num_rows() > 0) {
      return $data->row()->REF_KELAS_RKLS_KODE;
      } else {
      $inst = substr($idSubInst, 0, 2);
      $this->db->select('ref_kelas_rkls_kode');
      $this->db->where('MST_UNIT_INSTALASI_MINS_KODE', $inst);
      $this->db->where('REF_CARA_BAYAR_RCB_KODE', $idCaraBayar);
      $data = $this->db->get('MAP_STANDAR_TARIF');
      if ($data->num_rows() > 0) {
      return $data->row()->REF_KELAS_RKLS_KODE;
      } else {
      return FALSE;
      }
      }
      }
      } */

    public function getAllKelasTarif() {
        $qry = $this->db->select('distinct(rkls_kode), rkls_nama')
                ->join('REF_KELAS', 'MAP_STANDAR_TARIF.REF_KELAS_RKLS_KODE=REF_KELAS.RKLS_KODE')
                ->get('MAP_STANDAR_TARIF');

        return $qry;
    }

    function execProcedureXml($procName, $params, $returnValue) {
        $data = $this->ora_call_procedure_xml($procName, $params, $returnValue);
        return $data;
    }

    function cekDataSosialPasien($namaPasien, $tglLahir, $type = '') {
        $namaPasien = strtolower($namaPasien);
        $namaPasien = str_replace("'", "''", $namaPasien);

        $where = "to_char(MPAS_TGL_LHR, 'DD-MM-YYYY') = '" . $tglLahir . "' ";

        $this->db->select("TO_CHAR(MPAS_TGLDAFTAR,'DD-MM-YYYY') AS TGL_DAFTAR", FALSE);
        $this->db->select("TO_CHAR(MPAS_TGL_LHR,'DD-MM-YYYY') AS TGL_LAHIR", FALSE);
        $this->db->select('mpas_norm');
        $this->db->select('mpas_nama');
        $this->db->select('mpas_gender');
        $this->db->select('mpas_alamat');
        $this->db->select('mpas_nama_ayah');
        $this->db->select('mpas_nama_ibu');
        $this->db->from('MST_PASIEN');
        $this->db->not_like('MPAS_NORM', 'x', 'after');
        $this->db->where($where, NULL, FALSE);
        $this->db->like('lower(MPAS_NAMA)', $namaPasien);
        $sql = $this->db->get();

        if ($type == 'validate') {

            if ($sql->num_rows() > 0) {
                return TRUE;
            } else {
                return FALSE;
            }
        } else {
            return $sql;
        }
    }

    function getKelasTarifWithText($subInstalasi, $caraBayar, $jnsCaraBayar, $paketJaminan) {
        /*
         * MST_UNIT_INSTALASI_MINS_KODE = sub Instalasi | 6 digit
         * $caraBayar ex.: 8
         */
        $qrySubInst = $this->mapStdTarifByMinsCaraBayar($subInstalasi, $paketJaminan);

        if ($qrySubInst->num_rows() > 0) {
            return $qrySubInst;
        } else {
            /*
             * MST_UNIT_INSTALASI_MINS_KODE = sub Instalasi | 6 digit
             * $caraBayar ex.: 8.12
             */
            $qrySubInst = $this->mapStdTarifByMinsCaraBayar($subInstalasi, $jnsCaraBayar);

            if ($qrySubInst->num_rows() > 0) {
                return $qrySubInst;
            } else {
                /*
                 * MST_UNIT_INSTALASI_MINS_KODE = sub Instalasi | 6 digit
                 * $caraBayar ex.: 8.12.2
                 */
                $qrySubInst = $this->mapStdTarifByMinsCaraBayar($subInstalasi, $caraBayar);

                if ($qrySubInst->num_rows() > 0) {
                    return $qrySubInst;
                } else {
                    /*
                     * MST_UNIT_INSTALASI_MINS_KODE = sub Instalasi | 4 digit
                     * $caraBayar ex.: 8
                     */
                    $poliklinik = substr($subInstalasi, 0, 4);
                    $qryPoliklinik = $this->mapStdTarifByMinsCaraBayar($poliklinik, $paketJaminan);

                    if ($qryPoliklinik->num_rows() > 0) {
                        return $qryPoliklinik;
                    } else {
                        /*
                         * MST_UNIT_INSTALASI_MINS_KODE = sub Instalasi | 4 digit
                         * $caraBayar ex.: 8.12
                         */
                        //$poliklinik = substr($subInstalasi, 0, 4);
                        $qryPoliklinik = $this->mapStdTarifByMinsCaraBayar($poliklinik, $jnsCaraBayar);
                        if ($qryPoliklinik->num_rows() > 0) {
                            return $qryPoliklinik;
                        } else {
                            /*
                             * MST_UNIT_INSTALASI_MINS_KODE = sub Instalasi | 4 digit
                             * $caraBayar ex.: 8.12.2
                             */
                            //$poliklinik = substr($subInstalasi, 0, 4);
                            $qryPoliklinik = $this->mapStdTarifByMinsCaraBayar($poliklinik, $caraBayar);
                            if ($qryPoliklinik->num_rows() > 0) {
                                return $qryPoliklinik;
                            } else {
                                /*
                                 * MST_UNIT_INSTALASI_MINS_KODE = sub Instalasi | 2 digit
                                 * $caraBayar ex.: 8
                                 */
                                $pelayanan = substr($subInstalasi, 0, 2);
                                $qryPelayanan = $this->mapStdTarifByMinsCaraBayar($pelayanan, $paketJaminan);

                                if ($qryPelayanan->num_rows() > 0) {
                                    return $qryPelayanan;
                                } else {
                                    /*
                                     * MST_UNIT_INSTALASI_MINS_KODE = sub Instalasi | 2 digit
                                     * $caraBayar ex.: 8.12
                                     */
                                    $qryPelayanan = $this->mapStdTarifByMinsCaraBayar($pelayanan, $jnsCaraBayar);
                                    if ($qryPelayanan->num_rows() > 0) {
                                        return $qryPelayanan;
                                    } else {
                                        /*
                                         * MST_UNIT_INSTALASI_MINS_KODE = sub Instalasi | 2 digit
                                         * $caraBayar ex.: 8.12.2
                                         */
                                        $qryPelayanan = $this->mapStdTarifByMinsCaraBayar($pelayanan, $caraBayar);
                                        if ($qryPelayanan->num_rows() > 0) {
                                            return $qryPelayanan;
                                        } else {
                                            return FALSE;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    function mapStdTarifByMinsCaraBayar($kodeInstalasi, $paketJaminan) {
        $this->db->join('REF_KELAS', 'MAP_STANDAR_TARIF.REF_KELAS_RKLS_KODE=REF_KELAS.RKLS_KODE');
        $qry = $this->db->get_where('MAP_STANDAR_TARIF', array(
            //'MAP_PEMERIKSAAN_PRODUK_MPPR_ID' => $_POST['pemeriksaan'],
            'MST_UNIT_INSTALASI_MINS_KODE' => $kodeInstalasi,
            "REF_CARA_BAYAR_RCB_KODE" => $paketJaminan
        ));
        return $qry;
    }

    function getNamaKelasTarif($kodeKelas) {
        $this->db->where('RKLS_KODE', $kodeKelas);
        $qry = $this->db->get('REF_KELAS');

        if ($qry->num_rows() > 0) {
            return $qry->row()->RKLS_NAMA;
        } else {
            return 'no data found';
        }
    }

    function getGolonganHubPst($jenisPegawai) {
        $this->db->select('distinct(rgpg_kode), rgpg_nama');
        $this->db->from('MST_DISPENSASI_FASILITAS');
        $this->db->join('REF_JENIS_PEGAWAI', 'MST_DISPENSASI_FASILITAS.REF_JENIS_PEGAWAI_RJPG_KODE=REF_JENIS_PEGAWAI.RJPG_KODE');
        $this->db->join('REF_GOLONGAN_PEGAWAI', 'MST_DISPENSASI_FASILITAS.REF_GOLONGAN_PEGAWAI_RGPG_KODE=REF_GOLONGAN_PEGAWAI.RGPG_KODE');
        $this->db->where('REF_JENIS_PEGAWAI_RJPG_KODE', $jenisPegawai);
        $this->db->where('REF_GOLONGAN_PEGAWAI.RGPG_ISAKTIF', 1);
        $this->db->order_by('RGPG_NAMA', 'asc');
        $qry = $this->db->get();

        return $qry;
    }

    function getHubKeluargaByJenisGol($jenisPegawai, $golonganPst, $tglRegistrasi) {
        $this->db->select('distinct(rhpst_kode), rhpst_nama, rhpst_nourut');
        $this->db->from('MST_DISPENSASI_FASILITAS');
        $this->db->join('REF_JENIS_PEGAWAI', 'MST_DISPENSASI_FASILITAS.REF_JENIS_PEGAWAI_RJPG_KODE=REF_JENIS_PEGAWAI.RJPG_KODE');
        $this->db->join('REF_GOLONGAN_PEGAWAI', 'MST_DISPENSASI_FASILITAS.REF_GOLONGAN_PEGAWAI_RGPG_KODE=REF_GOLONGAN_PEGAWAI.RGPG_KODE');
        $this->db->join('REF_HUBUNGAN_PESERTA', 'MST_DISPENSASI_FASILITAS.REF_HUB_PST_RHPST_KODE=REF_HUBUNGAN_PESERTA.RHPST_KODE');
        $this->db->where('REF_JENIS_PEGAWAI_RJPG_KODE', $jenisPegawai);
        $this->db->where('REF_GOLONGAN_PEGAWAI_RGPG_KODE', $golonganPst);
        $this->db->where('MDFAS_TGL_AKHIR >', "TO_DATE('" . $tglRegistrasi . "','DD-MM-YYYY HH24:MI:SS')", FALSE);
        $this->db->where('MDFAS_TGL_AWAL <', "TO_DATE('" . $tglRegistrasi . "','DD-MM-YYYY HH24:MI:SS')", FALSE);
        $this->db->order_by('RHPST_NOURUT', 'ASC');
        $qry = $this->db->get();

        return $qry;
    }

    function getPrinterKompAutoSetting($kodeCetak, $subPoliklinik) {
        $ipKomputerUser = $_SERVER['REMOTE_ADDR'];
        $this->db->from('SET_PRINTER_KOMP');
        $this->db->join('REF_CETAK_DOK', 'SET_PRINTER_KOMP.REF_CETAK_DOK_RCDOK_KODE=REF_CETAK_DOK.RCDOK_KODE');
        $this->db->where('RCDOK_KODE', $kodeCetak);
        $this->db->where('SPRINTA_IPUSER', $ipKomputerUser);
        // $this->db->where_not_in('SPRINTA_MINS_KODE_EX', array($subPoliklinik, substr($subPoliklinik, 0, 4), substr($subPoliklinik, 0, 2)));
        $this->db->where('SPRINTA_IS_AUTO', '1');
        $qry = $this->db->get();

        if ($qry->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    function getCetakKe($kunjId, $kode_cetak) {
        $sql = "SELECT MAX(NVL(TO_NUMBER(a.TCDOK_CETAK_KE),0))+1 AS vCetakanKe FROM TRANS_CETAK_DOK a WHERE a.TCDOK_TKPAS_ID = " . $kunjId . " AND a.TCDOK_RCDOK_KODE = '" . $kode_cetak . "'";
        $res = $this->db->query($sql)->row();
        return $res->VCETAKANKE;
    }

    function getDropdownCaraMasuk($prosedurMasuk, $jenisPelayanan) {
        $sql = "SELECT rcm_kode, rcm_nama, mkpas_isi_rujukan, RCM_ISI_DIAGNOSA, RCM_ISI_PPK, RCM_ISI_SMF, RCM_ISI_DOKTER, RCM_IS_ASKES, RCM_STATUS_AMBIL_RUJUK, RCM_IS_KEMBALI_HASIL
                FROM map_kedatangan_pasien a1
                    INNER JOIN
                        ref_cara_masuk b1
                    ON A1.REF_CARA_MASUK_RCM_KODE = B1.RCM_KODE
                WHERE REF_PROSEDUR_MASUK_RPM_KODE = '" . $prosedurMasuk . "'
                    AND MST_UNIT_INSTALASI_MINS_KODE = '" . $jenisPelayanan . "'
                    AND RCM_ISAKTIF = '1'
                    AND a1.MKPAS_ISAKTIF = '1'
                GROUP BY RCM_KODE, RCM_NAMA, MKPAS_ISI_RUJUKAN, RCM_ISI_DIAGNOSA, RCM_ISI_PPK, RCM_ISI_SMF, RCM_ISI_DOKTER, RCM_IS_ASKES, RCM_STATUS_AMBIL_RUJUK, RCM_IS_KEMBALI_HASIL
                ORDER BY RCM_NAMA ASC";
        $res = $this->db->query($sql)->result_array();
        return $res;
    }

    function cekRujukanEnabled($prosedurMasuk) {
        $this->db->where('RPM_KODE', $prosedurMasuk);
        $this->db->from('REF_PROSEDUR_MASUK');
        $this->db->select('ref_jenis_perujuk_rjp_kode');
        $data = $this->db->get()->row();
        if (!empty($data->REF_JENIS_PERUJUK_RJP_KODE)) {
            return $data->REF_JENIS_PERUJUK_RJP_KODE;
        }
    }

    /* cek status bridging di table MST_UNIT_INSTALASI, apakah poli terkait perlu bridging askes */

    function cekStatusBridging($poli = '') {
        $this->db->where('MINS_KODE', $poli);
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->select('mins_status_bridging', false);
        $data = $this->db->get()->row();
        if (!empty($data->MINS_STATUS_BRIDGING) && $data->MINS_STATUS_BRIDGING = 1) {
            return 1;
        } else {
            return 0;
        }
    }

    function cekSudahDirujuk($noReg = '') {
        $sql = "SELECT MINS_NAMA 
                FROM TRANS_KUNJ_PASIEN 
                JOIN MST_UNIT_INSTALASI ON MST_UNIT_INSTALASI.MINS_KODE = TRANS_KUNJ_PASIEN.MST_UNIT_INSTALASI_MINS_KODE
                WHERE TKPAS_NOREG_ASAL = '" . $noReg . "' AND TRANS_KUNJ_PASIEN.TKPAS_ISBATAL = '0'";

        $res = $this->db->query($sql)->row();
        if (!empty($res->MINS_NAMA)) {
            return $res->MINS_NAMA; //sudah dirujuk ke poli terselect
        }
    }

    function getExcludePoli($kode_cetak = '', $kodePelayanan = '') {
        $sql = "SELECT SPRINTA_MINS_KODE_EX, REF_PRINTER_RPRINT_KODE FROM SET_PRINTER_KOMP
                WHERE REF_CETAK_DOK_RCDOK_KODE = '" . $kode_cetak . "'
                AND '|' || SPRINTA_MINS_KODE || '|' LIKE '%|" . $kodePelayanan . "|%'";

        $res = $this->db->query($sql)->row();

        if (!empty($res)) {
            $data['printer'] = $res->REF_PRINTER_RPRINT_KODE;
            $data['exclude'] = $res->SPRINTA_MINS_KODE_EX;
        } else {
            $data = 0;
        }

        return $data;
    }

    function getDataPasienIKS($noMr) {
        $sql = "SELECT
                    a.MPASIKS_NOPST, 
                    a.MPASIKS_NAMA, 
                    a.REF_CR_BYR_RCB_KD, 
                    a.REF_HBG_PSRT_RHPST_KD, 
                    a.REF_GOL_PSRT_RGP_KD 
                FROM    
                    (SELECT MST_PASIEN_IKS.*
                    FROM MST_PASIEN_IKS 
                    WHERE MPASIKS_NOMR = '" . $noMr . "'
                    AND MPASIKS_ISAKTIF = 1
                    ORDER BY MPASIKS_ID DESC) a
                WHERE ROWNUM = 1";
        $res = $this->db->query($sql)->result();
        return $res;
    }

    function getDataPiutang($noMr) {
        $sql = "SELECT TPP.TPIUTP_NOMR,
                       TPP.TPIUTP_NOREG,
                       TPP.TPIUTP_TOTAL_PIUTANG -
                    (SELECT NVL(SUM(TPPI.TBYRPIUT_TOTAL_BAYAR),0)
                     FROM TRANS_PEMBAYARAN_PIUTANG TPPI
                     WHERE TPPI.TR_PTG_PRRNGN_TPIUTP_ID = TPP.TPIUTP_ID
                         AND TPPI.TBYRPIUT_ISBATAL = 0) TOTAL_PIUTANG
                FROM TRANS_PIUTANG_PERORANGAN TPP
                WHERE TPP.TPIUTP_ISBATAL = 0
                    AND TPP.TPIUTP_NOMR = '$noMr'";
        $res = $this->db->query($sql)->row();
        return $res;
    }

    /**
     * fungsi pencarian list kunjungan irj
     */
    function cariListKunjunganIrj($cari) {
        $sql = '';
        $sql_cara_bayar = '';
        $must_fill[] = 0;
		
		if (!empty($cari['checkListNorm'])) {
			if (!empty($cari['cariListNorm'])) {
				$sql .= " AND TKP.TKPAS_NOMR ='" . str_pad($cari['cariListNorm'], 8, 0, STR_PAD_LEFT) . "'";
                $must_fill[] = 1;
			}
		}
		if (!empty($cari['checkListNama'])) {
			if (!empty($cari['cariListNama'])) {
				$sql .= " AND MP.MPAS_NAMA LIKE '%" . strtoupper($cari['cariListNama']) . "%' ";
                $must_fill[] = 1;
			}
		}
		if (!empty($cari['checkListTanggal'])) {
			if ((!empty($cari['cariListTanggalAwal'])) && (!empty($cari['cariListTanggalAkhir']))) {
				$sql .= " AND TRUNC(TKP.TKPAS_TGL_REG) between TO_DATE('" . $cari['cariListTanggalAwal'] . " 00:00:00', 'DD-MM-YYYY HH24:MI:SS') AND TO_DATE('" . $cari['cariListTanggalAkhir'] . " 23:59:59', 'DD-MM-YYYY HH24:MI:SS') ";
                if ($cari['cariListTanggalAwal'] == $cari['cariListTanggalAkhir']) {
                    $must_fill[] = 1; //pencarian 1 hari masih boleh
                }
			}
		}
		if (!empty($cari['checkListPoliklinik'])) {
			if (!empty($cari['cariListPoliklinik'])) {
				$sql .= " AND TKP.MST_UNIT_INSTALASI_MINS_KODE like '" . $cari['cariListPoliklinik'] . "%'";
			}
		}
		if (!empty($cari['checkListPoliklinikSub'])) {
			if (!empty($cari['cariListPoliklinikSub'])) {
				$sql .= " AND TKP.MST_UNIT_INSTALASI_MINS_KODE like '" . $cari['cariListPoliklinikSub'] . "%'";
			}
		}

		if (!empty($cari['checkListCaraBayar'])) {
			if (!empty($cari['cariListJenisCaraBayar'])) {
				$sql_cara_bayar .= " WHERE DAFTARKODE like '%" . $cari['cariListJenisCaraBayar'] . "%'";
			} else if (!empty($cari['cariListCaraBayar'])) {
				$sql_cara_bayar .= " WHERE DAFTARKODE like '%" . $cari['cariListCaraBayar'] . "%'";
			}
		}

        if (array_sum($must_fill) > 0) {
    		$ret['query'] = $this->db->query("
    			SELECT *
    			FROM (
    				SELECT TKPAS_ID
    					,TKPAS_NOREG
                        ,(SELECT COUNT(*) FROM TRANS_EMR_PASIEN WHERE TEPAS_DR_USERINSERT IS NOT NULL AND TEPAS_DR_INSERTDATE IS NOT NULL AND TEPAS_NOREG = TKPAS_NOREG) AS TOTAL_DOKTER_SUDAH_INSERT_EMR
                        ,(SELECT COUNT(*) FROM TRANS_EMR_PASIEN WHERE REF_TRANS_EMR_RTE_KODE NOT IN (1,2) AND TEPAS_NOREG = TKPAS_NOREG) AS TOTAL_TRANSAKSI_EMR
    					,MPAS_TGLDAFTAR
    					,to_char(TKPAS_TGL_REG, 'DD-MM-YYYY hh24:mi:ss') AS TKPAS_TGL_REG
    					,MPAS_NORM
    					,INITCAP(MPAS_NAMA) MPAS_NAMA
    					,UPPER(MPAS_GENDER) MPAS_GENDER
    					,to_char(MPAS_TGL_LHR, 'DD-MM-YYYY') AS MPAS_TGL_LHR
    					,INITCAP(MPAS_ALAMAT) MPAS_ALAMAT
    					,REF_JENIS_PELAYANAN_RJPLY_KODE
    					,RJPLY_KODE
    					,RJPLY_NAMA
    					,MST_UNIT_INSTALASI_MINS_KODE
    					,MINS_KODE
    					,MINS_NAMA
    					,(
    						CASE 
    							WHEN MINS_STATUS_BYR = 1
    								THEN 0
    							ELSE 1
    							END
    						) AS IS_ALLOW_PRINT_KARTU
    					,(
    						SELECT LISTAGG(TCB.REF_CR_BYR_RCB_KODE, ', ') WITHIN
    						GROUP (
    								ORDER BY TCB.TCBYR_NO_URUT ASC
    								)
    						FROM TRANS_CARA_BAYAR TCB
    						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
    						) AS DAFTARKODE
    					,(
    						SELECT LISTAGG(RCB.RCB_NAMA, ', ') WITHIN
    						GROUP (
    								ORDER BY TCB.TCBYR_NO_URUT ASC
    								)
    						FROM TRANS_CARA_BAYAR TCB
    						INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
    						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
    						) AS DAFTAR
    					,REF_PROSEDUR_MASUK_RPM_KODE
    					,RPM_KODE
    					,RPM_NAMA
    					,(
    						SELECT COUNT(TVERIFINA_NOREG)
    						FROM TRANS_VERIFIKASI_INACBG
    						WHERE TVERIFINA_NOREG = TKPAS_NOREG
                            AND TVERIFINA_ISBATAL = 0
    						) AS IS_GROUPED
    					,(
    						SELECT COUNT(TDST_NOREG)
    						FROM TRANS_DETAIL_SKOR_TINDAKAN
    						WHERE TDST_NOREG = TKPAS_NOREG
    							AND TDST_IS_BATAL = 0
    						) AS IS_BACTHED
    					,CASE 
    						WHEN TSKP.REF_STATUS_KUNJ_KODE_REG = '03'
    							OR TSKP.REF_STATUS_KUNJ_KODE_BYR = '10'
    							OR TSKP.REF_STATUS_KUNJ_KODE_BYR = '18'
    							OR TSKP.REF_STATUS_KUNJ_KODE_RGN = '12'
    							OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14'
    							THEN 1
    						ELSE 0
    						END IS_AKTIF
                        ,CASE 
                            WHEN TSKP.REF_STATUS_KUNJ_KODE_BYR = '09'
                                THEN 1
                            ELSE 0
                            END IS_DISABLE_CANCEL
    					,CASE 
                            WHEN (
                                    SELECT count(TPPAS_NOREG)
                                    FROM TRANS_PELAYANAN_PASIEN
                                    WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                                        AND TPPAS_STATUS_BATAL = '0'
                                        AND TPPAS_IS_AUTOCHARGE = '0'
                                        -- dicomment terkait mantis #2403: Hapus Registrasi Rajal Bisa Dilakukan Tanpa Batal Tindakan
                                        -- pelayanan Autocharge yang diinput manual harus dibatalkan melalui modul pelayanaan
                                        -- approved by : adechandra
                                        -- AND MST_PRODUK_MPRO_KODE NOT IN (SELECT MST_PRODUK_MPRO_KODE FROM MAP_PEMERIKSAAN_PRODUK WHERE MPPR_ISAKTIF = 1 AND MST_PRODUK_MPRO_KODE IS NOT NULL)
                                    ) > 0
                                THEN 1
                            WHEN (
                                    SELECT NVL(count(*),0)
                                    FROM TRANS_PENJUALAN_BRG_MEDIS
                                    WHERE TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
                                    AND TPBRGM_ISBATAL != 1
                                    ) > 0
                                THEN 1
                            WHEN (
                                    SELECT NVL(count(*),0)
                                    FROM TRANS_EMR_PASIEN
                                    WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                                    AND REF_TRANS_EMR_RTE_KODE NOT IN (1,2)
                                    AND TEPAS_DR_INSERTDATE IS NOT NULL
                                    AND TEPAS_DR_USERINSERT IS NOT NULL
                                    ) > 0
                                THEN 1
                            ELSE 0
                            END IS_PELAYANAN
    				FROM TRANS_KUNJ_PASIEN TKP
    				JOIN MST_UNIT_INSTALASI MUI ON TKP.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE
    				JOIN REF_JENIS_PELAYANAN RJP ON TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = RJP.RJPLY_KODE
    				JOIN REF_PROSEDUR_MASUK RPM ON TKP.REF_PROSEDUR_MASUK_RPM_KODE = RPM.RPM_KODE
    				JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
    				JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
    				WHERE REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
    					AND TKPAS_ISBATAL = '0'
    					$sql
    				ORDER BY TKP.TKPAS_TGL_REG DESC
    				) $sql_cara_bayar
            ");
            $ret['message'] = '';
            $ret['status'] = 1;
        } else {
            $ret['message'] = 'Harap mengisi filter Norm atau Nama pasien yang dicari untuk optimisasi data';
            $ret['status'] = 0;
        }
        return $ret;
    }

    public function isCreateSEP($carabayar = '', $instalasi = '') {
        $this->db->select('rcb_tipe_jaminan');
        $this->db->where('RCB_KODE', $carabayar);
        $result = $this->db->get('REF_CARA_BAYAR')->row();
        if (!empty($result->RCB_TIPE_JAMINAN) && $result->RCB_TIPE_JAMINAN == '1') {
            $this->db->select('mins_status_bridging');
            $this->db->where('MINS_KODE', $instalasi);
            $result = $this->db->get('MST_UNIT_INSTALASI')->row();
            if (!empty($result->MINS_STATUS_BRIDGING) && $result->MINS_STATUS_BRIDGING == '1') {
                return '1';
            } else {
                return '0';
            }
        } else {
            return '0';
        }
    }

    public function cekPendaftaranIRNA($filter = array()) {
        $res = array('IS_DAFTAR'=>0,'RUANG'=>'');
        if (!empty($filter['norm'])) {
            $sql = "SELECT MR.MSR_NAMA AS RUANG
                        ,(CASE WHEN (SELECT COUNT(*) FROM TRANS_REGISTRASI_KELUAR TRK WHERE TRK.TREGKEL_NOREG = TRR.TRRWT_NOREG) = 0 THEN 1 ELSE 0 END) AS IS_DAFTAR
                    FROM TRANS_RUANG_RAWAT TRR
                    JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                    WHERE TRR.TRRWT_ID = (
                            SELECT MAX(TRRWT_ID)
                            FROM TRANS_RUANG_RAWAT
                            WHERE TRRWT_ISBATAL = 0
                                AND TRRWT_NOREG = (
                                    SELECT TKPAS_NOREG
                                    FROM TRANS_KUNJ_PASIEN
                                    WHERE TKPAS_ID = (
                                            SELECT MAX(TKP.TKPAS_ID)
                                            FROM TRANS_KUNJ_PASIEN TKP
                                            WHERE TKP.TKPAS_NOMR = '".$filter['norm']."'
                                                AND TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
                                                AND TKP.TKPAS_ISBATAL = '0'
                                            )
                                    )
                            )";
            $res = $this->db->query($sql)->row();
        }
        return $res;
    }

    public function checkIsGrouped($filter = '') {
        if (!empty($filter['noreg'])) {
            $this->db->where('TVERIFINA_NOREG', $filter['noreg']);
        }
        if (!empty($filter['sep']) && strlen($filter['sep']) > 5) {
            $this->db->where('TVERIFINA_NOJMN', $filter['sep']);
        }
        $this->db->select('count(*) as total');
        $this->db->where('TVERIFINA_ISBATAL', '0');
        $res = $this->db->get('TRANS_VERIFIKASI_INACBG')->row();

        $ret = ($res->TOTAL > 0) ? 1 : 0;
        return $ret;
    }

    public function checkRegisteredPPK($kode='',$nama='',$lokasi=''){
        $this->db->select('count(*) as total');
        $this->db->where('MPPKRS_KODE', $kode);
        $res = $this->db->get('MST_PPKRS')->row();

        if (!empty($lokasi)) {
            $get_lokasi = $this->db->query("SELECT RKEC.RKC_KODE AS KODE_KEC, RKOT.RKO_KODE AS KODE_KAB, RPROP.RPR_KODE AS KODE_PROV FROM REF_KECAMATAN RKEC
                JOIN REF_KOTAKAB RKOT ON RKOT.RKO_KODE = RKEC.REF_KOTAKAB_RKO_KODE
                JOIN REF_PROPINSI RPROP ON RPROP.RPR_KODE = RKOT.REF_PROPINSI_RPR_KODE
                WHERE RKEC.RKC_KODE = '".$lokasi."'")->row();
        }

        if ($res->TOTAL == 0) {
            if (!empty($get_lokasi->KODE_KEL)) {
                $this->db->set('REF_PROPINSI_RPR_KODE', $get_lokasi->KODE_PROV);
                $this->db->set('REF_KOTAKAB_RKO_KODE', $get_lokasi->KODE_KAB);
                $this->db->set('REF_KECAMATAN_RKC_KODE', $get_lokasi->KODE_KEC);
            }
            $this->db->set('MPPKRS_NAMA', $nama);
            $this->db->set('MPPKRS_KODE', $kode);
            $this->db->set('MPPKRS_IS_BPJS', '1');
            $this->db->set('MPPKRS_ISAKTIF', '1');
            $this->db->set('MPPKRS_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('MPPKRS_USERUPDATE', '1');
            $this->db->insert('MST_PPKRS');
        } else {
            if (!empty($get_lokasi->KODE_KEL)) {
                $this->db->set('REF_PROPINSI_RPR_KODE', $get_lokasi->KODE_PROV);
                $this->db->set('REF_KOTAKAB_RKO_KODE', $get_lokasi->KODE_KAB);
                $this->db->set('REF_KECAMATAN_RKC_KODE', $get_lokasi->KODE_KEC);
                $this->db->where('MPPKRS_KODE', $kode);
                $this->db->set('MPPKRS_LASTUPDATE', 'SYSDATE', FALSE);
                $this->db->set('MPPKRS_USERUPDATE', '1');
                $this->db->update('MST_PPKRS');
            }
        }
    }

    public function updateNoSEP($noreg = '', $nosep = '', $data_bridging_sep = array()) {
        $is_bridging = ($nosep == '---' || substr($nosep, 0, 3) == 'RSS') ? 0 : 1;
        if (!empty($nosep)) {
            $no_skdp_bpjs = !empty($data_bridging_sep['TCBYR_NO_SURAT_SKDP_BPJS']) ? $data_bridging_sep['TCBYR_NO_SURAT_SKDP_BPJS'] : '';
            $sql = "UPDATE TRANS_CARA_BAYAR SET TCBYR_NOSJP = '" . $nosep . "', TCBYR_IS_BRIDGING = '" . $is_bridging . "', TCBYR_NO_SURAT_SKDP_BPJS = '" . $no_skdp_bpjs . "' WHERE TCBYR_ID =
                    (SELECT TCB.TCBYR_ID FROM TRANS_CARA_BAYAR TCB 
                    JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE 
                    WHERE TCB.TCBYR_NOREG = '" . $noreg . "'
                    AND RCB.RCB_TIPE_JAMINAN = '1')";
            $this->db->query($sql);

            if (!empty($data_bridging_sep['TBSEP_TGL_LAHIR_PST'])) {
                $tgl_jaminan = ($nosep == '---') ? "NULL" : "TO_DATE('" . $data_bridging_sep['TBSEP_TGL_JAMINAN'] . "','YYYY-MM-DD HH24:MI:SS')";
                $sql = "UPDATE TRANS_CARA_BAYAR SET TCBYR_TGL_JAMINAN = " . $tgl_jaminan . " WHERE TCBYR_ID =
                    (SELECT TCB.TCBYR_ID FROM TRANS_CARA_BAYAR TCB 
                    JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE 
                    WHERE TCB.TCBYR_NOREG = '" . $noreg . "'
                    AND RCB.RCB_TIPE_JAMINAN = '1')";
                $this->db->query($sql);
        
                $this->db->set('TBSEP_TGL_LAHIR_PST', "TO_DATE('" . $data_bridging_sep['TBSEP_TGL_LAHIR_PST'] . "','YYYY-MM-DD HH24:MI:SS')", FALSE);
                $this->db->set('TBSEP_TGL_JAMINAN', "TO_DATE('" . $data_bridging_sep['TBSEP_TGL_JAMINAN'] . "','YYYY-MM-DD HH24:MI:SS')", FALSE);
                unset($data_bridging_sep['TBSEP_TGL_LAHIR_PST']);
                unset($data_bridging_sep['TBSEP_TGL_JAMINAN']);
                unset($data_bridging_sep['TCBYR_NO_SURAT_SKDP_BPJS']);
                $this->db->set('TBSEP_ID', 'SEC_TRANS_BRIDGING_SEP.NEXTVAL', FALSE);
                $this->db->set('TBSEP_INSERTDATE', 'SYSDATE', FALSE);
                $this->db->set('TBSEP_LASTUPDATE', 'SYSDATE', FALSE);
                $this->db->insert('TRANS_BRIDGING_SEP', $data_bridging_sep);

                //cek jika mst_ppkrs belum memeiliki data ppk 1 pasien
                $this->db->select('mppkrs_nama');
                $this->db->where('MPPKRS_KODE', $data_bridging_sep['TBSEP_KODE_PPK_I']);
                $res = $this->db->get('MST_PPKRS')->row();

                if (empty($res->MPPKRS_NAMA)) {
                    try {                
                        $this->db->set('MPPKRS_KODE', $data_bridging_sep['TBSEP_KODE_PPK_I']);
                        $this->db->set('MPPKRS_NAMA', $data_bridging_sep['TBSEP_NAMA_PPK_I']);
                        $this->db->set('MPPKRS_ISAKTIF', 1);
                        $this->db->set('MPPKRS_LASTUPDATE', 'SYSDATE', FALSE);
                        $this->db->set('MPPKRS_USERUPDATE', $data_bridging_sep['TBSEP_USERINSERT']);
                        // $this->db->set('REF_JENIS_PPK_RJPPK_KODE', );
                        $this->db->set('MPPKRS_IS_BPJS', 1);
                        $this->db->insert('MST_PPKRS');
                    } catch (Exception $e) {
                        
                    }
                }
            }
        }
    }

    public function multiKunjungan($tkpas = '') {
        $last = $this->getPasienByKunj($tkpas);

        if (!empty($last)) {
            $this->db->trans_begin();
            $poli_exclude = getStatusSettingGeneral('poli_tanpa_tracer');
            $poli_exclude = explode("|", $poli_exclude);

            $tgl_dmy_dash = str_replace("/", "-", $last->TGL_DAFTAR);
            //cek sudah terdaftar di poli lain
            $this->db->select('tkpas_id');
            $this->db->where('TKPAS_ISBATAL', '0');
            $this->db->where('REF_JENIS_PELAYANAN_RJPLY_KODE', '01');
            $this->db->where("TO_CHAR(TKPAS_TGL_REG,'DD-MM-YYYY')", "'" . $tgl_dmy_dash . "'", FALSE);
            $this->db->where('TKPAS_NOMR', $last->TKPAS_NOMR);
            if (!empty($poli_exclude)) {
                $this->db->where_not_in('SUBSTR(MST_UNIT_INSTALASI_MINS_KODE, 0, 4)', $poli_exclude);
            }
            $this->db->order_by('TKPAS_ID', 'DESC');
            $other = $this->db->get('TRANS_KUNJ_PASIEN')->result();

            $ret['is_multi'] = 0;

            if (!empty($other) && count($other) > 1) {
                $noUrut = 0;
                foreach ($other as $ot) {
                    $noUrut++;
                    //cek jika sudah ada di trans_double_tracer
                    $this->db->where('TRANS_KUNJ_PAS_TKPAS_ID', $ot->TKPAS_ID);
                    $this->db->select('count(tdt_id) as exist', false);
                    $exist = $this->db->get('TRANS_DOUBLE_TRACER')->row();

                    if ($exist->EXIST == 0) {
                        $kunj = $this->getPasienByKunj($ot->TKPAS_ID);

                        if (!empty($kunj)) {

                            $data = array(
                                'TRANS_KUNJ_PAS_TKPAS_ID' => $ot->TKPAS_ID,
                                'TDT_NOREG' => $kunj->TKPAS_NOREG,
                                'TDT_NOMR' => $kunj->TKPAS_NOMR,
                                'TDT_GRUP_HARI' => $kunj->TKPAS_NOMR . $kunj->TGL_DAFTAR_REVERSE,
                                'TDT_NO_URUT_REGISTRASI' => $noUrut,
                                'TDT_IS_RUJUKAN' => !empty($kunj->TKPAS_RUJUK_STATUS) ? $kunj->TKPAS_RUJUK_STATUS : 0,
                                'TDT_USERUPDATE' => $this->session->userdata('userid'),
                                'TDT_IS_CETAK' => '0'
                            );

                            $this->db->set('TDT_TANGGAL', "TO_DATE('" . $kunj->TGL_DAFTAR . " " . $kunj->JAM_DAFTAR . "','DD/MM/YYYY HH24:MI:SS')", FALSE);
                            $this->db->set('TDT_LASTUPDATE', 'SYSDATE', FALSE);
                            $this->db->set('TDT_ID', 'SC_TRANS_DOUBLE_TRACER.NEXTVAL', FALSE);
                            $this->db->insert('TRANS_DOUBLE_TRACER', $data);
                        }
                    }
                }
                if ($noUrut > 1) {
                    $ret['is_multi'] = 1;
                }
            }
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $ret['status'] = 0;
            } else {
                $this->db->trans_commit();
                $ret['status'] = 1;
            }
            return $ret;
        }
    }

    public function check_inacbg_verif($noreg) {
        //cari noreg tkpas_id_utama
        $sql = "SELECT TKPAS_NOREG FROM TRANS_KUNJ_PASIEN WHERE TKPAS_ID = (SELECT TKPAS_ID_UTAMA FROM TRANS_KUNJ_PASIEN WHERE TKPAS_NOREG = '$noreg')";
        $noregutama = $this->db->query($sql)->row();

        $ret = '';
        if (!empty($noregutama->TKPAS_NOREG)) {
            $this->db->select('tverifina_nomr');
            $this->db->where('TVERIFINA_NOREG', $noregutama->TKPAS_NOREG);
            $this->db->where('TVERIFINA_ISBATAL', '0');
            $res = $this->db->get('TRANS_VERIFIKASI_INACBG')->row();
            $ret = !empty($res->TVERIFINA_NOMR) ? $res->TVERIFINA_NOMR : '';
        }
        return $ret;
    }

    public function isValidatedbyBank($noreg) {
        $sql = "SELECT COUNT(*) AS TOTAL FROM TRANS_VALIDASI_BANK TVB
                WHERE TVB.TRANS_PEMBAYARAN_TPBYR_NOBAYAR IN
                (
                    SELECT TPBYR_NOBAYAR FROM TRANS_PEMBAYARAN WHERE TPBYR_NOREG = '$noreg' AND TPBYR_ISBATAL = 0
                )";
        $res = $this->db->query($sql);
        $total = !empty($res->TOTAL) ? $res->TOTAL : 0;
        return $total;
    }

    public function cekDataTagihanObat($noreg) {
        $sql = "SELECT COUNT(*) AS TOTAL
                FROM DET_TRANS_JUAL_BRG_MEDIS
                WHERE DTPBRGM_ISBATAL = 0
                  AND DTPBRGM_TPBRGM_ID IN
                    (SELECT TPBRGM_ID
                     FROM TRANS_PENJUALAN_BRG_MEDIS
                     WHERE TPBRGM_NOREG = '$noreg'
                       AND TPBRGM_ISBATAL = 0)";
        $res = $this->db->query($sql)->row();
        return $res->TOTAL;
    }

    public function cekLastKeadaanKeluar($nomr, $poli) {
        $nomr = str_replace('.', '', $nomr);
        $this->db->select("SUBSTR(TREGKEL_NOREG,0,4) AS KODE_POLI", FALSE);
        $this->db->select("SUBSTR(TREGKEL_NOREG,0,6) AS KODE_SUBPOLI", FALSE);
        $this->db->select("(SELECT MINS_NAMA FROM MST_UNIT_INSTALASI WHERE MINS_KODE = SUBSTR(TREGKEL_NOREG,0,6)) AS POLI", FALSE);
        $this->db->select("TO_CHAR(TREGKEL_TGLJAM_KELUAR,'DD-MM-YYYY') AS TGL_KELUAR", FALSE);
        $this->db->select('ref_keadaan_keluar_rkk_kode as kode_keadaan_keluar', false);
        $this->db->select('rkk_nama as keadaan_keluar', false);
        $this->db->select('rkk_is_kembali_hasil as is_kembali_hasil', false);
        $this->db->join('REF_KEADAAN_KELUAR', 'REF_KEADAAN_KELUAR.RKK_KODE = TRANS_REGISTRASI_KELUAR.REF_KEADAAN_KELUAR_RKK_KODE', 'left');
        $this->db->where('TREGKEL_NOMR', $nomr);
        if (!empty($poli)) {
            $this->db->where('SUBSTR(TREGKEL_NOREG,0,6)', $poli);
        }
        $this->db->where('TREGKEL_TGLJAM_KELUAR > (SYSDATE-30)', null, FALSE); //cek tgl keluar dalam range xx hari
        $this->db->order_by('TRANS_KUNJ_PASIEN_TKPAS_ID', 'DESC');

        $res = $this->db->get('TRANS_REGISTRASI_KELUAR')->row();

        if (!empty($res)) {
            $ret = array(
                'tgl_kunjungan_terakhir' => $res->TGL_KELUAR,
                'keadaan_keluar' => $res->KEADAAN_KELUAR,
                'status_kembali_hasil' => $res->IS_KEMBALI_HASIL,
                'poli_terakhir' => $res->POLI,
                'kode_poli_terakhir' => $res->KODE_POLI,
                'kode_subpoli_terakhir' => $res->KODE_SUBPOLI,
            );
        } else {
            $ret = array(
                'status_kembali_hasil' => 0
            );
        }
        return $ret;
    }

    public function getDataReservasiIRJ($condition) {
        $this->db->select("TR.TRSV_ID");
        $this->db->select("TO_CHAR(TR.TRSV_TANGGAL,'DD-MM-YYYY') AS TRSV_TANGGAL", FALSE);
        $this->db->select("TR.TRSV_IS_PASIEN_BARU");
        $this->db->select("TR.TRSV_NOMR");
        $this->db->select("TR.TRSV_NAMA");
        $this->db->select("TR.TRSV_TEMPAT_LAHIR");
        $this->db->select("TO_CHAR(TR.TRSV_TGL_LAHIR,'DD-MM-YYYY') AS TRSV_TGL_LAHIR", FALSE);
        $this->db->select("TR.TRSV_JK");
        $this->db->select("TR.TRSV_ALAMAT");
        $this->db->select("TR.TRSV_NOTELP");
        $this->db->select("TR.TRANS_KUNJ_PAS_TKPAS_ID_AWAL");
        $this->db->select("TR.TRSV_NOREG_AWAL");
        $this->db->select("TR.REF_CR_RESERVASI_RCR_KODE");
        $this->db->select("TR.REF_JENIS_PELAYANAN_RJPLY_KODE");
        $this->db->select("TR.MST_SMF_MSMF_KODE");
        $this->db->select("TR.MST_UNIT_INSTALASI_MINS_KODE");
        $this->db->select("MUI.MINS_NAMA");
        $this->db->select("TO_CHAR(TR.TRSV_TGL_RENCANA,'DD-MM-YYYY') AS TRSV_TGL_RENCANA", FALSE);
        $this->db->select("TO_CHAR(TR.TRSV_TGL_BATAS_KONFIRMASI,'DD-MM-YYYY HH24:MI:SS') AS TRSV_TGL_BATAS_KONFIRMASI", FALSE);
        $this->db->select("TR.MST_PEGAWAI_MPG_KODE");
        $this->db->select("TR.TRSV_URUTAN_RESERVASI");
        $this->db->select("TR.TRSV_URUTAN_LVL_CITO AS KODE_LVL_CITO");
        $this->db->select("(CASE WHEN TR.TRSV_URUTAN_LVL_CITO = '1' THEN 'Sangat Penting' WHEN TR.TRSV_URUTAN_LVL_CITO = '2' THEN 'Penting' ELSE 'Normal' END) AS LVL_CITO", FALSE);
        $this->db->select("TR.TRSV_PIC");
        $this->db->select("TR.TRSV_NOTELP_PIC");
        $this->db->select("TR.TRSV_KET_RESERVASI");
        $this->db->select("TR.TRANS_KUNJ_PAS_TKPAS_ID_REG");
        $this->db->select("TR.TRSV_NOREG_REGISTRASI");
        $this->db->select("TR.TRSV_INSERTDATE");
        $this->db->select("TR.TRSV_USERINSERT");
        $this->db->select("TR.TRSV_ISBATAL");
        $this->db->select("TR.TRSV_USERBATAL");
        $this->db->select("TR.TRSV_LASTUPDATE");
        $this->db->select("TR.TRSV_USERUPDATE");
        $this->db->select("TR.TRSV_KODE_PPK_I");
        $this->db->select("TR.TRSV_NAMA_PPK_I");
        $this->db->select("TR.MST_KAMAR_RWT_MKRWT_KODE");
        $this->db->select("TR.MST_BED_RWT_MBRWT_KODE");
        $this->db->select("TO_CHAR(TR.TCBYR_TGL_CREATE_JAMINAN,'DD-MM-YYYY')",FALSE);
        $this->db->select("TR.TRSV_NO_JAMINAN");
        $this->db->select("TR.TRSV_DATA_PASIEN");
        $this->db->select("TR.TRSV_NOSURAT");
        $this->db->select("TR.TRSV_NOPST");
        $this->db->select("REF_CARA_BAYAR_RCB_KODE");
        $this->db->select("TR.TRSV_SHIFT");
        $this->db->from('TRANS_RESERVASI TR');
        $this->db->join('MST_UNIT_INSTALASI MUI', 'TR.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE', 'left');
        $this->db->where('TR.TRSV_ISBATAL', '0');
        $this->db->like('TR.MST_UNIT_INSTALASI_MINS_KODE', '01', 'after');
        $this->db->where("TR.TRSV_IS_VERIF", 0);
        $this->db->where("TR.TRSV_NOREG_AWAL IS NULL", null);
        $this->db->order_by('TRSV_TANGGAL', 'asc');

        if (!empty($condition['no_rm'])) {
            $this->db->where("TR.TRSV_NOMR", $condition['no_rm']);
        }
        if (!empty($condition['tgl_periksa'])) {
            $this->db->where("TO_CHAR(TR.TRSV_TGL_RENCANA,'DD-MM-YYYY')", "'".$condition['tgl_periksa']."'", FALSE);
        } else {
            $this->db->where("TO_CHAR(TRSV_TGL_RENCANA,'DDMMYYYY')", "TO_CHAR(SYSDATE,'DDMMYYYY')", FALSE);
        }
        if (!empty($condition['instalasi'])) {
            $this->db->like('TR.MST_UNIT_INSTALASI_MINS_KODE', $condition['instalasi'], 'after');
        }
        if (!empty($condition['kode_reservasi'])) {
            $this->db->where('TR.TRSV_ID', $condition['kode_reservasi']);
        }
        if (!empty($condition['nama'])) {
            $this->db->like('LOWER(TR.TRSV_NAMA)', $condition['nama'], 'after'); //lowercase
        }

        $this->db->order_by('TR.TRSV_URUTAN_RESERVASI', 'asc');

        $res = $this->db->get()->result();
        return $res;
    }

    public function checkReservasiMasaDepan($condition) {
        $this->db->select("TR.TRSV_ID");
        $this->db->select("MUI.MINS_NAMA");
        $this->db->select("TO_CHAR(TR.TRSV_TGL_RENCANA,'DD-MM-YYYY') AS TRSV_TGL_RENCANA", FALSE);
        $this->db->select("REF_CARA_BAYAR_RCB_KODE");
        $this->db->from('TRANS_RESERVASI TR');
        $this->db->join('MST_UNIT_INSTALASI MUI', 'TR.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE', 'left');
        $this->db->where('TR.TRSV_ISBATAL', '0');
        $this->db->like('TR.MST_UNIT_INSTALASI_MINS_KODE', '01', 'after');
        $this->db->where("TR.TRSV_IS_VERIF", 0);
        $this->db->where("TR.TRSV_NOREG_AWAL IS NULL", null);
        $this->db->like('REF_CARA_BAYAR_RCB_KODE', '04.06', 'after');
        $this->db->where("TRIM(TRSV_TGL_RENCANA) > SYSDATE", null, FALSE);
        $this->db->order_by('TRSV_TANGGAL', 'asc');

        if (!empty($condition['no_rm'])) {
            $this->db->where("TR.TRSV_NOMR", $condition['no_rm']);
        }

        if (!empty($condition['instalasi'])) {
            $this->db->where("TR.MST_UNIT_INSTALASI_MINS_KODE", $condition['instalasi']);
        }

        $this->db->order_by('TR.TRSV_URUTAN_RESERVASI', 'asc');

        $res = $this->db->get()->result();
        return $res;
    }

    public function countTotalRegistrasi($param='') {
        $ret = 0;
        $kode_reservasi = !empty($param['kode_reservasi']) ? $param['kode_reservasi'] : '';
        if (!empty($param['norm'])) {
            $sql1 = "SELECT TRSV_ID FROM TRANS_RESERVASI WHERE TRSV_NOMR = '".$param['norm']."'
                    AND MST_UNIT_INSTALASI_MINS_KODE = '".$param['poliklinik']."'
                    AND TRSV_ISBATAL = '0'
                    AND TRSV_IS_VERIF = 0
                    AND TRSV_TGL_RENCANA > TRUNC(SYSDATE)
					ORDER BY TRSV_ID DESC";
            $res1 = $this->db->query($sql1)->row();
            if (!empty($res1->TRSV_ID)) {
                $kode_reservasi = $res1->TRSV_ID;
            }
        }
        if (!empty($kode_reservasi)) {
            $sql2 = "SELECT COUNT(*)+1 AS TOTAL FROM TRANS_KUNJ_PASIEN TKP
                    WHERE TKP.TKPAS_NOMR = (SELECT TR.TRSV_NOMR FROM TRANS_RESERVASI TR WHERE TR.TRSV_ID = '".$kode_reservasi."')
                    AND TKP.MST_UNIT_INSTALASI_MINS_KODE = '".$param['poliklinik']."'
                    AND TKP.TKPAS_TGL_REG BETWEEN (SELECT TR.TRSV_TANGGAL FROM TRANS_RESERVASI TR WHERE TR.TRSV_ID = '".$kode_reservasi."') AND
                    (SELECT TR.TRSV_TGL_RENCANA FROM TRANS_RESERVASI TR WHERE TR.TRSV_ID = '".$kode_reservasi."')
                    AND TKP.TKPAS_ISBATAL = '0'";
            $res2 = $this->db->query($sql2)->row();
            $ret = $res2->TOTAL;
        }
        return $ret;
    }

    public function getPoliklinik($poliklinik) {
        $this->db->where('MINS_KODE', $poliklinik);
        $res = $this->db->get('MST_UNIT_INSTALASI')->row();
        return $res;
    }

    public function updateReservasiOnlineIRJ($param) {
        if (!empty($param['transCetakDokId']) && !empty($param['kodeReservasi'])) {
            $this->db->set('TRSV_IS_VERIF', '2');
            $this->db->set('TRSV_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('TRSV_USERUPDATE', $this->session->userdata('userid'));
            $this->db->set('TRSV_NOREG_REGISTRASI', $param['noRegPas']);
            $this->db->set('TRANS_KUNJ_PAS_TKPAS_ID_REG', $param['kunjId']);
            $this->db->set('TRANS_CETAK_DOK_TCDOK_ID', $param['transCetakDokId']);
            $this->db->where('TRSV_ID', $param['kodeReservasi']);
            $this->db->update('TRANS_RESERVASI');
        }
    }

    public function getLastCaraBayarToday($norm, $tgl_registrasi) {
        $this->db->select('rcb.rcb_nama', false);
        $this->db->select('mui.mins_nama', false);
        $this->db->select('tcb.tcbyr_jns_bayar', false);
        $this->db->join('MST_UNIT_INSTALASI MUI', "MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE", 'inner', FALSE);
        $this->db->join('TRANS_CARA_BAYAR TCB', "TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID AND TCB.TCBYR_NO_URUT = 1", 'inner', FALSE);
        $this->db->join('REF_CARA_BAYAR RCB', "RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE", 'inner', FALSE);
        $this->db->where('TKPAS_NOMR', $norm);
        $this->db->where("TO_CHAR(TKPAS_TGL_REG,'DD-MM-YYYY')", "'" . $tgl_registrasi . "'", FALSE);
        $this->db->where('TKPAS_ISBATAL', '0');
        $this->db->order_by('TKPAS_ID', 'DESC');
        $ret['last_cara_bayar'] = $this->db->get('TRANS_KUNJ_PASIEN TKP')->row();
        
        $this->db->select("SUM((CASE WHEN SUBSTR(TRIM(UPPER(TCB.TCBYR_NOSJP)),0,8) = '1202R001' AND LENGTH(TCB.TCBYR_NOSJP) = 19 THEN 1 ELSE 0 END)) AS VERIFIED_SEP", FALSE);
        $this->db->join('TRANS_CARA_BAYAR TCB', "TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID AND TCB.TCBYR_NO_URUT = 1", 'inner', FALSE);
        $this->db->where('TKPAS_NOMR', $norm);
        $this->db->where("TO_CHAR(TKPAS_TGL_REG,'DD-MM-YYYY')", "'" . $tgl_registrasi . "'", FALSE);
        $this->db->where('TKPAS_ISBATAL', '0');
        $this->db->where('REF_JENIS_PELAYANAN_RJPLY_KODE', '01');
        $ret['count_verified_sep'] = $this->db->get('TRANS_KUNJ_PASIEN TKP')->row();

        return $ret;
    }

    public function cekExistingSEPToday($param) {
        $now = date('d-m-Y');
        $ret = array(
                'poliklinik' => '',
                'tgl_awal_sep' => '',
                'permission' => true,
            );
        $this->db->select('mui.mins_nama');
        $this->db->select('tcb.tcbyr_nosjp');
        $this->db->join('TRANS_KUNJ_PASIEN TKP', "TKP.TKPAS_ID = TCB.TRANS_KUNJ_PASIEN_TKPAS_ID AND TKP.TKPAS_ISBATAL = '0'", 'inner', FALSE);
        $this->db->join('MST_UNIT_INSTALASI MUI', "MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE", 'inner');
        $this->db->where('TCB.TCBYR_NOMR', $param['norm']);
        $this->db->where("TO_CHAR(TCB.TCBYR_TGL_AWAL,'YYYYMMDD') = TO_CHAR(SYSDATE,'YYYYMMDD')", null, FALSE);
        $this->db->where("TCB.TCBYR_NOSJP IS NOT NULL", null, FALSE);
        $this->db->where("TCB.TCBYR_NOSJP != '---'", null, FALSE);
        $this->db->where('TCB.TCBYR_NOPST', $param['no_kartu']);
        $this->db->where('TCB.TCBYR_JNS_BAYAR', '04.06');
        $this->db->where('TKP.REF_JENIS_PELAYANAN_RJPLY_KODE', '01');
        $res = $this->db->get('TRANS_CARA_BAYAR TCB')->row();

        if (!empty($res->TCBYR_NOSJP)) {
            $this->db->select("TO_CHAR(MIN(ATCB.TCBYR_TGL_AWAL),'DD-MM-YYYY') AS TGL_AWAL_SEP_HARI_INI", FALSE);
            $this->db->join('TRANS_KUNJ_PASIEN ATKPAS', "ATKPAS.TKPAS_NOREG = ATCB.TCBYR_NOREG AND ATKPAS.TKPAS_ISBATAL = '0'", 'INNER', FALSE);
            $this->db->where('ATCB.TCBYR_NOSJP', $res->TCBYR_NOSJP);
            $res2 = $this->db->get('TRANS_CARA_BAYAR ATCB')->row();
            $ret['tgl_awal_sep'] = !empty($res->TGL_AWAL_SEP_HARI_INI) ? $res->TGL_AWAL_SEP_HARI_INI : '';
        }
        if ($ret['tgl_awal_sep'] == $now) {
            $ret['permission'] = false;
            $ret['poliklinik'] = !empty($res->MINS_NAMA) ? $res->MINS_NAMA : '';
        }
        return $ret;
    }
    /*mul*/
    public function cekExistingSEPTodayInhealth($param) {
        $now = date('d-m-Y');
        $ret = array(
                'poliklinik' => '',
                'tgl_awal_sep' => '',
                'permission' => true,
            );
        $this->db->select('mui.mins_nama');
        $this->db->select('tcb.tcbyr_nosjp');
        $this->db->join('TRANS_KUNJ_PASIEN TKP', "TKP.TKPAS_ID = TCB.TRANS_KUNJ_PASIEN_TKPAS_ID AND TKP.TKPAS_ISBATAL = '0'", 'inner', FALSE);
        $this->db->join('MST_UNIT_INSTALASI MUI', "MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE", 'inner');
        $this->db->where('TCB.TCBYR_NOMR', $param['norm']);
        $this->db->where("TO_CHAR(TCB.TCBYR_TGL_AWAL,'YYYYMMDD') = TO_CHAR(SYSDATE,'YYYYMMDD')", null, FALSE);
        $this->db->where("TCB.TCBYR_NOSJP IS NOT NULL", null, FALSE);
        $this->db->where("TCB.TCBYR_NOSJP != '---'", null, FALSE);
        $this->db->where('TCB.TCBYR_NOPST', $param['no_kartu']);
        $this->db->where('TCB.TCBYR_JNS_BAYAR', __KODE_CARA_BAYAR_INHEALTH_COB);
        $this->db->where('TKP.REF_JENIS_PELAYANAN_RJPLY_KODE', '01');
        $res = $this->db->get('TRANS_CARA_BAYAR TCB')->row();

        if (!empty($res->TCBYR_NOSJP)) {
            $this->db->select("TO_CHAR(MIN(ATCB.TCBYR_TGL_AWAL),'DD-MM-YYYY') AS TGL_AWAL_SEP_HARI_INI", FALSE);
            $this->db->join('TRANS_KUNJ_PASIEN ATKPAS', "ATKPAS.TKPAS_NOREG = ATCB.TCBYR_NOREG AND ATKPAS.TKPAS_ISBATAL = '0'", 'INNER', FALSE);
            $this->db->where('ATCB.TCBYR_NOSJP', $res->TCBYR_NOSJP);
            $res2 = $this->db->get('TRANS_CARA_BAYAR ATCB')->row();
            $ret['tgl_awal_sep'] = !empty($res->TGL_AWAL_SEP_HARI_INI) ? $res->TGL_AWAL_SEP_HARI_INI : '';
        }
        if ($ret['tgl_awal_sep'] == $now) {
            $ret['permission'] = false;
            $ret['poliklinik'] = !empty($res->MINS_NAMA) ? $res->MINS_NAMA : '';
        }
        return $ret;
    }
    /*EOL mul*/
    public function getHistoryRujukanByNorm($norm) {
        $sql = "SELECT * FROM
                (
                SELECT
                    TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY') AS TGL_REG,
                    TKP.REF_PROSEDUR_MASUK_RPM_KODE AS KODE_PROSEDUR_MASUK,
                    TKP.REF_CARA_MASUK_RCM_KODE AS KODE_CARA_MASUK,
                    TKP.MST_PPKRS_MPPKRS_KODE AS KODE_PPK,
                    TO_CHAR(TKP.TKPAS_TGL_RUJUK, 'DD-MM-YYYY') AS TGL_RUJUKAN,
                    TKP.TKPAS_SMF_PERUJUK AS SMF_RUJUKAN,
                    TKP.TKPAS_NOSURAT AS NO_RUJUKAN,
                    TKP.TKPAS_NOSURAT_INTERNAL AS NO_RUJUKAN_INTERNAL,
                    TKP.TKPAS_PPK_NAMA AS NAMA_PPK,
                    MPPKRS.MPPKRS_ALAMAT AS ALAMAT_PPK,
                    TKP.TKPAS_MICD10_KODE_PERUJUK AS KODE_PENYAKIT,
                    MICD10.MICD10_PENYAKIT AS NAMA_PENYAKIT,
                    TKP.TKPAS_NAMA_DR AS DOKTER_PERUJUK
                FROM TRANS_KUNJ_PASIEN TKP
                JOIN MST_ICD10CODE MICD10 ON TKP.TKPAS_MICD10_KODE_PERUJUK = MICD10.MICD10_KODE
                JOIN MST_PPKRS MPPKRS ON MPPKRS.MPPKRS_KODE = TKP.MST_PPKRS_MPPKRS_KODE
                WHERE TKP.TKPAS_NOMR = '$norm'
                AND TKP.TKPAS_TGL_REG > SYSDATE-30
                AND TKP.TKPAS_ISBATAL = '0'
                AND TKP.TKPAS_RUJUK_STATUS = 1
                ORDER BY TKP.TKPAS_ID DESC
                )
                WHERE ROWNUM < 6";
        $res = $this->db->query($sql)->result_array();
        return $res;
    }

    public function checkPoliIsVIP($param) {
        $ret = '';
        if (!empty($param['poliklinik']) && !empty($param['carabayar'])) {
            $subsubpoli = $param['poliklinik'];
            $subpoli = substr($param['poliklinik'], 0, 4);
            $poli = substr($param['poliklinik'], 0, 2);
            $subsubcarabayar = $param['carabayar'];
            $subcarabayar = substr($param['carabayar'], 0, 5);
            $carabayar = substr($param['carabayar'], 0, 2);

            //hirarki poliklinik
            $poli_exist = $this->checkPoliMapStandarTarif($subsubpoli);
            if ($poli_exist > 0) {
                $search_poli = $subsubpoli;
            } else {
                $poli_exist = $this->checkPoliMapStandarTarif($subpoli);
                if ($poli_exist > 0) {
                    $search_poli = $subpoli;
                } else {
                    $poli_exist = $this->checkPoliMapStandarTarif($poli);
                    if ($poli_exist > 0) {
                        $search_poli = $poli;
                    } else {
                        $search_poli = '';
                    }
                }
            }

            $cara_bayar_exist = $this->checkCaraBayarMapStandarTarif($search_poli,$subsubcarabayar);
            if ($cara_bayar_exist > 0) {
                $search_cara_bayar = $subsubcarabayar;
            } else {
                $cara_bayar_exist = $this->checkCaraBayarMapStandarTarif($search_poli,$subcarabayar);
                if ($cara_bayar_exist > 0) {
                    $search_cara_bayar = $subcarabayar;
                } else {
                    $cara_bayar_exist = $this->checkCaraBayarMapStandarTarif($search_poli,$carabayar);
                    if ($cara_bayar_exist > 0) {
                        $search_cara_bayar = $carabayar;
                    } else {
                        $search_cara_bayar = '';
                    }
                }
            }

            $sql = "SELECT (CASE WHEN RKLS.RKLS_TINGKAT > 4 THEN 'VIP' ELSE 'REGULER' END) STATUS
                    FROM REF_KELAS RKLS
                    WHERE RKLS.RKLS_ISAKTIF = 1
                    AND RKLS.RKLS_KODE = 
                    (
                        SELECT MST.REF_KELAS_RKLS_KODE FROM MAP_STANDAR_TARIF MST
                        WHERE MST.MSTDTRF_ISAKTIF = 1
                        AND MST.MST_UNIT_INSTALASI_MINS_KODE = '$search_poli'
                        AND MST.REF_CARA_BAYAR_RCB_KODE = '$search_cara_bayar'
                    )";
            $res = $this->db->query($sql)->row();
            $ret = !empty($res->STATUS) ? $res->STATUS : '';
        }
        return $ret;
    }

    public function checkPoliMapStandarTarif($poliklinik='') {
        $this->db->select('count(*) as poli_exist', false);
        $this->db->where('MST.MST_UNIT_INSTALASI_MINS_KODE', $poliklinik, FALSE);
        $res = $this->db->get('MAP_STANDAR_TARIF MST')->row();
        $poli_exist = !empty($res->POLI_EXIST) ? $res->POLI_EXIST : '';
        return $poli_exist;
    }

    public function checkCaraBayarMapStandarTarif($poliklinik='',$cara_bayar='') {
        $this->db->select('count(*) as cara_bayar_exist', false);
        $this->db->where('MST.MST_UNIT_INSTALASI_MINS_KODE', $poliklinik);
        $this->db->where('MST.REF_CARA_BAYAR_RCB_KODE', $cara_bayar);
        $res = $this->db->get('MAP_STANDAR_TARIF MST')->row();
        $cara_bayar_exist = !empty($res->CARA_BAYAR_EXIST) ? $res->CARA_BAYAR_EXIST : '';
        return $cara_bayar_exist;
    }

    public function checkSEPExistInLocal($noSep=''){
        $ret = 0;
        if (!empty($noSep)) {
            $sql = "SELECT COUNT(*) AS TOTAL
                    FROM TRANS_KUNJ_PASIEN TKP
                    JOIN TRANS_CARA_BAYAR TCB ON TCB.TCBYR_NOREG = TKP.TKPAS_NOREG
                    AND TKP.TKPAS_ISBATAL = '0'
                    AND TCB.TCBYR_JNS_BAYAR = '04.06'
                    AND TCB.TCBYR_NOSJP = '" . $noSep . "'";
            $res = $this->db->query($sql)->row();
            $ret = (!empty($res->TOTAL) && $res->TOTAL > 0) ? 1 : 0;
        }
        return $ret;
    }
    
    public function getAgamaKode($text) {
        $this->db->where('RAG_NAMA', strtoupper($text));
        $qry = $this->db->get('REF_AGAMA');
        
        if($qry->num_rows() > 0) {
            $kode = $qry->row()->RAG_KODE;
        }
        
        return $kode;
    }

    public function getMapPropinsi($kode) {
        $this->db->select('rpr_kode');
        $this->db->where('RPR_KODE_LAIN', $kode);
        $res = $this->db->get('REF_PROPINSI')->row();
        $ret = !empty($res->RPR_KODE) ? $res->RPR_KODE : '';
        return $ret;
    }

    public function getMapKabupaten($kode) {
        $this->db->select('rko_kode');
        $this->db->where('RKO_KODE_LAIN', $kode);
        $res = $this->db->get('REF_KOTAKAB')->row();
        $ret = !empty($res->RKO_KODE) ? $res->RKO_KODE : '';
        return $ret;
    }

    public function getMapKecamatan($kode) {
        $this->db->select('rkc_kode');
        $this->db->where('RKC_KODE_LAIN', $kode);
        $res = $this->db->get('REF_KECAMATAN')->row();
        $ret = !empty($res->RKC_KODE) ? $res->RKC_KODE : '';
        return $ret;
    }

    public function getMapKelurahan($kode) {
        $this->db->select('rkl_kode');
        $this->db->where('RKL_KODE_LAIN', $kode);
        $res = $this->db->get('REF_KELURAHAN')->row();
        $ret = !empty($res->RKL_KODE) ? $res->RKL_KODE : '';
        return $ret;
    }

    public function getDataRegistrasiOnsite($id,$type='norm',$isVerif='0') {
        if ($type == 'idreservasi') {
            $where = " AND (TR.TRSV_ID = '$id' OR (TR.TRSV_KODE_BOOKING = '$id' AND TR.TRSV_KODE_BOOKING IS NOT NULL))";
        } else {
            $where = " AND TR.TRSV_NOMR = LPAD('$id',8,0)";
        }
        if ($isVerif == '1') {
            $where .= " AND TR.TRSV_IS_VERIF = '1'";
        }else if ($isVerif == '2') {
            $where .= " AND TR.TRSV_IS_VERIF = '2'";
        }else{
            $where .= " AND TR.TRSV_IS_VERIF = '0'";
        }
        $sql = "SELECT
                    TR.TRSV_NOMR,
                    TO_CHAR(SYSDATE,'DD-MM-YYYY HH24:MI:SS') AS TGL_DAFTAR,
                    TO_CHAR(TR.TRSV_TGL_RENCANA,'DD-MM-YYYY HH24:MI') AS TGL_JAM_PERIKSA,
                    MPAS_NAMA,
                    MPAS_TMP_LHR,
                    TO_CHAR(MPAS_TGL_LHR, 'DD-MM-YYYY HH24:MI') AS TGL_LAHIR,
                    MPAS_GENDER,
                    MPAS_NOTELP,
                    MPAS_NOIDENT,
                    MPAS_STATUS_WNI,
                    MPAS_ALAMAT,
                    MPAS_RT,
                    MPAS_RW,
                    MPAS_KODEPOS,
                    MPAS_NAMA_SUTRI,
                    MPAS_NAMA_AYAH,
                    MPAS_NAMA_IBU,
                    MPAS_FOTO,
                    MPAS_USERUPDATE,
                    REF_SUKU_RSUKU_KODE,
                    REF_BAHASA_RBHS_KODE,
                    REF_TITLE_RTTL_KODE,
                    REF_MARITAL_RMA_KODE,
                    REF_AGAMA_RAG_KODE,
                    REF_GOLDAR_RGD_KODE,
                    MP.REF_NEGARA_RNE_KODE,
                    MP.REF_PROPINSI_RPR_KODE,
                    MP.REF_KOTAKAB_RKO_KODE,
                    MP.REF_KECAMATAN_RKC_KODE,
                    MP.REF_KELURAHAN_RKL_KODE,
                    REF_PEKERJAAN_RPK_KODE,
                    REF_PENDIDIKAN_RPE_KODE,
                    REF_PEKERJAAN_RPK_KODE_SUTRI,
                    REF_PENDIDIKAN_RPE_KODE_SUTRI,
                    REF_PEKERJAAN_RPK_KODE_AYAH,
                    REF_PENDIDIKAN_RPE_KODE_AYAH,
                    REF_PEKERJAAN_RPK_KODE_IBU,
                    REF_PENDIDIKAN_RPE_KODE_IBU,
                    MPAS_KODEBAYI,
                    MPAS_NORM_IBU,
                    MPAS_UMUR_PERKIRAAN,
                    TR.MST_UNIT_INSTALASI_MINS_KODE,
                    TR.MST_UNIT_INST_MINS_KODE_SEP,
                    (SELECT MINS_NAMA FROM MST_UNIT_INSTALASI WHERE MINS_KODE = TR.MST_UNIT_INSTALASI_MINS_KODE) AS NAMA_POLI,
                    (SELECT MINS_NAMA FROM MST_UNIT_INSTALASI WHERE MINS_KODE = TR.MST_UNIT_INST_MINS_KODE_SEP) AS NAMA_POLI_SEP,
                    TO_CHAR(TR.TRSV_TGL_RUJUK,'DD-MM-YYYY') AS TGL_RUJUK,
                    TR.MST_SMF_MSMF_KODE,
                    TR.MST_PEGAWAI_MPG_KODE,
                    (SELECT TRIM(MPG_GELAR_DEPAN||' '||MPG_NAMA||' '||MPG_GELAR_BELAKANG) FROM MST_PEGAWAI WHERE MPG_KODE = TR.MST_PEGAWAI_MPG_KODE) AS NAMA_DOKTER,
                    TR.REF_CARA_BAYAR_RCB_KODE,
                    TR.MST_ICD10CODE_MICD10_KODE,
                    (SELECT MICD10_PENYAKIT FROM MST_ICD10CODE WHERE MICD10_KODE = TR.MST_ICD10CODE_MICD10_KODE) AS PENYAKIT,
                    TR.TRSV_ID,
                    TR.TRSV_NOSURAT,
                    TR.TRSV_NO_RUJUKAN_INTERNAL,
                    TR.TRSV_KODE_PPK_I,
                    TR.TRSV_NAMA_PPK_I,
                    TR.TRSV_NO_JAMINAN,
                    TO_CHAR(TR.TCBYR_TGL_CREATE_JAMINAN,'DD-MM-YYYY') AS TGL_JAMINAN,
                    TR.TRSV_NOPST,
                    TR.TRSV_GENDERPST,
                    TO_CHAR(TR.TRSV_TGL_LAHIR_PST,'YYYY-MM-DD') AS TGL_LAHIR_PST,
                    TR.TRSV_NAMAPST,
                    TR.TRSV_CATATAN,
                    TR.TRSV_NAMA_JNS_PESERTA,
                    TR.MST_PPKRS_MPPKRS_KODE,
                    MPPKRS.REF_JENIS_PPK_RJPPK_KODE,
                    TR.TRSV_PPK_NAMA,
                    TR.REF_CARA_MASUK_RCM_KODE,
                    TR.REF_GOL_PESERTA_RGP_KODE,
                    TR.REF_HUB_PESERTA_RHPST_KODE,
                    RCB.RCB_NAMA,
                    TR.TRSV_IS_VERIF_JAMINAN,
                    MUI.MINS_NAMA,
                    TR.TRSV_IS_CREATE_JAMINAN,
                    TR.REF_PROSEDUR_MASUK_RPM_KODE,
                    TR.REF_KELAS_RKLS_KODE_PESERTA,
                    TR.TRSV_DATA_PASIEN,
                    TR.TRSV_DATA_RUJUKAN,
                    TR.TRSV_NOTELP,
                    TR.TRSV_IS_PASIEN_PRIVILEDGES,
                    TR.TRSV_SHIFT,
                    TR.MST_DIV_PLY_MDPLY_KODE AS KODE_DIVISI_RESERVASI,
                    (SELECT LISTAGG(RJDJ_NAMA, ',') WITHIN GROUP (ORDER BY RJDJ_NAMA)
                    FROM TRANS_FILE_DOK_JMN_RESERVASI
                    JOIN REF_JENIS_DOKUMEN_JAMINAN ON RJDJ_KODE = REF_JNS_DOK_JMN_RJDJ_KODE
                    WHERE TFDJR_IS_VALID = 0
                    AND TRANS_RESERVASI_TRSV_ID = TR.TRSV_ID
                    GROUP BY TRANS_RESERVASI_TRSV_ID) AS DOKUMEN_BELUM_VERIF,
                    MPAS_IS_HAMBATAN_KOMUNIKASI,
                    MPAS_NAMA_HAMBATAN,
                    MUI.MINS_JENIS_SHIFT AS JENIS_SHIFT
                FROM TRANS_RESERVASI TR
                LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TR.TRSV_NOMR
                JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TR.REF_CARA_BAYAR_RCB_KODE
                JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TR.MST_UNIT_INSTALASI_MINS_KODE
                LEFT JOIN MST_PPKRS MPPKRS ON MPPKRS.MPPKRS_KODE = TR.MST_PPKRS_MPPKRS_KODE
                WHERE REF_CR_RESERVASI_RCR_KODE IN ('04','07')
                $where
                AND TO_CHAR(TR.TRSV_TGL_RENCANA,'YYYY-MM-DD') = TO_CHAR(SYSDATE,'YYYY-MM-DD')
                AND TR.TRSV_ISBATAL = '0'
                -- AND TR.TRSV_IS_VERIF = 0
                ORDER BY TRSV_ID DESC";
        $res = $this->db->query($sql)->row();
        return $res;
    }

    public function getDataRegistrasiJKNTanpaReservasiOnsite($param='') {
        $rujukan_bpjs = json_decode(base64_decode($param['rujukan']));
        // return $param;
            /*
        {
   "norm":"02032299",
   "origin":"apm_jkn_langsung",
   "rujukan":{
      "noKunjungan":"0170R0110223B000062",
      "tglKunjungan":"2023-02-03",
      "provPerujuk":{
         "kode":"0170R011",
         "nama":"RS Lestari Raharja"
      },
      "peserta":{
         "noKartu":"0002311247485",
         "nik":"3308183101060001",
         "nama":"TEGAR FEBRI STIAWAN",
         "pisa":"4",
         "sex":"L",
         "mr":{
            "noMR":"02032299",
            "noTelepon":"085712238692"
         },
         "tglLahir":"2006-01-31",
         "tglCetakKartu":"2020-06-01",
         "tglTAT":"2027-01-31",
         "tglTMT":"2017-12-01",
         "statusPeserta":{
            "kode":"0",
            "keterangan":"AKTIF"
         },
         "provUmum":{
            "kdProvider":"11171801",
            "nmProvider":"Grabag I "
         },
         "jenisPeserta":{
            "kode":"22",
            "keterangan":"PBI (APBD)"
         },
         "hakKelas":{
            "kode":"3",
            "keterangan":"KELAS III"
         },
         "umur":{
            "umurSekarang":"17 tahun ,1 bulan ,25 hari",
            "umurSaatPelayanan":"17 tahun ,1 bulan ,28 hari"
         },
         "informasi":{
            "dinsos":null,
            "prolanisPRB":null,
            "noSKTM":null
         },
         "cob":{
            "noAsuransi":null,
            "nmAsuransi":null,
            "tglTMT":null,
            "tglTAT":null
         }
      },
      "diagnosa":{
         "kode":"I12.9",
         "nama":null
      },
      "keluhan":null,
      "poliRujukan":{
         "kode":"033",
         "nama":"ANAK NEFROLOGI"
      },
      "pelayanan":{
         "kode":"2",
         "nama":"Rawat Jalan"
      }
   },
   "poliklinik":"011501",
   "dokter":"384"
}
*/

        $string = $rujukan_bpjs->peserta->jenisPeserta->kode;

        if ($string == '21') {
            $kode_cara_bayar = '04.06.01'; //JKN PBI
        } else {
            $kode_cara_bayar = '04.06.02'; //JKN non PBI
        }

        $where = !empty($param['norm']) ? " AND MPAS_NORM = '".$param['norm']."'" : '';
        $sesi = !empty($param['sesi']) ? $param['sesi'] : '1';
        
        $sql = "SELECT
                    MP.MPAS_NORM AS TRSV_NOMR,
                    TO_CHAR(SYSDATE,'DD-MM-YYYY HH24:MI:SS') AS TGL_DAFTAR,
                    TO_CHAR(SYSDATE,'DD-MM-YYYY HH24:MI') AS TGL_JAM_PERIKSA,
                    MPAS_NAMA,
                    MPAS_TMP_LHR,
                    TO_CHAR(MPAS_TGL_LHR, 'DD-MM-YYYY HH24:MI') AS TGL_LAHIR,
                    MPAS_GENDER,
                    MPAS_NOTELP,
                    MPAS_NOIDENT,
                    MPAS_STATUS_WNI,
                    MPAS_ALAMAT,
                    MPAS_RT,
                    MPAS_RW,
                    MPAS_KODEPOS,
                    MPAS_NAMA_SUTRI,
                    MPAS_NAMA_AYAH,
                    MPAS_NAMA_IBU,
                    MPAS_FOTO,
                    MPAS_USERUPDATE,
                    REF_SUKU_RSUKU_KODE,
                    REF_BAHASA_RBHS_KODE,
                    REF_TITLE_RTTL_KODE,
                    REF_MARITAL_RMA_KODE,
                    REF_AGAMA_RAG_KODE,
                    REF_GOLDAR_RGD_KODE,
                    REF_NEGARA_RNE_KODE,
                    MP.REF_PROPINSI_RPR_KODE,
                    MP.REF_KOTAKAB_RKO_KODE,
                    MP.REF_KECAMATAN_RKC_KODE,
                    MP.REF_KELURAHAN_RKL_KODE,
                    REF_PEKERJAAN_RPK_KODE,
                    REF_PENDIDIKAN_RPE_KODE,
                    REF_PEKERJAAN_RPK_KODE_SUTRI,
                    REF_PENDIDIKAN_RPE_KODE_SUTRI,
                    REF_PEKERJAAN_RPK_KODE_AYAH,
                    REF_PENDIDIKAN_RPE_KODE_AYAH,
                    REF_PEKERJAAN_RPK_KODE_IBU,
                    REF_PENDIDIKAN_RPE_KODE_IBU,
                    MPAS_KODEBAYI,
                    MPAS_NORM_IBU,
                    MPAS_UMUR_PERKIRAAN,

                    '04' AS REF_KELAS_RKLS_KODE_PESERTA,
                    NULL AS TRSV_ID,
                    NULL AS MST_SMF_MSMF_KODE,
                    '". $rujukan_bpjs->diagnosa->kode ."' AS MST_ICD10CODE_MICD10_KODE,
                    (SELECT MICD10_PENYAKIT FROM MST_ICD10CODE WHERE MICD10_KODE = '".$rujukan_bpjs->diagnosa->kode."') AS PENYAKIT,
                    '1' AS TRSV_IS_VERIF_JAMINAN,
                    '".$param['dokter']."' AS MST_PEGAWAI_MPG_KODE,
                    '".$sesi."' AS TRSV_SHIFT,
                    '".$param['poliklinik']."' AS MST_UNIT_INSTALASI_MINS_KODE,
                    NULL AS MST_UNIT_INST_MINS_KODE_SEP,
                    (SELECT MINS_NAMA FROM MST_UNIT_INSTALASI WHERE MINS_KODE = '".$param['poliklinik']."') AS NAMA_POLI,
                    (SELECT MINS_NAMA FROM MST_UNIT_INSTALASI WHERE MINS_KODE = '".$param['poliklinik']."') AS MINS_NAMA,
                    (SELECT TRIM(MPG_GELAR_DEPAN||' '||MPG_NAMA||' '||MPG_GELAR_BELAKANG) FROM MST_PEGAWAI WHERE MPG_KODE = '".$param['dokter']."') AS NAMA_DOKTER,
                    (SELECT MINS_JENIS_SHIFT FROM MST_UNIT_INSTALASI WHERE MINS_KODE = '".$param['poliklinik']."') AS JENIS_SHIFT,
                    NULL AS NAMA_POLI_SEP,
                    NULL AS TRSV_NO_RUJUKAN_INTERNAL,
                    NULL AS TRSV_CATATAN,
                    NULL AS TRSV_NO_JAMINAN,
                    '". $rujukan_bpjs->peserta->provUmum->kdProvider ."' AS TRSV_KODE_PPK_I,
                    '". $rujukan_bpjs->peserta->provUmum->nmProvider ."' AS TRSV_NAMA_PPK_I,
                    '". $rujukan_bpjs->noKunjungan ."' AS TRSV_NOSURAT,
                    '". $rujukan_bpjs->peserta->noKartu ."' AS TRSV_NOPST,
                    '". $rujukan_bpjs->peserta->sex ."' AS TRSV_GENDERPST,
                    '". str_replace("'", "''", $rujukan_bpjs->peserta->nama) ."' AS TRSV_NAMAPST,
                    '". $rujukan_bpjs->peserta->jenisPeserta->keterangan ."' AS TRSV_NAMA_JNS_PESERTA,
                    '". $rujukan_bpjs->provPerujuk->kode ."' AS MST_PPKRS_MPPKRS_KODE,
                    (SELECT REF_JENIS_PPK_RJPPK_KODE FROM MST_PPKRS WHERE MPPKRS_KODE = '". $rujukan_bpjs->provPerujuk->kode ."') AS REF_JENIS_PPK_RJPPK_KODE,
                    '". $rujukan_bpjs->provPerujuk->nama ."' AS TRSV_PPK_NAMA,
                    NULL AS TRSV_DATA_PASIEN,
                    NULL AS TRSV_DATA_RUJUKAN,
                    MP.MPAS_NOTELP AS TRSV_NOTELP,
                    NULL AS TRSV_IS_PASIEN_PRIVILEDGES,
                    NULL AS DOKUMEN_BELUM_VERIF,
                    NULL AS TRSV_IS_CREATE_JAMINAN,
                    (SELECT RGP_KODE FROM REF_GOL_PESERTA WHERE RGP_ISAKTIF = 1 AND RGP_KODE_ASKES = '".$rujukan_bpjs->peserta->hakKelas->kode."') AS REF_GOL_PESERTA_RGP_KODE,
                    (SELECT RHPST_KODE FROM REF_HUBUNGAN_PESERTA WHERE RHPST_ISAKTIF = 1 AND RHPST_KODE_BPJS = '".$rujukan_bpjs->peserta->pisa."' AND ROWNUM = 1) AS REF_HUB_PESERTA_RHPST_KODE,
                    TO_CHAR(TO_DATE('".$rujukan_bpjs->tglKunjungan."','YYYY-MM-DD'),'DD-MM-YYYY') AS TGL_RUJUK,
                    NULL AS TGL_JAMINAN,
                    '".$rujukan_bpjs->peserta->tglLahir."' AS TGL_LAHIR_PST,
                    '".$kode_cara_bayar."' AS REF_CARA_BAYAR_RCB_KODE,
                    (SELECT RCB_NAMA FROM REF_CARA_BAYAR WHERE RCB_KODE = '".$kode_cara_bayar."') AS RCB_NAMA,

                    '10' AS REF_CARA_MASUK_RCM_KODE,
                    '01' AS REF_PROSEDUR_MASUK_RPM_KODE,

                    MPAS_IS_HAMBATAN_KOMUNIKASI,
                    MPAS_NAMA_HAMBATAN
                FROM MST_PASIEN MP
                WHERE MP.MPAS_IS_MENINGGAL = 0
                $where";
        $res = $this->db->query($sql)->row();
        return $res;
    }

    /** Get Data Kunjungan for APM Umum 
        29-05-2018 Ibnu : Untuk APM umum, disable registrasi berulang, karena perlu kebijakan lanjutan untuk pelayanan yang belum close status.
        25-05-2018 Ibnu : Untuk APM umum, bisa berkali-kali registrasi selama sudah bayar lunas registrasi sebelumnya(hari yang sama).
    **/
    public function getDataKunjunganPasien($noRm){
        $sql = "SELECT
                    TKPAS.TKPAS_ID AS ID_KUNJUNGAN,
                    TO_CHAR(TKPAS.TKPAS_TGL_REG,'DD-MM-YYYY HH24:MI:SS') AS TGL_DAFTAR,
                    MPAS.MPAS_NAMA AS NAMA_PASIEN,
                    MINS.MINS_NAMA AS NAMA_INSTALASI,
                    NVL(TSKP.REF_STATUS_KUNJ_KODE_REG,'0') AS KODE_STATUS_REGISTRASI,
                    TSKP.REF_STATUS_KUNJ_KODE_BYR as KODE_STATUS_BAYAR
                FROM TRANS_KUNJ_PASIEN TKPAS
                JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TKPAS.TKPAS_NOMR
                JOIN MST_UNIT_INSTALASI MINS ON MINS.MINS_KODE = TKPAS.MST_UNIT_INSTALASI_MINS_KODE
                LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKPAS.TKPAS_NOREG
                WHERE 
                    TKPAS.TKPAS_NOMR = LPAD('$noRm',8,0)
                    AND TO_CHAR(TKPAS.TKPAS_TGL_REG,'YYYYMMDD') = TO_CHAR(SYSDATE,'YYYYMMDD')
                    AND TKPAS.TKPAS_ISBATAL = '0'
                ORDER BY 
                    TKPAS.TKPAS_ID DESC";
        $res = $this->db->query($sql)->row();
        return $res;
    }

    public function getDataDokter($kodeDokter){
        $sql = "SELECT 
                    MPG.MPG_KODE AS KODE_DOKTER, 
                    (MPG.MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG)  AS NAMA_DOKTER,
                    MPG.MPG_NAMA AS NAMA_DEPAN
                FROM MST_PEGAWAI MPG
                WHERE 
                    MPG.MPG_KODE = '".$kodeDokter."'";
        $res = $this->db->query($sql)->row();
        return $res;
    }

    public function checkIsPilihDokter($instalasi=''){
        $this->db->select('mins_is_pilih_dokter');
        $this->db->where('MINS_KODE', $instalasi);
        $res = $this->db->get('MST_UNIT_INSTALASI')->row();
        $ret = !empty($res->MINS_IS_PILIH_DOKTER) ? $res->MINS_IS_PILIH_DOKTER : 0;
        return $ret;
    }

    public function getNoRmByNoKep($nokep=''){
        $sql = "SELECT MPASIKS_NOMR FROM MST_PASIEN_IKS
                WHERE MPASIKS_NOPST = '".$nokep."'
                AND MPASIKS_ISAKTIF = 1
                AND SUBSTR(REF_CR_BYR_RCB_KD,0,5) = '04.06'
                ORDER BY MPASIKS_ID DESC";
        $res = $this->db->query($sql)->row();
        $ret = !empty($res->MPASIKS_NOMR) ? $res->MPASIKS_NOMR : '';
        return $ret;
    }
    
    // Get Tarif Karcis for APM Umum : Ibnu	
    public function getTarifKarcis($params){
        $sql = "
        SELECT 
             *
        FROM (
            SELECT 
                MT.MT_TARIF AS TARIF_KARCIS
            FROM
                MAP_KEDATANGAN_PASIEN MKPAS
                LEFT JOIN MAP_PEMERIKSAAN_PRODUK MPPR on MPPR.MPPR_ID = MKPAS.MAP_PEMERIKSAAN_PRODUK_MPPR_ID AND NVL(MPPR.MPPR_ISAKTIF,'0') = '1'
                LEFT JOIN MST_TARIF MT on MT.MST_PRODUK_MPRO_KODE = MPPR.MST_PRODUK_MPRO_KODE AND (SYSDATE BETWEEN MT.MT_TGL_AWAL AND MT.MT_TGL_AKHIR)
            WHERE 
                MKPAS.REF_PROSEDUR_MASUK_RPM_KODE='01' AND
                MKPAS.REF_CARA_BAYAR_RCB_KODE='01' AND
                MKPAS.REF_CARA_MASUK_RCM_KODE='01' AND 
                MKPAS.MKPAS_ISAKTIF = 1
                AND (MKPAS.MST_UNIT_INSTALASI_MINS_KODE= '".$params['kodeInstalasi']."' 
                OR MKPAS.MST_UNIT_INSTALASI_MINS_KODE = SUBSTR('".$params['kodeInstalasi']."',1,4) 
                OR MKPAS.MST_UNIT_INSTALASI_MINS_KODE = SUBSTR('".$params['kodeInstalasi']."',1,2))
            ORDER BY
                MKPAS.MST_UNIT_INSTALASI_MINS_KODE DESC
        )
        WHERE ROWNUM <= 1";

        $res = $this->db->query($sql);

        $tarif = 0;
        foreach ($res->result() as $row){
            $tarif = $row->TARIF_KARCIS;
        }

        return $tarif;
    }

    // Get Tarif Administrasi for APM Umum : Ibnu
    public function getTarifAdministrasi($params){
        $sql = "
        SELECT 
             *
        FROM (
            SELECT
                MT.MT_TARIF AS TARIF_KARCIS
            FROM MAP_STANDAR_TARIF MSTDTRF
            INNER JOIN MAP_PEMERIKSAAN_PRODUK MPPR ON MPPR.MPPR_ID = MSTDTRF.MAP_PEMERIKSAAN_PRODUK_MPPR_ID  
            INNER JOIN MST_TARIF MT on MT.MST_PRODUK_MPRO_KODE = MPPR.MST_PRODUK_MPRO_KODE 
            WHERE 
                MSTDTRF.REF_CARA_BAYAR_RCB_KODE='01' AND
                MT.REF_KELAS_RLKS_KODE= '00' AND
                (MSTDTRF.MST_UNIT_INSTALASI_MINS_KODE= '".$params['kodeInstalasi']."' 
                OR MSTDTRF.MST_UNIT_INSTALASI_MINS_KODE = SUBSTR('".$params['kodeInstalasi']."',1,4) 
                OR MSTDTRF.MST_UNIT_INSTALASI_MINS_KODE = SUBSTR('".$params['kodeInstalasi']."',1,2))
                AND NVL(MSTDTRF.MSTDTRF_ISAKTIF,'0') = '1'
                AND SYSDATE BETWEEN MT.MT_TGL_AWAL AND MT.MT_TGL_AKHIR
            ORDER BY
                MSTDTRF.MST_UNIT_INSTALASI_MINS_KODE DESC
        )
        WHERE ROWNUM <= 1";

        $res = $this->db->query($sql);

        $tarif = 0;
        foreach ($res->result() as $row){
            $tarif = $row->TARIF_KARCIS;
        }

        return $tarif;
    }

    public function isPoliSore($params){
        $sql = "SELECT 
                    MINS_KODE 
                FROM MST_UNIT_INSTALASI
                WHERE 
                    MINS_LEVEL = '3'
                    AND MINS_ISAKTIF = '1'
                    AND MINS_KODE = '".$params['KODE_INSTALASI']."'
                    AND MINS_JENIS_SHIFT = '2'";
        $res = $this->db->query($sql)->row();
        $ret = !empty($res->MINS_KODE) ? '1' : '0';
        return $ret;
    }

    public function getDataPasienJKNTanpaReservasi($params=''){
        $ret = array('status'=>0);
        $paramNo = !empty($params['key']) ? str_pad($params['key'], 8, 0, STR_PAD_LEFT) : '';
        if (strlen($paramNo) > 0) {
            $res = $this->db->query("SELECT 
                    MP.MPAS_NORM AS NORM
                    ,MP.MPAS_NAMA AS NAMA
                    ,MP.MPAS_TMP_LHR AS TEMPAT_LAHIR
                    ,TO_CHAR(MP.MPAS_TGL_LHR,'DD-MM-YYYY') AS TGL_LAHIR
                    ,(CASE WHEN MP.MPAS_GENDER = 'L' THEN 'Laki-laki' WHEN MP.MPAS_GENDER = 'P' THEN 'Perempuan' ELSE '-' END) AS GENDER
                    ,MP.MPAS_ALAMAT AS ALAMAT
                    ,MP.MPAS_NOTELP AS NO_TELP
                    ,TRIM(MP.MPAS_NOIDENT) AS NO_IDENTITAS
                    ,(SELECT MPASIKS_NOPST FROM MST_PASIEN_IKS 
                    WHERE MPASIKS_ID = (SELECT MAX(MPASIKS_ID) FROM MST_PASIEN_IKS WHERE MPASIKS_NOMR = MP.MPAS_NORM AND SUBSTR(REF_CR_BYR_RCB_KD,0,5) = '04.06' AND LENGTH(MPASIKS_NOPST) > 5 )) AS NO_PST
                FROM MST_PASIEN MP
                WHERE MP.MPAS_NORM = '$paramNo' OR MP.MPAS_NOTELP = '$paramNo' OR MPAS_NOIDENT = '$paramNo'")->row();

            if (!empty($res)) {
                $ret['status'] = 1;
                $ret['pasien'] = !empty($res) ? $res : '';
    
                $this->db->select("TKPAS_NOMR AS NORM, to_char(TKPAS_TGL_REG, 'DD-MM-YYYY') as TGL_REG, MINS_NAMA AS INSTALASI", FALSE);
                $this->db->from('TRANS_KUNJ_PASIEN');
                $this->db->join('MST_UNIT_INSTALASI', 'TRANS_KUNJ_PASIEN.MST_UNIT_INSTALASI_MINS_KODE=MST_UNIT_INSTALASI.MINS_KODE');
                $this->db->join('TRANS_STATUS_KUNJ_PASIEN', 'TRANS_KUNJ_PASIEN.TKPAS_NOREG=TRANS_STATUS_KUNJ_PASIEN.TSKPAS_NOREG');
                $this->db->where('TKPAS_NOMR', $res->NORM);
                // $this->db->where('MST_UNIT_INSTALASI_MINS_KODE', $instalasi);
                $this->db->where("TKPAS_ISBATAL",'0');
                $this->db->where("TRANS_KUNJ_PASIEN.REF_PROSEDUR_MASUK_RPM_KODE", '01');
                $this->db->where("TRANS_STATUS_KUNJ_PASIEN.REF_STATUS_KUNJ_KODE_BYR != ", "10"); // status bayar: 10 - LUNAS
                $this->db->where("TRANS_STATUS_KUNJ_PASIEN.REF_STATUS_KUNJ_KODE_BYR != ", "18"); // status bayar: 18 - DITRANSFER
                $ret['registered'] = $this->db->get()->row();

                $sql_sudah_registrasi = "SELECT TO_CHAR(TKPAS_TGL_REG, 'DD-MM-YYYY') as TGL_REG, MINS_NAMA AS INSTALASI
                                    FROM TRANS_KUNJ_PASIEN TKP
                                    JOIN MST_UNIT_INSTALASI MINS ON MINS.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
                                    WHERE TKPAS_NOMR = '$res->NORM'
                                    AND TKP.TKPAS_ISBATAL = '0'
                                    AND TO_CHAR(TKP.TKPAS_TGL_REG,'YYYYMMDD') = TO_CHAR(SYSDATE,'YYYYMMDD')
                                    ORDER BY TKP.TKPAS_ID ASC";
                $ret['registrasi'] = $this->db->query($sql_sudah_registrasi)->row();

                $sql_reservasi = "SELECT COUNT(*) AS TOTAL FROM TRANS_RESERVASI WHERE TRSV_NOMR = '$res->NORM'
                                    AND TRSV_ISBATAL = '0'
                                    AND TO_CHAR(TRSV_TGL_RENCANA,'YYYYMMDD') = TO_CHAR(SYSDATE,'YYYYMMDD')
                                    AND REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
                                    AND REF_CR_RESERVASI_RCR_KODE IN ('04','07')";
                $ret['reservasi'] = $this->db->query($sql_reservasi)->row();
            }
        }
        return $ret;
    }

    public function isHariLibur($tglPraktek, $format = "'DD/MM/YYYY'"){
        $response = array(
            'status' => 1,
            'msg' => ''
        );

        if ($format == "'DD/MM/YYYY'") {
            $tgl_ymd_dash = explode("/", $tglPraktek);
            $tgl_ymd_dash = array_reverse($tgl_ymd_dash);
            $tgl_ymd_dash = implode("-", $tgl_ymd_dash);
            $tglPraktek = $tgl_ymd_dash;
            $format = "'YYYY-MM-DD'";
        }

        $sql = "SELECT MHLN.MHLN_ID, MHLN.MHLN_NAMA_LIBUR
                FROM MST_HARI_LIBUR_NASIONAL MHLN
                WHERE NVL(MHLN_ISAKTIF,'0') = '1'
                AND TO_CHAR(MHLN.MHLN_TANGGAL,$format) = '" . $tglPraktek . "'";

        $dataHari =  $this->db->query($sql);

        if ($dataHari->num_rows() > 0) {
            $response['status'] = 1;
            foreach ($dataHari->result() as $row) {
                $response['msg'] = $row->MHLN_NAMA_LIBUR;
            }
        } else {
            $response['status'] = 0;
            $response['msg'] = '';
        }

        return $response;
    }

    public function getPoliAktif($dataPost){
        $res = array();
        if (!empty($dataPost['tanggal'])) {
            $res['liburan'] = $this->isHariLibur($dataPost['tanggal']);

            $tgl_ymd_dash = explode("/", $dataPost['tanggal']);
            $tgl_ymd_dash = array_reverse($tgl_ymd_dash);
            $tgl_ymd_dash = implode("-", $tgl_ymd_dash);

            $this->db->where("TO_CHAR(TPD.TPDKR_TGL,'YYYY-MM-DD')", "'" . $tgl_ymd_dash . "'", FALSE);

            $datetime = DateTime::createFromFormat('d/m/Y', $dataPost['tanggal']);
            $hari = array('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu');
            $index_hari = $datetime->format('N');

            $where_is_online = (!empty($dataPost['is_online']) && $dataPost['is_online'] == '1') ? "SUBSTR(MINS_KODE,0,2) = '06'" : "SUBSTR(MINS_KODE,0,2) = '01'";

            $where_shift = !empty($dataPost['shift']) ? " AND MINS_JENIS_SHIFT = '" . $dataPost['shift'] . "' " : "";

            $where_shift .= !empty($dataPost['jenis_cara_bayar']) ? " AND (REF_CARA_BAYAR_RCB_KODE_EXC IS NULL OR REF_CARA_BAYAR_RCB_KODE_EXC NOT LIKE '%" . $dataPost['jenis_cara_bayar'] . "%')" : "";

            $where_kode_subspesialis_bpjs = !empty($dataPost['history']->poliRujukan->kode) ? " AND MINS_KODE IN (SELECT MST_INSTALASI_MINS_KODE FROM MAP_POLI_RS_ASKES WHERE MPRSAS_SUB_POLI_ASKES = '".$dataPost['history']->poliRujukan->kode."')" : "";

            $sql = "SELECT SUBSTR(MINS_NAMA,0,1) AS ABJAD, MINS_KODE AS KODE, MINS_NAMA AS NAMA --JAM_PRAKTEK 
                    FROM
                    (
                        (
                        SELECT MUI.MINS_KODE,
                               MUI.MINS_NAMA,
                               MUI.MINS_JENIS_SHIFT,
                               MUI.REF_CARA_BAYAR_RCB_KODE_EXC,
                               TO_CHAR(TPDKR_JAM_AWAL,'HH24:MI')||' s/d '||TO_CHAR(TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_PRAKTEK
                        FROM TRANS_PRAKTEK_DOKTER TPD
                        INNER JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TPD.MST_INSTALASI_MINS_KODE
                        WHERE TO_CHAR(TPD.TPDKR_TGL,'YYYY-MM-DD') = '" . $tgl_ymd_dash . "'
                          AND MUI.MINS_ISAKTIF = '1'
                          AND TPD.REF_STAT_DOK_RSD_KODE = '1' --tidak libur
                        )
                        UNION
                        (
                        SELECT MUI.MINS_KODE,
                               MUI.MINS_NAMA,
                               MUI.MINS_JENIS_SHIFT,
                               MUI.REF_CARA_BAYAR_RCB_KODE_EXC,
                               TO_CHAR(MPDKR_JAM_AWAL,'HH24:MI')||' s/d '||TO_CHAR(MPDKR_JAM_AKHIR,'HH24:MI') AS JAM_PRAKTEK
                        FROM MST_PRAKTEK_DOKTER MPD
                        INNER JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MPD.MST_INSTALASI_MINS_KODE
                        WHERE MPD.MPDKR_HARI = '" . $hari[$index_hari - 1] . "'
                          AND MUI.MINS_ISAKTIF = '1'
                          AND MPD.MPDKR_ISAKTIF = '1'
                        )
                    )MPRAK
                    WHERE $where_is_online
                    $where_shift
                    $where_kode_subspesialis_bpjs
                    GROUP BY MINS_KODE,
                             MINS_NAMA,
                             MINS_JENIS_SHIFT,
                             REF_CARA_BAYAR_RCB_KODE_EXC
                            --  MPRAK.JAM_PRAKTEK
                    ORDER BY MINS_NAMA ASC";

            $res = $this->db->query($sql)->result();
            if (count($res) > 1) {
                foreach ($res as $rkey => $rval) {
                    if ($rval->KODE !== '014401') {
                    	$ret['poliklinik'][] = $rval;
                    }
                }
            } else {
                $ret['poliklinik'] = $res;
            }
        }
        return $ret;
    }

    public function getPoliAktifJKN($dataPost){
        $res = array();
        if (!empty($dataPost['tanggal'])) {
            $res['liburan'] = $this->isHariLibur($dataPost['tanggal']);

            $tgl_ymd_dash = explode("/", $dataPost['tanggal']);
            $tgl_ymd_dash = array_reverse($tgl_ymd_dash);
            $tgl_ymd_dash = implode("-", $tgl_ymd_dash);

            $this->db->where("TO_CHAR(TPD.TPDKR_TGL,'YYYY-MM-DD')", "'" . $tgl_ymd_dash . "'", FALSE);

            $datetime = DateTime::createFromFormat('d/m/Y', $dataPost['tanggal']);
            $hari = array('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu');
            $index_hari = $datetime->format('N');

            $where_is_online = (!empty($dataPost['is_online']) && $dataPost['is_online'] == '1') ? "SUBSTR(MINS_KODE,0,2) = '06'" : "SUBSTR(MINS_KODE,0,2) = '01'";

            $where_shift = !empty($dataPost['shift']) ? " AND MINS_JENIS_SHIFT = '" . $dataPost['shift'] . "' " : "";

            $where_shift .= !empty($dataPost['jenis_cara_bayar']) ? " AND (REF_CARA_BAYAR_RCB_KODE_EXC IS NULL OR REF_CARA_BAYAR_RCB_KODE_EXC NOT LIKE '%" . $dataPost['jenis_cara_bayar'] . "%')" : "";
            
            if (!empty($dataPost['history'])) {
                $date = date_create();
                // for ($i=0; $i < 30; $i++) {
                    // $poli_jkn = $jadwal_kunj_berulang = $poli_kunj_berulang = array();
                    // date_add($date, date_interval_create_from_date_string("1 days"));
                    // $dataPost['tanggal'] = date_format($date, "d/m/Y");
                    $tgl_ymd = date_format($datetime, "Y-m-d");
                    $tgl_dmy_slash = date_format($datetime, "d/m/Y");
                    $hari_en = date_format($datetime, "D");

                    switch($hari_en){
                        case 'Sun':
                            $hari_id = "Minggu";
                        break;
                 
                        case 'Mon':         
                            $hari_id = "Senin";
                        break;
                 
                        case 'Tue':
                            $hari_id = "Selasa";
                        break;
                 
                        case 'Wed':
                            $hari_id = "Rabu";
                        break;
                 
                        case 'Thu':
                            $hari_id = "Kamis";
                        break;
                 
                        case 'Fri':
                            $hari_id = "Jumat";
                        break;
                 
                        case 'Sat':
                            $hari_id = "Sabtu";
                        break;
                        
                        default:
                            $hari_id = "Tidak di ketahui";      
                        break;
                    }
                
                    $sql_poli_jkn = "SELECT
                                        A.*,
                                        TRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) AS NAMA_DOKTER,
                                        MINS.MINS_NAMA AS NAMA_POLI
                                    FROM (
                                        SELECT
                                            MPD.MST_PEG_MPG_KODE AS KODE_PEGAWAI,
                                            MPD.MST_INSTALASI_MINS_KODE AS KODE_INSTALASI,
                                            TO_CHAR(MPD.MPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                                            TO_CHAR(MPD.MPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                                            MPD.MPDKR_KUOTA AS KUOTA,
                                            MPD.MST_DIV_PLY_MDPLY_KODE AS KODE_DIVISI,
                                            MDP.MDPLY_NAMA AS NAMA_DIVISI,
                                            MDP.MDPLY_KODE_JKN AS SUBSPESIALISASI_BPJS
                                        FROM MST_PRAKTEK_DOKTER MPD
                                        JOIN REF_HARI RH ON UPPER(RH.RHARI_NAMA) = UPPER(MPD.MPDKR_HARI)
                                        JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = MPD.MST_DIV_PLY_MDPLY_KODE
                                        WHERE MPD.MPDKR_ISAKTIF = 1
                                        AND RH.RHARI_KODE_DB = TO_CHAR(TO_DATE('".$tgl_ymd_dash."','YYYY-MM-DD'),'D')
                                        AND SYSDATE BETWEEN NVL(MPD.MPDKR_TGL_MULAI,SYSDATE-1) AND NVL(MPD.MPDKR_TGL_AKHIR,SYSDATE+1)
                                        AND MPD.MST_PEG_MPG_KODE IN (
                                        SELECT MDB.MST_PEGAWAI_MPG_KODE FROM MAP_DOKTER_BPJS MDB
                                        WHERE MDB.MDBPJS_ISAKTIF = 1
                                        AND MDB.MDBPJS_SPESIALISASI_BPJS = '".$dataPost['history']->poliRujukan->kode."'
                                        AND MDB.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
                                        GROUP BY MDB.MST_PEGAWAI_MPG_KODE
                                        )
                                        
                                        UNION
                                        
                                        SELECT
                                            TPD.MST_PEG_MPG_KODE AS KODE_PEGAWAI,
                                            TPD.MST_INSTALASI_MINS_KODE AS KODE_INSTALASI, 
                                            TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                                            TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                                            TPD.TPDKR_KUOTA AS KUOTA,
                                            NULL AS KODE_DIVISI,
                                            NULL AS NAMA_DIVISI
                                        FROM TRANS_PRAKTEK_DOKTER TPD
                                        WHERE TO_CHAR(TPD.TPDKR_TGL,'YYYY-MM-DD') = '".$tgl_ymd_dash."'
                                        AND TPD.REF_STAT_DOK_RSD_KODE = 1
                                        AND TPD.MST_PEG_MPG_KODE IN (
                                        SELECT MDB.MST_PEGAWAI_MPG_KODE FROM MAP_DOKTER_BPJS MDB
                                        WHERE MDB.MDBPJS_ISAKTIF = 1
                                        AND MDB.MDBPJS_SPESIALISASI_BPJS = '".$dataPost['history']->poliRujukan->kode."'
                                        AND MDB.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
                                        GROUP BY MDB.MST_PEGAWAI_MPG_KODE
                                        )
                                    ) A
                                    JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = A.KODE_PEGAWAI
                                    JOIN MST_UNIT_INSTALASI MINS ON MINS.MINS_KODE = A.KODE_INSTALASI
                                    WHERE MINS.MINS_KODE LIKE '01%'";
                    $poli_jkn = $this->db->query($sql_poli_jkn)->result_array();

                    if (!empty($poli_jkn)) {
                        foreach ($poli_jkn as $rkey => $rval) {
                            $sql_get_terdaftar = "SELECT COUNT(*) AS TERDAFTAR FROM (
                                        SELECT TRSV_NOMR AS NORM FROM TRANS_RESERVASI
                                            WHERE MST_UNIT_INSTALASI_MINS_KODE = '".$rval['KODE_INSTALASI']."'
                                            AND MST_PEGAWAI_MPG_KODE = '" . $rval['KODE_PEGAWAI'] . "'
                                            AND TRSV_ISBATAL = '0'
                                            AND TO_CHAR(TRSV_TGL_RENCANA, 'YYYY-MM-DD') = '$tgl_ymd'
                                        UNION
                                        SELECT TDP.TDP_NOMR AS NORM FROM TRANS_DIVISI_PASIEN TDP
                                            JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = TDP.MST_DIV_PLY_MDPLY_KODE
                                            WHERE TDP_IS_BATAL = '0'
                                            AND MDP.MST_UNIT_INS_MINS_KODE = '".$rval['KODE_INSTALASI']."'
                                            AND TDP.MST_PEGAWAI_MPG_KODE = '" . $rval['KODE_PEGAWAI'] . "'
                                            AND TO_CHAR(TDP.TDP_TANGGAL_DIRUJUK, 'YYYY-MM-DD') = '".$tgl_ymd_dash."')";
                            $query_get_terdaftar = $this->db->query($sql_get_terdaftar);
                            if ($query_get_terdaftar->num_rows() > 0) {
                                $res2 = $query_get_terdaftar->row_array();
                                $poli_jkn[$rkey]['TERDAFTAR'] = $res2['TERDAFTAR'];
                            }
                        }
                    }

                    $sql_poli_internal = "SELECT MINS.MINS_KODE AS KODE, MINS.MINS_NAMA AS NAMA, MST_DIV_PLY_MDPLY_KODE AS KODE_DIVISI, MDP.MDPLY_NAMA AS NAMA_DIVISI FROM TRANS_RUJUKAN_ANTAR_POLI TRAP
                                    JOIN MST_UNIT_INSTALASI MINS ON MINS.MINS_KODE = TRAP.MST_UNIT_INST_MINS_KODE_ASAL
                                    LEFT JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = MST_DIV_PLY_MDPLY_KODE
                                    WHERE TRAP.TRAP_NOMR = '".$dataPost['history']->peserta->mr->noMR."'
                                    AND TRAP.TRAP_ISBATAL = 0
                                    ORDER BY TRAP_ID DESC";
                    $poli_rujukan_internal = $this->db->query($sql_poli_internal)->row();
                    if (!empty($poli_rujukan_internal->KODE)) {
                        // $jadwal = $this->getDataDokter($poli_rujukan_internal->KODE, $dataPost['tanggal'], $poli_rujukan_internal->KODE_DIVISI);
                        $jadwal = $this->getDataDokter($poli_rujukan_internal->KODE, $dataPost['tanggal']);
                        $array_baru = array();
                        if (!empty($jadwal)) {
                            foreach ($jadwal as $jkey => $jval) {
                                $array_baru[] = array(
                                            'JAM_AKHIR' => $jval['JAM_AKHIR'],
                                            'JAM_AWAL' => $jval['JAM_AWAL'],
                                            'KODE_INSTALASI' => $poli_rujukan_internal->KODE,
                                            'KODE_PEGAWAI' => $jval['MPG_KODE'],
                                            'KUOTA' => $jval['KUOTA'],
                                            'NAMA_DOKTER' => $jval['NAMA_DOKTER'],
                                            'NAMA_POLI' => $poli_rujukan_internal->NAMA,
                                            'KODE_DIVISI' => $jval['KODE_DIVISI'],
                                            'NAMA_DIVISI' => $jval['NAMA_DIVISI'],
                                            'TERDAFTAR' => $jval['TERDAFTAR'],
                                        );
                            }
                        }
                        $poli_jkn = array_merge($poli_jkn,$array_baru);
                    }

                    $sql_poli_kunj_berulang = "SELECT (MPG_GELAR_DEPAN || ' ' || MPG_NAMA || ' ' || MPG_GELAR_BELAKANG) AS NAMA_DOKTER, MINS.MINS_NAMA AS NAMA_POLI, TO_CHAR(TMKBER_TGL_RENC_KUNJ,'YYYY-MM-DD') AS TGL_RENCANA_KUNJUNGAN, MST_UNIT_INST_MINS_KODE AS KODE_INSTALASI, MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI FROM TRANS_MR_KUNJ_BERULANG TMKB
                        JOIN MST_UNIT_INSTALASI MINS ON MINS.MINS_KODE = TMKB.MST_UNIT_INST_MINS_KODE
                        LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMKB.MST_PEGAWAI_MPG_KODE
                        WHERE TMKBER_NOMR = '".$dataPost['history']->peserta->mr->noMR."' ORDER BY TMKBER_ID DESC";
                    $poli_kunj_berulang = $this->db->query($sql_poli_kunj_berulang)->row();
                    if (!empty($poli_kunj_berulang->KODE_INSTALASI)) {
                        $jadwal_kunj_berulang = $this->getDataDokter($poli_kunj_berulang->KODE_INSTALASI, $dataPost['tanggal'], '', $poli_kunj_berulang->KODE_PEGAWAI);
                        if (!empty($jadwal_kunj_berulang)) {
                            $jadwal_kunj_berulang[0]['NAMA_POLI'] = $poli_kunj_berulang->NAMA_POLI;
                        }
                    }

                    $sql_libur = "SELECT MHLN_NAMA_LIBUR AS NAMA_LIBUR FROM MST_HARI_LIBUR_NASIONAL WHERE TRIM(MHLN_TANGGAL) = TO_DATE('".$tgl_ymd_dash."','YYYY-MM-DD') AND MHLN_ISAKTIF = 1";
                    $res_libur = $this->db->query($sql_libur)->row();
                    $keterangan_libur = !empty($res_libur->NAMA_LIBUR) ? 'Libur '.$res_libur->NAMA_LIBUR : '';

                    $res['poliklinik']['data'] = $poli_jkn;
                    $res['poliklinik']['tgl'] = $tgl_ymd;
                    $res['poliklinik']['hari'] = $hari_id;
                    $res['poliklinik']['tgl_dmy_slash'] = $tgl_dmy_slash;
                    $res['poliklinik']['keterangan_libur'] = $keterangan_libur;
                    $res['data_kunj_berulang'] = $poli_kunj_berulang;
                // }
            }
        }
        return $res;
    }

    public function getDataDokterJKN($params)
    {
        $mst_instalasi_mins_kode = !empty($params['instalasi']) ? $params['instalasi'] : '';
        $tanggal = !empty($params['tanggal']) ? $params['tanggal'] : '';
        $kode_divisi = !empty($params['kode_divisi']) ? $params['kode_divisi'] : '';
        $kode_dokter = !empty($params['kode_dokter']) ? $params['kode_dokter'] : '';

        $tgl_ymd_dash = explode("/", $tanggal);
        $tgl_ymd_dash = array_reverse($tgl_ymd_dash);
        $tgl_ymd_dash = implode("-", $tgl_ymd_dash);

        $sql = "SELECT PEGAWAI.*, MDP.MDPLY_NAMA AS NAMA_DIVISI FROM
                (
                    SELECT
                        (CASE WHEN B.NAMA IS NULL THEN SUBSTR(A.MPG_NAMA,0,1) ELSE SUBSTR(B.MPG_NAMA,0,1) END) AS ABJAD,
                        (CASE WHEN B.NAMA IS NULL THEN A.NAMA ELSE B.NAMA END) AS NAMA,
                        (CASE WHEN B.MST_PEG_MPG_KODE IS NULL THEN A.MST_PEG_MPG_KODE ELSE B.MST_PEG_MPG_KODE END) AS KODE,
                        (CASE WHEN A.JAM_AWAL IS NULL THEN B.JAM_AWAL ELSE A.JAM_AWAL END) AS JAM_AWAL,
                        (CASE WHEN A.JAM_AKHIR IS NULL THEN B.JAM_AKHIR ELSE A.JAM_AKHIR END) AS JAM_AKHIR,
                        (CASE WHEN A.KUOTA IS NULL THEN B.KUOTA ELSE A.KUOTA END) AS KUOTA,
                        NVL((CASE WHEN A.KUOTA_ONLINE IS NULL THEN B.KUOTA_ONLINE ELSE A.KUOTA_ONLINE END),0) AS KUOTA_ONLINE,
                        (CASE WHEN A.SHIFT IS NULL THEN B.SHIFT ELSE A.SHIFT END) AS SHIFT,
                        B.KODE_DIVISI
                    FROM (
                        SELECT
                            MPG_NAMA,
                            (MPG_GELAR_DEPAN || ' ' || MPG_NAMA || ' ' || MPG_GELAR_BELAKANG) AS NAMA,
                            TPD.MST_PEG_MPG_KODE,
                            TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                            TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                            TPD.TPDKR_KUOTA AS KUOTA,
                            TPD.TPDKR_KUOTA_ONLINE AS KUOTA_ONLINE,
                            NVL(TPD.TPDKR_SHIFT,1) AS SHIFT
                        FROM TRANS_PRAKTEK_DOKTER  TPD
                        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = 1
                        WHERE TO_CHAR(TPDKR_TGL,'YYYY-MM-DD') = '$tgl_ymd_dash'
                        AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                    ) A
                    RIGHT JOIN
                    (
                        SELECT
                            MPG_NAMA,
                            (MPG_GELAR_DEPAN || ' ' || MPG_NAMA || ' ' || MPG_GELAR_BELAKANG) AS NAMA, 
                            MPD.MST_PEG_MPG_KODE,
                            TO_CHAR(MPD.MPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                            TO_CHAR(MPD.MPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR, 
                            MPD.MPDKR_KUOTA AS KUOTA,
                            MPD.MPDKR_KUOTA_ONLINE AS KUOTA_ONLINE,
                            MPD.MST_DIV_PLY_MDPLY_KODE AS KODE_DIVISI,
                            MPD.MPDKR_SHIFT AS SHIFT
                        FROM MST_PRAKTEK_DOKTER MPD
                        JOIN REF_HARI RH ON RH.RHARI_NAMA = UPPER(MPD.MPDKR_HARI)
                        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = 1
                        WHERE MPD.MPDKR_ISAKTIF = 1
                        AND TO_CHAR(TO_DATE('$tgl_ymd_dash', 'YYYY-MM-DD'), 'D') = RH.RHARI_KODE_DB
                        AND TO_DATE('$tgl_ymd_dash', 'YYYY-MM-DD') BETWEEN NVL(MPD.MPDKR_TGL_MULAI,TO_DATE('20210101','YYYYMMDD')) AND NVL(MPD.MPDKR_TGL_AKHIR,SYSDATE+90)
                        AND MPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                        MINUS
                        SELECT
							MPG_NAMA,
                            (MPG_GELAR_DEPAN || ' ' || MPG_NAMA || ' ' || MPG_GELAR_BELAKANG) AS NAMA,
                            TPD.MST_PEG_MPG_KODE,
                            TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                            TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                            NVL(TPD.TPDKR_KUOTA,0) AS KUOTA,
                            NVL(TPD.TPDKR_KUOTA_ONLINE,0) AS KUOTA_ONLINE,
                            (SELECT MST_DIV_PLY_MDPLY_KODE FROM MST_PRAKTEK_DOKTER WHERE MST_PEG_MPG_KODE = MP.MPG_KODE AND MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode' AND MPDKR_ISAKTIF = 1 AND ROWNUM = 1) AS KODE_DIVISI,
                            NVL(TPD.TPDKR_SHIFT,1) AS SHIFT
                        FROM TRANS_PRAKTEK_DOKTER  TPD
                        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = 1
                        WHERE TO_CHAR(TPDKR_TGL,'YYYY-MM-DD') = '$tgl_ymd_dash'
                        AND TPD.REF_STAT_DOK_RSD_KODE IN (2,3)
                        AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                    ) B
                    ON A.MST_PEG_MPG_KODE = B.MST_PEG_MPG_KODE AND A.SHIFT = B.SHIFT
                    UNION
                    SELECT
                        SUBSTR(MPG_NAMA,0,1) AS ABJAD,
                        (MPG_GELAR_DEPAN || ' ' || MPG_NAMA || ' ' || MPG_GELAR_BELAKANG) AS NAMA,
                        TPD.MST_PEG_MPG_KODE,
                        TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                        TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                        NVL(TPD.TPDKR_KUOTA,0) AS KUOTA,
                        NVL(TPD.TPDKR_KUOTA_ONLINE,0) AS KUOTA_ONLINE,
                        NVL(TPD.TPDKR_SHIFT,1) AS SHIFT,
                        (SELECT MST_DIV_PLY_MDPLY_KODE FROM MST_PRAKTEK_DOKTER WHERE MST_PEG_MPG_KODE = MP.MPG_KODE AND MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode' AND MPDKR_ISAKTIF = 1 AND ROWNUM = 1) AS KODE_DIVISI
                    FROM TRANS_PRAKTEK_DOKTER  TPD
                    JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = 1
                    WHERE TO_CHAR(TPDKR_TGL,'YYYY-MM-DD') = '$tgl_ymd_dash'
                    AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                    AND TPD.REF_STAT_DOK_RSD_KODE = 1
                    UNION
                    SELECT
						SUBSTR(MP2.MPG_NAMA,0,1) AS ABJAD,
                        (MP2.MPG_GELAR_DEPAN || ' ' || MP2.MPG_NAMA || ' ' || MP2.MPG_GELAR_BELAKANG) || '<br>digantikan<br>' || (MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG) AS NAMA,
                        TPD.MST_PEG_MPG_KODE_GANTI,
                        TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                        TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                        NVL(TPD.TPDKR_KUOTA,0) AS KUOTA,
                        NVL(TPD.TPDKR_KUOTA_ONLINE,0) AS KUOTA_ONLINE,
                        NVL(TPD.TPDKR_SHIFT,1) AS SHIFT,
                        (SELECT MST_DIV_PLY_MDPLY_KODE FROM MST_PRAKTEK_DOKTER WHERE MST_PEG_MPG_KODE = TPD.MST_PEG_MPG_KODE
                         AND MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode' AND MPDKR_ISAKTIF = 1 AND ROWNUM = 1) AS KODE_DIVISI
                    FROM TRANS_PRAKTEK_DOKTER  TPD
                    JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE_GANTI AND MP.MPG_ISAKTIF = 1
                    JOIN MST_PEGAWAI MP2 ON MP2.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP2.MPG_ISAKTIF = 1
                    WHERE TO_CHAR(TPDKR_TGL,'YYYY-MM-DD') = '$tgl_ymd_dash'
                    AND TPD.REF_STAT_DOK_RSD_KODE = 3
                    AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                    MINUS
                    SELECT
                        SUBSTR(MPG_NAMA,0,1) AS ABJAD,
                        (MPG_GELAR_DEPAN || ' ' || MPG_NAMA || ' ' || MPG_GELAR_BELAKANG) AS NAMA,
                        TPD.MST_PEG_MPG_KODE,
                        TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                        TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                        NVL(TPD.TPDKR_KUOTA,0) AS KUOTA,
                        NVL(TPD.TPDKR_KUOTA_ONLINE,0) AS KUOTA_ONLINE,
                        NVL(TPD.TPDKR_SHIFT,1) AS SHIFT,
                        (SELECT MST_DIV_PLY_MDPLY_KODE FROM MST_PRAKTEK_DOKTER WHERE MST_PEG_MPG_KODE = MP.MPG_KODE AND MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode' AND MPDKR_ISAKTIF = 1 AND ROWNUM = 1) AS KODE_DIVISI
                    FROM TRANS_PRAKTEK_DOKTER  TPD
                    JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = 1
                    WHERE TO_CHAR(TPDKR_TGL,'YYYY-MM-DD') = '$tgl_ymd_dash'
                    AND TPD.REF_STAT_DOK_RSD_KODE IN (2,3)
                    AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                ) PEGAWAI
                INNER JOIN TRANS_SIP_DOKTER TSD ON TSD.MST_PEGAWAI_MPG_KODE = PEGAWAI.KODE AND TSD.TSD_IS_AKTIF = 1 AND to_date('$tgl_ymd_dash', 'YYYY-MM-DD') BETWEEN TSD.TSD_TGL_AWAL AND TSD.TSD_TGL_AKHIR
                LEFT JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = PEGAWAI.KODE_DIVISI
                WHERE PEGAWAI.KODE_DIVISI IS NOT NULL";
        if (!empty($kode_divisi)) {
            $sql .= " AND PEGAWAI.KODE_DIVISI = '".$kode_divisi."'";
        }
        if (!empty($kode_dokter)) {
            $sql .= " AND PEGAWAI.MPG_KODE = '".$kode_dokter."'";
        }
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $res = $query->result_array();

            $tanggal_yyyymmdd = explode("/", $tanggal);
            $tanggal_yyyymmdd = array_reverse($tanggal_yyyymmdd);
            $tanggal_yyyymmdd = implode("-", $tanggal_yyyymmdd);

            foreach ($res as $rkey => $rval) {
                $sql2 = "SELECT COUNT(*) AS TERDAFTAR FROM (
                            SELECT TRSV_NOMR AS NORM FROM TRANS_RESERVASI
                                WHERE MST_UNIT_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                                AND MST_PEGAWAI_MPG_KODE = '" . $rval['MPG_KODE'] . "'
                                AND TRSV_ISBATAL = '0'
                                AND TO_CHAR(TRSV_TGL_RENCANA, 'YYYY-MM-DD') = '$tanggal_yyyymmdd'
                            UNION
                            SELECT TDP.TDP_NOMR AS NORM FROM TRANS_DIVISI_PASIEN TDP
                                JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = TDP.MST_DIV_PLY_MDPLY_KODE
                                WHERE TDP_IS_BATAL = '0'
                                AND MDP.MST_UNIT_INS_MINS_KODE = '$mst_instalasi_mins_kode'
                                AND TDP.MST_PEGAWAI_MPG_KODE = '" . $rval['MPG_KODE'] . "'
                                AND TO_CHAR(TDP.TDP_TANGGAL_DIRUJUK, 'YYYY-MM-DD') = '$tanggal_yyyymmdd')";
                $query2 = $this->db->query($sql2);
                if ($query->num_rows() > 0) {
                    $res2 = $query2->row_array();
                    $res[$rkey]['TERDAFTAR'] = $res2['TERDAFTAR'];
                }
            }

            return $res;
        } else {
            return array();
        }
    }
    
	// ES
	public function getHariLiburByBulan($bulan, $isLiburPly = 1)
	{  
		$this->db->select("
			MHLN.MHLN_ID, 
			TO_CHAR(MHLN.MHLN_TANGGAL, 'DD') AS HARI,
			TO_CHAR(MHLN.MHLN_TANGGAL, 'DD-MM-YYYY') AS TANGGAL,
			MHLN.MHLN_NAMA_LIBUR AS KETERANGAN
		"); 

		$this->db->from("MST_HARI_LIBUR_NASIONAL MHLN");
		$this->db->where("NVL(MHLN_ISAKTIF, '0') =", '1');
		$this->db->where("NVL(MHLN_IS_LIBUR_PLY, '1') =", $isLiburPly);
		
		if(!empty($bulan)) $this->db->where("TO_CHAR(MHLN.MHLN_TANGGAL, 'MM-YYYY') =", $bulan);

		$this->db->order_by("MHLN.MHLN_ID");
		
		$query = $this->db->get();
		$res = $query->result();
		return $res;
	}

	public function getTindakanTerjadwal($params)
	{
        $res = array(
            'status' => 1,
            'msg' => '',
            'data' =>  []
        );


        try{
            $tindakanKode = $params["tindakanKode"];
            $isChatlab = $params["isChatlab"];
            $this->db->select('
                STRST_KODE AS "strstKode",
                STRST_KUOTA AS "kuotaUtama",
                RJTRT.RJTRST_KODE AS "jenisTindakanTerjadwal" ,
                RJTRT.RJTRST_NAMA AS "jenisTindakanTerjadwalNama"
            ');
            
            $this->db->from("SET_TINDAKAN_RS_TERJADWAL STRST");
            $this->db->join('REF_JENIS_TIND_RS_TERJADWAL RJTRT', 'RJTRT.RJTRST_KODE = STRST.REF_JNS_TIND_RS_JDW_RJTRST_KOD');
            $this->db->where("STRST_IS_AKTIF", '1');
            
            if(!empty($tindakanKode)) $this->db->where("STRST_KODE", $tindakanKode);
            if($isChatlab == 1) $this->db->where("CAST(RJTRT.RJTRST_KODE AS INT) IN (". implode(",", RJTRST_CHATLAB) .")");       

            $this->db->order_by('STRST_KODE');
            
            $query = $this->db->get();
            // // // pr($this->db->last_query());
            if ($query->num_rows() > 0) {
                $jadwalTindakanHari = $query->result(); 
                $groupHari = $this->getTindakanTerjadwalHariGroup(); 
              
                foreach ( $jadwalTindakanHari as $rkey => $item) {
                    $item->jadwalHari = $this->getTindakanTerjadwalHari(["tindakanKode" => $item->strstKode, "isChatlab" => $isChatlab]);
                }
                
                $res['data']['jadwalTindakanHari'] = $jadwalTindakanHari;
                $res['data']['groupHari'] = $jadwalTindakanHari; 
            }else{
                $res['status'] = 0;      
                $res['msg'] = "Data tidak ditemukan";
            }
            
        } catch (Exception $e) {
            $res['status'] = 0;      
            $res['msg'] = $e->getMessage();         
        }

		return $res;
	}

	public function getTindakanTerjadwalHari($params)
	{
        $res = false;
        $tindakanKode = $params["tindakanKode"];
        $isChatlab = $params["isChatlab"];
		$this->db->select('
            STRSTH_KODE AS "kode",
            SET_TIND_RS_TERJDW_STRST_KODE AS "strstKode",
            STRSTH_NAMA_HARI AS "hari",
            STRSTH_KUOTA AS "kuota",
            STRSTH_STATUS_SETTING AS "statusSetting",
            STRSTH_NO_URUT_AWAL AS "noUrutAal",
            STRSTH_JML_TIND_PERJAM AS "jmlTindPerJam",
            REF_HARI_RHARI_KODE AS "rHariKode",
            RJTRT.RJTRST_KODE AS "jenisTindakanTerjadwal" ,
            RJTRT.RJTRST_NAMA AS "jenisTindakanTerjadwalNama"
		');
		
		$this->db->from("SET_TIND_RS_TERJADWAL_HARI STRTH");
        $this->db->join('SET_TINDAKAN_RS_TERJADWAL STRST', 'STRST.STRST_KODE = STRTH.SET_TIND_RS_TERJDW_STRST_KODE');
        $this->db->join('REF_JENIS_TIND_RS_TERJADWAL RJTRT', 'RJTRT.RJTRST_KODE = STRST.REF_JNS_TIND_RS_JDW_RJTRST_KOD');
		$this->db->where("STRST_IS_AKTIF", '1');
		$this->db->where("STRSTH_ISAKTIF", '1');
		
		if(!empty($tindakanKode)) $this->db->where("SET_TIND_RS_TERJDW_STRST_KODE", $tindakanKode);
		if($isChatlab == 1) $this->db->where("CAST(STRST.REF_JNS_TIND_RS_JDW_RJTRST_KOD AS INT) IN (". implode(",", RJTRST_CHATLAB) .")");       
 
		$this->db->order_by('SET_TIND_RS_TERJDW_STRST_KODE, REF_HARI_RHARI_KODE');
		
		$query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            $res = $query->result();
        }
		return $res;
	}

	public function getTindakanTerjadwalHariGroup()
	{
        $res = false;
		$this->db->select('
            STRSTH_NAMA_HARI AS "hari",
            REF_HARI_RHARI_KODE AS "rHariKode"
		');
		
		$this->db->from("SET_TIND_RS_TERJADWAL_HARI STRTH");
        $this->db->join('SET_TINDAKAN_RS_TERJADWAL STRST', 'STRST.STRST_KODE = STRTH.SET_TIND_RS_TERJDW_STRST_KODE');
        $this->db->join('REF_JENIS_TIND_RS_TERJADWAL RJTRT', 'RJTRT.RJTRST_KODE = STRST.REF_JNS_TIND_RS_JDW_RJTRST_KOD');
		$this->db->where("STRST_IS_AKTIF", '1');
		$this->db->where("STRSTH_ISAKTIF", '1');
		
		$this->db->group_by('
                STRSTH_NAMA_HARI,
                REF_HARI_RHARI_KODE
            ');
		$this->db->order_by('REF_HARI_RHARI_KODE');
		
		$query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            $res = $query->result();
        }
		return $res;
	}

}
 