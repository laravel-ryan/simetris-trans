<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_jadwal_wfh_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('sdm', true);
	}

	public function getUnitByUserId($userid) {
    	$sql = "SELECT TUP.MST_UNIT_MSU_KODE, MSU.MSU_NAMA 
				FROM MST_USER MU
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MU.MST_PEG_MPG_KODE
				LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE 
				AND TUP.TUP_TGL_SKMULAI < SYSDATE AND (TUP.TUP_TGL_SKAKHIR > SYSDATE OR TUP.TUP_TGL_SKAKHIR IS NULL)
				LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
				WHERE MU.MU_USERID = '".$userid."'";
    	$query = $this->db->query($sql);
    	return $query->row()->MST_UNIT_MSU_KODE;
	}

	public function getPegawaiByMstUnitKodePegawai($unit, $kodePegawai) {
		$clause = "";
		if (!empty($kodePegawai) AND $kodePegawai != '') {
			$clause = "WHERE MP.MPG_KODE = '".$kodePegawai."'";
		} else {
			$clause = "WHERE MSU.MSU_KODE = '".$unit."' ORDER BY MP.MPG_NAMA";
		}
    	$sql = "SELECT MP.MPG_KODE AS KODE_PEGAWAI
    	,MP.MPG_IS_ALLOW_WFH AS ALLOW_WFH
    	,MP.MPG_NIP AS NIP
    	,MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS NAMA
    	,MSU.MSU_NAMA AS UNIT
    	,'-' AS KETERANGAN
				FROM MST_PEGAWAI MP
				LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE 
				AND TUP.TUP_TGL_SKMULAI < SYSDATE AND (TUP.TUP_TGL_SKAKHIR > SYSDATE OR TUP.TUP_TGL_SKAKHIR IS NULL)
				LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
				$clause
				";
    	$query = $this->db->query($sql);
    	return $query;
	}

	public function getPegawaiByKode($kode_pegawai) {
		$this->db->select('MP.MPG_KODE AS KODE_PEGAWAI');
		$this->db->select('MP.MPG_NIP AS NIP');
		$this->db->select("MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS NAMA");
		$this->db->select('MPG_IS_ALLOW_WFH AS ALLOW_WFH');
		$query = $this->db->get_where('MST_PEGAWAI MP', array('MPG_KODE'=>$kode_pegawai));
		return $query->row_array();
	}

	public function getPegawaiByfilter($params) {
		$where = "";
		if (!empty($params['filterKodePegawai']) && !empty($params['filter'] == 'kodePegawai')) {
			$where = "WHERE MP.MPG_KODE = '" . $params['filterKodePegawai'] . "'";
		}
		if (!empty($params['filterNip']) && !empty($params['filter'] == 'nip')) {
			$where = "WHERE MP.MPG_NIP = '" . $params['filterNip'] . "'";
		}
		if (!empty($params['filterNama']) && !empty($params['filter'] == 'namaPegawai')) {
			$where = "WHERE lower(MP.MPG_NAMA) LIKE '%" . $params['filterNama'] . "%'";
		}
		if (!empty($params['filterHandkey']) && !empty($params['filter'] == 'handkey')) {
			$where = "WHERE MP.MPG_HANDKEY = '" . $params['filterHandkey'] . "'";
		}
		$query = $this->db->query("
			SELECT
				MP.MPG_KODE \"kodePegawai\",
				MP.MPG_NIP \"nip\",
				CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ') THEN MP.MPG_GELAR_DEPAN END ||
					CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ') THEN ' ' END ||
					INITCAP(MP.MPG_NAMA) ||
					CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' ||
					MP.MPG_GELAR_BELAKANG ELSE '' END AS \"namaPegawai\",
				MSU.MSU_KODE \"kodeUnit\",
				MSU.MSU_NAMA \"namaUnit\"
			FROM MST_PEGAWAI MP
			LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE 
				AND TUP.TUP_TGL_SKMULAI < SYSDATE
				AND (TUP.TUP_TGL_SKAKHIR > SYSDATE OR TUP.TUP_TGL_SKAKHIR IS NULL)
			LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
			LEFT JOIN REF_STATUS_PEGAWAI RJPG ON RJPG.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
			$where
			ORDER BY MP.MPG_NAMA
			");
		return $query;
	}

	public function simpan($kodePegawai, $tglAwal, $tglAkhir, $keterangan){
		$this->db->trans_start();
		
		$userId = $this->session->userdata('userid');

		$nextValSc = $this->ora_get_sequence('SC_TRANS_JADWAL_WFH');
    	$this->db->set('TJWFH_ID', $nextValSc);
    	$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai);
    	$this->db->set('TJWFH_TGL_AWAL', "TO_DATE('".$tglAwal."', 'DD-MM-YYYY')", FALSE);
    	$this->db->set('TJWFH_TGL_AKHIR', "TO_DATE('".$tglAkhir."', 'DD-MM-YYYY')", FALSE);
    	$this->db->set('TJWFH_KETERANGAN', $keterangan);
    	$this->db->set('TJWFH_INSERTDATE', 'SYSDATE', FALSE);
    	$this->db->set('TJWFH_USERINSERT', $userId);
    	$this->db->set('TJWFH_LASTUPDATE', 'SYSDATE', FALSE);
    	$this->db->set('TJWFH_USERUPDATE', $userId);
    	$this->db->insert('TRANS_JADWAL_WFH');
    	$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function updateAllowWfh($kodePegawai) {
		$this->db->trans_start();
		
		$userId = $this->session->userdata('userid');

    	$this->db->set('MPG_IS_ALLOW_WFH', '1');
		$this->db->where('MPG_KODE', $kodePegawai);
    	$this->db->update('MST_PEGAWAI');
    	
    	$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function updateDisallowWfh($kodePegawai) {
		$this->db->trans_start();
		
		$userId = $this->session->userdata('userid');

    	$this->db->set('MPG_IS_ALLOW_WFH', '0');
		$this->db->where('MPG_KODE', $kodePegawai);
    	$this->db->update('MST_PEGAWAI');
    	
    	$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function getJadwalWfhBerlaku($kodePegawai) {
		$query = $this->db->query("
			SELECT
				TJW.TJWFH_ID \"id\",
				TJW.MST_PEGAWAI_MPG_KODE \"kodePegawai\",
				to_char(TJW.TJWFH_TGL_AWAL, 'DD-MM-YYYY') \"tglAwal\",
				to_char(TJW.TJWFH_TGL_AKHIR, 'DD-MM-YYYY') \"tglAkhir\"
			FROM TRANS_JADWAL_WFH TJW
			WHERE TJW.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
			AND nvl(TJW.TJWFH_ISBATAL, '0') = '0'
			AND TRUNC(TJW.TJWFH_TGL_AKHIR) >= to_date(to_char(SYSDATE, 'DD-MM-YYYY'), 'DD-MM-YYYY')
			");
		return $query;
	}

	public function getJadwalWfhByMpgKodeDanTgl($kodePegawai, $tglAwal, $tglAkhir) {
    	$sql = "SELECT * 
				FROM TRANS_JADWAL_WFH TJW 
				WHERE MST_PEGAWAI_MPG_KODE = '".$kodePegawai."' 
				AND nvl(TJW.TJWFH_ISBATAL, '0') = '0'
				AND ((TJW.TJWFH_TGL_AWAL BETWEEN TO_DATE('".$tglAwal."', 'DD-MM-YYYY') AND TO_DATE('".$tglAkhir."', 'DD-MM-YYYY')) 
				OR (TJW.TJWFH_TGL_AKHIR BETWEEN TO_DATE('".$tglAwal."', 'DD-MM-YYYY') AND TO_DATE('".$tglAkhir."', 'DD-MM-YYYY')))";
    	$query = $this->db->query($sql);
    	return $query->result_array();
	}

	public function getJadwalWfhByMpgKodeDanTglEdit($kodePegawai, $idEdit, $tglAwal, $tglAkhir) {
    	$sql = "SELECT * 
				FROM TRANS_JADWAL_WFH TJW 
				WHERE MST_PEGAWAI_MPG_KODE = '" .$kodePegawai. "'
				AND nvl(TJW.TJWFH_ISBATAL, '0') = '0'
				AND NOT TJW.TJWFH_ID = '" .$idEdit ."'
				AND ((TJW.TJWFH_TGL_AWAL BETWEEN TO_DATE('".$tglAwal."', 'DD-MM-YYYY') AND TO_DATE('".$tglAkhir."', 'DD-MM-YYYY')) 
				OR (TJW.TJWFH_TGL_AKHIR BETWEEN TO_DATE('".$tglAwal."', 'DD-MM-YYYY') AND TO_DATE('".$tglAkhir."', 'DD-MM-YYYY')))";
    	$query = $this->db->query($sql);
    	return $query->result_array();
	}

	public function getJadwalWFHByUnit($currUnit, $aktifSaja=true, $filterTglAwal) {
		$where = array();
		$where[] = "nvl(TJW.TJWFH_ISBATAL, '0') = '0'";

		if ($currUnit != 0) {
			$where[] = "MSU.MSU_KODE = '".$currUnit."'";
		}

		if ($aktifSaja == true) {
			$where[] = "TRUNC(TJW.TJWFH_TGL_AKHIR) >= to_date(to_char(SYSDATE, 'DD-MM-YYYY'), 'DD-MM-YYYY')";
		}

		if ($filterTglAwal) {
			$where[] = "TRUNC(TJW.TJWFH_TGL_AWAL) >= to_date('$filterTglAwal', 'DD-MM-YYYY')";
		}

		$clause = "";
		if (count($where)) {
			$clause .= 'WHERE (' . implode(' AND ', $where).')';
		}

    	$sql = "
			SELECT 
				TJW.TJWFH_ID AS ID
    				,MP.MPG_KODE AS KODE_PEGAWAI
				,MP.MPG_NIP AS NIP
				,MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG AS NAMA
				,TO_CHAR(TJW.TJWFH_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL
				,TO_CHAR(TJW.TJWFH_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR
				,TJW.TJWFH_KETERANGAN AS KETERANGAN
				,MSU.MSU_NAMA AS UNIT
			FROM TRANS_JADWAL_WFH TJW
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TJW.MST_PEGAWAI_MPG_KODE
			LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
				AND TUP.TUP_TGL_SKMULAI < SYSDATE
				AND (
					TUP.TUP_TGL_SKAKHIR > SYSDATE
					OR TUP.TUP_TGL_SKAKHIR IS NULL
					)
			LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
			$clause
			ORDER BY 
			TJW.TJWFH_TGL_AWAL DESC,
			TJW.TJWFH_TGL_AWAL DESC,
			MP.MPG_NAMA";
    	$query = $this->db->query($sql);
    	return $query->result_array();
	}

	public function edit($dataSimpan) {
		$this->db->trans_start();

		$kodePegawai = $dataSimpan['kodePegawai'];
		$idEdit = $dataSimpan['idEdit'];
		$tglAwal = $dataSimpan['tglAwal'];
		$tglAkhir = $dataSimpan['tglAkhir'];
		$keterangan = $dataSimpan['keterangan'];
		
		$userId = $this->session->userdata('userid');

    	$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai);
    	$this->db->set('TJWFH_TGL_AWAL', "TO_DATE('".$tglAwal."', 'DD-MM-YYYY')", FALSE);
    	$this->db->set('TJWFH_TGL_AKHIR', "TO_DATE('".$tglAkhir."', 'DD-MM-YYYY')", FALSE);
    	$this->db->set('TJWFH_KETERANGAN', $keterangan);
    	$this->db->set('TJWFH_INSERTDATE', 'SYSDATE', FALSE);
    	$this->db->set('TJWFH_USERINSERT', $userId);
    	$this->db->set('TJWFH_LASTUPDATE', 'SYSDATE', FALSE);
    	$this->db->set('TJWFH_USERUPDATE', $userId);
		$this->db->where('TJWFH_ID', $idEdit);
    	$this->db->update('TRANS_JADWAL_WFH');
    	
    	$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function editHapus($dataSimpan) {
		$this->db->trans_start();

		$idHapus = $dataSimpan['idHapus'];
		
		$userId = $this->session->userdata('userid');

    	$this->db->set('TJWFH_BATALDATE', 'SYSDATE', FALSE);
    	$this->db->set('TJWFH_USERBATAL', $userId);
    	$this->db->set('TJWFH_ISBATAL', '1');
		$this->db->where('TJWFH_ID', $idHapus);
    	$this->db->update('TRANS_JADWAL_WFH');
    	
    	$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

}