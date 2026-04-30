<?php

 /*
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 *   -01-2021  Devita S         Initial
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_vendor_app_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_vendorapp() {
		$this->db->select('MVA_KODE
                            ,MVA_NAMA
                            ,MVA_ISAKTIF
                            ,MVA_FIELD_KUNJ_PAS
                            ,MVA_STATUS_KIRIM_UPDATE
                            ,MVA_KETERANGAN');
		$this->db->from('MST_VENDOR_APP');
		$qry = $this->db->get();
        return $qry;
    }

    function get_vendorapp_by_id($id) {
        $this->db->select('MVA_KODE
                            ,MVA_NAMA
                            ,MVA_ISAKTIF
                            ,MVA_FIELD_KUNJ_PAS
                            ,MVA_STATUS_KIRIM_UPDATE
                            ,MVA_KETERANGAN');
		$this->db->from('MST_VENDOR_APP');
		$this->db->where('MVA_KODE', $id); 
		$qry = $this->db->get();
        return $qry;

    }
	
    function insert($data) {
		$this->db->set('MVA_LASTUPDATE', 'SYSDATE', FALSE);
		$qry = $this->db->insert('MST_VENDOR_APP', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->set('MVA_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->where('MVA_KODE', $id);
		$qry = $this->db->update('MST_VENDOR_APP', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_VENDOR_APP', array('MVA_KODE' => $id)); 
		return "1";
    }

    function get_count_idvendor($id) {
        $this->db->select('COUNT(*) AS JUMLAH');
        $this->db->from('MST_VENDOR_APP');
        $this->db->where('MVA_KODE', $id); 
        $qry = $this->db->get();
        return $qry;

    }

    public function get_new_code(){
        $this->db->select("TO_CHAR(MOD(MAX(TO_NUMBER(MVA_KODE,'99')) + 1, 100), 'FM00') AS NEW_CODE");
        $this->db->from("MST_VENDOR_APP");
        $this->db->where("TO_NUMBER(MVA_KODE)<",99);
        $qry = $this->db->get();
        return $qry;
    }
	
}
