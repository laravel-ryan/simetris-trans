<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class laporan_status_hadir_harian_model extends MY_Model {

    public function __construct() {
        parent::__construct();

        $this->db = $this->load->database('sdm', true);
        $this->load->model('laporan_ringkas_kehadiran_model');
    }

    function getDataLaporan($params) {
        $msuKode = $params['msuKode'];
        $tanggal = $params['tanggal'];
        $onCall = $params['onCall'];

        $addWhere = '';
        if ($onCall) {
            $addWhere = 'AND D.RSA_KODE = \'' . RSA_ON_CALL . '\' ';
        }

        $msuKode = $this->laporan_ringkas_kehadiran_model->msuKodeArrToStr($msuKode);
        $query = $this->db->query("
                        SELECT
                            A.DTPK_ID,
                            A.TR_PERSNL_KEHDR_TPK_ID,
                            A.MST_PEGAWAI_MPG_KODE,
                            C.MPG_NIP,
                            CASE
                                WHEN TRIM(C.MPG_GELAR_DEPAN) IS NOT NULL
                                    THEN TRIM(C.MPG_GELAR_DEPAN) || ' '
                                ELSE
                                    NULL
                            END AS MPG_GELAR_DEPAN,
                            CASE
                                WHEN TRIM(C.MPG_GELAR_BELAKANG) IS NOT NULL
                                    THEN ', ' || TRIM(C.MPG_GELAR_BELAKANG)
                                ELSE
                                    NULL
                            END AS MPG_GELAR_BELAKANG,
                            C.MPG_NAMA,
                            TO_CHAR(TO_DATE(A.DTPK_TANGGAL), 'DAY, DD MONTH YYYY'
                            ,'nls_date_language = INDONESIAN') AS DTPK_TANGGAL,
                            NVL(D.RSA_NAMA, ''-'') AS RSA_NAMA,
                            NVL(TO_CHAR(A.DTPK_JAM_MASUK, 'HH24:MI'), '00:00') AS DTPK_JAM_MASUK,
                            NVL(TO_CHAR(A.DTPK_JAM_KELUAR, 'HH24:MI'), '00:00') AS DTPK_JAM_KELUAR,
                            NVL(TO_CHAR((A.DTPK_JAM_MULAI_LEMBUR+NVL(DTPK_JML_TERLAMBAT/60/24, 0)), 'HH24:MI'), '00:00') AS DTPK_JAM_MULAI_LEMBUR,
                            NVL(TO_CHAR(A.DTPK_JAM_AKHIR_LEMBUR, 'HH24:MI'), '00:00') AS DTPK_JAM_AKHIR_LEMBUR,
                            NVL(TO_CHAR(A.DTPK_JAM_MULAI_TERLAMBAT, 'HH24:MI'), '00:00') AS DTPK_JAM_MULAI_TERLAMBAT,
                            NVL(TO_CHAR(A.DTPK_JAM_AKHIR_TERLAMBAT, 'HH24:MI'), '00:00') AS DTPK_JAM_AKHIR_TERLAMBAT,
                            NVL(TO_CHAR(A.DTPK_JAM_MULAI_PC, 'HH24:MI'), '00:00') AS DTPK_JAM_MULAI_PC,
                            NVL(TO_CHAR(A.DTPK_JAM_AKHIR_PC, 'HH24:MI'), '00:00') AS DTPK_JAM_AKHIR_PC

                            /**BEGIN JUMLAH LEBIH KERJA**/
                            ,(
                                CASE WHEN TO_CHAR(FLOOR((NVL(DTPK_JML_LEMBUR, (A.DTPK_JAM_AKHIR_LEMBUR - A.DTPK_JAM_MULAI_LEMBUR+NVL((DTPK_JML_TERLAMBAT/60/24), 0)) * 24 * 60)-NVL(DTPK_JML_TERLAMBAT, 0)) / 60), '99') > 0
                                    THEN LPAD(TRIM(TO_CHAR(FLOOR((NVL(DTPK_JML_LEMBUR, (A.DTPK_JAM_AKHIR_LEMBUR - A.DTPK_JAM_MULAI_LEMBUR+NVL((DTPK_JML_TERLAMBAT/60/24), 0)) * 24 * 60)-NVL(DTPK_JML_TERLAMBAT, 0)) / 60), '99')), 2, '0')
                                    ELSE '00'
                                END
                                || ':' ||
                                CASE WHEN TO_CHAR(MOD((NVL(DTPK_JML_LEMBUR, (A.DTPK_JAM_AKHIR_LEMBUR - A.DTPK_JAM_MULAI_LEMBUR+NVL((DTPK_JML_TERLAMBAT/60/24), 0)) * 24 * 60)-NVL(DTPK_JML_TERLAMBAT, 0)), 60), '99') > 0
                                    THEN  LPAD(TRIM(TO_CHAR(MOD((NVL(DTPK_JML_LEMBUR, (A.DTPK_JAM_AKHIR_LEMBUR - A.DTPK_JAM_MULAI_LEMBUR+NVL((DTPK_JML_TERLAMBAT/60/24), 0)) * 24 * 60)-NVL(DTPK_JML_TERLAMBAT, 0)), 60), '99')), 2, '0')
                                    ELSE '00'
                                END
                             ) AS JML_LEBIH_KERJA
                            /** END OF JUMLAH LEBIH KERJA**/
                            /**BEGIN JUMLAH TERLAMBAT**/
                            ,(
                                NVL(LPAD(TRIM(TO_CHAR(FLOOR(DTPK_JML_TERLAMBAT / 60), '99')), 2, '0'), '00')
                                || ':' ||
                                NVL(LPAD(TRIM(TO_CHAR(MOD(DTPK_JML_TERLAMBAT, 60), '99')), 2, '0'), '00')
                            ) AS JML_TERLAMBAT
                            /** END OF JUMLAH TERLAMBAT**/
                            /**BEGIN JUMLAH PULANG CEPAT**/
                            ,(
                                NVL(LPAD(TRIM(TO_CHAR(FLOOR(ABS(DTPK_JML_PC) / 60), '99')), 2, '0'), '00')
                                || ':' ||
                                NVL(LPAD(TRIM(TO_CHAR(MOD(ABS(DTPK_JML_PC), 60), '99')), 2, '0'), '00')
                            ) AS JML_PULANG_CEPAT
                            /** END OF JUMLAH PULANG CEPAT**/
                          ,(
                           CASE WHEN TPK_IS_VERIF = '1'
                                  THEN 'TELAH DIVERIFIKASI'
                                  ELSE
                                         'BELUM DIVERIFIKASI'
                           END

                          ) TPK_IS_VERIF
                          ,DTPK_ALASAN AS ALASAN
                        FROM DET_TRANS_PERSONAL_KEHADIRAN A
                        LEFT JOIN TRANS_PERSONAL_KEHADIRAN B ON A.TR_PERSNL_KEHDR_TPK_ID = B.TPK_ID
                        LEFT JOIN MST_PEGAWAI C ON A.MST_PEGAWAI_MPG_KODE = C.MPG_KODE
                        LEFT JOIN REF_STATUS_ABSEN D ON A.REF_STATUS_ABSEN_RSA_KODE = D.RSA_KODE
						LEFT JOIN (
							SELECT MAX(TUP.TUP_ID) TUP_ID, TUP.MST_PEGAWAI_MPG_KODE
							FROM TRANS_UNIT_PEGAWAI TUP
							WHERE TUP.MST_UNIT_MSU_KODE IN ($msuKode)
									AND (TO_DATE('$tanggal', 'DD-MM-YYYY') <=  TRUNC(NVL(TUP.TUP_TGL_SKAKHIR, SYSDATE)) AND LAST_DAY(TO_DATE('$tanggal', 'DD-MM-YYYY')) >= TRUNC(NVL(TUP.TUP_TGL_SKMULAI, SYSDATE)))
							GROUP BY TUP.MST_PEGAWAI_MPG_KODE
						) MAX_TUP ON MAX_TUP.MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
						JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
                        WHERE
                            TO_CHAR(A.DTPK_TANGGAL, 'DD-MM-YYYY') = '$tanggal'
                            AND TO_CHAR(A.DTPK_JAM_MASUK, 'HH24:MI:SS') != '00:00:00'
                            $addWhere
                        ORDER BY C.MPG_NAMA, A.DTPK_TANGGAL ASC
            ");

        return $query;
    }

}

/*
 * End of file laporan_status_hadir_harian_model.php
 * Location: /application/modules/sdm/models/mst_pegawai_model.php
 */