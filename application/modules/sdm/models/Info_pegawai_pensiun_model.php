<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Info_pegawai_pensiun_model extends MY_Model {

	public function __construct() {
		parent::__construct();

		$this->db = $this->load->database('sdm', true);
	}

	function dbGetData($params = array()) {
		$fungsi_dashboard2_simetris = !empty($params['ws_function'])?$params['ws_function']:'';
		$periodeFilter = $params['periodeFilter'];
		$tglMulaiRangePencarian = $params['tglMulaiRangePencarian'];
		$tglSelesaiRangePencarian = $params['tglSelesaiRangePencarian'];
		$jenisTglMulaiPensiun = $params['jenisTglMulaiPensiun'];
		// $addWhere[] = "((TRUNC(TSD.TSD_TGL_AKHIR) BETWEEN TRUNC(SYSDATE) AND ADD_MONTHS(TRUNC(SYSDATE), $periodeFilter)) OR (TRUNC(TSD.TSD_TGL_AKHIR) < TRUNC(SYSDATE)))";
		//$addWhere[] = "TRUNC(SYSDATE) BETWEEN SUB_TGP.TGP_TGL_SKMULAI AND ADD_MONTHS(TRUNC(SYSDATE), $periodeFilter)--LAST_DAY(ADD_MONTHS(SUB_TGP.TGP_TGL_SKMULAI, NVL(SUB_TGP.TGP_MASA_JABATAN, 0)))";

		$whereOuter = "
			CASE 
				WHEN TBL.TNP_ID IS NOT NULL THEN TBL.TNP_TANGGAL_MULAI
				ELSE ADD_MONTHS(TBL.MPG_TGL_LAHIR, (12 * TBL.BATAS_USIA_PENSIUN)) 
			END
		";
		if($periodeFilter != ''){
			$whereOuter .= " BETWEEN TRUNC(SYSDATE) AND ADD_MONTHS(TRUNC(SYSDATE), $periodeFilter)";
		}elseif($tglMulaiRangePencarian != '' && $tglSelesaiRangePencarian != ''){
			$whereOuter .= " BETWEEN TRUNC(TO_DATE('".$tglMulaiRangePencarian."', 'MM-YYYY'), 'MM') AND LAST_DAY(TO_DATE('".$tglSelesaiRangePencarian."', 'MM-YYYY'))";
		}
		if(!empty($whereOuter)) {
			$whereOuter = "WHERE " . $whereOuter;
		}

		if($jenisTglMulaiPensiun == 'tetap'){
			$addWhereMain[] = "TNP.TNP_ID IS NOT NULL ";			
		}
		if($jenisTglMulaiPensiun == 'estimasi'){
			$addWhereMain[] = "TNP.TNP_ID IS NULL ";
		}

		$addWhereMain[] = "MP.MPG_IS_PENSIUN = '0'";
		$addWhereMain[] = "MP.MPG_ISAKTIF = '1'";
		$addWhereMain[] = "RSP.RSPG_IS_OUTSOURCHING != '1'";
		if(!empty($params['tipeNaker'])) {
			$tipeNaker = $params['tipeNaker'];
			$addWhereMain[] = "RJTK.RJKTK_TIPE = '$tipeNaker'";
		}

		$whereMain = "";
		if(!empty($addWhereMain)) {
			$whereMain = "WHERE " . implode("AND ", $addWhereMain);
		}

		$tambahan_awal = '';
		$tambahan_akhir = '';
		if($fungsi_dashboard2_simetris == 'sdm/loadPegawaiAkanPensiunGrafikBar'){
			$tambahan_awal = "SELECT TBL_2.KELOMPOK_DASHBOARD_TEXT, COUNT(TBL_2.KELOMPOK_DASHBOARD_TEXT) AS JUMLAH  FROM(";
			$tambahan_akhir = ") TBL_2
			GROUP BY TBL_2.KELOMPOK_DASHBOARD_TEXT";
		}

		$sql = "
		{$tambahan_awal}
		SELECT 
			TBL.* 
			,CASE 
				WHEN  TBL.TNP_ID IS NOT NULL THEN TO_CHAR(TBL.TNP_TANGGAL_MULAI, 'DD-MM-YYYY')
				ELSE TO_CHAR(ADD_MONTHS(TBL.MPG_TGL_LAHIR, (12 * TBL.BATAS_USIA_PENSIUN)), 'DD-MM-YYYY') 
			END \"tanggalPensiun\"
			,CASE 
				WHEN TBL.TNP_ID IS NOT NULL THEN TBL.TNP_TANGGAL_MULAI
				ELSE ADD_MONTHS(TBL.MPG_TGL_LAHIR, (12 * TBL.BATAS_USIA_PENSIUN)) 
			END \"tanggalPensiunSort\"	
			,ROUND((LAST_DAY(ADD_MONTHS(TBL.MPG_TGL_LAHIR, (12 * TBL.BATAS_USIA_PENSIUN))) - TBL.TGP_TGL_SKMULAI)/365) \"masaBaktiTahun\"
			,CASE 
				WHEN  TBL.TNP_ID IS NOT NULL THEN TBL.TNP_TANGGAL_MULAI - TRUNC(SYSDATE)
				ELSE ADD_MONTHS(TBL.MPG_TGL_LAHIR, (12 * TBL.BATAS_USIA_PENSIUN)) - TRUNC(SYSDATE) 
			END \"sisaHariAktif\"
		FROM (
			SELECT 
				MP.MPG_KODE \"kodePegawai\"
				,MP.MPG_NIP \"nip\"
				,TRIM(MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' || MP.MPG_GELAR_BELAKANG ELSE '' END) \"nama\"
				,CASE WHEN MP.MST_SMF_MSMF_KODE IS NOT NULL THEN MS.MSMF_NAMA ELSE MU.MSU_NAMA END \"namaSatkerKsm\"
				,RJTK.RJKTK_NAMA \"namaProfesi\"
				,TO_CHAR(TGP.TGP_TGL_SKMULAI, 'DD-MM-YYYY') \"tanggalMulai\"
				,TGP.TGP_TGL_SKMULAI \"tanggalMulaiSort\"

				--,LAST_DAY(ADD_MONTHS(TGP.TGP_TGL_SKMULAI, TGP.TGP_MASA_JABATAN)) \"tanggalSelesai\"
				--,ROUND((LAST_DAY(ADD_MONTHS(TGP.TGP_TGL_SKMULAI, TGP.TGP_MASA_JABATAN)) - TGP.TGP_TGL_SKMULAI)/365) \"masaBaktiTahun\"
				,MPG_TGL_LAHIR \"tanggalLahir\"
				,ROUND((TRUNC(SYSDATE) - TRUNC(MP.MPG_TGL_LAHIR))/365) \"umur\"
				,RJJS.RJJABS_NAMA \"namaJabatanStruktural\"
				,RJJF.RJJABF_NAMA \"namaJabatanFungsional\"
				,CASE 
					WHEN TNP.TNP_ID IS NOT NULL
						THEN '1'
					ELSE '0'
					END \"isAlreadyPreparedForPensiun\"
				,TNP.TNP_ID \"idNonAktif\"
				,TNP.TNP_ID
				,MPG_TGL_LAHIR
				,TNP.TNP_TANGGAL_MULAI
				--JIKA TIDAK ADA DI SETTINGAN, DEFAULT USIA PENSIUN 58
				,COALESCE(TJFP.SMPJ_BATAS_USIA_PENSIUN, 58) AS BATAS_USIA_PENSIUN
				,CASE WHEN (RJJABF_KELOMPOK_JAB not in ('1','2') OR RJJABF_KELOMPOK_JAB IS NULL) THEN 'DIBAWAH MADYA'
					WHEN RJJABF_KELOMPOK_JAB = 1 THEN 'AHLI UTAMA' 
					WHEN RJJABF_KELOMPOK_JAB = 2 THEN 'AHLI MADYA' 
				END AS KELOMPOK_DASHBOARD_TEXT
				,TGP.TGP_TGL_SKMULAI
			FROM MST_PEGAWAI MP  
			JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY SUB_TGP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TGP.TGP_TGL_SKMULAI ASC) RN
					,SUB_TGP.*
				FROM TRANS_GOLONGAN_PEGAWAI SUB_TGP
				JOIN MST_PEGAWAI SUB_MP ON SUB_MP.MPG_KODE = SUB_TGP.MST_PEGAWAI_MPG_KODE
				WHERE TRUNC(SYSDATE) BETWEEN SUB_TGP.TGP_TGL_SKMULAI AND SYSDATE
			) TGP ON MP.MPG_KODE = TGP.MST_PEGAWAI_MPG_KODE AND TGP.RN = 1
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
					,SUB_TUP.* 
				FROM TRANS_UNIT_PEGAWAI SUB_TUP
				WHERE TRUNC(SYSDATE) BETWEEN TRUNC(SUB_TUP.TUP_TGL_SKMULAI) AND TRUNC(NVL(SUB_TUP.TUP_TGL_SKAKHIR, SYSDATE))
			) TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TUP.RN = 1
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY SUB_TK.MST_PEG_MPG_KODE ORDER BY SUB_TK.TKTK_TGL_AWAL DESC) RN
					,SUB_TK.* 
				FROM TRANS_KETENAGAKERJAAN SUB_TK
				WHERE TRUNC(SYSDATE) BETWEEN TRUNC(SUB_TK.TKTK_TGL_AWAL) AND TRUNC(NVL(SUB_TK.TKTK_TGL_AKHIR, SYSDATE))
			) TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.RN = 1
			LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJTK ON RJTK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
			LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
			LEFT JOIN MST_SMF MS ON MP.MST_SMF_MSMF_KODE = MS.MSMF_KODE
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY SUB_TJSP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TJSP.TJSPEG_TGL_SKMULAI DESC) RN
					,SUB_TJSP.* 
					,SMPJ.SMPJ_BATAS_USIA_PENSIUN
				FROM TRANS_JAB_STRUK_PEG SUB_TJSP
				LEFT JOIN SET_MASA_PENSIUN_JABATAN SMPJ ON SMPJ.REF_JNS_JB_STR_RJJABS_KODE = SUB_TJSP.REF_JNS_JB_STR_RJJABS_KODE
				WHERE TRUNC(SYSDATE) BETWEEN SUB_TJSP.TJSPEG_TGL_SKMULAI AND SYSDATE
					AND TRUNC(SYSDATE) BETWEEN SMPJ.SMPJ_TGL_AWAL AND SMPJ.SMPJ_TGL_AKHIR
			) TJSP ON TJSP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TJSP.RN = 1
			LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJJS ON RJJS.RJJABS_KODE = TJSP.REF_JNS_JB_STR_RJJABS_KODE
			LEFT JOIN (
				SELECT 
					ROW_NUMBER() OVER (PARTITION BY SUB_TJFP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TJFP.TJFPEG_TGL_SKMULAI DESC) RN
					,SUB_TJFP.* 
					,SMPJ.SMPJ_BATAS_USIA_PENSIUN
				FROM TRANS_JAB_FUNGSIONAL_PEG SUB_TJFP
				LEFT JOIN SET_MASA_PENSIUN_JABATAN SMPJ ON SMPJ.REF_JN_JB_FNG_RJJABF_KODE = SUB_TJFP.REF_JN_JB_FNG_RJJABF_KOD
				WHERE TRUNC(SYSDATE) BETWEEN SMPJ.SMPJ_TGL_AWAL AND SMPJ.SMPJ_TGL_AKHIR
			) TJFP ON TJFP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND TJFP.RN = 1
			LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
			LEFT JOIN TRANS_NONAKTIF_PEGAWAI TNP ON MP.MPG_KODE = TNP.MST_PEGAWAI_MPG_KODE --AND ROWNUM = 1
			INNER JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
			$whereMain
		) TBL
		{$whereOuter}
		ORDER BY \"sisaHariAktif\"
		{$tambahan_akhir}
		";

		$query = $this->db->query($sql);

		return $query;
	}
	public function cekStatusAktif($kode_pegawai)
    {
    	$this->db->select('MPG_ISAKTIF');
    	$query = $this->db->get_where('MST_PEGAWAI', array('MPG_KODE'=>$kode_pegawai));
    	$row = $query->row_array();
    	return $row;
    }

	public function simpanPenonaktifan($kode_pegawai, $data_simpan, $action)
    {
    	$this->db->trans_begin();

    			//echo "<pre>"; var_dump($data_simpan);

    	if($data_simpan['alasanPenonaktifan'] == '2'){ //2 = pensiun 
			$sql = "UPDATE TRANS_SIP_DOKTER
					SET TSD_TGL_AKHIR = TO_DATE('".$data_simpan['tglMulaiPenonaktifan']."', 'DD-MM-YYYY')
					WHERE MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."' AND TSD_TGL_AKHIR > TO_DATE('".$data_simpan['tglMulaiPenonaktifan']."', 'DD-MM-YYYY')";
			//var_dump($sql);
			$query = $this->db->query($sql);
		}

					//die();

    	$userId = $this->session->userdata('userid');

    	$this->db->set('REF_NONAKTIF_PEG_RNP_KODE', $data_simpan['alasanPenonaktifan']);
    	$this->db->set('TNP_KETERANGAN', $data_simpan['keteranganPenonaktifan']);
    	$this->db->set('TNP_TANGGAL_MULAI', "TO_DATE('" . $data_simpan['tglMulaiPenonaktifan'] . "', 'DD-MM-YYYY')", FALSE);
    	$this->db->set('TNP_NOSURAT', $data_simpan['noSuratPenonaktifan']);
    	if($data_simpan['namaFileSurat'] != ''){
    		$this->db->set('TNP_FILE_SURAT', $data_simpan['namaFileSurat']);
    	}
		$this->db->set('TNP_TANGGAL_PENGAJUAN', "TO_DATE('" . $data_simpan['tglPengajuanPenonaktifan'] . "', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TNP_LASTUPDATE', 'SYSDATE', false);
	    $this->db->set('TNP_USERUPDATE', $userId);
    	$this->db->set('MST_PEGAWAI_MPG_KODE', $kode_pegawai);

    	if($action == 'create'){
    		$nextValSc = $this->ora_get_sequence('SC_TRANS_NONAKTIF_PEGAWAI');
    		$this->db->set('TNP_ID', $nextValSc);
    		$this->db->set('RJPENG_IS_VERIF', '1');
			$this->db->set('RJPENG_TGL_VERIF', 'SYSDATE', false);
			$this->db->set('MST_PEGAWAI_MPG_KODE_VERIF', $data_simpan['mpgKodeVerif']);

    		$this->db->set('TNP_INSERTDATE', 'SYSDATE', false);
	    	$this->db->set('TNP_USERINSERT', $userId);
    		$cmd = $this->db->insert('TRANS_NONAKTIF_PEGAWAI');
    	}
    	else{
    		$this->db->where('MST_PEGAWAI_MPG_KODE', $kode_pegawai);
    		$cmd = $this->db->update('TRANS_NONAKTIF_PEGAWAI');
    	}

		if ($cmd) {
			$this->db->trans_commit();
			$ret = array('status'=>'1',
	    					'msg'=>'Berhasil mempersiapkan pensiun.',
	    					);
		} else {	
			$ret = array('status'=>'0',
	    					'msg'=>'Terjadi kesalahaan saat menyimpan ke database.',
	    					);
		}
		return $ret;
    }
    public function getDataNonAktifByMPG($kodePegawai)
    {
    	$this->db->select('MST_PEGAWAI_MPG_KODE');
    	$query = $this->db->get_where('TRANS_NONAKTIF_PEGAWAI', array('MST_PEGAWAI_MPG_KODE'=>$kodePegawai));
    	$row = $query->row_array();
    	if(!empty($row)){
    		return $row['MST_PEGAWAI_MPG_KODE'];
    	}
    	else{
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
    public function getTransNonAktifByMPG($kodePegawai)
    {
    	$this->db->select("TO_CHAR(TNP_TANGGAL_MULAI, 'DD-MM-YYYY') \"tglMulaiPenonaktifan\", TNP_NOSURAT \"noSuratPenonaktifan\", TO_CHAR(TNP_TANGGAL_PENGAJUAN, 'DD-MM-YYYY') \"tglPengajuanPenonaktifan\"");
    	$query = $this->db->get_where('TRANS_NONAKTIF_PEGAWAI', array('MST_PEGAWAI_MPG_KODE'=>$kodePegawai));
    	$row = $query->row_array();
    	if(!empty($row)){
    		return $row;
    	}
    	else{
    		return '';
    	}
    }
    public function getFilePensiunById($id)
    {
    	$this->db->select('TNP_FILE_SURAT');
    	$query = $this->db->get_where('TRANS_NONAKTIF_PEGAWAI', array('TNP_ID'=>$id));
    	$row = $query->row_array();
    	if(!empty($row)){
    		return $row['TNP_FILE_SURAT'];
    	}
    	else{
    		return FALSE;
    	}	
    }
}

/*
 * End of file laporan_ringkas_kehadiran_model.php
 * Location: /application/modules/sdm/models/mst_pegawai_model.php
 */
