<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_kartu_pasien_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_kartu_pasien() {
		$this->db->select('MKRPAS_ID, MKRPAS_JNS_PASIEN, MKRPAS_ISAKTIF, MINS_NAMA, RCB_NAMA, MPPR_NAMA');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE=MAP_KARTU_PASIEN.MST_UNIT_INTLS_MINS_KD');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE=MAP_KARTU_PASIEN.REF_CR_BYR_RCB_KD');
		$this->db->join ('MAP_PEMERIKSAAN_PRODUK', 'MAP_PEMERIKSAAN_PRODUK.MPPR_ID=MAP_KARTU_PASIEN.MAP_PMRKSN_PROD_MPPR_ID');
		$this->db->order_by('MST_UNIT_INTLS_MINS_KD,REF_CR_BYR_RCB_KD','asc');
		$qry = $this->db->get('MAP_KARTU_PASIEN');
        return $qry;
    }
	
	function get_kartu_pasien_by_id($id){
		$this->db->select('MKRPAS_ID, MKRPAS_JNS_PASIEN, MKRPAS_ISAKTIF, MST_UNIT_INTLS_MINS_KD, REF_CR_BYR_RCB_KD, MAP_PMRKSN_PROD_MPPR_ID');
        $qry = $this->db->get_where('MAP_KARTU_PASIEN', array('MKRPAS_ID' => $id));
        return $qry;
	}
	
	function get_kartu_pasien_by_name($name){
		$this->db->select('MKRPAS_ID, MKRPAS_JNS_PASIEN, MKRPAS_ISAKTIF, MINS_NAMA, RCB_NAMA, MPPR_NAMA');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE=MAP_KARTU_PASIEN.MST_UNIT_INTLS_MINS_KD');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE=MAP_KARTU_PASIEN.REF_CR_BYR_RCB_KD');
		$this->db->join ('MAP_PEMERIKSAAN_PRODUK', 'MAP_PEMERIKSAAN_PRODUK.MPPR_ID=MAP_KARTU_PASIEN.MAP_PMRKSN_PROD_MPPR_ID');
		$this->db->like('lower(MINS_NAMA)', strtolower($name));
		$qry = $this->db->get('MAP_KARTU_PASIEN');
        return $qry;
	}
    
	function get_kode_unit_instalasi() {
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->order_by('MINS_KODE','asc');
		$qry = $this->db->get_where('MST_UNIT_INSTALASI', 'MINS_LEVEL = 1');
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
        $qry = $this->db->get_where('MAP_PEMERIKSAAN_PRODUK', 'REF_KATEGORI_PLY_RKPL_KODE = 9');
		return $qry;
	}
		
    function insert($data) {
		$qry = $this->db->insert('MAP_KARTU_PASIEN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MKRPAS_ID', $id);
		$qry = $this->db->update('MAP_KARTU_PASIEN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MAP_KARTU_PASIEN', array('MKRPAS_ID' => $id)); 
		return "1";
    }
}