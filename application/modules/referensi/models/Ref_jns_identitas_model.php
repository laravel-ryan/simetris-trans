<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jns_identitas_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
    function get_identitas() {
		$this->db->select('RJID_KODE, RJID_NAMA, RJID_DEFAULTWNI, RJID_DEFAULTWNA, RJID_ISAKTIF');
		$this->db->order_by('RJID_KODE','asc');
		$qry = $this->db->get('REF_JENIS_IDENTITAS');
		//$qry = $this->ora_call_procedure_cursor('VIEW_JENIS_IDENTITAS', array(":pTipe" => "all", ":pParam" => "", ":pCursor" => ""));
        return $qry;
    }
    
    function get_identitas_by_id($id) {
		$this->db->select('RJID_KODE, RJID_NAMA, RJID_DEFAULTWNI, RJID_DEFAULTWNA, RJID_ISAKTIF');
		$qry = $this->db->get_where ('REF_JENIS_IDENTITAS',array('RJID_KODE' => $id));
		//$qry = $this->ora_call_procedure_cursor('VIEW_JENIS_IDENTITAS', array(":pTipe" => "byid", ":pParam" => $id, ":pCursor" => ""));
        return $qry;
    }
    
    function get_identitas_by_name($key) {
		$this->db->select('RJID_KODE, RJID_NAMA, RJID_DEFAULTWNI, RJID_DEFAULTWNA, RJID_ISAKTIF');
		$this->db->like('lower(RJID_NAMA)', strtolower($key));
		$qry = $this->db->get('REF_JENIS_IDENTITAS');
		//$qry = $this->ora_call_procedure_cursor('VIEW_JENIS_IDENTITAS', array(":pTipe" => "byname", ":pParam" => '%'.$key.'%', ":pCursor" => ""));
        return $qry;
    }
    
    function insert($data) {
        $qry = $this->db->insert('REF_JENIS_IDENTITAS', $data);
        return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJID_KODE', $id);
		$qry = $this->db->update('REF_JENIS_IDENTITAS', $data); 
        return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_IDENTITAS', array('RJID_KODE' => $id)); 
		return "1";
    }
	
}
