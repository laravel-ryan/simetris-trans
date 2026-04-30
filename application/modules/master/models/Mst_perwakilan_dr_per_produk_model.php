<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_perwakilan_dr_per_produk_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_mst_perwakilan_dr_per_produk() {
		$this->db->select('MPWDPP_KODE, MPWDPP_TGL_AWAL, MPWDPP_TGL_AKHIR, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MST_PEGAWAI_MPG_KODE, B.MPG_NAMA DOKTER, MPWDPP_STATUS_WAKIL, MST_BANK_MBA_KODE, MBA_NAMA, MPWDPP_NOREK, MST_PEGAWAI_MPG_KD, A.MPG_NAMA WAKIL, MPWDPP_ISAKTIF, MPWDPP_USERUPDATE');
		$this->db->join ('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = MST_PERWAKILAN_DR_PER_PRODUK.MST_PRODUK_MPRO_KODE');
		$this->db->join ('MST_PEGAWAI A', 'A.MPG_KODE = MST_PERWAKILAN_DR_PER_PRODUK.MST_PEGAWAI_MPG_KD','left');
		$this->db->join ('MST_PEGAWAI B', 'B.MPG_KODE = MST_PERWAKILAN_DR_PER_PRODUK.MST_PEGAWAI_MPG_KODE','left');
		$this->db->join ('MST_BANK', 'MST_BANK.MBA_KODE = MST_PERWAKILAN_DR_PER_PRODUK.MST_BANK_MBA_KODE','left');
		$this->db->order_by('MPRO_KODE, MPWDPP_STATUS_WAKIL','asc');
		$qry = $this->db->get('MST_PERWAKILAN_DR_PER_PRODUK');
        return $qry;
    }
	
	function get_mst_perwakilan_dr_per_produk_by_id($id){
		$this->db->select("MPWDPP_KODE, to_char(MPWDPP_TGL_AWAL, 'DD-MM-YYYY') AS MPWDPP_TGL_AWAL, to_char(MPWDPP_TGL_AKHIR, 'DD-MM-YYYY') AS MPWDPP_TGL_AKHIR, MST_PRODUK_MPRO_KODE, MST_PEGAWAI_MPG_KODE, MPWDPP_STATUS_WAKIL, MST_BANK_MBA_KODE, MPWDPP_NOREK, MST_PEGAWAI_MPG_KD, MPWDPP_ISAKTIF ", FALSE);
        $qry = $this->db->get_where('MST_PERWAKILAN_DR_PER_PRODUK', array('MPWDPP_KODE' => $id));
        return $qry;
	}
	
	function get_mst_perwakilan_dr_per_produk_by_name($name){
		$this->db->select('MPWDPP_KODE, MPWDPP_TGL_AWAL, MPWDPP_TGL_AKHIR, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MST_PEGAWAI_MPG_KODE, B.MPG_NAMA DOKTER, MPWDPP_STATUS_WAKIL, MST_BANK_MBA_KODE, MBA_NAMA, MPWDPP_NOREK, MST_PEGAWAI_MPG_KD, A.MPG_NAMA WAKIL, MPWDPP_ISAKTIF, MPWDPP_USERUPDATE');
		$this->db->join ('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = MST_PERWAKILAN_DR_PER_PRODUK.MST_PRODUK_MPRO_KODE');
		$this->db->join ('MST_PEGAWAI A', 'A.MPG_KODE = MST_PERWAKILAN_DR_PER_PRODUK.MST_PEGAWAI_MPG_KD','left');
		$this->db->join ('MST_PEGAWAI B', 'B.MPG_KODE = MST_PERWAKILAN_DR_PER_PRODUK.MST_PEGAWAI_MPG_KODE','left');
		$this->db->join ('MST_BANK', 'MST_BANK.MBA_KODE = MST_PERWAKILAN_DR_PER_PRODUK.MST_BANK_MBA_KODE','left');
		$this->db->like ('lower(B.MPG_NAMA)', strtolower($name));
		$this->db->order_by('MPWDPP_KODE','asc');
		$qry = $this->db->get('MST_PERWAKILAN_DR_PER_PRODUK');
        return $qry;
	}
    
	function get_kode_produk() {
		$query = $this->db->query("SELECT MPRO_KODE, (MPRO_KODE||' | '||MPRO_NAMA) AS MPRO_NAMA FROM MST_PRODUK ORDER BY MPRO_KODE ASC");
        return $query;
	}
    
	function get_kode_pegawai() {
		$query = $this->db->query("SELECT MPG_KODE, (MPG_NAMA||' '||MPG_GELAR_DEPAN||' '||MPG_GELAR_BELAKANG) AS MPG_NAMA FROM MST_PEGAWAI ORDER BY MPG_KODE ASC");
        return $query;
	}
	    
	function get_kode_pegawai_wakil() {
		$this->db->select('MPG_KODE, MPG_NAMA');
		$this->db->join ('MST_PEGAWAI', 'MST_PEGAWAI.MPG_KODE = MST_PERWAKILAN_DR_PER_PRODUK.MST_PEGAWAI_MPG_KODE');
		$qry = $this->db->get_where('MST_PERWAKILAN_DR_PER_PRODUK','MPWDPP_STATUS_WAKIL = 0');
        return $qry;
	}
	    
	function get_kode_bank() {
		$this->db->select('MBA_KODE, MBA_NAMA');
		$qry = $this->db->get('MST_BANK');
        return $qry;
	}
	    
	function insert($data) {
		$qry = $this->db->insert('MST_PERWAKILAN_DR_PER_PRODUK', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MPWDPP_KODE', $id);
		$qry = $this->db->update('MST_PERWAKILAN_DR_PER_PRODUK', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_PERWAKILAN_DR_PER_PRODUK', array('MPWDPP_KODE' => $id)); 
		return "1";
    }
}