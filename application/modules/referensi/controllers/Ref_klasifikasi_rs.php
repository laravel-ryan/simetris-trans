<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_klasifikasi_rs extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_klasifikasi_rs_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['klasifikasi_rs'] = $this->ref_klasifikasi_rs_model->get_klasifikasi_rs();
        $this->render('referensi/ref_klasifikasi_rs', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_klasifikasi_rs_model->get_klasifikasi_rs_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RKRS_KODE,
                    'nama' => $row->RKRS_NAMA,
                    'isaktif' => $row->RKRS_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_klasifikasi_rs');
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
                'RKRS_KODE' => $_POST['kode'],
                'RKRS_NAMA' => $_POST['nama'],
                'RKRS_ISAKTIF' => $status,
				'RKRS_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_klasifikasi_rs_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data klasifikasi RS berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah klasifikasi RS', serialize($data), $this->session->userdata('username'), 'referensi klasifikasi RS', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RKRS_KODE' => $_POST['kode'],
                'RKRS_NAMA' => $_POST['nama'],
                'RKRS_ISAKTIF' => $status,
				'RKRS_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_klasifikasi_rs_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data klasifikasi RS berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah klasifikasi RS', $_POST['kode'], $this->session->userdata('username'), 'referensi klasifikasi RS', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_klasifikasi_rs');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_klasifikasi_rs_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data klasifikasi RS berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus klasifikasi RS', $_POST['id'], $this->session->userdata('username'), 'referensi klasifikasi RS', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $bklasifikasi_rs = $this->ref_klasifikasi_rs_model->get_klasifikasi_rs_by_name($key);
			foreach ($bklasifikasi_rs->result() as $row) {
				if ($row->RKRS_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RKRS_KODE . '" class="value">';
				echo '<td>' . $row->RKRS_KODE . '</td>';
				echo '<td>' . $row->RKRS_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_klasifikasi_rs');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}