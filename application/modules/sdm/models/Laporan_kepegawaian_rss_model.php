<?php

class Laporan_kepegawaian_rss_model extends MY_Model {

	public function __construct() {
		parent::__construct();
	}

	public function dbGetData_golongan($inputs) {
        $where = '';
        $where2 = '';
        if(isset($inputs)){
            if(isset($inputs["tahun"])){
                if(!empty($inputs["tahun"])){
                    $where = "AND (TRUNC(NVL(TGP.TGP_TGL_SKMULAI, SYSDATE)) <= LAST_DAY(TO_DATE('".$inputs["bulan"]."-".$inputs["tahun"]."', 'MM-YYYY')))";
                    $where2 = "AND (TRUNC(NVL(TPP.TPENPEG_TGL_PENDIDIKAN, SYSDATE)) <= LAST_DAY(TO_DATE('".$inputs["bulan"]."-".$inputs["tahun"]."', 'MM-YYYY')))";
                }
            }
        }
		$query = $this->db->query("SELECT D3.GOLONGAN AS RGPG_PARENT
            ,SUM(CASE 
                WHEN D3.RSPG_KODE_LAIN = '3' THEN D3.JML
                ELSE 0
            END) AS PNS
            ,SUM(CASE 
                WHEN D3.RSPG_KODE_LAIN = '4' THEN D3.JML
                ELSE 0
            END) AS PPPK
            ,SUM(CASE 
                WHEN D3.RSPG_KODE_LAIN = '6' THEN D3.JML
                ELSE 0
            END) AS BKO
            ,SUM(CASE 
                WHEN D3.RSPG_KODE_LAIN = '20' THEN D3.JML
                ELSE 0
            END) AS BLUT
            ,SUM(CASE 
                WHEN D3.RSPG_KODE_LAIN = '22' THEN D3.JML
                ELSE 0
            END) AS BLUTT
            ,SUM(CASE 
                WHEN D3.RSPG_KODE_LAIN = '25' THEN D3.JML
                ELSE 0
            END) AS DMITRA
            ,SUM(CASE 
                WHEN D3.RSPG_KODE_LAIN = '98' THEN D3.JML
                ELSE 0
            END) AS PKWT
            ,SUM(CASE 
                WHEN D3.RSPG_KODE_LAIN = '7' THEN D3.JML
                ELSE 0
            END) AS OS
            ,SUM(D3.JML) AS SUM_TOTAL
        FROM(
            SELECT COUNT(D2.MPG_KODE) AS JML, D2.GOLONGAN, D2.RJPG_NAMA,D2.RSPG_KODE_LAIN
            FROM(
                SELECT DX.MPG_KODE
                ,CASE 
                    WHEN DX.RGPG_PARENT IS NOT NULL THEN DX.RGPG_PARENT
                    WHEN (DX.RGPG_PARENT IS NULL) AND (DX.RPE_TINGKAT IS NULL) THEN '1'
                    WHEN (DX.RGPG_PARENT IS NULL) AND (DX.RPE_TINGKAT = '0') THEN '1'
                    WHEN (DX.RGPG_PARENT IS NULL) AND (DX.RPE_TINGKAT = '1') THEN '1'
                    WHEN (DX.RGPG_PARENT IS NULL) AND (DX.RPE_TINGKAT = '2') THEN '1'
                    WHEN (DX.RGPG_PARENT IS NULL) AND (DX.RPE_TINGKAT = '3') THEN '1'
                    WHEN (DX.RGPG_PARENT IS NULL) AND (DX.RPE_TINGKAT = '4') THEN '2'
                    WHEN (DX.RGPG_PARENT IS NULL) AND (DX.RPE_TINGKAT = '5') THEN '3'
                    WHEN (DX.RGPG_PARENT IS NULL) AND (DX.RPE_TINGKAT = '6') THEN '3'
                    WHEN (DX.RGPG_PARENT IS NULL) AND (DX.RPE_TINGKAT = '7') THEN '4'
                    ELSE '99'
                END AS GOLONGAN 
                ,DX.RJPG_NAMA, DX.RGPG_PARENT,DX.RPE_TINGKAT, DX.RSPG_KODE_LAIN
                FROM (
                    SELECT MP.MPG_KODE, MP.MPG_NAMA, MP.REF_STATUS_PEG_RSPG_KODE, RSP.RJPG_NAMA
                    ,CASE 
                        WHEN RSP.RSPG_IS_OUTSOURCHING = 1 THEN '7'
                        WHEN RSP.RSPG_KODE_LAIN IS NULL THEN NULL
                        ELSE RSP.RSPG_KODE_LAIN
                    END AS RSPG_KODE_LAIN
                    ,CASE 
                        WHEN (TPP.RGPG_KODE_LAIN >= 10) AND  TPP.RGPG_KODE_LAIN <20 THEN '1'
                        WHEN (TPP.RGPG_KODE_LAIN >= 20) AND  TPP.RGPG_KODE_LAIN <30 THEN '2'
                        WHEN (TPP.RGPG_KODE_LAIN >= 30) AND  TPP.RGPG_KODE_LAIN <40 THEN '3'
                        WHEN (TPP.RGPG_KODE_LAIN >= 40) AND  TPP.RGPG_KODE_LAIN <50 THEN '4'
                        ELSE NULL
                    END AS RGPG_PARENT
                    ,TPP2.RPE_TINGKAT
                    ,TPP2.RPE_NAMA
                    ,TPP.TGP_TGL_SKMULAI 
                    FROM MST_PEGAWAI MP
                    JOIN (
                        SELECT 
                            ROW_NUMBER() OVER (PARTITION BY TGP.MST_PEGAWAI_MPG_KODE ORDER BY TGP.TGP_TGL_SKMULAI desc) RN
                            ,TGP.*
                            ,RGP.RGPG_KODE_LAIN
                        FROM TRANS_GOLONGAN_PEGAWAI TGP
                        JOIN REF_GOLONGAN_PEGAWAI RGP ON RGP.RGPG_KODE = TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE
                        WHERE TGP.TGP_TGL_SKMULAI IS NOT NULL
                        $where
                    ) TPP ON TPP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TPP.RN = 1
                    LEFT JOIN REF_STATUS_PEGAWAI RSP ON MP.REF_STATUS_PEG_RSPG_KODE = RSP.RJPG_KODE
                    LEFT JOIN (
                        SELECT 
                            ROW_NUMBER() OVER (PARTITION BY TPP.MST_PEGAWAI_MPG_KODE ORDER BY RP.RPE_NOURUT DESC) RN
                            ,TPP.*
                            ,RP.RPE_KODE, RP.RPE_NAMA, RP.RPE_NOURUT, RP.RPE_TINGKAT
                        FROM (
                            SELECT TP.*,
                            CASE 
                                WHEN TPENPEG_TGL_IJAZAH IS NOT NULL THEN TPENPEG_TGL_IJAZAH
                                ELSE TPENPEG_SELESAI
                            END AS TPENPEG_TGL_PENDIDIKAN
                            FROM TRANS_PENDIDIKAN_PEGAWAI TP
                        ) TPP
                        JOIN REF_PENDIDIKAN RP ON RP.RPE_KODE = TPP.REF_PENDIDIKAN_RPE_KODE
                        WHERE TPP.TPENPEG_TGL_PENDIDIKAN IS NOT NULL 
                        $where2
                    ) TPP2 ON TPP2.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TPP2.RN = 1
                    ORDER BY MP.MPG_KODE ASC
                ) DX
            )D2
            GROUP BY D2.GOLONGAN, D2.RJPG_NAMA,D2.RSPG_KODE_LAIN
            ORDER BY D2.RJPG_NAMA,D2.RSPG_KODE_LAIN, D2.GOLONGAN ASC
        )D3
        GROUP BY D3.GOLONGAN
        ORDER BY D3.GOLONGAN ASC");
		return $query;
	}

    public function dbGetData_jk($inputs) {
        $where = '';
        if(isset($inputs)){
            if(isset($inputs["tahun"])){
                if(!empty($inputs["tahun"])){
                    $where = "AND (TRUNC(NVL(MP.MPG_LASTUPDATE, SYSDATE)) <= LAST_DAY(TO_DATE('".$inputs["bulan"]."-".$inputs["tahun"]."', 'MM-YYYY')))";
                }
            }
        }
        $query = $this->db->query("SELECT
            SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '3' THEN 1
                ELSE 0
            END) AS PNS
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '4' THEN 1
                ELSE 0
            END) AS PPPK
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '-' THEN 1
                ELSE 0
            END) AS FKUGM
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '-' THEN 1
                ELSE 0
            END) AS FKG
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '6' THEN 1
                ELSE 0
            END) AS BKO
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '20' THEN 1
                ELSE 0
            END) AS BLUT
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '22' THEN 1
                ELSE 0
            END) AS BLUTT
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '25' THEN 1
                ELSE 0
            END) AS DMITRA
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '98' THEN 1
                ELSE 0
            END) AS PKWT
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '7' THEN 1
                ELSE 0
            END) AS OS
            ,COUNT(D1.MPG_KODE) AS SUM_TOTAL
            ,CASE 
                WHEN D1.MPG_JK = 'P' THEN 'Perempuan'
                WHEN D1.MPG_JK = 'L' THEN 'Laki-Laki'
            END AS JK
        FROM(
            SELECT MP.MPG_KODE, MP.MPG_JK
            ,CASE
                WHEN RSP.RSPG_IS_OUTSOURCHING = 1 THEN '7'
                ELSE RSP.RSPG_KODE_LAIN
            END AS RSPG_KODE_LAIN
            ,RSP.RJPG_NAMA
            FROM MST_PEGAWAI MP
            JOIN REF_STATUS_PEGAWAI RSP ON MP.REF_STATUS_PEG_RSPG_KODE = RSP.RJPG_KODE
            WHERE MP.MPG_LASTUPDATE IS NOT NULL
            $where
        )D1
        GROUP BY D1.MPG_JK");
        return $query;
    }


    public function dbGetData_pendidikan($inputs) {
        $where = '';
        if(isset($inputs)){
            if(isset($inputs["tahun"])){
                if(!empty($inputs["tahun"])){
                    $where = "AND (TRUNC(NVL(TPP.TPENPEG_TGL_PENDIDIKAN, SYSDATE)) <= LAST_DAY(TO_DATE('".$inputs["bulan"]."-".$inputs["tahun"]."', 'MM-YYYY')))";
                }
            }
        }
        $query = $this->db->query("SELECT
            SUM(CASE 
                WHEN D2.RSPG_KODE_LAIN = '3' THEN 1
                ELSE 0
            END) AS PNS
            ,SUM(CASE 
                WHEN D2.RSPG_KODE_LAIN = '4' THEN 1
                ELSE 0
            END) AS PPPK
            ,SUM(CASE 
                WHEN D2.RSPG_KODE_LAIN = '-' THEN 1
                ELSE 0
            END) AS FKUGM
            ,SUM(CASE 
                WHEN D2.RSPG_KODE_LAIN = '-' THEN 1
                ELSE 0
            END) AS FKG
            ,SUM(CASE 
                WHEN D2.RSPG_KODE_LAIN = '6' THEN 1
                ELSE 0
            END) AS BKO
            ,SUM(CASE 
                WHEN D2.RSPG_KODE_LAIN = '20' THEN 1
                ELSE 0
            END) AS BLUT
            ,SUM(CASE 
                WHEN D2.RSPG_KODE_LAIN = '22' THEN 1
                ELSE 0
            END) AS BLUTT
            ,SUM(CASE 
                WHEN D2.RSPG_KODE_LAIN = '25' THEN 1
                ELSE 0
            END) AS DMITRA
            ,SUM(CASE 
                WHEN D2.RSPG_KODE_LAIN = '98' THEN 1
                ELSE 0
            END) AS PKWT
            ,SUM(CASE 
                WHEN D2.RSPG_KODE_LAIN = '7' THEN 1
                ELSE 0
            END) AS OS
            ,COUNT(D2.MPG_KODE) AS SUM_TOTAL
            ,D2.RPE_NAMA AS KETERANGAN
            ,D2.RPE_NOURUT AS NO_URUT
            FROM(
                SELECT MP.MPG_KODE, MP.MPG_NAMA, TPP.TPENPEG_NAMA_SEKOLAH, TPP.RPE_KODE, TPP.RPE_NAMA, TPP.RPE_NOURUT, MP.REF_STATUS_PEG_RSPG_KODE
                ,CASE 
                    WHEN RSP.RSPG_IS_OUTSOURCHING = 1 THEN '7'
                    WHEN RSP.RSPG_KODE_LAIN IS NULL THEN NULL
                    ELSE RSP.RSPG_KODE_LAIN
                END AS RSPG_KODE_LAIN
                ,RSP.RJPG_NAMA
                FROM MST_PEGAWAI MP
                JOIN (
                    SELECT 
                        ROW_NUMBER() OVER (PARTITION BY TPP.MST_PEGAWAI_MPG_KODE ORDER BY RP.RPE_NOURUT DESC) RN
                        ,TPP.*
                        ,RP.RPE_KODE, RP.RPE_NAMA, RP.RPE_NOURUT
                    FROM (
                        SELECT TP.*,
                        CASE 
                            WHEN TPENPEG_TGL_IJAZAH IS NOT NULL THEN TPENPEG_TGL_IJAZAH
                            ELSE TPENPEG_SELESAI
                        END AS TPENPEG_TGL_PENDIDIKAN
                        FROM TRANS_PENDIDIKAN_PEGAWAI TP
                    ) TPP
                    JOIN REF_PENDIDIKAN RP ON RP.RPE_KODE = TPP.REF_PENDIDIKAN_RPE_KODE
                    WHERE TPP.TPENPEG_TGL_PENDIDIKAN IS NOT NULL 
                    $where
                ) TPP ON TPP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TPP.RN = 1
                JOIN REF_STATUS_PEGAWAI RSP ON MP.REF_STATUS_PEG_RSPG_KODE = RSP.RJPG_KODE
            )D2
            GROUP BY D2.RPE_KODE, D2.RPE_NAMA, D2.RPE_NOURUT
            ORDER BY D2.RPE_NOURUT ASC");
        return $query;
    }

    public function dbGetData_umur($inputs) {
        $query = $this->db->query("SELECT D4.*, (D4.A + D4.B+D4.C+D4.D+D4.E+D4.F+D4.G+D4.H+D4.I+D4.J) AS TOTAL
        FROM(
            SELECT
                D3.JENIS_KETENAGAKERJAAN
                ,SUM(CASE 
                    WHEN D3.JENIS_UMUR = 'A' THEN D3.JML
                    ELSE 0
                END) AS A
                ,SUM(CASE 
                    WHEN D3.JENIS_UMUR = 'B' THEN D3.JML
                    ELSE 0
                END) AS B
                ,SUM(CASE 
                    WHEN D3.JENIS_UMUR = 'C' THEN D3.JML
                    ELSE 0
                END) AS C
                ,SUM(CASE 
                    WHEN D3.JENIS_UMUR = 'D' THEN D3.JML
                    ELSE 0
                END) AS D
                ,SUM(CASE 
                    WHEN D3.JENIS_UMUR = 'E' THEN D3.JML
                    ELSE 0
                END) AS E
                ,SUM(CASE 
                    WHEN D3.JENIS_UMUR = 'F' THEN D3.JML
                    ELSE 0
                END) AS F
                ,SUM(CASE 
                    WHEN D3.JENIS_UMUR = 'G' THEN D3.JML
                    ELSE 0
                END) AS G
                ,SUM(CASE 
                    WHEN D3.JENIS_UMUR = 'H' THEN D3.JML
                    ELSE 0
                END) AS H
                ,SUM(CASE 
                    WHEN D3.JENIS_UMUR = 'I' THEN D3.JML
                    ELSE 0
                END) AS I
                ,SUM(CASE 
                    WHEN D3.JENIS_UMUR = 'J' THEN D3.JML
                    ELSE 0
                END) AS J
            FROM(
                SELECT COUNT(D2.MPG_KODE) AS JML, D2.JENIS_UMUR, D2.JENIS_KETENAGAKERJAAN, D2.RJKTK_KEL_KETENAGAKERJAAN
                FROM(
                    SELECT D1.*
                    ,CASE 
                        WHEN D1.RJKTK_KEL_KETENAGAKERJAAN = '1' THEN 'Non Medis'
                        WHEN D1.RJKTK_KEL_KETENAGAKERJAAN = '2' THEN 'Penunjang Medis'
                        WHEN D1.RJKTK_KEL_KETENAGAKERJAAN = '3' THEN 'Perawat dan Bidan'
                        WHEN D1.RJKTK_KEL_KETENAGAKERJAAN = '4' THEN 'Dokter Gigi'
                        WHEN D1.RJKTK_KEL_KETENAGAKERJAAN = '5' THEN 'Dokter Gigi Spesialis'
                        WHEN D1.RJKTK_KEL_KETENAGAKERJAAN = '6' THEN 'Dokter spesialis'
                        WHEN D1.RJKTK_KEL_KETENAGAKERJAAN = '7' THEN 'Dokter Sub Spesialis (Konsultan)'
                        WHEN D1.RJKTK_KEL_KETENAGAKERJAAN = '8' THEN 'Dokter Umum'
                        ELSE 'Lain'
                    END AS JENIS_KETENAGAKERJAAN
                    ,CASE 
                        WHEN D1.UMUR <= 20 THEN 'A'
                        WHEN (D1.UMUR >= 21) AND (D1.UMUR <=25) THEN 'B'
                        WHEN (D1.UMUR >= 26) AND (D1.UMUR <=30) THEN 'C'
                        WHEN (D1.UMUR >= 31) AND (D1.UMUR <=35) THEN 'D'
                        WHEN (D1.UMUR >= 36) AND (D1.UMUR <=40) THEN 'E'
                        WHEN (D1.UMUR >= 41) AND (D1.UMUR <=45) THEN 'F'
                        WHEN (D1.UMUR >= 46) AND (D1.UMUR <=50) THEN 'G'
                        WHEN (D1.UMUR >= 51) AND (D1.UMUR <=55) THEN 'H'
                        WHEN (D1.UMUR >= 56) AND (D1.UMUR <=60) THEN 'I'
                        WHEN D1.UMUR > 60 THEN 'J'
                    END AS JENIS_UMUR
                    FROM(
                        SELECT MP.MPG_KODE, MP.MPG_TGL_LAHIR, FLOOR((TO_DATE('".$inputs["bulan"]."-".$inputs["tahun"]."', 'MM-YYYY') - MP.MPG_TGL_LAHIR)/365) AS UMUR, TO_CHAR(MP.MPG_LASTUPDATE, 'MM-YYYY') AS TGL_CARI
                        ,TK.REF_JNS_TNGKRJ_RJKTK_KODE, TK.RJKTK_NAMA, TK.RJKTK_KEL_KETENAGAKERJAAN
                        FROM MST_PEGAWAI MP 
                        JOIN (
                            SELECT 
                                ROW_NUMBER() OVER (PARTITION BY TK.MST_PEG_MPG_KODE ORDER BY TK.TKTK_TGL_AWAL DESC) RN
                                ,TK.REF_JNS_TNGKRJ_RJKTK_KODE, TK.MST_PEG_MPG_KODE
                                ,RJK.*
                            FROM TRANS_KETENAGAKERJAAN TK
                            JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
                            WHERE TK.TKTK_TGL_AWAL IS NOT NULL 
                            AND ( LAST_DAY(TO_DATE('".$inputs["bulan"]."-".$inputs["tahun"]."', 'MM-YYYY')) BETWEEN TRUNC(NVL(TK.TKTK_TGL_AWAL, SYSDATE)) AND TRUNC(NVL(TK.TKTK_TGL_AKHIR, SYSDATE)) )
                        ) TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.RN = 1
                        WHERE MP.MPG_TGL_LAHIR IS NOT NULL
                    )D1
                )D2
                GROUP BY D2.JENIS_UMUR, D2.JENIS_KETENAGAKERJAAN, D2.RJKTK_KEL_KETENAGAKERJAAN
                ORDER BY D2.RJKTK_KEL_KETENAGAKERJAAN, D2.JENIS_UMUR
            )D3
            GROUP BY JENIS_KETENAGAKERJAAN
        )D4
        ORDER BY D4.JENIS_KETENAGAKERJAAN ASC");
        return $query;
    }


    public function dbGetData_jabatan($inputs, $kd_unit) {
        $label = '';
        $where = '';
        $where_kd_unit = '';
        if(isset($inputs)){
            if(isset($inputs["tahun"])){
                if(!empty($inputs["tahun"])){
                    $where = "AND (TRUNC(NVL(TJSP.TJSPEG_TGL_SKMULAI, SYSDATE)) <= LAST_DAY(TO_DATE('".$inputs["bulan"]."-".$inputs["tahun"]."', 'MM-YYYY')))";
                }
            }
           
        }
        if(isset($inputs)){
            if(!empty($kd_unit["kode"])){
                $where_kd_unit = "AND TJSP.MST_UNIT_MSU_KODE ='".$kd_unit['kode']."'";
            }

            if(!empty($kd_unit["label"])){
                $label = $kd_unit["label"];
            }
        }
        $query = $this->db->query("SELECT '".$label."' AS NO_URUT, D1.RJJABS_NAMA AS LABEL_NAMA
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '3' THEN 1
                ELSE 0
            END) AS PNS
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '4' THEN 1
                ELSE 0
            END) AS PPPK
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '-' THEN 1
                ELSE 0
            END) AS FKUGM
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '-' THEN 1
                ELSE 0
            END) AS FKG
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '6' THEN 1
                ELSE 0
            END) AS BKO
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '20' THEN 1
                ELSE 0
            END) AS BLUT
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '22' THEN 1
                ELSE 0
            END) AS BLUTT
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '25' THEN 1
                ELSE 0
            END) AS DMITRA
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '98' THEN 1
                ELSE 0
            END) AS PKWT
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '7' THEN 1
                ELSE 0
            END) AS OS
            ,COUNT(D1.MPG_KODE) AS SUM_TOTAL
            FROM (
                SELECT
                TJSP.RJJABS_NAMA
                ,MU.MSU_PARENT
                ,MU.MSU_NAMA
                ,TJSP.RJJABS_KATEGORI_JAB
                ,CASE 
                    WHEN TJSP.RJJABS_KATEGORI_JAB = 1 THEN 'Direktur Utama'
                    WHEN TJSP.RJJABS_KATEGORI_JAB = 2 THEN 'Direktur'
                    WHEN TJSP.RJJABS_KATEGORI_JAB = 3 THEN 'Kabag/KaInstalasi'
                    WHEN TJSP.RJJABS_KATEGORI_JAB = 4 THEN 'Kasubag'
                    WHEN TJSP.RJJABS_KATEGORI_JAB = 5 THEN 'PJ'
                    ELSE NULL
                END AS RJJABS_KATEGORI_JAB
                ,MP.MPG_NAMA
                ,MP.MPG_KODE
                ,CASE 
                    WHEN RSP.RSPG_IS_OUTSOURCHING = 1 THEN '7'
                    WHEN RSP.RSPG_KODE_LAIN IS NULL THEN NULL
                    ELSE RSP.RSPG_KODE_LAIN
                END AS RSPG_KODE_LAIN
                ,TJSP.TJSPEG_TGL_SKMULAI
                FROM MST_PEGAWAI MP
                JOIN (
                    SELECT 
                        ROW_NUMBER() OVER (PARTITION BY TJSP.MST_PEGAWAI_MPG_KODE ORDER BY TJSP.TJSPEG_TGL_SKMULAI DESC) RN
                        ,TJSP.*
                        ,FJJS.*
                    FROM TRANS_JAB_STRUK_PEG TJSP
                    JOIN REF_JENIS_JAB_STRUKTURAL FJJS ON FJJS.RJJABS_KODE = TJSP.REF_JNS_JB_STR_RJJABS_KODE
                    WHERE TJSP.TJSPEG_TGL_SKMULAI IS NOT NULL
                    AND TJSP.TJSPEG_ISAKTIF = '1'
                    $where_kd_unit
                    $where
                ) TJSP ON TJSP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TJSP.RN = 1
                JOIN MST_UNIT MU ON MU.MSU_KODE = TJSP.MST_UNIT_MSU_KODE
                JOIN REF_STATUS_PEGAWAI RSP ON MP.REF_STATUS_PEG_RSPG_KODE = RSP.RJPG_KODE
                ORDER BY TJSP.TJSPEG_TGL_SKMULAI DESC
            )D1
            GROUP BY D1.RJJABS_NAMA");
        return $query;
    }


    public function dbGetData_jabatan_medis($inputs, $kd_unit) {
        $label = '';
        $where = '';
        $where_kd_unit = '';
        if(isset($inputs)){
            if(isset($inputs["tahun"])){
                if(!empty($inputs["tahun"])){
                    // $where .= "AND ( LAST_DAY(TO_DATE('".$inputs["bulan"]."-".$inputs["tahun"]."', 'MM-YYYY')) BETWEEN TRUNC(NVL(TK.TKTK_TGL_AWAL, SYSDATE)) AND TRUNC(NVL(TK.TKTK_TGL_AKHIR, SYSDATE)) )";
                    $where .= "AND TK.TKTK_ISAKTIF = '1'";
                }
            }
        }
        if(isset($kd_unit)){
            if(!empty($kd_unit["label"])){
                $label = $kd_unit["label"];
            }
            if(!empty($kd_unit["smf"])){
                $where .= "AND TK.MST_SMF_MSMF_KODE = '".$kd_unit['smf']."'";
            }
            if(!empty($kd_unit["smf_sub"])){
                $where_kd_unit .= "AND TK.MST_SUB_SMF_MSSMF_KODE  = '".$kd_unit['smf_sub']."'";
            }
            if(!empty($kd_unit["kd_spesialisasi"])){
                $where_kd_unit .= " AND TK.REF_SPESIALIS_RPPS_KODE  = '".$kd_unit['kd_spesialisasi']."'";
            }
            if(!empty($kd_unit["jenis"])){
                // $where_kd_unit .= "AND TK.REF_JNS_TNGKRJ_RJKTK_KODE  = '".$kd_unit['jenis']."'";
                $ar_data = explode("|",$kd_unit['jenis']);
                foreach ($ar_data as $value) {
                    $where_kd_unit .= "AND TK.REF_JNS_TNGKRJ_RJKTK_KODE  = '".$value."' ";
                }
            }
            if(!empty($kd_unit["add_query"])){
                $where_kd_unit .= " ".$kd_unit["add_query"]." ";
            }
        }
        $query = $this->db->query("SELECT '".$label."' AS NO_URUT, D1.LABEL_NAMA
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '3' THEN 1
            ELSE 0
        END) AS PNS
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '4' THEN 1
            ELSE 0
        END) AS PPPK
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '-' THEN 1
            ELSE 0
        END) AS FKUGM
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '-' THEN 1
            ELSE 0
        END) AS FKG
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '6' THEN 1
            ELSE 0
        END) AS BKO
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '20' THEN 1
            ELSE 0
        END) AS BLUT
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '22' THEN 1
            ELSE 0
        END) AS BLUTT
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '25' THEN 1
            ELSE 0
        END) AS DMITRA
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '98' THEN 1
            ELSE 0
        END) AS PKWT
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '7' THEN 1
            ELSE 0
        END) AS OS
        ,SUM(CASE
            WHEN D1.RSPG_KODE_LAIN = '3' THEN 1
            WHEN D1.RSPG_KODE_LAIN = '4' THEN 1
            WHEN D1.RSPG_KODE_LAIN = '6' THEN 1
            WHEN D1.RSPG_KODE_LAIN = '20' THEN 1
            WHEN D1.RSPG_KODE_LAIN = '22' THEN 1
            WHEN D1.RSPG_KODE_LAIN = '25' THEN 1
            WHEN D1.RSPG_KODE_LAIN = '98' THEN 1
            WHEN D1.RSPG_KODE_LAIN = '7' THEN 1
            ELSE 0
        END) AS SUM_TOTAL
        FROM (
            SELECT
            TK.REF_JNS_TNGKRJ_RJKTK_KODE
            ,CONCAT(TK.RJKTK_NAMA, TK.SPESIALIS_TEXT) AS LABEL_NAMA
            ,TK.RJKTK_NAMA
            ,TK.SPESIALIS_KODE
            ,TK.SPESIALIS_TEXT
            ,MP.MPG_NAMA
            ,MP.MPG_KODE
           ,CASE 
                WHEN RSP.RSPG_IS_OUTSOURCHING = 1 THEN '7'
                WHEN RSP.RSPG_KODE_LAIN IS NULL THEN NULL
                ELSE RSP.RSPG_KODE_LAIN
            END AS RSPG_KODE_LAIN
            ,TK.TKTK_TGL_AWAL
            ,TK.TKTK_TGL_AKHIR
            FROM MST_PEGAWAI MP
            JOIN (
                SELECT 
                    ROW_NUMBER() OVER (PARTITION BY TK.MST_PEG_MPG_KODE ORDER BY TK.TKTK_TGL_AWAL DESC) RN
                    ,TK.MST_PEG_MPG_KODE
                    ,TK.REF_JNS_TNGKRJ_RJKTK_KODE
                    ,RJK.RJKTK_NAMA
                    ,RJK.RJKTK_TIPE
                    ,TK.REF_JNS_KONS_RJKONS_KODE
                    ,RJKONS.RJKONS_NAMA
                    ,TO_CHAR(TK.TKTK_TGL_AWAL, 'DD-MM-YYYY') AS TKTK_TGL_AWAL
                    ,TO_CHAR(TK.TKTK_TGL_AWAL, 'YYYY-MM-DD') AS TKTK_TGL_AWAL_ORDER
                    ,TO_CHAR(TK.TKTK_TGL_AKHIR, 'DD-MM-YYYY') AS TKTK_TGL_AKHIR
                    ,TK.REF_SPESIALIS_RPPS_KODE AS SPESIALIS_KODE
                    ,CONCAT(' ', RPPS.RPPS_NAMA) AS SPESIALIS_TEXT
                    ,TK.MST_SMF_MSMF_KODE AS SMF_KODE
                    ,MS.MSMF_NAMA AS SMF_TEXT
                    ,TK.MST_SUB_SMF_MSSMF_KODE AS SUB_SMF_KODE
                    ,MSUBS.MSSMF_NAMA AS SUB_SMF_TEXT
                    ,TK.TKTK_ISAKTIF AS STATUS_AKTIF
                FROM TRANS_KETENAGAKERJAAN TK
                LEFT JOIN MST_SUB_SMF MSUBS ON MSUBS.MSSMF_KODE = TK.MST_SUB_SMF_MSSMF_KODE
                LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = TK.MST_SMF_MSMF_KODE
                LEFT JOIN REF_SPESIALIS RPPS ON RPPS.RPPS_KODE = TK.REF_SPESIALIS_RPPS_KODE
                LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON TK.REF_JNS_TNGKRJ_RJKTK_KODE = RJK.RJKTK_KODE
                LEFT JOIN REF_JENIS_KONSULEN RJKONS ON TK.REF_JNS_KONS_RJKONS_KODE = RJKONS.RJKONS_KODE
                WHERE TK.TKTK_TGL_AWAL IS NOT NULL
                $where
                $where_kd_unit
            ) TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.RN = 1
            JOIN REF_STATUS_PEGAWAI RSP ON MP.REF_STATUS_PEG_RSPG_KODE = RSP.RJPG_KODE
        )D1
        GROUP BY D1.LABEL_NAMA");
        return $query;
    }

    public function dbGetData_jabatan_medis2($inputs, $kd_unit) {
        $label = '';
        $where = '';
        $where_kd_unit = '';
        if(isset($inputs)){
            if(isset($inputs["tahun"])){
                if(!empty($inputs["tahun"])){
                    // $where = "AND ( LAST_DAY(TO_DATE('".$inputs["bulan"]."-".$inputs["tahun"]."', 'MM-YYYY')) BETWEEN TRUNC(NVL(TSPD.TSPD_TGL_AWAL, SYSDATE)) AND TRUNC(NVL(TSPD.TSPD_TGL_AKHIR, SYSDATE)) )";
                }
            }
        }
        if(isset($kd_unit)){
            if(!empty($kd_unit["label"])){
                $label = $kd_unit["label"];
            }

            if(!empty($kd_unit["smf"])){
                $where_kd_unit .= "AND TSPD.MST_SMF_MSMF_KODE = '".$kd_unit['smf']."'";
            }
            if(!empty($kd_unit["smf_sub"])){
                $where_kd_unit .= "AND TSPD.MST_SUB_SMF_MSSMF_KODE = '".$kd_unit['smf_sub']."'";
            }

            if(!empty($kd_unit["parent"])){
                if($kd_unit["parent"]){
                    $where_kd_unit .= "AND TSPD.REF_SPESIALIS_RPPS_KODE = '".$kd_unit['kd_spesialisasi']."'";
                }else{
                    $where_kd_unit .= "AND RS.RPPS_PARENT = '".$kd_unit['kd_spesialisasi']."'";
                }
            }
            if(!empty($kd_unit["label_text"])){
                $label = $kd_unit["label_text"]." ";
            }
        }
        $query = $this->db->query("SELECT '".$label."' AS NO_URUT, CONCAT('".$label."', D1.RJJABS_NAMA) AS LABEL_NAMA
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '3' THEN 1
                ELSE 0
            END) AS PNS
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '4' THEN 1
                ELSE 0
            END) AS PPPK
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '-' THEN 1
                ELSE 0
            END) AS FKUGM
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '-' THEN 1
                ELSE 0
            END) AS FKG
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '6' THEN 1
                ELSE 0
            END) AS BKO
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '20' THEN 1
                ELSE 0
            END) AS BLUT
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '22' THEN 1
                ELSE 0
            END) AS BLUTT
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '25' THEN 1
                ELSE 0
            END) AS DMITRA
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '98' THEN 1
                ELSE 0
            END) AS PKWT
            ,SUM(CASE 
                WHEN D1.RSPG_KODE_LAIN = '7' THEN 1
                ELSE 0
            END) AS OS
            ,SUM(CASE
                WHEN D1.RSPG_KODE_LAIN = '3' THEN 1
                WHEN D1.RSPG_KODE_LAIN = '4' THEN 1
                WHEN D1.RSPG_KODE_LAIN = '6' THEN 1
                WHEN D1.RSPG_KODE_LAIN = '20' THEN 1
                WHEN D1.RSPG_KODE_LAIN = '22' THEN 1
                WHEN D1.RSPG_KODE_LAIN = '25' THEN 1
                WHEN D1.RSPG_KODE_LAIN = '98' THEN 1
                WHEN D1.RSPG_KODE_LAIN = '7' THEN 1
                ELSE 0
            END) AS SUM_TOTAL
            FROM (
                    SELECT
                    TJSP.SUB_SMF_KODE
                    ,TJSP.SUB_SMF_TEXT AS RJJABS_NAMA
                    ,TJSP.STATUS_AKTIF
                    ,MP.MPG_NAMA
                    ,MP.MPG_KODE
                ,CASE 
                        WHEN RSP.RSPG_IS_OUTSOURCHING = 1 THEN '7'
                        WHEN RSP.RSPG_KODE_LAIN IS NULL THEN NULL
                        ELSE RSP.RSPG_KODE_LAIN
                    END AS RSPG_KODE_LAIN
                    ,TJSP.TKTK_TGL_AWAL
                    ,TJSP.TKTK_TGL_AKHIR
                    FROM MST_PEGAWAI MP
                    JOIN (
                        SELECT 
                            ROW_NUMBER() OVER (PARTITION BY TSPD.MST_PEGAWAI_MPG_KODE ORDER BY TSPD.TSPD_TGL_AWAL DESC) RN
                            ,TSPD.*
                            ,TO_CHAR(TSPD.TSPD_TGL_AWAL, 'DD-MM-YYYY') AS TKTK_TGL_AWAL
                            ,TO_CHAR(TSPD.TSPD_TGL_AWAL, 'YYYY-MM-DD') AS TKTK_TGL_AWAL_ORDER
                            ,TO_CHAR(TSPD.TSPD_TGL_AKHIR, 'DD-MM-YYYY') AS TKTK_TGL_AKHIR
                            ,TSPD.REF_SPESIALIS_RPPS_KODE AS SPESIALIS_KODE
                            ,RS.RPPS_NAMA AS SPESIALIS_TEXT
                            ,MSMF_KODE AS SMF_KODE
                            ,MS.MSMF_NAMA AS SMF_TEXT
                            ,MSS.MSSMF_KODE AS SUB_SMF_KODE
                            ,MSS.MSSMF_NAMA AS SUB_SMF_TEXT
                            ,TSPD_IS_AKTIF AS STATUS_AKTIF
                        FROM TRANS_SPK_DOKTER TSPD
                        LEFT JOIN REF_SPESIALIS RS ON RS.RPPS_KODE = TSPD.REF_SPESIALIS_RPPS_KODE
                        LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = TSPD.MST_SMF_MSMF_KODE
                        LEFT JOIN MST_SUB_SMF MSS ON MSS.MSSMF_KODE = TSPD.MST_SUB_SMF_MSSMF_KODE
                        WHERE TSPD.TSPD_TGL_AWAL IS NOT NULL
                        --AND TSPD.TSPD_IS_AKTIF = '1'
                        $where_kd_unit
                        $where
                    ) TJSP ON TJSP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TJSP.RN = 1
                    JOIN REF_STATUS_PEGAWAI RSP ON MP.REF_STATUS_PEG_RSPG_KODE = RSP.RJPG_KODE
            )D1
            GROUP BY D1.RJJABS_NAMA");
            $query = $this->db->getLastQuery();
            echo $query;
        return $query;
    }


    public function dbGetData_jabatan_perawat($inputs, $kd_unit) {
        $label = '';
        $where = '';
        $where_kd_unit = '';
        if(isset($inputs)){
            if(isset($inputs["tahun"])){
                if(!empty($inputs["tahun"])){
                    // $where .= "AND ( LAST_DAY(TO_DATE('".$inputs["bulan"]."-".$inputs["tahun"]."', 'MM-YYYY')) BETWEEN TRUNC(NVL(TK.TKTK_TGL_AWAL, SYSDATE)) AND TRUNC(NVL(TK.TKTK_TGL_AKHIR, SYSDATE)) )";
                    $where .= "AND TK.TKTK_ISAKTIF = '1'";
                }
            }
        }
        if(isset($kd_unit)){
            if(!empty($kd_unit["label"])){
                $label = $kd_unit["label"];
            }
            if(!empty($kd_unit["smf"])){
                $where .= "AND TK.MST_SMF_MSMF_KODE = '".$kd_unit['smf']."'";
            }
            if(!empty($kd_unit["smf_sub"])){
                $where_kd_unit .= "AND TK.MST_SUB_SMF_MSSMF_KODE  = '".$kd_unit['smf_sub']."'";
            }
            if(!empty($kd_unit["kd_spesialisasi"])){
                $where_kd_unit .= " AND TK.REF_SPESIALIS_RPPS_KODE  = '".$kd_unit['kd_spesialisasi']."'";
            }
            if(!empty($kd_unit["jenis"])){
                $where_kd_unit .= "AND TK.REF_JNS_TNGKRJ_RJKTK_KODE  = '".$kd_unit['jenis']."'";
            }
        }
        $query = $this->db->query("SELECT '".$label."' AS NO_URUT, D1.LABEL_NAMA
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '3' THEN 1
            ELSE 0
        END) AS PNS
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '4' THEN 1
            ELSE 0
        END) AS PPPK
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '-' THEN 1
            ELSE 0
        END) AS FKUGM
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '-' THEN 1
            ELSE 0
        END) AS FKG
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '6' THEN 1
            ELSE 0
        END) AS BKO
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '20' THEN 1
            ELSE 0
        END) AS BLUT
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '22' THEN 1
            ELSE 0
        END) AS BLUTT
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '25' THEN 1
            ELSE 0
        END) AS DMITRA
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '98' THEN 1
            ELSE 0
        END) AS PKWT
        ,SUM(CASE 
            WHEN D1.RSPG_KODE_LAIN = '7' THEN 1
            ELSE 0
        END) AS OS
        ,SUM(CASE
            WHEN D1.RSPG_KODE_LAIN = '3' THEN 1
            WHEN D1.RSPG_KODE_LAIN = '4' THEN 1
            WHEN D1.RSPG_KODE_LAIN = '6' THEN 1
            WHEN D1.RSPG_KODE_LAIN = '20' THEN 1
            WHEN D1.RSPG_KODE_LAIN = '22' THEN 1
            WHEN D1.RSPG_KODE_LAIN = '25' THEN 1
            WHEN D1.RSPG_KODE_LAIN = '98' THEN 1
            WHEN D1.RSPG_KODE_LAIN = '7' THEN 1
            ELSE 0
        END) AS SUM_TOTAL
        FROM (
            SELECT
            TK.REF_JNS_TNGKRJ_RJKTK_KODE
            ,CONCAT(TK.RJKTK_NAMA, TK.SPESIALIS_TEXT) AS LABEL_NAMA
            ,TK.RJKTK_NAMA
            ,TK.SPESIALIS_KODE
            ,TK.SPESIALIS_TEXT
            ,MP.MPG_NAMA
            ,MP.MPG_KODE
           ,CASE 
                WHEN RSP.RSPG_IS_OUTSOURCHING = 1 THEN '7'
                WHEN RSP.RSPG_KODE_LAIN IS NULL THEN NULL
                ELSE RSP.RSPG_KODE_LAIN
            END AS RSPG_KODE_LAIN
            ,TK.TKTK_TGL_AWAL
            ,TK.TKTK_TGL_AKHIR
            FROM MST_PEGAWAI MP
            JOIN (
                SELECT 
                    ROW_NUMBER() OVER (PARTITION BY TK.MST_PEG_MPG_KODE ORDER BY TK.TKTK_TGL_AWAL DESC) RN
                    ,TK.MST_PEG_MPG_KODE
                    ,TK.REF_JNS_TNGKRJ_RJKTK_KODE
                    ,RJK.RJKTK_NAMA
                    ,RJK.RJKTK_TIPE
                    ,TK.REF_JNS_KONS_RJKONS_KODE
                    ,RJKONS.RJKONS_NAMA
                    ,TO_CHAR(TK.TKTK_TGL_AWAL, 'DD-MM-YYYY') AS TKTK_TGL_AWAL
                    ,TO_CHAR(TK.TKTK_TGL_AWAL, 'YYYY-MM-DD') AS TKTK_TGL_AWAL_ORDER
                    ,TO_CHAR(TK.TKTK_TGL_AKHIR, 'DD-MM-YYYY') AS TKTK_TGL_AKHIR
                    ,TK.REF_SPESIALIS_RPPS_KODE AS SPESIALIS_KODE
                    ,CONCAT(' ', RPPS.RPPS_NAMA) AS SPESIALIS_TEXT
                    ,TK.MST_SMF_MSMF_KODE AS SMF_KODE
                    ,MS.MSMF_NAMA AS SMF_TEXT
                    ,TK.MST_SUB_SMF_MSSMF_KODE AS SUB_SMF_KODE
                    ,MSUBS.MSSMF_NAMA AS SUB_SMF_TEXT
                    ,TK.TKTK_ISAKTIF AS STATUS_AKTIF
                FROM TRANS_KETENAGAKERJAAN TK
                LEFT JOIN MST_SUB_SMF MSUBS ON MSUBS.MSSMF_KODE = TK.MST_SUB_SMF_MSSMF_KODE
                LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = TK.MST_SMF_MSMF_KODE
                LEFT JOIN REF_SPESIALIS RPPS ON RPPS.RPPS_KODE = TK.REF_SPESIALIS_RPPS_KODE
                LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON TK.REF_JNS_TNGKRJ_RJKTK_KODE = RJK.RJKTK_KODE
                LEFT JOIN REF_JENIS_KONSULEN RJKONS ON TK.REF_JNS_KONS_RJKONS_KODE = RJKONS.RJKONS_KODE
                WHERE TK.TKTK_TGL_AWAL IS NOT NULL
                $where
                $where_kd_unit
            ) TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.RN = 1
            JOIN REF_STATUS_PEGAWAI RSP ON MP.REF_STATUS_PEG_RSPG_KODE = RSP.RJPG_KODE
        )D1
        GROUP BY D1.LABEL_NAMA");
        return $query;
    }

}

/*
 * End of file setting_mesin_presensi_model.php
 * Location: /application/modules/models/
 */