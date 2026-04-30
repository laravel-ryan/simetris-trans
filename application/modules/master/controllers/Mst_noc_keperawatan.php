<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_noc_keperawatan extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $model = array('mst_noc_keperawatan_model');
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
            $this->form_validation->set_rules('mnoc_aksi', 'mnoc_aksi', 'required');
            $this->form_validation->set_rules('mnoc_kode', 'mnoc_kode', 'required');
            // $this->form_validation->set_rules('mnoc_mdkep_kode', 'mnoc_mdkep_kode', 'required');
            $this->form_validation->set_rules('mnoc_nama', 'mnoc_nama', 'required');

            if (!$this->form_validation->run()) {
                $error = $this->form_validation->error_array();
            }

            if (!empty($error)) {
                respon_api(400, null, null, $error);
            }

            if (!empty($_POST['mnoc_aktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }

            $mdkep_kode = implode("#", $post['mnoc_mdkep_kode']);

            $data = array(
                'MNOCKEP_KODE' => $post['mnoc_kode'],
                'MNOCKEP_MDKEP_KODE' => $mdkep_kode,
                'MNOCKEP_NAMA' => $post['mnoc_nama'],
                'MNOCKEP_PARENT' => $post['mnoc_parent'],
                'MNOCKEP_TERMINAL' => $post['mnoc_parent'] ? 'N' : 'T',
                'MNOCKEP_ISAKTIF' => $status,
                'MNOCKEP_USERUPDATE' => $this->session->userdata('userid'),
            );

            if ($post['mnoc_aksi'] == 'create') {

                $res = $this->mst_noc_keperawatan_model->get_mst_noc_kep_by_id($post['mnoc_kode'])->result();

                if(!empty($res)){
                    respon_api(400, null, null, ["mnoc_kode" => "Kode telah digunakan"]);
                }

                $insert = $this->mst_noc_keperawatan_model->insert($data);
                if ($insert) {
                    respon_api(200, null, 'Data berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    respon_api(400, null, $error);
                }
            } else if ($post['mnoc_aksi'] == 'update') {
                $id = $post['mnoc_kode2'];

                $res = $this->mst_noc_keperawatan_model->get_mst_noc_kep_by_id($post['mnoc_kode'])->result();

                if(!empty($res) && ($post['mnoc_kode'] != $post['mnoc_kode2'])){
                    respon_api(400, null, null, ["mnoc_kode" => "Kode telah digunakan"]);
                }

                $update = $this->mst_noc_keperawatan_model->update($data, $id);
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
            $delete = $this->mst_noc_keperawatan_model->delete($id);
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
            $map = $this->mst_noc_keperawatan_model->get_mst_noc_kep_by_id($id);
            foreach ($map->result() as $row) {
                $mnoc_parent_nama = $this->mst_noc_keperawatan_model->get_mst_noc_kep_by_id($row->MNOCKEP_PARENT)->result();
                $re_data = array(
                    'mnoc_kode' => $row->MNOCKEP_KODE,
                    'mnoc_mdkep_kode' => explode('#', $row->MNOCKEP_MDKEP_KODE),
                    'mnoc_nama' => $row->MNOCKEP_NAMA,
                    'mnoc_parent' => $row->MNOCKEP_PARENT,
                    'mnoc_parent_nama' => $mnoc_parent_nama[0]->MNOCKEP_NAMA ?? '',
                    'mnoc_aktif' => $row->MNOCKEP_ISAKTIF,
                );
            }
            respon_api(200, $re_data);
        }
    }

    public function ajax_list()
    {
        $list = $this->mst_noc_keperawatan_model->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $key) {
            $no++;
            $row = array();

            $row[] = $key->MNOCKEP_KODE;
            $row[] = $key->MNOCKEP_MDKEP_KODE;
            $row[] = $key->MNOCKEP_NAMA;
            $row[] = $key->MNOCKEP_PARENT;
            if ($key->MNOCKEP_ISAKTIF == 0) {
                $row[] = '<span class="label label-important">Nonaktif</span>';
            } else {
                $row[] = '<span class="label label-success">Aktif</span>';
            }
            $row[] = $key->MNOCKEP_KODE;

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
        $data = $this->mst_noc_keperawatan_model->get_list_parent($key);
        respon_api(200, $data);
    }
}
