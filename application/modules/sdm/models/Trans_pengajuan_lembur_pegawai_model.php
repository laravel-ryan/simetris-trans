<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_pengajuan_lembur_pegawai_model extends MY_Model {

	public function __construct() {
		parent::__construct();

		$this->db = $this->load->database('sdm', true);
	}
	public function getUnitByUserId($userid) {
    	$sql = "SELECT TUP.MST_UNIT_MSU_KODE AS ID, MSU.MSU_NAMA AS TEXT 
				FROM MST_USER MU
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MU.MST_PEG_MPG_KODE
				LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE 
				AND TUP.TUP_TGL_SKMULAI < SYSDATE AND (TUP.TUP_TGL_SKAKHIR > SYSDATE OR TUP.TUP_TGL_SKAKHIR IS NULL)
				LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
				WHERE MU.MU_USERID = '".$userid."'";
    	$query = $this->db->query($sql);
    			//echo "<pre>"; var_dump($sql); die();
    	return $query->row_array(); 
	}
	public function getUnitSearch($q)
	{
		$sql = "SELECT MSU_KODE  AS ID_UNIT, MSU_NAMA AS NAMA_UNIT 
		FROM MST_UNIT 
		WHERE LOWER(MSU_NAMA) LIKE LOWER('%$q%')
		AND MSU_ISAKTIF = '1'";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getMpgKodeUser($userid)
	{
		$this->db->select('MST_PEG_MPG_KODE');
		$query = $this->db->get_where('MST_USER', array('MU_USERID'=>$userid));
		return $query->row_array();
	}
	public function listPengajuanLembur($bulan_pengajuan_filter = FALSE, $tgl_lembur_end_filter = FALSE, $tgl_lembur_start_filter = FALSE, $unit_instalasi_filter = FALSE, $status_verif_filter = FALSE, $nomor_pengajuan_filter = FALSE, $keperluan_filter = FALSE)
	{
		$where = '';
		if($unit_instalasi_filter != ''){
			$where = " WHERE MU.MSU_KODE = '".$unit_instalasi_filter."'";
		}
		if($bulan_pengajuan_filter){
			if($where == ''){
				$where = " WHERE TO_CHAR(TPLP.TPLP_BULAN_PENGAJUAN, 'MM-YYYY') = '".$bulan_pengajuan_filter."'";
			}
			else{
				$where .= " AND TO_CHAR(TPLP.TPLP_BULAN_PENGAJUAN, 'MM-YYYY') = '".$bulan_pengajuan_filter."'";
			}
		}
		if($tgl_lembur_start_filter AND $tgl_lembur_end_filter){
			if($where == ''){
				$where = " WHERE TRUNC(TPLP.TPLP_TGL) BETWEEN TO_DATE('$tgl_lembur_start_filter', 'DD-MM-YYYY') AND TO_DATE('$tgl_lembur_end_filter', 'DD-MM-YYYY')";
			}
			else{
				$where .= " AND TRUNC(TPLP.TPLP_TGL) BETWEEN TO_DATE('$tgl_lembur_start_filter', 'DD-MM-YYYY') AND TO_DATE('$tgl_lembur_end_filter', 'DD-MM-YYYY')";
			}
		}

		if(!$tgl_lembur_start_filter AND $tgl_lembur_end_filter){
			if($where == ''){
				$where = " WHERE TRUNC(TPLP.TPLP_TGL) <= TO_DATE('$tgl_lembur_end_filter', 'DD-MM-YYYY')";
			}
			else{
				$where .= " AND TRUNC(TPLP.TPLP_TGL) <= TO_DATE('$tgl_lembur_end_filter', 'DD-MM-YYYY')";
			}
		}

		if($tgl_lembur_start_filter AND !$tgl_lembur_end_filter){
			if($where == ''){
				$where = " WHERE TRUNC(TPLP.TPLP_TGL) >= TO_DATE('$tgl_lembur_start_filter', 'DD-MM-YYYY')";
			}
			else{
				$where .= " AND TRUNC(TPLP.TPLP_TGL) >= TO_DATE('$tgl_lembur_start_filter', 'DD-MM-YYYY')";
			}
		}

		if($status_verif_filter){
			if($where == ''){
				$where = " WHERE TPLP.TPLP_STATUS_VERIF = '".$status_verif_filter."'";
			}
			else{
				$where .= " AND TPLP.TPLP_STATUS_VERIF = '".$status_verif_filter."'";
			}
		}

		if($nomor_pengajuan_filter){
			if($where == ''){
				$where = " WHERE TPLP.TPLP_NO LIKE '%".$nomor_pengajuan_filter."%'";
			}
			else{
				$where .= " AND TPLP.TPLP_NO LIKE '%".$nomor_pengajuan_filter."%'";
			}
		}

		if($keperluan_filter){
			if($where == ''){
				$where = " WHERE UPPER(TPLP.TPLP_KEPERLUAN) LIKE UPPER('%".$keperluan_filter."%')";
			}
			else{
				$where .= " AND UPPER(TPLP.TPLP_KEPERLUAN) LIKE UPPER('%".$keperluan_filter."%')";
			}
		}

		$sql = "SELECT TPLP.TPLP_ID AS ID
				,TO_CHAR(TPLP.TPLP_TGL, 'DD-MM-YYYY') AS TGL
				,TPLP.TPLP_NO AS NO
				,TPLP.TPLP_KEPERLUAN AS KEPERLUAN
				,TPLP.MST_UNIT_MSU_KODE AS KODE_UNIT
				,MU.MSU_NAMA AS NAMA_UNIT
				,TPLP.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI_PENGAJU
				,MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS NAMA_PEGAWAI_PENGAJU
				,TO_CHAR(TPLP.TPLP_BULAN_PENGAJUAN, 'MM-YYYY') AS BULAN_PENGAJUAN_ANGKA
				,TO_CHAR(TPLP.TPLP_BULAN_PENGAJUAN, 'MONTH YYYY','nls_date_language = INDONESIAN') AS BULAN_PENGAJUAN
				,TPLP.TPLP_IS_DENGAN_MAKAN AS IS_DENGAN_MAKAN
				,TPLP.TPLP_STATUS_VERIF AS STATUS_VERIF
				,TPLP.TPLP_ALASAN_VERIF AS ALASAN_VERIF
				,TPLP.TPLP_NOMINAL_PENGAJUAN AS NOMINAL_PENGAJUAN
				,TPLP.TPLP_NOMINAL_SETUJUI AS NOMINAL_SETUJUI
				,TPLP.TPLP_IS_BATAL AS STATUS_BATAL
				,TO_CHAR(TPLP.TPLP_TGL_BATAL, 'DD-MM-YYYY') AS TGL_BATAL
				,TPLP.TPLP_ALASAN_BATAL AS ALASAN_BATAL
				FROM TRANS_PENGAJUAN_LEMBUR_PEG TPLP
				LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TPLP.MST_UNIT_MSU_KODE
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPLP.MST_PEGAWAI_MPG_KODE
				".$where."
				ORDER BY TPLP.TPLP_TGL DESC
				";

		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function getRow($arr_kolom, $arr_where = array(), $tabel = '')
	{
		foreach ($arr_kolom as $key => $value) {
			if(is_array($value)){
				//for TO_CHAR, SYSDATE etc
				$this->db->select($value[0],FALSE);
			}
			else{
				$this->db->select($value);	
			}
		}
		if($arr_where){
			$this->db->where($arr_where);
		}
		if($tabel == ''){
			$tabel = 'TRANS_PENGAJUAN_LEMBUR_PEG';
		}
		$query = $this->db->get($tabel);
		return $query->row_array();
	}

	public function simpanPengajuanLembur($id_pengajuan_lembur, $bulan_pengajuan, $tgl_lembur, $mpgKodeUserPengaju, $idUser, $unit_instalasi, $keperluan_lembur, $chk_dengan_makan, $no_pengajuan)
	{

		$this->db->trans_begin();

		$this->db->set('TPLP_TGL', "TO_DATE('".$tgl_lembur."', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TPLP_KEPERLUAN', $keperluan_lembur);
		$this->db->set('MST_UNIT_MSU_KODE', $unit_instalasi);
		$this->db->set('TPLP_STATUS_VERIF', '0');
		// $this->db->set('TPLP_ALASAN_VERIF', '');
		// $this->db->set('TPLP_TGL_VERIF', '');
		// $this->db->set('MST_PEGAWAI_MPG_KODE_VERIF', '');
		// $this->db->set('TPLP_NOMINAL_PENGAJUAN', '');
		// $this->db->set('TPLP_NOMINAL_SETUJUI', '');
		// $this->db->set('TPLP_IS_BATAL', '');
		// $this->db->set('TPLP_TGL_BATAL', '');
		// $this->db->set('TPLP_ALASAN_BATAL', '');
		// $this->db->set('TPLP_BATALDATE', '');
		// $this->db->set('TPLP_USERBATAL', '');
		$this->db->set('TPLP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TPLP_USERUPDATE', $idUser);	
		$this->db->set('TPLP_BULAN_PENGAJUAN', "TO_DATE('".$bulan_pengajuan."', 'MM-YYYY')", FALSE);
		$this->db->set('TPLP_IS_DENGAN_MAKAN', $chk_dengan_makan);
		//echo "<pre>"; var_dump($id_pengajuan_lembur); die();

		if(!$id_pengajuan_lembur){
			$nextValSc = $this->ora_get_sequence('SC_TRANS_PENGAJUAN_LEMBUR_PEG');
			$this->db->set('TPLP_ID', $nextValSc);
			$this->db->set('TPLP_INSERTDATE', 'SYSDATE', FALSE);
			$this->db->set('TPLP_USERINSERT', $idUser);
			$this->db->set('MST_PEGAWAI_MPG_KODE', $mpgKodeUserPengaju);
			$this->db->set('TPLP_NO', $no_pengajuan);
			$this->db->insert('TRANS_PENGAJUAN_LEMBUR_PEG');
		}
		else{
			$this->db->where('TPLP_ID', $id_pengajuan_lembur);
			$this->db->update('TRANS_PENGAJUAN_LEMBUR_PEG');
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}
	public function batalPengajuanLembur($id, $alasan, $user_batal)
	{
		$this->db->trans_begin();

		$this->db->set('TPLP_IS_BATAL', '1');
		$this->db->set('TPLP_TGL_BATAL', 'SYSDATE', FALSE);
		$this->db->set('TPLP_ALASAN_BATAL', $alasan);
		$this->db->set('TPLP_BATALDATE', 'SYSDATE', FALSE);
		$this->db->set('TPLP_USERBATAL', $user_batal);
		$this->db->where('TPLP_ID', $id);
		$this->db->update('TRANS_PENGAJUAN_LEMBUR_PEG');

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function getKodeUnitLemburById($id_pembatalan_pengajuan_lembur)
	{
		$this->db->select('MST_UNIT_MSU_KODE');
		$this->db->where('TPLP_ID', $id_pembatalan_pengajuan_lembur);
		$query = $this->db->get('TRANS_PENGAJUAN_LEMBUR_PEG');

		$result = $query->row_array();
		if($result){
			return $result['MST_UNIT_MSU_KODE'];
		}
		else{
			return FALSE;
		}
	}

	public function getListPegawaiForPengajuanLembur($unit_instalasi, $id)
	{
		$sql = "SELECT 
				MP.MPG_KODE AS KODE_PEGAWAI
				,MP.MPG_NIP AS NIP
				,MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS NAMA
				,MSU.MSU_KODE AS KODE_UNIT
				,MSU.MSU_NAMA AS NAMA_UNIT
				,RSP.RJPG_NAMA AS STATUS_PEGAWAI
				FROM MST_PEGAWAI MP
				LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
					AND TUP.TUP_TGL_SKMULAI < SYSDATE
					AND (
						TUP.TUP_TGL_SKAKHIR > SYSDATE
						OR TUP.TUP_TGL_SKAKHIR IS NULL
						)
				LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
				LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
				WHERE 
				RSP.RJPG_KODE != '21' --EXCLUDE PKWT
				AND MP.MPG_ISAKTIF = '1' 
				AND TUP.MST_UNIT_MSU_KODE IN (
					SELECT MSU_KODE FROM MST_UNIT
					START WITH MSU_PARENT = '".$unit_instalasi."'
					connect by prior MSU_KODE = MSU_PARENT
				)";
						//echo "<pre>"; var_dump($sql); die();
    	$query = $this->db->query($sql);
    	return $query->result_array();
	}
	public function getListPegawaiLembur($id = FALSE, $id_lembur = '')
	{
		$where = '';
		if($id_lembur != ''){
			$where = " TLP.TLP_ID='".$id_lembur."'";
		}
		elseif($id){
			$where = " TLP.TRANS_PENGAJU_LEMB_PEG_TPLP_ID='".$id."'";
		}

		if($where != ''){
					$sql = "SELECT 
				TLP.TLP_ID AS ID
				,MP.MPG_KODE AS KODE_PEGAWAI
				,MP.MPG_NIP AS NIP
				,MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS NAMA
				,MSU.MSU_KODE AS KODE_UNIT
				,MSU.MSU_NAMA AS NAMA_UNIT
				,TLP.TLP_IS_BATAL AS STATUS_BATAL
				,TLP.TLP_IS_VERIF_SDM AS STATUS_VERIF
				,'-' AS KETERANGAN_GAGAL
				,TLP.TLP_KETERANGAN AS KETERANGAN_KEGIATAN
				,RSP.RJPG_NAMA AS STATUS_PEGAWAI
				,TO_CHAR(TLP_TANGGAL, 'DD-MM-YYYY') AS TGL_LEMBUR
				FROM TRANS_LEMBUR_PEGAWAI TLP 
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TLP.MST_PEGAWAI_MPG_KODE
				LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
					AND TUP.TUP_TGL_SKMULAI < SYSDATE
					AND (
						TUP.TUP_TGL_SKAKHIR > SYSDATE
						OR TUP.TUP_TGL_SKAKHIR IS NULL
						)
				LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
				LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
				WHERE $where
				";
		    	$query = $this->db->query($sql);
		    	return $query->result_array();
		}
		else{
			return array();
		}
	}
	public function simpanListPegawai($data_simpan, $user_id)
	{
		$tgl_pengajuan = $data_simpan['tgl_pengajuan'];
		$kode_unit = $data_simpan['kode_unit'];
		$id_pengajuan = $data_simpan['id_pengajuan'];
		$kode_pegawai = $data_simpan['kode_pegawai'];
		$tgl_lembur = $data_simpan['tgl_lembur'];
		$jam_mulai_lembur = $data_simpan['jam_mulai_lembur'];
		$jam_akhir_lembur = $data_simpan['jam_akhir_lembur'];
		$kegiatan_lembur = $data_simpan['kegiatan_lembur'];

		$TLP_JAM_AWAL = $tgl_lembur.' '.$jam_mulai_lembur.':00';

		$TLP_JAM_AKHIR = $tgl_lembur.' '.$jam_akhir_lembur.':00';

		$this->db->trans_begin();

		$this->db->set('MST_PEGAWAI_MPG_KODE', $kode_pegawai);
		$this->db->set('TLP_TANGGAL', "TO_DATE('".$tgl_lembur."', 'DD-MM-YYYY')", FALSE);
		$this->db->set('TLP_JAM_AWAL', "TO_DATE('".$TLP_JAM_AWAL."', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('TLP_JAM_AKHIR', "TO_DATE('".$TLP_JAM_AKHIR."', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('TLP_KETERANGAN', $kegiatan_lembur);
		//$this->db->set('TLP_IS_BATAL', '0');
		$this->db->set('TLP_KET_BATAL', '');
		$this->db->set('TLP_BATALDATE', '');
		$this->db->set('TLP_USERBATAL', '');
		$this->db->set('TLP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TLP_USERUPDATE', $user_id);
		$this->db->set('TLP_JUMLAH_JAM_VERIF', '');
		//$this->db->set('TLP_IS_VERIF_SDM', '');
		//$this->db->set('TLP_KET_VERIF', '');
		//$this->db->set('TLP_TGL_VERIF', '');
		//$this->db->set('TLP_USER_VERIF', '');
		$this->db->set('TLP_JUMLAH_JAM_LEMBUR', '0');
		$this->db->set('TRANS_PENGAJU_LEMB_PEG_TPLP_ID', $id_pengajuan);
		$this->db->set('TLP_NOMINAL_LEMBUR', 0);
		$this->db->set('TLP_NOMINAL_VERIF', 0);
		$this->db->set('TLP_NOMINAL_PAJAK_LEMBUR', 0);
		$this->db->set('TLP_NOMINAL_PAJAK_VERIF', 0);
		$this->db->set('TLP_NOMINAL_TOTAL_LEMBUR', 0);
		$this->db->set('TLP_NOMINAL_TOTAL_VERIF', 0);

		$nextValSc = $this->ora_get_sequence('SC_TRANS_LEMBUR_PEGAWAI');
		$this->db->set('TLP_ID', $nextValSc);
		$this->db->set('TLP_INSERTDATE', 'SYSDATE', FALSE);
		$this->db->set('TLP_USERINSERT', $user_id);
		$this->db->insert('TRANS_LEMBUR_PEGAWAI');

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}
	public function isVerifiedTLP($id_lembur)
	{
		$this->db->select('TLP_IS_VERIF_SDM');
		$this->db->where('TLP_ID', $id_lembur);
		$query = $this->db->get('TRANS_LEMBUR_PEGAWAI');
		$result = $query->row_array();
		if($result){
			if($result['TLP_IS_VERIF_SDM'] == '1'){
				return TRUE;
			}
			else{
				return FALSE;
			}
		}
		else{
			return FALSE;
		}
	}
	public function batalListPegawaiLembur($data_simpan, $id_lembur, $userid)
	{
		$this->db->trans_begin();

		$this->db->set('TLP_IS_BATAL', '1');
		$this->db->set('TLP_KET_BATAL', $data_simpan['alasan_batal_pegawai_lembur']);
		$this->db->set('TLP_BATALDATE', 'SYSDATE', FALSE);
		$this->db->set('TLP_USERBATAL', $userId);
		$this->db->where('TLP_ID', $id_lembur);
		if($id_lembur != ''){
			$this->db->update('TRANS_LEMBUR_PEGAWAI');
		}
		else{
			return FALSE;
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function isAdaIrisanJamLembur($data_simpan)
	{
		$kode_pegawai = $data_simpan['kode_pegawai'];
		$jam_mulai_lembur = $data_simpan['jam_mulai_lembur'];
		$jam_akhir_lembur = $data_simpan['jam_akhir_lembur'];

		$tgl_lembur = $data_simpan['tgl_lembur'];
		$TLP_JAM_AWAL = $tgl_lembur.' '.$jam_mulai_lembur.':00';
		$TLP_JAM_AKHIR = $tgl_lembur.' '.$jam_akhir_lembur.':00';

		$TO_DATE_TLP_JAM_AWAL = "TO_DATE('".$TLP_JAM_AWAL."', 'DD-MM-YYYY HH24:MI:SS')";
		$TO_DATE_TLP_JAM_AKHIR = "TO_DATE('".$TLP_JAM_AKHIR."', 'DD-MM-YYYY HH24:MI:SS')";

		$sql = "SELECT 
				TLP_ID 
				FROM TRANS_LEMBUR_PEGAWAI TLP 
				WHERE TLP.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."' 
				AND 
				(
				($TO_DATE_TLP_JAM_AWAL >= TLP.TLP_JAM_AWAL AND $TO_DATE_TLP_JAM_AWAL <= TLP.TLP_JAM_AKHIR) OR
				($TO_DATE_TLP_JAM_AKHIR >= TLP.TLP_JAM_AWAL AND $TO_DATE_TLP_JAM_AKHIR <= TLP.TLP_JAM_AKHIR) OR
				($TO_DATE_TLP_JAM_AWAL <= TLP.TLP_JAM_AWAL AND $TO_DATE_TLP_JAM_AKHIR >= TLP.TLP_JAM_AKHIR)
				)
				AND TLP_IS_BATAL != 1";
		$query = $this->db->query($sql);
		$data = $query->row_array();
		if($data){
			return TRUE;
		}
		else{
			return FALSE;
		}
	}

	public function get_data_pegawai_by_id($kode_pegawai)
	{
		$this->db->select('MPG_KODE AS KODE');
		$this->db->select('MPG_NIP AS NIP');
		$this->db->select("MPG_GELAR_DEPAN||' '||MPG_NAMA||' '||MPG_GELAR_BELAKANG AS NAMA");
		$this->db->where('MPG_KODE', $kode_pegawai);
		$query = $this->db->get('MST_PEGAWAI');
		return $query->row_array();
	}
	public function getTPLPTgl($id)
	{
		$this->db->select("TO_CHAR(TPLP_TGL, 'DD-MM-YYYY') AS TPLP_TGL", FALSE);
		$this->db->where('TPLP_ID', $id);
		$query = $this->db->get('TRANS_PENGAJUAN_LEMBUR_PEG');
		$s = $query->row_array();
		if($s){
			return $s['TPLP_TGL'];
		}
		else{
			return FALSE;
		}
	}
	public function getPengajuanById($id_pengajuan)
	{
		$this->db->select("TPLP.TPLP_ID");
		$this->db->select("TO_CHAR(TPLP.TPLP_TGL, 'DD-MM-YYYY') AS TPLP_TGL", FALSE);
		$this->db->select("TPLP.TPLP_NO");
		$this->db->select("TPLP.TPLP_KEPERLUAN");
		$this->db->select("TPLP.MST_UNIT_MSU_KODE");
		$this->db->select("TPLP.MST_PEGAWAI_MPG_KODE");
		$this->db->select("TPLP.TPLP_STATUS_VERIF");
		$this->db->select("TPLP.TPLP_ALASAN_VERIF");
		$this->db->select("TPLP.TPLP_TGL_VERIF");
		$this->db->select("TPLP.MST_PEGAWAI_MPG_KODE_VERIF");
		$this->db->select("TPLP.TPLP_NOMINAL_PENGAJUAN");
		$this->db->select("TPLP.TPLP_NOMINAL_SETUJUI");
		$this->db->select("TPLP.TPLP_IS_BATAL");
		$this->db->select("TPLP.TPLP_TGL_BATAL");
		$this->db->select("TPLP.TPLP_ALASAN_BATAL");
		$this->db->select("TPLP.TPLP_BATALDATE");
		$this->db->select("TPLP.TPLP_USERBATAL");
		$this->db->select("TPLP.TPLP_INSERTDATE");
		$this->db->select("TPLP.TPLP_USERINSERT");
		$this->db->select("TPLP.TPLP_LASTUPDATE");
		$this->db->select("TPLP.TPLP_USERUPDATE");
		$this->db->select("TO_CHAR(TPLP.TPLP_BULAN_PENGAJUAN, 'MM-YYYY') AS BULAN_PENGAJUAN_ANGKA", FALSE);
		$this->db->select("TO_CHAR(TPLP.TPLP_BULAN_PENGAJUAN, 'MONTH YYYY','nls_date_language = INDONESIAN') AS BULAN_PENGAJUAN", FALSE);
		$this->db->select("TPLP.TPLP_IS_DENGAN_MAKAN");
		$this->db->where('TPLP.TPLP_ID', $id_pengajuan);
		$query = $this->db->get('TRANS_PENGAJUAN_LEMBUR_PEG TPLP');
		$s = $query->row_array();
		return $s;
	}

	public function getPesertaLemburByIdPengajuan($id_pengajuan)
	{
		$sql = "SELECT 
				MP.MPG_KODE AS KODE_PEGAWAI
				,MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS NAMA
				,MP.MPG_NIP AS NIP
				,SUBTK.RJKTK_NAMA AS JABATAN
				,TO_CHAR(TLP.TLP_TANGGAL, 'DD-MM-YYYY') AS TGL_LEMBUR
				,TLP.TLP_KETERANGAN AS KETERANGAN
				,FLOOR(
						NVL(24 * (TLP.TLP_JAM_AKHIR - TLP.TLP_JAM_AWAL),0) 
					) AS JML_JAM
				FROM TRANS_LEMBUR_PEGAWAI TLP
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TLP.MST_PEGAWAI_MPG_KODE
				LEFT JOIN 
				(
				SELECT TK.MST_PEG_MPG_KODE
				,TK.REF_JNS_TNGKRJ_RJKTK_KODE
				,RJK.RJKTK_NAMA 
				,RJK.RJKTK_KODE
				,TK.TKTK_TGL_AWAL
				,TK.TKTK_TGL_AKHIR
				FROM TRANS_KETENAGAKERJAAN TK
				LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
				WHERE TK.TKTK_ISAKTIF = '1' 
				)SUBTK ON SUBTK.MST_PEG_MPG_KODE = MP.MPG_KODE AND (SUBTK.TKTK_TGL_AWAL < TLP.TLP_TANGGAL AND SUBTK.TKTK_TGL_AKHIR > TLP.TLP_TANGGAL)
				WHERE TLP.TRANS_PENGAJU_LEMB_PEG_TPLP_ID = '".$id_pengajuan."' AND TLP.TLP_IS_BATAL = '0'
				ORDER BY MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getJmlJam($id_pengajuan, $kode_pegawai)
	{
		$sql = "SELECT 
				SUM(
					FLOOR(
						NVL(24 * (TLP.TLP_JAM_AKHIR - TLP.TLP_JAM_AWAL),0) 
					)
				) AS JML_JAM_DIAJUKAN
				FROM TRANS_LEMBUR_PEGAWAI TLP 
		 		WHERE TLP.TRANS_PENGAJU_LEMB_PEG_TPLP_ID = '".$id_pengajuan."'
		 		AND TLP.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
		 		AND TLP.TLP_IS_BATAL = '0'
		 		";
		$query = $this->db->query($sql);
		$result = $query->row_array();
		if($result){
			return $result['JML_JAM_DIAJUKAN'];
		}
		else{
			return 0;
		}
	}
	public function getKegiatanGrouped($id_pengajuan, $kode_pegawai)
	{
		$sql = "SELECT TLP.TLP_KETERANGAN
				FROM TRANS_LEMBUR_PEGAWAI TLP
				WHERE TLP.TRANS_PENGAJU_LEMB_PEG_TPLP_ID = '".$id_pengajuan."'
					AND TLP.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
					AND TLP.TLP_IS_BATAL = '0'
				GROUP BY TLP.TLP_KETERANGAN";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function isVerifTPLP($id_pengajuan)
	{
		$sql = "SELECT TPLP_STATUS_VERIF FROM TRANS_PENGAJUAN_LEMBUR_PEG WHERE TPLP_ID = '".$id_pengajuan."'";
		$query = $this->db->query($sql);
		$result = $query->row_array();
		if($result){
			return $result['TPLP_STATUS_VERIF'];
		}else{
			return FALSE;
		}
	}
}
























