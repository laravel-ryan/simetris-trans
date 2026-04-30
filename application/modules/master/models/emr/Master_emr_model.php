<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class master_emr_model extends MY_Model {

    protected $_table = "REF_TRANSAKSI_EMR";

    public function __construct() {
        parent::__construct();
        $this->userid = $this->session->userdata('userid');
    }

    public function get_list_transaksi_emr()
    {
        $ls = $this->db->query("SELECT
                a.RTE_KODE,
                a.RTE_NAMA,
                a.RTE_KETERANGAN,
                CASE a.RTE_JENIS_CAKUPAN
                	WHEN '1' THEN 'Per Registrasi'
                	WHEN '2' THEN 'Per Divisi'
                END AS JENIS_CAKUPAN,
                CASE a.RTE_KAT_SOAP
                    WHEN 'S' THEN 'Subyektif'
                    WHEN 'O' THEN 'Obyektif'
                    WHEN 'A' THEN 'Assesment'
                    WHEN 'P' THEN 'Planning'
                END AS KATEGORI_SOAP,
                a.RTE_PARENT,
                b.RTE_NAMA AS PARENT,
                a.RTE_GRUP_WAKTU_PEMERIKSAAN,
                c.RKFH_NAMA AS KATEGORI_FILE_HASIL,
                a.RTE_URUTAN,
                CASE a.RTE_DEFAULT_TAMPIL
                    WHEN '1' THEN 'Tampil'
                    WHEN '0' THEN 'Tidak Tampil'
                END AS DEFAULT_TAMPIL,
                CASE a.RTE_IS_TAMPIL_HISTORI
                    WHEN '1' THEN 'Tampil'
                    WHEN '0' THEN 'Tidak Tampil'
                END AS TAMPIL_HISTORI,
                CASE a.RTE_TIPE
                    WHEN 'T' THEN 'Terminal'
                    WHEN 'N' THEN 'Node'
                END AS TIPE,
                a.RTE_ISAKTIF
                FROM REF_TRANSAKSI_EMR a
                LEFT JOIN REF_TRANSAKSI_EMR b ON a.RTE_PARENT = b.RTE_KODE
                LEFT JOIN REF_KATEGORI_FILE_HASIL c ON c.RKFH_KODE = a.REF_KAT_FILE_HASIL_RKFH_KODE
                ORDER BY a.RTE_LASTUPDATE DESC");

        if ($ls->num_rows() > 0) {
            return $ls->result();
        } else {
            return NULL;
        }
    }

    function get_transaksi_emr_by_id($id) {
        $tran = $this->db->query("SELECT
                a.RTE_KODE,
                a.RTE_NAMA,
                a.RTE_KETERANGAN,
                a.RTE_JENIS_CAKUPAN,
                a.RTE_KAT_SOAP,
                a.RTE_PARENT,
                a.RTE_GRUP_WAKTU_PEMERIKSAAN,
                a.REF_KAT_FILE_HASIL_RKFH_KODE,
                a.RTE_URUTAN,
                a.RTE_DEFAULT_TAMPIL,
                a.RTE_IS_TAMPIL_HISTORI,
                a.RTE_TIPE,
                a.RTE_ISAKTIF
                FROM REF_TRANSAKSI_EMR a
                WHERE a.RTE_KODE = '$id'");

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

    public function create_ref_emr($newRefTran) {
        $result = array(
            'idRef' => NULL,
            'status' => 0,
            'msg' => ''
        );
        $idRef = $this->ora_get_sequence('SC_REF_TRANSAKSI_EMR');

        $this->db->set('RTE_KODE', $idRef);
        $this->db->insert($this->_table, $newRefTran);

        $result['idRef'] = $idRef;
        $result['status'] = 1;
        $result['msg'] = 'Proses simpan berhasil';

        return $result;
    }

    public function update_ref_emr($idRef, $newRefTran) {
        $result = array(
            'idRef' => NULL,
            'status' => 0,
            'msg' => ''
        );

        $this->db->set('RTE_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->where('RTE_KODE', $idRef);
        $this->db->update($this->_table, $newRefTran);

        $result['idRef'] = $idRef;
        $result['status'] = 1;
        $result['msg'] = 'Proses update berhasil';

        return $result;
    }
}

