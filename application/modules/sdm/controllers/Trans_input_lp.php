<?php

/**
 * Controller for Input Nominal Lauk Pauk
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 27-09-2017   Tri Adi         Initial
 * 21-06-2019   Tri Adi         Penambahan nominal pajak pada dowload excel
 */

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Trans_input_lp extends MY_Controller {

    function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
        $model = array('trans_input_lp_model');
        $this->load->model($model);
        $helper = array('keuangan_helper');
        $this->load->helper($helper);
        $this->menu['top_menu'] = TRUE;
    }

    function index() {
        $this->menu['active'] = 3;
        $data = array();
        
        //status pegawai
        $optionsStatPeg[KODE_STAT_PEG_PNS] = 'PNS';
        $optionsStatPeg['#'] = 'Non PNS';
        $data['optionsStatPeg'] = $optionsStatPeg;

        //range tanggal rapel
        $tglRapel = $this->trans_input_lp_model->getRangeSettingPns();
        $data['tglAwalRapel'] = !empty($tglRapel) ? $tglRapel['TGL_AWAL'] : '';
        $data['tglAkhirRapel'] = !empty($tglRapel) ? $tglRapel['TGL_AKHIR'] : '';
        
        $data['blnLpGanda'] = (int)$this->trans_input_lp_model->cekSetting('BULAN_LP_GANDA'); 
        
        $this->render('sdm/view_trans_input_lp', $data, $this->menu, FALSE);
    }

    /*
     * proses cari data
     */
    public function loadData() {
        $result = array(
            'status' => FALSE,
            'data' => NULL,
            'message' => NULL
        );
        if (!empty($_POST['cariTglAwal']) && !empty($_POST['cariTglAkhir'])) {
            
            $userId = $this->session->userdata('userid');
            $isUserpayroll = $this->trans_input_lp_model->cekUserPayroll($userId);
            if ($isUserpayroll == '0') {
                $result['data'] = NULL;
                $result['message'] = 'User tidak punya otoritas untuk melihat data. Harap hubungi INSTI.';
            } else {
                $dataLaporan = $this->trans_input_lp_model->loadDataInput($_POST);
                if ($dataLaporan != NULL) {
                    if (count($dataLaporan) <= 1) {
                        $result['status'] = FALSE;
                        $result['message'] = 'Data tidak ditemukan';
                    } else {
                        $result['status'] = TRUE;
                        $result['data'] = $dataLaporan;
                        $result['message'] = 'Data ditemukan : ' . count($dataLaporan);
                    }
                } else {
                    $result['status'] = FALSE;
                    $result['message'] = 'Data tidak ditemukan';
                }
            }

        } else {
            $result['status'] = FALSE;
            $result['message'] = 'Filter belum terisi';
        }
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }

    /*
     * proses simpan data
     */
    public function simpanData() {
        
        $data = array(
            'status' => FALSE,
            'message' => ''
        );
        
        if (!empty($_POST['detailInput'])) {
            $data = $this->trans_input_lp_model->simpanDataInput($_POST);
        } else {
            $data['message'] = 'Data belum lengkap, mohon lengkapi terlebih dahulu.';
        }
            
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    /*
     * ubah status pegawai
     */
    function getPeriodeRapel() {
        
        if ($_POST['kode'] == KODE_STAT_PEG_PNS) {
            $tglRapel = $this->trans_input_lp_model->getRangeSettingPns();
        } else {
            $tglRapel = $this->trans_input_lp_model->getRangeSettingNonPns();
        }
        $data['tglAwalRapel'] = !empty($tglRapel) ? $tglRapel['TGL_AWAL'] : '';
        $data['tglAkhirRapel'] = !empty($tglRapel) ? $tglRapel['TGL_AKHIR'] : '';
        
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    /**
     * <p>AJAX KONFIRMASI USER KASIR/<p>
     */
    public function konfirmasiUser() {
        $username = $this->security->xss_clean($this->input->post('konfirmUser'));
        $password = $this->security->xss_clean($this->input->post('konfirmPassword'));
        $password = $this->encrypt->sha1($password);

        $string = $this->trans_input_lp_model->login($username, $password);

        // index 0: true/false
        $data = explode(',', $string);
        if ($data[0] == 'false') {
            echo '0';
        } else {
            echo '1';
        }
    }

    /*
     * proses update data
     */
    public function updateData() {
        
        $data = array(
            'status' => FALSE,
            'message' => ''
        );
        
        if (!empty($_POST['idTrans']) || !empty($_POST['inputKhusus'])) {
            $data = $this->trans_input_lp_model->updateDataInput($_POST);
        } else {
            $data['message'] = 'Data belum lengkap, mohon lengkapi terlebih dahulu.';
        }
            
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    /*
     * download excel
     */
    public function downloadExcel($tglAwal, $tglAkhir, $status, $tglRapelAwal, $tglRapelAkhir, $satker, $pegawai) {
        if (!(empty($tglAwal) && !empty($tglAkhir))) {
            $userId = $this->session->userdata('userid');
            $isUserpayroll = $this->trans_input_lp_model->cekUserPayroll($userId);
            if ($isUserpayroll == '0') {
                echo 'User tidak punya otoritas untuk melihat data. Harap hubungi INSTI.'; die();
            } else {
                $filter = array(
                    'cariTglAwal' => $tglAwal,
                    'cariTglAkhir' => $tglAkhir,
                    'cariStatus' => empty($status) ? '#' : $status,
                    'cariTglRapelAwal' => $tglRapelAwal,
                    'cariTglRapelAkhir' => $tglRapelAkhir,
                    'cariSatker' => $satker,
                    'cariPegawai' => $pegawai
                );

                if ($tglAwal == $tglAkhir) {
                    $periode = $tglAkhir;
                } else {
                    $periode = $tglAwal . ' s/d ' . $tglAkhir;
                }

                $dataLaporan = $this->trans_input_lp_model->loadDataInput($filter);
                if ($dataLaporan != NULL) {
                    $no = 0;
                    foreach ($dataLaporan as $row) {
                        $no++;
                        if ($row['UNIT'] == 'TOTAL') { //total
                            $lp = formatNo($row['TOT_LP']);
                        } else if (empty($row['BULAN_PAYROLL'])|| $row['LP_ASLI'] === '000') { //blm ada payroll, LP memang 0
                            $lp = 0;
                        } else if ($row['LP_ASLI'] === '0' || $row['LP_ASLI'] === '00') { //LP blm disimpan
                            $hitungLp = ((float)$row['JML_HARI'] * (float)$row['SET_LP']) - (float)$row['SELISIH_NOM_CEK'];
                            $lp = ($hitungLp < 0) ? 0 : $hitungLp;
                        } else {
                            $lp = formatNo($row['TOT_LP']);
                        }
                        $dataDetail[] = array(
                            'NO' => $no,
                            'BULAN_PRESENSI' => $row['BULAN_PRESENSI'],
                            'KODE_PEG' => '' . $row['KODE_PEG'] . ' ',
                            'NAMA_PEG' => $row['NAMA_PEG'],
                            'NIP' => '' . $row['NIP'] . ' ',
                            'UNIT' => $row['UNIT'],
                            'JML_HARI' => '' . $row['JML_HARI'],
                            'TOT_LP' => '' . $lp,
                            'JML_BLN_RAPEL' => '' . $row['JML_BLN_RAPEL'],
                            'TOT_RAPEL_LP' => '' . formatNo($row['TOT_RAPEL_LP']),
                            'PAJAK' => '' . formatNo($row['PAJAK']),
                            'NETTO' => '' . formatNo($row['NETTO'])
                        );
                    }
                }

                $startAbjad = 'A';
                $endAbjad = 'L';
                $startNom = 'G';
                $nom1 = 'H';
                $startDec = 'J';
                $endDec = 'L';
                $header = array(
                    "NO",
                    "BULAN PRESENSI",
                    "KODE PEGAWAI",
                    "NAMA PEGAWAI",
                    "NIP",
                    "UNIT KERJA",
                    "JUMLAH HARI MASUK",
                    "NOMINAL LP",
                    "JUMLAH BULAN RAPEL LP",
                    "NOMINAL RAPEL LP",
                    "NOMINAL PAJAK",
                    "NETTO"
                );

                $rowDetail = 6;
                $count = $rowDetail + count($dataDetail);
                $this->load->library('excel');
                $rangeBorder = $startAbjad . $rowDetail . ':' . $endAbjad . ($count);

                $styleArray = array(
                    'borders' => array(
                        'allborders' => array(
                            'style' => PHPExcel_Style_Border::BORDER_THIN
                        )
                    )
                );
                $arrayAbjad = array($startAbjad);
                $startAbjadArr = $startAbjad;
                while ($startAbjadArr != $endAbjad) {
                    $arrayAbjad[] = ++$startAbjadArr;
                }
                for ($i = 0; $i < count($arrayAbjad); $i++) {
                    $this->excel->getActiveSheet()->getColumnDimension($arrayAbjad[$i])->setAutoSize(true);
                }

                //header
                $judul = 'DATA LP';
                $this->excel->getActiveSheet()->setCellValue('A1', $judul);
                $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
                $this->excel->setActiveSheetIndex(0)->mergeCells('A1:'.$endAbjad.'1');
                $this->excel->getActiveSheet()->getStyle('A1:'.$endAbjad.'1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

                $this->excel->getActiveSheet()->setCellValue('B3', 'PERIODE LP');
                $this->excel->getActiveSheet()->setCellValue('B4', 'STATUS');

                $this->excel->getActiveSheet()->setCellValue('C3', ': ' . $periode);
                $this->excel->getActiveSheet()->setCellValue('C4', ': ' . (($status == KODE_STAT_PEG_PNS)?'PNS':'Non PNS'));
                $this->excel->setActiveSheetIndex(0)->mergeCells('C3:D3');
                $this->excel->setActiveSheetIndex(0)->mergeCells('C4:D4');


                //content
                $filename = str_replace(' ', '_', $judul) . "_" . date('Ymd').".xls";
                $this->excel->getActiveSheet()->getStyle($startAbjad . $rowDetail . ':' . $endAbjad . $rowDetail . '')->getFont()->setBold(true);
                $this->excel->getActiveSheet()->getStyle($startAbjad . $rowDetail . ':' . $endAbjad . $rowDetail . '')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                $this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArray);
                $this->excel->getActiveSheet()->setTitle($filename);
                $this->excel->getActiveSheet()->fromArray($header, NULL, $startAbjad . $rowDetail . '');
                if ($dataDetail != NULL) {
                    $this->excel->getActiveSheet()->fromArray($dataDetail, NULL, $startAbjad . ($rowDetail + 1) . '');
                }

                $this->excel->getActiveSheet()->getStyle($nom1 . ($rowDetail+1) . ':' . $nom1 . $count)->getNumberFormat()->setFormatCode("#,##0.00;(#,##0.00)");
                $this->excel->getActiveSheet()->getStyle($startDec . ($rowDetail+1) . ':' . $endDec . $count)->getNumberFormat()->setFormatCode("#,##0.00;(#,##0.00)");
                $this->excel->getActiveSheet()->getStyle($startNom . ($rowDetail+1) . ':' . $endAbjad . $count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

                header('Set-Cookie: fileDownload=true; path=/');
                header('Content-Type: application/vnd.ms-excel');
                header('Content-Disposition: attachment;filename="' . $filename . '"');
                header('Cache-Control: max-age=0');
                $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                $objWriter->save('php://output');
            }

        } else {
            echo "Harap memilih 'Range Tanggal' terlebih dahulu.";
        }
    }

    /**
     * Upload File Update Nominal LP (xlsx)
     */
    public function upload_nominal_lp() { 
        if (!empty($_FILES)) {
            
            $extFileArr = explode('.', $_FILES['uploadFile']['name']);
            $extFile = (count($extFileArr) > 0) ? $extFileArr[count($extFileArr)-1] : '';
            if ($extFile == 'xlsx') {
                $fileSource = $_FILES['uploadFile']['tmp_name'];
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
                
                $res = $this->trans_input_lp_model->prosesFileUbahNominal($arrFile);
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

}
