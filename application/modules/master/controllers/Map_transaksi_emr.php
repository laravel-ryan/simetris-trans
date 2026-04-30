<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_transaksi_emr extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $model = array('map_transaksi_emr_model');
        $this->load->helper(['mst_produk_helper']);
        $this->load->library('form_validation');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index()
    {
        $this->menu['active'] = 3;
        $this->menu['jenis_pelayanan'] = $this->map_transaksi_emr_model->getListJenisPelayanan();
        $this->menu['unit_instalasi'] = $this->map_transaksi_emr_model->getListMasterUnitInstalasi();
        $this->render('view_map_transaksi_emr', null, $this->menu);
    }

    public function save()
    {
        $error = [];
        $post = $this->input->post(null, true);
        if ($this->input->is_ajax_request()) {
            $this->form_validation->set_rules('aksi', 'aksi', 'required');
            $this->form_validation->set_rules('transaksiemr', 'transaksiemr', 'required');
            $this->form_validation->set_rules('jenis', 'jenis', 'required');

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

            if (!empty($_POST['isRequired'])) {
                $required = 1;
            } else {
                $required = 0;
            }

            $jenispelayanan = "";
            if (!empty($post['jenispelayanan'])) {
                $jenispelayanan = implode('|', $post['jenispelayanan']);
            }

            $unitinstalasi = "";
            if (!empty($post['unitinstalasi'])) {
                $unitinstalasi = implode('|', $post['unitinstalasi']);
            }

            $data_set = array(
                'REF_JENIS_PELAYANAN_RJPLY_KODE' => $jenispelayanan,
                'MST_UNIT_INSTALASI_MINS_KODE' => $unitinstalasi,
                'REF_TRANS_EMR_RTE_KODE' => $post['transaksiemr'],
                'MST_KAT_EMR_MKEMR_KODE' => $post['kategoriemr'],
                'MTE_JENIS' => $post['jenis'],
                'MTE_FILE_NAME' => $post['filename'],
                'MST_DIV_PLY_MDPLY_KODE' => $post['divisipelayanan'],
                'MTE_FILE_NAME_VIEW' => $post['filenameview'],
                'MTE_IS_REQUIRED' => $required,
                'MST_MODUL_MM_ID' => $post['mastermodul'],
                'MST_SMF_MSMF_KODE' => $post['mastersmf'],
                'MTE_ISAKTIF' => $status,
                'MTE_USERUPDATE' => $this->session->userdata('userid'),
            );

            if ($post['aksi'] == 'create') {
                $insertid = $this->db->query('SELECT SC_MAP_TRANSAKSI_EMR.nextval FROM DUAL')->row()->NEXTVAL;
                $data_set['MTE_KODE'] = $insertid;

                $insert = $this->map_transaksi_emr_model->insert($data_set);
                if ($insert) {
                    respon_api(200, null, 'Data mapping transaksi emr berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    respon_api(400, null, $error);
                }
            } else if ($post['aksi'] == 'update') {
                $id = $post['inputKode'];

                $update = $this->map_transaksi_emr_model->update($data_set, $id);
                if ($update) {
                    respon_api(200, null, 'Data mapping transaksi emr berhasil diubah');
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
            $delete = $this->map_transaksi_emr_model->delete($id);
            if ($delete) {
                respon_api(200, null, 'Data mapping transaksi emr berhasil berhasil dihapus');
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
            $map = $this->map_transaksi_emr_model->get_map_transaksi_emr($id);
            foreach ($map->result() as $row) {
                $arr_jenis_pelayanan = explode("|", $row->REF_JENIS_PELAYANAN_RJPLY_KODE);
                $arr_unit_instalasi = explode("|", $row->MST_UNIT_INSTALASI_MINS_KODE);

                $re_data = array(
                    'kode' => $row->MTE_KODE,
                    'jenispelayanan' => $arr_jenis_pelayanan,
                    'unitinstalasi' => $arr_unit_instalasi,
                    'transaksiemr' => $row->REF_TRANS_EMR_RTE_KODE,
                    'tekstransaksiemr' => ($row->RTE_NAMA ?? ""),
                    'kategoriemr' => ($row->MST_KAT_EMR_MKEMR_KODE ?? ""),
                    'tekskategoriemr' => ($row->MKEMR_LABEL ?? ""),
                    'jenis' => $row->MTE_JENIS,
                    'filename' => $row->MTE_FILE_NAME,
                    'divisipelayanan' => $row->MST_DIV_PLY_MDPLY_KODE,
                    'teksdivisipelayanan' => ($row->MDPLY_NAMA ?? ""),
                    'filenameview' => $row->MTE_FILE_NAME_VIEW,
                    'mastermodul' => $row->MST_MODUL_MM_ID,
                    'teksmastermodul' => ($row->MM_NAMA ?? ""),
                    'mastersmf' => $row->MST_SMF_MSMF_KODE,
                    'teksmastersmf' => ($row->MSMF_NAMA ?? ""),
                    'isRequired' => $row->MTE_IS_REQUIRED,
                    'isAktif' => $row->MTE_ISAKTIF,
                );
            }
            respon_api(200, $re_data);
        }
    }

    public function ajax_list()
    {
        $list = $this->map_transaksi_emr_model->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $key) {
            $no++;
            $row = array();

            $jenis_pelayanan = [];
            $arr_jenis_pelayanan = explode("|", $key->REF_JENIS_PELAYANAN_RJPLY_KODE);
            foreach ($arr_jenis_pelayanan as $v) {
                $data_jenis_pelayanan = $this->db->where("RJPLY_KODE", $v)->get("REF_JENIS_PELAYANAN", $v)->row();
                $jenis_pelayanan[] = $data_jenis_pelayanan->RJPLY_NAMA;
            }

            $unit_instalasi = [];
            $arr_unit_instalasi = explode("|", $key->MST_UNIT_INSTALASI_MINS_KODE);
            foreach ($arr_unit_instalasi as $v) {
                $data_unit_instalasi = $this->db->where("MINS_KODE", $v)->get("MST_UNIT_INSTALASI")->row();
                $unit_instalasi[] = $data_unit_instalasi->MINS_NAMA;
            }

            $row[] = $key->MTE_KODE;
            $row[] = array_to_human_readable($jenis_pelayanan);
            $row[] = array_to_human_readable($unit_instalasi);
            $row[] = $key->RTE_NAMA;
            $row[] = $key->MKEMR_LABEL;
            $row[] = $this->v_generate_jenis($key->MTE_JENIS);
            $row[] = $key->MTE_FILE_NAME;
            $row[] = $key->MTE_FILE_NAME_VIEW;
            $row[] = $key->MDPLY_NAMA . " - " . $key->MUI2_NAMA;
            $row[] = $key->MM_NAMA;
            $row[] = $key->MSMF_NAMA;
            if ($key->MTE_IS_REQUIRED == 0) {
                $row[] = '<span class="label label-important">Tidak</span>';
            } else {
                $row[] = '<span class="label label-success">Ya</span>';
            }
            if ($key->MTE_ISAKTIF == 0) {
                $row[] = '<span class="label label-important">Nonaktif</span>';
            } else {
                $row[] = '<span class="label label-success">Aktif</span>';
            }
            $row[] = $key->MTE_KODE;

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

    function get_list_ref_transaksi_emr()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->map_transaksi_emr_model->getListRefTransaksiEmr($key);
        respon_api(200, $data);
    }

    function get_list_master_kategori_emr()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->map_transaksi_emr_model->getListMasterKategoriEmr($key);
        respon_api(200, $data);
    }

    function get_list_divisi_pelayanan()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->map_transaksi_emr_model->getListDivisiPelayanan($key);
        respon_api(200, $data);
    }

    function get_list_master_modul()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->map_transaksi_emr_model->getListMasterModel($key);
        respon_api(200, $data);
    }

    function get_list_master_smf()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->map_transaksi_emr_model->getListMasterSmf($key);
        respon_api(200, $data);
    }

    function v_generate_jenis($kode)
    {
        // "1"= template,"2"=file, "3"= file kemudian template, "4"= template kemudian file
        switch ($kode) {
            case 1:
                return "Template";

            case 2:
                return "File";

            case 3:
                return "File Kemudian Template";

            case 4:
                return "Template Kemudian File";

            default:
                return "";
        }
    }
}
