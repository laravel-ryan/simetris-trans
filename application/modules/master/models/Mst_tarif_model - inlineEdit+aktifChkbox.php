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
			":pSuplemen" => $data['suplemen'],
			":pIsAktif" => $data['isAktif'],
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
			":pSuplemen" => $data['suplemen'],
			":pIsAktif" => $data['isAktif'],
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
			":pSuplemen" => $data['suplemen'],
			":pIsAktif" => $data['isAktif'],
			":pUserUpdate" => '',
			":pSuplemen" => '',
			":pIsAktif" => '',
			':retval' => ''));
        return $qry;
    }
    
	public function getAllJenisKelas(){
		$data = $this->ora_call_procedure_cursor('VIEW_JENIS_KELAS', 
		array(':ptipe'=>'all',
			':pparam'=>'',
			':pcursor'=>''));
		return $data;
	}
	
	public function getAllKelas(){
		$data = $this->ora_call_procedure_cursor('VIEW_KELAS', 
		array(':ptipe'=>'all',
			':pparam'=>'',
			':pcursor'=>''));
		return $data;
	}

	public function getAllProduk(){
		$data = $this->ora_call_procedure_cursor('VIEW_PRODUK', 
		array(':ptipe'=>'all',
			':pparam'=>'',
			':pcursor'=>''));
		return $data;
	}
	
    function get_produk_tree() {
		$data = $this->ora_call_procedure_cursor('VIEW_PRODUK', 
		array(':ptipe'=>'bygroup',
			':pparam'=>'',
			':pcursor'=>''));
		return $data;
    }
	
    function get_tarif_by_produk() {
        $qry = $this->ora_call_procedure_cursor('VIEW_TARIF', array(":pTipe" => "byproduk", ":pParam" => "", ":pcursor" => ""));
        return $qry;
    }

	function updateCol($col, $val, $key, $isJasa){
		if($isJasa){
			$qry = $this->ora_call_procedure_cursor('VIEW_TARIF', array(":pTipe" => "byid", ":pParam" => $key, ":pcursor" => ""));
			while ($row = oci_fetch_array($qry, OCI_RETURN_LOBS)){
				$newVal = $row['MT_TARIF'] + $val - $row[$col];
			}			
			$data = array(
				$col => $val,
				"MT_TARIF" => $newVal,
				"MT_USERUPDATE" => $this->session->userdata('userid')
			);
		}else{			
			$data = array(
				$col => $val,
				"MT_USERUPDATE" => $this->session->userdata('userid')
			);
		}
		
		$this->db->where('MT_KODE',$key);
		$this->db->update('MST_TARIF',$data);
	}
	
}
