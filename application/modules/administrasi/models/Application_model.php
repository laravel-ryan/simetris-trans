<?php

class application_model extends my_model {

    public function __construct() {
        parent::__construct();
    }

    // public function get_all() {
    //     $this->db->select('*');
    //     $this->db->from('mst_application');
    //     $this->db->order_by('ma_nama','asc');
    //     $qry = $this->db->get()->result();
    //     return $qry;
    // }

	public function get_ply_gedung(){
	   $this->db->select('mpge_kode, mpge_nama');
        $this->db->from('mst_ply_gedung');
        $this->db->where('mpge_isaktif', '1'); 
		$qry = $this->db->get()->result();
        return $qry;
	}

    public function get_alasan_batal() {
        /*
         * mengambil data alasan
         */
        $this->db->select('rals_kode,rals_nama');
        $this->db->from('ref_alasan');
        $this->db->order_by('rals_nama','asc');

        $data = $this->db->get()->result();
        return $data;
    }
    
    /**
     * fungsi view all dokter
     * @return type
     */
    public function get_all_dokter(){
	$data = $this->ora_call_procedure_cursor('view_pegawai', array(
            ':p_tipe'=>'byjenis',
	    ':p_param'=> '01',
	    ':p_cursor'=>''
	));
	return $data;
    }
    
    /**
     * fungsi view all penyebab sakit
     * @return type
     */
    public function get_all_penyebab_sakit(){
	$data = $this->ora_call_procedure_cursor('view_penyebab_sakit', array(
            ':p_tipe'=>'all',
	    ':p_param'=> '',
	    ':p_cursor'=>''
	));
	return $data;
    }
    
    /**
     * fungsi view all tingkat gawat
     * @return type
     */
    public function get_all_tingkat_gawat(){
        $data = $this->db->query('
            select rtgwt_kode, rtgwt_nama from ref_tingkat_gawat
        ');
        return $data;
    }
    
    /**
     * fungsi view all jenis diagnosa
     * @return type
     */
    public function get_all_jenis_diagnosa(){
        $data = $this->db->query('
                select rjdiag_kode, rjdiag_nama from ref_jenis_diagnosa order by rjdiag_kode asc
        ');
        return $data;
    }

    /**
     * fungsi view all jenis diagnosa penyebab meninggal
     * @return type
     */
    public function get_all_jenis_diagnosa_meninggal(){
        $data = $this->db->query("
                select rjdiag_kode
                    ,rjdiag_nama
                from ref_jenis_diagnosa
                where rjdiag_is_diagnosa_meninggal = '1'
                order by rjdiag_kode asc
                ");
        return $data;
    }
    
    /**
     * fungsi view all jenis kasus
     * @return type
     */
    public function get_all_jenis_kasus(){
        $data = $this->db->query('
            select rjks_kode, rjks_nama from ref_jenis_kasus
        ');
        return $data;
    }

    /**
     * fungsi view all onset kontraksi
     * @return type
     */
    public  function get_all_onset_kontraksi(){
        $data = $this->db->query('
            select rok_kode, rok_nama from ref_onset_konstraksi order by rok_kode asc 
        ');
        return $data;
    }
    
    /**
     * fungsi view all cara melahirkan
     * @return type
     */
    public  function get_all_cara_melahirkan(){
        $data = $this->db->query('
            select rcmlahir_kode, rcmlahir_nama from ref_cara_melahirkan order by rcmlahir_nama asc 
        ');
        return $data;
    }
    
    /**
     * fungsi view all komplikasi melahirkan
     * @return type
     */
    public function get_all_komplikasi_melahirkan(){
        $data = $this->db->query('
            select rkmlahir_kode, rkmlahir_nama from ref_komp_melahirkan order by  rkmlahir_nama asc
        ');
        return $data;
    }
    
    /**
     * fungsi view all kematian perinatal
     * @return type
     */
    public function get_all_kematian_perinatal(){
        $data = $this->db->query('
            select rkperi_kode, rkperi_nama from ref_kematian_perinatal
        ');
        return $data;
    }
    
    /**
     * fungsi view all sebab meninggal
     * @return type
     */
    public function get_all_sebab_meninggal(){
        $data = $this->db->query('
            select rsm_kode, rsm_nama from ref_sebab_meninggal
        ');
        return $data;
    }
    
    /**
     * fungsi view all penyebab infeksi
     * @return type
     */
    public function get_all_penyebab_infeksi(){
        $data = $this->db->query('
            select rpi_kode, rpi_nama from ref_penyebab_infeksi
        ');
        return $data;
    }
    
    /**
     * fungsi view all penyebab ketunaan
     * @return type
     */
    public function get_all_penyebab_ketunaan(){
        $data = $this->db->query('
            select rsktuna_kode, rsktuna_nama from ref_sebab_ketunaan
        ');
        return $data;
    }
    
    public function get_all_penyebab_keadaan_lahir(){
        $data = $this->db->query('
            select rkl_kode, rkl_nama from ref_keadaan_lahir
        ');
        return $data;
    }

    /**
     * fungsi view all letak posisi bayi
     * @return type
     */
    public  function get_all_letak_posisi_bayi(){
        $data = $this->db->query('
            select rlpb_kode, rlpb_nama from ref_letak_posisi_bayi order by rlpb_kode asc 
        ');
        return $data;
    }
    
    /**
     * fungsi view all jenis ketunaan
     * @return type
     */
    public function get_all_jenis_ketunaan(){
        $data = $this->db->query('
            select rjtuna_kode, rjtuna_nama from ref_jenis_ketunaan
        ');
        return $data;
    }

        public function get_posisi_pelaksana($jenis_pelayanan) {
        /*
         * ambil data posisi berdasarkan jenis pelayanan
         */
        $data = $this->db->query("select rftind_kode, rftind_nama from ref_formasi_tindakan where rftind_is_ply = '" . $jenis_pelayanan . "'");
        return $data;
    }

    public function get_nama_pelaksana_by_posisi_pelaksana($posisi_pelaksana, $kode_smf) {
        /*
         * ambil data nama pelaksanan berdasarkan posisi pelaksana
         */
            if($posisi_pelaksana === '09'){
                $p_pelaksana = 'cari_resident';
                $where_in     = 'mpg_tipe_pegawai';
            }else if($posisi_pelaksana === '02'){
                $p_pelaksana = 'cari_anesthesi';
                $where_in     = 'ref_formasi_tind_rftind_kode';
            }else if($posisi_pelaksana === '01'){
                $p_pelaksana   = 'cari_dr_operator';
                $where_in     = 'ref_formasi_tind_rftind_kode';
            }else if($posisi_pelaksana === '07'){
                $p_pelaksana = 'cari_ahli_gizi';
                $where_in     = 'ref_formasi_tind_rftind_kode';
            }else if($posisi_pelaksana === '03'){
                $p_pelaksana = 'cari_perawat';
                $where_in     = 'ref_formasi_tind_rftind_kode';
            }else if($posisi_pelaksana === '06'){
                $p_pelaksana = 'cari_bidan';
                $where_in     = 'ref_formasi_tind_rftind_kode';
            }      
                $kode = get_konstanta($p_pelaksana);
                $this->db->select('mpg_kode,mpg_gelar_depan,mpg_gelar_belakang,mpg_nama');
//                if(($posisi_pelaksana === '09') || ($posisi_pelaksana === '01')){
//                    $this->db->where('mst_smf_msmf_kode', $kode_smf);
//                }
                $this->db->where_in('"'.$where_in.'"', $kode);
                if($p_pelaksana != 'cari_resident'){
                    $this->db->join('map_formasi_dkt', 'mst_pegawai.mpg_kode=map_formasi_dkt.mst_pegawai_mpg_kode');
                }
                $this->db->order_by('mpg_nama', 'asc');
                $data = $this->db->get('mst_pegawai');
                return $data;
    }

    public function get_nama_tindakan_by_jenis_pelayanan($jenis_pelayanan) {
        /*
         * mengambil data tindakan berdasarkan jenis pelayanan
         * query dibikin mas oyex jadi mantapp ....
         */
        $data = $this->db->query("select 
            mpro_kode,mpro_nama 
            from map_produk_instalasi a 
            right join mst_produk b on b.mpro_kode=a.mpin_mpro_kode 
            where 
            mpro_isgroup!='1' and 
            mpin_mins_kode = '".$jenis_pelayanan."' or 
            mpro_parent in 
            (select mpin_mpro_kode from map_produk_instalasi where mpin_mins_kode = '".$jenis_pelayanan."')
                ");
        return $data;
    }
    
    public function get_klasifikasi_tindakan_by_tindakan($tindakan){
        /*
         * mengambil nama klasifikasi tindakan berdasarkan kode tindakan
         */
        $data = $this->db->query("select a.rktind_kode, a.rktind_nama 
            from ref_klasifikasi_tindakan a 
            join mst_produk b 
            on b.ref_klas_tind_rktind_kode = a.rktind_kode 
            where b.mpro_kode = '".$tindakan."'");
        return $data;
    }
    
    public function get_tarif_tindakan_by_tindakan($tindakan){
        /*
         * mengambil informasi tarif berdasarkan kode tindakan
         */
        $data = $this->db->query("select mt_kode, mt_tarif from mst_tarif where mst_produk_mpro_kode = '".$tindakan."'");
        return $data;
    }
    
    public function get_kondisi_akhir($insalasai){
        $this->db->select('rkon_kode, rkon_nama');
        $this->db->from('ref_kondisi');
        if($insalasai != ''){
            $this->db->where('rkon_mins_kode', $insalasai);
        }
        $query = $this->db->get();
        if($query->num_rows() > 0){
            return $query->result();
        }else{
            return null;
        }
    }
    
    public function get_status_kondisi($kode){
        /*
         * ambil kode (rkon_status) dari table ref_kondisi berdasarkan rkon_kode
         */
        $this->db->select('rkon_status');
        $this->db->where('rkon_kode', $kode);
        $query = $this->db->get('ref_kondisi');
        if($query->num_rows() > 0){
            return $query->row();
        }else{
            return null;
        }
    }
    
    public function get_konstanta_tabel($param) {
		//fix php7
		$this->db->where('sktbl_nama_var', $param, true);
       $qry = $this->db->get('set_konstanta_tabel');
       
       return $qry;
    }

    public function get_ppkrs(){
        /*
         * mengambil kode ppkrs
         */
        $where = "";
        if (defined('mrs_id')) {
            $where .= " and mrs_id = ". mrs_id;
        } else {
            $where .= " and mrs_id = 1";
        }
        $kode = $this->db->query("select mrs_kode from mst_rs where mrs_isaktif = '1' $where");
        return $kode;
    }
     public function map_tk_ply_askes($kode){
        /*
         * mengambil kode map tingkat pelayanan askes
         */
        $kode_tkp_ply = $this->db->query("select mtrsas_tkply_askes from map_tkply_rs_askes where mst_instalasi_mins_kode='".$kode."'");
        return $kode_tkp_ply;
    }
    public function map_poli_askes($kode){
        /*
         * mengambil kode map poli askes
         */
        $kode_poli = $this->db->query("select mprsas_poli_askes from map_poli_rs_askes where mst_instalasi_mins_kode='".$kode."'");
        return $kode_poli;
    }
    public function map_ruang_kelas_askes($kode){
        /*
         * mengambil kode map poli askes
         */
        $kode_ruang = $this->db->query("select map_ruang_rawat_rs_askes.mrrsas_rrawat_askes, map_kelas_rawat_rs_askes.mkrsas_kdklsrwt_askes from map_ruang_rawat_rs_askes 
                    join mst_ruang on map_ruang_rawat_rs_askes.mst_ruang_msr_kode = mst_ruang.msr_kode
                    join mst_kamar_rawat on mst_kamar_rawat.mst_ruang_msr_kode = mst_ruang.msr_kode 
                    join map_kelas_rawat_rs_askes on map_kelas_rawat_rs_askes.mst_kmr_rwt_mkrrwt_kode=mst_kamar_rawat.mkrwt_kode 
                    where map_kelas_rawat_rs_askes.mst_kmr_rwt_mkrrwt_kode='".$kode."'");
        return $kode_ruang;
    }
    public function get_ws($var){
        /*
         * mengambil var web service
         */
        $get_ws = $this->db->query("select * from set_web_service_server where   swsserv_nama_ws='".$var."'");
        return $get_ws;
    }
    public function get_smf() {
        $qry = $this->db->query("select msmf_kode, msmf_nama from mst_smf where msmf_isaktif=1 order by msmf_nama");
        return $qry;
    }

    public function get_status_setting_general($message){
        $this->db->select('msg_value');
				// fix php7
        $this->db->where('msg_nama',$message, true);
        $this->db->from('mst_setting_general');
        $data = $this->db->get()->row();
        if (!empty($data->msg_value)) {
            return $data->msg_value;
        }
    }

    public function get_map_golongan_askes($golongan){
        $this->db->select('rgp_kode');
        $this->db->where('rgp_kode_askes',$golongan);
        $this->db->from('ref_gol_peserta');
        $data = $this->db->get()->row();
        if (!empty($data->rgp_kode)) {
            return $data->rgp_kode;
        }
    }

    public function change_status_setting_general($name,$value){
        $this->db->where('msg_nama', $name);
        $this->db->set('msg_value', $value, false);
        $this->db->set('msg_userupdate', $this->session->userdata('userid'));
        $this->db->set('msg_lastupdate', 'sysdate', false);
        $ret = $this->db->update('mst_setting_general');

        return $ret;
    }
	
	public function db_get_setting_file_sharing_server($nama_fungsi) {
		$this->db->select('*');
		$this->db->from("set_file_sharing_server sfss");
		$this->db->where("sfss.sfsserv_isaktif", "1");
		$this->db->where("lower(sfss.sfsserv_nama_fungsi) = lower('$nama_fungsi')", null, false);
		$query = $this->db->get();
		
		if($query->num_rows() > 0) {
			return $query->row_array();
		} else {
			return false;
		}
	}

    public function db_get_setting_file_sharing_server_by_code($kode) {
        $this->db->select('*');
        $this->db->from("set_file_sharing_server sfss");
        $this->db->where("sfss.sfsserv_kode", $kode);
        $query = $this->db->get();
        
        if($query->num_rows() > 0) {
            return $query->row_array();
        } else {
            return false;
        }
    }	
}

?>