<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_syarat_kelengkapan_barang extends MY_Controller {
	 	public function __construct() {
	        parent::__construct();
	        $model = array('menu_model', 'referensi/ref_syarat_kelengkapan_barang_model');
	        $this->load->model($model);
	        $this->menu['top_menu'] = TRUE;
	    }

		public function index() {
	        $this->menu['active'] = 300;
	        $data['data'] = $this->ref_syarat_kelengkapan_barang_model->get_syarat_kelengkapan_barang();
	        $this->log_activity('view syarat kelengkapan barang', '', $this->session->userdata('username'), 'referensi syarat kelengkapan barang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
	        $this->render('referensi/ref_syarat_kelengkapan_barang', $data, $this->menu);
	    }

     	public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RSKB_NAMA' => $_POST['nama'],
                'RSKB_ISAKTIF' => $_POST['isAktif'],
                'RSKB_USERUPDATE' => $this->session->userdata('userid'),
            );

            $insert = $this->ref_syarat_kelengkapan_barang_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data syarat kelengkapan barang berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }

            $this->log_activity('tambah syarat kelengkapan barang', serialize($data), $this->session->userdata('username'), 'referensi syarat kelengkapan barang', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
	        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
	            $issukses = '0';
	            $data = array(
	                'RSKB_KODE' => $_POST['kode'],
	                'RSKB_NAMA' => $_POST['nama'],
	                'RSKB_ISAKTIF' => $_POST['isAktif'],
	                'RSKB_USERUPDATE' => $this->session->userdata('userid'),
	            );
				$id = $_POST['kode'];

	            $update = $this->ref_syarat_kelengkapan_barang_model->update($data, $id);
	            if ($update == '1') {
	                $issukses = '1';
	                $this->session->set_flashdata('success', 'Data syarat kelengkapan barang berhasil diubah');
	            } else {
	                $error = getOraError($update);
	                $this->session->set_flashdata('error', $error);
	            }
	            $this->log_activity('edit syarat kelengkapan barang', $_POST['nama'], $this->session->userdata('username'), 'referensi syarat kelengkapan barang', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
	        }
	        redirect('referensi/ref_syarat_kelengkapan_barang');
	        // end of update section
	        /*         * ************************************************************************ */
	    }

	    	 // delete section
	    	/*     * ************************************************************************ */
	    public function del() {
	        if (!empty($_POST['id'])) {
	            $issukses = '0';
	            $id = $_POST['id'];
	            $del = $this->ref_syarat_kelengkapan_barang_model->delete($id);
	            if ($del == '1') {
	                $issukses = '1';
	                $this->session->set_flashdata('success', 'Data syarat kelengkapan barang berhasil dihapus');
	            } else {
	                $error = getOraError($del);
	                $this->session->set_flashdata('error', $error);
	            }
	            $this->log_activity('hapus syarat kelengkapan barang', $_POST['id'], $this->session->userdata('username'), 'referensi syarat kelengkapan barang', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
	        }
	    }

	    // end of delete section
	    /*     * ************************************************************************ */

	    // search section
    	/*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_syarat_kelengkapan_barang_model->get_syarat_kelengkapan_barang_by_name($key);
		foreach ($data->result() as $row) {
                if ($row->RSKB_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RSKB_KODE . '" class="value">';
                echo '<td>' . $row->RSKB_KODE . '</td>';
                echo '<td>' . $row->RSKB_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
            $this->log_activity('cari syarat kelengkapan barang', $_POST['key'], $this->session->userdata('username'), 'referensi syarat kelengkapan barang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_syarat_kelengkapan_barang');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_syarat_kelengkapan_barang_model->get_syarat_kelengkapan_barang_by_id($id);
            foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RSKB_KODE,
                    'nama' => $row->RSKB_NAMA,
                    'isaktif' => $row->RSKB_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_syarat_kelengkapan_barang');
        }
    }

}

/*
     * file: ref_syarat_kelengkapan_barang.php
     * location: application/controllers/referensi/
     */