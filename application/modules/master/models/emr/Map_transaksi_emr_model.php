<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_transaksi_emr_model extends MY_Model {

    protected $_table = "MAP_TRANSAKSI_EMR";

    public function __construct() {
        parent::__construct();
        $this->userid = $this->session->userdata('userid');
    }

    public function get_list_mapping_transaksi_emr()
    {
        $query = $this->db->query("
            SELECT
            MTE_KODE,
            RJPLY_NAMA,
            MINS_NAMA,
            RTE_NAMA, 
            MKEMR_LABEL,
            CASE
                WHEN MAP_TRANSAKSI_EMR.MST_KAT_EMR_MKEMR_KODE IS NULL AND MAP_TRANSAKSI_EMR.MTE_FILE_NAME IS NOT NULL THEN 'Tidak Dinamis'
                WHEN MAP_TRANSAKSI_EMR.MST_KAT_EMR_MKEMR_KODE IS NOT NULL AND MAP_TRANSAKSI_EMR.MTE_FILE_NAME IS NULL THEN 'Dinamis'
                WHEN MAP_TRANSAKSI_EMR.MST_KAT_EMR_MKEMR_KODE IS NULL AND MAP_TRANSAKSI_EMR.MTE_FILE_NAME IS NULL THEN NULL
                WHEN MAP_TRANSAKSI_EMR.MST_KAT_EMR_MKEMR_KODE IS NOT NULL AND MAP_TRANSAKSI_EMR.MTE_FILE_NAME IS NOT NULL THEN 'Tidak Dinamis'
            END AS FORM_DINAMIS,
            MTE_FILE_NAME,
            MDPLY_NAMA,
            MTE_FILE_NAME_VIEW,
            MM_NAMA,
            MTE_IS_REQUIRED,
            MTE_ISAKTIF
            FROM MAP_TRANSAKSI_EMR
            LEFT JOIN REF_JENIS_PELAYANAN ON MAP_TRANSAKSI_EMR.REF_JENIS_PELAYANAN_RJPLY_KODE = REF_JENIS_PELAYANAN.RJPLY_KODE
            LEFT JOIN MST_UNIT_INSTALASI ON MAP_TRANSAKSI_EMR.MST_UNIT_INSTALASI_MINS_KODE = MST_UNIT_INSTALASI.MINS_KODE
            LEFT JOIN REF_TRANSAKSI_EMR ON MAP_TRANSAKSI_EMR.REF_TRANS_EMR_RTE_KODE = REF_TRANSAKSI_EMR.RTE_KODE
            LEFT JOIN MST_KATEGORI_EMR ON MAP_TRANSAKSI_EMR.MST_KAT_EMR_MKEMR_KODE = MST_KATEGORI_EMR.MKEMR_KODE
            LEFT JOIN MST_DIVISI_PELAYANAN ON MAP_TRANSAKSI_EMR.MST_DIV_PLY_MDPLY_KODE = MST_DIVISI_PELAYANAN.MDPLY_KODE
            LEFT JOIN MST_MODUL ON MAP_TRANSAKSI_EMR.MST_MODUL_MM_ID = MST_MODUL.MM_MODULID
            ORDER BY MAP_TRANSAKSI_EMR.MTE_KODE ASC
        ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function get_list_jenis_pelayanan() {

        $query = $this->db->query("
            SELECT
            RJPLY_KODE,
            RJPLY_NAMA
            FROM REF_JENIS_PELAYANAN
            ORDER BY RJPLY_NAMA
         ");

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function get_list_instalasi() {

        $query = $this->db->query("
            SELECT
            MINS_KODE,
            MINS_NAMA
            FROM MST_UNIT_INSTALASI
            ORDER BY MINS_KODE
         ");

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function get_list_instalasi_by_jenis_pelayanan($idJenisPelayanan) {

        $query = $this->db->query("
            SELECT
            MINS_KODE,
            MINS_NAMA
            FROM MST_UNIT_INSTALASI
            WHERE SUBSTR(MINS_KODE, 1, 2) = $idJenisPelayanan
            ORDER BY MINS_KODE
         ");

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function get_list_transaksiEMR() {

        $query = $this->db->query("
            SELECT
            RTE_KODE,
            RTE_NAMA
            FROM REF_TRANSAKSI_EMR
            ORDER BY RTE_NAMA
         ");

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function get_list_kategoriEMR() {

        $query = $this->db->query("
            SELECT 
            A.MKEMR_KODE AS PARENT, 
            A.MKEMR_PARENT, 
            B.MKEMR_KODE AS CHILD, 
            B.MKEMR_LABEL
            FROM MST_KATEGORI_EMR A
            LEFT JOIN MST_KATEGORI_EMR B ON  (A.MKEMR_KODE =B.MKEMR_PARENT OR (B.MKEMR_KODE=A.MKEMR_KODE AND A.MKEMR_PARENT IS NULL))
            WHERE B.MKEMR_LABEL IS NOT NULL
            ORDER BY A.MKEMR_KODE, B.MKEMR_KODE
         ");

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function get_list_divisi() {

        $query = $this->db->query("
            SELECT
            MDPLY_KODE,
            MST_UNIT_INS_MINS_KODE,
            MDPLY_NAMA
            FROM MST_DIVISI_PELAYANAN
            ORDER BY MDPLY_NAMA
         ");

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }
    
    function get_list_divisi_by_instalasi ($idInstalasi, $huruf) {

        $query = $this->db->query("
            SELECT
            MDPLY_KODE,
            MST_UNIT_INS_MINS_KODE,
            MDPLY_NAMA
            FROM MST_DIVISI_PELAYANAN
            WHERE SUBSTR(MST_UNIT_INS_MINS_KODE, 1, $huruf) = $idInstalasi
            ORDER BY MST_UNIT_INS_MINS_KODE, MDPLY_NAMA
         ");

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function get_list_modul() {

        $query = $this->db->query("
            SELECT
            MM_MODULID,
            MM_NAMA
            FROM MST_MODUL
            ORDER BY MM_NAMA
         ");

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function get_mapping_transaksi_emr_by_id($id) {
        $tran = $this->db->query("
            SELECT
            MTE_KODE,
            REF_JENIS_PELAYANAN_RJPLY_KODE,
            RJPLY_NAMA,
            MST_UNIT_INSTALASI_MINS_KODE,
            MINS_NAMA,
            REF_TRANS_EMR_RTE_KODE,
            RTE_NAMA,
            MST_KAT_EMR_MKEMR_KODE,
            MKEMR_LABEL,
            MTE_FILE_NAME,
            MST_DIV_PLY_MDPLY_KODE,
            MDPLY_NAMA,
            MTE_FILE_NAME_VIEW,
            MST_MODUL_MM_ID,
            MM_NAMA,
            MTE_IS_REQUIRED,
            MTE_ISAKTIF
            FROM MAP_TRANSAKSI_EMR
            LEFT JOIN REF_JENIS_PELAYANAN ON MAP_TRANSAKSI_EMR.REF_JENIS_PELAYANAN_RJPLY_KODE = REF_JENIS_PELAYANAN.RJPLY_KODE
            LEFT JOIN MST_UNIT_INSTALASI ON MAP_TRANSAKSI_EMR.MST_UNIT_INSTALASI_MINS_KODE = MST_UNIT_INSTALASI.MINS_KODE
            LEFT JOIN REF_TRANSAKSI_EMR ON MAP_TRANSAKSI_EMR.REF_TRANS_EMR_RTE_KODE = REF_TRANSAKSI_EMR.RTE_KODE
            LEFT JOIN MST_KATEGORI_EMR ON MAP_TRANSAKSI_EMR.MST_KAT_EMR_MKEMR_KODE = MST_KATEGORI_EMR.MKEMR_KODE
            LEFT JOIN MST_DIVISI_PELAYANAN ON MAP_TRANSAKSI_EMR.MST_DIV_PLY_MDPLY_KODE = MST_DIVISI_PELAYANAN.MDPLY_KODE
            LEFT JOIN MST_MODUL ON MAP_TRANSAKSI_EMR.MST_MODUL_MM_ID = MST_MODUL.MM_MODULID
            WHERE MTE_KODE = '$id'
            ");

        if ($tran->num_rows() > 0) {
            return $tran->result();
        } else {
            return NULL;
        }
    }

    function get_list_parent() {

        $lp = $this->db->query("SELECT
                a.RTE_KODE,
                a.RTE_NAMA
                FROM REF_TRANSAKSI_EMR a
                WHERE a.RTE_PARENT = '0'
                ORDER BY a.RTE_NAMA");

        if ($lp->num_rows() > 0) {
            return $lp->result();
        } else {
            return NULL;
        }
    }

    public function create_map_emr($newMapTran) {
        $result = array(
            'idMap' => NULL,
            'status' => 0,
            'msg' => ''
        );
        $idMap = $this->ora_get_sequence('SC_MAP_TRANSAKSI_EMR');

        $this->db->set('MTE_KODE', $idMap);
        $this->db->insert($this->_table, $newMapTran);
        
        $result['idMap'] = $idMap;
        $result['status'] = 1;
        $result['msg'] = 'Proses simpan berhasil';
        
        return $result;
    }

    public function update_map_emr($idMap, $newMapTran) {
        $result = array(
            'idMap' => NULL,
            'status' => 0,
            'msg' => ''
        );

        $status = TRUE;
        $this->db->set('MTE_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->where('MTE_KODE', $idMap);
        $this->db->update($this->_table, $newMapTran);
        
        $result['idMap'] = $idMap;
        $result['status'] = 1;
        $result['msg'] = 'Proses simpan berhasil';
    
        return $result;
    }
}

