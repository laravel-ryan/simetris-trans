<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_reaksi_transfusi extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model('uptd/laporan_reaksi_transfusi_model');
        $this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'Laporan Reaksi Transfusi';
	}

	public function index() {
		$this->render('uptd/view_laporan_reaksi_transfusi', $data, $this->menu, FALSE);
	}

	public function loadLaporan() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Parameter yang dikirim tidak valid'
        );
        $post = $this->input->post();
        $cek = $this->cekParam($post);
        if ($cek['isValid']) {
            $data = $this->laporan_reaksi_transfusi_model->loadLaporan($cek['newParam']);
            $response['data'] = $data;
            if ($data) {
                $response['status'] = TRUE;
                $response['msg'] = '';
            } else {
                $response['status'] = FALSE;
                $response['msg'] = 'Tidak ditemukan data';
            }
        } else {
            $response['status'] = FALSE;
            $response['msg'] = $cek['msgValid'];
        }
        echo json_encode($response);
	}

    public function cekParam($param) {
        $isValid = TRUE;
        $msgValid = '';
        if (!empty($param['inputTglAwal']) AND !empty($param['inputTglAkhir'])) {
            $isValid = TRUE;
            $msgValid = '';
        } else {
            $isValid = FALSE;
            $msgValid = 'Masukkan tanggal transfusi.';
        }
        $cek = array(
            'isValid' => $isValid,
            'msgValid' => $msgValid,
            'newParam' => $param
        );
        return $cek;
    }
}