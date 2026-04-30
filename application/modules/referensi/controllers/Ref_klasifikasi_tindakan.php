<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_klasifikasi_tindakan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_klasifikasi_tindakan_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['klasifikasi_tindakan'] = $this->ref_klasifikasi_tindakan_model->get_klasifikasi_tindakan();
        $this->render('referensi/ref_klasifikasi_tindakan', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_klasifikasi_tindakan_model->get_klasifikasi_tindakan_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RKTIND_KODE,
                    'nama' => $row->RKTIND_NAMA,
                    'isaktif' => $row->RKTIND_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_klasifikasi_tindakan');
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
                'RKTIND_KODE' => $_POST['kode'],
                'RKTIND_NAMA' => $_POST['nama'],
                'RKTIND_ISAKTIF' => $status,
				'RKTIND_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_klasifikasi_tindakan_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data klasifikasi tindakan berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah klasifikasi tindakan', serialize($data), $this->session->userdata('username'), 'referensi klasifikasi tindakan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RKTIND_KODE' => $_POST['kode'],
                'RKTIND_NAMA' => $_POST['nama'],
                'RKTIND_ISAKTIF' => $status,
				'RKTIND_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_klasifikasi_tindakan_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data klasifikasi tindakan berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah klasifikasi tindakan', $_POST['kode'], $this->session->userdata('username'), 'referensi klasifikasi tindakan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_klasifikasi_tindakan');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_klasifikasi_tindakan_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data klasifikasi tindakan berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus klasifikasi tindakan', $_POST['id'], $this->session->userdata('username'), 'referensi klasifikasi tindakan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $bklasifikasi_tindakan = $this->ref_klasifikasi_tindakan_model->get_klasifikasi_tindakan_by_name($key);
			foreach ($bklasifikasi_tindakan->result() as $row) {
				if ($row->RKTIND_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RKTIND_KODE . '" class="value">';
				echo '<td>' . $row->RKTIND_KODE . '</td>';
				echo '<td>' . $row->RKTIND_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_klasifikasi_tindakan');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}