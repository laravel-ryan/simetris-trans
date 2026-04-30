<?php
if (!defined('BASEPATH')){exit('No direct script access allowed');}

/**
 * Model Dispensasi Fasilitas Pegawai
 */
class Mst_fasilitas_pegawai_model extends MY_Model
{
	/**
	 * Konstruktor
	 */
	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Select data Dispensasi Fiasilitas Pegawai
	 * @param  string $keyword Kata kunci pencarian
	 * @return {Object}
	 */
	public function getDataDispensasiFasilitasPegawai( $keyword = '' )
	{
		$this->db->select('MDFAS_KODE,RCB_KODE,RCB_NAMA,RJPG_KODE,RJPG_NAMA,RHPST_KODE,RHPST_NAMA,RGPG_KODE,RGPG_NAMA,RKLS_KODE,RKLS_NAMA,MDFAS_TGL_AWAL,MDFAS_TGL_AKHIR,MDFAS_PROSENTASE');
		$this->db->join('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = MST_DISPENSASI_FASILITAS.REF_CARA_BAYAR_RCB_KODE');
		$this->db->join('REF_JENIS_PEGAWAI','REF_JENIS_PEGAWAI.RJPG_KODE = MST_DISPENSASI_FASILITAS.REF_JENIS_PEGAWAI_RJPG_KODE');
		$this->db->join('REF_HUBUNGAN_PESERTA','REF_HUBUNGAN_PESERTA.RHPST_KODE = MST_DISPENSASI_FASILITAS.REF_HUB_PST_RHPST_KODE');
		$this->db->join('REF_GOLONGAN_PEGAWAI','REF_GOLONGAN_PEGAWAI.RGPG_KODE = MST_DISPENSASI_FASILITAS.REF_GOLONGAN_PEGAWAI_RGPG_KODE');
		$this->db->join('REF_KELAS','REF_KELAS.RKLS_KODE = MST_DISPENSASI_FASILITAS.REF_KELAS_RKLS_KODE');
		$this->db->order_by('RCB_KODE,RJPG_KODE,RHPST_KODE,RKLS_KODE','ASC');

		if( !empty($keyword) ){
			$this->db->like ('lower(RJPG_NAMA)', strtolower($keyword));
		}

		$query = $this->db->get('MST_DISPENSASI_FASILITAS');
		return $query;
	}

	/**
	 * Get data cara bayar
	 * @return {object}
	 */
	public function getCaraBayar() 
	{
		$this->db->select('RCB_KODE, RCB_NAMA');
		$this->db->where('RCB_GROUP','2');
		$this->db->where('RCB_LEVEL','1');
		$this->db->order_by('RCB_KODE','asc');		
		$qry = $this->db->get('REF_CARA_BAYAR');
        return $qry;
	}

	/**
	 * get data jenis pegawai
	 * @return {object}
	 */
	public function getJenisPegawai()
	{
		$this->db->select('RJPG_KODE,RJPG_NAMA');
		$this->db->order_by('RJPG_NAMA','ASC');
		$query = $this->db->get('REF_JENIS_PEGAWAI');
		return $query;
	}

	/**
	 * Get data hubungan peserta
	 * @return {object}
	 */
	public function getHubunganPeserta()
	{
		$this->db->select('RHPST_KODE,RHPST_NAMA');
		$this->db->order_by('RHPST_NAMA','ASC');
		$query = $this->db->get('REF_HUBUNGAN_PESERTA');
		return $query;
	}

	/**
	 * Get data golongan pegawai
	 * @return {object}
	 */
	public function getGolonganPegawai()
	{
		$this->db->select('RGPG_KODE,RGPG_NAMA');
		$this->db->where('RGPG_LEVEL','0');
		$this->db->order_by('RGPG_NAMA','ASC');
		$query = $this->db->get('REF_GOLONGAN_PEGAWAI');
		return $query;
	}

	/**
	 * Get data kelas
	 * @return {}
	 */
	public function getKelas()
	{
		$this->db->select('RKLS_KODE,RKLS_NAMA');
		$this->db->order_by('RKLS_NAMA','ASC');
		$this->db->where('RKLS_LEVEL','1');
		$this->db->where('RKLS_TINGKAT !=','1');
		$query = $this->db->get('REF_KELAS');
		return $query;
	}

	/**
	 * Create row dispensasi pegawai
	 * @param  (array) $arr Array dengan index nama kolom db
	 * @return 
	 */
	public function createNewData( $arr )
	{
		if( $arr )
		{
			foreach((array)$arr as $field => $value)
			{
				$bool = TRUE;
				if( in_array($field, array('MDFAS_TGL_AWAL','MDFAS_TGL_AKHIR'))){
					$bool = FALSE;
				}
				$this->db->set($field,$value,$bool);
			}

			$this->db->set('MDFAS_KODE','SC_MST_DISPENSASI_FASILITAS.nextval',FALSE);
			$insert = $this->db->insert('MST_DISPENSASI_FASILITAS');
			return $insert;
		}
	}

	/**
	 * Ubah data fasilitas pegawai
	 * @param  (array) $arr Array dengan index nama kolom tabel
	 * @param  (int) $id  Kode Fasilitas pegawai
	 * @return (boolean)
	 */
	public function updateData( $arr, $id )
	{
		if( $arr )
		{
			foreach((array)$arr as $field => $value)
			{
				$bool = TRUE;
				if( in_array($field, array('MDFAS_TGL_AWAL','MDFAS_TGL_AKHIR'))){
					$bool = FALSE;
				}
				$this->db->set($field,$value,$bool);
			}
			$this->db->where('MDFAS_KODE',$id);
			$update = $this->db->update('MST_DISPENSASI_FASILITAS');
			return $update;
		}
	}

}
