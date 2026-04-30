<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_instrumen_operasi extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_instrumen_operasi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['instrumen_operasi'] = $this->mst_instrumen_operasi_model->get_instrumen_operasi();
        $this->render('master/mst_instrumen_operasi', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->mst_instrumen_operasi_model->get_instrumen_operasi_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MIOPR_KODE,
                    'nama' => $row->MIOPR_NAMA,
					'nama1' => $row->MIOPR_DESC,
					'nama2' => $row->MIOPR_FUNGSI,
                    'isaktif' => $row->MIOPR_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_instrumen_operasi');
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
                'MIOPR_KODE' => $_POST['kode'],
                'MIOPR_NAMA' => $_POST['nama'],
                'MIOPR_DESC' => $_POST['nama1'],
				'MIOPR_FUNGSI' => $_POST['nama2'],
                'MIOPR_ISAKTIF' => $status,
				'MIOPR_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_instrumen_operasi_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Instrumen Operasi berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Instrumen Operasi', serialize($date), $this->session->userdata('username'), 'master Instrumen Operasi', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'MIOPR_KODE' => $_POST['kode'],
                'MIOPR_NAMA' => $_POST['nama'],
				'MIOPR_DESC' => $_POST['nama1'],
				'MIOPR_FUNGSI' => $_POST['nama2'],
                'MIOPR_ISAKTIF' => $status,
				'MIOPR_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->mst_instrumen_operasi_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Instrumen Operasi berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah Instrumen Operasi', $_POST['kode'], $this->session->userdata('username'), 'master Instrumen Operasi', 'master', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/mst_instrumen_operasi');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_instrumen_operasi_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Instrumen Operasi berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Instrumen Operasi', $_POST['id'], $this->session->userdata('username'), 'master Instrumen Operasi', 'master', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $instrumen_operasi = $this->mst_instrumen_operasi_model->get_instrumen_operasi_by_name($key);
			foreach ($instrumen_operasi->result() as $row) {
				if ($row->MIOPR_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MIOPR_KODE . '" class="value">';
				echo '<td>' . $row->MIOPR_KODE . '</td>';
				echo '<td>' . $row->MIOPR_NAMA . '</td>';
				echo '<td>' . $row->MIOPR_DESC . '</td>';
				echo '<td>' . $row->MIOPR_FUNGSI . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('master/mst_instrumen_operasi');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}