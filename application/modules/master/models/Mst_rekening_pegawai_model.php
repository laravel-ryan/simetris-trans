<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Model for Master Rekening Pegawai
 * Created : 10 Sep 2014 11:15
 * Author : Nanank
 */ 
class Mst_rekening_pegawai_model extends MY_Model
{
	/**
	 * The Constructor
	 */
	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Get Data Master Rekening Pegawai
	 * @param  string $keyword Kata kunci pencarian
	 * @return Object
	 */
	public function get_data_master_rekening( $keyword = '', $isAktif = null, $order_by = 'id_rekening'  )
	{		
		if( !empty($keyword) ){
			$search[] = "LOWER(MPG_NAMA) LIKE '%" .strtolower($keyword) . "%'";
		}

		if( !empty($isAktif) ){
			$search[] = "NVL(MREKPEG_ISAKTIF,0) = " . $isAktif;
		}

		$where = "";
		if( isset($search) ){
			$where = " WHERE " . implode(" AND ", $search);
		}

		if( $order_by == 'id_rekening' ){
			$orderBy = ' ORDER BY TO_NUMBER(MREKPEG_KODE) DESC';
		}elseif( $order_by = 'nama_pegawai' ){
			$orderBy = 'TRIM(MPG_NAMA) ASC';
		}else{
			$orderBy = 'TRIM(MPG_NAMA) ASC';
		}

		$query = $this->db->query("SELECT 
				REK.*
				,CASE WHEN SUBSTR(REK.JENIS_REKENING,1,1) = 1 THEN 'Ya' ELSE 'Tidak' END GAJI
				,CASE WHEN SUBSTR(REK.JENIS_REKENING,3,1) = 1 THEN 'Ya' ELSE 'Tidak' END REMUN
				,CASE WHEN SUBSTR(REK.JENIS_REKENING,5,1) = 1 THEN 'Ya' ELSE 'Tidak' END LP
			   	,CASE WHEN NVL(TRIM(SUBSTR(REK.JENIS_REKENING,7,1)),0) = 1 THEN 'Ya' ELSE 'Tidak' END TASPEN
				,SUBSTR(REK.JENIS_REKENING,1,1) AS IS_GAJI
				,SUBSTR(REK.JENIS_REKENING,3,1) AS IS_REMUN
				,SUBSTR(REK.JENIS_REKENING,5,1) AS IS_LP
				,NVL(TRIM(SUBSTR(REK.JENIS_REKENING,7,1)),0) AS IS_TASPEN
			FROM
			(
				SELECT 
					MREKPEG_KODE AS rekening_id
					,MREKPEG_NOREK AS nomor_rekening
					,MBA_NAMA AS nama_bank
					,MREKPEG_NAMA_PEMILIK AS nama_pemilik
					,MPG_KODE AS pegawai_id
					,INITCAP(MPG_NAMA) AS nama_pegawai
					,TRIM(MPG_GELAR_DEPAN || ' ' || INITCAP(MPG_NAMA) || ' ' || MPG_GELAR_BELAKANG) AS nama_lengkap_pegawai
					,MPG_NIP AS nip_pegawai
					,TO_CHAR(MREKPEG_TGL_AWAL, 'DD-MM-YYYY') AS tanggal_awal
					,TO_CHAR(MREKPEG_TGL_AKHIR, 'DD-MM-YYYY') AS tanggal_akhir
					,TO_CHAR(MREKPEG_TGL_AWAL, 'YYYY') AS tahun_awal_rekening
					,TO_CHAR(MREKPEG_TGL_AWAL, 'MM') AS bulan_awal_rekening
					,TO_CHAR(MREKPEG_TGL_AKHIR, 'YYYY') AS tahun_akhir_rekening
					,TO_CHAR(MREKPEG_TGL_AKHIR, 'MM') AS bulan_akhir_rekening
					,MPG_GELAR_DEPAN AS gelar_depan
					,MPG_GELAR_BELAKANG AS gelar_belakang
					,MST_BANK_MBA_KODE AS bank_id
					,CASE WHEN NVL(MREKPEG_ISAKTIF, 0) = 1 THEN 'Aktif' ELSE 'Tidak Aktif' END aktif
					,TO_CHAR(MREKPEG_TGL_AWAL - 1, 'DD-MM-YYYY') AS update_tgl_akhir
					,CASE
						WHEN MREKPEG_JNS_REKENING IS NULL THEN '0|0|0'
						ELSE MREKPEG_JNS_REKENING
					END jenis_rekening
					,NVL(MREKPEG_ISAKTIF, 0) AS STATUS_AKTIF
				FROM MST_REKENING_PEG 
				JOIN MST_BANK ON MST_REKENING_PEG.MST_BANK_MBA_KODE = MST_BANK.MBA_KODE
				JOIN MST_PEGAWAI ON MST_REKENING_PEG.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE
				$where 
				$orderBy 
			) REK
		");

		return $query;
	}

	public function get_export_master_rekening( $keyword = null )
	{
		$where = ( $keyword ) ? " AND LOWER(MPG_NAMA) LIKE '%" .strtolower($keyword). "%' " : "";
		$query = $this->db->query("SELECT 
				REK.*
				,CASE WHEN SUBSTR(REK.JENIS_REKENING,1,1) = 1 THEN 'Ya' ELSE 'Tidak' END GAJI
				,CASE WHEN SUBSTR(REK.JENIS_REKENING,3,1) = 1 THEN 'Ya' ELSE 'Tidak' END REMUN
				,CASE WHEN SUBSTR(REK.JENIS_REKENING,5,1) = 1 THEN 'Ya' ELSE 'Tidak' END LP
			   	,CASE WHEN NVL(TRIM(SUBSTR(REK.JENIS_REKENING,7,1)),0) = 1 THEN 'Ya' ELSE 'Tidak' END TASPEN
				,SUBSTR(REK.JENIS_REKENING,1,1) AS IS_GAJI
				,SUBSTR(REK.JENIS_REKENING,3,1) AS IS_REMUN
				,SUBSTR(REK.JENIS_REKENING,5,1) AS IS_LP
				,NVL(TRIM(SUBSTR(REK.JENIS_REKENING,7,1)),0) AS IS_TASPEN
			FROM
			(
				SELECT 
					MREKPEG_KODE AS rekening_id
					,MREKPEG_NOREK AS nomor_rekening
					,MBA_NAMA AS nama_bank
					,MREKPEG_NAMA_PEMILIK AS nama_pemilik
					,MPG_KODE AS pegawai_id
					,INITCAP(MPG_NAMA) AS nama_pegawai
					,TRIM(MPG_GELAR_DEPAN || ' ' || INITCAP(MPG_NAMA) || ' ' || MPG_GELAR_BELAKANG) AS nama_lengkap_pegawai
					,MPG_NIP AS nip_pegawai
					,TO_CHAR(MREKPEG_TGL_AWAL, 'DD-MM-YYYY') AS tanggal_awal
					,TO_CHAR(MREKPEG_TGL_AKHIR, 'DD-MM-YYYY') AS tanggal_akhir
					,MPG_GELAR_DEPAN AS gelar_depan
					,MPG_GELAR_BELAKANG AS gelar_belakang
					,MST_BANK_MBA_KODE AS bank_id
					,CASE WHEN NVL(MREKPEG_ISAKTIF, 0) = 1 THEN 'Aktif' ELSE 'Tidak Aktif' END aktif
					,TO_CHAR(MREKPEG_TGL_AWAL - 1, 'DD-MM-YYYY') AS update_tgl_akhir
					,CASE
						WHEN MREKPEG_JNS_REKENING IS NULL THEN '0|0|0'
						ELSE MREKPEG_JNS_REKENING
					END jenis_rekening
					,NVL(MREKPEG_ISAKTIF, 0) AS STATUS_AKTIF
				FROM MST_REKENING_PEG 
				JOIN MST_BANK ON MST_REKENING_PEG.MST_BANK_MBA_KODE = MST_BANK.MBA_KODE
				JOIN MST_PEGAWAI ON MST_REKENING_PEG.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE
				WHERE NVL(MREKPEG_ISAKTIF, 0) = 1 AND TO_CHAR(MREKPEG_TGL_AKHIR,'YYYY-MM-DD') > TO_CHAR(SYSDATE,'YYYY-MM-DD') $where 
				ORDER BY TRIM(MPG_NAMA) ASC
			) REK
		");
		return $query;
	}

	/**
	 * Get data referensi bank
	 * @return Object
	 */
	public function get_data_bank()
	{	
		$this->db->select('TRIM(MBA_NAMA) AS NAMA, MBA_KODE AS KODE');
		$this->db->where('NVL(MBA_ISAKTIF,0)',1);
		$this->db->order_by('MBA_NAMA','ASC');
		return $this->db->get('MST_BANK');
	}

	/**
	 * Get Data Pegawai
	 * @return Object
	 */
	public function get_data_pegawai()
	{
		$this->db->select('MPG_KODE AS KODE');
		$this->db->select("TRIM(MPG_GELAR_DEPAN || ' ' || INITCAP(MPG_NAMA) || ' ' || MPG_GELAR_BELAKANG) AS NAMA");
		$this->db->select("TRIM(INITCAP(MPG_NAMA)) AS NAMA_PEGAWAI");
		$this->db->select("MPG_NIP AS NIP");
		$this->db->where('NVL(MPG_ISAKTIF,0)',1);
		$this->db->where('NVL(MPG_IS_MENINGGAL,0)',0);
		$this->db->order_by('MPG_NAMA','ASC');
		return $this->db->get('MST_PEGAWAI');
	}

	public function saveRekeningPegawai($postdata, $type_insert = "form")
	{
		$isAktif = (isset($postdata['inputStatusAktif']) && $postdata['inputStatusAktif'] != '') ? 1 : 0;
		$rekGaji = (isset($postdata['inputJenisRekGaji'])) ? 1 : 0;
		$rekRemun = (isset($postdata['inputJenisRekRemun'])) ? 1 : 0;
		$rekLP = (isset($postdata['inputJenisRekLP'])) ? 1 : 0;
		$rekTaspen = (isset($postdata['inputJenisRekTaspen'])) ? 1 : 0;
		$jenisRekening = $rekGaji."|".$rekRemun."|".$rekLP."|".$rekTaspen;


		$kabisatTglAkhir = 0;
		if( ($postdata['inputTahunAkhir']%4) == 0 ){
			$kabisatTglAkhir = 1;
		}
		//pr($postdata);
		$arrTglAkhir = array(
			"01" => 31,
			"02" => 28,
			"03" => 31,
			"04" => 30,
			"05" => 31,
			"06" => 30,
			"07" => 31,
			"08" => 31,
			"09" => 30,
			"10" => 31,
			"11" => 30,
			"12" => 31,
		);

		$tanggalAwal = '01';
		$tanggalAkhir = $arrTglAkhir[$postdata['inputBulanAkhir']];

		if( $postdata['inputBulanAkhir'] == '02' ){
			$tanggalAkhir += $kabisatTglAkhir;
		}

		if( $type_insert == "form"){
			$inputTglAwal = $tanggalAwal."-".$postdata['inputBulanAwal']."-".$postdata['inputTahunAwal'];
			$inputTglAkhir = $tanggalAkhir."-".$postdata['inputBulanAkhir']."-".$postdata['inputTahunAkhir'];
		}elseif( $type_insert == 'import'){
			$inputTglAwal = $postdata['inputTglAwal'];
			$inputTglAkhir = $postdata['inputTglAkhir'];
		}

		$this->db->set('MREKPEG_NOREK',$postdata['inputNomorRekening']);
		$this->db->set('MST_BANK_MBA_KODE',$postdata['inputKodeBank']);
		$this->db->set('MREKPEG_NAMA_PEMILIK',$postdata['inputNamaPemilikRekening']);
		$this->db->set('MST_PEGAWAI_MPG_KODE',$postdata['inputKodePegawai']);
		$this->db->set('MREKPEG_ISAKTIF',$isAktif);
		$this->db->set('MREKPEG_LASTUPDATE','SYSDATE', FALSE);
		$this->db->set('MREKPEG_USERUPDATE',$this->session->userdata('userid'));
		$this->db->set('MREKPEG_TGL_AWAL',"TO_DATE('" .$inputTglAwal ."','DD-MM-YYYY')", FALSE);
		$this->db->set('MREKPEG_TGL_AKHIR',"TO_DATE('" .$inputTglAkhir ."','DD-MM-YYYY')", FALSE);
		$this->db->set('MREKPEG_JNS_REKENING',$jenisRekening);

		if( !empty($postdata['inputRekeningId']) )
		{
			$this->db->where('MREKPEG_KODE', $postdata['inputRekeningId']);
			$save = $this->db->update('MST_REKENING_PEG');
		}
		else
		{
			$sequence = $this->ora_get_sequence('SC_MST_REKENING_PEG');
			$this->db->set('MREKPEG_KODE',$sequence);
			$save = $this->db->insert('MST_REKENING_PEG');
			if($save){
				//$this->updateLastTanggalAwal( $postdata['inputKodePegawai'], $sequence, $postdata['inputTglAwal'],$postdata['inputNomorRekening'] );
			}
		}

		return $save;
	}

	/**
	 * Insert data Rekening Pegawai
	 * @param  Array $arr Array dengan index nama kolom tabel
	 * @return Boolean True if success, false if failed
	 */
	public function create_rekening_pegawai( $arr )
	{
		if( $arr )
		{
			foreach((array)$arr as $field => $value)
			{
				$param = true;
				if( in_array($field, array('MREKPEG_TGL_AWAL','MREKPEG_TGL_AKHIR')) ){
					$param = false;
				}
				$this->db->set($field,$value,$param);
			}

			$nextval = $this->ora_get_sequence('SC_MST_REKENING_PEG');
			$this->db->set('MREKPEG_LASTUPDATE','SYSDATE',FALSE );
			$this->db->set('MREKPEG_USERUPDATE',$this->session->userdata('userid') );
			$this->db->set('MREKPEG_KODE',$nextval);
			if( $this->db->insert('MST_REKENING_PEG') ){
				return $nextval;
			}
			return FALSE;
		}
	}

	/**
	 * Update data rekening pegawai
	 * @param  Array $arr  Array dengan index nama kolom tabel
	 * @param  Integer $kode ID data yg akan diupdate
	 * @return Boolean True if success, false if failed
	 */
	public function update_rekening_pegawai( $arr, $kode )
	{
		if( $arr )
		{
			foreach((array)$arr as $field => $value)
			{
				$param = true;
				if( in_array($field, array('MREKPEG_TGL_AWAL','MREKPEG_TGL_AKHIR')) ){
					$param = false;
				}
				$this->db->set($field,$value,$param);
			}
			$this->db->set('MREKPEG_LASTUPDATE','SYSDATE',FALSE );
			$this->db->set('MREKPEG_USERUPDATE',$this->session->userdata('userid') );
			$this->db->where('MREKPEG_KODE',$kode);
			return $this->db->update('MST_REKENING_PEG');
		}
	}

	public function checkDuplikatRekening( $kodePegawai, $nomorRekening, $rekeningId = null, $checkTglAkhir = FALSE  )
	{
		$this->db->where('MST_PEGAWAI_MPG_KODE',$kodePegawai);
		$this->db->where('MREKPEG_NOREK',$nomorRekening);
		if( $rekeningId ){
			$this->db->where("MREKPEG_KODE <>",$rekeningId);
		}
		if( $checkTglAkhir ){
			$this->db->where("TO_CHAR(MREKPEG_TGL_AKHIR,'YYYY-MM-DD') > ",date('Y-m-d'));
		}
		$query = $this->db->get('MST_REKENING_PEG');
		if($query->num_rows() > 0){
			return TRUE;
		}
		return FALSE;
	}

	# - Kode Pegawai 1
	# - Jenis Rekening 1
	# - Kode Bank 1
	# - Id Rekening null
	# 
	# - Kode Pegawai 1
	# - Jenis Rekening 1
	# - Kode Bank 2
	# - Id Rekening null
	public function checkDuplikatJenisRekening($kodePegawai, $jenisRekening, $norekBank, $rekeningId = null)
	{
		$notIn = ($rekeningId) ? " AND REK.REKENING_ID <> $rekeningId" : "";
		$query = $this->db->query("SELECT 
			*
		FROM (
			SELECT 
				 NVL(SUBSTR(REK.MREKPEG_JNS_REKENING,1,1),0) AS GAJI
				,NVL(SUBSTR(REK.MREKPEG_JNS_REKENING,3,1),0) AS REMUN
				,NVL(SUBSTR(REK.MREKPEG_JNS_REKENING,5,1),0) AS LP
				,NVL(TRIM(SUBSTR(REK.JENIS_REKENING,7,1)),0) AS TASPEN
				,REK.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
				,REK.MREKPEG_KODE AS REKENING_ID
				,TRIM(PEG.MPG_GELAR_DEPAN || ' ' || INITCAP(PEG.MPG_NAMA) || ' ' || PEG.MPG_GELAR_BELAKANG) AS NAMA_LENGKAP_PEGAWAI
				,NVL(MREKPEG_ISAKTIF, 0) AS IS_AKTIF
				,TO_CHAR(MREKPEG_TGL_AKHIR,'YYYY-MM-DD') AS TGL_AKHIR
				,MREKPEG_NOREK AS NOREK
			FROM MST_REKENING_PEG REK
			LEFT JOIN MST_PEGAWAI PEG ON PEG.MPG_KODE = REK.MST_PEGAWAI_MPG_KODE
			WHERE NVL(REK.MREKPEG_ISAKTIF,0) = 1 
		) REK
		WHERE REK.KODE_PEGAWAI =  $kodePegawai  AND REK." . strtoupper($jenisRekening) ." = 1 AND REK.NOREK <> '$norekBank'" . $notIn);
		return $query;
	}


	public function checkDuplikatRekenings($idPegawai,$idBank,$noRek,$tglAwal,$tglAkhir, $idRekening = null)
	{
		$this->db->where('MST_PEGAWAI_MPG_KODE',$idPegawai);
		$this->db->where('MST_BANK_MBA_KODE',$idBank);
		$this->db->where('MREKPEG_NOREK',$noRek);
		#$this->db->where("TO_CHAR(MREKPEG_TGL_AWAL,'DD-MM-YYYY')",$tglAwal);
		#$this->db->where("TO_CHAR(MREKPEG_TGL_AKHIR,'DD-MM-YYYY')",$tglAkhir);
		$this->db->where('NVL(MREKPEG_ISAKTIF,0)',1);
		if( $idRekening ){
			$this->db->where("MREKPEG_KODE <>",$idRekening);
		}
		$query = $this->db->get('MST_REKENING_PEG');
		if($query->num_rows() > 0){
			return FALSE;
		}
		return TRUE;
	}

	public function getLastTglAKhir( $pegawaiId )
	{
		$this->db->select("MAX( TO_CHAR(MREKPEG_TGL_AKHIR,'YYYY-MM-DD') ) AS TGL_AKHIR", FALSE);
		$this->db->where("MST_PEGAWAI_MPG_KODE", $pegawaiId);
		$this->db->where("NVL(MREKPEG_ISAKTIF,0)", 1, FALSE);
		$query = $this->db->get('MST_REKENING_PEG');
		if($query->num_rows() > 0){
			$result = $query->row();
			return $result->TGL_AKHIR;
		}
		return FALSE;
	}

	public function updateLastTanggalAwal( $pegawai_id, $kode_rek, $tgl_awal, $norek = "" )
	{
		$query = $this->db->query("SELECT
									A.MREKPEG_KODE,
									A.MREKPEG_TGL_AKHIR,
									TO_CHAR((A.MREKPEG_TGL_AKHIR-1),'DD/MM/YYYY')||' 23:59:59' AS TGL_AKHIR	
								FROM MST_REKENING_PEG A
								JOIN (
									SELECT 
										MAX( TO_NUMBER(B.MREKPEG_KODE) ) AS MREKPEG_KODE
									FROM MST_REKENING_PEG B 
									WHERE B.MST_PEGAWAI_MPG_KODE = '$pegawai_id' AND B.MREKPEG_KODE < $kode_rek AND B.MREKPEG_JNS_REKENING = '1|1|1'
								) B ON B.MREKPEG_KODE = A.MREKPEG_KODE
								WHERE A.MST_PEGAWAI_MPG_KODE = '$pegawai_id'");
		if( $query->num_rows() > 0 )
		{
			$lastdata = $query->row();
			$setTglAkhir = date('d/m/Y H:i:s',(strtotime ( '-1 day' , strtotime ( $tgl_awal) ) ));
			
			$this->db->set('MREKPEG_TGL_AKHIR', "TO_DATE('$setTglAkhir','DD/MM/YYYY HH24:MI:SS')", FALSE);
			$this->db->where('MREKPEG_KODE', $lastdata->MREKPEG_KODE);
			$this->db->update('MST_REKENING_PEG');
		}
	}

	public function isDuplikatJenisRekening( $kodePegawai, $jenisRekening, $tglAwal = null, $rekeningId = null )
	{
		$whereRekening = "";
		if( $rekeningId ){
			$whereRekening = " AND REK.REKENING_ID != " . $rekeningId;
		}

		$whereTgl = "";
		if($tglAwal){
			$whereTgl = " AND TGL_AKHIR > '" .dateReverse($tglAwal). "' ";
		}

		$jenisRekening = " AND REK." . strtoupper($jenisRekening) ." = 1 ";
		$query = $this->db->query("SELECT 
			*
		FROM (
			SELECT 
				 NVL(SUBSTR(REK.MREKPEG_JNS_REKENING,1,1),0) AS GAJI
				,NVL(SUBSTR(REK.MREKPEG_JNS_REKENING,3,1),0) AS REMUN
				,NVL(SUBSTR(REK.MREKPEG_JNS_REKENING,5,1),0) AS LP
				,REK.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
				,REK.MREKPEG_KODE AS REKENING_ID
				,TRIM(PEG.MPG_GELAR_DEPAN || ' ' || INITCAP(PEG.MPG_NAMA) || ' ' || PEG.MPG_GELAR_BELAKANG) AS NAMA_LENGKAP_PEGAWAI
				,NVL(MREKPEG_ISAKTIF, 0) AS IS_AKTIF
				,TO_CHAR(MREKPEG_TGL_AKHIR,'YYYY-MM-DD') AS TGL_AKHIR
			FROM MST_REKENING_PEG REK
			LEFT JOIN MST_PEGAWAI PEG ON PEG.MPG_KODE = REK.MST_PEGAWAI_MPG_KODE
			WHERE NVL(REK.MREKPEG_ISAKTIF,0) = 1 
		) REK
		WHERE REK.IS_AKTIF = 1 AND REK.KODE_PEGAWAI =  $kodePegawai $jenisRekening $whereRekening $whereTgl");
		return $query;
	}

	public function getDetailRekening($id)
	{
		$query = $this->db->query("SELECT 
				REK.*
				,SUBSTR(REK.JENIS_REKENING,1,1) AS GAJI
				,SUBSTR(REK.JENIS_REKENING,3,1) AS REMUN
				,SUBSTR(REK.JENIS_REKENING,5,1) AS LP
				,NVL(TRIM(SUBSTR(REK.JENIS_REKENING,7,1)),0) AS TASPEN
			FROM
			(
				SELECT 
					MREKPEG_KODE AS REKENING_ID
					,MREKPEG_NOREK AS NOMOR_REKENING
					,MREKPEG_NAMA_PEMILIK AS NAMA_PEMILIK_REKENING
					,MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
					,MPG_NIP AS NIP_PEGAWAI
					,TO_CHAR(MREKPEG_TGL_AWAL, 'DD-MM-YYYY') AS TANGGAL_AWAL
					,TO_CHAR(MREKPEG_TGL_AKHIR, 'DD-MM-YYYY') AS TANGGAL_AKHIR
					,TO_CHAR(MREKPEG_TGL_AWAL, 'YYYY') AS TAHUN_AWAL_REKENING
					,TO_CHAR(MREKPEG_TGL_AWAL, 'MM') AS BULAN_AWAL_REKENING
					,TO_CHAR(MREKPEG_TGL_AKHIR, 'YYYY') AS TAHUN_AKHIR_REKENING
					,TO_CHAR(MREKPEG_TGL_AKHIR, 'MM') AS BULAN_AKHIR_REKENING
					,MST_BANK_MBA_KODE AS KODE_BANK
					,NVL(MREKPEG_ISAKTIF, 0) AS STATUS_AKTIF
					,CASE
						WHEN MREKPEG_JNS_REKENING IS NULL THEN '0|0|0|0'
						ELSE MREKPEG_JNS_REKENING
					END JENIS_REKENING
				FROM MST_REKENING_PEG 
				JOIN MST_BANK ON MST_REKENING_PEG.MST_BANK_MBA_KODE = MST_BANK.MBA_KODE
				JOIN MST_PEGAWAI ON MST_REKENING_PEG.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE
			) REK
			WHERE REK.REKENING_ID = $id
		");
		return $query;
	}

	public function getJenisRekening($kodePegawai, $jenisRekening = 'GAJI', $norek = "")
	{
		$whereNorek = ($norek) ? " AND REK.NOREK " . $norek : "";
		$query = $this->db->query("SELECT 
				*
			FROM (
				SELECT 
					 NVL(SUBSTR(REK.MREKPEG_JNS_REKENING,1,1),0) AS GAJI
					,NVL(SUBSTR(REK.MREKPEG_JNS_REKENING,3,1),0) AS REMUN
					,NVL(SUBSTR(REK.MREKPEG_JNS_REKENING,5,1),0) AS LP
					,NVL(TRIM(SUBSTR(REK.JENIS_REKENING,7,1)),0) AS TASPEN
					,REK.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
					,REK.MREKPEG_KODE AS REKENING_ID
					,TRIM(PEG.MPG_GELAR_DEPAN || ' ' || INITCAP(PEG.MPG_NAMA) || ' ' || PEG.MPG_GELAR_BELAKANG) AS NAMA_LENGKAP_PEGAWAI
					,NVL(MREKPEG_ISAKTIF, 0) AS IS_AKTIF
					,TO_CHAR(MREKPEG_TGL_AKHIR,'YYYY-MM-DD') AS TGL_AKHIR
					,MREKPEG_NOREK AS NOREK
				FROM MST_REKENING_PEG REK
				LEFT JOIN MST_PEGAWAI PEG ON PEG.MPG_KODE = REK.MST_PEGAWAI_MPG_KODE
				WHERE NVL(REK.MREKPEG_ISAKTIF,0) = 1 
			) REK
			WHERE REK.KODE_PEGAWAI = '$kodePegawai' AND REK.".$jenisRekening." = 1 " . $whereNorek);
		if($query->num_rows() > 0){
			return $query->result();
		}
		return FALSE;
	}

	public function isHaveRekening( $kodePegawai )
	{
		$num = $this->db->get_where("MST_REKENING_PEG","MST_PEGAWAI_MPG_KODE = '$kodePegawai'") -> num_rows();
		return $num;
	}

	public function getLastTangalAwal($kodePegawai)
	{
		$this->db->select("MAX( TO_CHAR(MREKPEG_TGL_AWAL,'YYYY-MM-DD') ) AS TGL_AWAL", FALSE);
		$this->db->where("MST_PEGAWAI_MPG_KODE", $kodePegawai);
		$this->db->where("NVL(MREKPEG_ISAKTIF,0)", 1, FALSE);
		$query = $this->db->get('MST_REKENING_PEG');
		if($query->num_rows() > 0){
			$result = $query->row();
			return $result->TGL_AWAL;
		}
		return FALSE;
	}

	public function checkJenisRekening( $params )
	{
		$whereEdit = ( !empty($params["id"]) ) ? " AND KODE <> " . $params["id"] : "";
		$query = $this->db->query("SELECT * FROM(
			SELECT
				MRP.MREKPEG_KODE AS KODE,
				MPG.MPG_KODE KODE_PEGAWAI,
				TRIM(MPG_GELAR_DEPAN || ' ' || INITCAP(MPG_NAMA) || ' ' || MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI,
				TO_CHAR(MRP.MREKPEG_TGL_AKHIR,'YYYY-MM-DD') AS TGL_AKHIR,
				SUBSTR(MRP.MREKPEG_JNS_REKENING,1,1) AS GAJI,
				SUBSTR(MRP.MREKPEG_JNS_REKENING,3,1) AS REMUN,
				SUBSTR(MRP.MREKPEG_JNS_REKENING,5,1) AS LP,
				NVL(TRIM(SUBSTR(MRP.MREKPEG_JNS_REKENING,7,1)),0) AS TASPEN
			FROM MST_REKENING_PEG MRP
			INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MRP.MST_PEGAWAI_MPG_KODE
			WHERE NVL(MRP.MREKPEG_ISAKTIF,0) = 1 
			AND TO_CHAR(MRP.MREKPEG_TGL_AKHIR,'YYYY-MM-DD') > TO_CHAR(SYSDATE,'YYYY-MM-DD')
			AND MRP.MST_PEGAWAI_MPG_KODE = " .$params['kode_pegawai']."
			) WHERE " .strtoupper($params['jenis_rekening']). " = 1" . $whereEdit);
		return $query;
	}

	public function checkRekening($kodePegawai,$kodeBank,$noRekening)
	{
		$this->db->where('MST_PEGAWAI_MPG_KODE',$kodePegawai);
		$this->db->where('MST_BANK_MBA_KODE',$kodeBank);
		$this->db->where('MREKPEG_NOREK',$noRekening);
		$this->db->where('MREKPEG_JNS_REKENING','1|1|1|1');
		$this->db->where('NVL(MREKPEG_ISAKTIF,0)',1);
		$query = $this->db->get('MST_REKENING_PEG');
		if($query->num_rows() > 0){
			return FALSE;
		}
		return TRUE;
	}

	public function updateLastRekening( $kodePegawai, $kodeBank, $noRekening,$inputTglAwal )
	{
		$query = $this->db->query("SELECT * FROM MST_REKENING_PEG WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
		AND MREKPEG_JNS_REKENING = '1|1|1|1' AND NVL(MREKPEG_ISAKTIF,0) = 1 AND TO_CHAR(MREKPEG_TGL_AKHIR,'YYYY-MM-DD') > TO_CHAR(SYSDATE,'YYYY-MM-DD')");
		if( $query->num_rows() > 0 )
		{
			$rowdata = $query->row();

			$date = date_create( $inputTglAwal );
			date_sub($date, date_interval_create_from_date_string('1 days'));
			$SubDate = date_format($date, 'd-m-Y');

			$this->db->where("MREKPEG_KODE", $rowdata->MREKPEG_KODE);
			$this->db->set("MREKPEG_TGL_AKHIR", "TO_DATE('" .$SubDate. "','DD-MM-YYYY')", FALSE);
			return $this->db->update('MST_REKENING_PEG');
		}
	}

	public function checkKodePegawai( $kodePegawai )
	{
		$this->db->where('MST_PEGAWAI_MPG_KODE', $kodePegawai);
		$get = $this->db->get('MST_REKENING_PEG');
		return $get->num_rows();
	}

}