<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_kondisi extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_kondisi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 300;
        $data['kondisi'] = $this->ref_kondisi_model->get_kondisi();
		$data['status'] = $this->ref_kondisi_model->get_kode_status_rm();
		$data['instalasi'] = $this->ref_kondisi_model->get_instalasi();
        $this->log_activity('view kondisi', '', $this->session->userdata('username'), 'referensi kondisi', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_kondisi', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RKON_KODE' => $_POST['kode'],
                'RKON_NAMA' => $_POST['nama'],
                'RKON_ISAKTIF' => $_POST['isAktif'],
				'RKON_RSR_KODE' => $_POST['statusRm'],
                'RKON_USERUPDATE' => $this->session->userdata('userid'),
                'RKON_MINS_KODE' => $_POST['instalasi'],
            );
            $insert = $this->ref_kondisi_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi Kondisi berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah referensi kondisi', serialize($data), $this->session->userdata('username'), 'referensi kondisi', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RKON_KODE' => $_POST['kode'],
                'RKON_NAMA' => $_POST['nama'],
                'RKON_ISAKTIF' => $_POST['isAktif'],
				'RKON_RSR_KODE' => $_POST['statusRm'],				
                'RKON_USERUPDATE' => $this->session->userdata('userid'),
				'RKON_MINS_KODE' => $_POST['instalasi'],
            );
            $id = $_POST['kode'];
            $update = $this->ref_kondisi_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi kondisi berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit referensi kondisi', $_POST['nama'], $this->session->userdata('username'), 'referensi kondisi', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_kondisi');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_kondisi_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi kondisi berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete referensi kondisi', $_POST['id'], $this->session->userdata('username'), 'referensi kondisi', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_kondisi_model->get_kondisi_by_name($key);
			foreach ($data->result() as $row) {
                if ($row->RKON_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RKON_KODE . '" class="value">';
                echo '<td>' . $row->RKON_KODE . '</td>';
                echo '<td>' . $row->RKON_NAMA . '</td>';
				echo '<td>' . $row->RSR_NAMA . '</td>';
				echo '<td>' . $row->MINS_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
            $this->log_activity('cari referensi kondisi', $_POST['key'], $this->session->userdata('username'), 'referensi kondisi', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_kondisi');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_kondisi_model->get_kondisi_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RKON_KODE,
                    'nama' => $row->RKON_NAMA,
					'statusRm' => $row->RKON_RSR_KODE,
					'instalasi' => $row->RKON_MINS_KODE,
                    'isaktif' => $row->RKON_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_kondisi');
        }
    }

}

/*
     * file: ref_kondisi.php
     * location: application/controllers/referensi/
     */