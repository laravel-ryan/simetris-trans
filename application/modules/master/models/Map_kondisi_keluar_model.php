<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_kondisi_keluar_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
    function get_map_kondisi_keluar() {
		$this->db->select("MKK_ID, MKK_RCK_KODE, RCK_NAMA, MKK_RKK_KODE, RKK_NAMA, MKK_ISAKTIF, MKK_USERUPDATE, MKK_LASTUPDATE");
		$this->db->from("MAP_KONDISI_KELUAR");
		$this->db->join("REF_CARA_KELUAR", "REF_CARA_KELUAR.RCK_KODE = MAP_KONDISI_KELUAR.MKK_RCK_KODE");
		$this->db->join("REF_KEADAAN_KELUAR", "REF_KEADAAN_KELUAR.RKK_KODE = MAP_KONDISI_KELUAR.MKK_RKK_KODE");
		$this->db->order_by("MKK_ID","asc");
		$qry = $this->db->get();
        return $qry;
    }
    
    function get_map_kondisi_keluar_by_id($id) {
		$this->db->select("MKK_ID, MKK_RCK_KODE, RCK_NAMA, MKK_RKK_KODE, RKK_NAMA, MKK_ISAKTIF, MKK_USERUPDATE, MKK_LASTUPDATE");
		$this->db->from("MAP_KONDISI_KELUAR");
		$this->db->join("REF_CARA_KELUAR", "REF_CARA_KELUAR.RCK_KODE = MAP_KONDISI_KELUAR.MKK_RCK_KODE");
		$this->db->join("REF_KEADAAN_KELUAR", "REF_KEADAAN_KELUAR.RKK_KODE = MAP_KONDISI_KELUAR.MKK_RKK_KODE");
		$this->db->where('MKK_ID', $id); 
		$qry = $this->db->get();
        return $qry;
    }

    function get_map_kondisi_keluar_by_name($name) {
		$this->db->select("MKK_ID, MKK_RCK_KODE, RCK_NAMA, MKK_RKK_KODE, RKK_NAMA, MKK_ISAKTIF, MKK_USERUPDATE, MKK_LASTUPDATE");
		$this->db->from("MAP_KONDISI_KELUAR");
		$this->db->join("REF_CARA_KELUAR", "REF_CARA_KELUAR.RCK_KODE = MAP_KONDISI_KELUAR.MKK_RCK_KODE");
		$this->db->join("REF_KEADAAN_KELUAR", "REF_KEADAAN_KELUAR.RKK_KODE = MAP_KONDISI_KELUAR.MKK_RKK_KODE");
		$this->db->like('lower(RCK_NAMA)', strtolower($name)); 
		$qry = $this->db->get();
        return $qry;
    }
    
    function insert($data) {
		try {
			$qry = $this->db->insert('MAP_KONDISI_KELUAR', $data);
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
			$this->db->where('MKK_ID', $id);
			$qry = $this->db->update('MAP_KONDISI_KELUAR', $data); 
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
        $this->db->delete('MAP_KONDISI_KELUAR', array('MKK_ID' => $id)); 
		return "1";
    }
	
	public function getCara(){
		$this->db->select('RCK_KODE, RCK_NAMA');
		$this->db->from('REF_CARA_KELUAR');
		$qry = $this->db->get();
        return $qry;
	}
	
	public function getKeadaan(){
		$this->db->select('RKK_KODE, RKK_NAMA');
		$this->db->from('REF_KEADAAN_KELUAR');
		$qry = $this->db->get();
        return $qry;
	}
}
