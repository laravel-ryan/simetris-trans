<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_formasi_jns_pegawai extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_formasi_jns_pegawai_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $data['username'] = $this->session->userdata('username');
        $this->menu['active'] = 3;
        $data['data'] = $this->ref_formasi_jns_pegawai_model->getFormasiAllData();
        $this->render('referensi/ref_formasi_jns_pegawai', $data, $this->menu);
    }

    public function save() {
        /*
         * INSERT SECTION
         */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            if (isset($_POST['isAktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            
            $data = array(
                'RFJPG_KODE' => $_POST['kode'],
                'RFJPG_NAMA' => $_POST['nama'],
                'RFJPG_ISAKTIF' => $status,
                'RFJPG_USERUPDATE' => $this->session->userdata('userid')
            );

            $insert = $this->ref_formasi_jns_pegawai_model->insert($data);

            if ($insert == true) {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data formasi jenis pegawai berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah formasi jenis pegawai', serialize($data), $this->session->userdata('username'), 'referensi formasi jenis pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            
            
            /*
             * UPDATE SECTION
             */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            if (isset($_POST['isAktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            
            $data = array(
                'RFJPG_KODE' => $_POST['kode'],
                'RFJPG_NAMA' => $_POST['nama'],
                'RFJPG_ISAKTIF' => $status,
                'RFJPG_USERUPDATE' => $this->session->userdata('userid')
            );
            $id = $_POST['kode'];

            $update = $this->ref_formasi_jns_pegawai_model->update($data, $id);
            if ($update == T) {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data formasi jenis pegawai berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('update formasi jenis pegawai', $_POST['nama'], $this->session->userdata('username'), 'referensi formasi jenis pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_formasi_jns_pegawai');
        // end of update section
    }
    
    
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_formasi_jns_pegawai_model->delete($id);
            if ($del == TRUE) {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data formasi jenis pegawai berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete formasi jenis pegawai', $_POST['id'], $this->session->userdata('username'), 'referensi formasi jenis pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        } else {
            redirect('referensi/ref_formasi jenis pegawai');
        }
    }

    public function getFormValues() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_formasi_jns_pegawai_model->getFormasiById($id);

            if ($data->num_rows() > 0) {
                $row = $data->row();
                $reData = array(
                    'nama' => $row->RFJPG_NAMA,
                    'isAktif' => $row->RFJPG_ISAKTIF,
                );
                echo json_encode($reData);
            }
        }
    }

}

/*
 * End of file: ref_formasi_jns_pegawai.php
 * Location: /application/modules/referensi/controllers
 */