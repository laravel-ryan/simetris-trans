<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_pelayanan_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
	function get_jenis_pelayanan() {
		$this->db->select('RJPLY_KODE, RJPLY_NAMA, RJPLY_LABEL, RJPLY_ISAKTIF');
		$this->db->order_by('RJPLY_KODE','asc');
		$qry = $this->db->get('REF_JENIS_PELAYANAN');
        return $qry;
    }
	
    function get_jenis_pelayanan_by_id($id) {
		$this->db->select('RJPLY_KODE, RJPLY_NAMA, RJPLY_LABEL, RJPLY_ISAKTIF');
		$qry = $this->db->get_where ('REF_JENIS_PELAYANAN',array('RJPLY_KODE' => $id));
		return $qry;
	}

	function get_jenis_pelayanan_by_name($data){ 
		$this->db->select('RJPLY_KODE, RJPLY_NAMA, RJPLY_LABEL, RJPLY_ISAKTIF');
		$this->db->like('lower(RJPLY_NAMA)', strtolower($data));
		$qry = $this->db->get('REF_JENIS_PELAYANAN');
        return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_JENIS_PELAYANAN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJPLY_KODE', $id);
		$qry = $this->db->update('REF_JENIS_PELAYANAN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_PELAYANAN', array('RJPLY_KODE' => $id)); 
		return "1";
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */