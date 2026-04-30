<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_printer extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_printer_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['data'] = $this->ref_printer_model->get_printer();
        $this->render('referensi/ref_printer', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->ref_printer_model->get_printer_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->RPRINT_KODE,
                    'nama' => $row->RPRINT_NAMA,
					'ip' => $row->RPRINT_IPADDR,
					'port' => $row->RPRINT_PORT,
					'inventaris' => $row->RPRINT_NOINVENT,
					'jenis' => $row->RPRINT_JNS,
					'deskripsi' => $row->RPRINT_DESC,
					'peruntukan' => $row->RPRINT_PERUNTUKAN,
                    'isaktif' => $row->RPRINT_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_printer');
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
                'RPRINT_KODE' => $_POST['kode'],
                'RPRINT_NAMA' => $_POST['nama'],
				'RPRINT_IPADDR' => $_POST['ip'],
				'RPRINT_PORT' => $_POST['port'],
				'RPRINT_NOINVENT' => $_POST['inventaris'],
				'RPRINT_JNS' => $_POST['jenis'],
				'RPRINT_DESC' => $_POST['deskripsi'],
                'RPRINT_ISAKTIF' => $status,
				'RPRINT_USERUPDATE' => $this->session->userdata('userid'),
				'RPRINT_PERUNTUKAN' => $_POST['peruntukan']
            );
			
            $insert = $this->ref_printer_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data printer berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah printer', serialize($data), $this->session->userdata('username'), 'referensi printer', 'referensi', $_SERVER['REMOTE_ADDR'], '1');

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
                'RPRINT_KODE' => $_POST['kode'],
                'RPRINT_NAMA' => $_POST['nama'],
				'RPRINT_IPADDR' => $_POST['ip'],
				'RPRINT_PORT' => $_POST['port'],
				'RPRINT_NOINVENT' => $_POST['inventaris'],
				'RPRINT_JNS' => $_POST['jenis'],                              
				'RPRINT_DESC' => $_POST['deskripsi'],
                'RPRINT_ISAKTIF' => $status,
				'RPRINT_USERUPDATE' => $this->session->userdata('userid'),
				'RPRINT_PERUNTUKAN' => $_POST['peruntukan']
            );
			$id = $_POST['kode'];

            $update = $this->ref_printer_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data printer berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah printer', $_POST['kode'], $this->session->userdata('username'), 'referensi printer', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('referensi/ref_printer');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->ref_printer_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data printer berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus printer', $_POST['id'], $this->session->userdata('username'), 'referensi printer', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $printer = $this->ref_printer_model->get_printer_by_name($key);
			foreach ($printer->result() as $row) {
				if ($row->RPRINT_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->RPRINT_KODE . '" class="value">';
				echo '<td>' . $row->RPRINT_KODE . '</td>';
				echo '<td>' . $row->RPRINT_NAMA . '</td>';
				echo '<td>' . $row->RPRINT_IPADDR . '</td>';
				echo '<td>' . $row->RPRINT_PORT . '</td>';
				echo '<td>' . $row->RPRINT_NOINVENT . '</td>';
				echo '<td>' . $row->RPRINT_JNS . '</td>';
				echo '<td>' . $row->RPRINT_DESC . '</td>';
				echo '<td></td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('referensi/ref_printer');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}