<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

class mst_setting_durasi_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
     * @global mst_setting_durasi_produk_operasi
     * @internal load data setting durasi produk operasi
     * @since 7/18/2014
     * @return type
     */
    public function loadSettingDurasiProdukOperasi($param) {
        $where = "";
        if (!empty($param['kodeProduk'])) {
            $where .= " AND MP.MPRO_KODE = '" . $param['kodeProduk'] . "' ";
        } else {
            $where .= " AND REF_KATEGORI_PLY_RKPL_KODE = '1' AND MPRO_TIPE_TIND IN('1', '4', '7') ";
        }
        if ($param['kodeStatus'] == '1') {
            $where .= " AND MOTO.MOTOPR_KODE IS NOT NULL ";
        } else if ($param['kodeStatus'] == '0') {
            $where .= " AND MOTO.MOTOPR_KODE IS NULL ";
        }
        $query = $this->db->query("
            SELECT MOTOPR_KODE
                    ,MP.MPRO_KODE
                    ,MP.MPRO_NAMA
                    ,MOTOPR_NAMA
                    ,MOTOPR_KETERANGAN
                    ,MOTOPR_ESTIMASI_WAKTU
                    ,MOTOPR_ISAKTIF
                    ,MOTOPR_LASTUPDATE
                    ,MOTOPR_USERUPDATE
            FROM MST_PRODUK MP
            LEFT JOIN MST_ORDER_TIND_OPERASI MOTO ON MOTO.MST_PRODUK_MPRO_KODE = MP.MPRO_KODE
            WHERE MPRO_ISAKTIF = '1' " . $where . "
            ORDER BY MP.MPRO_NAMA     
        ");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    /**
     * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
     * @global mst_setting_durasi_produk_operasi
     * @internal save setting durasi
     * @since 7/18/2014
     * @return type
     */
    public function saveSettingDurasi($data) {
        $this->db->trans_begin();
        $sukses = TRUE;
        $i = 0;
        $session = $this->session->userdata('userid');
        while ($i < count($data) && $sukses == TRUE) {
            if ($data[$i]['statusEdit'] == '1') {
                $this->db->set("MST_PRODUK_MPRO_KODE", $data[$i]['kodeProduk']);
                $this->db->set("MOTOPR_NAMA", $data[$i]['nama']);
                $this->db->set("MOTOPR_KETERANGAN", $data[$i]['keterangan']);
                $this->db->set("MOTOPR_ESTIMASI_WAKTU", $data[$i]['estimasi']);
                if ($data[$i]['isAktif'] == 'true') {
                    $this->db->set("MOTOPR_ISAKTIF", '1');
                } else {
                    $this->db->set("MOTOPR_ISAKTIF", '0');
                }
                $this->db->set("MOTOPR_LASTUPDATE", "SYSDATE", FALSE);
                $this->db->set("MOTOPR_USERUPDATE", $session);
                if (!empty($data[$i]['kodeSetting'])) {
                    $this->db->where("MOTOPR_KODE", $data[$i]['kodeSetting']);
                    $this->db->update("MST_ORDER_TIND_OPERASI");
                } else {
                    $this->db->set("MOTOPR_KODE", "SC_MST_ORDER_TIND_OPERASI.NEXTVAL", FALSE);
                    $this->db->insert("MST_ORDER_TIND_OPERASI");
                }
                if ($this->db->affected_rows() < 1) {
                    $sukses = FALSE;
                }
            }
            $i++;
        }
        if ($this->db->trans_status() === TRUE && $sukses == TRUE) {
            $this->db->trans_commit();
            return TRUE;
        } else {
            $this->db->trans_rollback();
            return FALSE;
        }
    }

    public function getNamaTindakanOp($key) {
        $query = $this->db->query("
               SELECT MPRO_KODE, MPRO_NAMA
                    ,MOTOPR_NAMA
                    ,MOTOPR_KETERANGAN
                    ,MOTOPR_ESTIMASI_WAKTU
                FROM MST_PRODUK MPRO
                LEFT JOIN MST_ORDER_TIND_OPERASI MOTO ON MPRO.MPRO_KODE = MOTO.MST_PRODUK_MPRO_KODE
                WHERE 
                     REF_KATEGORI_PLY_RKPL_KODE = 1
                     AND MPRO_TIPE_TIND IN('1', '4')
                     AND MPRO_ISAKTIF = '1'
                     AND (LOWER(MPRO_NAMA) LIKE LOWER('%" . $key . "%') OR LOWER(MPRO_KODE) LIKE LOWER('%" . $key . "%'))
                     ORDER BY MPRO_NAMA
              ");
        return $query;
    }

}