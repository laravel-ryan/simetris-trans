<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_icd_o extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_icd_o_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['icd_o'] = $this->mst_icd_o_model->get_icd_o();
        $this->render('master/mst_icd_o', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->mst_icd_o_model->get_icd_o_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MICDO_KODE,
                    'nama' => $row->MICDO_NAMA,
					'nama1' => $row->MICDO_DESC,
                    'isaktif' => $row->MICDO_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_icd_o');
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
                'MICDO_KODE' => $_POST['kode'],
                'MICDO_NAMA' => $_POST['nama'],
                'MICDO_DESC' => $_POST['nama1'],				
                'MICDO_ISAKTIF' => $status,
				'MICDO_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_icd_o_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data ICD O berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah ICD O', serialize($date), $this->session->userdata('username'), 'master ICD O', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'MICDO_KODE' => $_POST['kode'],
                'MICDO_NAMA' => $_POST['nama'],
				'MICDO_DESC' => $_POST['nama1'],
                'MICDO_ISAKTIF' => $status,
				'MICDO_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->mst_icd_o_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data ICD O berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah ICD O', $_POST['kode'], $this->session->userdata('username'), 'master ICD O', 'master', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/mst_icd_o');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_icd_o_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data ICD O berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus ICD O', $_POST['id'], $this->session->userdata('username'), 'master ICD O', 'master', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $icd_o = $this->mst_icd_o_model->get_icd_o_by_name($key);
			foreach ($icd_o->result() as $row) {
				if ($row->MICDO_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MICDO_KODE . '" class="value">';
				echo '<td>' . $row->MICDO_KODE . '</td>';
				echo '<td>' . $row->MICDO_NAMA . '</td>';
				echo '<td>' . $row->MICDO_DESC . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('master/mst_icd_o');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}