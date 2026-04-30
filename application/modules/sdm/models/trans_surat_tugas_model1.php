<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Trans_surat_tugas_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('application_helper');

        $this->db = $this->load->database('sdm', true);
    }

    /*
     * trans surat tugas
     */
    public function dbGetDataSuratTugasByParams($arrParams)
    {
        $tanggalAwal = $arrParams['tanggalAwalFilterCetakSurat'];
        $tanggalAkhir = $arrParams['tanggalAkhirFilterCetakSurat'];

        $addWhere = '';
        if (!empty($arrParams['chkNoSuratFilterCetakSurat'])) {
            $noSuratFilterCetakSurat = $arrParams['noSuratFilterCetakSurat'];

            $addWhere = " AND LOWER(TST_NO_SURAT_TUGAS) LIKE LOWER('%$noSuratFilterCetakSurat%')";
        }
        if (!empty($arrParams['chkJenisSuratFilterCetakSurat'])) {
            $jenisSuratFilterCetakSurat = $arrParams['jenisSuratFilterCetakSurat'];

            $addWhere = " AND REF_JNS_SRT_TUGAS_RJST_KODE = '$jenisSuratFilterCetakSurat'";
        }
        if (!empty($arrParams['chkPerihalFilterCetakSurat'])) {
            $perihalFilterCetakSurat = $arrParams['perihalFilterCetakSurat'];

            $addWhere = " AND LOWER(TST_PERIHAL) LIKE LOWER('%$perihalFilterCetakSurat%')";
        }
        if (!empty($arrParams['chkNamaPegawaiFilterCetakSurat'])) {
            $namaPegawaiFilterCetakSurat = $arrParams['namaPegawaiFilterCetakSurat'];

            $addWhere = " AND LOWER(TST_PERIHAL) LIKE LOWER('%$namaPegawaiFilterCetakSurat%')";
        }

        $query = $this->db->query('
                            SELECT  TST.TST_ID "DT_RowId"
                                    , TST.TST_NO_SURAT_TUGAS "no_surat_tugas"
                                    , REF_JNS_SRT_TUGAS_RJST_KODE
                                    , RJST.RJST_NAMA "jenis_surat_tugas"
                                    , TST_PERIHAL "perihal_surat_tugas"
                                    , TST_TGL_SURAT_TUGAS "tanggal_surat_tugas"
                                    , TST.TST_IS_TETAP_PRESENSI "rekamKehadiran"
                            FROM TRANS_SURAT_TUGAS TST
                            LEFT JOIN DET_TRANS_SURAT_TUGAS_PEG DTST ON TST.TST_ID = DTST.TRANS_SURAT_TUGAS_TST_ID
                            LEFT JOIN REF_JENIS_SURAT_TUGAS RJST ON TST.REF_JNS_SRT_TUGAS_RJST_KODE = RJST.RJST_KODE
                            LEFT JOIN MST_PEGAWAI MPG ON DTST.MST_PEG_MPG_KODE = MPG.MPG_KODE
                            WHERE   TRUNC(TST_TGL_SURAT_TUGAS) BETWEEN TO_DATE(\'' . $tanggalAwal . '\', \'DD-MM-YYYY\') AND TO_DATE(\'' . $tanggalAkhir . '\', \'DD-MM-YYYY\')
                                   ' . $addWhere . '
                            GROUP BY 
                                    TST_ID
                                    , TST_NO_SURAT_TUGAS
                                    , REF_JNS_SRT_TUGAS_RJST_KODE
                                    , RJST_NAMA
                                    , TST_PERIHAL
                                    , TST_TGL_SURAT_TUGAS
                                    , TST.TST_IS_TETAP_PRESENSI
                            ORDER BY TST_TGL_SURAT_TUGAS DESC
                    ');

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function dbGetDataJenisSuratTugas()
    {
        $this->db->select("RJST_KODE ID, RJST_NAMA TEXT, RJST_IS_PELATIHAN IS_PELATIHAN");
        $this->db->from("REF_JENIS_SURAT_TUGAS");
        $this->db->where("RJST_ISAKTIF", "1");
        $this->db->order_by("RJST_NAMA");
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function dbSaveSuratTugas($postData)
    {

        $this->db->trans_begin();
        $userId = $this->session->userdata('userid');
        $jenisSuratTugas = $postData['jenisSuratTugas'];
        $perihal = '-';

        $this->db->set('TST_LASTUPDATE', "SYSDATE", FALSE);
        $this->db->set('TST_USERUPDATE', $userId);
        $this->db->set('REF_JNS_SRT_TUGAS_RJST_KODE', $jenisSuratTugas);

        $isPelatihan = $this->isPelatihanRefJenisSuratTugas($jenisSuratTugas);
        // bukan pelatihan
        if (!$isPelatihan) {
            $this->db->set('TST_NO_SURAT_UND', $postData['noSuratUndangan']);
            $this->db->set('TST_TGL_SURAT_UND', "TO_DATE('" . $postData['tanggalSuratUndangan'] . "', 'DD-MM-YYYY')", FALSE);
            $this->db->set('TST_ASAL_SURAT_UND', $postData['asalSuratUndangan']);
            $this->db->set('TST_TGL_AWAL_UND', "TO_DATE('" . $postData['tanggalAwalPelaksanaanUndangan'] . "', 'DD-MM-YYYY')", FALSE);
            $this->db->set('TST_TGL_AKHIR_UND', "TO_DATE('" . $postData['tanggalAkhirPelaksanaanUndangan'] . "', 'DD-MM-YYYY')", FALSE);
            $perihal = $postData['perihalSurat'];
        }

        if ($postData['hiddenRekamKehadiran'] == 'on') {
            $this->db->set('TST_IS_TETAP_PRESENSI', '1');
        } else {
            $this->db->set('TST_IS_TETAP_PRESENSI', '0');
        }

        $this->db->set('TST_PERIHAL', $perihal);
        $this->db->set('TST_ALOKASI_BIAYA', $postData['alokasiBiaya']);
        $this->db->set('TST_JENIS_SURAT_TUGAS', $postData['jenisSuratTugasx']);
        $this->db->set('TST_NO_SURAT_TUGAS', $postData['noSuratTugas']);
        $this->db->set('TST_TGL_SURAT_TUGAS', "TO_DATE('" . $postData['tanggalSuratTugas'] . "', 'DD-MM-YYYY')", FALSE);
        $this->db->set('MST_UNIT_MSU_KODE_TTD', $postData['satkerSuratTugas']);
        $this->db->set('TR_USUL_LTH_UNIT_TUPU_ID', $postData['hiddenTrIdPelatihanSuratTugas']);

        // trans insert
        if (empty($postData['hiddenTrIdSuratTugas'])) {

            $this->db->set('TST_NAMA_FILE', 'NULL', FALSE);
            $this->db->set('TST_PATH_FILE', 'NULL', FALSE);
            $this->db->set('TST_IS_BATAL', '0');
            $this->db->set('TST_KETERANGAN_BATAL', 'NULL', FALSE);
            $this->db->set('TST_BATALDATE', 'NULL', FALSE);
            $this->db->set('TST_USERBATAL', 'NULL', FALSE);

            $id = $this->ora_get_sequence('SC_TRANS_SURAT_TUGAS');

            $this->db->set('TST_ID', $id);
            $this->db->set('TST_INSERTDATE', "SYSDATE", FALSE);
            $this->db->set('TST_USERINSERT', $userId);

            // execute insert into trans_surat_tugas
            $this->db->insert('TRANS_SURAT_TUGAS');

            // insert pegawai ke DET_TRANS_SURAT_TUGAS_PEG
            if (!empty($postData['hiddenTrIdPelatihanSuratTugas'])) {
                $trIdPelatihanSuratTugas = $postData['hiddenTrIdPelatihanSuratTugas'];

                $sqlGetDataPesertaPelatihan = "
                                    INSERT INTO DET_TRANS_SURAT_TUGAS_PEG (
                                                DTTP_ID
                                                , TRANS_SURAT_TUGAS_TST_ID
                                                , MST_PEG_MPG_KODE
                                                , DTTP_LASTUPDATE
                                                , DTTP_USERUPDATE
                                        )
                                        SELECT  GEN_DET_TRANS_SURAT_TUGAS_ID /** FUNCTION **/
                                                , '$id'
                                                , TPPU.MST_PEGAWAI_MPG_KODE
                                                , SYSDATE
                                                , '$userId'
                                        FROM TRANS_USULAN_PELATIHAN_UNIT TUPU
                                        JOIN TRANS_PESERTA_PELATIHAN_UNIT TPPU ON TPPU.TR_USUL_LTH_UNIT_TUPU_ID = TUPU.TUPU_ID
                                        WHERE TPPU.TR_USUL_LTH_UNIT_TUPU_ID = '$trIdPelatihanSuratTugas'
                                        ";

                // insert several employee into DET_TRANS_SURAT_TUGAS_PEG
                $this->db->query($sqlGetDataPesertaPelatihan);
            }

            // trans update
        } else {

            $trIdSuratTugas = $postData['hiddenTrIdSuratTugas'];

            $this->db->where('TST_ID', $trIdSuratTugas);

            // execute update trans_surat_tugas
            $this->db->update('TRANS_SURAT_TUGAS');

            // execute update det_trans_surat_tugas_peg
            if (!empty($postData['hiddenTrIdPelatihanSuratTugas'])) {

                $trIdPelatihanSuratTugas = $postData['hiddenTrIdPelatihanSuratTugas'];

                // delete pegawai from DET_TRANS_SURAT_TUGAS_PEG
                $sqlDeleteDataPeserta = "
                                        DELETE FROM DET_TRANS_SURAT_TUGAS_PEG DTST
                                        WHERE   DTST.TRANS_SURAT_TUGAS_TST_ID = '$trIdSuratTugas'
                                ";
                $this->db->query($sqlDeleteDataPeserta);

                // update DET_TRANS_SURAT_TUGAS_PEG
                $sqlGetDataPesertaPelatihanTambahan = "
                                    INSERT INTO DET_TRANS_SURAT_TUGAS_PEG (
                                                DTTP_ID
                                                , TRANS_SURAT_TUGAS_TST_ID
                                                , MST_PEG_MPG_KODE
                                                , DTTP_LASTUPDATE
                                                , DTTP_USERUPDATE
                                        )
                                        SELECT  GEN_DET_TRANS_SURAT_TUGAS_ID /** FUNCTION **/
                                                , '$trIdSuratTugas'
                                                , TBL_PESERTA_TAMBAHAN.MST_PEGAWAI_MPG_KODE
                                                , SYSDATE
                                                , '$userId'
                                        FROM (
                                                SELECT  TST.TST_ID
                                                        , TPPU.MST_PEGAWAI_MPG_KODE
                                                FROM TRANS_USULAN_PELATIHAN_UNIT TUPU
                                                JOIN TRANS_PESERTA_PELATIHAN_UNIT TPPU ON TPPU.TR_USUL_LTH_UNIT_TUPU_ID = TUPU.TUPU_ID
                                                LEFT JOIN TRANS_SURAT_TUGAS TST ON TST.TR_USUL_LTH_UNIT_TUPU_ID = TUPU.TUPU_ID AND TST.TST_ID = '$trIdSuratTugas'
                                                WHERE TPPU.TR_USUL_LTH_UNIT_TUPU_ID = '$trIdPelatihanSuratTugas'

                                                MINUS

                                                SELECT  DTST.TRANS_SURAT_TUGAS_TST_ID
                                                        , DTST.MST_PEG_MPG_KODE
                                                FROM TRANS_SURAT_TUGAS TST
                                                JOIN DET_TRANS_SURAT_TUGAS_PEG DTST ON DTST.TRANS_SURAT_TUGAS_TST_ID = TST.TST_ID
                                                WHERE   DTST.TRANS_SURAT_TUGAS_TST_ID = '$trIdSuratTugas'
                                                        AND TST.TR_USUL_LTH_UNIT_TUPU_ID = '$trIdPelatihanSuratTugas'
                                        ) TBL_PESERTA_TAMBAHAN
                                        ";

                $this->db->query($sqlGetDataPesertaPelatihanTambahan);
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

    function isPelatihanRefJenisSuratTugas($rjstKode)
    {

        $this->db->select("RJST_IS_PELATIHAN");
        $this->db->where("RJST_KODE", $rjstKode);
        $this->db->where("RJST_ISAKTIF", "1");
        $query = $this->db->get("REF_JENIS_SURAT_TUGAS");

        $isPelatihan = FALSE;
        if ($query->num_rows() > 0) {
            if ($query->row()->RJST_IS_PELATIHAN) {
                $isPelatihan = TRUE;
            }
        }

        return $isPelatihan;
    }

    function dbGetDataDetailSuratTugasByTransId($transId)
    {
        $sql = '
                        SELECT  
                                TST.TST_ID "tr_id_surat_tugas"
                                , TUPU.TUPU_ID "tr_id_pelatihan"
                                , REF_JNS_SRT_TUGAS_RJST_KODE "jenis_surat_tugas_kode"
                                , NVL(TST.TST_NO_SURAT_UND , \'-\') "no_surat_undangan"
                                , TO_CHAR(TST.TST_TGL_SURAT_UND, \'DD-MM-YYYY\') "tanggal_surat_undangan"
                                , NVL(INITCAP(TO_CHAR(TST_TGL_SURAT_UND, \'DD MONTH YYYY\', \'NLS_DATE_LANGUAGE=INDONESIAN\')), \'-\') "tanggal_surat_undangan_text"
                                , TST.TST_ASAL_SURAT_UND "asal_surat_undangan"
                                , TST.TST_NO_SURAT_TUGAS "no_surat_tugas"
                                                                , TST.TST_ALOKASI_BIAYA "alokasiBiaya"
                                                                                                , TST.TST_JENIS_SURAT_TUGAS "jenisSuratTugas"
                                , RJST.RJST_NAMA "jenis_surat_tugas_nama"
                                , TO_CHAR(TST_TGL_SURAT_TUGAS, \'DD-MM-YYYY\') "tanggal_surat_tugas"
                                , NVL(INITCAP(TO_CHAR(TST_TGL_SURAT_TUGAS, \'DD MONTH YYYY\', \'NLS_DATE_LANGUAGE=INDONESIAN\')), \'-\') "tanggal_surat_tugas_text"
                                , TST_PERIHAL "perihal_surat_tugas"
                                , TST.MST_UNIT_MSU_KODE_TTD "tanda_tangan_instalasi"
                                , TUPU.TUPU_NAMA_PELATIHAN "nama_pelatihan"
                                , TO_CHAR(TUPU.TUPU_TGL_MULAI, \'DD-MM-YYYY\') "tanggal_mulai"
                                , TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'DD-MM-YYYY\') "tanggal_selesai"
                                , TO_CHAR(TST.TST_TGL_AWAL_UND, \'DD-MM-YYYY\') "tanggal_awal_undangan"
                                , TO_CHAR(TST.TST_TGL_AKHIR_UND, \'DD-MM-YYYY\') "tanggal_akhir_undangan"
                                , TST.TST_IS_TETAP_PRESENSI "rekamKehadiran"
                                , INITCAP(
                                    CASE 
                                        WHEN    TRUNC(TST.TST_TGL_AKHIR_UND) - TRUNC(TST.TST_TGL_AWAL_UND) > 0 THEN 
                                                (
                                                    CASE    WHEN TO_CHAR(TST.TST_TGL_AWAL_UND, \'MMYYYY\') = TO_CHAR(TST.TST_TGL_AKHIR_UND, \'MMYYYY\') THEN
                                                                TO_CHAR(TST.TST_TGL_AWAL_UND, \'DD\') || \' - \' ||TO_CHAR(TST.TST_TGL_AKHIR_UND, \'DD\') || \' \' || TO_CHAR(TST.TST_TGL_AKHIR_UND, \'MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\')

                                                            WHEN TO_CHAR(TST.TST_TGL_AWAL_UND, \'YYYY\') = TO_CHAR(TST.TST_TGL_AKHIR_UND, \'YYYY\') THEN
                                                                TO_CHAR(TST.TST_TGL_AWAL_UND, \'DD MONTH\',\'NLS_DATE_LANGUAGE=INDONESIAN\') || \' - \' || TO_CHAR(TST.TST_TGL_AKHIR_UND, \'DD MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\')

                                                            ELSE
                                                                TO_CHAR(TST.TST_TGL_AWAL_UND, \'DD MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\') || \' - \' || TO_CHAR(TST.TST_TGL_AKHIR_UND, \'DD MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\')
                                                    END
                                                )
                                        ELSE
                                                TO_CHAR(TST.TST_TGL_AWAL_UND, \'DD MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\')
                                    END
                                  ) "tanggal_mulai_selesai_undangan"
                                , INITCAP(
                                    CASE 
                                        WHEN    TRUNC(TUPU.TUPU_TGL_SELESAI) - TRUNC(TUPU.TUPU_TGL_MULAI) > 0 THEN 
                                                (
                                                    CASE    WHEN TO_CHAR(TUPU.TUPU_TGL_MULAI, \'MMYYYY\') = TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'MMYYYY\') THEN
                                                                TO_CHAR(TUPU.TUPU_TGL_MULAI, \'DD\') || \' - \' ||TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'DD\') || \' \' || TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\')

                                                            WHEN TO_CHAR(TUPU.TUPU_TGL_MULAI, \'YYYY\') = TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'YYYY\') THEN
                                                                TO_CHAR(TUPU.TUPU_TGL_MULAI, \'DD MONTH\',\'NLS_DATE_LANGUAGE=INDONESIAN\') || \' - \' || TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'DD MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\')

                                                            ELSE
                                                                TO_CHAR(TUPU.TUPU_TGL_MULAI, \'DD MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\') || \' - \' || TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'DD MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\')
                                                    END
                                                )
                                        ELSE
                                                TO_CHAR(TUPU.TUPU_TGL_MULAI, \'DD MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\')
                                    END
                                  ) "tanggal_mulai_selesai_latih"
                                , TUPU.TUPU_LOKASI "lokasi_pelatihan"
                        FROM TRANS_SURAT_TUGAS TST
                        LEFT JOIN REF_JENIS_SURAT_TUGAS RJST ON RJST.RJST_KODE = TST.REF_JNS_SRT_TUGAS_RJST_KODE
                        LEFT JOIN TRANS_USULAN_PELATIHAN_UNIT TUPU ON TUPU.TUPU_ID = TST.TR_USUL_LTH_UNIT_TUPU_ID AND ( TUPU_VERIF = \'1\' AND TUPU_TGL_BTL_VERIF IS NULL ) AND NVL(TUPU_IS_BATAL_USULAN, 0) = 0
                        WHERE 
                                TST.TST_ID = \'' . $transId . '\'
                ';

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function dbGetDataPegawaiSuratTugas($trIdSuratTugas)
    {
        $addWhere = '';

        $sql = '
                        SELECT
                                MP.MPG_KODE as "DT_RowId"
                                , MP.MPG_KODE as "kode_pegawai"
                                , MPG_NIP as "nip"
                                , MPG_HANDKEY as "handkey"
                                , CASE WHEN MPG_GELAR_DEPAN IS NOT NULL THEN MPG_GELAR_DEPAN ELSE \'\' END
                                        || INITCAP(MPG_NAMA) ||
                                  CASE WHEN MPG_GELAR_BELAKANG IS NOT NULL THEN \', \' || MPG_GELAR_BELAKANG ELSE \'\' END
                                        as "nama"
                                , INITCAP(MPG_TMP_LAHIR) as "tempat_lahir"
                                , INITCAP(MPG_ALAMAT) as "alamat"
                                , CASE WHEN MPG_TGL_LAHIR IS NOT NULL
                                        THEN 
                                                TO_CHAR(MPG_TGL_LAHIR, \'DD-MM-YYYY\') || \' / \'
                                                  || TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12) || \' tahun \'|| TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)) || \' bulan \' 
                                                  || TRUNC(SYSDATE-ADD_MONTHS(MPG_TGL_LAHIR,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12)*12+TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)))) || \' hari\' 
                                        ELSE
                                                NULL
                                  END as "tanggal_lahir_umur"
                                , MSU_NAMA as "satuan_kerja"
                                , RJKTK_NAMA as "jenis_tenaga_kerja"
                                , RGPG_NAMA as "golongan_pegawai"
                                , CASE WHEN RJJF.RJJABF_NAMA IS NOT NULL THEN RJJF.RJJABF_NAMA ELSE RJS.RJJABS_NAMA END AS "jabatan"
                                , TST_ID as "tr_id_surat_tugas"
                                , TUPU.TUPU_ID as "tr_id_pelatihan"
                                , RJS.RJJABS_KODE AS "kodejabatan"
                        FROM MST_PEGAWAI MP
                        JOIN (
                            SELECT * FROM (
                                    SELECT  ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) AS IDX_PEG 
                                            , SUB_TUP.MST_PEGAWAI_MPG_KODE
                                            , SUB_TUP.MST_UNIT_MSU_KODE
                                    FROM TRANS_UNIT_PEGAWAI SUB_TUP 
                                    WHERE SUB_TUP.TUP_ISAKTIF = \'1\'
                                    )
                            WHERE IDX_PEG = 1
                        ) TUP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE 
                        JOIN MST_UNIT MSU ON TUP.MST_UNIT_MSU_KODE = MSU.MSU_KODE
                        JOIN DET_TRANS_SURAT_TUGAS_PEG DTST ON MP.MPG_KODE = DTST.MST_PEG_MPG_KODE
                        JOIN TRANS_SURAT_TUGAS TST ON DTST.TRANS_SURAT_TUGAS_TST_ID = TST.TST_ID
                        LEFT JOIN TRANS_USULAN_PELATIHAN_UNIT TUPU ON TUPU.TUPU_ID = TST.TR_USUL_LTH_UNIT_TUPU_ID
                        LEFT JOIN (
                                SELECT * FROM (
                                                SELECT  ROW_NUMBER() OVER (PARTITION BY SUB_TKJ.MST_PEG_MPG_KODE ORDER BY SUB_TKJ.TKTK_TGL_SK DESC) AS IDX_PEG
                                                ,SUB_TKJ.MST_PEG_MPG_KODE
                                                , REF_JNS_TNGKRJ_RJKTK_KODE
                                                        , RJKJ.RJKTK_NAMA
                                        FROM TRANS_KETENAGAKERJAAN SUB_TKJ
                                        JOIN REF_JENIS_KETENAGAKERJAAN RJKJ ON SUB_TKJ.REF_JNS_TNGKRJ_RJKTK_KODE = RJKJ.RJKTK_KODE
                                        WHERE   TKTK_ISAKTIF = \'1\'
                                            )
                                        WHERE IDX_PEG = 1            
                        ) TKJ ON MP.MPG_KODE = TKJ.MST_PEG_MPG_KODE
                        LEFT JOIN (
                                        SELECT  SUB_TGP.MST_PEGAWAI_MPG_KODE
                                                , REF_GOLONGAN_PEGAWAI_RGPG_KODE
                                                , RGP.RGPG_NAMA
                                        FROM TRANS_GOLONGAN_PEGAWAI SUB_TGP
                                        JOIN REF_GOLONGAN_PEGAWAI RGP ON SUB_TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE = RGP.RGPG_KODE
                                        WHERE   TGP_ISAKTIF = \'1\'
                        ) TGP ON MP.MPG_KODE = TGP.MST_PEGAWAI_MPG_KODE
                        LEFT JOIN TRANS_JAB_FUNGSIONAL_PEG TJFP ON MP.MPG_KODE = TJFP.MST_PEGAWAI_MPG_KODE AND TJFP.TJFPEG_ISAKTIF = 1
                        LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON TJFP.REF_JN_JB_FNG_RJJABF_KOD = RJJF.RJJABF_KODE
                        LEFT JOIN TRANS_JAB_STRUK_PEG TJS ON MP.MPG_KODE = TJS.MST_PEGAWAI_MPG_KODE AND TJS.TJSPEG_ISAKTIF = 1
                        LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJS ON TJS.REF_JNS_JB_STR_RJJABS_KODE = RJS.RJJABS_KODE
                        WHERE
                                MP.MPG_ISAKTIF = \'1\'
                                AND TST.TST_ID = \'' . $trIdSuratTugas . '\'
                                ' . $addWhere . '
                        ORDER BY NVL(RJS.RJJABS_KODE, MP.MPG_NAMA) ASC';

        $qry = $this->db->query($sql);

        return $qry;
    }

    public function dbSavePegawaiSuratTugas($trIdSuratTugasPegawai, $dataPegawai)
    {

        $this->db->trans_begin();
        $userId = $this->session->userdata('userid');

        foreach ($dataPegawai as $row) {
            $trIdDet = $this->ora_get_sequence('SC_DET_TRANS_SURAT_TUGAS_PEG');

            $this->db->set('DTTP_ID', $trIdDet);
            $this->db->set('TRANS_SURAT_TUGAS_TST_ID', $trIdSuratTugasPegawai);
            $this->db->set('MST_PEG_MPG_KODE', $row);
            $this->db->set('DTTP_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('DTTP_USERUPDATE', $userId);

            $this->db->insert('DET_TRANS_SURAT_TUGAS_PEG');
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }

    }

    public function dbDeletePegawaiSuratTugas($idSuratTugas, $idPegawai)
    {
        $this->db->where('TRANS_SURAT_TUGAS_TST_ID', $idSuratTugas);
        $this->db->where('MST_PEG_MPG_KODE', $idPegawai);
        $delete = $this->db->delete('DET_TRANS_SURAT_TUGAS_PEG');

        return $delete;
    }

    public function dbGetUnitKa($kodeUnit)
    {
        $return = array(
            'nama_unit' => '',
            'nama_ka' => '',
            'nip' => '',
            'jabatan' => ''
        );

        $query = $this->db->query('
                            SELECT  (
                                        CASE WHEN TRIM(MP.MPG_GELAR_DEPAN) IS NOT NULL THEN
                                            TRIM(MP.MPG_GELAR_DEPAN)
                                        ELSE
                                            \'\'
                                        END     
                                    ) || \' \' 
                                    || INITCAP(MP.MPG_NAMA) || 
                                    ( 
                                            CASE WHEN TRIM(MP.MPG_GELAR_BELAKANG) IS NOT NULL THEN
                                                    \', \' || TRIM(MP.MPG_GELAR_BELAKANG)
                                            ELSE
                                                    \'\'
                                            END
                                    ) "nama_ka"
                                    , MP.MPG_NIP "nip"
                                    , MU.MSU_NAMA "nama_unit"
                                    , RJS.RJJABS_NAMA "jabatan"
                            FROM MST_UNIT MU
                            LEFT JOIN MST_PEGAWAI MP ON MU.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
                            LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJS ON RJS.RJJABS_KODE = MU.REF_JNS_JB_STR_RJJABS_KODE
                            WHERE   MU.MSU_KODE = \'' . $kodeUnit . '\'
                    ');

        if ($query->num_rows() > 0) {
            $return = $query->row_array();
        }

        return $return;
    }

    public function dbGetTembusanSuratTugas($trIdSuratTugas)
    {

        $query = $this->db->query('
                        SELECT  DTTS.MST_UNIT_MSU_KODE_TTD "unit_tembusan"
                                , MSU.MSU_NAMA "unit_tembusan_text"
                        FROM DET_TRANS_TEMBUSAN_SURAT DTTS
                        JOIN MST_UNIT MSU ON DTTS.MST_UNIT_MSU_KODE_TTD = MSU.MSU_KODE
                        WHERE   LOWER(DTTS.DTTS_NAMA_TABLE) = \'trans_surat_tugas\'
                                        AND DTTS.DTTS_ID_REF = \'' . $trIdSuratTugas . '\'
                        ORDER BY DTTS.DTTS_URUTAN ASC
                    ');

        return $query;
    }

    public function dbSimpanTembusanSuratTugas($trIdSuratTugas, $arrSatker)
    {
        $cmd = "";
        $urutan = 1;
        foreach ($arrSatker as $row) {
            $trIdDetTembusan = $this->ora_get_sequence('SC_DET_TRANS_TEMBUSAN_SURAT');
            $userId = $this->session->userdata('userid');

            $cmd .= "
                                INTO DET_TRANS_TEMBUSAN_SURAT (
                                    DTTS_ID
                                    ,DTTS_NAMA_TABLE
                                    ,DTTS_ID_REF
                                    ,MST_UNIT_MSU_KODE_TTD
                                    ,DTTS_LASTUPDATE
                                    ,DTTS_USERUPDATE
                                    ,DTTS_URUTAN
                                ) 
                                VALUES (
                                    '$trIdDetTembusan'
                                    , 'TRANS_SURAT_TUGAS'
                                    , '$trIdSuratTugas'
                                    , '$row'
                                    , SYSDATE
                                    , '$userId'
                                    , '$urutan'
                                )
                            ";
            $urutan++;
        }
        $this->db->trans_begin();

        $this->db->query("
                        DELETE FROM DET_TRANS_TEMBUSAN_SURAT
                        WHERE   LOWER(DTTS_NAMA_TABLE) = 'trans_surat_tugas'
                                AND DTTS_ID_REF = '$trIdSuratTugas'
                    ");

        $query = $this->db->query("
                        INSERT ALL
                        $cmd
                        SELECT NULL FROM DUAL
                    ");

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }

    }

    public function getDataPegawaiAktifByParams($postData)
    {
        $addWhere = "";
        if (!empty($postData)) {
            $radCariDataPegawai = $postData['radCariDataPegawai'];
            $nama = !empty($postData['namaCariDataPegawai']) ? $postData['namaCariDataPegawai'] : '';
            $nip = !empty($postData['nipCariDataPegawai']) ? $postData['nipCariDataPegawai'] : '';
            $satker = !empty($postData['satkerCariDataPegawai']) ? $postData['satkerCariDataPegawai'] : '';

            $hiddenTrIdSuratTugas = !empty($postData['hiddenTrIdSuratTugas']) ? $postData['hiddenTrIdSuratTugas'] : '';
            $hiddenTrIdPelatihan = !empty($postData['hiddenTrIdPelatihan']) ? $postData['hiddenTrIdPelatihan'] : '';

            if ($radCariDataPegawai == 'nama') {
                $addWhere .= " AND LOWER(MPG_NAMA) LIKE LOWER('%$nama%')";
            } else if ($radCariDataPegawai == 'nip') {
                $addWhere .= " AND MPG_NIP = '$nip'";
            } else if ($radCariDataPegawai == 'satker') {

                $addWhere .= " AND TUP.MST_UNIT_MSU_KODE LIKE '$satker%'";
            }
        }
        $sql = '
                        SELECT
                                MP.MPG_KODE as "DT_RowId"
                                , MP.MPG_KODE as "kode_pegawai"
                                , MPG_NIP as "nip"
                                , MPG_HANDKEY as "handkey"
                                , INITCAP(MPG_NAMA) as "nama"
                                , INITCAP(MPG_TMP_LAHIR) as "tempat_lahir"
                                , INITCAP(MPG_ALAMAT) as "alamat"
                                , CASE WHEN MPG_TGL_LAHIR IS NOT NULL
                                        THEN 
                                                TO_CHAR(MPG_TGL_LAHIR, \'DD-MM-YYYY\') || \' / \'
                                                  || TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12) || \' tahun \'|| TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)) || \' bulan \' 
                                                  || TRUNC(SYSDATE-ADD_MONTHS(MPG_TGL_LAHIR,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12)*12+TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)))) || \' hari\' 
                                        ELSE
                                                NULL
                                  END as "tanggal_lahir_umur"
                                , MSU_NAMA as "satuan_kerja"
                                , RJKTK_NAMA as "jenis_tenaga_kerja"
                                , RGPG_NAMA as "golongan_pegawai"
                        FROM (
                                                (
                                                        SELECT MP.MPG_KODE
                                                        FROM MST_PEGAWAI MP
                                                )
                                                MINUS
                                                (
                                                        SELECT DTST.MST_PEG_MPG_KODE FROM DET_TRANS_SURAT_TUGAS_PEG DTST
                                                        WHERE DTST.TRANS_SURAT_TUGAS_TST_ID = \'' . $hiddenTrIdSuratTugas . '\'
                                                )
                        ) TMP_MP
                        JOIN MST_PEGAWAI MP ON TMP_MP.MPG_KODE = MP.MPG_KODE
                        JOIN TRANS_UNIT_PEGAWAI TUP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE
                        JOIN MST_UNIT MSU ON TUP.MST_UNIT_MSU_KODE = MSU.MSU_KODE
                        LEFT JOIN (
                                        SELECT  SUB_TKJ.MST_PEG_MPG_KODE
                                                , REF_JNS_TNGKRJ_RJKTK_KODE
                                                , RJKJ.RJKTK_NAMA
                                        FROM TRANS_KETENAGAKERJAAN SUB_TKJ
                                        JOIN REF_JENIS_KETENAGAKERJAAN RJKJ ON SUB_TKJ.REF_JNS_TNGKRJ_RJKTK_KODE = RJKJ.RJKTK_KODE
                                        WHERE   TKTK_ISAKTIF = \'1\'
                                ) TKJ ON MP.MPG_KODE = TKJ.MST_PEG_MPG_KODE
                        LEFT JOIN (
                                        SELECT  SUB_TGP.MST_PEGAWAI_MPG_KODE
                                                , REF_GOLONGAN_PEGAWAI_RGPG_KODE
                                                , RGP.RGPG_NAMA
                                        FROM TRANS_GOLONGAN_PEGAWAI SUB_TGP
                                        JOIN REF_GOLONGAN_PEGAWAI RGP ON SUB_TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE = RGP.RGPG_KODE
                                        WHERE   TGP_ISAKTIF = \'1\'
                                ) TGP ON MP.MPG_KODE = TGP.MST_PEGAWAI_MPG_KODE
                        WHERE
                                MP.MPG_ISAKTIF = \'1\'
                                AND TUP.TUP_ISAKTIF = \'1\'
                                ' . $addWhere . '
                        ORDER BY MPG_NAMA
                ';

        $query = $this->db->query($sql);

        return $query;
    }




    public function getDataPegawaiAktifBySPJ($postData)
    {
            $hiddenTrIdSuratTugas = !empty($postData['hiddenTrIdSuratTugas']) ? $postData['hiddenTrIdSuratTugas'] : '';
        $addWhere = "";
        $sql = '
                        SELECT
                                MP.MPG_KODE as "DT_RowId"
                                , MP.MPG_KODE as "kode_pegawai"
                                , MPG_NIP as "nip"
                                , MPG_HANDKEY as "handkey"
                                , CASE WHEN MPG_GELAR_DEPAN IS NOT NULL THEN MPG_GELAR_DEPAN ELSE \'\' END
                                        || INITCAP(MPG_NAMA) ||
                                  CASE WHEN MPG_GELAR_BELAKANG IS NOT NULL THEN \', \' || MPG_GELAR_BELAKANG ELSE \'\' END
                                        as "nama"
                                , INITCAP(MPG_TMP_LAHIR) as "tempat_lahir"
                                , INITCAP(MPG_ALAMAT) as "alamat"
                                , CASE WHEN MPG_TGL_LAHIR IS NOT NULL
                                        THEN 
                                                TO_CHAR(MPG_TGL_LAHIR, \'DD-MM-YYYY\') || \' / \'
                                                  || TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12) || \' tahun \'|| TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)) || \' bulan \' 
                                                  || TRUNC(SYSDATE-ADD_MONTHS(MPG_TGL_LAHIR,TRUNC(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR)/12)*12+TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MPG_TGL_LAHIR),12)))) || \' hari\' 
                                        ELSE
                                                NULL
                                  END as "tanggal_lahir_umur"
                                , MSU_NAMA as "satuan_kerja"
                                , RJKTK_NAMA as "jenis_tenaga_kerja"
                                , RGPG_NAMA as "golongan_pegawai"
                                , CASE WHEN RJJF.RJJABF_NAMA IS NOT NULL THEN RJJF.RJJABF_NAMA ELSE RJS.RJJABS_NAMA END AS "jabatan"
                                , TST_ID as "tr_id_surat_tugas"
                                , TUPU.TUPU_ID as "tr_id_pelatihan"
                                , RJS.RJJABS_KODE AS "kodejabatan"
                        FROM MST_PEGAWAI MP
                        JOIN (
                            SELECT * FROM (
                                    SELECT  ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) AS IDX_PEG 
                                            , SUB_TUP.MST_PEGAWAI_MPG_KODE
                                            , SUB_TUP.MST_UNIT_MSU_KODE
                                    FROM TRANS_UNIT_PEGAWAI SUB_TUP 
                                    WHERE SUB_TUP.TUP_ISAKTIF = \'1\'
                                    )
                            WHERE IDX_PEG = 1
                        ) TUP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE 
                        JOIN MST_UNIT MSU ON TUP.MST_UNIT_MSU_KODE = MSU.MSU_KODE
                        JOIN DET_TRANS_SURAT_TUGAS_PEG DTST ON MP.MPG_KODE = DTST.MST_PEG_MPG_KODE
                        JOIN TRANS_SURAT_TUGAS TST ON DTST.TRANS_SURAT_TUGAS_TST_ID = TST.TST_ID
                        LEFT JOIN TRANS_USULAN_PELATIHAN_UNIT TUPU ON TUPU.TUPU_ID = TST.TR_USUL_LTH_UNIT_TUPU_ID
                        LEFT JOIN (
                                SELECT * FROM (
                                                SELECT  ROW_NUMBER() OVER (PARTITION BY SUB_TKJ.MST_PEG_MPG_KODE ORDER BY SUB_TKJ.TKTK_TGL_SK DESC) AS IDX_PEG
                                                ,SUB_TKJ.MST_PEG_MPG_KODE
                                                , REF_JNS_TNGKRJ_RJKTK_KODE
                                                        , RJKJ.RJKTK_NAMA
                                        FROM TRANS_KETENAGAKERJAAN SUB_TKJ
                                        JOIN REF_JENIS_KETENAGAKERJAAN RJKJ ON SUB_TKJ.REF_JNS_TNGKRJ_RJKTK_KODE = RJKJ.RJKTK_KODE
                                        WHERE   TKTK_ISAKTIF = \'1\'
                                            )
                                        WHERE IDX_PEG = 1            
                        ) TKJ ON MP.MPG_KODE = TKJ.MST_PEG_MPG_KODE
                        LEFT JOIN (
                                        SELECT  SUB_TGP.MST_PEGAWAI_MPG_KODE
                                                , REF_GOLONGAN_PEGAWAI_RGPG_KODE
                                                , RGP.RGPG_NAMA
                                        FROM TRANS_GOLONGAN_PEGAWAI SUB_TGP
                                        JOIN REF_GOLONGAN_PEGAWAI RGP ON SUB_TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE = RGP.RGPG_KODE
                                        WHERE   TGP_ISAKTIF = \'1\'
                        ) TGP ON MP.MPG_KODE = TGP.MST_PEGAWAI_MPG_KODE
                        LEFT JOIN TRANS_JAB_FUNGSIONAL_PEG TJFP ON MP.MPG_KODE = TJFP.MST_PEGAWAI_MPG_KODE AND TJFP.TJFPEG_ISAKTIF = 1
                        LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON TJFP.REF_JN_JB_FNG_RJJABF_KOD = RJJF.RJJABF_KODE
                        LEFT JOIN TRANS_JAB_STRUK_PEG TJS ON MP.MPG_KODE = TJS.MST_PEGAWAI_MPG_KODE AND TJS.TJSPEG_ISAKTIF = 1
                        LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJS ON TJS.REF_JNS_JB_STR_RJJABS_KODE = RJS.RJJABS_KODE
                        WHERE
                                MP.MPG_ISAKTIF = \'1\'
                                AND TST.TST_ID = \'' . $hiddenTrIdSuratTugas . '\'
                                ' . $addWhere . '
                        ORDER BY NVL(RJS.RJJABS_KODE, MP.MPG_NAMA) ASC';
        $query = $this->db->query($sql);
        return $query;
    }

    public function getDataPegawaiPelatihanAktifByParams($postData)
    {
        $nama = $postData['namaCariDataPegawai'];
        $addWhere = "AND LOWER(MP.MPG_NAMA) LIKE LOWER('%$nama%')";
        $hiddenTrIdPelatihan = !empty($postData['hiddenTrIdPelatihan']) ? $postData['hiddenTrIdPelatihan'] : '';

        $sql = '
                        SELECT
                                MP.MPG_KODE as "id"
                                , INITCAP(MPG_NAMA) as "text"
                                , TMP_MP.TPPU_ID as "trans_peserta_id"
                        FROM MST_PEGAWAI MP 
                        JOIN (

                                SELECT  TPPU.MST_PEGAWAI_MPG_KODE AS MPG_KODE
                                        , TPPU.TPPU_ID
                                FROM TRANS_PESERTA_PELATIHAN_UNIT TPPU
                                WHERE
                                        TR_USUL_LTH_UNIT_TUPU_ID = \'' . $hiddenTrIdPelatihan . '\'
                        ) TMP_MP ON TMP_MP.MPG_KODE = MP.MPG_KODE
                        JOIN TRANS_UNIT_PEGAWAI TUP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE
                        WHERE
                                MP.MPG_ISAKTIF = \'1\'
                                AND TUP.TUP_ISAKTIF = \'1\'
                                ' . $addWhere . '
                        ORDER BY MPG_NAMA
                ';

        $query = $this->db->query($sql);

        return $query;
    }

    function dbGetDataPelatihan($postData)
    {
        $this->load->model('diklat_diklit/trans_pelatihan_pegawai_model');
        $addWhere = "";

        $addWhere .= " AND ( TUPU_VERIF = '1' AND TUPU_TGL_BTL_VERIF IS NULL )";
        //$addWhere .= " AND ( TUPU_SETUJU = '1' AND TUPU_TGL_BTL_SETUJU IS NULL )";
        $addWhere .= " AND NVL(TUPU_IS_BATAL_USULAN, 0) = 0 ";

        if (!empty($postData['namaPelatihanSuratTugas'])) {
            $namaPelatihanFilter = $postData['namaPelatihanSuratTugas'];
            $addWhere .= " AND LOWER(TUPU.TUPU_NAMA_PELATIHAN) LIKE  LOWER('%$namaPelatihanFilter%')";
        }
        // if (!empty($postData['chkTanggalPelatihanSuratTugas']) && !empty($postData['tanggalAwalPelatihanSuratTugas']) && !empty($postData['tanggalAwalPelatihanSuratTugas'])) {
        //         $tglAwalPelatihan = $postData['tanggalAwalPelatihanSuratTugas'];
        //         $tglAkhirPelatihan = $postData['tanggalAkhirPelatihanSuratTugas'];

        //         $addWhere .= ' AND (TRUNC(TUPU_TGL_MULAI) <= TO_DATE(\'' . $tglAkhirPelatihan . '\', \'DD-MM-YYYY\') AND TRUNC(TUPU_TGL_SELESAI) >= TO_DATE(\'' . $tglAwalPelatihan . '\', \'DD-MM-YYYY\'))
        //                         ' . $addWhere . '
        //                 ORDER BY TUPU_ID DESC
        //         ';
        // }

        $sql = $this->trans_pelatihan_pegawai_model->sqlGetAllDataUsulanPelatihan();
        $sql .= $addWhere;

        $query = $this->db->query($sql);

        return $query;
    }

}

/*
 * End of file trans_surat_tugas_model.php 
 * Location: /application/modules/sdm/models/
 */