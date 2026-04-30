<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_cetak_dok_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
	function get_cetak_dok() {
		$this->db->select('RCDOK_KODE, RCDOK_NAMA, RCDOK_TANDA, RCDOK_ISAKTIF');
		$this->db->order_by('RCDOK_KODE','asc');
		$qry = $this->db->get('REF_CETAK_DOK');
        return $qry;
    }
	
    function get_cetak_dok_by_id($id) {
		$this->db->select('RCDOK_KODE, RCDOK_NAMA, RCDOK_TANDA, RCDOK_ISAKTIF');
		$qry = $this->db->get_where ('REF_CETAK_DOK',array('RCDOK_KODE' => $id));
		return $qry;
	}

	function get_cetak_dok_by_name($data){ 
/*		$this->db->select('RCDOK_KODE, RCDOK_NAMA, RCDOK_TANDA, RCDOK_ISAKTIF');
		$this->db->like('lower(RCDOK_NAMA)', strtolower($data));
		$qry = $this->db->get('REF_CETAK_DOK');
*/       
		$query = "SELECT RCDOK_KODE, RCDOK_NAMA, RCDOK_ISAKTIF, RCDOK_LASTUPDATE, RCDOK_USERUPDATE ";
		$query .= "FROM REF_CETAK_DOK WHERE LOWER(RCDOK_NAMA) LIKE '%$data%'";
		$qry = $this->db->query($query);
		return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_CETAK_DOK', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RCDOK_KODE', $id);
		$qry = $this->db->update('REF_CETAK_DOK', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_CETAK_DOK', array('RCDOK_KODE' => $id)); 
		return "1";
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */