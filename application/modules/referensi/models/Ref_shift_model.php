<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_shift_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_shift() {
		$this->db->select("RSK_KODE, RSK_NAMA, REF_JNS_SHIFT_RJS_KODE, to_char(RSK_JAM_MULAI, 'HH24:MI') as RSK_JAM_MULAI, to_char(RSK_JAM_SELESAI, 'HH24:MI') as RSK_JAM_SELESAI, RSK_ISAKTIF", FALSE);
		$qry = $this->db->get('REF_SHIFT');
        return $qry;
    }
	
	function get_shift_by_id($id){
		$this->db->select("RSK_KODE, RSK_NAMA, REF_JNS_SHIFT_RJS_KODE, to_char(RSK_JAM_MULAI, 'HH24:MI') as RSK_JAM_MULAI, to_char(RSK_JAM_SELESAI, 'HH24:MI') as RSK_JAM_SELESAI, RSK_ISAKTIF", FALSE);
        $qry = $this->db->get_where('REF_SHIFT', array('RSK_KODE' => $id));
        return $qry;
	}
	
	function get_shift_by_name($name){
		$this->db->select('RSK_KODE, RSK_NAMA, REF_JNS_SHIFT_RJS_KODE, RSK_JAM_MULAI, RSK_JAM_SELESAI, RSK_ISAKTIF');
		$this->db->like('RSK_NAMA', $name);
		$qry = $this->db->get('REF_SHIFT');
        return $qry;
	}
    
	function get_kode_jenis_shift() {
		$this->db->select('RJS_KODE, RJS_NAMA');
		$this->db->join ('REF_SHIFT', 'REF_SHIFT.REF_JNS_SHIFT_RJS_KODE=REF_JENIS_SHIFT.RJS_KODE');
		$qry = $this->db->get('REF_JENIS_SHIFT');
        return $qry;
	}
		
    function insert($data) {
		$qry = $this->db->insert('REF_SHIFT', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RSK_KODE', $id);
		$qry = $this->db->update('REF_SHIFT', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_SHIFT', array('RSK_KODE' => $id)); 
		return "1";
    }
}