<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_prwt_fasilitas_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_mst_prwt_fasilitas() {
		$this->db->select('
                            MPLYF_KODE, 
                            MPLYF_TGL_AWAL, 
                            MPLYF_TGL_AKHIR, 
                            MPLYF_PERSEN_JSRS, 
                            MPLYF_PERSEN_JSBHP, 
                            MPLYF_PERSEN_JSALAT, 
                            MPLYF_PERSEN_JPOPERATOR, 
                            MPLYF_PERSEN_JPANESTHESI, 
                            MPLYF_PERSEN_JPPARAMEDIK, 
                            MPLYF_LASTUPDATE, 
                            MPLYF_USERUPDATE, 
                            REF_CARA_BAYAR_RCB_KODE, RCB_NAMA, 
                            MST_UNIT_INSTALASI_MINS_KODE, MINS_NAMA,
                            REF_KATEGORI_PLY_RKPL_KODE, RKPL_NAMA,
                            REF_JENIS_PEGAWAI_RJPG_KODE, RJPG_NAMA,
                            REF_HUB_PST_RHPST_KODE, RHPST_KODE,
                            REF_GOLONGAN_PEGAWAI_RGPG_KODE, RGPG_NAMA,
                            REF_KELAS_RKLS_KODE, RKLS_NAMA,
                            MPLYF_IS_FASILITAS');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = MST_PLYRWT_FASILITAS.REF_CARA_BAYAR_RCB_KODE');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MST_PLYRWT_FASILITAS.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('REF_KATEGORI_PLY', 'REF_KATEGORI_PLY.RKPL_KODE = MST_PLYRWT_FASILITAS .REF_KATEGORI_PLY_RKPL_KODE');
		$this->db->join ('REF_GOLONGAN_PEGAWAI', 'REF_GOLONGAN_PEGAWAI.RGPG_KODE = MST_PLYRWT_FASILITAS .REF_KATEGORI_PLY_RGPG_KODE');
		$this->db->join ('REF_HUBUNGAN_PESERTA', 'REF_HUBUNGAN_PESERTA.RHPST_KODE = MST_PLYRWT_FASILITAS .REF_HUB_PST_RHPST_KODE');
		$this->db->join ('REF_JENIS_PEGAWAI', 'REF_JENIS_PEGAWAI.RJPG_KODE = MST_PLYRWT_FASILITAS .REF_JENIS_PEGAWAI_RJPG_KODE');
        $this->db->join ('REF_KELAS', 'REF_KELAS.RKLS_KODE = MST_PLYRWT_FASILITAS .REF_KELAS_RKLS_KODE');
        $this->db->order_by('MPLYF_KODE, MINS_KODE, RKPL_KODE','asc');
		$qry = $this->db->get_where('MST_PLYRWT_FASILITAS ','MPLYD_ISPERAWATAN = 1');
        return $qry;
    }
	
	function get_mst_prwt_fasilitas_by_name($name){
		$this->db->select('
                            MPLYF_KODE, 
                            MPLYF_TGL_AWAL, 
                            MPLYF_TGL_AKHIR, 
                            MPLYF_PERSEN_JSRS, 
                            MPLYF_PERSEN_JSBHP, 
                            MPLYF_PERSEN_JSALAT, 
                            MPLYF_PERSEN_JPOPERATOR, 
                            MPLYF_PERSEN_JPANESTHESI, 
                            MPLYF_PERSEN_JPPARAMEDIK, 
                            MPLYF_LASTUPDATE, 
                            MPLYF_USERUPDATE, 
                            REF_CARA_BAYAR_RCB_KODE, RCB_NAMA, 
                            MST_UNIT_INSTALASI_MINS_KODE, MINS_NAMA,
                            REF_KATEGORI_PLY_RKPL_KODE, RKPL_NAMA,
                            REF_JENIS_PEGAWAI_RJPG_KODE, RJPG_NAMA,
                            REF_HUB_PST_RHPST_KODE, RHPST_KODE,
                            REF_GOLONGAN_PEGAWAI_RGPG_KODE, RGPG_NAMA,
                            REF_KELAS_RKLS_KODE, RKLS_NAMA,
                            MPLYF_IS_FASILITAS');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = MST_PLYRWT_FASILITAS.REF_CARA_BAYAR_RCB_KODE');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MST_PLYRWT_FASILITAS.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('REF_KATEGORI_PLY', 'REF_KATEGORI_PLY.RKPL_KODE = MST_PLYRWT_FASILITAS .REF_KATEGORI_PLY_RKPL_KODE');
		$this->db->join ('REF_GOLONGAN_PEGAWAI', 'REF_GOLONGAN_PEGAWAI.RGPG_KODE = MST_PLYRWT_FASILITAS .REF_KATEGORI_PLY_RGPG_KODE');
		$this->db->join ('REF_HUBUNGAN_PESERTA', 'REF_HUBUNGAN_PESERTA.RHPST_KODE = MST_PLYRWT_FASILITAS .REF_HUB_PST_RHPST_KODE');
		$this->db->join ('REF_JENIS_PEGAWAI', 'REF_JENIS_PEGAWAI.RJPG_KODE = MST_PLYRWT_FASILITAS .REF_JENIS_PEGAWAI_RJPG_KODE');
        $this->db->join ('REF_KELAS', 'REF_KELAS.RKLS_KODE = MST_PLYRWT_FASILITAS .REF_KELAS_RKLS_KODE');
 		$this->db->like ('lower(MINS_NAMA)', strtolower($name));
		$this->db->order_by('MPLYF_KODE, MINS_KODE, RKPL_KODE','asc');
		$qry = $this->db->get_where('MST_PLYRWT_FASILITAS ','MPLYD_ISPERAWATAN = 1');
        return $qry;
	}
    
	
	function get_kode_unit_instalasi() {
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->where('MINS_LEVEL',1);
		$qry = $this->db->get('MST_UNIT_INSTALASI');
        return $qry;
	}	
	    
	function get_kode_cara_bayar() {
		$this->db->select('RCB_KODE, RCB_NAMA');
		$this->db->order_by('RCB_KODE','asc');
		$qry = $this->db->get('REF_CARA_BAYAR');
        return $qry;
	}
	function get_kode_kategori_pelayanan() {
		$this->db->select('RKPL_KODE, RKPL_NAMA');
		$qry = $this->db->get('REF_KATEGORI_PLY');
        return $qry;
	}
	
	function get_kode_kelas() {
		$this->db->select('RKLS_KODE, RKLS_NAMA');
		$qry = $this->db->get('REF_KELAS');
        return $qry;
	}
	
	function get_kode_hubungan_peserta() {
		$this->db->select('RJPG_KODE, RJPG_NAMA');
		$qry = $this->db->get('REF_JENIS_PEGAWAI');
        return $qry;
    }
    
    
	function get_kode_golongan_pegawai() {
		$this->db->select('RGPG_KODE, RGPG_NAMA');
		$qry = $this->db->get('REF_GOLONGAN_PEGAWAI');
        return $qry;
	}
    
	function get_kode_jenis_pegawai() {
		$this->db->select('RJPG_KODE, RJPG_NAMA');
		$qry = $this->db->get('REF_JENIS_PEGAWAI');
        return $qry;
	}

	/**
	 * Tambah data pelayanan fasilitas
	 * @param  (array) $row Array data dengan index nama field
	 * @return (boolean)   Result saved data.
	 */
	public function create_perawatan_fasilitas( $row )
	{
		if( $row )
		{
			$r_field = array('MPLYD_TGL_AWAL','MPLYD_TGL_AKHIR','REF_CARA_BAYAR_MPLYF_KODE','MST_UNIT_INSTALASI_MINS_KODE','REF_hubungan_peserta_RHPST_KODE','REF_KELAS_RKLS_KODE');
			$bool = TRUE;
			foreach((array)$row as $field=>$data){
				if( in_array($field, $r_field) ){
					$bool = FALSE;
				}
				$this->db->set($field,$data,$bool);
			}

			$this->db->set('MPLYD_KODE','SC_MST_PLYRWT_FASILITAS .nextval',FALSE);
			$insert = $this->db->insert('MST_PLYRWT_FASILITAS ');
			return $insert;
		}
	}

	/**
	 * Ubah data row perawatn fasilitas
	 * @param  (array) $row Array row dengan index nama kolom tabel
	 * @param  (int) $id  MPLYD_KODE
	 * @return (boolean)
	 */
	public function update_perawatan_fasilitas( $row, $id )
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
			$update = $this->db->update("MST_PLYRWT_FASILITAS ");
			return $update;
		}
	}
}