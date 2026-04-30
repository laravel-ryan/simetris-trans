<?php

/*
 * Created By  : Ibnu Hermawan
 * History     :
  * - Version 1.4 : 2019-06-17 Penambahan fungsi verifSipDokter, listMstUnitJabFungsional, verifGolonganPegawai, verifDataPendidikanPegawai, getKategoriKetenagakerjaan, getMapMstProdi, verifStrPegawai, . (Mulia Adi Akbar)   
 * - Version 1.3 : 2016-08-30 Penambahan validasi tanggal berpotongan SIP dokter: add dan update. (Rakhmad Kurniawan)
 * - Version 1.2 : 2014-10-20 Penambahan gelar pada Nama. (Ibnu Hermawan)
 * - Version 1.1 : 2014-10-06 Add SK SIP Dokter. (Ibnu Hermawan)
 * - Version 1.0 : Unknown Date - Class Added. (Rahmad Kurniawan)
 */

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_penugasan_pegawai_model extends MY_Model {
	public $isGroupSupervisorSdm;

	public function __construct() {
		parent::__construct();

		$this->db = $this->load->database('sdm', true);

		$userGroupId = $this->session->userdata('usergrouplist');
		$isAdmin = $this->session->userdata('isadmin');
		$arrGroup = array(GROUP_SUPERVISOR_SDM);
		
		$arrIntersect = array();
		if($userGroupId && $arrGroup) {
			$arrIntersect = array_intersect($userGroupId, $arrGroup);
		}

		$isGroupSupervisorSdm = FALSE;
		if (!empty($arrIntersect) || $isAdmin == '1') {
			$isGroupSupervisorSdm = TRUE;
		}
		$this->isGroupSupervisorSdm = $isGroupSupervisorSdm;
	}

	/* Global Model. */

	public function getDataPegawaiByFilter($params = array()) {
		$filter = $params['filter'];
		$kodePegawai = trim($params['kodePegawai']);
		$nip = trim($params['nip']);
		$handkey = trim($params['handkey']);
		$where = "WHERE MP.MPG_KODE IS NOT NULL";

		if (!$this->isGroupSupervisorSdm) {
			$userId = $this->session->userdata('userid');
			$this->load->model("sdm/trans_sinkronisasi_presensi_model");
			$chkPegawaiOutsource = $this->trans_sinkronisasi_presensi_model->dbCheckIsPegawaiOutsource();

			if($chkPegawaiOutsource['status']) {
				$where .= " AND MP.REF_STATUS_PEG_RSPG_KODE IN (
						SELECT SUPO.REF_STATUS_PEG_RSPG_KODE
						FROM SET_USER_PRESENSI_OUTSOURCE SUPO
						WHERE SUPO.SUPO_IS_AKTIF = '1'
							AND SUPO.MST_USER_MU_ID = '{$userId}'
						)
						AND RSP.RJPG_ISAKTIF = '1'
				";
			} else {

				$satkerUser = $this->session->userdata('unit_satker_user');
				$arrSatkerUser = explode("#", $satkerUser);
				$msuKodeStr = msuKodeArrToStr($arrSatkerUser);

				$where .= "
					AND TUPMUS.MST_UNIT_MSU_KODE IN ($msuKodeStr)
				";
			}
		}

		if ($filter == 'kodePegawai') {
			$where .= " AND MPG_KODE = '$kodePegawai'";
				} else if ($filter == 'nip') {
			$where .= " AND MPG_NIP LIKE '%$nip%'";
		} else if ($filter == 'handkey') {
			$where .= " AND MPG_HANDKEY = '$handkey'";
		} else if ($filter == 'nama') {
			$tmpNama = str_replace("'", "''", trim($params['nama']));
			$nama = str_replace(" ", "%", $tmpNama);
			$expNama = explode(" ", $tmpNama);
			$countExp = count($expNama);

			$where .= " AND LOWER(MPG_NAMA) LIKE LOWER('%$nama%')";
			$where .= " ORDER BY ";
			foreach ($expNama as $key => $value) {
				$where .= "INSTR(LOWER(MPG_NAMA),'$value') ASC ";
				if($key < ($countExp-1)) {
					$where .= ", ";
				}
			}
		}
		$query = $this->db->query("
			SELECT 
				MPG_KODE
				,MP.MPG_TIPE_PEGAWAI
				,MP.MPG_HANDKEY
				,MP.MPG_GELAR_DEPAN
				,MP.MPG_NAMA
				,MP.MPG_GELAR_BELAKANG
				,MP.MPG_NIP
				,MP.MPG_TMP_LAHIR
				,TO_CHAR(MP.MPG_TGL_LAHIR, 'DD-MM-YYYY') MPG_TGL_LAHIR
				,FLOOR((SYSDATE - MP.MPG_TGL_LAHIR)/365) AS UMUR
				,CASE WHEN MP.MPG_JK = '0' OR lower(MP.MPG_JK) = 'p' THEN 'P' ELSE 'L' END MPG_JK
				,MP.REF_AGAMA_RAG_KODE
				,MP.MPG_HP
				,MP.MPG_NO_TELP
				,RGPG_NAMA
				,NVL(MPG_ISAKTIF, 0) MPG_ISAKTIF
				,RSP.RJPG_NAMA
				,RSP.RJPG_KODE
				,TKTK.REF_JNS_TNGKRJ_RJKTK_KODE
				,TUPMUS.MST_UNIT_MSU_KODE
				,TUPMUS.MSU_NAMA
			FROM MST_PEGAWAI MP 
			LEFT JOIN (
				SELECT  SUB_TGP.*,
						SUB_RGP.RGPG_KODE, 
						SUB_RGP.RGPG_NAMA, 
						SUB_RGP.RGPG_LASTUPDATE, 
						SUB_RGP.RGPG_USERUPDATE, 
						SUB_RGP.RGPG_PARENT, 
						SUB_RGP.RGPG_LEVEL, 
						SUB_RGP.RGPG_ISAKTIF, 
						SUB_RGP.RGPG_KODE_LAIN, 
						SUB_RGP.RGPG_KEPANGKATAN, 
						SUB_RGP.RGPG_NO_URUT
							, ROW_NUMBER() OVER (PARTITION BY MST_PEGAWAI_MPG_KODE ORDER BY TGP_ID DESC) RN
				FROM TRANS_GOLONGAN_PEGAWAI SUB_TGP
				JOIN REF_GOLONGAN_PEGAWAI SUB_RGP ON REF_GOLONGAN_PEGAWAI_RGPG_KODE = RGPG_KODE
				WHERE SUB_TGP.TGP_ISAKTIF = '1'
			) TGP ON TGP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND RN = '1'
			LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
			LEFT JOIN (SELECT MST_PEG_MPG_KODE
			,REF_JNS_TNGKRJ_RJKTK_KODE 
			,ROW_NUMBER() OVER (
				PARTITION BY MST_PEG_MPG_KODE ORDER BY TKTK_TGL_AKHIR DESC
				) RNTK
			FROM TRANS_KETENAGAKERJAAN WHERE TKTK_ISAKTIF = '1') TKTK ON TKTK.MST_PEG_MPG_KODE = MP.MPG_KODE AND RNTK = '1'
			LEFT JOIN 
			(
			SELECT TUP.MST_PEGAWAI_MPG_KODE
				,TUP.MST_UNIT_MSU_KODE
				,MU.MSU_NAMA
				,ROW_NUMBER() OVER (PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI DESC) RN
			FROM TRANS_UNIT_PEGAWAI TUP
			LEFT JOIN MST_UNIT MU ON TUP.MST_UNIT_MSU_KODE = MU.MSU_KODE
			WHERE TUP.TUP_ISAKTIF = '1'
			) TUPMUS ON MP.MPG_KODE = TUPMUS.MST_PEGAWAI_MPG_KODE AND TUPMUS.RN = 1
			$where
			-- AND TKTK.TKTK_ISAKTIF = '1'
			/**AND TGP.TGP_ISAKTIF = '1'
			AND RGPG_ISAKTIF = '1'**/
		");
		return $query;
	}

	public function getRefNonaktifPegawai()
    {
    	$sql = "SELECT RNP_KODE, RNP_NAMA FROM REF_NONAKTIF_PEGAWAI WHERE RNP_ISAKTIF = '1'";
    	$query = $this->db->query($sql);
    	return $query->result_array();
    }

    public function getRefGolonganByStatusPegawai($status_pegawai_kode, $level = '1')
    {
    	$sql = "SELECT RGPG_KODE, RGPG_NAMA, REF_STATUS_PEG_RSPG_KODE FROM REF_GOLONGAN_PEGAWAI WHERE RGPG_ISAKTIF = '1' AND RGPG_LEVEL IN ($level) ORDER BY RGPG_NO_URUT";
    	$query = $this->db->query($sql);
    	$dataRG = $query->result_array();
    	$dataRGFinal = array();
    	foreach ($dataRG as $key => $value) {
    		$expStatus = explode('|', $value['REF_STATUS_PEG_RSPG_KODE']);
    		if(in_array($status_pegawai_kode, $expStatus)){
    			$dataRGFinal[] = array('RGPG_KODE'=>$value['RGPG_KODE'], 'RGPG_NAMA'=> $value['RGPG_NAMA']);
    		}
    	}
    	return $dataRGFinal;
    }

	public function getDataPegawaiByKodePegawai($kodePegawai) {
		$query = $this->db->query("
	   		SELECT 
		MP.* 
		,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12) YEAR
		,TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)) MONTH
		,TRUNC(SYSDATE-ADD_MONTHS(MPG_TGL_LAHIR,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12)*12+TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)))) DAY
		,TO_CHAR(MPG_TGL_LAHIR, 'DD-MM-YYYY') AS MPG_TGL_LAHIR
		,TK.REF_JNS_TNGKRJ_RJKTK_KODE
		,TNP.TNP_ID
	    FROM 
		MST_PEGAWAI MP
		LEFT JOIN TRANS_KETENAGAKERJAAN TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE
		LEFT JOIN TRANS_NONAKTIF_PEGAWAI TNP ON TNP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE 
	    WHERE MP.MPG_KODE = '$kodePegawai'
	    ORDER BY MPG_NAMA ASC
	    ");
		return $query;
	}

	/* PENUGASAN. */

	public function getTupTglSKMulaiTerakhir($kodePegawai)
	{
		$sql = "SELECT TO_CHAR(TUP_TGL_SKMULAI, 'DD-MM-YYYY') AS TUP_TGL_SKMULAI  
				FROM
				TRANS_UNIT_PEGAWAI WHERE TUP_ISAKTIF = '1' AND MST_PEGAWAI_MPG_KODE = '".$kodePegawai."'";

		$query = $this->db->query($sql);
		$data = $query->row_array();
		if(!empty($data)){
			return $data['TUP_TGL_SKMULAI'];
		}
		else{
			return false;
		}
	}

	public function cekTmtPenugasanBeririsan($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$tmt = $params['tmt'];
		$tanggalAkhir = !empty($params['tanggalAkhir'])?$params['tanggalAkhir']:date("d-m-Y");

		
		$addWhere = "";
		if($params['tupId']) {
			$tupId = $params['tupId'];
			$addWhere .= "AND TUP_ID != '$tupId'";
		}
		
		$query = $this->db->query("
            SELECT TUP_ID
            FROM 
                TRANS_UNIT_PEGAWAI TUP
            WHERE 
                MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                AND TRUNC(TUP_TGL_SKMULAI) <= TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') AND TRUNC(TUP_TGL_SKAKHIR) >= TO_DATE('$tmt', 'DD-MM-YYYY')
				$addWhere
            ");
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function insertDataPenugasan($data) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid. Data tidak disimpan.'
		);
		$kodePegawai = $data['kodePegawai'];
		$tmt = $data['tmtPenugasan'];
		$tanggalAkhirBerlaku = $data['akhirBerlakuPenugasan'];
		
		$noSk = $data['noSkPenugasan'];
		$satker = $data['satkerPenugasan'];
		$tanggalDitetapkan = $data['tanggalDitetapkanPenugasan'];
		$kodePejabat = $data['namaPejabatPenugasan'];
		$jabatan = !empty($data['jabatanPenugasan'])?$data['jabatanPenugasan']:'';
		$namaFile = !empty($data['namaFile'])?$data['namaFile']:'';
		$namaFileLain = !empty($data['namaFileLain'])?$data['namaFileLain']:'';
		$keteranganDoublePenugasan = $data['keteranganDoublePenugasan'];
		$statusPenugasan = !empty($data['statusPenugasanPenugasan'])?$data['statusPenugasanPenugasan']:'';
		//$statuAktif = (isset($data['statusAktif']) && $data['statusAktif'] == '1') ? '1' : '0';
		$statuAktif = '1';
		$userId = $this->session->userdata('userid');

		$tmtTerakhir = $this->getTupTglSKMulaiTerakhir($kodePegawai);
		$this->db->trans_begin();
		if($tmtTerakhir && $tmt){
			$expTmtTerakhir = explode('-', $tmtTerakhir);
			$mdyTmtTerakhir = $expTmtTerakhir['2'].'-'.$expTmtTerakhir['1'].'-'.$expTmtTerakhir['0'];
			$strTotimeTmtTerakhir = strtotime($mdyTmtTerakhir);

			$expTmt = explode('-', $tmt);
			$mdyTmt = $expTmt['2'].'-'.$expTmt['1'].'-'.$expTmt['0'];
			$strTotimeTmt = strtotime($mdyTmt);

			if($strTotimeTmt >= $strTotimeTmtTerakhir){

					$this->db->query("
						UPDATE TRANS_UNIT_PEGAWAI
						SET TUP_ISAKTIF = '0'
						,TUP_TGL_SKAKHIR = TO_DATE('$tmt 23:59:59', 'DD-MM-YYYY HH24:MI:SS')-1
						WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai' AND TUP_ISAKTIF = '1'
						");

			}
			else{
				$statuAktif = '0';
			}
		}
		else{
			$this->db->query("
				UPDATE TRANS_UNIT_PEGAWAI
				SET TUP_ISAKTIF = '0'
						,TUP_TGL_SKAKHIR = TO_DATE('$tmt 23:59:59', 'DD-MM-YYYY HH24:MI:SS')-1
				WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai' AND TUP_ISAKTIF = '1'
				");
		}

		$colTglAkhirBerlaku = "NULL";
		if(!empty($tanggalAkhirBerlaku)) {
			$colTglAkhirBerlaku = "TO_DATE('$tanggalAkhirBerlaku 23:59:59','DD-MM-YYYY HH24:MI:SS')";
		}

		$this->db->query("
			INSERT 
				INTO TRANS_UNIT_PEGAWAI(
					TUP_ID
					,MST_PEGAWAI_MPG_KODE
					,MST_UNIT_MSU_KODE
					,TUP_NO_SK
					,TUP_TGL_SKMULAI
					,TUP_TGL_SKAKHIR
					,TUP_ISAKTIF
					,TUP_USERUPDATE
					,TUP_TGL_SK_DITETAPKAN
					,MST_PEG_MPG_KODE_PENGESAH
					,REF_JNS_JABSTRUK_RJJABS_KODE
					,TUP_FILE
					,TUP_FILE_DOUBLE_PENEMPATAN
					,TUP_KETERANGAN
					,TUP_JENIS_PENUGASAN
				) 
				VALUES (
					SC_TRANS_UNIT_PEGAWAI.NEXTVAL
					,'$kodePegawai'
					,'$satker'
					,'$noSk'
					,TO_DATE('$tmt','DD-MM-YYYY')
					,$colTglAkhirBerlaku
					,'$statuAktif'
					,'$userId'
					,TO_DATE('$tanggalDitetapkan', 'DD-MM-YYYY')
					,'$kodePejabat'
					,'$jabatan'
					,'$namaFile'
					,'$namaFileLain'
					, '$keteranganDoublePenugasan'
					,'$statusPenugasan'
				)
			");

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();

			$response['msg'] = "Data penugasan dan perpindahan pegawai <b>belum berhasil disimpan.</b>. Mohon ulangi kembali.";
		} else {
			$this->db->trans_commit();
			$response['status'] = TRUE;
			$response['msg'] = "Data penugasan dan perpindahan pegawai <b>berhasil disimpan.</b>";
		}
		return $response;
	}

	public function updateDataPenugasan($data) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid. Data tidak disimpan.'
		);
		
		$idTrans = $data['hiddenIdTransPenugasan'];
		$kodePegawai = $data['kodePegawai'];
		$tmt = $data['tmtPenugasan'];
		$tanggalAkhirBerlaku = $data['akhirBerlakuPenugasan'];
				
		$noSk = $data['noSkPenugasan'];
		$satker = $data['satkerPenugasan'];
		$tanggalDitetapkan = $data['tanggalDitetapkanPenugasan'];
		$kodePejabat = !empty($data['namaPejabatPenugasan'])? $data['namaPejabatPenugasan'] : '';
		$jabatan = !empty($data['jabatanPenugasan'])? $data['jabatanPenugasan'] : '';
		$namaFile = !empty($data['namaFile'])? $data['namaFile'] : '';
		$namaFileLain = !empty($data['namaFileLain'])? $data['namaFileLain'] : '';
		$keteranganDoublePenugasan = $data['keteranganDoublePenugasan'];
		$statusPenugasan = !empty($data['statusPenugasanPenugasan'])?$data['statusPenugasanPenugasan']:'';
		//$statuAktif = (isset($data['statusAktif']) && $data['statusAktif'] == '1') ? '1' : '0';
		$userId = $this->session->userdata('userid');

		$this->db->trans_begin();

		$addCols = '';
		/*if($statuAktif == '0') {
			$addCols .= ",TUP_TGL_SKAKHIR = TO_DATE(TO_CHAR(SYSDATE, 'DD-MM-YYYY') || '23:59:59', 'DD-MM-YYYY HH24:MI:SS')";
		}*/
		if($kodePejabat) {
			$addCols .= ",MST_PEG_MPG_KODE_PENGESAH = '$kodePejabat'";
		}
		if($jabatan) {
			$addCols .= ",REF_JNS_JABSTRUK_RJJABS_KODE = '$jabatan'";
		}
		if($namaFile){
			$addCols .= ",TUP_FILE = '$namaFile'";
		}
		if($namaFileLain){
			$addCols .= ",TUP_FILE_DOUBLE_PENEMPATAN = '$namaFileLain'";
		}
		if($keteranganDoublePenugasan){
			$addCols .= ",TUP_KETERANGAN = '$keteranganDoublePenugasan'";
		}
		if($statusPenugasan){
			$addCols .= ",TUP_JENIS_PENUGASAN = '$statusPenugasan'";
		}
		if(!empty($tanggalAkhirBerlaku)) {
			$addCols .= ",TUP_TGL_SKAKHIR = TO_DATE('$tanggalAkhirBerlaku 23:59:59','DD-MM-YYYY HH24:MI:SS')";
		} else {
			$addCols .= ",TUP_TGL_SKAKHIR = NULL";
		}

		$this->db->query("
			UPDATE TRANS_UNIT_PEGAWAI
			SET MST_UNIT_MSU_KODE = '$satker'
				,TUP_NO_SK = '$noSk'
				,TUP_TGL_SKMULAI = TO_DATE('$tmt','DD-MM-YYYY')
				,TUP_USERUPDATE = '$userId'
				,TUP_TGL_SK_DITETAPKAN = TO_DATE('$tanggalDitetapkan', 'DD-MM-YYYY')
				$addCols
			WHERE
				TUP_ID = '$idTrans'
			");

//		$this->db->query("
//			UPDATE TRANS_UNIT_PEGAWAI
//			SET TUP_TGL_SKAKHIR = TO_DATE('$tmt 23:59:59','DD-MM-YYYY HH24:MI:SS')-1
//			WHERE
//				TUP_ID = (
//							SELECT *
//							FROM
//							  (
//							  SELECT TUP_ID
//							  FROM TRANS_UNIT_PEGAWAI
//							  WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
//							  AND TUP_ID < '$idTrans'
//							  ORDER BY TUP_ID DESC
//							  )
//							WHERE ROWNUM = 1
//						  )
//			");
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			
			$response['msg'] = "Data penugasan dan perpindahan pegawai <b>belum berhasil disimpan.</b>. Mohon ulangi kembali.";
		} else {
			$this->db->trans_commit();
			$response['status'] = TRUE;
			$response['msg'] = "Data penugasan dan perpindahan pegawai <b>berhasil disimpan.</b>";
		}
		return $response;
	}

	public function getDataHistoryPenugasan($kodePegawai){
				$sql = "SELECT
	                TUP_ID
	                ,TUP_NO_SK
	                ,TO_CHAR(TUP_TGL_SKMULAI, 'DD-MM-YYYY') AS TUP_TGL_SKMULAI
	                ,TO_CHAR(TUP_TGL_SKMULAI, 'YYYY-MM-DD') AS TUP_TGL_SKMULAI_ORDER
	                ,TO_CHAR(TUP_TGL_SKAKHIR, 'DD-MM-YYYY') AS TUP_TGL_SKAKHIR
	                ,TO_CHAR(TUP_TGL_SK_DITETAPKAN, 'DD-MM-YYYY') AS TUP_TGL_SK_DITETAPKAN
	                ,MP.MPG_KODE
	                ,MP.MPG_GELAR_DEPAN
	                ,MP.MPG_NAMA
	                ,MP.MPG_GELAR_BELAKANG
	                ,MU.MSU_KODE
	                ,MU.MSU_NAMA
	                ,RJABS.RJJABS_KODE
	                ,RJABS.RJJABS_NAMA
	                ,TUP_ISAKTIF
	                ,TUP_FILE
	                ,TUP_FILE_DOUBLE_PENEMPATAN
	                ,TUP_KETERANGAN
	                ,TUP_JENIS_PENUGASAN
	                ,LISTAGG(TJS.REF_JNS_JB_STR_RJJABS_KODE || '-' || TJS.RJJABS_NAMA, '#') WITHIN
						GROUP (
							ORDER BY TJS.MST_PEGAWAI_MPG_KODE
							) AS LIST_JABATAN_PENGESAH
	            FROM
	                TRANS_UNIT_PEGAWAI TUP 
	            LEFT JOIN MST_UNIT MU ON TUP.MST_UNIT_MSU_KODE = MU.MSU_KODE
	            LEFT JOIN MST_PEGAWAI MP ON TUP.MST_PEG_MPG_KODE_PENGESAH = MP.MPG_KODE
	            LEFT JOIN 
	            (
	            	SELECT 
	            	SUB_TJS.*,
	            	SUB_RJABS.* 
	            	FROM TRANS_JAB_STRUK_PEG SUB_TJS
	            	LEFT JOIN REF_JENIS_JAB_STRUKTURAL SUB_RJABS ON SUB_TJS.REF_JNS_JB_STR_RJJABS_KODE = SUB_RJABS.RJJABS_KODE
	            ) TJS ON TJS.MST_PEGAWAI_MPG_KODE = TUP.MST_PEG_MPG_KODE_PENGESAH AND TRUNC(TUP.TUP_TGL_SKMULAI) BETWEEN TRUNC(TJS.TJSPEG_TGL_SKMULAI) AND TRUNC(NVL(TJS.TJSPEG_TGL_SKSELESAI, SYSDATE))
	            --TRANS_JAB_STRUK_PEG TJS ON TJS.MST_PEGAWAI_MPG_KODE = TUP.MST_PEG_MPG_KODE_PENGESAH
	            LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJABS ON TUP.REF_JNS_JABSTRUK_RJJABS_KODE = RJABS.RJJABS_KODE
	            WHERE 
	                TUP.MST_PEGAWAI_MPG_KODE = '".$kodePegawai."'
	            GROUP BY 
	            	TUP_ID
	                ,TUP_NO_SK
	                ,TUP_TGL_SKMULAI
	                --,TUP_TGL_SKMULAI_ORDER
	                ,TUP_TGL_SKAKHIR
	                ,TUP_TGL_SK_DITETAPKAN
	                ,MP.MPG_KODE
	                ,MP.MPG_GELAR_DEPAN
	                ,MP.MPG_NAMA
	                ,MP.MPG_GELAR_BELAKANG
	                ,MU.MSU_KODE
	                ,MU.MSU_NAMA
	                ,RJABS.RJJABS_KODE
	                ,RJABS.RJJABS_NAMA
	                ,TUP_ISAKTIF
	                ,TUP_FILE
	                ,TUP_FILE_DOUBLE_PENEMPATAN
	                ,TUP_KETERANGAN
	                ,TUP_JENIS_PENUGASAN
	            --ORDER BY TUP_TGL_SKMULAI_ORDER DESC ";
	            $query = $this->db->query($sql);
				return $query;
	}

	public function listPejabat($key, $aksi, $tglDitetapkanPenugasan) {
		if ($aksi !== 'update') {
			$addWhere = "AND TJSPEG_ISAKTIF = '1'";
		} else {
			$addWhere = "AND TO_DATE('$tglDitetapkanPenugasan','DD-MM-YYYY') BETWEEN TRUNC(TJSPEG_TGL_SKMULAI) AND TRUNC(NVL(TJSPEG_TGL_SKSELESAI, SYSDATE)) ";
		}



		$query = $this->db->query("
            		SELECT * FROM (
                SELECT 
                    TJS.MST_PEGAWAI_MPG_KODE
                    ,MP.MPG_GELAR_DEPAN
                    ,MP.MPG_NAMA
                    ,MP.MPG_GELAR_BELAKANG
                    ,LISTAGG(TJS.REF_JNS_JB_STR_RJJABS_KODE || '-' || RJABS.RJJABS_NAMA, '#') WITHIN
					GROUP (
						ORDER BY MST_PEGAWAI_MPG_KODE
						) AS JABATAN
                FROM 
                    TRANS_JAB_STRUK_PEG TJS
                LEFT JOIN MST_PEGAWAI MP ON TJS.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
                LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJABS ON TJS.REF_JNS_JB_STR_RJJABS_KODE = RJABS.RJJABS_KODE
                WHERE 
                    TJS.MST_PEGAWAI_MPG_KODE LIKE '%$key%' OR LOWER(MP.MPG_NAMA) LIKE LOWER('%$key%')
                    $addWhere
                GROUP BY TJS.MST_PEGAWAI_MPG_KODE
                    ,MP.MPG_GELAR_DEPAN
                    ,MP.MPG_NAMA
                    ,MP.MPG_GELAR_BELAKANG
                --ORDER BY MPG_NAMA, TJSPEG_TGL_SKMULAI DESC
                )
            WHERE ROWNUM <= 20
            ");

		return $query;
	}

	public function listLembagaPembuatStr($key) {
		$query = $this->db->query("
            SELECT * FROM (
                SELECT 
                    MLPS_KODE,
					MLPS_NAMA
                FROM 
                    MST_LEMBAGA_PEMBUAT_STR
                WHERE 
                    UPPER(MLPS_NAMA) LIKE UPPER('%$key%')
                ORDER BY MLPS_NAMA DESC
                )
            WHERE ROWNUM <= 20
            ");

		return $query;
	}
	

	public function listPejabatSKKenaikanPangkat($key, $aksi, $jenisPejabat, $tglDitetapkanSK)
	{
		$ret = array();
		if($jenisPejabat == 'dalam'){
			if ($aksi !== 'update') {
				$addWhere = "AND TJSPEG_ISAKTIF = '1'";
			} else {
				$addWhere = "AND TO_DATE('$tglDitetapkanSK','DD-MM-YYYY') BETWEEN TRUNC(TJSPEG_TGL_SKMULAI) AND TRUNC(NVL(TJSPEG_TGL_SKSELESAI, SYSDATE)) ";
			}
			$query = $this->db->query("
            SELECT * FROM (
                SELECT 
                    TJS.MST_PEGAWAI_MPG_KODE
                    ,MP.MPG_GELAR_DEPAN
                    ,MP.MPG_NAMA
                    ,MP.MPG_GELAR_BELAKANG
                    ,TJS.REF_JNS_JB_STR_RJJABS_KODE
                    ,RJABS.RJJABS_NAMA
                FROM 
                    TRANS_JAB_STRUK_PEG TJS
                LEFT JOIN MST_PEGAWAI MP ON TJS.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
                LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJABS ON TJS.REF_JNS_JB_STR_RJJABS_KODE = RJABS.RJJABS_KODE
                WHERE 
                    TJS.MST_PEGAWAI_MPG_KODE LIKE '%$key%' OR LOWER(MP.MPG_NAMA) LIKE LOWER('%$key%')
                    $addWhere
                ORDER BY TJSPEG_TGL_SKMULAI DESC
                )
            WHERE ROWNUM <= 20
            ");

            $ret = $query->result_array();
		}
		elseif($jenisPejabat == 'luar'){
			$sql = "SELECT RJJABSL_KODE, RJJABSL_NAMA FROM REF_JENIS_JAB_STRUKTURAL_LUAR WHERE UPPER(RJJABSL_NAMA) LIKE UPPER('%$key%')"; 
			$query = $this->db->query($sql);
			$ret = $query->result_array();
		}
		return $ret;
	}

	public function getAllJenisTenagaKerja(){
		$query = $this->db->query("
            SELECT RJKTK_KODE, RJKTK_NAMA FROM REF_JENIS_KETENAGAKERJAAN
            WHERE RJKTK_ISAKTIF = '1'
            ORDER BY RJKTK_NAMA
            ");
		return $query;
	}

		public function getAllJenisPelatihan(){
		$query = $this->db->query("
            SELECT RJKP_KODE, RJKP_NAMA FROM REF_JENIS_KEG_PELATIHAN
            WHERE RJKP_ISAKTIF = '1'
            ORDER BY RJKP_NAMA
            ");
		return $query;
	}

	public function getTipeTenagaKerjaById($id){
		$query = $this->db->query("
            SELECT RJKTK_TIPE FROM REF_JENIS_KETENAGAKERJAAN
            WHERE RJKTK_ISAKTIF = '1' AND RJKTK_KODE = '$id'
            ");
		return $query->row_array();
	}

	public function getRefTenagaKerjaPegawai($mpg_kode){
		$query = $this->db->query("
		SELECT REF_JENIS_KETENAGAKERJAAN.* FROM REF_JENIS_KETENAGAKERJAAN
		INNER JOIN TRANS_KETENAGAKERJAAN ON TRANS_KETENAGAKERJAAN.REF_JNS_TNGKRJ_RJKTK_KODE = REF_JENIS_KETENAGAKERJAAN.RJKTK_KODE AND TKTK_ISAKTIF = '1'
		WHERE RJKTK_ISAKTIF = '1' AND MST_PEG_MPG_KODE = '$mpg_kode'
		ORDER BY NVL(TRANS_KETENAGAKERJAAN.TKTK_TGL_AKHIR, SYSDATE) DESC
		");
		return $query->row(0);
	}

	public function getAllKeteranganJabatan() {
		$query = $this->db->query("
            SELECT RJKSJ_KODE, RJKSJ_NAMA FROM REF_JENIS_KET_SK_JABATAN
            WHERE RJKSJ_ISAKTIF = '1'
            ORDER BY RJKSJ_NAMA
            ");
		return $query;
	}

	/* KETENAGAKERJAAN. */

	public function getAllJenisDokterSpesialis($key='') {
        $this->db->select('RPPS_KODE, TRIM(RPPS_NAMA) RPPS_NAMA');
        $this->db->from('REF_SPESIALIS');
		$this->db->where('RPPS_ISAKTIF', '1');
		$this->db->like('REF_JNS_TNGKRJ_RJKTK_KODE', $key, 'none');
		$this->db->or_like('REF_JNS_TNGKRJ_RJKTK_KODE', '|'.$key.'|','both');
		$this->db->or_like('REF_JNS_TNGKRJ_RJKTK_KODE', $key.'|', 'after');
		$this->db->or_like('REF_JNS_TNGKRJ_RJKTK_KODE', '|'.$key, 'before');
		$this->db->order_by('RPPS_NAMA', 'ASC');
		$qry = $this->db->get();
        return $qry;
	}
	public function getAllJenisDokterSpesialis1() {
		$this->db->select('RPPS_KODE, TRIM(RPPS_NAMA) RPPS_NAMA');
		$this->db->from('REF_SPESIALIS');
		$this->db->where('RPPS_ISAKTIF', '1');
		$this->db->order_by('RPPS_NAMA', 'ASC');
		$qry = $this->db->get();
		return $qry;
	}

	public function getFileKetenagakerjaan($idTrans)
	{
		$this->db->select('TKTK_FILE');
		$query = $this->db->get_where('TRANS_KETENAGAKERJAAN', array('TKTK_ID'=>$idTrans));
		return $query->row_array();
		
	}

	public function getFileVerifKetenagakerjaan($idTrans)
	{
		$this->db->select('TKTK_FILE_VERIF');
		$query = $this->db->get_where('TRANS_KETENAGAKERJAAN', array('TKTK_ID'=>$idTrans));
		return $query->row_array();
	}

	public function insertDataKetenagakerjaan($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$noSk = $params['noSkKetenagakerjaan'];
		$jenisKetenagakerjaan = $params['jenisKetenagakerjaan'];
		$tanggalDitetapkan = $params['tanggalDitetapkanKetenagakerjaan'];
		$gelarDepan = $params['gelarDepan'];
		$gelarBelakang = $params['gelarBelakang'];
		$userId = $this->session->userdata('userid');
		$jenisKonsultan = !empty($params['konsultanKetenagakerjaan']) ? $params['konsultanKetenagakerjaan'] : '';
		$tanggalAwal = $params['tanggalAwalKetenagakerjaan'];
		$tanggalAkhir = $params['tanggalAkhirKetenagakerjaan'];
		$tanggalRekomendasi = !empty($params['tanggalRekomendasiKetenagakerjaan']) ? $params['tanggalRekomendasiKetenagakerjaan'] : '';
		$inputNoSuratVerifKetenagakerjaan = !empty($params['inputNoSuratVerifKetenagakerjaan']) ? $params['inputNoSuratVerifKetenagakerjaan'] : '';
		$levelPerawatKetenagakerjaan = isset($params['levelPerawatKetenagakerjaan']) ? $params['levelPerawatKetenagakerjaan'] : '';
		$areaKeperawatanKetenagakerjaan = isset($params['areaKeperawatanKetenagakerjaan']) ? $params['areaKeperawatanKetenagakerjaan'] : '';
		$KFKKetenagakerjaan = isset($params['KFKKetenagakerjaan']) ? $params['KFKKetenagakerjaan'] : '';
		$statusRemunKetenagakerjaan = isset($params['statusRemunKetenagakerjaan']) ? $params['statusRemunKetenagakerjaan'] : '';

		$namaFile = $params['namaFile'];
		$namaFileVerif = $params['namaFileVerif'];
		$namaFileKredensial = $params['namaFileKredensial'];

		$jenisDokterSpesialisSpkDokterKetenagakerjaan = !empty($params['jenisDokterSpesialisSpkDokterKetenagakerjaan'])?$params['jenisDokterSpesialisSpkDokterKetenagakerjaan']:'';
		// if($jenisDokterSpesialisSpkDokterKetenagakerjaan != '03' && $jenisDokterSpesialisSpkDokterKetenagakerjaan != '04' && $jenisDokterSpesialisSpkDokterKetenagakerjaan != '23' && 
		// $jenisDokterSpesialisSpkDokterKetenagakerjaan != '32' && $jenisDokterSpesialisSpkDokterKetenagakerjaan != '02' && $jenisDokterSpesialisSpkDokterKetenagakerjaan != '01'){
		// 	$jenisDokterSpesialisSpkDokterKetenagakerjaan = '';
		// }

		$kodeSmfSpkDokterKetenagakerjaan = !empty($params['kodeSmfSpkDokterKetenagakerjaan'])?$params['kodeSmfSpkDokterKetenagakerjaan']:'';
		$kodeSubSmfSpkDokterKetenagakerjaan = !empty($params['kodeSubSmfSpkDokterKetenagakerjaan'])?$params['kodeSubSmfSpkDokterKetenagakerjaan']:'';
		$noKompetensiKetenagakerjaan = !empty($params['noKompetensiKetenagakerjaan'])?$params['noKompetensiKetenagakerjaan']:'';
//		$isAktif = $params['statusAktifKetenagakerjaan'];

		 $sql = "SELECT to_char(max(TKTK_TGL_AWAL), 'MM-DD-YYYY') AS TKTK_TGL_AWAL FROM TRANS_KETENAGAKERJAAN WHERE MST_PEG_MPG_KODE = '$kodePegawai'";
		 $query = $this->db->query($sql);
		 $tglTKTKTerakhir = $query->row_array();

		
		//dinonaktifkan atas permintaan SA pak amir
		// untuk kepentingan membuat TKTK yang aktif boleh lebih dari satu. =>
		$isNew = false;
		$isAktif = '0';
		//echo '<pre>'; var_dump($tglTKTKTerakhir); echo '</pre>'; die();
		if(!empty($tglTKTKTerakhir)){
			$tglTKTKTerakhir = $tglTKTKTerakhir['TKTK_TGL_AWAL'];
			$tglTKTKTerakhirstrtotime = strtotime($tglTKTKTerakhir);
			
			$expTanggalAwal = explode('-', $tanggalAwal);
			$tanggalAwalmdy = $expTanggalAwal[2].'-'.$expTanggalAwal[1].'-'.$expTanggalAwal[0];
			$tanggalAwalstrtotime = strtotime($tanggalAwalmdy);

			$expTanggaAkhir = explode('-', $tanggalAkhir);
			$tanggalAkhirmdy = $expTanggaAkhir[2].'-'.$expTanggaAkhir[1].'-'.$expTanggaAkhir[0];
			$tanggalAkhirstrtotime = strtotime($tanggalAkhirmdy);
			
			if(
				($tanggalAwalstrtotime >= $tglTKTKTerakhirstrtotime) 
				OR 
				(($tanggalAwalstrtotime < $tglTKTKTerakhirstrtotime) AND $tanggalAkhirstrtotime > $tglTKTKTerakhirstrtotime)
			){
				$isNew = true;
				$isAktif = '1';
			}
		}
		$this->db->trans_begin();
		//dinonaktifkan atas permintaan SA pak amir
		// untuk kepentingan membuat TKTK yang aktif boleh lebih dari satu. =>
		if($isNew){
			$this->db->query("UPDATE TRANS_KETENAGAKERJAAN
			SET TKTK_TGL_AKHIR = TO_DATE('$tanggalAwal','DD-MM-YYYY')-1
			WHERE TKTK_ID = (SELECT TKTK_ID FROM TRANS_KETENAGAKERJAAN
								WHERE TKTK_ISAKTIF = '1' AND MST_PEG_MPG_KODE = '$kodePegawai' AND TKTK_TGL_AWAL =
								(SELECT MAX(TKTK_TGL_AWAL)
									FROM TRANS_KETENAGAKERJAAN TK
									WHERE MST_PEG_MPG_KODE = '$kodePegawai'
								)
							)
			");
		}

		$nextValSc = $this->ora_get_sequence('SC_TRANS_KETENAGAKERJAAN');
		$this->db->set('TKTK_ID', $nextValSc, FALSE);
		$this->db->set('MST_PEG_MPG_KODE', $kodePegawai);
		$this->db->set('REF_JNS_TNGKRJ_RJKTK_KODE', $jenisKetenagakerjaan);
		$this->db->set('TKTK_NO_SK', $noSk);
		$this->db->set('TKTK_GELAR_DEPAN', $gelarDepan);
		$this->db->set('TKTK_GELAR_BELAKANG', $gelarBelakang);
		$this->db->set('TKTK_ISAKTIF', $isAktif);
		$this->db->set('TKTK_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TKTK_USERUPDATE', $userId);
		$this->db->set('REF_JNS_KONS_RJKONS_KODE', $jenisKonsultan);

		if($namaFile != ''){
			$this->db->set('TKTK_FILE', $namaFile);
		}

		if($namaFileVerif != ''){
			$this->db->set('TKTK_FILE_VERIF', $namaFileVerif);
		}

		if($namaFileKredensial != ''){
			$this->db->set('TKTK_FILE_KREDENSIAL', $namaFileKredensial);
		}
		
		$this->db->set('TKTK_NO_SURAT_VERIF', $inputNoSuratVerifKetenagakerjaan);

		if($params['tipePegawaiByInputJenisTK'] == '1' AND $jenisDokterSpesialisSpkDokterKetenagakerjaan != '' ){
			$this->db->set('REF_SPESIALIS_RPPS_KODE', $jenisDokterSpesialisSpkDokterKetenagakerjaan);
		}
		if($params['tipePegawaiByInputJenisTK'] == '1' AND $kodeSmfSpkDokterKetenagakerjaan != '' ){
			$this->db->set('MST_SMF_MSMF_KODE', $kodeSmfSpkDokterKetenagakerjaan);
		}
		if($params['tipePegawaiByInputJenisTK'] == '1' AND $kodeSubSmfSpkDokterKetenagakerjaan != '' ){
			$this->db->set('MST_SUB_SMF_MSSMF_KODE', $kodeSubSmfSpkDokterKetenagakerjaan);
		}
		if($params['tipePegawaiByInputJenisTK'] == '1' AND $noKompetensiKetenagakerjaan != '' ){
			$this->db->set('TKTK_NO_KOMPETENSI', $noKompetensiKetenagakerjaan);
		}

		if( ($params['tipePegawaiByInputJenisTK'] == '3' || $params['tipePegawaiByInputJenisTK'] == '4') AND $levelPerawatKetenagakerjaan != '' ){
			$this->db->set('REF_LVL_PK_PERAWAT_RLPKP_KODE', $levelPerawatKetenagakerjaan);
		}
		if( ($params['tipePegawaiByInputJenisTK'] == '3' || $params['tipePegawaiByInputJenisTK'] == '4') AND $areaKeperawatanKetenagakerjaan != '' ){
			$this->db->set('TKTK_MAKND_KODE', $areaKeperawatanKetenagakerjaan);
		}
		if(($params['tipePegawaiByInputJenisTK'] == '3' || $params['tipePegawaiByInputJenisTK'] == '4') AND $KFKKetenagakerjaan != '' ){
			$this->db->set('MST_KFK_MKFK_KODE', $KFKKetenagakerjaan);
		}
		
		if (!empty($tanggalDitetapkan)) {
			$this->db->set('TKTK_TGL_SK', "TO_DATE('$tanggalDitetapkan','DD-MM-YYYY')", FALSE);
		}
		if (!empty($tanggalAwal)) {
			$this->db->set('TKTK_TGL_AWAL', "TO_DATE('$tanggalAwal','DD-MM-YYYY')", FALSE);
		}
		if (!empty($tanggalAkhir)) {
			$this->db->set('TKTK_TGL_AKHIR', "TO_DATE('$tanggalAkhir','DD-MM-YYYY')", FALSE);
		}
		if ($tanggalRekomendasi != '') {
			$this->db->set('TKTK_TGL_SURAT_VERIF', "TO_DATE('$tanggalRekomendasi','DD-MM-YYYY')", FALSE);
		}
		else{
			$this->db->set('TKTK_TGL_SURAT_VERIF', '');
		}

		if($statusRemunKetenagakerjaan != ''){
			$this->db->set('TKTK_IS_HITUNG_REMUN', '1');
		}
		else{
			$this->db->set('TKTK_IS_HITUNG_REMUN', '0');
		}
		
		//dinonaktifkan atas permintaan SA pak amir
		// untuk kepentingan membuat TKTK yang aktif boleh lebih dari satu. =>
		$this->db->query("UPDATE TRANS_KETENAGAKERJAAN
		 					SET TKTK_ISAKTIF = '0'
							WHERE MST_PEG_MPG_KODE = '".$kodePegawai."'");

		$this->db->insert("TRANS_KETENAGAKERJAAN");
		$idTransKetenagakerjaan = $nextValSc;
		
		$this->db->select('RJKTK_MDUI_JENIS');
		$jenisMdui = $this->db->get_where('REF_JENIS_KETENAGAKERJAAN', array('RJKTK_KODE'=>$jenisKetenagakerjaan))->row()->RJKTK_MDUI_JENIS;
		
		if ($jenisMdui && ($jenisMdui == '1' || $jenisMdui == '2') && !empty($tanggalAwal)) {
			$tglAkhir = $tanggalAwal . ' ' . '23:59:59';
			$nTglAwal = $tanggalAwal . ' ' . '00:00:00';
			
			$q = $this->db->query("SELECT * FROM MAP_DOKTER_UNIT_INSTALASI
									WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
									AND MDUI_ISAKTIF = '1'
									AND MDUI_TGL_AKHIR >= TO_DATE('" . $tglAkhir . "', 'DD-MM-YYYY HH24:MI:SS') - 1");
			
			if ($q->result() > 0) {
				foreach ($q->result() as $row) {
					/** Update old active Map dokter unit instalasi */
					$this->db->set('MDUI_TGL_AKHIR', "TO_DATE('" . $tglAkhir . "', 'DD-MM-YYYY HH24:MI:SS') - 1", FALSE);
					if ($row->MDUI_JENIS != $jenisMdui) {
						$this->db->set('MDUI_ISAKTIF', false);
					}
					$this->db->where('MDUI_ID', $row->MDUI_ID);
					$this->db->update('MAP_DOKTER_UNIT_INSTALASI');
					
					/** Insert new Map dokter unit instalasi */
					$newId = $this->ora_get_sequence('SC_MAP_DOKTER_UNIT_INSTALASI');
					$this->db->set('MDUI_ID', $newId, FALSE);
					$this->db->set('MST_INSTALASI_MINS_KODE', $row->MST_INSTALASI_MINS_KODE);
					$this->db->set('MST_PEGAWAI_MPG_KODE', $row->MST_PEGAWAI_MPG_KODE);
					$this->db->set('MDUI_ISAKTIF', $row->MDUI_ISAKTIF);
					$this->db->set('MDUI_JENIS', $jenisMdui);
					$this->db->set('MDUI_TGL_AWAL', "TO_DATE('" . $nTglAwal . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
					$this->db->set('MDUI_TGL_AKHIR', "ADD_MONTHS(TO_DATE('" . $tglAkhir . "', 'DD-MM-YYYY HH24:MI:SS'), 60)", FALSE);
					$this->db->set('MDUI_USERUPDATE', $userId);
					$this->db->set('MDUI_LASTUPDATE', 'SYSDATE', FALSE);
					$this->db->insert('MAP_DOKTER_UNIT_INSTALASI');
				}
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

	public function updateDataKetenagakerjaan($params = array()) {
		
		$idTrans = $params['hiddenIdTransKetenagakerjaan'];
		$tanggalAwalLama = $params['hiddenTanggalAwalKetenagakerjaanLama'];
		$kodePegawai = $params['kodePegawai'];
		$noSk = $params['noSkKetenagakerjaan'];
		$jenisKetenagakerjaan = $params['jenisKetenagakerjaan'];
		$tanggalDitetapkan = $params['tanggalDitetapkanKetenagakerjaan'];
		$gelarDepan = $params['gelarDepan'];
		$gelarBelakang = $params['gelarBelakang'];
		$userId = $this->session->userdata('userid');
		$jenisKonsultan = !empty($params['konsultanKetenagakerjaan']) ? $params['konsultanKetenagakerjaan'] : '';
		$tanggalAwal = $params['tanggalAwalKetenagakerjaan'];
		$tanggalAkhir = $params['tanggalAkhirKetenagakerjaan'];
		$tanggalRekomendasi = !empty($params['tanggalRekomendasiKetenagakerjaan']) ? $params['tanggalRekomendasiKetenagakerjaan'] : '';
		$inputNoSuratVerifKetenagakerjaan = !empty($params['inputNoSuratVerifKetenagakerjaan']) ? $params['inputNoSuratVerifKetenagakerjaan'] : '';
		$namaFile = $params['namaFile'];
		$namaFileVerif = $params['namaFileVerif'];
		$namaFileKredensial = $params['namaFileKredensial'];
		$levelPerawatKetenagakerjaan = isset($params['levelPerawatKetenagakerjaan']) ? $params['levelPerawatKetenagakerjaan'] : '';
		$areaKeperawatanKetenagakerjaan = isset($params['areaKeperawatanKetenagakerjaan']) ? $params['areaKeperawatanKetenagakerjaan'] : '';
		$KFKKetenagakerjaan = isset($params['KFKKetenagakerjaan']) ? $params['KFKKetenagakerjaan'] : '';
		$statusRemunKetenagakerjaan = isset($params['statusRemunKetenagakerjaan']) ? $params['statusRemunKetenagakerjaan'] : '';		

		$jenisDokterSpesialisSpkDokterKetenagakerjaan = !empty($params['jenisDokterSpesialisSpkDokterKetenagakerjaan'])?$params['jenisDokterSpesialisSpkDokterKetenagakerjaan']:'';

		$kodeSmfSpkDokterKetenagakerjaan = !empty($params['kodeSmfSpkDokterKetenagakerjaan'])?$params['kodeSmfSpkDokterKetenagakerjaan']:'';
		$kodeSubSmfSpkDokterKetenagakerjaan = !empty($params['kodeSubSmfSpkDokterKetenagakerjaan'])?$params['kodeSubSmfSpkDokterKetenagakerjaan']:'';
		$noKompetensiKetenagakerjaan = !empty($params['noKompetensiKetenagakerjaan'])?$params['noKompetensiKetenagakerjaan']:'';

		$isAktif = $params['statusAktifKetenagakerjaan'];

		$columns = array();

		if (!empty($tanggalDitetapkan)) {
			$columns[] = "TKTK_TGL_SK = TO_DATE('$tanggalDitetapkan','DD-MM-YYYY')";
		}
		if (!empty($tanggalAwal)) {
			$columns[] = "TKTK_TGL_AWAL = TO_DATE('$tanggalAwal','DD-MM-YYYY')";
		}
		if (!empty($tanggalAkhir)) {
			$columns[] = "TKTK_TGL_AKHIR = TO_DATE('$tanggalAkhir','DD-MM-YYYY')";
		}
		if ($tanggalRekomendasi != '') {
			$columns[] = "TKTK_TGL_SURAT_VERIF = TO_DATE('$tanggalRekomendasi','DD-MM-YYYY')";
		}
		else{
			$columns[] = "TKTK_TGL_SURAT_VERIF = ''";
		}

		$addStr = "";
		if($namaFile != ''){
			$addStr .= ", TKTK_FILE = '$namaFile'";
		}
		if ($namaFileVerif != '') {
			$addStr .= ", TKTK_FILE_VERIF = '$namaFileVerif'";
		}
		if ($namaFileKredensial != '') {
			$addStr .= ", TKTK_FILE_KREDENSIAL = '$namaFileKredensial'";
		}
		if($inputNoSuratVerifKetenagakerjaan != ''){
			$addStr .= ", TKTK_NO_SURAT_VERIF = '$inputNoSuratVerifKetenagakerjaan'";	
		}
		if($statusRemunKetenagakerjaan != ''){
			$addStr .= ", TKTK_IS_HITUNG_REMUN = '1'";
		}
		else{
			$addStr .= ", TKTK_IS_HITUNG_REMUN = '0'";
		}
		if (!empty($columns)) {
			$addStr .= ", " . implode(",", $columns);
		}

		$addStr .= ", REF_SPESIALIS_RPPS_KODE = '$jenisDokterSpesialisSpkDokterKetenagakerjaan'";
		// if($params['tipePegawaiByInputJenisTK'] == '1' AND $kodeSmfSpkDokterKetenagakerjaan != '' ){
		// 	$addStr .= ", MST_SMF_MSMF_KODE = '$kodeSmfSpkDokterKetenagakerjaan'";
		// }
		// if($params['tipePegawaiByInputJenisTK'] == '1' AND $kodeSubSmfSpkDokterKetenagakerjaan != '' ){
		// 	$addStr .= ", MST_SUB_SMF_MSSMF_KODE = '$kodeSubSmfSpkDokterKetenagakerjaan'";
		// }
		if($params['tipePegawaiByInputJenisTK'] == '1' AND $noKompetensiKetenagakerjaan != '' ){
			$addStr .= ", TKTK_NO_KOMPETENSI = '$noKompetensiKetenagakerjaan'";
		}

		if(($params['tipePegawaiByInputJenisTK'] == '3' || $params['tipePegawaiByInputJenisTK'] == '4') AND $levelPerawatKetenagakerjaan != '' ){
			$addStr .= ", REF_LVL_PK_PERAWAT_RLPKP_KODE = '$levelPerawatKetenagakerjaan'";
		}
		if( ($params['tipePegawaiByInputJenisTK'] == '3' || $params['tipePegawaiByInputJenisTK'] == '4')){
			$addStr .= ", TKTK_MAKND_KODE = '$areaKeperawatanKetenagakerjaan'";
			$addStr .= ", MST_KFK_MKFK_KODE = '$KFKKetenagakerjaan'";
		}
		if(($params['tipePegawaiByInputJenisTK'] == '3' || $params['tipePegawaiByInputJenisTK'] == '4') AND $KFKKetenagakerjaan != '' ){
			
		}
		
		$this->db->trans_begin();

		$query = $this->db->query("
            UPDATE TRANS_KETENAGAKERJAAN
            SET 
                MST_PEG_MPG_KODE = '$kodePegawai'
                ,REF_JNS_TNGKRJ_RJKTK_KODE = '$jenisKetenagakerjaan'
                ,TKTK_NO_SK = '$noSk'
                ,TKTK_GELAR_DEPAN = '$gelarDepan'
                ,TKTK_GELAR_BELAKANG = '$gelarBelakang'
                ,TKTK_LASTUPDATE = SYSDATE
                ,TKTK_USERUPDATE = '$userId'
                ,TKTK_ISAKTIF = '$isAktif'
                ,MST_SMF_MSMF_KODE = '$kodeSmfSpkDokterKetenagakerjaan'
				,MST_SUB_SMF_MSSMF_KODE = '$kodeSubSmfSpkDokterKetenagakerjaan'
                ,REF_JNS_KONS_RJKONS_KODE = '$jenisKonsultan'
                $addStr
            WHERE TKTK_ID = '$idTrans'
            ");
		
		if (!empty($tanggalAwal) && !empty($tanggalAwalLama)) {
			$this->db->select('RJKTK_MDUI_JENIS');
			$jenisMdui = $this->db->get_where('REF_JENIS_KETENAGAKERJAAN', array('RJKTK_KODE'=>$jenisKetenagakerjaan))->row()->RJKTK_MDUI_JENIS;
			
			if ($jenisMdui && ($jenisMdui == '1' || $jenisMdui == '2')) {
				$tglAkhirlama = $tanggalAwalLama . ' ' . '23:59:59';
				$tglAkhir = $tanggalAwal . ' ' . '23:59:59';
				$nTglAwal = $tanggalAwal . ' ' . '00:00:00';
				
				$this->db->query("UPDATE MAP_DOKTER_UNIT_INSTALASI
									SET MDUI_TGL_AKHIR = TO_DATE('" . $tglAkhir . "', 'DD-MM-YYYY HH24:MI:SS') - 1
									WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
									AND MDUI_ISAKTIF = '1'
									AND MDUI_TGL_AKHIR = TO_DATE('" . $tglAkhirlama . "', 'DD-MM-YYYY HH24:MI:SS') - 1");
			
				$this->db->query("UPDATE MAP_DOKTER_UNIT_INSTALASI
								SET MDUI_TGL_AWAL = TO_DATE('" . $nTglAwal . "', 'DD-MM-YYYY HH24:MI:SS')
									,MDUI_TGL_AKHIR = ADD_MONTHS(TO_DATE('" . $tglAkhir . "', 'DD-MM-YYYY HH24:MI:SS'), 60)
									,MDUI_JENIS = $jenisMdui
								WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
								AND MDUI_ISAKTIF = '1'
								AND MDUI_TGL_AWAL = TO_DATE('" . $tanggalAwalLama . "', 'DD-MM-YYYY HH24:MI:SS')");
			}
		}
		
		
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return $query;
		}
		
	}
	
	public function getMapDokterInstalasi($kodePegawai) {
		$q1 = $this->db->query("SELECT tk.TKTK_ID
								FROM TRANS_KETENAGAKERJAAN tk
								JOIN REF_JENIS_KETENAGAKERJAAN rjk ON rjk.RJKTK_KODE = tk.REF_JNS_TNGKRJ_RJKTK_KODE AND rjk.REF_KEL_PPA_RKPPA_KODE = '2'
								WHERE tk.MST_PEG_MPG_KODE = '$kodePegawai'");
		
		if ($q1->num_rows() > 0) {
			$q = $this->db->query("SELECT mdui.MDUI_ID FROM MAP_DOKTER_UNIT_INSTALASI mdui
									JOIN TRANS_KETENAGAKERJAAN tk ON mdui.MST_PEGAWAI_MPG_KODE = tk.MST_PEG_MPG_KODE
    																AND mdui.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
											WHERE mdui.MDUI_ISAKTIF = '1'
											AND mdui.MDUI_TGL_AKHIR >= TRUNC(SYSDATE)");
			if ($q->num_rows() > 0) {
				return true;
			} else {
				return false;
			}
		} else {
			return true;
		}
		
	}

	public function updateGelarMstPegawai($kodePegawai, $gelarDepan, $gelarBelakang, $kode_smf, $kode_sub_smf)
	{
		$query = $this->db->query("
            UPDATE MST_PEGAWAI
            SET 
                MPG_GELAR_DEPAN = '$gelarDepan'
                ,MPG_GELAR_BELAKANG = '$gelarBelakang'
                ,MST_SMF_MSMF_KODE = '$kode_smf'
                ,MST_SUB_SMF_MSSMF_KODE =  '$kode_sub_smf'
            WHERE MPG_KODE = '$kodePegawai'
            ");
		return $query;
	}

	public function getDataHistoryKetenagakerjaan($kodePegawai) {
		$sql = "
			SELECT TK.TKTK_ID
				,TK.MST_PEG_MPG_KODE
				,TK.REF_JNS_TNGKRJ_RJKTK_KODE
				,RJK.RJKTK_NAMA
				,RJK.RJKTK_TIPE
				,TK.TKTK_MAKND_KODE
				,TK.MST_KFK_MKFK_KODE
				,TK.REF_LVL_PK_PERAWAT_RLPKP_KODE 
				,TK.TKTK_NO_SK
				,TO_CHAR(TK.TKTK_TGL_SK, 'DD-MM-YYYY') AS TKTK_TGL_SK
				,TK.TKTK_GELAR_DEPAN
				,TK.TKTK_GELAR_BELAKANG
				,TK.REF_JNS_KONS_RJKONS_KODE
				,RJKONS.RJKONS_NAMA
				,TO_CHAR(TK.TKTK_TGL_AWAL, 'DD-MM-YYYY') AS TKTK_TGL_AWAL
				,TO_CHAR(TK.TKTK_TGL_AWAL, 'YYYY-MM-DD') AS TKTK_TGL_AWAL_ORDER
				,TO_CHAR(TK.TKTK_TGL_AKHIR, 'DD-MM-YYYY') AS TKTK_TGL_AKHIR
				,TK.REF_SPESIALIS_RPPS_KODE AS SPESIALIS_KODE
				,RPPS.RPPS_NAMA AS SPESIALIS_TEXT
				,TK.MST_SMF_MSMF_KODE AS SMF_KODE
				,MS.MSMF_NAMA AS SMF_TEXT
				,TK.MST_SUB_SMF_MSSMF_KODE AS SUB_SMF_KODE
				,MSUBS.MSSMF_NAMA AS SUB_SMF_TEXT
				,TK.TKTK_NO_SURAT_VERIF AS NO_SURAT_VERIF
				,TK.TKTK_NO_KOMPETENSI AS NO_KOMPETENSI
				,TK.TKTK_ISAKTIF AS STATUS_AKTIF
				,TO_CHAR(TK.TKTK_TGL_SURAT_VERIF, 'DD-MM-YYYY') AS TKTK_TGL_SURAT_VERIF
				,CASE WHEN TK.TKTK_TGL_AKHIR > ADD_MONTHS(SYSDATE, -1) THEN '1' ELSE '0' END AS IS_HAPUS
				,CASE WHEN TK.TKTK_IS_HITUNG_REMUN = 1 THEN '1' ELSE '0' END AS STATUS_REMUN
			FROM TRANS_KETENAGAKERJAAN TK
			LEFT JOIN MST_SUB_SMF MSUBS ON MSUBS.MSSMF_KODE = TK.MST_SUB_SMF_MSSMF_KODE
			LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = TK.MST_SMF_MSMF_KODE
			LEFT JOIN REF_SPESIALIS RPPS ON RPPS.RPPS_KODE = TK.REF_SPESIALIS_RPPS_KODE
			LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON TK.REF_JNS_TNGKRJ_RJKTK_KODE = RJK.RJKTK_KODE
			LEFT JOIN REF_JENIS_KONSULEN RJKONS ON TK.REF_JNS_KONS_RJKONS_KODE = RJKONS.RJKONS_KODE
			WHERE MST_PEG_MPG_KODE = '$kodePegawai'
			-- AND TK.TKTK_TGL_AWAL IS NOT NULL
			ORDER BY TK.TKTK_TGL_SK DESC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function getKredensialPenggantiSPK($kode_pegawai, $tgl_awal_spk = '')
	{
		$where = " WHERE TKREDP.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'";
		if($tgl_awal_spk != ''){
			$where .= " AND TKREDP.TKREDP_TGL_REKOMENDASI > TO_DATE('".$tgl_awal_spk."', 'DD-MM-YYYY') ";
		}

		$sql = "SELECT
				TKREDP.TKREDP_ID AS ID_KREDENSIAL
				,TKREDP.TKREDP_NO_REKOMENDASI AS NO_REKOMENDASI
				,TO_CHAR(TKREDP.TKREDP_TGL_REKOMENDASI, 'DD-MM-YYYY') AS TGL_REKOMENDASI 
				FROM TRANS_KREDENSIAL_PEGAWAI TKREDP
				$where
				ORDER BY TKREDP.TKREDP_TGL_REKOMENDASI DESC";
		$query = $this->db->query($sql);
		return $query->row_array();
	}

	public function getSPKBayangan($kode_pegawai)
	{
			$sql = "SELECT * 
					FROM TRANS_KETENAGAKERJAAN 
					WHERE MST_PEG_MPG_KODE = '".$kode_pegawai."'
					AND TKTK_TGL_SK IS NULL
					AND TKTK_TGL_AWAL IS NULL
					AND TKTK_TGL_AKHIR IS NULL";
			$query = $this->db->query($sql);
			$result = $query->row_array();
			return $result;
	}

	public function getDataKredensialByTglAwalSPK($mpg_kode, $tgl_awal_current, $tgl_awal_min_1 = '')
	{
		$result = array();
		if($tgl_awal_current != ''){
			$tgl_awal_current = explode('-' ,$tgl_awal_current);
			$tgl_awal_current_YMD = $tgl_awal_current[2].'-'.$tgl_awal_current[1].'-'.$tgl_awal_current[0];
			$where = "WHERE MST_PEGAWAI_MPG_KODE ='".$mpg_kode."'";
			$where .= " AND TKREDP.TKREDP_TGL_REKOMENDASI < TO_DATE('".$tgl_awal_current_YMD."', 'YYYY-MM-DD')"; 

			if($tgl_awal_min_1 != ''){
				$tgl_awal_min_1 = explode('-' ,$tgl_awal_min_1);
				$tgl_awal_min_1_YMD = $tgl_awal_min_1[2].'-'.$tgl_awal_min_1[1].'-'.$tgl_awal_min_1[0];
				$where .= " AND TKREDP.TKREDP_TGL_REKOMENDASI > TO_DATE('".$tgl_awal_min_1_YMD."','YYYY-MM-DD')";
			}

			$sql = "SELECT TKREDP.TKREDP_ID AS ID_KREDENSIAL
					,TKREDP.TKREDP_NO_REKOMENDASI AS NO_REKOMENDASI
					,TO_CHAR(TKREDP.TKREDP_TGL_REKOMENDASI, 'DD-MM-YYYY') AS TGL_REKOMENDASI
					FROM TRANS_KREDENSIAL_PEGAWAI TKREDP
					$where";

			$query = $this->db->query($sql);
			$result = $query->row_array();
		}
		return $result;
	}

	public function getListKewenangan($q, $kodePegawai='', $TKTK_ID='', $REF_JNS_TNGKRJ_RJKTK_KODE = '')
	{
		$where = '';
		if($REF_JNS_TNGKRJ_RJKTK_KODE AND $REF_JNS_TNGKRJ_RJKTK_KODE != ''){
			$where = ' AND REF_JNS_TNGKRJ_RJKTK_KODE = '.$REF_JNS_TNGKRJ_RJKTK_KODE.' ';
		}

		$sql = 'SELECT MKPP_KODE "id"
					,MKPP_NAMA "text"
					,MKPP_KETERANGAN "keterangan"
					,MST_PRODUK_MPRO_KODE "kodeProduk"
				FROM MST_KEWENANGAN_PROFESI_PEG
				WHERE UPPER(MKPP_NAMA) LIKE UPPER(\'%'.$q.'%\')
					AND MKPP_ISAKTIF = \'1\'
					'.$where;
		$query = $this->db->query($sql);



		return $query->result_array();
	}

	public function listKewenanganSelect2Multiple($kodePegawai='', $TKTK_ID='')
	{
		$sql = "SELECT 
				TKPP.MST_KEWNGAN_KLINIS_MKPP_KODE \"id\", 
				MKPP.MKPP_NAMA \"text\" 
				FROM TRANS_KEWENANGAN_PROFESI_PEG TKPP 
				LEFT JOIN MST_KEWENANGAN_PROFESI_PEG MKPP ON MKPP.MKPP_KODE = TKPP.MST_KEWNGAN_KLINIS_MKPP_KODE
				WHERE TKPP.MST_PEGAWAI_MPG_KODE = '".$kodePegawai."'
				AND TKPP.TRANS_KETNGKRJAAN_TKTK_ID = '".$TKTK_ID."'
				AND TKPP.TKPPEG_ISAKTIF = '1'";

		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function simpanTransKewenangan($userId, $kodePegawai, $idTransKetenagakerjaan, $kewenangan)
	{
		$data = array();

		$this->db->trans_begin();
		$this->db->where('MST_PEGAWAI_MPG_KODE', $kodePegawai);
		$this->db->where('TRANS_KETNGKRJAAN_TKTK_ID', $idTransKetenagakerjaan);
		$this->db->where('TKPPEG_ISAKTIF', '1');
		$this->db->update('TRANS_KEWENANGAN_PROFESI_PEG', array('TKPPEG_ISAKTIF'=>'0'));

		if(!$kewenangan){
			$kewenangan =array();
		}
		foreach ($kewenangan as $key => $value) {
			$temp_nextval = $this->db->query('SELECT SC_TRANS_KEWENANGAN_PROFESI.nextval FROM DUAL');
						$nextval = $temp_nextval->result_array();
						$TKPPEG_ID = $nextval[0]['NEXTVAL'];
			$data[] = array('TKPPEG_ID'=>$TKPPEG_ID,
							'MST_PEGAWAI_MPG_KODE'=>$kodePegawai,
							'TRANS_KETNGKRJAAN_TKTK_ID'=>$idTransKetenagakerjaan,
							'MST_KEWNGAN_KLINIS_MKPP_KODE'=>$value,
							'TKPPEG_ISAKTIF'=>'1',
							'TKPPEG_INSERTDATE'=>date('d-M-Y'), /*oracle use d-M-Y*/
							'TKPPEG_USERINSERT'=>$userId,
							'TKPPEG_LASTUPDATE'=>date('d-M-Y'),
							'TKPPEG_USERUPDATE'=>$userId
			);
		}
		$isSuccess = true;
		if(!empty($data)){
			try {
				$this->db->insert_batch('TRANS_KEWENANGAN_PROFESI_PEG', $data);	
			} catch (Exception $e) {
				$isSuccess = false;
			}
			
		}
		if ($this->db->trans_status() === TRUE AND $isSuccess) {
			$this->db->trans_commit();
			return 'true';
		} else {
			$this->db->trans_rollback();
			return 'false';
		}
	}

	public function nonAktifkanTransKewenangan($user, $kodePegawai, $idTransKetenagakerjaan, $kewenangan )
	{
		if($kewenangan){
			$where = array('MST_PEGAWAI_MPG_KODE'=>$kodePegawai,
				'TRANS_KETNGKRJAAN_TKTK_ID'=>$idTransKetenagakerjaan,
				);
			foreach ($kewenangan as $key => $value) {
				$where['TKPPEG_ID']= $value;

				$this->db->set('TKPPEG_ISAKTIF', '0');
				$this->db->set('TKPPEG_LASTUPDATE', 'SYSDATE', FALSE);
				$this->db->set('TKPPEG_USERUPDATE', $user);
				
				$this->db->where($where);
				$this->db->update('TRANS_KEWENANGAN_PROFESI_PEG'); 
			}
			return true;
		}
		else{
			return false;
		}
	}
	

	public function getMpNama($MPRO_KODE)
	{
		$this->db->select('MPRO_NAMA');
		$query = $this->db->get_where('MST_PRODUK', array('MPRO_KODE'=>$MPRO_KODE,
														'MPRO_ISAKTIF'=>'1'));
		$result = $query->row();
		$nama_produk = 'data tidak ditemukan.';
		if(!empty($result)){
			$nama_produk = $result->MPRO_NAMA;
		}
		return $nama_produk;
	}

	public function getTransKewenangan($kodePegawai, $idTransKetenagakerjaan)
	{
		$sql = 'SELECT TKPPEG.TKPPEG_ID
					,TKPPEG.MST_KEWNGAN_KLINIS_MKPP_KODE
					,MKPP.MKPP_NAMA
					,MKPP.MKPP_KETERANGAN
				FROM TRANS_KEWENANGAN_PROFESI_PEG TKPPEG 
				JOIN MST_KEWENANGAN_PROFESI_PEG MKPP ON MKPP.MKPP_KODE = TKPPEG.MST_KEWNGAN_KLINIS_MKPP_KODE
				WHERE TKPPEG.TRANS_KETNGKRJAAN_TKTK_ID = \''.$idTransKetenagakerjaan.'\' AND TKPPEG.MST_PEGAWAI_MPG_KODE = \''.$kodePegawai.'\' AND TKPPEG.TKPPEG_ISAKTIF = \'1\' AND MKPP.MKPP_ISAKTIF = \'1\'';
		$query = $this->db->query($sql);
		return $query->result_array();
	}	

	public function duplikatTglDitetetapkanKetenagakerjaan($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$tanggalDitetapkanKetenagakerjaan = $params['tanggalDitetapkanKetenagakerjaan'];
		$jenisKetenagakerjaan = $params['jenisKetenagakerjaan'];
		
		$query = $this->db->query("
            SELECT TKTK_ID 
            FROM 
                TRANS_KETENAGAKERJAAN
            WHERE 
                MST_PEG_MPG_KODE = '$kodePegawai'
                AND TRUNC(TKTK_TGL_SK) = TO_DATE('$tanggalDitetapkanKetenagakerjaan', 'DD-MM-YYYY')
                AND REF_JNS_TNGKRJ_RJKTK_KODE = '$jenisKetenagakerjaan'
                AND TKTK_ISAKTIF = '1'
            ");
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function dbTglKetenagakerjaanBeririsan($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$tanggalAwalKetenagakerjaan = $params['tanggalAwalKetenagakerjaan'];
		$tanggalAkhirKetenagakerjaan = $params['tanggalAkhirKetenagakerjaan'];
		$hiddenIdTransKetenagakerjaan = $params['hiddenIdTransKetenagakerjaan'];

		$addWhere = "";
		if (!empty($hiddenIdTransKetenagakerjaan)) {
			$addWhere .= " AND TKTK_ID != '$hiddenIdTransKetenagakerjaan'";
		}

		// cari data yang beririsan yang bukan data yang terakhir -- atas permintaan mb yeni 14 september 2017
		$query = $this->db->query("
            SELECT TKTK_ID 
            FROM 
                TRANS_KETENAGAKERJAAN
            WHERE 
                MST_PEG_MPG_KODE = '$kodePegawai'
                AND TRUNC(TKTK_TGL_AWAL) <= TO_DATE('$tanggalAkhirKetenagakerjaan', 'DD-MM-YYYY') AND TRUNC(TKTK_TGL_AKHIR) >= TO_DATE('$tanggalAwalKetenagakerjaan', 'DD-MM-YYYY')
				$addWhere
            ");
		if ($query->num_rows() > 0) {

			//awalnya menggunakan MAX(TKTK_ID) tapi ada yang input mundur 
			$getMaxId = $this->db->query("
				SELECT TKTK_ID AS MAX_TKTK_ID
				FROM 
					TRANS_KETENAGAKERJAAN
				WHERE 
					MST_PEG_MPG_KODE = '$kodePegawai'
				AND TKTK_TGL_AKHIR = (SELECT MAX(TKTK_TGL_AKHIR) FROM TRANS_KETENAGAKERJAAN WHERE 
					MST_PEG_MPG_KODE = '$kodePegawai')
			");

			// cek apakah data yg beririsan adl data terakhir? jika ya, set status beririsan -> FALSE
			if ($getMaxId->num_rows() > 0) {
				$maxId = $getMaxId->row()->MAX_TKTK_ID;

				foreach ($query->result() as $row) {
					if ($row->TKTK_ID == $maxId) {
						return FALSE;
					}
				}
			}

			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function isExistRefJenisTK($params)
	{
		$kodePegawai = $params['kodePegawai'];
		$tanggalAwalKetenagakerjaan = $params['tanggalAwalKetenagakerjaan'];
		$tanggalAkhirKetenagakerjaan = $params['tanggalAkhirKetenagakerjaan'];
		$hiddenIdTransKetenagakerjaan = $params['hiddenIdTransKetenagakerjaan'];
		$jenisKetenagakerjaan = $params['jenisKetenagakerjaan'];
		$sql = "SELECT 
				REF_JNS_TNGKRJ_RJKTK_KODE
				FROM TRANS_KETENAGAKERJAAN 
				WHERE REF_JNS_TNGKRJ_RJKTK_KODE = '$jenisKetenagakerjaan'
				AND TKTK_ISAKTIF = '1'
				AND TRUNC(TKTK_TGL_AWAL) <= TO_DATE('$tanggalAkhirKetenagakerjaan', 'DD-MM-YYYY') AND TRUNC(TKTK_TGL_AKHIR) >= TO_DATE('$tanggalAwalKetenagakerjaan', 'DD-MM-YYYY')
				AND TKTK_ID != '$hiddenIdTransKetenagakerjaan'
				AND MST_PEG_MPG_KODE = '$kodePegawai'
				";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	/* SIP DOKTER. */

	public function addSipDokter($params = array()) {
		$kodePegawai = trim($params['kodePegawai']);
		$noSk = trim($params['noSkSipDokter']);
		$tglDitetapkan = $params['tanggalDitetapkanSipDokter'];
		$tglAwalBerlaku = $params['tanggalAwalBerlakuSipDokter'];
		$tglAkhirBerlaku = $params['tanggalAkhirBerlakuSipDokter'];
		$spesialis = trim($params['jenisDokterSpesialis']);
		$noSuratVerif = !empty($params['noSuratVerif']) ? $params['noSuratVerif'] : '';
		$ksm = !empty($params['kodeSmf']) ? trim($params['kodeSmf']): '';
		$status = '0';
		if (!empty($params['statusAktifSipDokter'])) {
			$status = '1';
		}
		$namaFileSip = $params['namaFileSip'];
		$namaFileVerifSip = $params['namaFileVerifSip'];
		$subKsm = !empty($params['kodeSubSmf']) ? $params['kodeSubSmf'] : '';

		$result['status'] = FALSE;

		$arrParams = array(
			'kodePegawai' => $kodePegawai,
			'tglAwal' => $tglAwalBerlaku,
			'tglAkhir' => $tglAkhirBerlaku
		);
		// validasi dimatikan: permintaan pihak SDM tgl: 02-04-2018
		//		if (!$this->inRangeTanggalSipDokter($arrParams)) {

		$this->db->trans_begin();

		// nonaktifkan SIP lain
		if($status == '1'){
			$this->nonaktifkanAllSip($params);
		}
		// Insert new master dokter spesialis.
		$nextValSc = $this->ora_get_sequence('SC_TRANS_SIP_DOKTER');
		$this->db->set('TSD_ID', $nextValSc, FALSE);
		$this->db->set('TSD_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TSD_USERUPDATE', $this->session->userdata('userid'), TRUE);
		$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai, TRUE);
		$this->db->set('REF_SPESIALIS_RPPS_KODE', $spesialis, TRUE);
		$this->db->set('TSD_NOSK', $noSk, TRUE);
		$this->db->set('TSD_TGLSK', "TO_DATE('" . $tglDitetapkan . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TSD_TGL_AWAL', "TO_DATE('" . $tglAwalBerlaku . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TSD_TGL_AKHIR', "TO_DATE('" . $tglAkhirBerlaku . " 23:59:59', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('MST_SMF_MSMF_KODE', $ksm);
		$this->db->set('MST_SUB_SMF_MSSMF_KODE', $subKsm);
		$this->db->set('TSD_IS_AKTIF', $status);
		$this->db->set('TSD_FILE', $namaFileSip);
		$this->db->set('TSD_FILE_VERIF', $namaFileVerifSip);

		if($params['is_auto_verif_data_sdm']){
			$this->db->set('TSD_ISVERIF_DATA_SDM', '1');
			$this->db->set('TSD_TGL_VERIF_DATA', 'SYSDATE', FALSE);
			$this->db->set('TSD_USER_VERIF_DATE', $this->session->userdata('userid'), TRUE);
		}
		else{
			$this->db->set('TSD_ISVERIF_DATA_SDM', '0');
		}

		$this->db->set('TSD_NO_SURAT_VERIF', $noSuratVerif);
		$this->db->insert('TRANS_SIP_DOKTER');

		// update smf in mst_pegawai
		$this->db->query("
        UPDATE MST_PEGAWAI 
			SET MST_SMF_MSMF_KODE = '$ksm',
				MST_SUB_SMF_MSSMF_KODE = '$subKsm'
        WHERE MPG_KODE = '$kodePegawai'
                AND MPG_ISAKTIF = '1'
        ");

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			$result['status'] = 1;
			$result['msg'] = 'Data SK SIP Pegawai berhasil disimpan.';
		} else {
			$this->db->trans_rollback();

			if ($this->db->_error_number() == 1) {
				$result['msg'] = 'Data sudah terdapat di database. Spesialisasi yang dipilih tidak boleh sama. ';
			} else {
				$result['msg'] = 'Terjadi kesalahan pada saat proses data di database. ';
			}
		}
		//		} else {
		//			$result['msg'] = "<b>Data tidak disimpan.</b> Tanggal SIP dokter tidak diperbolehkan ada yang beririsan/berpotongan!";
		//		}

		return $result;
	}

	public function updateSipDokter($params = array()) {
		$kodePegawai = trim($params['kodePegawai']);
		$noSk = trim($params['noSkSipDokter']);
		$tglDitetapkan = $params['tanggalDitetapkanSipDokter'];
		$tglAwalBerlaku = $params['tanggalAwalBerlakuSipDokter'];
		$tglAkhirBerlaku = $params['tanggalAkhirBerlakuSipDokter'];
		$spesialis = trim($params['jenisDokterSpesialis']);
		$noSuratVerif = !empty($params['noSuratVerif']) ? $params['noSuratVerif'] : '';
		$ksm = !empty($params['kodeSmf']) ? trim($params['kodeSmf']): '';
		$namaFileVerifSip = $params['namaFileVerifSip'];
		$status = '0';
		if (!empty($params['statusAktifSipDokter'])) {
			$status = '1';
		}
		$namaFileSip = $params['namaFileSip'];
		$subKsm = !empty($params['kodeSubSmf']) ? $params['kodeSubSmf'] : '';
		$idTrans = $params['idTransSipDokter'];

		$result['status'] = FALSE;

		$lastRecord = $this->isLastRecord($idTrans, $kodePegawai);
		// if ($lastRecord) {
		//$lastrecord (hanya boleh ubah data yang terakhir) dimatikan atas permintaan mas sigit sdm
		//2020-04-23
			$arrParams = array(
				'kodePegawai' => $kodePegawai,
				'tglAwal' => $tglAwalBerlaku,
				'tglAkhir' => $tglAkhirBerlaku,
				'idTrans' => $idTrans
			);
			// validasi dimatikan: permintaan pihak SDM tgl: 02-04-2018
			//			if (!$this->inRangeTanggalSipDokter($arrParams)) {
			$this->db->trans_begin();

			$this->db->set('TSD_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->set('TSD_USERUPDATE', $this->session->userdata('userid'), TRUE);
			$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai, TRUE);
			$this->db->set('REF_SPESIALIS_RPPS_KODE', $spesialis, TRUE);
			$this->db->set('TSD_NOSK', $noSk, TRUE);
			$this->db->set('TSD_TGLSK', "TO_DATE('" . $tglDitetapkan . "', 'DD-MM-YYYY')", FALSE);
			$this->db->set('TSD_TGL_AWAL', "TO_DATE('" . $tglAwalBerlaku . "', 'DD-MM-YYYY')", FALSE);
			$this->db->set('TSD_TGL_AKHIR', "TO_DATE('" . $tglAkhirBerlaku . " 23:59:59', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			$this->db->set('MST_SMF_MSMF_KODE', $ksm);
			$this->db->set('MST_SUB_SMF_MSSMF_KODE', $subKsm);
			$this->db->set('TSD_IS_AKTIF', $status);
			$this->db->set('TSD_ISVERIF_DATA_SDM', '1');
			$this->db->set('TSD_TGL_VERIF_DATA', 'SYSDATE', FALSE);
			$this->db->set('TSD_USER_VERIF_DATE', $this->session->userdata('userid'), TRUE);

			if (!empty($namaFileSip)) {
				$this->db->set('TSD_FILE', $namaFileSip);
			}
			if (!empty($namaFileVerifSip)) {
				$this->db->set('TSD_FILE_VERIF', $namaFileVerifSip);
			}
			$this->db->set('TSD_NO_SURAT_VERIF', $noSuratVerif);
			$this->db->where('TSD_ID', $idTrans);
			$this->db->update('TRANS_SIP_DOKTER');


			// update smf in mst_pegawai
			//$lastrecord (hanya boleh ubah data yang terakhir) dimatikan atas permintaan mas sigit sdm
			//2020-04-23
			//yg di update MST_PEGAWAI jika data terakhir
			//2022-01-27
			//diubah lagi bukan yg data terakhir tapi jika sip baru tersebut aktif
			if($status == '1'){
				$this->db->query("
                UPDATE MST_PEGAWAI 
					SET MST_SMF_MSMF_KODE = '$ksm',
						MST_SUB_SMF_MSSMF_KODE = '$subKsm'
                WHERE MPG_KODE = '$kodePegawai'
                        AND MPG_ISAKTIF = '1'
                ");
			}

			if ($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				$result['status'] = 1;
				$result['msg'] = 'Update SIP Dokter Berhasil.';
			} else {
				$this->db->trans_rollback();

				if ($this->db->_error_number() == 1) {
					$result['msg'] = 'Data sudah terdapat di database. Spesialisasi yang dipilih tidak boleh sama. ';
				} else {
					$result['msg'] = 'Terjadi kesalahan pada saat proses data di database. ';
				}
			}
			//			} else {
			//				$result['msg'] = "<b>Data tidak disimpan.</b> Tanggal SIP dokter tidak diperbolehkan ada yang beririsan/berpotongan!";
			//
		//$lastrecord (hanya boleh ubah data yang terakhir) dimatikan atas permintaan mas sigit sdm
		//2020-04-23			}
		// } else {

		// 	$result['msg'] = 'Update tidak dapat dilakukan. Data yang boleh diubah hanya data terbaru.';
		// }

		return $result;
	}

	public function addSipDokterViaDIP($params = array()) {
		$kodePegawai = trim($params['kodePegawai']);
		$noSk = trim($params['noSkSipDokterViaDIP']);
		$tglDitetapkan = $params['tanggalDitetapkanSipDokterViaDIP'];
		$tglAwalBerlaku = $params['tanggalAwalBerlakuSipDokterViaDIP'];
		$tglAkhirBerlaku = $params['tanggalAkhirBerlakuSipDokterViaDIP'];
		$spesialis = trim($params['jenisDokterSpesialisViaDIP']);
		$ksm = trim($params['kodeSmfViaDIP']);
		$status = '0';
		if (!empty($params['statusAktifSipDokterViaDIP'])) {
			$status = '1';
		}
		$namaFileSip = $params['namaFileSipViaDIP'];
		$namaFileVerifSip = $params['namaFileVerifSipViaDIP'];

		if($namaFileSip != ''){
			$this->db->set('TSD_FILE', $namaFileSip);
		}
		if($namaFileVerifSip != ''){
			$this->db->set('TSD_FILE_VERIF', $namaFileVerifSip);
		}

		$subKsm = !empty($params['kodeSubSmfViaDIP']) ? $params['kodeSubSmfViaDIP'] : '';

		$result['status'] = FALSE;

		$arrParams = array(
			'kodePegawai' => $kodePegawai,
			'tglAwal' => $tglAwalBerlaku,
			'tglAkhir' => $tglAkhirBerlaku
		);
// validasi dimatikan: permintaan pihak SDM tgl: 02-04-2018
//		if (!$this->inRangeTanggalSipDokter($arrParams)) {

			$this->db->trans_begin();

			// nonaktifkan SIP lain
			$this->nonaktifkanAllSip($params);

			// Insert new master dokter spesialis.
			$nextValSc = $this->ora_get_sequence('SC_TRANS_SIP_DOKTER');
			$this->db->set('TSD_ID', $nextValSc, FALSE);
			$this->db->set('TSD_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->set('TSD_USERUPDATE', $this->session->userdata('userid'), TRUE);
			$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai, TRUE);
			$this->db->set('REF_SPESIALIS_RPPS_KODE', $spesialis, TRUE);
			$this->db->set('TSD_NOSK', $noSk, TRUE);
			$this->db->set('TSD_TGLSK', "TO_DATE('" . $tglDitetapkan . "', 'DD-MM-YYYY')", FALSE);
			$this->db->set('TSD_TGL_AWAL', "TO_DATE('" . $tglAwalBerlaku . "', 'DD-MM-YYYY')", FALSE);
			$this->db->set('TSD_TGL_AKHIR', "TO_DATE('" . $tglAkhirBerlaku . " 23:59:59', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			$this->db->set('MST_SMF_MSMF_KODE', $ksm);
			$this->db->set('MST_SUB_SMF_MSSMF_KODE', $subKsm);
			$this->db->set('TSD_IS_AKTIF', $status);
			$this->db->insert('TRANS_SIP_DOKTER');

			// update smf in mst_pegawai
			$this->db->query("
                        UPDATE MST_PEGAWAI 
							SET MST_SMF_MSMF_KODE = '$ksm',
								MST_SUB_SMF_MSSMF_KODE = '$subKsm'
                        WHERE MPG_KODE = '$kodePegawai'
                                AND MPG_ISAKTIF = '1'
                        ");

			if ($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				$result['status'] = 1;
				$result['msg'] = 'Data SK SIP Pegawai berhasil disimpan.';
			} else {
				$this->db->trans_rollback();

				if ($this->db->_error_number() == 1) {
					$result['msg'] = 'Data sudah terdapat di database. Spesialisasi yang dipilih tidak boleh sama. ';
				} else {
					$result['msg'] = 'Terjadi kesalahan pada saat proses data di database. ';
				}
			}
//		} else {
//			$result['msg'] = "<b>Data tidak disimpan.</b> Tanggal SIP dokter tidak diperbolehkan ada yang beririsan/berpotongan!";
//		}

		return $result;
	}

	public function verifSipDokter($transId, $kodePegawai)
	{
		$this->db->trans_begin();
		$ret = array('status'=>false,
					 'msg'=>'Data tidak ditemukan. Silahkan refresh halaman dan coba lagi.');
		$this->db->select('MST_SMF_MSMF_KODE, MST_SUB_SMF_MSSMF_KODE,TSD_ISVERIF_DATA_SDM, TSD_TGL_VERIF_DATA, TSD_USER_VERIF_DATE');
		$getVerif = $this->db->get_where('TRANS_SIP_DOKTER', array('TSD_ID'=> $transId));
		$dataVerif = $getVerif->row_array();
		$userId = $this->session->userdata('userid');
		if(!empty($dataVerif)){
			if($dataVerif['TSD_ISVERIF_DATA_SDM'] == '0' ){

				$ksm = $dataVerif['MST_SMF_MSMF_KODE'];
				$subKsm = $dataVerif['MST_SUB_SMF_MSSMF_KODE'];

				$this->db->set("TSD_ISVERIF_DATA_SDM", "1");
				$this->db->set("TSD_TGL_VERIF_DATA", "SYSDATE", FALSE);
				$this->db->set("TSD_USER_VERIF_DATE", $userId );
				$this->db->where('TSD_ID', $transId);
				$statusUpdate = $this->db->update('TRANS_SIP_DOKTER');
				if($statusUpdate){

					$this->db->query("
                    UPDATE MST_PEGAWAI 
						SET MST_SMF_MSMF_KODE = '$ksm',
							MST_SUB_SMF_MSSMF_KODE = '$subKsm'
                    WHERE MPG_KODE = '$kodePegawai'
                            AND MPG_ISAKTIF = '1'
                    ");
					if ($this->db->trans_status() === TRUE) {
						$this->db->trans_commit();
						$ret['status'] = true;
						$ret['msg'] = "Berhasil Verifikasi.";
					}else{

						if ($this->db->_error_number() == 1) {
							$result['msg'] = 'Data sudah terdapat di database. Spesialisasi yang dipilih tidak boleh sama. ';
						} else {
							$result['msg'] = 'Terjadi kesalahan pada saat proses data di database. ';
						}

						$this->db->trans_rollback();
					}
				}
				else{
					$ret['status'] = false;
					$ret['msg'] = "Gagal Verifikasi.";	
				}
			}
			else{
				$ret = array('status'=>false,
					 'msg'=>'Data ini sudah diverifikasi sebelumnya.');
			}
		}
		return $ret;
	}


	public function updateSipDokterViaDIP($params = array()) {
		$kodePegawai = trim($params['kodePegawai']);
		$noSk = trim($params['noSkSipDokterViaDIP']);
		$tglDitetapkan = $params['tanggalDitetapkanSipDokterViaDIP'];
		$tglAwalBerlaku = $params['tanggalAwalBerlakuSipDokterViaDIP'];
		$tglAkhirBerlaku = $params['tanggalAkhirBerlakuSipDokterViaDIP'];
		$spesialis = trim($params['jenisDokterSpesialisViaDIP']);
		$ksm = trim($params['kodeSmfViaDIP']);
		$status = '0';
		if (!empty($params['statusAktifSipDokterViaDIP'])) {
			$status = '1';
		}
		$namaFileSip = $params['namaFileSipViaDIP'];
		$subKsm = !empty($params['kodeSubSmfViaDIP']) ? $params['kodeSubSmfViaDIP'] : '';
		$idTrans = $params['idTransSipDokterViaDIP'];

		$result['status'] = FALSE;

		$lastRecord = $this->isLastRecord($idTrans, $kodePegawai);
		if ($lastRecord) {

			$arrParams = array(
				'kodePegawai' => $kodePegawai,
				'tglAwal' => $tglAwalBerlaku,
				'tglAkhir' => $tglAkhirBerlaku,
				'idTrans' => $idTrans
			);
// validasi dimatikan: permintaan pihak SDM tgl: 02-04-2018
//			if (!$this->inRangeTanggalSipDokter($arrParams)) {
				$this->db->trans_begin();

				$this->db->set('TSD_LASTUPDATE', 'SYSDATE', FALSE);
				$this->db->set('TSD_USERUPDATE', $this->session->userdata('userid'), TRUE);
				$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai, TRUE);
				$this->db->set('REF_SPESIALIS_RPPS_KODE', $spesialis, TRUE);
				$this->db->set('TSD_NOSK', $noSk, TRUE);
				$this->db->set('TSD_TGLSK', "TO_DATE('" . $tglDitetapkan . "', 'DD-MM-YYYY')", FALSE);
				$this->db->set('TSD_TGL_AWAL', "TO_DATE('" . $tglAwalBerlaku . "', 'DD-MM-YYYY')", FALSE);
				$this->db->set('TSD_TGL_AKHIR', "TO_DATE('" . $tglAkhirBerlaku . " 23:59:59', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				$this->db->set('MST_SMF_MSMF_KODE', $ksm);
				$this->db->set('MST_SUB_SMF_MSSMF_KODE', $subKsm);
				$this->db->set('TSD_IS_AKTIF', $status);

				if (!empty($namaFileSip)) {
					$this->db->set('TSD_FILE', $namaFileSip);
				}
				if (!empty($namaFileVerifSip)) {
					$this->db->set('TSD_FILE_VERIF', $namaFileVerifSip);
				}
				$this->db->where('TSD_ID', $idTrans);
				$this->db->update('TRANS_SIP_DOKTER');


				// update smf in mst_pegawai
				$this->db->query("
                                UPDATE MST_PEGAWAI 
									SET MST_SMF_MSMF_KODE = '$ksm',
										MST_SUB_SMF_MSSMF_KODE = '$subKsm'
                                WHERE MPG_KODE = '$kodePegawai'
                                        AND MPG_ISAKTIF = '1'
                                ");


				if ($this->db->trans_status() === TRUE) {
					$this->db->trans_commit();
					$result['status'] = 1;
					$result['msg'] = 'Update SIP Dokter Berhasil.';
				} else {
					$this->db->trans_rollback();

					if ($this->db->_error_number() == 1) {
						$result['msg'] = 'Data sudah terdapat di database. Spesialisasi yang dipilih tidak boleh sama. ';
					} else {
						$result['msg'] = 'Terjadi kesalahan pada saat proses data di database. ';
					}
				}
//			} else {
//				$result['msg'] = "<b>Data tidak disimpan.</b> Tanggal SIP dokter tidak diperbolehkan ada yang beririsan/berpotongan!";
//			}
		} else {

			$result['msg'] = 'Update tidak dapat dilakukan. Data yang boleh diubah hanya data terbaru.';
		}

		return $result;
	}
	

	public function getDataHistorySipDokter($kodePegawai) {
		$query = $this->db->query("
		SELECT 
		    TSD.TSD_ID AS ID_TRANS,
		    TSD.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI,
		    TSD.REF_SPESIALIS_RPPS_KODE AS KODE_SPESIALIS,
		    --RS.RPPS_NAMA AS NAMA_SPESIALIS,
		    (
			CASE WHEN TSD.MST_SMF_MSMF_KODE IS NOT NULL
			    THEN RS.RPPS_NAMA
			    ELSE TK.RJKTK_NAMA
			END
		    ) NAMA_SPESIALIS,
		    TSD.MST_SMF_MSMF_KODE AS KODE_SMF,
		    SM.MSMF_NAMA AS NAMA_SMF,
		    TSD.TSD_NOSK AS NO_SK,
		    TO_CHAR(TSD.TSD_TGLSK, 'DD-MM-YYYY') AS TGL_SK,
		    TO_CHAR(TSD.TSD_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL,
		    TO_CHAR(TSD.TSD_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR,
		    NVL(TSD.TSD_IS_AKTIF,'0') AS STATUS_AKTIF,
		    CASE WHEN TSD.TSD_IS_AKTIF = '1' THEN 'Aktif' ELSE 'Tidak aktif' END LABEL_STATUS_AKTIF,
		    MSS.MSSMF_KODE AS KODE_SUB_SMF,
		    MSS.MSSMF_NAMA AS NAMA_SUB_SMF,
		    TSD_NO_SURAT_VERIF AS NO_SURAT_VERIF,
		    (
			CASE WHEN TSD.TSD_ISVERIF_DATA_SDM = '1'
				THEN 'true'
			ELSE
				'false'
			END
		    ) VERIF
		FROM TRANS_SIP_DOKTER TSD
		JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE
		LEFT JOIN REF_SPESIALIS RS ON RS.RPPS_KODE = TSD.REF_SPESIALIS_RPPS_KODE
		LEFT JOIN MST_SMF SM ON SM.MSMF_KODE = TSD.MST_SMF_MSMF_KODE
		LEFT JOIN MST_SUB_SMF MSS ON MSS.MSSMF_KODE = TSD.MST_SUB_SMF_MSSMF_KODE
		LEFT JOIN (
		    SELECT SUB_TK.*
			    ,RJK.*
			    ,ROW_NUMBER() OVER (PARTITION BY SUB_TK.MST_PEG_MPG_KODE ORDER BY SUB_TK.TKTK_TGL_AWAL DESC) RN
		    FROM TRANS_KETENAGAKERJAAN SUB_TK
		    LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = SUB_TK.REF_JNS_TNGKRJ_RJKTK_KODE
		) TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.RN = 1		
		WHERE TSD.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
		ORDER BY TSD.TSD_TGL_AWAL DESC
            ");

		return $query;
	}

	public function getDataSkKetenagakerjaanByParam($params = array())
	{
		$id = '';
		if (!empty($params['TKTK_ID'])) {
			$id = $params['TKTK_ID'];
		}

		$query = $this->db->query("
            SELECT TKTK_FILE FROM TRANS_KETENAGAKERJAAN WHERE TKTK_ID = ".$id."
            ");

		return $query->row_array();
	}
	public function getFileVerifKetenagakerjaanByParam($params = array())
	{
		$id = '';
		if (!empty($params['TKTK_ID'])) {
			$id = $params['TKTK_ID'];
		}

		$query = $this->db->query("
		SELECT TKTK_FILE_VERIF FROM TRANS_KETENAGAKERJAAN WHERE TKTK_ID = ".$id."
            ");

		return $query->row_array();
	}
	public function getFileKredensialKetenagakerjaanByParam($params = array())
	{
		$id = '';
		if (!empty($params['TKTK_ID'])) {
			$id = $params['TKTK_ID'];
		}

		$query = $this->db->query("
            SELECT TKTK_FILE_KREDENSIAL FROM TRANS_KETENAGAKERJAAN WHERE TKTK_ID = ".$id."
            ");

		return $query->row_array();
	}
	public function getDataSkPenugasanByParam($params = array()) {

		if (!empty($params['tup_id'])) {
			$id = $params['tup_id'];
		}

		$query = $this->db->query("
            SELECT * FROM TRANS_UNIT_PEGAWAI WHERE TUP_ID = ".$id."
            ");

		return $query->row_array();
	}

	public function getDataSipDokterByParams($params = array()) {

		if (!empty($params['idTrans'])) {
			$idTrans = $params['idTrans'];
			$conditions[] = "TSD.TSD_ID = '$idTrans'";
		}

		$where = '';
		if (!empty($conditions)) {
			$where .= "WHERE " . implode(" AND ", $conditions);
		}

		$query = $this->db->query("
			SELECT 
				TSD.TSD_ID AS ID_TRANS,
				TSD.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI,
				TSD.REF_SPESIALIS_RPPS_KODE AS KODE_SPESIALIS,
				RS.RPPS_NAMA AS NAMA_SPESIALIS,
				TSD.MST_SMF_MSMF_KODE AS KODE_SMF,
				SM.MSMF_NAMA AS NAMA_SMF,
				TSD.TSD_NOSK AS NO_SK,
				TO_CHAR(TSD.TSD_TGLSK, 'DD-MM-YYYY') AS TGL_SK,
				TO_CHAR(TSD.TSD_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL,
				TO_CHAR(TSD.TSD_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR,
				NVL(TSD.TSD_IS_AKTIF,'0') AS STATUS_AKTIF,
				CASE WHEN TSD.TSD_IS_AKTIF = '1' THEN 'Aktif' ELSE 'Tidak aktif' END LABEL_STATUS_AKTIF,
				TSD_FILE,
				TSD_FILE_VERIF,
				RJK.RJKTK_NAMA AS NAMA_JENIS_NAKER,
				TUP.NAMA_PEGAWAI,
				TUP.NAMA_UNIT,
				TUP.NAMA_PARENT_UNIT
			FROM TRANS_SIP_DOKTER TSD
			LEFT JOIN REF_SPESIALIS RS ON RS.RPPS_KODE = TSD.REF_SPESIALIS_RPPS_KODE
			LEFT JOIN MST_SMF SM ON SM.MSMF_KODE = TSD.MST_SMF_MSMF_KODE
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY TK.MST_PEG_MPG_KODE ORDER BY TK.TKTK_TGL_AWAL DESC) RN
					,TK.* 
				FROM TRANS_KETENAGAKERJAAN TK
				WHERE TK.TKTK_TGL_AWAL IS NOT NULL
			) TK ON TK.MST_PEG_MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE AND TK.RN = 1
			LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) AS RN
					,SUB_TUP.* 
					,SUB_MP.MPG_KODE AS KODE_PEGAWAI
					,SUB_MP.MPG_NAMA AS NAMA_PEGAWAI
					,SUB_MU	.MSU_NAMA AS NAMA_UNIT
					,PARENT_MU.MSU_NAMA AS NAMA_PARENT_UNIT
				FROM MST_PEGAWAI SUB_MP
				JOIN TRANS_UNIT_PEGAWAI SUB_TUP ON SUB_TUP.MST_PEGAWAI_MPG_KODE = SUB_MP.MPG_KODE
				LEFT JOIN MST_UNIT SUB_MU ON SUB_MU.MSU_KODE = SUB_TUP.MST_UNIT_MSU_KODE
				LEFT JOIN MST_UNIT PARENT_MU ON PARENT_MU.MSU_KODE = SUBSTR(SUB_TUP.MST_UNIT_MSU_KODE, 1, 4)
					WHERE SUB_MP.MPG_KODE = (SELECT DISTINCT SUB_TSD.MST_PEGAWAI_MPG_KODE FROM TRANS_SIP_DOKTER SUB_TSD WHERE SUB_TSD.TSD_ID = '{$idTrans}')
			) TUP ON TUP.MST_PEGAWAI_MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE AND TUP.RN = 1
			$where
			ORDER BY TSD.TSD_ID DESC
		");

		return $query;
	}
	public function getFileJabfung($params = array())
	{
		if (!empty($params['TJFPEG_ID'])) {
			$id = $params['TJFPEG_ID'];
		}

		$query = $this->db->query("
            SELECT TJFPEG_FILE as FILE_JABFUNG FROM TRANS_JAB_FUNGSIONAL_PEG WHERE TJFPEG_ID = ".$id."
            ");

		return $query->row_array();
	}
	public function getFileJabstruk($params = array())
	{
		if (!empty($params['TJSPEG_ID'])) {
			$id = $params['TJSPEG_ID'];
		}

		$query = $this->db->query("
            SELECT TJSPEG_FILE as TJSPEG_FILE FROM TRANS_JAB_STRUK_PEG WHERE TJSPEG_ID = '".$id."'
            ");

		return $query->row_array();
	}

	public function getFilePenghargaanPegawai($params = array())
	{
		if (!empty($params['TPENGP_ID'])) {
			$id = $params['TPENGP_ID'];
		}

		$query = $this->db->query("
            SELECT RJPENG_FILE as RJPENG_FILE FROM TRANS_PENGHARGAAN_PEGAWAI WHERE TPENGP_ID = '".$id."'
            ");

		return $query->row_array();
	}

	public function getFileIjinBelajar($params = array())
	{
		if (!empty($params['TPENPEG_ID'])) {
			$id = $params['TPENPEG_ID'];
		}

		$query = $this->db->query("
            SELECT TPENPEG_FILE_SURAT_TUGAS_IBEL as TPENPEG_FILE_SURAT_TUGAS_IBEL FROM TRANS_PENDIDIKAN_PEGAWAI WHERE TPENPEG_ID = '".$id."'
            ");

		return $query->row_array();
	}

	public function getFileUploadGelarPendidikan($params = array())
	{
		if (!empty($params['TPENPEG_ID'])) {
			$id = $params['TPENPEG_ID'];
		}

		$query = $this->db->query("
            SELECT TPENPEG_FILE_GELAR as TPENPEG_FILE_GELAR FROM TRANS_PENDIDIKAN_PEGAWAI WHERE TPENPEG_ID = '".$id."'
            ");

		return $query->row_array();
	}

	public function getFileIjazahName($params = array())
	{
		if (!empty($params['TPENPEG_ID'])) {
			$id = $params['TPENPEG_ID'];
		}

		$query = $this->db->query("
            SELECT TPENPEG_FILE as TPENPEG_FILE FROM TRANS_PENDIDIKAN_PEGAWAI WHERE TPENPEG_ID = '".$id."'
            ");

		return $query->row_array();
	}
	public function getFileVerifIjazahName($params = array())
	{
		if (!empty($params['TPENPEG_ID'])) {
			$id = $params['TPENPEG_ID'];
		}

		$query = $this->db->query("
            SELECT TPENPEG_FILE_VERIF as TPENPEG_FILE_VERIF FROM TRANS_PENDIDIKAN_PEGAWAI WHERE TPENPEG_ID = '".$id."'
            ");

		return $query->row_array();
	}

	public function getFileStatusBelajarRiwpen($params = array())
	{
		if (!empty($params['TPENPEG_ID'])) {
			$id = $params['TPENPEG_ID'];
		}

		$query = $this->db->query("
            SELECT TPENPEG_FILE_SURAT_TUGAS_IBEL as TPENPEG_FILE_SURAT_TUGAS_IBEL FROM TRANS_PENDIDIKAN_PEGAWAI WHERE TPENPEG_ID = '".$id."'
            ");

		return $query->row_array();
	}

	public function getFilePendidikanUploadGelar($params = array())
	{
		if (!empty($params['TPENPEG_ID'])) {
			$id = $params['TPENPEG_ID'];
		}

		$query = $this->db->query("
            SELECT TPENPEG_FILE_GELAR as TPENPEG_FILE_GELAR FROM TRANS_PENDIDIKAN_PEGAWAI WHERE TPENPEG_ID = '".$id."'
            ");

		return $query->row_array();
	}	

	/* CORP GRADE */

	function getAllRefCorpGrade() {
		$query = $this->db->query("
              SELECT RCG_KODE
                     ,RCG_NAMA
              FROM 
                     REF_CORPORATE_GRADE
              WHERE
                     RCG_ISAKTIF = '1'
                  ");
		return $query;
	}

	public function duplikatTglDitetetapkanCorpGrade($kodePegawai, $tgl) {
		$query = $this->db->query("
            SELECT TCGP_ID
            FROM 
                TRANS_CORP_GRADE_PEG
            WHERE 
                MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                AND TRUNC(TCGP_TGL_SK) = TO_DATE('$tgl', 'DD-MM-YYYY')
            ");

		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function getDataHistoryCorpGrade($kodePegawai) {
		$query = $this->db->query("
                  SELECT TCGP_ID
                     ,MST_PEGAWAI_MPG_KODE
                     ,REF_CORP_GRADE_RCG_KODE1
                     ,(SELECT DISTINCT RCG_NAMA
                            FROM REF_CORPORATE_GRADE
                            WHERE 
                                   RCG_KODE = REF_CORP_GRADE_RCG_KODE1
                            ) RCG_NAMA1
                     ,REF_CORP_GRADE_RCG_KODE2
                     ,(SELECT DISTINCT RCG_NAMA
                            FROM REF_CORPORATE_GRADE
                            WHERE 
                                   RCG_KODE = REF_CORP_GRADE_RCG_KODE2
                            ) RCG_NAMA2
                     ,REF_CORP_GRADE_RCG_KODE3
                     ,(SELECT DISTINCT RCG_NAMA
                            FROM REF_CORPORATE_GRADE
                            WHERE 
                                   RCG_KODE = REF_CORP_GRADE_RCG_KODE3
                            ) RCG_NAMA3
                     ,REF_CORP_GRADE_RCG_KODE4
                     ,(SELECT DISTINCT RCG_NAMA
                            FROM REF_CORPORATE_GRADE
                            WHERE 
                                   RCG_KODE = REF_CORP_GRADE_RCG_KODE4
                            ) RCG_NAMA4
                     ,TCGP_PROSENTASE_RCG1
                     ,TCGP_PROSENTASE_RCG2
                     ,TCGP_PROSENTASE_RCG3
                     ,TCGP_PROSENTASE_RCG4
                     ,TO_CHAR(TCGP_TGL_SK, 'DD-MM-YYYY') AS TCGP_TGL_SK
                     ,TCGP_NO_SK
                     ,TCGP_VALUE_GRADE1
                     ,TCGP_VALUE_GRADE2
                     ,TCGP_VALUE_GRADE3
                     ,TCGP_VALUE_GRADE4
                     ,TCGP_VALUE_GRADE_PELAYANAN   
                     ,TCGP_ISAKTIF 
                     ,TCGP_FIELD_P1_DIPAKAI
					 ,TCGP_FIELD_TPP_DIPAKAI 
					 ,TCGP_IS_FIXED_COST1
					 ,TCGP_IS_FIXED_COST2
					 ,TCGP_IS_FIXED_COST3
					 ,TCGP_IS_FIXED_COST4 
					 ,CASE WHEN TCGP_IS_FIXED_COST1 = '1' THEN 'YA' ELSE 'TIDAK' END AS TCGP_IS_FIXED_COST_TEXT1
					 ,CASE WHEN TCGP_IS_FIXED_COST2 = '1' THEN 'YA' ELSE 'TIDAK' END AS TCGP_IS_FIXED_COST_TEXT2
					 ,CASE WHEN TCGP_IS_FIXED_COST3 = '1' THEN 'YA' ELSE 'TIDAK' END AS TCGP_IS_FIXED_COST_TEXT3
					 ,CASE WHEN TCGP_IS_FIXED_COST4 = '1' THEN 'YA' ELSE 'TIDAK' END AS TCGP_IS_FIXED_COST_TEXT4               
                  FROM TRANS_CORP_GRADE_PEG
                  WHERE
					 MST_PEGAWAI_MPG_KODE = '$kodePegawai'
					 ORDER BY to_date(TCGP_TGL_SK,'DD-MM-YYYY') DESC
                  ");
		return $query;
	}

	function insertDataCorpGrade($kodePegawai, $noSk, $tanggalDitetapkan, $grade1, $grade2, $grade3, $grade4, $persentaseGrade1, $persentaseGrade2, $persentaseGrade3, $persentaseGrade4, $nilaiGrade1, $nilaiGrade2, $nilaiGrade3, $nilaiGrade4, $nilaiJabatanPelayanan, $radioP1DipakaiCorpGrade, $radioTppDipakaiCorpGrade, $statusAktifCorpGrade, $userId, $isFixCost1, $isFixCost2, $isFixCost3, $isFixCost4) {
		if($isFixCost1 != '1'){
			$isFixCost1 = '0';
		}
		if($isFixCost2 != '1'){
			$isFixCost2 = '0';
		}
		if($isFixCost3 != '1'){
			$isFixCost3 = '0';
		}
		if($isFixCost4 != '1'){
			$isFixCost4 = '0';
		}

		$this->db->trans_begin();

		$this->db->query("
            UPDATE TRANS_CORP_GRADE_PEG
            SET TCGP_ISAKTIF = '0'
            WHERE TCGP_ID = (
                            SELECT MAX(TCGP_ID)
                            FROM TRANS_CORP_GRADE_PEG
                            WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                            )
            ");

		$this->db->query("
            INSERT 
                INTO TRANS_CORP_GRADE_PEG(
                    TCGP_ID
                    ,MST_PEGAWAI_MPG_KODE
                    ,REF_CORP_GRADE_RCG_KODE1
                    ,REF_CORP_GRADE_RCG_KODE2
                    ,REF_CORP_GRADE_RCG_KODE3
                    ,REF_CORP_GRADE_RCG_KODE4
                    ,TCGP_PROSENTASE_RCG1
                    ,TCGP_PROSENTASE_RCG2
                    ,TCGP_PROSENTASE_RCG3
                    ,TCGP_PROSENTASE_RCG4
                    ,TCGP_TGL_SK
                    ,TCGP_NO_SK
                    ,TCGP_VALUE_GRADE1
                    ,TCGP_VALUE_GRADE2
                    ,TCGP_VALUE_GRADE3
                    ,TCGP_VALUE_GRADE4
                    ,TCGP_ISAKTIF
                    ,TCGP_LASTUPDATE
                    ,TCGP_USERUPDATE
                    ,TCGP_VALUE_GRADE_PELAYANAN
                    ,TCGP_FIELD_P1_DIPAKAI
					,TCGP_FIELD_TPP_DIPAKAI
					,TCGP_IS_FIXED_COST1
					,TCGP_IS_FIXED_COST2
					,TCGP_IS_FIXED_COST3
					,TCGP_IS_FIXED_COST4
                ) 
                VALUES (
                    SC_TRANS_CORP_GRADE_PEG.NEXTVAL
                    ,'$kodePegawai'
                    ,'$grade1'
                    ,'$grade2'
                    ,'$grade3'
                    ,'$grade4'
                    ,'$persentaseGrade1'
                    ,'$persentaseGrade2'
                    ,'$persentaseGrade3'
                    ,'$persentaseGrade4'
                    ,TO_DATE('$tanggalDitetapkan','DD-MM-YYYY')
                    ,'$noSk'
                    ,'$nilaiGrade1'
                    ,'$nilaiGrade2'
                    ,'$nilaiGrade3'
                    ,'$nilaiGrade4'
                    ,'$statusAktifCorpGrade'
                    ,SYSDATE
                    ,'$userId'
                    ,'$nilaiJabatanPelayanan'
                    ,'$radioP1DipakaiCorpGrade'
					,'$radioTppDipakaiCorpGrade'
					,'$isFixCost1'
					,'$isFixCost2'
					,'$isFixCost3'
					,'$isFixCost4'
                )
            ");

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function updateDataCorpGrade($idTrans, $kodePegawai, $noSk, $tanggalDitetapkan, $grade1, $grade2, $grade3, $grade4, $persentaseGrade1, $persentaseGrade2, $persentaseGrade3, $persentaseGrade4, $nilaiGrade1, $nilaiGrade2, $nilaiGrade3, $nilaiGrade4, $nilaiJabatanPelayanan, $radioP1DipakaiCorpGrade, $radioTppDipakaiCorpGrade, $statusAktifCorpGrade, $userId, $isFixCost1, $isFixCost2, $isFixCost3, $isFixCost4) {

		if($isFixCost1 != '1'){
			$isFixCost1 = '0';
		}
		if($isFixCost2 != '1'){
			$isFixCost2 = '0';
		}
		if($isFixCost3 != '1'){
			$isFixCost3 = '0';
		}
		if($isFixCost4 != '1'){
			$isFixCost4 = '0';
		}

		$query = $this->db->query("
            UPDATE TRANS_CORP_GRADE_PEG
            SET 
                MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                ,REF_CORP_GRADE_RCG_KODE1 = '$grade1'
                ,REF_CORP_GRADE_RCG_KODE2 = '$grade2'
                ,REF_CORP_GRADE_RCG_KODE3 = '$grade3'
                ,REF_CORP_GRADE_RCG_KODE4 = '$grade4'
                ,TCGP_PROSENTASE_RCG1 = '$persentaseGrade1'
                ,TCGP_PROSENTASE_RCG2 = '$persentaseGrade2'
                ,TCGP_PROSENTASE_RCG3 = '$persentaseGrade3'
                ,TCGP_PROSENTASE_RCG4 = '$persentaseGrade4'
                ,TCGP_TGL_SK = TO_DATE('$tanggalDitetapkan','DD-MM-YYYY')
                ,TCGP_NO_SK = '$noSk'
                ,TCGP_LASTUPDATE = SYSDATE
                ,TCGP_USERUPDATE = '$userId'
                ,TCGP_VALUE_GRADE1 = '$nilaiGrade1'
                ,TCGP_VALUE_GRADE2 = '$nilaiGrade2'
                ,TCGP_VALUE_GRADE3 = '$nilaiGrade3'
                ,TCGP_VALUE_GRADE4 = '$nilaiGrade4'
                ,TCGP_VALUE_GRADE_PELAYANAN = '$nilaiJabatanPelayanan'
                ,TCGP_ISAKTIF = '$statusAktifCorpGrade'
                ,TCGP_FIELD_P1_DIPAKAI = '$radioP1DipakaiCorpGrade'
				,TCGP_FIELD_TPP_DIPAKAI = '$radioTppDipakaiCorpGrade'
				,TCGP_IS_FIXED_COST1 = '$isFixCost1'
				,TCGP_IS_FIXED_COST2 = '$isFixCost2'
				,TCGP_IS_FIXED_COST3 = '$isFixCost3'
				,TCGP_IS_FIXED_COST4 = '$isFixCost4'
            WHERE TCGP_ID = '$idTrans'
            ");

		return $query;
	}

	public function getAllRefJenisJabatanFungsional($param_where = '') {
		if($param_where == ''){
			$where = "WHERE
                            RJJABF_ISAKTIF = '1'
                            AND NVL(RJJABF_STATUS_JABATAN,0) = '1'";
		}
		else{
			$where = $param_where;
		}

		$query = $this->db->query("
                     SELECT RJJABF_KODE
                            ,RJJABF_NAMA
                     FROM REF_JENIS_JAB_FUNGSIONAL ".$where);

		return $query;
	}

	public function getAllRefJenisJabatanFungsionalKemenkes() {
		$query = $this->db->query("
                     SELECT RJJABF_KODE
                            ,RJJABF_NAMA
                     FROM REF_JENIS_JAB_FUNGSIONAL
                     WHERE
                            RJJABF_ISAKTIF = '1'
                            AND NVL(RJJABF_STATUS_JABATAN,0) = '2'
                  ");

		return $query;
	}

	public function getJabFungByRJJABF($RJJABF_JENIS_JABATAN)
	{
		$this->db->select('RJJABF_KODE, RJJABF_NAMA');
		$this->db->where('RJJABF_JENIS_JABATAN',$RJJABF_JENIS_JABATAN);
		$query = $this->db->get('REF_JENIS_JAB_FUNGSIONAL');
		return $query->result_array();
	}

	public function listMstUnitJabFungsional($q)
	{
		$sql = "SELECT MSU_KODE, MSU_NAMA FROM MST_UNIT WHERE MSU_ISAKTIF = '1' AND UPPER(MSU_NAMA) LIKE UPPER('%".$q."%')";
		$query = $this->db->query($sql);
		return $query->result_array(); 
	}

	public function listJenisJabatanFungsional($q, $kategoriJabatanJabFungsional)
	{
		$sql = "SELECT RJJABF_KODE, RJJABF_NAMA
		FROM REF_JENIS_JAB_FUNGSIONAL
		WHERE UPPER(RJJABF_NAMA) LIKE UPPER('%".$q."%')
		AND RJJABF_JENIS_JABATAN = '".$kategoriJabatanJabFungsional."'
		AND RJJABF_ISAKTIF = '1'";
		$query = $this->db->query($sql);
		return $query->result_array();
	}


	public function saveTransJabFungsional($postData = array()) {
		$frm = $postData;
		$kodePegawai = $frm['kodePegawai'];

		$userId = $this->session->userdata('userid');

		$isPltJabFungsional = $postData['isPltJabFungsional'];

		$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai);
		
		if(isset($frm['lingkupJabFungsional']) && $frm['lingkupJabFungsional'] == '1') {
		    $this->db->set('TJFPEG_IS_JAB_LUAR_RS', '1');
		    $this->db->set('TJFPEG_NAMA_JABATAN_LUAR', $frm['namaManualJenisJabatanFungsional']);
		    $this->db->set('TJFPEG_UNIT_LUAR', $frm['namaManualSatkerJabatanFungsional']);
		    
		    // reset jabatan internal columns
		    $this->db->set('REF_JN_JB_FNG_RJJABF_KOD', '');
		} else {
		    $this->db->set('TJFPEG_IS_JAB_LUAR_RS', '0');
		    $this->db->set('REF_JN_JB_FNG_RJJABF_KOD', $frm['jenisJabatanFungsional']);
		    
		    // reset jabatan ekstenal columns
		    $this->db->set('TJFPEG_NAMA_JABATAN_LUAR', '');
		    $this->db->set('TJFPEG_UNIT_LUAR', '');
		}
		$this->db->set('TJFPEG_IS_PLT', $isPltJabFungsional);
		$this->db->set('TJFPEG_NO_SK', $frm['NoSKJabFungsional']);
		$this->db->set('TJFPEG_TANGGAL_SK', "TO_DATE('" . $frm['tanggalDitetapkanJabFungsional'] . "', 'DD-MM-YYYY')", FALSE);
		if($frm['tanggalSKMulaiJabFungsional'] != ''){	
			$this->db->set('TJFPEG_TGL_SKMULAI', "TO_DATE('" . $frm['tanggalSKMulaiJabFungsional'] . "', 'DD-MM-YYYY')", FALSE);
		}
		$this->db->set('TJFPEG_TGL_SKSELESAI', "TO_DATE('" . $frm['tanggalSKSelesaiJabFungsional'] . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('MST_UNIT_MSU_KODE', $frm['unitJabFungsional']);
		$this->db->set('TJFPEG_ISAKTIF', $frm['statusAktifJabFungsional']);
		$this->db->set('TJFPEG_LASTUPDATE', "SYSDATE", FALSE);
		$this->db->set('TJFPEG_USERUPDATE', $userId);
		$this->db->set('REF_JENIS_KET_SK_JAB_RJKSJ_KOD', $frm['keteranganJabatanJabFungsional']);
		if(!empty($frm['namaFile'])){
			$this->db->set('TJFPEG_FILE', $frm['namaFile']);
		}

		$this->db->trans_begin();
		if ($frm['hiddenAksiJabFungsional'] == 'update') {
			$this->db->where('TJFPEG_ID', $frm['hiddenIdTransJabFungsional']);
			$this->db->update('TRANS_JAB_FUNGSIONAL_PEG');
		} else {
			$this->db->set('TJFPEG_ID', 'SC_TRANS_JAB_FUNGSIONAL_PEG.NEXTVAL', FALSE);
			$this->db->insert('TRANS_JAB_FUNGSIONAL_PEG');
		}

		// jabatan lingkup internal RS
		if(isset($frm['lingkupJabFungsional']) && $frm['lingkupJabFungsional'] == '0') {
			if(!empty($frm['jenisJabatanFungsional'])) {
				$jenisJabatanFungsional = $frm['jenisJabatanFungsional'];

				$this->db->where("RJJF.RJJABF_KODE",$jenisJabatanFungsional);
				$this->db->where("RJJF.RJJABF_ISAKTIF",'1');
				$dataJenisJabatanFungsional = $this->db->get("REF_JENIS_JAB_FUNGSIONAL RJJF");

				if($dataJenisJabatanFungsional->num_rows() > 0) {
					$rowJenisJabatanFungsional = $dataJenisJabatanFungsional->row();

					// RJJABF_KATEGORI_JAB: '"1"=Kepala/Koordinator, "2"= PJ, "3"= Staff, "4"=Kasub/sub koordinator';
					if($rowJenisJabatanFungsional->RJJABF_KATEGORI_JAB == '1' && isset($frm['statusAktifJabFungsional']) && $frm['statusAktifJabFungsional'] == '1') {
						$this->db->set("MST_PEGAWAI_MPG_KODE", $kodePegawai);
						$this->db->set("MST_PEGAWAI_MPG_KODE_TT_CUTI", $kodePegawai);
						$this->db->set("MSU_LASTUPDATE", 'SYSDATE', FALSE);
						$this->db->set("MSU_USERUPDATE", $userId);

						$unitJabFungsional = $frm['unitJabFungsional'];
						$this->db->where("MSU_KODE", $unitJabFungsional);
						$this->db->where("MSU_ISAKTIF", '1');
						$this->db->update("MST_UNIT MU");

					}
				}
			}
		}

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	public function getDataHistoryJabFungsional($kodePegawai) {
		$query = $this->db->query("
                SELECT TRIM(TJFPEG_ID) AS ID
				,TRANS_JAB_FUNGSIONAL_PEG.MST_PEGAWAI_MPG_KODE
				,REF_JN_JB_FNG_RJJABF_KOD AS JENIS_JABATAN_FUNGSIONAL_KODE
				,TJFPEG_NO_SK AS NO_SK
				,TJFPEG_IS_JAB_LUAR_RS AS IS_JAB_LUAR
				,REF_JENIS_KET_SK_JAB_RJKSJ_KOD AS KET_JABATAN_FUNGSIONAL_KODE
				,CASE 
				    WHEN TJFPEG_IS_JAB_LUAR_RS = '0' 
					THEN 'INTERNAL'
				    ELSE 'LUAR RS'
				END AS LINGKUP_JABATAN_TEXT
				,NVL((
					SELECT DISTINCT RJJABF_NAMA
					FROM REF_JENIS_JAB_FUNGSIONAL
					WHERE RJJABF_KODE = REF_JN_JB_FNG_RJJABF_KOD
					), TJFPEG_NAMA_JABATAN_LUAR) JENIS_JABATAN_FUNGSIONAL_TEXT
				,(
					SELECT DISTINCT RJJABF_JENIS_JABATAN
					FROM REF_JENIS_JAB_FUNGSIONAL
					WHERE RJJABF_KODE = REF_JN_JB_FNG_RJJABF_KOD
					) RJJABF_JENIS_JABATAN
				,REF_JN_JB_FNG_RJJABF_KOD_KES AS JENIS_JAB_FUNGSIONAL_KES_KODE
				,(
					SELECT DISTINCT RJJABF_NAMA
					FROM REF_JENIS_JAB_FUNGSIONAL
					WHERE RJJABF_KODE = REF_JN_JB_FNG_RJJABF_KOD_KES
					) JENIS_JAB_FUNGSIONAL_KES_TEXT
				,(
					SELECT DISTINCT RJKSJ_NAMA
					FROM REF_JENIS_KET_SK_JABATAN
					WHERE RJKSJ_KODE = REF_JENIS_KET_SK_JAB_RJKSJ_KOD
					) KET_JABATAN_FUNGSIONAL_TEXT
				,TO_CHAR(TJFPEG_TANGGAL_SK, 'DD-MM-YYYY') AS TGL_DITETAPKAN_SK
				,TJFPEG_MASA_JABATAN AS MASA_JABATAN
				,(CASE
					WHEN TJFPEG_TGL_SKMULAI IS NOT NULL AND TJFPEG_TGL_SKMULAI IS NOT NULL
					THEN ABS(ROUND(MONTHS_BETWEEN(TJFPEG_TGL_SKSELESAI, TJFPEG_TGL_SKMULAI), 2))
					ELSE 0
					END 
				) MASA_JABATAN_DARI_SELISIH
				,TO_CHAR(TJFPEG_TGL_SKMULAI, 'DD-MM-YYYY') AS TGL_SK_MULAI
				,TO_CHAR(TJFPEG_TGL_SKSELESAI, 'DD-MM-YYYY') AS TGL_SK_SELESAI
				,(
					CASE 
						WHEN ROW_NUMBER() OVER (
								PARTITION BY TRANS_JAB_FUNGSIONAL_PEG.MST_PEGAWAI_MPG_KODE ORDER BY TJFPEG_ID DESC
								) = '1'
							THEN 'true'
						ELSE 'false'
						END
					) EDITABLE_ROW
				,MST_UNIT_MSU_KODE AS MST_UNIT_MSU_KODE
				,NVL(MSU.MSU_NAMA, TJFPEG_UNIT_LUAR) AS MST_UNIT_MSU_TEXT
				,TJFPEG_FILE AS FILE_JABFUNG
				,TRIM(TJFPEG_ISAKTIF) AS IS_AKTIF
				,CASE 
				WHEN TJFPEG_IS_PLT = '0' THEN 'Definitif'
				WHEN TJFPEG_IS_PLT = '1' THEN 'PLT'
				WHEN TJFPEG_IS_PLT = '2' THEN 'PLH'
				ELSE 'Unknown' 
				END \"STATUS_PLT_TEXT\"
				,TJFPEG_IS_PLT \"STATUS_PLT_KODE\"
			FROM TRANS_JAB_FUNGSIONAL_PEG
			LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE= TRANS_JAB_FUNGSIONAL_PEG.MST_UNIT_MSU_KODE
			WHERE TRANS_JAB_FUNGSIONAL_PEG.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
			ORDER BY TO_CHAR(TJFPEG_TANGGAL_SK, 'YYYY-MM-DD') DESC
        ");

		$return = array();
		if ($query->num_rows() > 0) {
			$return = $query->result_array();
		}
		return $return;
	}

	public function jabFungIsExist($idTransJabFungsional = '', $refJabFung = '', $MST_UNIT_MSU_KODE = '')
	{
		//$ret['error'] adalah penanda bahwa ada ketidaknormalan.
		$ret = array('isExist'=>'false',
			  'error'=>'0',
			  'nama'=>'',
			  'jabatan'=>'',
			  'msg'=>'Belum ada yang menjabat sebelumnya.');
		$where = '';
		if($idTransJabFungsional != ''){
			$where = " AND TJFP.TJFPEG_ID != '".$idTransJabFungsional."'";
		}
		$sql = "SELECT TJFP.TJFPEG_ID \"idTransJabFungsional\", MP.MPG_GELAR_DEPAN || MP.MPG_NAMA || MP.MPG_GELAR_BELAKANG || ' (' || MP.MPG_KODE || ')' \"nama\"
						,RJJP.RJJABF_NAMA \"jabatan\"
				FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TJFP.MST_PEGAWAI_MPG_KODE
				LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJP ON RJJP.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
				WHERE RJJP.RJJABS_IS_MANAJEMEN = '1' AND TJFP.REF_JN_JB_FNG_RJJABF_KOD = '".$refJabFung."' AND TJFP.MST_UNIT_MSU_KODE = '".$MST_UNIT_MSU_KODE."'  AND TJFP.TJFPEG_ISAKTIF = '1'".$where;
		$q = $this->db->query($sql);
		$result = $q->result_array();
		if(!empty($result)){
			if(count($result) > 1 ){
				$namaPejabat = '';
				foreach ($result as $value) {
					if($namaPejabat != ''){
						$namaPejabat .= ', '.$value['nama'];
					}
					else{
						$namaPejabat = $value['nama'];
					}
				}

				$ret = array('isExist'=>'true',
			  		  'error'=>'1',
					  'nama'=>$namaPejabat,
					  'jabatan'=> $result['0']['jabatan'],
					  'msg'=>'Terdapat lebih dari satu jabatan fungsional pada jabatan '.$result['0']['jabatan'].' dalam satu unit. Yaitu oleh : '.$namaPejabat.'.');
			}
			else{
				$ret = array('isExist'=>'true',
			  		  'error'=>'0',
					  'nama'=>$result['0']['nama'],
					  'jabatan'=>$result['0']['jabatan'],
					  'msg'=>'Data jabatan sebelumnya ditemukan.');
			}
		}
		
		return $ret;
	}

	public function saveDokterSpesialis($postData) {
		$frm = $postData['frmDokterSpesialis'];
		$kodePegawai = $postData['kodePegawai'];

		$userId = $this->session->userdata('userid');

		$this->db->set('MDSP_LASTUPDATE', "SYSDATE", FALSE);
		$this->db->set('MDSP_USERUPDATE', $userId);
		$this->db->set('MDSP_UTAMA_STATUS', $frm['spesialisasiUtamaDokterSpesialis']);
		$this->db->set('MDSP_NOSK', $frm['noSkDokterSpesialis']);
		$this->db->set('MDSP_TGL_AWAL', "TO_DATE('" . $frm['tanggalAwalDokterSpesialis'] . "', 'DD-MM-YYYY')", FALSE);
		// $this->db->set('MDSP_TGL_AKHIR', "TO_DATE('" . $frm['tanggalAkhirDokterSpesialis'] . " 23:59:59', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('MDSP_IS_VERIF', $frm['statusVerifDokterSpesialis']);
		$this->db->set('MDSP_TGL_VERIF', "TO_DATE('" . $frm['tanggalVerifDokterSpesialis'] . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('MDSP_USER_VERIF', !empty($frm['hiddenIdUserVerif']) ? $frm['hiddenIdUserVerif'] : $userId);
		$this->db->set('MDSP_TGLSK', "TO_DATE('" . $frm['tanggalDitetapkanDokterSpesialis'] . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('MST_SMF_MSMF_KODE', $frm['smfDokterSpesialis']);
		$this->db->set('REF_SPESIALIS_RPPS_KODE', $frm['spesialisasiDokterSpesialis']);

		$cmd = FALSE;
		if ($frm['hiddenAksiDokterSpesialis'] == 'update') {
			$this->db->where('MST_PEGAWAI_MPG_KODE', $kodePegawai);
			$this->db->where('REF_SPESIALIS_RPPS_KODE', $frm['spesialisasiDokterSpesialisHidden']);

			$cmd = $this->db->update('MST_DOKTER_SPESIALIS');
		} else {
			$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai);
			$this->db->set('REF_SPESIALIS_RPPS_KODE', $frm['spesialisasiDokterSpesialis']);

			$cmd = $this->db->insert('MST_DOKTER_SPESIALIS');
		}

		return $cmd;
	}

	public function getDataHistoryDokterSpesialis($kodePegawai) {
		$query = $this->db->query("
                  SELECT REF_SPESIALIS_RPPS_KODE as SPESIALISASI_KODE,
                            (
                                    SELECT DISTINCT(RPPS_NAMA) FROM REF_SPESIALIS WHERE RPPS_KODE = REF_SPESIALIS_RPPS_KODE
                            ) as SPESIALISASI_TEXT,
                            (
                                   CASE WHEN MDSP_UTAMA_STATUS = '1'
                                          THEN 'true'
                                   ELSE
                                          'false'
                                   END
                            ) as STATUS_SPESIALISASI_UTAMA,
                            MDSP_NOSK as NO_SK,
                            TO_CHAR(MDSP_TGL_AWAL, 'DD-MM-YYYY') as TGL_AWAL,
                            TO_CHAR(MDSP_TGL_AKHIR, 'DD-MM-YYYY') as TGL_AKHIR,
                            (
                                   CASE WHEN MDSP_IS_VERIF = '1'
                                          THEN 'true'
                                   ELSE
                                          'false'
                                   END
                            ) as STATUS_VERIF,
                            TO_CHAR(MDSP_TGL_VERIF, 'DD-MM-YYYY') as TGL_VERIF,
                            MDSP_USER_VERIF as USER_VERIF,
                            TO_CHAR(MDSP_TGLSK, 'DD-MM-YYYY') as TGL_DITETAPKAN_SK,
                            MST_SMF_MSMF_KODE as SMF_KODE,
                            (
                                    SELECT DISTINCT(MSMF_NAMA) FROM MST_SMF WHERE MSMF_KODE = MST_SMF_MSMF_KODE
                            ) as SMF_TEXT
                  FROM MST_DOKTER_SPESIALIS
                  WHERE 
                            MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                  ORDER BY MDSP_TGLSK DESC
                  ");

		$return = array();
		if ($query->num_rows() > 0) {
			$return = $query->result_array();
		}
		return $return;
	}

	/*
	 * accepted array keys: level (array)
	 */

	public function getGolonganPegawaiByLevel($params = array('level' => array())) {

		$this->db->select('RGPG_KODE, RGPG_NAMA');
		$this->db->where('RGPG_ISAKTIF', '1');
		if (!empty($params['level'])) {
			$this->db->where_in('RGPG_LEVEL', $params['level']);
		}
		$this->db->order_by("RGPG_NO_URUT", "ASC");
		$query = $this->db->get('REF_GOLONGAN_PEGAWAI');

		return $query;
	}

	public function saveTransGolonganPegawai($postData) {
		$frm = $postData;
		$kodePegawai = $frm['kodePegawai'];
		$cmd = TRUE;

		$userId = $this->session->userdata('userid');
		$gajiPokok = str_replace(",", ".", str_replace(".", "", $frm['inputSKKenaikanPangkatGaji']));

		$this->db->set('TGP_MASA_JABATAN', $frm['TGP_MASA_JABATAN']);
		$this->db->set('TGP_TGL_SKMULAI', "TO_DATE('" . $frm['tanggalDitetapkanGolonganPegawai'] . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TGP_ISAKTIF', $frm['statusAktifGolonganPegawai']);
		$this->db->set('TGP_LASTUPDATE', "SYSDATE", FALSE);
		$this->db->set('TGP_USERUPDATE', $userId);
		$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai);
		$this->db->set('REF_GOLONGAN_PEGAWAI_RGPG_KODE', $frm['golonganPegawai']);
		$this->db->set('TGP_GAJI_POKOK', $gajiPokok);
		$this->db->set('TGP_TGL_SK', "TO_DATE('" . $frm['tanggalDitetapkanSKKenaikanPangkat'] . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TGP_NO_SK', $frm['inputNoSKSKKenaikanPangkat']);
		$this->db->set('REF_JNS_FILE_SK_SDM_RJFSS_KODE', $frm['inputJenisFileSkSdmKenaikanPangkat']);
		if(isset($frm['inputStatusPegawaiKodeSKKenaikanPangkat'])){
			$this->db->set('REF_STATUS_PEG_RSPG_KODE', $frm['inputStatusPegawaiKodeSKKenaikanPangkat']);
		}
		
		if($frm['SKKenaikanPangkatJenisPejabat'] == 'dalam'){
			$this->db->set('MST_PEGAWAI_MPG_KODE_TTD', $frm['pejabatPenandaTanganSKKenaikanPangkat']);
			$this->db->set('REF_JNSJAB_STR_LUAR_RJJABSL_KO', ''); //kosongkan jab luar
			$this->db->set('MST_NAMA_PEJABAT_TTD', $frm['hiddenJabatanTextSKKenaikanPangkat']);
		}
		if($frm['SKKenaikanPangkatJenisPejabat'] == 'luar'){
			$this->db->set('REF_JNSJAB_STR_LUAR_RJJABSL_KO', $frm['pejabatPenandaTanganSKKenaikanPangkat']);
			$this->db->set('MST_PEGAWAI_MPG_KODE_TTD', ''); //kosongkan jab. dalam
			$this->db->set('MST_NAMA_PEJABAT_TTD', $frm['hiddenJabatanTextSKKenaikanPangkat']);
		}

		if($frm['namaFile']!= ''){
			$this->db->set('TGP_FILE_SK', $frm['namaFile']);
		}

		if($frm['namaFileNotaBKN']!= ''){
			$this->db->set('TGP_FILE_NOTA_BKN', $frm['namaFileNotaBKN']);
		}

		if ($frm['hiddenAksiGolonganPegawai'] == 'update') {
			$this->db->where('TGP_ID', $frm['hiddenIdTransGolonganPegawai']);
			$cmd = $this->db->update('TRANS_GOLONGAN_PEGAWAI');
		} else {
			$sql = "SELECT TGP_TGL_SKMULAI FROM TRANS_GOLONGAN_PEGAWAI WHERE TGP_ISAKTIF = '1' AND MST_PEGAWAI_MPG_KODE = '$kodePegawai'";
			$query = $this->db->query($sql);
			$data = $query->row_array();
			if(!empty($data)){
				$expTanggalDitetapkanGolonganPegawai = explode('-', $frm['tanggalDitetapkanGolonganPegawai']);
				$tanggalDitetapkanGolonganPegawai = $expTanggalDitetapkanGolonganPegawai['2'].'-'.$expTanggalDitetapkanGolonganPegawai['1'].'-'.$expTanggalDitetapkanGolonganPegawai['0'];
				$tanggalDitetapkanGolonganPegawaiToTime = strtotime($tanggalDitetapkanGolonganPegawai);

				$expTGP_TGL_SKMULAI = explode('-', $data['TGP_TGL_SKMULAI']);
				$TGP_TGL_SKMULAI = $expTGP_TGL_SKMULAI['2'].'-'.$expTGP_TGL_SKMULAI['1'].'-'.$expTGP_TGL_SKMULAI['0'];
				$TGP_TGL_SKMULAIToTime = strtotime($TGP_TGL_SKMULAI);

				if($tanggalDitetapkanGolonganPegawaiToTime>$TGP_TGL_SKMULAIToTime){
					$this->db->query("
		                UPDATE TRANS_GOLONGAN_PEGAWAI
		                SET TGP_ISAKTIF = '0'
		                WHERE TGP_ISAKTIF = '1' AND MST_PEGAWAI_MPG_KODE = '$kodePegawai'
		            ");
				}
			}

			$this->db->set('TGP_ID', 'SC_TRANS_GOLONGAN_PEGAWAI.NEXTVAL', FALSE);
			if($frm['is_auto_verif_data_sdm'] == '1'){
				$this->db->set('TGP_IS_VERIF_DATA_SDM', '1');
				$this->db->set("TGP_TGL_VERIF_DATA", "SYSDATE", FALSE);
				$this->db->set("TGP_USER_VERIF_DATA", $userId );
			}
			else{
				$this->db->set('TGP_IS_VERIF_DATA_SDM', '0');
			}
			$cmd = $this->db->insert('TRANS_GOLONGAN_PEGAWAI');
		}
		return $cmd;
	}

	public function getDataHistoryGolonganPegawai($kodePegawai) {
		$query = $this->db->query("
                  					SELECT TGP.TGP_ID as ID
                     ,TGP.MST_PEGAWAI_MPG_KODE
                     ,TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE as GOLONGAN_KODE
                     ,(SELECT DISTINCT RGPG_NAMA
                            FROM REF_GOLONGAN_PEGAWAI
                            WHERE 
                                   RGPG_KODE = REF_GOLONGAN_PEGAWAI_RGPG_KODE
                            ) GOLONGAN_TEXT
                     ,TO_CHAR(TGP.TGP_TGL_SKMULAI, 'DD-MM-YYYY') as TGL_TMT
                     ,TO_CHAR(TGP.TGP_TGL_SK, 'DD-MM-YYYY') as TGL_DITETAPKAN_SK
                     ,TGP.TGP_MASA_JABATAN as MASA_JABATAN
                     ,TGP.TGP_GAJI_POKOK AS GAJI
                     ,TGP.TGP_NO_SK AS NO_SK
                     ,TGP.MST_PEGAWAI_MPG_KODE_TTD AS PEJABAT_DALAM_TTD
                     ,TGP.REF_JNSJAB_STR_LUAR_RJJABSL_KO AS PEJABAT_LUAR_TTD
                     ,CONCAT(CONCAT(CONCAT(CONCAT(MP.MPG_GELAR_DEPAN, ' '), MP.MPG_NAMA), ' '), MP.MPG_GELAR_BELAKANG) AS PEJABAT_DALAM_TTD_TEXT
                     ,RJJABSL.RJJABSL_NAMA AS PEJABAT_LUAR_TTD_TEXT
                     ,(
                            CASE WHEN TGP.TGP_ISAKTIF = 1
                                   THEN 'true'
                            ELSE
                                   'false'
                            END
                      ) STATUS_AKTIF
                     ,(
                            CASE WHEN ROW_NUMBER() OVER (PARTITION BY TGP.MST_PEGAWAI_MPG_KODE ORDER BY TGP_ID DESC) = '1'
                                   THEN 'true'
                            ELSE
                                   'false'
                            END
                      ) EDITABLE_ROW
                      ,(
                      		CASE WHEN TGP.TGP_TGL_VERIF_DATA IS NOT NULL
                      			THEN 'true'
                      		ELSE
                      			'false'
                      		END	
                      	) VERIF
                      ,RSP.RJPG_KODE AS STATUS_PEGAWAI_KODE
                      ,RSP.RJPG_NAMA AS STATUS_PEGAWAI_TEXT
                      ,TGP.REF_JNS_FILE_SK_SDM_RJFSS_KODE AS JENIS_FILE_SK
                      ,RJFSS.RJFSS_NAMA AS JENIS_FILE_SK_TEXT
                  FROM TRANS_GOLONGAN_PEGAWAI TGP
                  LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = TGP.REF_STATUS_PEG_RSPG_KODE
                  LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TGP.MST_PEGAWAI_MPG_KODE_TTD
                  LEFT JOIN REF_JENIS_JAB_STRUKTURAL_LUAR RJJABSL ON RJJABSL.RJJABSL_KODE = TGP.REF_JNSJAB_STR_LUAR_RJJABSL_KO
                  LEFT JOIN REF_JENIS_FILE_SK_SDM RJFSS ON RJFSS.RJFSS_KODE = TGP.REF_JNS_FILE_SK_SDM_RJFSS_KODE
                  WHERE
                     MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                  ORDER BY TGP.TGP_TGL_SKMULAI DESC
                  ");

		$return = array();
		if ($query->num_rows() > 0) {
			$return = $query->result_array();
		}
		return $return;
	}

	public function getFileSKKenaikanPangkat($data = array())
	{
		$sql = "SELECT TGP_FILE_SK FROM TRANS_GOLONGAN_PEGAWAI WHERE TGP_ID = '".$data['idTrans']."'";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
	public function getFileNotaBkn($data = array())
	{
		$sql = "SELECT TGP_FILE_NOTA_BKN FROM TRANS_GOLONGAN_PEGAWAI WHERE TGP_ID = '".$data['idTrans']."'";
		$query = $this->db->query($sql);
		return $query->row_array();
	}

	public function verifGolonganPegawai($transId)
	{
		$ret = array('status'=>false,
					 'msg'=>'Data tidak ditemukan. Silahkan refresh halaman dan coba lagi.');
		$this->db->select('TGP_IS_VERIF_DATA_SDM, TGP_TGL_VERIF_DATA, TGP_USER_VERIF_DATA');
		$getVerif = $this->db->get_where('TRANS_GOLONGAN_PEGAWAI', array('TGP_ID'=> $transId));
		$dataVerif = $getVerif->row_array();
		$userId = $this->session->userdata('userid');
		if(!empty($dataVerif)){
			if($dataVerif['TGP_IS_VERIF_DATA_SDM'] == '0' ){
				$this->db->set("TGP_IS_VERIF_DATA_SDM", "1");
				$this->db->set("TGP_TGL_VERIF_DATA", "SYSDATE", FALSE);
				$this->db->set("TGP_USER_VERIF_DATA", $userId );
				$this->db->where('TGP_ID', $transId);
				$statusUpdate = $this->db->update('TRANS_GOLONGAN_PEGAWAI');
				if($statusUpdate){
					$ret['status'] = true;
					$ret['msg'] = "Berhasil Verifikasi.";
				}
				else{
					$ret['status'] = false;
					$ret['msg'] = "Gagal Verifikasi.";	
				}
			}
			else{
				$this->db->set("TGP_IS_VERIF_DATA_SDM", "0");
				$this->db->set("TGP_TGL_VERIF_DATA", "");
				$this->db->set("TGP_USER_VERIF_DATA", "" );
				$this->db->where('TGP_ID', $transId);
				$statusUpdate = $this->db->update('TRANS_GOLONGAN_PEGAWAI');
				if($statusUpdate){
					$ret['status'] = true;
					$ret['msg'] = "Berhasil Unverif.";
				}
				else{
					$ret['status'] = false;
					$ret['msg'] = "Gagal Unverif.";	
				}
			}
		}
		return $ret;
	}

	public function getDakepegById($transId)
	{
		$query = $this->db->get_where('MST_KELUARGA_PEGAWAI', array('MKP_KODE'=>$transId));
		return $query->row_array();
	}

	public function getFileFotoDakepeg($data = array())
	{
		$sql = "SELECT MKP_FOTO FROM MST_KELUARGA_PEGAWAI WHERE MKP_KODE = '".$data['MKP_KODE']."'";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
	public function getFileIdentitasDakepeg($data = array())
	{
		$sql = "SELECT MKP_FILE_IDENTITAS FROM MST_KELUARGA_PEGAWAI WHERE MKP_KODE = '".$data['MKP_KODE']."'";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
	public function getFileAktaLahirDakepeg($data = array())
	{
		$sql = "SELECT MKP_FILE_AKTA_LAHIR FROM MST_KELUARGA_PEGAWAI WHERE MKP_KODE = '".$data['MKP_KODE']."'";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
	public function getFileBPJSDakepeg($data = array())
	{
		$sql = "SELECT MKP_FILE_BPJS FROM MST_KELUARGA_PEGAWAI WHERE MKP_KODE = '".$data['MKP_KODE']."'";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
	public function getFileAktaNikahDakepeg($data = array())
	{
		$sql = "SELECT MKP_FILE_AKTA_NIKAH FROM MST_KELUARGA_PEGAWAI WHERE MKP_KODE = '".$data['MKP_KODE']."'";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
	public function getFileNPWPDakepeg($data = array())
	{
		$sql = "SELECT MKP_FILE_NPWP FROM MST_KELUARGA_PEGAWAI WHERE MKP_KODE = '".$data['MKP_KODE']."'";
		$query = $this->db->query($sql);
		return $query->row_array();
	}

	function getLastSpesialisByKodePegawai($kodePegawai) {
		$query = $this->db->query('
                    SELECT * FROM (
		                SELECT 
		                        TSD_ID "transIdSip"
		                        ,MST_PEGAWAI_MPG_KODE "kodePegawai"
		                        ,REF_SPESIALIS_RPPS_KODE "dataSpesialisasi"
		                        ,MST_SMF_MSMF_KODE "dataSmf"
		                        ,MST_SUB_SMF_MSSMF_KODE "dataSubSmf"
		                        ,ROW_NUMBER() OVER (PARTITION BY MST_PEGAWAI_MPG_KODE ORDER BY TSD_ID DESC) AS RN
		
		                FROM TRANS_SIP_DOKTER
		                WHERE   TSD_IS_AKTIF = \'1\'
		                        AND MST_PEGAWAI_MPG_KODE = \'' . $kodePegawai . '\'
					)
					WHERE RN = \'1\'
                ');

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return NULL;
		}
	}

	function getAllKonsultan() {
		$query = $this->db->query("
                SELECT 
                        RJKONS_KODE
                        ,TRIM(RJKONS_NAMA) AS RJKONS_NAMA
                FROM REF_JENIS_KONSULEN
                WHERE 
                        RJKONS_ISAKTIF = '1'
                ");

		return $query;
	}

	function getKonsultanByParams($key) {
		$query = $this->db->query("
                SELECT 
                        RJKONS_KODE
                        ,TRIM(RJKONS_NAMA) AS RJKONS_NAMA
                FROM REF_JENIS_KONSULEN
                WHERE 
                        RJKONS_ISAKTIF = '1'
                        AND 
                                (LOWER(RJKONS_NAMA) LIKE LOWER('%$key%') OR RJKONS_KODE LIKE '%$key%')
                ");

		return $query;
	}

	function existKonsultan($key) {
		$query = $this->db->query("
                    SELECT RJKONS_KODE 
                    FROM REF_JENIS_KONSULEN
                    WHERE 
                            TRIM(LOWER(RJKONS_NAMA)) = TRIM(LOWER('$key'))
                    ");

		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	function saveRefKonsultan($text) {
		//$this->db->trans_begin();
		$sc = $this->db->query("SELECT SC_REF_JENIS_KONSULEN.NEXTVAL as NEXT FROM DUAL");
		$nextVal = $sc->row()->NEXT;

		$this->db->set("RJKONS_KODE", $nextVal);
		$this->db->set("RJKONS_NAMA", $text);
		$this->db->set("RJKONS_ISAKTIF", '1');
		$this->db->set("RJKONS_LASTUPDATE", "SYSDATE", FALSE);
		$this->db->set("RJKONS_USERUPDATE", $this->session->userdata('userid'));

		$query = $this->db->insert('REF_JENIS_KONSULEN');

		if ($query) {
			$get = $this->db->query("
                        SELECT 
                                RJKONS_KODE
                                ,RJKONS_NAMA
                        FROM REF_JENIS_KONSULEN 
                        WHERE 
                                RJKONS_KODE = '$nextVal'
                        ");
			if ($get->num_rows() > 0) {
				return $get->row();
			} else {
				return FALSE;
			}
		} else {
			return FALSE;
		}
	}

	function isLastRecord($idTrans, $kodePegawai) {
		$query = $this->db->query("
                SELECT 
                        CASE WHEN '$idTrans' = MAX(TSD_ID) THEN 1
                        ELSE 0
                        END STATUS
                FROM TRANS_SIP_DOKTER
                WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                ");

		$retval = FALSE;
		if ($query->num_rows() > 0) {
			if ($query->row()->STATUS) {
				$retval = TRUE;
			}
		}

		return $retval;
	}

	/*
	 * search data of intersected row by date range: TSD_TGL_AWAL and TSD_TGL_AKHIR
	 * @params {Array} possible key: kodePegawai, tglAwal, tglAkhir, idTrans (optional)
	 * @return {Boolean} is data exist
	 */

	public function inRangeTanggalSipDokter($arrParams = array()) {

		$kodePegawai = $arrParams['kodePegawai'];
		$tglAwal = $arrParams['tglAwal'];
		$tglAkhir = $arrParams['tglAkhir'];

		$addWhere = "";

		// to handle the update action which mean not validate the current ID itself
		if (!empty($arrParams['idTrans'])) {
			$idTrans = $arrParams['idTrans'];

			$addWhere .= "AND TSD.TSD_ID != '$idTrans'";
		}

		$query = $this->db->query("
                SELECT TSD.TSD_ID
                FROM TRANS_SIP_DOKTER TSD
                WHERE 	MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                        AND TRUNC(TSD_TGL_AWAL) <= TO_DATE('$tglAkhir', 'DD-MM-YYYY') 
                        AND TRUNC(TSD_TGL_AKHIR) >= TO_DATE('$tglAwal', 'DD-MM-YYYY')
                        $addWhere        
            ");

		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function dbRemoveSipDokter($postData) {
		$idTrans = $postData['idTrans'];

		$this->db->where('TSD_ID', $idTrans);
		$cmd = $this->db->delete('TRANS_SIP_DOKTER');

		return $cmd;
	}

	function cekPerpotonganTanggalTarget($kogePegawai, $tgl, $idTrans = NULL) {
		$addWere = '';
		if (!empty($idTrans)) {
			$addWere .= " AND STSD_ID != '$idTrans'";
		}
		$query = $this->db->query("
			SELECT * FROM SET_TARGET_SKOR_DOKTER 
			WHERE MST_PEGAWAI_MPG_KODE = '$kogePegawai' 
			AND STSD_ISAKTIF = '1' 
			AND STSD_TGL_AWAL <= TO_DATE('$tgl','DD-MM-YYYY HH24:MI:SS')
			AND STSD_TGL_AKHIR >= TO_DATE('$tgl','DD-MM-YYYY HH24:MI:SS')
			$addWere
			");
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	function cekDidalamTanggalTarget($kogePegawai, $tglAwal, $tglAkhir, $idTrans = NULL) {
		$addWere = '';
		if (!empty($idTrans)) {
			$addWere .= " AND STSD_ID != '$idTrans'";
		}
		$query = $this->db->query("
			SELECT * FROM SET_TARGET_SKOR_DOKTER 
			WHERE MST_PEGAWAI_MPG_KODE = '$kogePegawai' 
			AND STSD_ISAKTIF = '1' 
			AND 
			(
			STSD_TGL_AWAL >= TO_DATE('$tglAwal','DD-MM-YYYY HH24:MI:SS') AND STSD_TGL_AWAL <= TO_DATE('$tglAkhir','DD-MM-YYYY HH24:MI:SS')
			OR
			STSD_TGL_AKHIR >= TO_DATE('$tglAwal','DD-MM-YYYY HH24:MI:SS') AND STSD_TGL_AKHIR <= TO_DATE('$tglAkhir','DD-MM-YYYY HH24:MI:SS') 
			)
			$addWere
			");
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	function saveTargetSkor($data) {
		$userId = $this->session->userdata('userid');
		$status = TRUE;
		$message = '';
		/*
		 * data
		 */
		$kodePegawai = $data['kodePegawai'];
		$idTrans = !empty($data['idTrans']) ? $data['idTrans'] : NULL;
		$tglAwal = $data['tglAwal'] . ' 00:00:00';
		$tglAkhir = $data['tglAkhir'] . ' 23:59:59';
		/*
		 * validasi
		 */
		if ($data['statusAktif'] == '1') {
			if ($this->cekPerpotonganTanggalTarget($kodePegawai, $tglAwal, $idTrans) == TRUE) {
				$status = FALSE;
				$message = " Tanggal Awal berpotongan dengan setting lain";
			} else {
				if ($this->cekPerpotonganTanggalTarget($kodePegawai, $tglAkhir, $idTrans) == TRUE) {
					$status = FALSE;
					$message = " Tanggal Akhir berpotongan dengan setting lain";
				} else {
					if ($this->cekDidalamTanggalTarget($kodePegawai, $tglAwal, $tglAkhir, $idTrans) == TRUE) {
						$status = FALSE;
						$message = " Diantara tanggal Awal dan tanggal Akhir terdapat seting";
					}
				}
			}
		}
		if ($status == TRUE) {
			if (!empty($idTrans)) {
				$update = array(
					'MST_PEGAWAI_MPG_KODE' => $data['kodePegawai'],
					'STSD_SKOR_USULAN' => $data['skorUsulan'],
					'STSD_SKOR_SETUJUI' => $data['skorDisetujui'],
					'STSD_ISAKTIF' => $data['statusAktif'],
					'STSD_USERUPDATE' => $userId
				);
				$this->db->set("STSD_TGL_AWAL", "TO_DATE('" . $tglAwal . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				$this->db->set("STSD_TGL_AKHIR", "TO_DATE('" . $tglAkhir . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				$this->db->set('STSD_LASTUPDATE', 'SYSDATE', FALSE);
				$this->db->where('STSD_ID', $idTrans);
				$this->db->where('MST_PEGAWAI_MPG_KODE', $data['kodePegawai']);
				$this->db->update('SET_TARGET_SKOR_DOKTER', $update);
				if ($this->db->affected_rows() < 1) {
					$status = FALSE;
				}
			} else {
				$new = array(
					'MST_PEGAWAI_MPG_KODE' => $data['kodePegawai'],
					'STSD_SKOR_USULAN' => $data['skorUsulan'],
					'STSD_SKOR_SETUJUI' => $data['skorDisetujui'],
					'STSD_IS_SETUJU' => '1',
					'STSD_USER_SETUJU' => $userId,
					'STSD_ISAKTIF' => $data['statusAktif'],
					'STSD_USERINSERT' => $userId,
					'STSD_USERUPDATE' => $userId
				);
				$idTrans = $this->ora_get_sequence('SC_SET_TARGET_SKOR_DOKTER');
				$this->db->set('STSD_ID', $idTrans);
				$this->db->set('STSD_TGL_SETUJU', 'SYSDATE', FALSE);
				$this->db->set("STSD_TGL_AWAL", "TO_DATE('" . $tglAwal . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				$this->db->set("STSD_TGL_AKHIR", "TO_DATE('" . $tglAkhir . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				$this->db->set('STSD_INSERTDATE', 'SYSDATE', FALSE);
				$this->db->set('STSD_LASTUPDATE', 'SYSDATE', FALSE);
				$this->db->insert('SET_TARGET_SKOR_DOKTER', $new);
				if ($this->db->affected_rows() < 1) {
					$status = FALSE;
				}
			}
		}

		return array(
			'status' => $status,
			'idTrans' => $idTrans,
			'msg' => $message
		);
	}

	function dataTargetSkorByPegawai($kode) {
		$query = $this->db->query("
			SELECT
			STSD.STSD_ID AS ID_TRANS,
			STSD.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI,
			TRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI,
			STSD.STSD_SKOR_USULAN AS SKOR_USULAN,
			STSD.STSD_SKOR_SETUJUI AS SKOR_DISETUJUI,
			TO_CHAR(STSD.STSD_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL_BERLAKU,
			TO_CHAR(STSD.STSD_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR_BERLAKU,
			NVL(STSD.STSD_ISAKTIF, '0') AS IS_AKTIF,
			CASE WHEN NVL(STSD.STSD_ISAKTIF, '0') = '1' THEN 'Aktif' ELSE 'Tidak Aktif' END STATUS_AKTIF
			FROM SET_TARGET_SKOR_DOKTER STSD 
			JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = STSD.MST_PEGAWAI_MPG_KODE
			WHERE STSD.MST_PEGAWAI_MPG_KODE = '$kode'
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	public function dbGetSubSmfByParams($params) {
		$kodeSmf = $params['kodeSmf'];

		$query = $this->db->query("
				SELECT MSSMF_KODE \"id\"
						,MSSMF_NAMA \"text\"
				FROM MST_SUB_SMF MSS
				WHERE MSS.MST_SMF_MSMF_KODE = '$kodeSmf'
						AND MSS.MSSMF_ISAKTIF = '1'			
				");

		return $query;
	}

	public function dbGetKFKByParams($params) {
		$kodeAreaKeperawatan = $params['kodeAreaKeperawatan'];

		$getMKFK_KODE = $this->pipaSearchParser('MKFK_KODE', 'MKFK_MAKND_KODE', 'MST_KFK', $kodeAreaKeperawatan, 'MKFK_ISAKTIF=\'1\'');

		$inKodeKFK = '';
		if(!empty($getMKFK_KODE)){
			$inKodeKFK = implode(',', $getMKFK_KODE);
		}
		$query = $this->db->query("
				SELECT MKFK_KODE \"id\"
						,MKFK_NAMA \"text\"
				FROM MST_KFK 
				WHERE MKFK_KODE IN (".$inKodeKFK.")
						AND MKFK_ISAKTIF = '1'			
				");

		return $query;
	}

	public function dbSaveSpkDokter($params = array()) {
		$result = array(
			'msg' => '',
			'status' => FALSE
		);
		
		$this->db->trans_begin();

		$namaFileSpk = $params['namaFileSpk'];
		$kodePegawai = $params['kodePegawai'];
		$jenisDokterSpesialisSpkDokter = $params['jenisDokterSpesialisSpkDokter'];
		$noSkSpkDokter = $params['noSkSpkDokter'];
		$tanggalDitetapkanSpkDokter = $params['tanggalDitetapkanSpkDokter'];
		$tanggalAwalBerlakuSpkDokter = $params['tanggalAwalBerlakuSpkDokter'];
		$tanggalAkhirBerlakuSpkDokter = $params['tanggalAkhirBerlakuSpkDokter'];
		$kodeSmfSpkDokter = $params['kodeSmfSpkDokter'];
		$statusAktifSpkDokter = $params['statusAktifSpkDokter'];
		$kodeSubSmfSpkDokter = !empty($params['kodeSubSmfSpkDokter']) ? $params['kodeSubSmfSpkDokter'] : '';
		$userId = $this->session->userdata('userid');

		$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai);
		$this->db->set('REF_SPESIALIS_RPPS_KODE', $jenisDokterSpesialisSpkDokter);
		$this->db->set('TSPD_NOSK', $noSkSpkDokter);
		$this->db->set('TSPD_TGLSK', "TO_DATE('" . $tanggalDitetapkanSpkDokter . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TSPD_TGL_AWAL', "TO_DATE('" . $tanggalAwalBerlakuSpkDokter . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TSPD_TGL_AKHIR', "TO_DATE('" . $tanggalAkhirBerlakuSpkDokter . " 23:59:59', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('MST_SMF_MSMF_KODE', $kodeSmfSpkDokter);
		$this->db->set('TSPD_IS_AKTIF', $statusAktifSpkDokter);
		$this->db->set('TSPD_LASTUPDATE', "SYSDATE", FALSE);
		$this->db->set('TSPD_USERUPDATE', $userId);
		
		if(!empty($namaFileSpk)) {
			$this->db->set('TSPD_FILE', $namaFileSpk);
		}
		$this->db->set('MST_SUB_SMF_MSSMF_KODE', $kodeSubSmfSpkDokter);

		// update data
		if (!empty($params['idTransSpkDokter'])) {
			$idTransSpkDokter = $params['idTransSpkDokter'];

			$lastRecord = $this->isLastRecordSpkDokter($idTransSpkDokter, $kodePegawai);
			if ($lastRecord) {

				$arrParams = array(
					'kodePegawai' => $kodePegawai,
					'tglAwal' => $tanggalAwalBerlakuSpkDokter,
					'tglAkhir' => $tanggalAkhirBerlakuSpkDokter,
					'idTrans' => $idTransSpkDokter
				);
// validasi dimatikan: permintaan pihak SDM tgl: 02-04-2018
//				if (!$this->inRangeTanggalSpkDokter($arrParams)) {

					$this->db->where('TSPD_ID', $idTransSpkDokter);
					$this->db->update('TRANS_SPK_DOKTER');
					// update smf in mst_pegawai
					$this->db->query("
                                UPDATE MST_PEGAWAI 
									SET MST_SMF_MSMF_KODE = '$kodeSmfSpkDokter',
										MST_SUB_SMF_MSSMF_KODE = '$kodeSubSmfSpkDokter'
                                WHERE MPG_KODE = '$kodePegawai'
                                        AND MPG_ISAKTIF = '1'
                                ");


					if ($this->db->trans_status() === TRUE) {
						$this->db->trans_commit();
						$result['status'] = TRUE;
						$result['msg'] = 'Update SPK Dokter Berhasil.';
					} else {
						$this->db->trans_rollback();

						if ($this->db->_error_number() == 1) {
							$result['msg'] = 'Data sudah terdapat di database. Spesialisasi yang dipilih tidak boleh sama. ';
						} else {
							$result['msg'] = 'Terjadi kesalahan pada saat proses data di database. ';
						}
					}
//				} else {
//					$result['msg'] = "<b>Data tidak disimpan.</b> Tanggal SPK dokter tidak diperbolehkan ada yang beririsan/berpotongan!";
//				}
			} else {

				$result['msg'] = 'Update tidak dapat dilakukan. Data yang boleh diubah hanya data terbaru.';
			}
		} else {
			// insert data
			$arrParams = array(
				'kodePegawai' => $kodePegawai,
				'tglAwal' => $tanggalAwalBerlakuSpkDokter,
				'tglAkhir' => $tanggalAkhirBerlakuSpkDokter
			);
			
// validasi dimatikan: permintaan pihak SDM tgl: 02-04-2018			
//			if (!$this->inRangeTanggalSpkDokter($arrParams)) {
				$nextValSc = $this->ora_get_sequence('SC_TRANS_SPK_DOKTER');

				$this->db->set('TSPD_ID', $nextValSc);
				$this->db->insert('TRANS_SPK_DOKTER');

				// update smf in mst_pegawai
				$this->db->query("
							UPDATE MST_PEGAWAI 
								SET MST_SMF_MSMF_KODE = '$kodeSmfSpkDokter',
									MST_SUB_SMF_MSSMF_KODE = '$kodeSubSmfSpkDokter'
							WHERE MPG_KODE = '$kodePegawai'
									AND MPG_ISAKTIF = '1'
							");

				if ($this->db->trans_status() === TRUE) {
					$this->db->trans_commit();
					$result['status'] = TRUE;
					$result['msg'] = 'Data SK SPK Pegawai berhasil disimpan.';
				} else {
					$this->db->trans_rollback();

					if ($this->db->_error_number() == 1) {
						$result['msg'] = 'Data sudah terdapat di database. Spesialisasi yang dipilih tidak boleh sama. ';
					} else {
						$result['msg'] = 'Terjadi kesalahan pada saat proses data di database. ';
					}
				}
//			} else {
//				$result['msg'] = "<b>Data tidak disimpan.</b> Tanggal SPK dokter tidak diperbolehkan ada yang beririsan/berpotongan!";
//			}
		}
		
		return $result;
	}

	public function dbGetDataHistorySpkDokter($kodePegawai) {
		$query = $this->db->query("
            SELECT 
				TSPD.TSPD_ID AS \"idTrans\",
				TSPD.MST_PEGAWAI_MPG_KODE AS \"kodePegawai\",
				TSPD.REF_SPESIALIS_RPPS_KODE AS \"kodeSpesialis\",
				RS.RPPS_NAMA AS \"spesialis\",
				TSPD.MST_SMF_MSMF_KODE AS \"kodeKsm\",
				SM.MSMF_NAMA AS \"namaKsm\",
				TSPD.TSPD_NOSK AS \"noSk\",
				TO_CHAR(TSPD.TSPD_TGLSK, 'DD-MM-YYYY') AS \"tglDitetapkanSk\",
				TO_CHAR(TSPD.TSPD_TGL_AWAL, 'DD-MM-YYYY') AS \"tglAwalBerlakuSk\",
				TO_CHAR(TSPD.TSPD_TGL_AKHIR, 'DD-MM-YYYY') AS \"tglAkhirBerlakuSk\",
				NVL(TSPD.TSPD_IS_AKTIF,'0') AS \"statusAktif\",
				CASE WHEN TSPD.TSPD_IS_AKTIF = '1' THEN 'Aktif' ELSE 'Tidak aktif' END \"labelStatusAktif\",
				MSS.MSSMF_KODE AS \"kodeSubKsm\",
				MSS.MSSMF_NAMA AS \"namaSubKsm\",
				CASE row_number() over(order by TSPD.TSPD_TGL_AWAL desc) when 1 THEN '1' ELSE '0' END \"editableRow\"
            FROM TRANS_SPK_DOKTER TSPD
            JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TSPD.MST_PEGAWAI_MPG_KODE
            LEFT JOIN REF_SPESIALIS RS ON RS.RPPS_KODE = TSPD.REF_SPESIALIS_RPPS_KODE
            LEFT JOIN MST_SMF SM ON SM.MSMF_KODE = TSPD.MST_SMF_MSMF_KODE
			LEFT JOIN MST_SUB_SMF MSS ON MSS.MSSMF_KODE = TSPD.MST_SUB_SMF_MSSMF_KODE
            WHERE TSPD.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
            ORDER BY TSPD.TSPD_LASTUPDATE DESC
            ");

		return $query;
	}
	
	public function getDataSpkDokterByParams($params = array()) {

		if (!empty($params['idTrans'])) {
			$idTrans = $params['idTrans'];
			$conditions[] = "TSPD.TSPD_ID = '$idTrans'";
		}

		$where = '';
		if (!empty($conditions)) {
			$where .= "WHERE " . implode(" AND ", $conditions);
		}

		$query = $this->db->query("
            SELECT 
				TSPD.TSPD_ID AS \"idTrans\",
				TSPD.MST_PEGAWAI_MPG_KODE AS \"kodePegawai\",
				TSPD.REF_SPESIALIS_RPPS_KODE AS \"kodeSpesialis\",
				RS.RPPS_NAMA AS \"spesialis\",
				TSPD.MST_SMF_MSMF_KODE AS \"kodeKsm\",
				SM.MSMF_NAMA AS \"namaKsm\",
				TSPD.TSPD_NOSK AS \"noSk\",
				TO_CHAR(TSPD.TSPD_TGLSK, 'DD-MM-YYYY') AS \"tglDitetapkanSk\",
				TO_CHAR(TSPD.TSPD_TGL_AWAL, 'DD-MM-YYYY') AS \"tglAwalBerlakuSk\",
				TO_CHAR(TSPD.TSPD_TGL_AKHIR, 'DD-MM-YYYY') AS \"tglAkhirBerlakuSk\",
				NVL(TSPD.TSPD_IS_AKTIF,'0') AS \"statusAktif\",
				CASE WHEN TSPD.TSPD_IS_AKTIF = '1' THEN 'Aktif' ELSE 'Tidak aktif' END \"labelStatusAktif\",
				TSPD_FILE \"file\"
            FROM TRANS_SPK_DOKTER TSPD
            LEFT JOIN REF_SPESIALIS RS ON RS.RPPS_KODE = TSPD.REF_SPESIALIS_RPPS_KODE
            LEFT JOIN MST_SMF SM ON SM.MSMF_KODE = TSPD.MST_SMF_MSMF_KODE
            $where
            ORDER BY TSPD.TSPD_ID DESC
            ");

		return $query;
	}
	
	function isLastRecordSpkDokter($idTrans, $kodePegawai) {
		$query = $this->db->query("
                SELECT 
                        CASE WHEN '$idTrans' = MAX(TSPD_ID) THEN 1
                        ELSE 0
                        END STATUS
                FROM TRANS_SPK_DOKTER
                WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                ");

		$retval = FALSE;
		if ($query->num_rows() > 0) {
			if ($query->row()->STATUS) {
				$retval = TRUE;
			}
		}

		return $retval;
	}	

	public function inRangeTanggalSpkDokter($arrParams = array()) {

		$kodePegawai = $arrParams['kodePegawai'];
		$tglAwal = $arrParams['tglAwal'];
		$tglAkhir = $arrParams['tglAkhir'];

		$addWhere = "";

		// to handle the update action which mean not validate the current ID itself
		if (!empty($arrParams['idTrans'])) {
			$idTrans = $arrParams['idTrans'];

			$addWhere .= "AND TSPD.TSPD_ID != '$idTrans'";
		}

		$query = $this->db->query("
                SELECT TSPD.TSPD_ID
                FROM TRANS_SPK_DOKTER TSPD
                WHERE 	MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                        AND TRUNC(TSPD_TGL_AWAL) <= TO_DATE('$tglAkhir', 'DD-MM-YYYY') 
                        AND TRUNC(TSPD_TGL_AKHIR) >= TO_DATE('$tglAwal', 'DD-MM-YYYY')
                        $addWhere
            ");

		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}
	
	public function dbGetAllRefJenisJabatanStruktural($params = array()) {
		$query = $this->db->query("
			SELECT * 
			FROM REF_JENIS_JAB_STRUKTURAL RJJS
			WHERE RJJS.RJJABS_ISAKTIF = '1'
			");
		
		return $query;
	}
	
	public function dbGetDataJabatanStruktural($params) {
		$criteria = array();
		if(!empty($params['idTransJabatanStruktural'])) {
			$idTransJabatanStruktural = $params['idTransJabatanStruktural'];
			$criteria[] = "TJSPEG_ID = '$idTransJabatanStruktural'";
		}
		
		if(!empty($params['kodePegawai'])) {
			$kodePegawai = $params['kodePegawai'];
			$criteria[] = "TJSP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'";
		}
		
		$addWhere = '';
		if(!empty($criteria)) {
			$addWhere = " WHERE " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
					SELECT 	TJSP.TJSPEG_ID \"id\"
							,TJSP.MST_PEGAWAI_MPG_KODE \"kodePegawai\"
							,TJSP.REF_JNS_JB_STR_RJJABS_KODE \"jenisJabatanKode\"
							,RJJS.RJJABS_NAMA \"jenisJabatanText\"
							,TJSP.TJSPEG_MASA_JABATAN \"masaJabatan\"
							,TO_CHAR(TJSP.TJSPEG_TGL_SKMULAI, 'DD-MM-YYYY') \"tanggalDitetapkanSk\"
							,TO_CHAR(TJSP.TJSPEG_TGL_SKSELESAI, 'DD-MM-YYYY') \"tanggalAkhirBerlaku\"
							,CASE WHEN TJSP.TJSPEG_ISAKTIF = '1' THEN 'true' ELSE 'false' END\"statusAktif\"
							,TO_CHAR(TJSP.TJSPEG_LASTUPDATE, 'DD-MM-YYYY') \"lastUpdate\"
							,TJSP.TJSPEG_USERUPDATE \"userUpdate\"
							,TJSP.MST_UNIT_MSU_KODE \"satuanKerjaKode\"
							,MU.MSU_NAMA \"satuanKerjaText\"
							,CASE 
							WHEN TJSP.TJSPEG_IS_PLT = '0' THEN 'Definitif'
							WHEN TJSP.TJSPEG_IS_PLT = '1' THEN 'PLT'
							WHEN TJSP.TJSPEG_IS_PLT = '2' THEN 'PLH'
							ELSE 'Unknown' 
							END \"statusPltText\"
							,TJSP.TJSPEG_IS_PLT \"statusPltKode\"
							,CASE WHEN LENGTH(TRIM(TRANSLATE(TJSP.TJSPEG_MASA_JABATAN, '.0123456789',' '))) 
							IS NULL THEN TO_CHAR(ADD_MONTHS(TJSP.TJSPEG_TGL_SKMULAI, TO_NUMBER(TJSP.TJSPEG_MASA_JABATAN)), 'DD-MM-YYYY')
							ELSE 'MASA JABATAN TIDAK DITEMUKAN.' END \"tanggalAkhirBerlaku\"
							,TJSPEG_FILE \"fileDokJabstruk\"
					FROM TRANS_JAB_STRUK_PEG TJSP
					LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJJS ON RJJS.RJJABS_KODE = TJSP.REF_JNS_JB_STR_RJJABS_KODE
					LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TJSP.MST_UNIT_MSU_KODE
					$addWhere
					ORDER BY TJSP.TJSPEG_TGL_SKMULAI DESC
				");
		
		return $query;
	}
	
	public function dbSimpanJabatanStruktural($params) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Data yang dikirim tidak valid',
			'data' => array()
		);
		
		$jenisJabatanStruktural = $params['jenisJabatanStruktural'];
		$tanggalDitetapkanJabatanStruktural = $params['tanggalDitetapkanJabatanStruktural'];
		$isPltStruktural = $params['isPltStruktural'];
		$satkerPenugasan = $params['satkerPenugasan'];
		$masaJabatanStruktural = !empty($params['masaJabatanStruktural'])? $params['masaJabatanStruktural'] : '';
		$statusAktifJabatanStruktural = $params['statusAktifJabatanStruktural'];
		$kodePegawai = $params['kodePegawai'];
		$userId = $this->session->userdata('userid');

		if($masaJabatanStruktural && !filter_var($masaJabatanStruktural, FILTER_VALIDATE_INT)) {
			$response = array(
				'status' => FALSE,
				'msg' => 'Masa jabatan harus diisi dengan angka.',
				'data' => array()
			);
			
			return $response;
		}
		
		$this->db->set('REF_JNS_JB_STR_RJJABS_KODE', $jenisJabatanStruktural);
		$this->db->set('TJSPEG_TGL_SKMULAI', "TO_DATE('$tanggalDitetapkanJabatanStruktural', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TJSPEG_IS_PLT', $isPltStruktural);
		$this->db->set('MST_UNIT_MSU_KODE', $satkerPenugasan);
		// $this->db->set('TJSPEG_MASA_JABATAN', $masaJabatanStruktural);
		$this->db->set('TJSPEG_ISAKTIF', $statusAktifJabatanStruktural);
		$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai);
		$this->db->set('TJSPEG_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TJSPEG_USERUPDATE', $userId);
		
		if(!empty($params['namaFile'])){
			$this->db->set('TJSPEG_FILE', $params['namaFile']);
		}
		
		if(!empty($params['tanggalAkhirJabatanStruktural'])){
			$tanggalAkhirBerlaku = $params['tanggalAkhirJabatanStruktural'];
			$this->db->set('TJSPEG_TGL_SKSELESAI', "TO_DATE('$tanggalAkhirBerlaku', 'DD-MM-YYYY')", FALSE);
		}

		$this->db->trans_begin();
		if(empty($params['idTransJabatanStruktural'])) {
			$idTransJabatanStruktural = $this->ora_get_sequence('SC_TRANS_JAB_STRUKTURAL');
			
			$this->db->set('TJSPEG_ID', $idTransJabatanStruktural);
			$this->db->insert('TRANS_JAB_STRUK_PEG');

		} else {
			$idTransJabatanStruktural = $params['idTransJabatanStruktural'];
			$this->db->where('TJSPEG_ID', $idTransJabatanStruktural);
			$this->db->update('TRANS_JAB_STRUK_PEG');
			
		}

		// jabatan lingkup internal RS
		if(!empty($jenisJabatanStruktural)) {

			$this->db->where("RJJS.RJJABS_ISAKTIF",'1');
			$this->db->where("RJJS.RJJABS_KODE",$jenisJabatanStruktural);
			$dataJenisJabatanStruktural = $this->db->get("REF_JENIS_JAB_STRUKTURAL RJJS");

			if($dataJenisJabatanStruktural->num_rows() > 0) {
				$rowJenisJabatanStruktural = $dataJenisJabatanStruktural->row();

				// RJJABS_KATEGORI_JAB: '"1"=Direktur Utama, "2"=Direktur, "3"=Kabag/KaInstalasi, "4"=Kasubag, "5"= PJ';
				if(in_array($rowJenisJabatanStruktural->RJJABS_KATEGORI_JAB, array('1', '2', '3')) && $statusAktifJabatanStruktural == '1') {
					$this->db->set("MST_PEGAWAI_MPG_KODE", $kodePegawai);
					$this->db->set("MST_PEGAWAI_MPG_KODE_TT_CUTI", $kodePegawai);
					$this->db->set("MSU_LASTUPDATE", 'SYSDATE', FALSE);
					$this->db->set("MSU_USERUPDATE", $userId);
					
					$this->db->where("MSU_KODE", $satkerPenugasan);
					$this->db->where("MSU_ISAKTIF", '1');
					$this->db->update("MST_UNIT MU");

				}
			}
		}

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			$response['status'] = TRUE;
			$response['msg'] = 'Data jabatan struktural berhasil disimpan.';

		} else {
			$this->db->trans_rollback();
			$response['msg'] = 'Terjadi kesalahan saat menyimpan data jabatan struktural.';
		}
		
		return $response;
	}

	public function jabStrukIsExist($idTransJabatanStruktural = '', $refJabStruk = '', $MST_UNIT_MSU_KODE = '')
	{
		//$ret['error'] adalah penanda bahwa ada ketidaknormalan.
		$ret = array('isExist'=>'false',
			  'error'=>'0',
			  'nama'=>'',
			  'jabatan'=>'',
			  'msg'=>'Belum ada yang menjabat sebelumnya.');
		$where = '';
		if($idTransJabatanStruktural != ''){
			$where = " AND TJSPEG.TJSPEG_ID != '".$idTransJabatanStruktural."'";
		}
		$sql = "SELECT TJSPEG.TJSPEG_ID \"idTransJabatanStruktural\"
					,MP.MPG_GELAR_DEPAN || MP.MPG_NAMA || MP.MPG_GELAR_BELAKANG || ' (' || MP.MPG_KODE || ')' \"nama\"
					,RJJABS.RJJABS_NAMA \"jabatan\"
				FROM TRANS_JAB_STRUK_PEG TJSPEG
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TJSPEG.MST_PEGAWAI_MPG_KODE
				LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJJABS ON RJJABS.RJJABS_KODE = TJSPEG.REF_JNS_JB_STR_RJJABS_KODE
				WHERE TJSPEG.REF_JNS_JB_STR_RJJABS_KODE = '".$refJabStruk."'
					AND TJSPEG.MST_UNIT_MSU_KODE = '".$MST_UNIT_MSU_KODE."'
					AND TJSPEG.TJSPEG_ISAKTIF = '1'".$where;
		$q = $this->db->query($sql);
		$result = $q->result_array();
		if(!empty($result)){
			if(count($result) > 1 ){
				$namaPejabat = '';
				foreach ($result as $value) {
					if($namaPejabat != ''){
						$namaPejabat .= ', '.$value['nama'];
					}
					else{
						$namaPejabat = $value['nama'];
					}
				}

				$ret = array('isExist'=>'true',
			  		  'error'=>'1',
					  'nama'=>$namaPejabat,
					  'jabatan'=> $result['0']['jabatan'],
					  'msg'=>'Terdapat lebih dari satu jabatan struktural pada jabatan '.$result['0']['jabatan'].' dalam satu unit. Yaitu oleh : '.$namaPejabat.'.');
			}
			else{
				$ret = array('isExist'=>'true',
			  		  'error'=>'0',
					  'nama'=>$result['0']['nama'],
					  'jabatan'=>$result['0']['jabatan'],
					  'msg'=>'Data jabatan sebelumnya ditemukan.');
			}
		}
		return $ret;
	}

	public function getPendidikanPegawai($kodePegawai = '')
	{	
		$sql = 'SELECT TPENPEG_ID AS VAL, TPENPEG_NAMA_SEKOLAH AS TEXT FROM TRANS_PENDIDIKAN_PEGAWAI WHERE TPENPEG_IS_PEGAWAI = \'1\' AND TPENPEG_ISAKTIF = \'1\' AND MST_PEGAWAI_MPG_KODE = \''.$kodePegawai.'\'';
		$query = $this->db->query($sql);
		return $query->result_array();

	}
	public function getRefPendidikan()
	{
		$sql = "SELECT RPE_KODE, RPE_NAMA, RPE_TINGKAT FROM REF_PENDIDIKAN WHERE RPE_ISAKTIF = '1' ORDER BY RPE_NOURUT ASC"; 
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getMstPerguruanTinggi() {
		$sql = "
                        SELECT
                                MPTI_KODE as VAL,
                                MPTI_NAMA as TEXT
                        FROM MST_PERGURUAN_TINGGI MPT
                        WHERE   MPTI_ISAKTIF = '1'
                        ORDER BY MPTI_NAMA
                ";

		$query = $this->db->query($sql);

		return $query;
	}
	public function getMstTimKredensialPegawai() {
		$sql = "
                        SELECT
                                MTKRED_KODE as VAL,
                                MTKRED_NAMA as TEXT
                        FROM MST_TIM_KREDENSIAL
                        WHERE   MTKRED_ISAKTIF = '1'
                        ORDER BY MTKRED_NAMA
                ";

		$query = $this->db->query($sql);

		return $query;
	}

	public function getRuangKredensialPegawai($q = '') {
		if($q!=''){
			$q = "AND UPPER(MSRRS_NAMA) LIKE UPPER('%".$q."%')";
		}
		$sql = "
                        SELECT
                                MSRRS_KODE as VAL,
                                MSRRS_NAMA as TEXT
                        FROM MST_RUANG_RS
                        WHERE   MSRRS_ISAKTIF = '1'
                        $q
                        ORDER BY MSRRS_NAMA
                ";

		$query = $this->db->query($sql);

		return $query;
	}
	
	public function getMstHubunganKeluarga() {
		$sql = "
                        SELECT RHK_KODE AS VAL
							,RHK_NAMA AS TEXT
						FROM REF_HUBUNGAN_KELUARGA RHK
						WHERE RHK_ISAKTIF = '1'
						ORDER BY RHK_NAMA
                ";

		$query = $this->db->query($sql);

		return $query;
	}
	public function getMstAgama() {
		$sql = "
                       	SELECT RAG_KODE AS VAL
							,RAG_NAMA AS TEXT
						FROM REF_AGAMA RAG
						WHERE RAG_ISAKTIF = '1'
						ORDER BY RAG_NAMA
                ";

		$query = $this->db->query($sql);

		return $query;
	}
	public function getRefPekerjaan() {
		$sql = "
                       	SELECT RPK_KODE AS VAL
							, RPK_NAMA AS TEXT
						FROM REF_PEKERJAAN RPK
						WHERE RPK_ISAKTIF = '1'
						ORDER BY RPK_NAMA
                ";

		$query = $this->db->query($sql);

		return $query;
	}
	public function getMstMarital() {
		$sql = "
                       	SELECT RMA_KODE AS VAL
							,RMA_NAMA AS TEXT
						FROM REF_MARITAL RMA
						WHERE RMA_ISAKTIF = '1'
						ORDER BY RMA_NAMA
                ";

		$query = $this->db->query($sql);

		return $query;
	}

	public function getMstGoldar() {
		$sql = "
                       	SELECT RGD_KODE AS VAL
							,RGD_NAMA AS TEXT
						FROM REF_GOLDAR RGD
						WHERE RGD_ISAKTIF = '1'
						ORDER BY RGD_NAMA
                ";

		$query = $this->db->query($sql);

		return $query;
	}
	
	public function getMstNegara() {
		$sql = "
                       	SELECT RNE_KODE AS VAL
							,RNE_NAMA AS TEXT
						FROM REF_NEGARA RNE
						WHERE RNE_ISAKTIF = '1'
						ORDER BY RNE_NAMA
                ";

		$query = $this->db->query($sql);

		return $query;
	}
	
	public function getDataKel($kodePegawai)
	{
		$sql = "SELECT MKP_KODE, MKP_NAMA FROM MST_KELUARGA_PEGAWAI WHERE MST_PEGAWAI_MPG_KODE = '".$kodePegawai."' ORDER BY LOWER(MKP_NAMA) ASC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function dbSimpanRiwayatPendidikan($post)
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Gagal menyimpan saat memproses query, mohon hubungi administrator.',
			'data' => array()
		);

		$this->db->set('TPENPEG_IS_PEGAWAI', $post['status_kepegawaian']);

		if($post['status_kepegawaian'] == '0'){
			$this->db->set('MST_KLG_PEG_MKP_KODE', $post['mst_klg_peg']);
		}

		$this->db->set('MST_PEGAWAI_MPG_KODE', $post['kodePegawai']);

		$this->db->set('REF_PENDIDIKAN_RPE_KODE', $post['refPendidikan']);

		$hidden_rpe_tingkat = (int)$post['hidden_rpe_tingkat'];

		if($hidden_rpe_tingkat < 4){
			/*ini dibuat karena disuruh pak amir untuk MST_SEK_NON_UNIV_MSNU_KODE dikosongi dulu*/
			/* $this->db->set('MST_SEK_NON_UNIV_MSNU_KODE', $post['tempat_pendidikan']); */
			$this->db->set('TPENPEG_NAMA_SEKOLAH', $post['text_tempat_pendidikan']);	
		}
		else{
			$nama_univ = $this->getRefPendidikanById($post['select_tempat_pendidikan']);
			$this->db->set('MST_PERGURUAN_TINGGI_MPTI_KODE', $post['select_tempat_pendidikan']);
			$this->db->set('TPENPEG_NAMA_SEKOLAH', $nama_univ);	
		}
		$this->db->set('TPENPEG_MULAI', 'TO_DATE(\''.$post["tgl_mulai_pendidikan"].'\', \'MM/DD/YYYY\')', false);

		$this->db->set('TPENPEG_SELESAI', 'TO_DATE(\''.$post["tgl_selesai_pendidikan"].'\', \'MM/DD/YYYY\')', false);

		$this->db->set('TPENPEG_NO_IJAZAH', $post['no_ijazah']);

		$this->db->set('TPENPEG_TGL_IJAZAH', 'TO_DATE(\''.$post["tgl_ijazah"].'\', \'MM/DD/YYYY\')', false);

		if($post['file_ijazah'] != ''){
			$this->db->set('TPENPEG_FILE', $post['file_ijazah']);
		}

		$this->db->set('TPENPEG_ISAKTIF', '1');

		$this->db->set('TPENPEG_LASTUPDATE', "SYSDATE", FALSE);

		$this->db->set('TPENPEG_USERUPDATE', $post['user']);

		$this->db->set('TPENPEG_IS_LULUS', $post['status_lulus']);

		// $this->db->set('REF_KAT_PEND_RKP_KODE', $post['kategori_pendidikan']);

		$this->db->set('REF_KAT_PEND_RKP_KODE', $post['parent_kat_pendidikan']);

		if(!$post['jurusan']){
			$post['jurusan'] = '';
		}
		$this->db->set('MST_PROG_STUDI_MPS_KODE', $post['jurusan']);		

		if($post['file_verif'] != ''){
			$this->db->set('TPENPEG_FILE_VERIF', $post['file_verif']);
		}

		$this->db->set('TPENPEG_IS_DIAKUI_RS', $post['is_diakui_rs_riwpen']);

		if($post['file_status_belajar_riwpen'] != ''){
			$this->db->set('TPENPEG_FILE_SURAT_TUGAS_IBEL', $post['file_status_belajar_riwpen']);
		}

		if($post['file_pendidikan_uploadGelar'] != ''){
			$this->db->set('TPENPEG_FILE_GELAR', $post['file_pendidikan_uploadGelar']);
		}

		$this->db->set('TPENPEG_STATUS_PENDIDIKAN', $post['status_belajar_riwpen']);

		if($post['isverif_data_sdm'] == '1'){
			$this->db->set('TPENPEG_ISVERIF_DATA_SDM', '1');
			$this->db->set('TPENPEG_TGL_VERIF_DATA', "SYSDATE", FALSE);
		} 

		if($post['idTransPendidikan'] == ''){

			$this->db->set('TPENPEG_ID', 'SC_TRANS_PENDIDIKAN_PEGAWAI.NEXTVAL',false);
			$this->db->set('TPENPEG_INSERTDATE', "SYSDATE", FALSE);
			$this->db->set('TPENPEG_USERINSERT', $post['user']);
			

			$save = $this->db->insert('TRANS_PENDIDIKAN_PEGAWAI');

		}
		else{
			$this->db->where('TPENPEG_ID', $post['idTransPendidikan']);
			$save = $this->db->update('TRANS_PENDIDIKAN_PEGAWAI');
		}
		if($save){
			$data = $this->getRiwayatPendidikan($post['kodePegawai']);
			$response = array(
				'status' => true,
				'msg' => 'Berhasil menyimpan data.',
				'data' => $data
			);
		}
		return $response;
	}

	public function getRiwayatPendidikan($MST_PEGAWAI_MPG_KODE)
	{
		$sql = 'SELECT TPENPEG.TPENPEG_ID "id", 
				TPENPEG.TPENPEG_IS_PEGAWAI "is_pegawai",
				TPENPEG.TPENPEG_IS_LULUS "is_lulus",
				(CASE WHEN TPENPEG.TPENPEG_IS_PEGAWAI = \'0\' THEN MKP.MKP_NAMA ELSE MPG.MPG_NAMA END) "nama",
				TPENPEG.TPENPEG_NAMA_SEKOLAH "tempat_pendidikan_view",
				TPENPEG.MST_KLG_PEG_MKP_KODE "ref_keluarga_pegawai",
				RPE.RPE_NAMA "jenjang_pendidikan_text",
				RPE.RPE_KODE "jenjang_pendidikan",
				(CASE WHEN RPE.RPE_TINGKAT < \'4\' THEN TPENPEG.TPENPEG_NAMA_SEKOLAH
				ELSE TPENPEG.MST_PERGURUAN_TINGGI_MPTI_KODE END) "tempat_pendidikan",
				RPE.RPE_TINGKAT "hidden_rpe_tingkat",
				TO_CHAR(TPENPEG.TPENPEG_MULAI, \'DD-MM-YYYY\') "tgl_mulai",
				TO_CHAR(TPENPEG.TPENPEG_SELESAI, \'DD-MM-YYYY\') "tgl_selesai",
				TPENPEG.TPENPEG_NO_IJAZAH "no_ijazah",
				TO_CHAR(TPENPEG.TPENPEG_TGL_IJAZAH, \'DD-MM-YYYY\') "tgl_ijazah",
				(CASE WHEN TPENPEG.TPENPEG_IS_LULUS= \'0\' THEN \'BELUM\' ELSE \'LULUS\' END) "status_lulus",
				TPENPEG.TPENPEG_FILE "file_ijazah",
				TPENPEG.TPENPEG_FILE_VERIF "file_verif",
				TPENPEG.MST_PROG_STUDI_MPS_KODE "mps_kode",
				TPENPEG.REF_KAT_PEND_RKP_KODE "parent_kat_pendidikan",
				(
					SELECT DISTINCT REF_KAT_PEND_RKP_KODE
					FROM MAP_PRODI_PEND_KETENAGAKERJAAN MPPK
					WHERE MPPK.REF_PENDIDIKAN_RPE_KODE = TPENPEG.REF_PENDIDIKAN_RPE_KODE
						AND MPPK.MST_PROG_STUDI_MPS_KODE = TPENPEG.MST_PROG_STUDI_MPS_KODE
				) AS "kategori_pendidikan",

				MPS.MPS_NAMA "mps_nama",
				TPENPEG.TPENPEG_FILE_SURAT_TUGAS_IBEL "file_status_belajar_riwpen",
				TPENPEG.TPENPEG_STATUS_PENDIDIKAN "status_ijin_belajar",
				TPENPEG.TPENPEG_FILE_GELAR "file_pendidikan_uploadGelar",
				(CASE 
				WHEN TPENPEG.TPENPEG_STATUS_PENDIDIKAN= \'1\' THEN \'Ijin Belajar\' 
				WHEN TPENPEG.TPENPEG_STATUS_PENDIDIKAN= \'2\' THEN \'Tugas Belajar\' 
				ELSE \'Lainnya\' END) "status_ijin_belajar_text",
				(CASE WHEN TPENPEG.TPENPEG_ISVERIF_DATA_SDM = \'1\' THEN \'true\' ELSE \'false\' END) "verif",
				TPENPEG.TPENPEG_IS_DIAKUI_RS AS "is_diakui_rs_riwpen"
				FROM TRANS_PENDIDIKAN_PEGAWAI TPENPEG 
				LEFT JOIN MST_KELUARGA_PEGAWAI MKP ON MKP.MKP_KODE = TPENPEG.MST_KLG_PEG_MKP_KODE 
				LEFT JOIN MST_PERGURUAN_TINGGI MPTI ON MPTI.MPTI_KODE = TPENPEG.MST_PERGURUAN_TINGGI_MPTI_KODE 
				LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPENPEG.MST_PEGAWAI_MPG_KODE
				LEFT JOIN REF_PENDIDIKAN RPE ON RPE.RPE_KODE = TPENPEG.REF_PENDIDIKAN_RPE_KODE
				LEFT JOIN MST_PROGRAM_STUDI MPS ON MPS.MPS_KODE = TPENPEG.MST_PROG_STUDI_MPS_KODE
				WHERE TPENPEG.TPENPEG_ISAKTIF = \'1\' AND TPENPEG.MST_PEGAWAI_MPG_KODE = \''.$MST_PEGAWAI_MPG_KODE.'\'
				ORDER BY TPENPEG.TPENPEG_SELESAI ASC, TPENPEG.TPENPEG_TGL_IJAZAH ASC
				';
				// echo '<pre>';var_dump($sql);echo '</pre>';die();
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function verifDataPendidikanPegawai($TPENPEG_ID)
	{
		$ret = array('status'=>false,
					 'msg'=>'Data tidak ditemukan. Silahkan refresh halaman dan coba lagi.');
		$this->db->select('TPENPEG_ISVERIF_DATA_SDM, TPENPEG_TGL_VERIF_DATA, TPENPEG_USER_VERIF_DATE');
		$getVerif = $this->db->get_where('TRANS_PENDIDIKAN_PEGAWAI', array('TPENPEG_ID'=> $TPENPEG_ID));
		$dataVerif = $getVerif->row_array();
		$userId = $this->session->userdata('userid');
		if(!empty($dataVerif)){
			if($dataVerif['TPENPEG_ISVERIF_DATA_SDM'] == '0'){
				$this->db->set("TPENPEG_ISVERIF_DATA_SDM", "1");
				$this->db->set("TPENPEG_TGL_VERIF_DATA", "SYSDATE", FALSE);
				$this->db->set("TPENPEG_USER_VERIF_DATE", $userId );
				$this->db->where('TPENPEG_ID', $TPENPEG_ID);
				$statusUpdate = $this->db->update('TRANS_PENDIDIKAN_PEGAWAI');
				if($statusUpdate){
					$ret['status'] = true;
					$ret['msg'] = "Berhasil Verifikasi.";
				}
				else{
					$ret['status'] = false;
					$ret['msg'] = "Gagal Verifikasi.";	
				}
			}
			else{
				$this->db->set("TPENPEG_ISVERIF_DATA_SDM", "0");
				$this->db->set("TPENPEG_TGL_VERIF_DATA", "");
				$this->db->set("TPENPEG_USER_VERIF_DATE","" );
				$this->db->where('TPENPEG_ID', $TPENPEG_ID);
				$statusUpdate = $this->db->update('TRANS_PENDIDIKAN_PEGAWAI');
				if($statusUpdate){
					$ret['status'] = true;
					$ret['msg'] = "Berhasil Unverif.";
				}
				else{
					$ret['status'] = false;
					$ret['msg'] = "Gagal Unverif.";	
				}
			}
		}
		return $ret;
	}
	public function deleteDataPendidikanPegawai($kodePegawai, $TPENPEG_ID)
	{
		$this->db->where(array('TPENPEG_ID'=>$TPENPEG_ID,
								'MST_PEGAWAI_MPG_KODE'=>$kodePegawai));
		$doDelete = $this->db->delete('TRANS_PENDIDIKAN_PEGAWAI');
		$errorDb = $this->db->error();
		if ($errorDb['code'] != '') {
		    $msg = 'Error! ['.$errorDb['message'].']';
		    $status = false;
		}  else if (!$this->db->affected_rows()) {
		    $msg = 'Data yang akan dihapus tidak ditemukan, mohon muat ulang halaman.';
		    $status = false;
		} else {
		    $msg = 'Berhasil menghapus.';
		    $status = true;
		}

		$return = array(
			'msg'=>$msg,
			'status'=>$status,
		);

		return $return;
	}
	
	public function deleteDataKetenagakerjaan($kodePegawai, $TKTK_ID) {
		
		$maxTktk = $this->db->query("SELECT * FROM (SELECT TKTK_ID
													FROM TRANS_KETENAGAKERJAAN
													WHERE MST_PEG_MPG_KODE = '$kodePegawai'
												ORDER BY TKTK_TGL_AWAL DESC)
												WHERE rownum=1")->row();
		
		$dataKetenagakerjaan = $this->db->query("SELECT RJK.RJKTK_MDUI_JENIS AS JENIS_MDUI,
       													TO_CHAR(TK.TKTK_TGL_AWAL, 'DD-MM-YYYY') AS TANGGAL_AWAL
												FROM TRANS_KETENAGAKERJAAN TK
												JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
												WHERE TK.TKTK_ID = $TKTK_ID
												AND TK.MST_PEG_MPG_KODE = $kodePegawai")->row();
		
		$this->db->trans_begin();
		
		if ($maxTktk->TKTK_ID == $TKTK_ID) {
			
			$secondMaxTktk = $this->db->query("SELECT TKTK_ID,
											TO_CHAR(TKTK_TGL_AWAL, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_AWAL,
											CASE WHEN ADD_MONTHS(TKTK_TGL_AWAL, 60) > SYSDATE THEN '1' ELSE '0' END AS IS_ACTIVABLE
											FROM TRANS_KETENAGAKERJAAN WHERE TKTK_ID =
												(SELECT * FROM (SELECT TKTK_ID
													FROM TRANS_KETENAGAKERJAAN
													WHERE MST_PEG_MPG_KODE = '$kodePegawai'
													AND TKTK_ID != $TKTK_ID
												ORDER BY TKTK_TGL_AWAL DESC)
												WHERE rownum=1)")->row();
			
			if ($secondMaxTktk->IS_ACTIVABLE == '1') {
				$ntglAkhirTktk = "ADD_MONTHS(TO_DATE('" . $secondMaxTktk->TANGGAL_AWAL . "', 'DD-MM-YYYY HH24:MI:SS'), 60)";
				$this->db->set('TKTK_ISAKTIF', '1');
				$this->db->set('TKTK_TGL_AKHIR', $ntglAkhirTktk, false);
				$this->db->where(array('TKTK_ID'=>$secondMaxTktk->TKTK_ID, 'MST_PEG_MPG_KODE'=>$kodePegawai));
				$this->db->update('TRANS_KETENAGAKERJAAN');
			}
		}
		
		$this->db->where(array('TKTK_ID'=>$TKTK_ID,
								'MST_PEG_MPG_KODE'=>$kodePegawai));
		$doDelete = $this->db->delete('TRANS_KETENAGAKERJAAN');
		
		
		
		if ($dataKetenagakerjaan && ($dataKetenagakerjaan->JENIS_MDUI == '1' || $dataKetenagakerjaan->JENIS_MDUI == '2')) {
			$tglAkhir = $dataKetenagakerjaan->TANGGAL_AWAL . ' ' . '23:59:59';
			$tglAwal = $dataKetenagakerjaan->TANGGAL_AWAL . ' ' . '00:00:00';
			
			$this->db->query("DELETE FROM MAP_DOKTER_UNIT_INSTALASI
								WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
								AND MDUI_TGL_AWAL = TO_DATE('" . $tglAwal . "', 'DD-MM-YYYY HH24:MI:SS')
								AND MDUI_TGL_AKHIR = ADD_MONTHS(TO_DATE('" . $tglAkhir . "', 'DD-MM-YYYY HH24:MI:SS'), 60)");
			
			$q = $this->db->query("SELECT MDUI_ID, TO_CHAR(MDUI_TGL_AWAL, 'DD-MM-YYYY') AS MDUI_TGL_AWAL FROM MAP_DOKTER_UNIT_INSTALASI
									WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
									AND MDUI_TGL_AKHIR = TO_DATE('" . $tglAkhir . "', 'DD-MM-YYYY HH24:MI:SS') - 1");
			
			if ($q->result() > 0) {
				foreach ($q->result() as $row) {
					/** Update old active Map dokter unit instalasi */
					$ntglAkhir = "ADD_MONTHS(TO_DATE(CONCAT('" . $row->MDUI_TGL_AWAL. "', '23:59:59'), 'DD-MM-YYYY HH24:MI:SS'), 60)";
					$this->db->set('MDUI_TGL_AKHIR', $ntglAkhir, FALSE);
					$this->db->set('MDUI_ISAKTIF', '1');
					$this->db->where('MDUI_ID', $row->MDUI_ID);
					$this->db->update('MAP_DOKTER_UNIT_INSTALASI');
				}
			}
		}
		
//		$errorDb = $this->db->error();
//		if ($errorDb['code'] != '') {
//		    $msg = 'Error! ['.$errorDb['message'].']';
//		    $status = false;
//		}  else if (!$this->db->affected_rows()) {
//		    $msg = 'Data yang akan dihapus tidak ditemukan, mohon muat ulang halaman.';
//		    $status = false;
//		} else {
//		    $msg = 'Berhasil menghapus.';
//		    $status = true;
//		}
		
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$msg = 'Data gagal dihapus, mohon muat ulang halaman.';
			$status = false;
		} else {
			$this->db->trans_commit();
			$msg = 'Berhasil menghapus.';
			$status = true;
		}
		
		return array(
			'msg'=>$msg,
			'status'=>$status,
		);
	}

	public function deleteDataKredensialPegawai($kodePegawai, $TKREDP_ID)
	{
		$this->db->where(array('TKREDP_ID'=>$TKREDP_ID,
								'MST_PEGAWAI_MPG_KODE'=>$kodePegawai));
		$doDelete = $this->db->delete('TRANS_KREDENSIAL_PEGAWAI');
		$errorDb = $this->db->error();
		if ($errorDb['code'] != '') {
		    $msg = 'Error! ['.$errorDb['message'].']';
		    $status = false;
		}  else if (!$this->db->affected_rows()) {
		    $msg = 'Data yang akan dihapus tidak ditemukan, mohon muat ulang halaman.';
		    $status = false;
		} else {
		    $msg = 'Berhasil menghapus.';
		    $status = true;
		}

		$return = array(
			'msg'=>$msg,
			'status'=>$status,
		);

		return $return;
	}
	
	public function deleteDataPenugasan($kodePegawai, $tupId)
	{
		$this->db->where(array('TUP_ID'=>$tupId,
								'MST_PEGAWAI_MPG_KODE'=>$kodePegawai));
		$doDelete = $this->db->delete('TRANS_UNIT_PEGAWAI');
		$errorDb = $this->db->error();
		if ($errorDb['code'] != '') {
		    $msg = 'Error! ['.$errorDb['message'].']';
		    $status = false;
		}  else if (!$this->db->affected_rows()) {
		    $msg = 'Data yang akan dihapus tidak ditemukan, mohon muat ulang halaman.';
		    $status = false;
		} else {
		    $msg = 'Berhasil menghapus.';
		    $status = true;
		}

		$return = array(
			'msg'=>$msg,
			'status'=>$status,
		);

		return $return;
	}
	public function deleteDataGolonganPegawai($kodePegawai, $TGP_ID)
	{
		$this->db->where(array('TGP_ID'=>$TGP_ID,
								'MST_PEGAWAI_MPG_KODE'=>$kodePegawai));
		$doDelete = $this->db->delete('TRANS_GOLONGAN_PEGAWAI');
		$errorDb = $this->db->error();
		if ($errorDb['code'] != '') {
		    $msg = 'Error! ['.$errorDb['message'].']';
		    $status = false;
		} else if (!$this->db->affected_rows()) {
		    $msg = 'Data yang akan dihapus tidak ditemukan, mohon muat ulang halaman.';
		    $status = false;
		} else {
		    $msg = 'Berhasil menghapus.';
		    $status = true;
		}

		$return = array(
			'msg'=>$msg,
			'status'=>$status,
		);

		return $return;
	}
	public function deleteDataJabFungsional($kodePegawai, $TJFPEG_ID)
	{
		$this->db->where(array('TJFPEG_ID'=>$TJFPEG_ID,
								'MST_PEGAWAI_MPG_KODE'=>$kodePegawai));
		$doDelete = $this->db->delete('TRANS_JAB_FUNGSIONAL_PEG');
		$errorDb = $this->db->error();
		if ($errorDb['code'] != '') {
		    $msg = 'Error! ['.$errorDb['message'].']';
		    $status = false;
		}  else if (!$this->db->affected_rows()) {
		    $msg = 'Data yang akan dihapus tidak ditemukan, mohon muat ulang halaman.';
		    $status = false;
		} else {
		    $msg = 'Berhasil menghapus.';
		    $status = true;
		}

		$return = array(
			'msg'=>$msg,
			'status'=>$status,
		);

		return $return;
	}
		public function deleteDataJabatanStruktural($kodePegawai, $TJSPEG_ID)
	{
		$this->db->where(array('TJSPEG_ID'=>$TJSPEG_ID,
								'MST_PEGAWAI_MPG_KODE'=>$kodePegawai));
		$doDelete = $this->db->delete('TRANS_JAB_STRUK_PEG');
		$errorDb = $this->db->error();
		if ($errorDb['code'] != '') {
		    $msg = 'Error! ['.$errorDb['message'].']';
		    $status = false;
		}  else if (!$this->db->affected_rows()) {
		    $msg = 'Data yang akan dihapus tidak ditemukan, mohon muat ulang halaman.';
		    $status = false;
		} else {
		    $msg = 'Berhasil menghapus.';
		    $status = true;
		}

		$return = array(
			'msg'=>$msg,
			'status'=>$status,
		);

		return $return;
	}
	public function deleteDataPenghargaan($kodePegawai, $TPENGP_ID)
	{
		$this->db->where(array('TPENGP_ID'=>$TPENGP_ID,
								'MST_PEGAWAI_MPG_KODE'=>$kodePegawai));
		$doDelete = $this->db->delete('TRANS_PENGHARGAAN_PEGAWAI');
		$errorDb = $this->db->error();
		if ($errorDb['code'] != '') {
		    $msg = 'Error! ['.$errorDb['message'].']';
		    $status = false;
		}  else if (!$this->db->affected_rows()) {
		    $msg = 'Data yang akan dihapus tidak ditemukan, mohon muat ulang halaman.';
		    $status = false;
		} else {
		    $msg = 'Berhasil menghapus.';
		    $status = true;
		}

		$return = array(
			'msg'=>$msg,
			'status'=>$status,
		);

		return $return;
	}
	public function deleteDataKeluargaPegawai($kodePegawai, $MKP_KODE)
	{
		$this->db->where(array('MKP_KODE'=>$MKP_KODE,
								'MST_PEGAWAI_MPG_KODE'=>$kodePegawai));
		$doDelete = $this->db->delete('MST_KELUARGA_PEGAWAI');
		$errorDb = $this->db->error();
		if ($errorDb['code'] != '') {
		    $msg = 'Error! ['.$errorDb['message'].']';
		    $status = false;
		}  else if (!$this->db->affected_rows()) {
		    $msg = 'Data yang akan dihapus tidak ditemukan, mohon muat ulang halaman.';
		    $status = false;
		} else {
		    $msg = 'Berhasil menghapus.';
		    $status = true;
		}

		$return = array(
			'msg'=>$msg,
			'status'=>$status,
		);

		return $return;
	}
	public function deleteDataStrPegawai($kodePegawai, $TSTRP_ID)
	{
		$this->db->where(array('TSTRP_ID'=>$TSTRP_ID,
								'MST_PEGAWAI_MPG_KODE'=>$kodePegawai));
		$doDelete = $this->db->delete('TRANS_STR_PEGAWAI');
		$errorDb = $this->db->error();
		if ($errorDb['code'] != '') {
		    $msg = 'Error! ['.$errorDb['message'].']';
		    $status = false;
		}  else if (!$this->db->affected_rows()) {
		    $msg = 'Data yang akan dihapus tidak ditemukan, mohon muat ulang halaman.';
		    $status = false;
		} else {
		    $msg = 'Berhasil menghapus.';
		    $status = true;
		}

		$return = array(
			'msg'=>$msg,
			'status'=>$status,
		);

		return $return;
	}
	public function deleteDataCorpGrade($kodePegawai, $TCGP_ID)
	{
		$this->db->where(array('TCGP_ID'=>$TCGP_ID,
								'MST_PEGAWAI_MPG_KODE'=>$kodePegawai));
		$doDelete = $this->db->delete('TRANS_CORP_GRADE_PEG');
		$errorDb = $this->db->error();
		if ($errorDb['code'] != '') {
		    $msg = 'Error! ['.$errorDb['message'].']';
		    $status = false;
		}  else if (!$this->db->affected_rows()) {
		    $msg = 'Data yang akan dihapus tidak ditemukan, mohon muat ulang halaman.';
		    $status = false;
		} else {
		    $msg = 'Berhasil menghapus.';
		    $status = true;
		}

		$return = array(
			'msg'=>$msg,
			'status'=>$status,
		);

		return $return;
	}
	public function getRefPendidikanById($id)
	{
		$sql = "SELECT MPTI_NAMA FROM MST_PERGURUAN_TINGGI WHERE MPTI_KODE ='".$id."'";
		$query = $this->db->query($sql);
		$nama = $query->row_array();
		$ret = '';
		if(!empty($nama)){
			$ret = $nama['MPTI_NAMA'];
		}
		return $ret;
	}

	public function getMapKategoriPendidikan($where)
	{
		$sql = "
			SELECT RKP.RKP_KODE, RKP.RKP_NAMA
			FROM  REF_KATEGORI_PENDIDIKAN RKP
			LEFT JOIN MAP_REF_KAT_PENDIDIKAN MRKP  ON '|' || MRKP.REF_KAT_PEND_RKP_KODE || '|' LIKE '%|' || RKP.RKP_KODE || '|%'
			LEFT JOIN REF_PENDIDIKAN RP ON RP.RPE_KODE = MRKP.REF_PENDIDIKAN_RPE_KODE
			WHERE MRKP.REF_PENDIDIKAN_RPE_KODE = '$where'
				AND RKP.RKP_ISAKTIF = '1'
				AND MRKP.MRKP_ISAKTIF = '1'
		";
		$query = $this->db->query($sql);
	return $query->result_array();
	}

	public function getSubKategoriPendidikan($params = array())
	{
		$addWhere = "";
		if(!empty($params['ref_pendidikan'])) {
			$ref_pendidikan = $params['ref_pendidikan'];
			$addWhere .= "AND REF_PENDIDIKAN_RPE_KODE = '{$ref_pendidikan}'";
			
		}

		if(!empty($params['parent_kat_pendidikan'])) {
			$parent_kat_pendidikan = $params['parent_kat_pendidikan'];
			$addWhere .= "AND RKP_PARENT_KATEGORI = '{$parent_kat_pendidikan}'";
			
		}

		$sql = "
			SELECT RKP.RKP_KODE, RKP.RKP_NAMA
			FROM  REF_KATEGORI_PENDIDIKAN RKP
			JOIN MAP_PRODI_PEND_KETENAGAKERJAAN MPPK ON MPPK.REF_KAT_PEND_RKP_KODE = RKP.RKP_KODE
			JOIN REF_PENDIDIKAN RP ON RP.RPE_KODE = MPPK.REF_PENDIDIKAN_RPE_KODE
			WHERE RKP.RKP_ISAKTIF = '1'
				AND MPPKT_ISAKTIF = '1'
				$addWhere
			GROUP BY RKP.RKP_KODE, RKP.RKP_NAMA
			ORDER BY RKP.RKP_NAMA
		    ";
		$query = $this->db->query($sql);
    	return $query->result_array();
	}

	public function getKategoriKetenagakerjaan($ref_pendidikan, $kategori_pendidikan)
	{
		$this->db->select('REF_KAT_KETNGKERJA_RKATK_KODE');
		$tktk = $this->db->get_where('MAP_JNS_KTNAGAKRJ_PEND', array('REF_PENDIDIKAN_RPE_KODE'=>$ref_pendidikan, 'REF_KAT_PEND_RKP_KODE'=>$kategori_pendidikan, 'MJKP_ISAKTIF'=>'1'));
		//$x = $this->db->last_query(); pr($x);
		return $tktk->result_array();
	}
	public function getMapMstProdi($ref_pendidikan, $kategori_pendidikan, $kategori_ketenagakerjaan)
	{
		$where_kategori_ketenagakerjaan = ''; 
		foreach ($kategori_ketenagakerjaan as $key => $value) {
			if($key === 0){
				$where_kategori_ketenagakerjaan .= " AND (MPPK.REF_KAT_KETNGKERJA_RKATK_KODE = '".$value['REF_KAT_KETNGKERJA_RKATK_KODE']."'";
			} 
			else{
				$where_kategori_ketenagakerjaan .= ' OR MPPK.REF_KAT_KETNGKERJA_RKATK_KODE = '.$value['REF_KAT_KETNGKERJA_RKATK_KODE'];
			}
		}
		if($where_kategori_ketenagakerjaan != ''){
			$where_kategori_ketenagakerjaan .= ')';			
		}
		
		$sql = "SELECT MPS.MPS_KODE
					,MPS.MPS_NAMA
				FROM MST_PROGRAM_STUDI MPS
				INNER JOIN MAP_PRODI_PEND_KETENAGAKERJAAN MPPK ON MPPK.MST_PROG_STUDI_MPS_KODE = MPS.MPS_KODE
				WHERE MPPK.REF_PENDIDIKAN_RPE_KODE = '".$ref_pendidikan."'
					AND MPPK.REF_KAT_PEND_RKP_KODE = '".$kategori_pendidikan."'
					".$where_kategori_ketenagakerjaan."
					AND MPS.MPS_ISAKTIF= '1'
					AND MPPK.MPPKT_ISAKTIF= '1'
				ORDER BY MPS.MPS_NAMA ASC";
		$query = $this->db->query($sql);
    	return $query->result_array();
	}

	public function dbSimpanStrPegawai($post)
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Gagal menyimpan saat memproses query, mohon hubungi administrator.',
			'data' => array()
		);

		$this->db->set('MST_PEGAWAI_MPG_KODE', $post['kodePegawai']);
		$this->db->set('REF_SPESIALIS_RPPS_KODE', $post['spesialis']);
		$this->db->set('MST_LEMB_PEMB_STR_MLPS_KODE', $post['lembaga_pembuat_str']);
		$this->db->set('TSTRP_NOSK', $post['no_sk']);
		$this->db->set('TSTRP_TGLSK', "TO_DATE('".$post['tgl_sk']."', 'MM/DD/YYYY')", FALSE);
		$this->db->set('TSTRP_TGL_AWAL', "TO_DATE('".$post['tgl_awal']."', 'MM/DD/YYYY')", FALSE); 
		$this->db->set('TSTRP_TGL_AKHIR', "TO_DATE('".$post['tgl_akhir']."', 'MM/DD/YYYY')", FALSE );
		$this->db->set('TSTRP_NO_SURAT_VERIF', $post['no_surat_verif_str'] );


		if(!empty($post['file_str'])){
			$this->db->set('TSTRP_FILE', $post['file_str']);
		}

		if(!empty($post['file_verif_str'])){
			$this->db->set('TSTRP_FILE_VERIF', $post['file_verif_str']);
		}

		$this->db->set('TSTRP_IS_AKTIF', '1');					

		if($post['idTransStr'] == ''){

			$this->db->set('TSTRP_ID', 'SC_TRANS_STR_PEGAWAI.NEXTVAL',false);
			$this->db->set('TSTRP_INSERTDATE ', "SYSDATE", FALSE);
			$this->db->set('TSTRP_USERINSERT', $post['user']);
			$this->db->set('TSTRP_LASTUPDATE ', "SYSDATE", FALSE);
			$this->db->set('TSTRP_USERUPDATE', $post['user']);

			if($post['is_auto_verif_data_sdm'] == '1'){
				$this->db->set('TSTRP_ISVERIF_DATA_SDM', '1');
				$this->db->set('TSTRP_TGL_VERIF_DATA','SYSDATE',FALSE);
				$this->db->set('TSTRP_USER_VERIF_DATE', $post['user']);		
			}
			else{
				$this->db->set('TSTRP_ISVERIF_DATA_SDM', '0');
			}

			$save = $this->db->insert('TRANS_STR_PEGAWAI');

		}
		else{
			$this->db->set('TSTRP_LASTUPDATE ', "SYSDATE", FALSE);
			$this->db->set('TSTRP_USERUPDATE', $post['user']);
			$this->db->where('TSTRP_ID', $post['idTransStr']);
			$save = $this->db->update('TRANS_STR_PEGAWAI');
		}
		if($save){
			$data = $this->getStrPegawai($post['kodePegawai']);
			$response = array(
				'status' => true,
				'msg' => 'Berhasil menyimpan data.',
				'data' => $data
			);
		}
		return $response;
	}
	public function getStrPegawai($kodePegawai)
	{
		$sql = 'SELECT TSTRP.TSTRP_ID "id"
					,TSTRP.MST_LEMB_PEMB_STR_MLPS_KODE "lembaga_pembuat_str"
					,MLPS.MLPS_NAMA "lembaga_pembuat_str_text"
					,MP.MPG_GELAR_DEPAN || MP.MPG_NAMA || MP.MPG_GELAR_BELAKANG "nama"
					,TSTRP.REF_SPESIALIS_RPPS_KODE "spesialis"
					,RS.RPPS_NAMA "spesialis_text"
					,TSTRP.TSTRP_NOSK "no_sk"
					,TO_CHAR(TSTRP.TSTRP_TGLSK, \'DD-MM-YYYY\') "tgl_sk"
					,TO_CHAR(TSTRP.TSTRP_TGL_AWAL, \'DD-MM-YYYY\') "tgl_awal"
					,TO_CHAR(TSTRP.TSTRP_TGL_AKHIR, \'DD-MM-YYYY\') "tgl_akhir"
					,TSTRP.TSTRP_FILE "file_str"
					,TSTRP.TSTRP_FILE_VERIF "file_verif_str"
					,(CASE WHEN TSTRP.TSTRP_ISVERIF_DATA_SDM = \'1\' THEN \'true\' ELSE \'false\' END) "verif"
					,TSTRP_NO_SURAT_VERIF "no_surat_verif_str"
				FROM TRANS_STR_PEGAWAI TSTRP
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TSTRP.MST_PEGAWAI_MPG_KODE
				LEFT JOIN REF_SPESIALIS RS ON RS.RPPS_KODE = TSTRP.REF_SPESIALIS_RPPS_KODE
				LEFT JOIN MST_LEMBAGA_PEMBUAT_STR MLPS ON MLPS.MLPS_KODE = TSTRP.MST_LEMB_PEMB_STR_MLPS_KODE
				WHERE TSTRP.TSTRP_IS_AKTIF = \'1\' AND TSTRP.MST_PEGAWAI_MPG_KODE = \''.$kodePegawai.'\' 
				ORDER BY TSTRP.TSTRP_TGLSK DESC';
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getFileStr($data = array())
	{
		$sql = "
			SELECT TSTRP_FILE,
				TSTRP_FILE_VERIF,
				RJK.RJKTK_NAMA AS NAMA_JENIS_NAKER,
				TUP.NAMA_PEGAWAI,
				TUP.NAMA_UNIT,
				TUP.NAMA_PARENT_UNIT
			FROM TRANS_STR_PEGAWAI TSP
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY TK.MST_PEG_MPG_KODE ORDER BY TK.TKTK_TGL_AWAL DESC) RN
					,TK.* 
				FROM TRANS_KETENAGAKERJAAN TK
				WHERE TK.TKTK_TGL_AWAL IS NOT NULL
			) TK ON TK.MST_PEG_MPG_KODE = TSP.MST_PEGAWAI_MPG_KODE AND TK.RN = 1
			LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) AS RN
					,SUB_TUP.* 
					,SUB_MP.MPG_KODE AS KODE_PEGAWAI
					,SUB_MP.MPG_NAMA AS NAMA_PEGAWAI
					,SUB_MU.MSU_NAMA AS NAMA_UNIT
					,PARENT_MU.MSU_NAMA AS NAMA_PARENT_UNIT
				FROM MST_PEGAWAI SUB_MP
				JOIN TRANS_UNIT_PEGAWAI SUB_TUP ON SUB_TUP.MST_PEGAWAI_MPG_KODE = SUB_MP.MPG_KODE
				LEFT JOIN MST_UNIT SUB_MU ON SUB_MU.MSU_KODE = SUB_TUP.MST_UNIT_MSU_KODE
				LEFT JOIN MST_UNIT PARENT_MU ON PARENT_MU.MSU_KODE = SUBSTR(SUB_TUP.MST_UNIT_MSU_KODE, 1, 4)
				WHERE SUB_TUP.MST_PEGAWAI_MPG_KODE = (SELECT DISTINCT SUB_TSP.MST_PEGAWAI_MPG_KODE FROM TRANS_STR_PEGAWAI SUB_TSP WHERE SUB_TSP.TSTRP_ID = '".$data['TSTRP_ID']."')
			) TUP ON TUP.MST_PEGAWAI_MPG_KODE = TSP.MST_PEGAWAI_MPG_KODE AND TUP.RN = 1
			WHERE TSTRP_ID = '".$data['TSTRP_ID']."'";
		$query = $this->db->query($sql);
		return $query->row_array();
	}

	public function verifStrPegawai($TSTRP_ID)
	{
		$ret = array('status'=>false,
					 'msg'=>'Data tidak ditemukan. Silahkan refresh halaman dan coba lagi.');
		$this->db->select('TSTRP_ISVERIF_DATA_SDM, TSTRP_TGL_VERIF_DATA, TSTRP_USER_VERIF_DATE');
		$getVerif = $this->db->get_where('TRANS_STR_PEGAWAI', array('TSTRP_ID'=> $TSTRP_ID));
		$dataVerif = $getVerif->row_array();
		$userId = $this->session->userdata('userid');
		if(!empty($dataVerif)){
			if($dataVerif['TSTRP_ISVERIF_DATA_SDM'] == '0' ){
				$this->db->set("TSTRP_ISVERIF_DATA_SDM", "1");
				$this->db->set("TSTRP_TGL_VERIF_DATA", "SYSDATE", FALSE);
				$this->db->set("TSTRP_USER_VERIF_DATE", $userId );
				$this->db->where('TSTRP_ID', $TSTRP_ID);
				$statusUpdate = $this->db->update('TRANS_STR_PEGAWAI');
				if($statusUpdate){
					$ret['status'] = true;
					$ret['msg'] = "Berhasil Verifikasi.";
				}
				else{
					$ret['status'] = false;
					$ret['msg'] = "Gagal Verifikasi.";	
				}
			}
			else{
				$this->db->set("TSTRP_ISVERIF_DATA_SDM", "0");
				$this->db->set("TSTRP_TGL_VERIF_DATA", "");
				$this->db->set("TSTRP_USER_VERIF_DATE", "" );
				$this->db->where('TSTRP_ID', $TSTRP_ID);
				$statusUpdate = $this->db->update('TRANS_STR_PEGAWAI');
				if($statusUpdate){
					$ret['status'] = true;
					$ret['msg'] = "Berhasil Unverif.";
				}
				else{
					$ret['status'] = false;
					$ret['msg'] = "Gagal Unverif.";	
				}
			}
		}
		return $ret;
	}
	public function getUnitAutoVerif($link = '')
	{
		$this->db->select('MST_UNIT_MUI_KODE_AUTO_VERIF');
    	$query = $this->db->get_where('SET_JENIS_DATA_PEGAWAI', array('SJDPEG_LINK'=>$link, 'SJDPEG_ISAKTIF'=>'1'));
    	$row = $query->row_array();
    	return !empty($row) ? $row['MST_UNIT_MUI_KODE_AUTO_VERIF'] : FALSE;
	}
	public function getPrivillegesByTipePegawai($tipePegawai, $REF_JNS_TNGKRJ_RJKTK_KODE)
	{
		$sql = "SELECT SJDP.SJDPEG_NAMA \"NAMA\", SJDP.SJDPEG_NAMA_TAB \"NAMA_TAB\", SJDP.SJDPEG_LINK \"NAMA_LINK\"  
				FROM SET_JENIS_DATA_PEGAWAI SJDP
				WHERE (SJDP.SJDPEG_TIPE_PEGAWAI_TAMPIL = '".$tipePegawai."' OR SJDP.SJDPEG_TIPE_PEGAWAI_TAMPIL = 'A') AND SJDP.SJDPEG_ISAKTIF = '1' 
				ORDER BY SJDP.SJDPEG_NO_URUT_TAMPIL ASC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function getPrivilleges($tipePegawai)
	{
		$where = "WHERE SJDP.SJDPEG_ISAKTIF = '1' AND SGUDP.SGUDP_ISAKTIF = '1' AND (SJDPEG_STATUS_TAMPIL = '1' OR SJDPEG_STATUS_TAMPIL = 'A')";
		if($tipePegawai != ''){
			$where .= " AND (SJDP.SJDPEG_TIPE_PEGAWAI_TAMPIL = '".$tipePegawai."' OR SJDP.SJDPEG_TIPE_PEGAWAI_TAMPIL = 'A') ";
		}
		$sql = "SELECT SJDP.SJDPEG_ID
					,SJDP.SJDPEG_TIPE_PEGAWAI_TAMPIL AS TIPE_TAMPIL
					,SJDP.SJDPEG_NO_URUT_TAMPIL AS NO_URUT
					,SJDP.SJDPEG_NAMA AS NAMA
					,SJDP.SJDPEG_NAMA_TAB AS NAMA_TAB
					,SJDP.SJDPEG_LINK AS NAMA_LINK
					,LISTAGG(SGUDP.MST_GRUP_MG_ID || '-' || SGUDP.SGUDP_HAK_AKSES_MODUL, '#') WITHIN
					GROUP (
						ORDER BY SGUDP.MST_GRUP_MG_ID
						) AS PRIVILLEGES
					,SJDP.MST_UNIT_MUI_KODE_AKSES_FULL AS KODE_AKSES_UNIT
					,SJDP.SJDPEG_IS_CONFIDENTIAL AS CONFIDENTIAL
				FROM SET_JENIS_DATA_PEGAWAI SJDP
				LEFT JOIN SET_GROUP_USER_DATA_PEGAWAI SGUDP ON SGUDP.SET_JNS_DATA_PEG_SJDPEG_ID = SJDP.SJDPEG_ID
				$where
				GROUP BY 
				SJDP.SJDPEG_NO_URUT_TAMPIL
				,SGUDP.SET_JNS_DATA_PEG_SJDPEG_ID
				,SJDP.SJDPEG_ID
				,SJDP.SJDPEG_NAMA
				,SJDP.SJDPEG_NAMA_TAB
				,SJDP.SJDPEG_LINK
				,SJDP.SJDPEG_TIPE_PEGAWAI_TAMPIL
				,SJDP.MST_UNIT_MUI_KODE_AKSES_FULL
				,SJDP.SJDPEG_IS_CONFIDENTIAL 
				ORDER BY SJDP.SJDPEG_NO_URUT_TAMPIL";
		//var_dump($sql); die();

		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function getConfidentialUserBySJDPEG_ID($SJDPEG_ID)
	{
		$sql = "SELECT SUDSC_MU_ID FROM SET_USER_DATA_SDM_CONF WHERE SET_JNS_DATA_PEGAWAI_SJDPEG_ID = ".$SJDPEG_ID." AND SUDSC_ISAKTIF = '1' GROUP BY SUDSC_MU_ID";
		$query = $this->db->query($sql);
		$result = $query->result_array();
		$return = array();
		foreach ($result as $key => $value) {
			$return[] = $value['SUDSC_MU_ID'];
		}
		return $return;
	}

	public function nipExist($nip) {
            $query = $this->db->query("
                    SELECT MPG_KODE
                    FROM MST_PEGAWAI
                    WHERE 
                            MPG_NIP = '$nip'
                    ");
            
            if($query->num_rows() > 0) {
                return TRUE;
            } else {
                return FALSE;
            }
    }
    public function create($params) {
        //SELECT  FROM dual;
        $this->db->select('SC_MST_PEGAWAI.NEXTVAL as MPG_KODE');
        $this->db->from('DUAL');
        $row = $this->db->get()->row();
        $id = $row->MPG_KODE;
        // END OF SEQUENCES

        $data = array(
            'MPG_KODE' => $id,
            'MPG_TIPE_PEGAWAI' => $params['jenisTenaga'],
            'MPG_HANDKEY' => $params['handKey'],
            'MPG_GELAR_DEPAN' => $params['gelarDepan'],
            'MPG_GELAR_BELAKANG' => $params['gelarBelakang'],
            'MPG_NAMA' => strtoupper($params['namaLengkap']),
            'MPG_NICK' => strtoupper($params['namaPanggilan']),
            'MPG_NIP' => $params['nip'],
            'MPG_NOKTP' => $params['noKtp'],
            'MPG_NOASKES' => $params['noAsuransiKesehatan'],
            'MPG_NO_NPWP' => $params['noNpwp'],
            'MPG_ALAMAT' => strtoupper($params['alamatSekarang']),
            'MPG_KODEPOS' => $params['kodePos'],
            'MPG_JK' => $params['jenisKelamin'],
            'MPG_TINGGI' => $params['tinggiBadan'],
            'MPG_BERAT' => $params['beratBadan'],
            'MPG_NO_TELP' => $params['noTelp'],
            'MPG_HP' => $params['noHp'],
            'MPG_HP2' => $params['noHp2'],
            'MPG_EMAIL' => $params['email'],
            'MPG_FOTO' => '',
            'MPG_ISAKTIF' => $params['isAktif'],
            'MPG_USERUPDATE' => $this->session->userdata('userid'),
            'REF_KELURAHAN_RKL_KODE' => $params['kelurahan'],
            'REF_AGAMA_RAG_KODE' => $params['agama'],
            'REF_MARITAL_RMA_KODE' => $params['statusPerkawinan'],
            'REF_GOLDAR_RGD_KODE' => $params['golonganDarah'],
            'MPG_IS_VERIF' => '',
            'REF_JENIS_PEGAWAI_RJPG_KODE' => $params['jenisFasilitasPegawai'],
            'MPG_TMP_LAHIR' => strtoupper($params['tempatLahir']),
            'MPS_IS_WNA' => $params['isWna'],
            'REF_NEGARA_RNE_KODE' => $params['negara'],
            'MPG_RT' => $params['rt'],
            'MPG_RW' => $params['rw'],
            'REF_PROPINSI_RPR_KODE' => $params['propinsi'],
            'REF_KOTAKAB_RKO_KODE' => $params['kabupaten'],
            'REF_KECAMATAN_RKC_KODE' => $params['kecamatan'],
            'MPG_HOBI' => strtoupper($params['hobi']),
            'REF_BENTUK_RBT_RBR_KODE' => $params['bentukRambut'],
            'REF_BENTUK_MUKA_RBM_KODE' => $params['bentukMuka'],
            'REF_WARNA_KULIT_RWK_KODE' => $params['warnaKulit'],
            'MPG_CIRI_KHUSUS' => strtoupper($params['ciriKhusus']),
            'MPG_CACAT_TUBUH' => strtoupper($params['cacatTubuh']),
            'MPG_KETERANGAN' => strtoupper($params['keterangan']),
            'REF_STATUS_PEG_RSPG_KODE' => $params['statusPegawai'],
            'MPG_IS_MENINGGAL' => $params['isMeninggal'],
            'MPG_INISIAL' => $params['inisial'],
            'MPG_NAMA_KARTU' => $params['namaKartuPegawai'],
            'MPG_EMAIL_INSTANSI' => $params['emailInstansiDIP'],
            'MPG_NAMA_IBU' => $params['namaIbuDIP'],
            'MPG_IS_ALLOW_WFH' => $params['bisaWFH'],
            'MPG_NORM' => $params['noRmDIP'],
            'MPG_IS_PUNYA_KOMORBID' => $params['isKomorbid'],
            'REF_JENIS_PENY_KOM_RJPK_KODE' => $params['penyakitKomorbid'],
            'MPG_IS_VAKSIN' => $params['isVaksin'],
            'MST_PROD_IMUNISASI_MPI_KODE' => $params['jenisVaksin'],
            'MPG_TGL_VAKSIN' => $params['tanggalVaksin'],
			'MPG_TGL_VAKSIN_HEPATITIS_B' => $params['tanggalVaksinHepatitisB'],
            'MPG_STATUS_PEMBERIAN_GAJI' => $params['statusSumberGaji'],
            'MPG_NAMA_NPWP' => $params['namaNpwp'],
            'MPG_NO_KARPEG' => $params['noKarPeg'],
            'MPG_NO_NIDK' => $params['NIDKNIDNNIUP'],
            'MPG_SUB_TIPE_PEGAWAI' => $params['subTipePegawai']            
        );

        if(!empty($params['filePemberkasan'])){
            $this->db->set('MPG_FILE_BERKAS_PENDAFTARAN', $params['filePemberkasan']);            
        }
        $this->db->set('MPG_INSERTDATE', 'SYSDATE', FALSE);
        $this->db->set('MPG_USERINSERT', $params['userId']);
        $this->db->set('MPG_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->set('MPG_TGL_LAHIR', "TO_DATE('" .$params['tanggalLahir']. "','DD-MM-YYYY')", FALSE);
        $this->db->insert('MST_PEGAWAI', $data);

        if ($this->db->affected_rows() > 0) {
            if (!empty($params['fileFoto'])) {
                $this->dbSaveFotoProfil($params);
            }
			
			if (!empty($params['fileParaf'])) {
				$sql = "UPDATE MST_PEGAWAI SET MPG_PARAF = EMPTY_BLOB() WHERE MPG_KODE = '$id' RETURNING mpg_paraf INTO :mpg_paraf";
				$result = oci_parse($this->db->conn_id, $sql);
				$blob = oci_new_descriptor($this->db->conn_id, OCI_D_LOB);
				oci_bind_by_name($result, ":mpg_paraf", $blob, -1, OCI_B_BLOB);
				oci_execute($result, OCI_DEFAULT);
				$blob->save($params['fileParaf']);
				oci_commit($this->db->conn_id);
				oci_free_statement($result);
				$blob->free();
			}
			
            return $id;
        } else {
            return FALSE;
        }
    }

    public function updateDataPegawai($kodePegawai, $dataUbah, $dataDb) {
		$refAlasan = $dataUbah['refAlasan'];
		$alasanUbah = $dataUbah['alasanUbah'];

		unset($dataUbah['umur']);
		unset($dataUbah['petugas']);
		unset($dataUbah['refAlasan']);
		unset($dataUbah['alasanUbah']);

		$loginAsSdmAdmin = $this->session->userdata('usergroupid') == GROUP_SUPERVISOR_SDM ? TRUE : FALSE;
		$loginAsSuperAdmin = $this->session->userdata('isadmin') ? TRUE : FALSE;

		if ($loginAsSdmAdmin || $loginAsSuperAdmin) {
			
		} else {
			unset($dataUbah['handKey']);
		}
		if (!empty($dataUbah)) {

			$this->db->trans_begin();
			// SELECT  FROM DUAL;
			$this->db->select('SC_HIST_MST_PEGAWAI.NEXTVAL as MPG_KODE');
			$this->db->from('DUAL');
			$row = $this->db->get()->row();
			$hmpgId = $row->MPG_KODE;
			// END OF SEQUENCES

			$this->db->query("
			INSERT INTO HIST_MST_PEGAWAI (
				HMPG_ID ,
				HMPG_TIPE_PEGAWAI ,
				HMPG_GELAR_DEPAN ,
				HMPG_GELAR_BELAKANG ,
				HMPG_NAMA ,
				HMPG_NICK ,
				HMPG_NIP ,
				HMPG_NOKTP ,
				HMPG_NOASKES ,
				HMPG_ALAMAT ,
				HMPG_KODEPOS ,
				HMPG_JK ,
				HMPG_TINGGI ,
				HMPG_BERAT ,
				HMPG_NO_TELP ,
				HMPG_HP ,
				HMPG_HP2 ,
				HMPG_EMAIL ,
				HMPG_ISAKTIF ,
				HMPG_LASTUPDATE ,
				HMPG_USERUPDATE ,
				REF_KELURAHAN_RKL_KODE ,
				REF_AGAMA_RAG_KODE ,
				REF_MARITAL_RMA_KODE ,
				REF_GOLDAR_RGD_KODE ,
				MST_SMF_MSMF_KODE ,
				HMPG_IS_VERIF ,
				REF_JENIS_PEGAWAI_RJPG_KODE ,
				HMPG_TMP_LAHIR ,
				HMPG_TGL_LAHIR ,
				MPS_IS_WNA ,
				REF_NEGARA_RNE_KODE ,
				HMPG_RT ,
				HMPG_RW ,
				REF_PROPINSI_RPR_KODE ,
				REF_KOTAKAB_RKO_KODE ,
				REF_KECAMATAN_RKC_KODE ,
				HMPG_HOBI ,
				REF_BENTUK_RBT_RBR_KODE ,
				REF_BENTUK_MUKA_RBM_KODE ,
				REF_WARNA_KULIT_RWK_KODE ,
				HMPG_CIRI_KHUSUS ,
				HMPG_CACAT_TUBUH ,
				HMPG_KETERANGAN ,
				REF_STATUS_PEG_RSPG_KODE ,
				HMPG_INISIAL ,
				HMPG_NO_NPWP ,
				HMPG_IS_MENINGGAL ,
				MST_PEGAWAI_MPG_KODE,
				MPG_NAMA_KARTU,
				HMPG_EMAIL_INSTANSI,
				HMPG_NAMA_IBU,
				HMPG_IS_ALLOW_WFH,
				HMPG_IS_PUNYA_KOMORBID,
				REF_JENIS_PENY_KOM_RJPK_KODE,
				HMPG_IS_VAKSIN,
				MST_PROD_IMUNISASI_MPI_KODE,
				HMPG_TGL_VAKSIN,
				HMPG_NOMR,
				HMPG_STATUS_PEMBERIAN_GAJI,
				HMPG_NAMA_NPWP,
				HMPG_INSERTDATE, 
				HMPG_USERINSERT,
				HMPG_NO_KARPEG,
				HMPG_NO_NIDK,
				HMPG_SUB_TIPE_PEGAWAI,
				HMPG_TGL_VAKSIN_HEPATITIS_B
				)
				SELECT
					'$hmpgId',
					MPG_TIPE_PEGAWAI,
					MPG_GELAR_DEPAN,
					MPG_GELAR_BELAKANG,
					MPG_NAMA,
					MPG_NICK,
					MPG_NIP,
					MPG_NOKTP,
					MPG_NOASKES,
					MPG_ALAMAT,
					MPG_KODEPOS,
					MPG_JK,
					MPG_TINGGI,
					MPG_BERAT,
					MPG_NO_TELP,
					MPG_HP,
					MPG_HP2,
					MPG_EMAIL,
					MPG_ISAKTIF,
					MPG_LASTUPDATE,
					MPG_USERUPDATE,
					REF_KELURAHAN_RKL_KODE,
					REF_AGAMA_RAG_KODE,
					REF_MARITAL_RMA_KODE,
					REF_GOLDAR_RGD_KODE,
					MST_SMF_MSMF_KODE,
					MPG_IS_VERIF,
					REF_JENIS_PEGAWAI_RJPG_KODE,
					MPG_TMP_LAHIR,
					MPG_TGL_LAHIR,
					MPS_IS_WNA,
					REF_NEGARA_RNE_KODE,
					MPG_RT,
					MPG_RW,
					REF_PROPINSI_RPR_KODE,
					REF_KOTAKAB_RKO_KODE,
					REF_KECAMATAN_RKC_KODE,
					MPG_HOBI,
					REF_BENTUK_RBT_RBR_KODE,
					REF_BENTUK_MUKA_RBM_KODE,
					REF_WARNA_KULIT_RWK_KODE,
					MPG_CIRI_KHUSUS,
					MPG_CACAT_TUBUH,
					MPG_KETERANGAN,
					REF_STATUS_PEG_RSPG_KODE,
					MPG_INISIAL,
					MPG_NO_NPWP,
					MPG_IS_MENINGGAL,
					MPG_KODE,
					MPG_NAMA_KARTU,
					MPG_EMAIL_INSTANSI,
					MPG_NAMA_IBU,
					MPG_IS_ALLOW_WFH,
					MPG_IS_PUNYA_KOMORBID,
					REF_JENIS_PENY_KOM_RJPK_KODE,
					MPG_IS_VAKSIN,
					MST_PROD_IMUNISASI_MPI_KODE,
					MPG_TGL_VAKSIN,
					MPG_NORM,
					MPG_STATUS_PEMBERIAN_GAJI,
					MPG_NAMA_NPWP,
					MPG_INSERTDATE, 
					MPG_USERINSERT,
					MPG_NO_KARPEG,
					MPG_NO_NIDK,
					MPG_SUB_TIPE_PEGAWAI,
					MPG_TGL_VAKSIN_HEPATITIS_B
				FROM MST_PEGAWAI
				WHERE MPG_KODE = '$kodePegawai'
			");
			/*                         * ******************** */

			$execute_update = false;
			//var_dump($dataUbah); die();
			foreach ($dataUbah as $key => $value) {
				$field = $this->arrMapMstPegawai($key);

				if ($field) {
					$execute_update = true;
					if ($key == 'tanggalLahir') {
						$this->db->set('MPG_TGL_LAHIR', "to_date('" . $dataUbah['tanggalLahir'] . "', 'dd-mm-yyyy')", FALSE);
					} else if ($key == 'fileFoto' || $key == 'fileTtd' || $key == 'fileParaf' || ($key == 'filePemberkasan' && $dataUbah[$key] == '')) {
						// $this->db->set($field, $value, true);
					} else {
						$this->db->set($field, $value);
					}
				}
			}

			// UPDATE MST_PEGAWAI
			if ($execute_update) {
				$this->db->set('MPG_LASTUPDATE', 'SYSDATE', FALSE);
				$this->db->set('MPG_USERUPDATE', $this->session->userdata('userid'), FALSE);
				$this->db->where('MPG_KODE', $kodePegawai);
				$this->db->update('MST_PEGAWAI');
			}
			
			// SELECT  FROM DUAL;
			$this->db->select('SC_TRANS_HIST_PEGAWAI.NEXTVAL as KODE');
			$this->db->from('DUAL');
			$row = $this->db->get()->row();
			$thmpegId = $row->KODE;
			// END OF SEQUENCES
			// INSERT TRANS_HIST_PEGAWAI
			$sql = "
			INSERT INTO TRANS_HIST_PEGAWAI(
			    THMPEG_ID,
			    HIST_MST_PEG_HMPG_ID,
			    THMPEG_TGL,
			    REF_ALASAN_RALS_KODE,
			    THMPEG_KET_UBAH,
			    THMPEG_LASTUPDATE,
			    THMPEG_USERUPDATE
			) VALUES (
			    " . $thmpegId . ",
			    " . $hmpgId . ",
			    SYSDATE,
			    '" . $refAlasan . "',
			    '" . $alasanUbah . "',
			    SYSDATE,
			    " . $this->session->userdata('userid') . "
			)";
			$this->db->query($sql);

			// INSERT TRANS_HIST_UBAH_PEGAWAI
			foreach ($dataUbah as $key => $value) {

				$field = $this->arrMapMstPegawai($key);
				if ($key == 'fileFoto' || $key == 'fileTtd' || $key == 'fileParaf' || ($key == 'filePemberkasan' && $dataUbah[$key] == '')) {
					continue;
				}
				if ($field) {
					// SELECT FROM DUAL;
					$this->db->select('SC_TRANS_HIST_UBAH_PEGAWAI.NEXTVAL as KODE');
					$this->db->from('DUAL');
					$row = $this->db->get()->row();
					$thppegId = $row->KODE;



					$sql = "INSERT INTO TRANS_HIST_UBAH_PEGAWAI(
							THPPEG_ID,
							TRNS_HIST_PEG_THMPEG_ID,
							THPPEG_FIELD,
							THPPEG_OLD_VALUE,
							THPPEG_NEW_VALUE,
							THPPEG_LASTUPDATE,
							THPPEG_USERUPDATE
						) VALUES (
							" . $thppegId . ",
							" . $thmpegId . ",
							'" . $field . "',
							'" . str_replace("'", "''", !empty($dataDb[$key]) ? $dataDb[$key] : '-') . "',
							'" . str_replace("'", "''", !empty($value) ? $value : '-') . "',
							SYSDATE,
							" . $this->session->userdata('userid') . "
						    )";
					$this->db->query($sql);
				}
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();

				return array(
					'save' => FALSE,
					'msg' => 'Terjadi kesalahan saat memproses permintaan. Data <b>belum</b> berhasil disimpan.'
				);
			} else {
				$this->db->trans_commit();
				// update data foto
				if (!empty($dataUbah['fileFoto'])) {
					$this->dbSaveFotoProfil($dataUbah);
				}
				
				if (!empty($dataUbah['fileTtd'])) {
					$sql = "UPDATE MST_PEGAWAI SET MPG_TTD = EMPTY_BLOB() WHERE MPG_KODE = '$kodePegawai' RETURNING mpg_ttd INTO :mpg_ttd";
					$result = oci_parse($this->db->conn_id, $sql);
					$blob = oci_new_descriptor($this->db->conn_id, OCI_D_LOB);
					oci_bind_by_name($result, ":mpg_ttd", $blob, -1, OCI_B_BLOB);
					oci_execute($result, OCI_DEFAULT);
					$blob->save($dataUbah['fileTtd']);
					oci_commit($this->db->conn_id);
					oci_free_statement($result);
					$blob->free();
				}
				
				if (!empty($dataUbah['fileParaf'])) {
					$sql = "UPDATE MST_PEGAWAI SET MPG_PARAF = EMPTY_BLOB() WHERE MPG_KODE = '$kodePegawai' RETURNING mpg_paraf INTO :mpg_paraf";
					$result = oci_parse($this->db->conn_id, $sql);
					$blob = oci_new_descriptor($this->db->conn_id, OCI_D_LOB);
					oci_bind_by_name($result, ":mpg_paraf", $blob, -1, OCI_B_BLOB);
					oci_execute($result, OCI_DEFAULT);
					$blob->save($dataUbah['fileParaf']);
					oci_commit($this->db->conn_id);
					oci_free_statement($result);
					$blob->free();
				}

				return array(
					'save' => TRUE,
					'msg' => 'Data <b>berhasil<b> disimpan.'
				);
			}
		} else {
			return array(
				'save' => FALSE,
				'msg' => 'Tidak ada perubahan data pegawai untuk disimpan.'
			);
		}
	}
	public function cekIsNoRmExist($noRm)
	{
		$this->db->select('MPAS_NORM');
		$this->db->where(array('MPAS_NORM'=>$noRm));
		$query = $this->db->get('MST_PASIEN');
		return $query->row_array();
	}
	public function isStr($kodePegawai)
	{
		$this->db->select("TSP.TSTRP_ID, TSP.TSTRP_NOSK, to_char(TSP.TSTRP_TGL_AWAL, 'DD-MM-YYYY') AS TSD_TGL_AWAL, to_char(TSP.TSTRP_TGL_AKHIR, 'DD-MM-YYYY') AS TSTRP_TGL_AKHIR, RSP.RPPS_KODE, RSP.RPPS_NAMA", false);
		$this->db->where('TSP.MST_PEGAWAI_MPG_KODE',$kodePegawai);
		$this->db->where('TSTRP_TGL_AKHIR >=','SYSDATE',FALSE);
		$this->db->join('REF_SPESIALIS RSP', 'TSP.REF_SPESIALIS_RPPS_KODE = RSP.RPPS_KODE', 'LEFT');
		$query = $this->db->get('TRANS_STR_PEGAWAI TSP');
		$data = $query->result_array();
		if(!empty($data)){
			return $data;
		}
		else{
			return false;
		}
	}
	public function isSip($kodePegawai)
	{
		$this->db->select("TSD.TSD_ID, TSD.TSD_NOSK, to_char(TSD.TSD_TGL_AWAL, 'DD-MM-YYYY') AS TSD_TGL_AWAL, to_char(TSD.TSD_TGL_AKHIR, 'DD-MM-YYYY') AS TSD_TGL_AKHIR, RSP.RPPS_KODE, RSP.RPPS_NAMA", false);
		$this->db->where('TSD.MST_PEGAWAI_MPG_KODE',$kodePegawai);
		$this->db->where('TSD.TSD_TGL_AKHIR >=','SYSDATE',FALSE);
		$this->db->join('REF_SPESIALIS RSP', 'TSD.REF_SPESIALIS_RPPS_KODE = RSP.RPPS_KODE', 'LEFT');
		$query = $this->db->get('TRANS_SIP_DOKTER TSD');
		$data = $query->result_array();
		if(!empty($data)){
			return $data;
		}
		else{
			return false;
		}
	}

	public function cekStatusAktif($kode_pegawai)
    {
    	$this->db->select('MPG_ISAKTIF');
    	$query = $this->db->get_where('MST_PEGAWAI', array('MPG_KODE'=>$kode_pegawai));
    	$row = $query->row_array();
    	return $row;
    }
    function setNonAktifPegawai($kode_pegawai, $konfirmasiSipHapus, $konfirmasiStrHapus, $arrDataTambahan = array()){
    	    	//$this->db->trans_begin();
    	//$this->db->trans_begin();
    	$updated = array();

    	/*trans_ketenagakerjaan*/
    	if(isset($arrDataTambahan['tglMulaiPenonaktifan'])){
    		$sql="UPDATE TRANS_KETENAGAKERJAAN
	        SET TKTK_TGL_AKHIR = TO_DATE('".$arrDataTambahan['tglMulaiPenonaktifan']."', 'DD-MM-YYYY')
	        WHERE MST_PEG_MPG_KODE = '".$kode_pegawai."' 
	        AND TKTK_TGL_AKHIR >= TO_DATE('".$arrDataTambahan['tglMulaiPenonaktifan']."', 'DD-MM-YYYY')";
	    }
	    else{
			$sql="UPDATE TRANS_KETENAGAKERJAAN
	        SET TKTK_TGL_AKHIR = SYSDATE
	        WHERE MST_PEG_MPG_KODE = '".$kode_pegawai."' 
	        AND TKTK_TGL_AKHIR >= SYSDATE";	    	
	    }
        $this->db->query($sql);
    	// $this->db->where('MST_PEG_MPG_KODE', $kode_pegawai);
    	// $this->db->update('TRANS_KETENAGAKERJAAN', array('TKTK_ISAKTIF'=>'0'));
    	if($this->db->affected_rows()>0){
    		$updated[] = array('nama_tabel'=>'TRANS_KETENAGAKERJAAN',
    							'nama_tampil'=>'Ketenagakerjaan');
    	}


    	//penugasan penempatan
    	if(isset($arrDataTambahan['tglMulaiPenonaktifan'])){
    		$where = "MST_PEGAWAI_MPG_KODE='".$kode_pegawai."' AND (TUP_TGL_SKAKHIR IS NULL OR TUP_TGL_SKAKHIR >= TO_DATE('".$arrDataTambahan['tglMulaiPenonaktifan']."', 'DD-MM-YYYY'))";

	    	$this->db->set('TUP_TGL_SKAKHIR', "TO_DATE('" . $arrDataTambahan['tglMulaiPenonaktifan'] . "', 'DD-MM-YYYY')", FALSE);
		    $this->db->where($where,null, false);
		    $this->db->update('TRANS_UNIT_PEGAWAI');
		    if($this->db->affected_rows()>0){
	    		$updated[] = array('nama_tabel'=>'TRANS_UNIT_PEGAWAI',
	    							'nama_tampil'=>'Penugasan Pegawai');
	    	}
		}
		else{
			$where = "MST_PEGAWAI_MPG_KODE='".$kode_pegawai."' AND (TUP_TGL_SKAKHIR IS NULL OR TUP_TGL_SKAKHIR >= SYSDATE)";

	    	$this->db->set('TUP_TGL_SKAKHIR', "SYSDATE", FALSE);
		    $this->db->where($where,null, false);
		    $this->db->update('TRANS_UNIT_PEGAWAI');
		    if($this->db->affected_rows()>0){
	    		$updated[] = array('nama_tabel'=>'TRANS_UNIT_PEGAWAI',
	    							'nama_tampil'=>'Penugasan Pegawai');
	    	}
		}

		if(isset($arrDataTambahan['tglMulaiPenonaktifan'])){
			$this->db->set('TJFPEG_TGL_SKSELESAI',"TO_DATE('".$arrDataTambahan['tglMulaiPenonaktifan']."', 'DD-MM-YYYY')", FALSE );
			$this->db->set('TJFPEG_ISAKTIF','0');
	    	$this->db->where('MST_PEGAWAI_MPG_KODE', $kode_pegawai);
	    	$this->db->update('TRANS_JAB_FUNGSIONAL_PEG');	    	
	    }else{
	    	$this->db->set('TJFPEG_TGL_SKSELESAI',"SYSDATE", FALSE );
			$this->db->set('TJFPEG_ISAKTIF','0');
	    	$this->db->where('MST_PEGAWAI_MPG_KODE', $kode_pegawai);
	    	$this->db->update('TRANS_JAB_FUNGSIONAL_PEG');	  
	    }

	    if($this->db->affected_rows()>0){
    		$updated[] = array('nama_tabel'=>'TRANS_JAB_FUNGSIONAL_PEG',
    							'nama_tampil'=>'Jabatan Fungsional');
    	}

    	$this->db->where('MST_PEGAWAI_MPG_KODE', $kode_pegawai);
    	$this->db->update('TRANS_JAB_STRUK_PEG', array('TJSPEG_ISAKTIF'=>'0'));
    	if($this->db->affected_rows()>0){
    		$updated[] = array('nama_tabel'=>'TRANS_JAB_STRUK_PEG',
    							'nama_tampil'=>'Jabatan Struktural');
    	}
    	if($konfirmasiSipHapus == 'true'){ //true nya string

    		if(isset($arrDataTambahan['tglMulaiPenonaktifan']) ){
    			$query = "UPDATE TRANS_SIP_DOKTER
						SET TSD_TGL_AKHIR = TO_DATE('".$arrDataTambahan['tglMulaiPenonaktifan']."', 'DD-MM-YYYY')
						WHERE MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."' AND TSD_TGL_AKHIR >= TO_DATE('".$arrDataTambahan['tglMulaiPenonaktifan']."', 'DD-MM-YYYY')";
    		}
    		else{
    			$query= "UPDATE TRANS_SIP_DOKTER
					SET TSD_TGL_AKHIR = SYSDATE
					WHERE MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
					AND TSD_TGL_AKHIR >= SYSDATE";
    		}

			$this->db->query($query);
			if($this->db->affected_rows()>0){
			 	$updated[] = array('nama_tabel'=>'TRANS_SIP_DOKTER',
    						'nama_tampil'=>'SIP Dokter');
	    	}
    	}
    	if($konfirmasiStrHapus == 'true'){ //true nya string
    		if(isset($arrDataTambahan['tglMulaiPenonaktifan']) ){
				$query= "UPDATE TRANS_STR_PEGAWAI
						SET TSTRP_TGL_AKHIR = TO_DATE('".$arrDataTambahan['tglMulaiPenonaktifan']."', 'DD-MM-YYYY')
						WHERE MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
						AND TSTRP_TGL_AKHIR >= TO_DATE('".$arrDataTambahan['tglMulaiPenonaktifan']."', 'DD-MM-YYYY')";
			}
			else{
				$query= "UPDATE TRANS_STR_PEGAWAI
						SET TSTRP_TGL_AKHIR = SYSDATE
						WHERE MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
						AND TSTRP_TGL_AKHIR >= SYSDATE";
			}
			$this->db->query($query);
			if($this->db->affected_rows()>0){
	    		$updated[] = array('nama_tabel'=>'TRANS_STR_PEGAWAI',
	    							'nama_tampil'=>'STR');
	    	}
    	}

    	// $this->db->where('MST_PEGAWAI_MPG_KODE', $kode_pegawai);
    	// $this->db->update('TRANS_SIP_DOKTER', array('TSD_IS_AKTIF'=>'0'));
    	// if($this->db->affected_rows()>0){
    	// 	$updated[] = array('nama_tabel'=>'TRANS_SIP_DOKTER',
    	// 						'nama_tampil'=>'SIP Dokter');
    	// }

    	// $this->db->where('MST_PEGAWAI_MPG_KODE', $kode_pegawai);
    	// $this->db->update('TRANS_STR_PEGAWAI', array('TSTRP_IS_AKTIF'=>'0'));
    	// if($this->db->affected_rows()>0){
    	// 	$updated[] = array('nama_tabel'=>'TRANS_STR_PEGAWAI',
    	// 						'nama_tampil'=>'STR');
    	// }

    	return $updated;
    }
    public function simpanPenonaktifan($kode_pegawai, $data_simpan)
    {
    	$this->db->select('RNP_IS_MENINGGAL');
    	$query = $this->db->get_where('REF_NONAKTIF_PEGAWAI', array('RNP_KODE'=>$data_simpan['alasanPenonaktifan']));
    	$arrRNP = $query->row_array();
    	if(!empty($arrRNP)){
    		$this->db->trans_begin();

    		//echo "<pre>"; var_dump($data_simpan);

    // 		if($data_simpan['alasanPenonaktifan'] == '2'){ //2 = pensiun 
				// $sql = "UPDATE TRANS_SIP_DOKTER
				// 		SET TSD_TGL_AKHIR = TO_DATE('".$data_simpan['tglMulaiPenonaktifan']."', 'DD-MM-YYYY')
				// 		WHERE MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."' AND TSD_TGL_AKHIR > TO_DATE('".$data_simpan['tglMulaiPenonaktifan']."', 'DD-MM-YYYY')";
				// //var_dump($sql);
				// $query = $this->db->query($sql);
    // 		}

    		//die();

	    	$nextValSc = $this->ora_get_sequence('SC_TRANS_NONAKTIF_PEGAWAI');
	    	$userId = $this->session->userdata('userid');

	    	$this->db->set('TNP_ID', $nextValSc);
	    	$this->db->set('REF_NONAKTIF_PEG_RNP_KODE', $data_simpan['alasanPenonaktifan']);
	    	$this->db->set('TNP_KETERANGAN', $data_simpan['keteranganPenonaktifan']);
	    	$this->db->set('TNP_TANGGAL_MULAI', "TO_DATE('" . $data_simpan['tglMulaiPenonaktifan'] . "', 'DD-MM-YYYY')", FALSE);
	    	$this->db->set('TNP_NOSURAT', $data_simpan['noSuratPenonaktifan']);
	    	if(isset($data_simpan['namaFileSurat']) AND $data_simpan['namaFileSurat'] != ''){
	    		$this->db->set('TNP_FILE_SURAT', $data_simpan['namaFileSurat']);
	    	}
	    	$this->db->set('TNP_INSERTDATE', 'SYSDATE', false);
	    	$this->db->set('TNP_USERINSERT', $userId);
	    	$this->db->set('TNP_LASTUPDATE', 'SYSDATE', false);
	    	$this->db->set('TNP_USERUPDATE', $userId);
	    	$this->db->set('MST_PEGAWAI_MPG_KODE', $kode_pegawai);
	    	$this->db->insert('TRANS_NONAKTIF_PEGAWAI');

	    	if($arrRNP['RNP_IS_MENINGGAL'] == '1'){
	    		$this->db->set('MPG_IS_MENINGGAL', '1');
	    		$this->db->set('MPG_ISAKTIF', '0');
	    		$this->db->where('MPG_KODE', $kode_pegawai);
	    		$this->db->update('MST_PEGAWAI');

				$this->db->set('MU_ISAKTIF', '0');
				$this->db->set('MU_LASTUPDATE', 'SYSDATE', FALSE);
				$this->db->set('MU_USERUPDATE', 1);
				$this->db->where('MST_PEG_MPG_KODE', $kode_pegawai);
	    		$this->db->update('MST_USER');
	    	}

	    	$konfirmasiSipHapus = isset($data_simpan['konfirmasiSipHapus'])?$data_simpan['konfirmasiSipHapus'] : 'false';
	    	$konfirmasiStrHapus = isset($data_simpan['konfirmasiStrHapus'])?$data_simpan['konfirmasiStrHapus'] : 'false';

	    	if($data_simpan['alasanPenonaktifan'] == '4'){
	    		$this->db->set('MPG_ISAKTIF', '0');
	    		$this->db->where('MPG_KODE', $kode_pegawai);
	    		$this->db->update('MST_PEGAWAI');

				$this->db->set('MU_ISAKTIF', '0');
				$this->db->set('MU_LASTUPDATE', 'SYSDATE', FALSE);
				$this->db->set('MU_USERUPDATE', 1);
				$this->db->where('MST_PEG_MPG_KODE', $kode_pegawai);
	    		$this->db->update('MST_USER');
	    	}

	    	if($data_simpan['statusAktifPegawai']){
	    		$konfirmasiSipHapus = 'true';
				$konfirmasiStrHapus	= 'true';
				$this->db->set('MPG_ISAKTIF', '0');
	    		$this->db->where('MPG_KODE', $kode_pegawai);
	    		$this->db->update('MST_PEGAWAI');

				$this->db->set('MU_ISAKTIF', '0');
				$this->db->set('MU_LASTUPDATE', 'SYSDATE', FALSE);
				$this->db->set('MU_USERUPDATE', 1);
				$this->db->where('MST_PEG_MPG_KODE', $kode_pegawai);
	    		$this->db->update('MST_USER');
	    	}

	    	$arrDataTambahan = array('tglMulaiPenonaktifan'=>$data_simpan['tglMulaiPenonaktifan']);

	    	if ($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				$ret = array('status'=>'1',
	    			'msg'=>'Pegawai berhasil dinonaktifkan.',
					'updated' => $this->setNonAktifPegawai($kode_pegawai, $konfirmasiSipHapus, $konfirmasiStrHapus, $arrDataTambahan));
			} else {
				$this->db->trans_rollback();
				$ret = array('status'=>'0',
	    			'msg'=>'Terjadi kesalahan pada saat proses data di database.',
	    			'updated'=>array());
			}

    	}
    	else{
    		$ret = array('status'=>'0',
	    			'msg'=>'Tidak dapat membaca status meninggal pada alasan penonaktifan di database. Mohon hubungi administrator.',
	    			'updated'=>array());
    	}

    	return $ret;
    }

    public function pengaktifanKembaliPegawai($kodePegawai)
    {
    	$this->db->trans_begin();
    	$sql = "DELETE FROM TRANS_NONAKTIF_PEGAWAI
		WHERE MST_PEGAWAI_MPG_KODE = '".$kodePegawai."'";
		$this->db->query($sql);

		$sql = "UPDATE MST_PEGAWAI
				SET MPG_IS_MENINGGAL = '0'
					, MPG_ISAKTIF = '1'
				WHERE MPG_KODE = '".$kodePegawai."'";
		$this->db->query($sql);
		if ($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				return true;
		}
		else{
			return false;
		}

    }

	function arrMapMstPegawai($key) {
		$arr = array(
			'jenisTenaga' => 'MPG_TIPE_PEGAWAI',
			'handKey' => 'MPG_HANDKEY',
			'gelarDepan' => 'MPG_GELAR_DEPAN',
			'gelarBelakang' => 'MPG_GELAR_BELAKANG',
			'namaLengkap' => 'MPG_NAMA',
			'namaPanggilan' => 'MPG_NICK',
			'nip' => 'MPG_NIP',
			'noKtp' => 'MPG_NOKTP',
			'noAsuransiKesehatan' => 'MPG_NOASKES',
			'alamatSekarang' => 'MPG_ALAMAT',
			'kodePos' => 'MPG_KODEPOS',
			'jenisKelamin' => 'MPG_JK',
			'tinggiBadan' => 'MPG_TINGGI',
			'beratBadan' => 'MPG_BERAT',
			'noTelp' => 'MPG_NO_TELP',
			'noHp' => 'MPG_HP',
			'noHp2' => 'MPG_HP2',
			'email' => 'MPG_EMAIL',
			'foto' => 'MPG_FOTO',
			'isAktif' => 'MPG_ISAKTIF',
			'lastUpdate' => 'MPG_LASTUPDATE', // DATE
			'userUpdate' => 'MPG_USERUPDATE',
			'kelurahan' => 'REF_KELURAHAN_RKL_KODE',
			'agama' => 'REF_AGAMA_RAG_KODE',
			'statusPerkawinan' => 'REF_MARITAL_RMA_KODE',
			'golonganDarah' => 'REF_GOLDAR_RGD_KODE',
			'isVerif' => 'MPG_IS_VERIF',
			'jenisFasilitasPegawai' => 'REF_JENIS_PEGAWAI_RJPG_KODE',
			'tempatLahir' => 'MPG_TMP_LAHIR',
			'tanggalLahir' => 'MPG_TGL_LAHIR', // DATE
			'isWna' => 'MPS_IS_WNA',
			'negara' => 'REF_NEGARA_RNE_KODE',
			'rt' => 'MPG_RT',
			'rw' => 'MPG_RW',
			'propinsi' => 'REF_PROPINSI_RPR_KODE',
			'kabupaten' => 'REF_KOTAKAB_RKO_KODE',
			'kecamatan' => 'REF_KECAMATAN_RKC_KODE',
			'hobi' => 'MPG_HOBI',
			'bentukRambut' => 'REF_BENTUK_RBT_RBR_KODE',
			'bentukMuka' => 'REF_BENTUK_MUKA_RBM_KODE',
			'warnaKulit' => 'REF_WARNA_KULIT_RWK_KODE',
			'ciriKhusus' => 'MPG_CIRI_KHUSUS',
			'cacatTubuh' => 'MPG_CACAT_TUBUH',
			'keterangan' => 'MPG_KETERANGAN',
			'statusPegawai' => 'REF_STATUS_PEG_RSPG_KODE',
			'inisial' => 'MPG_INISIAL',
			'noNpwp' => 'MPG_NO_NPWP',
			'isMeninggal' => 'MPG_IS_MENINGGAL',
			'kodePegawai' => 'MPG_KODE',
			'namaKartuPegawai' => 'MPG_NAMA_KARTU',
			'filePemberkasan' => 'MPG_FILE_BERKAS_PENDAFTARAN',
			'emailInstansiDIP' => 'MPG_EMAIL_INSTANSI',
			'namaIbuDIP' => 'MPG_NAMA_IBU',
			'bisaWFH' => 'MPG_IS_ALLOW_WFH',
			'noRmDIP' => 'MPG_NORM',
			'isKomorbid' => 'MPG_IS_PUNYA_KOMORBID',
			'penyakitKomorbid' => 'REF_JENIS_PENY_KOM_RJPK_KODE',
			'isVaksin' => 'MPG_IS_VAKSIN',
			'jenisVaksin' => 'MST_PROD_IMUNISASI_MPI_KODE',
			'tanggalVaksin' => 'MPG_TGL_VAKSIN',
			'statusSumberGaji' => 'MPG_STATUS_PEMBERIAN_GAJI',
			'namaNpwp' => 'MPG_NAMA_NPWP',
			'insertDate' => 'MPG_INSERTDATE', 
			'userInsert' => 'MPG_USERINSERT',
			'noKarPeg' => 'MPG_NO_KARPEG',
			'NIDKNIDNNIUP' => 'MPG_NO_NIDK',
			'subTipePegawai'=> 'MPG_SUB_TIPE_PEGAWAI',
			'tanggalVaksinHepatitisB' => 'MPG_TGL_VAKSIN_HEPATITIS_B'			
		);		
		return !empty($arr[$key]) ? $arr[$key] : FALSE;
	}	

	public function getFileBerkasPendaftaran($kode_pegawai)
    {
        $sql = "SELECT MPG_FILE_BERKAS_PENDAFTARAN FROM MST_PEGAWAI WHERE MPG_KODE = '".$kode_pegawai."'";
        $query = $this->db->query($sql);
        return $query->row_array();
    }
    public function getHistoryDataKeluargaPegawai($params)
    {
    	$kodePegawai = $params['kodePegawai'];

    	$sql = "SELECT MKP.MKP_KODE
		,MKP.REF_HUB_KEL_RHK_KODE
		,MKP.MKP_NAMA
		,TO_CHAR(MKP.MKP_TGL_LAHIR, 'DD-MM-YYYY') MKP_TGL_LAHIR
		,MKP.MKP_TMP_LAHIR
		,MKP.MKP_JK
		,MKP.REF_AGAMA_RAG_KODE
		,MKP.REF_PEKERJAAN_RPK_KODE
		,MKP.REF_MARITAL_RMA_KODE
		,TO_CHAR(MKP.MKP_TGL_MENIKAH, 'DD-MM-YYYY') MKP_TGL_MENIKAH
		,MKP.REF_GOLDAR_RGD_KODE
		,MKP.MKP_NOKTP
		,MKP.MKP_NOLAIN
		,MKP.MKP_ALAMAT
		,MKP.MKP_RT
		,MKP.MKP_RW
		,MKP.MKP_KODEPOS
		,MKP.REF_NEGARA_RNE_KODE
		,MKP.REF_PROPINSI_RPR_KODE
		,MKP.REF_KOTAKAB_RKO_KODE
		,MKP.REF_KECAMATAN_RKC_KODE
		,MKP.REF_KELURAHAN_RKL_KODE
		,MKP.MKP_NO_TELP
		,MKP.MKP_HP
		,MKP.MKP_EMAIL
		,MKP.MKP_FOTO
		,MKP.MKP_FILE_IDENTITAS
		,MKP.MKP_FILE_AKTA_LAHIR
		,MKP.MKP_FILE_BPJS
		,MKP.MKP_FILE_AKTA_NIKAH
		,MKP.MKP_FILE_NPWP
		,MKP.MKP_IS_MENINGGAL
		,MKP.MKP_IS_DIJAMIN
		,MKP.MKP_KETERANGAN
		,MKP.MKP_IS_VERIF
		,MKP.MKP_LASTUPDATE
		,MKP.MKP_USERUPDATE
		,MKP.MST_PEGAWAI_MPG_KODE
    	,RHK.RHK_NAMA
    	,RA.RAG_NAMA
    	,RPK.RPK_NAMA
    	,RM.RMA_NAMA
    	,RG.RGD_NAMA
    	,MKP.MKP_IS_PUNYA_KOMORBID
    	,MKP.REF_JENIS_PENY_KOM_RJPK_KODE
    	,MKP.MKP_IS_VAKSIN
    	,MKP.MST_PROD_IMUNISASI_MPI_KODE
    	,MPI.MPI_NAMA
    	,MKP.MKP_TGL_VAKSIN
    	,MKP.MKP_NORM
    	FROM MST_KELUARGA_PEGAWAI MKP
    	LEFT JOIN REF_HUBUNGAN_KELUARGA RHK ON RHK.RHK_KODE = MKP.REF_HUB_KEL_RHK_KODE
    	LEFT JOIN REF_AGAMA RA ON RA.RAG_KODE = MKP.REF_AGAMA_RAG_KODE    	
    	LEFT JOIN REF_PEKERJAAN RPK ON RPK.RPK_KODE = MKP.REF_PEKERJAAN_RPK_KODE
    	LEFT JOIN REF_MARITAL RM ON RM.RMA_KODE = MKP.REF_MARITAL_RMA_KODE
    	LEFT JOIN REF_GOLDAR RG ON RG.RGD_KODE = MKP.REF_GOLDAR_RGD_KODE
    	LEFT JOIN REF_NEGARA ON REF_NEGARA.RNE_KODE = MKP.REF_NEGARA_RNE_KODE
    	LEFT JOIN REF_PROPINSI ON REF_PROPINSI.RPR_KODE = MKP.REF_PROPINSI_RPR_KODE
    	LEFT JOIN REF_KOTAKAB ON REF_KOTAKAB.RKO_KODE = MKP.REF_KOTAKAB_RKO_KODE
    	LEFT JOIN REF_KECAMATAN ON REF_KECAMATAN.RKC_KODE = MKP.REF_KECAMATAN_RKC_KODE
    	LEFT JOIN REF_KELURAHAN ON REF_KELURAHAN.RKL_KODE = MKP.REF_KELURAHAN_RKL_KODE
    	LEFT JOIN MST_PRODUK_IMUNISASI MPI ON MPI.MPI_KODE = MKP.MST_PROD_IMUNISASI_MPI_KODE
    	WHERE RHK.RHK_ISAKTIF = '1'
    	-- AND RHK.RHK_ISAKTIF = '1'
    	-- AND RM.RMA_ISAKTIF = '1'
    	-- AND RG.RGD_ISAKTIF = '1' 
    	-- AND REF_NEGARA.RNE_ISAKTIF = '1'
    	-- AND REF_PROPINSI.RPR_ISAKTIF = '1'
    	-- AND REF_KOTAKAB.RKO_ISAKTIF = '1'
    	-- AND REF_KECAMATAN.RKC_ISAKTIF = '1'
    	-- AND REF_KELURAHAN.RKL_ISAKTIF = '1'
    	AND MKP.MST_PEGAWAI_MPG_KODE = '".$kodePegawai."'
		ORDER BY MKP.MKP_TGL_LAHIR ASC
		";
    	/*baca isaktif nya dinonaktifkan karena menyebabkan data ga muncul di prod*/

    	return $this->db->query($sql);
    }
    public function getTextFromIdPenyKom($idPeny)
    {
    	    	$sql = "SELECT RJPK_NAMA FROM REF_JENIS_PENYAKIT_KOMORBID WHERE RJPK_KODE = '".$idPeny."'";
    	    	$query = $this->db->query($sql);
    	    	$res = $query->row_array();
    	    	if($res){
    	    		return $res['RJPK_NAMA'];
    	    	}
    	    	else{
    	    		return 'Unknown Id';
    	    	}
    }
    public function addDataKeluargaPegawai($postData)
    {
    	$frm = $postData;
    	//echo '<pre>'; var_dump($frm); die();
		$kodePegawai = $frm['kodePegawai'];

		$userId = $this->session->userdata('userid');

		$this->db->trans_start();

		$this->db->set('MKP_KODE', 'SC_MST_KELUARGA_PEGAWAI.NEXTVAL', FALSE);
		$this->db->set('REF_HUB_KEL_RHK_KODE',$frm['hubungan_keluarga_dakepeg']);
		$this->db->set('MKP_NAMA',$frm['nama_keluarga_dakepeg']);
		$this->db->set('MKP_TGL_LAHIR',"TO_DATE('".$frm["tgl_lahir_dakepeg"]."','DD-MM-YYYY')", false);
		$this->db->set('MKP_TMP_LAHIR',$frm['tempat_lahir_dakepeg']);
		$this->db->set('MKP_JK',$frm['jenis_kelamin_dakepeg']);
		$this->db->set('REF_AGAMA_RAG_KODE',$frm['agama_dakepeg']);
		$this->db->set('REF_PEKERJAAN_RPK_KODE',$frm['pekerjaan_dakepeg']);
		$this->db->set('REF_MARITAL_RMA_KODE',$frm['status_kawin_dakepeg']);
		$this->db->set('MKP_TGL_MENIKAH',"TO_DATE('".$frm['tgl_kawin_dakepeg']."','DD-MM-YYYY')", false);
		$this->db->set('REF_GOLDAR_RGD_KODE',$frm['goldar_dakepeg']);
		$this->db->set('MKP_NOKTP',$frm['no_ktp_dakepeg']);
		$this->db->set('MKP_NOLAIN',$frm['nolain_dakepeg']);
		$this->db->set('MKP_ALAMAT',$frm['alamat_dakepeg']);
		$this->db->set('MKP_RT',$frm['rt_dakepeg']);
		$this->db->set('MKP_RW',$frm['rw_dakepeg']);
		$this->db->set('MKP_KODEPOS',$frm['kode_post_dakepeg']);
		$this->db->set('REF_NEGARA_RNE_KODE',$frm['kewarganegaraan_dakepeg']);
		$this->db->set('REF_PROPINSI_RPR_KODE',$frm['propinsi_dakepeg']);
		$this->db->set('REF_KOTAKAB_RKO_KODE',$frm['kabupaten_dakepeg']);
		$this->db->set('REF_KECAMATAN_RKC_KODE',$frm['kecamatan_dakepeg']);
		$this->db->set('REF_KELURAHAN_RKL_KODE',$frm['kelurahan_dakepeg']);
		$this->db->set('MKP_NO_TELP',$frm['notelp_dakepeg']);
		$this->db->set('MKP_HP',$frm['nohp_dakepeg']);
		$this->db->set('MKP_EMAIL',$frm['email_dakepeg']);
		
		$this->db->set('MKP_IS_MENINGGAL',$frm['is_meninggal']);
		$this->db->set('MKP_IS_DIJAMIN',$frm['is_dijamin']);
		$this->db->set('MKP_KETERANGAN', $frm['keterangan_dakepeg']);
		$this->db->set('MKP_IS_VERIF', '0');
		$this->db->set('MKP_LASTUPDATE', 'SYSDATE', false);
		$this->db->set('MKP_USERUPDATE', $userId);
		$this->db->set('MST_PEGAWAI_MPG_KODE',$kodePegawai);

		$this->db->set('MKP_NORM',$frm['no_rm_dakepeg']);
		$this->db->set('MKP_IS_PUNYA_KOMORBID', $frm['is_punya_komorbid']);
		$this->db->set('REF_JENIS_PENY_KOM_RJPK_KODE', $frm['peny_komorbid_dakepeg']);
		$this->db->set('MKP_IS_VAKSIN', $frm['is_vaksin_dakepeg']);
		$this->db->set('MST_PROD_IMUNISASI_MPI_KODE', $frm['vaksin_covid_dakepeg']);
		$this->db->set('MKP_TGL_VAKSIN', $frm['tgl_vaksin_dakepeg']);

		if(!empty($frm['foto_keluarga'])){
			$this->db->set('MKP_FOTO',$frm['foto_keluarga']);
		}
		if(!empty($frm['file_identitas_dakepeg'])){
			$this->db->set('MKP_FILE_IDENTITAS',$frm['file_identitas_dakepeg']);
		}
		if(!empty($frm['file_akta_kelahiran_dakepeg'])){
			$this->db->set('MKP_FILE_AKTA_LAHIR',$frm['file_akta_kelahiran_dakepeg']);
		}
		if(!empty($frm['file_bpjs_dakepeg'])){
			$this->db->set('MKP_FILE_BPJS',$frm['file_bpjs_dakepeg']);
		}
		if(!empty($frm['file_akta_nikah_dakepeg'])){
			$this->db->set('MKP_FILE_AKTA_NIKAH',$frm['file_akta_nikah_dakepeg']);
		}
		if(!empty($frm['file_npwp_dakepeg'])){
			$this->db->set('MKP_FILE_NPWP',$frm['file_npwp_dakepeg']);
		}
		
		$cmd = $this->db->insert('MST_KELUARGA_PEGAWAI');
		//$cmd = $this->db->get_compiled_insert('MST_KELUARGA_PEGAWAI');
				//echo "<pre>"; var_dump($cmd); die();

		$this->db->trans_complete();
		if($this->db->trans_status()){
			$this->db->trans_commit();
			return TRUE;
		}
		else{
			$this->db->trans_rollback();
			return FALSE;
		}
    }
    public function updateDataKeluargaPegawai($postData)
    {
    	$frm = $postData;
    	//echo '<pre>'; var_dump($frm); die();
		$kodePegawai = $frm['kodePegawai'];

		$userId = $this->session->userdata('userid');

		$this->db->set('REF_HUB_KEL_RHK_KODE',$frm['hubungan_keluarga_dakepeg']);
		$this->db->set('MKP_NAMA',$frm['nama_keluarga_dakepeg']);
		$this->db->set('MKP_TGL_LAHIR',"TO_DATE('".$frm["tgl_lahir_dakepeg"]."','DD-MM-YYYY')", false);
		$this->db->set('MKP_TMP_LAHIR',$frm['tempat_lahir_dakepeg']);
		$this->db->set('MKP_JK',$frm['jenis_kelamin_dakepeg']);
		$this->db->set('REF_AGAMA_RAG_KODE',$frm['agama_dakepeg']);
		$this->db->set('REF_PEKERJAAN_RPK_KODE',$frm['pekerjaan_dakepeg']);
		$this->db->set('REF_MARITAL_RMA_KODE',$frm['status_kawin_dakepeg']);
		$this->db->set('MKP_TGL_MENIKAH',"TO_DATE('".$frm['tgl_kawin_dakepeg']."','DD-MM-YYYY')", false);
		$this->db->set('REF_GOLDAR_RGD_KODE',$frm['goldar_dakepeg']);
		$this->db->set('MKP_NOKTP',$frm['no_ktp_dakepeg']);
		$this->db->set('MKP_NOLAIN',$frm['nolain_dakepeg']);
		$this->db->set('MKP_ALAMAT',$frm['alamat_dakepeg']);
		$this->db->set('MKP_RT',$frm['rt_dakepeg']);
		$this->db->set('MKP_RW',$frm['rw_dakepeg']);
		$this->db->set('MKP_KODEPOS',$frm['kode_post_dakepeg']);
		$this->db->set('REF_NEGARA_RNE_KODE',$frm['kewarganegaraan_dakepeg']);
		$this->db->set('REF_PROPINSI_RPR_KODE',$frm['propinsi_dakepeg']);
		$this->db->set('REF_KOTAKAB_RKO_KODE',$frm['kabupaten_dakepeg']);
		$this->db->set('REF_KECAMATAN_RKC_KODE',$frm['kecamatan_dakepeg']);
		$this->db->set('REF_KELURAHAN_RKL_KODE',$frm['kelurahan_dakepeg']);
		$this->db->set('MKP_NO_TELP',$frm['notelp_dakepeg']);
		$this->db->set('MKP_HP',$frm['nohp_dakepeg']);
		$this->db->set('MKP_EMAIL',$frm['email_dakepeg']);
		
		$this->db->set('MKP_IS_MENINGGAL',$frm['is_meninggal']);
		$this->db->set('MKP_IS_DIJAMIN',$frm['is_dijamin']);
		$this->db->set('MKP_KETERANGAN', $frm['keterangan_dakepeg']);
		$this->db->set('MKP_IS_VERIF', '0');
		$this->db->set('MKP_LASTUPDATE', 'SYSDATE', false);
		$this->db->set('MKP_USERUPDATE', $userId);
		$this->db->set('MST_PEGAWAI_MPG_KODE',$kodePegawai);

		$this->db->set('MKP_NORM', $frm['no_rm_dakepeg']);
		$this->db->set('MKP_IS_PUNYA_KOMORBID', $frm['is_punya_komorbid']);
		$this->db->set('REF_JENIS_PENY_KOM_RJPK_KODE', $frm['peny_komorbid_dakepeg']);
		$this->db->set('MKP_IS_VAKSIN', $frm['is_vaksin_dakepeg']);
		$this->db->set('MST_PROD_IMUNISASI_MPI_KODE', $frm['vaksin_covid_dakepeg']);
		$this->db->set('MKP_TGL_VAKSIN', $frm['tgl_vaksin_dakepeg']);

		if(!empty($frm['foto_keluarga'])){
			$this->db->set('MKP_FOTO',$frm['foto_keluarga']);
		}
		if(!empty($frm['file_identitas_dakepeg'])){
			$this->db->set('MKP_FILE_IDENTITAS',$frm['file_identitas_dakepeg']);
		}
		if(!empty($frm['file_akta_kelahiran_dakepeg'])){
			$this->db->set('MKP_FILE_AKTA_LAHIR',$frm['file_akta_kelahiran_dakepeg']);
		}
		if(!empty($frm['file_bpjs_dakepeg'])){
			$this->db->set('MKP_FILE_BPJS',$frm['file_bpjs_dakepeg']);
		}
		if(!empty($frm['file_akta_nikah_dakepeg'])){
			$this->db->set('MKP_FILE_AKTA_NIKAH',$frm['file_akta_nikah_dakepeg']);
		}
		if(!empty($frm['file_npwp_dakepeg'])){
			$this->db->set('MKP_FILE_NPWP',$frm['file_npwp_dakepeg']);
		}

		$this->db->where('MKP_KODE', $frm['idTransDataKeluargaPegawai']);
		$cmd = $this->db->update('MST_KELUARGA_PEGAWAI');

		if ($cmd) {
			return TRUE;
		} else {	
			return FALSE;
		}
    }
    public function getPropinsiByNegara($kodeNegara)
    {
    	$query = $this->db->get_where('REF_PROPINSI', array('REF_NEGARA_RNE_KODE' => $kodeNegara));
    	return $query->result_array();
    }
    public function getKabupatenByPropinsi($kodePropinsi)
    {
    	$query = $this->db->get_where('REF_KOTAKAB', array('REF_PROPINSI_RPR_KODE' => $kodePropinsi));
    	return $query->result_array();
    }
    public function getKecamatanByKabupaten($kodeKabupaten)
    {
    	$query = $this->db->get_where('REF_KECAMATAN', array('REF_KOTAKAB_RKO_KODE' => $kodeKabupaten));
    	return $query->result_array();
    }
    public function getKelurahanByKecamatan($kodeKecamatan)
    {
    	$query = $this->db->get_where('REF_KELURAHAN', array('REF_KECAMATAN_RKC_KODE' => $kodeKecamatan));
    	return $query->result_array();
    }
    public function getJenisFileUploadDokumen()
    {
    	$this->db->order_by('UPPER(RJFUP_NAMA) ASC');
    	$query = $this->db->get_where('REF_JENIS_FILE_UPLOAD_PEG', array('RJFUP_ISAKTIF' => '1'));
    	return $query->result_array(); 
    }
    public function simpanUploadDokumen($dataSimpan)
    {
    	$nextValSc = $this->ora_get_sequence('SC_TRANS_UPLOAD_FILE_PEGAWAI');
		$this->db->set('TUFP_ID', $nextValSc, FALSE);
		$this->db->set('REF_JNS_FILE_UPL_PEG_RJFUP_KOD', $dataSimpan['REF_JNS_FILE_UPL_PEG_RJFUP_KOD']);
		$this->db->set('TUFP_KETERANGAN', $dataSimpan['TUFP_KETERANGAN']);
		$this->db->set('SET_JENIS_DATA_PEG_SJDPEG_ID', $dataSimpan['SET_JENIS_DATA_PEG_SJDPEG_ID']);

		if($dataSimpan['TUFP_TGL_UPLOAD'] != ''){
			$this->db->set('TUFP_TGL_UPLOAD', "TO_DATE('".$dataSimpan['TUFP_TGL_UPLOAD']."', 'MM/DD/YYYY HH24:MI:SS')", FALSE);	
		}
		else{
			$this->db->set('TUFP_TGL_UPLOAD', '');
		}
		
		$this->db->set('TUFP_NAMA_FILE', $dataSimpan['TUFP_NAMA_FILE']);
		$this->db->set('TUFP_LOKASI_FILE', $dataSimpan['TUFP_LOKASI_FILE']);
		$this->db->set('TUFP_IS_VERIF_SDM', $dataSimpan['TUFP_IS_VERIF_SDM']);
		if($dataSimpan['TUFP_TGL_VERIF'] != ''){
			$this->db->set('TUFP_TGL_VERIF', "TO_DATE('".$dataSimpan['TUFP_TGL_VERIF']."', 'MM/DD/YYYY HH24:MI:SS')", FALSE);
		}
		$this->db->set('TUFP_USER_VERIF', $dataSimpan['TUFP_USER_VERIF']);

		if($dataSimpan['TUFP_INSERTDATE'] != ''){
			$this->db->set('TUFP_INSERTDATE', "TO_DATE('".$dataSimpan['TUFP_INSERTDATE']."', 'MM/DD/YYYY HH24:MI:SS')", FALSE);
		}
		else{
			$this->db->set('TUFP_INSERTDATE',  'SYSDATE', FALSE);	
		}

		$this->db->set('TUFP_USERINSERT', $dataSimpan['TUFP_USERINSERT']);

		if($dataSimpan['TUFP_LASTUPDATE'] != ''){
			$this->db->set('TUFP_LASTUPDATE', "TO_DATE('".$dataSimpan['TUFP_LASTUPDATE']."', 'MM/DD/YYYY HH24:MI:SS')", FALSE);
		}
		else{
			$this->db->set('TUFP_LASTUPDATE', 'SYSDATE', FALSE);	
		}
		$this->db->set('TUFP_USERUPDATE', $dataSimpan['TUFP_USERUPDATE']);
		$this->db->set('MST_PEGAWAI_MPG_KODE', $dataSimpan['MST_PEGAWAI_MPG_KODE']);
		$insert = $this->db->insert('TRANS_UPLOAD_FILE_PEGAWAI');
		return $insert;
    }
    public function updateUploadDokumen($param)
    {
    	$query = $this->db->get_where('TRANS_UPLOAD_FILE_PEGAWAI', array('TUFP_ID'=>$param['TUFP_ID']));
    	$dataSebelum = $query->row_array();

    	foreach ($param as $key => $value) {
    		if($key == 'TUFP_TGL_UPLOAD' || $key == 'TUFP_INSERTDATE' || $key == 'TUFP_LASTUPDATE'){
    			$this->db->set($key, "TO_DATE('$value', 'MM/DD/YYYY HH24:MI:SS')", false);
    		}
    		else{
    			$this->db->set($key, $value);	
    		}
    	}
    	$this->db->where('TUFP_ID', $param['TUFP_ID']);
		$status = $this->db->update('TRANS_UPLOAD_FILE_PEGAWAI');
		if($status){
			$ret = array(
				'status'=>true,
				'msg'=>'Berhasil Update Data Upload Dokumen.',
				'dataSebelumUpdate'=>$dataSebelum,
			);
		}	
		else{
			$ret = array(
				'status'=>false,
				'msg'=>'Gagal Update Data Upload Dokumen.',
				'dataSebelumUpdate'=>array(),
			);
		}
		return $ret;
    }

    public function getNipByMpgKode($mpg_kode)
    {
    	$this->db->select('MPG_NIP');
    	$this->db->where('MPG_KODE', $mpg_kode);
    	$query = $this->db->get('MST_PEGAWAI');
    	$nip_pegawai = $query->row_array();
    	if(!empty($nip_pegawai)){
    		return $nip_pegawai['MPG_NIP'];
    	}
    	else{
    		return false;
    	}
    }

    public function loadDataRiwayatUploadDokumen($mpg_kode)
    {
    	$this->db->select('TUFP_ID, TUFP_NAMA_FILE, TUFP_LOKASI_FILE, TUFP_IS_VERIF_SDM, REF_JNS_FILE_UPL_PEG_RJFUP_KOD, RJFUP_NAMA, TUFP_KETERANGAN');
    	$this->db->select("TO_CHAR(TUFP_TGL_UPLOAD,'DD-MM-YYYY HH24:MI') AS TUFP_TGL_UPLOAD", FALSE);
    	$this->db->where(array('MST_PEGAWAI_MPG_KODE'=>$mpg_kode)); 
    	$this->db->from('TRANS_UPLOAD_FILE_PEGAWAI');
    	$this->db->join('REF_JENIS_FILE_UPLOAD_PEG', 'REF_JENIS_FILE_UPLOAD_PEG.RJFUP_KODE = TRANS_UPLOAD_FILE_PEGAWAI.REF_JNS_FILE_UPL_PEG_RJFUP_KOD', 'left');
    	$this->db->order_by('TUFP_ID', 'ASC');
    	$query = $this->db->get();
    	return $query->result_array();
    }

    public function getDataHistoryUploadDokumen($kode_pegawai='')
    {
    	$this->db->select('TUFP_ID, TUFP_NAMA_FILE, TUFP_LOKASI_FILE, TUFP_IS_VERIF_SDM, REF_JNS_FILE_UPL_PEG_RJFUP_KOD, RJFUP_NAMA, TUFP_KETERANGAN');
    	$this->db->select("TO_CHAR(TUFP_TGL_UPLOAD,'DD-MM-YYYY HH24:MI') AS TUFP_TGL_UPLOAD", FALSE);
    	$this->db->where(array('MST_PEGAWAI_MPG_KODE'=>$kode_pegawai)); 
    	$this->db->from('TRANS_UPLOAD_FILE_PEGAWAI');
    	$this->db->join('REF_JENIS_FILE_UPLOAD_PEG', 'REF_JENIS_FILE_UPLOAD_PEG.RJFUP_KODE = TRANS_UPLOAD_FILE_PEGAWAI.REF_JNS_FILE_UPL_PEG_RJFUP_KOD', 'left');
    	$this->db->order_by('UPPER(RJFUP_NAMA)', 'ASC');
    	$query = $this->db->get();
    	return $query;
    }

    public function getDataHistoryUploadDokumenByJenis($kode_pegawai='', $key)
    {
    	$this->db->select('TUFP_ID, TUFP_NAMA_FILE, TUFP_LOKASI_FILE, TUFP_IS_VERIF_SDM, REF_JNS_FILE_UPL_PEG_RJFUP_KOD, RJFUP_NAMA');
    	$this->db->select("TO_CHAR(TUFP_TGL_UPLOAD,'DD-MM-YYYY HH24:MI') AS TUFP_TGL_UPLOAD", FALSE);
    	$this->db->where(array('MST_PEGAWAI_MPG_KODE'=>$kode_pegawai,
    							'REF_JNS_FILE_UPL_PEG_RJFUP_KOD'=>$key)); 
    	$this->db->from('TRANS_UPLOAD_FILE_PEGAWAI');
    	$this->db->join('REF_JENIS_FILE_UPLOAD_PEG', 'REF_JENIS_FILE_UPLOAD_PEG.RJFUP_KODE = TRANS_UPLOAD_FILE_PEGAWAI.REF_JNS_FILE_UPL_PEG_RJFUP_KOD', 'left');
    	$this->db->order_by('UPPER(RJFUP_NAMA)', 'ASC');
    	$query = $this->db->get();
    	return $query;
    }
    
    public function getNameJenisFileByIdArray($arrIdJenisFile = array())
    {
    	$arrNamaJenisFile = array();
    	if(!empty($arrIdJenisFile)){
    		$this->db->select('RJFUP_KODE, RJFUP_NAMA');
    		$this->db->where_in('RJFUP_KODE', $arrIdJenisFile);
    		$query = $this->db->get('REF_JENIS_FILE_UPLOAD_PEG');
	    	$dataJenisFile = $query->result_array();

	    	if(!empty($dataJenisFile)){
		    	foreach ($dataJenisFile as $key => $value) {
		    		$keyArrIdJenisFile = array_search($value['RJFUP_KODE'], $arrIdJenisFile);
		    		if($keyArrIdJenisFile !== FALSE){
		    			$arrNamaJenisFile[$keyArrIdJenisFile] = $value['RJFUP_NAMA'];
		    		}
		    	}
	    	}
    	}

    	return $arrNamaJenisFile;
    }

    public function getNameJenisFileById($idJenisFile)
    {
		$this->db->select('RJFUP_NAMA');
		$this->db->where('RJFUP_KODE', $idJenisFile);
		$query = $this->db->get('REF_JENIS_FILE_UPLOAD_PEG');
    	$dataJenisFile = $query->row_array();
    	if(!empty($dataJenisFile)){
    		return $dataJenisFile['RJFUP_NAMA'];	
    	}
    	else{
    		return false;
    	}
    }

    public function getFileNameUploadDokumen($where = array())
    { 
    	$this->db->select('TUFP_NAMA_FILE, TUFP_LOKASI_FILE, MST_PEGAWAI_MPG_KODE');
    	$this->db->where('TUFP_ID', $where['idTransUploadDokumen']);
    	$query = $this->db->get('TRANS_UPLOAD_FILE_PEGAWAI');
    	$arrData = $query->row_array();
    	if(!empty($arrData)){
    		$return = $arrData;
    	}
    	else{
    		$return = false;
    	}
    	return $return;
    }
    public function getFileUploadDokumenById($where = array())
    {
    	$this->db->select('TUFP.*, RJFUP.RJFUP_NAMA');
    	$this->db->where('TUFP_ID', $where['idTransUploadDokumen']);
    	$this->db->from('TRANS_UPLOAD_FILE_PEGAWAI TUFP');
    	$this->db->join('REF_JENIS_FILE_UPLOAD_PEG RJFUP', 'RJFUP.RJFUP_KODE = TUFP.REF_JNS_FILE_UPL_PEG_RJFUP_KOD', 'left');
    	$query = $this->db->get();
    	$arrData = $query->row_array();
    	if(!empty($arrData)){
    		$return = $arrData;
    	}
    	else{
    		$return = false;
    	}
    	return $return;
    }
    public function deleteUploadDokumen($where = array())
    {
    	$this->db->where(array('TUFP_ID'=>$where['idTransUploadDokumen']));
    	$delete = $this->db->delete('TRANS_UPLOAD_FILE_PEGAWAI');
    	if($delete){
    		return true;
    	}
    	else{
    		return false;
    	}
    }
    public function verifUploadDokumen($idTrans, $kodePegawai, $userVerif)
    {
		$response = array(
			'status'=> 0,
			'dataHistoryUploadDokumen'=>array(),
			'msg' => 'Terjadi Kesalahan Saat Verifikasi.',
		); 

    	$this->db->set('TUFP_IS_VERIF_SDM', '1');
    	$this->db->set('TUFP_TGL_VERIF', 'SYSDATE', FALSE);
    	$this->db->set('TUFP_USER_VERIF', $userVerif);

    	$this->db->where('TUFP_ID', $idTrans);
    	$update = $this->db->update('TRANS_UPLOAD_FILE_PEGAWAI');
    	if($update){
    		$objectData = $this->getDataHistoryUploadDokumen($kodePegawai);
	    	$response = array(
				'status'=> 1,
				'dataHistoryUploadDokumen'=>$objectData,
				'msg' => 'Berhasil verifikasi.',
			);
    	}
    	return $response;
    }
    
    public function dbHapusUploadDokumen($params = array()) {
	$idTrans = $params['idTrans'];
	$kodePegawai = $params['kodePegawai'];
	
	$response = array(
	    'status'=> 0,
	    'dataHistoryUploadDokumen'=>array(),
	    'msg' => 'Terjadi Kesalahan Saat Hapus Data.',
	);
	
	$namaFile = '';
	$row = $this->trans_penugasan_pegawai_model->getFileUploadDokumenById(array('idTransUploadDokumen' => $idTrans));
	if ($row) {
		$namaFile = $row['TUFP_LOKASI_FILE'].'/'.$row['TUFP_NAMA_FILE'];
	}
	$deleteFile = ftpDeleteFileServer('upload_file_pegawai_sdm', $namaFile);
	
	$this->db->trans_begin();

	// delete data from table
    	$this->db->where('TUFP_ID', $idTrans);
    	$update = $this->db->delete('TRANS_UPLOAD_FILE_PEGAWAI');
	
	// delete file from FTP
	
	if ($this->db->trans_status() === FALSE && $deleteFile['status'] == FALSE) {
	    $this->db->trans_rollback();
	    
	    $response['msg'] = $deleteFile['msg'];
	} else {
	    $this->db->trans_commit();
	
	    if($update){
		$objectData = $this->getDataHistoryUploadDokumen($kodePegawai);
		$response = array(
		    'status'=> 1,
		    'dataHistoryUploadDokumen' => $objectData,
		    'msg' => 'Berhasil menghapus data.',
		);
	    }
	}
	
    	return $response;
    }
    public function getDataHistoryPenghargaanPegawai($kodePegawai) {
		$query = $this->db->query("
			SELECT TPENGPEG.TPENGP_ID
			,MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS \"NAMA\"
			,MP.MPG_NIP
			,TPENGPEG.REF_JNS_PENG_RJPENG_KODE
			,RJP.RJPENG_NAMA
			,RKP.RKPENG_KODE
			,RKP.RKPENG_NAMA
			,TPENGPEG.TPENGP_NO_SK
			,TO_CHAR(TPENGPEG.TPENGP_TGL_SK, 'DD-MM-YYYY') AS \"TPENGP_TGL_SK\"
			,TPENGPEG.RJPENG_KETERANGAN
			,TPENGPEG.RJPENG_FILE
			FROM TRANS_PENGHARGAAN_PEGAWAI TPENGPEG
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPENGPEG.MST_PEGAWAI_MPG_KODE
			LEFT JOIN REF_JENIS_PENGHARGAAN RJP ON RJP.RJPENG_KODE = TPENGPEG.REF_JNS_PENG_RJPENG_KODE
			LEFT JOIN REF_KATEGORI_PENGHARGAAN RKP ON RKP.RKPENG_KODE = RJP.REF_KAT_PENG_RKPENG_KODE
			WHERE TPENGPEG.MST_PEGAWAI_MPG_KODE = '".$kodePegawai."'
			ORDER BY TPENGPEG.TPENGP_TGL_SK DESC
            ");
		return $query;
	}
	public function simpanPenghargaanPegawai($post)
    {
    	$errorMsg = '';
    	$this->db->set('MST_PEGAWAI_MPG_KODE', $post['MST_PEGAWAI_MPG_KODE']);
    	$this->db->set('REF_JNS_PENG_RJPENG_KODE', $post['REF_JNS_PENG_RJPENG_KODE']);
    	$this->db->set('TPENGP_NO_SK', $post['TPENGP_NO_SK']);
    	$this->db->set('RJPENG_KETERANGAN', $post['RJPENG_KETERANGAN']);
    	$this->db->set('TPENGP_LASTUPDATE', 'SYSDATE', FALSE);
    	$this->db->set('TPENGP_USERUPDATE', $post['TPENGP_USERINSERT']);
    	$this->db->set('TPENGP_TGL_SK', "TO_DATE('".$post['TPENGP_TGL_SK']."','DD-MM-YYYY')", FALSE);
    	if($post['RJPENG_FILE']){
    		$this->db->set('RJPENG_FILE', $post['RJPENG_FILE']);
    	}

    	if($post['isverif_data_sdm'] == '1'){

    	}
    	if(!$post['TPENGP_ID']){
    		$this->db->set('TPENGP_ID', 'SC_TRANS_PENGHARGAAN_PEGAWAI.nextval',FALSE);
    		$this->db->set('TPENGP_INSERTDATE', 'SYSDATE', FALSE);
    		$this->db->set('TPENGP_USERINSERT', $post['TPENGP_USERINSERT']);
    		try {
		    	$this->db->insert('TRANS_PENGHARGAAN_PEGAWAI');
			} catch (Exception $e) {
			    $errorMsg = $e->getMessage();
			}
    	}
    	else{
    		try {
    			$this->db->where('TPENGP_ID', $post['TPENGP_ID']);
		    	$this->db->update('TRANS_PENGHARGAAN_PEGAWAI');
			} catch (Exception $e) {
			    $errorMsg = $e->getMessage();
			}
    	}

		if($errorMsg == ''){
			$return = array('status'=>true,
							'msg'=>'Berhasil Simpan.');
		}
		else{
			$return = array('status'=>false,
							'msg'=>'Gagal Simpan dengan pesan : '.$errorMsg);
		}
		return $return;
    }
    public function listPegawai($q)
    {
    	$sql = "SELECT MPG_KODE \"id\",
				MPG_GELAR_DEPAN||' '||MPG_NAMA||' '||MPG_GELAR_BELAKANG||' ('||MPG_NIP||')' \"text\" 
				FROM MST_PEGAWAI 
				WHERE UPPER(MPG_GELAR_DEPAN) LIKE UPPER('%".$q."%')
				OR UPPER(MPG_NAMA) LIKE UPPER('%".$q."%')
				OR UPPER(MPG_GELAR_BELAKANG) LIKE UPPER('%".$q."%')
				OR UPPER(MPG_NIP) LIKE UPPER('%".$q."%')";
		$query = $this->db->query($sql);
		return $query->result_array();
    }
    
    public function dbGetDataMasaAktifStr($params = array()) {
	$where = "";
	$addWhere = array();	
	$kodePegawai = '';
	
	$addWhere[] = "MP.MPG_ISAKTIF = '1' AND MP.MPG_IS_MENINGGAL = '0'";
	
	if (!empty($params['kodePegawai'])) {
		$kodePegawai = $params['kodePegawai'];
		$addWhere[] = "MP.MPG_KODE = '$kodePegawai'";
	}
	if (!empty($params['periodeFilter'])) {
		$periodeFilter = $params['periodeFilter'];
		$addWhere[] = "((TRUNC(TSP.TSTRP_TGL_AKHIR) BETWEEN TRUNC(SYSDATE) AND ADD_MONTHS(TRUNC(SYSDATE), $periodeFilter)) OR (TRUNC(TSP.TSTRP_TGL_AKHIR) < TRUNC(SYSDATE) AND TRUNC(TSP.TSTRP_TGL_AKHIR) > ADD_MONTHS(TRUNC(SYSDATE), -6) ))";
	}
	if (!empty($params['tglAwal']) && !empty($params['tglAkhir'])) {
		$tglAwal = $params['tglAwal'];
		$tglAkhir = $params['tglAkhir'];
		$addWhere[] = "(TRUNC(TSP.TSTRP_TGL_AKHIR) BETWEEN TO_DATE('$tglAwal','DD-MM-YYYY') AND TO_DATE('$tglAkhir','DD-MM-YYYY'))";
	}
	if (isset($params['tipeNaker'])) {
	    $tipeNaker = $params['tipeNaker'];
	    
	    $addWhere[] = "TK.RJKTK_TIPE = '$tipeNaker'";
	}

	if(!empty($addWhere)) {
	    $where = "WHERE " . implode(" AND ", $addWhere);
	}
	
	$query = $this->db->query("
		SELECT TSP.TSTRP_ID \"id\"
			,MP.MPG_KODE \"kodePegawai\"
			,MP.MPG_NIP \"nip\"
			,NVL(MP.MPG_GELAR_DEPAN || ' ', '') || INITCAP(MP.MPG_NAMA) || ' ' || MP.MPG_GELAR_BELAKANG AS \"nama\"
			,CASE 
				WHEN MP.MPG_JK = '0'
					OR lower(MP.MPG_JK) = 'p'
					THEN 'P'
				ELSE 'L'
				END \"jenisKelamin\"
			,CASE 
			WHEN MP.MST_SMF_MSMF_KODE IS NOT NULL THEN RS.RPPS_NAMA 
			ELSE '-'
			END AS \"spesialis\"
			,RS.RPPS_KODE AS \"spesialis_kode\"
			,NVL(MS.MSMF_NAMA, '-') AS \"smf\"
			,MS.MSMF_KODE
			,TO_CHAR(TSP.TSTRP_TGL_AWAL, 'DD-MM-YYYY') \"tglAwal\"
			,TO_CHAR(TSP.TSTRP_TGL_AKHIR, 'DD-MM-YYYY') \"tglAkhir\"
			,CASE 
				WHEN TRUNC(TSP.TSTRP_TGL_AKHIR) BETWEEN TRUNC(SYSDATE)
						AND ADD_MONTHS(SYSDATE, 3)
					THEN 'Akan Berakhir'
				WHEN TRUNC(TSP.TSTRP_TGL_AKHIR) < TRUNC(SYSDATE)
					THEN 'Berakhir'
				ELSE 'Masih Berlaku'
				END AS \"statusAktif\"
			,FLOOR(TRUNC(TSP.TSTRP_TGL_AKHIR) - TRUNC(SYSDATE)) AS \"sisaMasaAktif\"
			,MP.MPG_TMP_LAHIR \"tempatLahir\"
			,TO_CHAR(MP.MPG_TGL_LAHIR, 'DD-MM-YYYY') \"tanggalLahir\"
			,FLOOR((SYSDATE - MP.MPG_TGL_LAHIR) / 365) AS \"umur\"
			,MP.REF_AGAMA_RAG_KODE \"kodeAgama\"
			,MP.MPG_HP \"noHp\"
			,MP.MPG_NO_TELP \"noTelp\"
			,CASE 
				WHEN MP.MST_SMF_MSMF_KODE IS NOT NULL THEN RS.RPPS_NAMA 
				ELSE TK.RJKTK_NAMA
			END AS \"profesiSpesialis\"
		FROM (
			SELECT 
				ROW_NUMBER() OVER (PARTITION BY TSP.MST_PEGAWAI_MPG_KODE ORDER BY TSP.TSTRP_TGL_AWAL DESC) RN
				,TSP.*
			FROM TRANS_STR_PEGAWAI TSP
			WHERE TSP.TSTRP_IS_AKTIF = '1'
		) TSP
		JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TSP.MST_PEGAWAI_MPG_KODE AND TSP.RN = 1
		LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MP.MST_SMF_MSMF_KODE
		LEFT JOIN REF_SPESIALIS RS ON RS.RPPS_KODE = TSP.REF_SPESIALIS_RPPS_KODE
		LEFT JOIN (
			SELECT SUB_TK.*
					,RJK.*
					,ROW_NUMBER() OVER (PARTITION BY SUB_TK.MST_PEG_MPG_KODE ORDER BY SUB_TK.TKTK_TGL_AWAL DESC) RN
			FROM TRANS_KETENAGAKERJAAN SUB_TK
			LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = SUB_TK.REF_JNS_TNGKRJ_RJKTK_KODE
			--WHERE TRUNC(SYSDATE) BETWEEN TRUNC(SUB_TK.TKTK_TGL_AWAL) AND TRUNC(NVL(SUB_TK.TKTK_TGL_AKHIR, SYSDATE))
				--AND SUB_TK.TKTK_ISAKTIF = '1'
		) TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.RN = 1	    
		$where    
		ORDER BY \"sisaMasaAktif\" ASC
	    ");
	
	return $query;
    }
    
    public function getDataHistoryKetenagakerjaanTmp($kodePegawai) {
	$query = $this->db->query("
            SELECT 
			TSPD.TSPD_ID AS TKTK_ID
			,TSPD.MST_PEGAWAI_MPG_KODE AS MST_PEG_MPG_KODE
			,'' AS REF_JNS_TNGKRJ_RJKTK_KODE				
			,'' AS RJKTK_NAMA
			,TSPD.TSPD_NOSK AS TKTK_NO_SK
			,TO_CHAR(TSPD.TSPD_TGLSK, 'DD-MM-YYYY') AS TKTK_TGL_SK
			,MP.MPG_GELAR_DEPAN AS TKTK_GELAR_DEPAN
			,MP.MPG_GELAR_BELAKANG AS TKTK_GELAR_BELAKANG
			,'' AS REF_JNS_KONS_RJKONS_KODE
			,'' AS RJKONS_NAMA
			,TO_CHAR(TSPD.TSPD_TGL_AWAL, 'DD-MM-YYYY') AS TKTK_TGL_AWAL
			,TO_CHAR(TSPD.TSPD_TGL_AWAL, 'YYYY-MM-DD') AS TKTK_TGL_AWAL_ORDER
			,TO_CHAR(TSPD.TSPD_TGL_AKHIR, 'DD-MM-YYYY') AS TKTK_TGL_AKHIR
			,TSPD.REF_SPESIALIS_RPPS_KODE AS SPESIALIS_KODE
			,RS.RPPS_NAMA AS SPESIALIS_TEXT
			,MSMF_KODE AS SMF_KODE
			,MS.MSMF_NAMA AS SMF_TEXT
			,MSS.MSSMF_KODE AS SUB_SMF_KODE
			,MSS.MSSMF_NAMA AS SUB_SMF_TEXT
			,'' AS NO_SURAT_VERIF
			,'' AS NO_KOMPETENSI
			,'' AS PENDIDIKAN_KODE
			,'' AS PENDIDIKAN_TEXT
			,TSPD_IS_AKTIF AS STATUS_AKTIF
            FROM TRANS_SPK_DOKTER TSPD
            JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TSPD.MST_PEGAWAI_MPG_KODE
            LEFT JOIN REF_SPESIALIS RS ON RS.RPPS_KODE = TSPD.REF_SPESIALIS_RPPS_KODE
            LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = TSPD.MST_SMF_MSMF_KODE
			LEFT JOIN MST_SUB_SMF MSS ON MSS.MSSMF_KODE = TSPD.MST_SUB_SMF_MSSMF_KODE
            WHERE TSPD.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
            ORDER BY TSPD.TSPD_LASTUPDATE DESC
		");

	return $query;
    }
    public function getLevelPerawat() {
        $this->db->select('RLPKP_KODE, RLPKP_NAMA');
        $this->db->from('REF_LEVEL_PK_PERAWAT');
        $this->db->where('RLPKP_ISAKTIF', '1');
        $this->db->order_by('RLPKP_NAMA', 'ASC');
        $qry = $this->db->get();
        
        return $qry;
    }

    public function pipaSearchParser($arrKolomTargetBalikan, $namaKolomPipa, $namaTabel, $stringYanDicari, $where = '')
    {
    	if($where != ''){
    		$where = 'WHERE '.$where;
    	}
    	$sql = "SELECT ".$arrKolomTargetBalikan.", ".$namaKolomPipa." FROM ".$namaTabel." ".$where;
    	$query = $this->db->query($sql);
    	$resultPipa = $query->result_array();
    	$kembalian = array();
    	foreach ($resultPipa as $key => $value) {
    		$exp = array();
    		$exp = explode('|', $value[$namaKolomPipa]);
    		foreach ($exp as $keyExp => $valueExp) {
    			if($stringYanDicari == $valueExp){
    				$kembalian[]=$value[$arrKolomTargetBalikan];
    				break; 
    			}
    		}
    	}
    	return $kembalian;
    }

    public function getAreaKlinisNonDokter($jenisKetenagakerjaan)
    {
    	$getMAKNDKODE = $this->pipaSearchParser('MAKND_KODE', 'REF_JNS_TNGKRJ_RJKTK_KODE', 'MST_AREA_KLINIS_NON_DOKTER', $jenisKetenagakerjaan, 'MAKND_ISAKTIF=\'1\'');
    	$result = array();
    	if(!empty($getMAKNDKODE)){
    		$inKodeMAKND = implode(',', $getMAKNDKODE);
    		$sql = "SELECT * FROM MST_AREA_KLINIS_NON_DOKTER WHERE MAKND_KODE IN (".$inKodeMAKND.")";
	    	$query = $this->db->query($sql);
	    	$result = $query->result_array();
    	}
    	return $result;
    }

   	public function getFileKredensialPegawai($params = array())
	{
		$id = '';
		if (!empty($params['idKredensial'])) {
			$id = $params['idKredensial'];
		}

		$query = $this->db->query("
            SELECT TKREDP_FILE_KREDENSIAL FROM TRANS_KREDENSIAL_PEGAWAI WHERE TKREDP_ID = ".$id."
        ");

		return $query->row_array();
	}

	public function getFileRekomendasiKredensialPegawai($params = array())
	{
		$id = '';
		if (!empty($params['idKredensial'])) {
			$id = $params['idKredensial'];
		}

		$query = $this->db->query("
            SELECT TKREDP_FILE_REKOMENDASI FROM TRANS_KREDENSIAL_PEGAWAI WHERE TKREDP_ID = ".$id."
        ");

		return $query->row_array();
	}

    public function getDataHistoryKredensialPegawai($kodePegawai)
    {
    	$sql = "SELECT 
    			TKREDP_ID, 
				MST_PEGAWAI_MPG_KODE, 
				TO_CHAR(TKREDP_TGL, 'DD-MM-YYYY') AS TGL_KREDENSIAL,
				MST_RUANG_RS_MSRRS_KODE AS MST_RUANG,
				MSRRS.MSRRS_NAMA AS MST_RUANG_TEXT, 
				TKREDP_LOKASI, 
				MST_TIM_KRED_MTKRED_KODE AS TIM_KREDENSIAL,
				MTKRED.MTKRED_NAMA AS TIM_KREDENSIAL_TEXT, 
				TKREDP_NO_REKOMENDASI, 
				TO_CHAR(TKREDP_TGL_REKOMENDASI, 'DD-MM-YYYY') AS TGL_REKOMENDASI, 
				TKREDP_FILE_KREDENSIAL, 
				TKREDP_FILE_REKOMENDASI,
				TKREDP_JENIS_KREDENSIAL, 
				CASE WHEN TKREDP_JENIS_KREDENSIAL = '1' THEN 'Pertama' ELSE 'Rekredensial' END TKREDP_JENIS_KREDENSIAL_TEXT, 
				TKREDP_ALASAN_KREDENSIAL,
				CASE WHEN TKREDP_ALASAN_KREDENSIAL = '1' THEN 'Pegawai Baru'
				WHEN TKREDP_ALASAN_KREDENSIAL = '2' THEN 'Pindahan RS Lain'
				WHEN TKREDP_ALASAN_KREDENSIAL = '3' THEN 'Rotasi'
				WHEN TKREDP_ALASAN_KREDENSIAL = '4' THEN 'Kenaikan Jenjang PK'
				WHEN TKREDP_ALASAN_KREDENSIAL = '5' THEN 'Perpanjangan SPK karena STR ED'
				WHEN TKREDP_ALASAN_KREDENSIAL = '0' THEN 'Lainnya'
				ELSE 'Tidak diketahui' END TKREDP_ALASAN_KREDENSIAL_TEXT, 
				TKREDP_ALASAN_LAIN, 
				TKREDP_TGL_KREDENSIAL_ULANG
				FROM TRANS_KREDENSIAL_PEGAWAI TKREDP
				LEFT JOIN MST_RUANG_RS MSRRS ON MSRRS.MSRRS_KODE = TKREDP.MST_RUANG_RS_MSRRS_KODE
				LEFT JOIN MST_TIM_KREDENSIAL MTKRED ON MTKRED.MTKRED_KODE = TKREDP.MST_TIM_KRED_MTKRED_KODE
				WHERE TKREDP.MST_PEGAWAI_MPG_KODE = '".$kodePegawai."' ORDER BY TKREDP.TKREDP_TGL DESC";
    	$query = $this->db->query($sql);
    	return $query;
    }
    public function insertDataKredensialPegawai($params='')
    {
		$kodePegawai = $params['kodePegawai'];
		$tglKredensialPegawai = $params['tglKredensialPegawai'];
		$tglKredensialUlangPegawai = $params['tglKredensialUlangPegawai'];
		$timKredensialPegawai = $params['timKredensialPegawai'];
		$jenisKredensialPegawai = $params['jenisKredensialPegawai'];
		$ruangKredensialPegawai = $params['ruangKredensialPegawai'];

		$query = $this->db->query("SELECT MSRRS_NAMA FROM MST_RUANG_RS WHERE MSRRS_KODE = '".$ruangKredensialPegawai."'");
		$row_ruang =  $query->row_array();
		if(!empty($row_ruang)){
			$lokasi = $row_ruang['MSRRS_NAMA'];
		}
		else{
			$lokasi = '-';	
		}

		$alasanKredensialPegawai = $params['alasanKredensialPegawai'];
		$namaFileKredensial = $params['namaFileKredensial'];
		$noRekomendasiKredensialPegawai = $params['noRekomendasiKredensialPegawai'];
		$alasanLainKredensialPegawai = $params['alasanLainKredensialPegawai'];
		$tglRekomendasiKredensialPegawai = $params['tglRekomendasiKredensialPegawai'];
		$namaFileRekomendasiKredensial = $params['namaFileRekomendasiKredensial'];
		$userId = $this->session->userdata('userid');

		$this->db->trans_begin();

		$nextValSc = $this->ora_get_sequence('SC_TRANS_KREDENSIAL_PEGAWAI');

		$this->db->set('TKREDP_ID', $nextValSc);	
		$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai);

		if($tglKredensialPegawai){
			$this->db->set('TKREDP_TGL', "TO_DATE('$tglKredensialPegawai','DD-MM-YYYY')", FALSE);
		}

		$this->db->set('MST_RUANG_RS_MSRRS_KODE', $ruangKredensialPegawai);	
		$this->db->set('TKREDP_LOKASI', $lokasi);	
		$this->db->set('MST_TIM_KRED_MTKRED_KODE', $timKredensialPegawai);	
		$this->db->set('TKREDP_NO_REKOMENDASI', $noRekomendasiKredensialPegawai);

		if($tglRekomendasiKredensialPegawai){
			$this->db->set('TKREDP_TGL_REKOMENDASI', "TO_DATE('$tglRekomendasiKredensialPegawai','DD-MM-YYYY')", FALSE);
		}

		$this->db->set('TKREDP_INSERTDATE', 'SYSDATE', FALSE);	
		$this->db->set('TKREDP_USERINSERT', $userId);	
		$this->db->set('TKREDP_LASTUPDATE', 'SYSDATE', FALSE);	
		$this->db->set('TKREDP_USERUPDATE', $userId);
		if($namaFileKredensial != ''){
			$this->db->set('TKREDP_FILE_KREDENSIAL', $namaFileKredensial);	
		}
		if($namaFileRekomendasiKredensial){
			$this->db->set('TKREDP_FILE_REKOMENDASI', $namaFileRekomendasiKredensial);
		}	
		$this->db->set('TKREDP_JENIS_KREDENSIAL', $jenisKredensialPegawai);	
		$this->db->set('TKREDP_ALASAN_KREDENSIAL', $alasanKredensialPegawai);	
		$this->db->set('TKREDP_ALASAN_LAIN', $alasanLainKredensialPegawai);
		if($tglKredensialUlangPegawai){
			$this->db->set('TKREDP_TGL_KREDENSIAL_ULANG', "TO_DATE('$tglKredensialUlangPegawai','DD-MM-YYYY')", FALSE);
		}																																											
		
		$this->db->insert("TRANS_KREDENSIAL_PEGAWAI");
		$idTransKetenagakerjaan = $nextValSc;

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
    }
	public function updateDataKredensialPegawai($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$idKredensialPegawai = $params['idKredensialPegawai'];
		$tglKredensialPegawai = $params['tglKredensialPegawai'];
		$tglKredensialUlangPegawai = $params['tglKredensialUlangPegawai'];
		$timKredensialPegawai = $params['timKredensialPegawai'];
		$jenisKredensialPegawai = $params['jenisKredensialPegawai'];
		$ruangKredensialPegawai = $params['ruangKredensialPegawai'];

		$query = $this->db->query("SELECT MSRRS_NAMA FROM MST_RUANG_RS WHERE MSRRS_KODE = '".$ruangKredensialPegawai."'");
		$row_ruang =  $query->row_array();
		if(!empty($row_ruang)){
			$lokasi = $row_ruang['MSRRS_NAMA'];
		}
		else{
			$lokasi = '-';	
		}

		$alasanKredensialPegawai = $params['alasanKredensialPegawai'];
		$namaFileKredensial = $params['namaFileKredensial'];
		$noRekomendasiKredensialPegawai = $params['noRekomendasiKredensialPegawai'];
		$alasanLainKredensialPegawai = $params['alasanLainKredensialPegawai'];
		$tglRekomendasiKredensialPegawai = $params['tglRekomendasiKredensialPegawai'];
		$namaFileRekomendasiKredensial = $params['namaFileRekomendasiKredensial'];
		$userId = $this->session->userdata('userid');

		$columns = array();

		if (!empty($tglKredensialPegawai)) {
			$columns[] = "TKREDP_TGL = TO_DATE('$tglKredensialPegawai','DD-MM-YYYY')";
		}
		if (!empty($tglKredensialUlangPegawai)) {
			$columns[] = "TKREDP_TGL_KREDENSIAL_ULANG = TO_DATE('$tglKredensialUlangPegawai','DD-MM-YYYY')";
		}
		if (!empty($tglRekomendasiKredensialPegawai)) {
			$columns[] = "TKREDP_TGL_REKOMENDASI = TO_DATE('$tglRekomendasiKredensialPegawai','DD-MM-YYYY')";
		}

		$addStr = "";
		if($namaFileKredensial != ''){
			$addStr .= ", TKREDP_FILE_KREDENSIAL = '$namaFileKredensial'";
		}
		if($namaFileRekomendasiKredensial != ''){
			$addStr .= ", TKREDP_FILE_REKOMENDASI = '$namaFileRekomendasiKredensial'";
		}

		if (!empty($columns)) {
			$addStr .= ", " . implode(",", $columns);
		}

		$query = $this->db->query("
            UPDATE TRANS_KREDENSIAL_PEGAWAI
            SET 
            MST_PEGAWAI_MPG_KODE = '$kodePegawai'	
            ,MST_RUANG_RS_MSRRS_KODE = '$ruangKredensialPegawai'	
            ,TKREDP_LOKASI = '$lokasi'	
            ,MST_TIM_KRED_MTKRED_KODE = '$timKredensialPegawai'	
            ,TKREDP_NO_REKOMENDASI	= '$noRekomendasiKredensialPegawai'
			,TKREDP_LASTUPDATE = SYSDATE	
			,TKREDP_USERUPDATE	= '$userId'		
			,TKREDP_JENIS_KREDENSIAL = '$jenisKredensialPegawai'	
			,TKREDP_ALASAN_KREDENSIAL = '$alasanKredensialPegawai'	
			,TKREDP_ALASAN_LAIN = '$alasanLainKredensialPegawai'
			$addStr
			WHERE TKREDP_ID = '$idKredensialPegawai'
            ");
		return $query;
	}

	public function getRefJenisPenilaianKinerja()
	{
		$this->db->select('RJPKP_KODE, RJPKP_NAMA, RJPKP_ISAKTIF, RJPKP_LASTUPDATE, RJPKP_USERUPDATE, RJPKP_JENIS_WAKTU');
        $this->db->from('REF_JNS_PENILAIAN_KINERJA_PEG');
        $this->db->where('RJPKP_ISAKTIF', '1');
        $this->db->order_by("RJPKP_NAMA", "asc");
        $data = $this->db->get();
        return $data;
	}

	public function getPenilaianKinerja($mpg_kode)
	{
		$sql = "SELECT TPKP.TPKP_ID \"id\"
			,TPKP.TPKP_RJPKP_KODE \"jenis_penilaian_kinerja_kode\"
			,RJPKP.RJPKP_NAMA \"jenis_penilaian_kinerja_text\"
			,RJPKP.RJPKP_JENIS_WAKTU \"jenis_waktu_penilaian_kinerja\"
			,TO_CHAR(TPKP.TPKP_BULAN_TAHUN_AWAL, 'DD-MM-YYYY') \"tgl_mulai\"
			,TO_CHAR(TPKP.TPKP_BULAN_TAHUN_AKHIR, 'DD-MM-YYYY') \"tgl_selesai\"
			,TPKP.TPKP_NILAI \"nilai\"
			,TPKP.TPKP_PREDIKAT_NILAI  \"predikat_penilaian_kinerja\"
			,CASE 
			WHEN TPKP.TPKP_PREDIKAT_NILAI = '1' THEN 'Sangat Baik'
			WHEN TPKP.TPKP_PREDIKAT_NILAI = '2' THEN 'Baik'
			WHEN TPKP.TPKP_PREDIKAT_NILAI = '3' THEN 'Cukup'
			WHEN TPKP.TPKP_PREDIKAT_NILAI = '4' THEN 'Kurang'
			WHEN TPKP.TPKP_PREDIKAT_NILAI = '5' THEN 'Sangat Kurang'
			END AS \"ppk_text\"
		FROM TRANS_PENILAIAN_KINERJA_PEG TPKP
		LEFT JOIN REF_JNS_PENILAIAN_KINERJA_PEG RJPKP ON RJPKP.RJPKP_KODE = TPKP.TPKP_RJPKP_KODE
		WHERE TPKP.MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
		ORDER BY RJPKP_NAMA, TPKP_BULAN_TAHUN_AWAL";
		$query = $this->db->query($sql);
		$return = $query->result_array();
		return $return;
	}
	public function dbSimpanPenilaianKinerja($post)
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Gagal menyimpan saat memproses query, mohon hubungi administrator.',
			'data' => array()
		);

		$this->db->set('TPKP_RJPKP_KODE', $post['jenis_penilaian_kinerja']);
		$this->db->set('TPKP_BULAN_TAHUN_AWAL', 'TO_DATE(\''.$post['tgl_mulai_penilaian_kinerja'].'\', \'MM/DD/YYYY\')', false);
		$this->db->set('TPKP_BULAN_TAHUN_AKHIR', 'TO_DATE(\''.$post['tgl_selesai_penilaian_kinerja'].'\', \'MM/DD/YYYY\')', false);
		$this->db->set('TPKP_NILAI', $post['nilai_penilaian_kinerja']);
		$this->db->set('TPKP_PREDIKAT_NILAI', $post['predikat_penilaian_kinerja']);
		if($post['file_penilaian_kinerja'] != ''){
			$this->db->set('TPKP_FILE', $post['file_penilaian_kinerja']);
		}
		$this->db->set('MST_PEGAWAI_MPG_KODE', $post['kodePegawai']);
		$this->db->set('TPKP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TPKP_USERUPDATE', $post['user']);

		if($post['idPenilaianKinerja'] == ''){
			$this->db->set('TPKP_ID', 'SC_TRANS_PENILAIAN_KINERJA_PEG.NEXTVAL',false);
			$this->db->set('TPKP_INSERTDATE', 'SYSDATE', FALSE);
			$this->db->set('TPKP_USERINSERT', $post['user']);

			$save = $this->db->insert('TRANS_PENILAIAN_KINERJA_PEG');

		}
		else{
			$this->db->where('TPKP_ID', $post['idPenilaianKinerja']);
			$save = $this->db->update('TRANS_PENILAIAN_KINERJA_PEG');
		}
		if($save){
			$data = $this->getPenilaianKinerja($post['kodePegawai']);
			$response = array(
				'status' => true,
				'msg' => 'Berhasil menyimpan data.',
				'data' => $data
			);
		}
		return $response;
	}
	public function getIntervalWaktuPenilaianKinerja($jenisPenilaian)
	  {
	  	$this->db->select('RJPKP_JENIS_WAKTU');
	  	$this->db->where('RJPKP_KODE', $jenisPenilaian);
	  	$q = $this->db->get('REF_JNS_PENILAIAN_KINERJA_PEG');
	  	$res = $q->row_array();
	  	if(!empty($res['RJPKP_JENIS_WAKTU'])){
	  		return $res['RJPKP_JENIS_WAKTU'];
	  	}
	  	else{
	  		return FALSE;
	  	}
	  }
	public function isDuplikatPenilaianKinerja($idPenilaianKinerja, $tgl_mulai_penilaian_kinerja, $jenis_penilaian_kinerja, $kodePegawai)
  	{
  		$where = '';
  		if($idPenilaianKinerja){
  			$where = " AND TPKP_ID != '".$idPenilaianKinerja."'";
  		}

  		$tgl_mulai_penilaian_kinerja_exp = explode('/', $tgl_mulai_penilaian_kinerja);
  		$tgl_mulai_penilaian_kinerja_where = $tgl_mulai_penilaian_kinerja_exp['0'].'-'.$tgl_mulai_penilaian_kinerja_exp['2'];
  		$sql = "SELECT TPKP_ID FROM TRANS_PENILAIAN_KINERJA_PEG WHERE 
				TPKP_RJPKP_KODE = '".$jenis_penilaian_kinerja."' 
				AND MST_PEGAWAI_MPG_KODE = '".$kodePegawai."'
				AND TO_CHAR(TPKP_BULAN_TAHUN_AWAL, 'MM-YYYY') = '".$tgl_mulai_penilaian_kinerja_where."'".$where;
		$query = $this->db->query($sql);

		//var_dump($sql); die();

		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
  	}

  	public function dbGetDataPenilaianKinerjaById($transId)
  	{
  		$this->db->select('*');
	    $this->db->from('TRANS_PENILAIAN_KINERJA_PEG');
	    $this->db->where('TPKP_ID', $transId);
	    $query = $this->db->get();
	    
	    return $query->row_array();
  	}

	public function deleteDataPenilaianKinerja($kodePegawai, $TPKP_ID)
	{
		$this->db->where(array('TPKP_ID'=>$TPKP_ID,
								'MST_PEGAWAI_MPG_KODE'=>$kodePegawai));
		$doDelete = $this->db->delete('TRANS_PENILAIAN_KINERJA_PEG');
		$errorDb = $this->db->error();
		if ($errorDb['code'] != '') {
		    $msg = 'Error! ['.$errorDb['message'].']';
		    $status = false;
		}  else if (!$this->db->affected_rows()) {
		    $msg = 'Data yang akan dihapus tidak ditemukan, mohon muat ulang halaman.';
		    $status = false;
		} else {
		    $msg = 'Berhasil menghapus.';
		    $status = true;
		}

		$return = array(
			'msg'=>$msg,
			'status'=>$status,
		);

		return $return;
	}
	public function dbSimpanDataPelatihan($params)
	{
		// echo '<pre>'; var_dump($params); echo '</pre>'; die();
  		if($params['idTransPelatihan'] == ''){
  			try {
  				$this->db->trans_begin();

  				$nextValSc = $this->ora_get_sequence('SC_TRANS_PELATIHAN_NONRS_PEG');
				$this->db->set('TPNP_ID', $nextValSc, FALSE);
				$this->db->set('REF_JNS_KEG_PLTHAN_RJKP_KODE', $params['jenisPelatihan']);
				$this->db->set('TPNP_NAMA_PENYELENGGARA', $params['namaPenyelenggaraPelatihan']);
				$this->db->set('TPNP_NAMA_PELATIHAN', $params['namaPelatihan']);
				$this->db->set('TPNP_URAIAN_PELATIHAN', $params['uraianPelatihan']);
				$this->db->set('TPNP_LOKASI', $params['lokasiPelatihan']);
				//$this->db->set('REF_PROPINSI_RPR_KODE', $params['']);
				//$this->db->set('REF_NEGARA_RNE_KODE', $params['']);
				$this->db->set('TPNP_TGL_MULAI',  "TO_DATE('" .$params['tglAwalPelatihan']. "', 'DD-MM-YYYY')", FALSE);
				$this->db->set('TPNP_TGL_SELESAI', "TO_DATE('" .$params['tglAkhirPelatihan']. "', 'DD-MM-YYYY')", FALSE);
				$this->db->set('TPNP_JUMLAH_JAM', $params['jumlahJamPelatihan']);
				$this->db->set('TPNP_FILE_SERTIFIKAT', $params['fileSertifikatPelatihan']);

				if($params['TPNP_ISVERIF_DATA_SDM']){
					$this->db->set('TPNP_ISVERIF_DATA_SDM', $params['TPNP_ISVERIF_DATA_SDM']);
				}
				else{
					$this->db->set('TPNP_ISVERIF_DATA_SDM', '0');
				}

				if($params['TPNP_KET_VERIF']){
					$this->db->set('TPNP_KET_VERIF', $params['TPNP_KET_VERIF']);
				}
				if($params['TPNP_TGL_VERIF_DATA']){
					$this->db->set('TPNP_TGL_VERIF_DATA', $params['TPNP_TGL_VERIF_DATA'], FALSE);
				}
				if($params['TPNP_USER_VERIF_DATE']){
					$this->db->set('TPNP_USER_VERIF_DATE', $params['TPNP_USER_VERIF_DATE']);
				}
				// 
				// 
				// $this->db->set('TPNP_USER_VERIF_DATE', $params['']);
				$this->db->set('TPNP_INSERTDATE', "SYSDATE", FALSE);
				$this->db->set('TPNP_USERINSERT', $params['userId']);
				//$this->db->set('TPNP_LASTUPDATE', $params['']);
				$this->db->set('TPNP_USERUPDATE', $params['userId']);
				$this->db->set('MST_PEGAWAI_MPG_KODE', $params['kodePegawai']);
				$this->db->set('MST_BID_PLTHAN_MBP_KODE', $params['bidangPelatihan']);

				if(isset($params['inputStatusPelatihanPegawai'])){
					$this->db->set('TPNP_IS_PENGEMBANGAN_KOMP', $params['inputStatusPelatihanPegawai']);
				}

				$this->db->insert('TRANS_PELATIHAN_NONRS_PEG');

				if ($this->db->trans_status() === FALSE) {
				    $this->db->trans_rollback();
				    
				    return FALSE;
				} else {
				    $this->db->trans_commit();
				
				    return TRUE;
				}

			} catch (Exception $e) {
				$this->db->trans_rollback();
			    return FALSE;
			}

		}
		else{
			try {
  				$this->db->trans_begin();
				//echo '<pre>'; var_dump($params); die();
				$this->db->set('REF_JNS_KEG_PLTHAN_RJKP_KODE', $params['jenisPelatihan']);
				$this->db->set('TPNP_NAMA_PENYELENGGARA', $params['namaPenyelenggaraPelatihan']);
				$this->db->set('TPNP_NAMA_PELATIHAN', $params['namaPelatihan']);
				$this->db->set('TPNP_URAIAN_PELATIHAN', $params['uraianPelatihan']);
				$this->db->set('TPNP_LOKASI', $params['lokasiPelatihan']);
				//$this->db->set('REF_PROPINSI_RPR_KODE', $params['']);
				//$this->db->set('REF_NEGARA_RNE_KODE', $params['']);
				$this->db->set('TPNP_TGL_MULAI',  "TO_DATE('" .$params['tglAwalPelatihan']. "', 'DD-MM-YYYY')", FALSE);
				$this->db->set('TPNP_TGL_SELESAI', "TO_DATE('" .$params['tglAkhirPelatihan']. "', 'DD-MM-YYYY')", FALSE);
				$this->db->set('TPNP_JUMLAH_JAM', $params['jumlahJamPelatihan']);
				if($params['fileSertifikatPelatihan'] != ''){
					$this->db->set('TPNP_FILE_SERTIFIKAT', $params['fileSertifikatPelatihan']);
				}
				$this->db->set('TPNP_ISVERIF_DATA_SDM', '0');
				// $this->db->set('TPNP_KET_VERIF', $params['']);
				// $this->db->set('TPNP_TGL_VERIF_DATA', $params['']);
				// $this->db->set('TPNP_USER_VERIF_DATE', $params['']);
				//$this->db->set('TPNP_INSERTDATE', "SYSDATE", FALSE);
				//$this->db->set('TPNP_USERINSERT', $params['userId']);
				$this->db->set('TPNP_LASTUPDATE', 'SYSDATE', FALSE);
				$this->db->set('TPNP_USERUPDATE', $params['userId']);
				$this->db->set('MST_PEGAWAI_MPG_KODE', $params['kodePegawai']);
				$this->db->set('MST_BID_PLTHAN_MBP_KODE', $params['bidangPelatihan']);

				$this->db->where('TPNP_ID', $params['idTransPelatihan']);
				$this->db->update('TRANS_PELATIHAN_NONRS_PEG');

				if ($this->db->trans_status() === FALSE) {
				    $this->db->trans_rollback();
				    
				    return FALSE;
				} else {
				    $this->db->trans_commit();
				
				    return TRUE;
				}

			} catch (Exception $e) {
				$this->db->trans_rollback();
			    return FALSE;
			}
		}
	}
	public function dbHapusPelatihan($tipe, $transId, $kodePegawai) {
		$response = array(
		    'status'=> FALSE,
		    'msg' => 'Terjadi Kesalahan Saat Hapus Data.',
		);
		if($tipe == CONS_PELATIHAN_NON_RS){
			$namaFile = '';
			$params = array('transId'=> $transId,
							'tipe'=>$tipe);
			$pelatihanById = $this->getDataPelatihanById($params);
			if (isset($pelatihanById['fileSertifikat'])) {
				$namaFile = $pelatihanById['fileSertifikat'];
			}
			$deleteFile = ftpDeleteFileServer('upload_pelatihan_non_rs_pegawai', $namaFile);
			
			$this->db->trans_begin();

			// delete data from table
		    	$this->db->where('TPNP_ID', $transId);
		    	$update = $this->db->delete('TRANS_PELATIHAN_NONRS_PEG');
			
			// delete file from FTP
			
			if ($this->db->trans_status() === FALSE && $deleteFile['status'] == FALSE) {
			    $this->db->trans_rollback();
			    
			    $response['msg'] = $deleteFile['msg'];
			} else {
			    $this->db->trans_commit();
			
			    if($update){
					$response = array(
					    'status'=> TRUE,
					    'msg' => 'Berhasil menghapus data.',
					);
			    }
			}

		}
		else{
			$response = array(
			    'status'=> FALSE,
			    'msg' => 'Terjadi Kesalahan Saat Hapus Data. Anda tidak dapat menghapus baris pelatihan ini.',
			);
		}
	
    	return $response;
    }
	public function loadDataPelatihan($params)
	{
		$addWhereTST = "";
	    $criteriaTST = array();
	    $kodePegawai = !empty($params['kodePegawai'])? $params['kodePegawai']: '';
	    
	    $criteriaTST[] = "DTST.MST_PEG_MPG_KODE = '$kodePegawai'";
		$criteriaTST[] = "TST.TST_IS_PELATIHAN = '1'";
	    if(!empty($criteriaTST)) {
		$addWhereTST .= "WHERE " . implode(" AND ", $criteriaTST);
	    }
	    
	    $addWhereTUPU = "";
	    $criteriaTUPU = array();
	    $criteriaTUPU[] = "TPPU.MST_PEGAWAI_MPG_KODE = '$kodePegawai'";
	    if(!empty($criteriaTUPU)) {
			$addWhereTUPU .= "WHERE " . implode(" AND ", $criteriaTUPU);
	    }
	    
	    $addWhereTPNP = "";
	    $criteriaTPNP = array();
	    $criteriaTPNP[] = "TPNP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'";
	    if(!empty($criteriaTPNP)) {
		$addWhereTPNP .= "WHERE " . implode(" AND ", $criteriaTPNP);
	    }

	    

	    //var_dump($sql); die();
	    
	    
	    $query = $this->db->query("
		SELECT
		    TST_ID \"id\"
		    ,DTST.DTTP_ID \"idDet\"
		    ,TO_CHAR(TST_TGL_AWAL_UND, 'DD-MM-YYYY') \"tglAwalPelatihan\"
		    ,TO_CHAR(TST_TGL_AWAL_UND, 'YYYYMMDD') \"tglAwalPelatihanSort\"
		    ,TO_CHAR(TST_TGL_AKHIR_UND, 'DD-MM-YYYY') \"tglAkhirPelatihan\"
		    ,TO_CHAR(TST_TGL_AKHIR_UND, 'YYYYMMDD') \"tglAkhirPelatihanSort\"
		    ,'LAIN-LAIN' \"jenisPelatihan\"--JENIS PELATIHAN: LAIN-LAIN 
		    ,'LAIN-LAIN' \"textJenisPelatihan\"
		    ,TST_PERIHAL \"namaPelatihan\"
		    ,TST_LOKASI \"lokasiPelatihan\"
		    ,'SDM' \"sumberData\"
		    ,'0' \"allowEdit\"
		    ,'surtug' \"constType\"
		    ,TST.TST_PERIHAL \"uraianPelatihan\"
		    ,TST.TST_JML_JAM \"jumlahJamPelatihan\"
		    ,'' \"namaPenyelenggaraPelatihan\"
			,'0' \"verif\"
			,'0' \"verifStatus\"
			,'' \"ketVerifPelatihan\"
			,'' \"statusKompetensiPelatihan\"
			,MST_BID_PLTHAN_MBP_KODE \"bidangPelatihan\"
			,MBP.MBP_NAMA \"textBidangPelatihan\"
		FROM TRANS_SURAT_TUGAS TST
		JOIN DET_TRANS_SURAT_TUGAS_PEG DTST ON DTST.TRANS_SURAT_TUGAS_TST_ID = TST.TST_ID
		LEFT JOIN MST_BIDANG_PELATIHAN MBP ON MBP.MBP_KODE = TST.MST_BID_PLTHAN_MBP_KODE
		$addWhereTST

		UNION

		SELECT 
		    TPPU.TPPU_ID \"id\"
		    ,DTDP.DTDP_ID \"idDet\"
		    ,TO_CHAR(TUPU_TGL_MULAI, 'DD-MM-YYYY') \"tglAwalPelatihan\"
		    ,TO_CHAR(TUPU_TGL_MULAI, 'YYYYMMDD') \"tglAwalPelatihanSort\"
		    ,TO_CHAR(TUPU_TGL_SELESAI, 'DD-MM-YYYY') \"tglAkhirPelatihan\"
		    ,TO_CHAR(TUPU_TGL_SELESAI, 'YYYYMMDD') \"tglAkhirPelatihanSort\"
		    ,RJKP.RJKP_KODE \"jenisPelatihan\"
		    ,RJKP.RJKP_NAMA \"textJenisPelatihan\"
		    ,TUPU_NAMA_PELATIHAN \"namaPelatihan\"
		    ,TUPU_LOKASI \"lokasiPelatihan\"
		    ,'DIKLIT' \"sumberData\"
		    ,'0' \"allowEdit\"
		    ,'pelatihan' \"constType\"
		   	,TUPU.TUPU_URAIAN_PELATIHAN \"uraianPelatihan\"
		    ,TUPU.TUPU_JUMLAH_JAM \"jumlahJamPelatihan\"
		    ,TUPU.TUPU_NAMA_PENYELENGGARA \"namaPenyelenggaraPelatihan\"
			,'0' \"verif\"
			,'0' \"verifStatus\"
			,'' \"ketVerifPelatihan\"
			,'' \"statusKompetensiPelatihan\"
			,'' \"bidangPelatihan\"
			,'' \"textBidangPelatihan\"
		FROM TRANS_USULAN_PELATIHAN_UNIT TUPU
		JOIN TRANS_PESERTA_PELATIHAN_UNIT TPPU ON TPPU.TR_USUL_LTH_UNIT_TUPU_ID = TUPU.TUPU_ID AND TPPU_IS_BATAL = '0'
		LEFT JOIN DET_TRANS_DOKUMEN_PELATIHAN DTDP ON DTDP.TR_USUL_LTH_UNIT_TUPU_ID = TUPU.TUPU_ID
		LEFT JOIN REF_JENIS_KEG_PELATIHAN RJKP ON RJKP.RJKP_KODE = TUPU.REF_JNS_KEG_PLTHAN_RJKP_KODE
		$addWhereTUPU

		UNION

		SELECT TPNP.TPNP_ID \"id\"
		    ,NULL \"idDet\"
		    ,TO_CHAR(TPNP.TPNP_TGL_MULAI, 'DD-MM-YYYY') \"tglAwalPelatihan\"
		    ,TO_CHAR(TPNP.TPNP_TGL_MULAI, 'YYYYMMDD') \"tglAwalPelatihanSort\"
		    ,TO_CHAR(TPNP.TPNP_TGL_SELESAI, 'DD-MM-YYYY') \"tglAkhirPelatihan\"
		    ,TO_CHAR(TPNP.TPNP_TGL_SELESAI, 'YYYYMMDD') \"tglAkhirPelatihanSort\"
		    ,TPNP.REF_JNS_KEG_PLTHAN_RJKP_KODE \"jenisPelatihan\"
		    ,RJKP.RJKP_NAMA \"textJenisPelatihan\"
		    ,TPNP.TPNP_NAMA_PELATIHAN \"namaPelatihan\"
		    ,TPNP.TPNP_LOKASI \"lokasiPelatihan\"
		    ,'PEGAWAI' \"sumberData\"
		    ,'1' \"allowEdit\"
		    ,'eksternal' \"constType\"
		    ,TPNP.TPNP_URAIAN_PELATIHAN \"uraianPelatihan\"
		    ,TPNP.TPNP_JUMLAH_JAM \"jumlahJamPelatihan\"
			,TPNP.TPNP_NAMA_PENYELENGGARA \"namaPenyelenggaraPelatihan\"
			,TPNP.TPNP_ISVERIF_DATA_SDM \"verif\"
			,TPNP.TPNP_ISVERIF_DATA_SDM \"verifStatus\"
			,TPNP.TPNP_KET_VERIF \"ketVerifPelatihan\"
			,TPNP.TPNP_IS_PENGEMBANGAN_KOMP \"statusKompetensiPelatihan\"
			,MST_BID_PLTHAN_MBP_KODE \"bidangPelatihan\"
			,MBP.MBP_NAMA \"textBidangPelatihan\"
		FROM TRANS_PELATIHAN_NONRS_PEG TPNP
		LEFT JOIN REF_JENIS_KEG_PELATIHAN RJKP ON RJKP.RJKP_KODE = TPNP.REF_JNS_KEG_PLTHAN_RJKP_KODE
		LEFT JOIN MST_BIDANG_PELATIHAN MBP ON MBP.MBP_KODE = TPNP.MST_BID_PLTHAN_MBP_KODE
		$addWhereTPNP

		ORDER BY \"tglAkhirPelatihanSort\" DESC
	    ");

	    $response = array();

	    if($query->num_rows() > 0) {
			$response['status'] = TRUE;
			$response['data'] =$query->result_array();
			$response['msg'] = "";
	    } else {
			$response['status'] = TRUE;
			$response['data'] = array();
			$response['msg'] = "Tidak ditemukan data untuk ditampilkan.";
	    }
	    
	    return $response;
	}

	public function getDataPelatihanById($params = array()) {
		$transId = $params['transId'];
		$transIdDet = !empty($params['transIdDet']) && $params['transIdDet'] !== 'null' ? $params['transIdDet'] : '';
		$tipe = trim($params['tipe']); // accept: 1.surtug, 2.pelatihan, 3.eksternal (refer to fn dbGetDataStrPegawaiById column constType)
// echo '<pre>';var_dump($tipe);echo '<pre>';die();
		if ($tipe == CONS_PELATIHAN_SURTUG) {
			$this->db->select('DTTP_FILE_HASIL_PELATIHAN "fileHasil"');
			$this->db->select('DTTP_FILE_SERTIFIKAT "fileSertifikat"');
			$this->db->select('DTST.MST_PEG_MPG_KODE "kodePegawai"');
			$this->db->from('TRANS_SURAT_TUGAS TST');
			$this->db->join('DET_TRANS_SURAT_TUGAS_PEG DTST', 'DTST.TRANS_SURAT_TUGAS_TST_ID = TST.TST_ID');
			$this->db->where('TST_ID', $transId);
			$this->db->where('DTTP_ID', $transIdDet);
		}
		else if($tipe == CONS_PELATIHAN_DIKLIT) {
			$this->db->select('TPPU_FILE_HASIL_PELATIHAN "fileHasil"');
			$this->db->select('TPPU_FILE_SERTIFIKAT "fileSertifikat"');
			$this->db->select('MST_PEGAWAI_MPG_KODE "kodePegawai"');
			$this->db->from('TRANS_PESERTA_PELATIHAN_UNIT TPPU');
			$this->db->where('TPPU_ID', $transId);
		} 
		else if ($tipe == CONS_PELATIHAN_NON_RS) {
			$this->db->select('TPNP_FILE_HASIL_PELATIHAN "fileHasil"');
			$this->db->select('TPNP_FILE_SERTIFIKAT "fileSertifikat"');
			$this->db->select('MST_PEGAWAI_MPG_KODE "kodePegawai"');
			$this->db->from('TRANS_PELATIHAN_NONRS_PEG');
			$this->db->where('TPNP_ID', $transId);
		} else {
			return NULL;
		}

		$query = $this->db->get();
		$result = $query->row_array();
		return $result;
	}

	function updateFileHasilPelatihan($params){
		$transId = $params['transId'];
		$transIdDet = $params['transIdDet'];
		$tipe = $params['tipe'];
		$file_name = $params['file_name'];

		if ($tipe == CONS_PELATIHAN_SURTUG) {
			$this->db->set('DTTP_FILE_HASIL_PELATIHAN', $file_name);
			$this->db->where('DTTP_ID',$transIdDet);
			$this->db->update('DET_TRANS_SURAT_TUGAS_PEG');
		}
		else if($tipe == CONS_PELATIHAN_DIKLIT) {
			$this->db->set('TPPU_FILE_HASIL_PELATIHAN', $file_name);
			$this->db->where('TPPU_ID', $transId);
			$this->db->update('TRANS_PESERTA_PELATIHAN_UNIT');
		} 
		else if ($tipe == CONS_PELATIHAN_NON_RS) {
			$this->db->set('TPNP_FILE_HASIL_PELATIHAN', $file_name);
			$this->db->where('TPNP_ID', $transId);
			$this->db->update('TRANS_PELATIHAN_NONRS_PEG');
		} 
		return TRUE;
	}

	public function dbVerifDataPelatihanPegawai($post)
	{
		$response = array('status'=>FALSE,
							'msg'=>'Terjadi kesalahan saat simpan verifikasi.');

		$transId = $post['transId'];
		$transIdDet = $post['transIdDet'];
		$tipe = $post['tipe'];
		$verif = $post['verif'];
		$ketVerifPelatihan = $post['ketVerifPelatihan'];
		$kodePegawai = $post['kodePegawai'];
		$userId = $post['userId'];
		$inputStatusPelatihanPegawai = $post['inputStatusPelatihanPegawai'];

		if($verif == '0'){
			$newerVerif = '1';
			$sql = "UPDATE TRANS_PELATIHAN_NONRS_PEG
				SET TPNP_ISVERIF_DATA_SDM = '".$newerVerif."'
					, TPNP_KET_VERIF = '".$ketVerifPelatihan."'
					, TPNP_TGL_VERIF_DATA = SYSDATE
					, TPNP_USER_VERIF_DATE = '".$userId."'
					, TPNP_IS_PENGEMBANGAN_KOMP = '".$inputStatusPelatihanPegawai."'
				WHERE TPNP_ID = '".$transId."'";
				$this->db->query($sql);
		}
		elseif($verif == '1'){
			$newerVerif = '0';
			$sql = "UPDATE TRANS_PELATIHAN_NONRS_PEG
				SET TPNP_ISVERIF_DATA_SDM = '".$newerVerif."'
					, TPNP_KET_VERIF = ''
					, TPNP_TGL_VERIF_DATA = ''
					, TPNP_USER_VERIF_DATE = ''
					, TPNP_IS_PENGEMBANGAN_KOMP = ''
				WHERE TPNP_ID = '".$transId."'";
				$this->db->query($sql);
		}
		else{
			$response = array('status'=>FALSE,
							'msg'=>'Terjadi kesalahan saat simpan. Data status verif tidak diketahui. Mohon muat ulang halaman dan coba kembali.');
		}

		if ($this->db->affected_rows() > 0) {
			if($verif == '0'){
				$response = array('status'=>TRUE,
							'msg'=>'Berhasil verifikasi.');
			}
			else{
				$response = array('status'=>TRUE,
							'msg'=>'Berhasil Unverif.');
			}
			
		}
		return $response;
	}

	function dbSaveFotoProfil($params = array()) {
		$response = array(
			'status' => FALSE
		);

		$id = $params['kodePegawai'];
		$fileFoto = $params['fileFoto'];

		try {

			$sql = "UPDATE MST_PEGAWAI SET MPG_FOTO = EMPTY_BLOB() WHERE MPG_KODE = '$id' RETURNING mpg_foto INTO :mpg_foto";
			$result = oci_parse($this->db->conn_id, $sql);

			$blob = oci_new_descriptor($this->db->conn_id, OCI_D_LOB);
			oci_bind_by_name($result, ":mpg_foto", $blob, -1, OCI_B_BLOB);
			oci_execute($result, OCI_DEFAULT);
			$blob->save($fileFoto);
			oci_commit($this->db->conn_id);

			oci_free_statement($result);
			$blob->free();

			$error = oci_error($result);
			if(!$error) {
				$this->db->trans_begin();
				// SELECT  FROM DUAL;
				$this->db->select('SC_HIST_MST_PEGAWAI.NEXTVAL as MPG_KODE');
				$this->db->from('DUAL');
				$row = $this->db->get()->row();
				$hmpgId = $row->MPG_KODE;

				$this->db->query("
				INSERT INTO HIST_MST_PEGAWAI (
					HMPG_ID ,
					HMPG_TIPE_PEGAWAI ,
					HMPG_GELAR_DEPAN ,
					HMPG_GELAR_BELAKANG ,
					HMPG_NAMA ,
					HMPG_NICK ,
					HMPG_NIP ,
					HMPG_NOKTP ,
					HMPG_NOASKES ,
					HMPG_ALAMAT ,
					HMPG_KODEPOS ,
					HMPG_JK ,
					HMPG_TINGGI ,
					HMPG_BERAT ,
					HMPG_NO_TELP ,
					HMPG_HP ,
					HMPG_HP2 ,
					HMPG_EMAIL ,
					HMPG_ISAKTIF ,
					HMPG_LASTUPDATE ,
					HMPG_USERUPDATE ,
					REF_KELURAHAN_RKL_KODE ,
					REF_AGAMA_RAG_KODE ,
					REF_MARITAL_RMA_KODE ,
					REF_GOLDAR_RGD_KODE ,
					MST_SMF_MSMF_KODE ,
					HMPG_IS_VERIF ,
					REF_JENIS_PEGAWAI_RJPG_KODE ,
					HMPG_TMP_LAHIR ,
					HMPG_TGL_LAHIR ,
					MPS_IS_WNA ,
					REF_NEGARA_RNE_KODE ,
					HMPG_RT ,
					HMPG_RW ,
					REF_PROPINSI_RPR_KODE ,
					REF_KOTAKAB_RKO_KODE ,
					REF_KECAMATAN_RKC_KODE ,
					HMPG_HOBI ,
					REF_BENTUK_RBT_RBR_KODE ,
					REF_BENTUK_MUKA_RBM_KODE ,
					REF_WARNA_KULIT_RWK_KODE ,
					HMPG_CIRI_KHUSUS ,
					HMPG_CACAT_TUBUH ,
					HMPG_KETERANGAN ,
					REF_STATUS_PEG_RSPG_KODE ,
					HMPG_INISIAL ,
					HMPG_NO_NPWP ,
					HMPG_IS_MENINGGAL ,
					MST_PEGAWAI_MPG_KODE,
					MPG_NAMA_KARTU,
					HMPG_EMAIL_INSTANSI,
					HMPG_NAMA_IBU
					)
					SELECT
						'$hmpgId',
						MPG_TIPE_PEGAWAI,
						MPG_GELAR_DEPAN,
						MPG_GELAR_BELAKANG,
						MPG_NAMA,
						MPG_NICK,
						MPG_NIP,
						MPG_NOKTP,
						MPG_NOASKES,
						MPG_ALAMAT,
						MPG_KODEPOS,
						MPG_JK,
						MPG_TINGGI,
						MPG_BERAT,
						MPG_NO_TELP,
						MPG_HP,
						MPG_HP2,
						MPG_EMAIL,
						MPG_ISAKTIF,
						MPG_LASTUPDATE,
						MPG_USERUPDATE,
						REF_KELURAHAN_RKL_KODE,
						REF_AGAMA_RAG_KODE,
						REF_MARITAL_RMA_KODE,
						REF_GOLDAR_RGD_KODE,
						MST_SMF_MSMF_KODE,
						MPG_IS_VERIF,
						REF_JENIS_PEGAWAI_RJPG_KODE,
						MPG_TMP_LAHIR,
						MPG_TGL_LAHIR,
						MPS_IS_WNA,
						REF_NEGARA_RNE_KODE,
						MPG_RT,
						MPG_RW,
						REF_PROPINSI_RPR_KODE,
						REF_KOTAKAB_RKO_KODE,
						REF_KECAMATAN_RKC_KODE,
						MPG_HOBI,
						REF_BENTUK_RBT_RBR_KODE,
						REF_BENTUK_MUKA_RBM_KODE,
						REF_WARNA_KULIT_RWK_KODE,
						MPG_CIRI_KHUSUS,
						MPG_CACAT_TUBUH,
						MPG_KETERANGAN,
						REF_STATUS_PEG_RSPG_KODE,
						MPG_INISIAL,
						MPG_NO_NPWP,
						MPG_IS_MENINGGAL,
						MPG_KODE,
						MPG_NAMA_KARTU,
						MPG_EMAIL_INSTANSI,
						MPG_NAMA_IBU
					FROM MST_PEGAWAI
					WHERE MPG_KODE = '$id'
				");

							// SELECT  FROM DUAL;
				$this->db->select('SC_TRANS_HIST_PEGAWAI.NEXTVAL as KODE');
				$this->db->from('DUAL');
				$row = $this->db->get()->row();
				$thmpegId = $row->KODE;
				// END OF SEQUENCES
				// INSERT TRANS_HIST_PEGAWAI
				$sql = "
				INSERT INTO TRANS_HIST_PEGAWAI(
				    THMPEG_ID,
				    HIST_MST_PEG_HMPG_ID,
				    THMPEG_TGL,
				    REF_ALASAN_RALS_KODE,
				    THMPEG_KET_UBAH,
				    THMPEG_LASTUPDATE,
				    THMPEG_USERUPDATE
				) VALUES (
				    " . $thmpegId . ",
				    " . $hmpgId . ",
				    SYSDATE,
				    '17',
				    'Ubah foto dari profil pegawai',
				    SYSDATE,
				    " . $this->session->userdata('userid') . "
				)";
				$this->db->query($sql);

				// SELECT FROM DUAL;
				$this->db->select('SC_TRANS_HIST_UBAH_PEGAWAI.NEXTVAL as KODE');
				$this->db->from('DUAL');
				$row = $this->db->get()->row();
				$thppegId = $row->KODE;

				$sql = "INSERT INTO TRANS_HIST_UBAH_PEGAWAI(
						THPPEG_ID,
						TRNS_HIST_PEG_THMPEG_ID,
						THPPEG_FIELD,
						THPPEG_OLD_VALUE,
						THPPEG_NEW_VALUE,
						THPPEG_LASTUPDATE,
						THPPEG_USERUPDATE
					) VALUES (
						" . $thppegId . ",
						" . $thmpegId . ",
						'Foto Pegawai',
						'-',
						'-',
						SYSDATE,
						" . $this->session->userdata('userid') . "
					    )";
				$this->db->query($sql);

				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				}else{
					$this->db->trans_commit();
				}

				$response['status'] = TRUE;
				$response['msg'] = "Foto profil berhasil disimpan.";
			} else {
				$response['msg'] = "Terjadi kesalahan saat menyimpan foto.";
				
			}
		} catch(Exception $e) {
			$response['msg'] = "Throw exception: " . $e->getMessage();
		}

		return $response;
	}

	function dbSaveFotoProfil2($params = array()) {
		$response = array(
			'status' => FALSE
		);

		$id = $params['kodePegawai'];
		$fileFoto = $params['fileFoto'];

		try {

			$sql = "UPDATE MST_PEGAWAI SET MPG_FOTO_2 = EMPTY_BLOB() WHERE MPG_KODE = '$id' RETURNING mpg_foto_2 INTO :mpg_foto";
			$result = oci_parse($this->db->conn_id, $sql);

			$blob = oci_new_descriptor($this->db->conn_id, OCI_D_LOB);
			oci_bind_by_name($result, ":mpg_foto", $blob, -1, OCI_B_BLOB);
			oci_execute($result, OCI_DEFAULT);
			$blob->save($fileFoto);
			oci_commit($this->db->conn_id);

			oci_free_statement($result);
			$blob->free();

			$error = oci_error($result);
			if(!$error) {
				$this->db->trans_begin();
				// SELECT  FROM DUAL;
				$this->db->select('SC_HIST_MST_PEGAWAI.NEXTVAL as MPG_KODE');
				$this->db->from('DUAL');
				$row = $this->db->get()->row();
				$hmpgId = $row->MPG_KODE;

				$this->db->query("
				INSERT INTO HIST_MST_PEGAWAI (
					HMPG_ID ,
					HMPG_TIPE_PEGAWAI ,
					HMPG_GELAR_DEPAN ,
					HMPG_GELAR_BELAKANG ,
					HMPG_NAMA ,
					HMPG_NICK ,
					HMPG_NIP ,
					HMPG_NOKTP ,
					HMPG_NOASKES ,
					HMPG_ALAMAT ,
					HMPG_KODEPOS ,
					HMPG_JK ,
					HMPG_TINGGI ,
					HMPG_BERAT ,
					HMPG_NO_TELP ,
					HMPG_HP ,
					HMPG_HP2 ,
					HMPG_EMAIL ,
					HMPG_ISAKTIF ,
					HMPG_LASTUPDATE ,
					HMPG_USERUPDATE ,
					REF_KELURAHAN_RKL_KODE ,
					REF_AGAMA_RAG_KODE ,
					REF_MARITAL_RMA_KODE ,
					REF_GOLDAR_RGD_KODE ,
					MST_SMF_MSMF_KODE ,
					HMPG_IS_VERIF ,
					REF_JENIS_PEGAWAI_RJPG_KODE ,
					HMPG_TMP_LAHIR ,
					HMPG_TGL_LAHIR ,
					MPS_IS_WNA ,
					REF_NEGARA_RNE_KODE ,
					HMPG_RT ,
					HMPG_RW ,
					REF_PROPINSI_RPR_KODE ,
					REF_KOTAKAB_RKO_KODE ,
					REF_KECAMATAN_RKC_KODE ,
					HMPG_HOBI ,
					REF_BENTUK_RBT_RBR_KODE ,
					REF_BENTUK_MUKA_RBM_KODE ,
					REF_WARNA_KULIT_RWK_KODE ,
					HMPG_CIRI_KHUSUS ,
					HMPG_CACAT_TUBUH ,
					HMPG_KETERANGAN ,
					REF_STATUS_PEG_RSPG_KODE ,
					HMPG_INISIAL ,
					HMPG_NO_NPWP ,
					HMPG_IS_MENINGGAL ,
					MST_PEGAWAI_MPG_KODE,
					MPG_NAMA_KARTU,
					HMPG_EMAIL_INSTANSI,
					HMPG_NAMA_IBU
					)
					SELECT
						'$hmpgId',
						MPG_TIPE_PEGAWAI,
						MPG_GELAR_DEPAN,
						MPG_GELAR_BELAKANG,
						MPG_NAMA,
						MPG_NICK,
						MPG_NIP,
						MPG_NOKTP,
						MPG_NOASKES,
						MPG_ALAMAT,
						MPG_KODEPOS,
						MPG_JK,
						MPG_TINGGI,
						MPG_BERAT,
						MPG_NO_TELP,
						MPG_HP,
						MPG_HP2,
						MPG_EMAIL,
						MPG_ISAKTIF,
						MPG_LASTUPDATE,
						MPG_USERUPDATE,
						REF_KELURAHAN_RKL_KODE,
						REF_AGAMA_RAG_KODE,
						REF_MARITAL_RMA_KODE,
						REF_GOLDAR_RGD_KODE,
						MST_SMF_MSMF_KODE,
						MPG_IS_VERIF,
						REF_JENIS_PEGAWAI_RJPG_KODE,
						MPG_TMP_LAHIR,
						MPG_TGL_LAHIR,
						MPS_IS_WNA,
						REF_NEGARA_RNE_KODE,
						MPG_RT,
						MPG_RW,
						REF_PROPINSI_RPR_KODE,
						REF_KOTAKAB_RKO_KODE,
						REF_KECAMATAN_RKC_KODE,
						MPG_HOBI,
						REF_BENTUK_RBT_RBR_KODE,
						REF_BENTUK_MUKA_RBM_KODE,
						REF_WARNA_KULIT_RWK_KODE,
						MPG_CIRI_KHUSUS,
						MPG_CACAT_TUBUH,
						MPG_KETERANGAN,
						REF_STATUS_PEG_RSPG_KODE,
						MPG_INISIAL,
						MPG_NO_NPWP,
						MPG_IS_MENINGGAL,
						MPG_KODE,
						MPG_NAMA_KARTU,
						MPG_EMAIL_INSTANSI,
						MPG_NAMA_IBU
					FROM MST_PEGAWAI
					WHERE MPG_KODE = '$id'
				");

							// SELECT  FROM DUAL;
				$this->db->select('SC_TRANS_HIST_PEGAWAI.NEXTVAL as KODE');
				$this->db->from('DUAL');
				$row = $this->db->get()->row();
				$thmpegId = $row->KODE;
				// END OF SEQUENCES
				// INSERT TRANS_HIST_PEGAWAI
				$sql = "
				INSERT INTO TRANS_HIST_PEGAWAI(
				    THMPEG_ID,
				    HIST_MST_PEG_HMPG_ID,
				    THMPEG_TGL,
				    REF_ALASAN_RALS_KODE,
				    THMPEG_KET_UBAH,
				    THMPEG_LASTUPDATE,
				    THMPEG_USERUPDATE
				) VALUES (
				    " . $thmpegId . ",
				    " . $hmpgId . ",
				    SYSDATE,
				    '17',
				    'Ubah foto 2 dari profil pegawai',
				    SYSDATE,
				    " . $this->session->userdata('userid') . "
				)";
				$this->db->query($sql);

				// SELECT FROM DUAL;
				$this->db->select('SC_TRANS_HIST_UBAH_PEGAWAI.NEXTVAL as KODE');
				$this->db->from('DUAL');
				$row = $this->db->get()->row();
				$thppegId = $row->KODE;

				$sql = "INSERT INTO TRANS_HIST_UBAH_PEGAWAI(
						THPPEG_ID,
						TRNS_HIST_PEG_THMPEG_ID,
						THPPEG_FIELD,
						THPPEG_OLD_VALUE,
						THPPEG_NEW_VALUE,
						THPPEG_LASTUPDATE,
						THPPEG_USERUPDATE
					) VALUES (
						" . $thppegId . ",
						" . $thmpegId . ",
						'Foto Pegawai 2',
						'-',
						'-',
						SYSDATE,
						" . $this->session->userdata('userid') . "
					    )";
				$this->db->query($sql);

				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				}else{
					$this->db->trans_commit();
				}

				$response['status'] = TRUE;
				$response['msg'] = "Foto profil berhasil disimpan.";
			} else {
				$response['msg'] = "Terjadi kesalahan saat menyimpan foto.";
				
			}
		} catch(Exception $e) {
			$response['msg'] = "Throw exception: " . $e->getMessage();
		}

		return $response;
	}

	//model perubahan status pegawai
	// start
	public function getPerubahanStatusPegawai($params) {
		if(!empty($params['kodePegawai'])) {
			$kodePegawai = $params['kodePegawai'];
			$criteria[] = "TSP.MST_PEG_MPG_KODE = '$kodePegawai'";
		}
		
		$addWhere = '';
		if(!empty($criteria)) {
			$addWhere = " WHERE " . implode(" AND ", $criteria);
			//$addWhere = implode(" AND ", $criteria);
		}
		$query = $this->db->query("SELECT TSP.TSPEG_ID \"idStatusPegawai\", TSP.REF_STATUS_PEG_RSPG_KODE \"kodeStatusPegawai\", RSP.RJPG_NAMA \"namaStatusPegawai\"
					,TSP.TSPEG_NO_SK \"noSKStatusPegawai\", TO_CHAR(TSP.TSPEG_TGL_SK, 'DD-MM-YYYY') \"tglSKPerubahanStatusPegawai\"
					,TO_CHAR(TSP.TSPEG_TGL_MULAI_SK, 'DD-MM-YYYY') \"tglSKMulaiPerubahanStatus\"
					,TSP.TSPEG_ISAKTIF \"isAktifStatusPegawai\" ,TSP.TSPEG_ISAKTIF \"gantiStatus\"
					,TGP.TGP_ID \"idGolongan\"
					,RGP.RGPG_NAMA \"textGolongan\"
					,TSP.TSPEG_NIP \"NIPStatusPegawai\"
					,MP.MPG_HANDKEY \"handkeyStatusPegawai\"
					,TSP.TSPEG_IS_MONOLOYALITAS \"monoloyalitasStatusPegawai\"
					,TSP.TSPEG_JENIS_DOKTER \"jenisDokterStatusPegawai\"
					FROM TRANS_STATUS_PEGAWAI TSP
					LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = TSP.REF_STATUS_PEG_RSPG_KODE
					LEFT JOIN TRANS_GOLONGAN_PEGAWAI TGP ON TGP.MST_PEGAWAI_MPG_KODE = TSP.MST_PEG_MPG_KODE AND TGP_ISAKTIF = '1'
					LEFT JOIN REF_GOLONGAN_PEGAWAI RGP ON RGP.RGPG_KODE = TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE
					LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TSP.MST_PEG_MPG_KODE
					$addWhere
					order by  TSP.TSPEG_TGL_SK DESC
				");
		return $query;
	}

	public function getFileMonoloyalitasPerubahanStatusPegawaiById($idStatusPegawai)
	{
		$this->db->select('TSPEG_FILE');
		$query = $this->db->get_where('TRANS_STATUS_PEGAWAI', array('TSPEG_ID'=>$idStatusPegawai));
		$result = $query->result_array();
		return $query->row_array();
	}

	public function getStatusGolonganNipHandkey($kodePegawai)
	{
		$this->db->select("TSP.REF_STATUS_PEG_RSPG_KODE \"kodeStatusPegawai\", RSP.RJPG_NAMA \"namaStatusPegawai\",TGP.TGP_ID \"idGolongan\"
					,RGP.RGPG_NAMA \"textGolongan\", MP.MPG_NIP \"NIPStatusPegawai\", MP.MPG_HANDKEY \"handkeyStatusPegawai\"");
		$this->db->join('REF_STATUS_PEGAWAI RSP', 'RSP.RJPG_KODE = TSP.REF_STATUS_PEG_RSPG_KODE', 'LEFT');
		$this->db->join('TRANS_GOLONGAN_PEGAWAI TGP', "TGP.MST_PEGAWAI_MPG_KODE = TSP.MST_PEG_MPG_KODE AND TGP_ISAKTIF = '1'", 'LEFT');
		$this->db->join('REF_GOLONGAN_PEGAWAI RGP', "RGP.RGPG_KODE = TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE", 'LEFT');
		$this->db->join('MST_PEGAWAI MP', "MP.MPG_KODE = TSP.MST_PEG_MPG_KODE", 'LEFT');
		$this->db->where('TSP.MST_PEG_MPG_KODE', $kodePegawai);
		$this->db->where('TSP.TSPEG_ISAKTIF', '1');
		$query = $this->db->get('TRANS_STATUS_PEGAWAI TSP');
		return $query->row_array();
	}

	public function savePerubahanStatusPegawai($data){
		$nextValSc = $this->ora_get_sequence('SC_TRANS_STATUS_PEGAWAI');

		$TSPEG_TGL_SK=$data['TSPEG_TGL_SK'];
		$TSPEG_TGL_MULAI_SK=$data['TSPEG_TGL_MULAI_SK'];
	
		$this->db->trans_start();

		$this->db->set('TSPEG_ID', $nextValSc);
		$this->db->set('MST_PEG_MPG_KODE', $data['MST_PEG_MPG_KODE']);
		$this->db->set('REF_STATUS_PEG_RSPG_KODE', $data['REF_STATUS_PEG_RSPG_KODE']);
		$this->db->set('TSPEG_NO_SK', $data['TSPEG_NO_SK']);
		$this->db->set('TSPEG_ISAKTIF', $data['TSPEG_ISAKTIF']);
		$this->db->set('TSPEG_USERUPDATE', $data['TSPEG_USERUPDATE']);
		$this->db->set('TSPEG_TGL_SK', "TO_DATE('$TSPEG_TGL_SK','DD-MM-YYYY')", FALSE);
		$this->db->set('TSPEG_TGL_MULAI_SK', "TO_DATE('$TSPEG_TGL_MULAI_SK','DD-MM-YYYY')", FALSE);
		$this->db->set('TSPEG_NIP', $data['TSPEG_NIP']);
		$this->db->set('TSPEG_IS_MONOLOYALITAS', $data['TSPEG_IS_MONOLOYALITAS']);
		$this->db->set('TSPEG_JENIS_DOKTER', $data['TSPEG_JENIS_DOKTER']);


		if(!$data['TSPEG_ID']){
			$this->db->set('TSPEG_FILE', $data['TSPEG_FILE']);
			$this->db->insert('TRANS_STATUS_PEGAWAI');
		}
		else{
			if($data['TSPEG_FILE'] != ''){
				$this->db->set('TSPEG_FILE', $data['TSPEG_FILE']);
			}
			$this->db->where('TSPEG_ID', $data['TSPEG_ID']);
			$this->db->update('TRANS_STATUS_PEGAWAI'); 
		}

		$sql = "SELECT TO_CHAR(SUB_TGL_MULAI, 'YYYY-MM-DD') AS \"TGL_MULAI\"
						FROM 
						(
						SELECT
						MAX(TSPEG_TGL_MULAI_SK) AS \"SUB_TGL_MULAI\"
						FROM TRANS_STATUS_PEGAWAI WHERE MST_PEG_MPG_KODE = '".$data['MST_PEG_MPG_KODE']."'
						)";

		$data_result = $this->db->query($sql)->row();
		$kodePegawai = $data['MST_PEG_MPG_KODE'];

		$isPerluUbahMPGdanSimpanHistory = FALSE;
		$this->db->select('MPG_NIP, REF_STATUS_PEG_RSPG_KODE');
		$this->db->where('MPG_KODE', $kodePegawai);
		$this->db->from('MST_PEGAWAI');
		$arrOldData = $this->db->get()->row();
		if($data_result){
			$sttimeTglSkMulai = strtotime(implode('-',array_reverse(explode('-',$TSPEG_TGL_MULAI_SK))));
			$sttimeDataResultTglSkMulai = strtotime($data_result->TGL_MULAI);
			if($sttimeTglSkMulai >= $sttimeDataResultTglSkMulai){
				if($arrOldData->MPG_NIP != $data['TSPEG_NIP'] OR $arrOldData->REF_STATUS_PEG_RSPG_KODE != $data['REF_STATUS_PEG_RSPG_KODE']){
					$isPerluUbahMPGdanSimpanHistory = TRUE;
				}
				$this->db->set('TSPEG_ISAKTIF', '0');
				$this->db->where('MST_PEG_MPG_KODE', $data['MST_PEG_MPG_KODE']);
				$this->db->where('TSPEG_ID !=',$nextValSc);
				$this->db->update('TRANS_STATUS_PEGAWAI');
			}
			else{
				$this->db->set('TSPEG_ISAKTIF', '0');
				$this->db->where('TSPEG_ID', $nextValSc);
				$this->db->update('TRANS_STATUS_PEGAWAI');
			}
		}
		if($isPerluUbahMPGdanSimpanHistory)
		{
			$this->db->select('SC_HIST_MST_PEGAWAI.NEXTVAL as MPG_KODE');
			$this->db->from('DUAL');
			$row = $this->db->get()->row();
			$hmpgId = $row->MPG_KODE;

			$this->db->query("
			INSERT INTO HIST_MST_PEGAWAI (
				HMPG_ID ,
				HMPG_TIPE_PEGAWAI ,
				HMPG_GELAR_DEPAN ,
				HMPG_GELAR_BELAKANG ,
				HMPG_NAMA ,
				HMPG_NICK ,
				HMPG_NIP ,
				HMPG_NOKTP ,
				HMPG_NOASKES ,
				HMPG_ALAMAT ,
				HMPG_KODEPOS ,
				HMPG_JK ,
				HMPG_TINGGI ,
				HMPG_BERAT ,
				HMPG_NO_TELP ,
				HMPG_HP ,
				HMPG_HP2 ,
				HMPG_EMAIL ,
				HMPG_ISAKTIF ,
				HMPG_LASTUPDATE ,
				HMPG_USERUPDATE ,
				REF_KELURAHAN_RKL_KODE ,
				REF_AGAMA_RAG_KODE ,
				REF_MARITAL_RMA_KODE ,
				REF_GOLDAR_RGD_KODE ,
				MST_SMF_MSMF_KODE ,
				HMPG_IS_VERIF ,
				REF_JENIS_PEGAWAI_RJPG_KODE ,
				HMPG_TMP_LAHIR ,
				HMPG_TGL_LAHIR ,
				MPS_IS_WNA ,
				REF_NEGARA_RNE_KODE ,
				HMPG_RT ,
				HMPG_RW ,
				REF_PROPINSI_RPR_KODE ,
				REF_KOTAKAB_RKO_KODE ,
				REF_KECAMATAN_RKC_KODE ,
				HMPG_HOBI ,
				REF_BENTUK_RBT_RBR_KODE ,
				REF_BENTUK_MUKA_RBM_KODE ,
				REF_WARNA_KULIT_RWK_KODE ,
				HMPG_CIRI_KHUSUS ,
				HMPG_CACAT_TUBUH ,
				HMPG_KETERANGAN ,
				REF_STATUS_PEG_RSPG_KODE ,
				HMPG_INISIAL ,
				HMPG_NO_NPWP ,
				HMPG_IS_MENINGGAL ,
				MST_PEGAWAI_MPG_KODE,
				MPG_NAMA_KARTU,
				HMPG_EMAIL_INSTANSI,
				HMPG_NAMA_IBU
				)
				SELECT
					'$hmpgId',
					MPG_TIPE_PEGAWAI,
					MPG_GELAR_DEPAN,
					MPG_GELAR_BELAKANG,
					MPG_NAMA,
					MPG_NICK,
					MPG_NIP,
					MPG_NOKTP,
					MPG_NOASKES,
					MPG_ALAMAT,
					MPG_KODEPOS,
					MPG_JK,
					MPG_TINGGI,
					MPG_BERAT,
					MPG_NO_TELP,
					MPG_HP,
					MPG_HP2,
					MPG_EMAIL,
					MPG_ISAKTIF,
					MPG_LASTUPDATE,
					MPG_USERUPDATE,
					REF_KELURAHAN_RKL_KODE,
					REF_AGAMA_RAG_KODE,
					REF_MARITAL_RMA_KODE,
					REF_GOLDAR_RGD_KODE,
					MST_SMF_MSMF_KODE,
					MPG_IS_VERIF,
					REF_JENIS_PEGAWAI_RJPG_KODE,
					MPG_TMP_LAHIR,
					MPG_TGL_LAHIR,
					MPS_IS_WNA,
					REF_NEGARA_RNE_KODE,
					MPG_RT,
					MPG_RW,
					REF_PROPINSI_RPR_KODE,
					REF_KOTAKAB_RKO_KODE,
					REF_KECAMATAN_RKC_KODE,
					MPG_HOBI,
					REF_BENTUK_RBT_RBR_KODE,
					REF_BENTUK_MUKA_RBM_KODE,
					REF_WARNA_KULIT_RWK_KODE,
					MPG_CIRI_KHUSUS,
					MPG_CACAT_TUBUH,
					MPG_KETERANGAN,
					REF_STATUS_PEG_RSPG_KODE,
					MPG_INISIAL,
					MPG_NO_NPWP,
					MPG_IS_MENINGGAL,
					MPG_KODE,
					MPG_NAMA_KARTU,
					MPG_EMAIL_INSTANSI,
					MPG_NAMA_IBU
				FROM MST_PEGAWAI
				WHERE MPG_KODE = '$kodePegawai'
			");	

			$this->db->set('REF_STATUS_PEG_RSPG_KODE', $data['REF_STATUS_PEG_RSPG_KODE']);
			$this->db->set('MPG_NIP', $data['TSPEG_NIP']);
			$this->db->set('MPG_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->set('MPG_USERUPDATE', $this->session->userdata('userid'));
			$this->db->where('MPG_KODE', $kodePegawai);
			$this->db->update('MST_PEGAWAI');

			$this->db->select('SC_TRANS_HIST_PEGAWAI.NEXTVAL as KODE');
			$this->db->from('DUAL');
			$row = $this->db->get()->row();
			$thmpegId = $row->KODE;
			// END OF SEQUENCES
			// INSERT TRANS_HIST_PEGAWAI
			$sql = "
			INSERT INTO TRANS_HIST_PEGAWAI(
			    THMPEG_ID,
			    HIST_MST_PEG_HMPG_ID,
			    THMPEG_TGL,
			    REF_ALASAN_RALS_KODE,
			    THMPEG_KET_UBAH,
			    THMPEG_LASTUPDATE,
			    THMPEG_USERUPDATE
			) VALUES (
			    " . $thmpegId . ",
			    " . $hmpgId . ",
			    SYSDATE,
			    '17',
			    'ubah status dari profil pegawai',
			    SYSDATE,
			    " . $this->session->userdata('userid') . "
			)";
			$this->db->query($sql);		

			$this->db->select('SC_TRANS_HIST_UBAH_PEGAWAI.NEXTVAL as KODE');
			$this->db->from('DUAL');
			$row = $this->db->get()->row();
			$thppegId = $row->KODE;

			$this->db->select('SC_TRANS_HIST_UBAH_PEGAWAI.NEXTVAL as KODE');
			$this->db->from('DUAL');
			$row = $this->db->get()->row();
			$thppegId2 = $row->KODE;

			if(!isset($arrOldData->MPG_NIP)){
				$arrOldData->MPG_NIP = '';
			}			
			if(!isset($data['REF_STATUS_PEG_RSPG_KODE'])){
				$arrOldData->REF_STATUS_PEG_RSPG_KODE = '';
			}

			$dataTRANS_HIST_UBAH_PEGAWAI = array();
			if($arrOldData->MPG_NIP != $data['TSPEG_NIP']){
				$this->db->select('SC_TRANS_HIST_UBAH_PEGAWAI.NEXTVAL as KODE');
				$this->db->from('DUAL');
				$row = $this->db->get()->row();
				$thppegId = $row->KODE;

				$dataTRANS_HIST_UBAH_PEGAWAI[] = array(
			            'THPPEG_ID' => $thppegId,
						'TRNS_HIST_PEG_THMPEG_ID' => $thmpegId,
						'THPPEG_FIELD' => 'MPG_NIP',
						'THPPEG_OLD_VALUE' => $arrOldData->MPG_NIP,
						'THPPEG_NEW_VALUE' => $data['TSPEG_NIP'],
						'THPPEG_LASTUPDATE' => date('d-M-Y'),
						'THPPEG_USERUPDATE' => $this->session->userdata('userid'),
			        );
			}
			if($arrOldData->REF_STATUS_PEG_RSPG_KODE != $data['REF_STATUS_PEG_RSPG_KODE']){
				$this->db->select('SC_TRANS_HIST_UBAH_PEGAWAI.NEXTVAL as KODE');
				$this->db->from('DUAL');
				$row = $this->db->get()->row();
				$thppegId = $row->KODE;

				$dataTRANS_HIST_UBAH_PEGAWAI[] = array(
		            'THPPEG_ID' => $thppegId,
					'TRNS_HIST_PEG_THMPEG_ID' => $thmpegId,
					'THPPEG_FIELD' => 'REF_STATUS_PEG_RSPG_KODE',
					'THPPEG_OLD_VALUE' => !empty($arrOldData->REF_STATUS_PEG_RSPG_KODE)? $arrOldData->REF_STATUS_PEG_RSPG_KODE: '-',
					'THPPEG_NEW_VALUE' => $data['REF_STATUS_PEG_RSPG_KODE'],
					'THPPEG_LASTUPDATE' => date('d-M-Y'),
					'THPPEG_USERUPDATE' => $this->session->userdata('userid'),
		        );
			}

			// $dataTRANS_HIST_UBAH_PEGAWAI = array(
			//         array(
			//             'THPPEG_ID' => $thppegId,
			// 			'TRNS_HIST_PEG_THMPEG_ID' => $thmpegId,
			// 			'THPPEG_FIELD' => 'MPG_NIP',
			// 			'THPPEG_OLD_VALUE' => $arrOldData->MPG_NIP,
			// 			'THPPEG_NEW_VALUE' => $data['TSPEG_NIP'],
			// 			'THPPEG_LASTUPDATE' => date('d-M-Y'),
			// 			'THPPEG_USERUPDATE' => $this->session->userdata('userid'),
			//         ),
			//         array(
			//             'THPPEG_ID' => $thppegId2,
			// 			'TRNS_HIST_PEG_THMPEG_ID' => $thmpegId,
			// 			'THPPEG_FIELD' => 'REF_STATUS_PEG_RSPG_KODE',
			// 			'THPPEG_OLD_VALUE' => $arrOldData->REF_STATUS_PEG_RSPG_KODE,
			// 			'THPPEG_NEW_VALUE' => $data['REF_STATUS_PEG_RSPG_KODE'],
			// 			'THPPEG_LASTUPDATE' => date('d-M-Y'),
			// 			'THPPEG_USERUPDATE' => $this->session->userdata('userid'),
			//         )
			// );

			if($dataTRANS_HIST_UBAH_PEGAWAI){
				$this->db->insert_batch('TRANS_HIST_UBAH_PEGAWAI', $dataTRANS_HIST_UBAH_PEGAWAI);
			}
		}

		$this->db->trans_complete();
		if($this->db->trans_status()){
			$this->db->trans_commit();
			return TRUE;
		}

		else{
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	public function updatePerubahanStatusPegawai($id, $data)	{
		$TSPEG_TGL_SK=$data['TSPEG_TGL_SK'];
		$TSPEG_TGL_MULAI_SK=$data['TSPEG_TGL_MULAI_SK'];
		
		$this->db->set('MST_PEG_MPG_KODE', $data['MST_PEG_MPG_KODE']);
		$this->db->set('REF_STATUS_PEG_RSPG_KODE', $data['REF_STATUS_PEG_RSPG_KODE']);
		$this->db->set('TSPEG_NO_SK', $data['TSPEG_NO_SK']);
		$this->db->set('TSPEG_ISAKTIF', $data['TSPEG_ISAKTIF']);
		$this->db->set('TSPEG_USERUPDATE', $data['TSPEG_USERUPDATE']);
		$this->db->set('TSPEG_TGL_SK', "TO_DATE('$TSPEG_TGL_SK','DD-MM-YYYY')", FALSE);
		$this->db->set('TSPEG_TGL_MULAI_SK', "TO_DATE('$TSPEG_TGL_MULAI_SK','DD-MM-YYYY')", FALSE);
		$this->db->where('TSPEG_ID', $id);
		$this->db->update('TRANS_STATUS_PEGAWAI'); 

		$errorDb = $this->db->error();
		if ($errorDb['code'] != '') {
		    $msg = 'Error! ['.$errorDb['message'].']';
		    $status = false;
		}  else if (!$this->db->affected_rows()) {
		    $msg = 'Data yang akan diubah tidak ditemukan, mohon muat ulang halaman.';
		    $status = false;
		} else {
		    $msg = 'Berhasil diubah.';
		    $status = true;
		}

		$return = array(
			'msg'=>$msg,
			'status'=>$status,
			'ide'=>$id,
		);
		return $return;
		
	}

	public function deletPerubahanStatusPegawai($kodePegawai, $TSPEG_ID)
	{
		$this->db->where(array('TSPEG_ID'=>$TSPEG_ID,
								'MST_PEG_MPG_KODE'=>$kodePegawai));
		$doDelete = $this->db->delete('TRANS_STATUS_PEGAWAI');
		$errorDb = $this->db->error();
		if ($errorDb['code'] != '') {
		    $msg = 'Error! ['.$errorDb['message'].']';
		    $status = false;
		}  else if (!$this->db->affected_rows()) {
		    $msg = 'Data yang akan dihapus tidak ditemukan, mohon muat ulang halaman.';
		    $status = false;
		} else {
		    $msg = 'Berhasil menghapus.';
		    $status = true;
		}

		$return = array(
			'msg'=>$msg,
			'status'=>$status,
		);

		return $return;
	}

	public function ubahStatusPegawai($data, $ide){
		$TSPEG_TGL_MULAI_SK=$data['TSPEG_TGL_MULAI_SK'];
		$MST_PEG_MPG_KODE=$data['MST_PEG_MPG_KODE'];
		$data_result = $this->db->query("SELECT * FROM (SELECT TO_CHAR(TSPEG_TGL_MULAI_SK, 'DD-MM-YYYY') AS TSPEG_TGL_MULAI_SK FROM TRANS_STATUS_PEGAWAI WHERE MST_PEG_MPG_KODE= '$MST_PEG_MPG_KODE' order by TSPEG_TGL_MULAI_SK DESC)WHERE ROWNUM < 2")->row();
		$date_last=$data_result->TSPEG_TGL_MULAI_SK;
		// var_dump($TSPEG_TGL_MULAI_SK);
		// var_dump($data_result->TSPEG_TGL_MULAI_SK);
		$data_tgl_str='';
		if("TO_DATE('$TSPEG_TGL_MULAI_SK','DD-MM-YYYY')" >= "TO_DATE('$date_last','DD-MM-YYYY')"){
			// var_dump('data lbh besar');
			$this->db->set('TSPEG_ISAKTIF', '0');
			$this->db->where('MST_PEG_MPG_KODE', $MST_PEG_MPG_KODE);
			$this->db->update('TRANS_STATUS_PEGAWAI');
			$data_tgl_str=1;
		}else{
			// var_dump('data lbh kecil');
			$this->db->set('TSPEG_ISAKTIF', '0');
			$this->db->where('TSPEG_ID', $ide);
			$this->db->update('TRANS_STATUS_PEGAWAI');
			$data_tgl_str=0;
		}
		return $data_tgl_str;

		
	}
	public function ubahStatusPegawaiCek($data, $ide){
		$this->db->set('TSPEG_ISAKTIF', '1');
		$this->db->where('TSPEG_ID', $ide);
		return $this->db->update('TRANS_STATUS_PEGAWAI');	 
	}
	public function ubahStatusPegawaiCekToMstPegawai($data){
		$this->db->set('REF_STATUS_PEG_RSPG_KODE', $data['REF_STATUS_PEG_RSPG_KODE']);
		$this->db->where('MPG_KODE',$data['MST_PEG_MPG_KODE']);
		return $this->db->update('MST_PEGAWAI');	 
	}
	
	public function ubahStatusPerubahanStatusPegawai($kodePegawai, $TSPEG_ISAKTIF, $TSPEG_ID)
	{

		$this->db->set('TSPEG_ISAKTIF', $TSPEG_ISAKTIF);
		$this->db->where(array('TSPEG_ID'=>$TSPEG_ID,
								'MST_PEG_MPG_KODE'=>$kodePegawai));
		$doDelete = $this->db->update('TRANS_STATUS_PEGAWAI'); 
		
		$errorDb = $this->db->error();
		if ($errorDb['code'] != '') {
		    $msg = 'Error! ['.$errorDb['message'].']';
		    $status = false;
		}  else if (!$this->db->affected_rows()) {
		    $msg = 'Data yang akan diubah tidak ditemukan, mohon muat ulang halaman.';
		    $status = false;
		} else {
		    $msg = 'Berhasil memperbaharui data.';
		    $status = true;
		}

		$return = array(
			'msg'=>$msg,
			'status'=>$status,
			
		);

		return $return;
	}
	public function getRiwayatDataPegawai($kodePegawai) {
		$query = $this->db->query("
			SELECT 
				THP.THMPEG_ID AS RIWAYAT_KODE
				,TO_CHAR(THP.THMPEG_TGL, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_UBAH
				,MP. MPG_NAMA AS NAMA_PEGAWAI
				,THP.THMPEG_USERUPDATE AS USER_UBAH
				,THP.THMPEG_KET_UBAH AS ALASAN_UBAH
			FROM HIST_MST_PEGAWAI HMP
			JOIN TRANS_HIST_PEGAWAI THP ON HMP.HMPG_ID = THP.HIST_MST_PEG_HMPG_ID
			JOIN MST_PEGAWAI MP ON MP.MPG_KODE = HMP.MST_PEGAWAI_MPG_KODE
			WHERE 
				HMP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
			ORDER BY THP.THMPEG_TGL DESC
				");
		return $query;
	}

	public function getRiwayatDataPegawaiDetail($riwayatKode) {
		$query = $this->db->query("
			SELECT *
			FROM TRANS_HIST_UBAH_PEGAWAI THUP
			WHERE 
				THUP.TRNS_HIST_PEG_THMPEG_ID = '$riwayatKode'
			ORDER BY THUP.THPPEG_FIELD ASC
				");
		return $query;
	}
	public function getAllJenisPembinaanPegawai()
	{
		$sql = "SELECT RJPEM_KODE, RJPEM_NAMA FROM REF_JENIS_PEMBINAAN WHERE RJPEM_ISAKTIF = '1'";
		$query = $this->db->query($sql);
		return $query;
	}
	public function getAllJenisKonsekuensiPembinaanPegawai()
	{
		$sql = "SELECT RJKONS_KODE, RJKONS_NAMA FROM REF_JENIS_KONSEKUENSI WHERE RJKONS_ISAKTIF = '1' AND RJKONS_JENIS = 'T'";
		$query = $this->db->query($sql);
		return $query;
	}
	public function getJenisFileSkSdm()
	{
		$this->db->select("RJFSS_KODE AS \"id\"");
		$this->db->select("RJFSS_NAMA AS \"text\"");
		$this->db->where('RJFSS_ISAKTIF','1');
		$query = $this->db->get('REF_JENIS_FILE_SK_SDM');
		return $query;
	}
	public function getPembinaanPegawai($kodePegawai)
	{
		$sql = "SELECT TPEMP.TPEMP_ID AS \"id\",
		TO_CHAR(TPEMP.TPEMP_TGL_SK, 'DD-MM-YYYY') AS \"TGL_SK\", 
		TPEMP.TPEMP_NO_SK AS \"NO_SK\", 
		TPEMP.TPEMP_KETERANGAN AS \"KETERANGAN\",
		TPEMP.REF_JNS_PEMBINAAN_RJPEM_KODE AS \"JENIS_PEMBINAAN_KODE\",
		RJPEM.RJPEM_NAMA AS \"JENIS_PEMBINAAN_TEXT\",
		TPEMP.MST_PEGAWAI_MPG_KODE_SK AS \"PENGESAH_KODE\",
		MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS \"PENGESAH_TEXT\",
		NVL(TPEMP.TPEMP_ISBATAL, '0') AS \"IS_BATAL\",
		RJKONS.RJKONS_PARENT AS \"JENIS_KONSEKUENSI_KODE\",
		RJKONS2.RJKONS_NAMA||' => '||RJKONS.RJKONS_NAMA AS \"JENIS_KONSEKUENSI_TEXT\",
		RJKONS.RJKONS_KODE AS \"SUB_JENIS_KONSEKUENSI_KODE\",
		TO_CHAR(TPEMP.TPEMP_TGL_MULAI_PEMBINAAN, 'DD-MM-YYYY') \"TGL_MULAI\",
		TO_CHAR(TPEMP.TPEMP_TGL_AKHIR_PEMBINAAN, 'DD-MM-YYYY') \"TGL_AKHIR\",
		TPEMP.TPEMP_LAMA_PEMBINAAN AS \"JML_HARI\",
		TPEMP.MST_PEGAWAI_MPG_KODE AS \"PESERTA_KODE\",
		MP_PESERTA.MPG_GELAR_DEPAN||' '||MP_PESERTA.MPG_NAMA||' '||MP_PESERTA.MPG_GELAR_BELAKANG AS \"PESERTA_TEXT\"
		FROM TRANS_PEMBINAAN_PEGAWAI TPEMP
		LEFT JOIN REF_JENIS_PEMBINAAN RJPEM ON TPEMP.REF_JNS_PEMBINAAN_RJPEM_KODE = RJPEM.RJPEM_KODE 
		LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPEMP.MST_PEGAWAI_MPG_KODE_SK
		LEFT JOIN MST_PEGAWAI MP_PESERTA ON MP_PESERTA.MPG_KODE = TPEMP.MST_PEGAWAI_MPG_KODE
		LEFT JOIN REF_JENIS_KONSEKUENSI RJKONS ON RJKONS.RJKONS_KODE = TPEMP.REF_JNS_KONS_RJKONS_KODE
		LEFT JOIN REF_JENIS_KONSEKUENSI RJKONS2 ON RJKONS.RJKONS_PARENT = RJKONS2.RJKONS_KODE
		WHERE TPEMP.MST_PEGAWAI_MPG_KODE = '".$kodePegawai."'";

		$query = $this->db->query($sql);
		return $query->result_array();
	}

	//TJS.MST_PEGAWAI_MPG_KODE LIKE '%$key%' OR LOWER(MP.MPG_NAMA) LIKE LOWER('%$key%')
	public function listPengesahPembinaanPegawai($key, $tglSkPembinaanPegawai, $aksi)
	{
		if ($aksi !== 'update') {
			$addWhere = "AND TJSPEG_ISAKTIF = '1'";
		} else {
			$addWhere = "AND TO_DATE('$tglSkPembinaanPegawai','DD-MM-YYYY') BETWEEN TRUNC(TJSPEG_TGL_SKMULAI) AND TRUNC(NVL(TJSPEG_TGL_SKSELESAI, SYSDATE)) ";
		}
		$query = $this->db->query("
        SELECT * FROM (
            SELECT 
                TJS.MST_PEGAWAI_MPG_KODE
                ,MP.MPG_GELAR_DEPAN
                ,MP.MPG_NAMA
                ,MP.MPG_GELAR_BELAKANG
            FROM 
                TRANS_JAB_STRUK_PEG TJS
            LEFT JOIN MST_PEGAWAI MP ON TJS.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
            LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJABS ON TJS.REF_JNS_JB_STR_RJJABS_KODE = RJABS.RJJABS_KODE
            WHERE 
                TJS.MST_PEGAWAI_MPG_KODE LIKE '%$key%' OR LOWER(MP.MPG_NAMA) LIKE LOWER('%$key%')
                $addWhere
            ORDER BY TJSPEG_TGL_SKMULAI DESC
            )
        WHERE ROWNUM <= 20
        GROUP BY MST_PEGAWAI_MPG_KODE
                ,MPG_GELAR_DEPAN
                ,MPG_NAMA
                ,MPG_GELAR_BELAKANG
        ");
        $ret = $query->result_array();
        return $ret;
	}
	public function dbSimpanPembinaanPegawai($params)
	{
		if($params['idTransPembinaanPegawai'] == ''){
	  		$nextValSc = $this->ora_get_sequence('SC_TRANS_PEMBINAAN_PEGAWAI');
			$this->db->set('TPEMP_ID', $nextValSc, FALSE);
			$this->db->set('MST_PEGAWAI_MPG_KODE', $params['kodePegawai']);
			$this->db->set('REF_JNS_PEMBINAAN_RJPEM_KODE', $params['jenisPembinaanPegawai']);
			$this->db->set('TPEMP_TGL_SK', "TO_DATE('" .$params['tglSkPembinaanPegawai']. "', 'DD-MM-YYYY')", FALSE);
			$this->db->set('TPEMP_NO_SK', $params['noSKPembinaanPegawai']);
			$this->db->set('TPEMP_KETERANGAN', $params['keteranganPembinaanPegawai']);
			$this->db->set('TPEMP_FILE',  $params['filePembinaanPegawai']);
			$this->db->set('MST_PEGAWAI_MPG_KODE_SK', $params['pengesahPembinaanPegawai']);
			$this->db->set('TPEMP_NAMA_PENGESAH', $params['namaPengesahPembinaanPegawai']);
			$this->db->set('TPEMP_INSERTDATE', "SYSDATE", FALSE);
			$this->db->set('TPEMP_USERINSERT', $params['userId']);
			$this->db->set('TPEMP_LASTUPDATE', "SYSDATE", FALSE);
			$this->db->set('TPEMP_USERUPDATE', $params['userId']);
			$this->db->set('REF_JNS_KONS_RJKONS_KODE', $params['subJenisKonsekuensiPembinaanPegawai']);
			$this->db->set('TPEMP_LAMA_PEMBINAAN', $params['jumlahHariPembinaanPegawai']); 
			$this->db->set('TPEMP_TGL_MULAI_PEMBINAAN', "TO_DATE('" .$params['tglMulaiPembinaanPegawai']. "', 'DD-MM-YYYY')", FALSE);
			$this->db->set('TPEMP_TGL_AKHIR_PEMBINAAN', "TO_DATE('" .$params['tglAkhirPembinaanPegawai']. "', 'DD-MM-YYYY')", FALSE);
			$this->db->insert('TRANS_PEMBINAAN_PEGAWAI');
		}
		else{
			$this->db->set('MST_PEGAWAI_MPG_KODE', $params['kodePegawai']);
			$this->db->set('REF_JNS_PEMBINAAN_RJPEM_KODE', $params['jenisPembinaanPegawai']);
			$this->db->set('TPEMP_TGL_SK', "TO_DATE('" .$params['tglSkPembinaanPegawai']. "', 'DD-MM-YYYY')", FALSE);
			$this->db->set('TPEMP_NO_SK', $params['noSKPembinaanPegawai']);
			$this->db->set('TPEMP_KETERANGAN', $params['keteranganPembinaanPegawai']);
			if($params['filePembinaanPegawai'] != ''){
				$this->db->set('TPEMP_FILE',  $params['filePembinaanPegawai']);	
			}
			$this->db->set('MST_PEGAWAI_MPG_KODE_SK', $params['pengesahPembinaanPegawai']);
			// TPEMP_ISBATAL
			// TPEMP_KET_BATAL
			// TPEMP_BATALDATE 
			// TPEMP_USERBATAL 
			$this->db->set('TPEMP_NAMA_PENGESAH', $params['namaPengesahPembinaanPegawai']);
			$this->db->set('TPEMP_INSERTDATE', "SYSDATE", FALSE);
			$this->db->set('TPEMP_USERINSERT', $params['userId']);
			$this->db->set('TPEMP_LASTUPDATE', "SYSDATE", FALSE);
			$this->db->set('TPEMP_USERUPDATE', $params['userId']);
			$this->db->set('REF_JNS_KONS_RJKONS_KODE', $params['subJenisKonsekuensiPembinaanPegawai']);
			$this->db->set('TPEMP_LAMA_PEMBINAAN', $params['jumlahHariPembinaanPegawai']); 
			$this->db->set('TPEMP_TGL_MULAI_PEMBINAAN', "TO_DATE('" .$params['tglMulaiPembinaanPegawai']. "', 'DD-MM-YYYY')", FALSE);
			$this->db->set('TPEMP_TGL_AKHIR_PEMBINAAN', "TO_DATE('" .$params['tglAkhirPembinaanPegawai']. "', 'DD-MM-YYYY')", FALSE);
			$this->db->where('TPEMP_ID', $params['idTransPembinaanPegawai']);
			$this->db->update('TRANS_PEMBINAAN_PEGAWAI');
		}
		if($this->db->affected_rows() > 0){
			return TRUE;
		}
		else{
			return FALSE;
		}
	}
	public function getNamaPegawaiByKodePegawai($kodePegawai)
	{
		$sql= "SELECT MPG_GELAR_DEPAN||' '||MPG_NAMA||' '||MPG_GELAR_BELAKANG AS \"NAMA_LENGKAP\" FROM MST_PEGAWAI WHERE MPG_KODE = '".$kodePegawai."'";
		$query = $this->db->query($sql);
		$x = $query->row_array();
		if($x){
			return $x['NAMA_LENGKAP'];
		}
		else{
			return FALSE;
		}
	}
	public function getFilePembinaanPegawaiById($params)
	{
		$sql= "SELECT TPEMP_FILE AS \"FILE_PEMBINAAN\" FROM TRANS_PEMBINAAN_PEGAWAI WHERE TPEMP_ID = '".$params['transId']."'";
		$query = $this->db->query($sql);
		$x = $query->row_array();
		return $x;
	}
	public function batalDataPembinaanPegawai($transId, $kodePegawai, $ketBatalPembinaanPegawai, $userId)
	{
		$this->db->trans_begin();
		$this->db->set('TPEMP_ISBATAL', '1');
		$this->db->set('TPEMP_KET_BATAL', $ketBatalPembinaanPegawai);
		$this->db->set('TPEMP_BATALDATE', "SYSDATE", FALSE);
		$this->db->set('TPEMP_USERBATAL', $userId);
		$this->db->where('TPEMP_ID', $transId);
		$this->db->update('TRANS_PEMBINAAN_PEGAWAI');

		$this->db->set('TEPEMP_ISBATAL', '1');
		$this->db->set('TEPEMP_KET_BATAL', 'Pembatalan Pembinaan');
		$this->db->set('TEPEMP_BATALDATE', "SYSDATE", FALSE);
		$this->db->set('TEPEMP_USERBATAL', $userId);
		$this->db->set('TEPEMP_LASTUPDATE', "SYSDATE", FALSE);
		$this->db->set('TEPEMP_USERUPDATE',$userId);
		$this->db->where('TRANS_PEMBINAAN_PEG_TPEMP_ID', $transId);
		$this->db->where('TEPEMP_ISBATAL !=', '1');
		$this->db->update('TRANS_EVALUASI_PEMBINAAN_PEG');

		
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}
	public function getEvaluasiPembinaanPegawai($kodePembinaanPegawai, $kodePegawai)
	{
		$sql ="SELECT TEPEMP_ID AS \"ID\"
					,TEPEMP_EVALUASI_KE AS \"EVALUASI_KE\"
					,TO_CHAR(TEPEMP_TGL_EVALUASI, 'DD-MM-YYYY') AS \"TGL_EVALUASI\"
					,TEPEMP_STATUS_EVALUASI AS \"STATUS_KODE\"
					,CASE 
					WHEN TEPEMP_STATUS_EVALUASI = '1' THEN 'Perlu Evaluasi Tambahan' 
					WHEN TEPEMP_STATUS_EVALUASI = '2' THEN 'Selesai Pembinaan'
					WHEN TEPEMP_STATUS_EVALUASI = '3' THEN 'Tidak Ada Perbaikan dari ybs'
					ELSE '-' END AS \"STATUS_TEXT\"
					,TEPEMP_HASIL_EVALUASI AS \"HASIL_EVALUASI\"
					,MST_PEGAWAI_MPG_KODE_EVAL AS \"PELAKSANA_EVALUASI_KODE\"
					,MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG AS \"PELAKSANA_EVALUASI_TEXT\"
					,TEPEMP_ISBATAL AS \"IS_BATAL\"
				FROM TRANS_EVALUASI_PEMBINAAN_PEG TEPEMP
				LEFT JOIN MST_PEGAWAI MP ON TEPEMP.MST_PEGAWAI_MPG_KODE_EVAL = MP.MPG_KODE
				LEFT JOIN TRANS_PEMBINAAN_PEGAWAI TPP ON TPP.TPEMP_ID = TEPEMP.TRANS_PEMBINAAN_PEG_TPEMP_ID
				WHERE TPP.TPEMP_ID = '".$kodePembinaanPegawai."'
				ORDER BY TEPEMP_EVALUASI_KE";
		$query = $this->db->query($sql);
		$x = $query->result_array();
		return $x;
	}
	public function simpanEvaluasiPembinaanPegawai($params)
	{
		$transId = $params['transId'];
		$tglEvaluasiPembinaanPegawai = $params['tglEvaluasiPembinaanPegawai'];
		$urutanEvaluasiPembinaanPegawai = $params['urutanEvaluasiPembinaanPegawai'];
		$pilihStatusEvaluasiPembinaanPegawai = $params['pilihStatusEvaluasiPembinaanPegawai'];
		$hasilEvaluasiPembinaanPegawai = $params['hasilEvaluasiPembinaanPegawai'];
		$pelaksanaEvaluasiPembinaanPegawai = $params['pelaksanaEvaluasiPembinaanPegawai'];
		$kodePegawai = $params['kodePegawai'];

		$userId = $this->session->userdata('userid');

		$this->db->trans_begin();
		$nextValSc = $this->ora_get_sequence('SC_TRANS_EVALUASI_PEMBINAAN');
		$this->db->set('TEPEMP_ID', $nextValSc, FALSE); 
		$this->db->set('TRANS_PEMBINAAN_PEG_TPEMP_ID', $transId); 
		$this->db->set('TEPEMP_TGL_EVALUASI', "TO_DATE('".$tglEvaluasiPembinaanPegawai."', 'DD-MM-YYYY')", FALSE); 
		$this->db->set('TEPEMP_EVALUASI_KE', $urutanEvaluasiPembinaanPegawai); 
		$this->db->set('TEPEMP_STATUS_EVALUASI', $pilihStatusEvaluasiPembinaanPegawai); 
		$this->db->set('TEPEMP_HASIL_EVALUASI', $hasilEvaluasiPembinaanPegawai); 
		$this->db->set('MST_PEGAWAI_MPG_KODE_EVAL', $pelaksanaEvaluasiPembinaanPegawai); 
		//$this->db->set('TEPEMP_ISBATAL', ); 
		//$this->db->set('TEPEMP_KET_BATAL', ); 
		//$this->db->set('TEPEMP_BATALDATE', ); 
		//$this->db->set('TEPEMP_USERBATAL', ); 
		$this->db->set('TEPEMP_INSERTDATE', 'SYSDATE', FALSE); 
		$this->db->set('TEPEMP_USERINSERT', $userId); 
		//$this->db->set('TEPEMP_LASTUPDATE', ); 
		$this->db->set('TEPEMP_USERUPDATE', $userId);
		$this->db->insert('TRANS_EVALUASI_PEMBINAAN_PEG');

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			$dataEvaluasiPembinaanPegawai = $this->getEvaluasiPembinaanPegawai($transId, '');
			$return = array('dataEvaluasiPembinaanPegawai'=>$dataEvaluasiPembinaanPegawai,
							'status'=>TRUE
					);
		} else {
			$this->db->trans_rollback();
			$return = array('dataEvaluasiPembinaanPegawai'=>'',
							'status'=>FALSE
					);
		}
		return $return;
	}
	public function getStatusBatalPembinaanPegawaiById($transId)
	{
		$this->db->select('TPEMP_ISBATAL');
		$this->db->where('TPEMP_ID', $transId);
		$query = $this->db->get('TRANS_PEMBINAAN_PEGAWAI');
		$x = $query->row_array();
		if($x){
			return $x['TPEMP_ISBATAL'];
		}
		else{
			return FALSE;
		}
	}
	public function getMaxUrutanEvaluasiByTransIdPemb($transId)
	{
		$sql = "SELECT MAX(TEPEMP_EVALUASI_KE) AS \"EVALUASI_KE\" FROM TRANS_EVALUASI_PEMBINAAN_PEG WHERE TRANS_PEMBINAAN_PEG_TPEMP_ID = '".$transId."' AND TEPEMP_ISBATAL = '0'";
		$query = $this->db->query($sql);
		$result = $query->row_array();
		//var_dump($result); die();
		if($result){
			return $result['EVALUASI_KE']+1;
		}
		else {
			return array();
		}
	}
	public function cekOwnerEvaluasiPembinaanPegawai($transId,$kodePegawai)
	{
		$sql = "SELECT * FROM TRANS_EVALUASI_PEMBINAAN_PEG TEPP
		LEFT JOIN TRANS_PEMBINAAN_PEGAWAI TPP ON TPP.TPEMP_ID = TEPP.TRANS_PEMBINAAN_PEG_TPEMP_ID
		WHERE TEPP.TEPEMP_ID = '".$transId."' AND TPP.MST_PEGAWAI_MPG_KODE = '".$kodePegawai."'";
		$query = $this->db->query($sql);
		$result = $query->row_array();
		if($result){
			return TRUE;
		}
		else{
			return FALSE;
		}
	}
	public function batalEvaluasiPembinaanPegawai($transId, $ketBatalEvaluasiPembinaanPegawai, $userBatal)
	{
		$this->db->trans_begin();
		$this->db->set('TEPEMP_ISBATAL','1'); 
		$this->db->set('TEPEMP_KET_BATAL',$ketBatalEvaluasiPembinaanPegawai); 
		$this->db->set('TEPEMP_BATALDATE', 'SYSDATE', FALSE); 
		$this->db->set('TEPEMP_USERBATAL', $userBatal); 
		$this->db->set('TEPEMP_LASTUPDATE', 'SYSDATE', FALSE); 
		$this->db->set('TEPEMP_USERUPDATE', $userBatal);
		$this->db->where('TEPEMP_ID', $transId);
		$this->db->update('TRANS_EVALUASI_PEMBINAAN_PEG');
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	public function isLastEvaluasiPembinaanPegawai($transId, $transIdPembinaan)
	{
		$sql = "SELECT TEPEMP_ID, TEPEMP_EVALUASI_KE FROM TRANS_EVALUASI_PEMBINAAN_PEG WHERE TRANS_PEMBINAAN_PEG_TPEMP_ID = '".$transIdPembinaan."'  AND TEPEMP_ISBATAL = '0' ORDER BY TEPEMP_EVALUASI_KE DESC";
		$query = $this->db->query($sql);
		$result = $query->result_array();
		if($result){
			if($result['0']['TEPEMP_ID'] != $transId){
				return FALSE;
			}
			else{
				return TRUE;
			}
		}
		else{
			return TRUE;
		}
	}
	public function getRekeningPegawaiByKodePegawai($kodePegawai)
	{
		$sql="SELECT * 
			FROM MST_REKENING_PEG
			WHERE 
			MST_PEGAWAI_MPG_KODE = '".$kodePegawai."'
			AND MREKPEG_ISAKTIF = '1'
			AND MREKPEG_TGL_AWAL <= SYSDATE AND MREKPEG_TGL_AKHIR >= SYSDATE";
		$query= $this->db->query($sql);
		$result = $query->result_array();
		return $result;
		
	}
	public function getSubJenisKonsekuensi($kodeJenisKonsekuensi)
	{
		$query = $this->db->get_where('REF_JENIS_KONSEKUENSI', 
			array(
				'RJKONS_PARENT'=>$kodeJenisKonsekuensi,
				'RJKONS_ISAKTIF'=>'1'
			));
		return $query->result_array();
	}
	public function getFileKGBById($params)
	{
		$sql= "SELECT TKGB_FILE AS \"FILE_KGB\" FROM TRANS_KENAIKAN_GAJI_BERKALA WHERE TKGB_ID = '".$params['transId']."'";
		$query = $this->db->query($sql);
		$x = $query->row_array();
		//var_dump($sql); die();
		return $x;
	}
	public function getDataHistoryKGB($kodePegawai)
	{
		$this->db->select(
			"TKGB.TKGB_ID AS \"id\"
			,TKGB.MST_PEGAWAI_MPG_KODE
			,TKGB.TKGB_NO_SK AS \"NO_SK\"
			,TKGB.TKGB_GAJI_POKOK AS \"GAJI_POKOK\"
			,TKGB.TKGB_MASA_KERJA AS \"MASA_KERJA\"
			,TKGB.REF_GOLONGAN_PEGAWAI_RGPG_KODE AS \"GOLONGAN\"
			,RGPG.RGPG_NAMA AS \"GOLONGAN_TEXT\"
			,TKGB.TKGB_FILE
			,TKGB.TKGB_IS_AKTIF AS \"IS_AKTIF\"
			,TKGB.TKGB_USERINSERT
			,TKGB.TKGB_USERUPDATE
			"
		);
		$this->db->select("TO_CHAR(TKGB.TKGB_LASTUPDATE, 'DD-MM-YYYY') AS \"TGL_SK\"", NULL, FALSE);
		$this->db->select("TO_CHAR(TKGB.TKGB_INSERTDATE, 'DD-MM-YYYY') AS \"TGL_SK\"", NULL, FALSE);
		$this->db->select("TO_CHAR(TKGB.TKGB_TGL_SK, 'DD-MM-YYYY') AS \"TGL_SK\"", NULL, FALSE);
		$this->db->select("TO_CHAR(TKGB.TKGB_TGL_TMT, 'DD-MM-YYYY') AS \"TGL_TMT\"", NULL, FALSE);
		$this->db->where('TKGB.MST_PEGAWAI_MPG_KODE',$kodePegawai);
		$this->db->order_by('TKGB.TKGB_TGL_TMT','DESC');
		$this->db->join('REF_GOLONGAN_PEGAWAI RGPG', 'RGPG.RGPG_KODE = TKGB.REF_GOLONGAN_PEGAWAI_RGPG_KODE', 'LEFT');
		$query = $this->db->get('TRANS_KENAIKAN_GAJI_BERKALA TKGB');
		return $query->result_array();
	}

	public function simpanKGB($data)
	{
				//echo "<pre>"; var_dump($data); die();
		$this->db->trans_start();
		$gajiPokok = str_replace(",", ".", str_replace(".", "", $data['gapokKGB']));


		$this->db->set('MST_PEGAWAI_MPG_KODE',$data['kodePegawai']);
		$this->db->set('TKGB_NO_SK',$data['noSkKGB']);
		$this->db->set('TKGB_TGL_SK',"TO_DATE('".$data['tglSkKGB']."', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TKGB_GAJI_POKOK',$gajiPokok);
		$this->db->set('TKGB_MASA_KERJA',$data['TKGB_MASA_KERJA']);
		$this->db->set('REF_GOLONGAN_PEGAWAI_RGPG_KODE',$data['golonganPegawaiKGB']);
		$this->db->set('TKGB_TGL_TMT',"TO_DATE('".$data['tmtKGB']."', 'DD-MM-YYYY')", FALSE);
		if(isset($data['namaFile'])){
			$this->db->set('TKGB_FILE',$data['namaFile']);
		}
		$this->db->set('TKGB_IS_AKTIF',$data['statusAktifKGB']);

		$this->db->set('TKGB_LASTUPDATE',"SYSDATE", FALSE);
		$this->db->set('TKGB_USERUPDATE',$data['userId']);
		if($data['idTransKGB'] == ''){
			$nextValSc = $this->ora_get_sequence('SC_TRANS_KGB');
			$this->db->set('TKGB_ID', $nextValSc);
			$this->db->set('TKGB_INSERTDATE',"SYSDATE", FALSE);
			$this->db->set('TKGB_USERINSERT',$data['userId']);
			$this->db->insert('TRANS_KENAIKAN_GAJI_BERKALA');
			//$x = $this->db->get_compiled_insert('TRANS_KENAIKAN_GAJI_BERKALA');
					//echo "<pre>"; var_dump($x); die();
		}
		else{
			$this->db->where('TKGB_ID', $data['idTransKGB']);	
			$this->db->update('TRANS_KENAIKAN_GAJI_BERKALA');
			// $x = $this->db->get_compiled_update('TRANS_KENAIKAN_GAJI_BERKALA');
			// 		echo "<pre>"; var_dump($x); die();
		}
		$this->db->trans_complete();
		if($this->db->trans_status()){
			$this->db->trans_commit();
			return TRUE;
		}
		else{
			$this->db->trans_rollback();
			return FALSE;
		}
		
	}

	public function getMPGFromMU($userId)
    {
    	$this->db->select('MST_PEG_MPG_KODE');
    	$query = $this->db->get_where('MST_USER', array('MU_USERID'=>$userId));
    	$row = $query->row_array();
    	if(!empty($row)){
    		return $row['MST_PEG_MPG_KODE'];
    	}
    	else{
    		return '';
    	}	
    }
    public function menonaktifkanKGB($transId)
    {
    	$return = FALSE;
    	if($transId != ''){
	    	$this->db->set('TKGB_IS_AKTIF', '0');
	    	$this->db->where('TKGB_ID',$transId);
	    	$this->db->update('TRANS_KENAIKAN_GAJI_BERKALA');
	    	$return = $this->db->affected_rows() > 0;
    	}
    	return $return;
    }
    public function getDataPrintPdfKGB($transId)
    {
    	$this->db->select('MST_PEGAWAI_MPG_KODE');
    	$this->db->where('TKGB_ID',$transId);
    	$query = $this->db->get('TRANS_KENAIKAN_GAJI_BERKALA');
    	$mpg_kode = $query->row()->MST_PEGAWAI_MPG_KODE;
    	$data = array();
    	if($mpg_kode){
    		//CEK DIREKSI ATAU BUKAN
			$this->db->select('MSU_KODE');
			$this->db->where('MST_PEGAWAI_MPG_KODE',$mpg_kode);
			$this->db->where_in('MSU_KODE',array('01','02','03','04','05'));
    		$query = $this->db->get('MST_UNIT');
    		$isDireksi = $query->row()->MSU_KODE?TRUE:FALSE;

    		if($isDireksi){
    			$joinJabatan = "LEFT JOIN (
							SELECT *
							FROM (
								SELECT MST_PEGAWAI_MPG_KODE
									,RJJS.RJJABS_NAMA AS \"RJJABS_NAMA\"
									,TJSP.TJSPEG_TGL_SKMULAI
									,TJSP.TJSPEG_MASA_JABATAN
								FROM TRANS_JAB_STRUK_PEG TJSP
								LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJJS ON RJJS.RJJABS_KODE= TJSP.REF_JNS_JB_STR_RJJABS_KODE
								WHERE MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
								AND RJJS.RJJABS_KATEGORI_JAB IN (1,2)
								ORDER BY TJSPEG_TGL_SKMULAI DESC
								)
							WHERE ROWNUM = 1
							) SUBTJSP ON SUBTJSP.TJSPEG_TGL_SKMULAI <= TKGB.TKGB_TGL_TMT AND TRUNC(NVL(SUBTJSP.TJSPEG_TGL_SKSELESAI, SYSDATE)) > TKGB.TKGB_TGL_TMT";
				$selectJabatan = "SUBTJSP.RJJABS_NAMA AS \"JABATAN\"";
				$selectJabatanLama = "LEAD(SUBTJSP.RJJABS_NAMA) OVER (
				PARTITION BY TKGB.MST_PEGAWAI_MPG_KODE ORDER BY TKGB.TKGB_TGL_TMT DESC
				) \"JABATAN_LAMA\"";
    		}
    		else{
    			$joinJabatan = "LEFT JOIN (
							SELECT *
							FROM (
								SELECT MST_PEGAWAI_MPG_KODE
									,RJJABF.RJJABF_NAMA
									,REF_JN_JB_FNG_RJJABF_KOD
									,TJFPEG_TGL_SKMULAI
								FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
								LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
									AND RJJABF.RJJABF_JENIS_JABATAN = 'JFU'
								WHERE MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
								ORDER BY TJFPEG_TGL_SKMULAI DESC
								)
							WHERE ROWNUM = 1
							) SUBTJFP ON SUBTJFP.TJFPEG_TGL_SKMULAI <= TKGB.TKGB_TGL_TMT";
    			$selectJabatan = "SUBTJFP.RJJABF_NAMA AS \"JABATAN\"";
    			$selectJabatanLama = "LEAD(SUBTJFP.RJJABF_NAMA) OVER (
							PARTITION BY TKGB.MST_PEGAWAI_MPG_KODE ORDER BY TKGB.TKGB_TGL_TMT DESC
							) \"JABATAN_LAMA\"";
    		}
    		$sql = "SELECT *
					FROM (
						SELECT TKGB.TKGB_ID
						,TKGB.TKGB_NO_SK AS \"NO_SK\"
						,LEAD(TKGB.TKGB_NO_SK) OVER (
							PARTITION BY TKGB.MST_PEGAWAI_MPG_KODE ORDER BY TKGB.TKGB_TGL_TMT DESC
							) \"NO_SK_LAMA\"
						,MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS \"NAMA_PEGAWAI\"
						,TO_CHAR(MP.MPG_TGL_LAHIR, 'DD MONTH YYYY', 'nls_date_language = INDONESIAN') AS \"TGL_LAHIR\"
						,TO_CHAR(SYSDATE, 'DD MONTH YYYY', 'nls_date_language = INDONESIAN') AS \"TGL_INDO_HARI_INI\"
						,TO_CHAR(TKGB.TKGB_TGL_SK, 'DD MONTH YYYY', 'nls_date_language = INDONESIAN') AS \"TGL_SK_TEXT\"
						,LEAD(TO_CHAR(TKGB.TKGB_TGL_SK, 'DD MONTH YYYY', 'nls_date_language = INDONESIAN')) OVER (
							PARTITION BY TKGB.MST_PEGAWAI_MPG_KODE ORDER BY TKGB.TKGB_TGL_TMT DESC
							) \"TGL_SK_TEXT_LAMA\"
						,MP.MPG_NIP AS \"NIP\"
						,RGP.RGPG_KEPANGKATAN AS \"PANGKAT\"
						,LEAD(RGP.RGPG_KEPANGKATAN) OVER (
							PARTITION BY TKGB.MST_PEGAWAI_MPG_KODE ORDER BY TKGB.TKGB_TGL_TMT DESC
							) \"PANGKAT_LAMA\"
						,RGP.RGPG_NAMA AS \"GOLONGAN_DAN_PANGKAT\"
						,LEAD(RGP.RGPG_NAMA) OVER (
							PARTITION BY TKGB.MST_PEGAWAI_MPG_KODE ORDER BY TKGB.TKGB_TGL_TMT DESC
							) \"GOLONGAN_DAN_PANGKAT_LAMA\"
						,".$selectJabatan."
						,".$selectJabatanLama."
						,TKGB.TKGB_GAJI_POKOK AS \"GAPOK\"
						,LEAD(TKGB_GAJI_POKOK) OVER (
							PARTITION BY TKGB.MST_PEGAWAI_MPG_KODE ORDER BY TKGB.TKGB_TGL_TMT DESC
							) \"GAPOK_LAMA\"
						,TKGB.TKGB_MASA_KERJA
						,LEAD(TKGB_MASA_KERJA) OVER (
							PARTITION BY TKGB.MST_PEGAWAI_MPG_KODE ORDER BY TKGB.TKGB_TGL_TMT DESC
							) \"TKGB_MASA_KERJA_LAMA\"
						,TO_CHAR(TKGB.TKGB_TGL_TMT, 'DD MONTH YYYY', 'nls_date_language = INDONESIAN') AS \"TGL_TMT\"
						,LEAD(TO_CHAR(TKGB.TKGB_TGL_TMT, 'DD MONTH YYYY', 'nls_date_language = INDONESIAN')) OVER (
						PARTITION BY TKGB.MST_PEGAWAI_MPG_KODE ORDER BY TKGB.TKGB_TGL_TMT DESC
						) \"TGL_TMT_LAMA\"
						FROM TRANS_KENAIKAN_GAJI_BERKALA TKGB
						LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TKGB.MST_PEGAWAI_MPG_KODE
						LEFT JOIN REF_GOLONGAN_PEGAWAI RGP ON RGP.RGPG_KODE = TKGB.REF_GOLONGAN_PEGAWAI_RGPG_KODE
						".$joinJabatan."
					)
					WHERE TKGB_ID = '".$transId."' AND ROWNUM = 1
					";
					//echo "<pre>"; var_dump($sql); die();
			$query = $this->db->query($sql);
			$data = $query->row_array();
    	}
    	if($data){
    		if($data['GAPOK'] != ''){
    			$data['GAPOK_FORMATTED'] = "Rp " . number_format($data['GAPOK'],2,',','.');
    		}
    		if($data['GAPOK_LAMA'] != ''){
    			$data['GAPOK_LAMA_FORMATTED'] = "Rp " . number_format($data['GAPOK_LAMA'],2,',','.');
    		}
    		$golongan = explode(' - ', $data['GOLONGAN_DAN_PANGKAT']);
    		$data['GOLONGAN'] = $golongan[0];
    		$intMasaKerja = intval($data['TKGB_MASA_KERJA']);
			if($intMasaKerja >= 12){
				$jumlahTahun  = floor($intMasaKerja / 12);
				$jumlahBulan = $intMasaKerja % 12;
			}
			else{
				$jumlahTahun = 0;
				$jumlahBulan = $intMasaKerja;
			}
			$data['TKGB_MASA_KERJA_TEXT'] = $jumlahTahun." tahun"." ".$jumlahBulan." bulan";
			$intMasaKerjaLama = intval($data['TKGB_MASA_KERJA_LAMA']);
			if($intMasaKerjaLama >= 12){
				$jumlahTahunLama  = floor($intMasaKerjaLama / 12);
				$jumlahBulanLama = $intMasaKerjaLama % 12;
			}
			else{
				$jumlahTahunLama = 0;
				$jumlahBulanLama = $intMasaKerjaLama;
			}
			$data['TKGB_MASA_KERJA_TEXT'] = $jumlahTahun." tahun"." ".$jumlahBulan." bulan";
			$data['TKGB_MASA_KERJA_LAMA_TEXT'] = $jumlahTahunLama." tahun"." ".$jumlahBulanLama." bulan";
			$data['GAPOK_BARU_TEXT'] = $this->terbilang($data['GAPOK']);

			$sql = "SELECT 
					MP.MPG_NIP AS \"NIP\"
					,MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS \"NAMA\" 
					FROM MST_PEGAWAI MP
					LEFT JOIN MST_UNIT MU ON MU.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
					WHERE MU.MSU_KODE = '0401'";
			$query = $this->db->query($sql);
			$dataKabagSDM = $query->row_array();
			if($dataKabagSDM){
				$data['NAMA_KEPALA_SDM'] = $dataKabagSDM['NAMA'];
				$data['NIP_KEPALA_SDM'] = $dataKabagSDM['NIP'];
			}
    	}
    	//echo "<pre>"; var_dump($data); die();
    	return $data;
    }
	function penyebut($nilai) {
	    $nilai = abs($nilai);
	    $huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
	    $temp = "";
	    if ($nilai < 12) {
	        $temp = " ". $huruf[$nilai];
	    } else if ($nilai <20) {
	        $temp = $this->penyebut($nilai - 10). " belas";
	    } else if ($nilai < 100) {
	        $temp = $this->penyebut($nilai/10)." puluh". $this->penyebut($nilai % 10);
	    } else if ($nilai < 200) {
	        $temp = " seratus" . $this->penyebut($nilai - 100);
	    } else if ($nilai < 1000) {
	        $temp = $this->penyebut($nilai/100) . " ratus" . $this->penyebut($nilai % 100);
	    } else if ($nilai < 2000) {
	        $temp = " seribu" . $this->penyebut($nilai - 1000);
	    } else if ($nilai < 1000000) {
	        $temp = $this->penyebut($nilai/1000) . " ribu" . $this->penyebut($nilai % 1000);
	    } else if ($nilai < 1000000000) {
	        $temp = $this->penyebut($nilai/1000000) . " juta" . $this->penyebut($nilai % 1000000);
	    } else if ($nilai < 1000000000000) {
	        $temp = $this->penyebut($nilai/1000000000) . " milyar" . $this->penyebut(fmod($nilai,1000000000));
	    } else if ($nilai < 1000000000000000) {
	        $temp = $this->penyebut($nilai/1000000000000) . " triliun" . $this->penyebut(fmod($nilai,1000000000000));
	    }     
	    return $temp;
	}
	 
	function terbilang($nilai) {
	    if($nilai<0) {
	        $hasil = "minus ". trim($this->penyebut($nilai));
	    } else {
	        $hasil = trim($this->penyebut($nilai));
	    }     
	    return $hasil;
	}

	public function isMedis($kodePegawai)
	{
		$sql = "SELECT * FROM(
					SELECT TK.MST_PEG_MPG_KODE, RJKTK.RJKTK_TIPE
					,ROW_NUMBER() OVER (PARTITION BY TK.MST_PEG_MPG_KODE ORDER BY TK.TKTK_TGL_AWAL DESC)  AS \"RN\"
					FROM TRANS_KETENAGAKERJAAN TK
					LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJKTK ON RJKTK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
					WHERE TK.MST_PEG_MPG_KODE = '".$kodePegawai."'
				)WHERE RN = 1";
		$query = $this->db->query($sql);
		$data = $query->row_array();
		$ret = FALSE;
		if($data){
			if($data['RJKTK_TIPE'] == '1'){
				$ret = TRUE;
			}
		}
		return $ret;
	}
	public function getVaksinCovid()
	{
		    	$sql = "SELECT 
						MPI_KODE AS VAL
						,MPI_NAMA AS TEXT 
						FROM MST_PRODUK_IMUNISASI WHERE MPI_KATEGORI_IMUNISASI = '3' AND MPI_ISAKTIF = '1'";
		    	$query = $this->db->query($sql);
		    	return $query;
	}
	public function getPenyakitKomorbid()
	{
		    	$sql = "SELECT 
						RJPK_KODE AS VAL
						,RJPK_NAMA AS TEXT 
						FROM REF_JENIS_PENYAKIT_KOMORBID WHERE RJPK_ISAKTIF = '1'";
		    	$query = $this->db->query($sql);
		    	return $query;
	}
	public function updateUploadFilePelatihan($id, $fileName)
	{
		$this->db->trans_begin();
		$this->db->set('DTTP_FILE_SERTIFIKAT', $fileName);
		$this->db->where('DTTP_ID', $id);
		$this->db->update('DET_TRANS_SURAT_TUGAS_PEG');
		if ($this->db->trans_status() === FALSE) {
		    $this->db->trans_rollback();
		    return FALSE;
		} else {
		    $this->db->trans_commit();
		    return TRUE;
		}
	}
	public function dbGetKategoriPenghargaan($params = array()) {
		$this->db->select('RKPENG_KODE, RKPENG_NAMA');
		$this->db->where('RKPENG_ISAKTIF', '1');
		$query = $this->db->get('REF_KATEGORI_PENGHARGAAN');

		return $query;
	}
	public function dbGetJenisPenghargaan($params = array()) {
	    $this->db->select('RJPENG_KODE AS "id", RJPENG_NAMA AS "text"');
	    $this->db->where('RJPENG_ISAKTIF', '1');
	    if (!empty($params['kodeKategori'])) {
		    $this->db->where_in('REF_KAT_PENG_RKPENG_KODE', $params['kodeKategori']);
	    }
	    $query = $this->db->get('REF_JENIS_PENGHARGAAN');

	    return $query;
	}


    public function getDropDownJenisPAK()
    {
    	$sql = "SELECT RJIP_KODE, RJIP_NAMA FROM REF_JENIS_INPUT_PAK ORDER BY RJIP_KODE";
    	$query = $this->db->query($sql);
    	$dataRG = $query->result_array();
    	$dataRGFinal = array();
    	foreach ($dataRG as $key => $value) {
    		$dataRGFinal[] = array('KODE'=>$value['RJIP_KODE'], 'NAMA'=> $value['RJIP_NAMA']);
    	}
    	return $dataRGFinal;
    }


	public function getFilePAKById($params)
	{
		$sql= "SELECT TPAKP_FILE AS \"FILE_PAK\", TRANS_PAK_PEGAWAI.* FROM TRANS_PAK_PEGAWAI WHERE TPAKP_ID = '".$params['transId']."'";
		$query = $this->db->query($sql);
		$x = $query->row_array();
		//var_dump($sql); die();
		return $x;
	}
	public function getDataHistoryPAK($kodePegawai)
	{
		$sql= "SELECT A.TPAKP_NO_SK AS noSk
		,A.TPAKP_ID AS idRow
		,A.TPAKP_FILE AS filePak
		,A.TPAKP_TOTAL_UNSUR_LAMA totalUnsurLama
		,A.TPAKP_TOTAL_UNSUR_BARU totalUnsurBaru
		,A.TPAKP_TOTAL_UNSUR_ALL totalUnsurAll
		,A.TPAKP_ISAKTIF isAktif
		,B.TRANS_KET_JENIS_INPUT AS KeteranganSebelum
		,B.DTPAKP_NILAI_UNSUR_LAMA AS unsurLamaSebelum
		,B.DTPAKP_NILAI_UNSUR_BARU AS unsurBaruSebelum
		,B.DTPAKP_NILAI_UNSUR_ALL AS allSebelum
		,C.TRANS_KET_JENIS_INPUT AS KeteranganUtama
		,C.DTPAKP_NILAI_UNSUR_LAMA AS unsurLamaUtama
		,C.DTPAKP_NILAI_UNSUR_BARU AS unsurBaruUtama
		,C.DTPAKP_NILAI_UNSUR_ALL AS allUtama
		,D.TRANS_KET_JENIS_INPUT AS KeteranganPenunjang
		,D.DTPAKP_NILAI_UNSUR_LAMA AS unsurLamaPenunjang
		,D.DTPAKP_NILAI_UNSUR_BARU AS unsurBaruPenunjang
		,D.DTPAKP_NILAI_UNSUR_ALL AS allPenunjang
		,CASE WHEN A.TPAKP_JABATAN_PENGESAH IS NOT NULL THEN A.TPAKP_JABATAN_PENGESAH ELSE E.RJJABS_NAMA END AS jabatan
		,E.RJJABS_KODE AS kodeJabatan
		,CASE WHEN A.TPAKP_NAMA_PENGESAH IS NOT NULL THEN A.TPAKP_NAMA_PENGESAH ELSE F.MPG_NAMA END AS pengesah
		,F.MPG_KODE AS kodePengesah
		,TO_CHAR(A.TPAKP_MASA_PENILAIAN_AWAL, 'DD-MM-YYYY') AS masaPenilaianAwal
		,TO_CHAR(A.TPAKP_MASA_PENILAIAN_AKHIR, 'DD-MM-YYYY') AS masaPenilaianAkhir
		,TO_CHAR(A.TPAKP_TGL_SK, 'DD-MM-YYYY') AS tglSk
		FROM TRANS_PAK_PEGAWAI A
		LEFT JOIN DET_TRANS_PAK_PEGAWAI B ON B.TRANS_PAK_PEGAWAI_TPAKP_ID = A.TPAKP_ID
		AND B.REF_JENIS_INPUT_PAK_RJIP_KODE = '1'
		LEFT JOIN DET_TRANS_PAK_PEGAWAI C ON C.TRANS_PAK_PEGAWAI_TPAKP_ID = A.TPAKP_ID
		AND C.REF_JENIS_INPUT_PAK_RJIP_KODE = '2'
		LEFT JOIN DET_TRANS_PAK_PEGAWAI D ON D.TRANS_PAK_PEGAWAI_TPAKP_ID = A.TPAKP_ID
		AND D.REF_JENIS_INPUT_PAK_RJIP_KODE = '3'
		LEFT JOIN REF_JENIS_JAB_STRUKTURAL E ON E.RJJABS_KODE = A.REF_JNS_JABSTRUK_RJJABS_KODE
		LEFT JOIN MST_PEGAWAI F ON F.MPG_KODE = A.MST_PEG_MPG_KODE_PENGESAH
		WHERE A.MST_PEGAWAI_MPG_KODE = '".$kodePegawai."'
		AND A.TPAKP_ISAKTIF = 1
		ORDER BY A.TPAKP_TGL_SK DESC
		";
		$query = $this->db->query($sql);
		$x = $query->result_array();
		//var_dump($sql); die();
		return $x;
	}

	public function editPAK($idRow)
	{
		$sql= "SELECT A.TPAKP_NO_SK AS noSk
		,A.TPAKP_ID AS idRow
		,A.TPAKP_FILE AS filePak
		,A.TPAKP_TOTAL_UNSUR_LAMA totalUnsurLama
		,A.TPAKP_TOTAL_UNSUR_BARU totalUnsurBaru
		,A.TPAKP_TOTAL_UNSUR_ALL totalUnsurAll
		,A.TPAKP_ISAKTIF isAktif
		,B.TRANS_KET_JENIS_INPUT AS KeteranganSebelum
		,B.DTPAKP_NILAI_UNSUR_LAMA AS unsurLamaSebelum
		,B.DTPAKP_NILAI_UNSUR_BARU AS unsurBaruSebelum
		,B.DTPAKP_NILAI_UNSUR_ALL AS allSebelum
		,C.TRANS_KET_JENIS_INPUT AS KeteranganUtama
		,C.DTPAKP_NILAI_UNSUR_LAMA AS unsurLamaUtama
		,C.DTPAKP_NILAI_UNSUR_BARU AS unsurBaruUtama
		,C.DTPAKP_NILAI_UNSUR_ALL AS allUtama
		,D.TRANS_KET_JENIS_INPUT AS KeteranganPenunjang
		,D.DTPAKP_NILAI_UNSUR_LAMA AS unsurLamaPenunjang
		,D.DTPAKP_NILAI_UNSUR_BARU AS unsurBaruPenunjang
		,D.DTPAKP_NILAI_UNSUR_ALL AS allPenunjang
		,CASE WHEN A.TPAKP_JABATAN_PENGESAH IS NOT NULL THEN A.TPAKP_JABATAN_PENGESAH ELSE E.RJJABS_NAMA END AS jabatan
		,E.RJJABS_KODE AS kodeJabatan
		,CASE WHEN A.TPAKP_NAMA_PENGESAH IS NOT NULL THEN A.TPAKP_NAMA_PENGESAH ELSE F.MPG_NAMA END AS pengesah
		,F.MPG_KODE AS kodePengesah
		,TO_CHAR(A.TPAKP_MASA_PENILAIAN_AWAL, 'DD-MM-YYYY') AS masaPenilaianAwal
		,TO_CHAR(A.TPAKP_MASA_PENILAIAN_AKHIR, 'DD-MM-YYYY') AS masaPenilaianAkhir
		,TO_CHAR(A.TPAKP_TGL_SK, 'DD-MM-YYYY') AS tglSk
		FROM TRANS_PAK_PEGAWAI A
		LEFT JOIN DET_TRANS_PAK_PEGAWAI B ON B.TRANS_PAK_PEGAWAI_TPAKP_ID = A.TPAKP_ID
		AND B.REF_JENIS_INPUT_PAK_RJIP_KODE = '1'
		LEFT JOIN DET_TRANS_PAK_PEGAWAI C ON C.TRANS_PAK_PEGAWAI_TPAKP_ID = A.TPAKP_ID
		AND C.REF_JENIS_INPUT_PAK_RJIP_KODE = '2'
		LEFT JOIN DET_TRANS_PAK_PEGAWAI D ON D.TRANS_PAK_PEGAWAI_TPAKP_ID = A.TPAKP_ID
		AND D.REF_JENIS_INPUT_PAK_RJIP_KODE = '3'
		LEFT JOIN REF_JENIS_JAB_STRUKTURAL E ON E.RJJABS_KODE = A.REF_JNS_JABSTRUK_RJJABS_KODE
		LEFT JOIN MST_PEGAWAI F ON F.MPG_KODE = A.MST_PEG_MPG_KODE_PENGESAH
		WHERE A.TPAKP_ID = '".$idRow."'
		ORDER BY A.TPAKP_TGL_SK DESC
		";
		$query = $this->db->query($sql);
		$x = $query->result_array();
		//var_dump($sql); die();
		return $x;
	}

	public function simpanPAK($data)
	{
		$this->db->trans_start();
		$data['unsurBaruPAKPenunjang'] = !empty($data['unsurBaruPAKPenunjang']) ? str_replace(",", ".", $data['unsurBaruPAKPenunjang']) : '0';
		$data['unsurBaruPAKUtama'] = !empty($data['unsurBaruPAKUtama']) ? str_replace(",", ".", $data['unsurBaruPAKUtama']) : '0';
		// $data['unsurBaruPAKSebelumnya'] = !empty($data['unsurBaruPAKSebelumnya']) ? str_replace(",", ".", $data['unsurBaruPAKSebelumnya']) : '0';
		$data['unsurLamaPAKPenunjang'] = !empty($data['unsurLamaPAKPenunjang']) ? str_replace(",", ".", $data['unsurLamaPAKPenunjang']) : '0';
		$data['unsurLamaPAKUtama'] = !empty($data['unsurLamaPAKUtama']) ? str_replace(",", ".", $data['unsurLamaPAKUtama']) : '0';
		// $data['unsurLamaPAKSebelumnya'] = !empty($data['unsurLamaPAKSebelumnya']) ? str_replace(",", ".", $data['unsurLamaPAKSebelumnya']) : '0';
		$TPAKP_TOTAL_UNSUR_LAMA = !empty($data['TPAKP_TOTAL_UNSUR_LAMA']) ? str_replace(",", ".", $data['TPAKP_TOTAL_UNSUR_LAMA']) : '0';
		$TPAKP_TOTAL_UNSUR_BARU = !empty($data['TPAKP_TOTAL_UNSUR_BARU']) ? str_replace(",", ".", $data['TPAKP_TOTAL_UNSUR_BARU']) : '0';
		$TPAKP_TOTAL_UNSUR_ALL = $TPAKP_TOTAL_UNSUR_LAMA+$TPAKP_TOTAL_UNSUR_BARU;

		// $dataSebelum = array('jenisInput' =>1,'unsurBaruPAK' => $data['unsurBaruPAKSebelumnya'], 'unsurLamaPAK'=>$data['unsurLamaPAKSebelumnya'], 'keteranganPAK'=>$data['keteranganPAKSebelumnya']);
		$dataUtama = array('jenisInput' =>2,'unsurBaruPAK' => $data['unsurBaruPAKUtama'], 'unsurLamaPAK'=>$data['unsurLamaPAKUtama'], 'keteranganPAK'=>$data['keteranganPAKUtama']);
		$dataPenunjang = array('jenisInput' =>3,'unsurBaruPAK' => $data['unsurBaruPAKPenunjang'], 'unsurLamaPAK'=>$data['unsurLamaPAKPenunjang'], 'keteranganPAK'=>$data['keteranganPAKPenunjang']);

		if($data['namaPejabatPenugasan']){


			$this->db->set('TPAKP_NAMA_PENGESAH','');
			$this->db->set('TPAKP_JABATAN_PENGESAH','');	

			$this->db->set('MST_PEG_MPG_KODE_PENGESAH',$data['namaPejabatPenugasan']);
			$this->db->set('REF_JNS_JABSTRUK_RJJABS_KODE',$data['jabatanPenugasan']);
		}
		else{
			$this->db->set('TPAKP_NAMA_PENGESAH',$data['inputNamaPejabatPAKLuar']);
			$this->db->set('TPAKP_JABATAN_PENGESAH',$data['jabatanPenugasanLuar']);	

			$this->db->set('MST_PEG_MPG_KODE_PENGESAH','');
			$this->db->set('REF_JNS_JABSTRUK_RJJABS_KODE','');

		}

		$this->db->set('MST_PEGAWAI_MPG_KODE',$data['kodePegawai']);
		$this->db->set('TPAKP_NO_SK',$data['noSkPAK']);
		$this->db->set('TPAKP_MASA_PENILAIAN_AWAL',"TO_DATE('".$data['tglPenilaianAwalPAK']."', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TPAKP_MASA_PENILAIAN_AKHIR',"TO_DATE('".$data['tglPenilaianAkhirPAK']."', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TPAKP_TGL_SK',"TO_DATE('".$data['tglSkPAK']."', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TPAKP_TOTAL_UNSUR_LAMA',$TPAKP_TOTAL_UNSUR_LAMA);
		$this->db->set('TPAKP_TOTAL_UNSUR_BARU',$TPAKP_TOTAL_UNSUR_BARU);
		$this->db->set('TPAKP_TOTAL_UNSUR_ALL',$TPAKP_TOTAL_UNSUR_ALL);


		if(isset($data['namaFile'])){
			$this->db->set('TPAKP_FILE',$data['namaFile']);
		}

		$this->db->set('TPAKP_LASTUPDATE',"SYSDATE", FALSE);
		$this->db->set('TPAKP_USERUPDATE',$this->session->userdata('userid'));
		if($data['idTransPAK'] == ''){
			$nextValSc = $this->ora_get_sequence('SC_TRANS_PAK');
			$this->db->set('TPAKP_ID', $nextValSc);
			$this->db->set('TPAKP_INSERTDATE',"SYSDATE", FALSE);
			$this->db->set('TPAKP_USERINSERT',$this->session->userdata('userid'));
			$this->db->insert('TRANS_PAK_PEGAWAI');
			$this->simpanDetPAK($nextValSc, $dataUtama, 1);
			$this->simpanDetPAK($nextValSc, $dataPenunjang, 1);
			// $this->simpanDetPAK($nextValSc, $dataSebelum, 1);
		}
		else{
			$this->db->where('TPAKP_ID', $data['idTransPAK']);	
			$this->db->update('TRANS_PAK_PEGAWAI');
			$wewewew = $this->menonaktifkanDetAK($data['idTransPAK']);
			if($wewewew){
				$this->simpanDetPAK($data['idTransPAK'], $dataUtama, 1);
				$this->simpanDetPAK($data['idTransPAK'], $dataPenunjang, 1);
				// $this->simpanDetPAK($data['idTransPAK'], $dataSebelum, 1);
			}
		}
		$this->db->trans_complete();
		if($this->db->trans_status()){
			$this->db->trans_commit();
			return TRUE;
		}
		else{
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	public function simpanDetPAK($nextvalSc, $data, $x)
	{
		$DTPAKP_NILAI_UNSUR_ALL = $data['unsurLamaPAK']+$data['unsurBaruPAK'];

		$this->db->set('DTPAKP_NILAI_UNSUR_LAMA',$data['unsurLamaPAK']);
		$this->db->set('DTPAKP_NILAI_UNSUR_BARU',$data['unsurBaruPAK']);
		$this->db->set('DTPAKP_NILAI_UNSUR_ALL',$DTPAKP_NILAI_UNSUR_ALL);
		$this->db->set('TRANS_KET_JENIS_INPUT',$data['keteranganPAK']);
		$this->db->set('REF_JENIS_INPUT_PAK_RJIP_KODE',$data['jenisInput']);
		$this->db->set('TRANS_PAK_PEGAWAI_TPAKP_ID',$nextvalSc);

		$this->db->set('DTPAKP_LASTUPDATE',"SYSDATE", FALSE);
		$this->db->set('DTPAKP_USERUPDATE', $this->session->userdata('userid'));
		if($x==1){
			$urutan = $this->ora_get_sequence('SC_TRANS_PAK');
			$this->db->set('DTPAKP_ID', $urutan);
			$this->db->set('DTPAKP_INSERTDATE',"SYSDATE", FALSE);
			$this->db->set('DTPAKP_USERINSERT', $this->session->userdata('userid'));
			$this->db->insert('DET_TRANS_PAK_PEGAWAI');
		}
		else{
			$this->db->where('TRANS_PAK_PEGAWAI_TPAKP_ID', $nextvalSc);	
			$this->db->update('DET_TRANS_PAK_PEGAWAI');
		}
	}

    public function menonaktifkanPAK($transId)
    {
    	$return = FALSE;
    	if($transId != ''){
	    	$this->db->set('TPAKP_ISAKTIF', '0');
	    	$this->db->where('TPAKP_ID',$transId);
	    	$this->db->update('TRANS_PAK_PEGAWAI');
	    	$return = $this->db->affected_rows() > 0;
    	}
    	return $return;
    }

    public function menonaktifkanDetAK($transId)
    {
    	$return = FALSE;
    	$this->db->trans_start();
    	if($transId != ''){
    		$this->db->where('TRANS_PAK_PEGAWAI_TPAKP_ID', $transId);
    		$this->db->delete('DET_TRANS_PAK_PEGAWAI');
    		$return = $this->db->affected_rows() > 0;
    	}
		$this->db->trans_complete();
		if($this->db->trans_status()){
			$this->db->trans_commit();
			return TRUE;
		}
		else{
			$this->db->trans_rollback();
			return FALSE;
		}

    }
	public function cekNotifDoubleBeririsanspkspkk()
	{
		$sql = "
			SELECT * FROM(
				SELECT 	t1.MST_PEG_MPG_KODE AS KODE_PEGAWAI
				,MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS NAMA 
				,MP.MPG_NIP AS NIP
				FROM TRANS_KETENAGAKERJAAN t1
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = t1.MST_PEG_MPG_KODE
				INNER JOIN TRANS_KETENAGAKERJAAN t2 ON 
				t1.MST_PEG_MPG_KODE = t2.MST_PEG_MPG_KODE 
				AND
				t1.REF_JNS_TNGKRJ_RJKTK_KODE = t2.REF_JNS_TNGKRJ_RJKTK_KODE
				AND 
				(
				(t1.TKTK_TGL_AWAL > t2.TKTK_TGL_AWAL and t1.TKTK_TGL_AWAL < t2.TKTK_TGL_AKHIR)
				    OR (t1.TKTK_TGL_AWAL < t2.TKTK_TGL_AWAL AND t1.TKTK_TGL_AKHIR > t2.TKTK_TGL_AWAL)
				)
				AND t1.TKTK_TGL_AKHIR > SYSDATE
				AND t2.TKTK_TGL_AKHIR > SYSDATE
				WHERE t1.TKTK_ISAKTIF = '1' 
				AND t2.TKTK_ISAKTIF = '1'
				AND MP.MPG_ISAKTIF = '1' 
				ORDER BY MP.MPG_NAMA
			)
			GROUP BY KODE_PEGAWAI, NAMA, NIP
		";
		$query = $this->db->query($sql);
		$result = $query->result_array();

		return $result;
	}
	public function cekNotifDoubleBeririsanKenaikanPangkat()
	{
		$sql = "SELECT * FROM(
				SELECT 		
				T2.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
				,MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS NAMA 
				,MP.MPG_NIP AS NIP 
				FROM TRANS_GOLONGAN_PEGAWAI T1
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = T1.MST_PEGAWAI_MPG_KODE
				INNER JOIN TRANS_GOLONGAN_PEGAWAI T2 ON T1.MST_PEGAWAI_MPG_KODE = T2.MST_PEGAWAI_MPG_KODE
				AND 
				(
					(T1.TGP_TGL_SKMULAI > T2.TGP_TGL_SKMULAI AND T1.TGP_TGL_SKMULAI < ADD_MONTHS(T2.TGP_TGL_SKMULAI, NVL(T2.TGP_MASA_JABATAN,0)))
					OR
					(T1.TGP_TGL_SKMULAI < T2.TGP_TGL_SKMULAI AND ADD_MONTHS(T1.TGP_TGL_SKMULAI, NVL(T1.TGP_MASA_JABATAN,0)) > T2.TGP_TGL_SKMULAI)
				)
				WHERE 
				MP.MPG_ISAKTIF = '1'
				AND T1.TGP_ISAKTIF = '1'
				AND T2.TGP_ISAKTIF = '1'
				OR 
				(
				T1.TGP_ID != t2.TGP_ID AND T1.REF_GOLONGAN_PEGAWAI_RGPG_KODE = T2.REF_GOLONGAN_PEGAWAI_RGPG_KODE
				AND T1.TGP_ISAKTIF = '1'
				AND T2.TGP_ISAKTIF = '1'
				)
				ORDER BY MP.MPG_NAMA
				)
				GROUP BY KODE_PEGAWAI, NAMA, NIP";
		$query = $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}
	public function cekNotifDoubleBeririsanSipSik()
	{
		$sql = "SELECT * FROM(
		SELECT 
		TSD2.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
		,MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS NAMA 
		,MP.MPG_NIP AS NIP
		FROM TRANS_SIP_DOKTER TSD
		LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TSD.MST_PEGAWAI_MPG_KODE
		INNER JOIN TRANS_SIP_DOKTER TSD2 ON TSD.MST_PEGAWAI_MPG_KODE = TSD2.MST_PEGAWAI_MPG_KODE
		AND 
						(
							(TSD.TSD_TGL_AWAL > TSD2.TSD_TGL_AWAL AND TSD.TSD_TGL_AWAL < TSD2.TSD_TGL_AKHIR)
							OR
							(TSD.TSD_TGL_AWAL < TSD2.TSD_TGL_AWAL AND TSD.TSD_TGL_AKHIR > TSD2.TSD_TGL_AWAL)
						)
		WHERE MP.MPG_ISAKTIF = '1'
						AND TSD.TSD_IS_AKTIF = '1'
						AND TSD2.TSD_IS_AKTIF = '1'
						AND TSD.TSD_TGL_AKHIR > SYSDATE
						AND TSD2.TSD_TGL_AKHIR > SYSDATE
		ORDER BY MP.MPG_NAMA
		)
		GROUP BY KODE_PEGAWAI, NAMA, NIP
		";
		$query = $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}
	public function cekNotifDoubleBeririsanStr()
	{
		$sql = "SELECT * FROM(
				SELECT 
				TSTR2.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
				,MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS NAMA 
				,MP.MPG_NIP AS NIP
				FROM TRANS_STR_PEGAWAI TSTR
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TSTR.MST_PEGAWAI_MPG_KODE
				INNER JOIN TRANS_STR_PEGAWAI TSTR2 ON TSTR.MST_PEGAWAI_MPG_KODE = TSTR2.MST_PEGAWAI_MPG_KODE
				AND 
								(
									(TSTR.TSTRP_TGL_AWAL > TSTR2.TSTRP_TGL_AWAL AND TSTR.TSTRP_TGL_AWAL < TSTR2.TSTRP_TGL_AKHIR)
									OR
									(TSTR.TSTRP_TGL_AWAL < TSTR2.TSTRP_TGL_AWAL AND TSTR.TSTRP_TGL_AKHIR > TSTR2.TSTRP_TGL_AWAL)
								)
				WHERE MP.MPG_ISAKTIF = '1'
								AND TSTR.TSTRP_IS_AKTIF = '1'
								AND TSTR2.TSTRP_IS_AKTIF = '1'
								AND TSTR.TSTRP_TGL_AKHIR > SYSDATE
								AND TSTR2.TSTRP_TGL_AKHIR > SYSDATE
				ORDER BY MP.MPG_NAMA
				)
				GROUP BY KODE_PEGAWAI, NAMA, NIP
				";
		$query = $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}
	public function nonaktifkanAllSip($params = array()) {
		$kodePegawai = trim($params['kodePegawai']);
		$userId = $this->session->userdata("userid");

		$this->db->set("TSD.TSD_IS_AKTIF", "0");
		$this->db->set("TSD.TSD_LASTUPDATE", "SYSDATE", FALSE);
		$this->db->set("TSD.TSD_USERUPDATE", $userId);
		$this->db->where("TSD.MST_PEGAWAI_MPG_KODE", $kodePegawai);
		$update = $this->db->update("TRANS_SIP_DOKTER TSD");

		return $update;
	}

	public function getHasilPemeriksaan($param) {
		$clause = '';
		$where = array("THPP.THPP_JENIS = '2'");
		if (!empty($param['kodePegawai'])) {
			$kodePegawai = $param['kodePegawai'];
			$where[] = "THPP.MST_PEGAWAI_MPG_KODE = '" . $kodePegawai . "'";
		}
		if (!empty($param['idHasilPemeriksaanPegawai']) AND $param['idHasilPemeriksaanPegawai'] != '') {
			$thppId = $param['idHasilPemeriksaanPegawai'];
			$where[] = "THPP.THPP_ID = '" . $thppId . "'";
		}
		$clause = 'WHERE ' . implode(' AND ', $where);

		$query = $this->db->query("
			SELECT
				THPP.THPP_ID \"thppId\",
				THPP.MST_PEGAWAI_MPG_KODE \"kodePegawai\",
				THPP.THPP_JENIS \"jenisPemeriksaanKode\",
				CASE
					WHEN THPP.THPP_JENIS = '1' THEN 'Pemeriksaan Kesehatan'
					WHEN THPP.THPP_JENIS = '2' THEN 'Psikotes'
				END AS \"jenisPemeriksaanNama\",
				to_char(THPP.THPP_TANGGAL,'DD-MM-YYYY') \"tanggalPemeriksaan\",
				THPP.THPP_FILE \"namaFile\"
			FROM TRANS_HASIL_PEMERIKSAAN_PEG THPP
			$clause
			ORDER BY THPP.THPP_TANGGAL DESC
		");
		if (!empty($param['idHasilPemeriksaanPegawai']) AND $param['idHasilPemeriksaanPegawai'] != '') {
			return $query->row_array();
		} else {
			return $query->result_array();
		}
	}

	public function getPemeriksaanKesehatan($kodePegawai)
	{
		$sql = "SELECT *
		FROM
		(
			SELECT
				to_char(TKPAS.TKPAS_ID) ID_KUNJUNGAN,
				MPG.MPG_KODE,
				MPG.MPG_NAMA,
				TKPAS.TKPAS_NOMR NORM,
				to_char(TKPAS.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI') TGL_KUNJUNGAN,
				to_char(TKPAS.TKPAS_TGL_REG, 'YYYY-MM-DD HH24:MI') TGL_KUNJUNGAN_SORT,
				CASE WHEN TKPAS.REF_JENIS_PELAYANAN_RJPLY_KODE = '02' THEN MSR.MSR_NAMA ELSE MUI.MINS_NAMA END POLI,
				'RS' RS,
				TTKPP.TTKPP_ID ID_TELAAH,
				MPG_TELAAH.MPG_NAMA NAMA_TELAAH,
				to_char(TTKPP.TTKPP_TANGGAL_TELAAH, 'DD-MM-YYYY HH24:MI') TANGGAL_TELAAH
			FROM TRANS_KUNJ_PASIEN TKPAS
			JOIN MST_PEGAWAI MPG ON MPG.MPG_NORM = TKPAS.TKPAS_NOMR
			LEFT JOIN (
				SELECT
					SUB_TUP.MST_PEGAWAI_MPG_KODE MPG_KODE,
					SUB_TUP.MST_UNIT_MSU_KODE MSU_KODE,
					row_number() over (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
				FROM TRANS_UNIT_PEGAWAI SUB_TUP
				WHERE SUB_TUP.TUP_ISAKTIF = '1'
					AND SUB_TUP.TUP_TGL_SKMULAI < SYSDATE
					AND (SUB_TUP.TUP_TGL_SKAKHIR > SYSDATE OR SUB_TUP.TUP_TGL_SKAKHIR IS NULL)
			) TUP ON TUP.MPG_KODE = MPG.MPG_KODE AND TUP.RN = 1
			LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MSU_KODE
			LEFT JOIN (
				SELECT
					SUB_TRRWT.TRANS_KUNJ_PASIEN_TKPAS_ID TKPAS_ID,
					SUB_TRRWT.MST_RUANG_MSR_KODE MSR_KODE,
					row_number() over (PARTITION BY SUB_TRRWT.TRANS_KUNJ_PASIEN_TKPAS_ID ORDER BY SUB_TRRWT.TRRWT_TGL_MASUK DESC) RN
				FROM TRANS_RUANG_RAWAT SUB_TRRWT
				WHERE NOT SUB_TRRWT.TRRWT_ISBATAL = '1'
			) TRRWT ON TRRWT.TKPAS_ID = TKPAS.TKPAS_ID AND TRRWT.RN = 1
			LEFT JOIN MST_RUANG MSR ON MSR.MSR_KODE = TRRWT.MSR_KODE
			JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKPAS.MST_UNIT_INSTALASI_MINS_KODE
			LEFT JOIN TRANS_TELAAH_KES_PEG_K3 TTKPP ON TTKPP.TTKPP_ID_DATA = to_char(TKPAS.TKPAS_ID) AND nvl(TTKPP.TTKPP_IS_DATA_LUAR_RS, '0') = '0' AND TTKPP.TTKPP_IS_BATAL = '0'
			LEFT JOIN MST_PEGAWAI MPG_TELAAH ON MPG_TELAAH.MPG_KODE = TTKPP.MST_PEGAWAI_MPG_KODE
			WHERE TKPAS.TKPAS_ID = TKPAS.TKPAS_ID_UTAMA
				AND NOT TKPAS.TKPAS_ISBATAL = '1'
				AND MPG.MPG_KODE = '$kodePegawai'
			UNION ALL
			SELECT
				TDKLRSP.TDKLRSP_ID ID_KUNJUNGAN,
				TDKLRSP.MST_PEGAWAI_MPG_KODE MPG_KODE,
				MPG.MPG_NAMA,
				MPG.MPG_NORM NORM,
				to_char(TDKLRSP.TDKLRSP_TANGGAL_PERIKSA, 'DD-MM-YYYY HH24:MI') TGL_KUNJUNGAN,
				to_char(TDKLRSP.TDKLRSP_TANGGAL_PERIKSA, 'YYYY-MM-DD HH24:MI') TGL_KUNJUNGAN_SORT,
				TDKLRSP.TDKLRSP_POLI_PERIKSA POLI,
				'LUAR' RS,
				TTKPP.TTKPP_ID ID_TELAAH,
				MPG_TELAAH.MPG_NAMA NAMA_TELAAH,
				to_char(TTKPP.TTKPP_TANGGAL_TELAAH, 'DD-MM-YYYY HH24:MI') TANGGAL_TELAAH
			FROM TRANS_DATA_KES_LUAR_RS_PEG TDKLRSP
			JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TDKLRSP.MST_PEGAWAI_MPG_KODE 
			LEFT JOIN (
				SELECT
					SUB_TUP.MST_PEGAWAI_MPG_KODE MPG_KODE,
					SUB_TUP.MST_UNIT_MSU_KODE MSU_KODE,
					row_number() over (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
				FROM TRANS_UNIT_PEGAWAI SUB_TUP
				WHERE SUB_TUP.TUP_ISAKTIF = '1'
					AND SUB_TUP.TUP_TGL_SKMULAI < SYSDATE
					AND (SUB_TUP.TUP_TGL_SKAKHIR > SYSDATE OR SUB_TUP.TUP_TGL_SKAKHIR IS NULL)
			) TUP ON TUP.MPG_KODE = MPG.MPG_KODE AND TUP.RN = 1
			LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MSU_KODE
			LEFT JOIN TRANS_TELAAH_KES_PEG_K3 TTKPP ON TTKPP.TTKPP_ID_DATA = TDKLRSP.TDKLRSP_ID AND TTKPP.TTKPP_IS_DATA_LUAR_RS = '1' AND TTKPP.TTKPP_IS_BATAL = '0'
			LEFT JOIN MST_PEGAWAI MPG_TELAAH ON MPG_TELAAH.MPG_KODE = TTKPP.MST_PEGAWAI_MPG_KODE
			WHERE NOT TDKLRSP.TDKLRSP_IS_BATAL = '1'
				AND MPG.MPG_KODE = '$kodePegawai'
		) TBL
		ORDER BY TBL.TGL_KUNJUNGAN_SORT DESC";
		$query = $this->db->query($sql);

		return $query->result_array();
	}
	
	public function getAnamneseRangkumanPemeriksaanKesehatan($id)
	{
		$sql = "SELECT
		TEAD.TEAD_ALASAN_KELUHAN AS KELUHAN_UTAMA
		,TEAD.TEAD_ALASAN_KELUHAN_PERAWAT AS KELUHAN_PERAWAT
		,MDP.MDPLY_NAMA AS NAMA_DIVISI
		,TRIM(MP_DOKTER.MPG_GELAR_DEPAN||' '||UPPER(MP_DOKTER.MPG_NAMA)||' '||MP_DOKTER.MPG_GELAR_BELAKANG) AS NAMA_DOKTER_LKP
		FROM MST_PEGAWAI MP
		LEFT JOIN TRANS_CARA_BAYAR TCB ON TCB.TCBYR_NOMR = MP.MPG_NORM
			AND TCB.REF_CR_BYR_RCB_KODE = '05.74.01'
		LEFT JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_NOREG = TCB.TCBYR_NOREG
		LEFT JOIN TRANS_MR_PEMERIKSAAN_AWAL TMPA ON TMPA.TRANS_KUNJ_PASIEN_TKPAS_ID = TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
		LEFT JOIN MST_UNIT_INSTALASI MUI ON TPP.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE
		LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
		LEFT JOIN TRANS_EMR_ANAMNESE_DOKTER TEAD ON TEAD.TRANS_KUNJ_PAS_TKPAS_ID = TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
		LEFT JOIN TRANS_DIVISI_PASIEN TDP ON TDP.TDP_ID = TEAD.TRANS_DIVISI_PASIEN_TDP_ID AND NVL(TDP.TDP_IS_BATAL, '0') = '0'
		LEFT JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = TDP.MST_DIV_PLY_MDPLY_KODE
		LEFT JOIN MST_PEGAWAI MP_DOKTER ON MP_DOKTER.MPG_KODE = TDP.MST_PEGAWAI_MPG_KODE 
		WHERE
			TEAD.TRANS_KUNJ_PAS_TKPAS_ID = '".$id."'
		ORDER BY TCB.TCBYR_TGL_AWAL DESC";
		$result = $this->db->query($sql);
		return $result->row_array();
	}
	public function getVitalSignRangkumanPemeriksaanKesehatan($id)
	{
		$query = $this->db->query("
			SELECT TMPA.TPAWAL_TD AS TEKANAN_DARAH
				,TMPA.TPAWAL_NADI AS FREKUENSI_NADI
				,TMPA.TPAWAL_SUHU AS SUHU
				,TMPA.TPAWAL_RESPIRASI AS RESPIRASI
				,TMPA.TPAWAL_SPO2 AS SPO2
				,TMPA.TPAWAL_KESADARAN AS KESADARAN
				,CASE 
					WHEN TMPA.TPAWAL_IS_NYERI = '1'
						THEN 'Nyeri'
					ELSE 'Tidak'
					END STATUS_NYERI
				,CASE 
					WHEN TMPA.TPAWAL_SKOR_NYERI >= 7
						THEN 'Nyeri Berat'
					WHEN TMPA.TPAWAL_SKOR_NYERI >= 4
						THEN 'Nyeri Sedang'
					WHEN TMPA.TPAWAL_SKOR_NYERI >= 1
						THEN 'Nyeri Ringan'
					ELSE 'Tidak Nyeri'
					END SKOR_NYERI
				,TMPA.TPAWAL_BB AS BERAT_BADAN
				,TMPA.TPAWAL_TB AS TINGGI_BADAN
				,TMPA.TPAWAL_IMT AS IMT
				,TMPA.TPAWAL_LPB AS LPB
			FROM TRANS_MR_PEMERIKSAAN_AWAL TMPA
			WHERE TMPA.TRANS_KUNJ_PASIEN_TKPAS_ID = '".$id."'
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}
	public function getHasilLabRangkumanPemeriksaanKesehatan($id)
	{
		$this->db->select('TEOD.TEOD_ID AS KODE_TRANSAKSI', FALSE);
		$this->db->select('TEOD.TRANS_KUNJ_PAS_TKPAS_ID AS KODE_KUNJUNGAN', FALSE);
		$this->db->select('TEOD.TEOD_NOREG AS NOREG', FALSE);
		$this->db->select('TEOD.TEOD_NOMR AS NORM', FALSE);
		$this->db->select('TEOD.TEOD_GAMBAR AS GAMBAR', FALSE);
		$this->db->select('TEOD.TEOD_PEMERIKSAAN_FISIK AS PEMERIKSAAN_FISIK', FALSE);
		$this->db->select('TEOD.TEOD_HASIL_LAB AS HASIL_LAB', FALSE);
		$this->db->select('TEOD.TEOD_HASIL_RADIOLOGI AS HASIL_RADIOLOGI', FALSE);
		$this->db->select('TEOD.TEOD_PATOLOGI_ANATOMI AS PATALOGI_ANATOMI', FALSE);
		$this->db->select('TEOD.TEOD_PENUNJANG_LAIN AS PENUNJANG_LAIN', FALSE);
		$this->db->select('NVL(TEOD.TEOD_USERUPDATE, TEOD.TEOD_USERINSERT) AS USER_ID', FALSE);
		$this->db->select('TEOD.TRANS_DIVISI_PASIEN_TDP_ID AS KODE_TRANS_DIVISI', FALSE);
		$this->db->select('TDP.MST_DIV_PLY_MDPLY_KODE AS KODE_DIVISI', FALSE);
		$this->db->select('TDP.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI', FALSE);
		$this->db->select('MPG.MPG_NAMA AS NAMA_PEGAWAI', FALSE);
		$this->db->select('TRIM(MPG.MPG_GELAR_DEPAN||\' \'||MPG.MPG_NAMA||\' \'||MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_LKP', FALSE);
		$this->db->select('MDP.MDPLY_NAMA AS NAMA_DIVISI', FALSE);
		$this->db->select('TEOD.TEOD_STATUS_INTERNUS AS STATUS_INTERNUS', FALSE);
		$this->db->select('TEOD.TEOD_STATUS_NEUROLOGI AS STATUS_NEUROLOGI', FALSE);
		$this->db->select('TO_CHAR(TDP.TDP_TANGGAL_DIRUJUK, \'DD-MM-YYYY HH24:MI:SS\') AS TGL_DIRUJUK', FALSE);

		$this->db->from("TRANS_EMR_OBYEKTIF_DOKTER TEOD");
		$this->db->join("TRANS_DIVISI_PASIEN TDP", "TDP.TDP_ID = TEOD.TRANS_DIVISI_PASIEN_TDP_ID AND NVL(TDP.TDP_IS_BATAL, '0') = '0'", "LEFT");
		$this->db->join("MST_DIVISI_PELAYANAN MDP", "MDP.MDPLY_KODE = TDP.MST_DIV_PLY_MDPLY_KODE", "LEFT");
		$this->db->join("MST_PEGAWAI MPG", "MPG.MPG_KODE = TDP.MST_PEGAWAI_MPG_KODE", "LEFT");
		$this->db->where("TEOD.TRANS_KUNJ_PAS_TKPAS_ID", $id);

		$this->db->order_by("TDP.TDP_ID", "ASC");

		$res = $this->db->get();

		if ($res->num_rows() > 0) {
			return $res;
		} else {
			return FALSE;
		}
	}

	public function getDonorDarahPegawai($params)
	{
		$kodePegawai = $params['kodePegawai'];

		//SUBQUERY JOIN
		$this->db->select('TPLD.TPLD_TGL_PENERIMAAN AS TGL_DONOR');
		$this->db->select('TRANS_MED_CHECKUP_TMCP_ID');
		$this->db->select("ROW_NUMBER() OVER (PARTITION BY TRANS_MED_CHECKUP_TMCP_ID ORDER BY TPLD_ID DESC
						) RN",FALSE);
		$this->db->from('TRANS_PENERIMAAN_LABU_DARAH TPLD');
		$TPLD = $this->db->get_compiled_select();
		//SUBQUERY JOIN

		$this->db->select('MP.MPG_JK AS JENIS_KELAMIN');
		$this->db->select("TO_CHAR(TPLD.TGL_DONOR, 'DD MONTH YYYY', 'nls_date_language = INDONESIAN') AS TGL_DONOR", FALSE);
		$this->db->select("TO_CHAR(TPLD.TGL_DONOR, 'YYYY-MM-DD') AS TGL_DONOR_YMD", FALSE);
		$this->db->select("CEIL( TPLD.TGL_DONOR - (LEAD(TPLD.TGL_DONOR, 1) OVER (ORDER BY TPLD.TGL_DONOR DESC)) ) AS SELISIH_HARI");
		$this->db->select("TMCP.TMCP_JENIS_DONOR AS JENIS_DONOR");
		$this->db->select("CASE 
							WHEN TMCP.TMCP_JENIS_DONOR = '1' THEN 'SUKARELA'
							WHEN TMCP.TMCP_JENIS_DONOR = '2' THEN 'PENGGANTI'
							END
							AS JENIS_DONOR_TEXT");
		$this->db->join("MST_PENDONOR_DARAH MPD", "MPD.MPD_NOIDENT = MP.MPG_NOKTP", 'INNER');
		$this->db->join("TRANS_MED_CHECK_PENDONOR TMCP", "TMCP.MST_PEND_DRH_MPD_NO_KARTU = MPD.MPD_NO_KARTU", 'INNER');
		$this->db->join("(".$TPLD.") TPLD","TPLD.TRANS_MED_CHECKUP_TMCP_ID = TMCP.TMCP_ID AND TPLD.RN = 1 AND TMCP.TMCP_STATUS_DITERIMA_LABU = '1'",'INNER');
		$this->db->where("MP.MPG_KODE", $kodePegawai);
		$this->db->order_by("TPLD.TGL_DONOR DESC");
		$query = $this->db->get("MST_PEGAWAI MP");
// $x = $this->db->last_query(); pr($x); die();
		return $query->result_array();
	}

	public function getJmlDonorSukarelaPegawai($params)
	{
		$kodePegawai = $params['kodePegawai'];

		//SUBQUERY JOIN
		$this->db->select('TPLD.TPLD_TGL_PENERIMAAN AS TGL_DONOR');
		$this->db->select('TRANS_MED_CHECKUP_TMCP_ID');
		$this->db->select("ROW_NUMBER() OVER (PARTITION BY TRANS_MED_CHECKUP_TMCP_ID ORDER BY TPLD_ID DESC
						) RN",FALSE);
		$this->db->from('TRANS_PENERIMAAN_LABU_DARAH TPLD');
		$TPLD = $this->db->get_compiled_select();
		//SUBQUERY JOIN

		//SUBQUERY JOIN		
		$this->db->select("TO_CHAR(TPLD.TGL_DONOR, 'DD MONTH YYYY', 'nls_date_language = INDONESIAN') AS TGL_DONOR", FALSE);
		$this->db->select("CEIL( TPLD.TGL_DONOR - (LEAD(TPLD.TGL_DONOR, 1) OVER (ORDER BY TPLD.TGL_DONOR DESC)) ) AS SELISIH_HARI");
		$this->db->select("TMCP.TMCP_JENIS_DONOR AS JENIS_DONOR");
		$this->db->select("CASE 
							WHEN TMCP.TMCP_JENIS_DONOR = '1' THEN 'SUKARELA'
							WHEN TMCP.TMCP_JENIS_DONOR = '2' THEN 'PENGGANTI'
							END
							AS JENIS_DONOR_TEXT");
		$this->db->join("MST_PENDONOR_DARAH MPD", "MPD.MPD_NOIDENT = MP.MPG_NOKTP", 'INNER');
		$this->db->join("TRANS_MED_CHECK_PENDONOR TMCP", "TMCP.MST_PEND_DRH_MPD_NO_KARTU = MPD.MPD_NO_KARTU", 'INNER');
		$this->db->join("(".$TPLD.") TPLD","TPLD.TRANS_MED_CHECKUP_TMCP_ID = TMCP.TMCP_ID AND TPLD.RN = 1 AND TMCP.TMCP_STATUS_DITERIMA_LABU = '1'",'INNER');
		$this->db->where("MP.MPG_KODE", $kodePegawai);
		$this->db->order_by("TPLD.TGL_DONOR DESC");
		$this->db->from("MST_PEGAWAI MP");
		//SUBQUERY JOIN
		$DONOR = $this->db->get_compiled_select();

		$this->db->select("COUNT(*) AS SUKARELA");
		$this->db->from("(".$DONOR.")");
		$this->db->where("JENIS_DONOR", "1");
		$query = $this->db->get();
		$result = $query->row_array();

		//$str = $this->db->last_query();
		//echo '<pre>';var_dump($str);echo '</pre>';die();

		if($result){
			return $result['SUKARELA'];	
		}
		else{
			return '';
		}
	}

	public function getJmlDonorPenggantiPegawai($params)
	{
		$kodePegawai = $params['kodePegawai'];

		//SUBQUERY JOIN
		$this->db->select('TPLD.TPLD_TGL_PENERIMAAN AS TGL_DONOR');
		$this->db->select('TRANS_MED_CHECKUP_TMCP_ID');
		$this->db->select("ROW_NUMBER() OVER (PARTITION BY TRANS_MED_CHECKUP_TMCP_ID ORDER BY TPLD_ID DESC
						) RN",FALSE);
		$this->db->from('TRANS_PENERIMAAN_LABU_DARAH TPLD');
		$TPLD = $this->db->get_compiled_select();
		//SUBQUERY JOIN

		//SUBQUERY JOIN		
		$this->db->select("TO_CHAR(TPLD.TGL_DONOR, 'DD MONTH YYYY', 'nls_date_language = INDONESIAN') AS TGL_DONOR", FALSE);
		$this->db->select("CEIL( TPLD.TGL_DONOR - (LEAD(TPLD.TGL_DONOR, 1) OVER (ORDER BY TPLD.TGL_DONOR DESC)) ) AS SELISIH_HARI");
		$this->db->select("TMCP.TMCP_JENIS_DONOR AS JENIS_DONOR");
		$this->db->select("CASE 
							WHEN TMCP.TMCP_JENIS_DONOR = '1' THEN 'SUKARELA'
							WHEN TMCP.TMCP_JENIS_DONOR = '2' THEN 'PENGGANTI'
							END
							AS JENIS_DONOR_TEXT");
		$this->db->join("MST_PENDONOR_DARAH MPD", "MPD.MPD_NOIDENT = MP.MPG_NOKTP", 'INNER');
		$this->db->join("TRANS_MED_CHECK_PENDONOR TMCP", "TMCP.MST_PEND_DRH_MPD_NO_KARTU = MPD.MPD_NO_KARTU", 'INNER');
		$this->db->join("(".$TPLD.") TPLD","TPLD.TRANS_MED_CHECKUP_TMCP_ID = TMCP.TMCP_ID AND TPLD.RN = 1 AND TMCP.TMCP_STATUS_DITERIMA_LABU = '1'",'INNER');
		$this->db->where("MP.MPG_KODE", $kodePegawai);
		$this->db->order_by("TPLD.TGL_DONOR DESC");
		$this->db->from("MST_PEGAWAI MP");
		//SUBQUERY JOIN
		$DONOR = $this->db->get_compiled_select();

		$this->db->select("COUNT(*) AS PENGGANTI");
		$this->db->from("(".$DONOR.")");
		$this->db->where("JENIS_DONOR", "2");
		$query = $this->db->get();
		$result = $query->row_array();

		if($result){
			return $result['PENGGANTI'];	
		}
		else{
			return '';
		}
		
	}

	public function simpanHasilPemeriksaanPegawai($param) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Gagal Simpan !!! Terjadi kesalahan proses pada saat simpan.'
		);

		$userId = $this->session->userdata('userid');
		$kodePegawai = $param['kodePegawai'];
		$jenisPemeriksaanPegawai = $param['jenisPemeriksaanPegawai'];
		$tglPemeriksaanPegawai = $param['tglPemeriksaanPegawai'];
		$fileName = $param['fileName'];

		$this->db->trans_start();
		$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai, FALSE);
		$this->db->set('THPP_JENIS', $jenisPemeriksaanPegawai, FALSE);
		$this->db->set('THPP_TANGGAL', "to_date('$tglPemeriksaanPegawai', 'DD-MM-YYYY')", FALSE);
		$this->db->set('THPP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('THPP_USERUPDATE', $userId, FALSE);

		if ($param['idHasilPemeriksaanPegawai']) {
			$nextThppId = $param['idHasilPemeriksaanPegawai'];
			if (!empty($param['fileName'])) {
				$this->db->set('THPP_FILE', $fileName);
			}
			$this->db->where('THPP_ID', $nextThppId);
	    	$this->db->update('TRANS_HASIL_PEMERIKSAAN_PEG');
		} else {
			$nextThppId = $this->ora_get_sequence('SC_TRANS_HASIL_PEMERIKSAAN_PEG');
			if (!empty($param['fileName'])) {
				$this->db->set('THPP_FILE', $fileName);
			} else {
				$this->db->set('THPP_FILE', 'belum_ada.pdf');
			}
			$this->db->set('THPP_INSERTDATE', 'SYSDATE', FALSE);
			$this->db->set('THPP_USERINSERT', $userId, FALSE);
			$this->db->set('THPP_ID', $nextThppId, FALSE);
	    	$this->db->insert('TRANS_HASIL_PEMERIKSAAN_PEG');
		}

    	$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
	        $this->db->trans_rollback();
		} else {
			$this->db->trans_commit();
			$response['status'] = TRUE;
			$response['msg'] = 'Simpan Berhasil.';
		}
		return $response;
	}
	public function loadLaporan($status = '', $satker = '', $mpg_kode = '')
	{
		$where = "";
    	if($satker){
			$where = "WHERE SUBTUP.MST_UNIT_MSU_KODE IN (".$satker.")";
    	}
    	if($status){
    		if($where){
				$where .= " AND MP.REF_STATUS_PEG_RSPG_KODE = '".$status."'";
    		}
    		else{
    			$where .= "WHERE MP.REF_STATUS_PEG_RSPG_KODE = '".$status."'";
    		}
    	}
    	if($mpg_kode){
    		if($where){
    			$where .= " AND MP.MPG_KODE = '".$mpg_kode."'";
    		}
    		else{
    			$where .= " WHERE MP.MPG_KODE = '".$mpg_kode."'";
    		}
    	}

    	$sql = "SELECT MP.MPG_KODE
			,SUB_TK.RJKTK_NAMA AS JENIS_TENAGA
			,MP.MPG_NIP AS NIP_BARU
			,TSP.NIP_LAMA AS NIP_LAMA
			,MP.MPG_GELAR_DEPAN AS GELAR_DEPAN
			,MP.MPG_NAMA AS NAMA
			,MP.MPG_GELAR_BELAKANG AS GELAR_BELAKANG
			--!! NOTES : AWALNYA STATUS MENGGUNAKAN TRANS_STATUS NAMUN KARENA BELUM DIISI JADI PINDAH AKSES KE MST_PEGAWAI
			,RSP.RJPG_NAMA AS STATUS
			-- ,TSP.RJPG_NAMA AS STATUS
			,SUBTJFP.ESELON AS ESELON
			,SUBTGP.NAMA_GOLONGAN AS GOLONGAN
			,'BELUM ADA DATA' AS TMT_KP
			,TO_CHAR(TSPFORTMTCPNS.TSPEG_TGL_MULAI_SK , 'DD-MM-YYYY') AS TMT_CPNS
			,TO_CHAR(TSPFORTMTPNS.TSPEG_TGL_MULAI_SK , 'DD-MM-YYYY') AS TMT_PNS
			,TO_CHAR(SUBTUPAWALMASUKRS.TMT_AWAL_MASUK_RS , 'DD-MM-YYYY') AS TGL_AWAL_MASUK_RS
			,'BELUM ADA DATA' AS TMT_TETAP
			,'BELUM ADA DATA' AS TMT_PINDAH
			,SUBTPP.RPE_NAMA AS STRATA
			,SUBTPP.PENDIDIKAN AS PENDIDIKAN
			,SUBTJFPJABSIMKA.NAMA_JABATAN_SIMKA
			,SUBTJFPJABRS.NAMA_JABATAN_RS
			,SUBTUP.SATKER AS SATKER
			,SUBTUP.LOKASI AS LOKASI
			,'BELUM ADA DATA' AS DIREKTORAT
			,'BELUM ADA DATA' AS NO_KARPEG
			,MP.MPG_EMAIL AS EMAIL
			,MP.MPG_NOKTP AS NOKTP
			,MP.MPG_HP AS HP
			,MP.MPG_ALAMAT AS ALAMAT
			,TO_CHAR(MP.MPG_TGL_LAHIR, 'DD-MM-YYYY') AS TGL_LAHIR
			,MP.MPG_TMP_LAHIR AS TMP_LAHIR
			,REF_AGAMA.RAG_NAMA AS AGAMA
			,MP.MPG_JK AS JENIS_KELAMIN
			,CASE 
				WHEN MP.MPG_JK = 'L'
					THEN 'LAKI - LAKI'
				WHEN MP.MPG_JK = 'P'
					THEN 'PEREMPUAN'
				ELSE NULL
				END AS JENIS_KELAMIN_TEXT
			,SUBSTR.NOSK_STR
			,SUBSTR.TGL_AWAL_STR
			,SUBSTR.TGL_AKHIR_STR
			,SUBTSD.TSD_NOSK AS NOSK_SIP
			,SUBTSD.TSD_TGL_AWAL AS TGL_AWAL_SIP
			,SUBTSD.TSD_TGL_AKHIR AS TGL_AKHIR_SIP
			,RMA.RMA_NAMA AS STATUS_PERKAWINAN
			,SUBMKP.TGL_MENIKAH
			,SUBMKP.JML_ANAK
			,CASE 
				WHEN MP.REF_MARITAL_RMA_KODE = '1'
					AND MP.MPG_JK = 'L'
					THEN 'SUAMI'
				WHEN MP.REF_MARITAL_RMA_KODE = '1'
					AND MP.MPG_JK = 'P'
					THEN 'ISTRI'
				ELSE NULL
				END AS SUAMI_OR_ISTRI
			,SUBMKP.NAMA_SUAMI_ISTRI
			,SUBMKP.TGL_LAHIR_SUAMI_ISTRI
			,SUBMKP.PEKERJAAN_SUAMI_ISTRI
			,trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) AS USIA_PEGAWAI
			,CASE 
				WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) < 21
					THEN '<21'
				WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 21
						AND 25
					THEN '21-25'
				WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 26
						AND 30
					THEN '26-30'
				WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 31
						AND 35
					THEN '31-35'
				WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 36
						AND 40
					THEN '36-40'
				WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 41
						AND 45
					THEN '41-45'
				WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 46
						AND 50
					THEN '46-50'
				WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 51
						AND 55
					THEN '51-55'
				WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 56
						AND 60
					THEN '56-60'
				WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) > 60
					THEN '>60'
				END AS RANGE_UMUR_PEGAWAI
			,MP.MPG_NO_NPWP AS NPWP
			,SUBTKGB.TKGB_MASA_KERJA
			,RJP.RJPG_NAMA AS JENIS_KEPEGAWAIAN
		FROM MST_PEGAWAI MP
		LEFT JOIN REF_JENIS_PEGAWAI RJP ON RJP.RJPG_KODE = MP.REF_JENIS_PEGAWAI_RJPG_KODE
		LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
		LEFT JOIN REF_MARITAL RMA ON RMA.RMA_KODE = MP.REF_MARITAL_RMA_KODE
		LEFT JOIN REF_AGAMA ON REF_AGAMA.RAG_KODE = MP.REF_AGAMA_RAG_KODE
		LEFT JOIN (
			SELECT *
			FROM (
				SELECT TK.MST_PEG_MPG_KODE
					,TK.TKTK_NO_SK
					,TK.REF_JNS_TNGKRJ_RJKTK_KODE
					,TK.TKTK_TGL_AWAL
					,RJK.RJKTK_NAMA
					,ROW_NUMBER() OVER (
						PARTITION BY TK.MST_PEG_MPG_KODE ORDER BY TKTK_TGL_AWAL DESC
						) RN
				FROM TRANS_KETENAGAKERJAAN TK
				LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
				WHERE TK.TKTK_TGL_AWAL IS NOT NULL
					AND (
						TKTK_TGL_AKHIR > SYSDATE
						OR TKTK_TGL_AKHIR IS NULL
						)
				) CORE_TK
			WHERE CORE_TK.RN = 1
			) SUB_TK ON SUB_TK.MST_PEG_MPG_KODE = MP.MPG_KODE
		LEFT JOIN (
			SELECT *
			FROM (
				SELECT TK.MST_PEG_MPG_KODE
					,TO_CHAR(TK.TKTK_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL
					,TK.TKTK_TGL_AWAL AS TGL_AWAL_SORT
					,ROW_NUMBER() OVER (
						PARTITION BY TK.MST_PEG_MPG_KODE ORDER BY TKTK_TGL_AWAL ASC
						) RN
				FROM TRANS_KETENAGAKERJAAN TK
				WHERE TK.TKTK_TGL_AWAL IS NOT NULL
				) CORE_TK
			WHERE CORE_TK.RN = 1
			) SUB_TK_TGL_MASUK_RS ON SUB_TK_TGL_MASUK_RS.MST_PEG_MPG_KODE = MP.MPG_KODE
		LEFT JOIN (
			SELECT MST_PEG_MPG_KODE
				,TSPEG_NIP AS NIP_BARU
				,LEAD(TSPEG_NIP) OVER (
					PARTITION BY MST_PEG_MPG_KODE ORDER BY TSPEG_TGL_MULAI_SK DESC
					) AS NIP_LAMA
				,ROW_NUMBER() OVER (
					PARTITION BY MST_PEG_MPG_KODE ORDER BY TSPEG_TGL_MULAI_SK DESC
					) AS RN_TSP
				,RSP.RJPG_NAMA
				,REF_STATUS_PEG_RSPG_KODE
			FROM TRANS_STATUS_PEGAWAI
			LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = TRANS_STATUS_PEGAWAI.REF_STATUS_PEG_RSPG_KODE
			) TSP ON TSP.MST_PEG_MPG_KODE = MP.MPG_KODE
			AND TSP.RN_TSP = 1
		LEFT JOIN (
			SELECT MST_PEG_MPG_KODE
				,ROW_NUMBER() OVER (
					PARTITION BY MST_PEG_MPG_KODE ORDER BY TSPEG_TGL_MULAI_SK DESC
					) AS RN_TSP
				,RSP.RJPG_NAMA
				,REF_STATUS_PEG_RSPG_KODE
				,TRANS_STATUS_PEGAWAI.TSPEG_TGL_MULAI_SK
			FROM TRANS_STATUS_PEGAWAI
			LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = TRANS_STATUS_PEGAWAI.REF_STATUS_PEG_RSPG_KODE
			WHERE RSP.RJPG_KODE = '25'
			) TSPFORTMTCPNS ON TSPFORTMTCPNS.MST_PEG_MPG_KODE = MP.MPG_KODE
			AND TSPFORTMTCPNS.RN_TSP = 1
		LEFT JOIN (
			SELECT MST_PEG_MPG_KODE
				,ROW_NUMBER() OVER (
					PARTITION BY MST_PEG_MPG_KODE ORDER BY TSPEG_TGL_MULAI_SK DESC
					) AS RN_TSP
				,RSP.RJPG_NAMA
				,REF_STATUS_PEG_RSPG_KODE
				,TRANS_STATUS_PEGAWAI.TSPEG_TGL_MULAI_SK
			FROM TRANS_STATUS_PEGAWAI
			LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = TRANS_STATUS_PEGAWAI.REF_STATUS_PEG_RSPG_KODE
			WHERE RSP.RJPG_KODE = '3'
			) TSPFORTMTPNS ON TSPFORTMTPNS.MST_PEG_MPG_KODE = MP.MPG_KODE
			AND TSPFORTMTPNS.RN_TSP = 1
		LEFT JOIN (
			SELECT TJFP.MST_PEGAWAI_MPG_KODE
				,LISTAGG(RJJABF.RJJABF_JENIS_JABATAN, ', ') WITHIN
			GROUP (
					ORDER BY TJFP.MST_PEGAWAI_MPG_KODE
					) AS ESELON
			FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
			LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
			WHERE TJFP.TJFPEG_ISAKTIF = '1'
				AND ADD_MONTHS(TJFP.TJFPEG_TGL_SKMULAI, NVL(TJFP.TJFPEG_MASA_JABATAN, 240)) >= SYSDATE --AND MST_PEGAWAI_MPG_KODE = '724'
			GROUP BY TJFP.MST_PEGAWAI_MPG_KODE
			) SUBTJFP ON SUBTJFP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
		LEFT JOIN (
			SELECT *
			FROM (
				SELECT MST_PEGAWAI_MPG_KODE
					,RJJABF.RJJABF_NAMA || '(' || RJJABF.RJJABF_JENIS_JABATAN || ')' AS NAMA_JABATAN_SIMKA
					,ROW_NUMBER() OVER (
						PARTITION BY TRANS_JAB_FUNGSIONAL_PEG.MST_PEGAWAI_MPG_KODE ORDER BY TJFPEG_TGL_SKMULAI DESC
						) AS RN
				FROM TRANS_JAB_FUNGSIONAL_PEG
				LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = TRANS_JAB_FUNGSIONAL_PEG.REF_JN_JB_FNG_RJJABF_KOD
				WHERE TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_ISAKTIF = '1'
					AND (
						ADD_MONTHS(TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_TGL_SKMULAI, NVL(TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_MASA_JABATAN, 0)) >= SYSDATE
						OR TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_MASA_JABATAN IS NULL
						)
					AND RJJABF.RJJABF_JENIS_JABATAN != 'JRS'
				)
			WHERE RN = '1'
			) SUBTJFPJABSIMKA ON SUBTJFPJABSIMKA.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
		LEFT JOIN (
			SELECT *
			FROM (
				SELECT MST_PEGAWAI_MPG_KODE
					,RJJABF.RJJABF_NAMA || '(' || RJJABF.RJJABF_JENIS_JABATAN || ')' AS NAMA_JABATAN_RS
					,ROW_NUMBER() OVER (
						PARTITION BY TRANS_JAB_FUNGSIONAL_PEG.MST_PEGAWAI_MPG_KODE ORDER BY TJFPEG_TGL_SKMULAI DESC
						) AS RN
				FROM TRANS_JAB_FUNGSIONAL_PEG
				LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = TRANS_JAB_FUNGSIONAL_PEG.REF_JN_JB_FNG_RJJABF_KOD
				WHERE TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_ISAKTIF = '1'
					AND (
						ADD_MONTHS(TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_TGL_SKMULAI, NVL(TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_MASA_JABATAN, 0)) >= SYSDATE
						OR TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_MASA_JABATAN IS NULL
						)
					AND RJJABF.RJJABF_JENIS_JABATAN = 'JRS'
				)
			WHERE RN = '1'
			) SUBTJFPJABRS ON SUBTJFPJABRS.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
		LEFT JOIN (
			SELECT *
			FROM (
				SELECT TGP.MST_PEGAWAI_MPG_KODE
					,REGEXP_SUBSTR(RGP.RGPG_NAMA, '[^-]+', 1, 1) AS NAMA_GOLONGAN
					,ROW_NUMBER() OVER (
						PARTITION BY TGP.MST_PEGAWAI_MPG_KODE ORDER BY TGP.TGP_TGL_SKMULAI DESC
						) RN_TGP
				FROM TRANS_GOLONGAN_PEGAWAI TGP
				LEFT JOIN REF_GOLONGAN_PEGAWAI RGP ON RGP.RGPG_KODE = TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE
				WHERE ADD_MONTHS(TGP_TGL_SKMULAI, NVL(TGP_MASA_JABATAN, 0)) >= SYSDATE
				)
			WHERE RN_TGP = '1'
			) SUBTGP ON SUBTGP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
		LEFT JOIN (
			SELECT *
			FROM (
				SELECT RP.RPE_NAMA
					,ROW_NUMBER() OVER (
						PARTITION BY TPP.MST_PEGAWAI_MPG_KODE ORDER BY RP.RPE_TINGKAT DESC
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
			) SUBTUP ON SUBTUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
			LEFT JOIN (
				SELECT 
				TUP.MST_PEGAWAI_MPG_KODE,
				TUP.TUP_TGL_SKMULAI AS TMT_AWAL_MASUK_RS,
						ROW_NUMBER() OVER (
						PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI ASC
						) AS RN_TUP
				FROM TRANS_UNIT_PEGAWAI TUP
			)SUBTUPAWALMASUKRS ON SUBTUPAWALMASUKRS.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND SUBTUPAWALMASUKRS.RN_TUP = '1'
		LEFT JOIN (
			SELECT *
			FROM (
				SELECT MST_PEGAWAI_MPG_KODE
					,TSTRP_NOSK AS NOSK_STR
					,TO_CHAR(TSTRP_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL_STR
					,TO_CHAR(TSTRP_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR_STR
					,ROW_NUMBER() OVER (
						PARTITION BY MST_PEGAWAI_MPG_KODE ORDER BY TSTRP_TGL_AWAL DESC
						) AS RN
				FROM TRANS_STR_PEGAWAI
				WHERE TSTRP_IS_AKTIF = '1'
				)
			WHERE RN = 1
			) SUBSTR ON SUBSTR.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
		LEFT JOIN (
			SELECT *
			FROM (
				SELECT TSD.MST_PEGAWAI_MPG_KODE
					,TSD.TSD_NOSK
					,TO_CHAR(TSD.TSD_TGL_AWAL, 'DD-MM-YYYY') AS TSD_TGL_AWAL
					,TO_CHAR(TSD.TSD_TGL_AKHIR, 'DD-MM-YYYY') AS TSD_TGL_AKHIR
					,ROW_NUMBER() OVER (
						PARTITION BY TSD.MST_PEGAWAI_MPG_KODE ORDER BY TSD.TSD_TGL_AWAL DESC
						) AS RN
				FROM TRANS_SIP_DOKTER TSD
				)
			WHERE RN = 1
			) SUBTSD ON SUBTSD.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
		LEFT JOIN (
			SELECT MST_PEGAWAI_MPG_KODE
				,TO_CHAR(MKP_TGL_MENIKAH, 'DD-MM-YYYY') AS TGL_MENIKAH
				,COUNT(*) AS JML_ANAK
			FROM MST_KELUARGA_PEGAWAI
			WHERE REF_HUB_KEL_RHK_KODE = '3'
			GROUP BY MST_PEGAWAI_MPG_KODE
				,MKP_TGL_MENIKAH
			) SUBMKP ON SUBMKP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
		LEFT JOIN (
			SELECT MST_PEGAWAI_MPG_KODE
				,MKP.MKP_NAMA AS NAMA_SUAMI_ISTRI
				,TO_CHAR(MKP.MKP_TGL_LAHIR, 'DD-MM-YYYY') AS TGL_LAHIR_SUAMI_ISTRI
				,RPK.RPK_NAMA AS PEKERJAAN_SUAMI_ISTRI
				,ROW_NUMBER() OVER (
				PARTITION BY MKP.MST_PEGAWAI_MPG_KODE ORDER BY MKP.MKP_LASTUPDATE DESC
				) AS RN
			FROM MST_KELUARGA_PEGAWAI MKP
			LEFT JOIN REF_PEKERJAAN RPK ON RPK.RPK_KODE = MKP.REF_PEKERJAAN_RPK_KODE
			WHERE REF_HUB_KEL_RHK_KODE = '2'
				OR REF_HUB_KEL_RHK_KODE = '1'
			) SUBMKP ON SUBMKP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND SUBMKP.RN = '1'
		LEFT JOIN (
			SELECT * FROM (
			SELECT MST_PEGAWAI_MPG_KODE
				,TKGB_MASA_KERJA
				,ROW_NUMBER() OVER (
					PARTITION BY MST_PEGAWAI_MPG_KODE ORDER BY TKGB_TGL_TMT DESC
					) AS RN
			FROM TRANS_KENAIKAN_GAJI_BERKALA
			)WHERE  RN = 1
			)SUBTKGB ON MP.MPG_KODE = SUBTKGB.MST_PEGAWAI_MPG_KODE
			$where ORDER BY NAMA
			";
			//echo "<pre>"; var_dump($sql); die();
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getMstBidangPelatihanTree()
	{
		$sql = "SELECT
					--DISTINCT(MBP.MBP_KODE) KODE,
					MBP_KODE AS MBP_KODE
					,REPLACE(LPAD('- ', (LEVEL*2), '#'), '#', '&nbsp;') || MBP.MBP_NAMA AS MBP_NAMA
					,MBP.MBP_PARENT
					,LEVEL
				FROM (
					SELECT MBP_KODE
						,MBP_NAMA
						,MBP_DESKRIPSI
						,NVL(MBP_PARENT, '0') AS MBP_PARENT
						,MBP_STATUS
						,MBP_ISAKTIF
						,MBP_LASTUPDATE
						,MBP_USERUPDATE
						,MBP_STANDAR_HARI
						,MBP_JML_JAM_PERHARI
						,MBP_KATEGORI_DIKLAT
					FROM MST_BIDANG_PELATIHAN
					WHERE MBP_ISAKTIF = '1'
					) MBP START WITH MBP.MBP_PARENT = 0 CONNECT BY PRIOR MBP.MBP_KODE = MBP.MBP_PARENT
				ORDER SIBLINGS BY MBP.MBP_NAMA";
		$query = $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}

	public function getDefaultRemunTercentang($kode_pegawai)
	{
		$this->db->select('RSP.RSPG_KODE_LAIN AS KODE_LAIN_STATUS');
		$this->db->where('MPG_KODE', $kode_pegawai);
		$this->db->from('MST_PEGAWAI MP');
		$this->db->join('REF_STATUS_PEGAWAI RSP', 'MP.REF_STATUS_PEG_RSPG_KODE = RSP.RJPG_KODE', 'INNER');
		$query = $this->db->get();
		$result = $query->row_array();
		if($result){
			return $result['KODE_LAIN_STATUS'];
		}else{
			return FALSE;
		}
	}
	public function getDataHasilPemeriksaanLuarPegawai($kode_pegawai, $id)
	{
		if($id){
			$this->db->where("TDKLRP.TDKLRSP_ID",$id);
		}
		$this->db->select("TDKLRP.TDKLRSP_ID AS \"id\"");
		$this->db->select("TDKLRP.MST_PEGAWAI_MPG_KODE");
		$this->db->select("TO_CHAR(TDKLRP.TDKLRSP_TANGGAL_PERIKSA, 'DD-MM-YYYY') AS \"tglPeriksa\"", FALSE);
		$this->db->select("TDKLRP.TDKLRSP_POLI_PERIKSA AS \"poliPeriksa\"");
		$this->db->select("TDKLRP.TDKLRSP_KETERANGAN_PERIKSA AS \"keteranganPeriksa\"");
		$this->db->select("TDKLRP.TDKLRSP_FILE_HASIL_PERIKSA AS \"fileHasilPeriksa\"");
		$this->db->select("TDKLRP.SET_FILE_SHAR_SERV_SFSSERV_KOD AS \"sharingServer\"");
		$this->db->select("TDKLRP.TDKLRSP_IS_BATAL AS \"isBatal\"");
		$this->db->select("TDKLRP.TDKLRSP_KET_BATAL AS \"keteranganBatal\"");
		$this->db->select("TO_CHAR(TDKLRP.TDKLRSP_BATALDATE, 'DD-MM-YYYY HH24:MI:SS') AS \"tglBatal\"", FALSE);
		$this->db->select("TDKLRP.TDKLRSP_USERBATAL AS \"userBatal\"");
		$this->db->select("MU_BATAL.MU_USERNAME AS \"userBatalText\"");
		$this->db->select("TO_CHAR(TDKLRP.TDKLRSP_INSERTDATE, 'DD-MM-YYYY HH24:MI:SS') AS \"insertDate\"", FALSE);
		$this->db->select("TDKLRP.TDKLRSP_USERINSERT AS \"userInsert\"");
		$this->db->select("MU_INSERT.MU_USERNAME AS \"userInsertText\"");
		$this->db->select("TO_CHAR(TDKLRP.TDKLRSP_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS \"updateDate\"", FALSE);
		$this->db->select("TDKLRP.TDKLRSP_USERUPDATE AS \"userUpdate\"");
		$this->db->select("MU_UPDATE.MU_USERNAME AS \"userUpdateText\"");
		$this->db->select("TRANS_TELAAH.TTKPP_ID AS \"idTelaah\"");
		$this->db->select("TO_CHAR(TRANS_TELAAH.TTKPP_TANGGAL_TELAAH, 'DD-MM-YYYY') AS \"tglTelaah\"", FALSE);
		$this->db->select("TRANS_TELAAH.TTKPP_KESIMPULAN AS \"kesimpulanTelaah\"");
		$this->db->select("TRANS_TELAAH.TTKPP_REKOMENDASI AS \"rekomendasiTelaah\"");
		$this->db->where("TDKLRP.TDKLRSP_IS_BATAL !=", "1");
		$this->db->where("TDKLRP.MST_PEGAWAI_MPG_KODE", $kode_pegawai);
		$this->db->join("MST_USER MU_BATAL", "MU_BATAL.MU_USERID = TDKLRP.TDKLRSP_USERBATAL", "LEFT");
		$this->db->join("MST_USER MU_INSERT", "MU_INSERT.MU_USERID = TDKLRP.TDKLRSP_USERINSERT", "LEFT");
		$this->db->join("MST_USER MU_UPDATE", "MU_UPDATE.MU_USERID = TDKLRP.TDKLRSP_USERUPDATE", "LEFT");
		$this->db->join("TRANS_TELAAH_KES_PEG_K3 TRANS_TELAAH", "TRANS_TELAAH.TTKPP_ID_DATA = TDKLRP.TDKLRSP_ID  AND TRANS_TELAAH.TTKPP_IS_BATAL != '1'", "LEFT");
		$query = $this->db->get("TRANS_DATA_KES_LUAR_RS_PEG TDKLRP");
		if(!$id){
			$result = $query->result_array();
		}
		else{
			$result = $query->row_array();	
		}
		return $result;
	}
	public function simpanDataHasilPemeriksaanLuarPegawai($dataSimpan)
	{
		$id = $dataSimpan['idTransHasilPemeriksaanLuarPegawai'];
		$kodePegawai = $dataSimpan['kodePegawai'];
		$poliPeriksa = $dataSimpan['poliPeriksa'];
		$keteranganPeriksa = $dataSimpan['keteranganPeriksa'];
		$fileHasilPeriksa = $dataSimpan['fileHasilPeriksa'];
		$tglPeriksa = $dataSimpan['tglPeriksa'];
		$nipPegawai = $dataSimpan['nipPegawai'];
		$mu_id = $dataSimpan['mu_id'];


		$this->db->trans_begin();

		
		$this->db->set('MST_PEGAWAI_MPG_KODE',$kodePegawai );
		$this->db->set('TDKLRSP_TANGGAL_PERIKSA', "TO_DATE('$tglPeriksa', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TDKLRSP_POLI_PERIKSA', $poliPeriksa);
		$this->db->set('TDKLRSP_KETERANGAN_PERIKSA', $keteranganPeriksa);
		if($fileHasilPeriksa){
			$this->db->set('TDKLRSP_FILE_HASIL_PERIKSA', $fileHasilPeriksa);
		}
		$this->db->set('SET_FILE_SHAR_SERV_SFSSERV_KOD', '132');
		// $this->db->set('TDKLRSP_IS_BATAL', 0);
		// $this->db->set('TDKLRSP_KET_BATAL', );
		// $this->db->set('TDKLRSP_BATALDATE', );
		// $this->db->set('TDKLRSP_USERBATAL', );
		$this->db->set('TDKLRSP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TDKLRSP_USERUPDATE', $mu_id);

		if($id){
			$this->db->where('TDKLRSP_ID', $id);
			$this->db->update('TRANS_DATA_KES_LUAR_RS_PEG');
		}
		else{
			$nextValSc = $this->ora_get_guid();
			$this->db->set('TDKLRSP_ID', $nextValSc);
			$this->db->set('TDKLRSP_INSERTDATE', 'SYSDATE', FALSE);
			$this->db->set('TDKLRSP_USERINSERT', $mu_id);
			$this->db->insert('TRANS_DATA_KES_LUAR_RS_PEG');
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();

			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}

	}

	public function getDataHistoryPenugasanDalamRs($kodePegawai) {
		$query = $this->db->query("
			SELECT
				TSTRS.TSTRS_ID ID_PENUGASAN,
				TSTRS.MST_PEGAWAI_MPG_KODE KODE_PEGAWAI,
				TSTRS.TSTRS_JENIS_JABATAN JENIS_JABATAN_KODE,
				CASE WHEN TSTRS.TSTRS_JENIS_JABATAN = '1' THEN 'Panitia'
					WHEN TSTRS.TSTRS_JENIS_JABATAN = '2' THEN 'Tim'
					END JENIS_JABATAN_NAMA,
				TSTRS.TSTRS_NAMA_JABATAN NAMA_JABATAN,
				TSTRS.TSTRS_NOSK NO_SK,
				to_char(TSTRS.TSTRS_TGLSK, 'DD-MM-YYYY') TGL_SK,
				to_char(TSTRS.TSTRS_TGL_AWAL, 'DD-MM-YYYY') TGL_MULAI,
				to_char(TSTRS.TSTRS_TGL_AKHIR, 'DD-MM-YYYY') TGL_SELESAI,
				TSTRS.TSTRS_FILE NAMA_FILE,
				TSTRS.TSTRS_ISAKTIF STATUS_AKTIF,
				TSTRS.TSTRS_PERIHAL_SK PERIHAL
			FROM TRANS_SK_TIM_RS TSTRS
			WHERE TSTRS.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
			ORDER BY TSTRS.TSTRS_TGLSK DESC, TSTRS.TSTRS_TGL_AWAL DESC
		");
		$result = $query->result_array();
		return $result;
	}

	public function simpanDataPenugasanDalamRs($param) {
		$this->db->trans_begin();
		$this->db->set('MST_PEGAWAI_MPG_KODE', $param['hiddenKodePegawaiPenugasanDalamRs']);
		$this->db->set('TSTRS_JENIS_JABATAN', $param['jenisJabatanPenugasanDalamRs']);
		$this->db->set('TSTRS_NAMA_JABATAN', $param['namaJabatanPenugasanDalamRs']);
		$this->db->set('TSTRS_NOSK', $param['noSkPenugasanDalamRs']);
		$this->db->set('TSTRS_TGLSK', "to_date('" . $param['tanggalSkPenugasanDalamRs'] . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TSTRS_TGL_AWAL', "to_date('" . $param['tanggalMulaiSkPenugasanDalamRs'] . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TSTRS_TGL_AKHIR', "to_date('" . $param['tanggalSelesaiSkPenugasanDalamRs'] . "', 'DD-MM-YYYY')", FALSE);
		if (!empty($param['fileName'])) {
			$this->db->set('TSTRS_FILE', $param['fileName']);
		}
		$this->db->set('TSTRS_ISAKTIF', $param['statusAktifPenugasanDalamRs']);
		$this->db->set('TSTRS_PERIHAL_SK', $param['perihalPenugasanDalamRs']);
		$this->db->set('TSTRS_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TSTRS_USERUPDATE', $this->session->userdata('userid'));
		if (!empty($param['hiddenIdTransPenugasanDalamRs'])) {
			$this->db->where('TSTRS_ID', $param['hiddenIdTransPenugasanDalamRs']);
	    	$this->db->update('TRANS_SK_TIM_RS');
		} else {
			$this->db->set('TSTRS_INSERTDATE', 'SYSDATE', FALSE);
			$this->db->set('TSTRS_USERINSERT', $this->session->userdata('userid'));
			$nextTstrsId = $this->ora_get_guid();
			$this->db->set('TSTRS_ID', $nextTstrsId);
	    	$this->db->insert('TRANS_SK_TIM_RS');
		}
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_complete();
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	public function getNamaFileSkPenugasanDalamRs($idPenugasan, $kodePegawai = '') {
		$addWhereKodePegawai = '';
		if (!empty($kodePegawai)) {
			$addWhereKodePegawai = "AND TSTRS.MST_PEGAWAI_MPG_KODE = '$kodePegawai'";
		}
		$query = $this->db->query("
			SELECT
				TSTRS.TSTRS_FILE NAMA_FILE
			FROM TRANS_SK_TIM_RS TSTRS
			WHERE TSTRS.TSTRS_ID = '$idPenugasan'
				$addWhereKodePegawai
		");
		$result = $query->row_array();
		return $result['NAMA_FILE'];
	}
	public function getDataFileTelaah($id_telaah)
	{
		$this->db->select('SET_FILE_SHAR_SERV_SFSSERV_KOD AS NAMA_SERVER_FILE');
		$this->db->select('TTKPP_FILE_TELAAH AS FILE_TELAAH');
		$this->db->where('TTKPP_ID', $id_telaah);
		$this->db->where('TTKPP_IS_BATAL !=', '1');
		$query = $this->db->get('TRANS_TELAAH_KES_PEG_K3');
		return $query->row_array();
	}
	function loadHistoryPenonaktifanPegawai($kode_pegawai){ 
		$this->db->select("TNP.TNP_ID AS HISTORY_KODE");
		$this->db->select("TO_CHAR(TNP.TNP_INSERTDATE, 'DD-MM-YYYY') AS TANGGAL_SIMPAN");
		$this->db->select("TO_CHAR(TNP.TNP_TANGGAL_MULAI, 'DD-MM-YYYY') AS TANGGAL_MULAI");
		$this->db->select("TNP.TNP_NOSURAT AS NO_SURAT");
		$this->db->select("RNP.RNP_NAMA AS ALASAN");
		$this->db->select("TNP.TNP_KETERANGAN AS KETERANGAN");
		$this->db->select("TNP.TNP_FILE_SURAT AS FILE_SURAT");
		$this->db->from("TRANS_NONAKTIF_PEGAWAI TNP");
		$this->db->join("REF_NONAKTIF_PEGAWAI RNP","RNP.RNP_KODE = TNP.REF_NONAKTIF_PEG_RNP_KODE","LEFT");
		$this->db->where("MST_PEGAWAI_MPG_KODE", $kode_pegawai);
		$query = $this->db->get();
		$return = $query->result_array();
		return $return;
	}

	function getFileSuratPenonaktifanPegawai($TNP_ID){
		$this->db->select("TNP.TNP_FILE_SURAT AS FILE_SURAT");
		$this->db->from("TRANS_NONAKTIF_PEGAWAI TNP");
		$this->db->where("TNP.TNP_ID", $TNP_ID);
		$query = $this->db->get();
		$return = $query->row_array();
		return $return;
	}

	function getUmurJikaMeninggal($kode_pegawai){
		$sql="SELECT
			CASE WHEN TNP.REF_NONAKTIF_PEG_RNP_KODE = 1 THEN TRUNC(MONTHS_BETWEEN(TNP.TNP_TANGGAL_MULAI,MPG_TGL_LAHIR)/12) ELSE NULL END AS YEAR
			,CASE WHEN TNP.REF_NONAKTIF_PEG_RNP_KODE = 1 THEN TRUNC(MOD(MONTHS_BETWEEN(TNP.TNP_TANGGAL_MULAI,MPG_TGL_LAHIR),12)) ELSE NULL END AS MONTH
			,CASE WHEN TNP.REF_NONAKTIF_PEG_RNP_KODE = 1 THEN TRUNC(TNP.TNP_TANGGAL_MULAI-ADD_MONTHS(MPG_TGL_LAHIR,TRUNC(MONTHS_BETWEEN(TNP.TNP_TANGGAL_MULAI,MPG_TGL_LAHIR)/12)*12+TRUNC(MOD(MONTHS_BETWEEN(TNP.TNP_TANGGAL_MULAI,MPG_TGL_LAHIR),12))))  ELSE NULL END AS DAY
			FROM MST_PEGAWAI MP
			LEFT JOIN TRANS_NONAKTIF_PEGAWAI TNP ON TNP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE 
			WHERE MP.MPG_KODE = '".$kode_pegawai."'";
		$query= $this->db->query($sql);
		$result = $query->row_array();
		return $result;
	}
}
/* 
 * End of file trans_penugasan_pegawai_model.php 
 * Location: /application/modules/sdm/models/mst_pegawai_model.php 
 */ 
