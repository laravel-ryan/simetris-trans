<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_reward_punishment_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function load_data_punishment($param){
        $sql = "SELECT distinct TPEMP.TPEMP_ID AS id,
        TO_CHAR(TPEMP.TPEMP_TGL_SK, 'DD-MM-YYYY') AS TGL_SK,
        TPEMP.TPEMP_TGL_SK,
        TPEMP.TPEMP_NO_SK AS NO_SK, 
        TPEMP.TPEMP_KETERANGAN AS KETERANGAN,
        TPEMP.REF_JNS_PEMBINAAN_RJPEM_KODE AS JENIS_PEMBINAAN_KODE,
        RJPEM.RJPEM_NAMA AS JENIS_PEMBINAAN_TEXT,
        TPEMP.MST_PEGAWAI_MPG_KODE_SK AS PENGESAH_KODE,
        MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS PENGESAH_TEXT,
        NVL(TPEMP.TPEMP_ISBATAL, '0') AS IS_BATAL,
        RJKONS.RJKONS_PARENT AS JENIS_KONSEKUENSI_KODE,
        RJKONS2.RJKONS_NAMA||' => '||RJKONS.RJKONS_NAMA AS JENIS_KONSEKUENSI_TEXT,
        RJKONS.RJKONS_KODE AS SUB_JENIS_KONSEKUENSI_KODE,
        TO_CHAR(TPEMP.TPEMP_TGL_MULAI_PEMBINAAN, 'DD-MM-YYYY') TGL_MULAI,
        TO_CHAR(TPEMP.TPEMP_TGL_AKHIR_PEMBINAAN, 'DD-MM-YYYY') TGL_AKHIR,
        TPEMP.TPEMP_LAMA_PEMBINAAN AS JML_HARI,
        TPEMP.MST_PEGAWAI_MPG_KODE AS PESERTA_KODE,
        MP_PESERTA.MPG_GELAR_DEPAN||' '||MP_PESERTA.MPG_NAMA||' '||MP_PESERTA.MPG_GELAR_BELAKANG AS PESERTA_TEXT,
        RJJF.RJJABF_NAMA AS JABATAN,
        MP_PESERTA.MPG_NIP AS PESERTA_NIP
        FROM TRANS_PEMBINAAN_PEGAWAI TPEMP
        LEFT JOIN REF_JENIS_PEMBINAAN RJPEM ON TPEMP.REF_JNS_PEMBINAAN_RJPEM_KODE = RJPEM.RJPEM_KODE 
        LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPEMP.MST_PEGAWAI_MPG_KODE_SK
        LEFT JOIN MST_PEGAWAI MP_PESERTA ON MP_PESERTA.MPG_KODE = TPEMP.MST_PEGAWAI_MPG_KODE
        LEFT JOIN REF_JENIS_KONSEKUENSI RJKONS ON RJKONS.RJKONS_KODE = TPEMP.REF_JNS_KONS_RJKONS_KODE
        LEFT JOIN REF_JENIS_KONSEKUENSI RJKONS2 ON RJKONS.RJKONS_PARENT = RJKONS2.RJKONS_KODE
        JOIN TRANS_JAB_FUNGSIONAL_PEG TJFP ON MP_PESERTA.MPG_KODE = TJFP.MST_PEGAWAI_MPG_KODE AND TJFP.TJFPEG_ISAKTIF = '1'
        JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD AND RJJF.RJJABF_ISAKTIF = '1'
        WHERE TO_CHAR(TPEMP.TPEMP_TGL_SK, 'YYYY') = '".$param['tahun']."'";
        if($param['jenis_hukuman'] != 'all'){
            $sql .= " AND RJKONS2.RJKONS_KODE = '".$param['jenis_hukuman']."'";
            $sql .= " OR RJKONS.RJKONS_KODE = '".$param['jenis_hukuman']."'";
        }
        $sql .= "ORDER BY TPEMP.TPEMP_TGL_SK DESC";

        $query = $this->db->query($sql);
        return $query->result_array();

    }

    public function load_data_hukuman(){
        $this->db->select('RJKONS_KODE as KODE');
        $this->db->select('RJKONS_NAMA as NAMA');
        $this->db->from('REF_JENIS_KONSEKUENSI');
        $this->db->where('RJKONS_ISAKTIF', '1');
        $query = $this->db->get();
        if($query->num_rows() > 0) {
            return $query->result_array();
        } else {
            return array();
        }
    }
}