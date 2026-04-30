<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_negara extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_negara_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['negara'] = $this->ref_negara_model->get_negara();
        $this->render('referensi/ref_negara', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_negara_model->get_negara_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RNE_KODE,
                    'nama' => $row->RNE_NAMA,
                    'isaktif' => $row->RNE_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_negara');
        }
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
			if (!empty($_POST['isAktif'])) {
				$status = 1;
			} else {
				$status = 0;
			}
            $data = array(
                'RNE_KODE' => $_POST['kode'],
                'RNE_NAMA' => $_POST['nama'],
                'RNE_ISAKTIF' => $status,
				'RNE_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_negara_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data negara berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah negara', serialize($data), $this->session->userdata('username'), 'referensi negara', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
			if (!empty($_POST['isAktif'])) {
				$status = 1;
			} else {
				$status = 0;
			}
            $data = array(
                'RNE_KODE' => $_POST['kode'],
                'RNE_NAMA' => $_POST['nama'],
                'RNE_ISAKTIF' => $status,
				'RNE_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_negara_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data negara berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah negara', $_POST['kode'], $this->session->userdata('username'), 'referensi negara', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_negara');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_negara_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data negara berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus negara', $_POST['id'], $this->session->userdata('username'), 'referensi negara', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $negara = $this->ref_negara_model->get_negara_by_name($key);
			foreach ($negara->result() as $row) {
				if ($row->RNE_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RNE_KODE . '" class="value">';
				echo '<td>' . $row->RNE_KODE . '</td>';
				echo '<td>' . $row->RNE_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_negara');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}