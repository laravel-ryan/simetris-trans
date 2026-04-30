<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_rek_unit_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function get_map_rek_unit() {
        
        $qry = $this->db->query("SELECT 
                MRUNIT_ID, 
                NVL(MRUNIT_OPSI,'1') AS MRUNIT_OPSI, 
                MRUNIT_ISAKTIF, 
                MRU.MST_UNIT_INSTALASI_MINS_KODE, 
                NVL(MRU.MRUNIT_NOURUT,1) AS MRUNIT_NOURUT, 
                MINS_NAMA, 
                MRU.MST_RUANG_MSR_KODE, 
                MSR_NAMA, 
                MRU.MST_REKENING_MREK_KODE, 
                MREK_NOREK, 
                MREK_NAMA_PEMILIK, 
                MBA_NAMA, 
                MRU.MST_UNIT_MSU_KODE,
                TO_CHAR(NVL(MRU.MRUNIT_TGL_AWAL_VA,SYSDATE),'DD-MM-YYYY') AS TGL_AWAL,
                TO_CHAR(NVL(MRU.MRUNIT_TGL_AKHIR_VA,SYSDATE),'DD-MM-YYYY') AS TGL_AKHIR
            FROM MAP_REKENING_UNIT MRU 
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MRU.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE 
            LEFT JOIN MST_RUANG MR ON MRU.MST_RUANG_MSR_KODE = MR.MSR_KODE 
            LEFT JOIN MST_REKENING MREK ON MRU.MST_REKENING_MREK_KODE = MREK.MREK_KODE AND MREK.MREK_ISAKTIF = '1' 
            LEFT JOIN MST_UNIT MU ON MRU.MST_UNIT_MSU_KODE = MU.MSU_KODE 
            LEFT JOIN MST_BANK MB ON MREK.MST_BANK_MBA_KODE = MB.MBA_KODE");
        
        return $qry;
    }

    function get_map_rek_unit_by_id($id) {
        
        $qry = $this->db->query("SELECT 
                MRU.MRUNIT_ID, 
                MRU.MRUNIT_OPSI, 
                MRU.MRUNIT_ISAKTIF, 
                MRU.MST_UNIT_INSTALASI_MINS_KODE, 
                MRU.MRUNIT_NOURUT, 
                MUI.MINS_NAMA, 
                MRU.MST_RUANG_MSR_KODE, 
                MR.MSR_NAMA, 
                MRU.MST_REKENING_MREK_KODE, 
                MREK.MREK_NOREK, 
                MREK.MREK_NAMA_PEMILIK, 
                MB.MBA_NAMA, 
                MRU.MST_UNIT_MSU_KODE,
                TO_CHAR(NVL(MRU.MRUNIT_TGL_AWAL_VA,SYSDATE),'DD-MM-YYYY') AS TGL_AWAL,
                TO_CHAR(NVL(MRU.MRUNIT_TGL_AKHIR_VA,SYSDATE),'DD-MM-YYYY') AS TGL_AKHIR
            FROM MAP_REKENING_UNIT MRU
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MRU.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE
            LEFT JOIN MST_RUANG MR ON MRU.MST_RUANG_MSR_KODE = MR.MSR_KODE
            LEFT JOIN MST_REKENING MREK ON MRU.MST_REKENING_MREK_KODE = MREK.MREK_KODE AND MREK.MREK_ISAKTIF = '1'
            LEFT JOIN MST_UNIT MU ON MRU.MST_UNIT_MSU_KODE = MU.MSU_KODE
            LEFT JOIN MST_BANK MB ON MREK.MST_BANK_MBA_KODE = MB.MBA_KODE
            WHERE MRU.MRUNIT_ID = $id");
        
        return $qry;
    }

    function get_map_rek_unit_by_name($name) {
        $this->db->select('MRUNIT_ID, MRUNIT_OPSI, MRUNIT_ISAKTIF, MAP_REKENING_UNIT.MST_UNIT_INSTALASI_MINS_KODE, MINS_NAMA, MAP_REKENING_UNIT.MST_RUANG_MSR_KODE, MSR_NAMA, MAP_REKENING_UNIT.MST_REKENING_MREK_KODE, MREK_NOREK, MREK_NAMA_PEMILIK, MBA_NAMA, MAP_REKENING_UNIT.MST_UNIT_MSU_KODE');
        $this->db->from('MAP_REKENING_UNIT');
        $this->db->join('MST_UNIT_INSTALASI', 'MAP_REKENING_UNIT.MST_UNIT_INSTALASI_MINS_KODE = MST_UNIT_INSTALASI.MINS_KODE', 'left');
        $this->db->join('MST_RUANG', 'MAP_REKENING_UNIT.MST_RUANG_MSR_KODE = MST_RUANG.MSR_KODE', 'left');
        $this->db->join('MST_REKENING', 'MAP_REKENING_UNIT.MST_REKENING_MREK_KODE = MST_REKENING.MREK_KODE', 'left');
        $this->db->join('MST_UNIT', 'MAP_REKENING_UNIT.MST_UNIT_MSU_KODE = MST_UNIT.MSU_KODE', 'left');
        $this->db->join('MST_BANK', 'MST_REKENING.MST_BANK_MBA_KODE = MST_BANK.MBA_KODE', 'left');
        $this->db->like('lower(MINS_NAMA)', strtolower($name));
        $qry = $this->db->get();
        return $qry;
    }

    function delete($id) {
        $this->db->delete('MAP_REKENING_UNIT', array('MRUNIT_ID' => $id));
        return "1";
    }

    public function getAllRuang() {
        $this->db->select('MSR_KODE, MSR_NAMA');
        $this->db->from('MST_RUANG');
        $this->db->where('MSR_ISAKTIF', '1');
        $qry = $this->db->get();
        return $qry;
    }

    public function getAllRekening() {
        $this->db->select('MREK_KODE, MREK_NOREK, MREK_NAMA_PEMILIK');
        $this->db->from('MST_REKENING');
        $this->db->where('MREK_ISAKTIF', '1');
        $qry = $this->db->get();
        return $qry;
    }

}
