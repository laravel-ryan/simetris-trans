<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class laporan_daftar_hadir_pegawai extends MY_Controller {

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
    private $colWidthStatusKerja = 0;

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $model = array('menu_model', 'sdm/laporan_daftar_hadir_pegawai_model', 'sdm/trans_status_shift_absensi_model');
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
        $this->colWidthStatusKerja = 6;
    }

    public function index() {
        $header = "";
        $header .= "<tr></tr>";
        $header .= '<tr>';
        $header .= '<th rowspan="2"></th>';
        $header .= '<th rowspan="2"><b>Tanggal</b></th>';
        $header .= '<th rowspan="2"><b>Hari</b></th>';
        $header .= '<th rowspan="2"><b>Status Kerja</b></th>';
        $header .= '<th colspan="2"><b>Jam Hadir</b></th>';
        $header .= '<th colspan="2"><b>Jam Lebih Kerja</b></th>';
        $header .= '<th rowspan="2"><b>Lebih<br>Kerja</b></th>';
        $header .= '<th rowspan="2"><b>Datang<br>Terlambat</b></th>';
        $header .= '<th rowspan="2"><b>Pulang<br>Cepat</b></th>';
        $header .= '<th rowspan="2"><b>Sakit</b></th>';
        $header .= '<th rowspan="2"><b>Ijin</b></th>';
        $header .= '<th rowspan="2"><b>Alpa</b></th>';
        $header .= '<th rowspan="2"><b>Cuti</b></th>';
        $header .= '<th rowspan="2"><b>Lain</b></th>';
        $header .= '<th rowspan="2"><b>Terlambat</b></th>';
        $header .= '<th rowspan="2"><b>Pulang<br>Cepat</b></th>';
        $header .= '<th rowspan="2"><b>Alasan</b></th>';
        $header .= '</tr>';

        $header .= '<tr>';
        $header .= '<th><b>Masuk</b></th>';
        $header .= '<th><b>Pulang</b></th>';
        $header .= '<th><b>Mulai</b></th>';
        $header .= '<th><b>Selesai</b></th>';
        $header .= '</tr>';

        $data['colHeaders'] = $header;

        $dataPegawai = $this->trans_status_shift_absensi_model->getAllPegawai();
        $optionPegawai = $this->getArrOptionPegawai($dataPegawai);

        $data['dataDropdownPegawai'] = json_encode($optionPegawai);
        $data['setDefaultSatkerOpt'] = $this->session->userdata('isadmin') ? FALSE : TRUE;

        $this->render('sdm/view_laporan_daftar_hadir_pegawai', $data, $this->menu, FALSE);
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

        if (!empty($post['kodePegawai']) && !empty($post['tglAwal']) && !empty($post['tglAkhir'])) {
            $kodePegawai = $post['kodePegawai'];
            $tglAwal = $post['tglAwal'];
            $tglAkhir = $post['tglAkhir'];
            $statusOnCall = $post['statusOnCall'];

            // SELECT DATA
            $data = $this->laporan_daftar_hadir_pegawai_model->getDataLaporan($kodePegawai, $tglAwal, $tglAkhir, $statusOnCall);
            $arrData = $this->arrDataLaporan($data);

            $dataResume = $this->laporan_daftar_hadir_pegawai_model->getDataResume($post);
            $arrResume = array();
            if($dataResume->num_rows() > 0) {
                $arrResume = $dataResume->row_array();
            }

            $retval = array(
                'data' => $arrData,
                'resume' => $arrResume
            );
            echo json_encode($retval);
        }
    }

    function arrDataLaporan($objData) {
        $arrData = array();

        if ($objData->num_rows() > 0) {
            foreach ($objData->result() as $row) {
                $arrData[] = array(
                    'tanggal' => $row->TANGGAL,
                    'hari' => $row->HARI,
                    'namaStatusAbsen' => $row->RSA_NAMA,
                    'jamKerjaMasuk' => $row->DTPK_JAM_MASUK,
                    'jamKerjaPulang' => $row->DTPK_JAM_KELUAR,
                    'jamLebihMulai' => $row->DTPK_JAM_MULAI_LEMBUR,
                    'jamLebihSelesai' => $row->DTPK_JAM_AKHIR_LEMBUR,
                    'waktuLebihKerja' => $row->JML_LEBIH_KERJA,
                    'waktuTerlambat' => $row->JML_TERLAMBAT,
                    'waktuPulangCepat' => $row->JML_PULANG_CEPAT,
                    'sakit' => $row->S,
                    'ijin' => $row->I,
                    'alpa' => $row->A,
                    'cuti' => $row->C,
                    'lain' => $row->LAIN,
                    'terlambat' => $row->ISTERLAMBAT,
                    'pulangCepat' => $row->ISPC,
                    'alasan' => $row->DTPK_ALASAN
                );
            }
        }

        return $arrData;
    }

    function lapDaftarHadirKop($namaSatker = NULL, $namaPegawai = NULL, $nip = NULL, $tglAwal = NULL, $tglAkhir = NULL) {
        $str = "";

        $dataRs = dataRs();

        $str .= str_pad($dataRs['namaRs'], 135, ' ', STR_PAD_RIGHT) . "\n";
        $str .= str_pad($dataRs['alamat'], 135, ' ', STR_PAD_RIGHT) . "\n";
        $str .= str_pad($dataRs['kontak'], 135, ' ', STR_PAD_RIGHT) . "\n";
        $str .= "\n\n";

        $str .= str_pad("LAPORAN DAFTAR HADIR PEGAWAI", 135, ' ', STR_PAD_BOTH) . "\n";
        $str .= "\n";
        $str .= str_pad("Satker", 65, ' ', STR_PAD_LEFT);
        $str .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
        $str .= str_pad(substr($namaSatker, 0, 65), 65, ' ', STR_PAD_RIGHT) . "";
        $str .= "\n";
        $str .= str_pad("Nama Pegawai", 65, ' ', STR_PAD_LEFT);
        $str .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
        $str .= str_pad(substr($namaPegawai, 0, 65), 65, ' ', STR_PAD_RIGHT) . "";
        $str .= "\n";
        $str .= str_pad("NIP", 65, ' ', STR_PAD_LEFT);
        $str .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
        $str .= str_pad(substr($nip, 0, 65), 65, ' ', STR_PAD_RIGHT) . "";
        $str .= "\n";
        $str .= str_pad("Tanggal", 65, ' ', STR_PAD_LEFT);
        $str .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
        $str .= str_pad(substr($tglAwal . ' s.d. ' . $tglAkhir, 0, 65), 65, ' ', STR_PAD_RIGHT) . "";
        $str .= "\n";
        $str .= "\n";

        return $str;
    }

    function lapDaftarHadirTableHeader() {
        /*
         * TABLE WIDTH : 119 (left corner to the rignt corner)
         */
        $str = "";
        $str .= $this->_topLeftCorner; // top-left corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tDown; // Tanggal
        $str .= str_repeat($this->_hLine, 10);
        $str .= $this->_tDown; // Hari
        $str .= str_repeat($this->_hLine, 8);
        $str .= $this->_tDown; // Status Kerja
        $str .= str_repeat($this->_hLine, $this->colWidthStatusKerja);
        $str .= $this->_tDown; // Jam Kerja
        $str .= str_repeat($this->_hLine, 12);
        $str .= $this->_tDown; // Jam Lebih Kerja
        $str .= str_repeat($this->_hLine, 13);
        $str .= $this->_tDown; // Lebih Kerja
        $str .= str_repeat($this->_hLine, 6);
        $str .= $this->_tDown; // Datang Terlambat
        $str .= str_repeat($this->_hLine, 9);
        $str .= $this->_tDown; // Pulang Cepat
        $str .= str_repeat($this->_hLine, 6);
        $str .= $this->_tDown; // Sakit
        $str .= str_repeat($this->_hLine, 1);
        $str .= $this->_tDown; // Ijin
        $str .= str_repeat($this->_hLine, 1);
        $str .= $this->_tDown; // Alpa
        $str .= str_repeat($this->_hLine, 1);
        $str .= $this->_tDown; // Cuti
        $str .= str_repeat($this->_hLine, 1);
        $str .= $this->_tDown; // Lain
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tDown; // L : terlambat
        $str .= str_repeat($this->_hLine, 1);
        $str .= $this->_tDown; // P : Pulang Cepat
        $str .= str_repeat($this->_hLine, 1);
        $str .= $this->_tDown; // Alasan
        $str .= str_repeat($this->_hLine, 27);
        $str .= $this->_topRigthCorner; // top right corner
        $str .= "\n";

        $str .= $this->_vLine; // vertical line
        $str .= str_pad("", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("", 10, ' ', STR_PAD_BOTH) . $this->_vLine; // Tanggal
        $str .= str_pad("", 8, ' ', STR_PAD_BOTH) . $this->_vLine; // Hari
        $str .= str_pad("Status", $this->colWidthStatusKerja, ' ', STR_PAD_BOTH) . $this->_vLine; // Status Kerja
        $str .= str_pad("Jam Hadir", 12, ' ', STR_PAD_BOTH) . $this->_vLine; //Jam Kerja
        $str .= str_pad("Jam Lebih", 13, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Kerja
        $str .= str_pad("Lebih", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Total Lebih Kerja
        $str .= str_pad("Datang", 9, ' ', STR_PAD_BOTH) . $this->_vLine; // Datang - Lambat
        $str .= str_pad("Pulang", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Pulang - Cepat
        $str .= str_pad("", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // S
        $str .= str_pad("", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // I
        $str .= str_pad("", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // A
        $str .= str_pad("", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // C
        $str .= str_pad("", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // Lain
        $str .= str_pad("", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Total Terlambat
        $str .= str_pad("", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Total Pulang Cepat
        $str .= str_pad("", 27, ' ', STR_PAD_BOTH) . $this->_vLine; // Alasan
        $str .= "\n";

        /*         * ****************************** Begin 3rd Row  ************************************* */
        $str .= $this->_vLine; // vertical line
        $str .= str_pad("No", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("Tanggal", 10, ' ', STR_PAD_BOTH) . $this->_vLine; // Tanggal
        $str .= str_pad("Hari", 8, ' ', STR_PAD_BOTH) . $this->_vLine; // Hari
        $str .= str_pad("Kerja", $this->colWidthStatusKerja, ' ', STR_PAD_BOTH); // Status Kerja
        $str .= $this->_tLeft; // Status Kerja

        $str .= str_repeat($this->_hLine, 5); // Jam Kerja Masuk
        $str .= "" . $this->_tDown; // Separator ---> jam Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 6); // Jam Kerja Pulang
        $str .= $this->_tPlus; // Separator ---> Jam Kerja- Jam Lebih Kerja
        $str .= str_repeat($this->_hLine, 5); // Jam Lebih Kerja Mulai
        $str .= "" . $this->_tDown; // Separator ---> Jam Lebih Kerja Mulai - Selesai
        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja Selesai
        $str .= $this->_tRight; // Separator ---> Jam Lebih Kerja Selesai - Total Lebih Kerja

        $str .= str_pad("", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Lebih Kerja
        $str .= str_pad("", 9, ' ', STR_PAD_BOTH) . $this->_vLine; // Datang - Terlambat
        $str .= str_pad("", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Pulang - Cepat
        $str .= str_pad("S", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // sakit
        $str .= str_pad("I", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Ijin
        $str .= str_pad("A", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Alpa
        $str .= str_pad("C", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Cuti
        $str .= str_pad("Lain", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // Lain
        $str .= str_pad("L", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // is Terlambat
        $str .= str_pad("P", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // is Pulang Cepat
        $str .= str_pad("Alasan", 27, ' ', STR_PAD_BOTH) . $this->_vLine; // Alasan
        $str .= "\n";
        /*         * ****************************** End of 3rd Row  ************************************* */

        $str .= $this->_vLine; // vertical line
        $str .= str_pad("", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("", 10, ' ', STR_PAD_BOTH) . $this->_vLine; // Tanggal
        $str .= str_pad("", 8, ' ', STR_PAD_BOTH) . $this->_vLine; // Hari
        $str .= str_pad("", $this->colWidthStatusKerja, ' ', STR_PAD_BOTH) . $this->_vLine; // Status Kerja
        $str .= str_pad("Masuk", 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Kerja Masuk
        $str .= str_pad("Pulang", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Kerja Pulang
        $str .= str_pad("Mulai", 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Kerja Mulai
        $str .= str_pad("Selesai", 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Kerja Selesai
        $str .= str_pad("Kerja", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Total Lebih Kerja
        $str .= str_pad("Terlambat", 9, ' ', STR_PAD_BOTH) . $this->_vLine; // Total Lebih Kerja
        $str .= str_pad("Cepat", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Pulang Cepat
        $str .= str_pad("", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Sakit
        $str .= str_pad("", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Ijin
        $str .= str_pad("", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Alpa
        $str .= str_pad("", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Cuti
        $str .= str_pad("", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // Lain
        $str .= str_pad("", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // L: Jumlah Datang Terlambat
        $str .= str_pad("", 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Pulang - Cepat
        $str .= str_pad("", 27, ' ', STR_PAD_BOTH) . $this->_vLine; // Alasan
        $str .= "\n";

        $str .= $this->_tLeft; // bottom-left corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tPlus; // Tanggal
        $str .= str_repeat($this->_hLine, 10);
        $str .= $this->_tPlus; // Hari
        $str .= str_repeat($this->_hLine, 8);
        $str .= $this->_tPlus; // Status Kerja
        $str .= str_repeat($this->_hLine, $this->colWidthStatusKerja);
        $str .= $this->_tPlus;

        $str .= str_repeat($this->_hLine, 5); // Jam Kerja Masuk
        $str .= "" . $this->_tPlus; // Separator ---> Jam Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 6); // Jam Kerja Pulang
        $str .= $this->_tPlus; // Separator ---> Jam Kerja - Lebih Kerja
        $str .= str_repeat($this->_hLine, 5); // Jam Lebih Kerja Masuk
        $str .= "" . $this->_tPlus; // Separator ---> Jam Lebih Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja Pulang
        $str .= $this->_tPlus; // Separator ---> Jam Lebih Kerja - Total Lebih Kerja

        $str .= str_repeat($this->_hLine, 6); // Total Lebih Kerja
        $str .= $this->_tPlus; // Separator ---> Total Lebih Kerja - Datang Terlambat
        $str .= str_repeat($this->_hLine, 9); // Datang Terlambat
        $str .= $this->_tPlus; // Separator ---> Datang Terlambat - Pulang Cepat
        $str .= str_repeat($this->_hLine, 6); // Pulang Cepat
        $str .= $this->_tPlus; // Separator ---> Pulang Cepat - S
        $str .= str_repeat($this->_hLine, 1); // S
        $str .= $this->_tPlus; // Separator ---> S - I
        $str .= str_repeat($this->_hLine, 1); // I
        $str .= $this->_tPlus; // Separator ---> I - A
        $str .= str_repeat($this->_hLine, 1); // A
        $str .= $this->_tPlus; // Separator ---> A - C
        $str .= str_repeat($this->_hLine, 1); // C
        $str .= $this->_tPlus; // Separator ---> C - Lain
        $str .= str_repeat($this->_hLine, 4); // Lain
        $str .= $this->_tPlus; // Separator ---> Lain - Total Terlambat
        $str .= str_repeat($this->_hLine, 1); // L : Total Terlambat
        $str .= $this->_tPlus; // Separator ---> Total Terlambat
        $str .= str_repeat($this->_hLine, 1); // Pulang Cepat
        $str .= $this->_tPlus; // Alasan
        $str .= str_repeat($this->_hLine, 27);
        $str .= $this->_tRight; // bottom-right
        $str .= "\n";

        return $str;
    }

    function lapDaftarHadirBottomLiner() {
        $str = "";
        $str .= $this->_tLeft; // T left-corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tPlus; // Tanggal
        $str .= str_repeat($this->_hLine, 10);
        $str .= $this->_tPlus; // Hari
        $str .= str_repeat($this->_hLine, 8);
        $str .= $this->_tPlus; // Status Kerja
        $str .= str_repeat($this->_hLine, $this->colWidthStatusKerja);
        $str .= $this->_tPlus;

        $str .= str_repeat($this->_hLine, 5); // Jam Kerja Masuk
        $str .= "" . $this->_tPlus; // Separator ---> Jam Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 6); // Jam Kerja Pulang
        $str .= $this->_tPlus; // Separator ---> Jam Kerja - Lebih Kerja
        $str .= str_repeat($this->_hLine, 5); // Jam Lebih Kerja Masuk
        $str .= "" . $this->_tPlus; // Separator ---> Jam Lebih Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja Pulang
        $str .= $this->_tPlus; // Separator ---> Jam Lebih Kerja - Total Lebih Kerja

        $str .= str_repeat($this->_hLine, 6); // Total Lebih Kerja
        $str .= $this->_tPlus; // Separator ---> Total Lebih Kerja - Datang Terlambat
        $str .= str_repeat($this->_hLine, 9); // Datang Terlambat
        $str .= $this->_tPlus; // Separator ---> Datang Terlambat - Pulang Cepat
        $str .= str_repeat($this->_hLine, 6); // Pulang Cepat
        $str .= $this->_tPlus; // Separator ---> Pulang Cepat - S
        $str .= str_repeat($this->_hLine, 1); // S
        $str .= $this->_tPlus; // Separator ---> S - I
        $str .= str_repeat($this->_hLine, 1); // I
        $str .= $this->_tPlus; // Separator ---> I - A
        $str .= str_repeat($this->_hLine, 1); // A
        $str .= $this->_tPlus; // Separator ---> A - C
        $str .= str_repeat($this->_hLine, 1); // C
        $str .= $this->_tPlus; // Separator ---> C - Lain
        $str .= str_repeat($this->_hLine, 4); // Lain
        $str .= $this->_tPlus; // Separator ---> Lain - Total Terlambat
        $str .= str_repeat($this->_hLine, 1); // L : Total Terlambat
        $str .= $this->_tPlus; // Separator ---> Total Terlambat
        $str .= str_repeat($this->_hLine, 1); // Pulang Cepat
        $str .= $this->_tPlus; // Alasan
        $str .= str_repeat($this->_hLine, 27);
        $str .= $this->_tRight; // T right-corner
        $str .= "\n";
        return $str;
    }

    function lapDaftarHadirBottomClose() {
        $str = "";
        $str .= $this->_bottomLeftCorner;
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tUp; // Tanggal
        $str .= str_repeat($this->_hLine, 10);
        $str .= $this->_tUp; // Hari
        $str .= str_repeat($this->_hLine, 8);
        $str .= $this->_tUp; // Status Kerja
        $str .= str_repeat($this->_hLine, $this->colWidthStatusKerja);
        $str .= $this->_tUp;

        $str .= str_repeat($this->_hLine, 5); // Jam Kerja Masuk
        $str .= "" . $this->_tUp; // Separator ---> Jam Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 6); // Jam Kerja Pulang
        $str .= $this->_tUp; // Separator ---> Jam Kerja - Lebih Kerja
        $str .= str_repeat($this->_hLine, 5); // Jam Lebih Kerja Masuk
        $str .= "" . $this->_tUp; // Separator ---> Jam Lebih Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja Pulang
        $str .= $this->_tUp; // Separator ---> Jam Lebih Kerja - Total Lebih Kerja

        $str .= str_repeat($this->_hLine, 6); // Total Lebih Kerja
        $str .= $this->_tUp; // Separator ---> Total Lebih Kerja - Datang Terlambat
        $str .= str_repeat($this->_hLine, 9); // Datang Terlambat
        $str .= $this->_tUp; // Separator ---> Datang Terlambat - Pulang Cepat
        $str .= str_repeat($this->_hLine, 6); // Pulang Cepat
        $str .= $this->_tUp; // Separator ---> Pulang Cepat - S
        $str .= str_repeat($this->_hLine, 1); // S
        $str .= $this->_tUp; // Separator ---> S - I
        $str .= str_repeat($this->_hLine, 1); // I
        $str .= $this->_tUp; // Separator ---> I - A
        $str .= str_repeat($this->_hLine, 1); // A
        $str .= $this->_tUp; // Separator ---> A - C
        $str .= str_repeat($this->_hLine, 1); // C
        $str .= $this->_tUp; // Separator ---> C - Lain
        $str .= str_repeat($this->_hLine, 4); // Lain
        $str .= $this->_tUp; // Separator ---> Lain - Total Terlambat
        $str .= str_repeat($this->_hLine, 1); // L : Total Terlambat
        $str .= $this->_tUp; // Separator ---> Total Terlambat
        $str .= str_repeat($this->_hLine, 1); // Pulang Cepat
        $str .= $this->_tUp; // Alasan
        $str .= str_repeat($this->_hLine, 27);
        $str .= $this->_bottomRightCorner; // bottom-right
        $str .= "\n";
        return $str;
    }

    function lapDaftarHadirContent($arrData) {
        $str = "";

        for ($i = 0; $i < count($arrData); $i++) {
            $wrapAlasan = wordwrap($arrData[$i]['alasan'], 26, "|");

            $arrAlasan = explode("|", $wrapAlasan);

            $writtenRows = count($arrAlasan);
            //$writtenRows = 1;
            for ($j = 0; $j < $writtenRows; $j++) {
                if ($j == 0) {
                    $no = $arrData[$i]['no'];
                    $tanggal = $arrData[$i]['tanggal'];
                    $hari = $arrData[$i]['hari'];
                    $singkatanStatusAbsen = $arrData[$i]['singkatanStatusAbsen'];
                    $jamKerjaMasuk = $arrData[$i]['jamKerjaMasuk'];
                    $jamKerjaPulang = $arrData[$i]['jamKerjaPulang'];
                    $jamLebihMulai = $arrData[$i]['jamLebihMulai'];
                    $jamLebihSelesai = $arrData[$i]['jamLebihSelesai'];
                    $waktuLebihKerja = $arrData[$i]['waktuLebihKerja'];
                    $waktuTerlambat = $arrData[$i]['waktuTerlambat'];
                    $waktuPulangCepat = $arrData[$i]['waktuPulangCepat'];
                    $sakit = $arrData[$i]['sakit'];
                    $ijin = $arrData[$i]['ijin'];
                    $alpa = $arrData[$i]['alpa'];
                    $cuti = $arrData[$i]['cuti'];
                    $lain = $arrData[$i]['lain'];
                    $terlambat = $arrData[$i]['terlambat'];
                    $pulangCepat = $arrData[$i]['pulangCepat'];
                    $alasan = $arrData[$i]['alasan'];
                } else {
                    $no = "";
                    $tanggal = "";
                    $hari = "";
                    $singkatanStatusAbsen = "";
                    $jamKerjaMasuk = "";
                    $jamKerjaPulang = "";
                    $jamLebihMulai = "";
                    $jamLebihSelesai = "";
                    $waktuLebihKerja = "";
                    $waktuTerlambat = "";
                    $waktuPulangCepat = "";
                    $sakit = "";
                    $ijin = "";
                    $alpa = "";
                    $cuti = "";
                    $lain = "";
                    $terlambat = "";
                    $pulangCepat = "";
                    $alasan = "";
                  } 
                $str .= $this->_vLine; // vertical line
                $str .= str_pad($no, 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
                $str .= str_pad($tanggal, 10, ' ', STR_PAD_BOTH) . $this->_vLine; // Tanggal
                $str .= str_pad($hari, 8, ' ', STR_PAD_BOTH) . $this->_vLine; // Hari
                $str .= str_pad($singkatanStatusAbsen, $this->colWidthStatusKerja, ' ', STR_PAD_BOTH) . $this->_vLine; // Status Kerja
                $str .= str_pad($jamKerjaMasuk, 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Kerja Masuk
                $str .= str_pad($jamKerjaPulang, 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Kerja Pulang
                $str .= str_pad($jamLebihMulai, 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Mulai
                $str .= str_pad($jamLebihSelesai, 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Selesai
                $str .= str_pad($waktuLebihKerja, 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Waktu Lebih Kerja
                $str .= str_pad($waktuTerlambat, 9, ' ', STR_PAD_BOTH) . $this->_vLine; // Waktu Terlambat
                $str .= str_pad($waktuPulangCepat, 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Waktu Pulang Cepat
                $str .= str_pad($sakit, 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Sakit
                $str .= str_pad($ijin, 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Ijin
                $str .= str_pad($alpa, 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Alpa
                $str .= str_pad($cuti, 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Cuti
                $str .= str_pad($lain, 4, ' ', STR_PAD_BOTH) . $this->_vLine; // Lain
                $str .= str_pad($terlambat, 1, ' ', STR_PAD_BOTH) . $this->_vLine; // L: Jumlah Datang Terlambat
                $str .= str_pad($pulangCepat, 1, ' ', STR_PAD_BOTH) . $this->_vLine; // Pulang - Cepat
                $str .= str_pad($arrAlasan[$j], 27, ' ', STR_PAD_BOTH) . $this->_vLine; // Alasan
                //$str .= str_pad($arrAlasan[0], 27, ' ', STR_PAD_BOTH) . $this->_vLine; // Alasan
                //$str .= str_pad($alasan, 27, ' ', STR_PAD_BOTH) . $this->_vLine; // Alasan
                $str .= "\n";
            } /* end of for ($j = 0; $j < $writtenRows; $j++) */
        }

        $retval = array(
            'content' => $str,
            'rows' => $writtenRows
        );

        return $retval;
    }

    public function printLaporan() {
        $result = array(
            'status' => FALSE,
            'message' => NULL
        );
        if (!empty($_POST['kodePegawai'])) {
            $kodePegawai = $_POST['kodePegawai'];
            $tglAwal = $_POST['tglAwal'];
            $tglAkhir = $_POST['tglAkhir'];
            $statusOnCall = $_POST['statusOnCall'];

            $unitKode = $_POST['unitKode'];
            $this->load->model('sdm/laporan_ringkas_kehadiran_model');
            $labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $unitKode));
            $namaUnitParent = $labelTtd['NAMA_SATKER'];
            $jabatanUnitParent = $labelTtd['JABATAN_SATKER'];

            $kode_cetak = 'DAFTAR_HADIR';
            $ipKomputerUser = $_SERVER['REMOTE_ADDR'];
            $printer = $this->getKodePrinterByKodeCetakDok($ipKomputerUser, $kode_cetak, true);
            if (!empty($printer['ip_printer'])) {
                $arrParams = array(
                    'msuKode' => $unitKode,
                    'kodePegawai' => $kodePegawai,
                    'tglAwal' => $tglAwal
                );
                $sinkron = $this->rtnCekVerifSinkron($arrParams);

                if ($sinkron['status']) {
                    $resultData = $this->laporan_daftar_hadir_pegawai_model->getDataLaporan($kodePegawai, $tglAwal, $tglAkhir, $statusOnCall);

                    if ($resultData->num_rows() > 0) {
                        //$today = date("d-m-Y");
                        $data = $resultData->result();

                        $str = "";
                        $str .= chr(27) . chr(108) . chr(1); //set margin left
                        $str .= chr(27) . chr(67) . chr(66); // pagelength : 8 INCH
                        $str .= chr(27) . chr(65) . chr(8); // setting 8/72 inch line spacing
                        $str .= chr(27) . chr(33) . chr(4); // font sempit 17 cpi

                        $str .= $this->lapDaftarHadirKop($data[0]->MSU_NAMA, $data[0]->MPG_GELAR_DEPAN . $data[0]->MPG_NAMA . $data[0]->MPG_GELAR_BELAKANG, $data[0]->MPG_NIP, $tglAwal, $tglAkhir);
                        $str .= $this->lapDaftarHadirTableHeader();


                        $dataCounter = count($data);
                        $rowCounter = 1;
                        $no = 1;
                        $tmpRsaSingkatan = "";
                        $arrKeteranganRsaSingkatan = array();
                        for ($i = 0; $i < $dataCounter; $i++) {
                            $rsaSingkatan = $data[$i]->RSA_SINGKATAN;
                            $rsaNama = $data[$i]->RSA_NAMA;
                            
                            // simpan keterangan status kerja
                            if($tmpRsaSingkatan != $rsaSingkatan) {
                                $tmpRsaSingkatan = $rsaSingkatan;
                                
                                $arrKeteranganRsaSingkatan[$tmpRsaSingkatan] = $rsaNama;
                            }
                            
                            $arrData[] = array(
                                'no' => $no++,
                                'tanggal' => $data[$i]->TANGGAL,
                                'hari' => $data[$i]->HARI,
                                'singkatanStatusAbsen' => $data[$i]->RSA_SINGKATAN,
                                'namaStatusAbsen' => $data[$i]->RSA_NAMA,
                                'jamKerjaMasuk' => $data[$i]->DTPK_JAM_MASUK,
                                'jamKerjaPulang' => $data[$i]->DTPK_JAM_KELUAR,
                                'jamLebihMulai' => $data[$i]->DTPK_JAM_MULAI_LEMBUR,
                                'jamLebihSelesai' => $data[$i]->DTPK_JAM_AKHIR_LEMBUR,
                                'waktuLebihKerja' => $data[$i]->JML_LEBIH_KERJA,
                                'waktuTerlambat' => $data[$i]->JML_TERLAMBAT,
                                'waktuPulangCepat' => $data[$i]->JML_PULANG_CEPAT,
                                'sakit' => $data[$i]->S,
                                'ijin' => $data[$i]->I,
                                'alpa' => $data[$i]->A,
                                'cuti' => $data[$i]->C,
                                'lain' => $data[$i]->LAIN,
                                'terlambat' => $data[$i]->ISTERLAMBAT,
                                'pulangCepat' => $data[$i]->ISPC,
                                'alasan' => $data[$i]->DTPK_ALASAN
                            );
                            $fContent = $this->lapDaftarHadirContent($arrData); // content
                            $str .= $fContent['content'];
                            $rowCounter += $fContent['rows'];
                            unset($arrData); // reset Array
                            // JIKA JUMLAH BARIS SUDAH MENCAPAI XX BARIS, KEMBALIKAN $rowCounter ke 0 (ganti halaman)
                            // ASUMSI UKURAN KERTAS A4
                            if ($rowCounter > 53) {
                                $rowCounter = 1;

                                $str .= $this->lapDaftarHadirBottomClose();
                                $str .= $this->_formatPrinter['formfeed'];

                                $str .= $this->lapDaftarHadirKop($data[0]->MSU_NAMA, $data[0]->MPG_NAMA, $data[0]->MPG_NIP, $tglAwal, $tglAkhir);
                                $str .= $this->lapDaftarHadirTableHeader();
                            }

                            if ($i == $dataCounter - 1) {
                                // CLOSE THE TABLE
                                $str .= $this->lapDaftarHadirBottomClose();
                            } else {
                                if($rowCounter > 1) {
                                    $str .= $this->lapDaftarHadirBottomLiner();
                                }
                            }
                        }

                        /*
                         *  SIGNATURE SECTION
                         */
                        $str .= "\n";
                        $str .= "\n";
                        $str .= "Keterangan Absen:" . "\n";
                        $str .= str_pad("S: Sakit", 13, " ", STR_PAD_RIGHT);
                        $str .= str_pad("I: Ijin", 12, " ", STR_PAD_RIGHT);
                        $str .= str_pad("A: Alpha", 13, " ", STR_PAD_RIGHT);
                        $str .= str_pad("C: Cuti", 12, " ", STR_PAD_RIGHT);
                        $str .= str_pad("Lain: Status Kehadiran Lainnya", 35, " ", STR_PAD_RIGHT);
                        $str .= str_pad("P: Pulang Cepat", 20, " ", STR_PAD_RIGHT);
                        $str .= str_pad("L: Datang Terlambat", 20, " ", STR_PAD_RIGHT);
                        $str .= "\n";
                        $str .= "\n";
                        $str .= "Keterangan Status Kerja:" . "\n";
                        $tmpJmlKolomKeterangan = 0;
                        
                        foreach ($arrKeteranganRsaSingkatan as $singkatan => $keterangan) {
                            $strlenKeterangan = strlen($keterangan);
                            if($strlenKeterangan > 10) {
                                $padLen = 20;
                            } else {
                                $padLen = 13;
                            }
                            $str .= str_pad($singkatan . ": " . substr($keterangan, 0, 16), $padLen, " ", STR_PAD_RIGHT);
                            
                            $tmpJmlKolomKeterangan++;
                            
                            if($tmpJmlKolomKeterangan > 7) {
                                $tmpJmlKolomKeterangan = 0;
                                
                                $str .= "\n";
                            }
                        }
                        $str .= "\n";
                        $str .= "\n";

                        $str .= str_pad("MENGETAHUI", 50, " ", STR_PAD_BOTH) . "";
                        $str .= str_pad("", 20, " ", STR_PAD_BOTH) . "";
                        $str .= str_pad("MENYETUJUI", 50, " ", STR_PAD_BOTH) . "";
                        $str .= "\n";
                        $str .= str_pad(substr($jabatanUnitParent, 0, 50), 50, ' ', STR_PAD_BOTH);
                        $str .= str_pad("", 20, ' ', STR_PAD_BOTH);
                        $str .= str_pad("Administrasi Pelaksana/PJ SDM ", 50, ' ', STR_PAD_BOTH);
                        $str .= "\n";
                        $str .= str_pad("", 50, ' ', STR_PAD_BOTH);
                        $str .= str_pad("", 20, ' ', STR_PAD_BOTH);
                        $str .= str_pad(substr($namaUnitParent, 0, 50), 50, ' ', STR_PAD_BOTH) . "\n";


						$paramsGetKaUnitByKodePegawai = $this->input->post();
                        $strKaUnit = $this->laporan_daftar_hadir_pegawai_model->getKaUnitByKodePegawai($paramsGetKaUnitByKodePegawai);
                        $namaKaUnit = $strKaUnit['namaKaUnit'];
                        $nipKaUnit = $strKaUnit['nipKaUnit'];

                        $strPelaksanaPresensi = $this->laporan_ringkas_kehadiran_model->getDataPegawaiLogin();
                        $namaPelaksanaPresensi = $strPelaksanaPresensi['namaPelaksanaPresensi'];
                        $nipPelaksanaPresensi = $strPelaksanaPresensi['nipPelaksanaPresensi'];

                        $topLine = '';
                        $topLine .= $this->_topLeftCorner; // bottom-left corner -- No
                        $topLine .= str_repeat($this->_hLine, 18); // STATUS DIVERIFIKASI
                        $topLine .= $this->_topRigthCorner;

                        $str .= str_pad("", 50, ' ', STR_PAD_BOTH);
                        $str .= str_pad($topLine, 20, ' ', STR_PAD_BOTH);
                        $str .= str_pad("", 50, ' ', STR_PAD_BOTH) . "\n";

                        $str .= str_pad("", 50, ' ', STR_PAD_BOTH);
                        $str .= str_pad($this->_vLine . $data[0]->TPK_IS_VERIF . $this->_vLine, 20, ' ', STR_PAD_BOTH);
                        $str .= str_pad("", 50, ' ', STR_PAD_BOTH) . "\n";

                        $bottomLine = '';
                        $bottomLine .= $this->_bottomLeftCorner; // bottom-left corner -- No
                        $bottomLine .= str_repeat($this->_hLine, 18); // STATUS DIVERIFIKASI
                        $bottomLine .= $this->_bottomRightCorner;

                        $str .= str_pad("", 50, ' ', STR_PAD_BOTH);
                        $str .= str_pad($bottomLine, 20, ' ', STR_PAD_BOTH);
                        $str .= str_pad("", 50, ' ', STR_PAD_BOTH) . "\n";

                        $str .= "\n";
                        $str .= "\n";
                        $str .= str_pad($namaKaUnit, 50, " ", STR_PAD_BOTH) . "";
                        $str .= str_pad("", 20, " ", STR_PAD_BOTH) . "";
                        $str .= str_pad(substr($namaPelaksanaPresensi, 0, 50), 50, " ", STR_PAD_BOTH) . "\n";
                        $str .= str_pad("_________________", 50, " ", STR_PAD_BOTH) . "";
                        $str .= str_pad("", 20, " ", STR_PAD_BOTH) . "";
                        $str .= str_pad("_________________", 50, ' ', STR_PAD_BOTH) . "\n";
                        $str .= str_pad($nipKaUnit, 50, " ", STR_PAD_BOTH) . "";
                        $str .= str_pad("", 20, " ", STR_PAD_BOTH) . "";
                        $str .= str_pad($nipPelaksanaPresensi, 50, ' ', STR_PAD_BOTH) . "\n";
                        $str .= $this->_formatPrinter['formfeed'];

                        //pr($str);
                        $ret = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $str);
                        $this->log_activity('cetak lap. daftar hadir pegawai', 'laporan dafar hadir pegawai', $this->session->userdata('username'), 'sdm', 'sdm', $_SERVER['REMOTE_ADDR'], $ret);
                        if ($ret) {
                            $result['status'] = TRUE;
                            $result['message'] = 'Data berhasil dikirim ke printer. Tunggu printer mencetak.';
                        } else {
                            $result['status'] = FALSE;
                            $result['message'] = 'Data gagal dikirim ke printer! Harap hubungi administrator IT.';
                        }
                    } else {
                        $result['message'] = 'Proses cetak tidak dapat dilakukan. Data tidak ditemukan.';
                    }
                } else {
                    $result['message'] = $sinkron['msg'];
                }
            } else { // end of ip_printer
                $result['message'] = 'Konfigurasi printer salah! Harap hubungi administrator IT.';
            }
        } else {
            $result['message'] = 'Id Transaksi kosong! Harap hubungi administrator IT.';
        }
        echo json_encode($result);
    }

    function printLaporanPdf() {
        $get = $this->input->get();
        $kodePegawai = $get['kodePegawai']; 
        $tglAwal = $get['tglAwal']; 
        $tglAkhir = $get['tglAkhir'];
        $unitKode = $get['msuKode'];
        $statusOnCall = $get['statusOnCall'];

        if (!empty($kodePegawai) && !empty($tglAwal) && !empty($tglAkhir)) {
            // SELECT DATA
            $laporan = $this->laporan_daftar_hadir_pegawai_model->getDataLaporan($kodePegawai, $tglAwal, $tglAkhir, $statusOnCall);
            $resume = $this->laporan_daftar_hadir_pegawai_model->getDataResume($get);
            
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
                $data['resume'] = $resume->row();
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

    function cekVerifSinkron() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter kosong!'
        );

        if (!empty($_POST['msuKode']) && !empty($_POST['kodePegawai']) && !empty($_POST['tglAwal'])) {
            $arrParams = array(
                'msuKode' => $_POST['msuKode'],
                'kodePegawai' => $_POST['kodePegawai'],
                'tglAwal' => $_POST['tglAwal']
            );

            $response = $this->rtnCekVerifSinkron($arrParams);
        }

        echo json_encode($response);
    }

    function rtnCekVerifSinkron($arrParams) {
        $this->load->model('laporan_ringkas_kehadiran_model');
        $kodePegawai = $arrParams['kodePegawai'];
        $excludePegawai = array();

        if(in_array($kodePegawai, $excludePegawai)) {
            $response['status'] = TRUE;
            $response['msg'] = '';

            return $response;
        }

        $belumVerif = $this->laporan_ringkas_kehadiran_model->dbCekBelumVerifSinkron($arrParams);

        if ($belumVerif->row()->BELUM_VERIF > 0) {
            $response['status'] = FALSE;
            $response['msg'] = 'Proses cetak tidak dapat dilanjutkan. <b>Silakan lakukan verifikasi</b> terlebih dahulu pada aplikasi Sinkronisasi Presensi';
        } else {
            $response['status'] = TRUE;
            $response['msg'] = '';
        }

        return $response;
    }

}

/*
 * End of file laporan_daftar_hadir_pegawai.php
 * Location: /application/modules/sdm/controllers
 */