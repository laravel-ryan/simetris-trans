<?php

/**
 *Initial created by: Rati Dian
 *Created on        : 1/28/2021 9:37 AM
 **/

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_modul_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

    function get_mst_modul() {
      $qry = $this->db->query("
            SELECT 
                main.mm_modulid,
                main.mm_nama,
                main.mm_label,
                main.mm_keterangan,
                parent.mm_nama AS mm_parent,
                maid.ma_nama AS mm_ma_id,
                main.mm_isaktif,
                main.mm_action,
                CASE main.mm_isallow_online
                    WHEN '1' THEN 'YA'
                    WHEN '0' THEN 'TIDAK'
                END AS mm_isallow_online,
                CASE main.mm_jenis_aplikasi
                    WHEN '1' THEN 'Simetris'
                    WHEN '2' THEN 'Simetris Online'
                    WHEN '3' THEN 'Simetris Android'
                END AS mm_jenis_aplikasi,
                main.mm_urutan
            FROM mst_modul main
            LEFT JOIN mst_modul parent ON main.mm_parent = parent.mm_modulid
            LEFT JOIN mst_application maid ON main.mm_ma_id = maid.ma_id
        ");

        if($qry->num_rows() > 0) {
            return $qry->result();
        } else {
            return NULL;
        }
    }

    function get_mst_modul_by_id($id) {
        $this->db->select('mm_modulid, 
                           mm_nama, 
                           mm_label, 
                           mm_keterangan, 
                           mm_parent, 
                           mm_ma_id, 
                           mm_isaktif, 
                           mm_action, 
                           mm_jenis_aplikasi,
                           mm_isallow_online,
                           mm_urutan');
        return $this->db->get_where('mst_modul', array('mm_modulid' => $id));
    }

    function get_mst_modul_by_name($name) {
        $this->db->select('mm_modulid, 
                           mm_nama, 
                           mm_label, 
                           mm_keterangan, 
                           mm_parent, 
                           mm_ma_id, 
                           mm_isaktif, 
                           mm_action, 
                           mm_jenis_aplikasi,
                           mm_urutan');
        $this->db->like('lower(mm_nama)', strtolower($name));
        $qry = $this->db->get('mst_modul');
        return $qry;
    }

    function get_mst_application() {
        $qry = $this->db->query("select ma_id, ma_nama, ma_isaktif from mst_application order by ma_nama");

        if($qry->num_rows() > 0) {
            return $qry->result();
        } else {
            return NULL;
        }
    }

    function get_mm_parent() {
//        $qry = $this->db->query("SELECT CASE WHEN  mb.MM_NAMA IS NULL THEN LPAD('- ', 3*LEVEL, '*') || ma.MM_NAMA
//                                ELSE LPAD('- ', 3*LEVEL, '*') || mb.MM_NAMA || ' - ' || ma.MM_NAMA END AS MM_NAMA,
//                                ma.MM_MODULID,
//                                ma.MM_ISAKTIF
//                                FROM MST_MODUL ma
//                                LEFT JOIN MST_MODUL mb ON ma.MM_PARENT = mb.MM_MODULID
//                                WHERE ma.MM_ACTION IS NULL
//                                START WITH ma.MM_PARENT = '0'
//                                CONNECT BY PRIOR ma.MM_MODULID = ma.MM_PARENT
//                                ORDER BY ma.MM_MODULID");
       $qry = $this->db->query("
            WITH RECURSIVE modul_hierarchy AS (
                SELECT 
                    ma.mm_modulid,
                    ma.mm_parent,
                    ma.mm_nama,
                    ma.mm_isaktif,
                    1 AS level
                FROM mst_modul ma
                WHERE ma.mm_parent = '0' AND ma.mm_action IS NULL
                
                UNION ALL
                
                SELECT 
                    m.mm_modulid,
                    m.mm_parent,
                    m.mm_nama,
                    m.mm_isaktif,
                    mh.level + 1
                FROM mst_modul m
                INNER JOIN modul_hierarchy mh ON m.mm_parent = mh.mm_modulid
                WHERE m.mm_action IS NULL
            )
            SELECT 
                repeat('- ', 3 * level) || '*' || mh.mm_nama AS mm_nama,
                mh.mm_modulid,
                mh.mm_isaktif
            FROM modul_hierarchy mh
            ORDER BY mh.mm_modulid;
        ");


        if($qry->num_rows() > 0) {
            return $qry->result();
        } else {
            return NULL;
        }
    }

    function insert($insertid, $data) {
        $dbDebug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $this->db->trans_begin();

        $insert = $this->db->insert('mst_modul', $data);
        if ($insert) {
            auto_create_module_privileges(array("modulid" => $insertid));
        }

        if ($this->db->trans_status() === FALSE) {
            $error = $this->db->error();
            $this->db->trans_rollback();
            $this->db->db_debug = $dbDebug;
            return $error;
        } else {
            $this->db->trans_commit();
            $this->db->db_debug = $dbDebug;
            return "1";
        }
    }

    function update($data, $id) {
        $dbDebug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $this->db->where('mm_modulid', $id);
        $this->db->set('mm_lastupdate', 'CURRENT_TIMESTAMP', FALSE);
        $qry = $this->db->update('mst_modul', $data);
        $error = $qry ? array() : $this->db->error();
        $this->db->db_debug = $dbDebug;
        return $qry ? "1" : $error;
    }

    function delete($id) {
        $dbDebug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $qry = $this->db->delete('mst_modul', array('mm_modulid' => $id));
        $error = $qry ? array() : $this->db->error();
        $this->db->db_debug = $dbDebug;
        return $qry ? "1" : $error;
    }
}

