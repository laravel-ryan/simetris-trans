<?php

 /*
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 14-01-2021  Devita S         Initial
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_sopir_ambulance_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
	function get_sopir_ambulance() {
		$this->db->select('MSAMBUL_KODE
							,MSAMBUL_NAMA
							,MSAMBUL_IS_PEGAWAI
							,MSAMBUL_ISAKTIF');
		$this->db->from('MST_SOPIR_AMBULANCE');
		$qry = $this->db->get();
        return $qry;
    }
	
	function get_sopir_ambulance_by_id($id) {
		$this->db->select('MSAMBUL_KODE
							,MSAMBUL_NAMA
							,MST_PEG_MPG_KODE
							,MSAMBUL_IS_PEGAWAI
							,MSAMBUL_ISAKTIF');
		$this->db->from('MST_SOPIR_AMBULANCE');
		$this->db->where('MSAMBUL_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
    }

	function get_sopir_ambulance_by_name($name) {
		$this->db->select('MSAMBUL_KODE
							,MSAMBUL_NAMA
							,MSAMBUL_IS_PEGAWAI
							,MSAMBUL_ISAKTIF');
		$this->db->from('MST_SOPIR_AMBULANCE');
		$this->db->like('lower(MSAMBUL_KODE)', strtolower($name)); 
		$qry = $this->db->get();
        return $qry;
    }

	public function get_all_pegawai(){
		$this->db->select('MPG_KODE
							,MPG_NAMA');
		$this->db->from('MST_PEGAWAI');
		$this->db->order_by("MPG_NAMA", "asc"); 
		$qry = $this->db->get();
        return $qry;
	}
	public function get_pegawai_by_id($id){
		$this->db->select('MPG_KODE
							,MPG_NAMA');
		$this->db->from('MST_PEGAWAI');
		$this->db->where('MPG_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
	}
	
    function insert($data) {
		$this->db->set('MSAMBUL_LASTUPDATE', 'SYSDATE', FALSE);
		$qry = $this->db->insert('MST_SOPIR_AMBULANCE', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->set('MSAMBUL_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->where('MSAMBUL_KODE', $id);
		$qry = $this->db->update('MST_SOPIR_AMBULANCE', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_SOPIR_AMBULANCE', array('MSAMBUL_KODE' => $id)); 
		return "1";
    }

    public function get_new_code(){
		$this->db->select("TO_CHAR(MOD(MAX(TO_NUMBER(MSAMBUL_KODE,'99999'))+1,1000),'FM000') AS NEW_CODE");
		$this->db->from("MST_SOPIR_AMBULANCE");
		$qry = $this->db->get();
        return $qry;
	}
	
}
