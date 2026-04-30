<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class Laporan_masa_aktif_sip extends MY_Controller {

        public function __construct() {
                parent::__construct();
                $this->load->helper(array('sdm_helper'));
                $model = array('menu_model', 'sdm/laporan_masa_aktif_sip_model', 'sdm/trans_status_shift_absensi_model');
                $this->load->model($model);
                $this->menu['top_menu'] = TRUE;

        }

        public function index() {

                $data['isAdmin'] = $this->session->userdata('isadmin')? FALSE:TRUE;

                $this->render('sdm/view_laporan_masa_aktif_sip', $data, $this->menu, FALSE);
        }

        function previewLaporan() {
				$postData = $this->input->post();
                if (!empty($postData)) {

                        // SELECT DATA
                        $data = $this->laporan_masa_aktif_sip_model->getDataLaporan($postData);

                        $arrData = array();
                        $jumlahData = $data->num_rows();
                        if($jumlahData >0) {
                            $arrData = $data->result_array();
                        }

                        $retval = array(
                                'data' => $arrData,
                                'jumlahData' => $jumlahData,
                        );
                        echo json_encode($retval);
                }
        }

        function printLaporanPdf() {
            
                $kodeSmf = $this->input->get('kodeSmf');
                $kodePegawai = $this->input->get('kodePegawai');
                $tglAwal = $this->input->get('tglAwal'); 
                $tglAkhir = $this->input->get('tglAkhir');
            
                $params = array(
                    'kodeSmf' => $kodeSmf,
                    'kodePegawai' => $kodePegawai,
                    'tglAwal' => $tglAwal,
                    'tglAkhir' => $tglAkhir,
                );
                // SELECT DATA
                $laporan = $this->laporan_masa_aktif_sip_model->getDataLaporan($params);

                if ($laporan->num_rows()) {
                
                        $data['dataHeader'] = $params;
                        $data['dataLaporan'] = $laporan->result();

                        $this->load->view('sdm/view_pdf_masa_aktif_sip', $data);
                } else {
                        echo 'Data Kosong';
                }
        }
        
        function getDokterBySmf() {
            $postData = $this->input->post();
            
            $data = $this->laporan_masa_aktif_sip_model->dbGetDokterBySmf($postData);
            
            echo json_encode($data);
        }

}

/*
 * End of file laporan_masa_aktif_sip.php
 * Location: /application/modules/sdm/controllers
 */