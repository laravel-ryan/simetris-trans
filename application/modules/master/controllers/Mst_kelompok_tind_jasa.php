<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_kelompok_tind_jasa extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_kelompok_tind_jasa_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['kelompok_tind_jasa'] = $this->mst_kelompok_tind_jasa_model->get_kelompok_tind_jasa();
        $this->render('master/mst_kelompok_tind_jasa', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->mst_kelompok_tind_jasa_model->get_kelompok_tind_jasa_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MKTINDJ_KODE,
                    'nama' => $row->MKTINDJ_NAMA,
                    'isaktif' => $row->MKTINDJ_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_kelompok_tind_jasa');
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
                'MKTINDJ_KODE' => $_POST['kode'],
                'MKTINDJ_NAMA' => $_POST['nama'],
                'MKTINDJ_ISAKTIF' => $status,
				'MKTINDJ_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_kelompok_tind_jasa_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Kelompok Tind Jasa berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Kelompok Tind Jasa', serialize($date), $this->session->userdata('username'), 'referensi Kelompok Tind Jasa', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'MKTINDJ_KODE' => $_POST['kode'],
                'MKTINDJ_NAMA' => $_POST['nama'],
                'MKTINDJ_ISAKTIF' => $status,
				'MKTINDJ_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->mst_kelompok_tind_jasa_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Kelompok Tind Jasa berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah Kelompok Tind Jasa', $_POST['kode'], $this->session->userdata('username'), 'master Kelompok Tind Jasa', 'master', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/mst_kelompok_tind_jasa');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_kelompok_tind_jasa_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Kelompok Tind Jasa berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Kelompok Tind Jasa', $_POST['id'], $this->session->userdata('username'), 'master Kelompok Tind Jasa', 'master', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $kelompok_tind_jasa = $this->mst_kelompok_tind_jasa_model->get_kelompok_tind_jasa_by_name($key);
			foreach ($kelompok_tind_jasa->result() as $row) {
				if ($row->MKTINDJ_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MKTINDJ_KODE . '" class="value">';
				echo '<td>' . $row->MKTINDJ_KODE . '</td>';
				echo '<td>' . $row->MKTINDJ_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('master/mst_kelompok_tind_jasa');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}