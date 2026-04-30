<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_det_bank_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
    function get_mst_det_bank() {
        $qry = $this->ora_call_procedure_cursor('VIEW_DET_BANK', array(":pTipe" => "all", ":pParam" => "", ":pcursor" => ""));
        return $qry;
    }
    
    function get_mst_det_bank_by_id($id) {
        $qry = $this->ora_call_procedure_cursor('VIEW_DET_BANK', array(":pTipe" => "byid", ":pParam" => $id, ":pcursor" => ""));
        return $qry;
    }
    
    function get_mst_det_bank_by_name($name) {
        $qry = $this->ora_call_procedure_cursor('VIEW_DET_BANK', array(":pTipe" => "byname", ":pParam" => '%'.$name.'%', ":pcursor" => ""));
        return $qry;
    }
    
    function insert($data) {
        $qry = $this->ora_call_procedure('SP_DET_BANK', 
		array(":pTipe" => "input",
			":pKode" => $data['kode'],
			":pNama" => $data['nama'],
			":pSingkatan" => $data['singkatan'],
			":pAlamat" => $data['alamat'],
			":pKota" => $data['kota'],
			":pKodePos" => $data['kodePos'],
			":pTelp" => $data['telp'],
			":pFax" => $data['fax'],
			":pIsAktif" => $data['isAktif'],
			":pUserUpdate" => $data['userUpdate'],
			":pBankKode" => $data['kodeBank'],
			':retval' => ''));
        return $qry;
    }
    
    function update($data) {
        $qry = $this->ora_call_procedure('SP_DET_BANK', 
		array(":pTipe" => "edit",
			":pKode" => $data['kode'],
			":pNama" => $data['nama'],
			":pSingkatan" => $data['singkatan'],
			":pAlamat" => $data['alamat'],
			":pKota" => $data['kota'],
			":pKodePos" => $data['kodePos'],
			":pTelp" => $data['telp'],
			":pFax" => $data['fax'],
			":pIsAktif" => $data['isAktif'],
			":pUserUpdate" => $data['userUpdate'],
			":pBankKode" => $data['kodeBank'],
			':retval' => ''));
        return $qry;
    }
    
    function delete($id) {
        $qry = $this->ora_call_procedure('SP_DET_BANK', 
		array(":pTipe" => "delete",
			":pKode" => $id,
			":pNama" => '',
			":pSingkatan" => '',
			":pAlamat" => '',
			":pKota" => '',
			":pKodePos" => '',
			":pTelp" => '',
			":pFax" => '',
			":pIsAktif" => '',
			":pUserUpdate" => '',
			":pBankKode" => '',
			':retval' => ''));
        return $qry;
    }
}
