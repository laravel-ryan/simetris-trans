<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_kmr_rawat_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function get_kamarrawat() {
        $this->db->select('MKRWT_KODE, MKRWT_NAMA, MKRWT_ISAKTIF, REF_KELAS_RLKS_KODE, RKLS_NAMA, MST_RUANG_MSR_KODE, MSR_NAMA, REF_STATUS_INAKTIF_RSIN_KODE, RSIN_NAMA, MKRWT_GENDER, RCB_NAMA');
        $this->db->from('MST_KAMAR_RAWAT');
        $this->db->join('REF_KELAS', 'MST_KAMAR_RAWAT.REF_KELAS_RLKS_KODE = REF_KELAS.RKLS_KODE', 'left');
        $this->db->join('MST_RUANG', 'MST_KAMAR_RAWAT.MST_RUANG_MSR_KODE = MST_RUANG.MSR_KODE', 'left');
        $this->db->join('REF_STATUS_INAKTIF', 'MST_KAMAR_RAWAT.REF_STATUS_INAKTIF_RSIN_KODE = REF_STATUS_INAKTIF.RSIN_KODE', 'left');
        $this->db->join('REF_CARA_BAYAR', 'MST_KAMAR_RAWAT.REF_CR_BYR_RCB_KODE_KLS_LAIN = REF_CARA_BAYAR.RCB_KODE', 'left');
        $qry = $this->db->get();
        return $qry;
    }

    function get_kamarrawat_by_id($id) {
        $this->db->select('MKRWT_KODE, MKRWT_NAMA, MKRWT_ISAKTIF, REF_KELAS_RLKS_KODE, RKLS_NAMA, MST_RUANG_MSR_KODE, MSR_NAMA, REF_STATUS_INAKTIF_RSIN_KODE, RSIN_NAMA, MKRWT_GENDER, REF_CR_BYR_RCB_KODE_KLS_LAIN, RCB_NAMA');
        $this->db->from('MST_KAMAR_RAWAT');
        $this->db->join('REF_KELAS', 'MST_KAMAR_RAWAT.REF_KELAS_RLKS_KODE = REF_KELAS.RKLS_KODE', 'left');
        $this->db->join('MST_RUANG', 'MST_KAMAR_RAWAT.MST_RUANG_MSR_KODE = MST_RUANG.MSR_KODE', 'left');
        $this->db->join('REF_STATUS_INAKTIF', 'MST_KAMAR_RAWAT.REF_STATUS_INAKTIF_RSIN_KODE = REF_STATUS_INAKTIF.RSIN_KODE', 'left');
        $this->db->join('REF_CARA_BAYAR', 'MST_KAMAR_RAWAT.REF_CR_BYR_RCB_KODE_KLS_LAIN = REF_CARA_BAYAR.RCB_KODE', 'left');
        $this->db->where('MST_KAMAR_RAWAT.MKRWT_KODE', $id);
        $qry = $this->db->get();
        return $qry;
    }

    function get_kamarrawat_by_name($name) {
        $this->db->select('MKRWT_KODE, MKRWT_NAMA, MKRWT_ISAKTIF, REF_KELAS_RLKS_KODE, RKLS_NAMA, MST_RUANG_MSR_KODE, MSR_NAMA, REF_STATUS_INAKTIF_RSIN_KODE, RSIN_NAMA, MKRWT_GENDER, RCB_NAMA');
        $this->db->from('MST_KAMAR_RAWAT');
        $this->db->join('REF_KELAS', 'MST_KAMAR_RAWAT.REF_KELAS_RLKS_KODE = REF_KELAS.RKLS_KODE', 'left');
        $this->db->join('MST_RUANG', 'MST_KAMAR_RAWAT.MST_RUANG_MSR_KODE = MST_RUANG.MSR_KODE', 'left');
        $this->db->join('REF_STATUS_INAKTIF', 'MST_KAMAR_RAWAT.REF_STATUS_INAKTIF_RSIN_KODE = REF_STATUS_INAKTIF.RSIN_KODE', 'left');
        $this->db->join('REF_CARA_BAYAR', 'MST_KAMAR_RAWAT.REF_CR_BYR_RCB_KODE_KLS_LAIN = REF_CARA_BAYAR.RCB_KODE', 'left');
        $this->db->like('lower(MST_KAMAR_RAWAT.MKRWT_NAMA)', strtolower($name));
        $qry = $this->db->get();
        return $qry;
    }

    public function getAllRefKelas() {
        $this->db->select('RKLS_KODE, RKLS_NAMA');
        $this->db->from('REF_KELAS');
        $this->db->order_by("RKLS_NAMA", "asc");
        $this->db->where("RKLS_ISAKTIF", "1");
        $qry = $this->db->get();
        return $qry;
    }

    public function getAllRefRuang() {
        $this->db->select('MSR_KODE, MSR_NAMA');
        $this->db->from('MST_RUANG');
        $this->db->order_by("MSR_NAMA", "asc");
        $this->db->where("MSR_ISAKTIF", "1");
        $qry = $this->db->get();
        return $qry;
    }

    public function getAllRefStatusInAktif() {
        $this->db->select('RSIN_KODE, RSIN_NAMA');
        $this->db->from('REF_STATUS_INAKTIF');
        $this->db->order_by("RSIN_NAMA", "asc");
        $qry = $this->db->get();
        return $qry;
    }

    public function loadDataRefCaraBayar($param = array()) {
        $where = "";

        if (!empty($param['kode_parent'])) {
            $where .= " AND RCB.RCB_PARENT = '" . $param['kode_parent'] . "' ";
        }

        if (!empty($param['kode_level'])) {
            $where .= " AND RCB.RCB_LEVEL = '" . $param['kode_level'] . "' ";
        }

        $query = $this->db->query("
            SELECT RCB.RCB_KODE AS KODE_CARA_BAYAR
                    ,RCB.RCB_NAMA AS NAMA_CARA_BAYAR
                    ,RCB.RCB_PARENT AS KODE_PARENT_CARA_BAYAR
                    ,RCB.RCB_LEVEL AS KODE_LEVEL_CARA_BAYAR
            FROM REF_CARA_BAYAR RCB
            WHERE NVL(RCB.RCB_ISAKTIF, 0) = 1 " . $where . "
            ORDER BY RCB.RCB_NAMA ASC
        ");

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    // php7: perubahan nama fungsi save -> save_data
    public function save_data($data = array()) {
        $data_result = $this->db->query("SELECT * FROM MST_KAMAR_RAWAT WHERE MKRWT_KODE = '" . $data['MKRWT_KODE'] . "' ");
        if ($data_result->num_rows() > 0) {
            $this->db->where('MKRWT_KODE', $data['MKRWT_KODE']);
            $this->db->update('MST_KAMAR_RAWAT', $data);
        } else {
            $this->db->insert('MST_KAMAR_RAWAT', $data);
        }
        if ($this->db->affected_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    function delete($param) {
        $query = $this->db->delete('MST_KAMAR_RAWAT', array('MKRWT_KODE' => $param['kode_kamar']));
        return $query;
    }

    public function getAllMultiSMF() {
        $this->db->select('MSMF_KODE, MSMF_NAMA');
        $this->db->from('MST_SMF');
        $this->db->order_by("MSMF_NAMA", "asc");
        $this->db->where("MSMF_ISAKTIF", "1");
        $qry = $this->db->get();
        return $qry;
    }

}
