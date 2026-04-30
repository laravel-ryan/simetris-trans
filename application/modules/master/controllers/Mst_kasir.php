<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Mst_kasir extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_kasir_model');
        $this->load->helper('master_helper');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        $this->db->_protect_identifiers = false;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data = array();
        $this->render('master/view_mst_kasir', $data, $this->menu);
    }

    public function load_user() {
        $key = $this->input->post('key');
        if (trim($key) == '') {
            echo json_encode(0);die;
        }
        $resData = $this->mst_kasir_model->get_user($key);
        $res = array();
        if (!empty($resData)) {
            foreach ($resData as $val) {
                $res[] = array(
                    'id_kasir' => $val->MK_ID,
                    'id_user' => $val->MU_USERID,
                    'nama_user' => trim($val->MU_USERNAME),
                    'nama_lengkap' => trim($val->MU_NAMALENGKAP) .' - '. trim($val->MU_USERNAME),
                    'nama_spv' => !empty($val->NAMALENGKAP_SPV) ? trim($val->NAMALENGKAP_SPV) .' - '. trim($val->USERNAME_SPV) : '...',
                    'nama_group' => trim($val->MG_NAMEGROUP)
                );
            }
        }
        echo json_encode($res);
    }

    public function load_kasir() {
        $userId = $this->input->post('id_user');
        $resData = $this->mst_kasir_model->get_kasir($userId);
        $res = array();
        if (!empty($resData)) {
            foreach ($resData as $val) {
                $res[] = array(
                    'id_kasir' => $val->MK_ID,
                    'id_user' => $val->MK_USERID,
                    'nama_user' => trim($val->MU_USERNAME),
                    'nama_kasir' => trim($val->MU_NAMALENGKAP) .' - '. trim($val->MU_USERNAME),
                    'id_jns_kasir' => trim($val->MK_JENIS),
                    'jns_kasir' => (trim($val->MK_JENIS) == '2') ? 'Kasir Bank' : 'Kasir RS',
                    'id_spv' => !empty($val->MK_SUPERVISOR_ID) ? $val->MK_SUPERVISOR_ID : '',
                    'nama_spv' => !empty($val->NAMALENGKAP_SPV) ? trim($val->NAMALENGKAP_SPV) .' - '. trim($val->USERNAME_SPV) : '...',
                    'is_aktif' => $val->MK_ISAKTIF == '1' ? true : false,
                    'diubah' => false
                );
            }
        }
        echo json_encode($res);
    }

    public function load_combo() {
        $res = array();
        $res['listKasirObj'] = getAllKasir('return', 'assoc');
        $res['listKasir'] = getAllKasir('return');
        
        echo json_encode($res);
    }

    public function simpan() {
        $inputs = $this->input->post();
        $res = $this->mst_kasir_model->simpan($inputs);
        $sukses = !empty($res['status']) ? 1 : 0;
        $this->log_activity('mst_kasir', serialize($res), $this->session->userdata('username'), 'Master Kasir', 'Master', $_SERVER['REMOTE_ADDR'], $sukses);
        echo json_encode($res);
    }

}
