<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_bahasa extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_bahasa_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['bahasa'] = $this->ref_bahasa_model->get_bahasa();
        $this->render('referensi/ref_bahasa', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_bahasa_model->get_bahasa_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RBHS_KODE,
                    'nama' => $row->RBHS_NAMA,
                    'isaktif' => $row->RBHS_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_bahasa');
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
                'RBHS_KODE' => $_POST['kode'],
                'RBHS_NAMA' => $_POST['nama'],
                'RBHS_ISAKTIF' => $status,
				'RBHS_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_bahasa_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data bahasa berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah bahasa', serialize($data), $this->session->userdata('username'), 'referensi bahasa', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RBHS_KODE' => $_POST['kode'],
                'RBHS_NAMA' => $_POST['nama'],
                'RBHS_ISAKTIF' => $status,
				'RBHS_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_bahasa_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data bahasa berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah bahasa', $_POST['kode'], $this->session->userdata('username'), 'referensi bahasa', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_bahasa');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_bahasa_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data bahasa berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus bahasa', $_POST['id'], $this->session->userdata('username'), 'referensi bahasa', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $bahasa = $this->ref_bahasa_model->get_bahasa_by_name($key);
			foreach ($bahasa->result() as $row) {
				if ($row->RBHS_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RBHS_KODE . '" class="value">';
				echo '<td>' . $row->RBHS_KODE . '</td>';
				echo '<td>' . $row->RBHS_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_bahasa');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}