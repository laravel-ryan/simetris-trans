<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/*
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 *             Nanang           File created
 * 25-08-2022  Devita           Penambahan fitur upload lewat scan barcode (6027)   
 * 01-09-2022  Devita           Penambahan pencarian berdasarkan kode ruang
 */
class Mst_ruang_rs_model extends MY_Model {
	public function __construct(){
		parent::__construct();
	}

	public function getDataMasterRuang( $params = array() )
	{
		if( !empty( $params['searchKodeRuang'] ) ){
			$clause[] = "LOWER(MRR.MSRRS_KODE) LIKE '%" .strtolower($params['searchKodeRuang']). "%'";
		}
		if( !empty( $params['searchNamaRuang'] ) ){
			$clause[] = "LOWER(MRR.MSRRS_NAMA) LIKE '%" .strtolower($params['searchNamaRuang']). "%'";
		}
		if( !empty( $params['searchKodeGedung'] ) ){
			$clause[] = "MRR.MST_GEDUNG_MPGE_KODE = '" .$params['searchKodeGedung']. "'";
		}
		if( !empty( $params['searchKodeFungsiRuang'] ) ){
			$clause[] = "MRR.REF_FUNGSI_RUANG_RFR_KODE = '" .$params['searchKodeFungsiRuang']. "'";
		}
		if( !empty( $params['searchKodeUnit'] ) ){
			$clause[] = "MRR.MST_UNIT_MSU_KODE LIKE '" .$params['searchKodeUnit']. "%'";
		}

		# n_n
		# 31/07/2025
		# Add filter pencarian by status aktif
		if( isset($params['searchStatusAktif']) ) {
			$clause[] = "NVL(MRR.MSRRS_ISAKTIF,'0') = '" .$params['searchStatusAktif']. "'";
		}

		$where = "";
		if( isset($clause) ){
			$where = "WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("SELECT
			MRR.MSRRS_KODE AS KODE,
			MRR.MSRRS_NAMA AS NAMA_RUANG,
			MRR.MSRRS_KODE_INVENT AS KODE_INVENTARIS,
			MRR.MST_GEDUNG_MPGE_KODE AS KODE_GEDUNG,
			MGD.MPGE_NAMA AS GEDUNG,
			MRR.MSRRS_LANTAI AS LANTAI,
			MRR.REF_FUNGSI_RUANG_RFR_KODE AS KODE_FUNGSI_RUANG,
			RFR.RFR_NAMA AS NAMA_FUNGSI_RUANG,
			MRR.MST_UNIT_MSU_KODE AS KODE_UNIT,
			MSU.MSU_NAMA AS NAMA_UNIT,
			MRR.MST_PEG_MPG_KODE_PJ AS KODE_PEGAWAI_PJ,
			TRIM(MPG_PJ.MPG_GELAR_DEPAN ||' '|| INITCAP(MPG_PJ.MPG_NAMA) ||' '|| MPG_PJ.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_PJ,
			--MSU.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI_KEPALA,
			--TRIM(MPG_K.MPG_GELAR_DEPAN ||' '|| INITCAP(MPG_K.MPG_NAMA) ||' '|| MPG_K.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_KEPALA,
			NVL(MRR.MSRRS_ISAKTIF,0) AS STATUS,
			MRR.MSRRS_PARENT AS PARENT_ID,
			MRR.MSRRS_KAPASITAS AS KAPASITAS,
			MRR.MSRRS_PHOTO AS PHOTO,
			MRR.MSRRS_KODE AS ACTION,
			--MSU.MSU_KODE AS KODE_BAGIAN,
			MRR.MSRRS_KODE_BAGIAN AS KODE_BAGIAN,
			MRR.MSRRS_LUAS as LUAS_RUANG,
			UNT.NAMA_PEGAWAI AS NAMA_PEGAWAI_KEPALA,
			UNT.KODE_PEGAWAI AS KODE_PEGAWAI_KEPALA
		FROM MST_RUANG_RS MRR
		LEFT JOIN MST_PLY_GEDUNG MGD ON MGD.MPGE_KODE = MRR.MST_GEDUNG_MPGE_KODE
		LEFT JOIN REF_FUNGSI_RUANG RFR ON RFR.RFR_KODE = MRR.REF_FUNGSI_RUANG_RFR_KODE
		LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = MRR.MST_UNIT_MSU_KODE
		LEFT JOIN MST_PEGAWAI MPG_PJ ON MPG_PJ.MPG_KODE = MRR.MST_PEG_MPG_KODE_PJ
		LEFT JOIN MST_PEGAWAI MPG_K ON MPG_K.MPG_KODE = MSU.MST_PEGAWAI_MPG_KODE
		LEFT JOIN(
			SELECT DISTINCT
				MU.MSU_KODE AS KODE_UNIT
				,MU.MSU_NAMA AS NAMA_UNIT	
				,MPG.MPG_KODE AS KODE_PEGAWAI
				,TRIM(MPG.MPG_GELAR_DEPAN ||' '|| INITCAP(MPG.MPG_NAMA) ||' '|| MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
			FROM MST_UNIT MU 
			INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MU.MST_PEGAWAI_MPG_KODE
			LEFT JOIN TRANS_JAB_FUNGSIONAL_PEG TJFP ON TJFP.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE AND TJFP.MST_UNIT_MSU_KODE = MU.MSU_KODE
			LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD 
		)UNT ON UNT.KODE_UNIT = SUBSTR(MRR.MST_UNIT_MSU_KODE,0,4)
		$where
		ORDER BY MRR.MSRRS_KODE_INVENT");
		return $query;
	}

	public function getDataGedung()
	{
		$query = $this->db->query("SELECT MPGE_KODE, MPGE_NAMA,	MPGE_KODE_INVENT FROM MST_PLY_GEDUNG WHERE NVL(MPGE_ISAKTIF,0) = 1 	ORDER BY MPGE_NAMA ASC");
		return $query;
	}

	public function getDataFungsiRuang()
	{
		$query = $this->db->query("SELECT RFR_KODE, RFR_NAMA FROM REF_FUNGSI_RUANG ORDER BY RFR_NAMA ASC");
		return $query;
	}

	public function getUnitKerja()
	{
		$query = $this->db->query("SELECT MSU_KODE  AS KODE
		        ,MSU_PARENT AS KODE_PARENT
		        ,REPLACE(LPAD('- ', (LENGTH(MSU_PARENT) * 2), '#'), '#', '&nbsp;') || MSU_NAMA AS NAMA
		FROM MST_UNIT WHERE NVL(MSU_ISAKTIF,0) = 1 START WITH MSU_PARENT IS NULL 
		CONNECT BY NOCYCLE PRIOR MSU_KODE = MSU_PARENT
		ORDER SIBLINGS BY MSU_KODE");
		return $query;
	}

	public function getDataPegawai()
	{
		$query = $this->db->query("SELECT
			MPG.MPG_KODE AS KODE_PEGAWAI,
			TRIM(MPG.MPG_GELAR_DEPAN ||' '|| INITCAP(MPG.MPG_NAMA) ||' '|| MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI,
			TUP.MST_UNIT_MSU_KODE AS KODE_UNIT,
			MSU.MSU_NAMA AS NAMA_UNIT
		FROM MST_PEGAWAI MPG
		INNER JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE AND NVL(TUP.TUP_ISAKTIF,0) = 1
		LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
		WHERE NVL(MPG.MPG_ISAKTIF,0) = 1 AND NVL(MPG.MPG_IS_MENINGGAL,0) = 0
		ORDER BY MPG.MPG_NAMA ASC");
		return $query;
	}

	public function saveDataRuangRs( $postdata )
	{
		$this->db->set('MSRRS_NAMA', 				$postdata['inputNamaRuang']);
		$this->db->set('MSRRS_KODE_INVENT', 		$postdata['inputKodeInventaris']);
		$this->db->set('MST_GEDUNG_MPGE_KODE', 		$postdata['inputGedungId']);
		$this->db->set('MSRRS_LANTAI', 				$postdata['inputLantai']);
		$this->db->set('REF_FUNGSI_RUANG_RFR_KODE', $postdata['inputFungsiRuangId']);
		$this->db->set('MST_UNIT_MSU_KODE', 		$postdata['inputSatkerId']);
		$this->db->set('MST_PEG_MPG_KODE_PJ', 		$postdata['inputPjId']);
		$this->db->set('MST_PEG_MPG_KODE_KEPALA', 	$postdata['inputPegawaiKepalaId']);
		$this->db->set('MSRRS_KODE_BAGIAN', 		$postdata['inputKodeBagian']);
		$this->db->set('MSRRS_ISAKTIF', 			(!empty($postdata['inputStatusRuang']) ) ? 1 : 0 );
		
		$this->db->set('MSRRS_LASTUPDATE', 			'SYSDATE', FALSE);
		$this->db->set('MSRRS_USERUPDATE', 			$this->session->userdata('userid'));

		if( !empty($postdata['inputKapasitasRuang']) ){
			$this->db->set('MSRRS_KAPASITAS', 			$postdata['inputKapasitasRuang']);
		}

		if( !empty($postdata['inputParent']) ){
			$this->db->set('MSRRS_PARENT', 			$postdata['inputParent']);
		}
		
		$this->db->set('MSRRS_PHOTO', 			$postdata['inputPhoto']);

		if( $postdata['inputHiddenType'] == 'new' )
		{
			$this->db->set('MSRRS_INSERTDATE', 			'SYSDATE', FALSE);
			$this->db->set('MSRRS_USERINSERT', 			$this->session->userdata('userid'));
			$this->db->set('MSRRS_KODE', 			$postdata['inputKodeRuang']);
			$save = $this->db->insert('MST_RUANG_RS');
		}
		else
		{
			$this->db->where('MSRRS_KODE', 			$postdata['inputKodeRuang']);
			$save = $this->db->update('MST_RUANG_RS');
		}

		if( $save ){
			$response["status"] = 1;
			$response["msg"] = "Data Master Ruang berhasil disimpan / diubah";
		}else{
			$response["status"] = 0;
			$response["msg"] = "Data Master Ruang gagal disimpan / diubah";
		}
		return $response;
	}

	public function checkDuplikatKodeRuang($newKodeRuang,$oldKodeRuang = null)
	{
		if( $oldKodeRuang != null && $newKodeRuang == $oldKodeRuang ){
			return FALSE;
		}

		if( $oldKodeRuang ){
			$this->db->where('MSRRS_KODE <>', $oldKodeRuang);
		}
		$this->db->where('MSRRS_KODE', $newKodeRuang);
		$query = $this->db->get('MST_RUANG_RS');
		if( $query->num_rows() > 0 ){
			return TRUE;
		}
		return FALSE;
	}

	public function getSettingFileSharingServer($settingName) {
		$query = $this->db->query("SELECT
			SFSSERV_NAMA_FUNGSI AS SETTING_NAME,
			SFSSERV_LOKASI_SERVER AS IP,
			SFSSERV_LOKASI_LOKAL AS LOCAL_FOLDER,
			SFSSERV_FOLDER AS FOLDER,
			SFSSERV_USERNAME AS USERNAME,
			SFSSERV_PASSWORD AS PASSWORD,
			SFSSERV_PORT AS PORT
		FROM SET_FILE_SHARING_SERVER WHERE SFSSERV_NAMA_FUNGSI ='$settingName' AND NVL(SFSSERV_ISAKTIF,0) = 1");
		return $query->row();
	}

	
	public function getKepalaUnit($param)
	{
		$id_unit = substr($param['kode'],0,4);

		# n_n
		# 03/09/2025
		# replace query untuk dapat kepala unit

		$query = $this->db->query("SELECT DISTINCT
			MU.MSU_KODE AS KODE_UNIT
			,MU.MSU_NAMA AS NAMA_UNIT	
			,MPG.MPG_KODE AS KODE_PEGAWAI
			,TRIM(MPG.MPG_GELAR_DEPAN ||' '|| INITCAP(MPG.MPG_NAMA) ||' '|| MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
		FROM MST_UNIT MU 
		INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MU.MST_PEGAWAI_MPG_KODE
		LEFT JOIN TRANS_JAB_FUNGSIONAL_PEG TJFP ON TJFP.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE AND TJFP.MST_UNIT_MSU_KODE = MU.MSU_KODE
		LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
		WHERE MU.MSU_KODE = '{$id_unit}' 
			--AND NVL(TJFP.TJFPEG_TGL_SKSELESAI,SYSDATE) >= SYSDATE
			--AND TJFP.TJFPEG_ISAKTIF = '1'");
		return $query;
	}

	public function getPJSdm($param)
	{
		$id_unit = substr($param['kode'], 0,4);

		$query = $this->db->query("SELECT MUNIT.MSU_KODE AS KODE_UNIT
										,MUNIT.MSU_NAMA AS NAMA_UNIT									
										,MPG.MPG_KODE AS KODE_PEGAWAI
										,TRIM(MPG.MPG_GELAR_DEPAN ||' '|| INITCAP(MPG.MPG_NAMA) ||' '|| MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
									FROM MST_UNIT MUNIT
									LEFT JOIN TRANS_JAB_FUNGSIONAL_PEG TJFP ON TJFP.MST_UNIT_MSU_KODE = MUNIT.MSU_KODE
									LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
									LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TJFP.MST_PEGAWAI_MPG_KODE
									WHERE (
											(
												RJJF.RJJABF_KATEGORI_JAB = 2
												AND UPPER(RJJF.RJJABF_NAMA) LIKE '%SDM%' OR (MUNIT.MSU_KODE LIKE '20%' AND UPPER(RJJF.RJJABF_NAMA) LIKE '%PENUNJANG NON MEDIS%' )
												)
											OR RJJF.RJJABF_KATEGORI_JAB = 4
											)	
										AND NVL(TJFP.TJFPEG_ISAKTIF, 0) = 1
										AND NVL(MPG.MPG_ISAKTIF, 0) = 1
										AND NVL(MPG.MPG_IS_MENINGGAL, 0) = 0
										AND MUNIT.MSU_KODE LIKE '".$id_unit."%'
										");



		
		return $query;
	}
}



