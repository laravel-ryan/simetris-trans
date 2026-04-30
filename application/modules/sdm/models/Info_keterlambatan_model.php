<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class info_keterlambatan_model extends MY_Model {

    public function __construct() {
        parent::__construct();

        $this->db = $this->load->database('sdm', true);
    }

    function getDaftarTerlambat($msuKode, $tanggal) {
        $query = $this->db->query("
                        SELECT TBL_RES.*
                            , NVL(DATANG,SYSDATE) - MULAI URUT
                            , TO_CHAR(MULAI, 'HH24:MI') SHIFT_MULAI
                            , TO_CHAR(DATANG, 'HH24:MI') WAKTU_DATANG
                        FROM (
                                SELECT X.*
                                        ,FLOOR((X.DATANG - X.MULAI) * 24 * 60) TERLAMBAT
                                        ,CASE
                                            WHEN ((X.DATANG - X.MULAI) * 24 ) >= 1
                                                THEN
                                                CASE
                                                    WHEN LENGTH(FLOOR((X.DATANG - X.MULAI) * 24)) = 1
                                                        THEN '0'|| (FLOOR((X.DATANG - X.MULAI) * 24))
                                                        ELSE TO_CHAR((FLOOR((X.DATANG - X.MULAI) * 24)), '99')
                                                END
                                                || ':' ||
                                                CASE
                                                        WHEN LENGTH(FLOOR(MOD((X.DATANG - X.MULAI) * 24 * 60, 60))) = 1
                                                            THEN TRIM(TO_CHAR(FLOOR(MOD((X.DATANG - X.MULAI) * 24 * 60, 60)), '09'))
                                                        ELSE
                                                            TRIM(TO_CHAR(FLOOR(MOD((X.DATANG - X.MULAI) * 24 * 60, 60)), '99'))
                                                END
                                            WHEN ((X.DATANG - X.MULAI) * 24 ) > 0 AND ((X.DATANG - X.MULAI) * 24 ) < 1
                                                THEN
                                                    '00:' ||
                                                    CASE
                                                        WHEN LENGTH(FLOOR(MOD((X.DATANG - X.MULAI) * 24 * 60, 60))) = 1
                                                            THEN TRIM(TO_CHAR(FLOOR(MOD((X.DATANG - X.MULAI) * 24 * 60, 60)), '09'))
                                                        ELSE
                                                            TRIM(TO_CHAR(FLOOR(MOD((X.DATANG - X.MULAI) * 24 * 60, 60)), '99'))
                                                    END

                                            ELSE NULL
                                         END TERLAMBAT_CHAR
                                        ,'' AS KETERANGAN
                                FROM (
                                        SELECT DISTINCT B.MPG_NIP
                                                ,B.MPG_NAMA
                                                ,C.TR_DATE AS DATANG
                                                ,(
                                                        SELECT MIN(TO_DATE(TO_CHAR(C.TR_DATE, 'MM/DD/YYYY ') || TO_CHAR(MSHARI_JAM_MULAI, 'HH24:MI:SS'), 'MM/DD/YYYY HH24:MI:SS'))
                                                        FROM MST_SHIFT_HARI
                                                        INNER JOIN REF_HARI ON REF_HARI.RHARI_KODE = MST_SHIFT_HARI.REF_HARI_RHARI_KODE
                                                        WHERE REF_SHIFT_RSK_KODE = NVL((
                                                                                SELECT DISTINCT REF_SHIFT_RSK_KODE
                                                                                FROM TRANS_UBAH_SHIFT
                                                                                WHERE (TO_CHAR(C.TR_DATE, 'YYYY-MM-DD') BETWEEN TO_CHAR(TUSHIFT_TGL_AWAL, 'YYYY-MM-DD') AND TO_CHAR(TUSHIFT_TGL_AKHIR, 'YYYY-MM-DD'))
                                                                                        AND MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
                                                                                ), (
                                                                                SELECT DISTINCT TRANS_SHIFT_RSK_KODE
                                                                                FROM TRANS_SHIFT_PEGAWAI
                                                                                WHERE (TO_CHAR(C.TR_DATE, 'YYYY-MM-DD') BETWEEN TO_CHAR(TSP_TGL_AWAL, 'YYYY-MM-DD') AND TO_CHAR(TSP_TGL_AKHIR, 'YYYY-MM-DD'))
                                                                                        AND MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
                                                                                ))
                                                                AND RHARI_KODE_DB = TO_CHAR(C.TR_DATE, 'D')
                                                        ) AS MULAI
                                                ,(
                                                        SELECT MIN(TO_DATE(TO_CHAR(C.TR_DATE, 'MM/DD/YYYY ') || TO_CHAR(MSHARI_JAM_SELESAI, 'HH24:MI:SS'), 'MM/DD/YYYY HH24:MI:SS'))
                                                        FROM MST_SHIFT_HARI
                                                        INNER JOIN REF_HARI ON REF_HARI.RHARI_KODE = MST_SHIFT_HARI.REF_HARI_RHARI_KODE
                                                        WHERE REF_SHIFT_RSK_KODE = NVL((
                                                                                SELECT DISTINCT REF_SHIFT_RSK_KODE
                                                                                FROM TRANS_UBAH_SHIFT
                                                                                WHERE (TO_CHAR(C.TR_DATE, 'YYYY-MM-DD') BETWEEN TO_CHAR(TUSHIFT_TGL_AWAL, 'YYYY-MM-DD') AND TO_CHAR(TUSHIFT_TGL_AKHIR, 'YYYY-MM-DD'))
                                                                                        AND MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
                                                                                ), (
                                                                                SELECT DISTINCT TRANS_SHIFT_RSK_KODE
                                                                                FROM TRANS_SHIFT_PEGAWAI
                                                                                WHERE (TO_CHAR(C.TR_DATE, 'YYYY-MM-DD') BETWEEN TO_CHAR(TSP_TGL_AWAL, 'YYYY-MM-DD') AND TO_CHAR(TSP_TGL_AKHIR, 'YYYY-MM-DD'))
                                                                                        AND MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
                                                                                ))
                                                                AND RHARI_KODE_DB = TO_CHAR(C.TR_DATE, 'D')
                                                        ) AS SELESAI
                                        FROM TRANS_UNIT_PEGAWAI A
                                        INNER JOIN MST_PEGAWAI B ON A.MST_PEGAWAI_MPG_KODE = B.MPG_KODE
                                        LEFT JOIN HABSEN C ON B.MPG_HANDKEY = CASE WHEN LENGTH(C.EMPL_CODE) > 4 THEN C.EMPL_CODE ELSE LPAD(C.EMPL_CODE, 4, '0') END
                                                AND C.ACC_CODE = '1'
                                        WHERE A.MST_UNIT_MSU_KODE LIKE '$msuKode%'
                                                AND A.TUP_ISAKTIF = '1'
                                                AND B.MPG_ISAKTIF = '1'
                                                AND TRUNC(C.TR_DATE) = TO_DATE('$tanggal', 'DD-MM-YYYY')
                                ) X

                                --- BELUM ABSEN
                                UNION
                                (
                                SELECT
                                    TBL_BELUM_ABSEN.MPG_NIP,
                                    TBL_BELUM_ABSEN.MPG_NAMA,
                                    TBL_BELUM_ABSEN.DATANG,
                                    TBL_BELUM_ABSEN.MULAI,
                                    TBL_BELUM_ABSEN.SELESAI,
                                    TBL_BELUM_ABSEN.TERLAMBAT,
                                    NULL TERLAMBAT_CHAR,
                                    UPPER (
                                        CASE
                                            WHEN TBL_BELUM_ABSEN.KETERANGAN IS NULL
                                                THEN 'BELUM ABSEN'
                                            ELSE
                                                TBL_BELUM_ABSEN.KETERANGAN
                                        END
                                    ) AS KETERANGAN
                                FROM (
                                SELECT DISTINCT B.MPG_KODE, B.MPG_NIP -- THIS
                                        ,B.MPG_NAMA
                                        ,NULL AS DATANG
                                        ,(
                                          SELECT MIN(TO_DATE('$tanggal' || TO_CHAR(MSHARI_JAM_MULAI, 'HH24:MI:SS'), 'DD-MM-YYYYHH24:MI:SS'))
                                          FROM MST_SHIFT_HARI
                                          INNER JOIN REF_HARI ON REF_HARI.RHARI_KODE = MST_SHIFT_HARI.REF_HARI_RHARI_KODE
                                          WHERE REF_SHIFT_RSK_KODE = NVL((
                                                                  SELECT DISTINCT REF_SHIFT_RSK_KODE
                                                                  FROM TRANS_UBAH_SHIFT
                                                                  WHERE (TO_DATE('$tanggal 23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TUSHIFT_TGL_AWAL AND TUSHIFT_TGL_AKHIR+1)
                                                                          AND MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
                                                                  ), (
                                                                  SELECT DISTINCT TRANS_SHIFT_RSK_KODE
                                                                  FROM TRANS_SHIFT_PEGAWAI
                                                                  WHERE (TO_DATE('$tanggal 23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TSP_TGL_AWAL AND TSP_TGL_AKHIR+1)
                                                                          AND MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
                                                                  ))
                                                  AND RHARI_KODE_DB = TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY'), 'D')
                                          ) AS MULAI
                                          ,(
                                            SELECT MIN(TO_DATE('$tanggal' || TO_CHAR(MSHARI_JAM_SELESAI, 'HH24:MI:SS'), 'DD-MM-YYYYHH24:MI:SS'))
                                            FROM MST_SHIFT_HARI
                                            INNER JOIN REF_HARI ON REF_HARI.RHARI_KODE = MST_SHIFT_HARI.REF_HARI_RHARI_KODE
                                            WHERE REF_SHIFT_RSK_KODE = NVL((
                                                                    SELECT DISTINCT REF_SHIFT_RSK_KODE
                                                                    FROM TRANS_UBAH_SHIFT
                                                                    WHERE (TO_DATE('$tanggal 23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TUSHIFT_TGL_AWAL AND TUSHIFT_TGL_AKHIR+1)
                                                                            AND MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
                                                                    ), (
                                                                    SELECT DISTINCT TRANS_SHIFT_RSK_KODE
                                                                    FROM TRANS_SHIFT_PEGAWAI
                                                                    WHERE (TO_DATE('$tanggal 23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TSP_TGL_AWAL AND TSP_TGL_AKHIR+1)
                                                                            AND MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
                                                                    ))
                                                    AND RHARI_KODE_DB = TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY'), 'D')
                                            ) AS SELESAI
                                        ,NULL AS TERLAMBAT
                                        ,(
                                          SELECT DISTINCT MSHARI_TIPE_SHIFT
                                          FROM MST_SHIFT_HARI
                                          INNER JOIN REF_HARI ON REF_HARI.RHARI_KODE = MST_SHIFT_HARI.REF_HARI_RHARI_KODE
                                          WHERE REF_SHIFT_RSK_KODE = NVL((
                                                                  SELECT DISTINCT REF_SHIFT_RSK_KODE
                                                                  FROM TRANS_UBAH_SHIFT
                                                                  WHERE (TO_DATE('$tanggal 23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TUSHIFT_TGL_AWAL AND TUSHIFT_TGL_AKHIR+1)
                                                                          AND MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
                                                                  ), (
                                                                  SELECT DISTINCT TRANS_SHIFT_RSK_KODE
                                                                  FROM TRANS_SHIFT_PEGAWAI
                                                                  WHERE (TO_DATE('$tanggal 23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TSP_TGL_AWAL AND TSP_TGL_AKHIR+1)
                                                                          AND MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
                                                                  ))
                                                  AND RHARI_KODE_DB = TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY'), 'D')
                                          ) AS TIPE_SHIFT
                                          ,(
                                            SELECT
                                                  RSA_NAMA
                                            FROM TRANS_ABSENSI_PEGAWAI
                                            INNER JOIN REF_STATUS_ABSEN ON REF_STATUS_ABSEN_RSA_KODE = RSA_KODE
                                            WHERE MST_PEGAWAI_MPG_KODE = B.MPG_KODE
                                            AND TO_DATE('$tanggal 23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TABPEG_TGL_AWAL AND TABPEG_TGL_AKHIR+1

                                          ) AS KETERANGAN
                                FROM TRANS_UNIT_PEGAWAI A
                                INNER JOIN MST_PEGAWAI B ON A.MST_PEGAWAI_MPG_KODE = B.MPG_KODE
                                WHERE A.TUP_ISAKTIF = '1'
                                        AND B.MPG_ISAKTIF = '1'
                                        AND B.MPG_HANDKEY NOT IN (
                                                SELECT CASE WHEN LENGTH(EMPL_CODE) > 4 THEN EMPL_CODE ELSE LPAD(EMPL_CODE, 4, '0') END
                                                FROM HABSEN
                                                WHERE TRUNC(TR_DATE) = TO_DATE('$tanggal', 'DD-MM-YYYY') AND ACC_CODE = '1'
                                                )
                                        AND A.MST_UNIT_MSU_KODE LIKE '$msuKode%'
                                ) TBL_BELUM_ABSEN
                                WHERE TBL_BELUM_ABSEN.TIPE_SHIFT = '1'

                                ---- PUNYA RECORDS DI TRANS_ABSENSI_PEGAWAI
                                /*AND MPG_KODE NOT IN (
                                        SELECT
                                                DISTINCT B.MPG_KODE
                                                --,B.MPG_NIP
                                                --,B.MPG_NAMA
                                                --,NULL AS DATANG
                                                --,NULL AS MULAI
                                                --,NULL AS SELESAI
                                                --,0 AS TERLAMBAT
                                                --,C.TABPEG_ALASAN AS KETERANGAN
                                        FROM TRANS_UNIT_PEGAWAI A
                                        INNER JOIN MST_PEGAWAI B ON A.MST_PEGAWAI_MPG_KODE = B.MPG_KODE
                                        INNER JOIN TRANS_ABSENSI_PEGAWAI C ON A.MST_PEGAWAI_MPG_KODE = C.MST_PEGAWAI_MPG_KODE
                                        WHERE A.MST_UNIT_MSU_KODE LIKE '$msuKode%'
                                                AND A.TUP_ISAKTIF = '1'
                                                AND B.MPG_ISAKTIF = '1'
                                                AND TO_DATE('$tanggal 23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN C.TABPEG_TGL_AWAL AND C.TABPEG_TGL_AKHIR+1
                                        )
                                **END OF AND MPG_KODE NOT IN*******/
                                ) /**END OF  UNION BELUM ABSEN**/
                              ) TBL_RES
                        WHERE (TERLAMBAT IS NULL OR TERLAMBAT > 0) AND MULAI < SYSDATE
                        ORDER BY URUT DESC
            ");

        return $query;
    }

    function statistikDaftarTerlambat($msuKode, $tanggal) {
        $qry = $this->db->query("
                        SELECT
                            (
                             SELECT COUNT(B.MPG_KODE)
                             FROM TRANS_UNIT_PEGAWAI A
                             INNER JOIN MST_PEGAWAI B ON A.MST_PEGAWAI_MPG_KODE = B.MPG_KODE
                             WHERE A.TUP_ISAKTIF = '1'
                                   AND B.MPG_ISAKTIF = '1'
                                   AND A.MST_UNIT_MSU_KODE LIKE '$msuKode%'
                            ) TOTAL_PEGAWAI
                            , (
                             SELECT COUNT(C.TR_NO)
                             FROM TRANS_UNIT_PEGAWAI A
                             INNER JOIN MST_PEGAWAI B ON A.MST_PEGAWAI_MPG_KODE = B.MPG_KODE
                             LEFT JOIN HABSEN C ON B.MPG_HANDKEY = CASE WHEN LENGTH(C.EMPL_CODE) > 4 THEN C.EMPL_CODE ELSE LPAD(C.EMPL_CODE, 4, '0') END
                                     AND C.ACC_CODE = '1'
                             WHERE A.MST_UNIT_MSU_KODE LIKE '$msuKode%'
                                     AND A.TUP_ISAKTIF = '1'
                                     AND B.MPG_ISAKTIF = '1'
                                     AND TRUNC(C.TR_DATE) = TO_DATE('$tanggal', 'DD-MM-YYYY')
                           ) AS JUMLAH_ABSEN
                           , (
                             SELECT COUNT(B.MPG_KODE)
                             FROM TRANS_UNIT_PEGAWAI A
                             INNER JOIN MST_PEGAWAI B ON A.MST_PEGAWAI_MPG_KODE = B.MPG_KODE
                             WHERE A.TUP_ISAKTIF = '1'
                                     AND B.MPG_ISAKTIF = '1'
                                     AND B.MPG_HANDKEY NOT IN (
                                             SELECT CASE WHEN LENGTH(EMPL_CODE) > 4 THEN EMPL_CODE ELSE LPAD(EMPL_CODE, 4, '0') END
                                             FROM HABSEN
                                             WHERE TRUNC(TR_DATE) = TO_DATE('$tanggal', 'DD-MM-YYYY') AND ACC_CODE = '1'
                                             )
                                     AND B.MPG_KODE NOT IN (
                                             SELECT MST_PEGAWAI_MPG_KODE
                                             FROM TRANS_ABSENSI_PEGAWAI
                                             WHERE MST_PEGAWAI_MPG_KODE = B.MPG_KODE
                                             AND TO_DATE('$tanggal 23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TABPEG_TGL_AWAL AND TABPEG_TGL_AKHIR+1
                                             )
                                     AND '1' = (
                                                SELECT DISTINCT MSHARI_TIPE_SHIFT
                                                FROM MST_SHIFT_HARI
                                                INNER JOIN REF_HARI ON REF_HARI.RHARI_KODE = MST_SHIFT_HARI.REF_HARI_RHARI_KODE
                                                WHERE REF_SHIFT_RSK_KODE = NVL((
                                                                        SELECT DISTINCT REF_SHIFT_RSK_KODE
                                                                        FROM TRANS_UBAH_SHIFT
                                                                        WHERE (TO_DATE('$tanggal 23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TUSHIFT_TGL_AWAL AND TUSHIFT_TGL_AKHIR+1)
                                                                                AND MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
                                                                        ), (
                                                                        SELECT DISTINCT TRANS_SHIFT_RSK_KODE
                                                                        FROM TRANS_SHIFT_PEGAWAI
                                                                        WHERE (TO_DATE('$tanggal 23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TSP_TGL_AWAL AND TSP_TGL_AKHIR+1)
                                                                                AND MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
                                                                        ))
                                                AND RHARI_KODE_DB = TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY'), 'D')
                                                AND MSHARI_TIPE_SHIFT = '1'
                                     )
                                     AND A.MST_UNIT_MSU_KODE LIKE '$msuKode%'
                           ) AS JUMLAH_BELUM_ABSEN
                           , (
                             SELECT COUNT(*) FROM (
                               SELECT (
                                         SELECT DISTINCT MSHARI_TIPE_SHIFT
                                         FROM MST_SHIFT_HARI
                                         INNER JOIN REF_HARI ON REF_HARI.RHARI_KODE = MST_SHIFT_HARI.REF_HARI_RHARI_KODE
                                         WHERE REF_SHIFT_RSK_KODE = NVL((
                                                                 SELECT DISTINCT REF_SHIFT_RSK_KODE
                                                                 FROM TRANS_UBAH_SHIFT
                                                                 WHERE (TO_DATE('$tanggal 23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TUSHIFT_TGL_AWAL AND TUSHIFT_TGL_AKHIR+1)
                                                                         AND MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
                                                                 ), (
                                                                 SELECT DISTINCT TRANS_SHIFT_RSK_KODE
                                                                 FROM TRANS_SHIFT_PEGAWAI
                                                                 WHERE (TO_DATE('$tanggal 23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TSP_TGL_AWAL AND TSP_TGL_AKHIR+1)
                                                                         AND MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
                                                                 ))
                                                 AND RHARI_KODE_DB = TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY'), 'D')
                                         ) AS TIPE_SHIFT
                               FROM TRANS_UNIT_PEGAWAI A
                               INNER JOIN MST_PEGAWAI B ON A.MST_PEGAWAI_MPG_KODE = B.MPG_KODE
                               WHERE A.TUP_ISAKTIF = '1'
                               AND B.MPG_ISAKTIF = '1'
                               AND B.MPG_HANDKEY NOT IN (
                                       SELECT CASE WHEN LENGTH(EMPL_CODE) > 4 THEN EMPL_CODE ELSE LPAD(EMPL_CODE, 4, '0') END
                                       FROM HABSEN
                                       WHERE TRUNC(TR_DATE) = TO_DATE('$tanggal', 'DD-MM-YYYY') AND ACC_CODE = '1'
                                       )
                               AND A.MST_UNIT_MSU_KODE LIKE '$msuKode%'
                               ) TBL_BELUM_ABSEN
                               WHERE TBL_BELUM_ABSEN.TIPE_SHIFT = '0'
                           ) AS JUMLAH_LIBUR
                           ,(
                           SELECT COUNT(*) FROM (
                               SELECT (
                                           SELECT RSA_KODE
                                           FROM TRANS_ABSENSI_PEGAWAI
                                           INNER JOIN REF_STATUS_ABSEN ON REF_STATUS_ABSEN_RSA_KODE = RSA_KODE
                                           WHERE MST_PEGAWAI_MPG_KODE = B.MPG_KODE
                                           AND TO_DATE('$tanggal 23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TABPEG_TGL_AWAL AND TABPEG_TGL_AKHIR+1
                                       ) RSA_KODE
                               FROM TRANS_UNIT_PEGAWAI A
                               INNER JOIN MST_PEGAWAI B ON A.MST_PEGAWAI_MPG_KODE = B.MPG_KODE
                               WHERE A.TUP_ISAKTIF = '1'
                               AND B.MPG_ISAKTIF = '1'
                               AND B.MPG_HANDKEY NOT IN (
                                       SELECT CASE WHEN LENGTH(EMPL_CODE) > 4 THEN EMPL_CODE ELSE LPAD(EMPL_CODE, 4, '0') END
                                       FROM HABSEN
                                       WHERE TRUNC(TR_DATE) = TO_DATE('$tanggal', 'DD-MM-YYYY') AND ACC_CODE = '1'
                                       )
                               AND A.MST_UNIT_MSU_KODE LIKE '$msuKode%'
                               ) WHERE RSA_KODE IS NOT NULL
                           ) JUMLAH_IJIN
                        FROM DUAL
            ");

        return $qry;
    }

}

/*
 * End of file info_keterlambatan_model.php
 * Location: /application/modules/sdm/models/mst_pegawai_model.php
 */