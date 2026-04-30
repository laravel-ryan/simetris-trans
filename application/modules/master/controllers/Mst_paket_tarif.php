<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_paket_tarif extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_paket_tarif_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 5;
        $data['kelas'] = $this->mst_paket_tarif_model->get_kelas();
        $data['paket_tarif'] = $this->mst_paket_tarif_model->get_mst_paket_tarif();
        $this->log_activity('view master paket_tarif', '', $this->session->userdata('username'), 'master paket_tarif', 'master', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('master/mst_paket_tarif', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'MPT_KODE' => $_POST['kode'],
                'MPT_NAMA' => $_POST['nama'],
                'MPT_TARIF' => $_POST['tarif'],
                'MPT_ISAKTIF' => !empty($_POST['isAktif']) ? $_POST['isAktif'] : '0',
                'MPT_USERUPDATE' => $this->session->userdata('userid'),
                'REF_KELAS_RKLS_KODE' => $_POST['kelas'],
            );

            $insert = $this->mst_paket_tarif_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master paket tarif berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah master paket tarif', serialize($data), $this->session->userdata('username'), 'master paket_tarif', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'MPT_NAMA' => $_POST['nama'],
                'MPT_TARIF' => $_POST['tarif'],
                'MPT_ISAKTIF' => !empty($_POST['isAktif']) ? $_POST['isAktif'] : '0',
                'MPT_USERUPDATE' => $this->session->userdata('userid'),
                'REF_KELAS_RKLS_KODE' => $_POST['kelas'],
            );
            $id = $_POST['kode'];
            $update = $this->mst_paket_tarif_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master paket tarif berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit master paket_tarif', $_POST['nama'], $this->session->userdata('username'), 'master paket_tarif', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_paket_tarif');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->mst_paket_tarif_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master paket tarif berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete master paket_tarif', $_POST['id'], $this->session->userdata('username'), 'master paket_tarif', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $this->menu['active'] = 5;
            $paket_tarif = $this->mst_paket_tarif_model->get_mst_paket_tarif_by_name($key);
			foreach ($paket_tarif->result() as $row) {
				if ($row->MPT_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MPT_KODE . '" class="value">';
				echo '<td>' . $row->MPT_KODE . '</td>';
				echo '<td>' . $row->MPT_NAMA . '</td>';
				echo '<td>' . $row->MPT_TARIF . '</td>';
				echo '<td>' . $row->RKLS_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
			}
            $this->log_activity('cari master paket_tarif', $_POST['key'], $this->session->userdata('username'), 'master paket_tarif', 'master', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('master/mst_paket_tarif');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $paket_tarif = $this->mst_paket_tarif_model->get_mst_paket_tarif_by_id($id);
            $deskripsi = ' ';
			foreach ($paket_tarif->result() as $row) {
                $re_data = array(
                    'kode' => $row->MPT_KODE,
                    'nama' => $row->MPT_NAMA,
                    'kelas' => $row->REF_KELAS_RKLS_KODE,
                    'tarif' => $row->MPT_TARIF,
                    'isaktif' => $row->MPT_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_paket_tarif');
        }
    }

}

/*
     * file: mst_paket_tarif.php
     * location: application/controllers/master/
     */