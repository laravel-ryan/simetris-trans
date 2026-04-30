<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_bed_rawat_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
	function get_bedrawat() {
		$this->db->select('MBRWT_KODE, MBRWT_NO, MBRWT_ISAKTIF, MST_KAMAR_RAWAT_MKRWT_KODE, MKRWT_NAMA, MST_BED_RWT.REF_STATUS_INAKTIF_RSIN_KODE, RSIN_NAMA,MSR_NAMA,RKLS_NAMA');
		$this->db->from('MST_BED_RWT');
		$this->db->join('MST_KAMAR_RAWAT', 'MST_BED_RWT.MST_KAMAR_RAWAT_MKRWT_KODE = MST_KAMAR_RAWAT.MKRWT_KODE', 'left');
		$this->db->join('REF_KELAS', 'REF_KELAS.RKLS_KODE = MST_KAMAR_RAWAT.REF_KELAS_RLKS_KODE', 'left');
		$this->db->join('REF_STATUS_INAKTIF', 'MST_BED_RWT.REF_STATUS_INAKTIF_RSIN_KODE = REF_STATUS_INAKTIF.RSIN_KODE', 'left');
		$this->db->join('MST_RUANG', 'MST_RUANG.MSR_KODE = MST_KAMAR_RAWAT.MST_RUANG_MSR_KODE', 'left');
		$qry = $this->db->get();
        return $qry;
    }
	
	function get_bedrawat_by_id($id) {
		$this->db->select('MBRWT_KODE, MBRWT_NO, MBRWT_ISAKTIF, MST_KAMAR_RAWAT_MKRWT_KODE, MKRWT_NAMA, MST_BED_RWT.REF_STATUS_INAKTIF_RSIN_KODE, RSIN_NAMA,REF_KELAS_RLKS_KODE');
		$this->db->from('MST_BED_RWT');
		$this->db->join('MST_KAMAR_RAWAT', 'MST_BED_RWT.MST_KAMAR_RAWAT_MKRWT_KODE = MST_KAMAR_RAWAT.MKRWT_KODE', 'left');
		$this->db->join('REF_STATUS_INAKTIF', 'MST_BED_RWT.REF_STATUS_INAKTIF_RSIN_KODE = REF_STATUS_INAKTIF.RSIN_KODE', 'left');
		$this->db->where('MST_BED_RWT.MBRWT_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
    }

	function get_bedrawat_by_name($name) {
		$this->db->select('MBRWT_KODE, MBRWT_NO, MBRWT_ISAKTIF, MST_KAMAR_RAWAT_MKRWT_KODE, MKRWT_NAMA, MST_BED_RWT.REF_STATUS_INAKTIF_RSIN_KODE, RSIN_NAMA');
		$this->db->from('MST_BED_RWT');
		$this->db->join('MST_KAMAR_RAWAT', 'MST_BED_RWT.MST_KAMAR_RAWAT_MKRWT_KODE = MST_KAMAR_RAWAT.MKRWT_KODE', 'left');
		$this->db->join('REF_STATUS_INAKTIF', 'MST_BED_RWT.REF_STATUS_INAKTIF_RSIN_KODE = REF_STATUS_INAKTIF.RSIN_KODE', 'left');
		$this->db->like('lower(MST_BED_RWT.MBRWT_NO)', strtolower($name)); 
		$qry = $this->db->get();
        return $qry;
    }

	public function getAllKamarRawat(){
		$this->db->select('MKRWT_KODE, MKRWT_NAMA');
		$this->db->from('MST_KAMAR_RAWAT');
		$this->db->where('MKRWT_ISAKTIF', '1');
		$this->db->order_by("MKRWT_NAMA", "asc"); 
		$qry = $this->db->get();
        return $qry;
	}

	public function getAllKamarRawatRuang(){
		$this->db->select('MKRWT_KODE, MSR_NAMA || \' - \' || RKLS_NAMA || \' - \' || MKRWT_NAMA AS NAMA');
		$this->db->from('MST_KAMAR_RAWAT');
		$this->db->join('MST_RUANG', 'MST_RUANG.MSR_KODE = MST_KAMAR_RAWAT.MST_RUANG_MSR_KODE', 'left');
		$this->db->join('REF_KELAS', 'REF_KELAS.RKLS_KODE = MST_KAMAR_RAWAT.REF_KELAS_RLKS_KODE', 'left');
		$this->db->where('MKRWT_ISAKTIF', '1');
		$this->db->order_by("NAMA", "asc"); 
		$qry = $this->db->get();
		return $qry;
	}
	
	public function getAllStatusInAktif(){
		$this->db->select('RSIN_KODE, RSIN_NAMA');
		$this->db->from('REF_STATUS_INAKTIF');
		$this->db->order_by("RSIN_NAMA", "asc"); 
		$qry = $this->db->get();
		return $qry;
	}

	public function getAllKelas(){
		$this->db->select('RKLS_KODE, RKLS_NAMA');
		$this->db->from('REF_KELAS');
		$this->db->order_by("RKLS_NAMA", "asc"); 
		$qry = $this->db->get();
		return $qry;
	}
	
    function insert($data) {
		$this->db->set('MBRWT_LASTUPDATE', 'SYSDATE', FALSE);
		$qry = $this->db->insert('MST_BED_RWT', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->set('MBRWT_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->where('MBRWT_KODE', $id);
		$qry = $this->db->update('MST_BED_RWT', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_BED_RWT', array('MBRWT_KODE' => $id)); 
		return "1";
    }
	
}
