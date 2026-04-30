<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_det_bank extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_det_bank_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
		$this->menu['active'] = 3;
        $data['map'] = $this->mst_det_bank_model->get_mst_det_bank();
        $this->render('master/mst_det_bank', $data, $this->menu);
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
                'kode' => $_POST['kode'],
                'nama' => $_POST['nama'],
                'singkatan' => $_POST['singkatan'],
                'alamat' => $_POST['alamat'],
                'kota' => $_POST['kota'],
                'kodePos' => $_POST['kodePos'],
                'telp' => $_POST['telp'],
                'fax' => $_POST['fax'],
                'kodeBank' => $_POST['kodeBank'],
                'isAktif' => $status,
				'userUpdate' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_det_bank_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data detail bank berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah detail bank', serialize($date), $this->session->userdata('username'), 'master detail bank', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);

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
                'kode' => $_POST['kode'],
                'nama' => $_POST['nama'],
                'singkatan' => $_POST['singkatan'],
                'alamat' => $_POST['alamat'],
                'kota' => $_POST['kota'],
                'kodePos' => $_POST['kodePos'],
                'telp' => $_POST['telp'],
                'fax' => $_POST['fax'],
                'kodeBank' => $_POST['kodeBank'],
                'isAktif' => $status,
				'userUpdate' => $this->session->userdata('userid')
            );

            $update = $this->mst_det_bank_model->update($data);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data detail bank berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah detail bank', $_POST['kode'], $this->session->userdata('username'), 'master detail bank', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
        redirect('master/mst_det_bank');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_det_bank_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data detail bank berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus detail bank', $_POST['kode'], $this->session->userdata('username'), 'master detail bank', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->mst_det_bank_model->get_mst_det_bank_by_id($id);
            while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
                $re_data = array(
					'kode' => $row['DBA_KODE'],
					'nama' => $row['DBA_NAMA'],
					'singkatan' => $row['DBA_SINGKATAN'],
					'kodeBank' => $row['MST_BANK_MBA_KODE'],
					'alamat' => $row['DBA_ALAMAT'],
					'kota' => $row['DBA_KOTA'],
					'kodePos' => $row['DBA_KODEPOS'],
					'telp' => $row['DBA_TELP'],
					'fax' => $row['DBA_FAX'],
					'isAktif' => $row['DBA_ISAKTIF']
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_det_bank');
        }
    }

    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $data = $this->mst_det_bank_model->get_mst_det_bank_by_name($key);
            while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
				if ($row['DBA_ISAKTIF'] == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row['DBA_KODE'] . '" class="value">';
				echo '<td>' . $row['DBA_KODE'] . '</td>';
				echo '<td>' . $row['DBA_NAMA'] . '</td>';
				echo '<td>' . $row['DBA_SINGKATAN'] . '</td>';
				echo '<td>' . $row['MBA_NAMA'] . '</td>';
				echo '<td>' . $row['DBA_ALAMAT'] . '</td>';
				echo '<td>' . $row['DBA_KOTA'] . '</td>';
				echo '<td>' . $row['DBA_KODEPOS'] . '</td>';
				echo '<td>' . $row['DBA_TELP'] . '</td>';
				echo '<td>' . $row['DBA_FAX'] . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('master/mst_det_bank');
        }
    }
//
    // end of search section
    /*     * ************************************************************************ */

}
