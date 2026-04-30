<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_golongan_makanan_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function getGolonganMakananAllData() {
        $qry = $this->db->get('REF_GOLONGAN_MAKANAN');
        return $qry;
    }
    
    function getGolonganMakananById($id) {
        $qry = $this->db->get_where('REF_GOLONGAN_MAKANAN', array('RGM_KODE' => $id));
        return $qry;
    }

    function getGolonganMakananByName($name) {
        $this->db->like('lower(RGM_NAMA)', strtolower($name));
        $qry = $this->db->get('REF_GOLONGAN_MAKANAN');
        return $qry;
    }

    function insert($data) {
        $this->db->set('RGM_LASTUPDATE', 'SYSDATE', FALSE);
        $qry = $this->db->insert('REF_GOLONGAN_MAKANAN', $data);
        return $qry;
    }

    function update($data, $id) {
        $this->db->where('RGM_KODE', $id);
        $this->db->set('RGM_LASTUPDATE', 'SYSDATE', FALSE);
        $qry = $this->db->update('REF_GOLONGAN_MAKANAN', $data);
        return $qry;
    }

    function delete($id) {
        $qry = $this->db->delete('REF_GOLONGAN_MAKANAN', array('RGM_KODE' => $id));
        return $qry;
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */