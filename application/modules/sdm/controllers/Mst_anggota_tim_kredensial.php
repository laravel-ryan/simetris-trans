<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_anggota_tim_kredensial extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'sdm/mst_anggota_tim_kredensial_model');
        $this->load->model($model);
        $this->load->helper(array('sdm_helper'));
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $data['username'] = $this->session->userdata('username');
        $this->menu['active'] = 3;
        $data['data'] = $this->mst_anggota_tim_kredensial_model->loadDataAnggotaTimKredensial('');
        $this->render('sdm/view_mst_anggota_tim_kredensial', $data, $this->menu);
    }

    function loadDataPegawaiKredensial() {
        $response = array(
            'data' => array(),
            'msg' => ''
        );
        $param = array(
            'kode' => $_POST['kode']
        );
        $data_result = $this->mst_anggota_tim_kredensial_model->dataPegawaiKredensial($param);
        if ($data_result) {
            foreach ($data_result->result() as $row) {
                $response['data'][] = array(
                    'id' => $row->MPG_KODE,
                    'text' => $row->MPG_NIP . ' - ' . $row->MPG_NAMA,
                    'name' => $row->MPG_NAMA,
                    'kode_ketenagakerjaan' => $row->RJKTK_KODE,
                    'nama_ketenagakerjaan' => $row->RJKTK_NAMA
                );
            }
        } else {
            $response['msg'] = 'Data tidak ditemukan';
        }

        echo json_encode($response);
    }

    public function save() {
        if (!empty($_POST['aksi'])) {
            $issukses = '0';

            $data = array(
                'MST_TIM_KREDENSIAL_MTKRED_KODE' => $_POST['inputTimTAK'],
                'MST_PEGAWAI_MPG_KODE' => $_POST['inputPegawaiTAK'],
                'MATKRED_JABATAN' => $_POST['inputJabatanTAK'],
                'MATKRED_USERUPDATE' => $this->session->userdata('userid')
            );

            $insert = $this->mst_anggota_tim_kredensial_model->insert($data);

            if ($insert == true) {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data anggota tim kredensial berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
        }
        redirect('sdm/mst_anggota_tim_kredensial');
    }
    
    
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->mst_anggota_tim_kredensial_model->delete($id);
            if ($del == TRUE) {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data jadwal makan berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
        } else {
            redirect('sdm/mst_anggota_tim_kredensial');
        }
    }

    public function getFormValues() {
        $post = $this->input->post();

        if (!empty($post['id'])) {
            $id = $post['id'];
            $data = $this->mst_anggota_tim_kredensial_model->loadDataAnggotaTimKredensial($post);

            if ($data->num_rows() > 0) {
                $reData = $data->row();
                echo json_encode($reData);
            }
        }
    }

    public function loadTemplateTimKredensial() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => ''
        );
        $post = $this->input->post();
        $data_result = $this->mst_anggota_tim_kredensial_model->dataTemplateTimKredensial($post);
        if ($data_result->num_rows() > 0) {
            $response['status'] = TRUE;
            $response['msg'] = "";
            $response['data'] = $data_result->result_array();
        } else {
            $response['msg'] = 'Data tidak ditemukan';
        }

        echo json_encode($response);
    }

    public function saveTemplateTimKredensial() {
        $response = array(
            'sukses' => false,
            'kode_transaksi' => '',
            'msg' => ''
        );

        $post = $this->input->post();
        $data_result = $this->mst_anggota_tim_kredensial_model->saveTemplateTimKredensial($post);
        if ($data_result) {
            $response['sukses'] = $data_result['sukses'];
            $response['kode_template'] = $data_result['kode_template'];
            $response['msg'] = $data_result['msg'];
        } else {
            $response['msg'] = 'Data gagal disimpan/diubah';
        }
        echo json_encode($response);
    }

    public function deleteDetTemplateTimKredensial() {
        $kodeDetTemplate = $this->input->post("kodeDetTemplate");
        if( !empty($kodeDetTemplate) ){
            $response = $this->mst_anggota_tim_kredensial_model->deleteDetTemplateTimKredensial($kodeDetTemplate);
        }else{
            $response = array("status" => 0, "message" => "Invalid Kode Tim Kredensial");
        }
        echo json_encode($response);
        exit;
    }

    public function loadDetTemplateTimKredensial() {
        $response = array(
            'status' => FALSE,
            'msg' => "Parameter yang dikirim tidak valid.",
            'data' => array()
        );

        $post = $this->input->post();

        if (!empty($post)) {
            $data = $this->mst_anggota_tim_kredensial_model->loadDetTemplateTimKredensial($post);
            if ($data) {
                $response['status'] = TRUE;
                $response['msg'] = "";
                $response['data'] = $data->result_array();
            } else {
                $response['msg'] = "Tidak ada data untuk ditampilkan.";
            }
        }
        echo json_encode($response);
    }
}

/*
 * End of file: mst_anggota_tim_kredensial.php
 * Location: /application/modules/sdm/controllers
 */