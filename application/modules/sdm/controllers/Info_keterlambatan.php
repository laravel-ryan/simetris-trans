<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class info_keterlambatan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $model = array('menu_model', 'sdm/info_keterlambatan_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $data[] = '';
        $this->render('sdm/view_info_keterlambatan', $data, $this->menu, FALSE);
    }

    function loadDaftarHadir() {
        $success = FALSE;
        $arrData = array();
        if (!empty($_POST['msuKode']) && !empty($_POST['tanggal'])) {
            $msuKode = $_POST['msuKode'];
            $tanggal = $_POST['tanggal'];

            // SELECT DATA
            $statistik = $this->info_keterlambatan_model->statistikDaftarTerlambat($msuKode, $tanggal);
            $data = $this->info_keterlambatan_model->getDaftarTerlambat($msuKode, $tanggal);
            $arrData = array();
            $countTerlambat = 0;
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $terlambat = $row->TERLAMBAT;

                    $arrData[] = array(
                        'nip' => $row->MPG_NIP,
                        'nama' => $row->MPG_NAMA,
                        'jamKerjaMulai' => $row->SHIFT_MULAI,
                        'jamKerjaSelesai' => NULL,
                        'jamHadirDatang' => $row->WAKTU_DATANG,
                        'jamHadirPulang' => NULL,
                        'datangTerlambat' => $row->TERLAMBAT_CHAR,
                        'keterangan' => $row->KETERANGAN,
                    );
                    if (!empty($terlambat) && $terlambat > 0) {
                        $countTerlambat++;
                    }
                }
            }

            $totalPegawai = 0;
            $jumlahBelumAbsen = 0;
            $jumlahSudahAbsen = 0;
            $jumlahIjinCuti = 0;
            $jumlahLibur = 0;
            
            if ($statistik->num_rows() > 0) {
                $arrStatistik = $statistik->result_array();
                $totalPegawai = $arrStatistik[0]['TOTAL_PEGAWAI'];
                $jumlahBelumAbsen = $arrStatistik[0]['JUMLAH_BELUM_ABSEN'];
                $jumlahSudahAbsen = $arrStatistik[0]['JUMLAH_ABSEN'];
                $jumlahIjinCuti = $arrStatistik[0]['JUMLAH_IJIN'];
                $jumlahLibur = $arrStatistik[0]['JUMLAH_LIBUR'];
            }

            if (!empty($arrData)) {
                $success = TRUE;
            }
        }
        $retval = array(
            'success' => $success,
            'dataDaftarHadir' => $arrData,
            'totalPegawai' => $totalPegawai,
            'jumlahBelumAbsen' => $jumlahBelumAbsen,
            'jumlahSudahAbsen' => $jumlahSudahAbsen,
            'jumlahIjinCuti' => $jumlahIjinCuti,
            'jumlahLibur' => $jumlahLibur,
            'jumlahTerlambat' => $countTerlambat,
        );
        echo json_encode($retval);
    }

    function arrDaftarTerlambat($objData) {
        $arrData = array();

        if ($objData->num_rows() > 0) {
            $countTerlambat = 0;
            foreach ($objData->result() as $row) {
                $terlambat = $row->TERLAMBAT;

                $arrData[] = array(
                    'nip' => $row->MPG_NIP,
                    'nama' => $row->MPG_NAMA,
                    'jamKerjaMulai' => $row->SHIFT_MULAI,
                    'jamKerjaSelesai' => NULL,
                    'jamHadirDatang' => $row->WAKTU_DATANG,
                    'jamHadirPulang' => NULL,
                    'datangTerlambat' => $terlambat,
                    'keterangan' => $row->KETERANGAN,
                );
                if ($terlambat > 0) {
                    $countTerlambat++;
                }
            }
        }

        return $arrData;
    }

}

/*
 * End of file info_keterlambatan.php
 * Location: /application/modules/sdm/controllers
 */