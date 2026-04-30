<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_peringatan_barang_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_peringatan_barang() {
		$this->db->select('RPIBRG_KODE, RPIBRG_NAMA, RJBRGM_NAMA, RPIBRG_RJBRGM_KODE, RPIBRG_ISAKTIF');
		$this->db->join ('REF_JENIS_BARANG_MEDIS', 'REF_PERINGATAN_BARANG.RPIBRG_RJBRGM_KODE=REF_JENIS_BARANG_MEDIS.RJBRGM_KODE');
		$qry = $this->db->get('REF_PERINGATAN_BARANG');
        return $qry;
    }
	
	function get_peringatan_barang_by_id($id){
		$this->db->select('RPIBRG_KODE, RPIBRG_NAMA, RPIBRG_RJBRGM_KODE, RPIBRG_ISAKTIF');
        $qry = $this->db->get_where('REF_PERINGATAN_BARANG', array('RPIBRG_KODE' => $id));
        return $qry;
	}
	
	function get_peringatan_barang_by_name($name){
		$this->db->select('RPIBRG_KODE, RPIBRG_NAMA, RPIBRG_RJBRGM_KODE, RPIBRG_ISAKTIF');
		$this->db->like('RPIBRG_NAMA', $name);
		$qry = $this->db->get('REF_PERINGATAN_BARANG');
        return $qry;
	}
    
	function get_kode_barang_medis() {
		$this->db->select('RJBRGM_KODE, RJBRGM_NAMA');
		$qry = $this->db->get('REF_JENIS_BARANG_MEDIS');
        return $qry;
	}
		
    function insert($data) {
		$qry = $this->db->insert('REF_PERINGATAN_BARANG', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RPIBRG_KODE', $id);
		$qry = $this->db->update('REF_PERINGATAN_BARANG', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_PERINGATAN_BARANG', array('RPIBRG_KODE' => $id)); 
		return "1";
    }
}