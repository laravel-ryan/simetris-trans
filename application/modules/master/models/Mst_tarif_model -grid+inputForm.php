<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_tarif_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
	
    function get_tarif() {
        $qry = $this->ora_call_procedure_cursor('VIEW_TARIF', array(":pTipe" => "all", ":pParam" => "", ":pcursor" => ""));
        return $qry;
    }
    
    function get_tarif_by_id($id) {
        $qry = $this->ora_call_procedure_cursor('VIEW_TARIF', array(":pTipe" => "byid", ":pParam" => $id, ":pcursor" => ""));
        return $qry;
    }
    
    function insert($data) {
        $qry = $this->ora_call_procedure('SP_TARIF', 
		array(":pTipe" => "input",
			":pKode" => $data['kode'],
			":pProdukKode" => $data['produk'],
			":pKelasKode" => $data['kelas'],
			":pTarif" => $data['tarif'],
			":pTglAwal" => $data['tgglMulai'],
			":pTglAkhir" => $data['tgglAkhir'],
			":pJsrs" => $data['jsRS'],
			":pJsbhp" => $data['jsBHP'],
			":pJsalat" => $data['jsAlat'],
			":pJpoperator" => $data['jsOperator'],
			":pJpanesthesi" => $data['jsAnesthesi'],
			":pJpparamedik" => $data['jsParamedik'],
			":pUserUpdate" => $data['userUpdate'],
			':retval' => ''));
        return $qry;
    }
    
    function update($data) {
        $qry = $this->ora_call_procedure('SP_TARIF', 
		array(":pTipe" => "edit",
			":pKode" => $data['kode'],
			":pProdukKode" => $data['produk'],
			":pKelasKode" => $data['kelas'],
			":pTarif" => $data['tarif'],
			":pTglAwal" => $data['tgglMulai'],
			":pTglAkhir" => $data['tgglAkhir'],
			":pJsrs" => $data['jsRS'],
			":pJsbhp" => $data['jsBHP'],
			":pJsalat" => $data['jsAlat'],
			":pJpoperator" => $data['jsOperator'],
			":pJpanesthesi" => $data['jsAnesthesi'],
			":pJpparamedik" => $data['jsParamedik'],
			":pUserUpdate" => $data['userUpdate'],
			':retval' => ''));
        return $qry;
    }
    
    function delete($id) {
        $qry = $this->ora_call_procedure('SP_TARIF', 
		array(":pTipe" => "delete",
			":pKode" => $id,
			":pProdukKode" => '',
			":pKelasKode" => '',
			":pTarif" => '',
			":pTglAwal" => '',
			":pTglAkhir" => '',
			":pJsrs" => '',
			":pJsbhp" => '',
			":pJsalat" => '',
			":pJpoperator" => '',
			":pJpanesthesi" => '',
			":pJpparamedik" => '',
			":pUserUpdate" => '',
			':retval' => ''));
        return $qry;
    }
    
	public function getAllJenisKelas(){
		$data = $this->ora_call_procedure_cursor('VIEW_JENIS_KELAS', array(
			':ptipe'=>'all',
			':pparam'=>'',
			':pcursor'=>''
		));
		return $data;
	}
	
	public function getAllKelas(){
		$data = $this->ora_call_procedure_cursor('VIEW_KELAS', array(
			':ptipe'=>'all',
			':pparam'=>'',
			':pcursor'=>''
		));
		return $data;
	}

	public function getAllProduk(){
		$data = $this->ora_call_procedure_cursor('VIEW_PRODUK', array(
			':ptipe'=>'all',
			':pparam'=>'',
			':pcursor'=>''
		));
		return $data;
	}
}
