<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_formasi_jns_pegawai_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function getFormasiAllData() {
        $qry = $this->db->get('REF_FORMASI_JNS_PEG_GIZI');
        return $qry;
    }
    
    function getFormasiById($id) {
        $qry = $this->db->get_where('REF_FORMASI_JNS_PEG_GIZI', array('RFJPG_KODE' => $id));
        return $qry;
    }

    function getFormasiByName($name) {
        $this->db->select('RFJPG_KODE, RFJPG_NAMA, RFJPG_NOURUT, RFJPG_ISAKTIF');
        $this->db->like('lower(RFJPG_NAMA)', strtolower($name));
        $qry = $this->db->get('REF_FORMASI_JNS_PEG_GIZI');
        return $qry;
    }

    function insert($data) {
        $this->db->set('RFJPG_LASTUPDATE', 'SYSDATE', FALSE);
        $qry = $this->db->insert('REF_FORMASI_JNS_PEG_GIZI', $data);
        return $qry;
    }

    function update($data, $id) {
        $this->db->where('RFJPG_KODE', $id);
        $this->db->set('RFJPG_LASTUPDATE', 'SYSDATE', FALSE);
        $qry = $this->db->update('REF_FORMASI_JNS_PEG_GIZI', $data);
        return $qry;
    }

    function delete($id) {
        $qry = $this->db->delete('REF_FORMASI_JNS_PEG_GIZI', array('RFJPG_KODE' => $id));
        return $qry;
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */