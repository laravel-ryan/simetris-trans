<?php

/**
 * @author Fajaris Ridho Al Haris
 * @author Rakhmad Kurniawan (Query)
 * @since 04/08/2017
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_keberadaan_pegawai_model extends MY_Model {

    var $arrbulan;

    public function __construct() {
        parent::__construct();
        $this->arrbulan = array('01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember');
    }

    public function load_data_laporan_keberadaan_pegawai($params = array()) {
        $where = "";
	$addWhere = array();
	
        $keterangan = "";
        if ($params['bulan'] && $params['tahun']) {
            $format = $params['tahun'] . "-" . $params['bulan'];
            $addWhere[] = "TO_CHAR(TPK.TPK_BULAN, 'YYYY-MM') = '$format' ";
            $keterangan = strtoupper($this->arrbulan[$params['bulan']]) . " " . $params['tahun'];
        }

        if ($params['satker'] && $params['satker'] != '00') {
            $addWhere[] = "TUP.MST_UNIT_MSU_KODE LIKE '" . $params['satker'] . "%'";
        }
	
	if(!empty($addWhere)) {
	    $where = "WHERE " . implode('AND ', $addWhere);
	}

        $query = $this->db->query("
            SELECT MPG_GELAR_DEPAN || MPG_NAMA || MPG_GELAR_BELAKANG AS NAMA ,
            MPG_NIP AS NIP ,
            MSU_NAMA AS NAMA_SATKER ,
            JML_TERLAMBAT AS JML_TERLAMBAT_MENIT ,
            JML_PULANG_CEPAT AS JML_PULANG_CEPAT_MENIT ,
            CASE
                WHEN ROUND((JML_TERLAMBAT / 60)) >= 0
                        AND LENGTH(ROUND((JML_TERLAMBAT / 60))) = 1 THEN TO_CHAR(FLOOR((JML_TERLAMBAT / 60)), '09')
                WHEN ROUND((JML_TERLAMBAT / 60)) >= 0
                        AND LENGTH(ROUND((JML_TERLAMBAT / 60))) = 2 THEN TO_CHAR(FLOOR((JML_TERLAMBAT / 60)), '99')
                ELSE '00'
            END || ':' || 
                    CASE
                        WHEN ROUND(MOD(JML_TERLAMBAT, 60)) >= 0
                            AND LENGTH(ROUND(MOD(JML_TERLAMBAT, 60))) = 1 THEN TO_CHAR(ROUND(MOD(JML_TERLAMBAT, 60)), '09')
                        WHEN ROUND(MOD(JML_TERLAMBAT, 60)) >= 0
                            AND LENGTH(ROUND(MOD(JML_TERLAMBAT, 60))) = 2 THEN TO_CHAR(ROUND(MOD(JML_TERLAMBAT, 60)), '99')
                        ELSE '00'
                    END JML_TERLAMBAT ,
                    CASE
                        WHEN ROUND((JML_PULANG_CEPAT / 60)) >= 0
                            AND LENGTH(ROUND((JML_PULANG_CEPAT / 60))) = 1 THEN TO_CHAR(FLOOR((JML_PULANG_CEPAT / 60)), '09')
                        WHEN ROUND((JML_PULANG_CEPAT / 60)) >= 0
                            AND LENGTH(ROUND((JML_PULANG_CEPAT / 60))) = 2 THEN TO_CHAR(FLOOR((JML_PULANG_CEPAT / 60)), '99')
                        ELSE '00'
                    END || ':' || 
                        CASE
                            WHEN ROUND(MOD(JML_PULANG_CEPAT, 60)) >= 0
                                    AND LENGTH(ROUND(MOD(JML_PULANG_CEPAT, 60))) = 1 THEN TO_CHAR(ROUND(MOD(JML_PULANG_CEPAT, 60)), '09')
                            WHEN ROUND(MOD(JML_PULANG_CEPAT, 60)) >= 0
                                    AND LENGTH(ROUND(MOD(JML_PULANG_CEPAT, 60))) = 2 THEN TO_CHAR(ROUND(MOD(JML_PULANG_CEPAT, 60)), '99')
                            ELSE '00'
                        END JML_PULANG_CEPAT
            FROM(
                SELECT 
                    CASE
                        WHEN TRIM(MP.MPG_GELAR_DEPAN) IS NOT NULL THEN TRIM(MP.MPG_GELAR_DEPAN) || ' '
                        ELSE NULL
                    END AS MPG_GELAR_DEPAN ,
                    CASE
                        WHEN TRIM(MP.MPG_GELAR_BELAKANG) IS NOT NULL THEN ', ' || TRIM(MP.MPG_GELAR_BELAKANG)
                        ELSE NULL
                    END AS MPG_GELAR_BELAKANG ,
                    MP.MPG_NAMA ,
                    MP.MPG_NIP ,
                    MU.MSU_NAMA ,
                    ROUND(SUM(NVL( ( CASE WHEN RSA.RSA_JENIS = '1' THEN (DTPK_JAM_AKHIR_TERLAMBAT - DTPK_JAM_MULAI_TERLAMBAT)*24*60 ELSE 0 END) ,0)), 2) AS JML_TERLAMBAT ,
                    ROUND(SUM(NVL( ( CASE WHEN RSA.RSA_JENIS = '1' THEN (DTPK_JAM_AKHIR_PC - DTPK_JAM_MULAI_PC)*24*60 ELSE 0 END) ,0)), 2) AS JML_PULANG_CEPAT
                FROM DET_TRANS_PERSONAL_KEHADIRAN DTPK
                LEFT JOIN TRANS_PERSONAL_KEHADIRAN TPK ON DTPK.TR_PERSNL_KEHDR_TPK_ID = TPK.TPK_ID
                LEFT JOIN (
                    SELECT 	ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_ID DESC) RN
                            ,SUB_TUP.TUP_ID
                            ,SUB_TUP.MST_PEGAWAI_MPG_KODE
                            ,SUB_TUP.MST_UNIT_MSU_KODE
                    FROM TRANS_UNIT_PEGAWAI SUB_TUP
                    WHERE TRUNC(SUB_TUP.TUP_TGL_SKMULAI) <= LAST_DAY(TO_DATE('$format-01', 'YYYY-MM-DD')) AND NVL(TRUNC(SUB_TUP.TUP_TGL_SKAKHIR), LAST_DAY(TO_DATE('$format-01', 'YYYY-MM-DD'))) >= TO_DATE('$format-01', 'YYYY-MM-DD')	
                ) TUP ON TUP.MST_PEGAWAI_MPG_KODE = DTPK.MST_PEGAWAI_MPG_KODE AND TUP.RN = 1
                LEFT JOIN MST_PEGAWAI MP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
                LEFT JOIN REF_HARI RH ON TO_CHAR(DTPK.DTPK_TANGGAL, 'D') = RH.RHARI_KODE_DB
                LEFT JOIN MST_SHIFT_HARI MSH ON DTPK.REF_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
                    AND MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
                LEFT JOIN MST_UNIT MU ON TUP.MST_UNIT_MSU_KODE = MU.MSU_KODE
                LEFT JOIN REF_STATUS_ABSEN RSA ON DTPK.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
                LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON TRUNC(MHLN.MHLN_TANGGAL) = TRUNC(DTPK.DTPK_TANGGAL)
                $where
                GROUP BY MP.MPG_NAMA,
                        MP.MPG_NIP,
                        MSU_NAMA,
                        MPG_GELAR_DEPAN,
                        MPG_GELAR_BELAKANG,
                        TPK_IS_VERIF
                ORDER BY MPG_NAMA ASC
            )
		");
        //echo $this->db->last_query();
        // die;
        return ( $query->num_rows() > 0 ) ? $query : FALSE;
    }

    public function get_satuan_kerja_by_id($id) {
        if (!$id) {
            return "Semua Satuan Kerja";
        }
        $this->db->select('MSU_NAMA');
        $this->db->where('MSU_KODE', $id);
        $data = $this->db->get('MST_UNIT');
        if ($data->num_rows() > 0) {
            $row = $data->row();
            return $row->MSU_NAMA;
        }
    }

}
