<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_pegawai_mengisi_kontrak_kinerja_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}

    function get($param){
        // echo '<pre>';var_dump($param);echo '</pre>';die();
        $arr_where = array();

        $arr_where[] = array(
            'condition'=>"TUFP.REF_JNS_FILE_UPL_PEG_RJFUP_KOD = '30'",
            'operator'=>'AND'
        );

        if(!empty($param['filter_nama'])){
            $arr_where[] = array(
                'condition'=>"UPPER(CASE 
                        WHEN MPG.MPG_GELAR_DEPAN IS NOT NULL
                            THEN MPG.MPG_GELAR_DEPAN
                        ELSE ''
                        END || INITCAP(MPG.MPG_NAMA) || CASE 
                        WHEN MPG.MPG_GELAR_BELAKANG IS NOT NULL
                            THEN ', ' || MPG.MPG_GELAR_BELAKANG
                        ELSE ''
                        END) LIKE UPPER('%".$param['filter_nama']."%')",
                'operator'=>'AND'
            );
        }

        if(!empty($param['filter_satker'])){
            $arr_where[] = array(
                'condition'=>"TUP.MSU_KODE IN (".$param['filter_satker'].")",
                'operator'=>'AND'
            );
        }

        if(!empty($param['filter_nip'])){
            $arr_where[] = array(
                'condition'=>"MPG.MPG_NIP LIKE '%".$param['filter_nip']."%'",
                'operator'=>'AND'
            );
        }

        if(!empty($param['filter_tahun'])){
            $arr_where[] = array(
                'condition'=>"TO_CHAR(TUFP.TUFP_TGL_UPLOAD, 'YYYY') = '".$param['filter_tahun']."'",
                'operator'=>'AND'
            );
        }

        $where = '';
        foreach ($arr_where as $key => $value) {
            if($where == ''){
                $where = " WHERE ".$value['condition'];
            }
            else{
                $where .= " ".$value['operator']." ".$value['condition'];
            }
        }

        //PAGING
        $paging = '';
        if(isset($param['start'])){
            if((!empty($param['start']) || $param['start'] === '0') && !empty($param['length'])){
                // echo '<pre>';var_dump($param);echo '</pre>';die();
                $paging = "offset ".$param['start']." rows fetch next ".$param['length']." rows only";
            }
        }

        $sql="SELECT DATA_FILE.NAMA_LENGKAP, 
                DATA_FILE.NAMA,
                DATA_FILE.NIP, 
                DATA_FILE.SATKER, 
                DATA_FILE.SATKER_TEXT,
                LISTAGG(DATA_FILE.ID, ';') WITHIN GROUP (ORDER BY DATA_FILE.ID) AS IDS_FILE
                FROM(
                SELECT TUFP.TUFP_ID AS ID
                    --,TUFP.REF_JNS_FILE_UPL_PEG_RJFUP_KOD AS JENIS_FILE
                    --,RJFUP.RJFUP_NAMA AS JENIS_FILE_TEXT
                    --,TUFP.TUFP_LOKASI_FILE AS LOKASI_FILE
                    --,TUFP.TUFP_NAMA_FILE AS NAMA_FILE
                    --,TO_CHAR(TUFP.TUFP_TGL_UPLOAD, 'DD-MM-YYYY') AS TGL_UPLOAD
                    ,TUFP.TUFP_IS_VERIF_SDM AS IS_VERIF_SDM
                    ,TUFP.TUFP_KETERANGAN AS KETERANGAN
                    ,CASE 
                        WHEN MPG.MPG_GELAR_DEPAN IS NOT NULL
                            THEN MPG.MPG_GELAR_DEPAN
                        ELSE ''
                        END || INITCAP(MPG.MPG_NAMA) || CASE 
                        WHEN MPG.MPG_GELAR_BELAKANG IS NOT NULL
                            THEN ', ' || MPG.MPG_GELAR_BELAKANG
                        ELSE ''
                        END AS NAMA_LENGKAP
                    ,MPG.MPG_NAMA AS NAMA
                    ,MPG.MPG_NIP AS NIP
                    ,TUP.MSU_KODE AS SATKER
                    ,MU.MSU_NAMA AS SATKER_TEXT
                FROM TRANS_UPLOAD_FILE_PEGAWAI TUFP
                LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TUFP.MST_PEGAWAI_MPG_KODE
                LEFT JOIN REF_JENIS_FILE_UPLOAD_PEG RJFUP ON RJFUP.RJFUP_KODE = TUFP.REF_JNS_FILE_UPL_PEG_RJFUP_KOD
                LEFT JOIN (
                    SELECT SUB_TUP.MST_PEGAWAI_MPG_KODE MPG_KODE
                        ,SUB_TUP.MST_UNIT_MSU_KODE MSU_KODE
                        ,row_number() OVER (
                            PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC
                            ) RN
                    FROM TRANS_UNIT_PEGAWAI SUB_TUP
                    WHERE SUB_TUP.TUP_ISAKTIF = '1'
                        AND SUB_TUP.TUP_TGL_SKMULAI < SYSDATE
                        AND (
                            SUB_TUP.TUP_TGL_SKAKHIR > SYSDATE
                            OR SUB_TUP.TUP_TGL_SKAKHIR IS NULL
                            )
                    ) TUP ON TUP.MPG_KODE = MPG.MPG_KODE
                    AND TUP.RN = 1
                LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MSU_KODE ".$where." 
                ) DATA_FILE
                GROUP BY 
                DATA_FILE.NAMA_LENGKAP, 
                DATA_FILE.NAMA,
                DATA_FILE.NIP, 
                DATA_FILE.SATKER, 
                DATA_FILE.SATKER_TEXT
                ORDER BY DATA_FILE.NAMA ".$paging;
        // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }
}