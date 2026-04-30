<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * Class model Master Pelayanan Perawatan Fasilitas
 * Modified by : Nanank
 */
class mst_plyrwt_fasilitas_model extends MY_Model {

	/**
	 * The constructor
	 */
    public function __construct() {
        parent::__construct();
    }
	
	/**
	 * Get Data Master Pelayanan Perawatan Fasilitas
	 * @param  string $keyword Kata kunci pencarian
	 * @return object          Object db row
	 */
    public function get_mst_plyrwt_fasilitas( $keyword = '' )
    {
    	$this->db->select('MPLYF_KODE, RCB_KODE,RCB_NAMA, MINS_KODE,MINS_NAMA, RJPG_KODE,RJPG_NAMA, RGPG_KODE,RGPG_NAMA,RHPST_KODE, RHPST_NAMA, RKLS_KODE,RKLS_NAMA, RKPL_KODE,RKPL_NAMA, MPLYF_TGL_AWAL, MPLYF_TGL_AKHIR, MPLYF_PERSEN_JSRS, MPLYF_PERSEN_JSBHP, MPLYF_PERSEN_JSALAT, MPLYF_PERSEN_JPOPERATOR, MPLYF_PERSEN_JPANESTHESI, MPLYF_PERSEN_JPPARAMEDIK');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = MST_PLYRWT_FASILITAS.REF_CARA_BAYAR_RCB_KODE');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MST_PLYRWT_FASILITAS.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('REF_KATEGORI_PLY', 'REF_KATEGORI_PLY.RKPL_KODE = MST_PLYRWT_FASILITAS.REF_KATEGORI_PLY_RKPL_KODE');
		$this->db->join ('REF_JENIS_PEGAWAI', 'REF_JENIS_PEGAWAI.RJPG_KODE = MST_PLYRWT_FASILITAS.REF_JENIS_PEGAWAI_RJPG_KODE');
		$this->db->join ('REF_GOLONGAN_PEGAWAI', 'REF_GOLONGAN_PEGAWAI.RGPG_KODE = MST_PLYRWT_FASILITAS.REF_GOLONGAN_PEGAWAI_RGPG_KODE');
		$this->db->join ('REF_HUBUNGAN_PESERTA', 'REF_HUBUNGAN_PESERTA.RHPST_KODE = MST_PLYRWT_FASILITAS.REF_HUB_PST_RHPST_KODE');
		$this->db->join ('REF_KELAS', 'REF_KELAS.RKLS_KODE = MST_PLYRWT_FASILITAS.REF_KELAS_RKLS_KODE');

		if( !empty($keyword) ){
			$this->db->like ('lower(RJPG_NAMA)', strtolower($keyword));
		}

		$this->db->order_by('MINS_KODE, RJPG_KODE, RGPG_KODE, RHPST_KODE, RKPL_KODE','asc');
		$qry = $this->db->get('MST_PLYRWT_FASILITAS');
        return $qry;
    }

    /**
     * Insert new data
     * @param  array $arr Array dengan index nama kolom
     * @return boolean      True = success, false = fail
     */
    public function create_mst_plyrwt_fasilitas( $arr )
    {
    	if( $arr )
    	{
    		foreach ((array)$arr as $field => $value) {
    			$bool = true;
    			if( in_array($field, array('MPLYF_TGL_AWAL','MPLYF_TGL_AKHIR')) ){
    				$bool = false;
    			}
    			$this->db->set($field,$value,$bool);
    		}
    		$this->db->set('MPLYF_KODE','SC_MST_PLYRWT_FASILITAS.nextval',false);
    		return $this->db->insert('MST_PLYRWT_FASILITAS');
    	}
    }
    
    /**
     * Ubah data master perawatan fasilitas
     * @param  array 	$arr  	Array dengan index nama kolom
     * @param  int 		$kode 	Id data yg akan diubah
     * @return boolean   		True = berhasil, False = gagal
     */
    public function update_mst_plyrwt_fasilitas($arr,$kode)
    {
    	if( $arr && $kode )
    	{
    		foreach ((array)$arr as $field => $value) {
    			$bool = true;
    			if( in_array($field, array('MPLYF_TGL_AWAL','MPLYF_TGL_AKHIR')) ){
    				$bool = false;
    			}
    			$this->db->set($field,$value,$bool);
    		}
    		$this->db->where('MPLYF_KODE',$kode);
    		return $this->db->update('MST_PLYRWT_FASILITAS');
    	}
    }

    /**
     * Get Kategori Pelayanan
     * @return object
     */
	function get_kode_kategori_pelayanan() {
		$this->db->select('RKPL_KODE, RKPL_NAMA');
		$qry = $this->db->get('REF_KATEGORI_PLY');
        return $qry;
	}
	   
	/**
	 * Get Kode cara Bayar
	 * @return object
	 */
	function get_kode_cara_bayar() {
		$this->db->select('RCB_KODE, RCB_NAMA');
		$this->db->where('RCB_GROUP','2');
		$this->db->where('RCB_LEVEL','1');
		$this->db->order_by('RCB_KODE','asc');
		$qry = $this->db->get('REF_CARA_BAYAR');
        return $qry;
	}
	
	/**
	 * Get Kode Unit Instalasi
	 * @return object
	 */
	function get_kode_unit_instalasi() {
		$this->db->select('MINS_KODE, MINS_NAMA');
		$qry = $this->db->get('MST_UNIT_INSTALASI');
        return $qry;
	}
	
	/**
	 * Get Kode Jenis Pegawai
	 * @return object
	 */
	function get_kode_jenis_pegawai() {
		$this->db->select('RJPG_KODE, RJPG_NAMA');
		$qry = $this->db->get('REF_JENIS_PEGAWAI');
        return $qry;
	}
	
	/**
	 * Get Kode Golongan Pegawai
	 * @return object
	 */
	function get_kode_golongan_pegawai() {
		$this->db->select('RGPG_KODE, RGPG_NAMA');
		$this->db->where('RGPG_LEVEL','0');
		$qry = $this->db->get('REF_GOLONGAN_PEGAWAI');
        return $qry;
	}
	
	/**
	 * Get Kode Hubungan Peserta
	 * @return object
	 */
	function get_kode_hubungan_peserta() {
		$this->db->select('RHPST_KODE, RHPST_NAMA');
		$qry = $this->db->get('REF_HUBUNGAN_PESERTA');
        return $qry;
	}
	
	/**
	 * Get Refrensi Kelas
	 * @return object
	 */
	function get_kode_kelas() {
		$this->db->select('RKLS_KODE, RKLS_NAMA');
		$this->db->order_by('RKLS_NAMA','ASC');
		$qry = $this->db->get('REF_KELAS');
        return $qry;
	}
	    
	
}