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
        $issukses = '0';

        // insert section
        if (!empty($_POST['isaktif'])) {
            $status = '1';
        } else {
            $status = '0';
        }

        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {

            $id = (int)$this->mst_modul_model->pg_get_sequence('sc_mst_modul');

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
                $error = get_postgre_error($insert);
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
                $error = get_postgre_error($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah modul', $id, $this->session->userdata('username'),
                'master modul', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_modul');
    }

    // delete section
    public function delete() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $issukses = '0';
            $delete = $this->mst_modul_model->delete($id);
            if ($delete == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data modul berhasil dihapus');
            } else {
                $error = get_postgre_error($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus modul', $id, $this->session->userdata('username'),
                'master modul', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }


    function get_form_values() {
        if (!empty($_POST['id'])) {

            $id = $_POST['id'];
            $bank = $this->mst_modul_model->get_mst_modul_by_id($id);

            foreach ($bank->result() as $row) {
                $re_data = array(
                    'id' => $row->mm_modulid,
                    'nama' => $row->mm_nama,
                    'mmlabel' => $row->mm_label,
                    'keterangan' => $row->mm_keterangan,
                    'parent' => $row->mm_parent,
                    'maid' => $row->mm_ma_id,
                    'isaktif' => $row->mm_isaktif,
                    'mmaction' => $row->mm_action,
                    'jenisaplikasi' => $row->mm_jenis_aplikasi,
                    'urutan' => $row->mm_urutan,
                    'allow_online' => $row->mm_isallow_online
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_modul');
        }
    }

}
