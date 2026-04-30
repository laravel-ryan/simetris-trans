<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_tingkat_gawat extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_tingkat_gawat_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['tingkat_gawat'] = $this->ref_tingkat_gawat_model->get_tingkat_gawat();
        $this->render('referensi/ref_tingkat_gawat', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_tingkat_gawat_model->get_tingkat_gawat_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RTGWT_KODE,
                    'nama' => $row->RTGWT_NAMA,
					'nama1' => $row->RTGWT_RGB,
					'nama2' => $row->RTGWT_SEVERITY,
                    'isaktif' => $row->RTGWT_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_tingkat_gawat');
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
                'RTGWT_KODE' => $_POST['kode'],
                'RTGWT_NAMA' => $_POST['nama'],
				'RTGWT_RGB' => $_POST['nama1'],
                'RTGWT_ISAKTIF' => $status,
				'RTGWT_SEVERITY' => $_POST['nama2'],
				'RTGWT_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_tingkat_gawat_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data tingkat gawat berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah tingkat gawat', serialize($data), $this->session->userdata('username'), 'referensi tingkat gawat', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RTGWT_KODE' => $_POST['kode'],
                'RTGWT_NAMA' => $_POST['nama'],
				'RTGWT_RGB' => $_POST['nama1'],
				'RTGWT_SEVERITY' => $_POST['nama2'],
                'RTGWT_ISAKTIF' => $status,
				'RTGWT_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_tingkat_gawat_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data tingkat gawat berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah tingkat gawat', $_POST['kode'], $this->session->userdata('username'), 'referensi tingkat gawat', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_tingkat_gawat');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_tingkat_gawat_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data tingkat gawat berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus tingkat gawat', $_POST['id'], $this->session->userdata('username'), 'referensi tingkat gawat', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $btingkat_gawat = $this->ref_tingkat_gawat_model->get_tingkat_gawat_by_name($key);
			foreach ($btingkat_gawat->result() as $row) {
				if ($row->RTGWT_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RTGWT_KODE . '" class="value">';
				echo '<td>' . $row->RTGWT_KODE . '</td>';
				echo '<td>' . $row->RTGWT_NAMA . '</td>';
				echo '<td>' . $row->RTGWT_RGB . '</td>';
				echo '<td>' . $row->RTGWT_SEVERITY . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_tingkat_gawat');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}