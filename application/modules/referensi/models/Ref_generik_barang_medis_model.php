<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_generik_barang_medis_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
	function get_generik_barang_medis() {
		$this->db->select('REF_GENERIK_BARANG_MEDIS.RGBRGM_KODE, REF_GENERIK_BARANG_MEDIS.RGBRGM_NAMA, REF_GENERIK_BARANG_MEDIS.RGBRGM_ISAKTIF, REF_GENERIK_BARANG_MEDIS.REF_SATUAN_BR_RSBRG_KODE, REF_SATUAN_BARANG.RSBRG_NAMA');
		$this->db->join('REF_SATUAN_BARANG','REF_SATUAN_BARANG.RSBRG_KODE = REF_GENERIK_BARANG_MEDIS.REF_SATUAN_BR_RSBRG_KODE','LEFT');  
		$this->db->order_by('REF_GENERIK_BARANG_MEDIS.RGBRGM_KODE','asc');
		$qry = $this->db->get('REF_GENERIK_BARANG_MEDIS');
        return $qry;
    }

	function get_generik_barang_medis_satuan() {
		$this->db->select('RSBRG_KODE, RSBRG_NAMA, RSBRG_KET');
		$this->db->where('RSBRG_ISAKTIF', 1);
		$this->db->order_by('RSBRG_KODE','asc');
		$qry = $this->db->get('REF_SATUAN_BARANG');
        return $qry;
    }
	
    function get_generik_barang_medis_by_id($id) {
		$this->db->select('REF_GENERIK_BARANG_MEDIS.RGBRGM_KODE, REF_GENERIK_BARANG_MEDIS.RGBRGM_NAMA, REF_GENERIK_BARANG_MEDIS.RGBRGM_ISAKTIF, REF_GENERIK_BARANG_MEDIS.REF_SATUAN_BR_RSBRG_KODE, REF_SATUAN_BARANG.RSBRG_NAMA');
		$this->db->join('REF_SATUAN_BARANG','REF_SATUAN_BARANG.RSBRG_KODE = REF_GENERIK_BARANG_MEDIS.REF_SATUAN_BR_RSBRG_KODE','LEFT');  
		$qry = $this->db->get_where ('REF_GENERIK_BARANG_MEDIS',array('REF_GENERIK_BARANG_MEDIS.RGBRGM_KODE' => $id));
		return $qry;
	}

	function get_generik_barang_medis_by_name($data){ 
		$this->db->select('REF_GENERIK_BARANG_MEDIS.RGBRGM_KODE, REF_GENERIK_BARANG_MEDIS.RGBRGM_NAMA, REF_GENERIK_BARANG_MEDIS.RGBRGM_ISAKTIF, REF_GENERIK_BARANG_MEDIS.REF_SATUAN_BR_RSBRG_KODE, REF_SATUAN_BARANG.RSBRG_NAMA');
		$this->db->join('REF_SATUAN_BARANG','REF_SATUAN_BARANG.RSBRG_KODE = REF_GENERIK_BARANG_MEDIS.REF_SATUAN_BR_RSBRG_KODE','LEFT');  
		$this->db->like('lower(REF_GENERIK_BARANG_MEDIS.RGBRGM_NAMA)', strtolower($data));
		$qry = $this->db->get('REF_GENERIK_BARANG_MEDIS');
        return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_GENERIK_BARANG_MEDIS', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RGBRGM_KODE', $id);
		$qry = $this->db->update('REF_GENERIK_BARANG_MEDIS', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_GENERIK_BARANG_MEDIS', array('RGBRGM_KODE' => $id)); 
		return "1";
    }

	function genid_insert() {
		$this->db->select('MAX(to_number(RGBRGM_KODE)) as RGBRGM_KODE');
		$qry = $this->db->get('REF_GENERIK_BARANG_MEDIS');
		return $qry->result();
    }

	function cek_nama($data, $id) {
		$this->db->select('RGBRGM_KODE, RGBRGM_NAMA');
		if(!empty($id)){
			$this->db->where('RGBRGM_KODE !=', $id);
		}
		$this->db->where('lower(TRIM(RGBRGM_NAMA))', strtolower(TRIM($data)));
		$qry = $this->db->get('REF_GENERIK_BARANG_MEDIS');
        return $qry;
    }
	

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */