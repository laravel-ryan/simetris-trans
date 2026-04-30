<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_grup_dpho extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_grup_dpho_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 500;
        $data['data'] = $this->mst_grup_dpho_model->get_mst_grup_dpho();
        $this->log_activity('view master grup DPHO', '', $this->session->userdata('username'), 'master grup DPHO', 'master', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('master/mst_grup_dpho', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $params = array(
                'MGDPHO_KODE' => $_POST['kode'],
                'MGDPHO_NAMA' => $_POST['nama'],
/*                'MPKTD_DESKRIPSI' => !empty($_POST['deskripsi'])? $_POST['deskripsi']:'-',*/
                'MGDPHO_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']: '0',
                'MGDPHO_USERUPDATE' => $this->session->userdata('userid'),
            );
            $insert = $this->mst_grup_dpho_model->insert($params);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master grup DPHO berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah master grup DPHO', serialize($date), $this->session->userdata('username'), 'master grup DPHO', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $params = array(
                'MGDPHO_KODE' => $_POST['kode'],
                'MGDPHO_NAMA' => $_POST['nama'],
/*                'MSMF_DESKRIPSI' => !empty($_POST['deskripsi'])? $_POST['deskripsi']:'-',*/
                'MGDPHO_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']: '0',
                'MGDPHO_USERUPDATE' => $this->session->userdata('userid'),
            );
			$id = $_POST['kode'];
            
            $update = $this->mst_grup_dpho_model->update($params, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master grup DPHO berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit master grup DPHO', $_POST['nama'], $this->session->userdata('username'), 'master grup DPHO', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_grup_dpho');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->mst_grup_dpho_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master grup DPHO berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete master grup DPHO', $_POST['id'], $this->session->userdata('username'), 'master grup DPHO', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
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
            $grup_dpho = $this->mst_grup_dpho_model->get_mst_grup_dpho_by_name($key);
			foreach ($grup_dpho->result() as $row) {
				if ($row->MGDPHO_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MGDPHO_KODE . '" class="value">';
				echo '<td>' . $row->MGDPHO_KODE . '</td>';
				echo '<td>' . $row->MGDPHO_NAMA . '</td>';
/*				echo!empty($row->MSMF_DESKRIPSI) ? '<td>' . $row->MSMF_DESKRIPSI . '</td>' : '<td></td>';*/
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
			}
            $this->log_activity('cari master grup DPHO', $_POST['key'], $this->session->userdata('username'), 'master grup DPHO', 'master', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('master/mst_grup_dpho');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $grup_dpho = $this->mst_grup_dpho_model->get_mst_grup_dpho_by_id($id);
//            $deskripsi = ' ';
            foreach ($grup_dpho->result() as $row) {
/*                if (!empty($row->MSMF_DESKRIPSI)) {
                    $deskripsi = $row->MSMF_DESKRIPSI;
                }*/
                 $re_data = array(
                    'kode' => $row->MGDPHO_KODE,
                    'nama' => $row->MGDPHO_NAMA,
/*                    'deskripsi' => $deskripsi,*/
                    'isaktif' => $row->MGDPHO_ISAKTIF
                );
				
             }
             echo json_encode($re_data);
/*        } else {*/
            //redirect('master/mst_paket_dijamin');
			
        }
    }

}  