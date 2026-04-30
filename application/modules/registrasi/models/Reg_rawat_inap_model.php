<?php

class reg_rawat_inap_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->db = $this->load->database('registrasi', TRUE);
    }

    public function getAllRuangRawat() {
        $data = $this->db->query("
            SELECT MSR_KODE, MSR_NAMA FROM MST_RUANG ORDER BY MSR_NAMA
            ");
        return $data;
    }

    public function getCaraBayar() {
        $data = $this->db->query("
            SELECT RCB_KODE, RCB_NAMA FROM REF_CARA_BAYAR WHERE RCB_LEVEL = '3' ORDER BY RCB_NAMA ASC
            ");
        return $data;
    }
    
    public function getCaraBayar1() {
        $data = $this->db->query("
            SELECT RCB_KODE, RCB_NAMA FROM REF_CARA_BAYAR WHERE RCB_ISAKTIF = 1 AND RCB_LEVEL = '1' ORDER BY RCB_NAMA ASC
            ");
        return $data;
    }

    public function getAllPekerjaan() {
        $this->db->select('rpk_kode, rpk_nama, rpk_nourut, rpk_isaktif');
        $this->db->from('ref_pekerjaan');
        $this->db->order_by("rpk_nourut", "asc");
        $this->db->order_by("rpk_nama", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getUnitInstalasiByRuang($id_ruang) {
        $this->db->select('MST_UNIT_INST_MINS_KD_REF');
        $this->db->from('MST_RUANG');
        $this->db->where('MSR_KODE', $id_ruang);
        $data = $this->db->get()->row();

        $ret = !empty($data->MST_UNIT_INST_MINS_KD_REF) ? $data->MST_UNIT_INST_MINS_KD_REF : '';

        return $ret;
    }

    public function getAllStatusPerkawinan() {
        $this->db->select('RMA_KODE, RMA_NAMA, RMA_NOURUT, RMA_ISAKTIF');
        $this->db->from('REF_MARITAL');
        $this->db->order_by("RMA_NOURUT", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllStatusPeserta() {
        $this->db->select('RHPST_KODE, RHPST_NAMA, RHPST_ISAKTIF');
        $this->db->from('REF_HUBUNGAN_PESERTA');
        $this->db->where('RHPST_ISAKTIF', '1');
        $this->db->order_by("RHPST_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllAgama() {
        $this->db->select('RAG_KODE, RAG_NAMA, RAG_NOURUT, RAG_ISAKTIF');
        $this->db->from('REF_AGAMA');
        $this->db->order_by("RAG_NOURUT", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllGolongandarah() {
        $this->db->select('RGD_KODE, RGD_NAMA, RGD_NOURUT, RGD_ISAKTIF');
        $this->db->from('REF_GOLDAR');
        $this->db->order_by("RGD_NOURUT", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllGolonganPeserta() {
        $data = $this->db->query("
            SELECT RGP_KODE, RGP_NAMA, RGP_ISAKTIF FROM REF_GOL_PESERTA WHERE RGP_ISAKTIF=1 ORDER BY RGP_NAMA ASC
            ");
        return $data;
    }

    //AKSI JENIS PEGAWAI
    public function getAllJenisPegawai() {
        $data = $this->db->query("
            SELECT RJPG_KODE,RJPG_NAMA FROM REF_JENIS_PEGAWAI WHERE RJPG_ISAKTIF = 1
            ");
        return $data;
    }

    //AKSI GOLONGAN PEGAWAI
    public function getAllGolonganPegawai() {
        $data = $this->db->query("
            SELECT RGPG_KODE,RGPG_NAMA FROM REF_GOLONGAN_PEGAWAI WHERE RGPG_LEVEL = '0'
            ");
        return $data;
    }

    //AKSI GET KELAS KEPERAWATAN
    public function getKelasFasilitas($inst, $gol) {
        $data = $this->ora_call_procedure('GET_KELAS_KEPERAWATAN_FAS', array(
            ':pKodeUnitInst' => $inst,
            ':pKodeGolPegawai' => $gol,
            ':retval' => ''
        ));
        return $data;
    }

    public function getAllPendidikan() {
        $this->db->select('RPE_KODE, RPE_NAMA, RPE_NOURUT, RPE_ISAKTIF');
        $this->db->from('REF_PENDIDIKAN');
        $this->db->order_by("RPE_NOURUT", "asc");
        $data = $this->db->get();
        return $data;
    }

    //JENIS CARA BAYAR (JAMINAN)
    public function getAllJeniscarabayar() {
        $this->db->select('RCB_KODE, RCB_NAMA, RCB_ISAKTIF, RCB_LEVEL, RCB_GROUP, RCB_PARENT');
        $this->db->from('REF_CARA_BAYAR');
        $this->db->order_by("RCB_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    //PAKET JENIS CARA BAYAR (TAB FASILITAS)
    public function getAllJeniscarabayarFaslitas() {
        $this->db->select('RCB_KODE, RCB_NAMA, RCB_ISAKTIF, RCB_LEVEL, RCB_GROUP, RCB_PARENT');
        $this->db->from('REF_CARA_BAYAR');
        $this->db->where('RCB_KODE', '9.1');
        $this->db->order_by("RCB_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    //JENIS CARA BAYAR (JAMINAN)
    public function getAllJeniscarabayarJaminan() {
        $sql = "SELECT DISTINCT
        b.RCB_KODE,b.RCB_NAMA
        FROM
         MST_PLYRWT_DIJAMIN a 
        JOIN  REF_CARA_BAYAR b
        ON a.REF_CARA_BAYAR_RCB_KODE = b.RCB_KODE
        WHERE
        a.MST_UNIT_INSTALASI_MINS_KODE = '02'
        AND a.MPLYD_ISPERAWATAN = 1
        ORDER BY b.RCB_NAMA ASC"; /* perawatan */
        $data = $this->db->query($sql);
        return $data;
    }

    //PAKET JAMINAN (TAB JAMINAN)
    public function getPaketJaminanByJeniscarabayar($key, $val) {
        if (empty($val)) {
            $this->db->select('RCB_TIPE_JAMINAN, RCB_KODE, RCB_NAMA, RCB_ISAKTIF, RCB_LEVEL, RCB_GROUP, RCB_PARENT');
            $this->db->from('REF_CARA_BAYAR');
            $this->db->where("LOWER(RCB_PARENT) = LOWER('" . $key . "')", null, false);
            $this->db->where('RCB_ISAKTIF', 1);
            $this->db->where("SYSDATE BETWEEN RCB_TGL_AWAL AND RCB_TGL_AKHIR", null, FALSE);
            $this->db->order_by("RCB_NO_URUT", "asc");
            $this->db->order_by("RCB_NAMA", "asc");
            $data['caraBayar'] = $this->db->get();
        } else {
            $data['caraBayar'] = $this->db->query("SELECT * FROM (SELECT RCB_TIPE_JAMINAN, RCB_KODE, RCB_NAMA, RCB_ISAKTIF, RCB_LEVEL, RCB_GROUP, RCB_PARENT
                FROM REF_CARA_BAYAR
                WHERE LOWER(RCB_PARENT) = LOWER('$key')
                AND RCB_ISAKTIF = '1'
                AND SYSDATE BETWEEN RCB_TGL_AWAL AND RCB_TGL_AKHIR

                UNION 

                SELECT RCB_TIPE_JAMINAN, RCB_KODE, RCB_NAMA, RCB_ISAKTIF, RCB_LEVEL, RCB_GROUP, RCB_PARENT
                FROM REF_CARA_BAYAR
                WHERE RCB_KODE = '$val'
                AND SYSDATE BETWEEN RCB_TGL_AWAL AND RCB_TGL_AKHIR) A
                ORDER BY RCB_NAMA ASC
                ");
        }

        $sql = "SELECT a.REF_GOL_PESERTA_RGP_KODE, b.RGP_NAMA 
        FROM MST_PLYRWT_DIJAMIN a
        JOIN REF_GOL_PESERTA b ON a.REF_GOL_PESERTA_RGP_KODE=b.RGP_KODE
        WHERE a.MST_UNIT_INSTALASI_MINS_KODE = '02'
        AND a.MPLYD_ISPERAWATAN = 1
        AND a.REF_CARA_BAYAR_RCB_KODE = '$key'";
        $data['golPeserta'] = $this->db->query($sql);

        return $data;
    }

    public function isCreateSEP($carabayar = '', $instalasi = '') {
        $this->db->select('RCB_TIPE_JAMINAN');
        $this->db->where('RCB_KODE', $carabayar);
        $result = $this->db->get('REF_CARA_BAYAR')->row();
        if (!empty($result->RCB_TIPE_JAMINAN) && $result->RCB_TIPE_JAMINAN == '1') {
            $sql = "SELECT MINS_STATUS_BRIDGING FROM MST_UNIT_INSTALASI
                        WHERE MINS_KODE = (
                        SELECT MST_UNIT_INST_MINS_KD_REF FROM MST_RUANG WHERE MSR_KODE = '$instalasi'
                    )";
            $result = $this->db->query($sql)->row();
            if (!empty($result->MINS_STATUS_BRIDGING) && $result->MINS_STATUS_BRIDGING == '1') {
                return '1';
            } else {
                return '0';
            }
        } else {
            return '0';
        }
    }

    //PAKET JAMINAN (TAB FASILITAS)
    public function getPaketJaminanFasilitasByJeniscarabayar($key) {
        $this->db->select('RCB_KODE, RCB_NAMA, RCB_ISAKTIF, RCB_LEVEL, RCB_GROUP, RCB_PARENT');
        $this->db->from('REF_CARA_BAYAR');
        $this->db->where('RCB_PARENT', $key);
        $this->db->order_by("RCB_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllBahasa() {
        $data = $this->db->query("
            SELECT RBHS_KODE,RBHS_NAMA FROM REF_BAHASA ORDER BY RBHS_KODE  ASC
            ");
        return $data;
    }

    public function getAllNegara() {
        $this->db->select('RNE_KODE, RNE_NAMA, RNE_ISAKTIF');
        $this->db->from('REF_NEGARA');
        $this->db->order_by("RNE_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllPropinsi() {
        $data = $this->db->query("
            SELECT RPR_KODE,RPR_NAMA FROM REF_PROPINSI
            ");
        return $data;
    }

    public function getKabupatenByPropinsi($key) {
        $data = $this->db->query("
            SELECT RKO_KODE, RKO_NAMA FROM REF_KOTAKAB WHERE REF_PROPINSI_RPR_KODE = '$key'
            ");
        return $data;
    }

    public function getKecamatanByKabupaten($key) {
        $data = $this->db->query("
            SELECT RKC_KODE, RKC_NAMA FROM REF_KECAMATAN WHERE REF_KOTAKAB_RKO_KODE = '$key'
            ");
        return $data;
    }

    public function getKelurahanByKecamatan($key) {
        $data = $this->db->query("
            SELECT RKL_KODE, RKL_NAMA FROM REF_KELURAHAN WHERE REF_KECAMATAN_RKC_KODE = '$key'
            ");
        return $data;
    }

    public function getAllSuku() {
        $data = $this->db->query("
            SELECT RSUKU_KODE, RSUKU_NAMA FROM REF_SUKU ORDER BY RSUKU_NAMA ASC
            ");
        return $data;
    }

    public function getAllProsedurMasuk() {
        $this->db->select('RPM_KODE, RPM_NAMA, RPM_ISAKTIF');
        $this->db->from('REF_PROSEDUR_MASUK');
        $this->db->order_by("RPM_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllCaraMasuk() {
        $this->db->order_by('RCM_KODE', 'ASC');
        $data = $this->db->get('REF_CARA_MASUK');
        return $data;
    }

    public function getKelasRawat($jp, $gol) {
        $data = $this->ora_call_procedure('GET_KELAS_KEPERAWATAN', array(
            ':pKodeUnitInst' => $jp,
            ':pKodeGolPeserta' => $gol,
            ':retval' => ''
        ));
        return $data;
    }

    public function getSubPoliklinikByPoliklinik($key) {
        $this->db->select('MINS_KODE, MINS_NAMA, MINS_LABEL, MINS_DESKRIPSI, MINS_RESETNO, MINS_RESETKWI, MINS_PARENT, MINS_LEVEL');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->order_by("MINS_NAMA", "asc");
        $this->db->where('MINS_PARENT', $key);
        $data = $this->db->get();
        return $data;
    }

    public function getSubPelayananByParent($exclude = array('-')) {
        $exclude = "'" . implode("','", $exclude) . "'";
        $sql = "SELECT
                    (CASE WHEN SUM(RKLS_IS_ALLOW_TITIP) > 0 THEN 'allow-titip' ELSE 'not-allow-titip' END) IS_TITIP,
                    (CASE WHEN SUM(MSR_IS_ALLOW_FAST_TRACK) > 0 THEN 'allow-fast-track' ELSE 'not-allow-fast-track' END) IS_FAST_TRACK,
                    MINS_KODE, MINS_NAMA, MINS_LABEL, MINS_DESKRIPSI, MINS_RESETNO, MINS_RESETKWI, MINS_PARENT, MINS_LEVEL
                FROM 
                (
                SELECT MUI.MINS_KODE, MUI.MINS_NAMA, MUI.MINS_LABEL, MUI.MINS_DESKRIPSI, MUI.MINS_RESETNO, MUI.MINS_RESETKWI, MUI.MINS_PARENT, MUI.MINS_LEVEL, MR.MST_UNIT_INSTALASI_MINS_KODE, MR.MSR_KODE, MR.MSR_IS_ALLOW_FAST_TRACK, MR.MSR_NAMA, MKR.MST_RUANG_MSR_KODE, MKR.MKRWT_KODE, RK.RKLS_IS_ALLOW_TITIP FROM MST_KAMAR_RAWAT MKR
                JOIN REF_KELAS RK ON RK.RKLS_KODE = MKR.REF_KELAS_RLKS_KODE
                JOIN MST_RUANG MR ON MR.MSR_KODE = MKR.MST_RUANG_MSR_KODE
                JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MR.MST_UNIT_INSTALASI_MINS_KODE
                WHERE MUI.MINS_ISAKTIF = 1 
                AND MUI.MINS_PARENT = '02' 
                AND MR.REF_FUNGSI_RUANG_RFR_KODE NOT IN ($exclude)
                )
                GROUP BY MINS_KODE, MINS_NAMA, MINS_LABEL, MINS_DESKRIPSI, MINS_RESETNO, MINS_RESETKWI, MINS_PARENT, MINS_LEVEL
                ORDER BY MINS_NAMA ASC";
        $data = $this->db->query($sql);
        return $data;
    }

    public function getRuangRawatByParent($param) {
        $where = !empty($param['is_titip']) ? 'AND MSR_IS_ALLOW_TITIP = 1' : '';
        $data = $this->db->query("
            SELECT MSR_IS_VIA_RESERVASI, (CASE WHEN SUM(RKLS_IS_ALLOW_TITIP) > 0 THEN 'allow-titip' ELSE 'not-allow-titip' END) IS_TITIP, MSR_KODE, MSR_NAMA, MSR_STAT_RWTGAB, MST_UNIT_INST_MINS_KD_REF,
            (CASE WHEN MSR_IS_ALLOW_FAST_TRACK = 1 THEN 'allow-fast-track' ELSE 'not-allow-fast-track' END) IS_FAST_TRACK
            FROM 
            (
            SELECT MR.MSR_IS_ALLOW_FAST_TRACK, MR.MSR_IS_VIA_RESERVASI, MR.MST_UNIT_INST_MINS_KD_REF, MUI.MINS_KODE, MUI.MINS_NAMA, MUI.MINS_PARENT, MR.MST_UNIT_INSTALASI_MINS_KODE, MR.MSR_KODE, MR.MSR_NAMA, MKR.MST_RUANG_MSR_KODE, MKR.MKRWT_KODE, RK.RKLS_IS_ALLOW_TITIP, MR.MSR_STAT_RWTGAB FROM MST_KAMAR_RAWAT MKR
            JOIN REF_KELAS RK ON RK.RKLS_KODE = MKR.REF_KELAS_RLKS_KODE
            JOIN MST_RUANG MR ON MR.MSR_KODE = MKR.MST_RUANG_MSR_KODE
            JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MR.MST_UNIT_INSTALASI_MINS_KODE
            WHERE MR.MSR_ISAKTIF = 1
            AND MUI.MINS_PARENT = '02' 
            AND MR.REF_FUNGSI_RUANG_RFR_KODE IN (1,2,3,4)
            AND MR.MST_UNIT_INSTALASI_MINS_KODE = '".$param['id']."'
            $where
            )
            GROUP BY MSR_KODE, MSR_NAMA, MSR_STAT_RWTGAB, MST_UNIT_INST_MINS_KD_REF, MSR_IS_VIA_RESERVASI, MSR_IS_ALLOW_FAST_TRACK
            ORDER BY MSR_NAMA ASC
            ");
        return $data;
    }

    public function getKamarByRuang($param) {
        $data = $this->db->query("
            SELECT RKLS_KODE,RKLS_NAMA, (CASE WHEN SUM(RKLS_IS_ALLOW_TITIP) > 0 THEN 'allow-titip' ELSE 'not-allow-titip' END) IS_TITIP , MKRWT_KODE, MKRWT_NAMA
            FROM 
            (
            SELECT RK.RKLS_KODE, RK.RKLS_NAMA, MUI.MINS_KODE, MUI.MINS_NAMA, MUI.MINS_PARENT, MR.MST_UNIT_INSTALASI_MINS_KODE, MR.MSR_KODE, MR.MSR_NAMA, MKR.MST_RUANG_MSR_KODE, MKR.MKRWT_KODE, MKR.MKRWT_NAMA, RK.RKLS_IS_ALLOW_TITIP FROM MST_KAMAR_RAWAT MKR
            JOIN REF_KELAS RK ON RK.RKLS_KODE = MKR.REF_KELAS_RLKS_KODE
            JOIN MST_RUANG MR ON MR.MSR_KODE = MKR.MST_RUANG_MSR_KODE
            JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MR.MST_UNIT_INSTALASI_MINS_KODE
            WHERE MKR.MKRWT_ISAKTIF = 1 
            AND MUI.MINS_PARENT = '02' 
            AND MR.REF_FUNGSI_RUANG_RFR_KODE IN (1,2,3,4)
            AND MKR.MST_RUANG_MSR_KODE = '$param'
            )
            GROUP BY MKRWT_KODE, MKRWT_NAMA, RKLS_NAMA, RKLS_KODE
            ORDER BY MKRWT_NAMA ASC
            ");
        return $data;
    }

    public function getKelasByKamar($param) {
        $data = $this->db->query("SELECT RKLS_KODE,RKLS_NAMA, MKR.REF_KELAS_RLKS_KODE_LAIN, MR.REF_FUNGSI_RUANG_RFR_KODE
                                    FROM REF_KELAS RK 
                                    LEFT JOIN MST_KAMAR_RAWAT MKR ON RK.RKLS_KODE = MKR.REF_KELAS_RLKS_KODE
                                    LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = MKR.MST_RUANG_MSR_KODE
                                    WHERE MKRWT_KODE = '$param'
                                    AND RK.RKLS_ISAKTIF = 1");
        return $data;
    }

    public function getKelasIntensif($fungsi_ruang = '') {
        if ($fungsi_ruang == 2) {
            $intensif = 1;
        } else {
            $intensif = 0;
        }
        $data = $this->db->query("
            SELECT * FROM REF_KELAS WHERE NVL(RKLS_INTENSIF,0) = $intensif AND RKLS_ISAKTIF = 1 ORDER BY RKLS_NAMA ASC
            ");
        return $data;
    }

    //maybe not use




    public function getBedByKelas($param, $where = "WHERE TMB_STATUS_PAKAI IN ('0','2','4')") {
        $sql = "SELECT * FROM (
                    SELECT C.MBRWT_KODE, C.MBRWT_NO, C.TMB_KETERANGAN,
                        (CASE WHEN (C.TGL_KELUAR IS NOT NULL OR C.NOREG_TRR IS NULL) AND C.TMB_STATUS_PAKAI = '1' THEN '0' ELSE C.TMB_STATUS_PAKAI END) AS TMB_STATUS_PAKAI
                    FROM (
                        SELECT B.*,
                            (SELECT TO_CHAR(TREGKEL_TGLJAM_KELUAR,'DD-MM-YYYY HH24:MI') FROM TRANS_REGISTRASI_KELUAR TRK WHERE TRK.TREGKEL_NOREG = B.NOREG_TRR AND ROWNUM = 1) AS TGL_KELUAR
                        FROM(
                            SELECT A.*, (
                                         SELECT TRR.TRRWT_NOREG FROM TRANS_RUANG_RAWAT TRR
                                         JOIN TRANS_KUNJ_PASIEN TKP1 ON TKP1.TKPAS_ID = TRR.TRANS_KUNJ_PASIEN_TKPAS_ID AND TKP1.TKPAS_ISBATAL = '0'
                                         WHERE TRR.MST_BED_RWT_MBRWT_KODE = A.MBRWT_KODE AND TRR.TRRWT_ISBATAL = 0 AND TRR.TRRWT_TGL_KELUAR IS NULL AND TRR.TRRWT_ID = (SELECT MAX(TRR2.TRRWT_ID) FROM TRANS_RUANG_RAWAT TRR2 WHERE TRR2.MST_BED_RWT_MBRWT_KODE = A.MBRWT_KODE AND TRR2.TRRWT_ISBATAL = 0 AND TRR2.TRRWT_TGL_KELUAR IS NULL)
                                         ) AS NOREG_TRR
                            FROM (
                                SELECT DISTINCT MBRWT_KODE, MBRWT_NO, TUB.TMB_STATUS_PAKAI, TUB.TMB_KETERANGAN
                                FROM MST_BED_RWT MBR
                                JOIN TRANS_UPDATE_BED TUB ON TUB.MST_BED_RWT_MBRWT_KODE = MBR.MBRWT_KODE
                                WHERE MST_KAMAR_RAWAT_MKRWT_KODE = '$param'
                                AND MBRWT_ISAKTIF = '1'
                                AND REF_STATUS_INAKTIF_RSIN_KODE = 0
                            ) A
                        ) B
                    ) C
                ) D
                $where
                OR MBRWT_KODE NOT IN (SELECT MST_BED_RWT_MBRWT_KODE FROM TRANS_UPDATE_BED) ORDER BY MBRWT_NO ASC";

        /*$data = $this->db->query("                  
            SELECT DISTINCT MBRWT_KODE, MBRWT_NO 
            FROM MST_BED_RWT
            WHERE MST_KAMAR_RAWAT_MKRWT_KODE = '$param'
            AND MBRWT_ISAKTIF = '1'
            AND REF_STATUS_INAKTIF_RSIN_KODE = 0
            AND (MST_BED_RWT.MBRWT_KODE NOT IN (SELECT MST_BED_RWT_MBRWT_KODE FROM TRANS_UPDATE_BED) 
              or MST_BED_RWT.MBRWT_KODE IN (SELECT TUB2.MST_BED_RWT_MBRWT_KODE FROM TRANS_UPDATE_BED TUB2 " . $where . "))
        ");*/

        $data = $this->db->query($sql);
        return $data;
    }

    public function getDokterBySmf($key) {
        $data = $this->db->query("
            SELECT MPG_KODE, MPG_NAMA FROM MST_PEGAWAI WHERE MST_SMF_MSMF_KODE = '$key' AND MPG_TIPE_PEGAWAI = '1' AND MPG_ISAKTIF = '1'
            ");
        return $data;
    }

    public function getKodeUrutTahunan($param) {
        $data = $this->ora_call_procedure('SP_GET_NOURUT_TAHUNAN', $param);
        return $data;
    }

    public function getKodeKunjunganTotal($param) {
        $data = $this->ora_call_procedure('SP_GET_NO_KUNJ', $param);
        return $data;
    }

    public function getKodeKunjunganPoli($param) {
        $data = $this->ora_call_procedure('SP_GET_NOMR_POLI', $param);
        return $data;
    }

    public function getAllTitle() {
        $this->db->select('RTTL_KODE, RTTL_NAMA, RTTL_ISAKTIF');
        $this->db->from('REF_TITLE');
        $this->db->order_by("RTTL_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function caripasien($sql) {
        $this->db->query($sql);
        $data = $this->db->get();
        return $data;
    }

    public function getAllHubPeserta() {
        $data = $this->db->query("
            SELECT RHPST_KODE,RHPST_NAMA FROM REF_HUBUNGAN_PESERTA 
            ");
        return $data;
    }

    public function getAllHubKeluarga() {
        $data = $this->db->query("
            SELECT RHK_KODE,RHK_NAMA FROM REF_HUBUNGAN_KELUARGA
            ");
        return $data;
    }

//    public function getAllSmf() {
//        $this->db->select('MSMF_KODE, MSMF_NAMA, MSMF_DESKRIPSI, MSMF_ISAKTIF');
//        $this->db->from('MST_SMF');
//        $this->db->order_by("MSMF_NAMA", "asc");
//        $data = $this->db->get();
//        return $data;
//    }

    public function getAllKamar() {
        $this->db->select('MKRWT_KODE, MKRWT_NAMA, MKRWT_ISAKTIF, REF_KELAS_RLKS_KODE, MST_RUANG_MSR_KODE, REF_STATUS_INAKTIF_RSIN_KODE, MKRWT_GENDER');
        $this->db->from('MST_KAMAR_RAWAT');
        $this->db->order_by("MKRWT_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllKelas($params = array()) {
	if(empty($params['ignoreLevel'])) {
	    $this->db->where('RKLS_LEVEL !=', 1, FALSE);
	}
	
        $this->db->select('RKLS_KODE');
        $this->db->select('RKLS_NAMA');
        $this->db->select('RKLS_IS_ALLOW_TITIP');
        $this->db->where('RKLS_ISAKTIF', 1);
        $this->db->order_by('RKLS_TINGKAT', 'asc');
        $data = $this->db->get('REF_KELAS');
        return $data;
    }

    public function getAllTempatTidur() {
        $this->db->select('MBRWT_KODE, MBRWT_NO, MBRWT_ISAKTIF, MST_KAMAR_RAWAT_MKRWT_KODE, REF_STATUS_INAKTIF_RSIN_KODE');
        $this->db->from('MST_BED_RWT');
        $this->db->order_by("MBRWT_KODE", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllNamaDokter() {
        $data = $this->db->query("SELECT MST_PEGAWAI.MPG_NAMA, MST_PEGAWAI.MPG_KODE FROM MAP_FORMASI_DKT
            JOIN MST_PEGAWAI ON MST_PEGAWAI.MPG_KODE = MAP_FORMASI_DKT.MST_PEGAWAI_MPG_KODE
            WHERE REF_FORMASI_TIND_RFTIND_KODE IN ('01','09') ORDER BY MPG_NAMA ASC"); // 01 -> DOKTER 09 -> RESIDENT
        return $data;
    }

    function pRegistrasi($dataReg) {
        $qry = $this->ora_call_procedure('pack_registrasi.P_REGISTRASI', $dataReg);
        return $qry;
    }

    function spRegBayi($regBayi) {
        $data = $this->ora_call_procedure('SP_REGISTRASI', $regBayi);
        return $data;
    }

    //AKSI SIMPAN DATA PEMBAYARAN UMUM REGISTRASI
    function pCaraBayar($dataPembayaran) {
        $data = $this->ora_call_procedure('PACK_REGISTRASI.P_CARA_BAYAR', $dataPembayaran);
        return $data;
    }

    //AKSI SIMPAN DATA PEMBAYARAN JAMINAN REGISTRASI
    function pembayaranjaminan($datapembayaranjaminan) {
        $data = $this->ora_call_procedure('sp_reg_pembayaran', $datapembayaranjaminan);
        return $data;
    }

    //AKSI SIMPAN DATA PEMBAYARAN FASILITAS REGISTRASI
    function pembayaranfasilitas($datapembayaranfasilitas) {
        $data = $this->ora_call_procedure('sp_reg_pembayaran', $datapembayaranfasilitas);
        return $data;
    }

    //AKSI SIMPAN DATA KUNJUNGAN REGISTRASI
    function kunjungan($datakunjungan) {
        $data = $this->ora_call_procedure('PACK_REGISTRASI.P_KUNJUNGAN_PASIEN', $datakunjungan);
        return $data;
    }

    //AKSI SIMPAN DATA PENANGGUNG JAWAB
    function penanggungjawab($datapenanggungjawab) {
        $data = $this->ora_call_procedure('PACK_REGISTRASI.P_TRANS_PIC', $datapenanggungjawab);
        return $data;
    }

    // AKSI SIMPAN RUANG RAWAT
    function ruangrawat($dataruangrawat) {
        $data = $this->ora_call_procedure('PACK_REGISTRASI.P_TRANS_RUANGRWT', $dataruangrawat);
        return $data;
    }

    function getCaraMasukBy($params) {
        $data = $this->ora_call_procedure_cursor('GET_CARA_MASUK_BY', $params);
        return $data;
    }

    public function sp_autocharge($params) {
        $data = $this->ora_call_procedure('SP_AUTOCHARGE', $params);
        return $data;
    }

    function pUpdateKelas($params) {
        $qry = $this->ora_call_procedure('pack_registrasi.P_UPDATE_KELAS', $params);
        return $qry;
    }

    function pAutoCharge($params) {
        $qry = $this->ora_call_procedure('pack_registrasi.P_AUTOCHARGE', $params);
        return $qry;
    }

    /**
     * model mutasi irna
     */
    function loadMutasiIrna($params) {
        $data = $this->db->query("
          SELECT TKPAS_ID,
          TKPAS_NOREG,
          TKPAS_NOMR,
          TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY') AS TGL_REG,
          TO_CHAR(TKP.TKPAS_TGL_REG, 'HH24:MI:SS') AS JAM_REG,
          INITCAP(MPAS_NAMA) MPAS_NAMA,
          MPAS_GENDER,
          INITCAP(MPAS_ALAMAT) MPAS_ALAMAT,
          DAFTAR AS RCB_NAMA,
          DAFTARKODE AS REF_CR_BYR_RCB_KODE,  
          TRR.*,
          TRR.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI,
          MUI.MINS_NAMA,
          MS.MSMF_NAMA,
          MR.MSR_NAMA,
          MKR.MKRWT_KODE,
          MKR.MKRWT_NAMA,
          MBR.MBRWT_KODE,
          MBR.MBRWT_NO,
          RK.RKLS_NAMA,
          RPM.RPM_NAMA,
          INITCAP(RCM.RCM_NAMA) RCM_NAMA
          FROM TRANS_KUNJ_PASIEN TKP LEFT JOIN  MST_PASIEN MP ON TKP.TKPAS_NOMR = MP.MPAS_NORM
          JOIN(
            SELECT
            TCB.TRANS_KUNJ_PASIEN_TKPAS_ID ,
            listagg(
                RCB.RCB_NAMA ,
                ', '
                ) WITHIN GROUP(
                ORDER BY
                RCB.RCB_NAMA
                ) DAFTAR,
listagg(
    RCB.RCB_KODE ,
    ', '
    ) WITHIN GROUP(
    ORDER BY
    RCB.RCB_KODE
    ) DAFTARKODE
FROM
TRANS_CARA_BAYAR TCB INNER JOIN REF_CARA_BAYAR RCB
ON TCB.REF_CR_BYR_RCB_KODE = RCB.RCB_KODE
GROUP BY
TCB.TRANS_KUNJ_PASIEN_TKPAS_ID          
) TCBG
ON TKP.TKPAS_ID = TCBG.TRANS_KUNJ_PASIEN_TKPAS_ID
LEFT JOIN TRANS_RUANG_RAWAT TRR ON TKP.TKPAS_ID = TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
LEFT JOIN REF_PROSEDUR_MASUK RPM ON TKP.REF_PROSEDUR_MASUK_RPM_KODE = RPM.RPM_KODE
LEFT JOIN REF_CARA_MASUK RCM ON TKP.REF_CARA_MASUK_RCM_KODE = RCM.RCM_KODE 
LEFT JOIN MST_SMF MS ON TRR.MST_SMF_MSMF_KODE = MS.MSMF_KODE
LEFT JOIN MST_RUANG MR ON TRR.MST_RUANG_MSR_KODE = MR.MSR_KODE
LEFT JOIN MST_UNIT_INSTALASI MUI ON MR.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE
LEFT JOIN MST_KAMAR_RAWAT MKR ON TRR.MST_KMR_RWT_MKRWT_KODE = MKR.MKRWT_KODE
LEFT JOIN MST_BED_RWT MBR ON TRR.MST_BED_RWT_MBRWT_KODE = MBR.MBRWT_KODE
LEFT JOIN REF_KELAS RK ON TRR.REF_KELAS_RKLS_KODE = RK.RKLS_KODE
WHERE TKPAS_ID = '$params'                                             
");
        return $data;
    }

    /**
     * fungsi view histori mutasi
     * @param type $params
     * @return type
     */
    function loadHistoryMutasiIrna($params) {
        $data = $this->db->query("
            SELECT  TRR.*,MUI.MINS_KODE,
            TO_CHAR(TRRWT_TGL_MASUK, 'DD-MM-YYYY') AS TGL_MUTASI,
            TO_CHAR(TRRWT_TGL_MASUK, 'HH24:MI:SS') AS JAM_MUTASI
            FROM    TRANS_RUANG_RAWAT TRR LEFT JOIN MST_RUANG MR ON TRR.MST_RUANG_MSR_KODE = MR.MSR_KODE
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MR.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE
            WHERE TRRWT_ID = '$params'                                                
            ");
        return $data;
    }

    function Mutasi($dataruangrawat) {
        $data = $this->ora_call_procedure('PACK_REGISTRASI.P_TRANS_RUANGRWT', $dataruangrawat);
        return $data;
    }

    function refCaraKeluar($param = '')
    {
        $where = '';

        if (!empty($param['pelayanan'])) {
            $where = "AND MKPR.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . $param['pelayanan'] . "'";
        }

        $sql = "SELECT DISTINCT
            MKPR.REF_CARA_KELUAR_RCK_KODE AS KODE,
            RCK.RCK_NAMA AS NAMA,
            RCK.RCK_STATUS_RUJUKAN AS STATUS_RUJUKAN
        FROM MAP_KELUAR_PASIEN_RS MKPR
        JOIN REF_CARA_KELUAR RCK ON RCK.RCK_KODE = MKPR.REF_CARA_KELUAR_RCK_KODE
        JOIN REF_KEADAAN_KELUAR RKK ON RKK.RKK_KODE = MKPR.REF_KEADAAN_KELUAR_RKK_KODE
        WHERE MKPR.MKPRS_ISAKTIF = '1'
        $where";

        $data = $this->db->query($sql)->result();

        return $data;
    }

    function refAlasanPulangLebihDariJam12()
    {
        $sql = "SELECT RALS_KODE AS KODE, RALS_NAMA AS NAMA FROM REF_ALASAN WHERE RALS_RJTRANS_KODE = '04' AND RALS_ISAKTIF = 1";
        $ret = $this->db->query($sql)->result();
        return $ret;
    }

    function refKeadaanKeluar($param = '')
    {
        $where = '';

        if (!empty($param['pelayanan'])) {
            $where = "AND MKPR.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . $param['pelayanan'] . "'";
        }

        if (!empty($param['cara_keluar'])) {
            $where = "AND MKPR.REF_CARA_KELUAR_RCK_KODE = '" . $param['cara_keluar'] . "'";
        }

        $sql = "SELECT DISTINCT
            MKPR.REF_KEADAAN_KELUAR_RKK_KODE AS KODE,
            RKK.RKK_NAMA AS NAMA
        FROM MAP_KELUAR_PASIEN_RS MKPR
        JOIN REF_CARA_KELUAR RCK ON RCK.RCK_KODE = MKPR.REF_CARA_KELUAR_RCK_KODE
        JOIN REF_KEADAAN_KELUAR RKK ON RKK.RKK_KODE = MKPR.REF_KEADAAN_KELUAR_RKK_KODE
        WHERE MKPR.MKPRS_ISAKTIF = '1'
        $where";

        $data = $this->db->query($sql)->result();

        return $data;
    }

    function getCaraKeluar()
    {
        $this->db->select('RCK_KODE');
        $this->db->select('RCK_NAMA');
        $this->db->select('RCK_STATUS_RUJUKAN');
        $this->db->where('RCK_ISAKTIF', 1);
        $data = $this->db->get('REF_CARA_KELUAR')->result();

        return $data;
    }

    function getKeadaanKeluar() {
        $data = $this->db->query("
            SELECT RKK_KODE,RKK_NAMA FROM REF_KEADAAN_KELUAR
            ");
        return $data;
    }

    function appendKeadaanKeluar() {
        $data = $this->db->query("
            SELECT RKK_KODE,RKK_NAMA FROM REF_KEADAAN_KELUAR WHERE  (RKK_KODE =03 OR RKK_KODE=04) AND NVL(RKK_ISAKTIF, 0) = 1 
            ");
        return $data;
    }

    function appendKeadaanKeluar2() {
        $data = $this->db->query("
            SELECT RKK_KODE,RKK_NAMA FROM REF_KEADAAN_KELUAR WHERE  RKK_KODE != 03 AND RKK_KODE != 04 AND NVL(RKK_ISAKTIF, 0) = 1 
            ");
        return $data;
    }

    function checkOutIrna($data) {
        $data = $this->ora_call_procedure('PACK_PELAYANAN.P_REGISTRASI_KELUAR', $data);
        return $data;
    }

    function batalCheckOutIrna($data) {
        $data = $this->ora_call_procedure('PACK_PELAYANAN.P_BATAL_REG_KELUAR', $data);
        return $data;
    }

    function getInfoRuangAll($params) {
        $data = $this->db->query("
            SELECT MKR.*,MR.MSR_NAMA,RK.RKLS_KODE,RK.RKLS_NAMA,MBRWT_NO
            FROM MST_KAMAR_RAWAT MKR LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = MKR.MST_RUANG_MSR_KODE
            LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = MKR.REF_KELAS_RLKS_KODE
            LEFT JOIN MST_BED_RWT MBR ON MBR.MST_KAMAR_RAWAT_MKRWT_KODE = MKR.MKRWT_KODE
            WHERE MST_RUANG_MSR_KODE = '$params' ORDER BY MST_RUANG_MSR_KODE , REF_KELAS_RLKS_KODE DESC , MKRWT_KODE, MBRWT_KODE
            ");
        return $data;
    }

    function getInfoRuangKosong($params) {
        $data = $this->db->query("
            SELECT MKR.*,MR.MSR_NAMA,RK.RKLS_NAMA,MBRWT_NO
            FROM MST_KAMAR_RAWAT MKR LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = MKR.MST_RUANG_MSR_KODE
            LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = MKR.REF_KELAS_RLKS_KODE
            LEFT JOIN MST_BED_RWT MBR ON MBR.MST_KAMAR_RAWAT_MKRWT_KODE = MKR.MKRWT_KODE
            WHERE MKR.REF_STATUS_INAKTIF_RSIN_KODE = '0' AND MST_RUANG_MSR_KODE = '$params'
            ");
        return $data;
    }

    function getInfoRuangTerisi($params) {
        $data = $this->db->query("
           SELECT MKR.*,MR.MSR_NAMA,RK.RKLS_NAMA,MBRWT_NO
           FROM MST_KAMAR_RAWAT MKR LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = MKR.MST_RUANG_MSR_KODE
           LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = MKR.REF_KELAS_RLKS_KODE
           LEFT JOIN MST_BED_RWT MBR ON MBR.MST_KAMAR_RAWAT_MKRWT_KODE = MKR.MKRWT_KODE
           WHERE MKR.REF_STATUS_INAKTIF_RSIN_KODE = '1' AND MST_RUANG_MSR_KODE = '$params'
           ");
        return $data;
    }

    /**
     * fungsi cek status pasien irna (jika belum melakukan registrasi keluar)
     */
    function cekStatusPasienIrna($params) {
        $this->db->select('TREGKEL_ID,TREGKEL_NOREG,MPAS_NAMA,MSR_NAMA,MKRWT_NAMA,RKLS_NAMA,MBRWT_NO,MINS_NAMA');
        $this->db->from('TRANS_REGISTRASI_KELUAR');
        $this->db->join('MST_PASIEN', 'TRANS_REGISTRASI_KELUAR.TREGKEL_NOMR = MST_PASIEN.MPAS_NORM');
        $this->db->join('TRANS_KUNJ_PASIEN', 'TRANS_REGISTRASI_KELUAR.TRANS_KUNJ_PASIEN_TKPAS_ID = TRANS_KUNJ_PASIEN.TKPAS_ID', 'LEFT');
        $this->db->join('MST_UNIT_INSTALASI', 'TRANS_KUNJ_PASIEN.MST_UNIT_INSTALASI_MINS_KODE = MST_UNIT_INSTALASI.MINS_KODE', 'LEFT');
        $this->db->join('TRANS_RUANG_RAWAT', 'TRANS_REGISTRASI_KELUAR.TRANS_KUNJ_PASIEN_TKPAS_ID = TRANS_RUANG_RAWAT.TRANS_KUNJ_PASIEN_TKPAS_ID', 'LEFT');
        $this->db->join('MST_RUANG', 'TRANS_RUANG_RAWAT.MST_RUANG_MSR_KODE = MST_RUANG.MSR_KODE', 'LEFT');
        $this->db->join('MST_KAMAR_RAWAT', 'TRANS_RUANG_RAWAT.MST_KMR_RWT_MKRWT_KODE = MST_KAMAR_RAWAT.MKRWT_KODE', 'LEFT');
        $this->db->join('REF_KELAS', 'TRANS_RUANG_RAWAT.REF_KELAS_RKLS_KODE = REF_KELAS.RKLS_KODE', 'LEFT', 'LEFT');
        $this->db->join('MST_BED_RWT', 'TRANS_RUANG_RAWAT.MST_BED_RWT_MBRWT_KODE = MST_BED_RWT.MBRWT_KODE', 'LEFT');


        $this->db->where('TREGKEL_NOMR', $params);
        $this->db->where('TRANS_REGISTRASI_KELUAR.TREGKEL_TGLJAM_KELUAR IS NULL');
        $data = $this->db->get();
        if ($data->num_rows() > 0) {
            return $data->result();
        } else {
            return NULL;
        }
    }

    function getSettingRegIrnaLangsung() {
        $this->db->from('MST_SETTING_GENERAL');
        $this->db->where('MSG_NAMA', 'reg_irna_langsung');
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            $value = $query->row()->MSG_VALUE;

            if (strtolower($value) == 'ya') {
                return TRUE;
            } else {
                return FALSE;
            }
        }
    }

    function getDataIbu($params) {
        $rmIbu = $params['rmIbu'];
        $namaIbu = $params['namaIbu'];

        $conditions = "TRRWT_TGL_KELUAR IS NULL AND (TRRWT_ISBATAL IS NULL OR TRRWT_ISBATAL = '0')";
        $conditions .= " AND MPAS_GENDER = 'P'";

        if (isset($params['cekRmIbu'])) {
            $conditions .=" AND TRRWT_NOMR = '" . $rmIbu . "'";
        }
        if (isset($params['cekNamaIbu'])) {
            $conditions .= " AND lower(MPAS_NAMA) LIKE '%" . strtolower($namaIbu) . "%'";
        }

        $this->db->select("TRANS_KUNJ_PASIEN_TKPAS_ID, MPAS_NORM, MPAS_NAMA, to_char(MPAS_TGL_LHR, 'DD-MM-YYYY') MPAS_TGL_LHR, MPAS_ALAMAT,MINS_KODE, MINS_NAMA, MSR_KODE, MSR_NAMA", FALSE);
        $this->db->from('TRANS_RUANG_RAWAT');
        $this->db->join('MST_PASIEN', 'TRANS_RUANG_RAWAT.TRRWT_NOMR=MST_PASIEN.MPAS_NORM');
        $this->db->join('MST_RUANG', 'TRANS_RUANG_RAWAT.MST_RUANG_MSR_KODE=MST_RUANG.MSR_KODE');
        $this->db->join('MST_KAMAR_RAWAT', 'TRANS_RUANG_RAWAT.MST_KMR_RWT_MKRWT_KODE=MST_KAMAR_RAWAT.MKRWT_KODE');
        $this->db->join('MST_UNIT_INSTALASI', 'MST_RUANG.MST_UNIT_INSTALASI_MINS_KODE=MST_UNIT_INSTALASI.MINS_KODE');
        $this->db->where($conditions);
        $this->db->order_by('TRANS_KUNJ_PASIEN_TKPAS_ID', 'DESC');

        $qry = $this->db->get();
        return $qry;
    }

    function getDokterBySubPelayanan($idSubPelayanan) {
        $this->db->from('MAP_DOKTER_UNIT_INSTALASI');
        $this->db->join('MST_UNIT_INSTALASI', 'MAP_DOKTER_UNIT_INSTALASI.MST_INSTALASI_MINS_KODE=MST_UNIT_INSTALASI.MINS_KODE');
        $this->db->join('MST_PEGAWAI', 'MAP_DOKTER_UNIT_INSTALASI.MST_PEGAWAI_MPG_KODE=MST_PEGAWAI.MPG_KODE');
        $this->db->order_by('MPG_NAMA', 'ASC');
        $this->db->like('MST_INSTALASI_MINS_KODE', $idSubPelayanan, 'after');
        $qry = $this->db->get();

        // $qry = $this->db->last_query();
        return $qry;
    }

    function countKunjunganIrnaByNoRm($noRm) {
        $this->db->from('TRANS_KUNJ_PASIEN');
        $this->db->where('TKPAS_NOMR', $noRm);
        $this->db->where('REF_JENIS_PELAYANAN_RJPLY_KODE', '02');
        $this->db->where("TKPAS_ISBATAL", '0');
        $qry = $this->db->count_all_results();
        return $qry;
    }

    function getTransSuratEmergencyByTkpasId($tkpasId) {
        $this->db->from('TRANS_SURAT_EMERGENCY');
        $this->db->where('TRANS_KUNJ_PAS_TKPAS_ID', $tkpasId);
        $qry = $this->db->get();

        return $qry;
    }

    function noSuratEmergencyNextval() {
        $this->db->where("TRUNC(TSE_TGL_SURAT,'MM') = TRUNC(SYSDATE,'MM')");
        $this->db->from("TRANS_SURAT_EMERGENCY");
        $qry = $this->db->count_all_results();

        return $qry + 1;
    }

    function execProcedureXml($procName, $params, $returnValue) {
        $data = $this->ora_call_procedure_xml($procName, $params, $returnValue);
        return $data;
    }

    public function getPasienByKunj($kunjId = '') {
        $sql = "SELECT
                    TKPAS_NOMR
                    ,PERUJUK_EXTERNAL
                    ,KODE_POLI
                    ,POLI
                    ,GOLDAR
                    ,AGAMA
                    ,MARITAL_STATUS
                    ,POLI_PERUJUK
                    ,TGL_MASUK
                    ,TGL_RUJUK
                    ,TKPAS_NOREG
                    ,TKPAS_NOURUT_PAS
                    ,TKPAS_NOURUT_INST
                    ,MPAS_NAMA
                    ,CARA_MASUK
                    ,MPAS_TMP_LHR
                    ,TGL_DAFTAR
                    ,JAM_DAFTAR
                    ,TGL_LAHIR
                    ,MPAS_ALAMAT
                    ,MPAS_GENDER
                    ,MPAS_RT
                    ,MPAS_RW
                    ,MPAS_NAMA_SUTRI
                    ,MPAS_NAMA_AYAH
                    ,MPAS_NAMA_IBU
                    ,PEND_PASIEN
                    ,PEND_AYAH
                    ,PEND_IBU
                    ,PEND_SUTRI
                    ,PEK_PASIEN
                    ,PEK_AYAH
                    ,PEK_IBU
                    ,PEK_SUTRI
                    ,PROPINSI
                    ,KABUPATEN
                    ,KECAMATAN
                    ,KELURAHAN
                    ,CARA_BAYAR
                    ,ASURANSI_UTAMA
                    ,NAMA_PERUJUK
                    ,ALAMAT_PERUJUK
                    ,TKPAS_PPK_NAMA
                    ,NAMA_PEGAWAI
                    ,YEAR
                    ,MONTH
                    ,DAY
                    ,PETUGAS
                    ,PENANGGUNG_JAWAB
                    ,NAMA_RUANG_RAWAT
                    ,KELAS_RAWAT
                    ,NAMA_SMF
                    ,NAMA_RUANG_RAWAT_PERTAMA
                FROM (
                    SELECT TRANS_KUNJ_PASIEN.TKPAS_NOMR
                        ,(SELECT TKP1.TKPAS_PPK_NAMA FROM TRANS_KUNJ_PASIEN TKP1 WHERE TKP1.TKPAS_NOREG = TRANS_KUNJ_PASIEN.TKPAS_NOREG_ASAL) AS PERUJUK_EXTERNAL
                        ,(  
                            SELECT MINS_NAMA
                            FROM MST_UNIT_INSTALASI
                            WHERE MINS_KODE = TRANS_KUNJ_PASIEN.MST_UNIT_INSTALASI_MINS_KODE
                            ) AS POLI
                        ,(
                            SELECT MINS_NAMA
                            FROM MST_UNIT_INSTALASI
                            WHERE MINS_KODE = TRANS_KUNJ_PASIEN.MST_UNIT_INS_MINS_KODE_PERUJUK
                            ) AS POLI_PERUJUK
                        ,(
                            SELECT RCM_NAMA
                            FROM REF_CARA_MASUK
                            WHERE RCM_KODE = TRANS_KUNJ_PASIEN.REF_CARA_MASUK_RCM_KODE
                            ) AS CARA_MASUK
                        ,(
                            SELECT RGD_NAMA
                            FROM REF_GOLDAR
                            WHERE RGD_KODE = MST_PASIEN.REF_GOLDAR_RGD_KODE
                            ) AS GOLDAR
                        ,(
                            SELECT RAG_NAMA
                            FROM REF_AGAMA
                            WHERE RAG_KODE = MST_PASIEN.REF_AGAMA_RAG_KODE
                            ) AS AGAMA
                        ,(
                            SELECT RMA_NAMA
                            FROM REF_MARITAL
                            WHERE RMA_KODE = MST_PASIEN.REF_MARITAL_RMA_KODE
                            ) AS MARITAL_STATUS
                        ,TO_CHAR(TRANS_KUNJ_PASIEN.TKPAS_TGL_RUJUK, 'DD-MM-YYYY') AS TGL_RUJUK
                        ,TRANS_KUNJ_PASIEN.MST_UNIT_INSTALASI_MINS_KODE AS KODE_POLI
                        ,TRANS_KUNJ_PASIEN.TKPAS_NOREG
                        ,TRANS_KUNJ_PASIEN.TKPAS_NOURUT_PAS
                        ,TRANS_KUNJ_PASIEN.TKPAS_NOURUT_INST
                        ,TRANS_KUNJ_PASIEN.TKPAS_PPK_NAMA
                        ,MST_PASIEN.MPAS_NAMA
                        ,MST_PASIEN.MPAS_TMP_LHR
                        ,TO_CHAR(TRANS_KUNJ_PASIEN.TKPAS_TGL_REG, 'DD/MM/YYYY') AS TGL_DAFTAR
                        ,TO_CHAR(TRANS_KUNJ_PASIEN.TKPAS_TGL_REG, 'HH24:mi') AS JAM_DAFTAR
                        ,TO_CHAR(MST_PASIEN.MPAS_TGL_LHR, 'DD/MM/YYYY') AS TGL_LAHIR
                        ,TO_CHAR(MST_PASIEN.MPAS_TGLDAFTAR, 'DD/MM/YYYY') AS TGL_MASUK
                        ,MST_PASIEN.MPAS_ALAMAT
                        ,MST_PASIEN.MPAS_GENDER
                        ,MST_PASIEN.MPAS_RT
                        ,MST_PASIEN.MPAS_RW
                        ,MST_PASIEN.MPAS_NAMA_SUTRI
                        ,MST_PASIEN.MPAS_NAMA_AYAH
                        ,MST_PASIEN.MPAS_NAMA_IBU
                        ,(
                            SELECT RPE_NAMA
                            FROM REF_PENDIDIKAN
                            WHERE RPE_KODE = MST_PASIEN.REF_PENDIDIKAN_RPE_KODE
                            ) AS PEND_PASIEN
                        ,(
                            SELECT RPE_NAMA
                            FROM REF_PENDIDIKAN
                            WHERE RPE_KODE = MST_PASIEN.REF_PENDIDIKAN_RPE_KODE_AYAH
                            ) AS PEND_AYAH
                        ,(
                            SELECT RPE_NAMA
                            FROM REF_PENDIDIKAN
                            WHERE RPE_KODE = MST_PASIEN.REF_PENDIDIKAN_RPE_KODE_IBU
                            ) AS PEND_IBU
                        ,(
                            SELECT RPE_NAMA
                            FROM REF_PENDIDIKAN
                            WHERE RPE_KODE = MST_PASIEN.REF_PENDIDIKAN_RPE_KODE_SUTRI
                            ) AS PEND_SUTRI
                        ,(
                            SELECT RPK_NAMA
                            FROM REF_PEKERJAAN
                            WHERE RPK_KODE = MST_PASIEN.REF_PEKERJAAN_RPK_KODE_SUTRI
                            ) AS PEK_SUTRI
                        ,(
                            SELECT RPK_NAMA
                            FROM REF_PEKERJAAN
                            WHERE RPK_KODE = MST_PASIEN.REF_PEKERJAAN_RPK_KODE
                            ) AS PEK_PASIEN
                        ,(
                            SELECT RPK_NAMA
                            FROM REF_PEKERJAAN
                            WHERE RPK_KODE = MST_PASIEN.REF_PEKERJAAN_RPK_KODE_AYAH
                            ) AS PEK_AYAH
                        ,(
                            SELECT RPK_NAMA
                            FROM REF_PEKERJAAN
                            WHERE RPK_KODE = MST_PASIEN.REF_PEKERJAAN_RPK_KODE_IBU
                            ) AS PEK_IBU
                        ,(
                            SELECT REF_KOTAKAB.RKO_NAMA
                            FROM REF_KOTAKAB
                            WHERE REF_KOTAKAB.RKO_KODE = MST_PASIEN.REF_KOTAKAB_RKO_KODE
                            ) AS KABUPATEN
                        ,(
                            SELECT REF_PROPINSI.RPR_NAMA
                            FROM REF_PROPINSI
                            WHERE REF_PROPINSI.RPR_KODE = MST_PASIEN.REF_PROPINSI_RPR_KODE
                            ) AS PROPINSI
                        ,(
                            SELECT REF_KECAMATAN.RKC_NAMA
                            FROM REF_KECAMATAN
                            WHERE REF_KECAMATAN.RKC_KODE = MST_PASIEN.REF_KECAMATAN_RKC_KODE
                            ) AS KECAMATAN
                        ,(
                            SELECT REF_KELURAHAN.RKL_NAMA
                            FROM REF_KELURAHAN
                            WHERE REF_KELURAHAN.RKL_KODE = MST_PASIEN.REF_KELURAHAN_RKL_KODE
                            ) AS KELURAHAN
                        ,(
                            SELECT REF_CARA_BAYAR.RCB_NAMA
                            FROM TRANS_CARA_BAYAR
                            JOIN REF_CARA_BAYAR ON REF_CARA_BAYAR.RCB_KODE = TRANS_CARA_BAYAR.REF_CR_BYR_RCB_KODE
                            WHERE TRANS_CARA_BAYAR.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kunjId . "'
                                AND TRANS_CARA_BAYAR.TCBYR_NO_URUT = 1
                            ) AS CARA_BAYAR
                        ,(
                            SELECT TRANS_CARA_BAYAR.TCBYR_NOPST
                            FROM TRANS_CARA_BAYAR
                            WHERE TRANS_CARA_BAYAR.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kunjId . "'
                                AND TRANS_CARA_BAYAR.TCBYR_NO_URUT = 1
                            ) AS ASURANSI_UTAMA
                        ,(
                            SELECT TRANS_CARA_BAYAR.TCBYR_NAMA_PEG
                            FROM TRANS_CARA_BAYAR
                            WHERE TRANS_CARA_BAYAR.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kunjId . "'
                                AND TRANS_CARA_BAYAR.TCBYR_NO_URUT = 1
                            ) AS NAMA_PEGAWAI
                        ,(
                            SELECT MST_PPKRS.MPPKRS_NAMA
                            FROM MST_PPKRS
                            JOIN TRANS_KUNJ_PASIEN ON TRANS_KUNJ_PASIEN.MST_PPKRS_MPPKRS_KODE = MST_PPKRS.MPPKRS_KODE
                            WHERE TRANS_KUNJ_PASIEN.TKPAS_RUJUK_STATUS = 1      
                                AND TRANS_KUNJ_PASIEN.TKPAS_ID = '" . $kunjId . "'
                            ) AS NAMA_PERUJUK
                        ,(
                            SELECT MST_PPKRS.MPPKRS_ALAMAT
                            FROM MST_PPKRS
                            JOIN TRANS_KUNJ_PASIEN ON TRANS_KUNJ_PASIEN.MST_PPKRS_MPPKRS_KODE = MST_PPKRS.MPPKRS_KODE
                            WHERE TRANS_KUNJ_PASIEN.TKPAS_RUJUK_STATUS = 1      
                                AND TRANS_KUNJ_PASIEN.TKPAS_ID = '" . $kunjId . "'
                            ) AS ALAMAT_PERUJUK 
                        ,(
                            SELECT trunc(months_between(sysdate, MST_PASIEN.MPAS_TGL_LHR) / 12)
                            FROM DUAL
                            ) AS YEAR
                        ,(
                            SELECT trunc(mod(months_between(sysdate, MST_PASIEN.MPAS_TGL_LHR), 12))
                            FROM DUAL
                            ) AS MONTH
                        ,(
                            SELECT trunc(sysdate - add_months(MST_PASIEN.MPAS_TGL_LHR, trunc(months_between(sysdate, MST_PASIEN.MPAS_TGL_LHR) / 12) * 12 + trunc(mod(months_between(sysdate, MST_PASIEN.MPAS_TGL_LHR), 12))))
                            FROM DUAL
                            ) AS DAY
                        ,(
                            SELECT MU_NAMALENGKAP
                            FROM MST_USER
                            WHERE MU_USERID = TKPAS_USERINSERT
                            ) AS PETUGAS
                        ,ROWNUM AS RNM
                        ,(
                            SELECT TRANS_PIC_IRNA.TPIR_NAMA
                            FROM TRANS_PIC_IRNA
                            JOIN TRANS_KUNJ_PASIEN ON TRANS_PIC_IRNA.TRANS_KUNJ_PASIEN_TKPAS_ID = TRANS_KUNJ_PASIEN.TKPAS_ID
                            WHERE TRANS_PIC_IRNA.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kunjId . "'
                            ) AS PENANGGUNG_JAWAB
                        ,(
                            SELECT MST_RUANG.MSR_NAMA
                            FROM MST_RUANG
                            JOIN TRANS_RUANG_RAWAT ON MST_RUANG.MSR_KODE = TRANS_RUANG_RAWAT.MST_RUANG_MSR_KODE
                            JOIN TRANS_KUNJ_PASIEN ON TRANS_RUANG_RAWAT.TRANS_KUNJ_PASIEN_TKPAS_ID = TRANS_KUNJ_PASIEN.TKPAS_ID
                            WHERE TRANS_RUANG_RAWAT.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kunjId . "'
                            AND TRANS_RUANG_RAWAT.TRRWT_ISBATAL!='1'
                            AND TRANS_RUANG_RAWAT.TRRWT_ID IN 
                            (SELECT MAX(TRANS_RUANG_RAWAT.TRRWT_ID) FROM TRANS_RUANG_RAWAT 
                                WHERE TRANS_RUANG_RAWAT.TRANS_KUNJ_PASIEN_TKPAS_ID ='" . $kunjId . "' 
                                AND TRANS_RUANG_RAWAT.TRRWT_ISBATAL!='1')
                            ) AS NAMA_RUANG_RAWAT
                        ,(
                            SELECT MST_RUANG.MSR_NAMA
                            FROM MST_RUANG
                            JOIN TRANS_RUANG_RAWAT ON MST_RUANG.MSR_KODE = TRANS_RUANG_RAWAT.MST_RUANG_MSR_KODE
                            JOIN TRANS_KUNJ_PASIEN ON TRANS_RUANG_RAWAT.TRANS_KUNJ_PASIEN_TKPAS_ID = TRANS_KUNJ_PASIEN.TKPAS_ID
                            WHERE TRANS_RUANG_RAWAT.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kunjId . "'
                            AND TRANS_RUANG_RAWAT.TRRWT_ISBATAL!='1'
                            AND TRANS_RUANG_RAWAT.TRRWT_ID IN 
                            (SELECT MIN(TRANS_RUANG_RAWAT.TRRWT_ID) FROM TRANS_RUANG_RAWAT 
                                WHERE TRANS_RUANG_RAWAT.TRANS_KUNJ_PASIEN_TKPAS_ID ='" . $kunjId . "' 
                                AND TRANS_RUANG_RAWAT.TRRWT_ISBATAL!='1')
                            ) AS NAMA_RUANG_RAWAT_PERTAMA
                        ,(
                            SELECT REF_KELAS.RKLS_NAMA
                            FROM REF_KELAS
                            JOIN TRANS_RUANG_RAWAT ON REF_KELAS.RKLS_KODE = TRANS_RUANG_RAWAT.REF_KELAS_RKLS_KODE
                            JOIN TRANS_KUNJ_PASIEN ON TRANS_RUANG_RAWAT.TRANS_KUNJ_PASIEN_TKPAS_ID = TRANS_KUNJ_PASIEN.TKPAS_ID
                            WHERE TRANS_RUANG_RAWAT.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kunjId . "'
                            AND TRANS_RUANG_RAWAT.TRRWT_ISBATAL!='1'
                            AND TRANS_RUANG_RAWAT.TRRWT_ID IN 
                            (SELECT MAX(TRANS_RUANG_RAWAT.TRRWT_ID) FROM TRANS_RUANG_RAWAT 
                                WHERE TRANS_RUANG_RAWAT.TRANS_KUNJ_PASIEN_TKPAS_ID ='" . $kunjId . "' 
                                AND TRANS_RUANG_RAWAT.TRRWT_ISBATAL!='1')
                            ) AS KELAS_RAWAT
                        ,(
                            SELECT MST_SMF.MSMF_NAMA
                            FROM MST_SMF
                            JOIN TRANS_KUNJ_PASIEN ON MST_SMF.MSMF_KODE = TRANS_KUNJ_PASIEN.MST_SMF_MSMF_KODE
                            WHERE TRANS_KUNJ_PASIEN.TKPAS_ID = '" . $kunjId . "'
                            ) AS NAMA_SMF
                    FROM TRANS_KUNJ_PASIEN
                    INNER JOIN MST_PASIEN ON MST_PASIEN.MPAS_NORM = TRANS_KUNJ_PASIEN.TKPAS_NOMR
                    WHERE TKPAS_ID = '" . $kunjId . "'
                    )
                WHERE RNM = 1";
        $data = $this->db->query($sql)->row();
        return $data;
    }

    /**
     * fungsi pasien dirawat
     */
    public function cariPasienDirawat($sql2) {
        $data = $this->db->query("SELECT TKP.TKPAS_ID
                     ,TKP.TKPAS_TGL_REG
                     ,TKP.TKPAS_NOREG
                     ,TKP.TKPAS_NOMR
                     ,INITCAP(MP.MPAS_NAMA) MPAS_NAMA
                     ,INITCAP(MP.MPAS_ALAMAT) MPAS_ALAMAT
                     ,MP.MPAS_GENDER
                     ,TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') AS MPAS_TGL_LHR
                     ,MR.MSR_NAMA
                     ,MKR.MKRWT_NAMA
                     ,RK.RKLS_NAMA
                     ,MBR.MBRWT_NO
                     ,RCB_NAMA
                     ,RA.RAG_NAMA
                     ,TMD.MST_ICD10CD_MICD10_KD
                     ,TMD.DTDAKHIR_KET_DIAG
                    FROM TRANS_KUNJ_PASIEN TKP
                    LEFT JOIN (
                     SELECT MST_ICD10CD_MICD10_KD
                      ,DTDAKHIR_KET_DIAG
                      ,TR_KUNJ_PAS_TKPAS_ID
                     FROM TRANS_MR_DIAGNOSA TMD
                     WHERE TMD.REF_JNS_DGNS_RJDG_KD = '01'
                     ) TMD ON TMD.TR_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
                    INNER JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
                    INNER JOIN (
                     SELECT TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
                      ,listagg(RCB.RCB_NAMA, ', ') WITHIN
                     GROUP (
                       ORDER BY RCB.RCB_NAMA
                       ) RCB_NAMA
                      ,listagg(RCB.RCB_KODE, ', ') WITHIN
                     GROUP (
                       ORDER BY RCB.RCB_KODE
                       ) RCB_KODE
                     FROM TRANS_CARA_BAYAR TCB
                     INNER JOIN REF_CARA_BAYAR RCB ON TCB.REF_CR_BYR_RCB_KODE = RCB.RCB_KODE
                     GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
                     ) TCBG ON TKP.TKPAS_ID = TCBG.TRANS_KUNJ_PASIEN_TKPAS_ID
                    LEFT JOIN (
                     SELECT MAX(TRR.TRRWT_ID) TRRWT_ID
                      ,TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                     FROM TRANS_RUANG_RAWAT TRR
                     INNER JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                     WHERE NVL(TRR.TRRWT_ISBATAL, '0') = '0'
                     GROUP BY TRANS_KUNJ_PASIEN_TKPAS_ID
                     ) SUB_TRR ON SUB_TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                    LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = SUB_TRR.TRRWT_ID
                    INNER JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                    LEFT JOIN MST_KAMAR_RAWAT MKR ON MKR.MKRWT_KODE = TRR.MST_KMR_RWT_MKRWT_KODE
                    INNER JOIN MST_BED_RWT MBR ON MBR.MBRWT_KODE = TRR.MST_BED_RWT_MBRWT_KODE
                    INNER JOIN REF_KELAS RK ON RK.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
                    LEFT JOIN REF_AGAMA RA ON RA.RAG_KODE = MP.REF_AGAMA_RAG_KODE
                    WHERE TKP.TKPAS_ISBATAL = '0'
                     AND TKP.TKPAS_ID NOT IN (
                      SELECT TRK.TRANS_KUNJ_PASIEN_TKPAS_ID
                      FROM TRANS_REGISTRASI_KELUAR TRK
                      WHERE TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                      )
                     AND TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '02' " . $sql2);
        return $data;
    }

    function getDataPenjaminBiaya($tkpasId) {
        $this->db->select("TPIR_NAMA, RHK_NAMA, TPIR_ALAMAT,
            NVL(RPR_NAMA,'-') AS RPR_NAMA, NVL(RKO_NAMA,'-') AS RKO_NAMA, NVL(RKC_NAMA,'-') AS RKC_NAMA, NVL(RKL_NAMA,'-') AS RKL_NAMA, NVL(TPIR_TELP,'-') AS TPIR_TELP,
            MPAS_NAMA, TO_CHAR(TKPAS_TGL_REG, 'DD/MM/YYYY HH24:MI:SS') AS TKPAS_TGL_REG, TKPAS_NOMR, MSR_NAMA,
            RKLS_NAMA, RCB_NAMA, MU_NAMALENGKAP,
            NVL(TPIR_RT, '-') AS TPIR_RT, NVL(TPIR_RW, '-') AS TPIR_RW
            ", FALSE);
        $this->db->from('TRANS_KUNJ_PASIEN');
        $this->db->join('TRANS_PIC_IRNA', 'TRANS_KUNJ_PASIEN.TKPAS_ID = TRANS_PIC_IRNA.TRANS_KUNJ_PASIEN_TKPAS_ID', 'LEFT');
        $this->db->join('REF_HUBUNGAN_KELUARGA', 'TRANS_PIC_IRNA.REF_HUBUNGAN_KELUARGA_RHK_KODE = REF_HUBUNGAN_KELUARGA.RHK_KODE', 'LEFT');
        $this->db->join('REF_PROPINSI', 'TRANS_PIC_IRNA.REF_PROPINSI_RPR_KODE = REF_PROPINSI.RPR_KODE', 'LEFT');
        $this->db->join('REF_KOTAKAB', 'TRANS_PIC_IRNA.REF_KOTAKAB_RKO_KODE = REF_KOTAKAB.RKO_KODE', 'LEFT');
        $this->db->join('REF_KECAMATAN', 'TRANS_PIC_IRNA.REF_KECAMATAN_RKC_KODE = REF_KECAMATAN.RKC_KODE', 'LEFT');
        $this->db->join('REF_KELURAHAN', 'TRANS_PIC_IRNA.REF_KELURAHAN_RKL_KODE = REF_KELURAHAN.RKL_KODE', 'LEFT');
        $this->db->join('MST_PASIEN', 'TRANS_KUNJ_PASIEN.TKPAS_NOMR = MST_PASIEN.MPAS_NORM', 'LEFT');
        $this->db->join('TRANS_RUANG_RAWAT', 'TRANS_KUNJ_PASIEN.TKPAS_ID = TRANS_RUANG_RAWAT.TRANS_KUNJ_PASIEN_TKPAS_ID', 'LEFT');
        $this->db->join('MST_RUANG', 'TRANS_RUANG_RAWAT.MST_RUANG_MSR_KODE = MST_RUANG.MSR_KODE', 'LEFT');
        $this->db->join('REF_KELAS', 'TRANS_RUANG_RAWAT.REF_KELAS_RKLS_KODE = REF_KELAS.RKLS_KODE', 'LEFT');
        $this->db->join('TRANS_CARA_BAYAR', 'TRANS_KUNJ_PASIEN.TKPAS_ID = TRANS_CARA_BAYAR.TRANS_KUNJ_PASIEN_TKPAS_ID', 'LEFT');
        $this->db->join('REF_CARA_BAYAR', 'TRANS_CARA_BAYAR.REF_CR_BYR_RCB_KODE = REF_CARA_BAYAR.RCB_KODE', 'LEFT');
        $this->db->join('MST_USER', 'TRANS_KUNJ_PASIEN.TKPAS_USERINSERT = MST_USER.MU_USERID', 'LEFT');
        $this->db->where('TKPAS_ID', $tkpasId);
        $this->db->where_in('MST_RUANG.REF_FUNGSI_RUANG_RFR_KODE', array(1,2)); //1=Ruang Rawat, 2=Ruang Intensif
        $qry = $this->db->get();

        if ($qry->num_rows() > 0) {
            return $qry->row();
        } else {
            return NULL;
        }
    }

    function getKonstantaCetak($namaKonstanta) {
        $this->db->from('SET_KONSTANTA_CETAK');
        $this->db->where("SKCTK_NAMA_KONS", $namaKonstanta);
        $qry = $this->db->get();

        $data = '';
        if ($qry->num_rows() > 0) {
            $data = $qry->row()->SKCTK_VALUE_KONS;
        }

        return $data;
    }

    /*
     * mengembalikan data prosedurmasuk all
     */

    function dataProsedurMasukAll() {
        $this->db->select('RPM_KODE KODE, RPM_NAMA NAMA');
        $this->db->from('REF_PROSEDUR_MASUK');
        $this->db->where('RPM_ISAKTIF', '1');
        $query = $this->db->get();
        return $query;
    }

    public function loadDataMutasiPasien($idtransruangrawat = '') {
        $sql = "SELECT  (SELECT MPG_NAMA FROM MST_PEGAWAI WHERE MPG_KODE = TRR.MST_PEGAWAI_MPG_KODE) AS DOKTER_AKHIR,
                        MINS_NAMA AS INSTALASI_AKHIR,
                        MSMF_NAMA AS SMF_AKHIR,
                        RKLS_NAMA AS KELAS_AKHIR,
                        MSR_NAMA AS RUANG_AKHIR,
                        MKRWT_NAMA AS KAMAR_AKHIR,
                        MBRWT_NO AS BED_AKHIR,
                        TO_CHAR(TRRWT_TGL_MASUK, 'DD-MM-YYYY') AS TGL_MUTASI,
                        TO_CHAR(TRRWT_TGL_MASUK, 'HH24:MI:SS') AS JAM_MUTASI,
                        (SELECT RA.RALS_NAMA FROM REF_ALASAN RA WHERE RA.RALS_KODE = TRR.REF_ALASAN_RALS_KODE_MUT) AS ALASAN,
                        INITCAP(TRR.TRRWT_KET_MUTASI) KETERANGAN,
                        TRR.TRRWT_NOREG AS NOREG,
                        MP.MPAS_NAMA AS NAMA,
                        MP.MPAS_NORM AS NOMR,
                        MP.MPAS_GENDER AS JK,
                        (SELECT TO_CHAR(TKP.TKPAS_TGL_REG,'DD-MM-YYYY HH24:MI:SS') FROM TRANS_KUNJ_PASIEN TKP WHERE TKP.TKPAS_NOREG = TRR.TRRWT_NOREG) AS TGL_REG,
                        TRANS_RRWT_ASAL,
                        (SELECT RCM.RCM_NAMA FROM REF_CARA_MASUK RCM WHERE RCM.RCM_KODE = TKP.REF_CARA_MASUK_RCM_KODE) AS CARAMASUK,
                        (SELECT RPM.RPM_NAMA FROM REF_PROSEDUR_MASUK RPM WHERE RPM.RPM_KODE = TKP.REF_PROSEDUR_MASUK_RPM_KODE) AS PROSEDURMASUK
                FROM TRANS_RUANG_RAWAT TRR 
                    LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                    LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TRR.TRRWT_NOMR
                    LEFT JOIN MST_BED_RWT MBR ON TRR.MST_BED_RWT_MBRWT_KODE = MBR.MBRWT_KODE    
                    LEFT JOIN MST_KAMAR_RAWAT MKR ON TRR.MST_KMR_RWT_MKRWT_KODE = MKR.MKRWT_KODE
                    LEFT JOIN MST_SMF MS ON TRR.MST_SMF_MSMF_KODE = MS.MSMF_KODE
                    LEFT JOIN REF_KELAS RK ON TRR.REF_KELAS_RKLS_KODE = RK.RKLS_KODE
                    LEFT JOIN MST_RUANG MR ON TRR.MST_RUANG_MSR_KODE = MR.MSR_KODE
                    LEFT JOIN MST_UNIT_INSTALASI MUI ON MR.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE
                WHERE TRR.TRRWT_ID = '" . $idtransruangrawat . "' AND NVL(TRR.TRRWT_ISBATAL,'0') = '0'
                ORDER BY TRR.TRRWT_ID DESC";
        $akhir = $this->db->query($sql)->row();
        if (!empty($akhir->TRANS_RRWT_ASAL)) {
            $sql2 = "SELECT (SELECT MPG_NAMA FROM MST_PEGAWAI WHERE MPG_KODE = TRR.MST_PEGAWAI_MPG_KODE) AS DOKTER_ASAL,
                            MINS_NAMA AS INSTALASI_ASAL,
                            MSMF_NAMA AS SMF_ASAL,
                            RKLS_NAMA AS KELAS_ASAL,
                            MSR_NAMA AS RUANG_ASAL,
                            MKRWT_NAMA AS KAMAR_ASAL,
                            MBRWT_NO AS BED_ASAL,
                            TO_CHAR(TRRWT_TGL_MASUK, 'DD-MM-YYYY') AS TGL_MASUK,
                            TO_CHAR(TRRWT_TGL_MASUK, 'HH24:MI:SS') AS JAM_MASUK
                    FROM TRANS_RUANG_RAWAT TRR 
                        LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TRR.TRRWT_NOMR
                        LEFT JOIN MST_BED_RWT MBR ON TRR.MST_BED_RWT_MBRWT_KODE = MBR.MBRWT_KODE    
                        LEFT JOIN MST_KAMAR_RAWAT MKR ON TRR.MST_KMR_RWT_MKRWT_KODE = MKR.MKRWT_KODE
                        LEFT JOIN MST_SMF MS ON TRR.MST_SMF_MSMF_KODE = MS.MSMF_KODE
                        LEFT JOIN REF_KELAS RK ON TRR.REF_KELAS_RKLS_KODE = RK.RKLS_KODE
                        LEFT JOIN MST_RUANG MR ON TRR.MST_RUANG_MSR_KODE = MR.MSR_KODE
                        LEFT JOIN MST_UNIT_INSTALASI MUI ON MR.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE
                    WHERE TRR.TRRWT_ID = '" . $akhir->TRANS_RRWT_ASAL . "' AND NVL(TRR.TRRWT_ISBATAL,'0') = '0'
                    ORDER BY TRR.TRRWT_ID DESC";
            $asal = $this->db->query($sql2)->row();
        }
        $data['asal'] = !empty($asal) ? $asal : '';
        $data['akhir'] = !empty($akhir) ? $akhir : '';
        return $data;
    }

    /**
     * fungsi load data ruang rawat
     */
    function loadDataRoomingIn($noRm) {
        $data = $this->db->query("SELECT 
                                    TRRP.TRRWT_ID,
                                    TRRP.MST_RUANG_MSR_KODE,
                                    TRRP.MST_SMF_MSMF_KODE,
                                    TRRP.MST_PEGAWAI_MPG_KODE,
                                    TRRP.MST_KMR_RWT_MKRWT_KODE,
                                    TRRP.MST_BED_RWT_MBRWT_KODE,
                                    TRRP.TRRWT_ISTITIP,
                                    TRRP.REF_KLS_RLKS_KODE_TITIP,
                                    TRRP.REF_KELAS_RKLS_KODE,
                                    TRRP.TRRWT_NOMR_GABUNG,
                                    TRRP.TRANS_KUNJ_PASIEN_TKPAS_ID,
                                    TRRP.TRRWT_NOMR,
                                    TRRP.TRRWT_NOREG,
                                    MR.MST_UNIT_INSTALASI_MINS_KODE,
                                    MR.MSR_STAT_RWTGAB 
                                FROM TRANS_RUANG_RAWAT TRRP
                                JOIN MST_RUANG MR ON MR.MSR_KODE = TRRP.MST_RUANG_MSR_KODE
                                WHERE TRRWT_ID = (
                                    SELECT 
                                        MAX(TRR.TRRWT_ID)
                                    FROM TRANS_RUANG_RAWAT TRR
                                    WHERE TRR.TRRWT_NOMR = (
                                        SELECT MP.MPAS_NORM_IBU FROM MST_PASIEN MP WHERE MP.MPAS_NORM = '" . $noRm . "'
                                        )
                                    AND NVL(TRR.TRRWT_ISBATAL,'0') = '0'
                                )");
        //AND TRR.TRRWT_TGL_KELUAR IS NULL
        return $data;
    }

    function getNoregIbu($noRegBayi) {
        $data = $this->db->query("SELECT TRRWT_NOREG FROM TRANS_RUANG_RAWAT WHERE TRRWT_ID = (
                                    SELECT 
                                        MAX(TRR.TRRWT_ID)
                                    FROM TRANS_RUANG_RAWAT TRR
                                    WHERE TRR.TRRWT_NOMR = (
                                        SELECT MP.MPAS_NORM_IBU FROM MST_PASIEN MP WHERE MP.MPAS_NORM = 
                                            (SELECT TKPAS_NOMR FROM TRANS_KUNJ_PASIEN WHERE TKPAS_NOREG = '" . $noRegBayi . "')
                                        )
                                    AND NVL(TRR.TRRWT_ISBATAL,'0') = '0'
                                )");
        $ret = $data->row();
        return $ret->TRRWT_NOREG;
    }

    function loadDataRuangRawat($params) {
        $data = $this->db->query("
                SELECT  TRRWT_ID,
                        TRR.TRRWT_NOREG,
                        TRR.MST_RUANG_MSR_KODE,
                        TRR.MST_SMF_MSMF_KODE,
                        TRR.MST_PEGAWAI_MPG_KODE,
                        TRR.MST_KMR_RWT_MKRWT_KODE,
                        TRR.MST_BED_RWT_MBRWT_KODE,
                        TRR.TRRWT_ISTITIP,
                        TRR.REF_KLS_RLKS_KODE_TITIP,
                        TRR.REF_KELAS_RKLS_KODE,
                        MR.MST_UNIT_INSTALASI_MINS_KODE,
                        TRR.TRRWT_NOMR_GABUNG,
                        TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                FROM    TRANS_RUANG_RAWAT TRR LEFT JOIN TRANS_KUNJ_PASIEN TKP
                ON      TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                JOIN    MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                WHERE   TRANS_KUNJ_PASIEN_TKPAS_ID = '$params'
                        AND NVL(TRR.TRRWT_ISBATAL,'0') = '0'
                        AND TRR.TRRWT_NOURUT = (SELECT MIN(TRRWT_NOURUT) FROM TRANS_RUANG_RAWAT WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = '$params')
            ");
        return $data;
    }

    function getJumlahBedKosong($ruang = '', $include_rusak = true, $include_konfirmasi = true) {
        if ($include_rusak) {
            $where = "AND (
                        MBRWT_ISAKTIF = 1
                        OR (
                            MBRWT_ISAKTIF = 0
                            AND REF_STATUS_INAKTIF_RSIN_KODE = '2'
                            )
                        )";
        } else {
            $where = "AND MBRWT_ISAKTIF = 1 AND REF_STATUS_INAKTIF_RSIN_KODE != '2'";
        }

        if ($include_konfirmasi) {
            $where .= "AND NVL(TMB_STATUS_PAKAI,0) IN ('0','2')";
        } else {
            $where .= "AND NVL(TMB_STATUS_PAKAI,0) = 0";
        }
        $sql = "SELECT COUNT(*) AS TOTALBED FROM (
                    SELECT C.*,
                        (CASE WHEN (C.TGL_KELUAR IS NOT NULL OR C.NOREG_TRR IS NULL) AND C.STATUS_PAKAI_SEMENTARA = '1' THEN '0' ELSE C.STATUS_PAKAI_SEMENTARA END) AS TMB_STATUS_PAKAI
                    FROM (
                        SELECT B.*,
                            (SELECT TO_CHAR(TREGKEL_TGLJAM_KELUAR,'DD-MM-YYYY HH24:MI') FROM TRANS_REGISTRASI_KELUAR TRK WHERE TRK.TREGKEL_NOREG = B.NOREG_TRR AND ROWNUM = 1) AS TGL_KELUAR
                        FROM(
                            SELECT A.*, (
                                         SELECT TRR.TRRWT_NOREG FROM TRANS_RUANG_RAWAT TRR
                                         JOIN TRANS_KUNJ_PASIEN TKP1 ON TKP1.TKPAS_ID = TRR.TRANS_KUNJ_PASIEN_TKPAS_ID AND TKP1.TKPAS_ISBATAL = '0'
                                         WHERE TRR.MST_BED_RWT_MBRWT_KODE = A.MBRWT_KODE AND NVL(TRR.TRRWT_ISBATAL,'0') = '0' AND TRR.TRRWT_TGL_KELUAR IS NULL AND TRR.TRRWT_ID = (SELECT MAX(TRR2.TRRWT_ID) FROM TRANS_RUANG_RAWAT TRR2 WHERE TRR2.MST_BED_RWT_MBRWT_KODE = A.MBRWT_KODE AND NVL(TRR2.TRRWT_ISBATAL,'0') = '0' AND TRR2.TRRWT_TGL_KELUAR IS NULL)
                                         ) AS NOREG_TRR
                            FROM (
                                SELECT MBR.MBRWT_KODE, TMB_STATUS_PAKAI AS STATUS_PAKAI_SEMENTARA, MBR.MBRWT_ISAKTIF, MBR.REF_STATUS_INAKTIF_RSIN_KODE
                                FROM MST_BED_RWT MBR
                                LEFT JOIN REF_STATUS_INAKTIF RSI ON RSI.RSIN_KODE = mbr.REF_STATUS_INAKTIF_RSIN_KODE
                                LEFT JOIN TRANS_UPDATE_BED ON TRANS_UPDATE_BED.MST_BED_RWT_MBRWT_KODE = MBR.MBRWT_KODE
                                WHERE MBR.MST_KAMAR_RAWAT_MKRWT_KODE = '" . $ruang . "'
                                ORDER BY MBRWT_KODE ASC
                            ) A      
                        ) B
                    ) C 
                )         
                WHERE 1=1 $where";
        /*$sql = "SELECT COUNT(*) AS TOTALBED
                FROM MST_BED_RWT MBR
                LEFT JOIN REF_STATUS_INAKTIF RSI ON RSI.RSIN_KODE = mbr.REF_STATUS_INAKTIF_RSIN_KODE
                LEFT JOIN TRANS_UPDATE_BED ON TRANS_UPDATE_BED.MST_BED_RWT_MBRWT_KODE = MBR.MBRWT_KODE
                WHERE MBR.MST_KAMAR_RAWAT_MKRWT_KODE = '" . $ruang . "'
                " . $where . "
                ORDER BY MBRWT_KODE ASC";*/
        $res = $this->db->query($sql)->row();
        return $res->TOTALBED;
    }

    function getInfoKelas($kodeRuang) {
        $sql = " SELECT RK.RKLS_IS_ALLOW_TITIP, RK.RKLS_NAMA 
                 FROM REF_KELAS RK LEFT 
                 JOIN MST_KAMAR_RAWAT MKR ON RK.RKLS_KODE = MKR.REF_KELAS_RLKS_KODE
                 WHERE MKRWT_KODE = '$kodeRuang'";
        $res = $this->db->query($sql)->row();
        return $res;
    }

    /**
     * fungsi pencarian list kunjungan irna optimalisasi
     */
    public function cariListKunjunganIrna($cari) {
        $sql = '';
        $sql .= "REF_JENIS_PELAYANAN_RJPLY_KODE='02' AND TKPAS_ISBATAL = '0'";
        if (!empty($cari['checkListNama'])) {
            if (!empty($cari['cariListNama'])) {
                $sql .= " AND LOWER(MPAS_NAMA) LIKE LOWER('%" . $cari['cariListNama'] . "%') ";
            }
        }
        if (!empty($cari['checkListNorm'])) {
            if (!empty($cari['cariListNorm'])) {
                $sql .= " AND TKPAS_NOMR ='" . $cari['cariListNorm'] . "'";
            }
        }
        if (!empty($cari['checkListTanggal'])) {
            if ((!empty($cari['cariListTanggalAwal'])) && (!empty($cari['cariListTanggalAkhir']))) {
                $sql .= " AND TRUNC(TKPAS_TGL_REG) between TO_DATE('" . $cari['cariListTanggalAwal'] . "', 'DD-MM-YYYY') AND TO_DATE('" . $cari['cariListTanggalAkhir'] . "', 'DD-MM-YYYY') ";
            }
        }
        if (!empty($cari['checkListSubPelayanan'])) {
            if (!empty($cari['cariListSubPelayanan'])) {
                $sql .= " AND C.MST_RUANG_MSR_KODE like '" . $cari['cariListSubPelayanan'] . "%'";
            }
        }
        if (!empty($cari['checkListRuangRawat'])) {
            if (!empty($cari['cariListRuangRawat'])) {
                $sql .= " AND C.MST_RUANG_MSR_KODE ='" . $cari['cariListRuangRawat'] . "'";
            }
        }
        if (!empty($cari['checkListCaraBayar'])) {
            if (!empty($cari['cariListCaraBayar'])) {
                $sql .= " AND RCB_KODE like '" . $cari['cariListCaraBayar'] . "%'";
            }
        }
        $query = $this->db->query("
            SELECT *
                     FROM (
                       SELECT ALL_DATA.*
                        ,ROWNUM rnum
                       FROM (
                    SELECT 
                     A.TKPAS_ID
                     ,A.TKPAS_NOREG
                     ,A.TKPAS_TGL_REG
                     ,TO_CHAR(A.TKPAS_TGL_REG, 'DD-MM-YYYY') AS TGL_REG
                     ,TO_CHAR(A.TKPAS_TGL_REG, 'HH24:MI:SS') AS JAM_REG
                     ,A.REF_JENIS_PELAYANAN_RJPLY_KODE
                     ,A.MST_UNIT_INSTALASI_MINS_KODE
                     ,A.REF_PROSEDUR_MASUK_RPM_KODE
                     ,TO_CHAR(B.MPAS_TGLDAFTAR, 'DD-MM-YYYY') AS TGL_DAFTAR
                     ,TO_CHAR(B.MPAS_TGLDAFTAR, 'HH24:MI:SS') AS JAM_DAFTAR
                     ,B.MPAS_NORM
                     ,INITCAP(B.MPAS_NAMA) MPAS_NAMA
                     ,UPPER(B.MPAS_GENDER) MPAS_GENDER
                     ,TO_CHAR(B.MPAS_TGL_LHR, 'DD-MM-YYYY') MPAS_TGL_LHR
                     ,INITCAP(B.MPAS_ALAMAT) MPAS_ALAMAT
                     ,C.TRRWT_TGL_MASUK
                     ,C.TRRWT_TGL_KELUAR
                     ,C.MST_RUANG_MSR_KODE
                     ,C.MST_KMR_RWT_MKRWT_KODE
                     ,C.REF_KELAS_RKLS_KODE AS RKLS_KODE
                     ,C.MST_BED_RWT_MBRWT_KODE
                     ,D.RJPLY_NAMA
                     ,E.RPM_NAMA
                     ,I.RKLS_NAMA
                     ,F.MSR_NAMA
                     ,G.MKRWT_NAMA
                     ,H.MBRWT_NO
                     ,J.NAMA_CARA_BAYAR AS DAFTAR
                     ,B.MPAS_TGLDAFTAR
                     ,CASE 
                        WHEN K.REF_STATUS_KUNJ_KODE_REG = '03' 
                        OR K.REF_STATUS_KUNJ_KODE_BYR = '10'
                        OR K.REF_STATUS_KUNJ_KODE_BYR = '18'
                        OR K.REF_STATUS_KUNJ_KODE_RGN = '12'
                        OR K.REF_STATUS_KUNJ_KODE_PIUT = '14'
                        THEN 1 
                        ELSE 0 END IS_AKTIF
                     ,CASE 
                        WHEN K.REF_STATUS_KUNJ_KODE_BYR = '09'
                        THEN 1 
                        ELSE 0 END IS_DISABLE_CANCEL
                     ,CASE 
                        WHEN K.REF_STATUS_KUNJ_KODE_PLY = '07'
                        THEN 1
                        ELSE 0 END IS_PELAYANAN
                    ,(SELECT COUNT(TSHRWT_ID) FROM TRANS_STOP_HARI_RAWAT WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = A.TKPAS_ID) IS_STOP
                    FROM TRANS_KUNJ_PASIEN A
                    INNER JOIN MST_PASIEN B ON B.MPAS_NORM = A.TKPAS_NOMR
                    LEFT JOIN TRANS_RUANG_RAWAT C ON C.TRANS_KUNJ_PASIEN_TKPAS_ID = A.TKPAS_ID
                    LEFT JOIN REF_JENIS_PELAYANAN D ON D.RJPLY_KODE=A.REF_JENIS_PELAYANAN_RJPLY_KODE
                    LEFT JOIN REF_PROSEDUR_MASUK E ON E.RPM_KODE=A.REF_PROSEDUR_MASUK_RPM_KODE
                    LEFT JOIN MST_RUANG F ON F.MSR_KODE = C.MST_RUANG_MSR_KODE
                    LEFT JOIN MST_KAMAR_RAWAT G ON G.MKRWT_KODE = C.MST_KMR_RWT_MKRWT_KODE
                    LEFT JOIN MST_BED_RWT H ON H.MBRWT_KODE = C.MST_BED_RWT_MBRWT_KODE 
                    LEFT JOIN REF_KELAS I ON I.RKLS_KODE = C.REF_KELAS_RKLS_KODE
                    INNER JOIN 
                    (
                     SELECT J.TRANS_KUNJ_PASIEN_TKPAS_ID
                     ,listagg(K.RCB_NAMA, ', ') WITHIN
                     GROUP 
                     (
                      ORDER BY K.RCB_NAMA
                     ) NAMA_CARA_BAYAR
                     ,listagg(K.RCB_KODE, ', ') WITHIN
                     GROUP 
                     (
                      ORDER BY K.RCB_KODE
                     ) RCB_KODE
                         FROM TRANS_CARA_BAYAR J
                         INNER JOIN REF_CARA_BAYAR K ON J.REF_CR_BYR_RCB_KODE = K.RCB_KODE
                         GROUP BY J.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) J ON A.TKPAS_ID = J.TRANS_KUNJ_PASIEN_TKPAS_ID
                    LEFT JOIN TRANS_STATUS_KUNJ_PASIEN K ON K.TSKPAS_NOREG = A.TKPAS_NOREG
                    WHERE " . $sql . "
                     AND C.TRRWT_NOURUT = 
                     (
                         SELECT MIN(TRRWT_NOURUT)
                         FROM TRANS_RUANG_RAWAT
                         WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = A.TKPAS_ID
                     )
                     AND A.TKPAS_ISBATAL = '0'
                    ORDER BY A.TKPAS_TGL_REG DESC
                     ) ALL_DATA
                      WHERE rownum <= 300
                     )
                    WHERE rnum >= 1
        ");
        return $query;
    }

    public function cekMutasiSebelumnya($param = '') {
        //cari bed rawat kini
        $sqlKini = "SELECT MST_BED_RWT_MBRWT_KODE, MBRWT_NO FROM
                    (
                        SELECT MST_BED_RWT_MBRWT_KODE, MBRWT_NO, ROWNUM AS RNM FROM
                        (
                            SELECT MST_BED_RWT_MBRWT_KODE, MBRWT_NO
                            FROM TRANS_RUANG_RAWAT 
                            JOIN MST_BED_RWT ON MST_BED_RWT.MBRWT_KODE = TRANS_RUANG_RAWAT.MST_BED_RWT_MBRWT_KODE
                            WHERE TRRWT_NOREG = '" . $param['noreg'] . "' 
                            AND NVL(TRRWT_ISBATAL,'0') = '0'
                            ORDER BY TRRWT_ID DESC
                        ) A
                    )
                    WHERE RNM = 1";
        $bed_rawat_kini = $this->db->query($sqlKini)->row();

        $sqlLalu = "SELECT MST_BED_RWT_MBRWT_KODE, MBRWT_NO FROM
                    (
                        SELECT MST_BED_RWT_MBRWT_KODE, MBRWT_NO, ROWNUM AS RNM FROM
                        (
                            SELECT MST_BED_RWT_MBRWT_KODE, MBRWT_NO
                            FROM TRANS_RUANG_RAWAT 
                            JOIN MST_BED_RWT ON MST_BED_RWT.MBRWT_KODE = TRANS_RUANG_RAWAT.MST_BED_RWT_MBRWT_KODE
                            WHERE TRRWT_NOREG = '" . $param['noreg'] . "' 
                            AND NVL(TRRWT_ISBATAL,'0') = '0'
                            ORDER BY TRRWT_ID DESC
                        ) A
                    )
                    WHERE RNM = 2";
        $bed_rawat_lalu = $this->db->query($sqlLalu)->row();

        /* cek fungsi ruang saat ini pacu(ref ruang = 3) atau bukan */
        if (!empty($bed_rawat_kini->MST_BED_RWT_MBRWT_KODE)) {
            $sqlPacu = "SELECT (CASE REF_FUNGSI_RUANG_RFR_KODE WHEN '3' THEN '1' ELSE '0' END) AS FUNGSIRUANG FROM MST_RUANG WHERE MSR_KODE = 
                    (   
                        SELECT MST_RUANG_MSR_KODE FROM MST_KAMAR_RAWAT WHERE MKRWT_KODE =
                        (
                            SELECT MST_KAMAR_RAWAT_MKRWT_KODE FROM MST_BED_RWT WHERE MBRWT_KODE = '" . $bed_rawat_kini->MST_BED_RWT_MBRWT_KODE . "'
                        )
                    )";
            $isPacu = $this->db->query($sqlPacu)->row();

            /* jika pacu, cari ruang rawat sebelum pacu */
            if (!empty($isPacu->FUNGSIRUANG) && $isPacu->FUNGSIRUANG == '1') {
                if (!empty($bed_rawat_lalu->MST_BED_RWT_MBRWT_KODE)) {
                    $sqlBed = "SELECT MBRWT_KODE, MBRWT_NO FROM MST_BED_RWT WHERE MST_KAMAR_RAWAT_MKRWT_KODE = '" . $param['kamar'] . "' AND MBRWT_KODE = '" . $bed_rawat_lalu->MST_BED_RWT_MBRWT_KODE . "'";
                    $bed_rawat = $this->db->query($sqlBed)->row();
                    return $bed_rawat;
                }
            }
        } else {
            return NULL;
        }
    }

    public function getRuangRawat($id = '') {
        $this->db->select('MSR_IS_VIA_RESERVASI');
        $this->db->select('MSR_KODE');
        $this->db->select('MSR_NAMA');
        $this->db->select('MSR_STAT_RWTGAB');
        $this->db->from('MST_RUANG');
        if (!empty($id)) {
            $this->db->where('MSR_KODE', $id);
            $data = $this->db->get()->row();
        } else {
            $data = $this->db->get()->result();
        }
        return $data;
    }

    public function getKamarRawat($id = '') {
        $this->db->select('MKRWT_KODE');
        $this->db->select('MKRWT_NAMA');
        $this->db->select('MR.REF_FUNGSI_RUANG_RFR_KODE');
        $this->db->from('MST_KAMAR_RAWAT MKR');
        $this->db->join('MST_RUANG MR', 'MR.MSR_KODE = MKR.MST_RUANG_MSR_KODE', 'left');
        $this->db->order_by('MKRWT_KODE', 'asc');

        if (!empty($id)) {
            $this->db->where('MKR.MKRWT_KODE', $id);
            $data = $this->db->get()->row();
        } else {
            $data = $this->db->get()->result();
        }
        return $data;
    }

    public function getKelas($id = "") {
        $this->db->select('RKLS_KODE');
        $this->db->select('RKLS_NAMA');
        $this->db->where('RKLS_KODE', $id);
        $data = $this->db->get('REF_KELAS')->row();

        return $data;
    }

    public function cekHasilGroupingInacbg($tkpasId = '') {
        $this->db->select('COUNT(THGINA_ID) AS TOTAL', false);
        $this->db->where('TRANS_KUNJ_TKPAS_ID', $tkpasId);
        $res = $this->db->get('TRANS_HASIL_GROUP_INACBG')->row();

        if (!empty($res->TOTAL) && $res->TOTAL > 0) {
            $ret = '0';
        } else {
            $ret = '1';
        }

        return $ret;
    }

    public function getOldOutDate($tkpasId) {
        $sql = "SELECT TO_CHAR(THREGKEL_TGLJAM_KELUAR, 'DD-MM-YYYY HH24:MI:SS') AS TGL_KELUAR
                FROM (
                    SELECT THREGKEL_ID
                        ,THREGKEL_TGLJAM_KELUAR
                    FROM TRANS_HAPUS_REG_KELUAR
                    WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = '$tkpasId'
                    ORDER BY THREGKEL_ID DESC
                    )
                WHERE ROWNUM = 1";
        $ret = $this->db->query($sql)->row();

        if (!empty($ret->TGL_KELUAR)) {
            return $ret->TGL_KELUAR;
        } else {
            return NULL;
        }
    }

    public function cekOlderThanLastMutation($tkpasId, $tglCheckOut) {
        $sql = "SELECT 
                TO_CHAR(TRRWT_TGL_MASUK,'DD-MM-YYYY HH24:MI:SS') AS TGL_MASUK,
                (CASE WHEN TRRWT_TGL_MASUK < TO_DATE('$tglCheckOut','DD-MM-YYYY HH24:MI:SS') THEN 1 ELSE 0 END) IS_OLDER  
                FROM TRANS_RUANG_RAWAT WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = $tkpasId
                AND NVL(TRRWT_ISBATAL,'0') = '0'
                AND TRRWT_ID = (SELECT MAX(TRRWT_ID) FROM TRANS_RUANG_RAWAT WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = $tkpasId AND NVL(TRRWT_ISBATAL,'0') = '0')";
        $ret = $this->db->query($sql)->row();

        if (!empty($ret)) {
            return array('is_older' => $ret->IS_OLDER, 'tgl_masuk' => $ret->TGL_MASUK);
        } else {
            return NULL;
        }
    }

    public function isJkn($noReg) {
        $sql = "SELECT * FROM (
                    SELECT 
                        (CASE WHEN TCB.TCBYR_JNS_BAYAR = '04.06' THEN 1 ELSE 0 END) AS IS_JKN,
                        (CASE WHEN SUBSTR(TRIM(UPPER(TCB.TCBYR_NOSJP)), 0, 8) = '1202R001' AND LENGTH(TCB.TCBYR_NOSJP) = 19 THEN 1 ELSE 0 END) AS VERIFIED_SEP,
                        RCB.RCB_NAMA AS CARA_BAYAR,
                        TCB.TCBYR_NOMR AS NOMR,
                        RJP.RJPLY_NAMA AS PELAYANAN
                    FROM TRANS_CARA_BAYAR TCB
                    LEFT JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
                    JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
                    JOIN REF_JENIS_PELAYANAN RJP ON RJP.RJPLY_KODE = TKP.REF_JENIS_PELAYANAN_RJPLY_KODE
                    WHERE 
                    TCB.TCBYR_NOREG =  '".$noReg."'
                ) A
                WHERE A.IS_JKN = 1";
        $ret = $this->db->query($sql)->row_array();
        return $ret;
    }

    public function cekJadwalFasttrack($param) {
        $this->db->select('COUNT(*) AS TOTAL');
        $this->db->where('TJFT_NOREG_IRJ',$param['noreg']);
        $res = $this->db->get("TRANS_JADWAL_FAST_TRACK")->row();
        return $res->TOTAL;
    }

    public function getDataReservasi($condition) {
        $this->db->select("TR.TRSV_ID");
        $this->db->select("TO_CHAR(TR.TRSV_TANGGAL,'DD-MM-YYYY') AS TRSV_TANGGAL", FALSE);
        $this->db->select("TR.TRSV_IS_PASIEN_BARU");
        $this->db->select("TR.TRSV_NOMR");
        $this->db->select("TR.TRSV_NAMA");
        $this->db->select("TR.TRSV_TEMPAT_LAHIR");
        $this->db->select("TO_CHAR(TR.TRSV_TGL_LAHIR,'DD-MM-YYYY') AS TRSV_TGL_LAHIR", FALSE);
        $this->db->select("TR.TRSV_JK");
        $this->db->select("TR.TRSV_ALAMAT");
        $this->db->select("TR.TRSV_NOTELP");
        $this->db->select("TR.TRANS_KUNJ_PAS_TKPAS_ID_AWAL");
        $this->db->select("TR.TRSV_NOREG_AWAL");
        $this->db->select("TR.REF_CR_RESERVASI_RCR_KODE");
        $this->db->select("TR.REF_JENIS_PELAYANAN_RJPLY_KODE");
        $this->db->select("TR.MST_SMF_MSMF_KODE");
        $this->db->select("TR.MST_UNIT_INSTALASI_MINS_KODE");
        $this->db->select("MUI.MINS_NAMA");
        $this->db->select("TR.MST_RUANG_MSR_KODE");
        $this->db->select("MR.MSR_NAMA");
        $this->db->select("TR.REF_KELAS_RKLS_KODE");
        $this->db->select("RK.RKLS_NAMA");
        $this->db->select("TO_CHAR(TR.TRSV_TGL_RENCANA,'DD-MM-YYYY') AS TRSV_TGL_RENCANA", FALSE);
        $this->db->select("TO_CHAR(TR.TRSV_TGL_BATAS_KONFIRMASI,'DD-MM-YYYY HH24:MI:SS') AS TRSV_TGL_BATAS_KONFIRMASI", FALSE);
        $this->db->select("TR.MST_PEGAWAI_MPG_KODE");
        $this->db->select("TR.TRSV_URUTAN_RESERVASI");
        $this->db->select("TR.TRSV_URUTAN_LVL_CITO AS KODE_LVL_CITO");
        $this->db->select("(CASE WHEN TR.TRSV_URUTAN_LVL_CITO = '1' THEN 'Sangat Penting' WHEN TR.TRSV_URUTAN_LVL_CITO = '2' THEN 'Penting' ELSE 'Normal' END) AS LVL_CITO", FALSE);
        $this->db->select("TR.TRSV_PIC");
        $this->db->select("TR.TRSV_NOTELP_PIC");
        $this->db->select("TR.TRSV_KET_RESERVASI");
        $this->db->select("TR.TRANS_KUNJ_PAS_TKPAS_ID_REG");
        $this->db->select("TR.TRSV_NOREG_REGISTRASI");
        $this->db->select("TR.TRSV_INSERTDATE");
        $this->db->select("TR.TRSV_USERINSERT");
        $this->db->select("TR.TRSV_ISBATAL");
        $this->db->select("TR.TRSV_USERBATAL");
        $this->db->select("TR.TRSV_LASTUPDATE");
        $this->db->select("TR.TRSV_USERUPDATE");
        $this->db->select("TR.MST_KAMAR_RWT_MKRWT_KODE");
        $this->db->select("TR.MST_BED_RWT_MBRWT_KODE");
        $this->db->select('TR.MST_ICD10CODE_MICD10_KODE AS KODE_DIAGNOSA_RESERVASI');
        $this->db->select('TR.TRSV_KET_DIAGNOSA AS KET_DIAGNOSA_RESERVASI');
        $this->db->select('TR.TRSV_IS_FAST_TRACK AS IS_FAST_TRACK');
        $this->db->select('TR.TRSV_IS_PASIEN_PAKET_TIND AS IS_PASIEN_PAKET');
        $this->db->select('MPTR.MPTRS_NAMA AS NAMA_PAKET');
        $this->db->select("(SELECT COUNT(*) FROM TRANS_JADWAL_FAST_TRACK WHERE TJFT_NOREG_IRJ = TR.TRSV_NOREG_AWAL) AS TOTAL_JADWAL_FASTTRACK",FALSE);
        $this->db->from('TRANS_RESERVASI TR');
        $this->db->join('MST_PAKET_TINDAKAN_RS MPTR', 'MPTR.MPTRS_KODE = TR.MST_PAKET_TIND_RS_MPTRS_KODE', 'left');
        $this->db->join('MST_UNIT_INSTALASI MUI', 'TR.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE', 'left');
        $this->db->join('MST_RUANG MR', 'TR.MST_RUANG_MSR_KODE = MR.MSR_KODE', 'left');
        $this->db->join('REF_KELAS RK', 'REF_KELAS_RKLS_KODE = RK.RKLS_KODE', 'left');
        $this->db->join('REF_CARA_RESERVASI RCR', 'RCR.RCR_KODE = TR.REF_CR_RESERVASI_RCR_KODE', 'left');
        $this->db->where('TR.TRSV_ISBATAL', '0');
        $this->db->where('RCR.RCR_IS_INTERNAL', 1);
        // $this->db->not_like('TR.MST_UNIT_INSTALASI_MINS_KODE', '01', 'after'); // selain rawat jalan
        $this->db->where("SUBSTR(TR.MST_UNIT_INSTALASI_MINS_KODE,0,2) = '02'"); // hanya rawat inap

        if (!empty($condition['kode_reservasi'])) {
            $this->db->where('TR.TRSV_ID', $condition['kode_reservasi']);
        }
        if (!empty($condition['smf'])) {
            $this->db->where('TR.MST_SMF_MSMF_KODE', $condition['smf']);
        }
        if (!empty($condition['instalasi'])) {
            $this->db->where('TR.MST_UNIT_INSTALASI_MINS_KODE', $condition['instalasi']);
        }
        if (!empty($condition['ruang'])) {
            $this->db->where('TR.MST_RUANG_MSR_KODE', $condition['ruang']);
        }
        if (!empty($condition['kelas'])) {
            $this->db->where('TR.REF_KELAS_RKLS_KODE', $condition['kelas']);
        }
        if (!empty($condition['nama'])) {
            $this->db->like('LOWER(TR.TRSV_NAMA)', $condition['nama'], 'after'); //lowercase
        }
        if (!empty($condition['tgl_awal'])) {
            $this->db->where("TR.TRSV_TANGGAL >=", "TO_DATE('" . $condition['tgl_awal'] . " 00:00:00','DD-MM-YYYY HH24:MI:SS')", FALSE);
        }
        if (!empty($condition['tgl_akhir'])) {
            $this->db->where("TR.TRSV_TANGGAL <=", "TO_DATE('" . $condition['tgl_akhir'] . " 23:59:59','DD-MM-YYYY HH24:MI:SS')", FALSE);
        }
        if (!empty($condition['id_kunjungan'])) {
            $this->db->where("TR.TRANS_KUNJ_PAS_TKPAS_ID_AWAL", $condition['id_kunjungan']);
        }
        if (!empty($condition['kode_verifikasi'])) {
            $this->db->where("TR.TRSV_IS_VERIF", $condition['kode_verifikasi']);
        }
        if (!empty($condition['no_rm'])) {
            $this->db->where("TR.TRSV_NOMR", $condition['no_rm']);
        }
        if (!empty($condition['pelayanan'])) {
            switch ($condition['pelayanan']) {
                case '02':
                    $this->db->where("TR.TRSV_NOREG_AWAL IS NOT NULL", null, FALSE);
                    $this->db->where("TR.TRSV_NOREG_REGISTRASI IS NULL", null, FALSE);
                    break;
                case '03':
                    $this->db->where("TR.TRSV_NOREG_REGISTRASI IS NULL", null, FALSE);
                    break;
                default:
                    # code...
                    break;
            }
        }

        $this->db->order_by('TR.REF_KELAS_RKLS_KODE', 'asc');
        $this->db->order_by('TR.MST_RUANG_MSR_KODE', 'asc');
        $this->db->order_by('TR.TRSV_URUTAN_RESERVASI', 'asc');

        $res = $this->db->get()->result();
        return $res;
    }

    public function getDiagnosaReservasi($kode_reservasi) {
        $sql = "SELECT
            TR.TRSV_NOREG_AWAL AS NOREG,
            MICD.MICD10_KODE AS KODE_DIAGNOSA,
            MICD.MICD10_PENYAKIT AS NAMA_DIAGNOSA,
            TR.TRSV_KET_DIAGNOSA AS KET_DIAGNOSA
        FROM TRANS_RESERVASI TR
        LEFT JOIN MST_ICD10CODE MICD ON MICD.MICD10_KODE = TR.MST_ICD10CODE_MICD10_KODE
        WHERE TR.TRSV_ID = $kode_reservasi";

        $res = $this->db->query($sql)->row_array();

        if (!empty($res['KODE_DIAGNOSA'])) {
            $ret = $res;
            $ret['status'] = 1;
        } else {
            if (!empty($res['NOREG'])) {
                $sql1 = "SELECT
                    TMRD.MST_ICD10CD_MICD10_KD AS KODE_DIAGNOSA,
                    MICD.MICD10_PENYAKIT AS NAMA_DIAGNOSA,
                    TMRD.DTDAKHIR_KET_DIAG AS KET_DIAGNOSA
                FROM TRANS_MR_DIAGNOSA TMRD
                LEFT JOIN TRANS_UBAH_MR_DIAGNOSA TUMRD ON TUMRD.TRANS_MR_DIAG_DTDAKHIR_ID = TMRD.DTDAKHIR_ID
                JOIN MST_ICD10CODE MICD ON MICD.MICD10_KODE = TMRD.MST_ICD10CD_MICD10_KD
                WHERE TMRD.DTDAKHIR_NOREG = '".$res['NOREG']."'
                AND NVL(TMRD.DTDAKHIR_ISBATAL,0) = 0
                AND TUMRD.TUMSDIAG_ID IS NULL
                AND TMRD.REF_JNS_DGNS_RJDG_KD = '02'";

                $res1 = $this->db->query($sql1)->row_array();

                if (!empty($res1['KODE_DIAGNOSA'])) {
                    $ret = $res1;
                    $ret['status'] = 1;
                } else {
                    $sql2 = "SELECT
                        TMRD.MST_ICD10CD_MICD10_KD AS KODE_DIAGNOSA,
                        MICD.MICD10_PENYAKIT AS NAMA_DIAGNOSA,
                        TMRD.DTDAKHIR_KET_DIAG AS KET_DIAGNOSA
                    FROM TRANS_MR_DIAGNOSA TMRD
                    LEFT JOIN TRANS_UBAH_MR_DIAGNOSA TUMRD ON TUMRD.TRANS_MR_DIAG_DTDAKHIR_ID = TMRD.DTDAKHIR_ID
                    JOIN MST_ICD10CODE MICD ON MICD.MICD10_KODE = TMRD.MST_ICD10CD_MICD10_KD
                    WHERE TMRD.DTDAKHIR_NOREG = '".$res['NOREG']."'
                    AND NVL(TMRD.DTDAKHIR_ISBATAL,0) = 0
                    AND TUMRD.TUMSDIAG_ID IS NULL
                    AND TMRD.REF_JNS_DGNS_RJDG_KD = '01'";                    

                    $res2 = $this->db->query($sql2)->row_array();

                    if (!empty($res2['KODE_DIAGNOSA'])) {
                        $ret = $res2;
                        $ret['status'] = 1;
                    } else {
                        $sql3 = "SELECT
                            MICD.MICD10_KODE AS KODE_DIAGNOSA,
                            MICD.MICD10_PENYAKIT AS NAMA_DIAGNOSA,
                            TKP.TKPAS_CATATAN AS KET_DIAGNOSA
                        FROM TRANS_KUNJ_PASIEN TKP
                        JOIN MST_ICD10CODE MICD ON MICD.MICD10_KODE = TKP.MST_ICD10CODE_MICD10_KODE
                        WHERE TKP.TKPAS_NOREG = '".$res['NOREG']."'
                        AND TKP.TKPAS_ISBATAL = '0'";

                        $res3 = $this->db->query($sql3)->row_array();

                        if (!empty($res3['KODE_DIAGNOSA'])) {
                            $ret = $res3;
                            $ret['status'] = 1;
                        } else {
                            $ret['status'] = 0;
                        }
                    }
                }
            }
        }

        return $ret;
    }

    public function isNotAllowedReservasi($no_rm) {
        $this->db->select("TR.TRSV_ID");
        $this->db->select("TR.TRSV_URUTAN_RESERVASI");
        $this->db->from('TRANS_RESERVASI TR');
        $this->db->join('MST_UNIT_INSTALASI MUI', 'TR.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE', 'left');
        $this->db->join('MST_RUANG MR', 'TR.MST_RUANG_MSR_KODE = MR.MSR_KODE', 'left');
        $this->db->join('REF_KELAS RK', 'REF_KELAS_RKLS_KODE = RK.RKLS_KODE', 'left');
        $this->db->where('TR.TRSV_ISBATAL', '0');
        $this->db->where('TR.TRSV_NOMR', $no_rm);
        $this->db->where("TR.REF_CR_RESERVASI_RCR_KODE !=",'04', FALSE); //reservasi online
        $this->db->where("TR.TRSV_IS_VERIF !=", '2', FALSE); //verif dan terregistrasi
        $this->db->where("TR.TRSV_IS_VERIF !=", '1', FALSE); //verif
        $this->db->where("TR.TRSV_IS_VERIF !=", '3', FALSE); //belum verif sudah terregistrasi
        $this->db->where("TR.TRSV_IS_VERIF !=", '4', FALSE); //release reservasi
        $this->db->not_like('TR.MST_UNIT_INSTALASI_MINS_KODE', '01', 'after'); // selain rawat jalan
        $res = $this->db->get()->row();

        return $res;
    }

    public function updateDataReservasi($data = array(), $condition = array()) {
        $this->db->where('TRSV_ISBATAL', '0');
        $this->db->set('TRSV_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->update('TRANS_RESERVASI', $data, $condition);
    }

    public function batalReservasiRegistrasi($kode_reservasi = '') {
        $this->db->where('TRSV_ID', $kode_reservasi);
        $this->db->set('TRANS_KUNJ_PAS_TKPAS_ID_AWAL', 'NULL', FALSE);
        $this->db->set('TRSV_NOREG_AWAL', 'NULL', FALSE);
        $res = $this->db->update('TRANS_RESERVASI');
        return $res;
    }

    public function getDataRujukanByNoRM($noRm) {
        $sql = "SELECT * FROM (SELECT
                    TKPAS_ID ,
                    TKPAS_NOREG ,
                    MPAS_TGLDAFTAR ,
                    to_char(TKPAS_TGL_REG,'DD MON YYYY hh24:mi:ss') AS TKPAS_TGL_REG ,
                    MPAS_NORM ,
                    MPAS_NAMA ,
                    MPAS_GENDER ,
                    to_char(MPAS_TGL_LHR,'DD MON YYYY') AS MPAS_TGL_LHR ,
                    MPAS_ALAMAT ,
                    REF_JENIS_PELAYANAN_RJPLY_KODE ,
                    RJPLY_KODE ,
                    RJPLY_NAMA ,
                    MST_UNIT_INSTALASI_MINS_KODE ,
                    MINS_KODE ,
                    MINS_NAMA ,
                    DAFTAR ,
                    DAFTARKODE ,
                    REF_PROSEDUR_MASUK_RPM_KODE ,
                    RPM_KODE ,
                    RPM_NAMA
                FROM
                    MST_PASIEN p JOIN TRANS_KUNJ_PASIEN kp
                        ON p.MPAS_NORM = kp.TKPAS_NOMR JOIN(
                        SELECT
                            A.TRANS_KUNJ_PASIEN_TKPAS_ID ,
                            listagg(
                                B.RCB_NAMA ,
                                ', '
                            ) WITHIN GROUP(
                            ORDER BY
                                A.TCBYR_NO_URUT ASC
                            ) DAFTAR ,
                            listagg(
                                B.RCB_KODE ,
                                ', '
                            ) WITHIN GROUP(
                            ORDER BY
                                A.TCBYR_NO_URUT ASC
                            ) DAFTARKODE
                        FROM
                            TRANS_CARA_BAYAR A INNER JOIN REF_CARA_BAYAR B
                                ON A.REF_CR_BYR_RCB_KODE = B.RCB_KODE
                        GROUP BY
                            A.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) TCB
                        ON kp.TKPAS_ID = TCB.TRANS_KUNJ_PASIEN_TKPAS_ID JOIN MST_UNIT_INSTALASI ui
                        ON kp.MST_UNIT_INSTALASI_MINS_KODE = ui.MINS_KODE JOIN REF_JENIS_PELAYANAN jp
                        ON kp.REF_JENIS_PELAYANAN_RJPLY_KODE = jp.RJPLY_KODE JOIN REF_PROSEDUR_MASUK pm
                        ON kp.REF_PROSEDUR_MASUK_RPM_KODE = pm.RPM_KODE
                WHERE
                    TKPAS_ISBATAL = '0' AND REF_JENIS_PELAYANAN_RJPLY_KODE NOT IN('02','04') 
                    AND MPAS_NORM = '" . $noRm . "'
                    AND TKPAS_NOREG NOT IN (
                        SELECT TKPAS_NOREG_ASAL FROM TRANS_KUNJ_PASIEN 
                        WHERE REF_JENIS_PELAYANAN_RJPLY_KODE = '02' 
                            AND TKPAS_ISBATAL = '0'
                            AND TKPAS_NOREG_ASAL IS NOT NULL
                    )
                GROUP BY
                    TKPAS_ID ,
                    TKPAS_NOREG ,
                    MPAS_TGLDAFTAR ,
                    DAFTAR ,
                    DAFTARKODE ,
                    REF_PROSEDUR_MASUK_RPM_KODE ,
                    RPM_KODE ,
                    RPM_NAMA ,
                    TKPAS_TGL_REG ,
                    MPAS_NORM ,
                    MPAS_NAMA ,
                    MPAS_GENDER ,
                    MPAS_TGL_LHR ,
                    MPAS_ALAMAT ,
                    REF_JENIS_PELAYANAN_RJPLY_KODE ,
                    RJPLY_KODE ,
                    RJPLY_NAMA ,
                    MST_UNIT_INSTALASI_MINS_KODE ,
                    MINS_KODE ,
                    MINS_NAMA ,
                    TKPAS_TGL_REG
                ORDER BY
                    kp.TKPAS_TGL_REG DESC) WHERE ROWNUM < 11";
        $res = array();
        if (!empty($noRm)) {
            $res = $this->db->query($sql)->result();
        }
        return $res;
    }

    public function getGroupIdbyPassword($username = '', $password = '') {
        $this->db->select('MST_GROUP_MG_ID');
        $this->db->where('MU_USERNAME', $username);
        $this->db->where('MU_PASSWORD', $password);
        $res = $this->db->get('MST_USER')->row();

        if (!empty($res->MST_GROUP_MG_ID)) {
            return $res->MST_GROUP_MG_ID;
        } else {
            return 0;
        }
    }

	public function getLastRoom($kunjID=''){
        $this->db->select('MR.MSR_NAMA', FALSE);
        $this->db->select('MKR.MKRWT_NAMA', FALSE);
        $this->db->select('RK.RKLS_NAMA', FALSE);
        $this->db->select('(SELECT RKLS_NAMA FROM REF_KELAS WHERE RKLS_KODE = TRR.REF_KLS_RLKS_KODE_TITIP) AS KELAS_TITIP', FALSE);
        
        $this->db->join('MST_RUANG MR', 'MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE', 'inner');
        $this->db->join('MST_KAMAR_RAWAT MKR', 'MKR.MKRWT_KODE = TRR.MST_KMR_RWT_MKRWT_KODE', 'inner');
        $this->db->join('MST_BED_RWT MBR', 'MBR.MBRWT_KODE = TRR.MST_BED_RWT_MBRWT_KODE', 'inner');
        $this->db->join('REF_KELAS RK', 'RK.RKLS_KODE = MKR.REF_KELAS_RLKS_KODE', 'inner');
        $this->db->where('TRR.TRANS_KUNJ_PASIEN_TKPAS_ID', $kunjID);
        $this->db->where('TRR.TRRWT_ISBATAL', 0);
        $this->db->order_by('TRR.TRRWT_ID', 'DESC');
        $res = $this->db->get('TRANS_RUANG_RAWAT TRR')->row();
        
        return $res;
    }

    public function getAllCaraBayar($kunjID=''){
        $this->db->select('RCB.RCB_NAMA', FALSE);
        $this->db->join('REF_CARA_BAYAR RCB', 'RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE', 'inner');
        $this->db->where('TRANS_KUNJ_PASIEN_TKPAS_ID', $kunjID);
        $this->db->order_by('TCB.TCBYR_NO_URUT', 'ASC');
        $res = $this->db->get('TRANS_CARA_BAYAR TCB')->result();

        return $res;
    }

    public function getDataStopHariRawatbyKunj($kunjID){
        $this->db->where('TRANS_KUNJ_PASIEN_TKPAS_ID', $kunjID);
        $res = $this->db->get('TRANS_STOP_HARI_RAWAT')->row();
        return $res;
    }

    public function batchRegistrasiKeluar(){
        $sql = "SELECT TRANS_KUNJ_PASIEN_TKPAS_ID, TSHRWT_NOREG AS NOREG FROM TRANS_STOP_HARI_RAWAT
                MINUS
                SELECT TRANS_KUNJ_PASIEN_TKPAS_ID, TREGKEL_NOREG AS NOREG 
                FROM TRANS_REGISTRASI_KELUAR
                WHERE SUBSTR(TREGKEL_NOREG,0,2) = '02'";

        $reg_stop = $this->db->query($sql)->result();

        if (!empty($reg_stop)) {
            foreach ($reg_stop as $rskey => $rsval) {
                $stop_data = $this->getDataStopHariRawatbyKunj($rsval->TRANS_KUNJ_PASIEN_TKPAS_ID);

                $this->db->set('TREGKEL_ID', 'SC_TRANS_REGISTRASI_KELUAR.nextval', FALSE);
                $this->db->set('TRANS_KUNJ_PASIEN_TKPAS_ID', $stop_data->TRANS_KUNJ_PASIEN_TKPAS_ID, FALSE);
                $this->db->set('TREGKEL_NOREG', $stop_data->TSHRWT_NOREG, FALSE);
                $this->db->set('TREGKEL_NOMR', $stop_data->TSHRWT_NOMR, FALSE);
                $this->db->set('TREGKEL_TGLJAM_KELUAR', $stop_data->TSHRWT_TGLJAM_STOP, FALSE);
                $this->db->set('REF_CARA_KELUAR_RCK_KODE', $stop_data->REF_CARA_KELUAR_RCK_KODE, FALSE);
                $this->db->set('REF_KEADAAN_KELUAR_RKK_KODE', $stop_data->REF_KEADAAN_KELUAR_RKK_KODE, FALSE);
                $this->db->set('TREGKEL_IS_MENINGGAL', $stop_data->TSHRWT_IS_MENINGGAL, FALSE);
                $this->db->set('TREGKEL_TGLJAM_MENINGGAL', $stop_data->TSHRWT_TGLJAM_MENINGGAL, FALSE);
                $this->db->set('REF_SEBAB_MENINGGAL_RSM_KODE', $stop_data->REF_SEBAB_MENINGGAL_RSM_KODE, FALSE);
                // $this->db->set('REF_JENIS_DIAGNOSA_RJDIAG_KODE', $stop_data->, FALSE);
                // $this->db->set('TREGKEL_DIAGNOSA', $stop_data->, FALSE);
                // $this->db->set('MST_ICD10CODE_MICD10_KODE', $stop_data->, FALSE);
                $this->db->set('MST_PEGAWAI_MPG_KODE', $stop_data->MST_PEGAWAI_MPG_KODE, FALSE);
                $this->db->set('TREGKEL_LASTUPDATE', SYSDATE, FALSE);
                $this->db->set('TREGKEL_USERUPDATE', 1, FALSE);
                // $this->db->set('MST_UNIT_INSTALASI_MINS_KODE', $stop_data->, FALSE);
                // $this->db->set('MST_PPKRS_MPPKRS_KODE', $stop_data->, FALSE);
                // $this->db->set('TREGKEL_NAMA_PPK', $stop_data->, FALSE);
                // $this->db->insert('TRANS_REGISTRASI_KELUAR');
            }
        }
    } 

    public function compareNaikkelasRawat($kunjId){
        if(!$kunjId)
            return FALSE;
        
        $query = $this->db->query("SELECT
                                        B.TRRWT_ID, 
                                        D.RKLS_NAMA,
                                        G.RKLS_NAMA,
                                        D.RKLS_TINGKAT AS KELAS_PELAYANAN,
                                        G.RKLS_TINGKAT AS KELAS_HAK,
                                        C.RKLS_TINGKAT AS DR_KUNJUNGAN
                                    FROM TRANS_KUNJ_PASIEN A
                                    LEFT JOIN TRANS_RUANG_RAWAT B ON B.TRANS_KUNJ_PASIEN_TKPAS_ID = A.TKPAS_ID
                                    LEFT JOIN REF_KELAS C ON C.RKLS_KODE = A.REF_KELAS_RKLS_KODE
                                    LEFT JOIN REF_KELAS D ON D.RKLS_KODE = B.REF_KELAS_RKLS_KODE
                                    LEFT JOIN TRANS_CARA_BAYAR E ON E.TRANS_KUNJ_PASIEN_TKPAS_ID = A.TKPAS_ID
                                    LEFT JOIN REF_CARA_BAYAR F ON F.RCB_KODE = E.REF_CR_BYR_RCB_KODE
                                    LEFT JOIN REF_KELAS G ON G.RKLS_KODE = E.REF_KELAS_RKLS_KODE
                                    WHERE A.TKPAS_ID = '$kunjId' ORDER BY B.TRRWT_ID ASC");
        if($query->num_rows()>0){
            $isNaikKelas = false;
            foreach($query->result() as $row){
                if( $row->KELAS_PELAYANAN > $row->KELAS_HAK ){
                    $isNaikKelas = true;
                }
            }
            return $isNaikKelas;
        }
    }

    public function getCheckoutData($tkpasId=''){
        $this->db->select("MU.MU_NAMALENGKAP AS PETUGAS", FALSE);
        $this->db->select("TO_CHAR(TRK.TREGKEL_TGLJAM_KELUAR,'DD-MM-YYYY HH24:MI:SS') AS TGL_KELUAR", FALSE);
        $this->db->select("(SELECT RSKPAS_NAMA FROM REF_STATUS_KUNJ_PASIEN WHERE RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR) AS STATUS_BAYAR", FALSE);
        $this->db->join('MST_USER MU', 'MU.MU_USERID = TRK.TREGKEL_USERUPDATE', 'left');
        $this->db->join('TRANS_STATUS_KUNJ_PASIEN TSKP', 'TSKP.TSKPAS_NOREG = TRK.TREGKEL_NOREG', 'left');
        $this->db->where('TRK.TRANS_KUNJ_PASIEN_TKPAS_ID', $tkpasId);
        $res = $this->db->get('TRANS_REGISTRASI_KELUAR TRK')->row();
        return $res;
    }

    /*  setStatusBedReservasi
     *  diperlukan jika pasien didaftarkan IRNA melalui Reservasi yang sudah verif, tetapi oleh petugas IRNA, kamar/bed diubah menjadi tidak sesuai data reservasi awal
     *  alur pelayanan di UGD, mempertimbangkan kecepatan registrasi, ada kasus pasien direservasikan ke bed yang tersedia (yang memiliki kelas sama)
     *  tetapi di IRNA kamar belum siap
     */
    public function setStatusBedReservasi($data=array('')){
        if (!empty($data['noReservasi'])) {
            $this->db->select('MST_BED_RWT_MBRWT_KODE');
            $this->db->where('TRSV_IS_VERIF', '2'); //status reservasi
            $this->db->where('TRSV_ID', $data['noReservasi']);
            $bed = $this->db->get('TRANS_RESERVASI')->row();

            if (!empty($bed->MST_BED_RWT_MBRWT_KODE)) {
                $this->db->select('TMB_STATUS_PAKAI');
                $this->db->where('MST_BED_RWT_MBRWT_KODE', $bed->MST_BED_RWT_MBRWT_KODE);
                $status_bed = $this->db->get('TRANS_UPDATE_BED')->row();

                if (!empty($status_bed->TMB_STATUS_PAKAI) && $status_bed->TMB_STATUS_PAKAI == 4) { //jika masih reservasi, update jadi kosong
                    print_r('#asdf');
                    $this->db->set('TMB_STATUS_PAKAI', '0');
                    $this->db->where('MST_BED_RWT_MBRWT_KODE', $bed->MST_BED_RWT_MBRWT_KODE);
                    $this->db->update('TRANS_UPDATE_BED');
                }
            }
        }
    }

    public function getDataCetakNaikKelas($tkpasId='',$trans_ruang_rawat_id=''){
        if (!empty($trans_ruang_rawat_id)) {
            $where = " AND TKP.TKPAS_ID = ".$tkpasId;
            $where .= " AND TRR.TRRWT_ID = ".$trans_ruang_rawat_id;
        } else {
            $where = " AND TRR.TRRWT_NOURUT = 1";
            $where .= " AND TKP.TKPAS_ID = ".$tkpasId;
        }

        $sql = "SELECT 
                MP.MPAS_NORM AS NORM,
                MP.MPAS_NAMA AS NAMA,
                (SELECT RKLS_NAMA FROM REF_KELAS WHERE RKLS_KODE = TCB.REF_KELAS_RKLS_KODE) AS KELAS, 
                (SELECT RKLS_NAMA FROM REF_KELAS WHERE RKLS_KODE = TRR.REF_KELAS_RKLS_KODE) AS KELAS_TITIP,
                (SELECT MSR_NAMA FROM MST_RUANG WHERE MSR_KODE = TRR.MST_RUANG_MSR_KODE) AS RUANG,
                (SELECT MKRWT_NAMA FROM MST_KAMAR_RAWAT WHERE MKRWT_KODE = TRR.MST_KMR_RWT_MKRWT_KODE) AS KAMAR,
                (SELECT RCB_NAMA FROM REF_CARA_BAYAR WHERE RCB_KODE = TCB.REF_CR_BYR_RCB_KODE) AS JAMINAN
            FROM TRANS_KUNJ_PASIEN TKP
            JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
            JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            JOIN TRANS_CARA_BAYAR TCB ON TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID AND TCB.TCBYR_NO_URUT = 1
            WHERE TRR.TRRWT_ISTITIP = 1".$where;

        $res = $this->db->query($sql)->row();
        return $res;
    }

    public function updateSEPNoregAsalTransfer($param=array()){
        if (!empty($param['noreg'])) {
            
            $this->db->select('TTTGH_NOREG_ASAL');
            $this->db->where('TTTGH_NOREG_TUJUAN', $param['noreg']);
            $this->db->where('TTTGH_ISBATAL', '0');
            $transfer_row = $this->db->get('TRANS_TRANSFER_TAGIHAN')->row();
            
            if (!empty($transfer_row)) {
                $pelayanan = substr($transfer_row->TTTGH_NOREG_ASAL, 0,2);
                if ($pelayanan == '03') {
                    $this->db->select('TCBYR_ID');
                    $this->db->select('TCBYR_NOSJP');
                    $this->db->select("TO_CHAR(TCBYR_TGL_JAMINAN,'DDMMYYYY HH24:MI:SS')", FALSE );
                    $this->db->where('TCBYR_NOREG', $transfer_row->TTTGH_NOREG_ASAL);
                    $this->db->where('TCBYR_JNS_BAYAR', '04.06');
                    $old_row = $this->db->get('TRANS_CARA_BAYAR')->row();

                    if (!empty($old_row)) {                

                        $this->db->set('TCBYR_NOSJP', $param['SEP']);
                        $this->db->set('TCBYR_TGL_JAMINAN', "TO_DATE('".$param['tglSEP']."','DDMMYYYY')", FALSE);
                        $this->db->set('TCBYR_NO_JAMINAN_LAMA', $old_row->TCBYR_NOSJP);
                        if (!empty($old_row->TCBYR_TGL_JAMINAN)) {
                            $this->db->set('TCBYR_TGL_JAMINAN_LAMA', "TO_DATE($old_row->TCBYR_TGL_JAMINAN,'DDMMYYYY HH24:MI:SS')", FALSE);
                        }
                        $this->db->where('TCBYR_ID', $old_row->TCBYR_ID);
                        $this->db->update('TRANS_CARA_BAYAR');
                    }
                }
            }
            
        }
    }
	
	public function dbGetDataAlasanBatalWoLabuDarah($arrParams = array()) {
		$where = array();
		if(!empty($arrParams['kodeJenisTransaksi'])) {
			$kodeJenisTransaksi = $arrParams['kodeJenisTransaksi'];
			$where[] = "RA.RALS_RJTRANS_KODE = '$kodeJenisTransaksi'";
		}
		
		$clause = '';
		if(!empty($where)) {
			$clause = 'AND ' . implode(' AND ', $where);
		}
		
		$query = $this->db->query("
				SELECT RA.RALS_KODE \"id\"
						, RA.RALS_NAMA \"text\"
				FROM REF_ALASAN RA
				WHERE RA.RALS_ISAKTIF = '1'
				$clause
				ORDER BY LOWER(RA.RALS_NAMA)
			");
		
		return $query;
	}

    public function getSPRI($param=array()) {
        $ret = '';
        if (!empty($param['no_kartu_bpjs'])) {
            $sql = "SELECT TLWS.TLWSS_RESPONSE FROM TRANS_LOG_WS_SISTEM TLWS
                    JOIN MST_USER MU ON MU.MU_USERID = TLWS.TLWSS_USERUPDATE
                    WHERE TLWS.TLWSS_TANGGAL > SYSDATE -30
                    AND TLWS.TLWSS_PARAMETER_KIRIM LIKE '%".$param['no_kartu_bpjs']."%'
                    AND TLWS.TLWSS_FUNGSI_CLIENT LIKE '%spri%'
                    AND TLWS.TLWSS_RESPONSE LIKE '%{\"noSPRI\":%'
                    AND TRIM(TLWSS_TANGGAL) = TRIM(SYSDATE)
                    ORDER BY TLWSS_ID DESC";
            $res = $this->db->query($sql)->row();
            if (!empty($res->TLWSS_RESPONSE)) {
                $res = json_decode($res->TLWSS_RESPONSE);
                if (!empty($res->response->noSPRI)) {
                    $ret = $res->response->noSPRI;
                }
            }
        }
        return $ret;
    }

    public function cekSignedGeneralConsentData($param='')
    {
        $ret = array('jumlah'=>0);
        if (!empty($param['tgc_id'])) {
            $sql = "SELECT COUNT(*) AS TOTAL FROM TRANS_GENERAL_CONCENT WHERE TGC_ID = ".$param['tgc_id']." AND (TGC_IS_TTD_PASIEN = 1 OR TGC_IS_TTD_SAUDARA_PASIEN = 1)";
            $res = $this->db->query($sql)->row();
            $ret['jumlah'] = $res->TOTAL;
        }
        return $ret;
    }

    public function saveGeneralConsentData($param='')
    {
        if (!empty($param['tkpas_id']) && $param['tkpas_id'] !== 'undefined') {
            $this->db->set('TRANS_KUNJ_PASIEN_TKPAS_ID',$param['tkpas_id']);
            $this->db->set('TGC_NOREG',"(SELECT TKPAS_NOREG FROM TRANS_KUNJ_PASIEN WHERE TKPAS_ID = '".$param['tkpas_id']."')",FALSE);
            $this->db->set('TGC_NOMR',"(SELECT TKPAS_NOMR FROM TRANS_KUNJ_PASIEN WHERE TKPAS_ID = '".$param['tkpas_id']."')",FALSE);
        } else if (!empty($param['norm'])) {
            $this->db->set('TGC_NOMR',$param['norm']);
        }
        if (!empty($param['kode_reservasi'])) {
            $this->db->set('TRANS_RESERVASI_TRSV_ID',$param['kode_reservasi']);
        }
        if ($param['hubungan_keluarga'] == '8') {
            $this->db->set('TGC_IS_PASIEN','1');
        } else {
            $this->db->set('TGC_IS_PASIEN','0');
        }
        $this->db->set('TGC_NAMA_PIC_PASIEN',$param['nama_pic']);
        $this->db->set('TGC_ALAMAT_PIC_PASIEN',$param['alamat_pic']);
        $this->db->set('TGC_GENDER',$param['jenis_kelamin_pic']);
        $this->db->set('TGC_NOTELP',$param['no_hp_pic']);
        $this->db->set('REF_AGAMA_RAG_KODE',$param['agama_pic']);
        $pekerjaan = !empty($param['pekerjaan_pic']) ? $param['pekerjaan_pic'] : 18;
        $this->db->set('REF_PEKERJAAN_RPK_KODE',$pekerjaan);
        $this->db->set('REF_HUBUNGAN_KELUARGA_RHK_KODE',$param['hubungan_keluarga']);
        $this->db->set('TGC_IS_ALLOW_DATA_UTK_PENELITI',$param['survey_1']);
        $this->db->set('TGC_IS_ALLOW_SPCM_UTK_PENELITI',$param['survey_2']);
        $this->db->set('TGC_IS_INGIN_PRIVASI_KHUSUS',$param['survey_3']);
        $this->db->set('TGC_KET_PRIVASI_KHUSUS',$param['keterangan_privasi']);
        $this->db->set('TGC_PIC_INFO_1',$param['nama_berwenang_1']);
        $this->db->set('REF_HUB_KLG_RHK_KODE_INFO_1',$param['hubungan_keluarga_berwenang_1']);
        $this->db->set('TGC_NOTELP_INFO_1',$param['no_hp_berwenang_1']);
        $this->db->set('TGC_PIC_INFO_2',$param['nama_berwenang_2']);
        $this->db->set('REF_HUB_KLG_RHK_KODE_INFO_2',$param['hubungan_keluarga_berwenang_2']);
        $this->db->set('TGC_NOTELP_INFO_2',$param['no_hp_berwenang_2']);
        $this->db->set('TGC_NOTELP_INFO_2',$param['no_hp_berwenang_2']);
        $this->db->set('TGC_LASTUPDATE','SYSDATE',FALSE);
        $this->db->set('TGC_USERUPDATE',$this->session->userdata('userid'));
        if ($param['hubungan_keluarga'] != '8') {
            $this->db->set('MST_KELUARGA_PASIEN_MKPAS_KODE',$param['mkpas_kode']);        
        }
        // $this->db->set('TGC_IS_TTD_PASIEN',);
        // $this->db->set('TGC_TGL_TTD_PASIEN',);
        // $this->db->set('TGC_IS_TTD_SAUDARA_PASIEN',);
        // $this->db->set('TGC_TGL_TTD_SAUDARA_PASIEN',);
        // $this->db->set('REF_PROPINSI_RPR_KODE',"(SELECT REF_PROPINSI_RPR_KODE FROM REF_KOTAKAB WHERE RKO_KODE = (SELECT REF_KOTAKAB_RKO_KODE FROM REF_KECAMATAN WHERE RKC_KODE = (SELECT REF_KECAMATAN_RKC_KODE FROM REF_KELURAHAN WHERE RKL_KODE = '".$param['kelurahan']."')))",FALSE);
        // $this->db->set('REF_KOTAKAB_RKO_KODE',"(SELECT REF_KOTAKAB_RKO_KODE FROM REF_KECAMATAN WHERE RKC_KODE = (SELECT REF_KECAMATAN_RKC_KODE FROM REF_KELURAHAN WHERE RKL_KODE = '".$param['kelurahan']."'))",FALSE);
        // $this->db->set('REF_KECAMATAN_RKC_KODE',"(SELECT REF_KECAMATAN_RKC_KODE FROM REF_KELURAHAN WHERE RKL_KODE = '".$param['kelurahan']."')",FALSE);
        // $this->db->set('REF_KELURAHAN_RKL_KODE',$param['kelurahan']);
        // $this->db->set('TGC_TGL_LAHIR',"TO_DATE('".$param['tgl_lahir']."','DD/MM/YYYY')",FALSE);
        // $this->db->set('TGC_NO_KTP',$param['nik']);

        if (!empty($param['tgc_id'])) {
            $this->db->where('TGC_ID',$param['tgc_id']);
            $this->db->update('TRANS_GENERAL_CONCENT');
            $ret['tgc_id'] = $param['tgc_id'];
        } else {
            $tgc_id = $this->ora_get_sequence('SC_TRANS_GENERAL_CONCENT');
            $this->db->set('TGC_ID',$tgc_id);
            $this->db->set('TGC_INSERTDATE','SYSDATE',FALSE);
            $this->db->set('TGC_USERINSERT',$this->session->userdata('userid'));
            $this->db->set('TGC_TGL',"SYSDATE",FALSE);
            $this->db->insert('TRANS_GENERAL_CONCENT');
            $ret['tgc_id'] = $tgc_id;
        }
        return $ret;
    }    

    public function getGeneralConsentData($param='')
    {
        $res = array();
        if (!empty($param['norm']) || !empty($param['tgc_id']) || !empty($param['tkpas_id']) || !empty($param['kode_reservasi'])) {
            $norm = !empty($param['norm']) ? str_replace(".", "", $param['norm']) : '';
            $this->db->select('TGC.TGC_ID');
            $this->db->select('TGC.TGC_NOMR AS NORM');
            $this->db->select('TGC.TGC_NAMA_PIC_PASIEN AS NAMA_PIC');
            $this->db->select('TGC.TGC_ALAMAT_PIC_PASIEN AS ALAMAT_PIC');
            $this->db->select('TGC.TGC_GENDER AS GENDER');
            $this->db->select('TGC.REF_AGAMA_RAG_KODE AS KODE_AGAMA');
            $this->db->select('TGC.REF_PEKERJAAN_RPK_KODE AS KODE_PEKERJAAN');
            $this->db->select('RA.RAG_NAMA AS AGAMA');
            $this->db->select('RHK.RHK_NAMA AS HUB_KELUARGA');
            $this->db->select('RP.RPK_NAMA AS PEKERJAAN_PIC');
            $this->db->select('TGC.TGC_NOTELP AS NO_TELP');
            $this->db->select('TGC.REF_HUBUNGAN_KELUARGA_RHK_KODE AS KODE_HUB_KELUARGA');
            $this->db->select('TGC.TGC_IS_ALLOW_DATA_UTK_PENELITI AS IS_ALLOW_DATA');
            $this->db->select('TGC.TGC_IS_ALLOW_SPCM_UTK_PENELITI AS IS_ALLOW_SPECIMEN');
            $this->db->select('TGC.TGC_IS_INGIN_PRIVASI_KHUSUS AS IS_PRIVASI');
            $this->db->select('TGC.TGC_KET_PRIVASI_KHUSUS AS KET_PRIVASI');
            $this->db->select('TGC.MST_KELUARGA_PASIEN_MKPAS_KODE AS KODE_KELUARGA');
            $this->db->select('TGC.TGC_PIC_INFO_1 AS NAMA_1');
            $this->db->select('RHK1.RHK_NAMA AS HUB_KELUARGA_1');
            $this->db->select('TGC.REF_HUB_KLG_RHK_KODE_INFO_1 AS KODE_HUB_1');
            $this->db->select('TGC.TGC_NOTELP_INFO_1 AS NO_TELP_1');
            $this->db->select('TGC.TGC_PIC_INFO_2 AS NAMA_2');
            $this->db->select('RHK2.RHK_NAMA AS HUB_KELUARGA_2');
            $this->db->select('TGC.REF_HUB_KLG_RHK_KODE_INFO_2 AS KODE_HUB_2');
            $this->db->select('TGC.TGC_NOTELP_INFO_2 AS NO_TELP_2');
            $this->db->select('(CASE WHEN TGC.TGC_IS_TTD_PASIEN = 1 OR TGC.TGC_IS_TTD_SAUDARA_PASIEN = 1 THEN 1 ELSE 0 END) AS IS_TTD', FALSE);
            $this->db->select('(CASE WHEN TCB.TCBYR_ID IS NOT NULL THEN 1 ELSE 0 END) AS IS_JKN', FALSE);
            $this->db->select("(SELECT LISTAGG(RCB.RCB_NAMA, ', ') WITHIN GROUP (ORDER BY TCB2.TCBYR_NO_URUT) LIST_CARA_BAYAR
                                FROM TRANS_CARA_BAYAR TCB2
                                JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB2.REF_CR_BYR_RCB_KODE
                                WHERE TCB2.TCBYR_NOREG = TGC.TGC_NOREG) AS LIST_CARA_BAYAR", FALSE);
            $this->db->select('MP.MPAS_NAMA AS NAMA_PASIEN');
            $this->db->select('MP.MPAS_GENDER AS GENDER_PASIEN');
            $this->db->select('RAP.RAG_NAMA AS AGAMA_PASIEN');
            $this->db->select('MP.MPAS_ALAMAT ALAMAT_PASIEN');
            $this->db->select("TO_CHAR(MP.MPAS_TGL_LHR,'DD-MM-YYYY') AS TGL_LAHIR_PASIEN", FALSE);
            $this->db->select("(SELECT MRS_KOTA FROM MST_RS WHERE MRS_ISAKTIF = 1 AND ROWNUM = 1) AS KOTA_RS", FALSE);
            $this->db->select("(CASE WHEN TGC.TGC_TGL_TTD_PASIEN IS NOT NULL THEN
                                    TO_CHAR(TGC.TGC_TGL_TTD_PASIEN,'DD/MM/YYYY HH24:MI')
                                WHEN TGC.TGC_TGL_TTD_SAUDARA_PASIEN IS NOT NULL THEN
                                    TO_CHAR(TGC.TGC_TGL_TTD_SAUDARA_PASIEN,'DD/MM/YYYY HH24:MI')
                                ELSE
                                    (SELECT TO_CHAR(TKPAS_TGL_REG,'DD/MM/YYYY HH24:MI') FROM TRANS_KUNJ_PASIEN WHERE TKPAS_NOREG = TGC.TGC_NOREG)
                                END) AS TGL_TTD", FALSE);
            $this->db->select("TRIM((CASE WHEN TGC.TGC_IS_TTD_PASIEN = '1' THEN MP.MPAS_NAMA WHEN TGC.TGC_IS_TTD_SAUDARA_PASIEN = '1' THEN MKP.MKPAS_NAMA ELSE '' END)) AS PENANDATANGAN", FALSE);

            if (!empty($norm)) {
                $this->db->where('TGC_NOMR',$norm);
            }
            if (!empty($param['tgc_id'])) {
                $this->db->where('TGC_ID',$param['tgc_id']);
            }
            if (!empty($param['kode_reservasi'])) {
                $this->db->where('TRANS_RESERVASI_TRSV_ID',$param['kode_reservasi']);
            }
            if (!empty($param['tkpas_id'])) {
                $this->db->or_where('TRANS_RESERVASI_TRSV_ID',"(SELECT TRSV_ID FROM TRANS_RESERVASI WHERE TRANS_KUNJ_PAS_TKPAS_ID_REG = ".$param['tkpas_id']." AND ROWNUM = 1)",FALSE);
            }
            $this->db->join('MST_PASIEN MP', 'MP.MPAS_NORM = TGC.TGC_NOMR', 'LEFT');
            $this->db->join('TRANS_CARA_BAYAR TCB', "TCB.TCBYR_NOREG = TGC.TGC_NOREG AND TCB.TCBYR_JNS_BAYAR = '04.06'", 'LEFT');
            $this->db->join('REF_AGAMA RA', 'RA.RAG_KODE = TGC.REF_AGAMA_RAG_KODE', 'LEFT');
            $this->db->join('REF_AGAMA RAP', 'RAP.RAG_KODE = MP.REF_AGAMA_RAG_KODE', 'LEFT');
            $this->db->join('REF_HUBUNGAN_KELUARGA RHK', 'RHK.RHK_KODE = TGC.REF_HUBUNGAN_KELUARGA_RHK_KODE', 'LEFT');
            $this->db->join('REF_HUBUNGAN_KELUARGA RHK1', 'RHK1.RHK_KODE = TGC.REF_HUB_KLG_RHK_KODE_INFO_1', 'LEFT');
            $this->db->join('REF_HUBUNGAN_KELUARGA RHK2', 'RHK2.RHK_KODE = TGC.REF_HUB_KLG_RHK_KODE_INFO_2', 'LEFT');
            $this->db->join('REF_PEKERJAAN RP', 'RP.RPK_KODE = TGC.REF_PEKERJAAN_RPK_KODE', 'LEFT');
            $this->db->join('MST_KELUARGA_PASIEN MKP', 'MKP.MKPAS_KODE = TGC.MST_KELUARGA_PASIEN_MKPAS_KODE', 'LEFT');
            $this->db->order_by('TGC_ID', 'DESC');
            $res['general_consent'] = $this->db->get('TRANS_GENERAL_CONCENT TGC')->row();

            if (!empty($res['general_consent']->NORM)) {
                $norm = !empty($norm) ? $norm : $res['general_consent']->TGC_NOMR;
            }

            if (!empty($norm)) {
                $this->db->where('MPAS_NORM',$norm);
                $this->db->select('MPAS_NORM AS KODE');
                $this->db->select('MPAS_NAMA AS NAMA');
                $this->db->select("'Pasien' AS HUBUNGAN",FALSE);
                $this->db->select('8 AS KODE_HUB_KELUARGA');
                $this->db->select('MPAS_ALAMAT AS ALAMAT');
                $this->db->select('REF_AGAMA_RAG_KODE AS KODE_AGAMA');
                $this->db->select('MPAS_NOTELP AS NO_TELP');
                $this->db->select('MPAS_GENDER AS GENDER');
                $this->db->select('REF_PEKERJAAN_RPK_KODE AS PEKERJAAN');
                $pasien[] = $this->db->get('MST_PASIEN')->row();

                $this->db->select('MKP.MKPAS_KODE AS KODE');
                $this->db->select('MKP.MKPAS_NAMA AS NAMA');
                $this->db->select('RHK.RHK_NAMA AS HUBUNGAN');
                $this->db->select('MKP.REF_HUBUNGAN_KELUARGA_RHK_KODE AS KODE_HUB_KELUARGA');
                $this->db->select('MKP.MKPAS_ALAMAT AS ALAMAT');
                $this->db->select('MKP.REF_AGAMA_RAG_KODE AS KODE_AGAMA');
                $this->db->select('MKP.MKPAS_TELP AS NO_TELP');
                $this->db->select("MKP.MKPAS_GENDER AS GENDER", FALSE);
                $this->db->select("MKP.REF_PEKERJAAN_RPK_KODE AS PEKERJAAN", FALSE);
                $this->db->select("MKPAS_RT AS RT");
                $this->db->select("MKPAS_RW AS RW");
                $this->db->select("REF_PROPINSI_RPR_KODE AS KODE_PROPINSI");
                $this->db->select("REF_KOTAKAB_RKO_KODE AS KODE_KABUPATEN");
                $this->db->select("REF_KECAMATAN_RKC_KODE AS KODE_KECAMATAN");
                $this->db->select("REF_KELURAHAN_RKL_KODE AS KODE_KELURAHAN");
                $this->db->where('MKP.MKPAS_NOMR',$norm);
                $this->db->join('REF_HUBUNGAN_KELUARGA RHK', 'RHK.RHK_KODE = MKP.REF_HUBUNGAN_KELUARGA_RHK_KODE', 'inner');
                $keluarga = $this->db->get('MST_KELUARGA_PASIEN MKP')->result();

                $this->db->select('TPIR_ID AS KODE');
                $this->db->select('TPIR_NAMA AS NAMA');
                $this->db->select('RHK.RHK_NAMA AS HUBUNGAN');
                $this->db->select('TPI.REF_HUBUNGAN_KELUARGA_RHK_KODE AS KODE_HUB_KELUARGA');
                $this->db->select('TPIR_ALAMAT AS ALAMAT');
                $this->db->select('NULL AS KODE_AGAMA', FALSE);
                $this->db->select('NULL AS NO_TELP', FALSE);
                $this->db->select('NULL AS GENDER', FALSE);
                $this->db->where('TPIR_NOMR',$norm);
                $this->db->join('REF_HUBUNGAN_KELUARGA RHK', 'RHK.RHK_KODE = TPI.REF_HUBUNGAN_KELUARGA_RHK_KODE', 'inner');
                $pic = $this->db->get('TRANS_PIC_IRNA TPI')->result();

                $res['keluarga'] = array_merge($keluarga,$pasien);
            }
        }
        return $res;
    }
}

/*
 * reg_rawat_inap_model.php
 */
