<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';

class Donor_darah extends BD_Controller {
    private $result="";
    public function __construct() {
        parent::__construct();
        $this->auth();
        $model = array('api/Donor_darah_model', 'api/Referensi_model');
        $this->load->model($model);
    }

    public function registrasi_post()
    {
        $this->load->helper('sys_helper');

        // Debug logging for incoming payloads (CI Input vs REST_Controller)
        $ciInputPost  = $this->input->post(NULL, true);
        $restPostArgs = $this->post(NULL, true);
        log_message('error', 'Donor_darah::registrasi_post CI_INPUT_POST: ' . json_encode($ciInputPost));
        log_message('error', 'Donor_darah::registrasi_post REST_POST_ARGS: ' . json_encode($restPostArgs));

        $data = 0;
        $params = array(
            'trdd_no_ident' => $this->input->post('TRDD_NO_IDENT'),
            'trdd_status_pendonor' => $this->input->post('TRDD_STATUS_PENDONOR'),
            'trdd_nama' => $this->input->post('TRDD_NAMA'),
            'trdd_gender' => $this->input->post('TRDD_GENDER'),
            'trdd_tempat_lahir' => $this->input->post('TRDD_TEMPAT_LAHIR'),
            'trdd_tanggal_lahir' => $this->input->post('TRDD_TANGGAL_LAHIR'),
            'ref_agama_rag_kode' => $this->input->post('REF_AGAMA_RAG_KODE'),
            'trdd_nama_alamat' => $this->input->post('TRDD_NAMA_ALAMAT'),
            'trdd_rt' => $this->input->post('TRDD_RT'),
            'trdd_rw' => $this->input->post('TRDD_RW'),
            'ref_kelurahan_rkl_kode' => $this->input->post('REF_KELURAHAN_RKL_KODE'),
            'ref_kecamatan_rkc_kode' => $this->input->post('REF_KECAMATAN_RKC_KODE'),
            'ref_kotakab_rko_kode' => $this->input->post('REF_KOTAKAB_RKO_KODE'),
            'ref_propinsi_rpr_kode' => $this->input->post('REF_PROPINSI_RPR_KODE'),
            'trdd_bb' => $this->input->post('TRDD_BB'),
            'trdd_tb' => $this->input->post('TRDD_TB'),
            'trdd_tgl_donor_terakhir' => $this->input->post('TRDD_TGL_DONOR_TERAKHIR'),
            'trdd_tempat_donor_terakhir' => $this->input->post('TRDD_TEMPAT_DONOR_TERAKHIR'),
            'trdd_donor_ke' => $this->input->post('TRDD_DONOR_KE'),
            'trdd_no_kartu_donor' => $this->input->post('TRDD_NO_KARTU_DONOR'),
            'ref_pekerjaan_rpk_kode' => $this->input->post('REF_PEKERJAAN_RPK_KODE'),
            'ref_goldar_rgd_kode' => $this->input->post('REF_GOLDAR_RGD_KODE'),
            'trdd_telp' => $this->input->post('TRDD_TELP'),
            'trdd_tanggal_rencana' => $this->input->post('TRDD_TANGGAL_RENCANA'),
            'trans_agenda_uptd_taum_id' => $this->input->post('TRANS_AGENDA_UPTD_TAUM_ID'),
            'trdd_no_antrian_kegiatan' => $this->input->post('TRDD_NO_ANTRIAN_KEGIATAN'),
            'isian_pasien'=> $this->input->post('TRANS_ISIAN_PASIEN')
        );

        if (!empty($params)) {
            $data = $this->Donor_darah_model->add_request_donor_darah($params);
        }
        $kegiatan = $this->Referensi_model->get_all_kelompok_donor_darah()->result_array();
        $nama_kegiatan_donor = 'Donor Darah';
        foreach ($kegiatan as $value) {
            if ($this->input->post('TRANS_AGENDA_UPTD_TAUM_ID') == $value['TAUM_ID']) {
                $nama_kegiatan_donor = $value['TAUM_NAMA_AGENDA'];
            }
        }

        if ($data == 1) {
            
            // Ambil data dari input form
            $nama_peserta   = $this->input->post('TRDD_NAMA');
            $tgl_donor      = $this->input->post('TRDD_TANGGAL_RENCANA');
            $no_antrian     = $this->input->post('TRDD_NO_ANTRIAN_KEGIATAN');
            $no_telp        = $this->input->post('TRDD_TELP');
            $nama_kegiatan  = $nama_kegiatan_donor;

            // Siapkan daftar redaksi
            $list_redaksi = [
                "Anda telah terdaftar untuk melakukan donor darah atas nama $nama_peserta pada kegiatan $nama_kegiatan pada tanggal $tgl_donor nomor antrian $no_antrian.",
                "Halo $nama_peserta, Anda telah terdaftar sebagai peserta donor darah pada kegiatan $nama_kegiatan tanggal $tgl_donor. Nomor antrian Anda adalah $no_antrian.",
                "Hai $nama_peserta, terima kasih sudah mendaftar donor darah pada kegiatan $nama_kegiatan! Jadwal Anda: $tgl_donor. Nomor antrian: $no_antrian. Sampai jumpa di lokasi donor darah.",
                "Pendaftaran Anda atas nama $nama_peserta untuk donor darah pada kegiatan $nama_kegiatan tanggal $tgl_donor telah berhasil. Nomor antrian: $no_antrian.",
                "Yth. $nama_peserta, Anda terdaftar donor darah pada kegiatan $nama_kegiatan tanggal $tgl_donor. Nomor antrian Anda: $no_antrian. Terima kasih atas partisipasinya.",
                "Terima kasih $nama_peserta! Anda terdaftar donor darah pada kegiatan $nama_kegiatan tanggal $tgl_donor dengan nomor antrian $no_antrian. Setetes darah Anda berarti bagi sesama."
            ];

            // Pilih redaksi secara acak
            $pesan = $list_redaksi[array_rand($list_redaksi)];

            // Panggil fungsi notifikasi
            simetris_wa($no_telp, $pesan, '', '9', 'boolean', 'UPTD');

            // simetris_wa($this->input->post('TRDD_TELP'), 'Anda telah terdaftar untuk melakukan donor darah atas nama '.$this->input->post('TRDD_NAMA').' pada kegiatan '.$nama_kegiatan_donor.' pada tanggal '.$this->input->post('TRDD_TANGGAL_RENCANA').' nomor antrian '.$this->input->post('TRDD_NO_ANTRIAN_KEGIATAN'), '', '9', 'boolean', 'UPTD');
        }

        $this->response($data);

    }


    public function nomor_antrian_kegiatan_get($TAUM_ID, $TRDD_TANGGAL_RENCANA){
        $data = 0;
        $data = $this->Donor_darah_model->get_nomor_antrian_kegiatan($TAUM_ID, $TRDD_TANGGAL_RENCANA);
        $this->response($data);
    }

    public function get_riyawat_donor_get($no_ident, $now = '', $kelompok_donor_darah = '1'){
        $response = array();
        if (!empty($no_ident)) {
            $data = $this->Donor_darah_model->get_pendonor_history($no_ident, $now, $kelompok_donor_darah);
            if (!empty($data)) {
                $response['status'] = $data['status'];
                $response['msg'] = $data['msg'];
                $response['validation_error'] = $data['validation_error'];
                if (!empty($data['data']['namaDonor'])) {
                    $count = strlen($data['data']['namaDonor']) - 7;
                    $output = substr_replace($data['data']['namaDonor'], str_repeat('*', $count), 2, $count);
                    $response['nama'] = $output;
                    $response['type'] = $data['data']['jenisKelamin'];
                    $response['nomer'] = $data['data']['noKartu'];
                }
            }
        }
    
        $this->response($response);
    }

    public function get_data_donor_get($no_ident, $tgl_rencana, $kelompok_donor_darah = '1'){
        $response = array();
        if (!empty($no_ident)) {
            $response = $this->Donor_darah_model->get_pendonor_history($no_ident, $tgl_rencana, $kelompok_donor_darah);
        }
    
        $this->response($response);
    }

    public function validasi_masa_donor_get($no_ident, $tgl_rencana, $kelompok_donor_darah = '1'){
        $response = array();
        if (!empty($no_ident)) {
            $response = $this->Donor_darah_model->get_validasi_pendonor($no_ident, $tgl_rencana, $kelompok_donor_darah);
        }
    
        $this->response($response);
    }

    public function riyawat_req_donor_get($no_ident)
    {
        if (empty($no_ident)) {
            $response = ['status' => 0];
            $this->response($response);
        }

        $data = $this->Donor_darah_model->get_riyawat_req_donor($no_ident);

        if (!empty($data)) {
            $response = [
                'status' => 1,
                'data' => $data
            ];
        } else {
            $response = ['status' => 0];
        }

        $this->response($response);
    }

    public function get_registrasi_form_get(){
        $response = $this->Donor_darah_model->get_registrasi_form();
        $this->response($response);
    }

    public function print_bukti_registrasi_get($IdPendonorOnline, $kertas = '80mm')
    {
        
        $this->load->model( array(
            "uptd/trans_distribusi_model",
            "uptd/trans_aftap_model",
            "uptd/trans_reg_donor_model"
        ) );
        $this->load->library('pdf');
        $rs = $this->trans_distribusi_model->loadMstRs();
        $isOnline = true;
        if($IdPendonorOnline){
            $dataOnline = array();
            $dataOnlineDonor = $this->trans_reg_donor_model->dbGetDataRegOnlineDonorByParams(array('trIdPendonorOnline'=>$IdPendonorOnline));
            $dataOnline = $dataOnlineDonor->row();
            $response = array(
                "is_online"     => $isOnline,
                "online"        => $dataOnline,
                "process"       => false,
                "status"        => false,
                "donor"         => array(),
                "rs"            => $rs->row(),
                'pageRegister'  => true
            );
            if($kertas === '80mm'){
                $this->load->view('uptd/view_cetak_pdf_bukti_registrasi_donor_80mm', $response);
            }else {
                $this->load->view('uptd/view_cetak_pdf_bukti_registrasi_donor', $response);
            }
        }
    }

}

