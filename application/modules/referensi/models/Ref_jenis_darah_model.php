<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_darah_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_jenis_darah() {
		$this->db->select('RJDRH_KODE, RJDRH_NAMA, RJDRH_ISAKTIF');
		$this->db->order_by('RJDRH_KODE','asc');
		$qry = $this->db->get('ref_jenis_darah');
        return $qry;
    }
	
	function get_jenis_darah_by_id($id){
		$this->db->select('RJDRH_KODE, RJDRH_NAMA, RJDRH_ISAKTIF');
        $qry = $this->db->get_where('ref_jenis_darah', array('RJDRH_KODE' => $id));
        return $qry;
	}
	
	function get_darah_by_name($name){
		$this->db->select('RJDRH_KODE, RJDRH_NAMA, RJDRH_ISAKTIF');
		$this->db->like('RJDRH_NAMA', $name);
		$qry = $this->db->get('ref_jenis_darah');
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('ref_jenis_darah', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RJDRH_KODE', $id);
		$qry = $this->db->update('ref_jenis_darah', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('ref_jenis_darah', array('RJDRH_KODE' => $id)); 
		return "1";
    }
	
	function get_jenis_darah_by_name($key) {
		$this->db->like('lower(RJDRH_NAMA)',strtolower($key));
		$qry = $this->db->get('ref_jenis_darah');
		
		return $qry;
	}

}