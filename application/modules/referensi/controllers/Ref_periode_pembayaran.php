<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_periode_pembayaran extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_periode_pembayaran_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['periode_pembayaran'] = $this->ref_periode_pembayaran_model->get_periode_pembayaran();
        $this->render('referensi/ref_periode_pembayaran', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_periode_pembayaran_model->get_periode_pembayaran_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RPPBYR_KODE,
                    'nama' => $row->RPPBYR_NAMA,
                    'isaktif' => $row->RPPBYR_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_periode_pembayaran');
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
                'RPPBYR_KODE' => $_POST['kode'],
                'RPPBYR_NAMA' => $_POST['nama'],
                'RPPBYR_ISAKTIF' => $status,
				'RPPBYR_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_periode_pembayaran_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data periode pembayaran disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah periode pembayaran', serialize($data), $this->session->userdata('username'), 'referensi periode pembayaran', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RPPBYR_KODE' => $_POST['kode'],
                'RPPBYR_NAMA' => $_POST['nama'],
                'RPPBYR_ISAKTIF' => $status,
				'RPPBYR_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_periode_pembayaran_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data periode pembayaran berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah periode pembayaran', $_POST['kode'], $this->session->userdata('username'), 'referensi jenis periode pembayaran', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_periode_pembayaran');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_periode_pembayaran_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data periode pembayaran berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus periode pembayaran', $_POST['id'], $this->session->userdata('username'), 'referensi periode pembayaran', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $periode_pembayaran = $this->ref_periode_pembayaran_model->get_periode_pembayaran_by_name($key);
			foreach ($periode_pembayaran->result() as $row) {
				if ($row->RPPBYR_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RPPBYR_KODE . '" class="value">';
				echo '<td>' . $row->RPPBYR_KODE . '</td>';
				echo '<td>' . $row->RPPBYR_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_periode_pembayaran');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}