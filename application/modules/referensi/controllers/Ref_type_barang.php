<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_type_barang extends MY_Controller {
	 	public function __construct() {
	        parent::__construct();
	        $model = array('menu_model', 'referensi/ref_type_barang_model');
	        $this->load->model($model);
	        $this->menu['top_menu'] = TRUE;
	    }

		public function index() {
	        $this->menu['active'] = 300;
	        $data['data'] = $this->ref_type_barang_model->get_type_barang();
	        $this->log_activity('view type barang', '', $this->session->userdata('username'), 'referensi type barang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
	        $this->render('referensi/ref_type_barang', $data, $this->menu);
	    }

     	public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RTB_NAMA' => $_POST['nama'],
                'RTB_ISAKTIF' => $_POST['isAktif'],
                'RTB_USERUPDATE' => $this->session->userdata('userid'),
            );

            $insert = $this->ref_type_barang_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data type barang berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }

            $this->log_activity('tambah type barang', serialize($data), $this->session->userdata('username'), 'referensi type data', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
	        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
	            $issukses = '0';
	            $data = array(
	                'RTB_KODE' => $_POST['kode'],
	                'RTB_NAMA' => $_POST['nama'],
	                'RTB_ISAKTIF' => $_POST['isAktif'],
	                'RTB_USERUPDATE' => $this->session->userdata('userid'),
	            );
				$id = $_POST['kode'];

	            $update = $this->ref_type_barang_model->update($data, $id);
	            if ($update == '1') {
	                $issukses = '1';
	                $this->session->set_flashdata('success', 'Data type barang berhasil diubah');
	            } else {
	                $error = getOraError($update);
	                $this->session->set_flashdata('error', $error);
	            }
	            $this->log_activity('edit type barang', $_POST['nama'], $this->session->userdata('username'), 'referensi type barang', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
	        }
	        redirect('referensi/ref_type_barang');
	        // end of update section
	        /*         * ************************************************************************ */
	    }

	    	 // delete section
	    	/*     * ************************************************************************ */
	    public function del() {
	        if (!empty($_POST['id'])) {
	            $issukses = '0';
	            $id = $_POST['id'];
	            $del = $this->ref_type_barang_model->delete($id);
	            if ($del == '1') {
	                $issukses = '1';
	                $this->session->set_flashdata('success', 'Data type barang berhasil dihapus');
	            } else {
	                $error = getOraError($del);
	                $this->session->set_flashdata('error', $error);
	            }
	            $this->log_activity('hapus type barang', $_POST['id'], $this->session->userdata('username'), 'referensi type barang', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
	        }
	    }

	    // end of delete section
	    /*     * ************************************************************************ */

	    // search section
    	/*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_type_barang_model->get_type_barang_by_name($key);
		foreach ($data->result() as $row) {
                if ($row->RTB_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RTB_KODE . '" class="value">';
                echo '<td>' . $row->RTB_KODE . '</td>';
                echo '<td>' . $row->RTB_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
            $this->log_activity('cari type barang', $_POST['key'], $this->session->userdata('username'), 'referensi type barang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_type_barang');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_type_barang_model->get_type_barang_by_id($id);
            foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RTB_KODE,
                    'nama' => $row->RTB_NAMA,
                    'isaktif' => $row->RTB_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_type_barang');
        }
    }

}

/*
     * file: ref_type_barang.php
     * location: application/controllers/referensi/
     */