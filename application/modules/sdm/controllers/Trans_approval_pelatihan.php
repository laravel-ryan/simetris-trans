<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class Trans_approval_pelatihan extends MY_Controller {

    public function __construct() {
                parent::__construct();
                $this->load->helper(array('diklat_diklit_helper'));
                $model = array('menu_model', 'sdm/trans_approval_pelatihan_model');
                $this->load->model($model);
                $this->menu['top_menu'] = TRUE;
                
        }

        public function index() {
                $data['username'] = $this->session->userdata('username');
                $this->menu['active'] = 3;
                $this->render('sdm/view_trans_approval_pelatihan', $data, $this->menu, FALSE);
        }

        public function loadDataUsulanPelatihan() {
                $response = array(
                        'data' => array(),
                        'msg' => 'Tanggal tidak boleh kosong.'
                );

                $postData = $this->input->post();

                if (!empty($postData['tanggalAwalFilter']) && !empty($postData['tanggalAkhirFilter'])) {

                        $response['msg'] = 'Tidak ada data untuk ditampilkan.';

                        $data = $this->trans_approval_pelatihan_model->dbGetDataUsulanPelatihan($postData);

                        if ($data->num_rows() > 0) {
                                $response['data'] = $data->result_array();
                                $response['msg'] = '';
                        }
                }

                echo json_encode($response);
        }

        public function loadDataUsulanPelatihanByTransId() {
                $response = array(
                        'data' => array(),
                        'msg' => 'Parameter yang dikirim tidak valid'
                );

                $postData = $this->input->post();

                if (!empty($postData['hiddenSelfTrId'])) {

                        $transId = $postData['hiddenSelfTrId'];

                        $response['msg'] = 'Transaksi yang diminta tidak ditemukan';

                        $data = $this->trans_approval_pelatihan_model->dbGetDataUsulanPelatihanByTransId($transId);

                        if ($data->num_rows() > 0) {
                                $response['data'] = $data->row_array();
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

                        $data = $this->trans_approval_pelatihan_model->dbGetDataPesertaPelatihan($postData);

                        if ($data->num_rows() > 0) {
                                $response['data'] = $data->result_array();
                                $response['msg'] = '';
                        }
                }

                echo json_encode($response);
        }

        public function loadSubBidangByParent() {
                $response = array();
                if (!empty($_POST['kodeBidang'])) {

                        $kodeBidang = $_POST['kodeBidang'];

                        $optData = $this->trans_approval_pelatihan_model->dbGetSubBidangByParent($kodeBidang);
                        if ($optData) {
                                $response = $optData->result_array();
                        }
                }

                echo json_encode($response);
        }

        public function listPegawaiPelatihanAktif() {
                $response = array(
                        'data' => array(),
                        'msg' => 'Kriteria pencarian harap diisi.'
                );

                if (!empty($_POST['namaCariDataPegawai'])) {
                        $data = $this->trans_approval_pelatihan_model->getDataPegawaiPelatihanAktifByParams($_POST);

                        if ($data->num_rows() > 0) {
                                $response['msg'] = '';
                                $response['data'] = $data->result_array();
                        }
                } else {
                        $response['msg'] = 'Tidak ada data ditemukan. Silakan coba dengan kriteria pencarian yang lain.';
                }

                echo json_encode($response);
        }

        function loadDataBiayaPelatihan() {
                $response = array(
                        'status' => FALSE,
                        'msg' => 'Parameter yang dikirim tidak valid.',
                        'data' => array()
                );
                $post = $this->input->post();

                if (!empty($post)) {

                        $data = $this->trans_approval_pelatihan_model->dbGetDataBiayaPelatihan($post);

                        if ($data->num_rows() > 0) {
                                $response['status'] = TRUE;
                                $response['msg'] = '';
                                $response['data'] = $data->result_array();
                        } else {
                                $response['status'] = TRUE;
                                $response['msg'] = 'Tidak ada data untuk ditampilkan';
                        }
                }

                echo json_encode($response);
        }

        function loadBiayaByPesertaId() {
                $response = array(
                        'status' => FALSE,
                        'msg' => 'Data transaksi tidak ditemukan.',
                        'data' => array()
                );

                $post = $this->input->post();

                if (!empty($post['transIdPelatihan']) && !empty($post['transIdPeserta'])) {
                        $transIdPelatihan = $post['transIdPelatihan'];
                        $transIdPeserta = $post['transIdPeserta'];

                        $params = array(
                                'transIdPelatihan' => $transIdPelatihan,
                                'transIdPeserta' => $transIdPeserta
                        );

                        $data = $this->trans_approval_pelatihan_model->dbGetBiayaPelatihanByPesertaId($params);

                        if ($data->num_rows() > 0) {
                                $response['status'] = TRUE;
                                $response['msg'] = '';
                                $response['data'] = $data->result_array();
                        } else {
                                $response['msg'] = '';
                        }
                }

                echo json_encode($response);
        }
        
        function loadDataDokumenPelatihan() {
                $response = array(
                        'data' => array(),
                        'data_files' => array(),
                        'msg' => 'Kode usulan pelatihan tidak ditemukan.'
                );

                $postData = $this->input->post();

                if (!empty($postData['hiddenTrIdPelatihanInputDokumen'])) {

                        $data = $this->trans_approval_pelatihan_model->dbGetDataDokumenPelatihan($postData);

                        if ($data->num_rows() > 0) {
                                $response['data'] = $data->result_array();
                                $response['msg'] = '';
                        }
                }

                echo json_encode($response);
        }
        
        function toggleSetujuUsulan() {
                $response = array(
                        'data' => array(),
                        'status' => FALSE,
                        'msg' => 'Data transaksi tidak ditemukan.'
                );
                
                $postData = $this->input->post();
                
                if(!empty($postData['hiddenTrIdPelatihanBatalSetuju']) && isset($postData['toggleType'])) {
                        $trIdPelatihan = $postData['hiddenTrIdPelatihanBatalSetuju'];
                        $toggleType = $postData['toggleType'];
                        $keteranganBatalSetuju = isset($postData['keteranganBatalSetuju'])?$postData['keteranganBatalSetuju']:'';
                        
                        $params = array('trIdPelatihan', 'toggleType', 'keteranganBatalSetuju');
                        
                        $updateStatusSetujuPelatihan = $this->trans_approval_pelatihan_model->dbUpdateStatusSetujuPelatihan(compact($params));
                        
                        if($toggleType == '1') {
                                if($updateStatusSetujuPelatihan) {
                                        $response['msg'] = "Pelatihan berhasil disetujui.";
                                        $response['status'] = TRUE;

                                } else {
                                        $response['msg'] = "Terjadi kesalahan saat memproses persetujuan pelatihan. Data belum berhasil diperbaharui!";
                                }
                        } else {
                                if($updateStatusSetujuPelatihan) {
                                        $response['msg'] = "Persetujuan pelatihan berhasil dibatalkan.";
                                        $response['status'] = TRUE;

                                } else {
                                        $response['msg'] = "Terjadi kesalahan saat memproses batal persetujuan pelatihan. Data belum berhasil diperbaharui!";
                                }
                        }
                }
                
                echo json_encode($response);
        }

}

/*
 * End of file trans_approval_pelatihan.php
 * Location: /application/modules/sdm/controllers
 */