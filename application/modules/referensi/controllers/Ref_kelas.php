<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_kelas extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_kelas_model');
        $this->load->model($model);
		$this->load->helper('ref_kelas_helper');
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['kelas'] = $this->ref_kelas_model->get_kelas();
        $this->render('referensi/ref_kelas', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_kelas_model->get_kelas_by_id($id);
			foreach ($data->result() as $row) {
				$re_data = array(
					'kode' => $row->RKLS_KODE,
                    'kode' => $row->RKLS_KODE,
                    'nama' => $row->RKLS_NAMA,
                    'tingkat' => $row->RKLS_TINGKAT,
                    'parent' => $row->RKLS_PARENT,
                    'level' => $row->RKLS_LEVEL,
                    'intensif' => $row->RKLS_INTENSIF,
                    'titip' => $row->RKLS_IS_ALLOW_TITIP,
                    'jasa' => $row->RKLS_KELOMPOK_JASA,
                    'isaktif' => $row->RKLS_ISAKTIF,
                );
			}
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_kelas');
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
                'RKLS_KODE' => $_POST['kode'],
                'RKLS_ISAKTIF' => $status,
                'RKLS_NAMA' => $_POST['nama'],
                'RKLS_TINGKAT' => $_POST['tingkat'],
                'RKLS_PARENT' => $_POST['parent'],
                'RKLS_LEVEL' => $_POST['level'],
                'RKLS_INTENSIF' => $status,
                'RKLS_IS_ALLOW_TITIP' => $status,
                'RKLS_KELOMPOK_JASA' => $_POST['jasa'],
				'RKLS_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_kelas_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kelas berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah kelas', serialize($data), $this->session->userdata('username'), 'referensi kelas', 'referensi', $_SERVER['REMOTE_ADDR'], '');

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
                'RKLS_KODE' => $_POST['kode'],
                'RKLS_ISAKTIF' => $status,
                'RKLS_NAMA' => $_POST['nama'],
                'RKLS_TINGKAT' => $_POST['tingkat'],
                'RKLS_PARENT' => $_POST['parent'],
                'RKLS_LEVEL' => $_POST['level'],
                'RKLS_INTENSIF' => $status,
                'RKLS_IS_ALLOW_TITIP' => $status,
                'RKLS_KELOMPOK_JASA' => $_POST['jasa'],
				'RKLS_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_kelas_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kelas berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah kelas', $_POST['kode'], $this->session->userdata('username'), 'referensi kelas', 'referensi', $_SERVER['REMOTE_ADDR'], '');
        }
        redirect('referensi/ref_kelas');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_kelas_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data kelas berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus kelas', $_POST['id'], $this->session->userdata('username'), 'referensi kelas', 'referensi', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $data = $this->ref_kelas_model->get_kelas_by_name($key);
			foreach ($data->result() as $row) {
				if ($row->RKLS_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}

                if ($row->RKLS_INTENSIF == 0) {
                    $intensif = '<span class="label label-important">Non Intensif</span>';
                } else {
                    $intensif = '<span class="label label-success">Intensif</span>';
                }

                if ($row->RKLS_IS_ALLOW_TITIP == 0) {
                    $titip = '<span class="label label-important">Tidak</span>';
                } else {
                    $titip = '<span class="label label-success">Ya</span>';
                }

                if ($row->RKLS_KELOMPOK_JASA == 1) {
                    $jasa = '<span class="label label-important">VIP</span>';
                } else {
                    $jasa = '<span class="label label-success">NON VIP</span>';
                }

				echo '<tr id="' . $row->RKLS_KODE . '" class="value">';
				echo '<td>' . $row->RKLS_KODE . '</td>';
				echo '<td>' . $row->RKLS_NAMA . '</td>';
				echo '<td>' . $row->RKLS_TINGKAT . '</td>';
				echo '<td>' . $row->RKLS_LEVEL . '</td>';
                echo '<td>' . $intensif . '</td>';
                echo '<td>' . $titip . '</td>';
                echo '<td>' . $jasa . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_kelas');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}