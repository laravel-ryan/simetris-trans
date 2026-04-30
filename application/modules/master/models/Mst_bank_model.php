<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_bank_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
    function get_mst_bank() {
		$qry = $this->db->query(" SELECT MBA_KODE, 
		                   MBA_NAMA, 
		                   MBA_SINGKATAN, 
		                   MBA_ALAMAT, 
		                   MBA_KOTA, 
		                   MBA_KODEPOS, 
		                   MBA_TELP, 
		                   MBA_FAX, 
		                   MBA_ISAKTIF,
                           MBA_LOGO,
                           MBA_IS_BRIDGING_VA,
                           MBA_KODE_BRIDGING,
                           MBA_KODE_KLIRING,
                           MBA_KODE_RTGS,
                           MBA_LABEL,
                           MBA_KODE_BIOS
                           FROM MST_BANK");

		if($qry->num_rows() > 0) {
		    return $qry->result();
        } else {
		    return NULL;
        }
    }

    function get_file_name($params) {

        if (!empty($params['MBA_KODE'])) {
            $id = $params['MBA_KODE'];
        }

        $query = $this->db->query("
            SELECT MBA_LOGO FROM MST_BANK WHERE MBA_KODE = '".$id."'
            ");

        return $query->row_array();
    }
    
    function get_mst_bank_by_id($id) {
		$this->db->select('MBA_KODE, 
		                   MBA_NAMA, 
		                   MBA_SINGKATAN, 
		                   MBA_ALAMAT, 
		                   MBA_KOTA, 
		                   MBA_KODEPOS, 
		                   MBA_TELP, 
		                   MBA_FAX, 
		                   MBA_ISAKTIF,
                           MBA_LOGO,
                           MBA_IS_BRIDGING_VA,
                           MBA_KODE_BRIDGING,
                           MBA_KODE_KLIRING,
                           MBA_KODE_RTGS,
                           MBA_LABEL,
                           MBA_KODE_BIOS');
        return $this->db->get_where('MST_BANK', array('MBA_KODE' => $id));
    }
    
    function get_mst_bank_by_name($name) {
		$this->db->select('MBA_KODE, 
		                   MBA_NAMA, 
		                   MBA_SINGKATAN, 
		                   MBA_ALAMAT, 
		                   MBA_KOTA, 
		                   MBA_KODEPOS, 
		                   MBA_TELP, 
		                   MBA_FAX, 
		                   MBA_ISAKTIF,
                           MBA_LOGO,
                           MBA_IS_BRIDGING_VA,
                           MBA_KODE_BRIDGING,
                           MBA_KODE_KLIRING,
                           MBA_KODE_RTGS,
                           MBA_LABEL,
                           MBA_KODE_BIOS');
		$this->db->like('lower(MBA_NAMA)', strtolower($name)); 
		$qry = $this->db->get('MST_BANK');
        return $qry;
    }
    
    function insert($data) {
		$qry = $this->db->insert('MST_BANK', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->where('MBA_KODE', $id);
        $this->db->set('MBA_LASTUPDATE', 'SYSDATE', FALSE);
		$qry = $this->db->update('MST_BANK', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_BANK', array('MBA_KODE' => $id)); 
		return "1";
    }
}
