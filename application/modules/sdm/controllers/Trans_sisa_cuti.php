<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Trans_sisa_cuti extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $this->load->library('form_validation');

        $model = array('menu_model', 'sdm/trans_sisa_cuti_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {

        $currentYear = date("Y", strtotime('+1 years'));
        $optionTahun = '';
        for ($i = $currentYear; $i >= 2014; $i--) {
            $optionTahun .= '<option value="' . $i . '">' . $i . '</option>';
        }
        $data['optionTahun'] = $optionTahun;

        $isAdmin = $this->session->userdata('isadmin');

        $setDefaultSatker = array();
        if (!$isAdmin) {
            $satkerUser = $this->session->userdata('unit_satker_user');
            $setDefaultSatker = explode("#", $satkerUser);
        }
        $data['setDefaultSatkerOpt'] = $setDefaultSatker;

        $this->render('sdm/view_trans_sisa_cuti', $data, $this->menu, FALSE);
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

    function loadData() {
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
            $data = $this->trans_sisa_cuti_model->dbGetDataSisaCuti($inputs);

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

    function simpan() {
        $post = $this->input->post();

        $response = array(
            'status' => TRUE,
            'msg' => 'Tidak ada data untuk disimpan.',
            'data' => array(),
        );

        if (!empty($post['data'])) {

            // user tyassdm
            $userId = $this->session->userdata('userid');
            if(!in_array($userId, explode("|", USER_SUPERVISOR_CUTI))) {
                $response['msg'] = "User tidak memiliki hak untuk melakukan operasi simpan transaksi sisa cuti. Silakan hubungi bagian SDM. " . $this->session->userdata('userid');

                echo json_encode($response);
                return FALSE;
            }

            $response = $this->trans_sisa_cuti_model->dbSimpan($post);

            $data = $this->trans_sisa_cuti_model->dbGetDataSisaCuti($post['filter']);
            $response['data'] = $data->result_array();
        }

        echo json_encode($response);
    }

}

/*
 * End of file trans_sisa_cuti.php
 * Location: /application/modules/sdm/controllers
 */