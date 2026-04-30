<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Utd_model extends MY_Model {
    function __construct() {
        parent::__construct();
    }
    public function get_komponen_darah_data($tmcp_ids) {
        $tmcp_ids_string = implode(',', array_map(function($id) { return $this->db->escape($id); }, $tmcp_ids));
        
        $query = $this->db->query("
            SELECT 
                TPLD.TRANS_MED_CHECKUP_TMCP_ID AS TMCP_ID,
                TPLD.TPLD_KODE_FISIK,
                TPLD.TPLD_KODE_LABU,
                TPLD.REF_JENIS_DARAH_RJDRH_KODE,
                TPLD.TPLD_TGL_PENERIMAAN,
                TPLD.TPLD_TGL_OLAH,
                TPLD.TPLD_STATUS_APHERESIS,
                TPLD.TPLD_VOLUME_LAIN,
                RVLD.RVLB_NAMA,
                TMCPP.NO_KUNJ_BARCODE,
                DTKLDU.DTKLDU_VOLUME_VERIF,
                DTKLDU.DTKLDU_ISREJECT,
                DTKLDU.DTKLDU_ISPERIKSA,
                DTKLDU.REF_LOK_PROSES_UPTD_RLPU_KODE
            FROM 
                TRANS_PENERIMAAN_LABU_DARAH TPLD
            LEFT JOIN REF_VOLUME_LABU_DARAH RVLD ON RVLD.RVLB_KODE = TPLD.REF_VOLUME_LABU_DRH_RVLB_KD
            LEFT JOIN (
                SELECT 
                    TMCP.TMCP_ID,
                    'THJ' || TO_CHAR(TMCP.TMCP_TGL_REGISTRASI, 'YYMMDD') || 
                    LPAD(ROW_NUMBER() OVER (PARTITION BY TRUNC(TMCP.TMCP_TGL_REGISTRASI) ORDER BY TMCP.TMCP_ID ASC), 4, '0') AS NO_KUNJ_BARCODE
                FROM TRANS_MED_CHECK_PENDONOR TMCP
            ) TMCPP ON TPLD.TRANS_MED_CHECKUP_TMCP_ID = TMCPP.TMCP_ID
            LEFT JOIN DET_TR_KIRIM_LABU_DARAH_UPTD DTKLDU ON DTKLDU.DTKLDU_KODE_FISIK = TPLD.TPLD_KODE_FISIK AND DTKLDU.DTKLDU_KODE_LABU = TPLD.TPLD_KODE_LABU
            WHERE 
                TPLD.TRANS_MED_CHECKUP_TMCP_ID IN ({$tmcp_ids_string})
                AND TPLD.REF_JENIS_DARAH_RJDRH_KODE NOT IN ('8', 'F', 'C')
                AND (TPLD.REF_JENIS_DARAH_RJDRH_KODE = '0' 
                    OR (DTKLDU.DTKLDU_ISREJECT = '0' 
                        AND DTKLDU.DTKLDU_ISPERIKSA = '1' 
                        AND DTKLDU.REF_LOK_PROSES_UPTD_RLPU_KODE = '12'))
        ");

        return $query->result_array();
    }
    public function get_donor_kunjungan_data($param) {
        $tgl_keluar_awal = $param['tgl_keluar_awal'];
        $tgl_keluar_akhir = $param['tgl_keluar_akhir'];
        $date = "WHERE TRUNC(TMCP.TMCP_TGL_REGISTRASI) BETWEEN TO_DATE('".$tgl_keluar_awal."', 'DD-MM-YYYY') AND TO_DATE('".$tgl_keluar_akhir."', 'DD-MM-YYYY') ";
        $date2 = " TRUNC(TMCP_TGL_REGISTRASI) BETWEEN TO_DATE('".$tgl_keluar_awal."', 'DD-MM-YYYY') AND TO_DATE('".$tgl_keluar_akhir."', 'DD-MM-YYYY') ";
        // $date3 = " AND  TRUNC(TMCPP2.TMCP_TGL_REGISTRASI) BETWEEN TO_DATE('".$tgl_keluar_awal."', 'DD-MM-YYYY') AND TO_DATE('".$tgl_keluar_akhir."', 'DD-MM-YYYY') ";
        $query = $this->db->query("
            SELECT DISTINCT 
                TMCP.TMCP_ID AS TMCP_ID, 
                TMCPP.NO_KUNJUNGAN AS no_kunjungan,
                CASE 
                    WHEN EXISTS (SELECT 1 FROM TRANS_SKRINING_LABU_DARAH TSLD 
                                 WHERE TSLD.TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU 
                                 AND TSLD.TSLD_HASIL = '1') THEN '5'
                    WHEN TMCP.TMCP_STATUS_DITERIMA = '0' AND TMCP.REF_ALASAN_RALS_KODE_MED_CHECK = '28' THEN '47'
                    WHEN TMCP.TMCP_STATUS_DITERIMA = '0' AND TMCP.REF_ALASAN_RALS_KODE_MED_CHECK = '29' THEN '43'
                    WHEN TMCP.TMCP_STATUS_DITERIMA = '0' AND TMCP.REF_ALASAN_RALS_KODE_MED_CHECK = '33' THEN '49'
                    WHEN TMCP.TMCP_STATUS_DITERIMA = '0' AND TMCP.REF_ALASAN_RALS_KODE_MED_CHECK = '32' THEN '42'
                    WHEN TMCP.TMCP_STATUS_DITERIMA = '0' AND TMCP.REF_ALASAN_RALS_KODE_MED_CHECK = '30' THEN '50'
                    WHEN TMCP.TMCP_STATUS_DITERIMA = '0' AND TMCP.REF_ALASAN_RALS_KODE_MED_CHECK = '31' THEN '45'
                    ELSE NULL 
                END AS kode_cekal,
                TMCP.TMCP_STATUS_DITERIMA,
                TPLD.TPLD_KODE_FISIK,
                TO_CHAR(TSLD.TSLD_TANGGAL, 'YYYY-MM-DD HH24:MI:SS') AS TSLD_TANGGAL,
                TSLD.TSLD_HASIL,
                TSLD.REF_SKRIN_TES_DRH_RSTD_KODE,
                MPD.MPD_NOIDENT AS NOMOR,
                INITCAP(MPD.MPD_NAMA_PENDONOR) AS NAMA,
                CASE 
                    WHEN MPD.MPD_STATUS_WNI = '0' THEN 1 
                    WHEN MPD.MPD_STATUS_WNI = '1' THEN 2 
                    ELSE NULL 
                END AS tipe_nomor,
                CASE 
                    WHEN UPPER(MPD.MPD_GENDER) = 'L' THEN 1 
                    WHEN UPPER(MPD.MPD_GENDER) = 'P' THEN 2 
                    ELSE NULL 
                END AS kode_jenis_kelamin,
                TO_CHAR(MPD.MPD_TGL_LHR, 'YYYY-MM-DD') AS TGL_LAHIR,
                TO_CHAR(TPLD.TPLD_TGL_PENERIMAAN - INTERVAL '7' HOUR, 'YYYY-MM-DD HH24:MI:SS') AS tgl_aftap,
                CASE 
                    WHEN TMCP.TMCP_RHESUS = '1' THEN 'RP' 
                    WHEN TMCP.TMCP_RHESUS = '2' THEN 'RN' 
                    ELSE NULL 
                END AS kode_rhesus,
                TMCP.REF_GOLDAR_RGD_KODE AS KODE_GOLONGAN_DARAH,
                TMCP.TMCP_DONASI_KE AS DONASI_KE,
                CASE 
                    WHEN TMCP.TMCP_DONASI_KE = '1' THEN '1' 
                    ELSE '2' 
                END AS KODE_JENIS_DONOR
            FROM 
                MST_PENDONOR_DARAH MPD
            LEFT JOIN 
                (SELECT 
                    ROW_NUMBER() OVER (PARTITION BY MST_PEND_DRH_MPD_NO_KARTU ORDER BY SUB_TMCP.TMCP_ID DESC) AS RN,
                    SUB_TMCP.* 
                FROM TRANS_MED_CHECK_PENDONOR SUB_TMCP 
                WHERE NVL(SUB_TMCP.TMCP_ISBATAL, '0') = '0'
                ) TMCP ON TMCP.MST_PEND_DRH_MPD_NO_KARTU = MPD.MPD_NO_KARTU
            LEFT JOIN 
                (SELECT 
                    'THJ' || TO_CHAR(TMCP.TMCP_TGL_REGISTRASI, 'YYYYMMDD') || 
                    LPAD(ROW_NUMBER() OVER (PARTITION BY TRUNC(TMCP.TMCP_TGL_REGISTRASI) ORDER BY TMCP.TMCP_ID ASC), 4, '0') AS NO_KUNJUNGAN,
                    TMCP.TMCP_ID 
                FROM TRANS_MED_CHECK_PENDONOR TMCP 
                  $date
             
                ) TMCPP ON TMCPP.TMCP_ID = TMCP.TMCP_ID
            LEFT JOIN 
                (SELECT 
                    ROW_NUMBER() OVER (PARTITION BY TRANS_MED_CHECKUP_TMCP_ID ORDER BY SUB_TPLD.TPLD_ID ASC) AS RN,
                    SUB_TPLD.* 
                FROM TRANS_PENERIMAAN_LABU_DARAH SUB_TPLD 
                WHERE NVL(SUB_TPLD.TPLD_IS_BATAL, 0) = 0
                ) TPLD ON TMCP.TMCP_ID = TPLD.TRANS_MED_CHECKUP_TMCP_ID AND TPLD.RN = '1'
            LEFT JOIN REF_VOLUME_LABU_DARAH RVLD ON RVLD.RVLB_KODE = TPLD.REF_VOLUME_LABU_DRH_RVLB_KD
            LEFT JOIN TRANS_SKRINING_LABU_DARAH TSLD ON TPLD.TPLD_KODE_LABU = TSLD.TSLD_KODE_LABU
            WHERE 
             $date2
                
                AND MPD.MPD_NOIDENT IS NOT NULL 
                AND MPD.MPD_NOIDENT != '0' 
                AND MPD.MPD_NOIDENT != '-' 
                AND MPD.MPD_NOIDENT != '00' 
                AND LENGTH(MPD.MPD_NOIDENT) = 16 
                AND TMCP.TMCP_STATUS_DITERIMA IN ('0','1')
            ORDER BY TMCPP.NO_KUNJUNGAN ASC
        ");

        return $query->result_array();
    }
    // bagian list kunjungan

    public function getListKunjunganAll($param) {
        if (!empty($param['tgl_keluar_awal']) AND !empty($param['tgl_keluar_akhir'])) {
            $tgl_keluar_awal = $param['tgl_keluar_awal'];
            $tgl_keluar_akhir = $param['tgl_keluar_akhir'];
            $date = "TRUNC(TMCP.TMCP_TGL_REGISTRASI) BETWEEN TO_DATE('".$tgl_keluar_awal."', 'DD-MM-YYYY') AND TO_DATE('".$tgl_keluar_akhir."', 'DD-MM-YYYY') ";
            $date2 = " TRUNC(TMCP_TGL_REGISTRASI) BETWEEN TO_DATE('".$tgl_keluar_awal."', 'DD-MM-YYYY') AND TO_DATE('".$tgl_keluar_akhir."', 'DD-MM-YYYY') ";
            // $date4 = " TRUNC(TMCP.TMCP_TGL_REGISTRASI) BETWEEN TO_DATE('".$tgl_keluar_awal."', 'DD-MM-YYYY') AND TO_DATE('".$tgl_keluar_akhir."', 'DD-MM-YYYY') ";
             $date3 = " AND  TRUNC(TMCPP2.TMCP_TGL_REGISTRASI) BETWEEN TO_DATE('".$tgl_keluar_awal."', 'DD-MM-YYYY') AND TO_DATE('".$tgl_keluar_akhir."', 'DD-MM-YYYY') ";
            //kondisi tolak
            $kondisi_default = "AND  MPD.MPD_NOIDENT IS NOT NULL AND  MPD.MPD_NOIDENT != '0' AND  MPD.MPD_NOIDENT !='-' AND  MPD.MPD_NOIDENT != '00' AND  LENGTH(MPD.MPD_NOIDENT ) = 16 AND TMCP.TMCP_STATUS_DITERIMA IN ('0','1') ";
            // $kondisi = " AND (TMCP.TMCP_STATUS_DITERIMA = '0' OR TMCP.TMCP_ALASAN IS NOT NULL OR TMCP.TMCP_ALASAN_LABU IS NOT NULL OR TMCP.REF_ALASAN_RALS_KODE IS NOT NULL) AND TMCP.REF_ALASAN_RALS_KODE_MED_CHECK IN ('28','29','33','32','30','31' )";
            //kondisi terima
            //  $kondisi = "AND TPLD.TPLD_STATUS_PENERIMAAN ='1' AND TMCP.TMCP_ALASAN IS NULL AND TMCP.TMCP_ALASAN_LABU IS NULL AND TMCP.REF_ALASAN_RALS_KODE IS  NULL AND TSLD.TSLD_IS_CEKAL = '0' ";
             $kondisi = '';
            $query = $this->db->query("
               SELECT DISTINCT 
                TMCP.TMCP_ID AS TMCP_ID,
                TMCPP.NO_KUNJUNGAN AS no_kunjungan,
                
                CASE
                    WHEN LISTAGG(TSLD.TSLD_HASIL, ',') WITHIN GROUP (ORDER BY TSLD.TSLD_ID) LIKE '%1%' THEN '5'
                    WHEN TMCP.TMCP_STATUS_DITERIMA = '0' AND TMCP.REF_ALASAN_RALS_KODE_MED_CHECK = '28' THEN '47' 
                    WHEN TMCP.TMCP_STATUS_DITERIMA = '0' AND TMCP.REF_ALASAN_RALS_KODE_MED_CHECK = '29' THEN '43'
                    WHEN TMCP.TMCP_STATUS_DITERIMA = '0' AND TMCP.REF_ALASAN_RALS_KODE_MED_CHECK = '33' THEN '49' 
                    WHEN TMCP.TMCP_STATUS_DITERIMA = '0' AND TMCP.REF_ALASAN_RALS_KODE_MED_CHECK = '32' THEN '42'
                    WHEN TMCP.TMCP_STATUS_DITERIMA = '0' AND TMCP.REF_ALASAN_RALS_KODE_MED_CHECK = '30' THEN '50' 
                    WHEN TMCP.TMCP_STATUS_DITERIMA = '0' AND TMCP.REF_ALASAN_RALS_KODE_MED_CHECK = '31' THEN '45' 

                ELSE NULL END AS kode_cekal,
      
   
                CASE WHEN TMCP.TMCP_STATUS_DITERIMA IS NOT NULL AND TMCP.TMCP_STATUS_DITERIMA = '1' AND TPLD.TPLD_KODE_FISIK IS NOT NULL AND TSLD.TSLD_TANGGAL IS NOT NULL THEN
                '[' || LISTAGG(
                    JSON_OBJECT(
                        'hasil_skrining' VALUE NVL(TSLD.TSLD_HASIL, '0'),
                        'tgl_skrining' VALUE TO_CHAR(TSLD.TSLD_TANGGAL, 'YYYY-MM-DD HH24:MI:SS'),
                        'kode_metode_skrining' VALUE
                            CASE
                                WHEN TSLD.REF_SKRIN_TES_DRH_RSTD_KODE = '01' THEN '0102'
                                WHEN TSLD.REF_SKRIN_TES_DRH_RSTD_KODE = '02' THEN '0101'
                                WHEN TSLD.REF_SKRIN_TES_DRH_RSTD_KODE = '03' THEN '0103'
                                WHEN TSLD.REF_SKRIN_TES_DRH_RSTD_KODE = '04' THEN '0104'
                                WHEN TSLD.REF_SKRIN_TES_DRH_RSTD_KODE = '05' THEN '0201'
                                WHEN TSLD.REF_SKRIN_TES_DRH_RSTD_KODE = '06' THEN '0204'
                                WHEN TSLD.REF_SKRIN_TES_DRH_RSTD_KODE = '07' THEN '0202'
                                WHEN TSLD.REF_SKRIN_TES_DRH_RSTD_KODE = '08' THEN '0203'
                                ELSE NULL
                            END
                    )
                , ',') WITHIN GROUP (ORDER BY TSLD.TSLD_ID) || ']'
                ELSE NULL END AS data_skrining,
                CASE WHEN  TPLD.TPLD_KODE_FISIK IS NOT NULL AND TMCP.TMCP_STATUS_DITERIMA IS NOT NULL AND TMCP.TMCP_STATUS_DITERIMA = '1'  THEN DATA_KOMPONEN.data_komponen_darah 
                ELSE NULL END AS data_komponen_darah,
                MPD.MPD_NOIDENT AS NOMOR, 
                INITCAP(MPD.MPD_NAMA_PENDONOR) AS NAMA, 
                CASE
                    WHEN MPD.MPD_STATUS_WNI = '0' THEN 1
                    WHEN MPD.MPD_STATUS_WNI = '1' THEN 2
                    ELSE NULL
                END AS tipe_nomor,
                CASE
                    WHEN UPPER(MPD.MPD_GENDER) = 'L' THEN 1
                    WHEN UPPER(MPD.MPD_GENDER) = 'P' THEN 2
                    ELSE NULL
                END AS kode_jenis_kelamin,
                TO_CHAR(MPD.MPD_TGL_LHR, 'YYYY-MM-DD') AS TGL_LAHIR, 
                TO_CHAR(TPLD_TGL_PENERIMAAN - INTERVAL '7' HOUR, 'YYYY-MM-DD HH24:MI:SS')AS tgl_aftap ,
               
                CASE
                    WHEN TMCP.TMCP_RHESUS = '1' THEN 'RP'
                    WHEN TMCP.TMCP_RHESUS = '2' THEN 'RN'
                    ELSE NULL
                END AS kode_rhesus,
                TMCP.REF_GOLDAR_RGD_KODE AS KODE_GOLONGAN_DARAH, 
                TMCP.TMCP_DONASI_KE AS DONASI_KE,
                  CASE
                        WHEN TMCP.TMCP_DONASI_KE = '1' THEN '1'
                        ELSE '2'
                    END AS KODE_JENIS_DONOR

            FROM 
                MST_PENDONOR_DARAH MPD
            
                LEFT JOIN (
                    SELECT 
                        ROW_NUMBER() OVER (PARTITION BY MST_PEND_DRH_MPD_NO_KARTU ORDER BY SUB_TMCP.TMCP_ID DESC) AS RN, 
                        SUB_TMCP.* 
                    FROM 
                        TRANS_MED_CHECK_PENDONOR SUB_TMCP 
                    WHERE 
                        NVL(SUB_TMCP.TMCP_ISBATAL, '0') = '0'
                ) TMCP ON TMCP.MST_PEND_DRH_MPD_NO_KARTU = MPD.MPD_NO_KARTU 
                LEFT JOIN (
                    SELECT
                        'THJ' || TO_CHAR(TMCP.TMCP_TGL_REGISTRASI, 'YYYYMMDD') || LPAD(ROW_NUMBER() OVER (PARTITION BY TRUNC(TMCP.TMCP_TGL_REGISTRASI) ORDER BY TMCP.TMCP_ID ASC), 4, '0') AS NO_KUNJUNGAN,
                        'THJ' || TO_CHAR(TMCP.TMCP_TGL_REGISTRASI, 'YYMMDD') || LPAD(ROW_NUMBER() OVER (PARTITION BY TRUNC(TMCP.TMCP_TGL_REGISTRASI) ORDER BY TMCP.TMCP_ID ASC), 4, '0') AS NO_KUNJ_BARCODE,
                        TMCP.TMCP_ID
                    FROM 
                        TRANS_MED_CHECK_PENDONOR TMCP
                    WHERE 
                        $date
                ) TMCPP ON TMCPP.TMCP_ID = TMCP.TMCP_ID
                LEFT JOIN (
                    SELECT 
                        ROW_NUMBER() OVER (PARTITION BY TRANS_MED_CHECKUP_TMCP_ID ORDER BY SUB_TPLD.TPLD_ID ASC) AS RN, 
                        SUB_TPLD.* 
                    FROM 
                        TRANS_PENERIMAAN_LABU_DARAH SUB_TPLD 
                    WHERE 
                        NVL(SUB_TPLD.TPLD_IS_BATAL, 0) = 0
                ) TPLD ON TMCP.TMCP_ID = TPLD.TRANS_MED_CHECKUP_TMCP_ID 
                AND TPLD.RN = '1' 
                LEFT JOIN (
            SELECT 
            TPLD2.TPLD_KODE_FISIK, 
            '[' || LISTAGG(
                JSON_OBJECT(
                'barcode' VALUE TMCPP2.NO_KUNJ_BARCODE ||
                    CASE WHEN TPLD2.REF_JENIS_DARAH_RJDRH_KODE = '0' THEN 'WB'
                WHEN TPLD2.REF_JENIS_DARAH_RJDRH_KODE = '1' THEN 'RC'
                WHEN TPLD2.REF_JENIS_DARAH_RJDRH_KODE = '2' THEN 'TC'
                WHEN TPLD2.REF_JENIS_DARAH_RJDRH_KODE = '3' THEN 'PF'
                WHEN TPLD2.REF_JENIS_DARAH_RJDRH_KODE = '4' THEN 'CR'
                WHEN TPLD2.REF_JENIS_DARAH_RJDRH_KODE = '5' THEN 'RW'
                WHEN TPLD2.REF_JENIS_DARAH_RJDRH_KODE = '6' THEN 'TA'
                WHEN TPLD2.REF_JENIS_DARAH_RJDRH_KODE = '7' THEN 'PL'
                WHEN TPLD2.REF_JENIS_DARAH_RJDRH_KODE = '9' THEN 'RL'
                ELSE ''
                END || SUBSTR( TPLD2.TPLD_KODE_LABU, -1), 
           
                'kode_komponen_darah' VALUE TPLD2.REF_JENIS_DARAH_RJDRH_KODE, 
                'no_selang' VALUE TPLD2.TPLD_KODE_FISIK, 
                'tgl_pengolahan' VALUE CASE WHEN TPLD2.REF_JENIS_DARAH_RJDRH_KODE = '0' THEN 
                  
                    TO_CHAR(TPLD2.TPLD_TGL_PENERIMAAN - INTERVAL '7' HOUR, 'DD-MM-YYYY HH24:MI:SS') 
                ELSE 
                    TO_CHAR(TPLD2.TPLD_TGL_OLAH - INTERVAL '7' HOUR, 'DD-MM-YYYY HH24:MI:SS')
                 
                END, 
                'volume' VALUE CASE WHEN TPLD2.TPLD_STATUS_APHERESIS != '1' AND TPLD2.REF_VOLUME_LABU_DRH_RVLB_KD IS NOT NULL THEN RVLD2.RVLB_NAMA 
                WHEN DTKLDU.DTKLDU_VOLUME_VERIF IS NOT NULL THEN DTKLDU.DTKLDU_VOLUME_VERIF ||' ml'
                ELSE TO_CHAR(TPLD2.TPLD_VOLUME_LAIN) END
                ), 
                ','
            ) WITHIN GROUP (
                ORDER BY 
                TPLD2.TPLD_ID
            ) || ']' AS data_komponen_darah 
            FROM 
            TRANS_PENERIMAAN_LABU_DARAH TPLD2 
            LEFT JOIN  DET_TR_KIRIM_LABU_DARAH_UPTD DTKLDU ON  DTKLDU.DTKLDU_KODE_FISIK = TPLD2.TPLD_KODE_FISIK AND DTKLDU.DTKLDU_KODE_LABU = TPLD2.TPLD_KODE_LABU
            LEFT JOIN REF_VOLUME_LABU_DARAH RVLD2 ON RVLD2.RVLB_KODE = TPLD2.REF_VOLUME_LABU_DRH_RVLB_KD 
            LEFT JOIN (
                SELECT 
                    TMCP.TMCP_TGL_REGISTRASI,TMCP.REF_ALASAN_RALS_KODE,
                'THJ' || TO_CHAR(TMCP.TMCP_TGL_REGISTRASI, 'YYYYMMDD') || LPAD(ROW_NUMBER() OVER (PARTITION BY TRUNC(TMCP.TMCP_TGL_REGISTRASI) ORDER BY TMCP.TMCP_ID ASC), 4, '0') AS NO_KUNJUNGAN,
                'THJ' || TO_CHAR(TMCP.TMCP_TGL_REGISTRASI, 'YYMMDD') || LPAD(ROW_NUMBER() OVER (PARTITION BY TRUNC(TMCP.TMCP_TGL_REGISTRASI) ORDER BY TMCP.TMCP_ID ASC), 4, '0') AS NO_KUNJ_BARCODE,
                TMCP.TMCP_ID 
                FROM 
                TRANS_MED_CHECK_PENDONOR TMCP 
                WHERE 
               $date2
            ) TMCPP2 ON TPLD2.TRANS_MED_CHECKUP_TMCP_ID = TMCPP2.TMCP_ID 
            
            WHERE 
             TPLD2.REF_JENIS_DARAH_RJDRH_KODE  NOT IN ('8', 'F', 'C')
            $date3
            AND  TPLD2.TPLD_KODE_FISIK IS NOT NULL
            AND TMCPP2.REF_ALASAN_RALS_KODE IS NULL
                AND (TPLD2.REF_JENIS_DARAH_RJDRH_KODE = '0' OR (DTKLDU.DTKLDU_ISREJECT = '0' AND DTKLDU.DTKLDU_ISPERIKSA = '1' AND DTKLDU.REF_LOK_PROSES_UPTD_RLPU_KODE ='12' ))
            GROUP BY 
            TPLD2.TPLD_KODE_FISIK
                ) DATA_KOMPONEN ON DATA_KOMPONEN.TPLD_KODE_FISIK = TPLD.TPLD_KODE_FISIK
                LEFT JOIN REF_VOLUME_LABU_DARAH RVLD ON RVLD.RVLB_KODE = TPLD.REF_VOLUME_LABU_DRH_RVLB_KD
                LEFT JOIN TRANS_SKRINING_LABU_DARAH TSLD ON TPLD.TPLD_KODE_LABU = TSLD.TSLD_KODE_LABU
            WHERE 
               $date2
                $kondisi_default 
               $kondisi
             -- AND MPD.MPD_NAMA_PENDONOR LIKE '%''%'
                -- AND (TMCP.TMCP_STATUS_DITERIMA = '0' OR TMCP.TMCP_ALASAN IS NOT NULL OR TMCP.TMCP_ALASAN_LABU IS NOT NULL OR TMCP.REF_ALASAN_RALS_KODE IS NOT NULL)
            GROUP BY 
            TMCP.TMCP_ID,
                TMCPP.NO_KUNJUNGAN, 
                MPD_NOIDENT, 
                MPD_NAMA_PENDONOR, 
                MPD_STATUS_WNI, 
                MPD.MPD_GENDER, 
                MPD_TGL_LHR, 
                DATA_KOMPONEN.data_komponen_darah,
                MPD_TGLDAFTAR, 
                TMCP_TGL_MED_CHECK, 
                TMCP_TGL_REGISTRASI, 
                TMCP.TMCP_TGL_DONASI_TERAKHIR, 
                TMCP.TMCP_RHESUS, 
                TMCP.REF_GOLDAR_RGD_KODE, 
                TMCP.TMCP_DONASI_KE, 
                TMCP.TMCP_STATUS_DITERIMA, 
                TMCP.REF_JNS_KANT_UPTD_RJKU_KODE, 
                TMCP.TMCP_NO_LOT_REAGENSIA, 
                TMCP.TMCP_ED_LOT_REAGENSIA, 
                TMCP.TMCP_NO_LOT_REAGEN_RHESUS, 
                TMCP.TMCP_ED_LOT_REAGEN_RHESUS, 
                TMCP.TMCP_ANAMNESA, 
                TMCP.TMCP_STATUS_DITERIMA,
                TMCP.TMCP_ALASAN, 
                TMCP.REF_ALASAN_RALS_KODE_MED_CHECK,  
                TPLD.TPLD_KODE_LABU, 
                TPLD.TPLD_KODE_FISIK, 
                TPLD.REF_VOLUME_LABU_DRH_RVLB_KD, 
                TPLD.TPLD_STATUS_APHERESIS, 
                TPLD.TPLD_VOLUME_LAIN, 
                TPLD.TPLD_DURASI_AFTAP, 
                TMCP.TMCP_STATUS_DITERIMA_LABU, 
                TMCP.REF_ALASAN_RALS_KODE, 
                TMCP.TMCP_ALASAN_LABU, 
                TPLD.TPLD_TGL_PENERIMAAN, 
                TPLD.TPLD_IS_BATAL,
                TSLD.TSLD_TANGGAL
            ORDER BY 
                TMCPP.NO_KUNJUNGAN ASC

            ");
            	//  AND TMCP.TMCP_ID= '296358'
            $result = $query->result_array();
            return $result;
        } else {
            return FALSE;
        }
    }

    private $token = null;  // Global token variable to be used for every request
    public function ensure_valid_token() {
        // If the token is not set, or if it's expired, get a new one
        if ($this->token === null || $this->is_token_expired()) {
            $this->token = $this->get_new_token();
        }
    }

    // Check if the current token is expired
    private function is_token_expired() {
        if ($this->token === null) {
            return true;
        }

        // Decode the token to check expiration (JWT payload is base64-encoded)
        $token_parts = explode('.', $this->token);
        $token_payload = json_decode(base64_decode($token_parts[1]), true);

        // Compare the token expiration time with the current time
        return $token_payload['exp'] < time();
    }

    private function get_new_token() {
        $url = 'https://simpd.sardjito.co.id/auth/v1/accesstoken';
        
        // Set up the cURL request
        $ch = curl_init($url);

        // Headers including credentials
        $headers = array(
            'Content-Type: application/json',
            'x-username: 6thJ66',         // Additional header for username
            'x-password: *9j#hu1^_u^-9fqd=hf*zy%%!5lr+0)mkyw#!7w*ug53y6y%g4',        // Additional header for password
        );

        // Payload (if necessary)
        $payload = array();

        // cURL options
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);    
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload)); // Can be empty or omitted

        // Execute the request
        $response = curl_exec($ch);

        // Check for errors
        if (curl_errno($ch)) {
            $result = array(
                'status' => 'error',
                'message' => curl_error($ch),
                'url'=>$url,

            );
        } else {
            // Decode the response
            $result = json_decode($response, true);
        }
      

        // // Decode the response
        // $result = json_decode($response, true);
        curl_close($ch);
        // // Check the response status and get the new token
        if ($result['status'] === 'success' && isset($result['data']['token'])) {
            return $result['data']['token'];  // Return the new token
        } else {
            // Handle the case where the token couldn't be retrieved
            return array('status' => 'error', 'message' => 'Unable to retrieve new token.');
        }
    }

    public function get_donor_data($payload) {
        // Load URL helper
        $this->load->helper('url');
        
        // Ensure the token is valid (generate or refresh if necessary)
        $this->ensure_valid_token();
 // $url = 'https://simpd.sardjito.co.id/api/v1/skrining/'.$payload['donor']['data_donasi']['no_kunjungan'];
        // API base URL
        $url = 'https://simpd.sardjito.co.id/api/v1/donor/'.$payload['donor']['nomor'];

        // Set up the cURL request
        $ch = curl_init($url);
        
        // Headers with the global token
        $headers = array(
            'Content-Type: application/json',
            'x-token: ' . $this->token,  // Use the global token
        );
        
        // cURL options for GET request
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);    
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');  // Set method to GET
        
        // Execute the request
        $response = curl_exec($ch);
        
        // Check for errors
        if (curl_errno($ch)) {
            $result = array(
                'status' => 'error',
                'message' => curl_error($ch),
            );
        } else {
           
            $result = json_decode($response, true);
        }
        
        // Close the cURL session
        curl_close($ch);
        
        // Return the result
        return $result;
    }

    public function send_donor_data($payload) {
        $this->load->helper('url');
        // Ensure the token is valid (generate or refresh if necessary)
        $this->ensure_valid_token();
        $url = 'https://simpd.sardjito.co.id/api/v1/donor';
        
        // Set up the cURL request
        $ch = curl_init($url);
        
        // Headers
        $headers = array(
            'Content-Type: application/json',
            'x-token: ' . $this->token,  // Use the global token
        );
        
        // cURL options
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        
        // Execute the request
        $response = curl_exec($ch);
        
        // Check for errors
        if (curl_errno($ch)) {
            $result = array(
                'status' => 'error',
                'message' => curl_error($ch),
            );
        } else {
            // Decode the response
            $result = json_decode($response, true);
        }
        
        // Close the cURL session
        curl_close($ch);
        
        // Return the result
        return $result;
    }

    public function send_skrining_data($payload) {
        $this->load->helper('url');
        $this->ensure_valid_token();
        // $url = 'https://simpd.sardjito.co.id/api/v1/skrining/'.$payload['donor']['data_donasi']['no_kunjungan'];
        $url = 'https://simpd.sardjito.co.id/api/v1/skrining';
       
        // Set up the cURL request
        $ch = curl_init($url);
        
        
        // Headers
        $headers = array(
            'Content-Type: application/json',
             'x-token: ' . $this->token,  // Use the global token
        );
        
        // cURL options
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);    
         curl_setopt($ch, CURLOPT_POST, true);
        // curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');  // Change to PUT method
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        
        // Execute the request
        $response = curl_exec($ch);
        
        // Check for errors
        if (curl_errno($ch)) {
            $result = array(
                'status' => 'error',
                'message' => curl_error($ch),
                'url'=>$url,

            );
        } else {
            $result = json_decode($response, true);
        }
        
        // Close the cURL session
        curl_close($ch);
        
        // Return the result
        return $result;
    }
 
}