<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_cetak_dok extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_cetak_dok_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data['data'] = $this->ref_cetak_dok_model->get_cetak_dok();
        $this->log_activity('view cetak dok', '', $this->session->userdata('username'), 'referensi cetak dok', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_cetak_dok', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RCDOK_KODE' => $_POST['kode'],
                'RCDOK_NAMA' => $_POST['nama'],
				'RCDOK_TANDA' => $_POST['tanda'],
                'RCDOK_ISAKTIF' => $_POST['isAktif'],
                'RCDOK_USERUPDATE' => $this->session->userdata('userid'),
            );

            $insert = $this->ref_cetak_dok_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data cetak dok berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }

            $this->log_activity('tambah cetak dok', serialize($data), $this->session->userdata('username'), 'referensi cetak dok', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RCDOK_KODE' => $_POST['kode'],
                'RCDOK_NAMA' => $_POST['nama'],
				'RCDOK_TANDA' => $_POST['tanda'],
                'RCDOK_ISAKTIF' => $_POST['isAktif'],
                'RCDOK_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['kode'];

            $update = $this->ref_cetak_dok_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data cetak dok berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit cetak dok', $_POST['nama'], $this->session->userdata('username'), 'referensi cetak dok', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_cetak_dok');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_cetak_dok_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data cetak dok berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus cetak dok', $_POST['id'], $this->session->userdata('username'), 'referensi cetak dok', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $data = $this->ref_cetak_dok_model->get_cetak_dok_by_name($key);
		foreach ($data->result() as $row) {
                if ($row->RCDOK_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RCDOK_KODE . '" class="value">';
                echo '<td>' . $row->RCDOK_KODE . '</td>';
                echo '<td>' . $row->RCDOK_NAMA . '</td>';
				echo '<td>' . $row->RCDOK_TANDA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
            $this->log_activity('cari cetak dok', $_POST['key'], $this->session->userdata('username'), 'referensi cetak dok', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_cetak_dok');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_cetak_dok_model->get_cetak_dok_by_id($id);
            foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RCDOK_KODE,
                    'nama' => $row->RCDOK_NAMA,
					'tanda' => $row->RCDOK_TANDA,
                    'isaktif' => $row->RCDOK_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_cetak_dok');
        }
    }

}

/*
     * file: ref_cetak_dok.php
     * location: application/controllers/referensi/
     */