<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_alasan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_alasan_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 300;
        $data['jenis'] = $this->ref_alasan_model->get_jenis_transaksi();
        $data['data'] = $this->ref_alasan_model->get_alasan();
        $this->log_activity('view alasan', '', $this->session->userdata('username'), 'referensi alasan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_alasan', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RALS_KODE' => $_POST['kode'],
                'RALS_NAMA' => $_POST['nama'],
                'RALS_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']: '0',
                'RALS_USERUPDATE' => $this->session->userdata('userid'),
                'RALS_RJTRANS_KODE' => $_POST['jenisTransaksi'],
            );
			
            $insert = $this->ref_alasan_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi alasan berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah referensi alasan', serialize($data), $this->session->userdata('username'), 'referensi alasan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RALS_KODE' => $_POST['kode'],
                'RALS_NAMA' => $_POST['nama'],
                'RALS_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']: '0',
                'RALS_USERUPDATE' => $this->session->userdata('userid'),
                'RALS_RJTRANS_KODE' => $_POST['jenisTransaksi'],
            );
			$id = $_POST['kode'];
            
            $update = $this->ref_alasan_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi alasan berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit referensi alasan', $_POST['nama'], $this->session->userdata('username'), 'referensi alasan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_alasan');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_alasan_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi alasan berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete referensi alasan', $_POST['id'], $this->session->userdata('username'), 'referensi alasan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_alasan_model->get_alasan_by_name($key);
			foreach ($data->result() as $row) {
                if ($row->RALS_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RALS_KODE . '" class="value">';
                echo '<td>' . $row->RALS_KODE . '</td>';
                echo '<td>' . $row->RALS_NAMA . '</td>';
                echo '<td>' . $row->RJTRANS_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
            $this->log_activity('cari referensi alasan', $_POST['key'], $this->session->userdata('username'), 'referensi alasan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_alasan');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_alasan_model->get_alasan_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RALS_KODE,
                    'nama' => $row->RALS_NAMA,
					'jenisTransaksi' => $row->RALS_RJTRANS_KODE,
                    'isaktif' => $row->RALS_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_alasan');
        }
    }

}

/*
     * file: ref_alasan.php
     * location: application/controllers/referensi/
     */