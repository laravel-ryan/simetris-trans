<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_interaksi_barang_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
	function get_interaksi_barang() {
		$this->db->select('RINBRG_KODE, RINBRG_NAMA, RINBRG_JENIS, RINBRG_ISAKTIF');
		$this->db->order_by('RINBRG_KODE','asc');
		$qry = $this->db->get('REF_INTERAKSI_BARANG');
        return $qry;
    }
	
    function get_interaksi_barang_by_id($id) {
		$this->db->select('RINBRG_KODE, RINBRG_NAMA, RINBRG_JENIS, RINBRG_ISAKTIF');
		$qry = $this->db->get_where ('REF_INTERAKSI_BARANG',array('RINBRG_KODE' => $id));
		return $qry;
	}

	function get_interaksi_barang_by_name($data){ 
		$query = "SELECT RINBRG_KODE, RINBRG_NAMA,RINBRG_JENIS, RINBRG_ISAKTIF, RINBRG_LASTUPDATE, RINBRG_USERUPDATE ";
		$query .= "FROM REF_INTERAKSI_BARANG WHERE LOWER(RINBRG_NAMA) LIKE '%$data%'";
		$qry = $this->db->query($query);	
        return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_INTERAKSI_BARANG', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RINBRG_KODE', $id);
		$qry = $this->db->update('REF_INTERAKSI_BARANG', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_INTERAKSI_BARANG', array('RINBRG_KODE' => $id)); 
		return "1";
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */