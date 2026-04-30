<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_kondisi_keluar extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/map_kondisi_keluar_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
		$this->menu['active'] = 3;
        $data['map'] = $this->map_kondisi_keluar_model->get_map_kondisi_keluar();
		$data['cara'] = $this->map_kondisi_keluar_model->getCara();
		$data['keadaan'] = $this->map_kondisi_keluar_model->getKeadaan();
        $this->render('master/map_kondisi_keluar', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
		$issukses = '0';
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
			if (!empty($_POST['isAktif'])) {
				$status = 1;
			} else {
				$status = 0;
			}
            $data = array(
                'MKK_ID' => $_POST['kode'],
                'MKK_RCK_KODE' => $_POST['Cara'],
                'MKK_RKK_KODE' => $_POST['Keadaan'],
                'MKK_ISAKTIF' => $status,
				'MKK_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->map_kondisi_keluar_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data maping kondisi keluar berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah maping kondisi keluar', serialize($date), $this->session->userdata('username'), 'master maping kondisi keluar', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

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
                'MKK_ID' => $_POST['kode'],
                'MKK_RCK_KODE' => $_POST['Cara'],
                'MKK_RKK_KODE' => $_POST['Keadaan'],
                'MKK_ISAKTIF' => $status,
				'MKK_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->map_kondisi_keluar_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data maping kondisi keluar berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah maping kondisi keluar', $_POST['kode'], $this->session->userdata('username'), 'master maping kondisi keluar', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/map_kondisi_keluar');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
			$issukses = '0';
            $id = $_POST['id'];
            $delete = $this->map_kondisi_keluar_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data maping kondisi keluar berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus maping kondisi keluar', $_POST['kode'], $this->session->userdata('username'), 'master maping kondisi keluar', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $map = $this->map_kondisi_keluar_model->get_map_kondisi_keluar_by_id($id);
			foreach ($map->result() as $row) {
                $re_data = array(
					'kode' => $row->MKK_ID,
					'Cara' => $row->MKK_RCK_KODE,
					'Keadaan' => $row->MKK_RKK_KODE,
					'isAktif' => $row->MKK_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/map_kondisi_keluar');
        }
    }

    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $map = $this->map_kondisi_keluar_model->get_map_kondisi_keluar_by_name($key);
			foreach ($map->result() as $row) {
                    if ($row->MKK_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->MKK_ID . '" class="value">';
                    echo '<td>' . $row->MKK_ID . '</td>';
					echo '<td>' . $row->RCK_NAMA . '</td>';
					echo '<td>' . $row->RKK_NAMA . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
            }
        } else {
            redirect('master/map_kondisi_keluar');
        }
    }
//
    // end of search section
    /*     * ************************************************************************ */

}
