<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_group_aset extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $model = array('menu_model', 'mst_group_aset_model');
        $this->load->helper(['mst_produk_helper']);
        $this->load->library('form_validation');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index()
    {
        $this->menu['active'] = 3;
        $this->render('view_mst_group_aset', null, $this->menu);
    }

    public function save()
    {
        $error = [];
        $post = $this->input->post(null, true);
        if ($this->input->is_ajax_request()) {
            $this->form_validation->set_rules('aksi', 'aksi', 'required');
            $this->form_validation->set_rules('kode', 'kode', 'required');
            $this->form_validation->set_rules('nama', 'nama', 'required');

            if (!$this->form_validation->run()) {
                $error = $this->form_validation->error_array();
            }

            if (!empty($error)) {
                respon_api(400, null, null, $error);
            }

            if (!empty($_POST['isAktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }

            if(!empty($post['parent'])){
                $jenis = 'N';
            } else {
                $jenis = 'T';
            }

            if ($post['aksi'] == 'create') {
                $data = array(
                    'MGA_KODE' => $post['kode'],
                    'MGA_NAMA' => $post['nama'],
                    'MGA_ISAKTIF' => $status,
                    'MGA_USERUPDATE' => $this->session->userdata('userid'),
                    'MGA_PARENT' => $post['parent'],
                    'MGA_JENIS' => $jenis,
                    'REF_CETAK_DOK_RCDOK_KODE' => $post['cetakDok'],
                    'MGA_URUTAN_TAMPIL' => $post['urutan'],
                );

                $insert = $this->mst_group_aset_model->insert($data);
                if ($insert) {
                    respon_api(200, null, 'Data master group aset berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    respon_api(400, null, $error);
                }
            } else if ($post['aksi'] == 'update') {
                $data = array(
                    'MGA_NAMA' => $post['nama'],
                    'MGA_ISAKTIF' => $status,
                    'MGA_USERUPDATE' => $this->session->userdata('userid'),
                    'MGA_PARENT' => $post['parent'],
                    'MGA_JENIS' => $jenis,
                    'REF_CETAK_DOK_RCDOK_KODE' => $post['cetakDok'],
                    'MGA_URUTAN_TAMPIL' => $post['urutan'],
                );
                $id = $post['kode'];

                $update = $this->mst_group_aset_model->update($data, $id);
                if ($update) {
                    respon_api(200, null, 'Data master group aset berhasil diubah');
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
            $delete = $this->mst_group_aset_model->delete($id);
            if ($delete) {
                respon_api(200, null, 'Data master group aset berhasil berhasil dihapus');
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
            $map = $this->mst_group_aset_model->get_mst_group_aset_by_id($id);
            foreach ($map->result() as $row) {
                $re_data = array(
                    'kode' => $row->MGA_KODE,
                    'nama' => $row->MGA_NAMA,
                    'parent' => $row->MGA_PARENT,
                    'namaParent' => $row->NAMAPARENT ? $row->NAMAPARENT : '',
                    'kodeCetakDok' => $row->REF_CETAK_DOK_RCDOK_KODE,
                    'namaCetakDok' => $row->RCDOK_NAMA ? $row->RCDOK_NAMA : '',
                    'urutan' => $row->MGA_URUTAN_TAMPIL,
                    'isAktif' => $row->MGA_ISAKTIF,
                );
            }
            respon_api(200, $re_data);
        }
    }

    public function ajax_list()
    {
        $list = $this->mst_group_aset_model->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $key) {
            $no++;
            $row = array();

            $row[] = $key->MGA_KODE;
            $row[] = $key->MGA_NAMA;
            $row[] = $key->NAMAPARENT;
            $row[] = $key->RCDOK_NAMA;
            $row[] = $key->MGA_URUTAN_TAMPIL;
            if ($key->MGA_ISAKTIF == 0) {
                $row[] = '<span class="label label-important">Nonaktif</span>';
            } else {
                $row[] = '<span class="label label-success">Aktif</span>';
            }
            $row[] = $key->MGA_KODE;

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

    function get_list_cetak_doc()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->db->select('RCDOK_KODE AS "id", RCDOK_NAMA as "text"')
            ->from('REF_CETAK_DOK')
            ->where('RCDOK_ISAKTIF', '1')
            ->like('lower(RCDOK_NAMA)', $key)
            ->get()->result_array();
        respon_api(200, $data);
    }

    function get_list_parent()
    {
        $data = $this->db->select('MGA_KODE AS "id", MGA_NAMA as "text"')
            ->from('MST_GROUP_ASET')
            ->where('MGA_JENIS', 'T')
            ->get()->result_object();
        respon_api(200, $data);
    }

    function generateKode()
    {
        $kode = 0;
        do {
            $kode++;
            $isvalid = $this->mst_group_aset_model->isValidKode($kode);
        } while (!$isvalid);
        respon_api(200, $kode);
    }
}
