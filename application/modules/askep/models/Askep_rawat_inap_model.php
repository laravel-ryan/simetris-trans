<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class askep_rawat_inap_model extends MY_Model {

    public function __construct()
    {
        parent::__construct();

        $this->load->database('postgre');
    }
    function getPrimaryTabs($idModul)
    {
        $query = $this->db->query("
                 SELECT 
                    mtu_kode, 
                    INITCAP(mtu_nama) AS mtu_nama, 
                    mst_smf_msmf_kode
                FROM mst_tab_utama
                WHERE mst_modul_mm_id = '$idModul'
                  AND mtu_isaktif = '1'
                ORDER BY mtu_nourut;

        ");
        return $query;
    }
    function getTabContent($tabKode)
    {
        $query = $this->db->query("
                    select
                        mapik.mst_kat_emr_mkemr_kode mst_kat_emr_mkemr_kode,
                        mapik.mst_isian_mis_kode mst_isian_mis_kode,
                        mapik.mik_nourut mik_nourut,
                        mkat.mkemr_kode mkemr_kode,
                        mkat.mkemr_is_input_berulang,
                        mkat.mst_tab_utm_mtu_kode mst_tab_utm_mtu_kode,
                        initcap(mkat.mkemr_label) mkemr_label,
                        mkat.mkemr_parent mkemr_parent,
                        mkat.mkemr_tingkat mkemr_tingkat,
                        mkat.mkemr_nourut mkemr_nourut,
                        mkat.mkemr_gender mkemr_gender,
                        mkat.mkemr_jns_usia mkemr_jns_usia, 
                        mkat.mkemr_form_template mkemr_form_template,
                        mkat.mkemr_nama_file mkemr_nama_file,
                        mkat.mst_smf_msmf_kode,
                        mis.mis_kode mis_kode,
                        mis.mis_label mis_label,
                        mis.mis_tipe_isian mis_tipe_isian,
                        mis.mis_allow_null mis_allow_null,
                        mis.mis_is_ref mis_is_ref,
                        mis.mis_tabel_ref mis_tabel_ref,
                        mis.mis_parent mis_parent,
                        mis.mis_prefix_ref mis_prefix_ref,
                        mapij.mst_isian_mis_kode mst_isian_mis_kode_0,
                        mapij.mst_krit_jaw_mkj_kode mst_krit_jaw_mkj_kode,
                        mapij.mij_nourut mij_nourut,
                        mkj.mkj_kode mkj_kode,
                        mkj.mkj_nama mkj_nama,
                        mkj.mkj_skor mkj_skor,
                        mij_jns_formula,
                        mij_formula,
                        mij_field_param,
                        mij_field_formula,
                        mij_is_disabled,
                        mij_disabled_entri,
                        mij_enabled_entri,
                        mij_nullified_entri,
                        mapij.mis_jns_output_formula,
                        mis_tabel_ref_parent,
                        mis_field_parent,
                        mis_parent_link,
                        mis.mis_status_link_cari,
                        mis.mis_formula_link_cari,
                        mapij.mis_jns_input
                    from mst_kategori_emr mkat
                    left join map_isian_kategori mapik on mapik.mst_kat_emr_mkemr_kode = mkat.mkemr_kode and mik_isaktif = '1'
                    left join mst_isian mis on mapik.mst_isian_mis_kode = mis.mis_kode and mis.mis_isaktif = '1'
                    left join map_isian_jawaban mapij on mis.mis_kode = mapij.mst_isian_mis_kode and mapij.mij_isaktif = '1'
                    left join mst_kriteria_jawaban mkj on mapij.mst_krit_jaw_mkj_kode = mkj.mkj_kode and mkj.mkj_isaktif = '1'
                   WHERE 
                        mkat.mkemr_isaktif = '1'
                        AND CURRENT_DATE BETWEEN
                            (
                                CASE 
                                    WHEN mapik.mik_tgl_awal IS NULL THEN CURRENT_DATE
                                    ELSE DATE_TRUNC('day', mapik.mik_tgl_awal)
                                END
                            )
                            AND
                            (
                                CASE 
                                    WHEN mapik.mik_tgl_akhir IS NULL THEN CURRENT_DATE
                                    ELSE DATE_TRUNC('day', mapik.mik_tgl_akhir)
                                END
                            )
                        AND mkat.mst_tab_utm_mtu_kode = '$tabKode'

                    order by mkat.mkemr_tingkat, mkemr_nourut, mapik.mik_nourut, mapij.mij_nourut
                ");

        return $query;
    }

}