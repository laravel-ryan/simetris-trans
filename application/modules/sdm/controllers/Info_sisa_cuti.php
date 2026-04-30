<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Info_sisa_cuti extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $this->load->library('form_validation');

        $model = array('menu_model', 'sdm/info_sisa_cuti_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {

        $currentYear = date("Y");
        $optionTahun = '';
        for ($i = $currentYear; $i >= 2019; $i--) {
            $optionTahun .= '<option value="' . $i . '">' . $i . '</option>';
        }
        $data['optionTahun'] = $optionTahun;
        $data['setDefaultSatkerOpt'] = $this->session->userdata('isadmin') ? FALSE : TRUE;

        $this->render('sdm/view_info_sisa_cuti', $data, $this->menu, FALSE);
    }

    public function setValidationRules() {

        $inputRules = array(
            array(
                'field' => 'satker[]',
                'label' => 'Satuan Kerja',
                'rules' => 'callback_selectRequired'
            ),
        );

        $this->form_validation->set_rules($inputRules);
        $this->form_validation->set_message('required', '%s harus diisi.');
    }

    public function selectRequired($selectedVal) {
        if (empty($selectedVal) OR $selectedVal == '00') {
            $this->form_validation->set_message('selectRequired', 'belum ada %s yang dipilih.');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    function previewLaporan() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid',
            'data' => array()
        );

        $inputs = $this->input->post();

        // set the validation
        $this->setValidationRules();
        if ($this->form_validation->run()) {

            // SELECT DATA
            $data = $this->info_sisa_cuti_model->dbGetDataLaporan($inputs);

            if ($data->num_rows() > 0) {
                $response['status'] = TRUE;
                $response['data'] = $data->result_array();
                $response['msg'] = 'OK';
            } else {
                $response['msg'] = 'Tidak ada data untuk ditampilkan';
            }
        } else {
            $response['msg'] = validation_errors();
        }
        echo json_encode($response);
    }

    function printLaporanPdf() {
        if (!empty($_GET['msuKode']) && !empty($_GET['tahun'])) {
            $msuKode = $_GET['msuKode'];
            $bulan = $_GET['bulan'];
            $tahun = $_GET['tahun'];

            $arrParams = array(
                'satker' => $msuKode,
                'bulan' => $bulan,
                'tahun' => $tahun,
            );
            // SELECT DATA
            $laporan = $this->info_sisa_cuti_model->dbGetDataLaporan($arrParams);

            if ($laporan->num_rows()) {

                $this->load->model('sdm/laporan_ringkas_kehadiran_model');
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

                $namaUnit = $this->laporan_ringkas_kehadiran_model->getUnitText($msuKode);                
                $labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $msuKode));
                $namaUnitParent = $labelTtd['NAMA_SATKER'];
                $jabatanUnitParent = $labelTtd['JABATAN_SATKER'];

                $data['namaUnit'] = $namaUnit;
                $data['namaUnitParent'] = $namaUnitParent;
                $data['jabatanUnitParent'] = $jabatanUnitParent;
                $data['bulan'] = $bulanText;
                $data['ukuranKertas'] = 'A4';
                $data['tahun'] = $tahun;
                $data['dataLaporan'] = $laporan->result();

                $this->load->view('sdm/view_pdf_info_sisa_cuti', $data);
            } else {
                echo 'Data Kosong';
            }
        }
    }

    function loadDetailCuti() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid!',
            'data' => array()
        );

        $inputRules = array(
            array(
                'field' => 'kodePegawai',
                'label' => 'Pegawai',
                'rules' => 'callback_pegawaiRequired'
            ),
            array(
                'field' => 'bulan',
                'label' => 'Bulan',
                'rules' => 'callback_validMonth'
            ),
        );

        $this->form_validation->set_rules($inputRules);
        $this->form_validation->set_message('required', '%s harus diisi.');

        if ($this->form_validation->run()) {

            $posts = $this->input->post();

            $detailCuti = $this->info_sisa_cuti_model->dbGetDetailCuti($posts);
            $response['data'] = $detailCuti;
            $response['status'] = TRUE;
            $response['msg'] = '';
        } else {
            $response['msg'] = validation_errors();
        }

        echo json_encode($response);
    }

    public function pegawaiRequired($kodePegawai) {
        if (empty($kodePegawai)) {
            $this->form_validation->set_message('pegawaiRequired', 'Tidak ada %s yang dipilih.');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    public function validMonth($bulan) {
        $arrBulan = array(
            '', /* all (range 1 tahun) */
            '01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'
        );
        if (!in_array($bulan, $arrBulan)) {
            $this->form_validation->set_message('validMonth', '%s tidak valid.');
            return FALSE;
        } else {
            return TRUE;
        }
    }

	function exportExcel() {
		$post = $this->input->post();
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid',
            'data' => array()
        );

        $inputs = $this->input->post();

        // set the validation
        $this->setValidationRules();
        if ($this->form_validation->run()) {

            // SELECT DATA
            $data = $this->info_sisa_cuti_model->dbGetDataLaporan($inputs);

            if ($data->num_rows() > 0) {

                $response['header'] = array();
                $response['data'] = array();

                foreach ($data->result() as $key => $row) {
                    $response['data'][] = array(
                        ($key+1),
                        $row->namaPegawai,
                        "'".$row->nip,
                        $row->totalCutiDiambil,
                        $row->sisaHakCuti
                    );
                }

                $response['header'] = array(
                    'No.',
                    'NIP',
                    'Nama',
                    'Total Cuti Diambil',
                    'Sisa Hak Cuti Tahunan',
                );

                array_unshift($response['data'], $response['header']);

                $bulan = $post['bulan'];
                $tahun = $post['tahun'];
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
                $bulanText = '';
                if (array_key_exists($bulan, $arrBulan)) {
                    $bulanText = '_' . $arrBulan[$bulan];
                }

                $fileName = "info_sisa_cuti_tahunan_{$tahun}{$bulanText}_" . rand();

                $this->load->library('xlsx');

                $objWriter = new XLSXWriter();
                $objWriter->writeSheet($response['data'], "Sheet1", array());
                header('Set-Cookie: fileDownload=true; path=/');
                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
                header('Content-Disposition: attachment;filename="' . $fileName . '.xlsx"');
                header('Cache-Control: max-age=0'); //no cache
                echo $objWriter->writeToString();
                return FALSE;


            } else {
                $response['msg'] = 'Tidak ada data untuk ditampilkan';
            }
        } else {
            $response['msg'] = validation_errors();
        }
        echo json_encode($response);
	}

}

/*
 * End of file info_sisa_cuti.php
 * Location: /application/modules/sdm/controllers
 */ 