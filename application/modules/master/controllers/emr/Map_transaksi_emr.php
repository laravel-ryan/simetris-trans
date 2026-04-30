<?php
/*
by          : Deffi Alfiani M
Email       : deffiam@gmail.com
*/

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_transaksi_emr extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $model = array('master/emr/map_transaksi_emr_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'Mapping Transaksi EMR';
        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
        $this->info = array(
            'title' => 'MAPPING TRANSAKSI EMR',
        );
    }

    public function index() {
        $data = array();
        $dataTransaksi = $this->map_transaksi_emr_model->get_list_mapping_transaksi_emr();

        $data['info'] = $this->info;
        $data['transaksi'] = json_encode($dataTransaksi);
        $data['jenisPelayanan'] = $this->map_transaksi_emr_model->get_list_jenis_pelayanan();
        $data['instalasi'] = $this->map_transaksi_emr_model->get_list_instalasi();
        $data['transaksiEMR'] = $this->map_transaksi_emr_model->get_list_transaksiEMR();
        $data['kategoriEMR'] = $this->map_transaksi_emr_model->get_list_kategoriEMR();
        $data['divisi'] = $this->map_transaksi_emr_model->get_list_divisi();
        $data['modul'] = $this->map_transaksi_emr_model->get_list_modul();
        $this->render('master/emr/map_transaksi_emr', $data, $this->menu, false);
    }

    public function load_mapping_by_id() {
        $response = array(
            'msg' => '',
            'data' => NULL
        );

        if (!empty($_POST['params']['idMap'])) {
            $idMap = $_POST['params']['idMap'];
            $data = $this->map_transaksi_emr_model->get_mapping_transaksi_emr_by_id($idMap);
            if (!empty($data)) {
                $response['data'] = $data;
            } else {
                $response['msg'] = 'Data tidak ditemukan';
            }
        } else {
            $response['msg'] = 'Id template kosong';
        }
        echo json_encode($response);
    }

    public function load_mapping() {
        $response = array(
            'msg' => '',
            'data' => NULL
        );

        $data = $this->map_transaksi_emr_model->get_list_mapping_transaksi_emr();
        if (!empty($data)) {
            $response['data'] = $data;
        } else {
            $response['msg'] = 'Data tidak ditemukan';
        }

        echo json_encode($response);
    }

    public function load_instalasi() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $list_instalasi = $this->map_transaksi_emr_model->get_list_instalasi_by_jenis_pelayanan($key);

            echo '<option value="" selected>...</option>';
            foreach ($list_instalasi as $row) {
                echo '<option value="' . $row->MINS_KODE . '">'  . $row->MINS_KODE . "&nbsp &nbsp &nbsp &nbsp &nbsp" . $row->MINS_NAMA . '</option>';
            }
        }
    }

    public function load_divisi() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $huruf = ($_POST['huruf']);
            $list_divisi = $this->map_transaksi_emr_model->get_list_divisi_by_instalasi($key, $huruf);

            echo '<option value="" selected>...</option>';
            foreach ($list_divisi as $row) {
                echo '<option value="' . $row->MDPLY_KODE . '">'  . $row->MST_UNIT_INS_MINS_KODE . "&nbsp &nbsp &nbsp &nbsp &nbsp" . $row->MDPLY_NAMA . '</option>';
            }
        }
    }

    public function save_mapping_emr() {
        $result = array(
            'idMap' => NULL,
            'status' => 0,
            'msg' => ''
        );

        $this->load->library('form_validation');
        $temp = !empty($_POST['temp']) ? $_POST['temp'] : NULL;
        $this->form_validation->set_rules('temp[inputJenisPelayanan]', 'JENIS PELAYANAN', 'required');
        $this->form_validation->set_rules('temp[inputInstalasi]', 'INSTALASI', 'required');
        $this->form_validation->set_rules('temp[inputTransaksiEMR]', 'TRANSAKSI EMR', 'required');
        $formDinamisYa = !empty($temp['inputFormDinamisYa']) ? '1' : '0';
        $formDinamisTidak = !empty($temp['inputFormDinamisTidak']) ? '1' : '0';
        $kategoriEMR = !empty($temp['inputKategoriEMR']) ? $temp['inputKategoriEMR'] : NULL;
        $namaFile = !empty($temp['inputNamaFile']) ? $temp['inputNamaFile'] : NULL;
        if ($formDinamisYa == '1') {            
            $this->form_validation->set_rules('temp[inputKategoriEMR]', 'KATEGORI EMR', 'required');
            if ($namaFile != NULL){
                $this->form_validation->set_rules('temp[inputNamaFile]', 'NAMA FILE', 'not required');
            }            
        } 
        if ($formDinamisTidak == '1') {
            $this->form_validation->set_rules('temp[inputNamaFile]', 'NAMA FILE', 'required');
            if ($kategoriEMR != NULL){
                $this->form_validation->set_rules('temp[inputKategoriEMR]', 'KATEGORI EMR', 'not required');
            }
        } 
        
        
        if ($this->form_validation->run() == TRUE) {
            $userId = $this->session->userdata('userid');
            $jenisPelayanan = !empty($temp['inputJenisPelayanan']) ? $temp['inputJenisPelayanan'] : NULL;
            $instalasi = !empty($temp['inputInstalasi']) ? $temp['inputInstalasi'] : NULL;
            $transaksiEMR = !empty($temp['inputTransaksiEMR']) ? $temp['inputTransaksiEMR'] : NULL;
            $divisi = !empty($temp['inputDivisi']) ? $temp['inputDivisi'] : NULL;
            $lihatNamaFile = !empty($temp['inputLihatNamaFile']) ? $temp['inputLihatNamaFile'] : NULL;
            $modul = !empty($temp['inputModul']) ? $temp['inputModul'] : NULL;
            $isRequired = !empty($temp['inputIsRequired']) ? '1' : '0';
            $isAktif = !empty($temp['inputIsAktif']) ? '1' : '0';
            if ($formDinamisYa == '1') {
                $jenis = '1';
            } else if ($formDinamisTidak == '1') {
                $jenis = '2';
            } else {
                $jenis = NULL;
            }

            $newMapTran = array(
                'REF_JENIS_PELAYANAN_RJPLY_KODE' => $jenisPelayanan,
                'MST_UNIT_INSTALASI_MINS_KODE' => $instalasi,
                'REF_TRANS_EMR_RTE_KODE' => $transaksiEMR,
                'MST_KAT_EMR_MKEMR_KODE' => $kategoriEMR,
                'MTE_FILE_NAME' => $namaFile,                
                'MST_DIV_PLY_MDPLY_KODE' => $divisi,
                'MTE_FILE_NAME_VIEW' => $lihatNamaFile,
                'MST_MODUL_MM_ID' => $modul,
                'MTE_IS_REQUIRED' => $isRequired,
                'MTE_ISAKTIF' => $isAktif,
                'MTE_JENIS' => $jenis,
                'MTE_USERUPDATE' => $userId
            );



            if (!empty($temp['inputIdMapping'])) {
                $idMap = $temp['inputIdMapping'];
                $result = $this->map_transaksi_emr_model->update_map_emr($idMap, $newMapTran);
            } else {
                $result['msg'] = $idMap;
                $result = $this->map_transaksi_emr_model->create_map_emr($newMapTran);
            }
        } else {
            $result['idMap'] = $temp['inputIdMapping'];
            $result['msg'] = validation_errors();
        }

        echo json_encode($result);
    }
}
