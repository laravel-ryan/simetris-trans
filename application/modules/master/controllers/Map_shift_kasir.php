<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_shift_kasir extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/map_shift_kasir_model');
        $this->load->helper('master_helper');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        $this->db->_protect_identifiers = false;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data = array();
        $this->render('master/view_map_shift_kasir', $data, $this->menu);
    }

    public function load_kasir() {
        $key = $this->input->post('key');
        $resData = $this->map_shift_kasir_model->get_kasir($key);
        $res = array();
        if (!empty($resData)) {
            foreach ($resData as $val) {
                $res[] = array(
                    'id_shift' => $val->TSK_ID,
                    'id_kasir' => $val->MK_ID,
                    'id_user' => $val->MU_USERID,
                    'nama_user' => $val->MU_USERNAME,
                    'nama_group' => $val->MG_NAMEGROUP,
                    'nama_lengkap' => trim($val->MU_NAMALENGKAP) .' - '. trim($val->MU_USERNAME),
                    'jns_kasir' => (trim($val->MK_JENIS) == '2') ? 'Kasir Bank' : 'Kasir RS',
                    'kode_shift' => $val->RSK_KODE,
                    'nama_shift' => $val->RSK_NAMA,
                    'tgl_awal' => $val->TSK_TGL_AWAL,
                    'tgl_akhir' => $val->TSK_TGL_AKHIR
                );
            }
        }
        echo json_encode($res);
    }

    public function simpan() {
        $inputs = $this->input->post();
        $res = $this->map_shift_kasir_model->simpan($inputs);
        $sukses = !empty($res['status']) ? 1 : 0;
        $this->log_activity('trans_shift_kasir', serialize($res), $this->session->userdata('username'), 'Mapping Shift Kasir', 'Transaksi', $_SERVER['REMOTE_ADDR'], $sukses);
        echo json_encode($res);
    }

}
