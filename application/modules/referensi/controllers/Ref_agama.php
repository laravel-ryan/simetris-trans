<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_agama extends MY_Controller {

    function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_agama_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data['agama'] = $this->ref_agama_model->get_agama();
        $this->render('referensi/ref_agama', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
			if (!empty($_POST['isAktif'])) {
				$status = 1;
			} else {
				$status = 0;
			}
			if (!empty($_POST['isDefault'])) {
				$default = 1;
			} else {
				$default = 0;
			}
            $data = array(
                'RAG_KODE' => $_POST['kode'],
                'RAG_NAMA' => $_POST['nama'],
                'RAG_NOURUT' => $_POST['nomorUrut'],
                'RAG_ISAKTIF' => $status,
                'RAG_DEFAULT' => $default,
                'RAG_USERUPDATE' => $this->session->userdata('userid')
            );

            $insert = $this->ref_agama_model->insert($data);

            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data agama berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah agama', serialize($data), $this->session->userdata('username'), 'referensi agama', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
			if (!empty($_POST['isAktif'])) {
				$status = 1;
			} else {
				$status = 0;
			}
			if (!empty($_POST['isDefault'])) {
				$default = 1;
			} else {
				$default = 0;
			}
            $data = array(
                'RAG_NAMA' => $_POST['nama'],
                'RAG_NOURUT' => $_POST['nomorUrut'],
                'RAG_ISAKTIF' => $status,
                'RAG_DEFAULT' => $default,
                'RAG_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->ref_agama_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data agama berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('update agama', $_POST['nama'], $this->session->userdata('username'), 'referensi agama', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_agama');
        // end of update section
        /*         * ************************************************************************ */
    }
    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->ref_agama_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data agama berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete agama', $_POST['id'], $this->session->userdata('username'), 'referensi agama', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        } else {
            redirect('referensi/ref_agama');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $agama = $this->ref_agama_model->get_agama_by_name($key);
			foreach ($agama->result() as $row) {
				if ($row->RAG_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				if ($row->RAG_DEFAULT == 0) {
					$isdefault = '<span class="label label-important">NotDefault</span>';
				} else {
					$isdefault = '<span class="label label-success">Default</span>';
				}
				echo '<tr id="' . $row->RAG_KODE . '" class="value">';
				echo '<td>' . $row->RAG_KODE . '</td>';
				echo '<td>' . $row->RAG_NAMA . '</td>';
				echo '<td>' . $row->RAG_NOURUT . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '<td>' . $isdefault . '</td>';
				echo '</tr>';
			}
            $this->log_activity('search agama', $_POST['key'], $this->session->userdata('username'), 'referensi agama', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_agama');
        }
    }

    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $agama = $this->ref_agama_model->get_agama_by_id($id);
			foreach ($agama->result() as $row) {
                $re_data = array(
                    'kode' => $row->RAG_KODE,
                    'nama' => $row->RAG_NAMA,
                    'nourut' => $row->RAG_NOURUT,
                    'isaktif' => $row->RAG_ISAKTIF,
                    'isdefault' => $row->RAG_DEFAULT
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_agama');
        }
    }
}

/* 
 * file : ref_agama.php
 * location: /application/controllers/referensi
 * 
 */