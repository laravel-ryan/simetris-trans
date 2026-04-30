<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class Trans_verif_pelatihan_persatker extends MY_Controller {

        public function __construct() {
                parent::__construct();
                $this->load->helper(array('diklat_diklit_helper'));
                $this->load->library(array('form_validation'));
                $model = array('menu_model', 'sdm/trans_verif_pelatihan_persatker_model');
                $this->load->model($model);
                $this->menu['top_menu'] = TRUE;
        }

        public function index() {
                $data['username'] = $this->session->userdata('username');
                $this->menu['active'] = 3;
                $this->render('sdm/view_trans_verif_pelatihan_persatker', $data, $this->menu, FALSE);
        }

        public function loadDataUsulanPelatihan() {
                $response = array(
                        'data' => array(),
                        'msg' => 'Tanggal tidak boleh kosong.'
                );

                $postData = $this->input->post();

                if (!empty($postData['tanggalAwalFilter']) && !empty($postData['tanggalAkhirFilter'])) {

                        $response['msg'] = 'Tidak ada data untuk ditampilkan.';

                        $data = $this->trans_verif_pelatihan_persatker_model->dbGetDataUsulanPelatihan($postData);

                        if ($data->num_rows() > 0) {
                                $response['data'] = $data->result_array();
                                $response['msg'] = '';
                        }
                }

                echo json_encode($response);
        }

        public function loadDataPesertaPelatihan() {
                $response = array(
                        'data' => array(),
                        'msg' => 'Kode usulan pelatihan tidak ditemukan.'
                );

                $postData = $this->input->post();

                if (!empty($postData['hiddenTrIdPelatihan'])) {
                        $this->load->model('sdm/trans_approval_pelatihan_model');
                        $data = $this->trans_approval_pelatihan_model->dbGetDataPesertaPelatihan($postData);

                        if ($data->num_rows() > 0) {
                                $response['data'] = $data->result_array();
                                $response['msg'] = '';
                        }
                }

                echo json_encode($response);
        }

        public function toggleStatusVerifPeserta() {
                $response = array(
                    'status' => FALSE,
                    'msg' => 'Parameter yang dikirim tidak valid',
                    'data' => array()
                );

                $rules = array(
                    array(
                        'field' => 'trIdPeserta',
                        'label' => 'ID Peserta',
                        'rules' => 'required'
                    ),
                );
                
                $this->form_validation->set_rules($rules);
                $this->form_validation->set_message('required', '%s harus diisi.');
                
                if($this->form_validation->run()) {
                    $postData = $this->input->post();
                    $verif = $this->trans_verif_pelatihan_persatker_model->dbToggleStatusVerifPeserta($postData);
                    
                    if($verif) {
                        $response['status'] = TRUE;
                        
                        if($postData['statusVerifPeserta']) {
                            $response['msg'] = 'Verifikasi peserta berhasil dilakukan!';
                        } else {
                            $response['msg'] = 'Batal verifikasi peserta berhasil dilakukan!';
                        }
                    } else {
                        $response['msg'] = 'Terjadi kesalahan saat memproses verifikasi data';
                    }
                } else {
                    $response['msg'] = validation_errors();
                }
                
                echo json_encode($response);
        }
        
        public function batalIkut() {
                $response = array(
                    'status' => FALSE,
                    'msg' => 'Parameter yang dikirim tidak valid',
                    'data' => array()
                );

                $rules = array(
                    array(
                        'field' => 'hiddenTrIdPesertaBatalIkut',
                        'label' => 'ID Peserta',
                        'rules' => 'required'
                    ),
                    array(
                        'field' => 'keteranganBatalIkut',
                        'label' => 'Keterangan batal',
                        'rules' => 'required'
                    ),
                );
                
                $this->form_validation->set_rules($rules);
                $this->form_validation->set_message('required', '%s harus diisi.');
                
                if($this->form_validation->run()) {
                    $postData = $this->input->post();
                    $cmd = $this->trans_verif_pelatihan_persatker_model->dbBatalIkut($postData);
                    
                    if($cmd) {
                        $response['status'] = TRUE;
                        $response['msg'] = 'Pembatalan peserta berhasil dilakukan!';
                    } else {
                        $response['msg'] = 'Terjadi kesalahan saat memproses verifikasi data';
                    }
                } else {
                    $response['msg'] = validation_errors();
                }
                
                echo json_encode($response);
        }
        
        public function listPegawaiAktif() {
                $response = array(
                        'data' => array(),
                        'msg' => 'Kriteria pencarian harap diisi.'
                );

                if (!empty($_POST['radCariDataPegawai'])) {
                        if (!empty($_POST['hiddenTrIdPelatihan'])) {
                                $data = $this->trans_verif_pelatihan_persatker_model->getDataPegawaiAktifByParams($_POST);

                                if ($data->num_rows() > 0) {
                                        $response['msg'] = '';
                                        $response['data'] = $data->result_array();
                                }
                        } else {
                                $response['msg'] = 'Belum ada transaksi yang dipilih';
                        }
                } else {
                        $response['msg'] = 'Tidak ada data ditemukan. Silakan coba dengan kriteria pencarian yang lain.';
                }

                echo json_encode($response);
        }
        
        public function tambahPeserta() {
                $response = array(
                    'status' => FALSE,
                    'msg' => 'Parameter yang dikirim tidak valid',
                    'data' => array()
                );

                $rules = array(
                    array(
                        'field' => 'trIdPelatihan',
                        'label' => 'ID Pelatihan',
                        'rules' => 'required'
                    ),
                    array(
                        'field' => 'dataPegawai',
                        'label' => 'Data pegawai',
                        'rules' => 'required'
                    ),
                );
                
                $this->form_validation->set_rules($rules);
                $this->form_validation->set_message('required', '%s harus diisi.');
                
                if($this->form_validation->run()) {
                    $postData = $this->input->post();
                    $cmd = $this->trans_verif_pelatihan_persatker_model->dbTambahPeserta($postData);
                    
                    if($cmd) {
                        $response['status'] = TRUE;
                        $response['msg'] = 'Pegawai berhasil ditambahkan ke dalam daftar peserta pelatihan!';
                    } else {
                        $response['msg'] = 'Terjadi kesalahan saat memproses data';
                    }
                } else {
                    $response['msg'] = validation_errors();
                }
                
                echo json_encode($response);
        }

}

/*
 * End of file trans_verif_pelatihan_persatker.php
 * Location: /application/modules/sdm/controllers
 */