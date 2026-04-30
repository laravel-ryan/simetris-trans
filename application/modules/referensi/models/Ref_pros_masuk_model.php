<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class Ref_pros_masuk_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
    function view() {
        $this->db->select('RPM_KODE, RPM_NAMA, RJP_NAMA, RJT_NAMA, MINS_NAMA, RPM_ISAKTIF');
		$this->db->from('REF_PROSEDUR_MASUK');
		$this->db->join('REF_JENIS_PERUJUK', 'REF_PROSEDUR_MASUK.REF_JENIS_PERUJUK_RJP_KODE=REF_JENIS_PERUJUK.RJP_KODE','left');
		$this->db->join('REF_JENIS_TARIF', 'REF_PROSEDUR_MASUK.REF_JENIS_TARIF_RJT_KODE=REF_JENIS_TARIF.RJT_KODE','left');
		$this->db->join('MST_UNIT_INSTALASI', 'REF_PROSEDUR_MASUK.RPM_MINS_KODE=MST_UNIT_INSTALASI.MINS_KODE','left');
		$this->db->order_by('RPM_KODE', 'asc');
		$qry = $this->db->get();
		//$qry = $this->ora_call_procedure_cursor('VIEW_PROSEDUR_MASUK', $params);
        return $qry;
    }
	
    // function store_proc($params) {
        // $qry = $this->ora_call_procedure('SP_PROSEDUR_MASUK', $params);
        // return $qry;
    // }
    
    function jenis_perujuk() {
		$this->db->select('RJP_KODE, RJP_NAMA');
		$qry = $this->db->get('REF_JENIS_PERUJUK');
        // $dataArray = array(
            // ":ptipe" => "all",
            // ":pparam" => '',
            // ":pcursor" => "");
        // $qry = $this->ora_call_procedure_cursor('VIEW_JENIS_PERUJUK', $dataArray);
        return $qry;
    }
    
    function jenis_tarif() {
		$this->db->select('RJT_KODE, RJT_NAMA');
		$qry = $this->db->get('REF_JENIS_TARIF');
        // $dataArray = array(
            // ':pTipe' => 'all',
            // ':pParam' => '',
            // ':pCursor' => '');
        // $qry = $this->ora_call_procedure_cursor('VIEW_JENIS_TARIF', $dataArray);
        return $qry;
    }

	function instalasi() {
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->order_by('MINS_KODE', 'asc');
		$qry = $this->db->get('MST_UNIT_INSTALASI');
		// $dataArray = array(
			// ':pTipe' => 'all',
			// ':pParam' => '',
			// ':pCursor' => '');
		// $qry = $this->ora_call_procedure_cursor('VIEW_JENIS_TARIF', $dataArray);
		return $qry;
    }
	
	// function get_prosedur_masuk() {
		// $this->db->select('RPM_KODE, RPM_NAMA, RPM_ISAKTIF, REF_JENIS_PERUJUK_RJP_KODE, REF_JENIS_TARIF_RJT_KODE, RPM_MINS_KODE');
		// $qry = $this->db->get('REF_PROSEDUR_MASUK');
        // return $qry;
    // }
	
    function get_prosedur_masuk_by_id($id) {
		$this->db->select('RPM_KODE, RPM_NAMA, RPM_ISAKTIF, REF_JENIS_PERUJUK_RJP_KODE, REF_JENIS_TARIF_RJT_KODE, RPM_MINS_KODE');
		$qry = $this->db->get_where ('REF_PROSEDUR_MASUK',array('RPM_KODE' => $id));
		return $qry;
	}
	
	function get_prosedur_masuk_by_name($name){ 
		// $this->db->select('RPM_KODE, RPM_NAMA, RPM_ISAKTIF, REF_JENIS_PERUJUK_RJP_KODE, REF_JENIS_TARIF_RJT_KODE, RPM_MINS_KODE');
		// $this->db->like('RPM_NAMA', $name);
		// $qry = $this->db->get('REF_PROSEDUR_MASUK');
        
		$this->db->select('RPM_KODE, RPM_NAMA, RJP_NAMA, RJT_NAMA, MINS_NAMA, RPM_ISAKTIF');
		$this->db->from('REF_PROSEDUR_MASUK');
		$this->db->join('REF_JENIS_PERUJUK', 'REF_PROSEDUR_MASUK.REF_JENIS_PERUJUK_RJP_KODE=REF_JENIS_PERUJUK.RJP_KODE','left');
		$this->db->join('REF_JENIS_TARIF', 'REF_PROSEDUR_MASUK.REF_JENIS_TARIF_RJT_KODE=REF_JENIS_TARIF.RJT_KODE','left');
		$this->db->join('MST_UNIT_INSTALASI', 'REF_PROSEDUR_MASUK.RPM_MINS_KODE=MST_UNIT_INSTALASI.MINS_KODE','left');
		$this->db->like('lower(RPM_NAMA)', strtolower($name));
		$qry = $this->db->get();
		return $qry;
	}
	
	function insert($data) {
		$qry = $this->db->insert('REF_PROSEDUR_MASUK', $data);
		return "1";
    }

    function update($data, $id) {
		$this->db->where('RPM_KODE', $id);
		$qry = $this->db->update('REF_PROSEDUR_MASUK', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('REF_PROSEDUR_MASUK', array('RPM_KODE' => $id)); 
		return "1";
    }
}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */