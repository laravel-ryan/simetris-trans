<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_suku extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_suku_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['suku'] = $this->ref_suku_model->get_suku();
        $this->render('referensi/ref_suku', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $suku = $this->ref_suku_model->get_suku_by_id($id);
			foreach ($suku->result() as $row) {
                $re_data = array(
                    'kode' => $row->RSUKU_KODE,
                    'nama' => $row->RSUKU_NAMA,
                    'isaktif' => $row->RSUKU_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_suku');
        }
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
			$issukses = '0';
			if (!empty($_POST['isAktif'])) {
				$status = 1;
			} else {
				$status = 0;
			}
            $data = array(
                'RSUKU_KODE' => $_POST['kode'],
                'RSUKU_NAMA' => $_POST['nama'],
                'RSUKU_ISAKTIF' => $status,
				'RSUKU_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_suku_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data suku berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah suku', serialize($data), $this->session->userdata('username'), 'referensi suku', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
			$issukses = '0';
			if (!empty($_POST['isAktif'])) {
				$status = 1;
			} else {
				$status = 0;
			}
            $data = array(
                'RSUKU_KODE' => $_POST['kode'],
                'RSUKU_NAMA' => $_POST['nama'],
                'RSUKU_ISAKTIF' => $status,
				'RSUKU_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_suku_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data suku berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah suku', $_POST['kode'], $this->session->userdata('username'), 'referensi suku', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_suku');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_suku_model->delete($id);
			$issukses = '0';
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data suku berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus suku', $_POST['id'], $this->session->userdata('username'), 'referensi suku', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $suku = $this->ref_suku_model->get_suku_by_name($key);
			foreach ($suku->result() as $row) {
				if ($row->RSUKU_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RSUKU_KODE . '" class="value">';
				echo '<td>' . $row->RSUKU_KODE . '</td>';
				echo '<td>' . $row->RSUKU_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_suku');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}