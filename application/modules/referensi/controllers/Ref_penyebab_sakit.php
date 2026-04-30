<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_penyebab_sakit extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_penyebab_sakit_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data['data'] = $this->ref_penyebab_sakit_model->get_penyebab_sakit();
        $this->log_activity('view penyebab sakit', '', $this->session->userdata('username'), 'referensi penyebab sakit', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_penyebab_sakit', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RPS_KODE' => $_POST['kode'],
                'RPS_NAMA' => $_POST['nama'],
                'RPS_ISAKTIF' => $_POST['isAktif'],
                'RPS_USERUPDATE' => $this->session->userdata('userid'),
            );

            $insert = $this->ref_penyebab_sakit_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data penyebab sakit berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }

            $this->log_activity('tambah penyebab sakit', serialize($data), $this->session->userdata('username'), 'referensi penyebab sakit', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RPS_KODE' => $_POST['kode'],
                'RPS_NAMA' => $_POST['nama'],
                'RPS_ISAKTIF' => $_POST['isAktif'],
                'RPS_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['kode'];

            $update = $this->ref_penyebab_sakit_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data penyebab sakit berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit penyebab sakit', $_POST['nama'], $this->session->userdata('username'), 'referensi penyebab sakit', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_penyebab_sakit');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_penyebab_sakit_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data penyebab sakit berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus penyebab sakit', $_POST['id'], $this->session->userdata('username'), 'referensi penyebab sakit', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_penyebab_sakit_model->get_penyebab_sakit_by_name($key);
		foreach ($data->result() as $row) {
                if ($row->RPS_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RPS_KODE . '" class="value">';
                echo '<td>' . $row->RPS_KODE . '</td>';
                echo '<td>' . $row->RPS_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
            $this->log_activity('cari penyebab sakit', $_POST['key'], $this->session->userdata('username'), 'referensi penyebab sakit', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_penyebab sakit');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_penyebab_sakit_model->get_penyebab_sakit_by_id($id);
            foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RPS_KODE,
                    'nama' => $row->RPS_NAMA,
                    'isaktif' => $row->RPS_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_penyebab_sakit');
        }
    }

}

/*
     * file: ref_penyebab_sakit.php
     * location: application/controllers/referensi/
     */