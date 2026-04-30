<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ref_pros_masuk extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_pros_masuk_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 300;
        // $params = array(":ptipe" => "all",
            // ":pparam" => '',
            // ":pcursor" => "");
        $data['data'] = $this->ref_pros_masuk_model->view();
        $data['jenisPerujuk'] = $this->ref_pros_masuk_model->jenis_perujuk(); // get all jenis perujuk
        $data['jenisTarif'] = $this->ref_pros_masuk_model->jenis_tarif(); // get all jenis perujuk
		$data['instalasi'] = $this->ref_pros_masuk_model->instalasi();
        $this->log_activity('view status medis', '', $this->session->userdata('username'), 'referensi pros_masuk', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_pros_masuk', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $data = array(
                'RPM_KODE' => $_POST['kode'],
                'RPM_NAMA' => $_POST['nama'],
                'RPM_ISAKTIF' => !empty($_POST['isAktif']) ? $_POST['isAktif'] : '0',
                'RPM_USERUPDATE' => $this->session->userdata('userid'),
                'REF_JENIS_PERUJUK_RJP_KODE' => $_POST['jenisPerujuk'],
                'REF_JENIS_TARIF_RJT_KODE' => $_POST['jenisTarif'],
				'RPM_MINS_KODE' => strlen($_POST['instalasi']>0) ? $_POST['instalasi'] : NULL,
            );
            $insert = $this->ref_pros_masuk_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data prosedur masuk berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah referensi prosedur_masuk', serialize($data), $this->session->userdata('username'), 'referensi prosedur_masuk', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */
            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
			$data = array(
                'RPM_KODE' => $_POST['kode'],
                'RPM_NAMA' => $_POST['nama'],
                'RPM_ISAKTIF' => !empty($_POST['isAktif']) ? $_POST['isAktif'] : '0',
                'RPM_USERUPDATE' => $this->session->userdata('userid'),
                'REF_JENIS_PERUJUK_RJP_KODE' => $_POST['jenisPerujuk'],
                'REF_JENIS_TARIF_RJT_KODE' => $_POST['jenisTarif'],
				'RPM_MINS_KODE' => strlen($_POST['instalasi']>0) ? $_POST['instalasi'] : NULL,
            );
			$id = $_POST['kode'];
            $update = $this->ref_pros_masuk_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi prosedur masuk berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit referensi prosedur_masuk', $_POST['nama'], $this->session->userdata('username'), 'referensi prosedur_masuk', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('referensi/ref_pros_masuk');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            // $params = array(
                // ':ptipe' => 'delete',
                // ':pKode' => $id,
                // ':pNama' => '',
                // ':pIsAktif' => '',
                // ':puserUpdate' => '',
                // ':pJnsPerujukKode' => '',
                // ':pJnsTarif' => '',
                // ':retval' => ''
            // );
            $del = $this->ref_pros_masuk_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data referensi prosedur masuk berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete referensi prosedur_masuk', $_POST['id'], $this->session->userdata('username'), 'referensi prosedur_masuk', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $data = $this->ref_pros_masuk_model->get_prosedur_masuk_by_name($key);			
		foreach ($data->result() as $row) {
                    if ($row->RPM_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->RPM_KODE . '" class="value">';
						echo '<td>' . $row->RPM_KODE . '</td>';
						echo '<td>' . $row->RPM_NAMA . '</td>';
						echo '<td>' . $row->RJP_NAMA . '</td>';
						echo '<td>' . $row->RJT_NAMA . '</td>';
						echo '<td>' . $row->MINS_NAMA . '</td>';
						echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';            
        } 
		}else {
            redirect('referensi/ref_pros_masuk');
        }
    }

//   
    // end of search section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            // $params = array(":ptipe" => "byid",
                // ":pparam" => $id,
                // ":pcursor" => "");
            $data = $this->ref_pros_masuk_model->get_prosedur_masuk_by_id($id);
            //while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
            foreach ($data->result() as $row) {
				$re_data = array(
                    'kode' => $row->RPM_KODE,
                    'nama' => $row->RPM_NAMA,
                    'isaktif' => $row->RPM_ISAKTIF,
                    'jenisPerujuk' => $row->REF_JENIS_PERUJUK_RJP_KODE,
                    'jenisTarif' => $row->REF_JENIS_TARIF_RJT_KODE,
					'instalasi' => $row->RPM_MINS_KODE,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('referensi/ref_pros_masuk');
        }
    }

}

/*
     * file: ref_pros_masuk.php
     * location: application/controllers/referensi/
     */