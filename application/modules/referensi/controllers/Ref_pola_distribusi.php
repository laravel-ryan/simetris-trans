<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_pola_distribusi extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_pola_distribusi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['pola_distribusi'] = $this->ref_pola_distribusi_model->get_pola_distribusi();
		/*$data['status'] = $this->ref_cara_keluar_model->get_kode_status_rm();*/
        $this->render('referensi/ref_pola_distribusi', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_pola_distribusi_model->get_pola_distribusi_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RPDIST_KODE,
                    'nama' => $row->RPDIST_NAMA,
					'prioritas' => $row->RPDIST_ISPRIORITAS
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_pola_distribusi');
        }
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
			/*if (!empty($_POST['isAktif'])) {
				$status = 1;
			} else {
				$status = 0;
			} */
            $data = array(
                'RPDIST_KODE' => $_POST['kode'],
                'RPDIST_NAMA' => $_POST['nama'],
				'RPDIST_ISPRIORITAS' => $_POST['prioritas'],
				'RPDIST_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_pola_distribusi_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data pola distribusi berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah pola distribusi', serialize($data), $this->session->userdata('username'), 'referensi pola distribusi', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
			/*if (!empty($_POST['isAktif'])) {
				$status = 1;
			} else {
				$status = 0;
			} */
            $data = array(
                 'RPDIST_KODE' => $_POST['kode'],
                'RPDIST_NAMA' => $_POST['nama'],
				'RPDIST_ISPRIORITAS' => $_POST['prioritas'],
				'RPDIST_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];
            $update = $this->ref_pola_distribusi_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data pola distribusi berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah pola distribusi', $_POST['kode'], $this->session->userdata('username'), 'referensi pola distribusi', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_pola_distribusi');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_pola_distribusi_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data pola distribusi berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus pola distribusi', $_POST['id'], $this->session->userdata('username'), 'referensi pola distribusi', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $pola_distribusi = $this->ref_pola_distribusi_model->get_pola_distribusi_by_name($key);
			foreach ($pola_distribusi->result() as $row) {
			/*	if ($row->RCK_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				} */
				echo '<tr id="' . $row->RPDIST_KODE . '" class="value">';
				echo '<td>' . $row->RPDIST_KODE . '</td>';
				echo '<td>' . $row->RPDIST_NAMA . '</td>';
				echo '<td>' . $row->RPDIST_ISPRIORITAS . '</td>';				
				echo '</tr>';
            }
        } 
		else {
            redirect('referensi/ref_pola_distribusi');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}