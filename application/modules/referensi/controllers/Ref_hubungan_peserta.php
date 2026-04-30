<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_hubungan_peserta extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_hubungan_peserta_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['hubungan_peserta'] = $this->ref_hubungan_peserta_model->get_hubungan_peserta();
        $this->render('referensi/ref_hubungan_peserta', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_hubungan_peserta_model->get_hubungan_peserta_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RHPST_KODE,
                    'nama' => $row->RHPST_NAMA,
                    'isaktif' => $row->RHPST_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_hubungan_peserta');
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
                'RHPST_KODE' => $_POST['kode'],
                'RHPST_NAMA' => $_POST['nama'],
                'RHPST_ISAKTIF' => $status,
				'RHPST_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_hubungan_peserta_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data hubungan peserta berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah hubungan peserta', serialize($data), $this->session->userdata('username'), 'referensi hubungan peserta', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RHPST_KODE' => $_POST['kode'],
                'RHPST_NAMA' => $_POST['nama'],
                'RHPST_ISAKTIF' => $status,
				'RHPST_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];
            $update = $this->ref_hubungan_peserta_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data hubungan peserta berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah hubungan peserta', $_POST['kode'], $this->session->userdata('username'), 'referensi hubungan peserta', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_hubungan_peserta');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_hubungan_peserta_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data hubungan peserta berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus hubungan peserta', $_POST['id'], $this->session->userdata('username'), 'referensi hubungan peserta', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $hubungan_peserta = $this->ref_hubungan_peserta_model->get_hubungan_peserta_by_name($key);
			foreach ($hubungan_peserta->result() as $row) {
				if ($row->RHPST_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RHPST_KODE . '" class="value">';
				echo '<td>' . $row->RHPST_KODE . '</td>';
				echo '<td>' . $row->RHPST_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_hubungan_peserta');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}