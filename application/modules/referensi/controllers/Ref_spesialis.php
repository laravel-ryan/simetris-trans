<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_spesialis extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_spesialis_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 300;
        // $params = array(":ptipe" => "all",
            // ":pparam" => '',
            // ":pcursor" => "");
        $data['data'] = $this->ref_spesialis_model->get_spesialis();
        $this->log_activity('view status medis', '', $this->session->userdata('username'), 'referensi spesialis', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_spesialis', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $params = array(
                'RPPS_KODE' => $_POST['kode'],
                'RPPS_NAMA' => $_POST['nama'],
                'RPPS_ISAKTIF' => !empty($_POST['isAktif']) ? $_POST['isAktif'] : '0',
                'RPPS_USERUPDATE' => $this->session->userdata('userid'),
            );
            $insert = $this->ref_spesialis_model->insert($params);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi SMF berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah referensi spesialis', serialize($data), $this->session->userdata('username'), 'referensi spesialis', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RPPS_KODE' => $_POST['kode'],
                'RPPS_NAMA' => $_POST['nama'],
                'RPPS_ISAKTIF' => !empty($_POST['isAktif']) ? $_POST['isAktif'] : '0',
                'RPPS_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['kode'];
            $update = $this->ref_spesialis_model->update($data,$id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi SMF berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit referensi spesialis', $_POST['nama'], $this->session->userdata('username'), 'referensi spesialis', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_spesialis');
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
                // ':pIsAktif' => '',
                // ':puserUpdate' => '',
                // ':retval' => ''
            // );
            $del = $this->ref_spesialis_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi SMF berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete referensi spesialis', $_POST['id'], $this->session->userdata('username'), 'referensi spesialis', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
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
            $data['data'] = $this->ref_spesialis_model->get_spesialis_by_name($key);
            $this->log_activity('cari referensi spesialis', $_POST['key'], $this->session->userdata('username'), 'referensi spesialis', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
            $this->render('referensi/ref_spesialis', $data, $this->menu);
        } else {
            redirect('referensi/ref_spesialis');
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
            $data = $this->ref_spesialis_model->get_spesialis_by_id($id);
            //while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RPPS_KODE,
                    'nama' => $row->RPPS_NAMA,
                    'isaktif' => $row->RPPS_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_spesialis');
        }
    }

}

/*
     * file: ref_spesialis.php
     * location: application/controllers/referensi/
     */