<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_kelas_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_kelas() {
		$this->db->select('RKLS_KODE, RKLS_NAMA, RKLS_TINGKAT, RKLS_PARENT, RKLS_LEVEL, RKLS_ISAKTIF, RKLS_LASTUPDATE, RKLS_USERUPDATE, RKLS_INTENSIF, RKLS_IS_ALLOW_TITIP, RKLS_KELOMPOK_JASA');
		$this->db->order_by('RKLS_KODE','asc');
		$qry = $this->db->get('REF_KELAS');
        return $qry;
    }
	
	function get_kelas_by_id($id){
		$this->db->select('RKLS_KODE, RKLS_NAMA, RKLS_TINGKAT, RKLS_PARENT, RKLS_LEVEL, RKLS_ISAKTIF, RKLS_LASTUPDATE, RKLS_USERUPDATE, RKLS_INTENSIF, RKLS_IS_ALLOW_TITIP, RKLS_KELOMPOK_JASA');
        $qry = $this->db->get_where('REF_KELAS', array('RKLS_KODE' => $id));
        return $qry;
	}
	
	function get_kelas_by_name($name){ 
/*		$this->db->select('RKLS_KODE, RKLS_NAMA, RKLS_TINGKAT, RKLS_PARENT, RKLS_LEVEL, RKLS_ISAKTIF, RKLS_LASTUPDATE, RKLS_USERUPDATE, RKLS_INTENSIF, RKLS_IS_ALLOW_TITIP, RKLS_KELOMPOK_JASA');
		$this->db->like('RKLS_NAMA', $name);
		$qry = $this->db->get('REF_KELAS');
*/
		$query = "SELECT RKLS_KODE, RKLS_NAMA, RKLS_TINGKAT, RKLS_PARENT, RKLS_LEVEL, RKLS_ISAKTIF, RKLS_LASTUPDATE, RKLS_USERUPDATE, RKLS_INTENSIF, RKLS_IS_ALLOW_TITIP, RKLS_KELOMPOK_JASA ";
		$query .= "FROM REF_KELAS WHERE LOWER(RKLS_NAMA) LIKE '%$name%'";
		$query .= "ORDER BY RKLS_KODE ASC";
		$qry = $this->db->query($query);
        return $qry;
	}
    
    function insert($data) {
		$qry = $this->db->insert('REF_KELAS', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('RKLS_KODE', $id);
		$qry = $this->db->update('REF_KELAS', $data); 
		return "1";
	}
    
    function delete($id) {
        $this->db->delete('REF_KELAS', array('RKLS_KODE' => $id)); 
		return "1";
    }
}