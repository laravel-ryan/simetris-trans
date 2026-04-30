<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_klasifikasi_kegiatan_unit_rs extends MY_Controller {
	 	public function __construct() {
	        parent::__construct();
	        $model = array('menu_model', 'referensi/ref_klasifikasi_kegiatan_unit_rs_model');
	        $this->load->model($model);
	        $this->menu['top_menu'] = TRUE;
	    }

		public function index() {
	        $this->menu['active'] = 300;
	        $data['data'] = $this->ref_klasifikasi_kegiatan_unit_rs_model->get_klasifikasi_kegiatan_unit_rs();
	        $this->log_activity('view klasifikasi kegiatan unit rs', '', $this->session->userdata('username'), 'referensi klasifikasi kegiatan unit rs', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
	        $this->render('referensi/ref_klasifikasi_kegiatan_unit_rs', $data, $this->menu);
	    }

     	public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RKKURS_KODE' => $_POST['kode'],
                'RKKURS_NAMA' => $_POST['nama'],
                'RKKURS_ISAKTIF' => $_POST['isAktif'],
                'RKKURS_USERUPDATE' => $this->session->userdata('userid'),
            );

            $insert = $this->ref_klasifikasi_kegiatan_unit_rs_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data klasifikasi kegiatan unit rs disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }

            $this->log_activity('tambah klasifikasi kegiatan unit rs', serialize($data), $this->session->userdata('username'), 'referensi klasifikasi kegiatan unit rs', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
	        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
	            $issukses = '0';
	            $data = array(
	                'RKKURS_KODE' => $_POST['kode'],
	                'RKKURS_NAMA' => $_POST['nama'],
	                'RKKURS_ISAKTIF' => $_POST['isAktif'],
	                'RKKURS_USERUPDATE' => $this->session->userdata('userid'),
	            );
				$id = $_POST['kode'];

	            $update = $this->ref_klasifikasi_kegiatan_unit_rs_model->update($data, $id);
	            if ($update == '1') {
	                $issukses = '1';
	                $this->session->set_flashdata('success', 'Data klasifikasi kegiatan unit rs diubah');
	            } else {
	                $error = getOraError($update);
	                $this->session->set_flashdata('error', $error);
	            }
	            $this->log_activity('edit klasifikasi kegiatan unit rs', $_POST['nama'], $this->session->userdata('username'), 'referensi klasifikasi kegiatan unit rs', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
	        }
	        redirect('referensi/ref_klasifikasi_kegiatan_unit_rs');
	        // end of update section
	        /*         * ************************************************************************ */
	    }

	    	 // delete section
	    	/*     * ************************************************************************ */
	    public function del() {
	        if (!empty($_POST['id'])) {
	            $issukses = '0';
	            $id = $_POST['id'];
	            $del = $this->ref_klasifikasi_kegiatan_unit_rs_model->delete($id);
	            if ($del == '1') {
	                $issukses = '1';
	                $this->session->set_flashdata('success', 'Data klasifikasi kegiatan unit rs berhasil dihapus');
	            } else {
	                $error = getOraError($del);
	                $this->session->set_flashdata('error', $error);
	            }
	            $this->log_activity('hapus klasifikasi kegiatan unit rs', $_POST['id'], $this->session->userdata('username'), 'referensi klasifikasi kegiatan unit rs', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
	        }
	    }

	    // end of delete section
	    /*     * ************************************************************************ */

	    // search section
    	/*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_klasifikasi_kegiatan_unit_rs_model->get_klasifikasi_kegiatan_unit_rs_by_name($key);
		foreach ($data->result() as $row) {
                if ($row->RKKURS_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RKKURS_KODE . '" class="value">';
                echo '<td>' . $row->RKKURS_KODE . '</td>';
                echo '<td>' . $row->RKKURS_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
            $this->log_activity('cari klasifikasi kegiatan unit rs', $_POST['key'], $this->session->userdata('username'), 'referensi klasifikasi kegiatan unit rs', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_klasifikasi_kegiatan_unit_rs');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_klasifikasi_kegiatan_unit_rs_model->get_klasifikasi_kegiatan_unit_rs_by_id($id);
            foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RKKURS_KODE,
                    'nama' => $row->RKKURS_NAMA,
                    'isaktif' => $row->RKKURS_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_klasifikasi_kegiatan_unit_rs');
        }
    }

}

/*
     * file: ref_type_barang.php
     * location: application/controllers/referensi/
     */