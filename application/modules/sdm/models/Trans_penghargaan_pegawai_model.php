<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class Trans_penghargaan_pegawai_model extends MY_Model {

	public function __construct() {
			parent::__construct();
			$this->db = $this->load->database('sdm', true);
	}

	public function getTransPenghargaan() {
		$sql = "SELECT TPP.TPENGP_ID,
				TPP.MST_PEGAWAI_MPG_KODE,
				TPP.REF_JNS_PENG_RJPENG_KODE,
				TPP.TPENGP_NO_SK,
				TPP.RJPENG_KETERANGAN,
				TPP.TPENGP_INSERTDATE,
				TPP.TPENGP_USERINSERT,
				TPP.TPENGP_LASTUPDATE,
				TPP.TPENGP_USERUPDATE,
				TO_CHAR(TPP.TPENGP_TGL_SK,'DD-MM-YYYY') AS TPENGP_TGL_SK,
				MP.MPG_NIP, 
				MP.MPG_GELAR_DEPAN, 
				MP.MPG_NAMA, 
				MP.MPG_GELAR_BELAKANG, 
				RJP.RJPENG_NAMA, 
				RKP.RKPENG_NAMA 
				FROM TRANS_PENGHARGAAN_PEGAWAI TPP 
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPP.MST_PEGAWAI_MPG_KODE
				-- LEFT JOIN 
				-- (
				--  SELECT TUP.MST_UNIT_MSU_KODE, max(TUP.TUP_TGL_SKMULAI ), TUP.MST_PEGAWAI_MPG_KODE
				--  FROM TRANS_UNIT_PEGAWAI TUP 
				--  GROUP BY TUP.MST_UNIT_MSU_KODE, TUP.MST_PEGAWAI_MPG_KODE
				-- )TUPJOIN
				-- ON TUPJOIN.MST_PEGAWAI_MPG_KODE = TPP.MST_PEGAWAI_MPG_KODE
				-- LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUPJOIN.MST_UNIT_MSU_KODE
				LEFT JOIN REF_JENIS_PENGHARGAAN RJP ON RJP.RJPENG_KODE = TPP.REF_JNS_PENG_RJPENG_KODE
				LEFT JOIN REF_KATEGORI_PENGHARGAAN RKP ON RKP.RKPENG_KODE = RJP.REF_KAT_PENG_RKPENG_KODE
				ORDER BY TPP.TPENGP_TGL_SK ASC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getRefPenghargaan()
	{
		$query = $this->db->get_where('REF_JENIS_PENGHARGAAN', array('RJPENG_ISAKTIF'=>'1'));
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
}
