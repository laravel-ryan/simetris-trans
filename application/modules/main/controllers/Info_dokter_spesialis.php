<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Info_dokter_spesialis extends MY_Controller {

    /**
     * fungsi construct
     */
    public function __construct() {
        parent::__construct();
        $this->load->helper(array('pelayanan_irj_helper', 'all_registrasi_helper'));
        $model = array(
            'menu_model',
            'main/info_dokter_spesialis_model'
        );
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $this->render('view_info_dokter_spesialis', '', $this->menu, FALSE);
    }

    public function loadInfoDokterSpesialis() {
        $cari = array(
            'kodeSmf' => !empty($_POST['infoSmf']) ? ($_POST['infoSmf']) : '',
            'namaDokter' => !empty($_POST['infoDokter']) ? ($_POST['infoDokter']) : ''
        );
        $data = $this->info_dokter_spesialis_model->loadInfoDokterSpesialis($cari);
        $infoSpesialis = array();
        if ($data != FALSE) {
            foreach ($data->result() as $row) {
                $infoSpesialis[] = array(
                    'kodeInfo' => !empty($row->TIDRSP_ID) ? ($row->TIDRSP_ID) : '',
                    'namaSmf' => !empty($row->MSMF_NAMA) ? ($row->MSMF_NAMA) : '',
                    'namaDokter' => !empty($row->TIDRSP_NAMA_DOKTER) ? ($row->TIDRSP_NAMA_DOKTER) : '',
                    'noTelp' => !empty($row->TIDRSP_NOTELP) ? ($row->TIDRSP_NOTELP) : '',
                    'nohp' => !empty($row->TIDRSP_NOHP) ? ($row->TIDRSP_NOHP) : '',
                    'alamat' => !empty($row->TIDRSP_ALAMAT) ? ($row->TIDRSP_ALAMAT) : '',
                    'tempatTugas' => !empty($row->TIDRSP_TEMPAT_TUGAS) ? ($row->TIDRSP_TEMPAT_TUGAS) : ''
                );
            }
        }
        echo json_encode($infoSpesialis);
    }

}