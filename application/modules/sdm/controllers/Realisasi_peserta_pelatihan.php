<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class Realisasi_peserta_pelatihan extends MY_Controller {

    public function __construct() {
                parent::__construct();
                $this->load->helper(array('diklat_diklit_helper'));
                $model = array('menu_model', 'sdm/realisasi_peserta_pelatihan_model', 'sdm/trans_approval_pelatihan_model');
                $this->load->model($model);
                $this->menu['top_menu'] = TRUE;
                
        }

        public function index() {
                $data['username'] = $this->session->userdata('username');
                $this->menu['active'] = 3;
                $this->render('sdm/view_realisasi_peserta_pelatihan', $data, $this->menu, FALSE);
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
        
        public function loadDataPegawaiAktifByParams() {
            $response = array(
                'data' => array()
            );

            $postData = $this->input->post();

            if(!empty($postData['namaCariDataPegawai'])) {
                    $arrParams = array(
                        'radCariDataPegawai' => 'nama',
                        'namaCariDataPegawai' => $postData['namaCariDataPegawai']
                    );
                    
                    $this->load->model('diklat_diklit/trans_pelatihan_pegawai_model');
                    $data = $this->trans_pelatihan_pegawai_model->getDataPegawaiAktifByParams($arrParams);
                    
                    $arrData = array();
                    if($data->num_rows() > 0) {
                            foreach ($data->result() as $row) {
                                $arrData[] = array(
                                    'id' => $row->kode_pegawai,
                                    'text' => $row->nama
                                );
                            }
                    }

                    $response['data'] = $arrData;
            }

            echo json_encode($response);
        }


}

/*
 * End of file realisasi_peserta_pelatihan.php
 * Location: /application/modules/sdm/controllers
 */