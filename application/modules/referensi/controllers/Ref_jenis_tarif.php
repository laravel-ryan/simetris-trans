<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_jenis_tarif extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_jenis_tarif_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 300;
        // $params = array(":ptipe" => "all",
            // ":pparam" => '',
            // ":pcursor" => "");
        $data['data'] = $this->ref_jenis_tarif_model->get_jenis_tarif();
        $this->log_activity('view status medis', '', $this->session->userdata('username'), 'referensi jenis_tarif', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_jenis_tarif', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $params = array(
                'RJT_KODE' => $_POST['kode'],
                'RJT_NAMA' => $_POST['nama'],
                'RJT_USERUPDATE' => $this->session->userdata('userid'),
            );
            $insert = $this->ref_jenis_tarif_model->insert($params);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi Jenis Tarif berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah referensi jenis_tarif', serialize($data), $this->session->userdata('username'), 'referensi jenis_tarif', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $params = array(
                'RJT_KODE' => $_POST['kode'],
                'RJT_NAMA' => $_POST['nama'],
                'RJT_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['kode'];
            $update = $this->ref_jenis_tarif_model->update($params,$id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi Jenis Tarif berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit referensi stat_inaktif', $_POST['nama'], $this->session->userdata('username'), 'referensi jenis_tarif', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_jenis_tarif');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            // $params = array(
                // ':ptipe' => 'delete',
                // ':pKode' => $id,
                // ':pNama' => '',
                // ':puserUpdate' => '',
                // ':retval' => ''
            // );
            $del = $this->ref_jenis_tarif_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi Jenis Tarif berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete referensi jenis_tarif', $_POST['id'], $this->session->userdata('username'), 'referensi jenis_tarif', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            // $params = array(":ptipe" => "byname",
                // ":pparam" => '%' . $key . '%',
                // ":pcursor" => "");
            $this->menu['active'] = 300;
            $data['data'] = $this->ref_jenis_tarif_model->get_jenis_tarif_by_name($key);
            $this->log_activity('cari referensi jenis_tarif', $_POST['key'], $this->session->userdata('username'), 'referensi jenis_tarif', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
            $this->render('referensi/ref_jenis_tarif', $data, $this->menu);
        } else {
            redirect('referensi/ref_jenis_tarif');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            // $params = array(":ptipe" => "byid",
                // ":pparam" => $id,
                // ":pcursor" => "");
            $data = $this->ref_jenis_tarif_model->get_jenis_tarif_by_id($id);
            //while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RJT_KODE,
                    'nama' => $row->RJT_NAMA,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_jenis_tarif');
        }
    }

}

/*
     * file: ref_stat_inaktif.php
     * location: application/controllers/referensi/
     */