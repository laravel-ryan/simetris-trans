<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_satuan_barang extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_cara_keluar_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['cara_keluar'] = $this->ref_cara_keluar_model->get_cara_keluar();
		$data['status'] = $this->ref_cara_keluar_model->get_kode_status_rm();
        $this->render('referensi/ref_cara_keluar', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_cara_keluar_model->get_cara_keluar_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RCK_KODE,
                    'nama' => $row->RCK_NAMA,
					'lco' => $row->RCK_STATUS_LCO,
					'rsr_kode' => $row->REF_STATUS_RM_RSR_KODE,
                    'isaktif' => $row->RCK_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_cara_keluar');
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
                'RCK_KODE' => $_POST['kode'],
                'RCK_NAMA' => $_POST['nama'],
				'RCK_STATUS_LCO' => $_POST['lco'],
				'REF_STATUS_RM_RSR_KODE' => $_POST['statusRm'],
                'RCK_ISAKTIF' => $status,
				'RCK_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_cara_keluar_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data cara keluar berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah cara keluar', serialize($data), $this->session->userdata('username'), 'referensi cara keluar', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RCK_KODE' => $_POST['kode'],
                'RCK_NAMA' => $_POST['nama'],
				'RCK_STATUS_LCO' => $_POST['lco'],
				'REF_STATUS_RM_RSR_KODE' => $_POST['statusRm'],
                'RCK_ISAKTIF' => $status,
				'RCK_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];
            $update = $this->ref_cara_keluar_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data cara keluar berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah cara keluar', $_POST['kode'], $this->session->userdata('username'), 'referensi cara keluar', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_cara_keluar');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_cara_keluar_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data cara keluar berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus cara keluar', $_POST['id'], $this->session->userdata('username'), 'referensi cara keluar', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $cara_keluar = $this->ref_cara_keluar_model->get_cara_keluar_by_name($key);
			foreach ($cara_keluar->result() as $row) {
				if ($row->RCK_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RCK_KODE . '" class="value">';
				echo '<td>' . $row->RCK_KODE . '</td>';
				echo '<td>' . $row->RCK_NAMA . '</td>';
				echo '<td>' . $row->RCK_STATUS_LCO . '</td>';
				echo '<td>' . $row->RSR_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_cara_keluar');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}