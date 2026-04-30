<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class laporan_detail_kehadiran_pegawai_per_periode_model extends MY_Model {

    public function __construct() {
        parent::__construct();

        $this->db = $this->load->database('sdm', true);
    }

    function getDataLaporan($params) {
        $bulan = $params['bulan'];
        $tahun = $params['tahun'];
        $lastDay  = date("t-m-Y", strtotime("01-{$bulan}-{$tahun}"));

        $addWhereTup = "";
        $addWhere = "";
        if(!empty($params['KODE_SATKER'])) {
            $kodeSatker = $params['KODE_SATKER'];
            $addWhereTup .= "AND SUB_TUP.MST_UNIT_MSU_KODE = '$kodeSatker'";
            $addWhere .= "AND B.MST_UNIT_MSU_KODE = '$kodeSatker'";
        }

        $query = $this->db->query("
            SELECT /*+ CURSOR_SHARING_EXACT */
                G.MSU_NAMA AS BAGIAN
                ,F.MSU_NAMA AS SUB_BAGIAN
                ,A.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
                ,LTRIM(C.MPG_GELAR_DEPAN||' '||C.MPG_NAMA||' '||C.MPG_GELAR_BELAKANG, ' ') AS NAMA
                ,C.MPG_NIP AS NIP
                ,TO_CHAR(TO_DATE(A.DTPK_TANGGAL), 'DD-MM-YYYY') AS TANGGAL
                ,TO_CHAR(TO_DATE(A.DTPK_TANGGAL), 'DAY','nls_date_language = INDONESIAN') AS HARI
                ,NVL(D.RSA_NAMA, '-') AS RSA_NAMA
                ,NVL(TO_CHAR(A.DTPK_JAM_MASUK, 'HH24:MI'), '00:00') AS JAM_MASUK
                ,NVL(TO_CHAR(A.DTPK_JAM_KELUAR, 'HH24:MI'), '00:00') AS JAM_KELUAR
                ,CASE
                    WHEN (A.DTPK_JAM_MULAI_LEMBUR+(DTPK_JML_TERLAMBAT/60/24)) < A.DTPK_JAM_KELUAR 
                        THEN TO_CHAR((A.DTPK_JAM_MULAI_LEMBUR+(DTPK_JML_TERLAMBAT/60/24)), 'HH24:MI')
                    ELSE  
                        '00:00'
                END    
                AS JAM_MULAI_LEMBUR
                ,CASE
                    WHEN (A.DTPK_JAM_MULAI_LEMBUR+(DTPK_JML_TERLAMBAT/60/24)) < A.DTPK_JAM_KELUAR
                        THEN TO_CHAR(A.DTPK_JAM_AKHIR_LEMBUR, 'HH24:MI')
                    ELSE  
                        '00:00'
                END  
                AS JAM_AKHIR_LEMBUR
                ,NVL(TO_CHAR(A.DTPK_JAM_MULAI_TERLAMBAT, 'HH24:MI'), '00:00') AS JAM_MULAI_TERLAMBAT
                ,NVL(TO_CHAR(A.DTPK_JAM_AKHIR_TERLAMBAT, 'HH24:MI'), '00:00') AS JAM_AKHIR_TERLAMBAT
                ,NVL(TO_CHAR(A.DTPK_JAM_MULAI_PC, 'HH24:MI'), '00:00') AS JAM_MULAI_PC
                ,NVL(TO_CHAR(A.DTPK_JAM_AKHIR_PC, 'HH24:MI'), '00:00') AS JAM_AKHIR_PC

                /**BEGIN JUMLAH LEBIH KERJA**/
                ,(CASE 
                    WHEN (DTPK_JML_LEMBUR-DTPK_JML_TERLAMBAT) >= 0 and LENGTH(FLOOR((DTPK_JML_LEMBUR-DTPK_JML_TERLAMBAT) / 60)) = 1 THEN TO_CHAR(FLOOR((DTPK_JML_LEMBUR-DTPK_JML_TERLAMBAT) / 60), '09') 
                    WHEN (DTPK_JML_LEMBUR-DTPK_JML_TERLAMBAT) >= 0 and LENGTH(FLOOR((DTPK_JML_LEMBUR-DTPK_JML_TERLAMBAT) / 60)) = 2 THEN TO_CHAR(FLOOR((DTPK_JML_LEMBUR-DTPK_JML_TERLAMBAT) / 60), '99') 
                    ELSE TO_CHAR(0, '00') 
                    END || ':' ||
                    CASE 
                    WHEN (DTPK_JML_LEMBUR-DTPK_JML_TERLAMBAT) >= 0 and LENGTH(MOD((DTPK_JML_LEMBUR-DTPK_JML_TERLAMBAT), 60)) = 1 THEN TRIM(TO_CHAR(MOD((DTPK_JML_LEMBUR-DTPK_JML_TERLAMBAT), 60), '09')) 
                    WHEN (DTPK_JML_LEMBUR-DTPK_JML_TERLAMBAT) >= 0 and LENGTH(MOD((DTPK_JML_LEMBUR-DTPK_JML_TERLAMBAT), 60)) = 2 THEN TRIM(TO_CHAR(MOD((DTPK_JML_LEMBUR-DTPK_JML_TERLAMBAT), 60), '99')) 
                    ELSE TRIM(TO_CHAR(0, '00')) 
                    END
                    ) AS JML_LEBIH_KERJA
                /** END OF JUMLAH LEBIH KERJA**/
                /**BEGIN JUMLAH TERLAMBAT**/
                ,CASE WHEN LENGTH(FLOOR(DTPK_JML_TERLAMBAT / 60)) = 1 THEN TO_CHAR(FLOOR(DTPK_JML_TERLAMBAT / 60), '09') WHEN LENGTH(FLOOR(DTPK_JML_TERLAMBAT / 60)) = 2 THEN TO_CHAR(FLOOR(DTPK_JML_TERLAMBAT / 60), '99') ELSE TO_CHAR(0, '00') END || ':' || CASE WHEN LENGTH(MOD(DTPK_JML_TERLAMBAT, 60)) = 1 THEN TRIM(TO_CHAR(MOD(DTPK_JML_TERLAMBAT, 60), '09')) WHEN LENGTH(MOD(DTPK_JML_TERLAMBAT, 60)) = 2 THEN TRIM(TO_CHAR(MOD(DTPK_JML_TERLAMBAT, 60), '99')) ELSE TRIM(TO_CHAR(0, '00')) END AS JML_TERLAMBAT
                /** END OF JUMLAH TERLAMBAT**/
                /**BEGIN JUMLAH PULANG CEPAT**/
                ,CASE WHEN LENGTH(FLOOR(ABS(DTPK_JML_PC) / 60)) = 1 THEN TO_CHAR(FLOOR(ABS(DTPK_JML_PC) / 60), '09') WHEN LENGTH(FLOOR(ABS(DTPK_JML_PC) / 60)) = 2 THEN TO_CHAR(FLOOR(ABS(DTPK_JML_PC) / 60), '99') ELSE TO_CHAR(0, '00') END || ':' || CASE WHEN LENGTH(MOD(ABS(DTPK_JML_PC), 60)) = 1 THEN TRIM(TO_CHAR(MOD(ABS(DTPK_JML_PC), 60), '09')) WHEN LENGTH(MOD(ABS(DTPK_JML_PC), 60)) = 2 THEN TRIM(TO_CHAR(MOD(ABS(DTPK_JML_PC), 60), '99')) ELSE TRIM(TO_CHAR(0, '00')) END AS JML_PULANG_CEPAT
                /** END OF JUMLAH PULANG CEPAT**/

                ,CASE WHEN RSA_SINGKATAN = 'S' THEN 'V' ELSE '-' END AS S
                ,CASE WHEN RSA_SINGKATAN = 'I' THEN 'V' ELSE '-' END AS I
                ,CASE WHEN RSA_SINGKATAN = 'A' THEN 'V' ELSE '-' END AS A
                /**,CASE WHEN RSA_SINGKATAN = 'L' THEN 'V' ELSE '-' END AS L**/
                ,CASE WHEN RSA_SINGKATAN = 'C' THEN 'V' ELSE '-' END AS C
                ,CASE WHEN RSA_SINGKATAN = 'CSC' THEN 'V' ELSE '-' END AS CSC
                ,CASE WHEN RSA_SINGKATAN NOT IN ('S', 'I', 'A', 'L', 'C', 'CSC')
                                AND D.RSA_JENIS = '0' THEN 'V' ELSE '-' END AS LAIN
                ,CASE WHEN DTPK_JML_TERLAMBAT IS NULL OR DTPK_JML_TERLAMBAT = 0 THEN '-' ELSE 'V' END AS ISTERLAMBAT
                ,CASE WHEN DTPK_JML_PC IS NULL OR DTPK_JML_PC = 0 THEN '-' ELSE 'V' END AS ISPC
                ,A.DTPK_ALASAN
                ,CASE WHEN B.TPK_IS_VERIF IS NULL OR B.TPK_IS_VERIF = 0 THEN 'BELUM' ELSE 'SUDAH' END AS VERIF
                ,NVL(A.DTPK_IS_VERIF_LAP, '0') AS IS_VERIF_LAP
                ,CASE WHEN A.DTPK_IS_VERIF_LAP IS NULL OR A.DTPK_IS_VERIF_LAP = 0 THEN 'BELUM' ELSE 'SUDAH' END AS NAMA_VERIF_LAP
            FROM DET_TRANS_PERSONAL_KEHADIRAN A
            LEFT JOIN TRANS_PERSONAL_KEHADIRAN B ON A.TR_PERSNL_KEHDR_TPK_ID = B.TPK_ID
            LEFT JOIN MST_PEGAWAI C ON A.MST_PEGAWAI_MPG_KODE = C.MPG_KODE
            LEFT JOIN REF_STATUS_ABSEN D ON A.REF_STATUS_ABSEN_RSA_KODE = D.RSA_KODE
            JOIN (
                SELECT ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) AS RN
                    ,SUB_TUP.TUP_TGL_SKMULAI
                    ,SUB_TUP.TUP_TGL_SKAKHIR
                    ,SUB_TUP.MST_PEGAWAI_MPG_KODE
                    ,SUB_TUP.MST_UNIT_MSU_KODE
                FROM TRANS_UNIT_PEGAWAI SUB_TUP
                WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= LAST_DAY(TO_DATE('$bulan-$tahun', 'MM-YYYY')) AND COALESCE(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), LAST_DAY(TO_DATE('$bulan-$tahun', 'MM-YYYY'))) >= TO_DATE('$bulan-$tahun', 'MM-YYYY')
                    $addWhereTup
            ) E ON E.MST_PEGAWAI_MPG_KODE = C.MPG_KODE AND E.RN = 1
            LEFT JOIN MST_UNIT F ON E.MST_UNIT_MSU_KODE = F.MSU_KODE
            LEFT JOIN MST_UNIT G ON F.MSU_PARENT = G.MSU_KODE
            WHERE 
                A.DTPK_TANGGAL BETWEEN TO_DATE('$bulan-$tahun', 'MM-YYYY') AND LAST_DAY(TO_DATE('{$lastDay} 23:59:59', 'DD-MM-YYYY HH24:MI:SS'))
                --AND C.MPG_ISAKTIF = '1'
                $addWhere
            ORDER BY 
            G.MSU_KODE
            ,F.MSU_NAMA
            ,C.MPG_NAMA
            ,A.DTPK_TANGGAL ASC
        ");
        return $query;
    }

    public function dbSetStatusVerifLlap($params = array()) {
        $response = array(
            'status' => FALSE,
            'msg' => "Parameter yang dikirim tidak valid."
        );

        $bulan = $params['bulan'];
        $tahun = $params['tahun'];
        $kodeSatker = $params['KODE_SATKER'];
        $userId = $this->session->userdata('userid');

        $this->db->trans_begin();

        if(!empty($params['statusVerifLap'])) {
            $statusVerifLap = '1';
            $tanggalVerifLap = 'SYSDATE';
            $strTipeVerif = "verifikasi";
        } else {
            $statusVerifLap = '0';
            $tanggalVerifLap = 'NULL';
            $strTipeVerif = "batal verifikasi";
        }

        $this->db->query("
            UPDATE TRANS_PERSONAL_KEHADIRAN TPK
            SET TPK.TPK_IS_VERIF = '$statusVerifLap'
                ,TPK.TPK_USER_VERIF = '$userId' 
                ,TPK.TPK_TGL_VERIF = $tanggalVerifLap
            WHERE TPK.MST_UNIT_MSU_KODE = '$kodeSatker'
                AND TO_CHAR(TPK.TPK_BULAN, 'MM-YYYY') = '$bulan-$tahun'
        ");
        
        $this->db->query("
            UPDATE DET_TRANS_PERSONAL_KEHADIRAN DTPK
            SET DTPK.DTPK_IS_VERIF_LAP = '$statusVerifLap'
                ,DTPK.DTPK_TGL_VERIF_LAP = $tanggalVerifLap
            WHERE DTPK.DTPK_ID IN (
                SELECT DTPK.DTPK_ID
                FROM DET_TRANS_PERSONAL_KEHADIRAN DTPK
                JOIN (
                    SELECT 
                        ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
                        ,SUB_TUP.*
                    FROM TRANS_UNIT_PEGAWAI SUB_TUP
                    WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= LAST_DAY(TO_DATE('$bulan-$tahun 23:59:59', 'MM-YYYY HH24:MI:SS')) AND COALESCE(SUB_TUP.TUP_TGL_SKAKHIR, LAST_DAY(TO_DATE('$bulan-$tahun 23:59:59', 'MM-YYYY HH24:MI:SS'))) >= TO_DATE('$bulan-$tahun', 'MM-YYYY')
                        AND SUB_TUP.MST_UNIT_MSU_KODE = '$kodeSatker'
                ) TUP ON TUP.MST_PEGAWAI_MPG_KODE = DTPK.MST_PEGAWAI_MPG_KODE AND TUP.RN = 1
                WHERE DTPK.DTPK_TANGGAL BETWEEN TO_DATE('$bulan-$tahun', 'MM-YYYY') AND LAST_DAY(TO_DATE('$bulan-$tahun 23:59:59', 'MM-YYYY HH24:MI:SS'))
            )
        ");


        if($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $response['msg'] = "Terjadi kesalahan saat melakukan $strTipeVerif laporan detail kehadiran data oleh SDM";
        } else {
            $this->db->trans_commit();
            if($this->db->affected_rows() > 0) {
                $response['status'] = TRUE;
                $response['msg'] = ucfirst($strTipeVerif) . " data laporan detail kehadiran oleh SDM berhasil dilakukan.";
            } else {
                $response['msg'] = "Tidak ditemukan data untuk di" . $strTipeVerif;
            }
        }

        return $response;
    }

    public function dbGetDataVerifSatker($params = array()) {
        $bulan = $params['bulan'];
        $tahun = $params['tahun'];

        $lastDay  = date("t-m-Y", strtotime("01-{$bulan}-{$tahun}"));

        $query = $this->db->query("
            SELECT /*+ CURSOR_SHARING_EXACT */
                MU.MSU_KODE AS KODE_SATKER
                ,MU.MSU_NAMA AS NAMA_SATKER
                ,COUNT(DTUP.MST_PEGAWAI_MPG_KODE) AS JML_PEG
                ,COUNT(DTUP.TPK_IS_VERIF) AS JML_VERIF_SINKRON
                ,COUNT(DTUP.MST_PEGAWAI_MPG_KODE) - COUNT(DTUP.TPK_IS_VERIF) AS JML_BELUM_VERIF_SINKRON
                --,CASE WHEN COUNT(
                --    (SELECT DISTINCT COALESCE(DTPK.DTPK_IS_VERIF_LAP, '0') AS DTPK_IS_VERIF_LAP
                --    FROM DET_TRANS_PERSONAL_KEHADIRAN DTPK
                --    WHERE DTPK.DTPK_TANGGAL BETWEEN TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY') AND TO_DATE('$lastDay 23:59:59', 'DD-MM-YYYY HH24:MI:SS')
                --        AND DTPK.MST_PEGAWAI_MPG_KODE = DTUP.MST_PEGAWAI_MPG_KODE
                --        AND COALESCE(DTPK.DTPK_IS_VERIF_LAP, '0') = '0'
                --    GROUP BY DTPK.DTPK_IS_VERIF_LAP)
                --) > 0 THEN '0' ELSE '1' END STATUS_VERIF_LAP
                ,CASE 
                    WHEN SUM(CASE WHEN DTPK_IS_VERIF_LAP IS NULL OR DTPK_IS_VERIF_LAP = '0' THEN 1 ELSE 0 END) >= 1 
                    THEN '0' 
                    ELSE '1' 
                END AS STATUS_VERIF_LAP
            FROM MST_UNIT MU
            JOIN (
                SELECT 
                    TPK.TPK_IS_VERIF
                    ,DTPK.MST_PEGAWAI_MPG_KODE
                    ,TUP.MST_UNIT_MSU_KODE
                    ,DTPK.DTPK_IS_VERIF_LAP
                FROM TRANS_PERSONAL_KEHADIRAN TPK
                JOIN DET_TRANS_PERSONAL_KEHADIRAN DTPK ON TPK.TPK_ID = DTPK.TR_PERSNL_KEHDR_TPK_ID 
                JOIN (
                    SELECT 
                        ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
                        ,SUB_TUP.*
                    FROM TRANS_UNIT_PEGAWAI SUB_TUP
                    WHERE SUB_TUP.TUP_TGL_SKMULAI <= TO_DATE('$lastDay 23:59:59', 'DD-MM-YYYY HH24:MI:SS') AND COALESCE(SUB_TUP.TUP_TGL_SKAKHIR, TO_DATE('$lastDay 23:59:59', 'DD-MM-YYYY HH24:MI:SS')) >= TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY')
                        --AND SUB_TUP.MST_UNIT_MSU_KODE IN ()
                ) TUP ON TUP.MST_PEGAWAI_MPG_KODE = DTPK.MST_PEGAWAI_MPG_KODE AND RN = 1
                WHERE DTPK.DTPK_TANGGAL BETWEEN TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY') AND TO_DATE('$lastDay 23:59:59', 'DD-MM-YYYY HH24:MI:SS')
                GROUP BY 
                    TPK.TPK_IS_VERIF
                    ,DTPK.MST_PEGAWAI_MPG_KODE
                    ,TUP.MST_UNIT_MSU_KODE
                    ,DTPK.DTPK_IS_VERIF_LAP
            ) DTUP ON DTUP.MST_UNIT_MSU_KODE = MU.MSU_KODE 
            GROUP BY 
                MU.MSU_KODE
                ,MU.MSU_NAMA
                ,DTUP.MST_UNIT_MSU_KODE
            ORDER BY MU.MSU_NAMA
        ");

        return $query;
    }

}

/*
 * End of file laporan_daftar_hadir_pegawai_model.php
 * Location: /application/modules/sdm/models/mst_pegawai_model.php
 */