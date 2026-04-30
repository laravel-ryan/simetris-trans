<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_penetapan_angka_kredit_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}

    function get($param){

		$arr_where = array();
		if(!empty($param['id'])){
			$arr_where[] = array(
				'condition'=>"TRAKP.TRAKP_ID = '".$param['id']."'",
				'operator'=>'AND'
			);
		}
		if(!empty($param['id_pegawai'])){
			$arr_where[] = array(
				'condition'=>"MP.MPG_KODE = '".$param['id_pegawai']."'",
				'operator'=>'AND'
			);
		}
		if(!empty($param['filter_satker']) && $param['filter_satker']!='00'){
			$arr_where[] = array(
				'condition'=>"SUBSTR(TRAKP.MST_UNIT_MSU_KODE_HITUNG, 0,4) = '".substr($param['filter_satker'],0,4)."'",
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

		$sql = "SELECT A.*,
		CASE WHEN ROWNUM = '1' THEN 1 ELSE 0 END AS IS_BISA_UBAH 
		FROM(
		SELECT TRAKP.TRAKP_ID
                ,TRAKP.MST_PEGAWAI_MPG_KODE
				,TRIM(MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG) AS NAMA_LENGKAP_PEGAWAI
                ,TRAKP.REF_JN_JB_FNG_RJJABF_KODE AS JABATAN_FUNGSIONAL
                ,TRAKP.REF_GOLONGAN_PEGAWAI_RGPG_KODE AS GOLONGAN
                ,TRAKP.MST_UNIT_MSU_KODE_HITUNG
                ,TRAKP.TRAKP_TAHUN_HITUNG
                ,TRAKP.TRAKP_BULAN_AWAL
                ,TRAKP.TRAKP_BULAN_AKHIR
                ,TRAKP.TRAKP_NILAI_ANGKA_KREDIT_LAMA AS NILAI_LAMA
                ,TRAKP.TRAKP_NILAI_ANGKA_KREDIT_BARU AS NILAI_BARU
                ,TRAKP.TRAKP_TOTAL_ANGKA_KREDIT AS NILAI_TOTAL
                ,TRAKP.TRAKP_STATUS_VERIF
                ,TRAKP.TRAKP_TGL_VERIF
                ,TRAKP.TRAKP_USER_VERIF
                ,TRAKP.TRAKP_TGL_SK
				,TO_CHAR(TRAKP.TRAKP_TGL_SK, 'DD-MM-YYYY') AS TGL_SK_DD_MM_YYYY
                ,TRAKP.MST_PEGAWAI_MPG_KODE_SK
				,TRIM(MP_SK.MPG_GELAR_DEPAN || ' ' || MP_SK.MPG_NAMA || ' ' || MP_SK.MPG_GELAR_BELAKANG) AS NAMA_LENGKAP_PEGAWAI_SK
                ,TRAKP.TRAKP_FILE_SK
                ,TRAKP.TRAKP_INSERTDATE
                ,TRAKP.TRAKP_USERINSERT
                ,TRAKP.TRAKP_LASTUPDATE
                ,TRAKP.TRAKP_USERUPDATE
                ,MSU_HITUNG.MSU_NAMA AS NAMA_UNIT_HITUNG
                ,RJJABF.RJJABF_NAMA AS JABATAN_FUNGSIONAL_TEXT
                ,REGEXP_SUBSTR(RG.RGPG_NAMA, '[^-]+', 1, 1) AS GOLONGAN_TEXT
                ,TO_CHAR(TRAKP.TRAKP_TAHUN_HITUNG, 'YYYY') AS TAHUN_HITUNG
                ,TO_CHAR(TRAKP.TRAKP_BULAN_AWAL, 'MM-YYYY') AS BULAN_AWAL_MM_YYYY
                ,TO_CHAR(TRAKP.TRAKP_BULAN_AKHIR, 'MM-YYYY') AS BULAN_AKHIR_MM_YYYY
                ,TO_CHAR(TRAKP.TRAKP_BULAN_AWAL, 'MONTH YYYY', 'nls_date_language = INDONESIAN') AS BULAN_AWAL_MONTH_YYYY
                ,TO_CHAR(TRAKP.TRAKP_BULAN_AKHIR, 'MONTH YYYY', 'nls_date_language = INDONESIAN') AS BULAN_AKHIR_MONTH_YYYY
            FROM TRANS_RESUME_ANGKA_KREDIT_PEG TRAKP
            LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TRAKP.MST_PEGAWAI_MPG_KODE
			LEFT JOIN MST_PEGAWAI MP_SK ON MP_SK.MPG_KODE = TRAKP.MST_PEGAWAI_MPG_KODE_SK
            LEFT JOIN MST_UNIT MSU_HITUNG ON MSU_HITUNG.MSU_KODE = TRAKP.MST_UNIT_MSU_KODE_HITUNG
            LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = TRAKP.REF_JN_JB_FNG_RJJABF_KODE
            LEFT JOIN REF_GOLONGAN_PEGAWAI RG ON RG.RGPG_KODE = TRAKP.REF_GOLONGAN_PEGAWAI_RGPG_KODE
			$where
			ORDER BY TRAKP.TRAKP_BULAN_AWAL DESC)A";
		$query= $this->db->query($sql);
		// echo '<pre>';var_dump($sql);echo '</pre>';die();
		if(!empty($param['id'])){
			$result = $query->row_array();
		}else{
			$result = $query->result_array();
		}
		return $result;
	}

	function getDet($params){
        $where = " WHERE TDAKP.TR_RES_ANGKA_KRED_PEG_TRAKP_ID = '".$params['id_penetapan_angka_kredit']."'";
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
		// echo '<pre>';var_dump($sql);echo '</pre>';die();
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }

    function getPegawaiBySatker($param){
		$arr_where = array();

		$arr_where[] = array(
			'condition'=>"MP.REF_STATUS_PEG_RSPG_KODE IN (".KODE_STAT_PEG_PNS.")",
			'operator'=>'AND'
		);
		
		if(!empty($param['unit'])){
			$arr_where[] = array(
				'condition'=>"SUBTUP.MSU_KODE = '".$param['unit']."'",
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

		$sql="SELECT MP.MPG_KODE AS KODE_PEGAWAI
			,CASE 
				WHEN MP.MPG_GELAR_DEPAN IS NOT NULL
					THEN MP.MPG_GELAR_DEPAN
				ELSE ''
				END || INITCAP(MP.MPG_NAMA) || CASE 
				WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL
					THEN ', ' || MP.MPG_GELAR_BELAKANG
				ELSE ''
				END AS NAMA_LENGKAP_PEGAWAI
			,MP.MPG_NIP AS NIP
		FROM MST_PEGAWAI MP
		LEFT JOIN (
			SELECT TUP.MST_PEGAWAI_MPG_KODE
				,TUP.MST_UNIT_MSU_KODE AS MSU_KODE
			FROM TRANS_UNIT_PEGAWAI TUP
			LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
			WHERE (
					TUP.TUP_TGL_SKAKHIR >= SYSDATE
					OR TUP.TUP_TGL_SKAKHIR IS NULL
					)
				AND TUP.TUP_ISAKTIF = '1'
			) SUBTUP ON SUBTUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
		".$where." 
		ORDER BY MP.MPG_NAMA";
		$query= $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}

    function getDataPegawai($kode_pegawai){
        $sql="SELECT 
				MP.MPG_NIP AS NIP
				,SUBTJFP.JABATAN AS JABATAN
                ,SUBTJFP.JABATAN_TEXT AS JABATAN_TEXT
                ,SUBTGP.KODE_GOLONGAN AS GOLONGAN
                ,SUBTGP.NAMA_GOLONGAN AS GOLONGAN_TEXT
				,SUBTGP.NAMA_PANGKAT AS NAMA_PANGKAT
				,SUBTGP.TGL_TMT AS TGL_TMT
				,SUBTGP.TGL_TMT_TEXT AS TGL_TMT_TEXT
                ,SUBTUP.MST_UNIT_MSU_KODE AS UNIT
                ,SUBTUP.LOKASI AS UNIT_TEXT
				,MP.MPG_TMP_LAHIR AS TEMPAT_LAHIR
				,TO_CHAR(MP.MPG_TGL_LAHIR, 'DD MONTH YYYY', 'nls_date_language = INDONESIAN') AS TGL_LAHIR
				,CASE 
				WHEN MP.MPG_JK = 'L' THEN 'Laki - laki'
				WHEN MP.MPG_JK = 'P' THEN 'Perempuan'
				ELSE 'Belum Disetting' END AS JK_TEXT
				,SUBTPP.PENDIDIKAN AS PENDIDIKAN
            FROM MST_PEGAWAI MP
			LEFT JOIN (
				SELECT *
				FROM (
					SELECT RP.RPE_NAMA
						,ROW_NUMBER() OVER (
							PARTITION BY TPP.MST_PEGAWAI_MPG_KODE ORDER BY RP.RPE_TINGKAT DESC
								,TPENPEG_SELESAI DESC
							) AS RN
						,TPP.MST_PEGAWAI_MPG_KODE
						,RP.RPE_NAMA || ' ' || RKP.RKP_NAMA AS PENDIDIKAN
					FROM TRANS_PENDIDIKAN_PEGAWAI TPP
					LEFT JOIN REF_PENDIDIKAN RP ON RP.RPE_KODE = TPP.REF_PENDIDIKAN_RPE_KODE
					LEFT JOIN REF_KATEGORI_PENDIDIKAN RKP ON RKP.RKP_KODE = TPP.REF_KAT_PEND_RKP_KODE
					WHERE TPP.TPENPEG_IS_PEGAWAI = '1'
						AND TPP.TPENPEG_IS_DIAKUI_RS = '1'
						AND TPP.TPENPEG_ISAKTIF = '1'
					)
				WHERE RN = '1'
				) SUBTPP ON SUBTPP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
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
						,TRIM(REGEXP_SUBSTR(RGP.RGPG_NAMA, '[^-]+', 1, 2)) AS NAMA_PANGKAT
                        ,TO_CHAR(TGP.TGP_TGL_SKMULAI, 'DD-MM-YYYY') AS TGL_TMT
						,TO_CHAR(TGP.TGP_TGL_SKMULAI, 'DD Month YYYY', 'NLS_DATE_LANGUAGE = INDONESIAN') AS TGL_TMT_TEXT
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

    function getOptJenisAngkaKredit(){
        $this->db->select("RJHAK_KODE AS ID");
        $this->db->select("RJHAK_NAMA AS TEXT");
        $this->db->where("RJHAK_ISAKTIF", 1);
        $this->db->order_by("RJHAK_NO_URUT_TAMPIL");
        $query = $this->db->get('REF_JENIS_HITUNG_ANGKA_KREDIT');
        return $query->result_array();
    }

	function getPilihPenilaian($kode_pegawai){
		$sql="SELECT *
			FROM TRANS_PENILAIAN_ANGKA_KREDIT TPAK
			WHERE TPAK.TR_RES_ANGKA_KRED_PEG_TRAKP_ID IS NULL
				AND TPAK.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
			ORDER BY TPAK.TPAK_BULAN_AWAL DESC";
		$query= $this->db->query($sql);
		$result = $query->row_array();
		return $result;
	}

	function getLastDataResume($kode_pegawai){
		$sql="SELECT *
			FROM (
				SELECT *
				FROM (
					SELECT TRAKP_ON_SUBTRAKP.*
					FROM TRANS_RESUME_ANGKA_KREDIT_PEG TRAKP_ON_SUBTRAKP
					WHERE TRAKP_ON_SUBTRAKP.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
					ORDER BY TRAKP_BULAN_AWAL DESC
					)
				WHERE ROWNUM = 1
				) SUBTRAKP
			LEFT JOIN TRANS_DET_ANGKA_KREDIT_PEG TDAKP ON TDAKP.TR_RES_ANGKA_KRED_PEG_TRAKP_ID = SUBTRAKP.TRAKP_ID";
			// echo '<pre>';var_dump($sql);echo '</pre>';die();
		$query= $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}

	function getSakk($param){
		$arr_where = array();
		if(!empty($param['id_jenjang'])){
			$arr_where[] = array(
				'condition'=>"REF_JENJANG_JAB_FUNG_RJJF_KODE = '".$param['id_jenjang']."'",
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


		$sql="SELECT *
			FROM SET_ANGKA_KREDIT_KUMULATIF
			$where";
		$query= $this->db->query($sql);
		$result = $query->row_array();
		return $result;
	}

	function getSakkPangkatByGolonganJabfung($id_golongan, $id_jabfung){
		$sql="SELECT SAKK.SAKK_MIN_ANGK_KRED_KEPANGKATAN
			FROM REF_JENIS_JAB_FUNGSIONAL RJJABF
			LEFT JOIN MAP_JENJANG_GOL_PEGAWAI MJGP ON MJGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE = '".$id_golongan."'
				AND RJJABF.REF_JENJANG_JAB_FUNG_RJJF_KODE = MJGP.REF_JENJANG_JAB_FUNG_RJJF_KODE
			LEFT JOIN REF_JENJANG_JAB_FUNGSIONAL RJJF ON RJJF.RJJF_KODE = MJGP.REF_JENJANG_JAB_FUNG_RJJF_KODE
			LEFT JOIN SET_ANGKA_KREDIT_KUMULATIF SAKK ON SAKK.REF_JENJANG_JAB_FUNG_RJJF_KODE = RJJF.RJJF_KODE
			WHERE RJJABF.RJJABF_KODE = '".$id_jabfung."'";
		// echo '<pre>';var_dump($sql);echo '</pre>';die();
		$query= $this->db->query($sql);
		$result = $query->row_array();
		if(!empty($result['SAKK_MIN_ANGK_KRED_KEPANGKATAN'])){
			return $result['SAKK_MIN_ANGK_KRED_KEPANGKATAN'];
		}else{
			return 0;
		}
	}

	function getSakkJenjangByJabfung($id_jabfung){
		$sql="SELECT SAKK.SAKK_MIN_ANGK_KRED_JENJANG
			FROM REF_JENIS_JAB_FUNGSIONAL RJJABF
			LEFT JOIN REF_JENJANG_JAB_FUNGSIONAL RJJF ON RJJF.RJJF_KODE = RJJABF.REF_JENJANG_JAB_FUNG_RJJF_KODE
			LEFT JOIN SET_ANGKA_KREDIT_KUMULATIF SAKK ON SAKK.REF_JENJANG_JAB_FUNG_RJJF_KODE = RJJF.RJJF_KODE
			WHERE RJJABF.RJJABF_KODE = '".$id_jabfung."'";
		$query= $this->db->query($sql);
		$result = $query->row_array();
		if(!empty($result['SAKK_MIN_ANGK_KRED_JENJANG'])){
			return $result['SAKK_MIN_ANGK_KRED_JENJANG'];
		}else{
			return 0;
		}
	}

	function getSakkPangkat($kode_pegawai){
		$sql="SELECT SAKK.SAKK_MIN_ANGK_KRED_KEPANGKATAN, SAKK.SAKK_MIN_ANGK_KRED_JENJANG FROM MST_PEGAWAI MP
			LEFT JOIN (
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
			)SUBTGP ON SUBTGP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
			LEFT JOIN (
			SELECT TJFP.MST_PEGAWAI_MPG_KODE
								,RJJABF.RJJABF_KODE AS JABATAN
								,RJJABF.RJJABF_NAMA AS JABATAN_TEXT
								,RJJABF.RJJABF_JENIS_JABATAN AS JENIS_JABATAN
								,RJJABF.REF_JENJANG_JAB_FUNG_RJJF_KODE AS JENJANG_JABATAN
								,TJFP.TJFPEG_TGL_SKMULAI
								,TJFP.TJFPEG_MASA_JABATAN
							FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
							LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
							WHERE TJFP.TJFPEG_ISAKTIF = '1'
								--AND (ADD_MONTHS(TJFP.TJFPEG_TGL_SKMULAI, NVL(TJFP.TJFPEG_MASA_JABATAN, 0)) >= SYSDATE OR (TJFP.TJFPEG_TGL_SKMULAI >= SYSDATE AND TJFP.TJFPEG_MASA_JABATAN IS NULL))
								AND RJJABF.RJJABF_JENIS_JABATAN = 'JFU'
								AND TJFP.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
			) SUBTJFP ON SUBTJFP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
			LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = SUBTJFP.JABATAN
			LEFT JOIN MAP_JENJANG_GOL_PEGAWAI MJGP ON MJGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE = SUBTGP.KODE_GOLONGAN AND RJJABF.REF_JENJANG_JAB_FUNG_RJJF_KODE = MJGP.REF_JENJANG_JAB_FUNG_RJJF_KODE
			LEFT JOIN REF_JENJANG_JAB_FUNGSIONAL RJJF ON RJJF.RJJF_KODE = MJGP.REF_JENJANG_JAB_FUNG_RJJF_KODE
			LEFT JOIN SET_ANGKA_KREDIT_KUMULATIF SAKK ON SAKK.REF_JENJANG_JAB_FUNG_RJJF_KODE = RJJF.RJJF_KODE
			WHERE MP.MPG_KODE = '".$kode_pegawai."'";
		// echo '<pre>';var_dump($sql);echo '</pre>';die();
		$query= $this->db->query($sql);
		$result = $query->row_array();
		return $result;
	}

	function getSakkJenjang($kode_pegawai){
		$sql="SELECT SAKK.SAKK_MIN_ANGK_KRED_KEPANGKATAN, SAKK.SAKK_MIN_ANGK_KRED_JENJANG FROM MST_PEGAWAI MP
			LEFT JOIN (
			SELECT TJFP.MST_PEGAWAI_MPG_KODE
								,RJJABF.RJJABF_KODE AS JABATAN
								,RJJABF.RJJABF_NAMA AS JABATAN_TEXT
								,RJJABF.RJJABF_JENIS_JABATAN AS JENIS_JABATAN
								,RJJABF.REF_JENJANG_JAB_FUNG_RJJF_KODE AS JENJANG_JABATAN
								,TJFP.TJFPEG_TGL_SKMULAI
								,TJFP.TJFPEG_MASA_JABATAN
							FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
							LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
							WHERE TJFP.TJFPEG_ISAKTIF = '1'
								--AND (ADD_MONTHS(TJFP.TJFPEG_TGL_SKMULAI, NVL(TJFP.TJFPEG_MASA_JABATAN, 0)) >= SYSDATE OR (TJFP.TJFPEG_TGL_SKMULAI >= SYSDATE AND TJFP.TJFPEG_MASA_JABATAN IS NULL))
								AND RJJABF.RJJABF_JENIS_JABATAN = 'JFU'
								AND TJFP.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
			) SUBTJFP ON SUBTJFP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
			LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = SUBTJFP.JABATAN
			LEFT JOIN REF_JENJANG_JAB_FUNGSIONAL RJJF ON RJJF.RJJF_KODE = RJJABF.REF_JENJANG_JAB_FUNG_RJJF_KODE
			LEFT JOIN SET_ANGKA_KREDIT_KUMULATIF SAKK ON SAKK.REF_JENJANG_JAB_FUNG_RJJF_KODE = RJJF.RJJF_KODE
			WHERE MP.MPG_KODE = '".$kode_pegawai."'";
		$query= $this->db->query($sql);
		$result = $query->row_array();
		return $result;
	}

	function getJumlahNilaiDidapat($kode_pegawai){
		$sql="SELECT SUM(TPAK.TPAK_ANGKA_KREDIT_DIDAPAT) AS ANGKA_KREDIT_DIDAPAT
			FROM TRANS_PENILAIAN_ANGKA_KREDIT TPAK
			WHERE TPAK.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
				AND TPAK.TPAK_STATUS_VERIF = '1'
			GROUP BY TPAK.MST_PEGAWAI_MPG_KODE";
		$query= $this->db->query($sql);
		$result = $query->row_array();
		if(!empty($result['ANGKA_KREDIT_DIDAPAT'])){
			return $result['ANGKA_KREDIT_DIDAPAT'];
		}
		else{
			return 0;
		}
		return $result;
	}	

	function simpanPenetapanAngkaKredit($params){
		// echo '<pre>';var_dump($params);echo '</pre>';die();

		$userid = $this->session->userdata('userid');
		$this->db->trans_begin();

		$this->db->set("MST_PEGAWAI_MPG_KODE", $params['pegawai']);
		$this->db->set("REF_JN_JB_FNG_RJJABF_KODE", $params['id_jabatan']);
		$this->db->set("REF_GOLONGAN_PEGAWAI_RGPG_KODE", $params['id_golongan']);
		$this->db->set("MST_UNIT_MSU_KODE_HITUNG", $params['id_unit']);
		$this->db->set("TRAKP_TAHUN_HITUNG", "TO_DATE('".$params['tahun']."', 'YYYY')", FALSE);
		$this->db->set("TRAKP_BULAN_AWAL", "TO_DATE('".$params['bulan_awal']."', 'MM-YYYY')", FALSE);
		$this->db->set("TRAKP_BULAN_AKHIR", "TO_DATE('".$params['bulan_akhir']."', 'MM-YYYY')", FALSE);
		$this->db->set("TRAKP_NILAI_ANGKA_KREDIT_LAMA", $params['total_nilai_lama']);
		$this->db->set("TRAKP_NILAI_ANGKA_KREDIT_BARU", $params['total_nilai_baru']);
		$this->db->set("TRAKP_TOTAL_ANGKA_KREDIT", $params['total_jumlah']);
		// $this->db->set("TRAKP_STATUS_VERIF", $params['status_verif']);
		// if(!empty($params['tgl_verif'])){
		// 	$this->db->set("TRAKP_TGL_VERIF", "TO_DATE('".$params['tgl_verif']."', 'DD-MM-YYYY')", FALSE);
		// }
		// $this->db->set("TRAKP_USER_VERIF", $userid);
		if(!empty($params['tgl_sk'])){
			$this->db->set("TRAKP_TGL_SK", "TO_DATE('".$params['tgl_sk']."', 'DD-MM-YYYY')", FALSE);
		}
		$this->db->set("MST_PEGAWAI_MPG_KODE_SK", $params['pegawai_sk']);
		if(!empty($params['file_sk'])){
			$this->db->set("TRAKP_FILE_SK", $params['file_sk']);
		}
		$this->db->set("TRAKP_LASTUPDATE", 'SYSDATE', FALSE);
		$this->db->set("TRAKP_USERUPDATE", $userid);
		if($params['id_penetapan_angka_kredit']){
			$this->db->where('TRAKP_ID',$params['id_penetapan_angka_kredit']);
			$this->db->update('TRANS_RESUME_ANGKA_KREDIT_PEG');

			$sql="DELETE FROM TRANS_DET_ANGKA_KREDIT_PEG WHERE TR_RES_ANGKA_KRED_PEG_TRAKP_ID = '".$params['id_penetapan_angka_kredit']."'";
            $this->db->query($sql);

			$id_resume = $params['id_penetapan_angka_kredit'];

		}
		else{
			$this->db->set("TRAKP_INSERTDATE", 'SYSDATE', FALSE);
			$this->db->set("TRAKP_USERINSERT", $userid);
			$id_resume = $this->ora_get_guid();
			$this->db->set("TRAKP_ID", $id_resume);
			$this->db->insert('TRANS_RESUME_ANGKA_KREDIT_PEG');

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				return FALSE;
			}
		}

		foreach ($params['inputan_penetapan'] as $key => $value) {
			if(!empty($value['jumlah'])){
				$id_det_resume = $this->ora_get_guid();
				$this->db->set("TDAKP_ID",$id_det_resume);
				$this->db->set("REF_JNS_HIT_ANG_KRED_RJHAK_KD",$key);
				$this->db->set("TDAKP_NILAI_ANGKA_KREDIT_LAMA",$value['nilai_lama']);
				$this->db->set("TDAKP_NILAI_ANGKA_KREDIT_BARU",$value['nilai_baru']);
				$this->db->set("TDAKP_TOTAL_ANGKA_KREDIT",$value['jumlah']);
				$this->db->set("TDAKP_KETERANGAN", $value['keterangan']);
				$this->db->set("TDAKP_INSERTDATE","SYSDATE", FALSE);
				$this->db->set("TDAKP_USERINSERT",$userid);
				$this->db->set("TDAKP_LASTUPDATE","SYSDATE", FALSE);
				$this->db->set("TDAKP_USERUPDATE",$userid);
				$this->db->set("TR_RES_ANGKA_KRED_PEG_TRAKP_ID",$id_resume);

				$this->db->insert('TRANS_DET_ANGKA_KREDIT_PEG');
			}
		}

		if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					return FALSE;
		} else {
					$this->db->trans_commit();
					return TRUE;
		}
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

	function getJenisDanJenjangJabatan($id_jabfung){
		$sql="SELECT *
			FROM REF_JENIS_JAB_FUNGSIONAL RJJABF
			INNER JOIN REF_JENJANG_JAB_FUNGSIONAL RJJF ON RJJF.RJJF_KODE = RJJABF.REF_JENJANG_JAB_FUNG_RJJF_KODE
			WHERE RJJABF.RJJABF_KODE = '".$id_jabfung."'";
		$query= $this->db->query($sql);
		$result = $query->row_array();
		return $result;
	}

	function getPangkatSelanjutnya($id_golongan){
		$sql="SELECT * FROM(
				SELECT RGPG_KODE
					,RGPG_NAMA
					,REGEXP_SUBSTR(RGPG_NAMA, '[^-]+', 1, 1) AS GOLONGAN_TEXT
					,RGPG_KEPANGKATAN
					,RGPG_ISAKTIF
					,RGPG_NO_URUT
					,ROWNUM
				FROM REF_GOLONGAN_PEGAWAI
				WHERE RGPG_NO_URUT > (
						SELECT RGPG_NO_URUT
						FROM REF_GOLONGAN_PEGAWAI
						WHERE RGPG_KODE = '".$id_golongan."'
							AND RGPG_ISAKTIF = 1
							AND RGPG_NO_URUT IS NOT NULL
						)
					AND RGPG_ISAKTIF = 1
					AND RGPG_KEPANGKATAN IS NOT NULL
				ORDER BY RGPG_NO_URUT)
				WHERE ROWNUM = 1";
		$query= $this->db->query($sql);
		$result = $query->row_array();
		return $result;
	}
	
	function getPangkat($id_golongan){
		$sql="SELECT RGPG_KODE
					,RGPG_NAMA
					,REGEXP_SUBSTR(RGPG_NAMA, '[^-]+', 1, 1) AS GOLONGAN_TEXT
					,RGPG_KEPANGKATAN
					,RGPG_ISAKTIF
					,RGPG_NO_URUT
					,ROWNUM
				FROM REF_GOLONGAN_PEGAWAI
				WHERE RGPG_KODE = '".$id_golongan."'
							AND RGPG_ISAKTIF = 1";
		$query= $this->db->query($sql);
		$result = $query->row_array();
		return $result;
	}
}
?>