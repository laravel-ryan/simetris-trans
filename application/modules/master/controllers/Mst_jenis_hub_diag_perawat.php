<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_jenis_hub_diag_perawat extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $model = array('mst_jenis_hub_diag_perawat_model');
        $this->load->helper(['mst_produk_helper']);
        $this->load->library('form_validation');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index()
    {
        $this->menu['active'] = 3;
        $this->render('view_mst_diagnosa_keperawatan', null, $this->menu);
    }

    public function save()
    {
        $error = [];
        $post = $this->input->post(null, true);
        if ($this->input->is_ajax_request()) {
            $this->form_validation->set_rules('mjhd_aksi', 'mjhd_aksi', 'required');
            $this->form_validation->set_rules('mjhd_jenisdata', 'mjhd_jenisdata', 'required');
            // $this->form_validation->set_rules('mjhd_mdkep_kode', 'mjhd_mdkep_kode', 'required');
            $this->form_validation->set_rules('mjhd_nama', 'mjhd_nama', 'required');

            if (!$this->form_validation->run()) {
                $error = $this->form_validation->error_array();
            }

            if (!empty($error)) {
                respon_api(400, null, null, $error);
            }

            if (!empty($_POST['mjhd_aktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }


            $data = array(
                'MJHDPP_NAMA' => $post['mjhd_nama'],
                'MST_DIAG_KEPRWT_MDKEP_KODE' => $post['mjhd_mdkep_kode'],
                'TERPPTDK_JENIS_DATA_DUKUNG' => $post['mjhd_jenisdata'],
                'MJHDPP_ISAKTIF' => $status,
                'MJHDPP_USERUPDATE' => $this->session->userdata('userid'),
            );

            if ($post['mjhd_aksi'] == 'create') {

                $insert = $this->mst_jenis_hub_diag_perawat_model->insert($data);
                if ($insert) {
                    respon_api(200, null, 'Data berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    respon_api(400, null, $error);
                }
            } else if ($post['mjhd_aksi'] == 'update') {
                $id = $post['mjhd_kode2'];

                $update = $this->mst_jenis_hub_diag_perawat_model->update($data, $id);
                if ($update) {
                    respon_api(200, null, 'Data berhasil diubah');
                } else {
                    $error = getOraError($update);
                    respon_api(400, null, $error);
                }
            }
        }
    }

    public function del()
    {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_jenis_hub_diag_perawat_model->delete($id);
            if ($delete) {
                respon_api(200, null, 'Data berhasil dihapus');
            } else {
                $error = getOraError($delete);
                respon_api(400, null, $error);
            }
        }
    }

    function get_form_values()
    {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $map = $this->mst_jenis_hub_diag_perawat_model->get_mst_jenis_hub_diag_perawat_by_id($id);
            foreach ($map->result() as $row) {
                $re_data = array(
                    'mjhd_kode' => $row->MJHDPP_KODE,
                    'mjhd_nama' => $row->MJHDPP_NAMA,
                    'mjhd_mdkep_kode' => $row->MST_DIAG_KEPRWT_MDKEP_KODE,
                    'mjhd_jenisdata' => $row->TERPPTDK_JENIS_DATA_DUKUNG,
                    'mjhd_aktif' => $row->MJHDPP_ISAKTIF,
                );
            }
            respon_api(200, $re_data);
        }
    }

    public function ajax_list()
    {
        $list = $this->mst_jenis_hub_diag_perawat_model->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $key) {
            $no++;
            $row = array();

            $row[] = $key->MJHDPP_KODE;
            $row[] = $key->MST_DIAG_KEPRWT_MDKEP_KODE;
            $row[] = $key->MJHDPP_NAMA;
            $row[] = $key->TERPPTDK_JENIS_DATA_DUKUNG;
            if ($key->MJHDPP_ISAKTIF == 0) {
                $row[] = '<span class="label label-important">Nonaktif</span>';
            } else {
                $row[] = '<span class="label label-success">Aktif</span>';
            }
            $row[] = $key->MJHDPP_KODE;

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => '',
            "recordsFiltered" => '',
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    function get_list_parent()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->mst_jenis_hub_diag_perawat_model->get_list_parent($key);
        respon_api(200, $data);
    }
}
