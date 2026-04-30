<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class trans_sinkronisasi_presensi_model extends MY_Model {

    public function __construct() {
        parent::__construct();

        $this->db = $this->load->database('sdm', true);
    }

    public function insertDataAbsen($arrData) {
        $this->db->trans_begin();
        /*		 * ********************************************************************
          'tglAbsen' => $row->TPPEG_TGL,
          'jamAbsen' => $row->TPPEG_JAM,
          'statusAbsenKode' => $row->TPPEG_STATUS,
          'statusAbsenText' => $row->TPPEG_STATUSTEXT,
          'handKey' => $row->TPPEG_HANDKEY,
          'reader' => $row->MESIN,
          'id' => $row->TPPEG_IDHABSEN,
          'kodePegawai' => $row->MPG_KODE,
          'namaPegawai' => str_replace("'", "", $row->MPG_NAMA),
          'isAktif' => $row->TPPEG_ISAKTIF,
         * ******************************************************************** */
        for ($i = 0; $i < count($arrData); $i++) {
            $isRowExist = $this->isRowExist($arrData[$i]['id']);

            // JIKA DATA BELUM ADA DI DALAM TABEL TRANS_PRESENSI_PEGAWAI
            if (!$isRowExist) {
                // JENIS ABSEN 1 "IN" LANGSUNG INSERT KE TABEL TRANS_PRESENSI_PEGAWAI
                $tgl = $arrData[$i]['tglAbsen'];
                $jam = $arrData[$i]['jamAbsen'];

                $pk = getNextId("TRANS_PRESENSI_PEGAWAI", "TPPEG_ID");
                $this->db->set("TPPEG_ID", $pk, FALSE);
                $this->db->set("MST_PEGAWAI_MPG_KODE", $arrData[$i]['kodePegawai']);
                $this->db->set("TPPEG_TGL", "TO_DATE('" . $tgl . " " . $jam . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
                $this->db->set("TPPEG_STATUS", $arrData[$i]['statusAbsenKode']);
                $this->db->set("REF_MSN_PRESENSI_RMPRE_KODE", $arrData[$i]['reader']);
                $this->db->set("TPPEG_LASTUPDATE", "SYSDATE", FALSE);
                $this->db->set("TPPEG_USERUPDATE", $this->session->userdata('userid'));
                $this->db->set("TPPEG_IDHABSEN", $arrData[$i]['id']);
                $this->db->set("TPPEG_HANDKEY", $arrData[$i]['handKey']);
                $this->db->set("TPPEG_ISAKTIF", $arrData[$i]['isAktif']);

                // INSERT KE TABEL TRANS_PRESENSI_PEGAWAI
                $this->db->insert("TRANS_PRESENSI_PEGAWAI");
            } else {
                // END OF isRowExist
                $this->db->set("TPPEG_STATUS", $arrData[$i]['statusAbsenKode']);
                $this->db->set("TPPEG_ISAKTIF", $arrData[$i]['isAktif']);

                $this->db->where("TPPEG_IDHABSEN", $arrData[$i]['id']);
                // INSERT KE TABEL TRANS_PRESENSI_PEGAWAI
                $this->db->update("TRANS_PRESENSI_PEGAWAI");
            }
        } // END OF FOR

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    function isRowExist($idHabsen) {
        $query = $this->db->query("
            SELECT
                TPPEG_IDHABSEN
            FROM
                TRANS_PRESENSI_PEGAWAI
            WHERE
                TPPEG_IDHABSEN = '$idHabsen'
            ");

        if ($query->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    function getDataAbsen($msuKode, $kodePegawai, $tglAwal, $tglAkhir, $showActiveRow = '') {
        if ($showActiveRow == '1') {
            $addWhere = " AND TPPEG_ISAKTIF = '1'";
        } else if ($showActiveRow == '0') {
            $addWhere = " AND TPPEG_ISAKTIF = '0'";
        } else {
            $addWhere = "";
        }


        if (!empty($kodePegawai)) {
            $addWhere .= " AND MPG_KODE = '$kodePegawai'";
        }
        $query = $this->db->query("
                SELECT
                    TPPEG_IDHABSEN,
                    TO_CHAR(TPPEG_TGL, 'DD-MM-YYYY') TPPEG_TGL,
                    TO_CHAR(TPPEG_TGL, 'HH24:MI:SS') TPPEG_JAM,
                    TO_NUMBER(REF_MSN_PRESENSI_RMPRE_KODE) MESIN,
                    TPPEG_HANDKEY,
                    TPPEG_STATUS,
                    CASE
                        WHEN TPPEG_STATUS = '1' THEN 'IN'
                        WHEN TPPEG_STATUS = '2' THEN 'OUT'
                        ELSE
                            'INVALID'
                    END AS TPPEG_STATUSTEXT,
                    MPG_KODE,
                    MPG_NAMA,
                    MSU_KODE,
                    MSU_NAMA,
                    TPPEG_ISAKTIF
                FROM
                    TRANS_PRESENSI_PEGAWAI
                    JOIN MST_PEGAWAI ON TPPEG_HANDKEY = MST_PEGAWAI.MPG_HANDKEY
                    JOIN TRANS_UNIT_PEGAWAI ON MST_PEGAWAI.MPG_KODE = TRANS_UNIT_PEGAWAI.MST_PEGAWAI_MPG_KODE
                    JOIN MST_UNIT ON TRANS_UNIT_PEGAWAI.MST_UNIT_MSU_KODE = MST_UNIT.MSU_KODE
                WHERE
                    TRUNC(TPPEG_TGL) BETWEEN TO_DATE('$tglAwal', 'DD-MM-YYYY') AND TO_DATE('$tglAkhir', 'DD-MM-YYYY')
                    AND MSU_KODE LIKE '$msuKode%'
                    " . $addWhere . "
                ORDER BY MPG_NAMA ASC, TPPEG_TGL ASC
            ");

        return $query;
    }

    function spRunSync($params) {
        $data = $this->ora_call_procedure_cursor('PACK_ABSENSI.GENERATE_DAILY', $params);
        return $data;
    }

    /*
     * DEPRECATED -- REPLACED BY RETURN VALUE FROM PACK_ABSENSI.GENERATE_BATCH
     */

//    function getDetailPersonalKehadiran($msuKode, $kodePegawai, $tglAwal, $tglAkhir) {
//        $query = $this->db->query("
//            SELECT
//                DTPK_ID, TR_PERSNL_KEHDR_TPK_ID, MST_PEGAWAI_MPG_KODE, MPG_NAMA
//                , DTPK_TANGGAL, REF_STATUS_ABSEN_RSA_KODE
//                , TO_CHAR(DTPK_JAM_MASUK, 'HH24:MI:SS') AS DTPK_JAM_MASUK
//                , TO_CHAR(DTPK_JAM_KELUAR, 'HH24:MI:SS') AS DTPK_JAM_KELUAR
//                , TO_CHAR(DTPK_JAM_MULAI_LEMBUR, 'HH24:MI:SS') AS DTPK_JAM_MULAI_LEMBUR
//                , TO_CHAR(DTPK_JAM_AKHIR_LEMBUR, 'HH24:MI:SS') AS DTPK_JAM_AKHIR_LEMBUR
//                , TO_CHAR(DTPK_JAM_MULAI_TERLAMBAT, 'HH24:MI:SS') AS DTPK_JAM_MULAI_TERLAMBAT
//                , TO_CHAR(DTPK_JAM_AKHIR_TERLAMBAT, 'HH24:MI:SS') AS DTPK_JAM_AKHIR_TERLAMBAT
//                , TO_CHAR(DTPK_JAM_MULAI_PC, 'HH24:MI:SS') AS DTPK_JAM_MULAI_PC
//                , TO_CHAR(DTPK_JAM_AKHIR_PC, 'HH24:MI:SS') AS DTPK_JAM_AKHIR_PC
//                , DTPK_ALASAN, DTPK_IS_VERIF
//                , RSA_NAMA
//            FROM
//                DET_TRANS_PERSONAL_KEHADIRAN
//                JOIN TRANS_PERSONAL_KEHADIRAN ON DET_TRANS_PERSONAL_KEHADIRAN.TR_PERSNL_KEHDR_TPK_ID = TRANS_PERSONAL_KEHADIRAN.TPK_ID
//                JOIN MST_PEGAWAI ON DET_TRANS_PERSONAL_KEHADIRAN.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE
//                LEFT JOIN REF_STATUS_ABSEN ON DET_TRANS_PERSONAL_KEHADIRAN.REF_STATUS_ABSEN_RSA_KODE = REF_STATUS_ABSEN.RSA_KODE
//            WHERE
//                TRANS_PERSONAL_KEHADIRAN.MST_UNIT_MSU_KODE = '$msuKode'
//                AND DET_TRANS_PERSONAL_KEHADIRAN.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
//                AND TRUNC(DTPK_TANGGAL) BETWEEN TO_DATE('$tglAwal', 'YYYY-MM-DD') AND TO_DATE('$tglAkhir', 'YYYY-MM-DD')
//                ORDER BY DTPK_TANGGAL ASC
//            ");
//
//        return $query;
//    }
    function getDataDaftarHadirHarianPegawai($kodeUnit, $kodePegawai, $tglAwal, $tglAkhir = "") {
        $query = $this->db->query("
            SELECT
                A.DTPK_ID,
                A.TR_PERSNL_KEHDR_TPK_ID,
                A.MST_PEGAWAI_MPG_KODE,
                C.MPG_NAMA,
                TO_CHAR(TO_DATE(A.DTPK_TANGGAL), 'DAY, DD MONTH YYYY'
                ,'nls_date_language = INDONESIAN') AS DTPK_TANGGAL,
                NVL(D.RSA_NAMA, '-') AS RSA_NAMA,
                TO_CHAR((SELECT C.MSHARI_JAM_MULAI FROM TRANS_SHIFT_PEGAWAI B
                        LEFT JOIN MST_SHIFT_HARI C ON B.TRANS_SHIFT_RSK_KODE = C.REF_SHIFT_RSK_KODE
                        LEFT JOIN REF_HARI D ON C.REF_HARI_RHARI_KODE = D.RHARI_KODE
                            WHERE (TO_CHAR(A.DTPK_TANGGAL, 'YYYY-MM-DD') BETWEEN TO_CHAR(B.TSP_TGL_AWAL, 'YYYY-MM-DD') AND TO_CHAR(B.TSP_TGL_AKHIR, 'YYYY-MM-DD'))
                            AND D.RHARI_KODE_DB = TO_CHAR(A.DTPK_TANGGAL, 'D')
                            AND B.MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE), 'HH24:MI:SS'
                    ) AS MSHARI_JAM_MULAI,
                TO_CHAR((SELECT C.MSHARI_JAM_SELESAI FROM TRANS_SHIFT_PEGAWAI B
                        LEFT JOIN MST_SHIFT_HARI C ON B.TRANS_SHIFT_RSK_KODE = C.REF_SHIFT_RSK_KODE
                        LEFT JOIN REF_HARI D ON C.REF_HARI_RHARI_KODE = D.RHARI_KODE
                            WHERE (TO_CHAR(A.DTPK_TANGGAL, 'YYYY-MM-DD') BETWEEN TO_CHAR(B.TSP_TGL_AWAL, 'YYYY-MM-DD') AND TO_CHAR(B.TSP_TGL_AKHIR, 'YYYY-MM-DD'))
                            AND D.RHARI_KODE_DB = TO_CHAR(A.DTPK_TANGGAL, 'D')
                            AND B.MST_PEGAWAI_MPG_KODE = A.MST_PEGAWAI_MPG_KODE), 'HH24:MI:SS')
                    AS MSHARI_JAM_SELESAI,
                    NVL(TO_CHAR(A.DTPK_JAM_MASUK, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_MASUK,
                    NVL(TO_CHAR(A.DTPK_JAM_KELUAR, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_KELUAR,
                    NVL(TO_CHAR(A.DTPK_JAM_MULAI_LEMBUR, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_MULAI_LEMBUR,
                    NVL(TO_CHAR(A.DTPK_JAM_AKHIR_LEMBUR, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_AKHIR_LEMBUR,
                    NVL(TO_CHAR(A.DTPK_JAM_MULAI_TERLAMBAT, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_MULAI_TERLAMBAT,
                    NVL(TO_CHAR(A.DTPK_JAM_AKHIR_TERLAMBAT, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_AKHIR_TERLAMBAT,
                    NVL(TO_CHAR(A.DTPK_JAM_MULAI_PC, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_MULAI_PC,
                    NVL(TO_CHAR(A.DTPK_JAM_AKHIR_PC, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_AKHIR_PC,
                    CASE WHEN RSA_SINGKATAN = 'S' THEN RSA_SINGKATAN ELSE '-' END AS S,
                    CASE WHEN RSA_SINGKATAN = 'I' THEN RSA_SINGKATAN ELSE '-' END AS I,
                    CASE WHEN RSA_SINGKATAN = 'A' THEN RSA_SINGKATAN ELSE '-' END AS A,
                    CASE WHEN RSA_SINGKATAN = 'L' THEN RSA_SINGKATAN ELSE '-' END AS L,
                    CASE WHEN RSA_SINGKATAN = 'C' THEN RSA_SINGKATAN ELSE '-' END AS C,
                    CASE WHEN RSA_SINGKATAN NOT IN ('S', 'I', 'A', 'L', 'C') THEN RSA_SINGKATAN ELSE '-' END AS LAIN,
                    A.DTPK_ALASAN
            FROM DET_TRANS_PERSONAL_KEHADIRAN A
            LEFT JOIN TRANS_PERSONAL_KEHADIRAN B ON A.TR_PERSNL_KEHDR_TPK_ID = B.TPK_ID
            LEFT JOIN MST_PEGAWAI C ON A.MST_PEGAWAI_MPG_KODE = C.MPG_KODE
            LEFT JOIN REF_STATUS_ABSEN D ON A.REF_STATUS_ABSEN_RSA_KODE = D.RSA_KODE
            WHERE
                    B.TPK_ID = TO_CHAR(TO_DATE('$tglAwal', 'YYYY-MM-DD'), 'YYYYMM')||'$kodePegawai'
            ORDER BY A.DTPK_TANGGAL ASC
            ");

        return $query;
    }

    function isCompleteShift($kodePegawai, $tglAwal, $tglAkhir) {
        $query = $this->db->query("
            SELECT TO_CHAR(dt,'DD-MM-YYYY') AS dt
                    ,(
                        SELECT MAX(TSP_ID)
                        FROM TRANS_SHIFT_PEGAWAI
                        WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                                AND dt BETWEEN TSP_TGL_AWAL
                                        AND TSP_TGL_AKHIR
                    ) AS TSP_ID
                    ,(
                        SELECT MPG_NAMA
                        FROM MST_PEGAWAI
                        WHERE MPG_KODE = '$kodePegawai'
                    ) AS NAMA_PEGAWAI
            FROM (
                    SELECT TO_DATE('$tglAwal', 'yyyy-mm-dd') + LEVEL - 1 dt
                    FROM DUAL CONNECT BY LEVEL <= TO_DATE('$tglAkhir', 'yyyy-mm-dd') - TO_DATE('$tglAwal', 'yyyy-mm-dd') + 1
                    )
            ");

        return $query;
    }

    function isVerified($kodePegawai, $bulan, $tahun) {
        // TPK_ID FORMAT: YYYYMM[KODE_PEGAWAI]
        $query = $this->db->query("
            SELECT
                CASE WHEN TPK.TPK_IS_VERIF = '1' AND DTPK.DTPK_IS_VERIF = '1' THEN '1' ELSE '0' END IS_VERIF
            FROM
                TRANS_PERSONAL_KEHADIRAN TPK
                JOIN DET_TRANS_PERSONAL_KEHADIRAN DTPK ON DTPK.TR_PERSNL_KEHDR_TPK_ID = TPK.TPK_ID
            WHERE
                TPK_ID = '$tahun$bulan$kodePegawai'
            ");
        $verified = FALSE;
        if ($query->num_rows() > 0) {
            if ($query->row()->IS_VERIF == '1') {
                $verified = TRUE;
            }
        }

        return $verified;
    }

    function dbRunVerifyByUnit($post, $bulan, $tahun, $isBatal = FALSE, $alasanBatal = '') {
        if ($isBatal) {
            $statusVerif = '0';
            $dateVerifDetail = 'NULL';
        } else {
            $statusVerif = '1';
            $dateVerifDetail = 'SYSDATE';
        }
        
        $addCols = '';
        if($alasanBatal) {
            $addCols .= ",TPK_ALASAN = '$alasanBatal'";
        }

        $this->db->trans_begin();
        $params = array_merge($post, array('setFilterPegawaiAktif' => TRUE));
        $pegawaiByUnit = $this->trans_status_shift_absensi_model->getPegawaiByUnit($params);

        if ($pegawaiByUnit->num_rows() > 0) {
            $userId = $this->session->userdata('userid');
            foreach ($pegawaiByUnit->result() as $row) {
                $this->db->query("
                    UPDATE TRANS_PERSONAL_KEHADIRAN
                    SET
                        TPK_IS_VERIF = '$statusVerif'
                        ,TPK_USER_VERIF = '$userId'
                        ,TPK_TGL_VERIF = SYSDATE
                        $addCols
                    WHERE
                        TPK_ID = '$tahun$bulan$row->MPG_KODE'
                ");

                $this->db->query("
                    UPDATE DET_TRANS_PERSONAL_KEHADIRAN
                    SET
                        DTPK_IS_VERIF = '$statusVerif',
                        DTPK_TGL_VERIF = $dateVerifDetail
                    WHERE
                        TR_PERSNL_KEHDR_TPK_ID = '$tahun$bulan$row->MPG_KODE'
                        --AND DTPK_IS_VERIF != '1'
                ");
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    function dbRunVerifyByPegawai($kodePegawai, $bulan, $tahun, $isBatal = FALSE, $alasanBatal = '') {
        if ($isBatal) {
            $statusVerif = '0';
            $dateVerifDetail = 'NULL';
        } else {
            $statusVerif = '1';
            $dateVerifDetail = 'SYSDATE';
        }
        
        $addCols = '';
        if($alasanBatal) {
            $addCols .= ",TPK_ALASAN = '$alasanBatal'";
        }
        
        $userId = $this->session->userdata("userid");

        $this->db->trans_begin();
        $this->db->query("
            UPDATE TRANS_PERSONAL_KEHADIRAN
            SET
                TPK_IS_VERIF = '$statusVerif'
        ,TPK_USER_VERIF = '$userId'
        ,TPK_TGL_VERIF = SYSDATE					
        $addCols
            WHERE
                TPK_ID = '$tahun$bulan$kodePegawai'
        ");

        $this->db->query("
            UPDATE DET_TRANS_PERSONAL_KEHADIRAN
            SET
                DTPK_IS_VERIF = '$statusVerif',
                DTPK_TGL_VERIF = $dateVerifDetail
            WHERE
                TR_PERSNL_KEHDR_TPK_ID = '$tahun$bulan$kodePegawai'
                --AND DTPK_IS_VERIF != '1'
        ");

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    function dbBeforeRunVerifyByUnit($arrParams = array()) {
        $bulan = $arrParams['bulan'];
        $tahun = $arrParams['tahun'];

        $addWhere = "";
        if(!empty($arrParams['idUnit'])) {

            $idUnit = $arrParams['idUnit'];
            if (is_array($idUnit)) {
                $countIdUnit = count($idUnit) - 1;
                $tmpIdUnit = "";

                foreach ($idUnit as $row) {
                    $tmpIdUnit .= "'" . $row . "'";

                    if ($countIdUnit > 0) {
                        $tmpIdUnit .= ",";
                    }

                    $countIdUnit--;
                }

                $idUnit = $tmpIdUnit;
            } else {
                $idUnit = "'" . $idUnit . "'";
            }

            $addWhere .= " AND TUP.MST_UNIT_MSU_KODE IN ($idUnit)";
        }

        if (!empty($arrParams['statusPegawai'])) {
            $statusPegawai = $arrParams['statusPegawai'];
            if(is_array($statusPegawai)) {
                $statusPegawai = implode("', '", $statusPegawai);
                $addWhere .= " AND MP.REF_STATUS_PEG_RSPG_KODE IN ('{$statusPegawai}')";
                
            } else {
                $addWhere .= " AND MP.REF_STATUS_PEG_RSPG_KODE = '{$statusPegawai}'";

            }
		}

        $query = $this->db->query("
                     SELECT DISTINCT MPG_KODE
                             ,MPG_NAMA
                     FROM MST_PEGAWAI MP
                     LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE
                     WHERE TUP.TUP_ISAKTIF = '1'
                            AND MPG_ISAKTIF = '1'
                            AND (TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY') <=  TRUNC(NVL(TUP.TUP_TGL_SKAKHIR, SYSDATE)) AND LAST_DAY(TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY')) >= TRUNC(NVL(TUP.TUP_TGL_SKMULAI, SYSDATE)))
                            $addWhere
                     MINUS
                     SELECT MPG_KODE
                             ,MPG_NAMA
                     FROM MST_PEGAWAI MP
                     JOIN TRANS_PERSONAL_KEHADIRAN TPK ON '$tahun$bulan' || MP.MPG_KODE = TPK.TPK_ID
                     JOIN TRANS_UNIT_PEGAWAI TUP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE AND TUP.TUP_ISAKTIF = '1' AND MP.MPG_ISAKTIF = '1'
                     WHERE MP.MPG_KODE IS NOT NULL
                            $addWhere
                      ");
        return $query;
    }

    function dbBeforeRunVerifyByPegawaiKode($kodePegawai, $bulan, $tahun) {
        $query = $this->db->query("
                        SELECT MPG_KODE
                               ,MPG_NAMA
                               ,TPK.TPK_ID
                        FROM MST_PEGAWAI MP
                        LEFT JOIN TRANS_PERSONAL_KEHADIRAN TPK ON '$tahun$bulan' || MP.MPG_KODE = TPK.TPK_ID
                        WHERE MPG_KODE = '$kodePegawai' AND MP.MPG_ISAKTIF = '1'
                        GROUP BY MP.MPG_KODE, MP.MPG_NAMA, TPK.TPK_ID
                      ");
        return $query;
    }

    function getDataStatusPresensi() {
        $query = $this->db->query("
                                SELECT RSA_KODE
                                        ,RSA_NAMA
                                FROM REF_STATUS_ABSEN
                                WHERE RSA_ISAKTIF = '1'
                                ");

        return $query;
    }

    function getDataSinkron($arrParams) {
        $idUnit = $arrParams['idUnit'];
        $kodePegawai = $arrParams['kodePegawai'];
        $tahunBulan = $arrParams['tahun'] . $arrParams['bulan'];

        if (is_array($idUnit)) {
            $countMsuKode = count($idUnit) - 1;
            $tmpMsuKode = "";

            foreach ($idUnit as $row) {
                $tmpMsuKode .= "'" . $row . "'";

                if ($countMsuKode > 0) {
                    $tmpMsuKode .= ",";
                }

                $countMsuKode--;
            }

            $idUnit = $tmpMsuKode;
        } else {
            $idUnit = "'" . $idUnit . "'";
        }
        $addWhere = "";

        if(!empty($idUnit) && str_replace("''", "", $idUnit) != "") {
            $addWhere .= "AND E.MST_UNIT_MSU_KODE IN ($idUnit)";
        }

        if (!empty($arrParams['statusPegawai'])) {
            $statusPegawai = $arrParams['statusPegawai'];
            if(is_array($statusPegawai)) {
                $statusPegawai = implode("', '", $statusPegawai);
                $addWhere .= "AND C.REF_STATUS_PEG_RSPG_KODE IN ('$statusPegawai') ";
                
            } else {
                $addWhere .= "AND C.REF_STATUS_PEG_RSPG_KODE = '$statusPegawai' ";

            }
        }

        if (!empty($kodePegawai)) {
            $addWhere .= "AND A.MST_PEGAWAI_MPG_KODE = '$kodePegawai' ";
        }

        $query = $this->db->query("
            SELECT A.DTPK_ID
                ,A.TR_PERSNL_KEHDR_TPK_ID
                ,A.MST_PEGAWAI_MPG_KODE
                ,C.MPG_NAMA
                ,CASE
                    WHEN (
                        (
                            TO_CHAR((
                                SELECT C.MSHARI_JAM_MULAI
                                FROM MST_SHIFT_HARI C
                                LEFT JOIN REF_HARI D ON C.REF_HARI_RHARI_KODE = D.RHARI_KODE
                                WHERE D.RHARI_KODE_DB = TO_CHAR(A.DTPK_TANGGAL, 'D')
                                                AND C.REF_SHIFT_RSK_KODE = A.REF_SHIFT_RSK_KODE
                                ), 'HH24MISS')
                        ) < TO_CHAR(DTPK_JAM_KELUAR, 'HH24MISS')
                        AND (
                            TO_CHAR((
                                SELECT C.MSHARI_JAM_SELESAI
                                FROM MST_SHIFT_HARI C
                                LEFT JOIN REF_HARI D ON C.REF_HARI_RHARI_KODE = D.RHARI_KODE
                                WHERE D.RHARI_KODE_DB = TO_CHAR(A.DTPK_TANGGAL, 'D')
                                                AND C.REF_SHIFT_RSK_KODE = A.REF_SHIFT_RSK_KODE
                                ), 'HH24MISS')
                                ) > TO_CHAR(DTPK_JAM_MASUK, 'HH24MISS')
                        )
                        THEN 'true'
                    ELSE 'false'
                END READONLY_STATUS_KERJA
                ,(
                    CASE
                    WHEN C.MPG_GELAR_DEPAN IS NOT NULL
                                    THEN TRIM(C.MPG_GELAR_DEPAN) || ' '
                    ELSE ''
                    END || C.MPG_NAMA || CASE
                    WHEN C.MPG_GELAR_BELAKANG IS NOT NULL
                                    THEN ', ' || TRIM(C.MPG_GELAR_BELAKANG)
                    ELSE ''
                    END
                    ) MPG_NAMA_GELAR
                ,TO_CHAR(A.DTPK_TANGGAL, 'DAY, DD MONTH YYYY', 'nls_date_language = INDONESIAN') AS DTPK_TANGGAL
                ,TO_CHAR(A.DTPK_TANGGAL, 'YYYYMMDD') AS TANGGAL_FLAG
                ,NVL(D.RSA_NAMA, '-') AS RSA_NAMA
                ,D.RSA_KODE
                ,CASE
                    WHEN REF_STATUS_ABSEN_RSA_KODE IN ('07', '19')
                                    THEN '00:00:00'
                    ELSE TO_CHAR((
                        SELECT C.MSHARI_JAM_MULAI
                        FROM MST_SHIFT_HARI C
                        LEFT JOIN REF_HARI D ON C.REF_HARI_RHARI_KODE = D.RHARI_KODE
                        WHERE D.RHARI_KODE_DB = TO_CHAR(A.DTPK_TANGGAL, 'D')
                                        AND C.REF_SHIFT_RSK_KODE = A.REF_SHIFT_RSK_KODE
                        ), 'HH24:MI:SS')
                END AS MSHARI_JAM_MULAI
                ,CASE
                    WHEN REF_STATUS_ABSEN_RSA_KODE IN ('07', '19')
                                    THEN '00:00:00'
                    ELSE TO_CHAR((
                        SELECT C.MSHARI_JAM_SELESAI
                        FROM MST_SHIFT_HARI C
                        LEFT JOIN REF_HARI D ON C.REF_HARI_RHARI_KODE = D.RHARI_KODE
                        WHERE D.RHARI_KODE_DB = TO_CHAR(A.DTPK_TANGGAL, 'D')
                                        AND C.REF_SHIFT_RSK_KODE = A.REF_SHIFT_RSK_KODE
                        ), 'HH24:MI:SS')
                END AS MSHARI_JAM_SELESAI
                ,NVL(TO_CHAR(A.DTPK_JAM_MASUK, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_MASUK
                ,NVL(TO_CHAR(A.DTPK_JAM_KELUAR, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_KELUAR
                ,NVL(TO_CHAR(A.DTPK_JAM_MULAI_LEMBUR, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_MULAI_LEMBUR
                ,NVL(TO_CHAR(A.DTPK_JAM_AKHIR_LEMBUR, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_AKHIR_LEMBUR
                ,NVL(TO_CHAR(A.DTPK_JAM_MULAI_TERLAMBAT, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_MULAI_TERLAMBAT
                ,NVL(TO_CHAR(A.DTPK_JAM_AKHIR_TERLAMBAT, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_AKHIR_TERLAMBAT
                ,NVL(TO_CHAR(A.DTPK_JAM_MULAI_PC, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_MULAI_PC
                ,NVL(TO_CHAR(A.DTPK_JAM_AKHIR_PC, 'HH24:MI:SS'), '00:00:00') AS DTPK_JAM_AKHIR_PC
                ,CASE
                    WHEN RSA_SINGKATAN = 'S'
                                    THEN '1'
                    ELSE '-'
                    END AS S
                ,CASE
                    WHEN RSA_SINGKATAN = 'I'
                                    THEN '1'
                    ELSE '-'
                    END AS I
                ,CASE
                    WHEN RSA_SINGKATAN = 'A'
                                    THEN '1'
                    ELSE '-'
                    END AS A
                ,CASE
                    WHEN RSA_SINGKATAN = 'L'
                                    THEN '1'
                    ELSE '-'
                    END AS L
                ,CASE
                    WHEN RSA_SINGKATAN = 'C'
                                    THEN '1'
                    ELSE '-'
                    END AS C
                ,CASE
                    WHEN RSA_SINGKATAN NOT IN ('S', 'I', 'A', 'L', 'C')
                                    AND D.RSA_JENIS = '0'
                                    THEN '1'
                    ELSE '-'
                    END AS LAIN
                ,A.DTPK_ALASAN
                ,(CASE
                    WHEN A.DTPK_IS_VERIF = '1' THEN 'true'
                    ELSE 'false'
                END) AS DTPK_IS_VERIF,
                (CASE WHEN A.DTPK_TGL_VERIF IS NOT NULL
                        THEN TO_CHAR(A.DTPK_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS')
                        ELSE
                            '-'
                END) AS DTPK_TGL_VERIF
            FROM DET_TRANS_PERSONAL_KEHADIRAN A
            LEFT JOIN TRANS_PERSONAL_KEHADIRAN B ON A.TR_PERSNL_KEHDR_TPK_ID = B.TPK_ID
            LEFT JOIN MST_PEGAWAI C ON A.MST_PEGAWAI_MPG_KODE = C.MPG_KODE
            LEFT JOIN REF_STATUS_ABSEN D ON A.REF_STATUS_ABSEN_RSA_KODE = D.RSA_KODE
            LEFT JOIN (
                SELECT 
                    ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
                    ,SUB_TUP.*
                FROM TRANS_UNIT_PEGAWAI SUB_TUP 
                WHERE '$tahunBulan' BETWEEN TO_CHAR(SUB_TUP.TUP_TGL_SKMULAI, 'YYYYMM') AND TO_CHAR(COALESCE(SUB_TUP.TUP_TGL_SKAKHIR, SYSDATE), 'YYYYMM')
                
            ) E ON A.MST_PEGAWAI_MPG_KODE = E.MST_PEGAWAI_MPG_KODE AND RN = 1
            LEFT JOIN MST_PEGAWAI F ON A.MST_PEGAWAI_MPG_KODE = F.MPG_KODE
            WHERE B.TPK_ID LIKE '$tahunBulan' || '%'
                --AND NVL(F.MPG_ISAKTIF, '1') = '1'
                --AND NVL(E.TUP_ISAKTIF, '1') = '1'
                $addWhere
            ORDER BY C.MPG_NAMA
                ,C.MPG_KODE
                ,A.DTPK_TANGGAL ASC
        ");

        return $query;
    }

    function doUpdateStatusKerja($params) {

        $detId = $params['detId'];
        $statusKerjaKode = $params['statusKerjaKode'];

        $this->db->set("REF_STATUS_ABSEN_RSA_KODE", $statusKerjaKode);

        if ($statusKerjaKode == RSA_ON_CALL) {
            $this->db->set("DTPK_JAM_MULAI_LEMBUR", "NULL", FALSE);
            $this->db->set("DTPK_JAM_AKHIR_LEMBUR", "NULL", FALSE);
            $this->db->set("DTPK_JAM_MULAI_TERLAMBAT", "NULL", FALSE);
            $this->db->set("DTPK_JAM_AKHIR_TERLAMBAT", "NULL", FALSE);
            $this->db->set("DTPK_JAM_MULAI_PC", "NULL", FALSE);
            $this->db->set("DTPK_JAM_AKHIR_PC", "NULL", FALSE);
            $this->db->set("DTPK_JML_LEMBUR", "NULL", FALSE);
            $this->db->set("DTPK_JML_TERLAMBAT", "NULL", FALSE);
            $this->db->set("DTPK_JML_PC", "NULL", FALSE);
        }

        if ($statusKerjaKode == RSA_LIBUR) {
            $this->db->select("TO_CHAR(DTPK_JAM_MASUK, 'DD-MM-YYYY HH24:MI:SS') AS DTPK_JAM_MASUK", FALSE);
            $this->db->select("TO_CHAR(DTPK_JAM_KELUAR, 'DD-MM-YYYY HH24:MI:SS') AS DTPK_JAM_KELUAR", FALSE);
            $this->db->where("DTPK_ID", $detId);
            $data = $this->db->get("DET_TRANS_PERSONAL_KEHADIRAN");

            $row = $data->row();

            $this->db->set("DTPK_JAM_MULAI_LEMBUR", "TO_DATE('" . $row->DTPK_JAM_MASUK . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
            $this->db->set("DTPK_JAM_AKHIR_LEMBUR", "TO_DATE('" . $row->DTPK_JAM_KELUAR . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
            $this->db->set("DTPK_JAM_MULAI_TERLAMBAT", "NULL", FALSE);
            $this->db->set("DTPK_JAM_AKHIR_TERLAMBAT", "NULL", FALSE);
            $this->db->set("DTPK_JAM_MULAI_PC", "NULL", FALSE);
            $this->db->set("DTPK_JAM_AKHIR_PC", "NULL", FALSE);
            $this->db->set("DTPK_JML_LEMBUR", "NULL", FALSE);
            $this->db->set("DTPK_JML_TERLAMBAT", "NULL", FALSE);
            $this->db->set("DTPK_JML_PC", "NULL", FALSE);
        }

        $this->db->where("DTPK_ID", $detId);

        $update = $this->db->update("DET_TRANS_PERSONAL_KEHADIRAN");

        return $update;
    }

    function chkInOutSinkron($kodePegawai, $bulan, $tahun) {
        $query = $this->db->query("
            SELECT NVL(MP.MPG_GELAR_DEPAN, NULL) || MP.MPG_NAMA || ' ' || NVL(MPG_GELAR_BELAKANG, NULL) NAMA_PEGAWAI
                ,TO_CHAR(DTPK.DTPK_TANGGAL, 'DD-MM-YYYY') TANGGAL_BELUM_LENGKAP
                ,TO_CHAR(DTPK.DTPK_JAM_MASUK, 'HH24:MI') JAM_DATANG
                --,TO_CHAR(DTPK.DTPK_JAM_KELUAR, 'HH24:MI') JAM_PULANG
                ,COALESCE(
                    TO_CHAR(DTPK.DTPK_JAM_KELUAR, 'HH24:MI'), 
                    CASE WHEN (
                        SELECT RS.RSK_STATUS_WAKTU
                        FROM MST_SHIFT_HARI MSH
                        LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE 
                        LEFT JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
                        WHERE RH.RHARI_KODE_DB = TO_CHAR(DTPK.DTPK_TANGGAL, 'D')
                        AND MSH.REF_SHIFT_RSK_KODE = DTPK.REF_SHIFT_RSK_KODE
                    ) = '3' -- RS.RSK_STATUS_WAKTU: 3 SHIFT MALAM 
                    THEN (
                        SELECT MAX(TO_CHAR(TPP.TPPEG_TGL, 'HH24:MI'))
                        FROM TRANS_PRESENSI_PEGAWAI TPP 
                        WHERE TPP.TPPEG_HANDKEY = MP.MPG_HANDKEY
                            AND TRUNC(TPP.TPPEG_TGL + 1) = TRUNC(DTPK.DTPK_TANGGAL) 
                            AND TPP.TPPEG_STATUS = '2'
                            AND TPP.TPPEG_ISAKTIF = '1'
                        )
                    ELSE (
                        SELECT MAX(TO_CHAR(TPP.TPPEG_TGL, 'HH24:MI'))
                        FROM TRANS_PRESENSI_PEGAWAI TPP 
                        WHERE TPP.TPPEG_HANDKEY = MP.MPG_HANDKEY
                            AND TRUNC(TPP.TPPEG_TGL) = TRUNC(DTPK.DTPK_TANGGAL) 
                            AND TPP.TPPEG_STATUS = '2'
                            AND TPP.TPPEG_ISAKTIF = '1'
                        )
                    END
                ) AS JAM_PULANG
            FROM MST_PEGAWAI MP
            JOIN DET_TRANS_PERSONAL_KEHADIRAN DTPK ON MP.MPG_KODE = DTPK.MST_PEGAWAI_MPG_KODE
            WHERE DTPK.TR_PERSNL_KEHDR_TPK_ID = '$tahun$bulan$kodePegawai'
                AND DTPK.REF_STATUS_ABSEN_RSA_KODE IN ('01', '06') /** hari kerja, alpa **/
                AND (
                    (DTPK.DTPK_JAM_MASUK IS NULL OR TO_CHAR(DTPK.DTPK_JAM_MASUK, 'HH24:MI:SS') = '00:00:00')
                    OR
                    (DTPK.DTPK_JAM_KELUAR IS NULL OR TO_CHAR(DTPK.DTPK_JAM_KELUAR, 'HH24:MI:SS') = '00:00:00')
                    )
            ");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    function chkInOutSinkronByDetId($detId) {
        $query = $this->db->query("
            SELECT NVL(MP.MPG_GELAR_DEPAN, NULL) || MP.MPG_NAMA || ' ' || NVL(MPG_GELAR_BELAKANG, NULL) NAMA_PEGAWAI
                    ,TO_CHAR(DTPK.DTPK_TANGGAL, 'DD-MM-YYYY') TANGGAL_BELUM_LENGKAP
            FROM MST_PEGAWAI MP
            JOIN DET_TRANS_PERSONAL_KEHADIRAN DTPK ON MP.MPG_KODE = DTPK.MST_PEGAWAI_MPG_KODE
            WHERE DTPK.DTPK_ID = '$detId'
                    AND DTPK.REF_STATUS_ABSEN_RSA_KODE IN ('01', '06') /** hari kerja, alpa **/
                    AND (
                        (DTPK.DTPK_JAM_MASUK IS NULL)
                        OR
                        (DTPK.DTPK_JAM_KELUAR IS NULL)
                        )
            ");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    function dbToggleVerifPerHari($detId, $statusVerif) {
        if ($statusVerif == 'true') {
            $tipeVerif = '1';
            $tgl = 'SYSDATE';
        } else {
            $tipeVerif = '0';
            $tgl = 'NULL';
        }

        $query = $this->db->query("
            UPDATE DET_TRANS_PERSONAL_KEHADIRAN
            SET DTPK_IS_VERIF = '$tipeVerif',
                    DTPK_TGL_VERIF = $tgl
            WHERE
                    DTPK_ID = '$detId'
            ");

        return $query;
    }

    function getDetTransPersonalKehadiranById($detId) {
        $query = $this->db->query("
            SELECT
                    CASE WHEN DTPK.DTPK_TGL_VERIF IS NOT NULL
                            THEN TO_CHAR(DTPK.DTPK_TGL_VERIF, 'DD-MM-YYYY')
                    ELSE    '-'
                    END AS DTPK_TGL_VERIF
            FROM DET_TRANS_PERSONAL_KEHADIRAN DTPK
            WHERE DTPK_ID = '$detId'
            ");
        return $query;
    }

    function msuKodeArrayToStrForPackage($msuKode) {
        if (is_array($msuKode)) {
            $countMsuKode = count($msuKode) - 1;
            $tmpMsuKode = "";

            foreach ($msuKode as $row) {
                $tmpMsuKode .= $row;

                if ($countMsuKode > 0) {
                    $tmpMsuKode .= ",";
                }

                $countMsuKode--;
            }

            $msuKode = $tmpMsuKode;
        }

        return $msuKode;
    }

    function dbCekVerifLap($params = array()) {
        $response = array(
            'status' => TRUE,
            'msg' => ""
        );
        $bulan = $params['bulan'];
        $tahun = $params['tahun'];

        $addWhere = "";
        if(!empty($params['idUnit'])) {
            $idUnit = $params['idUnit'];
            $strIdUnit = "'" . implode("', '", $idUnit) . "'";
            $addWhere = "AND SUB_TUP.MST_UNIT_MSU_KODE IN ({$strIdUnit})";
        }

        if (!empty($arrParams['statusPegawai'])) {
            $statusPegawai = $arrParams['statusPegawai'];
            if(is_array($statusPegawai)) {
                $statusPegawai = implode("', '", $statusPegawai);
                $addWhere = " AND SUB_MP.REF_STATUS_PEG_RSPG_KODE IN ({$statusPegawai})";
                
            } else {
                $addWhere = " AND SUB_MP.REF_STATUS_PEG_RSPG_KODE = '{$statusPegawai}'";

            }
        }

        $query = $this->db->query("
            SELECT SUM(CASE WHEN COALESCE(DTPK.DTPK_IS_VERIF_LAP, '0') = '0' THEN 1 ELSE 0 END) AS JML_BELUM_VERIF
            FROM TRANS_PERSONAL_KEHADIRAN TPK
            JOIN DET_TRANS_PERSONAL_KEHADIRAN DTPK ON TPK.TPK_ID = DTPK.TR_PERSNL_KEHDR_TPK_ID 
            JOIN (
                SELECT 
                    ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
                    ,SUB_TUP.*
                FROM TRANS_UNIT_PEGAWAI SUB_TUP
                JOIN MST_PEGAWAI SUB_MP ON SUB_MP.MPG_KODE = SUB_TUP.MST_PEGAWAI_MPG_KODE
                WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= LAST_DAY(TO_DATE('01-$bulan-$tahun 23:59:59', 'DD-MM-YYYY HH24:MI:SS')) AND TRUNC(COALESCE(SUB_TUP.TUP_TGL_SKAKHIR, LAST_DAY(TO_DATE('01-$bulan-$tahun 23:59:59', 'DD-MM-YYYY HH24:MI:SS')))) >= TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY')
                    {$addWhere}
            ) TUP ON TUP.MST_PEGAWAI_MPG_KODE = DTPK.MST_PEGAWAI_MPG_KODE AND RN = 1
            WHERE DTPK.DTPK_TANGGAL BETWEEN TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY') AND LAST_DAY(TO_DATE('01-$bulan-$tahun 23:59:59', 'DD-MM-YYYY HH24:MI:SS'))
        ");

        $jmlBelumVerif = $query->row()->JML_BELUM_VERIF;
        if(!is_null($jmlBelumVerif)) {
            if($jmlBelumVerif > 0) {
                $response['msg'] = "Belum diverif";
            } else {
                $response['status'] = FALSE;
                $msg = "Sinkronisasi Pegawai sudah dikunci melalui <b>verif laporan</b> oleh SDM. Proses pembatalan verif laporan hanya dapat dilakukan oleh SDM.";
                $msg .= "<br>Untuk keperluan pembatalan verif laporan harap menghubungi SDM.";

                $response['msg'] = $msg;
            }
        } else {
            $response['msg'] = "Data personal kehadiran kosong.";
        }

        return $response;
    }

    public function dbCheckIsPegawaiOutsource() {
        $response = array(
            'status' => FALSE
        );

        $userId = $this->session->userdata('userid');

        $query = $this->db->query("
            SELECT
                CASE 
                    WHEN RSP.RSPG_IS_OUTSOURCHING IS NULL THEN '1' 
                ELSE
                    RSP.RSPG_IS_OUTSOURCHING 
                END AS IS_OUTSOURCE
            FROM MST_USER MU
            LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MU.MST_PEG_MPG_KODE
            LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
            WHERE MU.MU_USERID = '{$userId}'
        ");

        if($query->num_rows() > 0) {
            if($query->row()->IS_OUTSOURCE == '1') {
                $response['status'] = TRUE;
            }
        }

        return $response;
    }

}

/*
 * End of file trans_sinkronisasi_presensi_model.php
 * Location: /application/modules/sdm/models/mst_pegawai_model.php
 */
