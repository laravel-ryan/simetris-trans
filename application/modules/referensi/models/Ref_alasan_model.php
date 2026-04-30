<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class ref_alasan_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
	function get_jenis_transaksi() {
		$this->db->select('RJTRANS_KODE, RJTRANS_NAMA');
		$this->db->order_by('RJTRANS_KODE','asc');
		$qry = $this->db->get('REF_JENIS_TRANSAKSI');
		return $qry;
    }

    function get_alasan() {
		$this->db->select('RALS_KODE, RALS_NAMA, RALS_ISAKTIF, RJTRANS_NAMA, RALS_USERUPDATE');
		$this->db->join('REF_JENIS_TRANSAKSI', 'REF_ALASAN.RALS_RJTRANS_KODE=REF_JENIS_TRANSAKSI.RJTRANS_KODE','left');
		$this->db->order_by('RALS_KODE','asc');
		$qry = $this->db->get('REF_ALASAN');
        return $qry;
    }

    function get_alasan_by_id($id) {
		$this->db->select('RALS_KODE, RALS_NAMA, RALS_ISAKTIF, RALS_USERUPDATE, RALS_RJTRANS_KODE ');
        $qry = $this->db->get_where('REF_ALASAN', array('RALS_KODE' => $id));
        return $qry;
    }
    
	function get_alasan_by_name($name){ 
		$this->db->select('RALS_KODE, RALS_NAMA, RALS_ISAKTIF, RJTRANS_NAMA, RALS_USERUPDATE');
		$this->db->join('REF_JENIS_TRANSAKSI', 'REF_ALASAN.RALS_RJTRANS_KODE=REF_JENIS_TRANSAKSI.RJTRANS_KODE','left');
		$this->db->like('lower(RALS_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_ALASAN');
        return $qry;
	}

    function insert($data) {
		$qry = $this->db->insert('REF_ALASAN', $data);
		return "1";
    }

    function update($data, $id) {
		$this->db->where('RALS_KODE', $id);
		$qry = $this->db->update('REF_ALASAN', $data); 
		return "1";
    }

    function delete($id) {
        $this->db->delete('REF_ALASAN', array('RALS_KODE' => $id)); 
		return "1";
    }
	
}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */