<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_dosis_barang_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
	function get_dosis_barang() {
		$this->db->select('RDSBRG_KODE, RDSBRG_NAMA, RJBRGM_NAMA, RDSBRG_RJBRGM_KODE, RDSBRG_ISAKTIF');
		$this->db->join ('REF_JENIS_BARANG_MEDIS', 'REF_DOSIS_BARANG.RDSBRG_RJBRGM_KODE=REF_JENIS_BARANG_MEDIS.RJBRGM_KODE');
		$this->db->order_by('RDSBRG_KODE','asc');
		$qry = $this->db->get('REF_DOSIS_BARANG');
        return $qry;
    }
	
    function get_dosis_barang_by_id($id) {
		$this->db->select('RDSBRG_KODE, RDSBRG_NAMA, RDSBRG_RJBRGM_KODE, RDSBRG_ISAKTIF');
		$qry = $this->db->get_where ('REF_DOSIS_BARANG',array('RDSBRG_KODE' => $id));
		return $qry;
	}

	function get_dosis_barang_by_name($data){ 
		$this->db->select('RDSBRG_KODE, RDSBRG_NAMA, RDSBRG_RJBRGM_KODE, RDSBRG_ISAKTIF');
		$this->db->like('lower(RDSBRG_NAMA)', strtolower($data));
		$qry = $this->db->get('REF_DOSIS_BARANG');
        return $qry;
	}
	
	function get_kode_barang_medis() {
		$this->db->select('RJBRGM_KODE, RJBRGM_NAMA');		
		$qry = $this->db->get('REF_JENIS_BARANG_MEDIS');
        return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_DOSIS_BARANG', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RDSBRG_KODE', $id);
		$qry = $this->db->update('REF_DOSIS_BARANG', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_DOSIS_BARANG', array('RDSBRG_KODE' => $id)); 
		return "1";
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */