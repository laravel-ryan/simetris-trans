<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_penilaian_angka_kredit_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}
	function get($param){

		$arr_where = array();
		if(!empty($param['id'])){
			$arr_where[] = array(
				'condition'=>"TPAK.TPAK_ID = '".$param['id']."'",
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
				'condition'=>"SUBSTR(TPAK.MST_UNIT_MSU_KODE_PENILAIAN, 0,4) = '".substr($param['filter_satker'],0,4)."'",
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

		$sql = "SELECT
			TPAK.TPAK_ID
			,TPAK.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
			,MP.MPG_TMP_LAHIR AS TEMPAT_LAHIR
			,TO_CHAR(MP.MPG_TGL_LAHIR, 'DD MONTH YYYY', 'nls_date_language = INDONESIAN') AS TGL_LAHIR
			,CASE 
				WHEN MP.MPG_JK = 'L'
					THEN 'Laki - laki'
				WHEN MP.MPG_JK = 'P'
					THEN 'Perempuan'
				ELSE 'Belum Disetting'
				END AS JK_TEXT
			,TRIM(MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG) AS NAMA_LENGKAP_PEGAWAI
			,TPAK.REF_JN_JB_FNG_RJJABF_KODE
			,TPAK.REF_GOLONGAN_PEGAWAI_RGPG_KODE
			,TPAK.MST_UNIT_MSU_KODE_PENILAIAN
			,TPAK.TPAK_TAHUN_PENILAIAN
			,TPAK.TPAK_BULAN_AWAL
			,TPAK.TPAK_BULAN_AKHIR
			,TPAK.REF_KOEF_PRED_KIN_PEG_RFPKP_KD
			,TPAK.TPAK_NILAI_KOEF
			,TPAK.TPAK_ANGKA_KREDIT_DIDAPAT
			,TPAK.TPAK_STATUS_VERIF
			,TPAK.TPAK_TGL_VERIF
			,TPAK.TPAK_USER_VERIF
			,TPAK.TPAK_INSERTDATE
			,TPAK.TPAK_USERINSERT
			,TPAK.TPAK_LASTUPDATE
			,TPAK.TPAK_USERUPDATE
			,TO_CHAR(TPAK.TPAK_TAHUN_PENILAIAN, 'YYYY') AS TAHUN_PENILAIAN
			,TO_CHAR(TPAK.TPAK_BULAN_AWAL,'MM-YYYY') AS BULAN_AWAL_MM_YYYY 
			,TO_CHAR(TPAK.TPAK_BULAN_AKHIR,'MM-YYYY') AS BULAN_AKHIR_MM_YYYY
			,TO_CHAR(TPAK.TPAK_BULAN_AWAL, 'MONTH YYYY', 'nls_date_language = INDONESIAN') AS BULAN_AWAL_MONTH_YYYY
			,TO_CHAR(TPAK.TPAK_BULAN_AKHIR, 'MONTH YYYY', 'nls_date_language = INDONESIAN') AS BULAN_AKHIR_MONTH_YYYY 
			,MSU_HITUNG.MSU_NAMA AS NAMA_UNIT_HITUNG
			,RJJABF.RJJABF_NAMA AS NAMA_JABATAN
			,RG.RGPG_NAMA AS NAMA_GOLONGAN
			,RFPKP.RFPKP_NAMA AS NAMA_KOEF_PREDIKAT
			,RFPKP.RFPKP_PROSENTASE AS PROSENTASE_KOEF_PREDIKAT
			FROM TRANS_PENILAIAN_ANGKA_KREDIT TPAK
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPAK.MST_PEGAWAI_MPG_KODE
			LEFT JOIN MST_UNIT MSU_HITUNG ON MSU_HITUNG.MSU_KODE = TPAK.MST_UNIT_MSU_KODE_PENILAIAN
			LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = TPAK.REF_JN_JB_FNG_RJJABF_KODE
			LEFT JOIN REF_GOLONGAN_PEGAWAI RG ON RG.RGPG_KODE = TPAK.REF_GOLONGAN_PEGAWAI_RGPG_KODE
			LEFT JOIN REF_KOEF_PREDIKAT_KINERJA_PEG RFPKP ON TPAK.REF_KOEF_PRED_KIN_PEG_RFPKP_KD = RFPKP.RFPKP_KODE
			$where
			ORDER BY TPAK.TPAK_BULAN_AWAL";
		$query= $this->db->query($sql);
		// echo '<pre>';var_dump($sql);echo '</pre>';die();
		if(!empty($param['id'])){
			$result = $query->row_array();
		}else{
			$result = $query->result_array();
		}
		return $result;
	}
	function getRefKoefAngkaKredit($id = ''){
		if(!empty($id)){
			$this->db->where('RFPKP_KODE', $id);
		}
		$this->db->select("RFPKP_KODE AS KODE_KOEF");
		$this->db->select("RFPKP_NAMA AS NAMA_KOEF");
		$this->db->select("RFPKP_ISAKTIF AS STATUS_AKTIF");
		$this->db->select("RFPKP_LASTUPDATE");
		$this->db->select("RFPKP_USERUPDATE");
		$this->db->select("RFPKP_PROSENTASE AS PROSENTASE");
		$query = $this->db->get('REF_KOEF_PREDIKAT_KINERJA_PEG');
		$x = $this->db->last_query();
		// echo '<pre>';var_dump($x);echo '</pre>';die();
		if(!empty($id)){
			return $query->row_array();
		}
		else{
			return $query->result_array();
		}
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

	function getCurrJabFung($kode_pegawai){
		$sql="SELECT
			SUBTJFP.JABATAN AS JABATAN,
			SUBTJFP.JABATAN_TEXT AS JABATAN_TEXT,
			SUBTJFP.JENJANG_JABATAN AS JENJANG_JABATAN,
			SUBTJFP.JENJANG_JABATAN_TEXT AS JENJANG_JABATAN_TEXT
			FROM MST_PEGAWAI MP
			LEFT JOIN (
				SELECT TJFP.MST_PEGAWAI_MPG_KODE
					,RJJABF.RJJABF_KODE AS JABATAN
					,RJJABF.RJJABF_NAMA AS JABATAN_TEXT
					,RJJABF.RJJABF_JENIS_JABATAN AS JENIS_JABATAN
					,TJFP.TJFPEG_TGL_SKMULAI
					,TJFP.TJFPEG_MASA_JABATAN
					,RJJABF.REF_JENJANG_JAB_FUNG_RJJF_KODE AS JENJANG_JABATAN
					,RJJF.RJJF_NAMA AS JENJANG_JABATAN_TEXT
				FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
				LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
				LEFT JOIN REF_JENJANG_JAB_FUNGSIONAL RJJF ON RJJF.RJJF_KODE = RJJABF.REF_JENJANG_JAB_FUNG_RJJF_KODE
				WHERE TJFP.TJFPEG_ISAKTIF = '1'
					AND RJJABF.RJJABF_JENIS_JABATAN = 'JFU'
					AND TJFP.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
				) SUBTJFP ON SUBTJFP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
			WHERE MP.MPG_KODE = '".$kode_pegawai."'";
			// echo '<pre>';var_dump($sql);echo '</pre>';die();
		$query= $this->db->query($sql);
		$result = $query->row_array();
		return $result;
	}

	function getSetKoefisien($ref_jenjang, $ref_koef){
		$sql="SELECT 
			*
			FROM SET_KOEF_PREDIKAT_KINERJA_PEG SKPKP
			WHERE SKPKP.REF_JENJANG_JAB_FUNG_RJJF_KODE = '".$ref_jenjang."'
			AND SKPKP.REF_KOEF_PRED_KIN_PEG_RFPKP_KD = '".$ref_koef."'
			";
		// echo '<pre>';var_dump($sql);echo '</pre>';die();
		$query= $this->db->query($sql);
		$result = $query->row_array();
		return $result;
	}

	function simpanPenilaianAngkaKredit($post){
		$userid = $this->session->userdata('userid');

		if(!empty($post['id_penilaian_angka_kredit'])){
			$ubah_belum_verif_ke_verif = FALSE;
			$this->db->select("TPAK_STATUS_VERIF");
			$this->db->where("TPAK_ID", $post['id_penilaian_angka_kredit']);
			$query = $this->db->get('TRANS_PENILAIAN_ANGKA_KREDIT');
			$result = $query->row_array();
			if($result){
				if(empty($result['TPAK_STATUS_VERIF'])&&!empty($post['status_verif'])){
					//ubah dari tidak verif ke verif
					$ubah_belum_verif_ke_verif = TRUE;
				}
			}
		}

		$this->db->trans_begin();

		$this->db->set('MST_PEGAWAI_MPG_KODE', $post['pegawai']);
		$this->db->set('REF_JN_JB_FNG_RJJABF_KODE', $post['jenis_jabatan']);
		$this->db->set('REF_GOLONGAN_PEGAWAI_RGPG_KODE', $post['golongan_pegawai']);
		$this->db->set('MST_UNIT_MSU_KODE_PENILAIAN', $post['unit']);
		$this->db->set('TPAK_TAHUN_PENILAIAN', "TO_DATE('01-01-".$post['tahun']."', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TPAK_BULAN_AWAL',"TO_DATE('01-".$post['bulan_awal']."', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TPAK_BULAN_AKHIR',"TO_DATE('01-".$post['bulan_akhir']."', 'DD-MM-YYYY')", FALSE);
		$this->db->set('REF_KOEF_PRED_KIN_PEG_RFPKP_KD', $post['koef_predikat']);
		$this->db->set('TPAK_NILAI_KOEF', $post['nilai_koef']);
		$this->db->set('TPAK_ANGKA_KREDIT_DIDAPAT', $post['angka_kredit_didapat']);
		$this->db->set('TR_RES_ANGKA_KRED_PEG_TRAKP_ID', $post['kode_resume_angka_kredit']);
		$this->db->set('TPAK_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TPAK_USERUPDATE', $userid);

		if($post['id_penilaian_angka_kredit']){
			if($ubah_belum_verif_ke_verif){
				$this->db->set('TPAK_STATUS_VERIF', $post['status_verif']);
				$this->db->set('TPAK_TGL_VERIF',"SYSDATE", FALSE);
				$this->db->set('TPAK_USER_VERIF',$userid);
			}
			$this->db->where('TPAK_ID',$post['id_penilaian_angka_kredit']);
			$this->db->update('TRANS_PENILAIAN_ANGKA_KREDIT');
		}
		else{
			$nextValSc = $this->ora_get_guid();
			$this->db->set('TPAK_ID', $nextValSc);
			$this->db->set('TPAK_STATUS_VERIF', $post['status_verif']);
			if(!empty($post['status_verif'])){
				$this->db->set('TPAK_TGL_VERIF',"SYSDATE", FALSE);
				$this->db->set('TPAK_USER_VERIF',$userid);
			}
			$this->db->set('TPAK_INSERTDATE', 'SYSDATE', FALSE);
			$this->db->set('TPAK_USERINSERT', $userid);
			$this->db->insert('TRANS_PENILAIAN_ANGKA_KREDIT');
		}
		if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					return FALSE;
		} else {
					$this->db->trans_commit();
					return TRUE;
		}
	}
}
