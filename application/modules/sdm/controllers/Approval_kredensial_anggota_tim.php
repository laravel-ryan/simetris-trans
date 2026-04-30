<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Approval_kredensial_anggota_tim extends MY_Controller {
    private $userSupervisor;

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
        $this->load->model(array('sdm/approval_kredensial_model'));
		$this->menu['top_menu'] = TRUE;

        $this->userSupervisorCuti = explode("|", USER_SUPERVISOR_CUTI);
        $this->setting_upload_file = 'upload_file_ekredensial';
        $this->setting_userSupervisor = 'anggota';
	}

	public function index() {
        $data['dtitle'] = ' Approval Kredensial Anggota Tim';
        $data['username'] = $this->session->userdata('username');
        $data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? '1' : '0';
        $data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
		$data['loginAsSuperpage'] = 'anggota';
        $this->render('sdm/view_approval_kredensial_anggota_tim', $data, $this->menu, FALSE);
    }

    // public function loadBerkasKredensial() {
    //     $response = array(
    //         'status' => FALSE,
    //         'msg' => "Parameter yang dikirim tidak valid.",
    //         'data' => array()
    //     );

    //     $post = $this->input->post();

    //     if (!empty($post)) {
    //         $data = $this->approval_kredensial_model->loadBerkasKredensial($post);
    //         if ($data) {
    //             $response['status'] = TRUE;
    //             $response['msg'] = "";
    //             $response['data'] = $data->row();
    //         } else {
    //             $response['msg'] = "Tidak ada data untuk ditampilkan.";
    //         }
    //     }
    //     echo json_encode($response);
    // }

    // public function simpan_berkas_kredensial() {
    //     $response = array(
    //         'sukses' => false,
    //         'kodeJadwalKredensial' => '',
    //         'msg' => ''
    //     );

    //     $post = $this->input->post();
    //     if (!empty($post['dataBA']) && !empty($post['kodeJadwalKredensial'])) {
    //         $data_result = $this->approval_kredensial_model->simpan_berkas_kredensial($post);
    //         if ($data_result) {
    //             $response['sukses'] = $data_result['sukses'];
    //             $response['kodeJadwalKredensial'] = $post['kodeJadwalKredensial'];
    //             $response['msg'] = $data_result['msg'];
    //         } else {
    //             $response['msg'] = 'Data gagal disimpan/diubah';
    //         }
    //     } else {
    //         $response['msg'] = 'Parameter tidak valid. Silakan refresh halaman.';
    //     }
        
    //     echo json_encode($response);
    // }

    // public function cetak_pdf_berita_acara(){
    //     $response = array(
    //         'status' => FALSE,
    //         'msg' => 'Parameter yang dikirim tidak valid!',
    //         'pengajuan' => array()
    //     );

    //     $param = $this->input->get();
    //     $id_pengajuan =  $this->input->get('id_pengajuan');        
    //     $id_pengajuan = str_replace('"',"", $id_pengajuan);

    //     if(!empty($id_pengajuan)){
    //         $pengajuan = $this->approval_kredensial_model->m_detail_kridensial($id_pengajuan);

    //         if (empty($pengajuan)) {
    //             echo 'Data pengajuan tidak ditemukan.';
    //         } else {
    //             $beritaAcara = $this->approval_kredensial_model->loadBerkasKredensial($param);

    //             $response['pengajuan'] = $pengajuan;
    //             if ($beritaAcara) {
    //                 $response['beritaAcara'] = $beritaAcara->row();
    //             }

    //             $this->load->library(array('Pdf'));
    //             $this->load->view('sdm/view_pdf_berita_acara_kredensial.php', $response);
    //         }
    //     } else {
    //         echo 'Parameter tidak valid. Silakan refresh halaman.';
    //     }
    // }

    // public function cetak_pdf_rekomendasi_spk(){
    //     $response = array(
    //         'status' => FALSE,
    //         'msg' => 'Parameter yang dikirim tidak valid!',
    //         'pengajuan' => array()
    //     );

    //     $data = array();
    //     $param = $this->input->get();
    //     $id_pengajuan =  $this->input->get('id_pengajuan');
    //     $id_pengajuan = str_replace('"',"", $id_pengajuan);        

    //     if(!empty($id_pengajuan)){
    //         $pengajuan = $this->approval_kredensial_model->m_detail_kridensial($id_pengajuan);

    //         if (empty($pengajuan)) {
    //             echo 'Data pengajuan tidak ditemukan.';
    //         } else {
    //             $kredensial = $this->approval_kredensial_model->loadBerkasKredensial($param);
    //             $kewenangan = $this->approval_kredensial_model->loadKewenanganKlinis($param);

    //             $response['pengajuan'] = $pengajuan;
    //             if ($kredensial) {
    //                 $response['kredensial'] = $kredensial->row();
    //             }

    //             if ($kewenangan) {
    //                 foreach($kewenangan as $row) {
    //                     if ($row['KOMPETENSI'] !== $temp1 || $row['SUB_KOMPETENSI'] !== $temp2 || $row['SUB_SUB_KOMPETENSI'] !== $temp3) {
    //                         if ($row['KOMPETENSI'] !== $temp1) {
    //                             array_push($data, $row);
    //                             $idx = count($data)-1;
    //                             $data[$idx]['IS_KEWENANGAN'] = '0';
    //                             $data[$idx]['LEVEL'] = '1';
    //                             $data[$idx]['DESKRIPSI'] = strtoupper($data[$idx]['KOMPETENSI']);
    //                             $temp1 = $row['KOMPETENSI'];
    //                             $temp2 = '-';
    //                             $temp3 = '-';
    //                         }
    //                         if ($row['SUB_KOMPETENSI'] !== $temp2) {
    //                             array_push($data, $row);
    //                             $idx = count($data)-1;
    //                             $data[$idx]['IS_KEWENANGAN'] = '0';
    //                             $data[$idx]['LEVEL'] = '2';
    //                             $data[$idx]['DESKRIPSI'] = strtoupper($data[$idx]['SUB_KOMPETENSI']);
    //                             $temp2 = $row['SUB_KOMPETENSI'];
    //                             $temp3 = '-';
    //                         }
    //                         if ($row['SUB_SUB_KOMPETENSI'] !== $temp3) {
    //                             array_push($data, $row);
    //                             $idx = count($data)-1;
    //                             $data[$idx]['IS_KEWENANGAN'] = '0';
    //                             $data[$idx]['LEVEL'] = '3';
    //                             $data[$idx]['DESKRIPSI'] = $data[$idx]['SUB_SUB_KOMPETENSI'];
    //                             $temp3 = $row['SUB_SUB_KOMPETENSI'];
    //                         }
    //                     }
    //                     array_push($data, $row);
    //                     $idx = count($data)-1;
    //                     $data[$idx]['IS_KEWENANGAN'] = '1';
    //                     $data[$idx]['DESKRIPSI'] = $data[$idx]['NAMA_KEWENANGAN'];
    //                 }

    //             }
    //             $response['kewenangan'] = $data;

    //             $this->load->library(array('Pdf'));
    //             $this->load->view('sdm/view_pdf_rekomendasi_spk.php', $response);
    //         }
    //     } else {
    //         echo 'Parameter tidak valid. Silakan refresh halaman.';
    //     }
    // }

    // public function simpanTtdBAKredensial() {
    //     $response = array(
    //         'status' => FALSE,
    //         'msg' => "Parameter yang dikirim tidak valid!"
    //     );
        
    //     $post = $this->input->post();
    //     if (!empty($post['KODE_PEGAWAI'])) {
    //         //$post['statusVerifikasi'] = '0'; // set status pengajuan cuti: belum diverifikasi (0)

    //         $response = $this->approval_kredensial_model->simpanTtdBAKredensial($post);
    //     }

    //     echo json_encode($response);
    // }
	
}

/*
 * End of file Approval_kredensial_sdm.php
 * Location: /application/modules/sdm/controllers
 */