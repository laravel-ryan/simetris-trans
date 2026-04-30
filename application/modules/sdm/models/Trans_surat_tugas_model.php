<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Trans_surat_tugas_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->load->helper('application_helper');
        $this->load->model('sdm/trans_status_shift_absensi_model');

        $this->db = $this->load->database('sdm', true);
        $this->session->set_tempdata('this_db_trans', $this->db, 10);
    }

    public function dbGetDataSuratTugasByParams($arrParams) {

        $addWhere = '';
        $select = '';
        if (!empty($arrParams['chkNoSuratFilterCetakSurat'])) {
            $noSuratFilterCetakSurat = $arrParams['noSuratFilterCetakSurat'];

            $addWhere .= " AND LOWER(TST_NO_SURAT_TUGAS) LIKE LOWER('%$noSuratFilterCetakSurat%')";
        }
        if (!empty($arrParams['chkTanggalFilterCetakSurat'])) {
            $tanggalAwal = $arrParams['tanggalAwalFilterCetakSurat'];
            $tanggalAkhir = $arrParams['tanggalAkhirFilterCetakSurat'];
            $addWhere .= " AND TRUNC(TST_TGL_SURAT_TUGAS) BETWEEN TO_DATE('$tanggalAwal', 'DD-MM-YYYY') AND TO_DATE('$tanggalAkhir', 'DD-MM-YYYY')";
        }

        if (!empty($arrParams['chkTanggalFilterPelaksanaanSurat'])) {
            $tanggalAwalPelaksanaan = $arrParams['tanggalAwalFilterPelaksanaanSurat'];
            $tanggalAkhirPelaksanaan = $arrParams['tanggalAkhirFilterPelaksanaanSurat'];
            $addWhere .= " AND TRUNC(TST_TGL_AWAL_UND) BETWEEN TO_DATE('$tanggalAwalPelaksanaan', 'DD-MM-YYYY') AND TO_DATE('$tanggalAkhirPelaksanaan', 'DD-MM-YYYY')";
        }


        if (!empty($arrParams['chkJenisSuratFilterCetakSurat'])) {
            $jenisSuratFilterCetakSurat = $arrParams['jenisSuratFilterCetakSurat'];

            $addWhere .= " AND REF_JNS_SRT_TUGAS_RJST_KODE = '$jenisSuratFilterCetakSurat'";
        }
        if (!empty($arrParams['chkPerihalFilterCetakSurat'])) {
            $perihalFilterCetakSurat = $arrParams['perihalFilterCetakSurat'];

            $addWhere .= " AND LOWER(TST_PERIHAL) LIKE LOWER('%$perihalFilterCetakSurat%')";
        }

        if (!empty($arrParams['chkNamaPegawaiFilterCetakSurat'])) {
            $namaPegawaiFilterCetakSurat = $arrParams['namaPegawaiFilterCetakSurat'];

            $addWhere .= " AND LOWER(MPG.MPG_NAMA) LIKE LOWER('%$namaPegawaiFilterCetakSurat%')";
        }

        if (!empty($arrParams['chkStatusBatal'])) {
            $filterStatusBatal = $arrParams['filterStatusBatal'];

            $addWhere .= " AND TST.TST_IS_BATAL = $filterStatusBatal";
        }

        if (!empty($arrParams['hiddenTipe'])) {
            $hiddenTipe = $arrParams['hiddenTipe'];
            if ($hiddenTipe == '2') {
                $select = ', listagg(MPG.MPG_NAMA,  \'; \') WITHIN GROUP ( ORDER BY DTST.TRANS_SURAT_TUGAS_TST_ID) "peserta_nama"';
            }
        }


        if (!empty($arrParams['chkAlokasiBiaya'])) {
            $param = $arrParams['filterAlokasiBIaya'];
            $addWhere .= " AND TST.TST_ALOKASI_BIAYA = '$param'";
        }

        if (!empty($arrParams['chkJenisSuratTugas'])) {
            $param = $arrParams['filterJenisSuratTugas'];

            $addWhere .= " AND TST.TST_JENIS_SURAT_TUGAS = $param";
        }

        if (!empty($arrParams['transIdSuratTugas'])) {
            $transIdSuratTugas = $arrParams['transIdSuratTugas'];

            $addWhere .= " AND TST.TST_ID = $transIdSuratTugas";
        }

        $query = $this->db->query('
           SELECT  TST.TST_ID "DT_RowId"
                    , TST.TST_NO_SURAT_TUGAS "no_surat_tugas"
                    ' . $select . '
                    , REF_JNS_SRT_TUGAS_RJST_KODE
                    , CASE WHEN 
                        TST.TST_TGL_SELESAI_SURAT_TUGAS IS NULL OR TST.TST_TGL_ORDER_SURAT_TUGAS IS NULL 
                        THEN \'-\' ELSE ROUND(GREATEST((TO_DATE(TST.TST_TGL_SELESAI_SURAT_TUGAS, \'DD/MM/YYYY\') - TO_DATE(TST.TST_INSERTDATE, \'DD/MM/YYYY\')), 1), 0) || \' Hari\'
                        END "waktuTempuh"
                    , RJST.RJST_NAMA "jenis_surat_tugas"
                    , TST_PERIHAL "perihal_surat_tugas"
                    , TST_TGL_SURAT_TUGAS "tanggal_surat_tugas"
                    , TST_TGL_ORDER_SURAT_TUGAS "tanggal_order"
                    , TST.TST_IS_BATAL "batal"
                    , NVL(TST.TR_USUL_LTH_UNIT_TUPU_ID,0) "no_pelatihan"
                    , TST_INSERTDATE "tanggal_order2"
                    , NVL(NVL(RP.RPR_NAMA, TUPU.TUPU_LOKASI), \'-\') "propinsi"
                    , TST_TGL_SELESAI_SURAT_TUGAS "tanggal_selesai"
                    , TST.TST_IS_TETAP_PRESENSI "rekamKehadiran"
                    , TST.TST_IS_PELATIHAN "isFelatihan"
                    , listagg(X.TBPP_STATUS_SPJ,  \'; \') WITHIN GROUP ( ORDER BY X.TBPP_ID) AS "statusSPJ"
                    ,(
                        SELECT LISTAGG(CASE WHEN B.MPG_GELAR_DEPAN IS NOT NULL THEN B.MPG_GELAR_DEPAN || \' \' ELSE \' \' END || INITCAP(B.MPG_NAMA) || CASE WHEN B.MPG_GELAR_BELAKANG IS NOT NULL THEN \', \' || B.MPG_GELAR_BELAKANG ELSE \'\' END, \';<br>\') WITHIN GROUP (ORDER BY A.DTTP_ID)
                        FROM DET_TRANS_SURAT_TUGAS_PEG A
                        LEFT JOIN MST_PEGAWAI B ON B.MPG_KODE = A.MST_PEG_MPG_KODE
                        WHERE A.TRANS_SURAT_TUGAS_TST_ID = TST.TST_ID
                            AND NVL(A.DTTP_STATUS_UBAH, \'0\') NOT IN (\'2\', \'1\')
                        ) "peserta"                    
                    , CASE WHEN TST.TST_TGL_AKHIR_UND_REVISI IS NULL THEN \'0\' ELSE \'1\' END "isRevisi"
                    , TST.TST_ALOKASI_BIAYA "alokasiBiaya"
                    ,CASE WHEN TST.TST_ALOKASI_BIAYA = \'1\' THEN \'Perjadin\' 
                        WHEN TST.TST_ALOKASI_BIAYA = \'2\' THEN \'Bank SDM\'
                        WHEN TST.TST_ALOKASI_BIAYA = \'3\' THEN \'Sponsorship\'
                        WHEN TST.TST_ALOKASI_BIAYA = \'4\' THEN \'Half Sponsorship\'
                        WHEN TST.TST_ALOKASI_BIAYA = \'5\' THEN \'Full Sponsorship\'
                        ELSE \'Tidak Ada\' END "alokasi"
                    ,CASE WHEN TST.TR_USUL_LTH_UNIT_TUPU_ID IS NOT NULL THEN \'Surat Tugas\' WHEN TST.TST_JENIS_SURAT_TUGAS = \'1\' THEN \'Surat Ijin Meninggalkan Rumah Sakit\' ELSE \'Surat Tugas\' END "zenis"
                    ,TO_CHAR(TST_TGL_AWAL_UND, \'DD-MM-YYYY\') TGL_AWAL_UNDANGAN
                    ,TO_CHAR(TST_TGL_AKHIR_UND, \'DD-MM-YYYY\') TGL_AKHIR_UNDANGAN
                    ,DTST.DTTP_ALASAN_PERUBAHAN GANTI_TANGGAL
            FROM TRANS_SURAT_TUGAS TST
            LEFT JOIN DET_TRANS_SURAT_TUGAS_PEG DTST ON TST.TST_ID = DTST.TRANS_SURAT_TUGAS_TST_ID
            LEFT JOIN TRANS_USULAN_PELATIHAN_UNIT TUPU ON TUPU.TUPU_ID = TST.TR_USUL_LTH_UNIT_TUPU_ID
            LEFT JOIN REF_JENIS_SURAT_TUGAS RJST ON TST.REF_JNS_SRT_TUGAS_RJST_KODE = RJST.RJST_KODE
            LEFT JOIN MST_PEGAWAI MPG ON DTST.MST_PEG_MPG_KODE = MPG.MPG_KODE 
            LEFT JOIN REF_PROPINSI RP ON RP.RPR_KODE = TST.REF_PROPINSI_RPR_KODE
            LEFT JOIN TRANS_BIAYA_PELATIHAN_PEG X ON X.TRANS_SURAT_TUGAS_TST_ID = TST.TST_ID
            WHERE 1 = 1
                    ' . $addWhere . '
                    -- AND TST.TST_IS_BATAL = 0
            GROUP BY 
                    TST_ID
                    ,TST_NO_SURAT_TUGAS
                    ,REF_JNS_SRT_TUGAS_RJST_KODE
                    ,RJST_NAMA
                    ,TST_PERIHAL
                    ,NVL(NVL(RP.RPR_NAMA, TUPU.TUPU_LOKASI), \'-\')
                    ,TST_TGL_ORDER_SURAT_TUGAS
                    ,TST_TGL_SELESAI_SURAT_TUGAS
                    ,TST_TGL_SURAT_TUGAS
                    ,TST.TST_IS_TETAP_PRESENSI
                    ,TST.TST_ALOKASI_BIAYA
                    ,TST.TST_IS_PELATIHAN
                    ,RP.RPR_NAMA
                    ,TST.TR_USUL_LTH_UNIT_TUPU_ID
                    ,TST.TST_JENIS_SURAT_TUGAS
                    ,TST.TST_TGL_AKHIR_UND_REVISI
                    ,TST.TST_IS_BATAL
                    ,TST_INSERTDATE
                    ,DTST.DTTP_ALASAN_PERUBAHAN
            ,TST_TGL_AWAL_UND
            ,TST_TGL_AKHIR_UND
            ORDER BY TST_TGL_SURAT_TUGAS DESC
        ');

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function dbGetDataJenisSuratTugas() {
        $this->db->select("RJST_KODE ID, RJST_NAMA TEXT, RJST_IS_PELATIHAN IS_PELATIHAN");
        $this->db->from("REF_JENIS_SURAT_TUGAS");
        $this->db->where("RJST_ISAKTIF", "1");
        $this->db->order_by("RJST_KODE");
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function dbGetDataPropinsi() {
        $this->db->select("RPR_KODE ID, RPR_NAMA TEXT, RPR_KODE_LAIN IS_PELATIHAN");
        $this->db->from("REF_PROPINSI");
        $this->db->where("RPR_ISAKTIF", "1");
        $this->db->order_by("RPR_NAMA");
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function dbSaveSuratTugas($post) {
        $response = array(
            'status' => FALSE,
            'msg' => 'Terjadi kesalahan saat menyimpan data. Hubungi administrator IT untuk keterangan lebih lanjut.'
        );

        $this->db->trans_begin();
        $userId = $this->session->userdata('userid');
        $jenisSuratTugas = $post['suratTugas']['jenisSuratTugas'];
        $isFelatihan = '1';
        $jumlahJam = '0';

        $postData = $post['suratTugas'];
        if (isset($postData['infoNamaPelatihanSuratTugas'])) {
            $perihal = $postData['infoNamaPelatihanSuratTugas'];
        }

        if (isset($post['nonPelatihan'])) {
            $isFelatihan = '0';
        }

        if (isset($postData['jumlahJam'])) {
            $jumlahJam = $postData['jumlahJam'];
        }

        $this->db->set('TST_LASTUPDATE', "SYSDATE", FALSE);
        $this->db->set('TST_USERUPDATE', $userId);
        $this->db->set('REF_JNS_SRT_TUGAS_RJST_KODE', $jenisSuratTugas);

        $isPelatihan = $this->isPelatihanRefJenisSuratTugas($jenisSuratTugas);
        if (!$isPelatihan) {
            $this->db->set('TST_NO_SURAT_UND', $postData['noSuratUndangan']);
            $this->db->set('TST_TGL_SURAT_UND', "TO_DATE('" . $postData['tanggalSuratUndangan'] . "', 'DD-MM-YYYY')", FALSE);
            $this->db->set('TST_ASAL_SURAT_UND', $postData['asalSuratUndangan']);
            $this->db->set('TST_TGL_AWAL_UND', "TO_DATE('" . $postData['tanggalAwalPelaksanaanUndangan'] . "', 'DD-MM-YYYY')", FALSE);

            if (empty($postData['hiddenTrIdSuratTugas'])) {
                $perihal = $postData['depanPerihal'] . ' ' . $postData['perihalSurat'];
            } else {
                $perihal = $postData['perihalSurat'];
            }
        } else {
            $this->db->set('TST_NO_SURAT_UND', $postData['noSuratUndanganPelatihan']);
            $this->db->set('TST_TGL_SURAT_UND', "TO_DATE('" . $postData['tanggalSuratUndanganPelatihan'] . "', 'DD-MM-YYYY')", FALSE);
            $this->db->set('TST_TGL_AWAL_UND', "TO_DATE('" . $postData['tanggalAwalPelaksanaanUndangan'] . "', 'DD-MM-YYYY')", FALSE);
            $this->db->set('TST_TGL_AKHIR_UND', "TO_DATE('" . $postData['tanggalAkhirPelaksanaanUndangan'] . "', 'DD-MM-YYYY')", FALSE);
        }

        if ($postData['hiddenRekamKehadiran'] == 'on') {
            $this->db->set('TST_IS_TETAP_PRESENSI', '1');
            $harusPresensi = TRUE;
        } else {
            $this->db->set('TST_IS_TETAP_PRESENSI', '0');
            $harusPresensi = FALSE;
        }

        if ($postData['hiddenRevisiTanggal'] == 'on') {
            $this->db->set('TST_TGL_AKHIR_UND_REVISI', "TO_DATE('" . $postData['tanggalAkhirPelaksanaanUndangan'] . "', 'DD-MM-YYYY')", FALSE);
        } else {
            $this->db->set('TST_TGL_AKHIR_UND_REVISI', NULL);
            if (!$isPelatihan) {
                $this->db->set('TST_TGL_AKHIR_UND', "TO_DATE('" . $postData['tanggalAkhirPelaksanaanUndangan'] . "', 'DD-MM-YYYY')", FALSE);
            }
        }

        $this->db->set('TST_PERIHAL', $perihal);
        $this->db->set('TST_ALOKASI_BIAYA', $postData['alokasiBiaya']);
        $this->db->set('TST_LOKASI', $postData['lokasi']);
        $this->db->set('REF_PROPINSI_RPR_KODE', $postData['propinsi']);
        $this->db->set('TST_JENIS_SURAT_TUGAS', $postData['jenisSuratTugasx']);
        $this->db->set('TST_IS_PELATIHAN', $isFelatihan);
        $this->db->set('TST_JML_JAM', $jumlahJam);
        $this->db->set('TST_TUJUAN_SURAT', $postData['inputTujuan']);
        $this->db->set('TST_NO_SURAT_TUGAS', $postData['noSuratTugas']);
        $this->db->set('TST_TGL_SURAT_TUGAS', "TO_DATE('" . $postData['tanggalSuratTugas'] . "', 'DD-MM-YYYY')", FALSE);
        $this->db->set('TST_TGL_ORDER_SURAT_TUGAS', "TO_DATE('" . $postData['tanggalOrderSuratTugas'] . "', 'DD-MM-YYYY')", FALSE);
        $this->db->set('MST_UNIT_MSU_KODE_TTD', $postData['satkerSuratTugas']);
        $this->db->set('TR_USUL_LTH_UNIT_TUPU_ID', $postData['hiddenTrIdPelatihanSuratTugas']);
        $this->db->set('MST_BID_PLTHAN_MBP_KODE', $postData['bidangPelatihan']);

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

            // jika surat tugas adalah pelatihan: insert pegawai ke DET_TRANS_SURAT_TUGAS_PEG
            if (!empty($postData['hiddenTrIdPelatihanSuratTugas'])) {
                $trIdPelatihanSuratTugas = $postData['hiddenTrIdPelatihanSuratTugas'];

                $paramsGetDataPesertaPelatihan = array(
                    'trIdPelatihanSuratTugas' => $trIdPelatihanSuratTugas
                );
                $dataPesertaPelatihan = $this->dbGetDataPesertaPelatihan($paramsGetDataPesertaPelatihan);
                if ($dataPesertaPelatihan->num_rows() > 0) {

                    foreach ($dataPesertaPelatihan->result() as $row) {
                        $kodePegawai = $row->KODE_PEGAWAI;
                        //$namaPegawai = $row->NAMA_PEGAWAI;
                        $tglAwal = $row->TGL_AWAL_PELATIHAN;
                        $tglAkhir = $row->TGL_AKHIR_PELATIHAN;

                        // jika rekam kehadiran TIDAK DICENTANG, insert trans_absensi_pegawai
                        if (!$harusPresensi) {

                            $paramsInsertTransAbsensi = array(
                                'kodePegawai' => $kodePegawai,
                                'tanggalAwal' => $tglAwal,
                                'tanggalAkhir' => $tglAkhir,
                            );
                            $insertTransAbsensi = $this->dbInsertTransAbsensi($paramsInsertTransAbsensi);
                            $trIdAbsensi = $insertTransAbsensi['trId'];
                            $this->db->set('TRANS_ABS_PEG_TABPEG_ID', $trIdAbsensi);
                        }

                        $this->db->set('DTTP_ID', 'SC_DET_TRANS_SURAT_TUGAS_PEG.NEXTVAL', FALSE);
                        $this->db->set('TRANS_SURAT_TUGAS_TST_ID', $id);
                        $this->db->set('MST_PEG_MPG_KODE', $kodePegawai);
                        $this->db->set('MST_PEGAWAI_MPG_KODE_REAL', $kodePegawai);
                        $this->db->set('DTTP_LASTUPDATE', 'SYSDATE', FALSE);
                        $this->db->set('DTTP_USERUPDATE', $userId);

                        $this->db->insert('DET_TRANS_SURAT_TUGAS_PEG');
                    } // end of foreach
                } // end of $dataPesertaPelatihan->num_rows() > 0
            } // end of !empty($postData['hiddenTrIdPelatihanSuratTugas']
        } else {
            // trans update trans_surat_tugas

            $trIdSuratTugas = $postData['hiddenTrIdSuratTugas'];

            $this->db->where('TST_ID', $trIdSuratTugas);
            $this->db->update('TRANS_SURAT_TUGAS');

            // jika surat tugas adalah pelatihan, ambil peserta dari TRANS_PESERTA_PELATIHAN_UNIT
            if (!empty($postData['hiddenTrIdPelatihanSuratTugas'])) {
                $trIdPelatihanSuratTugas = $postData['hiddenTrIdPelatihanSuratTugas'];

                // get data pegawai surat tugas
                $paramsGetDataPesertaPelatihan = array(
                    'trIdPelatihanSuratTugas' => $trIdPelatihanSuratTugas
                );
                $dataPesertaPelatihan = $this->dbGetDataPesertaPelatihan($paramsGetDataPesertaPelatihan);
                if ($dataPesertaPelatihan->num_rows() > 0) {

                    foreach ($dataPesertaPelatihan->result() as $row) {
                        $kodePegawai = $row->KODE_PEGAWAI;
                        $tglAwal = $row->TGL_AWAL_PELATIHAN;
                        $tglAkhir = $row->TGL_AKHIR_PELATIHAN;
                        $trIdAbsensi = $row->TABPEG_ID;
                        $trIdDetSurtug = $row->TR_ID_DET_SURAT_TUGAS;

                        // jika rekam kehadiran TIDAK DICENTANG, insert trans_absensi_pegawai
                        if (!$harusPresensi) {

                            // update TRANS_ABSENSI_PEGAWAI
                            if (!empty($trIdAbsensi)) {

                                // update TRANS_ABSENSI_PEGAWAI
                                $this->db->set('TAP.TABPEG_ISBATAL', '0');
                                $this->db->set('TAP.TABPEG_RALS_KODE', 'NULL', FALSE);
                                $this->db->set('TAP.TABPEG_KET_BATAL', 'NULL', FALSE);
                                $this->db->set('TAP.TABPEG_BATALDATE', 'NULL', FALSE);
                                $this->db->set('TAP.TABPEG_USERBATAL', 'NULL', FALSE);
                                $this->db->set('REF_STATUS_ABSEN_RSA_KODE', RSA_DINAS_LUAR_KOTA);
                                $this->db->set('TABPEG_ALASAN', 'PERJALANAN DINAS');

                                $this->db->set('TAP.TABPEG_TGL_AWAL', "TO_DATE('$tglAwal', 'DD-MM-YYYY')", FALSE);
                                $this->db->set('TAP.TABPEG_TGL_AKHIR', "TO_DATE('$tglAkhir', 'DD-MM-YYYY')", FALSE);
                                $this->db->set('TAP.TABPEG_LASTUPDATE', 'SYSDATE', FALSE);
                                $this->db->set('TAP.TABPEG_USERUPDATE', $userId);
                                $this->db->where('TAP.TABPEG_ID', $trIdAbsensi);
                                $this->db->update('TRANS_ABSENSI_PEGAWAI TAP');
                            } else {

                                // insert TRANS_ABSENSI_PEGAWAI
                                $paramsInsertTransAbsensi = array(
                                    'kodePegawai' => $kodePegawai,
                                    'tanggalAwal' => $tglAwal,
                                    'tanggalAkhir' => $tglAkhir,
                                );
                                $insertTransAbsensi = $this->dbInsertTransAbsensi($paramsInsertTransAbsensi);
                                $trIdAbsensi = $insertTransAbsensi['trId'];

                                if (!empty($trIdDetSurtug)) {
                                    // update DET_TRANS_SURAT_TUGAS_PEG

                                    $this->db->set('DTST.DTTP_LASTUPDATE', 'SYSDATE', FALSE);
                                    $this->db->set('DTST.DTTP_USERUPDATE', $userId);
                                    $this->db->set('DTST.TRANS_ABS_PEG_TABPEG_ID', $trIdAbsensi);
                                    $this->db->where('DTTP_ID', $trIdDetSurtug);
                                    $this->db->update('DET_TRANS_SURAT_TUGAS_PEG DTST');
                                } else {
                                    // insert DET_TRANS_SURAT_TUGAS_PEG

                                    $this->db->set('DTTP_ID', 'SC_DET_TRANS_SURAT_TUGAS_PEG.NEXTVAL', FALSE);
                                    $this->db->set('DTST.TRANS_SURAT_TUGAS_TST_ID', $trIdSuratTugas);
                                    $this->db->set('DTST.MST_PEG_MPG_KODE', $kodePegawai);
                                    $this->db->set('DTST.MST_PEGAWAI_MPG_KODE_REAL', $kodePegawai);
                                    $this->db->set('DTST.DTTP_LASTUPDATE', 'SYSDATE', FALSE);
                                    $this->db->set('DTST.DTTP_USERUPDATE', $userId);
                                    $this->db->set('DTST.TRANS_ABS_PEG_TABPEG_ID', $trIdAbsensi);
                                    $this->db->set('DTST.DTTP_STATUS_KEIKUTSERTAAN', '1'); // default 1: sebagai peserta
                                    $this->db->insert('DET_TRANS_SURAT_TUGAS_PEG DTST');
                                }
                            }
                        } else {

                            // HARUS PRESENSI -> HAPUS KETIDAKHADIRAN: update TRANS_ABSENSI_PEGAWAI set BATAL = '1'
                            $this->db->set('TAP.TABPEG_ISBATAL', '1');
                            $this->db->set('TAP.TABPEG_RALS_KODE', '99');
                            $this->db->set('TAP.TABPEG_KET_BATAL', 'Batal/salah input tugas/pelatihan');
                            $this->db->set('TAP.TABPEG_BATALDATE', 'SYSDATE', FALSE);
                            $this->db->set('TAP.TABPEG_USERBATAL', $userId);
                            $this->db->where('TAP.TABPEG_ID', $trIdAbsensi);
                            $this->db->update('TRANS_ABSENSI_PEGAWAI TAP');
                        }
                    } // end of foreach
                } // end of $dataPesertaPelatihan->num_rows() > 0
            } else {

                // get data pegawai surat tugas
                $paramsGetDataPesertaSuratTugas = array(
                    'trIdSuratTugas' => $trIdSuratTugas
                );
                $dataPesertaSuratTugas = $this->dbGetPesertaSuratTugas($paramsGetDataPesertaSuratTugas);
                if ($dataPesertaSuratTugas->num_rows() > 0) {

                    foreach ($dataPesertaSuratTugas->result() as $row) {
                        $kodePegawai = $row->KODE_PEGAWAI;
                        $tglAwal = $row->TGL_AWAL_UND;
                        $tglAkhir = $row->TGL_AKHIR_UND;
                        $trIdAbsensi = $row->TABPEG_ID;
                        $trIdDetSurtug = $row->TR_ID_DET_SURAT_TUGAS;

                        // jika rekam kehadiran TIDAK DICENTANG, update trans_absensi_pegawai
                        if (!$harusPresensi) {

                            // update TRANS_ABSENSI_PEGAWAI
                            if (!empty($trIdAbsensi)) {

                                $this->db->set('TAP.TABPEG_ISBATAL', '0');
                                $this->db->set('TAP.TABPEG_RALS_KODE', 'NULL', FALSE);
                                $this->db->set('TAP.TABPEG_KET_BATAL', 'NULL', FALSE);
                                $this->db->set('TAP.TABPEG_BATALDATE', 'NULL', FALSE);
                                $this->db->set('TAP.TABPEG_USERBATAL', 'NULL', FALSE);
                                $this->db->set('REF_STATUS_ABSEN_RSA_KODE', RSA_DINAS_LUAR_KOTA);
                                $this->db->set('TABPEG_ALASAN', 'PERJALANAN DINAS');

                                $this->db->set('TAP.TABPEG_TGL_AWAL', "TO_DATE('$tglAwal', 'DD-MM-YYYY')", FALSE);
                                $this->db->set('TAP.TABPEG_TGL_AKHIR', "TO_DATE('$tglAkhir', 'DD-MM-YYYY')", FALSE);
                                $this->db->set('TAP.TABPEG_LASTUPDATE', 'SYSDATE', FALSE);
                                $this->db->set('TAP.TABPEG_USERUPDATE', $userId);
                                $this->db->where('TAP.TABPEG_ID', $trIdAbsensi);
                                $this->db->update('TRANS_ABSENSI_PEGAWAI TAP');
                            } else {

                                // insert TRANS_ABSENSI_PEGAWAI
                                $paramsInsertTransAbsensi = array(
                                    'kodePegawai' => $kodePegawai,
                                    'tanggalAwal' => $tglAwal,
                                    'tanggalAkhir' => $tglAkhir,
                                );
                                $insertTransAbsensi = $this->dbInsertTransAbsensi($paramsInsertTransAbsensi);
                                $trIdAbsensi = $insertTransAbsensi['trId'];

                                if (!empty($trIdDetSurtug)) {
                                    // update DET_TRANS_SURAT_TUGAS_PEG

                                    $this->db->set('DTST.DTTP_LASTUPDATE', 'SYSDATE', FALSE);
                                    $this->db->set('DTST.DTTP_USERUPDATE', $userId);
                                    $this->db->set('DTST.TRANS_ABS_PEG_TABPEG_ID', $trIdAbsensi);
                                    $this->db->where('DTTP_ID', $trIdDetSurtug);
                                    $this->db->update('DET_TRANS_SURAT_TUGAS_PEG DTST');
                                } else {
                                    // insert DET_TRANS_SURAT_TUGAS_PEG

                                    $this->db->set('DTTP_ID', 'SC_DET_TRANS_SURAT_TUGAS_PEG.NEXTVAL', FALSE);
                                    $this->db->set('DTST.TRANS_SURAT_TUGAS_TST_ID', $trIdSuratTugas);
                                    $this->db->set('DTST.MST_PEG_MPG_KODE', $kodePegawai);
                                    $this->db->set('DTST.MST_PEGAWAI_MPG_KODE_REAL', $kodePegawai);
                                    $this->db->set('DTST.DTTP_LASTUPDATE', 'SYSDATE', FALSE);
                                    $this->db->set('DTST.DTTP_USERUPDATE', $userId);
                                    $this->db->set('DTST.TRANS_ABS_PEG_TABPEG_ID', $trIdAbsensi);
                                    $this->db->set('DTST.DTTP_STATUS_KEIKUTSERTAAN', '1'); // default 1: sebagai peserta
                                    $this->db->insert('DET_TRANS_SURAT_TUGAS_PEG DTST');
                                }
                            }
                        } else {
                            // HARUS PRESENSI -> update TRANS_ABSENSI_PEGAWAI set BATAL = '1'
                            $this->db->set('TAP.TABPEG_ISBATAL', '1');
                            $this->db->set('TAP.TABPEG_RALS_KODE', '99');
                            $this->db->set('TAP.TABPEG_KET_BATAL', 'Batal/salah input tugas/pelatihan');
                            $this->db->set('TAP.TABPEG_BATALDATE', 'SYSDATE', FALSE);
                            $this->db->set('TAP.TABPEG_USERBATAL', $userId);
                            $this->db->where('TAP.TABPEG_ID', $trIdAbsensi);
                            $this->db->update('TRANS_ABSENSI_PEGAWAI TAP');
                        }
                    } // end of foreach
                } // end of $dataPesertaPelatihan->num_rows() > 0
            } // end of else of !empty($postData['hiddenTrIdPelatihanSuratTugas'])
        } // end of else of empty($postData['hiddenTrIdSuratTugas'])

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();

            $response['status'] = TRUE;
            $response['msg'] = "Data surat tugas berhasil disimpan.";
        }

        return $response;
    }

    function isPelatihanRefJenisSuratTugas($rjstKode) {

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

    function dbGetDataDetailSuratTugasByTransId($transId) {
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
            , TST.TST_LOKASI "lokasi"
            , TST.TST_IS_BATAL "batal"
            , NVL(TST.REF_PROPINSI_RPR_KODE, 99) "propinsi"
            , TST.TST_JENIS_SURAT_TUGAS "jenisSuratTugas"
            , TST.TST_IS_PELATIHAN "isFelatihan"
            , TST.TST_TUJUAN_SURAT "tujuan"
            , TST.TST_JML_JAM "jumlahJam"
            , RJST.RJST_NAMA "jenis_surat_tugas_nama"
            , TO_CHAR(TST_TGL_SURAT_TUGAS, \'DD-MM-YYYY\') "tanggal_surat_tugas"
            , TO_CHAR(TST_TGL_ORDER_SURAT_TUGAS, \'DD-MM-YYYY\') "tanggal_order_surat_tugas"
            , NVL(INITCAP(TO_CHAR(TST_TGL_SURAT_TUGAS, \'DD MONTH YYYY\', \'NLS_DATE_LANGUAGE=INDONESIAN\')), \'-\') "tanggal_surat_tugas_text"
            , TST_PERIHAL "perihal_surat_tugas"
            , TST.MST_UNIT_MSU_KODE_TTD "tanda_tangan_instalasi"
            , TST.TST_KETERANGAN_BATAL "keteranganBatal"
            , TUPU.TUPU_NAMA_PELATIHAN "nama_pelatihan"
            , TO_CHAR(TUPU.TUPU_TGL_MULAI, \'DD-MM-YYYY\') "tanggal_mulai"
            , TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'DD-MM-YYYY\') "tanggal_selesai"
            , TO_CHAR(TST.TST_TGL_AWAL_UND, \'DD-MM-YYYY\') "tanggal_awal_undangan"
            , TO_CHAR(TST.TST_TGL_AKHIR_UND, \'DD-MM-YYYY\') "tanggal_akhir_undangan"
            , TST.TST_IS_TETAP_PRESENSI "rekamKehadiran"
            , CASE WHEN TST.TST_TGL_AKHIR_UND_REVISI IS NULL THEN \'0\' ELSE \'1\' END "revisiTanggal"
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
            ,MBP.MBP_KODE "bidangPelatihan"
            ,MBP.MBP_NAMA "textBidangPelatihan"            
        FROM TRANS_SURAT_TUGAS TST
        LEFT JOIN REF_JENIS_SURAT_TUGAS RJST ON RJST.RJST_KODE = TST.REF_JNS_SRT_TUGAS_RJST_KODE
        LEFT JOIN TRANS_USULAN_PELATIHAN_UNIT TUPU ON TUPU.TUPU_ID = TST.TR_USUL_LTH_UNIT_TUPU_ID AND NVL(TUPU_IS_BATAL_USULAN, 0) = 0
        LEFT JOIN MST_BIDANG_PELATIHAN MBP ON MBP.MBP_KODE = TST.MST_BID_PLTHAN_MBP_KODE
        WHERE 
            TST.TST_ID = \'' . $transId . '\'
            --AND TST.TST_IS_BATAL = \'0\'
        ';

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    function dbGetDataDetailPelatihanByTransId($transId) {
        $sql = '
        SELECT TUPU.TUPU_NAMA_PELATIHAN "perihal"
        ,INITCAP(CASE 
            WHEN TRUNC(TUPU.TUPU_TGL_SELESAI) - TRUNC(TUPU.TUPU_TGL_MULAI) > 0
            THEN (
                CASE 
                WHEN TO_CHAR(TUPU.TUPU_TGL_MULAI, \'MMYYYY\') = TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'MMYYYY\')
                THEN TO_CHAR(TUPU.TUPU_TGL_MULAI, \'DD\') || \' - \' || TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'DD\') || \' \' || TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'MONTH YYYY\', \'NLS_DATE_LANGUAGE=INDONESIAN\')
                WHEN TO_CHAR(TUPU.TUPU_TGL_MULAI, \'YYYY\') = TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'YYYY\')
                THEN TO_CHAR(TUPU.TUPU_TGL_MULAI, \'DD MONTH\', \'NLS_DATE_LANGUAGE=INDONESIAN\') || \' - \' || TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'DD MONTH YYYY\', \'NLS_DATE_LANGUAGE=INDONESIAN\')
                ELSE TO_CHAR(TUPU.TUPU_TGL_MULAI, \'DD MONTH YYYY\', \'NLS_DATE_LANGUAGE=INDONESIAN\') || \' - \' || TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'DD MONTH YYYY\', \'NLS_DATE_LANGUAGE=INDONESIAN\')
                END
                )
        ELSE TO_CHAR(TUPU.TUPU_TGL_MULAI, \'DD MONTH YYYY\', \'NLS_DATE_LANGUAGE=INDONESIAN\')
        END) "tanggal_mulai_selesai_latih"
        ,TUPU.TUPU_LOKASI "lokasi"
        FROM TRANS_USULAN_PELATIHAN_UNIT TUPU
        WHERE TUPU_ID = \'' . $transId . '\'';

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    function dbGetPelatihanCetak($transId) {
        $sql = 'SELECT
        A.TST_NO_SURAT_TUGAS "noSurat",
        B.TUPU_NAMA_PELATIHAN "namaPelatihan",
        B.TUPU_LOKASI "lokasi",
        B.TUPU_NAMA_PENYELENGGARA "penyelenggara",
        INITCAP(
        CASE 
        WHEN TRUNC(B.TUPU_TGL_SELESAI) - TRUNC(B.TUPU_TGL_MULAI) > 0 THEN 
        (
            CASE WHEN TO_CHAR(B.TUPU_TGL_MULAI, \'MMYYYY\') = TO_CHAR(B.TUPU_TGL_SELESAI, \'MMYYYY\') THEN TO_CHAR(B.TUPU_TGL_MULAI, \'DD\') || \' - \' ||TO_CHAR(B.TUPU_TGL_SELESAI, \'DD\') || \' \' || TO_CHAR(B.TUPU_TGL_SELESAI, \'MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\')
                WHEN TO_CHAR(B.TUPU_TGL_MULAI, \'YYYY\') = TO_CHAR(B.TUPU_TGL_SELESAI, \'YYYY\') THEN TO_CHAR(B.TUPU_TGL_MULAI, \'DD MONTH\',\'NLS_DATE_LANGUAGE=INDONESIAN\') || \' - \' || TO_CHAR(B.TUPU_TGL_SELESAI, \'DD MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\')
                ELSE TO_CHAR(B.TUPU_TGL_MULAI, \'DD MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\') || \' - \' || TO_CHAR(B.TUPU_TGL_SELESAI, \'DD MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\')
            END
        )
        ELSE TO_CHAR(B.TUPU_TGL_MULAI, \'DD MONTH YYYY\',\'NLS_DATE_LANGUAGE=INDONESIAN\')
        END) "tanggal_mulai_selesai_latih"
        FROM TRANS_SURAT_TUGAS A
        LEFT JOIN TRANS_USULAN_PELATIHAN_UNIT B ON B.TUPU_ID = A.TR_USUL_LTH_UNIT_TUPU_ID
        WHERE 
        A.TST_ID = \'' . $transId . '\'
        --AND A.TST_IS_BATAL = 0
        ';

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function getFilex($params) {
        $query = $this->db->query("SELECT DTTP_FILE_SERTIFIKAT AS FILEX FROM DET_TRANS_SURAT_TUGAS_PEG WHERE MST_PEG_MPG_KODE = " . $params['idPegawai'] . " AND TRANS_SURAT_TUGAS_TST_ID  = " . $params['idSuratTugas'] . "");
        return $query->row_array();
    }

    public function dbUploadIjazah($postData) {
        $this->db->trans_begin();
        $userId = $this->session->userdata('userid');
        foreach ($postData as $idx => $row) {

            if (isset($row['namaFile'])) {
                $namaFile = $row['namaFile'];
                $this->db->set('DTTP_FILE_SERTIFIKAT', $namaFile);
            }
            $this->db->set('DTTP_JML_JAM_PELATIHAN', $row['inputJamPelatihan']);
            $this->db->set('DTTP_USERUPDATE', $userId);
            $explodeIdx = explode('_', $idx);

            $this->db->where('MST_PEG_MPG_KODE', $explodeIdx[1]);
            $this->db->where('TRANS_SURAT_TUGAS_TST_ID', $row['idSuratTugas']);
            $this->db->update('DET_TRANS_SURAT_TUGAS_PEG');
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function dbGetDataPegawaiSuratTugas($trIdSuratTugas, $tipe, $params = '') {
        $addWhere = '';
        $or = '';
        if (!empty($params['kodePegawai'])) {
            $kodePegawai = $params['kodePegawai'];
            $addWhere .= "AND DTST.MST_PEG_MPG_KODE = '$kodePegawai'";
        }

        if($tipe == '2'){
            $or = ' OR MP.MPG_KODE = DTST.MST_PEGAWAI_MPG_KODE_REAL';
        }

        $sql = 'SELECT DISTINCT * FROM (
                    SELECT CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL = DTST.MST_PEG_MPG_KODE THEN MP.MPG_KODE ELSE MP2.MPG_KODE END AS "DT_RowId"
                    ,CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL = DTST.MST_PEG_MPG_KODE THEN MP.MPG_KODE ELSE MP2.MPG_KODE END AS "kode_pegawai"
                    ,CASE WHEN TO_CHAR(TUPU.TUPU_TGL_MULAI, \'YYYY\') < 2020 THEN 8 ELSE NVL(DTST.DTTP_JML_JAM_PELATIHAN, CASE WHEN TST.TST_TGL_SELESAI_SURAT_TUGAS IS NULL OR TST.TST_TGL_ORDER_SURAT_TUGAS IS NULL THEN 0 ELSE ROUND(GREATEST((TO_DATE(TST.TST_TGL_SELESAI_SURAT_TUGAS, \'DD/MM/YYYY\') - TO_DATE(TST.TST_INSERTDATE, \'DD/MM/YYYY\')), 1), 0) * 8 END) END "jamPelatihan"
                    ,CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL = DTST.MST_PEG_MPG_KODE THEN MP.MPG_NIP ELSE MP2.MPG_NIP END AS "nip"
                    ,CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL = DTST.MST_PEG_MPG_KODE THEN MP.MPG_HANDKEY ELSE MP2.MPG_HANDKEY END AS "handkey"
                    ,CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL = DTST.MST_PEG_MPG_KODE THEN LTRIM(MP2.MPG_GELAR_DEPAN||\' \'||INITCAP(MP2.MPG_NAMA)||\' \'||MP2.MPG_GELAR_BELAKANG, \' \') ELSE LTRIM(MP.MPG_GELAR_DEPAN||\' \'||INITCAP(MP.MPG_NAMA)||\' \'||MP.MPG_GELAR_BELAKANG, \' \') END AS "nama"
                    ,CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL != DTST.MST_PEG_MPG_KODE THEN LTRIM(MP2.MPG_GELAR_DEPAN||\' \'||INITCAP(MP2.MPG_NAMA)||\' \'||MP2.MPG_GELAR_BELAKANG, \' \') ELSE LTRIM(MP.MPG_GELAR_DEPAN||\' \'||INITCAP(MP.MPG_NAMA)||\' \'||MP.MPG_GELAR_BELAKANG, \' \') END AS "pengganti"
                    ,INITCAP(CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL = DTST.MST_PEG_MPG_KODE THEN MP2.MPG_TMP_LAHIR ELSE MP.MPG_TMP_LAHIR  END) AS "tempat_lahir"
                    ,INITCAP(CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL = DTST.MST_PEG_MPG_KODE THEN MP2.MPG_ALAMAT ELSE MP.MPG_ALAMAT  END) AS "alamat"
                    ,MSU_NAMA as "satuan_kerja"
                    ,CASE WHEN MSU.MSU_JENIS_UNIT IN (1,2,4) THEN JABSTRUK.RJJABS_NAMA WHEN MSU.MSU_JENIS_UNIT IN (3,5) THEN JABFUN.RJJABF_NAMA ELSE RJKTK_NAMA END AS "jenis_tenaga_kerja"
                    ,RGPG_NAMA as "golongan_pegawai"
                    ,CASE WHEN RJJF.RJJABF_NAMA IS NOT NULL THEN RJJF.RJJABF_NAMA ELSE RJS.RJJABS_NAMA END AS "jabatan"
                    ,TST_ID as "tr_id_surat_tugas"
                    ,TUPU.TUPU_ID as "tr_id_pelatihan"
                    ,RJS.RJJABS_KODE AS "kodejabatan"
                    ,TST.REF_PROPINSI_RPR_KODE "kode_propinsi"
                    ,TST.TST_PERIHAL "perihal_surat_tugas"
                    ,DTST.TRANS_ABS_PEG_TABPEG_ID "tr_id_absensi"
                    ,DTST.DTTP_ID "tr_id_det_surat_tugas"
                    ,NVL(DTST.DTTP_FILE_SERTIFIKAT, 0) "sertipikat"
                    ,INITCAP(TO_CHAR(NVL(DTST.DTTP_TGL_SELESAI, TST.TST_TGL_AKHIR_UND), \'DD MONTH YYYY\', \'nls_date_language = INDONESIAN\')) "tanggalPerubahan"
                    ,INITCAP(TO_CHAR(TST.TST_TGL_AKHIR_UND, \'DD MONTH YYYY\', \'nls_date_language = INDONESIAN\')) "tanggalAkhirAsli"
                    ,TBPP.TBPP_STATUS_SPJ "status_spj"
                        FROM DET_TRANS_SURAT_TUGAS_PEG DTST
                        LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = DTST.MST_PEG_MPG_KODE '.$or.'
                        LEFT JOIN MST_PEGAWAI MP2 ON MP2.MPG_KODE = DTST.MST_PEGAWAI_MPG_KODE_REAL 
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
                        JOIN TRANS_SURAT_TUGAS TST ON DTST.TRANS_SURAT_TUGAS_TST_ID = TST.TST_ID
                        LEFT JOIN TRANS_BIAYA_PELATIHAN_PEG TBPP ON TBPP.DET_TR_SRT_TGS_PEG_DTTP_ID = DTST.DTTP_ID
                        LEFT JOIN (
                            SELECT *
                            FROM (
                                SELECT K.MST_PEGAWAI_MPG_KODE,
                                    L.RJJABS_NAMA,
                                    L.RJJABS_KODE
                                FROM TRANS_JAB_STRUK_PEG K
                                INNER JOIN REF_JENIS_JAB_STRUKTURAL L ON L.RJJABS_KODE = K.REF_JNS_JB_STR_RJJABS_KODE
                                WHERE K.TJSPEG_ISAKTIF = \'1\'
                                )
                            ) JABSTRUK ON DTST.REF_JNS_JAB_STRUK_RJJABS_KODE = JABSTRUK.RJJABS_KODE
                        LEFT JOIN (
                            SELECT *
                            FROM (
                                SELECT M.MST_PEGAWAI_MPG_KODE,
                                    N.RJJABF_NAMA,
                                    N.RJJABF_KODE
                                FROM TRANS_JAB_FUNGSIONAL_PEG M
                                INNER JOIN REF_JENIS_JAB_FUNGSIONAL N ON N.RJJABF_KODE = M.REF_JN_JB_FNG_RJJABF_KOD
                                WHERE M.TJFPEG_ISAKTIF = \'1\'
                                    AND N.RJJABF_ISAKTIF = \'1\'
                                )
                            ) JABFUN ON DTST.REF_JN_JB_FNG_RJJABF_KODE = JABFUN.RJJABF_KODE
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
                        LEFT JOIN (
                        SELECT * 
                        FROM (SELECT ROW_NUMBER() OVER(PARTITION BY A.MST_PEGAWAI_MPG_KODE ORDER BY A.MST_PEGAWAI_MPG_KODE DESC) AS IDX,
                                MST_PEGAWAI_MPG_KODE,
                                A.TJFPEG_ISAKTIF,
                                A.REF_JN_JB_FNG_RJJABF_KOD
                                FROM TRANS_JAB_FUNGSIONAL_PEG A) 
                        WHERE IDX = 1)
                            TJFP ON MP.MPG_KODE = TJFP.MST_PEGAWAI_MPG_KODE AND TJFP.TJFPEG_ISAKTIF = 1
                        LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON TJFP.REF_JN_JB_FNG_RJJABF_KOD = RJJF.RJJABF_KODE
                        LEFT JOIN (
                        SELECT * 
                        FROM (SELECT ROW_NUMBER() OVER(PARTITION BY B.MST_PEGAWAI_MPG_KODE ORDER BY B.MST_PEGAWAI_MPG_KODE DESC) AS IDX,
                                B.MST_PEGAWAI_MPG_KODE,
                                B.TJSPEG_ISAKTIF,
                                B.REF_JNS_JB_STR_RJJABS_KODE
                                FROM TRANS_JAB_STRUK_PEG B) 
                        WHERE IDX = 1)
                            TJS ON MP.MPG_KODE = TJS.MST_PEGAWAI_MPG_KODE AND TJS.TJSPEG_ISAKTIF = 1
                        LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJS ON TJS.REF_JNS_JB_STR_RJJABS_KODE = RJS.RJJABS_KODE
                        WHERE
                                MP.MPG_ISAKTIF = \'1\'
                                AND TST.TST_ID = \'' . $trIdSuratTugas . '\'
                 AND NVL(DTST.DTTP_STATUS_UBAH, \'0\') NOT IN (\'2\', \'1\')
                        ORDER BY NVL(RJS.RJJABS_KODE, MP.MPG_NAMA) ASC)';
                        // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $qry = $this->db->query($sql);

        return $qry;
    }

    public function dbGetDataPegawaiSuratTugasAllStatusPeg($trIdSuratTugas, $tipe, $params = '') {
        $addWhere = '';
        $or = '';
        if (!empty($params['kodePegawai'])) {
            $kodePegawai = $params['kodePegawai'];
            $addWhere .= "AND DTST.MST_PEG_MPG_KODE = '$kodePegawai'";
        }

        if($tipe == '2'){
            $or = ' OR MP.MPG_KODE = DTST.MST_PEGAWAI_MPG_KODE_REAL';
        }

        $sql = 'SELECT DISTINCT * FROM (
                    SELECT CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL = DTST.MST_PEG_MPG_KODE THEN MP.MPG_KODE ELSE MP2.MPG_KODE END AS "DT_RowId"
                    ,CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL = DTST.MST_PEG_MPG_KODE THEN MP.MPG_KODE ELSE MP2.MPG_KODE END AS "kode_pegawai"
                    ,CASE WHEN TO_CHAR(TUPU.TUPU_TGL_MULAI, \'YYYY\') < 2020 THEN 8 ELSE NVL(DTST.DTTP_JML_JAM_PELATIHAN, CASE WHEN TST.TST_TGL_SELESAI_SURAT_TUGAS IS NULL OR TST.TST_TGL_ORDER_SURAT_TUGAS IS NULL THEN 0 ELSE ROUND(GREATEST((TO_DATE(TST.TST_TGL_SELESAI_SURAT_TUGAS, \'DD/MM/YYYY\') - TO_DATE(TST.TST_INSERTDATE, \'DD/MM/YYYY\')), 1), 0) * 8 END) END "jamPelatihan"
                    ,CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL = DTST.MST_PEG_MPG_KODE THEN MP.MPG_NIP ELSE MP2.MPG_NIP END AS "nip"
                    ,CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL = DTST.MST_PEG_MPG_KODE THEN MP.MPG_HANDKEY ELSE MP2.MPG_HANDKEY END AS "handkey"
                    ,CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL = DTST.MST_PEG_MPG_KODE THEN LTRIM(MP2.MPG_GELAR_DEPAN||\' \'||INITCAP(MP2.MPG_NAMA)||\' \'||MP2.MPG_GELAR_BELAKANG, \' \') ELSE LTRIM(MP.MPG_GELAR_DEPAN||\' \'||INITCAP(MP.MPG_NAMA)||\' \'||MP.MPG_GELAR_BELAKANG, \' \') END AS "nama"
                    ,CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL != DTST.MST_PEG_MPG_KODE THEN LTRIM(MP2.MPG_GELAR_DEPAN||\' \'||INITCAP(MP2.MPG_NAMA)||\' \'||MP2.MPG_GELAR_BELAKANG, \' \') ELSE LTRIM(MP.MPG_GELAR_DEPAN||\' \'||INITCAP(MP.MPG_NAMA)||\' \'||MP.MPG_GELAR_BELAKANG, \' \') END AS "pengganti"
                    ,INITCAP(CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL = DTST.MST_PEG_MPG_KODE THEN MP2.MPG_TMP_LAHIR ELSE MP.MPG_TMP_LAHIR  END) AS "tempat_lahir"
                    ,INITCAP(CASE WHEN DTST.MST_PEGAWAI_MPG_KODE_REAL = DTST.MST_PEG_MPG_KODE THEN MP2.MPG_ALAMAT ELSE MP.MPG_ALAMAT  END) AS "alamat"
                    ,MSU_NAMA as "satuan_kerja"
                    ,CASE WHEN MSU.MSU_JENIS_UNIT IN (1,2,4) THEN JABSTRUK.RJJABS_NAMA WHEN MSU.MSU_JENIS_UNIT IN (3,5) THEN JABFUN.RJJABF_NAMA ELSE RJKTK_NAMA END AS "jenis_tenaga_kerja"
                    ,RGPG_NAMA as "golongan_pegawai"
                    ,CASE WHEN RJJF.RJJABF_NAMA IS NOT NULL THEN RJJF.RJJABF_NAMA ELSE RJS.RJJABS_NAMA END AS "jabatan"
                    ,TST_ID as "tr_id_surat_tugas"
                    ,TUPU.TUPU_ID as "tr_id_pelatihan"
                    ,RJS.RJJABS_KODE AS "kodejabatan"
                    ,TST.REF_PROPINSI_RPR_KODE "kode_propinsi"
                    ,TST.TST_PERIHAL "perihal_surat_tugas"
                    ,DTST.TRANS_ABS_PEG_TABPEG_ID "tr_id_absensi"
                    ,DTST.DTTP_ID "tr_id_det_surat_tugas"
                    ,NVL(DTST.DTTP_FILE_SERTIFIKAT, 0) "sertipikat"
                    ,INITCAP(TO_CHAR(NVL(DTST.DTTP_TGL_SELESAI, TST.TST_TGL_AKHIR_UND), \'DD MONTH YYYY\', \'nls_date_language = INDONESIAN\')) "tanggalPerubahan"
                    ,INITCAP(TO_CHAR(TST.TST_TGL_AKHIR_UND, \'DD MONTH YYYY\', \'nls_date_language = INDONESIAN\')) "tanggalAkhirAsli"
                    ,TBPP.TBPP_STATUS_SPJ "status_spj"
                        FROM DET_TRANS_SURAT_TUGAS_PEG DTST
                        JOIN TRANS_SURAT_TUGAS TST ON DTST.TRANS_SURAT_TUGAS_TST_ID = TST.TST_ID
                        LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = DTST.MST_PEG_MPG_KODE '.$or.'
                        LEFT JOIN MST_PEGAWAI MP2 ON MP2.MPG_KODE = DTST.MST_PEGAWAI_MPG_KODE_REAL 
                        JOIN (
                            SELECT * FROM (
                                    SELECT  ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) AS IDX_PEG 
                                            , SUB_TUP.MST_PEGAWAI_MPG_KODE
                                            , SUB_TUP.MST_UNIT_MSU_KODE
                                            ,SUB_TUP.TUP_TGL_SKMULAI
                                            ,SUB_TUP.TUP_TGL_SKAKHIR
                                            ,SUB_TUP.TUP_ISAKTIF
                                    FROM TRANS_UNIT_PEGAWAI SUB_TUP 
                                    --WHERE SUB_TUP.TUP_ISAKTIF = \'1\'
                                    )
                            --WHERE IDX_PEG = 1
                        ) TUP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE AND (TST.TST_TGL_SURAT_TUGAS >= TUP.TUP_TGL_SKMULAI AND ((TUP.TUP_TGL_SKAKHIR IS NULL AND TUP.TUP_ISAKTIF = 1)OR TST.TST_TGL_SURAT_TUGAS <= TUP.TUP_TGL_SKAKHIR))
                        JOIN MST_UNIT MSU ON TUP.MST_UNIT_MSU_KODE = MSU.MSU_KODE
                        LEFT JOIN TRANS_BIAYA_PELATIHAN_PEG TBPP ON TBPP.DET_TR_SRT_TGS_PEG_DTTP_ID = DTST.DTTP_ID
                        LEFT JOIN (
                            SELECT *
                            FROM (
                                SELECT K.MST_PEGAWAI_MPG_KODE,
                                    L.RJJABS_NAMA,
                                    L.RJJABS_KODE
                                FROM TRANS_JAB_STRUK_PEG K
                                INNER JOIN REF_JENIS_JAB_STRUKTURAL L ON L.RJJABS_KODE = K.REF_JNS_JB_STR_RJJABS_KODE
                                WHERE K.TJSPEG_ISAKTIF = \'1\'
                                )
                            ) JABSTRUK ON DTST.REF_JNS_JAB_STRUK_RJJABS_KODE = JABSTRUK.RJJABS_KODE
                        LEFT JOIN (
                            SELECT *
                            FROM (
                                SELECT M.MST_PEGAWAI_MPG_KODE,
                                    N.RJJABF_NAMA,
                                    N.RJJABF_KODE
                                FROM TRANS_JAB_FUNGSIONAL_PEG M
                                INNER JOIN REF_JENIS_JAB_FUNGSIONAL N ON N.RJJABF_KODE = M.REF_JN_JB_FNG_RJJABF_KOD
                                WHERE M.TJFPEG_ISAKTIF = \'1\'
                                    AND N.RJJABF_ISAKTIF = \'1\'
                                )
                            ) JABFUN ON DTST.REF_JN_JB_FNG_RJJABF_KODE = JABFUN.RJJABF_KODE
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
                        LEFT JOIN (
                        SELECT * 
                        FROM (SELECT ROW_NUMBER() OVER(PARTITION BY A.MST_PEGAWAI_MPG_KODE ORDER BY A.MST_PEGAWAI_MPG_KODE DESC) AS IDX,
                                MST_PEGAWAI_MPG_KODE,
                                A.TJFPEG_ISAKTIF,
                                A.REF_JN_JB_FNG_RJJABF_KOD
                                FROM TRANS_JAB_FUNGSIONAL_PEG A) 
                        WHERE IDX = 1)
                            TJFP ON MP.MPG_KODE = TJFP.MST_PEGAWAI_MPG_KODE AND TJFP.TJFPEG_ISAKTIF = 1
                        LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON TJFP.REF_JN_JB_FNG_RJJABF_KOD = RJJF.RJJABF_KODE
                        LEFT JOIN (
                        SELECT * 
                        FROM (SELECT ROW_NUMBER() OVER(PARTITION BY B.MST_PEGAWAI_MPG_KODE ORDER BY B.MST_PEGAWAI_MPG_KODE DESC) AS IDX,
                                B.MST_PEGAWAI_MPG_KODE,
                                B.TJSPEG_ISAKTIF,
                                B.REF_JNS_JB_STR_RJJABS_KODE
                                FROM TRANS_JAB_STRUK_PEG B) 
                        WHERE IDX = 1)
                            TJS ON MP.MPG_KODE = TJS.MST_PEGAWAI_MPG_KODE AND TJS.TJSPEG_ISAKTIF = 1
                        LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJS ON TJS.REF_JNS_JB_STR_RJJABS_KODE = RJS.RJJABS_KODE
                        WHERE
                                --MP.MPG_ISAKTIF = \'1\'
                                --AND 
                                TST.TST_ID = \'' . $trIdSuratTugas . '\'
                 AND NVL(DTST.DTTP_STATUS_UBAH, \'0\') NOT IN (\'2\', \'1\')
                        ORDER BY NVL(RJS.RJJABS_KODE, MP.MPG_NAMA) ASC)';
                        // echo '<pre>';var_dump($sql);echo '</pre>';die();
        $qry = $this->db->query($sql);

        return $qry;
    }

    public function dbSavePegawaiSuratTugas($trIdSuratTugasPegawai, $dataPegawai) {

        $this->db->trans_begin();
        $userId = $this->session->userdata('userid');

        foreach ($dataPegawai as $row => $value) {
            $isStatus = '0';

            if (isset($value['IS_EDIT1'])) {
                $isStatus = '1';
            }

            if (isset($value['IS_EDIT2'])) {
                $isStatus = '2';
            }

            $arrParams = array(
                'transIdSuratTugas' => $trIdSuratTugasPegawai
            );
            $dataSuratTugas = $this->dbGetDataSuratTugasByParams($arrParams);

            $trIdAbsensi = '';
            if ($dataSuratTugas->num_rows() > 0) {
                $rowSuratTugas = $dataSuratTugas->row();

                $tglAwal = $rowSuratTugas->TGL_AWAL_UNDANGAN;
                $tglAkhir = $rowSuratTugas->TGL_AKHIR_UNDANGAN;
                $rekamKehadiran = $rowSuratTugas->rekamKehadiran;
                $kodePegawai = $value['kode_pegawai'];

                if (!$rekamKehadiran) {
                    $paramsInsertTransAbsensi = array(
                        'kodePegawai' => $kodePegawai,
                        'tanggalAwal' => $tglAwal,
                        'tanggalAkhir' => $tglAkhir,
                    );
                    $insertTransAbsensi = $this->dbInsertTransAbsensi($paramsInsertTransAbsensi);
                    $trIdAbsensi = $insertTransAbsensi['trId'];
                }
            }

            $trIdDet = $this->ora_get_sequence('SC_DET_TRANS_SURAT_TUGAS_PEG');
            $this->db->set('DTTP_ID', $trIdDet);
            $this->db->set('TRANS_SURAT_TUGAS_TST_ID', $trIdSuratTugasPegawai);
            $this->db->set('MST_PEG_MPG_KODE', $value['kode_pegawai']);
            $this->db->set('MST_PEGAWAI_MPG_KODE_REAL', $value['kode_pegawai']);
            $this->db->set('DTTP_STATUS_KEIKUTSERTAAN', $isStatus);
            $this->db->set('REF_JNS_JAB_STRUK_RJJABS_KODE', $value['JABSTRUK']);
            $this->db->set('REF_JN_JB_FNG_RJJABF_KODE', $value['JABFUNG']);
            $this->db->set('DTTP_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('DTTP_USERUPDATE', $userId);

            if ($trIdAbsensi) {
                $this->db->set('TRANS_ABS_PEG_TABPEG_ID', $trIdAbsensi);
            }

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

    public function dbSaveSelesai($trId) {

        $this->db->trans_begin();
        $userId = $this->session->userdata('userid');

        $this->db->set('TST_TGL_SELESAI_SURAT_TUGAS', 'SYSDATE', FALSE);
        $this->db->set('TST_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->set('TST_USERUPDATE', $userId);
        $this->db->where("TST_ID", $trId);
        $this->db->update('TRANS_SURAT_TUGAS');

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function dbDeletePegawaiSuratTugas($params = array()) {
        $idSuratTugas = $params['idSuratTugas'];
        $idPegawai = $params['idPegawai'];
        $idDetailSuratTugas = $params['idDetailSuratTugas'];

        $arrParamsSuratTugas = array(
            'transIdSuratTugas' => $idSuratTugas
        );
        $dataSuratTugas = $this->dbGetDataSuratTugasByParams($arrParamsSuratTugas);
        
        if (!$dataSuratTugas) {
            return FALSE;
        }

        $userId = $this->session->userdata('userid');
        $rowSuratTugas = $dataSuratTugas->row();
        $this->db->trans_begin();

        // cek rekam kehadiran. jika tidak perlu rekam kehadiran maka otomatis diinsert di trans_absensi_pegawai
        if ($rowSuratTugas->rekamKehadiran == '0') {
            // jika terdapat row di trans_absensi_pegawai, maka diset batal
            $this->db->query("
                UPDATE (
                    SELECT * FROM TRANS_ABSENSI_PEGAWAI TAP
                    WHERE TABPEG_ID = (
                        SELECT TRANS_ABS_PEG_TABPEG_ID 
                        FROM DET_TRANS_SURAT_TUGAS_PEG DTST 
                        WHERE DTST.DTTP_ID = '$idDetailSuratTugas'
                    )
                ) TAP
                SET TAP.TABPEG_ISBATAL = '1',
                    TAP.TABPEG_RALS_KODE = '99',
                    TAP.TABPEG_KET_BATAL = 'Batal/salah input tugas/pelatihan',
                    TAP.TABPEG_BATALDATE = SYSDATE,
                    TAP.TABPEG_USERBATAL = '$userId',
                    TAP.TABPEG_LASTUPDATE = SYSDATE,
                    TAP.TABPEG_USERUPDATE = '$userId'
            ");
        }

        // set batal/hapus DTTP_STATUS_UBAH = '2' DET_TRANS_SURAT_TUGAS_PEG

        $this->db->set('DTTP_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->set('DTTP_USERUPDATE', $userId);
        $this->db->set('DTTP_STATUS_UBAH', '2');
        $this->db->where('TRANS_SURAT_TUGAS_TST_ID', $idSuratTugas);
        $this->db->where('DTTP_ID', $idDetailSuratTugas);
        $this->db->where('MST_PEG_MPG_KODE', $idPegawai);
        $delete = $this->db->update('DET_TRANS_SURAT_TUGAS_PEG');

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function dbDeleteSuratTugas($params = array()) {
        $response = array(
            'status' => FALSE,
            'msg' => "Parameter yang dikirim tidak valid!"
        );

        $hiddenIdHapus = $params['hiddenIdHapus'];
        $keteranganBatal = $params['keteranganBatal'];
        $userId = $this->session->userdata('userid');
        $this->db->where('TST_ID', $hiddenIdHapus);

        $this->db->trans_begin();
        //batal transaksi absensi pegawai terkait

        $this->db->set('TST_IS_BATAL', '2');
        $this->db->set('TST_KETERANGAN_BATAL', $keteranganBatal);
        $this->db->where('TST_ID', $hiddenIdHapus);
        $this->db->update('TRANS_SURAT_TUGAS');

        // batal trans_absensi_pegawai
        $arrParamsSuratTugas = array(
            'transIdSuratTugas' => $hiddenIdHapus
        );
        $dataSuratTugas = $this->dbGetDataSuratTugasByParams($arrParamsSuratTugas);
        if ($dataSuratTugas->num_rows() > 0) {

            $rowSuratTugas = $dataSuratTugas->row();
            if ($rowSuratTugas->rekamKehadiran == '0') {
                // jika terdapat row di trans_absensi_pegawai, maka diset batal
                $this->db->query("
                    UPDATE (
                        SELECT * FROM TRANS_ABSENSI_PEGAWAI TAP
                        WHERE TABPEG_ID IN (
                            SELECT TRANS_ABS_PEG_TABPEG_ID 
                            FROM DET_TRANS_SURAT_TUGAS_PEG DTST 
                            WHERE DTST.TRANS_SURAT_TUGAS_TST_ID = '$hiddenIdHapus'
                        )
                    ) TAP
                    SET TAP.TABPEG_ISBATAL = '1',
                        TAP.TABPEG_RALS_KODE = '99',
                        TAP.TABPEG_KET_BATAL = 'Batal/salah input tugas/pelatihan',
                        TAP.TABPEG_BATALDATE = SYSDATE,
                        TAP.TABPEG_USERBATAL = '$userId',
                        TAP.TABPEG_LASTUPDATE = SYSDATE,
                        TAP.TABPEG_USERUPDATE = '$userId'
                ");
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $response['msg'] = "Terjadi kesalahan saat menghapus data pelatihan. Hubungi administrator IT untuk bantuan lebih lanjut.";
        } else {
            $this->db->trans_commit();
            $response['status'] = TRUE;
            $response['msg'] = "Data pelatihan berhasil dihapus.";
        }

        return $response;
    }

    public function dbGetUnitKa($kodeUnit) {
        $return = array(
            'NAMA_UNIT' => '',
            'NAMA_KA' => '',
            'NIP' => '',
            'JABATAN' => '',
            'PLT' => ''
        );

        $query = $this->db->query("SELECT (
            CASE 
            WHEN TRIM(C.MPG_GELAR_DEPAN) IS NOT NULL
            THEN TRIM(C.MPG_GELAR_DEPAN)
            ELSE ''
            END
            ) || ' ' || INITCAP(C.MPG_NAMA) || (
            CASE 
            WHEN TRIM(C.MPG_GELAR_BELAKANG) IS NOT NULL
            THEN ', ' || TRIM(C.MPG_GELAR_BELAKANG)
            ELSE ''
            END
            ) AS NAMA_KA
        , C.MPG_NIP AS NIP
        , CASE WHEN B.TJSPEG_IS_PLT = '1' THEN 'Plt ' || MSU_NAMA ELSE MSU_NAMA END AS NAMA_UNIT
        , B.TJSPEG_IS_PLT AS PLT
        , CASE WHEN B.TJSPEG_IS_PLT = '1' THEN 'Plt ' || D.RJJABS_NAMA ELSE D.RJJABS_NAMA END AS JABATAN
        FROM MST_UNIT A
        INNER JOIN TRANS_JAB_STRUK_PEG B ON B.MST_UNIT_MSU_KODE = A.MSU_KODE
        AND B.TJSPEG_ISAKTIF = '1'
        INNER JOIN MST_PEGAWAI C ON C.MPG_KODE = B.MST_PEGAWAI_MPG_KODE
        INNER JOIN REF_JENIS_JAB_STRUKTURAL D ON D.RJJABS_KODE = B.REF_JNS_JB_STR_RJJABS_KODE
        WHERE MSU_KODE = '$kodeUnit'");

        if ($query->num_rows() > 0) {
            $return = $query->row_array();
        }

        return $return;
    }

    public function dbGetTembusanSuratTugas($trIdSuratTugas) {

        $query = $this->db->query('
                        SELECT  DTTS.MST_UNIT_MSU_KODE_TTD "unit_tembusan"
                                , MSU.MSU_NAMA "unit_tembusan_text"
                        FROM DET_TRANS_TEMBUSAN_SURAT DTTS
                        JOIN MST_UNIT MSU ON DTTS.MST_UNIT_MSU_KODE_TTD = MSU.MSU_KODE
                        WHERE 	LOWER(DTTS.DTTS_NAMA_TABLE) = \'trans_surat_tugas\'
                                        AND DTTS.DTTS_ID_REF = \'' . $trIdSuratTugas . '\'
                        ORDER BY DTTS.DTTS_URUTAN ASC
                    ');

        return $query;
    }

    public function dbSimpanTembusanSuratTugas($trIdSuratTugas, $arrSatker) {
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

    public function getDataPegawaiAktifByParams($postData) {
        $addWhere = "";
        if (!empty($postData)) {
            $radCariDataPegawai = $postData['radCariDataPegawai'];
            $nama = !empty($postData['namaCariDataPegawai']) ? $postData['namaCariDataPegawai'] : '';
            $nip = !empty($postData['nipCariDataPegawai']) ? $postData['nipCariDataPegawai'] : '';
            $satker = !empty($postData['satkerCariDataPegawai']) ? $postData['satkerCariDataPegawai'] : '';

            $hiddenTrIdSuratTugas = !empty($postData['hiddenTrIdSuratTugas']) ? $postData['hiddenTrIdSuratTugas'] : '';
            $hiddenTrIdPelatihan = !empty($postData['hiddenTrIdPelatihan']) ? $postData['hiddenTrIdPelatihan'] : '';

            if (!empty($postData['namaCariDataPegawai'])) {
                $addWhere .= " AND LOWER(MPG_NAMA) LIKE LOWER('%$nama%')";
            } else if (!empty($postData['nipCariDataPegawai'])) {
                $addWhere .= " AND MPG_NIP LIKE '%$nip%'";
            } else if (!empty($postData['satkerCariDataPegawai'])) {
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
                        , CASE WHEN MSU_JENIS_UNIT IN (1,2,4) THEN RJJABS_NAMA WHEN MSU_JENIS_UNIT IN (3,5) THEN RJJABF_NAMA ELSE RJKTK_NAMA END AS "jenis_tenaga_kerja"
                        , CASE WHEN MSU_JENIS_UNIT IN (1,2,4) THEN RJJABS_KODE ELSE NULL END AS JABSTRUK
                        , CASE WHEN MSU_JENIS_UNIT IN (3, 5) THEN RJJABF_KODE ELSE NULL END AS JABFUNG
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
                        AND NVL(DTST.DTTP_STATUS_UBAH, \'0\') NOT IN (\'2\' , \'1\')
                                        )
                ) TMP_MP
                JOIN MST_PEGAWAI MP ON TMP_MP.MPG_KODE = MP.MPG_KODE
                JOIN TRANS_UNIT_PEGAWAI TUP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE
                JOIN MST_UNIT MSU ON TUP.MST_UNIT_MSU_KODE = MSU.MSU_KODE
                LEFT JOIN (
                    SELECT * FROM
                    (SELECT
                    K.MST_PEGAWAI_MPG_KODE,
                    L.RJJABS_NAMA,
                    L.RJJABS_KODE
                    FROM TRANS_JAB_STRUK_PEG K
                    INNER JOIN REF_JENIS_JAB_STRUKTURAL L ON L.RJJABS_KODE = K.REF_JNS_JB_STR_RJJABS_KODE
                    WHERE K.TJSPEG_ISAKTIF = \'1\'
                    )) JABSTRUK ON MP.MPG_KODE = JABSTRUK.MST_PEGAWAI_MPG_KODE
                LEFT JOIN (
                    SELECT * FROM
                    (SELECT
                        M.MST_PEGAWAI_MPG_KODE,
                        N.RJJABF_NAMA,
                        N.RJJABF_KODE
                    FROM TRANS_JAB_FUNGSIONAL_PEG M
                    INNER JOIN REF_JENIS_JAB_FUNGSIONAL N ON N.RJJABF_KODE = M.REF_JN_JB_FNG_RJJABF_KOD
                    WHERE M.TJFPEG_ISAKTIF =\'1\'
                        AND N.RJJABF_ISAKTIF =\'1\'
                    )) JABFUN ON MP.MPG_KODE = JABFUN.MST_PEGAWAI_MPG_KODE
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

    public function getDataPegawaiAktifBySPJ($postData) {
        $hiddenTrIdSuratTugas = !empty($postData['hiddenTrIdSuratTugas']) ? $postData['hiddenTrIdSuratTugas'] : '';
        $addWhere = "";
        $sql = '
            SELECT
                    MP.MPG_KODE as "DT_RowId"
                    , MP.MPG_KODE as "kode_pegawai"
                    , MP.MPG_NIP as "nip"
                    , MP.MPG_HANDKEY as "handkey"
                    , CASE WHEN MP.MPG_GELAR_DEPAN IS NOT NULL THEN MP.MPG_GELAR_DEPAN ELSE \'\' END
                            || INITCAP(MP.MPG_NAMA) ||
                        CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN \', \' || MP.MPG_GELAR_BELAKANG ELSE \'\' END
                            as "nama"
                    , INITCAP(MP.MPG_TMP_LAHIR) as "tempat_lahir"
                    , INITCAP(MP.MPG_ALAMAT) as "alamat"
                    , CASE WHEN MP.MPG_TGL_LAHIR IS NOT NULL
                            THEN 
                                    TO_CHAR(MP.MPG_TGL_LAHIR, \'DD-MM-YYYY\') || \' / \'
                                        || TRUNC(MONTHS_BETWEEN(SYSDATE,MP.MPG_TGL_LAHIR)/12) || \' tahun \'|| TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MP.MPG_TGL_LAHIR),12)) || \' bulan \' 
                                        || TRUNC(SYSDATE-ADD_MONTHS(MP.MPG_TGL_LAHIR,TRUNC(MONTHS_BETWEEN(SYSDATE,MP.MPG_TGL_LAHIR)/12)*12+TRUNC(MOD(MONTHS_BETWEEN(SYSDATE,MP.MPG_TGL_LAHIR),12)))) || \' hari\' 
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
                    , CASE WHEN MP2.MPG_GELAR_DEPAN IS NOT NULL THEN MP2.MPG_GELAR_DEPAN ELSE \'\' END || INITCAP(MP2.MPG_NAMA) || CASE WHEN MP2.MPG_GELAR_BELAKANG IS NOT NULL THEN \', \' || MP2.MPG_GELAR_BELAKANG ELSE \'\' END as "pesertaPengganti"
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
            LEFT JOIN MST_PEGAWAI MP2 ON DTST.MST_PEGAWAI_MPG_KODE_REAL = MP2.MPG_KODE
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
            LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON DTST.REF_JN_JB_FNG_RJJABF_KODE = RJJF.RJJABF_KODE
            LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJS ON DTST.REF_JNS_JAB_STRUK_RJJABS_KODE = RJS.RJJABS_KODE
                                    WHERE
                    MP.MPG_ISAKTIF = \'1\'
                    AND TST.TST_ID = \'' . $hiddenTrIdSuratTugas . '\'
                    ' . $addWhere . '
                        -- AND TST.TST_IS_BATAL = 0
            ORDER BY NVL(RJS.RJJABS_KODE, MP.MPG_NAMA) ASC';
        $query = $this->db->query($sql);
        return $query;
    }

    public function getDataPegawaiPelatihanAktifByParams($postData) {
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

    function dbGetDataPelatihan($postData, $jenisSuratTugas) {
        $this->load->model('diklat_diklit/trans_pelatihan_pegawai_model');
        $addWhere = "";
        $addJoin = "";

        // $addWhere .= " AND ( TUPU_VERIF = '1' AND TUPU_TGL_BTL_VERIF IS NULL )";
        //$addWhere .= " AND ( TUPU_SETUJU = '1' AND TUPU_TGL_BTL_SETUJU IS NULL )";
        // $addWhere .= " AND NVL(TUPU_IS_BATAL_USULAN, 0) = 0 ";
        $addWhere .= " AND RJST.RJST_KODE = '$jenisSuratTugas'";
        $addJoin .= " LEFT JOIN REF_JENIS_SURAT_TUGAS RJST ON RJST.REF_JNS_KEG_PLTHAN_RJKP_KODE = RJKP.RJKP_KODE";

        if (isset($postData['chkNamaPelatihanSuratTugas'])) {
            $namaPelatihanFilter = str_replace('+', " ", $postData['namaPelatihanSuratTugas']);
            $addWhere .= " AND LOWER(TUPU.TUPU_NAMA_PELATIHAN) LIKE LOWER('%$namaPelatihanFilter%')";
        }

        if (isset($postData['chkTanggalPelatihanSuratTugas'])) {
            $tglAwalPelatihan = $postData['tanggalAwalPelatihanSuratTugas'];
            $tglAkhirPelatihan = $postData['tanggalAkhirPelatihanSuratTugas'];

            $addWhere .= 'AND (TRUNC(TUPU_TGL_MULAI) <= TO_DATE(\'' . $tglAkhirPelatihan . '\', \'DD-MM-YYYY\') AND TRUNC(TUPU_TGL_SELESAI) >= TO_DATE(\'' . $tglAwalPelatihan . '\', \'DD-MM-YYYY\'))';
        }

        $sql = $this->sqlGetAllDataUsulanPelatihan($addJoin);
        $sql .= $addWhere;

        $query = $this->db->query($sql);

        return $query;
    }

    function sqlGetAllDataUsulanPelatihan($addJoin) {
        $sql = '
                SELECT
                        TUPU_ID AS "DT_RowId"
                        , TO_CHAR(TUPU_TGL_MULAI, \'DD-MM-YYYY HH24:MI:SS\') as "tanggal_mulai"
                        , TO_CHAR(TUPU_TGL_SELESAI, \'DD-MM-YYYY HH24:MI:SS\') as "tanggal_selesai"
                        , TO_CHAR(TUPU_TGL_MULAI, \'DD-MM-YYYY\') as "tanggal_mulai_date"
                        , TO_CHAR(TUPU_TGL_MULAI, \'HH24:MI:SS\') as "tanggal_mulai_time"
                        , TO_CHAR(TUPU_TGL_SELESAI, \'DD-MM-YYYY\') as "tanggal_selesai_date"
                        , TO_CHAR(TUPU_TGL_SELESAI, \'HH24:MI:SS\') as "tanggal_selesai_time"
                        , INITCAP(LOWER(TUPU_NAMA_PELATIHAN)) as "nama_pelatihan"
                        , RJKP_KODE as "jenis_kegiatan_kode"
                        , INITCAP(LOWER(RJKP_NAMA)) as "jenis_kegiatan"
                        , RJDIK_KODE as "jenis_diklat_kode"
                        , INITCAP(LOWER(RJDIK_NAMA)) as "jenis_diklat"
                        ,INITCAP(CASE 
            WHEN TRUNC(TUPU.TUPU_TGL_SELESAI) - TRUNC(TUPU.TUPU_TGL_MULAI) > 0
                THEN (
                        CASE 
                            WHEN TO_CHAR(TUPU.TUPU_TGL_MULAI, \'MMYYYY\') = TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'MMYYYY\')
                                THEN TO_CHAR(TUPU.TUPU_TGL_MULAI, \'DD\') || \' - \' || TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'DD\') || \' \' || TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'MONTH YYYY\', \'NLS_DATE_LANGUAGE=INDONESIAN\')
                            WHEN TO_CHAR(TUPU.TUPU_TGL_MULAI, \'YYYY\') = TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'YYYY\')
                                THEN TO_CHAR(TUPU.TUPU_TGL_MULAI, \'DD MONTH\', \'NLS_DATE_LANGUAGE=INDONESIAN\') || \' - \' || TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'DD MONTH YYYY\', \'NLS_DATE_LANGUAGE=INDONESIAN\')
                            ELSE TO_CHAR(TUPU.TUPU_TGL_MULAI, \'DD MONTH YYYY\', \'NLS_DATE_LANGUAGE=INDONESIAN\') || \' - \' || TO_CHAR(TUPU.TUPU_TGL_SELESAI, \'DD MONTH YYYY\', \'NLS_DATE_LANGUAGE=INDONESIAN\')
                            END
                        )
            ELSE TO_CHAR(TUPU.TUPU_TGL_MULAI, \'DD MONTH YYYY\', \'NLS_DATE_LANGUAGE=INDONESIAN\')
            END) "tanggal_mulai_selesai_latih"
                        , NVL(
                              (
                                SELECT SUB_MBP.MBP_KODE FROM MST_BIDANG_PELATIHAN SUB_MBP
                                WHERE SUB_MBP.MBP_KODE = 
                                    (SELECT SUB2_MBP.MBP_PARENT
                                    FROM MST_BIDANG_PELATIHAN SUB2_MBP
                                    WHERE SUB2_MBP.MBP_KODE = MBP.MBP_KODE
                                    )
                              ),
                              (
                                SELECT SUB_MBP.MBP_KODE FROM MST_BIDANG_PELATIHAN SUB_MBP
                                WHERE SUB_MBP.MBP_KODE = MBP.MBP_KODE              
                              )
                          ) AS "bidang_pelatihan_kode"
                        , NVL(
                              (
                                SELECT SUB_MBP.MBP_NAMA FROM MST_BIDANG_PELATIHAN SUB_MBP
                                WHERE SUB_MBP.MBP_KODE = 
                                    (SELECT SUB2_MBP.MBP_PARENT
                                    FROM MST_BIDANG_PELATIHAN SUB2_MBP
                                    WHERE SUB2_MBP.MBP_KODE = MBP.MBP_KODE
                                    )
                              ),
                              (
                                SELECT SUB_MBP.MBP_NAMA FROM MST_BIDANG_PELATIHAN SUB_MBP
                                WHERE SUB_MBP.MBP_KODE = MBP.MBP_KODE              
                              )              

                          ) AS "bidang_pelatihan_nama"
                        , NVL((SELECT DISTINCT(SUB_MBP.MBP_KODE) FROM MST_BIDANG_PELATIHAN SUB_MBP WHERE SUB_MBP.MBP_PARENT IS NOT NULL AND SUB_MBP.MBP_STATUS = \'2\' AND SUB_MBP.MBP_KODE = MBP.MBP_KODE), \'-\') as "sub_bidang_pelatihan_kode"
                        , NVL(INITCAP(LOWER((SELECT DISTINCT(SUB_MBP.MBP_NAMA) FROM MST_BIDANG_PELATIHAN SUB_MBP WHERE SUB_MBP.MBP_PARENT IS NOT NULL AND SUB_MBP.MBP_STATUS = \'2\' AND SUB_MBP.MBP_KODE = MBP.MBP_KODE))), \'-\') as "sub_bidang_pelatihan_nama"
                        , CASE WHEN TUPU_SETUJU = \'1\' THEN \'true\' ELSE \'false\' END as "status_verif"
                        , TUPU_SETUJU as "status_setuju_sdm"
                        , TUPU.MST_UNIT_MSU_KODE as "satker_pengusul"
                        , TUPU.MST_KAT_PST_DIKLAT_MKPD_KODE as "kategori_peserta_kode"
                        , MKPD_NAMA as "kategori_peserta_nama"
                        , TUPU.TUPU_STATUS_PESERTA as "status_peserta_kode"
                        , CASE 
                              WHEN LOWER(TUPU.TUPU_STATUS_PESERTA) = \'1\' THEN \'Internal\'
                              WHEN LOWER(TUPU.TUPU_STATUS_PESERTA) = \'2\' THEN \'Eksternal\'
                              WHEN LOWER(TUPU.TUPU_STATUS_PESERTA) = \'a\' THEN \'All\'
                              ELSE
                                  \'\'
                          END as "status_peserta_nama"
                        , TUPU.TUPU_JUMLAH_PESERTA as "jumlah_peserta"
                        , INITCAP(LOWER(TUPU.TUPU_NAMA_PENYELENGGARA)) as "nama_penyelenggara"
                        , TO_CHAR(TUPU.TUPU_MASA_BERLAKU_USULAN, \'DD-MM-YYYY\') as "masa_berlaku_usulan"
                        , INITCAP(LOWER(TUPU.TUPU_URAIAN_PELATIHAN)) as "uraian_pelatihan"
                        , INITCAP(LOWER(TUPU.TUPU_LOKASI)) as "lokasi_pelatihan"
                        , TUPU.TUPU_JUMLAH_JAM as "jumlah_jam"
                        , TUPU_IS_SUMBER_DANA_LUAR as "jenis_sumber_dana_luar"
                        , INITCAP(LOWER(TUPU_NAMA_DONATUR)) as "sumber_dana_eksternal"
                        , TUPU.MST_SUMBER_DANA_MSD_NAMA as "sumber_dana_internal"
                        , TUPU_RAB as "rab"
                        , MSU_VERIF.MSU_KODE as "unit_verif_kode"
                        , MSU_VERIF.MSU_NAMA as "unit_verif_text"
                        , TUPU_IS_BATAL_USULAN "status_batal_usulan"
                        , TUPU.TUPU_TGL_BATAL "tgl_batal_usulan"
                        , TUPU.TUPU_USER_BATAL "user_batal_usulan"
                        , TUPU_KET_BATAL "keterangan_batal_usulan"
                FROM TRANS_USULAN_PELATIHAN_UNIT TUPU
                LEFT JOIN REF_JENIS_KEG_PELATIHAN RJKP ON TUPU.REF_JNS_KEG_PLTHAN_RJKP_KODE = RJKP.RJKP_KODE AND RJKP_ISAKTIF = \'1\'
                JOIN REF_JENIS_DIKLAT RJD ON TUPU.REF_JNS_DIKLAT_RJDIK_KODE = RJD.RJDIK_KODE AND RJDIK_ISAKTIF = \'1\'
                JOIN MST_BIDANG_PELATIHAN MBP ON TUPU.MST_BID_PLTHAN_MBP_KODE = MBP.MBP_KODE AND MBP_ISAKTIF = \'1\'
                LEFT JOIN MST_KAT_PST_DIKLAT MKPD ON TUPU.MST_KAT_PST_DIKLAT_MKPD_KODE = MKPD.MKPD_KODE AND MKPD_ISAKTIF = \'1\'
                JOIN MST_UNIT MSU ON TUPU.MST_UNIT_MSU_KODE = MSU.MSU_KODE AND MSU_ISAKTIF = \'1\'
                LEFT JOIN MST_UNIT MSU_VERIF ON (TUPU.MST_UNIT_MSU_KODE_VERIF = MSU_VERIF.MSU_KODE AND MSU_VERIF.MSU_ISAKTIF = \'1\')
                LEFT JOIN MST_UNIT MSU_SETUJU ON (TUPU.MST_UNIT_MSU_KODE_SETUJU = MSU_SETUJU.MSU_KODE AND MSU_SETUJU.MSU_ISAKTIF = \'1\')
                LEFT JOIN MST_SUMBER_DANA MSD ON TUPU.MST_SUMBER_DANA_MSD_NAMA = MSD.MSD_KODE
                ' . $addJoin . '
                WHERE TUPU_ID IS NOT NULL AND TUPU_STATUS_INPUT = \'1\'';

        return $sql;
    }

    public function dbGetDataPesertaPelatihan($params = array()) {
        $trIdPelatihanSuratTugas = $params['trIdPelatihanSuratTugas'];

        $sqlGetDataPesertaPelatihan = $this->db->query("
            SELECT 
                TPPU.MST_PEGAWAI_MPG_KODE KODE_PEGAWAI
                ,TO_CHAR(TUPU.TUPU_TGL_MULAI, 'DD-MM-YYYY') TGL_AWAL_PELATIHAN
                ,TO_CHAR(TUPU.TUPU_TGL_SELESAI, 'DD-MM-YYYY') TGL_AKHIR_PELATIHAN
                ,MP.MPG_NAMA NAMA_PEGAWAI
                ,DTST.DTTP_ID AS TR_ID_DET_SURAT_TUGAS
                ,DTST.TRANS_ABS_PEG_TABPEG_ID AS TABPEG_ID
            FROM TRANS_USULAN_PELATIHAN_UNIT TUPU
            JOIN TRANS_PESERTA_PELATIHAN_UNIT TPPU ON TPPU.TR_USUL_LTH_UNIT_TUPU_ID = TUPU.TUPU_ID
            JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPPU.MST_PEGAWAI_MPG_KODE
            LEFT JOIN TRANS_SURAT_TUGAS TST ON TST.TR_USUL_LTH_UNIT_TUPU_ID = TUPU.TUPU_ID 
                AND NVL(TST.TST_IS_BATAL, '0') = '0'
            LEFT JOIN DET_TRANS_SURAT_TUGAS_PEG DTST ON DTST.TRANS_SURAT_TUGAS_TST_ID = TST.TST_ID 
                AND DTST.MST_PEG_MPG_KODE = TPPU.MST_PEGAWAI_MPG_KODE
                AND NVL(DTST.DTTP_STATUS_UBAH, '0') NOT IN ('2', '1')
            WHERE TPPU.TR_USUL_LTH_UNIT_TUPU_ID = '$trIdPelatihanSuratTugas'
                AND NVL(TPPU.TPPU_IS_BATAL, '0') = '0'
	    ");

        return $sqlGetDataPesertaPelatihan;
    }

    public function dbGetPesertaSuratTugas($params = array()) {
        $idSuratTugas = $params['trIdSuratTugas'];

        $query = $this->db->query("
            SELECT
                TST.TST_ID AS TR_ID_SURAT_TUGAS
                ,DTST.DTTP_ID AS TR_ID_DET_SURAT_TUGAS
                ,TO_CHAR(TST.TST_TGL_AWAL_UND, 'DD-MM-YYYY') AS TGL_AWAL_UND
                ,TO_CHAR(TST.TST_TGL_AKHIR_UND, 'DD-MM-YYYY') AS TGL_AKHIR_UND
                ,DTST.TRANS_ABS_PEG_TABPEG_ID AS TABPEG_ID
                ,DTST.MST_PEG_MPG_KODE AS KODE_PEGAWAI
            FROM TRANS_SURAT_TUGAS TST
            JOIN DET_TRANS_SURAT_TUGAS_PEG DTST ON DTST.TRANS_SURAT_TUGAS_TST_ID = TST.TST_ID
            WHERE   DTST.TRANS_SURAT_TUGAS_TST_ID = '$idSuratTugas'
                AND NVL(DTST.DTTP_STATUS_UBAH, '0') NOT IN ('2', '1')
        ");

        return $query;
    }

    public function dbInsertTransAbsensi($params = array()) {
        $response = array(
            'trId' => ''
        );

        $tglAwal = $params['tanggalAwal'];
        $tglAkhir = $params['tanggalAkhir'];
        $kodePegawai = $params['kodePegawai'];
        $userId = $this->session->userdata('userid');

        $dataAbsen = $this->trans_status_shift_absensi_model->getDataAbsen($kodePegawai, $tglAwal, $tglAkhir);

        // if empty, insert data into TRANS_ABSENSI_PEGAWAI
        if ($dataAbsen->num_rows() == 0) {
            $trId = $this->ora_get_sequence('SC_TRANS_ABSENSI_PEGAWAI');

            $this->db->set('TABPEG_ID', $trId);
            $this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai);
            $this->db->set('REF_STATUS_ABSEN_RSA_KODE', RSA_DINAS_LUAR_KOTA);
            $this->db->set('TABPEG_ALASAN', 'PERJALANAN DINAS');

            $this->db->set('TABPEG_TGL_AWAL', "TO_DATE('$tglAwal', 'DD-MM-YYYY')", FALSE);
            $this->db->set('TABPEG_TGL_AKHIR', "TO_DATE('$tglAkhir', 'DD-MM-YYYY')", FALSE);
            $this->db->set('TPBYR_INSERTDATE', 'SYSDATE', FALSE);
            $this->db->set('TPBYR_USERINSERT', $userId);
            $this->db->set('TABPEG_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('TABPEG_USERUPDATE', $userId);
            // INSERT
            $this->db->insert('TRANS_ABSENSI_PEGAWAI');

        } else {
            $row = $dataAbsen->row();
            $trIdAbsen = $row->TABPEG_ID;

            $tglAwalExist = $row->TGLAWAL;
            $tglAkhirExist = $row->TGLAKHIR;

            //CEK TANGGAL BERPOTONGAN LEBIH BESAR RANGE-NYA DARI TGL BARU?
            // jika range tanggal lebih kecil dari existing, tidak perlu insert data
            if(strtotime($tglAwalExist) <= strtotime($tglAwal) && strtotime($tglAkhir) <= strtotime($tglAkhirExist)) {
                
                $response['trId'] = $trIdAbsen;
                return $response;

            }

            // set batas tanggal
            if(strtotime($tglAwalExist) <= strtotime($tglAwal)) {
                $tmpTglAwal = $tglAwalExist;
                $tmpTglAkhir = $tglAwal;
            } else {
                $tmpTglAwal = $tglAwal;
                $tmpTglAkhir = $tglAwalExist;
            }

            // set max tgl akhir
            if(strtotime($tglAkhirExist) <= strtotime($tglAkhir)) {
                $maxTglAkhir = $tglAkhir;
            } else {
                $maxTglAkhir = $tglAwalExist;
            }
            
            // update data existing tgl akhir adalah tgl awal dari data baru
            $this->db->set('TABPEG_TGL_AWAL', "TO_DATE('$tmpTglAwal', 'DD-MM-YYYY')", FALSE);
            $this->db->set('TABPEG_TGL_AKHIR', "TO_DATE('$tmpTglAkhir', 'DD-MM-YYYY')", FALSE);
            $this->db->where('TABPEG_ID', $trIdAbsen);
            $this->db->update('TRANS_ABSENSI_PEGAWAI');


            // insert data baru dengan tgl awal adalah tgl akhir+1 dari data baru
            $trId = $this->ora_get_sequence('SC_TRANS_ABSENSI_PEGAWAI');

            $this->db->set('TABPEG_ID', $trId);
            $this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai);
            $this->db->set('REF_STATUS_ABSEN_RSA_KODE', RSA_DINAS_LUAR_KOTA);
            $this->db->set('TABPEG_ALASAN', 'PERJALANAN DINAS');
            
            $this->db->set('TABPEG_TGL_AWAL', "TO_DATE('$tmpTglAkhir', 'DD-MM-YYYY')+1", FALSE);
            $this->db->set('TABPEG_TGL_AKHIR', "TO_DATE('$maxTglAkhir', 'DD-MM-YYYY')", FALSE);
            $this->db->set('TPBYR_INSERTDATE', 'SYSDATE', FALSE);
            $this->db->set('TPBYR_USERINSERT', $userId);
            $this->db->set('TABPEG_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('TABPEG_USERUPDATE', $userId);
            // INSERT
            $this->db->insert('TRANS_ABSENSI_PEGAWAI');


        }

        $response['trId'] = $trId;

        return $response;
    }

    public function changePeserta($params) {
        // print_r($params); die;
        $response = array(
            'status' => TRUE,
            'data' => array(),
            'msg' => ''
        );

        $this->db->trans_begin();

        // $this->db->set("MST_PEGAWAI_MPG_KODE_REAL ", $params['KODE_PEGAWAI_PENGGANTI']);
        // $this->db->set("MST_PEG_MPG_KODE", $params['KODE_PEGAWAI_DIGANTI']);
        $this->db->set('DTTP_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->set("DTTP_STATUS_UBAH", '1');
        $this->db->where("TRANS_SURAT_TUGAS_TST_ID", $params['ID_SURAT_TUGAS']);
        $this->db->where("MST_PEGAWAI_MPG_KODE_REAL", $params['KODE_PEGAWAI_DIGANTI']);
        $this->db->update("DET_TRANS_SURAT_TUGAS_PEG");

        if ($this->db->trans_status() === FALSE) {
            $response = array(
                'status' => False,
                'hiddenTrIdSuratTugasPegawai' => $params['ID_SURAT_TUGAS'],
                'msg' => 'Data Gagal Dirubah'
            );
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $response['hiddenTrIdSuratTugasPegawai'] = $params['ID_SURAT_TUGAS'];
            $response['msg'] = 'Data berhasil diubah.';
        }

        return $response;
    }

    public function insertDetTransSuratTugas($params = array()) {
        $response = array(
            'status' => TRUE,
            'data' => array(),
            'msg' => ''
        );
        $dttp_id = $this->ora_get_sequence('SC_DET_TRANS_SURAT_TUGAS_PEG');
        $query = $this->db->query("
            INSERT INTO DET_TRANS_SURAT_TUGAS_PEG (
                DTTP_ID
                ,TRANS_SURAT_TUGAS_TST_ID
                ,MST_PEG_MPG_KODE
                ,DTTP_LASTUPDATE
                ,DTTP_USERUPDATE
                ,MST_PEGAWAI_MPG_KODE_REAL
                ,DTTP_STATUS_UBAH
                ,REF_JNS_JAB_STRUK_RJJABS_KODE
                ,REF_JN_JB_FNG_RJJABF_KODE
                ,TRANS_ABS_PEG_TABPEG_ID
                ,DTTP_JML_JAM_PELATIHAN
                ,DTTP_FILE_SERTIFIKAT
                ,DTTP_STATUS_KEIKUTSERTAAN
                ,DTTP_IS_BEDA_TGL_SELESAI
                ,DTTP_TGL_SELESAI
                ,DTTP_ALASAN_PERUBAHAN
        )
        SELECT
        '".$dttp_id."'
        ,TRANS_SURAT_TUGAS_TST_ID
        ,".$params['KODE_PEGAWAI_DIGANTI']." 
        ,DTTP_LASTUPDATE
        ,DTTP_USERUPDATE
        ,'".$params['KODE_PEGAWAI_PENGGANTI']."'
        ,DTTP_STATUS_UBAH
        ,REF_JNS_JAB_STRUK_RJJABS_KODE
        ,REF_JN_JB_FNG_RJJABF_KODE
        ,TRANS_ABS_PEG_TABPEG_ID
        ,DTTP_JML_JAM_PELATIHAN
        ,DTTP_FILE_SERTIFIKAT
        ,DTTP_STATUS_KEIKUTSERTAAN
        ,DTTP_IS_BEDA_TGL_SELESAI
        ,DTTP_TGL_SELESAI
        ,DTTP_ALASAN_PERUBAHAN
        FROM DET_TRANS_SURAT_TUGAS_PEG
        WHERE TRANS_SURAT_TUGAS_TST_ID = ".$params['ID_SURAT_TUGAS']." AND MST_PEGAWAI_MPG_KODE_REAL = ".$params['KODE_PEGAWAI_DIGANTI']." 
        ");
        if ($this->db->trans_status() === FALSE) {
            $response = array(
                'status' => False,
                'hiddenTrIdSuratTugasPegawai' => $params['ID_SURAT_TUGAS'],
                'msg' => 'Data Gagal Dirubah'
            );
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $response['hiddenTrIdSuratTugasPegawai'] = $params['ID_SURAT_TUGAS'];
            $response['dttp_id'] = $dttp_id;
            $response['msg'] = 'Data berhasil diubah.';
        }
        return $response;
    }

    public function insertTransBiayaPelatihan($params = array()) {
        $response = array(
            'status' => TRUE,
            'data' => array(),
            'msg' => ''
        );
        $tbpp_id = $this->ora_get_sequence('SC_TRANS_BIAYA_PELATIHAN');

        $query = $this->db->query("
            INSERT INTO TRANS_BIAYA_PELATIHAN_PEG (
                TBPP_ID
                ,TR_USUL_LTH_UNIT_TUPU_ID
                ,TR_PST_PLTH_UNIT_TPPU_ID
                ,REF_JNS_BIAYA_RJBP_KODE
                ,TBPP_NOMINAL_SPJ
                ,TBPP_STATUS_SPJ
                ,TBPP_NOMINAL_REALISASI_LPJ
                ,TBPP_TGL_TERIMA_SPJ
                ,TBPP_TGL_REALISASI_LPJ
                ,TBPP_INSERTDATE
                ,TBPP_USERINSERT
                ,TBPP_LASTUPDATE
                ,TBPP_USERUPDATE
                ,TBPP_IS_ALL
                ,TBPP_ID_GRUP
                ,TRANS_SURAT_TUGAS_TST_ID
                ,DET_TR_SRT_TGS_PEG_DTTP_ID
                ,TBPP_JENIS_PEMBIAYAAN
                ,TBPP_NOMINAL_USULAN_SPJ
                ,TBPP_IS_VERIF_USULAN
                ,TBPP_TGL_VERIF_USULAN
                ,TBPP_KETERANGAN
                ,TBPP_KELENGKAPAN_LPJ
                ,TBPP_SUMBER_BIAYA
                ,TBPP_IS_BATAL_VERIF_LPJ
                ,TBPP_TGL_BATAL_VERIF_LPJ
                ,TBPP_USER_BATAL_VERIF_LPJ
                ,TBPP_KET_BATAL_VERIF_LPJ
                ,TBPP_STATUS_USULAN_BIAYA
                ,TBPP_QTY_PER_JENIS_BIAYA
                ,TBPP_NOMINAL_PER_JENIS_BIAYA
                ,TBPP_TOTAL_PENYESUAIAN
                ,TBPP_KET_PENYESUAIAN
                ,TBPP_JENIS_SATUAN
                ,TBPP_QTY_REAL_PER_JENIS_BIAYA
                ,TBPP_NOMINAL_REAL_JENIS_BIAYA
                ,TBPP_NOMINAL_BAYAR_TAHAP
                ,TBPP_TGL_BAYAR_TAHAP
                ,TBPP_JENIS_TAHAP_BAYAR
                ,TBPP_IS_BAYAR_KEU
                ,TBPP_TGL_BAYAR_KEU
                ,TBPP_USER_BAYAR_KEU
                ,TBPP_USER_BAYAR_TAHAP
                ,TBPP_IS_FINAL
                ,TBPP_TGL_FINAL
                ,TBPP_USER_FINAL
                ,TBPP_STATUS_ASAL_BIAYA
                ,TBPP_IS_DITANGGUHKAN
                ,TBPP_TGL_DITANGGUHKAN
                ,TBPP_USER_DITANGGUHKAN
                )
            SELECT
            '".$tbpp_id."'
            ,TR_USUL_LTH_UNIT_TUPU_ID
            ,TR_PST_PLTH_UNIT_TPPU_ID
            ,REF_JNS_BIAYA_RJBP_KODE
            ,'0'
            ,TBPP_STATUS_SPJ
            ,TBPP_NOMINAL_REALISASI_LPJ
            ,TBPP_TGL_TERIMA_SPJ
            ,TBPP_TGL_REALISASI_LPJ
            ,SYSDATE
            ,TBPP_USERINSERT
            ,SYSDATE
            ,TBPP_USERUPDATE
            ,TBPP_IS_ALL
            ,TBPP_ID_GRUP
            ,'".$params['ID_SURAT_TUGAS']."'
            ,'".$params['pengganti_dttp_id']."'
            ,TBPP_JENIS_PEMBIAYAAN
            ,'0'
            ,TBPP_IS_VERIF_USULAN
            ,TBPP_TGL_VERIF_USULAN
            ,TBPP_KETERANGAN
            ,TBPP_KELENGKAPAN_LPJ
            ,TBPP_SUMBER_BIAYA
            ,TBPP_IS_BATAL_VERIF_LPJ
            ,TBPP_TGL_BATAL_VERIF_LPJ
            ,TBPP_USER_BATAL_VERIF_LPJ
            ,TBPP_KET_BATAL_VERIF_LPJ
            ,TBPP_STATUS_USULAN_BIAYA
            ,TBPP_QTY_PER_JENIS_BIAYA
            ,TBPP_NOMINAL_PER_JENIS_BIAYA
            ,TBPP_TOTAL_PENYESUAIAN
            ,TBPP_KET_PENYESUAIAN
            ,TBPP_JENIS_SATUAN
            ,TBPP_QTY_REAL_PER_JENIS_BIAYA
            ,TBPP_NOMINAL_REAL_JENIS_BIAYA
            ,TBPP_NOMINAL_BAYAR_TAHAP
            ,TBPP_TGL_BAYAR_TAHAP
            ,TBPP_JENIS_TAHAP_BAYAR
            ,TBPP_IS_BAYAR_KEU
            ,TBPP_TGL_BAYAR_KEU
            ,TBPP_USER_BAYAR_KEU
            ,TBPP_USER_BAYAR_TAHAP
            ,TBPP_IS_FINAL
            ,TBPP_TGL_FINAL
            ,TBPP_USER_FINAL
            ,TBPP_STATUS_ASAL_BIAYA
            ,TBPP_IS_DITANGGUHKAN
            ,TBPP_TGL_DITANGGUHKAN
            ,TBPP_USER_DITANGGUHKAN
            FROM TRANS_BIAYA_PELATIHAN_PEG
            WHERE TRANS_SURAT_TUGAS_TST_ID = '".$params['ID_SURAT_TUGAS']."'
            AND DET_TR_SRT_TGS_PEG_DTTP_ID = '".$params['diganti_dttp_id']."'
            AND TBPP_ID = '".$params['tbpp_id_lama']."'
        ");
        if ($this->db->trans_status() === FALSE) {
            $response = array(
                'status' => False,
                'hiddenTrIdSuratTugasPegawai' => $params['ID_SURAT_TUGAS'],
                'msg' => 'Data Gagal Dirubah'
            );
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $response['hiddenTrIdSuratTugasPegawai'] = $params['ID_SURAT_TUGAS'];
            $response['tbpp_id'] = $tbpp_id;
            $response['msg'] = 'Data berhasil diubah.';
        }
        return $response;
    }

    public function dbGetPesertaMauDiganti($params = array()) {
        $query = $this->db->query("
            SELECT DTTP_ID id
            FROM DET_TRANS_SURAT_TUGAS_PEG
            WHERE TRANS_SURAT_TUGAS_TST_ID = '".$params['ID_SURAT_TUGAS']."'
            AND  MST_PEGAWAI_MPG_KODE_REAL  = '".$params['KODE_PEGAWAI_DIGANTI']."'
            ");
        return $query->row_array();
    }

    public function dbGetDataPembayaran($params = array()) {
        $idDetailSuratTugas = $params['idDetailSuratTugas'];
        $query = $this->db->query("
            SELECT 
            C.MPG_NAMA,
            D.RJBP_NAMA,
            B.DTTP_STATUS_UBAH AS STATUS_UBAH_PEG,
            B.DTTP_LASTUPDATE AS PEG_UPDATE,
            A.TBPP_TGL_BAYAR_TAHAP AS TGL_BAYAR_TAHAP,
            A.TBPP_LASTUPDATE AS UPDATE_BIAYA,
            A.TBPP_TGL_REALISASI_LPJ AS TGL_REALISASI,
            MU.MU_NAMALENGKAP,
            A.*
            FROM TRANS_BIAYA_PELATIHAN_PEG A
            LEFT JOIN DET_TRANS_SURAT_TUGAS_PEG B ON B.DTTP_ID = A.DET_TR_SRT_TGS_PEG_DTTP_ID
            LEFT JOIN MST_PEGAWAI C ON C.MPG_KODE = B.MST_PEGAWAI_MPG_KODE_REAL
            LEFT JOIN REF_JENIS_BIAYA_PELATIHAN D ON D.RJBP_KODE = A.REF_JNS_BIAYA_RJBP_KODE
            LEFT JOIN MST_USER MU ON MU.MU_USERID = B.DTTP_USERUPDATE 
            WHERE B.DTTP_ID = $idDetailSuratTugas
            ORDER BY C.MPG_NAMA ASC, RJBP_KODE ASC");
        return $query->result_array();
    }

    public function dbGetDataPembayaran2($params = array()) {
        $query = $this->db->query("SELECT * FROM TRANS_BIAYA_PELATIHAN_PEG A
            LEFT JOIN DET_TRANS_SURAT_TUGAS_PEG B ON B.DTTP_ID = A.DET_TR_SRT_TGS_PEG_DTTP_ID
            LEFT JOIN MST_PEGAWAI C ON C.MPG_KODE = B.MST_PEGAWAI_MPG_KODE_REAL
            LEFT JOIN REF_JENIS_BIAYA_PELATIHAN D ON D.RJBP_KODE = A.REF_JNS_BIAYA_RJBP_KODE
            LEFT JOIN MST_USER MU ON MU.MU_USERID = B.DTTP_USERUPDATE  WHERE B.TRANS_SURAT_TUGAS_TST_ID = ".$params['ID_SURAT_TUGAS']." AND B.MST_PEGAWAI_MPG_KODE_REAL = ".$params['KODE_PEGAWAI_DIGANTI']." ");
        return $query->result_array();
    }
}

/*
 * End of file trans_surat_tugas_model.php 
 * Location: /application/modules/sdm/models/
 */