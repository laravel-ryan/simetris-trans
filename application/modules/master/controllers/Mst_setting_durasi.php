<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_setting_durasi extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('pelayanan_irj_helper', 'all_registrasi_helper'));
        $model = array(
            'menu_model',
            'master/mst_setting_durasi_model',
            'pelayanan/global_pelayanan_model');
        $this->load->model($model);
        $this->load->library('form_validation');
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $this->render('view_mst_setting_durasi', '', $this->menu, FALSE);
    }

    /**
     * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
     * @global view_mst_setting_durasi_produk_operasi
     * @internal load setting durasi produk
     * @since 7/24/2014
     * @return type
     */
    public function loadSettingDurasiProdukOperasi() {
        $response = array(
            'valid' => false,
            'data' => NULL
        );
        if (isset($_POST['kodeProduk'])) {
            $response['valid'] = true;
            $data = array();
            $param = array(
                'kodeProduk' => !empty($_POST['kodeProduk']) ? ($_POST['kodeProduk']) : '',
                'kodeStatus' => isset($_POST['statusSetting']) ? ($_POST['statusSetting']) : ''
            );
            $dataResult = $this->mst_setting_durasi_model->loadSettingDurasiProdukOperasi($param);
            if ($dataResult != FALSE) {
                foreach ($dataResult->result() as $row) {
                    $isCheked = false;
                    if ($row->MOTOPR_ISAKTIF == '1') {
                        $isCheked = true;
                    }
                    $data[] = array(
                        'kodeSetting' => !empty($row->MOTOPR_KODE) ? ($row->MOTOPR_KODE) : '',
                        'kodeProduk' => !empty($row->MPRO_KODE) ? ($row->MPRO_KODE) : '',
                        'namaProduk' => !empty($row->MPRO_NAMA) ? ($row->MPRO_NAMA) : '',
                        'nama' => !empty($row->MOTOPR_NAMA) ? ($row->MOTOPR_NAMA) : '',
                        'keterangan' => !empty($row->MOTOPR_KETERANGAN) ? ($row->MOTOPR_KETERANGAN) : '',
                        'estimasi' => !empty($row->MOTOPR_ESTIMASI_WAKTU) ? ($row->MOTOPR_ESTIMASI_WAKTU) : '',
                        'isAktif' => $isCheked,
                        'lastUpdate' => !empty($row->MOTOPR_LASTUPDATE) ? ($row->MOTOPR_LASTUPDATE) : '',
                        'userUpdate' => !empty($row->MOTOPR_USERUPDATE) ? ($row->MOTOPR_USERUPDATE) : '',
                        'statusEdit' => '0'
                    );
                }
            }
            $response['data'] = $data;
        }
        echo json_encode($response);
    }

    /**
     * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
     * @global view_mst_setting_durasi_produk_operasi
     * @internal save setting durasi produk
     * @since 7/24/2014
     * @return type
     */
    public function saveSettingDurasi() {
        $response = array(
            'valid' => false,
            'sukses' => false
        );
        if (!empty($_POST['data'])) {
            $response['valid'] = true;
            $save = $this->mst_setting_durasi_model->saveSettingDurasi($_POST['data']);
            if ($save == TRUE) {
                $response['sukses'] = true;
            }
        }
        echo json_encode($response);
    }

    function cariNamaTindakanOp() {
        if (!empty($_GET['key'])) {
            $key = $_GET['key'];
            $query = $this->mst_setting_durasi_model->getNamaTindakanOp($key);
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $data[] = array(
                        'id' => $row->MPRO_KODE,
                        'text' => $row->MPRO_NAMA,
                        'kodeEstimasi' => !empty($row->MOTOPR_KODE) ? ($row->MOTOPR_KODE) : '',
                        'namaEstimasi' => !empty($row->MOTOPR_NAMA) ? ($row->MOTOPR_NAMA) : '',
                        'ketEstimasi' => !empty($row->MOTOPR_KETERANGAN) ? ($row->MOTOPR_KETERANGAN) : '',
                        'waktuEstimasi' => !empty($row->MOTOPR_ESTIMASI_WAKTU) ? ($row->MOTOPR_ESTIMASI_WAKTU) : ''
                    );
                }
            } else {
                $data[] = array("id" => 0, "text" => 'tidak ada data yang cocok',
                    'kodeEstimasi' => '',
                    'namaEstimasi' => '',
                    'ketEstimasi' => '',
                    'waktuEstimasi' => ''
                );
            }
            echo json_encode($data);
        }
    }

}