<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Approval_kredensial_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}

    // ==================================================================
    // START SDM - KRIDENSIAL
    // ==================================================================
    function m_loadData_sdm($post = array()) {
        $where = '';
        $caseTipeMitra = " ,'' AS TIPE_MITRA ";
        if(isset($post['statusDisetujui'])){
            if(!empty($post['statusDisetujui'])){
                if($post['statusDisetujui'] != '99'){
                    $where = " AND TPE.TPE_APPROVAL_SDM = '".$post['statusDisetujui']."'";
                }
            }
        }
        if(isset($post['tipePeriode'])){
            if($post['tipePeriode'] == 'bulan'){
                $where .= " AND TO_CHAR(TPE.TPE_TANGGAL_PENGAJUAN,'MM-YYYY') = '".$post['bulanCariDataRiwayatusulan']."-".$post['tahunCariDataRiwayatusulan']."'";
            }else if($post['tipePeriode'] == 'tanggal'){
                $where .= " AND TRUNC(TPE.TPE_TANGGAL_PENGAJUAN) BETWEEN to_date('".$post['tanggalAwal']."','DD-MM-YYYY') AND TO_DATE('".$post['tanggalAkhir']. "','DD-MM-YYYY') ";
            }else if($post['tipePeriode'] == 'rencana'){
                $where .= " AND TJEP.TJEP_TGL_RENCANA_EKREDENSIAL BETWEEN to_date('".$post['tanggalAwalRencana']." 00:00:00','DD-MM-YYYY HH24:MI:SS') AND TO_DATE('".$post['tanggalAkhirRencana']. " 23:59:59','DD-MM-YYYY HH24:MI:SS') ";
            }
        }
        // adds
        if(isset($post['satkerCariDataRiwayatUsulan'])){
            if($post['satkerCariDataRiwayatUsulan'] != '00'){
                $satker = implode("','", $post['satkerCariDataRiwayatUsulan']);
                $where .= " AND TPE.MST_UNIT_MSU_KODE_TERAKHIR IN ('".$satker."')";
            }
        }
        if(isset($post['pegawai'])){
            if(!empty($post['pegawai'])){
                $where .= " AND TPE.MST_PEGAWAI_MPG_KODE = '".$post['pegawai']."'";
            }
        }
        if(!empty($post['id_elpage'])){
            // $where .= " AND TPE.TPE_IS_FINAL_PENGAJUAN = '1'";
            if($post['id_elpage'] == 'tim'){
                $where .= " AND TPE.TPE_APPROVAL_SDM = '1'";
                $where .= " AND TBL_MITRA.QTY_BELUM_APPROVE = 0";
                $where .= " AND TJEP.TJEP_ID IS NOT NULL";
                //$where .= " AND TBL_ANGGOTA.QTY_BELUM_APPROVE = 0";
            } else if ($post['id_elpage'] == 'anggota'){
                $where .= " AND TPE.TPE_APPROVAL_SDM = '1'";
                $where .= " AND TBL_MITRA.QTY_BELUM_APPROVE = 0";
                $where .= " AND TJEP.TJEP_ID IS NOT NULL";
                $caseTipeMitra = " ,CASE 
                                        WHEN MUP.MST_PEG_MPG_KODE IN (
                                            SELECT TTEP.MST_PEGAWAI_MPG_KODE 
                                            FROM TRANS_TIM_EKREDENSIAL_PEG TTEP
                                            WHERE TRANS_JADWAL_EKRED_PEG_TJEP_ID = TJEP.TJEP_ID
                                        ) THEN 'anggota' 
                                        END AS TIPE_MITRA ";
                if (empty($post['isadmin'])) {
                    $where .= " AND MUP.MST_PEG_MPG_KODE IN (
                                    SELECT TTEP_PEG.MST_PEGAWAI_MPG_KODE
                                    FROM TRANS_TIM_EKREDENSIAL_PEG TTEP_PEG
                                    WHERE TTEP_PEG.TRANS_JADWAL_EKRED_PEG_TJEP_ID = TJEP.TJEP_ID
                                )";
                }
            } else if($post['id_elpage'] == 'jadwal'){
                $where .= " AND TPE.TPE_APPROVAL_SDM = '1'";
                $where .= " AND TBL_MITRA.QTY_BELUM_APPROVE = 0";
            } else if($post['id_elpage'] == 'mitra'){
                $where .= " AND TPE.TPE_IS_PERLU_MITRA_BESTARI = '1'";
                $caseTipeMitra = " ,CASE 
                                        WHEN MUP.MST_PEG_MPG_KODE = TPE.MST_PEG_MPG_KODE_MITRA_BEST THEN 'mitra_1'
                                        WHEN MUP.MST_PEG_MPG_KODE = TPE.MST_PEG_MPG_KODE_MITRA_BEST_2 THEN 'mitra_2'
                                        END AS TIPE_MITRA ";
                if (empty($post['isadmin'])) {
                    $where .= " AND (MUP.MST_PEG_MPG_KODE = TPE.MST_PEG_MPG_KODE_MITRA_BEST OR MUP.MST_PEG_MPG_KODE = TPE.MST_PEG_MPG_KODE_MITRA_BEST_2)";
                }  
            } else if($post['id_elpage'] == 'kirim'){
                $where .= " AND TPE.TPE_APPROVAL_SDM = '1'";
                $where .= " AND TBL_MITRA.QTY_BELUM_APPROVE = 0";
                $where .= " AND TJEP.TJEP_ID IS NOT NULL";
                $where .= " AND TPE.TPE_APPROVAL_TIM = '1'";
                $where .= " AND TPE.TPE_IS_PENGAJUAN_SK_SDM = '0'";
            }
        }
        if(!empty($post['id_pengajuan'])){
             $where .= " AND RTRIM(TPE.TPE_ID) = '".$post['id_pengajuan']."'";
        }
        $sql = "SELECT RTRIM(TPE.TPE_ID) AS TPE_ID
        ,TO_CHAR(TPE.TPE_TANGGAL_PENGAJUAN,'DD-MM-YYYY') AS TANGGAL_PENGAJUAN
        ,MP.MPG_NIP
        ,MP.MPG_GELAR_DEPAN || ' ' || INITCAP(MP.MPG_NAMA) || ' ' || MP.MPG_GELAR_BELAKANG AS NAMA_PEGAWAI
        ,MU.MSU_NAMA AS MSU_NAMA
        ,CASE
            WHEN TPE.TPE_JENIS_PEGAWAI_PENGAJUAN = '1' THEN 'Pengajuan Kredensial'
            WHEN TPE.TPE_JENIS_PEGAWAI_PENGAJUAN = '2' THEN 'Pengajuan rekredensial perubahan kewenangan klinis'
            WHEN TPE.TPE_JENIS_PEGAWAI_PENGAJUAN = '3' THEN 'pengajuan rekredensial'
            ELSE '-'
        END AS JENIS_PENGAJUAN
        ,TPE.TPE_STATUS_VERIF_BERKAS AS STATUS_VERIF_BERKAS
        ,TPE.TPE_APPROVAL_SDM AS SDM_APPROVAL
        ,TO_CHAR(TPE.TPE_TANGGAL_APPROVAL_SDM,'DD-MM-YYYY') AS SDM_TGL
        ,PSDM.MPG_NAMA AS SDM_NAMA
        ,TPE.TPE_APPROVAL_TIM AS TIM_APPROVAL
        ,TO_CHAR(TPE.TPE_TANGGAL_APPROVAL_TIM,'DD-MM-YYYY') AS TIM_TGL
        ,PTIM.MPG_NAMA AS TIM_NAMA        
        ,TPE.TPE_NO_SK_DIREKTUR AS DIREKT_NOSK
        ,TO_CHAR(TPE.TPE_TGL_SK_DIREKTUR,'DD-MM-YYYY') AS DIREKT_TGL
        ,DIREKT.MPG_NAMA AS DIREKT_NAMA
        ,TJEP.TJEP_ID AS KODE_JADWAL_KREDENSIAL
        ,TJEP.MST_TIM_KRED_MTKRED_KODE AS KODE_TIM_KREDENSIAL
        ,TO_CHAR(TJEP.TJEP_TGL_RENCANA_EKREDENSIAL, 'DD-MM-YYYY HH24:MI') AS TANGGAL_RENCANA_KREDENSIAL
        ,(
            SELECT LISTAGG(TTEP_SUB.TTEP_NAMA, '; ') WITHIN
                GROUP (
                        ORDER BY TTEP_SUB.TTEP_NAMA
                        )
            FROM TRANS_TIM_EKREDENSIAL_PEG TTEP_SUB
            WHERE TTEP_SUB.TRANS_JADWAL_EKRED_PEG_TJEP_ID = TJEP.TJEP_ID
            ) AS NAMA_ANGGOTA_TIM_KREDENSIAL
        ,MUP.MST_PEG_MPG_KODE AS KODE_PEGAWAI_LOGIN
        ,TPE.MST_PEG_MPG_KODE_MITRA_BEST AS KODE_PEGAWAI_MITRA_1
        ,TPE.MST_PEG_MPG_KODE_MITRA_BEST_2 AS KODE_PEGAWAI_MITRA_2
        ,TBL_ANGGOTA.QTY_BELUM_APPROVE AS ANGGOTA_BELUM_APPROVE
        $caseTipeMitra
        FROM TRANS_PENGAJUAN_EKREDENSIAL TPE
        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE
        JOIN MST_UNIT MU ON MU.MSU_KODE = TPE.MST_UNIT_MSU_KODE_TERAKHIR
        LEFT JOIN MST_PEGAWAI PTIM ON PTIM.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_TIM
        LEFT JOIN MST_PEGAWAI PSDM ON PSDM.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_SDM
        LEFT JOIN MST_PEGAWAI DIREKT ON DIREKT.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_DIREKT
        LEFT JOIN TRANS_JADWAL_EKREDENSIAL_PEG TJEP ON TJEP.TRANS_PENGAJUAN_EKRED_TPE_ID = TPE.TPE_ID
            AND TJEP.TJEP_IS_BATAL = '0'
        LEFT JOIN MST_USER MUP ON MUP.MU_USERID = '" . $post['userid'] . "' 
            AND MUP.MU_ISAKTIF = '1'
        LEFT JOIN (
                    SELECT TPE_MB.TPE_ID AS TPE_ID
                        ,CASE 
                            WHEN TPE_MB.TPE_IS_PERLU_MITRA_BESTARI = '0'
                                THEN 0
                            WHEN TPE_MB.TPE_IS_PERLU_MITRA_BESTARI = '1'
                                AND TPE_MB.TPE_IS_MITRA_BESTAR_LUAR IS NOT NULL
                                AND TPE_MB.TPE_IS_MITRA_BESTAR_LUAR_2 IS NULL
                                THEN (
                                        SELECT COUNT(*)
                                        FROM TRANS_KOMPETENSI_KREDENSIAL TKK
                                        WHERE TKK.TRANS_PENGAJUAN_EKRED_TPE_ID = TPE_MB.TPE_ID
                                            AND NVL(TKK.TAK_APPROVAL_MITRA, '0') = '0'
                                        )
                            WHEN TPE_MB.TPE_IS_PERLU_MITRA_BESTARI = '1'
                                AND TPE_MB.TPE_IS_MITRA_BESTAR_LUAR IS NOT NULL
                                AND TPE_MB.TPE_IS_MITRA_BESTAR_LUAR_2 IS NOT NULL
                                THEN (
                                        SELECT COUNT(*)
                                        FROM TRANS_KOMPETENSI_KREDENSIAL TKK
                                        WHERE TKK.TRANS_PENGAJUAN_EKRED_TPE_ID = TPE_MB.TPE_ID
                                            AND (
                                                NVL(TKK.TAK_APPROVAL_MITRA, '0') = '0'
                                                OR NVL(TKK.TAK_APPROVAL_MITRA_2, '0')= '0'
                                                )
                                        )
                            END AS QTY_BELUM_APPROVE
                    FROM TRANS_PENGAJUAN_EKREDENSIAL TPE_MB
                ) TBL_MITRA ON TBL_MITRA.TPE_ID = TPE.TPE_ID
        LEFT JOIN (
                  SELECT TPE_ANGGOTA.TPE_ID AS TPE_ID
                        ,COUNT(*) AS QTY_BELUM_APPROVE
                    FROM TRANS_PENGAJUAN_EKREDENSIAL TPE_ANGGOTA 
                    JOIN TRANS_KOMPETENSI_KREDENSIAL TKK_ANGGOTA ON TKK_ANGGOTA.TRANS_PENGAJUAN_EKRED_TPE_ID = TPE_ANGGOTA.TPE_ID
                    LEFT JOIN TRANS_JADWAL_EKREDENSIAL_PEG TJEP_ANGGOTA ON TJEP_ANGGOTA.TRANS_PENGAJUAN_EKRED_TPE_ID = TPE_ANGGOTA.TPE_ID
                        AND TJEP_ANGGOTA.TJEP_IS_BATAL = '0'
                    LEFT JOIN TRANS_TIM_EKREDENSIAL_PEG TTEP_ANGGOTA ON TTEP_ANGGOTA.TRANS_JADWAL_EKRED_PEG_TJEP_ID = TJEP_ANGGOTA.TJEP_ID
                    LEFT JOIN TRANS_UJI_KOMPETENSI_EKRED_PEG TUKEP_ANGGOTA ON TUKEP_ANGGOTA.TRANS_KOMPET_KRED_TAK_ID = TKK_ANGGOTA.TAK_ID
                        AND TUKEP_ANGGOTA.TRANS_TIM_EKRED_PEG_TTEP_ID = TTEP_ANGGOTA.TTEP_ID
                    WHERE TUKEP_ANGGOTA.TUKEP_ID IS NULL
                    GROUP BY TPE_ANGGOTA.TPE_ID
                ) TBL_ANGGOTA ON TBL_ANGGOTA.TPE_ID = TPE.TPE_ID
        WHERE TPE.TPE_ID IS NOT NULL
            AND TPE.TPE_IS_FINAL_PENGAJUAN = '1'
        $where";
        $query = $this->db->query($sql);
        return $query;
    }

    function m_loadDetail_profil_sdm($post) {
        $id = '';
        if(!empty($post["id_detail"])){
            $id = $post["id_detail"];
        }
        $sql = "SELECT RTRIM(TPE.TPE_ID) AS TPE_ID
        ,TO_CHAR(TPE.TPE_TANGGAL_PENGAJUAN,'DD-MM-YYYY') AS TANGGAL_PENGAJUAN
        ,MP.MPG_NIP
        ,MP.MPG_GELAR_DEPAN || MP.MPG_NAMA || MP.MPG_GELAR_BELAKANG AS NAMA_PEGAWAI
        ,MU.MSU_NAMA AS MSU_NAMA
        ,CASE
            WHEN TPE.TPE_JENIS_PEGAWAI_PENGAJUAN = '1' THEN 'Pengajuan Kredensial'
            WHEN TPE.TPE_JENIS_PEGAWAI_PENGAJUAN = '2' THEN 'Pengajuan rekredensial perubahan kewenangan klinis'
            WHEN TPE.TPE_JENIS_PEGAWAI_PENGAJUAN = '3' THEN 'pengajuan rekredensial'
            ELSE '-'
            END AS JENIS_PENGAJUAN
        ,RJJF.RJJABF_NAMA AS NAMA_JABFUNG
        ,MITRA1.MPG_GELAR_DEPAN || MITRA1.MPG_NAMA || MITRA1.MPG_GELAR_BELAKANG AS MITRA_1_NAMA_PEGAWAI
        ,MITRA2.MPG_GELAR_DEPAN || MITRA2.MPG_NAMA || MITRA2.MPG_GELAR_BELAKANG AS MITRA_2_NAMA_PEGAWAI
        FROM TRANS_PENGAJUAN_EKREDENSIAL TPE
        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE
        JOIN MST_UNIT MU ON MU.MSU_KODE = TPE.MST_UNIT_MSU_KODE_TERAKHIR
        LEFT JOIN MST_PEGAWAI PTIM ON PTIM.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_TIM
        LEFT JOIN MST_PEGAWAI PSDM ON PSDM.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_SDM
        LEFT JOIN MST_PEGAWAI MITRA1 ON MITRA1.MPG_KODE = TPE.MST_PEG_MPG_KODE_MITRA_BEST
        LEFT JOIN MST_PEGAWAI MITRA2 ON MITRA2.MPG_KODE = TPE.MST_PEG_MPG_KODE_MITRA_BEST_2
        LEFT JOIN MST_PEGAWAI DIREKT ON DIREKT.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_DIREKT
        LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TPE.REF_JNS_JAB_FUNG_RJJABF_KODE
        WHERE TPE.TPE_ID IS NOT NULL
        AND TPE.TPE_ID = '".$id."'";
        $query = $this->db->query($sql);
        return $query;
    }

    function m_loadKompetensi_sdm($post) {
        $id = '';
        if(!empty($post["id_detail"])){
            $id = $post["id_detail"];
        }
        $sql = "SELECT RTRIM(TKK.TAK_ID) AS ID_DETAL
        , MKKPR.MKKPRS_NAMA_KOMPETENSI AS NAMA_KOMPETENSI
        ,CASE
            WHEN TKK.TAK_LEVEL = '1' THEN 'Terampil'
            WHEN TKK.TAK_LEVEL = '2' THEN 'Mahir'
            WHEN TKK.TAK_LEVEL = '3' THEN 'Penyelia'
            ELSE '-'
            END AS LEVEL_NAME
        ,CASE
            WHEN TKK.TAK_JENIS_KEWENANGAN = '1' THEN 'Mandiri'
            WHEN TKK.TAK_JENIS_KEWENANGAN = '2' THEN 'Delegasi'
            WHEN TKK.TAK_JENIS_KEWENANGAN = '3' THEN 'Mandat'
            ELSE '-'
            END AS JENIS_NAME
        ,TKK.TAK_STATUS_APPROVAL_TIM AS TIM_STATUS
        ,CASE
            WHEN TKK.TAK_STATUS_APPROVAL_TIM = '1' THEN 'Setujui'
            WHEN TKK.TAK_STATUS_APPROVAL_TIM = '2' THEN 'Tidak disetujui'
            ELSE 'Dalam Proses'
            END AS TIM_STATUS_NAME
        ,TKK.TAK_JENIS_APPROVAL_TIM AS TIM_JENIS
        ,CASE
            WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'M' THEN 'Mandiri'
            WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'S' THEN 'Di bawah Supervisi'
            WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'T' THEN 'Tidak Sesuai'
            WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'TA' THEN 'Tidak Ada Alat'
            WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'TK' THEN 'Tidak ada Kompetensi'
            ELSE '-'
            END AS TIM_JENIS_NAME
        ,TKK.TAK_APPROVAL_MITRA AS SDM_STATUS
        ,CASE
            WHEN TKK.TAK_APPROVAL_MITRA = '1' THEN 'Setujui'
            WHEN TKK.TAK_APPROVAL_MITRA = '2' THEN 'Tidak disetujui'
            ELSE 'Dalam Proses'
            END AS SDM_STATUS_NAME
        ,TO_CHAR(TKK.TAK_INSERTDATE,'DD-MM-YYYY') AS TGL_INPUT
        ,TKK.TAK_KETERANGAN_APPROVAL AS KETERANGAN
        ,PTIM.MPG_GELAR_DEPAN || PTIM.MPG_NAMA || PTIM.MPG_GELAR_BELAKANG AS TIM_NAMA_PEGAWAI
        ,TKK.TAK_TANGGAL_APPROVAL_TIM AS TIM_TGL
        ,PSDM.MPG_GELAR_DEPAN || PSDM.MPG_NAMA || PSDM.MPG_GELAR_BELAKANG AS SDM_NAMA_PEGAWAI
        ,TKK.TAK_TANGGAL_APPROVAL_MITRA AS SDM_TGL
        FROM TRANS_KOMPETENSI_KREDENSIAL TKK
        JOIN TRANS_PENGAJUAN_EKREDENSIAL TPE ON TPE.TPE_ID = TKK.TRANS_PENGAJUAN_EKRED_TPE_ID
        LEFT JOIN MST_KEWENANGAN_KOMPET_PEG_RS MKKPR ON MKKPR.MKKPRS_KODE = TKK.MST_KEW_KOMP_PEG_RS_MKKPRS_KD
        LEFT JOIN MST_PEGAWAI PTIM ON PTIM.MPG_KODE = TKK.MST_PEGAWAI_MPG_KODE_TIM
        LEFT JOIN MST_PEGAWAI PSDM ON PSDM.MPG_KODE = TKK.MST_PEGAWAI_MPG_KODE_MITRA
        LEFT JOIN MST_PEGAWAI DIREKT ON DIREKT.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_DIREKT
        WHERE TPE.TPE_ID IS NOT NULL
        AND TPE.TPE_ID = '".$id."'";
        $query = $this->db->query($sql);
        return $query;
    }

    function m_loadKompetensi_mitra_bestari($post) {
        $id = '';
        if(!empty($post["id_detail"])){
            $id = $post["id_detail"];
        }
        $sql = "SELECT RTRIM(TKK.TAK_ID) AS ID_DETAL
            , MKKPR.MKKPRS_NAMA_KOMPETENSI AS NAMA_KOMPETENSI
            ,CASE
                WHEN TKK.TAK_LEVEL = '1' THEN 'Terampil'
                WHEN TKK.TAK_LEVEL = '2' THEN 'Mahir'
                WHEN TKK.TAK_LEVEL = '3' THEN 'Penyelia'
                ELSE '-'
                END AS LEVEL_NAME
            ,CASE
                WHEN TKK.TAK_JENIS_KEWENANGAN = '1' THEN 'Mandiri'
                WHEN TKK.TAK_JENIS_KEWENANGAN = '2' THEN 'Delegasi'
                WHEN TKK.TAK_JENIS_KEWENANGAN = '3' THEN 'Mandat'
                ELSE '-'
                END AS JENIS_NAME
            /****   data approval*/
            /****   1. approval tim*/
            ,TKK.TAK_STATUS_APPROVAL_TIM AS TIM_STATUS
            ,CASE
                WHEN TKK.TAK_STATUS_APPROVAL_TIM = '1' THEN 'Setujui'
                WHEN TKK.TAK_STATUS_APPROVAL_TIM = '2' THEN 'Tidak disetujui'
                ELSE 'Dalam Proses'
                END AS TIM_STATUS_NAME
            ,TKK.TAK_JENIS_APPROVAL_TIM AS TIM_JENIS
            ,CASE
                WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'M' THEN 'Mandiri'
                WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'S' THEN 'Di bawah Supervisi'
                WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'T' THEN 'Tidak Sesuai'
                WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'TA' THEN 'Tidak Ada Alat'
                WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'TK' THEN 'Tidak ada Kompetensi'
                ELSE '-'
                END AS TIM_JENIS_NAME
            ,PTIM.MPG_GELAR_DEPAN || PTIM.MPG_NAMA || PTIM.MPG_GELAR_BELAKANG AS TIM_NAMA_PEGAWAI
            ,TKK.TAK_TANGGAL_APPROVAL_TIM AS TIM_TGL
            ,TKK.TAK_KETERANGAN_APPROVAL AS TIM_KETERANGAN
            /****   2. approval mitra bestari 1*/
            ,TKK.TAK_APPROVAL_MITRA AS SDM_STATUS
            ,CASE
                WHEN TKK.TAK_APPROVAL_MITRA = '1' THEN 'Setujui'
                WHEN TKK.TAK_APPROVAL_MITRA = '2' THEN 'Tidak disetujui'
                ELSE 'Dalam Proses'
                END AS SDM_STATUS_NAME
            ,TKK.TAK_JENIS_KEWENANGAN_MITRA AS MITRA_JENIS
            ,CASE
                WHEN TKK.TAK_JENIS_KEWENANGAN_MITRA = 'M' THEN 'Mandiri'
                WHEN TKK.TAK_JENIS_KEWENANGAN_MITRA = 'S' THEN 'Di bawah Supervisi'
                WHEN TKK.TAK_JENIS_KEWENANGAN_MITRA = 'T' THEN 'Tidak Sesuai'
                WHEN TKK.TAK_JENIS_KEWENANGAN_MITRA = 'TA' THEN 'Tidak Ada Alat'
                WHEN TKK.TAK_JENIS_KEWENANGAN_MITRA = 'TK' THEN 'Tidak ada Kompetensi'
                ELSE '-'
                END AS MITRA_JENIS_NAME
            ,PSDM.MPG_GELAR_DEPAN || PSDM.MPG_NAMA || PSDM.MPG_GELAR_BELAKANG AS SDM_NAMA_PEGAWAI
            ,TKK.TAK_TANGGAL_APPROVAL_MITRA AS SDM_TGL
            ,TKK.TAK_CATATAN_MITRA_BESTARI AS MITRA_KETERANGAN
            /****   3. approval mitra bestari 2*/
            ,TKK.TAK_APPROVAL_MITRA_2 AS MITRA_2_STATUS
            ,TKK.TAK_JENIS_KEWENANGAN_MITRA_2 AS MITRA_2_JENIS
            ,CASE
                WHEN TKK.TAK_JENIS_KEWENANGAN_MITRA_2 = 'M' THEN 'Mandiri'
                WHEN TKK.TAK_JENIS_KEWENANGAN_MITRA_2 = 'S' THEN 'Di bawah Supervisi'
                WHEN TKK.TAK_JENIS_KEWENANGAN_MITRA_2 = 'T' THEN 'Tidak Sesuai'
                WHEN TKK.TAK_JENIS_KEWENANGAN_MITRA_2 = 'TA' THEN 'Tidak Ada Alat'
                WHEN TKK.TAK_JENIS_KEWENANGAN_MITRA_2 = 'TK' THEN 'Tidak ada Kompetensi'
                ELSE '-'
                END AS MITRA_2_JENIS_NAME
            ,MITRA2.MPG_GELAR_DEPAN || MITRA2.MPG_NAMA || MITRA2.MPG_GELAR_BELAKANG AS MITRA_2_NAMA_PEGAWAI
            ,TKK.TAK_TANGGAL_APPROVAL_MITRA_2 AS MITRA_2_TGL
            ,TKK.TAK_CATATAN_MITRA_BESTARI_2 AS MITRA_2_KETERANGAN
            /****   4. approval aggota tim*/
            ,TUKEP.TUKEP_ID AS KODE_APPROVAL_ANGGOTA
            ,TTEP.TTEP_ID AS KODE_ANGGOTA_TIM_KREDENSIAL
            ,TUKEP.TUKEP_STATUS_APPROVAL_TIM AS ANGGOTA_STATUS
            ,TUKEP.TUKEP_JENIS_UJI_TIM AS ANGGOTA_JENIS
            ,CASE
                WHEN TUKEP.TUKEP_JENIS_UJI_TIM = 'M' THEN 'Mandiri'
                WHEN TUKEP.TUKEP_JENIS_UJI_TIM = 'S' THEN 'Di bawah Supervisi'
                WHEN TUKEP.TUKEP_JENIS_UJI_TIM = 'T' THEN 'Tidak Sesuai'
                WHEN TUKEP.TUKEP_JENIS_UJI_TIM = 'TA' THEN 'Tidak Ada Alat'
                WHEN TUKEP.TUKEP_JENIS_UJI_TIM = 'TK' THEN 'Tidak ada Kompetensi'
                ELSE '-'
                END AS ANGGOTA_JENIS_NAME          
            ,CASE 
                WHEN TUKEP.TUKEP_ID IS NOT NULL THEN PAGT.MPG_GELAR_DEPAN || PAGT.MPG_NAMA || PAGT.MPG_GELAR_BELAKANG 
                ELSE ''
                END AS ANGGOTA_NAMA_PEGAWAI
            ,TUKEP.TUKEP_TANGGAL_UJI_TIM AS ANGGOTA_TGL
            ,TUKEP.TUKEP_CATATAN AS ANGGOTA_KETERANGAN
            /****   end of data approval*/
            ,TO_CHAR(TKK.TAK_INSERTDATE,'DD-MM-YYYY') AS TGL_INPUT
            ,TKK.TAK_KETERANGAN_APPROVAL AS KETERANGAN           
            ,TPE.TPE_IS_PERLU_MITRA_BESTARI AS IS_PERLU_MITRA_BESTARI
            ,CASE
                WHEN TPE.TPE_IS_MITRA_BESTAR_LUAR_2 = '1' OR TPE.TPE_IS_MITRA_BESTAR_LUAR_2 = '0' THEN '1'
                ELSE '0'
                END AS IS_MITRA_BESTARI_2
            ,CASE
                WHEN (NVL(TKK.TAK_APPROVAL_MITRA, '0') = '0') THEN '0'
                ELSE '1'
                END AS IS_APPROVED_BY_MITRA_1
            ,CASE
                WHEN (NVL(TKK.TAK_APPROVAL_MITRA_2, '0') = '0') THEN '0'
                ELSE '1'
                END AS IS_APPROVED_BY_MITRA_2            
            ,CASE
                WHEN TJEP.TJEP_ID IS NOT NULL THEN '1'
                ELSE '0'
                END AS IS_JADWAL
            ,CASE
                WHEN TTEP.TTEP_ID IS NOT NULL THEN '1'
                ELSE '0'
                END AS IS_ANGGOTA           
            ,TPE.TPE_IS_PENGAJUAN_SK_SDM AS IS_PENGAJUAN_SK
        FROM TRANS_KOMPETENSI_KREDENSIAL TKK
        JOIN TRANS_PENGAJUAN_EKREDENSIAL TPE ON TPE.TPE_ID = TKK.TRANS_PENGAJUAN_EKRED_TPE_ID
        LEFT JOIN MST_KEWENANGAN_KOMPET_PEG_RS MKKPR ON MKKPR.MKKPRS_KODE = TKK.MST_KEW_KOMP_PEG_RS_MKKPRS_KD
        LEFT JOIN MST_PEGAWAI PTIM ON PTIM.MPG_KODE = TKK.MST_PEGAWAI_MPG_KODE_TIM
        LEFT JOIN MST_PEGAWAI PSDM ON PSDM.MPG_KODE = TKK.MST_PEGAWAI_MPG_KODE_MITRA
        LEFT JOIN MST_PEGAWAI MITRA2 ON MITRA2.MPG_KODE = TKK.MST_PEGAWAI_MPG_KODE_MITRA_2
        LEFT JOIN MST_PEGAWAI DIREKT ON DIREKT.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_DIREKT
        LEFT JOIN MST_USER MUP ON MUP.MU_USERID = '" . $post['userid'] . "'
            AND MUP.MU_ISAKTIF = '1'
        LEFT JOIN TRANS_JADWAL_EKREDENSIAL_PEG TJEP ON TJEP.TRANS_PENGAJUAN_EKRED_TPE_ID = TPE.TPE_ID
            AND TJEP.TJEP_IS_BATAL = '0'
        LEFT JOIN TRANS_TIM_EKREDENSIAL_PEG TTEP ON TTEP.TRANS_JADWAL_EKRED_PEG_TJEP_ID = TJEP.TJEP_ID
            AND TTEP.MST_PEGAWAI_MPG_KODE = MUP.MST_PEG_MPG_KODE
        LEFT JOIN TRANS_UJI_KOMPETENSI_EKRED_PEG TUKEP ON TUKEP.TRANS_TIM_EKRED_PEG_TTEP_ID = TTEP.TTEP_ID
            AND TUKEP.TRANS_KOMPET_KRED_TAK_ID = TKK.TAK_ID
        LEFT JOIN MST_PEGAWAI PAGT ON PAGT.MPG_KODE = TTEP.MST_PEGAWAI_MPG_KODE
        WHERE TPE.TPE_ID IS NOT NULL
        AND TPE.TPE_ID = '".$id."'
        ORDER BY TTEP.TTEP_ID ASC
            , RTRIM(TKK.TAK_ID) ASC";
        $query = $this->db->query($sql);
        return $query;
    }

    function m_load_anggota_tim_kredensial($post = array()) {
        $query = $this->db->query("SELECT TTEP.TTEP_ID AS KODE_ANGGOTA_TIM
                                        ,TTEP.TTEP_NAMA AS NAMA_ANGGOTA_TIM
                                    FROM TRANS_PENGAJUAN_EKREDENSIAL TPE
                                    JOIN TRANS_JADWAL_EKREDENSIAL_PEG TJEP ON TJEP.TRANS_PENGAJUAN_EKRED_TPE_ID = TPE.TPE_ID
                                        AND TJEP.TJEP_IS_BATAL = '0'
                                    JOIN TRANS_TIM_EKREDENSIAL_PEG TTEP ON TTEP.TRANS_JADWAL_EKRED_PEG_TJEP_ID = TJEP.TJEP_ID 
                                    WHERE TPE.TPE_ID = '".$post["kodePengajuan"]."'");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }
    function m_load_approval_anggota_tim_kredensial($post = array()) {
        $query = $this->db->query("SELECT TUKEP.TUKEP_ID AS KODE_APPROVAL_ANGGOTA
                                        ,TUKEP.TRANS_KOMPET_KRED_TAK_ID AS KODE_KOMPETENSI
                                        ,TUKEP.TRANS_TIM_EKRED_PEG_TTEP_ID AS KODE_ANGGOTA_TIM
                                        ,TUKEP.TUKEP_JENIS_UJI_TIM AS TUKEP_JENIS
                                        ,CASE
                                            WHEN TUKEP.TUKEP_JENIS_UJI_TIM = 'M' THEN 'Mandiri'
                                            WHEN TUKEP.TUKEP_JENIS_UJI_TIM = 'S' THEN 'Di bawah Supervisi'
                                            WHEN TUKEP.TUKEP_JENIS_UJI_TIM = 'T' THEN 'Tidak Sesuai'
                                            WHEN TUKEP.TUKEP_JENIS_UJI_TIM = 'TA' THEN 'Tidak Ada Alat'
                                            WHEN TUKEP.TUKEP_JENIS_UJI_TIM = 'TK' THEN 'Tidak ada Kompetensi'
                                            ELSE '-'
                                            END AS TUKEP_JENIS_NAME
                                        ,TUKEP.TUKEP_TANGGAL_UJI_TIM AS TUKEP_TGL
                                        ,TUKEP.TUKEP_STATUS_APPROVAL_TIM AS TUKEP_STATUS
                                        ,TUKEP.TUKEP_CATATAN AS TUKEP_CATATAN
                                    FROM TRANS_UJI_KOMPETENSI_EKRED_PEG TUKEP 
                                    WHERE TUKEP.TRANS_KOMPET_KRED_TAK_ID = '".$post["kodeKompetensi"]."'");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    function m_cdata_input($post='') {
        $sql = "SELECT MU.MST_PEG_MPG_KODE AS MPG_KODE
        FROM MST_USER MU
        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MU.MST_PEG_MPG_KODE
        WHERE MU_ISAKTIF = '1'
        AND MU.MST_PEG_MPG_KODE IS NOT NULL
        AND MU.MU_USERID = '".$post."'";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            $res = $query->row_array();
        }else{
            $res = null;
        }
        return $res;
    }

    function m_cdata_approve($post='') {
        $sql = "SELECT MP.MPG_NAMA AS MPG_NAMA
        FROM MST_PEGAWAI MP
        WHERE MP.MPG_KODE = '".$post."'";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            $res = $query->row_array();
        }else{
            $res = null;
        }
        return $res;
    }

    function m_save_kompetensi($post= array(), $post_where= array()) {
        $response = array(
            'status' => FALSE,
            'msg' => "Kesalahan belum teridentifikasi.",
        );
        $this->db->trans_start();
        foreach($post as $key => $inp_id){
            $post_update = $inp_id;
            $status = TRUE;
            $msg = "";
            unset($post_update['TAK_ID']);

            if ($post_where['TIPE_MITRA'] != 'anggota') {
                if($post_where['TRANS_PAGE'] == 'mitra'){
                    if($post_where['TIPE_MITRA'] == 'mitra_1') {
                        if (!empty($post_update['TAK_APPROVAL_MITRA'])){
                            $this->db->set('TAK_TANGGAL_APPROVAL_MITRA', 'SYSDATE', FALSE);
                        } else {
                            $this->db->set('TAK_TANGGAL_APPROVAL_MITRA', 'NULL', FALSE);
                        }  
                    } else if($post_where['TIPE_MITRA'] == 'mitra_2') {
                        if (!empty($post_update['TAK_APPROVAL_MITRA_2'])){
                            $this->db->set('TAK_TANGGAL_APPROVAL_MITRA_2', 'SYSDATE', FALSE);
                        } else {
                            $this->db->set('TAK_TANGGAL_APPROVAL_MITRA_2', 'NULL', FALSE);
                        }
                    } else {
                        $status = FALSE;
                        $msg = "Kesalahan dalam mendapatkan tipe approval. Silakan refresh halaman.";
                    }
                                  
                }else if($post_where['TRANS_PAGE'] == 'tim'){
                    if (!empty($post_update['TAK_STATUS_APPROVAL_TIM'])) {
                        $this->db->set('TAK_TANGGAL_APPROVAL_TIM', 'SYSDATE', FALSE);
                    } else {
                        $this->db->set('TAK_TANGGAL_APPROVAL_TIM', 'NULL', FALSE);
                    }                
                }else {
                    $status = FALSE;
                    $msg = "Kesalahan dalam mendapatkan tipe transaksi. Silakan refresh halaman.";
                }
                $this->db->where('TAK_ID', $inp_id['TAK_ID']);
                $this->db->where('TRANS_PENGAJUAN_EKRED_TPE_ID', $post_where['TPE_ID']);
                $this->db->update('TRANS_KOMPETENSI_KREDENSIAL', $post_update);
            } else {
                $dataApproval = $inp_id['dataApproval'];
                $dataKompetensi = $dataApproval['dataKompetensi'];

                if (empty($inp_id['TAK_ID']) || empty($dataKompetensi['KODE_ANGGOTA_TIM_KREDENSIAL'])) {
                    $status = FALSE;
                    $msg = "Parameter yang dikirim tidak valid. Kode Kompetensi atau Kode Aggota Tim kosong.";
                } else {
                    if (!empty($dataApproval['status'])) { //jika Setuju/Tolak
                        $this->db->set("TUKEP_TANGGAL_UJI_TIM", "SYSDATE", FALSE);
                        $this->db->set("TUKEP_JENIS_UJI_TIM", $dataApproval['jenisKewenangan']);
                        $this->db->set("TUKEP_STATUS_APPROVAL_TIM", $dataApproval['status']);
                        $this->db->set("TUKEP_CATATAN", $dataApproval['keterangan']);
                        $this->db->set("TUKEP_LASTUPDATE", "SYSDATE", FALSE);
                        $this->db->set("TUKEP_USERUPDATE", $this->session->userdata('userid'));

                        if (empty($dataKompetensi['KODE_APPROVAL_ANGGOTA'])) {
                            $idApproval = $this->ora_get_guid();

                            $this->db->set("TUKEP_ID", $idApproval);
                            $this->db->set("TRANS_KOMPET_KRED_TAK_ID", $inp_id['TAK_ID']);
                            $this->db->set("TRANS_TIM_EKRED_PEG_TTEP_ID", $dataKompetensi['KODE_ANGGOTA_TIM_KREDENSIAL']);
                            $this->db->set("TUKEP_INSERTDATE", "SYSDATE", FALSE);
                            $this->db->set("TUKEP_USERINSERT", $this->session->userdata('userid'));
                            $this->db->insert('TRANS_UJI_KOMPETENSI_EKRED_PEG');
                        } else {
                            $this->db->where('TUKEP_ID', $dataKompetensi['KODE_APPROVAL_ANGGOTA']);
                            $this->db->update('TRANS_UJI_KOMPETENSI_EKRED_PEG');
                        }
                    } else { //jika Batal
                        if (empty($dataKompetensi['KODE_APPROVAL_ANGGOTA'])) {
                            $status = FALSE;
                            $msg = "Parameter yang dikirim tidak valid. Kode Approval kosong.";
                        } else {
                            $this->db->where('TUKEP_ID', $dataKompetensi['KODE_APPROVAL_ANGGOTA']);
                            $this->db->delete('TRANS_UJI_KOMPETENSI_EKRED_PEG');
                        }
                    }
                }                
                
            }

            if ($this->db->trans_status() === FALSE || $status === FALSE) {
                $response['status'] = FALSE;
                $response['msg'] = $msg;
                $this->db->trans_rollback();
                return $response;
            }
        }
        $response['status'] = TRUE;
        $response['msg'] = "Data berhasil di simpan";
        $this->db->trans_commit();
        return $response;
    }

    function m_save_kridensial_file_verif_sdm($param = array()) {
        $this->db->trans_start();
        $this->db->set('TPE_STATUS_VERIF_BERKAS', $param['inp_file_berkas_status']);
        $this->db->set('TPE_KET_STATUS_VERIF_BERKAS', $param['inp_file_berkas_keterangan']);
        $this->db->where('TPE_ID', $param['id_detail']);
        $this->db->update('TRANS_PENGAJUAN_EKREDENSIAL');
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }
        $this->db->trans_commit();
        return TRUE;
    }

    function m_save_kridensial_file($post= array(), $post_where= array()) {
        $this->db->trans_start();
        foreach($post as $key => $inp_id){

            $post_update = $inp_id;
            unset($post_update['TFPE_ID']);

            if (!empty($post_where['TPE_ID'])) {
                $this->db->set('TFPE_TGL_VERIF', 'SYSDATE', FALSE);
                $this->db->where('TFPE_ID', $inp_id['TFPE_ID']);
                $this->db->where('TRANS_PENGAJUAN_EKRED_TPE_ID', $post_where['TPE_ID']);
                $this->db->update('TRANS_FILE_PENGAJUAN_EKRED',$post_update);
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    return FALSE;
                }
            }
            
        }
        $this->db->trans_commit();
        return TRUE;
    }

    function m_save_kridensial_approve($post= array()) {
        $this->db->trans_start();
        if($post['id_elpage'] == 'sdm'){
            $this->db->set('TPE_APPROVAL_SDM', $post['approve']);
            $this->db->set('MST_PEGAWAI_MPG_KODE_SDM', $post['MPG_KODE']);
            $this->db->set('TPE_TANGGAL_APPROVAL_SDM', 'SYSDATE', FALSE);
        }else if($post['id_elpage'] == 'tim'){
            $this->db->set('TPE_APPROVAL_TIM', $post['approve']);
            $this->db->set('MST_PEGAWAI_MPG_KODE_TIM', $post['MPG_KODE']);
            $this->db->set('TPE_TANGGAL_APPROVAL_TIM', 'SYSDATE', FALSE);
        }
        // else if($post['id_elpage'] == 'etik'){
        //     $this->db->set('TPE_APPROVAL_KOMITE_ETIK', $post['approve']);
        //     $this->db->set('MST_PEGAWAI_MPG_KODE_ETIK', $post['MPG_KODE']);
        //     $this->db->set('TPE_TANGGAL_APPROVAL_ETIK', 'SYSDATE', FALSE);
        // }
        $this->db->where('TPE_ID', $post['TPE_ID']);
        $this->db->update('TRANS_PENGAJUAN_EKREDENSIAL');
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }
        $this->db->trans_commit();
        return TRUE;
    }

    function m_detail_kridensial($post='') {
        $sql = "SELECT MP.MPG_NIP AS NIP
        ,MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG AS NAMA_PEGAWAI
        ,MP.MPG_TMP_LAHIR AS TMP_LAHIR
        ,TO_CHAR(MP.MPG_TGL_LAHIR,'DD-MM-YYYY') AS TGL_LAHIR
        ,CASE
            WHEN TPE.TPE_JENIS_PEGAWAI = '1' THEN 'Medis'
            WHEN TPE.TPE_JENIS_PEGAWAI = '2' THEN 'Non Paramedis'
            WHEN TPE.TPE_JENIS_PEGAWAI = '3' THEN 'Perawat'
            WHEN TPE.TPE_JENIS_PEGAWAI = '4' THEN 'Nakes Lain'
            ELSE ''
            END AS JENIS_PEGAWAI
        ,CASE
            WHEN TPE.TPE_JENIS_PEGAWAI = '1' THEN 'Medis'
            WHEN TPE.TPE_JENIS_PEGAWAI = '2' THEN 'Non Paramedis'
            WHEN TPE.TPE_JENIS_PEGAWAI = '3' THEN 'Perawat'
            WHEN TPE.TPE_JENIS_PEGAWAI = '4' THEN 'Nakes Lain'
            ELSE ''
            END AS JENIS_PEGAWAI
        ,MU.MSU_NAMA AS NAMA_SATKER
        ,TPE.TPE_ALAMAT AS ALAMAT
        ,AP.RPR_NAMA AS NAMA_PROP
        ,AKAB.RKO_NAMA AS NAMA_KOTA
        ,AKEC.RKC_NAMA AS NAMA_KEC
        ,AKEL.RKL_NAMA AS NAMA_KEL
        ,MP.MPG_NO_TELP AS TELP
        ,MP.MPG_HP AS HP
        ,TPE.TPE_NO_SIP_TERAKHIR AS NO_SIP_TERAKHIR
        ,TPE.TPE_NO_STR_TERAKHIR AS NO_STR_TERAKHIR
        ,TPE.TPE_NO_IJAZAH AS NO_IJAZAH
        ,TO_CHAR(TPE.TPE_TGL_IJAZAH,'DD-MM-YYYY') AS TGL_IJAZAH
        ,TPE.TPE_NAMA_INSTITUSI AS NAMA_INSTITUSI
        ,RP.RPE_NAMA AS NAMA_PENDIDIKAN
        ,TPE.TPE_STATUS_VERIF_BERKAS AS SDM_ST_VR_BERKAS
        ,TPE.TPE_KET_STATUS_VERIF_BERKAS AS SDM_ST_VR_BERKAS_KET
        ,CASE
            WHEN TPE.TPE_JENIS_PEGAWAI_PENGAJUAN= '1'
                THEN'kredensial'
            ELSE 'rekredensial'
            END AS JENIS_KREDENSIAL
        ,RJJF.RJJABF_NAMA AS NAMA_JABFUNG
        ,RJK.RJKTK_NAMA AS NAMA_JENIS_KETENAGAKERJAAN
        FROM TRANS_PENGAJUAN_EKREDENSIAL TPE
        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE
        LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TPE.REF_JNS_JAB_FUNG_RJJABF_KODE
        LEFT JOIN TRANS_KETENAGAKERJAAN TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE
            AND TK.TKTK_ISAKTIF = '1'
            --AND TRUNC(SYSDATE) BETWEEN TRUNC(NVL(TK.TKTK_TGL_AWAL, SYSDATE)) AND TRUNC(NVL(TK.TKTK_TGL_AKHIR, SYSDATE))
        LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE 
        LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TPE.MST_UNIT_MSU_KODE_TERAKHIR
        LEFT JOIN REF_PENDIDIKAN RP ON RP.RPE_KODE = TPE.REF_PENDIDIKAN_RPE_KODE_AKHIR
        LEFT JOIN REF_PROPINSI AP ON AP.RPR_KODE = TPE.REF_PROPINSI_RPR_KODE
        LEFT JOIN REF_KOTAKAB AKAB ON AKAB.RKO_KODE = TPE.REF_KOTAKAB_RKO_KODE
        LEFT JOIN REF_KECAMATAN AKEC ON AKEC.RKC_KODE = TPE.REF_KECAMATAN_RKC_KODE
        LEFT JOIN REF_KELURAHAN AKEL ON AKEL.RKL_KODE = TPE.REF_KELURAHAN_RKL_KODE
        WHERE TPE.MST_PEGAWAI_MPG_KODE IS NOT NULL
        AND TPE.TPE_ID = '".$post."'";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            $res = $query->row_array();
        }else{ 
            $res = null;
        }
        return $res;
    }

    function m_detail_kridensial_file($params = array()) {
        $where = '';
        if (!empty($params['status_verif'])) {
            $where .= " AND TFPE.TFPE_STATUS_VERIF_FILE = '" . $params['status_verif'] . "'";
        }
        $sql = "SELECT RJDE.RJDE_NAMA_DOKUMEN AS EL_NAMA_DOKUMEN
        ,RJDE.RJDE_NAMA_FUNGSI AS EL_NAMA_FUNGSI
        ,RJDE.RJDE_LABEL_DOKUMEN AS JUDUL
        ,RJDE.RJDE_NO_URUT AS NUM
        ,TFPE.*
        FROM REF_JENIS_DOK_EKREDENSIAL RJDE
        LEFT JOIN (
            SELECT RTRIM(TFPE.TFPE_ID) AS TFPE_ID
            ,TFPE.TFPE_NAMA_FILE
            ,TFPE.TFPE_KET_VERIF
            ,TFPE.TFPE_STATUS_VERIF_FILE
            ,TFPE.TFPE_USER_VERIF
            ,TFPE.TFPE_TGL_VERIF
            ,TFPE.REF_JENIS_DOK_EKRED_RJDE_KODE
            ,TO_CHAR(TFPE.TFPE_LASTUPDATE,'DD-MM-YYYY') AS TGL_UPLOAD
            ,MP1.MPG_GELAR_DEPAN || MP1.MPG_NAMA || MP1.MPG_GELAR_BELAKANG AS NAMA_PEGAWAI_VERIF
            ,TPE.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
            ,TPE.TPE_JENIS_PEGAWAI
            ,TPE.TPE_STATUS_VERIF_BERKAS AS STATUS_VERIF_BERKAS
            ,CASE
                WHEN TFPE.TFPE_TGL_VERIF > TPE.TPE_TGL_FINAL_PENGAJUAN THEN '1'
                ELSE '0'
                END AS IS_BELUM_VERIF
            FROM TRANS_FILE_PENGAJUAN_EKRED TFPE
            LEFT JOIN TRANS_PENGAJUAN_EKREDENSIAL TPE ON TPE.TPE_ID = TFPE.TRANS_PENGAJUAN_EKRED_TPE_ID
            LEFT JOIN MST_USER MU1 ON MU1.MU_USERID = TFPE.TFPE_USER_VERIF
            LEFT JOIN MST_PEGAWAI MP1 ON MP1.MPG_KODE = MU1.MST_PEG_MPG_KODE
            WHERE TFPE.TFPE_ID IS NOT NULL
            AND TPE.TPE_ID = '".$params['id_pengajuan']."'
            $where
        ) TFPE ON TFPE.REF_JENIS_DOK_EKRED_RJDE_KODE = RJDE.RJDE_KODE
        WHERE RJDE.RJDE_IS_AKTIF = '1'
            AND RJDE.RJDE_JENIS_PEGAWAI_PENGAJUAN = TFPE.TPE_JENIS_PEGAWAI";
        $query = $this->db->query($sql);
        return $query;
    }

    public function getFileKridensialName($params = array()) {
		if (!empty($params['TFPE_ID'])) {
			$id = $params['TFPE_ID'];
		}
		$query = $this->db->query("
            SELECT TFPE_NAMA_FILE AS NAMA_FILE FROM TRANS_FILE_PENGAJUAN_EKRED WHERE TFPE_ID = '".$id."'
        ");
		return $query->row_array();
	}

    // ==================================================================
    // END SDM - KRIDENSIAL
    // ==================================================================
    // START TIM - KRIDENSIAL
    // ==================================================================






    function m_detailAproval_sdm($post) {
        $id = '';
        if(!empty($post["id_detail"])){
            $id = $post["id_detail"];
        }
        $sql = "SELECT RTRIM(TPE.TPE_ID) AS TPE_ID
        ,TO_CHAR(TPE.TPE_TANGGAL_PENGAJUAN,'DD-MM-YYYY') AS TANGGAL_PENGAJUAN
        ,MP.MPG_NIP
        ,MP.MPG_GELAR_DEPAN || MP.MPG_NAMA || MP.MPG_GELAR_BELAKANG AS NAMA_PEGAWAI
        ,MU.MSU_NAMA AS MSU_NAMA
        FROM TRANS_PENGAJUAN_EKREDENSIAL TPE
        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE
        JOIN MST_UNIT MU ON MU.MSU_KODE = TPE.MST_UNIT_MSU_KODE_TERAKHIR
        LEFT JOIN MST_PEGAWAI PTIM ON PTIM.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_TIM
        LEFT JOIN MST_PEGAWAI PSDM ON PSDM.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_SDM
        LEFT JOIN MST_PEGAWAI DIREKT ON DIREKT.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_DIREKT
        WHERE TPE.TPE_ID IS NOT NULL
        AND TPE.TPE_ID = '".$id."'";
        $query = $this->db->query($sql);
        return $query;
    }

    

    function m_detailAproval_profile_sdm($post) {
        $id = '';
        if(!empty($post["id_detail"])){
            $id = $post["id_detail"];
        }
        $sql = "SELECT RTRIM(TPE.TPE_ID) AS TPE_ID
        ,TO_CHAR(TPE.TPE_TANGGAL_PENGAJUAN,'DD-MM-YYYY') AS TANGGAL_PENGAJUAN
        ,MP.MPG_NIP
        ,MP.MPG_GELAR_DEPAN || MP.MPG_NAMA || MP.MPG_GELAR_BELAKANG AS NAMA_PEGAWAI
        ,MU.MSU_NAMA AS MSU_NAMA
        FROM TRANS_PENGAJUAN_EKREDENSIAL TPE
        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE
        JOIN MST_UNIT MU ON MU.MSU_KODE = TPE.MST_UNIT_MSU_KODE_TERAKHIR
        LEFT JOIN MST_PEGAWAI PTIM ON PTIM.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_TIM
        LEFT JOIN MST_PEGAWAI PSDM ON PSDM.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_SDMy
        LEFT JOIN MST_PEGAWAI DIREKT ON DIREKT.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_DIREKT
        WHERE TPE.TPE_ID IS NOT NULL
        AND TPE.TPE_ID = '".$id."'";
        $query = $this->db->query($sql);
        return $query;
    }

    function m_detailAproval_kompetensi_sdm($post) {
        $id = '';
        if(!empty($post["id_detail"])){
            $id = $post["id_detail"];
        }
        $sql = "SELECT TKK.TAK_ID AS ID_DETAL, MKKPR.MKKPRS_NAMA_KOMPETENSI AS NAMA_KOMPETENSI
        ,CASE
            WHEN TKK.TAK_LEVEL = '1' THEN 'Terampil'
            WHEN TKK.TAK_LEVEL = '2' THEN 'Mahir'
            WHEN TKK.TAK_LEVEL = '3' THEN 'Penyelia'
            ELSE '-'
        END AS LEVEL_NAME
        ,CASE
            WHEN TKK.TAK_JENIS_KEWENANGAN = '1' THEN 'Mandiri'
            WHEN TKK.TAK_JENIS_KEWENANGAN = '2' THEN 'Delegasi'
            WHEN TKK.TAK_JENIS_KEWENANGAN = '3' THEN 'Mandat'
            ELSE '-'
        END AS JENIS_NAME
        ,TKK.TAK_STATUS_APPROVAL_TIM AS TIM_STATUS
        ,CASE
            WHEN TKK.TAK_STATUS_APPROVAL_TIM = '1' THEN 'Setujui'
            WHEN TKK.TAK_STATUS_APPROVAL_TIM = '2' THEN 'Tidak disetujui'
            ELSE 'Dalam Proses'
        END AS TIM_STATUS_NAME
        ,CASE
            WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'M' THEN 'Mandiri'
            WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'S' THEN 'Di bawah Supervisi'
            WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'T' THEN 'Tidak Sesuai'
            WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'TA' THEN 'Tidak Ada Alat'
            WHEN TKK.TAK_JENIS_APPROVAL_TIM = 'TK' THEN 'Tidak ada Kompetensi'
            ELSE '-'
        END AS TIM_JENIS_NAME
        ,TKK.TAK_APPROVAL_SDM AS SDM_STATUS
        ,CASE
            WHEN TKK.TAK_APPROVAL_SDM = '1' THEN 'Setujui'
            WHEN TKK.TAK_APPROVAL_SDM = '2' THEN 'Tidak disetujui'
            ELSE 'Dalam Proses'
        END AS SDM_STATUS_NAME
        FROM TRANS_KOMPETENSI_KREDENSIAL TKK
        JOIN TRANS_PENGAJUAN_EKREDENSIAL TPE ON TPE.TPE_ID = TKK.TRANS_PENGAJUAN_EKRED_TPE_ID
        LEFT JOIN MST_KEWENANGAN_KOMPET_PEG_RS MKKPR ON MKKPR.MKKPRS_KODE = TKK.MST_KEW_KOMP_PEG_RS_MKKPRS_KD
        WHERE TPE.TPE_ID IS NOT NULL
        AND TPE.TPE_ID = '".$id."'";
        $query = $this->db->query($sql);
        return $query;
    }

    function m_cekAproval_sdm($id = '') {
        $sql = "SELECT * FROM TRANS_PENGAJUAN_EKREDENSIAL WHERE TPE_ID = '".$id."'";
        $query = $this->db->query($sql);
        return $query;
    }

    function loadBerkasKredensial($params) {
        $id = '';
        $where = '';

        if(!empty($params['kodeJadwalKredensial'])) {
            $where .= " WHERE TJEP.TJEP_ID = '" . $params['kodeJadwalKredensial'] . "'";
        }
        if(!empty($params['kodeJadwalKredensial'])){
            $id = $params['kodeJadwalKredensial'];
        }

        $query = $this->db->query("SELECT TJEP.TJEP_ID AS KODE_JADWAL_KREDENSIAL
                                        ,TJEP.TJEP_NO_BA_EKREDENSIAL AS NO_BA
                                        ,TJEP.TJEP_NAMA_TEMPAT_KREDENSIAL AS NAMA_RUANG
                                        ,TO_CHAR(TJEP.TJEP_TGL_BA_EKREDENSIAL, 'DD-MM-YYYY HH24:MI') AS TGL_JAM_BA
                                        ,TO_CHAR(TJEP.TJEP_TGL_BA_EKREDENSIAL, 'DD-MM-YYYY') AS TGL_BA
                                        ,TO_CHAR(TJEP.TJEP_TGL_BA_EKREDENSIAL, 'HH24:MI') AS JAM_BA
                                        ,TJEP.TJEP_HASIL_BA_EKREDENSIAL AS STATUS_KELAYAKAN 
                                        ,CASE
                                            WHEN TJEP.TJEP_HASIL_BA_EKREDENSIAL = '1' THEN 'layak'
                                            WHEN TJEP.TJEP_HASIL_BA_EKREDENSIAL = '2' THEN 'tidak layak'
                                            ELSE 'Layak / Tidak Layak'
                                            END AS NAMA_STATUS_KELAYAKAN
                                        ,TJEP.TJEP_NO_REKOMD_EKREDENSIAL AS NO_REKOMENDASI_SPK
                                        ,TO_CHAR(TJEP.TJEP_TGL_REKOMD_EKREDENSIAL, 'DD-MM-YYYY HH24:MI') AS TGL_JAM_REKOMENDASI_SPK
                                        ,TO_CHAR(TJEP.TJEP_TGL_REKOMD_EKREDENSIAL, 'DD-MM-YYYY') AS TGL_REKOMENDASI_SPK
                                        ,TO_CHAR(TJEP.TJEP_TGL_REKOMD_EKREDENSIAL, 'HH24:MI') AS JAM_REKOMENDASI_SPK
                                        ,TJEP.TJEP_KESIMPULAN_BA AS KESIMPULAN
                                    FROM TRANS_JADWAL_EKREDENSIAL_PEG TJEP
                                    WHERE TJEP.TJEP_ID = '".$id."'
        ");
        
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    function simpan_berkas_kredensial($param = array()) {
        $response = array(
            'kode_jadwal_kredensial' => '',
            'sukses' => TRUE,
            'msg' => ''
        );
        // print_r($param);
        // die();
        $data = $param['dataBA'];
        $this->db->trans_begin();
        if (!empty($data) && !empty($param['kodeJadwalKredensial'])) {
            //$this->db->set('TJEP_HASIL_BA_EKREDENSIAL', $data['status_layak_ba_kredensial']);
            $this->db->set('TJEP_NO_BA_EKREDENSIAL', $data['no_ba_kredensial']);
            $this->db->set('TJEP_TGL_BA_EKREDENSIAL', "TO_DATE('" . $data['tgl_ba_kredensial'] . "', 'DD-MM-YYYY HH24:MI')", FALSE);
            $this->db->set('TJEP_NO_REKOMD_EKREDENSIAL', $data['no_rek_spk_kredensial']);
            $this->db->set('TJEP_TGL_REKOMD_EKREDENSIAL', "TO_DATE('" . $data['tgl_rek_spk_kredensial'] . "', 'DD-MM-YYYY HH24:MI')", FALSE);
            $this->db->set('TJEP_KESIMPULAN_BA', $data['kesimpulan_rek_spk_kredensial']);
            $this->db->where('TJEP_ID', $param['kodeJadwalKredensial']);
            $this->db->update('TRANS_JADWAL_EKREDENSIAL_PEG');
        }

        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            $response['msg'] = 'Data  berhasil disimpan/diubah';
        } else {
            $this->db->trans_rollback();
            $response['sukses'] = FALSE;
            $response['msg'] = 'Data gagal disimpan/diubah';
        }
        return $response;
    }

    public function loadKewenanganKlinis($param) {
        $query = $this->db->query("SELECT
                                        RTRIM(RKK.TRANS_PENGAJUAN_EKRED_TPE_ID) AS TPE_ID
                                        , RTRIM(RKK.TAK_ID) AS TAK_ID
                                        , RJKPR.RJKPRS_JENIS AS JENIS_KOMPETENSI
                                        , (CASE
                                            WHEN GRANDPARENT.RJKPRS_KODE IS NOT NULL
                                                THEN GRANDPARENT.RJKPRS_NAMA
                                            WHEN PARENT.RJKPRS_KODE IS NOT NULL
                                                THEN PARENT.RJKPRS_NAMA
                                            ELSE RJKPR.RJKPRS_NAMA
                                            END) AS KOMPETENSI
                                        ,  (CASE
                                            WHEN GRANDPARENT.RJKPRS_KODE IS NOT NULL
                                                THEN PARENT.RJKPRS_NAMA
                                            WHEN PARENT.RJKPRS_KODE IS NOT NULL
                                                THEN RJKPR.RJKPRS_NAMA
                                            ELSE '-'
                                            END) AS SUB_KOMPETENSI
                                        ,  (CASE
                                            WHEN GRANDPARENT.RJKPRS_KODE IS NOT NULL
                                                THEN RJKPR.RJKPRS_NAMA
                                            ELSE '-'
                                            END) AS SUB_SUB_KOMPETENSI
                                        , RKK.MST_KEW_KOMP_PEG_RS_MKKPRS_KD
                                        , MKKPR.MKKPRS_NAMA_KOMPETENSI AS NAMA_KEWENANGAN
                                        , NVL(PK.NAMA_PK, TBL.JENJANG) AS NAMA_JENJANG
                                        , RKK.TAK_LEVEL
                                        , RKK.TAK_JENIS_KEWENANGAN
                                        , (CASE
                                                WHEN RKK.TAK_JENIS_KEWENANGAN = '1' THEN 'Mandiri'
                                                WHEN RKK.TAK_JENIS_KEWENANGAN = '2' THEN 'Delegasi'
                                                WHEN RKK.TAK_JENIS_KEWENANGAN = '3' THEN 'Mandat'
                                                WHEN RKK.TAK_JENIS_KEWENANGAN = '4' THEN 'Dengan Supervisi'
                                                ELSE NULL
                                            END) AS JENIS_KEWENANGAN
                                        , (CASE
                                                WHEN RKK.TAK_APPROVAL_MITRA = '0' AND RKK.TAK_STATUS_APPROVAL_TIM = '0' THEN 'Dalam Proses'
                                                WHEN RKK.TAK_APPROVAL_MITRA = '1' AND RKK.TAK_STATUS_APPROVAL_TIM = '0' THEN 'Disetujui Mitra Bestari'
                                                WHEN RKK.TAK_APPROVAL_MITRA = '1' AND RKK.TAK_STATUS_APPROVAL_TIM = '1' THEN 'Disetujui Tim'
                                                WHEN ((RKK.TAK_APPROVAL_MITRA = '2' AND RKK.TAK_STATUS_APPROVAL_TIM = '0') 
                                                    OR (RKK.TAK_APPROVAL_MITRA = '1' AND RKK.TAK_STATUS_APPROVAL_TIM = '2'))
                                                    THEN 'Tidak Disetujui'
                                                ELSE NULL
                                            END) AS STATUS_APPROVAL
                                        , (CASE
                                                WHEN RKK.TAK_STATUS_APPROVAL_TIM = '1' THEN 'Setujui'
                                                WHEN RKK.TAK_STATUS_APPROVAL_TIM = '2' THEN 'Tidak disetujui'
                                                ELSE 'Dalam Proses'
                                            END) AS APPROVAL_TIM_TEXT
                                        , TO_CHAR(RKK.TAK_TANGGAL_APPROVAL_TIM,'DD-MM-YYYY') AS APPROVAL_TIM_TGL
                                        , MP1.MPG_NAMA AS APPROVAL_TIM_MPG
                                        , (CASE
                                                WHEN RKK.TAK_APPROVAL_MITRA = '1' THEN 'Setujui'
                                                WHEN RKK.TAK_APPROVAL_MITRA = '2' THEN 'Tidak disetujui'
                                                ELSE 'Dalam Proses'
                                            END) AS APPROVAL_MITRA_TEXT
                                        , TO_CHAR(RKK.TAK_TANGGAL_APPROVAL_MITRA,'DD-MM-YYYY') AS APPROVAL_MITRA_TGL
                                        , MB.MPG_NAMA AS APPROVAL_MITRA_MPG
                                        , TO_CHAR(RKK.TAK_INSERTDATE,'DD-MM-YYYY') AS TGL_PENGAJUAN
                                        , RKK.TAK_APPROVAL_MITRA AS APPROVAL_MITRA
                                        , RKK.TAK_STATUS_APPROVAL_TIM AS APPROVAL_TIM
                                        , RKK.TAK_JENIS_APPROVAL_TIM AS TIM_JENIS
                                        , CASE
                                            WHEN RKK.TAK_JENIS_APPROVAL_TIM = 'M' THEN 'Mandiri'
                                            WHEN RKK.TAK_JENIS_APPROVAL_TIM = 'S' THEN 'Di bawah Supervisi'
                                            WHEN RKK.TAK_JENIS_APPROVAL_TIM = 'T' THEN 'Tidak Sesuai'
                                            ELSE '-'
                                            END AS TIM_JENIS_NAME
                                    FROM TRANS_KOMPETENSI_KREDENSIAL RKK
                                    LEFT JOIN TRANS_PENGAJUAN_EKREDENSIAL TPE ON TPE.TPE_ID = RKK.TRANS_PENGAJUAN_EKRED_TPE_ID
                                    LEFT JOIN MST_KEWENANGAN_KOMPET_PEG_RS MKKPR ON MKKPR.MKKPRS_KODE = RKK.MST_KEW_KOMP_PEG_RS_MKKPRS_KD
                                    LEFT JOIN MAP_KEWENGN_KOMPETENSI_PEG MKKP ON MKKP.MKKP_ID = RKK.MAP_KEWEN_KOMPT_PEG_MKKP_ID
                                    LEFT JOIN REF_JENIS_KOMPETENSI_PEG_RS RJKPR ON RJKPR.RJKPRS_KODE = MKKP.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD
                                    LEFT JOIN REF_JENIS_KOMPETENSI_PEG_RS PARENT ON PARENT.RJKPRS_KODE = RJKPR.RJKPRS_PARENT
                                    LEFT JOIN REF_JENIS_KOMPETENSI_PEG_RS GRANDPARENT ON GRANDPARENT.RJKPRS_KODE = PARENT.RJKPRS_PARENT
                                    LEFT JOIN MST_PEGAWAI MP1 ON MP1.MPG_KODE = RKK.MST_PEGAWAI_MPG_KODE_TIM
                                    LEFT JOIN MST_PEGAWAI MB ON MB.MPG_KODE = RKK.MST_PEGAWAI_MPG_KODE_MITRA
                                    LEFT JOIN MST_KEWENANGAN_KOMPET_PEG_RS MKKPR ON MKKPR.MKKPRS_KODE = RKK.MST_KEW_KOMP_PEG_RS_MKKPRS_KD
                                    LEFT JOIN MAP_KEWENGN_KOMPETENSI_PEG MKKP ON MKKP.MKKP_ID = RKK.MAP_KEWEN_KOMPT_PEG_MKKP_ID
                                    LEFT JOIN (
                                        SELECT TBL_JENJANG.MKKP_ID AS ID
                                            ,LISTAGG(RJJF.RJJF_KODE, ', ') AS KODE
                                            ,LISTAGG(RJJF.RJJF_NAMA, ', ') WITHIN
                                                GROUP (
                                                        ORDER BY TBL_JENJANG.KODE_JENJANG
                                                    ) AS JENJANG
                                        FROM (
                                            SELECT TRIM(regexp_substr(MAP.REF_JENJANG_JAB_FUNG_RJJF_KODE, '[^,]+', 1, JENJANG.COLUMN_VALUE)) AS KODE_JENJANG
                                                ,MAP.MKKP_ID
                                            FROM MAP_KEWENGN_KOMPETENSI_PEG MAP
                                                ,TABLE (CAST(MULTISET(SELECT LEVEL FROM DUAL CONNECT BY INSTR(MAP.REF_JENJANG_JAB_FUNG_RJJF_KODE, ',', 1, LEVEL - 1) > 0) AS sys.odciNumberList)) JENJANG
                                            ORDER BY MAP.MKKP_ID
                                                ,JENJANG.COLUMN_VALUE
                                            ) TBL_JENJANG
                                        JOIN REF_JENJANG_JAB_FUNGSIONAL RJJF ON RJJF.RJJF_KODE = TBL_JENJANG.KODE_JENJANG
                                        GROUP BY TBL_JENJANG.MKKP_ID
                                        ) TBL ON TBL.ID = MKKP.MKKP_ID
                                    LEFT JOIN (
                                        SELECT TBL_PK.MKKP_ID AS ID
                                            ,LISTAGG(RLPP.RLPKP_KODE, ', ') AS KODE_PK
                                            ,LISTAGG(RLPP.RLPKP_NAMA, ', ') WITHIN
                                                GROUP (
                                                        ORDER BY TBL_PK.KODE_PK
                                                    ) AS NAMA_PK
                                        FROM (
                                            SELECT TRIM(regexp_substr(MAP.REF_LEVEL_PK_PERAWAT_RLPKP_KD, '[^,]+', 1, PK.COLUMN_VALUE)) AS KODE_PK
                                                ,MAP.MKKP_ID
                                            FROM MAP_KEWENGN_KOMPETENSI_PEG MAP
                                                ,TABLE (CAST(MULTISET(SELECT LEVEL FROM DUAL CONNECT BY INSTR(MAP.REF_LEVEL_PK_PERAWAT_RLPKP_KD, ',', 1, LEVEL - 1) > 0) AS sys.odciNumberList)) PK
                                            ORDER BY MAP.MKKP_ID
                                                ,PK.COLUMN_VALUE
                                            ) TBL_PK
                                        JOIN REF_LEVEL_PK_PERAWAT RLPP ON RLPP.RLPKP_KODE = TBL_PK.KODE_PK
                                        GROUP BY TBL_PK.MKKP_ID
                                        ) PK ON PK.ID = MKKP.MKKP_ID
                                    WHERE TRANS_PENGAJUAN_EKRED_TPE_ID = '".$param['id_pengajuan']."'
                                    AND RKK.TAK_STATUS_APPROVAL_TIM = '1'
                                    ORDER BY TO_NUMBER(TAK_ID) ASC
                                ");        
        if ($query->num_rows() > 0) {
            return $query->result_array();
        } else {
            return NULL;
        }
    }

    public function simpanTtdBAKredensial($param){
        

        $response = array(
            'sukses' => TRUE,       
            'msg' => array(),
            'id' =>''
        );

        $this->db->trans_begin();        

        $id_rekap_sp = trim($param['data']['id_rekap_sp']);
        $id_cat_kpa = $param['data']['id_cat_kpa'];
        $passPhrase = $param['data']['passphrase']['passphrase'];
        $kode_pegawai_login = $param['kode_pegawai_login'];

        if (!empty($param['KODE'])) {
            $isHadir = '';
            $isTtd = '';
            $jabatan = NULL;
               
            if ($param['IS_HADIR'] == 'true') {
                $isHadir = '1';
            }

            if ($param['IS_TTD'] == 'true') {
                $isTtd = '1';
            }

            $this->db->set("TTEP_IS_HADIR", $isHadir);
            $this->db->set("TJEP_IS_TTD_BA", $isTtd);
            $this->db->set("TTEP_LASTUPDATE", 'SYSDATE', FALSE);
            $this->db->set("TTEP_USERUPDATE", $this->session->userdata('userid'));

            $this->db->where('TTEP_ID', $param['KODE']);
            $this->db->update('TRANS_TIM_EKREDENSIAL_PEG');
        }

        if (empty($id_cat_kpa)){
            //$id_cat_kpa = $this->ora_get_sequence('SC_DET_TRANS_MONITORING_ANGG');
            $id_cat_kpa = $this->ora_get_guid(); 
            $this->db->set('DTMA_ID', $id_cat_kpa);
            $this->db->set('DTMA_INSERTDATE', 'SYSDATE', FALSE);
            $this->db->set('DTMA_USERINSERT', $this->session->userdata('userid'));      
            $this->db->insert('DET_TRANS_MONITORING_ANGG'); 

             
            $paramsSimpanPdfFormUsulan = array(
                        'trId' => trim($id_rekap_sp),                  
                        'passphrase' => $passPhrase,
                        'kodePegawaiLogin' => $kode_pegawai_login
                    );


            $simpanFile = $this->simpan_pdf_rekap_spa($paramsSimpanPdfFormUsulan);



            if (!($simpanFile['status'])){
                $res['status'] = $simpanFile['status'];
                $res['msg'] = $simpanFile['msg'];
                $this->db->trans_rollback();
                return $res;

            }else{
                $paramSimpanTtdAnggaran = array(
                        'idTransaksi' =>   trim($id_rekap_sp),                         
                        'idTransDigisign' => $simpanFile['idTransDigisign'],
                        'idPegawai' => $simpanFile['idPegawaiSign'],

                );
                
                

                $simpanTabelTtdAnggaran = $this->simpan_ttd_anggaran($paramSimpanTtdAnggaran);
                
                if (!($simpanTabelTtdAnggaran['status'])){
                    $res['status'] = $simpanTabelTtdAnggaran['status'];
                    $res['msg'] = 'Gagal melakukan verifikasi usulan';
                    $this->db->trans_rollback();
                    return $res;

                }else{
                    $dataTujuanTtd = array(
                            'dataTrans' =>array(
                                            'id_transaksi' =>trim($id_rekap_sp),
                                            'kode_pegawai'=>$simpanFile['idPegawaiSign']
                                            ),
                            'dataTujuan' => array(
                                                '0' => array(
                                                    'kode_pegawai'=>$param['data']['data']['input_kode_pegawai_psl'],
                                                    'tipe_pegawai'=>'pegawai',
                                                    'aplikasi_sign'=>2,
                                                    'jenis_sign'=>'rss',
                                                    ),
                                                '1' => array(
                                                    'kode_pegawai'=>$param['data']['data']['input_kode_pegawai_dirkeu'],
                                                    'tipe_pegawai'=>'pegawai',
                                                    'aplikasi_sign'=>2,
                                                    'jenis_sign'=>'rss',
                                                    ),
                                                '2' => array(
                                                    'kode_pegawai'=>$param['data']['data']['input_kode_pegawai_dirut'],
                                                    'tipe_pegawai'=>'pegawai',
                                                    'aplikasi_sign'=>2,
                                                    'jenis_sign'=>'rss',
                                                    ),
                                                '3' => array(
                                                    'kode_pegawai'=>$param['data']['data']['input_kode_pegawai_ppk'],
                                                    'tipe_pegawai'=>'pegawai',
                                                    'aplikasi_sign'=>2,
                                                    'jenis_sign'=>'rss',
                                                    ),
                                            )
                        );

                    
                    $fw = $this->forrward_sign_rss($dataTujuanTtd);
                 
                    if ($fw['status'] == '0'){
                        $res['status'] = $fw['status'];
                        $res['msg'] = $fw['message'];
                        $this->db->trans_rollback();
                    return $res;

                    }
                    

                }

            }

        }else{
            $this->db->where('DTMA_ID', $id_cat_kpa);
            $this->db->update('DET_TRANS_MONITORING_ANGG');
        }

        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            array_push($response['msg'], 'Data <u><b>berhasil disimpan/diubah</b></u>');
            $response['id'] = $id_cat_kpa;
        } else {
            $this->db->trans_rollback();
            array_push($response['msg'], 'Data <u><b>gagal disimpan/diubah</b></u>');
        }
        return $response;
        

    }
	
}

/*
 * End of file Approval_kredensial_model.php
 * Location: /application/modules/sdm/models/
 */