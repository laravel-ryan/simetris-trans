<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Pengolahan_darah_lanjutan extends MY_Controller {


	public function __construct() {
		parent::__construct();
        $this->menu['top_menu'] = TRUE;
        $this->data['title'] = 'UPTD - PENGOLAHAN DARAH LANJUTAN';

        $this->load->model("uptd/pengolahan_darah_lanjutan_model");  
    }

    public function index() {
        $this->data['jenis_darah'] = $this->pengolahan_darah_lanjutan_model->getJenisDarah();
        $this->data['kantong_labu_darah'] = $this->pengolahan_darah_lanjutan_model->getKantongLabuDarah();
        $this->render('uptd/view_pengolahan_darah_lanjutan', $this->data, $this->menu);
    }

    public function search_riwayat_penggabungan() {
        $params = $this->input->post();
        $riwayatPenggabungan = $this->pengolahan_darah_lanjutan_model->getRiwayatPenggabungan($params);
        echo json_encode($riwayatPenggabungan);
        exit;
    }

    public function get_lot_kantong_darah() {
        $kodeKantong = $this->input->post('kodeKantong');
        $detailKantong = $this->pengolahan_darah_lanjutan_model->getDetailKantongLabuDarah($kodeKantong);
        echo json_encode($detailKantong);
    }
}