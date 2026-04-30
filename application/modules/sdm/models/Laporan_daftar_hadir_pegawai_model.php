<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class laporan_daftar_hadir_pegawai_model extends MY_Model {

    public function __construct() {
        parent::__construct();

        $this->db = $this->load->database('sdm', true);
    }

    function getDataLaporan($kodePegawai, $tglAwal, $tglAkhir, $statusOnCall) {
        $rsaOnCallKode = RSA_ON_CALL;

        $addWhere = "";
        if ($statusOnCall == 'true') {
            $addWhere = "AND D.RSA_KODE IN ('$rsaOnCallKode','28')" ;
        }

        $query = $this->db->query("
            SELECT A.DTPK_ID
                    ,A.TR_PERSNL_KEHDR_TPK_ID
                    ,A.MST_PEGAWAI_MPG_KODE
                    ,CASE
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
                    END AS MPG_GELAR_BELAKANG
                    ,C.MPG_NAMA
                    ,C.MPG_NIP
                    ,F.MSU_NAMA
                    ,TO_CHAR(TO_DATE(A.DTPK_TANGGAL), 'DD-MM-YYYY') AS TANGGAL
                    ,TO_CHAR(TO_DATE(A.DTPK_TANGGAL), 'DAY','nls_date_language = INDONESIAN') AS HARI
                    ,NVL(D.RSA_SINGKATAN, '-') AS RSA_SINGKATAN
                    ,NVL(D.RSA_NAMA, '-') AS RSA_NAMA
                    ,NVL(TO_CHAR(A.DTPK_JAM_MASUK, 'HH24:MI'), '00:00') AS DTPK_JAM_MASUK
                    ,NVL(TO_CHAR(A.DTPK_JAM_KELUAR, 'HH24:MI'), '00:00') AS DTPK_JAM_KELUAR
                    ,CASE
                        WHEN (A.DTPK_JAM_MULAI_LEMBUR+NVL(DTPK_JML_TERLAMBAT/60/24, 0)) < A.DTPK_JAM_KELUAR
                            THEN TO_CHAR((A.DTPK_JAM_MULAI_LEMBUR+NVL(DTPK_JML_TERLAMBAT/60/24, 0)), 'HH24:MI')
                        ELSE
                          '00:00'
                    END
                    AS DTPK_JAM_MULAI_LEMBUR
                    ,CASE
                        WHEN (A.DTPK_JAM_MULAI_LEMBUR+NVL(DTPK_JML_TERLAMBAT/60/24, 0)) < A.DTPK_JAM_KELUAR
                            THEN TO_CHAR(A.DTPK_JAM_AKHIR_LEMBUR, 'HH24:MI')
                        ELSE
                          '00:00'
                    END
                    AS DTPK_JAM_AKHIR_LEMBUR
                    ,NVL(TO_CHAR(A.DTPK_JAM_MULAI_TERLAMBAT, 'HH24:MI'), '00:00') AS DTPK_JAM_MULAI_TERLAMBAT
                    ,NVL(TO_CHAR(A.DTPK_JAM_AKHIR_TERLAMBAT, 'HH24:MI'), '00:00') AS DTPK_JAM_AKHIR_TERLAMBAT
                    ,NVL(TO_CHAR(A.DTPK_JAM_MULAI_PC, 'HH24:MI'), '00:00') AS DTPK_JAM_MULAI_PC
                    ,NVL(TO_CHAR(A.DTPK_JAM_AKHIR_PC, 'HH24:MI'), '00:00') AS DTPK_JAM_AKHIR_PC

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

                    ,CASE WHEN RSA_SINGKATAN = 'S' THEN 'V' ELSE '-' END AS S
                    ,CASE WHEN RSA_SINGKATAN = 'I' THEN 'V' ELSE '-' END AS I
                    ,CASE WHEN RSA_SINGKATAN = 'A' THEN 'V' ELSE '-' END AS A
                    /**,CASE WHEN RSA_SINGKATAN = 'L' THEN 'V' ELSE '-' END AS L**/
                    ,CASE 
                    	WHEN RSA_SINGKATAN = 'C' 
                    		THEN 
                                    CASE WHEN (
                                            SELECT Y.MSHARI_TIPE_SHIFT
                                            FROM MST_SHIFT_HARI Y
                                            LEFT JOIN REF_HARI X ON Y.REF_HARI_RHARI_KODE = X.RHARI_KODE
                                            WHERE Y.REF_SHIFT_RSK_KODE = A.REF_SHIFT_RSK_KODE
                                                            AND X.RHARI_KODE_DB = TO_CHAR(A.DTPK_TANGGAL, 'D')
                                    ) = '1' THEN 'V' 
                                    ELSE '-'
                                    END
                    	ELSE '-' 
                	END AS C
                    ,CASE WHEN RSA_SINGKATAN NOT IN ('S', 'I', 'A', 'L', 'C')
                                    AND D.RSA_JENIS = '0' THEN 'V' ELSE '-' END AS LAIN
                    ,CASE WHEN NVL((DTPK_JAM_AKHIR_TERLAMBAT - DTPK_JAM_MULAI_TERLAMBAT)*24*60, 0) < 1 THEN '-' ELSE 'V' END AS ISTERLAMBAT
                    ,CASE WHEN DTPK_JML_PC IS NULL OR DTPK_JML_PC = 0 THEN '-' ELSE 'V' END AS ISPC
                    ,A.DTPK_ALASAN
                    ,(
                     CASE WHEN TPK_IS_VERIF = '1'
                            THEN 'TELAH DIVERIFIKASI'
                            ELSE
                                   'BELUM DIVERIFIKASI'
                     END

                    ) TPK_IS_VERIF
                    ,NVL(RSP.RJPG_NAMA, RSP_DEFAULT.RJPG_NAMA) AS NAMA_STATUS_PEGAWAI
            FROM DET_TRANS_PERSONAL_KEHADIRAN A
            JOIN TRANS_PERSONAL_KEHADIRAN B ON A.TR_PERSNL_KEHDR_TPK_ID = B.TPK_ID
            JOIN MST_PEGAWAI C ON A.MST_PEGAWAI_MPG_KODE = C.MPG_KODE
            LEFT JOIN REF_STATUS_ABSEN D ON A.REF_STATUS_ABSEN_RSA_KODE = D.RSA_KODE
            LEFT JOIN (
            	SELECT 	ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_ID DESC) RN
            			,SUB_TUP.TUP_ID
            			,SUB_TUP.MST_PEGAWAI_MPG_KODE
            			,SUB_TUP.MST_UNIT_MSU_KODE
            	FROM TRANS_UNIT_PEGAWAI SUB_TUP
            	WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= TO_DATE('$tglAkhir', 'DD-MM-YYYY') AND NVL(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), TO_DATE('$tglAkhir', 'DD-MM-YYYY')) >= TO_DATE('$tglAwal', 'DD-MM-YYYY')
            ) E ON A.MST_PEGAWAI_MPG_KODE = E.MST_PEGAWAI_MPG_KODE AND E.RN = 1
            LEFT JOIN MST_UNIT F ON E.MST_UNIT_MSU_KODE = F.MSU_KODE
            LEFT JOIN (
                SELECT MAX(TSP.TSPEG_ID) TSPEG_ID
                    ,MST_PEG_MPG_KODE
                FROM TRANS_STATUS_PEGAWAI TSP
                WHERE TRUNC(TSP.TSPEG_TGL_SK) BETWEEN TO_DATE('$tglAwal', 'DD-MM-YYYY') AND TO_DATE('$tglAkhir', 'DD-MM-YYYY')
                GROUP BY TSP.MST_PEG_MPG_KODE
            ) MAX_TSP ON MAX_TSP.MST_PEG_MPG_KODE = C.MPG_KODE
            LEFT JOIN TRANS_STATUS_PEGAWAI TSP ON TSP.TSPEG_ID = MAX_TSP.TSPEG_ID
            LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = TSP.REF_STATUS_PEG_RSPG_KODE
            LEFT JOIN REF_STATUS_PEGAWAI RSP_DEFAULT ON RSP_DEFAULT.RJPG_KODE = C.REF_STATUS_PEG_RSPG_KODE
            WHERE
            /**E.MST_UNIT_MSU_KODE LIKE '%' AND **/
                    TRUNC(A.DTPK_TANGGAL) BETWEEN TO_DATE('$tglAwal', 'DD-MM-YYYY') AND TO_DATE('$tglAkhir', 'DD-MM-YYYY')
                    AND A.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                    $addWhere
            ORDER BY C.MPG_NAMA
                    ,A.DTPK_TANGGAL ASC
            ");

        return $query;
    }

    function getDataResume($params = array()) {
        $kodePegawai = $params['kodePegawai'];
        $tglAwal = $params['tglAwal'];
        $tglAkhir = $params['tglAkhir'];
        $statusOnCall = !empty($params['statusOnCall'])? $params['statusOnCall']: '';

        $rsaOnCallKode = RSA_ON_CALL;
        $jamKerjaPerHari = 7.5;

        $addWhere = "";
        if ($statusOnCall == 'true') {
            $addWhere = "AND RSA.RSA_KODE IN ('$rsaOnCallKode','28')" ;
        }

        $query = $this->db->query("
            SELECT TBL.*
                --,FLOOR(ALPA_MENIT * (24/{$jamKerjaPerHari}) / (24 * 60)) || ' hari '
                --|| FLOOR(MOD((ALPA_MENIT * (24/{$jamKerjaPerHari}) / 60), 24)) || ' jam '
                --|| MOD(ALPA_MENIT * (24/{$jamKerjaPerHari}), 60) || ' menit' AS ALPA_TEXT

                ,CASE 
                    WHEN ALPA_MENIT >= ({$jamKerjaPerHari} * 60) THEN 
                        FLOOR(ALPA_MENIT/({$jamKerjaPerHari} * 60)) || ' hari ' || MOD(ALPA_MENIT, ({$jamKerjaPerHari} * 60)) || ' menit'
                    ELSE 
                        ALPA_MENIT || ' menit'
                END AS ALPA_TEXT

            FROM (
                SELECT
                    NVL(SUM(DTPK_JML_LEMBUR), (SUM(DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR)+NVL((SUM(DTPK_JML_TERLAMBAT)/60/24), 0)) * 24 * 60)-NVL(SUM(DTPK_JML_TERLAMBAT), 0) AS JML_LEBIH_KERJA_MENIT
                    ,SUM(DTPK_JML_TERLAMBAT) AS JML_TERLAMBAT_MENIT
                    ,SUM(ABS(DTPK_JML_PC)) AS JML_PULANG_CEPAT_MENIT
                    ,SUM(DTPK_JML_TERLAMBAT + ABS(DTPK_JML_PC)) AS ALPA_MENIT
                    ,(
                        CASE WHEN (NVL(SUM(DTPK_JML_LEMBUR), (SUM(DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR) + SUM(NVL((DTPK_JML_TERLAMBAT/60/24), 0))) * 24 * 60) - SUM(NVL(DTPK_JML_TERLAMBAT, 0))) / 60 > 0
                            THEN TRIM(TO_CHAR((NVL(SUM(DTPK_JML_LEMBUR), (SUM(DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR) + SUM(NVL((DTPK_JML_TERLAMBAT/60/24), 0))) * 24 * 60) - SUM(NVL(DTPK_JML_TERLAMBAT, 0))) / 60, '9999'))
                            ELSE '00'
                        END
                        || ':' ||
                        CASE WHEN MOD((NVL(SUM(DTPK_JML_LEMBUR), SUM(DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR) + SUM(NVL((DTPK_JML_TERLAMBAT/60/24), 0)) * 24 * 60) - SUM(NVL(DTPK_JML_TERLAMBAT, 0))), 60) > 0
                            THEN  TRIM(TO_CHAR(MOD((NVL(SUM(DTPK_JML_LEMBUR), SUM(DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR) + SUM(NVL((DTPK_JML_TERLAMBAT/60/24), 0)) * 24 * 60) - SUM(NVL(DTPK_JML_TERLAMBAT, 0))), 60), '99'))
                            ELSE '00'
                        END
                    ) AS JML_LEBIH_KERJA
                    ,(
                        NVL(TRIM(TO_CHAR(FLOOR(SUM(DTPK_JML_TERLAMBAT / 60)), 'FM900')), '00')
                        || ':' ||
                        NVL(TRIM(TO_CHAR(MOD(SUM(DTPK_JML_TERLAMBAT), 60), 'FM00')), '00')
                    ) AS JML_TERLAMBAT
                    ,(
                        NVL(TRIM(TO_CHAR(FLOOR(SUM(ABS(DTPK_JML_PC) / 60)), 'FM900')), '00')
                        || ':' ||
                        NVL(TRIM(TO_CHAR(MOD(SUM(ABS(DTPK_JML_PC)), 60), 'FM00')), '00')
                    ) AS JML_PULANG_CEPAT
                    ,{$jamKerjaPerHari} AS JAM_KERJA_PER_HARI
                    ,(24/{$jamKerjaPerHari}) AS KONSTANTA_KONVERSI 
                FROM DET_TRANS_PERSONAL_KEHADIRAN DTPK
                LEFT JOIN TRANS_PERSONAL_KEHADIRAN TPK ON DTPK.TR_PERSNL_KEHDR_TPK_ID = TPK.TPK_ID
                LEFT JOIN MST_PEGAWAI MP ON DTPK.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
                LEFT JOIN REF_STATUS_ABSEN RSA ON DTPK.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
                LEFT JOIN (
                    SELECT 	ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_ID DESC) RN
                            ,SUB_TUP.TUP_ID
                            ,SUB_TUP.MST_PEGAWAI_MPG_KODE
                            ,SUB_TUP.MST_UNIT_MSU_KODE
                    FROM TRANS_UNIT_PEGAWAI SUB_TUP
                    WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= TO_DATE('$tglAkhir', 'DD-MM-YYYY') AND NVL(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), TO_DATE('$tglAkhir', 'DD-MM-YYYY')) >= TO_DATE('$tglAwal', 'DD-MM-YYYY')
                ) TUP ON DTPK.MST_PEGAWAI_MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE AND TUP.RN = 1
                LEFT JOIN MST_UNIT MU ON TUP.MST_UNIT_MSU_KODE = MU.MSU_KODE
                WHERE
                    TRUNC(DTPK.DTPK_TANGGAL) BETWEEN TO_DATE('$tglAwal', 'DD-MM-YYYY') AND TO_DATE('$tglAkhir', 'DD-MM-YYYY')
                    AND DTPK.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                    $addWhere
                ORDER BY MP.MPG_NAMA
                        ,DTPK.DTPK_TANGGAL ASC
            ) TBL
            ");

        return $query;
    }

    function getKaUnitByKodePegawai($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$tglAwal = $params['tglAwal'];
		$tglAkhir = $params['tglAkhir'];
		
        $query = $this->db->query("
        SELECT MP.MPG_GELAR_DEPAN
            ,MP.MPG_GELAR_BELAKANG
            ,MP.MPG_NAMA
            ,MP.MPG_NIP
        FROM MST_PEGAWAI MP
        WHERE MP.MPG_KODE = (
                SELECT MU.MST_PEGAWAI_MPG_KODE
                FROM MST_UNIT MU
                WHERE MU.MSU_KODE IN (
                            SELECT MSU_KODE FROM (
                                SELECT TUP.MST_UNIT_MSU_KODE AS MSU_KODE
                                    , ROW_NUMBER()  OVER (PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI DESC) RN
                                FROM TRANS_UNIT_PEGAWAI TUP
                                WHERE TUP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                                    AND (
                                        TO_DATE('$tglAwal', 'DD-MM-YYYY') <= TRUNC(NVL(TUP.TUP_TGL_SKAKHIR, SYSDATE))
                                        AND TO_DATE('$tglAkhir', 'DD-MM-YYYY') >= TRUNC(NVL(TUP.TUP_TGL_SKMULAI, SYSDATE))
                                        )
                            ) TMP WHERE TMP.RN = 1
                        )
                    AND MU.MST_PEGAWAI_MPG_KODE IS NOT NULL
                )
            ");
        $gelarDepan = "";
        $nama = "";
        $gelarBelakang = "";
        $namaKaUnit = "";
        $nipKaUnit = "";
        if ($query->num_rows() > 0) {
            $row = $query->row();
            if (!empty($row->MPG_GELAR_DEPAN)) {
                $gelarDepan = $row->MPG_GELAR_DEPAN . ". ";
            }
            if (!empty($row->MPG_GELAR_BELAKANG)) {
                $gelarBelakang = ", " . $row->MPG_GELAR_BELAKANG;
            }
            $nama = $row->MPG_NAMA;

            $namaKaUnit = $gelarDepan . $nama . $gelarBelakang;
            $nipKaUnit = $row->MPG_NIP;
        }

        $retval = array(
            'namaKaUnit' => $namaKaUnit,
            'nipKaUnit' => $nipKaUnit
        );

        return $retval;
    }

}

/*
 * End of file laporan_daftar_hadir_pegawai_model.php
 * Location: /application/modules/sdm/models/mst_pegawai_model.php
 */