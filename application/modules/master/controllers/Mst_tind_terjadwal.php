<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_tind_terjadwal extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $model = array('menu_model', 'master/Mst_tind_terjadwal_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index()
    {
        $this->menu['active'] = 3;
        $data['reftindTerjadwal']=  $this->Mst_tind_terjadwal_model->getRefTindakanTerjadwal();
        $data['refhari'] = $this->Mst_tind_terjadwal_model->get_ref_hari();
        $data['refcarabayar']= $this->Mst_tind_terjadwal_model->get_ref_cara_bayar();
        $data['refunitinstalasi']=$this->Mst_tind_terjadwal_model->get_ref_unit_instalasi();
        $data['refkodeproduk']=$this->Mst_tind_terjadwal_model->get_ref_kode_produk();
        $data['refprogunggulan']=$this->Mst_tind_terjadwal_model->get_ref_prog_unggulan();
         $data['refalatmedis']=$this->Mst_tind_terjadwal_model->get_alat_medis();
        // echo json_encode(['data' =>  $data['refumum']]);
        // $this->menu['bootstrap3'] = TRUE;
        $this->render('master/view_tind_terjadwal', $data, $this->menu);
    }
    public function get_data_per_tanggal() {
        $data = $this->Mst_tind_terjadwal_model->get_data_per_tanggal();
        $carabayar =  $this->Mst_tind_terjadwal_model->get_ref_cara_bayar();  
        $cb_lookup = [];
       
         if (is_array($carabayar) && !empty($carabayar)) {
            foreach ($carabayar as $cb) {
                $cb_lookup[$cb['KODE']] = [
                    'KODE' => $cb['KODE'],
                    'NAMA' => $cb['NAMA'],
                    'AKTIF' => $cb['AKTIF']
                ];
            }
        }

        // Process and insert UNIT_NAMA into data
        foreach ($data as &$value) {
            
            $cb_nama = [];
            $cb_kode = $value['REF_CARA_BAYAR_RCB_KODE'];
            if (strpos($cb_kode, '|') !== false) {
                $codes = explode('|', $cb_kode);
                foreach ($codes as $code) {
                    $code = trim($code);
                    if (isset($cb_lookup[$code])) {
                        $cb_nama[] = $cb_lookup[$code];
                    }
                }
            } else {
                // Handle single code
                $code = trim($cb_kode);
                if (isset($cb_lookup[$code])) {
                    $cb_nama[] = $cb_lookup[$code];
                }
            }
            $value['CBY_NAMA'] = $cb_nama;
        }
        echo json_encode(['data' => $data]);
    }
    public function get_data_umum() {
        $unit_instalasi = $this->Mst_tind_terjadwal_model->getUnitInstalasi();
        $data = $this->Mst_tind_terjadwal_model->get_data_umum();     
        $carabayar =  $this->Mst_tind_terjadwal_model->get_ref_cara_bayar();          
         // Create a lookup array for unit instalasi by KODE
        $unit_lookup = [];
        $cb_lookup = [];
        if (is_array($unit_instalasi) && !empty($unit_instalasi)) {
            foreach ($unit_instalasi as $unit) {
                $unit_lookup[$unit['KODE']] = [
                    'KODE' => $unit['KODE'],
                    'NAMA' => $unit['NAMA'],
                    'AKTIF' => $unit['AKTIF']
                ];
            }
        }
         if (is_array($carabayar) && !empty($carabayar)) {
            foreach ($carabayar as $cb) {
                $cb_lookup[$cb['KODE']] = [
                    'KODE' => $cb['KODE'],
                    'NAMA' => $cb['NAMA'],
                    'AKTIF' => $cb['AKTIF']
                ];
            }
        }

        // Process and insert UNIT_NAMA into data
        foreach ($data as &$value) {
            $unit_nama = [];
            $mins_kode = $value['MST_UNIT_INSTALASI_MINS_KODE'];
            $cb_nama = [];
            $cb_kode = $value['REF_CARA_BAYAR_RCB_KODE'];
            // Check if the value contains pipe-separated codes
            if (strpos($mins_kode, '|') !== false) {
                $codes = explode('|', $mins_kode);
                foreach ($codes as $code) {
                    $code = trim($code);
                    if (isset($unit_lookup[$code])) {
                        $unit_nama[] = $unit_lookup[$code];
                    }
                }
            } else {
                // Handle single code
                $code = trim($mins_kode);
                if (isset($unit_lookup[$code])) {
                    $unit_nama[] = $unit_lookup[$code];
                }
            }
            $value['UNIT_NAMA'] = $unit_nama;
            if (strpos($cb_kode, '|') !== false) {
                $codes = explode('|', $cb_kode);
                foreach ($codes as $code) {
                    $code = trim($code);
                    if (isset($cb_lookup[$code])) {
                        $cb_nama[] = $cb_lookup[$code];
                    }
                }
            } else {
                // Handle single code
                $code = trim($cb_kode);
                if (isset($cb_lookup[$code])) {
                    $cb_nama[] = $cb_lookup[$code];
                }
            }
            $value['CBY_NAMA'] = $cb_nama;
        }
        echo json_encode(['data' => $data]);
    }
    public function get_data_hari() {
        $data = $this->Mst_tind_terjadwal_model->get_data_hari();
        $carabayar =  $this->Mst_tind_terjadwal_model->get_ref_cara_bayar();  
        $cb_lookup = [];
       
         if (is_array($carabayar) && !empty($carabayar)) {
            foreach ($carabayar as $cb) {
                $cb_lookup[$cb['KODE']] = [
                    'KODE' => $cb['KODE'],
                    'NAMA' => $cb['NAMA'],
                    'AKTIF' => $cb['AKTIF']
                ];
            }
        }

        // Process and insert UNIT_NAMA into data
        foreach ($data as &$value) {
            
            $cb_nama = [];
            $cb_kode = $value['REF_CARA_BAYAR_RCB_KODE'];
            if (strpos($cb_kode, '|') !== false) {
                $codes = explode('|', $cb_kode);
                foreach ($codes as $code) {
                    $code = trim($code);
                    if (isset($cb_lookup[$code])) {
                        $cb_nama[] = $cb_lookup[$code];
                    }
                }
            } else {
                // Handle single code
                $code = trim($cb_kode);
                if (isset($cb_lookup[$code])) {
                    $cb_nama[] = $cb_lookup[$code];
                }
            }
            $value['CBY_NAMA'] = $cb_nama;
        }
        echo json_encode(['data' => $data]);
    }
    public function get_data_ref_tindakan() {
        $kode = $this->input->post('RJTRST_KODE');
        $data = $this->Mst_tind_terjadwal_model->getRefTindakanTerjadwal( $kode);
        echo json_encode(['data' => $data]);
    }
    public function get_data_per_alat() {
        $kode = $this->input->post('KODE');
        $data = $this->Mst_tind_terjadwal_model->get_data_alat( $kode);
        $carabayar =  $this->Mst_tind_terjadwal_model->get_ref_cara_bayar();  
        $cb_lookup = [];
       
         if (is_array($carabayar) && !empty($carabayar)) {
            foreach ($carabayar as $cb) {
                $cb_lookup[$cb['KODE']] = [
                    'KODE' => $cb['KODE'],
                    'NAMA' => $cb['NAMA'],
                    'AKTIF' => $cb['AKTIF']
                ];
            }
        }

        // Process and insert UNIT_NAMA into data
        foreach ($data as &$value) {
            
            $cb_nama = [];
            $cb_kode = $value['REF_CARA_BAYAR_RCB_KODE'];
            if (strpos($cb_kode, '|') !== false) {
                $codes = explode('|', $cb_kode);
                foreach ($codes as $code) {
                    $code = trim($code);
                    if (isset($cb_lookup[$code])) {
                        $cb_nama[] = $cb_lookup[$code];
                    }
                }
            } else {
                // Handle single code
                $code = trim($cb_kode);
                if (isset($cb_lookup[$code])) {
                    $cb_nama[] = $cb_lookup[$code];
                }
            }
            $value['CBY_NAMA'] = $cb_nama;
        }
        echo json_encode(['data' => $data]);
    }

    public function get_by_id_per_tanggal() {
        $kode = $this->input->post('STRSTPT_KODE');
        $data = $this->Mst_tind_terjadwal_model->get_data_per_tanggal($kode);
        echo json_encode($data);
    }
    public function get_by_id_per_hari()
    {
        $kode = $this->input->post('STRSTH_KODE');
        $data = $this->Mst_tind_terjadwal_model->get_data_hari(array('kode' => $kode));
        echo json_encode($data);
    }
     public function get_by_id_tind_terjadwal()
    {
        $kode = $this->input->post('STRSTPT_KODE');
        $data = $this->Mst_tind_terjadwal_model->get_data_umum($kode);
        echo json_encode($data);
    }

    public function save_tind_tjad_tgl()
    {   
        $this->output->set_content_type('application/json');
        $data = $this->input->post();
        $result = $this->Mst_tind_terjadwal_model->save_tind_tjad_tgl($data);
        $response = [
            'success' => $result ? true : false,
            'message' => $result ? 'Data saved successfully' : 'Failed to save data',
            'data' => null
        ];
        
        echo json_encode($response);
    }
    public function save_tind_tjad_hari()
    {
        $this->output->set_content_type('application/json');
        $data = $this->input->post();
        // validasi hari
        if($data['TIND_RS_TERJDW_KODE']){
            $oldData = $this->Mst_tind_terjadwal_model->get_data_hari(array('kode_notincluded' => $data['STRSTH_KODE'], 'kode_tind_terjadwal'=>$data['TIND_RS_TERJDW_KODE']));
            foreach ($oldData as &$value) {
                if( $value['STRSTH_ISAKTIF'] == '1' && $data['STRSTH_STATUS_SETTING'] == '1'){
                    if($value['STRSTH_STATUS_SETTING'] == '2'){
                        $response = [
                            'success' =>  false,
                            'message' => 'Perhatian, anda memiliki seting hari yang berlawanan perlakuan, harap non aktifkan terlebih dahulu untuk melanjutkan.',
                            'data' => null
                        ];
                        echo json_encode($response);
                        exit();
                    }
                }else if( $value['STRSTH_ISAKTIF'] == '1' && $data['STRSTH_STATUS_SETTING'] == '2'){
                    if($value['STRSTH_STATUS_SETTING'] == '1'){
                        $response = [
                            'success' =>  false,
                            'message' => 'Perhatian, anda memiliki seting hari yang berlawanan perlakuan, harap non aktifkan terlebih dahulu untuk melanjutkan.',
                            'data' => null
                        ];
                        echo json_encode($response);
                        exit();
                    }
                }
            }

          
        }
        $result = $this->Mst_tind_terjadwal_model->save_tind_tjad_hari($data);
        $response = [
            'success' => $result ? true : false,
            'message' => $result ? 'Data saved successfully' : 'Failed to save data',
            'data' => null
        ];
        
        echo json_encode($response);
    }
    public function save_ref_tind_tjad()
    {
        $this->output->set_content_type('application/json');
        $data = $this->input->post();

        $result = $this->Mst_tind_terjadwal_model->save_ref_tind_tjad($data);
        $response = [
            'success' => $result['success'] ? true : false,
            'message' => $result['success'] ? 'Data saved successfully' : 'Failed to save data',
            'id' => $result['id'],
            'data' => $result
        ];
        
        echo json_encode($response);
    }
     public function save_alat_medis_rs()
    {
        $this->output->set_content_type('application/json');
        $data = $this->input->post();
        // if(empty($data['MAMTRSJ_BUFFER'])){
        //     $response = [
        //         'success' =>  false,
        //         'message' => 'Buffer wajib diisi',
        //         'data' => null
        //     ];
        //     echo json_encode($response);
        //     exit();
        // }
        $result = $this->Mst_tind_terjadwal_model->save_alat_medis_tind($data);
        $response = [
            'success' => $result ? true : false,
            'message' => $result ? 'Data saved successfully' : 'Failed to save data',
            'data' => null
        ];
        
        echo json_encode($response);
    }
    public function get_list_mst_produk()
    {
        $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
        $data = $this->Mst_tind_terjadwal_model->get_list_mst_produk($key);
        $response = [
            'success' => $result ? true : false,
            'message' => $result ? 'Data saved successfully' : 'Failed to save data',
            'data' => $data
        ];
        
        echo json_encode($response);
    }
     public function save_tind_tjad_general()
    {
        $this->output->set_content_type('application/json');
        $data = $this->input->post();

        // Validation for required fields
        $required_fields = [
            // 'STRST_KODE' => 'Kode Tindakan',
            'STRST_NAMA_TINDAKAN' => 'Nama Tindakan',
            'STRST_TGL_AWAL' => 'Tanggal Awal',
            'STRST_TGL_AKHIR' => 'Tanggal Akhir',
            'STRST_STATUS_DOKTER' => 'Status Dokter',
            'MST_UNIT_INSTALASI_MINS_KODE' => 'Kode Unit Instalasi',
            'STRST_JENIS_PENJADWALAN' => 'Jenis Penjadwalan',
        ];
        
        $validation_errors = [];
        
        foreach ($required_fields as $field => $label) {
            if (empty($data[$field])) {
                $validation_errors[] = $label . ' harus diisi';
            }
        }
        
        // If validation fails, return error response
        if (!empty($validation_errors)) {
            $response = [
                'success' => false,
                'message' => 'Validasi gagal: ' . implode(', ', $validation_errors),
                'data' => null
            ];
            echo json_encode($response);
            return;
        }
        
        // Checkbox field validation - set to 0 if empty, 1 if not empty
        $checkbox_fields = [
            'STRST_IS_AKTIF',
            'STRST_IS_SEMUA_TIND_UNIT',
            'STRST_IS_ALLOW_CITO',
            'STRST_IS_ALLOW_WO_IRNA',
            'STRST_IS_MENGGUNAKAN_ALAT',
            'STRST_IS_KONTROL_DOKTER',
            'STRST_IS_KIRIM_NOTIFIKASI',
            'STRST_IS_ADA_JADWAL',
            // 'STRST_IS_MASA_TRANSISI'
        ];
        
        foreach ($checkbox_fields as $field) {
            $data[$field] = empty($data[$field]) ? 0 : 1;
        }
        
        // Numeric field validation - set to 0 if empty
        $numeric_fields = [
            'STRST_HARI_KE_DEFAULT',
            'STRST_HARI_KIRIM_NOTIFIKASI',
            'STRST_DEFAULT_JML_TINDAKAN',
            'STRST_MIN_SEMI_CITO',
            'STRST_MIN_REGULER',
        ];
        
        foreach ($numeric_fields as $field) {
            if (empty($data[$field]) || !is_numeric($data[$field])) {
                $data[$field] = 0;
            }
        }
        
        // String field validation - set to empty string if not provided
        $string_fields = [
            'MST_UNIT_INSTALASI_MINS_KODE',
            'MST_PRODUK_MPRO_KODE',
            'MST_UNIT_INST_MINS_KD_KONTROL',
            'REF_PROG_UNGG_RS_RPURS_KODE',
            'REF_JNS_TIND_RS_JDW_RJTRST_KOD',
            'STRST_GROUP_TINDAKAN',
            'STRST_JENIS_PENJADWALAN',
            'STRST_STATUS_DOKTER',
            'STRST_JENIS_ANTRIAN',
            'MST_UNIT_INST_MINS_KODE_DEFAU',
            'REF_CARA_BAYAR_RCB_KODE'
        ];
        
        foreach ($string_fields as $field) {
            if (!isset($data[$field])) {
                $data[$field] = '';
            }
        }
        
        // Date validation
        if (!empty($data['STRST_TGL_AWAL']) && !empty($data['STRST_TGL_AKHIR'])) {
            // Validate date format (YYYY-MM-DD)
            $date_pattern = '/^\d{4}-\d{2}-\d{2}$/';
            if (!preg_match($date_pattern, $data['STRST_TGL_AWAL']) || !preg_match($date_pattern, $data['STRST_TGL_AKHIR'])) {
                $response = [
                    'success' => false,
                    'message' => 'Format tanggal tidak valid. Gunakan format YYYY-MM-DD.',
                    'data' => null
                ];
                log_message('error', 'Invalid date format: ' . $data['STRST_TGL_AWAL'] . ' / ' . $data['STRST_TGL_AKHIR']);
                echo json_encode($response);
                return;
            }

            try {
                // Parse dates using DateTime
                $tgl_awal = new DateTime($data['STRST_TGL_AWAL']);
                $tgl_akhir = new DateTime($data['STRST_TGL_AKHIR']);

                // Compare dates
                if ($tgl_awal > $tgl_akhir) {
                    $response = [
                        'success' => false,
                        'message' => 'Tanggal awal tidak boleh lebih besar dari tanggal akhir',
                        'data' => null
                    ];
                    echo json_encode($response);
                    return;
                }
            } catch (Exception $e) {
                // Handle invalid date parsing
                log_message('error', 'Date parsing error: ' . $e->getMessage());
                $response = [
                    'success' => false,
                    'message' => 'Tanggal tidak dapat diproses. Pastikan tanggal valid.',
                    'data' => null
                ];
                echo json_encode($response);
                return;
            }
        } else {
            $response = [
                'success' => false,
                'message' => 'Tanggal awal atau tanggal akhir tidak boleh kosong',
                'data' => null
            ];
            echo json_encode($response);
            return;
        }
        $result = $this->Mst_tind_terjadwal_model->save_tind_tjad_general($data);
        $response = [
            'success' => $result ? true : false,
            'message' => $result ? 'Data saved successfully' : 'Failed to save data',
            'data' => null
        ];
        
        echo json_encode($response);
    }

}