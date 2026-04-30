<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_goldar extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_goldar_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['goldar'] = $this->ref_goldar_model->get_goldar();
        $this->render('referensi/ref_goldar', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_goldar_model->get_goldar_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RGD_KODE,
                    'nama' => $row->RGD_NAMA,
                    'nourut' => $row->RGD_NOURUT,
                    'isaktif' => $row->RGD_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_goldar');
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
                'RGD_KODE' => $_POST['kode'],
                'RGD_NAMA' => $_POST['nama'],
                'RGD_NOURUT' => $_POST['nomorUrut'],
                'RGD_ISAKTIF' => $status,
				'RGD_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_goldar_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data golongan darah berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah golongan darah', serialize($data), $this->session->userdata('username'), 'referensi golongan darah', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RGD_KODE' => $_POST['kode'],
                'RGD_NAMA' => $_POST['nama'],
                'RGD_NOURUT' => $_POST['nomorUrut'],
                'RGD_ISAKTIF' => $status,
				'RGD_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_goldar_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data golongan darah berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah golongan darah', $_POST['kode'], $this->session->userdata('username'), 'referensi golongan darah', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_goldar');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_goldar_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data golongan darah berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus golongan darah', $_POST['id'], $this->session->userdata('username'), 'referensi golongan darah', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $goldar = $this->ref_goldar_model->get_goldar_by_name($key);
			foreach ($goldar->result() as $row) {
				if ($row->RGD_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RGD_KODE . '" class="value">';
				echo '<td>' . $row->RGD_KODE . '</td>';
				echo '<td>' . $row->RGD_NAMA . '</td>';
				echo '<td>' . $row->RGD_NOURUT . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_goldar');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}
