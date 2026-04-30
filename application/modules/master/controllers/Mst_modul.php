<?php

/**
 *Initial created by: Rati Dian
 *Created on        : 1/28/2021 9:37 AM
 **/

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_modul extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_modul_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $modul = $this->mst_modul_model->get_mst_modul();
        $data['ma'] = $this->mst_modul_model->get_mst_application();
        $data['parent'] = $this->mst_modul_model->get_mm_parent();
        $data['modul'] = json_encode($modul);
        $this->render('master/mst_modul', $data, $this->menu);
    }

    public function save() {
        // insert section
        if (!empty($_POST['isaktif'])) {
            $status = '1';
        } else {
            $status = '0';
        }

        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {

            $id = (int)$this->mst_modul_model->ora_get_sequence('SC_MST_MODUL');

            $data = array(
                'mm_modulid' => $id,
                'mm_nama' => $_POST['nama'],
                'mm_label' => $_POST['mmlabel'],
                'mm_keterangan' => $_POST['keterangan'],
                'mm_parent' => $_POST['parent'],
                'mm_ma_id' => $_POST['maid'],
                'mm_isaktif' => $status,
                'mm_action' => $_POST['mmaction'],
                'mm_jenis_aplikasi' => $_POST['jenisaplikasi'],
                'mm_urutan' => $_POST['urutan'],
                'mm_isallow_online' => $_POST['allowOnline'],
                'mm_userupdate' => $this->session->userdata('userid')
            );

            $insert = $this->mst_modul_model->insert($id, $data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data modul berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah modul', serialize($id), $this->session->userdata('username'),
                'master modul', 'master', $_SERVER['REMOTE_ADDR'], $issukses);


            // update section
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $data = array(
                'mm_modulid' => $_POST['id'],
                'mm_nama' => $_POST['nama'],
                'mm_label' => $_POST['mmlabel'],
                'mm_keterangan' => $_POST['keterangan'],
                'mm_parent' => $_POST['parent'],
                'mm_ma_id' => $_POST['maid'],
                'mm_isaktif' => $status,
                'mm_action' => $_POST['mmaction'],
                'mm_jenis_aplikasi' => $_POST['jenisaplikasi'],
                'mm_urutan' => $_POST['urutan'],
                'mm_isallow_online' => $_POST['allowOnline'],
                'mm_userupdate' => $this->session->userdata('userid')
            );

            $id = $_POST['id'];

            $update = $this->mst_modul_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data modul berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah modul', $_POST['kode'], $this->session->userdata('username'),
                'master modul', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_modul');
    }

    // delete section
    public function delete() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_modul_model->delete($id);
            if ($delete == '1') {
                $this->session->set_flashdata('success', 'Data modul berhasil dihapus');
            } else {
                $error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus modul', $_POST['kode'], $this->session->userdata('username'),
                'master modul', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }


    function get_form_values() {
        if (!empty($_POST['id'])) {

            $id = $_POST['id'];
            $bank = $this->mst_modul_model->get_mst_modul_by_id($id);

            foreach ($bank->result() as $row) {
                $re_data = array(
                    'id' => $row->MM_MODULID,
                    'nama' => $row->MM_NAMA,
                    'mmlabel' => $row->MM_LABEL,
                    'keterangan' => $row->MM_KETERANGAN,
                    'parent' => $row->MM_PARENT,
                    'maid' => $row->MM_MA_ID,
                    'isaktif' => $row->MM_ISAKTIF,
                    'mmaction' => $row->MM_ACTION,
                    'jenisaplikasi' => $row->MM_JENIS_APLIKASI,
                    'urutan' => $row->MM_URUTAN,
                    'allow_online' => $row->MM_ISALLOW_ONLINE
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_modul');
        }
    }

}
