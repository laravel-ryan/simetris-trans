<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_formasi_dr extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/map_formasi_dr_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
		$this->menu['active'] = 3;
        $data['map'] = $this->map_formasi_dr_model->get_map_formasi_dr();
		$data['posisi'] = $this->map_formasi_dr_model->getPosisi();
		$data['dokter'] = $this->map_formasi_dr_model->getDokter();
        $this->render('master/map_formasi_dr', $data, $this->menu);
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
                'MFDR_ID' => $_POST['kode'],
                'REF_FORMASI_TIND_RFTIND_KODE' => $_POST['Posisi'],
                'MST_PEGAWAI_MPG_KODE' => $_POST['Dokter'],
                'MFDR_ISAKTIF' => $status,
				'MFDR_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->map_formasi_dr_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data mapping formasi dokter berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah mapping formasi dokter', serialize($date), $this->session->userdata('username'), 'master mapping formasi dokter', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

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
                'MFDR_ID' => $_POST['kode'],
                'REF_FORMASI_TIND_RFTIND_KODE' => $_POST['Posisi'],
                'MST_PEGAWAI_MPG_KODE' => $_POST['Dokter'],
                'MFDR_ISAKTIF' => $status,
				'MFDR_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->map_formasi_dr_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data mapping formasi dokter berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah mapping formasi dokter', $_POST['kode'], $this->session->userdata('username'), 'master mapping formasi dokter', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/map_formasi_dr');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
			$issukses = '0';
            $id = $_POST['id'];
            $delete = $this->map_formasi_dr_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data mapping formasi dokter berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus mapping formasi dokter', $_POST['kode'], $this->session->userdata('username'), 'master mapping formasi dokter', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $map = $this->map_formasi_dr_model->get_map_formasi_dr_by_id($id);
			foreach ($map->result() as $row) {
                $re_data = array(
					'kode' => $row->MFDR_ID,
					'Posisi' => $row->REF_FORMASI_TIND_RFTIND_KODE,
					'Dokter' => $row->MST_PEGAWAI_MPG_KODE,
					'isAktif' => $row->MFDR_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/map_formasi_dr');
        }
    }

    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $map = $this->map_formasi_dr_model->get_map_formasi_dr_by_name($key);
			foreach ($map->result() as $row) {
                    if ($row->MFDR_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->MFDR_ID . '" class="value">';
                    echo '<td>' . $row->MFDR_ID . '</td>';
					echo '<td>' . $row->RFTIND_NAMA . '</td>';
					echo '<td>' . $row->MPG_NAMA . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
            }
        } else {
            redirect('master/map_formasi_dr');
        }
    }
//
    // end of search section
    /*     * ************************************************************************ */

}
