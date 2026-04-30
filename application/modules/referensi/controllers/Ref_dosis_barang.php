<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_dosis_barang extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_dosis_barang_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data['data'] = $this->ref_dosis_barang_model->get_dosis_barang();
        $data['jenisBarangMedis'] = $this->ref_dosis_barang_model->get_kode_barang_medis();
		$this->render('referensi/ref_dosis_barang', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RDSBRG_KODE' => $_POST['kode'],
                'RDSBRG_NAMA' => $_POST['nama'],
				'RDSBRG_RJBRGM_KODE' => $_POST['jenisBarangMedis'],
                'RDSBRG_ISAKTIF' => $_POST['isAktif'],
                'RDSBRG_USERUPDATE' => $this->session->userdata('userid'),
            );

            $insert = $this->ref_dosis_barang_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data Dosis Barang berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }

            $this->log_activity('tambah Dosis Barang', serialize($data), $this->session->userdata('username'), 'referensi Dosis Barang', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $data = array(
                'RDSBRG_KODE' => $_POST['kode'],
                'RDSBRG_NAMA' => $_POST['nama'],
				'RDSBRG_RJBRGM_KODE' => $_POST['jenisBarangMedis'],
                'RDSBRG_ISAKTIF' => $_POST['isAktif'],
                'RDSBRG_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['kode'];

            $update = $this->ref_dosis_barang_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data Dosis Barang berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit Dosis Barang', $_POST['nama'], $this->session->userdata('username'), 'referensi Dosis Barang', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_dosis_barang');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_dosis_barang_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data Dosis Barang berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Dosis Barang', $_POST['id'], $this->session->userdata('username'), 'referensi Dosis Barang', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_dosis_barang_model->get_dosis_barang_by_name($key);
		foreach ($data->result() as $row) {
                if ($row->RDSBRG_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RDSBRG_KODE . '" class="value">';
                echo '<td>' . $row->RDSBRG_KODE . '</td>';
                echo '<td>' . $row->RDSBRG_NAMA . '</td>';
				echo '<td>' . $row->RDSBRG_RJBRGM_KODE . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
            $this->log_activity('cari Dosis Barang', $_POST['key'], $this->session->userdata('username'), 'referensi Dosis Barang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_dosis_barang');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_dosis_barang_model->get_dosis_barang_by_id($id);
            foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RDSBRG_KODE,
                    'nama' => $row->RDSBRG_NAMA,
					'jenisBarangMedis' => $row->RDSBRG_RJBRGM_KODE,
                    'isaktif' => $row->RDSBRG_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_dosis_barang');
        }
    }

}

/*
     * file: ref_jenis_pelayanan.php
     * location: application/controllers/referensi/
     */