<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class Mst_shift_group_pegawai extends MY_Controller {

        public function __construct() {
                parent::__construct();
                //$this->load->helper(array('all_registrasi_helper', 'sdm_helper'));
                $model = array('menu_model', 'sdm/mst_shift_group_pegawai_model');
                $this->load->model($model);
                $this->menu['top_menu'] = TRUE;
        }

        public function index() {
                $data[''] = '';
                $dataHari = array();
                $dataNamaHari = array();

                $listHari = $this->mst_shift_group_pegawai_model->getAllHari();
                if ($listHari->num_rows() > 0) {
                        foreach ($listHari->result() as $row) {
                                $dataHari[] = array(
                                        "HARIKODE" => $row->RHARI_KODE,
                                        "HARITEXT" => $row->RHARI_NAMA
                                );

                                $dataNamaHari[] = $row->RHARI_NAMA;
                        }
                }

                $data['dataHari'] = json_encode($dataHari);
                $data['dropdownNamaHari'] = json_encode($dataNamaHari);


                $this->render('sdm/view_mst_shift_group_pegawai', $data, $this->menu);
        }

        public function getDataJenisShift() {
                $response = array(
                        'dataJenisShift' => array()
                );
                $arrData = array();
                if (isset($_POST['satker'])) {
                        $kodeUnit = $_POST['satker'];
                        $shiftGroup = $this->mst_shift_group_pegawai_model->getDataJenisShift($kodeUnit);

                        if ($shiftGroup->num_rows() > 0) {
                                foreach ($shiftGroup->result() as $row) {
                                        $arrData[] = array(
                                                'ID' => $row->ID,
                                                'NAMA' => $row->NAMA,
                                                'MSUKODE' => $row->MSUKODE,
                                                'ISAKTIF' => $row->ISAKTIF,
                                                'DELETEDROW' => FALSE,
                                                'NEWROW' => FALSE,
                                        );
                                }
                        }
                        $response['dataJenisShift'] = $arrData;
                }
                return $response;
        }

        public function loadDataJenisShift() {
                $response = array(
                        'dataJenisShift' => array(),
                        'dataShift' => array()
                );


                $params = $this->input->post();
                if(!empty($params['selectShift'])) {
                        
                        $dataShift = $this->mst_shift_group_pegawai_model->getDataShift($params);
                        if($dataShift->num_rows() > 0) {
                                $response['dataShift'] = $dataShift->result_array();
                                $params['kodeJenisShift'] = $dataShift->row()->KODE_JENIS_SHIFT;
                        }
                } else {
                        if(!empty($params['satker'])) {
                                $params = $params['satker'];
                        }
                }
                
                $dataJenisShift = $this->mst_shift_group_pegawai_model->getDataJenisShift($params);
                if($dataJenisShift->num_rows() > 0) {
                        $response['dataJenisShift'] = $dataJenisShift->result_array();
                }
                
                echo json_encode($response);
        }

        public function simpanJenisShift() {
                if (!empty($_POST['dataJenisShift'])) {
                        $data = $_POST['dataJenisShift'];

                        for ($i = 0; $i < count($data); $i++) {
                                $arrData[] = array(
                                        'RJS_KODE' => $data[$i]['ID'],
                                        'RJS_NAMA' => $data[$i]['NAMA'],
                                        'MST_UNIT_MSU_KODE' => $data[$i]['MSUKODE'],
                                        'RJS_IS_PELAYANAN' => NULL,
                                        'RJS_ISAKTIF' => $data[$i]['ISAKTIF'],
                                        'RJS_USERUPDATE' => $this->session->userdata('userid'),
                                        'DELETEDROW' => $data[$i]['DELETEDROW'],
                                        'NEWROW' => $data[$i]['NEWROW'],
                                );
                        }

                        // print_r($arrData);die;

                        $insert = $this->mst_shift_group_pegawai_model->insert($arrData);
                        if ($insert) {
                                $isSukses = '1';
                        } else {
                                $isSukses = '0';
                        }


                        $this->log_activity('simpan shift group', '', $this->session->userdata('username'), 'modul sdm: shift group', 'sdm', $_SERVER['REMOTE_ADDR'], $isSukses);
                        $return = array(
                                'status' => $isSukses,
                                'dataJenisShift' => $this->getDataJenisShift()
                        );

                        echo json_encode($return);
                }
        }

        function deleteRowJenisShift() {
                $response = array(
                        'status' => FALSE,
                        'msg' => 'Parameter yang dikirim tidak valid!'
                );
                if (!empty($_POST['kodeJenisShift'])) {
                        $kodeJenisShift = $_POST['kodeJenisShift'];

                        $delete = $this->mst_shift_group_pegawai_model->dbDeleteRowJenisShift($kodeJenisShift);

                        if ($delete['status']) {
                                $response['status'] = TRUE;
                        }

                        $response['msg'] = $delete['msg'];
                        
                        $this->log_activity('hapus ref_jenis_shift', $kodeJenisShift, $this->session->userdata('username'), 'sdm', 'mst_shift_group_pegawai', $_SERVER['REMOTE_ADDR'], $delete['status']);
                        $params = array(
                            ':paksi' => 'hapus ref_jenis_shift',
                            ':pdata' => $kodeJenisShift,
                            ':puser' => $this->session->userdata('username'),
                            ':pmodul' => 'sdm',
                            ':paplikasi' => 'mst_shift_group_pegawai',
                            ':pipaddress' => $_SERVER['REMOTE_ADDR'],
                            ':pissukses' => $delete['status']
                        );
                        
                        $this->load->model('activity_model');
                        $this->activity_model->add_activity($params);                        
                }

                echo json_encode($response);
        }

        // SHIFT SECTION ***********************************************************/
        function getDataShiftByIdJenis() {
                $arrData = array();

                if (!empty($_POST['currentIdJenisShift'])) {
                        $idJenisShift = $_POST['currentIdJenisShift'];
                        $dataShift = $this->mst_shift_group_pegawai_model->getDataShift($idJenisShift);

                        if ($dataShift->num_rows() > 0) {
                                foreach ($dataShift->result() as $row) {
                                        $arrData[] = array(
                                                'ID' => $row->ID,
                                                'NAMA' => $row->NAMA,
                                                'TGLAWAL' => $row->TGLAWAL,
                                                'TGLAKHIR' => $row->TGLAKHIR,
                                                'ISAKTIF' => $row->ISAKTIF,
                                                'STATUSWAKTUKODE' => $row->STATUSWAKTUKODE,
                                                'STATUSWAKTUTEXT' => $row->STATUSWAKTUTEXT,
                                                'STATUSLIBURNASIONAL' => $row->STATUSLIBURNASIONAL,
                                                'STATUSCUTIBERSAMA' => $row->STATUSCUTIBERSAMA,
                                                'STATUS_RAMADHAN' => $row->STATUS_RAMADHAN,
                                                'JML_JAM_KERJA_PERHARI' => $row->JUMLAH_JAM_KERJA_PERHARI,
                                                'JML_JAM_ISTIRAHAT' => $row->JML_JAM_ISTIRAHAT,
                                                'JML_JAM_ISTIRAHAT_JUMAT' => $row->JML_JAM_ISTIRAHAT_JUMAT,
                                                'DELETEDROW' => FALSE,
                                                'NEWROW' => FALSE
                                        );
                                }
                        }
                        return $arrData;
                }
        }

        function loadDataShiftByIdJenis() {
                echo json_encode($this->getDataShiftByIdJenis());
        }

        public function simpanShift() {
                $return = array(
                        'status' => FALSE,
                        'msg' => 'Parameter yang dikirim tidak valid.',
                        'dataShift' => array()
                );
                
                if (!empty($_POST['dataShift'])) {
                        $data = $_POST['dataShift'];
                        $idJenisShift = $_POST['currentIdJenisShift'];

                        for ($i = 0; $i < count($data); $i++) {
                                if($data[$i]['NEWROW'] == '1') {
                                        //JML_JAM_KERJA_PERHARI
                                        if(empty($data[$i]['JML_JAM_KERJA_PERHARI'])) {
                                                $return['msg'] = "Jumlah jam kerja per hari harus diisi.";

                                                echo json_encode($return);
                                                return FALSE;
                                        } else {
                                                if(!is_numeric($data[$i]['JML_JAM_KERJA_PERHARI'])) {
                                                        $return['msg'] = "Jumlah jam kerja hanya boleh diisi dengan angka.";

                                                        echo json_encode($return);
                                                        return FALSE;
                                                }
                                        }
                                        
                                        // JML_JAM_ISTIRAHAT
                                        if(empty($data[$i]['JML_JAM_ISTIRAHAT'])) {
                                                $return['msg'] = "Jumlah jam istirahat harus diisi.";

                                                echo json_encode($return);
                                                return FALSE;
                                        } else {
                                                if(!is_numeric($data[$i]['JML_JAM_ISTIRAHAT'])) {
                                                        $return['msg'] = "Jumlah jam istirahat hanya boleh diisi dengan angka.";

                                                        echo json_encode($return);
                                                        return FALSE;
                                                }
                                        }

                                        //JML_JAM_ISTIRAHAT_JUMAT
                                        if(empty($data[$i]['JML_JAM_ISTIRAHAT_JUMAT'])) {
                                                $return['msg'] = "Jumlah jam istirahat di hari Jumat harus diisi.";

                                                echo json_encode($return);
                                                return FALSE;
                                        } else {
                                                if(!is_numeric($data[$i]['JML_JAM_ISTIRAHAT_JUMAT'])) {
                                                        $return['msg'] = "Jumlah jam istirahat Jumat hanya boleh diisi dengan angka.";

                                                        echo json_encode($return);
                                                        return FALSE;
                                                }                                        
                                        }
                                }
                                $arrData[] = array(
                                        'RSK_KODE' => $data[$i]['ID'],
                                        'RSK_NAMA' => $data[$i]['NAMA'],
                                        'REF_JNS_SHIFT_RJS_KODE' => $idJenisShift,
                                        'RSK_TGL_AWAL' => $data[$i]['TGLAWAL'],
                                        'RSK_TGL_AKHIR' => $data[$i]['TGLAKHIR'],
                                        'RSK_STATUS_WAKTU' => $data[$i]['STATUSWAKTUKODE'],
                                        'RSK_STATUS_LIBUR_NAS' => $data[$i]['STATUSLIBURNASIONAL'],
                                        'RSK_STATUS_CUTI_BERSAMA' => $data[$i]['STATUSCUTIBERSAMA'],
                                        'RSK_IS_RAMADHAN' => $data[$i]['STATUS_RAMADHAN'],
                                        'RSK_JUMLAH_JAM_KERJA_PERHARI' => $data[$i]['JML_JAM_KERJA_PERHARI'],
                                        'RSK_JML_JAM_ISTIRAHAT' => $data[$i]['JML_JAM_ISTIRAHAT'],
                                        'RSK_JML_JAM_ISTIRAHAT_JUMAT' => $data[$i]['JML_JAM_ISTIRAHAT_JUMAT'],
                                        'RSK_ISAKTIF' => $data[$i]['ISAKTIF'],
                                        'RSK_USERUPDATE' => $this->session->userdata('userid'),
                                        'DELETEDROW' => $data[$i]['DELETEDROW'],
                                        'NEWROW' => $data[$i]['NEWROW'],
                                );
                        }

                        // print_r($arrData);die;

                        $insert = $this->mst_shift_group_pegawai_model->insertShift($arrData);
                        if ($insert) {
                                $isSukses = '1';
                                $msg = 'Data shift berhasil disimpan';
                        } else {
                                $isSukses = '0';
                                $msg = 'Data belum berhasil disimpan. Mohon ulangi kembali.';
                        }


                        $this->log_activity('simpan master shift', '', $this->session->userdata('username'), 'modul sdm: mst shift', 'sdm', $_SERVER['REMOTE_ADDR'], $isSukses);
                        $return = array(
                                'status' => $isSukses,
                                'msg' => $msg,
                                'dataShift' => $this->getDataShiftByIdJenis()
                        );
                        echo json_encode($return);
                }
        }
        
        function deleteRowShift() {
                $response = array(
                        'status' => FALSE,
                        'msg' => 'Parameter yang dikirim tidak valid!'
                );
                if (!empty($_POST['kodeShift'])) {
                        $kodeShift = $_POST['kodeShift'];

                        $delete = $this->mst_shift_group_pegawai_model->dbDeleteRowShift($kodeShift);

                        if ($delete['status']) {
                                $response['status'] = TRUE;
                        }

                        $response['msg'] = $delete['msg'];
                        
                        $this->log_activity('hapus ref_shift', $kodeShift, $this->session->userdata('username'), 'sdm', 'mst_shift_group_pegawai', $_SERVER['REMOTE_ADDR'], $delete['status']);
                        $params = array(
                            ':paksi' => 'hapus ref_shift',
                            ':pdata' => $kodeShift,
                            ':puser' => $this->session->userdata('username'),
                            ':pmodul' => 'sdm',
                            ':paplikasi' => 'mst_shift_group_pegawai',
                            ':pipaddress' => $_SERVER['REMOTE_ADDR'],
                            ':pissukses' => $delete['status']
                        );
                        
                        $this->load->model('activity_model');
                        $this->activity_model->add_activity($params);                        
                }

                echo json_encode($response);
        }

        // SHIFT DAY SECTION ***********************************************************/
        function getDataShiftByIdShift() {
                $arrData = array();

                if (!empty($_POST['currentIdShift'])) {
                        $idShift = $_POST['currentIdShift'];
                        $dataShiftDay = $this->mst_shift_group_pegawai_model->getDataShiftDay($idShift);

                        if ($dataShiftDay->num_rows() > 0) {
                                foreach ($dataShiftDay->result() as $row) {
                                        $arrData[] = array(
                                                'ID' => $row->ID,
                                                'HARIKODE' => $row->HARIKODE,
                                                'HARITEXT' => $row->HARITEXT,
                                                'SHIFTKODE' => $row->SHIFTKODE,
                                                'JAMMULAI' => $row->JAMMULAI,
                                                'JAMSELESAI' => $row->JAMSELESAI,
                                                'TIPESHIFTKODE' => $row->TIPESHIFTKODE,
                                                'TIPESHIFTTEXT' => $row->TIPESHIFTTEXT,
                                                'TOLERANSI' => $row->TOLERANSI,
                                                'DELETEDROW' => FALSE,
                                                'NEWROW' => FALSE
                                        );
                                }
                        }
                        return $arrData;
                }
        }

        function loadDataShiftByIdShift() {
                echo json_encode($this->getDataShiftByIdShift());
        }

        public function simpanShiftDay() {
                $return = array(
                        'status' => FALSE,
                        'msg' => "Parameter yang dikirim tidak valid.",
                        'dataShiftDay' => array(),
                );

                if (!empty($_POST['dataShiftDay'])) {
                        $data = $_POST['dataShiftDay'];
                        $idShift = $_POST['currentIdShift'];

                        $tmpArrShiftDay = array_column($data, 'HARITEXT');
                        $arrCountValues = array_count_values($tmpArrShiftDay);
                        foreach ($arrCountValues as $key => $value) {
                                if($value > 1) {
                                        $return['msg'] = "Tidak diperkenankan duplikat data pengaturan hari: ". $key . ".<br>Mohon cek ulang kebenaran data shift hari Anda.";

                                        echo json_encode($return);
                                        return FALSE;
                                }
                        }
                        for ($i = 0; $i < count($data); $i++) {
                                $arrData[] = array(
                                        'MSHARI_KODE' => $data[$i]['ID'],
                                        'REF_HARI_RHARI_KODE' => $data[$i]['HARIKODE'],
                                        'REF_SHIFT_RSK_KODE' => $idShift,
                                        'MSHARI_JAM_MULAI' => $data[$i]['JAMMULAI'],
                                        'MSHARI_JAM_SELESAI' => $data[$i]['JAMSELESAI'],
                                        'MSHARI_TIPE_SHIFT' => $data[$i]['TIPESHIFTKODE'],
                                        'MSHARI_TOLERANSI' => $data[$i]['TOLERANSI'],
                                        'MSHARI_USERUPDATE' => $this->session->userdata('userid'),
                                        'DELETEDROW' => $data[$i]['DELETEDROW'],
                                        'NEWROW' => $data[$i]['NEWROW'],
                                );
                        }

                        // print_r($arrData);die;

                        $insert = $this->mst_shift_group_pegawai_model->insertShiftDay($arrData);
                        if ($insert) {
                                $isSukses = TRUE;
                                $msg = "Data berhasil disimpan.";
                        } else {
                                $isSukses = FALSE;
                                $msg = "Terjadi kesalahan saat memproses simpan data. Data belum berhasil disimpan.";
                        }


                        $this->log_activity('simpan master shift day', '', $this->session->userdata('username'), 'modul sdm: mst shift day', 'sdm', $_SERVER['REMOTE_ADDR'], $isSukses);
                        $return['status'] = $isSukses;
                        $return['msg'] = $msg;
                        $return['dataShiftDay'] = $this->getDataShiftByIdShift();

                }
                echo json_encode($return);
        }

        function deleteRowShiftDay() {
                $response = array(
                        'status' => FALSE,
                        'msg' => 'Parameter yang dikirim tidak valid!'
                );
                if (!empty($_POST['kodeShiftDay'])) {
                        $kodeShiftDay = $_POST['kodeShiftDay'];

                        $delete = $this->mst_shift_group_pegawai_model->dbDeleteRowShiftDay($kodeShiftDay);

                        if ($delete['status']) {
                                $response['status'] = TRUE;
                        }

                        $response['msg'] = $delete['msg'];
                        
                        $this->log_activity('hapus mst_shift_hari', $kodeShiftDay, $this->session->userdata('username'), 'sdm', 'mst_shift_group_pegawai', $_SERVER['REMOTE_ADDR'], $delete['status']);
                        $params = array(
                            ':paksi' => 'hapus mst_shift_hari',
                            ':pdata' => $kodeShiftDay,
                            ':puser' => $this->session->userdata('username'),
                            ':pmodul' => 'sdm',
                            ':paplikasi' => 'mst_shift_group_pegawai',
                            ':pipaddress' => $_SERVER['REMOTE_ADDR'],
                            ':pissukses' => $delete['status']
                        );
                        
                        $this->load->model('activity_model');
                        $this->activity_model->add_activity($params);
                }

                echo json_encode($response);
        }

        public function loadDataShiftByParams() {
                $params = $this->input->post();
                $response = array(
                        'status' => FALSE,
                        'msg' => 'Parameter yang dikirim tidak valid.',
                        'data' => array()
                );

                if(!empty($params['tanggalAwal']) && !empty($params['tanggalAkhir'])) {
                        $data = $this->mst_shift_group_pegawai_model->getDataShift($params);
                        if($data->num_rows() > 0) {
                                $response['data'] = $data->result_array();
                                $response['status'] = TRUE;
                                $response['msg'] = "";
                        } else {
                                $response['msg'] = "Data tidak ditemukan.";
                        }
                }

                echo json_encode($response);
        }

        public function loadListShift() {
                $params = $this->input->get();
                $response = array(
                        'status' => FALSE,
                        'msg' => 'Parameter yang dikirim tidak valid.',
                        'data' => array()
                );

                $data = $this->mst_shift_group_pegawai_model->getDataShift($params);
                if($data->num_rows() > 0) {
                        $response['data'] = $data->result_array();
                        $response['status'] = TRUE;
                        $response['msg'] = "";
                }

                echo json_encode($response);
        }

}

/*
 * End of file mst_shift_group_pegawai.php
 * Location: /application/modules/sdm/controllers
 */