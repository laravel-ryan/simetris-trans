<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Ref_kat_kewenangan_profesi_model extends MY_Model {

	public function __construct() {
		parent::__construct();
	}
	public function listParentKategoriKewenangan($key, $idRefKatKew = '')
	{
		if(!$idRefKatKew){
			$sql = "SELECT RKKP_KODE \"id\", RKKP_NAMA \"text\" FROM REF_KAT_KEWENANGAN_PROFESI WHERE RKKP_ISAKTIF = '1' AND UPPER(RKKP_NAMA) LIKE UPPER('%".$key."%')";
			$query = $this->db->query($sql);
			return $query->result_array();
		}
		else{
			$idRefKatKew = $idRefKatKew - 1;
			$sql = "SELECT B.RKKP_KODE \"id\", B.RKKP_NAMA \"text\" FROM REF_KAT_KEWENANGAN_PROFESI B WHERE B.RKKP_KODE NOT IN(
			SELECT KODE FROM(
							SELECT 
			                    RKKP_KODE AS KODE,
			                    CONCAT(LPAD('- ', LEVEL, '-'),RKKP_NAMA) AS NAME,
			                    LEVEL
			                FROM REF_KAT_KEWENANGAN_PROFESI
			                START WITH RKKP_PARENT = '".$idRefKatKew."'
			                CONNECT BY NOCYCLE PRIOR RKKP_KODE = RKKP_PARENT)A
			)
			AND B.RKKP_ISAKTIF = '1'
			AND UPPER(B.RKKP_NAMA) LIKE UPPER('%".$key."%')";
			$query = $this->db->query($sql);
			return $query->result_array();
		}
	}
	public function listKategoriKewenangan()
	{
		$sql = "SELECT a.RKKP_KODE \"id\", a.RKKP_NAMA \"rkkp_nama\", a.RKKP_ISAKTIF \"is_aktif\", b.RKKP_KODE \"rkkp_parent_kode\", b.RKKP_NAMA \"rkkp_parent_nama\", a.RKKP_JENIS_KETENAGAKERJAAN \"jenis_ketenagakerjaan_kode\" FROM REF_KAT_KEWENANGAN_PROFESI a LEFT JOIN REF_KAT_KEWENANGAN_PROFESI b ON
		b.RKKP_KODE = a.RKKP_PARENT";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getListJenisTenagaKerja($key= '')
	{
		$sql = "SELECT RJKTK_KODE \"id\", RJKTK_NAMA ||' ('||RJKTK_KODE||')' \"text\" FROM REF_JENIS_KETENAGAKERJAAN WHERE RJKTK_ISAKTIF = '1' AND UPPER(RJKTK_NAMA) LIKE UPPER('%".$key."%')";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function simpanKategoriKewenangan($post)
	{
		$response = array('status'=>false,
						  'msg'=>'Gagal simpan, pesan error tidak diketahui');

		$parentKategoriKewenangan = isset($post['parentKategoriKewenangan'])? $post['parentKategoriKewenangan'] : '';

		$this->db->set('RKKP_NAMA', $post['namaKategoriKewenangan']);
		$this->db->set('RKKP_PARENT', $parentKategoriKewenangan);
		$this->db->set('RKKP_ISAKTIF', $post['statusAktifKategoriKewenangan']);
		$this->db->set('RKKP_JENIS_KETENAGAKERJAAN', $post['jenisTenagaKerja']);
		$this->db->set('RKKP_LASTUPDATE', 'SYSDATE', false);
		$this->db->set('RKKP_USERUPDATE', $post['user']);
		$catchError = false;
		if(isset($post['idKategoriKewenangan']) AND $post['idKategoriKewenangan'] != ''){
			$this->db->where('RKKP_KODE', $post['idKategoriKewenangan']);
			try {
				$this->db->update('REF_KAT_KEWENANGAN_PROFESI');
			} catch (Exception $e) {
				$catchError = true;
				$response['msg'] = 'Gagal update dengan pesan '.$e;
			}
		}
		else{
			try {
				$this->db->set('RKKP_KODE', 'SC_REF_KAT_KEWENANGAN_PROFESI.NEXTVAL', FALSE);
				$this->db->insert('REF_KAT_KEWENANGAN_PROFESI');
			} catch (Exception $e) {
				$catchError = true;
				$response['msg'] = 'Gagal simpan dengan pesan '.$e;
			}
		}
		if(!$catchError){
			$response = array('status'=>true,
						  'msg'=>'Berhasil simpan.');
		}
		return $response;		
	}
	public function getJenisTenagaKerjaNama($RJKTK_KODE)
	{
		$this->db->select('RJKTK_NAMA');
		$query = $this->db->get_where('REF_JENIS_KETENAGAKERJAAN', array('RJKTK_KODE'=>$RJKTK_KODE,
														'RJKTK_ISAKTIF'=>'1'));
		$result = $query->row();
		$nama_jenis_tenaga_kerja = 'data tidak ditemukan.';
		if(!empty($result)){
			$nama_jenis_tenaga_kerja = $result->RJKTK_NAMA;
		}
		return $nama_jenis_tenaga_kerja;
	}
}