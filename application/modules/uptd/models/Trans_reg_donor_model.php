<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_reg_donor_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}

	public function dbGetKotaKabByPropinsi($id) {

		$sql = "select rk.rko_kode as id
                        , rk.rko_nama as text
                from ref_kotakab rk
                where 	rk.rko_isaktif = '1'
                        and ref_propinsi_rpr_kode = '" . $id . "'
                order by lower(rk.rko_nama)";

		$query = $this->db->query($sql);

		return $query;
	}

	public function dbGetKecamatanByKota($id) {

		$sql = '
                select rkc.rkc_kode as "id"
                        , rkc.rkc_nama as "text"
                from ref_kecamatan rkc
                where 	rkc.rkc_isaktif = \'1\'
                        and rkc.ref_kotakab_rko_kode = \'' . $id . '\'
                order by lower(rkc.rkc_nama)
        ';

		$query = $this->db->query($sql);

		return $query;
	}

	public function dbGetKelurahanByKecamatan($id) {

		$sql = '
                select rkl.rkl_kode as "id"
                        , rkl.rkl_nama as "text"
                from ref_kelurahan rkl
                where 	rkl.rkl_isaktif = \'1\'
                        and rkl.ref_kecamatan_rkc_kode = \'' . $id . '\'
                order by lower(rkl.rkl_nama)
        ';

		$query = $this->db->query($sql);

		return $query;
	}

	public function sqlDataDonor($str_where) {
		$sql = '
                select
                    mpd_no_kartu as "no_kartu"
                    ,initcap(mpd_nama_pendonor) as "nama_donor"
                    ,to_char(mpd_tgldaftar, \'dd-mm-yyyy\') as "tgl_daftar"
                    ,to_char(mpd_tgldaftar, \'yyyy-mm-dd\') as "sort_tgl_daftar"
                    ,mpd_userdaftar as "user_daftar"
                    ,initcap(mpd_tmp_lhr) as "tempat_lahir"
                    ,to_char(mpd_tgl_lhr, \'dd-mm-yyyy\') as "tgl_lahir"
                    ,to_char(mpd_tgl_lhr, \'yyyy-mm-dd\') as "sort_tgl_lahir"
                    ,(
                        extract(year from age(current_date, mpd_tgl_lhr)) || \' th \' ||
                        extract(month from age(current_date, mpd_tgl_lhr)) || \' bl \' ||
                        extract(day from age(current_date, mpd_tgl_lhr)) || \' hari\'
                    ) as umur

                    ,to_char(mpd_tgl_lhr, \'dd-mm-yyyy\') || \' / \' ||
                    (
                        extract(year from age(current_date, mpd_tgl_lhr)) || \' th \' ||
                        extract(month from age(current_date, mpd_tgl_lhr)) || \' bl \' ||
                        extract(day from age(current_date, mpd_tgl_lhr)) || \' hari\'
                    ) as tgl_lahir_umur
                    ,upper(mpd_gender) as "jenis_kelamin"
                    ,mpd_notelp as "no_hp"
                    ,mpd_noident as "no_identitas"
                    ,mpd_status_wni as "status_warga_negara"
                    ,initcap(mpd_alamat) as "alamat"
                    ,mpd_rt as "rt"
                    ,mpd_rw as "rw"
                    ,mpd_kodepos as "kode_pos"
                    ,mpd.ref_goldar_rgd_kode as "golongan_darah_kode"
                    ,rg.rgd_nama as "golongan_darah_nama"
                    ,mpd.ref_negara_rne_kode as "negara_kode"
                    ,mpd.ref_propinsi_rpr_kode as "propinsi_kode"
                    ,mpd.ref_kotakab_rko_kode as "kota_kode"
                    ,mpd.ref_kecamatan_rkc_kode as "kecamatan_kode"
                    ,mpd.ref_kelurahan_rkl_kode as "kelurahan_kode"
                    ,mpd.ref_pekerjaan_rpk_kode as "pekerjaan_kode"
                    ,mpd_lastupdate as "last_update"
                    ,mpd_userupdate as "user_update"
                    ,tmcp.tmcp_id as "tr_id_periksa_darah"
                    ,tmcp.trans_req_donor_darah_trdd_id as "tr_id_pendonor_online"
                    ,to_char(tmcp_tgl_med_check, \'dd-mm-yyyy hh24:mi:ss\') as "tgl_check_up"
                    ,to_char(tmcp_tgl_med_check, \'yyyy-mm-dd hh24:mi:ss\') as "sort_tgl_check_up"
                    ,to_char(tmcp_tgl_registrasi, \'dd-mm-yyyy hh24:mi:ss\') as "tgl_reg_kunjungan"
                    ,to_char(tmcp_tgl_registrasi, \'yyyy-mm-dd hh24:mi:ss\') as "sort_tgl_reg_kunjungan"
                    ,to_char(tmcp.tmcp_tgl_donasi_terakhir, \'dd-mm-yyyy\') as "tgl_donasi_terakhir"
                    ,tmcp.tmcp_donasi_ke as "donasi_ke"
                    ,tmcp.tmcp_uptd_muptd_kode as "tempat_donasi_terakhir_kode"
					,tmcp.mst_kel_donor_drh_mkdd_kd as "kelompok_donor_darah_kode"
                    ,tmcp.tmcp_bb as "berat_badan"
                    ,tmcp.tmcp_tb as "tinggi_badan"
                    ,tmcp.tmcp_hb as "hb"
                    ,case 
                        when tmcp.tmcp_hb is not null then
                            (case when cast(tmcp.tmcp_hb as numeric) between 12.5 and 17.9 then
                                    \'1\'
                                else
                                    \'0\'
                            end)
                        else
                            null
                    end as "isHbDiterima"
                    ,tmcp.tmcp_tekanan_darah_atas as "sistole"
                    ,tmcp.tmcp_tekanan_darah_bawah as "diastole"
                    ,tmcp.tmcp_jenis_donor as "jenis_donor"
                    ,tmcp.tmcp_is_luar_rs as "is_luar_rs"
                    ,tmcp.tmcp_norm as "no_rm_pasien"
                    ,tmcp.tmcp_nama_pasien as "nama_pasien"
                    ,tmcp.tmcp_nama_rs as "rs_penerima"
                    ,tmcp.ref_goldar_rgd_kode as "golongan_darah_periksa_kode"
                    ,tmcp.tmcp_rhesus as "rhesus"
                    ,tmcp.tmcp_status_diterima as "status_diterima_kode"
                    ,case when tmcp.tmcp_status_diterima is not null then
                            (case when tmcp.tmcp_status_diterima = \'1\' then
                                    \'Diterima\'
                                else
                                    \'Ditolak\'
                            end)
                        else
                            \'Belum Diproses\'
                    end as "status_diterima_teks"
                    ,tmcp.tmcp_alasan as "keterangan_ditolak"
                    ,tmcp.ref_alasan_rals_kode_med_check as "alasan_ditolak"
                    ,tmcp.tmcp_is_resident as "is_residen_periksa_darah"
                    --,case when coalesce(tmcp.tmcp_is_resident, \'0\') = \'0\'
                    --        then tmcp.mst_pegawai_mpg_kode_dkt
                    --    else tmcp.mst_peg_resident_mpres_kode
                    --end as "kode_dokter_periksa_darah"
                    ,tmcp.mst_pegawai_mpg_kode_dkt as "kode_dokter_periksa_darah"
                    ,initcap(tmcp.tmcp_nama_petugas_dkt) as "nama_dokter_periksa_darah"
                    ,tpld.tpld_kode_labu as "barcode_kantong_darah"
                    ,tpld.tpld_kode_fisik as "no_kantong_darah"
                    ,tpld.mst_ruang_rs_msrrs_kode as "ruang_simpan_darah_kode"
                    ,tpld.tpld_norak as "no_rak_simpan_darah"
                    ,tpld.ref_volume_labu_drh_rvlb_kd as "volume_labu_darah"
                    ,tpld.tpld_status_apheresis as "status_apheresis"
                    ,tpld.tpld_volume_lain as "volume_apheresis"
                    ,tpld.ref_jns_kant_uptd_rjku_kode as "jenis_kantong_darah_kode"
                    ,tmcp.tmcp_status_diterima_labu as "status_labu_darah"
                    ,tmcp.ref_alasan_rals_kode as "alasan_ditolak_labu"
                    ,tmcp.tmcp_alasan_labu as "keterangan_ditolak_labu"
                    ,rag.rag_kode as "agama_kode"
                    ,rag.rag_nama as "agama_teks"
                    ,trdd.trdd_no_antrian_kegiatan as "no_antrian"
                    ,taum.taum_nama_agenda as "nama_agenda_uptd"
                from mst_pendonor_darah mpd
                left join (
                        select  row_number()
                                over (partition by mst_pend_drh_mpd_no_kartu order by sub_tmcp.tmcp_id desc) as rn
                                , sub_tmcp.*
                        from trans_med_check_pendonor sub_tmcp
                        where coalesce(sub_tmcp.tmcp_isbatal, \'0\') = \'0\'
                ) tmcp on tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu and tmcp.rn = \'1\'
                left join (
                        select  row_number()
                                over (partition by trans_med_checkup_tmcp_id order by sub_tpld.tpld_id asc) as rn
                                , sub_tpld.*
						from trans_penerimaan_labu_darah sub_tpld				
				) tpld on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id and tpld.rn = \'1\'
                left join ref_goldar rg on rg.rgd_kode = mpd.ref_goldar_rgd_kode
				left join ref_agama rag on rag.rag_kode = mpd.ref_agama_rag_kode
                left join trans_request_donor_darah trdd on trdd.trdd_id = tmcp.trans_req_donor_darah_trdd_id
                left join trans_agenda_uptd_mobile taum on taum.taum_id = trdd.trans_agenda_uptd_taum_id
                ' . $str_where . '

        ';

		return $sql;
	}

    public function sqlListDataDonor($str_where, $arr_value = array()) {
        $tr_id_periksa_darah = '';
        $no_kartu_donor = '';


        if (key_exists('no_kartu_donor', $arr_value)) {
            $no_kartu_donor = $arr_value['no_kartu_donor'];
        }

        if (key_exists('tr_id_periksa_darah', $arr_value)) {
            $tr_id_periksa_darah = $arr_value['tr_id_periksa_darah'];
        }

        $and_first_rn_tpld = "";
        if (!key_exists('get_all_rn_tpld', $arr_value)) {
            if ($arr_value['get_all_rn_tpld'] !== true) {
                $and_first_rn_tpld = "and tpld.rn = '1'";
            }
        }



        $sql = '
                select
                    mpd_no_kartu as "no_kartu"
                    ,initcap(mpd_nama_pendonor) as "nama_donor"
                    ,to_char(mpd_tgldaftar, \'dd-mm-yyyy\') as "tgl_daftar"
                    ,to_char(mpd_tgldaftar, \'yyyy-mm-dd\') as "sort_tgl_daftar"
                    ,mpd_userdaftar as "user_daftar"
                    ,initcap(mpd_tmp_lhr) as "tempat_lahir"
                    ,to_char(mpd_tgl_lhr, \'dd-mm-yyyy\') as "tgl_lahir"
                    ,to_char(mpd_tgl_lhr, \'yyyy-mm-dd\') as "sort_tgl_lahir"
                    ,(
                        EXTRACT(YEAR FROM age(current_date, mpd_tgl_lhr)) || \' th\' ||
                        \' \' || EXTRACT(MONTH FROM age(current_date, mpd_tgl_lhr)) || \' bl\' ||
                        \' \' || EXTRACT(DAY FROM age(current_date, mpd_tgl_lhr)) || \' hari\'
                    ) AS "umur"
                    ,to_char(mpd_tgl_lhr, \'DD-MM-YYYY\') || \' / \' ||
                    (
                        EXTRACT(YEAR FROM age(current_date, mpd_tgl_lhr)) || \' th\' ||
                        \' \' || EXTRACT(MONTH FROM age(current_date, mpd_tgl_lhr)) || \' bl\' ||
                        \' \' || EXTRACT(DAY FROM age(current_date, mpd_tgl_lhr)) || \' hari\'
                    ) AS "tgl_lahir_umur"
                    ,upper(mpd_gender) as "jenis_kelamin"
                    ,mpd_notelp as "no_hp"
                    ,mpd_noident as "no_identitas"
                    ,mpd_status_wni as "status_warga_negara"
                    ,initcap(mpd_alamat) as "alamat"
                    ,mpd_rt as "rt"
                    ,mpd_rw as "rw"
                    ,mpd_kodepos as "kode_pos"
                    ,mpd.ref_goldar_rgd_kode  as  "golongan_darah_kode"
                    ,mpd_file_photo as "filephoto"
                    ,rg.rgd_nama  as  "golongan_darah_nama"
                    ,mpd.ref_negara_rne_kode as "negara_kode"
                    ,mpd.ref_propinsi_rpr_kode as "propinsi_kode"
                    ,mpd.ref_kotakab_rko_kode as "kota_kode"
                    ,rkokab.rko_nama as "kota_nama"
                    ,mpd.ref_kecamatan_rkc_kode as "kecamatan_kode"
                    ,mpd.ref_kelurahan_rkl_kode as "kelurahan_kode"
                    ,mpd.ref_pekerjaan_rpk_kode as "pekerjaan_kode"
                    ,mpd.mpd_lastupdate as "last_update"
                    ,mpd.mpd_userupdate as "user_update"
                    ,tmcp.tmcp_id "tr_id_periksa_darah"
                    ,tmcp.trans_req_donor_darah_trdd_id  as "tr_id_pendonor_online"
                    ,case when tmcp.trans_req_donor_darah_trdd_id is not null then (select to_char(trdd.trdd_tgl_request, \'DD Month YYYY\') from trans_request_donor_darah trdd where trdd.trdd_id = tmcp.trans_req_donor_darah_trdd_id) else null end as "tgl_register_donor_online"
                    ,trdd_agenda.trdd_no_antrian_kegiatan as "no_antrian"
                    ,taum_agenda.taum_nama_agenda as "nama_agenda_uptd"
		            ,to_char(tmcp_tgl_med_check, \'dd-mm-yyyy hh24:mi:ss\') as "tgl_check_up"
                    ,to_char(tmcp_tgl_med_check, \'yyyy-mm-dd hh24:mi:ss\') as "sort_tgl_check_up"
                    ,to_char(tmcp_tgl_registrasi, \'dd-mm-yyyy hh24:mi:ss\') as "tgl_reg_kunjungan"
                    ,to_char(tmcp_tgl_registrasi, \'yyyy-mm-dd hh24:mi:ss\') as "sort_tgl_reg_kunjungan"
                    ,to_char(tmcp.tmcp_tgl_donasi_terakhir, \'dd-mm-yyyy\') as "tgl_donasi_terakhir"
                    ,tmcp.tmcp_donasi_ke as "donasi_ke"
                    ,tmcp.tmcp_uptd_muptd_kode as "tempat_donasi_terakhir_kode"
                    ,tmcp.mst_kel_donor_drh_mkdd_kd as "kelompok_donor_darah_kode"
                    ,tmcp.tmcp_bb as "berat_badan"
                    ,tmcp.tmcp_tb as "tinggi_badan"
                    ,tmcp.tmcp_hb as "hb"
                    ,case 
                        when tmcp.tmcp_hb is not null then
                            (case when tmcp.tmcp_hb between 12.5 and 17.9 then
                                    \'1\'
                                else
                                    \'0\'
                            end)
                        else
                            null
                    end as "is_hb_diterima"
                    ,tmcp.tmcp_tekanan_darah_atas as "sistole"
                    ,tmcp.tmcp_tekanan_darah_bawah as "diastole"
                    ,tmcp.tmcp_jenis_donor as "jenis_donor"
                    ,tmcp.tmcp_is_luar_rs as "is_luar_rs"
                    ,tmcp.tmcp_norm as "no_rm_pasien"
                    ,tmcp.tmcp_nama_pasien as "nama_pasien"
                    ,tmcp.tmcp_nama_rs as "rs_penerima"
                    ,tmcp.ref_goldar_rgd_kode as "golongan_darah_periksa_kode"
                    ,tmcp.tmcp_rhesus as "rhesus"
                    ,tmcp.tmcp_status_diterima as "status_diterima_kode"
                    ,tmcp.mst_pegawai_mpg_kode_hb as "petugas_hb"
                    ,tmcp.tmcp_nama_petugas_hb as "nama_petugas_hb"
                    ,tmcp.ref_jns_kant_uptd_rjku_kode as "jenis_kantong"
                    ,tmcp.tmcp_no_lot_reagensia as "no_reagensia_goldar"
                    ,to_char(tmcp.tmcp_ed_lot_reagensia, \'dd-mm-yyyy\') as "ed_reagensia_goldar"
                    ,tmcp.tmcp_no_lot_reagen_rhesus as "no_reagensia_rhesus"
                    ,to_char(tmcp.tmcp_ed_lot_reagen_rhesus, \'dd-mm-yyyy\') as "ed_reagensia_rhesus"
                    ,tmcp.tmcp_anamnesa as "anamneses"
                    ,case when tmcp.tmcp_status_diterima is not null then
                            (case when tmcp.tmcp_status_diterima = \'1\' then
                                    \'Diterima\'
                                else
                                    \'Ditolak\'
                            end)
                        else
                            \'Belum Diproses\'
                    end as "status_diterima_teks"
                    ,tmcp.tmcp_alasan as "keterangan_ditolak"
                    ,tmcp.ref_alasan_rals_kode_med_check as "alasan_ditolak"
                    ,tmcp.tmcp_is_resident as "is_residen_periksa_darah"
                    ,tmcp.mst_pegawai_mpg_kode_dkt as "kode_dokter_periksa_darah"
                    ,initcap(tmcp_nama_petugas_dkt) as "nama_dokter_periksa_darah"
                    ,tpld.tpld_kode_labu as "barcode_kantong_darah"
                    ,tpld.tpld_kode_fisik as "no_kantong_darah"
                    ,tpld.mst_ruang_rs_msrrs_kode "ruang_simpan_darah_kode"
                    ,tpld.tpld_norak "no_rak_simpan_darah"
                    ,tpld.ref_volume_labu_drh_rvlb_kd "volume_labu_darah"
                    ,tpld.tpld_status_apheresis "status_apheresis"
                    ,tpld.tpld_volume_lain "volume_apheresis"
                    ,tpld.ref_jns_kant_uptd_rjku_kode "jenis_kantong_darah_kode"

                    ,tpld.tpld_no_bed_donor "no_bed_donor"
                    ,tpld.tpld_no_blood_mixer "no_blood_mixer"
                    ,tpld.tpld_durasi_aftap "durasi_aftap"
                    ,tpld.mst_pegawai_mpg_kode_aftap "nama_petugas_kode"
                    ,tpld.tpld_nama_petugas_aftap "nama_petugas_nama"
                    ,tpld.tpld_merk_kantong "merk_kantong"
                    ,tpld.tpld_no_lot_aftap "no_lot_kantong"
                    ,tpld.tpld_kondisi_kemasan "kemasan_kantong"
                    ,tpld.tpld_warna_antikoagulan "warna_antikoagulan"
                    ,tpld.tpld_kelembaban_kantong "kelembabab_kantong"
                    ,tpld.tpld_kondisi_jarum "jarum"
                    ,tpld.tpld_kondisi_selang "selang"

                    ,tmcp.tmcp_status_diterima_labu "status_labu_darah"
                    ,tmcp.ref_alasan_rals_kode "alasan_ditolak_labu"
                    ,tmcp.tmcp_alasan_labu "keterangan_ditolak_labu"
                    ,rag.rag_kode "agama_kode"
                    ,rag.rag_nama "agama_teks"
                    ,to_char(tpld.tpld_tgl_penerimaan, \'dd-mm-yyyy\') "tgl_terima_darah"
                    ,to_char(tpld.tpld_tgl_penerimaan, \'dd-mm-yyyy hh24:mi:ss\') "tgl_jam_terima_darah"
                    ,(
                        select to_char(tpld_tgl_penerimaan, \'dd-mm-yyyy\') from (
                            select  row_number()
                                    over (partition by mst_pend_drh_mpd_no_kartu order by tmcp_tgl_med_check desc) as rn
                                    , sub_tpld.*
                            from trans_med_check_pendonor sub_tmcp
                            join trans_penerimaan_labu_darah sub_tpld on sub_tmcp.tmcp_id = sub_tpld.trans_med_checkup_tmcp_id
                            where COALESCE(sub_tmcp.tmcp_isbatal::text, \'0\') = \'0\'
                                    and sub_tmcp.mst_pend_drh_mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
                                    --and sub_tmcp.mst_pend_drh_mpd_no_kartu = COALESCE(\'' . $no_kartu_donor . '\', (select mst_pend_drh_mpd_no_kartu from trans_med_check_pendonor where tmcp_id = \'' . $tr_id_periksa_darah . '\'))
                            ) tmp_tmcp where tmp_tmcp.rn = 1
                    ) "tgl_terima_darah_sebelumnya"
                    ,(
                        --select  count(sub_tmcp.tmcp_id) + 1
                        select case when subdonasike is null or subdonasike = 0 then 1 else subdonasike end as outtersubdonasike from(
                       select (coalesce(max(tmcp_donasi_ke),0)+1) as "subdonasike"
                        from trans_med_check_pendonor sub_tmcp
                        where COALESCE(sub_tmcp.tmcp_isbatal::text, \'0\') = \'0\'
                                and sub_tmcp.tmcp_status_diterima = \'1\'
                                and sub_tmcp.tmcp_status_diterima_labu = \'1\'
                                and sub_tmcp.mst_pend_drh_mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
                                --and sub_tmcp.mst_pend_drh_mpd_no_kartu = COALESCE(\'' . $no_kartu_donor . '\', (select mst_pend_drh_mpd_no_kartu from trans_med_check_pendonor where tmcp_id = \'' . $tr_id_periksa_darah . '\'))
                        ) sub_donasi
                ) "jml_donor_darah_sebelumnya"
                ,tpld.ref_jenis_darah_rjdrh_kode "jenis_darah_kode"
                ,coalesce(tpld.tpld_is_batal::text, \'0\') "is_batal_penerimaan"
                ,tmcp.ref_als_cekal_dnr_drh_racdd_kd "alasan_cekal_kode"
                ,racd.racdd_nama "alasan_cekal"
                ,mkld.mkld_kode "kode_merk_kantong"
                ,tpld.det_mst_kant_labu_drh_dmkld_kd "kode_detail_kantong"
                from mst_pendonor_darah mpd
                left join (
                        select  row_number()
                                over (partition by mst_pend_drh_mpd_no_kartu order by sub_tmcp.tmcp_tgl_registrasi desc) as rn
                                , sub_tmcp.*
                        from trans_med_check_pendonor sub_tmcp
                        where COALESCE(sub_tmcp.tmcp_isbatal::text, \'0\') = \'0\'
                ) tmcp on tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu --and tmcp.rn = \'1\'
                left join (
                        select  row_number()
                                over (partition by trans_med_checkup_tmcp_id order by sub_tpld.tpld_id asc) as rn
                                , sub_tpld.*				
                        from trans_penerimaan_labu_darah sub_tpld
                        where COALESCE(sub_tpld.tpld_is_batal::text, \'0\') = \'0\'
                ) tpld on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id ' . $and_first_rn_tpld . '
                left join ref_goldar rg on rg.rgd_kode = mpd.ref_goldar_rgd_kode
                left join ref_agama rag on rag.rag_kode = mpd.ref_agama_rag_kode
                left join ref_kotakab rkokab on rkokab.rko_kode = mpd.ref_kotakab_rko_kode
                left join ref_alasan_cekal_donor_darah racd on racd.racdd_kode = tmcp.ref_als_cekal_dnr_drh_racdd_kd
                left join det_mst_kantong_labu_darah dmkld on dmkld.dmkld_kode = tpld.det_mst_kant_labu_drh_dmkld_kd and dmkld_is_batal = \'0\'
                left join mst_kantong_labu_darah mkld on mkld.mkld_kode = dmkld.mst_kant_labu_darah_mkld_kd
                left join trans_request_donor_darah trdd_agenda on trdd_agenda.trdd_id = tmcp.trans_req_donor_darah_trdd_id
                left join trans_agenda_uptd_mobile taum_agenda on taum_agenda.taum_id = trdd_agenda.trans_agenda_uptd_taum_id
                ' . $str_where . '

        ';

        return $sql;
    }

	public function sqlDataDonorRegistrasi($str_where) {
		$sql = '
                select
                    mpd_no_kartu as "no_kartu"
                    ,initcap(mpd_nama_pendonor) as "nama_donor"
                    ,to_char(mpd_tgldaftar, \'dd-mm-yyyy\') as "tgl_daftar"
					,to_char(mpd_tgldaftar, \'yyyy-mm-dd\') as "sort_tgl_daftar"
                    ,mpd_userdaftar as "user_daftar"
                    ,initcap(mpd_tmp_lhr) as "tempat_lahir"
                    ,to_char(mpd_tgl_lhr, \'dd-mm-yyyy\') as "tgl_lahir"
					,to_char(mpd_tgl_lhr, \'yyyy-mm-dd\') as "sort_tgl_lahir"
                     ,(
                        EXTRACT(YEAR FROM age(current_date, mpd_tgl_lhr)) || \' th\' ||
                        \' \' || EXTRACT(MONTH FROM age(current_date, mpd_tgl_lhr)) || \' bl\' ||
                        \' \' || EXTRACT(DAY FROM age(current_date, mpd_tgl_lhr)) || \' hari\'
                    ) AS "umur"
                    ,to_char(mpd_tgl_lhr, \'DD-MM-YYYY\') || \' / \' ||
                    (
                        EXTRACT(YEAR FROM age(current_date, mpd_tgl_lhr)) || \' th\' ||
                        \' \' || EXTRACT(MONTH FROM age(current_date, mpd_tgl_lhr)) || \' bl\' ||
                        \' \' || EXTRACT(DAY FROM age(current_date, mpd_tgl_lhr)) || \' hari\'
                    ) AS "tgl_lahir_umur"
                    ,upper(mpd_gender) as "jenis_kelamin"
                    ,mpd_notelp as "no_hp"
                    ,mpd_noident as "no_identitas"
                    ,mpd_status_wni as "status_warga_negara"
                    ,initcap(mpd_alamat) as "alamat"
                    ,mpd_rt as "rt"
                    ,mpd_rw as "rw"
                    ,mst_pegawai_mpg_kode_petugas as "namapegawai"
                    ,concat_ws(\' \',
                        mpg.mpg_gelar_depan,
                        mpg.mpg_nama,
                        mpg.mpg_gelar_belakang
                    ) || \' - \' || coalesce(mpg.mpg_nama,\'\') as "nama_petugas_lengkap"
                    ,mpd_file_photo as "filephoto"
                    ,mpd_kodepos as "kode_pos"
                    ,mpd.ref_goldar_rgd_kode  as  "golongan_darah_kode"
                    ,mpd_rhesus  as  "rhesus_kode"
                    ,rg.rgd_nama  as  "golongan_darah_nama"
                    ,mpd.ref_negara_rne_kode as "negara_kode"
                    ,mpd.ref_propinsi_rpr_kode as "propinsi_kode"
                    ,mpd.ref_kotakab_rko_kode as "kota_kode"
                    ,mpd.ref_kecamatan_rkc_kode as "kecamatan_kode"
                    ,mpd.ref_kelurahan_rkl_kode as "kelurahan_kode"
                    ,mpd.ref_pekerjaan_rpk_kode as "pekerjaan_kode"
                    ,rkokab.rko_nama as "kota_nama"
                    ,mpd_lastupdate as "last_update"
                    ,mpd_userupdate as "user_update"
                    ,tmcp.tmcp_id "tr_id_periksa_darah"
                    ,to_char(tmcp_tgl_med_check, \'dd-mm-yyyy hh24:mi:ss\') as "tgl_check_up"
					,to_char(tmcp_tgl_med_check, \'yyyy-mm-dd hh24:mi:ss\') as "sort_tgl_check_up"
					,to_char(tmcp_tgl_registrasi, \'dd-mm-yyyy hh24:mi:ss\') as "tgl_reg_kunjungan"
					,to_char(tmcp_tgl_registrasi, \'yyyy-mm-dd hh24:mi:ss\') as "sort_tgl_reg_kunjungan"
                    ,to_char(tmcp.tmcp_tgl_donasi_terakhir, \'dd-mm-yyyy\') as "tgl_donasi_terakhir"
                    ,tmcp.tmcp_donasi_ke as "donasi_ke"
                    ,case when tmcp.tmcp_donasi_ke is null or tmcp.tmcp_donasi_ke = 0 then 1 else tmcp.tmcp_donasi_ke end as "donasi_ke_for_wa_blast"
                    ,tmcp.tmcp_uptd_muptd_kode as "tempat_donasi_terakhir_kode"
					,tmcp.mst_kel_donor_drh_mkdd_kd as "kelompok_donor_darah_kode"
                    ,tmcp.tmcp_bb as "berat_badan"
                    ,tmcp.tmcp_tb as "tinggi_badan"
                    ,tmcp.tmcp_hb as "hb"
                    ,tmcp.tmcp_tekanan_darah_atas as "sistole"
                    ,tmcp.tmcp_tekanan_darah_bawah as "diastole"
                    ,tmcp.tmcp_jenis_donor as "jenis_donor"
                    ,tmcp.tmcp_is_luar_rs as "is_luar_rs"
                    ,tmcp.tmcp_norm as "no_rm_pasien"
                    ,tmcp.tmcp_nama_pasien as "nama_pasien"
                    ,tmcp.tmcp_nama_rs as "rs_penerima"
                    ,tmcp.ref_goldar_rgd_kode as "golongan_darah_periksa_kode"
                    ,tmcp.tmcp_rhesus as "rhesus"
                    ,tmcp.tmcp_status_diterima as "status_diterima_kode"
                    ,case when tmcp.tmcp_status_diterima is not null then
                            (case when tmcp.tmcp_status_diterima = \'1\' then
                                    \'diterima\'
                                else
                                    \'ditolak\'
                            end)
                        else
                            \'belum diproses\'
                    end as "status_diterima_teks"
                    ,tmcp.tmcp_alasan as "keterangan_ditolak"
                    ,tmcp.ref_alasan_rals_kode_med_check as "alasan_ditolak"
                    ,tpld.tpld_kode_labu as "barcode_kantong_darah"
                    --,tsld.tsld_is_cekal "status_cekal"
                    ,string_agg(tsld.tsld_is_cekal, \'#\' order by tsld.ref_skrin_tes_drh_rstd_kode) as status_cekal
                    ,string_agg(rstd.rstd_kode, \'#\' order by rstd.rstd_kode) as reaktif_kode
                    ,string_agg(rstd.rstd_nama, \', \' order by rstd.rstd_kode) as reaktif_nama
                    ,to_char(tpld.tpld_tgl_penerimaan, \'dd-mm-yyyy\') as "tgl_terima_darah"
                    ,case
                        when tpld.tpld_status_apheresis = \'1\' then 
                            case
                            when tpld.tpld_tgl_penerimaan is not null and tpld.tpld_tgl_penerimaan::date > current_date - (' . INTERVAL_HARI_DONOR_APHERESIS . ' || \' day\')::interval
                                then \'0\' 
                                else \'1\' 
                            end                       
                        else
                            case
                            when tpld.tpld_tgl_penerimaan is not null and tpld.tpld_tgl_penerimaan::date > current_date - (' . INTERVAL_HARI_DONOR . ' || \' day\')::interval 
                                then \'0\' 
                                else \'1\' 
                            end
                    end as "status_interval_waktu_donor"
					,rag.rag_kode "agama_kode"
                    ,rag.rag_nama "agama_teks"
					,mpd.mpd_catatan "catatan_pendonor"
                    ,tmcp.ref_als_cekal_dnr_drh_racdd_kd "alasan_cekal_kode"
                    ,racdd.racdd_nama "alasan_cekal"
                    ,tmcp.tmcp_jml_hari_cekal "lama_cekal"
                    ,tmcp.tmcp_is_cekal_permanen "is_cekal_permanen"
                from mst_pendonor_darah mpd
                left join mst_pegawai mpg on mpg.mpg_kode = mpd.mst_pegawai_mpg_kode_petugas
                left join (
                        select  row_number()
                                over (partition by mst_pend_drh_mpd_no_kartu order by sub_tmcp.tmcp_id desc) as rn
                                , sub_tmcp.*
                        from trans_med_check_pendonor sub_tmcp
                        where coalesce(sub_tmcp.tmcp_isbatal, \'0\') = \'0\'
                        
                            /** kondisi status  = 1 tidak diaktifkan untuk keperluan ubah data di registrasi **/
                            --and tmcp_status_diterima = \'1\'
                ) tmcp on tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu and tmcp.rn = \'1\'
                left join ref_goldar rg on rg.rgd_kode = mpd.ref_goldar_rgd_kode
				left join ref_agama rag on rag.rag_kode = mpd.ref_agama_rag_kode
                left join ref_kotakab rkokab on rkokab.rko_kode = mpd.ref_kotakab_rko_kode
                left join (
                	select	row_number()
                                over (partition by tpld_kode_labu order by sub_tpld.tpld_id desc) as rn
                            , sub_tpld.*
                	from trans_penerimaan_labu_darah sub_tpld
                	--where sub_tpld.tpld_status_labu in (\'3\', \'4\') -- "1"= baru, "2"=dimusnahkan,"3"=diberikan ke pasien,"4"=sudah diolah
                ) tpld on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id and tpld.rn = \'1\'
                left join (
					select	row_number()
								over (partition by sub_tsld.tsld_kode_labu, sub_tsld.ref_skrin_tes_drh_rstd_kode order by sub_tsld.tsld_id desc) as rn
							, sub_tsld.*
					from trans_skrining_labu_darah sub_tsld
				) tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu and tsld.tsld_hasil = \'1\' and tsld.rn = \'1\'
                left join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
                left join ref_alasan_cekal_donor_darah racdd on racdd.racdd_kode = tmcp.ref_als_cekal_dnr_drh_racdd_kd 
                ' . $str_where . '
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
                    ,mpg.mpg_gelar_depan
                    ,mpg.mpg_nama
                    ,mpg.mpg_gelar_belakang
                    ,mpg.mpg_nip
                    ,mpd_file_photo
                    ,mpd_kodepos
                    ,mpd.ref_goldar_rgd_kode
                    ,mpd_rhesus
                    ,rg.rgd_nama
                    ,mpd.ref_negara_rne_kode
                    ,mpd.ref_propinsi_rpr_kode
                    ,mpd.ref_kotakab_rko_kode
                    ,mpd.ref_kecamatan_rkc_kode
                    ,mpd.ref_kelurahan_rkl_kode
                    ,mpd.ref_pekerjaan_rpk_kode
                    ,rkokab.rko_nama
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

	public function dbGetDataDonorById($no_kartu) {

		$add_where = 'where mpd_no_kartu = \'' . $no_kartu . '\'';
		$sql = $this->sqlDataDonorRegistrasi($add_where);

		$query = $this->db->query($sql);

		return $query;
	}

	public function dbGetDataDonorByNik($nik) {

		$add_where = 'where mpd_noident = \'' . $nik . '\'';
		$sql = $this->sqlDataDonorRegistrasi($add_where);

		$query = $this->db->query($sql);

		return $query;
	}

	public function dbGetDataDonorByParams($params) {
    
		$where = array();
		if (!empty($params['cb_cari_tgl_lahir_donor']) && !empty($params['cari_tgl_lahir_donor'])) {

			$cari_tgl_lahir_donor = $params['cari_tgl_lahir_donor'];

			$where[] = "mpd_tgl_lhr::date = to_date('$cari_tgl_lahir_donor','DD-MM-YYYY')";
		}

		if (!empty($params['cb_cari_tgl_reg_donor']) && !empty($params['tgl_awal']) && !empty($params['tgl_akhir'])) {

			$tgl_awal = $params['tgl_awal'];
			$tgl_akhir = $params['tgl_akhir'];
			$where[] = "tmcp_tgl_registrasi::date BETWEEN to_date('$tgl_awal','DD-MM-YYYY') AND to_date('$tgl_akhir','DD-MM-YYYY')";

		}

		if (!empty($params['cb_cari_no_kantong']) && !empty($params['cari_no_kantong'])) {

			$no_kantong = $params['cari_no_kantong'];
			$where[] = "tpld_kode_fisik = '$no_kantong'";
		}

        if (!empty($params['cb_cari_barcode_kantong']) && !empty($params['cari_barcode_kantong'])) {

            $no_barcode = $params['cari_barcode_kantong'];
            $where[] = "tpld_kode_labu = '$no_barcode'";
        }

		if (!empty($params['cb_cari_no_kartu_donor']) && !empty($params['cari_no_kartu_donor'])) {

			$no_kartu_donor = $params['cari_no_kartu_donor'];
			$where[] = "mpd_no_kartu = '$no_kartu_donor'";
		}

		if (!empty($params['cb_cari_nama_donor']) && !empty($params['cari_nama_donor'])) {

			$nama_donor = $params['cari_nama_donor'];
			$where[] = "lower(mpd_nama_pendonor) like lower('%$nama_donor%')";
		}

		if (isset($params['cb_cari_alamat_donor']) && !empty($params['cari_alamat_donor'])) {

			$alamat_donor = $params['cari_alamat_donor'];
			$where[] = "lower(mpd_alamat) like lower('%$alamat_donor%')";
		}

		if (isset($params['cb_cari_rhesus']) && !empty($params['cari_rhesus'])) {

			$rhesus = $params['cari_rhesus'];
			$where[] = "mpd.mpd_rhesus = '$rhesus'";
		}

        if (isset($params['cbCariNik']) && !empty($params['cari_nik'])) {

            $nik_donor = trim($params['cari_nik']);
            $where[] = "lower(mpd.mpd_noident) like lower('%$nik_donor%')";
		}


		$clause = '';

		if (count($where)) {
			$clause = 'where ' . implode(' and ', $where);
			$sql = $this->sqlDataDonor($clause);
			$sql .= "order by tmcp_tgl_registrasi desc";

			// Add LIMIT for performance optimization
			if (isset($params['limit']) && $params['limit'] > 0) {
				$limit = (int)$params['limit'];
				$offset = isset($params['offset']) ? (int)$params['offset'] : 0;
				$sql .= " LIMIT $limit OFFSET $offset";
			}

			$query = $this->db->query($sql);
            
			return $query;
		} else {
			return false;
		}
	}

	public function dbGetListDataDonorByParams($params) {

		$where = array();

		// Search by tanggal lahir
		if (!empty($params['cari_tgl_lahir_donor'])) {
			$cari_tgl_lahir_donor = $params['cari_tgl_lahir_donor'];
			$where[] = "mpd_tgl_lhr::date = to_date('$cari_tgl_lahir_donor','DD-MM-YYYY')";
		}

		// Search by tanggal registrasi (range)
		if (!empty($params['tgl_awal']) && !empty($params['tgl_akhir'])) {
			$tgl_awal = $params['tgl_awal'];
			$tgl_akhir = $params['tgl_akhir'];
            $where[] = "tmcp_tgl_registrasi::date BETWEEN to_date('$tgl_awal','DD-MM-YYYY') AND to_date('$tgl_akhir','DD-MM-YYYY')";
		}

		// Search by no kartu donor
		if (!empty($params['cari_no_kartu_donor'])) {
			$no_kartu_donor = $params['cari_no_kartu_donor'];
			$where[] = "mpd_no_kartu = '$no_kartu_donor'";
		}

		// Search by nama donor
		if (!empty($params['cari_nama_donor'])) {
			$nama_donor = $params['cari_nama_donor'];
			$where[] = "lower(mpd_nama_pendonor) like lower('%$nama_donor%')";
		}

		// Search by alamat
		if (!empty($params['cari_alamat_donor'])) {
			$alamat_donor = $params['cari_alamat_donor'];
			$where[] = "lower(mpd_alamat) like lower('%$alamat_donor%')";
		}

		// Search by rhesus
		if (!empty($params['cari_rhesus'])) {
			$rhesus = $params['cari_rhesus'];
			$where[] = "mpd.mpd_rhesus = '$rhesus'";
		}

		$clause = '';

		if (count($where)) {
			$clause = 'where ' . implode(' and ', $where);
			$sql = $this->sqlListDataDonor($clause);
			$sql .= " order by tmcp_tgl_registrasi desc";

			// DEBUG: Log the query
			log_message('debug', 'Query Kunjungan Donor: ' . $sql);

			$query = $this->db->query($sql);

			return $query;
		} else {
			return false;
		}
	}

	public function dbInsertDonor($params) {

		// validasi field selectpegawai (nama petugas)
		if (empty($params['selectpegawai']) || $params['selectpegawai'] === '') {
			return false; // return false jika validasi gagal
		}

		// begin transaction
		$this->db->trans_begin();

		/*
		 *  1. insert into mst_pendonor_darah
		 */

		//$no_kartu_donor = $params['no_kartu_donor'];
		$nama_donor = strtoupper($params['namaDonor']);
		//$tgl_daftar = $params['tgl_daftar'];
		$user_id = $this->session->userdata('userid');
		$tempat_lahir = strtoupper($params['tempatLahir']);
		$tanggal_lahir = $params['tanggalLahir'];
		$jenis_kelamin = strtoupper($params['jenisKelamin']);
		$no_hp = $params['noHp'];
		$no_identitas = $params['noIdentitas'];
		$warga_negara = $params['wargaNegara'];
		$alamat_rumah = strtoupper($params['alamatRumah']);
		$rt = $params['rt'];
		$rw = $params['rw'];
		$kode_pos = $params['kodePos'];
		$golongan_darah = $params['golonganDarah'];
        $golongan_darah_rhesus = $params['golonganDarahRhesus'];
		$agama = $params['agama'];
		$negara = $params['negara'];
		$propinsi = $params['propinsi'];
		$kota_kabupaten = $params['kotaKabupaten'];
		$kecamatan = $params['kecamatan'];
		$kelurahan = $params['kelurahan'];
		$pekerjaan = $params['pekerjaan'];
        $namapegawai = $params['selectpegawai'];
        $namafoto = $params['photo'];
        $catatan_pendonor = $params['catatanPendonor'];

		$data_donor = array(
			//'mpd_no_kartu' => $no_kartu_donor,
			'mpd_nama_pendonor' => $nama_donor,
			'mpd_userdaftar' => $user_id,
			'mpd_tmp_lhr' => $tempat_lahir,
			'mpd_gender' => $jenis_kelamin,
			'mpd_notelp' => $no_hp,
			'mpd_noident' => $no_identitas,
			'mpd_status_wni' => $warga_negara,
			'mpd_alamat' => $alamat_rumah,
			'mpd_rt' => $rt,
			'mpd_rw' => $rw,
			'mpd_kodepos' => $kode_pos,
            'mpd_rhesus' => $golongan_darah_rhesus,
			'ref_goldar_rgd_kode' => $golongan_darah,
			'ref_agama_rag_kode' => $agama,
			'ref_negara_rne_kode' => $negara,
			'ref_propinsi_rpr_kode' => $propinsi,
			'ref_kotakab_rko_kode' => $kota_kabupaten,
			'ref_kecamatan_rkc_kode' => $kecamatan,
			'ref_kelurahan_rkl_kode' => $kelurahan,
			'ref_pekerjaan_rpk_kode' => $pekerjaan,
			'mpd_userupdate' => $user_id,
            'mst_pegawai_mpg_kode_petugas' => $namapegawai,
            'mpd_file_photo' => $namafoto,
            'mpd_catatan' => $catatan_pendonor,
            'mpd_is_pegawai_rs' => '0'
		);

		// get mpd_no_kartu from function:FGetNoKartuDonor
		$mpd_no_kartu = $this->db->query('SELECT f_get_no_kartu_donor() AS no_kartu_donor')->row()->no_kartu_donor;

		$this->db->set("mpd_no_kartu", $mpd_no_kartu);
		$this->db->set("mpd_tgl_lhr", "to_date('$tanggal_lahir','dd-mm-yyyy')", false);
		$this->db->set("mpd_tgldaftar", "current_date", false);
		$this->db->set("mpd_lastupdate", "current_date", false);

		$this->db->insert("mst_pendonor_darah", $data_donor);

		/*
		 *  2.insert into trans_med_check_pendonor
		 */
		$arr_data_donor = $this->dbGetDataDonorById($mpd_no_kartu)->row_array();

		$arr_data_donor = array_merge($arr_data_donor, array('tgl_daftar' => $params['tglDaftar']));
        $id_register_online = $params['idRegisterOnline'];
        $lokasi_agenda_uptd = $params['lokasiAgendaUptd'];
        $id_kel_donor_darah = $params['idKelDonorDarah'];
        $id_agenda_donor = $params['idAgendaDonor'];
        if($id_register_online){
            $arr_data_donor = array_merge($arr_data_donor, array('id_register_online' => $id_register_online, 'lokasi_agenda_uptd' => $lokasi_agenda_uptd, 'id_agenda_donor'=> $id_agenda_donor, 'id_kel_donor_darah'=>$id_kel_donor_darah));
        }

		$this->dbInsertTransMedCheckPendonor($arr_data_donor);

		if ($this->db->trans_status() == true) {
			$this->db->trans_commit();

			return array(
				'status' => true,
				'no_kartu' => $mpd_no_kartu
			);
		} else {
			$this->db->trans_rollback();

			return false;
		}
	}

	/*
	 *  columns name refers to dbGetDataDonorById
	 */

	public function dbInsertTransMedCheckPendonor($arr_data_donor) {

		$user_id = $this->session->userdata('userid');

		$tmcp_id = $this->pg_get_sequence('sc_trans_med_check_pendonor');
		$tgl_daftar = $arr_data_donor['tglDaftar'];
        $id_register_online = $arr_data_donor['idRegisterOnline'];
        $lokasi_agenda_uptd = $arr_data_donor['lokasiAgendaUptd'];
        $id_agenda_donor = $arr_data_donor['idAgendaDonor'];
        $id_kel_donor_darah = $arr_data_donor['idKelDonorDarah'];
        if($id_register_online){
            $this->db->set('trans_req_donor_darah_trdd_id',$id_register_online);
        }
        if($id_agenda_donor){
            $this->db->set('trans_agenda_uptd_taum_id',$id_agenda_donor);
        }
        if($lokasi_agenda_uptd){
            $this->db->set('tmcp_lokasi_donor',$lokasi_agenda_uptd);
        }
        if($id_kel_donor_darah){
            $this->db->set('mst_kel_donor_drh_mkdd_kd',$id_kel_donor_darah);
        }

        $tglRegistrasi = date('Y-m-d H:i:s', strtotime($tgl_daftar . ' ' . date('H:i:s')));

		$this->db->set('tmcp_id', $tmcp_id, false);
		//$this->db->set('tmcp_tgl_med_check', "to_date('$tgl_daftar' || ' ' || to_char(sysdate, 'hh24:mi:ss'), 'dd-mm-yyyy hh24:mi:ss')", false);
		$this->db->set('tmcp_tgl_registrasi', $tglRegistrasi);
		//$this->db->set('tmcp_noreg_med_check', '');
		$this->db->set('mst_pend_drh_mpd_no_kartu', $arr_data_donor['no_kartu']);
		$this->db->set('tmcp_jenis_donor', "1"); // "1"=sukarela,"2"=pengganti
		$this->db->set('tmcp_is_luar_rs', '0');
		$this->db->set('tmcp_norm', "null", false);
		$this->db->set('tmcp_nama_pasien', "null", false);
		$this->db->set('tmcp_nama_rs', "null", false);
		$this->db->set('tmcp_bb','null', false);
		$this->db->set('tmcp_tb', 'null', false);
		$this->db->set('ref_goldar_rgd_kode', $arr_data_donor['golonganDarahKode']);
		$this->db->set('tmcp_rhesus', $arr_data_donor['rhesusKode']); //"1"=posistif,"2"=negatif
		$this->db->set('tmcp_tekanan_darah_atas', "null", false);
		$this->db->set('tmcp_tekanan_darah_bawah', "null", false);
		$this->db->set('tmcp_tgl_donasi_terakhir', "null", false);
        $this->db->set('tmcp_status_apheresis', "0", false);
        $this->db->set('tmcp_is_resident', "0", false);
		$this->db->set('tmcp_donasi_ke', "null", false);
		$this->db->set('tmcp_uptd_muptd_kode', "null", false);
		$this->db->set('tmcp_status_diterima', "null", false);
		$this->db->set('mst_pegawai_mpg_kode_hb', "null", false);
		$this->db->set('tmcp_nama_petugas_hb', "null", false);
		$this->db->set('mst_pegawai_mpg_kode_aftap', "null", false);
		$this->db->set('tmcp_nama_petugas_aftap', "null", false);
		$this->db->set('mst_pegawai_mpg_kode_dkt', "null", false);
		$this->db->set('tmcp_nama_petugas_dkt', "null", false);
		$this->db->set('tmcp_isbatal', '0');
		$this->db->set('tmcp_ket_batal', "null", false);
		$this->db->set('tmcp_insertdate', "current_date", false);
		$this->db->set('tmcp_userinsert', $user_id);
		$this->db->set('tmcp_bataldate', "null", false);
		$this->db->set('tpbyr_userbatal', "null", false);
		$this->db->set('tmcp_lastupdate', "current_date", false);
		$this->db->set('tmcp_userupdate', $user_id);
		$this->db->set('tmcp_alasan', "null", false);

		$insert = $this->db->insert("trans_med_check_pendonor");

		return $insert;
	}

	public function dbUpdateDonor($params) {

		// validasi field selectpegawai (nama petugas)
		if (empty($params['selectpegawai']) || $params['selectpegawai'] === '') {
			return false; // return false jika validasi gagal
		}

		// begin transaction
		$this->db->trans_begin();

		/*
		 *  1. update mst_pendonor_darah
		 */
		//$no_kartu_donor = $params['no_kartu_donor'];
		$nama_donor = strtoupper($params['namaDonor']);
		$tgl_daftar = $params['tglDaftar'];
		$user_id = $this->session->userdata('userid');
		$tempat_lahir = strtoupper($params['tempatLahir']);
		$tanggal_lahir = $params['tanggalLahir'];
		$jenis_kelamin = strtoupper($params['jenisKelamin']);
		$no_hp = $params['noHp'];
		$no_identitas = $params['noIdentitas'];
		$warga_negara = $params['wargaNegara'];
		$alamat_rumah = strtoupper($params['alamatRumah']);
		$rt = $params['rt'];
		$rw = $params['rw'];
		$kode_pos = $params['kodePos'];
		$golongan_darah = $params['golonganDarah'];        
        $golongan_darah_rhesus = $params['golonganDarahRhesus'];
		$agama = $params['agama'];
		$negara = $params['negara'];
		$propinsi = $params['propinsi'];
		$kota_kabupaten = $params['kotaKabupaten'];
		$kecamatan = $params['kecamatan'];
		$kelurahan = $params['kelurahan'];
		$pekerjaan = $params['pekerjaan'];
        $namapegawai = $params['selectpegawai'];
        $catatan_pendonor = $params['catatanPendonor'];

		$data_donor = array(
			//'mpd_no_kartu' => $no_kartu_donor,
			'mpd_nama_pendonor' => $nama_donor,
			'mpd_userdaftar' => $user_id,
			'mpd_tmp_lhr' => $tempat_lahir,
			'mpd_gender' => $jenis_kelamin,
			'mpd_notelp' => $no_hp,
			'mpd_noident' => $no_identitas,
			'mpd_status_wni' => $warga_negara,
			'mpd_alamat' => $alamat_rumah,
			'mpd_rt' => $rt,
			'mpd_rw' => $rw,
			'mpd_kodepos' => $kode_pos,
            'mpd_rhesus' => $golongan_darah_rhesus,
			'ref_goldar_rgd_kode' => $golongan_darah,
			'ref_agama_rag_kode' => $agama,
			'ref_negara_rne_kode' => $negara,
			'ref_propinsi_rpr_kode' => $propinsi,
			'ref_kotakab_rko_kode' => $kota_kabupaten,
			'ref_kecamatan_rkc_kode' => $kecamatan,
			'ref_kelurahan_rkl_kode' => $kelurahan,
			'ref_pekerjaan_rpk_kode' => $pekerjaan,
			'mpd_userupdate' => $user_id,
            'mst_pegawai_mpg_kode_petugas' => $namapegawai,
            'mpd_catatan' => $catatan_pendonor
		);

		$no_kartu_donor = $params['noKartuDonor'];

		$this->db->set("mpd_tgl_lhr", "to_date('$tanggal_lahir','dd-mm-yyyy')", false);
		$this->db->set("mpd_lastupdate", "current_date", false);

		$this->db->where("mpd_no_kartu", $no_kartu_donor);
		$this->db->update("mst_pendonor_darah", $data_donor);



		/*
		 *  2. update trans_med_check_pendonor
		 */
		$arr_data_donor = $this->dbGetDataDonorById($no_kartu_donor)->row_array();

		$tmcp_id = $params['tmcp_id'];

		// update golongan darah
        // update 2025-03-10 wendy
        if (!empty($tmcp_id)) {
    		$this->db->set('ref_goldar_rgd_kode', $arr_data_donor['golongan_darah_kode']);
    		$this->db->set('tmcp_rhesus', $arr_data_donor['rhesus_kode']); //"1"=positif,"2"=negatif
    		$this->db->set('tmcp_lastupdate', "current_date", false);
    		$this->db->set('tmcp_userupdate', $user_id);

    		$this->db->where('tmcp_id', $tmcp_id);
    		$this->db->update("trans_med_check_pendonor");
        }

		if ($this->db->trans_status() == true) {
			$this->db->trans_commit();

			return true;
		} else {
			$this->db->trans_rollback();

			return false;
		}
	}

    public function updateFoto($no_kartu_donor, $nama_file_foto) {
        $this->db->set('mpd_file_photo', $nama_file_foto);
        $this->db->where("mpd_no_kartu", $no_kartu_donor);
        $this->db->update("mst_pendonor_darah");
        return 1;
    }

	public function dbGetDataExistBeforeReg($params) {
		$nama_donor = $params['nama_donor'];
		$tanggal_lahir = $params['tanggal_lahir'];

		$query = $this->db->query('

					select 	mpd.mpd_no_kartu "no_kartu"
							,mpd.mpd_nama_pendonor "nama_donor"
							,upper(mpd.mpd_gender) "jenis_kelamin"
							,mpd.ref_goldar_rgd_kode  as  "golongan_darah_kode"
							,rg.rgd_nama  as  "golongan_darah_nama"
							,to_char(mpd.mpd_tgl_lhr, \'dd-mm-yyyy\') "tgl_lahir"
							,to_char(mpd.mpd_tgl_lhr, \'dd-mm-yyyy\') || \' / \' ||
							(
								floor(extract(year from age(current_date, mpd.mpd_tgl_lhr))) || \' th\'
								|| \' \' || floor(extract(month from age(current_date, mpd.mpd_tgl_lhr))) || \' bl\'
								|| \' \' || floor(extract(day from age(current_date, mpd.mpd_tgl_lhr))) || \' hari\'
							) as "tgl_lahir_umur"
							,mpd.mpd_alamat "alamat"
							,mpd.mpd_notelp "no_hp"
					from mst_pendonor_darah mpd
					left join ref_goldar rg on rg.rgd_kode = mpd.ref_goldar_rgd_kode
					where
							date(mpd.mpd_tgl_lhr) = to_date(\'' . $tanggal_lahir . '\', \'dd-mm-yyyy\')
							and lower(mpd.mpd_nama_pendonor) like lower(\'%\' || \'' . $nama_donor . '\' || \'%\')
					');

		return $query;
	}

	function db_get_donor_by_id_today($no_kartu) {
		$query = $this->db->query("
			select * 
			from trans_med_check_pendonor tmcp
			WHERE tmcp.mst_pend_drh_mpd_no_kartu = '$no_kartu' AND tmcp_tgl_registrasi::date = current_date	and tmcp.tmcp_isbatal = '0'
		");

		return $query;
	}

    function dbGetNamaPegawai() {
        $query = $this->db->query("
           SELECT DISTINCT
                mp.mpg_kode AS kode,
                mp.mpg_nama,
                mp.mpg_nip,
                TRIM(mp.mpg_gelar_depan) AS mpg_gelar_depan,
                mp.mpg_gelar_belakang
            FROM mst_pegawai mp
            WHERE mp.mst_smf_msmf_kode IS NULL
            ORDER BY mp.mpg_nama ASC
        ");
        return $query;
    }

    # n_n
    # bypas all method db_get_nama_pegawai
    # sebelumnya cammlecase jadi snakecase
    # error di beberapa method yg sudah diubah ke snakease
    public function db_get_nama_pegawai(){
        $this->dbGetNamaPegawai();
    }

    function dbGetNamaPegawaiForSelect2($params = array()) {
        $search_condition = '';
        $search = $params['search'] ?? '';
        if (!empty($search)) {
            $search = trim($this->db->escape_str($search));
            $search_condition = "and (lower(mp.mpg_nama) like lower('%{$search} %') 
                                   or lower(mp.mpg_nip) like lower('%{$search}%') 
                                   or lower(mp.mpg_gelar_depan) like lower('%{$search}%')
                                   or lower(mp.mpg_gelar_belakang) like lower('%{$search}%'))";
        }
        
        $sql = "
            select
                mpg_kode as id,
                trim(concat(trim(mpg_gelar_depan),' ',mpg_nama,' ',mpg_gelar_belakang)) as text,
                mpg_nama,
                mpg_nip,
                mpg_gelar_depan,
                mpg_gelar_belakang
            from (
                select distinct
                    mp.mpg_kode,
                    mp.mpg_nama,
                    mp.mpg_nip,
                    mp.mpg_gelar_depan,
                    mp.mpg_gelar_belakang
                from mst_pegawai mp
                where mp.mst_smf_msmf_kode is null
                $search_condition
                order by mp.mpg_nama asc
            )sub_mst_pegawai
        ";
        
        $query = $this->db->query($sql);
        return $query;
    }

    public function dbGetDataHistoryDonorById($no_kartu) {
        $sql = '
                select 
                    mpd.mpd_no_kartu "no_kartu",
                    mpd.mpd_nama_pendonor "nama_pendonor",
                    to_char(tmcp.tmcp_tgl_registrasi, \'dd-mm-yyyy hh24:mi:ss\') "tgl_reg_kunjungan",
                    to_char(tmcp.tmcp_tgl_registrasi, \'yyyy-mm-dd hh24:mi:ss\') "sort_tgl_reg_kunjungan",
                    tmcp.tmcp_bb "bb",
                    tmcp.tmcp_rhesus "rhesus",
                    tpld.tpld_kode_labu "barcode_kantong_darah",
                    rg.rgd_nama "golongan_darah_nama",
                    tpld.tpld_kode_fisik "no_kantong_darah",
                    to_char(tpld.tpld_tgl_penerimaan, \'dd-mm-yyyy hh24:mi:ss\') "tgl_terima_darah",
                    to_char(tpld.tpld_tgl_penerimaan, \'yyyy-mm-dd hh24:mi:ss\') "sort_tgl_terima_darah"
                    ,STRING_AGG(rstd.rstd_kode, \' | \' ORDER BY rstd.rstd_kode)
                    AS "reaktif_kode"
                        ,STRING_AGG(rstd.rstd_nama, \' | \' ORDER BY rstd.rstd_kode)
                    AS "reaktif_nama"
                        ,STRING_AGG(CASE 
                                WHEN tsld.tsld_hasil = \'1\'
                                    THEN \'reaktif\'
                                ELSE \'tidak reaktif\'
                                END, \' | \' ORDER BY rstd.rstd_kode)
                    AS "hasil_skrining"
                        ,STRING_AGG(tsld.tsld_hasil, \' | \' ORDER BY rstd.rstd_kode)
                    AS "hasil_skrining_status"
                    ,rag.rag_kode "agama_kode"
                    ,rag.rag_nama "agama_teks"
                    ,upper(tmcp.tmcp_nama_pasien) "nama_pasien"
                    ,(
                        case 
                                when tmcp_jenis_donor = \'1\' then \'sukarela\'
                                when tmcp_jenis_donor = \'2\' then \'pengganti\'
                                else \'sukarela\'
                        end         
                    ) "jenis_donor_teks"
                from mst_pendonor_darah mpd
                left join trans_med_check_pendonor tmcp on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
                left join trans_penerimaan_labu_darah tpld on tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id
                left join ref_goldar rg on rg.rgd_kode = mpd.ref_goldar_rgd_kode
                left join (
                    select  row_number()
                                over (partition by sub_tsld.tsld_kode_labu, sub_tsld.ref_skrin_tes_drh_rstd_kode order by sub_tsld.tsld_id desc) as rn
                            , sub_tsld.*
                    from trans_skrining_labu_darah sub_tsld
                ) tsld on tsld.tsld_kode_labu = tpld.tpld_kode_labu and tsld.rn = \'1\' --and tsld.tsld_hasil = \'1\'
                left join ref_skrining_tes_darah rstd on rstd.rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
                left join ref_agama rag on rag.rag_kode = mpd.ref_agama_rag_kode
                where   tpld.tpld_kode_labu_asal is null
                        and mpd.mpd_no_kartu = \'' . $no_kartu . '\'
                group by
                        mpd.mpd_no_kartu,
                        mpd.mpd_nama_pendonor,
                        tmcp.tmcp_tgl_registrasi,
                        tmcp.tmcp_bb,
                        tmcp.tmcp_rhesus,
                        tpld.tpld_kode_labu,
                        rg.rgd_nama,
                        tpld.tpld_kode_fisik,
                        tpld.tpld_tgl_penerimaan,
                        rag.rag_kode,
                        rag.rag_nama,
                        tmcp.tmcp_nama_pasien,
                        tmcp_jenis_donor
                order by tmcp_tgl_registrasi desc, tpld.tpld_kode_labu
            ';
        $query = $this->db->query($sql);

        return $query;
    }
    public function dbGetDataRegOnlineDonorByParams($params) {

        $where = array();
        if (!empty($params['cb_cari_tgl_lahir_donor_reg_online']) && !empty($params['cari_tgl_lahir_donor'])) {

            $cari_tgl_lahir_donor = $params['cari_tgl_lahir_donor'];
            $this->db->where("trdd_tanggal_lahir::date = to_date('" . $cari_tgl_lahir_donor . "', 'DD-MM-YYYY')");
            $where[] = $cari_tgl_lahir_donor;
        }

        if (!empty($params['cb_cari_tgl_req_donor']) && !empty($params['cari_tgl_req_donor_awal']) && !empty($params['cari_tgl_req_donor_akhir'])) {

            $tgl_awal = $params['cari_tgl_req_donor_awal'];
            $tgl_akhir = $params['cari_tgl_req_donor_akhir'];
            $this->db->where("trdd_tgl_request::date BETWEEN to_date('" . $tgl_awal . "', 'DD-MM-YYYY') AND to_date('" . $tgl_akhir . "', 'DD-MM-YYYY')", NULL, FALSE);
            $where[] = "$tgl_awal";
        }
        if (!empty($params['cb_cari_tgl_rencana_donor']) && !empty($params['cari_tgl_rencana_donor_awal']) && !empty($params['cari_tgl_rencana_donor_akhir'])) {

            $tgl_awal_rencana = $params['cari_tgl_rencana_donor_awal'];
            $tgl_akhir_rencana = $params['cari_tgl_rencana_donor_akhir'];
            $where_clause = "trdd_tanggal_rencana::date BETWEEN to_date('" . $tgl_awal_rencana . "', 'DD-MM-YYYY') AND to_date('" . $tgl_akhir_rencana . "', 'DD-MM-YYYY')";
            $this->db->where($where_clause, NULL, FALSE);
            $where[] = "$tgl_awal_rencana";
        }

        if (!empty($params['cb_cari_no_kartu_donor_reg_online']) && !empty($params['cari_no_kartu_donor'])) {

            $no_kartu_donor = $params['cari_no_kartu_donor'];
              $this->db->where("trdd_no_kartu_donor",$no_kartu_donor);
            $where[] = $no_kartu_donor;
        }

        if (!empty($params['cb_cari_nama_donor_reg_online']) && !empty($params['cari_nama_donor'])) {

            $nama_donor = $params['cari_nama_donor'];
           $this->db->where("lower(trdd_nama) LIKE lower('%" . $nama_donor . "%')");
            $where[] = $nama_donor;
        }

        if (isset($params['cb_cari_alamat_donor_reg_online']) && !empty($params['cari_alamat_donor'])) {

            $alamat_donor = $params['cari_alamat_donor'];
            $this->db->where("lower(trdd_nama_alamat) LIKE lower('%" . $alamat_donor . "%')");   
            $where[] = $alamat_donor;
        }
        if (isset($params['input_frommdl_cari_rencana_online_donor'])) {

            $flag_modal_cari_pendonor = $params['input_frommdl_cari_rencana_online_donor'];
            if($flag_modal_cari_pendonor == '1'){
                $status_donor_data = $params['cari_status_donor'];
                if($status_donor_data == '1'){
                    $this->db->where("tmcp.trans_req_donor_darah_trdd_id is null");
                }else if($status_donor_data == '2'){
                    $this->db->where("tmcp.trans_req_donor_darah_trdd_id is not null");
                }else{
                     $this->db->order_by('tmcp.trans_req_donor_darah_trdd_id desc');
                }
              
            }
           
        }
        if (isset($params['cari_kegiatan_donor'])) {
            $id_kegiatan = $params['cari_kegiatan_donor'];
            if($id_kegiatan){
               $this->db->where("trdd.trans_agenda_uptd_taum_id", $id_kegiatan);
            }
            $where[] = $id_kegiatan;
           
        }
        if (isset($params['tr_id_pendonor_online'])) {
            $id_pendonor_online = $params['tr_id_pendonor_online'];
            $tr_id_pendonor_online = $params['tr_id_pendonor_online'];
            if($tr_id_pendonor_online){
               $this->db->where("trdd.trdd_id", $tr_id_pendonor_online);
            }
            $where[] = $id_pendonor_online;
           
        }

        if (count($where)) {
            $this->db->select('distinct trdd.trdd_id as "id_register_online"', false);
            $this->db->select('initcap(trdd.trdd_nama) as "nama_donor"', false);
            $this->db->select('upper(trdd.trdd_gender) as "jenis_kelamin"', false); 
            $this->db->select('initcap(trdd.trdd_tempat_lahir) as "tempat_lahir"', false);
            $this->db->select('to_char(trdd.trdd_tanggal_lahir, \'dd-mm-yyyy\') as "tgl_lahir"', false);
            $this->db->select('to_char(trdd.trdd_tanggal_lahir, \'yyyy-mm-dd\') as "sort_tgl_lahir"', false);
            $this->db->select("
                to_char(trdd.trdd_tanggal_lahir, 'DD-MM-YYYY') || ' / ' ||
                (EXTRACT(YEAR FROM age(current_date, trdd.trdd_tanggal_lahir)) || ' th ' ||
                 EXTRACT(MONTH FROM age(current_date, trdd.trdd_tanggal_lahir)) || ' bl ' ||
                 EXTRACT(DAY FROM age(current_date, trdd.trdd_tanggal_lahir)) || ' hari')
                AS \"tgl_lahir_umur\"", false);
            $this->db->select("
            (EXTRACT(YEAR FROM age(current_date, trdd.trdd_tanggal_lahir)) || ' th ' ||
             EXTRACT(MONTH FROM age(current_date, trdd.trdd_tanggal_lahir)) || ' bl ' ||
             EXTRACT(DAY FROM age(current_date, trdd.trdd_tanggal_lahir)) || ' hari')
            AS \"umur\"", false);
            $this->db->select('trdd.ref_agama_rag_kode as "agama_kode"', false);
            $this->db->select('trdd.trdd_no_ident as "no_identitas"', false);
            $this->db->select('trdd.trdd_telp as "no_hp"', false);
            $this->db->select('initcap(trdd.trdd_nama_alamat) as "alamat"', false);
            $this->db->select('trdd.trdd_rt as "rt"', false);
            $this->db->select('trdd.trdd_rw as "rw"', false);
            $this->db->select('trdd.trdd_bb as "berat_badan"', false);
            $this->db->select('trdd.trdd_tb as "tinggi_badan"', false);

            $this->db->select("
            trim(
                CASE 
                    WHEN trdd.trdd_no_kartu_donor ~ '^[0-9]+$' AND trdd.trdd_no_kartu_donor <> '0'
                        THEN trdd.trdd_no_kartu_donor
                    ELSE ''
                END
            ) AS \"no_kartu\"", false);
            $this->db->select('trdd.ref_pekerjaan_rpk_kode as "pekerjaan_kode"', false);
            $this->db->select('trdd.ref_propinsi_rpr_kode as "propinsi_kode"', false);

            $this->db->select('trdd.ref_kotakab_rko_kode as "kota_kode"', false);
            $this->db->select('rkokab.rko_nama as "kota_nama"', false);
            $this->db->select('trdd.ref_kecamatan_rkc_kode as "kecamatan_kode"', false);
            $this->db->select('trdd.ref_kelurahan_rkl_kode as "kelurahan_kode"', false);
            $this->db->select('to_char(trdd.trdd_tgl_donor_terakhir, \'dd-mm-yyyy\') as "tgl_donor_terakhir"', false);
            $this->db->select('trdd.trdd_donor_ke as "donasi_ke"', false); 
            $this->db->select('trdd.trdd_status_pendonor as "status"', false);
            $this->db->select('trdd.ref_goldar_rgd_kode as "golongan_darah_kode"', false);
            $this->db->select('rg.rgd_nama  as  "golongan_darah_nama" ', false);
            $this->db->select('trdd.trdd_tempat_donor_terakhir as "tempat_donor"', false);
            $this->db->select('to_char(trdd.trdd_tgl_request, \'dd-mm-yyyy hh24:mi:ss\') as "tgl_registrasi_online"', false);
            $this->db->select('to_char(trdd.trdd_tanggal_rencana, \'dd-mm-yyyy\') as "tgl_rencana"', false);
            $this->db->select('tmcp.trans_req_donor_darah_trdd_id as "kode_donor_sudah_diambil"', false);
            $this->db->select('trdd.trdd_no_antrian_kegiatan as "no_antrian"', false); 
            $this->db->select('trdd.trans_kegiatan_uptd_tku_id as "kegiatan_uptd"', false);
            $this->db->select('tku.tku_nama_kegiatan as "nama_kegiatan_uptd"', false);
            $this->db->select('tku.tku_lokasi as "lokasi_kegiatan_uptd"', false); 
            $this->db->select('trdd.trans_agenda_uptd_taum_id as "kegiatan_agenda_uptd"', false);
            $this->db->select('taum.taum_nama_agenda as "nama_agendan_uptd"', false);
            $this->db->select('taum.taum_lokasi as "lokasi_agenda_uptd"', false); 
            $this->db->select('taum.mst_kel_donor_drh_mkdd_kd as "id_kel_donor_darah"', false); 
            $this->db->join('ref_goldar rg','rg.rgd_kode = trdd.ref_goldar_rgd_kode', 'left');
            $this->db->join('ref_kotakab rkokab', 'rkokab.rko_kode = trdd.ref_kotakab_rko_kode', 'left');
            $this->db->join('trans_med_check_pendonor tmcp','tmcp.trans_req_donor_darah_trdd_id = trdd.trdd_id', 'left');
            $this->db->join('trans_kegiatan_uptd tku','tku.tku_id = trdd.trans_kegiatan_uptd_tku_id', 'left');
            $this->db->join('trans_agenda_uptd_mobile taum','taum.taum_id = trdd.trans_agenda_uptd_taum_id', 'left');
            $this->db->join('mst_kelompok_donor_darah mkdd','taum.mst_kel_donor_drh_mkdd_kd = mkdd.mkdd_kode', 'left');
            $query = $this->db->get("trans_request_donor_darah trdd");
            return $query;
        } else {
            return false;
        }
    }
    public function dbGetDataKegiatanDonor() {
        $this->db->select('taum.taum_id as id', false);
        $this->db->select('mkdd.mkdd_nama as penyelenggara', false);
        $this->db->select('taum.taum_nama_agenda as nama_kegiatan_uptd', false);
        $this->db->select('taum.taum_lokasi as lokasi_kegiatan_uptd', false);

        $this->db->from('trans_agenda_uptd_mobile taum');
        $this->db->join('mst_kelompok_donor_darah mkdd', 'mkdd.mkdd_kode = taum.mst_kel_donor_drh_mkdd_kd', 'left');

        $this->db->order_by('taum.taum_nama_agenda', 'asc');
        $this->db->where("(taum.taum_is_batal = '0' OR date(now()) BETWEEN date(taum.taum_tgl_rencana_awal) AND date(taum.taum_tgl_rencana_akhir))", null, false);

        $query = $this->db->get();

        return $query;
    }

    public function dbGetDataPenangguhanById($no_kartu) {
        if (!empty($no_kartu)) {
           $query = $this->db->query("
                select
                    max(tgl_reg) filter (where penangguhan_jenis = 'sementara') as \"penangguhan_sementara_tgl_reg\",
                    max(kode)    filter (where penangguhan_jenis = 'sementara') as \"penangguhan_sementara_kode\",
                    max(nama)    filter (where penangguhan_jenis = 'sementara') as \"penangguhan_sementara_nama\",
                    max(ket)     filter (where penangguhan_jenis = 'sementara') as \"penangguhan_sementara_ket\",
                    max(durasi)  filter (where penangguhan_jenis = 'sementara') as \"penangguhan_sementara_durasi\",
                    max(akhir)   filter (where penangguhan_jenis = 'sementara') as \"penangguhan_sementara_akhir\",
                    max(tgl_reg) filter (where penangguhan_jenis = 'permanen')  as \"penangguhan_permanen_tgl_reg\",
                    max(kode)    filter (where penangguhan_jenis = 'permanen')  as \"penangguhan_permanen_kode\",
                    max(nama)    filter (where penangguhan_jenis = 'permanen')  as \"penangguhan_permanen_nama\",
                    max(ket)     filter (where penangguhan_jenis = 'permanen')  as \"penangguhan_permanen_ket\",
                    max(durasi)  filter (where penangguhan_jenis = 'permanen')  as \"penangguhan_permanen_durasi\",
                    max(akhir)   filter (where penangguhan_jenis = 'permanen')  as \"penangguhan_permanen_akhir\"
                from (
                    select *
                    from (
                        select
                            tbl_penangguhan.*
                        from (
                            select
                                case 
                                    when rpd.rpd_is_permanen = '1' then 'permanen'
                                    when rpd.rpd_is_permanen = '0' then 'sementara'
                                end as penangguhan_jenis,
                                to_char(tmcp.tmcp_tgl_med_check, 'DD-MM-YYYY') as tgl_reg,
                                rpd.rpd_kode as kode,
                                rpd.rpd_nama as nama,
                                tmcp.tmcp_alasan as ket,
                                case 
                                    when rpd.rpd_is_permanen = '0' 
                                    then rpd.rpd_durasi_penangguhan || ' ' || rpd.rpd_jenis_waktu 
                                end as durasi,
                                to_char(
                                    case 
                                        when rpd.rpd_jenis_waktu = 'tahun' 
                                            then tmcp.tmcp_tgl_med_check + (rpd.rpd_durasi_penangguhan * 12 || ' month')::interval
                                        when rpd.rpd_jenis_waktu = 'bulan' 
                                            then tmcp.tmcp_tgl_med_check + (rpd.rpd_durasi_penangguhan || ' month')::interval
                                        when rpd.rpd_jenis_waktu = 'hari'  
                                            then tmcp.tmcp_tgl_med_check + (rpd.rpd_durasi_penangguhan || ' day')::interval
                                    end
                                , 'DD-MM-YYYY') as akhir,
                                row_number() over (
                                    partition by rpd.rpd_is_permanen 
                                    order by 
                                        case 
                                            when rpd.rpd_jenis_waktu = 'tahun' 
                                                then tmcp.tmcp_tgl_med_check + (rpd.rpd_durasi_penangguhan * 12 || ' month')::interval
                                            when rpd.rpd_jenis_waktu = 'bulan' 
                                                then tmcp.tmcp_tgl_med_check + (rpd.rpd_durasi_penangguhan || ' month')::interval
                                            when rpd.rpd_jenis_waktu = 'hari'  
                                                then tmcp.tmcp_tgl_med_check + (rpd.rpd_durasi_penangguhan || ' day')::interval
                                        end asc
                                ) as rn
                            from trans_med_check_pendonor tmcp
                            join ref_penangguhan_donor rpd 
                                on rpd.rpd_kode = tmcp.ref_penangguhan_donor_rpd_kd
                            where tmcp.mst_pend_drh_mpd_no_kartu = " . $this->db->escape($no_kartu) . "
                              and tmcp.tmcp_isbatal = '0'
                              and (
                                    (rpd.rpd_is_permanen = '0' 
                                     and current_date <= (
                                        case 
                                            when rpd.rpd_jenis_waktu = 'tahun' 
                                                then tmcp.tmcp_tgl_med_check + (rpd.rpd_durasi_penangguhan * 12 || ' month')::interval
                                            when rpd.rpd_jenis_waktu = 'bulan' 
                                                then tmcp.tmcp_tgl_med_check + (rpd.rpd_durasi_penangguhan || ' month')::interval
                                            when rpd.rpd_jenis_waktu = 'hari'  
                                                then tmcp.tmcp_tgl_med_check + (rpd.rpd_durasi_penangguhan || ' day')::interval
                                        end
                                     )::date)
                                    or rpd.rpd_is_permanen = '1'
                              )
                        ) tbl_penangguhan
                        where tbl_penangguhan.rn = 1
                    ) tbl_utama
                ) tbl
            ");

            return $query;
        }
    }

    # n_n
    # 28/11/2024
    # get data pendonor untuk cek status cekal permanen
    public function getDetailPendonor( $no_kartu ){
        $this->db->where("mpd_no_kartu", $no_kartu);
        $this->db->where("mpd_is_cekal_permanen","1");
        $this->db->select("nvl(mpd_is_cekal_permanen,0) as is_cekal");
        $this->db->select("mpd_alasan_cekal_permanen as alasan_cekal");
        return $this->db->get("mst_pendonor_darah ");
    }

    public function checkStatusCekalPendonor($no_kartu){
        $query = $this->db->query("select * from(
           select 
                racdd.racdd_nama,
                tmcp.tmcp_is_cekal_permanen,
                tmcp.tmcp_jml_hari_cekal,
                tmcp.ref_als_cekal_dnr_drh_racdd_kd,
                to_char(tmcp.tmcp_tgl_med_check, 'DD-MM-YYYY') as tmcp_tgl_med_check,
                to_char(tmcp.tmcp_tgl_med_check + (tmcp.tmcp_jml_hari_cekal || ' day')::interval, 'DD-MM-YYYY') as tgl_donor_selanjutnya,
                row_number() over (
                    partition by tmcp.mst_pend_drh_mpd_no_kartu 
                    order by tmcp.tmcp_tgl_med_check desc
                ) as rn
            from trans_med_check_pendonor tmcp
            left join ref_alasan_cekal_donor_darah racdd on racdd.racdd_kode = tmcp.ref_als_cekal_dnr_drh_racdd_kd
            where tmcp.mst_pend_drh_mpd_no_kartu = '{$no_kartu}'
              and tmcp.tmcp_isbatal = '0'
            )medcheck 
            where medcheck.rn = 1");
        return $query;
    }
    # n_n

	public function validateCekalPendonor( $no_kartu )
	{
		$cekal = false;
		$message = "";

		$response = array(
			'status' => true,
			'data' => array(),
			'msg' => $message,
			'kunjungan_ulang' => true
		);

		if( $no_kartu ){
			$check = $this->checkStatusCekalPendonor($no_kartu);
			if($check->num_rows() > 0){
				$data_row = $check->row();

				if($data_row->ref_als_cekal_dnr_drh_racdd_kd != ''){

					$tgl_donor_selanjutnya = $data_row->tgl_donor_selanjutnya;
					$tgl_terakhir_med_check = $data_row->tmcp_tgl_med_check;

					if( $data_row->tmcp_is_cekal_permanen ){
						$cekal = true;
						$message = "telah dilakukan penolakan permanen sejak tanggal kunjungan terakhir ({$tgl_terakhir_med_check}). pendonor tidak dapat mendonorkan darah untuk seterusnya";
					}else{
						# jika tgl akhir cekal lebih lama dari hari ini
						if( strtotime( date_reverse($tgl_donor_selanjutnya) ) > strtotime(date('y-m-d')) )
						{
							$cekal = true;
							$message = "telah dilakukan penolakan donor sementara selama <b>{$data_row->tmcp_jml_hari_cekal}</b> hari sejak tanggal kunjungan terakhir {$tgl_terakhir_med_check}. pendonor diizinkan donor kembali mulai tanggal {$data_row->tgl_donor_selanjutnya}.";
						}
						
					}

				}
			}
		}

		if( $cekal && !empty($message) )
		{
			$response['status'] = false;
			$response['msg'] = $message;
		}

		return $response;

	}

}

/*
 * end of file trans_reg_donor_model.php
 * location: /application/modules/uptd/models/
 */