<?php
/**
 * Model for Laporan Ringkas Presensi Dokter
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 23-04-2019  Tri Adi          Initial
 */


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Laporan_ringkas_presensi_dokter_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->getDBLaporan();
        $this->db = $this->db_laporan;
    }

    function kodeKsmArrToStr($kodeKsm) {
        if (is_array($kodeKsm)) {
            $countKodeKsm = count($kodeKsm) - 1;
            $tmpKodeKsm = "";

            foreach ($kodeKsm as $row) {
                $tmpKodeKsm .= "'" . $row . "'";
                if ($countKodeKsm > 0) {
                    $tmpKodeKsm .= ",";
                }
                $countKodeKsm--;
            }
            $kodeKsm = $tmpKodeKsm;
        } else {
            $kodeKsm = "'" . $kodeKsm . "'";
        }

        return $kodeKsm;
    }

    function getDataLaporan($post) {
        
        $wherePeg = '';
        if (!empty($post['kodeKsm'])) {
            $kodeKsmArr = $this->kodeKsmArrToStr($post['kodeKsm']);
            $wherePeg .= "AND MPG.MST_SMF_MSMF_KODE IN (" . $kodeKsmArr . ")";
        }
        if (!empty($post['jenis'])) {
            $wherePeg .= "AND MPG.REF_STATUS_PEG_RSPG_KODE = '" . $post['jenis'] . "'";
        }
        
        $query = $this->db->query("
            SELECT 
                TVK.MST_PEGAWAI_MPG_KODE AS KODE_PEG
                ,MPG.MPG_NIP AS NIP
                ,TRIM(INITCAP(MPG.MPG_NAMA)||' '||MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_GELAR_BELAKANG) AS NAMA_PEG
                ,NVL(RSP.RJPG_NAMA,'-') AS STATUS_PEG
                ,MHL.MHLN_NAMA_LIBUR AS NAMA_LIBUR
                ,REPLACE(REPLACE(TO_CHAR(MIN(TVK.TVK_TANGGAL_DATANG),'DAY, DD-MM-YYYY','NLS_DATE_LANGUAGE = INDONESIAN'),'  ',''),' , ',', ') AS TGL
                ,TO_CHAR(MIN(TVK.TVK_TANGGAL_DATANG),'HH24:MI:SS') AS JAM
                ,NVL(RMP.RMPRE_LOKASI,'Manual') AS LOKASI
            FROM TRANS_VALIDASI_KEDATANGAN TVK
            JOIN (
            	SELECT
                    MIN(TVK_ID) AS TVK_ID
                    ,TRUNC(TVK_TANGGAL_DATANG)
                    ,MST_PEGAWAI_MPG_KODE
            	FROM TRANS_VALIDASI_KEDATANGAN
                WHERE TVK_IS_BATAL = '0'
                AND TVK_STATUS_DATANG = '1'
                AND TVK_STATUS_VALIDASI = '1'
                AND TVK_TANGGAL_DATANG >= TO_DATE('" . $post['tahun'] . $post['bulan'] . "','YYYYMM')
                AND TVK_TANGGAL_DATANG < LAST_DAY(TO_DATE('" . $post['tahun'] . $post['bulan'] . "','YYYYMM'))+1
                GROUP BY TRUNC(TVK_TANGGAL_DATANG)
                        ,MST_PEGAWAI_MPG_KODE
            ) TVK_MIN ON TVK_MIN.TVK_ID = TVK.TVK_ID
            JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TVK.MST_PEGAWAI_MPG_KODE
                $wherePeg
            LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MPG.REF_STATUS_PEG_RSPG_KODE
            LEFT JOIN MST_HARI_LIBUR_NASIONAL MHL ON TO_CHAR(MHL.MHLN_TANGGAL,'DDMMYYYY') = TO_CHAR(TVK.TVK_TANGGAL_DATANG,'DDMMYYYY')
                AND MHL.MHLN_ISAKTIF = '1'
            LEFT JOIN HABSEN H ON H.EMPL_CODE = MPG.MPG_HANDKEY
                AND TVK.TVK_TANGGAL_DATANG = H.TR_DATE
            LEFT JOIN REF_MESIN_PRESENSI RMP ON RMP.RMPRE_LOC_CODE = H.LOC_CODE
            GROUP BY TVK.MST_PEGAWAI_MPG_KODE
                    ,MPG.MPG_NIP
                    ,TRIM(INITCAP(MPG.MPG_NAMA)||' '||MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_GELAR_BELAKANG)
                    ,NVL(RSP.RJPG_NAMA,'-')
                    ,MHL.MHLN_NAMA_LIBUR
                    ,TO_CHAR(TVK.TVK_TANGGAL_DATANG,'DD-MM-YYYY')
                    ,NVL(RMP.RMPRE_LOKASI,'Manual')
            ORDER BY TRIM(INITCAP(MPG.MPG_NAMA)||' '||MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_GELAR_BELAKANG)
                    ,TVK.MST_PEGAWAI_MPG_KODE
                    ,MIN(TVK.TVK_TANGGAL_DATANG)
        ");

        return $query->result_array();
    }

    function getKsmText($kodeKsm) {

        if (is_array($kodeKsm)) {
            $kodeKsm = $kodeKsm[0];
        }

        $qry = $this->db->query("
            SELECT
                MSMF_NAMA
            FROM MST_SMF
            WHERE MSMF_KODE = '$kodeKsm'
            AND MSMF_ISAKTIF = '1'
        ");

        $text = '';
        if ($qry->num_rows() > 0) {
            $text = $qry->row()->MSMF_NAMA;
        }

        return $text;
    }
    
}
