<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_dokumen_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
	function get_jenis_dokumen() {
		$this->db->select('RJD_KODE, RJD_NAMA, RJD_ISAKTIF');
		$this->db->order_by('RJD_KODE','asc');
		$qry = $this->db->get('REF_JENIS_DOKUMEN');
        return $qry;
    }
	
    function get_jenis_dokumen_by_id($id) {
		$this->db->select('RJD_KODE, RJD_NAMA, RJD_ISAKTIF');
		$qry = $this->db->get_where ('REF_JENIS_DOKUMEN',array('RJD_KODE' => $id));
		return $qry;
	}

	function get_jenis_dokumen_by_name($name){ 
		$this->db->select('RJD_KODE, RJD_NAMA, RJD_ISAKTIF');
		$this->db->like('lower(RJD_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_JENIS_DOKUMEN');
        return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_JENIS_DOKUMEN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJD_KODE', $id);
		$qry = $this->db->update('REF_JENIS_DOKUMEN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_DOKUMEN', array('RJD_KODE' => $id)); 
		return "1";
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */