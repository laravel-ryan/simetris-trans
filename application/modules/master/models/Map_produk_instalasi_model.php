<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_produk_instalasi_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_produk_instalasi() {
		$this->db->select('MPIN_ID, MPIN_ISAKTIF, MPIN_MPRO_KODE, MINS_KODE, MINS_NAMA, MPRO_NAMA');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MAP_PRODUK_INSTALASI.MPIN_MINS_KODE');
		$this->db->join ('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = MAP_PRODUK_INSTALASI.MPIN_MPRO_KODE');
		$this->db->order_by('MPIN_MINS_KODE,MPIN_MPRO_KODE','asc');
		$qry = $this->db->get('MAP_PRODUK_INSTALASI');
        return $qry;
    }
	
	function get_produk_instalasi_by_id($id){
		$this->db->select();
        $qry = $this->db->get_where('MAP_PRODUK_INSTALASI', array('MPIN_ID' => $id));
        return $qry;
	}
	
	function get_produk_instalasi_by_name($name){
		$this->db->select('MPIN_ID, MPIN_ISAKTIF, MPIN_MPRO_KODE, MINS_KODE, MINS_NAMA, MPRO_NAMA');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MAP_PRODUK_INSTALASI.MPIN_MINS_KODE');
		$this->db->join ('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = MAP_PRODUK_INSTALASI.MPIN_MPRO_KODE');
		$this->db->like ('lower(MINS_NAMA)', strtolower($name));
		$qry = $this->db->get('MAP_PRODUK_INSTALASI');
        return $qry;
	}
    
	function get_kode_unit_instalasi() {
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->order_by('MINS_KODE','asc');
		$qry = $this->db->get('MST_UNIT_INSTALASI');
        return $qry;
	}
		
	function get_kode_produk() {
		$this->db->select('MPRO_KODE, MPRO_NAMA');
		$this->db->where('REF_KATEGORI_PLY_RKPL_KODE = 1');
		$this->db->where('MPRO_ISGROUP = 1');
		$this->db->order_by('MPRO_KODE','asc');
		$qry = $this->db->get('MST_PRODUK');
        return $qry;
	}		

    function insert($data) {
		$qry = $this->db->insert('MAP_PRODUK_INSTALASI', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MPIN_ID', $id);
		$qry = $this->db->update('MAP_PRODUK_INSTALASI', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MAP_PRODUK_INSTALASI', array('MPIN_ID' => $id)); 
		return "1";
    }
}