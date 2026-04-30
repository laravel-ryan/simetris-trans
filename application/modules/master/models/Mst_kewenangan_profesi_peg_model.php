<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_kewenangan_profesi_peg_model extends MY_Model {

	public function __construct() {
		parent::__construct();
	}
	public function getListMstProduk($key= '')
	{
		$sql = "SELECT MPRO_KODE \"id\", MPRO_NAMA ||' ('||MPRO_KODE||')' \"text\" FROM MST_PRODUK WHERE MPRO_ISAKTIF = '1' AND UPPER(MPRO_NAMA) LIKE UPPER('%".$key."%')";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getDataKewenagan($jenis_tenaga_kerja, $produk )
	{	
		$where = '';
		if($jenis_tenaga_kerja){
			$where .= ' AND MKPP.REF_JNS_TNGKRJ_RJKTK_KODE = '.$jenis_tenaga_kerja;
		}
		if($produk){
			$where .=' AND MKPP.MST_PRODUK_MPRO_KODE LIKE \'%'.$produk.'%\'';
		}
		$sql = "SELECT MKPP.MKPP_KODE \"id\"
					,MKPP.REF_JNS_TNGKRJ_RJKTK_KODE \"jenis_tenaga_kerja_kode\"
					,RJTK.RJKTK_NAMA \"jenis_tenaga_kerja_text\"
					,MKPP.MKPP_NAMA \"nama_mkpp\"
					,MKPP.MKPP_KETERANGAN \"keterangan_mkpp\"
					,MKPP.MST_PRODUK_MPRO_KODE \"produk_kode\"
					,MKPP.MKPP_ISAKTIF \"isAktif\"
					,MKPP.REF_KAT_KEWNGN_PROF_RKKP_KODE \"kategori_kewenangan_kode\"
					,RKKP.RKKP_NAMA \"kategori_kewenangan_nama\"
					,MKPP.MST_KEG_LOGB_MKL_KODE \"kegiatan_logbook_kode\"
					,MKL.MKL_NAMA \"kegiatan_logbook_nama\"
				FROM MST_KEWENANGAN_PROFESI_PEG MKPP
				LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJTK ON RJTK.RJKTK_KODE = MKPP.REF_JNS_TNGKRJ_RJKTK_KODE
				LEFT JOIN REF_KAT_KEWENANGAN_PROFESI RKKP ON MKPP.REF_KAT_KEWNGN_PROF_RKKP_KODE = RKKP.RKKP_KODE
				LEFT JOIN MST_KEGIATAN_LOGBOOK MKL ON MKPP.MST_KEG_LOGB_MKL_KODE = MKL.MKL_KODE
				WHERE RJTK.RJKTK_ISAKTIF = '1'".$where;
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getMpNama($MPRO_KODE)
	{
		$this->db->select('MPRO_NAMA');
		$query = $this->db->get_where('MST_PRODUK', array('MPRO_KODE'=>$MPRO_KODE,
														'MPRO_ISAKTIF'=>'1'));
		$result = $query->row();
		$nama_produk = 'data tidak ditemukan.';
		if(!empty($result)){
			$nama_produk = $result->MPRO_NAMA;
		}
		return $nama_produk;
	}
	public function simpanDataKewenangan($user, $jenisTenagaKerja, $kategoriKewenangan, $kewenangan, $stringLogbook, $stringproduk)
	{
		if($kewenangan['is_aktif'] == 'true'){
			$is_aktif = '1';
		}
		else{
			$is_aktif = '0';
		}

		$this->db->set('REF_JNS_TNGKRJ_RJKTK_KODE', $jenisTenagaKerja);
		$this->db->set('MKPP_NAMA', $kewenangan['nama_kewenangan']);
		$this->db->set('MKPP_KETERANGAN', $kewenangan['keterangan_kewenangan']);
		$this->db->set('REF_KAT_KEWNGN_PROF_RKKP_KODE', $kategoriKewenangan);
		$this->db->set('MST_KEG_LOGB_MKL_KODE', $stringLogbook);
		$this->db->set('MST_PRODUK_MPRO_KODE', $stringproduk);
		$this->db->set('MKPP_ISAKTIF', $is_aktif);
		$this->db->set('MKPP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('MKPP_USERUPDATE', $user);
		$this->db->trans_begin();
		if($kewenangan['id_kewenangan'] != ''){
			$this->db->where('MKPP_KODE', $kewenangan['id_kewenangan']);
			$this->db->update('MST_KEWENANGAN_PROFESI_PEG');
		}
		else{
			$this->db->set('MKPP_KODE', 'SC_MST_KEWENANGAN_PROFESI_PEG.NEXTVAL', FALSE);
			$this->db->insert('MST_KEWENANGAN_PROFESI_PEG');
		}
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}

	}
	public function simpanKewenangan($data_input)
	{
		$this->db->set('REF_JNS_TNGKRJ_RJKTK_KODE', $data_input['jenisKetenagakerjaanInput']);
		$this->db->set('MKPP_NAMA', $data_input['nama_master_kewenangan_input']);
		$this->db->set('MKPP_KETERANGAN', $data_input['keterangan_master_kewenangan_input']);
		$this->db->set('REF_KAT_KEWNGN_PROF_RKKP_KODE', $data_input['kategori_kewenangan']);
		$this->db->set('MST_KEG_LOGB_MKL_KODE', $data_input['kegiatan_logbook']);
		$this->db->set('MST_PRODUK_MPRO_KODE', $data_input['mstProdukInput']);
		$this->db->set('MKPP_ISAKTIF', $data_input['isAktif_master_kewenangan_input']);
		$this->db->set('MKPP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('MKPP_USERUPDATE', $data_input['user']);
		$this->db->trans_begin();
		if($data_input['id'] != ''){
			$this->db->where('MKPP_KODE', $data_input['id']);
			$this->db->update('MST_KEWENANGAN_PROFESI_PEG');
		}
		else{
			$this->db->set('MKPP_KODE', 'SC_MST_KEWENANGAN_PROFESI_PEG.NEXTVAL', FALSE);
			$this->db->insert('MST_KEWENANGAN_PROFESI_PEG');
		}
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}

	}
	public function listKegiatanLogbook($q)
	{
		$sql = "SELECT MKL_KODE \"id\", MKL_NAMA \"text\" FROM MST_KEGIATAN_LOGBOOK WHERE MKL_ISAKTIF = '1' AND UPPER(MKL_NAMA) LIKE UPPER('%".$q."%')";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getLogBookName()
	{
		$sql = "SELECT MKL_KODE, MKL_NAMA FROM MST_KEGIATAN_LOGBOOK WHERE MKL_ISAKTIF = '1'";
		$query = $this->db->query($sql);
		return $query->result_array();	
	}
	public function getProdukName()
	{
		$sql = "SELECT MPRO_KODE, MPRO_NAMA FROM MST_PRODUK WHERE MPRO_ISAKTIF = '1'";
		$query = $this->db->query($sql);
		return $query->result_array();	
	}
	public function loadDataKewenangan($jenisTenagaKerja, $kategoriKewenangan)
	{
		$sql = "SELECT
				MKPP_KODE \"id_kewenangan\", 
				REF_JNS_TNGKRJ_RJKTK_KODE \"jenis_tenaga_kerja_kode\", 
				MKPP_NAMA \"nama_kewenangan\", 
				MKPP_KETERANGAN \"keterangan_kewenangan\", 
				MST_PRODUK_MPRO_KODE \"produk_kode\",  
				CASE WHEN MKPP_ISAKTIF = '1' THEN 1 ELSE 0 END \"is_aktif\",
				MKPP_LASTUPDATE \"lastupdate\", 
				MKPP_USERUPDATE \"userupdate\", 
				REF_KAT_KEWNGN_PROF_RKKP_KODE \"kat_kewenangan_kode\", 
				MST_KEG_LOGB_MKL_KODE \"keg_logb_kode\"
				FROM MST_KEWENANGAN_PROFESI_PEG
				WHERE REF_JNS_TNGKRJ_RJKTK_KODE = '".$jenisTenagaKerja."' AND REF_KAT_KEWNGN_PROF_RKKP_KODE = '".$kategoriKewenangan."'";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function loadDataLogBook($idKewenangan)
	{
		$sql = "
				select MKL_KODE \"id_log_book\"
				,MKL_NAMA \"nama_log_book\"
				,MKL_KETERANGAN from MST_KEGIATAN_LOGBOOK WHERE MKL_KODE IN(
				select regexp_substr(
				(SELECT MST_KEG_LOGB_MKL_KODE FROM MST_KEWENANGAN_PROFESI_PEG WHERE MKPP_KODE = '".$idKewenangan."')
				,'[^|]+', 1, LEVEL
				) from dual
				connect by regexp_substr(
				(SELECT MST_KEG_LOGB_MKL_KODE FROM MST_KEWENANGAN_PROFESI_PEG WHERE MKPP_KODE = '".$idKewenangan."')
				, '[^|]+', 1, LEVEL
				) is not null )";
		$query = $this->db->query($sql);
		return $query->result_array();

	}
	public function loadDataProduk($idKewenangan)
	{
		$sql = "SELECT 
				MPRO_KODE \"id_produk\"
				,MPRO_NAMA \"nama_produk\" FROM MST_PRODUK WHERE MPRO_KODE IN(
				select regexp_substr(
				(SELECT MST_PRODUK_MPRO_KODE FROM MST_KEWENANGAN_PROFESI_PEG WHERE MKPP_KODE = '".$idKewenangan."')
				,'[^|]+', 1, LEVEL
				) from dual
				connect by regexp_substr(
				(SELECT MST_PRODUK_MPRO_KODE FROM MST_KEWENANGAN_PROFESI_PEG WHERE MKPP_KODE = '".$idKewenangan."')
				, '[^|]+', 1, LEVEL
				) is not null )";
		$query = $this->db->query($sql);
		return $query->result_array();

	}
}