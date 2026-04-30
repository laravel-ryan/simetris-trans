<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_smf extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_smf_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 500;
        $data['data'] = $this->mst_smf_model->get_mst_smf();
        $this->log_activity('view master smf', '', $this->session->userdata('username'), 'master smf', 'master', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('master/mst_smf', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $params = array(
                'MSMF_KODE' => $_POST['kode'],
                'MSMF_NAMA' => $_POST['nama'],
                'MSMF_DESKRIPSI' => !empty($_POST['deskripsi'])? $_POST['deskripsi']:'-',
                'MSMF_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']: '0',
                'MSMF_USERUPDATE' => $this->session->userdata('userid'),
            );
            $insert = $this->mst_smf_model->insert($params);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master SMF berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah master smf', serialize($data), $this->session->userdata('username'), 'master smf', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $params = array(
                'MSMF_KODE' => $_POST['kode'],
                'MSMF_NAMA' => $_POST['nama'],
                'MSMF_DESKRIPSI' => !empty($_POST['deskripsi'])? $_POST['deskripsi']:'-',
                'MSMF_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']: '0',
                'MSMF_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['kode'];
            
            $update = $this->mst_smf_model->update($params, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master SMF berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit master smf', $_POST['nama'], $this->session->userdata('username'), 'master smf', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_smf');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->mst_smf_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master SMF berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete master smf', $_POST['id'], $this->session->userdata('username'), 'master smf', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $this->menu['active'] = 5;
            $smf = $this->mst_smf_model->get_mst_smf_by_name($key);
			foreach ($smf->result() as $row) {
				if ($row->MSMF_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MSMF_KODE . '" class="value">';
				echo '<td>' . $row->MSMF_KODE . '</td>';
				echo '<td>' . $row->MSMF_NAMA . '</td>';
				echo!empty($row->MSMF_DESKRIPSI) ? '<td>' . $row->MSMF_DESKRIPSI . '</td>' : '<td></td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
			}
            $this->log_activity('cari master smf', $_POST['key'], $this->session->userdata('username'), 'master smf', 'master', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('master/mst_smf');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $smf = $this->mst_smf_model->get_mst_smf_by_id($id);
            $deskripsi = ' ';
            foreach ($smf->result() as $row) {
                if (!empty($row->MSMF_DESKRIPSI)) {
                    $deskripsi = $row->MSMF_DESKRIPSI;
                }
                $re_data = array(
                    'kode' => $row->MSMF_KODE,
                    'nama' => $row->MSMF_NAMA,
                    'deskripsi' => $deskripsi,
                    'isaktif' => $row->MSMF_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_smf');
        }
    }

}

/*
     * file: mst_smf.php
     * location: application/controllers/master/
     */