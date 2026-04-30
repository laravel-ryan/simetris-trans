<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_kode_cetak extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_kode_cetak_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 500;
        $data['data'] = $this->mst_kode_cetak_model->get_mst_kode_cetak();
        $this->log_activity('view master kode cetak', '', $this->session->userdata('username'), 'master kode cetak', 'master', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('master/mst_kode_cetak', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $params = array(
                'MKCTK_KODE' => $_POST['kode'],
                'MKCTK_NAMA_VAR' => $_POST['nama'],
/*                'MPKTD_DESKRIPSI' => !empty($_POST['deskripsi'])? $_POST['deskripsi']:'-',*/
                'MKCTK_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']: '0',
                'MKCTK_USERUPDATE' => $this->session->userdata('userid'),
            );
            $insert = $this->mst_kode_cetak_model->insert($params);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master kode cetak berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah master kode cetak', serialize($data), $this->session->userdata('username'), 'master kode cetak', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $params = array(
                'MKCTK_KODE' => $_POST['kode'],
                'MKCTK_NAMA_VAR' => $_POST['nama'],
/*                'MSMF_DESKRIPSI' => !empty($_POST['deskripsi'])? $_POST['deskripsi']:'-',*/
                'MKCTK_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']: '0',
                'MKCTK_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['kode'];
            
            $update = $this->mst_kode_cetak_model->update($params, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master kode cetak berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit master kode cetak', $_POST['nama'], $this->session->userdata('username'), 'master kode cetak', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_kode_cetak');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->mst_kode_cetak_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master kode cetak berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete master kode cetak', $_POST['id'], $this->session->userdata('username'), 'master kode cetak', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $this->menu['active'] = 5;
            $kode_cetak = $this->mst_kode_cetak_model->get_mst_kode_cetak_by_name($key);
			foreach ($kode_cetak->result() as $row) {
				if ($row->MKCTK_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MKCTK_KODE . '" class="value">';
				echo '<td>' . $row->MKCTK_KODE . '</td>';
				echo '<td>' . $row->MKCTK_NAMA_VAR . '</td>';
/*				echo!empty($row->MSMF_DESKRIPSI) ? '<td>' . $row->MSMF_DESKRIPSI . '</td>' : '<td></td>';*/
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
			}
            $this->log_activity('cari master kode cetak', $_POST['key'], $this->session->userdata('username'), 'master kode cetak', 'master', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('master/mst_kode_cetak');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $kode_cetak = $this->mst_kode_cetak_model->get_mst_kode_cetak_by_id($id);
//            $deskripsi = ' ';
            foreach ($kode_cetak->result() as $row) {
/*                if (!empty($row->MSMF_DESKRIPSI)) {
                    $deskripsi = $row->MSMF_DESKRIPSI;
                }*/
                $re_data = array(
                    'kode' => $row->MKCTK_KODE,
                    'nama' => $row->MKCTK_NAMA_VAR,
/*                    'deskripsi' => $deskripsi,*/
                    'isaktif' => $row->MKCTK_ISAKTIF,
                );
            }
            echo json_encode($re_data);
/*        } else {*/
            //redirect('master/mst_paket_dijamin');
        }
    }

}

     