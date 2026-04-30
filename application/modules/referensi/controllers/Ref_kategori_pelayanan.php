<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_kategori_pelayanan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_kategori_pelayanan_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['kategori_pelayanan'] = $this->ref_kategori_pelayanan_model->get_kategori_pelayanan();
        $this->render('referensi/ref_kategori_pelayanan', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_kategori_pelayanan_model->get_kategori_pelayanan_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RKPL_KODE,
                    'nama' => $row->RKPL_NAMA,
                    'isaktif' => $row->RPKL_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_kategori_pelayanan');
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
                'RKPL_KODE' => $_POST['kode'],
                'RKPL_NAMA' => $_POST['nama'],
                'RPKL_ISAKTIF' => $status,
            );
			
            $insert = $this->ref_kategori_pelayanan_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kategori pelayanan berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah kategori pelayanan', serialize($data), $this->session->userdata('username'), 'referensi kategori pelayanan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RKPL_KODE' => $_POST['kode'],
                'RKPL_NAMA' => $_POST['nama'],
                'RPKL_ISAKTIF' => $status,
            );
			$id = $_POST['kode'];

            $update = $this->ref_kategori_pelayanan_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kategori pelayanan berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah kategori pelayanan', $_POST['kode'], $this->session->userdata('username'), 'referensi kategori pelayanan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_kategori_pelayanan');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_kategori_pelayanan_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data katgeori pelayanan berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus katgeori pelayanan', $_POST['id'], $this->session->userdata('username'), 'referensi kategori pelayanan', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $bkatgeori_pelayanan = $this->ref_kategori_pelayanan_model->get_kategori_pelayanan_by_name($key);
			foreach ($bkategoi_pelayanan->result() as $row) {
				if ($row->RPKL_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RKPL_KODE . '" class="value">';
				echo '<td>' . $row->RKPL_KODE . '</td>';
				echo '<td>' . $row->RKPL_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_kategori_pelayanan');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}