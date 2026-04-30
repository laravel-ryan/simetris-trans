<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_kedatangan_pasien_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_kedatangan_pasien() {
		$this->db->select('MKPAS_ID, MKPAS_ISAKTIF, RCB_NAMA, MINS_NAMA, RPM_NAMA, RCM_NAMA, MPPR_NAMA, MKPAS_ISI_RUJUKAN, MKPAS_STATUS_ADM');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MAP_KEDATANGAN_PASIEN.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = MAP_KEDATANGAN_PASIEN.REF_CARA_BAYAR_RCB_KODE');
		$this->db->join ('REF_PROSEDUR_MASUK', 'REF_PROSEDUR_MASUK.RPM_KODE = MAP_KEDATANGAN_PASIEN.REF_PROSEDUR_MASUK_RPM_KODE');
		$this->db->join ('REF_CARA_MASUK', 'REF_CARA_MASUK.RCM_KODE = MAP_KEDATANGAN_PASIEN.REF_CARA_MASUK_RCM_KODE');
		$this->db->join ('MAP_PEMERIKSAAN_PRODUK', 'MAP_PEMERIKSAAN_PRODUK.MPPR_ID = MAP_KEDATANGAN_PASIEN.MAP_PEMERIKSAAN_PRODUK_MPPR_ID','left');
		$this->db->order_by('RCB_KODE,MINS_KODE,RPM_KODE,RCM_KODE,MPPR_ID','asc');
		$qry = $this->db->get('MAP_KEDATANGAN_PASIEN');
        return $qry;
    }
	
	function get_kedatangan_pasien_by_id($id){
		$this->db->select();
        $qry = $this->db->get_where('MAP_KEDATANGAN_PASIEN', array('MKPAS_ID' => $id));
        return $qry;
	}
	
	function get_kedatangan_pasien_by_name($name){
		$this->db->select('MKPAS_ID, MKPAS_ISAKTIF, RCB_NAMA, MINS_NAMA, RPM_NAMA, RCM_NAMA, MPPR_NAMA, MKPAS_ISI_RUJUKAN, MKPAS_STATUS_ADM');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = MAP_KEDATANGAN_PASIEN.REF_CARA_BAYAR_RCB_KODE');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MAP_KEDATANGAN_PASIEN.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('REF_PROSEDUR_MASUK', 'REF_PROSEDUR_MASUK.RPM_KODE = MAP_KEDATANGAN_PASIEN.REF_PROSEDUR_MASUK_RPM_KODE');
		$this->db->join ('REF_CARA_MASUK', 'REF_CARA_MASUK.RCM_KODE = MAP_KEDATANGAN_PASIEN.REF_CARA_MASUK_RCM_KODE');
		$this->db->join ('MAP_PEMERIKSAAN_PRODUK', 'MAP_PEMERIKSAAN_PRODUK.MPPR_ID = MAP_KEDATANGAN_PASIEN.MAP_PEMERIKSAAN_PRODUK_MPPR_ID','left');
		$this->db->like ('lower(MINS_NAMA)', strtolower($name));
		$this->db->order_by('RCB_KODE,MINS_KODE,RPM_KODE,RCM_KODE,MPPR_ID','asc');
		$qry = $this->db->get('MAP_KEDATANGAN_PASIEN');
        return $qry;
	}
    
	function get_kode_cara_bayar() {
		$this->db->select('RCB_KODE, RCB_NAMA');
		$this->db->order_by('RCB_KODE','asc');
		$qry = $this->db->get_where('REF_CARA_BAYAR','RCB_LEVEL = 1');
        return $qry;
	}
	
	function get_kode_unit_instalasi() {
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->order_by('MINS_KODE','asc');
		$qry = $this->db->get_where('MST_UNIT_INSTALASI','MINS_LEVEL = 1');
        return $qry;
	}
	
	function get_kode_prosedur_masuk() {
		$this->db->select('RPM_KODE, RPM_NAMA');
		$this->db->order_by('RPM_KODE','asc');
		$qry = $this->db->get('REF_PROSEDUR_MASUK');
        return $qry;
	}
	
	function get_kode_cara_masuk() {
		$this->db->select('RCM_KODE, RCM_NAMA');
		$this->db->order_by('RCM_KODE','asc');
		$qry = $this->db->get('REF_CARA_MASUK');
        return $qry;
	}
	
	function get_kode_pemeriksaan_produk() {
		$this->db->select('MPPR_ID, MPPR_NAMA');
		$this->db->join ('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = MAP_PEMERIKSAAN_PRODUK.MST_PRODUK_MPRO_KODE');
        $qry = $this->db->get_where('MAP_PEMERIKSAAN_PRODUK', 'REF_KATEGORI_PLY_RKPL_KODE = 10');
		return $qry;
	}		

    function insert($data) {
		$qry = $this->db->insert('MAP_KEDATANGAN_PASIEN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MKPAS_ID', $id);
		$qry = $this->db->update('MAP_KEDATANGAN_PASIEN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MAP_KEDATANGAN_PASIEN', array('MKPAS_ID' => $id)); 
		return "1";
    }
}