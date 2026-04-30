<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_grup_diet_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function getGrupDietAllData() {
        $qry = $this->db->get('REF_GRUP_DIET');
        return $qry;
    }
    
    function getGrupDietById($id) {
        $qry = $this->db->get_where('REF_GRUP_DIET', array('RGDIET_KODE' => $id));
        return $qry;
    }

    function getGrupDietByName($name) {
        $this->db->like('lower(RGDIET_NAMA)', strtolower($name));
        $qry = $this->db->get('REF_GRUP_DIET');
        return $qry;
    }

    function insert($data) {
        $this->db->set('RGDIET_LASTUPDATE', 'SYSDATE', FALSE);
        $qry = $this->db->insert('REF_GRUP_DIET', $data);
        return $qry;
    }

    function update($data, $id) {
        $this->db->where('RGDIET_KODE', $id);
        $this->db->set('RGDIET_LASTUPDATE', 'SYSDATE', FALSE);
        $qry = $this->db->update('REF_GRUP_DIET', $data);
        return $qry;
    }

    function delete($id) {
        $qry = $this->db->delete('REF_GRUP_DIET', array('RGDIET_KODE' => $id));
        return $qry;
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */