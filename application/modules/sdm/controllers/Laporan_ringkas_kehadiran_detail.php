<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class laporan_ringkas_kehadiran_detail extends MY_Controller {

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
    private $_startUnderline = "";
    private $_stopUnderline = "";
    private $_nipWidth = 18;
    private $_namaWidth = 20;
    private $_terlambatWidth = 21;
    private $_terlambatCol1Width = 5;
    private $_terlambatCol2Width = 3;
    private $_pulangCepatWidth = 21;
    private $_pulangCepatCol1Width = 5;
    private $_pulangCepatCol2Width = 3;

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $model = array('menu_model', 'sdm/laporan_ringkas_kehadiran_model', 'sdm/laporan_ringkas_kehadiran_detail_model');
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

        $this->_startUnderline = chr(27) . chr(45) . chr(49);
        $this->_stopUnderline = chr(27) . chr(45) . chr(48);
    }

    public function index() {

        $data['setDefaultSatkerOpt'] = $this->session->userdata('isadmin') ? FALSE : TRUE;

        $this->render('sdm/view_laporan_ringkas_kehadiran_detail', $data, $this->menu, FALSE);
    }

    function previewLaporan() {
        if (!empty($_POST['msuKode']) && !empty($_POST['bulan']) && !empty($_POST['tahun'])) {
            $msuKode = $_POST['msuKode'];
            $bulan = $_POST['bulan'];
            $tahun = $_POST['tahun'];

            // SELECT DATA
            $data = $this->laporan_ringkas_kehadiran_detail_model->getDataLaporan($msuKode, $bulan, $tahun);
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
                    'namaPegawai' => $row->MPG_GELAR_DEPAN . $row->MPG_NAMA . $row->MPG_GELAR_BELAKANG . $row->RSPG_IS_OUTSOURCHING_TEXT,
                    'totalDinas' => $row->TOTAL_DINAS,
                    'hadirKerja' => $row->HADIR_KERJA,
                    'hadirLibur' => $row->HADIR_LIBUR,
                    'sd' => $row->SAKIT_DG_SURAT_DOKTER,
                    'ir' => $row->IJIN_RESMI,
                    'a' => $row->ALPA,
                    'cr' => $row->CUTI_RESMI,
                    'tr' => $row->TUGAS_RESMI,
                    'la' => $row->LAIN,
                    'terlambat_1_30' => $row->TERLAMBAT_1_30,
                    'terlambat_31_60' => $row->TERLAMBAT_31_60,
                    'terlambat_61_90' => $row->TERLAMBAT_61_90,
                    'terlambat_91' => $row->TERLAMBAT_91,
                    'pulangCepat_1_30' => $row->PC_1_30,
                    'pulangCepat_31_60' => $row->PC_31_60,
                    'pulangCepat_61_90' => $row->PC_61_90,
                    'pulangCepat_91' => $row->PC_91,
                    'jamEfektif' => round($row->JAM_EFEKTIF)
                );
            }
        }

        return $arrData;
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
        $str .= str_repeat($this->_hLine, $this->_nipWidth);
        $str .= $this->_tDown; // Nama
        $str .= str_repeat($this->_hLine, $this->_namaWidth);
        $str .= $this->_tDown; // Total Dinas
        $str .= str_repeat($this->_hLine, 5);
        $str .= $this->_tDown; // Hadir di Hari
        $str .= str_repeat($this->_hLine, 11);
        $str .= $this->_tDown; // Ketidakhadiran
        $str .= str_repeat($this->_hLine, 17);
        $str .= $this->_tDown; // Datang Terlambat
        $str .= str_repeat($this->_hLine, $this->_terlambatWidth);
        $str .= $this->_tDown; // Pulang Cepat
        $str .= str_repeat($this->_hLine, $this->_pulangCepatWidth);
        $str .= $this->_tDown; // Jam Efektif
        $str .= str_repeat($this->_hLine, 7);
        $str .= $this->_topRigthCorner; // top right corner
        $str .= "\n";

        $str .= $this->_vLine; // vertical line
        $str .= str_pad("", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("", $this->_nipWidth, ' ', STR_PAD_BOTH) . $this->_vLine; // Nip
        $str .= str_pad("", $this->_namaWidth, ' ', STR_PAD_BOTH) . $this->_vLine; // Nama
        $str .= str_pad("Total", 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Total - Dinas
        $str .= str_pad("Hadir Hari", 11, ' ', STR_PAD_BOTH) . $this->_vLine; // Hadir di Hari
        $str .= str_pad("Ketidakhadiran", 17, ' ', STR_PAD_BOTH) . $this->_vLine; // Ketidakhadiran
        $str .= str_pad("Terlambat", $this->_terlambatWidth, ' ', STR_PAD_BOTH) . $this->_vLine; // Datang - Lambat
        $str .= str_pad("Pulang Cepat", $this->_pulangCepatWidth, ' ', STR_PAD_BOTH) . $this->_vLine; // Pulang - Cepat
        $str .= str_pad("Jam", 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam - Efektif
        $str .= "\n";

        /*         * ****************************** Begin 3rd Row  ************************************* */
        $str .= $this->_vLine; // vertical line
        $str .= str_pad("No", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("NIP", $this->_nipWidth, ' ', STR_PAD_BOTH) . $this->_vLine; // Nip
        $str .= str_pad("Nama Pegawai", $this->_namaWidth, ' ', STR_PAD_BOTH) . $this->_vLine; // Nama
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
        $str .= $this->_tPlus; // Separator ---> Kolom LA - Kolom Datang Terlambat

        $str .= str_repeat($this->_hLine, 5); // Terlambat 1 - 30
        $str .= $this->_tDown; // Separator --->
        $str .= str_repeat($this->_hLine, 5); // Terlambat 31 - 60
        $str .= $this->_tDown; // Separator --->
        $str .= str_repeat($this->_hLine, 5); // Terlambat 61 - 90
        $str .= $this->_tDown; // Separator --->
        $str .= str_repeat($this->_hLine, 3); // Terlambat  >= 91
        $str .= $this->_tPlus; // Separator ---> Kolom Datang Terlambat - Kolom Pulang Cepat

        $str .= str_repeat($this->_hLine, 5); // Pulang Cepat 1 - 30
        $str .= $this->_tDown; // Separator --->
        $str .= str_repeat($this->_hLine, 5); // Pulang Cepat 31 - 60
        $str .= $this->_tDown; // Separator --->
        $str .= str_repeat($this->_hLine, 5); // Pulang Cepat 61 - 90
        $str .= $this->_tDown; // Separator --->
        $str .= str_repeat($this->_hLine, 3); // Pulang Cepat  >= 91
        $str .= $this->_tRight; // Separator ---> Kolom Datang Pulang Cepat - Kolom Jam Efektif

        $str .= str_pad("", 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam - Efektif
        $str .= "\n";
        /*         * ****************************** End of 3rd Row  ************************************* */

        $str .= $this->_vLine; // vertical line
        $str .= str_pad("", 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
        $str .= str_pad("", $this->_nipWidth, ' ', STR_PAD_BOTH) . $this->_vLine; // NIP
        $str .= str_pad("", $this->_namaWidth, ' ', STR_PAD_BOTH) . $this->_vLine; // Nama
        $str .= str_pad("Dinas", 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Total - Dinas
        $str .= str_pad("Kerja", 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Hadir di Hari - Kerja
        $str .= str_pad("Libur", 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Hadir di Hari - Libur
        $str .= str_pad("SD", 2, ' ', STR_PAD_BOTH) . $this->_vLine; // SD
        $str .= str_pad("IR", 2, ' ', STR_PAD_BOTH) . $this->_vLine; // IR
        $str .= str_pad("A", 2, ' ', STR_PAD_BOTH) . $this->_vLine; // A
        $str .= str_pad("CR", 2, ' ', STR_PAD_BOTH) . $this->_vLine; // CR
        $str .= str_pad("TR", 2, ' ', STR_PAD_BOTH) . $this->_vLine; // TR
        $str .= str_pad("LA", 2, ' ', STR_PAD_BOTH) . $this->_vLine; // LA

        $str .= str_pad(" 1" . $this->_startUnderline . '<' . $this->_stopUnderline . '30', 5, ' ', STR_PAD_BOTH) . $this->_vLine; // TERLAMBAT 1 - 30
        $str .= str_pad("31" . $this->_startUnderline . '<' . $this->_stopUnderline . '60', 5, ' ', STR_PAD_BOTH) . $this->_vLine; // TERLAMBAT 31 - 60
        $str .= str_pad("61" . $this->_startUnderline . '<' . $this->_stopUnderline . '90', 5, ' ', STR_PAD_BOTH) . $this->_vLine; // TERLAMBAT 61 - 90
        $str .= str_pad("" . $this->_startUnderline . '>' . $this->_stopUnderline . '91', 3, ' ', STR_PAD_BOTH) . $this->_vLine; // TERLAMBAT >= 91

        $str .= str_pad(" 1" . $this->_startUnderline . '<' . $this->_stopUnderline . '30', 5, ' ', STR_PAD_BOTH) . $this->_vLine; // PULANG CEPAT 1 - 30
        $str .= str_pad("31" . $this->_startUnderline . '<' . $this->_stopUnderline . '60', 5, ' ', STR_PAD_BOTH) . $this->_vLine; // PULANG CEPAT 31 - 60
        $str .= str_pad("61" . $this->_startUnderline . '<' . $this->_stopUnderline . '90', 5, ' ', STR_PAD_BOTH) . $this->_vLine; // PULANG CEPAT 61 - 90
        $str .= str_pad("" . $this->_startUnderline . '>' . $this->_stopUnderline . '91', 3, ' ', STR_PAD_BOTH) . $this->_vLine; // PULANG CEPAT >= 91

        $str .= str_pad("Efektif", 7, ' ', STR_PAD_BOTH) . $this->_vLine; // Jam Efektif
        $str .= "\n";

        $str .= $this->_tLeft; // bottom-left corner -- No
        $str .= str_repeat($this->_hLine, 4);
        $str .= $this->_tPlus; // NIP
        $str .= str_repeat($this->_hLine, $this->_nipWidth);
        $str .= $this->_tPlus; // Nama
        $str .= str_repeat($this->_hLine, $this->_namaWidth);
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

        $str .= str_repeat($this->_hLine, $this->_terlambatCol1Width); // terlambat 1-30
        $str .= $this->_tPlus;
        $str .= str_repeat($this->_hLine, $this->_terlambatCol1Width); // terlambat 31-60
        $str .= $this->_tPlus;
        $str .= str_repeat($this->_hLine, $this->_terlambatCol1Width); // terlambat 61-90
        $str .= $this->_tPlus;
        $str .= str_repeat($this->_hLine, $this->_terlambatCol2Width); // terlambat 91
        $str .= $this->_tPlus;

        $str .= str_repeat($this->_hLine, $this->_pulangCepatCol1Width); // pulangCepat 1-30
        $str .= $this->_tPlus;
        $str .= str_repeat($this->_hLine, $this->_pulangCepatCol1Width); // pulangCepat 31-60
        $str .= $this->_tPlus;
        $str .= str_repeat($this->_hLine, $this->_pulangCepatCol1Width); // pulangCepat 61-90
        $str .= $this->_tPlus;
        $str .= str_repeat($this->_hLine, $this->_pulangCepatCol2Width); // pulangCepat 91
        $str .= $this->_tPlus;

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
        $str .= str_repeat($this->_hLine, $this->_nipWidth);
        $str .= $this->_tPlus; // Nama
        $str .= str_repeat($this->_hLine, $this->_namaWidth);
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

        $str .= str_repeat($this->_hLine, $this->_terlambatCol1Width); // 1-30
        $str .= $this->_tPlus;
        $str .= str_repeat($this->_hLine, $this->_terlambatCol1Width); // 31-60
        $str .= $this->_tPlus;
        $str .= str_repeat($this->_hLine, $this->_terlambatCol1Width); // 61-90
        $str .= $this->_tPlus;
        $str .= str_repeat($this->_hLine, $this->_terlambatCol2Width); // 91
        $str .= $this->_tPlus;

        $str .= str_repeat($this->_hLine, $this->_pulangCepatCol1Width); // 1-30
        $str .= $this->_tPlus;
        $str .= str_repeat($this->_hLine, $this->_pulangCepatCol1Width); // 31-60
        $str .= $this->_tPlus;
        $str .= str_repeat($this->_hLine, $this->_pulangCepatCol1Width); // 61-90
        $str .= $this->_tPlus;
        $str .= str_repeat($this->_hLine, $this->_pulangCepatCol2Width); // 91
        $str .= $this->_tPlus;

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
        $str .= str_repeat($this->_hLine, $this->_nipWidth);
        $str .= $this->_tUp; // Nama
        $str .= str_repeat($this->_hLine, $this->_namaWidth);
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

        $str .= str_repeat($this->_hLine, $this->_terlambatCol1Width); // 1-30
        $str .= $this->_tUp;
        $str .= str_repeat($this->_hLine, $this->_terlambatCol1Width); // 31-60
        $str .= $this->_tUp;
        $str .= str_repeat($this->_hLine, $this->_terlambatCol1Width); // 61-90
        $str .= $this->_tUp;
        $str .= str_repeat($this->_hLine, $this->_terlambatCol2Width); // 91
        $str .= $this->_tUp;

        $str .= str_repeat($this->_hLine, $this->_pulangCepatCol1Width); // 1-30
        $str .= $this->_tUp;
        $str .= str_repeat($this->_hLine, $this->_pulangCepatCol1Width); // 31-60
        $str .= $this->_tUp;
        $str .= str_repeat($this->_hLine, $this->_pulangCepatCol1Width); // 61-90
        $str .= $this->_tUp;
        $str .= str_repeat($this->_hLine, $this->_pulangCepatCol2Width); // 91
        $str .= $this->_tUp;

        $str .= str_repeat($this->_hLine, 7);
        $str .= $this->_bottomRightCorner; // bottom-right
        $str .= "\n";
        return $str;
    }

    function lapRingkasKehadiranContent($arrData) {
        $str = "";

        for ($i = 0; $i < count($arrData); $i++) {
            $wrapNama = wordwrap($arrData[$i]['nama'], 20, "|");

            $arrNama = explode("|", $wrapNama);

            $writtenRows = count($arrNama);
            for ($j = 0; $j < $writtenRows; $j++) {
                if ($j == 0) {
                    $no = $arrData[$i]['no'];
                    $nip = $arrData[$i]['nip'];
                    $totalDinas = $arrData[$i]['totalDinas'];
                    $hadirKerja = $arrData[$i]['hadirKerja'];
                    $hadirLibur = $arrData[$i]['hadirLembur'];
                    $sd = $arrData[$i]['sd'];
                    $ir = $arrData[$i]['ir'];
                    $a = $arrData[$i]['a'];
                    $cr = $arrData[$i]['cr'];
                    $tr = $arrData[$i]['tr'];
                    $la = $arrData[$i]['la'];
                    $terlambat_1_30 = $arrData[$i]['terlambat_1_30'];
                    $terlambat_31_60 = $arrData[$i]['terlambat_31_60'];
                    $terlambat_61_90 = $arrData[$i]['terlambat_61_90'];
                    $terlambat_91 = $arrData[$i]['terlambat_91'];
                    $pulangCepat_1_30 = $arrData[$i]['pulangCepat_1_30'];
                    $pulangCepat_31_60 = $arrData[$i]['pulangCepat_31_60'];
                    $pulangCepat_61_90 = $arrData[$i]['pulangCepat_61_90'];
                    $pulangCepat_91 = $arrData[$i]['pulangCepat_91'];
                    $jamEfektif = $arrData[$i]['jamEfektif'];
                } else {
                    $no = "";
                    $nip = "";
                    $totalDinas = "";
                    $hadirKerja = "";
                    $hadirLibur = "";
                    $sd = "";
                    $ir = "";
                    $a = "";
                    $cr = "";
                    $tr = "";
                    $la = "";
                    $terlambat_1_30 = "";
                    $terlambat_31_60 = "";
                    $terlambat_61_90 = "";
                    $terlambat_91 = "";
                    $pulangCepat_1_30 = "";
                    $pulangCepat_31_60 = "";
                    $pulangCepat_61_90 = "";
                    $pulangCepat_91 = "";
                    $jamEfektif = "";
                }
                $str .= $this->_vLine; // vertical line
                $str .= str_pad($no, 4, ' ', STR_PAD_BOTH) . $this->_vLine; // No
                $str .= str_pad($nip, $this->_nipWidth, ' ', STR_PAD_BOTH) . $this->_vLine; // NIP
                $str .= str_pad($arrNama[$j], $this->_namaWidth, ' ', STR_PAD_RIGHT) . $this->_vLine; // Nama
                $str .= str_pad($totalDinas, 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Total - Dinas
                $str .= str_pad($hadirKerja, 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Hadir di Hari - Kerja
                $str .= str_pad($hadirLibur, 5, ' ', STR_PAD_BOTH) . $this->_vLine; // Hadir di Hari - Libur
                $str .= str_pad($sd, 2, ' ', STR_PAD_BOTH) . $this->_vLine; // SD
                $str .= str_pad($ir, 2, ' ', STR_PAD_BOTH) . $this->_vLine; // IR
                $str .= str_pad($a, 2, ' ', STR_PAD_BOTH) . $this->_vLine; // A
                $str .= str_pad($cr, 2, ' ', STR_PAD_BOTH) . $this->_vLine; // CR
                $str .= str_pad($tr, 2, ' ', STR_PAD_BOTH) . $this->_vLine; // TR
                $str .= str_pad($la, 2, ' ', STR_PAD_BOTH) . $this->_vLine; // LA

                $str .= str_pad($terlambat_1_30, $this->_terlambatCol1Width, ' ', STR_PAD_BOTH) . $this->_vLine; // L: Jumlah Datang Terlambat 1-30
                $str .= str_pad($terlambat_31_60, $this->_terlambatCol1Width, ' ', STR_PAD_BOTH) . $this->_vLine; // L: Jumlah Datang Terlambat 31-60
                $str .= str_pad($terlambat_61_90, $this->_terlambatCol1Width, ' ', STR_PAD_BOTH) . $this->_vLine; // L: Jumlah Datang Terlambat 61-90
                $str .= str_pad($terlambat_91, $this->_terlambatCol2Width, ' ', STR_PAD_BOTH) . $this->_vLine; // L: Jumlah Datang Terlambat 91

                $str .= str_pad($pulangCepat_1_30, $this->_pulangCepatCol1Width, ' ', STR_PAD_BOTH) . $this->_vLine; // L: Jumlah Pulang Cepat 1-30
                $str .= str_pad($pulangCepat_31_60, $this->_pulangCepatCol1Width, ' ', STR_PAD_BOTH) . $this->_vLine; // L: Jumlah Pulang Cepat 31-60
                $str .= str_pad($pulangCepat_61_90, $this->_pulangCepatCol1Width, ' ', STR_PAD_BOTH) . $this->_vLine; // L: Jumlah Pulang Cepat 61-90
                $str .= str_pad($pulangCepat_91, $this->_pulangCepatCol2Width, ' ', STR_PAD_BOTH) . $this->_vLine; // L: Jumlah Pulang Cepat 91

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
        if (!empty($_POST['kodeUnit'])) {

            $kodeUnit = $_POST['kodeUnit'];
            $bulan = $_POST['bulan'];
            $tahun = $_POST['tahun'];

            $namaUnit = $this->laporan_ringkas_kehadiran_model->getUnitText($kodeUnit);
            $labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $kodeUnit));
            $namaUnitParent = $labelTtd['NAMA_SATKER'];
            $jabatanUnitParent = $labelTtd['JABATAN_SATKER'];

            $kode_cetak = 'RINGKAS_HADIR';
            $ipKomputerUser = $_SERVER['REMOTE_ADDR'];
            $printer = $this->getKodePrinterByKodeCetakDok($ipKomputerUser, $kode_cetak, true);
            if (!empty($printer['ip_printer'])) {
                $arrParams = array(
                    'msuKode' => $kodeUnit,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                );
                $sinkron = $this->rtnCekVerifSinkron($arrParams);

                if ($sinkron['status']) {
                    $resultData = $this->laporan_ringkas_kehadiran_detail_model->getDataLaporan($kodeUnit, $bulan, $tahun);

                    if ($resultData->num_rows() > 0) {
                        //$today = date("d-m-Y");

                        $str = "";
                        $str .= chr(27) . chr(108) . chr(1); //set margin left
                        $str .= chr(27) . chr(67) . chr(66); // pagelength : 8 INCH
                        $str .= chr(27) . chr(65) . chr(8); // setting 8/72 inch line spacing
                        $str .= chr(27) . chr(33) . chr(4); // font sempit 17 cpi

                        $str .= $this->lapRingkasKehadiranKop($namaUnit, $bulan, $tahun);
                        $str .= $this->lapRingkasKehadiranTableHeader();

                        $str .= $this->_formatPrinter['emphasized']; // emphasized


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
                                'terlambat_1_30' => $data[$i]->TERLAMBAT_1_30,
                                'terlambat_31_60' => $data[$i]->TERLAMBAT_31_60,
                                'terlambat_61_90' => $data[$i]->TERLAMBAT_61_90,
                                'terlambat_91' => $data[$i]->TERLAMBAT_91,
                                'pulangCepat_1_30' => $data[$i]->PC_1_30,
                                'pulangCepat_31_60' => $data[$i]->PC_31_60,
                                'pulangCepat_61_90' => $data[$i]->PC_61_90,
                                'pulangCepat_91' => $data[$i]->PC_91,
                                'jamEfektif' => round($data[$i]->JAM_EFEKTIF)
                            );
                            $fContent = $this->lapRingkasKehadiranContent($arrData); // content
                            $str .= $fContent['content'];
                            $rowCounter += $fContent['rows'];
                            unset($arrData); // reset Array
                            // JIKA JUMLAH BARIS SUDAH MENCAPAI XX BARIS, KEMBALIKAN $rowCounter ke 0 (ganti halaman)
                            if ($rowCounter > 40) {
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
                        $str .= "A  : Absatain atau alpha atau tanpa keterangan" . "\n";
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

                        // $ret = $this->sendToNetworkPrinter('192.168.100.103', 'LX310_LAP', $str);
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
        if (!empty($_GET['msuKode']) && !empty($_GET['bulan']) && !empty($_GET['tahun'])) {
            $msuKode = $_GET['msuKode'];
            $bulan = $_GET['bulan'];
            $tahun = $_GET['tahun'];

            // SELECT DATA
            $lapRingkas = $this->laporan_ringkas_kehadiran_detail_model->getDataLaporan($msuKode, $bulan, $tahun);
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
                $jabatanUnitParent = $labelTtd['JABATAN_SATKER'];

                $data['namaUnit'] = $namaUnit;
                $data['namaUnitParent'] = $namaUnitParent;
                $data['jabatanUnitParent'] = $jabatanUnitParent;
                $data['bulan'] = $bulanText;
                $data['tahun'] = $tahun;
                $data['dataLaporanRingkasKehadiran'] = $lapRingkas->result();
                $data['namaKaUnit'] = $strKaUnit['namaKaUnit'];
                $data['nipKaUnit'] = $strKaUnit['nipKaUnit'];
                $data['namaPelaksanaPresensi'] = $strPelaksanaPresensi['namaPelaksanaPresensi'];
                $data['nipPelaksanaPresensi'] = $strPelaksanaPresensi['nipPelaksanaPresensi'];
                $this->load->view('sdm/view_pdf_ringkas_kehadiran_detail', $data);
            } else {
                echo 'Data Kosong';
            }
        }
    }

}

/*
 * End of file laporan_ringkas_kehadiran.php
 * Location: /application/modules/sdm/controllers
 */