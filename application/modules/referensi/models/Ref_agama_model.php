<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_agama_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

    function get_agama() {
		$this->db->select('RAG_KODE, RAG_NAMA, RAG_NOURUT, RAG_ISAKTIF, RAG_DEFAULT');
		$this->db->order_by('RAG_KODE','asc');
		$qry = $this->db->get('REF_AGAMA');
        return $qry;
    }
    
    function get_agama_by_id($id) {
		$this->db->select('RAG_KODE, RAG_NAMA, RAG_NOURUT, RAG_ISAKTIF, RAG_DEFAULT');
        $qry = $this->db->get_where('REF_AGAMA', array('RAG_KODE' => $id));
        return $qry;
    }
    
	function get_agama_by_name($name){ 
		$this->db->select('RAG_KODE, RAG_NAMA, RAG_NOURUT, RAG_ISAKTIF, RAG_DEFAULT');
		$this->db->like('lower(RAG_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_AGAMA');
        return $qry;
	}

    function insert($data) {
		$qry = $this->db->insert('REF_AGAMA', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RAG_KODE', $id);
		$qry = $this->db->update('REF_AGAMA', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_AGAMA', array('RAG_KODE' => $id)); 
		return "1";
    }
}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */