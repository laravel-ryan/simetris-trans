<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_golongan_pegawai extends MY_Controller {

    function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_golongan_pegawai_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data['golongan_pegawai'] = $this->ref_golongan_pegawai_model->get_golongan_pegawai();
        $this->render('referensi/ref_golongan_pegawai', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RGPG_KODE' => $_POST['kode'],
                'RGPG_NAMA' => $_POST['nama'],
                'RGPG_GAJI_POKOK' => $_POST['gajiPokok'],
                'RGPG_ISAKTIF' => $_POST['isAktif'],
                'RGPG_LEVEL' => $_POST['level'],
                'RGPG_PARENT' => $_POST['parent'],
                'RGPG_USERUPDATE' => $this->session->userdata('userid')
            );

            $insert = $this->ref_golongan_pegawai_model->insert($data);

            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data Golongan Pegawai berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Golongan Pegawai', serialize($data), $this->session->userdata('username'), 'referensi Golongan Pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RGPG_NAMA' => $_POST['nama'],
                'RGPG_GAJI_POKOK' => $_POST['gajiPokok'],
                'RGPG_ISAKTIF' => $_POST['isAktif'],
                'RGPG_LEVEL' => $_POST['level'],
                'RGPG_PARENT' => $_POST['parent'],
                'RGPG_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_golongan_pegawai_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data Golongan Pegawai berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('update Golongan Pegawai', $_POST['nama'], $this->session->userdata('username'), 'referensi Golongan Pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_golongan_pegawai');
        // end of update section
        /*         * ************************************************************************ */
    }
    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_golongan_pegawai_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data Golongan Pegawai berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete Golongan Pegawai', $_POST['id'], $this->session->userdata('username'), 'referensi Golongan Pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        } else {
            redirect('referensi/ref_golongan_pegawai');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $golongan_pegawai = $this->ref_golongan_pegawai_model->get_golongan_pegawai_by_name($key);
			foreach ($golongan_pegawai->result() as $row) {
				if ($row->RGPG_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RGPG_KODE . '" class="value">';
				echo '<td>' . $row->RGPG_KODE . '</td>';
				echo '<td>' . $row->RGPG_NAMA . '</td>';
				echo '<td>' . $row->RGPG_GAJI_POKOK . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '<td>' . $row->RGPG_LEVEL . '</td>';
				echo '<td>' . $row->RGPG_PARENT . '</td>';
				echo '</tr>';
			}
            $this->log_activity('search Golongan Pegawai', $_POST['key'], $this->session->userdata('username'), 'referensi Golongan Pegawai', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_golongan_pegawai');
        }
    }

    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $golongan_pegawai = $this->ref_golongan_pegawai_model->get_golongan_pegawai_by_id($id);
			foreach ($golongan_pegawai->result() as $row) {
                $re_data = array(
                    'kode' => $row->RGPG_KODE,
                    'nama' => $row->RGPG_NAMA,
                    'gajiPokok' => $row->RGPG_GAJI_POKOK,
                    'isaktif' => $row->RGPG_ISAKTIF,
                    'level' => $row->RGPG_LEVEL,
                    'parent' => $row->RGPG_PARENT
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_golongan_pegawai');
        }
    }
}

/* 
 * file : ref_golongan_pegawai.php
 * location: /application/controllers/referensi
 * 
 */