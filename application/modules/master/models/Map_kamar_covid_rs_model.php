<?php

/*
Initial created by: Rati Dian
Email             : rati.dian@gmail.com
Created on        : 1/25/2021 1:21 PM
*/

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_kamar_covid_rs_model extends MY_Model {

    private $_table = 'MAP_KAMAR_COVID_RS';

    public function __construct() {
        parent::__construct();
    }

    function get_map_kamar_covid() {
        $qry = $this->db->query("SELECT MKCR_ID,
                           TO_CHAR(MKCR_TGL_MULAI, 'dd-mm-yyyy') AS MKCR_TGL_MULAI,
                           MKCR_ISAKTIF,
                           MBRWT_NO,
                           MKRWT_NAMA,
                           RJKK_NAMA,
                           MSR_NAMA
                           FROM MAP_KAMAR_COVID_RS
                           LEFT JOIN REF_JENIS_KAMAR_KEMKES ON REF_JENIS_KAMAR_KEMKES.RJKK_KODE = MAP_KAMAR_COVID_RS.REF_JNS_KMR_KEMK_RJKK_ID
                           LEFT JOIN MST_BED_RWT ON MST_BED_RWT.MBRWT_KODE = MAP_KAMAR_COVID_RS.MST_BED_RWT_MBRWT_KODE
                           LEFT JOIN MST_KAMAR_RAWAT ON MST_KAMAR_RAWAT.MKRWT_KODE = MAP_KAMAR_COVID_RS.MST_KMR_RWT_MKRWT_KODE
                           LEFT JOIN MST_RUANG ON MST_RUANG.MSR_KODE = MAP_KAMAR_COVID_RS.MST_RUANG_MSR_KODE");

        if ($qry->num_rows() > 0) {
            return $qry->result();
        } else {
            return NULL;
        }
    }

    function get_map_kamar_covid_by_id($id) {
        $id = (int)$id;

        $qry = $this->db->query("SELECT MKCR_ID,
                           TO_CHAR(MKCR_TGL_MULAI, 'dd-mm-yyyy') AS MKCR_TGL_MULAI,
                           MKCR_ISAKTIF,
                           MST_KMR_RWT_MKRWT_KODE,
                           REF_JNS_KMR_KEMK_RJKK_ID,
                           MST_BED_RWT_MBRWT_KODE,
                           MST_RUANG_MSR_KODE
                           FROM MAP_KAMAR_COVID_RS WHERE MKCR_ID = ?", $id);

        if ($qry->num_rows() > 0) {
            return $qry;
        } else {
            return NULL;
        }
    }

    function get_map_kamar_covid_by_date($date) {
        $this->db->select('MKCR_ID,
                           MKCR_TGL_MULAI,
                           MKCR_ISAKTIF,
                           MST_KMR_RWT_MKRWT_KODE,
                           REF_JNS_KMR_KEMK_RJKK_ID,
                           MST_BED_RWT_MBRWT_KODE,
                           MST_RUANG_MSR_KODE');
        $qry = $this->db->get_where($this->_table, array('MKCR_TGL_MULAI' => $date));

        if ($qry->num_rows() > 0) {
            return $qry;
        } else {
            return NULL;
        }
    }

    function get_ref_jenis_kamar() {
        $qry = $this->db->query("SELECT RJKK_KODE, 
                                 RJKK_NAMA, 
                                 RJKK_ISAKTIF 
                                 FROM REF_JENIS_KAMAR_KEMKES 
                                 ORDER BY TO_NUMBER(RJKK_KODE)");

        if ($qry->num_rows() > 0) {
            return $qry->result();
        } else {
            return NULL;
        }
    }


    function get_ref_ruang() {
        $qry = $this->db->query("SELECT MSR_KODE, 
                                        MSR_NAMA 
                                        FROM MST_RUANG 
                                        WHERE MSR_ISAKTIF = '1' 
                                        AND REF_FUNGSI_RUANG_RFR_KODE = 1
                                        ORDER BY MSR_NAMA");

        if ($qry->num_rows() > 0) {
            return $qry->result();
        } else {
            return NULL;
        }
    }


    function get_mst_kamar_rawat() {
        $qry = $this->db->query("SELECT MKRWT_KODE, 
                                 MKRWT_NAMA, 
                                 MKRWT_ISAKTIF 
                                 FROM MST_KAMAR_RAWAT 
                                 ORDER BY TO_NUMBER(MKRWT_KODE)");
        if ($qry->num_rows() > 0) {
            return $qry->result();
        } else {
            return NULL;
        }
    }

    function get_bed_rawat_by_kamar($idKamar) {

        $this->db->select('MBRWT_KODE, MBRWT_NO');
        $this->db->from('MST_BED_RWT');
        $this->db->where('MBRWT_ISAKTIF', '1');
        $this->db->where('MST_KAMAR_RAWAT_MKRWT_KODE', $idKamar);
        $this->db->order_by('MBRWT_NO', 'ASC');
        return $this->db->get();
    }


    function get_kamar_rawat_by_ruang($idRuang) {

        $this->db->select('MKRWT_KODE, MKRWT_NAMA');
        $this->db->from('MST_KAMAR_RAWAT');
        $this->db->where('MKRWT_ISAKTIF', '1');
        $this->db->where('MST_RUANG_MSR_KODE', $idRuang);
        $this->db->order_by('MKRWT_NAMA', 'ASC');
        return $this->db->get();
    }

    function insert($data) {

        try {
            $this->db->set('MKCR_TGL_MULAI', "TO_DATE('".$data['MKCR_TGL_MULAI']."','DD-MM-YYYY')", FALSE);
            $this->db->set('MKCR_INSERTDATE', "SYSDATE", FALSE);
            unset($data['MKCR_TGL_MULAI']);

            $qry = $this->db->insert($this->_table, $data);

            if (!$qry) {
                throw new Exception('Error in query');
            } else {
                return '1';
            }
        } catch (Exception $e) {
            return $e;
        }
    }

    function update($data, $id) {
        $id = (int)$id;

        try {
            $this->db->set('MKCR_TGL_MULAI', "TO_DATE('".$data['MKCR_TGL_MULAI']."','DD-MM-YYYY')", FALSE);
            unset($data['MKCR_TGL_MULAI']);

            $this->db->where('MKCR_ID', $id);
            $this->db->set('MKCR_LASTUPDATE', 'SYSDATE', FALSE);
            $qry = $this->db->update($this->_table, $data);

            if (!$qry) {
                throw new Exception('Error in query');
            } else {
                return '1';
            }
        } catch (Exception $e) {
            return $e;
        }
    }

    function delete($id) {
        $this->db->delete($this->_table, array('MKCR_ID' => $id));
        return "1";
    }
}
