<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Donor_darah_model extends MY_Model
{
    function __construct()
    {
        parent::__construct();
    }

    function add_request_donor_darah($params)
    {
        try {
            $this->db->trans_begin();

            // Normalise optional numeric / tanggal field values (trim + empty => NULL)
            $trdd_tanggal_lahir      = isset($params['trdd_tanggal_lahir']) ? trim($params['trdd_tanggal_lahir']) : null;
            $trdd_tgl_donor_terakhir = isset($params['trdd_tgl_donor_terakhir']) ? trim($params['trdd_tgl_donor_terakhir']) : null;
            $trdd_tanggal_rencana    = isset($params['trdd_tanggal_rencana']) ? trim($params['trdd_tanggal_rencana']) : null;
            $trdd_bb                 = isset($params['trdd_bb']) ? trim($params['trdd_bb']) : null;
            $trdd_tb                 = isset($params['trdd_tb']) ? trim($params['trdd_tb']) : null;
            $trdd_donor_ke           = isset($params['trdd_donor_ke']) ? trim($params['trdd_donor_ke']) : null;
            $trans_agenda_id         = isset($params['trans_agenda_uptd_taum_id']) ? trim($params['trans_agenda_uptd_taum_id']) : null;
            $trdd_no_antrian         = isset($params['trdd_no_antrian_kegiatan']) ? trim($params['trdd_no_antrian_kegiatan']) : null;

            $trdd_tanggal_lahir      = ($trdd_tanggal_lahir === '') ? null : $trdd_tanggal_lahir;
            $trdd_tgl_donor_terakhir = ($trdd_tgl_donor_terakhir === '') ? null : $trdd_tgl_donor_terakhir;
            $trdd_tanggal_rencana    = ($trdd_tanggal_rencana === '') ? null : $trdd_tanggal_rencana;
            $trdd_bb                 = ($trdd_bb === '') ? null : $trdd_bb;
            $trdd_tb                 = ($trdd_tb === '') ? null : $trdd_tb;
            $trdd_donor_ke           = ($trdd_donor_ke === '') ? null : $trdd_donor_ke;
            $trans_agenda_id         = ($trans_agenda_id === '') ? null : $trans_agenda_id;
            $trdd_no_antrian         = ($trdd_no_antrian === '') ? null : $trdd_no_antrian;

            // Pre-generate id using PostgreSQL sequence via base helper
            $TRDD_ID = $this->pg_get_sequence('sc_trans_request_donor_darah');
            $this->db->set('trdd_id', $TRDD_ID);
            $this->db->set('trdd_tgl_request', 'NOW()', false);
            $this->db->set('trdd_status_pendonor', $params['trdd_status_pendonor']);
            $this->db->set('trdd_no_ident', $params['trdd_no_ident']);
            $this->db->set('trdd_nama', $params['trdd_nama']);
            $this->db->set('trdd_gender', $params['trdd_gender']);
            $this->db->set('trdd_tempat_lahir', $params['trdd_tempat_lahir']);
            $this->setNullableTimestamp('trdd_tanggal_lahir', $trdd_tanggal_lahir);
            $this->db->set('ref_agama_rag_kode', $params['ref_agama_rag_kode']);
            $this->db->set('trdd_nama_alamat', $params['trdd_nama_alamat']);
            $this->db->set('trdd_rt', $params['trdd_rt']);
            $this->db->set('trdd_rw', $params['trdd_rw']);
            $this->db->set('ref_propinsi_rpr_kode', $params['ref_propinsi_rpr_kode']);
            $this->db->set('ref_kotakab_rko_kode', $params['ref_kotakab_rko_kode']);
            $this->db->set('ref_kecamatan_rkc_kode', $params['ref_kecamatan_rkc_kode']);
            $this->db->set('ref_kelurahan_rkl_kode', $params['ref_kelurahan_rkl_kode']);
            $this->setNullable('trdd_bb', $trdd_bb);
            $this->setNullable('trdd_tb', $trdd_tb);
            $this->setNullableTimestamp('trdd_tgl_donor_terakhir', $trdd_tgl_donor_terakhir);
            $this->setNullableTimestamp('trdd_tanggal_rencana', $trdd_tanggal_rencana);
            $this->db->set('trdd_tempat_donor_terakhir', $params['trdd_tempat_donor_terakhir']);
            $this->setNullable('trdd_donor_ke', $trdd_donor_ke);
            $this->db->set('trdd_no_kartu_donor', $params['trdd_no_kartu_donor']);
            $this->db->set('ref_pekerjaan_rpk_kode', $params['ref_pekerjaan_rpk_kode']);
            $this->db->set('trdd_telp', $params['trdd_telp']);
            $this->db->set('ref_goldar_rgd_kode', $params['ref_goldar_rgd_kode']);
            //$this->db->set('TRANS_KEGIATAN_UPTD_TKU_ID', $params['TRANS_KEGIATAN_UPTD_TKU_ID']);
            $this->setNullable('trans_agenda_uptd_taum_id', $trans_agenda_id);
            $this->setNullable('trdd_no_antrian_kegiatan', $trdd_no_antrian);
            $this->db->set('trdd_insertdate', 'NOW()', false);
            $this->db->set('trdd_userinsert', 1);
            $this->db->set('trdd_lastupdate', 'NOW()', false);
            $this->db->set('trdd_userupdate', 1);
            $this->db->insert('trans_request_donor_darah');
            $TIP_ID = '';
            foreach ($params['isian_pasien'] as $key => $value) {
                $TIP_ID = $this->pg_get_sequence('sc_trans_isian_pasien');
                $data_isian[] = [
                    'tip_id' => $TIP_ID,
                    'trans_req_donor_darah_trdd_id' => $TRDD_ID,
                    'mst_tab_utm_mtu_kode' => $value['mtu_kode'],
                    'mst_kat_emr_mkemr_kode' => $value['mkemr_kode'],
                    'mst_isian_mis_kode' => $value['mis_kode'],
                    'tip_urutan_isian' => $value['mik_nourut'],
                    'tip_value' => $value['TIP_VALUE'],
                    'tip_userupdate' => 1,
                ];
            }

            $this->db->insert_batch('trans_isian_pasien', $data_isian);

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                return 0;
            } else {
                $this->db->trans_commit();
                return 1;
            }
        } catch (Exception $ex) {
            throw new Exception('Donor_darah_model model : Error in add_request_donor_darah function - ' . $ex);
        }
    }

    /**
     * Helper untuk set kolom yang boleh NULL (angka / varchar).
     * Jika $value null atau string kosong, akan di-set menjadi NULL di PostgreSQL.
     */
    private function setNullable($field, $value)
    {
        if ($value === null || $value === '') {
            $this->db->set($field, 'NULL', false);
        } else {
            $this->db->set($field, $value);
        }
    }

    /**
     * Helper untuk set kolom timestamp yang boleh NULL.
     * Menggunakan format 'DD-MM-YYYY HH24:MI:SS' seperti input form.
     */
    private function setNullableTimestamp($field, $value)
    {
        if ($value === null || $value === '') {
            $this->db->set($field, 'NULL', false);
        } else {
            $this->db->set(
                $field,
                "to_timestamp('" . $value . "', 'DD-MM-YYYY HH24:MI:SS')",
                false
            );
        }
    }

    function get_nomor_antrian_kegiatan($TAUM_ID, $TRDD_TANGGAL_RENCANA)
    {
        $date = date('d-m-Y', strtotime($TRDD_TANGGAL_RENCANA));
        $sql = "select trdd_no_antrian_kegiatan
                from trans_request_donor_darah
                where trdd_no_antrian_kegiatan is not null
                  and trdd_tanggal_rencana::date = to_date(?, 'DD-MM-YYYY')
                  and trans_agenda_uptd_taum_id = ?
                order by
                  substring(trdd_no_antrian_kegiatan from '^[^0-9]*') nulls first,
                  cast(substring(trdd_no_antrian_kegiatan from '[0-9]+') as integer) desc
                limit 1";
        $query = $this->db->query($sql, [$date, $TAUM_ID]);
        return $query->result_array();
    }

    function get_pendonor_history($no_ident, $now = '', $kelompok_donor_darah = '1')
    {
        if (empty($now)) {
            $now = time();
        } else {
            $now = $now / 1000;
        }
        $plan_date = date("Y-m-d", substr($now, 0, 10));
        $data = $this->db_get_data_donor_by_id($no_ident, $plan_date, $kelompok_donor_darah);

        if (!empty($data)) {
            if (!$this->allow_register($no_ident)) {
                $response['msg'] = 'Satu pendonor tidak boleh diregistrasikan berulang pada hari yang sama.';
                $response['status'] = false;
                $response['validation_error'] = true;
                return $response;
            }

            if (!empty($data['tglLahir'])) {
                $tglLahir = $data['tglLahir'];
                $exp = explode("-", $tglLahir);
                if (!empty($exp[0]) && !empty($exp[1]) && !empty($exp[2])) {
                    $tglLahir = mktime(0, 0, 0, $exp[1], $exp[0], $exp[2] + 17);
                    $today = mktime(0, 0, 0, date('m'), date('d'), date('Y'));
                    if ($today - $tglLahir < 0) {
                        $response['msg'] = 'Pendonor belum berumur 17 tahun. Registrasi tidak dapat dilanjutkan.';
                        $response['status'] = false;
                        $response['validation_error'] = true;
                        return $response;
                    }
                }
            }

            $response['time'] = $now;
            $response['data'] = $data;
            $response['status'] = true;
            $response['validation_error'] = false;
            return $response;
        } else {
            $response['msg'] = '';
            $response['validation_error'] = false;
            $response['status'] = false;
            return $response;
        }
    }

    public function get_riyawat_req_donor($no_ident)
    {
        // PostgreSQL version
        $sql = "
            select r.*
            from trans_request_donor_darah r
            left join trans_med_check_pendonor m
              on r.trdd_id = m.trans_req_donor_darah_trdd_id
            where r.trdd_no_ident = ?
              and r.trdd_tanggal_rencana::date >= current_date
              and (m.tmcp_status_diterima is null or m.tmcp_status_diterima <> 1)
            order by cast(r.trdd_id as integer) desc";

        $query = $this->db->query($sql, [$no_ident]);
        return $query->row_array();
    }

    public function allow_register($no_ident)
    {
        $dataDonor = $this->db_get_donor_by_id_today($no_ident);

        if ($dataDonor->num_rows() > 0) {
            return false;
        } else {
            return true;
        }
    }

    function db_get_donor_by_id_today($no_ident)
    {
        // PostgreSQL version
        $sql = "
            select *
            from trans_med_check_pendonor tmcp
            left join mst_pendonor_darah mpd
              on tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu
            where tmcp.tmcp_tgl_registrasi::date = current_date
              and mpd.mpd_noident = ?";
        $query = $this->db->query($sql, [$no_ident]);
        return $query;
    }

    public function db_get_data_donor_by_id($no_ident, $now, $kelompok_donor_darah)
    {
        $jenis_agenda = $this->get_jenis_agenda_donor($kelompok_donor_darah);
        $kode_jenis_agenda = $jenis_agenda['JENIS_AGENDA'];

        if ($kode_jenis_agenda == '3') {
            $strApheresis = ' and sub_tmcp.tmcp_status_apheresis = \'1\' ';
        } else {
            $strApheresis = ' and sub_tmcp.tmcp_status_apheresis != \'1\' ';
        }
        // Filter pendonor berdasarkan noident menggunakan parameter binding
        $where = 'where mpd_noident = ?';
        $sql   = $this->sql_data_donor_registrasi($where, $now, $strApheresis);

        $query = $this->db->query($sql, [$no_ident]);

        return $query->row_array();
    }

    public function db_get_data_donor_by_tipe($no_ident, $now, $tipe)
    {
        if ($tipe == 'apheresis') {
            $strApheresis = ' and sub_tmcp.tmcp_status_apheresis = \'1\' ';
        } else {
            $strApheresis = ' and sub_tmcp.tmcp_status_apheresis != \'1\' ';
        }
        $where = 'where mpd_noident = ?';
        $sql   = $this->sql_data_donor_registrasi($where, $now, $strApheresis);
        $query = $this->db->query($sql, [$no_ident]);

        return $query->row_array();
    }

    public function sql_data_donor_registrasi($strWhere, $now, $strApheresis)
    {
        // PostgreSQL version
        $sql =
            '
                select
                    mpd_no_kartu as "noKartu"
                    ,initcap(mpd_nama_pendonor) as "namaDonor"
                    ,to_char(mpd_tgldaftar, \'DD-MM-YYYY\') as "tglDaftar"
                    ,to_char(mpd_tgldaftar, \'YYYY-MM-DD\') as "sortTglDaftar"
                    ,mpd_userdaftar as "userDaftar"
                    ,initcap(mpd_tmp_lhr) as "tempatLahir"
                    ,to_char(mpd_tgl_lhr, \'DD-MM-YYYY\') as "tglLahir"
                    ,to_char(mpd_tgl_lhr, \'YYYY-MM-DD\') as "sortTglLahir"
                    ,(
                        extract(YEAR from age(now(), mpd_tgl_lhr)) || \' th\'
                        || \' \' || extract(MONTH from age(now(), mpd_tgl_lhr)) || \' bl\'
                        || \' \' || extract(DAY from age(now(), mpd_tgl_lhr)) || \' hari\'
                    ) as "umur"
                    ,to_char(mpd_tgl_lhr, \'DD-MM-YYYY\') || \' / \' ||
                    (
                        extract(YEAR from age(now(), mpd_tgl_lhr)) || \' th\'
                        || \' \' || extract(MONTH from age(now(), mpd_tgl_lhr)) || \' bl\'
                        || \' \' || extract(DAY from age(now(), mpd_tgl_lhr)) || \' hari\'
                    ) as "tglLahirUmur"
                    ,upper(mpd_gender) as "jenisKelamin"
                    ,mpd_notelp as "noHp"
                    ,mpd_noident as "noIdentitas"
                    ,mpd_status_wni as "statusWargaNegara"
                    ,initcap(mpd_alamat) as "alamat"
                    ,mpd_rt as "rt"
                    ,mpd_rw as "rw"
                    ,mst_pegawai_mpg_kode_petugas as "namapegawai"
                    ,mpd_file_photo as "filephoto"
                    ,mpd_kodepos as "kodePos"
                    ,mpd.ref_goldar_rgd_kode  as  "golonganDarahKode"
                    ,mpd_rhesus  as  "rhesusKode"
                    ,rg.rgd_nama  as  "golonganDarahNama"
                    ,ref_negara_rne_kode as "negaraKode"
                    ,ref_propinsi_rpr_kode as "propinsiKode"
                    ,ref_kotakab_rko_kode as "kotaKode"
                    ,ref_kecamatan_rkc_kode as "kecamatanKode"
                    ,ref_kelurahan_rkl_kode as "kelurahanKode"
                    ,ref_pekerjaan_rpk_kode as "pekerjaanKode"
                    ,mpd_lastupdate as "lastUpdate"
                    ,mpd_userupdate as "userUpdate"
                    ,tmcp.tmcp_id "trIdPeriksaDarah"
                    ,to_char(tmcp_tgl_med_check, \'DD-MM-YYYY HH24:MI:SS\') as "tglCheckUp"
                    ,to_char(tmcp_tgl_med_check, \'YYYY-MM-DD HH24:MI:SS\') as "sortTglCheckUp"
                    ,to_char(tmcp_tgl_registrasi, \'DD-MM-YYYY HH24:MI:SS\') as "tglRegKunjungan"
                    ,to_char(tmcp_tgl_registrasi, \'YYYY-MM-DD HH24:MI:SS\') as "sortTglRegKunjungan"
                    ,to_char(tmcp.tmcp_tgl_donasi_terakhir, \'DD-MM-YYYY\') as "tglDonasiTerakhir"
                    ,tmcp.tmcp_donasi_ke as "donasiKe"
                    ,case when tmcp.tmcp_donasi_ke is null or tmcp.tmcp_donasi_ke = 0 then 1 else tmcp.tmcp_donasi_ke end as "donasiKeForWaBlast"
                    ,tmcp.tmcp_uptd_muptd_kode as "tempatDonasiTerakhirKode"
                    ,tmcp.mst_kel_donor_drh_mkdd_kd as "kelompokDonorDarahKode"
                    ,tmcp.tmcp_bb as "beratBadan"
                    ,tmcp.tmcp_tb as "tinggiBadan"
                    ,tmcp.tmcp_hb as "hb"
                    ,tmcp.tmcp_tekanan_darah_atas as "sistole"
                    ,tmcp.tmcp_tekanan_darah_bawah as "diastole"
                    ,tmcp.tmcp_jenis_donor as "jenisDonor"
                    ,tmcp.tmcp_is_luar_rs as "isLuarRs"
                    ,tmcp.tmcp_norm as "noRmPasien"
                    ,tmcp.tmcp_nama_pasien as "namaPasien"
                    ,tmcp.tmcp_nama_rs as "rsPenerima"
                    ,tmcp.ref_goldar_rgd_kode as "golonganDarahPeriksaKode"
                    ,tmcp.tmcp_rhesus as "rhesus"
                    ,tmcp.tmcp_status_diterima as "statusDiterimaKode"
                    ,case when tmcp.tmcp_status_diterima is not null then
                            (case when tmcp.tmcp_status_diterima = \'1\' then
                                    \'Diterima\'
                                else
                                    \'Ditolak\'
                            end)
                        else
                            \'Belum Diproses\'
                    end as "statusDiterimaTeks"
                    ,tmcp.tmcp_alasan as "keteranganDitolak"
                    ,tmcp.ref_alasan_rals_kode_med_check as "alasanDitolak"
                    ,tpld.tpld_kode_labu as "barcodeKantongDarah"
                    , string_agg(tsld.tsld_is_cekal::text, \'#\' order by tsld.ref_skrin_tes_drh_rstd_kode) as "statusCekal"
                    , string_agg(rstd.rstd_kode::text, \'#\' order by rstd.rstd_kode) as "reaktifKode"
                    , string_agg(rstd.rstd_nama::text, \' , \' ) as "reaktifNama"
                    ,to_char(tpld.tpld_tgl_penerimaan, \'DD-MM-YYYY\') as "tglTerimaDarah"
                    ,case 
                        when tpld.tpld_status_apheresis = \'1\' then 
                            case
                                when tpld.tpld_tgl_penerimaan is not null and date(tpld.tpld_tgl_penerimaan) > date(\'' . $now . '\')-' . INTERVAL_HARI_DONOR_APHERESIS . ' 
                                    then \'0\' 
                                    else \'1\' 
                                end                       
                        else
                            case 
                                when tpld.tpld_tgl_penerimaan is not null and date(tpld.tpld_tgl_penerimaan) > date(\'' . $now . '\')-' . INTERVAL_HARI_DONOR . ' 
                                    then \'0\' 
                                    else \'1\' 
                                end
                    end as "statusIntervalWaktuDonor"
                    ,rag.rag_kode "agamaKode"
                    ,rag.rag_nama "agamaTeks"
                    ,mpd.mpd_catatan "catatanPendonor"
                    ,tmcp.ref_als_cekal_dnr_drh_racdd_kd "alasanCekalKode"
                    ,racdd.racdd_nama "alasanCekal"
                    ,tmcp.tmcp_jml_hari_cekal "lamaCekal"
                    ,tmcp.tmcp_is_cekal_permanen "isCekalPermanen"
                    ,tpld.tpld_status_apheresis
                from mst_pendonor_darah mpd
                left join lateral (
                    select sub_tmcp.*
                    from trans_med_check_pendonor sub_tmcp
                    where sub_tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu
                      and coalesce(sub_tmcp.tmcp_isbatal, \'0\') = \'0\'' . $strApheresis . '
                    order by sub_tmcp.tmcp_id desc
                    limit 1
                ) tmcp on true
                left join ref_goldar rg on rg.rgd_kode = mpd.ref_goldar_rgd_kode
                left join ref_agama rag on rag.rag_kode = mpd.ref_agama_rag_kode
                left join lateral (
                    select sub_tpld.*
                    from trans_penerimaan_labu_darah sub_tpld
                    where sub_tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id
                    order by sub_tpld.tpld_id desc
                    limit 1
                ) tpld on true
                left join lateral (
                    select t.*
                    from (
                        select sub_tsld.*,
                               row_number() over (
                                   partition by sub_tsld.ref_skrin_tes_drh_rstd_kode
                                   order by sub_tsld.tsld_id desc
                               ) as rn
                        from trans_skrining_labu_darah sub_tsld
                        where sub_tsld.tsld_kode_labu = tpld.tpld_kode_labu
                          and sub_tsld.tsld_hasil = \'1\'
                    ) t
                    where t.rn = 1
                ) tsld on true
                left join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
                left join ref_alasan_cekal_donor_darah racdd on racdd.racdd_kode = tmcp.ref_als_cekal_dnr_drh_racdd_kd 
                ' .
            $strWhere .
            '
                group by
                    mpd_no_kartu
                    ,mpd_nama_pendonor
                    ,mpd_tgldaftar
                    ,mpd_userdaftar
                    ,mpd_tmp_lhr
                    ,mpd_tgl_lhr
                    ,mpd_gender
                    ,mpd_notelp
                    ,mpd_noident
                    ,mpd_status_wni
                    ,mpd_alamat
                    ,mpd_rt
                    ,mpd_rw
                    ,mst_pegawai_mpg_kode_petugas
                    ,mpd_file_photo
                    ,mpd_kodepos
                    ,mpd.ref_goldar_rgd_kode
                    ,mpd_rhesus
                    ,rg.rgd_nama
                    ,ref_negara_rne_kode
                    ,ref_propinsi_rpr_kode
                    ,ref_kotakab_rko_kode
                    ,ref_kecamatan_rkc_kode
                    ,ref_kelurahan_rkl_kode
                    ,ref_pekerjaan_rpk_kode
                    ,mpd_lastupdate
                    ,mpd_userupdate
                    ,tmcp.tmcp_id
                    ,tmcp_tgl_med_check
                    ,tmcp_tgl_registrasi
                    ,tmcp.tmcp_tgl_donasi_terakhir
                    ,tmcp.tmcp_donasi_ke
                    ,tmcp.tmcp_uptd_muptd_kode
                    ,tmcp.mst_kel_donor_drh_mkdd_kd
                    ,tmcp.tmcp_bb
                    ,tmcp.tmcp_tb
                    ,tmcp.tmcp_hb
                    ,tmcp.tmcp_tekanan_darah_atas
                    ,tmcp.tmcp_tekanan_darah_bawah
                    ,tmcp.tmcp_jenis_donor
                    ,tmcp.tmcp_is_luar_rs
                    ,tmcp.tmcp_norm
                    ,tmcp.tmcp_nama_pasien
                    ,tmcp.tmcp_nama_rs
                    ,tmcp.ref_goldar_rgd_kode
                    ,tmcp.tmcp_rhesus
                    ,tmcp.tmcp_status_diterima
                    ,tmcp.tmcp_alasan
                    ,tmcp.ref_alasan_rals_kode_med_check
                    ,tpld.tpld_kode_labu
                    ,tsld.tsld_is_cekal
                    ,tpld.tpld_tgl_penerimaan
                    ,tpld.tpld_status_apheresis
                    ,rag.rag_kode
                    ,rag.rag_nama
                    ,mpd.mpd_catatan
                    ,tmcp.ref_als_cekal_dnr_drh_racdd_kd
                    ,racdd.racdd_nama
                    ,tmcp.tmcp_jml_hari_cekal
                    ,tmcp.tmcp_is_cekal_permanen
	        ';
        return $sql;
    }

    private function get_jenis_agenda_donor($kelompok_donor_darah)
    {
        $this->db->select('taum.taum_jenis_agenda as "JENIS_AGENDA"', false);
        $this->db->from('trans_agenda_uptd_mobile taum');
        $this->db->join('mst_kelompok_donor_darah mkdd', 'mkdd.mkdd_kode=taum.mst_kel_donor_drh_mkdd_kd');
        $this->db->where('taum.taum_id', $kelompok_donor_darah);
        $result = $this->db->get();
        return $result->row_array();
    }

    public function get_validasi_pendonor($no_ident, $tgl_rencana, $kelompok_donor_darah)
    {
        $response = [];
        $plan_date = date("Y-m-d", substr($tgl_rencana, 0, 10));

        if ($this->is_donor_duplicate($no_ident, $plan_date)) {
            $response['msg'] = 'Pendonor sudah terdaftar pada kegiatan dengan tanggal rencana yang sama, mohon dilihat kembali pada menu Cek Pendaftaran';
            $response['status'] = false;
            $response['validation_error'] = true;
            return $response;
        }

        $data_apheresis = $this->db_get_data_donor_by_tipe($no_ident, $plan_date, 'apheresis');
        $tgl_donasi_apheresis_terakhir = '';
        if (!empty($data_apheresis)) {
            $interval_hari_donor = INTERVAL_HARI_DONOR_APHERESIS;
            $tgl_donasi_apheresis_terakhir = strtotime($data_apheresis['sortTglRegKunjungan']);
        }

        $tgl_donasi_non_apheresis_terakhir = '';
        $data_non_apheresis = $this->db_get_data_donor_by_tipe($no_ident, $plan_date, 'non-apheresis');
        if (!empty($data_non_apheresis)) {
            $interval_hari_donor = INTERVAL_HARI_DONOR;
            $tgl_donasi_non_apheresis_terakhir = strtotime($data_non_apheresis['sortTglRegKunjungan']);
        }
        if (!empty($tgl_donasi_apheresis_terakhir) or !empty($tgl_donasi_non_apheresis_terakhir)) {
            $jenis_agenda = $this->get_jenis_agenda_donor($kelompok_donor_darah);
            $kode_jenis_agenda = $jenis_agenda['JENIS_AGENDA'];
            $interval_a = !empty($tgl_donasi_non_apheresis_terakhir) ? $tgl_donasi_non_apheresis_terakhir + INTERVAL_HARI_DONOR * (60 * 60 * 24) : '';
            $interval_b = !empty($tgl_donasi_non_apheresis_terakhir) ? $tgl_donasi_non_apheresis_terakhir + INTERVAL_HARI_DONOR_APHERESIS * (60 * 60 * 24) : '';
            $interval_c = !empty($tgl_donasi_apheresis_terakhir) ? $tgl_donasi_apheresis_terakhir + INTERVAL_HARI_DONOR_APHERESIS * (60 * 60 * 24) : '';


            if ($kode_jenis_agenda == KODE_JENIS_DONOR_APHERESIS) {
                $tgl_bisa_donasi = max($interval_b, $interval_c);
                if (empty($tgl_bisa_donasi) or intval(strtotime(date('Y-m-d', $tgl_bisa_donasi))) <= intval(strtotime($plan_date))) {
                    $response['time'] = $plan_date;
                    $response['status'] = true;
                    $response['validation_error'] = false;
                    return $response;
                } else {
                    $response['msg'] = 'Registrasi donor Apheresis tidak dapat dilanjutkan. Pendonor dapat melakukan donor Apheresis pada ' . date("d-m-Y", substr($tgl_bisa_donasi, 0, 10));
                    $response['status'] = false;
                    $response['validation_error'] = true;
                    return $response;
                }
            } else {
                $tgl_bisa_donasi = max($interval_a, $interval_c);
                if (empty($tgl_bisa_donasi) or intval(strtotime(date('Y-m-d', $tgl_bisa_donasi))) <= intval(strtotime($plan_date))) {
                    $response['time'] = $plan_date;
                    $response['status'] = true;
                    $response['validation_error'] = false;
                    return $response;
                } else {
                    $response['msg'] = 'Registrasi donor Biasa/Wholeblood tidak dapat dilanjutkan. Pendonor dapat melakukan donor Biasa/Wholeblood pada ' . date("d-m-Y", substr($tgl_bisa_donasi, 0, 10));
                    $response['status'] = false;
                    $response['validation_error'] = true;
                    return $response;
                }
            }
            $response['status'] = true;
            $response['validation_error'] = false;
            return $response;
        }
        $response['status'] = true;
        $response['validation_error'] = false;
        return $response;
    }

    function get_registrasi_form()
    {
        try {
            $query = $this->db->query("
                select mm.mm_modulid, mm.mm_nama, mm.mm_action
                , mtu.mtu_kode, mtu.mtu_nama
                , mke.mkemr_kode, mke.mkemr_label, mke.mkemr_nourut
                , mik.mik_id, mik.mst_kat_emr_mkemr_kode, mik.mst_isian_mis_kode, mik.mik_nourut
                , mi.mis_kode, mi.mis_label, mi.mis_tipe_isian
                , mij.mij_id, mij.mst_isian_mis_kode, mij.mst_krit_jaw_mkj_kode, mij.mij_nourut, mij.mij_disabled_entri, mij.mij_nullified_entri, mij.mij_enabled_entri
                , mkj.mkj_kode, mkj.mkj_nama
                , mij.mij_jns_formula
                , mij.mij_field_param
                , mij.mij_field_formula
                , mij.mij_is_disabled
                , mij.mis_jns_output_formula
                , mij.mij_nullified_entri
                , mij.mij_disabled_entri
                from mst_modul mm
                left join mst_tab_utama mtu on mtu.mst_modul_mm_id = mm.mm_modulid
                left join mst_kategori_emr mke on mke.mst_tab_utm_mtu_kode = mtu.mtu_kode
                left join map_isian_kategori mik on mik.mst_kat_emr_mkemr_kode = mke.mkemr_kode
                left join mst_isian mi on mi.mis_kode = mik.mst_isian_mis_kode
                left join map_isian_jawaban mij on mij.mst_isian_mis_kode = mi.mis_kode
                left join mst_kriteria_jawaban mkj on mkj.mkj_kode = mij.mst_krit_jaw_mkj_kode
                where mm.mm_modulid=4922
                order by mik.mik_nourut, mke.mkemr_nourut, mij.mij_nourut 
                ");
            return $query->result_array();
        } catch (Exception $ex) {
            throw new Exception('Donor_darah_model model : Error in add_request_donor_darah function - ' . $ex);
        }
    }

    public function is_donor_duplicate($no_ident, $tgl_rencana)
    {
        $this->db->select('count(*) as total', false);
        $this->db->from('trans_request_donor_darah');
        $this->db->where('trdd_no_ident', $no_ident);
        $this->db->where("trdd_tanggal_rencana::date = to_date('{$tgl_rencana}', 'YYYY-MM-DD')", null, false);
        $result = $this->db->get()->row_array();
        return isset($result['total']) ? ($result['total'] > 0) : false;
    }
}
