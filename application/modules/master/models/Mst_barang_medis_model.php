<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_barang_medis_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    public function load_all_master_barang_medis($kelompok_barang='',$periode_stok_opname='',$REF_PENYEDIA_BARANG_RPBRG_KODE='',$MBMDS_KODE='',$data_form = array()){

        $this->db->select("TO_CHAR(MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL", FALSE);
        $this->db->select("SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_GUDANG", FALSE);
        $this->db->select("SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE AS KODE_GUDANG", FALSE);
        $this->db->join('SET_GUDANG_BARANG_MEDIS', 'SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE = MST_PERIODE_STOCK_OPNAME.SET_GUDANG_SGBRGM_KODE', 'inner');
        $this->db->where("MPSTOK_KODE", $periode_stok_opname, true);
        $periode_stok_opname_skrg = $this->db->get('MST_PERIODE_STOCK_OPNAME')->row(0);

        // get periode stok opname sebelumnya
        $this->db->select("TO_CHAR(MPSTOK_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL_STOK", FALSE);
        $this->db->select("TO_CHAR(MPSTOK_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR_STOK", FALSE);
        $this->db->where("MPSTOK_TGL_AKHIR+1 = TO_DATE('".$periode_stok_opname_skrg->TGL_AWAL."','DD-MM-YYYY')", null, FALSE);
        $this->db->where("SET_GUDANG_SGBRGM_KODE = 'IFB'", null, FALSE);
        $this->db->where("MPSTOK_ISAKTIF = '1'", null, FALSE);
        $periode_stok_opname_sblm = $this->db->get('MST_PERIODE_STOCK_OPNAME')->row(0);
        if ($periode_stok_opname_sblm) {
            $sqlMutasiStok = "
              LEFT JOIN (
                SELECT 
                  D1.MST_BR_MDS_MBMDS_KODE AS KODE_BARANG
                  ,M1.SET_GUDANG_SGBRGM_KODE AS KODE_GUDANG
                  ,DTPSTOK_JML_REAL - DTPSTOK_JML_ED - DTPSTOK_JML_RUSAK AS STOK_AWAL
                  -- ,DTPSTOK_JML_OK
                FROM TRANS_PERIODE_STOCK_OPNAME T1
                INNER JOIN MST_PERIODE_STOCK_OPNAME M1 ON M1.MPSTOK_KODE = T1.REF_PER_STO_OPN_MPSTOK_KODE
                INNER JOIN DET_TRANS_PERIODE_STOCK_OPNAME D1 ON T1.TPSTOK_KODE = D1.MST_PR_STCK_OP_TPSTOK_KD
                WHERE M1.MPSTOK_TGL_AWAL = TO_DATE('$periode_stok_opname_sblm->TGL_AWAL_STOK','DD-MM-YYYY')
                  AND M1.MPSTOK_TGL_AKHIR = TO_DATE('$periode_stok_opname_sblm->TGL_AKHIR_STOK','DD-MM-YYYY')
                  AND M1.SET_GUDANG_SGBRGM_KODE = '$periode_stok_opname_skrg->KODE_GUDANG'
              ) DTPSO_SBLM ON DTPSO_SBLM.KODE_BARANG = MST_BARANG_MEDIS.MBMDS_KODE AND DTPSO_SBLM.KODE_GUDANG = SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE

              LEFT JOIN (
                SELECT SUM(NVL(DTAMBM.DTAMBM_JML, 0) * (
                   CASE RJTF.RJTFAR_JENIS
                    WHEN 'K'
                     THEN - 1
                    WHEN 'D'
                     THEN 1
                    ELSE 0
                    END
                   )) AS TRANS_STOK
                 ,TAMBM.MST_UN_INSSMB_MINS_KD AS KODE_UNIT_GUDANG
                 ,DTAMBM.MST_BR_MD_MBMDS_KODE AS KODE_BARANG
                FROM DET_TRANS_ALL_MUTASI_BRG_MEDIS DTAMBM
                INNER JOIN TRANS_ALL_MUTASI_BARANG_MEDIS TAMBM ON tambm.TAMBM_ID = DTAMBM.TR_AL_MTS_BR_MDS_TMBM_ID
                 AND NVL(TAMBM.TAMBM_ISBATAL, 0) = 0
                INNER JOIN REF_JENIS_TRANS_FARMASI RJTF ON RJTF.RJTFAR_KODE = TAMBM.RF_JNS_TR_FRM_RJTFAR_KD
                WHERE NVL(DTAMBM.DTAMBM_ISBATAL, 0) = 0
                 AND (
                  TAMBM.TAMBM_TGL_TRANS >= TO_DATE('$periode_stok_opname_sblm->TGL_AWAL_STOK', 'DD-MM-YYYY')
                   AND TAMBM.TAMBM_TGL_TRANS < TO_DATE('".$periode_stok_opname_skrg->TGL_AWAL."', 'DD-MM-YYYY')
                  )
                 AND TAMBM.MST_UN_INSSMB_MINS_KD = '$periode_stok_opname_skrg->KODE_UNIT_GUDANG'
                GROUP BY DTAMBM.MST_BR_MD_MBMDS_KODE
                 ,TAMBM.MST_UN_INSSMB_MINS_KD
              ) MUTASI ON MUTASI.KODE_BARANG = MST_BARANG_MEDIS.MBMDS_KODE AND SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE = MUTASI.KODE_UNIT_GUDANG
            ";
        } else {
            $sqlMutasiStok = "
              LEFT JOIN (
                SELECT 
                  D1.MST_BR_MDS_MBMDS_KODE AS KODE_BARANG
                  ,M1.SET_GUDANG_SGBRGM_KODE AS KODE_GUDANG
                  ,0 AS STOK_AWAL
                  -- ,DTPSTOK_JML_OK
                FROM TRANS_PERIODE_STOCK_OPNAME T1
                INNER JOIN MST_PERIODE_STOCK_OPNAME M1 ON M1.MPSTOK_KODE = T1.REF_PER_STO_OPN_MPSTOK_KODE
                INNER JOIN DET_TRANS_PERIODE_STOCK_OPNAME D1 ON T1.TPSTOK_KODE = D1.MST_PR_STCK_OP_TPSTOK_KD
                WHERE M1.MPSTOK_TGL_AWAL = TO_DATE('".$periode_stok_opname_skrg->TGL_AWAL."','DD-MM-YYYY')
                  AND M1.SET_GUDANG_SGBRGM_KODE = '$periode_stok_opname_skrg->KODE_GUDANG'
              ) DTPSO_SBLM ON DTPSO_SBLM.KODE_BARANG = MST_BARANG_MEDIS.MBMDS_KODE AND DTPSO_SBLM.KODE_GUDANG = SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE
              LEFT JOIN (
                SELECT SUM(NVL(DTAMBM.DTAMBM_JML, 0) * (
                   CASE RJTF.RJTFAR_JENIS
                    WHEN 'K'
                     THEN - 1
                    WHEN 'D'
                     THEN 1
                    ELSE 0
                    END
                   )) AS TRANS_STOK
                 ,TAMBM.MST_UN_INSSMB_MINS_KD AS KODE_UNIT_GUDANG
                 ,DTAMBM.MST_BR_MD_MBMDS_KODE AS KODE_BARANG
                FROM DET_TRANS_ALL_MUTASI_BRG_MEDIS DTAMBM
                INNER JOIN TRANS_ALL_MUTASI_BARANG_MEDIS TAMBM ON tambm.TAMBM_ID = DTAMBM.TR_AL_MTS_BR_MDS_TMBM_ID
                 AND NVL(TAMBM.TAMBM_ISBATAL, 0) = 0
                INNER JOIN REF_JENIS_TRANS_FARMASI RJTF ON RJTF.RJTFAR_KODE = TAMBM.RF_JNS_TR_FRM_RJTFAR_KD
                WHERE NVL(DTAMBM.DTAMBM_ISBATAL, 0) = 0
                  AND TAMBM.TAMBM_TGL_TRANS < TO_DATE('".$periode_stok_opname_skrg->TGL_AWAL."', 'DD-MM-YYYY')
                  AND TAMBM.MST_UN_INSSMB_MINS_KD = '$periode_stok_opname_skrg->KODE_UNIT_GUDANG'
                GROUP BY DTAMBM.MST_BR_MD_MBMDS_KODE
                 ,TAMBM.MST_UN_INSSMB_MINS_KD
              ) MUTASI ON MUTASI.KODE_BARANG = MST_BARANG_MEDIS.MBMDS_KODE AND SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE = MUTASI.KODE_UNIT_GUDANG
            ";
        }

        $where ='';
        if($kelompok_barang){
            $where = " AND MST_BARANG_MEDIS.REF_KEL_BRNG_MDS_RKBRGM_KODE='$kelompok_barang'";
        }
        if($REF_PENYEDIA_BARANG_RPBRG_KODE){
             $where .= " AND MST_BARANG_MEDIS.REF_PENYD_BRNG_RPBRG_KODE='$REF_PENYEDIA_BARANG_RPBRG_KODE'";
        }
        $WHERE_MBMDS_KODE="";
        if($MBMDS_KODE){
            $WHERE_MBMDS_KODE = " AND MST_BARANG_MEDIS.MBMDS_KODE='$MBMDS_KODE'";
        }

        $WHERE_NAMA_DAGANG="";
        if(!empty($data_form['keyword_nama_barang'])){
            $WHERE_NAMA_DAGANG = " AND lower(MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG) like '%".strtolower($data_form['keyword_nama_barang'])."%'";
        }
        
        $sql = "
        SELECT DTPSO.REF_PER_STO_OPN_MPSTOK_KODE
            ,MST_BARANG_MEDIS.MBMDS_KODE
            ,MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG
            ,to_char(SYSDATE, 'dd/mm/YYYY') AS tanggal_hari_ini
            ,(SELECT TO_CHAR(MPSTOK_TGL_AWAL,'dd/mm/YYYY') FROM MST_PERIODE_STOCK_OPNAME WHERE MPSTOK_KODE='$periode_stok_opname') AS tanggal_hari_ini
            ,REF_KEL_BARANG_MEDIS.RKBRGM_NAMA AS kelompok_barang
            ,TO_CHAR(NVL(DTPSO.DTPSTOK_JML_OK,0), 'fm999999999990.00') AS DTPSTOK_JML_OK
            ,TO_CHAR(NVL(DTPSO.DTPSTOK_JML_OK,0), 'fm999999999990.00') AS JUMLAH_OK_ASLI
            ,TO_CHAR(NVL(DTPSO.DTPSTOK_JML_RUSAK,0), 'fm999999999990.00') AS DTPSTOK_JML_RUSAK
            ,TO_CHAR(NVL(DTPSO.DTPSTOK_JML_ED,0), 'fm999999999990.00') AS DTPSTOK_JML_ED
            ,TO_CHAR(NVL(DTPSO.DTPSTOK_JML_REAL,0), 'fm999999999990.00') AS DTPSTOK_JML_REAL
            ,TO_CHAR(NVL(DTPSO_SBLM.STOK_AWAL, 0) + NVL(MUTASI.TRANS_STOK, 0), 'fm999999999999999990.00') AS SISA_STOK
            
            --,0 DTPSTOK_JML_RUSAK
            --,10000 DTPSTOK_JML_OK
            --,0 DTPSTOK_JML_ED
            --,10000 as DTPSTOK_JML_REAL
            ,REF_SATUAN_BARANG.RSBRG_NAMA
            ,DTPSO.DTPSTOK_KODE
            ,MST_BARANG_MEDIS_PABRIK.MST_PABRIK_MPBRK_KODE
            ,DTPSO.TPSTOK_KODE
            ,MST_BARANG_MEDIS.*
            ,MST_PABRIK.MPBRK_NAMA
        FROM MST_BARANG_MEDIS
        CROSS JOIN SET_GUDANG_BARANG_MEDIS
        INNER JOIN REF_KEL_BARANG_MEDIS ON REF_KEL_BARANG_MEDIS.RKBRGM_KODE = MST_BARANG_MEDIS.REF_KEL_BRNG_MDS_RKBRGM_KODE
        LEFT JOIN REF_SATUAN_BARANG ON MST_BARANG_MEDIS.REF_SATUAN_BARANG_RSBRG_KODE = REF_SATUAN_BARANG.RSBRG_KODE
        LEFT JOIN MST_BARANG_MEDIS_PABRIK ON MST_BARANG_MEDIS_PABRIK.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
        LEFT JOIN MST_PABRIK ON MST_BARANG_MEDIS_PABRIK.MST_PABRIK_MPBRK_KODE = MST_PABRIK.MPBRK_KODE
        LEFT JOIN (
            SELECT *
            FROM TRANS_PERIODE_STOCK_OPNAME
            INNER JOIN DET_TRANS_PERIODE_STOCK_OPNAME ON TRANS_PERIODE_STOCK_OPNAME.TPSTOK_KODE = DET_TRANS_PERIODE_STOCK_OPNAME.MST_PR_STCK_OP_TPSTOK_KD
                AND TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE = '$periode_stok_opname'
            ) DTPSO ON DTPSO.MST_BR_MDS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
        $sqlMutasiStok
        WHERE 
            MST_BARANG_MEDIS.MBMDS_ISAKTIF = 1 
            AND SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE = '$periode_stok_opname_skrg->KODE_GUDANG'
            --AND MST_BARANG_MEDIS.MBMDS_BRG_JADI=1
            $where
            $WHERE_MBMDS_KODE
            $WHERE_NAMA_DAGANG
        ORDER BY LOWER(MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG) ASC
        ";
        
        $data_stok_barang = $this->db->query($sql)->result_array();

        foreach ($data_stok_barang as &$value) {
            settype($value['DTPSTOK_JML_OK'], 'float');
            settype($value['JUMLAH_OK_ASLI'], 'float');
            settype($value['DTPSTOK_JML_RUSAK'], 'float');
            settype($value['DTPSTOK_JML_ED'], 'float');
            settype($value['DTPSTOK_JML_REAL'], 'float');
            settype($value['STOK_SISA'], 'float');
        }
        
        return $data_stok_barang;
    }

    public function load_stok_opname_export($kelompok_barang='',$periode_stok_opname=''){
        $this->db->select("TO_CHAR(MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL", FALSE);
        $this->db->select("SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_GUDANG", FALSE);
        $this->db->select("SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE AS KODE_GUDANG", FALSE);
        $this->db->join('SET_GUDANG_BARANG_MEDIS', 'SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE = MST_PERIODE_STOCK_OPNAME.SET_GUDANG_SGBRGM_KODE', 'inner');
        $this->db->where("MPSTOK_KODE", $periode_stok_opname, true);
        $periode_stok_opname_skrg = $this->db->get('MST_PERIODE_STOCK_OPNAME')->row(0);
        // get periode stok opname sebelumnya
        $this->db->select("TO_CHAR(MPSTOK_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL_STOK", FALSE);
        $this->db->select("TO_CHAR(MPSTOK_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR_STOK", FALSE);
        $this->db->where("MPSTOK_TGL_AKHIR+1 = TO_DATE('".$periode_stok_opname_skrg->TGL_AWAL."','DD-MM-YYYY')", null, FALSE);
        $this->db->where("SET_GUDANG_SGBRGM_KODE = 'IFB'", null, FALSE);
        $this->db->where("MPSTOK_ISAKTIF = '1'", null, FALSE);
        $periode_stok_opname_sblm = $this->db->get('MST_PERIODE_STOCK_OPNAME')->row(0);
        if ($periode_stok_opname_sblm) {
            $sqlMutasiStok = "
              LEFT JOIN (
                SELECT 
                  D1.MST_BR_MDS_MBMDS_KODE AS KODE_BARANG
                  ,M1.SET_GUDANG_SGBRGM_KODE AS KODE_GUDANG
                  ,DTPSTOK_JML_REAL - DTPSTOK_JML_ED - DTPSTOK_JML_RUSAK AS STOK_AWAL
                  -- ,DTPSTOK_JML_OK
                FROM TRANS_PERIODE_STOCK_OPNAME T1
                INNER JOIN MST_PERIODE_STOCK_OPNAME M1 ON M1.MPSTOK_KODE = T1.REF_PER_STO_OPN_MPSTOK_KODE
                INNER JOIN DET_TRANS_PERIODE_STOCK_OPNAME D1 ON T1.TPSTOK_KODE = D1.MST_PR_STCK_OP_TPSTOK_KD
                WHERE M1.MPSTOK_TGL_AWAL = TO_DATE('$periode_stok_opname_sblm->TGL_AWAL_STOK','DD-MM-YYYY')
                  AND M1.MPSTOK_TGL_AKHIR = TO_DATE('$periode_stok_opname_sblm->TGL_AKHIR_STOK','DD-MM-YYYY')
                  AND M1.SET_GUDANG_SGBRGM_KODE = '$periode_stok_opname_skrg->KODE_GUDANG'
              ) DTPSO_SBLM ON DTPSO_SBLM.KODE_BARANG = MST_BARANG_MEDIS.MBMDS_KODE AND DTPSO_SBLM.KODE_GUDANG = SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE

              LEFT JOIN (
                SELECT SUM(NVL(DTAMBM.DTAMBM_JML, 0) * (
                   CASE RJTF.RJTFAR_JENIS
                    WHEN 'K'
                     THEN - 1
                    WHEN 'D'
                     THEN 1
                    ELSE 0
                    END
                   )) AS TRANS_STOK
                 ,TAMBM.MST_UN_INSSMB_MINS_KD AS KODE_UNIT_GUDANG
                 ,DTAMBM.MST_BR_MD_MBMDS_KODE AS KODE_BARANG
                FROM DET_TRANS_ALL_MUTASI_BRG_MEDIS DTAMBM
                INNER JOIN TRANS_ALL_MUTASI_BARANG_MEDIS TAMBM ON tambm.TAMBM_ID = DTAMBM.TR_AL_MTS_BR_MDS_TMBM_ID
                 AND NVL(TAMBM.TAMBM_ISBATAL, 0) = 0
                INNER JOIN REF_JENIS_TRANS_FARMASI RJTF ON RJTF.RJTFAR_KODE = TAMBM.RF_JNS_TR_FRM_RJTFAR_KD
                WHERE NVL(DTAMBM.DTAMBM_ISBATAL, 0) = 0
                 AND (
                  TAMBM.TAMBM_TGL_TRANS >= TO_DATE('$periode_stok_opname_sblm->TGL_AWAL_STOK', 'DD-MM-YYYY')
                   AND TAMBM.TAMBM_TGL_TRANS < TO_DATE('".$periode_stok_opname_skrg->TGL_AWAL."', 'DD-MM-YYYY')
                  )
                 AND TAMBM.MST_UN_INSSMB_MINS_KD = '$periode_stok_opname_skrg->KODE_UNIT_GUDANG'
                GROUP BY DTAMBM.MST_BR_MD_MBMDS_KODE
                 ,TAMBM.MST_UN_INSSMB_MINS_KD
              ) MUTASI ON MUTASI.KODE_BARANG = MST_BARANG_MEDIS.MBMDS_KODE AND SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE = MUTASI.KODE_UNIT_GUDANG
            ";
        } else {
            $sqlMutasiStok = "
              LEFT JOIN (
                SELECT 
                  D1.MST_BR_MDS_MBMDS_KODE AS KODE_BARANG
                  ,M1.SET_GUDANG_SGBRGM_KODE AS KODE_GUDANG
                  ,0 AS STOK_AWAL
                  -- ,DTPSTOK_JML_OK
                FROM TRANS_PERIODE_STOCK_OPNAME T1
                INNER JOIN MST_PERIODE_STOCK_OPNAME M1 ON M1.MPSTOK_KODE = T1.REF_PER_STO_OPN_MPSTOK_KODE
                INNER JOIN DET_TRANS_PERIODE_STOCK_OPNAME D1 ON T1.TPSTOK_KODE = D1.MST_PR_STCK_OP_TPSTOK_KD
                WHERE M1.MPSTOK_TGL_AWAL = TO_DATE('".$periode_stok_opname_skrg->TGL_AWAL."','DD-MM-YYYY')
                  AND M1.SET_GUDANG_SGBRGM_KODE = '$periode_stok_opname_skrg->KODE_GUDANG'
              ) DTPSO_SBLM ON DTPSO_SBLM.KODE_BARANG = MST_BARANG_MEDIS.MBMDS_KODE AND DTPSO_SBLM.KODE_GUDANG = SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE
              LEFT JOIN (
                SELECT SUM(NVL(DTAMBM.DTAMBM_JML, 0) * (
                   CASE RJTF.RJTFAR_JENIS
                    WHEN 'K'
                     THEN - 1
                    WHEN 'D'
                     THEN 1
                    ELSE 0
                    END
                   )) AS TRANS_STOK
                 ,TAMBM.MST_UN_INSSMB_MINS_KD AS KODE_UNIT_GUDANG
                 ,DTAMBM.MST_BR_MD_MBMDS_KODE AS KODE_BARANG
                FROM DET_TRANS_ALL_MUTASI_BRG_MEDIS DTAMBM
                INNER JOIN TRANS_ALL_MUTASI_BARANG_MEDIS TAMBM ON tambm.TAMBM_ID = DTAMBM.TR_AL_MTS_BR_MDS_TMBM_ID
                 AND NVL(TAMBM.TAMBM_ISBATAL, 0) = 0
                INNER JOIN REF_JENIS_TRANS_FARMASI RJTF ON RJTF.RJTFAR_KODE = TAMBM.RF_JNS_TR_FRM_RJTFAR_KD
                WHERE NVL(DTAMBM.DTAMBM_ISBATAL, 0) = 0
                  AND TAMBM.TAMBM_TGL_TRANS < TO_DATE('".$periode_stok_opname_skrg->TGL_AWAL."', 'DD-MM-YYYY')
                  AND TAMBM.MST_UN_INSSMB_MINS_KD = '$periode_stok_opname_skrg->KODE_UNIT_GUDANG'
                GROUP BY DTAMBM.MST_BR_MD_MBMDS_KODE
                 ,TAMBM.MST_UN_INSSMB_MINS_KD
              ) MUTASI ON MUTASI.KODE_BARANG = MST_BARANG_MEDIS.MBMDS_KODE AND SET_GUDANG_BARANG_MEDIS.MST_UNIT_INSTALASI_MINS_KODE = MUTASI.KODE_UNIT_GUDANG
            ";
        }


        $where ='';
        if($kelompok_barang){
            $where = " AND MST_BARANG_MEDIS.REF_KEL_BRNG_MDS_RKBRGM_KODE='$kelompok_barang'";
        }
        
        $sql = "
        SELECT 
            MST_BARANG_MEDIS.MBMDS_KODE
            ,MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG
            ,REF_KEL_BARANG_MEDIS.RKBRGM_NAMA AS kelompok_barang
            ,(CASE MST_BARANG_MEDIS.MBMDS_ALOKASI_DANA WHEN '1' THEN
                'Pengadaan'
                WHEN '2' THEN
                'Bantuan'
                END
             ) AS ALOKASI
            ,TO_CHAR(NVL(DTPSO_SBLM.STOK_AWAL, 0) + NVL(MUTASI.TRANS_STOK, 0), 'fm999999999999999990.00') AS SISA_STOK
            ,TO_CHAR(NVL(DTPSO.DTPSTOK_JML_REAL,0), 'fm999999999990.00') AS DTPSTOK_JML_REAL
            --,TO_CHAR(NVL(DTPSO.DTPSTOK_JML_OK,0), 'fm999999999990.00') AS DTPSTOK_JML_OK
            ,TO_CHAR(NVL(DTPSO.DTPSTOK_JML_RUSAK,0), 'fm999999999990.00') AS DTPSTOK_JML_RUSAK
            ,TO_CHAR(NVL(DTPSO.DTPSTOK_JML_ED,0), 'fm999999999990.00') AS DTPSTOK_JML_ED
            ,MTBM.HARGA_DASAR
            ,MTBM.HARGA_JUAL
            ,TO_CHAR(NVL(DTPSO.MTRFBM_HDASAR  ,0), 'fm999999999990.00')  AS HARGA_DASAR
            ,TO_CHAR(NVL(DTPSO.MTRFBM_HARGA_JUAL ,0), 'fm999999999990.00')  AS HARGA_JUAL
            ,REF_SATUAN_BARANG.RSBRG_NAMA
            ,NVL(MST_PABRIK.MPBRK_NAMA,'-')
            ,TO_CHAR(NVL(DTPSO.DTPSTOK_JML_REAL,0)-(NVL(DTPSO.DTPSTOK_JML_RUSAK,0)+NVL(DTPSO.DTPSTOK_JML_ED,0)), 'fm999999999990.00') AS JUMLAH_SISA
            ,TO_CHAR((NVL(DTPSO.DTPSTOK_JML_REAL,0)-(NVL(DTPSO.DTPSTOK_JML_RUSAK,0)+NVL(DTPSO.DTPSTOK_JML_ED,0)))*NVL(DTPSO.MTRFBM_HDASAR,0), 'fm999999999990.00') AS HARGA_SISA
            ,TO_CHAR(NVL(DTPSO.DTPSTOK_JML_RUSAK,0)+NVL(DTPSO.DTPSTOK_JML_ED,0), 'fm999999999990.00') AS JUMLAH_RUSAK
            ,TO_CHAR((NVL(DTPSO.DTPSTOK_JML_RUSAK,0)+NVL(DTPSO.DTPSTOK_JML_ED,0)) * NVL(DTPSO.MTRFBM_HDASAR,0), 'fm999999999990.00') AS HARGA_RUSAK
            ,MST_BARANG.MB_KODE_OBAT AS KODE_OBAT,
            ' '|| MST_BARANG.MB_KODE AS KODE_SIMAK,
            MST_BARANG.MB_NAMA AS NAMA_BARANG_SIMAK,
            MST_GOLONGAN_BARANG.MGB_NAMA AS GOLONGAN_SIMAK,
            MST_BIDANG_BARANG.MBB_NAMA AS NAMA_BIDANG_SIMAK,
            MST_KELOMPOK_BARANG.MKB_NAMA AS KELOMPOK_SIMAK,
            MST_SUB_KELOMPOK_BARANG.MSKB_NAMA AS SUB_KELOMPOK_SIMAK,
            MST_SUB_SUB_KELOMPOK_BARANG.MSSKB_NAMA AS SUB_SUB_KELOMPOK_SIMAK,
            REF_SATUAN_BARANG.RSBRG_NAMA AS SATUAN_BARANG_SIMAK,
            MST_GRUP_PERSEDIAAN.MGP_NAMA AS GROUP_PERSEDIAAN_SIMAK,
            NVL(MST_BARANG_MEDIS.MBMDS_BRG_JADI,0) AS MBMDS_BRG_JADI
        FROM MST_BARANG_MEDIS
        CROSS JOIN SET_GUDANG_BARANG_MEDIS
        INNER JOIN REF_KEL_BARANG_MEDIS ON REF_KEL_BARANG_MEDIS.RKBRGM_KODE = MST_BARANG_MEDIS.REF_KEL_BRNG_MDS_RKBRGM_KODE
        LEFT JOIN (
            SELECT 
              TA.MST_BARANG_MEDIS_MBMDS_KODE,
                TO_CHAR(NVL(TA.MTRFBM_HDASAR  ,0), 'fm999999999990.00')  AS HARGA_DASAR,
                TO_CHAR(NVL(TA.MTRFBM_HARGA_JUAL ,0), 'fm999999999990.00')  AS HARGA_JUAL
            FROM 
                MST_TARIF_BARANG_MEDIS TA
            WHERE TA.MTRFBM_ISAKTIF = 1 
             AND TA.MTRFBM_TGL_AWAL = (SELECT MAX(TB.MTRFBM_TGL_AWAL) FROM MST_TARIF_BARANG_MEDIS TB WHERE TB.MST_BARANG_MEDIS_MBMDS_KODE = TA.MST_BARANG_MEDIS_MBMDS_KODE GROUP BY TB.MST_BARANG_MEDIS_MBMDS_KODE)
         
        ) MTBM ON MTBM.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
        LEFT JOIN REF_SATUAN_BARANG ON MST_BARANG_MEDIS.REF_SATUAN_BARANG_RSBRG_KODE = REF_SATUAN_BARANG.RSBRG_KODE
        LEFT JOIN MST_BARANG_MEDIS_PABRIK ON MST_BARANG_MEDIS_PABRIK.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
        LEFT JOIN MST_PABRIK ON MST_BARANG_MEDIS_PABRIK.MST_PABRIK_MPBRK_KODE = MST_PABRIK.MPBRK_KODE
        LEFT JOIN (
            SELECT *
            FROM TRANS_PERIODE_STOCK_OPNAME
            INNER JOIN MST_PERIODE_STOCK_OPNAME ON MST_PERIODE_STOCK_OPNAME.MPSTOK_KODE = TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE
            INNER JOIN DET_TRANS_PERIODE_STOCK_OPNAME ON TRANS_PERIODE_STOCK_OPNAME.TPSTOK_KODE = DET_TRANS_PERIODE_STOCK_OPNAME.MST_PR_STCK_OP_TPSTOK_KD
                AND TRANS_PERIODE_STOCK_OPNAME.REF_PER_STO_OPN_MPSTOK_KODE = '$periode_stok_opname'
            LEFT JOIN MST_TARIF_BARANG_MEDIS TA  ON TA.MST_BARANG_MEDIS_MBMDS_KODE = DET_TRANS_PERIODE_STOCK_OPNAME.MST_BR_MDS_MBMDS_KODE  
            AND MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL >= TA.MTRFBM_TGL_AWAL AND MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL <= NVL(TA.MTRFBM_TGL_AKHIR,MST_PERIODE_STOCK_OPNAME.MPSTOK_TGL_AWAL+1)
            AND NVL(TA.MTRFBM_ISAKTIF, 0) = 1
            ) DTPSO ON DTPSO.MST_BR_MDS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
        LEFT JOIN MST_BARANG ON MST_BARANG.MB_KODE_OBAT = MST_BARANG_MEDIS.MBMDS_KODE
        LEFT JOIN MST_GOLONGAN_BARANG ON MST_GOLONGAN_BARANG.MGB_KODE = MST_BARANG.MST_GOL_BRG_MGB_KODE
        LEFT JOIN MST_BIDANG_BARANG ON MST_BIDANG_BARANG.MBB_KODE_SIMAK = MST_BARANG.MST_BID_BRG_MBB_KODE AND MST_BIDANG_BARANG.MBB_MGB_KODE_SIMAK = MST_GOLONGAN_BARANG.MGB_KODE
        LEFT JOIN MST_KELOMPOK_BARANG ON MST_KELOMPOK_BARANG.MKB_KODE_SIMAK = MST_BARANG.MST_KEL_BRG_MKB_KODE
        AND MST_KELOMPOK_BARANG.MKB_MBB_KODE_SIMAK = MST_BIDANG_BARANG.MBB_KODE_SIMAK AND MST_KELOMPOK_BARANG.MKB_MGB_KODE_SIMAK = MST_GOLONGAN_BARANG.MGB_KODE
        LEFT JOIN MST_SUB_KELOMPOK_BARANG 
        ON MST_SUB_KELOMPOK_BARANG.MSKB_KODE_SIMAK = MST_BARANG.MST_SUB_KEL_BRG_MSSKB_KODE 
        AND MST_SUB_KELOMPOK_BARANG.MSKB_MKB_KODE_SIMAK = MST_KELOMPOK_BARANG.MKB_KODE_SIMAK
        AND MST_SUB_KELOMPOK_BARANG.MSKB_MBB_KODE_SIMAK =MST_BIDANG_BARANG.MBB_KODE_SIMAK
        AND MST_SUB_KELOMPOK_BARANG.MSKB_MGB_KODE_SIMAK = MST_GOLONGAN_BARANG.MGB_KODE
        LEFT JOIN MST_SUB_SUB_KELOMPOK_BARANG ON MST_BARANG.MST_SUB2_KEL_BRG_MSSKB_KODE = MST_SUB_SUB_KELOMPOK_BARANG.MSSKB_KODE
        LEFT JOIN REF_SATUAN_BARANG ON REF_SATUAN_BARANG.RSBRG_KODE = MST_BARANG.REF_SATUAN_BRG_RSBRG_KODE
        LEFT JOIN MST_GRUP_PERSEDIAAN ON MST_GRUP_PERSEDIAAN.MGP_KODE = MST_BARANG.MST_GRUP_SEDIA_MGP_KODE
        $sqlMutasiStok
        WHERE 
            MST_BARANG_MEDIS.MBMDS_ISAKTIF = 1 
            AND SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE = '$periode_stok_opname_skrg->KODE_GUDANG'
            -- AND MST_BARANG_MEDIS.MBMDS_BRG_JADI=1
            AND (DTPSTOK_JML_OK>0 OR DTPSTOK_JML_REAL>0 OR DTPSTOK_JML_OK>0 OR DTPSTOK_JML_ED>0 OR DTPSTOK_JML_RUSAK>0 OR (NVL(DTPSO_SBLM.STOK_AWAL, 0) + NVL(MUTASI.TRANS_STOK, 0)) != 0) 
            $where
        ORDER BY MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG ASC
        ";
        
        $data_stok_barang = $this->db->query($sql)->result_array();

        foreach ($data_stok_barang as &$value) {
            settype($value['DTPSTOK_JML_OK'], 'float');
            settype($value['JUMLAH_OK_ASLI'], 'float');
            settype($value['DTPSTOK_JML_RUSAK'], 'float');
            settype($value['DTPSTOK_JML_ED'], 'float');
            settype($value['DTPSTOK_JML_REAL'], 'float');
            settype($value['STOK_SISA'], 'float');
        }
        
        return $data_stok_barang;
    }

    public function load_all_barang_medis($keyword=""){
        $whereKeyword='';
        if($keyword){
            $whereKeyword = " AND lower(MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG) LIKE '".strtolower($keyword)."%'";
        }

        $sql = "
        SELECT
            MST_BARANG_MEDIS.*,to_char(SYSDATE,'dd/mm/YYYY') AS tanggal_hari_ini,REF_KEL_BARANG_MEDIS.RKBRGM_NAMA AS kelompok_barang
            ,MST_BARANG_MEDIS_PABRIK.MST_PABRIK_MPBRK_KODE
            ,MST_PABRIK.MPBRK_NAMA
        FROM MST_BARANG_MEDIS 

        LEFT JOIN 
            REF_KEL_BARANG_MEDIS ON REF_KEL_BARANG_MEDIS.RKBRGM_KODE = MST_BARANG_MEDIS.REF_KEL_BRNG_MDS_RKBRGM_KODE 
            LEFT JOIN MST_BARANG_MEDIS_PABRIK ON MST_BARANG_MEDIS_PABRIK.MST_BARANG_MEDIS_MBMDS_KODE = MST_BARANG_MEDIS.MBMDS_KODE
            LEFT JOIN MST_PABRIK ON MST_BARANG_MEDIS_PABRIK.MST_PABRIK_MPBRK_KODE = MST_PABRIK.MPBRK_KODE
        WHERE MST_BARANG_MEDIS.MBMDS_ISAKTIF = 1 $whereKeyword
        ORDER BY lower(MST_BARANG_MEDIS.MBMDS_NAMA_DAGANG) ASC";
        
        return $this->db->query($sql)->result_array();
    }

    public function load_cara_bayar_per_barang($kode_barang){
        $sql ="SELECT 
            mbmcb.MBMCB_ID,
            mbmcb.MBMCB_ISAKTIF,
             mbmcb.MST_BARANG_MEDIS_MBMDS_KODE,
         coalesce(rcb1.RCB_KODE,rcb11.RCB_KODE,'') RCB_KODE_LEVEL_1,
         ( coalesce(rcb1.RCB_NAMA,rcb11.RCB_NAMA,'SEMUA') || ' - ' || coalesce(rcb1.RCB_KODE,rcb11.RCB_KODE,'')) RCB_NAMA_LEVEL_1,
         coalesce(rcb2.RCB_KODE,rcb22.RCB_KODE,'') RCB_KODE_LEVEL_2,
         (coalesce(rcb2.RCB_NAMA,rcb22.RCB_NAMA,'SEMUA') ||' - '||coalesce(rcb2.RCB_KODE,rcb22.RCB_KODE,'')) RCB_NAMA_LEVEL_2,
         coalesce(rcb3.RCB_KODE,'') RCB_KODE_LEVEL_3,
         (coalesce(rcb3.RCB_NAMA,'SEMUA') || ' - ' || coalesce(rcb3.RCB_KODE,'') )RCB_NAMA_LEVEL_3,
            CASE WHEN RPB.RPBRG_KODE IS NOT NULL THEN RPB.RPBRG_NAMA || ' - ' || RPB.RPBRG_KODE ELSE '' END AS REF_PENYD_BRNG_RPBRG_KODE
        FROM MAP_BRG_MEDIS_CARA_BAYAR mbmcb
        LEFT JOIN REF_PENYEDIA_BARANG RPB ON RPB.RPBRG_KODE = mbmcb.REF_PENYD_BRNG_RPBRG_KODE
        LEFT JOIN REF_CARA_BAYAR rcb3 ON rcb3.RCB_LEVEL = 3 
         AND mbmcb.REF_CARA_BAYAR_RCB_KODE = rcb3.RCB_KODE
        LEFT JOIN REF_CARA_BAYAR rcb2 ON rcb2.RCB_LEVEL = 2 
         AND mbmcb.REF_CARA_BAYAR_RCB_KODE = rcb2.RCB_KODE
        LEFT JOIN REF_CARA_BAYAR rcb1 ON rcb1.RCB_LEVEL = 1 
         AND mbmcb.REF_CARA_BAYAR_RCB_KODE = rcb1.RCB_KODE
        LEFT JOIN REF_CARA_BAYAR rcb22 ON rcb22.RCB_LEVEL = 2 
         AND rcb3.RCB_PARENT = rcb22.RCB_KODE
        LEFT JOIN REF_CARA_BAYAR rcb11 ON rcb11.RCB_LEVEL = 1 
         AND (rcb22.RCB_PARENT = rcb11.RCB_KODE OR rcb2.RCB_PARENT = rcb11.RCB_KODE) 
        WHERE mbmcb.MST_BARANG_MEDIS_MBMDS_KODE = '$kode_barang' ORDER BY mbmcb.MBMCB_ID ASC";
        $result = $this->db->query($sql);
        return $result;
    } 

    public function load_penyedia_barang() {
        return $this->db->where('RPBRG_ISAKTIF = 1')->get('REF_PENYEDIA_BARANG')->result();
    }

}