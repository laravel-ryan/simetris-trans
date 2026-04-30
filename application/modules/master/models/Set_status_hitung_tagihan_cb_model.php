<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class set_status_hitung_tagihan_cb_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_status_hitung_tagihan_cb() {
		$this->db->select('STHTAGCB_ID, RCB_NAMA, RKPL_NAMA, STHTAGCB_TGL_AWAL, STHTAGCB_TGL_AKHIR, STHTAGCB_STAT_KELAS, STHTAGCB_STAT_JAMINAN, STHTAGCB_POLA_JAMINAN, STHTAGCB_ISAKTIF');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = SET_STATUS_HITUNG_TAGIHAN_CB.STHTAGCB_PLYNN_RCB_KODE');
		$this->db->join ('REF_KATEGORI_PLY', 'REF_KATEGORI_PLY.RKPL_KODE = SET_STATUS_HITUNG_TAGIHAN_CB.STHTAGCB_PLYNN_RKPL_KODE');
		$this->db->order_by('STHTAGCB_ID','asc');
		$qry = $this->db->get('SET_STATUS_HITUNG_TAGIHAN_CB');
        return $qry;
    }
	
	function get_status_hitung_tagihan_cb_by_id($id){
		$this->db->select("STHTAGCB_ID, STHTAGCB_PLYNN_RCB_KODE, STHTAGCB_PLYNN_RKPL_KODE, to_char(STHTAGCB_TGL_AWAL, 'DD-MM-YYYY') AS STHTAGCB_TGL_AWAL, to_char(STHTAGCB_TGL_AKHIR, 'DD-MM-YYYY') AS STHTAGCB_TGL_AKHIR, STHTAGCB_STAT_KELAS, STHTAGCB_STAT_JAMINAN, STHTAGCB_POLA_JAMINAN, STHTAGCB_ISAKTIF ", FALSE);
        $qry = $this->db->get_where('SET_STATUS_HITUNG_TAGIHAN_CB', array('STHTAGCB_ID' => $id));
        return $qry;
	}
	
	function get_status_hitung_tagihan_cb_by_name($name){
		$this->db->select('STHTAGCB_ID, RCB_NAMA, RKPL_NAMA, STHTAGCB_TGL_AWAL, STHTAGCB_TGL_AKHIR, STHTAGCB_STAT_KELAS, STHTAGCB_STAT_JAMINAN, STHTAGCB_POLA_JAMINAN, STHTAGCB_ISAKTIF');
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = SET_STATUS_HITUNG_TAGIHAN_CB.STHTAGCB_PLYNN_RCB_KODE');
		$this->db->join ('REF_KATEGORI_PLY', 'REF_KATEGORI_PLY.RKPL_KODE = SET_STATUS_HITUNG_TAGIHAN_CB.STHTAGCB_PLYNN_RKPL_KODE');
		$this->db->like ('lower(RKPL_NAMA)', strtolower($name));
		$this->db->order_by('STHTAGCB_ID','asc');
		$qry = $this->db->get('SET_STATUS_HITUNG_TAGIHAN_CB');
        return $qry;
	}
    
	function get_kode_kategori_pelayanan() {
		$this->db->select('RKPL_KODE, RKPL_NAMA');
		$qry = $this->db->get('REF_KATEGORI_PLY');
        return $qry;
	}
	    
	function get_kode_cara_bayar() {
		$this->db->select('RCB_KODE, RCB_NAMA');
		$this->db->order_by('RCB_KODE','asc');
		$qry = $this->db->get('REF_CARA_BAYAR');
        return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('SET_STATUS_HITUNG_TAGIHAN_CB', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('STHTAGCB_ID', $id);
		$qry = $this->db->update('SET_STATUS_HITUNG_TAGIHAN_CB', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('SET_STATUS_HITUNG_TAGIHAN_CB', array('STHTAGCB_ID' => $id)); 
		return "1";
    }
}