<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class set_status_hitung_tagihan_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_status_hitung_tagihan() {
		$this->db->select('STHTAG_ID, RKPL_NAMA, STHTAG_STAT_KELAS, STHTAG_TGL_AWAL, STHTAG_TGL_AKHIR, STHTAG_ISAKTIF, STHTAG_STAT_JAMINAN, STHTAG_POLA_JAMINAN, STHTAG_STAT_SUBSIDI, STHTAG_STAT_SUBFAS, STHTAG_STAT_CS, STHTAG_STAT_SELISIH');
		$this->db->join ('REF_KATEGORI_PLY', 'REF_KATEGORI_PLY.RKPL_KODE = SET_STATUS_HITUNG_TAGIHAN.RF_KAT_PLYNN_RKPL_KODE');
		$this->db->order_by('STHTAG_ID','asc');
		$qry = $this->db->get('SET_STATUS_HITUNG_TAGIHAN');
        return $qry;
    }
	
	function get_status_hitung_tagihan_by_id($id){
		$this->db->select("STHTAG_ID, RF_KAT_PLYNN_RKPL_KODE, STHTAG_STAT_KELAS, to_char(STHTAG_TGL_AWAL, 'DD-MM-YYYY') AS STHTAG_TGL_AWAL, to_char(STHTAG_TGL_AKHIR, 'DD-MM-YYYY') AS STHTAG_TGL_AKHIR, STHTAG_ISAKTIF, STHTAG_STAT_JAMINAN, STHTAG_POLA_JAMINAN, STHTAG_STAT_SUBSIDI, STHTAG_STAT_SUBFAS, STHTAG_STAT_CS, STHTAG_STAT_SELISIH ", FALSE);
        $qry = $this->db->get_where('SET_STATUS_HITUNG_TAGIHAN', array('STHTAG_ID' => $id));
        return $qry;
	}
	
	function get_status_hitung_tagihan_by_name($name){
		$this->db->select('STHTAG_ID, RKPL_NAMA, STHTAG_STAT_KELAS, STHTAG_TGL_AWAL, STHTAG_TGL_AKHIR, STHTAG_ISAKTIF, STHTAG_STAT_JAMINAN, STHTAG_POLA_JAMINAN, STHTAG_STAT_SUBSIDI, STHTAG_STAT_SUBFAS, STHTAG_STAT_CS, STHTAG_STAT_SELISIH');
		$this->db->join ('REF_KATEGORI_PLY', 'REF_KATEGORI_PLY.RKPL_KODE = SET_STATUS_HITUNG_TAGIHAN.RF_KAT_PLYNN_RKPL_KODE');
		$this->db->like ('lower(RKPL_NAMA)', strtolower($name));
		$this->db->order_by('STHTAG_ID','asc');
		$qry = $this->db->get('SET_STATUS_HITUNG_TAGIHAN');
        return $qry;
	}
    
	function get_kode_kategori_pelayanan() {
		$this->db->select('RKPL_KODE, RKPL_NAMA');
		$qry = $this->db->get('REF_KATEGORI_PLY');
        return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('SET_STATUS_HITUNG_TAGIHAN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('STHTAG_ID', $id);
		$qry = $this->db->update('SET_STATUS_HITUNG_TAGIHAN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('SET_STATUS_HITUNG_TAGIHAN', array('STHTAG_ID' => $id)); 
		return "1";
    }
}