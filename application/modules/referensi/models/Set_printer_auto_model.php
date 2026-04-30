<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class Set_printer_auto_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
    function get_printer_auto() {
		$this->db->select('SPRINTA_ID, SPRINTA_IPUSER, REF_PRINTER_RPRINT_KODE, REF_CETAK_DOK.RCDOK_NAMA, REF_PRINTER.RPRINT_IPADDR,
			REF_CETAK_DOK_RCDOK_KODE, RPRINT_NAMA, SPRINTA_GENDER, SPRINTA_USIA, SPRINTA_ISAKTIF, SPRINTA_IS_AUTO, SPRINTA_MINS_KODE_EX');
		$this->db->order_by('SPRINTA_ID','asc');
		$this->db->join('REF_PRINTER', 'REF_PRINTER.RPRINT_KODE=SET_PRINTER_KOMP.REF_PRINTER_RPRINT_KODE','left');
		$this->db->join('REF_CETAK_DOK', 'REF_CETAK_DOK.RCDOK_KODE=SET_PRINTER_KOMP.REF_CETAK_DOK_RCDOK_KODE','left');
		$qry = $this->db->get('SET_PRINTER_KOMP');
        return $qry;
    }/*
	function get_kode_cetak() {
		$qry = $this->db->get('MST_KODE_CETAK');
		return $qry;
	}*/
	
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
		$this->db->distinct();
		$this->db->select('RPRINT_IPADDR');
		$this->db->where('RPRINT_ISAKTIF', '1');
		$this->db->order_by('RPRINT_IPADDR', 'ASC');
		$qry = $this->db->get('REF_PRINTER');
		return $qry;
	}

	function get_printer_auto_by_ip($ip) {
		$qry = $this->db->get_where('REF_PRINTER', array('RPRINT_IPADDR' => $ip));
		return $qry;
	}

	function get_printer_auto_by_ip_kode($ip,$kode) {
		$qry = $this->db->get_where('REF_PRINTER', array('RPRINT_IPADDR' => $ip, 'RPRINT_KODE' => $kode));
		return $qry;
	}

	function get_kode_dokumen() {
		$this->db->order_by('RCDOK_NAMA', 'asc');
		$this->db->where('RCDOK_ISAKTIF', '1');
		$qry = $this->db->get('REF_CETAK_DOK');
		return $qry;
	}

	function get_nama_instalasi($kode) {
		$this->db->select('MINS_KODE,MINS_LABEL,MINS_NAMA');
		$qry = $this->db->get_where('MST_UNIT_INSTALASI', array('MINS_KODE' => $kode));
		return $qry;
	}
	
	function get_printer_auto_by_id($id){
		$this->db->select('SPRINTA_ID, SPRINTA_IPUSER, REF_PRINTER_RPRINT_KODE, REF_CETAK_DOK.RCDOK_NAMA, REF_PRINTER.RPRINT_IPADDR,
			REF_CETAK_DOK_RCDOK_KODE, RPRINT_NAMA, SPRINTA_GENDER, SPRINTA_USIA, SPRINTA_ISAKTIF, SPRINTA_IS_AUTO, SPRINTA_MINS_KODE_EX');
			$this->db->join('REF_PRINTER', 'REF_PRINTER.RPRINT_KODE=SET_PRINTER_KOMP.REF_PRINTER_RPRINT_KODE','left');
			$this->db->join('REF_CETAK_DOK', 'REF_CETAK_DOK.RCDOK_KODE=SET_PRINTER_KOMP.REF_CETAK_DOK_RCDOK_KODE','left');
        $qry = $this->db->get_where('SET_PRINTER_KOMP', array('SPRINTA_ID' => $id));
        return $qry;
	}
	
	function get_printer_auto_by_name($name){
		$this->db->select('SPRINTA_ID, SPRINTA_IPUSER, REF_PRINTER_RPRINT_KODE, REF_CETAK_DOK.RCDOK_NAMA, REF_PRINTER.RPRINT_IPADDR,
			REF_CETAK_DOK_RCDOK_KODE, RPRINT_NAMA, SPRINTA_GENDER, SPRINTA_USIA, SPRINTA_ISAKTIF, SPRINTA_IS_AUTO, SPRINTA_MINS_KODE_EX');
		$this->db->order_by('SPRINTA_ID','asc');
		$this->db->join('REF_PRINTER', 'REF_PRINTER.RPRINT_KODE=SET_PRINTER_KOMP.REF_PRINTER_RPRINT_KODE','left');
		$this->db->join('REF_CETAK_DOK', 'REF_CETAK_DOK.RCDOK_KODE=SET_PRINTER_KOMP.REF_CETAK_DOK_RCDOK_KODE','left');
		$this->db->like('lower(RPRINT_NAMA)', strtolower($name));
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