<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class Trans_approval_pelatihan_model extends MY_Model {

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

                $sql = $this->sqlGetAllDataUsulanPelatihan();
                $sql .= 'AND (TRUNC(TUPU_TGL_MULAI) <= TO_DATE(\'' . $tglAkhirPelatihan . '\', \'DD-MM-YYYY\') AND TRUNC(TUPU_TGL_SELESAI) >= TO_DATE(\'' . $tglAwalPelatihan . '\', \'DD-MM-YYYY\'))
                                ' . $addWhere . '
                        ORDER BY TUPU_ID DESC
                ';

                $qry = $this->db->query($sql);

                return $qry;
        }

        function dbGetDataUsulanPelatihanByTransId($transId) {
                $sql = $this->sqlGetAllDataUsulanPelatihan();
                $sql .= 'AND TUPU_ID = \'' . $transId . '\'';

                $qry = $this->db->query($sql);

                return $qry;
        }

        function sqlGetAllDataUsulanPelatihan() {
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
                                , TUPU_SETUJU as "status_setuju"
                                , TUPU_TGL_SETUJU as "tanggal_setuju"
                                , TUPU_USER_SETUJU as "user_setuju"
                                , TUPU_TGL_BTL_SETUJU as "tanggal_batal_setuju"
                                , TUPU_USER_BTL_SETUJU as "user_batal_setuju"
                                , TUPU_KET_BATAL_SETUJU as "keterangan_batal_setuju"
                        FROM TRANS_USULAN_PELATIHAN_UNIT TUPU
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
                                
                        ';

                return $sql;
        }

        public function dbGetDataPesertaPelatihan($postData) {

                $hiddenTrIdPelatihan = $postData['hiddenTrIdPelatihan'];
               
                $isAdmin = $this->session->userdata('isadmin');
                $unitSatkerUser = $this->session->userdata('unit_satker_user');

                $addWhere = '';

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
                                , TPPU.MST_PEGAWAI_MPG_KODE_REAL as "realisasi_peserta_kode"
                                , CASE WHEN MP_REAL.MPG_GELAR_DEPAN IS NOT NULL THEN MP_REAL.MPG_GELAR_DEPAN ELSE \'\' END
                                        || INITCAP(MP_REAL.MPG_NAMA) ||
                                  CASE WHEN MP_REAL.MPG_GELAR_BELAKANG IS NOT NULL THEN \', \' || MP_REAL.MPG_GELAR_BELAKANG ELSE \'\' END
                                        as "realisasi_peserta_nama"
                                , TPPU_ID as "tr_id"
                                , (
                                    CASE WHEN ' . $isAdmin . ' != \'1\' THEN
                                        CASE WHEN \'#\' || \''. $unitSatkerUser .'\' || \'#\' LIKE \'%#\' || TUP.MST_UNIT_MSU_KODE || \'#%\' THEN 1 ELSE 0 END 
                                    ELSE 1
                                    END
                                  ) as "allow_update"
                        FROM MST_PEGAWAI MP
                        JOIN TRANS_PESERTA_PELATIHAN_UNIT TPPU ON MP.MPG_KODE = TPPU.MST_PEGAWAI_MPG_KODE
                        JOIN TRANS_USULAN_PELATIHAN_UNIT TUPU ON TPPU.TR_USUL_LTH_UNIT_TUPU_ID = TUPU.TUPU_ID
                        JOIN (
                                SELECT MAX(SUB_TUP.TUP_ID) TUP_ID
                                        , SUB_TUP.MST_PEGAWAI_MPG_KODE
                                FROM TRANS_UNIT_PEGAWAI SUB_TUP
                                WHERE SUB_TUP.TUP_ISAKTIF = \'1\'
                                GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE
                        ) TUP_MAX ON MP.MPG_KODE = TUP_MAX.MST_PEGAWAI_MPG_KODE
                        JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.TUP_ID = TUP_MAX.TUP_ID
                        JOIN MST_UNIT MSU ON TUP.MST_UNIT_MSU_KODE = MSU.MSU_KODE
                        LEFT JOIN (
                                        SELECT  SUB_TKJ.MST_PEG_MPG_KODE
                                                , REF_JNS_TNGKRJ_RJKTK_KODE
                                                , RJKJ.RJKTK_NAMA
                                        FROM TRANS_KETENAGAKERJAAN SUB_TKJ
                                        JOIN REF_JENIS_KETENAGAKERJAAN RJKJ ON SUB_TKJ.REF_JNS_TNGKRJ_RJKTK_KODE = RJKJ.RJKTK_KODE
                                        WHERE   TKTK_ISAKTIF = \'1\'
                                                AND SUB_TKJ.TKTK_ID = (
                                                        SELECT MAX(INNER_TKJ.TKTK_ID) FROM TRANS_KETENAGAKERJAAN INNER_TKJ WHERE INNER_TKJ.MST_PEG_MPG_KODE = SUB_TKJ.MST_PEG_MPG_KODE AND INNER_TKJ.TKTK_ISAKTIF = \'1\'
                                                )
                                ) TKJ ON MP.MPG_KODE = TKJ.MST_PEG_MPG_KODE
                        LEFT JOIN (
                                        SELECT  SUB_TGP.MST_PEGAWAI_MPG_KODE
                                                , REF_GOLONGAN_PEGAWAI_RGPG_KODE
                                                , RGP.RGPG_NAMA
                                        FROM TRANS_GOLONGAN_PEGAWAI SUB_TGP
                                        JOIN REF_GOLONGAN_PEGAWAI RGP ON SUB_TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE = RGP.RGPG_KODE
                                        WHERE   SUB_TGP.TGP_ID = (
                                                        SELECT MAX(TGP_ID) FROM TRANS_GOLONGAN_PEGAWAI INNER_TGP WHERE INNER_TGP.MST_PEGAWAI_MPG_KODE = SUB_TGP.MST_PEGAWAI_MPG_KODE AND INNER_TGP.TGP_ISAKTIF = \'1\'
                                                )
                                ) TGP ON MP.MPG_KODE = TGP.MST_PEGAWAI_MPG_KODE
                        LEFT JOIN MST_PEGAWAI MP_REAL ON TPPU.MST_PEGAWAI_MPG_KODE_REAL = MP_REAL.MPG_KODE
                        WHERE
                                MP.MPG_ISAKTIF = \'1\'
                                AND TUP.TUP_ISAKTIF = \'1\'
                                AND TUPU_ID = \'' . $hiddenTrIdPelatihan . '\'
                                AND NVL(TPPU_IS_BATAL, \'0\') = \'0\'
                                ' . $addWhere . '
                        ORDER BY LOWER(MP.MPG_NAMA) ASC
                ';

                $qry = $this->db->query($sql);

                return $qry;
        }

        public function dbGetSumberDana() {

                $query = $this->db->query("
                                SELECT
                                    MSD_KODE AS KODE,
                                    MSD_NAMA AS NAMA,
                                    MSD_KODE||' ~ '||MSD_NAMA AS KODE_NAMA
                                FROM MST_SUMBER_DANA 
                                WHERE MSD_ISAKTIF = '1'
                                ORDER BY MSD_NAMA
                        ");

                if ($query->num_rows() > 0) {
                        return $query;
                } else {
                        return FALSE;
                }
        }

        public function dbGetSubBidangByParent($kodeParent) {

                $query = $this->db->query("
                                SELECT
                                    MBP_KODE AS KODE,
                                    MBP_NAMA AS NAMA
                                FROM MST_BIDANG_PELATIHAN MBP
                                WHERE   MBP_ISAKTIF = '1'
                                        AND MBP_PARENT = '$kodeParent'
                                ORDER BY MBP_NAMA
                        ");

                if ($query->num_rows() > 0) {
                        return $query;
                } else {
                        return FALSE;
                }
        }

        public function dbGetDataDropdownKategoriPesertaDiklat() {
                $this->db->select('MKPD_KODE AS KODE');
                $this->db->select('MKPD_NAMA AS NAMA');
                $this->db->from('MST_KAT_PST_DIKLAT');
                $this->db->where("MKPD_ISAKTIF", "1");
                $this->db->order_by('MKPD_NAMA', 'ASC');
                $qry = $this->db->get();

                return $qry;
        }

        public function dbGetDataDropdownJenisBiaya() {
                $this->db->select('RJBP_KODE AS KODE');
                $this->db->select('RJBP_NAMA AS NAMA');
                $this->db->from('REF_JENIS_BIAYA_PELATIHAN');
                $this->db->where("RJBP_ISAKTIF", "1");
                $this->db->order_by('RJBP_NAMA', 'ASC');
                $qry = $this->db->get();

                return $qry;
        }
        
        public function dbGetDataDropdownJenisDokumenPelatihan($param) {
            $clause = array();
            $where = "";

            if (isset($param['is_aktif'])) {
                $clause[] = " NVL(RJDP.RJDP_ISAKTIF, 0) = '" . $param['is_aktif'] . "' ";
            }

            if (!empty($param['kode'])) {
                $clause[] = " LOWER(RJDP.RJDP_KODE) LIKE LOWER('%" . $param['kode'] . "%') ";
            }

            if (!empty($param['nama'])) {
                $clause[] = " LOWER(RJDP.RJDP_NAMA) LIKE LOWER('%" . $param['nama'] . "%') ";
            }

            if (!empty($param['nama_parent'])) {
                $clause[] = " LOWER(RJDPP.RJDP_NAMA) LIKE LOWER('%" . $param['nama_parent'] . "%') ";
            }

            if (!empty($param['kode_nama'])) {
                $clause[] = " (LOWER(RJDP.RJDP_KODE) LIKE LOWER('%" . $param['kode_nama'] . "%') OR LOWER(RJDP.RJDP_NAMA) LIKE LOWER('%" . $param['kode_nama'] . "%')) ";
            }

            if (!empty($param['exclude_kode'])) {
                $clause[] = " RJDP.RJDP_KODE <> '" . $param['exclude_kode'] . "' ";
            }

            if (count($clause) > 0) {
                $where .= " WHERE " . implode(" AND ", $clause);
            }

            $query = $this->db->query("
                SELECT RJDP.RJDP_KODE AS KODE_TRANSAKSI
                        ,RJDP.RJDP_KODE AS KODE
                        ,RJDP.RJDP_NAMA AS NAMA
                        ,RJDP.RJDP_KODE || ' ~ ' || RJDP.RJDP_NAMA AS KODE_NAMA
                        ,NVL(RJDP.RJDP_ISAKTIF, 0) AS IS_AKTIF
                        ,TO_CHAR(RJDP.RJDP_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS TGL_UPDATE
                        ,RJDP.RJDP_USERUPDATE AS USER_UPDATE
                        ,0 AS IS_UBAH
                        ,0 AS IS_INVALID
                FROM REF_JENIS_DOKUMEN_PELATIHAN RJDP
                " . $where . " 
                ORDER BY LOWER(RJDP.RJDP_NAMA) ASC
            ");

            if ($query->num_rows() > 0) {
                return $query;
            } else {
                return FALSE;
            }
        }        

        public function getSatkerUser() {
                $userId = $this->session->userdata('userid');
                
                $sql = "
                        SELECT
                                TUP.MST_UNIT_MSU_KODE AS MSU_KODE
                        FROM TRANS_UNIT_PEGAWAI TUP
                        JOIN MST_USER MU ON TUP.MST_PEGAWAI_MPG_KODE = MU.MST_PEG_MPG_KODE
                        WHERE
                                TUP.TUP_ISAKTIF = '1'
                                AND MU.MU_ISAKTIF = '1'
                                AND MU.MU_USERID = '$userId'
                ";

                $query = $this->db->query($sql);

                if ($query->num_rows() > 0) {
                        return $query->row()->MSU_KODE;
                } else {
                        return NULL;
                }
        }

        public function getDataPegawaiAktifByParams($postData) {
                $addWhere = "";
                if (!empty($postData)) {
                        $radCariDataPegawai = $postData['radCariDataPegawai'];
                        $nama = !empty($postData['namaCariDataPegawai']) ? $postData['namaCariDataPegawai'] : '';
                        $nip = !empty($postData['nipCariDataPegawai']) ? $postData['nipCariDataPegawai'] : '';
                        $satker = !empty($postData['satkerCariDataPegawai']) ? $postData['satkerCariDataPegawai'] : '';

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

        public function getDataPegawaiPelatihanAktifByParams($postData) {
                $nama = $postData['namaCariDataPegawai'];
                $addWhere = "AND LOWER(MP.MPG_NAMA) LIKE LOWER('%$nama%')";

                $addWhereTmpMp = '';
                if(!empty($postData['hiddenTrIdPelatihan'])) {
                    
                    $hiddenTrIdPelatihan = $postData['hiddenTrIdPelatihan'];
                    
                    $addWhereTmpMp .= "AND TR_USUL_LTH_UNIT_TUPU_ID = '$hiddenTrIdPelatihan'";
                }                
                
                $sql = '
                        SELECT
                                MP.MPG_KODE as "id"
                                , INITCAP(MPG_NAMA) || MP.MPG_NIP as "text"
                                , TMP_MP.TPPU_ID as "trans_peserta_id"
                        FROM MST_PEGAWAI MP 
                        JOIN (

                                SELECT  TPPU.MST_PEGAWAI_MPG_KODE AS MPG_KODE
                                        , TPPU.TPPU_ID
                                FROM TRANS_PESERTA_PELATIHAN_UNIT TPPU
                                WHERE   NVL(TPPU.TPPU_IS_BATAL, 0) = 0
                                        ' . $addWhereTmpMp . '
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

        public function dbGetDataBiayaPelatihan($postData) {
                $pelatihanId = $postData['hiddenTrIdPelatihanInputBiaya'];

                $sql = '
                        SELECT  RJBP.RJBP_NAMA AS "jenis_biaya"
                                , TBPP_NOMINAL_SPJ AS "nominal"
                                , TBPP_NOMINAL_REALISASI_LPJ AS "realisasi_spj"
                                , CASE 
                                        WHEN TBPP_STATUS_SPJ = \'1\' THEN
                                                \'SPJ Baru\'
                                        WHEN TBPP_STATUS_SPJ = \'2\' THEN
                                                \'Realisasi SPJ\'
                                        ELSE
                                                \'-\'
                                  END AS "status_spj"
                                , listagg(MP.MPG_NAMA, \';\') WITHIN GROUP (ORDER BY TBPP.TR_PST_PLTH_UNIT_TPPU_ID) "peserta_nama"
                        FROM TRANS_BIAYA_PELATIHAN_PEG TBPP
                        JOIN REF_JENIS_BIAYA_PELATIHAN RJBP ON TBPP.REF_JNS_BIAYA_RJBP_KODE = RJBP.RJBP_KODE AND RJBP.RJBP_ISAKTIF = \'1\'
                        JOIN TRANS_PESERTA_PELATIHAN_UNIT TPPU ON TBPP.TR_PST_PLTH_UNIT_TPPU_ID = TPPU.TPPU_ID AND NVL(TPPU.TPPU_IS_BATAL, 0) = 0
                        LEFT JOIN MST_PEGAWAI MP ON TPPU.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
                        WHERE TBPP.TR_USUL_LTH_UNIT_TUPU_ID = \'' . $pelatihanId . '\'
                        GROUP BY RJBP_NAMA, TBPP_NOMINAL_SPJ, TBPP_NOMINAL_REALISASI_LPJ, TBPP_STATUS_SPJ, TBPP_ID_GRUP
                ';

                $qry = $this->db->query($sql);

                return $qry;
        }
        
        function dbGetBiayaPelatihanByPesertaId($params) {
                $transIdPelatihan = $params['transIdPelatihan'];
                $transIdPeserta = $params['transIdPeserta'];
                
                $sql = '
                        SELECT  RJBP.RJBP_KODE "jenis_biaya_kode",
                                RJBP.RJBP_NAMA "jenis_biaya_nama",
                                TBPP_NOMINAL_SPJ "nominal_spj"
                        FROM    TRANS_BIAYA_PELATIHAN_PEG TBPP
                        JOIN    REF_JENIS_BIAYA_PELATIHAN RJBP ON TBPP.REF_JNS_BIAYA_RJBP_KODE = RJBP.RJBP_KODE
                        WHERE
                                TR_USUL_LTH_UNIT_TUPU_ID = \''.$transIdPelatihan.'\'
                                AND TR_PST_PLTH_UNIT_TPPU_ID = \'' . $transIdPeserta . '\'
                ';
                
                $query = $this->db->query($sql);
                
                return $query;
        }
        
        public function dbGetDataDokumenPelatihan($postData) {
                $pelatihanId = $postData['hiddenTrIdPelatihanInputDokumen'];

                $sql = '
                        SELECT  DTDP_ID "DT_RowId",
                                TR_USUL_LTH_UNIT_TUPU_ID "tr_id_pelatihan",
                                REF_JNS_DOK_PLTH_RJDP_KODE "jenis_dok_kode",
                                RJDP_NAMA "jenis_dok_nama",
                                DTDP_NO_DOKUMEN "no_dokumen",
                                DTDP_NAMA_DOKUMEN "nama_dokumen",
                                DTDP_LOKASI_FILE "lokasi_file"
                        FROM DET_TRANS_DOKUMEN_PELATIHAN DTDP
                        JOIN REF_JENIS_DOKUMEN_PELATIHAN RJDP ON DTDP.REF_JNS_DOK_PLTH_RJDP_KODE = RJDP.RJDP_KODE AND RJDP.RJDP_ISAKTIF = \'1\'
                        WHERE TR_USUL_LTH_UNIT_TUPU_ID = \'' . $pelatihanId . '\'
                        --GROUP BY TR_USUL_LTH_UNIT_TUPU_ID, REF_JNS_DOK_PLTH_RJDP_KODE, RJDP_NAMA, DTDP_NO_DOKUMEN, DTDP_NAMA_DOKUMEN, DTDP_LOKASI_FILE
                ';

                $query = $this->db->query($sql);

                return $query;
        }
        
        public function dbGetDataDokumenByTrId($postData) {
            $trIdDokumen = $postData['trIdDokumen'];
            
            $sql = '
                        SELECT  DTDP_ID "DT_RowId",
                                TR_USUL_LTH_UNIT_TUPU_ID "tr_id_pelatihan",
                                REF_JNS_DOK_PLTH_RJDP_KODE "jenis_dok_kode",
                                RJDP_NAMA "jenis_dok_nama",
                                DTDP_NO_DOKUMEN "no_dokumen",
                                DTDP_NAMA_DOKUMEN "nama_dokumen",
                                DTDP_LOKASI_FILE "lokasi_file"
                        FROM DET_TRANS_DOKUMEN_PELATIHAN DTDP
                        JOIN REF_JENIS_DOKUMEN_PELATIHAN RJDP ON DTDP.REF_JNS_DOK_PLTH_RJDP_KODE = RJDP.RJDP_KODE AND RJDP.RJDP_ISAKTIF = \'1\'
                        WHERE DTDP_ID = \'' . $trIdDokumen . '\'
            ';
            
            $query = $this->db->query($sql);
            
            return $query;
        }
        
        public function dbUpdateStatusSetujuPelatihan($params) {
            extract($params);
            
            $userId = $this->session->userdata('userid');
            
            // toggleType values: 0: No | 1: Yes
            $this->db->set("TUPU_SETUJU", "$toggleType");
            
            if($toggleType == '1') {
                $tglSetuju = 'SYSDATE';
                $userSetuju = $userId;
                $satkerUser = $this->getSatkerUser();
                
                $tglBatalSetuju = 'NULL';
                $userBatalSetuju = 'NULL';
                $keteranganBatalSetuju = 'NULL';
            } else {
                $tglSetuju = 'NULL';
                $userSetuju = 'NULL';
                $satkerUser = 'NULL';
                
                $tglBatalSetuju = 'SYSDATE';
                $userBatalSetuju = $userId;
                $keteranganBatalSetuju = "'$keteranganBatalSetuju'";
            }
            
            $this->db->set("TUPU_TGL_SETUJU", "$tglSetuju", FALSE);
            $this->db->set("TUPU_USER_SETUJU", $userId);
            $this->db->set('MST_UNIT_MSU_KODE_SETUJU', $satkerUser, FALSE);
            $this->db->set("TUPU_TGL_BTL_SETUJU", "$tglBatalSetuju", FALSE);
            $this->db->set("TUPU_USER_BTL_SETUJU", "$userBatalSetuju", FALSE);
            $this->db->set("TUPU_KET_BATAL_SETUJU", "$keteranganBatalSetuju", FALSE);


            $this->db->where("TUPU_ID", $trIdPelatihan);

            $qry = $this->db->update("TRANS_USULAN_PELATIHAN_UNIT");

            return $qry;
            
        }

}

/*
 * End of file trans_approval_pelatihan_model.php 
 * Location: /application/modules/sdm/models/
 */