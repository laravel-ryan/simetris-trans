<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Pelayanan_labu_darah_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        //$this->db = $this->load->database('pelayanan', TRUE);
    }

    public function getDataPribadi($kode) {
        $sql = "SELECT
                t.TKPAS_ID,
                t.TKPAS_NOREG,
                t.REF_KELAS_RKLS_KODE,
                to_char(t.TKPAS_TGL_REG, 'DD-MM-YYYY hh24:mi:ss') as TANGGAL_REG,
                p.MPAS_NORM,
                p.MPAS_NAMA,
                to_char(p.MPAS_TGL_LHR, 'DD-MM-YYYY') as MPAS_TGL_LHR,
                p.MPAS_GENDER,
                p.MPAS_UMUR_PERKIRAAN,
                p.REF_GOLDAR_RGD_KODE,
                d.RGD_NAMA,
                b.RCB_NAMA,
                mui.MINS_KODE,
                mui.MINS_NAMA,
                trr.MST_RUANG_MSR_KODE,
                trr.MST_KMR_RWT_MKRWT_KODE,
                trr.MST_BED_RWT_MBRWT_KODE,
                trr.REF_KELAS_RKLS_KODE,
                trr.TRRWT_ID,
                tsk.REF_STATUS_KUNJ_KODE_BYR,
                t.REF_KELAS_RKLS_KODE AS KELAS_KUNJUNGAN,
                (
                    SELECT RKLS_PARENT
                    FROM REF_KELAS
                    WHERE RKLS_KODE = t.REF_KELAS_RKLS_KODE
                    ) AS PARENT_KELAS_KUNJUNGAN,
                (SELECT RSKPAS_NAMA FROM REF_STATUS_KUNJ_PASIEN WHERE RSKPAS_KODE = tsk.REF_STATUS_KUNJ_KODE_BYR) AS STATUS_BAYAR,
                (SELECT RKLS_PARENT FROM REF_KELAS WHERE RKLS_KODE = trr.REF_KELAS_RKLS_KODE) as PARENT_KELAS
                FROM
                TRANS_KUNJ_PASIEN t
                LEFT JOIN MST_PASIEN p ON p.MPAS_NORM = t.TKPAS_NOMR
                LEFT JOIN TRANS_RUANG_RAWAT trr ON t.TKPAS_ID = trr.TRANS_KUNJ_PASIEN_TKPAS_ID
                LEFT JOIN MST_RUANG mr on mr.MSR_KODE=trr.MST_KMR_RWT_MKRWT_KODE
                LEFT JOIN REF_GOLDAR d ON d.RGD_KODE = p.REF_GOLDAR_RGD_KODE
                LEFT JOIN MST_UNIT_INSTALASI mui ON mui.MINS_KODE = t.MST_UNIT_INSTALASI_MINS_KODE
                LEFT JOIN TRANS_CARA_BAYAR tcb ON tcb.TCBYR_NOREG = t.TKPAS_NOREG
                LEFT JOIN REF_CARA_BAYAR b ON b.RCB_KODE = tcb.REF_CR_BYR_RCB_KODE
                LEFT JOIN TRANS_STATUS_KUNJ_PASIEN tsk ON tsk.TSKPAS_NOREG = t.TKPAS_NOREG
                WHERE t.TKPAS_ID = '" . $kode . "'";
        $query = $this->db->query($sql);
        return $query;
    }

    // 21-12-2021
    public function getDataLabuDarah_backup($kode) {
        $sql = "SELECT
                a.TLABUDRH_ID,
                a.TLABUDRH_NOREG,
                a.TLABUDRH_NOMR,
                a.MST_UNIT_INSTALASI_MINS_KODE,
                a.TRANS_RUANG_RAWAT_TRRWT_ID,
                to_char(a.TLABUDRH_TGL_REQ, 'DD-MM-YYYY hh24:mi:ss') as TANGGALREQUEST,
                a.TLABUDRH_NO,
                a.REF_GOLDAR_RGD_KODE,
                a.TLABUDRH_RHESUS,
				CASE WHEN a.TLABUDRH_RHESUS = '2' THEN 'Negatif' ELSE 'Positif' END AS TLABUDRH_RHESUS_NAMA, -- Data rhesus di table diganti kode 1=Positif dan 2 = Negatif
                a.MST_PEGAWAI_MPG_KODE,
                a.TLABUDRH_PENGAMBIL,
                a.TLABUDRH_ISBATAL,
                a.REF_ALASAN_RALS_KODE,
                a.TLABUDRH_KET_BATAL,
                a.MST_PRODUK_MPRO_KODE,
                b.MPRO_NAMA,
                d.MSR_NAMA,
                e.RKLS_NAMA,
                f.RGD_NAMA,
                g.MPG_NAMA,
                g.MPG_GELAR_DEPAN,
                g.MPG_GELAR_BELAKANG,
                h.MINS_NAMA,
                h.MINS_LABEL,
                i.RALS_NAMA,
                (select count(*) from DET_TRANS_LABU_DARAH where TRANS_LABU_DARAH_TLABUDRH_ID = a.TLABUDRH_ID AND DTLABUDRH_IS_RETUR = '0' AND DTLABUDRH_IS_BATAL = '0') as JUMLAH,
                to_char(a.TLABUDRH_TGL_PAKAI, 'DD-MM-YYYY hh24:mi:ss') as TANGGALPAKAI

                FROM
                TRANS_LABU_DARAH a
                LEFT JOIN MST_PRODUK b ON a.MST_PRODUK_MPRO_KODE = b.MPRO_KODE
                LEFT JOIN TRANS_RUANG_RAWAT c ON a.TRANS_RUANG_RAWAT_TRRWT_ID = c.TRRWT_ID
                LEFT JOIN MST_RUANG d ON c.MST_RUANG_MSR_KODE = d.MSR_KODE
                LEFT JOIN REF_KELAS e ON c.REF_KELAS_RKLS_KODE = e.RKLS_KODE
                LEFT JOIN REF_GOLDAR f ON a.REF_GOLDAR_RGD_KODE = f.RGD_KODE
                LEFT JOIN MST_PEGAWAI g ON a.MST_PEGAWAI_MPG_KODE = g.MPG_KODE
                LEFT JOIN MST_UNIT_INSTALASI h ON a.MST_UNIT_INSTALASI_MINS_KODE = h.MINS_KODE
                LEFT JOIN REF_ALASAN i ON a.REF_ALASAN_RALS_KODE = i.RALS_KODE
                WHERE a.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kode . "' 
                    AND A.MST_PRODUK_MPRO_KODE IS NOT NULL 
                ORDER BY a.TLABUDRH_TGL_REQ DESC
                ";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function getDataLabuDarah($kode) {
        $sql = "
            SELECT
                a.TLABUDRH_ID,
                a.TLABUDRH_NOREG,
                a.TLABUDRH_NOMR,
                a.MST_UNIT_INSTALASI_MINS_KODE,
                a.TRANS_RUANG_RAWAT_TRRWT_ID,
                to_char(a.TLABUDRH_TGL_REQ, 'DD-MM-YYYY hh24:mi:ss') as TANGGALREQUEST,
                a.TLABUDRH_NO,
                
                CASE WHEN a.REF_GOLDAR_RGD_KODE_KONF IS NOT NULL THEN a.REF_GOLDAR_RGD_KODE_KONF
                    WHEN GOLDAR_CROSS.GOLDAR_KODE IS NOT NULL THEN GOLDAR_CROSS.GOLDAR_KODE
                    ELSE a.REF_GOLDAR_RGD_KODE
                    END AS REF_GOLDAR_RGD_KODE,
                CASE WHEN a.REF_GOLDAR_RGD_KODE_KONF IS NOT NULL THEN f.RGD_NAMA
                    WHEN GOLDAR_CROSS.GOLDAR_KODE IS NOT NULL THEN GOLDAR_CROSS.GOLDAR_NAMA
                    ELSE f2.RGD_NAMA
                    END AS RGD_NAMA,
                CASE WHEN a.REF_GOLDAR_RGD_KODE_KONF IS NOT NULL THEN a.TLABUDRH_RHESUS_KONF
                    WHEN GOLDAR_CROSS.GOLDAR_KODE IS NOT NULL THEN GOLDAR_CROSS.RHESUS_KODE
                    ELSE a.TLABUDRH_RHESUS
                    END AS TLABUDRH_RHESUS,
                CASE WHEN a.REF_GOLDAR_RGD_KODE_KONF IS NOT NULL THEN CASE WHEN a.TLABUDRH_RHESUS_KONF = '2' THEN 'Negatif' WHEN a.TLABUDRH_RHESUS_KONF = '1' THEN 'Positif' END
                    WHEN GOLDAR_CROSS.GOLDAR_KODE IS NOT NULL THEN GOLDAR_CROSS.RHESUS_NAMA
                    ELSE CASE WHEN a.TLABUDRH_RHESUS = '2' THEN 'Negatif' WHEN a.TLABUDRH_RHESUS = '1' THEN 'Positif' END
                    END AS TLABUDRH_RHESUS_NAMA,
                    
                a.MST_PEGAWAI_MPG_KODE,
                a.TLABUDRH_PENGAMBIL,
                a.TLABUDRH_ISBATAL,
                a.REF_ALASAN_RALS_KODE,
                a.TLABUDRH_KET_BATAL,
                a.MST_PRODUK_MPRO_KODE,
                b.MPRO_NAMA,
                d.MSR_NAMA,
                e.RKLS_NAMA,
                g.MPG_NAMA,
                g.MPG_GELAR_DEPAN,
                g.MPG_GELAR_BELAKANG,
                h.MINS_NAMA,
                h.MINS_LABEL,
                i.RALS_NAMA,
                to_char(DISTRIBUSI.TDLD_TGL_DISTRIBUSI, 'DD-MM-YYYY hh24:mi:ss') as TANGGALPAKAI,
                (select count(*) from DET_TRANS_LABU_DARAH where TR_DIST_LABU_DRH_TDLD_ID = DISTRIBUSI.TDLD_ID AND TRANS_LABU_DARAH_TLABUDRH_ID = a.TLABUDRH_ID AND DTLABUDRH_IS_RETUR = '0' AND DTLABUDRH_IS_BATAL = '0') as JUMLAH,
                DISTRIBUSI.TDLD_ID
            FROM TRANS_LABU_DARAH a
            LEFT JOIN MST_PRODUK b ON a.MST_PRODUK_MPRO_KODE = b.MPRO_KODE
            LEFT JOIN TRANS_RUANG_RAWAT c ON a.TRANS_RUANG_RAWAT_TRRWT_ID = c.TRRWT_ID
            LEFT JOIN MST_RUANG d ON c.MST_RUANG_MSR_KODE = d.MSR_KODE
            LEFT JOIN REF_KELAS e ON c.REF_KELAS_RKLS_KODE = e.RKLS_KODE

            LEFT JOIN REF_GOLDAR f ON a.REF_GOLDAR_RGD_KODE_KONF = f.RGD_KODE
            LEFT JOIN REF_GOLDAR f2 ON a.REF_GOLDAR_RGD_KODE = f2.RGD_KODE

            LEFT JOIN MST_PEGAWAI g ON a.MST_PEGAWAI_MPG_KODE = g.MPG_KODE
            LEFT JOIN MST_UNIT_INSTALASI h ON a.MST_UNIT_INSTALASI_MINS_KODE = h.MINS_KODE
            LEFT JOIN REF_ALASAN i ON a.REF_ALASAN_RALS_KODE = i.RALS_KODE
            LEFT JOIN (
                SELECT
                    SUB_TCU.TRANS_LABU_DRH_TLABUDRH_ID,
                    TUGDU.REF_GOLDAR_RGD_KODE GOLDAR_KODE,
                    RGD.RGD_NAMA GOLDAR_NAMA,
                    TUGDU.TUGDU_RHESUS RHESUS_KODE,
                    CASE WHEN TUGDU.TUGDU_RHESUS = '1' THEN 'Positif' WHEN TUGDU.TUGDU_RHESUS = '2' THEN 'Negatif' END AS RHESUS_NAMA,
                    ROW_NUMBER() OVER (PARTITION BY SUB_TCU.TRANS_LABU_DRH_TLABUDRH_ID ORDER BY SUB_TCU.TCU_ID DESC) RN
                FROM TRANS_CROSSMATCH_UPTD SUB_TCU
                LEFT JOIN(
                    SELECT
                        SUB_TUGDU.TRANS_CROSSMATCH_UPTD_TCU_ID,
                        SUB_TUGDU.TUGDU_ID,
                        SUB_TUGDU.REF_GOLDAR_RGD_KODE,
                        SUB_TUGDU.TUGDU_RHESUS,
                        ROW_NUMBER() OVER (PARTITION BY SUB_TUGDU.TRANS_CROSSMATCH_UPTD_TCU_ID ORDER BY SUB_TUGDU.TUGDU_ID DESC) RN
                    FROM TRANS_UJI_GOLONGAN_DARAH_UPTD SUB_TUGDU
                    WHERE nvl(SUB_TUGDU.TUGDU_ISBATAL, '0') = '0'
                    ) TUGDU ON TUGDU.TRANS_CROSSMATCH_UPTD_TCU_ID = SUB_TCU.TCU_ID AND TUGDU.RN = '1'
                LEFT JOIN REF_GOLDAR RGD ON RGD.RGD_KODE = TUGDU.REF_GOLDAR_RGD_KODE
                WHERE nvl(SUB_TCU.TCU_ISBATAL, '0') = '0'
            ) GOLDAR_CROSS ON GOLDAR_CROSS.TRANS_LABU_DRH_TLABUDRH_ID = a.TLABUDRH_ID AND GOLDAR_CROSS.RN = '1'
            LEFT JOIN (
                SELECT
                    DTLD.TRANS_LABU_DARAH_TLABUDRH_ID,
                    DTLD.TR_DIST_LABU_DRH_TDLD_ID,
                    TDLD.TDLD_ID,
                    TDLD.TDLD_TGL_DISTRIBUSI,
                    ROW_NUMBER() OVER (PARTITION BY DTLD.TRANS_LABU_DARAH_TLABUDRH_ID, DTLD.TR_DIST_LABU_DRH_TDLD_ID ORDER BY DTLD.DTLABUDRH_ID DESC) RN
                FROM DET_TRANS_LABU_DARAH DTLD
                LEFT JOIN TRANS_DISTRIBUSI_LABU_DARAH TDLD ON TDLD.TDLD_ID = DTLD.TR_DIST_LABU_DRH_TDLD_ID
            ) DISTRIBUSI ON DISTRIBUSI.TRANS_LABU_DARAH_TLABUDRH_ID = a.TLABUDRH_ID AND DISTRIBUSI.RN = '1'
            WHERE a.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kode . "' 
                AND A.MST_PRODUK_MPRO_KODE IS NOT NULL 
            ORDER BY a.TLABUDRH_TGL_REQ DESC
        ";
        $query = $this->db->query($sql);
        return $query->result();
    }

    // 21-12-2021
    public function getLabuDarah_backup($id){
        $sql = "SELECT TLABUDRH_KET_BATAL,REF_ALASAN_RALS_KODE,TLABUDRH_ID,MST_UNIT_INSTALASI_MINS_KODE,MST_PRODUK_MPRO_KODE, to_char(TLABUDRH_TGL_REQ, 'DD-MM-YYYY hh:mm:ss') as TANGGALREQUEST, TLABUDRH_PENGAMBIL, MST_PEGAWAI_MPG_KODE, TLABUDRH_ISBATAL,
				TLABUDRH_RHESUS,
				CASE WHEN TLABUDRH_RHESUS = '2' THEN 'Negatif' ELSE 'Positif' END AS TLABUDRH_RHESUS_NAMA, -- Data rhesus di table diganti kode 1=Positif dan 2 = Negatif
				REF_GOLDAR_RGD_KODE, TLABUDRH_NO
                ,(SELECT COUNT(*) FROM DET_TRANS_LABU_DARAH WHERE DTLABUDRH_IS_RETUR = '0' AND DTLABUDRH_IS_BATAL = '0' AND TRANS_LABU_DARAH_TLABUDRH_ID = ".$id.") AS JUMLAH, to_char(TLABUDRH_TGL_PAKAI, 'DD-MM-YYYY hh:mm:ss') as TANGGALPAKAI
                FROM TRANS_LABU_DARAH
                WHERE TLABUDRH_ID = ".$id."
                ORDER BY TANGGALREQUEST ASC";
        $query = $this->db->query($sql);
                
        return $query;
    }

    // analis = mas Ade, tgl 2022-02-08
    public function getLabuDarah_backup2($id, $id_distribusi) {
        $sql = "
            SELECT
                TLABUDRH_KET_BATAL,
                REF_ALASAN_RALS_KODE,
                TLABUDRH_ID,
                MST_UNIT_INSTALASI_MINS_KODE,
                MST_PRODUK_MPRO_KODE,
                to_char(TLABUDRH_TGL_REQ, 'DD-MM-YYYY hh:mm:ss') as TANGGALREQUEST,
                TLABUDRH_PENGAMBIL,
                MST_PEGAWAI_MPG_KODE,
                TLABUDRH_ISBATAL,
                TLABUDRH_RHESUS,
                CASE WHEN TLABUDRH_RHESUS = '2' THEN 'Negatif' ELSE 'Positif' END AS TLABUDRH_RHESUS_NAMA,
                REF_GOLDAR_RGD_KODE,
                TLABUDRH_NO,
                (
                SELECT COUNT(*)
                FROM DET_TRANS_LABU_DARAH
                WHERE DTLABUDRH_IS_RETUR = '0'
                    AND DTLABUDRH_IS_BATAL = '0'
                    AND TRANS_LABU_DARAH_TLABUDRH_ID = '" . $id . "'
                    AND TR_DIST_LABU_DRH_TDLD_ID = '" . $id_distribusi . "'
                ) AS JUMLAH,
                to_char(TLABUDRH_TGL_PAKAI, 'DD-MM-YYYY hh:mm:ss') as TANGGALPAKAI
            FROM TRANS_LABU_DARAH
            WHERE TLABUDRH_ID = '" . $id . "'
            ORDER BY TANGGALREQUEST ASC
        ";
        $query = $this->db->query($sql);                
        return $query;
    }

    public function getLabuDarah($id, $id_distribusi) {
        if ($id_distribusi && $id_distribusi != '') {
            $whereDistribusi = "AND TR_DIST_LABU_DRH_TDLD_ID = '" . $id_distribusi . "'";
        } else {
            $whereDistribusi = "AND TR_DIST_LABU_DRH_TDLD_ID IS NULL";
        }
        $sql = "
            SELECT
                TLABUDRH_KET_BATAL,
                REF_ALASAN_RALS_KODE,
                TLABUDRH_ID,
                MST_UNIT_INSTALASI_MINS_KODE,
                MST_PRODUK_MPRO_KODE,
                to_char(TLABUDRH_TGL_REQ, 'DD-MM-YYYY hh:mm:ss') as TANGGALREQUEST,
                TLABUDRH_PENGAMBIL,
                MST_PEGAWAI_MPG_KODE,
                TLABUDRH_ISBATAL,
                TLABUDRH_RHESUS,
                CASE WHEN TLABUDRH_RHESUS = '2' THEN 'Negatif' ELSE 'Positif' END AS TLABUDRH_RHESUS_NAMA,
                REF_GOLDAR_RGD_KODE,
                TLABUDRH_NO,
                (
                SELECT COUNT(*)
                FROM DET_TRANS_LABU_DARAH
                WHERE DTLABUDRH_IS_RETUR = '0'
                    AND DTLABUDRH_IS_BATAL = '0'
                    AND TRANS_LABU_DARAH_TLABUDRH_ID = '" . $id . "'
                    $whereDistribusi
                ) AS JUMLAH,
                to_char(TLABUDRH_TGL_PAKAI, 'DD-MM-YYYY hh:mm:ss') as TANGGALPAKAI
            FROM TRANS_LABU_DARAH
            WHERE TLABUDRH_ID = '" . $id . "'
            ORDER BY TANGGALREQUEST ASC
        ";
        $query = $this->db->query($sql);                
        return $query;
    }

    // 21-12-2021
    public function getDetailLabuDarah_backup($id){
        $sql = "SELECT b.jumlah_retur, a.DTLABUDRH_ID, a.DTLABUDRH_NO_KANTONG, a.DTLABUDRH_IS_RETUR, a.DTLABUDRH_IS_BATAL
                FROM DET_TRANS_LABU_DARAH a, (select count(*) as jumlah_retur from DET_TRANS_LABU_DARAH where DTLABUDRH_IS_RETUR = 0 AND TRANS_LABU_DARAH_TLABUDRH_ID = ".$id.") b
                WHERE a.TRANS_LABU_DARAH_TLABUDRH_ID = ".$id." ORDER BY a.DTLABUDRH_ID ASC";
        $query = $this->db->query($sql);
                
        return $query;
    }

    // analis = mas Ade, tgl 2022-02-08
    public function getDetailLabuDarah_backup2($id, $id_distribusi) {
        $sql = "
            SELECT
                DTLD.DTLABUDRH_ID,
                DTLD.DTLABUDRH_NO_KANTONG,
                DTLD.DTLABUDRH_IS_RETUR,
                DTLD.DTLABUDRH_IS_BATAL
            FROM DET_TRANS_LABU_DARAH DTLD
            LEFT JOIN TRANS_DISTRIBUSI_LABU_DARAH TDLD ON TDLD.TDLD_ID = DTLD.TR_DIST_LABU_DRH_TDLD_ID
            WHERE TDLD.TDLD_ID = '" . $id_distribusi . "'
            AND DTLD.TRANS_LABU_DARAH_TLABUDRH_ID = '" . $id . "'
        ";
        $query = $this->db->query($sql);
        return $query;
    }

    public function getDetailLabuDarah($id, $id_distribusi) {
        if ($id_distribusi && $id_distribusi != '') {
            $whereDistribusi = "AND DTLD.TR_DIST_LABU_DRH_TDLD_ID = '" . $id_distribusi . "'";
        } else {
            $whereDistribusi = "AND DTLD.TR_DIST_LABU_DRH_TDLD_ID IS NULL";
        }
        $sql = "
            SELECT
                DTLD.DTLABUDRH_ID,
                DTLD.DTLABUDRH_NO_KANTONG,
                DTLD.DTLABUDRH_IS_RETUR,
                DTLD.DTLABUDRH_IS_BATAL
            FROM DET_TRANS_LABU_DARAH DTLD
            WHERE DTLD.TRANS_LABU_DARAH_TLABUDRH_ID = '" . $id . "'
                $whereDistribusi
        ";
        $query = $this->db->query($sql);
        return $query;
    }

    public function getDetailLabuDarahGroupBy($id){
        $sql = 'SELECT count(*) as jumlah,DTLABUDRH_NO_PAKAI, REF_JENIS_DARAH_RJDRH_KODE FROM DET_TRANS_LABU_DARAH WHERE DTLABUDRH_IS_RETUR = \'0\' AND DTLABUDRH_IS_BATAL = \'0\' AND TRANS_LABU_DARAH_TLABUDRH_ID = '.$id.' GROUP BY REF_JENIS_DARAH_RJDRH_KODE,DTLABUDRH_NO_PAKAI ORDER BY REF_JENIS_DARAH_RJDRH_KODE DESC';
        $query = $this->db->query($sql);
        return $query;
    }

    public function isDetail($id='') {
        $this->db->select('mplabu_is_detail');
        $this->db->from('mst_produk_labu_darah');
        $this->db->where('mplabu_mpro_kode',$id);
        $query = $this->db->get()->row();
        return $query->MPLABU_IS_DETAIL;
    }

    public function getAllProdukLabuDarah() {
        $sql = "SELECT MPRO_KODE, MPRO_NAMA FROM MST_PRODUK_LABU_DARAH
                JOIN MST_PRODUK ON MST_PRODUK.MPRO_KODE = MST_PRODUK_LABU_DARAH.MPLABU_MPRO_KODE
                WHERE MPLABU_ISAKTIF = '1'
                    AND MPRO_ISAKTIF = '1'
                ORDER BY MPLABU_NOURUT ASC";
        $query = $this->db->query($sql)->result();
        return $query;
    }

    public function getAllJenisDarah() {
        $this->db->select('RJDRH_KODE,RJDRH_NAMA');
        $this->db->from('ref_jenis_darah');
        $query = $this->db->get()->result();
        return $query;   
    }

    public function insertLabuDarah($data='',$tanggal_request='',$tanggal_pakai='',$detil='',$kelas_kunjungan=''){
        $tgl_sekarang = date('d-m-Y H:i:s');
        $this->db->trans_begin();
        //SELECT  FROM dual;
        $this->db->select('SC_TRANS_LABU_DARAH.NEXTVAL as TRANS_LABU_DARAH_ID');
        $this->db->from('dual');
        $labudarah = $this->db->get()->row();
        $id = $labudarah->TRANS_LABU_DARAH_ID;

        //SELECT  FROM dual;
        $this->db->select('SC_TRANS_PLY_PASIEN.NEXTVAL as TPPAS_ID');
        $this->db->from('dual');
        $pelayanan = $this->db->get()->row();
        $idPelayanan = $pelayanan->TPPAS_ID;
        //insert ke trans_pelayanan_pasien
        if (!empty($detil)) {
            $jumlahkantong = count($detil);

            //get tarif
            $produk_kode = $data['MST_PRODUK_MPRO_KODE'];
            $sqltarif = "SELECT MT_TARIF FROM MST_TARIF WHERE MST_PRODUK_MPRO_KODE = '".$produk_kode."' AND REF_KELAS_RLKS_KODE = '".$kelas_kunjungan."'
                        AND MT_TGL_AWAL <= to_date('".$tanggal_pakai."', 'dd-mm-yyyy hh24:mi:ss')
                        AND MT_TGL_AKHIR >= to_date('".$tanggal_pakai."', 'dd-mm-yyyy hh24:mi:ss')
                        AND MT_ISAKTIF = 1";
            $tarif = $this->db->query($sqltarif)->result();
            if (!empty($tarif[0]->MT_TARIF)) {
                $harga = $jumlahkantong * $tarif[0]->MT_TARIF;
            }else{
                $sqltarif = "SELECT MT_TARIF FROM MST_TARIF WHERE MST_PRODUK_MPRO_KODE = '".$produk_kode."'  AND REF_KELAS_RLKS_KODE = '00'
                        AND MT_TGL_AWAL <= to_date('".$tanggal_pakai."', 'dd-mm-yyyy hh24:mi:ss')
                        AND MT_TGL_AKHIR >= to_date('".$tanggal_pakai."', 'dd-mm-yyyy hh24:mi:ss')
                        AND MT_ISAKTIF = 1";
                $tarif = $this->db->query($sqltarif)->result();
                if (!empty($tarif[0]->MT_TARIF)) {
                    $harga = $jumlahkantong * $tarif[0]->MT_TARIF;
                }else{
                    $harga = '';
                }
            }
            //insert trans_pelayanan_pasien
            $sql_pelayanan = "INSERT INTO  TRANS_PELAYANAN_PASIEN (
                    TPPAS_ID, TPPAS_NOREG, TPPAS_NOMR, 
                    TPPAS_QTY, TPPAS_TGL_PLY, TPPAS_HARGA, 
                    TPPAS_STATUS_BATAL, TPPAS_INSERTDATE, TRANS_KUNJ_PASIEN_TKPAS_ID, 
                    MST_PRODUK_MPRO_KODE, TPPAS_USERINSERT,
                    MST_UNIT_INSTALASI_MINS_KODE,TRANS_RUANG_RAWAT_TRRWT_ID) 
                VALUES (
                    '".$idPelayanan."','".$data['TLABUDRH_NOREG']."','".$data['TLABUDRH_NOMR']."',
                    '".$jumlahkantong."',to_date('".$tanggal_pakai."', 'dd-mm-yyyy hh24:mi:ss'),'".$harga."',
                    '0',
                    SYSDATE,
                    '".$data['TRANS_KUNJ_PASIEN_TKPAS_ID']."',
                    '".$data['MST_PRODUK_MPRO_KODE']."',
                    '".$data['TLABUDRH_USERUPDATE']."',
                    '".$data['MST_UNIT_INSTALASI_MINS_KODE']."',
                    '".$data['TRANS_RUANG_RAWAT_TRRWT_ID']."')";
            $this->db->query($sql_pelayanan);
        }

        $data = array_merge($data,array('TLABUDRH_ID' => $id,'TLABUDRH_TPPAS_ID' => $idPelayanan));
        if (!empty($tanggal_request)) {
            $this->db->set('tlabudrh_tgl_req', "to_date('$tanggal_request', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
        }
        if (!empty($tanggal_pakai)) {
            $this->db->set('tlabudrh_tgl_pakai', "to_date('$tanggal_pakai', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
        }
        $this->db->set('tlabudrh_lastupdate', "to_date('".$tgl_sekarang."', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
        $this->db->insert('trans_labu_darah', $data);
        $id_TLDRH = NULL;
        if ($this->db->affected_rows() > 0) {
            $id_TLDRH = TRUE;
        }

        //insert ke detil labu darah
        //cek dulu jika produk labu darah mempunyai detail
        $punyaDetil = $this->isDetail($data['MST_PRODUK_MPRO_KODE']);
        if (!empty($detil) && $punyaDetil) {
            $id_DTLTLDRH = NULL;
            $count = count($detil);
            for ($i=0; $i < $count; $i++) { 
                $detil[$i] = array_merge($detil[$i],array('TRANS_LABU_DARAH_TLABUDRH_ID' => $id));
                if (!empty($detil_tanggal[$i])) {
                    $this->db->set('dtlabudrh_tgl_pakai', "to_date('".$detil_tanggal[$i]['DTLABUDRH_TGL_PAKAI']."', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
                }
                $this->db->set('dtlabudrh_id', 'SC_DET_TRANS_LABU_DARAH.nextval', FALSE);
                $this->db->set('dtlabudrh_lastupdate', "to_date('".$tgl_sekarang."', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
                $this->db->insert('det_trans_labu_darah', $detil[$i], FALSE);
             
                if ($this->db->affected_rows() > 0) {
                    $id_DTLTLDRH = TRUE;
                }
            }
        }

        $id_DTLTLDRH = TRUE;
        if ($this->db->trans_status() === FALSE && $id_TLDRH == NULL || $id_DTLTLDRH == NULL) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function updatePelayanan($idLabu='',$kelas_kunjungan=''){
        $tgl_sekarang = date('d-m-Y H:i:s');
        $this->db->trans_begin();

        $sql = "SELECT 
                    TLABUDRH_TPPAS_ID,
                    MST_PRODUK_MPRO_KODE,
                    TO_CHAR(TLABUDRH_TGL_PAKAI,'DD-MM-YYYY HH24:MI:SS') AS TGL_PAKAI,
                    (SELECT COUNT(*) FROM DET_TRANS_LABU_DARAH WHERE TRANS_LABU_DARAH_TLABUDRH_ID = ".$idLabu." AND DTLABUDRH_IS_RETUR = 0) AS JUMLAH
                FROM
                    TRANS_LABU_DARAH
                WHERE
                    TLABUDRH_ID =".$idLabu;
        $res = $this->db->query($sql)->result();
        $jumlahkantong = $res[0]->JUMLAH;
        $produk_kode = $res[0]->MST_PRODUK_MPRO_KODE;
        $TPPAS_ID = $res[0]->TLABUDRH_TPPAS_ID;
        $tanggal_pakai = $res[0]->TGL_PAKAI;

        //get tarif
        $sqltarif = "SELECT MT_TARIF FROM MST_TARIF WHERE MST_PRODUK_MPRO_KODE = '".$produk_kode."' AND REF_KELAS_RLKS_KODE = '".$kelas_kunjungan."'
                    AND MT_TGL_AWAL <= to_date('".$tanggal_pakai."', 'dd-mm-yyyy hh24:mi:ss')
                    AND MT_TGL_AKHIR >= to_date('".$tanggal_pakai."', 'dd-mm-yyyy hh24:mi:ss')
                    AND MT_ISAKTIF = 1";
        $tarif = $this->db->query($sqltarif)->result();
        if (!empty($tarif[0]->MT_TARIF)) {
            $harga = $jumlahkantong * $tarif[0]->MT_TARIF;
        }else{
            $sqltarif = "SELECT MT_TARIF FROM MST_TARIF WHERE MST_PRODUK_MPRO_KODE = '".$produk_kode."'  AND REF_KELAS_RLKS_KODE = '00'
                    AND MT_TGL_AWAL <= to_date('".$tanggal_pakai."', 'dd-mm-yyyy hh24:mi:ss')
                    AND MT_TGL_AKHIR >= to_date('".$tanggal_pakai."', 'dd-mm-yyyy hh24:mi:ss')
                    AND MT_ISAKTIF = 1";
            $tarif = $this->db->query($sqltarif)->result();
            if (!empty($tarif[0]->MT_TARIF)) {
                $harga = $jumlahkantong * $tarif[0]->MT_TARIF;
            }else{
                $harga = '';
            }
        }

        $sql = "UPDATE TRANS_PELAYANAN_PASIEN SET TPPAS_HARGA = '".$harga."', TPPAS_QTY = '".$jumlahkantong."',TPPAS_LASTUPDATE = SYSDATE WHERE TPPAS_ID = ".$TPPAS_ID;
        $this->db->query($sql);
        
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function updateLabuDarah($data=''){
        $tgl_sekarang = date('d-m-Y H:i:s');
        $this->db->trans_begin();

        $this->db->where('tlabudrh_id',$data['id']);
        $this->db->update('trans_labu_darah', $data['data']);

        $sql = 'UPDATE TRANS_LABU_DARAH SET TLABUDRH_BATALDATE = SYSDATE WHERE TLABUDRH_ID = '.$data['id'];
        $sql = 'UPDATE TRANS_PELAYANAN_PASIEN SET TPPAS_STATUS_BATAL = 1, TPPAS_USERBATAL = '.$data['data']['TLABUDRH_USERBATAL'].', TPPAS_BATALDATE = SYSDATE WHERE TPPAS_ID = (SELECT TLABUDRH_TPPAS_ID FROM TRANS_LABU_DARAH WHERE TLABUDRH_ID = '.$data['id'].')';
        $this->db->query($sql);
        
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function updateLabuDarahDetail($data=''){
        $tgl_sekarang = date('d-m-Y H:i:s');
        $this->db->trans_begin();

        $count = count($data['data']);
        for ($i=0; $i < $count; $i++) { 
            if (!empty($data['id'][$i])) {
                $this->db->where('dtlabudrh_id',$data['id'][$i]);
                $this->db->update('det_trans_labu_darah', $data['data'][$i]);
                $sql = "UPDATE DET_TRANS_LABU_DARAH SET DTLABUDRH_LASTUPDATE = SYSDATE WHERE DTLABUDRH_ID = ".$data['id'][$i];
                $this->db->query($sql);
            }
        }   

        //cek jika ada input baru ketika update
        if (!empty($data['add']) && !empty($data['tlabudrh_id'])) {
            $count = count($data['add']);
            for ($i=0; $i < $count; $i++) { 
                $this->db->set('dtlabudrh_id', 'SC_DET_TRANS_LABU_DARAH.nextval', FALSE);
                $this->db->set('dtlabudrh_lastupdate', "to_date('".$tgl_sekarang."', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
                $this->db->insert('det_trans_labu_darah', $data['add'][$i], FALSE);
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function getTagihan($noreg,$page=0,$maxBaris = 15) {
        if ($page > 0) {
            $halaman_awal = ($page-1) * $maxBaris;
            $halaman_akhir = $page * $maxBaris; //15 jumlah baris tindakan yang akan dicetak
            
            $rownum = 'WHERE RNM > '.$halaman_awal.' AND RNM <='.$halaman_akhir;
            
        }else{
            $rownum = '';
        }
        $sql = "SELECT * FROM(
                SELECT temp.*, ROWNUM RNM FROM(
                SELECT d.MINS_LABEL
                    ,c.MPRO_NAMA
                    ,to_char(a.TLABUDRH_TGL_PAKAI, 'dd-mm-yyyy hh24:mi:ss') AS TANGGALPAKAI
                    ,to_char(b.TPPAS_TGL_PLY, 'dd-mm-yyyy hh24:mi:ss') AS TANGGALPELAYANAN
                    ,b.TPPAS_QTY
                    ,b.TPPAS_HARGA
                    ,INITCAP(TPLYY.MPG_NAMA) MPG_NAMA
                    ,a.TLABUDRH_TGL_PAKAI
                FROM TRANS_LABU_DARAH a
                INNER JOIN TRANS_PELAYANAN_PASIEN b ON b.TPPAS_ID = a.TLABUDRH_TPPAS_ID
                LEFT JOIN (
                    SELECT TPLY.TRN_PLYNN_PSN_TPPAS_ID
                        ,listagg(MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG_GELAR_BELAKANG, '|') WITHIN
                    GROUP (
                            ORDER BY MPG.MPG_NAMA
                            ) MPG_NAMA
                    FROM TRANS_PELAKSANA_PLY TPLY
                    INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPLY.MST_PEG_MPG_KODE
                    GROUP BY TPLY.TRN_PLYNN_PSN_TPPAS_ID
                    ) TPLYY ON b.TPPAS_ID = TPLYY.TRN_PLYNN_PSN_TPPAS_ID

                INNER JOIN MST_PRODUK c ON c.MPRO_KODE = a.MST_PRODUK_MPRO_KODE
                INNER JOIN MST_UNIT_INSTALASI d ON d.MINS_KODE = a.MST_UNIT_INSTALASI_MINS_KODE
                WHERE a.TLABUDRH_NOREG = '".$noreg."'
                    AND NVL(b.TPPAS_STATUS_BATAL,0) != 1 ORDER BY TLABUDRH_TGL_PAKAI ASC) temp) ".$rownum;
        $result = $this->db->query($sql)->result();
        return $result;
    }
    
    public function getTotalBarisTagihan($noreg) {
        $sql = "SELECT COUNT(*) AS TOTALDATA,SUM(b.TPPAS_HARGA) AS TOTALHARGA
                FROM TRANS_LABU_DARAH a
                JOIN TRANS_PELAYANAN_PASIEN b ON b.TPPAS_ID = a.TLABUDRH_TPPAS_ID
                JOIN MST_PRODUK c ON c.MPRO_KODE = a.MST_PRODUK_MPRO_KODE
                JOIN MST_UNIT_INSTALASI d ON d.MINS_KODE = a.MST_UNIT_INSTALASI_MINS_KODE
                WHERE a.TLABUDRH_NOREG ='".$noreg."' AND NVL(b.TPPAS_STATUS_BATAL,0) != 1";
        $result = $this->db->query($sql)->row();
        return $result;
    }

    public function cariPasien($cari) {
        $addWhere = "";
        if ($cari['cek_tgl_reg'] == '1') {
            $addWhere .= " AND to_char(TKPAS_TGL_REG, 'DD-MON-YY') BETWEEN '".$cari['tgl_awal'] ."' AND '".$cari['tgl_akhir']. "' ";
        }
        if ($cari['cek_no_reg'] == '1') {
            $addWhere .= " AND t.TKPAS_NOREG like '%" . $cari['no_reg'] . "%'";
        }
        if ($cari['cek_no_rm'] == '1') {
            $addWhere .= " AND p.MPAS_NORM like '%" . $cari['no_rm'] . "%'";  //= '" . $cari['no_rm'] . "'";
        }
        if ($cari['cek_nama'] == '1') {
            $addWhere .= " AND lower(p.MPAS_NAMA) like lower('%" . $cari['cari_nama'] . "%')";
        }
        if (!empty($cari['cek_pasien_luar']) && $cari['cek_pasien_luar'] == '1') {
            $addWhere .= " AND t.TKPAS_NOMR like 'x%' AND p.MPAS_NAMA like '" . $cari['pasien_luar_nama'] . "%'";
        }
        if (!empty($cari['cek_ruang_rawat']) && $cari['cek_ruang_rawat'] == '1') {
            $addWhere .= " AND mr.MSR_KODE = '" . $cari['kode_ruang_rawat'] . "'";
        }
        if (!empty($cari['cek_jenis_pelayanan']) && $cari['cek_jenis_pelayanan'] == '1') {
            $addWhere .= " AND t.REF_JENIS_PELAYANAN_RJPLY_KODE like '" . $cari['kode_pelayanan'] . "%'";
        }
        if (!empty($cari['cek_poliklinik']) && $cari['cek_poliklinik'] == '1') {
            $addWhere .= " AND t.MST_UNIT_INSTALASI_MINS_KODE like '" . $cari['kode_poli'] . "%'";
        }
        if (!empty($cari['cek_sub_poliklinik']) && $cari['cek_sub_poliklinik'] == '1') {
            $addWhere .= " AND t.MST_UNIT_INSTALASI_MINS_KODE = '" . $cari['kode_sub_poli'] . "'";
        }
        if (!empty($cari['cek_cara_bayar']) && $cari['cek_cara_bayar'] == '1') {
            $addWhere .= " AND SUBSTR(rcb.RCB_PARENT,1,1) = '" . $cari['kode_cara_bayar'] . "'";
        }
        if (!empty($cari['from_resep']) && $cari['from_resep'] == 1) {
            $addWhere .= " AND mui2.MINS_KODE IN ('01','02','03')";
        }
        $addWhere .= " AND t.REF_JENIS_PELAYANAN_RJPLY_KODE not in ('04','01')";
        
        $sql = "SELECT
                t.TKPAS_ID,
                t.TKPAS_NOREG,
                t.MST_UNIT_INSTALASI_MINS_KODE,
                TO_CHAR(t.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TKPAS_TGL_REG,
                p.MPAS_NORM,
                initcap(p.MPAS_NAMA) AS MPAS_NAMA,
                p.MPAS_TGL_LHR,
                p.MPAS_GENDER,
                p.MPAS_UMUR_PERKIRAAN,
                d.RGD_NAMA,
                initcap(mui2.MINS_NAMA) AS JENIS_PELAYANAN,
                initcap(mui2.MINS_KODE) AS KODE_JENIS_PELAYANAN,
                initcap(rstp1.RSKPAS_NAMA) as PELAYANAN,
                initcap(rstp2.RSKPAS_NAMA) as BAYAR,
                rcb.RCB_KODE,
                rcb.RCB_NAMA as NAMA_CARA_BAYAR,
                t.MST_PEGAWAI_MPG_KODE,
                NVL(mr.MSR_NAMA, mui.MINS_NAMA) RUANG_POLI,
                CASE 
                    WHEN mpg.MPG_KODE IS NOT NULL 
                    THEN (mpg.MPG_GELAR_DEPAN || ' ' || mpg.MPG_NAMA || ' ' || mpg.MPG_GELAR_BELAKANG)
                    ELSE t.TKPAS_NAMA_DR
                END as NAMA_DOKTER
                FROM
                TRANS_KUNJ_PASIEN t
                LEFT JOIN MST_PASIEN p ON p.MPAS_NORM = t.TKPAS_NOMR
                LEFT JOIN REF_GOLDAR d ON d.RGD_KODE = p.REF_GOLDAR_RGD_KODE
                LEFT JOIN MST_UNIT_INSTALASI mui ON mui.MINS_KODE = t.MST_UNIT_INSTALASI_MINS_KODE
                LEFT JOIN MST_UNIT_INSTALASI mui2 ON mui2.MINS_KODE = SUBSTR (t.MST_UNIT_INSTALASI_MINS_KODE, 1, 2)
                LEFT JOIN TRANS_STATUS_KUNJ_PASIEN tstp ON tstp.TSKPAS_NOREG = t.TKPAS_NOREG
                LEFT JOIN REF_STATUS_KUNJ_PASIEN rstp1 ON rstp1.RSKPAS_KODE = tstp.REF_STATUS_KUNJ_KODE_PLY
                LEFT JOIN REF_STATUS_KUNJ_PASIEN rstp2 ON rstp2.RSKPAS_KODE = tstp.REF_STATUS_KUNJ_KODE_BYR
                LEFT JOIN TRANS_RUANG_RAWAT trr ON trr.TRANS_KUNJ_PASIEN_TKPAS_ID = t.TKPAS_ID
                LEFT JOIN MST_RUANG mr ON mr.MSR_KODE = trr.MST_RUANG_MSR_KODE
                LEFT JOIN TRANS_CARA_BAYAR tcb ON tcb.TRANS_KUNJ_PASIEN_TKPAS_ID = t.TKPAS_ID
                LEFT JOIN REF_CARA_BAYAR rcb ON rcb.RCB_KODE = tcb.REF_CR_BYR_RCB_KODE
                LEFT JOIN MST_PEGAWAI mpg ON mpg.MPG_KODE = t.MST_PEGAWAI_MPG_KODE
                WHERE t.TKPAS_ID <> 0 " . $addWhere . "  AND TKPAS_ISBATAL IS NULL OR TKPAS_ISBATAL = '0' 

                ORDER BY t.TKPAS_TGL_REG DESC ";

        $data = $this->db->query($sql);
        if ($data->num_rows() > 0) {
            return $data->result();
        } else {
            return NULL;
        }
    }

    public function getAllBedRawat(){
        $this->db->select("MBRWT_KODE, MBRWT_NO");
        $this->db->order_by("mbrwt_kode","ASC");
        $res = $this->db->get('MST_BED_RWT')->result();
        return $res;
    }

    public function isStop($noreg=''){
        $this->db->select('COUNT(TSHRWT_ID) AS TOTAL');
        $this->db->where('tshrwt_noreg',$noreg);
        $res = $this->db->get('TRANS_STOP_HARI_RAWAT')->row();
        if (!empty($res->TOTAL) && $res->TOTAL > 0) {
            return '1';
        }else{
            return '0';
        }
    }

    /**
     * fungsi get data pribadi for cetak tindakan medis
     */
    public function getDataPribadiCetakTindakanMedis($idKunjungan) {
        $data = $this->db->query("
                    SELECT  TKP.TKPAS_NOMR,
                            TKP.TKPAS_NOREG,
                            TKP.REF_JENIS_PELAYANAN_RJPLY_KODE,
                            TO_CHAR(TKP.TKPAS_TGL_REG, 'DD/MM/YYYY HH24:MI:SS') AS TKPAS_TGL_REG,
                            INITCAP(MP.MPAS_NAMA) MPAS_NAMA,
                            TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') AS MPAS_TGL_LHR,
                            TRUNC (( (TRUNC (SYSDATE) - TRUNC (MP.MPAS_TGL_LHR)) / 365.25),0) UMUR,
                            INITCAP(MP.MPAS_ALAMAT) MPAS_ALAMAT,
                            MUI.MINS_NAMA,
                            RCB_KODE,
                            RCB_NAMA,
                            INITCAP(TMPA.TPAWAL_KET_DIAG) TPAWAL_KET_DIAG
                    FROM TRANS_KUNJ_PASIEN TKP
                    JOIN(
                            SELECT
                                tcb.TRANS_KUNJ_PASIEN_TKPAS_ID ,
                                listagg(
                                    b.RCB_NAMA ,
                                    ', '
                                ) WITHIN GROUP(
                                ORDER BY
                                    b.RCB_NAMA
                                ) RCB_NAMA,
                                listagg(
                                    b.RCB_KODE ,
                                    ', '
                                ) WITHIN GROUP(
                                ORDER BY
                                    b.RCB_KODE
                                ) RCB_KODE
                            FROM
                                TRANS_CARA_BAYAR tcb INNER JOIN REF_CARA_BAYAR b
                                    ON tcb.REF_CR_BYR_RCB_KODE = b.RCB_KODE
                            GROUP BY
                                        tcb.TRANS_KUNJ_PASIEN_TKPAS_ID          
                                ) tcb
                                    ON TKP.TKPAS_ID_UTAMA = TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
                    LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
                    LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
                    LEFT JOIN TRANS_MR_PEMERIKSAAN_AWAL TMPA ON TMPA.TPAWAL_NOREG = TKP.TKPAS_NOREG
                    WHERE TKP.TKPAS_ID = '$idKunjungan'  
                ");
        return $data;
    }

    public function cekStatusBayar($idLabu=''){
        $this->db->select('tlabudrh_noreg');
        $this->db->where('tlabudrh_id', $idLabu);
        $noreg = $this->db->get('TRANS_LABU_DARAH')->row();
        $noreg = !empty($noreg->TLABUDRH_NOREG) ? $noreg->TLABUDRH_NOREG : '';

        $this->db->select('RSKP.RSKPAS_KODE');
        $this->db->select('RSKP.RSKPAS_NAMA');
        $this->db->from('TRANS_STATUS_KUNJ_PASIEN TSKP',FALSE);
        $this->db->join('REF_STATUS_KUNJ_PASIEN RSKP', 'RSKP.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR', 'LEFT', FALSE);
        $this->db->where('TSKP.TSKPAS_NOREG', $noreg);
        $status = $this->db->get()->row();

        $this->db->select('COUNT(*) AS TOTAL_BELUM_BAYAR');
        $this->db->where('ttgh_noreg', $noreg);
        $this->db->where('TTGH_TPBYR_NOBAYAR IS NULL', null);
        $statusTagihan = $this->db->get('TRANS_TAGIHAN')->row();

        if (!empty($statusTagihan->TOTAL_BELUM_BAYAR) && $statusTagihan->TOTAL_BELUM_BAYAR > 0) { //belum bayar pelunasan
            $proceed = TRUE;
        } else {
            $proceed = FALSE;
        }

        if (!empty($status->RSKPAS_KODE) && $status->RSKPAS_KODE == '10') { //bayar pelunasan
            $ret = array('proceed'=>$proceed,'status'=>$status->RSKPAS_NAMA,'kode_status'=>$status->RSKPAS_KODE);
        } else {
            $ret = array('proceed'=>$proceed,'status'=>$status->RSKPAS_NAMA,'kode_status'=>$status->RSKPAS_KODE);
        }

        return $ret;
    }
}

?>
