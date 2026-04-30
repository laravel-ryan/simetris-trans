<?php

/*
Initial created by: Rati Dian
Email             : rati.dian@gmail.com
Created on        : 1/19/2021 9:47 AM
*/

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_ruang_instalasi extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $model = array('menu_model', 'master/mst_ruang_instalasi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }


    public function index()
    {
        $this->menu['active'] = 3;
        $data['ins_gizi'] = $this->mst_ruang_instalasi_model->get_instalasi_gizi();
        $data['kel_ruang'] = $this->mst_ruang_instalasi_model->get_kelompok_ruang();
        $data['ruang_instalasi'] = $this->mst_ruang_instalasi_model->get_mst_ruang_instalasi();

        $this->render('master/mst_ruang_instalasi', $data, $this->menu);
    }


    public function save()
    {
        $igizi = $_POST['instalasigizi'];
        /* INSERT SECTION */
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {

            $cek_before_insert = $this->mst_ruang_instalasi_model->check_before_insert($igizi);

            if(!empty($cek_before_insert)) {
                $this->session->set_flashdata('error', 'Ruang instalasi gizi sudah termapping dan aktif');
            } else {
                if (!empty($_POST['isAktif'])) {
                    $status = 1;
                } else {
                    $status = 0;
                }

                $data = array(
                    'MRUSI_KODE' => $_POST['koderuang'],
                    'MRUSI_ISAKTIF' => $status,
                    'MST_KEL_RU_MKELRU_KODE' => $_POST['kelompokruang'],
                    'SET_INS_GZ_SIGIZI_KODE' => $_POST['instalasigizi'],
                    'MRUSI_USERUPDATE' => $this->session->userdata('userid')
                );

                $insert = $this->mst_ruang_instalasi_model->insert($data);
                if ($insert == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data ruang instalasi berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('tambah ruang instalasi', serialize($date), $this->session->userdata('username'),
                    'master ruang instalasi', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
            }

            /*  UPDATE SECTION */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {

            $id = $_POST['kode'];
            $cek_before_update = $this->mst_ruang_instalasi_model->check_before_update($igizi, $id);

            if(!empty($cek_before_update)) {
                $this->session->set_flashdata('error', 'Sudah ada data instalasi gizi yang aktif');
            } else {
                if (!empty($_POST['isAktif'])) {
                    $status = 1;
                } else {
                    $status = 0;
                }

                $data = array(
                    'MRUSI_KODE' => $_POST['kode'],
                    'MRUSI_ISAKTIF' => $status,
                    'MST_KEL_RU_MKELRU_KODE' => $_POST['kelompokruang'],
                    'SET_INS_GZ_SIGIZI_KODE' => $_POST['instalasigizi'],
                    'MRUSI_USERUPDATE' => $this->session->userdata('userid')
                );

                $update = $this->mst_ruang_instalasi_model->update($data, $id);

                if ($update == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data ruang instalasi berhasil diubah');
                } else {
                    $error = getOraError($update);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('ubah ruang instalasi', $_POST['kode'], $this->session->userdata('username'),
                    'master ruang instalasi', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
            }

        }

        redirect('master/mst_ruang_instalasi');
    }


    public function delete()
    {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_ruang_instalasi_model->delete($id);
            if ($delete == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data ruang instalasi berhasil dihapus');
            } else {
                $error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus ruang instalasi', $_POST['kode'], $this->session->userdata('username'),
                'master ruang instalasi', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }


    function get_form_values()
    {
        if (!empty($_POST['id'])) {

            $id = $_POST['id'];

            $ri = $this->mst_ruang_instalasi_model->get_mst_ruang_instalasi_by_id($id);

            foreach ($ri->result() as $row) {
                $re_data = array(
                    'kode' => $row->MRUSI_KODE,
                    'kelompokruang' => $row->MST_KEL_RU_MKELRU_KODE,
                    'instalasigizi' => $row->SET_INS_GZ_SIGIZI_KODE,
                    'isAktif' => $row->MRUSI_ISAKTIF
                );
            }

            echo json_encode($re_data);
        } else {
            redirect('master/mst_ruang_instalasi');
        }
    }


    function search()
    {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $ruang = $this->mst_ruang_instalasi_model->get_mst_ruang_instalasi_by_code($key);
            foreach ($ruang->result() as $row) {
                if ($row->MRUSI_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->MRUSI_KODE . '" class="value">';
                echo '<td>' . $row->MKELRU_NAMA . '</td>';
                echo '<td>' . $row->MKELRU_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
        } else {
            redirect('master/mst_ruang_instalasi');
        }
    }


    public function getShowDropdownInstalasiGizi(){
        $list_ins_gizi = $this->mst_ruang_instalasi_model->get_instalasi_gizi()->result();
        echo json_encode($list_ins_gizi);
    }


    public function getShowDropdownKelompokRuang() {
        $list_kel_ruang = $this->mst_ruang_instalasi_model->get_kelompok_ruang()->result();
        echo json_encode($list_kel_ruang);
    }

}

