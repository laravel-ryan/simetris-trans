<?php

/**
 * Model for Master Virtual Account
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_virtual_account_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function get_kode_bank() {
        $this->db->select('MBA_KODE, MBA_NAMA');
        $qry = $this->db->get('MST_BANK');
        return $qry;
    }

    function get_kode_jenis() {
        $this->db->select('RJVA_KODE, RJVA_NAMA');
        $qry = $this->db->get('REF_JENIS_VIRTUAL_ACCOUNT');
        return $qry;
    }

    function get_mst_virtual_account() {
        $query = $this->db->query("
            SELECT 
                MVA_KETERANGAN_ACCOUNT,
                MST_BANK_MBA_KODE,
                MBA_NAMA,
                MVA_NO,
                MVA_NAMA_ACCOUNT,
                REF_JNS_VA_RJVA_KODE,
                RJVA_NAMA,
                MVA_STATUS_BATAL
            FROM MST_VIRTUAL_ACCOUNT 
            JOIN MST_BANK ON MST_BANK.MBA_KODE = MST_VIRTUAL_ACCOUNT.MST_BANK_MBA_KODE
            JOIN REF_JENIS_VIRTUAL_ACCOUNT ON REF_JENIS_VIRTUAL_ACCOUNT.RJVA_KODE = MST_VIRTUAL_ACCOUNT.REF_JNS_VA_RJVA_KODE
            WHERE MVA_STATUS_BATAL='0'
        ");
        // if ($query->num_rows() > 0) {
        //     return $query->result();
        // } else {
        //     return NULL;
        // }
        return $query;
    }

    function get_mst_virtual_account_by_id($id) {
        $query = $this->db->query("
            SELECT 
                MVA_KETERANGAN_ACCOUNT,
                MST_BANK_MBA_KODE,
                MBA_NAMA,
                MVA_NO,
                MVA_NAMA_ACCOUNT,
                REF_JNS_VA_RJVA_KODE,
                RJVA_NAMA,
                MVA_STATUS_BATAL 
            FROM MST_VIRTUAL_ACCOUNT 
            JOIN MST_BANK ON MST_BANK.MBA_KODE = MST_VIRTUAL_ACCOUNT.MST_BANK_MBA_KODE
            JOIN REF_JENIS_VIRTUAL_ACCOUNT ON REF_JENIS_VIRTUAL_ACCOUNT.RJVA_KODE = MST_VIRTUAL_ACCOUNT.REF_JNS_VA_RJVA_KODE
            WHERE MVA_STATUS_BATAL='0'
            WHERE MVA_NO = '$id'
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function get_mst_virtual_account_by_name($name) {
        $query = $this->db->query("
            SELECT 
                MVA_KETERANGAN_ACCOUNT,
                MST_BANK_MBA_KODE,
                MBA_NAMA,
                MVA_NO,
                MVA_NAMA_ACCOUNT,
                REF_JNS_VA_RJVA_KODE,
                RJVA_NAMA,
                MVA_STATUS_BATAL
            FROM MST_VIRTUAL_ACCOUNT 
            JOIN MST_BANK ON MST_BANK.MBA_KODE = MST_VIRTUAL_ACCOUNT.MST_BANK_MBA_KODE
            JOIN REF_JENIS_VIRTUAL_ACCOUNT ON REF_JENIS_VIRTUAL_ACCOUNT.RJVA_KODE = MST_VIRTUAL_ACCOUNT.REF_JNS_VA_RJVA_KODE
            WHERE MVA_STATUS_BATAL='0'
            WHERE MVA_NAMA_ACCOUNT LIKE '%$name%'
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    // function insert($data) {
    //     try {
    //         $qry = $this->db->insert('MST_VIRTUAL_ACCOUNT', $data);
    //         if (!$qry) {
    //             throw new Exception('error in query');
    //             return false;
    //         }
    //         return $qry;
    //     } catch (Exception $e) {
    //         return;
    //     }
    // }

    // function update($data, $id) {
    //     try {
    //         $this->db->where('MVA_NO', $id);
    //         $qry = $this->db->update('MST_VIRTUAL_ACCOUNT', $data);
    //         if (!$qry) {
    //             throw new Exception('error in query');
    //             return false;
    //         }
    //         return $qry;
    //     } catch (Exception $e) {
    //         return;
    //     }
    // }

    // function delete($id) {
    //     $this->db->delete('MST_VIRTUAL_ACCOUNT', array('MVA_NO' => $id));
    //     return "1";
    // }

    function get_export_master_virtual_account() {
        //$where = ( $keyword ) ? " AND LOWER(MPG_NAMA) LIKE '%" .strtolower($keyword). "%' " : "";
        $query = $this->db->query("
            SELECT
                MVA_KETERANGAN_ACCOUNT,
                MST_BANK_MBA_KODE,
                MBA_NAMA,
                MVA_NO,
                MVA_NAMA_ACCOUNT,
                REF_JNS_VA_RJVA_KODE,
                RJVA_NAMA,
                MVA_STATUS_BATAL
            FROM MST_VIRTUAL_ACCOUNT 
            JOIN MST_BANK ON MST_BANK.MBA_KODE = MST_VIRTUAL_ACCOUNT.MST_BANK_MBA_KODE
            JOIN REF_JENIS_VIRTUAL_ACCOUNT ON REF_JENIS_VIRTUAL_ACCOUNT.RJVA_KODE = MST_VIRTUAL_ACCOUNT.REF_JNS_VA_RJVA_KODE 
            WHERE MVA_STATUS_BATAL='0'
                
        ");
        return $query;
    }

}
