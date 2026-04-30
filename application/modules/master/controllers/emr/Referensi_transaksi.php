<?php
/*
Initial created by: Rati Dian
Email             : rati.dian@gmail.com
Created on        : 1/14/2021 9:41 AM
*/

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Referensi_transaksi extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $model = array('master/emr/master_emr_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'Referensi Transaksi EMR';
        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
        $this->info = array(
            'title' => 'REFERENSI TRANSAKSI EMR',
        );
    }

    public function index() {
        $data = array();
        $tran_result = $this->master_emr_model->get_list_transaksi_emr();

        $data['info'] = $this->info;
        $data['transaksi'] = json_encode($tran_result);
        $data['parent'] = $this->master_emr_model->get_list_parent();
        $this->render('master/emr/referensi_transaksi.php', $data, $this->menu, false);
    }

    public function load_referensi_by_id() {
        $response = array(
            'msg' => '',
            'data' => NULL
        );

        if (!empty($_POST['params']['idRef'])) {
            $idRef = $_POST['params']['idRef'];
            $data = $this->master_emr_model->get_transaksi_emr_by_id($idRef);
            if (!empty($data)) {
                $response['data'] = $data;
            } else {
                $response['msg'] = 'Data tidak ditemukan';
            }
        } else {
            $response['msg'] = 'Id template kosong';
        }
        echo json_encode($response);
    }

    public function load_referensi() {
        $response = array(
            'msg' => '',
            'data' => NULL
        );

        $data = $this->master_emr_model->get_list_transaksi_emr();
        if (!empty($data)) {
            $response['data'] = $data;
        } else {
            $response['msg'] = 'Data tidak ditemukan';
        }

        echo json_encode($response);
    }

    public function save_referensi_emr() {
        $result = array(
            'idRef' => NULL,
            'status' => 0,
            'msg' => ''
        );

        $this->load->library('form_validation');

        $temp = !empty($_POST['temp']) ? $_POST['temp'] : NULL;
        $this->form_validation->set_rules('temp[inputNama]', 'Nama Transaksi', 'required');
        $this->form_validation->set_rules('temp[inputParent]', 'Parent', 'required');
        $this->form_validation->set_rules('temp[inputTipe]', 'Tipe'. 'required');
        $this->form_validation->set_rules('temp[inputJenisCakupan]', 'Jenis Cakupan', 'required');

        if ($this->form_validation->run() == TRUE) {
            $userId = $this->session->userdata('userid');
            $nama = !empty($temp['inputNama']) ? $temp['inputNama'] : NULL;
            $keterangan = !empty($temp['inputKeterangan']) ? $temp['inputKeterangan'] : NULL;
            $tipe = !empty($temp['inputTipe']) ? $temp['inputTipe'] : NULL;
            $jenisCakupan = !empty($temp['inputJenisCakupan']) ? $temp['inputJenisCakupan'] : NULL;
            $defaultTampil = !empty($temp['inputDefaultTampil']) ? '1' : '0';
            $parent = !empty($temp['inputParent']) ? $temp['inputParent'] : '0';
            $kategoriSoap = !empty($temp['inputKategoriSoap']) ? $temp['inputKategoriSoap'] : NULL;
            $kategoriFile = !empty($temp['inputKategoriFile']) ? $temp['inputKategoriFile'] : NULL;
            $waktuPemeriksaan = !empty($temp['inputWaktuPemeriksaan']) ? $temp['inputWaktuPemeriksaan'] : NULL;
            $menampilkanHistori = !empty($temp['inputMenampilkanHistori']) ? '1' : '0';
            $isAktif = !empty($temp['inputIsAktif']) ? '1' : '0';
            $urutan = !empty($temp['inputUrutan']) ? $temp['inputUrutan'] : NULL;

            $newRefTran = array(
                'RTE_NAMA' => $nama,
                'RTE_PARENT' => $parent,
                'RTE_TIPE' => $tipe,
                'RTE_KETERANGAN' => $keterangan,
                'RTE_ISAKTIF' => $isAktif,
                'RTE_USERUPDATE' => $userId,
                'RTE_URUTAN' => $urutan,
                'RTE_GRUP_WAKTU_PEMERIKSAAN' => $waktuPemeriksaan,
                'RTE_JENIS_CAKUPAN' => $jenisCakupan,
                'RTE_DEFAULT_TAMPIL' => $defaultTampil,
                'REF_KAT_FILE_HASIL_RKFH_KODE' => $kategoriFile,
                'RTE_IS_TAMPIL_HISTORI' => $menampilkanHistori,
                'RTE_KAT_SOAP' => $kategoriSoap
            );

            if (!empty($temp['inputIdReferensi'])) {
                $idRef = $temp['inputIdReferensi'];
                $result = $this->master_emr_model->update_ref_emr($idRef, $newRefTran);
            } else {
                $result = $this->master_emr_model->create_ref_emr($newRefTran);
            }
        } else {
            $result['idRef'] = $temp['inputIdReferensi'];
            $result['msg'] = validation_errors();
        }
        echo json_encode($result);
    }
}
