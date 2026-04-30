<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class Batch_shift_pegawai extends MY_Controller {

        public function __construct() {
                parent::__construct();
                $this->load->helper(array('sdm_helper'));
                $model = array('menu_model', 'sdm/batch_shift_pegawai_model');
                $this->load->model($model);
                $this->menu['top_menu'] = TRUE;
        }

        public function index() {
                $data['username'] = $this->session->userdata('username');
                $this->menu['active'] = 3;
                $data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? '1' : '0';
                $data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
                $this->render('sdm/view_batch_shift_pegawai', $data, $this->menu, FALSE);
        }

        public function loadDataShiftPreview() {
                $response = array(
                        'status' => FALSE,
                        'data' => array(),
                        'msg' => 'Parameter kosong!'
                );
                if (!empty($_POST['shiftAwal']) && !empty($_POST['shiftAkhir']) && !empty($_POST['tanggalAwal']) && !empty($_POST['tanggalAkhir'])) {
                        $shiftAwal = $_POST['shiftAwal'];
                        $shiftAkhir = $_POST['shiftAkhir'];
                        $tanggalAwal = $_POST['tanggalAwal'];
                        $tanggalAkhir = $_POST['tanggalAkhir'];

                        $msuKode = !empty($_POST['satker']) ? $_POST['satker'] : '';

                        $data = $this->batch_shift_pegawai_model->previewDataPegawaiUbah($msuKode, $shiftAwal, $shiftAkhir, $tanggalAwal, $tanggalAkhir);

                        if ($data->num_rows() > 0) {

                                $response['status'] = TRUE;
                                $response['data'] = $data->result_array();
                                $response['msg'] = '';
                        } else {

                                $response['msg'] = 'Tidak ada data untuk ditampilkan';
                        }
                }

                echo json_encode($response);
        }

        public function doBatchShiftPegawai() {
                $response = array(
                        'status' => FALSE,
                        'data' => array(),
                        'msg' => 'Parameter kosong!'
                );
                if (!empty($_POST['shiftAwal']) && !empty($_POST['shiftAkhir']) && !empty($_POST['tanggalAwal']) && !empty($_POST['tanggalAkhir'])) {
                        $shiftAwal = $_POST['shiftAwal'];
                        $shiftAkhir = $_POST['shiftAkhir'];
                        $tanggalAwal = $_POST['tanggalAwal'];
                        $tanggalAkhir = $_POST['tanggalAkhir'];

                        $msuKode = !empty($_POST['satker']) ? $_POST['satker'] : '';

                        $data = $this->batch_shift_pegawai_model->previewDataPegawaiUbah($msuKode, $shiftAwal, $shiftAkhir, $tanggalAwal, $tanggalAkhir);

                        if ($data->num_rows() > 0) {

                                $response['status'] = TRUE;
                                $response['msg'] = '';

                                // do batch!
                                $this->batch_shift_pegawai_model->sqlBatchShiftPegawai($msuKode, $shiftAwal, $shiftAkhir, $tanggalAwal, $tanggalAkhir);
                        } else {

                                $response['msg'] = 'Tidak ada data untuk dilakukan <i>batch shift</i>';
                        }
                }

                echo json_encode($response);
        }

}

/*
 * End of file batch_shift_pegawai.php
 * Location: /application/modules/sdm/controllers
 */