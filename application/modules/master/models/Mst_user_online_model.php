<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_user_online_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
    function getloadtabel() {
		$query = $this->db->query("SELECT MU.MU_USERNAME, MU.MU_NAMALENGKAP, TR.*
		FROM TRANS_REG_ALLOW_AKSES_LUAR TR
		LEFT JOIN MST_USER MU ON MU.MU_USERID = TR.MST_USER_MU_ID");
		return $query;
    }

	function getmst_user() {
		$query = $this->db->query("SELECT mu.MU_USERID, mu.MU_USERNAME, mu.MU_NAMALENGKAP
		,CASE
			WHEN mu.MU_IS_RESIDENT = 1 THEN ( mg.MG_NAMEGROUP || ' [ Resident ]')
			ELSE mg.MG_NAMEGROUP
		END AS MG_NAMEGROUP
		FROM MST_USER mu
		LEFT JOIN MST_GROUP mg ON mg.MG_ID = mu.MST_GROUP_MG_ID
		WHERE mu.MU_ISAKTIF = 1");
		return $query;
    }

	function getcek_data($id) {
		$query = $this->db->query("SELECT TRAAL_ID, MST_USER_MU_ID, TRAAL_IS_BLOKIR, NVL(TRAAL_ALASAN_BLOKIR, '') AS TRAAL_ALASAN_BLOKIR, TRAAL_NAMA_FILE
		FROM TRANS_REG_ALLOW_AKSES_LUAR
		WHERE TRAAL_ID = '".$id."'");
		// WHERE MST_USER_MU_ID = '".$id."'");
		return $query;
    }

	function getcek_datalast() {
		$query = $this->db->query("SELECT * FROM(
			SELECT TRAAL_ID, MST_USER_MU_ID, TRAAL_IS_BLOKIR, NVL(TRAAL_ALASAN_BLOKIR, '')
			FROM TRANS_REG_ALLOW_AKSES_LUAR
			ORDER BY TRAAL_ID DESC ) 
		where ROWNUM <= 1");
		return $query;
    }

	public function getsave($data, $add_bulan = false){
		if(isset($data['MST_USER_MU_ID']) && !empty($data['MST_USER_MU_ID'])) {
			if($data['MST_USER_MU_ID'] == 1 || $data['MST_USER_MU_ID'] == '1'){
				$this->db->set('TRAAL_TGL_BLOKIR', 'SYSDATE', FALSE);
			}
		}
		$this->db->set('TRAAL_TGL_AWAL', 'SYSDATE', FALSE);
		// $this->db->set('TRAAL_TGL_AKHIR', 'SYSDATE', FALSE);
		// $this->db->set('TRAAL_TGL_AKHIR', 'ADD_MONTHS(SYSDATE, 3)', FALSE);
		$this->db->set('TRAAL_TGL_AKHIR', 'TO_DATE(\''.$add_bulan.'\', \'MM/DD/YYYY HH24:MI:SS\')', FALSE);
		$this->db->set('TRAAL_INSERTDATE', 'SYSDATE', FALSE);
		return $this->db->insert('TRANS_REG_ALLOW_AKSES_LUAR', $data);
		//  $query = $this->db->getLastQuery();
		// echo $query;
		// die();
	}

	public function getupdate($id, $data){
		if(isset($data['MST_USER_MU_ID']) && !empty($data['MST_USER_MU_ID'])) {
			if($data['MST_USER_MU_ID'] == 1 || $data['MST_USER_MU_ID'] == '1'){
				$this->db->set('TRAAL_TGL_BLOKIR', 'SYSDATE', FALSE);
			}
		}
		$this->db->set('TRAAL_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->where('TRAAL_ID', $id);
		$this->db->update('TRANS_REG_ALLOW_AKSES_LUAR', $data);
		return $this->db->affected_rows();
		// return "1";
	}

	function geviewUploadDokumen($where = array()) {
		$query = $this->db->query("SELECT TRAAL_NAMA_FILE FROM TRANS_REG_ALLOW_AKSES_LUAR WHERE TRAAL_ID = ".$where['idTransUploadDokumen']);
		return $query;
    }

	function getdelete($id) {
		$this->db->where('TRAAL_ID', $id);
		$this->db->delete('TRANS_REG_ALLOW_AKSES_LUAR');
	}


    

}