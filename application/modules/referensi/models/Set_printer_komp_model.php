<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class Set_printer_komp_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
    function get_printer_komp() {
		$this->db->order_by('SPRINTA_ID','asc');
		$this->db->join('REF_CETAK_DOK','REF_CETAK_DOK.RCDOK_KODE=SET_PRINTER_KOMP.REF_CETAK_MKCTK_KODE');
		$this->db->join('REF_PRINTER', 'REF_PRINTER.RPRINT_KODE=SET_PRINTER_KOMP.REF_PRINTER_RPRINT_KODE');
		$qry = $this->db->get('SET_PRINTER_KOMP');
        return $qry;
    }
	function get_kode_cetak() {
		$qry = $this->db->get('REF_CETAK_DOK');
		return $qry;
	}
	
	function get_next_id() {
		$this->db->select_max('SPRINTA_ID');
		$qry = $this->db->get('SET_PRINTER_KOMP');
		$newId = 0;
		if($qry->num_rows() > 0) {
			$row = $qry->row();
			
			$newId = $row->SPRINTA_ID+1;
		}
		
		return $newId;
	}
	
	function get_kode_printer() {
		$qry = $this->db->get('REF_PRINTER');
		return $qry;
	}
	
	function get_printer_komp_by_id($id){
		$this->db->select('SPRINTA_ID, SPRINTA_IPUSER, REF_CETAK_MKCTK_KODE, REF_PRINTER_RPRINT_KODE, SPRINTA_GENDER, SPRINTA_USIA, SPRINTA_IS_AUTO, SPRINTA_ISAKTIF');
        $qry = $this->db->get_where('SET_PRINTER_KOMP', array('SPRINTA_ID' => $id));
        return $qry;
	}
	
	function get_printer_komp_by_name($name){
		$this->db->order_by('SPRINTA_ID','asc');
		$this->db->join('REF_CETAK_DOK','REF_CETAK_DOK.RCDOK_KODE=SET_PRINTER_KOMP.REF_CETAK_MKCTK_KODE');
		$this->db->join('REF_PRINTER', 'REF_PRINTER.RPRINT_KODE=SET_PRINTER_KOMP.REF_PRINTER_RPRINT_KODE');
		$this->db->like('lower(RCDOK_NAMA)', strtolower($name));
		$qry = $this->db->get('SET_PRINTER_KOMP');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('SET_PRINTER_KOMP', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('SPRINTA_ID', $id);
		$qry = $this->db->update('SET_PRINTER_KOMP', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('SET_PRINTER_KOMP', array('SPRINTA_ID' => $id)); 
		return "1";
    }
}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */