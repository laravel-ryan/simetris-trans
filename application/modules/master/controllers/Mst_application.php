<?php

/**
 * Controller for Master Rekening
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 28-01-2016  Deffi            Initial
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_application extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_application_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        
    }

    public function index() {
        $this->menu['active'] = 3;
        
        $dataApp = $this->mst_application_model->get_mst_aplikasi();
        $strApp = '';
        if (!empty($dataApp)) {
            foreach ($dataApp as $row) {
                if ($row->MA_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                $strApp .= '<tr id="' . $row->MA_ID . '" class="value">';
                $strApp .= '<td>' . $row->MA_ID . '</td>';
                $strApp .= '<td>' . $row->MA_NAMA . '</td>';
                $strApp .= '<td>' . $row->MA_KETERANGAN . '</td>';
                $strApp .= '<td>' . $row->MA_KODE_WARNA . '</td>';
                $strApp .= '<td>' . $row->MA_NAMA_FOLDER . '</td>';
                $strApp .= '<td>' . $row->MA_URUTAN . '</td>';
                $strApp .= '<td>' . $row->MA_SERVER . '</td>';
                $strApp .= '<td>' . $row->JENIS_APLIKASI . '</td>';
                $strApp .= '<td>' . $isaktif . '</td>';
                $strApp .= '</tr>';
            }
        }
        $data['aplikasi'] = $strApp;

        $this->render('master/mst_application', $data, $this->menu);
    }

    // save section
    public function save() {
        // insert section
        $issukses = '0';
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            if (!empty($_POST['isAktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            $data = array(
                //'MA_ID' => $_POST['idAplikasi'],
                'MA_NAMA' => $_POST['namaAplikasi'],
                'MA_KETERANGAN' => $_POST['keterangan'],
                'MA_KODE_WARNA' => $_POST['kodeWarna'],
                'MA_NAMA_FOLDER' => $_POST['namaFolder'],
                'MA_URUTAN' => $_POST['urutan'],
                'MA_SERVER' => $_POST['server'],
                'MA_JENIS_APLIKASI' => $_POST['jenisAplikasi'],
                'MA_ISAKTIF' => $status,
                'MA_USERUPDATE' => $this->session->userdata('userid')
            );
            $insert = $this->mst_application_model->insert($data);            
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data aplikasi berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah aplikasi', serialize($data), $this->session->userdata('username'), 'master application', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
            // end of insert section

            // update section
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            if (!empty($_POST['isAktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            $data = array(
                //'MA_ID' => $_POST['idAplikasi'],
                'MA_NAMA' => $_POST['namaAplikasi'],
                'MA_KETERANGAN' => $_POST['keterangan'],
                'MA_KODE_WARNA' => $_POST['kodeWarna'],
                'MA_NAMA_FOLDER' => $_POST['namaFolder'],
                'MA_URUTAN' => $_POST['urutan'],
                'MA_SERVER' => $_POST['server'],
                'MA_JENIS_APLIKASI' => $_POST['jenisAplikasi'],
                'MA_ISAKTIF' => $status,
                'MA_USERUPDATE' => $this->session->userdata('userid')
            );
            $id = $_POST['inputIdAplikasi'];

            $update = $this->mst_application_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data aplikasi berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah aplikasi', $_POST['inputIdAplikasi'], $this->session->userdata('username'), 'master application', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_application');
        // end of update section

    }
    // end of save section

    // delete section
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_application_model->delete($id);
            if ($delete == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data aplikasi berhasil dihapus');
            } else {
                $error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus aplikasi', $_POST['idAplikasi'], $this->session->userdata('username'), 'master application', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }
    // end of delete section

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $aplikasi = $this->mst_application_model->get_mst_aplikasi_by_id($id);
            foreach ($aplikasi as $row) {
                $re_data = array(
                    'inputIdAplikasi' => $row->MA_ID,
                    'namaAplikasi' => $row->MA_NAMA,
                    'keterangan' => $row->MA_KETERANGAN,
                    'kodeWarna' => $row->MA_KODE_WARNA,
                    'namaFolder' => $row->MA_NAMA_FOLDER,
                    'isAktif' => $row->MA_ISAKTIF,
                    'urutan' => $row->MA_URUTAN,
                    'server' => $row->MA_SERVER,
                    'jenisAplikasi' => $row->MA_JENIS_APLIKASI
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_application');
        }
    }
    
}
