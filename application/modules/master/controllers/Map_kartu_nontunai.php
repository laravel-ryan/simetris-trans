<?php

/**
 * Controller for Mapping Kartu Non Tunai
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 04-04-2016   Tri Adi         Initial
 */

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Map_kartu_nontunai extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/map_kartu_nontunai_model');
        $this->load->helper('master_helper');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        $this->db->_protect_identifiers = false;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data = array();
        $this->render('master/view_map_kartu_nontunai', $data, $this->menu);
    }

    public function loadData() {
        $key = $_POST['key'];
        $resData = $this->map_kartu_nontunai_model->getData($key);
        $res = array();
        if (!empty($resData)) {
            foreach ($resData as $val) {
                $val->NOM_BANK_BEDA = $val->NOM_BANK_BEDA + 0;
                $val->NOM_BANK_SAMA = $val->NOM_BANK_SAMA + 0;
                $val->PERSEN_BANK_BEDA = $val->PERSEN_BANK_BEDA + 0;
                $val->PERSEN_BANK_SAMA = $val->PERSEN_BANK_SAMA + 0;
                $val->IS_PERSEN = ($val->IS_PERSEN == '1') ? true : false;
                $val->IS_AKTIF = ($val->IS_AKTIF == '1') ? true : false;
                $val->NO_KARTU_MAND = ($val->NO_KARTU_MAND == '1') ? true : false;
                $val->NO_REF_MAND = ($val->NO_REF_MAND == '1') ? true : false;
                $res[] = $val;
            }
        }
        echo json_encode($res);
    }

    public function simpanData() {
        $res = $this->map_kartu_nontunai_model->simpanDataTrans($_POST);
        $sukses = !empty($res['status']) ? 1 : 0;
        $this->log_activity('REF_JNS_KARTU_NONTUNAI_BANK', serialize($res), $this->session->userdata('username'), 'Mapping Kartu Non Tunai per Bank', 'Transaksi', $_SERVER['REMOTE_ADDR'], $sukses);
        echo json_encode($res);
    }

}
