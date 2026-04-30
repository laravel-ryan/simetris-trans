<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_fasilitas_pelatihan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_jenis_fasilitas_pelatihan_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 300;
        $data['data'] = $this->ref_jenis_fasilitas_pelatihan_model->get_jenis_fasilitas_pelatihan();
        $this->log_activity('view jenis fasilitas pelatihan', '', $this->session->userdata('username'), 'referensi jenis fasilitas pelatihan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_jenis_fasilitas_pelatihan', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RJFP_KODE' => $_POST['kode'],
                'RJFP_NAMA' => $_POST['nama'],
                'RJFP_DESKRIPSI' => $_POST['deskripsi'],
                'RJFP_ISAKTIF' => $_POST['isAktif'],
                'RJFP_USERUPDATE' => $this->session->userdata('userid'),
            );

            $insert = $this->ref_jenis_fasilitas_pelatihan_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis fasilitas pelatihan berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }

            $this->log_activity('tambah jenis fasilitas pelatihan', serialize($data), $this->session->userdata('username'), 'referensi jenis fasilitas pelatihan', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RJFP_KODE' => $_POST['kode'],
                'RJFP_NAMA' => $_POST['nama'],
                'RJFP_DESKRIPSI' => $_POST['deskripsi'],
                'RJFP_ISAKTIF' => $_POST['isAktif'],
                'RJFP_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['kode'];

            $update = $this->ref_jenis_fasilitas_pelatihan_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis fasilitas pelatihan berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit jenis fasilitas pelatihan', $_POST['nama'], $this->session->userdata('username'), 'referensi jenis fasilitas pelatihan', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_jenis_fasilitas_pelatihan');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_jenis_fasilitas_pelatihan_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis fasilitas pelatihan berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus jenis fasilitas pelatihan', $_POST['id'], $this->session->userdata('username'), 'referensi jenis fasilitas pelatihan', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_jenis_fasilitas_pelatihan_model->get_jenis_fasilitas_pelatihan_by_name($key);
		foreach ($data->result() as $row) {
                if ($row->RJFP_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RJFP_KODE . '" class="value">';
                echo '<td>' . $row->RJFP_KODE . '</td>';
                echo '<td>' . $row->RJFP_NAMA . '</td>';
                echo '<td>' . $row->RJFP_DESKRIPSI . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
            $this->log_activity('cari jenis fasilitas pelatihan', $_POST['key'], $this->session->userdata('username'), 'referensi jenis fasilitas pelatihan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_jenis_fasilitas_pelatihan');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_jenis_fasilitas_pelatihan_model->get_jenis_fasilitas_pelatihan_by_id($id);
            foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RJFP_KODE,
                    'nama' => $row->RJFP_NAMA,
                    'deskripsi' => $row->RJFP_DESKRIPSI,
                    'isaktif' => $row->RJFP_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_jenis_fasilitas_pelatihan');
        }
    }

}

/*
     * file: ref_jenis_fasilitas_pelatihan.php
     * location: application/controllers/referensi/
     */