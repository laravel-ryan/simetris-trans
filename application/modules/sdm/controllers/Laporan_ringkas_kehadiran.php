<?php

/**
 * Laporan Ringkas Kehadiran
 
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 23-04-2019  Yuridi           Initial
 * 24-04-2019  Tri Adi          Bugs cetak excel & all satker
 */

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Laporan_ringkas_kehadiran extends MY_Controller {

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
    private $previlage = ""; 

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $model = array('menu_model', 'sdm/laporan_ringkas_kehadiran_model');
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
        $this->previlage=privilages(array('modul_id' => '952'));

    }

    public function index() {
        $header = "";
        $header .= "<tr></tr>";
        $header .= '<tr>';
        $header .= '<th rowspan="2"></th>';
        $header .= '<th rowspan="2"><b>'.strtoupper(LABEL_NIP).'</b></th>';
        $header .= '<th rowspan="2"><b>Nama<br>Pegawai</b></th>';
        $header .= '<th rowspan="2"><b>Status<br>Pegawai</b></th>';
        $header .= '<th rowspan="2"><b>Total<br>Dinas</b></th>';
        $header .= '<th colspan="2"><b>Hadir di Hari</b></th>';
        $header .= '<th colspan="8"><b>Ketidakhadiran</b></th>';
        $header .= '<th colspan="2"><b>OnCall</b></th>';
        $header .= '<th rowspan="2"><b>Ter<br>lambat</b></th>';
        $header .= '<th rowspan="2"><b>Pulang<br>Cepat</b></th>';
        $header .= '<th rowspan="2"><b>Jam<br>Efektif</b></th>';
        $header .= '<th rowspan="2"><b>Hari<br>Makan</b></th>';
        $header .= '<th rowspan="2"><b>Alpa</b></th>';
        $header .= '<th rowspan="2"><b>Akumulasi<br>Alpa</b></th>';
        $header .= '<th rowspan="2"><b>Lebih Kerja</b></th>';
        $header .= '<th rowspan="2"><b>Akumulasi<br>Lebih Kerja</b></th>';
        $header .= '</tr>';

        $header .= '<tr>';
        $header .= '<th><b>Kerja</b></th>';
        $header .= '<th><b>Libur</b></th>';
        $header .= '<th><b>SD</b></th>';
        $header .= '<th><b>IR</b></th>';
        $header .= '<th><b>A</b></th>';
        $header .= '<th><b>CR</b></th>';
        $header .= '<th><b>CSC</b></th>';
        $header .= '<th><b>TR</b></th>';
        $header .= '<th><b>LA</b></th>';
        $header .= '<th><b>Total</b></th>';
        $header .= '<th><b>Jml</b></th>';
        $header .= '<th><b>Jam</b></th>';
        $header .= '</tr>';

        $data['colHeaders'] = $header;

        $currentYear = date("Y");
        $optionTahun = '';
        for ($i = $currentYear; $i >= 2014; $i--) {
            $optionTahun .= '<option value="' . $i . '">' . $i . '</option>';
        }
        $data['optionTahun'] = $optionTahun;
        $data['setDefaultSatkerOpt'] = $this->session->userdata('isadmin') ? FALSE : TRUE;
        $data['previlage'] = $this->previlage;
        
        $this->render('sdm/view_laporan_ringkas_kehadiran', $data, $this->menu, FALSE);
    }

    function previewLaporan() {
        if (!empty($_POST['bulan']) && !empty($_POST['tahun'])) {
            $msu = array();
            $msu[] = "00";
            $msuKode = !empty($_POST['msuKode']) ? $_POST['msuKode'] : $msu;
            $bulan = $_POST['bulan'];
            $tahun = $_POST['tahun'];
            $statusPegawai = $this->input->post('statusPegawai');
            $kodePegawai = $this->input->post("kodePegawai");

            // SELECT DATA
            $data = $this->laporan_ringkas_kehadiran_model->getDataLaporan($msuKode, $bulan, $tahun, $statusPegawai, $kodePegawai);
            $arrData = $this->arrDataLaporan($data);

            $retval = array(
                'dataRingkasKehadiran' => $arrData
            );
            echo json_encode($retval);
        }
    }

    function arrDataLaporan($objData) {
        $arrData = array();

        if ($objData->num_rows() > 0) {
            foreach ($objData->result() as $row) {
                $arrData[] = array(
                    'nip' => $row->MPG_NIP,
                    'namaPegawai' => $row->MPG_GELAR_DEPAN . $row->MPG_NAMA . $row->MPG_GELAR_BELAKANG . ' ' . $row->RSPG_IS_OUTSOURCHING_TEXT,
                    'status' => $row->STATUS_PEGAWAI,
                    'totalDinas' => $row->TOTAL_DINAS,
                    'hadirKerja' => $row->HADIR_KERJA,
                    'hadirLibur' => $row->HADIR_LIBUR,
                    'sd' => $row->SAKIT_DG_SURAT_DOKTER,
                    'ir' => $row->IJIN_RESMI,
                    'a' => $row->ALPA,
                    'cr' => $row->CUTI_RESMI,
                    'csc' => $row->CUTI_SAKIT_COVID,
                    'tr' => $row->TUGAS_RESMI,
                    'la' => $row->LAIN,
                    'tot' => $row->TOTAL,
                    'oc' => $row->ON_CALL,
                    'toc' => $row->TIME_ONCALL,
                    'terlambat' => $row->JML_TERLAMBAT,
                    'pulangCepat' => $row->JML_PULANG_CEPAT,
                    'jamEfektif' => round($row->JAM_EFEKTIF),
                    'hariMakan' => $row->HADIR_KERJA,
                    'nilaiAlpa' => $row->ALPA_HARI,
                    'nilaiAlpaText' => $row->ALPA_TEXT,
                    'akumulasiAlpa' => $row->AKUMULASI_ALPA_HARI,
                    'akumulasiAlpaText' => $row->AKUMULASI_ALPA_TEXT,
                    'akumulasiLebihKerja' => $row->AKUMULASI_LEBIH_KERJA,
                    'lebihKerjaSebulanText' => $row->LEBIH_KERJA_TEXT,
                    'akumulasiLebihKerjaText' => $row->AKUMULASI_LEBIH_KERJA_TEXT,
                );
            }
        }

        return $arrData;
    }

    public function exportExcel(){
        $inputs = $this->input->post();
        $msu = array();
        $msu[] = "00";
        $msuKode = !empty($inputs['msuKode']) ? $inputs['msuKode'] : $msu;
        $bulan = $inputs['bulan'];
        $tahun = $inputs['tahun'];
        $statusPegawai = $inputs['statusPegawai'];

        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
            );


        
        $this->load->library('excel');
        $filename = "RINGKAS_KEHADIRAN.xls";

        $data = $this->laporan_ringkas_kehadiran_model->getDataLaporan($msuKode, $bulan, $tahun, $statusPegawai);
        $data = $data->result();


        if($data){
            foreach ($data as $key => $value) {
                $response['data'][] = array(
                    ($key+1),
                    'nip' =>' ' . $value->MPG_NIP . ' ',
                    'namaPegawai' => $value->MPG_GELAR_DEPAN . $value->MPG_NAMA . $value->MPG_GELAR_BELAKANG . ' ' . $value->RSPG_IS_OUTSOURCHING_TEXT,
                    'status' => $value->STATUS_PEGAWAI,
                    'satker' => $value->SATKER,
                    'totalDinas' => $value->TOTAL_DINAS,
                    'hadirKerja' => $value->HADIR_KERJA,
                    'hadirLibur' => $value->HADIR_LIBUR,
                    'sd' => $value->SAKIT_DG_SURAT_DOKTER,
                    'ir' => $value->IJIN_RESMI,
                    'a' => $value->ALPA,
                    'cr' => $value->CUTI_RESMI,
                    'csc' => $value->CUTI_SAKIT_COVID,
                    'tr' => $value->TUGAS_RESMI,
                    'la' => $value->LAIN,
                    'tot' => $value->TOTAL,
                    'oc' => $value->ON_CALL,
                    'toc' => $value->TIME_ONCALL,
                    'terlambat' => $value->JML_TERLAMBAT,
                    'pulangCepat' => $value->JML_PULANG_CEPAT,
                    'jamEfektif' => round($value->JAM_EFEKTIF),
                    'hariMakan' => $value->HADIR_KERJA,
                    'nilaiAlpaText' => $value->ALPA_TEXT,
                    'akumulasiAlpaText' => $value->AKUMULASI_ALPA_TEXT,
                    'lebihKerjaSebulanText' => $value->LEBIH_KERJA_TEXT,
                    'akumulasiLebihKerjaText' => $value->AKUMULASI_LEBIH_KERJA_TEXT,
                    'statusVeriv' => $value->TPK_IS_VERIF
                    );
            }
        }
        else {
            $response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
        }

         $arrBulan = array(
             '01' => 'Januari',
             '02' => 'Februari',
             '03' => 'Maret',
             '04' => 'April',
             '05' => 'Mei',
             '06' => 'Juni',
             '07' => 'Juli',
             '08' => 'Agustus',
             '09' => 'September',
             '10' => 'Oktober',
             '11' => 'November',
             '12' => 'Desember'
             );
         $bulanText = '-';
         if (array_key_exists($_POST['bulan'], $arrBulan)) {
             $bulanText = $arrBulan[$_POST['bulan']];
         }
         if ($msuKode[0] == "00") {
             $namaUnit = 'Semua';
         } else {
             $namaUnit = $this->laporan_ringkas_kehadiran_model->getUnitText($msuKode);
         }

        $dataRs = dataRs();

        $this->excel->getActiveSheet()->setCellValue('A1', $dataRs['namaRs'])->mergeCells('A1:T1');
        $this->excel->getActiveSheet()->setCellValue('A2', $dataRs['alamat'])->mergeCells('A2:T2');
        $this->excel->getActiveSheet()->setCellValue('A3', $dataRs['kontak'])->mergeCells('A3:T3');
        $this->excel->getActiveSheet()->setCellValue('A5', 'LAPORAN RINGKAS KEHADIRAN KARYAWAN PER PERIODE')->mergeCells('A5:T5');
        $this->excel->getActiveSheet()->setCellValue('A6', 'Satker : ' . $namaUnit)->mergeCells('A6:T6');
        $this->excel->getActiveSheet()->setCellValue('A7', 'Periode : ' . $bulanText . ' ' . $tahun)->mergeCells('A7:T7');

        $this->excel->getActiveSheet()->setCellValue('A9', 'No.')->mergeCells('A9:A10');
        $this->excel->getActiveSheet()->setCellValue('B9', 'NIP')->mergeCells('B9:B10');
        $this->excel->getActiveSheet()->setCellValue('C9', 'NAMA')->mergeCells('C9:C10');
        $this->excel->getActiveSheet()->setCellValue('D9', 'STATUS')->mergeCells('D9:D10');
        $this->excel->getActiveSheet()->setCellValue('E9', 'SATKER')->mergeCells('E9:E10');
        $this->excel->getActiveSheet()->setCellValue('F9', 'TOTAL DINAS')->mergeCells('F9:F10');
        $this->excel->getActiveSheet()->setCellValue('G9', 'HADIR DI HARI.')->mergeCells('G9:H9');
        $this->excel->getActiveSheet()->setCellValue('I9', 'KETIDAK HADIRAN')->mergeCells('I9:P9');
        $this->excel->getActiveSheet()->setCellValue('Q9', 'ON CALL')->mergeCells('Q9:R9');
        $this->excel->getActiveSheet()->setCellValue('S9', 'TERLAMBAT')->mergeCells('S9:S10');
        $this->excel->getActiveSheet()->setCellValue('T9', 'PULANG CEPAT.')->mergeCells('T9:T10');
        $this->excel->getActiveSheet()->setCellValue('U9', 'JAM EFEKTIF')->mergeCells('U9:U10');
        $this->excel->getActiveSheet()->setCellValue('V9', 'JUMLAH HARI UANG MAKAN')->mergeCells('V9:V10');
        $this->excel->getActiveSheet()->setCellValue('W9', 'ALPA')->mergeCells('W9:W10');
        $this->excel->getActiveSheet()->setCellValue('X9', 'AKUMULASI ALPA')->mergeCells('X9:X10');
        $this->excel->getActiveSheet()->setCellValue('Y9', 'LEBIH KERJA')->mergeCells('Y9:Y10');
        $this->excel->getActiveSheet()->setCellValue('Z9', 'AKUMULASI LEBIH KERJA')->mergeCells('Z9:Z10');
        $this->excel->getActiveSheet()->setCellValue('AA9', 'STATUS VERIF')->mergeCells('AA9:AA10');
        $this->excel->getActiveSheet()->setCellValue('G10', 'KERJA');
        $this->excel->getActiveSheet()->setCellValue('H10', 'LIBUR');
        $this->excel->getActiveSheet()->setCellValue('I10', 'SD');
        $this->excel->getActiveSheet()->setCellValue('J10', 'IR');
        $this->excel->getActiveSheet()->setCellValue('K10', 'A');
        $this->excel->getActiveSheet()->setCellValue('L10', 'CR');
        $this->excel->getActiveSheet()->setCellValue('M10', 'CSC');
        $this->excel->getActiveSheet()->setCellValue('N10', 'TR');
        $this->excel->getActiveSheet()->setCellValue('O10', 'LA');
        $this->excel->getActiveSheet()->setCellValue('P10', 'TOT');
        $this->excel->getActiveSheet()->setCellValue('Q10', 'JML');
        $this->excel->getActiveSheet()->setCellValue('R10', 'JAM');
        $this->excel->getActiveSheet()->fromArray($response['data'], NULL, 'A11');
        $this->excel->getActiveSheet()->getStyle('A1:AA1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A9:AA10')->getFont()->setBold(true);
        // $this->excel->getActiveSheet()->getStyle('A7:K7')->getFont()->setBold(true);
        // for ($col = 'A'; $col !== 'T'; $col++) {
        //     $this->excel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
        // }

        foreach(range('A9','Z10') as $columnID) {
            $this->excel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        $this->excel->getActiveSheet()->getStyle('A1:AA3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A9:AA10')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter->save('php://output');
    }

    function lapRingkasKehadiranKop($namaSatker = NULL, $bulan = NULL, $tahun = NULL) {
        $str = "";

        $dataRs = dataRs();

        $str .= str_pad($dataRs['namaRs'], 135, ' ', STR_PAD_RIGHT) . "\n";
        $str .= str_pad($dataRs['alamat'], 135, ' ', STR_PAD_RIGHT) . "\n";
        $str .= str_pad($dataRs['kontak'], 135, ' ', STR_PAD_RIGHT) . "\n";
        $str .= "\n\n";

        $str .= str_pad("LAPORAN RINGKAS KEHADIRAN KARYAWAN PER PERIODE", 135, ' ', STR_PAD_BOTH) . "\n";
        $str .= "\n";
        $str .= str_pad("Satker", 65, ' ', STR_PAD_LEFT);
        $str .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
        $str .= str_pad(substr($namaSatker, 0, 65), 65, ' ', STR_PAD_RIGHT) . "";
        $str .= "\n";

        $arrBulan = array(
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        );
        $bulanText = '';

        if (array_key_exists($bulan, $arrBulan)) {
            $bulanText = $arrBulan[$bulan];
        }

        $str .= str_pad("Periode", 65, ' ', STR_PAD_LEFT) . "";
        $str .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
        $str .= str_pad(substr($bulanText . ' ' . $tahun, 0, 65), 65, ' ', STR_PAD_RIGHT) . "";
        $str .= "\n";
        $str .= "\n";

        return $str;
    }

    function lapRingkasKehadiranTableHeader() {
        /*
         * TABLE WIDTH : 119 (left corner to the rignt corner)
         */
        $str = "";
        $str .= $this->_topLeftCorner; // top-left corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tDown; // NIP
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_tDown; // Nama
        $str .= str_repeat($this->_hLine, 30);
        $str .= $this->_tDown; // Total Dinas
        $str .= str_repeat($this->_hLine, 5);
        $str .= $this->_tDown; // Hadir di Hari
        $str .= str_repeat($this->_hLine, 11);
        $str .= $this->_tDown; // Ketidakhadiran
        $str .= str_repeat($this->_hLine, 17);
        $str .= $this->_tDown; // Datang Terlambat
        $str .= str_repeat($this->_hLine, 9);
        $str .= $this->_tDown; // Pulang Cepat
        $str .= str_repeat($this->_hLine, 6);
        $str .= $this->_tDown; // Jam Efektif
        $str .= str_repeat($this->_hLine, 7);
        $str .= $this->_topRigthCorner; // top right corner
        $str .= "\n";

        $str .= $this->_vLine; // vertical line
        $str .= str_pad("", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("", 20, ' ', STR_PAD_BOTH) . $this->_vLine; // Nip
        $str .= str_pad("", 30, ' ', STR_PAD_BOTH) . $this->_vLine; // Nama
        $str .= str_pad("Total", 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Total - Dinas
        $str .= str_pad("Hadir Hari", 11, ' ', STR_PAD_BOTH) . $this->_vLine; // Hadir di Hari
        $str .= str_pad("Ketidakhadiran", 17, ' ', STR_PAD_BOTH) . $this->_vLine; // Ketidakhadiran
        $str .= str_pad("Datang", 9, ' ', STR_PAD_BOTH) . $this->_vLine; // Datang - Lambat
        $str .= str_pad("Pulang", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Pulang - Cepat
        $str .= str_pad("Jam", 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam - Efektif
        $str .= "\n";

        /*         * ****************************** Begin 3rd Row  ************************************* */
        $str .= $this->_vLine; // vertical line
        $str .= str_pad("No", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("NIP", 20, ' ', STR_PAD_BOTH) . $this->_vLine; // Nip
        $str .= str_pad("Nama Pegawai", 30, ' ', STR_PAD_BOTH) . $this->_vLine; // Nama
        $str .= str_pad("", 5, ' ', STR_PAD_BOTH) . $this->_tLeft; // Total - Dinas

        $str .= str_repeat($this->_hLine, 5); // Hadir di Hari - Kerja
        $str .= "" . $this->_tDown; // Separator ---> Hadir di Hari Kerja - Libur
        $str .= str_repeat($this->_hLine, 5); // Hadir di Hari - Libur
        $str .= $this->_tPlus; // Separator ---> Hadir - Ketidakhadiran

        $str .= str_repeat($this->_hLine, 2); // SD
        $str .= $this->_tDown; // Separator ---> SD - IR
        $str .= str_repeat($this->_hLine, 2); // IR
        $str .= $this->_tDown; // Separator ---> IR - A
        $str .= str_repeat($this->_hLine, 2); // A
        $str .= $this->_tDown; // Separator ---> A - CR
        $str .= str_repeat($this->_hLine, 2); // CR
        $str .= $this->_tDown; // Separator ---> CR - TR
        $str .= str_repeat($this->_hLine, 2); // TR
        $str .= $this->_tDown; // Separator ---> TR - LA
        $str .= str_repeat($this->_hLine, 2); // LA
        $str .= $this->_tRight; // Separator ---> Kolom LA - Kolom Datang Terlambat

        $str .= str_pad("", 9, ' ', STR_PAD_BOTH) . $this->_vLine; // Datang - Terlambat
        $str .= str_pad("", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Pulang - Cepat
        $str .= str_pad("", 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam - Efektif
        $str .= "\n";
        /*         * ****************************** End of 3rd Row  ************************************* */

        $str .= $this->_vLine; // vertical line
        $str .= str_pad("", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("", 20, ' ', STR_PAD_BOTH) . $this->_vLine; // NIP
        $str .= str_pad("", 30, ' ', STR_PAD_BOTH) . $this->_vLine; // Nama
        $str .= str_pad("Dinas", 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Total - Dinas
        $str .= str_pad("Kerja", 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Hadir di Hari - Kerja
        $str .= str_pad("Libur", 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Hadir di Hari - Libur
        $str .= str_pad("SD", 2, ' ', STR_PAD_BOTH) . $this->_vLine; // SD
        $str .= str_pad("IR", 2, ' ', STR_PAD_BOTH) . $this->_vLine; // IR
        $str .= str_pad("A", 2, ' ', STR_PAD_BOTH) . $this->_vLine; // A
        $str .= str_pad("CR", 2, ' ', STR_PAD_BOTH) . $this->_vLine; // CR
        $str .= str_pad("TR", 2, ' ', STR_PAD_BOTH) . $this->_vLine; // TR
        $str .= str_pad("LA", 2, ' ', STR_PAD_BOTH) . $this->_vLine; // LA
        $str .= str_pad("Terlambat", 9, ' ', STR_PAD_BOTH) . $this->_vLine; // L: Jumlah Datang Terlambat
        $str .= str_pad("Cepat", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Pulang - Cepat
        $str .= str_pad("Efektif", 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Efektif
        $str .= "\n";

        $str .= $this->_tLeft; // bottom-left corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tPlus; // NIP
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_tPlus; // Nama
        $str .= str_repeat($this->_hLine, 30);
        $str .= $this->_tPlus; // Total Dinas
        $str .= str_repeat($this->_hLine, 5);
        $str .= $this->_tPlus; // Separator --> Total Dinas - Hadir di Hari

        $str .= str_repeat($this->_hLine, 5); // Hadir di Hari - Kerja
        $str .= "" . $this->_tPlus; // Separator ---> Hadir di Hari Kerja - Libur
        $str .= str_repeat($this->_hLine, 5); // Hadir di Hari - Libur
        $str .= $this->_tPlus; // Separator ---> Hadir - Ketidakhadiran

        $str .= str_repeat($this->_hLine, 2); // SD
        $str .= $this->_tPlus; // Separator ---> SD - IR
        $str .= str_repeat($this->_hLine, 2); // IR
        $str .= $this->_tPlus; // Separator ---> IR - A
        $str .= str_repeat($this->_hLine, 2); // A
        $str .= $this->_tPlus; // Separator ---> A - CR
        $str .= str_repeat($this->_hLine, 2); // CR
        $str .= $this->_tPlus; // Separator ---> CR - TR
        $str .= str_repeat($this->_hLine, 2); // TR
        $str .= $this->_tPlus; // Separator ---> TR - LA
        $str .= str_repeat($this->_hLine, 2); // LA
        $str .= $this->_tPlus; // Separator ---> Kolom LA - Kolom Datang Terlambat

        $str .= str_repeat($this->_hLine, 9);
        $str .= $this->_tPlus; // Total Lebih Kerja
        $str .= str_repeat($this->_hLine, 6);
        $str .= $this->_tPlus; // Datang Lambat
        $str .= str_repeat($this->_hLine, 7);
        $str .= $this->_tRight; // bottom-right
        $str .= "\n";

        return $str;
    }

    function lapRingkasKehadiranBottomLiner() {
        $str = "";
        $str .= $this->_tLeft; // T left-corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tPlus; // NIP
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_tPlus; // Nama
        $str .= str_repeat($this->_hLine, 30);
        $str .= $this->_tPlus; // Total Dinas
        $str .= str_repeat($this->_hLine, 5);
        $str .= $this->_tPlus; // Separator --> Total Dinas - Hadir di Hari

        $str .= str_repeat($this->_hLine, 5); // Hadir di Hari - Kerja
        $str .= "" . $this->_tPlus; // Separator ---> Hadir di Hari Kerja - Libur
        $str .= str_repeat($this->_hLine, 5); // Hadir di Hari - Libur
        $str .= $this->_tPlus; // Separator ---> Hadir - Ketidakhadiran

        $str .= str_repeat($this->_hLine, 2); // SD
        $str .= $this->_tPlus; // Separator ---> SD - IR
        $str .= str_repeat($this->_hLine, 2); // IR
        $str .= $this->_tPlus; // Separator ---> IR - A
        $str .= str_repeat($this->_hLine, 2); // A
        $str .= $this->_tPlus; // Separator ---> A - CR
        $str .= str_repeat($this->_hLine, 2); // CR
        $str .= $this->_tPlus; // Separator ---> CR - TR
        $str .= str_repeat($this->_hLine, 2); // TR
        $str .= $this->_tPlus; // Separator ---> TR - LA
        $str .= str_repeat($this->_hLine, 2); // LA
        $str .= $this->_tPlus; // Separator ---> Kolom LA - Kolom Datang Terlambat

        $str .= str_repeat($this->_hLine, 9);
        $str .= $this->_tPlus; // Total Lebih Kerja
        $str .= str_repeat($this->_hLine, 6);
        $str .= $this->_tPlus; // Datang Lambat
        $str .= str_repeat($this->_hLine, 7);
        $str .= $this->_tRight; // T right-corner
        $str .= "\n";
        return $str;
    }

    function lapRingkasKehadiranBottomClose() {
        $str = "";
        $str .= $this->_bottomLeftCorner; // bottom-left corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tUp; // NIP
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_tUp; // Nama
        $str .= str_repeat($this->_hLine, 30);
        $str .= $this->_tUp; // Total Dinas
        $str .= str_repeat($this->_hLine, 5);
        $str .= $this->_tUp; // Separator --> Total Dinas - Hadir di Hari

        $str .= str_repeat($this->_hLine, 5); // Hadir di Hari - Kerja
        $str .= "" . $this->_tUp; // Separator ---> Hadir di Hari Kerja - Libur
        $str .= str_repeat($this->_hLine, 5); // Hadir di Hari - Libur
        $str .= $this->_tUp; // Separator ---> Hadir - Ketidakhadiran

        $str .= str_repeat($this->_hLine, 2); // SD
        $str .= $this->_tUp; // Separator ---> SD - IR
        $str .= str_repeat($this->_hLine, 2); // IR
        $str .= $this->_tUp; // Separator ---> IR - A
        $str .= str_repeat($this->_hLine, 2); // A
        $str .= $this->_tUp; // Separator ---> A - CR
        $str .= str_repeat($this->_hLine, 2); // CR
        $str .= $this->_tUp; // Separator ---> CR - TR
        $str .= str_repeat($this->_hLine, 2); // TR
        $str .= $this->_tUp; // Separator ---> TR - LA
        $str .= str_repeat($this->_hLine, 2); // LA
        $str .= $this->_tUp; // Separator ---> Kolom LA - Kolom Datang Terlambat

        $str .= str_repeat($this->_hLine, 9);
        $str .= $this->_tUp; // Total Lebih Kerja
        $str .= str_repeat($this->_hLine, 6);
        $str .= $this->_tUp; // Datang Lambat
        $str .= str_repeat($this->_hLine, 7);
        $str .= $this->_bottomRightCorner; // bottom-right
        $str .= "\n";
        return $str;
    }

    function lapRingkasKehadiranContent($arrData) {
        $str = "";

        for ($i = 0; $i < count($arrData); $i++) {
            $wrapNama = wordwrap($arrData[$i]['nama'], 30, "|");

            $arrNama = explode("|", $wrapNama);

            $writtenRows = count($arrNama);
            for ($j = 0; $j < $writtenRows; $j++) {
                if ($j == 0) {
                    $no = $arrData[$i]['no'];
                    $nip = $arrData[$i]['nip'];
                    $status = $arrData[$i]['status'];
                    $totalDinas = $arrData[$i]['totalDinas'];
                    $hadirKerja = $arrData[$i]['hadirKerja'];
                    $hadirLibur = $arrData[$i]['hadirLembur'];
                    $sd = $arrData[$i]['sd'];
                    $ir = $arrData[$i]['ir'];
                    $a = $arrData[$i]['a'];
                    $cr = $arrData[$i]['cr'];
                    $tr = $arrData[$i]['tr'];
                    $la = $arrData[$i]['la'];
                    $tot = $arrData[$i]['tot'];
                    $oc = $arrData[$i]['oc'];
                    $toc = $arrData[$i]['toc'];
                    $terlambat = $arrData[$i]['terlambat'];
                    $pulangCepat = $arrData[$i]['pulangCepat'];
                    $jamEfektif = $arrData[$i]['jamEfektif'];
                    $hariMakan = $arrData[$i]['hariMakan'];
                } else {
                    $no = "";
                    $nip = "";
                    $status = "";
                    $totalDinas = "";
                    $hadirKerja = "";
                    $hadirLibur = "";
                    $sd = "";
                    $ir = "";
                    $a = "";
                    $cr = "";
                    $tr = "";
                    $la = "";
                    $tot = "";
                    $oc = "";
                    $toc = "";
                    $terlambat = "";
                    $pulangCepat = "";
                    $jamEfektif = "";
                    $hariMakan = "";
                }
                $str .= $this->_vLine; // vertical line
                $str .= str_pad($no, 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
                $str .= str_pad($nip, 20, ' ', STR_PAD_BOTH) . $this->_vLine; // NIP
                $str .= str_pad($arrNama[$j], 30, ' ', STR_PAD_RIGHT) . $this->_vLine; // Nama
                $str .= str_pad($totalDinas, 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Total - Dinas
                $str .= str_pad($hadirKerja, 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Hadir di Hari - Kerja
                $str .= str_pad($hadirLibur, 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Hadir di Hari - Libur
                $str .= str_pad($sd, 2, ' ', STR_PAD_BOTH) . $this->_vLine; // SD
                $str .= str_pad($ir, 2, ' ', STR_PAD_BOTH) . $this->_vLine; // IR
                $str .= str_pad($a, 2, ' ', STR_PAD_BOTH) . $this->_vLine; // A
                $str .= str_pad($cr, 2, ' ', STR_PAD_BOTH) . $this->_vLine; // CR
                $str .= str_pad($tr, 2, ' ', STR_PAD_BOTH) . $this->_vLine; // TR
                $str .= str_pad($la, 2, ' ', STR_PAD_BOTH) . $this->_vLine; // LA
                $str .= str_pad($terlambat, 9, ' ', STR_PAD_BOTH) . $this->_vLine; // L: Jumlah Datang Terlambat
                $str .= str_pad($pulangCepat, 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Pulang - Cepat
                $str .= str_pad($jamEfektif, 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Efektif
                $str .= "\n";
            }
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

        $post = $this->input->post();
        if (!empty($post['msuKode'])) {

            $kodeUnit = $post['msuKode'];
            $bulan = $post['bulan'];
            $tahun = $post['tahun'];
            $statusPegawai = $post['statusPegawai'];

            $namaUnit = $this->laporan_ringkas_kehadiran_model->getUnitText($kodeUnit);
            $labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $kodeUnit));
            $namaUnitParent = $labelTtd['NAMA_SATKER'];
            $jabatanUnitParent = $labelTtd['JABATAN_SATKER'];

            $kode_cetak = 'RINGKAS_HADIR';
            $ipKomputerUser = $_SERVER['REMOTE_ADDR'];
            $printer = $this->getKodePrinterByKodeCetakDok($ipKomputerUser, $kode_cetak, true);
            if (!empty($printer['ip_printer'])) {

                $sinkron = $this->rtnCekVerifSinkron($post);

                if ($sinkron['status']) {
                    $resultData = $this->laporan_ringkas_kehadiran_model->getDataLaporan($kodeUnit, $bulan, $tahun, $statusPegawai);

                    if ($resultData->num_rows() > 0) {
                        //$today = date("d-m-Y");

                        $str = "";
                        $str .= chr(27) . chr(108) . chr(1); //set margin left
                        $str .= chr(27) . chr(67) . chr(66); // pagelength : 8 INCH
                        $str .= chr(27) . chr(65) . chr(8); // setting 8/72 inch line spacing
                        $str .= chr(27) . chr(33) . chr(4); // font sempit 17 cpi

                        $str .= $this->lapRingkasKehadiranKop($namaUnit, $bulan, $tahun);
                        $str .= $this->lapRingkasKehadiranTableHeader();

                        $data = $resultData->result();
                        $dataCounter = count($data);
                        $rowCounter = 1;
                        $no = 1;
                        for ($i = 0; $i < $dataCounter; $i++) {
                            $arrData[] = array(
                                'no' => $no++,
                                'nip' => $data[$i]->MPG_NIP,
                                'nama' => $data[$i]->MPG_GELAR_DEPAN . $data[$i]->MPG_NAMA . $data[$i]->MPG_GELAR_BELAKANG,
                                'totalDinas' => $data[$i]->TOTAL_DINAS,
                                'hadirKerja' => $data[$i]->HADIR_KERJA,
                                'hadirLembur' => $data[$i]->HADIR_LIBUR,
                                'sd' => $data[$i]->SAKIT_DG_SURAT_DOKTER,
                                'ir' => $data[$i]->IJIN_RESMI,
                                'a' => $data[$i]->ALPA,
                                'cr' => $data[$i]->CUTI_RESMI,
                                'tr' => $data[$i]->TUGAS_RESMI,
                                'la' => $data[$i]->LAIN,
                                'terlambat' => $data[$i]->JML_TERLAMBAT,
                                'pulangCepat' => $data[$i]->JML_PULANG_CEPAT,
                                'jamEfektif' => round($data[$i]->JAM_EFEKTIF)
                            );
                            $fContent = $this->lapRingkasKehadiranContent($arrData); // content
                            $str .= $fContent['content'];
                            $rowCounter += $fContent['rows'];
                            unset($arrData); // reset Array
                            // JIKA JUMLAH BARIS SUDAH MENCAPAI XX BARIS, KEMBALIKAN $rowCounter ke 0 (ganti halaman)
                            if ($rowCounter > 36) {
                                $rowCounter = 0;

                                $str .= $this->lapRingkasKehadiranBottomClose();
                                $str .= $this->_formatPrinter['formfeed'];

                                $str .= $this->lapRingkasKehadiranKop($namaUnit, $bulan, $tahun);
                                $str .= $this->lapRingkasKehadiranTableHeader();
                            }

                            if ($i == $dataCounter - 1) {
                                // CLOSE THE TABLE
                                $str .= $this->lapRingkasKehadiranBottomClose();
                            } else {
                                $str .= $this->lapRingkasKehadiranBottomLiner();
                            }
                        }

                        /*
                         *  SIGNATURE SECTION
                         */
                        $str .= "\n";
                        $str .= "\n";
                        $str .= "Keterangan :" . "\n";
                        $str .= "SD : Sakit dengan surat keterangan dokter" . "\n";
                        $str .= "IR : Izin resmi per surat pribadi/keluarga" . "\n";
                        $str .= "A  : Abstain atau alpha atau tanpa keterangan" . "\n";
                        $str .= "CR : Cuti resmi ditujukan dengan surat cuti yang sah" . "\n";
                        $str .= "TR : Tugas resmi ditujukan dengan surat tugas untuk kepentingan dinas" . "\n";
                        $str .= "LA : Lain-lain" . "\n";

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

                        $strKaUnit = $this->laporan_ringkas_kehadiran_model->getKaUnitByKodeUnit($kodeUnit);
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

                        $str .= str_pad(substr($namaKaUnit, 0, 50), 50, " ", STR_PAD_BOTH) . "";
                        $str .= str_pad("", 20, " ", STR_PAD_BOTH) . "";
                        $str .= str_pad(substr($namaPelaksanaPresensi, 0, 50), 50, ' ', STR_PAD_BOTH) . "\n";
                        $str .= str_pad("_________________", 50, " ", STR_PAD_BOTH) . "";
                        $str .= str_pad("", 20, " ", STR_PAD_BOTH) . "";
                        $str .= str_pad("_________________", 50, ' ', STR_PAD_BOTH) . "\n";
                        $str .= str_pad($nipKaUnit, 50, " ", STR_PAD_BOTH) . "";
                        $str .= str_pad("", 20, " ", STR_PAD_BOTH) . "";
                        $str .= str_pad($nipPelaksanaPresensi, 50, ' ', STR_PAD_BOTH) . "\n";
                        $str .= $this->_formatPrinter['formfeed'];

                        $ret = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $str);
                        $this->log_activity('cetak lap. ringkas kehadiran pegawai', 'trans sinkronisasi presensi', $this->session->userdata('username'), 'sdm', 'sdm', $_SERVER['REMOTE_ADDR'], $ret);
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
                } else { // end of status verif
                    $result['message'] = $sinkron['msg'];
                }
            } else {
                $result['message'] = 'Konfigurasi printer salah! Harap hubungi administrator IT.';
            }
        } else { // end of if !empty msuKode
            $result['message'] = 'Id Transaksi kosong! Harap hubungi administrator IT.';
        }
        echo json_encode($result);
    }

    function printLaporanPdf() {
        if (!empty($_GET['msuKode']) && !empty($_GET['bulan']) && !empty($_GET['tahun']) && isset($_GET['statusPegawai'])) {
            $msuKode = $_GET['msuKode'];
            $bulan = $_GET['bulan'];
            $tahun = $_GET['tahun'];
            $statusPegawai = $_GET['statusPegawai'];
            $ukuranKertas = !empty($_GET['ukuranKertas']) ? $_GET['ukuranKertas'] : PDF_PAGE_FORMAT;

            // SELECT DATA
            $lapRingkas = $this->laporan_ringkas_kehadiran_model->getDataLaporan($msuKode, $bulan, $tahun, $statusPegawai);
            $strKaUnit = $this->laporan_ringkas_kehadiran_model->getKaUnitByKodeUnit($msuKode);
            $strPelaksanaPresensi = $this->laporan_ringkas_kehadiran_model->getDataPegawaiLogin();

            if ($lapRingkas->num_rows()) {
                $arrBulan = array(
                    '01' => 'Januari',
                    '02' => 'Februari',
                    '03' => 'Maret',
                    '04' => 'April',
                    '05' => 'Mei',
                    '06' => 'Juni',
                    '07' => 'Juli',
                    '08' => 'Agustus',
                    '09' => 'September',
                    '10' => 'Oktober',
                    '11' => 'November',
                    '12' => 'Desember'
                );
                $bulanText = '-';
                if (array_key_exists($bulan, $arrBulan)) {
                    $bulanText = $arrBulan[$bulan];
                }

                $namaUnit = $this->laporan_ringkas_kehadiran_model->getUnitText($msuKode);
                $labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $msuKode));
                $namaUnitParent = $labelTtd['NAMA_SATKER'];
                $jabatanUnitParent = $strKaUnit['jabatanKaUnit'];

                $data['namaUnit'] = $namaUnit;
                $data['kodeUnitParent'] = $msuKode[0];
                $data['namaUnitParent'] = $namaUnitParent;
                $data['jabatanUnitParent'] = $jabatanUnitParent;
                $data['bulan'] = $bulanText;
                $data['tahun'] = $tahun;
                $data['ukuranKertas'] = $ukuranKertas;
                $data['dataLaporanRingkasKehadiran'] = $lapRingkas->result();
                $data['namaKaUnit'] = $strKaUnit['namaKaUnit'];
                $data['nipKaUnit'] = $strKaUnit['nipKaUnit'];
                $data['namaPelaksanaPresensi'] = $strPelaksanaPresensi['namaPelaksanaPresensi'];
                $data['nipPelaksanaPresensi'] = $strPelaksanaPresensi['nipPelaksanaPresensi'];
                $this->load->view('sdm/view_pdf_ringkas_kehadiran', $data);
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

        $post = $this->input->post();
        if (!empty($post['msuKode']) && !empty($post['bulan']) && !empty($post['tahun'])) {
            $response = $this->rtnCekVerifSinkron($post);
        }

        echo json_encode($response);
    }

    function rtnCekVerifSinkron($arrParams) {
        $msuKode = $arrParams['msuKode'];
        $exclude = array();
        
        if($exclude) {
            foreach($exclude as $val) {
                if(in_array($val, $msuKode)) {
                    $response['status'] = TRUE;
                    $response['msg'] = '';

                    return $response;
                }
            }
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
 * End of file laporan_ringkas_kehadiran.php
 * Location: /application/modules/sdm/controllers
 */