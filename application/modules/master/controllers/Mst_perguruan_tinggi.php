<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_perguruan_tinggi extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_perguruan_tinggi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['perguruan_tinggi'] = $this->mst_perguruan_tinggi_model->get_perguruan_tinggi();
        $this->render('master/mst_perguruan_tinggi', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->mst_perguruan_tinggi_model->get_perguruan_tinggi_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MPTI_KODE,
                    'nama' => $row->MPTI_NAMA,
                    'isaktif' => $row->MPTI_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_perguruan_tinggi');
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
                'MPTI_KODE' => $_POST['kode'],
                'MPTI_NAMA' => $_POST['nama'],
                'MPTI_ISAKTIF' => $status,
				'MPTI_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_perguruan_tinggi_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Perguruan Tinggi berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Perguruan Tinggi', serialize($data), $this->session->userdata('username'), 'referensi Perguruan Tinggi', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'MPTI_KODE' => $_POST['kode'],
                'MPTI_NAMA' => $_POST['nama'],
                'MPTI_ISAKTIF' => $status,
				'MPTI_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->mst_perguruan_tinggi_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Perguruan Tinggi berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah Perguruan Tinggi', $_POST['kode'], $this->session->userdata('username'), 'master Perguruan Tinggi', 'master', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/mst_perguruan_tinggi');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_perguruan_tinggi_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Perguruan Tinggi berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Perguruan Tinggi', $_POST['id'], $this->session->userdata('username'), 'master Perguruan Tinggi', 'master', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $perguruan_tinggi = $this->mst_perguruan_tinggi_model->get_perguruan_tinggi_by_name($key);
			foreach ($perguruan_tinggi->result() as $row) {
				if ($row->MPTI_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MPTI_KODE . '" class="value">';
				echo '<td>' . $row->MPTI_KODE . '</td>';
				echo '<td>' . $row->MPTI_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('master/mst_perguruan_tinggi');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}