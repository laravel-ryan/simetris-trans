<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class laporan_pengurang_presensi extends MY_Controller {
            private $previlage = ""; 

        public function __construct() {
            parent::__construct();
            $this->load->helper(array('sdm_helper'));
            $model = array('menu_model', 'sdm/laporan_pengurang_presensi_model');
            $this->load->model($model);
            $this->menu['top_menu'] = TRUE;
            $this->previlage=privilages(array('modul_id' => '959'));
        }

        public function index() {

                $currentYear = date("Y");
                $optionTahun = '';
                for ($i = $currentYear; $i >= 2014; $i--) {
                        $optionTahun .= '<option value="' . $i . '">' . $i . '</option>';
                }
                $data['optionTahun'] = $optionTahun;
                $data['previlage'] = $this->previlage;
                $data['setDefaultSatkerOpt'] = $this->session->userdata('isadmin') ? FALSE : TRUE;

                $this->render('sdm/view_laporan_pengurang_presensi', $data, $this->menu, FALSE);
        }

        function previewLaporan() {
                $retval = array(
                        'dataResume' => array(),
                        'dataDetail' => array()
                );

                if (!empty($_POST['bulan']) && !empty($_POST['tahun'])) {

                        // SELECT DATA
                        $arrDataResume = array();
                        $getDataResume = $this->laporan_pengurang_presensi_model->getDataLaporan('resume', $_POST);

                        if ($getDataResume->num_rows() > 0) {
                                $arrDataResume = $getDataResume->result_array();
                        }

                        $arrDataDetail = array();
                        $getDataDetail = $this->laporan_pengurang_presensi_model->getDataLaporan('detail', $_POST);

                        if ($getDataDetail->num_rows() > 0) {
                                $arrDataDetail = $getDataDetail->result_array();
                        }

                        $retval = array(
                                'dataResume' => $arrDataResume,
                                'dataDetail' => $arrDataDetail
                        );
                }
                echo json_encode($retval);
        }

        public function exportToExcel() {
                $response = array(
                        'valid' => false,
                        'header' => array(),
                        'data' => array(),
                        'msg' => ''
                );
                $this->load->library('xlsx');
                if (!empty($_GET['type']) && !empty($_GET['bulan']) && !empty($_GET['tahun'])) {

                        $type = $_GET['type'];
                        $bulan = $_GET['bulan'];
                        $tahun = $_GET['tahun'];

                        $response['valid'] = true;


                        $response['header'] = array();
                        $response['data'] = array();
                        switch ($type) {
                                case 'resume':

                                        $response['header'] = array(
                                                'NIP/NIK',
                                                'NAMA PEGAWAI',
                                                'UNIT KERJA',
                                                'TOTAL PENGURANG (%)'
                                        );
                                        $dataResume = $this->laporan_pengurang_presensi_model->getDataLaporan('resume', $_GET);

                                        if ($dataResume) {
                                                foreach ($dataResume->result() as $row) {
                                                        $response['data'][] = array(
                                                                $row->NIP . ' ',
                                                                $row->NAMA,
                                                                $row->SUBBAGIAN,
                                                                $row->TOTAL_PENGURANG
                                                        );
                                                }
                                        } else {
                                                $response['msg'] = 'Data tidak ditemukan';
                                        }
                                        break;
                                case 'detail':

                                        $response['header'] = array(
                                                'BAGIAN',
                                                'SUBBAGIAN',
                                                'KODE PEGAWAI',
                                                'NIP/NIK',
                                                'NAMA',
                                                'NAMA TITLE',
                                                'NO. HANDKEY',
                                                'TANGGAL',
                                                'JAM DATANG',
                                                'JAM PULANG',
                                                'PENGURANG TERLAMBAT (%)',
                                                'PENGURANG PULANG CEPAT (%)',
                                                'TOTAL PENGURANG (%)',
                                                'STATUS PRESENSI',
                                                'SMF',
                                                'STATUS VERIFIKASI'
                                        );
                                        $dataDetail = $this->laporan_pengurang_presensi_model->getDataLaporan('detail', $_GET);

                                        if ($dataDetail) {
                                                foreach ($dataDetail->result() as $row) {
                                                        $response['data'][] = array(
                                                                $row->BAGIAN,
                                                                $row->SUBBAGIAN,
                                                                $row->KODE_PEGAWAI,
                                                                $row->NIP . ' ',
                                                                $row->NAMA_NO_TITLE,
                                                                $row->NAMA,
                                                                $row->HANDKEY,
                                                                $row->TANGGAL,
                                                                !empty($row->JAM_MASUK) ? $row->JAM_MASUK : '',
                                                                !empty($row->JAM_KELUAR) ? $row->JAM_KELUAR : '',
                                                                !empty($row->PENGURANG_TERLAMBAT) ? $row->PENGURANG_TERLAMBAT : '0',
                                                                !empty($row->PENGURANG_PULANG_CEPAT) ? $row->PENGURANG_PULANG_CEPAT : '0',
                                                                !empty($row->TOTAL_PENGURANG) ? $row->TOTAL_PENGURANG : '0',
                                                                $row->STATUS_PRESENSI,
                                                                $row->SMF,
                                                                $row->STATUS_VERIF_W,
                                                        );
                                                }
                                        } else {
                                                $response['msg'] = 'Data tidak ditemukan.';
                                        }
                                default:
                                        break;
                        }
                } else {
                        $response['msg'] = 'Parameter tidak valid!';
                }
                array_unshift($response['data'], $response['header']);
                $objWriter = new XLSXWriter();
                $objWriter->writeSheet($response['data'], $type . '_pengurang_' . $tahun . '_' . $bulan, array());
                header('Set-Cookie: fileDownload = true; path = /');
                header('Content-Type: application / vnd . openxmlformats - officedocument . spreadsheetml . sheet; charset = utf-8'); //mime type
                header('Content-Disposition: attachment; filename = "' . $type . '_pengurang_' . $tahun . '_' . $bulan . '.xlsx"'); //tell browser what's the file name
                header('Cache-Control: max-age=0'); //no cache
                echo $objWriter->writeToString();
        }

        function printLaporanPdf() {
                if (!empty($_GET['type']) && !empty($_GET['bulan']) && !empty($_GET['tahun'])) {

                        $type = $_GET['type'];
                        $bulan = $_GET['bulan'];
                        $tahun = $_GET['tahun'];

                        // SELECT DATA
                        $dataLaporan = $this->laporan_pengurang_presensi_model->getDataLaporan($type, $_GET);

                        if ($dataLaporan->num_rows() > 0) {
                                $arrBulan = array(
                                        '01' => 'Januari',
                                        '02' => 'Februari',
                                        '03' => 'Maret',
                                        '04' => 'April',
                                        '05' => 'Mei',
                                        '06' => 'Juni',
                                        '07' => 'Juli',
                                        '08' => 'Agustus',
                                        '09' => 'September',
                                        '10' => 'Oktober',
                                        '11' => 'November',
                                        '12' => 'Desember'
                                );
                                $bulanText = '-';
                                if (array_key_exists($bulan, $arrBulan)) {
                                        $bulanText = $arrBulan[$bulan];
                                }


                                $data['bulan'] = $bulanText;
                                $data['tahun'] = $tahun;
                                $data['dataLaporan'] = $dataLaporan->result();
                                $this->load->view('sdm/view_pdf_pengurang_presensi_resume', $data);
                        } else {
                                echo 'Data Kosong';
                        }
                }
        }

}

/*
 * End of file laporan_pengurang_presensi.php
 * Location: /application/modules/sdm/controllers
 */ 