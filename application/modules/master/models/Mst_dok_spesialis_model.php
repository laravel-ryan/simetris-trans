<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_dok_spesialis_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function view($params) {
        $qry = $this->ora_call_procedure_cursor('VIEW_DOKTER_SPESIALIS', $params);
        return $qry;
    }

    function store_proc_pegawai($params) {
        $qry = $this->ora_call_procedure('SP_PEGAWAI', $params);
        return $qry;
    }
    
    function store_proc_dokter_spesialis($params) {
        $qry = $this->ora_call_procedure('SP_DOKTER_SPESIALIS', $params);
        return $qry;
    }

    function getStatusPegawai() {
        $params = array(
            ':pTipe' => 'all',
            ':pParam' => '',
            ':pCursor' => ''
        );
        $qry = $this->ora_call_procedure_cursor('VIEW_STATUS_PEGAWAI', $params);
        return $qry;
    }
    
    function getSpesialis() {
        $params = array(
            ':pTipe' => 'all',
            ':pParam' => '',
            ':pCursor' => ''
        );
        $qry = $this->ora_call_procedure_cursor('VIEW_SPESIALIS', $params);
        return $qry;
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */