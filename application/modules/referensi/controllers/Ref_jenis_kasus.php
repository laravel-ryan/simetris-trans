<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_kasus extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_jenis_kasus_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['jenis_kasus'] = $this->ref_jenis_kasus_model->get_jenis_kasus();
        $this->render('referensi/ref_jenis_kasus', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_jenis_kasus_model->get_jenis_kasus_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RJKS_KODE,
                    'nama' => $row->RJKS_NAMA,
                    'isaktif' => $row->RJKS_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_jenis_kasus');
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
                'RJKS_KODE' => $_POST['kode'],
                'RJKS_NAMA' => $_POST['nama'],
                'RJKS_ISAKTIF' => $status,
				'RJKS_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_jenis_kasus_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis kasus berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah jenis kasus', serialize($data), $this->session->userdata('username'), 'referensi jenis kasus', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RJKS_KODE' => $_POST['kode'],
                'RJKS_NAMA' => $_POST['nama'],
                'RJKS_ISAKTIF' => $status,
				'RJKS_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_jenis_kasus_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis kasus berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah jenis kasus', $_POST['kode'], $this->session->userdata('username'), 'referensi jenis kasus', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_jenis_kasus');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_jenis_kasus_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis kasus berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus jenis kasus', $_POST['id'], $this->session->userdata('username'), 'referensi jenis kasus', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $jenis_kasus = $this->ref_jenis_kasus_model->get_jenis_kasus_by_name($key);
			foreach ($jenis_kasus->result() as $row) {
				if ($row->RJKS_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RJKS_KODE . '" class="value">';
				echo '<td>' . $row->RJKS_KODE . '</td>';
				echo '<td>' . $row->RJKS_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_jenis_kasus');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}