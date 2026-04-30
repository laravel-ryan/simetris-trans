<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_peg_akses_kunj_berulang extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $model = array('map_peg_akses_kunj_berulang_model');
        $this->load->helper(['mst_produk_helper']);
        $this->load->library('form_validation');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index()
    {
        $this->menu['active'] = 3;
        $this->render('view_map_peg_akses_kunj_berulang', null, $this->menu);
    }

    public function save()
    {
        $error = [];
        $post = $this->input->post(null, true);
        if ($this->input->is_ajax_request()) {
            $this->form_validation->set_rules('aksi', 'aksi', 'required');
            $this->form_validation->set_rules('kode', 'kode', 'required');
            $this->form_validation->set_rules('kunjungan', 'kunjungan', 'required');
            $this->form_validation->set_rules('pegawai', 'pegawai', 'required');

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
                if(!$this->map_peg_akses_kunj_berulang_model->isValidPegawaiKunjungan($post)) {
                    respon_api(400, null, null, "Pegawai dengan kunjungan tersebut sudah ada di sistem.");
                }

                $data = array(
                    'MPAKB_ID' => $post['kode'],
                    'REF_KD_KUNJ_ULANG_RKKBER_KODE' => $post['kunjungan'],
                    'MST_PEGAWAI_MPG_KODE' => $post['pegawai'],
                    'MPAKB_ISAKTIF' => $status,
                    'MPAKB_USERUPDATE' => $this->session->userdata('userid'),
                );

                $insert = $this->map_peg_akses_kunj_berulang_model->insert($data);
                if ($insert) {
                    respon_api(200, null, 'Data mapping pegawai akses kunjungan berulang berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    respon_api(400, null, $error);
                }
            } else if ($post['aksi'] == 'update') {
                if(!$this->map_peg_akses_kunj_berulang_model->isValidPegawaiKunjungan($post, $post['kode'])) {
                    respon_api(400, null, null, "Pegawai dengan kunjungan tersebut sudah ada di sistem.");
                }
                $data = array(
                    'REF_KD_KUNJ_ULANG_RKKBER_KODE' => $post['kunjungan'],
                    'MST_PEGAWAI_MPG_KODE' => $post['pegawai'],
                    'MPAKB_ISAKTIF' => $status,
                    'MPAKB_USERUPDATE' => $this->session->userdata('userid'),
                );
                $id = $post['kode'];

                $update = $this->map_peg_akses_kunj_berulang_model->update($data, $id);
                if ($update) {
                    respon_api(200, null, 'Data mapping pegawai akses kunjungan berulang berhasil diubah');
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
            $delete = $this->map_peg_akses_kunj_berulang_model->delete($id);
            if ($delete) {
                respon_api(200, null, 'Data mapping pegawai akses kunjungan berulang berhasil berhasil dihapus');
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
            $map = $this->map_peg_akses_kunj_berulang_model->get_map_peg_akses_kunj_berulang_by_id($id);
            foreach ($map->result() as $row) {
                $re_data = array(
                    'kode' => $row->MPAKB_ID,
                    'kodeKunjungan' => $row->REF_KD_KUNJ_ULANG_RKKBER_KODE,
                    'namaKunjungan' => $row->RKKBER_NAMA ? $row->RKKBER_NAMA : '',
                    'kodePegawai' => $row->MST_PEGAWAI_MPG_KODE,
                    'namaPegawai' => $row->MPG_NAMA ? $row->MPG_NAMA : '',
                    'isAktif' => $row->MPAKB_ISAKTIF,
                );
            }
            respon_api(200, $re_data);
        }
    }

    public function ajax_list()
    {
        $list = $this->map_peg_akses_kunj_berulang_model->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $key) {
            $no++;
            $row = array();

            $row[] = $key->MPAKB_ID;
            $row[] = $key->RKKBER_NAMA;
            $row[] = $key->MPG_NAMA;
            if ($key->MPAKB_ISAKTIF == 0) {
                $row[] = '<span class="label label-important">Nonaktif</span>';
            } else {
                $row[] = '<span class="label label-success">Aktif</span>';
            }
            $row[] = $key->MPAKB_ID;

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

    function get_list_ref_kunjungan()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->map_peg_akses_kunj_berulang_model->getListRefKunjungan($key);
        respon_api(200, $data);
    }

    function get_list_pegawai()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->map_peg_akses_kunj_berulang_model->getListPegawai($key);
        respon_api(200, $data);
    }

    function generateKode()
    {
        $kode = 0;
        do {
            $kode++;
            $isvalid = $this->map_peg_akses_kunj_berulang_model->isValidKode($kode);
        } while (!$isvalid);
        respon_api(200, $kode);
    }
}
