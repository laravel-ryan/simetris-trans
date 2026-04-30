<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_epidemiologi_imltd extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $models = array(
            'uptd/laporan_hasil_uji_saring_imltd_model',
            'uptd/laporan_epidemiologi_imltd_model'
        );
        $this->load->model($models);
        $this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'Laporan Epidemiologi IMLTD';
    }

    public function index() {
        $data['menu'] = $this->menu;
        $data['goldar'] = $this->load_goldar();
        $this->render('uptd/view_laporan_epidemiologi_imltd', $data, $this->menu, FALSE);
    }

    public function load_laporan() {
        $response = array(
            'status' => FALSE,
            'data_sukarela' => array(),
            'data_pengganti' => array(),
            'msg' => 'Parameter yang dikirim tidak valid'
        );
        $post = $this->input->post();
        $cek = $this->cekParam($post);
        if ($cek['isValid']) {
            $data = $this->laporan_epidemiologi_imltd_model->db_get_laporan($cek['newParam']);
            if ($data) {
                $temp_kelompok_usia_nama = array(
                    'USIA_18' => '< 18 tahun',
                    'USIA_18_24' => '18 - 24 tahun',
                    'USIA_25_44' => '25 - 44 tahun',
                    'USIA_45_59' => '45 - 59 tahun',
                    'USIA_60' => '> 60 tahun'
                );
                $temp_kolom = $data[0];
                foreach ($temp_kolom as $key => $value) {
                    $temp_kolom[$key] = NULL;
                }
                $temp_sukarela = array('USIA_18' => $temp_kolom, 'USIA_18_24' => $temp_kolom, 'USIA_25_44' => $temp_kolom, 'USIA_45_59' => $temp_kolom, 'USIA_60' => $temp_kolom);
                $temp_pengganti = array('USIA_18' => $temp_kolom, 'USIA_18_24' => $temp_kolom, 'USIA_25_44' => $temp_kolom, 'USIA_45_59' => $temp_kolom, 'USIA_60' => $temp_kolom);
                foreach ($data as $value) {
                    if ($value['JENIS_DONOR1'] == 'SUKARELA') {
                        $temp_sukarela[$value['KELOMPOK_USIA']] = $value;
                    } else if ($value['JENIS_DONOR1'] == 'PENGGANTI') {
                        $temp_pengganti[$value['KELOMPOK_USIA']] = $value;
                    }
                }

                $temp_jumlah_sukarela = $temp_kolom;
                $temp_jumlah_sukarela['KELOMPOK_USIA'] = 'JUMLAH';
                $temp_jumlah_sukarela['KELOMPOK_USIA_NAMA'] = 'JUMLAH';
                foreach ($temp_sukarela as $key => $value) {
                    $value['JUMLAH'] = (int)$value['BARU_JUMLAH'] + (int)$value['ULANG_JUMLAH'];
                    $value['KELOMPOK_USIA'] = $key;
                    $value['KELOMPOK_USIA_NAMA'] = $temp_kelompok_usia_nama[$key];
                    foreach ($value as $key2 => $value2) {
                        if ($key2 != 'KELOMPOK_USIA' AND $key2 != 'KELOMPOK_USIA_NAMA') {
                            $temp_jumlah_sukarela[$key2] = (int)$temp_jumlah_sukarela[$key2] + (int)$value2;
                            if ((int)$value2 == 0) {
                                $value[$key2] = NULL;
                            }
                        }
                    }
                    $response['data_sukarela'][] = $value;
                }
                $response['data_sukarela'][] = $temp_jumlah_sukarela;

                $temp_jumlah_pengganti = $temp_kolom;
                $temp_jumlah_pengganti['KELOMPOK_USIA'] = 'JUMLAH';
                $temp_jumlah_pengganti['KELOMPOK_USIA_NAMA'] = 'JUMLAH';
                foreach ($temp_pengganti as $key => $value) {
                    $value['JUMLAH'] = (int)$value['BARU_JUMLAH'] + (int)$value['ULANG_JUMLAH'];
                    $value['KELOMPOK_USIA'] = $key;
                    $value['KELOMPOK_USIA_NAMA'] = $temp_kelompok_usia_nama[$key];
                    foreach ($value as $key2 => $value2) {
                        if ($key2 != 'KELOMPOK_USIA' AND $key2 != 'KELOMPOK_USIA_NAMA') {
                            $temp_jumlah_pengganti[$key2] = (int)$temp_jumlah_pengganti[$key2] + (int)$value2;
                            if ((int)$value2 == 0) {
                                $value[$key2] = NULL;
                            }
                        }
                    }
                    $response['data_pengganti'][] = $value;
                }
                $response['data_pengganti'][] = $temp_jumlah_pengganti;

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

    function cekParam($param) {
        $isValid = TRUE;
        $msgValid = '';
        if ((empty($param['tanggal_aftap_awal']) OR empty($param['tanggal_aftap_akhir'])) AND (empty($param['tanggal_skrining_awal']) OR empty($param['tanggal_skrining_akhir']))) {
            $isValid = FALSE;
            $msgValid = 'Masukkan Tgl. Aftap / Tgl. Skrining.';
        }
        $cek = array(
            'isValid' => $isValid,
            'msgValid' => $msgValid,
            'newParam' => $param
        );
        return $cek;
    }

    function load_goldar() {
        $optionGoldar = '<option value="">- SEMUA -</option>';
        $data = $this->laporan_hasil_uji_saring_imltd_model->db_get_ref_goldar();
        foreach ($data as $value) {
            $optionGoldar .= '<option value="' . $value['kode'] . '">' . $value['text'] . '</option>';
        }
        return $optionGoldar;
    }
}