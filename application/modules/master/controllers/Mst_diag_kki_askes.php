<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_diag_kki_askes extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_diag_kki_askes_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['diag_kki_askes'] = $this->mst_diag_kki_askes_model->get_diag_kki_askes();
        $this->render('master/mst_diag_kki_askes', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->mst_diag_kki_askes_model->get_diag_kki_askes_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MDKKIA_KODE,
                    'nama' => $row->MDKKIA_NAMA,
                    'isaktif' => $row->MDKKIA_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_diag_kki_askes');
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
                'MDKKIA_KODE' => $_POST['kode'],
                'MDKKIA_NAMA' => $_POST['nama'],
                'MDKKIA_ISAKTIF' => $status,
				'MDKKIA_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_diag_kki_askes_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Diag KKI Askes berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Diag KKI Askes', serialize($date), $this->session->userdata('username'), 'referensi Diag KKI Askes', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'MDKKIA_KODE' => $_POST['kode'],
                'MDKKIA_NAMA' => $_POST['nama'],
                'MDKKIA_ISAKTIF' => $status,
				'MDKKIA_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->mst_diag_kki_askes_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Diag KKI Askes berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah Diag KKI Askes', $_POST['kode'], $this->session->userdata('username'), 'master Diag KKI Askes', 'master', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/mst_diag_kki_askes');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_diag_kki_askes_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Diag KKI Askes berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Diag KKI Akses', $_POST['id'], $this->session->userdata('username'), 'master Diag KKI Askes', 'master', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $diag_kki_askes = $this->mst_diag_kki_askes_model->get_diag_kki_askes_by_name($key);
			foreach ($diag_kki_askes->result() as $row) {
				if ($row->MDKKIA_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MDKKIA_KODE . '" class="value">';
				echo '<td>' . $row->MDKKIA_KODE . '</td>';
				echo '<td>' . $row->MDKKIA_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('master/mst_diag_kki_askes');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}