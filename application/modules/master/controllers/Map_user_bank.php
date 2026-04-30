<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_user_bank extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/map_user_bank_model');
        $this->load->helper('master_helper');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        $this->db->_protect_identifiers = false;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data = array();
        $this->render('master/view_map_user_bank', $data, $this->menu);
    }

    public function load_kasir() {
        $key = $this->input->post('key');
        $resData = $this->map_user_bank_model->get_kasir($key);
        $res = array();
        if (!empty($resData)) {
            foreach ($resData as $val) {
                $val->NAMA_LENGKAP = $val->MU_NAMALENGKAP . ' - ' . $val->MU_USERNAME;
                $res[] = $val;
            }
        }
        echo json_encode($res);
    }

    public function simpan() {
        $inputs = $this->input->post();
        $res = $this->map_user_bank_model->simpan($inputs);
        $sukses = !empty($res['status']) ? 1 : 0;
        $this->log_activity('map_user_bank', serialize($res), $this->session->userdata('username'), 'Mapping User Bank', 'Transaksi', $_SERVER['REMOTE_ADDR'], $sukses);
        echo json_encode($res);
    }

}
