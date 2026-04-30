<?php

/*
Initial created by: Rati Dian
Email             : rati.dian@gmail.com
Created on        : 1/19/2021 9:53 AM
*/

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_ruang_instalasi_model extends MY_Model
{

    private $_table = "MST_RUANG_INSTALASI";


    public function __construct()
    {
        parent::__construct();
    }


    function get_mst_ruang_instalasi()
    {
        $sql = "SELECT mrusi.MRUSI_KODE, 
                 mrusi.MRUSI_ISAKTIF,
                 mkelru.MKELRU_NAMA,
                 sigizi.SIGIZI_NAMA
                FROM MST_RUANG_INSTALASI mrusi
                LEFT JOIN MST_KELOMPOK_RUANG mkelru ON mkelru.MKELRU_KODE = mrusi.MST_KEL_RU_MKELRU_KODE
                LEFT JOIN SET_INSTALASI_GIZI sigizi ON sigizi.SIGIZI_KODE = mrusi.SET_INS_GZ_SIGIZI_KODE
                ORDER BY mrusi.MRUSI_LASTUPDATE DESC";

        $qry = $this->db->query($sql);

        return $qry;
    }


    function get_mst_ruang_instalasi_by_id($id)
    {
        $sql_by_id = "SELECT MRUSI_KODE, 
                 MRUSI_ISAKTIF,
                 MST_KEL_RU_MKELRU_KODE,
                 SET_INS_GZ_SIGIZI_KODE
                FROM MST_RUANG_INSTALASI
                WHERE MRUSI_KODE = ?";

        $qry = $this->db->query($sql_by_id, $id);
        return $qry;
    }


    function get_mst_ruang_instalasi_by_code($name)
    {
        $this->db->select('MRUSI_KODE, 
                            MRUSI_ISAKTIF, 
                            MST_KELOMPOK_RUANG.MKELRU_NAMA, 
                            SET_INSTALASI_GIZI.SIGIZI_NAMA');
        $this->db->from($this->_table);
        $this->db->join('MST_KELOMPOK_RUANG',
            'MST_KELOMPOK_RUANG.MKELRU_KODE = MST_RUANG_INSTALASI.MST_KEL_RU_MKELRU_KODE', 'left');
        $this->db->join('SET_INSTALASI_GIZI',
            'SET_INSTALASI_GIZI.SIGIZI_KODE = MST_RUANG_INSTALASI.SET_INS_GZ_SIGIZI_KODE', 'left');
        $this->db->like('lower(MST_KELOMPOK_RUANG.MRUSI_KODE)', strtolower($name));

        $qry = $this->db->get();

        return $qry;
    }


    function  check_before_insert($igizi) {
        $query = ("SELECT MRUSI_KODE 
                    FROM MST_RUANG_INSTALASI
                    WHERE SET_INS_GZ_SIGIZI_KODE = ?
                      AND MRUSI_ISAKTIF = '1'");

        $res = $this->db->query($query, $igizi);

        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return NULL;
        }
    }

    function check_before_update($igizi, $id) {
        $query = ("SELECT MRUSI_KODE 
                    FROM MST_RUANG_INSTALASI
                    WHERE SET_INS_GZ_SIGIZI_KODE = ?
                      AND MRUSI_ISAKTIF = '1'
                      AND MRUSI_KODE != ?");

        $res = $this->db->query($query, array($igizi, $id));

        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return NULL;
        }
    }


    function insert($data)
    {
        $qry = $this->db->insert($this->_table, $data);
        return "1";
    }


    function update($data, $id)
    {
        $this->db->where('MRUSI_KODE', $id);
        $qry = $this->db->update($this->_table, $data);
        return "1";
    }


    function delete($id)
    {
        $this->db->delete($this->_table, array('MRUSI_KODE' => $id));
        return "1";
    }


    public function get_kelompok_ruang()
    {
        $sql_kr = "SELECT MKELRU_KODE, 
                    CASE MKELRU_ISAKTIF
                        WHEN '0' THEN CONCAT(MKELRU_NAMA, ' (nonaktif)')
                        ELSE MKELRU_NAMA END AS MKELRU_NAMA, 
                    MKELRU_ISAKTIF 
                    FROM MST_KELOMPOK_RUANG
                    ORDER BY MKELRU_NAMA ASC";

        return $this->db->query($sql_kr);
    }


    public function get_instalasi_gizi()
    {
        $sql_ig = "SELECT SIGIZI_KODE, 
                    CASE SIGIZI_ISAKTIF 
                        WHEN '0' THEN CONCAT(SIGIZI_NAMA, ' (nonaktif)')
                        ELSE SIGIZI_NAMA END AS SIGIZI_NAMA, 
                    SIGIZI_ISAKTIF
                    FROM SET_INSTALASI_GIZI
                    ORDER BY SIGIZI_NAMA ASC";

        return $this->db->query($sql_ig);
    }
}

