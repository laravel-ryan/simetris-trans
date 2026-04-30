<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_jab_struktural_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_jenis_jab_struktural() {
		$this->db->select('RJJABS_KODE, RJJABS_NAMA, RJJABS_ISAKTIF');
		$this->db->order_by('RJJABS_KODE','asc');
		$qry = $this->db->get('REF_JENIS_JAB_STRUKTURAL');
        return $qry;
    }
	
	function get_jenis_jab_struktural_by_id($id){
		$this->db->select('RJJABS_KODE, RJJABS_NAMA, RJJABS_ISAKTIF');
        $qry = $this->db->get_where('REF_JENIS_JAB_STRUKTURAL', array('RJJABS_KODE' => $id));
        return $qry;
	}
	
	function get_jenis_jab_struktural_by_name($name){
		$this->db->select('RJJABS_KODE, RJJABS_NAMA, RJJABS_ISAKTIF');
		$this->db->like('lower(RJJABS_NAMA)', strtolower($name));
		$qry = $this->db->get('REF_JENIS_JAB_STRUKTURAL');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_JENIS_JAB_STRUKTURAL', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJJABS_KODE', $id);
		$qry = $this->db->update('REF_JENIS_JAB_STRUKTURAL', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_JENIS_JAB_STRUKTURAL', array('RJJABS_KODE' => $id)); 
		return "1";
    }
}