<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_peringatan_barang extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_peringatan_barang_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['peringatan_barang'] = $this->ref_peringatan_barang_model->get_peringatan_barang();
        $data['jenisBarangMedis'] = $this->ref_peringatan_barang_model->get_kode_barang_medis();
		$this->render('referensi/ref_peringatan_barang', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_peringatan_barang_model->get_peringatan_barang_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RPIBRG_KODE,
                    'nama' => $row->RPIBRG_NAMA,
					'jenisBarangMedis' => $row->RPIBRG_RJBRGM_KODE,
                    'isaktif' => $row->RPIBRG_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_peringatan_barang');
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
                'RPIBRG_KODE' => $_POST['kode'],
                'RPIBRG_NAMA' => $_POST['nama'],
                'RPIBRG_RJBRGM_KODE' => $_POST['jenisBarangMedis'],
				'RPIBRG_ISAKTIF' => $status,
				'RPIBRG_USERUPDATE' => $this->session->userdata('userid'),				
            );
			
            $insert = $this->ref_peringatan_barang_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data peringatan barang berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah peringatan barang', serialize($data), $this->session->userdata('username'), 'referensi peringatan barang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RPIBRG_KODE' => $_POST['kode'],
                'RPIBRG_NAMA' => $_POST['nama'],	
                'RPIBRG_RJBRGM_KODE' => $_POST['jenisBarangMedis'],
				'RPIBRG_ISAKTIF' => $status,
				'RPIBRG_USERUPDATE' => $this->session->userdata('userid')				
            );
			$id = $_POST['kode'];

            $update = $this->ref_peringatan_barang_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data peringatan barang berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah peringatan barang', $_POST['kode'], $this->session->userdata('username'), 'referensi peringatan barang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_peringatan_barang');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_peringatan_barang_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data peringatan barang berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus peringatan barang', $_POST['id'], $this->session->userdata('username'), 'referensi peringatan barang', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $data = $this->ref_peringatan_barang_model->get_peringatan_barang_by_name($key);
			foreach ($data->result() as $row) {
				if ($row->RPIBRG_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RPIBRG_KODE . '" class="value">';
				echo '<td>' . $row->RPIBRG_KODE . '</td>';
				echo '<td>' . $row->RPIBRG_NAMA . '</td>';
				echo '<td>' . $row->RJBRGM_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_peringatan_barang');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}