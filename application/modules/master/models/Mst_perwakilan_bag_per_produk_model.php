<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_perwakilan_bag_per_produk_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_mst_perwakilan_bag_per_produk() {
		$this->db->select('MPWBPP_KODE, MPWBPP_TGL_AWAL, MPWBPP_TGL_AKHIR, REF_FORMASI_TIND_RFTIND_KODE, RFTIND_NAMA, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MST_PEGAWAI_MPG_KODE, MPG_NAMA, MST_BANK_MBA_KODE, MBA_NAMA, MPWBPP_NOREK, MPWBPP_ISAKTIF, MPWBPP_USERUPDATE');
		$this->db->join ('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = MST_PERWAKILAN_BAG_PER_PRODUK.MST_PRODUK_MPRO_KODE');
		$this->db->join ('MST_PEGAWAI', 'MST_PEGAWAI.MPG_KODE = MST_PERWAKILAN_BAG_PER_PRODUK.MST_PEGAWAI_MPG_KODE');
		$this->db->join ('REF_FORMASI_TINDAKAN', 'REF_FORMASI_TINDAKAN.RFTIND_KODE = MST_PERWAKILAN_BAG_PER_PRODUK.REF_FORMASI_TIND_RFTIND_KODE');
		$this->db->join ('MST_BANK', 'MST_BANK.MBA_KODE = MST_PERWAKILAN_BAG_PER_PRODUK.MST_BANK_MBA_KODE');
		$this->db->order_by('RFTIND_KODE','asc');
		$qry = $this->db->get('MST_PERWAKILAN_BAG_PER_PRODUK');
        return $qry;
    }
	
	function get_mst_perwakilan_bag_per_produk_by_id($id){
		$this->db->select("MPWBPP_KODE, to_char(MPWBPP_TGL_AWAL, 'DD-MM-YYYY') AS MPWBPP_TGL_AWAL, to_char(MPWBPP_TGL_AKHIR, 'DD-MM-YYYY') AS MPWBPP_TGL_AKHIR, REF_FORMASI_TIND_RFTIND_KODE, MST_PRODUK_MPRO_KODE, MST_PEGAWAI_MPG_KODE, MST_BANK_MBA_KODE, MPWBPP_NOREK, MPWBPP_ISAKTIF ", FALSE);
        $qry = $this->db->get_where('MST_PERWAKILAN_BAG_PER_PRODUK', array('MPWBPP_KODE' => $id));
        return $qry;
	}
	
	function get_mst_perwakilan_bag_per_produk_by_name($name){
		$this->db->select('MPWBPP_KODE, MPWBPP_TGL_AWAL, MPWBPP_TGL_AKHIR, REF_FORMASI_TIND_RFTIND_KODE, RFTIND_NAMA, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MST_PEGAWAI_MPG_KODE, MPG_NAMA, MST_BANK_MBA_KODE, MBA_NAMA, MPWBPP_NOREK, MPWBPP_ISAKTIF, MPWBPP_USERUPDATE');
		$this->db->join ('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = MST_PERWAKILAN_BAG_PER_PRODUK.MST_PRODUK_MPRO_KODE');
		$this->db->join ('MST_PEGAWAI', 'MST_PEGAWAI.MPG_KODE = MST_PERWAKILAN_BAG_PER_PRODUK.MST_PEGAWAI_MPG_KODE');
		$this->db->join ('REF_FORMASI_TINDAKAN', 'REF_FORMASI_TINDAKAN.RFTIND_KODE = MST_PERWAKILAN_BAG_PER_PRODUK.REF_FORMASI_TIND_RFTIND_KODE');
		$this->db->join ('MST_BANK', 'MST_BANK.MBA_KODE = MST_PERWAKILAN_BAG_PER_PRODUK.MST_BANK_MBA_KODE');
		$this->db->like ('lower(RFTIND_NAMA)', strtolower($name));
		$this->db->order_by('RFTIND_KODE','asc');
		$qry = $this->db->get('MST_PERWAKILAN_BAG_PER_PRODUK');
        return $qry;
	}
    
	function get_kode_formasi_tindakan() {
		$this->db->select('RFTIND_KODE, RFTIND_NAMA');
		$qry = $this->db->get_where('REF_FORMASI_TINDAKAN','RFTIND_BAGIAN = 1');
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
	    
	function get_kode_bank() {
		$this->db->select('MBA_KODE, MBA_NAMA');
		$qry = $this->db->get('MST_BANK');
        return $qry;
	}
	    
	function insert($data) {
		$qry = $this->db->insert('MST_PERWAKILAN_BAG_PER_PRODUK', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MPWBPP_KODE', $id);
		$qry = $this->db->update('MST_PERWAKILAN_BAG_PER_PRODUK', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_PERWAKILAN_BAG_PER_PRODUK', array('MPWBPP_KODE' => $id)); 
		return "1";
    }
}