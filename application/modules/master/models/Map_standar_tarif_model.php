<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_standar_tarif_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_standar_tarif() {
		$this->db->select('MSTDTRF_ID, MINS_KODE, MINS_NAMA, RCB_NAMA, RKLS_NAMA,	MPPR_NAMA, MSTDTRF_ISAKTIF');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MAP_STANDAR_TARIF.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = MAP_STANDAR_TARIF.REF_CARA_BAYAR_RCB_KODE');
		$this->db->join ('REF_KELAS', 'REF_KELAS.RKLS_KODE = MAP_STANDAR_TARIF.REF_KELAS_RKLS_KODE');
		$this->db->join ('MAP_PEMERIKSAAN_PRODUK', 'MAP_PEMERIKSAAN_PRODUK.MPPR_ID = MAP_STANDAR_TARIF.MAP_PEMERIKSAAN_PRODUK_MPPR_ID');
		$this->db->order_by('MST_UNIT_INSTALASI_MINS_KODE,REF_CARA_BAYAR_RCB_KODE','asc');
		$qry = $this->db->get('MAP_STANDAR_TARIF');
        return $qry;
    }
	
	function get_standar_tarif_by_id($id){
		$this->db->select();
        $qry = $this->db->get_where('MAP_STANDAR_TARIF', array('MSTDTRF_ID' => $id));
        return $qry;
	}
	
	function get_standar_tarif_by_name($name){
		$this->db->select('MSTDTRF_ID, MINS_KODE, MINS_NAMA, RCB_NAMA, RKLS_NAMA,	MPPR_NAMA, MSTDTRF_ISAKTIF');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MAP_STANDAR_TARIF.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = MAP_STANDAR_TARIF.REF_CARA_BAYAR_RCB_KODE');
		$this->db->join ('REF_KELAS', 'REF_KELAS.RKLS_KODE = MAP_STANDAR_TARIF.REF_KELAS_RKLS_KODE');
		$this->db->join ('MAP_PEMERIKSAAN_PRODUK', 'MAP_PEMERIKSAAN_PRODUK.MPPR_ID = MAP_STANDAR_TARIF.MAP_PEMERIKSAAN_PRODUK_MPPR_ID');
		$this->db->like ('lower(MINS_NAMA)', strtolower($name));
		$qry = $this->db->get('MAP_STANDAR_TARIF');
        return $qry;
	}
    
	function get_kode_unit_instalasi() {
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->order_by('MINS_KODE','asc');
		$qry = $this->db->get('MST_UNIT_INSTALASI');
        return $qry;
	}
		
	function get_kode_cara_bayar() {
		$this->db->select('RCB_KODE, RCB_NAMA');
		$this->db->order_by('RCB_KODE','asc');
		$qry = $this->db->get_where('REF_CARA_BAYAR', 'RCB_LEVEL = 1');
        return $qry;
	}
	
	function get_kode_pemeriksaan_produk() {
		$this->db->select('MPPR_ID, MPPR_NAMA');
		$this->db->join ('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = MAP_PEMERIKSAAN_PRODUK.MST_PRODUK_MPRO_KODE');
        $qry = $this->db->get_where('MAP_PEMERIKSAAN_PRODUK', 'REF_KATEGORI_PLY_RKPL_KODE = 11');
		return $qry;
	}
		
	function get_kode_kelas() {
		$this->db->select('RKLS_KODE, RKLS_NAMA');
		$this->db->order_by('RKLS_KODE','asc');
        $qry = $this->db->get_where('REF_KELAS', 'RKLS_LEVEL = 1');
		return $qry;
	}		

    function insert($data) {
		$qry = $this->db->insert('MAP_STANDAR_TARIF', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MSTDTRF_ID', $id);
		$qry = $this->db->update('MAP_STANDAR_TARIF', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MAP_STANDAR_TARIF', array('MSTDTRF_ID' => $id)); 
		return "1";
    }
}