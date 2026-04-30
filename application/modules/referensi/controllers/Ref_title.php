<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_title extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_title_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['title'] = $this->ref_title_model->get_title();
        $this->render('referensi/ref_title', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_title_model->get_title_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RTTL_KODE,
                    'nama' => $row->RTTL_NAMA,
                    'isaktif' => $row->RTTL_ISAKTIF,
					'gender' => $row->RTTL_GENDER
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_title');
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
                'RTTL_KODE' => $_POST['kode'],
                'RTTL_NAMA' => $_POST['nama'],
                'RTTL_ISAKTIF' => $status,
				'RTTL_USERUPDATE' => $this->session->userdata('userid'),
				'RTTL_GENDER' => $_POST['gender']
            );
			
            $insert = $this->ref_title_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data title berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah title', serialize($data), $this->session->userdata('username'), 'referensi title', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RTTL_KODE' => $_POST['kode'],
                'RTTL_NAMA' => $_POST['nama'],
                'RTTL_ISAKTIF' => $status,
				'RTTL_USERUPDATE' => $this->session->userdata('userid'),
				'RTTL_GENDER' => $_POST['gender']
            );
			$id = $_POST['kode'];

            $update = $this->ref_title_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data title berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah title', $_POST['kode'], $this->session->userdata('username'), 'referensi title', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_title');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_title_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data title berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus title', $_POST['id'], $this->session->userdata('username'), 'referensi title', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $btitle = $this->ref_title_model->get_title_by_name($key);
			foreach ($btitle->result() as $row) {
				if ($row->RTTL_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RTTL_KODE . '" class="value">';
				echo '<td>' . $row->RTTL_KODE . '</td>';
				echo '<td>' . $row->RTTL_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_title');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}