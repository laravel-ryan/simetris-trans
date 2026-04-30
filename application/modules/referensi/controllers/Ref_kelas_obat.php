<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_kelas_obat extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_kelas_obat_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['kelas_obat'] = $this->ref_kelas_obat_model->get_kelas_obat();
        $this->render('referensi/ref_kelas_obat', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_kelas_obat_model->get_kelas_obat_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RKOBT_KODE,
                    'nama' => $row->RKOBT_NAMA,
                    'isaktif' => $row->RKOBT_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_kelas_obat');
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
                'RKOBT_KODE' => $_POST['kode'],
                'RKOBT_NAMA' => $_POST['nama'],
                'RKOBT_ISAKTIF' => $status,
				'RKOBT_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_kelas_obat_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kelas obat berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah kelas obat', serialize($data), $this->session->userdata('username'), 'referensi kelas obat', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RKOBT_KODE' => $_POST['kode'],
                'RKOBT_NAMA' => $_POST['nama'],
                'RKOBT_ISAKTIF' => $status,
				'RKOBT_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_kelas_obat_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kelas obat berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah kelas obat', $_POST['kode'], $this->session->userdata('username'), 'referensi kelas obat', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_kelas_obat');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_kelas_obat_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kelas obat berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus kelas obat', $_POST['id'], $this->session->userdata('username'), 'referensi kelas obat', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $bkelas_obat = $this->ref_kelas_obat_model->get_kelas_obat_by_name($key);
			foreach ($bkelas_obat->result() as $row) {
				if ($row->RKOBT_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RKOBT_KODE . '" class="value">';
				echo '<td>' . $row->RKOBT_KODE . '</td>';
				echo '<td>' . $row->RKOBT_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_kelas_obat');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}