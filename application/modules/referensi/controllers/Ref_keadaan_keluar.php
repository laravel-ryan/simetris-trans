<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_keadaan_keluar extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_keadaan_keluar_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['keadaan_keluar'] = $this->ref_keadaan_keluar_model->get_keadaan_keluar();
		$data['status'] = $this->ref_keadaan_keluar_model->get_kode_status_rm();
        $this->render('referensi/ref_keadaan_keluar', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_keadaan_keluar_model->get_keadaan_keluar_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RKK_KODE,
                    'nama' => $row->RKK_NAMA,
					'rsr_kode' => $row->RKK_RSR_KODE,
                    'isaktif' => $row->RKK_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_keadaan_keluar');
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
                'RKK_KODE' => $_POST['kode'],
                'RKK_NAMA' => $_POST['nama'],
				'RKK_RSR_KODE' => $_POST['statusRm'],
                'RKK_ISAKTIF' => $status,
				'RKK_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_keadaan_keluar_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data keadaan keluar berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah keadaan keluar', serialize($data), $this->session->userdata('username'), 'referensi keadaan keluar', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RKK_KODE' => $_POST['kode'],
                'RKK_NAMA' => $_POST['nama'],
				'RKK_RSR_KODE' => $_POST['rsr_kode'],
                'RKK_ISAKTIF' => $status,
				'RKK_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_keadaan_keluar_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data keadaan keluar berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah keadaan keluar', $_POST['kode'], $this->session->userdata('username'), 'referensi keadaan keluar', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_keadaan_keluar');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_keadaan_keluar_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data keadaan keluar berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus keadaan keluar', $_POST['id'], $this->session->userdata('username'), 'referensi keadaan keluar', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $keadaan_keluar = $this->ref_keadaan_keluar_model->get_keadaan_keluar_by_name($key);
			foreach ($keadaan_keluar->result() as $row) {
				if ($row->RKK_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RKK_KODE . '" class="value">';
				echo '<td>' . $row->RKK_KODE . '</td>';
				echo '<td>' . $row->RKK_NAMA . '</td>';
				echo '<td>' . $row->RKK_RSR_KODE . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_keadaan_keluar');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}