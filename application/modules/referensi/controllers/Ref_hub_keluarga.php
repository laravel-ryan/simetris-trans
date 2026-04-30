<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_hub_keluarga extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_hub_keluarga_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 300;
        $data['hub_keluarga'] = $this->ref_hub_keluarga_model->get_hub_keluarga();
        $this->log_activity('view hubungan keluarga', '', $this->session->userdata('username'), 'referensi hub_keluarga', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_hub_keluarga', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RHK_KODE' => $_POST['kode'],
                'RHK_NAMA' => $_POST['nama'],
                'RHK_ISAKTIF' => $_POST['isAktif'],
                'RHK_USERUPDATE' => $this->session->userdata('userid'),
            );
            $insert = $this->ref_hub_keluarga_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi hubungan keluarga berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah referensi hub_keluarga', serialize($data), $this->session->userdata('username'), 'referensi hub_keluarga', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RHK_KODE' => $_POST['kode'],
                'RHK_NAMA' => $_POST['nama'],
                'RHK_ISAKTIF' => $_POST['isAktif'],
                'RHK_USERUPDATE' => $this->session->userdata('userid'),
            );
            $id = $_POST['kode'];
            $update = $this->ref_hub_keluarga_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi hubungan keluarga berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit referensi hub_keluarga', $_POST['nama'], $this->session->userdata('username'), 'referensi hub_keluarga', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_hub_keluarga');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_hub_keluarga_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi hubungan keluarga berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete referensi hub_keluarga', $_POST['id'], $this->session->userdata('username'), 'referensi hub_keluarga', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_hub_keluarga_model->get_hub_keluarga_by_name($key);
			foreach ($data->result() as $row) {
                if ($row->RHK_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RHK_KODE . '" class="value">';
                echo '<td>' . $row->RHK_KODE . '</td>';
                echo '<td>' . $row->RHK_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
            $this->log_activity('cari referensi hub_keluarga', $_POST['key'], $this->session->userdata('username'), 'referensi hub_keluarga', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_hub_keluarga');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_hub_keluarga_model->get_hub_keluarga_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RHK_KODE,
                    'nama' => $row->RHK_NAMA,
                    'isaktif' => $row->RHK_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_hub_keluarga');
        }
    }

}

/*
     * file: ref_hub_keluarga.php
     * location: application/controllers/referensi/
     */