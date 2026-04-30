<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_gol_peserta extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_gol_peserta_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 5;
        $data['data'] = $this->ref_gol_peserta_model->get_gol_peserta();
        $this->log_activity('view golongan peserta', '', $this->session->userdata('username'), 'referensi golongan peserta', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_gol_peserta', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RGP_KODE' => $_POST['kode'],
                'RGP_NAMA' => $_POST['nama'],
                'RGP_ISAKTIF' => $_POST['isAktif'],
				'RGP_KODE_ASKES' => $_POST['kodeaskes'],
				'RGP_USERUPDATE' => $this->session->userdata('userid')
            );

            $insert = $this->ref_gol_peserta_model->insert($data);

            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data pekerjaan berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah golongan peserta', serialize($data), $this->session->userdata('username'), 'referensi gol peserta', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RGP_KODE' => $_POST['kode'],
                'RGP_NAMA' => $_POST['nama'],
                'RGP_ISAKTIF' => $_POST['isAktif'],
				'RGP_KODE_ASKES' => $_POST['kodeaskes'],
            );
			$id = $_POST['kode'];

            $update = $this->ref_gol_peserta_model->update($data, $id);
            
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data golongan peserta berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit golongan peserta', $_POST['nama'], $this->session->userdata('username'), 'referensi gol peserta', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_gol_peserta');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];

            $del = $this->ref_gol_peserta_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data golongan peserta berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete golongan peserta', $_POST['id'], $this->session->userdata('username'), 'referensi gol peserta', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_gol_peserta_model->get_gol_peserta_by_name($key);
			foreach ($data->result() as $row) {
                if ($row->RGP_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RGP_KODE . '" class="value">';
                echo '<td>' . $row->RGP_KODE . '</td>';
                echo '<td>' . $row->RGP_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '<td>' . $row->RGP_KODE_ASKES . '</td>';
                echo '</tr>';
            }
            $this->log_activity('cari golongan peserta', '', $this->session->userdata('username'), 'referensi gol peserta', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_gol_peserta');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_gol_peserta_model->get_gol_peserta_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RGP_KODE,
                    'nama' => $row->RGP_NAMA,
                    'isaktif' => $row->RGP_ISAKTIF,
					'kodeaskes' => $row->RGP_KODE_ASKES,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_gol_peserta');
        }
    }

}

/*
     * file: mst_instalasi.php
     * location: application/controllers/master/
     */