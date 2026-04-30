<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_ringkas_kehadiran_detail_model extends MY_Model {

    public function __construct() {
        parent::__construct();

        $this->db = $this->load->database('sdm', true);
    }

    function getDataLaporan($msuKode, $bulan, $tahun) {
        $msuKode = msuKodeArrToStr($msuKode);

        $query = $this->db->query("
                        SELECT  CASE
                                    WHEN TRIM(MP.MPG_GELAR_DEPAN) IS NOT NULL
                                        THEN TRIM(MP.MPG_GELAR_DEPAN) || ' '
                                    ELSE
                                        NULL
                                END AS MPG_GELAR_DEPAN
                                ,CASE
                                    WHEN TRIM(MP.MPG_GELAR_BELAKANG) IS NOT NULL
                                        THEN ', ' || TRIM(MP.MPG_GELAR_BELAKANG)
                                    ELSE
                                        NULL
                                END AS MPG_GELAR_BELAKANG
                                ,MP.MPG_NAMA
                                ,MP.MPG_NIP
                                    ,SUM(
                                        /* ON-CALL */
                                        CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE = '22' THEN 0

                                                /*CASE WHEN (
                                                            SELECT Y.MSHARI_TIPE_SHIFT
                                                            FROM MST_SHIFT_HARI Y
                                                            LEFT JOIN REF_HARI X ON Y.REF_HARI_RHARI_KODE = X.RHARI_KODE
                                                            WHERE Y.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
                                                                    AND X.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')                                           
                                                ) = '1' THEN                                    
                                                        (CASE WHEN (SELECT COUNT(SUB_DTPK.DTPK_ID) FROM DET_TRANS_PERSONAL_KEHADIRAN SUB_DTPK WHERE SUB_DTPK.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TRUNC(SUB_DTPK.DTPK_TANGGAL) = TRUNC(DTPK.DTPK_TANGGAL)) > 1 THEN 0 ELSE 1 END)
                                                ELSE 
                                                0 END
                                                */
                                            ELSE        

                                                    CASE 
                                                        WHEN /* TIPE SHIFT 1: MASUK */
                                                            (
                                                            SELECT Y.MSHARI_TIPE_SHIFT
                                                            FROM MST_SHIFT_HARI Y
                                                            LEFT JOIN REF_HARI X ON Y.REF_HARI_RHARI_KODE = X.RHARI_KODE
                                                            WHERE Y.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
                                                                    AND X.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
                                                                    AND (RSA.RSA_JENIS = '1' OR (REF_STATUS_ABSEN_RSA_KODE IN (
                                                                            SELECT RSA_KODE FROM REF_STATUS_ABSEN
                                                                            WHERE RSA_IS_CUTI = '1'
                                                                                  AND RSA_ISAKTIF = '1'
                                                                                  --AND RSA_STATUS_HARI_LIBUR = '1'
                                                                            UNION
                                                                            SELECT * FROM (
                                                                              SELECT '02' FROM DUAL UNION ALL
                                                                              SELECT '04' FROM DUAL UNION ALL
                                                                              SELECT '06' FROM DUAL UNION ALL
                                                                              SELECT '09' FROM DUAL UNION ALL
                                                                              SELECT '10' FROM DUAL UNION ALL
                                                                              SELECT '13' FROM DUAL UNION ALL
                                                                              SELECT '15' FROM DUAL UNION ALL
                                                                              SELECT '20' FROM DUAL UNION ALL
                                                                              SELECT '21' FROM DUAL
                                                                              )
                                                                            )
                                                                    )) /* DINAS LUAR KOTA, CUTI, ALPA, SAKIT TANPA SURAT KET DOKTER,IJIN, SAKIT DG SURAT DOKTER, LAIN */
                                                            ) IS NOT NULL THEN
                                                            CASE WHEN MHLN.MHLN_TANGGAL IS NOT NULL THEN 1
                                                                    --CASE 
                                                                    --		WHEN (SELECT DISTINCT(RFS.RSK_STATUS_LIBUR_NAS) FROM REF_SHIFT RFS WHERE RFS.RSK_ISAKTIF = 1 AND RFS.RSK_KODE = DTPK.REF_SHIFT_RSK_KODE) = 1 THEN 1
                                                                    --		WHEN (SELECT DISTINCT(RFS.RSK_STATUS_CUTI_BERSAMA) FROM REF_SHIFT RFS WHERE RFS.RSK_ISAKTIF = 1 AND RFS.RSK_KODE = DTPK.REF_SHIFT_RSK_KODE) = 1 THEN 1
                                                                    --ELSE 1 END
                                                            ELSE 
                                                                    -- TIDAK ADA HARI LIBUR NASIONAL PADA TANGGAL TERKAIT (SAAT PERULANGAN)
                                                                    CASE WHEN MSHARI_TIPE_SHIFT = '1' THEN 1 
                                                                    ELSE
                                                                        0 --TIDAK DIHITUNG
                                                                    END
                                                            END
                                                        ELSE 0 --TIDAK DIHITUNG
                                                    END
                                                END /* END OF ON-CALL */    
                                    ) AS TOTAL_DINAS
                                    ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE = '01' THEN 1 ELSE 0 END) AS HADIR_KERJA
                                    ,SUM(CASE WHEN (
                                                /* cari tipe shift */
                                                CASE 
                                                    WHEN MHLN.MHLN_TANGGAL IS NOT NULL THEN
                                                        -- CEK JIKA SHIFT LIBUR
                                                        CASE WHEN RSA.RSA_KODE = '07' THEN '0' 
                                                        ELSE 													
                                                            /* JIKA shift TERPENGARUH LIBUR NASIONAL */
                                                            CASE 
                                                                WHEN (
                                                                        SELECT DISTINCT(RFS.RSK_KODE) 
                                                                        FROM REF_SHIFT RFS 
                                                                        WHERE RFS.RSK_KODE = DTPK.REF_SHIFT_RSK_KODE 
                                                                            AND (RFS.RSK_STATUS_LIBUR_NAS = '1')

                                                                            --AND (RFS.RSK_STATUS_LIBUR_NAS = '1' OR RFS.RSK_STATUS_CUTI_BERSAMA = '1')
                                                                    ) IS NOT NULL AND MHLN.REF_JNS_LIBUR_RJHL_KODE = '01' THEN '0'
                                                                WHEN (
                                                                        SELECT DISTINCT(RFS.RSK_KODE) 
                                                                        FROM REF_SHIFT RFS 
                                                                        WHERE RFS.RSK_KODE = DTPK.REF_SHIFT_RSK_KODE 
                                                                            AND (RFS.RSK_STATUS_CUTI_BERSAMA = '1')

                                                                            --AND (RFS.RSK_STATUS_LIBUR_NAS = '1' OR RFS.RSK_STATUS_CUTI_BERSAMA = '1')
                                                                    ) IS NOT NULL AND MHLN.REF_JNS_LIBUR_RJHL_KODE = '02' THEN '0'																

                                                                ELSE '1' 
                                                            END
                                                        END
                                                    WHEN RSA.RSA_KODE = '07' THEN '0' -- LIBUR
                                                ELSE MSH.MSHARI_TIPE_SHIFT
                                                END
                                                ) = 0 AND (TO_CHAR(DTPK_JAM_MASUK, 'HH24:MI:SS') <> '00:00:00') THEN 1 ELSE 0 END) AS HADIR_LIBUR
                                /*,SUM(DTPK_JML_LEMBUR) * 24 AS JUMLAH_LEMBUR*/
                                ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE = '10' THEN 1 ELSE 0 END) AS SAKIT_DG_SURAT_DOKTER
                                ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE = '09' THEN 1 ELSE 0 END) AS IJIN_RESMI
                                ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE = '06' THEN 1 ELSE 0 END) AS ALPA
                                ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE IN (
                                                                                        SELECT RSA_KODE FROM REF_STATUS_ABSEN
                                                                                        WHERE RSA_IS_CUTI = '1'
                                                                                              AND RSA_ISAKTIF = '1'
                                                                                ) AND MSHARI_TIPE_SHIFT = '1' THEN 1 ELSE 0 END) AS CUTI_RESMI
                                ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE IN ('02', '13', '15', '17') THEN 1 ELSE 0 END) AS TUGAS_RESMI
                                ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE NOT IN ('01', '02', '06', '07', '09', '10', '15', '17', '19', '31') AND 
                                                                               REF_STATUS_ABSEN_RSA_KODE NOT IN (
                                                                                        SELECT RSA_KODE FROM REF_STATUS_ABSEN
                                                                                        WHERE RSA_IS_CUTI = '1'
                                                                                              AND RSA_ISAKTIF = '1'
                                                                                ) THEN 1 ELSE 0 END) AS LAIN
                                ,SUM(CASE WHEN NVL((DTPK_JAM_AKHIR_TERLAMBAT - DTPK_JAM_MULAI_TERLAMBAT)*24*60, 0) < 1 THEN 0 ELSE 1 END) AS JML_TERLAMBAT
                                ,SUM(CASE WHEN DTPK_JML_PC IS NULL OR DTPK_JML_PC = 0 THEN 0 ELSE 1 END) AS JML_PULANG_CEPAT
                                --,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE = '01' THEN (DTPK_JAM_KELUAR - DTPK_JAM_MASUK) * 24 ELSE 0 END ) AS JAM_EFEKTIF
                                ,SUM(CASE WHEN RSA.RSA_JENIS = '1' THEN (DTPK_JAM_KELUAR - DTPK_JAM_MASUK) * 24 ELSE 0 END ) AS JAM_EFEKTIF
                                ,(
                                 CASE WHEN TPK_IS_VERIF = '1'
                                        THEN 'TELAH DIVERIFIKASI'
                                        ELSE
                                               'BELUM DIVERIFIKASI'
                                 END

                                ) TPK_IS_VERIF
                                
                                ,SUM(CASE WHEN ROUND((DTPK.DTPK_JAM_MASUK - DTPK.DTPK_JAM_MULAI_TERLAMBAT) * 24 * 60) >= 1 AND ROUND((DTPK.DTPK_JAM_MASUK - DTPK.DTPK_JAM_MULAI_TERLAMBAT) * 24 * 60) <= 30 THEN 1 ELSE 0 END) AS TERLAMBAT_1_30
                                ,SUM(CASE WHEN ROUND((DTPK.DTPK_JAM_MASUK - DTPK.DTPK_JAM_MULAI_TERLAMBAT) * 24 * 60) >= 31 AND ROUND((DTPK.DTPK_JAM_MASUK - DTPK.DTPK_JAM_MULAI_TERLAMBAT) * 24 * 60) <= 60 THEN 1 ELSE 0 END) AS TERLAMBAT_31_60
                                ,SUM(CASE WHEN ROUND((DTPK.DTPK_JAM_MASUK - DTPK.DTPK_JAM_MULAI_TERLAMBAT) * 24 * 60) >= 61 AND ROUND((DTPK.DTPK_JAM_MASUK - DTPK.DTPK_JAM_MULAI_TERLAMBAT) * 24 * 60) <= 90 THEN 1 ELSE 0 END) AS TERLAMBAT_61_90
                                ,SUM(CASE WHEN ROUND((DTPK.DTPK_JAM_MASUK - DTPK.DTPK_JAM_MULAI_TERLAMBAT) * 24 * 60) >= 91 THEN 1 ELSE 0 END) AS TERLAMBAT_91

                                ,SUM(CASE WHEN DTPK.DTPK_JML_PC != 0 AND ROUND((DTPK.DTPK_JAM_AKHIR_PC - DTPK.DTPK_JAM_MULAI_PC) * 24 * 60) >= 1 AND ROUND((DTPK.DTPK_JAM_AKHIR_PC - DTPK.DTPK_JAM_MULAI_PC) * 24 * 60) <= 30 THEN 1 ELSE 0 END) AS PC_1_30
                                ,SUM(CASE WHEN DTPK.DTPK_JML_PC != 0 AND ROUND((DTPK.DTPK_JAM_AKHIR_PC - DTPK.DTPK_JAM_MULAI_PC) * 24 * 60) >= 31 AND ROUND((DTPK.DTPK_JAM_AKHIR_PC - DTPK.DTPK_JAM_MULAI_PC) * 24 * 60) <= 60 THEN 1 ELSE 0 END) AS PC_31_60
                                ,SUM(CASE WHEN DTPK.DTPK_JML_PC != 0 AND ROUND((DTPK.DTPK_JAM_AKHIR_PC - DTPK.DTPK_JAM_MULAI_PC) * 24 * 60) >= 61 AND ROUND((DTPK.DTPK_JAM_AKHIR_PC - DTPK.DTPK_JAM_MULAI_PC) * 24 * 60) <= 90 THEN 1 ELSE 0 END) AS PC_61_90
                                ,SUM(CASE WHEN DTPK.DTPK_JML_PC != 0 AND ROUND((DTPK.DTPK_JAM_AKHIR_PC - DTPK.DTPK_JAM_MULAI_PC) * 24 * 60) >= 91 THEN 1 ELSE 0 END) AS PC_91
                                ,CASE WHEN RSP.RSPG_IS_OUTSOURCHING = '1' THEN ' (OUTSOURCING)' ELSE '' END RSPG_IS_OUTSOURCHING_TEXT
                        FROM (
                            SELECT MAX(TUP.TUP_ID) TUP_ID, TUP.MST_PEGAWAI_MPG_KODE
                            FROM TRANS_UNIT_PEGAWAI TUP
                            WHERE TUP.MST_UNIT_MSU_KODE IN ($msuKode)
                                    AND (TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY') <=  TRUNC(NVL(TUP.TUP_TGL_SKAKHIR, SYSDATE)) AND LAST_DAY(TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY')) >= TRUNC(NVL(TUP.TUP_TGL_SKMULAI, SYSDATE)))
                            GROUP BY TUP.MST_PEGAWAI_MPG_KODE
                        ) MAX_TUP
                        JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
                        LEFT JOIN MST_PEGAWAI MP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
                        LEFT JOIN DET_TRANS_PERSONAL_KEHADIRAN DTPK ON TUP.MST_PEGAWAI_MPG_KODE = DTPK.MST_PEGAWAI_MPG_KODE
                        LEFT JOIN TRANS_PERSONAL_KEHADIRAN TPK ON DTPK.TR_PERSNL_KEHDR_TPK_ID = TPK.TPK_ID
                        LEFT JOIN REF_HARI RH ON TO_CHAR(DTPK.DTPK_TANGGAL, 'D') = RH.RHARI_KODE_DB
                        LEFT JOIN MST_SHIFT_HARI MSH ON DTPK.REF_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE AND MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
                        LEFT JOIN MST_UNIT MU ON TUP.MST_UNIT_MSU_KODE = MU.MSU_KODE
                        LEFT JOIN REF_STATUS_ABSEN RSA ON DTPK.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE 
                        LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON TRUNC(MHLN.MHLN_TANGGAL) = TRUNC(DTPK.DTPK_TANGGAL) AND MHLN.MHLN_ISAKTIF = '1'
                        LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
                        WHERE TO_CHAR(TPK.TPK_BULAN, 'YYYY-MM') = '$tahun-$bulan' /** YYYY-MM **/
                        GROUP BY MP.MPG_NAMA, MP.MPG_NIP, MSU_NAMA, MPG_GELAR_DEPAN, MPG_GELAR_BELAKANG, TPK_IS_VERIF, RSP.RSPG_IS_OUTSOURCHING
                        ORDER BY MPG_NAMA ASC
                ");

        return $query;
    }

}

/* 
 * End of file laporan_ringkas_kehadiran_detail_model.php
 * Location: /application/modules/sdm/models
 */ 