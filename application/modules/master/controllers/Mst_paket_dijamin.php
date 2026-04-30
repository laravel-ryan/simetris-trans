<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_paket_dijamin extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_paket_dijamin_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 500;
        $data['data'] = $this->mst_paket_dijamin_model->get_mst_paket_dijamin();
        $this->log_activity('view master paket dijamin', '', $this->session->userdata('username'), 'master paket dijamin', 'master', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('master/mst_paket_dijamin', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $params = array(
                'MPKTD_KODE' => $_POST['kode'],
                'MPKTD_NAMA' => $_POST['nama'],
/*                'MPKTD_DESKRIPSI' => !empty($_POST['deskripsi'])? $_POST['deskripsi']:'-',*/
                'MPKTD_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']: '0',
                'MPKTD_USERUPDATE' => $this->session->userdata('userid'),
            );
            $insert = $this->mst_paket_dijamin_model->insert($params);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master paket dijamin berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah master paket dijamin', serialize($data), $this->session->userdata('username'), 'master paket dijamin', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $params = array(
                'MPKTD_KODE' => $_POST['kode'],
                'MPKTD_NAMA' => $_POST['nama'],
/*                'MSMF_DESKRIPSI' => !empty($_POST['deskripsi'])? $_POST['deskripsi']:'-',*/
                'MPKTD_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']: '0',
                'MPKTD_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['kode'];
            
            $update = $this->mst_paket_dijamin_model->update($params, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master paket dijamin berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit master paket dijamin', $_POST['nama'], $this->session->userdata('username'), 'master paket dijamin', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_paket_dijamin');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->mst_paket_dijamin_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master paket dijamin berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete master paket dijamin', $_POST['id'], $this->session->userdata('username'), 'master paket dijamin', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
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
            $paket_dijamin = $this->mst_paket_dijamin_model->get_mst_paket_dijamin_by_name($key);
			foreach ($paket_dijamin->result() as $row) {
				if ($row->MPKTD_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MPKTD_KODE . '" class="value">';
				echo '<td>' . $row->MPKTD_KODE . '</td>';
				echo '<td>' . $row->MPKTD_NAMA . '</td>';
/*				echo!empty($row->MSMF_DESKRIPSI) ? '<td>' . $row->MSMF_DESKRIPSI . '</td>' : '<td></td>';*/
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
			}
            $this->log_activity('cari master paket dijamin', $_POST['key'], $this->session->userdata('username'), 'master paket dijamin', 'master', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('master/mst_paket_dijamin');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $paket_dijamin = $this->mst_paket_dijamin_model->get_mst_paket_dijamin_by_id($id);
//            $deskripsi = ' ';
            foreach ($paket_dijamin->result() as $row) {
/*                if (!empty($row->MSMF_DESKRIPSI)) {
                    $deskripsi = $row->MSMF_DESKRIPSI;
                }*/
                $re_data = array(
                    'kode' => $row->MPKTD_KODE,
                    'nama' => $row->MPKTD_NAMA,
/*                    'deskripsi' => $deskripsi,*/
                    'isaktif' => $row->MPKTD_ISAKTIF,
                );
            }
            echo json_encode($re_data);
/*        } else {*/
            //redirect('master/mst_paket_dijamin');
        }
    }

}

     