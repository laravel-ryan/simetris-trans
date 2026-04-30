<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_kartu_non_tunai_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
	function get_kntm() {
        $qry = $this->ora_call_procedure_cursor('VIEW_NON_TUNAI', array(":ptipe" => "all", ":pparam" => "", ":pcursor" => ""));
        return $qry;
    }
	
	function insert($data) {
        $qry = $this->ora_call_procedure('SP_NON_TUNAI', array(
			":ptipe" => "input", 
			":pkode" => $data['kode'], 
			":pno" => $data['nokartu'], 
			":pnama" => $data['namapemilik'], 
			":pisaktif" => $data['isaktif'],
			":pUserUpdate" => $data['userUpdate'],  
			":pbankkode" => $data['bank'],
			":pjeniskartukode" => $data['refjeniskartu'], 
			':retval' => ''));
        return $qry;
    }
		
	function update($data) {
       $qry = $this->ora_call_procedure('SP_NON_TUNAI', array(
	   		":ptipe" => "edit", 
			":pkode" => $data['kode'], 
			":pno" => $data['nokartu'], 
			":pnama" => $data['namapemilik'], 
			":pisaktif" => $data['isaktif'],
			":pUserUpdate" => $data['userUpdate'],  
			":pbankkode" => $data['bank'],
			":pjeniskartukode" => $data['refjeniskartu'], 
			':retval' => ''));
        return $qry;
    }	
	
	function get_kntm_by_id($id) {
        $qry = $this->ora_call_procedure_cursor('VIEW_NON_TUNAI', array(":ptipe" => "byid", ":pparam" => $id, ":pcursor" => ""));
        return $qry;
    }	
	
	function delete($id) {
        $qry = $this->ora_call_procedure('SP_NON_TUNAI', array(
		":ptipe" => "delete", 
		":pkode" => $id, 
		":pno" => '', 
		":pnama" => '', 
		":pisaktif" => '',
		":pUserUpdate" => '',  
		":pbankkode" => '',
		":pjeniskartukode" => '', 
		':retval' => ''));
        return $qry;
    }	
		
	function view_kntm($key) {
        $qry = $this->ora_call_procedure_cursor('VIEW_NON_TUNAI', array(
			":ptipe" => "byno", 
			":pparam" => $key, 
			":pcursor" => ""
			));
        return $qry;
    }
	
	public function getAllRefJenisKartu(){
			$data = $this->ora_call_procedure_cursor('VIEW_JENIS_KARTU', array(
				':pTipe' => 'all',
				':pParam'=>'',
				':pCursor'=>''
			));
			return $data;
	}
	
	public function getAllBank(){
			$data = $this->ora_call_procedure_cursor('VIEW_BANK', array(
				':pTipe' => 'all',
				':pParam'=>'',
				':pCursor'=>''
			));
			return $data;
	}

}