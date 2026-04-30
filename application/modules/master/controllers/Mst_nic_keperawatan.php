<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_nic_keperawatan extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $model = array('mst_nic_keperawatan_model');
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
            $this->form_validation->set_rules('mnic_aksi', 'mnic_aksi', 'required');
            $this->form_validation->set_rules('mnic_kode', 'mnic_kode', 'required');
            // $this->form_validation->set_rules('mnic_mdkep_kode', 'mnic_mdkep_kode', 'required');
            $this->form_validation->set_rules('mnic_nama', 'mnic_nama', 'required');

            if (!$this->form_validation->run()) {
                $error = $this->form_validation->error_array();
            }

            if (!empty($error)) {
                respon_api(400, null, null, $error);
            }

            if (!empty($_POST['mnic_aktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }

            $mdkep_kode = implode("#", $post['mnic_mdkep_kode']);

            $data = array(
                'MNICKEP_KODE' => $post['mnic_kode'],
                'MNICKEP_MDKEP_KODE' => $mdkep_kode,
                'MNICKEP_NAMA' => $post['mnic_nama'],
                'MNICKEP_PARENT' => $post['mnic_parent'],
                'MNICKEP_TERMINAL' => $post['mnic_parent'] ? 'N' : 'T',
                'MNICKEP_JENIS_TINDAKAN' => $post['mnic_tindakan'],
                'MNICKEP_ISAKTIF' => $status,
                'MNICKEP_USERUPDATE' => $this->session->userdata('userid'),
            );

            if ($post['mnic_aksi'] == 'create') {

                $res = $this->mst_nic_keperawatan_model->get_mst_nic_kep_by_id($post['mnic_kode'])->result();

                if(!empty($res)){
                    respon_api(400, null, null, ["mnic_kode" => "Kode telah digunakan"]);
                }

                $insert = $this->mst_nic_keperawatan_model->insert($data);
                if ($insert) {
                    respon_api(200, null, 'Data berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    respon_api(400, null, $error);
                }
            } else if ($post['mnic_aksi'] == 'update') {
                $id = $post['mnic_kode2'];

                $res = $this->mst_nic_keperawatan_model->get_mst_nic_kep_by_id($post['mnic_kode'])->result();

                if(!empty($res) && ($post['mnic_kode'] != $post['mnic_kode2'])){
                    respon_api(400, null, null, ["mnic_kode" => "Kode telah digunakan"]);
                }

                $update = $this->mst_nic_keperawatan_model->update($data, $id);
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
            $delete = $this->mst_nic_keperawatan_model->delete($id);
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
            $map = $this->mst_nic_keperawatan_model->get_mst_nic_kep_by_id($id);
            foreach ($map->result() as $row) {
                $mnic_parent_nama = $this->mst_nic_keperawatan_model->get_mst_nic_kep_by_id($row->MNICKEP_PARENT)->result();
                $re_data = array(
                    'mnic_kode' => $row->MNICKEP_KODE,
                    'mnic_mdkep_kode' => explode('#', $row->MNICKEP_MDKEP_KODE),
                    'mnic_nama' => $row->MNICKEP_NAMA,
                    'mnic_parent' => $row->MNICKEP_PARENT,
                    'mnic_parent_nama' => $mnic_parent_nama[0]->MNICKEP_NAMA ?? '',
                    'mnic_tindakan' => $row->MNICKEP_JENIS_TINDAKAN,
                    'mnic_aktif' => $row->MNICKEP_ISAKTIF,
                );
            }
            respon_api(200, $re_data);
        }
    }

    public function ajax_list()
    {
        $list = $this->mst_nic_keperawatan_model->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $key) {
            $no++;
            $row = array();

            $row[] = $key->MNICKEP_KODE;
            $row[] = $key->MNICKEP_MDKEP_KODE;
            $row[] = $key->MNICKEP_NAMA;
            $row[] = $key->MNICKEP_PARENT;
            $row[] = $key->MNICKEP_JENIS_TINDAKAN;
            if ($key->MNICKEP_ISAKTIF == 0) {
                $row[] = '<span class="label label-important">Nonaktif</span>';
            } else {
                $row[] = '<span class="label label-success">Aktif</span>';
            }
            $row[] = $key->MNICKEP_KODE;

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
        $data = $this->mst_nic_keperawatan_model->get_list_parent($key);
        respon_api(200, $data);
    }
}
