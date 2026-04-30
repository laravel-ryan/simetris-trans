<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_perwakilan_bag_per_unit_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_mst_perwakilan_bag_per_unit() {
		$this->db->select('MPWBPU_KODE, MPWBPU_TGL_AWAL, MPWBPU_TGL_AKHIR, RFTIND_KODE, RFTIND_NAMA, MINS_KODE, MINS_NAMA, MPG_KODE, MPG_NAMA, MBA_KODE, MBA_NAMA, MPWBPU_NOREK, MPWBPU_ISAKTIF');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MST_PERWAKILAN_BAG_PER_UNIT.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('MST_PEGAWAI', 'MST_PEGAWAI.MPG_KODE = MST_PERWAKILAN_BAG_PER_UNIT.MST_PEGAWAI_MPG_KODE');
		$this->db->join ('REF_FORMASI_TINDAKAN', 'REF_FORMASI_TINDAKAN.RFTIND_KODE = MST_PERWAKILAN_BAG_PER_UNIT.REF_FORMASI_TIND_RFTIND_KODE');
		$this->db->join ('MST_BANK', 'MST_BANK.MBA_KODE = MST_PERWAKILAN_BAG_PER_UNIT.MST_BANK_MBA_KODE');
		$this->db->order_by('RFTIND_KODE','asc');
		$qry = $this->db->get('MST_PERWAKILAN_BAG_PER_UNIT');
        return $qry;
    }
	
	function get_mst_perwakilan_bag_per_unit_by_id($id){
		$this->db->select("MPWBPU_KODE, to_char(MPWBPU_TGL_AWAL, 'DD-MM-YYYY') AS MPWBPU_TGL_AWAL, to_char(MPWBPU_TGL_AKHIR, 'DD-MM-YYYY') AS MPWBPU_TGL_AKHIR, REF_FORMASI_TIND_RFTIND_KODE, MST_UNIT_INSTALASI_MINS_KODE, MST_PEGAWAI_MPG_KODE, MST_BANK_MBA_KODE, MPWBPU_NOREK, MPWBPU_ISAKTIF ", FALSE);
        $qry = $this->db->get_where('MST_PERWAKILAN_BAG_PER_UNIT', array('MPWBPU_KODE' => $id));
        return $qry;
	}
	
	function get_mst_perwakilan_bag_per_unit_by_name($name){
		$this->db->select('MPWBPU_KODE, MPWBPU_TGL_AWAL, MPWBPU_TGL_AKHIR, RFTIND_KODE, RFTIND_NAMA, MINS_KODE, MINS_NAMA, MPG_KODE, MPG_NAMA, MBA_KODE, MBA_NAMA, MPWBPU_NOREK, MPWBPU_ISAKTIF');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MST_PERWAKILAN_BAG_PER_UNIT.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('MST_PEGAWAI', 'MST_PEGAWAI.MPG_KODE = MST_PERWAKILAN_BAG_PER_UNIT.MST_PEGAWAI_MPG_KODE');
		$this->db->join ('REF_FORMASI_TINDAKAN', 'REF_FORMASI_TINDAKAN.RFTIND_KODE = MST_PERWAKILAN_BAG_PER_UNIT.REF_FORMASI_TIND_RFTIND_KODE');
		$this->db->join ('MST_BANK', 'MST_BANK.MBA_KODE = MST_PERWAKILAN_BAG_PER_UNIT.MST_BANK_MBA_KODE');
		$this->db->like ('lower(RFTIND_NAMA)', strtolower($name));
		$this->db->order_by('RFTIND_KODE','asc');
		$qry = $this->db->get('MST_PERWAKILAN_BAG_PER_UNIT');
        return $qry;
	}
    
	function get_kode_formasi_tindakan() {
		$this->db->select('RFTIND_KODE, RFTIND_NAMA');
		$qry = $this->db->get_where('REF_FORMASI_TINDAKAN','RFTIND_BAGIAN = 1');
        return $qry;
	}
	    
	function get_kode_unit() {
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->order_by('MINS_KODE','asc');
		$qry = $this->db->get('MST_UNIT_INSTALASI');
        return $qry;
	}
	    
	function get_kode_pegawai() {
		$this->db->select('MPG_KODE, MPG_NAMA');
		$qry = $this->db->get('MST_PEGAWAI');
        return $qry;
	}
	    
	function get_kode_bank() {
		$this->db->select('MBA_KODE, MBA_NAMA');
		$qry = $this->db->get('MST_BANK');
        return $qry;
	}
	    
	function insert($data) {
		$qry = $this->db->insert('MST_PERWAKILAN_BAG_PER_UNIT', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MPWBPU_KODE', $id);
		$qry = $this->db->update('MST_PERWAKILAN_BAG_PER_UNIT', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_PERWAKILAN_BAG_PER_UNIT', array('MPWBPU_KODE' => $id)); 
		return "1";
    }
}