<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_diagnosa_keperawatan extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $model = array('mst_diagnosa_keperawatan_model');
        $this->load->helper(['mst_produk_helper']);
        $this->load->library('form_validation');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index()
    {
        $this->menu['active'] = 3;
        $this->data['mnic_mdkep_kode'] = $this->mst_diagnosa_keperawatan_model->get_mst_diag_kep()->result();
        $this->render('view_mst_diagnosa_keperawatan', $this->data, $this->menu);
    }

    public function save()
    {
        $error = [];
        $post = $this->input->post(null, true);
        if ($this->input->is_ajax_request()) {
            $this->form_validation->set_rules('mdkep_aksi', 'mdkep_aksi', 'required');
            $this->form_validation->set_rules('mdkep_kode', 'mdkep_kode', 'required');
            $this->form_validation->set_rules('mdkep_mstdomaindiagnosa', 'mdkep_mstdomaindiagnosa', 'required');
            $this->form_validation->set_rules('mdkep_nama', 'mdkep_nama', 'required');
            $this->form_validation->set_rules('mdkep_tglawal', 'mdkep_tglawal', 'required');
            $this->form_validation->set_rules('mdkep_akhir', 'mdkep_akhir', 'required');

            if (!$this->form_validation->run()) {
                $error = $this->form_validation->error_array();
            }

            if (!empty($error)) {
                respon_api(400, null, null, $error);
            }

            if (!empty($_POST['mdkep_aktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }

            $data = array(
                'MDKEP_KODE' => $post['mdkep_kode'],
                'MDKEP_MDDKEP_KODE' => $post['mdkep_mstdomaindiagnosa'],
                'MDKEP_NAMA' => $post['mdkep_nama'],
                'MDKEP_KETERANGAN' => $post['mdkep_keterangan'],
                'MDKEP_TGL_AWAL' => 'TO_DATE(\''.date('Y-m-d', strtotime($post['mdkep_tglawal'])) . ' 00:00:00\''. ', \'YYYY-MM-DD HH24:MI:SS\')',
                'MDKEP_TGL_AKHIR' => 'TO_DATE(\''.date('Y-m-d', strtotime($post['mdkep_akhir'])) . ' 00:00:00\''. ', \'YYYY-MM-DD HH24:MI:SS\')',
                'MDKEP_ISAKTIF' => $status,
                'MDKEP_USERUPDATE' => $this->session->userdata('userid'),
            );

            if ($post['mdkep_aksi'] == 'create') {

                $res = $this->mst_diagnosa_keperawatan_model->get_mst_diag_kep_by_id($post['mdkep_kode'])->result();

                if(!empty($res)){
                    respon_api(400, null, null, ["mdkep_kode" => "Kode telah digunakan"]);
                }

                $insert = $this->mst_diagnosa_keperawatan_model->insert($data);
                if ($insert) {
                    respon_api(200, null, 'Data berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    respon_api(400, null, $error);
                }
            } else if ($post['mdkep_aksi'] == 'update') {
                $id = $post['mdkep_kode2'];

                $res = $this->mst_diagnosa_keperawatan_model->get_mst_diag_kep_by_id($post['mdkep_kode'])->result();

                if(!empty($res) && ($post['mdkep_kode'] != $post['mdkep_kode2'])){
                    respon_api(400, null, null, ["mdkep_kode" => "Kode telah digunakan"]);
                }

                $update = $this->mst_diagnosa_keperawatan_model->update($data, $id);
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
            $delete = $this->mst_diagnosa_keperawatan_model->delete($id);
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
            $map = $this->mst_diagnosa_keperawatan_model->get_mst_diag_kep_by_id($id);
            foreach ($map->result() as $row) {
                $re_data = array(
                    'mdkep_kode' => $row->MDKEP_KODE,
                    'mdkep_mstdomaindiagnosa' => $row->MDKEP_MDDKEP_KODE,
                    'mdkep_mstdomaindiagnosa_teks' => $row->MDDKEP_NAMA ?? '',
                    'mdkep_keterangan' => $row->MDKEP_KETERANGAN,
                    'mdkep_nama' => $row->MDKEP_NAMA,
                    'mdkep_tglawal' => $row->TGL_AWAL,
                    'mdkep_akhir' => $row->TGL_AKHIR,
                    'mdkep_aktif' => $row->MDKEP_ISAKTIF,
                );
            }
            respon_api(200, $re_data);
        }
    }

    public function ajax_list()
    {
        $list = $this->mst_diagnosa_keperawatan_model->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $key) {
            $no++;
            $row = array();

            $row[] = $key->MDKEP_KODE;
            $row[] = $key->MDDKEP_NAMA;
            $row[] = $key->MDKEP_NAMA;
            $row[] = $key->TGL_AWAL;
            $row[] = $key->TGL_AKHIR;
            $row[] = $key->MDKEP_KETERANGAN;
            if ($key->MDKEP_ISAKTIF == 0) {
                $row[] = '<span class="label label-important">Nonaktif</span>';
            } else {
                $row[] = '<span class="label label-success">Aktif</span>';
            }
            $row[] = $key->MDKEP_KODE;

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

    function get_list_mst_domain_diag_kep()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->mst_diagnosa_keperawatan_model->get_list_mst_domain_diag_kep($key);
        respon_api(200, $data);
    }
}
