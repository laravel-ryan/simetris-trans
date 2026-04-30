<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_alat_penunjang extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_alat_penunjang_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
		$this->menu['active'] = 3;
        $data['alat_penunjang'] = $this->mst_alat_penunjang_model->get_mst_alat_penunjang();
        $this->render('master/mst_alat_penunjang', $data, $this->menu);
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
                'MAPEN_KODE' => $_POST['kode'],
                'MAPEN_KODE_LIS' => $_POST['inputLis'],
                'MAPEN_NAMA' => $_POST['inputNama'],
                'MAPEN_TIPE' => $_POST['inputTipe'],
                'MAPEN_SPESIFIKASI' => $_POST['inputSpesifikasi'],
                'MAPEN_INVENT_KODE' => $_POST['inputInvent'],                
                'MAPEN_ISAKTIF' => $status,
				'MAPEN_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_alat_penunjang_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data alat penunjang berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah alat penunjang', serialize($date), $this->session->userdata('username'), 'master alat penunjang', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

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
                'MAPEN_KODE' => $_POST['kode'],
                'MAPEN_KODE_LIS' => $_POST['inputLis'],
                'MAPEN_NAMA' => $_POST['inputNama'],
                'MAPEN_TIPE' => $_POST['inputTipe'],
                'MAPEN_SPESIFIKASI' => $_POST['inputSpesifikasi'],
                'MAPEN_INVENT_KODE' => $_POST['inputInvent'],                
                'MAPEN_ISAKTIF' => $status,
				'MAPEN_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->mst_alat_penunjang_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data alat penunjang berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah alat penunjang', $_POST['kode'], $this->session->userdata('username'), 'master alat penunjang', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_alat_penunjang');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_alat_penunjang_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data alat penunjang berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus alat penunjang', $_POST['kode'], $this->session->userdata('username'), 'master alat penunjang', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $alat_penunjang = $this->mst_alat_penunjang_model->get_mst_alat_penunjang_by_id($id);
			foreach ($alat_penunjang->result() as $row) {
                $re_data = array(
					'kode' => $row->MAPEN_KODE,
					'lis' => $row->MAPEN_KODE_LIS,
					'nama' => $row->MAPEN_NAMA,
					'tipe' => $row->MAPEN_TIPE,
					'spesifikasi' => $row->MAPEN_SPESIFIKASI,
					'invent' => $row->MAPEN_INVENT_KODE,
					'isAktif' => $row->MAPEN_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_alat_penunjang');
        }
    }

    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $alat_penunjang = $this->mst_alat_penunjang_model->get_mst_alat_penunjang_by_name($key);
			foreach ($alat_penunjang->result() as $row) {
				if ($row->MAPEN_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
					echo '<tr id="' . $row->MAPEN_KODE . '" class="value">';
                    echo '<td>' . $row->MAPEN_KODE . '</td>';
					echo '<td>' . $row->MAPEN_KODE_LIS . '</td>';
					echo '<td>' . $row->MAPEN_NAMA . '</td>';
					echo '<td>' . $row->MAPEN_TIPE . '</td>';
					echo '<td>' . $row->MAPEN_SPESIFIKASI . '</td>';
					echo '<td>' . $row->MAPEN_INVENT_KODE . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
            }
        } else {
            redirect('master/mst_alat_penunjang');
        }
    }
//
    // end of search section
    /*     * ************************************************************************ */

}
