<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_jenis_jab_fungsional extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_jenis_jab_fungsional_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['jenis_jab_fungsional'] = $this->ref_jenis_jab_fungsional_model->get_jenis_jab_fungsional();
        $this->render('referensi/ref_jenis_jab_fungsional', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_jenis_jab_fungsional_model->get_jenis_jab_fungsional_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RJJABF_KODE,
                    'nama' => $row->RJJABF_NAMA,
                    'isaktif' => $row->RJJABF_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_jenis_jab_fungsional');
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
                'RJJABF_KODE' => $_POST['kode'],
                'RJJABF_NAMA' => $_POST['nama'],
                'RJJABF_ISAKTIF' => $status,
				'RJJABF_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_jenis_jab_fungsional_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Jenis Jab Fungsional berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Jenis Jab Fungsional', serialize($data), $this->session->userdata('username'), 'referensi Jenis Jab Fungsional', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RJJABF_KODE' => $_POST['kode'],
                'RJJABF_NAMA' => $_POST['nama'],
                'RJJABF_ISAKTIF' => $status,
				'RJJABF_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_jenis_jab_fungsional_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Jenis Jab Fungsional berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah Jenis Jab Fungsional', $_POST['kode'], $this->session->userdata('username'), 'referensi Jenis Jab Fungsional', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_jenis_jab_fungsional');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_jenis_jab_fungsional_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Jenis Jab Fungsional berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Jenis Jab Fungsional', $_POST['id'], $this->session->userdata('username'), 'referensi Jenis Jab Fungsional', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $bjenis_jab_fungsional = $this->ref_jenis_jab_fungsional_model->get_jenis_jab_fungsional_by_name($key);
			foreach ($bjenis_jab_fungsional->result() as $row) {
				if ($row->RJJABF_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RJJABF_KODE . '" class="value">';
				echo '<td>' . $row->RJJABF_KODE . '</td>';
				echo '<td>' . $row->RJJABF_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_jenis_jab_fungsional');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}