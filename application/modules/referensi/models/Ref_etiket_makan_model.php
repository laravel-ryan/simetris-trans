<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_etiket_makan_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function getEtiketMakanAllData() {
        $qry = $this->db->get('REF_ETIKET_MAKAN');
        return $qry;
    }
    
    function getEtiketMakanById($id) {
        $qry = $this->db->get_where('REF_ETIKET_MAKAN', array('RETIKM_KODE' => $id));
        return $qry;
    }

    function getEtiketMakanByName($name) {
        $this->db->like('lower(RETIKM_NAMA)', strtolower($name));
        $qry = $this->db->get('REF_ETIKET_MAKAN');
        return $qry;
    }

    function insert($data) {
        $this->db->set('RETIKM_LASTUPDATE', 'SYSDATE', FALSE);
        $qry = $this->db->insert('REF_ETIKET_MAKAN', $data);
        return $qry;
    }

    function update($data, $id) {
        $this->db->where('RETIKM_KODE', $id);
        $this->db->set('RETIKM_LASTUPDATE', 'SYSDATE', FALSE);
        $qry = $this->db->update('REF_ETIKET_MAKAN', $data);
        return $qry;
    }

    function delete($id) {
        $qry = $this->db->delete('REF_ETIKET_MAKAN', array('RETIKM_KODE' => $id));
        return $qry;
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */