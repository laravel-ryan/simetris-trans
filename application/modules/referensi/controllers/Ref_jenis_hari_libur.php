<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_jenis_hari_libur extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_jenis_hari_libur_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['hari_libur'] = $this->ref_jenis_hari_libur_model->get_hari_libur();
        $this->render('referensi/ref_jenis_hari_libur', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_jenis_hari_libur_model->get_hari_libur_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RJHL_KODE,
                    'nama' => $row->RJHL_NAMA,
                    'isaktif' => $row->RJHL_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_jenis_hari_libur');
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
                'RJHL_KODE' => $_POST['kode'],
                'RJHL_NAMA' => $_POST['nama'],
                'RJHL_ISAKTIF' => $status,
				'RJHL_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_jenis_hari_libur_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis hari libur berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah jenis hari libur', serialize($data), $this->session->userdata('username'), 'referensi jenis hari libur', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RJHL_KODE' => $_POST['kode'],
                'RJHL_NAMA' => $_POST['nama'],
                'RJHL_ISAKTIF' => $status,
				'RJHL_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_jenis_hari_libur_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis hari libur berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah jenis hari libur', $_POST['kode'], $this->session->userdata('username'), 'referensi jenis hari libur', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_jenis_hari_libur');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_jenis_hari_libur_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis hari libur berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus jenis hari libur', $_POST['id'], $this->session->userdata('username'), 'referensi jenis hari libur', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $hari_libur = $this->ref_jenis_hari_libur_model->get_hari_libur_by_name($key);
			foreach ($hari_libur->result() as $row) {
				if ($row->RJHL_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RJHL_KODE . '" class="value">';
				echo '<td>' . $row->RJHL_KODE . '</td>';
				echo '<td>' . $row->RJHL_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_jenis_hari_libur');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}