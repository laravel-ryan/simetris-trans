<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Trans_penilaian_akhlak_peg_model extends MY_Model {
    function __construct() {
        parent::__construct();
    }

    function getDataPegawai($userid){
        $sql="SELECT CASE 
                WHEN MP.MPG_GELAR_DEPAN IS NOT NULL
                    THEN MP.MPG_GELAR_DEPAN
                ELSE ''
                END || INITCAP(MP.MPG_NAMA) || CASE 
                WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL
                    THEN ', ' || MP.MPG_GELAR_BELAKANG
                ELSE ''
                END AS NAMA
            ,MP.MPG_KODE MPG_KODE
            ,MP.MPG_NIP AS NIP
            ,JF.JABATAN_KODE
            ,JF.JABATAN
            ,TUPMUS.MSU_NAMA
            ,TUPMUS.MST_UNIT_MSU_KODE
            ,MP_KEPALA.MPG_KODE AS MPG_KODE_KEPALA
            ,CASE 
                WHEN MP_KEPALA.MPG_GELAR_DEPAN IS NOT NULL
                    THEN MP_KEPALA.MPG_GELAR_DEPAN
                ELSE ''
                END || INITCAP(MP_KEPALA.MPG_NAMA) || CASE 
                WHEN MP_KEPALA.MPG_GELAR_BELAKANG IS NOT NULL
                    THEN ', ' || MP_KEPALA.MPG_GELAR_BELAKANG
                ELSE ''
                END AS NAMA_KEPALA
        FROM MST_USER MU
        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MU.MST_PEG_MPG_KODE
        LEFT JOIN (
            SELECT TUP.MST_PEGAWAI_MPG_KODE
                ,TUP.MST_UNIT_MSU_KODE
                ,MSU.MSU_NAMA
                ,MSU.MST_PEGAWAI_MPG_KODE AS MPG_KODE_KEPALA
                ,ROW_NUMBER() OVER (
                    PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI DESC
                    ) RN
            FROM TRANS_UNIT_PEGAWAI TUP
            LEFT JOIN MST_UNIT MSU ON TUP.MST_UNIT_MSU_KODE = MSU.MSU_KODE
            WHERE TUP.TUP_ISAKTIF = '1'
            ) TUPMUS ON MP.MPG_KODE = TUPMUS.MST_PEGAWAI_MPG_KODE
            AND TUPMUS.RN = 1
        LEFT JOIN MST_PEGAWAI MP_KEPALA ON MP_KEPALA.MPG_KODE = TUPMUS.MPG_KODE_KEPALA
        LEFT JOIN (
            SELECT MST_PEGAWAI_MPG_KODE
                ,LISTAGG(RJJF.RJJABF_KODE, ',') WITHIN
            GROUP (
			ORDER BY RJJF.RJJABF_NAMA
			) AS JABATAN_KODE
                ,LISTAGG(RJJF.RJJABF_NAMA, ',') WITHIN
            GROUP (
                    ORDER BY RJJF.RJJABF_NAMA
                    ) AS JABATAN
            FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
            LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
            WHERE TJFP.TJFPEG_ISAKTIF = '1'
                AND (CASE WHEN TJFP.TJFPEG_MASA_JABATAN IS NOT NULL AND TJFP.TJFPEG_MASA_JABATAN != 0 
                THEN ADD_MONTHS(TJFP.TJFPEG_TGL_SKMULAI, TJFP.TJFPEG_MASA_JABATAN) ELSE SYSDATE END)  >= SYSDATE
            GROUP BY TJFP.MST_PEGAWAI_MPG_KODE
            ) JF ON JF.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
        WHERE MU.MU_USERID = '".$userid."'";
        $query= $this->db->query($sql);
        // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $result = $query->row_array();
        return $result;
    }

    function getDataPegawaiByMpgKode($mpg_kode){
        $sql="SELECT CASE 
                WHEN MP.MPG_GELAR_DEPAN IS NOT NULL
                    THEN MP.MPG_GELAR_DEPAN
                ELSE ''
                END || INITCAP(MP.MPG_NAMA) || CASE 
                WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL
                    THEN ', ' || MP.MPG_GELAR_BELAKANG
                ELSE ''
                END AS NAMA
            ,MP.MPG_KODE MPG_KODE
            ,MP.MPG_NIP AS NIP
            ,JF.JABATAN
            ,TUPMUS.MSU_NAMA
            ,TUPMUS.MST_UNIT_MSU_KODE
            ,MP_KEPALA.MPG_KODE AS MPG_KODE_KEPALA
            ,CASE 
                WHEN MP_KEPALA.MPG_GELAR_DEPAN IS NOT NULL
                    THEN MP_KEPALA.MPG_GELAR_DEPAN
                ELSE ''
                END || INITCAP(MP_KEPALA.MPG_NAMA) || CASE 
                WHEN MP_KEPALA.MPG_GELAR_BELAKANG IS NOT NULL
                    THEN ', ' || MP_KEPALA.MPG_GELAR_BELAKANG
                ELSE ''
                END AS NAMA_KEPALA
        FROM MST_PEGAWAI MP
        JOIN MST_USER MU ON MP.MPG_KODE = MU.MST_PEG_MPG_KODE
        LEFT JOIN (
            SELECT TUP.MST_PEGAWAI_MPG_KODE
                ,TUP.MST_UNIT_MSU_KODE
                ,MSU.MSU_NAMA
                ,MSU.MST_PEGAWAI_MPG_KODE AS MPG_KODE_KEPALA
                ,ROW_NUMBER() OVER (
                    PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI DESC
                    ) RN
            FROM TRANS_UNIT_PEGAWAI TUP
            LEFT JOIN MST_UNIT MSU ON TUP.MST_UNIT_MSU_KODE = MSU.MSU_KODE
            WHERE TUP.TUP_ISAKTIF = '1'
            ) TUPMUS ON MP.MPG_KODE = TUPMUS.MST_PEGAWAI_MPG_KODE
            AND TUPMUS.RN = 1
        LEFT JOIN MST_PEGAWAI MP_KEPALA ON MP_KEPALA.MPG_KODE = TUPMUS.MPG_KODE_KEPALA
        LEFT JOIN (
            SELECT MST_PEGAWAI_MPG_KODE
                ,LISTAGG(RJJF.RJJABF_NAMA, ',') WITHIN
            GROUP (
                    ORDER BY RJJF.RJJABF_NAMA
                    ) AS JABATAN
            FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
            LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
            WHERE TJFP.TJFPEG_ISAKTIF = '1'
                AND (CASE WHEN TJFP.TJFPEG_MASA_JABATAN IS NOT NULL AND TJFP.TJFPEG_MASA_JABATAN != 0 
                THEN ADD_MONTHS(TJFP.TJFPEG_TGL_SKMULAI, TJFP.TJFPEG_MASA_JABATAN) ELSE SYSDATE END)  >= SYSDATE
            GROUP BY TJFP.MST_PEGAWAI_MPG_KODE
            ) JF ON JF.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
        WHERE MP.MPG_KODE = '".$mpg_kode."'";
        $query= $this->db->query($sql);
        $result = $query->row_array();
        return $result;
    }

    function getPenilaian($bulan, $tahun, $msu_unit, $kode_jenis_penilaian, $kode_pegawai = '', $status_verif = '', $is_pj_adlog = FALSE){
        $next_month = date('Y-m-d', strtotime($tahun.'-'.$bulan.'-'.'01 +1 month'));

        $arr_where = array();
        if($kode_pegawai != ''){
            $arr_where[] = array(
                'condition'=>"TUPMUS.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'",
                'operator'=>'AND'
            );
        }
        if($status_verif != ''){
            $arr_where[] = array(
                'condition'=>"TPAP.TPAP_IS_VERIF = '".$status_verif."'",
                'operator'=>'AND'
            );
        }

        $where = "";
        if(is_array($msu_unit)){
            $msu_unit_in = "('".implode("','",$msu_unit)."')";
            
            $where = "
            WHERE 
            TUPMUS.MST_UNIT_MSU_KODE IN $msu_unit_in
            AND RKPAP.RKPAP_KODE = '".$kode_jenis_penilaian."'
            AND TO_CHAR(TPAP_BULAN_PENILAIAN, 'MM-YYYY') =  '".$bulan."-".$tahun."'
            ";

            $where_tupmus = " AND MSU.MSU_KODE IN $msu_unit_in ";
        }
        elseif($is_pj_adlog){
            $where = "
            WHERE 
            F_CEK_HAK_AKSES_UNIT(TUPMUS.MST_UNIT_MSU_KODE,".$this->session->userdata('userid').") = 1 
            AND RKPAP.RKPAP_KODE = '".$kode_jenis_penilaian."'
            AND TO_CHAR(TPAP_BULAN_PENILAIAN, 'MM-YYYY') =  '".$bulan."-".$tahun."'
            ";

            $where_tupmus = " AND F_CEK_HAK_AKSES_UNIT(MSU.MSU_KODE,".$this->session->userdata('userid').") = 1";
        }
        else{
            $where = "
            WHERE 
            SUBSTR(TUPMUS.MST_UNIT_MSU_KODE,1,4) = SUBSTR('".$msu_unit."', 1, 4)
            AND RKPAP.RKPAP_KODE = '".$kode_jenis_penilaian."'
            AND TO_CHAR(TPAP_BULAN_PENILAIAN, 'MM-YYYY') =  '".$bulan."-".$tahun."'
            ";

            $where_tupmus = " AND SUBSTR(MSU.MSU_KODE,1,4) = SUBSTR('".$msu_unit."', 1, 4) 
            AND 1 = (
			CASE 
				WHEN LENGTH('".$msu_unit."') = 6
				THEN(CASE WHEN MSU.MSU_KODE != '".$msu_unit."' THEN 0 ELSE 1 END)
				ELSE 1
				END
			)";
        }
        
        foreach ($arr_where as $key => $value) {
            if($where == ''){
                $where = " WHERE ".$value['condition'];
            }
            else{
                $where .= " ".$value['operator']." ".$value['condition'];
            }
        }

        $sql="
        SELECT 
        TPAP.TPAP_ID AS ID,
        TPAP.TPAP_IS_VERIF STATUS_VERIF, 
        TO_CHAR(TPAP.TPAP_TANGGAL_VERIF, 'DD-MM-YYYY HH24:MI:SS') TGL_VERIF,
        TPAP.MST_PEGAWAI_MPG_KODE_NILAI AS KODE_PEGAWAI,
        TO_CHAR(TPAP_BULAN_PENILAIAN, 'MM-YYYY') AS BULAN_PENILAIAN,
        DTPAP.REF_JNS_PENIL_AKH_PEG_RJPAP_KD AS JENIS_PENILAIAN,
        DTPAP.DTPAP_STATUS_PENILAIAN AS STATUS_PENILAIAN
        FROM TRANS_PENILAIAN_AKHLAK_PEG TPAP
        LEFT JOIN DET_TRANS_PENILAIAN_AKHLAK_PEG DTPAP ON TPAP.TPAP_ID = DTPAP.TRANS_PENIL_AKHLAK_PEG_TPAP_ID
        JOIN REF_JENIS_PENILAIAN_AKHLAK_PEG RJPAP ON RJPAP.RJPAP_KODE = DTPAP.REF_JNS_PENIL_AKH_PEG_RJPAP_KD
        JOIN REF_KAT_PENILAIAN_AKHLAK_PEG RKPAP ON RJPAP.REF_KAT_PENIL_AKH_PEG_RKPAP_KD = RKPAP.RKPAP_KODE
        JOIN (
            SELECT 
                TUP.MST_PEGAWAI_MPG_KODE
                ,TUP.MST_UNIT_MSU_KODE
                ,ROW_NUMBER() OVER (
                    PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI DESC
                    ) RN
            FROM TRANS_UNIT_PEGAWAI TUP
            LEFT JOIN MST_UNIT MSU ON TUP.MST_UNIT_MSU_KODE = MSU.MSU_KODE
            WHERE TUP.TUP_ISAKTIF = '1'
            AND TUP.TUP_TGL_SKMULAI < TO_DATE('".$next_month."', 'YYYY-MM-DD')
            AND (TUP.TUP_TGL_SKAKHIR > TO_DATE('".$next_month."', 'YYYY-MM-DD') OR TUP.TUP_TGL_SKAKHIR IS NULL)
            $where_tupmus
            ) TUPMUS ON TPAP.MST_PEGAWAI_MPG_KODE_NILAI = TUPMUS.MST_PEGAWAI_MPG_KODE
            AND TUPMUS.RN = 1
        $where       
        ";
        // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }


    function getDataPegawaiUnit($bulan, $tahun, $msu_kode, $is_pj_adlog = FALSE){
        $next_month = date('Y-m-d', strtotime($tahun.'-'.$bulan.'-'.'01 +1 month'));

        if(is_array($msu_kode)){
            $msu_kode_in = "('".implode("','",$msu_kode)."')";
            $where_unit = " AND MSU.MSU_KODE IN $msu_kode_in";
        }
        elseif($is_pj_adlog){
            $where_unit = " AND F_CEK_HAK_AKSES_UNIT(MSU.MSU_KODE,".$this->session->userdata('userid').") = 1 ";
        }
        else{
            $where_unit = " AND SUBSTR(MSU.MSU_KODE,1,4) = SUBSTR('".$msu_kode."', 1, 4) 
            AND 1 = (
			CASE 
				WHEN LENGTH('".$msu_kode."') = 6
				THEN(CASE WHEN MSU.MSU_KODE != '".$msu_kode."' THEN 0 ELSE 1 END)
				ELSE 1
				END
			) ";
        }

        $sql="
        SELECT CASE 
                WHEN MP.MPG_GELAR_DEPAN IS NOT NULL
                    THEN MP.MPG_GELAR_DEPAN
                ELSE ''
                END || INITCAP(MP.MPG_NAMA) || CASE 
                WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL
                    THEN ', ' || MP.MPG_GELAR_BELAKANG
                ELSE ''
                END AS NAMA
            ,MP.MPG_KODE MPG_KODE
            ,TUPMUS.MST_UNIT_MSU_KODE
            ,TPAP.IS_VERIF IS_VERIF
            ,TPAP.TGL_VERIF TGL_VERIF
            ,TPAP.USER_VERIF USER_VERIF
        FROM (
            SELECT TUP.MST_PEGAWAI_MPG_KODE
                ,TUP.MST_UNIT_MSU_KODE
                ,MSU.MSU_NAMA
                ,MSU.MST_PEGAWAI_MPG_KODE AS MPG_KODE_KEPALA
                ,ROW_NUMBER() OVER (
                    PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI DESC
                    ) RN
            FROM TRANS_UNIT_PEGAWAI TUP
            LEFT JOIN MST_UNIT MSU ON TUP.MST_UNIT_MSU_KODE = MSU.MSU_KODE
            WHERE TUP.TUP_ISAKTIF = '1'
            AND TUP.TUP_TGL_SKMULAI < TO_DATE('".$next_month."', 'YYYY-MM-DD')
            AND (TUP.TUP_TGL_SKAKHIR > TO_DATE('".$next_month."', 'YYYY-MM-DD') OR TUP.TUP_TGL_SKAKHIR IS NULL)
            $where_unit
            ) TUPMUS 
        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TUPMUS.MST_PEGAWAI_MPG_KODE
        LEFT JOIN (SELECT 
            MST_PEGAWAI_MPG_KODE_NILAI MPG_KODE_NILAI,
            TPAP_IS_VERIF IS_VERIF, 
            TO_CHAR(TPAP_TANGGAL_VERIF, 'DD-MM-YYYY') TGL_VERIF, 
            TPAP_USER_VERIF USER_VERIF
            FROM TRANS_PENILAIAN_AKHLAK_PEG
            WHERE TO_CHAR(TPAP_BULAN_PENILAIAN, 'DD-MM-YYYY') = '01-".$bulan."-".$tahun."'
            )TPAP ON TPAP.MPG_KODE_NILAI = TUPMUS.MST_PEGAWAI_MPG_KODE
        WHERE TUPMUS.RN = 1 
        ORDER BY MP.MPG_NAMA
        ";

        // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }
    
    function getJenisPenilaian($kode_kategori){
        $sql="
        SELECT 
            RJPAP_KODE AS ID,
            REF_KAT_PENIL_AKH_PEG_RKPAP_KD AS KATEGORI,
            RJPAP_NAMA AS NAMA,
            RJPAP_KETERANGAN AS KETERANGAN,
            RJPAP_ISAKTIF AS IS_AKTIF,
            RJPAP_LASTUPDATE AS LASTUPDATE,
            RJPAP_USERUPDATE AS USERUPDATE
        FROM REF_JENIS_PENILAIAN_AKHLAK_PEG WHERE REF_KAT_PENIL_AKH_PEG_RKPAP_KD = '".$kode_kategori."'
        ORDER BY RJPAP_NAMA";
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }

    function getKatPenilaianAkhlak($id=''){
        $this->db->select("RKPAP_KODE AS KATEGORI");
        $this->db->select("RKPAP_NAMA AS KATEGORI_TEXT");
        $this->db->select("RKPAP_ISAKTIF AS IS_AKTIF");
        $this->db->select("RKPAP_LASTUPDATE");
        $this->db->select("RKPAP_USERUPDATE");
        if($id){
            $this->db->where("RKPAP_KODE", $id);
        }

        $query = $this->db->get('REF_KAT_PENILAIAN_AKHLAK_PEG');
        return $query->result_array();
    }

    function getIdPenilaian($bulan, $tahun, $arr_kode_pegawai){
        $bulan_tahun = $bulan.'-'.$tahun;

        $sql="SELECT TPAP_ID 
        FROM TRANS_PENILAIAN_AKHLAK_PEG TPAP 
        WHERE TO_CHAR(TPAP_BULAN_PENILAIAN, 'MM-YYYY') = '".$bulan_tahun."'
        AND MST_PEGAWAI_MPG_KODE_NILAI IN ('" 
        . implode("','", $arr_kode_pegawai) 
        . "')";
        // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $query = $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }

    function deletePenilaians($kategori_kode, $arr_id_trans)
    {
        foreach ($arr_id_trans as $key => $value) {
            $arr_in_id_trans[] = $value['TPAP_ID'];
        }
        $this->db->trans_begin();
        $sql = "DELETE
        FROM DET_TRANS_PENILAIAN_AKHLAK_PEG
        WHERE DTPAP_ID IN (
                SELECT DTPAP_ID
                FROM DET_TRANS_PENILAIAN_AKHLAK_PEG DTPAP
                JOIN REF_JENIS_PENILAIAN_AKHLAK_PEG RJPAP ON RJPAP.RJPAP_KODE = DTPAP.REF_JNS_PENIL_AKH_PEG_RJPAP_KD
                JOIN REF_KAT_PENILAIAN_AKHLAK_PEG RKPAP ON RKPAP.RKPAP_KODE = RJPAP.REF_KAT_PENIL_AKH_PEG_RKPAP_KD
                WHERE DTPAP.TRANS_PENIL_AKHLAK_PEG_TPAP_ID IN ('"
        . implode("','", $arr_in_id_trans)
            . "')
                    AND RKPAP.RKPAP_KODE = '" . $kategori_kode . "'
                )
        ";
        // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $hapus = $this->db->query($sql);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $hapus = FALSE;
        } else {
            $sql = "DELETE FROM TRANS_PENILAIAN_AKHLAK_PEG
                WHERE TPAP_ID IN (
                    SELECT TPAP.TPAP_ID
		FROM TRANS_PENILAIAN_AKHLAK_PEG TPAP
		JOIN DET_TRANS_PENILAIAN_AKHLAK_PEG DTPAP ON TPAP.TPAP_ID = DTPAP.TRANS_PENIL_AKHLAK_PEG_TPAP_ID
		JOIN REF_JENIS_PENILAIAN_AKHLAK_PEG RJPAP ON RJPAP.RJPAP_KODE = DTPAP.REF_JNS_PENIL_AKH_PEG_RJPAP_KD
		JOIN REF_KAT_PENILAIAN_AKHLAK_PEG RKPAP ON RKPAP.RKPAP_KODE = RJPAP.REF_KAT_PENIL_AKH_PEG_RKPAP_KD
		WHERE 
			DTPAP.TRANS_PENIL_AKHLAK_PEG_TPAP_ID IN (
				'"
                . implode("','", $arr_in_id_trans)
                . "')
			AND RKPAP.RKPAP_KODE = '" . $kategori_kode . "'
            )";
            // echo '<pre>';var_dump($sql);echo '</pre>';die();
            $query = $this->db->query($sql);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $hapus = FALSE;
            } else {
                $this->db->trans_commit();
                $hapus = TRUE;
            }
        }

        return $hapus;
    }

    function simpan($bulan, $tahun, $mpg_kode, $penilai, $jenis_penilaian, $status_penilaian){
        $userid = $this->session->userdata('userid');
        $bulan_tahun = $bulan.'-'.$tahun;

        $sql="SELECT TPAP_ID 
        FROM TRANS_PENILAIAN_AKHLAK_PEG TPAP 
        WHERE TO_CHAR(TPAP_BULAN_PENILAIAN, 'MM-YYYY') = '".$bulan_tahun."'
        AND MST_PEGAWAI_MPG_KODE_NILAI = $mpg_kode";
        $query= $this->db->query($sql);
        $result = $query->row_array();
        if($result){
            $id_trans = $result['TPAP_ID'];
        }
        else{
            $id_trans = FALSE;
        }
        
        if(!$id_trans){
            $id_trans = $this->ora_get_guid();
            $this->db->set("TPAP_ID", $id_trans);
            $this->db->set("TPAP_BULAN_PENILAIAN", "TO_DATE('01-".$bulan_tahun."', 'DD-MM-YYYY')", FALSE);
            $this->db->set("MST_PEGAWAI_MPG_KODE_NILAI", $mpg_kode);
            $this->db->set("MST_PEGAWAI_MPG_KODE_PENILAI", $penilai);
            $this->db->set("TPAP_TANGGAL_PENILAIAN", "SYSDATE", FALSE);
            $this->db->set("TPAP_INSERTDATE", "SYSDATE", FALSE);
            $this->db->set("TPAP_USERINSERT", $userid);
            $this->db->set("TPAP_LASTUPDATE", "SYSDATE", FALSE);
            $this->db->set("TPAP_USERUPDATE", $userid);
            $this->db->insert("TRANS_PENILAIAN_AKHLAK_PEG");
        }

        $id_det_trans = $this->ora_get_guid();
        $this->db->set("DTPAP_ID", $id_det_trans);
        $this->db->set("TRANS_PENIL_AKHLAK_PEG_TPAP_ID", $id_trans);
        $this->db->set("REF_JNS_PENIL_AKH_PEG_RJPAP_KD", $jenis_penilaian);
        $this->db->set("DTPAP_TANGGAL_PENILAIAN", "SYSDATE", FALSE);
        $this->db->set("DTPAP_STATUS_PENILAIAN", $status_penilaian);
        $this->db->set("DTPAP_CATATAN", '');
        $this->db->set("DTPAP_INSERTDATE", "SYSDATE", FALSE);
        $this->db->set("DTPAP_USERINSERT", $userid);
        $this->db->set("DTPAP_LASTUPDATE", "SYSDATE", FALSE);
        $this->db->set("DTPAP_USERUPDATE", $userid);
        $this->db->insert("DET_TRANS_PENILAIAN_AKHLAK_PEG");

        return TRUE;
    }

    function simpanVerif($bulan, $tahun, $mpg_kode, $penilai){
        $sql="UPDATE TRANS_PENILAIAN_AKHLAK_PEG
        SET TPAP_LASTUPDATE = SYSDATE
            , TPAP_USERUPDATE = '".$penilai."'
            , TPAP_IS_VERIF = '1'
            , TPAP_TANGGAL_VERIF = SYSDATE
            , TPAP_USER_VERIF = '".$penilai."'
        WHERE MST_PEGAWAI_MPG_KODE_NILAI = '".$mpg_kode."' AND TO_CHAR(TPAP_BULAN_PENILAIAN,'DD-MM-YYYY') = '01-".$bulan."-".$tahun."'
        ";
        $query= $this->db->query($sql);
        return TRUE;
    }
    function unverifPenilaians($arr_id_trans, $penilai){
        $arr_in_id_trans = array();
        foreach ($arr_id_trans as $key => $value) {
            $arr_in_id_trans[] = $value['TPAP_ID'];
        }

        if(!empty($arr_in_id_trans)){
            $sql="UPDATE TRANS_PENILAIAN_AKHLAK_PEG
            SET TPAP_LASTUPDATE = SYSDATE
                , TPAP_USERUPDATE = '".$penilai."'
                , TPAP_IS_VERIF = '0'
                , TPAP_TANGGAL_VERIF = ''
                , TPAP_USER_VERIF = ''
            WHERE TPAP_ID IN ('"
            . implode("','", $arr_in_id_trans)
                . "')
            ";
        }
        $query= $this->db->query($sql);
        return TRUE;
    }
    function getRtl($params){
        $bulan = !empty($params['bulan'])?$params['bulan']:'';
        $tahun = !empty($params['tahun'])?$params['tahun']:'';
        $next_month = date('Y-m-d', strtotime($tahun.'-'.$bulan.'-'.'01 +1 month'));
        $status_rtl_kasatker = !empty($params['status_rtl_kasatker'])?$params['status_rtl_kasatker']:'';
        $status_rtl_sdm = !empty($params['status_rtl_sdm'])?$params['status_rtl_sdm']:'';
        $msu_kode = !empty($params['msu_kode'])?$params['msu_kode']:'';
        $arr_satker = !empty($params['arr_satker'])?$params['arr_satker']:'';
        $separator = !empty($params['separator'])?$params['separator'].' ':'<br /> ';
        $kategori_penilaian = !empty($params['kategori_penilaian'])?$params['kategori_penilaian']:'';
        $is_pj_adlog = !empty($params['is_pj_adlog'])?$params['is_pj_adlog']:FALSE;

        $where_kat_penilaian = '';
        if($kategori_penilaian){
            $where_kat_penilaian = " AND RKPAP.RKPAP_KODE = '".$kategori_penilaian."'";
        }

        $where_mst_unit = '';
        if($msu_kode != ''){
            $where_mst_unit = 
            " SUBSTR(TUPMUS.MST_UNIT_MSU_KODE,1,4) = SUBSTR('".$msu_kode."', 1, 4)
            AND 1 = (
			CASE 
				WHEN LENGTH('".$msu_kode."') = 6
				THEN(CASE WHEN TUPMUS.MST_UNIT_MSU_KODE != '".$msu_kode."' THEN 0 ELSE 1 END)
				ELSE 1
				END
			) AND ";
            
        }
        elseif($arr_satker != ''){
            $implode_arr_satker = implode(',',$arr_satker);
            $where_mst_unit = "TUPMUS.MST_UNIT_MSU_KODE IN (".$implode_arr_satker.") AND ";
        }
        elseif(!empty($is_pj_adlog)){ 
            $where_mst_unit = "F_CEK_HAK_AKSES_UNIT(TUPMUS.MST_UNIT_MSU_KODE,".$this->session->userdata('userid').") = 1 AND ";
        }

        $arr_where = array();
        if($status_rtl_kasatker == 'sudah'){
            $arr_where[]= array(
                'condition'=>"TPAP_RTL.TPAP_RTL_KEPALA IS NOT NULL",
                'operator'=>'AND'
            );
        }
        elseif($status_rtl_kasatker == 'belum'){
            $arr_where[]= array(
                'condition'=>"TPAP_RTL.TPAP_RTL_KEPALA IS NULL",
                'operator'=>'AND'
            );
        }

        elseif($status_rtl_sdm == 'sudah'){
            $arr_where[]= array(
                'condition'=>"TPAP_RTL.TPAP_RTL_SDM IS NOT NULL",
                'operator'=>'AND'
            );
        }
        elseif($status_rtl_sdm == 'belum'){
            $arr_where[]= array(
                'condition'=>"TPAP_RTL.TPAP_RTL_SDM IS NULL",
                'operator'=>'AND'
            );
        }
        

        $where = ''; 
        foreach ($arr_where as $key => $value) {
            if($where == ''){
                $where = " WHERE ".$value['condition']." ";
            }
            else{
                $where .= " ".$value['operator']." ".$value['condition']." ";
            }
        }

        $sql="SELECT AGG_PENILAIAN.*
                ,CASE 
                    WHEN MP_RTL.MPG_GELAR_DEPAN IS NOT NULL
                        THEN MP_RTL.MPG_GELAR_DEPAN
                    ELSE ''
                    END || INITCAP(MP_RTL.MPG_NAMA) || CASE 
                    WHEN MP_RTL.MPG_GELAR_BELAKANG IS NOT NULL
                        THEN ', ' || MP_RTL.MPG_GELAR_BELAKANG
                    ELSE ''
                    END AS NAMA_PEGAWAI
                ,MP_RTL.MPG_NIP AS NIP_PEGAWAI
                ,TPAP_RTL.TPAP_RTL_KEPALA AS RTL_KASATKER
                ,TPAP_RTL.TPAP_RTL_SDM AS RTL_SDM
            FROM (
                SELECT PENILAIAN.MPG_KODE
                    ,BULAN_PENILAIAN
                    ,PENILAIAN.TPAP_ID
                    ,PENILAIAN.MSU_KODE AS SATKER
                    ,PENILAIAN.MSU_NAMA AS SATKER_TEXT
                    ,PENILAIAN.JABATAN
                    ,LISTAGG(PENILAIAN.RJPAP_NAMA || ' (' || CASE 
                            WHEN PENILAIAN.DTPAP_STATUS_PENILAIAN = '1'
                                THEN 'Ya'
                            WHEN PENILAIAN.DTPAP_STATUS_PENILAIAN = '2'
                                THEN 'Tidak'
                            WHEN PENILAIAN.DTPAP_STATUS_PENILAIAN = '3'
                                THEN 'Tidak Dinilai'
                            ELSE '-'
                            END || ')', '".$separator."') WITHIN
                GROUP (
                        ORDER BY PENILAIAN.RJPAP_NAMA
                        ) AS JENIS_DAN_STATUS_PENILAIAN
                FROM (
                    SELECT TPAP.TPAP_ID
                        ,MP.MPG_KODE
                        ,RJPAP.RJPAP_NAMA
                        ,DTPAP.DTPAP_STATUS_PENILAIAN
                        ,TO_CHAR(TPAP.TPAP_BULAN_PENILAIAN, 'MONTH YYYY', 'nls_date_language = INDONESIAN') AS BULAN_PENILAIAN
                        ,TUPMUS.MST_UNIT_MSU_KODE AS MSU_KODE
                        ,TUPMUS.MSU_NAMA
                        ,JF.JABATAN
                    FROM TRANS_PENILAIAN_AKHLAK_PEG TPAP
                    LEFT JOIN DET_TRANS_PENILAIAN_AKHLAK_PEG DTPAP ON DTPAP.TRANS_PENIL_AKHLAK_PEG_TPAP_ID = TPAP.TPAP_ID
                    LEFT JOIN REF_JENIS_PENILAIAN_AKHLAK_PEG RJPAP ON RJPAP.RJPAP_KODE = DTPAP.REF_JNS_PENIL_AKH_PEG_RJPAP_KD
                    LEFT JOIN REF_KAT_PENILAIAN_AKHLAK_PEG RKPAP ON RJPAP.REF_KAT_PENIL_AKH_PEG_RKPAP_KD = RKPAP.RKPAP_KODE
                    JOIN (
                        SELECT TUP.MST_PEGAWAI_MPG_KODE
                            ,TUP.MST_UNIT_MSU_KODE
                            ,MSU.MSU_NAMA
                            ,ROW_NUMBER() OVER (
                                PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI DESC
                                ) RN
                        FROM TRANS_UNIT_PEGAWAI TUP
                        LEFT JOIN MST_UNIT MSU ON TUP.MST_UNIT_MSU_KODE = MSU.MSU_KODE
                        WHERE TUP.TUP_ISAKTIF = '1'
                        AND TUP.TUP_TGL_SKMULAI < TO_DATE('".$next_month."', 'YYYY-MM-DD')
                        AND (TUP.TUP_TGL_SKAKHIR > TO_DATE('".$next_month."', 'YYYY-MM-DD') OR TUP.TUP_TGL_SKAKHIR IS NULL)
                        ) TUPMUS ON TPAP.MST_PEGAWAI_MPG_KODE_NILAI = TUPMUS.MST_PEGAWAI_MPG_KODE
                        AND TUPMUS.RN = 1
                    LEFT JOIN (
                        SELECT MST_PEGAWAI_MPG_KODE
                            ,LISTAGG(RJJF.RJJABF_KODE, ',') WITHIN
                        GROUP (
                        ORDER BY RJJF.RJJABF_NAMA
                        ) AS JABATAN_KODE
                            ,LISTAGG(RJJF.RJJABF_NAMA, ',') WITHIN
                        GROUP (
                                ORDER BY RJJF.RJJABF_NAMA
                                ) AS JABATAN
                        FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
                        LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
                        WHERE RJJF.RJJABF_JENIS_JABATAN = 'JRS'
                            AND TJFP.TJFPEG_ISAKTIF = '1'
                            AND TRUNC((CASE WHEN TJFP.TJFPEG_MASA_JABATAN IS NOT NULL AND TJFP.TJFPEG_MASA_JABATAN != 0 
                            THEN ADD_MONTHS(TJFP.TJFPEG_TGL_SKMULAI, TJFP.TJFPEG_MASA_JABATAN) ELSE SYSDATE END),'MM')  >= TO_DATE('01-".$bulan."-".$tahun."', 'DD-MM-YYYY')
                        GROUP BY TJFP.MST_PEGAWAI_MPG_KODE
                    ) JF ON JF.MST_PEGAWAI_MPG_KODE = TPAP.MST_PEGAWAI_MPG_KODE_NILAI
                    LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPAP.MST_PEGAWAI_MPG_KODE_NILAI
                    WHERE 
                        ".$where_mst_unit." TO_CHAR(TPAP.TPAP_BULAN_PENILAIAN, 'MM-YYYY') = '".$bulan.'-'.$tahun."'
                        AND (
                            CASE 
                                WHEN RKPAP.RKPAP_KODE = '01'
                                    AND DTPAP.DTPAP_STATUS_PENILAIAN = '1'
                                    THEN 'T'
                                WHEN RKPAP.RKPAP_KODE = '02'
                                    AND DTPAP.DTPAP_STATUS_PENILAIAN = '2'
                                    THEN 'T'
                                ELSE 'F'
                                END
                            ) = 'T'
                        $where_kat_penilaian
                    ) PENILAIAN
                GROUP BY PENILAIAN.MPG_KODE
                    ,PENILAIAN.TPAP_ID
                    ,BULAN_PENILAIAN
                    ,PENILAIAN.MSU_KODE
                    ,PENILAIAN.MSU_NAMA
                    ,PENILAIAN.JABATAN
                ) AGG_PENILAIAN
            LEFT JOIN MST_PEGAWAI MP_RTL ON MP_RTL.MPG_KODE = AGG_PENILAIAN.MPG_KODE
            LEFT JOIN TRANS_PENILAIAN_AKHLAK_PEG TPAP_RTL ON TPAP_RTL.TPAP_ID = AGG_PENILAIAN.TPAP_ID
            ".$where."
            ORDER BY NAMA_PEGAWAI
            ";
            // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }

    function getRtlPerPegawaiByKodePegawai($param){

        $arr_where[]= array(
            'condition'=>"MP.MPG_KODE = '".$param['kode_pegawai']."'",
            'operator'=>'AND'
        ); 
        
        $separator = '<br /> ';
        if(isset($param['separator'])){
            $separator = $param['separator'];
        }

        $arr_where = array();
        if(isset($param['status_rtl_kasatker'])){
            if($status_rtl_kasatker == 'sudah'){
                $arr_where[]= array(
                    'condition'=>"TPAP_RTL.TPAP_RTL_KEPALA IS NOT NULL",
                    'operator'=>'AND'
                );
            }
            elseif($status_rtl_kasatker == 'belum'){
                $arr_where[]= array(
                    'condition'=>"TPAP_RTL.TPAP_RTL_KEPALA IS NULL",
                    'operator'=>'AND'
                );
            }
        }

        if(isset($param['status_rtl_sdm'])){
            if($status_rtl_sdm == 'sudah'){
                $arr_where[]= array(
                    'condition'=>"TPAP_RTL.TPAP_RTL_SDM IS NOT NULL",
                    'operator'=>'AND'
                );
            }
            elseif($status_rtl_sdm == 'belum'){
                $arr_where[]= array(
                    'condition'=>"TPAP_RTL.TPAP_RTL_SDM IS NULL",
                    'operator'=>'AND'
                );
            }
        }

        $where = ''; 
        foreach ($arr_where as $key => $value) {
            if($where == ''){
                $where = " WHERE ".$value['condition']." ";
            }
            else{
                $where .= " ".$value['operator']." ".$value['condition']." ";
            }
        }

        $sql="SELECT AGG_PENILAIAN.*
                ,CASE 
                    WHEN MP_RTL.MPG_GELAR_DEPAN IS NOT NULL
                        THEN MP_RTL.MPG_GELAR_DEPAN
                    ELSE ''
                    END || INITCAP(MP_RTL.MPG_NAMA) || CASE 
                    WHEN MP_RTL.MPG_GELAR_BELAKANG IS NOT NULL
                        THEN ', ' || MP_RTL.MPG_GELAR_BELAKANG
                    ELSE ''
                    END AS NAMA_PEGAWAI
                ,MP_RTL.MPG_NIP AS NIP_PEGAWAI
                ,TPAP_RTL.TPAP_RTL_KEPALA AS RTL_KASATKER
                ,TPAP_RTL.TPAP_RTL_SDM AS RTL_SDM
            FROM (
                SELECT PENILAIAN.MPG_KODE
                    ,BULAN_PENILAIAN
                    ,PENILAIAN.TPAP_ID
                    ,LISTAGG(PENILAIAN.RJPAP_NAMA || ' (' || CASE 
                            WHEN PENILAIAN.DTPAP_STATUS_PENILAIAN = '1'
                                THEN 'Ya'
                            WHEN PENILAIAN.DTPAP_STATUS_PENILAIAN = '2'
                                THEN 'Tidak'
                            WHEN PENILAIAN.DTPAP_STATUS_PENILAIAN = '3'
                                THEN 'Tidak Dinilai'
                            ELSE '-'
                            END || ')', '".$separator."') WITHIN
                GROUP (
                        ORDER BY PENILAIAN.RJPAP_NAMA
                        ) AS JENIS_DAN_STATUS_PENILAIAN
                FROM (
                    SELECT TPAP.TPAP_ID
                        ,MP.MPG_KODE
                        ,RJPAP.RJPAP_NAMA
                        ,DTPAP.DTPAP_STATUS_PENILAIAN
                        ,TO_CHAR(TPAP.TPAP_BULAN_PENILAIAN, 'MONTH YYYY', 'nls_date_language = INDONESIAN') AS BULAN_PENILAIAN
                    FROM TRANS_PENILAIAN_AKHLAK_PEG TPAP
                    LEFT JOIN DET_TRANS_PENILAIAN_AKHLAK_PEG DTPAP ON DTPAP.TRANS_PENIL_AKHLAK_PEG_TPAP_ID = TPAP.TPAP_ID
                    LEFT JOIN REF_JENIS_PENILAIAN_AKHLAK_PEG RJPAP ON RJPAP.RJPAP_KODE = DTPAP.REF_JNS_PENIL_AKH_PEG_RJPAP_KD
                    LEFT JOIN REF_KAT_PENILAIAN_AKHLAK_PEG RKPAP ON RJPAP.REF_KAT_PENIL_AKH_PEG_RKPAP_KD = RKPAP.RKPAP_KODE
                    JOIN (
                        SELECT TUP.MST_PEGAWAI_MPG_KODE
                            ,TUP.MST_UNIT_MSU_KODE
                            ,ROW_NUMBER() OVER (
                                PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI DESC
                                ) RN
                        FROM TRANS_UNIT_PEGAWAI TUP
                        LEFT JOIN MST_UNIT MSU ON TUP.MST_UNIT_MSU_KODE = MSU.MSU_KODE
                        WHERE TUP.TUP_ISAKTIF = '1'
                        ) TUPMUS ON TPAP.MST_PEGAWAI_MPG_KODE_NILAI = TUPMUS.MST_PEGAWAI_MPG_KODE
                        AND TUPMUS.RN = 1
                    LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPAP.MST_PEGAWAI_MPG_KODE_NILAI
                    WHERE 
                        MP.MPG_KODE = '".$param['kode_pegawai']."'
                        AND (
                            CASE 
                                WHEN RKPAP.RKPAP_KODE = '01'
                                    AND DTPAP.DTPAP_STATUS_PENILAIAN = '1'
                                    THEN 'T'
                                WHEN RKPAP.RKPAP_KODE = '02'
                                    AND DTPAP.DTPAP_STATUS_PENILAIAN = '2'
                                    THEN 'T'
                                ELSE 'F'
                                END
                            ) = 'T'
                    ) PENILAIAN
                GROUP BY PENILAIAN.MPG_KODE
                    ,PENILAIAN.TPAP_ID
                    ,BULAN_PENILAIAN
                ) AGG_PENILAIAN
            LEFT JOIN MST_PEGAWAI MP_RTL ON MP_RTL.MPG_KODE = AGG_PENILAIAN.MPG_KODE
            LEFT JOIN TRANS_PENILAIAN_AKHLAK_PEG TPAP_RTL ON TPAP_RTL.TPAP_ID = AGG_PENILAIAN.TPAP_ID
            ".$where."
            ORDER BY NAMA_PEGAWAI
            ";
            // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }

    function isNullRtlSdm($tpap_id){
        $this->db->select("TPAP_RTL_SDM");
        $this->db->where("TPAP_ID", $tpap_id);
        $query = $this->db->get('TRANS_PENILAIAN_AKHLAK_PEG');
        $res = $query->row_array();

        $ret = TRUE;
        if($res){
            if($res['TPAP_RTL_SDM'] != ''){
                $ret = FALSE;
            }
        }
        
        return $ret;

    }

    function simpanRtlKasatker($id, $rtl) {
        if(!$id){
            return FALSE;
        }

        $this->db->trans_begin();
        $this->db->set('TPAP_RTL_KEPALA', $rtl);
        $this->db->where('TPAP_ID',$id);
        $this->db->update('TRANS_PENILAIAN_AKHLAK_PEG');
        if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    return FALSE;
        } else {
                    $this->db->trans_commit();
                    return TRUE;
        }
    }

    function simpanRtlSdmPenilaianAkhlakPegawaiById($id, $rtl){
        $userid = $this->session->userdata('userid');
        $this->db->trans_begin();

        $this->db->set('TPAP_RTL_SDM', $rtl);
        $this->db->set('TPAP_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->set('TPAP_USERUPDATE', $userid);
        $this->db->where('TPAP_ID', $id);
        $this->db->update('TRANS_PENILAIAN_AKHLAK_PEG');
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    function simpanRtlSdmPenilaianAkhlakPegawai($param){
        $rtl = $param['rtl'];
        $kode_pegawai = $param['kode_pegawai'];
        $id_penilaian_akhlak_pegawai = $param['id_penilaian_akhlak_pegawai'];

        $this->db->trans_begin();

        $this->db->set('TPAP_RTL_SDM', $rtl);
        $this->db->where('MST_PEGAWAI_MPG_KODE_NILAI', $kode_pegawai);
        $this->db->where('TPAP_ID', $id_penilaian_akhlak_pegawai);
        $this->db->update('TRANS_PENILAIAN_AKHLAK_PEG');
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    function isUserPembinaan($userid){
        //WHERE SET_JNS_DATA_PEGAWAI_SJDPEG_ID = '23' adalah user pembinaan
        $sql="SELECT * 
        FROM SET_USER_DATA_SDM_CONF 
        WHERE SET_JNS_DATA_PEGAWAI_SJDPEG_ID = '23'
        AND SUDSC_MU_ID = $userid
        AND SUDSC_ISAKTIF = '1'
        ";
        // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $query= $this->db->query($sql);
        $result = $query->row_array();
        if($result){
            return TRUE;
        }
        else{
            return FALSE;
        }
    }

    function getJabatanUserPenilaianAkhlak(){
        $sql="SELECT MSG_VALUE
        FROM MST_SETTING_GENERAL
        WHERE MSG_NAMA = 'jabatan_user_penilaian_akhlak'";
        $query= $this->db->query($sql);
        $result = $query->row_array();
        if(!empty($result['MSG_VALUE'])){
            return $result['MSG_VALUE'];
        }
        ELSE{
            return FALSE;
        }
    }
    
    function getArrUnitByKaru($mpg_kode){
        $this->db->select("MST_UNIT_MSU_KODE");
        $this->db->where("MST_PEGAWAI_MPG_KODE", $mpg_kode);
        $this->db->where("MSR_ISAKTIF",1);
        $this->db->group_by("MST_UNIT_MSU_KODE");
        $query = $this->db->get('MST_RUANG');
        return $query->result_array();
    }
    
}