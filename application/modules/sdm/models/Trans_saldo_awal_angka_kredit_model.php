<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_saldo_awal_angka_kredit_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}

    function get($params = array()){
        $where = '';
        if(!empty($params['id'])){
            $where = " WHERE TRAKP.TRAKP_ID = '".$params['id']."'";
        }
        else{
            // $where = " WHERE TRAKP.TRAKP_TGL_SK >= TO_DATE('".$params['filter_bulan_awal']."', 'MM-YYYY') AND TRAKP.TRAKP_TGL_SK <= LAST_DAY(TO_DATE('".$params['filter_bulan_akhir']."', 'MM-YYYY'))";

            // if(!empty($params['filter_satker']) && $params['filter_satker'] != '00'){
            //     $where .= " AND TRAKP.MST_UNIT_MSU_KODE_HITUNG = '".$params['filter_satker']."'";
            // }

            if(!empty($params['filter_satker']) && $params['filter_satker'] != '00'){
                if($where != ''){
                    $where .= " AND TRAKP.MST_UNIT_MSU_KODE_HITUNG = '".$params['filter_satker']."'";
                }
                else{
                    $where .= " WHERE TRAKP.MST_UNIT_MSU_KODE_HITUNG = '".$params['filter_satker']."'";
                }
            }
        }

        $sql ="SELECT TRAKP.TRAKP_ID AS ID
        ,TRAKP.MST_PEGAWAI_MPG_KODE
        ,TRAKP.REF_JN_JB_FNG_RJJABF_KODE
        ,TRAKP.REF_GOLONGAN_PEGAWAI_RGPG_KODE
        ,TRAKP.MST_UNIT_MSU_KODE_HITUNG
        ,TRAKP.TRAKP_TAHUN_HITUNG
        ,TRAKP.TRAKP_BULAN_AWAL
        ,TRAKP.TRAKP_BULAN_AKHIR
        ,TRAKP.TRAKP_NILAI_ANGKA_KREDIT_LAMA AS ANGKA_KREDIT_LAMA
        ,TRAKP.TRAKP_NILAI_ANGKA_KREDIT_BARU AS ANGKA_KREDIT_BARU
        ,TRAKP.TRAKP_TOTAL_ANGKA_KREDIT AS ANGKA_KREDIT_TOTAL
        ,TRAKP.TRAKP_STATUS_VERIF
        ,TRAKP.TRAKP_TGL_VERIF AS TGL_VERIF
        ,TO_CHAR(TRAKP.TRAKP_TGL_VERIF, 'DD-MM-YYYY') AS TGL_VERIF_TEXT
        ,TRAKP.TRAKP_USER_VERIF
        ,TRAKP.TRAKP_TGL_SK
        ,TRAKP.MST_PEGAWAI_MPG_KODE_SK
        ,TRAKP.TRAKP_FILE_SK
        ,TRAKP.TRAKP_INSERTDATE AS INSERTDATE
        ,TO_CHAR(TRAKP.TRAKP_INSERTDATE, 'DD-MM-YYYY') AS INSERTDATE_TEXT
        ,TRAKP.TRAKP_USERINSERT
        ,TRAKP.TRAKP_LASTUPDATE AS LASTUPDATE
        ,TO_CHAR(TRAKP.TRAKP_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE_TEXT
        ,TRAKP.TRAKP_USERUPDATE
        ,CASE 
                        WHEN MP.MPG_GELAR_DEPAN IS NOT NULL
                            THEN MP.MPG_GELAR_DEPAN
                        ELSE ''
                        END || INITCAP(MP.MPG_NAMA) || CASE 
                        WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL
                            THEN ', ' || MP.MPG_GELAR_BELAKANG
                        ELSE ''
                        END AS NAMA_PEGAWAI  
        ,CASE 
                        WHEN MP_SK.MPG_GELAR_DEPAN IS NOT NULL
                            THEN MP_SK.MPG_GELAR_DEPAN
                        ELSE ''
                        END || INITCAP(MP_SK.MPG_NAMA) || CASE 
                        WHEN MP_SK.MPG_GELAR_BELAKANG IS NOT NULL
                            THEN ', ' || MP_SK.MPG_GELAR_BELAKANG
                        ELSE ''
                        END AS PEMBUAT_SK     
        ,MSU_HITUNG.MSU_NAMA AS NAMA_UNIT_HITUNG
        ,RJJABF.RJJABF_NAMA AS NAMA_JABATAN
        ,RG.RGPG_NAMA AS NAMA_GOLONGAN
        ,TO_CHAR(TRAKP.TRAKP_TAHUN_HITUNG, 'YYYY') AS TAHUN_HITUNG
        ,TO_CHAR(TRAKP.TRAKP_BULAN_AWAL, 'MONTH YYYY', 'nls_date_language = INDONESIAN') AS BULAN_AWAL
        ,TO_CHAR(TRAKP.TRAKP_BULAN_AKHIR, 'MONTH YYYY', 'nls_date_language = INDONESIAN') AS BULAN_AKHIR
        ,TO_CHAR(TRAKP.TRAKP_BULAN_AWAL, 'MM') AS BULAN_AWAL_MM
        ,TO_CHAR(TRAKP.TRAKP_BULAN_AKHIR, 'MM') AS BULAN_AKHIR_MM   
        ,TO_CHAR(TRAKP.TRAKP_BULAN_AWAL, 'MM-YYYY') AS BULAN_AWAL_MM_YYYY
        ,TO_CHAR(TRAKP.TRAKP_BULAN_AKHIR, 'MM-YYYY') AS BULAN_AKHIR_MM_YYYY   
        ,TO_CHAR(TRAKP.TRAKP_TGL_SK, 'DD-MM-YYYY') AS TGL_SK      
        FROM TRANS_RESUME_ANGKA_KREDIT_PEG TRAKP
        LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TRAKP.MST_PEGAWAI_MPG_KODE
        LEFT JOIN MST_PEGAWAI MP_SK ON MP_SK.MPG_KODE = TRAKP.MST_PEGAWAI_MPG_KODE_SK
        LEFT JOIN MST_UNIT MSU_HITUNG ON MSU_HITUNG.MSU_KODE = TRAKP.MST_UNIT_MSU_KODE_HITUNG
        LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = TRAKP.REF_JN_JB_FNG_RJJABF_KODE
        LEFT JOIN REF_GOLONGAN_PEGAWAI RG ON RG.RGPG_KODE = TRAKP.REF_GOLONGAN_PEGAWAI_RGPG_KODE
        $where
        ORDER BY INITCAP(MP.MPG_NAMA)
        ";
        // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $query= $this->db->query($sql);

        if(!empty($params['id'])){
            $result = $query->row_array();
        }else{
            $result = $query->result_array();
        }
        

		return $result;
    }

    function getDet($params){
        $where = " WHERE TDAKP.TR_RES_ANGKA_KRED_PEG_TRAKP_ID = '".$params['id_saldo_awal_angka_kredit']."'";
        $sql="SELECT 
            TDAKP.TDAKP_ID AS ID
            ,TDAKP.REF_JNS_HIT_ANG_KRED_RJHAK_KD AS JENIS_HITUNG_ANGKA_KREDIT
            ,RJHAK.RJHAK_NAMA AS JENIS_HITUNG_ANGKA_KREDIT_TEXT
            ,TDAKP.TDAKP_NILAI_ANGKA_KREDIT_LAMA AS ANGKA_KREDIT_LAMA
            ,TDAKP.TDAKP_NILAI_ANGKA_KREDIT_BARU AS ANGKA_KREDIT_BARU
            ,TDAKP.TDAKP_TOTAL_ANGKA_KREDIT AS ANGKA_KREDIT_TOTAL
            ,TDAKP.TDAKP_KETERANGAN AS KET_DET_ANGKA_KREDIT
            ,TDAKP.TDAKP_INSERTDATE
            ,TDAKP.TDAKP_USERINSERT
            ,TDAKP.TDAKP_LASTUPDATE
            ,TDAKP_USERUPDATE
        FROM TRANS_DET_ANGKA_KREDIT_PEG TDAKP
        LEFT JOIN REF_JENIS_HITUNG_ANGKA_KREDIT RJHAK ON RJHAK.RJHAK_KODE = TDAKP.REF_JNS_HIT_ANG_KRED_RJHAK_KD
        $where";
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }

    function loadNamaPegawai($filter = array()){
        $this->db->select("MP.MPG_KODE AS \"id\"");
		$this->db->select('MP.MPG_NAMA');
		$this->db->select("TRIM(MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG||' '||'('||MP.MPG_NIP||')') AS \"text\"");
		$this->db->join("TRANS_KETENAGAKERJAAN TK", "TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.TKTK_ISAKTIF = '1'", 'left');
		$this->db->join("REF_JENIS_KETENAGAKERJAAN RJK", "RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE", 'left');

		if (!empty($filter['unitKode']))
			$this->db->join("TRANS_UNIT_PEGAWAI TUP", "TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE", 'left');

		$this->db->where('MP.MPG_ISAKTIF', '1', true);
		if (!empty($filter['type'])) {
			if ($filter['type'] == 'dokter') {
				$this->db->where('MP.MPG_TIPE_PEGAWAI', '1', true);
				$this->db->where('RJK.RJKTK_TIPE', '1', true);
			}
		} 
        if(!empty($filter['isPnsP3k'])){
            $this->db->where("MP.REF_STATUS_PEG_RSPG_KODE IN (3,29)");
        }
		if (!empty($filter['kelompokKetenagaKerjaan'])) {
			$this->db->where('RJK.RJKTK_KEL_KETENAGAKERJAAN', $filter['kelompokKetenagaKerjaan']);
		}
		if (!empty($filter['unitKode'])) {
			$unitKodeFilter = "";
			$unitKode = $filter['unitKode'];
			$unitKodes = explode( ',', $unitKode );

			foreach ($unitKodes as $key => $row) {
				$unitKodeFilter = "TUP.MST_UNIT_MSU_KODE LIKE '$row%' OR";
			}
			$unitKodeFilter = substr($unitKodeFilter, 0 , strlen($unitKodeFilter)-2);
			$unitKodeFilter = "($unitKodeFilter)";

			$this->db->where($unitKodeFilter); 
			$this->db->where("(TUP.TUP_TGL_SKAKHIR >= SYSDATE OR TUP.TUP_TGL_SKAKHIR IS NULL)"); 
		}

		if (!empty($filter['search'])) {
			$this->db->where("MP.MPG_NAMA LIKE '%" . strtoupper($filter['search']) . "%'", null, false);
		}
		$this->db->order_by('MP.MPG_NAMA', 'ASC');
		$query = $this->db->get('MST_PEGAWAI MP');
        $result = $query->result_array();
        return $result;
    }
    
    function simpan($data_simpan, $simpan_resume_dan_det = TRUE){
        $userid = $data_simpan['userid'];

        $this->db->set('MST_PEGAWAI_MPG_KODE', $data_simpan['pegawai']);
        $this->db->set('REF_JN_JB_FNG_RJJABF_KODE', $data_simpan['jabatan_pegawai']);
        $this->db->set('REF_GOLONGAN_PEGAWAI_RGPG_KODE', $data_simpan['golongan_pegawai']);
        $this->db->set('MST_UNIT_MSU_KODE_HITUNG', $data_simpan['unit_hitung']);
        $this->db->set('TRAKP_TAHUN_HITUNG', "TO_DATE('".$data_simpan['tahun']."', 'YYYY')", FALSE);
        $this->db->set('TRAKP_BULAN_AWAL', "TO_DATE('".$data_simpan['bulan_awal']."', 'MM-YYYY')", FALSE);
        $this->db->set('TRAKP_BULAN_AKHIR', "TO_DATE('".$data_simpan['bulan_akhir']."', 'MM-YYYY')", FALSE);
        $this->db->set('TRAKP_NILAI_ANGKA_KREDIT_LAMA', $data_simpan['nilai_angka_kredit_lama']);
        $this->db->set('TRAKP_NILAI_ANGKA_KREDIT_BARU', $data_simpan['nilai_angka_kredit_baru']);
        $this->db->set('TRAKP_TOTAL_ANGKA_KREDIT', $data_simpan['nilai_angka_kredit_total']);
        $this->db->set('TRAKP_STATUS_VERIF', 1);
        // $this->db->set('TRAKP_TGL_VERIF', $data_simpan['']);
        // $this->db->set('TRAKP_USER_VERIF', $data_simpan['']);
        $this->db->set('TRAKP_TGL_SK', "TO_DATE('".$data_simpan['tgl_sk']."', 'DD-MM-YYYY')", FALSE);
        $this->db->set('MST_PEGAWAI_MPG_KODE_SK', $data_simpan['pegawai_sk']);
        if(!empty($data_simpan['file_name'])){
            $this->db->set('TRAKP_FILE_SK', $data_simpan['file_name']);
        }
        
        $this->db->set('TRAKP_LASTUPDATE', "SYSDATE", FALSE);
        $this->db->set('TRAKP_USERUPDATE', $userid);

        $this->db->trans_begin();
        if(!empty($data_simpan['id_saldo_awal_angka_kredit'])){
            $id_saldo_awal_angka_kredit = $data_simpan['id_saldo_awal_angka_kredit'];
            $this->db->where('TRAKP_ID', $id_saldo_awal_angka_kredit);
            $this->db->update('TRANS_RESUME_ANGKA_KREDIT_PEG');
        }
        else{
            $this->db->set('TRAKP_INSERTDATE', "SYSDATE", FALSE);
            $this->db->set('TRAKP_USERINSERT', $userid);
            $id_saldo_awal_angka_kredit = $this->ora_get_guid();
            $this->db->set('TRAKP_ID', $id_saldo_awal_angka_kredit);
            $this->db->insert('TRANS_RESUME_ANGKA_KREDIT_PEG');
        }
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            if($simpan_resume_dan_det){
                $simpan_arr_det = $this->simpanDetSaldoAwalAngkaKreditBatch($data_simpan['detail'], $id_saldo_awal_angka_kredit);

                return $simpan_arr_det;
            }
            else{
                return $id_saldo_awal_angka_kredit;
            }
        }
    }

    function simpanDetSaldoAwalAngkaKredit($arr_data_simpan){
        $userid = $arr_data_simpan['userid'];
        $nextValSc = $this->ora_get_guid();

        $total_angka_kredit = (float)$arr_data_simpan['input_det_lama'] + (float)$arr_data_simpan['input_det_baru'];

        $this->db->trans_begin();

        $this->db->set('TDAKP_ID', $nextValSc);
        $this->db->set('REF_JNS_HIT_ANG_KRED_RJHAK_KD', $arr_data_simpan['jenis_angka_kredit']);
        $this->db->set('TDAKP_NILAI_ANGKA_KREDIT_LAMA', $arr_data_simpan['input_det_lama']);
        $this->db->set('TDAKP_NILAI_ANGKA_KREDIT_BARU', $arr_data_simpan['input_det_baru']);
        $this->db->set('TDAKP_TOTAL_ANGKA_KREDIT', $total_angka_kredit);
        $this->db->set('TDAKP_KETERANGAN', $arr_data_simpan['input_det_keterangan']);
        $this->db->set('TDAKP_INSERTDATE', 'SYSDATE', FALSE);
        $this->db->set('TDAKP_USERINSERT', $userid);
        $this->db->set('TDAKP_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->set('TDAKP_USERUPDATE', $userid);
        $this->db->set('TR_RES_ANGKA_KRED_PEG_TRAKP_ID', $arr_data_simpan['id_saldo_awal_angka_kredit']);

        $this->db->insert('TRANS_DET_ANGKA_KREDIT_PEG');

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    function simpanDetSaldoAwalAngkaKreditBatch($arr_detail, $id_saldo_awal_angka_kredit){
        $userid = $this->session->userdata('userid');

        $this->db->where('TR_RES_ANGKA_KRED_PEG_TRAKP_ID', $id_saldo_awal_angka_kredit);
        $this->db->delete('TRANS_DET_ANGKA_KREDIT_PEG');

        foreach ($arr_detail as $key => $value) {
            
            $nextValSc = $this->ora_get_guid();

            $total_angka_kredit = (float)$value['input_det_lama'] + (float)$value['input_det_baru'];

            $this->db->trans_begin();

            $this->db->set('TDAKP_ID', $nextValSc);
            $this->db->set('REF_JNS_HIT_ANG_KRED_RJHAK_KD', $value['jenis_angka_kredit']);
            $this->db->set('TDAKP_NILAI_ANGKA_KREDIT_LAMA', $value['input_det_lama']);
            $this->db->set('TDAKP_NILAI_ANGKA_KREDIT_BARU', $value['input_det_baru']);
            $this->db->set('TDAKP_TOTAL_ANGKA_KREDIT', $total_angka_kredit);
            $this->db->set('TDAKP_KETERANGAN', $value['input_det_keterangan']);
            $this->db->set('TDAKP_INSERTDATE', 'SYSDATE', FALSE);
            $this->db->set('TDAKP_USERINSERT', $userid);
            $this->db->set('TDAKP_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('TDAKP_USERUPDATE', $userid);
            $this->db->set('TR_RES_ANGKA_KRED_PEG_TRAKP_ID', $id_saldo_awal_angka_kredit);

            $this->db->insert('TRANS_DET_ANGKA_KREDIT_PEG');

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
            }
        }

        return TRUE;
    }

    function getFileSk($id){
        $this->db->select("TRAKP_FILE_SK");
        $this->db->where("TRAKP_ID", $id);
        $query = $this->db->get('TRANS_RESUME_ANGKA_KREDIT_PEG');

        $result = $query->row_array();
        if($result){
            return $result['TRAKP_FILE_SK'];
        }
        else{
            return FALSE;
        }
    }

    function getOptJenisAngkaKredit(){
        $this->db->select("RJHAK_KODE AS ID");
        $this->db->select("RJHAK_NAMA AS TEXT");
        $this->db->where("RJHAK_ISAKTIF", 1);
        $this->db->order_by("RJHAK_NO_URUT_TAMPIL");
        $query = $this->db->get('REF_JENIS_HITUNG_ANGKA_KREDIT');
        return $query->result_array();
    }

    function getDataPegawai($kode_pegawai){
        $sql="SELECT SUBTJFP.JABATAN AS JABATAN
                ,SUBTJFP.JABATAN_TEXT AS JABATAN_TEXT
                ,SUBTGP.KODE_GOLONGAN AS GOLONGAN
                ,SUBTGP.NAMA_GOLONGAN AS GOLONGAN_TEXT
                ,SUBTUP.MST_UNIT_MSU_KODE AS UNIT
                ,SUBTUP.LOKASI AS UNIT_TEXT
            FROM MST_PEGAWAI MP
            LEFT JOIN (
                SELECT TJFP.MST_PEGAWAI_MPG_KODE
                    ,RJJABF.RJJABF_KODE AS JABATAN
                    ,RJJABF.RJJABF_NAMA AS JABATAN_TEXT
                    ,RJJABF.RJJABF_JENIS_JABATAN AS JENIS_JABATAN
                    ,TJFP.TJFPEG_TGL_SKMULAI
                    ,TJFP.TJFPEG_MASA_JABATAN
                FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
                LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
                WHERE TJFP.TJFPEG_ISAKTIF = '1'
                    --AND (ADD_MONTHS(TJFP.TJFPEG_TGL_SKMULAI, NVL(TJFP.TJFPEG_MASA_JABATAN, 0)) >= SYSDATE OR (TJFP.TJFPEG_TGL_SKMULAI >= SYSDATE AND TJFP.TJFPEG_MASA_JABATAN IS NULL))
                    AND RJJABF.RJJABF_JENIS_JABATAN = 'JFU'
                    AND TJFP.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
                ) SUBTJFP ON SUBTJFP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
            LEFT JOIN (
                SELECT *
                FROM (
                    SELECT TGP.MST_PEGAWAI_MPG_KODE
                        ,RGP.RGPG_KODE AS KODE_GOLONGAN
                        ,REGEXP_SUBSTR(RGP.RGPG_NAMA, '[^-]+', 1, 1) AS NAMA_GOLONGAN
                        ,TO_CHAR(TGP.TGP_TGL_SKMULAI, 'DD-MM-YYYY') AS TGL_TMT
                        ,ROW_NUMBER() OVER (
                            PARTITION BY TGP.MST_PEGAWAI_MPG_KODE ORDER BY TGP.TGP_TGL_SKMULAI DESC
                            ) RN_TGP
                    FROM TRANS_GOLONGAN_PEGAWAI TGP
                    LEFT JOIN REF_GOLONGAN_PEGAWAI RGP ON RGP.RGPG_KODE = TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE
                    --WHERE ADD_MONTHS(TGP_TGL_SKMULAI, NVL(TGP_MASA_JABATAN, 0)) >= SYSDATE
                    WHERE TGP_ISAKTIF = '1'
                        AND TGP.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
                    )
                WHERE RN_TGP = '1'
                ) SUBTGP ON SUBTGP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
            LEFT JOIN (
                SELECT TUP.MST_PEGAWAI_MPG_KODE
                    ,CASE 
                        WHEN MU.MSU_JENIS_UNIT = '4'
                            OR MU.MSU_JENIS_UNIT = '5'
                            THEN MU2.MSU_NAMA
                        ELSE MU.MSU_NAMA
                        END AS SATKER
                    ,MU.MSU_NAMA AS LOKASI
                    ,TUP.MST_UNIT_MSU_KODE
                FROM TRANS_UNIT_PEGAWAI TUP
                LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
                LEFT JOIN MST_UNIT MU2 ON MU2.MSU_KODE = MU.MSU_PARENT
                WHERE (
                        TUP.TUP_TGL_SKAKHIR >= SYSDATE
                        OR TUP.TUP_TGL_SKAKHIR IS NULL
                        )
                    AND TUP.TUP_ISAKTIF = '1'
                    AND TUP.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
                ) SUBTUP ON SUBTUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
            WHERE MP.MPG_KODE = '".$kode_pegawai."'";
        // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $query= $this->db->query($sql);
        $result = $query->row_array();
        return $result;
    }

    function getKodePegawaiByNip($nip){
        $this->db->select("MPG_KODE");
        $this->db->where("MPG_NIP", $nip);
        $query = $this->db->get('MST_PEGAWAI');
        $result = $query->row_array();
        if($result){
            return $result['MPG_KODE'];
        }
        else{
            return FALSE;
        }
    }

    function hapusPenilaianDanDetailPenilaian($id_saldo_awal_angka_kredit){
        $this->db->trans_begin();
        $this->db->where('TR_RES_ANGKA_KRED_PEG_TRAKP_ID', $id_saldo_awal_angka_kredit);
        $this->db->delete('TRANS_DET_ANGKA_KREDIT_PEG');
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            
            $this->db->where('TRAKP_ID', $id_saldo_awal_angka_kredit);
            $this->db->delete('TRANS_RESUME_ANGKA_KREDIT_PEG');
        }
    }

    function insert_excel($arr){
        $userid = $this->session->userdata('userid');

        $this->db->select("MB_KODE");
        $this->db->where("MB_KODE", trim($arr['MST_BARANG_MB_KODE']));
        $query = $this->db->get('MST_BARANG');
        $result =  $query->result_array();

        $this->db->trans_begin();

        $nextValSc = $this->ora_get_sequence('SC_MST_LINEN');

        $this->db->set('MLI_KODE', $nextValSc);
        $this->db->set('MLI_NAMA', $arr['NAMA_BARANG']);
        $this->db->set('REF_GRUP_LINEN_RGL_KODE', trim($arr['REF_GRUP_LINEN_RGL_KODE']));
        if(!empty($result)){
            $this->db->set('MST_BARANG_MB_KODE', trim($arr['MST_BARANG_MB_KODE']));   
        }
        $this->db->set('RGL_ISAKTIF', '1');
        $this->db->set('MLI_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->set('MLI_USERUPDATE', '748');
        $this->db->set('MLI_BARCODE', '');

        $this->db->insert('MST_LINEN');
        if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    return FALSE;
        } else {
                    $this->db->trans_commit();
                    return TRUE;
        }
    }
}