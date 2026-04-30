<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_printer_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_printer() {
		$this->db->select('RPRINT_KODE, RPRINT_NAMA, RPRINT_IPADDR, RPRINT_PORT, RPRINT_NOINVENT, RPRINT_JNS, RPRINT_DESC, RPRINT_ISAKTIF');
		$this->db->order_by('RPRINT_KODE','asc');
		$qry = $this->db->get('REF_PRINTER');
        return $qry;
    }
	
	function get_printer_by_id($id){
		$this->db->select('RPRINT_KODE, RPRINT_NAMA, RPRINT_IPADDR, RPRINT_PORT, RPRINT_NOINVENT, RPRINT_JNS, RPRINT_DESC, RPRINT_ISAKTIF, RPRINT_PERUNTUKAN');
        $qry = $this->db->get_where('REF_PRINTER', array('RPRINT_KODE' => $id));
        return $qry;
	}
	
	function get_printer_by_name($name){
		$this->db->select('RPRINT_KODE, RPRINT_NAMA, RPRINT_IPADDR, RPRINT_PORT, RPRINT_NOINVENT, RPRINT_JNS, RPRINT_DESC, RPRINT_ISAKTIF');
		$this->db->like('lower(RPRINT_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_PRINTER');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_PRINTER', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RPRINT_KODE', $id);
		$qry = $this->db->update('REF_PRINTER', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_PRINTER', array('RPRINT_KODE' => $id)); 
		return "1";
    }
}