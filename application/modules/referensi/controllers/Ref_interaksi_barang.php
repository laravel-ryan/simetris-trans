<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_interaksi_barang extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_interaksi_barang_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data['data'] = $this->ref_interaksi_barang_model->get_interaksi_barang();
        $this->log_activity('view interaksi barang', '', $this->session->userdata('username'), 'referensi interaksi barang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_interaksi_barang', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RINBRG_KODE' => $_POST['kode'],
                'RINBRG_NAMA' => $_POST['nama'],
				'RINBRG_JENIS' => $_POST['jenis'],
                'RINBRG_ISAKTIF' => $_POST['isAktif'],
                'RINBRG_USERUPDATE' => $this->session->userdata('userid'),
            );

            $insert = $this->ref_interaksi_barang_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data interaksi barang berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }

            $this->log_activity('tambah interaksi barang', serialize($data), $this->session->userdata('username'), 'referensi interaksi barang', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RINBRG_KODE' => $_POST['kode'],
                'RINBRG_NAMA' => $_POST['nama'],
				'RINBRG_JENIS' => $_POST['jenis'],
                'RINBRG_ISAKTIF' => $_POST['isAktif'],
                'RINBRG_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['kode'];

            $update = $this->ref_interaksi_barang_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data interaksi barang berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit interaksi barang', $_POST['nama'], $this->session->userdata('username'), 'referensi interaksi barang', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_interaksi_barang');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_interaksi_barang_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data interaksi barang berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus interaksi barang', $_POST['id'], $this->session->userdata('username'), 'referensi interaksi barang', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $data = $this->ref_interaksi_barang_model->get_interaksi_barang_by_name($key);
			foreach ($data->result() as $row) {
                if ($row->RINBRG_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RINBRG_KODE . '" class="value">';
                echo '<td>' . $row->RINBRG_KODE . '</td>';
                echo '<td>' . $row->RINBRG_NAMA . '</td>';
				echo '<td>' . $row->RINBRG_JENIS . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
            $this->log_activity('cari interaksi barang', $_POST['key'], $this->session->userdata('username'), 'referensi interaksi barang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_interaksi_barang');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_interaksi_barang_model->get_interaksi_barang_by_id($id);
            foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RINBRG_KODE,
                    'nama' => $row->RINBRG_NAMA,
					'jenis' => $row->RINBRG_JENIS,
                    'isaktif' => $row->RINBRG_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_interaksi_barang');
        }
    }

}

/*
     * file: ref_sediaan_barang.php
     * location: application/controllers/referensi/
     */