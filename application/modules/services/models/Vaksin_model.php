<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Vaksin_model extends CI_Model {

	public function __construct() {
		parent::__construct();
	}

	public function getRefVaksin($params=array())
	{
		$this->db->select('*');
		$this->db->from('REF_JENIS_VAKSIN_COVID');
		$this->db->where('RJVC_ISAKTIF', 1);
		$data =$this->db->get();
		
		return $data;
	}

	public function simpan($params=array()){
		$this->db->trans_begin();
		$TVCP_ID = trim($params['TVCP_ID']);
		$dataObject = array(
			'MST_PEGAWAI_MPG_KODE'=> $params['MST_PEGAWAI_MPG_KODE'],
			'REF_JNS_VAKSIN_COV_RJVC_KODE'=> $params['REF_JNS_VAKSIN_COV_RJVC_KODE'],
			'TVCP_STATUS_VAKSIN_1'=> $params['TVCP_STATUS_VAKSIN_1'],
			'TVCP_STATUS_VAKSIN_2'=> $params['TVCP_STATUS_VAKSIN_2'],
			'TVCP_ALASAN_1'=> $params['TVCP_ALASAN_1'],
			'TVCP_ALASAN_2'=> $params['TVCP_ALASAN_2'],
			'TVCP_USERINSERT'=> $params['TVCP_USERINSERT'],
			'TVCP_USERUPDATE'=> $params['TVCP_USERUPDATE']
		);

		if(!empty($params['TVCP_TGL_VAKSIN_1'])){
			$this->db->set("TVCP_TGL_VAKSIN_1","TO_DATE('".$params['TVCP_TGL_VAKSIN_1']."', 'yyyy-mm-dd')",FALSE);
		}else{
			$this->db->set("TVCP_TGL_VAKSIN_1","");
		}
		if(!empty($params['TVCP_TGL_VAKSIN_2'])){
			$this->db->set("TVCP_TGL_VAKSIN_2","TO_DATE('".$params['TVCP_TGL_VAKSIN_2']."', 'yyyy-mm-dd')",FALSE);
		}else{
			$this->db->set("TVCP_TGL_VAKSIN_2","");
		}

		$this->db->set('TVCP_INSERTDATE', 'SYSDATE', FALSE);
		$this->db->set('TVCP_LASTUPDATE', 'SYSDATE', FALSE);

		if(!empty($TVCP_ID)){
			$this->db->where('TVCP_ID', $TVCP_ID);
			$this->db->update('TRANS_VAKSIN_COVID_PEGAWAI',$dataObject);
		}else{
			$this->db->set('TVCP_ID', 'SC_TVCP.NEXTVAL', FALSE);
			$this->db->insert('TRANS_VAKSIN_COVID_PEGAWAI',$dataObject);
		}
		// echo $this->db->last_query();die;

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return 1;
		} else {
			$this->db->trans_rollback();
			return 0;
		}
	}

	public function getDataVaksin($params=array()){
		$this->db->select('TVCP_ID');
		$this->db->select('MST_PEGAWAI_MPG_KODE');
		$this->db->select('REF_JNS_VAKSIN_COV_RJVC_KODE');
		$this->db->select('TVCP_STATUS_VAKSIN_1');
		$this->db->select('TVCP_STATUS_VAKSIN_2');
		$this->db->select('TVCP_ALASAN_1');
		$this->db->select('TVCP_ALASAN_2');
		$this->db->select('TVCP_USERINSERT');
		$this->db->select('TVCP_USERUPDATE');
		$this->db->select('TVCP_INSERTDATE');
		$this->db->select('TVCP_LASTUPDATE');
		$this->db->select("TO_CHAR(TVCP_TGL_VAKSIN_1,'YYYY-MM-DD') AS TVCP_TGL_VAKSIN_1");
		$this->db->select("TO_CHAR(TVCP_TGL_VAKSIN_2,'YYYY-MM-DD') AS TVCP_TGL_VAKSIN_2");
		
		$this->db->where('MST_PEGAWAI_MPG_KODE', $params['MST_PEGAWAI_MPG_KODE']);
		$data = $this->db->get('TRANS_VAKSIN_COVID_PEGAWAI');
		// echo $this->db->last_query();die;
		return $data;


	}

	

}