<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_kantor_kepolisian extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_kantor_kepolisian_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['kantor_kepolisian'] = $this->mst_kantor_kepolisian_model->get_kantor_kepolisian();
        $this->render('master/mst_kantor_kepolisian', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->mst_kantor_kepolisian_model->get_kantor_kepolisian_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MKPOL_KODE,
                    'nama' => $row->MKPOL_NAMA,
					'nama1' => $row->MKPOL_ALAMAT,
					'nama2' => $row->MKPOL_NOTELP,
                    'isaktif' => $row->MKPOL_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_kantor_kepolisian');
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
                'MKPOL_KODE' => $_POST['kode'],
                'MKPOL_NAMA' => $_POST['nama'],
                'MKPOL_ALAMAT' => $_POST['nama1'],
				'MKPOL_NOTELP' => $_POST['nama2'],
                'MKPOL_ISAKTIF' => $status,
				'MKPOL_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_kantor_kepolisian_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Kantor Kepolisian berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Kantor Kepolisian', serialize($date), $this->session->userdata('username'), 'master Kantor Kepolisian', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'MKPOL_KODE' => $_POST['kode'],
                'MKPOL_NAMA' => $_POST['nama'],
				'MKPOL_ALAMAT' => $_POST['nama1'],
				'MKPOL_NOTELP' => $_POST['nama2'],
                'MKPOL_ISAKTIF' => $status,
				'MKPOL_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->mst_kantor_kepolisian_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Kantor Kepolisian berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah Kantor Kepolisian', $_POST['kode'], $this->session->userdata('username'), 'master Kantor Kepolisian', 'master', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/mst_kantor_kepolisian');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_kantor_kepolisian_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Kantor Kepolisian berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Kantor Kepolisian', $_POST['id'], $this->session->userdata('username'), 'master Kantor Kepolisian', 'master', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $kantor_kepolisian = $this->mst_kantor_kepolisian_model->get_kantor_kepolisian_by_name($key);
			foreach ($kantor_kepolisian->result() as $row) {
				if ($row->MKPOL_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MKPOL_KODE . '" class="value">';
				echo '<td>' . $row->MKPOL_KODE . '</td>';
				echo '<td>' . $row->MKPOL_NAMA . '</td>';
				echo '<td>' . $row->MKPOL_ALAMAT . '</td>';
				echo '<td>' . $row->MKPOL_NOTELP . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('master/mst_kantor_kepolisian');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}