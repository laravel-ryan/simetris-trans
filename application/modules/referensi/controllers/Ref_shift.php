<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_shift extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_shift_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['shift'] = $this->ref_shift_model->get_shift();
		$data['jenis_shift'] = $this->ref_shift_model->get_kode_jenis_shift();
        $this->render('referensi/ref_shift', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_shift_model->get_shift_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RSK_KODE,
                    'nama' => $row->RSK_NAMA,
					'rjs_kode' => $row->REF_JNS_SHIFT_RJS_KODE,
					'mulai' => $row->RSK_JAM_MULAI,
					'selesai' => $row->RSK_JAM_SELESAI,
                    'isaktif' => $row->RSK_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_shift');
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
                'RSK_KODE' => $_POST['kode'],
                'RSK_NAMA' => $_POST['nama'],
				'REF_JNS_SHIFT_RJS_KODE' => $_POST['rjs_kode'],
				'RSK_JAM_MULAI' => $_POST['mulai'],
				'RSK_JAM_SELESAI' => $_POST['selesai'],
                'RKK_ISAKTIF' => $status,
				'RKK_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_shift_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data shift berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah shift', serialize($data), $this->session->userdata('username'), 'referensi shift', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RSK_KODE' => $_POST['kode'],
                'RSK_NAMA' => $_POST['nama'],
				'REF_JNS_SHIFT_RJS_KODE' => $_POST['rjs_kode'],
				'RSK_JAM_MULAI' => $_POST['mulai'],
				'RSK_JAM_SELESAI' => $_POST['selesai'],
                'RKK_ISAKTIF' => $status,
				'RKK_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_shift_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data shift berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah shift', $_POST['kode'], $this->session->userdata('username'), 'referensi shift', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_shift');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_shift_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data shift berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus shift', $_POST['id'], $this->session->userdata('username'), 'referensi shift', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $shift = $this->ref_shift_model->get_shift_by_name($key);
			foreach ($shift->result() as $row) {
				if ($row->RSK_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
					echo '<tr id="' . $row->RSK_KODE . '" class="value">';
                    echo '<td>' . $row->RSK_KODE . '</td>';
                    echo '<td>' . $row->RSK_NAMA . '</td>';
					echo '<td>' . $row->REF_JNS_SHIFT_RJS_KODE . '</td>';
					echo '<td>' . $row->RSK_JAM_MULAI . '</td>';
					echo '<td>' . $row->RSK_JAM_SELESAI . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
            }
        } else {
            redirect('referensi/ref_shift');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}