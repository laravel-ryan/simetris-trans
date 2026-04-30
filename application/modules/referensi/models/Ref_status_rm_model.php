<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_status_rm_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_status_rm() {
		$this->db->select('RSR_KODE, RSR_NAMA, RSR_RKATS_KODE, RSR_ISAKTIF, RKATS_NAMA');
		$this->db->join ('REF_KATEGORI_STATUS', 'REF_KATEGORI_STATUS.RKATS_KODE=REF_STATUS_RM.RSR_RKATS_KODE');
		$qry = $this->db->get('REF_STATUS_RM');
        return $qry;
    }
	
	function get_status_rm_by_id($id){
		$this->db->select('RSR_KODE, RSR_NAMA, RSR_RKATS_KODE, RSR_ISAKTIF, RKATS_NAMA');
		$this->db->join ('REF_KATEGORI_STATUS', 'REF_KATEGORI_STATUS.RKATS_KODE=REF_STATUS_RM.RSR_RKATS_KODE');
        $qry = $this->db->get_where('REF_STATUS_RM', array('RSR_KODE' => $id));
        return $qry;
	}
	
	function get_status_rm_by_name($name){
		$this->db->select('RSR_KODE, RSR_NAMA, RSR_RKATS_KODE, RSR_ISAKTIF, RKATS_NAMA');
		$this->db->join ('REF_KATEGORI_STATUS', 'REF_KATEGORI_STATUS.RKATS_KODE=REF_STATUS_RM.RSR_RKATS_KODE');
		$this->db->like('RSR_NAMA', $name);
		$qry = $this->db->get('REF_STATUS_RM');
        return $qry;
	}
    
	function get_kode_kategori_status() {
		$this->db->select('RKATS_KODE, RKATS_NAMA');
		$this->db->join ('REF_STATUS_RM', 'REF_STATUS_RM.RSR_RKATS_KODE=REF_KATEGORI_STATUS.RKATS_KODE');
		$qry = $this->db->get('REF_KATEGORI_STATUS');
        return $qry;
	}
		
    function insert($data) {
		$qry = $this->db->insert('REF_STATUS_RM', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RSR_KODE', $id);
		$qry = $this->db->update('REF_STATUS_RM', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_STATUS_RM', array('RSR_KODE' => $id)); 
		return "1";
    }
}