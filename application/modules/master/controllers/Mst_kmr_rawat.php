<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_kmr_rawat extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('mst_kamar_rawat_helper');
        $model = array('menu_model', 'master/mst_kmr_rawat_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data['kamarrawat'] = $this->mst_kmr_rawat_model->get_kamarrawat();
        $data['list_refkelas'] = $this->mst_kmr_rawat_model->getAllRefKelas();
        $data['list_refruang'] = $this->mst_kmr_rawat_model->getAllRefRuang();
        $data['list_refstatusinaktif'] = $this->mst_kmr_rawat_model->getAllRefStatusInAktif();
        $this->render('master/mst_kmr_rawat', $data, $this->menu);
    }

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $kamarrawat = $this->mst_kmr_rawat_model->get_kamarrawat_by_id($id);
            foreach ($kamarrawat->result() as $row) {
                $kode_cara_bayar = '';
                $kode_jenis_bayar = '';
                $kode_paket_jaminan = '';
                if (!empty($row->REF_CR_BYR_RCB_KODE_KLS_LAIN)) {
                    $explode_cara_bayar = explode('.', $row->REF_CR_BYR_RCB_KODE_KLS_LAIN);
                    $kode_cara_bayar = $explode_cara_bayar[0];
                    if (!empty($explode_cara_bayar[1])) {
                        $kode_jenis_bayar = $explode_cara_bayar[0] . '.' . $explode_cara_bayar[1];
                        if (!empty($explode_cara_bayar[2])) {
                            $kode_paket_jaminan = $explode_cara_bayar[0] . '.' . $explode_cara_bayar[1] . '.' . $explode_cara_bayar[2];
                        }
                    }
                }
                $re_data = array(
                    'kode' => $row->MKRWT_KODE,
                    'nama' => $row->MKRWT_NAMA,
                    'isaktif' => $row->MKRWT_ISAKTIF,
                    'refkelas' => $row->REF_KELAS_RLKS_KODE,
                    'refruang' => $row->MST_RUANG_MSR_KODE,
                    'refstatusinaktif' => $row->REF_STATUS_INAKTIF_RSIN_KODE,
                    'gender' => $row->MKRWT_GENDER,
                    'kode_cara_bayar' => $kode_cara_bayar,
                    'kode_jenis_bayar' => $kode_jenis_bayar,
                    'kode_paket_jaminan' => $kode_paket_jaminan
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_kamar_rawat');
        }
    }

    function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $kamarrawat = $this->mst_kmr_rawat_model->get_kamarrawat_by_name($key);
            foreach ($kamarrawat->result() as $row) {
                if ($row->MKRWT_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                if ($row->MKRWT_GENDER == 'A') {
                    $gender = 'All';
                } else if ($row->MKRWT_GENDER == 'L') {
                    $gender = 'Laki-laki';
                } else {
                    $gender = 'Perempuan';
                }
                echo '<tr id="' . $row->MKRWT_KODE . '" class="value">';
                echo '<td>' . $row->MKRWT_KODE . '</td>';
                echo '<td>' . $row->MKRWT_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '<td>' . $row->RKLS_NAMA . '</td>';
                echo '<td>' . $row->MSR_NAMA . '</td>';
                echo '<td>' . $row->RCB_NAMA . '</td>';
                echo '<td>' . $row->RSIN_NAMA . '</td>';
                echo '<td>' . $gender . '</td>';
                echo '</tr>';
            }
        } else {
            redirect('master/mst_kmr_rawat');
        }
    }

    public function loadDataRefCaraBayar() {
        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );
        if (!empty($_POST['kode_parent'])) {
            $response['valid'] = true;
            $param = array(
                'kode_parent' => !empty($_POST['kode_parent']) ? ($_POST['kode_parent']) : NULL
            );
            $data_result = $this->mst_kmr_rawat_model->loadDataRefCaraBayar($param);
            if ($data_result) {
                $response['data'] = $data_result->result_array();
            } else {
                $response['msg'] = 'Data tidak ditemukan';
            }
        } else {
            $response['msg'] = 'Data tida valid, silahkan ulangi pencarian';
        }
        echo json_encode($response);
    }

    public function save() {
        $response = array(
            'valid' => false,
            'sukses' => false,
            'msg' => ''
        );
        if (!empty($_POST['kode'])) {
            if (!empty($_POST['nama'])) {
                $response['valid'] = true;
                $kode_cara_bayar = NULL;
                $kode_status_aktif = '0';
                if (!empty($_POST['aktif'])) {
                    $kode_status_aktif = '1';
                }
                if (!empty($_POST['slctPaketJaminan'])) {
                    $kode_cara_bayar = $_POST['slctPaketJaminan'];
                } else if (!empty($_POST['slctJenisBayar'])) {
                    $kode_cara_bayar = $_POST['slctJenisBayar'];
                } else if (!empty($_POST['slctCaraBayar'])) {
                    $kode_cara_bayar = $_POST['slctCaraBayar'];
                }
                $data = array(
                    'MKRWT_KODE' => $_POST['kode'],
                    'MKRWT_NAMA' => $_POST['nama'],
                    'MKRWT_ISAKTIF' => $kode_status_aktif,
                    'REF_KELAS_RLKS_KODE' => $_POST['refkelas'],
                    'MST_RUANG_MSR_KODE' => $_POST['refruang'],
                    'REF_STATUS_INAKTIF_RSIN_KODE' => $_POST['refstatusinaktif'],
                    'MKRWT_GENDER' => $_POST['gender'],
                    'MKRWT_USERUPDATE' => $this->session->userdata('userid'),
                    'REF_CR_BYR_RCB_KODE_KLS_LAIN' => $kode_cara_bayar
                );

                // php7: perubahan nama fungsi save -> save_data
                $data_result = $this->mst_kmr_rawat_model->save_data($data);
                if ($data_result) {
                    $response['sukses'] = true;
                    $response['msg'] = 'Data berhasil disimpan/diubah';
                } else {
                    $response['msg'] = 'Data gagal disimpan/diubah';
                }
            } else {
                $response['msg'] = 'Data tidak valid, silahkan melengkapi nama kamar rawat';
            }
        } else {
            $response['msg'] = 'Data tidak valid, silahkan melengkapi kode kamar rawat';
        }
        echo json_encode($response);
    }

    public function del() {
        $response = array(
            'valid' => false,
            'sukses' => false,
            'msg' => ''
        );
        if (!empty($_POST['kode_kamar'])) {
            $response['valid'] = true;
            $param = array('kode_kamar' => $_POST['kode_kamar']);
            $data_result = $this->mst_kmr_rawat_model->delete($param);
            if ($data_result) {
                $response['sukses'] = true;
                $response['msg'] = 'Data berhasil dihapus';
            } else {
                $response['msg'] = 'Data gagal dihapus';
            }
        } else {
            $response['msg'] = 'Data tidak valid, kode kamar kosong';
        }
        echo json_encode($response);
    }

}