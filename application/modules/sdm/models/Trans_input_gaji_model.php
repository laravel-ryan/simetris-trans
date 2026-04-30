<?php

/**
 * Model for Trans Input Gaji
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 24-05-2017  Tri Adi          Initial
 */
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Trans_input_gaji_model extends MY_Model {

    function __construct() {
        parent::__construct();
	$this->db = $this->load->database('sdm', true);
    }

    /**
     * <p>GET KONSTANTA</p>
     */
    function getKonstanta($nama) {
        $data = $this->db->query("SELECT SKTBL_VALUE 
            FROM SET_KONSTANTA_TABEL 
            WHERE SKTBL_NAMA_VAR = '$nama'");

        $id = '';
        foreach ($data->result() as $row) {
            $id = $row->SKTBL_VALUE;
        }

        return $id;
    }

    /*
     * mengambil data pegawai berdasarkan satker
     */
    function dataPegawaiByUnit($statPeg, $unit = '') {
        
        $stat = trim($statPeg);
        $where = empty($unit) ? "" : "AND TUP.MST_UNIT_MSU_KODE LIKE '$unit%'";
        if ($stat == KODE_STAT_PEG_PNS) {
            $where .= " AND RSP.RJPG_KODE = '$stat'";
        } else if ($stat == KODE_STAT_PEG_BKO) {
            $where .= " AND RSP.RJPG_KODE IN ('" .KODE_STAT_PEG_BKO. "','" .KODE_STAT_PEG_BKO_GIGI. "')";
        } else {
            $where .= " AND NVL(RSP.RJPG_KODE,'" .KODE_STAT_PEG_DEF. "') NOT IN ('" .KODE_STAT_PEG_PNS. "','" .KODE_STAT_PEG_BKO. "','" .KODE_STAT_PEG_BKO_GIGI. "')";
        }
        
        $query = $this->db->query("
            SELECT 
                MP.MPG_KODE  AS KODE,
                MP.MPG_NAMA||
                    DECODE(NVL(TRIM(MP.MPG_GELAR_DEPAN),''),'','',' '||MP.MPG_GELAR_DEPAN)||
                    DECODE(NVL(TRIM(MP.MPG_GELAR_BELAKANG),''),'','',' '||MP.MPG_GELAR_BELAKANG)
                AS NAMA
            FROM MST_PEGAWAI MP
            JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE 
                AND TUP.TUP_ISAKTIF = '1'
            JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = NVL(MP.REF_STATUS_PEG_RSPG_KODE,'" .KODE_STAT_PEG_DEF. "')
            WHERE MP.MPG_ISAKTIF = '1'
            AND MP.MPG_HANDKEY IS NOT NULL
            $where
            ORDER BY MP.MPG_NAMA
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }
    
    /*
     * mengambil daftar bulan
     */
    function getListBulan() {
        
        $query = $this->db->query("
            SELECT 
                INITCAP(TO_CHAR(ADD_MONTHS(TRUNC(SYSDATE, 'YYYY'), LEVEL - 1), 'MONTH', 'NLS_DATE_LANGUAGE = INDONESIAN')) AS NAMA
                ,TO_CHAR(ADD_MONTHS(TRUNC(SYSDATE, 'YYYY'), LEVEL - 1), 'MM') AS KODE
            FROM DUAL
            CONNECT BY LEVEL <= 12
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    /*
     * mengambil daftar tahun
     */
    function getListTahun($thnMulai) {
    
        $query = $this->db->query("
            SELECT ((TO_NUMBER(TO_CHAR(SYSDATE,'YYYY')) - LEVEL) + 1) AS THN
            FROM DUAL
            CONNECT BY LEVEL <= (TO_NUMBER(TO_CHAR(SYSDATE,'YYYY')) + 1) - " . $thnMulai . "
            ORDER BY ((TO_NUMBER(TO_CHAR(SYSDATE,'YYYY')) - LEVEL) + 1) DESC
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    /*
     * mengambil data mapping status pegawai
     */
    function dataMapStatusPeg() {
        
        $query = $this->db->query("
            SELECT
                RJPG_KODE AS KODE
                ,RJPG_NAMA AS NAMA
                ,RSPG_KODE_LAIN AS MAP_KODE
            FROM REF_STATUS_PEGAWAI 
            WHERE RJPG_ISAKTIF = '1'
            ORDER BY RSPG_KODE_LAIN
                    ,RJPG_KODE
        ");
        
        $ret = array();
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $value) {
                if (!array_key_exists($value->MAP_KODE,$ret)) {
                    $ret[$value->MAP_KODE]['NAMA'] = $value->NAMA;
                    $ret[$value->MAP_KODE]['KODE'] = $value->KODE;
                }
            }
        }
        return $ret;
        
    }

    /*
     * ambil data template
     */
    public function cariDataTambah($post) {
        
        $statPeg = trim($post['statPeg']);
        $blnPayroll = $post['cariBlnGaji'];
        $thnPayroll = $post['cariThnGaji'];
        $whereStat = empty($statPeg) ? "" : "AND RSP.RJPG_KODE = '" .$statPeg. "'";
        $wherePeg = empty($statPeg) ? "AND NVL(RSP.RJPG_KODE,'" .KODE_STAT_PEG_DEF. "') != '" .KODE_STAT_PEG_PNS. "'" : "AND RSP.RJPG_KODE IS NOT NULL";
        
        $query = $this->db->query("
            SELECT
                '$blnPayroll' AS BULAN_PAYROLL
                ,'$thnPayroll' AS TAHUN_PAYROLL
                ,MP.MPG_KODE AS KODE_PEG
                ,MP.MPG_NIP AS NIP
                ,MP.MPG_NAMA||
                    DECODE(NVL(TRIM(MP.MPG_GELAR_DEPAN),''),'','',' '||MP.MPG_GELAR_DEPAN)||
                    DECODE(NVL(TRIM(MP.MPG_GELAR_BELAKANG),''),'','',' '||MP.MPG_GELAR_BELAKANG)
                AS NAMA_PEG
                ,NVL(RSP.RJPG_NAMA,'-') AS STATUS_PEG
                ,'' AS KODE_GOL
                ,'' AS KODE_KAWIN
                ,0 AS GAPOK
                ,0 AS TUNJ_ISTRI
                ,0 AS TUNJ_ANAK
                ,0 AS TUNJ_PNS
                ,0 AS TUNJ_STRUKTURAL
                ,0 AS TUNJ_FUNGSIONAL
                ,0 AS TUNJ_DAERAH
                ,0 AS TUNJ_PENCIL
                ,0 AS TUNJ_LAIN
                ,0 AS TUNJ_KOMPEN
                ,0 AS PEMBULATAN
                ,0 AS TUNJ_BERAS
                ,0 AS TUNJ_BPJS_TK
                ,0 AS TUNJ_BPJS_KES
                ,0 AS TUNJ_PPH
                ,0 AS BIAYA_JAB
                ,0 AS IURAN_PENSIUN
                ,0 AS POT_PPH_GAPOK
                ,0 AS POT_PPH_PEMERINTAH
                ,0 AS POT_BPJS_KES
                ,'' AS KODE_GOL
                ,0 AS POT_PFK_BULAN
                ,0 AS POT_PFK2
                ,0 AS POT_SWRUM
                ,0 AS POT_KELBTJ
                ,0 AS POT_LAIN
                ,0 AS POT_TABRUM
                ,0 AS GAJI_NETTO
                ,'' AS KODE_SANDI
                ,0 AS POT_BPJS_TK
                ,0 AS POT_BPJS_KES
                ,0 AS POT_BPJS_KK
            FROM MST_PEGAWAI MP
            LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
                $whereStat
            LEFT JOIN REF_MARITAL RM ON RM.RMA_KODE = MP.REF_MARITAL_RMA_KODE
            WHERE MP.MPG_ISAKTIF = '1'
            AND MP.MPG_HANDKEY IS NOT NULL
            $wherePeg
            ORDER BY MP.MPG_NAMA 
        ");
        $data = $query->result_array();

        return $data;
    }

    /**
     * Verifikasi Data File Upload PNS
     */
    public function cekDataInputPns($arr) {
        
        function getCol($colName) {
            $arrCol = array(
                "colBulan",
                "colTahun",
                "colNip",
                "colNama",
                "colKodePeg",
                "colStat",
                "colKodeGol",
                "colGapok",
                "colTunjIstri",
                "colTunjAnak",
                "colTunjPNS",
                "colTunjStruk",
                "colTunjFung",
                "colTunjDaerah",
                "colTunjPena",
                "colTunjLain",
                "colTunjKompen",
                "colPembulatan",
                "colTunjBeras",
                "colTunjPPh",
                "colPotPfkBul",
                "colPotPfk2",
                "colPotPPhGapok",
                "colPotPPhPem",
                "colPotSwrum",
                "colPotKelbtj",
                "colPotLain",
                "colPotTabrum",
                "colNetto",
                "colKodeSandi",
                "colMarital",
                "colTunjBpjs",
                "colBiayaJab",
                "colIurPensiun",
                "colPotBpjs",
                "colStatVerif",
                "colJenisPayroll"
            );
            
            return array_search($colName,$arrCol);
        }
        
        if (!empty($arr[2][0])) {
            
            $statMap = $this->dataMapStatusPeg();
            $arrPindahStat = $this->dataPindahStatusPeg();
            
            //ambil data di file
            $arrFile = array();
            $strDate = '';
            $kodeAcuan = '';
            $nipPeg = '';
            $blnGaji = '';
            $jnsPayroll = '';
            $isReguler = true;
            $where = "";
            $cekIn = "XXX";
            $cnt = 1;
            foreach ($arr as $val) {
                if ($cnt == 1) {
                    $bln = str_replace("'", "",$val[getCol("colBulan")]);
                    $thn = str_replace("'", "",$val[getCol("colTahun")]);
                    $strDate .= empty($strDate) ? ($bln .'-'. $thn) : '';
                    $tglGaji = $strDate;
                    $blnGaji .= empty($blnGaji) ? ($thn . $bln) : $blnGaji;
                    if ($bln == BULAN_GAJI_13 || $bln == BULAN_GAJI_14 || $bln == BULAN_GAJI_RAPEL || $bln == BULAN_GAJI_SUSULAN) {
                        $isReguler = false;
                        $tglGaji = date('m-Y');
                        $blnGaji = date('Ym');
                    }
                    $optionsJenisGaji = getDataJenisRekap('map', KATEG_REKAP_GAJI, false, $tglGaji);
                    $nipPeg = trim($val[getCol("colNip")]);
                }
                $kode = trim($val[getCol("colNip")]);
                $kodeAcuan = str_replace("'", "",$kode);
                if (!empty($kodeAcuan)) {
                    $where .= !empty($where) ? ",('$cekIn','$kodeAcuan')" : "('$cekIn','$kodeAcuan')";
                    
                    $val[getCol("colStatVerif")] = '';
                    if ($bln == BULAN_GAJI_13) {
                        $val[getCol("colJenisPayroll")] = $optionsJenisGaji[JENIS_REKAP_GAJI13];
                    } else if ($bln == BULAN_GAJI_14) {
                        $val[getCol("colJenisPayroll")] = $optionsJenisGaji[JENIS_REKAP_GAJI14];
                    } else if ($bln == BULAN_GAJI_RAPEL) {
                        $val[getCol("colJenisPayroll")] = $optionsJenisGaji[JENIS_REKAP_RAPEL];
                    } else if ($bln == BULAN_GAJI_SUSULAN) {
                        $val[getCol("colJenisPayroll")] = $optionsJenisGaji[JENIS_REKAP_SUSULAN];
                    } else {
                        $val[getCol("colJenisPayroll")] = JENIS_REKAP_REGULER;
                    }
                    $jnsPayroll = $val[getCol("colJenisPayroll")];
                    
                    $arrFile[$kodeAcuan] = $val;
                }
                $cnt++;
            }
            
            $where = "AND ('$cekIn', MP.MPG_NIP) IN ( " . $where . " )";

            //cek payroll terakhir untuk gaji 13/14
            if (!$isReguler) {
                $queryStat = $this->db->query("
                    SELECT 
                        TO_CHAR(MAX(TPRP_BULAN_PAYROLL),'MM-YYYY') AS BULAN_PAYROLL
                    FROM TRANS_PAYROLL_REMUN_PEGAWAI
                    WHERE TPRP_NIP = '" .$nipPeg. "'
                    AND REF_JNS_PJK_PAYROLL_RJPP_KODE = '" .JENIS_REKAP_REGULER. "'
                    AND TO_CHAR(TPRP_BULAN_PAYROLL,'YYYY') = '" .$thn. "'
                ");
                $dataStat = $queryStat->result_array();
                foreach ($dataStat as $val) {
                    $strDate = $val['BULAN_PAYROLL'];
                }
            }
            
            //cek status pegawai
            $queryStat = $this->db->query("
                SELECT
                    RJPG_NAMA AS STAT_PEG_PNS
                    ,TO_CHAR(TO_DATE('$strDate','MM-YYYY'),'Month YYYY', 'NLS_DATE_LANGUAGE = INDONESIAN') AS BULAN_PAYROLL
                FROM REF_STATUS_PEGAWAI WHERE RJPG_KODE = '" .KODE_STAT_PEG_PNS. "'
            ");
            $dataStat = $queryStat->result_array();
            foreach ($dataStat as $val) {
                $statPns = $val['STAT_PEG_PNS'];
                $blnPayroll = $val['BULAN_PAYROLL'];
            }

            $query = $this->db->query("
                SELECT 
                    MP.MPG_KODE AS KODE_PEG
                    ,MP.MPG_NIP AS NIP
                    ,NVL(TPR.BULAN_PAYROLL_KODE,'$strDate') AS BULAN_PAYROLL_KODE
                    ,TO_CHAR(TO_DATE('$strDate','MM-YYYY'),'Month YYYY', 'NLS_DATE_LANGUAGE = INDONESIAN') AS BULAN_PAYROLL
                    ,NVL(RSP.RJPG_NAMA,'-') AS STATUS_PEG
                    ,NVL(MP.REF_STATUS_PEG_RSPG_KODE,' ') AS STATUS_PEG_KODE
                    ,MP.MPG_NAMA||
                        DECODE(NVL(TRIM(MP.MPG_GELAR_DEPAN),''),'','',' '||MP.MPG_GELAR_DEPAN)||
                        DECODE(NVL(TRIM(MP.MPG_GELAR_BELAKANG),''),'','',' '||MP.MPG_GELAR_BELAKANG)
                    AS NAMA_PEG
                    ,MP.MPG_NO_NPWP AS NO_NPWP
                    ,MP.MPG_HANDKEY AS HANDKEY
                    ,DECODE(MP.MST_SMF_MSMF_KODE,NULL,'2','1') AS TIPE_PEG
                    ,0 AS ID_TRANS --selalu insert baru
                    ,NVL(TPR.TPRP_ID,0) AS ID_TRANS_NOW
                    ,NVL(TPR2.TPRP_ID,0) AS ID_TRANS_PREV
                    ,NVL(TPR2.KODE_KAWIN,'0') AS KODE_KAWIN
                    ,TPR_STAT.STAT_PEG AS STAT_PEG_CEK
                    ,SUBSTR(TPR_STAT.STAT_PEG,-2,2) AS STAT_PEG_MAX
                    ,TPR_STAT.MASA_KERJA AS MASA_KERJA_CEK
                    ,SUBSTR(NVL(TPR_STAT.BLN_GAJI,TO_CHAR(ADD_MONTHS(TO_DATE('$blnGaji','YYYYMM'),-1),'YYYYMM')),-6,6) AS BLN_AKHIR
                    ,CASE
                        WHEN '$blnGaji' <= SUBSTR(NVL(TPR_STAT.BLN_GAJI,TO_CHAR(ADD_MONTHS(TO_DATE('$blnGaji','YYYYMM'),-1),'YYYYMM')),-6,6) 
                        THEN TO_NUMBER(SUBSTR(NVL(TPR_STAT.MASA_KERJA,'01'),-2,2))
                        WHEN SPS.SPPSP_JENIS_SPT != SUBSTR(NVL(TPR_STAT.JENIS_SPT,'0'),-1,1)
                        THEN 1
                        ELSE TO_NUMBER(SUBSTR(NVL(TPR_STAT.MASA_KERJA,'01'),-2,2)) + 1
                    END AS MASA_KERJA
                    ,CASE
                        WHEN '$blnGaji' <= SUBSTR(NVL(TPR_STAT.BLN_GAJI,TO_CHAR(ADD_MONTHS(TO_DATE('$blnGaji','YYYYMM'),-1),'YYYYMM')),-6,6) 
                        THEN TO_NUMBER(SUBSTR(NVL(TPR_STAT.MASA_KERJA,'01'),-2,2))
                        ELSE TO_NUMBER(SUBSTR(NVL(TPR_STAT.MASA_KERJA,'01'),-2,2)) + 1
                    END AS MASA_KERJA_MAX
                FROM MST_PEGAWAI MP
                LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
                LEFT JOIN (
                    SELECT DISTINCT
                        MST_PEGAWAI_MPG_KODE AS MPG_KODE
                        ,TO_CHAR(TPRP_BULAN_PAYROLL,'MM-YYYY') AS BULAN_PAYROLL_KODE
                        ,MAX(TPRP_ID) AS TPRP_ID
                    FROM TRANS_PAYROLL_REMUN_PEGAWAI 
                    WHERE TPRP_BULAN_PAYROLL = TO_DATE('$strDate','MM-YYYY')
                    AND REF_JNS_PJK_PAYROLL_RJPP_KODE = '" . $jnsPayroll . "'
                    GROUP BY MST_PEGAWAI_MPG_KODE
                            ,TO_CHAR(TPRP_BULAN_PAYROLL,'MM-YYYY')
                ) TPR ON TPR.MPG_KODE = MP.MPG_KODE
                LEFT JOIN (
                    SELECT DISTINCT
                        TPR.MST_PEGAWAI_MPG_KODE AS MPG_KODE
                        ,TO_CHAR(TPR.TPRP_BULAN_PAYROLL,'MM-YYYY') AS BULAN_PAYROLL_KODE
                        ,TPR.TPRP_ID
                        ,TPR.TPRP_KDKAWIN AS KODE_KAWIN
                    FROM TRANS_PAYROLL_REMUN_PEGAWAI TPR
                    JOIN TRANS_REKAP_REMUNERASI TRR ON TPR.MST_PEGAWAI_MPG_KODE = TRR.MST_PEGAWAI_MPG_KODE
                        AND TPR.TPRP_ID = TRR.TRR_TPRP_ID
                    JOIN TRANS_REKAP_TRANSFER_REMUN TRTR ON TRR.TR_RKP_TRANS_REMUN_TRTR_ID = TRTR.TRTR_ID
                        AND TRTR.TRTR_JENIS_REKAP = '" . KATEG_REKAP_GAJI . "'
                    WHERE TPR.TPRP_BULAN_PAYROLL = ADD_MONTHS(TO_DATE('$strDate','MM-YYYY'),-1)
                    AND TPR.REF_JNS_PJK_PAYROLL_RJPP_KODE = '" . JENIS_REKAP_REGULER . "'
                    AND TO_CHAR(TPR.TPRP_BULAN_PAYROLL,'MM') != '" . BULAN_AKHIR_THN_REKAP . "'
                ) TPR2 ON TPR2.MPG_KODE = MP.MPG_KODE
                LEFT JOIN (
                    SELECT
                        T.KODE_PEG
                        ,LISTAGG(T.STAT_PEG ,'|') WITHIN GROUP(ORDER BY T.TPRP_ID) STAT_PEG
                        ,LISTAGG(T.MASA_KERJA ,'|') WITHIN GROUP(ORDER BY T.TPRP_ID) MASA_KERJA
                        ,LISTAGG(T.JENIS_SPT ,'|') WITHIN GROUP(ORDER BY T.TPRP_ID) JENIS_SPT
                        ,MAX(T.BLN_GAJI) AS BLN_GAJI
                    FROM (
                        SELECT DISTINCT
                            TPR.MST_PEGAWAI_MPG_KODE AS KODE_PEG
                            ,SPS.SPPSP_JENIS_SPT AS JENIS_SPT
                            ,LPAD(TPR.REF_STATUS_PEG_RSPG_KODE,2,'0') AS STAT_PEG
                            ,MAX(TPR.TPRP_ID) AS TPRP_ID
                            ,LPAD(MAX(NVL(TPR.TPRP_MASA_KERJA_PEMOTONGAN,1)),2,'0') AS MASA_KERJA
                            ,MAX(TO_CHAR(TPR.TPRP_BULAN_PAYROLL,'YYYYMM')) AS BLN_GAJI
                        FROM TRANS_PAYROLL_REMUN_PEGAWAI TPR
                        JOIN SET_PAJAK_PAYROLL_STATUS_PEG SPS ON SPS.REF_JNS_PJK_PAYROLL_RJPP_KODE = TPR.REF_JNS_PJK_PAYROLL_RJPP_KODE
                            AND '|'||SPS.REF_STATUS_PEG_RSPG_KODE||'|' LIKE '%|'||TPR.REF_STATUS_PEG_RSPG_KODE||'|%'
                            AND SPS.SPPSP_TIPE_PEGAWAI = '" . TIPE_PEG_NONMEDIS . "'
                        WHERE TPR.TPRP_BULAN_PAYROLL >= TRUNC(TO_DATE('$strDate','MM-YYYY'),'YYYY')
                        AND TPR.TPRP_BULAN_PAYROLL <= TO_DATE('$strDate','MM-YYYY')
                        GROUP BY TPR.MST_PEGAWAI_MPG_KODE
                                ,TPR.REF_STATUS_PEG_RSPG_KODE
                                ,SPS.SPPSP_JENIS_SPT
                    ) T
                    GROUP BY T.KODE_PEG
                ) TPR_STAT ON TPR_STAT.KODE_PEG = MP.MPG_KODE
                LEFT JOIN (
                    SELECT 
                        SPPSP_JENIS_SPT
                        ,LISTAGG(REF_STATUS_PEG_RSPG_KODE ,'|') WITHIN GROUP(ORDER BY SPPSP_JENIS_SPT) REF_STATUS_PEG_RSPG_KODE
                    FROM (
                        SELECT 
                            REF_STATUS_PEG_RSPG_KODE
                            ,MIN(SPPSP_JENIS_SPT) SPPSP_JENIS_SPT
                        FROM SET_PAJAK_PAYROLL_STATUS_PEG
                        WHERE SPPSP_ISAKTIF = '1' 
                        AND REF_JNS_PJK_PAYROLL_RJPP_KODE = '$jnsPayroll'
                        AND SPPSP_TIPE_PEGAWAI = '" . TIPE_PEG_NONMEDIS . "'
                        GROUP BY REF_STATUS_PEG_RSPG_KODE
                    )
                    GROUP BY SPPSP_JENIS_SPT
                ) SPS ON '|'||SPS.REF_STATUS_PEG_RSPG_KODE||'|' LIKE '%|'||MP.REF_STATUS_PEG_RSPG_KODE||'|%'
                LEFT JOIN (
                    SELECT 
                        MPG_NAMA
                        ,MPG_NIP
                        ,LISTAGG(LPAD(MPG_KODE,5,'0') ,'|') WITHIN GROUP(ORDER BY MPG_KODE) MPG_KODE
                    FROM MST_PEGAWAI
                    GROUP BY MPG_NAMA
                            ,MPG_NIP
                    HAVING COUNT(MPG_KODE) > 1
                    AND MAX(MPG_ISAKTIF) = '1'
                ) MPP ON '|'||MPP.MPG_KODE||'|' LIKE '%|'||LPAD(MP.MPG_KODE,5,'0')||'|%'
                WHERE MP.MPG_HANDKEY IS NOT NULL
                AND (
                    MPP.MPG_KODE IS NULL
                    OR MP.MPG_ISAKTIF = '1'
                )
                --AND MP.MPG_ISAKTIF = '1'
                $where
                ORDER BY NAMA_PEG
            ");
            $data = $query->result_array();

            $arrValid = array();
            $arrError = array();
            $cntErr = 1;
            $cntStat = 0;
            $cntDobel = 0;
            foreach ($data as $val) {

                $val['IS_INPUT'] = 0;
                $val['GAPOK'] = 0;
                $val['TUNJ_ISTRI'] = 0;
                $val['TUNJ_ANAK'] = 0;
                $val['GAJI_BRUTO'] = 0;
                $val['TUNJ_PNS'] = 0;
                $val['TUNJ_STRUKTURAL'] = 0;
                $val['TUNJ_FUNGSIONAL'] = 0;
                $val['TUNJ_DAERAH'] = 0;
                $val['TUNJ_PENCIL'] = 0;
                $val['TUNJ_LAIN'] = 0;
                $val['TUNJ_KOMPEN'] = 0;
                $val['PEMBULATAN'] = 0;
                $val['TUNJ_BERAS'] = 0;
                $val['TUNJ_PPH'] = 0;
                $val['POT_PFK_BULAN'] = 0;
                $val['POT_PFK2'] = 0;
                $val['POT_PPH_GAPOK'] = 0;
                $val['POT_PPH_PEMERINTAH'] = 0;
                $val['POT_SWRUM'] = 0;
                $val['POT_KELBTJ'] = 0;
                $val['POT_LAIN'] = 0;
                $val['POT_TABRUM'] = 0;
                $val['GAJI_NETTO'] = 0;
                $val['KODE_SANDI'] = '';
                $val['KODE_GOL'] = '';
                $val['TUNJ_BPJS_TK'] = 0;
                $val['TUNJ_BPJS_KES'] = 0;
                $val['BIAYA_JAB'] = 0;
                $val['IURAN_PENSIUN'] = 0;
                $val['POT_BPJS_KES'] = 0;
                $val['POT_BPJS_TK'] = 0;
                $val['POT_BPJS_KK'] = 0;
                $val['IS_EDIT'] = 0; //editable
                $val['IS_UBAH'] = 0; //ada perubahan
                $val['IS_UPDATE'] = 0; //perlu update data pegawai
                $fileStatPeg = $arrFile[$val['NIP']][getCol("colStat")] . '';

                
                if (!in_array($val['STATUS_PEG_KODE'], array(KODE_STAT_PEG_PNS,KODE_STAT_PEG_CPNS,KODE_STAT_PEG_P3K))) { //hanya untuk status Non PNS
                    $val['NO'] = $cntErr;
                    $val['STAT_VER'] = '1';
                    $val['KET'] = 'Pegawai tercatat dengan status ' . $val['STATUS_PEG'];

                    $val['STATUS_PEG_KODE'] = '';
                    $val['STATUS_PEG'] = '';
                    $val['BULAN_PAYROLL_KODE'] = '';
                    $val['BULAN_PAYROLL'] = '';
                    $val['JENIS_PAYROLL'] = '';

                    $arrError[] = $val;
                    $cntErr++;
                    $arrFile[$val['NIP']][getCol("colStatVerif")] = '1';
                } else {

                    $val['IS_INPUT'] = 1;
                    $val['STATUS_PEG_KODE'] = (array_key_exists($fileStatPeg, $statMap)) ? $statMap[$fileStatPeg]['KODE'] : $val['STATUS_PEG_KODE'];
                    $val['STATUS_PEG'] = (array_key_exists($fileStatPeg, $statMap)) ? $statMap[$fileStatPeg]['NAMA'] : $val['STATUS_PEG'];
                    $statKey = $val['TIPE_PEG'].'|'.$val['STAT_PEG_MAX'].'|'.$fileStatPeg;
                    $val['CEK_PINDAH_STAT'] = (array_key_exists($statKey.'', $arrPindahStat)) ? $arrPindahStat[$statKey] : '0';
                    if ($val['CEK_PINDAH_STAT'] == HITUNG_MASA_KERJA_LANJUT) {
                        $val['MASA_KERJA'] = (int)$val['MASA_KERJA_MAX'];
                    } else if ($val['CEK_PINDAH_STAT'] == HITUNG_MASA_KERJA_STOP) {
                        $val['MASA_KERJA'] = 1;
                    }
                    $val['BULAN_PAYROLL_KODE'] = (!$isReguler) ? $strDate : $val['BULAN_PAYROLL_KODE'];
                    if ($arrFile[$val['NIP']][getCol("colJenisPayroll")] == $optionsJenisGaji[JENIS_REKAP_GAJI13]) {
                        $val['BULAN_PAYROLL'] = 'Gaji 13 ' . $arrFile[$val['NIP']][getCol("colTahun")];
                    } else if ($arrFile[$val['NIP']][getCol("colJenisPayroll")] == $optionsJenisGaji[JENIS_REKAP_GAJI14]) {
                        $val['BULAN_PAYROLL'] = 'Gaji 14 ' . $arrFile[$val['NIP']][getCol("colTahun")];
                    } else if ($arrFile[$val['NIP']][getCol("colJenisPayroll")] == $optionsJenisGaji[JENIS_REKAP_RAPEL]) {
                        $val['BULAN_PAYROLL'] = 'Rapel ' . $val['BULAN_PAYROLL'];
                    } else if ($arrFile[$val['NIP']][getCol("colJenisPayroll")] == $optionsJenisGaji[JENIS_REKAP_SUSULAN]) {
                        $val['BULAN_PAYROLL'] = 'Susulan ' . $val['BULAN_PAYROLL'];
                    }
                    $val['JENIS_PAYROLL'] = $arrFile[$val['NIP']][getCol("colJenisPayroll")];
                    $val['GAPOK'] = number_format($arrFile[$val['NIP']][getCol("colGapok")], 2, ',', '.');
                    $val['TUNJ_ISTRI'] = number_format($arrFile[$val['NIP']][getCol("colTunjIstri")], 2, ',', '.');
                    $val['TUNJ_ANAK'] = number_format($arrFile[$val['NIP']][getCol("colTunjAnak")], 2, ',', '.');
                    $val['GAJI_BRUTO'] = number_format((float)$arrFile[$val['NIP']][getCol("colGapok")] + (float)$arrFile[$val['NIP']][getCol("colTunjIstri")] + (float)$arrFile[$val['NIP']][getCol("colTunjAnak")], 2, ',', '.');
                    $val['TUNJ_PNS'] = number_format($arrFile[$val['NIP']][getCol("colTunjPNS")], 2, ',', '.');
                    $val['TUNJ_STRUKTURAL'] = number_format($arrFile[$val['NIP']][getCol("colTunjStruk")], 2, ',', '.');
                    $val['TUNJ_FUNGSIONAL'] = number_format($arrFile[$val['NIP']][getCol("colTunjFung")], 2, ',', '.');
                    $val['TUNJ_DAERAH'] = number_format($arrFile[$val['NIP']][getCol("colTunjDaerah")], 2, ',', '.');
                    $val['TUNJ_PENCIL'] = number_format($arrFile[$val['NIP']][getCol("colTunjPena")], 2, ',', '.');
                    $val['TUNJ_LAIN'] = number_format($arrFile[$val['NIP']][getCol("colTunjLain")], 2, ',', '.');
                    $val['TUNJ_KOMPEN'] = number_format($arrFile[$val['NIP']][getCol("colTunjKompen")], 2, ',', '.');
                    $val['PEMBULATAN'] = number_format($arrFile[$val['NIP']][getCol("colPembulatan")], 2, ',', '.');
                    $val['TUNJ_BERAS'] = number_format($arrFile[$val['NIP']][getCol("colTunjBeras")], 2, ',', '.');
                    $val['TUNJ_PPH'] = number_format($arrFile[$val['NIP']][getCol("colTunjPPh")], 2, ',', '.');
                    $val['POT_PFK_BULAN'] = number_format($arrFile[$val['NIP']][getCol("colPotPfkBul")], 2, ',', '.');
                    $val['POT_PFK2'] = number_format($arrFile[$val['NIP']][getCol("colPotPfk2")], 2, ',', '.');
                    $val['POT_PPH_GAPOK'] = number_format($arrFile[$val['NIP']][getCol("colPotPPhGapok")], 2, ',', '.');
                    $val['POT_PPH_PEMERINTAH'] = number_format($arrFile[$val['NIP']][getCol("colPotPPhPem")], 2, ',', '.');
                    $val['POT_SWRUM'] = number_format($arrFile[$val['NIP']][getCol("colPotSwrum")], 2, ',', '.');
                    $val['POT_KELBTJ'] = number_format($arrFile[$val['NIP']][getCol("colPotKelbtj")], 2, ',', '.');
                    $val['POT_LAIN'] = number_format($arrFile[$val['NIP']][getCol("colPotLain")], 2, ',', '.');
                    $val['POT_TABRUM'] = number_format($arrFile[$val['NIP']][getCol("colPotTabrum")], 2, ',', '.');
                    $val['GAJI_NETTO'] = number_format($arrFile[$val['NIP']][getCol("colNetto")], 2, ',', '.');
                    $val['KODE_SANDI'] = $arrFile[$val['NIP']][getCol("colKodeSandi")];
                    $val['KODE_GOL'] = $arrFile[$val['NIP']][getCol("colKodeGol")];
                    $val['TUNJ_BPJS_TK'] = '0';
                    $val['TUNJ_BPJS_KES'] = number_format($arrFile[$val['NIP']][getCol("colTunjBpjs")], 2, ',', '.');
                    $val['BIAYA_JAB'] = number_format($arrFile[$val['NIP']][getCol("colBiayaJab")], 2, ',', '.');
                    $val['IURAN_PENSIUN'] = number_format($arrFile[$val['NIP']][getCol("colIurPensiun")], 2, ',', '.');
                    $val['POT_BPJS_KES'] = number_format($arrFile[$val['NIP']][getCol("colPotBpjs")], 2, ',', '.');
                    $val['IS_EDIT'] = 1;

                    $val['KODE_KAWIN'] = empty($arrFile[$val['NIP']][getCol("colMarital")]) ? $this->getKonstanta('JENIS_PTKP_DEFAULT') : $arrFile[$val['NIP']][getCol("colMarital")];
                    $arrFile[$val['NIP']][getCol("colStatVerif")] = '0';
                    $arrValid[] = $val;
                
                }
            }
            
            //cek data yg tidak terdaftar di DB
            foreach ($arrFile as $err) {
                if ($err[getCol("colStatVerif")] == '') {
                    $val['KODE_PEG'] = $err[getCol("colKodePeg")];
                    $val['NIP'] = $err[getCol("colNip")];
                    $val['NAMA_PEG'] = $err[getCol("colNama")];
                    $val['NO'] = $cntErr;
                    if ($err[getCol("colStatVerif")] == '1') {
                        $val['KET'] = 'Kode kawin berbeda dengan bulan lalu';
                    } else {
                        $val['KET'] = 'Data NIP tidak terdaftar di SIMETRISS';
                    }
                    
                    $val['IS_INPUT'] = 1;
                    $val['BULAN_PAYROLL_KODE'] = (!$isReguler) ? $strDate : $blnPayroll;
                    if ($err[getCol("colJenisPayroll")] == JENIS_REKAP_GAJI13) {
                        $val['BULAN_PAYROLL'] = 'Gaji 13 ' . $err[getCol("colTahun")];
                    } else if ($err[getCol("colJenisPayroll")] == JENIS_REKAP_GAJI14) {
                        $val['BULAN_PAYROLL'] = 'Gaji 14 ' . $err[getCol("colTahun")];
                    } else if ($err[getCol("colJenisPayroll")] == JENIS_REKAP_RAPEL) {
                        $val['BULAN_PAYROLL'] = 'Rapel ' . $strDate;
                    } else if ($err[getCol("colJenisPayroll")] == JENIS_REKAP_SUSULAN) {
                        $val['BULAN_PAYROLL'] = 'Susulan ' . $strDate;
                    }
                    $val['JENIS_PAYROLL'] = $err[getCol("colJenisPayroll")];
                    $fileStatPeg = $err[getCol("colStat")] . '';
                    $val['STATUS_PEG_KODE'] = (array_key_exists($fileStatPeg, $statMap)) ? $statMap[$fileStatPeg]['KODE'] : KODE_STAT_PEG_PNS;
                    $val['STATUS_PEG'] = (array_key_exists($fileStatPeg, $statMap)) ? $statMap[$fileStatPeg]['NAMA'] : $statPns;
                    $val['GAPOK'] = number_format($err[getCol("colGapok")], 2, ',', '.');
                    $val['TUNJ_ISTRI'] = number_format($err[getCol("colTunjIstri")], 2, ',', '.');
                    $val['TUNJ_ANAK'] = number_format($err[getCol("colTunjAnak")], 2, ',', '.');
                    $val['GAJI_BRUTO'] = number_format((float)$err[getCol("colGapok")] + (float)$err[getCol("colTunjIstri")] + (float)$err[getCol("colTunjAnak")], 2, ',', '.');
                    $val['TUNJ_PNS'] = number_format($err[getCol("colTunjPNS")], 2, ',', '.');
                    $val['TUNJ_STRUKTURAL'] = number_format($err[getCol("colTunjStruk")], 2, ',', '.');
                    $val['TUNJ_FUNGSIONAL'] = number_format($err[getCol("colTunjFung")], 2, ',', '.');
                    $val['TUNJ_DAERAH'] = number_format($err[getCol("colTunjDaerah")], 2, ',', '.');
                    $val['TUNJ_PENCIL'] = number_format($err[getCol("colTunjPena")], 2, ',', '.');
                    $val['TUNJ_LAIN'] = number_format($err[getCol("colTunjLain")], 2, ',', '.');
                    $val['TUNJ_KOMPEN'] = number_format($err[getCol("colTunjKompen")], 2, ',', '.');
                    $val['PEMBULATAN'] = number_format($err[getCol("colPembulatan")], 2, ',', '.');
                    $val['TUNJ_BERAS'] = number_format($err[getCol("colTunjBeras")], 2, ',', '.');
                    $val['TUNJ_PPH'] = number_format($err[getCol("colTunjPPh")], 2, ',', '.');
                    $val['POT_PFK_BULAN'] = number_format($err[getCol("colPotPfkBul")], 2, ',', '.');
                    $val['POT_PFK2'] = number_format($err[getCol("colPotPfk2")], 2, ',', '.');
                    $val['POT_PPH_GAPOK'] = number_format($err[getCol("colPotPPhGapok")], 2, ',', '.');
                    $val['POT_PPH_PEMERINTAH'] = number_format($err[getCol("colPotPPhPem")], 2, ',', '.');
                    $val['POT_SWRUM'] = number_format($err[getCol("colPotSwrum")], 2, ',', '.');
                    $val['POT_KELBTJ'] = number_format($err[getCol("colPotKelbtj")], 2, ',', '.');
                    $val['POT_LAIN'] = number_format($err[getCol("colPotLain")], 2, ',', '.');
                    $val['POT_TABRUM'] = number_format($err[getCol("colPotTabrum")], 2, ',', '.');
                    $val['GAJI_NETTO'] = number_format($err[getCol("colNetto")], 2, ',', '.');
                    $val['KODE_SANDI'] = $err[getCol("colKodeSandi")];
                    $val['KODE_GOL'] = $err[getCol("colKodeGol")];
                    $val['KODE_KAWIN'] = $err[getCol("colMarital")];
                    $val['TUNJ_BPJS_TK'] = '0';
                    $val['TUNJ_BPJS_KES'] = number_format($err[getCol("colTunjBpjs")], 2, ',', '.');
                    $val['BIAYA_JAB'] = number_format($err[getCol("colBiayaJab")], 2, ',', '.');
                    $val['IURAN_PENSIUN'] = number_format($err[getCol("colIurPensiun")], 2, ',', '.');
                    $val['POT_BPJS_KES'] = number_format($err[getCol("colPotBpjs")], 2, ',', '.');
                    $val['IS_EDIT'] = 1;
                    $val['IS_UBAH'] = 0;
                    $val['IS_UPDATE'] = 1;
                    
                    $arrError[] = $val;
                    $cntErr++;
                    $err[getCol("colStatVerif")] = '2';
                }
            }
            
            $res['valid'] = $arrValid;
            $res['error'] = $arrError;
            $res['cntErrStat'] = $cntStat;
            $res['cntErrDobel'] = $cntDobel;
            $res['status'] = 1;
            $res['msg'] = 'Data berhasil diverifikasi.';
            
        } else {
            $res['status'] = 0;
            $res['msg'] = 'File kosong. Harap periksa kembali file yang diunggah.';
        }
        
        return $res;
    }

    function dataPindahStatusPeg() {
        
        $query = $this->db->query(" 
            SELECT
                SPS.SPPSP_KODE AS KODE
                ,SPS.SPPSP_TIPE_PEGAWAI AS TIPE_PEG
                ,SPS.REF_STATUS_PEG_RSPG_KODE_LAMA AS KODE_LAMA
                ,SPS.REF_STATUS_PEG_RSPG_KODE_BARU AS KODE_BARU
                ,SPS.SPPSP_JENIS_HITUNG_MASA_KERJA AS HITUNG
                ,SPP.SPPSP_KODE AS KODE_PAJAK
                ,SPP.REF_JNS_PJK_PAYROLL_RJPP_KODE AS JENIS_PAYROLL
                ,SPP.SPPSP_JENIS_SPT AS JENIS_SPT
            FROM SET_PAJAK_PINDAH_STATUS_PEG SPS
            JOIN SET_PAJAK_PAYROLL_STATUS_PEG SPP ON SPP.SPPSP_KODE = SPS.SET_PJK_PAY_STAT_PEG_SPPSP_KD
            WHERE SPS.SPPSP_ISAKTIF = '1'
            ORDER BY SPS.REF_STATUS_PEG_RSPG_KODE_LAMA
                    ,SPS.REF_STATUS_PEG_RSPG_KODE_BARU
                    ,SPS.SPPSP_TIPE_PEGAWAI
        ");
        if ($query->num_rows() > 0) {
            $mapStat = array();
            foreach ($query->result_array() as $row) {
                $mapStat[$row['TIPE_PEG'].'|'.$row['KODE_LAMA'].'|'.$row['KODE_BARU']] = $row['HITUNG'];
            }
            
            return $mapStat;
        } else {
            return array();
        }
    }

    /**
     * Verifikasi Data File Upload nonPNS
     */
    public function cekDataInputNonPns($arr) {
        
        function getCol($colName) {
            $arrCol = array(
                "colBulan",
                "colTahun",
                "colNip",
                "colNama",
                "colKodePeg",
                "colStat",
                "colKodeGol",
                "colGapok",
                "colTunjIstri",
                "colTunjAnak",
                "colTunjPNS",
                "colTunjStruk",
                "colTunjFung",
                "colTunjDaerah",
                "colTunjPena",
                "colTunjLain",
                "colTunjKompen",
                "colPembulatan",
                "colTunjBeras",
                "colTunjPPh",
                "colPotPfkBul",
                "colPotPfk2",
                "colPotPPhGapok",
                "colPotPPhPem",
                "colPotSwrum",
                "colPotKelbtj",
                "colPotLain",
                "colPotTabrum",
                "colNetto",
                "colPotBpjsTk",
                "colPotBpjsKes",
                "colPotBpjsKk",
                "colMarital",
                "colTunjBpjsTk",
                "colTunjBpjsKes",
                "colStatVerif",
                "colJenisPayroll"
            );
            
            return array_search($colName,$arrCol);
        }
        
        if (!empty($arr[2][0])) {
            
            $statMap = $this->dataMapStatusPeg();
            
            //ambil data di file
            $arrFile = array();
            $strDate = '';
            $blnGaji = '';
            $jnsPayroll = '';
            $cekIn = "XXX";
            $kodeAcuan = '';
            $kodePeg = '';
            $isReguler = true;
            $cnt = 1;
            $cntKode = 0;
            foreach ($arr as $val) {
                if ($cnt == 1) {
                    $bln = str_replace("'", "",$val[getCol("colBulan")]);
                    $thn = str_replace("'", "",$val[getCol("colTahun")]);
                    $strDate .= empty($strDate) ? ($bln .'-'. $thn) : '';
                    $tglGaji = $strDate;
                    $blnGaji .= empty($blnGaji) ? ($thn . $bln) : $blnGaji;
                    if ($bln == BULAN_GAJI_13 || $bln == BULAN_GAJI_14 || $bln == BULAN_GAJI_RAPEL || $bln == BULAN_GAJI_SUSULAN) {
                        $isReguler = false;
                        $tglGaji = date('m-Y');
                        $blnGaji = date('Ym');
                    }
                    $optionsJenisGaji = getDataJenisRekap('map', KATEG_REKAP_GAJI, false, $tglGaji);
                    $kodePeg = empty($kodePeg) ? trim($val[getCol("colKodePeg")]) : $kodePeg;
                }
                $kode = trim($val[getCol("colKodePeg")]);
                $kodeAcuan = str_replace("'", "",$kode);
                $val[getCol("colStatVerif")] = '';
                if ($bln == BULAN_GAJI_13) {
                    $val[getCol("colJenisPayroll")] = $optionsJenisGaji[JENIS_REKAP_GAJI13];
                } else if ($bln == BULAN_GAJI_14) {
                    $val[getCol("colJenisPayroll")] = $optionsJenisGaji[JENIS_REKAP_GAJI14];
                } else if ($bln == BULAN_GAJI_RAPEL) {
                    $val[getCol("colJenisPayroll")] = $optionsJenisGaji[JENIS_REKAP_RAPEL];
                } else if ($bln == BULAN_GAJI_SUSULAN) {
                    $val[getCol("colJenisPayroll")] = $optionsJenisGaji[JENIS_REKAP_SUSULAN];
                } else {
                    $val[getCol("colJenisPayroll")] = JENIS_REKAP_REGULER;
                }
                $jnsPayroll = $val[getCol("colJenisPayroll")];
                    
                if (!empty($kodeAcuan)) {
                    $where .= !empty($where) ? ",('$cekIn','$kodeAcuan')" : "('$cekIn','$kodeAcuan')";
                    $arrFile[$kodeAcuan] = $val;
                    $cntKode++;
                } else if (!empty($val[getCol("colNama")])) {
                    $arrFile[$cnt.'-'] = $val;
                }
                $cnt++;
            }
            
            $where = "AND ('$cekIn', MP.MPG_KODE) IN ( " . $where . " )";

            $arrValid = array();
            $arrError = array();
            $cntErr = 1;
            $cntStat = 0;
            
            //cek payroll terakhir untuk gaji selain reguler
            if (!$isReguler) {
                $queryStat = $this->db->query("
                    SELECT
                        TO_CHAR(MAX(TPRP_BULAN_PAYROLL),'MM-YYYY') AS BULAN_PAYROLL
                    FROM TRANS_PAYROLL_REMUN_PEGAWAI
                    WHERE MST_PEGAWAI_MPG_KODE = '" .$kodePeg. "'
                    AND REF_JNS_PJK_PAYROLL_RJPP_KODE = '" .JENIS_REKAP_REGULER. "'
                ");
                $dataStat = $queryStat->result_array();
                foreach ($dataStat as $val) {
                    $strDate = $val['BULAN_PAYROLL'];
                }
            }
            
            //cek status pegawai
            $queryStat = $this->db->query("
                SELECT
                    RJPG_NAMA AS STAT_PEG
                    ,TO_CHAR(TO_DATE('$strDate','MM-YYYY'),'Month YYYY', 'NLS_DATE_LANGUAGE = INDONESIAN') AS BULAN_PAYROLL
                FROM REF_STATUS_PEGAWAI WHERE RJPG_KODE = '" .KODE_STAT_PEG_DEF. "'
            ");
            $dataStat = $queryStat->result_array();
            foreach ($dataStat as $val) {
                $statPeg = $val['STAT_PEG'];
                $blnPayroll = $val['BULAN_PAYROLL'];
            }

            if ($cntKode > 0) {
                
                $query = $this->db->query("
                    SELECT
                        MP.MPG_KODE AS KODE_PEG
                        ,MP.MPG_NIP AS NIP
                        ,NVL(TPR.BULAN_PAYROLL_KODE,'$strDate') AS BULAN_PAYROLL_KODE
                        ,TO_CHAR(TO_DATE('$strDate','MM-YYYY'),'Month YYYY', 'NLS_DATE_LANGUAGE = INDONESIAN') AS BULAN_PAYROLL
                        ,NVL(RSP.RJPG_NAMA,'-') AS STATUS_PEG
                        ,NVL(MP.REF_STATUS_PEG_RSPG_KODE,'-') AS STATUS_PEG_KODE
                        ,MP.MPG_NAMA||
                            DECODE(NVL(TRIM(MP.MPG_GELAR_DEPAN),''),'','',' '||MP.MPG_GELAR_DEPAN)||
                            DECODE(NVL(TRIM(MP.MPG_GELAR_BELAKANG),''),'','',' '||MP.MPG_GELAR_BELAKANG)
                        AS NAMA_PEG
                        ,MP.MPG_NO_NPWP AS NO_NPWP
                        ,MP.MPG_HANDKEY AS HANDKEY
                        ,0 AS ID_TRANS --selalu insert baru
                        ,NVL(TPR.TPRP_ID,0) AS ID_TRANS_NOW
                        ,NVL(TPR2.TPRP_ID,0) AS ID_TRANS_PREV
                        ,NVL(TPR2.KODE_KAWIN,'0') AS KODE_KAWIN
                        ,TPR_STAT.STAT_PEG AS STAT_PEG_CEK
                        ,SUBSTR(NVL(TPR_STAT.BLN_GAJI,TO_CHAR(ADD_MONTHS(TO_DATE('$blnGaji','YYYYMM'),-1),'YYYYMM')),-6,6) AS BLN_AKHIR
                        ,CASE
                            WHEN '$blnGaji' <= SUBSTR(NVL(TPR_STAT.BLN_GAJI,TO_CHAR(ADD_MONTHS(TO_DATE('$blnGaji','YYYYMM'),-1),'YYYYMM')),-6,6) 
                            THEN TO_NUMBER(SUBSTR(NVL(TPR_STAT.MASA_KERJA,'01'),-2,2))
                            WHEN SPS.SPPSP_JENIS_SPT != SUBSTR(NVL(TPR_STAT.JENIS_SPT,'0'),-1,1)
                            THEN 1
                            ELSE TO_NUMBER(SUBSTR(NVL(TPR_STAT.MASA_KERJA,'01'),-2,2)) + 1
                        END AS MASA_KERJA
                    FROM MST_PEGAWAI MP
                    LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
                    LEFT JOIN (
                        SELECT DISTINCT
                            MST_PEGAWAI_MPG_KODE AS MPG_KODE
                            ,TO_CHAR(TPRP_BULAN_PAYROLL,'MM-YYYY') AS BULAN_PAYROLL_KODE
                            ,TPRP_ID
                            ,TPRP_JENIS_REMUN_PEGAWAI AS JENIS_REMUN
                        FROM TRANS_PAYROLL_REMUN_PEGAWAI 
                        WHERE TPRP_BULAN_PAYROLL = TO_DATE('$strDate','MM-YYYY')
                        AND REF_JNS_PJK_PAYROLL_RJPP_KODE = '" . $jnsPayroll . "'
                    ) TPR ON TPR.MPG_KODE = MP.MPG_KODE
                    LEFT JOIN (
                        SELECT DISTINCT
                            TPR.MST_PEGAWAI_MPG_KODE AS MPG_KODE
                            ,TO_CHAR(TPR.TPRP_BULAN_PAYROLL,'MM-YYYY') AS BULAN_PAYROLL_KODE
                            ,TPR.TPRP_ID
                            ,TPR.TPRP_KDKAWIN AS KODE_KAWIN
                            ,TPR.TPRP_JENIS_REMUN_PEGAWAI AS JENIS_REMUN
                        FROM TRANS_PAYROLL_REMUN_PEGAWAI TPR
                        JOIN TRANS_REKAP_REMUNERASI TRR ON TPR.MST_PEGAWAI_MPG_KODE = TRR.MST_PEGAWAI_MPG_KODE
                            AND TPR.TPRP_ID = TRR.TRR_TPRP_ID
                        JOIN TRANS_REKAP_TRANSFER_REMUN TRTR ON TRR.TR_RKP_TRANS_REMUN_TRTR_ID = TRTR.TRTR_ID
                            AND TRTR.TRTR_JENIS_REKAP = '" . KATEG_REKAP_GAJI . "'
                        WHERE TPR.TPRP_BULAN_PAYROLL = ADD_MONTHS(TO_DATE('$strDate','MM-YYYY'),-1)
                        AND TPR.REF_JNS_PJK_PAYROLL_RJPP_KODE = '" . JENIS_REKAP_REGULER . "'
                        AND TO_CHAR(TPR.TPRP_BULAN_PAYROLL,'MM') != '" . BULAN_AKHIR_THN_REKAP . "'
                    ) TPR2 ON TPR2.MPG_KODE = MP.MPG_KODE
                    LEFT JOIN (
                        SELECT
                            T.KODE_PEG
                            ,LISTAGG(T.STAT_PEG ,'|') WITHIN GROUP(ORDER BY T.TPRP_ID) STAT_PEG
                            ,LISTAGG(T.MASA_KERJA ,'|') WITHIN GROUP(ORDER BY T.TPRP_ID) MASA_KERJA
                            ,LISTAGG(T.JENIS_SPT ,'|') WITHIN GROUP(ORDER BY T.TPRP_ID) JENIS_SPT
                            ,MAX(T.BLN_GAJI) AS BLN_GAJI
                        FROM (
                            SELECT DISTINCT
                                TPR.MST_PEGAWAI_MPG_KODE AS KODE_PEG
                                ,SPS.SPPSP_JENIS_SPT AS JENIS_SPT
                                ,LPAD(TPR.REF_STATUS_PEG_RSPG_KODE,2,'0') AS STAT_PEG
                                ,MAX(TPR.TPRP_ID) AS TPRP_ID
                                ,LPAD(MAX(NVL(TPR.TPRP_MASA_KERJA_PEMOTONGAN,1)),2,'0') AS MASA_KERJA
                                ,MAX(TO_CHAR(TPR.TPRP_BULAN_PAYROLL,'YYYYMM')) AS BLN_GAJI
                            FROM TRANS_PAYROLL_REMUN_PEGAWAI TPR
                            JOIN SET_PAJAK_PAYROLL_STATUS_PEG SPS ON SPS.REF_JNS_PJK_PAYROLL_RJPP_KODE = TPR.REF_JNS_PJK_PAYROLL_RJPP_KODE
                                AND '|'||SPS.REF_STATUS_PEG_RSPG_KODE||'|' LIKE '%|'||TPR.REF_STATUS_PEG_RSPG_KODE||'|%'
                                AND SPS.SPPSP_TIPE_PEGAWAI = '" . TIPE_PEG_NONMEDIS . "'
                            WHERE TPR.TPRP_BULAN_PAYROLL >= TRUNC(TO_DATE('$strDate','MM-YYYY'),'YYYY')
                            AND TPR.TPRP_BULAN_PAYROLL <= TO_DATE('$strDate','MM-YYYY')
                            GROUP BY TPR.MST_PEGAWAI_MPG_KODE
                                    ,TPR.REF_STATUS_PEG_RSPG_KODE
                                    ,SPS.SPPSP_JENIS_SPT
                        ) T
                        GROUP BY T.KODE_PEG
                    ) TPR_STAT ON TPR_STAT.KODE_PEG = MP.MPG_KODE
                    LEFT JOIN (
                        SELECT 
                            SPPSP_JENIS_SPT
                            ,LISTAGG(REF_STATUS_PEG_RSPG_KODE ,'|') WITHIN GROUP(ORDER BY SPPSP_JENIS_SPT) REF_STATUS_PEG_RSPG_KODE
                        FROM (
                            SELECT 
                                SPS.REF_STATUS_PEG_RSPG_KODE
                                ,MIN(SPS.SPPSP_JENIS_SPT) SPPSP_JENIS_SPT
                            FROM SET_PAJAK_PAYROLL_STATUS_PEG SPS
                            LEFT JOIN SET_PAJAK_PINDAH_STATUS_PEG SPP ON SPP.SET_PJK_PAY_STAT_PEG_SPPSP_KD = SPS.SPPSP_KODE
                            WHERE SPS.SPPSP_ISAKTIF = '1' 
                            AND SPS.REF_JNS_PJK_PAYROLL_RJPP_KODE = '$jnsPayroll'
                            AND SPS.SPPSP_TIPE_PEGAWAI = '" . TIPE_PEG_NONMEDIS . "'
                            AND SPP.SPPSP_KODE IS NULL
                            GROUP BY SPS.REF_STATUS_PEG_RSPG_KODE
                        )
                        GROUP BY SPPSP_JENIS_SPT
                    ) SPS ON '|'||SPS.REF_STATUS_PEG_RSPG_KODE||'|' LIKE '%|'||MP.REF_STATUS_PEG_RSPG_KODE||'|%'
                    WHERE MP.MPG_ISAKTIF = '1'
                    AND MP.MPG_HANDKEY IS NOT NULL
                    $where
                    ORDER BY NAMA_PEG
                ");
                $data = $query->result_array();

                foreach ($data as $val) {

                    $val['IS_INPUT'] = 0;
                    $val['GAPOK'] = 0;
                    $val['TUNJ_ISTRI'] = 0;
                    $val['TUNJ_ANAK'] = 0;
                    $val['GAJI_BRUTO'] = 0;
                    $val['TUNJ_PNS'] = 0;
                    $val['TUNJ_STRUKTURAL'] = 0;
                    $val['TUNJ_FUNGSIONAL'] = 0;
                    $val['TUNJ_DAERAH'] = 0;
                    $val['TUNJ_PENCIL'] = 0;
                    $val['TUNJ_LAIN'] = 0;
                    $val['TUNJ_KOMPEN'] = 0;
                    $val['PEMBULATAN'] = 0;
                    $val['TUNJ_BERAS'] = 0;
                    $val['TUNJ_PPH'] = 0;
                    $val['POT_PFK_BULAN'] = 0;
                    $val['POT_PFK2'] = 0;
                    $val['POT_PPH_GAPOK'] = 0;
                    $val['POT_PPH_PEMERINTAH'] = 0;
                    $val['POT_SWRUM'] = 0;
                    $val['POT_KELBTJ'] = 0;
                    $val['POT_LAIN'] = 0;
                    $val['POT_TABRUM'] = 0;
                    $val['GAJI_NETTO'] = 0;
                    $val['KODE_SANDI'] = '';
                    $val['KODE_GOL'] = '';
                    $val['JENIS_PAYROLL'] = '';
                    $val['TUNJ_BPJS_KES'] = 0;
                    $val['BIAYA_JAB'] = 0;
                    $val['IURAN_PENSIUN'] = 0;
                    $val['POT_BPJS_KES'] = 0;
                    $val['POT_BPJS_TK'] = 0;
                    $val['POT_BPJS_KK'] = 0;
                    $val['TUNJ_BPJS_TK'] = 0;
                    $val['TUNJ_BPJS_KES'] = 0;
                    $val['IS_EDIT'] = 0; //editable
                    $val['IS_UBAH'] = 0; //ada perubahan
                    $val['IS_UPDATE'] = 0; //perlu update data pegawai
                    $fileStatPeg = $arrFile[$val['KODE_PEG']][getCol("colStat")] . '';
                    
                    $nip = str_replace("'", "",trim($arrFile[$val['KODE_PEG']][getCol("colNip")]));
                    if ($val['STATUS_PEG_KODE'] === KODE_STAT_PEG_PNS) { //status sudah berubah menjadi PNS
                        $val['NO'] = $cntErr;
                        $val['STAT_VER'] = '1';
                        $val['KET'] = 'Pegawai sudah tercatat dengan status PNS';

                        $val['STATUS_PEG_KODE'] = '';
                        $val['STATUS_PEG'] = '';
                        $val['BULAN_PAYROLL_KODE'] = '';
                        $val['BULAN_PAYROLL'] = '';

                        $arrError[] = $val;
                        $cntErr++;
                        $arrFile[$val['KODE_PEG']][getCol("colStatVerif")] = '1';
                    } else
                    if (in_array($val['STATUS_PEG_KODE'], array(KODE_STAT_PEG_PNS,KODE_STAT_PEG_CPNS,KODE_STAT_PEG_P3K))) { //hanya untuk status Non PNS
                        $val['NO'] = $cntErr;
                        $val['STAT_VER'] = '1';
                        $val['KET'] = 'Pegawai tercatat dengan status ' . $val['STATUS_PEG'];

                        $val['STATUS_PEG_KODE'] = '';
                        $val['STATUS_PEG'] = '';
                        $val['BULAN_PAYROLL_KODE'] = '';
                        $val['BULAN_PAYROLL'] = '';

                        $arrError[] = $val;
                        $cntErr++;
                        $arrFile[$val['KODE_PEG']][getCol("colStatVerif")] = '1';
                    } else
                    if (!empty($nip) && $nip != trim($val['NIP'])) { //update data NIP yg tidak sesuai, kec NIP di file kosong
                        $val['NO'] = $cntErr;
                        $val['NIP'] = $nip;
                        $val['STAT_VER'] = '4';
                        $val['KET'] = 'Data NIP tidak sesuai dengan data pegawai';

                        $val['IS_INPUT'] = 1;
                        $val['STATUS_PEG_KODE'] = (array_key_exists($fileStatPeg, $statMap)) ? $statMap[$fileStatPeg]['KODE'] : (($val['STATUS_PEG_KODE'] != '-') ? $val['STATUS_PEG_KODE'] : KODE_STAT_PEG_DEF);
                        $val['STATUS_PEG'] = (array_key_exists($fileStatPeg, $statMap)) ? $statMap[$fileStatPeg]['NAMA'] : (($val['STATUS_PEG'] != '-') ? $val['STATUS_PEG'] : $statPeg);
                        $val['BULAN_PAYROLL_KODE'] = (!$isReguler) ? $strDate : $val['BULAN_PAYROLL_KODE'];
                        if ($arrFile[$val['KODE_PEG']][getCol("colJenisPayroll")] == JENIS_REKAP_GAJI13) {
                            $val['BULAN_PAYROLL'] = 'Gaji 13 ' . $arrFile[$val['KODE_PEG']][getCol("colTahun")];
                        } else if ($arrFile[$val['KODE_PEG']][getCol("colJenisPayroll")] == JENIS_REKAP_GAJI14) {
                            $val['BULAN_PAYROLL'] = 'Gaji 14 ' . $arrFile[$val['KODE_PEG']][getCol("colTahun")];
                        } else if ($arrFile[$val['KODE_PEG']][getCol("colJenisPayroll")] == JENIS_REKAP_RAPEL) {
                            $val['BULAN_PAYROLL'] = 'Rapel ' . $val['BULAN_PAYROLL'];
                        } else if ($arrFile[$val['KODE_PEG']][getCol("colJenisPayroll")] == JENIS_REKAP_SUSULAN) {
                            $val['BULAN_PAYROLL'] = 'Susulan ' . $val['BULAN_PAYROLL'];
                        }
                        $val['JENIS_PAYROLL'] = $arrFile[$val['KODE_PEG']][getCol("colJenisPayroll")];
                        $val['GAPOK'] = number_format($arrFile[$val['KODE_PEG']][getCol("colGapok")], 2, ',', '.');
                        $val['TUNJ_ISTRI'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjIstri")], 2, ',', '.');
                        $val['TUNJ_ANAK'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjAnak")], 2, ',', '.');
                        $val['GAJI_BRUTO'] = number_format((float)$arrFile[$val['KODE_PEG']][getCol("colGapok")] + (float)$arrFile[$val['KODE_PEG']][getCol("colTunjIstri")] + (float)$arrFile[$val['KODE_PEG']][getCol("colTunjAnak")], 2, ',', '.');
                        $val['TUNJ_PNS'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjPNS")], 2, ',', '.');
                        $val['TUNJ_STRUKTURAL'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjStruk")], 2, ',', '.');
                        $val['TUNJ_FUNGSIONAL'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjFung")], 2, ',', '.');
                        $val['TUNJ_DAERAH'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjDaerah")], 2, ',', '.');
                        $val['TUNJ_PENCIL'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjPena")], 2, ',', '.');
                        $val['TUNJ_LAIN'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjLain")], 2, ',', '.');
                        $val['TUNJ_KOMPEN'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjKompen")], 2, ',', '.');
                        $val['PEMBULATAN'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPembulatan")], 2, ',', '.');
                        $val['TUNJ_BERAS'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjBeras")], 2, ',', '.');
                        $val['TUNJ_PPH'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjPPh")], 2, ',', '.');
                        $val['POT_PFK_BULAN'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotPfkBul")], 2, ',', '.');
                        $val['POT_PFK2'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotPfk2")], 2, ',', '.');
                        $val['POT_PPH_GAPOK'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotPPhGapok")], 2, ',', '.');
                        $val['POT_PPH_PEMERINTAH'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotPPhPem")], 2, ',', '.');
                        $val['POT_SWRUM'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotSwrum")], 2, ',', '.');
                        $val['POT_KELBTJ'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotKelbtj")], 2, ',', '.');
                        $val['POT_LAIN'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotLain")], 2, ',', '.');
                        $val['POT_TABRUM'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotTabrum")], 2, ',', '.');
                        $val['GAJI_NETTO'] = number_format($arrFile[$val['KODE_PEG']][getCol("colNetto")], 2, ',', '.');
                        $val['KODE_SANDI'] = $arrFile[$val['KODE_PEG']][getCol("colKodeSandi")];
                        $val['KODE_GOL'] = $arrFile[$val['KODE_PEG']][getCol("colKodeGol")];
                        $val['KODE_KAWIN'] = $arrFile[$val['KODE_PEG']][getCol("colMarital")];
                        $val['POT_BPJS_TK'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotBpjsTk")], 2, ',', '.');
                        $val['POT_BPJS_KES'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotBpjsKes")], 2, ',', '.');
                        $val['POT_BPJS_KK'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotBpjsKk")], 2, ',', '.');
                        $val['TUNJ_BPJS_TK'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjBpjsTk")], 2, ',', '.');
                        $val['TUNJ_BPJS_KES'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjBpjsKes")], 2, ',', '.');
                        $val['IS_EDIT'] = 1;
                        $val['IS_UPDATE'] = 2;

                        $cntStat++;
                        $arrError[] = $val;
                        $cntErr++;
                        $arrFile[$val['KODE_PEG']][getCol("colStatVerif")] = '1';
                    } else {
                        $val['IS_INPUT'] = 1;
                        $val['STATUS_PEG_KODE'] = (array_key_exists($fileStatPeg, $statMap)) ? $statMap[$fileStatPeg]['KODE'] : (($val['STATUS_PEG_KODE'] != '-') ? $val['STATUS_PEG_KODE'] : KODE_STAT_PEG_DEF);
                        $val['STATUS_PEG'] = (array_key_exists($fileStatPeg, $statMap)) ? $statMap[$fileStatPeg]['NAMA'] : (($val['STATUS_PEG'] != '-') ? $val['STATUS_PEG'] : $statPeg);
                        $val['BULAN_PAYROLL_KODE'] = (!$isReguler) ? $strDate : $val['BULAN_PAYROLL_KODE'];
                        if ($arrFile[$val['KODE_PEG']][getCol("colJenisPayroll")] == JENIS_REKAP_GAJI13) {
                            $val['BULAN_PAYROLL'] = 'Gaji 13 ' . $arrFile[$val['KODE_PEG']][getCol("colTahun")];
                        } else if ($arrFile[$val['KODE_PEG']][getCol("colJenisPayroll")] == JENIS_REKAP_GAJI14) {
                            $val['BULAN_PAYROLL'] = 'Gaji 14 ' . $arrFile[$val['KODE_PEG']][getCol("colTahun")];
                        } else if ($arrFile[$val['KODE_PEG']][getCol("colJenisPayroll")] == JENIS_REKAP_RAPEL) {
                            $val['BULAN_PAYROLL'] = 'Rapel ' . $val['BULAN_PAYROLL'];
                        } else if ($arrFile[$val['KODE_PEG']][getCol("colJenisPayroll")] == JENIS_REKAP_SUSULAN) {
                            $val['BULAN_PAYROLL'] = 'Susulan ' . $val['BULAN_PAYROLL'];
                        }
                        $val['JENIS_PAYROLL'] = $arrFile[$val['KODE_PEG']][getCol("colJenisPayroll")];
                        $val['GAPOK'] = number_format($arrFile[$val['KODE_PEG']][getCol("colGapok")], 2, ',', '.');
                        $val['TUNJ_ISTRI'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjIstri")], 2, ',', '.');
                        $val['TUNJ_ANAK'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjAnak")], 2, ',', '.');
                        $val['GAJI_BRUTO'] = number_format((float)$arrFile[$val['KODE_PEG']][getCol("colGapok")] + (float)$arrFile[$val['KODE_PEG']][getCol("colTunjIstri")] + (float)$arrFile[$val['KODE_PEG']][getCol("colTunjAnak")], 2, ',', '.');
                        $val['TUNJ_PNS'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjPNS")], 2, ',', '.');
                        $val['TUNJ_STRUKTURAL'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjStruk")], 2, ',', '.');
                        $val['TUNJ_FUNGSIONAL'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjFung")], 2, ',', '.');
                        $val['TUNJ_DAERAH'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjDaerah")], 2, ',', '.');
                        $val['TUNJ_PENCIL'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjPena")], 2, ',', '.');
                        $val['TUNJ_LAIN'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjLain")], 2, ',', '.');
                        $val['TUNJ_KOMPEN'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjKompen")], 2, ',', '.');
                        $val['PEMBULATAN'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPembulatan")], 2, ',', '.');
                        $val['TUNJ_BERAS'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjBeras")], 2, ',', '.');
                        $val['TUNJ_PPH'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjPPh")], 2, ',', '.');
                        $val['POT_PFK_BULAN'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotPfkBul")], 2, ',', '.');
                        $val['POT_PFK2'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotPfk2")], 2, ',', '.');
                        $val['POT_PPH_GAPOK'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotPPhGapok")], 2, ',', '.');
                        $val['POT_PPH_PEMERINTAH'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotPPhPem")], 2, ',', '.');
                        $val['POT_SWRUM'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotSwrum")], 2, ',', '.');
                        $val['POT_KELBTJ'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotKelbtj")], 2, ',', '.');
                        $val['POT_LAIN'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotLain")], 2, ',', '.');
                        $val['POT_TABRUM'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotTabrum")], 2, ',', '.');
                        $val['GAJI_NETTO'] = number_format($arrFile[$val['KODE_PEG']][getCol("colNetto")], 2, ',', '.');
                        $val['KODE_SANDI'] = $arrFile[$val['KODE_PEG']][getCol("colKodeSandi")];
                        $val['KODE_GOL'] = $arrFile[$val['KODE_PEG']][getCol("colKodeGol")];
                        $val['KODE_KAWIN'] = $arrFile[$val['KODE_PEG']][getCol("colMarital")];
                        $val['POT_BPJS_TK'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotBpjsTk")], 2, ',', '.');
                        $val['POT_BPJS_KES'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotBpjsKes")], 2, ',', '.');
                        $val['POT_BPJS_KK'] = number_format($arrFile[$val['KODE_PEG']][getCol("colPotBpjsKk")], 2, ',', '.');
                        $val['TUNJ_BPJS_TK'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjBpjsTk")], 2, ',', '.');
                        $val['TUNJ_BPJS_KES'] = number_format($arrFile[$val['KODE_PEG']][getCol("colTunjBpjsKes")], 2, ',', '.');
                        $val['IS_EDIT'] = 1;

                        $arrValid[] = $val;
                        $arrFile[$val['KODE_PEG']][getCol("colStatVerif")] = '0';
                    }

                }

            }
            
            //cek data yg tidak terdaftar di DB
            foreach ($arrFile as $err) {
                if ($err[getCol("colStatVerif")] == '') {
                    $val['KODE_PEG'] = $err[getCol("colKodePeg")];
                    $val['NIP'] = $err[getCol("colNip")];
                    $val['NAMA_PEG'] = $err[getCol("colNama")];
                    $val['NO'] = $cntErr;
                    $val['STAT_VER'] = '5';
                    $val['KET'] = empty($val['KODE_PEG']) ? 'Kode pegawai kosong' : 'Kode pegawai tidak terdaftar di SIMETRISS';
                    
                    $val['IS_INPUT'] = 1;
                    $val['BULAN_PAYROLL_KODE'] = (!$isReguler) ? $strDate : $blnPayroll;
                    if ($err[getCol("colJenisPayroll")] == JENIS_REKAP_GAJI13) {
                        $val['BULAN_PAYROLL'] = 'Gaji 13 ' . $err[getCol("colTahun")];
                    } else if ($err[getCol("colJenisPayroll")] == JENIS_REKAP_GAJI14) {
                        $val['BULAN_PAYROLL'] = 'Gaji 14 ' . $err[getCol("colTahun")];
                    } else if ($err[getCol("colJenisPayroll")] == JENIS_REKAP_RAPEL) {
                        $val['BULAN_PAYROLL'] = 'Rapel ' . $strDate;
                    } else if ($err[getCol("colJenisPayroll")] == JENIS_REKAP_SUSULAN) {
                        $val['BULAN_PAYROLL'] = 'Susulan ' . $strDate;
                    }
                    $val['JENIS_PAYROLL'] = $err[getCol("colJenisPayroll")];
                    $fileStatPeg = $err[getCol("colStat")] . '';
                    $val['STATUS_PEG_KODE'] = (array_key_exists($fileStatPeg, $statMap)) ? $statMap[$fileStatPeg]['KODE'] : KODE_STAT_PEG_DEF;
                    $val['STATUS_PEG'] = (array_key_exists($fileStatPeg, $statMap)) ? $statMap[$fileStatPeg]['NAMA'] : $statPeg;
                    $val['GAPOK'] = number_format($err[getCol("colGapok")], 2, ',', '.');
                    $val['TUNJ_ISTRI'] = number_format($err[getCol("colTunjIstri")], 2, ',', '.');
                    $val['TUNJ_ANAK'] = number_format($err[getCol("colTunjAnak")], 2, ',', '.');
                    $val['GAJI_BRUTO'] = number_format((float)$err[getCol("colGapok")] + (float)$err[getCol("colTunjIstri")] + (float)$err[getCol("colTunjAnak")], 2, ',', '.');
                    $val['TUNJ_PNS'] = number_format($err[getCol("colTunjPNS")], 2, ',', '.');
                    $val['TUNJ_STRUKTURAL'] = number_format($err[getCol("colTunjStruk")], 2, ',', '.');
                    $val['TUNJ_FUNGSIONAL'] = number_format($err[getCol("colTunjFung")], 2, ',', '.');
                    $val['TUNJ_DAERAH'] = number_format($err[getCol("colTunjDaerah")], 2, ',', '.');
                    $val['TUNJ_PENCIL'] = number_format($err[getCol("colTunjPena")], 2, ',', '.');
                    $val['TUNJ_LAIN'] = number_format($err[getCol("colTunjLain")], 2, ',', '.');
                    $val['TUNJ_KOMPEN'] = number_format($err[getCol("colTunjKompen")], 2, ',', '.');
                    $val['PEMBULATAN'] = number_format($err[getCol("colPembulatan")], 2, ',', '.');
                    $val['TUNJ_BERAS'] = number_format($err[getCol("colTunjBeras")], 2, ',', '.');
                    $val['TUNJ_PPH'] = number_format($err[getCol("colTunjPPh")], 2, ',', '.');
                    $val['POT_PFK_BULAN'] = number_format($err[getCol("colPotPfkBul")], 2, ',', '.');
                    $val['POT_PFK2'] = number_format($err[getCol("colPotPfk2")], 2, ',', '.');
                    $val['POT_PPH_GAPOK'] = number_format($err[getCol("colPotPPhGapok")], 2, ',', '.');
                    $val['POT_PPH_PEMERINTAH'] = number_format($err[getCol("colPotPPhPem")], 2, ',', '.');
                    $val['POT_SWRUM'] = number_format($err[getCol("colPotSwrum")], 2, ',', '.');
                    $val['POT_KELBTJ'] = number_format($err[getCol("colPotKelbtj")], 2, ',', '.');
                    $val['POT_LAIN'] = number_format($err[getCol("colPotLain")], 2, ',', '.');
                    $val['POT_TABRUM'] = number_format($err[getCol("colPotTabrum")], 2, ',', '.');
                    $val['GAJI_NETTO'] = number_format($err[getCol("colNetto")], 2, ',', '.');
                    $val['KODE_SANDI'] = $err[getCol("colKodeSandi")];
                    $val['KODE_GOL'] = $err[getCol("colKodeGol")];
                    $val['KODE_KAWIN'] = $err[getCol("colMarital")];
                    $val['TUNJ_BPJS_TK'] = number_format($err[getCol("colTunjBpjsTk")], 2, ',', '.');
                    $val['TUNJ_BPJS_KES'] = number_format($err[getCol("colTunjBpjsKes")], 2, ',', '.');
                    $val['POT_BPJS_TK'] = number_format($err[getCol("colPotBpjsTk")], 2, ',', '.');
                    $val['POT_BPJS_KES'] = number_format($err[getCol("colPotBpjsKes")], 2, ',', '.');
                    $val['POT_BPJS_KK'] = number_format($err[getCol("colPotBpjsKk")], 2, ',', '.');
                    $val['BIAYA_JAB'] = 0;
                    $val['IURAN_PENSIUN'] = 0;
                    $val['IS_EDIT'] = 1;
                    $val['IS_UBAH'] = 0;
                    $val['IS_UPDATE'] = 1;
                    
                    $arrError[] = $val;
                    $cntErr++;
                    $err[getCol("colStatVerif")] = '2';
                }
            }
            
            $res['valid'] = $arrValid;
            $res['error'] = $arrError;
            $res['cntErrStat'] = $cntStat;
            $res['status'] = 1;
            $res['msg'] = 'Data berhasil diverifikasi.';
            
        } else {
            $res['status'] = 0;
            $res['msg'] = 'File kosong. Harap periksa kembali file yang diunggah.';
        }
        
        return $res;
    }

    /*
     * proses simpan data
     */
    function simpanDataInput($post) {
        $result = array(
            'status' => TRUE,
            'msg' => ''
        );
        
        $statusHapus = $post['statusHapus'];
        $isRekapBaru = $post['statusBaru'];
        $detailInput = $post['detailInput'];
        $idUser = $this->session->userdata('userid');
        $cntError = 0;
        $cntValid = 0;
        $ret = '';
        
        if ($statusHapus == 'true') { //rekap dihapus
            foreach ($detailInput as $val) {
                if ($val['IS_INPUT'] == 1) {
                    $data = array(
                        ":ID_TRANS" => $val['ID_TRANS'],
                        ":USER_ID" => $idUser,
                        ":OUT_RES" => ''
                    );
                    $ret = $this->ora_call_procedure('PACK_REMUNERASI.RESET_GAJI', $data);
                    if ($ret == 0) {
                        $cntError++;
                    } else {
                        $cntValid++;
                    }
                }
            }
        } else if ($isRekapBaru == 'true') { //rekap baru
            foreach ($detailInput as $val) {
                if ($val['IS_INPUT'] == 1) { //dicentang
                    
                    $data = array(
                        ":JENIS_PAYROLL" => $val['JENIS_PAYROLL'],
                        ":ID_TRANS" => $val['ID_TRANS'],
                        ":JENIS_REMUN" => ' ',
                        ":KODE_STAT_PEG_DEF" => KODE_STAT_PEG_DEF,
                        ":KODE_PEG" => $val['KODE_PEG'],
                        ":KODE_GOL" => $val['KODE_GOL'],
                        ":MASA_KERJA" => $val['MASA_KERJA'],
                        ":BULAN_PAYROLL" => $val['BULAN_PAYROLL_KODE'],
                        ":GAPOK" => formatNo($val['GAPOK']) + 0,
                        ":TUNJ_ISTRI" => formatNo($val['TUNJ_ISTRI']) + 0,
                        ":TUNJ_ANAK" => formatNo($val['TUNJ_ANAK']) + 0,
                        ":TUNJ_PNS" => formatNo($val['TUNJ_PNS']) + 0,
                        ":TUNJ_STRUKTURAL" => formatNo($val['TUNJ_STRUKTURAL']) + 0,
                        ":TUNJ_FUNGSIONAL" => formatNo($val['TUNJ_FUNGSIONAL']) + 0,
                        ":TUNJ_DAERAH" => formatNo($val['TUNJ_DAERAH']) + 0,
                        ":TUNJ_PENCIL" => formatNo($val['TUNJ_PENCIL']) + 0,
                        ":TUNJ_LAIN" => formatNo($val['TUNJ_LAIN']) + 0,
                        ":TUNJ_KOMPEN" => formatNo($val['TUNJ_KOMPEN']) + 0,
                        ":PEMBULATAN" => formatNo($val['PEMBULATAN']) + 0,
                        ":TUNJ_BERAS" => formatNo($val['TUNJ_BERAS']) + 0,
                        ":TUNJ_PPH" => formatNo($val['TUNJ_PPH']) + 0,
                        ":POT_PFK_BULAN" => formatNo($val['POT_PFK_BULAN']) + 0,
                        ":POT_PFK2" => formatNo($val['POT_PFK2']) + 0,
                        ":POT_PPH_GAPOK" => formatNo($val['POT_PPH_GAPOK']) + 0,
                        ":POT_PPH_PMRT" => formatNo($val['POT_PPH_PEMERINTAH']) + 0,
                        ":POT_SWRUM" => formatNo($val['POT_SWRUM']) + 0,
                        ":POT_KELBTJ" => formatNo($val['POT_KELBTJ']) + 0,
                        ":POT_LAIN" => formatNo($val['POT_LAIN']) + 0,
                        ":POT_TABRUM" => formatNo($val['POT_TABRUM']) + 0,
                        ":GAJI_NETTO" => formatNo($val['GAJI_NETTO']) + 0,
                        ":KODE_SANDI" => $val['KODE_SANDI'],
                        ":KODE_KAWIN" => $val['KODE_KAWIN'],
                        ":TUNJ_BPJS_TK" => formatNo($val['TUNJ_BPJS_TK']) + 0,
                        ":TUNJ_BPJS_KES" => formatNo($val['TUNJ_BPJS_KES']) + 0,
                        ":BIAYA_JAB" => formatNo($val['BIAYA_JAB']) + 0,
                        ":IURAN_PENSIUN" => formatNo($val['IURAN_PENSIUN']) + 0,
                        ":POT_BPJS_KES" => formatNo($val['POT_BPJS_KES']) + 0,
                        ":POT_BPJS_TK" => formatNo($val['POT_BPJS_TK']) + 0,
                        ":POT_BPJS_KK" => formatNo($val['POT_BPJS_KK']) + 0,
                        ":IS_UPDATE" => $val['IS_UPDATE'],
                        ":NIP" => $val['NIP'],
                        ":STATUS_PEG_KODE" => $val['STATUS_PEG_KODE'],
                        ":USER_ID" => $idUser,
                        ":OUT_RES" => ''
                    );
                    $ret = $this->ora_call_procedure('PACK_REMUNERASI.INPUT_GAJI', $data);
                    if ($ret == 0) {
                        $cntError++;
                    } else {
                        $cntValid++;
                    }
                }
            }
        } else { //edit rekap
            foreach ($detailInput as $val) {
                if ($val['IS_INPUT'] == 1 && $val['IS_UBAH'] == 1) { //dicentang & ada perubahan
                    $data = array(
                        ":ID_TRANS" => $val['ID_TRANS'],
                        ":KODE_PEG" => $val['KODE_PEG'],
                        ":GAPOK" => formatNo($val['GAPOK']) + 0,
                        ":TUNJ_ISTRI" => formatNo($val['TUNJ_ISTRI']) + 0,
                        ":TUNJ_ANAK" => formatNo($val['TUNJ_ANAK']) + 0,
                        ":TUNJ_PNS" => formatNo($val['TUNJ_PNS']) + 0,
                        ":TUNJ_STRUKTURAL" => formatNo($val['TUNJ_STRUKTURAL']) + 0,
                        ":TUNJ_FUNGSIONAL" => formatNo($val['TUNJ_FUNGSIONAL']) + 0,
                        ":TUNJ_DAERAH" => formatNo($val['TUNJ_DAERAH']) + 0,
                        ":TUNJ_PENCIL" => formatNo($val['TUNJ_PENCIL']) + 0,
                        ":TUNJ_LAIN" => formatNo($val['TUNJ_LAIN']) + 0,
                        ":TUNJ_KOMPEN" => formatNo($val['TUNJ_KOMPEN']) + 0,
                        ":PEMBULATAN" => formatNo($val['PEMBULATAN']) + 0,
                        ":TUNJ_BERAS" => formatNo($val['TUNJ_BERAS']) + 0,
                        ":TUNJ_PPH" => formatNo($val['TUNJ_PPH']) + 0,
                        ":POT_PFK_BULAN" => formatNo($val['POT_PFK_BULAN']) + 0,
                        ":POT_PFK2" => formatNo($val['POT_PFK2']) + 0,
                        ":POT_PPH_GAPOK" => formatNo($val['POT_PPH_GAPOK']) + 0,
                        ":POT_PPH_PMRT" => formatNo($val['POT_PPH_PEMERINTAH']) + 0,
                        ":POT_SWRUM" => formatNo($val['POT_SWRUM']) + 0,
                        ":POT_KELBTJ" => formatNo($val['POT_KELBTJ']) + 0,
                        ":POT_LAIN" => formatNo($val['POT_LAIN']) + 0,
                        ":POT_TABRUM" => formatNo($val['POT_TABRUM']) + 0,
                        ":GAJI_NETTO" => formatNo($val['GAJI_NETTO']) + 0,
                        ":KODE_SANDI" => $val['KODE_SANDI'],
                        ":KODE_KAWIN" => $val['KODE_KAWIN'],
                        ":TUNJ_BPJS_KES" => formatNo($val['TUNJ_BPJS_KES']) + 0,
                        ":BIAYA_JAB" => formatNo($val['BIAYA_JAB']) + 0,
                        ":IURAN_PENSIUN" => formatNo($val['IURAN_PENSIUN']) + 0,
                        ":POT_BPJS_KES" => formatNo($val['POT_BPJS_KES']) + 0,
                        ":POT_BPJS_TK" => formatNo($val['POT_BPJS_TK']) + 0,
                        ":POT_BPJS_KK" => formatNo($val['POT_BPJS_KK']) + 0,
                        ":USER_ID" => $idUser,
                        ":OUT_RES" => ''
                    );
                    $ret = $this->ora_call_procedure('PACK_REMUNERASI.UPDATE_GAJI', $data);
                    if ($ret == 0) {
                        $cntError++;
                    } else {
                        $cntValid++;
                    }
                }
            }
        }
        
        if ($cntValid == 0) {
            $result['status'] = FALSE;
            $result['message'] = 'Data gagal disimpan. Harap hubungi ISIRS.';
        } else if ($cntError > 0) {
            $result['status'] = FALSE;
            $result['message'] = 'Sebagian data gagal disimpan. Harap hubungi ISIRS.';
        } else {
            $result['status'] = TRUE;
            $result['message'] = 'Data berhasil disimpan.';
        }
        
        return $result;
    }

    /*
     * ambil data input
     */
    public function cariDataInput($post) {
        
        $data = $this->ora_call_procedure_cursor('PACK_REMUNERASI.GET_DATA_GAJI', array(
            ':SATKER' => empty($post['cariSatker']) ? ' ' : $post['cariSatker'],
            ':KODE_PEG' => empty($post['cariPegawai']) ? ' ' : $post['cariPegawai'],
            ':BULAN_AWAL' => $post['cariBlnGaji'] ."-". $post['cariThnGaji'],
            ':BULAN_AKHIR' => $post['cariBlnGaji'] ."-". $post['cariThnGaji'],
            ':JENIS_PAYROLL' => $post['cariJenisGaji'],
            ':STAT_PEG' => $post['statPeg'],
            ':USER_ID' => $this->session->userdata('userid'),
            ':OUT_CURSOR' => ''
        ));
        
        return $data;
    }

    /*
     * cari data pegawai
     */
    function cariDataPegawai($nama = '') {
        
        $where = empty($nama) ? "" : "AND UPPER(MPG_NAMA) LIKE '%" .strtoupper($nama). "%'";
        $query = $this->db->query("
            SELECT 
                MPG_KODE  AS KODE_PEG,
                MPG_NAMA||
                    DECODE(NVL(TRIM(MPG_GELAR_DEPAN),''),'','',' '||MPG_GELAR_DEPAN)||
                    DECODE(NVL(TRIM(MPG_GELAR_BELAKANG),''),'','',' '||MPG_GELAR_BELAKANG)
                AS NAMA_PEG,
                MPG_NIP AS NIP
            FROM MST_PEGAWAI
            WHERE MPG_ISAKTIF = '1'
            AND MPG_HANDKEY IS NOT NULL
            $where
            ORDER BY MPG_NAMA
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }
    
}