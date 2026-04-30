<?php

class map_produk_icd9cm_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        //$this->db = $this->load->database('pelayanan', TRUE);
    }

    public function load_data_master_produk($param) {
        $where = "";

        if (!empty($param['kode_produk'])) {
            $where .= "  AND ( LOWER(REPLACE(MP.MPRO_KODE, '.','')                ) LIKE LOWER('%" . str_replace('.', '', $param['kode_produk']) . "%') OR LOWER(MP.MPRO_NAMA) LIKE LOWER('%" . $param['kode_produk'] . "%') )";
        }

        $query = $this->db->query("
            SELECT MP.MPRO_KODE AS KODE_PRODUK
                    ,MP.MPRO_NAMA AS NAMA_PRODUK
            FROM MST_PRODUK MP
            WHERE NVL(MP.MPRO_ISAKTIF, 0) = 1 " . $where . "
            ORDER BY MP.MPRO_NAMA
        ");

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function load_data_master_icd9cm($param) {
        $where = "";

        if (!empty($param['kode_icd9cm'])) {
            $where .= "  WHERE  (LOWER(REPLACE(MI.ICD9CM_KODE, '.', '')) LIKE LOWER('%" . $param['kode_icd9cm'] . "%') OR LOWER(MI.ICD9CM_KETERANGAN) LIKE LOWER('%" . $param['kode_icd9cm'] . "%') )";
        }

        $query = $this->db->query("
            SELECT MI.ICD9CM_KODE AS KODE_ICD9CM
                    ,MI.ICD9CM_KETERANGAN AS KET_MICD9CM
            FROM MST_ICD9CM MI " . $where . "
            ORDER BY MI.ICD9CM_KETERANGAN ASC
        ");

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function save_map_produk_icd9cm($param) {
        $response = array(
            'valid' => false,
            'sukses' => true,
            'msg' => '',
            'report' => array()
        );
        $this->db->trans_begin();

        foreach ($param['data'] as $key => $value) {
            if (!empty($value['KODE_STATUS_UBAH']) && $response['sukses'] === true) {
                if (!empty($value['TANGGAL_AWAL'])) {
                    if (!empty($value['TANGGAL_AKHIR'])) {
                        if (!empty($value['KODE_PRODUK'])) {
                            if (!empty($value['KODE_ICD9'])) {
                                $tanggal_awal = $value['TANGGAL_AWAL'] . ' ' . '00:00:00';
                                $tanggal_akhir = $value['TANGGAL_AKHIR'] . ' ' . '23:59:59';
                                $this->db->set('MPI9CM_TGL_AWAL', "TO_DATE('" . $tanggal_awal . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
                                $this->db->set('MPI9CM_TGL_AKHIR', "TO_DATE('" . $tanggal_akhir . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
                                $this->db->set('MST_PRODUK_MPRO_KODE', $value['KODE_PRODUK']);
                                $this->db->set('MST_ICD9CM_MICD9CM_KODE', $value['KODE_ICD9']);
                                $this->db->set('MPI9CM_ISAKTIF', $value['KODE_STATUS_AKTIF']);
                                $this->db->set('MPI9CM_LASTUPDATE', 'SYSDATE', FALSE);
                                $this->db->set('MPI9CM_USERUPDATE', $value['KODE_USER']);
                                if (!empty($value['KODE_TRANSAKSI'])) {
                                    $this->db->where('MPI9CM_ID', $value['KODE_TRANSAKSI']);
                                    $this->db->update('MAP_PRODUK_ICD_9CM');
                                } else {
                                    $kode_transaksi = $this->ora_get_sequence('SC_MAP_PRODUK_ICD_9CM');
                                    $this->db->set('MPI9CM_ID', $kode_transaksi, FALSE);
                                    $this->db->insert('MAP_PRODUK_ICD_9CM');
                                }
                                if ($this->db->affected_rows() > 0) {
                                    array_push($response['report'], 'Data map produk berhasil disimpan/diubah ke-' . $key);
                                } else {
                                    $response['sukses'] = false;
                                    array_push($response['report'], 'Data map produk gagal disimpan/diubah ke-' . $key);
                                    return FALSE;
                                }
                            } else {
                                $response['sukses'] = false;
                                array_push($response['report'], 'Data tidak valid,silahkan mengisikan diagnosa ICD9 CM akhir ke-' . $key);
                                return FALSE;
                            }
                        } else {
                            $response['sukses'] = false;
                            array_push($response['report'], 'Data tidak valid,silahkan mengisikan produk akhir ke-' . $key);
                            return FALSE;
                        }
                    } else {
                        $response['sukses'] = false;
                        array_push($response['report'], 'Data tidak valid,silahkan mengisikan tanggal akhir ke-' . $key);
                        return FALSE;
                    }
                } else {
                    $response['sukses'] = false;
                    array_push($response['report'], 'Data tidak valid,silahkan mengisikan tanggal awal ke-' . $key);
                    return FALSE;
                }
            }
        }

        if ($this->db->trans_status() === TRUE && $response['sukses'] === true) {
            $this->db->trans_commit();
            $response['msg'] = 'Data berhasil disimpan/diubah';
        } else {
            $this->db->trans_rollback();
            $response['msg'] = 'Data gagal disimpan/diubah';
        }
        return $response;
    }

    public function load_data_map_produk_icd9($param) {
        $where = "";

        if (!empty($param['tanggal_awal']) && !empty($param['tanggal_akhir'])) {
            $where .= " AND (TO_CHAR(MPI9.MPI9CM_TGL_AWAL, 'YYYY-MM-DD') BETWEEN '" . dateReverse($param['tanggal_awal']) . "' AND '" . dateReverse($param['tanggal_akhir']) . "') ";
        }

        if (!empty($param['kode_produk'])) {
            $where .= " AND MPI9.MST_PRODUK_MPRO_KODE = '" . $param['kode_produk'] . "' ";
        }

        if (!empty($param['kode_icd9cm'])) {
            $where .= " AND MPI9.MST_ICD9CM_MICD9CM_KODE = '" . $param['kode_icd9cm'] . "' ";
        }

        $query = $this->db->query("
           SELECT MPI9.MPI9CM_ID AS KODE_TRANSAKSI
                    ,TO_CHAR(MPI9.MPI9CM_TGL_AWAL, 'DD-MM-YYYY') AS TANGGAL_AWAL
                    ,TO_CHAR(MPI9.MPI9CM_TGL_AKHIR, 'DD-MM-YYYY') AS TANGGAL_AKHIR
                    ,MPI9.MST_PRODUK_MPRO_KODE AS KODE_PRODUK
                    ,MP.MPRO_NAMA AS NAMA_PRODUK
                    ,MPI9.MST_ICD9CM_MICD9CM_KODE AS KODE_ICD9
                    ,MI.ICD9CM_KETERANGAN AS KETERANGAN_ICD9
                    ,MPI9.MPI9CM_USERUPDATE AS KODE_USER
                    ,NVL(MPI9.MPI9CM_ISAKTIF, 0) AS KODE_STATUS_AKTIF
                    ,CASE WHEN NVL(MPI9.MPI9CM_ISAKTIF, 0) = 1
                        THEN 'true'
                        ELSE 'false'
                        END IS_AKTIF
                    ,'0' AS KODE_STATUS_UBAH
            FROM MAP_PRODUK_ICD_9CM MPI9
            INNER JOIN MST_PRODUK MP ON MP.MPRO_KODE = MPI9.MST_PRODUK_MPRO_KODE
            INNER JOIN MST_ICD9CM MI ON MI.ICD9CM_KODE = MPI9.MST_ICD9CM_MICD9CM_KODE
            WHERE NVL(MP.MPRO_ISAKTIF, 0) = 1 " . $where . "
            ORDER BY MI.ICD9CM_KETERANGAN ASC
                    ,MP.MPRO_NAMA ASC
                    ,MPI9.MPI9CM_TGL_AWAL ASC
        ");

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function check_validasi_tanggal_aktif($param) {
        $where = "";
        if (!empty($param['kode_produk'])) {
            $where .= " AND MPI9.MST_PRODUK_MPRO_KODE = '" . $param['kode_produk'] . "' ";
        }
        $query = $this->db->query("
            SELECT MPI9.MPI9CM_ID AS KODE_TRANSAKSI
                    ,TO_CHAR(MPI9.MPI9CM_TGL_AWAL, 'DD-MM-YYYY') AS TANGGAL_AWAL
                    ,TO_CHAR(MPI9.MPI9CM_TGL_AKHIR, 'DD-MM-YYYY') AS TANGGAL_AKHIR
                     ,TO_CHAR((MPI9.MPI9CM_TGL_AKHIR + 1), 'YYYYMMDD') AS MAX_TANGGAL_AKHIR
                    ,TO_CHAR((MPI9.MPI9CM_TGL_AKHIR + 1), 'DD-MM-YYYY') AS NEXT_TANGGAL_AWAL
            FROM MAP_PRODUK_ICD_9CM MPI9
            WHERE NVL(MPI9.MPI9CM_ISAKTIF, 0) = 1 " . $where . "
            AND ROWNUM = 1 
            ORDER BY MPI9.MPI9CM_TGL_AKHIR DESC
        ");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function load_data_max_map_produk_icd9($param) {
        $where = "";

        if (!empty($param['kode_icd9cm'])) {
            $where .= " AND MPI9.MST_ICD9CM_MICD9CM_KODE = '" . $param['kode_icd9cm'] . "' ";
        }

        if (!empty($param['kode_produk'])) {
            $where .= " AND MPI9.MST_PRODUK_MPRO_KODE = '" . $param['kode_produk'] . "' ";
        }

        $query = $this->db->query("
            SELECT MPI9.MPI9CM_ID AS KODE_TRANSAKSI
                    ,TO_CHAR(MPI9.MPI9CM_TGL_AWAL, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_AWAL
                    ,TO_CHAR(MPI9.MPI9CM_TGL_AKHIR, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_AKHIR
            FROM MAP_PRODUK_ICD_9CM MPI9
            WHERE NVL(MPI9.MPI9CM_ISAKTIF, 0) = 1
                    AND ROWNUM = 1 " . $where . "
            ORDER BY MPI9.MPI9CM_TGL_AKHIR ASC
        ");

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

}