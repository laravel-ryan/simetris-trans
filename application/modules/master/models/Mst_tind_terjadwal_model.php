<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_tind_terjadwal_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	public function getTindakanTerjadwal(){
        $this->db->select('STRST_NAMA_TINDAKAN AS NAMA, STRST_KODE AS KODE, STRST_IS_AKTIF AS AKTIF');
        // $this->db->where('STRST_IS_AKTIF', '1');
        $this->db->order_by('STRST_NAMA_TINDAKAN');
        return $this->db->get('SET_TINDAKAN_RS_TERJADWAL')->result();
        
    }
    public function getUnitInstalasi(){
        $this->db->select('MUI.MINS_KODE AS KODE, MUI.MINS_NAMA AS NAMA, MUI.MINS_ISAKTIF AS AKTIF');
        $this->db->order_by('MUI.MINS_KODE');
        return $this->db->get('MST_UNIT_INSTALASI MUI')->result_array();
        
    }
    
    public function getRefTindakanTerjadwal($kode = null){
        $this->db->select('RJTRT.RJTRST_NAMA AS NAMA, RJTRT.RJTRST_KODE AS KODE, RJTRT.RJTRST_ISAKTIF AS AKTIF, RJTRT.RJTRST_IS_INPUT_RESEP AS IS_INPUT_RESEP, RJTRT.RJTRST_JENIS_WAKTU_PENJADWALAN AS JENIS_WAKTU,RJTRT.RJTRST_TEMPLATE_WA AS WA ');
        $this->db->order_by('RJTRT.RJTRST_NAMA');
        if ($kode) {
            $this->db->select('RJTRT.*');
            $this->db->where('RJTRT.RJTRST_KODE', $kode);

            return $this->db->get('REF_JENIS_TIND_RS_TERJADWAL RJTRT')->row();
        }else{
             return $this->db->get('REF_JENIS_TIND_RS_TERJADWAL RJTRT')->result();
        }
       
        
    }
    public function save_ref_tind_tjad($data) { //update or insert
        $kode = $data['RJTRST_KODE'];
        $this->db->where('RJTRST_KODE', $kode);
        $exists = $this->db->get('REF_JENIS_TIND_RS_TERJADWAL')->row();
        $record = [
            'RJTRST_IS_INPUT_RESEP' => $data['RJTRST_IS_INPUT_RESEP'],
            'RJTRST_ISAKTIF' => $data['RJTRST_ISAKTIF'],
            'RJTRST_JENIS_WAKTU_PENJADWALAN' => $data['RJTRST_JENIS_WAKTU_PENJADWALAN'],
            'RJTRST_NAMA' => $data['RJTRST_NAMA'],
            'RJTRST_TEMPLATE_WA' => $data['RJTRST_TEMPLATE_WA']
        ];
        
        if ($exists) {
            $this->db->set('RJTRST_LASTUPDATE', 'SYSDATE', FALSE); 
            $this->db->set('RJTRST_USERUPDATE', $this->session->userdata('userid')); 
            $this->db->where('RJTRST_KODE', $kode);
            $success = $this->db->update('REF_JENIS_TIND_RS_TERJADWAL', $record);
            return $success ? ['success' => true, 'id' => $kode] : ['success' => false, 'id' => null];
        } else {
            $ID = $this->ora_get_sequence("SC_REF_JNS_TIND_RS_TERJ");
            $this->db->set('RJTRST_KODE',$ID);
            $this->db->set('RJTRST_LASTUPDATE', 'SYSDATE', FALSE); 
            $this->db->set('RJTRST_USERUPDATE', $this->session->userdata('userid')); 
            $success = $this->db->insert('REF_JENIS_TIND_RS_TERJADWAL', $record);
            return $success ? ['success' => true, 'id' => $ID] : false;
        }
    }
    public function save_tind_tjad_general($data) { //update or insert
        $kode = $data['STRST_KODE'];
        $tgl = $data['STRST_TGL_AWAL'];
        $tgl_akhir = $data['STRST_TGL_AKHIR'];
        
        // Check if record exists
        $this->db->where('STRST_KODE', $kode);
        $exists = $this->db->get('SET_TINDAKAN_RS_TERJADWAL')->row();

        // Prepare data
        $record = [
  
            'MST_UNIT_INSTALASI_MINS_KODE' => isset($data['MST_UNIT_INSTALASI_MINS_KODE']) ? $data['MST_UNIT_INSTALASI_MINS_KODE'] : null,
            'STRST_IS_SEMUA_TIND_UNIT' => isset($data['STRST_IS_SEMUA_TIND_UNIT']) ? $data['STRST_IS_SEMUA_TIND_UNIT'] : null,
            'STRST_NAMA_TINDAKAN' => isset($data['STRST_NAMA_TINDAKAN']) ? $data['STRST_NAMA_TINDAKAN'] : null,
            'MST_PRODUK_MPRO_KODE' => isset($data['MST_PRODUK_MPRO_KODE']) ? $data['MST_PRODUK_MPRO_KODE'] : null,
            'STRST_MIN_HARI_PEMESANAN' => isset($data['STRST_MIN_HARI_PEMESANAN']) ? $data['STRST_MIN_HARI_PEMESANAN'] : null,
            'STRST_IS_ALLOW_CITO' => isset($data['STRST_IS_ALLOW_CITO']) ? $data['STRST_IS_ALLOW_CITO'] : null,
            'STRST_IS_MENGGUNAKAN_ALAT' => isset($data['STRST_IS_MENGGUNAKAN_ALAT']) ? $data['STRST_IS_MENGGUNAKAN_ALAT'] : null,
            'STRST_IS_KONTROL_DOKTER' => isset($data['STRST_IS_KONTROL_DOKTER']) ? $data['STRST_IS_KONTROL_DOKTER'] : null,
            'STRST_HARI_KE_DEFAULT' => isset($data['STRST_HARI_KE_DEFAULT']) ? $data['STRST_HARI_KE_DEFAULT'] : null,
            'STRST_IS_KIRIM_NOTIFIKASI' => isset($data['STRST_IS_KIRIM_NOTIFIKASI']) ? $data['STRST_IS_KIRIM_NOTIFIKASI'] : null,
            'STRST_HARI_KIRIM_NOTIFIKASI' => isset($data['STRST_HARI_KIRIM_NOTIFIKASI']) ? $data['STRST_HARI_KIRIM_NOTIFIKASI'] : null,
            'STRST_IS_ADA_JADWAL' => isset($data['STRST_IS_ADA_JADWAL']) ? $data['STRST_IS_ADA_JADWAL'] : null,
            'STRST_DEFAULT_JML_TINDAKAN' => isset($data['STRST_DEFAULT_JML_TINDAKAN']) ? $data['STRST_DEFAULT_JML_TINDAKAN'] : null,
            'STRST_KUOTA' => isset($data['STRST_KUOTA']) ? $data['STRST_KUOTA'] : null,
            'STRST_KUOTA_IRNA' => isset($data['STRST_KUOTA_IRNA']) ? $data['STRST_KUOTA_IRNA'] : null,
            'STRST_IS_ALLOW_WO_IRNA' => isset($data['STRST_IS_ALLOW_WO_IRNA']) ? $data['STRST_IS_ALLOW_WO_IRNA'] : null,
            'STRST_BUFFER' => isset($data['STRST_BUFFER']) ? $data['STRST_BUFFER'] : null,
            'STRST_IS_AKTIF' => isset($data['STRST_IS_AKTIF']) ? $data['STRST_IS_AKTIF'] : null,
            'MST_UNIT_INST_MINS_KD_KONTROL' => isset($data['MST_UNIT_INST_MINS_KD_KONTROL']) ? $data['MST_UNIT_INST_MINS_KD_KONTROL'] : null,
            'STRST_MIN_SEMI_CITO' => isset($data['STRST_MIN_SEMI_CITO']) ? $data['STRST_MIN_SEMI_CITO'] : null,
            'STRST_MIN_REGULER' => isset($data['STRST_MIN_REGULER']) ? $data['STRST_MIN_REGULER'] : null,
            'REF_PROG_UNGG_RS_RPURS_KODE' => isset($data['REF_PROG_UNGG_RS_RPURS_KODE']) ? $data['REF_PROG_UNGG_RS_RPURS_KODE'] : null,
            'REF_JNS_TIND_RS_JDW_RJTRST_KOD' => isset($data['REF_JNS_TIND_RS_JDW_RJTRST_KOD']) ? $data['REF_JNS_TIND_RS_JDW_RJTRST_KOD'] : null,
            'STRST_GROUP_TINDAKAN' => isset($data['STRST_GROUP_TINDAKAN']) ? $data['STRST_GROUP_TINDAKAN'] : null,
            'STRST_SEQ_TINDAKAN' => isset($data['STRST_SEQ_TINDAKAN']) ? $data['STRST_SEQ_TINDAKAN'] : null,
            'STRST_INTERVAL' => isset($data['STRST_INTERVAL']) ? $data['STRST_INTERVAL'] : null,
            'STRST_JENIS_PENJADWALAN' => isset($data['STRST_JENIS_PENJADWALAN']) ? $data['STRST_JENIS_PENJADWALAN'] : null,
            'STRST_STATUS_DOKTER' => isset($data['STRST_STATUS_DOKTER']) ? $data['STRST_STATUS_DOKTER'] : null,
            'STRST_JENIS_ANTRIAN' => isset($data['STRST_JENIS_ANTRIAN']) ? $data['STRST_JENIS_ANTRIAN'] : null,
            'STRST_IS_MASA_TRANSISI' => isset($data['STRST_IS_MASA_TRANSISI']) ? $data['STRST_IS_MASA_TRANSISI'] : null,
            'MST_UNIT_INST_MINS_KODE_DEFAU' => isset($data['MST_UNIT_INST_MINS_KODE_DEFAU']) ? $data['MST_UNIT_INST_MINS_KODE_DEFAU'] : null,
            'STRST_NO_URUT_AWAL' => isset($data['STRST_NO_URUT_AWAL']) ? $data['STRST_NO_URUT_AWAL'] : null,
            'STRST_JML_TIND_PERJAM' => isset($data['STRST_JML_TIND_PERJAM']) ? $data['STRST_JML_TIND_PERJAM'] : null,
            'REF_CARA_BAYAR_RCB_KODE' => isset($data['REF_CARA_BAYAR_RCB_KODE']) ? $data['REF_CARA_BAYAR_RCB_KODE'] : null
        ];

        $this->db->set('STRST_TGL_AWAL', "TO_DATE('" .$tgl. "', 'YYYY-MM-DD')", FALSE);
        $this->db->set('STRST_TGL_AKHIR', "TO_DATE('" .$tgl_akhir. "', 'YYYY-MM-DD')", FALSE);
        if ($exists) {
            // Update
            // $this->db->set('STRSTPT_KODE',$kode); 
            $this->db->set('STRST_LASTUPDATE', 'SYSDATE', FALSE); 
            $this->db->set('STRST_USERUPDATE', $this->session->userdata('userid')); 
            $this->db->where('STRST_KODE', $kode);
            return $this->db->update('SET_TINDAKAN_RS_TERJADWAL', $record);
        } else {
            $ID = $this->ora_get_sequence("SC_SET_TIND_RS_TERJ");
            $this->db->set('STRST_KODE',$ID); 
            $this->db->set('STRST_LASTUPDATE', 'SYSDATE', FALSE); 
            $this->db->set('STRST_USERUPDATE', $this->session->userdata('userid')); 
            $this->db->set('STRST_INSERTDATE', 'SYSDATE', FALSE); 
            $this->db->set('STRST_USERINSERT', $this->session->userdata('userid'));
            return $this->db->insert('SET_TINDAKAN_RS_TERJADWAL', $record);
        }
    }
	public function save_tind_tjad_tgl($data) { //update or insert
        $kode = $data['STRSTPT_KODE'];
        $tgl = $data['STRSTPT_TGL'];
        
        // Check if record exists
        $this->db->where('STRSTPT_KODE', $kode);
        $exists = $this->db->get('SET_TIND_RS_TERJADWAL_PER_TGL')->row();

        // Prepare data
        $record = [
            'SET_TIND_RS_TERJDW_STRST_KODE' => $data['SET_TIND_RS_TERJDW_STRST_KODE'],
            'STRSTPT_ALASAN' => $data['STRSTPT_ALASAN'],
            'STRSTPT_KUOTA' => $data['STRSTPT_KUOTA'],
            'STRSTPT_KUOTA_IRNA' => $data['STRSTPT_KUOTA_IRNA'],
            'STRSTPT_STATUS_SETTING' => $data['STRSTPT_STATUS_SETTING'],
            'STRSTPT_ISAKTIF' => $data['STRSTPT_ISAKTIF'],
            'REF_CARA_BAYAR_RCB_KODE' => $data['REF_CARA_BAYAR_RCB_KODE']
        ];
        $this->db->set('STRSTPT_TGL', "TO_DATE('" .$tgl. "', 'YYYY-MM-DD')", FALSE);
        if ($exists) {
            // Update
            // $this->db->set('STRSTPT_KODE',$kode); 
            $this->db->set('STRSTPT_LASTUPDATE', 'SYSDATE', FALSE); 
            $this->db->set('STRSTPT_USERUPDATE', $this->session->userdata('userid')); 
            $this->db->where('STRSTPT_KODE', $kode);
            return $this->db->update('SET_TIND_RS_TERJADWAL_PER_TGL', $record);
        } else {
        	$ID = $this->ora_get_sequence("SC_SET_TIND_RS_TERJ_TGL");
            $this->db->set('STRSTPT_KODE',$ID); 
            $this->db->set('STRSTPT_LASTUPDATE', 'SYSDATE', FALSE); 
            $this->db->set('STRSTPT_USERUPDATE', $this->session->userdata('userid')); 
            $this->db->set('STRSTPT_INSERTDATE', 'SYSDATE', FALSE); 
            $this->db->set('STRSTPT_USERINSERT', $this->session->userdata('userid'));
            return $this->db->insert('SET_TIND_RS_TERJADWAL_PER_TGL', $record);
        }
    }
    public function save_tind_tjad_hari($data){
        //update or insert
        $kode = $data['STRSTH_KODE'];

        // Check if record exists
        $this->db->where('STRSTH_KODE', $kode);
        $exists = $this->db->get('SET_TIND_RS_TERJADWAL_HARI')->row();

        // Prepare data
        $record = [
            'SET_TIND_RS_TERJDW_STRST_KODE' => $data['TIND_RS_TERJDW_KODE'],
            'STRSTH_NAMA_HARI' => $data['NAMA_HARI'],
            'STRSTH_KUOTA' => $data['STRSTH_KUOTA'],
            'STRSTH_KUOTA_IRNA' => $data['STRSTH_KUOTA_IRNA'],
            'STRSTH_STATUS_SETTING' => $data['STRSTH_STATUS_SETTING'],
            'STRSTH_NO_URUT_AWAL' => $data['STRSTPT_NO_URUT'],
            'STRSTH_JML_TIND_PERJAM' => $data['STRSTH_TINDPERJAM'],
            'REF_HARI_RHARI_KODE' => $data['HARI'],
            'STRSTH_ISAKTIF' => $data['STRSTH_ISAKTIF'],
            'REF_CARA_BAYAR_RCB_KODE' => $data['REF_CARA_BAYAR_RCB_KODE']
        ];
        if ($exists) {
            // Update
            $this->db->set('STRSTH_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('STRSTH_USERUPDATE', $this->session->userdata('userid'));
            $this->db->where('STRSTH_KODE', $kode);
            return $this->db->update('SET_TIND_RS_TERJADWAL_HARI ', $record);
        } else {
            $ID = $this->ora_get_sequence("SC_SET_TIND_RS_TERJ_HR");
            $this->db->set('STRSTH_KODE', $ID);
            $this->db->set('STRSTH_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('STRSTH_USERUPDATE', $this->session->userdata('userid'));
            $this->db->set('STRSTH_INSERTDATE', 'SYSDATE', FALSE);
            $this->db->set('STRSTH_USERINSERT', $this->session->userdata('userid'));
            return $this->db->insert('SET_TIND_RS_TERJADWAL_HARI', $record);
        }
    }
    public function save_alat_medis_tind($data){
        //update or insert
        $kode = $data['MAMTRSJ_ID'];
        $tgl = $data['MAMTRSJ_TGL_AWAL'];
        $tgl_akhir = $data['MAMTRSJ_TGL_AKHIR'];

        // Check if record exists
        $this->db->where('MAMTRSJ_ID', $kode);
        $exists = $this->db->get('MAP_ALAT_MEDIS_TIND_RS_JDWL')->row();

        // Prepare data
        $record = [
            'MAMTRSJ_STRST_KODE' => $data['MAMTRSJ_STRST_KODE'],
            'MAMTRSJ_MAMTRS_KODE' => $data['MAMTRSJ_MAMTRS_KODE'],
            'MAMTRSJ_KUOTA' => $data['MAMTRSJ_KUOTA'],
            'MAMTRSJ_KUOTA_IRNA' => $data['MAMTRSJ_KUOTA_IRNA'],
            'MAMTRSJ_BUFFER' => $data['MAMTRSJ_BUFFER'],
            'MAMTRSJ_IS_AKTIF' => $data['MAMTRSJ_IS_AKTIF'],
            'REF_CARA_BAYAR_RCB_KODE' => $data['REF_CARA_BAYAR_RCB_KODE'],
        ];
        $this->db->set('MAMTRSJ_TGL_AWAL', "TO_DATE('" .$tgl. "', 'YYYY-MM-DD')", FALSE);
        $this->db->set('MAMTRSJ_TGL_AKHIR', "TO_DATE('" .$tgl_akhir. "', 'YYYY-MM-DD')", FALSE);
        if ($exists) {
            // Update
            $this->db->set('MAMTRSJ_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('MAMTRSJ_USERUPDATE', $this->session->userdata('userid'));
            $this->db->where('MAMTRSJ_ID', $kode);
            return $this->db->update('MAP_ALAT_MEDIS_TIND_RS_JDWL ', $record);
        } else {
            $ID = $this->ora_get_sequence("SC_MAP_ALAT_MEDIS_TIND_RS_JDWL");
            $this->db->set('MAMTRSJ_ID', $ID);
            $this->db->set('MAMTRSJ_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('MAMTRSJ_USERUPDATE', $this->session->userdata('userid'));
            $this->db->set('MAMTRSJ_INSERTDATE', 'SYSDATE', FALSE);
            $this->db->set('MAMTRSJ_USERINSERT', $this->session->userdata('userid'));
            return $this->db->insert('MAP_ALAT_MEDIS_TIND_RS_JDWL', $record);
        }
    }

    public function get_data_per_tanggal($kode = null) {
        $this->db->select('STRTPT.*');
        $this->db->select("TO_CHAR(STRTPT.STRSTPT_TGL, 'YYYY-MM-DD') AS TGL");
        $this->db->select('STRT.REF_JNS_TIND_RS_JDW_RJTRST_KOD AS REF_KODE_TINDAKAN');
        $this->db->select('STRT.STRST_NAMA_TINDAKAN AS NAMA_TINDAKAN');
        $this->db->join('SET_TINDAKAN_RS_TERJADWAL STRT', 'STRT.STRST_KODE =STRTPT.SET_TIND_RS_TERJDW_STRST_KODE ', 'LEFT');
        $this->db->select('RJTRT.RJTRST_NAMA AS REF_NAMA_TINDAKAN');
        $this->db->join('REF_JENIS_TIND_RS_TERJADWAL RJTRT', 'RJTRT.RJTRST_KODE =STRT.REF_JNS_TIND_RS_JDW_RJTRST_KOD ', 'LEFT');
        if ($kode) {
            $this->db->where('STRTPT.STRSTPT_KODE', $kode);
           
            
            return $this->db->get('SET_TIND_RS_TERJADWAL_PER_TGL STRTPT')->row_array();
        }     
        return $this->db->get('SET_TIND_RS_TERJADWAL_PER_TGL STRTPT')->result_array();
    }

    public function get_data_umum($kode = null) {
        $this->db->select('STRT.*');
        $this->db->select('RJTRT.RJTRST_NAMA AS REF_NAMA_TINDAKAN');
        $this->db->select('STRT.REF_JNS_TIND_RS_JDW_RJTRST_KOD AS REF_KODE_TINDAKAN');
        $this->db->select(" TO_CHAR( STRT.STRST_TGL_AKHIR, 'YYYY-MM-DD') AS STRST_TGL_AKHIR_FORMAT");
        $this->db->select(" TO_CHAR( STRT.STRST_TGL_AWAL, 'YYYY-MM-DD')  AS STRST_TGL_AWAL_FORMAT");
        
        
        $this->db->join('REF_JENIS_TIND_RS_TERJADWAL RJTRT', 'RJTRT.RJTRST_KODE =STRT.REF_JNS_TIND_RS_JDW_RJTRST_KOD ', 'LEFT');
        $this->db->select('MP.MPRO_NAMA AS REF_NAMA_PRODUK');
        $this->db->join('MST_PRODUK MP', 'MP.MPRO_KODE =STRT.MST_PRODUK_MPRO_KODE ', 'LEFT');
        $this->db->order_by('STRT.STRST_NAMA_TINDAKAN ', 'ASC');
        if ($kode) {
            $this->db->where('STRT.STRST_KODE', $kode);
        //     $this->db->where('STRTPT.STRSTPT_TGL', $tgl);
            
            return $this->db->get('SET_TINDAKAN_RS_TERJADWAL STRT')->row_array();
        }     
        return $this->db->get('SET_TINDAKAN_RS_TERJADWAL STRT')->result_array();
    }
    public function get_data_hari($params = null) {
       
        $this->db->select('STRHS.*');
        $this->db->select('STRT.STRST_NAMA_TINDAKAN AS NAMA_TINDAKAN');
        $this->db->select('STRT.REF_JNS_TIND_RS_JDW_RJTRST_KOD AS REF_KODE_TINDAKAN');
        $this->db->join('SET_TINDAKAN_RS_TERJADWAL STRT', 'STRT.STRST_KODE =STRHS.SET_TIND_RS_TERJDW_STRST_KODE ', 'LEFT');
        $this->db->select('RJTRT.RJTRST_NAMA AS REF_NAMA_TINDAKAN');
        $this->db->join('REF_JENIS_TIND_RS_TERJADWAL RJTRT', 'RJTRT.RJTRST_KODE =STRT.REF_JNS_TIND_RS_JDW_RJTRST_KOD ', 'LEFT');
        $this->db->order_by('STRT.STRST_NAMA_TINDAKAN ', 'ASC');
        $this->db->order_by('STRHS.STRSTH_ISAKTIF', 'DESC');
        $this->db->order_by('STRHS.STRSTH_STATUS_SETTING', 'ASC');
        if( $params['kode_notincluded']){
            $this->db->where_not_in('STRHS.STRSTH_KODE', $params['kode_notincluded']);
        }
        if( $params['kode_tind_terjadwal']){
            $this->db->where('STRHS.SET_TIND_RS_TERJDW_STRST_KODE', $params['kode_tind_terjadwal']);
        }

        if ($params['kode']) {
            $this->db->where('STRHS.STRSTH_KODE', $params['kode']);


            return $this->db->get('SET_TIND_RS_TERJADWAL_HARI STRHS')->row_array();
        }
        return $this->db->get('SET_TIND_RS_TERJADWAL_HARI STRHS')->result_array();
    }
    public function get_ref_hari(){        
        return $this->db->get('REF_HARI')->result();
    }
    public function get_ref_cara_bayar(){

        $this->db->select('RCB_NAMA AS NAMA, RCB_KODE AS KODE, RCB_ISAKTIF AS AKTIF');
        $this->db->order_by('RCB_NAMA');
        return $this->db->get('REF_CARA_BAYAR')->result_array();
        
        
    }
    public function get_ref_unit_instalasi(){

        $this->db->select('MINS_NAMA AS NAMA, MINS_KODE AS KODE, MINS_ISAKTIF AS AKTIF');
        $this->db->order_by('MINS_NAMA');
        return $this->db->get('MST_UNIT_INSTALASI')->result_array();
        
        
    }
    public function get_ref_kode_produk(){

        $this->db->select('MPRO_NAMA AS NAMA, MPRO_KODE AS KODE, MPRO_ISAKTIF AS AKTIF');
        $this->db->order_by('MPRO_NAMA');
        return $this->db->get('MST_PRODUK')->result_array();
        
        
    }
    public function get_list_mst_produk($key)
      {
        $this->db->select('MPRO_KODE AS "id"');
        $this->db->select('MPRO_KODE || \' - \' || MPRO_NAMA AS "text"', FALSE);
        $this->db->from('MST_PRODUK');
        $this->db->where('MPRO_ISAKTIF', '1');
        $this->db->group_start();
        $this->db->like('LOWER(MPRO_NAMA)', $key, 'both');
        $this->db->or_like('MPRO_KODE', $key, 'both');
        $this->db->group_end();
        $this->db->order_by('MPRO_KODE', 'asc');
        $data = $this->db->get()->result_array();
        return $data;
      }
      public function get_ref_prog_unggulan(){

        $this->db->select('RPURS_NAMA AS NAMA, RPURS_KODE AS KODE, RPURS_ISAKTIF AS AKTIF');
        $this->db->order_by('RPURS_NAMA');
        return $this->db->get('REF_PROGRAM_UNGGULAN_RS')->result_array();
        
        
    }
     public function get_alat_medis(){

        $this->db->select('MAMTRS_NAMA_ALAT AS NAMA, MAMTRS_KODE AS KODE, MAMTRS_IS_AKTIF AS AKTIF');
        $this->db->order_by('MAMTRS_NAMA_ALAT');
        return $this->db->get('MST_ALAT_MEDIS_TIND_RS')->result_array();
        
        
    }
    
    
    public function get_data_alat($kode = null) {
       
        $this->db->select('MAMTRJ.*');
        $this->db->select("TO_CHAR(MAMTRJ.MAMTRSJ_TGL_AKHIR, 'YYYY-MM-DD')  AS TGL_AKHIR");
        $this->db->select(" TO_CHAR(MAMTRJ.MAMTRSJ_TGL_AWAL, 'YYYY-MM-DD') AS TGL_AWAL");
        $this->db->select('RJTRT.RJTRST_NAMA AS REF_NAMA_TINDAKAN');
        $this->db->select('STRT.REF_JNS_TIND_RS_JDW_RJTRST_KOD AS REF_KODE_TINDAKAN');
        $this->db->select('STRT.STRST_NAMA_TINDAKAN AS NAMA_TINDAKAN');
        $this->db->join('SET_TINDAKAN_RS_TERJADWAL STRT', 'STRT.STRST_KODE =MAMTRJ.MAMTRSJ_STRST_KODE ', 'LEFT');
        $this->db->join('REF_JENIS_TIND_RS_TERJADWAL RJTRT', 'RJTRT.RJTRST_KODE =STRT.REF_JNS_TIND_RS_JDW_RJTRST_KOD ', 'LEFT');
        // $this->db->order_by('STRT.STRST_NAMA_TINDAKAN ', 'ASC');
        $this->db->order_by('MAMTRJ.MAMTRSJ_IS_AKTIF', 'ASC');
        // $this->db->order_by('STRHS.STRSTH_STATUS_SETTING', 'ASC');
        if ($kode) {
            $this->db->where('MAMTRJ.MAMTRSJ_ID', $kode);

            $result = $this->db->get('MAP_ALAT_MEDIS_TIND_RS_JDWL MAMTRJ')->row_array();
            // Return empty array if no row found to maintain consistency
            return $result ? [$result] : [];
        }
        $result = $this->db->get('MAP_ALAT_MEDIS_TIND_RS_JDWL MAMTRJ')->result_array();
        return $result ?: [];
    }
    
	
}