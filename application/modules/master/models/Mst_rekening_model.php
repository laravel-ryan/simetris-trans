<?php

/**
 * Model for Master Rekening
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 27-03-2014  -                Initial
 * 19-05-2016   Tri Adi         Penambahan kolom jenis rekening
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_rekening_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function get_kode_bank() {
        $this->db->select('MBA_KODE, MBA_NAMA');
        $qry = $this->db->get('MST_BANK');
        return $qry;
    }

    function get_mst_rekening() {
        $query = $this->db->query("
            SELECT 
                MREK_KODE, 
                MREK_NOREK, 
                MREK_NAMA_PEMILIK, 
                MREK_ALAMAT, 
                MREK_ISAKTIF, 
                MST_BANK_MBA_KODE, 
                MBA_NAMA,
                NVL(MREK_STATUS_REK, '".STATUS_REK_ALL."') AS MREK_STATUS_REK, 
                NVL(MREK_JENIS_REK, '3') AS MREK_JENIS_REK 
            FROM MST_REKENING 
            JOIN MST_BANK ON MST_REKENING.MST_BANK_MBA_KODE = MST_BANK.MBA_KODE
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function get_mst_rekening_by_id($id) {
        $query = $this->db->query("
            SELECT 
                MREK_KODE, 
                MREK_NOREK, 
                MREK_NAMA_PEMILIK, 
                MREK_ALAMAT, 
                MREK_ISAKTIF, 
                MST_BANK_MBA_KODE, 
                MBA_NAMA,
                NVL(MREK_STATUS_REK, '".STATUS_REK_ALL."') AS MREK_STATUS_REK, 
                NVL(MREK_JENIS_REK, '".JENIS_REK_ALL."') AS MREK_JENIS_REK 
            FROM MST_REKENING 
            JOIN MST_BANK ON MST_REKENING.MST_BANK_MBA_KODE = MST_BANK.MBA_KODE
            WHERE MREK_KODE = '$id'
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function get_mst_rekening_by_name($name) {
        $query = $this->db->query("
            SELECT 
                MREK_KODE, 
                MREK_NOREK, 
                MREK_NAMA_PEMILIK, 
                MREK_ALAMAT, 
                MREK_ISAKTIF, 
                MST_BANK_MBA_KODE, 
                MBA_NAMA,
                NVL(MREK_STATUS_REK, '".STATUS_REK_ALL."') AS MREK_STATUS_REK, 
                NVL(MREK_JENIS_REK, '".JENIS_REK_ALL."') AS MREK_JENIS_REK 
            FROM MST_REKENING 
            JOIN MST_BANK ON MST_REKENING.MST_BANK_MBA_KODE = MST_BANK.MBA_KODE
            WHERE MREK_NOREK LIKE '%$name%'
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function insert($data) {
        try {
            $qry = $this->db->insert('MST_REKENING', $data);
            if (!$qry) {
                throw new Exception('error in query');
                return false;
            }
            return $qry;
        } catch (Exception $e) {
            return;
        }
    }

    function update($data, $id) {
        try {
            $this->db->where('MREK_KODE', $id);
            $qry = $this->db->update('MST_REKENING', $data);
            if (!$qry) {
                throw new Exception('error in query');
                return false;
            }
            return $qry;
        } catch (Exception $e) {
            return;
        }
    }

    function delete($id) {
        $this->db->delete('MST_REKENING', array('MREK_KODE' => $id));
        return "1";
    }

}
