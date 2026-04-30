<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_golongan_makanan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_golongan_makanan_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $data['username'] = $this->session->userdata('username');
        $this->menu['active'] = 3;
        $data['data'] = $this->ref_golongan_makanan_model->getGolonganMakananAllData();
        $this->render('referensi/ref_golongan_makanan', $data, $this->menu);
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
                'RGM_KODE' => $_POST['kode'],
                'RGM_NAMA' => $_POST['nama'],
                'RGM_NO_URUT' => $_POST['noUrut'],
                'RGM_ISAKTIF' => $status,
                'RGM_USERUPDATE' => $this->session->userdata('userid')
            );

            $insert = $this->ref_golongan_makanan_model->insert($data);

            if ($insert == true) {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data golongan makanan  berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah golongan makanan', serialize($data), $this->session->userdata('username'), 'referensi golongan makanan ', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);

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
                'RGM_KODE' => $_POST['kode'],
                'RGM_NAMA' => $_POST['nama'],
                'RGM_NO_URUT' => $_POST['noUrut'],
                'RGM_ISAKTIF' => $status,
                'RGM_USERUPDATE' => $this->session->userdata('userid')
            );
            $id = $_POST['kode'];

            $update = $this->ref_golongan_makanan_model->update($data, $id);
            if ($update == T) {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data golongan makanan berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('update golongan makanan ', $_POST['nama'], $this->session->userdata('username'), 'referensi golongan makanan ', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_golongan_makanan');
        // end of update section
    }
    
    
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_golongan_makanan_model->delete($id);
            if ($del == TRUE) {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data golongan makanan berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete golongan makanan', $_POST['id'], $this->session->userdata('username'), 'referensi golongan makanan', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        } else {
            redirect('referensi/ref_golongan_makanan');
        }
    }

    public function getFormValues() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_golongan_makanan_model->getGolonganMakananById($id);

            if ($data->num_rows() > 0) {
                $row = $data->row();
                $reData = array(
                    'nama' => $row->RGM_NAMA,
                    'noUrut' => $row->RGM_NO_URUT,
                    'isAktif' => $row->RGM_ISAKTIF,
                );
                echo json_encode($reData);
            }
        }
    }

}

/*
 * End of file: ref_golongan_makanan.php
 * Location: /application/modules/referensi/controllers
 */