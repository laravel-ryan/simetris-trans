<?php

/**
 * Controller for Trans Input Gaji PNS
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 24-05-2017  Tri Adi          Initial
 */
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Trans_input_gaji_pns extends MY_Controller {

    function __construct() {
        parent::__construct();
        $this->menu['top_menu'] = TRUE;
        $model = array('trans_input_gaji_model','keuangan/lap_rekap_remun_model');
        $this->load->model($model);
        $helper = array('keuangan_helper');
        $this->load->helper($helper);
        $this->statPeg = KODE_STAT_PEG_PNS;
    }

    function index() {
        $this->menu['active'] = 5;
        $data = array();

        //list bulan
        $dataBln = $this->trans_input_gaji_model->getListBulan();
        if ($dataBln != NULL) {
            foreach ($dataBln as $row) {
                $optionsBln[$row->KODE] = $row->NAMA;
            }
        }
        $data['optionsBln'] = $optionsBln;

        //list tahun
        $dataThn = $this->trans_input_gaji_model->getListTahun(TAHUN_MULAI_LAP_PPH);
        if ($dataThn != NULL) {
            foreach ($dataThn as $row) {
                $optionsThn[$row->THN] = $row->THN;
            }
        }
        $data['optionsThn'] = $optionsThn;
        
        //jenis gaji
        $data['optionsJenisGaji'] = getDataJenisRekap('arrAll', KATEG_REKAP_GAJI);
        
        $this->render('view_trans_input_gaji_pns', $data, $this->menu, FALSE);
    }

    /*
     * options pegawai by satker
     */
    function options_pegawai_by_satker() {
        $this->statPeg = empty($this->statPeg) ? '' : $this->statPeg;
        $respon = '';
        $data = $this->trans_input_gaji_model->dataPegawaiByUnit($this->statPeg, $_POST['kode']);
        if ($data != NULL) {
            $i = 0;
            foreach ($data as $row) {
                $i++;
                $respon .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
            }
            if ($i > 1) {
                $respon = '<option value="">Semua</option>' . $respon;
            }
        } else {
            $respon = '<option value="">Semua</option>';
        }
        echo $respon;
    }

    /*
     * export data ke file csv
     */
    public function exportCsv($bulan, $tahun) {
        
        $namaFile = 'INPUT_GAJI_PNS_' . $bulan . $tahun;
        
        $POST = array (
            'cariBlnGaji' => $bulan,
            'cariThnGaji' => $tahun,
            'statPeg' => $this->statPeg
        );
        $dataTambah = $this->trans_input_gaji_model->cariDataTambah($POST);
        
        // Load Data.
        foreach ($dataTambah as $row) {
            $dataExport[] = array (
                'Bulan_Payroll' => "'".$row['BULAN_PAYROLL'],
                'Tahun_Payroll' => "'".$row['TAHUN_PAYROLL'],
                'NIP' => "'".$row['NIP'],
                'Nama_Pegawai' => $row['NAMA_PEG'],
                'Kode_Pegawai' => "'".$row['KODE_PEG'],
                'Status' => $row['STATUS_PEG'],
                'Kode_Gol' => "'".$row['KODE_GOL'],
                'Gaji_Pokok' => $row['GAPOK'],
                'Tunj_Istri' => $row['TUNJ_ISTRI'],
                'Tunj_Anak' => $row['TUNJ_ANAK'],
                'Tunj_PNS' => $row['TUNJ_PNS'],
                'Tunj_Struktural' => $row['TUNJ_STRUKTURAL'],
                'Tunj_Fungsional' => $row['TUNJ_FUNGSIONAL'],
                'Tunj_Daerah' => $row['TUNJ_DAERAH'],
                'Tunj_Pena' => $row['TUNJ_PENCIL'],
                'Tunj_Lain' => $row['TUNJ_LAIN'],
                'Tunj_Kompensasi' => $row['TUNJ_KOMPEN'],
                'Pembulatan' => $row['PEMBULATAN'],
                'Tunj_Beras' => $row['TUNJ_BERAS'],
                'Tunj_PPh' => $row['TUNJ_PPH'],
                'Pot_PFKBul' => $row['POT_PFK_BULAN'],
                'Pot_PFK2' => $row['POT_PFK2'],
                'Pot_PPh_Gapok' => $row['POT_PPH_GAPOK'],
                'Pot_PPh_Pemerintah' => $row['POT_PPH_PEMERINTAH'],
                'Pot_SWRUM' => $row['POT_SWRUM'],
                'Pot_KELBTJ' => $row['POT_KELBTJ'],
                'Pot_Lain' => $row['POT_LAIN'],
                'Pot_TABRUM' => $row['POT_TABRUM'],
                'Pot_NETTO' => $row['GAJI_NETTO'],
                'Kode_Sandi' => $row['KODE_SANDI'],
                'Kode_Kawin' => "'".$row['KODE_KAWIN'],
                'Tunj_BPJS' => $row['TUNJ_BPJS_KES'],
                'Biaya_Jabatan' => $row['BIAYA_JAB'],
                'Iuran_Pensiun' => $row['IURAN_PENSIUN'],
                'Pot_BPJS' => $row['POT_BPJS_KES']
            );
        }

        header('Set-Cookie: fileDownload=true; path=/');
        header("Content-Type:application/csv"); 
        header("Content-Disposition:attachment;filename=".$namaFile.".csv"); 
        header("Content-Transfer-Encoding: binary");
        header('Pragma: no-cache');
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header('Expires: 0');
        $output = fopen("php://output",'w') or die("Can't open php://output");
        
        // Get column header.
        $headerColumn = array (
            array (
                'Bulan',
                'Tahun',
                'NIP',
                'Nama Pegawai',
                'Kode Pegawai',
                'Status',
                'Kode Golongan',
                'Gaji Pokok',
                'Tunj. Istri',
                'Tunj. Anak',
                'Tunj. PNS',
                'Tunj. Struktural',
                'Tunj. Fungsional',
                'Tunj. Daerah',
                'Tunj. Pena',
                'Tunj. Lain',
                'Tunj. Kompensasi',
                'Pembulatan',
                'Tunj. Beras',
                'Tunj. PPh',
                'Pot. PFK Bulan',
                'Pot. PFK2',
                'Pot. PFK10',
                'Pot. PPh',
                'Pot. SWRUM',
                'Pot. KELBTJ',
                'Pot. Lain',
                'Pot. TABRUM',
                'Gaji Bersih',
                'Kode Sandi',
                'Kode Kawin',
                'Tunj. BPJS',
                'Biaya Jabatan',
                'Iuran Pensiun',
                'Pot. BPJS'
            )
        );

        // write column header
        foreach($headerColumn as $row) {
            fputcsv($output, $row, "\t");
        }
        // write data
        foreach($dataExport as $row) {
            fputcsv($output, $row, "\t");
        }
        fclose($output) or die("Can't close php://output"); 
    }
    
    /*
     * Export Data to Excel (xlsx)
     */
    public function exportXlsx($bulan, $tahun) {
        
        $isUserpayroll = $this->lap_rekap_remun_model->cekUserPayroll($this->session->userdata('userid'));
        if ($isUserpayroll == '0') {
            echo 'User tidak punya otoritas untuk melihat data. Harap hubungi INSTI.';
        } else if (empty($bulan) || empty($tahun)) {
            echo 'Data inputan tidak lengkap.';
        } else {
            
            $namaFile = 'INPUT_GAJI_PNS_' . $bulan . $tahun;

            $POST = array (
                'cariBlnGaji' => $bulan,
                'cariThnGaji' => $tahun,
                'statPeg' => $this->statPeg
            );
            $dataTambah = $this->trans_input_gaji_model->cariDataTambah($POST);

            // Load Data.
            $dataExport = array();
            foreach ($dataTambah as $row) {
                $dataExport[] = array (
                    $row['BULAN_PAYROLL'] . ' ',
                    $row['TAHUN_PAYROLL'] . ' ',
                    $row['NIP'] . ' ',
                    $row['NAMA_PEG'],
                    $row['KODE_PEG'] . ' ',
                    $row['STATUS_PEG'],
                    $row['KODE_GOL'] . ' ',
                    $row['GAPOK'],
                    $row['TUNJ_ISTRI'],
                    $row['TUNJ_ANAK'],
                    $row['TUNJ_PNS'],
                    $row['TUNJ_STRUKTURAL'],
                    $row['TUNJ_FUNGSIONAL'],
                    $row['TUNJ_DAERAH'],
                    $row['TUNJ_PENCIL'],
                    $row['TUNJ_LAIN'],
                    $row['TUNJ_KOMPEN'],
                    $row['PEMBULATAN'],
                    $row['TUNJ_BERAS'],
                    $row['TUNJ_PPH'],
                    $row['POT_PFK_BULAN'],
                    $row['POT_PFK2'],
                    $row['POT_PPH_GAPOK'],
                    $row['POT_PPH_PEMERINTAH'],
                    $row['POT_SWRUM'],
                    $row['POT_KELBTJ'],
                    $row['POT_LAIN'],
                    $row['POT_TABRUM'],
                    $row['GAJI_NETTO'],
                    $row['KODE_KAWIN'] . ' ',
                    $row['KODE_SANDI'] . ' ',
                    $row['TUNJ_BPJS_KES'],
                    $row['BIAYA_JAB'],
                    $row['IURAN_PENSIUN'],
                    $row['POT_BPJS_KES']
                );
            }

            // Get column header.
            $header = array(
                'Bulan',
                'Tahun',
                'NIP',
                'Nama Pegawai',
                'Kode Pegawai',
                'Status',
                'Kode Golongan',
                'Gaji Pokok',
                'Tunj. Istri',
                'Tunj. Anak',
                'Tunj. PNS',
                'Tunj. Struktural',
                'Tunj. Fungsional',
                'Tunj. Daerah',
                'Tunj. Pena',
                'Tunj. Lain',
                'Tunj. Kompensasi',
                'Pembulatan',
                'Tunj. Beras',
                'Tunj. PPh',
                'Pot. PFK Bulan',
                'Pot. PFK2',
                'Pot. PFK10',
                'Pot. PPh',
                'Pot. SWRUM',
                'Pot. KELBTJ',
                'Pot. Lain',
                'Pot. TABRUM',
                'Gaji Bersih',
                'Kode Sandi',
                'Kode Kawin',
                'Tunj. BPJS',
                'Biaya Jabatan',
                'Iuran Pensiun',
                'Pot. BPJS'
            );

            //Inisialisasi excel
            $this->load->library('xlsx');
            array_unshift($dataExport, $header);
            $objWriter = new XLSXWriter();
            $objWriter->writeSheet($dataExport, $namaFile, array());
            header('Set-Cookie: fileDownload=true; path=/');
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
            header('Content-Disposition: attachment;filename="' . $namaFile . '.xlsx"');
            header('Cache-Control: max-age=0'); //no cache
            echo $objWriter->writeToString();
        }
    }
    
    /**
     * Upload File Template (csv)
     */
    public function uploadFileTemplateCsv() { 
        if (!empty($_FILES)) {
            
            $extFileArr = explode('.', $_FILES['uploadTemplate']['name']);
            $extFile = (count($extFileArr) > 0) ? $extFileArr[count($extFileArr)-1] : 'csv';
            if ($extFile == 'csv') {
                $fileSource = $_FILES['uploadTemplate']['tmp_name'];
                
                $arrFile = array();
                $file = fopen($fileSource,"r");
                while(!feof($file)) {
                    $arrFile[] = fgetcsv($file);
                }
                fclose($file);
                
                $res = $this->trans_input_gaji_model->cekDataInputPns(array_slice($arrFile,1)); //row 1 = header
            } else {
                $res['status'] = 0;
                $res['msg'] = 'Harap mengunggah file dengan ekstensi <b>.csv</b>';
            }
        } else {
            $res['status'] = 0;
            $res['msg'] = 'File tidak ditemukan. Silahkan upload file csv terlebih dahulu';
        }
        
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    /**
     * Upload File Template (xlsx)
     */
    public function uploadFileTemplateXslx() { 
        if (!empty($_FILES)) {
            
            $extFileArr = explode('.', $_FILES['uploadTemplate']['name']);
            $extFile = (count($extFileArr) > 0) ? $extFileArr[count($extFileArr)-1] : '';
            if ($extFile == 'xlsx') {
                $fileSource = $_FILES['uploadTemplate']['tmp_name'];
                $arrFile = array();
                
                //load library
                $this->load->library('excel');
                $objReader = new PHPExcel_Reader_Excel2007();
                $objReader->setReadDataOnly(true);
                $objPHPExcel = $objReader->load($fileSource);
                $rowIterator = $objPHPExcel->getActiveSheet()->getRowIterator();
                foreach($rowIterator as $row){
                    $cellIterator = $row->getCellIterator();
                    $cellIterator->setIterateOnlyExistingCells(false);
                    $rowIndex = $row->getRowIndex();
                    if($rowIndex == 1) {
                        continue; //skip first row
                    }
                    
                    foreach ($cellIterator as $cell) {
                        $arrFile[$rowIndex][] = $cell->getCalculatedValue();
                    }
                }

                $res = $this->trans_input_gaji_model->cekDataInputPns($arrFile);
            } else {
                $res['status'] = 0;
                $res['msg'] = 'Harap mengunggah file dengan ekstensi <b>.xlsx</b>';
            }
        } else {
            $res['status'] = 0;
            $res['msg'] = 'File tidak ditemukan. Silahkan upload file excel terlebih dahulu';
        }
        
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    /*
     * proses simpan transfer remun
     */
    public function simpanData() {
        
        $data = array(
            'status' => FALSE,
            'idTrans' => NULL,
            'message' => ''
        );
        
        if (!empty($_POST['detailInput']) && !empty($_POST['statusBaru'])) {
            $data = $this->trans_input_gaji_model->simpanDataInput($_POST);
        } else {
            $data['message'] = 'Data belum lengkap, mohon lengkapi terlebih dahulu.';
        }
        
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    /*
     * ambil data input
     */
    public function getDataInput() {
        
        $resp = array(
            'data' => NULL,
            'message' => NULL
        );
        
        $isUserpayroll = $this->lap_rekap_remun_model->cekUserPayroll($this->session->userdata('userid'));
        if ($isUserpayroll == '0') {
            $resp['message'] = 'User tidak punya otoritas untuk melihat data. Harap hubungi INSTI.';
        } else if (!empty($_POST['cariBlnGaji']) && !empty($_POST['cariThnGaji'])) {
            $_POST['statPeg'] = $this->statPeg;
            $dataInput = $this->trans_input_gaji_model->cariDataInput($_POST);
            if (!empty($dataInput)) {
                $data = array();
                $tot = array(
                        "GAPOK" => 0,
                        "TUNJ_ISTRI" => 0,
                        "TUNJ_ANAK" => 0,
                        "GAJI_BRUTO" => 0,
                        "TUNJ_PNS" => 0,
                        "TUNJ_STRUKTURAL" => 0,
                        "TUNJ_FUNGSIONAL" => 0,
                        "TUNJ_DAERAH" => 0,
                        "TUNJ_PENCIL" => 0,
                        "TUNJ_LAIN" => 0,
                        "TUNJ_KOMPEN" => 0,
                        "PEMBULATAN" => 0,
                        "TUNJ_BERAS" => 0,
                        "TUNJ_PPH" => 0,
                        "POT_PFK_BULAN" => 0,
                        "POT_PFK2" => 0,
                        "POT_PPH_GAPOK" => 0,
                        "POT_PPH_PEMERINTAH" => 0,
                        "POT_SWRUM" => 0,
                        "POT_KELBTJ" => 0,
                        "POT_LAIN" => 0,
                        "POT_TABRUM" => 0,
                        "GAJI_NETTO" => 0,
                        "TUNJ_BPJS_TK" => 0,
                        "TUNJ_BPJS_KES" => 0,
                        "BIAYA_JAB" => 0,
                        "IURAN_PENSIUN" => 0,
                        "POT_BPJS_KES" => 0,
                        "POT_BPJS_TK" => 0,
                        "POT_BPJS_KK" => 0
                 );
                while ($row = oci_fetch_array($dataInput, OCI_RETURN_LOBS)) {
                    if ($row['JENIS_PAYROLL'] == JENIS_REKAP_GAJI13) {
                        $row['BULAN_PAYROLL'] = 'Gaji 13 ' . $row['TAHUN_PAYROLL'];
                    } else if ($row['JENIS_PAYROLL'] == JENIS_REKAP_GAJI14) {
                        $row['BULAN_PAYROLL'] = 'Gaji 14 ' . $row['TAHUN_PAYROLL'];
                    }
                    $data[] = array(
                        "IS_INPUT" => 0,
                        "BULAN_PAYROLL" => $row['BULAN_PAYROLL'],
                        "BULAN_PAYROLL_KODE" => $row['BULAN_PAYROLL_KODE'],
                        "JENIS_PAYROLL" => $row['JENIS_PAYROLL'],
                        "STATUS_PEG" => $row['STATUS_PEG'],
                        "STATUS_PEG_KODE" => $row['STATUS_PEG_KODE'],
                        "KODE_PEG" => $row['KODE_PEG'],
                        "NIP" => $row['NIP'],
                        "NAMA_PEG" => $row['NAMA_PEG'],
                        "GAPOK" => (!is_numeric($row['GAPOK'])) ? $row['GAPOK'] : number_format($row['GAPOK'], 2, ',', '.'),
                        "TUNJ_ISTRI" => (!is_numeric($row['TUNJ_ISTRI'])) ? $row['TUNJ_ISTRI'] : number_format($row['TUNJ_ISTRI'], 2, ',', '.'),
                        "TUNJ_ANAK" => (!is_numeric($row['TUNJ_ANAK'])) ? $row['TUNJ_ANAK'] : number_format($row['TUNJ_ANAK'], 2, ',', '.'),
                        "GAJI_BRUTO" => (!is_numeric($row['GAJI_BRUTO'])) ? $row['GAJI_BRUTO'] : number_format($row['GAJI_BRUTO'], 2, ',', '.'),
                        "TUNJ_PNS" => (!is_numeric($row['TUNJ_PNS'])) ? $row['TUNJ_PNS'] : number_format($row['TUNJ_PNS'], 2, ',', '.'),
                        "TUNJ_STRUKTURAL" => (!is_numeric($row['TUNJ_STRUKTURAL'])) ? $row['TUNJ_STRUKTURAL'] : number_format($row['TUNJ_STRUKTURAL'], 2, ',', '.'),
                        "TUNJ_FUNGSIONAL" => (!is_numeric($row['TUNJ_FUNGSIONAL'])) ? $row['TUNJ_FUNGSIONAL'] : number_format($row['TUNJ_FUNGSIONAL'], 2, ',', '.'),
                        "TUNJ_DAERAH" => (!is_numeric($row['TUNJ_DAERAH'])) ? $row['TUNJ_DAERAH'] : number_format($row['TUNJ_DAERAH'], 2, ',', '.'),
                        "TUNJ_PENCIL" => (!is_numeric($row['TUNJ_PENCIL'])) ? $row['TUNJ_PENCIL'] : number_format($row['TUNJ_PENCIL'], 2, ',', '.'),
                        "TUNJ_LAIN" => (!is_numeric($row['TUNJ_LAIN'])) ? $row['TUNJ_LAIN'] : number_format($row['TUNJ_LAIN'], 2, ',', '.'),
                        "TUNJ_KOMPEN" => (!is_numeric($row['TUNJ_KOMPEN'])) ? $row['TUNJ_KOMPEN'] : number_format($row['TUNJ_KOMPEN'], 2, ',', '.'),
                        "PEMBULATAN" => (!is_numeric($row['PEMBULATAN'])) ? $row['PEMBULATAN'] : number_format($row['PEMBULATAN'], 2, ',', '.'),
                        "TUNJ_BERAS" => (!is_numeric($row['TUNJ_BERAS'])) ? $row['TUNJ_BERAS'] : number_format($row['TUNJ_BERAS'], 2, ',', '.'),
                        "TUNJ_PPH" => (!is_numeric($row['TUNJ_PPH'])) ? $row['TUNJ_PPH'] : number_format($row['TUNJ_PPH'], 2, ',', '.'),
                        "POT_PFK_BULAN" => (!is_numeric($row['POT_PFK_BULAN'])) ? $row['POT_PFK_BULAN'] : number_format($row['POT_PFK_BULAN'], 2, ',', '.'),
                        "POT_PFK2" => (!is_numeric($row['POT_PFK2'])) ? $row['POT_PFK2'] : number_format($row['POT_PFK2'], 2, ',', '.'),
                        "POT_PPH_GAPOK" => (!is_numeric($row['POT_PPH_GAPOK'])) ? $row['POT_PPH_GAPOK'] : number_format($row['POT_PPH_GAPOK'], 2, ',', '.'),
                        "POT_PPH_PEMERINTAH" => (!is_numeric($row['POT_PPH_PEMERINTAH'])) ? $row['POT_PPH_PEMERINTAH'] : number_format($row['POT_PPH_PEMERINTAH'], 2, ',', '.'),
                        "POT_SWRUM" => (!is_numeric($row['POT_SWRUM'])) ? $row['POT_SWRUM'] : number_format($row['POT_SWRUM'], 2, ',', '.'),
                        "POT_KELBTJ" => (!is_numeric($row['POT_KELBTJ'])) ? $row['POT_KELBTJ'] : number_format($row['POT_KELBTJ'], 2, ',', '.'),
                        "POT_LAIN" => (!is_numeric($row['POT_LAIN'])) ? $row['POT_LAIN'] : number_format($row['POT_LAIN'], 2, ',', '.'),
                        "POT_TABRUM" => (!is_numeric($row['POT_TABRUM'])) ? $row['POT_TABRUM'] : number_format($row['POT_TABRUM'], 2, ',', '.'),
                        "GAJI_NETTO" => (!is_numeric($row['GAJI_NETTO'])) ? $row['GAJI_NETTO'] : number_format($row['GAJI_NETTO'], 2, ',', '.'),
                        "KODE_SANDI" => $row['KODE_SANDI'],
                        "KODE_GOL" => $row['KODE_GOL'],
                        "KODE_KAWIN" => $row['KODE_KAWIN'],
                        "TUNJ_BPJS_TK" => '0',
                        "TUNJ_BPJS_KES" => (!is_numeric($row['TUNJ_BPJS_KES'])) ? $row['TUNJ_BPJS_KES'] : number_format($row['TUNJ_BPJS_KES'], 2, ',', '.'),
                        "BIAYA_JAB" => (!is_numeric($row['BIAYA_JAB'])) ? $row['BIAYA_JAB'] : number_format($row['BIAYA_JAB'], 2, ',', '.'),
                        "IURAN_PENSIUN" => (!is_numeric($row['IURAN_PENSIUN'])) ? $row['IURAN_PENSIUN'] : number_format($row['IURAN_PENSIUN'], 2, ',', '.'),
                        "POT_BPJS_KES" => (!is_numeric($row['POT_BPJS_KES'])) ? $row['POT_BPJS_KES'] : number_format($row['POT_BPJS_KES'], 2, ',', '.'),
                        "POT_BPJS_TK" => (!is_numeric($row['POT_BPJS_TK'])) ? $row['POT_BPJS_TK'] : number_format($row['POT_BPJS_TK'], 2, ',', '.'),
                        "POT_BPJS_KK" => (!is_numeric($row['POT_BPJS_KK'])) ? $row['POT_BPJS_KK'] : number_format($row['POT_BPJS_KK'], 2, ',', '.'),
                        "IS_EDIT" => $row['IS_EDIT'], //editable
                        "IS_UBAH" => 0, //ada perubahan
                        "ID_TRANS" => $row['ID_TRANS']
                    );
                    
                    $tot['GAPOK'] += (is_numeric($row['GAPOK'])) ? $row['GAPOK'] : 0;
                    $tot['TUNJ_ISTRI'] += (is_numeric($row['TUNJ_ISTRI'])) ? $row['TUNJ_ISTRI'] : 0;
                    $tot['TUNJ_ANAK'] += (is_numeric($row['TUNJ_ANAK'])) ? $row['TUNJ_ANAK'] : 0;
                    $tot['GAJI_BRUTO'] += (is_numeric($row['GAJI_BRUTO'])) ? $row['GAJI_BRUTO'] : 0;
                    $tot['TUNJ_PNS'] += (is_numeric($row['TUNJ_PNS'])) ? $row['TUNJ_PNS'] : 0;
                    $tot['TUNJ_STRUKTURAL'] += (is_numeric($row['TUNJ_STRUKTURAL'])) ? $row['TUNJ_STRUKTURAL'] : 0;
                    $tot['TUNJ_FUNGSIONAL'] += (is_numeric($row['TUNJ_FUNGSIONAL'])) ? $row['TUNJ_FUNGSIONAL'] : 0;
                    $tot['TUNJ_DAERAH'] += (is_numeric($row['TUNJ_DAERAH'])) ? $row['TUNJ_DAERAH'] : 0;
                    $tot['TUNJ_PENCIL'] += (is_numeric($row['TUNJ_PENCIL'])) ? $row['TUNJ_PENCIL'] : 0;
                    $tot['TUNJ_LAIN'] += (is_numeric($row['TUNJ_LAIN'])) ? $row['TUNJ_LAIN'] : 0;
                    $tot['TUNJ_KOMPEN'] += (is_numeric($row['TUNJ_KOMPEN'])) ? $row['TUNJ_KOMPEN'] : 0;
                    $tot['PEMBULATAN'] += (is_numeric($row['PEMBULATAN'])) ? $row['PEMBULATAN'] : 0;
                    $tot['TUNJ_BERAS'] += (is_numeric($row['TUNJ_BERAS'])) ? $row['TUNJ_BERAS'] : 0;
                    $tot['TUNJ_PPH'] += (is_numeric($row['TUNJ_PPH'])) ? $row['TUNJ_PPH'] : 0;
                    $tot['POT_PFK_BULAN'] += (is_numeric($row['POT_PFK_BULAN'])) ? $row['POT_PFK_BULAN'] : 0;
                    $tot['POT_PFK2'] += (is_numeric($row['POT_PFK2'])) ? $row['POT_PFK2'] : 0;
                    $tot['POT_PPH_GAPOK'] += (is_numeric($row['POT_PPH_GAPOK'])) ? $row['POT_PPH_GAPOK'] : 0;
                    $tot['POT_PPH_PEMERINTAH'] += (is_numeric($row['POT_PPH_PEMERINTAH'])) ? $row['POT_PPH_PEMERINTAH'] : 0;
                    $tot['POT_SWRUM'] += (is_numeric($row['POT_SWRUM'])) ? $row['POT_SWRUM'] : 0;
                    $tot['POT_KELBTJ'] += (is_numeric($row['POT_KELBTJ'])) ? $row['POT_KELBTJ'] : 0;
                    $tot['POT_LAIN'] += (is_numeric($row['POT_LAIN'])) ? $row['POT_LAIN'] : 0;
                    $tot['POT_TABRUM'] += (is_numeric($row['POT_TABRUM'])) ? $row['POT_TABRUM'] : 0;
                    $tot['GAJI_NETTO'] += (is_numeric($row['GAJI_NETTO'])) ? $row['GAJI_NETTO'] : 0;
                    $tot['TUNJ_BPJS_KES'] += (is_numeric($row['TUNJ_BPJS_KES'])) ? $row['TUNJ_BPJS_KES'] : 0;
                    $tot['BIAYA_JAB'] += (is_numeric($row['BIAYA_JAB'])) ? $row['BIAYA_JAB'] : 0;
                    $tot['IURAN_PENSIUN'] += (is_numeric($row['IURAN_PENSIUN'])) ? $row['IURAN_PENSIUN'] : 0;
                    $tot['POT_BPJS_KES'] += (is_numeric($row['POT_BPJS_KES'])) ? $row['POT_BPJS_KES'] : 0;
                    $tot['POT_BPJS_TK'] += (is_numeric($row['POT_BPJS_TK'])) ? $row['POT_BPJS_TK'] : 0;
                    $tot['POT_BPJS_KK'] += (is_numeric($row['POT_BPJS_KK'])) ? $row['POT_BPJS_KK'] : 0;
                    
                }
                
                $data[] = array(
                    "IS_INPUT" => 0,
                    "BULAN_PAYROLL" => '',
                    "BULAN_PAYROLL_KODE" => '',
                    "JENIS_PAYROLL" => '',
                    "STATUS_PEG" => '',
                    "STATUS_PEG_KODE" => '',
                    "KODE_PEG" => '',
                    "NIP" => '',
                    "NAMA_PEG" => '',
                    "GAPOK" => number_format($tot['GAPOK'], 2, ',', '.'),
                    "TUNJ_ISTRI" => number_format($tot['TUNJ_ISTRI'], 2, ',', '.'),
                    "TUNJ_ANAK" => number_format($tot['TUNJ_ANAK'], 2, ',', '.'),
                    "GAJI_BRUTO" => number_format($tot['GAJI_BRUTO'], 2, ',', '.'),
                    "TUNJ_PNS" => number_format($tot['TUNJ_PNS'], 2, ',', '.'),
                    "TUNJ_STRUKTURAL" => number_format($tot['TUNJ_STRUKTURAL'], 2, ',', '.'),
                    "TUNJ_FUNGSIONAL" => number_format($tot['TUNJ_FUNGSIONAL'], 2, ',', '.'),
                    "TUNJ_DAERAH" => number_format($tot['TUNJ_DAERAH'], 2, ',', '.'),
                    "TUNJ_PENCIL" => number_format($tot['TUNJ_PENCIL'], 2, ',', '.'),
                    "TUNJ_LAIN" => number_format($tot['TUNJ_LAIN'], 2, ',', '.'),
                    "TUNJ_KOMPEN" => number_format($tot['TUNJ_KOMPEN'], 2, ',', '.'),
                    "PEMBULATAN" => number_format($tot['PEMBULATAN'], 2, ',', '.'),
                    "TUNJ_BERAS" => number_format($tot['TUNJ_BERAS'], 2, ',', '.'),
                    "TUNJ_PPH" => number_format($tot['TUNJ_PPH'], 2, ',', '.'),
                    "POT_PFK_BULAN" => number_format($tot['POT_PFK_BULAN'], 2, ',', '.'),
                    "POT_PFK2" => number_format($tot['POT_PFK2'], 2, ',', '.'),
                    "POT_PPH_GAPOK" => number_format($tot['POT_PPH_GAPOK'], 2, ',', '.'),
                    "POT_PPH_PEMERINTAH" => number_format($tot['POT_PPH_PEMERINTAH'], 2, ',', '.'),
                    "POT_SWRUM" => number_format($tot['POT_SWRUM'], 2, ',', '.'),
                    "POT_KELBTJ" => number_format($tot['POT_KELBTJ'], 2, ',', '.'),
                    "POT_LAIN" => number_format($tot['POT_LAIN'], 2, ',', '.'),
                    "POT_TABRUM" => number_format($tot['POT_TABRUM'], 2, ',', '.'),
                    "GAJI_NETTO" => number_format($tot['GAJI_NETTO'], 2, ',', '.'),
                    "KODE_SANDI" => '',
                    "KODE_GOL" => 'TOTAL',
                    "KODE_KAWIN" => '',
                    "TUNJ_BPJS_TK" => '0',
                    "TUNJ_BPJS_KES" => number_format($tot['TUNJ_BPJS_KES'], 2, ',', '.'),
                    "BIAYA_JAB" => number_format($tot['BIAYA_JAB'], 2, ',', '.'),
                    "IURAN_PENSIUN" => number_format($tot['IURAN_PENSIUN'], 2, ',', '.'),
                    "POT_BPJS_KES" => number_format($tot['POT_BPJS_KES'], 2, ',', '.'),
                    "POT_BPJS_TK" => number_format($tot['POT_BPJS_TK'], 2, ',', '.'),
                    "POT_BPJS_KK" => number_format($tot['POT_BPJS_KK'], 2, ',', '.'),
                    "IS_EDIT" => 0,
                    "IS_UBAH" => 0,
                    "ID_TRANS" => 0
                );
                    
                $resp['data'] = $data;
                if (count($data) == 0) {
                    $resp['data'] = NULL;
                    $resp['message'] = 'Data tidak ditemukan';
                }
            } else {
                $resp['message'] = 'Data tidak ditemukan';
            }
        } else {
            $resp['message'] = 'Harap melengkapi periode gaji';
        }
        
        header('Content-Type: application/json');
        echo json_encode($resp);
        
    }

    /*
     * cari data pegawai
     */
    function cariPegawai() {
        $respon = array(
            'status' => 0,
            'data' => NULL,
            'msg' => ''
        );
        
        $data = $this->trans_input_gaji_model->cariDataPegawai($_POST['nama']);
        if ($data != NULL) {
            $respon['status'] = 1;
            $respon['data'] = $data;
        } else {
            $respon['msg'] = 'Data tidak ditemukan.';
        }
        
        header('Content-Type: application/json');
        echo json_encode($respon);
    }

}
