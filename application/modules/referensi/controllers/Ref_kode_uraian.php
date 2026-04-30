<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_kode_uraian extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_kode_uraian_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['kode_uraian'] = $this->ref_kode_uraian_model->get_kode_uraian();
        $this->render('referensi/ref_kode_uraian', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_kode_uraian_model->get_kode_uraian_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RKURAI_KODE,
                    'nama' => $row->RKURAI_NAMA,
					'nama1' => $row->RKURAI_DESC,
                    'isaktif' => $row->RKURAI_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_kode_uraian');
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
                'RKURAI_KODE' => $_POST['kode'],
                'RKURAI_NAMA' => $_POST['nama'],
				'RKURAI_DESC' => $_POST['nama1'],
                'RKURAI_ISAKTIF' => $status,
				'RKURAI_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_kode_uraian_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kode uraian berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah kode uraian', serialize($data), $this->session->userdata('username'), 'referensi kode uraian', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RKURAI_KODE' => $_POST['kode'],
                'RKURAI_NAMA' => $_POST['nama'],
				'RKURAI_DESC' => $_POST['nama1'],
                'RKURAI_ISAKTIF' => $status,
				'RKURAI_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_kode_uraian_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kode uraian berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah kode uraian', $_POST['kode'], $this->session->userdata('username'), 'referensi kode uraian', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_kode_uraian');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_kode_uraian_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kode uraian berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus kode uraian', $_POST['id'], $this->session->userdata('username'), 'referensi kode uraian', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $bkode_uraian = $this->ref_kode_uraian_model->get_kode_uraian_by_name($key);
			foreach ($bkode_uraian->result() as $row) {
				if ($row->RKURAI_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RKURAI_KODE . '" class="value">';
				echo '<td>' . $row->RKURAI_KODE . '</td>';
				echo '<td>' . $row->RKURAI_NAMA . '</td>';
				echo '<td>' . $row->RKURAI_DESC . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_kode_uraian');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}