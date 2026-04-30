<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Referensi_model extends MY_Model {

    function __construct() {
        parent::__construct();
    }

    public function get_all_pekerjaan() {
        // Kolom dan tabel sudah lowercase di PostgreSQL
        $this->db->select('rpk_kode, rpk_nama, rpk_nourut, rpk_isaktif');
        $this->db->from('ref_pekerjaan');
        $this->db->order_by('rpk_nourut', 'asc');
        $data = $this->db->get();
        return $data;
    }

    public function checkIsBackDate($minsKode) {
        $this->db->select('MINS_BACKDATE_REG');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->where("MINS_KODE", $minsKode);
        $data = $this->db->get()->row();
        if (!empty($data->MINS_BACKDATE_REG)) {
            return $data->MINS_BACKDATE_REG;
        } else {
            return '0';
        }
    }

    public function getAllStatusPerkawinan() {
        $this->db->select('RMA_KODE, RMA_NAMA, RMA_NOURUT, RMA_ISAKTIF');
        $this->db->from('REF_MARITAL');
    $this->db->where('RMA_ISAKTIF', '1');
        $this->db->order_by("RMA_NOURUT", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function get_all_agama() {
        $this->db->select('rag_kode, rag_nama, rag_nourut, rag_isaktif');
        $this->db->from('ref_agama');
        $this->db->order_by('rag_nourut', 'asc');
        $data = $this->db->get();
        return $data;
    }

    public function get_all_golongandarah() {
        $this->db->select('rgd_kode, rgd_nama, rgd_nourut, rgd_isaktif');
        $this->db->from('ref_goldar');
        $this->db->order_by('rgd_nourut', 'asc');
        $data = $this->db->get();
        return $data;
    }

    public function getAllPendidikan() {
        $this->db->select('RPE_KODE, RPE_NAMA, RPE_NOURUT, RPE_ISAKTIF, RPE_TINGKAT');
        $this->db->from('REF_PENDIDIKAN');
        $this->db->order_by("RPE_NOURUT", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllJenisPenilaianKinerja() {
        $this->db->select('RJPKP_KODE, RJPKP_NAMA, RJPKP_ISAKTIF, RJPKP_LASTUPDATE, RJPKP_USERUPDATE, RJPKP_JENIS_WAKTU');
        $this->db->from('REF_JNS_PENILAIAN_KINERJA_PEG');
        $this->db->where('RJPKP_ISAKTIF', '1');
        $this->db->order_by("RJPKP_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }  

    public function getAllBahasa() {
        $this->db->order_by('RBHS_KODE', 'ASC');
        $data = $this->db->get('REF_BAHASA');
        return $data;
    }

    public function getAllNegara() {
        $this->db->select('rne_kode, rne_nama, rne_isaktif');
        $this->db->from('ref_negara');
        $this->db->where('rne_isaktif', '1');
        $this->db->order_by("rne_nama", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function get_all_propinsi() {
        $this->db->select('rpr_kode, rpr_nama, ref_negara_rne_kode, rpr_isaktif');
        $this->db->from('ref_propinsi');
        $this->db->order_by('rpr_nama', 'asc');
        $data = $this->db->get();
        return $data;
    }

    public function get_all_kabupaten() {
        //$this->db = $this->load->database('db_laporan',true);
        $this->db->select('rko_kode, rko_nama, ref_propinsi_rpr_kode, rko_isaktif');
        $this->db->from('ref_kotakab');
        $this->db->order_by('rko_nama', 'asc');
        $data = $this->db->get();
        return $data;
    }
    
    public function get_kabupaten_by_propinsi($key) {
        $this->db->select('rko_kode, rko_nama, ref_propinsi_rpr_kode, rko_isaktif');
        $this->db->from('ref_kotakab');
        $this->db->where('ref_propinsi_rpr_kode', $key);
        $this->db->order_by('rko_nama', 'ASC');
        $data = $this->db->get();
        return $data;
    }

    public function get_all_kecamatan() {
        //$this->db = $this->load->database('db_laporan',true);
        $this->db->select('rkc_kode, rkc_nama, rkc_isaktif, ref_kotakab_rko_kode');
        $this->db->from('ref_kecamatan');
        $this->db->order_by('rkc_nama', 'asc');
        $data = $this->db->get();
        return $data;
    }

    public function get_kecamatan_by_kabupaten($key) {
        $this->db->select('rkc_kode, rkc_nama, rkc_isaktif, ref_kotakab_rko_kode');
        $this->db->from('ref_kecamatan');
        $this->db->where('ref_kotakab_rko_kode', $key);
        $this->db->order_by('rkc_nama', 'ASC');
        $data = $this->db->get();
        return $data;
    }

    public function get_kelurahan_by_kecamatan($key) {	        
        $this->db->select('rkl_kode, rkl_nama, ref_kecamatan_rkc_kode, rkl_isaktif');
        $this->db->from('ref_kelurahan');
        $this->db->where('ref_kecamatan_rkc_kode', $key);
        $this->db->order_by('rkl_nama', 'ASC');
        $data = $this->db->get();
        return $data;
    }

    public function getAllSuku() {
        $this->db->select('RSUKU_KODE, RSUKU_NAMA, RSUKU_ISAKTIF');
        $this->db->from('REF_SUKU');
        $this->db->order_by("RSUKU_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getAllProsedurMasuk($unit_instalasi) {
        $this->db->select('DISTINCT(REF_PROSEDUR_MASUK.RPM_KODE), REF_PROSEDUR_MASUK.RPM_NAMA, REF_PROSEDUR_MASUK.RPM_ISAKTIF', FALSE);
        $this->db->from('REF_PROSEDUR_MASUK');
        $this->db->join('MAP_KEDATANGAN_PASIEN', 'MAP_KEDATANGAN_PASIEN.REF_PROSEDUR_MASUK_RPM_KODE = REF_PROSEDUR_MASUK.RPM_KODE', 'RIGTH');
        $this->db->where('MAP_KEDATANGAN_PASIEN.MST_UNIT_INSTALASI_MINS_KODE', $unit_instalasi);
        $this->db->where('RPM_ISAKTIF', '1');
        $this->db->order_by("RPM_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }


    //AKSI GET KELAS KEPERAWATAN
    public function getKelasFasilitas($inst, $gol) {
        $data = $this->ora_call_procedure('GET_KELAS_KEPERAWATAN_FAS', array(
            ':pKodeUnitInsts' => $inst,
            ':pKodeGolPegawai' => $gol,
            ':retval' => ''
        ));
        return $data;
    }

    public function getKelasFasilitasWithHubPst($inst, $jnsPeg, $gol, $hubPst, $tglRegistrasi) {
        $this->db->join('REF_KELAS', 'MST_DISPENSASI_FASILITAS.REF_KELAS_RKLS_KODE=REF_KELAS.RKLS_KODE');
        $this->db->where('REF_JENIS_PEGAWAI_RJPG_KODE', $jnsPeg);
        $this->db->where('REF_GOLONGAN_PEGAWAI_RGPG_KODE', $gol);
        $this->db->where('REF_HUB_PST_RHPST_KODE', $hubPst);
        $this->db->where('MDFAS_TGL_AKHIR >', "TO_DATE('".$tglRegistrasi."','DD-MM-YYYY HH24:MI:SS')", FALSE);
        $this->db->where('MDFAS_TGL_AWAL <', "TO_DATE('".$tglRegistrasi."','DD-MM-YYYY HH24:MI:SS')", FALSE);
        $qry = $this->db->get('MST_DISPENSASI_FASILITAS');

        return $qry;
    }

    //AKSI STATUS PESERTA
    public function getAllStatusPeserta() {
        $this->db->select('RHPST_KODE, RHPST_NAMA, RHPST_ISAKTIF, RHPST_KODE_BPJS');
        $this->db->from('REF_HUBUNGAN_PESERTA');
        $this->db->where('RHPST_ISAKTIF', '1');
        $this->db->order_by("RHPST_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    //AKSI GOLONGAN PESERTA
    public function getAllGolonganPeserta($unitInstalasi) {
        $this->db->select('DISTINCT(RGP_KODE), RGP_NAMA, RGP_ISAKTIF, RGP_KODE_ASKES');
        $this->db->from('REF_GOL_PESERTA');
        $this->db->join('MST_PLYRWT_DIJAMIN', 'MST_PLYRWT_DIJAMIN.REF_GOL_PESERTA_RGP_KODE=REF_GOL_PESERTA.RGP_KODE');
        $this->db->where('RGP_ISAKTIF', '1');
        $this->db->where('MST_UNIT_INSTALASI_MINS_KODE', $unitInstalasi);
        $this->db->order_by("RGP_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    //AKSI GOLONGAN PEGAWAI
    public function getAllGolonganPegawai($unitInstalasi) {
        $this->db->select('DISTINCT(RGPG_KODE), RGPG_NAMA, RGPG_PARENT, RGPG_LEVEL');
        $this->db->from('REF_GOLONGAN_PEGAWAI');
        $this->db->join('MST_DISPENSASI_FASILITAS', 'MST_DISPENSASI_FASILITAS.REF_GOLONGAN_PEGAWAI_RGPG_KODE=REF_GOLONGAN_PEGAWAI.RGPG_KODE');
        $this->db->order_by("RGPG_NAMA", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getPoliklinik($params=null) {
        $this->db->select('MINS_KODE as "kode"');
        $this->db->select('MINS_NAMA as "nama"');
        $this->db->select('MINS_LABEL as "label"');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->where("MINS_ISAKTIF = '1'", null, FALSE);
        $this->db->where("MINS_LEVEL = '3'", null, FALSE);
        $this->db->where("MINS_PARENT LIKE '01%'", null, FALSE);
        $this->db->order_by("LOWER(TRIM(MINS_NAMA))", "asc");
        $data = $this->db->get();
        return $data;
    }

    public function getUnitInstalasi($params=array()) {
        $this->db->select('MINS_KODE as "kode"');
        $this->db->select('MINS_NAMA as "nama"');
        $this->db->select('MINS_LABEL as "label"');
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->where("MINS_ISAKTIF", '1', TRUE);
        if (!empty($params['level'])) {
            $this->db->where("MINS_LEVEL", $params['level'], TRUE);
            $this->db->order_by("MINS_KODE", "asc");
        } else {
            $this->db->where("MINS_LEVEL", '3', TRUE);
            $this->db->order_by("LOWER(TRIM(MINS_NAMA))", "asc");
        }
        if (!empty($params['parent'])) {
            if (is_array($params['parent'])) {
                $this->db->group_start();
                foreach ($params['parent'] as $parent) {
                    $this->db->or_where("MINS_PARENT LIKE '{$parent}%'", null, FALSE);
                }
                $this->db->group_end();
            } else {
                $this->db->where("MINS_PARENT LIKE '{$params['parent']}%'", null, FALSE);
            }
        }
        $data = $this->db->get()->result();
        return $data;
    }

    public function getRuang($params=array()) {
        $this->db->select('MSR_KODE as "kode"');
        $this->db->select('MSR_NAMA as "nama"');
        $this->db->select('MST_UNIT_INSTALASI_MINS_KODE as "parent_instalasi"');
        $this->db->select('MST_UNIT_INST_MINS_KD_REF as "kode_instalasi"');
        $this->db->from('MST_RUANG');
        $this->db->where("MSR_ISAKTIF", '1', TRUE);
        $this->db->group_start();
        $this->db->or_where("REF_FUNGSI_RUANG_RFR_KODE", FUNGSI_RUANG_RAWAT, TRUE);
        $this->db->or_where("REF_FUNGSI_RUANG_RFR_KODE", FUNGSI_RUANG_INTENSIF, TRUE);
        $this->db->group_end();
        $this->db->order_by("MSR_KODE", "asc");
        if (!empty($params['parent_instalasi'])) {
            $this->db->where("MST_UNIT_INSTALASI_MINS_KODE", $params['parent_instalasi'], TRUE);
        }
        $data = $this->db->get()->result();
        return $data;
    }

    public function dbGetSmf($params = array()) {
    
        $this->db->select('MSMF_KODE, MSMF_NAMA');
        $this->db->from('MST_SMF');
        $this->db->where('MSMF_ISAKTIF', '1');
        $this->db->order_by('MSMF_NAMA', 'ASC');
        $query = $this->db->get();
        
        return $query;
    }
    
    public function dbGetSubSmf($params = array()) {
    $kodeSmf = $params['kodeSmf'];
    
    $this->db->select('MSSMF_KODE AS "id", MSSMF_NAMA AS "text"');
    $this->db->from('MST_SUB_SMF MSS');
    $this->db->where('MSS.MSSMF_ISAKTIF', '1');
    $this->db->where('MSS.MST_SMF_MSMF_KODE', $kodeSmf);
    $this->db->order_by('MSSMF_NAMA', 'ASC');
    $query = $this->db->get();

    return $query;
    }    

    public function dbGetStatusPegawai($params = array()) {
    if(!empty($params['isOutsource'])) {
        $isOutsource = $params['isOutsource'];
        $this->db->where('RSPG_IS_OUTSOURCHING', $isOutsource);
    }
        
        $this->db->select('RJPG_KODE, RJPG_NAMA, RJPG_ISAKTIF');
        $this->db->from('REF_STATUS_PEGAWAI');
        $this->db->where('RJPG_ISAKTIF', '1');
        $this->db->order_by('RJPG_NAMA', 'ASC');
        $query = $this->db->get();
        
        return $query;
    }
    
    public function dbGetJenisFasilitasPegawai($params = array()) {
        $this->db->select('RJPG_KODE, RJPG_NAMA, RJPG_ISAKTIF');
        $this->db->from('REF_JENIS_PEGAWAI');
        $this->db->where('RJPG_ISAKTIF', '1');
        $this->db->where('RJPG_ISI_PEGAWAI', '1');
        $this->db->order_by('RJPG_NAMA', 'ASC');
        $query = $this->db->get();
        
        return $query;
    }
    
    public function dbGetBentukRambut($params = array()) {
        $this->db->select('RBR_KODE, RBR_NAMA');
        $this->db->from('REF_BENTUK_RAMBUT');
        $this->db->where('RBR_ISAKTIF', '1');
        $this->db->order_by('RBR_NAMA', 'ASC');
        $query = $this->db->get();
        
        return $query;
    }
    
    public function dbGetBentukMuka($params = array()) {
        $this->db->select('RBM_KODE, RBM_NAMA');
        $this->db->from('REF_BENTUK_MUKA');
        $this->db->where('RBM_ISAKTIF', '1');
        $this->db->order_by('RBM_NAMA', 'ASC');
        $query = $this->db->get();
        
        return $query;
    }
    
    public function dbGetWarnaKulit($params = array()) {
        $this->db->select('RWK_KODE, RWK_NAMA');
        $this->db->from('REF_WARNA_KULIT');
        $this->db->where('RWK_ISAKTIF', '1');
        $this->db->order_by('RWK_NAMA', 'ASC');
        $query = $this->db->get();
        
        return $query;
    }
    
    public function dbGetPerguruanTinggi($params = array()) {
    if(!empty($params['q'])) {
        $search = $params['q'];
        $this->db->like("LOWER(MPTI_NAMA)", strtolower($search));
    }
        $this->db->select('MPTI_KODE, MPTI_NAMA');
        $this->db->from('MST_PERGURUAN_TINGGI');
        $this->db->where('MPTI_ISAKTIF', '1');
        $this->db->order_by('MPTI_NAMA', 'ASC');
        $query = $this->db->get();
        
        return $query;
    }
    
    public function dbGetHubunganKeluarga($params = array()) {
        $this->db->select('RHK_KODE, RHK_NAMA');
        $this->db->from('REF_HUBUNGAN_KELUARGA RHK');
        $this->db->where('RHK_ISAKTIF', '1');
        $this->db->order_by('RHK_NAMA', 'ASC');
        $query = $this->db->get();
        
        return $query;
    }
    
    public function dbGetJenisTenagaKerja($params = array()) {
        $this->db->select('RJKTK_KODE, RJKTK_NAMA, RJKTK_TIPE, RJKTK_PARENT, MST_KAT_PST_DIKLAT_MKPD_KODE, REF_KAT_KETNGKERJA_RKATK_KODE, RJKTK_IS_PROFESI');
        $this->db->from('REF_JENIS_KETENAGAKERJAAN RJK');
        $this->db->where('RJKTK_ISAKTIF', '1');
        $this->db->order_by('RJKTK_NAMA', 'ASC');
        $query = $this->db->get();
        
        return $query;
    }
    
    public function dbGetJenisKonsulen($params = array()) {
        $this->db->select('RJKONS_KODE, RJKONS_NAMA');
        $this->db->from('REF_JENIS_KONSULEN RJK');
        $this->db->where('RJKONS_ISAKTIF', '1');
        $this->db->order_by('RJKONS_NAMA', 'ASC');
        $query = $this->db->get();
        
        return $query;
    }
    
    public function dbGetSpesialis($params = array()) {
        $this->db->select('RPPS_KODE, RPPS_NAMA');
        $this->db->from('REF_SPESIALIS');
        $this->db->where('RPPS_ISAKTIF', '1');
        $this->db->order_by('RPPS_NAMA', 'ASC');
        $query = $this->db->get();
        
        return $query;
    }
    
    function dbGetSatkerTree($params = array()) {
        $query = $this->db->query("
            SELECT DISTINCT MSU_KODE,
                REPLACE(LPAD('- ', (COALESCE(LENGTH(MSU_PARENT), 0) * 2), '#'), '#', '&nbsp;') || MSU_NAMA AS MSU_NAMA
            FROM MST_UNIT
            WHERE MSU_ISAKTIF = '1'
            ORDER BY MSU_KODE
            ");
        return $query;
    }
    

    public function dbGetJenisJabatanFungsional($params = array()) {
    if(!empty($params['statusJabatan'])) {
        $statusJabatan = $params['statusJabatan'];
    } else {
        $statusJabatan = '1';
    }
    
    $query = $this->db->query("
        SELECT RJJABF_KODE
            ,RJJABF_NAMA
        FROM REF_JENIS_JAB_FUNGSIONAL
        WHERE
        RJJABF_ISAKTIF = '1'
        AND COALESCE(RJJABF_STATUS_JABATAN,0) = '$statusJabatan'
      ");

    return $query;
    }
    
    public function dbGetGolonganPegawai($params = array('level' => array())) {
    $this->db->select('RGPG_KODE, RGPG_NAMA');
    $this->db->where('RGPG_ISAKTIF', '1');
    if (!empty($params['level'])) {
        $this->db->where_in('RGPG_LEVEL', $params['level']);
    }
    $query = $this->db->get('REF_GOLONGAN_PEGAWAI');

    return $query;
    }
    
    public function dbGetJenisJabatanStruktural($params = array()) {
    $query = $this->db->query("
        SELECT * 
        FROM REF_JENIS_JAB_STRUKTURAL RJJS
        WHERE RJJS.RJJABS_ISAKTIF = '1'
    ");

    return $query;
    }
    
    function dbGetCorpGrade() {
    $query = $this->db->query("
        SELECT RCG_KODE
           ,RCG_NAMA
        FROM REF_CORPORATE_GRADE
        WHERE RCG_ISAKTIF = '1'
      ");
    return $query;
    }
    public function dbGetRefSubKatInsPeg($param)
    {
        $this->db->select('*');
        $this->db->where('RSKIP_ISAKTIF', '1'); 
        $query = $this->db->get('REF_SUB_KATEGORI_INSIDEN_PEG');

        return $query;
    }    
    
    public function dbGetKategoriPenghargaan($params = array()) {
    $this->db->select('RKPENG_KODE, RKPENG_NAMA');
    $this->db->where('RKPENG_ISAKTIF', '1');
    $query = $this->db->get('REF_KATEGORI_PENGHARGAAN');

    return $query;
    }

    public function get_all_kelompok_donor_darah() {
        $this->db->select('tku_id, tku_nama_kegiatan, tku_tgl_mulai, tku_tgl_selesai');
        $this->db->from('trans_kegiatan_uptd');
        $this->db->where('tku_tgl_selesai >', 'CURRENT_TIMESTAMP', false);
        $this->db->where('tku_isaktif', '1');
        $data = $this->db->get();
        return $data;
    }

    public function get_all_agenda_donor_darah() {
        $this->db->select('taum_id, taum_nama_agenda, taum_tgl_rencana_awal, taum_tgl_rencana_akhir');
        $this->db->from('trans_agenda_uptd_mobile');
        // PostgreSQL: gunakan CURRENT_TIMESTAMP, bukan SYSDATE (Oracle)
        $this->db->where('taum_tgl_rencana_akhir >', 'CURRENT_TIMESTAMP', FALSE);
        $this->db->where('taum_is_batal', '0');
        $data = $this->db->get();
        return $data;
    }

    public function getPropinsiKabupatenKecamatan($kel) {
                //$this->db = $this->load->database('db_laporan',true);
        $query = $this->db->query("
            SELECT
                RKL.RKL_KODE \"kelurahan\",
                RKL.RKL_NAMA \"kelurahan_text\",
                RKC.RKC_KODE \"kecamatan\",
                RKC.RKC_NAMA \"kecamatan_text\",
                RKO.RKO_KODE \"kotakab\",
                RKO.RKO_NAMA \"kotakab_text\",
                RPR.RPR_KODE \"provinsi\",
                RPR.RPR_NAMA \"provinsi_text\"
            FROM REF_KELURAHAN RKL
            JOIN REF_KECAMATAN RKC ON RKC.RKC_KODE = RKL.REF_KECAMATAN_RKC_KODE
            JOIN REF_KOTAKAB RKO ON RKO.RKO_KODE = RKC.REF_KOTAKAB_RKO_KODE
            JOIN REF_PROPINSI RPR ON RPR.RPR_KODE = RKO.REF_PROPINSI_RPR_KODE
            WHERE RKL.RKL_KODE = '$kel'
        ");
        return $query;
    }

    public function loadKecamatanKelurahan($kel) {
    	//b = $this->load->database('db_laporan',true);
        $query = $this->db->query("
			SELECT
			    RKL.RKL_NAMA \"kelurahan_text\",
			    RKC.RKC_NAMA \"kecamatan_text\"
			FROM REF_KELURAHAN RKL
			JOIN REF_KECAMATAN RKC ON RKC.RKC_KODE = RKL.REF_KECAMATAN_RKC_KODE
            WHERE RKL.RKL_KODE = '$kel'
        ");
        return $query;
    }

    public function getPropinsiKabupaten($kab) {
    	//$this->db = $this->load->database('db_laporan',true);
        $query = $this->db->query("
			SELECT
			    RKO.RKO_KODE \"kotakab\",
			    RKO.RKO_NAMA \"kotakab_text\",
			    RPR.RPR_KODE \"provinsi\",
			    RPR.RPR_NAMA \"provinsi_text\"
			FROM REF_KOTAKAB RKO
			JOIN REF_PROPINSI RPR ON RPR.RPR_KODE = RKO.REF_PROPINSI_RPR_KODE
            WHERE RKO.RKO_KODE = '$kab'
        ");
        return $query;
    }

    public function getPPKRSByKabupaten($params) {
        //$this->db = $this->load->database('db_laporan',true);
        $query = $this->db->query("
            SELECT A.*, 
            CASE WHEN A.REF_JENIS_PPK_RJPPK_KODE = '1' 
            THEN '3' WHEN A.REF_JENIS_PPK_RJPPK_KODE = '7' THEN '1' ELSE '2' END AS refJenis
            FROM MST_PPKRS A
            WHERE A.MPPKRS_ISAKTIF = 1
            AND A.REF_KOTAKAB_RKO_KODE = '".$params."'
            ");
        return $query;
    }

    public function getJenisTemplateDok($kode){
        $query = $this->db->query("
            SELECT
                RJTD.RJTD_KODE \"kode\",
                RJTD.RJTD_NAMA \"nama\",
            FROM REF_JENIS_TEMPLATE_DOK RJTD
            WHERE RJTD.RJTD_KODE = '$kode'
        ");
        return $query;
    }

    public function getSemuaJenisTemplateDok(){
        $query = $this->db->query("
            SELECT
                RJTD.RJTD_KODE \"kode\",
                RJTD.RJTD_NAMA \"nama\"
            FROM REF_JENIS_TEMPLATE_DOK RJTD
        ");
        return $query;
    }

    public function addJenisTemplateDok(){
        try {
            $this->db->trans_begin();
            
            $this->db->set('RJTD_KODE',  $params['RJTD_KODE']);
            $this->db->set('RJTD_NAMA', $params['RJTD_NAMA']);
            $this->db->set('RJTD_ISAKTIF', $params['RJTD_ISAKTIF']);
            $this->db->set('RJTD_LASTUPDATE', 'NOW()', FALSE);
            $this->db->set('RJTD_USERUPDATE', $params['USER']);
            $this->db->insert('REF_JENIS_TEMPLATE_DOK');
            /*$this->db->select('SC_TRANS_PEMBUATAN_NASKAH_DOK.CURRVAL AS CURRVAL');
            $this->db->from('DUAL');
            $result = $this->db->get();
            $resp = $result->row_array();
            $TPND_ID = $resp['CURRVAL'];            
            $DTPND_ID = '';*/
            foreach ($params['DET_TRANS_PEMBUATAN_NASKAH_DOK'] as $key => $value) {
                $temp_nextval = $this->db->query("SELECT nextval('sc_det_trans_pembuatan_naskah_dok') AS nextval");
                $nextval = $temp_nextval->result_array();
                $DTPND_ID = $nextval[0]['NEXTVAL'];
                $data_detail[] = array(
                    'MFTD_KODE' => $params['RJTD_KODE'],
                    'REF_JENIS_TEMPL_DOK_RJTD_KODE' => $params['RJTD_KODE'],
                    'MFTD_NAMA_KATEGORI' => $MFTD_NAMA_KATEGORI,
                    'MFTD_KETERANGAN_KATEGORI' => $value,
                    'MFTD_PARENT_KODE' => 1,
                    'MFTD_ISAKTIF' => 0,
                    'MFTD_INSERTDATE' => $params['USER'],
                    'MFTD_USERINSERT' => $params['USER'],
                    'MFTD_LASTUPDATE' => $params['USER'],
                    'MFTD_USERUPDATE' => $params['USER'],
                );
            }

            $this->db->insert_batch('DET_TRANS_PEMBUATAN_NASKAH_DOK', $data_detail);

            if ($this->db->trans_status() === FALSE){
                $this->db->trans_rollback();
                return 0;
            }else{
                $this->db->trans_commit();
                return 1;
            }
        } catch (Exception $ex) {
            throw new Exception('Efs_model model : Error in add_trans_naskah_dok function - ' . $ex);
        }
    }

    public function getFormatTemplateDokByJenis($kode){
        $query = $this->db->query("
            SELECT
                MFTD.MFTD_KODE,
                MFTD.REF_JENIS_TEMPL_DOK_RJTD_KODE,
                MFTD.MFTD_NAMA_KATEGORI,
                MFTD.MFTD_KETERANGAN_KATEGORI,
                MFTD.MFTD_PARENT_KODE
            FROM MST_FORMAT_TEMPLATE_DOK MFTD
            WHERE MFTD.REF_JENIS_TEMPL_DOK_RJTD_KODE = '$kode' AND MFTD.MFTD_ISAKTIF = '1'
        ");
        return $query;
    }

	public function getProdukPNO() {
		//$this->db = $this->load->database('db_laporan',true);
		$this->db->select('MTPG_KODE, MTPG_NAMA, MTPG_JENIS_PENUNJANG');
		$this->db->from('MST_TIND_PENUNJANG_GENERIK');
		$this->db->where("MTPG_JENIS_PENUNJANG", '1');
		$this->db->order_by("MTPG_NAMA", "asc");
		$data = $this->db->get();
		return $data;
	}

    public function getMstProduk(){
        $query = $this->db->query("
        	SELECT DISTINCT
        	MPRO.MPRO_KODE KODE,
        	MPRO.MPRO_NAMA NAMA,
        	MT.MT_TARIF TARIF,
        	CASE WHEN RJS.RJSMPL_NAMA IS NULL THEN '-' ELSE RJS.RJSMPL_NAMA END JENIS
        	FROM REF_GRUP_TIND_PENUNJANG RGTP
        	LEFT JOIN REF_GRUP_TIND_PENUNJANG RGTP2 ON RGTP2.RGTPEN_KODE = RGTP.RGTPEN_PARENT
        	JOIN MST_DET_TIND_PENUNJANG MDTP ON MDTP.REF_GRP_TND_PNJG_RGTPN_KD = RGTP.RGTPEN_KODE
        	JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = MDTP.MST_PROD_MPRO_KODE
        	JOIN MST_TARIF MT ON MT.MST_PRODUK_MPRO_KODE = MPRO.MPRO_KODE
        	LEFT JOIN REF_JENIS_SAMPLE RJS ON RJS.RJSMPL_KODE = MDTP.REF_JNS_SMPL_RJSMPL_KOD
        	WHERE RGTP.RGTPEN_ISAKTIF = '1'
        	AND MDTP.MDTLAB_ISAKTIF = '1'
        	AND MPRO.MPRO_ISAKTIF = '1'
        	AND MPRO.MPRO_TIPE_TIND = '4'
        	AND MT.MT_ISAKTIF = '1'
        	AND CURRENT_DATE BETWEEN MT.MT_TGL_AWAL::date AND MT.MT_TGL_AKHIR::date
        	AND RGTP.RGTPEN_KODE||MPRO.MPRO_KODE NOT IN(
        		SELECT REF_GRUP_TIND_PEN_RGTPEN_KODE||MST_PROD_MPRO_KODE
        		FROM MST_TIND_PENUNJANG_EXCLUDE WHERE MTPE_ISAKTIF = '1' 
        		)
        	ORDER BY MPRO.MPRO_NAMA ASC
        ");
        return $query;
    }


	function dataTindakanWoPenunjang($inputPoliklinik) {
		$isWna = 0;
		if (empty($waktu)) {
			$waktu = date('d-m-Y H:i:s');
		}
		$pengaliAsing = 100;
		if ($isWna == '1') {
			$pengaliAsing = $this->get_persen_tarif_asing('1', $waktu);/** 1 karena Tindakan* */
			if ($pengaliAsing == NULL) {
				$pengaliAsing = 100;
			}
		}
		$kelasParent = $this->kelasParent($kelas);
		$query = $this->db->query("
				SELECT
				MDTP.MDTLAB_ID_UNIQUE AS ID_SETING_PRODUK,
				RGTP.RGTPEN_KODE AS KODE_GROUP,
				RGTP.RGTPEN_NAMA AS NAMA_GROUP,
				CASE WHEN RJS.RJSMPL_NAMA IS NULL THEN '-' ELSE RJS.RJSMPL_NAMA END JENIS,
				MUI.MINS_NAMA AS INSTALASI,
				COALESCE(RGTP2.RGTPEN_KODE, RGTP.RGTPEN_KODE) AS KODE_PARENT,
				CASE WHEN RGTP2.RGTPEN_KODE IS NOT NULL THEN RGTP2.RGTPEN_NAMA ELSE RGTP.RGTPEN_NAMA END NAMA_PARENT,
				CASE WHEN RGTP2.RGTPEN_KODE IS NOT NULL THEN RGTP.RGTPEN_KODE END KODE_SUB_PARENT,
				CASE WHEN RGTP2.RGTPEN_KODE IS NOT NULL THEN RGTP.RGTPEN_NAMA END NAMA_SUB_PARENT,
				MPRO.MPRO_KODE AS KODE_PRODUK,
				MPRO.MPRO_NAMA AS NAMA_PRODUK,
				RKT.RKTIND_NAMA AS NAMA_KLASIFIKASI,
				CASE WHEN MT.MT_KODE IS NOT NULL THEN 1 ELSE 0 END IS_SETTING_TARIF,
				(
					(COALESCE(MT.MT_JSRS,0)*$pengaliAsing/100) + 
					(COALESCE(MT.MT_JSBHP,0)*$pengaliAsing/100) + 
					(COALESCE(MT.MT_JSALAT,0)*$pengaliAsing/100) + 
					(COALESCE(MT.MT_JPOPERATOR,0)*$pengaliAsing/100) + 
					(COALESCE(MT.MT_JPANESTHESI,0)*$pengaliAsing/100) + 
					(COALESCE(MT.MT_JPPARAMEDIK,0)*$pengaliAsing/100)
				) AS TARIF,
				(
					(COALESCE(MT.MT_JSRS,0)*$pengaliAsing/100) + 
					(COALESCE(MT.MT_JSBHP,0)*$pengaliAsing/100) + 
					(COALESCE(MT.MT_JSALAT,0)*$pengaliAsing/100) + 
					(COALESCE(MT.MT_JPOPERATOR,0)*$pengaliAsing/100) + 
					(COALESCE(MT.MT_JPANESTHESI,0)*$pengaliAsing/100) + 
					(COALESCE(MT.MT_JPPARAMEDIK,0)*$pengaliAsing/100)
				) AS TARIF_BIASA,
				(
					((COALESCE(MT.MT_JSRS,0)*$pengaliAsing/100) * COALESCE(MPC.MPLYCITO_PERSEN_JSRS,100)/100) + 
					((COALESCE(MT.MT_JSBHP,0)*$pengaliAsing/100) * COALESCE(MPC.MPLYCITO_PERSEN_JSBHP,100)/100) + 
					((COALESCE(MT.MT_JSALAT,0)*$pengaliAsing/100) * COALESCE(MPC.MPLYCITO_PERSEN_JSALAT, 100)/100) + 
					((COALESCE(MT.MT_JPOPERATOR,0)*$pengaliAsing/100) * COALESCE(MPC.MPLYCITO_PERSEN_JPOPERATOR,100)/100) + 
					((COALESCE(MT.MT_JPANESTHESI,0)*$pengaliAsing/100) * COALESCE(MPC.MPLYCITO_PERSEN_JPANESTHESI,100)/100) + 
					((COALESCE(MT.MT_JPPARAMEDIK,0)*$pengaliAsing/100) * COALESCE(MPC.MPLYCITO_PERSEN_JPPARAMEDIK,100)/100)
				) AS TARIF_CITO,
				COALESCE(RGTP2.RGTPEN_NOURUT, RGTP.RGTPEN_NOURUT) AS NOURUT_PARENT,
				COALESCE(RGTP.RGTPEN_NOURUT, 0) AS NOURUT_SUB_PARENT,
				MDTP.MDTLAB_NOURUT AS NOURUT_PRODUK,
				COALESCE(MDTP.MDTLAB_PERLU_CAT_TINDAKAN, '0') AS IS_CAT,
				CASE WHEN COALESCE(MDTP.MDTLAB_PERLU_CAT_TINDAKAN, '0') = '1' THEN COALESCE(MDTP.MDTLAB_NOTIF_USER, 'harus diisi') END NOTIF_CAT,
				COALESCE(MDTP.MDTLAB_IS_INPUT_PELAKSANA, '0') AS IS_INPUT_PELAKSANA,
				MDTP.REF_JNS_TIND_RS_JDW_RJTRST_KD AS TIND_RS_JDW,
				MDTP.MDTLAB_JENIS_FORM_KHUSUS AS JENIS_FORM_KHUSUS,
				MDTP.MDTLAB_MIN_VOLUM_ORDER_LUAR AS VOLUM,
				MDTP.MDTLAB_WAKTU_KERJA_ORDER_LUAR AS WAKTU_KERJA
				FROM REF_GRUP_TIND_PENUNJANG RGTP
				LEFT JOIN REF_GRUP_TIND_PENUNJANG RGTP2 ON RGTP2.RGTPEN_KODE = RGTP.RGTPEN_PARENT
				JOIN MST_DET_TIND_PENUNJANG MDTP ON MDTP.REF_GRP_TND_PNJG_RGTPN_KD = RGTP.RGTPEN_KODE
				JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = MDTP.MST_PROD_MPRO_KODE AND MPRO.MPRO_IS_TIND_PAKET = '0'
				LEFT JOIN REF_KLASIFIKASI_TINDAKAN RKT ON RKT.RKTIND_KODE = MPRO.REF_KLAS_TIND_RKTIND_KODE

				LEFT JOIN MST_PRODUK MPROP ON MPROP.MPRO_KODE = MPRO.MPRO_PARENT
				LEFT JOIN MAP_PELAYANAN_CITO MPC1 
					ON MPC1.MST_PRODUK_MPRO_KODE = MPRO.MPRO_KODE
					AND MPC1.MPLYCITO_JENIS = '1'
					AND MPC1.MPLYCITO_TGL_AWAL <= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
					AND MPC1.MPLYCITO_TGL_AKHIR >= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
				LEFT JOIN MAP_PELAYANAN_CITO MPC2 
					ON MPC2.MST_PRODUK_MPRO_KODE = MPRO.MPRO_PARENT
					AND MPC2.MPLYCITO_JENIS = '1'
					AND MPC2.MPLYCITO_TGL_AWAL <= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
					AND MPC2.MPLYCITO_TGL_AKHIR >= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
				LEFT JOIN MAP_PELAYANAN_CITO MPC3 
					ON MPC3.MST_PRODUK_MPRO_KODE = MPROP.MPRO_PARENT
					AND MPC3.MPLYCITO_JENIS = '1'
					AND MPC3.MPLYCITO_TGL_AWAL <= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
					AND MPC3.MPLYCITO_TGL_AKHIR >= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
				LEFT JOIN MAP_PELAYANAN_CITO MPC ON MPC.MPLYCITO_ID = COALESCE(MPC1.MPLYCITO_ID, MPC2.MPLYCITO_ID, MPC3.MPLYCITO_ID) AND MPC.MPLYCITO_JENIS = '1'

				LEFT JOIN MST_TARIF MT1 
					ON MT1.MST_PRODUK_MPRO_KODE = MPRO.MPRO_KODE
					AND MT1.MT_ISAKTIF = '1'
					AND MT1.MT_TGL_AWAL <= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
					AND MT1.MT_TGL_AKHIR >= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
					AND (MT1.REF_KELAS_RLKS_KODE = '04' OR MT1.REF_KELAS_RLKS_KODE = '00')
				LEFT JOIN MST_TARIF MT2 
					ON MT2.MST_PRODUK_MPRO_KODE = MPRO.MPRO_KODE
					AND MT2.MT_ISAKTIF = '1'
					AND MT2.MT_TGL_AWAL <= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
					AND MT2.MT_TGL_AKHIR >= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
					AND (MT2.REF_KELAS_RLKS_KODE = '04' OR MT2.REF_KELAS_RLKS_KODE = '00')
				LEFT JOIN MST_TARIF MT3
					ON MT3.MST_PRODUK_MPRO_KODE = MPRO.MPRO_KODE
					AND MT3.MT_ISAKTIF = '1'
					AND MT3.REF_KELAS_RLKS_KODE = '00'
					AND MT3.MT_TGL_AWAL <= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
					AND MT3.MT_TGL_AKHIR >= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
					AND (MT3.REF_KELAS_RLKS_KODE = '04' OR MT3.REF_KELAS_RLKS_KODE = '00')
				LEFT JOIN MST_TARIF MT ON MT.MT_KODE = COALESCE(MT1.MT_KODE, MT2.MT_KODE, MT3.MT_KODE) AND (MT.REF_KELAS_RLKS_KODE = '04' OR MT.REF_KELAS_RLKS_KODE = '00')
				LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = RGTP.MST_UNIT_INSTALASI_MINS_KODE
				LEFT JOIN REF_JENIS_SAMPLE RJS ON RJS.RJSMPL_KODE = MDTP.REF_JNS_SMPL_RJSMPL_KOD
				WHERE RGTP.RGTPEN_ISAKTIF = '1'
				AND MDTP.MDTLAB_ISAKTIF = '1'
				AND MDTP.MDTLAB_TGLAWAL <= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
				AND MDTP.MDTLAB_TGLAKHIR >= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
				AND MPRO.MPRO_ISAKTIF = '1'
				AND (RKT.RKTIND_ISAKTIF = '1' OR RKT.RKTIND_ISAKTIF IS NULL)
				AND RGTP.RGTPEN_KODE||MPRO.MPRO_KODE NOT IN(
					SELECT REF_GRUP_TIND_PEN_RGTPEN_KODE||MST_PROD_MPRO_KODE
					FROM MST_TIND_PENUNJANG_EXCLUDE WHERE MTPE_ISAKTIF = '1'
				)
				AND RGTP.MST_UNIT_INSTALASI_MINS_KODE = " . $this->db->escape(substr($inputPoliklinik, 0, 4)) . "
				ORDER BY NOURUT_PARENT, NOURUT_SUB_PARENT, MDTP.MDTLAB_NOURUT, NAMA_PARENT, NAMA_SUB_PARENT, NAMA_PRODUK ASC

				");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return NULL;
		}
	}

	function kelasParent($kelas) {
		$query = $this->db->query("
			SELECT RKLS_PARENT FROM REF_KELAS WHERE RKLS_KODE = '$kelas'
			");
		if ($query->num_rows() > 0) {
			return $query->row()->RKLS_PARENT;
		} else {
			return NULL;
		}
	}

	function loadTarifByKode($key) {
		$waktu = date('d-m-Y H:i:s');
		$query = $this->db->query("
				SELECT (
					(COALESCE(A.MT_JSRS, 0) * 100 / 100) 
					+ (COALESCE(A.MT_JSBHP, 0) * 100 / 100) 
					+ (COALESCE(A.MT_JSALAT, 0) * 100 / 100) 
					+ (COALESCE(A.MT_JPOPERATOR, 0) * 100 / 100) 
					+ (COALESCE(A.MT_JPANESTHESI, 0) * 100 / 100) 
					+ (COALESCE(A.MT_JPPARAMEDIK, 0) * 100 / 100)
					) 
			AS TARIF
			FROM MST_TARIF A
			LEFT JOIN MST_PRODUK B ON B.MPRO_KODE = A.MST_PRODUK_MPRO_KODE
			WHERE A.MT_ISAKTIF = 1
			AND A.MT_TGL_AWAL <= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
			AND A.MT_TGL_AKHIR >= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
			AND B.MPRO_KODE = '".$key."'
			");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return NULL;
		}
	}

	function get_persen_tarif_asing($SVTWNA_RKPL_KODE, $waktu) {
		$query = $this->db->query("
			SELECT 
			SVTWNA_PERSEN_VAR
			FROM SET_VARIABLE_TARIF_ASING 
			WHERE SVTWNA_RKPL_KODE = " . $this->db->escape($SVTWNA_RKPL_KODE) . "
			AND SVTWNA_TGL_AWAL <= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
			AND SVTWNA_TGL_AKHIR >= TO_DATE(" . $this->db->escape(substr($waktu, 0, 19)) . ",'DD-MM-YYYY HH24:MI:SS')
			");
		if ($query->num_rows() > 0) {
			return $query->row()->SVTWNA_PERSEN_VAR;
		} else {
			return NULL;
		}
	}

}
