<?php

/**
 * @author Esa Dwi Suryanta 
 * @since 7/24/2014
 * @return type
 */
class mst_jadwal_kamar_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    public function loadDataRuang($param = array()) {
        $where = "";
        $clause = array();

        if (!empty($param['kode_fungsi_ruang'])) {
            $clause[] = " REF_FUNGSI_RUANG_RFR_KODE IN ('" . implode("','", $param['kode_fungsi_ruang']) . "') ";
        }

        $where .= " AND (" . implode(" OR ", $clause) . ')';

        $query = $this->db->query("
            SELECT MSR_KODE AS KODE
                    ,MSR_NAMA AS NAMA
            FROM MST_RUANG
            WHERE MSR_ISAKTIF = '1' 
            " . $where . "
            ORDER BY MST_UNIT_INSTALASI_MINS_KODE ASC
        ");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function loadDataHari($param = array()) {
        $clause = array();
        $where = "";

        if (count($clause) > 0) {
            $where .= " WHERE " . implode(" AND ", $clause);
        }

        $query = $this->db->query("
            SELECT RH.RHARI_KODE AS KODE_HARI
                    ,RH.RHARI_NAMA AS NAMA_HARI
                    ,RH.RHARI_KODE_DB AS KODE_DB_HARI
            FROM REF_HARI RH
            " . $where . "
            ORDER BY RH.RHARI_KODE_DB ASC
        ");

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function loadDataKamar($param = array()) {
        $where = "";

        if (!empty($param['kode_ruang'])) {
            $where .= " AND MKR.MST_RUANG_MSR_KODE = '" . $param['kode_ruang'] . "' ";
        }

        $query = $this->db->query("
            SELECT MKR.MKRWT_KODE AS KODE
                    ,MKR.MKRWT_NAMA AS NAMA
            FROM MST_KAMAR_RAWAT MKR
            INNER JOIN MST_RUANG MR ON MR.MSR_KODE = MKR.MST_RUANG_MSR_KODE
            WHERE MKR.MKRWT_ISAKTIF = '1'
                    AND MR.REF_FUNGSI_RUANG_RFR_KODE IN (
                            '4'
                            ,'6'
                            )
            " . $where . "
            ORDER BY MKR.MKRWT_NAMA
        ");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function loadJadwalKamar($param) {
        $clause = array();
        $where = "";

        if (!empty($param['kode_kamar'])) {
            $clause[] = " MJKO.MST_KMR_RWT_MKRWT_KODE = '" . $param['kode_kamar'] . "' ";
        }

        if (count($clause) > 0) {
            $where .= " WHERE " . implode(" AND ", $clause);
        }

        $query = $this->db->query("
            SELECT MJKOPR_KODE AS KODE_TRANSAKSI
                    ,MST_KMR_RWT_MKRWT_KODE AS KODE_KAMAR
                    ,MKRWT_NAMA AS NAMA_KAMAR
                    ,TO_CHAR(MJKOPR_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL
                    ,TO_CHAR(MJKOPR_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR
                    ,TO_CHAR(MJKOPR_JAM_MULAI, 'HH24:MI:SS') AS JAM_MULAI
                    ,TO_CHAR(MJKOPR_JAM_AKHIR, 'HH24:MI:SS') AS JAM_AKHIR
                    ,NVL(MJKOPR_IS_TOLERANSI, '0') AS IS_TOLERANSI
                    ,NVL(MJKOPR_ISAKTIF, '0') AS IS_AKTIF
                    ,TO_CHAR(MJKOPR_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS TGL_UPDATE
                    ,MJKOPR_USERUPDATE AS USER_UPDATE
                    ,MJKO.REF_HARI_RHARI_KODE AS KODE_HARI
                    ,(
                            SELECT LISTAGG(RH.RHARI_NAMA, ',') WITHIN
                            GROUP (
                                            ORDER BY RH.RHARI_KODE_DB ASC
                                            )
                            FROM REF_HARI RH
                            WHERE RH.RHARI_KODE IN (
                                            SELECT REGEXP_SUBSTR(MJKO.REF_HARI_RHARI_KODE, '[^|]+', 1, LEVEL)
                                            FROM DUAL CONNECT BY REGEXP_SUBSTR(MJKO.REF_HARI_RHARI_KODE, '[^|]+', 1, LEVEL) IS NOT NULL
                                            )
                            ) AS NAMA_HARI
                    ,'0' AS IS_UBAH
            FROM MST_JADWAL_KAMAR_OPR MJKO
            LEFT JOIN MST_KAMAR_RAWAT MKR ON MKR.MKRWT_KODE = MJKO.MST_KMR_RWT_MKRWT_KODE " . $where . "
            ORDER BY MST_KMR_RWT_MKRWT_KODE
                    ,MJKOPR_TGL_AWAL
                    ,MJKOPR_TGL_AKHIR
                    ,MJKOPR_JAM_MULAI
                    ,MJKOPR_JAM_AKHIR
        ");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function saveJadwalKamar($param) {
        $response = array(
            'sukses' => TRUE,
            'msg' => ''
        );
        $this->db->trans_begin();

        if (!empty($param['data'])) {
            foreach ($param['data'] as $value) {
                if (!empty($value['IS_UBAH'])) {
                    $this->db->set('MST_KMR_RWT_MKRWT_KODE', $value['KODE_KAMAR']);
                    $this->db->set('MJKOPR_TGL_AWAL', "to_date('" . $value['TGL_AWAL'] . " 00:00:00', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
                    $this->db->set('MJKOPR_JAM_MULAI', "to_date('" . $value['TGL_AWAL'] . ' ' . $value['JAM_MULAI'] . "', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
                    $this->db->set('MJKOPR_TGL_AKHIR', "to_date('" . $value['TGL_AKHIR'] . " 23:59:59', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
                    $this->db->set('MJKOPR_JAM_AKHIR', "to_date('" . $value['TGL_AKHIR'] . ' ' . $value['JAM_AKHIR'] . "', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
                    $this->db->set('MJKOPR_IS_TOLERANSI', $value['IS_TOLERANSI']);
                    $this->db->set('MJKOPR_ISAKTIF', $value['IS_AKTIF']);
                    $this->db->set('MJKOPR_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('MJKOPR_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->set('REF_HARI_RHARI_KODE', $value['KODE_HARI']);
                    if (!empty($value['KODE_TRANSAKSI'])) {
                        $this->db->where('MJKOPR_KODE', $value['KODE_TRANSAKSI']);
                        $this->db->update('MST_JADWAL_KAMAR_OPR');
                    } else {
                        $this->db->set('MJKOPR_KODE', 'SC_MST_JADWAL_KAMAR_OPR.nextval', FALSE);
                        $this->db->insert('MST_JADWAL_KAMAR_OPR');
                    }
                    if ($this->db->affected_rows() < 1) {
                        $response['sukses'] = FALSE;
                        break;
                    }
                }
            }
        }

        if (!empty($param['delete']) && $response['sukses'] === TRUE) {
            foreach ($param['delete'] as $value) {
                $this->db->where('MJKOPR_KODE', $value);
                $this->db->delete('MST_JADWAL_KAMAR_OPR');
                if ($this->db->affected_rows() < 1) {
                    $response['sukses'] = FALSE;
                    break;
                }
            }
        }

        if ($this->db->trans_status() === TRUE && $response['sukses'] == TRUE) {
            $this->db->trans_commit();
            $response['msg'] = 'Data berhasil disimpan/diubah';
        } else {
            $this->db->trans_rollback();
            $response['msg'] = 'Data gagal disimpan/diubah';
        }

        return $response;
    }

}