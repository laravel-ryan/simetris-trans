<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_kode_kunj_berulang extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_kode_kunj_berulang_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['kunj_berulang'] = $this->ref_kode_kunj_berulang_model->get_kunj_berulang();
        $this->render('referensi/ref_kode_kunj_berulang', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_kode_kunj_berulang_model->get_kunj_berulang_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RKKBER_KODE,
                    'nama' => $row->RKKBER_NAMA,
                    'isaktif' => $row->RKKBER_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_kode_kunj_berulang');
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
                'RKKBER_KODE' => $_POST['kode'],
                'RKKBER_NAMA' => $_POST['nama'],
                'RKKBER_ISAKTIF' => $status,
				'RKKBER_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_kode_kunj_berulang_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kunjungan berulang berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah kunjungan berulang', serialize($data), $this->session->userdata('username'), 'referensi kunjungan berulang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RKKBER_KODE' => $_POST['kode'],
                'RKKBER_NAMA' => $_POST['nama'],
                'RKKBER_ISAKTIF' => $status,
				'RKKBER_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_kode_kunj_berulang_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kunjungan berulang berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah kunjungan berulang', $_POST['kode'], $this->session->userdata('username'), 'referensi kunjungan berulang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_kode_kunj_berulang');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_kode_kunj_berulang_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kunjungan berulang berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus kunjungan berulang', $_POST['id'], $this->session->userdata('username'), 'referensi kunjungan berulang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $kunj_berulang = $this->ref_kode_kunj_berulang_model->get_kunj_berulang_by_name($key);
			foreach ($kunj_berulang->result() as $row) {
				if ($row->RKKBER_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RKKBER_KODE . '" class="value">';
				echo '<td>' . $row->RKKBER_KODE . '</td>';
				echo '<td>' . $row->RKKBER_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_kode_kunj_berulang');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}