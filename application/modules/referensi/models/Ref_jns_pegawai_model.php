<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class ref_jns_pegawai_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
    function view() {
        $this->db->select('RJPG_KODE, RJPG_NAMA, RJPG_ISAKTIF');
		$this->db->from('REF_JENIS_PEGAWAI');
		$this->db->order_by('RJPG_KODE','asc');
		$qry = $this->db->get();
		//$qry = $this->ora_call_procedure_cursor('VIEW_JENIS_PEGAWAI', $params);
        return $qry;
    }
    
	function get_jns_pegawai_by_id($id) {
		$this->db->select('RJPG_KODE, RJPG_NAMA, RJPG_ISAKTIF');
		$this->db->order_by('RJPG_KODE','asc');
		$qry = $this->db->get_where ('REF_JENIS_PEGAWAI',array('RJPG_KODE' => $id));
		return $qry;
	}
	
	function get_jns_pegawai_by_name($name){ 
		$this->db->select('RJPG_KODE, RJPG_NAMA, RJPG_ISAKTIF');
		$this->db->from('REF_JENIS_PEGAWAI');
		$this->db->like('lower(RJPG_NAMA)', strtolower($name));
		$qry = $this->db->get();
		return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_JENIS_PEGAWAI', $data);
		return "1";
    }

    function update($data, $id) {
		$this->db->where('RJPG_KODE', $id);
		$qry = $this->db->update('REF_JENIS_PEGAWAI', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_PEGAWAI', array('RJPG_KODE' => $id)); 
		return "1";
    }
	
    // function store_proc($params) {
        // $qry = $this->ora_call_procedure('SP_JENIS_PEGAWAI', $params);
        // return $qry;
    // }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */