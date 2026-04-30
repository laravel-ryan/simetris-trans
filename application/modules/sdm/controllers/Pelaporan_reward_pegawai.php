<?php

/*
Initial created by: Deffi AM
Created on        : 03/05/2024
*/

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Pelaporan_reward_pegawai extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('logbook_helper'));
        $model = array('menu_model', 'sdm/pelaporan_reward_pegawai_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }


    public function index() {
        $this->menu['active'] = 3;
       // $data['trans'] = $this->pelaporan_reward_pegawai_model->get_data_penghargaan_pegawai();
        $data['pegawai'] = $this->pelaporan_reward_pegawai_model->get_data_pegawai();
        $data['kategori'] = $this->pelaporan_reward_pegawai_model->get_ref_kategori_penghargaan();
        $data['jenis'] = $this->pelaporan_reward_pegawai_model->get_ref_jenis_penghargaan();
        $this->render('sdm/pelaporan_reward_pegawai', $data, $this->menu);
    }

    public function load_jenis_penghargaan() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $list = $this->pelaporan_reward_pegawai_model->get_jenis_penghargaan_by_kategori($key);

            echo '<option value="" selected>Semua</option>';
            foreach ($list->result() as $row) {
                echo '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
            }
        }
    }

    public function load_data_penghargaan() {
        $response = array(
            'data' => array(),
            'msg' => ''
        );

        $post = $this->input->post();
            
        $param = array(
            'tahun' => $post['cariTahunPenghargaan'],
            'kodePegawai' => $post['cariKodePegawai'],
            'kategori' => $post['cariKategoriPenghargaan'],
            'jenis' => $post['cariJenisPenghargaan']
        );
        $data_result = $this->pelaporan_reward_pegawai_model->get_data_penghargaan_pegawai($param);
        if ($data_result) {
            $response['data'] = $data_result->result_array();
        } else {
            $response['msg'] = 'Data tidak ditemukan';
        }
        echo json_encode($response);
    }

    public function save() {
        // insert section

        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {

            $id = $this->pelaporan_reward_pegawai_model->ora_get_sequence('SC_TRANS_PENGHARGAAN_PEGAWAI');

            $data = array(
                'TPENGP_ID' => (int)$id,
                'MST_PEGAWAI_MPG_KODE' => $_POST['inputKodePegawai'],
                'REF_JNS_PENG_RJPENG_KODE' => $_POST['inputJenisPenghargaan'],
                'TPENGP_NO_SK' => $_POST['inputNoSK'],
                'TPENGP_TGL_SK' => $_POST['inputTglSK'],
                'RJPENG_KETERANGAN' => $_POST['inputKeterangan'],
                'TPENGP_TINDAK_LANJUT' => $_POST['inputTindakLanjut'],
                'TPENGP_USERINSERT' => $this->session->userdata('userid'),
                'TPENGP_USERUPDATE' => $this->session->userdata('userid')
            );

            $insert = $this->pelaporan_reward_pegawai_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data reward pegawai berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah reward pegawai', serialize($date), $this->session->userdata('username'),
                'pelaporan reward pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], $issukses);


            // update section
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update')
        {
            $data = array(
                'TPENGP_ID' => $_POST['kodeTransPenghargaan'],
                'MST_PEGAWAI_MPG_KODE' => $_POST['inputKodePegawai'],
                'REF_JNS_PENG_RJPENG_KODE' => $_POST['inputJenisPenghargaan'],
                'TPENGP_NO_SK' => $_POST['inputNoSK'],
                'TPENGP_TGL_SK' => $_POST['inputTglSK'],
                'RJPENG_KETERANGAN' => $_POST['inputKeterangan'],
                'TPENGP_TINDAK_LANJUT' => $_POST['inputTindakLanjut'],
                'TPENGP_USERUPDATE' => $this->session->userdata('userid')
            );

            $id = $_POST['kodeTransPenghargaan'];
            $update = $this->pelaporan_reward_pegawai_model->update($data, $id);

            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data reward pegawai berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah reward pegawai', $_POST['kodeTransPenghargaan'], $this->session->userdata('username'),
                'pelaporan reward pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('sdm/pelaporan_reward_pegawai');
    }

    // delete section
    public function delete() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->pelaporan_reward_pegawai_model->delete($id);
            if ($delete == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data reward pegawai berhasil dihapus');
            } else {
                $error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus reward pegawai', $_POST['kodeTransPenghargaan'], $this->session->userdata('username'),
                'pelaporan reward pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }


    function get_form_values() {
        if (!empty($_POST['id'])) {

            $id = $_POST['id'];
            $data = $this->pelaporan_reward_pegawai_model->get_data_penghargaan_pegawai_by_id($id);

            foreach ($data->result() as $row) {
                $re_data = array(
                    'id' => $row->TPENGP_ID,
                    'kodePegawai' => $row->MST_PEGAWAI_MPG_KODE,
                    'jenisPenghargaan' => $row->REF_JNS_PENG_RJPENG_KODE,
                    'noSK' => $row->TPENGP_NO_SK,
                    'tglSK' => $row->TGL_SK,
                    'keterangan' => $row->RJPENG_KETERANGAN,
                    'tindakLanjut' => $row->TPENGP_TINDAK_LANJUT
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('sdm/pelaporan_reward_pegawai');
        }
    }

}
