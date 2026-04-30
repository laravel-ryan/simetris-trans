<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_penyedia_barang extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_penyedia_barang_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['penyedia_barang'] = $this->ref_penyedia_barang_model->get_penyedia_barang();
        $this->render('referensi/ref_penyedia_barang', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_penyedia_barang_model->get_penyedia_barang_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RPBRG_KODE,
                    'nama' => $row->RPBRG_NAMA,
                    'isaktif' => $row->RPBRG_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_penyedia_barang');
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
                'RPBRG_KODE' => $_POST['kode'],
                'RPBRG_NAMA' => $_POST['nama'],
                'RPBRG_ISAKTIF' => $status,
				'RPBRG_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_penyedia_barang_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data penyedia barang berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah penyedia barang', serialize($data), $this->session->userdata('username'), 'referensi penyedia barang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RPBRG_KODE' => $_POST['kode'],
                'RPBRG_NAMA' => $_POST['nama'],
                'RPBRG_ISAKTIF' => $status,
				'RPBRG_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_penyedia_barang_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data penyedia barang berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah penyedia barang', $_POST['kode'], $this->session->userdata('username'), 'referensi penyedia barang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_penyedia_barang');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_penyedia_barang_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data penyedia barang berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus penyedia barang', $_POST['id'], $this->session->userdata('username'), 'referensi penyedia barang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $bpenyedia_barang = $this->ref_penyedia_barang_model->get_penyedia_barang_by_name($key);
			foreach ($bpenyedia_barang->result() as $row) {
				if ($row->RPBRG_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RPBRG_KODE . '" class="value">';
				echo '<td>' . $row->RPBRG_KODE . '</td>';
				echo '<td>' . $row->RPBRG_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_penyedia_barang');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}