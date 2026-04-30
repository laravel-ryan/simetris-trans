<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_pendidikan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_pendidikan_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data['status'] = $this->ref_pendidikan_model->get_kode_status_rm();
        $data['pendidikan'] = $this->ref_pendidikan_model->get_pendidikan();
        $this->render('referensi/ref_pendidikan', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RPE_KODE' => $_POST['kode'],
                'RPE_NAMA' => $_POST['nama'],
                'RPE_NOURUT' => $_POST['nomorUrut'],
                'RPE_ISAKTIF' => $_POST['isAktif'],
                'REF_STATUS_RM_RSR_KODE' => $_POST['statusRm'],
                'RPE_USERUPDATE' => $this->session->userdata('userid')
            );

            $insert = $this->ref_pendidikan_model->insert($data);

            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data pendidikan berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah pendidikan', serialize($data), $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RPE_KODE' => $_POST['kode'],
                'RPE_NAMA' => $_POST['nama'],
                'RPE_NOURUT' => $_POST['nomorUrut'],
                'RPE_ISAKTIF' => $_POST['isAktif'],
                'REF_STATUS_RM_RSR_KODE' => $_POST['statusRm']
            );
			$id = $_POST['kode'];

            $update = $this->ref_pendidikan_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data pendidikan berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('update pendidikan', $_POST['nama'], $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_pendidikan');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_pendidikan_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data pendidikan berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete pendidikan', $_POST['id'], $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        } else {
            redirect('referensi/ref_pendidikan');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_pendidikan_model->get_pendidikan_by_name($key);
			foreach ($data->result() as $row) {
                if ($row->RPE_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RPE_KODE . '" class="value">';
                echo '<td>' . $row->RPE_KODE . '</td>';
                echo '<td>' . $row->RPE_NAMA . '</td>';
                echo '<td>' . $row->RPE_NOURUT . '</td>';
                echo '<td>' . $row->RSR_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
            $this->log_activity('search pendidikan', $_POST['key'], $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_pendidikan');
        }
    }

    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_pendidikan_model->get_pendidikan_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RPE_KODE,
                    'nama' => $row->RPE_NAMA,
                    'nourut' => $row->RPE_NOURUT,
                    'isaktif' => $row->RPE_ISAKTIF,
                    'status' => $row->REF_STATUS_RM_RSR_KODE
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_pendidikan');
        }
    }

}

/*
     * file: ref_pendidikan.php
     * location: application/controllers/referensi/
     */
