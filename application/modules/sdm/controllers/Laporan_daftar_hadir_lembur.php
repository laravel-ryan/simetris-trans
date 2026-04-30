<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class laporan_daftar_hadir_lembur extends MY_Controller {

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
        $model = array('menu_model', 'sdm/laporan_daftar_hadir_lembur_model', 'sdm/laporan_ringkas_kehadiran_model', 'sdm/trans_status_shift_absensi_model');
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
        $header .= '<th rowspan="2">CETAK?</th>';
        $header .= '<th rowspan="2"><b>'. strtoupper(LABEL_NIP) .'</b></th>';
        $header .= '<th rowspan="2"><b>Nama Pegawai</b></th>';
        $header .= '<th rowspan="2"><b>Tanggal</b></th>';
        $header .= '<th colspan="2"><b>Jam Lebih Kerja</b></th>';
        $header .= '<th rowspan="2"><b>Jumlah Lebih Kerja</b></th>';
        $header .= '</tr>';

        $header .= '<tr>';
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

        $dataPegawai = $this->trans_status_shift_absensi_model->getAllPegawai();
        $dataDropdownPegawai = $this->getArrOptionPegawai($dataPegawai);
        $data['dataDropdownPegawai'] = json_encode($dataDropdownPegawai);
        $data['setDefaultSatkerOpt'] = $this->session->userdata('isadmin') ? FALSE : TRUE;

        $this->render('sdm/view_laporan_daftar_hadir_lembur', $data, $this->menu, FALSE);
    }

    function previewLaporan() {
        if (!empty($_POST['kodeUnit']) && !empty($_POST['tanggalAwal']) && !empty($_POST['tanggalAkhir'])) {
            $params = $this->input->post();

            // SELECT DATA
            $data = $this->laporan_daftar_hadir_lembur_model->getDataLaporan($params);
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
                    'dtpkId' => $row->DTPK_ID,
                    'statusCetak' => '0',
                    'kodePegawai' => $row->MST_PEGAWAI_MPG_KODE,
                    'nip' => $row->MPG_NIP,
                    'namaPegawai' => $row->MPG_GELAR_DEPAN . $row->MPG_NAMA . $row->MPG_GELAR_BELAKANG,
                    'jamLebihMulai' => $row->DTPK_JAM_MULAI_LEMBUR,
                    'tanggal' => $row->TANGGAL,
                    'jamLebihSelesai' => $row->DTPK_JAM_AKHIR_LEMBUR,
                    'jumlahLebihKerja' => $row->JML_LEBIH_KERJA,
                );
            }
        }

        return $arrData;
    }

    function lapStatusHadirLemburHarianKop($params) {
        $namaUnit = $params['namaUnit'];
        $tanggalAwal = $params['tanggalAwal'];
        $tanggalAkhir = $params['tanggalAkhir'];

        $str = "";

        $dataRs = dataRs();

        $str .= str_pad($dataRs['namaRs'], 135, ' ', STR_PAD_RIGHT) . "\n";
        $str .= str_pad($dataRs['alamat'], 135, ' ', STR_PAD_RIGHT) . "\n";
        $str .= str_pad($dataRs['kontak'], 135, ' ', STR_PAD_RIGHT) . "\n";
        $str .= "\n\n";

        $str .= str_pad("LAPORAN KELEBIHAN JAM KERJA HARIAN PEGAWAI", 135, ' ', STR_PAD_BOTH) . "\n";
        $str .= "\n";
        $str .= str_pad("Satker", 65, ' ', STR_PAD_LEFT);
        $str .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
        $str .= str_pad(substr($namaUnit, 0, 65), 65, ' ', STR_PAD_RIGHT) . "";
        $str .= "\n";

        $str .= str_pad("Tanggal", 65, ' ', STR_PAD_LEFT) . "";
        $str .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
        if($tanggalAwal == $tanggalAkhir) {
            $str .= str_pad(substr($tanggalAwal, 0, 65), 65, ' ', STR_PAD_RIGHT) . "";
        } else {
            $str .= str_pad(substr($tanggalAwal . ' s.d. ' . $tanggalAkhir, 0, 65), 65, ' ', STR_PAD_RIGHT) . "";
        }
        $str .= "\n";
        $str .= "\n";

        return $str;
    }

    function lapStatusHadirLemburHarianTableHeader() {
        /*
         * TABLE WIDTH : 119 (left corner to the rignt corner)
         */
        $str = "";
        $str .= $this->_topLeftCorner; // top-left corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tDown; // NIP
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_tDown; // Nama
        $str .= str_repeat($this->_hLine, 40);
        $str .= $this->_tDown; // Jam Lebih Kerja
        $str .= str_repeat($this->_hLine, 15);
        $str .= $this->_tDown; // Tanda Tangan
        $str .= str_repeat($this->_hLine, 30);
        $str .= $this->_topRigthCorner; // top right corner
        $str .= "\n";

        $str .= $this->_vLine; // vertical line
        $str .= str_pad("", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("", 20, ' ', STR_PAD_BOTH) . $this->_vLine; // Nip
        $str .= str_pad("", 40, ' ', STR_PAD_BOTH) . $this->_vLine; // Nama
        $str .= str_pad("Jam Lebih Kerja", 15, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Kerja
        $str .= str_pad("", 12, ' ', STR_PAD_BOTH) . $this->_vLine; // Tanda Tangan
        $str .= str_pad("", 18, ' ', STR_PAD_BOTH) . $this->_vLine; // Tanda Tangan
        $str .= "\n";

        /*         * ****************************** Begin 3rd Row  ************************************* */
        $str .= $this->_vLine; // vertical line
        $str .= str_pad("No", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("NIP", 20, ' ', STR_PAD_BOTH) . $this->_vLine; // Nip
        $str .= str_pad("Nama Pegawai", 40, ' ', STR_PAD_BOTH) . $this->_tLeft; // Nama


        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja - Masuk
        $str .= "" . $this->_tDown; // Separator ---> Jam Lebih Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja - Pulang
        $str .= $this->_tRight; // Separator ---> Jam Lebih Kerja - Lebih Kerja
        $str .= str_pad("Jumlah", 12, ' ', STR_PAD_BOTH) . $this->_vLine; // Jumlah Lebih Kerja
        $str .= str_pad("Tanda Tangan", 18, ' ', STR_PAD_BOTH) . $this->_vLine; // Tanda Tangan
        $str .= "\n";
        /*         * ****************************** End of 3rd Row  ************************************* */

        $str .= $this->_vLine; // vertical line
        $str .= str_pad("", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("", 20, ' ', STR_PAD_BOTH) . $this->_vLine; // NIP
        $str .= str_pad("", 40, ' ', STR_PAD_BOTH) . $this->_vLine; // Nama
        $str .= str_pad("Mulai", 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Kerja - Mulai
        $str .= str_pad("Selesai", 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Kerja - Selesai
        $str .= str_pad("Lebih Kerja", 12, ' ', STR_PAD_BOTH) . $this->_vLine; // Jumlah Lebih Kerja
        $str .= str_pad("", 18, ' ', STR_PAD_BOTH) . $this->_vLine; // Tanda tangan
        $str .= "\n";

        $str .= $this->_tLeft; // bottom-left corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tPlus; // NIP
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_tPlus; // Nama
        $str .= str_repeat($this->_hLine, 40);
        $str .= $this->_tPlus;

        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja - Masuk
        $str .= "" . $this->_tPlus; // Separator ---> Jam Lebih Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja - Pulang
        $str .= $this->_tPlus; // Separator ---> Jam Lebih Kerja - Jumlah Lebih Kerja

        $str .= str_repeat($this->_hLine, 12); // Jumlah lebih kerja
        $str .= $this->_tPlus; // Separator ---> JumlahLebih Kerja - Tanda Tangan
        $str .= str_repeat($this->_hLine, 18); // Tanda Tangan
        $str .= $this->_tRight; // bottom-right
        $str .= "\n";

        return $str;
    }

    function lapStatusHadirLemburHarianBottomLiner() {
        $str = "";
        $str .= $this->_tLeft; // bottom-left corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tPlus; // NIP
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_tPlus; // Nama
        $str .= str_repeat($this->_hLine, 40);
        $str .= $this->_tPlus;

        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja - Masuk
        $str .= "" . $this->_tPlus; // Separator ---> Jam Lebih Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja - Pulang
        $str .= $this->_tPlus; // Separator ---> Jam Lebih Kerja - Jumlah Lebih Kerja

        $str .= str_repeat($this->_hLine, 12); // Jumlah Lebih Kerja
        $str .= $this->_tPlus; // Separator ---> Jumlah Lebih Kerja - Tanda Tangan
        $str .= str_repeat($this->_hLine, 18); // Tanda Tangan
        $str .= $this->_tRight; // bottom-right
        $str .= "\n";
        return $str;
    }

    function lapStatusHadirLemburHarianBottomClose() {
        $str = "";
        $str .= $this->_bottomLeftCorner; // bottom-left corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tUp; // NIP
        $str .= str_repeat($this->_hLine, 20);
        $str .= $this->_tUp; // Nama
        $str .= str_repeat($this->_hLine, 40);
        $str .= $this->_tUp;

        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja - Masuk
        $str .= "" . $this->_tUp; // Separator ---> Jam Lebih Kerja Masuk - Pulang
        $str .= str_repeat($this->_hLine, 7); // Jam Lebih Kerja - Pulang
        $str .= $this->_tUp; // Separator ---> Jam Lebih Kerja - Jumlah Lebih Kerja

        $str .= str_repeat($this->_hLine, 12); // Jumlah Lebih Kerja
        $str .= $this->_tUp; // Separator ---> Jumlah Lebih Kerja - Tanda Tangan
        $str .= str_repeat($this->_hLine, 18); // Tanda Tangan
        $str .= $this->_bottomRightCorner; // bottom-right
        $str .= "\n";
        return $str;
    }

    function lapStatusHadirLemburHarianContent($arrData) {
        $str = "";

        for ($i = 0; $i < count($arrData); $i++) {
            $wrapNama = wordwrap($arrData[$i]['nama'], 40, "|");

            $arrNama = explode("|", $wrapNama);

            $writtenRows = count($arrNama);
            for ($j = 0; $j < $writtenRows; $j++) {
                if ($j == 0) {
                    $no = $arrData[$i]['no'];
                    $nip = $arrData[$i]['nip'];
                    $jamLebihMulai = $arrData[$i]['jamLebihMulai'];
                    $jamLebihSelesai = $arrData[$i]['jamLebihSelesai'];
                    $jumlahLebihKerja = $arrData[$i]['jumlahLebihKerja'];
                } else {
                    $no = "";
                    $nip = "";
                    $jamLebihMulai = "";
                    $jamLebihSelesai = "";
                    $jumlahLebihKerja = "";
                }
                $str .= $this->_vLine; // vertical line
                $str .= str_pad($no, 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
                $str .= str_pad($nip, 20, ' ', STR_PAD_BOTH) . $this->_vLine; // NIP
                $str .= str_pad($arrNama[$j], 40, ' ', STR_PAD_RIGHT) . $this->_vLine; // Nama
                $str .= str_pad($jamLebihMulai, 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Kerja Mulai
                $str .= str_pad($jamLebihSelesai, 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Lebih Kerja Selesai
                $str .= str_pad($jumlahLebihKerja, 12, ' ', STR_PAD_BOTH) . $this->_vLine; // Jumlah Lebih Kerja

                $pad = "";
                if (!empty($no)) {
                    if ($no % 2 == 0) {
                        $pad .= str_repeat(" ", 10);
                    }
                }
                $str .= str_pad($pad . $no . ".", 18, ' ', STR_PAD_RIGHT) . $this->_vLine; // Tanda Tangan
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
            $params = $this->input->post();

            $kodeUnit = $params['kodeUnit'];
            $tanggalAwal = $params['tanggalAwal'];
            $tanggalAkhir = $params['tanggalAkhir'];
            $kodePegawai = $params['kodePegawai'];


            $namaUnit = $this->laporan_ringkas_kehadiran_model->getUnitText($kodeUnit);
            $labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $kodeUnit));
            $namaUnitParent = $labelTtd['NAMA_SATKER'];
            $jabatanUnitParent = $labelTtd['JABATAN_SATKER'];        

            $arrParamsKop = array(
                'namaUnit' => $namaUnit,
                'tanggalAwal' => $tanggalAwal,
                'tanggalAkhir' => $tanggalAkhir

            );

            $kode_cetak = 'HADIR_LEMBUR';
            $ipKomputerUser = $_SERVER['REMOTE_ADDR'];
            $printer = $this->getKodePrinterByKodeCetakDok($ipKomputerUser, $kode_cetak, true);
            if (!empty($printer['ip_printer'])) {
                $arrParams = array(
                    'msuKode' => $kodeUnit,
                    'kodePegawai' => $kodePegawai,
                    'tglAwal' => $tanggalAwal
                );
                // $sinkron = $this->rtnCekVerifSinkron($arrParams);
                //if ($sinkron['status']) {
                $resultData = $this->laporan_daftar_hadir_lembur_model->getDataLaporan($params);
                $strKaUnit = $this->laporan_ringkas_kehadiran_model->getKaUnitByKodeUnit($kodeUnit);
                $strPelaksanaPresensi = $this->laporan_ringkas_kehadiran_model->getDataPegawaiLogin();

                if ($resultData->num_rows() > 0) {
                    //$today = date("d-m-Y");

                    $str = "";
                    $str .= chr(27) . chr(108) . chr(1); //set margin left
                    $str .= chr(27) . chr(67) . chr(66); // pagelength : 8 INCH
                    $str .= chr(27) . chr(65) . chr(8); // setting 8/72 inch line spacing
                    $str .= chr(27) . chr(33) . chr(4); // font sempit 17 cpi

                    $str .= $this->lapStatusHadirLemburHarianKop($arrParamsKop);
                    $str .= $this->lapStatusHadirLemburHarianTableHeader();

                    $data = $resultData->result();
                    $dataCounter = count($data);
                    $rowCounter = 1;
                    $no = 1;
                    for ($i = 0; $i < $dataCounter; $i++) {
                        $arrData[] = array(
                            'no' => $no++,
                            'nip' => $data[$i]->MPG_NIP,
                            'nama' => $data[$i]->MPG_GELAR_DEPAN . $data[$i]->MPG_NAMA . $data[$i]->MPG_GELAR_BELAKANG,
                            'jamLebihMulai' => $data[$i]->DTPK_JAM_MULAI_LEMBUR,
                            'jamLebihSelesai' => $data[$i]->DTPK_JAM_AKHIR_LEMBUR,
                            'jumlahLebihKerja' => $data[$i]->JML_LEBIH_KERJA,
                        );
                        $fContent = $this->lapStatusHadirLemburHarianContent($arrData); // content
                        $str .= $fContent['content'];
                        $rowCounter += $fContent['rows'];
                        unset($arrData); // reset Array
                        // JIKA JUMLAH BARIS SUDAH MENCAPAI XX BARIS, KEMBALIKAN $rowCounter ke 0 (ganti halaman)
                        if ($rowCounter > 36) {
                            $rowCounter = 0;

                            $str .= $this->lapStatusHadirLemburHarianBottomClose();
                            $str .= $this->_formatPrinter['formfeed'];

                            $str .= $this->lapStatusHadirLemburHarianKop($arrParamsKop);
                            $str .= $this->lapStatusHadirLemburHarianTableHeader();
                        }

                        if ($i == $dataCounter - 1) {
                            // CLOSE THE TABLE
                            $str .= $this->lapStatusHadirLemburHarianBottomClose();
                        } else {
                            $str .= $this->lapStatusHadirLemburHarianBottomLiner();
                        }
                    }

                    /*
                     *  SIGNATURE SECTION
                     */
                    $str .= "\n";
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

                    $topLine = '';
                    /*                     * *UNCOMMENT THESE LINE BELOW IF VERIF STATE NEED TO BE SHOWN */
                    /*                     * *BEGIN */
                    /* $topLine .= $this->_topLeftCorner; // bottom-left corner -- No
                      $topLine .= str_repeat($this->_hLine, 18); // STATUS DIVERIFIKASI
                      $topLine .= $this->_topRigthCorner; */
                    /*                     * *END */


                    $str .= str_pad("", 50, ' ', STR_PAD_BOTH);
                    /*                     * *UNCOMMENT THESE LINE BELOW IF VERIF STATE NEED TO BE SHOWN */
                    /*                     * *BEGIN */
                    //$str .= str_pad($topLine, 20, ' ', STR_PAD_BOTH);
                    /*                     * *END */
                    $str .= str_pad("", 50, ' ', STR_PAD_BOTH) . "\n";

                    /*                     * *UNCOMMENT THESE LINE BELOW IF VERIF STATE NEED TO BE SHOWN */
                    /*                     * *BEGIN */
                    //$str .= str_pad("", 50, ' ', STR_PAD_BOTH);
                    //$str .= str_pad($this->_vLine . $data[0]->TPK_IS_VERIF . $this->_vLine, 20, ' ', STR_PAD_BOTH);
                    /*                     * *END* */
                    $str .= str_pad("", 50, ' ', STR_PAD_BOTH) . "\n";

                    $bottomLine = '';
                    /*                     * *UNCOMMENT THESE LINE BELOW IF VERIF STATE NEED TO BE SHOWN */
                    /*                     * *BEGIN */
                    /* $bottomLine .= $this->_bottomLeftCorner; // bottom-left corner -- No
                      $bottomLine .= str_repeat($this->_hLine, 18); // STATUS DIVERIFIKASI
                      $bottomLine .= $this->_bottomRightCorner; */
                    /*                     * *END* */

                    $str .= str_pad("", 50, ' ', STR_PAD_BOTH);
                    $str .= str_pad($bottomLine, 20, ' ', STR_PAD_BOTH);
                    $str .= str_pad("", 50, ' ', STR_PAD_BOTH) . "\n";

                    $str .= "\n";
                    $str .= str_pad($strKaUnit['namaKaUnit'], 50, " ", STR_PAD_BOTH) . "";
                    $str .= str_pad("", 20, " ", STR_PAD_BOTH) . "";
                    $str .= str_pad(substr($strPelaksanaPresensi['namaPelaksanaPresensi'], 0, 50), 50, ' ', STR_PAD_BOTH) . "\n";
                    $str .= str_pad("___________________", 50, " ", STR_PAD_BOTH) . "";
                    $str .= str_pad("", 20, " ", STR_PAD_BOTH) . "";
                    $str .= str_pad("___________________", 50, ' ', STR_PAD_BOTH) . "\n";
                    $str .= str_pad($strKaUnit['nipKaUnit'], 50, " ", STR_PAD_BOTH) . "";
                    $str .= str_pad("", 20, " ", STR_PAD_BOTH) . "";
                    $str .= str_pad($strPelaksanaPresensi['nipPelaksanaPresensi'], 50, ' ', STR_PAD_BOTH) . "\n";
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
                //} else {
                //        $result['message'] = $sinkron['msg'];
                //}
            } else {
                $result['message'] = 'Konfigurasi printer salah! Harap hubungi administrator IT.';
            }
        } else {
            $result['message'] = 'Id Transaksi kosong! Harap hubungi administrator IT.';
        }
        echo json_encode($result);
    }

    function printLaporanPdf() {
        if (!empty($_GET['kodeUnit']) && !empty($_GET['tanggalAwal']) && !empty($_GET['tanggalAkhir'])) {
            $kodeUnit = $_GET['kodeUnit'];
            $tanggalAwal = $_GET['tanggalAwal'];
            $tanggalAkhir = $_GET['tanggalAkhir'];
            $params = $this->input->get();

            // SELECT DATA
            $lapRingkas = $this->laporan_daftar_hadir_lembur_model->getDataLaporan($params);
            $strKaUnit = $this->laporan_ringkas_kehadiran_model->getKaUnitByKodeUnit($kodeUnit);
            $strPelaksanaPresensi = $this->laporan_ringkas_kehadiran_model->getDataPegawaiLogin();

            if ($lapRingkas->num_rows()) {

                $namaUnit = $this->laporan_ringkas_kehadiran_model->getUnitText($kodeUnit);
                $labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $kodeUnit));
                $namaUnitParent = $labelTtd['NAMA_SATKER'];
                $jabatanUnitParent = $labelTtd['JABATAN_SATKER'];

                $data['namaUnit'] = $namaUnit;
                $data['namaUnitParent'] = $namaUnitParent;
                $data['jabatanUnitParent'] = $jabatanUnitParent;
                $data['tanggal'] = $tanggalAwal . ' s.d. ' . $tanggalAkhir;
                $data['dataLaporan'] = $lapRingkas->result();
                $data['namaKaUnit'] = $strKaUnit['namaKaUnit'];
                $data['nipKaUnit'] = $strKaUnit['nipKaUnit'];
                $data['namaPelaksanaPresensi'] = $strPelaksanaPresensi['namaPelaksanaPresensi'];
                $data['nipPelaksanaPresensi'] = $strPelaksanaPresensi['nipPelaksanaPresensi'];
                $this->load->view('sdm/view_pdf_daftar_hadir_lembur', $data);
            } else {
                echo 'Data Kosong';
            }
        }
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
 * End of file laporan_daftar_hadir_lembur.php
 * Location: /application/modules/sdm/controllers
 */