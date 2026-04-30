<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_status_pasien_inos extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_status_pasien_inos_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['status_pasien_inos'] = $this->ref_status_pasien_inos_model->get_status_pasien_inos();
        $this->render('referensi/ref_status_pasien_inos', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_status_pasien_inos_model->get_status_pasien_inos_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RSPI_KODE,
                    'nama' => $row->RSPI_NAMA,
                    'isaktif' => $row->RSPI_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_status_pasien_inos');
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
                'RSPI_KODE' => $_POST['kode'],
                'RSPI_NAMA' => $_POST['nama'],
                'RSPI_ISAKTIF' => $status,
				'RSPI_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_status_pasien_inos_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data status pasien inos berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah status pasien inos', serialize($data), $this->session->userdata('username'), 'referensi status pasien inos', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RSPI_KODE' => $_POST['kode'],
                'RSPI_NAMA' => $_POST['nama'],
                'RSPI_ISAKTIF' => $status,
				'RSPI_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_status_pasien_inos_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data status pasien inos berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah status pasien inos', $_POST['kode'], $this->session->userdata('username'), 'referensi status pasien inos', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_status_pasien_inos');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_status_pasien_inos_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data status pasien inos berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus status pasien inos', $_POST['id'], $this->session->userdata('username'), 'referensi status pasien inos', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $bstatus_pasien_inos = $this->ref_status_pasien_inos_model->get_status_pasien_inos_by_name($key);
			foreach ($bstatus_pasien_inos->result() as $row) {
				if ($row->RSPI_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RSPI_KODE . '" class="value">';
				echo '<td>' . $row->RSPI_KODE . '</td>';
				echo '<td>' . $row->RSPI_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_status_pasien_inos');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}