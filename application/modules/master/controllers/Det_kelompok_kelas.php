<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class det_kelompok_kelas extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/det_kelompok_kelas_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['standar'] = $this->det_kelompok_kelas_model->get_det_kelompok_kelas();
		$data['bayar'] = $this->det_kelompok_kelas_model->get_kode_cara_bayar();
		$data['kelompok'] = $this->det_kelompok_kelas_model->get_kode_kelompok_dijamin();
		$data['produk'] = $this->det_kelompok_kelas_model->get_kode_produk();
        $this->render('master/det_kelompok_kelas', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->det_kelompok_kelas_model->get_det_kelompok_kelas_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MKTIND_KODE,
                    'CaraBayar' => $row->REF_CR_BYR_RCB_KD,
					'Kelompok' => $row->MST_KEL_DJM_MKELD_KD,
					'Produk' => $row->MST_PRODUK_MPRO_KODE,
					'isAktif' => $row->MKTIND_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/det_kelompok_kelas');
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
                'MKTIND_KODE' => $_POST['kode'],
				'REF_CR_BYR_RCB_KD' => $_POST['CaraBayar'],
				'MST_KEL_DJM_MKELD_KD' => $_POST['Kelompok'],
				'MST_PRODUK_MPRO_KODE' => $_POST['Produk'],
                'MKTIND_ISAKTIF' => $status,
				'MKTIND_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->det_kelompok_kelas_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Master Detail Kelompok Dijamin berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Master Detail Kelompok Dijamin', serialize($date), $this->session->userdata('username'), 'Master Detail Kelompok Dijamin', 'Master', $_SERVER['REMOTE_ADDR'], '1');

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
                'MKTIND_KODE' => $_POST['kode'],
				'REF_CR_BYR_RCB_KD' => $_POST['CaraBayar'],
				'MST_KEL_DJM_MKELD_KD' => $_POST['Kelompok'],
				'MST_PRODUK_MPRO_KODE' => $_POST['Produk'],
                'MKTIND_ISAKTIF' => $status,
				'MKTIND_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->det_kelompok_kelas_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Master Detail Kelompok Dijamin berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah Master Detail Kelompok Dijamin', $_POST['kode'], $this->session->userdata('username'), 'Master Detail Kelompok Dijamin', 'Master', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/det_kelompok_kelas');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->det_kelompok_kelas_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Master Detail Kelompok Dijamin berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Master Detail Kelompok Dijamin', $_POST['id'], $this->session->userdata('username'), 'Master Detail Kelompok Dijamin', 'Master', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $standar = $this->det_kelompok_kelas_model->get_det_kelompok_kelas_by_name($key);
			foreach ($standar->result() as $row) {
                    if ($row->MKTIND_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->MKTIND_KODE . '" class="value">';
                    echo '<td>' . $row->MKTIND_KODE . '</td>';
					echo '<td>' . $row->RCB_NAMA . '</td>';
                    echo '<td>' . $row->MKELD_NAMA . '</td>';
					echo '<td>' . $row->MPRO_NAMA . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
            }
        } else {
            redirect('master/det_kelompok_kelas');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}