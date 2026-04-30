<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_jns_kartu_nontunai extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_jns_kartu_nontunai_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['jns_kartu'] = $this->ref_jns_kartu_nontunai_model->get_jns_kartu_nontunai();
		/*$data['status'] = $this->ref_cara_keluar_model->get_kode_status_rm();*/
        $this->render('referensi/ref_jns_kartu_nontunai', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_jns_kartu_nontunai_model->get_jns_kartu_nontunai_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->JKN_KODE,
                    'nama' => $row->JKN_NAMA,
					'tipe' => $row->JKN_TIPE,
					'persen' => $row->JKN_PERSEN_CHARGE,
					'isaktif' => $row->JKN_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_jkn_kartu_nontunai');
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
                'JKN_KODE' => $_POST['kode'],
                'JKN_NAMA' => $_POST['nama'],
				'JKN_TIPE' => $_POST['tipe'],
				'JKN_PERSEN_CHARGE' => $_POST['persen'],
				'JKN_ISAKTIF' => $status,
				'JKN_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_jns_kartu_nontunai_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis kartu nontunai berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah jenis kartu nontunai', serialize($data), $this->session->userdata('username'), 'referensi jenis kartu nontunai', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'JKN_KODE' => $_POST['kode'],
                'JKN_NAMA' => $_POST['nama'],
				'JKN_TIPE' => $_POST['tipe'],
				'JKN_PERSEN_CHARGE' => $_POST['persen'],
				'JKN_ISAKTIF' => $status,
				'JKN_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];
            $update = $this->ref_jns_kartu_nontunai_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data jns kartu nontunai berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah jenis kartu nontunai', $_POST['kode'], $this->session->userdata('username'), 'referensi jenis kartu nontunai', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_jns_kartu_nontunai');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_jns_kartu_nontunai_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis kartu nontunai berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus jenis kartu nontunai', $_POST['id'], $this->session->userdata('username'), 'referensi jenis kartu nontunai', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $jns_kartu = $this->ref_jns_kartu_nontunai_model->get_jns_kartu_nontunai_by_name($key);
			foreach ($jns_kartu->result() as $row) {
				if ($row->JKN_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				} 
				echo '<tr id="' . $row->JKN_KODE . '" class="value">';
				echo '<td>' . $row->JKN_KODE . '</td>';
				echo '<td>' . $row->JKN_NAMA . '</td>';
				echo '<td>' . $row->JKN_TIPE . '</td>';			
				echo '<td>' . $row->JKN_PERSEN_CHARGE . '</td>';	
            }
        } 
		else {
            redirect('referensi/ref_jns_kartu_nontunai');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}