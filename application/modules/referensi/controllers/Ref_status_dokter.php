<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_status_dokter extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_status_dokter_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['status_dokter'] = $this->ref_status_dokter_model->get_status_dokter();
        $this->render('referensi/ref_status_dokter', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_status_dokter_model->get_status_dokter_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RSD_KODE,
                    'nama' => $row->RSD_NAMA,
                    'isaktif' => $row->RSD_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_status_dokter');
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
                'RSD_KODE' => $_POST['kode'],
                'RSD_NAMA' => $_POST['nama'],
                'RSD_ISAKTIF' => $status,
				'RSD_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_status_dokter_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data status dokter berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah status dokter', serialize($data), $this->session->userdata('username'), 'referensi status dokter', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RSD_KODE' => $_POST['kode'],
                'RSD_NAMA' => $_POST['nama'],
                'RSD_ISAKTIF' => $status,
				'RSD_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_status_dokter_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data status dokter berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah status dokter', $_POST['kode'], $this->session->userdata('username'), 'referensi status dokter', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_status_dokter');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_status_dokter_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data status dokter berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus aturan pakai', $_POST['id'], $this->session->userdata('username'), 'referensi status dokter', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $status_dokter = $this->ref_status_dokter_model->get_status_dokter_by_name($key);
			foreach ($status_dokter->result() as $row) {
				if ($row->RSD_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RSD_KODE . '" class="value">';
				echo '<td>' . $row->RSD_KODE . '</td>';
				echo '<td>' . $row->RSD_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_status_dokter');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}