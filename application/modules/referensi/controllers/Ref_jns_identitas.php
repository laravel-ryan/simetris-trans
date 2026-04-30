<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_jns_identitas extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_jns_identitas_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
		$this->menu['active'] = 3;
        $data['tarif'] = $this->ref_jns_identitas_model->get_identitas();
        $this->render('referensi/ref_jns_identitas', $data, $this->menu);
    }
	
	public function setStatus($val){
		if (!empty($val)) {
			$status = 1;
		} else {
			$status = 0;
		}
		return $status;
	}

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
			$data = array(
                'RJID_KODE' => $_POST['kode'],
                'RJID_NAMA' => $_POST['nama'],
                'RJID_DEFAULTWNI' => $this->setStatus($_POST['defWni']),
                'RJID_DEFAULTWNA' => $this->setStatus($_POST['defWna']),
                'RJID_ISAKTIF' => $this->setStatus($_POST['isAktif']),
				'RJID_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->ref_jns_identitas_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis identitas berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah jenis identitas', serialize($data), $this->session->userdata('username'), 'referensi jenis identitas', 'referensi', $_SERVER['REMOTE_ADDR'], $this->issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
			$data = array(
                'RJID_KODE' => $_POST['kode'],
                'RJID_NAMA' => $_POST['nama'],
                'RJID_DEFAULTWNI' => $this->setStatus($_POST['defWni']),
                'RJID_DEFAULTWNA' => $this->setStatus($_POST['defWna']),
                'RJID_ISAKTIF' => $this->setStatus($_POST['isAktif']),
				'RJID_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];
            
			$update = $this->ref_jns_identitas_model->update($data,$id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis identitas berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah jenis identitas', $_POST['kode'], $this->session->userdata('username'), 'referensi jenis identitas', 'referensi', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
        redirect('referensi/ref_jns_identitas');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
			$issukses = '0';
            $id = $_POST['id'];
            $delete = $this->ref_jns_identitas_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data jenis identitas berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus jenis identitas', $_POST['id'], $this->session->userdata('username'), 'referensi jenis identitas', 'referensi', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_jns_identitas_model->get_identitas_by_id($id);
            foreach ($data->result() as $row) {
                $re_data = array(
					'kode' => $row->RJID_KODE,
					'nama' => $row->RJID_NAMA,
					'defWni' => $row->RJID_DEFAULTWNI,
					'defWna' => $row->RJID_DEFAULTWNA,
					'isAktif' => $row->RJID_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_jns_identitas');
        }
    }

    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_jns_identitas_model->get_identitas_by_name($key);
            foreach ($data->result() as $row) {
				if ($row->RJID_DEFAULTWNI == 0) {
					$defWni = '<span class="label label-important">Tidak</span>';
				} else {
					$defWni = '<span class="label label-success">Ya</span>';
				}
				if ($row->RJID_DEFAULTWNA == 0) {
					$defWna = '<span class="label label-important">Tidak</span>';
				} else {
					$defWna = '<span class="label label-success">Ya</span>';
				}
				if ($row->RJID_ISAKTIF == 0) {
					$isAktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isAktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RJID_KODE . '" class="value">';
				echo '<td>' . $row->RJID_KODE . '</td>';
				echo '<td>' . $row->RJID_NAMA . '</td>';
				echo '<td>' . $defWni . '</td>';
				echo '<td>' . $defWna . '</td>';
				echo '<td>' . $isAktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_jns_identitas');
        }
    }
//
    // end of search section
    /*     * ************************************************************************ */

}
