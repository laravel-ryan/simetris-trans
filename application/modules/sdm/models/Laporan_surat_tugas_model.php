<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_surat_tugas_model extends MY_Model {

    var $arrbulan;

    public function __construct() {
        parent::__construct();
        $this->arrbulan = array('01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember');
    }

    public function loadData2($params = array()) {
        $where = "";
        $keterangan = "";
        if ($params['bulan'] && $params['tahun']) {
            $format = $params['tahun'] . "-" . $params['bulan'];
            $where .= " AND TO_CHAR(A.TST_TGL_AWAL_UND, 'YYYY-MM') = '$format'";
            $keterangan = strtoupper($this->arrbulan[$params['bulan']]) . " " . $params['tahun'];
        }

        if ($params['checkboxUnit'] != null && $params['satker'] != '00') {
            $where .= " AND D.MSU_KODE = '" . $params['satker'] . "'";
        }

        if ($params['checkboxKsm'] != NULL) {
            $where .= " AND C.MPG_TIPE_PEGAWAI = '1'";
            $where .= " AND C.MST_SMF_MSMF_KODE IS NOT NULL";
            if ($params['KSM'] != '') {
                $where .= " AND E.MST_UNIT_MSU_KODE = '" . $params['KSM'] . "'";
            }
        }

        $query = $this->db->query("
        SELECT TO_CHAR(A.TST_TGL_AWAL_UND, 'DD-MM-YYYY') AS tanggalAwal,
            TO_CHAR(A.TST_TGL_AKHIR_UND, 'DD-MM-YYYY') AS tanggalAkhir,
            ROUND((A.TST_TGL_AKHIR_UND - A.TST_TGL_AWAL_UND), 3) + 1 AS lamaDinas,
            CASE WHEN C.MPG_GELAR_DEPAN IS NOT NULL THEN C.MPG_GELAR_DEPAN ELSE '' END
            || INITCAP(C.MPG_NAMA) ||
            CASE WHEN C.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' || C.MPG_GELAR_BELAKANG ELSE '' END
            as namaPegawai
            ,A.TST_NO_SURAT_TUGAS AS noSuratTugas
            ,D.RJST_NAMA AS kategoriSuratTugas
            ,TO_CHAR(A.TST_TGL_SURAT_TUGAS, 'DD-MM-YYYY') AS tglSuratTugas
            ,TO_CHAR(A.TST_TGL_ORDER_SURAT_TUGAS, 'DD-MM-YYYY') AS tglOrder
            ,TO_CHAR(A.TST_TGL_SELESAI_SURAT_TUGAS, 'DD-MM-YYYY') AS tglSelesai
            ,CASE WHEN A.TST_ALOKASI_BIAYA = '1' THEN 'Perjadin' 
                WHEN A.TST_ALOKASI_BIAYA = '2' THEN 'Bank SDM'
                WHEN A.TST_ALOKASI_BIAYA = '3' THEN 'Sponsorship'
                WHEN A.TST_ALOKASI_BIAYA = '4' THEN 'Half Sponsorship'
                WHEN A.TST_ALOKASI_BIAYA = '5' THEN 'Full Sponsorship'
                ELSE 'Tidak Ada' END alokasi
            ,CASE WHEN A.TST_JENIS_SURAT_TUGAS = '1' THEN 'Surat Ijin Meninggalkan Rumah Sakit' ELSE 'Surat Tugas' END AS jenisSuratTugas,
            C.MPG_NIP AS nip,
            A.TST_PERIHAL AS acara,
            A.TST_LOKASI AS lokasi,
            D.MSU_NAMA AS satker,
            CASE 
                WHEN A.TST_IS_TETAP_PRESENSI = 0
                    THEN 'bebas absen'
                ELSE 'tetap absen'
                END AS statusPresensi
        FROM TRANS_SURAT_TUGAS A
        LEFT JOIN DET_TRANS_SURAT_TUGAS_PEG B ON B.TRANS_SURAT_TUGAS_TST_ID = A.TST_ID
        LEFT JOIN REF_JENIS_SURAT_TUGAS D ON D.RJST_KODE = A.REF_JNS_SRT_TUGAS_RJST_KODE
        LEFT JOIN MST_PEGAWAI C ON C.MPG_KODE = B.MST_PEG_MPG_KODE
        LEFT JOIN (
            SELECT *
            FROM (
                SELECT ROW_NUMBER() OVER (
                        PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC
                        ) AS IDX_PEG,
                    SUB_TUP.MST_PEGAWAI_MPG_KODE,
                    SUB_TUP.MST_UNIT_MSU_KODE
                FROM TRANS_UNIT_PEGAWAI SUB_TUP
                WHERE (TO_DATE('$format-01', 'YYYY-MM-DD') <=  TRUNC(NVL(SUB_TUP.TUP_TGL_SKAKHIR, SYSDATE)) AND LAST_DAY(TO_DATE('$format-01', 'YYYY-MM-DD')) >= TRUNC(NVL(SUB_TUP.TUP_TGL_SKMULAI, SYSDATE)))
                )
            WHERE IDX_PEG = 1
            ) TUP ON C.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE
        INNER JOIN MST_UNIT D ON TUP.MST_UNIT_MSU_KODE = D.MSU_KODE
        LEFT JOIN MST_SMF E ON E.MST_UNIT_MSU_KODE = D.MSU_KODE
        WHERE 1 = 1
        $where
		ORDER BY TO_CHAR(A.TST_TGL_AWAL_UND, 'DD-MM-YYYY')
		");
        return ( $query->num_rows() > 0 ) ? $query : FALSE;
    }

    public function loadData($params = array()) {
        $where = "";
        $keterangan = "";

        if ($params['bulan'] && $params['tahun']) {
            $format = $params['tahun'] . "-" . $params['bulan'];
            $where .= " AND TO_CHAR(A.TST_TGL_AWAL_UND, 'YYYY-MM') = '$format'";
            $keterangan = strtoupper($this->arrbulan[$params['bulan']]) . " " . $params['tahun'];
        }


        $join = "
        LEFT JOIN (
            SELECT * FROM (SELECT ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) AS IDX_PEG,
                SUB_TUP.MST_PEGAWAI_MPG_KODE,
                SUB_TUP.MST_UNIT_MSU_KODE
                FROM TRANS_UNIT_PEGAWAI SUB_TUP
                WHERE (TO_DATE('$format-01', 'YYYY-MM-DD') <=  TRUNC(NVL(SUB_TUP.TUP_TGL_SKAKHIR, SYSDATE)) AND LAST_DAY(TO_DATE('$format-01', 'YYYY-MM-DD')) >= TRUNC(NVL(SUB_TUP.TUP_TGL_SKMULAI, SYSDATE)))
                )
        WHERE IDX_PEG = 1
        ) TUP ON TUP.MST_PEGAWAI_MPG_KODE = C.MPG_KODE
        INNER JOIN MST_UNIT D ON TUP.MST_UNIT_MSU_KODE = D.MSU_KODE";

        $satkeran = 'D.MSU_NAMA AS satker,';
        if ($params['checkboxUnit'] != null && $params['satker'] == '00' && $params['checkboxKsm'] != NULL && $params['KSM'] == '00') {
            $join = "LEFT JOIN (
        SELECT * FROM (SELECT ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) AS IDX_PEG,
            SUB_TUP.MST_PEGAWAI_MPG_KODE,
            SUB_TUP.MST_UNIT_MSU_KODE
            FROM TRANS_UNIT_PEGAWAI SUB_TUP
            WHERE (TO_DATE('$format-01', 'YYYY-MM-DD') <=  TRUNC(NVL(SUB_TUP.TUP_TGL_SKAKHIR, SYSDATE)) AND LAST_DAY(TO_DATE('$format-01', 'YYYY-MM-DD')) >= TRUNC(NVL(SUB_TUP.TUP_TGL_SKMULAI, SYSDATE)))
            )
        WHERE IDX_PEG = 1
        ) TUP ON TUP.MST_PEGAWAI_MPG_KODE = C.MPG_KODE
        INNER JOIN MST_UNIT D ON TUP.MST_UNIT_MSU_KODE = D.MSU_KODE";

            $satkeran = 'D.MSU_NAMA AS satker,';
        } else {




            if ($params['checkboxUnit'] != null && $params['satker'] != '00') {
                $where .= " AND D.MSU_KODE = '" . $params['satker'] . "'";
            }

            if ($params['checkboxKsm'] != NULL) {
                $where .= " AND C.MPG_TIPE_PEGAWAI = '1'";
                $where .= " AND C.MST_SMF_MSMF_KODE IS NOT NULL";
                $satkeran = 'E.MSMF_NAMA AS satker,';
                $join = "LEFT JOIN MST_SMF E ON E.MSMF_KODE = C.MST_SMF_MSMF_KODE";
                if ($params['KSM'] != '00') {
                    $where .= " AND E.MST_UNIT_MSU_KODE = '" . $params['KSM'] . "'";
                }
            }
        }



        $query = $this->db->query("
        SELECT TO_CHAR(A.TST_TGL_AWAL_UND, 'DD-MM-YYYY') AS tanggalAwal,
            TO_CHAR(A.TST_TGL_AKHIR_UND, 'DD-MM-YYYY') AS tanggalAkhir,
            ROUND((A.TST_TGL_AKHIR_UND - A.TST_TGL_AWAL_UND), 3) + 1 AS lamaDinas,
            CASE WHEN C.MPG_GELAR_DEPAN IS NOT NULL THEN C.MPG_GELAR_DEPAN ELSE '' END
            || INITCAP(C.MPG_NAMA) ||
            CASE WHEN C.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' || C.MPG_GELAR_BELAKANG ELSE '' END
            as namaPegawai
            ,A.TST_NO_SURAT_TUGAS AS noSuratTugas
            ,X.RJST_NAMA AS kategoriSuratTugas
            ,TO_CHAR(A.TST_TGL_SURAT_TUGAS, 'DD-MM-YYYY') AS tglSuratTugas
            ,TO_CHAR(A.TST_TGL_ORDER_SURAT_TUGAS, 'DD-MM-YYYY') AS tglOrder
            ,TO_CHAR(A.TST_TGL_SELESAI_SURAT_TUGAS, 'DD-MM-YYYY') AS tglSelesai
            ,CASE WHEN A.TST_ALOKASI_BIAYA = '1' THEN 'Perjadin' 
                WHEN A.TST_ALOKASI_BIAYA = '2' THEN 'Bank SDM'
                WHEN A.TST_ALOKASI_BIAYA = '3' THEN 'Sponsorship'
                WHEN A.TST_ALOKASI_BIAYA = '4' THEN 'Half Sponsorship'
                WHEN A.TST_ALOKASI_BIAYA = '5' THEN 'Full Sponsorship'
                ELSE 'Tidak Ada' END alokasi
            ,CASE WHEN A.TST_JENIS_SURAT_TUGAS = '1' THEN 'Surat Ijin Meninggalkan Rumah Sakit' ELSE 'Surat Tugas' END AS jenisSuratTugas,
            C.MPG_NIP AS nip,
            A.TST_PERIHAL AS acara,
            A.TST_LOKASI AS lokasi,
            $satkeran
            CASE 
                WHEN A.TST_IS_TETAP_PRESENSI = 0
                    THEN 'bebas absen'
                ELSE 'tetap absen'
                END AS statusPresensi
        FROM TRANS_SURAT_TUGAS A
        LEFT JOIN DET_TRANS_SURAT_TUGAS_PEG B ON B.TRANS_SURAT_TUGAS_TST_ID = A.TST_ID
        LEFT JOIN REF_JENIS_SURAT_TUGAS X ON X.RJST_KODE = A.REF_JNS_SRT_TUGAS_RJST_KODE
        LEFT JOIN MST_PEGAWAI C ON C.MPG_KODE = B.MST_PEG_MPG_KODE
        $join
        WHERE 1 = 1
        $where
		ORDER BY TO_CHAR(A.TST_TGL_AWAL_UND, 'DD-MM-YYYY')
		");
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

    public function get_ksm() {
        $this->db->select('*');
        $this->db->where('MSMF_ISAKTIF', '1');
        $data = $this->db->get('MST_SMF');
        if ($data->num_rows() > 0) {
            return $data->result_array();
        }
    }
}
