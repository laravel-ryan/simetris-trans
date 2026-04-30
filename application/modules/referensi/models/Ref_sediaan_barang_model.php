<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_sediaan_barang_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
	function get_sediaan_barang() {
		$this->db->select('RBSBRG_KODE, RBSBRG_NAMA, RBSBRG_JENIS, RBSBRG_ISAKTIF');
		$this->db->order_by('RBSBRG_KODE','asc');
		$qry = $this->db->get('REF_SEDIAAN_BARANG');
        return $qry;
    }

    function get_data_sediaan_barang() {
		$this->db->select('RBSBRG_KODE, RBSBRG_NAMA, RBSBRG_ISAKTIF');
		$this->db->order_by('RBSBRG_KODE','asc');
		$qry = $this->db->get('REF_SEDIAAN_BARANG');
        return $qry;
    }
	
    function get_sediaan_barang_by_id($id) {
		$this->db->select('RBSBRG_KODE, RBSBRG_NAMA, RBSBRG_JENIS, RBSBRG_ISAKTIF');
		$qry = $this->db->get_where ('REF_SEDIAAN_BARANG',array('RBSBRG_KODE' => $id));
		return $qry;
	}

	function get_sediaan_barang_by_name($data){ 
/*		$this->db->select('RBSBRG_KODE, RBSBRG_NAMA, RBSBRG_JENIS, RBSBRG_ISAKTIF');
		$this->db->like('RBSBRG_NAMA', $data);
		$qry = $this->db->get('REF_SEDIAAN_BARANG');
*/		
		$query = "SELECT RBSBRG_KODE, RBSBRG_NAMA,RBSBRG_JENIS, RBSBRG_ISAKTIF, RBSBRG_LASTUPDATE, RBSBRG_USERUPDATE ";
		$query .= "FROM REF_SEDIAAN_BARANG WHERE LOWER(RBSBRG_NAMA) LIKE '%$data%'";
		$qry = $this->db->query($query);	
        return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_SEDIAAN_BARANG', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RBSBRG_KODE', $id);
		$qry = $this->db->update('REF_SEDIAAN_BARANG', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_SEDIAAN_BARANG', array('RBSBRG_KODE' => $id)); 
		return "1";
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */