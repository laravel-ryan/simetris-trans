<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_kategori_status extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_kategori_status_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['kategori_status'] = $this->ref_kategori_status_model->get_kategori_status();
        $this->render('referensi/ref_kategori_status', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_kategori_status_model->get_kategori_status_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RKATS_KODE,
                    'nama' => $row->RKATS_NAMA,
                    'isaktif' => $row->RKATS_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_kategori_status');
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
                'RKATS_KODE' => $_POST['kode'],
                'RKATS_NAMA' => $_POST['nama'],
                'RKATS_ISAKTIF' => $status,
				'RKATS_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_kategori_status_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kategori status berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah kategori status', serialize($data), $this->session->userdata('username'), 'referensi kategori status', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RKATS_KODE' => $_POST['kode'],
                'RKATS_NAMA' => $_POST['nama'],
                'RKATS_ISAKTIF' => $status,
				'RKATS_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_kategori_status_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kategori status berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah kategori status', $_POST['kode'], $this->session->userdata('username'), 'referensi kategori status', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_kategori_status');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_kategori_status_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kategori status berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus kategori status', $_POST['id'], $this->session->userdata('username'), 'referensi kategori status', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $bkategori_status = $this->ref_kategori_status_model->get_kategori_status_by_name($key);
			foreach ($bkategori_status->result() as $row) {
				if ($row->RKATS_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RKATS_KODE . '" class="value">';
				echo '<td>' . $row->RKATS_KODE . '</td>';
				echo '<td>' . $row->RKATS_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_kategori_status');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}