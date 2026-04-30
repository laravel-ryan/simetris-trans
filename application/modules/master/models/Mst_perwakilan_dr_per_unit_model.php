<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_perwakilan_dr_per_unit_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_mst_perwakilan_dr_per_unit() {
		$this->db->select('MPWDPU_KODE, MPWDPU_TGL_AWAL, MPWDPU_TGL_AKHIR, MST_UNIT_INSTALASI_MINS_KODE, MINS_NAMA, MST_PEGAWAI_MPG_KODE, A.MPG_NAMA DOKTER, MPWDPU_STATUS_WAKIL, MST_BANK_MBA_KODE, MBA_NAMA, MPWDPU_NOREK, MST_PEGAWAI_MPG_KD, B.MPG_NAMA WAKIL, MPWDPU_ISAKTIF, MPWDPU_USERUPDATE');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MST_PERWAKILAN_DR_PER_UNIT.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('MST_PEGAWAI A', 'A.MPG_KODE = MST_PERWAKILAN_DR_PER_UNIT.MST_PEGAWAI_MPG_KODE','left');
		$this->db->join ('MST_PEGAWAI B', 'B.MPG_KODE = MST_PERWAKILAN_DR_PER_UNIT.MST_PEGAWAI_MPG_KD','left');
		$this->db->join ('MST_BANK', 'MST_BANK.MBA_KODE = MST_PERWAKILAN_DR_PER_UNIT.MST_BANK_MBA_KODE','left');
		$this->db->order_by('MINS_KODE, MPWDPU_STATUS_WAKIL','asc');
		$qry = $this->db->get('MST_PERWAKILAN_DR_PER_UNIT');
        return $qry;
    }
	
	function get_mst_perwakilan_dr_per_unit_by_id($id){
		$this->db->select("MPWDPU_KODE, to_char(MPWDPU_TGL_AWAL, 'DD-MM-YYYY') AS MPWDPU_TGL_AWAL, to_char(MPWDPU_TGL_AKHIR, 'DD-MM-YYYY') AS MPWDPU_TGL_AKHIR, MST_UNIT_INSTALASI_MINS_KODE, MST_PEGAWAI_MPG_KODE, MPWDPU_STATUS_WAKIL, MST_BANK_MBA_KODE, MPWDPU_NOREK, MST_PEGAWAI_MPG_KD, MPWDPU_ISAKTIF ", FALSE);
        $qry = $this->db->get_where('MST_PERWAKILAN_DR_PER_UNIT', array('MPWDPU_KODE' => $id));
        return $qry;
	}
	
	function get_mst_perwakilan_dr_per_unit_by_name($name){
		$this->db->select('MPWDPU_KODE, MPWDPU_TGL_AWAL, MPWDPU_TGL_AKHIR, MST_UNIT_INSTALASI_MINS_KODE, MINS_NAMA, MST_PEGAWAI_MPG_KODE, A.MPG_NAMA DOKTER, MPWDPU_STATUS_WAKIL, MST_BANK_MBA_KODE, MBA_NAMA, MPWDPU_NOREK, MST_PEGAWAI_MPG_KD, B.MPG_NAMA WAKIL, MPWDPU_ISAKTIF, MPWDPU_USERUPDATE');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MST_PERWAKILAN_DR_PER_UNIT.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('MST_PEGAWAI A', 'A.MPG_KODE = MST_PERWAKILAN_DR_PER_UNIT.MST_PEGAWAI_MPG_KODE','left');
		$this->db->join ('MST_PEGAWAI B', 'B.MPG_KODE = MST_PERWAKILAN_DR_PER_UNIT.MST_PEGAWAI_MPG_KD','left');
		$this->db->join ('MST_BANK', 'MST_BANK.MBA_KODE = MST_PERWAKILAN_DR_PER_UNIT.MST_BANK_MBA_KODE','left');
		$this->db->like ('lower(A.MPG_NAMA)', strtolower($name));
		$this->db->order_by('MPWDPU_KODE','asc');
		$qry = $this->db->get('MST_PERWAKILAN_DR_PER_UNIT');
        return $qry;
	}
    
	// function get_kode_unit() {
		// $this->db->select('MINS_KODE, MINS_NAMA');
		// $this->db->order_by('MINS_KODE','asc');
		// $qry = $this->db->get('MST_UNIT_INSTALASI');
        // return $qry;
	// }
	
	function get_kode_unit() {
		$query = $this->db->query("SELECT MINS_KODE, (MINS_KODE||' | '||MINS_NAMA) AS MINS_NAMA FROM MST_UNIT_INSTALASI ORDER BY MINS_KODE ASC");
        return $query;
	}
    
	// function get_kode_pegawai() {
		// $this->db->select('MPG_KODE, MPG_NAMA');
		// $qry = $this->db->get('MST_PEGAWAI');
        // return $qry;
	// }
	    
	function get_kode_pegawai() {
		$query = $this->db->query("SELECT MPG_KODE, (MPG_NAMA||' '||MPG_GELAR_DEPAN||' '||MPG_GELAR_BELAKANG) AS MPG_NAMA FROM MST_PEGAWAI ORDER BY MPG_KODE ASC");
        return $query;
	}
	    
	function get_kode_pegawai_wakil() {
		$this->db->select('MPG_KODE, MPG_NAMA');
		$this->db->join ('MST_PEGAWAI', 'MST_PEGAWAI.MPG_KODE = MST_PERWAKILAN_DR_PER_UNIT.MST_PEGAWAI_MPG_KODE');
		$qry = $this->db->get_where('MST_PERWAKILAN_DR_PER_UNIT','MPWDPU_STATUS_WAKIL = 0');
        return $qry;
	}
	    
	function get_kode_bank() {
		$this->db->select('MBA_KODE, MBA_NAMA');
		$qry = $this->db->get('MST_BANK');
        return $qry;
	}
	    
	function insert($data) {
		$qry = $this->db->insert('MST_PERWAKILAN_DR_PER_UNIT', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MPWDPU_KODE', $id);
		$qry = $this->db->update('MST_PERWAKILAN_DR_PER_UNIT', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_PERWAKILAN_DR_PER_UNIT', array('MPWDPU_KODE' => $id)); 
		return "1";
    }
}