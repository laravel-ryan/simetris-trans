<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_perwakilan_dr_per_rrawat_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_mst_perwakilan_dr_per_rrawat() {
		$this->db->select('MPWDPR_KODE, MPWDPR_TGL_AWAL, MPWDPR_TGL_AKHIR, MST_RUANG_MSR_KODE, MSR_NAMA, MST_PERWAKILAN_DR_PER_RRAWAT.MST_PEGAWAI_MPG_KODE, B.MPG_NAMA DOKTER, MPWDPR_STATUS_WAKIL, MST_BANK_MBA_KODE, MBA_NAMA, MPWDPR_NOREK, MST_PEGAWAI_MPG_KD, A.MPG_NAMA WAKIL, MPWDPR_ISAKTIF, MPWDPR_USERUPDATE');
		$this->db->join ('MST_RUANG', 'MST_RUANG.MSR_KODE = MST_PERWAKILAN_DR_PER_RRAWAT.MST_RUANG_MSR_KODE');
		$this->db->join ('MST_PEGAWAI A', 'A.MPG_KODE = MST_PERWAKILAN_DR_PER_RRAWAT.MST_PEGAWAI_MPG_KD','left');
		$this->db->join ('MST_PEGAWAI B', 'B.MPG_KODE = MST_PERWAKILAN_DR_PER_RRAWAT.MST_PEGAWAI_MPG_KODE','left');
		$this->db->join ('MST_BANK', 'MST_BANK.MBA_KODE = MST_PERWAKILAN_DR_PER_RRAWAT.MST_BANK_MBA_KODE','left');
		$this->db->order_by('MSR_KODE, MPWDPR_STATUS_WAKIL','asc');
		$qry = $this->db->get('MST_PERWAKILAN_DR_PER_RRAWAT');
        return $qry;
    }
	
	function get_mst_perwakilan_dr_per_rrawat_by_id($id){
		$this->db->select("MPWDPR_KODE, to_char(MPWDPR_TGL_AWAL, 'DD-MM-YYYY') AS MPWDPR_TGL_AWAL, to_char(MPWDPR_TGL_AKHIR, 'DD-MM-YYYY') AS MPWDPR_TGL_AKHIR, MST_RUANG_MSR_KODE, MST_PEGAWAI_MPG_KODE, MPWDPR_STATUS_WAKIL, MST_BANK_MBA_KODE, MPWDPR_NOREK, MST_PEGAWAI_MPG_KD, MPWDPR_ISAKTIF ", FALSE);
        $qry = $this->db->get_where('MST_PERWAKILAN_DR_PER_RRAWAT', array('MPWDPR_KODE' => $id));
        return $qry;
	}
	
	function get_mst_perwakilan_dr_per_rrawat_by_name($name){
		$this->db->select('MPWDPR_KODE, MPWDPR_TGL_AWAL, MPWDPR_TGL_AKHIR, MST_RUANG_MSR_KODE, MSR_NAMA, MST_PERWAKILAN_DR_PER_RRAWAT.MST_PEGAWAI_MPG_KODE, B.MPG_NAMA DOKTER, MPWDPR_STATUS_WAKIL, MST_BANK_MBA_KODE, MBA_NAMA, MPWDPR_NOREK, MST_PEGAWAI_MPG_KD, A.MPG_NAMA WAKIL, MPWDPR_ISAKTIF, MPWDPR_USERUPDATE');
		$this->db->join ('MST_RUANG', 'MST_RUANG.MSR_KODE = MST_PERWAKILAN_DR_PER_RRAWAT.MST_RUANG_MSR_KODE');
		$this->db->join ('MST_PEGAWAI A', 'A.MPG_KODE = MST_PERWAKILAN_DR_PER_RRAWAT.MST_PEGAWAI_MPG_KD','left');
		$this->db->join ('MST_PEGAWAI B', 'B.MPG_KODE = MST_PERWAKILAN_DR_PER_RRAWAT.MST_PEGAWAI_MPG_KODE','left');
		$this->db->join ('MST_BANK', 'MST_BANK.MBA_KODE = MST_PERWAKILAN_DR_PER_RRAWAT.MST_BANK_MBA_KODE','left');
		$this->db->like ('lower(B.MPG_NAMA)', strtolower($name));
		$this->db->order_by('MPWDPR_KODE','asc');
		$qry = $this->db->get('MST_PERWAKILAN_DR_PER_RRAWAT');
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
	    
	function get_kode_pegawai_wakil() {
		$this->db->select('MPG_KODE, MPG_NAMA');
		$this->db->join ('MST_PEGAWAI', 'MST_PEGAWAI.MPG_KODE = MST_PERWAKILAN_DR_PER_RRAWAT.MST_PEGAWAI_MPG_KODE');
		$qry = $this->db->get_where('MST_PERWAKILAN_DR_PER_RRAWAT','MPWDPR_STATUS_WAKIL = 0');
        return $qry;
	}
	    
	function get_kode_bank() {
		$this->db->select('MBA_KODE, MBA_NAMA');
		$qry = $this->db->get('MST_BANK');
        return $qry;
	}
	    
	function insert($data) {
		$qry = $this->db->insert('MST_PERWAKILAN_DR_PER_RRAWAT', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MPWDPR_KODE', $id);
		$qry = $this->db->update('MST_PERWAKILAN_DR_PER_RRAWAT', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_PERWAKILAN_DR_PER_RRAWAT', array('MPWDPR_KODE' => $id)); 
		return "1";
    }
}