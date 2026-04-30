<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_metode_alat extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_metode_alat_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['metode_alat'] = $this->ref_metode_alat_model->get_metode_alat();
        $this->render('referensi/ref_metode_alat', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_metode_alat_model->get_metode_alat_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RMALAT_KODE,
                    'nama' => $row->RMALAT_NAMA,
                    'isaktif' => $row->RMALAT_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_metode_alat');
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
                'RMALAT_KODE' => $_POST['kode'],
                'RMALAT_NAMA' => $_POST['nama'],
                'RMALAT_ISAKTIF' => $status,
				'RMALAT_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_metode_alat_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Metode Alat berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Metode Alat', serialize($data), $this->session->userdata('username'), 'referensi Metode Alat', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RMALAT_KODE' => $_POST['kode'],
                'RMALAT_NAMA' => $_POST['nama'],
                'RMALAT_ISAKTIF' => $status,
				'RMALAT_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_metode_alat_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Metode Alat berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah Metode Alat', $_POST['kode'], $this->session->userdata('username'), 'referensi Metode Alat', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_metode_alat');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_metode_alat_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Metode Alat berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Metode Alat', $_POST['id'], $this->session->userdata('username'), 'referensi Metode Alat', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $bmetode_alat = $this->ref_metode_alat_model->get_metode_alat_by_name($key);
			foreach ($bmetode_alat->result() as $row) {
				if ($row->RMALAT_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RMALAT_KODE . '" class="value">';
				echo '<td>' . $row->RMALAT_KODE . '</td>';
				echo '<td>' . $row->RMALAT_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_metode_alat');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}