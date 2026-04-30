<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_keadaan_lahir extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_keadaan_lahir_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['keadaan_lahir'] = $this->ref_keadaan_lahir_model->get_keadaan_lahir();
        $this->render('referensi/ref_keadaan_lahir', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_keadaan_lahir_model->get_keadaan_lahir_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RKL_KODE,
                    'nama' => $row->RKL_NAMA,
                    'isaktif' => $row->RKL_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_keadaan_lahir');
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
                'RKL_KODE' => $_POST['kode'],
                'RKL_NAMA' => $_POST['nama'],
                'RKL_ISAKTIF' => $status,
				'RKL_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_keadaan_lahir_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data keadaan lahir berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah keadaan lahir', serialize($data), $this->session->userdata('username'), 'referensi keadaan lahir', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RKL_KODE' => $_POST['kode'],
                'RKL_NAMA' => $_POST['nama'],
                'RKL_ISAKTIF' => $status,
				'RKL_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_keadaan_lahir_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data keadaan lahir berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah keadaan lahir', $_POST['kode'], $this->session->userdata('username'), 'referensi keadaan lahir', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_keadaan_lahir');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_keadaan_lahir_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data keadaan lahir berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus keadaan lahir', $_POST['id'], $this->session->userdata('username'), 'referensi keadaan lahir', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $keadaan_lahir = $this->ref_keadaan_lahir_model->get_keadaan_lahir_by_name($key);
			foreach ($keadaan_lahir->result() as $row) {
				if ($row->RKL_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RKL_KODE . '" class="value">';
				echo '<td>' . $row->RKL_KODE . '</td>';
				echo '<td>' . $row->RKL_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_keadaan_lahir');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}