<?php

/**
 * Model for Master Application
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 28-01-2021  Deffi            Initial
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_application_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function get_kode_bank() {
        $this->db->select('MBA_KODE, MBA_NAMA');
        $qry = $this->db->get('MST_BANK');
        return $qry;
    }

    function get_mst_aplikasi() {
        $query = $this->db->query("
            SELECT 
                MA_ID, 
                MA_NAMA, 
                MA_KETERANGAN, 
                MA_KODE_WARNA, 
                MA_NAMA_FOLDER,
                MA_URUTAN,
                MA_SERVER, 
                CASE MST_APPLICATION.MA_JENIS_APLIKASI
                WHEN '1' THEN 'Simetris'
                WHEN '2' THEN 'Simetris Online'
                WHEN '3' THEN 'Simetris Android'
                END AS JENIS_APLIKASI,
                MA_ISAKTIF
            FROM MST_APPLICATION 
            ORDER BY MA_ID
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function get_mst_aplikasi_by_id($id) {
        $query = $this->db->query("
            SELECT 
                MA_ID, 
                MA_NAMA, 
                MA_KETERANGAN, 
                MA_KODE_WARNA, 
                MA_NAMA_FOLDER,
                MA_URUTAN,
                MA_SERVER, 
                MA_JENIS_APLIKASI,
                MA_ISAKTIF
            FROM MST_APPLICATION 
            WHERE MA_ID = '$id'
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function insert($data) {
        try {
            $id = $this->ora_get_sequence('SC_MST_APPLICATION');
            
            $query = $this->db->set('MA_ID', $id);
            $qry = $this->db->insert('MST_APPLICATION', $data);
            autoCreateModulePrivileges();
            if (!$qry || !$query) {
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
            $query = $this->db->where('MA_ID', $id);
            $lastupd = $this->db->set('MA_LASTUPDATE', 'SYSDATE', FALSE);
            $qry = $this->db->update('MST_APPLICATION', $data);
            if (!$qry || !$query || !$lastupd) {
                throw new Exception('error in query');
                return false;
            }
            return $qry;
        } catch (Exception $e) {
            return;
        }
    }

    function delete($id) {
        $this->db->delete('MST_APPLICATION', array('MA_ID' => $id));
        return "1";
    }

}
