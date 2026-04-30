<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_pemeriksaan_produk extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $model = array('menu_model', 'master/map_pemeriksaan_produk_model');
        $this->load->helper(['mst_produk_helper']);
        $this->load->library('form_validation');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index()
    {
        $this->menu['active'] = 3;
        $data['map'] = $this->map_pemeriksaan_produk_model->get_map_pemeriksaan_produk();
        $data['jenis'] = $this->map_pemeriksaan_produk_model->getJenis();
        $data['jenisKetenagakerjaan'] = $this->map_pemeriksaan_produk_model->getJenisketenagakerjaan();
        $data['formasiTindakan'] = $this->map_pemeriksaan_produk_model->getFormasiTindakan();
        $this->render('master/map_pemeriksaan_produk', $data, $this->menu);
    }

    public function save()
    {
        $error = [];
        $post = $this->input->post(null, true);
        if ($this->input->is_ajax_request()) {
            $this->form_validation->set_rules('aksi', 'aksi', 'required');
            $this->form_validation->set_rules('kode', 'kode', 'required');
            $this->form_validation->set_rules('nama', 'nama', 'required');
            $this->form_validation->set_rules('jenisPelayanan', 'jenisPelayanan', 'required');
            // $this->form_validation->set_rules('pegawai', 'pegawai', 'required');
            // $this->form_validation->set_rules('produk', 'produk', 'required');
            // $this->form_validation->set_rules('formasiTindakan', 'formasiTindakan', 'required');

            if (!$this->form_validation->run()) {
                $error = $this->form_validation->error_array();
            }

            // if(empty($post['jenisKetenagakerjaan'])) $error['jenisKetenagakerjaan'] = 'jenisKetenagakerjaan belum diisi.';
            // if(empty($post['jenis'])) $error['jenis'] = 'jenis belum diisi.';
            // if(empty($post['jenisShift'])) $error['jenisShift'] = 'jenisShift belum diisi.';

            if (empty($post['jenisKetenagakerjaan'])) $_POST['jenisKetenagakerjaan'] = array();
            if (empty($post['jenis'])) $_POST['jenis'] = array();
            if (empty($post['jenisShift'])) $_POST['jenisShift'] = array();

            if (!empty($error)) {
                respon_api(400, null, null, $error);
            }

            if (!empty($_POST['isAktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }

            $jenis_ketenagakerjaan = implode('|', $_POST['jenisKetenagakerjaan']);
            $jenis = implode('|', $_POST['jenis']);
            $jenis_shift = implode('|', $_POST['jenisShift']);

            if ($_POST['aksi'] == 'create') {
                $data = array(
                    'MPPR_ID' => $_POST['kode'],
                    'MPPR_NAMA' => $_POST['nama'],
                    'MPPR_ISAKTIF' => $status,
                    'MPPR_USERUPDATE' => $this->session->userdata('userid'),
                    'REF_JENIS_PELAYANAN_RJPLY_KODE' => $_POST['jenisPelayanan'],
                    'MST_PRODUK_MPRO_KODE' => $_POST['produk'],
                    'REF_FRM_TND_RFTIND_KD' => $_POST['formasiTindakan'],
                    'MST_PEG_MPG_KODE_DEFAULT' => $_POST['pegawai'],
                    'REF_JNS_TNGKRJ_RJKTK_KODE' => $jenis_ketenagakerjaan,
                    'MPPR_JENIS' => $jenis,
                    'MPPR_JENIS_SHIFT' => $jenis_shift
                );

                $insert = $this->map_pemeriksaan_produk_model->insert($data);
                if ($insert) {
                    respon_api(200, null, 'Data maping pemeriksaan produk berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    respon_api(400, null, $error);
                }
            } else if ($_POST['aksi'] == 'update') {
                $data = array(
                    'MPPR_NAMA' => $_POST['nama'],
                    'MPPR_ISAKTIF' => $status,
                    'MPPR_USERUPDATE' => $this->session->userdata('userid'),
                    'REF_JENIS_PELAYANAN_RJPLY_KODE' => $_POST['jenisPelayanan'],
                    'MST_PRODUK_MPRO_KODE' => $_POST['produk'],
                    'REF_FRM_TND_RFTIND_KD' => $_POST['formasiTindakan'],
                    'MST_PEG_MPG_KODE_DEFAULT' => $_POST['pegawai'],
                    'REF_JNS_TNGKRJ_RJKTK_KODE' => $jenis_ketenagakerjaan,
                    'MPPR_JENIS' => $jenis,
                    'MPPR_JENIS_SHIFT' => $jenis_shift
                );
                $id = $_POST['kode'];

                $update = $this->map_pemeriksaan_produk_model->update($data, $id);
                if ($update) {
                    respon_api(200, null, 'Data maping pemeriksaan produk berhasil diubah');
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
            $delete = $this->map_pemeriksaan_produk_model->delete($id);
            if ($delete) {
                respon_api(200, null, 'Data maping pemeriksaan produk berhasil dihapus');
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
            $map = $this->map_pemeriksaan_produk_model->get_map_pemeriksaan_produk_by_id($id);
            foreach ($map->result() as $row) {
                $jenis = explode('|', $row->MPPR_JENIS);
                $jenis_shift = explode('|', $row->MPPR_JENIS_SHIFT);
                $jenis_ketenagakerjaan = explode('|', $row->REF_JNS_TNGKRJ_RJKTK_KODE);
                $re_data = array(
                    'kode' => $row->MPPR_ID,
                    'nama' => $row->MPPR_NAMA,
                    'jenisPelayanan' => $row->REF_JENIS_PELAYANAN_RJPLY_KODE,
                    'pegawai' => $row->MST_PEG_MPG_KODE_DEFAULT,
                    'namaPegawai' => !empty($row->NAMA_PEGAWAI) ? $row->NAMA_PEGAWAI : '',
                    'produk' => $row->MST_PRODUK_MPRO_KODE,
                    'namaProduk' => !empty($row->NAMA_PRODUK) ? $row->NAMA_PRODUK : '',
                    'isAktif' => $row->MPPR_ISAKTIF,
                    'formasiTindakan' => $row->REF_FRM_TND_RFTIND_KD,
                    'jenis' => $jenis,
                    'jenisShift' => $jenis_shift,
                    'jenisKetenagakerjaan' => $jenis_ketenagakerjaan,
                );
            }
            respon_api(200, $re_data);
        }
    }

    public function ajax_list()
    {
        $list = $this->map_pemeriksaan_produk_model->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $key) {
            $no++;
            $row = array();

            $row[] = $key->MPPR_ID;
            $row[] = $key->MPPR_NAMA;
            $row[] = $key->RJPLY_NAMA;
            $row[] = $key->RKPL_NAMA;
            $row[] = $key->MPRO_NAMA;
            $row[] = $key->RFTIND_NAMA;
            if ($key->MPPR_ISAKTIF == 0) {
                $row[] = '<span class="label label-important">Nonaktif</span>';
            } else {
                $row[] = '<span class="label label-success">Aktif</span>';
            }
            $row[] = $key->MPPR_ID;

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

    function get_list_pegawai()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->map_pemeriksaan_produk_model->getListPegawai($key);
        respon_api(200, $data);
    }

    function get_list_produk()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->map_pemeriksaan_produk_model->getListProduk($key);
        respon_api(200, $data);
    }

    function generateKode()
    {
        $kode = 0;
        do {
            $kode++;
            $isvalid = $this->map_pemeriksaan_produk_model->isValidKode($kode);
        } while (!$isvalid);
        respon_api(200, $kode);
    }
}
