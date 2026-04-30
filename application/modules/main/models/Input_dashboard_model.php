<?php defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Created 06/04/2021
 * Taufik Ardiansyah
 * 30/03/2023 : mulia menambah tab komplain
 */

class Input_dashboard_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->is_admin = $this->session->userdata('isadmin');
       // $this->db = $this->load->database('default', TRUE);
    }

    public function getFilePkptById($id, $jenis_file)
    {
        switch ($jenis_file) {
            case 'lhp':
                $this->db->select('TLPKPT_FILE_LHP');
                $this->db->where('TLPKPT_ID', $id);
                $query = $this->db->get('TRANS_LAPORAN_PKPT');
                $result = $query->row_array();
                if ($result) {
                    return $result['TLPKPT_FILE_LHP'];
                } else {
                    return array();
                }
                break;
            case 'tinjut_spi':
                $this->db->select('TLPKPT_FILE_SPI');
                $this->db->where('TLPKPT_ID', $id);
                $query = $this->db->get('TRANS_LAPORAN_PKPT');
                $result = $query->row_array();
                if ($result) {
                    return $result['TLPKPT_FILE_SPI'];
                } else {
                    return array();
                }
                break;
            case 'tinjut_pic':
                $this->db->select('TLPKPT_FILE_PIC_TL');
                $this->db->where('TLPKPT_ID', $id);
                $query = $this->db->get('TRANS_LAPORAN_PKPT');
                $result = $query->row_array();
                if ($result) {
                    return $result['TLPKPT_FILE_PIC_TL'];
                } else {
                    return array();
                }
                break;
            default:
                return false;
        }
    }

    public function get_data($param)
    {
        switch ($param['segment']) {
            case 'parkir':
                $this->db->select('LJPRS_ID');
                $this->db->select("TO_CHAR(LJPRS_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJPRS_JENIS_PARKIR');
                $this->db->select('LJPRS_JENIS_KENDARAAN');
                $this->db->select('LJPRS_JML_MASUK');
                $this->db->select('LJPRS_JML_KELUAR');
                $this->db->select('LJPRS_IS_VERIF');
                $this->db->select('LJPRS_USER_VERIF');
                $this->db->select("TO_CHAR(LJPRS_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_PARKIR_RS');
                $query = $this->db->get();
                return $query;

                break;
            case 'laundry':
                $this->db->select('LJTL_ID');
                $this->db->select("TO_CHAR(LJTL_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJTL_JML_PELANGGAN');
                $this->db->select('LJTL_JML_LOUNDRY');
                $this->db->select('LJTL_IS_VERIF');
                $this->db->select('LJTL_USER_VERIF');
                $this->db->select("TO_CHAR(LJTL_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_TRANSAKSI_LOUNDRY');
                $query = $this->db->get();
                return $query;

                break;
            case 'fotocopy':
                $this->db->select('LJTF_ID');
                $this->db->select("TO_CHAR(LJTF_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJTF_JML_LEMBAR');
                $this->db->select('LJTF_IS_VERIF');
                $this->db->select('LJTF_USER_VERIF');
                $this->db->select("TO_CHAR(LJTF_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_TRANSAKSI_FOTOKOPI');
                $query = $this->db->get();
                return $query;

                break;
            case 'ruang_tunggu':
                $this->db->select('LJRTP_ID');
                $this->db->select("TO_CHAR(LJRTP_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJRTP_JML_PENGGUNA');
                $this->db->select('LJRTP_IS_VERIF');
                $this->db->select('LJRTP_USER_VERIF');
                $this->db->select("TO_CHAR(LJRTP_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_RUANG_TUNGGU_PAS');
                $query = $this->db->get();
                return $query;

                break;
            case 'penghuni_ruang_tunggu':
                $this->db->select('LJPRP_ID');
                $this->db->select("TO_CHAR(LJPRP_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJPRP_JML_PENGHUNI');
                $this->db->select('LJPRP_IS_VERIF');
                $this->db->select('LJPRP_USER_VERIF');
                $this->db->select("TO_CHAR(LJPRP_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_PENGHUNI_RUANG_PAS');
                $query = $this->db->get();
                return $query;

                break;
            case 'limbah':
                $this->db->select('LJPL_ID');
                $this->db->select("TO_CHAR(LJPL_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJPL_JML_LIMBAH_CAIR');
                $this->db->select('LJPL_JML_LIMBAH_PADAT_DOMESTIK');
                $this->db->select('LJPL_JML_LIMBAH_PADAT_INFEKSIU');
                $this->db->select('LJPL_IS_VERIF');
                $this->db->select('LJPL_USER_VERIF');
                $this->db->select("TO_CHAR(LJPL_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_PENGOLAHAN_LIMBAH');
                $query = $this->db->get();
                return $query;

                break;
            case 'air':
                $this->db->select('LJPA_ID');
                $this->db->select("TO_CHAR(LJPA_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJPA_JML_PENGGUNAAN_AIR');
                $this->db->select('LJPA_JML_PENGGUNAAN_PDAM');
                $this->db->select('LJPA_JML_PENGGUNAAN_AIR_BOR');
                $this->db->select('LJPA_IS_VERIF');
                $this->db->select('LJPA_USER_VERIF');
                $this->db->select("TO_CHAR(LJPA_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_PENGGUNAAN_AIR');
                $query = $this->db->get();
                return $query;

                break;
            case 'tirto':
                $this->db->select('LJDTRS_ID');
                $this->db->select("TO_CHAR(LJDTRS_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJDTRS_JML_DISTRIBUSI');
                $this->db->select('LJDTRS_IS_VERIF');
                $this->db->select('LJDTRS_USER_VERIF');
                $this->db->select("TO_CHAR(LJDTRS_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_DISTRIBUSI_TIRTO_RS');
                $query = $this->db->get();
                return $query;

                break;
            case 'kunjungan_eksternal':
                $this->db->select('LJKE_ID');
                $this->db->select("TO_CHAR(LJKE_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJKE_JML_KUNJUNGAN');
                $this->db->select('LJKE_IS_VERIF');
                $this->db->select('LJKE_USER_VERIF');
                $this->db->select("TO_CHAR(LJKE_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_KUNJ_EKSTERNAL');
                $query = $this->db->get();
                return $query;

                break;
            case 'komplain':
                $this->db->select('TPPEL.TPPEL_ID AS ID');
                $this->db->select("TO_CHAR(TPPEL.TPPEL_TGL_PENGADUAN, 'DD-MM-YYYY') AS TGL", FALSE);
                $this->db->select("TPPEL.MST_UNIT_MSU_KODE AS UNIT_KODE");
                $this->db->select("MU.MSU_NAMA AS UNIT_TEXT");
                $this->db->select("TPPEL.MST_PEGAWAI_MPG_KODE_PIC AS NAMA_PIC");
                $this->db->select("TRIM(MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG) AS NAMA_PIC_TEXT", FALSE);
                $this->db->select("TPPEL.REF_JNS_MEDIA_PENGADU_RJMP_KD MEDIA_PENGADUAN");
                $this->db->select("RJMP.RJMP_NAMA AS MEDIA_PENGADUAN_TEXT");
                $this->db->select("TPPEL.REF_JNS_PENGADU_PLGN_RJPPAS_KD JENIS_PENGADUAN");
                $this->db->select("RJPPAS.RJPPAS_NAMA JENIS_PENGADUAN_TEXT");
                $this->db->select("TPPEL.TPPEL_URAIAN_PENGADUAN AS URAIAN_PENGADUAN");
                $this->db->select("TPPEL.TPPEL_LEVEL AS GRADING_PENGADUAN");
                $this->db->select("CASE 
                WHEN TPPEL.TPPEL_LEVEL = '1' THEN 'Merah'
                WHEN TPPEL.TPPEL_LEVEL = '2' THEN 'Kuning'
                WHEN TPPEL.TPPEL_LEVEL = '3' THEN 'Hijau' END AS GRADING_PENGADUAN_TEXT", FALSE);
                $this->db->select('TPPEL.TPPEL_STATUS AS STATUS_SELESAI_PENGADUAN');
                $this->db->select("CASE 
                WHEN TPPEL.TPPEL_STATUS = '1' THEN 'Selesai'
                WHEN TPPEL.TPPEL_STATUS = '2' THEN 'Belum Selesai' END AS STATUS_SELESAI_PENGADUAN_TEXT", FALSE);
                $this->db->select("TO_CHAR(TPPEL.TPPEL_TGL_SELESAI, 'DD-MM-YYYY') AS TGL_SELESAI_PENGADUAN", FALSE);
                $this->db->select('TPPEL.TPPEL_KET_SELESAI AS KETERANGAN_SELESAI_PENGADUAN');
                $this->db->select("TO_CHAR(TPPEL.TPPEL_INSERTDATE, 'DD-MM-YYYY') AS INSERTDATE", FALSE);
                $this->db->select('TPPEL.TPPEL_USERINSERT');
                $this->db->select('TPPEL.TPPEL_LASTUPDATE');
                $this->db->select('TPPEL.TPPEL_USERUPDATE');
                $this->db->select('TPPEL_STATUS_PENGADU AS STATUS_PENGADU');
                $this->db->select("CASE 
                WHEN TPPEL_STATUS_PENGADU = 1 THEN 'Pasien'
                WHEN TPPEL_STATUS_PENGADU = 2 THEN 'Pengunjung'
                WHEN TPPEL_STATUS_PENGADU = 3 THEN 'Lainnya'
                ELSE '-' 
                END
                AS STATUS_PENGADU_TEXT");
                $this->db->select('TPPEL_CARA_BAYAR AS CARA_BAYAR_KODE');
                $this->db->select("CASE 
                WHEN TPPEL_CARA_BAYAR = 1 THEN 'BPJS'
                WHEN TPPEL_CARA_BAYAR = 2 THEN 'Asuransi Non Bpjs'
                WHEN TPPEL_CARA_BAYAR = 3 THEN 'Umum' 
                ELSE '-' 
                END
                AS CARA_BAYAR_TEXT");
                $this->db->select('TPPEL_NAMA_PENGADU AS NAMA_PENGADU');
                $this->db->select('TPPEL_NO_HP AS NO_HP_PENGADU');
                $this->db->from('TRANS_PENGADUAN_PELANGGAN TPPEL');
                $this->db->join('REF_JENIS_MEDIA_PENGADUAN RJMP', 'RJMP.RJMP_KODE = TPPEL.REF_JNS_MEDIA_PENGADU_RJMP_KD', 'LEFT');
                $this->db->join('REF_JENIS_PENGADUAN_PELANGGAN RJPPAS', 'RJPPAS.RJPPAS_KODE = TPPEL.REF_JNS_PENGADU_PLGN_RJPPAS_KD', 'LEFT');
                $this->db->join('MST_UNIT MU', 'MU.MSU_KODE = TPPEL.MST_UNIT_MSU_KODE', 'LEFT');
                $this->db->join('MST_PEGAWAI MP', 'MP.MPG_KODE = TPPEL.MST_PEGAWAI_MPG_KODE_PIC', 'LEFT');
                $this->db->where('TPPEL_IS_BATAL !=', '1');
                $this->db->order_by('TPPEL.TPPEL_TGL_PENGADUAN DESC');
                $query = $this->db->get();
                return $query;

                break;
            case 'pkpt':

                $this->db->select('TRANS_LAPORAN_PKPT_TLPKPT_ID');
                $this->db->select("COUNT(TRANS_LAPORAN_PKPT_TLPKPT_ID) AS JML_REKOMENDASI");
                $this->db->from("TRANS_REKOMENDASI_LAP_PKPT TRLP");
                $this->db->group_by("TRANS_LAPORAN_PKPT_TLPKPT_ID");

                $subquery = $this->db->_compile_select();

                $this->db->_reset_select();

                $this->db->select('TRANS_LAPORAN_PKPT_TLPKPT_ID');
                $this->db->select("COUNT(TRANS_LAPORAN_PKPT_TLPKPT_ID) AS JML_REKOMENDASI");
                $this->db->from("TRANS_REKOMENDASI_LAP_PKPT TRLP");
                $this->db->where("TRLPKPT_STATUS_REKOMENDASI", '1');
                $this->db->group_by("TRANS_LAPORAN_PKPT_TLPKPT_ID");

                $subquery2 = $this->db->_compile_select();

                $this->db->_reset_select();


                $this->db->select('TLPKPT.TLPKPT_ID AS ID');
                $this->db->select('TLPKPT.TLPKPT_SUMBER_PKPT AS PKPT');
                $this->db->select("CASE 
                WHEN TLPKPT.TLPKPT_SUMBER_PKPT = '1' THEN 'BPK'
                WHEN TLPKPT.TLPKPT_SUMBER_PKPT = '2' THEN 'BPKP'
                WHEN TLPKPT.TLPKPT_SUMBER_PKPT = '3' THEN 'KAP'
                WHEN TLPKPT.TLPKPT_SUMBER_PKPT = '4' THEN 'ITJEN'
                WHEN TLPKPT.TLPKPT_SUMBER_PKPT = '5' THEN 'SPI'
                END AS PKPT_TEXT");
                $this->db->select("TO_CHAR(TLPKPT.TLPKPT_TANGGAL_TEMUAN, 'DD-MM-YYYY') AS TGL", FALSE);
                $this->db->select("TLPKPT.TLPKPT_KET_TEMUAN AS TEMUAN");
                $this->db->select("TLPKPT.MST_UNIT_MSU_KODE_PIC AS SATKER_PIC");
                $this->db->select("MU.MSU_NAMA AS SATKER_PIC_TEXT");
                $this->db->select("TLPKPT.TLPKPT_STATUS_TEMUAN AS STATUS_SELESAI");
                $this->db->select("CASE
                WHEN TLPKPT.TLPKPT_STATUS_TEMUAN = '1' THEN 'SELESAI'
                WHEN TLPKPT.TLPKPT_STATUS_TEMUAN = '2' THEN 'BELUM SELESAI'
                END AS STATUS_SELESAI_TEXT");
                $this->db->select("TLPKPT.TLPKPT_KET_SELESAI AS KETERANGAN_SELESAI");
                $this->db->select("TLPKPT.TLPKPT_FILE_LHP AS FILE_LHP");
                $this->db->select("TLPKPT.TLPKPT_FILE_SPI AS FILE_SPI");
                $this->db->select("TLPKPT.TLPKPT_FILE_PIC_TL AS FILE_PIC");
                $this->db->select("TLPKPT.SET_FILE_SHAR_SERV_SFSSERV_KOD AS KODE_SERVER_FILE");
                $this->db->select("NVL(SUB_TRLP.JML_REKOMENDASI,0) AS JML_REKOMENDASI");
                $this->db->select("NVL(SUB_TRLP2.JML_REKOMENDASI,0) AS JML_REKOMENDASI_SELESAI");
                $this->db->from("TRANS_LAPORAN_PKPT TLPKPT");
                $this->db->join("MST_UNIT MU", "MU.MSU_KODE = TLPKPT.MST_UNIT_MSU_KODE_PIC", "LEFT");
                $this->db->join("($subquery) SUB_TRLP", "SUB_TRLP.TRANS_LAPORAN_PKPT_TLPKPT_ID = TLPKPT.TLPKPT_ID", "LEFT");
                $this->db->join("($subquery2) SUB_TRLP2", "SUB_TRLP2.TRANS_LAPORAN_PKPT_TLPKPT_ID = TLPKPT.TLPKPT_ID", "LEFT");
                $query = $this->db->get();
                return $query;
                break;
            case 'manajemen_resiko':

                $this->db->select("TLMR_ID AS ID");
                $this->db->select("MST_UNIT_MSU_KODE AS SATKER");
                $this->db->select("MU.MSU_NAMA AS SATKER_TEXT");
                $this->db->select("TLMR.TLMR_NAMA_PERNYATAAN_RESIKO AS PERNYATAAN_RESIKO");
                $this->db->select("TLMR.TLMR_NILAI_DAMPAK_RESIKO_AWAL AS SKOR_DAMPAK_AWAL");
                $this->db->select("TLMR.TLMR_NILAI_PROB_RESIKO_AWAL AS SKOR_PROBABILITAS_AWAL");
                $this->db->select("TLMR.TLMR_NILAI_SCORE_RESIKO_AWAL AS SKORING_AWAL");
                $this->db->select("TLMR_NILAI_DAMPAK_TW1 AS SKOR_DAMPAK_TW1");
                $this->db->select("TLMR_NILAI_PROB_TW1 AS SKOR_PROBABILITAS_TW1");
                $this->db->select("TLMR_NILAI_SCORE_TW1 AS SKORING_TW1");
                $this->db->select("TLMR_NILAI_DAMPAK_TW2 AS SKOR_DAMPAK_TW2");
                $this->db->select("TLMR_NILAI_PROB_TW2 AS SKOR_PROBABILITAS_TW2");
                $this->db->select("TLMR_NILAI_SCORE_TW2 AS SKORING_TW2");
                $this->db->select("TLMR_NILAI_DAMPAK_TW3 AS SKOR_DAMPAK_TW3");
                $this->db->select("TLMR_NILAI_PROB_TW3 AS SKOR_PROBABILITAS_TW3");
                $this->db->select("TLMR_NILAI_SCORE_TW3 AS SKORING_TW3");
                $this->db->select("TLMR_NILAI_DAMPAK_TW4 AS SKOR_DAMPAK_TW4");
                $this->db->select("TLMR_NILAI_PROB_TW4 AS SKOR_PROBABILITAS_TW4");
                $this->db->select("TLMR_NILAI_SCORE_TW4 AS SKORING_TW4");
                $this->db->select("TO_CHAR(TLMR.TLMR_INSERTDATE, 'DD-MM-YYYY') AS INSERTDATE", FALSE);
                $this->db->select("TLMR.TLMR_USERINSERT AS USERINSERT");
                $this->db->select("TO_CHAR(TLMR.TLMR_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE", FALSE);
                $this->db->select("TLMR.TLMR_USERUPDATE AS USERUPDATE");
                $this->db->select("TO_CHAR(TLMR.TLMR_TAHUN, 'YYYY') AS TAHUN_RESIKO", FALSE);
                $this->db->from("TRANS_LAP_MANAJEMEN_RESIKO TLMR");
                $this->db->where("TLMR.MST_UNIT_MSU_KODE IS NOT NULL");
                $this->db->join("MST_UNIT MU", "TLMR.MST_UNIT_MSU_KODE = MU.MSU_KODE", 'LEFT');
                $this->db->order_by("TO_CHAR(TLMR.TLMR_TAHUN, 'YYYY') DESC");
                $this->db->order_by("MU.MSU_NAMA ASC");
                $this->db->order_by("TLMR.TLMR_NAMA_PERNYATAAN_RESIKO ASC");
                $query = $this->db->get();
                return $query;
                break;
            case 'manajemen_resiko_rs':
                $this->db->select("TLMR_ID AS ID");
                $this->db->select("TLMR.TLMR_NAMA_PERNYATAAN_RESIKO AS PERNYATAAN_RESIKO");
                $this->db->select("TLMR.TLMR_NILAI_DAMPAK_RESIKO_AWAL AS SKOR_DAMPAK_AWAL");
                $this->db->select("TLMR.TLMR_NILAI_PROB_RESIKO_AWAL AS SKOR_PROBABILITAS_AWAL");
                $this->db->select("TLMR.TLMR_NILAI_SCORE_RESIKO_AWAL AS SKORING_AWAL");
                $this->db->select("TLMR_NILAI_DAMPAK_TW1 AS SKOR_DAMPAK_TW1");
                $this->db->select("TLMR_NILAI_PROB_TW1 AS SKOR_PROBABILITAS_TW1");
                $this->db->select("TLMR_NILAI_SCORE_TW1 AS SKORING_TW1");
                $this->db->select("TLMR_NILAI_DAMPAK_TW2 AS SKOR_DAMPAK_TW2");
                $this->db->select("TLMR_NILAI_PROB_TW2 AS SKOR_PROBABILITAS_TW2");
                $this->db->select("TLMR_NILAI_SCORE_TW2 AS SKORING_TW2");
                $this->db->select("TLMR_NILAI_DAMPAK_TW3 AS SKOR_DAMPAK_TW3");
                $this->db->select("TLMR_NILAI_PROB_TW3 AS SKOR_PROBABILITAS_TW3");
                $this->db->select("TLMR_NILAI_SCORE_TW3 AS SKORING_TW3");
                $this->db->select("TLMR_NILAI_DAMPAK_TW4 AS SKOR_DAMPAK_TW4");
                $this->db->select("TLMR_NILAI_PROB_TW4 AS SKOR_PROBABILITAS_TW4");
                $this->db->select("TLMR_NILAI_SCORE_TW4 AS SKORING_TW4");
                $this->db->select("TO_CHAR(TLMR.TLMR_INSERTDATE, 'DD-MM-YYYY') AS INSERTDATE", FALSE);
                $this->db->select("TLMR.TLMR_USERINSERT AS USERINSERT");
                $this->db->select("TO_CHAR(TLMR.TLMR_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE", FALSE);
                $this->db->select("TLMR.TLMR_USERUPDATE AS USERUPDATE");
                $this->db->select("TO_CHAR(TLMR.TLMR_TAHUN, 'YYYY') AS TAHUN_RESIKO", FALSE);
                $this->db->from("TRANS_LAP_MANAJEMEN_RESIKO TLMR");
                $this->db->where("TLMR.MST_UNIT_MSU_KODE IS NULL");
                $this->db->order_by("TO_CHAR(TLMR.TLMR_TAHUN, 'YYYY') DESC");
                $this->db->order_by("TLMR.TLMR_NAMA_PERNYATAAN_RESIKO ASC");
                $query = $this->db->get();
                return $query;
                break;
            case 'hasil_survey_pelanggan':
                $this->db->select("LHSP.LHSP_ID AS ID");
                $this->db->select("TO_CHAR(LHSP.LHSP_BULAN, 'MM-YYYY') AS TGL", FALSE);
                $this->db->select("TO_CHAR(LHSP.LHSP_BULAN, 'Month') AS TGL_TEXT", FALSE);
                $this->db->select("TO_CHAR(LHSP.LHSP_BULAN, 'YYYY') AS TAHUN_TEXT", FALSE);
                $this->db->select("LHSP.MST_UNIT_MSU_KODE AS MASTER_UNIT");
                $this->db->select("LHSP.LHSP_NILAI_IKM_KUMULATIF AS LHSP_NILAI_IKM_KUMULATIF");
                $this->db->select("LHSP.LHSP_NILAI_MUTU AS LHSP_NILAI_MUTU");
                $this->db->select("LHSP.LHSP_NILAI_KINERJA AS LHSP_NILAI_KINERJA");
                $this->db->select("CASE 
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF >= 88.31 AND LHSP.LHSP_NILAI_IKM_KUMULATIF <=100 THEN 'A'
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF >= 76.61 AND LHSP.LHSP_NILAI_IKM_KUMULATIF <=88.30 THEN 'B'
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF >= 65 AND LHSP.LHSP_NILAI_IKM_KUMULATIF <=76.60 THEN 'C'
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF < 65 THEN 'D'
                ELSE ''
                END AS LHSP_NILAI_MUTU_TEXT", FALSE);
                $this->db->select("CASE 
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF >= 88.31 AND LHSP.LHSP_NILAI_IKM_KUMULATIF <=100 THEN 'Sangat Baik'
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF >= 76.61 AND LHSP.LHSP_NILAI_IKM_KUMULATIF <=88.30 THEN 'Baik'
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF >= 65 AND LHSP.LHSP_NILAI_IKM_KUMULATIF <=76.60 THEN 'Kurang Baik'
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF < 65 THEN 'Tidak Baik'
                ELSE ''
                END AS LHSP_NILAI_KINERJA_TEXT", FALSE);

                $this->db->select("LHSP.LHSP_JML_RESPONDEN AS LHSP_JML_RESPONDEN");
                $this->db->select("LHSP.LHSP_NILAI_PERSYARATAN AS LHSP_NILAI_PERSYARATAN");
                $this->db->select("LHSP.LHSP_NILAI_PROSEDUR AS LHSP_NILAI_PROSEDUR");
                $this->db->select("LHSP.LHSP_NILAI_KECEPATAN AS LHSP_NILAI_KECEPATAN");
                $this->db->select("LHSP.LHSP_NILAI_BIAYA AS LHSP_NILAI_BIAYA");
                $this->db->select("LHSP.LHSP_NILAI_SESUAI_PRODUK AS LHSP_NILAI_SESUAI_PRODUK");
                $this->db->select("LHSP.LHSP_NILAI_KOMPETENSI_PLKS AS LHSP_NILAI_KOMPETENSI_PLKS");
                $this->db->select("LHSP.LHSP_NILAI_PERILAKU_PLKS AS LHSP_NILAI_PERILAKU_PLKS");
                $this->db->select("LHSP.LHSP_NILAI_PENANGANAN_SARAN AS LHSP_NILAI_PENANGANAN_SARAN");
                $this->db->select("LHSP.LHSP_NILAI_PERILAKU_PLKS AS LHSP_NILAI_PERILAKU_PLKS");
                $this->db->select("LHSP.LHSP_NILAI_SARANA_PRASARANA AS LHSP_NILAI_SARANA_PRASARANA");

                $this->db->select("TO_CHAR(LHSP.LHSP_LASTUPDATE, 'DD-MM-YYYY') AS TGL_UPDATE", FALSE);
                $this->db->select("CASE 
                WHEN LHSP.MST_UNIT_MSU_KODE IS NOT NULL THEN 'Master Unit'
                WHEN LHSP.MST_UNIT_INST_MINS_KODE IS NOT NULL THEN 'Master Instansi'
                ELSE ''
                END AS JENIS_UNIT_NAME");
                $this->db->select("CASE 
                WHEN LHSP.MST_UNIT_MSU_KODE IS NOT NULL THEN '1'
                WHEN LHSP.MST_UNIT_INST_MINS_KODE IS NOT NULL THEN '2'
                ELSE ''
                END AS JENIS_UNIT_KODE");
                $this->db->select("CASE 
                WHEN LHSP.MST_UNIT_MSU_KODE IS NOT NULL THEN MU.MSU_NAMA
                WHEN LHSP.MST_UNIT_INST_MINS_KODE IS NOT NULL THEN MUL.MINS_NAMA
                ELSE '-'
                END AS UNIT_NAME");
                $this->db->select("CASE 
                WHEN LHSP.MST_UNIT_MSU_KODE IS NOT NULL THEN LHSP.MST_UNIT_MSU_KODE
                WHEN LHSP.MST_UNIT_INST_MINS_KODE IS NOT NULL THEN LHSP.MST_UNIT_INST_MINS_KODE
                ELSE ''
                END AS UNIT_KODE");
                $this->db->from("LAP_HASIL_SURVEY_PELANGGAN LHSP");
                $this->db->join("MST_UNIT MU", "LHSP.MST_UNIT_MSU_KODE = MU.MSU_KODE", 'LEFT');
                $this->db->join("MST_UNIT_INSTALASI MUL", "LHSP.MST_UNIT_INST_MINS_KODE = MUL.MINS_KODE", 'LEFT');
                $this->db->order_by("TO_CHAR(LHSP.LHSP_LASTUPDATE, 'DD-YYYY') DESC");
                // $this->db->order_by("LHSP.LHSP_ID ASC");
                $this->db->where("TO_CHAR(LHSP.LHSP_BULAN, 'MM-YYYY')=", date("m-Y"));
                $this->db->order_by("TO_CHAR(LHSP.LHSP_BULAN, 'YYYY') ASC");
                $this->db->order_by("TO_CHAR(LHSP.LHSP_BULAN, 'MM') ASC");
                
                $query = $this->db->get();
                return $query;
                break;

            default:
                return false;
        }
    }

    public function save_data($post_data)
    {
        switch ($post_data['segment']) {
            case 'parkir':
                $this->db->set('LJPRS_TGL', "TO_DATE('$post_data[input_tgl]', 'DD-MM-YYYY')", FALSE);
                $this->db->set('LJPRS_JENIS_PARKIR', $post_data['input_jenis']);
                $this->db->set('LJPRS_JENIS_KENDARAAN', $post_data['input_kendaraan']);
                $this->db->set('LJPRS_JML_MASUK', $post_data['input_jml_masuk']);
                $this->db->set('LJPRS_JML_KELUAR', $post_data['input_jml_keluar']);

                if ($post_data['input_act'] == 'CREATE') {
                    $this->db->set('LJPRS_INSERTDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJPRS_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('LJPRS_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJPRS_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->set('LJPRS_ID', $post_data['input_id']);
                    return $this->db->insert('LAP_JUMLAH_PARKIR_RS');
                } else {
                    $this->db->set('LJPRS_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJPRS_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->where('LJPRS_ID', $post_data['input_id']);
                    return $this->db->update('LAP_JUMLAH_PARKIR_RS');
                }

                break;
            case 'laundry':
                $this->db->set('LJTL_TGL', "TO_DATE('$post_data[input_tgl]', 'DD-MM-YYYY')", FALSE);
                $this->db->set('LJTL_JML_PELANGGAN', $post_data['input_jml_pelanggan']);
                $this->db->set('LJTL_JML_LOUNDRY', $post_data['input_jml_laundry']);

                if ($post_data['input_act'] == 'CREATE') {
                    $this->db->set('LJTL_INSERTDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJTL_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('LJTL_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJTL_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->set('LJTL_ID', $post_data['input_id']);
                    return $this->db->insert('LAP_JUMLAH_TRANSAKSI_LOUNDRY');
                } else {
                    $this->db->set('LJTL_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJTL_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->where('LJTL_ID', $post_data['input_id']);
                    return $this->db->update('LAP_JUMLAH_TRANSAKSI_LOUNDRY');
                }

                break;
            case 'fotocopy':
                $this->db->set('LJTF_TGL', "TO_DATE('$post_data[input_tgl]', 'DD-MM-YYYY')", FALSE);
                $this->db->set('LJTF_JML_LEMBAR', $post_data['input_jml_lembar']);

                if ($post_data['input_act'] == 'CREATE') {
                    $this->db->set('LJTF_INSERTDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJTF_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('LJTF_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJTF_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->set('LJTF_ID', $post_data['input_id']);
                    return $this->db->insert('LAP_JUMLAH_TRANSAKSI_FOTOKOPI');
                } else {
                    $this->db->set('LJTF_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJTF_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->where('LJTF_ID', $post_data['input_id']);
                    return $this->db->update('LAP_JUMLAH_TRANSAKSI_FOTOKOPI');
                }

                break;
            case 'ruang_tunggu':
                $this->db->set('LJRTP_TGL', "TO_DATE('$post_data[input_tgl]', 'DD-MM-YYYY')", FALSE);
                $this->db->set('LJRTP_JML_PENGGUNA', $post_data['input_jml_pengguna']);

                if ($post_data['input_act'] == 'CREATE') {
                    $this->db->set('LJRTP_INSERTDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJRTP_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('LJRTP_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJRTP_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->set('LJRTP_ID', $post_data['input_id']);
                    return $this->db->insert('LAP_JUMLAH_RUANG_TUNGGU_PAS');
                } else {
                    $this->db->set('LJRTP_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJRTP_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->where('LJRTP_ID', $post_data['input_id']);
                    return $this->db->update('LAP_JUMLAH_RUANG_TUNGGU_PAS');
                }

                break;
            case 'penghuni_ruang_tunggu':
                $this->db->set('LJPRP_TGL', "TO_DATE('$post_data[input_tgl]', 'DD-MM-YYYY')", FALSE);
                $this->db->set('LJPRP_JML_PENGHUNI', $post_data['input_jml_penghuni']);

                if ($post_data['input_act'] == 'CREATE') {
                    $this->db->set('LJPRP_INSERTDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJPRP_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('LJPRP_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJPRP_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->set('LJPRP_ID', $post_data['input_id']);
                    return $this->db->insert('LAP_JUMLAH_PENGHUNI_RUANG_PAS');
                } else {
                    $this->db->set('LJPRP_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJPRP_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->where('LJPRP_ID', $post_data['input_id']);
                    return $this->db->update('LAP_JUMLAH_PENGHUNI_RUANG_PAS');
                }

                break;
            case 'limbah':
                $this->db->set('LJPL_TGL', "TO_DATE('$post_data[input_tgl]', 'DD-MM-YYYY')", FALSE);
                $this->db->set('LJPL_JML_LIMBAH_CAIR', $post_data['input_jml_limbah_cair']);
                $this->db->set('LJPL_JML_LIMBAH_PADAT_DOMESTIK', $post_data['input_jml_limbah_padat_domestik']);
                $this->db->set('LJPL_JML_LIMBAH_PADAT_INFEKSIU', $post_data['input_jml_limbah_padat_infeksius']);

                if ($post_data['input_act'] == 'CREATE') {
                    $this->db->set('LJPL_INSERTDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJPL_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('LJPL_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJPL_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->set('LJPL_ID', $post_data['input_id']);
                    return $this->db->insert('LAP_JUMLAH_PENGOLAHAN_LIMBAH');
                } else {
                    $this->db->set('LJPL_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJPL_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->where('LJPL_ID', $post_data['input_id']);
                    return $this->db->update('LAP_JUMLAH_PENGOLAHAN_LIMBAH');
                }

                break;
            case 'air':
                $total_penggunaan_air = (float)$post_data['input_jml_penggunaan_pdam'] + (float)$post_data['input_jml_penggunaan_air_bor'];

                $this->db->set('LJPA_TGL', "TO_DATE('$post_data[input_tgl]', 'DD-MM-YYYY')", FALSE);
                $this->db->set('LJPA_JML_PENGGUNAAN_PDAM', $post_data['input_jml_penggunaan_pdam']);
                $this->db->set('LJPA_JML_PENGGUNAAN_AIR_BOR', $post_data['input_jml_penggunaan_air_bor']);
                $this->db->set('LJPA_JML_PENGGUNAAN_AIR', $total_penggunaan_air);

                if ($post_data['input_act'] == 'CREATE') {
                    $this->db->set('LJPA_INSERTDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJPA_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('LJPA_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJPA_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->set('LJPA_ID', $post_data['input_id']);
                    return $this->db->insert('LAP_JUMLAH_PENGGUNAAN_AIR');
                } else {
                    $this->db->set('LJPA_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJPA_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->where('LJPA_ID', $post_data['input_id']);
                    return $this->db->update('LAP_JUMLAH_PENGGUNAAN_AIR');
                }

                break;
            case 'tirto':
                $this->db->set('LJDTRS_TGL', "TO_DATE('$post_data[input_tgl]', 'DD-MM-YYYY')", FALSE);
                $this->db->set('LJDTRS_JML_DISTRIBUSI', $post_data['input_jml_distribusi']);

                if ($post_data['input_act'] == 'CREATE') {
                    $this->db->set('LJDTRS_INSERTDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJDTRS_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('LJDTRS_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJDTRS_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->set('LJDTRS_ID', $post_data['input_id']);
                    return $this->db->insert('LAP_JUMLAH_DISTRIBUSI_TIRTO_RS');
                } else {
                    $this->db->set('LJDTRS_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJDTRS_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->where('LJDTRS_ID', $post_data['input_id']);
                    return $this->db->update('LAP_JUMLAH_DISTRIBUSI_TIRTO_RS');
                }

                break;
            case 'kunjungan_eksternal':
                $this->db->set('LJKE_TGL', "TO_DATE('$post_data[input_tgl]', 'DD-MM-YYYY')", FALSE);
                $this->db->set('LJKE_JML_KUNJUNGAN', $post_data['input_jml_kunjungan']);

                if ($post_data['input_act'] == 'CREATE') {
                    $this->db->set('LJKE_INSERTDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJKE_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('LJKE_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJKE_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->set('LJKE_ID', $post_data['input_id']);
                    return $this->db->insert('LAP_JUMLAH_KUNJ_EKSTERNAL');
                } else {
                    $this->db->set('LJKE_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LJKE_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->where('LJKE_ID', $post_data['input_id']);
                    return $this->db->update('LAP_JUMLAH_KUNJ_EKSTERNAL');
                }

                break;
            case 'komplain':
                $this->db->set('TPPEL_TGL_PENGADUAN', "TO_DATE('".$post_data['input_tgl']."', 'DD-MM-YYYY')", FALSE);
                $this->db->set('REF_JNS_MEDIA_PENGADU_RJMP_KD', $post_data['media_pengaduan']);
                $this->db->set('REF_JNS_PENGADU_PLGN_RJPPAS_KD', $post_data['jenis_pengaduan']);
                $this->db->set('MST_UNIT_MSU_KODE', $post_data['unit_instalasi']);
                $this->db->set('TPPEL_STATUS_PENGADU', $post_data['status_pengadu']);
                $this->db->set('TPPEL_CARA_BAYAR', $post_data['cara_bayar']);
                $this->db->set('TPPEL_NAMA_PENGADU', $post_data['nama_pengadu']);
                $this->db->set('TPPEL_NO_HP', $post_data['no_hp_pengadu']);
                $this->db->set('TPPEL_URAIAN_PENGADUAN', $post_data['uraian_pengaduan']);
                $this->db->set('TPPEL_LEVEL', $post_data['grading_pengaduan']);
                $this->db->set('TPPEL_STATUS', $post_data['status_selesai_pengaduan']);
                $this->db->set('TPPEL_TGL_SELESAI', "TO_DATE('".$post_data['tgl_selesai_pengaduan']."', 'DD-MM-YYYY')", FALSE);
                $this->db->set('TPPEL_KET_SELESAI', $post_data['keterangan_selesai_pengaduan']);
                $this->db->set('MST_PEGAWAI_MPG_KODE_PIC', $post_data['nama_pic']);

                if ($post_data['input_act'] == 'CREATE') {
                    $idTrans = $this->ora_get_guid();
                    $this->db->set('TPPEL_ID', $idTrans);
                    $this->db->set('TPPEL_INSERTDATE', 'SYSDATE', FALSE);
                    $this->db->set('TPPEL_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('TPPEL_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('TPPEL_USERUPDATE', $this->session->userdata('userid'));
                    return $this->db->insert('TRANS_PENGADUAN_PELANGGAN');
                }else{
                    $this->db->set('TPPEL_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('TPPEL_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->where('TPPEL_ID', $post_data['input_id']);
                    return $this->db->update('TRANS_PENGADUAN_PELANGGAN');
                }

                break;
            case 'pkpt':
                $this->db->set('TLPKPT_SUMBER_PKPT', $post_data['select_pkpt']);
                $this->db->set('TLPKPT_TANGGAL_TEMUAN', "TO_DATE('".$post_data['input_tgl']."', 'DD-MM-YYYY')", FALSE);
                $this->db->set('TLPKPT_KET_TEMUAN', $post_data['temuan']);
                $this->db->set('MST_UNIT_MSU_KODE_PIC', $post_data['unit_instalasi']);
                $this->db->set('TLPKPT_STATUS_TEMUAN', $post_data['status_selesai']);
                $this->db->set('TLPKPT_KET_SELESAI', $post_data['keterangan_selesai']);
                if(!empty($post_data['nama_file_lhp'])){
                    $this->db->set('TLPKPT_FILE_LHP', $post_data['nama_file_lhp']);
                }
                if(!empty($post_data['nama_file_tinjut_spi'])){
                    $this->db->set('TLPKPT_FILE_SPI', $post_data['nama_file_tinjut_spi']);
                }
                if(!empty($post_data['nama_file_tinjut_pic'])){
                    $this->db->set('TLPKPT_FILE_PIC_TL', $post_data['nama_file_tinjut_pic']);
                }
                $this->db->set('SET_FILE_SHAR_SERV_SFSSERV_KOD', '-');

                if ($post_data['input_act'] == 'CREATE') {
                    $idTrans = $this->ora_get_guid();
                    $this->db->set('TLPKPT_ID', $idTrans);
                    $this->db->set('TLPKPT_INSERTDATE', 'SYSDATE', FALSE);
                    $this->db->set('TLPKPT_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('TLPKPT_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('TLPKPT_USERUPDATE', $this->session->userdata('userid'));

                    return $this->db->insert('TRANS_LAPORAN_PKPT');
                } else {
                    $this->db->set('TLPKPT_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('TLPKPT_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->where('TLPKPT_ID', $post_data['input_id']);
                    return $this->db->update('TRANS_LAPORAN_PKPT');
                }

                break;
            case 'manajemen_resiko':
                $post_data['skor_dampak_awal'] = $post_data['skor_dampak_awal'];
                $post_data['skor_probabilitas_awal'] = $post_data['skor_probabilitas_awal'];
                $post_data['skoring_awal'] = $post_data['skoring_awal'];
                $post_data['skor_dampak_tw1'] = $post_data['skor_dampak_tw1'];
                $post_data['skor_probabilitas_tw1'] = $post_data['skor_probabilitas_tw1'];
                $post_data['skoring_tw1'] = $post_data['skoring_tw1'];
                $post_data['skor_dampak_tw2'] = $post_data['skor_dampak_tw2'];
                $post_data['skor_probabilitas_tw2'] = $post_data['skor_probabilitas_tw2'];
                $post_data['skoring_tw2'] = $post_data['skoring_tw2'];
                $post_data['skor_dampak_tw3'] = $post_data['skor_dampak_tw3'];
                $post_data['skor_probabilitas_tw3'] = $post_data['skor_probabilitas_tw3'];
                $post_data['skoring_tw3'] = $post_data['skoring_tw3'];
                $post_data['skor_dampak_tw4'] = $post_data['skor_dampak_tw4'];
                $post_data['skor_probabilitas_tw4'] = $post_data['skor_probabilitas_tw4'];
                $post_data['skoring_tw4'] = $post_data['skoring_tw4'];

                $this->db->set('MST_UNIT_MSU_KODE', $post_data['unit_instalasi']);
                $this->db->set('TLMR_NAMA_PERNYATAAN_RESIKO', $post_data['pernyataan_resiko']);
                $this->db->set('TLMR_NILAI_DAMPAK_RESIKO_AWAL', $post_data['skor_dampak_awal']);
                $this->db->set('TLMR_NILAI_PROB_RESIKO_AWAL', $post_data['skor_probabilitas_awal']);
                $this->db->set('TLMR_NILAI_SCORE_RESIKO_AWAL', $post_data['skoring_awal']);
                $this->db->set('TLMR_NILAI_DAMPAK_TW1', $post_data['skor_dampak_tw1']);
                $this->db->set('TLMR_NILAI_PROB_TW1', $post_data['skor_probabilitas_tw1']);
                $this->db->set('TLMR_NILAI_SCORE_TW1', $post_data['skoring_tw1']);
                $this->db->set('TLMR_NILAI_DAMPAK_TW2', $post_data['skor_dampak_tw2']);
                $this->db->set('TLMR_NILAI_PROB_TW2', $post_data['skor_probabilitas_tw2']);
                $this->db->set('TLMR_NILAI_SCORE_TW2', $post_data['skoring_tw2']);
                $this->db->set('TLMR_NILAI_DAMPAK_TW3', $post_data['skor_dampak_tw3']);
                $this->db->set('TLMR_NILAI_PROB_TW3', $post_data['skor_probabilitas_tw3']);
                $this->db->set('TLMR_NILAI_SCORE_TW3', $post_data['skoring_tw3']);
                $this->db->set('TLMR_NILAI_DAMPAK_TW4', $post_data['skor_dampak_tw4']);
                $this->db->set('TLMR_NILAI_PROB_TW4', $post_data['skor_probabilitas_tw4']);
                $this->db->set('TLMR_NILAI_SCORE_TW4', $post_data['skoring_tw4']);
                $this->db->set('TLMR_TAHUN', "TO_DATE('01-01-" . $post_data['tahun_resiko'] . "', 'DD-MM-YYYY')", FALSE);
                if ($post_data['input_act'] == 'CREATE') {
                    $idTrans = $this->ora_get_guid();
                    $this->db->set('TLMR_INSERTDATE', 'SYSDATE', FALSE);
                    $this->db->set('TLMR_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('TLMR_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('TLMR_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->set('TLMR_ID', $idTrans);
                    return $this->db->insert('TRANS_LAP_MANAJEMEN_RESIKO');
                } else {
                    $this->db->set('TLMR_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('TLMR_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->where('TLMR_ID', $post_data['input_id']);
                    return $this->db->update('TRANS_LAP_MANAJEMEN_RESIKO');
                }
                break;
            case 'manajemen_resiko_rs':
                $post_data['skor_dampak_awal'] = $post_data['skor_dampak_awal'];
                $post_data['skor_probabilitas_awal'] = $post_data['skor_probabilitas_awal'];
                $post_data['skoring_awal'] = $post_data['skoring_awal'];
                $post_data['skor_dampak_tw1'] = $post_data['skor_dampak_tw1'];
                $post_data['skor_probabilitas_tw1'] = $post_data['skor_probabilitas_tw1'];
                $post_data['skoring_tw1'] = $post_data['skoring_tw1'];
                $post_data['skor_dampak_tw2'] = $post_data['skor_dampak_tw2'];
                $post_data['skor_probabilitas_tw2'] = $post_data['skor_probabilitas_tw2'];
                $post_data['skoring_tw2'] = $post_data['skoring_tw2'];
                $post_data['skor_dampak_tw3'] = $post_data['skor_dampak_tw3'];
                $post_data['skor_probabilitas_tw3'] = $post_data['skor_probabilitas_tw3'];
                $post_data['skoring_tw3'] = $post_data['skoring_tw3'];
                $post_data['skor_dampak_tw4'] = $post_data['skor_dampak_tw4'];
                $post_data['skor_probabilitas_tw4'] = $post_data['skor_probabilitas_tw4'];
                $post_data['skoring_tw4'] = $post_data['skoring_tw4'];

                $this->db->set('TLMR_NAMA_PERNYATAAN_RESIKO', $post_data['pernyataan_resiko']);
                $this->db->set('TLMR_NILAI_DAMPAK_RESIKO_AWAL', $post_data['skor_dampak_awal']);
                $this->db->set('TLMR_NILAI_PROB_RESIKO_AWAL', $post_data['skor_probabilitas_awal']);
                $this->db->set('TLMR_NILAI_SCORE_RESIKO_AWAL', $post_data['skoring_awal']);
                $this->db->set('TLMR_NILAI_DAMPAK_TW1', $post_data['skor_dampak_tw1']);
                $this->db->set('TLMR_NILAI_PROB_TW1', $post_data['skor_probabilitas_tw1']);
                $this->db->set('TLMR_NILAI_SCORE_TW1', $post_data['skoring_tw1']);
                $this->db->set('TLMR_NILAI_DAMPAK_TW2', $post_data['skor_dampak_tw2']);
                $this->db->set('TLMR_NILAI_PROB_TW2', $post_data['skor_probabilitas_tw2']);
                $this->db->set('TLMR_NILAI_SCORE_TW2', $post_data['skoring_tw2']);
                $this->db->set('TLMR_NILAI_DAMPAK_TW3', $post_data['skor_dampak_tw3']);
                $this->db->set('TLMR_NILAI_PROB_TW3', $post_data['skor_probabilitas_tw3']);
                $this->db->set('TLMR_NILAI_SCORE_TW3', $post_data['skoring_tw3']);
                $this->db->set('TLMR_NILAI_DAMPAK_TW4', $post_data['skor_dampak_tw4']);
                $this->db->set('TLMR_NILAI_PROB_TW4', $post_data['skor_probabilitas_tw4']);
                $this->db->set('TLMR_NILAI_SCORE_TW4', $post_data['skoring_tw4']);
                $this->db->set('TLMR_TAHUN', "TO_DATE('01-01-" . $post_data['tahun_resiko'] . "', 'DD-MM-YYYY')", FALSE);
                if ($post_data['input_act'] == 'CREATE') {
                    $idTrans = $this->ora_get_guid();
                    $this->db->set('TLMR_INSERTDATE', 'SYSDATE', FALSE);
                    $this->db->set('TLMR_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('TLMR_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('TLMR_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->set('TLMR_ID', $idTrans);
                    return $this->db->insert('TRANS_LAP_MANAJEMEN_RESIKO');
                } else {
                    $this->db->set('TLMR_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('TLMR_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->where('TLMR_ID', $post_data['input_id']);
                    return $this->db->update('TRANS_LAP_MANAJEMEN_RESIKO');
                }
                break;
            case 'hasil_survey_pelanggan':
                $jenis = !empty($this->input->post('input_jenis_unit')) ? $this->input->post('input_jenis_unit') : NULL;
                if ($jenis == '2') {
                    $this->db->set('MST_UNIT_MSU_KODE', NULL);
                    $this->db->set('MST_UNIT_INST_MINS_KODE', $post_data['mst_unit_msu']);
                } else {
                    $this->db->set('MST_UNIT_MSU_KODE', $post_data['mst_unit_msu']);
                    $this->db->set('MST_UNIT_INST_MINS_KODE', NULL);
                }

                $this->db->set('LHSP_BULAN', "TO_DATE('01-" . $post_data['input_tgl'] . "', 'DD-MM-YYYY')", FALSE);
                $this->db->set('LHSP_NILAI_IKM_KUMULATIF', $post_data['input_ikm']);
                // $this->db->set('LHSP_NILAI_MUTU', $post_data['input_mutu']);
                // $this->db->set('LHSP_NILAI_KINERJA', $post_data['input_kinerja']);
                $this->db->set('LHSP_JML_RESPONDEN', $post_data['input_responden']);
                $this->db->set('LHSP_NILAI_PERSYARATAN', $post_data['input_persyaratan']);
                $this->db->set('LHSP_NILAI_PROSEDUR', $post_data['input_prosedur']);
                $this->db->set('LHSP_NILAI_KECEPATAN', $post_data['input_kecepatan']);
                $this->db->set('LHSP_NILAI_BIAYA', $post_data['input_biaya']);
                $this->db->set('LHSP_NILAI_SESUAI_PRODUK', $post_data['input_sesuaiproduk']);
                $this->db->set('LHSP_NILAI_KOMPETENSI_PLKS', $post_data['input_kopetensi_plks']);
                $this->db->set('LHSP_NILAI_PERILAKU_PLKS', $post_data['input_perilakuproduk']);
                $this->db->set('LHSP_NILAI_PENANGANAN_SARAN', $post_data['input_penanganan_saran']);
                $this->db->set('LHSP_NILAI_SARANA_PRASARANA', $post_data['input_sarana_prasarana']);

                if ($post_data['input_act'] == "CREATE") {
                    $idTrans = $this->ora_get_sequence('SC_LAP_HASIL_SURVEY_PELANGGAN');
                    $this->db->set('LHSP_INSERTDATE', 'SYSDATE', FALSE);
                    $this->db->set('LHSP_USERINSERT', $this->session->userdata('userid'));
                    $this->db->set('LHSP_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LHSP_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->set('LHSP_ID', $idTrans);
                    return $this->db->insert('LAP_HASIL_SURVEY_PELANGGAN');
                } else {
                    $this->db->set('LHSP_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('LHSP_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->where('LHSP_ID', $post_data['input_id']);
                    return $this->db->update('LAP_HASIL_SURVEY_PELANGGAN');
                }
                break;
            default:
                return false;
        }
    }

    public function delete_data($id, $segment)
    {
        switch ($segment) {
            case 'parkir':
                $this->db->where("LJPRS_ID", $id);
                return $this->db->delete('LAP_JUMLAH_PARKIR_RS');

                break;
            case 'laundry':
                $this->db->where("LJTL_ID", $id);
                return $this->db->delete('LAP_JUMLAH_TRANSAKSI_LOUNDRY');

                break;
            case 'fotocopy':
                $this->db->where("LJTF_ID", $id);
                return $this->db->delete('LAP_JUMLAH_TRANSAKSI_FOTOKOPI');

                break;
            case 'ruang_tunggu':
                $this->db->where("LJRTP_ID", $id);
                return $this->db->delete('LAP_JUMLAH_RUANG_TUNGGU_PAS');

                break;
            case 'penghuni_ruang_tunggu':
                $this->db->where("LJPRP_ID", $id);
                return $this->db->delete('LAP_JUMLAH_PENGHUNI_RUANG_PAS');

                break;
            case 'limbah':
                $this->db->where("LJPL_ID", $id);
                return $this->db->delete('LAP_JUMLAH_PENGOLAHAN_LIMBAH');

                break;
            case 'air':
                $this->db->where("LJPA_ID", $id);
                return $this->db->delete('LAP_JUMLAH_PENGGUNAAN_AIR');

                break;
            case 'tirto':
                $this->db->where("LJDTRS_ID", $id);
                return $this->db->delete('LAP_JUMLAH_DISTRIBUSI_TIRTO_RS');

                break;
            case 'kunjungan_eksternal':
                $this->db->where("LJKE_ID", $id);
                return $this->db->delete('LAP_JUMLAH_KUNJ_EKSTERNAL');

                break;
            case 'komplain':
                // $this->db->where("TPPEL_ID",$id);
                // return $this->db->update('TRANS_PENGADUAN_PELANGGAN');

                break;
            case 'hasil_survey_pelanggan':
                $this->db->where("LHSP_ID", $id);
                return $this->db->delete('LAP_HASIL_SURVEY_PELANGGAN');
                break;
            default:
                return false;
        }
    }

    public function verif_data($id, $segment)
    {
        switch ($segment) {
            case 'parkir':
                $this->db->set('LJPRS_IS_VERIF', '1');
                $this->db->set('LJPRS_TGL_VERIF', 'SYSDATE', FALSE);
                $this->db->set('LJPRS_USER_VERIF', $this->session->userdata('userid'));
                $this->db->set('LJPRS_LASTUPDATE', 'SYSDATE', FALSE);
                $this->db->set('LJPRS_USERUPDATE', $this->session->userdata('userid'));
                $this->db->where('LJPRS_ID', $id);
                return $this->db->update('LAP_JUMLAH_PARKIR_RS');

                break;
            case 'laundry':
                $this->db->set('LJTL_IS_VERIF', '1');
                $this->db->set('LJTL_TGL_VERIF', 'SYSDATE', FALSE);
                $this->db->set('LJTL_USER_VERIF', $this->session->userdata('userid'));
                $this->db->set('LJTL_LASTUPDATE', 'SYSDATE', FALSE);
                $this->db->set('LJTL_USERUPDATE', $this->session->userdata('userid'));
                $this->db->where('LJTL_ID', $id);
                return $this->db->update('LAP_JUMLAH_TRANSAKSI_LOUNDRY');

                break;
            case 'fotocopy':
                $this->db->set('LJTF_IS_VERIF', '1');
                $this->db->set('LJTF_TGL_VERIF', 'SYSDATE', FALSE);
                $this->db->set('LJTF_USER_VERIF', $this->session->userdata('userid'));
                $this->db->set('LJTF_LASTUPDATE', 'SYSDATE', FALSE);
                $this->db->set('LJTF_USERUPDATE', $this->session->userdata('userid'));
                $this->db->where('LJTF_ID', $id);
                return $this->db->update('LAP_JUMLAH_TRANSAKSI_FOTOKOPI');

                break;
            case 'ruang_tunggu':
                $this->db->set('LJRTP_IS_VERIF', '1');
                $this->db->set('LJRTP_TGL_VERIF', 'SYSDATE', FALSE);
                $this->db->set('LJRTP_USER_VERIF', $this->session->userdata('userid'));
                $this->db->set('LJRTP_LASTUPDATE', 'SYSDATE', FALSE);
                $this->db->set('LJRTP_USERUPDATE', $this->session->userdata('userid'));
                $this->db->where('LJRTP_ID', $id);
                return $this->db->update('LAP_JUMLAH_RUANG_TUNGGU_PAS');

                break;
            case 'penghuni_ruang_tunggu':
                $this->db->set('LJPRP_IS_VERIF', '1');
                $this->db->set('LJPRP_TGL_VERIF', 'SYSDATE', FALSE);
                $this->db->set('LJPRP_USER_VERIF', $this->session->userdata('userid'));
                $this->db->set('LJPRP_LASTUPDATE', 'SYSDATE', FALSE);
                $this->db->set('LJPRP_USERUPDATE', $this->session->userdata('userid'));
                $this->db->where('LJPRP_ID', $id);
                return $this->db->update('LAP_JUMLAH_PENGHUNI_RUANG_PAS');

                break;
            case 'limbah':
                $this->db->set('LJPL_IS_VERIF', '1');
                $this->db->set('LJPL_TGL_VERIF', 'SYSDATE', FALSE);
                $this->db->set('LJPL_USER_VERIF', $this->session->userdata('userid'));
                $this->db->set('LJPL_LASTUPDATE', 'SYSDATE', FALSE);
                $this->db->set('LJPL_USERUPDATE', $this->session->userdata('userid'));
                $this->db->where('LJPL_ID', $id);
                return $this->db->update('LAP_JUMLAH_PENGOLAHAN_LIMBAH');

                break;
            case 'air':
                $this->db->set('LJPA_IS_VERIF', '1');
                $this->db->set('LJPA_TGL_VERIF', 'SYSDATE', FALSE);
                $this->db->set('LJPA_USER_VERIF', $this->session->userdata('userid'));
                $this->db->set('LJPA_LASTUPDATE', 'SYSDATE', FALSE);
                $this->db->set('LJPA_USERUPDATE', $this->session->userdata('userid'));
                $this->db->where('LJPA_ID', $id);
                return $this->db->update('LAP_JUMLAH_PENGGUNAAN_AIR');

                break;
            case 'tirto':
                $this->db->set('LJDTRS_IS_VERIF', '1');
                $this->db->set('LJDTRS_TGL_VERIF', 'SYSDATE', FALSE);
                $this->db->set('LJDTRS_USER_VERIF', $this->session->userdata('userid'));
                $this->db->set('LJDTRS_LASTUPDATE', 'SYSDATE', FALSE);
                $this->db->set('LJDTRS_USERUPDATE', $this->session->userdata('userid'));
                $this->db->where('LJDTRS_ID', $id);
                return $this->db->update('LAP_JUMLAH_DISTRIBUSI_TIRTO_RS');

                break;
            case 'kunjungan_eksternal':
                $this->db->set('LJKE_IS_VERIF', '1');
                $this->db->set('LJKE_TGL_VERIF', 'SYSDATE', FALSE);
                $this->db->set('LJKE_USER_VERIF', $this->session->userdata('userid'));
                $this->db->set('LJKE_LASTUPDATE', 'SYSDATE', FALSE);
                $this->db->set('LJKE_USERUPDATE', $this->session->userdata('userid'));
                $this->db->where('LJKE_ID', $id);
                return $this->db->update('LAP_JUMLAH_KUNJ_EKSTERNAL');

                break;
            default:
                return false;
        }
    }

    public function get_id($segment)
    {
        switch ($segment) {
            case 'parkir':
                $this->db->select("LJPRS_ID");
                $this->db->from("LAP_JUMLAH_PARKIR_RS");
                $qry = $this->db->get();
                if ($qry->num_rows() < 1) {
                    return '01';
                } else {
                    // $this->db->select("to_char(mod(max(to_number(LJPRS_ID,'99'))+1, 100),'FM00') AS NEW_ID");
                    $this->db->select("(to_number(max(LJPRS_ID)) + 1) AS NEW_ID");
                    $this->db->from("LAP_JUMLAH_PARKIR_RS");
                    $qry = $this->db->get();
                    foreach ($qry->result() as $row) {
                        $id = $row->NEW_ID;
                    }
                    return $id;
                }

                break;
            case 'laundry':
                $this->db->select("LJTL_ID");
                $this->db->from("LAP_JUMLAH_TRANSAKSI_LOUNDRY");
                $qry = $this->db->get();
                if ($qry->num_rows() < 1) {
                    return '01';
                } else {
                    // $this->db->select("to_char(mod(max(to_number(LJTL_ID,'99'))+1, 100),'FM00') AS NEW_ID");
                    $this->db->select("(to_number(max(LJTL_ID)) + 1) AS NEW_ID");
                    $this->db->from("LAP_JUMLAH_TRANSAKSI_LOUNDRY");
                    $qry = $this->db->get();
                    foreach ($qry->result() as $row) {
                        $id = $row->NEW_ID;
                    }
                    return $id;
                }

                break;
            case 'fotocopy':
                $this->db->select("LJTF_ID");
                $this->db->from("LAP_JUMLAH_TRANSAKSI_FOTOKOPI");
                $qry = $this->db->get();
                if ($qry->num_rows() < 1) {
                    return '01';
                } else {
                    $this->db->select("(to_number(max(LJTF_ID)) + 1) AS NEW_ID");
                    // $this->db->select("to_char(mod(max(to_number(LJTF_ID,'99'))+1, 100),'FM00') AS NEW_ID");
                    $this->db->from("LAP_JUMLAH_TRANSAKSI_FOTOKOPI");
                    $qry = $this->db->get();
                    foreach ($qry->result() as $row) {
                        $id = $row->NEW_ID;
                    }
                    return $id;
                }

                break;
            case 'ruang_tunggu':
                $this->db->select("LJRTP_ID");
                $this->db->from("LAP_JUMLAH_RUANG_TUNGGU_PAS");
                $qry = $this->db->get();
                if ($qry->num_rows() < 1) {
                    return '01';
                } else {
                    // $this->db->select("to_char(mod(max(to_number(LJRTP_ID,'99'))+1, 100),'FM00') AS NEW_ID");
                    $this->db->select("(to_number(max(LJRTP_ID)) + 1) AS NEW_ID");
                    $this->db->from("LAP_JUMLAH_RUANG_TUNGGU_PAS");
                    $qry = $this->db->get();
                    foreach ($qry->result() as $row) {
                        $id = $row->NEW_ID;
                    }
                    return $id;
                }

                break;
            case 'penghuni_ruang_tunggu':
                $this->db->select("LJPRP_ID");
                $this->db->from("LAP_JUMLAH_PENGHUNI_RUANG_PAS");
                $qry = $this->db->get();
                if ($qry->num_rows() < 1) {
                    return '01';
                } else {
                    // $this->db->select("to_char(mod(max(to_number(LJPRP_ID,'99'))+1, 100),'FM00') AS NEW_ID");
                    $this->db->select("(to_number(max(LJPRP_ID)) + 1) AS NEW_ID");
                    $this->db->from("LAP_JUMLAH_PENGHUNI_RUANG_PAS");
                    $qry = $this->db->get();
                    foreach ($qry->result() as $row) {
                        $id = $row->NEW_ID;
                    }
                    return $id;
                }

                break;
            case 'limbah':
                $this->db->select("LJPL_ID");
                $this->db->from("LAP_JUMLAH_PENGOLAHAN_LIMBAH");
                $qry = $this->db->get();
                if ($qry->num_rows() < 1) {
                    return '01';
                } else {
                    // $this->db->select("to_char(mod(max(to_number(LJPL_ID,'99'))+1, 100),'FM00') AS NEW_ID");
                    $this->db->select("(to_number(max(LJPL_ID)) + 1) AS NEW_ID");
                    $this->db->from("LAP_JUMLAH_PENGOLAHAN_LIMBAH");
                    $qry = $this->db->get();
                    foreach ($qry->result() as $row) {
                        $id = $row->NEW_ID;
                    }
                    return $id;
                }

                break;
            case 'air':
                $this->db->select("LJPA_ID");
                $this->db->from("LAP_JUMLAH_PENGGUNAAN_AIR");
                $qry = $this->db->get();
                if ($qry->num_rows() < 1) {
                    return '01';
                } else {
                    // $this->db->select("to_char(mod(max(to_number(LJPA_ID,'99'))+1, 100),'FM00') AS NEW_ID");
                    $this->db->select("(to_number(max(LJPA_ID)) + 1) AS NEW_ID");
                    $this->db->from("LAP_JUMLAH_PENGGUNAAN_AIR");
                    $qry = $this->db->get();
                    foreach ($qry->result() as $row) {
                        $id = $row->NEW_ID;
                    }
                    return $id;
                }

                break;
            case 'tirto':
                $this->db->select("LJDTRS_ID");
                $this->db->from("LAP_JUMLAH_DISTRIBUSI_TIRTO_RS");
                $qry = $this->db->get();
                if ($qry->num_rows() < 1) {
                    return '01';
                } else {
                    // $this->db->select("to_char(mod(max(to_number(LJDTRS_ID,'99'))+1, 100),'FM00') AS NEW_ID");
                    $this->db->select("(to_number(max(LJDTRS_ID)) + 1) AS NEW_ID");
                    $this->db->from("LAP_JUMLAH_DISTRIBUSI_TIRTO_RS");
                    $qry = $this->db->get();
                    foreach ($qry->result() as $row) {
                        $id = $row->NEW_ID;
                    }
                    return $id;
                }

                break;
            case 'kunjungan_eksternal':
                $this->db->select("LJKE_ID");
                $this->db->from("LAP_JUMLAH_KUNJ_EKSTERNAL");
                $qry = $this->db->get();
                if ($qry->num_rows() < 1) {
                    return '01';
                } else {
                    // $this->db->select("to_char(mod(max(to_number(LJKE_ID,'99'))+1, 100),'FM00') AS NEW_ID");
                    $this->db->select("(to_number(max(LJKE_ID)) + 1) AS NEW_ID");
                    $this->db->from("LAP_JUMLAH_KUNJ_EKSTERNAL");
                    $qry = $this->db->get();
                    foreach ($qry->result() as $row) {
                        $id = $row->NEW_ID;
                    }
                    return $id;
                }

                break;
        }
    }

    public function check_data($param)
    {
        switch ($param['segment']) {
            case 'parkir':
                $this->db->select('LJPRS_ID');
                $this->db->select("TO_CHAR(LJPRS_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJPRS_JENIS_PARKIR');
                $this->db->select('LJPRS_JENIS_KENDARAAN');
                $this->db->select('LJPRS_JML_MASUK');
                $this->db->select('LJPRS_JML_KELUAR');
                $this->db->select('LJPRS_IS_VERIF');
                $this->db->select('LJPRS_USER_VERIF');
                $this->db->select("TO_CHAR(LJPRS_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_PARKIR_RS');
                $this->db->where("LJPRS_TGL = TO_DATE('$param[tgl_check]', 'DD-MM-YYYY')");
                $this->db->where('LJPRS_JENIS_PARKIR', $param['jenis_check']);
                $this->db->where('LJPRS_JENIS_KENDARAAN', $param['kendaraan_check']);
                return $this->db->get();

                break;
            case 'laundry':
                $this->db->select('LJTL_ID');
                $this->db->select("TO_CHAR(LJTL_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJTL_JML_PELANGGAN');
                $this->db->select('LJTL_JML_LOUNDRY');
                $this->db->select('LJTL_IS_VERIF');
                $this->db->select('LJTL_USER_VERIF');
                $this->db->select("TO_CHAR(LJTL_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_TRANSAKSI_LOUNDRY');
                $this->db->where("LJTL_TGL = TO_DATE('$param[tgl_check]', 'DD-MM-YYYY')");
                return $this->db->get();

                break;
            case 'fotocopy':
                $this->db->select('LJTF_ID');
                $this->db->select("TO_CHAR(LJTF_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJTF_JML_LEMBAR');
                $this->db->select('LJTF_IS_VERIF');
                $this->db->select('LJTF_USER_VERIF');
                $this->db->select("TO_CHAR(LJTF_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_TRANSAKSI_FOTOKOPI');
                $this->db->where("LJTF_TGL = TO_DATE('$param[tgl_check]', 'DD-MM-YYYY')");
                return $this->db->get();

                break;
            case 'ruang_tunggu':
                $this->db->select('LJRTP_ID');
                $this->db->select("TO_CHAR(LJRTP_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJRTP_JML_PENGGUNA');
                $this->db->select('LJRTP_IS_VERIF');
                $this->db->select('LJRTP_USER_VERIF');
                $this->db->select("TO_CHAR(LJRTP_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_RUANG_TUNGGU_PAS');
                $this->db->where("LJRTP_TGL = TO_DATE('$param[tgl_check]', 'DD-MM-YYYY')");
                return $this->db->get();

                break;
            case 'penghuni_ruang_tunggu':
                $this->db->select('LJPRP_ID');
                $this->db->select("TO_CHAR(LJPRP_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJPRP_JML_PENGHUNI');
                $this->db->select('LJPRP_IS_VERIF');
                $this->db->select('LJPRP_USER_VERIF');
                $this->db->select("TO_CHAR(LJPRP_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_PENGHUNI_RUANG_PAS');
                $this->db->where("LJPRP_TGL = TO_DATE('$param[tgl_check]', 'DD-MM-YYYY')");
                return $this->db->get();

                break;
            case 'limbah':
                $this->db->select('LJPL_ID');
                $this->db->select("TO_CHAR(LJPL_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJPL_JML_LIMBAH_CAIR');
                $this->db->select('LJPL_JML_LIMBAH_PADAT_DOMESTIK');
                $this->db->select('LJPL_JML_LIMBAH_PADAT_INFEKSIU');
                $this->db->select('LJPL_IS_VERIF');
                $this->db->select('LJPL_USER_VERIF');
                $this->db->select("TO_CHAR(LJPL_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_PENGOLAHAN_LIMBAH');
                $this->db->where("LJPL_TGL = TO_DATE('$param[tgl_check]', 'DD-MM-YYYY')");
                return $this->db->get();

                break;
            case 'air':
                $this->db->select('LJPA_ID');
                $this->db->select("TO_CHAR(LJPA_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJPA_JML_PENGGUNAAN_AIR');
                $this->db->select('LJPA_IS_VERIF');
                $this->db->select('LJPA_USER_VERIF');
                $this->db->select("TO_CHAR(LJPA_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_PENGGUNAAN_AIR');
                $this->db->where("LJPA_TGL = TO_DATE('$param[tgl_check]', 'DD-MM-YYYY')");
                return $this->db->get();

                break;
            case 'tirto':
                $this->db->select('LJDTRS_ID');
                $this->db->select("TO_CHAR(LJDTRS_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJDTRS_JML_DISTRIBUSI');
                $this->db->select('LJDTRS_IS_VERIF');
                $this->db->select('LJDTRS_USER_VERIF');
                $this->db->select("TO_CHAR(LJDTRS_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_DISTRIBUSI_TIRTO_RS');
                $this->db->where("LJDTRS_TGL = TO_DATE('$param[tgl_check]', 'DD-MM-YYYY')");
                return $this->db->get();

                break;
            case 'kunjungan_eksternal':
                $this->db->select('LJKE_ID');
                $this->db->select("TO_CHAR(LJKE_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJKE_JML_KUNJUNGAN');
                $this->db->select('LJKE_IS_VERIF');
                $this->db->select('LJKE_USER_VERIF');
                $this->db->select("TO_CHAR(LJKE_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_KUNJ_EKSTERNAL');
                $this->db->where("LJKE_TGL = TO_DATE('$param[tgl_check]', 'DD-MM-YYYY')");
                return $this->db->get();

                break;
            case 'hasil_survey_pelanggan':
                $tgl = "01-".$param['tgl_check'];
                $this->db->select('LHSP_ID');
                $this->db->select("TO_CHAR(LHSP_BULAN, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('MST_UNIT_MSU_KODE');
                $this->db->select('MST_UNIT_INST_MINS_KODE');
                $this->db->from('LAP_HASIL_SURVEY_PELANGGAN');
                $this->db->where("LHSP_BULAN = TO_DATE('$tgl', 'DD-MM-YYYY')");
                $this->db->where("LHSP_ID !=",$param['id_check']);
                if(!empty($param['jenis_check'])){
                    if($param['jenis_check'] == '1'){
                        if(!empty($param['mst_unit_msu_check'])){
                            $this->db->where("MST_UNIT_MSU_KODE =", $param['mst_unit_msu_check']);
                        }
                    }else if($param['jenis_check'] == '2'){
                        if(!empty($param['mst_unit_msu_check'])){
                            $this->db->where("MST_UNIT_INST_MINS_KODE =", $param['mst_unit_msu_check']);
                        }
                    }
                }
                return $this->db->get();

                break;
            default:
                return false;
        }
    }

    public function search_data($param)
    {
        switch ($param['segment']) {
            case 'parkir':
                $this->db->select('LJPRS_ID');
                $this->db->select("TO_CHAR(LJPRS_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJPRS_JENIS_PARKIR');
                $this->db->select('LJPRS_JENIS_KENDARAAN');
                $this->db->select('LJPRS_JML_MASUK');
                $this->db->select('LJPRS_JML_KELUAR');
                $this->db->select('LJPRS_IS_VERIF');
                $this->db->select('LJPRS_USER_VERIF');
                $this->db->select("TO_CHAR(LJPRS_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_PARKIR_RS');
                if (isset($param['tgl'])) {
                    $tgl = $param['tgl'];
                    $this->db->where("LJPRS_TGL = TO_DATE('$tgl', 'DD-MM-YYYY')");
                }
                if (isset($param['jenis']) && $param['jenis'] != '999') {
                    $this->db->where('LJPRS_JENIS_PARKIR', $param['jenis']);
                }
                if (isset($param['verif']) && $param['verif'] != '999') {
                    $this->db->where('LJPRS_IS_VERIF', $param['verif']);
                }
                return $this->db->get();

                break;
            case 'laundry':
                $this->db->select('LJTL_ID');
                $this->db->select("TO_CHAR(LJTL_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJTL_JML_PELANGGAN');
                $this->db->select('LJTL_JML_LOUNDRY');
                $this->db->select('LJTL_IS_VERIF');
                $this->db->select('LJTL_USER_VERIF');
                $this->db->select("TO_CHAR(LJTL_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_TRANSAKSI_LOUNDRY');
                if (isset($param['tgl'])) {
                    $tgl = $param['tgl'];
                    $this->db->where("LJTL_TGL = TO_DATE('$tgl', 'DD-MM-YYYY')");
                }
                if (isset($param['verif']) && $param['verif'] != '999') {
                    $this->db->where('LJTL_IS_VERIF', $param['verif']);
                }
                return $this->db->get();

                break;
            case 'fotocopy':
                $this->db->select('LJTF_ID');
                $this->db->select("TO_CHAR(LJTF_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJTF_JML_LEMBAR');
                $this->db->select('LJTF_IS_VERIF');
                $this->db->select('LJTF_USER_VERIF');
                $this->db->select("TO_CHAR(LJTF_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_TRANSAKSI_FOTOKOPI');
                if (isset($param['tgl'])) {
                    $tgl = $param['tgl'];
                    $this->db->where("LJTF_TGL = TO_DATE('$tgl', 'DD-MM-YYYY')");
                }
                if (isset($param['verif']) && $param['verif'] != '999') {
                    $this->db->where('LJTF_IS_VERIF', $param['verif']);
                }
                return $this->db->get();

                break;
            case 'ruang_tunggu':
                $this->db->select('LJRTP_ID');
                $this->db->select("TO_CHAR(LJRTP_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJRTP_JML_PENGGUNA');
                $this->db->select('LJRTP_IS_VERIF');
                $this->db->select('LJRTP_USER_VERIF');
                $this->db->select("TO_CHAR(LJRTP_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_RUANG_TUNGGU_PAS');
                if (isset($param['tgl'])) {
                    $tgl = $param['tgl'];
                    $this->db->where("LJRTP_TGL = TO_DATE('$tgl', 'DD-MM-YYYY')");
                }
                if (isset($param['verif']) && $param['verif'] != '999') {
                    $this->db->where('LJRTP_IS_VERIF', $param['verif']);
                }
                return $this->db->get();

                break;
            case 'penghuni_ruang_tunggu':
                $this->db->select('LJPRP_ID');
                $this->db->select("TO_CHAR(LJPRP_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJPRP_JML_PENGHUNI');
                $this->db->select('LJPRP_IS_VERIF');
                $this->db->select('LJPRP_USER_VERIF');
                $this->db->select("TO_CHAR(LJPRP_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_PENGHUNI_RUANG_PAS');
                if (isset($param['tgl'])) {
                    $tgl = $param['tgl'];
                    $this->db->where("LJPRP_TGL = TO_DATE('$tgl', 'DD-MM-YYYY')");
                }
                if (isset($param['verif']) && $param['verif'] != '999') {
                    $this->db->where('LJPRP_IS_VERIF', $param['verif']);
                }
                return $this->db->get();

                break;
            case 'limbah':
                $this->db->select('LJPL_ID');
                $this->db->select("TO_CHAR(LJPL_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJPL_JML_LIMBAH_CAIR');
                $this->db->select('LJPL_JML_LIMBAH_PADAT_DOMESTIK');
                $this->db->select('LJPL_JML_LIMBAH_PADAT_INFEKSIU');
                $this->db->select('LJPL_IS_VERIF');
                $this->db->select('LJPL_USER_VERIF');
                $this->db->select("TO_CHAR(LJPL_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_PENGOLAHAN_LIMBAH');
                if (isset($param['tgl'])) {
                    $tgl = $param['tgl'];
                    $this->db->where("LJPL_TGL = TO_DATE('$tgl', 'DD-MM-YYYY')");
                }
                if (isset($param['verif']) && $param['verif'] != '999') {
                    $this->db->where('LJPL_IS_VERIF', $param['verif']);
                }
                return $this->db->get();

                break;
            case 'air':
                $this->db->select('LJPA_ID');
                $this->db->select("TO_CHAR(LJPA_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJPA_JML_PENGGUNAAN_PDAM');
                $this->db->select('LJPA_JML_PENGGUNAAN_AIR_BOR');
                $this->db->select('LJPA_JML_PENGGUNAAN_AIR');
                $this->db->select('LJPA_IS_VERIF');
                $this->db->select('LJPA_USER_VERIF');
                $this->db->select("TO_CHAR(LJPA_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_PENGGUNAAN_AIR');
                if (isset($param['tgl'])) {
                    $tgl = $param['tgl'];
                    $this->db->where("LJPA_TGL = TO_DATE('$tgl', 'DD-MM-YYYY')");
                }
                if (isset($param['verif']) && $param['verif'] != '999') {
                    $this->db->where('LJPA_IS_VERIF', $param['verif']);
                }
                return $this->db->get();

                break;
            case 'tirto':
                $this->db->select('LJDTRS_ID');
                $this->db->select("TO_CHAR(LJDTRS_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJDTRS_JML_DISTRIBUSI');
                $this->db->select('LJDTRS_IS_VERIF');
                $this->db->select('LJDTRS_USER_VERIF');
                $this->db->select("TO_CHAR(LJDTRS_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_DISTRIBUSI_TIRTO_RS');
                if (isset($param['tgl'])) {
                    $tgl = $param['tgl'];
                    $this->db->where("LJDTRS_TGL = TO_DATE('$tgl', 'DD-MM-YYYY')");
                }
                if (isset($param['verif']) && $param['verif'] != '999') {
                    $this->db->where('LJDTRS_IS_VERIF', $param['verif']);
                }
                return $this->db->get();

                break;
            case 'kunjungan_eksternal':
                $this->db->select('LJKE_ID');
                $this->db->select("TO_CHAR(LJKE_TGL, 'DD-MM-YYYY') AS TGL", false);
                $this->db->select('LJKE_JML_KUNJUNGAN');
                $this->db->select('LJKE_IS_VERIF');
                $this->db->select('LJKE_USER_VERIF');
                $this->db->select("TO_CHAR(LJKE_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF", false);
                $this->db->from('LAP_JUMLAH_KUNJ_EKSTERNAL');
                if (isset($param['tgl'])) {
                    $tgl = $param['tgl'];
                    $this->db->where("LJKE_TGL = TO_DATE('$tgl', 'DD-MM-YYYY')");
                }
                if (isset($param['verif']) && $param['verif'] != '999') {
                    $this->db->where('LJKE_IS_VERIF', $param['verif']);
                }
                return $this->db->get();

                break;
            case 'komplain':
                $this->db->select('TPPEL.TPPEL_ID AS ID');
                $this->db->select("TO_CHAR(TPPEL.TPPEL_TGL_PENGADUAN, 'DD-MM-YYYY') AS TGL", FALSE);
                $this->db->select("TPPEL.MST_UNIT_MSU_KODE AS UNIT_KODE");
                $this->db->select("MU.MSU_NAMA AS UNIT_TEXT");
                $this->db->select("TPPEL.MST_PEGAWAI_MPG_KODE_PIC AS NAMA_PIC");
                $this->db->select("TRIM(MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG) AS NAMA_PIC_TEXT", FALSE);
                $this->db->select('TPPEL.REF_JNS_MEDIA_PENGADU_RJMP_KD MEDIA_PENGADUAN');
                $this->db->select('RJMP.RJMP_NAMA AS MEDIA_PENGADUAN_TEXT');
                $this->db->select('TPPEL.REF_JNS_PENGADU_PLGN_RJPPAS_KD JENIS_PENGADUAN');
                $this->db->select('RJPPAS.RJPPAS_NAMA JENIS_PENGADUAN_TEXT');
                $this->db->select('TPPEL.TPPEL_URAIAN_PENGADUAN AS URAIAN_PENGADUAN');
                $this->db->select('TPPEL.TPPEL_LEVEL AS GRADING_PENGADUAN');
                $this->db->select("CASE 
                WHEN TPPEL.TPPEL_LEVEL = '1' THEN 'Merah'
                WHEN TPPEL.TPPEL_LEVEL = '2' THEN 'Kuning'
                WHEN TPPEL.TPPEL_LEVEL = '3' THEN 'Hijau' END AS GRADING_PENGADUAN_TEXT", FALSE);
                $this->db->select('TPPEL.TPPEL_STATUS AS STATUS_SELESAI_PENGADUAN');
                $this->db->select("CASE 
                WHEN TPPEL.TPPEL_STATUS = '1' THEN 'Selesai'
                WHEN TPPEL.TPPEL_STATUS = '2' THEN 'Belum Selesai' END AS STATUS_SELESAI_PENGADUAN_TEXT", FALSE);
                $this->db->select("TO_CHAR(TPPEL.TPPEL_TGL_SELESAI, 'DD-MM-YYYY') AS TGL_SELESAI_PENGADUAN", FALSE);
                $this->db->select('TPPEL.TPPEL_KET_SELESAI AS KETERANGAN_SELESAI_PENGADUAN');
                $this->db->select("TO_CHAR(TPPEL.TPPEL_INSERTDATE, 'DD-MM-YYYY') AS INSERTDATE", FALSE);
                $this->db->select('TPPEL.TPPEL_USERINSERT');
                $this->db->select('TPPEL.TPPEL_LASTUPDATE');
                $this->db->select('TPPEL.TPPEL_USERUPDATE');
                $this->db->select('TPPEL_STATUS_PENGADU AS STATUS_PENGADU');
                $this->db->select("CASE 
                WHEN TPPEL_STATUS_PENGADU = 1 THEN 'Pasien'
                WHEN TPPEL_STATUS_PENGADU = 2 THEN 'Pengunjung'
                WHEN TPPEL_STATUS_PENGADU = 3 THEN 'Lainnya'
                ELSE '-' 
                END
                AS STATUS_PENGADU_TEXT");
                $this->db->select('TPPEL_CARA_BAYAR AS CARA_BAYAR_KODE');
                $this->db->select("CASE 
                WHEN TPPEL_CARA_BAYAR = 1 THEN 'BPJS'
                WHEN TPPEL_CARA_BAYAR = 2 THEN 'Asuransi Non Bpjs'
                WHEN TPPEL_CARA_BAYAR = 3 THEN 'Umum' 
                ELSE '-' 
                END
                AS CARA_BAYAR_TEXT");
                $this->db->select('TPPEL_NAMA_PENGADU AS NAMA_PENGADU');
                $this->db->select('TPPEL_NO_HP AS NO_HP_PENGADU');
                $this->db->from('TRANS_PENGADUAN_PELANGGAN TPPEL');
                $this->db->join('REF_JENIS_MEDIA_PENGADUAN RJMP', 'RJMP.RJMP_KODE = TPPEL.REF_JNS_MEDIA_PENGADU_RJMP_KD', 'LEFT');
                $this->db->join('REF_JENIS_PENGADUAN_PELANGGAN RJPPAS', 'RJPPAS.RJPPAS_KODE = TPPEL.REF_JNS_PENGADU_PLGN_RJPPAS_KD', 'LEFT');
                $this->db->join('MST_UNIT MU', 'MU.MSU_KODE = TPPEL.MST_UNIT_MSU_KODE', 'LEFT');
                $this->db->join('MST_PEGAWAI MP', 'MP.MPG_KODE = TPPEL.MST_PEGAWAI_MPG_KODE_PIC', 'LEFT');
                $this->db->order_by('TPPEL.TPPEL_TGL_PENGADUAN DESC');

                if (!empty($param['tgl_search_awal']) && !empty($param['tgl_search_akhir'])) {
                    $tgl_awal = $param['tgl_search_awal'];
                    $tgl_akhir = $param['tgl_search_akhir'];
                    $this->db->where("TPPEL_TGL_PENGADUAN BETWEEN TO_DATE('$tgl_awal', 'DD-MM-YYYY') AND TO_DATE('$tgl_akhir', 'DD-MM-YYYY')");
                }
                if (!empty($param['media_pengaduan'])) {
                    $media = $param['media_pengaduan'];
                    $this->db->where("REF_JNS_MEDIA_PENGADU_RJMP_KD = '$media'");
                }
                if (!empty($param['jenis_pengaduan'])) {
                    $jenis = $param['jenis_pengaduan'];
                    $this->db->where("REF_JNS_PENGADU_PLGN_RJPPAS_KD = '$jenis'");
                }
                if (!empty($param['grading_pengaduan'])) {
                    $grading = $param['grading_pengaduan'];
                    $this->db->where("TPPEL_LEVEL = '$grading'");
                }
                if (!empty($param['status_selesai_pengaduan'])) {
                    $status_selesai = $param['status_selesai_pengaduan'];
                    $this->db->where("TPPEL_STATUS = '$status_selesai'");
                }
                if (!empty($param['satker_search']) && $param['satker_search'] != 'null') {
                    $satker_search = $param['satker_search'];
                    $this->db->where("TPPEL.MST_UNIT_MSU_KODE = '$satker_search'");
                }
                return $this->db->get();
                // $query = $this->db->get();
                // return $this->db->last_query();
                break;
            case 'pkpt':
                $this->db->select('TRANS_LAPORAN_PKPT_TLPKPT_ID');
                $this->db->select("COUNT(TRANS_LAPORAN_PKPT_TLPKPT_ID) AS JML_REKOMENDASI");
                $this->db->from("TRANS_REKOMENDASI_LAP_PKPT TRLP");
                $this->db->group_by("TRANS_LAPORAN_PKPT_TLPKPT_ID");

                $subquery = $this->db->_compile_select();

                $this->db->_reset_select();

                $this->db->select('TRANS_LAPORAN_PKPT_TLPKPT_ID');
                $this->db->select("COUNT(TRANS_LAPORAN_PKPT_TLPKPT_ID) AS JML_REKOMENDASI");
                $this->db->from("TRANS_REKOMENDASI_LAP_PKPT TRLP");
                $this->db->where("TRLPKPT_STATUS_REKOMENDASI", '1');
                $this->db->group_by("TRANS_LAPORAN_PKPT_TLPKPT_ID");

                $subquery2 = $this->db->_compile_select();

                $this->db->_reset_select();

                $this->db->select('TLPKPT.TLPKPT_ID AS ID');
                $this->db->select('TLPKPT.TLPKPT_SUMBER_PKPT AS PKPT');
                $this->db->select("CASE 
                WHEN TLPKPT.TLPKPT_SUMBER_PKPT = '1' THEN 'BPK'
                WHEN TLPKPT.TLPKPT_SUMBER_PKPT = '2' THEN 'BPKP'
                WHEN TLPKPT.TLPKPT_SUMBER_PKPT = '3' THEN 'KAP'
                WHEN TLPKPT.TLPKPT_SUMBER_PKPT = '4' THEN 'ITJEN'
                WHEN TLPKPT.TLPKPT_SUMBER_PKPT = '5' THEN 'SPI'
                END AS PKPT_TEXT");
                $this->db->select("TO_CHAR(TLPKPT.TLPKPT_TANGGAL_TEMUAN, 'DD-MM-YYYY') AS TGL", FALSE);
                $this->db->select("TLPKPT.TLPKPT_KET_TEMUAN AS TEMUAN");
                $this->db->select("TLPKPT.MST_UNIT_MSU_KODE_PIC AS SATKER_PIC");
                $this->db->select("MU.MSU_NAMA AS SATKER_PIC_TEXT");
                $this->db->select("TLPKPT.TLPKPT_STATUS_TEMUAN AS STATUS_SELESAI");
                $this->db->select("CASE
                WHEN TLPKPT.TLPKPT_STATUS_TEMUAN = '1' THEN 'SELESAI'
                WHEN TLPKPT.TLPKPT_STATUS_TEMUAN = '2' THEN 'BELUM SELESAI'
                END AS STATUS_SELESAI_TEXT");
                $this->db->select("TLPKPT.TLPKPT_KET_SELESAI AS KETERANGAN_SELESAI");
                $this->db->select("TLPKPT.TLPKPT_FILE_LHP AS FILE_LHP");
                $this->db->select("TLPKPT.TLPKPT_FILE_SPI AS FILE_SPI");
                $this->db->select("TLPKPT.TLPKPT_FILE_PIC_TL AS FILE_PIC");
                $this->db->select("TLPKPT.SET_FILE_SHAR_SERV_SFSSERV_KOD AS KODE_SERVER_FILE");
                $this->db->select("NVL(SUB_TRLP.JML_REKOMENDASI,0) AS JML_REKOMENDASI");
                $this->db->select("NVL(SUB_TRLP2.JML_REKOMENDASI,0) AS JML_REKOMENDASI_SELESAI");
                $this->db->from("TRANS_LAPORAN_PKPT TLPKPT");
                $this->db->join("MST_UNIT MU", "MU.MSU_KODE = TLPKPT.MST_UNIT_MSU_KODE_PIC", "LEFT");
                $this->db->join("($subquery) SUB_TRLP", "SUB_TRLP.TRANS_LAPORAN_PKPT_TLPKPT_ID = TLPKPT.TLPKPT_ID", "LEFT");
                $this->db->join("($subquery2) SUB_TRLP2", "SUB_TRLP2.TRANS_LAPORAN_PKPT_TLPKPT_ID = TLPKPT.TLPKPT_ID", "LEFT");

                if (!empty($param['tgl_search_awal']) && !empty($param['tgl_search_akhir'])) {
                    $tgl_awal = $param['tgl_search_awal'];
                    $tgl_akhir = $param['tgl_search_akhir'];
                    $this->db->where("TLPKPT.TLPKPT_TANGGAL_TEMUAN BETWEEN TO_DATE('$tgl_awal', 'DD-MM-YYYY') AND TO_DATE('$tgl_akhir', 'DD-MM-YYYY')");
                }
                if (!empty($param['select_pkpt_search'])) {
                    $pkpt = $param['select_pkpt_search'];
                    $this->db->where("TLPKPT.TLPKPT_SUMBER_PKPT = '$pkpt'");
                }
                if (!empty($param['satker_pic_search'])) {
                    $satker = $param['satker_pic_search'];
                    $this->db->where("TLPKPT.MST_UNIT_MSU_KODE_PIC = '$satker'");
                }
                if (!empty($param['status_selesai_search'])) {
                    $status = $param['status_selesai_search'];
                    $this->db->where("TLPKPT.TLPKPT_STATUS_TEMUAN = '$status'");
                }

                return $this->db->get();
                break;
            case 'manajemen_resiko':

                $this->db->select("TLMR_ID AS ID");
                $this->db->select("MST_UNIT_MSU_KODE AS SATKER");
                $this->db->select("MU.MSU_NAMA AS SATKER_TEXT");
                $this->db->select("TLMR.TLMR_NAMA_PERNYATAAN_RESIKO AS PERNYATAAN_RESIKO");
                $this->db->select("TLMR.TLMR_NILAI_DAMPAK_RESIKO_AWAL AS SKOR_DAMPAK_AWAL");
                $this->db->select("TLMR.TLMR_NILAI_PROB_RESIKO_AWAL AS SKOR_PROBABILITAS_AWAL");
                $this->db->select("TLMR.TLMR_NILAI_SCORE_RESIKO_AWAL AS SKORING_AWAL");
                $this->db->select("TLMR_NILAI_DAMPAK_TW1 AS SKOR_DAMPAK_TW1");
                $this->db->select("TLMR_NILAI_PROB_TW1 AS SKOR_PROBABILITAS_TW1");
                $this->db->select("TLMR_NILAI_SCORE_TW1 AS SKORING_TW1");
                $this->db->select("TLMR_NILAI_DAMPAK_TW2 AS SKOR_DAMPAK_TW2");
                $this->db->select("TLMR_NILAI_PROB_TW2 AS SKOR_PROBABILITAS_TW2");
                $this->db->select("TLMR_NILAI_SCORE_TW2 AS SKORING_TW2");
                $this->db->select("TLMR_NILAI_DAMPAK_TW3 AS SKOR_DAMPAK_TW3");
                $this->db->select("TLMR_NILAI_PROB_TW3 AS SKOR_PROBABILITAS_TW3");
                $this->db->select("TLMR_NILAI_SCORE_TW3 AS SKORING_TW3");
                $this->db->select("TLMR_NILAI_DAMPAK_TW4 AS SKOR_DAMPAK_TW4");
                $this->db->select("TLMR_NILAI_PROB_TW4 AS SKOR_PROBABILITAS_TW4");
                $this->db->select("TLMR_NILAI_SCORE_TW4 AS SKORING_TW4");
                $this->db->select("TO_CHAR(TLMR.TLMR_INSERTDATE, 'DD-MM-YYYY') AS INSERTDATE", FALSE);
                $this->db->select("TLMR.TLMR_USERINSERT AS USERINSERT");
                $this->db->select("TO_CHAR(TLMR.TLMR_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE", FALSE);
                $this->db->select("TLMR.TLMR_USERUPDATE AS USERUPDATE");
                $this->db->select("TO_CHAR(TLMR.TLMR_TAHUN, 'YYYY') AS TAHUN_RESIKO", FALSE);
                $this->db->from("TRANS_LAP_MANAJEMEN_RESIKO TLMR");
                $this->db->where("TLMR.MST_UNIT_MSU_KODE IS NOT NULL");
                $this->db->join("MST_UNIT MU", "TLMR.MST_UNIT_MSU_KODE = MU.MSU_KODE", 'LEFT');
                $this->db->order_by("TO_CHAR(TLMR.TLMR_TAHUN, 'YYYY') DESC");
                $this->db->order_by("MU.MSU_NAMA ASC");
                $this->db->order_by("TLMR.TLMR_NAMA_PERNYATAAN_RESIKO ASC");
                if ($param['tahun_resiko_search']) {
                    $this->db->where("TO_CHAR(TLMR.TLMR_TAHUN, 'YYYY') =", $param['tahun_resiko_search']);
                }
                if ($param['satker_search']) {
                    $this->db->where("MST_UNIT_MSU_KODE", $param['satker_search']);
                }
                $query = $this->db->get();
                return $query;
                break;
            case 'manajemen_resiko_rs':

                $this->db->select("TLMR_ID AS ID");
                $this->db->select("TLMR.TLMR_NAMA_PERNYATAAN_RESIKO AS PERNYATAAN_RESIKO");
                $this->db->select("TLMR.TLMR_NILAI_DAMPAK_RESIKO_AWAL AS SKOR_DAMPAK_AWAL");
                $this->db->select("TLMR.TLMR_NILAI_PROB_RESIKO_AWAL AS SKOR_PROBABILITAS_AWAL");
                $this->db->select("TLMR.TLMR_NILAI_SCORE_RESIKO_AWAL AS SKORING_AWAL");
                $this->db->select("TLMR_NILAI_DAMPAK_TW1 AS SKOR_DAMPAK_TW1");
                $this->db->select("TLMR_NILAI_PROB_TW1 AS SKOR_PROBABILITAS_TW1");
                $this->db->select("TLMR_NILAI_SCORE_TW1 AS SKORING_TW1");
                $this->db->select("TLMR_NILAI_DAMPAK_TW2 AS SKOR_DAMPAK_TW2");
                $this->db->select("TLMR_NILAI_PROB_TW2 AS SKOR_PROBABILITAS_TW2");
                $this->db->select("TLMR_NILAI_SCORE_TW2 AS SKORING_TW2");
                $this->db->select("TLMR_NILAI_DAMPAK_TW3 AS SKOR_DAMPAK_TW3");
                $this->db->select("TLMR_NILAI_PROB_TW3 AS SKOR_PROBABILITAS_TW3");
                $this->db->select("TLMR_NILAI_SCORE_TW3 AS SKORING_TW3");
                $this->db->select("TLMR_NILAI_DAMPAK_TW4 AS SKOR_DAMPAK_TW4");
                $this->db->select("TLMR_NILAI_PROB_TW4 AS SKOR_PROBABILITAS_TW4");
                $this->db->select("TLMR_NILAI_SCORE_TW4 AS SKORING_TW4");
                $this->db->select("TO_CHAR(TLMR.TLMR_INSERTDATE, 'DD-MM-YYYY') AS INSERTDATE", FALSE);
                $this->db->select("TLMR.TLMR_USERINSERT AS USERINSERT");
                $this->db->select("TO_CHAR(TLMR.TLMR_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE", FALSE);
                $this->db->select("TLMR.TLMR_USERUPDATE AS USERUPDATE");
                $this->db->select("TO_CHAR(TLMR.TLMR_TAHUN, 'YYYY') AS TAHUN_RESIKO", FALSE);
                $this->db->from("TRANS_LAP_MANAJEMEN_RESIKO TLMR");
                $this->db->where("TLMR.MST_UNIT_MSU_KODE IS NULL");
                $this->db->order_by("TO_CHAR(TLMR.TLMR_TAHUN, 'YYYY') DESC");
                $this->db->order_by("TLMR.TLMR_NAMA_PERNYATAAN_RESIKO ASC");
                if ($param['tahun_resiko_search']) {
                    $this->db->where("TO_CHAR(TLMR.TLMR_TAHUN, 'YYYY') =", $param['tahun_resiko_search']);
                }
                $query = $this->db->get();
                return $query;
                break;

            case 'hasil_survey_pelanggan':
                $this->db->select("LHSP.LHSP_ID AS ID");
                $this->db->select("TO_CHAR(LHSP.LHSP_BULAN, 'MM-YYYY') AS TGL", FALSE);
                $this->db->select("TO_CHAR(LHSP.LHSP_BULAN, 'Month') AS TGL_TEXT", FALSE);
                $this->db->select("TO_CHAR(LHSP.LHSP_BULAN, 'YYYY') AS TAHUN_TEXT", FALSE);
                $this->db->select("LHSP.MST_UNIT_MSU_KODE AS MASTER_UNIT");
                $this->db->select("LHSP.LHSP_NILAI_IKM_KUMULATIF AS LHSP_NILAI_IKM_KUMULATIF");
                $this->db->select("LHSP.LHSP_NILAI_MUTU AS LHSP_NILAI_MUTU");
                $this->db->select("LHSP.LHSP_NILAI_KINERJA AS LHSP_NILAI_KINERJA");

                $this->db->select("LHSP.LHSP_JML_RESPONDEN AS LHSP_JML_RESPONDEN");
                $this->db->select("LHSP.LHSP_NILAI_PERSYARATAN AS LHSP_NILAI_PERSYARATAN");
                $this->db->select("LHSP.LHSP_NILAI_PROSEDUR AS LHSP_NILAI_PROSEDUR");
                $this->db->select("LHSP.LHSP_NILAI_KECEPATAN AS LHSP_NILAI_KECEPATAN");
                $this->db->select("LHSP.LHSP_NILAI_BIAYA AS LHSP_NILAI_BIAYA");
                $this->db->select("LHSP.LHSP_NILAI_SESUAI_PRODUK AS LHSP_NILAI_SESUAI_PRODUK");
                $this->db->select("LHSP.LHSP_NILAI_KOMPETENSI_PLKS AS LHSP_NILAI_KOMPETENSI_PLKS");
                $this->db->select("LHSP.LHSP_NILAI_PERILAKU_PLKS AS LHSP_NILAI_PERILAKU_PLKS");
                $this->db->select("LHSP.LHSP_NILAI_PENANGANAN_SARAN AS LHSP_NILAI_PENANGANAN_SARAN");
                $this->db->select("LHSP.LHSP_NILAI_SARANA_PRASARANA AS LHSP_NILAI_SARANA_PRASARANA");
                $this->db->select("TO_CHAR(LHSP.LHSP_LASTUPDATE, 'DD-MM-YYYY') AS TGL_UPDATE", FALSE);
                $this->db->select("CASE 
                WHEN LHSP.MST_UNIT_MSU_KODE IS NOT NULL THEN 'Master Unit'
                WHEN LHSP.MST_UNIT_INST_MINS_KODE IS NOT NULL THEN 'Master Instansi'
                ELSE ''
                END AS JENIS_UNIT_NAME");
                $this->db->select("CASE 
                WHEN LHSP.MST_UNIT_MSU_KODE IS NOT NULL THEN '1'
                WHEN LHSP.MST_UNIT_INST_MINS_KODE IS NOT NULL THEN '2'
                ELSE ''
                END AS JENIS_UNIT_KODE");
                $this->db->select("CASE 
                WHEN LHSP.MST_UNIT_MSU_KODE IS NOT NULL THEN MU.MSU_NAMA
                WHEN LHSP.MST_UNIT_INST_MINS_KODE IS NOT NULL THEN MUL.MINS_NAMA
                ELSE '-'
                END AS UNIT_NAME");
                $this->db->select("CASE 
                WHEN LHSP.MST_UNIT_MSU_KODE IS NOT NULL THEN LHSP.MST_UNIT_MSU_KODE
                WHEN LHSP.MST_UNIT_INST_MINS_KODE IS NOT NULL THEN LHSP.MST_UNIT_INST_MINS_KODE
                ELSE ''
                END AS UNIT_KODE");
                $this->db->select("CASE 
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF >= 88.31 AND LHSP.LHSP_NILAI_IKM_KUMULATIF <=100 THEN 'A'
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF >= 76.61 AND LHSP.LHSP_NILAI_IKM_KUMULATIF <=88.30 THEN 'B'
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF >= 65 AND LHSP.LHSP_NILAI_IKM_KUMULATIF <=76.60 THEN 'C'
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF < 65 THEN 'D'
                ELSE ''
                END AS LHSP_NILAI_MUTU_TEXT", FALSE);
                $this->db->select("CASE 
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF >= 88.31 AND LHSP.LHSP_NILAI_IKM_KUMULATIF <=100 THEN 'Sangat Baik'
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF >= 76.61 AND LHSP.LHSP_NILAI_IKM_KUMULATIF <=88.30 THEN 'Baik'
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF >= 65 AND LHSP.LHSP_NILAI_IKM_KUMULATIF <=76.60 THEN 'Kurang Baik'
                WHEN LHSP.LHSP_NILAI_IKM_KUMULATIF < 65 THEN 'Tidak Baik'
                ELSE ''
                END AS LHSP_NILAI_KINERJA_TEXT", FALSE);
                $this->db->from("LAP_HASIL_SURVEY_PELANGGAN LHSP");
                $this->db->join("MST_UNIT MU", "LHSP.MST_UNIT_MSU_KODE = MU.MSU_KODE", 'LEFT');
                $this->db->join("MST_UNIT_INSTALASI MUL", "LHSP.MST_UNIT_INST_MINS_KODE = MUL.MINS_KODE", 'LEFT');
                $this->db->order_by("TO_CHAR(LHSP.LHSP_LASTUPDATE, 'DD-YYYY') DESC");
                // $this->db->order_by("LHSP.LHSP_ID ASC");
                $this->db->order_by("TO_CHAR(LHSP.LHSP_BULAN, 'YYYY') ASC");
                $this->db->order_by("TO_CHAR(LHSP.LHSP_BULAN, 'MM') ASC");
                if(!empty($param['tgl']) && !empty($param['tgl_akhir'])){
                    $tgl_awal = '01-'.$param['tgl'];
                    $tgl_akhir = '01-'.$param['tgl_akhir'];
                    $this->db->where("LHSP.LHSP_BULAN BETWEEN TO_DATE('$tgl_awal', 'DD-MM-YYYY') AND TO_DATE('$tgl_akhir', 'DD-MM-YYYY')");
                }
                if(!empty($param['jenis'])){
                    if($param['jenis'] == '1'){
                        $this->db->where("LHSP.MST_UNIT_MSU_KODE IS NOT NULL");
                        if(!empty($param['verif'])){
                            $this->db->where("LHSP.MST_UNIT_MSU_KODE =", $param['verif']);
                        }
                    }else if($param['jenis'] == '2'){
                        $this->db->where("LHSP.MST_UNIT_INST_MINS_KODE IS NOT NULL");
                        if(!empty($param['verif'])){
                            $this->db->where("LHSP.MST_UNIT_INST_MINS_KODE =", $param['verif']);
                        }
                    }
                }
                $query = $this->db->get();
                return $query;
                break;
            default:
                return false;
        }
    }
    public function getDropdownMediaPengaduan()
    {

        $this->db->select('RJMP.RJMP_KODE AS ID');
        $this->db->select('RJMP.RJMP_NAMA AS NAMA');
        $this->db->select("CASE WHEN RJMP.RJMP_PARENT IS NULL THEN '0' ELSE RJMP.RJMP_PARENT END AS PARENT", FALSE);
        $this->db->select('RJMP_PARENT.RJMP_NAMA AS PARENT_TEXT');
        $this->db->from('REF_JENIS_MEDIA_PENGADUAN RJMP');
        $this->db->join('REF_JENIS_MEDIA_PENGADUAN RJMP_PARENT', 'RJMP_PARENT.RJMP_KODE = RJMP.RJMP_PARENT', 'LEFT');
        $this->db->where('RJMP.RJMP_ISAKTIF', '1');
        $this->db->order_by('RJMP.RJMP_NAMA');
        $query = $this->db->get();
        $x = $this->db->last_query();
        // echo '<pre>';var_dump($x);echo '<pre>';die();
        return $query->result_array();
    }
    public function getDropdownJenisPengaduan()
    {

        $this->db->select('RJPPAS.RJPPAS_KODE AS ID');
        $this->db->select('RJPPAS.RJPPAS_NAMA AS NAMA');
        $this->db->select("CASE WHEN RJPPAS.RJPPAS_PARENT IS NULL THEN '0' ELSE RJPPAS.RJPPAS_PARENT END AS PARENT", FALSE);
        $this->db->select('RJPPAS_PARENT.RJPPAS_NAMA AS PARENT_TEXT');
        $this->db->from('REF_JENIS_PENGADUAN_PELANGGAN RJPPAS');
        $this->db->join('REF_JENIS_PENGADUAN_PELANGGAN RJPPAS_PARENT', 'RJPPAS_PARENT.RJPPAS_KODE = RJPPAS.RJPPAS_PARENT', 'LEFT');
        $this->db->where('RJPPAS.RJPPAS_ISAKTIF', '1');
        $this->db->order_by('RJPPAS.RJPPAS_NAMA');
        $query = $this->db->get();
        $x = $this->db->last_query();
        // echo '<pre>';var_dump($x);echo '<pre>';die();
        return $query->result_array();
    }
    public function getNamaUnitById($msu_kode)
    {
        $this->db->select('MSU_NAMA');
        $this->db->where('MSU_KODE', $msu_kode);
        $query = $this->db->get('MST_UNIT');
        $hasil = $query->row_array();
        if ($hasil) {
            return $hasil['MSU_NAMA'];
        } else {
            return '';
        }
    }
    public function getPegawaiByUnit($q, $unit)
    {
        $sql = "SELECT 
        MP.MPG_KODE AS KODE_PEGAWAI
        ,MP.MPG_GELAR_DEPAN AS GELAR_DEPAN
        ,MP.MPG_NAMA AS NAMA_PEGAWAI
        ,MP.MPG_GELAR_BELAKANG AS GELAR_BELAKANG
        ,MP.MPG_NIP  AS NIP
        FROM MST_PEGAWAI MP
        LEFT JOIN (
                        SELECT
                            SUB_TUP.MST_PEGAWAI_MPG_KODE MPG_KODE,
                            SUB_TUP.MST_UNIT_MSU_KODE MSU_KODE,
                            row_number() over (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
                        FROM TRANS_UNIT_PEGAWAI SUB_TUP
                        WHERE SUB_TUP.TUP_ISAKTIF = '1'
                            AND SUB_TUP.TUP_TGL_SKMULAI < SYSDATE
                            AND (SUB_TUP.TUP_TGL_SKAKHIR > SYSDATE OR SUB_TUP.TUP_TGL_SKAKHIR IS NULL)
                    ) TUP ON TUP.MPG_KODE = MP.MPG_KODE AND TUP.RN = 1
        WHERE 
        MP.MPG_ISAKTIF = '1' AND
        TUP.MSU_KODE = '" . $unit . "' AND
        UPPER(MP.MPG_NAMA) LIKE UPPER('%" . $q . "%')";
        $query = $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }
    public function getPegawai($q)
    {
        $sql = "SELECT 
        MP.MPG_KODE AS KODE_PEGAWAI
        ,MP.MPG_GELAR_DEPAN AS GELAR_DEPAN
        ,MP.MPG_NAMA AS NAMA_PEGAWAI
        ,MP.MPG_GELAR_BELAKANG AS GELAR_BELAKANG
        ,MP.MPG_NIP  AS NIP
        FROM MST_PEGAWAI MP
        LEFT JOIN (
                        SELECT
                            SUB_TUP.MST_PEGAWAI_MPG_KODE MPG_KODE,
                            SUB_TUP.MST_UNIT_MSU_KODE MSU_KODE,
                            row_number() over (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
                        FROM TRANS_UNIT_PEGAWAI SUB_TUP
                        WHERE SUB_TUP.TUP_ISAKTIF = '1'
                            AND SUB_TUP.TUP_TGL_SKMULAI < SYSDATE
                            AND (SUB_TUP.TUP_TGL_SKAKHIR > SYSDATE OR SUB_TUP.TUP_TGL_SKAKHIR IS NULL)
                    ) TUP ON TUP.MPG_KODE = MP.MPG_KODE AND TUP.RN = 1
        WHERE 
        MP.MPG_ISAKTIF = '1' AND
        UPPER(MP.MPG_NAMA) LIKE UPPER('%" . $q . "%')";
        $query = $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }
    public function getRekomendasiTemuan($id_temuan)
    {
        $this->db->select('TRLP.TRLPKPT_ID AS ID');
        $this->db->select('TRLP.TRANS_LAPORAN_PKPT_TLPKPT_ID AS ID_TEMUAN');
        $this->db->select('TRLP.TRLPKPT_REKOMENDASI AS REKOMENDASI');
        $this->db->select('TRLP.TRLPKPT_STATUS_REKOMENDASI AS STATUS');
        $this->db->select("CASE 
        WHEN TRLP.TRLPKPT_STATUS_REKOMENDASI = '1' THEN 'SELESAI'
        ELSE 'BELUM SELESAI' END AS STATUS_TEXT", FALSE);
        $this->db->select('TRLP.TRLPKPT_KET_SELESAI AS KETERANGAN');
        $this->db->select("TO_CHAR(TRLP.TRLPKPT_INSERTDATE, 'DD-MM-YYYY') AS INSERTDATE", FALSE);
        $this->db->select("TRLP.TRLPKPT_USERINSERT AS USERINSERT");
        $this->db->select("TO_CHAR(TRLP.TRLPKPT_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE", FALSE);
        $this->db->select("TRLP.TRLPKPT_USERUPDATE AS USERUPDATE");
        $this->db->where('TRLP.TRANS_LAPORAN_PKPT_TLPKPT_ID', $id_temuan);
        $query = $this->db->get('TRANS_REKOMENDASI_LAP_PKPT TRLP');
        return $query->result_array();
    }

    public function getRekomendasiTemuanById($id_rekomendasi)
    {
        $this->db->select('TRLP.TRLPKPT_ID AS ID');
        $this->db->select('TRLP.TRANS_LAPORAN_PKPT_TLPKPT_ID AS ID_TEMUAN');
        $this->db->select('TRLP.TRLPKPT_REKOMENDASI AS REKOMENDASI');
        $this->db->select('TRLP.TRLPKPT_STATUS_REKOMENDASI AS STATUS');
        $this->db->select("CASE 
        WHEN TRLP.TRLPKPT_STATUS_REKOMENDASI = '1' THEN 'SELESAI'
        ELSE 'BELUM SELESAI' END AS STATUS_TEXT", FALSE);
        $this->db->select('TRLP.TRLPKPT_KET_SELESAI AS KETERANGAN');
        $this->db->select("TO_CHAR(TRLP.TRLPKPT_INSERTDATE, 'DD-MM-YYYY') AS INSERTDATE", FALSE);
        $this->db->select("TRLP.TRLPKPT_USERINSERT AS USERINSERT");
        $this->db->select("TO_CHAR(TRLP.TRLPKPT_LASTUPDATE, 'DD-MM-YYYY') AS LASTUPDATE", FALSE);
        $this->db->select("TRLP.TRLPKPT_USERUPDATE AS USERUPDATE");
        $this->db->where('TRLP.TRLPKPT_ID', $id_rekomendasi);
        $query = $this->db->get('TRANS_REKOMENDASI_LAP_PKPT TRLP');
        return $query->row_array();
    }

    public function simpanRekomendasiTemuanBatch($data, $id_temuan)
    {
        foreach ($data as $key => $value) {
            $id_generated = $this->ora_get_guid();
            $this->db->set('TRLPKPT_ID', $id_generated);
            $this->db->set('TRANS_LAPORAN_PKPT_TLPKPT_ID', $id_temuan);
            $this->db->set('TRLPKPT_REKOMENDASI', $value['REKOMENDASI']);
            $this->db->set('TRLPKPT_STATUS_REKOMENDASI', $value['STATUS']);
            $this->db->set('TRLPKPT_KET_SELESAI', $value['KETERANGAN']);
            $this->db->set('TRLPKPT_INSERTDATE', 'SYSDATE', FALSE);
            $this->db->set('TRLPKPT_USERINSERT', $this->session->userdata('userid'));
            $this->db->set('TRLPKPT_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('TRLPKPT_USERUPDATE', $this->session->userdata('userid'));
            $this->db->insert('TRANS_REKOMENDASI_LAP_PKPT');
        }
        return TRUE;
        // $data_batch = array();
        // foreach ($data as $key => $value) {
        //     $id_generated = $this->ora_get_guid();
        //     $data_batch[] = array(
        //         'TRLPKPT_ID' => $id_generated,
        //         'TRANS_LAPORAN_PKPT_TLPKPT_ID'=>$id_temuan,
        //         'TRLPKPT_REKOMENDASI'=>$value['REKOMENDASI'],
        //         'TRLPKPT_STATUS_REKOMENDASI'=>$value['STATUS'],
        //         'TRLPKPT_KET_SELESAI'=>$value['KETERANGAN'],
        //         'TRLPKPT_INSERTDATE'=>date('d-M-Y h:i:s'),
        //         'TRLPKPT_USERINSERT'=>$this->session->userdata('userid'),
        //         'TRLPKPT_LASTUPDATE'=>date('d-M-Y h:i:s'),
        //         'TRLPKPT_USERUPDATE'=>$this->session->userdata('userid')
        //     );
        // }
        // if($data_batch){
        //     $this->db->insert_batch('TRANS_REKOMENDASI_LAP_PKPT', $data_batch);
        //     return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
        // }
        // else{
        //     return FALSE;
        // }
    }
    public function simpanEditRekomendasi($param)
    {
        $this->db->set('TRLPKPT_REKOMENDASI', $param['edit_rekomendasi']);
        $this->db->set('TRLPKPT_STATUS_REKOMENDASI', $param['edit_status']);
        $this->db->set('TRLPKPT_KET_SELESAI', $param['edit_keterangan']);
        $this->db->set('TRLPKPT_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->set('TRLPKPT_USERUPDATE', $this->session->userdata('userid'));

        $this->db->where('TRLPKPT_ID', $param['id_rekomendasi']);
        $this->db->update('TRANS_REKOMENDASI_LAP_PKPT');
        if ($this->db->affected_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }
    public function hapusRekomendasiTemuan($id_rekomendasi)
    {
        $this->db->trans_begin();
        $this->db->where('TRLPKPT_ID', $id_rekomendasi);
        $this->db->delete('TRANS_REKOMENDASI_LAP_PKPT');
        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            return TRUE;
        } else {
            $this->db->trans_rollback();
            return FALSE;
        }
    }

    public function is_duplikat_input_manajemen_resiko($param)
    {
        $input_id = $param['input_id'];
        $pernyataan_resiko = strtoupper($param['pernyataan_resiko']);
        $tahun_resiko = $param['tahun_resiko'];
        $unit_instalasi = $param['unit_instalasi'];

        $this->db->select("TLMR_ID");
        if ($input_id) {
            $this->db->where("TLMR_ID !=", $input_id);
        }
        $this->db->where("UPPER(TLMR_NAMA_PERNYATAAN_RESIKO) = '" . $pernyataan_resiko . "'");
        $this->db->where("TO_CHAR(TLMR_TAHUN, 'YYYY') = '" . $tahun_resiko . "'");
        $this->db->where("MST_UNIT_MSU_KODE", $unit_instalasi);
        $query = $this->db->get("TRANS_LAP_MANAJEMEN_RESIKO");
        $result = $query->result_array();

        if ($result) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    function hapus_komplain($data)
    {
        $id = $data['id'];
        $alasan_hapus = $data['alasan_hapus'];
        $user = $data['user'];

        $this->db->set('TPPEL_IS_BATAL', '1');
        $this->db->set('TPPEL_KET_BATAL', $alasan_hapus);
        $this->db->set('TPPEL_TGL_BATAL', 'SYSDATE', FALSE);
        $this->db->set('TPPEL_USERBATAL', $user);
        $this->db->where('TPPEL_ID', $id);
        $this->db->update('TRANS_PENGADUAN_PELANGGAN');

        return TRUE;
    }

    public function m_mst_unit($id = '')
    {
        $this->db->select('MSU_KODE AS id');
        $this->db->select('MSU_NAMA AS nama');
        $this->db->where('MSU_ISAKTIF', '1');
        if (!empty($id)) {
            $this->db->where('MSU_KODE', $id);
        }
        $query = $this->db->get('MST_UNIT');
        $result = $query->result_array();
        return $result;
    }
    public function m_mst_instansi($id = '')
    {
        $this->db->select('MINS_KODE AS id');
        $this->db->select('MINS_LABEL AS nama');
        $this->db->where('MINS_ISAKTIF', '1');
        if (!empty($id)) {
            $this->db->where('MINS_KODE', $id);
        }
        $query = $this->db->get('MST_UNIT_INSTALASI');
        $result = $query->result_array();
        return $result;
    }
}
