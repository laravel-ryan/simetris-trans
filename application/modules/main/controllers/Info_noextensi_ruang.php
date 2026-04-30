<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Info_noextensi_ruang extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array(
            'menu_model',
            'main/info_noextensi_ruang_model'
        );
        $this->load->helper(array('pelayanan_irj_helper', 'all_registrasi_helper'));
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $this->render('view_info_noextensi_ruang', '', $this->menu, FALSE);
    }

    /**
     * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
     * @global view_info_noextensi_ruang
     * @internal load data notelp extensi ruangan hierarchical
     * @since 3/27/2014
     * @return type
     */
    public function loadNoExtensiRuangan() {
        $response = array(
            'valid' => false,
            'dataExtensi' => NULL
        );
        $cari = array(
            'namaSatuan' => !empty($_POST['namaSatuan']) ? ($_POST['namaSatuan']) : '',
            'kodeUnit' => !empty($_POST['kodeUnit']) ? ($_POST['kodeUnit']) : ''
        );
        $data = $this->info_noextensi_ruang_model->loadNoExtensiRuangan($cari);
        $dataExtensi = array();
        if ($data != FALSE) {
            $response['valid'] = true;
            foreach ($data->result() as $row) {
                $dataExtensi[] = array(
                    'kodeUnit' => !empty($row->MSU_KODE) ? ($row->MSU_KODE) : '',
                    'namaUnit' => !empty($row->MSU_NAMA) ? ($row->MSU_NAMA) : '',
                    'kodeJabSat' => !empty($row->MINOER_ID) ? ($row->MINOER_ID) : '',
                    'namaJabSat' => !empty($row->MINOER_NAMA_JABSAT) ? ($row->MINOER_NAMA_JABSAT) : '',
                    'noext' => !empty($row->MINOER_NOEXT) ? ($row->MINOER_NOEXT) : '-',
                    'notelp' => !empty($row->MINOER_NOTELP) ? ($row->MINOER_NOTELP) : '-',
                    'statusAktif' => !empty($row->STATUS_AKTIF) ? ($row->STATUS_AKTIF) : '',
                    'kodeStatusAktif' => !empty($row->MINOER_ISAKTIF) ? ($row->MINOER_ISAKTIF) : '0',
                    'kodeLevel' => !empty($row->KODE_LEVEL) ? ($row->KODE_LEVEL) : ''
                );
            }
            $response['dataExtensi'] = $dataExtensi;
        }
        echo json_encode($response);
    }

}
