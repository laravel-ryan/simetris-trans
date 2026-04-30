<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class Trans_verif_pelatihan_persatker_model extends MY_Model {

        public function __construct() {
                parent::__construct();
                $this->load->helper('application_helper');

                $this->db = $this->load->database('sdm', true);
        }

        public function dbGetDataUsulanPelatihan($postData) {

                $addWhere = '';
                if (!empty($postData['jenisKegiatanPelatihanFilter'])) {
                        $jenisKegiatanPelatihanFilter = $postData['jenisKegiatanPelatihanFilter'];
                        $addWhere .= " AND TUPU.REF_JNS_KEG_PLTHAN_RJKP_KODE = '$jenisKegiatanPelatihanFilter'";
                }
                if (!empty($postData['jenisPelatihanFilter'])) {
                        $jenisPelatihanFilter = $postData['jenisPelatihanFilter'];
                        $addWhere .= " AND TUPU.REF_JNS_DIKLAT_RJDIK_KODE = '$jenisPelatihanFilter'";
                }
                if (!empty($postData['namaPelatihanFilter'])) {
                        $namaPelatihanFilter = $postData['namaPelatihanFilter'];
                        $addWhere .= " AND LOWER(TUPU.TUPU_NAMA_PELATIHAN) LIKE  LOWER('%$namaPelatihanFilter%')";
                }
                if (!empty($postData['subBidangPelatihanFilter'])) {
                        $subBidangPelatihanFilter = $postData['subBidangPelatihanFilter'];
                        $addWhere .= " AND TUPU.MST_BID_PLTHAN_MBP_KODE = '$subBidangPelatihanFilter'";
                }

                $tglAwalPelatihan = $postData['tanggalAwalFilter'];
                $tglAkhirPelatihan = $postData['tanggalAkhirFilter'];

                
                $addWhere .= "AND (TRUNC(TUPU_TGL_MULAI) <= TO_DATE('$tglAkhirPelatihan', 'DD-MM-YYYY') AND TRUNC(TUPU_TGL_SELESAI) >= TO_DATE('$tglAwalPelatihan', 'DD-MM-YYYY'))";
                
                $sql = $this->sqlGetAllDataUsulanPelatihan($addWhere);
                
                $qry = $this->db->query($sql);

                return $qry;
        }

        function dbGetDataUsulanPelatihanByTransId($transId) {
                $sql = $this->sqlGetAllDataUsulanPelatihan();
                $sql .= 'AND TUPU_ID = \'' . $transId . '\'';

                $qry = $this->db->query($sql);

                return $qry;
        }

        function sqlGetAllDataUsulanPelatihan($addWhere) {
                
                $isAdmin = $this->session->userdata('isadmin');
                if(!$isAdmin) {
                        $sessionUnitSatkerUser = $this->session->userdata('unit_satker_user');
                        
                        $addWhere .= "AND '#' || '$sessionUnitSatkerUser' || '#' LIKE '%#' || TUP.MST_UNIT_MSU_KODE || '#%'";
                }
            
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
                                , NVL(
                                      (
                                        SELECT SUB_MBP.MBP_KODE FROM MST_BIDANG_PELATIHAN SUB_MBP
                                        WHERE SUB_MBP.MBP_KODE = 
                                            (SELECT SUB2_MBP.MBP_PARENT
                                            FROM MST_BIDANG_PELATIHAN SUB2_MBP
                                            WHERE SUB2_MBP.MBP_KODE      = MBP.MBP_KODE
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
                                            WHERE SUB2_MBP.MBP_KODE      = MBP.MBP_KODE
                                            )
                                      ),
                                      (
                                        SELECT SUB_MBP.MBP_NAMA FROM MST_BIDANG_PELATIHAN SUB_MBP
                                        WHERE SUB_MBP.MBP_KODE = MBP.MBP_KODE              
                                      )              

                                  ) AS "bidang_pelatihan_nama"
                                , NVL((SELECT DISTINCT(SUB_MBP.MBP_KODE) FROM MST_BIDANG_PELATIHAN SUB_MBP WHERE SUB_MBP.MBP_PARENT IS NOT NULL AND SUB_MBP.MBP_STATUS = \'2\' AND SUB_MBP.MBP_KODE = MBP.MBP_KODE), \'-\') as "sub_bidang_pelatihan_kode"
                                , NVL(INITCAP(LOWER((SELECT DISTINCT(SUB_MBP.MBP_NAMA) FROM MST_BIDANG_PELATIHAN SUB_MBP WHERE SUB_MBP.MBP_PARENT IS NOT NULL AND SUB_MBP.MBP_STATUS = \'2\' AND SUB_MBP.MBP_KODE = MBP.MBP_KODE))), \'-\') as "sub_bidang_pelatihan_nama"
                                , CASE WHEN TUPU_VERIF = \'1\' THEN \'true\' ELSE \'false\' END as "status_verif"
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
                        FROM TRANS_USULAN_PELATIHAN_UNIT TUPU
                        JOIN TRANS_PESERTA_PELATIHAN_UNIT TPPU ON TPPU.TR_USUL_LTH_UNIT_TUPU_ID = TUPU.TUPU_ID 
                        JOIN TRANS_UNIT_PEGAWAI TUP ON TPPU.MST_PEGAWAI_MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE AND TUP.TUP_ISAKTIF = \'1\' 
                        JOIN REF_JENIS_KEG_PELATIHAN RJKP ON TUPU.REF_JNS_KEG_PLTHAN_RJKP_KODE = RJKP.RJKP_KODE AND RJKP_ISAKTIF = \'1\'
                        JOIN REF_JENIS_DIKLAT RJD ON TUPU.REF_JNS_DIKLAT_RJDIK_KODE = RJD.RJDIK_KODE AND RJDIK_ISAKTIF = \'1\'
                        JOIN MST_BIDANG_PELATIHAN MBP ON TUPU.MST_BID_PLTHAN_MBP_KODE = MBP.MBP_KODE AND MBP_ISAKTIF = \'1\'
                        JOIN MST_KAT_PST_DIKLAT MKPD ON TUPU.MST_KAT_PST_DIKLAT_MKPD_KODE = MKPD.MKPD_KODE AND MKPD_ISAKTIF = \'1\'
                        JOIN MST_UNIT MSU ON TUPU.MST_UNIT_MSU_KODE = MSU.MSU_KODE AND MSU_ISAKTIF = \'1\'
                        LEFT JOIN MST_UNIT MSU_VERIF ON (TUPU.MST_UNIT_MSU_KODE_VERIF = MSU_VERIF.MSU_KODE AND MSU_VERIF.MSU_ISAKTIF = \'1\')
                        LEFT JOIN MST_UNIT MSU_SETUJU ON (TUPU.MST_UNIT_MSU_KODE_SETUJU = MSU_SETUJU.MSU_KODE AND MSU_SETUJU.MSU_ISAKTIF = \'1\')
                        LEFT JOIN MST_SUMBER_DANA MSD ON TUPU.MST_SUMBER_DANA_MSD_NAMA = MSD.MSD_KODE
                        WHERE
                                TUPU_ID IS NOT NULL 
                                ' . $addWhere . '
                                
                        GROUP BY    TUPU_ID
                                    , TUPU_TGL_MULAI
                                    , TUPU_TGL_SELESAI
                                    , TUPU_NAMA_PELATIHAN
                                    , RJKP_KODE
                                    , RJKP_NAMA
                                    , RJDIK_KODE
                                    , RJDIK_NAMA
                                    , MBP_KODE
                                    , MBP_NAMA
                                    , TUPU_VERIF
                                    , TUPU.MST_UNIT_MSU_KODE
                                    , TUPU.MST_KAT_PST_DIKLAT_MKPD_KODE
                                    , MKPD_NAMA
                                    , TUPU.TUPU_STATUS_PESERTA
                                    , TUPU.TUPU_JUMLAH_PESERTA
                                    , TUPU.TUPU_NAMA_PENYELENGGARA
                                    , TUPU.TUPU_MASA_BERLAKU_USULAN
                                    , TUPU.TUPU_URAIAN_PELATIHAN
                                    , TUPU.TUPU_LOKASI
                                    , TUPU.TUPU_JUMLAH_JAM
                                    , TUPU.TUPU_IS_SUMBER_DANA_LUAR
                                    , TUPU_NAMA_DONATUR
                                    , TUPU.MST_SUMBER_DANA_MSD_NAMA
                                    , TUPU.TUPU_RAB
                                    
                        ORDER BY TUPU_ID DESC
                        ';

                return $sql;
        }
        
        public function dbToggleStatusVerifPeserta($postData) {
                $this->db->trans_begin();
                $trIdPeserta = $postData['trIdPeserta'];
                
                $statusVerifPeserta = $postData['statusVerifPeserta'];
                
                $userId = $this->session->userdata('userid');
                

                        $this->db->set('TPPU_VERIF', $statusVerifPeserta);
                        if ($statusVerifPeserta) {
                                $this->db->set('TPPU_TGL_VERIF', 'SYSDATE', FALSE);
                                $this->db->set('TPPU_USER_VERIF', $userId);
                        } else {
                                $ketBatalVerifPeserta = $postData['ketBatalVerifPeserta'];
                                
                                $this->db->set('TPPU_TGL_BTL_VERIF', 'SYSDATE', FALSE);
                                $this->db->set('TPPU_USER_BTL_VERIF', $userId);
                                $this->db->set('TPPU_KET_BATAL_VERIF', $ketBatalVerifPeserta);
                        }

                        $this->db->where('TPPU_ID', $trIdPeserta);
                        
                        $this->db->update('TRANS_PESERTA_PELATIHAN_UNIT');

                if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        return FALSE;
                } else {
                        $this->db->trans_commit();
                        return TRUE;
                }
        }
        
        public function dbBatalIkut($postData) {
                $this->db->trans_begin();
                $trIdPeserta = $postData['hiddenTrIdPesertaBatalIkut'];
                $ketBatalIkut= $postData['keteranganBatalIkut'];
                $userId = $this->session->userdata('userid');

                $this->db->set('TPPU_IS_BATAL', '1');
                $this->db->set('TPPU_TGL_BATAL', 'SYSDATE', FALSE);
                $this->db->set('TPPU_USER_BATAL', $userId);
                $this->db->set('TPPU_KET_BATAL', $ketBatalIkut);

                $this->db->where('TPPU_ID', $trIdPeserta);

                $this->db->update('TRANS_PESERTA_PELATIHAN_UNIT');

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

                        $hiddenTrIdPelatihan = !empty($postData['hiddenTrIdPelatihan']) ? $postData['hiddenTrIdPelatihan'] : '';

                        if ($radCariDataPegawai == 'nama') {
                                $addWhere .= " AND LOWER(MPG_NAMA) LIKE LOWER('%$nama%')";
                        } else if ($radCariDataPegawai == 'nip') {
                                $addWhere .= " AND MPG_NIP = '$nip'";
                        } 
                        
                        $isAdmin = $this->session->userdata('isadmin');
                        if(!$isAdmin) {
                                $sessionUnitSatkerUser = $this->session->userdata('unit_satker_user');

                                $addWhere .= "AND '#' || '$sessionUnitSatkerUser' || '#' LIKE '%#' || TUP.MST_UNIT_MSU_KODE || '#%'";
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
                                                        SELECT TPPU.MST_PEGAWAI_MPG_KODE
                                                        FROM TRANS_PESERTA_PELATIHAN_UNIT TPPU
                                                        WHERE
                                                                TR_USUL_LTH_UNIT_TUPU_ID = \'' . $hiddenTrIdPelatihan . '\'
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

        public function dbTambahPeserta($postData) {
            $this->db->trans_begin();
            
            
            $trIdPelatihan = $postData['trIdPelatihan'];
            $dataPegawai = $postData['dataPegawai'];
            
            foreach ($dataPegawai as $row) {
                        $userId = $this->session->userdata('userid');


                        $this->db->set('TR_USUL_LTH_UNIT_TUPU_ID', $trIdPelatihan);
                        $this->db->set('MST_ANGG_PLTH_MAP_KODE', NULL);
                        $this->db->set('MST_PEGAWAI_MPG_KODE', $row['kode_pegawai']);
                        $this->db->set('TPPU_VERIF', '1');
                        $this->db->set('TPPU_LASTUPDATE', 'SYSDATE', FALSE);
                        $this->db->set('TPPU_USERUPDATE', $userId);

                        $id = $this->ora_get_sequence('SC_TRANS_PESERTA_PELATIHAN');

                        $this->db->set('TPPU_ID', $id);
                        $this->db->set('TPPU_JENIS_ANGGOTA', '1');
                        $this->db->set('TPPU_INSERTDATE', 'SYSDATE', FALSE);
                        $this->db->set('TPPU_USERINSERT', $userId);

                        $this->db->insert('TRANS_PESERTA_PELATIHAN_UNIT');
            }

                if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        return FALSE;
                } else {
                        $this->db->trans_commit();
                        return TRUE;
                }
        }

}

/*
 * End of file trans_verif_pelatihan_persatker.php
 * Location: /application/modules/diklat_diklit/models/
 */