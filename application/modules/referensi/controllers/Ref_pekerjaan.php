<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_pekerjaan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_pekerjaan_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data['status'] = $this->ref_pekerjaan_model->get_kode_status_rm();
        $data['pekerjaan'] = $this->ref_pekerjaan_model->get_pekerjaan();
        $this->render('referensi/ref_pekerjaan', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RPK_KODE' => $_POST['kode'],
                'RPK_NAMA' => $_POST['nama'],
                'RPK_NOURUT' => $_POST['nomorUrut'],
                'RPK_ISAKTIF' => $_POST['isAktif'],
                'RPK_USERUPDATE' => $this->session->userdata('userid'),
                'REF_STATUS_RM_RSR_KODE' => $_POST['statusRm']
            );
			
            $insert = $this->ref_pekerjaan_model->insert($data);

            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data pekerjaan berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah pekerjaan', serialize($data), $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RPK_KODE' => $_POST['kode'],
                'RPK_NAMA' => $_POST['nama'],
                'RPK_NOURUT' => $_POST['nomorUrut'],
                'RPK_ISAKTIF' => $_POST['isAktif'],
				'RPK_USERUPDATE' => $this->session->userdata('userid'),
                'REF_STATUS_RM_RSR_KODE' => $_POST['statusRm']
            );
			$id = $_POST['kode'];

            $update = $this->ref_pekerjaan_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data pekerjaan berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('update pekerjaan', $_POST['nama'], $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_pekerjaan');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_pekerjaan_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data pekerjaan berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete pekerjaan', $_POST['id'], $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        } else {
            redirect('referensi/ref_pekerjaan');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_pekerjaan_model->get_pekerjaan_by_name($key);
			foreach ($data->result() as $row) {
                if ($row->RPK_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RPK_KODE . '" class="value">';
                echo '<td>' . $row->RPK_KODE . '</td>';
                echo '<td>' . $row->RPK_NAMA . '</td>';
                echo '<td>' . $row->RPK_NOURUT . '</td>';
                echo '<td>' . $row->RSR_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
            $this->log_activity('search pekerjaan', $_POST['key'], $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_pekerjaan');
        }
    }

    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_pekerjaan_model->get_pekerjaan_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RPK_KODE,
                    'nama' => $row->RPK_NAMA,
                    'nourut' => $row->RPK_NOURUT,
                    'isaktif' => $row->RPK_ISAKTIF,
                    'status' => $row->REF_STATUS_RM_RSR_KODE
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_pekerjaan');
        }
    }

}

/*
     * file: ref_pekerjaan.php
     * location: application/controllers/referensi/
     */
