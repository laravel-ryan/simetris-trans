<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Info_jadwal_kredensial extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$model = array('sdm/info_jadwal_kredensial_model', 'sdm/approval_kredensial_model');
		$this->load->model($model);
		$this->load->helper('sdm_helper');
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
        $data['dtitle'] = ' Info Jadwal Kredensial';
        $this->render('sdm/view_info_jadwal_kredensial', $data, $this->menu);
    }

    public function cetak_pdf_info_jadwal_kredensial(){
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid!',
            'jadwal' => array()
        );

        $param =  $this->input->get();

        if (!empty($param['tanggal_awal']) && !empty($param['tanggal_akhir'])) {
            $jadwal = $this->info_jadwal_kredensial_model->loadJadwalKredensial($param);

            if (empty($jadwal)) {
                echo 'Data jadwal kredensial tidak ditemukan.';
            } else {
            	$response['jadwal'] = $jadwal->result();
            	$response['tanggal_awal'] = $param['tanggal_awal'];
            	$response['tanggal_akhir'] = $param['tanggal_akhir'];
            	if (empty($param['kode_tim'])) {
            		$response['nama_tim'] = "Semua";
            	} else {
            		$response['nama_tim'] = $response['jadwal'][0]->NAMA_TIM;
            	}
            	                
                $this->load->library(array('Pdf'));
                $this->load->view('sdm/view_pdf_info_jadwal_kredensial.php', $response);
            }
        } else {
            echo 'Parameter tidak valid. Silakan refresh halaman.';
        }
    }
}