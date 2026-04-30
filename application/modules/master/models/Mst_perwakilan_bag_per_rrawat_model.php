<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_perwakilan_bag_per_rrawat_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_mst_perwakilan_bag_per_rrawat() {
		$this->db->select('MPWBPR_KODE, MPWBPR_TGL_AWAL, MPWBPR_TGL_AKHIR, REF_FORMASI_TIN_RFTIND_KODE, RFTIND_NAMA, MST_RUANG_MSR_KODE, MSR_NAMA, MST_PERWAKILAN_BAG_PER_RRAWAT.MST_PEGAWAI_MPG_KODE, MPG_NAMA, MST_BANK_MBA_KODE, MBA_NAMA, MPWBPR_NOREK, MPWBPR_ISAKTIF, MPWBPR_USERUPDATE');
		$this->db->join ('MST_RUANG', 'MST_RUANG.MSR_KODE = MST_PERWAKILAN_BAG_PER_RRAWAT.MST_RUANG_MSR_KODE');
		$this->db->join ('MST_PEGAWAI', 'MST_PEGAWAI.MPG_KODE = MST_PERWAKILAN_BAG_PER_RRAWAT.MST_PEGAWAI_MPG_KODE');
		$this->db->join ('REF_FORMASI_TINDAKAN', 'REF_FORMASI_TINDAKAN.RFTIND_KODE = MST_PERWAKILAN_BAG_PER_RRAWAT.REF_FORMASI_TIN_RFTIND_KODE');
		$this->db->join ('MST_BANK', 'MST_BANK.MBA_KODE = MST_PERWAKILAN_BAG_PER_RRAWAT.MST_BANK_MBA_KODE');
		$this->db->order_by('RFTIND_KODE','asc');
		$qry = $this->db->get('MST_PERWAKILAN_BAG_PER_RRAWAT');
        return $qry;
    }
	
	function get_mst_perwakilan_bag_per_rrawat_by_id($id){
		$this->db->select("MPWBPR_KODE, to_char(MPWBPR_TGL_AWAL, 'DD-MM-YYYY') AS MPWBPR_TGL_AWAL, to_char(MPWBPR_TGL_AKHIR, 'DD-MM-YYYY') AS MPWBPR_TGL_AKHIR, REF_FORMASI_TIN_RFTIND_KODE, MST_RUANG_MSR_KODE, MST_PEGAWAI_MPG_KODE, MST_BANK_MBA_KODE, MPWBPR_NOREK, MPWBPR_ISAKTIF ", FALSE);
        $qry = $this->db->get_where('MST_PERWAKILAN_BAG_PER_RRAWAT', array('MPWBPR_KODE' => $id));
        return $qry;
	}
	
	function get_mst_perwakilan_bag_per_rrawat_by_name($name){
		$this->db->select('MPWBPR_KODE, MPWBPR_TGL_AWAL, MPWBPR_TGL_AKHIR, REF_FORMASI_TIN_RFTIND_KODE, RFTIND_NAMA, MST_RUANG_MSR_KODE, MSR_NAMA, MST_PERWAKILAN_BAG_PER_RRAWAT.MST_PEGAWAI_MPG_KODE, MPG_NAMA, MST_BANK_MBA_KODE, MBA_NAMA, MPWBPR_NOREK, MPWBPR_ISAKTIF, MPWBPR_USERUPDATE');
		$this->db->join ('MST_RUANG', 'MST_RUANG.MSR_KODE = MST_PERWAKILAN_BAG_PER_RRAWAT.MST_RUANG_MSR_KODE');
		$this->db->join ('MST_PEGAWAI', 'MST_PEGAWAI.MPG_KODE = MST_PERWAKILAN_BAG_PER_RRAWAT.MST_PEGAWAI_MPG_KODE');
		$this->db->join ('REF_FORMASI_TINDAKAN', 'REF_FORMASI_TINDAKAN.RFTIND_KODE = MST_PERWAKILAN_BAG_PER_RRAWAT.REF_FORMASI_TIN_RFTIND_KODE');
		$this->db->join ('MST_BANK', 'MST_BANK.MBA_KODE = MST_PERWAKILAN_BAG_PER_RRAWAT.MST_BANK_MBA_KODE');
		$this->db->like ('lower(RFTIND_NAMA)', strtolower($name));
		$this->db->order_by('RFTIND_KODE','asc');
		$qry = $this->db->get('MST_PERWAKILAN_BAG_PER_RRAWAT');
        return $qry;
	}
    
	function get_kode_formasi_tindakan() {
		$this->db->select('RFTIND_KODE, RFTIND_NAMA');
		$qry = $this->db->get_where('REF_FORMASI_TINDAKAN','RFTIND_BAGIAN = 1');
        return $qry;
	}
	    
	function get_kode_rrawat() {
		$query = $this->db->query("SELECT MSR_KODE, (MSR_KODE||' | '||MSR_NAMA) AS MSR_NAMA FROM MST_RUANG ORDER BY MSR_KODE ASC");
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
		$qry = $this->db->insert('MST_PERWAKILAN_BAG_PER_RRAWAT', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MPWBPR_KODE', $id);
		$qry = $this->db->update('MST_PERWAKILAN_BAG_PER_RRAWAT', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_PERWAKILAN_BAG_PER_RRAWAT', array('MPWBPR_KODE' => $id)); 
		return "1";
    }
}