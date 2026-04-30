<?php

/**
 * @author Esa Dwi Suryanta 
 * @since 7/24/2014
 * @return type
 */
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_jadwal_kamar extends MY_Controller {

    private $kode_mapping = array();

    public function __construct() {
        parent::__construct();
        $model = array(
            'master/mst_jadwal_kamar_model'
        );
        $this->load->helper(array());
        $this->load->model($model);
        $this->kode_mapping = array(
            'kode_fungsi_ruang' => array('4', '6')
        );
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $data = array(
            'ruang' => $this->load_data_ruang(array('kode_fungsi_ruang' => $this->kode_mapping['kode_fungsi_ruang']))
        );
        $this->menu['active'] = 3;
        $this->render('view_mst_jadwal_kamar', $data, $this->menu, FALSE);
    }

    public function load_data_ruang($param) {
        $data = array();
        $data_result = $this->mst_jadwal_kamar_model->loadDataRuang($param);
        if ($data_result) {
            $data = $data_result->result_array();
        }
        return json_encode($data);
    }

    public function load_data_hari() {
        $response = array(
            'valid' => true,
            'data' => array(),
            'msg' => ''
        );

        $param = array();
        $data_result = $this->mst_jadwal_kamar_model->loadDataHari($param);
        if ($data_result) {
            $response['data'] = $data_result->result_array();
        } else {
            $response['msg'] = 'Data tidak ditemukan';
        }

        echo json_encode($response);
    }

    public function load_data_kamar() {
        $response = array(
            'valid' => true,
            'data' => array(),
            'msg' => ''
        );
        $response['valid'] = true;
        $param = array(
            'kode_ruang' => isset($_POST['kode_ruang']) ? ($_POST['kode_ruang']) : ''
        );
        $data_result = $this->mst_jadwal_kamar_model->loadDataKamar($param);
        if ($data_result) {
            $response['data'] = $data_result->result_array();
        } else {
            $response['msg'] = 'Data tidak ditemukan';
        }
        echo json_encode($response);
    }

    public function load_jadwal_kamar() {
        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );
        if (!empty($_POST['kode_kamar'])) {
            $response['valid'] = true;
            $param = array(
                'kode_kamar' => !empty($_POST['kode_kamar']) ? ($_POST['kode_kamar']) : ''
            );
            $dataResult = $this->mst_jadwal_kamar_model->loadJadwalKamar($param);
            if ($dataResult) {
                $response['data'] = $dataResult->result_array();
            } else {
                $response['msg'] = "Data tidak ditemukan";
            }
        } else {
            $response['msg'] = "Data tidak valid";
        }
        echo json_encode($response);
    }

    public function save_jadwal_kamar() {
        $response = array(
            'valid' => false,
            'sukses' => false,
            'msg' => ''
        );
        $param = array(
            'data' => !empty($_POST['data']) ? $_POST['data'] : array(),
            'delete' => !empty($_POST['delete']) ? $_POST['delete'] : array()
        );
        $data_result = $this->mst_jadwal_kamar_model->saveJadwalKamar($param);
        if ($data_result) {
            $response['sukses'] = $data_result['sukses'];
            $response['msg'] = $data_result['msg'];
        } else {
            $response['msg'] = 'Data gagal disimpan/diubah';
        }
        echo json_encode($response);
    }

}