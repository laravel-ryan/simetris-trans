<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_verifikator_lab_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    function insert($data) {
        try {
            $this->db->set('MVLAB_TANGGAL', "TO_DATE('".$data['MVLAB_TANGGAL']."','DD-MM-YYYY')", FALSE);
            unset($data['MVLAB_TANGGAL']);
            $qry = $this->db->insert('MST_VERIFIKATOR_LAB', $data);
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
            $this->db->set('MVLAB_TANGGAL', "TO_DATE('".$data['MVLAB_TANGGAL']."','DD-MM-YYYY')", FALSE);
            unset($data['MVLAB_TANGGAL']);
            $this->db->where('MVLAB_KODE', $id);
            $qry = $this->db->update('MST_VERIFIKATOR_LAB', $data); 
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
        $this->db->delete('MST_VERIFIKATOR_LAB', array('MVLAB_KODE' => $id)); 
		return "1";
    }
    function delete_dokter_bulan($kode,$tahun,$bulan) {
        $query = $this->db->query("
            DELETE FROM MST_VERIFIKATOR_LAB
            WHERE MST_PEGAWAI_MPG_KODE = $kode
            AND to_char(MVLAB_TANGGAL,'yyyy') = $tahun
            AND to_char(MVLAB_TANGGAL,'mm') = $bulan
            ");
        //return query;
        return "1";
    }
    function cari_nama_pegawai_by_id($id) {
        $this->db->select('MPG_NAMA as namapegawai');
        $this->db->from('MST_PEGAWAI');
        $this->db->where('MPG_KODE', $id);
        $qry = $this->db->get();
        $nama = $qry->row()->namapegawai;
        return $nama;
    }
    function cari_nama_pegawai_by_kode($kode) {
        $this->db->select('MVLAB_NAMA_PEGAWAI as namapegawai');
        $this->db->from('MST_VERIFIKATOR_LAB');
        $this->db->where('MVLAB_KODE', $kode);
        $qry = $this->db->get();
        $nama = $qry->row()->namapegawai;
        return $nama;
    }
    function cari_kode_by_nama_tanggal($tanggal, $nama) {
        $query = $this->db->query("
            SELECT MVLAB_KODE AS kode
            FROM MST_VERIFIKATOR_LAB
            WHERE to_char(MVLAB_TANGGAL,'dd-MM-yyyy')='$tanggal'
            AND MVLAB_NAMA_PEGAWAI = '$nama'
            ");
        $ret = $query->row()->KODE;
        return $ret; 
    }
    function get_mst_verifikator_lab_by_id($id) {
        $this->db->select('MST_VERIFIKATOR_LAB.MVLAB_KODE, MST_VERIFIKATOR_LAB.MST_UNIT_INS_MINS_KODE, MST_UNIT_INSTALASI.MINS_NAMA, MST_VERIFIKATOR_LAB.MVLAB_STATUS, MST_VERIFIKATOR_LAB.REF_JNS_LABKLIN_RJLK_KODE, REF_JENIS_LAB_KLINIK.RJLK_NAMA, MST_VERIFIKATOR_LAB.MST_PEGAWAI_MPG_KODE, MST_PEGAWAI.MPG_NAMA, MST_VERIFIKATOR_LAB.MVLAB_TANGGAL, MST_VERIFIKATOR_LAB.MVLAB_IS_AKTIF');
        $this->db->select("TO_CHAR(MVLAB_TANGGAL,'DD-MM-YYYY') AS TGL", FALSE);
        $this->db->from('MST_VERIFIKATOR_LAB');
        $this->db->join('MST_UNIT_INSTALASI','MST_VERIFIKATOR_LAB.MST_UNIT_INS_MINS_KODE = MST_UNIT_INSTALASI.MINS_KODE','left');
        $this->db->join('REF_JENIS_LAB_KLINIK','MST_VERIFIKATOR_LAB.REF_JNS_LABKLIN_RJLK_KODE = REF_JENIS_LAB_KLINIK.RJLK_KODE','left');
        $this->db->join('MST_PEGAWAI','MST_VERIFIKATOR_LAB.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE','left');
        $this->db->where('MVLAB_KODE', $id);
        $qry = $this->db->get();
        return $qry;
    }
    function get_mst_verifikator_lab_by_name($name) {
        $this->db->select('MST_VERIFIKATOR_LAB.MVLAB_KODE, MST_VERIFIKATOR_LAB.MST_UNIT_INS_MINS_KODE, MST_UNIT_INSTALASI.MINS_NAMA, MST_VERIFIKATOR_LAB.MVLAB_STATUS, MST_VERIFIKATOR_LAB.REF_JNS_LABKLIN_RJLK_KODE, REF_JENIS_LAB_KLINIK.RJLK_NAMA, MST_VERIFIKATOR_LAB.MST_PEGAWAI_MPG_KODE, MST_PEGAWAI.MPG_NAMA, MST_VERIFIKATOR_LAB.MVLAB_TANGGAL, MST_VERIFIKATOR_LAB.MVLAB_IS_AKTIF');
        $this->db->select("TO_CHAR(MVLAB_TANGGAL,'DD-MM-YYYY') AS TGL", FALSE);
        $this->db->from('MST_VERIFIKATOR_LAB');
        $this->db->join('MST_UNIT_INSTALASI','MST_VERIFIKATOR_LAB.MST_UNIT_INS_MINS_KODE = MST_UNIT_INSTALASI.MINS_KODE','left');
        $this->db->join('REF_JENIS_LAB_KLINIK','MST_VERIFIKATOR_LAB.REF_JNS_LABKLIN_RJLK_KODE = REF_JENIS_LAB_KLINIK.RJLK_KODE','left');
        $this->db->join('MST_PEGAWAI','MST_VERIFIKATOR_LAB.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE','left');
        $this->db->where("NOT(MST_UNIT_INS_MINS_KODE like '0403')");
        $this->db->like('lower(MST_UNIT_INSTALASI.MINS_NAMA)', strtolower($name));
        $qry = $this->db->get();
        return $qry;
    }
    function get_mst_verifikator_lab() {
        $this->db->select('MST_VERIFIKATOR_LAB.MVLAB_KODE, MST_VERIFIKATOR_LAB.MST_UNIT_INS_MINS_KODE, MST_UNIT_INSTALASI.MINS_NAMA, MST_VERIFIKATOR_LAB.MVLAB_STATUS, MST_VERIFIKATOR_LAB.REF_JNS_LABKLIN_RJLK_KODE, REF_JENIS_LAB_KLINIK.RJLK_NAMA, MST_VERIFIKATOR_LAB.MST_PEGAWAI_MPG_KODE, MST_PEGAWAI.MPG_NAMA, MST_VERIFIKATOR_LAB.MVLAB_TANGGAL, MST_VERIFIKATOR_LAB.MVLAB_IS_AKTIF');
        $this->db->select("TO_CHAR(MVLAB_TANGGAL,'DD-MM-YYYY') AS TGL", FALSE);
        $this->db->from('MST_VERIFIKATOR_LAB');
        $this->db->join('MST_UNIT_INSTALASI','MST_VERIFIKATOR_LAB.MST_UNIT_INS_MINS_KODE = MST_UNIT_INSTALASI.MINS_KODE','left');
        $this->db->join('REF_JENIS_LAB_KLINIK','MST_VERIFIKATOR_LAB.REF_JNS_LABKLIN_RJLK_KODE = REF_JENIS_LAB_KLINIK.RJLK_KODE','left');
        $this->db->join('MST_PEGAWAI','MST_VERIFIKATOR_LAB.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE','left');
        $this->db->where("NOT(MST_UNIT_INS_MINS_KODE like '0403')");
        $this->db->order_by('to_number(MVLAB_KODE)','desc');
        $qry = $this->db->get();
        return $qry;
    }
    function get_mst_verifikator_lab2() {
        $query = $this->db->query("
            SELECT * FROM
            (
            SELECT TO_CHAR(MVLAB_TANGGAL,'DD-MM-YYYY') AS TGL, MVLAB_TANGGAL, REF_JNS_LABKLIN_RJLK_KODE, MVLAB_NAMA_PEGAWAI
            FROM MST_VERIFIKATOR_LAB
            )
            pivot
            (
            max(MVLAB_NAMA_PEGAWAI)
            FOR REF_JNS_LABKLIN_RJLK_KODE IN (1, 2, 3, 4, 5)
            )
            WHERE MVLAB_TANGGAL IS NOT NULL
            ORDER BY MVLAB_TANGGAL DESC
            ");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return NULL;
        }
    }
    function get_nama_lab() {
        $this->db->select('RJLK_NAMA');
        $this->db->from('REF_JENIS_LAB_KLINIK');
        $this->db->where("RJLK_KODE <= 5");
        $this->db->order_by('RJLK_KODE','ASC');
        $qry = $this->db->get();
        return $qry;
    }
    function get_last_kode() { 
        $this->db->select('CAST(MAX(CAST(MVLAB_KODE AS INTEGER))+1 AS VARCHAR(10)) AS KODE ');
        $this->db->from('MST_VERIFIKATOR_LAB');  
        $this->db->where("REGEXP_LIKE (MVLAB_KODE, '^[0-9]+$')"); 
        $qry = $this->db->get();
        $ret = $qry->row()->KODE;
        return $ret; 
    }
    function get_last_add_lab() {
        $query = $this->db->query("
            SELECT MST_PEGAWAI_MPG_KODE AS KODEDOKTER, to_char(MVLAB_TANGGAL,'yyyy') AS TAHUN, to_char(MVLAB_TANGGAL,'mm') AS BULAN
            FROM MST_VERIFIKATOR_LAB
            WHERE MVLAB_KODE=
            (SELECT max(to_number(MVLAB_KODE)) AS KODE
            FROM MST_VERIFIKATOR_LAB
            WHERE MST_UNIT_INS_MINS_KODE='0403')
            ");
        return $query;
    }
    function get_tanggal_by_kodename_kodelab($kodenama, $kodelab, $tahun, $bulan) {
        $query = $this->db->query("
            SELECT MVLAB_KODE AS KODE, to_number(to_char(MVLAB_TANGGAL,'DD')) AS TANGGAL, MVLAB_IS_AKTIF AS AKTIF, MVLAB_STATUS AS VERIFIKATOR
            FROM MST_VERIFIKATOR_LAB
            WHERE MST_PEGAWAI_MPG_KODE = '$kodenama'
            AND REF_JNS_LABKLIN_RJLK_KODE = $kodelab
            AND to_char(MVLAB_TANGGAL,'yyyy') = $tahun
            AND to_char(MVLAB_TANGGAL,'mm') = $bulan
            ");
        return $query;
    }
    function get_all_instalasi() {
        $query = $this->db->query("
            SELECT MINS_KODE, MINS_NAMA
            FROM MST_UNIT_INSTALASI
            WHERE MINS_KODE LIKE '0404%' OR MINS_KODE LIKE '0407%'
            ");
        return $query;
    }
    function get_all_sub_lab() {
        $query = $this->db->query("
            SELECT MINS_KODE, MINS_NAMA
            FROM MST_UNIT_INSTALASI
            WHERE MINS_KODE LIKE '0403%'
            AND NOT (MINS_KODE ='0403')
            ");
        return $query;
    }
    function get_all_jenis_lab() {
        $this->db->select('RJLK_KODE, RJLK_NAMA');
        $qry = $this->db->get('REF_JENIS_LAB_KLINIK');
        return $qry;
    }
    function get_all_nama_pegawai() {
        $this->db->select('MPG_KODE, MPG_HANDKEY, MPG_NAMA');
        $qry = $this->db->get('MST_PEGAWAI');
        return $qry;
    }
    function get_all_nama_pegawai_lab() {
        $query = $this->db->query("
            SELECT DISTINCT MST_PEGAWAI.MPG_KODE, MST_PEGAWAI.MPG_NAMA
            FROM MST_VERIFIKATOR_LAB
            LEFT JOIN MST_PEGAWAI ON  MST_VERIFIKATOR_LAB.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE
            WHERE MST_UNIT_INS_MINS_KODE LIKE '0403%'
            AND to_char(MVLAB_TANGGAL,'yyyy') = to_char(sysdate,'yyyy')
            AND to_char(MVLAB_TANGGAL,'mm') = to_char(sysdate,'mm')
            AND MST_PEGAWAI_MPG_KODE IS NOT NULL
            ");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return NULL;
        }
    }
    function get_nama_dokter($kodeinstalasi, $tahun, $bulan) {
        $query = $this->db->query("
            SELECT DISTINCT MST_PEGAWAI.MPG_KODE AS KODE, MST_PEGAWAI.MPG_GELAR_DEPAN||' '||MST_PEGAWAI.MPG_NAMA||' '||MST_PEGAWAI.MPG_GELAR_BELAKANG AS NAMA
            FROM MST_VERIFIKATOR_LAB
            LEFT JOIN MST_PEGAWAI ON  MST_VERIFIKATOR_LAB.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE
            WHERE MST_UNIT_INS_MINS_KODE LIKE '0403%'
            AND to_char(MVLAB_TANGGAL,'yyyy') = $tahun
            AND to_char(MVLAB_TANGGAL,'mm') = $bulan
            AND MST_PEGAWAI_MPG_KODE IS NOT NULL
            ");
        return $query;
    }
}
