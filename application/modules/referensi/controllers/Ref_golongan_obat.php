<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_golongan_obat extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_golongan_obat_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['golongan_obat'] = $this->ref_golongan_obat_model->get_golongan_obat();
        $this->render('referensi/ref_golongan_obat', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_golongan_obat_model->get_golongan_obat_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RGOBT_KODE,
                    'nama' => $row->RGOBT_NAMA,
                    'isaktif' => $row->RGOBT_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_golongan_obat');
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
                'RGOBT_KODE' => $_POST['kode'],
                'RGOBT_NAMA' => $_POST['nama'],
                'RGOBT_ISAKTIF' => $status,
				'RGOBT_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_golongan_obat_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data golongan obat berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah golongan obat', serialize($data), $this->session->userdata('username'), 'referensi golongan obat', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RGOBT_KODE' => $_POST['kode'],
                'RGOBT_NAMA' => $_POST['nama'],
                'RGOBT_ISAKTIF' => $status,
				'RGOBT_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_golongan_obat_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data golongan obat berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah golongan obat', $_POST['kode'], $this->session->userdata('username'), 'referensi golongan obat', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_golongan_obat');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_golongan_obat_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data golongan obat berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus golongan obat', $_POST['id'], $this->session->userdata('username'), 'referensi golongan obat', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $golongan_obat = $this->ref_golongan_obat_model->get_golongan_obat_by_name($key);
			foreach ($golongan_obat->result() as $row) {
				if ($row->RGOBT_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RGOBT_KODE . '" class="value">';
				echo '<td>' . $row->RGOBT_KODE . '</td>';
				echo '<td>' . $row->RGOBT_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_golongan_obat');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}