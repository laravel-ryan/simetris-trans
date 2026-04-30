<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_jns_pegawai extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_jns_pegawai_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 300;
        // $params = array(":ptipe" => "all",
            // ":pparam" => '',
            // ":pcursor" => "");
        $data['data'] = $this->ref_jns_pegawai_model->view();
        $this->log_activity('view status medis', '', $this->session->userdata('username'), 'referensi jns_pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_jns_pegawai', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RJPG_KODE' => $_POST['kode'],
                'RJPG_NAMA' => $_POST['nama'],
                'RJPG_ISAKTIF' => !empty($_POST['isAktif']) ? $_POST['isAktif'] : '0',
                'RJPG_USERUPDATE' => $this->session->userdata('userid'),
            );
            $insert = $this->ref_jns_pegawai_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi SMF berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah referensi jns_pegawai', serialize($data), $this->session->userdata('username'), 'referensi jns_pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RJPG_KODE' => $_POST['kode'],
                'RJPG_NAMA' => $_POST['nama'],
                'RJPG_ISAKTIF' => !empty($_POST['isAktif']) ? $_POST['isAktif'] : '0',
                'RJPG_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['kode'];
            $update = $this->ref_jns_pegawai_model->update($data,$id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi SMF berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit referensi jns_pegawai', $_POST['nama'], $this->session->userdata('username'), 'referensi jns_pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_jns_pegawai');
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
            $del = $this->ref_jns_pegawai_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi SMF berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete referensi jns_pegawai', $_POST['id'], $this->session->userdata('username'), 'referensi jns_pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }
    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $this->menu['active'] = 300;
			$data['data'] = $this->ref_jns_pegawai_model->get_jns_pegawai_by_name($key);
            $this->log_activity('cari referensi jns_pegawai', $_POST['key'], 
			$this->session->userdata('username'), 'referensi jns_pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
			$this->render('referensi/ref_jns_pegawai', $data, $this->menu);
        } else {
            redirect('referensi/ref_jns_pegawai');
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
            $data = $this->ref_jns_pegawai_model->get_jns_pegawai_by_id($id);
            //while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RJPG_KODE,
                    'nama' => $row->RJPG_NAMA,
                    'isaktif' => $row->RJPG_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_jns_pegawai');
        }
    }

}

/*
     * file: ref_jns_pegawai.php
     * location: application/controllers/referensi/
     */