<?php
ini_set('MAX_EXECUTION_TIME', -1);
set_time_limit(0);
ini_set('memory_limit', '-1'); // or you could use 1G
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class laporan_detail_kehadiran_pegawai extends MY_Controller {

    private $_hLine = ''; // horizontal line
    private $_vLine = ""; // vertical line
    private $_topLeftCorner = "";
    private $_topRigthCorner = "";
    private $_bottomLeftCorner = "";
    private $_bottomRightCorner = "";
    private $_tDown = "";
    private $_tUp = "";
    private $_tLeft = "";
    private $_tRight = "";
    private $_tPlus = "";

    private $isGroupSupervisorSdm;

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $model = array('menu_model', 'sdm/laporan_detail_kehadiran_pegawai_per_periode_model', 'sdm/trans_status_shift_absensi_model', 'sdm/laporan_daftar_hadir_pegawai_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;

        $this->_hLine = chr(196); // horizontal line
        $this->_vLine = chr(179); // vertical line
        $this->_topLeftCorner = chr(218);
        $this->_topRigthCorner = chr(191);
        $this->_bottomLeftCorner = chr(192);
        $this->_bottomRightCorner = chr(217);
        $this->_tDown = chr(194);
        $this->_tUp = chr(193);
        $this->_tLeft = chr(195);
        $this->_tRight = chr(180);
        $this->_tPlus = chr(197);

        // GROUP_SUPERVISOR_SDM
        $userGroupId = $this->session->userdata('usergrouplist');
        $isAdmin = $this->session->userdata('isadmin');
        $arrGroup = array(GROUP_SUPERVISOR_SDM, GROUP_SUPERVISOR_INDEKS_KINERJA);
        
        $arrIntersect = array();
        if($userGroupId && $arrGroup) {
            $arrIntersect = array_intersect($userGroupId, $arrGroup);
        }

        $isGroupSupervisorSdm = FALSE;
        if (!empty($arrIntersect) || $isAdmin == '1') {
            $isGroupSupervisorSdm = TRUE;
        }
		$this->isGroupSupervisorSdm = $isGroupSupervisorSdm;
    }

    public function index() {

        $dataPegawai = $this->trans_status_shift_absensi_model->getAllPegawai();
        $optionPegawai = $this->getArrOptionPegawai($dataPegawai);

        $currentYear = date("Y");
        $optionTahun = '';
        for ($i = $currentYear; $i >= 2014; $i--) {
            $optionTahun .= '<option value="' . $i . '">' . $i . '</option>';
        }
        $data['optionTahun'] = $optionTahun;
        $data['header'] = $this->load_header();

        $data['dataDropdownPegawai'] = json_encode($optionPegawai);
        $data['setDefaultSatkerOpt'] = $this->session->userdata('isadmin') ? FALSE : TRUE;
        $data['isGroupSupervisorSdm'] = $this->isGroupSupervisorSdm;

        $this->render('sdm/view_laporan_detail_kehadiaran_pegawai_per_periode', $data, $this->menu, FALSE);
    }

    public function load_header(){
        $header = array(
            'NO.',
            'BAGIAN',
            'SUB BAGIAN',
            'KODE PEGAWAI',
            'NAMA',
            strtoupper(LABEL_NIP),
            'TANGGAL',
            'HARI',
            'STATUS ABSEN',
            'JAM MASUK',
            'JAM KELUAR',
            'JAM MULAI LEMBUR.',
            'JAM AKHIR LEMBUR',
            'JAM MULAI TERLAMBAT',
            'JAM AKHIR TERLAMBAT',
            'JAM MULAI PC',
            'JAM AKHIR PC',
            'JAM LEBIH KERJA',
            'JML TERLAMBAT',
            'JAM PULANG CEPAT',
            'S',
            'I',
            'A',
            'C',
            'CUTI SAKIT COVID',
            'LAIN',
            'TERLAMBAT',
            'IS PC',
            'ALASAN',
            'VERIF',
            'VERIF LAP.',
            );
        return $header;
    }

    public function getArrOptionPegawai($data) {
        $optionPegawai = array();
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $gelarDepan = '';
                if (!empty($row->MPG_GELAR_DEPAN)) {
                    $gelarDepan = $row->MPG_GELAR_DEPAN . '&nbsp';
                }
                $gelarBelakang = '';
                if (!empty($row->MPG_GELAR_BELAKANG)) {
                    $gelarBelakang = ', ' . $row->MPG_GELAR_BELAKANG;
                }
                $optionPegawai[] = array(
                    'pegawaiKode' => $row->MPG_KODE,
                    'pegawaiText' => $gelarDepan . str_replace("'", "", $row->MPG_NAMA) . $gelarBelakang . ' - ' . $row->MPG_NIP,
                    'unitKode' => $row->MST_UNIT_MSU_KODE
                );
            }
        }
        return $optionPegawai;
    }

    function previewLaporan() {
        $post = $this->input->post();
        $data = $this->laporan_detail_kehadiran_pegawai_per_periode_model->getDataLaporan($post);
        $arrData = $this->arrDataLaporan($data);

        $retval = array(
            'dataDaftarHadir' => $arrData['data'],
            'isVerifLap' => $arrData['isVerifLap']
            );
        echo json_encode($retval);
    }

    function arrDataLaporan($objData) {
        $result = array();

        $isVerifLap = FALSE;
        if ($objData->num_rows() > 0) {
            $no = 1;
            $tmpArrVerifLap = array();
            foreach ($objData->result() as $row) {
                $arrData[] = array(
                    'no' => $no,
                    'bagian' => $row->BAGIAN,
                    'subBagian' => $row->SUB_BAGIAN,
                    'kodePegawai' => $row->KODE_PEGAWAI,
                    'nama' => $row->NAMA,
                    'nip' => $row->NIP,
                    'tanggal' => $row->TANGGAL,
                    'hari' => $row->HARI,
                    'statusAbsen' => $row->RSA_NAMA,
                    'jamMasuk' => $row->JAM_MASUK,
                    'jamKeluar' => $row->JAM_KELUAR,
                    'jamMulaiLembur' => $row->JAM_MULAI_LEMBUR,
                    'jamAkhirLembur' => $row->JAM_AKHIR_LEMBUR,
                    'jamMulaiTerlambat' => $row->JAM_MULAI_TERLAMBAT,
                    'jamAkhirTerlambat' => $row->JAM_AKHIR_TERLAMBAT,
                    'jamMulaiPc' => $row->JAM_MULAI_PC,
                    'jamAkhirPc' => $row->JAM_AKHIR_PC,
                    'jamLebihKerja' => $row->JML_LEBIH_KERJA,
                    'jmlTerlambat' => $row->JML_TERLAMBAT,
                    'jmlPulangCepat' => $row->JML_PULANG_CEPAT,
                    'S' => $row->S,
                    'I' => $row->I,
                    'A' => $row->A,
                    'C' => $row->C,
                    'CSC' => $row->CSC,
                    'lain' => $row->LAIN,
                    'terlambat' => $row->ISTERLAMBAT,
                    'isPc' => $row->ISPC,
                    'alasan' => $row->DTPK_ALASAN,
                    'verif' => $row->VERIF,
                    'verifLap' => $row->NAMA_VERIF_LAP,
                );
                $no++;

                $tmpArrVerifLap[] = $row->IS_VERIF_LAP;
            }

            $isVerifLap = !in_array('0', $tmpArrVerifLap)? TRUE: FALSE;
        }

        $result['data'] = $arrData;
        $result['isVerifLap'] = $isVerifLap;

        return $result;
    }

    function printLaporanPdf($kodePegawai = NULL, $tglAwal = NULL, $tglAkhir = NULL, $unitKode = NULL, $statusOnCall) {
        if (!empty($kodePegawai) && !empty($tglAwal) && !empty($tglAkhir)) {
            // SELECT DATA
            $laporan = $this->laporan_daftar_hadir_pegawai_model->getDataLaporan($kodePegawai, $tglAwal, $tglAkhir, $statusOnCall);
            $paramsGetKaUnitByKodePegawai = array(
                'kodePegawai' => $kodePegawai,
                'tglAwal' => $tglAwal,
                'tglAkhir' => $tglAkhir,
            );
            $strKaUnit = $this->laporan_daftar_hadir_pegawai_model->getKaUnitByKodePegawai($paramsGetKaUnitByKodePegawai);


            $this->load->model('sdm/laporan_ringkas_kehadiran_model');
            $strPelaksanaPresensi = $this->laporan_ringkas_kehadiran_model->getDataPegawaiLogin();
            if ($laporan->num_rows()) {

                $labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $unitKode));
                $namaUnitParent = $labelTtd['NAMA_SATKER'];
                $jabatanUnitParent = $labelTtd['JABATAN_SATKER'];

                $data['namaUnitParent'] = $namaUnitParent;
                $data['jabatanUnitParent'] = $jabatanUnitParent;
                $data['tglAwal'] = $tglAwal;
                $data['tglAkhir'] = $tglAkhir;
                $data['dataLaporan'] = $laporan->result();
                $data['namaKaUnit'] = $strKaUnit['namaKaUnit'];
                $data['nipKaUnit'] = $strKaUnit['nipKaUnit'];
                $data['namaPelaksanaPresensi'] = $strPelaksanaPresensi['namaPelaksanaPresensi'];
                $data['nipPelaksanaPresensi'] = $strPelaksanaPresensi['nipPelaksanaPresensi'];
                $data['rowsPerPage'] = 50;

                $this->load->view('sdm/view_pdf_daftar_hadir_pegawai', $data);
            } else {
                echo 'Data Kosong';
            }
        }
    }

    public function exportExcel(){
        $post = $this->input->post();
        $bulan = $post['bulan'];
        $tahun = $post['tahun'];

        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );

        $data = $this->laporan_detail_kehadiran_pegawai_per_periode_model->getDataLaporan($post);

        if($data->num_rows() > 0){
            $result = $data->result();
            foreach ($result as $key => $row) {
                $response['data'][] = array(
                    ($key+1),
                    $row->BAGIAN,
                    $row->SUB_BAGIAN,
                    $row->KODE_PEGAWAI,
                    $row->NAMA,
                    ' '.$row->NIP.' ',
                    $row->TANGGAL,
                    $row->HARI,
                    $row->RSA_NAMA,
                    $row->JAM_MASUK,
                    $row->JAM_KELUAR,
                    $row->JAM_MULAI_LEMBUR,
                    $row->JAM_AKHIR_LEMBUR,
                    $row->JAM_MULAI_TERLAMBAT,
                    $row->JAM_AKHIR_TERLAMBAT,
                    $row->JAM_MULAI_PC,
                    $row->JAM_AKHIR_PC,
                    $row->JML_LEBIH_KERJA,
                    $row->JML_TERLAMBAT,
                    $row->JML_PULANG_CEPAT,
                    $row->S,
                    $row->I,
                    $row->A,
                    $row->C,
                    $row->CSC,
                    $row->LAIN,
                    $row->ISTERLAMBAT,
                    $row->ISPC,
                    $row->DTPK_ALASAN,
                    $row->VERIF,
                    $row->NAMA_VERIF_LAP,
                );
            }
        }
        else {
            $response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
        }

        $response['header'] = $this->load_header();
        array_unshift($response['data'], $response['header']);

        $fileName = "detail_kehadiran_pegawai " . $bulan . " - " . $tahun;

        $this->load->library('xlsx');

        $objWriter = new XLSXWriter();
        $objWriter->writeSheet($response['data'], "Sheet1", array());
        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
        header('Content-Disposition: attachment;filename="' . $fileName . '.xlsx"');
        header('Cache-Control: max-age=0'); //no cache
        echo $objWriter->writeToString();
        return TRUE;

    }

    public function setStatusVerifLlap() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => "Parameter yang dikirim tidak valid."
        );
        $post = $this->input->post();

        if(!empty($post['bulan']) && !empty($post['tahun'])) {
            $data = $this->laporan_detail_kehadiran_pegawai_per_periode_model->dbGetDataVerifSatker($post);

            if(!$this->isGroupSupervisorSdm) {
                $tipeVerif = 'batal verifikasi';
                if(isset($post['statusVerifLap']) && $post['statusVerifLap'] == '1') {
                    $tipeVerif = 'verifikasi';
                }

                $response['data'] = $data->result_array();
                $response['msg'] = "User tidak mempunyai hak akses untuk melakukan {$tipeVerif} laporan detail kehadiran pegawai.";
                echo json_encode($response);

                return FALSE;
            }

            $response = $this->laporan_detail_kehadiran_pegawai_per_periode_model->dbSetStatusVerifLlap($post);
            $response['data'] = $data->result_array();

            $isVerifLap = TRUE;
            foreach ($data->result() as $row) {
                if($row->STATUS_VERIF_LAP == '0') {
                    $isVerifLap = FALSE;
                    break;
                }
            }

            $response['isVerifLap'] = $isVerifLap;
        } else {
            $response['msg'] = "Mohon periksa tanggal yang dipilih.";
        }

        echo json_encode($response);
    }

    public function loadDataVerifSatker() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid.',
            'data' => array(),
            'isVerifLap' => FALSE
        );
        $post = $this->input->post();

        if(!empty($post['bulan']) && !empty($post['tahun'])) {
            $data = $this->laporan_detail_kehadiran_pegawai_per_periode_model->dbGetDataVerifSatker($post);
            if($data->num_rows() > 0 ) {
                $response['data'] = $data->result_array();
                $response['status'] = TRUE;
                $response['msg'] =  "";

                $isVerifLap = TRUE;
                foreach($data->result() as $row) {
                    if($row->STATUS_VERIF_LAP == '0') {
                        $isVerifLap = FALSE;
                        break;
                    }
                }

                $response['isVerifLap'] = $isVerifLap;
            } else {
                $response['msg'] =  "Tidak ada data untuk ditampilkan.";

            }
            
        }

        echo json_encode($response);
    }

    public function loadDataPegawaiBySatker() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid.',
            'data' => array()
        );

        $post = $this->input->post();

        if(!empty($post['KODE_SATKER']) && !empty($post['bulan']) && !empty($post['tahun'])) {
            $data = $this->laporan_detail_kehadiran_pegawai_per_periode_model->getDataLaporan($post);
            if($data->num_rows() > 0) {
                $response['status'] = TRUE;
                $response['msg'] = "";
                $response['data'] = $data->result_array();
            } else {
                $response['msg'] = "Tidak ada data untuk ditampilkan";
            }
        }

        echo json_encode($response);
    }

}

/*
 * End of file laporan_daftar_hadir_pegawai.php
 * Location: /application/modules/sdm/controllers
 */