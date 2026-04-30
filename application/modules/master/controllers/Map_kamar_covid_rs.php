<?php

/*
Initial created by: Rati Dian
Email             : rati.dian@gmail.com
Created on        : 1/25/2021 1:20 PM
*/

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_kamar_covid_rs extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/map_kamar_covid_rs_model');
        $this->load->helper(array('mst_bed_rawat_helper', 'pelayanan_labu_darah_helper', 'mst_ruang_rawat_helper'));
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }


    public function index() {
        $this->menu['active'] = 3;
        $data['kamarcovid'] = $this->map_kamar_covid_rs_model->get_map_kamar_covid();
        $data['jeniskamar'] = $this->map_kamar_covid_rs_model->get_ref_jenis_kamar();
        $data['ruangrawat'] = $this->map_kamar_covid_rs_model->get_ref_ruang();
        $this->render('master/map_kamar_covid_rs', $data, $this->menu);
    }


    public function save() {
        // insert section
        if (!empty($_POST['isaktif'])) {
            $status = 1;
        } else {
            $status = 0;
        }

        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {

            $id = $this->map_kamar_covid_rs_model->ora_get_sequence('SC_MAP_KAMAR_COVID_RS');

            $data = array(
                'MKCR_ID' => (int)$id,
                'MKCR_TGL_MULAI' => $_POST['mulaitanggal'],
                'MST_KMR_RWT_MKRWT_KODE' => $_POST['kamarrawat'],
                'REF_JNS_KMR_KEMK_RJKK_ID' => $_POST['jeniskamar'],
                'MST_BED_RWT_MBRWT_KODE' => $_POST['bedrawat'],
                'MST_RUANG_MSR_KODE' => $_POST['ruangrawat'],
                'MKCR_USERINSERT' => $this->session->userdata('userid'),
                'MKCR_USERUPDATE' => $this->session->userdata('userid'),
                'MKCR_ISAKTIF' => $status
            );

            $insert = $this->map_kamar_covid_rs_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data kamar covid rs berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah kamar covid rs', serialize($date), $this->session->userdata('username'),
                'mapping kamar covid rs', 'master', $_SERVER['REMOTE_ADDR'], $issukses);


            // update section
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update')
        {
            $data = array(
                'MKCR_ID' => $_POST['kode'],
                'MKCR_TGL_MULAI' => $_POST['mulaitanggal'],
                'MST_KMR_RWT_MKRWT_KODE' => $_POST['kamarrawat'],
                'REF_JNS_KMR_KEMK_RJKK_ID' => $_POST['jeniskamar'],
                'MST_RUANG_MSR_KODE' => $_POST['ruangrawat'],
                'MST_BED_RWT_MBRWT_KODE' => $_POST['bedrawat'],
                'MKCR_USERUPDATE' => $this->session->userdata('userid'),
                'MKCR_ISAKTIF' => $status
            );

            $id = $_POST['kode'];
            $update = $this->map_kamar_covid_rs_model->update($data, $id);

            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data kamar covid rs berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah kamar covid rs', $_POST['kode'], $this->session->userdata('username'),
                'mapping kamar covid rs', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/map_kamar_covid_rs');
    }

    // delete section
    public function delete() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->map_kamar_covid_rs_model->delete($id);
            if ($delete == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data kamar covid berhasil dihapus');
            } else {
                $error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus kamar covid rs', $_POST['kode'], $this->session->userdata('username'),
                'mapping kamar covid rs', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }


    function get_form_values() {
        if (!empty($_POST['id'])) {

            $id = $_POST['id'];
            $data = $this->map_kamar_covid_rs_model->get_map_kamar_covid_by_id($id);

            foreach ($data->result() as $row) {
                $re_data = array(
                    'id' => $row->MKCR_ID,
                    'mulaitanggal' => $row->MKCR_TGL_MULAI,
                    'kamarrawat' => $row->MST_KMR_RWT_MKRWT_KODE,
                    'jeniskamar' => $row->REF_JNS_KMR_KEMK_RJKK_ID,
                    'bedrawat' => $row->MST_BED_RWT_MBRWT_KODE,
                    'ruangrawat' => $row->MST_RUANG_MSR_KODE,
                    'isaktif' => $row->MKCR_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/map_kamar_covid_rs');
        }
    }

    // search section
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->map_kamar_covid_rs_model->get_map_kamar_covid_by_date($key);

            foreach ($data->result() as $row) {
                if ($row->MKCR_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->MKCR_ID . '" class="value">';
                echo '<td>' . $row->MKCR_TGL_MULAI . '</td>';
                echo '<td>' . $row->MST_KMR_RWT_MKRWT_KODE . '</td>';
                echo '<td>' . $row->REF_JNS_KMR_KEMK_RJKK_ID . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
        } else {
            redirect('master/map_kamar_covid_rs');
        }
    }


    public function load_bed_rawat() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $list_bed = $this->map_kamar_covid_rs_model->get_bed_rawat_by_kamar($key);

                echo '<option value="" selected>...</option>';
            foreach ($list_bed->result() as $row) {
                echo '<option value="' . $row->MBRWT_KODE . '">' . $row->MBRWT_NO . '</option>';
            }
        }
    }

    public function load_kamar_rawat() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $list_kamar = $this->map_kamar_covid_rs_model->get_kamar_rawat_by_ruang($key);

            echo '<option value="" selected>...</option>';
            foreach ($list_kamar->result() as $row) {
                echo '<option value="' . $row->MKRWT_KODE . '">' . $row->MKRWT_NAMA . '</option>';
            }
        }
    }

}
