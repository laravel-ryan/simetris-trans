<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_unit extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_unit_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 5;
        $data['unit'] = $this->mst_unit_model->get_unit();
        $this->log_activity('view master unit', '', $this->session->userdata('username'), 'master unit', 'master', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('master/mst_unit', $data, $this->menu);
    }

    public function save() {
        $issukses = '0';
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            if (!empty($_POST['isAktif'])) {
                $aktif = 1;
            }else{
                $aktif = 0;
            }
            $data = array(
                'MSU_KODE' => $_POST['kode'],
                'MSU_NAMA' => $_POST['nama'],
                'MSU_TGLSK' => $_POST['tanggalsk'],
                'MSU_ALAMAT' => $_POST['alamat'],
                'MSU_TELP' => $_POST['telepon'],
                'MSU_EXT' => $_POST['ext'],
                'MSU_FAX' => $_POST['fax'],
                'MSU_WEBSITE' => $_POST['website'],
                'MSU_EMAIL' => $_POST['email'],
                'MSU_PARENT' => $_POST['parent'],
                'MSU_LOC_KODE' => $_POST['lockode'],
                'MSU_ISAKTIF' => $aktif,
                'MSU_USERUPDATE' => $this->session->userdata('userid'),
                'MST_PEGAWAI_MPG_KODE' => $_POST['kodepegawai'],
            );
            $insert = $this->mst_unit_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master unit berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah master unit', serialize($data), $this->session->userdata('username'), 'master unit', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            if (!empty($_POST['isAktif'])) {
                $aktif = 1;
            }else{
                $aktif = 0;
            }
            $data = array(
                'MSU_KODE' => $_POST['kode'],
                'MSU_NAMA' => $_POST['nama'],
                'MSU_TGLSK' => $_POST['tanggalsk'],
                'MSU_ALAMAT' => $_POST['alamat'],
                'MSU_TELP' => $_POST['telepon'],
                'MSU_EXT' => $_POST['ext'],
                'MSU_FAX' => $_POST['fax'],
                'MSU_WEBSITE' => $_POST['website'],
                'MSU_EMAIL' => $_POST['email'],
                'MSU_PARENT' => $_POST['parent'],
                'MSU_LOC_KODE' => $_POST['lockode'],
                'MSU_ISAKTIF' => $aktif,
                'MSU_USERUPDATE' => $this->session->userdata('userid'),
                'MST_PEGAWAI_MPG_KODE' => $_POST['kodepegawai'],
            );
			$id = $_POST['kode'];
            $update = $this->mst_unit_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master unit berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit master unit', $_POST['nama'], $this->session->userdata('username'), 'master unit', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_unit');
    }

    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->mst_unit_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master unit berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete master unit', $_POST['id'], $this->session->userdata('username'), 'master unit', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $unit = $this->mst_unit_model->get_unit_by_name($key);
			foreach ($unit->result() as $row) {
				if ($row->ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->KODE . '" class="value">';
				echo '<td>' . $row->KODE . '</td>';
				echo '<td>' . $row->NAMA . '</td>';
				echo '<td>' . $row->NAMA_PIMPINAN . '</td>';
                // echo '<td>' . $row->TANGGAL_SK . '</td>';
                // echo '<td>' . $row->ALAMAT . '</td>';
				echo '<td>' . $row->TELP . '</td>';
                echo '<td>' . $row->EXT . '</td>';
				// echo '<td>' . $row->FAX . '</td>';
				// echo '<td>' . $row->WEB . '</td>';
				echo '<td>' . $row->EMAIL . '</td>';
                echo '<td>' . $row->LOC_KODE . '</td>';
				// echo '<td>' . $row->KDOE_PARENT . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
			}
            $this->log_activity('cari master unit', $_POST['key'], $this->session->userdata('username'), 'master unit', 'master', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('master/mst_unit');
        }
    } 

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $unit = $this->mst_unit_model->get_unit_by_id($id);
			foreach ($unit->result() as $row) {
                $re_data = array(
                    'kode' => $row->KODE,
                    'nama' => $row->NAMA,
                    'kodepegawai' => $row->KODE_PIMPINAN,
                    'namapegawai' => $row->NAMA_PIMPINAN,
                    'tanggalsk' => $row->TANGGAL_SK,
                    'alamat' => $row->ALAMAT,
                    'telepon' => $row->TELP,
                    'ext' => $row->EXT,
                    'fax' => $row->FAX,
                    'website' => $row->WEB,
                    'email' => $row->EMAIL,
                    'parent' => $row->KODE_PARENT,
                    'lockode' => $row->LOC_KODE,
                    'isaktif' => $row->ISAKTIF,
                );
            }
            echo json_encode($re_data);
        }
    }

    function get_nama_pegawai() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => "Silakan klik centang pada kolom yang akan digunakan untuk kunci pencarian"
        );

        $post = $this->input->post();

        if (!empty($post['cbCariKode']) OR ! empty($post['cbCariNama']) OR ! empty($post['cbCariNIP']) OR ! empty($post['cbCariHandkey'])) {
            if (!empty($post['cariKode']) OR ! empty($post['cariNama']) OR ! empty($post['cariNIP']) OR ! empty($post['cariHandkey'])) {
                $data = $this->mst_unit_model->cari_pegawai($post);
                if ($data->num_rows() > 0) {
                    $response['data'] = $data->result_array();
                    $response['status'] = TRUE;
                    $response['msg'] = '';
                } else {
                    $response['msg'] = 'Tidak ditemukan data kunjungan yang cocok dengan kriteria pencarian.';
                }
            } else {
                $response['msg'] = 'Silakan masukkan kata kunci pencarian.';
            }
        }
        echo json_encode($response);
    }

}