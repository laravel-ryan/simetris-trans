<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_kelompok_dijamin extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_kelompok_dijamin_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 500;
        $data['data'] = $this->mst_kelompok_dijamin_model->get_mst_kelompok_dijamin();
        $this->log_activity('view master kelompok dijamin', '', $this->session->userdata('username'), 'master kelompok dijamin', 'master', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('master/mst_kelompok_dijamin', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $params = array(
                'MKELD_KODE' => $_POST['kode'],
                'MKELD_NAMA' => $_POST['nama'],
/*                'MPKTD_DESKRIPSI' => !empty($_POST['deskripsi'])? $_POST['deskripsi']:'-',*/
                'MKELD_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']: '0',
                'MKELD_USERUPDATE' => $this->session->userdata('userid'),
            );
            $insert = $this->mst_kelompok_dijamin_model->insert($params);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master kelompok dijamin berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah master kelompok dijamin', serialize($date), $this->session->userdata('username'), 'master kelompok dijamin', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $params = array(
                'MKELD_KODE' => $_POST['kode'],
                'MKELD_NAMA' => $_POST['nama'],
/*                'MSMF_DESKRIPSI' => !empty($_POST['deskripsi'])? $_POST['deskripsi']:'-',*/
                'MKELD_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']: '0',
                'MKELD_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['kode'];
            
            $update = $this->mst_kelompok_dijamin_model->update($params, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master kelompok dijamin berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit master kelompok dijamin', $_POST['nama'], $this->session->userdata('username'), 'master kelompok dijamin', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_kelompok_dijamin');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->mst_kelompok_dijamin_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master kelompok dijamin berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete master kelompok dijamin', $_POST['id'], $this->session->userdata('username'), 'master kelompok dijamin', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->mst_kelompok_dijamin_model->get_mst_kelompok_dijamin_by_name($key);
			foreach ($data->result() as $row) {
				if ($row->MKELD_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MKELD_KODE . '" class="value">';
				echo '<td>' . $row->MKELD_KODE . '</td>';
				echo '<td>' . $row->MKELD_NAMA . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
			}
            $this->log_activity('cari master kelompok dijamin', $_POST['key'], $this->session->userdata('username'), 'master kelompok dijamin', 'master', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('master/mst_data');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $kelompok_dijamin = $this->mst_kelompok_dijamin_model->get_mst_kelompok_dijamin_by_id($id);
//            $deskripsi = ' ';
            foreach ($kelompok_dijamin->result() as $row) {
/*                if (!empty($row->MSMF_DESKRIPSI)) {
                    $deskripsi = $row->MSMF_DESKRIPSI;
                }*/
                $re_data = array(
                    'kode' => $row->MKELD_KODE,
                    'nama' => $row->MKELD_NAMA,
/*                    'deskripsi' => $deskripsi,*/
                    'isaktif' => $row->MKELD_ISAKTIF,
                );
            }
            echo json_encode($re_data);
/*        } else {*/
            //redirect('master/mst_paket_dijamin');
        }
    }

}

     