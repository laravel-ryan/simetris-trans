<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class laporan_daftar_hadir_lembur_model extends MY_Model {

    public function __construct() {
        parent::__construct();

        $this->db = $this->load->database('sdm', true);
        $this->load->model(array('laporan_ringkas_kehadiran_model'));
    }

    function getDataLaporan($params = array()) {

        $kodeUnit = $params['kodeUnit'];
        $tanggalAwal = $params['tanggalAwal'];
        $tanggalAkhir = $params['tanggalAkhir'];
        $kodePegawai = $params['kodePegawai'];        
        $addWhere = '';
        if (!empty($kodePegawai)) {
            if (is_array($kodePegawai)) {
                $i = 0;
                $countKodePegawai = count($kodePegawai);
                $strKodePegawai = '';
                while ($i < $countKodePegawai) {
                    $val = $kodePegawai[$i];
                    $strKodePegawai .= "'$val'";

                    if ($i < $countKodePegawai - 1) {
                        $strKodePegawai .= ',';
                    }
                    $i++;
                }
                $addWhere .= " AND C.MPG_KODE IN ($strKodePegawai) ";
            } else {
                $addWhere .= " AND C.MPG_KODE = '$kodePegawai' ";
            }
        }


        if (!empty($params['arrDtpkId'])) {
            $arrDtpkId = $params['arrDtpkId'];

            $i = 0;
            $countArrDtpkId = count($arrDtpkId);
            $strDtpkId = '';
            while ($i < $countArrDtpkId) {
                $val = $arrDtpkId[$i];
                $strDtpkId .= "'$val'";

                if ($i < $countArrDtpkId - 1) {
                    $strDtpkId .= ',';
                }
                $i++;
            }
            $addWhere .= "AND A.DTPK_ID IN ( $strDtpkId )";
        }

        $kodeUnit = $this->laporan_ringkas_kehadiran_model->msuKodeArrToStr($kodeUnit);
        $tanggalAwalRev = dateReverse($tanggalAwal);
        $tanggalAkhirRev = dateReverse($tanggalAkhir);
        $query = $this->db->query("
            SELECT
                A.DTPK_ID,
                A.TR_PERSNL_KEHDR_TPK_ID,
                A.MST_PEGAWAI_MPG_KODE,
                C.MPG_NIP,
                CASE
                    WHEN TRIM(C.MPG_GELAR_DEPAN) IS NOT NULL THEN
                        TRIM(C.MPG_GELAR_DEPAN) || ' '
                    ELSE
                        NULL
                END AS MPG_GELAR_DEPAN,
                CASE
                    WHEN TRIM(C.MPG_GELAR_BELAKANG) IS NOT NULL THEN
                        ', '|| TRIM(C.MPG_GELAR_BELAKANG)
                    ELSE
                        NULL
                END AS MPG_GELAR_BELAKANG,
                C.MPG_NAMA,
                TO_CHAR(TO_DATE(A.DTPK_TANGGAL), 'DAY'
                ,'nls_date_language = INDONESIAN') AS HARITEXT,
                NVL(TO_CHAR((A.DTPK_JAM_MULAI_LEMBUR+NVL(DTPK_JML_TERLAMBAT/60/24, 0)), 'HH24:MI'), '00:00') AS DTPK_JAM_MULAI_LEMBUR,
                NVL(TO_CHAR(A.DTPK_JAM_AKHIR_LEMBUR, 'HH24:MI'), '00:00') AS DTPK_JAM_AKHIR_LEMBUR,
                MU.MSU_NAMA
                ,(
                CASE WHEN TPK_IS_VERIF = '1'
                      THEN 'TELAH DIVERIFIKASI'
                      ELSE
                             'BELUM DIVERIFIKASI'
                END

                ) TPK_IS_VERIF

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
                ,TO_CHAR(A.DTPK_TANGGAL, 'DD-MM-YYYY') AS TANGGAL

            FROM DET_TRANS_PERSONAL_KEHADIRAN A
            LEFT JOIN TRANS_PERSONAL_KEHADIRAN B ON A.TR_PERSNL_KEHDR_TPK_ID = B.TPK_ID
            LEFT JOIN MST_PEGAWAI C ON A.MST_PEGAWAI_MPG_KODE = C.MPG_KODE
            LEFT JOIN REF_HARI RH ON TO_CHAR(A.DTPK_TANGGAL, 'D') = RH.RHARI_KODE_DB
            LEFT JOIN MST_SHIFT_HARI MSH ON A.REF_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE AND MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
			LEFT JOIN (
				SELECT MAX(TUP.TUP_ID) TUP_ID, TUP.MST_PEGAWAI_MPG_KODE
				FROM TRANS_UNIT_PEGAWAI TUP
				WHERE TUP.MST_UNIT_MSU_KODE IN ($kodeUnit)
						AND (TO_DATE('$tanggalAwal', 'DD-MM-YYYY') <=  TRUNC(NVL(TUP.TUP_TGL_SKAKHIR, SYSDATE)) AND TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') >= TRUNC(NVL(TUP.TUP_TGL_SKMULAI, SYSDATE)))
				GROUP BY TUP.MST_PEGAWAI_MPG_KODE
			) MAX_TUP ON MAX_TUP.MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE
			JOIN TRANS_UNIT_PEGAWAI TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID			
            LEFT JOIN MST_UNIT MU ON TUP.MST_UNIT_MSU_KODE = MU.MSU_KODE
            WHERE
                TO_CHAR(A.DTPK_TANGGAL, 'YYYY-MM-DD') BETWEEN '$tanggalAwalRev' AND '$tanggalAkhirRev'
                /*AND MSH.MSHARI_TIPE_SHIFT = 0 */
                AND (TO_CHAR(DTPK_JAM_MULAI_LEMBUR, 'HH24:MI:SS') <> '00:00:00')
                AND NVL(TO_CHAR((A.DTPK_JAM_MULAI_LEMBUR+(DTPK_JML_TERLAMBAT/60/24)), 'YYYYMMDDHH24MI'), '0000') < NVL(TO_CHAR(A.DTPK_JAM_AKHIR_LEMBUR, 'YYYYMMDDHH24MI'), '0000')
                $addWhere
            ORDER BY C.MPG_NAMA, A.DTPK_TANGGAL ASC
            ");

        return $query;
    }

}

/*
 * End of file laporan_daftar_hadir_lembur_model.php
 * Location: /application/modules/sdm/models/mst_pegawai_model.php
 */