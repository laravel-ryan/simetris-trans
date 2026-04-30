<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class laporan_ringkas_kehadiran_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function getDataLaporan($msuKode, $bulan, $tahun, $statusPegawai, $kodePegawai = FALSE) {
        $where = $where2 = '';
        $msuKode2 = $this->msuKodeArrToStr($msuKode);

        if ($msuKode[0] == "00") {
        	$where2 .= "WHERE (TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY') <=  TRUNC(NVL(TUP.TUP_TGL_SKAKHIR, SYSDATE)) AND LAST_DAY(TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY')) >= TRUNC(NVL(TUP.TUP_TGL_SKMULAI, SYSDATE)))";
        }
        else{
        	$where2 .= "WHERE TUP.MST_UNIT_MSU_KODE IN ($msuKode2) AND (TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY') <=  TRUNC(NVL(TUP.TUP_TGL_SKAKHIR, SYSDATE)) AND LAST_DAY(TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY')) >= TRUNC(NVL(TUP.TUP_TGL_SKMULAI, SYSDATE)))";
        }

        if (!empty($statusPegawai)) {
        	$where .= "AND RSP.RJPG_KODE = '$statusPegawai'";
        }

        if($kodePegawai){
            $where .= " AND MP.MPG_KODE = '$kodePegawai' ";
        }

        $rsaCutiSakitCovid = RSA_CUTI_SAKIT_COVID;
        $jamKerjaPerHari = 7.5;

        $query = $this->db->query("
            SELECT
                MPG_GELAR_DEPAN 
                ,MPG_NAMA 
                ,MPG_GELAR_BELAKANG
                ,MPG_KODE
                ,MPG_NIP
                ,STATUS_PEGAWAI
                ,TOTAL_DINAS
                ,HADIR_KERJA
                ,HADIR_LIBUR
                ,SAKIT_DG_SURAT_DOKTER
                ,IJIN_RESMI
                ,ALPA
                ,CUTI_RESMI
                ,CUTI_SAKIT_COVID
                ,TUGAS_RESMI
                ,LAIN
                ,SATKER
                ,(SAKIT_DG_SURAT_DOKTER+IJIN_RESMI+ALPA+CUTI_RESMI+CUTI_SAKIT_COVID+TUGAS_RESMI+LAIN) AS TOTAL
                ,ON_CALL
                ,NVL(LPAD(TRIM(TO_CHAR(FLOOR(TIME_ON_CALL / 60), '99')), 2, '0'), '00')
                || ':' ||
                NVL(LPAD(TRIM(TO_CHAR(MOD(TIME_ON_CALL, 60), '99')), 2, '0'), '00') AS TIME_ONCALL
                ,JAM_EFEKTIF
                ,TPK_IS_VERIF    
                ,JML_TERLAMBAT AS JML_TERLAMBAT
                ,JML_PULANG_CEPAT AS JML_PULANG_CEPAT
                ,CASE 
                    WHEN ROUND((JML_WAKTU_TERLAMBAT / 60)) >= 0 AND LENGTH(ROUND((JML_WAKTU_TERLAMBAT / 60))) = 1 THEN TO_CHAR(FLOOR((JML_WAKTU_TERLAMBAT / 60)), '09') 
                    WHEN ROUND((JML_WAKTU_TERLAMBAT / 60)) >= 0 AND LENGTH(ROUND((JML_WAKTU_TERLAMBAT / 60))) = 2 THEN TO_CHAR(FLOOR((JML_WAKTU_TERLAMBAT / 60)), '99') 
                    ELSE '00'
                END 

                || ':' || 
                CASE    
                    WHEN ROUND(MOD(JML_WAKTU_TERLAMBAT, 60)) >= 0 AND LENGTH(ROUND(MOD(JML_WAKTU_TERLAMBAT, 60))) = 1 THEN TO_CHAR(ROUND(MOD(JML_WAKTU_TERLAMBAT, 60)), '09') 
                    WHEN ROUND(MOD(JML_WAKTU_TERLAMBAT, 60)) >= 0 AND LENGTH(ROUND(MOD(JML_WAKTU_TERLAMBAT, 60))) = 2 THEN TO_CHAR(ROUND(MOD(JML_WAKTU_TERLAMBAT, 60)), '99') 
                    ELSE '00'           
                END AS JML_WAKTU_TERLAMBAT
                ,CASE 
                    WHEN ROUND((JML_WAKTU_PULANG_CEPAT / 60)) >= 0 AND LENGTH(ROUND((JML_WAKTU_PULANG_CEPAT / 60))) = 1 THEN TO_CHAR(FLOOR((JML_WAKTU_PULANG_CEPAT / 60)), '09') 
                    WHEN ROUND((JML_WAKTU_PULANG_CEPAT / 60)) >= 0 AND LENGTH(ROUND((JML_WAKTU_PULANG_CEPAT / 60))) = 2 THEN TO_CHAR(FLOOR((JML_WAKTU_PULANG_CEPAT / 60)), '99') 
                    ELSE '00'
                END 

                || ':' || 
                CASE    
                    WHEN ROUND(MOD(JML_WAKTU_PULANG_CEPAT, 60)) >= 0 AND LENGTH(ROUND(MOD(JML_WAKTU_PULANG_CEPAT, 60))) = 1 THEN TO_CHAR(ROUND(MOD(JML_WAKTU_PULANG_CEPAT, 60)), '09') 
                    WHEN ROUND(MOD(JML_WAKTU_PULANG_CEPAT, 60)) >= 0 AND LENGTH(ROUND(MOD(JML_WAKTU_PULANG_CEPAT, 60))) = 2 THEN TO_CHAR(ROUND(MOD(JML_WAKTU_PULANG_CEPAT, 60)), '99') 
                    ELSE '00'           
                END AS JML_WAKTU_PULANG_CEPAT
                ,RSPG_IS_OUTSOURCHING_TEXT
                ,JAM_KERJA_PER_HARI
                ,KONSTANTA_KONVERSI
                ,ALPA_MENIT
                ,AKUMULASI_ALPA_MENIT
                --,FLOOR(ALPA_MENIT * KONSTANTA_KONVERSI / (24 * 60)) || ' hari '
                --|| FLOOR(MOD((ALPA_MENIT * KONSTANTA_KONVERSI / 60), 24)) || ' jam '
                --|| MOD(ALPA_MENIT * KONSTANTA_KONVERSI, 60) || ' menit' AS ALPA_TEXT
                --,FLOOR(AKUMULASI_ALPA_MENIT * KONSTANTA_KONVERSI / (24 * 60)) || ' hari '
                --|| FLOOR(MOD((AKUMULASI_ALPA_MENIT * KONSTANTA_KONVERSI / 60), 24)) || ' jam '
                --|| MOD(AKUMULASI_ALPA_MENIT * KONSTANTA_KONVERSI, 60) || ' menit' AS AKUMULASI_ALPA_TEXT
                ,CASE 
                    WHEN ALPA_MENIT >= ({$jamKerjaPerHari} * 60) THEN 
                        FLOOR(ALPA_MENIT/({$jamKerjaPerHari} * 60)) || ' hari ' || MOD(ALPA_MENIT, ({$jamKerjaPerHari} * 60)) || ' menit'
                    ELSE 
                        ALPA_MENIT || ' menit'
                END AS ALPA_TEXT
                ,CASE 
                    WHEN AKUMULASI_ALPA_MENIT >= ({$jamKerjaPerHari} * 60) THEN 
                        FLOOR(AKUMULASI_ALPA_MENIT/({$jamKerjaPerHari} * 60)) || ' hari ' || MOD(AKUMULASI_ALPA_MENIT, ({$jamKerjaPerHari} * 60)) || ' menit'
                    ELSE 
                        AKUMULASI_ALPA_MENIT || ' menit'
                END AS AKUMULASI_ALPA_TEXT

                ,LEBIH_KERJA_SEBULAN
                ,AKUMULASI_LEBIH_KERJA
                --,FLOOR(LEBIH_KERJA_SEBULAN * KONSTANTA_KONVERSI / (24 * 60)) || ' hari '
                --|| FLOOR(MOD((LEBIH_KERJA_SEBULAN * KONSTANTA_KONVERSI / 60), 24)) || ' jam '
                --|| MOD(LEBIH_KERJA_SEBULAN * KONSTANTA_KONVERSI, 60) || ' menit' AS LEBIH_KERJA_TEXT
                --,FLOOR(AKUMULASI_LEBIH_KERJA * KONSTANTA_KONVERSI / (24 * 60)) || ' hari '
                --|| FLOOR(MOD((AKUMULASI_LEBIH_KERJA * KONSTANTA_KONVERSI / 60), 24)) || ' jam '
                --|| MOD(AKUMULASI_LEBIH_KERJA * KONSTANTA_KONVERSI, 60) || ' menit' AS AKUMULASI_LEBIH_KERJA_TEXT

                ,CASE 
                    WHEN LEBIH_KERJA_SEBULAN >= ({$jamKerjaPerHari} * 60) THEN 
                        FLOOR(LEBIH_KERJA_SEBULAN/({$jamKerjaPerHari} * 60)) || ' hari ' || MOD(LEBIH_KERJA_SEBULAN, ({$jamKerjaPerHari} * 60)) || ' menit'
                    ELSE 
                        LEBIH_KERJA_SEBULAN || ' menit'
                END AS LEBIH_KERJA_TEXT
                ,CASE 
                    WHEN AKUMULASI_LEBIH_KERJA >= ({$jamKerjaPerHari} * 60) THEN 
                        FLOOR(AKUMULASI_LEBIH_KERJA/({$jamKerjaPerHari} * 60)) || ' hari ' || MOD(AKUMULASI_LEBIH_KERJA, ({$jamKerjaPerHari} * 60)) || ' menit'
                    ELSE 
                        AKUMULASI_LEBIH_KERJA || ' menit'
                END AS AKUMULASI_LEBIH_KERJA_TEXT
            FROM (
                SELECT  
                    CASE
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
                    ,MP.MPG_KODE
                    ,MP.MPG_NIP
                    ,RSP.RJPG_NAMA AS STATUS_PEGAWAI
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
                                        AND (RSA.RSA_JENIS = '1' OR (DTPK.REF_STATUS_ABSEN_RSA_KODE IN (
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
                                    		--WHEN REF_JNS_LIBUR_RJHL_KODE = '01' AND RSK_STATUS_LIBUR_NAS = '0' THEN 1
                                    		--WHEN REF_JNS_LIBUR_RJHL_KODE = '02' AND RSK_STATUS_CUTI_BERSAMA = '0' THEN 1
                                    		--ELSE 0
                                    	--END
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
                    ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE IN ('01', '31') THEN 1 ELSE 0 END) AS HADIR_KERJA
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
                    /* ,SUM(DTPK_JML_LEMBUR) * 24 AS JUMLAH_LEMBUR */
                    ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE = '10' THEN 1 ELSE 0 END) AS SAKIT_DG_SURAT_DOKTER
                    ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE = '09' THEN 1 ELSE 0 END) AS IJIN_RESMI
                    ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE = '06' THEN 1 ELSE 0 END) AS ALPA
                    ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE IN (
                        SELECT RSA_KODE FROM REF_STATUS_ABSEN
                        WHERE RSA_IS_CUTI = '1'
                                    AND RSA_ISAKTIF = '1'
                                    AND RSA.RSA_KODE NOT IN ('$rsaCutiSakitCovid')
                    ) AND MSHARI_TIPE_SHIFT = '1' THEN 1 ELSE 0 END) AS CUTI_RESMI
                    ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE = '$rsaCutiSakitCovid' THEN 1 ELSE 0 END) AS CUTI_SAKIT_COVID
                    ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE IN ('02', '13', '15', '17') THEN 1 ELSE 0 END) AS TUGAS_RESMI
                    ,SUM(CASE WHEN DTPK.REF_STATUS_ABSEN_RSA_KODE NOT IN ('01', '02', '06', '07', '09', '10', '15', '17', '19', '31') 
                        AND DTPK.REF_STATUS_ABSEN_RSA_KODE NOT IN (
                                        SELECT RSA_KODE FROM REF_STATUS_ABSEN
                                        WHERE RSA_IS_CUTI = '1'
                                                AND RSA_ISAKTIF = '1'
                        ) AND RSA.RSA_JENIS = '1' THEN 1 ELSE 0 END) AS LAIN
                    ,SUM(CASE 
                        WHEN RSA.RSA_KODE IN ('22', '28')
                            THEN 1
                        ELSE 0
                        END) AS ON_CALL
                    ,SUM(CASE 
                        WHEN RSA.RSA_KODE IN ('22', '28')
                            THEN FLOOR((DTPK_JAM_KELUAR-DTPK_JAM_MASUK)*24*60)
                        ELSE 0
                        END) AS TIME_ON_CALL
                    ,SUM(CASE WHEN NVL((DTPK_JAM_AKHIR_TERLAMBAT - DTPK_JAM_MULAI_TERLAMBAT)*24*60, 0) < 1 THEN 0 ELSE 1 END) AS JML_TERLAMBAT
                    ,SUM(CASE WHEN DTPK_JML_PC IS NULL OR DTPK_JML_PC = 0 THEN 0 ELSE 1 END) AS JML_PULANG_CEPAT
                    --,SUM(CASE WHEN RSA.RSA_JENIS = '1' THEN (DTPK_JAM_KELUAR - DTPK_JAM_MASUK) * 24 ELSE 0 END ) AS JAM_EFEKTIF
                    ,ROUND(SUM(
                    (CASE WHEN RSA.RSA_JENIS = '1' AND DTPK.DTPK_JAM_MASUK IS NOT NULL
                        THEN 
                            CASE WHEN (UPPER(RSA.RSA_SINGKATAN) = 'OC') THEN DTPK_JAM_KELUAR - DTPK_JAM_MASUK
                            ELSE
                                ABS((CASE 
                                    /* JIKA JAM PRESENSI KELUAR < JADWAL KELUAR (PULANG CEPAT) */
                                    WHEN TO_CHAR(DTPK.DTPK_JAM_KELUAR, 'YYYYMMDDHH24MI') < TO_CHAR(DTPK.DTPK_TANGGAL, 'YYYYMMDD') || TO_CHAR(NVL(MSH.MSHARI_JAM_SELESAI, SYSDATE), 'HH24MI')
                                    THEN DTPK_JAM_KELUAR
                                    /* TIDAK PULANG CEPAT AMBIL JAM KELUAR SHIFT */
                                    ELSE TO_DATE(TO_CHAR(CASE WHEN RS.RSK_STATUS_WAKTU = '3' THEN DTPK.DTPK_TANGGAL + 1 ELSE DTPK.DTPK_TANGGAL END, 'YYYYMMDD') || TO_CHAR(MSH.MSHARI_JAM_SELESAI, 'HH24MI'), 'YYYYMMDDHH24MI')
                                    --ELSE TO_DATE(TO_CHAR(DTPK_JAM_KELUAR, 'YYYYMMDDHH24:MI:SS'), 'YYYYMMDDHH24:MI:SS')
                                END)
                                - 
                                (CASE
                                    /* JIKA JAM PRESENSI MASUK > JADWAL MASUK (TERLAMBAT) */
                                    WHEN TO_CHAR(DTPK_JAM_MASUK, 'YYYYMMDDHH24MI') > TO_CHAR(DTPK.DTPK_TANGGAL, 'YYYYMMDD') || TO_CHAR(NVL(MSH.MSHARI_JAM_MULAI, SYSDATE), 'HH24MI')
                                    THEN DTPK_JAM_MASUK
                                    /* TIDAK TERLAMBAT AMBIL JAM MASUK SHIFT */
                                    ELSE TO_DATE(TO_CHAR(DTPK.DTPK_TANGGAL, 'YYYYMMDD') || TO_CHAR(NVL(MSH.MSHARI_JAM_MULAI, SYSDATE), 'HH24MI'), 'YYYYMMDDHH24MI')
                                END))
                                -
                                /* JAM ISTIRAHAT dalam menit dikonversi ke -> hari */
                                (NVL(
                                    CASE 
                                        /* HARI JUMAT */
                                        WHEN RH.RHARI_KODE_DB = '6' 
                                            THEN RSK_JML_JAM_ISTIRAHAT_JUMAT
                                        /* SELAIN JUMAT */
                                        ELSE RSK_JML_JAM_ISTIRAHAT
                                    END, 0)/60/24
                                )
                            END
                        ELSE 0
                    END) * 24), 2) AS JAM_EFEKTIF
                    ,(
                        CASE WHEN TPK_IS_VERIF = '1'
                            THEN 'TELAH DIVERIFIKASI'
                            ELSE 'BELUM DIVERIFIKASI'
                        END
                    ) TPK_IS_VERIF
                    ,MU.MSU_NAMA AS SATKER
                    ,ROUND(SUM(NVL(
                    (
                        CASE WHEN RSA.RSA_JENIS = '1' THEN
                            (DTPK_JAM_AKHIR_TERLAMBAT - DTPK_JAM_MULAI_TERLAMBAT)*24*60
                        ELSE 0
                        END 
                    )
                    ,0)), 2) AS JML_WAKTU_TERLAMBAT
                    ,ROUND(SUM(NVL(
                        (
                            CASE WHEN RSA.RSA_JENIS = '1' THEN  
                                (DTPK_JAM_AKHIR_PC - DTPK_JAM_MULAI_PC)*24*60
                            ELSE 0
                            END 
                        ) ,0)), 2) AS JML_WAKTU_PULANG_CEPAT
                    ,CASE WHEN RSP.RSPG_IS_OUTSOURCHING = '1' THEN ' (OUTSOURCING)' ELSE '' END RSPG_IS_OUTSOURCHING_TEXT
                    ,{$jamKerjaPerHari} AS JAM_KERJA_PER_HARI
                    ,(24/{$jamKerjaPerHari}) AS KONSTANTA_KONVERSI
                    ,SUM(DTPK.DTPK_JML_LEMBUR) AS LEBIH_KERJA_SEBULAN
                    ,(
                        SELECT SUM(SUB_DTPK.DTPK_JML_LEMBUR) AS JML_JAM_LEBIH_KERJA
                        FROM DET_TRANS_PERSONAL_KEHADIRAN SUB_DTPK
                        WHERE SUB_DTPK.MST_PEGAWAI_MPG_KODE = DTPK.MST_PEGAWAI_MPG_KODE
                            AND TO_CHAR(SUB_DTPK.DTPK_TANGGAL, 'YYYYMM') BETWEEN '{$tahun}01' AND '{$tahun}{$bulan}'
                    ) AS AKUMULASI_LEBIH_KERJA
                    ,SUM(DTPK_JML_TERLAMBAT + ABS(DTPK_JML_PC)) AS ALPA_MENIT
                    ,(
                        SELECT SUM(SUB_DTPK.DTPK_JML_TERLAMBAT + ABS(SUB_DTPK.DTPK_JML_PC)) AS ALPA_MENIT
                        FROM DET_TRANS_PERSONAL_KEHADIRAN SUB_DTPK
                        WHERE SUB_DTPK.MST_PEGAWAI_MPG_KODE = DTPK.MST_PEGAWAI_MPG_KODE
                            AND TO_CHAR(SUB_DTPK.DTPK_TANGGAL, 'YYYYMM') BETWEEN '{$tahun}01' AND '{$tahun}{$bulan}'
                    ) AS AKUMULASI_ALPA_MENIT
                FROM (
                    SELECT MAX(TUP.TUP_ID) TUP_ID, TUP.MST_PEGAWAI_MPG_KODE
                    FROM TRANS_UNIT_PEGAWAI TUP
                    $where2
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
                LEFT JOIN REF_SHIFT RS ON RS.RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
                WHERE TO_CHAR(TPK.TPK_BULAN, 'YYYY-MM') = '$tahun-$bulan' /** YYYY-MM **/
                $where
                GROUP BY MP.MPG_NAMA
                    ,MP.MPG_KODE
                    ,RSP.RSPG_NO_URUT_TAMPIL
                    ,MP.MPG_NIP
                    ,MSU_NAMA
                    ,MPG_GELAR_DEPAN
                    ,MPG_GELAR_BELAKANG
                    ,TPK_IS_VERIF
                    ,RSP.RSPG_IS_OUTSOURCHING
                    ,RSP.RSPG_KODE_LAIN
                    ,RSP.RJPG_NAMA
                    --,RSK_STATUS_WAKTU
                    ,DTPK.MST_PEGAWAI_MPG_KODE
                ORDER BY RSP.RSPG_NO_URUT_TAMPIL ASC
                    ,MPG_NAMA ASC
            )
        ");

        return $query;
    }

    function getKaUnitByKodeUnit($msuKode, $tanggal = '') {

        if (is_array($msuKode)) {
            $msuKode = $msuKode[0];
        }

        if(empty($tanggal)) {
            $tanggal = date("d-m-Y");
        }

        $query = $this->db->query("
            SELECT
                TRIM(MP.MPG_GELAR_DEPAN) MPG_GELAR_DEPAN
                ,MP.MPG_GELAR_BELAKANG
                ,MP.MPG_NAMA
                ,MP.MPG_KODE
                ,MP.MPG_NIP
                ,NVL((
                    SELECT LISTAGG((CASE WHEN TJSPEG_IS_PLT = '1' THEN 'Plt. ' WHEN TJSPEG_IS_PLT = '2' THEN 'Plh. ' ELSE '' END || RJJS.RJJABS_NAMA), '; ') WITHIN GROUP (ORDER BY TJSP.TJSPEG_ID DESC) NAMA_JABATAN
                    FROM TRANS_JAB_STRUK_PEG TJSP
                    JOIN REF_JENIS_JAB_STRUKTURAL RJJS ON RJJS.RJJABS_KODE = TJSP.REF_JNS_JB_STR_RJJABS_KODE
                    WHERE TJSP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
                        AND TJSP.TJSPEG_ISAKTIF = '1'
                        --AND '$msuKode' LIKE TJSP.MST_UNIT_MSU_KODE || '%'
                        AND RJJS.RJJABS_KATEGORI_JAB != '5'
                        AND TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TRUNC(TJSPEG_TGL_SKMULAI) AND TRUNC(NVL(TJSPEG_TGL_SKSELESAI, SYSDATE))
                ), (
                    SELECT LISTAGG(CASE WHEN TJFPEG_IS_PLT = '1' THEN 'Plt. ' WHEN TJFPEG_IS_PLT = '2' THEN 'Plh. ' ELSE '' END || RJJF.RJJABF_NAMA, '; ') WITHIN GROUP (ORDER BY TJFP.TJFPEG_ID DESC) NAMA_JABATAN
                    FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
                    JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD		
                    WHERE TJFP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
                        AND TJFP.TJFPEG_ISAKTIF = '1'
                        --AND '$msuKode' LIKE TJFP.MST_UNIT_MSU_KODE || '%'
                        AND RJJF.RJJABF_KATEGORI_JAB IN ('1', '4')
                        AND TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TRUNC(TJFPEG_TGL_SKMULAI) AND TRUNC(NVL(TJFPEG_TGL_SKSELESAI, SYSDATE))
                )) NAMA_JABATAN
            FROM MST_PEGAWAI MP
            JOIN MST_UNIT MU ON MP.MPG_KODE = MU.MST_PEGAWAI_MPG_KODE
            WHERE MU.MSU_KODE = '$msuKode'
            --AND MP.MPG_ISAKTIF = '1'

	");

        $gelarDepan = "";
        $nama = "";
        $gelarBelakang = "";
        $namaKaUnit = "";
        $kodePegawaiKaUnit = "";
        $nipKaUnit = "";
        $jabatanKaUnit = "";
        if ($query->num_rows() > 0) {
            $row = $query->row();
            if (!empty($row->MPG_GELAR_DEPAN)) {
                $gelarDepan = $row->MPG_GELAR_DEPAN . " ";
            }
            if (!empty($row->MPG_GELAR_BELAKANG)) {
                $gelarBelakang = ", " . $row->MPG_GELAR_BELAKANG;
            }
            $nama = $row->MPG_NAMA;

            $namaKaUnit = $gelarDepan . $nama . $gelarBelakang;
            $kodePegawaiKaUnit = $row->MPG_KODE;
            $nipKaUnit = $row->MPG_NIP;
            $jabatanKaUnit = $row->NAMA_JABATAN;
        }

        $retval = array(
            'kodePegawaiKaUnit' => $kodePegawaiKaUnit,
            'namaKaUnit' => $namaKaUnit,
            'nipKaUnit' => $nipKaUnit,
            'jabatanKaUnit' => $jabatanKaUnit,
        );

        return $retval;
    }

    function getDataPegawaiLogin() {
        $userId = $this->session->userdata('userid');
        $query = $this->db->query("
              SELECT
                     TRIM(MP.MPG_GELAR_DEPAN) MPG_GELAR_DEPAN
                     ,MP.MPG_GELAR_BELAKANG
                     ,MP.MPG_NAMA
                     ,MP.MPG_NIP
              FROM
                     MST_PEGAWAI MP
                     JOIN MST_USER MU ON MP.MPG_KODE = MU.MST_PEG_MPG_KODE
              WHERE
                     MU.MU_USERID = '$userId'

            ");

        $gelarDepan = "";
        $nama = "";
        $gelarBelakang = "";
        $namaPelaksanaPresensi = "";
        $nipPelaksanaPresensi = "";
        if ($query->num_rows() > 0) {
            $row = $query->row();
            if (!empty($row->MPG_GELAR_DEPAN)) {
                $gelarDepan = $row->MPG_GELAR_DEPAN . " ";
            }
            if (!empty($row->MPG_GELAR_BELAKANG)) {
                $gelarBelakang = ", " . $row->MPG_GELAR_BELAKANG . ". ";
            }
            $nama = $row->MPG_NAMA;

            $namaPelaksanaPresensi = $gelarDepan . $nama . $gelarBelakang;
            $nipPelaksanaPresensi = $row->MPG_NIP;
        }

        $retval = array(
            'namaPelaksanaPresensi' => $namaPelaksanaPresensi,
            'nipPelaksanaPresensi' => $nipPelaksanaPresensi
        );

        return $retval;
    }

    function getUnitText($msuKode) {

        if (is_array($msuKode)) {
            $msuKode = $msuKode[0];
        }

        $qry = $this->db->query("
                  SELECT MSU_NAMA
                  FROM MST_UNIT
                  WHERE
                     MSU_KODE = '$msuKode'
                     AND MSU_ISAKTIF = '1'
                  ");

        $msuText = '';
        if ($qry->num_rows() > 0) {
            $msuText = $qry->row()->MSU_NAMA;
        }

        return $msuText;
    }

    function getUnitTextLv2($msuKode) {

        if (is_array($msuKode)) {
            $msuKode = $msuKode[0];
        }

        // $qry = $this->db->query("
        //           SELECT MSU_NAMA
        //           FROM MST_UNIT
        //           WHERE
        //              MSU_KODE = (
        //                 SELECT 
        //                     CASE 
        //                         WHEN LENGTH('$msuKode') > 4 THEN 
        //                             MSU_PARENT 
        //                         ELSE MSU_KODE
        //                     END 
        //                 FROM MST_UNIT 
        //                 WHERE MSU_KODE = '$msuKode')
        //              AND MSU_ISAKTIF = '1'
        //           ");

        // update 9 juli 2021: diubah terkait sotk baru
        $qry = $this->db->query("
            SELECT MSU_NAMA
            FROM MST_UNIT MSU
            WHERE
                MSU_ISAKTIF = '1'
                AND MSU.MSU_KODE = ( 
                    SELECT 
                        CASE WHEN SUB_MSU.MSU_JENIS_UNIT IN ('2', '3') 
                            THEN SUB_MSU.MSU_KODE 
                            ELSE (

                                SELECT MIN(GET_PARENT.MSU_KODE)
                                FROM MST_UNIT GET_PARENT
                                WHERE GET_PARENT.MSU_KODE LIKE SUBSTR(SUB_MSU.MSU_PARENT, 1, 4) || '%'
                                    AND GET_PARENT.MSU_JENIS_UNIT IN ('2', '3') 
                            ) 
                        END 
                    FROM MST_UNIT SUB_MSU 
                    WHERE SUB_MSU.MSU_KODE = '$msuKode'
                )
        ");

        $msuText = '';
        if ($qry->num_rows() > 0) {
            $msuText = $qry->row()->MSU_NAMA;
        }

        return $msuText;
    }

    /*
     * accepted arr keys as param:
     * msuKode
     * tanggal
     * bulan
     * tahun
     */

    function dbCekBelumVerifSinkron($arrParams) {
        $msuKode = !empty($arrParams['msuKode']) ? $arrParams['msuKode'] : '';
        $kodePegawai = !empty($arrParams['kodePegawai']) ? $arrParams['kodePegawai'] : '';
        $tglAwal = !empty($arrParams['tglAwal']) ? $arrParams['tglAwal'] : '';
        $tglAkhir = !empty($arrParams['tglAkhir']) ? $arrParams['tglAkhir'] : '';
        $bulan = !empty($arrParams['bulan']) ? $arrParams['bulan'] : '';
        $tahun = !empty($arrParams['tahun']) ? $arrParams['tahun'] : '';


        if (!empty($tglAwal)) {
            $explodeTglAwal = explode("-", $tglAwal);

            $bulan = $explodeTglAwal[1];
            $tahun = $explodeTglAwal[2];
        }

        $addWhere = "";
        if (!empty($kodePegawai)) {
            $addWhere .= "AND MP.MPG_KODE = '$kodePegawai'";
        }

        if (!empty($arrParams['statusPegawai'])) {
			$statusPegawai = $arrParams['statusPegawai'];
			$addWhere .= "  AND MP.REF_STATUS_PEG_RSPG_KODE= '$statusPegawai'";
        }

        $msuKode = $this->msuKodeArrToStr($msuKode);

        $query = $this->db->query("
            SELECT
                SUM(CASE WHEN NVL(TPK_IS_VERIF, 0) = 0 THEN 1
                ELSE 0
                END) BELUM_VERIF
            FROM TRANS_PERSONAL_KEHADIRAN SUB_TPK
            JOIN (
                    SELECT MST_PEGAWAI_MPG_KODE
                            , MST_UNIT_MSU_KODE
                    FROM (
                            SELECT SUB_TUP.MST_PEGAWAI_MPG_KODE
                                , SUB_TUP.MST_UNIT_MSU_KODE
                                , ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_ID DESC) AS RN
                                , TUP_ISAKTIF
                            FROM TRANS_UNIT_PEGAWAI SUB_TUP
                            WHERE 	SUB_TUP.MST_UNIT_MSU_KODE IN ($msuKode)
                                    AND TRUNC(NVL(SUB_TUP.TUP_TGL_SKMULAI, SYSDATE)) <= LAST_DAY(TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY')) AND TRUNC(NVL(SUB_TUP.TUP_TGL_SKAKHIR, SYSDATE)) >= TO_DATE('01-$bulan-$tahun','DD-MM-YYYY')
                                    AND SUB_TUP.TUP_ISAKTIF = '1'
                    ) TBL
                    JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TBL.MST_PEGAWAI_MPG_KODE
                    WHERE 	RN = 1
                            AND MP.MPG_ISAKTIF = '1'
                            $addWhere						
            )TMP_PEG_AKTIF ON SUBSTR(SUB_TPK.TPK_ID, LENGTH('$tahun$bulan')+1) = TMP_PEG_AKTIF.MST_PEGAWAI_MPG_KODE 
                AND SUB_TPK.MST_UNIT_MSU_KODE = TMP_PEG_AKTIF.MST_UNIT_MSU_KODE
            WHERE 	TO_CHAR(SUB_TPK.TPK_BULAN, 'YYYYMM') = '$tahun$bulan'
        ");

        return $query;
    }

    function msuKodeArrToStr($arrIdUnit) {
        // versi 1: belum membaca HIST_UBAH_MST_UNIT
        // if (is_array($msuKode)) {
        //     $countMsuKode = count($msuKode) - 1;
        //     $tmpMsuKode = "";

        //     foreach ($msuKode as $row) {
        //         $tmpMsuKode .= "'" . $row . "'";

        //         if ($countMsuKode > 0) {
        //             $tmpMsuKode .= ",";
        //         }

        //         $countMsuKode--;
        //     }

        //     $msuKode = $tmpMsuKode;
        // } else {
        //     $msuKode = "'" . $msuKode . "'";
        // }

        // return $msuKode;

        // versi 2: membaca HIST_UBAH_MST_UNIT
        if(is_array($arrIdUnit)) {
            $strIdUnitQuoted = "'" . implode("','", $arrIdUnit) . "'";
        } else {
            $strIdUnitQuoted = "'$arrIdUnit'";
        }

        $sqlRiwayatUnit = "
                SELECT DISTINCT KODE_UNIT
                FROM (
                    SELECT SUB_MU.MSU_KODE AS KODE_UNIT
                    FROM MST_UNIT SUB_MU
                    WHERE SUB_MU.MSU_KODE IN ($strIdUnitQuoted)

                    UNION 

                    SELECT HUMU.MST_UNIT_MSU_KODE_BARU AS KODE_UNIT
                    FROM HIST_UBAH_MST_UNIT HUMU
                    START WITH MST_UNIT_MSU_KODE_LAMA IN ($strIdUnitQuoted)
                    CONNECT BY NOCYCLE PRIOR MST_UNIT_MSU_KODE_LAMA = MST_UNIT_MSU_KODE_BARU
                    
                    UNION
                    
                    SELECT HUMU.MST_UNIT_MSU_KODE_LAMA AS KODE_UNIT
                    FROM HIST_UBAH_MST_UNIT HUMU
                    START WITH MST_UNIT_MSU_KODE_BARU IN($strIdUnitQuoted)
                    CONNECT BY NOCYCLE PRIOR MST_UNIT_MSU_KODE_LAMA = MST_UNIT_MSU_KODE_BARU
                )
        ";

        return $sqlRiwayatUnit;
    }

    function dbGetRefStatusPegawai($params = array()) {
        if(isset($params['isOutsource']) && $params['isOutsource'] == '1') {
            $this->db->where("RSP.RSPG_IS_OUTSOURCHING", "1");

            $userId = $this->session->userdata('userid');

            // cek user login is OS?
            $this->db->join("
            (
                SELECT *
                FROM SET_USER_PRESENSI_OUTSOURCE SUPO
                JOIN REF_STATUS_PEGAWAI SUB_RSP ON SUB_RSP.RJPG_KODE = SUPO.REF_STATUS_PEG_RSPG_KODE
                WHERE SUPO.SUPO_IS_AKTIF = '1'
                    AND SUPO.MST_USER_MU_ID = '{$userId}'
            ) RSP_USER
            ", "RSP_USER.RJPG_KODE = RSP.RJPG_KODE", "left");

            $this->db->where("
            RSP.RJPG_KODE IN (
                CASE WHEN (
                    SELECT COUNT(SUPO.REF_STATUS_PEG_RSPG_KODE) CT
                    FROM SET_USER_PRESENSI_OUTSOURCE SUPO
                    WHERE SUPO.SUPO_IS_AKTIF = '1'
                        AND SUPO.MST_USER_MU_ID = '{$userId}'
                ) > 0 THEN (
                    RSP_USER.RJPG_KODE
                ) ELSE (
                    RSP.RJPG_KODE
                ) END
            )
            ");
        }

        $this->db->select("RSP.*");
        $this->db->where("RSP.RJPG_ISAKTIF", "1");
        $this->db->order_by("RSP.RJPG_NAMA");
        $query = $this->db->get("REF_STATUS_PEGAWAI RSP");

        return $query;
    }

    function getLabelTtdUnit($params = array()) {
        $kodeSatker = $params['kodeSatker'];
        $data = array();

        if (is_array($kodeSatker)) {
            $kodeSatker = $kodeSatker[0];
        }

        // update 9 juli 2021: diubah terkait sotk baru
        $query = $this->db->query("
            SELECT 
                MSU.MSU_KODE AS KODE_SATKER
                ,MSU.MSU_NAMA AS NAMA_SATKER
                ,NVL(RJJS.RJJABS_NAMA, RJJF.RJJABF_NAMA) AS JABATAN_SATKER
            FROM MST_UNIT MSU
            LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJJS ON RJJS.RJJABS_KODE = MSU.REF_JNS_JB_STR_RJJABS_KODE
            LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = MSU.REF_JN_JB_FNG_RJJABF_KODE            
            WHERE
                MSU_ISAKTIF = '1'
                AND MSU.MSU_KODE = ( 
                    SELECT 
                        CASE WHEN SUB_MSU.MSU_JENIS_UNIT IN ('2', '3') 
                            THEN SUB_MSU.MSU_KODE 
                            ELSE (

                                SELECT MIN(GET_PARENT.MSU_KODE)
                                FROM MST_UNIT GET_PARENT
                                WHERE GET_PARENT.MSU_KODE LIKE SUBSTR(SUB_MSU.MSU_PARENT, 1, 4) || '%'
                                    AND GET_PARENT.MSU_JENIS_UNIT IN ('2', '3') 
                            )
                        END 
                    FROM MST_UNIT SUB_MSU 
                    WHERE SUB_MSU.MSU_KODE = '$kodeSatker'
                )
        ");

        if ($query->num_rows() > 0) {
            $data = $query->row_array();
        }

        return $data;
    }    

}

/*
 * End of file laporan_ringkas_kehadiran_model.php
 * Location: /application/modules/sdm/models/mst_pegawai_model.php
 */