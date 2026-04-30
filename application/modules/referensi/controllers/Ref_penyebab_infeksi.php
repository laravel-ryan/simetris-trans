<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_penyebab_infeksi extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_penyebab_infeksi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data['data'] = $this->ref_penyebab_infeksi_model->get_penyebab_infeksi();
        $this->log_activity('view penyebab infeksi', '', $this->session->userdata('username'), 'referensi penyebab infeksi', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_penyebab_infeksi', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RPI_KODE' => $_POST['kode'],
                'RPI_NAMA' => $_POST['nama'],
                'RPI_ISAKTIF' => $_POST['isAktif'],
                'RPI_USERUPDATE' => $this->session->userdata('userid'),
            );

            $insert = $this->ref_penyebab_infeksi_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data penyebab infeksi berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }

            $this->log_activity('tambah penyebab infeksi', serialize($data), $this->session->userdata('username'), 'referensi penyebab infeksi', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RPI_KODE' => $_POST['kode'],
                'RPI_NAMA' => $_POST['nama'],
                'RPI_ISAKTIF' => $_POST['isAktif'],
                'RPI_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['kode'];

            $update = $this->ref_penyebab_infeksi_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data penyebab infeksi berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit penyebab infeksi', $_POST['nama'], $this->session->userdata('username'), 'referensi penyebab infeksi', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_penyebab_infeksi');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_penyebab_infeksi_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data penyebab infeksi berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus penyebab infeksi', $_POST['id'], $this->session->userdata('username'), 'referensi penyebab infeksi', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_penyebab_infeksi_model->get_penyebab_infeksi_by_name($key);
		foreach ($data->result() as $row) {
                if ($row->RPI_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RPI_KODE . '" class="value">';
                echo '<td>' . $row->RPI_KODE . '</td>';
                echo '<td>' . $row->RPI_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
            $this->log_activity('cari penyebab infeksi', $_POST['key'], $this->session->userdata('username'), 'referensi penyebab infeksi', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_penyebab infeksi');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_penyebab_infeksi_model->get_penyebab_infeksi_by_id($id);
            foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RPI_KODE,
                    'nama' => $row->RPI_NAMA,
                    'isaktif' => $row->RPI_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_penyebab_infeksi');
        }
    }

}

/*
     * file: ref_penyebab_infeksi.php
     * location: application/controllers/referensi/
     */