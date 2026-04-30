<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_golongan_obat_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_golongan_obat() {
		$this->db->select('RGOBT_KODE, RGOBT_NAMA, RGOBT_ISAKTIF');
		$this->db->order_by('RGOBT_KODE','asc');
		$qry = $this->db->get('REF_GOLONGAN_OBAT');
        return $qry;
    }
	
	function get_golongan_obat_by_id($id){
		$this->db->select('RGOBT_KODE, RGOBT_NAMA, RGOBT_ISAKTIF');
        $qry = $this->db->get_where('REF_GOLONGAN_OBAT', array('RGOBT_KODE' => $id));
        return $qry;
	}
	
	function get_golongan_obat_by_name($name){
		$this->db->select('RGOBT_KODE, RGOBT_NAMA, RGOBT_ISAKTIF');
		$this->db->like('lower(RGOBT_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_GOLONGAN_OBAT');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_GOLONGAN_OBAT', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RGOBT_KODE', $id);
		$qry = $this->db->update('REF_GOLONGAN_OBAT', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_GOLONGAN_OBAT', array('RGOBT_KODE' => $id)); 
		return "1";
    }
}