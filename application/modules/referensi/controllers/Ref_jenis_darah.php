<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_jenis_darah extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_jenis_darah_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	  public function index() {
        $this->menu['active'] = 3;
        $data['data'] = $this->ref_jenis_darah_model->get_jenis_darah();
        $this->log_activity('view jenis darah', '', $this->session->userdata('username'), 'referensi jenis darah', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_jenis_darah', $data, $this->menu);
    }

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_jenis_darah_model->get_jenis_darah_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RJDRH_KODE,
                    'nama' => $row->RJDRH_NAMA,
                    'isaktif' => $row->RJDRH_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_jenis_darah');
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
                'RJDRH_KODE' => $_POST['kode'],
                'RJDRH_NAMA' => $_POST['nama'],
                'RJDRH_ISAKTIF' => $status,
				'RJDRH_USERUPDATE' => $this->session->userdata('userid')
            );
			//echo '<pre>';
				//print_r($data);
			//echo '</pre>';
			//exit();
			
            $insert = $this->ref_jenis_darah_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data bahasa berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah jenis darah', serialize($data), $this->session->userdata('username'), 'referensi jenis darah', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RJDRH_KODE' => $_POST['kode'],
                'RJDRH_NAMA' => $_POST['nama'],
                'RJDRH_ISAKTIF' => $status,
				'RJDRH_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_jenis_darah_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis darah berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah jenis darah', $_POST['kode'], $this->session->userdata('username'), 'referensi jenis darah', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_jenis_darah');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_jenis_darah_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data bahasa berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus jenis darah', $_POST['id'], $this->session->userdata('username'), 'referensi jenis darah', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $jenisdarah = $this->ref_jenis_darah_model->get_jenis_darah_by_name($key);
			foreach ($jenisdarah->result() as $row) {
				if ($row->RJDRH_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RJDRH_KODE . '" class="value">';
				echo '<td>' . $row->RJDRH_KODE . '</td>';
				echo '<td>' . $row->RJDRH_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_jenis_darah');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}