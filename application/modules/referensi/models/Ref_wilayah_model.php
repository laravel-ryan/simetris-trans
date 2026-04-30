<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_wilayah_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_propinsi() {
        $qry = $this->ora_call_procedure_cursor("VIEW_WILAYAH", array(":ptype" => "propinsi", ":pname" => "", ":pcursor" => ""));
        return $qry;
    }

    public function get_kotakab($id) {
        $qry = $this->db->get_where('REF_KOTAKAB', array('REF_PROPINSI_RPR_KODE' => $id));
        return $qry;
    }

    public function get_kecamatan($id) {
        $qry = $this->db->get_where('REF_KECAMATAN', array('REF_KOTAKAB_RKO_KODE' => $id));
        return $qry;
    }

    public function get_kelurahan($id) {
        $qry = $this->db->get_where('REF_KELURAHAN', array('REF_KECAMATAN_RKC_KODE' => $id));
        return $qry;
    }

    // get by primaryID
    /*     * ************************************************************************ */
    public function get_propinsiByPk($id) {
        $qry = $this->db->get_where('REF_PROPINSI', array('RPR_KODE' => $id));
        return $qry->row();
    }

    public function get_kotakabByPk($id) {
        $qry = $this->db->get_where('REF_KOTAKAB', array('RKO_KODE' => $id));
        return $qry->row();
    }

    public function get_kecamatanByPk($id) {
        $qry = $this->db->get_where('REF_KECAMATAN', array('RKC_KODE' => $id));
        return $qry->row();
    }

    public function get_kelurahanByPk($id) {
        $qry = $this->db->get_where('REF_KELURAHAN', array('RKL_KODE' => $id));
        return $qry->row();
    }

    // end get by primaryID
    /*     * ************************************************************************ */


    // add section
    /*     * ************************************************************************ */
    public function add_propinsi($data) {
        //$this->db->query("call ADD_PROPINSI('" . $data[0] . "','" . $data[1] . "','" . $data[2] . "','" . $data[3] . "','" . $data[4] . "')", FALSE, FALSE);
        //$qry = $this->ora_call_procedure('SP_PROPINSI', array(':ptipe' => 'input', ':pkode' => $data['kode'], ':pnama' => $data['nama'], ':pkodenegara' => $data['kodeNegara'], ':pisaktif' => $data['isAktif'], ':puserupdate' => $data['userUpdate'], ':retval' => ''));
        $qry = $this->db->insert('REF_PROPINSI', $data);
		return $qry;
    }

    public function add_kotakab($data) {
        //$qry = $this->ora_call_procedure('SP_KOTAKAB', array(':ptipe' => 'input', ':pkode' => $data['kode'], ':pnama' => $data['nama'], ':pkodepropinsi' => $data['kodePropinsi'], ':pisaktif' => $data['isAktif'], ':puserupdate' => $data['userUpdate'], ':retval' => ''));
        $qry = $this->db->insert('REF_KOTAKAB', $data);
		return $qry;
    }

    public function add_kecamatan($data) {
        //$qry = $this->ora_call_procedure('SP_KECAMATAN', array(':ptipe' => 'input', ':pkode' => $data['kode'], ':pnama' => $data['nama'], ':pkodekotakab' => $data['kodeKotaKab'], ':pisaktif' => $data['isAktif'], ':puserupdate' => $data['userUpdate'], ':retval' => ''));
        $qry = $this->db->insert('REF_KECAMATAN', $data);
		return $qry;
    }

    public function add_kelurahan($data) {
        //$qry = $this->ora_call_procedure('SP_KELURAHAN', array(':ptipe' => 'input', ':pkode' => $data['kode'], ':pnama' => $data['nama'], ':pkodekelurahan' => $data['kodeKecamatan'], ':pisaktif' => $data['isAktif'], ':puserupdate' => $data['userUpdate'], ':retval' => ''));
        $qry = $this->db->insert('REF_KELURAHAN', $data);
		return $qry;
    }

    // end of add section
    /*     * ************************************************************************ */


    // update section
    /*     * ************************************************************************ */
    public function update_propinsi($data, $id) {
        //$qry = $this->ora_call_procedure('SP_PROPINSI', array(':ptipe' => 'edit', ':pkode' => $data['kode'], ':pnama' => $data['nama'], ':pkodenegara' => $data['kodeNegara'], ':pisaktif' => $data['isAktif'], ':puserupdate' => $data['userUpdate'], ':retval' => ''));
        $this->db->where('RPR_KODE', $id);
		$qry = $this->db->update('REF_PROPINSI', $data); 
		return $qry;
    }

    public function update_kotakab($data, $id) {
        //$qry = $this->ora_call_procedure('SP_KOTAKAB', array(':ptipe' => 'edit', ':pkode' => $data['kode'], ':pnama' => $data['nama'], ':pkodepropinsi' => $data['kodePropinsi'], ':pisaktif' => $data['isAktif'], ':puserupdate' => $data['userUpdate'], ':retval' => ''));
		$this->db->where('RKO_KODE', $id);
		$qry = $this->db->update('REF_KOTAKAB', $data); 
		return $qry;
    }

    public function update_kecamatan($data, $id) {
        //$qry = $this->ora_call_procedure('SP_KECAMATAN', array(':ptipe' => 'edit', ':pkode' => $data['kode'], ':pnama' => $data['nama'], ':pkodekotakab' => $data['kodeKotaKab'], ':pisaktif' => $data['isAktif'], ':puserupdate' => $data['userUpdate'], ':retval' => ''));
        $this->db->where('RKC_KODE', $id);
		$qry = $this->db->update('REF_KECAMATAN', $data); 
		return $qry;
    }

    public function update_kelurahan($data, $id) {
        //$qry = $this->ora_call_procedure('SP_KELURAHAN', array(':ptipe' => 'edit', ':pkode' => $data['kode'], ':pnama' => $data['nama'], ':pkodekelurahan' => $data['kodeKecamatan'], ':pisaktif' => $data['isAktif'], ':puserupdate' => $data['userUpdate'], ':retval' => ''));
        $this->db->where('RKL_KODE', $id);
		$qry = $this->db->update('REF_KELURAHAN', $data); 
		return $qry;
    }

    // end of update section
    /*     * ************************************************************************ */


    // delete section
    /*     * ************************************************************************ */
    public function del_propinsi($id) {
        $qry = $this->db->delete('REF_PROPINSI', array('RPR_KODE' => $id)); 
		return $qry;
    }

    public function del_kotakab($id) {
       $qry = $this->db->delete('REF_KOTAKAB', array('RKO_KODE' => $id)); 
		return $qry;
    }

    public function del_kecamatan($id) {
        $qry = $this->db->delete('REF_KECAMATAN', array('RKC_KODE' => $id)); 
		return $qry;
    }

    public function del_kelurahan($id) {
        $qry = $this->db->delete('REF_KELURAHAN', array('RKL_KODE' => $id)); 
		return $qry;
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
//    public function search($table, $pk, $wilayah,$col_search, $key) {
//        $this->db->where($pk, $wilayah);
//        $this->db->like($col_search, $key);
//        $qry = $this->db->get($table);
//        
//        return $qry;
//    }
    public function search_propinsi($key) {
        $this->db->like('LOWER(RPR_NAMA)', $key);
        $qry = $this->db->get('REF_PROPINSI');

        return $qry;
    }

    public function search_kotakab($key) {
        $this->db->like('RKO_NAMA', $key);
        $qry = $this->db->get('REF_KOTAKAB');

        return $qry;
    }

    public function search_kecamatan($key) {
        $this->db->like('RKC_NAMA', $key);
        $qry = $this->db->get('REF_KECAMATAN');

        return $qry;
    }

    public function search_kelurahan($key) {
        $this->db->like('RKL_NAMA', $key);
        $qry = $this->db->get('REF_KELURAHAN');

        return $qry;
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */