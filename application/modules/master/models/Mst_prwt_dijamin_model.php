<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_prwt_dijamin_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_mst_prwt_dijamin() {
		$this->db->select('MPLYD_KODE,RCB_KODE,RCB_NAMA, MINS_KODE,MINS_NAMA, RKPL_NAMA, RGP_KODE, RGP_NAMA, RKLS_KODE, RKLS_NAMA, MPLYD_TGL_AWAL, MPLYD_TGL_AKHIR, MPLYD_PERSEN_DIJAMIN, MPLYD_NOMINAL_DIJAMIN, MPLYD_PERSEN_CS, MPLYD_NOMINAL_CS, MPLYD_PERSEN_SUBSIDI, MPLYD_NOMINAL_SUBSIDI, MPLYD_NOMINAL_JSRS, MPLYD_NOMINAL_JSBHP, MPLYD_NOMINAL_JSALAT, MPLYD_NOMINAL_JPOPERATOR, MPLYD_NOMINAL_JPANESTHESI, MPLYD_NOMINAL_JPPARAMEDIK');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = MST_PLYRWT_DIJAMIN.REF_CARA_BAYAR_RCB_KODE');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MST_PLYRWT_DIJAMIN.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('REF_KATEGORI_PLY', 'REF_KATEGORI_PLY.RKPL_KODE = MST_PLYRWT_DIJAMIN.REF_KATEGORI_PLY_RKPL_KODE');
		$this->db->join ('REF_GOL_PESERTA', 'REF_GOL_PESERTA.RGP_KODE = MST_PLYRWT_DIJAMIN.REF_GOL_PESERTA_RGP_KODE');
		$this->db->join ('REF_KELAS', 'REF_KELAS.RKLS_KODE = MST_PLYRWT_DIJAMIN.REF_KELAS_RKLS_KODE');
		$this->db->order_by('RCB_KODE, MINS_KODE, RKPL_KODE','asc');
		$qry = $this->db->get_where('MST_PLYRWT_DIJAMIN','MPLYD_ISPERAWATAN = 1');
        return $qry;
    }
	
	function get_mst_prwt_dijamin_by_name($name){
		$this->db->select('MPLYD_KODE,RCB_KODE,RCB_NAMA, MINS_KODE, MINS_NAMA, RKPL_NAMA, RGP_KODE, RGP_NAMA, RKLS_KODE, RKLS_NAMA, MPLYD_TGL_AWAL, MPLYD_TGL_AKHIR, MPLYD_PERSEN_DIJAMIN, MPLYD_NOMINAL_DIJAMIN, MPLYD_PERSEN_CS, MPLYD_NOMINAL_CS, MPLYD_PERSEN_SUBSIDI, MPLYD_NOMINAL_SUBSIDI, MPLYD_NOMINAL_JSRS, MPLYD_NOMINAL_JSBHP, MPLYD_NOMINAL_JSALAT, MPLYD_NOMINAL_JPOPERATOR, MPLYD_NOMINAL_JPANESTHESI, MPLYD_NOMINAL_JPPARAMEDIK');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = MST_PLYRWT_DIJAMIN.REF_CARA_BAYAR_RCB_KODE');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MST_PLYRWT_DIJAMIN.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('REF_KATEGORI_PLY', 'REF_KATEGORI_PLY.RKPL_KODE = MST_PLYRWT_DIJAMIN.REF_KATEGORI_PLY_RKPL_KODE');
		$this->db->join ('REF_GOL_PESERTA', 'REF_GOL_PESERTA.RGP_KODE = MST_PLYRWT_DIJAMIN.REF_GOL_PESERTA_RGP_KODE');
		$this->db->join ('REF_KELAS', 'REF_KELAS.RKLS_KODE = MST_PLYRWT_DIJAMIN.REF_KELAS_RKLS_KODE');
		$this->db->like ('lower(MINS_NAMA)', strtolower($name));
		$this->db->order_by('RCB_KODE, MINS_KODE, RKPL_KODE','asc');
		$qry = $this->db->get_where('MST_PLYRWT_DIJAMIN','MPLYD_ISPERAWATAN = 1');
        return $qry;
	}
    
	function get_kode_kategori_pelayanan() {
		$this->db->select('RKPL_KODE, RKPL_NAMA');
		$qry = $this->db->get('REF_KATEGORI_PLY');
        return $qry;
	}
	    
	function get_kode_cara_bayar() {
		$this->db->select('RCB_KODE, RCB_NAMA');
		$this->db->order_by('RCB_KODE','asc');
		$qry = $this->db->get('REF_CARA_BAYAR');
        return $qry;
	}
	
	function get_kode_unit_instalasi() {
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->where('MINS_LEVEL',1);
		$qry = $this->db->get('MST_UNIT_INSTALASI');
        return $qry;
	}	
	
	function get_kode_kelas() {
		$this->db->select('RKLS_KODE, RKLS_NAMA');
		$qry = $this->db->get('REF_KELAS');
        return $qry;
	}
	
	function get_kode_gol_peserta() {
		$this->db->select('RGP_KODE, RGP_NAMA');
		$qry = $this->db->get('REF_GOL_PESERTA');
        return $qry;
	}

	/**
	 * Tambah data pelayanan dijamin
	 * @param  (array) $row Array data dengan index nama field
	 * @return (boolean)   Result saved data.
	 */
	public function create_perawatan_dijamin( $row )
	{
		if( $row )
		{
			$r_field = array('MPLYD_TGL_AWAL','MPLYD_TGL_AKHIR','REF_CARA_BAYAR_RCB_KODE','MST_UNIT_INSTALASI_MINS_KODE','REF_GOL_PESERTA_RGP_KODE','REF_KELAS_RKLS_KODE');
			$bool = TRUE;
			foreach((array)$row as $field=>$data){
				if( in_array($field, $r_field) ){
					$bool = FALSE;
				}
				$this->db->set($field,$data,$bool);
			}

			$this->db->set('MPLYD_KODE','SC_MST_PLYRWT_DIJAMIN.nextval',FALSE);
			$insert = $this->db->insert('MST_PLYRWT_DIJAMIN');
			return $insert;
		}
	}

	/**
	 * Ubah data row perawatn dijamin
	 * @param  (array) $row Array row dengan index nama kolom tabel
	 * @param  (int) $id  MPLYD_KODE
	 * @return (boolean)
	 */
	public function update_perawatan_dijamin( $row, $id )
	{
		if( $row )
		{
			$r_field = array('MPLYD_TGL_AWAL','MPLYD_TGL_AKHIR');
			$bool = TRUE;
			foreach((array)$row as $field=>$data){
				if( in_array($field, $r_field) ){
					$bool = FALSE;
				}
				$this->db->set($field,$data,$bool);
			}

			$this->db->where("MPLYD_KODE", $id);
			$update = $this->db->update("MST_PLYRWT_DIJAMIN");
			return $update;
		}
	}
}