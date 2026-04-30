<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class laporan_status_hadir_harian extends MY_Controller {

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

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $model = array('menu_model', 'sdm/laporan_status_hadir_harian_model', 'sdm/laporan_ringkas_kehadiran_model');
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
    }

    public function index() {
        $header = "";
        $header .= "<tr></tr>";
        $header .= '<tr>';
        $header .= '<th rowspan="2"></th>';
        $header .= '<th rowspan="2"><b>'. strtoupper(LABEL_NIP) .'</b></th>';
        $header .= '<th rowspan="2"><b>Nama Pegawai</b></th>';
        $header .= '<th colspan="2"><b>Jam Hadir</b></th>';
        $header .= '<th colspan="2"><b>Jam Lebih Kerja</b></th>';
        $header .= '<th rowspan="2"><b>Lebih Kerja</b></th>';
        $header .= '<th rowspan="2"><b>Terlambat</b></th>';
        $header .= '<th rowspan="2"><b>P. Cepat</b></th>';
        $header .= '<th rowspan="2"><b>Status Kerja</b></th>';
        $header .= '</tr>';

        $header .= '<tr>';
        $header .= '<th><b>Masuk</b></th>';
        $header .= '<th><b>Pulang</b></th>';
        $header .= '<th><b>Mulai</b></th>';
        $header .= '<th><b>Selesai</b></th>';
        $header .= '</tr>';

        $data['colHeaders'] = $header;

        $currentYear = date("Y");
        $optionTahun = '';
        for ($i = $currentYear; $i >= 2014; $i--) {
            $optionTahun .= '<option value="' . $i . '">' . $i . '</option>';
        }
        $data['optionTahun'] = $optionTahun;
        $data['setDefaultSatkerOpt'] = $this->session->userdata('isadmin') ? FALSE : TRUE;

        $this->render('sdm/view_laporan_status_hadir_harian', $data, $this->menu, FALSE);
    }

    function previewLaporan() {
        if (!empty($_POST['msuKode']) && !empty($_POST['tanggal'])) {
            $msuKode = $_POST['msuKode'];
            $tanggal = $_POST['tanggal'];
            $onCall = ($_POST['onCall'] == 'true') ? TRUE : FALSE;

            $params = array(
                'msuKode' => $msuKode,
                'tanggal' => $tanggal,
                'onCall' => $onCall,
            );

            // SELECT DATA
            $data = $this->laporan_status_hadir_harian_model->getDataLaporan($params);
            $arrData = $this->arrDataLaporan($data);

            $retval = array(
                'dataStatusHadirHarian' => $arrData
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
                    'namaPegawai' => $row->MPG_GELAR_DEPAN . $row->MPG_NAMA . $row->MPG_GELAR_BELAKANG,
                    'jamKerjaMasuk' => $row->DTPK_JAM_MASUK,
                    'jamKerjaPulang' => $row->DTPK_JAM_KELUAR,
                    'jamLebihMulai' => $row->DTPK_JAM_MULAI_LEMBUR,
                    'jamLebihSelesai' => $row->DTPK_JAM_AKHIR_LEMBUR,
                    'totalLebihKerja' => $row->JML_LEBIH_KERJA,
                    'terlambat' => $row->JML_TERLAMBAT,
                    'pulangCepat' => $row->JML_PULANG_CEPAT,
                    'statusKerja' => $row->ALASAN
                );
            }
        }

        return $arrData;
    }

    function lapStatusHadirHarianKop($namaSatker = NULL, $tanggal = NULL) {
        $str = "";

        $dataRs = dataRs();

        $str .= str_pad($dataRs['namaRs'], 135, ' ', STR_PAD_RIGHT) . "\n";
        $str .= str_pad($dataRs['alamat'], 135, ' ', STR_PAD_RIGHT) . "\n";
        $str .= str_pad($dataRs['kontak'], 135, ' ', STR_PAD_RIGHT) . "\n";
        $str .= "\n\n";

        $str .= str_pad("LAPORAN STATUS HADIR HARIAN KARYAWAN PER PERIODE", 135, ' ', STR_PAD_BOTH) . "\n";
        $str .= "\n";
        $str .= str_pad("Satker", 65, ' ', STR_PAD_LEFT);
        $str .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
        $str .= str_pad(substr($namaSatker, 0, 65), 65, ' ', STR_PAD_RIGHT) . "";
        $str .= "\n";

        $str .= str_pad("Hari", 65, ' ', STR_PAD_LEFT) . "";
        $str .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
        $str .= str_pad(substr(getDayIndonesian($tanggal), 0, 65), 65, ' ', STR_PAD_RIGHT) . "";
        $str .= "\n";

        $str .= str_pad("Tanggal", 65, ' ', STR_PAD_LEFT) . "";
        $str .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
        $str .= str_pad(substr($tanggal, 0, 65), 65, ' ', STR_PAD_RIGHT) . "";
        $str .= "\n";
        $str .= "\n";

        return $str;
    }

    function lapStatusHadirHarianTableHeader() {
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
        $str .= $this->_tDown; // Jam Kerja
        $str .= str_repeat($this->_hLine, 12);
        $str .= $this->_tDown; // Jam Lebih Kerja
        $str .= str_repeat($this->_hLine, 13);
        $str .= $this->_tDown; // Lebih Kerja
        $str .= str_repeat($this->_hLine, 6);
        $str .= $this->_tDown; // Lambat
        $str .= str_repeat($this->_hLine, 9);
        $str .= $this->_tDown; // Pulang Cepat
        $str .= str_repeat($this->_hLine, 6);
        $str .= $this->_tDown; // Jam Efektif
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_topRigthCorner; // top right corner
        $str .= "\n";

        $str .= $this->_vLine; // vertical line
        $str .= str_pad("", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("", 20, ' ', STR_PAD_BOTH) . $this->_vLine; // Nip
        $str .= str_pad("", 30, ' ', STR_PAD_BOTH) . $this->_vLine; // Nama
        $str .= str_pad("Jam Hadir", 12, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Kerja
        $str .= str_pad("Lebih Kerja", 13, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Kerja
        $str .= str_pad("Lebih", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Lebih - Kerja
        $str .= str_pad("Lambat", 9, ' ', STR_PAD_BOTH) . $this->_vLine; // Lambat
        $str .= str_pad("Pulang", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Pulang - Cepat
        $str .= str_pad("Status", 20, ' ', STR_PAD_BOTH) . $this->_vLine; // Status - Kerja
        $str .= "\n";

        /*         * ****************************** Begin 3rd Row  ************************************* */
        $str .= $this->_vLine; // vertical line
        $str .= str_pad("No", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("NIP", 20, ' ', STR_PAD_BOTH) . $this->_vLine; // Nip
        $str .= str_pad("Nama Pegawai", 30, ' ', STR_PAD_BOTH) . $this->_tLeft; // Nama

        $str .= str_repeat($this->_hLine, 5); // Jam Kerja - Masuk
        $str .= "" . $this->_tDown; // Separator ---> Jam Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 6); // Jam Kerja - Pulang
        $str .= $this->_tPlus; // Separator ---> Jam Kerja - Jam Lebih Kerja

        $str .= str_repeat($this->_hLine, 5); // Jam Lebih Kerja - Masuk
        $str .= "" . $this->_tDown; // Separator ---> Jam Lebih Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja - Pulang
        $str .= $this->_tRight; // Separator ---> Jam Lebih Kerja - Lebih Kerja

        $str .= str_pad("", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Lebih - Kerja
        $str .= str_pad("", 9, ' ', STR_PAD_BOTH) . $this->_vLine; // Lambat
        $str .= str_pad("", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Pulang - Cepat
        $str .= str_pad("", 20, ' ', STR_PAD_BOTH) . $this->_vLine; // Status - Kerja
        $str .= "\n";
        /*         * ****************************** End of 3rd Row  ************************************* */

        $str .= $this->_vLine; // vertical line
        $str .= str_pad("", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("", 20, ' ', STR_PAD_BOTH) . $this->_vLine; // NIP
        $str .= str_pad("", 30, ' ', STR_PAD_BOTH) . $this->_vLine; // Nama
        $str .= str_pad("Masuk", 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Kerja - Masuk
        $str .= str_pad("Pulang", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Kerja - Pulang
        $str .= str_pad("Mulai", 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Kerja - Mulai
        $str .= str_pad("Selesai", 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Kerja - Selesai
        $str .= str_pad("Kerja", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Lebih - Kerja
        $str .= str_pad("Lambat", 9, ' ', STR_PAD_BOTH) . $this->_vLine; // Lambat
        $str .= str_pad("Cepat", 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Pulang - Cepat
        $str .= str_pad("Kerja", 20, ' ', STR_PAD_BOTH) . $this->_vLine; // Status - Kerja
        $str .= "\n";

        $str .= $this->_tLeft; // bottom-left corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tPlus; // NIP
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_tPlus; // Nama
        $str .= str_repeat($this->_hLine, 30);
        $str .= $this->_tPlus;

        $str .= str_repeat($this->_hLine, 5); // Jam Kerja - Masuk
        $str .= "" . $this->_tPlus; // Separator ---> Jam Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 6); // Jam Kerja - Pulang
        $str .= $this->_tPlus; // Separator ---> Jam Kerja - Jam Lebih Kerja

        $str .= str_repeat($this->_hLine, 5); // Jam Lebih Kerja - Masuk
        $str .= "" . $this->_tPlus; // Separator ---> Jam Lebih Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja - Pulang
        $str .= $this->_tPlus; // Separator ---> Jam Lebih Kerja - Lebih Kerja

        $str .= str_repeat($this->_hLine, 6); // Lebih Kerja
        $str .= $this->_tPlus; // Datang Lambat
        $str .= str_repeat($this->_hLine, 9);
        $str .= $this->_tPlus; // Pulang Cepat
        $str .= str_repeat($this->_hLine, 6);
        $str .= $this->_tPlus; // Status Kerja
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_tRight; // bottom-right
        $str .= "\n";

        return $str;
    }

    function lapStatusHadirHarianBottomLiner() {
        $str = "";
        $str .= $this->_tLeft; // bottom-left corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tPlus; // NIP
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_tPlus; // Nama
        $str .= str_repeat($this->_hLine, 30);
        $str .= $this->_tPlus;

        $str .= str_repeat($this->_hLine, 5); // Jam Kerja - Masuk
        $str .= "" . $this->_tPlus; // Separator ---> Jam Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 6); // Jam Kerja - Pulang
        $str .= $this->_tPlus; // Separator ---> Jam Kerja - Jam Lebih Kerja

        $str .= str_repeat($this->_hLine, 5); // Jam Lebih Kerja - Masuk
        $str .= "" . $this->_tPlus; // Separator ---> Jam Lebih Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja - Pulang
        $str .= $this->_tPlus; // Separator ---> Jam Lebih Kerja - Lebih Kerja

        $str .= str_repeat($this->_hLine, 6); // Lebih Kerja
        $str .= $this->_tPlus; // Datang Lambat
        $str .= str_repeat($this->_hLine, 9);
        $str .= $this->_tPlus; // Pulang Cepat
        $str .= str_repeat($this->_hLine, 6);
        $str .= $this->_tPlus; // Status Kerja
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_tRight; // bottom-right
        $str .= "\n";
        return $str;
    }

    function lapStatusHadirHarianBottomClose() {
        $str = "";
        $str .= $this->_bottomLeftCorner; // bottom-left corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tUp; // NIP
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_tUp; // Nama
        $str .= str_repeat($this->_hLine, 30);
        $str .= $this->_tUp;

        $str .= str_repeat($this->_hLine, 5); // Jam Kerja - Masuk
        $str .= "" . $this->_tUp; // Separator ---> Jam Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 6); // Jam Kerja - Pulang
        $str .= $this->_tUp; // Separator ---> Jam Kerja - Jam Lebih Kerja

        $str .= str_repeat($this->_hLine, 5); // Jam Lebih Kerja - Masuk
        $str .= "" . $this->_tUp; // Separator ---> Jam Lebih Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja - Pulang
        $str .= $this->_tUp; // Separator ---> Jam Lebih Kerja - Lebih Kerja

        $str .= str_repeat($this->_hLine, 6); // Lebih Kerja
        $str .= $this->_tUp; // Datang Lambat
        $str .= str_repeat($this->_hLine, 9);
        $str .= $this->_tUp; // Pulang Cepat
        $str .= str_repeat($this->_hLine, 6);
        $str .= $this->_tUp; // Status Kerja
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_bottomRightCorner; // bottom-right
        $str .= "\n";
        return $str;
    }

    function lapStatusHadirHarianContent($arrData) {
        $str = "";

        for ($i = 0; $i < count($arrData); $i++) {
            $wrapNama = wordwrap($arrData[$i]['nama'], 30, "|");

            $arrNama = explode("|", $wrapNama);

            $writtenRows = count($arrNama);
            for ($j = 0; $j < $writtenRows; $j++) {
                if ($j == 0) {
                    $no = $arrData[$i]['no'];
                    $nip = $arrData[$i]['nip'];
                    $jamKerjaMasuk = $arrData[$i]['jamKerjaMasuk'];
                    $jamKerjaPulang = $arrData[$i]['jamKerjaPulang'];
                    $jamLebihMulai = $arrData[$i]['jamLebihMulai'];
                    $jamLebihSelesai = $arrData[$i]['jamLebihSelesai'];
                    $lebihKerja = $arrData[$i]['lebihKerja'];
                    $terlambat = $arrData[$i]['terlambat'];
                    $pulangCepat = $arrData[$i]['pulangCepat'];
                    $statusKerja = $arrData[$i]['statusKerja'];
                } else {
                    $no = "";
                    $nip = "";
                    $jamKerjaMasuk = "";
                    $jamKerjaPulang = "";
                    $jamLebihMulai = "";
                    $jamLebihSelesai = "";
                    $lebihKerja = "";
                    $terlambat = "";
                    $pulangCepat = "";
                    $statusKerja = "";
                }
                $str .= $this->_vLine; // vertical line
                $str .= str_pad($no, 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
                $str .= str_pad($nip, 20, ' ', STR_PAD_BOTH) . $this->_vLine; // NIP
                $str .= str_pad($arrNama[$j], 30, ' ', STR_PAD_RIGHT) . $this->_vLine; // Nama
                $str .= str_pad($jamKerjaMasuk, 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Kerja Masuk
                $str .= str_pad($jamKerjaPulang, 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Kerja Pulang
                $str .= str_pad($jamLebihMulai, 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Kerja Mulai
                $str .= str_pad($jamLebihSelesai, 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Kerja Selesai
                $str .= str_pad($lebihKerja, 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Lebih - Kerja
                $str .= str_pad($terlambat, 9, ' ', STR_PAD_BOTH) . $this->_vLine; // Lambat
                $str .= str_pad($pulangCepat, 6, ' ', STR_PAD_BOTH) . $this->_vLine; // Pulang - Cepat
                $str .= str_pad(substr($statusKerja, 0, 20), 20, ' ', STR_PAD_BOTH) . $this->_vLine; // Status - Kerja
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
        if (!empty($_POST['kodeUnit'])) {

            $kodeUnit = $_POST['kodeUnit'];
            $tanggal = $_POST['tanggal'];
            $onCall = ($_POST['onCall'] == 'true') ? TRUE : FALSE;

            $namaUnit = $this->laporan_ringkas_kehadiran_model->getUnitText($kodeUnit);
            $labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $kodeUnit));
            $namaUnitParent = $labelTtd['NAMA_SATKER'];
            $jabatanUnitParent = $labelTtd['JABATAN_SATKER'];

            $kode_cetak = 'STATUS_HADIR';
            $ipKomputerUser = $_SERVER['REMOTE_ADDR'];
            $printer = $this->getKodePrinterByKodeCetakDok($ipKomputerUser, $kode_cetak, true);
            if (!empty($printer['ip_printer'])) {
                /*                 * *VALIDASI DINONAKTIFKAN 24 JULI 2015 */
                /* $arrParams = array(
                  'msuKode' => $kodeUnit,
                  'tglAwal' => $tanggal
                  );
                  $sinkron = $this->rtnCekVerifSinkron($arrParams);

                  if ($sinkron['status']) { */
                $params = array(
                    'msuKode' => $kodeUnit,
                    'tanggal' => $tanggal,
                    'onCall' => $onCall,
                );
                $resultData = $this->laporan_status_hadir_harian_model->getDataLaporan($params);

                if ($resultData->num_rows() > 0) {
                    //$today = date("d-m-Y");

                    $str = "";
                    $str .= chr(27) . chr(108) . chr(1); //set margin left
                    $str .= chr(27) . chr(67) . chr(66); // pagelength : 8 INCH
                    $str .= chr(27) . chr(65) . chr(8); // setting 8/72 inch line spacing
                    $str .= chr(27) . chr(33) . chr(4); // font sempit 17 cpi

                    $str .= $this->lapStatusHadirHarianKop($namaUnit, $tanggal);
                    $str .= $this->lapStatusHadirHarianTableHeader();

                    $data = $resultData->result();
                    $dataCounter = count($data);
                    $rowCounter = 1;
                    $no = 1;
                    for ($i = 0; $i < $dataCounter; $i++) {
                        $arrData[] = array(
                            'no' => $no++,
                            'nip' => $data[$i]->MPG_NIP,
                            'nama' => $data[$i]->MPG_GELAR_DEPAN . $data[$i]->MPG_NAMA . $data[$i]->MPG_GELAR_BELAKANG,
                            'jamKerjaMasuk' => $data[$i]->DTPK_JAM_MASUK,
                            'jamKerjaPulang' => $data[$i]->DTPK_JAM_KELUAR,
                            'jamLebihMulai' => $data[$i]->DTPK_JAM_MULAI_LEMBUR,
                            'jamLebihSelesai' => $data[$i]->DTPK_JAM_AKHIR_LEMBUR,
                            'lebihKerja' => $data[$i]->JML_LEBIH_KERJA,
                            'terlambat' => $data[$i]->JML_TERLAMBAT,
                            'pulangCepat' => $data[$i]->JML_PULANG_CEPAT,
                            'statusKerja' => $data[$i]->ALASAN
                        );
                        $fContent = $this->lapStatusHadirHarianContent($arrData); // content
                        $str .= $fContent['content'];
                        $rowCounter += $fContent['rows'];
                        unset($arrData); // reset Array
                        // JIKA JUMLAH BARIS SUDAH MENCAPAI XX BARIS, KEMBALIKAN $rowCounter ke 0 (ganti halaman)
                        if ($rowCounter > 36) {
                            $rowCounter = 0;

                            $str .= $this->lapStatusHadirHarianBottomClose();
                            $str .= $this->_formatPrinter['formfeed'];

                            $str .= $this->lapStatusHadirHarianKop($namaUnit, $tanggal);
                            $str .= $this->lapStatusHadirHarianTableHeader();
                        }

                        if ($i == $dataCounter - 1) {
                            // CLOSE THE TABLE
                            $str .= $this->lapStatusHadirHarianBottomClose();
                        } else {
                            $str .= $this->lapStatusHadirHarianBottomLiner();
                        }
                    }

                    /*
                     *  SIGNATURE SECTION
                     */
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

                    $this->load->model('sdm/laporan_ringkas_kehadiran_model');
                    $strKaUnit = $this->laporan_ringkas_kehadiran_model->getKaUnitByKodeUnit($kodeUnit);
                    $namaKaUnit = $strKaUnit['namaKaUnit'];
                    $nipKaUnit = $strKaUnit['nipKaUnit'];

                    $strPelaksanaPresensi = $this->laporan_ringkas_kehadiran_model->getDataPegawaiLogin();
                    $namaPelaksanaPresensi = $strPelaksanaPresensi['namaPelaksanaPresensi'];
                    $nipPelaksanaPresensi = $strPelaksanaPresensi['nipPelaksanaPresensi'];

                    $topLine = '';
                    /*                     * *UNCOMMENT THESE LINE BELOW IF VERIF STATE NEED TO BE SHOWN */
                    /*                     * *BEGIN */
                    //$topLine .= $this->_topLeftCorner; // bottom-left corner -- No
                    //$topLine .= str_repeat($this->_hLine, 18); // STATUS DIVERIFIKASI
                    //$topLine .= $this->_topRigthCorner;
                    /*                     * *END */

                    $str .= str_pad("", 50, ' ', STR_PAD_BOTH);
                    /*                     * *UNCOMMENT THESE LINE BELOW IF VERIF STATE NEED TO BE SHOWN */
                    /*                     * *BEGIN */
                    //$str .= str_pad($topLine, 20, ' ', STR_PAD_BOTH);
                    /*                     * *END */
                    $str .= str_pad("", 50, ' ', STR_PAD_BOTH) . "\n";

                    $str .= str_pad("", 50, ' ', STR_PAD_BOTH);
                    /*                     * *UNCOMMENT THESE LINE BELOW IF VERIF STATE NEED TO BE SHOWN */
                    /*                     * *BEGIN */
                    //$str .= str_pad($this->_vLine . $data[0]->TPK_IS_VERIF . $this->_vLine, 20, ' ', STR_PAD_BOTH);
                    /*                     * *END */
                    $str .= str_pad("", 50, ' ', STR_PAD_BOTH) . "\n";

                    $bottomLine = '';
                    /*                     * *UNCOMMENT THESE LINE BELOW IF VERIF STATE NEED TO BE SHOWN */
                    /*                     * *BEGIN */
                    /* $bottomLine .= $this->_bottomLeftCorner; // bottom-left corner -- No
                      $bottomLine .= str_repeat($this->_hLine, 18); // STATUS DIVERIFIKASI
                      $bottomLine .= $this->_bottomRightCorner; */
                    /*                     * *END */

                    $str .= str_pad("", 50, ' ', STR_PAD_BOTH);
                    $str .= str_pad($bottomLine, 20, ' ', STR_PAD_BOTH);
                    $str .= str_pad("", 50, ' ', STR_PAD_BOTH) . "\n";

                    $str .= "\n";
                    $str .= str_pad($namaKaUnit, 50, " ", STR_PAD_BOTH) . "";
                    $str .= str_pad("", 20, " ", STR_PAD_BOTH) . "";
                    $str .= str_pad(substr($namaPelaksanaPresensi, 0, 50), 50, ' ', STR_PAD_BOTH) . "\n";
                    $str .= str_pad("_________________", 50, " ", STR_PAD_BOTH) . "";
                    $str .= str_pad("", 20, " ", STR_PAD_BOTH) . "";
                    $str .= str_pad("_________________", 50, ' ', STR_PAD_BOTH) . "\n";
                    $str .= str_pad($nipKaUnit, 50, " ", STR_PAD_BOTH) . "";
                    $str .= str_pad("", 20, " ", STR_PAD_BOTH) . "";
                    $str .= str_pad($nipPelaksanaPresensi, 50, ' ', STR_PAD_BOTH) . "\n";
                    $str .= $this->_formatPrinter['formfeed'];

                    //print_r($str);die;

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
                /*                 * *END OF VALIDASI VERIF BULANAN */
                /* } else {
                  $result['message'] = $sinkron['msg'];
                  } */
            } else {
                $result['message'] = 'Konfigurasi printer salah! Harap hubungi administrator IT.';
            }
        } else {
            $result['message'] = 'Id Transaksi kosong! Harap hubungi administrator IT.';
        }
        echo json_encode($result);
    }

    function printLaporanPdf() {
        if (!empty($_GET['msuKode']) && !empty($_GET['tanggal'])) {
            $msuKode = $_GET['msuKode'];
            $tanggal = $_GET['tanggal'];
            $onCall = ($_GET['onCall'] == 'true') ? TRUE : FALSE;

            $params = array(
                'msuKode' => $msuKode,
                'tanggal' => $tanggal,
                'onCall' => $onCall,
            );

            // SELECT DATA
            $laporan = $this->laporan_status_hadir_harian_model->getDataLaporan($params);
            $this->load->model('sdm/laporan_ringkas_kehadiran_model');
            $strKaUnit = $this->laporan_ringkas_kehadiran_model->getKaUnitByKodeUnit($msuKode);
            $strPelaksanaPresensi = $this->laporan_ringkas_kehadiran_model->getDataPegawaiLogin();
            if ($laporan->num_rows()) {

                $namaUnit = $this->laporan_ringkas_kehadiran_model->getUnitText($msuKode);
                $labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $msuKode));
                $namaUnitParent = $labelTtd['NAMA_SATKER'];
                $jabatanUnitParent = $labelTtd['JABATAN_SATKER'];

                $data['namaUnit'] = $namaUnit;
                $data['namaUnitParent'] = $namaUnitParent;
                $data['jabatanUnitParent'] = $jabatanUnitParent;
                $data['tanggal'] = $tanggal;
                $data['dataLaporan'] = $laporan->result();
                $data['namaKaUnit'] = $strKaUnit['namaKaUnit'];
                $data['nipKaUnit'] = $strKaUnit['nipKaUnit'];
                $data['namaPelaksanaPresensi'] = $strPelaksanaPresensi['namaPelaksanaPresensi'];
                $data['nipPelaksanaPresensi'] = $strPelaksanaPresensi['nipPelaksanaPresensi'];

                $this->load->view('sdm/view_pdf_status_hadir_harian', $data);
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

        if (!empty($_POST['msuKode']) && !empty($_POST['tglAwal'])) {
            $arrParams = array(
                'msuKode' => $_POST['msuKode'],
                'tglAwal' => $_POST['tglAwal']
            );

            $response = $this->rtnCekVerifSinkron($arrParams);
        }

        echo json_encode($response);
    }

    function rtnCekVerifSinkron($arrParams) {
        $this->load->model('laporan_ringkas_kehadiran_model');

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
 * End of file laporan_status_hadir_harian.php
 * Location: /application/modules/sdm/controllers
 */