<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_kantor_kepolisian_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_kantor_kepolisian() {
		$this->db->select('MKPOL_KODE, MKPOL_NAMA, MKPOL_ALAMAT, MKPOL_NOTELP, MKPOL_ISAKTIF');
		$this->db->order_by('MKPOL_KODE','asc');
		$qry = $this->db->get('MST_KANTOR_KEPOLISIAN');
        return $qry;
    }
	
	function get_kantor_kepolisian_by_id($id){
		$this->db->select('MKPOL_KODE, MKPOL_NAMA, MKPOL_ALAMAT, MKPOL_NOTELP, MKPOL_ISAKTIF');
        $qry = $this->db->get_where('MST_KANTOR_KEPOLISIAN', array('MKPOL_KODE' => $id));
        return $qry;
	}
	
	function get_kantor_kepolisian_by_name($name){
		$this->db->select('MKPOL_KODE, MKPOL_NAMA, MKPOL_ALAMAT, MKPOL_NOTELP, MKPOL_ISAKTIF');
		$this->db->like('lower(MKPOL_NAMA)', strtolower($name));
		$qry = $this->db->get('MST_KANTOR_KEPOLISIAN');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('MST_KANTOR_KEPOLISIAN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MKPOL_KODE', $id);
		$qry = $this->db->update('MST_KANTOR_KEPOLISIAN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_KANTOR_KEPOLISIAN', array('MKPOL_KODE' => $id)); 
		return "1";
    }
}