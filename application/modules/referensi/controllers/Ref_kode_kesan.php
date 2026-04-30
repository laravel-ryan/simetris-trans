<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_kode_kesan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_kode_kesan_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['kode_kesan'] = $this->ref_kode_kesan_model->get_kode_kesan();
        $this->render('referensi/ref_kode_kesan', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_kode_kesan_model->get_kode_kesan_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RKKESAN_KODE,
                    'nama' => $row->RKKESAN_NAMA,
					'nama1' => $row->RKKESAN_DESC,
                    'isaktif' => $row->RKKESAN_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_kode_kesan');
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
                'RKKESAN_KODE' => $_POST['kode'],
                'RKKESAN_NAMA' => $_POST['nama'],
				'RKKESAN_DESC' => $_POST['nama1'],
                'RKKESAN_ISAKTIF' => $status,
				'RKKESAN_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_kode_kesan_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kode kesan berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah kode kesan', serialize($data), $this->session->userdata('username'), 'referensi kode kesan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RKKESAN_KODE' => $_POST['kode'],
                'RKKESAN_NAMA' => $_POST['nama'],
				'RKKESAN_DESC' => $_POST['nama1'],
                'RKKESAN_ISAKTIF' => $status,
				'RKKESAN_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_kode_kesan_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kode kesan berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah kode kesan', $_POST['kode'], $this->session->userdata('username'), 'referensi kode kesan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_kode_kesan');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_kode_kesan_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kode kesan berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus kode kesan', $_POST['id'], $this->session->userdata('username'), 'referensi kode kesan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $bkode_kesan = $this->ref_kode_kesan_model->get_kode_kesan_by_name($key);
			foreach ($bkode_kesan->result() as $row) {
				if ($row->RKKESAN_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RKKESAN_KODE . '" class="value">';
				echo '<td>' . $row->RKKESAN_KODE . '</td>';
				echo '<td>' . $row->RKKESAN_NAMA . '</td>';
				echo '<td>' . $row->RKKESAN_DESC . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_kode_kesan');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}