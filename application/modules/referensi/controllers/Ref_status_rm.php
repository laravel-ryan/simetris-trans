<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_status_rm extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_status_rm_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['status_rm'] = $this->ref_status_rm_model->get_status_rm();
		$data['status'] = $this->ref_status_rm_model->get_kode_kategori_status();
        $this->render('referensi/ref_status_rm', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_status_rm_model->get_status_rm_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RSR_KODE,
                    'nama' => $row->RSR_NAMA,
					'rsr_kode' => $row->RSR_RKATS_KODE,
                    'isaktif' => $row->RSR_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_status_rm');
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
                'RSR_KODE' => $_POST['kode'],
                'RSR_NAMA' => $_POST['nama'],
				'RSR_RKATS_KODE' => $_POST['kategoriStatus'],
                'RSR_ISAKTIF' => $status,
				'RSR_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_keadaan_keluar_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data status rm berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah status rm', serialize($data), $this->session->userdata('username'), 'referensi status rm', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RSR_KODE' => $_POST['kode'],
                'RSR_NAMA' => $_POST['nama'],
				'RSR_RKATS_KODE' => $_POST['rsr_kode'],
                'RSR_ISAKTIF' => $status,
				'RSR_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_status_rm_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data status rm berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah status rm', $_POST['kode'], $this->session->userdata('username'), 'referensi status rm', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_status_rm');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_status_rm_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data status rm berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus status rm', $_POST['id'], $this->session->userdata('username'), 'referensi status rm', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $status_rm = $this->ref_status_rm_model->get_status_rm_by_name($key);
			foreach ($status_rm->result() as $row) {
				if ($row->RSR_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RSR_KODE . '" class="value">';
				echo '<td>' . $row->RSR_KODE . '</td>';
				echo '<td>' . $row->RSR_NAMA . '</td>';
				echo '<td>' . $row->RSR_RKATS_KODE . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_status_rm');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}