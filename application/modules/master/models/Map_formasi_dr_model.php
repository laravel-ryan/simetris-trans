<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_formasi_dr_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
    function get_map_formasi_dr() {
		$this->db->select("MFDR_ID, RFTIND_NAMA, REF_FORMASI_TIND_RFTIND_KODE, MPG_NAMA, MST_PEGAWAI_MPG_KODE, MFDR_ISAKTIF, MFDR_USERUPDATE");
		$this->db->from("MAP_FORMASI_DKT");
		$this->db->join("MST_PEGAWAI", "MST_PEGAWAI.MPG_KODE = MAP_FORMASI_DKT.MST_PEGAWAI_MPG_KODE");
		$this->db->join("REF_FORMASI_TINDAKAN", "REF_FORMASI_TINDAKAN.RFTIND_KODE = MAP_FORMASI_DKT.REF_FORMASI_TIND_RFTIND_KODE");
		$this->db->order_by("REF_FORMASI_TIND_RFTIND_KODE,MPG_NAMA","asc");
		$qry = $this->db->get();
        return $qry;
    }
    
    function get_map_formasi_dr_by_id($id) {
		$this->db->select("MFDR_ID, RFTIND_NAMA, REF_FORMASI_TIND_RFTIND_KODE, MPG_NAMA, MST_PEGAWAI_MPG_KODE, MFDR_ISAKTIF, MFDR_USERUPDATE");
		$this->db->from("MAP_FORMASI_DKT");
		$this->db->join("MST_PEGAWAI", "MST_PEGAWAI.MPG_KODE = MAP_FORMASI_DKT.MST_PEGAWAI_MPG_KODE");
		$this->db->join("REF_FORMASI_TINDAKAN", "REF_FORMASI_TINDAKAN.RFTIND_KODE = MAP_FORMASI_DKT.REF_FORMASI_TIND_RFTIND_KODE");
		$this->db->where('MAP_FORMASI_DKT.MFDR_ID', $id); 
		$qry = $this->db->get();
        return $qry;
    }

    function get_map_formasi_dr_by_name($name) {
		$this->db->select("MFDR_ID, RFTIND_NAMA, REF_FORMASI_TIND_RFTIND_KODE, MPG_NAMA, MST_PEGAWAI_MPG_KODE, MFDR_ISAKTIF, MFDR_USERUPDATE");
		$this->db->from("MAP_FORMASI_DKT");
		$this->db->join("MST_PEGAWAI", "MST_PEGAWAI.MPG_KODE = MAP_FORMASI_DKT.MST_PEGAWAI_MPG_KODE");
		$this->db->join("REF_FORMASI_TINDAKAN", "REF_FORMASI_TINDAKAN.RFTIND_KODE = MAP_FORMASI_DKT.REF_FORMASI_TIND_RFTIND_KODE");
		$this->db->like('lower(MPG_NAMA)', strtolower($name)); 
		$qry = $this->db->get();
        return $qry;
    }
    
    function insert($data) {
		try {
			$qry = $this->db->insert('MAP_FORMASI_DKT', $data);
			if (!$qry) {
			  throw new Exception('error in query');
			  return false;
			}        
		return $qry;
		} catch (Exception $e) {
			return;
		}
    }
    
    function update($data, $id) {
		try {
			$this->db->where('MFDR_ID', $id);
			$qry = $this->db->update('MAP_FORMASI_DKT', $data); 
			if (!$qry) {
			  throw new Exception('error in query');
			  return false;
			}        
		return $qry;
		} catch (Exception $e) {
			return;
		}
    }
    
    function delete($id) {
        $this->db->delete('MAP_FORMASI_DKT', array('MFDR_ID' => $id)); 
		return "1";
    }
	
	public function getPosisi(){
		$this->db->select('RFTIND_KODE, RFTIND_NAMA');
		$this->db->from('REF_FORMASI_TINDAKAN');
		$this->db->where('RFTIND_IS_PLY', '1'); 
		$qry = $this->db->get();
        return $qry;
	}
	
	public function getDokter(){
		$this->db->select('MPG_KODE, MPG_NAMA');
		$this->db->from('MST_PEGAWAI');
		$this->db->where('MPG_TIPE_PEGAWAI', '1'); 
		$qry = $this->db->get();
        return $qry;
	}
}
