<?php

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * MASTER PETUGAS (UPTD).
 *
 * CRUD data petugas untuk dropdown "Nama Petugas" pada transaksi UPTD.
 * Mendukung penambahan Dokter maupun Non-Dokter. Data disimpan ke mst_pegawai
 * (mst_smf_msmf_kode NULL) sehingga langsung tampil pada dropdown.
 */
class Mst_petugas extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(array('uptd/mst_petugas_model'));
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['title'] = 'MASTER PETUGAS';
        $data = array();
        $this->render('view_mst_petugas', $data, $this->menu, FALSE);
    }

    public function get_petugas() {
        $params   = $this->input->post();
        $response = $this->mst_petugas_model->get_petugas($params);
        echo json_encode($response);
    }

    public function get_obj_petugas() {
        $params = $this->input->post();
        $object = array('status' => FALSE);
        $kode   = isset($params['KODE']) ? $params['KODE'] : NULL;
        $list   = $this->mst_petugas_model->get_petugas(array('KODE' => $kode));
        if (!empty($list['data'][0])) {
            $object = $list['data'][0];
            $object['status'] = TRUE;
        }
        echo json_encode($object);
    }

    public function add_petugas() {
        $params   = $this->input->post();
        $response = $this->mst_petugas_model->add_petugas($params);
        echo json_encode($response);
    }

    public function update_petugas() {
        $params   = $this->input->post();
        $response = $this->mst_petugas_model->update_petugas($params);
        echo json_encode($response);
    }

    public function delete_petugas() {
        $params   = $this->input->post();
        $response = $this->mst_petugas_model->delete_petugas($params);
        echo json_encode($response);
    }
}
?>
