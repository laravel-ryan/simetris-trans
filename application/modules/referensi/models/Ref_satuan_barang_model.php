<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_satuan_barang_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_satuan_barang() {
		$this->db->select('RSBRG_KODE, RSBRG_NAMA, RSBRG_ISAKTIF, RSBRG_KET');		
		$this->db->order_by('RSBRG_KODE','asc');
		$this->db->where('MST_APP_MA_ID IS NULL OR MST_APP_MA_ID=1');
		$qry = $this->db->get('REF_SATUAN_BARANG');
        return $qry;
    }
	
	function get_satuan_barang_by_id($id){
		$this->db->select('RSBRG_KODE, RSBRG_NAMA, RSBRG_ISAKTIF, RSBRG_KET');
        $qry = $this->db->get_where('REF_SATUAN_BARANG', array('RSBRG_KODE' => $id));
        return $qry;
	}
	
	function get_satuan_barang_by_name($name){
		$this->db->select('RSBRG_KODE, RSBRG_NAMA, RSBRG_ISAKTIF, RSBRG_KET');
		$this->db->like('lower(RSBRG_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_SATUAN_BARANG');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_SATUAN_BARANG', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RSBRG_KODE', $id);
		$qry = $this->db->update('REF_SATUAN_BARANG', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_SATUAN_BARANG', array('RSBRG_KODE' => $id)); 
		return "1";
    }

    function get_satuan_kekuatan() {
		$this->db->select('*');		
		$this->db->order_by('RSKO_KODE','asc');
		$qry = $this->db->get('REF_SATUAN_KEKUATAN_OBAT');
        return $qry;
    }

    function get_satuan_volume() {
		$this->db->select('*');		
		$this->db->order_by('RSVO_KODE','asc');
		$qry = $this->db->get('REF_SATUAN_VOLUME_OBAT');
        return $qry;
    }
}
/*ardhitya who is created this model - sept 2013*/