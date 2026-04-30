<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_transaksi_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
	function get_jenis_transaksi() {
		$this->db->select('RJTRANS_KODE, RJTRANS_NAMA, RJTRANS_ISAKTIF');
		$this->db->order_by('RJTRANS_KODE','asc');
		$qry = $this->db->get('REF_JENIS_TRANSAKSI');
        return $qry;
    }
	
    function get_jenis_transaksi_by_id($id) {
		$this->db->select('RJTRANS_KODE, RJTRANS_NAMA, RJTRANS_ISAKTIF');
		$qry = $this->db->get_where ('REF_JENIS_TRANSAKSI',array('RJTRANS_KODE' => $id));
		return $qry;
	}

	function get_jenis_transaksi_by_name($name){ 
		$this->db->select('RJTRANS_KODE, RJTRANS_NAMA, RJTRANS_ISAKTIF');
		$this->db->like('lower(RJTRANS_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_JENIS_TRANSAKSI');
        return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_JENIS_TRANSAKSI', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJTRANS_KODE', $id);
		$qry = $this->db->update('REF_JENIS_TRANSAKSI', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_TRANSAKSI', array('RJTRANS_KODE' => $id)); 
		return "1";
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */