<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_grup_tind_penunjang_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_grup_tindakan() {
		$this->db->select('RGTPEN_KODE, RGTPEN_NAMA, MST_PRODUK_MPRO_KODE, MST_UNIT_INSTALASI_MINS_KODE, MINS_NAMA, RGTPEN_ISAKTIF');
		$this->db->join ('MST_UNIT_INSTALASI', 'REF_GRUP_TIND_PENUNJANG.MST_UNIT_INSTALASI_MINS_KODE=MST_UNIT_INSTALASI.MINS_KODE');
		$qry = $this->db->get('REF_GRUP_TIND_PENUNJANG');
        return $qry;
    }
	
	function get_grup_tind_penunjang_by_id($id){
		$this->db->select('RGTPEN_KODE, RGTPEN_NAMA, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MST_UNIT_INSTALASI_MINS_KODE, RGTPEN_ISAKTIF');
        $this->db->join ('MST_PRODUK', 'MST_PRODUK.MPRO_KODE=REF_GRUP_TIND_PENUNJANG.MST_PRODUK_MPRO_KODE');
		$qry = $this->db->get_where('REF_GRUP_TIND_PENUNJANG', array('RGTPEN_KODE' => $id));
        return $qry;
	}
	
	function get_grup_tind_penunjang_by_name($name){
		$this->db->select('RGTPEN_KODE, RGTPEN_NAMA, MST_PRODUK_MPRO_KODE, MST_UNIT_INSTALASI_MINS_KODE, RGTPEN_ISAKTIF');
		$this->db->like('lower(RGTPEN_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_GRUP_TIND_PENUNJANG');
        return $qry;
	}
    
	function get_kode_produk() {
		$this->db->select('MPRO_KODE, MPRO_NAMA');
		$this->db->join ('REF_GRUP_TIND_PENUNJANG', 'REF_GRUP_TIND_PENUNJANG.MST_PRODUK_MPRO_KODE=MST_PRODUK.MPRO_KODE');
		$qry = $this->db->get('MST_PRODUK');
        return $qry;
	}
	
	 function getAllInstalasiPenunjangTujuan() {
            $this->db->select('SKTBL_VALUE');
            $this->db->from('SET_KONSTANTA_TABEL');
            $this->db->where('SKTBL_NAMA_VAR', 'combo_all_penunjang');
            $query = $this->db->get();
            if ($query->num_rows() > 0) {
                $value = $query->row()->SKTBL_VALUE;
                if ($value != '') {
                    return explode('|', $value);
                } else {
                    return '';
                }
            } else {
                return '';
            }
        }
		
	public function getAll() {
        $this->db->select('MINS_KODE as id,MINS_NAMA as name,MINS_LABEL,MINS_PARENT as parent');
        $this->db->from('MST_UNIT_INSTALASI');
        $data = $this->db->get()->result_array();
        return $data;
    }
    function insert($data) {
		$qry = $this->db->insert('REF_GRUP_TIND_PENUNJANG', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RGTPEN_KODE', $id);
		$qry = $this->db->update('REF_GRUP_TIND_PENUNJANG', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_GRUP_TIND_PENUNJANG', array('RGTPEN_KODE' => $id)); 
		return "1";
    }
}