	
<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_produk_icd9cm extends MY_Controller {

    private $global_kode_mapping = array();

    public function __construct() {
        parent::__construct();
        $this->load->helper(array());
        $model = array('menu_model', 'master/map_produk_icd9cm_model');
        $this->load->model($model);
        $this->global_kode_mapping = array(
            'kode_user' => $this->session->userdata('userid'),
            'title_menu' => 'MAP PRODUK ICD9CM',
            'title_list' => 'LIST DATA MAP PRODUK ICD9CM',
        );
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data = array(
            'kode_mapping' => $this->global_kode_mapping
        );
        $this->render('view_map_produk_icd9cm', $data, $this->menu, FALSE);
    }

    public function load_data_master_produk() {
        $response = array(
            'valid' => false,
            'data_produk' => array(),
            'msg' => ''
        );
        if (!empty($_GET['kode_produk'])) {
            $response['valid'] = true;
            $param = array(
                'kode_produk' => $_GET['kode_produk']
            );
            $data_result = $this->map_produk_icd9cm_model->load_data_master_produk($param);
            if ($data_result) {
                foreach ($data_result->result() as $row) {
                    $response['data_produk'][] = array(
                        'id' => $row->KODE_PRODUK,
                        'text' => $row->KODE_PRODUK . ' - ' . $row->NAMA_PRODUK,
                        'nama_produk' => $row->NAMA_PRODUK
                    );
                }
            } else {
                $response['msg'] = 'Data tidak ditemukan';
            }
        } else {
            $response['msg'] = 'Data tidak valid';
        }
        echo json_encode($response);
    }

    public function load_data_master_icd9cm() {
        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );
        if (!empty($_GET['kode_icd9cm'])) {
            $response['valid'] = true;
            $param = array(
                'kode_icd9cm' => $_GET['kode_icd9cm']
            );
            $data_result = $this->map_produk_icd9cm_model->load_data_master_icd9cm($param);
            if ($data_result) {
                foreach ($data_result->result() as $row) {
                    $response['data'][] = array(
                        'id' => $row->KODE_ICD9CM,
                        'text' => $row->KODE_ICD9CM . ' - ' . $row->KET_MICD9CM,
                        'nama_produk' => $row->KET_MICD9CM
                    );
                }
            } else {
                $response['msg'] = 'Data tidak ditemukan';
            }
        } else {
            $response['msg'] = 'Data tidak valid';
        }
        echo json_encode($response);
    }

    public function load_cari_master_produk() {
        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );
        if (!empty($_POST['kode_produk'])) {
            $response['valid'] = true;
            $param = array(
                'kode_produk' => $_POST['kode_produk'],
                'kode_icd9cm' => !empty($_POST['kode_icd9cm']) ? ($_POST['kode_icd9cm']) : NULL
            );
            $data_result = $this->map_produk_icd9cm_model->load_data_master_produk($param);
            if ($data_result) {
                $response['data'] = $data_result->result_array();
                if (!empty($param['kode_icd9cm']) && !empty($param['kode_produk'])) {
                    $data_result_mapping = $this->map_produk_icd9cm_model->load_data_max_map_produk_icd9($param);
                    if ($data_result_mapping) {
                        foreach ($data_result_mapping->result() as $key => $value) {
                            $response['data'][$key]['KODE_TRANSAKSI'] = $value->KODE_TRANSAKSI;
                            $response['data'][$key]['TANGGAL_AWAL'] = $value->TANGGAL_AWAL;
                            $response['data'][$key]['TANGGAL_AKHIR'] = $value->TANGGAL_AKHIR;
                        }
                    }
                }
            } else {
                $response['msg'] = 'Data tidak ditemukan';
            }
        } else {
            $response['msg'] = 'Data tidak valid';
        }
        echo json_encode($response);
    }

    public function load_cari_master_icd9cm() {
        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );
        if (!empty($_POST['kode_icd9cm'])) {
            $response['valid'] = true;
            $param = array(
                'kode_icd9cm' => $_POST['kode_icd9cm'],
                'kode_produk' => !empty($_POST['kode_produk']) ? ($_POST['kode_produk']) : NULL
            );
            $data_result = $this->map_produk_icd9cm_model->load_data_master_icd9cm($param);
            if ($data_result) {
                $response['data'] = $data_result->result_array();
                if (!empty($param['kode_icd9cm']) && !empty($param['kode_produk'])) {
                    $data_result_mapping = $this->map_produk_icd9cm_model->load_data_max_map_produk_icd9($param);
                    if ($data_result_mapping) {
                        foreach ($data_result_mapping->result() as $key => $value) {
                            $response['data'][$key]['KODE_TRANSAKSI'] = $value->KODE_TRANSAKSI;
                            $response['data'][$key]['TANGGAL_AWAL'] = $value->TANGGAL_AWAL;
                            $response['data'][$key]['TANGGAL_AKHIR'] = $value->TANGGAL_AKHIR;
                        }
                    }
                }
            } else {
                $response['msg'] = 'Data tidak ditemukan';
            }
        } else {
            $response['msg'] = 'Data tidak valid';
        }
        echo json_encode($response);
    }

    public function save_map_produk_icd9cm() {
        $response = array(
            'valid' => false,
            'sukses' => false,
            'msg' => '',
            'report' => array()
        );
        if (!empty($_POST['data'])) {
            $response['valid'] = true;
            $param = array(
                'data' => $_POST['data'],
                'server_time' => $_POST['server_time']
            );
            $data_result = $this->map_produk_icd9cm_model->save_map_produk_icd9cm($param);
            if ($data_result) {
                $response['sukses'] = $data_result['sukses'];
                $response['msg'] = $data_result['msg'];
                $response['report'] = $data_result['report'];
            } else {
                $response['msg'] = 'Kesalahan belum teridentifikasi, silahkan refresh halaman';
            }
        } else {
            $response['msg'] = 'Data tidak valid';
        }
        echo json_encode($response);
    }

    public function load_data_map_produk_icd9() {
        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );
        if ((!empty($_POST['input_tanggal_awal']) && !empty($_POST['input_tanggal_akhir'])) ||
                !empty($_POST['input_kode_produk']) || !empty($_POST['input_kode_icd9cm'])) {
            $response['valid'] = true;
            $param = array(
                'tanggal_awal' => isset($_POST['input_tanggal_awal']) ? ($_POST['input_tanggal_awal']) : NULL,
                'tanggal_akhir' => isset($_POST['input_tanggal_akhir']) ? ($_POST['input_tanggal_akhir']) : NULL,
                'kode_produk' => $_POST['input_kode_produk'],
                'kode_icd9cm' => $_POST['input_kode_icd9cm'],
            );
            $data_result = $this->map_produk_icd9cm_model->load_data_map_produk_icd9($param);
            if ($data_result) {
                $response['data'] = $data_result->result_array();
            } else {
                $response['msg'] = 'Data tidak ditemukan';
            }
        } else {
            $response['msg'] = 'Data tidak valid';
        }
        echo json_encode($response);
    }

    public function next_date($param) {
        $explode_tanggal = explode("-", $param['next_tanggal_mulai']);
        return date("d-m-Y", mktime(0, 0, 0, $explode_tanggal[1], $explode_tanggal[0] + $param['jumlah_hari'], $explode_tanggal[2]));
    }

    public function check_validasi_tanggal_aktif() {
        $response = array(
            'valid' => false,
            'tanggal' => '',
            'msg' => ''
        );
        if (!empty($_POST['kode_produk'])) {
            $response['valid'] = true;
            $param = array(
                'kode_produk' => $_POST['kode_produk'],
                'max_tanggal_mulai' => $_POST['max_tanggal_mulai'],
                'next_tanggal_mulai' => $_POST['next_tanggal_mulai'],
                'jumlah_hari' => 1
            );
            $data_result = $this->map_produk_icd9cm_model->check_validasi_tanggal_aktif($param);
            if ($data_result) {
                $data = $data_result->row();
                if ($data->MAX_TANGGAL_AKHIR > $param['max_tanggal_mulai']) {
                    $response['tanggal'] = $data->NEXT_TANGGAL_AWAL;
                } else {
                    if (!empty($param['next_tanggal_mulai'])) {
                        $response['tanggal'] = $this->next_date($param);
                    }
                }
            } else {
                $response['msg'] = 'Data tidak ditemukan';
            }
        } else {
            $response['msg'] = 'Data tidak valid';
        }
        echo json_encode($response);
    }

}