<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class laporan_pengurang_presensi_model extends MY_Model {

        public function __construct() {
                parent::__construct();

                $this->db = $this->load->database('sdm', true);
        }

        function getDataLaporan($getType = 'resume', $arrParams = array()) {

                $msuKode = !empty($arrParams['satker']) ? $arrParams['satker'] : '';
                $bulan = $arrParams['bulan'];
                $tahun = $arrParams['tahun'];
                $statusVerif = $arrParams['statusVerif'];
                $pegawaiKode = $arrParams['pegawai'];
                $includePegawaiNolPersen = isset($arrParams['includePegawaiNolPersen'])?$arrParams['includePegawaiNolPersen']:0;

                $addWhere = '';
                if (!empty($msuKode)) {
                        $msuKode2 = msuKodeArrToStr($msuKode);
                        if ($msuKode[0] == '00') {
                                $addWhere .= " ";
                        }
                        else{
                                $addWhere .= "AND D.MST_UNIT_MSU_KODE IN($msuKode2) ";
                        }
                }

                if (!empty($pegawaiKode)) {
                        $addWhere .= "AND B.MPG_KODE = '$pegawaiKode' ";
                }


                if ($statusVerif != '') {
                        $addWhere .= "AND C.TPK_IS_VERIF = '$statusVerif' ";
                }
                
                if(!$includePegawaiNolPersen) {
                        $addWhere .= "AND ( CASE WHEN G.RSA_JENIS = '1' THEN NVL(A.DTPK_PERSEN_PENGURANGAN,0) + NVL(A.DTPK_PERSEN_PENGURANGAN_PC,0) ELSE 0 END > 0 ) ";
                }

                switch ($getType) {
                        case 'detail':
                                
                                
                                $sql = "
                                        SELECT 
                                                NIP,
                                                NAMA,
                                                NAMA_NO_TITLE,
                                                HANDKEY,
                                                TANGGAL,
                                                JAM_MASUK,
                                                JAM_KELUAR,
                                                PENGURANG_TERLAMBAT,
                                                PENGURANG_PULANG_CEPAT,
                                                RTRIM(TO_CHAR(TOTAL_PENGURANG, 'FM990D99'),  to_char(0, 'D')) AS TOTAL_PENGURANG,
                                                STATUS_PRESENSI,
                                                STATUS_VERIF,
                                                STATUS_VERIF_W,
                                                BAGIAN,
                                                SUBBAGIAN,
                                                SMF,
                                                KODE_PEGAWAI
                                        FROM
                                        (
                                                        SELECT DISTINCT
                                                                        F.MSU_NAMA AS BAGIAN,
                                                                        E.MSU_NAMA AS SUBBAGIAN,
                                                                        B.MPG_KODE AS KODE_PEGAWAI,
                                                                        B.MPG_NIP AS NIP,
                                                                        B.MPG_NAMA AS NAMA_NO_TITLE,
                                                                        LTRIM(B.MPG_GELAR_DEPAN||' '||B.MPG_NAMA||' '||B.MPG_GELAR_BELAKANG, ' ') AS NAMA,
                                                                        B.MPG_HANDKEY AS HANDKEY,
                                                                        TO_CHAR(A.DTPK_TANGGAL, 'DD-MM-YYYY') AS TANGGAL,
                                                                        TO_CHAR(A.DTPK_JAM_MASUK, 'DD-MM-YYYY HH24:MI') AS JAM_MASUK,
                                                                        TO_CHAR(A.DTPK_JAM_KELUAR, 'DD-MM-YYYY HH24:MI') AS JAM_KELUAR,
                                                                        CASE WHEN G.RSA_JENIS = '1' THEN RTRIM(TO_CHAR(A.DTPK_PERSEN_PENGURANGAN, 'FM990D99'),  to_char(0, 'D')) ELSE '0' END AS PENGURANG_TERLAMBAT,
                                                                        CASE WHEN G.RSA_JENIS = '1' THEN RTRIM(TO_CHAR(A.DTPK_PERSEN_PENGURANGAN_PC, 'FM990D99'),  to_char(0, 'D')) ELSE '0' END AS PENGURANG_PULANG_CEPAT,
                                                                        CASE WHEN G.RSA_JENIS = '1' THEN (NVL(A.DTPK_PERSEN_PENGURANGAN,0) + NVL(A.DTPK_PERSEN_PENGURANGAN_PC,0)) ELSE 0 END AS TOTAL_PENGURANG,
                                                                        G.RSA_NAMA AS STATUS_PRESENSI,
									                                                                        H.MSMF_NAMA AS SMF,
                                                                        (
                                                                                CASE WHEN C.TPK_IS_VERIF = '1'
                                                                                THEN 'TELAH DIVERIFIKASI'
                                                                                ELSE
                                                                                'BELUM DIVERIFIKASI'
                                                                                END
                                                                        ) STATUS_VERIF_W,
                                                                        C.TPK_IS_VERIF AS STATUS_VERIF
                                                                        /*,CASE WHEN G.RSA_KODE !='06' AND H.MSMF_KODE IS NOT NULL THEN 1 ELSE 0 END AS DOKTERHADIR*/
                                                        FROM DET_TRANS_PERSONAL_KEHADIRAN A
                                                        INNER JOIN MST_PEGAWAI B ON A.MST_PEGAWAI_MPG_KODE = B.MPG_KODE
                                                        INNER JOIN TRANS_PERSONAL_KEHADIRAN C ON C.TPK_ID = A.TR_PERSNL_KEHDR_TPK_ID
							INNER JOIN (
								SELECT MAX(TUP.TUP_ID) TUP_ID, TUP.MST_PEGAWAI_MPG_KODE
								FROM TRANS_UNIT_PEGAWAI TUP
								WHERE (TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY') <=  TRUNC(NVL(TUP.TUP_TGL_SKAKHIR, SYSDATE)) AND LAST_DAY(TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY')) >= TRUNC(NVL(TUP.TUP_TGL_SKMULAI, SYSDATE)))
								GROUP BY TUP.MST_PEGAWAI_MPG_KODE							
							) MAX_TUP ON MAX_TUP.MST_PEGAWAI_MPG_KODE = B.MPG_KODE
							INNER JOIN TRANS_UNIT_PEGAWAI D ON D.TUP_ID = MAX_TUP.TUP_ID
                                                        INNER JOIN MST_UNIT E ON D.MST_UNIT_MSU_KODE = E.MSU_KODE
                                                        LEFT JOIN MST_UNIT F ON E.MSU_PARENT = F.MSU_KODE
                                                        INNER JOIN REF_STATUS_ABSEN G ON G.RSA_KODE = A.REF_STATUS_ABSEN_RSA_KODE
                                                        LEFT JOIN MST_SMF H ON B.MST_SMF_MSMF_KODE = H.MSMF_KODE
                                                        WHERE   TO_CHAR(A.DTPK_TANGGAL, 'YYYY-MM') = '$tahun-$bulan' /* Edit Periode bulan */
                                                                $addWhere
                                        )
                                        /*WHERE DOKTERHADIR = '0'*/
                                        ORDER BY NAMA, TANGGAL
                                        ";
                                break;

                        default:
                                
                                $sql = "
                                        SELECT 
                                                BAGIAN,
                                                SUBBAGIAN,
                                                KODE_PEGAWAI,
                                                NIP,
                                                NAMA_ORI,
                                                NAMA,
                                                RTRIM(TO_CHAR(SUM(TOTAL_PENGURANG), 'FM990D99'),  to_char(0, 'D')) AS TOTAL_PENGURANG
                                        FROM
                                        (
                                                        SELECT DISTINCT
                                                                        F.MSU_NAMA AS BAGIAN,
                                                                        E.MSU_NAMA AS SUBBAGIAN,
                                                                        B.MPG_KODE AS KODE_PEGAWAI,
                                                                        B.MPG_NIP AS NIP,
                                                                        B.MPG_NAMA AS NAMA_ORI,
                                                                        LTRIM(B.MPG_GELAR_DEPAN||' '||B.MPG_NAMA||' '||B.MPG_GELAR_BELAKANG, ' ') AS NAMA,
                                                                        B.MPG_HANDKEY AS HANDKEY,
                                                                        TO_CHAR(A.DTPK_TANGGAL, 'DD-MM-YYYY') AS TANGGAL,
                                                                        TO_CHAR(A.DTPK_JAM_MASUK, 'DD-MM-YYYY HH24:MI') AS JAM_MASUK,
                                                                        TO_CHAR(A.DTPK_JAM_KELUAR, 'DD-MM-YYYY HH24:MI') AS JAM_KELUAR,
                                                                        CASE WHEN G.RSA_JENIS = '1' THEN RTRIM(TO_CHAR(A.DTPK_PERSEN_PENGURANGAN, 'FM990D99'),  to_char(0, 'D')) ELSE '0' END AS PENGURANG_TERLAMBAT,
                                                                        CASE WHEN G.RSA_JENIS = '1' THEN RTRIM(TO_CHAR(A.DTPK_PERSEN_PENGURANGAN_PC, 'FM990D99'),  to_char(0, 'D')) ELSE '0' END AS PENGURANG_PULANG_CEPAT,
                                                                        CASE WHEN G.RSA_JENIS = '1' THEN RTRIM(TO_CHAR((NVL(A.DTPK_PERSEN_PENGURANGAN,0) + NVL(A.DTPK_PERSEN_PENGURANGAN_PC,0)), 'FM990D99'),  to_char(0, 'D')) ELSE '0' END AS TOTAL_PENGURANG,
                                                                        G.RSA_NAMA AS STATUS_PRESENSI,
                                                                        (
                                                                                CASE WHEN C.TPK_IS_VERIF = '1'
                                                                                THEN 'TELAH DIVERIFIKASI'
                                                                                ELSE
                                                                                'BELUM DIVERIFIKASI'
                                                                                END
                                                                        ) STATUS_VERIF_W,
                                                                        C.TPK_IS_VERIF AS STATUS_VERIF
                                                                        /*,CASE WHEN G.RSA_KODE !='06' AND H.MSMF_KODE IS NOT NULL THEN 1 ELSE 0 END AS DOKTERHADIR*/
                                                        FROM DET_TRANS_PERSONAL_KEHADIRAN A
                                                        INNER JOIN MST_PEGAWAI B ON A.MST_PEGAWAI_MPG_KODE = B.MPG_KODE
                                                        INNER JOIN TRANS_PERSONAL_KEHADIRAN C ON C.TPK_ID = A.TR_PERSNL_KEHDR_TPK_ID
							INNER JOIN (
								SELECT MAX(TUP.TUP_ID) TUP_ID, TUP.MST_PEGAWAI_MPG_KODE
								FROM TRANS_UNIT_PEGAWAI TUP
								WHERE (TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY') <=  TRUNC(NVL(TUP.TUP_TGL_SKAKHIR, SYSDATE)) AND LAST_DAY(TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY')) >= TRUNC(NVL(TUP.TUP_TGL_SKMULAI, SYSDATE)))
								GROUP BY TUP.MST_PEGAWAI_MPG_KODE							
							) MAX_TUP ON MAX_TUP.MST_PEGAWAI_MPG_KODE = B.MPG_KODE
                                                        INNER JOIN TRANS_UNIT_PEGAWAI D ON D.TUP_ID = MAX_TUP.TUP_ID
                                                        INNER JOIN MST_UNIT E ON D.MST_UNIT_MSU_KODE = E.MSU_KODE
                                                        LEFT JOIN MST_UNIT F ON E.MSU_PARENT = F.MSU_KODE
                                                        INNER JOIN REF_STATUS_ABSEN G ON G.RSA_KODE = A.REF_STATUS_ABSEN_RSA_KODE
                                                        LEFT JOIN MST_SMF H ON B.MST_SMF_MSMF_KODE = H.MSMF_KODE
                                                        WHERE   TO_CHAR(A.DTPK_TANGGAL, 'YYYY-MM') = '$tahun-$bulan' /* Edit Periode bulan */
                                                                $addWhere
                                        )
                                        /*WHERE DOKTERHADIR = '0'*/
                                        GROUP BY
                                                BAGIAN,
                                                SUBBAGIAN,
                                                KODE_PEGAWAI,
                                                NIP,
                                                NAMA_ORI,
                                                NAMA
                                        ORDER BY NAMA_ORI
                                        ";
                                break;
                }



                $query = $this->db->query($sql);

                return $query;
        }

}

/* 
 * End of file laporan_pengurang_presensi_model.php
 * Location: /application/modules/sdm/models/mst_pegawai_model.php
 */ 