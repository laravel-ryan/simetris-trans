<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_syarat_kelengkapan_barang_model extends MY_Model {
	public function __construct() {
    parent::__construct();
	}

	function get_syarat_kelengkapan_barang() {
		$this->db->select('RSKB_KODE, RSKB_NAMA, RSKB_ISAKTIF');
		$this->db->order_by('RSKB_KODE','asc');
		$qry = $this->db->get('REF_SYARAT_KELENGKAPAN_BRG');
        return $qry;
    }
	
	function get_syarat_kelengkapan_barang_by_id($id) {
		$this->db->select('RSKB_KODE, RSKB_NAMA, RSKB_ISAKTIF');
		$qry = $this->db->get_where ('REF_SYARAT_KELENGKAPAN_BRG',array('RSKB_KODE' => $id));
		return $qry;
	}

	function get_syarat_kelengkapan_barang_by_name($name){ 
		$this->db->select('RSKB_KODE, RSKB_NAMA, RSKB_ISAKTIF');
		$this->db->like('lower(RSKB_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_SYARAT_KELENGKAPAN_BRG');
        return $qry;
	}

	function insert($data) {
		$data['RSKB_KODE'] = $this->ora_get_sequence('SC_MST_KELENGKAPAN_BRG');
		$qry = $this->db->insert('REF_SYARAT_KELENGKAPAN_BRG', $data);
		return "1";
    }

    function update($data, $id) {
		$this->db->where('RSKB_KODE', $id);
		$qry = $this->db->update('REF_SYARAT_KELENGKAPAN_BRG', $data); 
		return "1";
    }

     function delete($id) {
        $this->db->delete('REF_SYARAT_KELENGKAPAN_BRG', array('RSKB_KODE' => $id)); 
		return "1";
    }

}

