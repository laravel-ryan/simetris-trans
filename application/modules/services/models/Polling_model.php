<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Polling_model extends CI_Model {

	public function __construct() {
		parent::__construct();
	}

	public function getDataPoling($params=array())
	{
		$this->db->select('*');
		$this->db->from('MST_EVENT_POLLING');
		$this->db->join('DET_MST_EVENT_POLLING', 'DET_MST_EVENT_POLLING.MST_EVENT_POLLING_MEPOL_ID = MST_EVENT_POLLING.MEPOL_ID');
		$this->db->join('REF_PERTANYAAN_POLLING', 'REF_PERTANYAAN_POLLING.RPPOL_KODE = DET_MST_EVENT_POLLING.REF_PERTANYAAN_POL_RPPOL_KODE');
		$this->db->join('TRANS_POLLING', "TRANS_POLLING.DET_MST_EVENT_POL_DMEPOL_ID = DET_MST_EVENT_POLLING.DMEPOL_ID AND TRANS_POLLING.MST_PEGAWAI_MPG_KODE_VOTER ='".$params['pemilih']."'",'left');
		$this->db->where('MEPOL_ISAKTIF', 1);
		$this->db->where('TRUNC(SYSDATE) BETWEEN TRUNC(MST_EVENT_POLLING.MEPOL_TGL_AWAL) AND TRUNC (MST_EVENT_POLLING.MEPOL_TGL_AKHIR)');
		if($params['MEPOL_ID']){
			$this->db->where('MEPOL_ID', $params['MEPOL_ID']);
		}

		$data =$this->db->get();
		
		return $data;
	}

	public function getPilihanPoling($params=array()){
		if($params['queryPoling']){
			$keyword = $params['keyword'];
			$sql =$params['queryPoling'];
			$sql = str_replace("keyword", $keyword, $sql);
			$result = $this->db->query($sql);
			return $result->result_array();
		}
	}

	public function getPegawai($params=array()){

		/*
			RJKTK_TIPE
			1 = DOKTER
			2,4 = NON MEDIS
			3 = PERAWAT
		*/

			$keyword = strtolower($params['keyword']);
			$tipe_pegawai = $params['tipe_pegawai']?$params['tipe_pegawai']:1;
			switch ($tipe_pegawai) {
				case '1':
				$whereRefJenis = " AND REF_JENIS_KETENAGAKERJAAN.RJKTK_TIPE='1'";
				break;
				case '2':
				$whereRefJenis = " AND (NVL(REF_JENIS_KETENAGAKERJAAN.RJKTK_TIPE,2)='2' OR NVL(REF_JENIS_KETENAGAKERJAAN.RJKTK_TIPE,2)='4')";
				# 2,4 = NON MEDIS
				break;
				case '3':
				# 3 = PERAWAT
				$whereRefJenis = " AND REF_JENIS_KETENAGAKERJAAN.RJKTK_TIPE='3'";
				break;

				default:
				$whereRefJenis = " AND REF_JENIS_KETENAGAKERJAAN.RJKTK_TIPE='1'";
				break;
			}

			$sql ="SELECT 
			DISTINCT
			NVL(REF_JENIS_KETENAGAKERJAAN.RJKTK_TIPE,2) RJKTK_TIPE,
			
			MST_PEGAWAI.MPG_KODE AS VALUE, 
			TRIM(MST_PEGAWAI.MPG_GELAR_DEPAN||' '||MST_PEGAWAI.MPG_NAMA||' '||MST_PEGAWAI.MPG_GELAR_BELAKANG || ' - ' || MST_UNIT.MSU_NAMA) NAME 

			FROM MST_PEGAWAI
			JOIN (
			SELECT 
			ROW_NUMBER() OVER (PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP_TGL_SKMULAI DESC) RN
			,TUP.*
			FROM TRANS_UNIT_PEGAWAI TUP
			WHERE TUP.TUP_ISAKTIF = '1'
			) TRANS_UNIT_PEGAWAI ON TRANS_UNIT_PEGAWAI.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE AND RN = 1 


			LEFT JOIN TRANS_KETENAGAKERJAAN ON TRANS_KETENAGAKERJAAN.MST_PEG_MPG_KODE = MST_PEGAWAI.MPG_KODE AND TRANS_KETENAGAKERJAAN.REF_JNS_TNGKRJ_RJKTK_KODE IS NOT NULL
			LEFT JOIN REF_JENIS_KETENAGAKERJAAN ON REF_JENIS_KETENAGAKERJAAN.RJKTK_KODE = TRANS_KETENAGAKERJAAN.REF_JNS_TNGKRJ_RJKTK_KODE
			JOIN MST_UNIT ON MST_UNIT.MSU_KODE = TRANS_UNIT_PEGAWAI.MST_UNIT_MSU_KODE WHERE MPG_ISAKTIF=1 
			$whereRefJenis
			AND LOWER(MST_PEGAWAI.MPG_NAMA) LIKE '%$keyword%'
			GROUP BY 
			REF_JENIS_KETENAGAKERJAAN.RJKTK_TIPE,
			MST_PEGAWAI.MPG_KODE,MST_PEGAWAI.MPG_GELAR_DEPAN,MST_PEGAWAI.MPG_NAMA,MST_PEGAWAI.MPG_GELAR_BELAKANG ,MST_UNIT.MSU_NAMA";
			 // echo "<pre>"; print_r($sql); echo "</pre>"; die;
			$return = $this->db->query($sql);

			return $return;
		}

		public function simpan($params=array()){
			$this->db->trans_begin();

			$dataObject = array(
				'DET_MST_EVENT_POL_DMEPOL_ID' => $params['DMEPOL_ID'],
				'MST_PEGAWAI_MPG_KODE_VOTER' =>$params['pemilih'],
				'TPOL_PILIHAN_VOTING' =>$params['pilihan'],
				'TPOL_VALUE_PILIHAN' =>$params['pilihan'],
				'REF_PERTANYAAN_POL_RPPOL_KODE' =>$params['REF_PERTANYAAN_POL_RPPOL_KODE'],
				'TPOL_USERUPDATE' =>$params['pemilih']
			);



			$this->db->set('TPOL_ID', 'SC_TRANS_POLLING.NEXTVAL', FALSE);
			$this->db->set('TPOL_TANGGAL_VOTING', 'SYSDATE', FALSE);
			$this->db->set('TPOL_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->insert('TRANS_POLLING',$dataObject);
			if ($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				return 1;
			} else {
				$this->db->trans_rollback();
				return 0;
			}

		}

		public function getResult($params=array()){
			$REF_PERTANYAAN_POL_RPPOL_KODE = $params['REF_PERTANYAAN_POL_RPPOL_KODE'];
			$sql = "SELECT  
			TRIM(MST_PEGAWAI.MPG_GELAR_DEPAN||' '||MST_PEGAWAI.MPG_NAMA||' '||MST_PEGAWAI.MPG_GELAR_BELAKANG || ' - ' || MST_UNIT.MSU_NAMA) NAME, TPOL_VALUE_PILIHAN MPG_KODE, COUNT(TPOL_VALUE_PILIHAN) VOTE
			FROM TRANS_POLLING JOIN MST_PEGAWAI ON MST_PEGAWAI.MPG_KODE = TRANS_POLLING.TPOL_VALUE_PILIHAN 
			JOIN DET_MST_EVENT_POLLING ON  TRANS_POLLING.DET_MST_EVENT_POL_DMEPOL_ID = DET_MST_EVENT_POLLING.DMEPOL_ID
			JOIN (
			SELECT 
			ROW_NUMBER() OVER (PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP_TGL_SKMULAI DESC) RN
			,TUP.*
			FROM TRANS_UNIT_PEGAWAI TUP
			WHERE TUP.TUP_ISAKTIF = '1'
		) TRANS_UNIT_PEGAWAI ON TRANS_UNIT_PEGAWAI.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE AND RN = 1


		JOIN MST_UNIT ON MST_UNIT.MSU_KODE = TRANS_UNIT_PEGAWAI.MST_UNIT_MSU_KODE 
		WHERE DET_MST_EVENT_POLLING.REF_PERTANYAAN_POL_RPPOL_KODE =$REF_PERTANYAAN_POL_RPPOL_KODE
		GROUP BY TPOL_VALUE_PILIHAN,MST_PEGAWAI.MPG_GELAR_DEPAN,MST_PEGAWAI.MPG_NAMA,MST_PEGAWAI.MPG_GELAR_BELAKANG,MST_UNIT.MSU_NAMA
		ORDER BY COUNT(TPOL_VALUE_PILIHAN) DESC";
		$data = $this->db->query($sql);
		return $data;
	}

	public function jumlahVoter(){
		$sql ="SELECT MST_PEGAWAI_MPG_KODE_VOTER FROM TRANS_POLLING GROUP BY MST_PEGAWAI_MPG_KODE_VOTER";
		$data = $this->db->query($sql);
		return $data;

	}

}