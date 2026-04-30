<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Fhir_model extends MY_Model {

    function __construct() {
        parent::__construct();
    }

    public function getKunjungan($params=array()) {
        $where = !empty($params['last_tkpas_id']) ? " AND TKP.TKPAS_ID > " . $params['last_tkpas_id'] . " " : '';
        $where .= !empty($params['tkpas_id']) ? " AND TKP.TKPAS_ID = " . $params['tkpas_id'] . " " : '';
        $where .= !empty($params['tgl_kunjungan']) ? " AND TKPAS_TGL_REG > TO_DATE('".$params['tgl_kunjungan']."','DD-MM-YYYY')" : '';
        $where .= !empty($params['include_sent']) ? " " : ' AND TKP.TKPAS_ID_IHS IS NULL';
        $sql = "SELECT
                    TKP.TKPAS_ID,
                    TKP.TKPAS_ID_IHS,
                    TO_CHAR(TKP.TKPAS_TGL_REG,'YYYY-MM-DD') AS TGL_REGISTRASI_YMD,
                    TO_CHAR(TKP.TKPAS_TGL_REG,'YYYY-MM-DD')||'T'||TO_CHAR(TKP.TKPAS_TGL_REG,'HH24:MI:SS')||'+07:00' AS TGL_REGISTRASI,
                    TO_CHAR(TRK.TREGKEL_TGLJAM_KELUAR,'YYYY-MM-DD')||'T'||TO_CHAR(TRK.TREGKEL_TGLJAM_KELUAR,'HH24:MI:SS')||'+07:00' AS TGL_KELUAR,
                    MPG.MPG_KODE,
                    TRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) AS NAMA_DOKTER,
                    TRIM(MPG.MPG_NOKTP) AS MPG_NOKTP,
                    MPG.MPG_ID_IHS,
                    MPAS.MPAS_NAMA,
                    MPAS.MPAS_NORM,
                    TRIM(MPAS.MPAS_NOIDENT) AS MPAS_NOIDENT,
                    MPAS.MPAS_ID_IHS,
                    MINS.MINS_KODE,
                    MINS.MINS_NAMA,
                    MINS.MINS_ID_IHS,
                    TO_NUMBER(REGEXP_SUBSTR(TMPA.TPAWAL_TD,'([0-9]+)',1,1,NULL,1)) AS SISTOLE,
                    TO_NUMBER(REGEXP_SUBSTR(TMPA.TPAWAL_TD,'\/([0-9]+)',1,1,NULL,1)) AS DIASTOLE,
                    TMPA.TPAWAL_SUHU AS SUHU,
                    TMPA.TPAWAL_NADI AS NADI,
                    TMPA.TPAWAL_RESPIRASI AS RESPIRASI,
                    TMPA.TPAWAL_ID AS ID_PEMERIKSAAN_AWAL,
                    (SELECT TIP.TIP_VALUE
                    FROM TRANS_ISIAN_PASIEN TIP
                    JOIN TRANS_KUNJ_PASIEN TKPDIET ON TKPDIET.TKPAS_NOREG = TIP.TIP_NOREG
                    WHERE MST_ISIAN_MIS_KODE = '01699' 
                    AND TIP_NOREG = TKP.TKPAS_NOREG AND ROWNUM = 1) AS DIET,
                    (SELECT TIP.TIP_ID
                    FROM TRANS_ISIAN_PASIEN TIP
                    JOIN TRANS_KUNJ_PASIEN TKPDIET ON TKPDIET.TKPAS_NOREG = TIP.TIP_NOREG
                    WHERE MST_ISIAN_MIS_KODE = '01699' 
                    AND TIP_NOREG = TKP.TKPAS_NOREG AND ROWNUM = 1) AS ID_DIET
                FROM TRANS_KUNJ_PASIEN TKP
                LEFT JOIN TRANS_MR_PEMERIKSAAN_AWAL TMPA ON TMPA.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                JOIN TRANS_MR_PJ_DOKTER_PLY TMPD ON TMPD.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
                JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TKP.TKPAS_NOMR AND MPAS.MPAS_NOIDENT IS NOT NULL
                JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMPD.MST_PEG_MPG_KODE AND MPG.MPG_NOKTP IS NOT NULL AND LENGTH(MPG.MPG_NOKTP) > 5
                JOIN MST_UNIT_INSTALASI MINS ON MINS.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
                WHERE TKPAS_ISBATAL = 0
                AND REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
                AND MINS.MINS_ID_IHS IS NOT NULL
				-- AND MPG.MPG_ID_IHS IS NULL
				-- AND MPAS.MPAS_ID_IHS IS NULL
                $where
                AND ROWNUM < 2
                ORDER BY TKPAS_ID ASC";
        $res = $this->db->query($sql)->result();

        return $res;
    }

    public function getKunjunganLengkap($params=array()) {
        // $sql = "SELECT
        //             TKP.TKPAS_ID
        //         FROM TRANS_KUNJ_PASIEN TKP
        //         LEFT JOIN TRANS_MR_PEMERIKSAAN_AWAL TMPA ON TMPA.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
        //         JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
        //         JOIN TRANS_MR_PJ_DOKTER_PLY TMPD ON TMPD.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
        //         JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TKP.TKPAS_NOMR AND MPAS.MPAS_NOIDENT IS NOT NULL
        //         JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMPD.MST_PEG_MPG_KODE AND MPG.MPG_NOKTP IS NOT NULL AND LENGTH(MPG.MPG_NOKTP) > 5
        //         JOIN MST_UNIT_INSTALASI MINS ON MINS.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
        //         WHERE TKPAS_ISBATAL = 0
        //         AND REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
        //         AND MINS.MINS_ID_IHS IS NOT NULL
        //         AND TKP.TKPAS_ID_IHS IS NULL
        //         -- AND MPG.MPG_ID_IHS IS NULL
        //         -- AND MPAS.MPAS_ID_IHS IS NULL
        //         AND TO_CHAR(TKPAS_TGL_REG,'DD-MM-YYYY') = '".$params['tgl_kunjungan']."'
        //         ORDER BY TKPAS_ID ASC";
        $where = !empty($params['tgl_kunjungan_akhir']) ? " AND TKPAS_TGL_REG BETWEEN TO_DATE('".$params['tgl_kunjungan']."','DD-MM-YYYY') AND TO_DATE('".$params['tgl_kunjungan_akhir']."','DD-MM-YYYY')" : " AND TO_CHAR(TKPAS_TGL_REG,'DD-MM-YYYY') = '".$params['tgl_kunjungan'];
        $sql = "SELECT * FROM (
                    SELECT
                        TKP.TKPAS_ID,
                        (SELECT COUNT(*) FROM TRANS_MR_PEMERIKSAAN_AWAL WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID) AS PEMERIKSAAN,
                        (
                            SELECT COUNT(*) FROM TRANS_MR_CODING_TIND TMCT WHERE TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID AND TMCT.MST_ICD9CM_MICD9CM_KODE IS NOT NULL) AS TINDAKAN,
                        (
                            SELECT COUNT(*) FROM TRANS_PENJUALAN_BRG_MEDIS TPBM
                            INNER JOIN DET_TRANS_JUAL_BRG_MEDIS DTJBM ON DTJBM.DTPBRGM_TPBRGM_ID = TPBM.TPBRGM_ID AND DTJBM.DTPBRGM_ISBATAL = 0
                            LEFT JOIN MST_BARANG_MEDIS MBM ON MBM.MBMDS_KODE = DTJBM.MST_BARANG_MEDIS_MBMDS_KODE
                            LEFT JOIN REF_SATUAN_BARANG RSB ON RSB.RSBRG_KODE = MBM.REF_SATUAN_BARANG_RSBRG_KODE
                            LEFT JOIN TRANS_OBAT_ALKES TOA ON TOA.TR_PENJ_BRG_MDS_ID = TPBM.TPBRGM_ID
                                            AND TOA.TOBTAL_ID = DTJBM.TR_OBAT_ALKES_TOBTAL_ID
                                            AND TOA.TOBTAL_ISBATAL = 0
                            WHERE TPBM.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID AND TPBM.TPBRGM_TGL_JUAL < TKP.TKPAS_TGL_REG+1
                            AND LOWER(RSB.RSBRG_NAMA) = 'tablet'
                            AND TOA.TOBTAL_SIGNA_FREK > 0
                            AND TOA.TOBTAL_SIGNA_JML > 0
                        ) AS OBAT
                    FROM TRANS_KUNJ_PASIEN TKP
                    LEFT JOIN TRANS_MR_PEMERIKSAAN_AWAL TMPA ON TMPA.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                    JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                    JOIN TRANS_MR_PJ_DOKTER_PLY TMPD ON TMPD.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
                    JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TKP.TKPAS_NOMR AND MPAS.MPAS_NOIDENT IS NOT NULL
                    JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMPD.MST_PEG_MPG_KODE AND MPG.MPG_NOKTP IS NOT NULL AND LENGTH(MPG.MPG_NOKTP) > 5
                    JOIN MST_UNIT_INSTALASI MINS ON MINS.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
                    WHERE TKPAS_ISBATAL = 0
                    AND REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
                    AND MINS.MINS_ID_IHS IS NOT NULL
                    AND TKP.TKPAS_ID_IHS IS NULL
                    AND MPG.MPG_ID_IHS IS NOT NULL
                    AND LENGTH(MPAS.MPAS_ID_IHS) > 1
                    $where
                    -- AND MPG.MPG_ID_IHS IS NULL
                    -- AND MPAS.MPAS_ID_IHS IS NULL
                    --AND TKPAS_TGL_REG > SYSDATE-90
                ) A
                WHERE A.PEMERIKSAAN > 0
                -- AND A.OBAT > 0
                -- AND A.TINDAKAN > 0
                ORDER BY TKPAS_ID ASC";
        $res = $this->db->query($sql)->result();

        return $res;
    }

    public function getKunjunganLab($params=array()) {
        $ret = array('status'=>0);
        if (!empty($params['tgl_kunjungan'])) {
            $sql = "SELECT * FROM (
                SELECT TKP1.TKPAS_ID AS ID_KUNJ_UTAMA, THL.THLIS_TGL_ORDER AS TGL_ORDER, THL.THLIS_TGL_TERIMA_HASIL AS TGL_TERIMA, THL.TRANS_KUNJ_PASIEN_TKPAS_ID AS ID_KUNJ, THL.THLIS_NOMR AS NORM, MP.MPAS_NAMA AS NAMA, TKP1.TKPAS_ID_IHS AS ID_ENCOUNTER, TKP1.TKPAS_TGL_REG AS TGL_REGISTRASI
                FROM TRANS_HASIL_LIS THL
                JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = THL.TRANS_KUNJ_PASIEN_TKPAS_ID
                JOIN MST_PASIEN MP ON MP.MPAS_NORM = THL.THLIS_NOMR
                JOIN DET_TRANS_HASIL_LIS DTHL ON DTHL.TR_HASIL_LIS_THLIS_ID = THL.THLIS_ID 
                LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = THL.MST_PRODUK_MPRO_KODE
                LEFT JOIN TRANS_DET_WO_PENUNJANG TDWO ON TDWO.TDWPEN_ID = THL.TR_DET_WO_PNJNG_TDWPEN_ID
                JOIN TRANS_WO_PENUNJANG TWO ON TWO.TWPEN_ID = TDWO.TRANS_WO_PENUNJANG_TWPEN_ID
                LEFT JOIN TRANS_WO_PENUNJANG TWO ON TWO.TWPEN_ID = TDWO.TRANS_WO_PENUNJANG_TWPEN_ID
                JOIN TRANS_KUNJ_PASIEN TKP1 ON TKP1.TKPAS_ID = TWO.TRANS_KUNJ_PASIEN_TKPAS_ID                        
                LEFT JOIN REF_GRUP_TIND_PENUNJANG RGTP ON RGTP.RGTPEN_KODE = TDWO.REF_GRUP_TIND_PEN_RGTPEN_KODE
                LEFT JOIN MST_DET_TIND_PENUNJANG MDTP ON MDTP.MST_PROD_MPRO_KODE = MPRO.MPRO_KODE AND MDTP.REF_GRP_TND_PNJG_RGTPN_KD = RGTP.RGTPEN_KODE
                LEFT JOIN MST_PEGAWAI MPGA ON MPGA.MPG_KODE = DTHL.MST_PEGAWAI_MPG_KODE_ANALIS
                LEFT JOIN MST_PEGAWAI MPGD ON MPGD.MPG_KODE = DTHL.MST_PEGAWAI_MPG_KODE_DOKTER
                LEFT JOIN TRANS_VERIF_DOKTER_FINAL_LIS TVFL ON TVFL.TRANS_KUNJ_PASIEN_TKPAS_ID = THL.TRANS_KUNJ_PASIEN_TKPAS_ID
                LEFT JOIN MST_PEGAWAI MPGF ON MPGF.MPG_KODE = TVFL.MST_PEG_MPG_KODE_VERIF_FINAL
                WHERE
                DTHLIS_KODE_LOINC_KOMPONEN IS NOT NULL
                AND DTHL.DTHLIS_IS_VERIF_ANALIS = 1
                AND THL.MST_VENDOR_APP_MVA_KODE IN('01', '09', '99')
                AND DTHL.MST_VENDOR_APP_MVA_KODE IN('01', '09', '99') 
                AND DTHL.DTHLIS_IS_VERIF_DOKTER = '1'
                AND TWO.MST_UNIT_INSTALASI_MINS_KD_AWL LIKE '01%'
                AND TO_CHAR(THL.THLIS_TGL_ORDER, 'DD-MM-YYYY') = '".$params['tgl_kunjungan']."'
                  GROUP BY THL.THLIS_TGL_ORDER, THL.TRANS_KUNJ_PASIEN_TKPAS_ID, THL.THLIS_NOMR, MP.MPAS_NAMA, TKP1.TKPAS_ID_IHS, TKP1.TKPAS_TGL_REG, THL.THLIS_TGL_TERIMA_HASIL, TKP1.TKPAS_ID
                ) A
              WHERE ROWNUM < 51
              ORDER BY A.ID_KUNJ_UTAMA DESC";
            $res = $this->db->query($sql)->result();
            if (!empty($res)) {
                $ret['status'] = 1;
                $ret['data'] = $res;
            }
        }

        return $ret;
    }

    public function getDiagnosis($params=array()){
        if (!empty($params['tkpas'])) {
            /* backup PatrickStar 2023-10-27
            $sql = "SELECT MAX(ID_DIAGNOSA), JENIS_DIAGNOSA, KODE, PENYAKIT FROM (
                    SELECT DTDAKHIR_ID AS ID_DIAGNOSA, TMD.REF_JNS_DGNS_RJDG_KD AS JENIS_DIAGNOSA, MICD.MICD10_KODE AS KODE, MICD.MICD10_PENYAKIT AS PENYAKIT FROM TRANS_MR_DIAGNOSA TMD
                    JOIN MST_ICD10CODE MICD ON MICD.MICD10_KODE = TMD.MST_ICD10CD_MICD10_KD
                    WHERE TR_KUNJ_PAS_TKPAS_ID = ".$params['tkpas']." AND NVL(DTDAKHIR_ISBATAL,0) = 0
                    ORDER BY TMD.DTDAKHIR_ID ASC
                    ) X GROUP BY JENIS_DIAGNOSA, KODE, PENYAKIT";
                    */
            // query baru: diagnosa tidak boleh sama
            $sql = "
                SELECT
                    X.ID_DIAGNOSA,
                    X.JENIS_DIAGNOSA,
                    X.KODE,
                    X.PENYAKIT
                FROM (
                    SELECT
                        DTDAKHIR_ID AS ID_DIAGNOSA,
                        TMD.REF_JNS_DGNS_RJDG_KD AS JENIS_DIAGNOSA,
                        MICD.MICD10_KODE AS KODE,
                        MICD.MICD10_PENYAKIT AS PENYAKIT,
                        row_number() OVER (PARTITION BY MICD.MICD10_KODE ORDER BY (CASE WHEN TMD.REF_JNS_DGNS_RJDG_KD = '01' THEN '9998' ELSE TMD.REF_JNS_DGNS_RJDG_KD END) ASC) RN
                    FROM TRANS_MR_DIAGNOSA TMD
                    JOIN MST_ICD10CODE MICD ON MICD.MICD10_KODE = TMD.MST_ICD10CD_MICD10_KD
                    WHERE TR_KUNJ_PAS_TKPAS_ID = " . $params['tkpas'] . " AND NVL(DTDAKHIR_ISBATAL,0) = 0
                    ORDER BY TMD.DTDAKHIR_ID ASC
                ) X
                WHERE X.RN = 1
            ";
            $res = $this->db->query($sql)->result();
            return $res;
        }
    }

    public function getProcedure($params=array()){
        if (!empty($params['tkpas'])) {
            $sql = "SELECT
                        TMCT.TMRCTIND_ID AS ID_PROCEDURE,
                        TMCT.MST_ICD9CM_MICD9CM_KODE AS KODE,
                        ICD9.ICD9CM_KETERANGAN AS ICD9_DISPLAY,
                        TO_CHAR(TMCT.TMRCTIND_TGL,'YYYY-MM-DD')||'T'||TO_CHAR(TMCT.TMRCTIND_TGL,'HH24:MI:SS')||'+07:00' AS TGL_TINDAKAN,
                        TMCT.TMRCTIND_DESKRIPSI_TIND AS NOTE
                    FROM TRANS_KUNJ_PASIEN TKP
                    LEFT JOIN TRANS_MR_CODING_TIND TMCT ON TMCT.TMRCTIND_NOREG = TKP.TKPAS_NOREG AND TMCT.TMRCTIND_ISBATAL = 0 AND TMCT.MST_ICD9CM_MICD9CM_KODE IS NOT NULL
                    JOIN MST_ICD9CM ICD9 ON ICD9.ICD9CM_KODE = TMCT.MST_ICD9CM_MICD9CM_KODE
                    WHERE REF_JENIS_PELAYANAN_RJPLY_KODE = '01' AND TKPAS_ISBATAL = 0 AND TKP.TKPAS_ID = " . $params['tkpas'];
            $res = $this->db->query($sql)->result();
            return $res;
        }
    }

    public function getMedication($params=array()){
        if (!empty($params['tkpas'])) {
            $tgl_awal_penjualan = $tgl_akhir_penjualan = $params['tgl_registrasi_ymd'];
            $sql = "SELECT TPBM.TPBRGM_ID AS ID_OBAT
                        ,MBK.MBMK_KODE_PA_KFA AS KODE_KFA_93
                        ,MBK.MBMK_NAMA_PA_KFA AS NAMA_OBAT
                        ,MBK.MBMK_KODE_PV_KFA AS KODE_KFA_92
                        ,MBK.MBMK_NAMA_PV_KFA AS NAMA_KFA_92
                        ,TPBM.TRANS_KUNJ_TKPAS_ID
                        ,TO_CHAR(TPBM.TPBRGM_TGL_JUAL,'YYYY-MM-DD') AS TGL_JUAL
                        ,TPBM.TPBRGM_NO_FAKTUR AS NO_FAKTUR
                        ,MBM.MBMDS_KODE AS KODE_OBAT
                        ,TRIM(MBM.MBMDS_NAMA_DAGANG) AS NAMA_OBAT_RS
                        ,COALESCE(PAKET.QTY, RACIK.QTY, DTJBM.DTPBRGM_QTY_JUAL) AS QTY_JUAL
                        ,NVL(RETUR.DTRPBFBM_JML_RETUR, 0) AS QTY_RETUR
                        ,MBMDS_KEKUATAN
                        ,RSKO.RSKO_NAMA
                        ,MBMDS_VOLUME
                        ,TOA.TOBTAL_SIGNA_FREK AS SIGNA_FREK
                        ,TOA.TOBTAL_SIGNA_JML AS SIGNA_JML
                        ,CASE 
                            WHEN TOA.TOBTAL_SIGNA_FREK <= 0
                                THEN '-'
                            WHEN RKBM.RKBRGM_KODE = 'TK'
                                OR RKBM.RKBRGM_KODE = 'PW'
                                OR RKBM.RKBRGM_KODE = 'IN'
                                THEN TOA.TOBTAL_SIGNA_FREK || ' x ' || TOA.TOBTAL_SIGNA_JML || ' ' || LOWER(RSB.RSBRG_NAMA)
                            ELSE TOA.TOBTAL_SIGNA_FREK || ' x ' || NVL(NULLIF(MBMDS_VOLUME, '0'), TOA.TOBTAL_SIGNA_JML) || ' ' || LOWER(COALESCE(RSVO.RSVO_NAMA, RSKO.RSKO_NAMA))
                            END AS SIGNA
                        ,CEIL( CASE 
                            WHEN TOA.TOBTAL_SIGNA_FREK <= 0
                                THEN 0
                            WHEN RKBM.RKBRGM_KODE = 'TK'
                                OR RKBM.RKBRGM_KODE = 'PW'
                                OR RKBM.RKBRGM_KODE = 'IN'
                                THEN COALESCE(PAKET.QTY, RACIK.QTY, DTJBM.DTPBRGM_QTY_JUAL) / NVL(NULLIF(TOA.TOBTAL_SIGNA_FREK, 0), 1) / NVL(NULLIF(TOA.TOBTAL_SIGNA_JML, 0), 1)
                            ELSE COALESCE(PAKET.QTY, RACIK.QTY, DTJBM.DTPBRGM_QTY_JUAL) / NVL(NULLIF(TOA.TOBTAL_SIGNA_FREK, 0), 1) / NVL(NULLIF(MBMDS_VOLUME, '0'), TOA.TOBTAL_SIGNA_JML)
                            END ) AS JML_HARI_PEMBERIAN
                        ,RKBM.RKBRGM_NAMA AS KELOMPOK
                        ,LOWER(RSB.RSBRG_NAMA) AS SATUAN
                        ,DTJBM.DTPBRGM_IS_RACIKAN AS IS_RACIKAN
                        ,DTJBM.DTPBRGM_IS_PAKET AS IS_PAKET
                        ,PAKET.NAMA_PAKET
                        ,BATCH.TDNP_NOBATCH
                        ,TO_CHAR(CASE WHEN BATCH.TDNP_TGL_ED - SYSDATE > 1824 THEN SYSDATE + 1824 ELSE BATCH.TDNP_TGL_ED END,'YYYY-MM-DD') || 'T' || TO_CHAR(BATCH.TDNP_TGL_ED,'HH24:MI:SS') || '+07:00' AS TGL_EXP_YMD
                    FROM TRANS_PENJUALAN_BRG_MEDIS TPBM
                    INNER JOIN DET_TRANS_JUAL_BRG_MEDIS DTJBM ON DTJBM.DTPBRGM_TPBRGM_ID = TPBM.TPBRGM_ID
                        AND DTJBM.DTPBRGM_ISBATAL = 0
                    LEFT JOIN (
                        SELECT DET_TRN_JL_BRG_MDS_DTPBRGM_ID AS TPBM_ID
                            ,MST_BARANG_MEDIS_MBMDS_KODE AS KODE_BARANG
                            ,DTRACIK_QTY AS QTY
                            ,DTRACIK_HARGA_DASAR AS HARGA_DASAR
                            ,DTRACIK_MARGIN AS MARGIN
                            ,DET_TRN_JL_BRG_MDS_DTPBRGM_ID AS DTPBRGM_ID
                        FROM DET_TRANS_RACIKAN
                        WHERE NVL(DTRACIK_ISBATAL, 0) = 0
                        ) RACIK ON RACIK.DTPBRGM_ID = DTJBM.DTPBRGM_ID
                    LEFT JOIN (
                        SELECT TRANS_DET_JUAL_OBAT_PAKET.MST_BRG_MDS_MBMDS_KODE AS KODE_BARANG
                            ,MST_PAKET_TARIF_BRG_MEDIS.MPTBM_NAMA AS NAMA_PAKET
                            ,TRANS_DET_JUAL_OBAT_PAKET.TDJOPKT_QTY AS QTY
                            ,NVL(MPTBM_TUSLAG, 0) AS TUSLAH
                            ,TRANS_DET_JUAL_OBAT_PAKET.TDJOPKT_DTPBRGM_ID AS DTPBRGM_ID
                        FROM TRANS_DET_JUAL_OBAT_PAKET
                        INNER JOIN MST_PAKET_TARIF_BRG_MEDIS ON MST_PAKET_TARIF_BRG_MEDIS.MPTBM_KODE = TRANS_DET_JUAL_OBAT_PAKET.MST_TRF_PKT_MPTBM_KODE
                        WHERE NVL(TDJOPKT_ISBATAL, 0) = 0
                            AND TRANS_DET_JUAL_OBAT_PAKET.TDJOPKT_QTY > 0
                        ) PAKET ON PAKET.DTPBRGM_ID = DTJBM.DTPBRGM_ID
                    LEFT JOIN MST_BARANG_MEDIS MBM ON MBM.MBMDS_KODE = COALESCE(DTJBM.MST_BARANG_MEDIS_MBMDS_KODE, RACIK.KODE_BARANG, PAKET.KODE_BARANG)
                    INNER JOIN MAP_BARANG_MEDIS_MASTER_KFA MBMMK ON MBMMK.MST_BARANG_MEDIS_MBMDS_KODE = MBM.MBMDS_KODE
                    INNER JOIN MST_BARANG_MEDIS_KFA MBK ON MBMMK.MST_BRG_MDS_KFA_MBMK_KODE = MBK.MBMK_KODE
                    LEFT JOIN REF_SATUAN_KEKUATAN_OBAT RSKO ON RSKO.RSKO_KODE = MBM.REF_SAT_BRG_RSBRG_KODE_KUAT
                    LEFT JOIN REF_KEL_BARANG_MEDIS RKBM ON RKBM.RKBRGM_KODE = MBM.REF_KEL_BRNG_MDS_RKBRGM_KODE
                    LEFT JOIN REF_SATUAN_BARANG RSB ON RSB.RSBRG_KODE = MBM.REF_SATUAN_BARANG_RSBRG_KODE
                    LEFT JOIN REF_SATUAN_KEKUATAN_OBAT RSKO ON RSKO.RSKO_KODE = MBM.REF_SAT_BRG_RSBRG_KODE_KUAT
                    LEFT JOIN REF_SATUAN_VOLUME_OBAT RSVO ON RSVO.RSVO_KODE = MBM.REF_SAT_BRG_RSBRG_KODE_VOLUME
                    LEFT JOIN TRANS_OBAT_ALKES TOA ON TOA.TR_PENJ_BRG_MDS_ID = TPBM.TPBRGM_ID
                        AND TOA.TOBTAL_ID = DTJBM.TR_OBAT_ALKES_TOBTAL_ID
                        AND TOA.TOBTAL_ISBATAL = 0
                    LEFT JOIN (
                        SELECT TRPBM.TRPBFBM_NO_FAKTUR
                            ,DRPBM.MST_BR_MDS_MBMDS_KD
                            ,SUM(DRPBM.DTRPBFBM_JML_RETUR) AS DTRPBFBM_JML_RETUR
                        FROM TRANS_RETUR_PASIEN_BRG_MEDIS TRPBM
                        LEFT JOIN DET_RETUR_PASIEN_BRG_MEDIS DRPBM ON DRPBM.TR_RT_PSN_BR_MD_TRPBFBM_ID = TRPBM.TRPBFBM_ID
                            AND NVL(DRPBM.DTRPBFBM_ISBATAL, 0) = 0
                        WHERE NVL(TRPBM.TRPBFBM_ISBATAL, 0) = 0
                            AND TRPBM.TRPBFBM_TGL >= TO_DATE('$tgl_awal_penjualan', 'YYYY-MM-DD')
                            AND TRPBM.TRPBFBM_TGL < TO_DATE('$tgl_akhir_penjualan', 'YYYY-MM-DD') + 2
                        GROUP BY TRPBM.TRPBFBM_NO_FAKTUR
                            ,DRPBM.MST_BR_MDS_MBMDS_KD
                        ) RETUR ON RETUR.TRPBFBM_NO_FAKTUR = TPBM.TPBRGM_NO_FAKTUR
                        AND RETUR.MST_BR_MDS_MBMDS_KD = DTJBM.MST_BARANG_MEDIS_MBMDS_KODE
                    INNER JOIN (
                        SELECT D.MST_BARANG_MEDIS_MBMDS_KODE
                            ,B.TDNP_NOBATCH
                            ,B.TDNP_TGL_ED
                            ,ROW_NUMBER() OVER (
                                PARTITION BY D.MST_BARANG_MEDIS_MBMDS_KODE ORDER BY B.TDNP_TGL_ED DESC
                                ) AS RN
                        FROM DET_TRANS_PENERIMAAN_BRG_MEDIS D
                        INNER JOIN TRANS_DET_NOBATCH_PENERIMAAN B ON B.TR_PRM_BRG_MD_TPNRBM_ID = D.TR_PRM_BRG_MD_TPNRBM_ID
                            AND B.MST_BARANG_MEDIS_MBMDS_KODE = D.MST_BARANG_MEDIS_MBMDS_KODE
                        ORDER BY D.MST_BARANG_MEDIS_MBMDS_KODE
                            ,B.TDNP_TGL_ED DESC
                        ) BATCH ON BATCH.MST_BARANG_MEDIS_MBMDS_KODE = MBM.MBMDS_KODE
                        AND BATCH.RN = 1 AND BATCH.TDNP_TGL_ED IS NOT NULL

                    WHERE TPBM.TPBRGM_ISBATAL = '0'
                        AND TPBM.TRANS_KUNJ_TKPAS_ID = ".$params['tkpas']."
                        -- AND TPBRGM_NOREG = '012801202200333728013'
                        -- AND TPBRGM_NOMR = '01888861'
                        AND TPBM.TPBRGM_TGL_JUAL >= TO_DATE('$tgl_awal_penjualan', 'YYYY-MM-DD')
                        AND TPBM.TPBRGM_TGL_JUAL < TO_DATE('$tgl_akhir_penjualan', 'YYYY-MM-DD')+2
                        AND LOWER(RSB.RSBRG_NAMA) = 'tablet'
                        AND TOA.TOBTAL_SIGNA_FREK > 0
                        AND TOA.TOBTAL_SIGNA_JML > 0
                    ORDER BY TRIM(MBM.MBMDS_NAMA_DAGANG) ASC";
            $res = $this->db->query($sql)->result();
            return $res;
        }
    }

    public function getLaboratoryData($params=array()){
        $ret = array();
        if (!empty($params['tkpas'])) {
            $sql = "SELECT
                        TKP.TKPAS_ID_IHS AS ID_ENCOUNTER,
                        TKP.TKPAS_ID AS TKPAS_ID_ENCOUNTER,
                        TO_CHAR(THL.THLIS_TGL_ORDER,'YYYY-MM-DD')||'T'||TO_CHAR(THL.THLIS_TGL_ORDER,'HH24:MI:SS')||'+07:00' AS TGL_ORDER,
                        TWO.TWPEN_ID AS ID_PERMINTAAN,
                        TDWO.TDWPEN_SAMPLEID AS SAMPLE_ID,
                        THL.TRANS_KUNJ_PASIEN_TKPAS_ID,
                        TWO.MST_UNIT_INSTALASI_MINS_KD_AWL AS KODE_INST_ASAL,
                        RGTP.RGTPEN_NOURUT AS NO_URUT_GROUP,
                        DTHL.DTHLIS_URUTAN AS NO_URUT,
                        RGTP.RGTPEN_KODE AS KODE_GROUP,
                        RGTP.RGTPEN_NAMA AS NAMA_GROUP,
                        RGTP.RGTPEN_PARENT,
                        THL.MST_PRODUK_MPRO_KODE AS KODE_PRODUK,
                        MPRO.MPRO_NAMA AS NAMA_PRODUK,
                        MPL.MPLOINC_KODE_LOINC,
                        MPL.MPLOINC_NAMA_LOINC,
                        DTHL.DTHLIS_NAMA_KOMPONEN AS NAMA_KOMPONEN,
                        DTHL.DTHLIS_NILAI AS HASIL,
                        '\"valueQuantity\": { ' ||
                                '\"value\": ' || DTHL.DTHLIS_NILAI || ', ' ||
                                '\"unit\": \"' || DTHL.DTHLIS_KODE_SATUAN_UCUM || '\", ' ||
                                '\"system\": \"http://unitsofmeasure.org\", ' ||
                                '\"code\": \"' || DTHL.DTHLIS_NAMA_SATUAN_UCUM || '\" ' ||
                            '}' AS valueQuantity,
                        DTHL.DTHLIS_NILAI_REV AS NILAI_RUJUKAN,
                        REGEXP_SUBSTR(DTHL.DTHLIS_NILAI_REV, '[^-]+',1,1) AS LOW,
                        REGEXP_SUBSTR(DTHL.DTHLIS_NILAI_REV, '[^-]+',1,2) AS HIGH,
                        '\"referenceRange\": [ ' ||
                                '{ ' ||
                                    '\"low\": { ' ||
                                        '\"value\": ' || REGEXP_SUBSTR(DTHL.DTHLIS_NILAI_REV, '[^-]+',1,1) || ' , ' ||
                                        '\"unit\": \"' || DTHL.DTHLIS_KODE_SATUAN_UCUM || '\", ' ||
                                        '\"system\": \"http://unitsofmeasure.org\", ' ||
                                        '\"code\": \"' || DTHL.DTHLIS_NAMA_SATUAN_UCUM || '\" ' ||
                                    '}, ' ||
                                    '\"high\": { ' ||
                                        '\"value\": ' || REGEXP_SUBSTR(DTHL.DTHLIS_NILAI_REV, '[^-]+',1,2) || ' , ' ||
                                        '\"unit\": \"' || DTHL.DTHLIS_KODE_SATUAN_UCUM || '\", ' ||
                                        '\"system\": \"http://unitofmeasure.org\", ' ||
                                        '\"code\": \"' || DTHL.DTHLIS_NAMA_SATUAN_UCUM || '\" ' ||
                                    '} ' ||
                                '} ' ||
                            '] ' AS referenceRange,

                        CASE
                            
                            WHEN DTHL.DTHLIS_LEVEL = 'LH' AND DTHL.DTHLIS_REMARKS = '*'
                            THEN CASE
                                      WHEN TRIM(REGEXP_SUBSTR(DTHL.DTHLIS_NILAI_REV, '[^-]+',1,1))  > CAST(DTHL.DTHLIS_NILAI AS FLOAT)
                                      THEN '\"interpretation\": [ '||
                                               '{ ' ||
                                                   '\"coding\": [ ' ||
                                                        '{ ' ||
                                                             '\"system\": \"http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation\", ' ||
                                                             '\"code\": \"L\", ' ||
                                                             '\"display\": \"Low\" ' ||
                                                        '} ' ||
                                                   '] ' ||
                                               '} ' ||
                                           '] '
                                      
                                      WHEN TRIM(REGEXP_SUBSTR(DTHL.DTHLIS_NILAI_REV, '[^-]+',1,2)) < CAST(DTHL.DTHLIS_NILAI AS FLOAT)
                                      THEN '\"interpretation\": [ '||
                                               '{ ' ||
                                                   '\"coding\": [ ' ||
                                                        '{ ' ||
                                                             '\"system\": \"http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation\", ' ||
                                                             '\"code\": \"H\", ' ||
                                                             '\"display\": \"High\" ' ||
                                                        '} ' ||
                                                   '] ' ||
                                               '} ' ||
                                           '] '
                            
                                 END
                                 
                            WHEN DTHL.DTHLIS_LEVEL = 'LH' AND DTHL.DTHLIS_REMARKS = '*'
                            THEN CASE
                                      WHEN TRIM(REGEXP_SUBSTR(DTHL.DTHLIS_NILAI_REV, '[^-]+',1,1))  > CAST(DTHL.DTHLIS_NILAI AS FLOAT)
                                      THEN '\"interpretation\": [ '||
                                               '{ ' ||
                                                    '\"coding\": [ ' ||
                                                         '{ ' ||
                                                              '\"system\": \"http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation\", ' ||
                                                              '\"code\": \"LL\", ' ||
                                                              '\"display\": \"Critical low\" ' ||
                                                         '} ' ||
                                                    '] ' ||
                                               '} ' ||
                                           '] '
                            
                                      
                                      WHEN TRIM(REGEXP_SUBSTR(DTHL.DTHLIS_NILAI_REV, '[^-]+',1,2)) < CAST(DTHL.DTHLIS_NILAI AS FLOAT)
                                      THEN '\"interpretation\": [ '||
                                               '{ ' ||
                                                    '\"coding\": [ ' ||
                                                         '{ ' ||
                                                              '\"system\": \"http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation\", ' ||
                                                              '\"code\": \"HH\", ' ||
                                                              '\"display\": \"Critical high\" ' ||
                                                         '} ' ||
                                                    '] ' ||
                                               '} ' ||
                                           '] '
                                 END
                                 
                            ELSE '\"interpretation\": [ '||
                                     '{ ' ||
                                          '\"coding\": [ ' ||
                                               '{ ' ||
                                                    '\"system\": \"http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation\", ' ||
                                                    '\"code\": \"N\", ' ||
                                                    '\"display\": \"Normal\" ' ||
                                               '} ' ||
                                          '] ' ||
                                     '} ' ||
                                 '] '

                        END interpretation,
                        NVL(DTHL.DTHLIS_INFORMASI, '') AS INFORMASI,
                        DTHL.DTHLIS_METODE AS METODE,
                        DTHL.DTHLIS_CATATAN AS CATATAN,
                        NVL(DTHL.DTHLIS_IS_VERIF_ANALIS, '0') AS IS_VERIF_ANALIS,
                        TO_CHAR(DTHL.DTHLIS_TGL_VERIF_ANALIS,'YYYY-MM-DD')||'T'||TO_CHAR(DTHL.DTHLIS_TGL_VERIF_ANALIS,'HH24:MI:SS')||'+07:00' AS TGL_VERIF_ANALIS,
                        TRIM(NVL(DTHL.NAMA_ANALIS_VERIF, MPGA.MPG_GELAR_DEPAN||' '||INITCAP(MPGA.MPG_NAMA)||' '||MPGA.MPG_GELAR_BELAKANG)) AS NAMA_ANALIS,
                        MPGA.MPG_NOKTP AS NIK_ANALIS, 
                        MPGA.MPG_ID_IHS AS ID_IHS_ANALIS,
                        MPGA.MPG_KODE AS KODE_PEGAWAI_ANALIS,
                        NVL(DTHL.DTHLIS_IS_VERIF_DOKTER, '0') AS IS_VERIF_DOKTER,
                        TO_CHAR(DTHL.DTHLIS_TGL_VERIF_DOKTER,'YYYY-MM-DD')||'T'||TO_CHAR(DTHL.DTHLIS_TGL_VERIF_DOKTER,'HH24:MI:SS')||'+07:00' AS TGL_VERIF_DOKTER,
                        TRIM(NVL(DTHL.NAMA_DOKTER_VERIF, MPGD.MPG_GELAR_DEPAN||' '||INITCAP(MPGD.MPG_NAMA)||' '||MPGD.MPG_GELAR_BELAKANG)) AS NAMA_DOKTER,
                        TO_CHAR(DTHL.DTHLIS_TGL_VERIF_DOKTER+7,'YYYY-MM-DD')||'T'||TO_CHAR(DTHL.DTHLIS_TGL_VERIF_DOKTER+7,'HH24:MI:SS')||'+07:00' AS TGL_BERLAKU_SAMPAI,
                        MPGD.MPG_NOKTP AS NIK_DOKTER, 
                        MPGD.MPG_ID_IHS AS ID_IHS_DOKTER,
                        MPGD.MPG_KODE AS KODE_PEGAWAI_DOKTER,
                        CASE 
                            WHEN DTHL.DTHLIS_KODE_KOMP_PARENT IS NOT NULL THEN 1
                            ELSE 0
                        END SUB_KOMPONEN,
                        CASE 
                            WHEN NVL(DTHL.DTHLIS_IS_GRUP, '0') = '1' THEN 1
                            WHEN DTHL.DTHLIS_KODE_KOMP_PARENT IS NULL AND TRIM(DTHL.DTHLIS_NILAI) = '.' THEN 1
                            ELSE 0
                        END IS_HEADER,
                        DTHL.DTHLIS_KODE_KOMPONEN AS KODE_KOMPONEN,
                        DTHL.DTHLIS_KODE_KOMP_PARENT AS KODE_KOMPONEN_PARENT,
                        DTHL.MST_VENDOR_APP_MVA_KODE AS KODE_VENDOR,
                        CASE 
                            WHEN NVL(DTHL.DTHLIS_STATUS_KRITIS, '0') = '1' OR UPPER(DTHL.DTHLIS_STATUS_KRITIS) = 'H' OR UPPER(DTHL.DTHLIS_STATUS_KRITIS) = 'L' THEN 1
                            ELSE 0
                        END STATUS_KRITIS,
                        CASE 
                            WHEN UPPER(DTHL.DTHLIS_LEVEL) = 'N' THEN 1
                            ELSE 0
                        END STATUS_NORMAL,
                        NVL(TVFL.TVDFL_IS_VERIF_DOKTER_FINAL, '0') AS IS_VERIF_DPJP,
                        TO_CHAR(TVFL.TVDFL_TGL_VERIF_DOKTER_FINAL, 'DD/MM/YYYY HH24:MI:SS') AS TGL_VERIF_DPJP,
                        TRIM(MPGF.MPG_GELAR_DEPAN||' '||INITCAP(MPGF.MPG_NAMA)||' '||MPGF.MPG_GELAR_BELAKANG) AS NAMA_DPJP,
                        NVL(MDTP.MDTLAB_IS_MONITORING, '1') AS IS_MONITOR,
                        DTHL.DTHLIS_KODE_LOINC_KOMPONEN, 
                        DTHL.DTHLIS_KODE_SAMPEL_FHIR, 
                        DTHL.DTHLIS_KODE_SUBLAB_FHIR, 
                        DTHL.DTHLIS_KODE_SATUAN_UCUM, 
                        DTHL.DTHLIS_KODE_MTD_AMBIL_SAMPLE, 
                        DTHL.DTHLIS_NAMA_LOINC_KOMPONEN, 
                        DTHL.DTHLIS_NAMA_SAMPEL_FHIR, 
                        DTHL.DTHLIS_NAMA_SUBLAB_FHIR, 
                        DTHL.DTHLIS_NAMA_SATUAN_UCUM, 
                        DTHL.DTHLIS_NAMA_MTD_AMBIL_SAMPLE, 
                        CASE 
                            WHEN UPPER(DTHL.DTHLIS_NILAI_UCUM) IS NULL THEN DTHL.DTHLIS_NILAI
                            ELSE DTHL.DTHLIS_NILAI_UCUM
                        END NILAI_UCUM,
                        DTHL.DTHLIS_TIPE_HASIL,
                        TO_CHAR(TDWO.TDWPEN_TGL_TERIMA,'YYYY-MM-DD')||'T'||TO_CHAR(TDWO.TDWPEN_TGL_TERIMA,'HH24:MI:SS')||'+07:00' AS TGL_SAMPLE_DITERIMA,
                        DTHL.DTHLIS_ID_DATA_SYNC AS DIAGNOSTIC_REPORT_ID_IHS,
                        DTHL.DTHLIS_ID
                        FROM TRANS_HASIL_LIS THL
                        JOIN DET_TRANS_HASIL_LIS DTHL ON DTHL.TR_HASIL_LIS_THLIS_ID = THL.THLIS_ID
                        LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = THL.MST_PRODUK_MPRO_KODE
                        JOIN MAP_PRODUK_LOINC MPL ON MPL.MST_PRODUK_MPRO_KODE = MPRO.MPRO_KODE
                        LEFT JOIN TRANS_DET_WO_PENUNJANG TDWO ON TDWO.TDWPEN_ID = THL.TR_DET_WO_PNJNG_TDWPEN_ID
                        LEFT JOIN TRANS_WO_PENUNJANG TWO ON TWO.TWPEN_ID = TDWO.TRANS_WO_PENUNJANG_TWPEN_ID
                        LEFT JOIN REF_GRUP_TIND_PENUNJANG RGTP ON RGTP.RGTPEN_KODE = TDWO.REF_GRUP_TIND_PEN_RGTPEN_KODE
                        LEFT JOIN MST_DET_TIND_PENUNJANG MDTP ON MDTP.MST_PROD_MPRO_KODE = MPRO.MPRO_KODE AND MDTP.REF_GRP_TND_PNJG_RGTPN_KD = RGTP.RGTPEN_KODE
                        LEFT JOIN MST_PEGAWAI MPGA ON MPGA.MPG_KODE = DTHL.MST_PEGAWAI_MPG_KODE_ANALIS
                        LEFT JOIN MST_PEGAWAI MPGD ON MPGD.MPG_KODE = DTHL.MST_PEGAWAI_MPG_KODE_DOKTER
                        LEFT JOIN TRANS_VERIF_DOKTER_FINAL_LIS TVFL ON TVFL.TRANS_KUNJ_PASIEN_TKPAS_ID = THL.TRANS_KUNJ_PASIEN_TKPAS_ID
                        JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TWO.TRANS_KUNJ_PASIEN_TKPAS_ID
                        LEFT JOIN MST_PEGAWAI MPGF ON MPGF.MPG_KODE = TVFL.MST_PEG_MPG_KODE_VERIF_FINAL
                        WHERE
                        DTHLIS_KODE_LOINC_KOMPONEN IS NOT NULL
                        AND THL.TRANS_KUNJ_PASIEN_TKPAS_ID = " . $params['tkpas'] . "
                        AND THL.MST_VENDOR_APP_MVA_KODE IN('01', '09', '99')
                        AND DTHL.MST_VENDOR_APP_MVA_KODE IN('01', '09', '99') 
                        AND DTHL.DTHLIS_IS_VERIF_DOKTER = '1'
                        AND (TWO.MST_UNIT_INSTALASI_MINS_KD_AWL LIKE '01%')
                        AND DTHL.DTHLIS_ID_DATA_SYNC IS NULL
                        ORDER BY 
                                THL.TRANS_KUNJ_PASIEN_TKPAS_ID ASC,
                                RGTP.RGTPEN_NOURUT ASC,
                                DTHL.DTHLIS_URUTAN ASC";
                        // AND TO_CHAR(THL.THLIS_TGL_ORDER, 'DD-MM-YYYY') = '" . $params[''] . "'
            $res = $this->db->query($sql)->result();
        }
        return $res;
    }

    public function savePractitionerID($params=array()){
        if (!empty($params['id']) && $params['kode_pegawai']) {
            $this->db->set('MPG_ID_IHS',$params['id']);
            $this->db->where('MPG_KODE',$params['kode_pegawai']);
            $this->db->update('MST_PEGAWAI');
        }
    }

    public function savePasienID($params=array()){
        if (!empty($params['id']) && $params['norm']) {
            $this->db->set('MPAS_ID_IHS',$params['id']);
            $this->db->where('MPAS_NORM',$params['norm']);
            $this->db->update('MST_PASIEN');
        }
    }

    public function saveEncounterID($params=array()){
        if (!empty($params['id']) && $params['tkpas']) {
            $this->db->set('TKPAS_ID_IHS',$params['id']);
            $this->db->where('TKPAS_ID',$params['tkpas']);
            $this->db->update('TRANS_KUNJ_PASIEN');
        }
    }

    public function saveDiagnosticReportID($params=array()){
        if (!empty($params['id']) && $params['dthl_id']) {
            $this->db->set('DTHLIS_ID_DATA_SYNC',$params['id']);
            $this->db->where('DTHLIS_ID',$params['dthl_id']);
            $this->db->update('DET_TRANS_HASIL_LIS');
        }
    }

    public function saveDiagnosaID($params=array()){
        if (!empty($params['id']) && $params['dtdakhir']) {
            $this->db->set('DTDAKHIR_ID_IHS',$params['id']);
            $this->db->where('DTDAKHIR_ID',$params['dtdakhir']);
            $this->db->update('TRANS_MR_DIAGNOSA');
        }
    }

    public function saveTransIHS($params=array()){
        if (!empty($params['id']) && $params['encounter']) {
            $guid = $this->ora_get_guid();
            $this->db->set('TIHS_ID',$guid);
            $this->db->set('TIHS_ID_ENCOUNTER',$params['encounter']);
            $this->db->set('TIHS_ID_IHS',$params['id']);
            $this->db->set('TIHS_RESOURCES',$params['resource']);
            $this->db->set('TIHS_TABLE_NAME',$params['table']);
            $this->db->set('TIHS_ID_TABLE',$params['id_table']);
            $this->db->set('TIHS_INSERTDATE','SYSDATE',FALSE);
            $this->db->set('TIHS_USERINSERT',1);
            $this->db->set('TIHS_LASTUPDATE','SYSDATE',FALSE);
            $this->db->set('TIHS_USERUPDATE',1);
            $this->db->insert('TRANS_IHS');
        }
    }
}