<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_pemeriksaan_instalasi extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $model = array('menu_model', 'map_pemeriksaan_instalasi_model');
        $this->load->helper(['mst_produk_helper']);
        $this->load->library('form_validation');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index()
    {
        $this->menu['active'] = 3;
        $this->render('view_map_pemeriksaan_instalasi', null, $this->menu);
    }

    public function save()
    {
        $error = [];
        $post = $this->input->post(null, true);
        if ($this->input->is_ajax_request()) {
            $this->form_validation->set_rules('aksi', 'aksi', 'required');
            $this->form_validation->set_rules('kode', 'kode', 'required');
            $this->form_validation->set_rules('instalasi', 'instalasi', 'required');
            $this->form_validation->set_rules('pemeriksaanProduk', 'pemeriksaanProduk', 'required');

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

            if ($post['aksi'] == 'create') {
                $data = array(
                    'MPINS_ID' => $post['kode'],
                    'MST_INSTALASI_MINS_KODE' => $post['instalasi'],
                    'MPINS_ISAKTIF' => $status,
                    'MPINS_USERUPDATE' => $this->session->userdata('userid'),
                    'MAP_PMRKS_PROD_MPPR_ID' => $post['pemeriksaanProduk'],
                    'MPINS_URUTAN' => $post['urutan'],
                );

                $insert = $this->map_pemeriksaan_instalasi_model->insert($data);
                if ($insert) {
                    respon_api(200, null, 'Data maping pemeriksaan instalasi berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    respon_api(400, null, $error);
                }
            } else if ($post['aksi'] == 'update') {
                $data = array(
                    'MST_INSTALASI_MINS_KODE' => $post['instalasi'],
                    'MPINS_ISAKTIF' => $status,
                    'MPINS_USERUPDATE' => $this->session->userdata('userid'),
                    'MAP_PMRKS_PROD_MPPR_ID' => $post['pemeriksaanProduk'],
                    'MPINS_URUTAN' => $post['urutan'],
                );
                $id = $post['kode'];

                $update = $this->map_pemeriksaan_instalasi_model->update($data, $id);
                if ($update) {
                    respon_api(200, null, 'Data maping pemeriksaan instalasi berhasil diubah');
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
            $delete = $this->map_pemeriksaan_instalasi_model->delete($id);
            if ($delete) {
                respon_api(200, null, 'Data maping pemeriksaan instalasi berhasil dihapus');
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
            $map = $this->map_pemeriksaan_instalasi_model->get_map_pemeriksaan_instalasi_by_id($id);
            foreach ($map->result() as $row) {
                $re_data = array(
                    'kode' => $row->MPINS_ID,
                    'kodeInstalasi' => $row->MST_INSTALASI_MINS_KODE,
                    'namaInstalasi' => $row->MINS_NAMA,
                    'kodePemeriksaanProduk' => $row->MAP_PMRKS_PROD_MPPR_ID,
                    'namaPemeriksaanProduk' => $row->MPPR_NAMA,
                    'urutan' => $row->MPINS_URUTAN,
                    'isAktif' => $row->MPINS_ISAKTIF,
                );
            }
            respon_api(200, $re_data);
        }
    }

    public function ajax_list()
    {
        $list = $this->map_pemeriksaan_instalasi_model->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $key) {
            $no++;
            $row = array();

            $row[] = $key->MPINS_ID;
            $row[] = $key->NAMA_INSTALASI;
            $row[] = $key->MPPR_NAMA;
            $row[] = $key->MPINS_URUTAN;
            if ($key->MPINS_ISAKTIF == 0) {
                $row[] = '<span class="label label-important">Nonaktif</span>';
            } else {
                $row[] = '<span class="label label-success">Aktif</span>';
            }
            $row[] = $key->MPINS_ID;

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

    function get_list_instalasi()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->db->select('MINS_KODE AS "id", MINS_NAMA || \' - \' || MINS_LABEL as "text"')
            ->from('MST_UNIT_INSTALASI')
            ->where('MINS_LEVEL', '3')
            ->like('lower(MINS_LABEL)', $key)
            ->get()->result_array();
        respon_api(200, $data);
    }

    function get_list_pemeriksaan_produk()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->db->select('MPPR_ID as "id", MPPR_NAMA as "text"')
            ->from('MAP_PEMERIKSAAN_PRODUK')
            ->like('lower(MPPR_NAMA)', $key)
            ->get()->result_array();
        respon_api(200, $data);
    }

    function generateKode()
    {
        $kode = 0;
        do {
            $kode++;
            $isvalid = $this->map_pemeriksaan_instalasi_model->isValidKode($kode);
        } while (!$isvalid);
        respon_api(200, $kode);
    }
}
