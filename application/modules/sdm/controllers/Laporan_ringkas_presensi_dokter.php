<?php
/**
 * Controller for Laporan Ringkas Presensi Dokter
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 23-04-2019  Tri Adi          Initial
 */

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Laporan_ringkas_presensi_dokter extends MY_Controller {

    private $previlage = ""; 
    private $judulLaporan = 'LAPORAN RINGKAS PRESENSI DOKTER';

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $model = array('menu_model', 'sdm/laporan_ringkas_presensi_dokter_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        
        $this->previlage = privilages(array('modul_id' => '9595'));

    }

    public function index() {
        $currentYear = date("Y");
        $optionTahun = '';
        for ($i = $currentYear; $i >= 2014; $i--) {
            $optionTahun .= '<option value="' . $i . '">' . $i . '</option>';
        }
        $data['optionTahun'] = $optionTahun;
        $data['setDefaultSatkerOpt'] = $this->session->userdata('isadmin') ? FALSE : TRUE;
        $data['previlage'] = $this->previlage;
        
        $this->render('sdm/view_laporan_ringkas_presensi_dokter', $data, $this->menu, FALSE);
    }

    function previewLaporan() {
        $retval = array(
            'status' => '1',
            'message' => '',
            'resume' => NULL,
            'detail' => NULL
        );
        
        if (!empty($_POST['bulan']) && !empty($_POST['tahun'])) {
            $data = $this->laporan_ringkas_presensi_dokter_model->getDataLaporan($_POST);
            $arrData = $this->arrDataLaporan($data);
            if (!empty($arrData['detail'])) {
                $retval['resume'] = $arrData['resume'];
                $retval['detail'] = $arrData['detail'];
            } else {
                $retval['status'] = '0';
                $retval['message'] = 'Data tidak ditemukan.';
            }
        } else {
            $retval['status'] = '0';
            $retval['message'] = 'Data tidak lengkap. Mohon lengkapi filter terlebih dahulu.';
        }
        
        echo json_encode($retval);
    }

    function arrDataLaporan($arrResult) {
        $arrData = array(
            'resume' => NULL,
            'detail' => NULL
        );

        $kodePeg = '';
        $nip = '';
        $nama = '';
        $stat = '';
        $jmlDinas = 0;
        $jmlKerja = 0;
        $jmlLibur = 0;
        $noDetail = 1;
        $noResume = 1;
        foreach ($arrResult as $row) {
            $row['NIP'] = $row['NIP']. ' ';
            $arrData['detail'][] = array(
                'NO' => $noDetail,
                'NIP' => $row['NIP'],
                'NAMA_PEG' => $row['NAMA_PEG'],
                'TGL' => $row['TGL'],
                'JAM' => $row['JAM'],
                'LOKASI' => $row['LOKASI']
            );
                 
            if (!empty($kodePeg) && $kodePeg != $row['KODE_PEG']) {
                $arrData['resume'][] = array(
                    'NO' => $noResume,
                    'NIP' => $nip,
                    'NAMA_PEG' => $nama,
                    'STATUS_PEG' => $stat,
                    'TOT_DINAS' => $jmlDinas, 
                    'TOT_KERJA' => $jmlKerja, 
                    'TOT_LIBUR' => $jmlLibur
                );
                $jmlDinas = 0;
                $jmlKerja = 0;
                $jmlLibur = 0;
                $noResume++;
            }
            
            $jmlDinas++;
            if (!empty($row['NAMA_LIBUR'])) {
                $jmlLibur++;
            } else {
                $jmlKerja++;
            }
            
            $nip = $row['NIP'];
            $nama = $row['NAMA_PEG'];
            $stat = $row['STATUS_PEG'];
            $kodePeg = $row['KODE_PEG'];
            $noDetail++;
        }
        
        if (!empty($nip)) { 
            $arrData['resume'][] = array(
                'NO' => $noResume,
                'NIP' => $nip,
                'NAMA_PEG' => $nama,
                'STATUS_PEG' => $stat,
                'TOT_DINAS' => $jmlDinas, 
                'TOT_KERJA' => $jmlKerja, 
                'TOT_LIBUR' => $jmlLibur
            );
        }
        
        return $arrData;
    }

    public function exportExcel(){
        $this->load->library('excel');
        $filename = str_replace(' ', '_', $this->judulLaporan);
        $dataRs = dataRs();
        
        $data = $this->laporan_ringkas_presensi_dokter_model->getDataLaporan($_POST);
        $arrData = $this->arrDataLaporan($data);
        $arrResume = $arrData['resume'];
        $arrDetail = $arrData['detail'];

        if (empty($_POST['kodeKsm'])) {
            $namaKsm = 'Semua';
        } else {
            $namaKsm = $this->laporan_ringkas_presensi_dokter_model->getKsmText($_POST['kodeKsm']);
        }
        
        $bulanText = bulanIndonesia(str_pad($_POST['bulan'], 2, '0', STR_PAD_LEFT));

        $rowDetail = 9;
        $startAbjad = 'A';
        $styleArray = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );

        if ($_POST['lapDetail'] == '0') { //cetak resume

            $filename .= '(resume)';
            $endAbjad = 'G';
            $startNum = 'E';
            $endNum = 'G';

            $arrayAbjad = array($startAbjad);
            $headerAbjad = $startAbjad;
            while ($headerAbjad != $endAbjad) {
                $arrayAbjad[] = ++$headerAbjad;
            }
            for ($i = 0; $i < count($arrayAbjad); $i++) {
                $this->excel->getActiveSheet()->getColumnDimension($arrayAbjad[$i])->setAutoSize(true);
            }
            
            //header
            $this->excel->getActiveSheet()->setCellValue('A1', $dataRs['namaRs'])->mergeCells('A1:'.$endAbjad.'1');
            $this->excel->getActiveSheet()->setCellValue('A2', $dataRs['alamat'])->mergeCells('A2:'.$endAbjad.'2');
            $this->excel->getActiveSheet()->setCellValue('A3', $dataRs['kontak'])->mergeCells('A3:'.$endAbjad.'3');
            $this->excel->getActiveSheet()->setCellValue('A5', $this->judulLaporan)->mergeCells('A5:'.$endAbjad.'5');
            $this->excel->getActiveSheet()->setCellValue('A6', 'KSM : ' . $namaKsm)->mergeCells('A6:'.$endAbjad.'6');
            $this->excel->getActiveSheet()->setCellValue('A7', 'Periode : ' . $bulanText . ' ' . $_POST['tahun'])->mergeCells('A7:'.$endAbjad.'7');
            $this->excel->getActiveSheet()->getStyle('A1:'.$endAbjad.'7')->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A1:'.$endAbjad.'3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

            //table header
            $this->excel->getActiveSheet()->setCellValue('A9', 'NO')->mergeCells('A9:A10');
            $this->excel->getActiveSheet()->setCellValue('B9', 'NIP')->mergeCells('B9:B10');
            $this->excel->getActiveSheet()->setCellValue('C9', 'NAMA PEGAWAI')->mergeCells('C9:C10');
            $this->excel->getActiveSheet()->setCellValue('D9', 'STATUS PEGAWAI')->mergeCells('D9:D10');
            $this->excel->getActiveSheet()->setCellValue('E9', 'TOTAL DINAS')->mergeCells('E9:E10');
            $this->excel->getActiveSheet()->setCellValue('F9', 'HADIR DI HARI')->mergeCells('F9:G9');
            $this->excel->getActiveSheet()->setCellValue('F10', 'KERJA');
            $this->excel->getActiveSheet()->setCellValue('G10', 'LIBUR');
            $this->excel->getActiveSheet()->getStyle($startAbjad.'9:'.$endAbjad.'10')->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle($startAbjad.'9:'.$endAbjad.'10')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

            //content
            $count = $rowDetail + 1 + count($arrResume);
            $rangeBorder = $startAbjad . $rowDetail . ':' . $endAbjad . $count;
            $this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArray);
            $rowDetail++;$rowDetail++;
            $this->excel->getActiveSheet()->fromArray($arrResume, NULL, $startAbjad . $rowDetail);
            $this->excel->getActiveSheet()->getStyle($startNum . $rowDetail . ':' . $startNum . $count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $this->excel->getActiveSheet()->getStyle('D' . $rowDetail . ':' . 'D'  . $count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $this->excel->getActiveSheet()->getStyle($startNum . $rowDetail . ':' . $endNum . $count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

        } else { //cetak detail
            
            $filename .= '(detail)';
            $endAbjad = 'F';
            $startNum = 'D';
            $endNum = 'D';

            $arrayAbjad = array($startAbjad);
            $headerAbjad = $startAbjad;
            while ($headerAbjad != $endAbjad) {
                $arrayAbjad[] = ++$headerAbjad;
            }
            for ($i = 0; $i < count($arrayAbjad); $i++) {
                $this->excel->getActiveSheet()->getColumnDimension($arrayAbjad[$i])->setAutoSize(true);
            }
            
            //header
            $this->excel->getActiveSheet()->setCellValue('A1', $dataRs['namaRs'])->mergeCells('A1:'.$endAbjad.'1');
            $this->excel->getActiveSheet()->setCellValue('A2', $dataRs['alamat'])->mergeCells('A2:'.$endAbjad.'2');
            $this->excel->getActiveSheet()->setCellValue('A3', $dataRs['kontak'])->mergeCells('A3:'.$endAbjad.'3');
            $this->excel->getActiveSheet()->setCellValue('A5', $this->judulLaporan)->mergeCells('A5:'.$endAbjad.'5');
            $this->excel->getActiveSheet()->setCellValue('A6', 'KSM : ' . $namaKsm)->mergeCells('A6:'.$endAbjad.'6');
            $this->excel->getActiveSheet()->setCellValue('A7', 'Periode : ' . $bulanText . ' ' . $_POST['tahun'])->mergeCells('A7:'.$endAbjad.'7');
            $this->excel->getActiveSheet()->getStyle('A1:'.$endAbjad.'7')->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A1:'.$endAbjad.'3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

            //table header
            $this->excel->getActiveSheet()->setCellValue('A9', 'NO');
            $this->excel->getActiveSheet()->setCellValue('B9', 'NIP');
            $this->excel->getActiveSheet()->setCellValue('C9', 'NAMA PEGAWAI');
            $this->excel->getActiveSheet()->setCellValue('D9', 'HARI, TANGGAL');
            $this->excel->getActiveSheet()->setCellValue('E9', 'JAM PRESENSI');
            $this->excel->getActiveSheet()->setCellValue('F9', 'LOKASI');
            $this->excel->getActiveSheet()->getStyle($startAbjad.'9:'.$endAbjad.'9')->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle($startAbjad.'9:'.$endAbjad.'9')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

            //content
            $count = $rowDetail + count($arrDetail);
            $rangeBorder = $startAbjad . $rowDetail . ':' . $endAbjad . $count;
            $this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArray);
            $rowDetail++;
            $this->excel->getActiveSheet()->fromArray($arrDetail, NULL, $startAbjad . $rowDetail);
            $this->excel->getActiveSheet()->getStyle($startNum . $rowDetail . ':' . $startNum . $count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $this->excel->getActiveSheet()->getStyle($startNum . $rowDetail . ':' . $endNum . $count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

        }
        
        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type:   application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter->save('php://output');
    }

    function printLaporanPdf() {
        
        $data = $this->laporan_ringkas_presensi_dokter_model->getDataLaporan($_GET);
        $arrData = $this->arrDataLaporan($data);
        $arrResume = $arrData['resume'];
        $arrDetail = $arrData['detail'];

        if (empty($_GET['kodeKsm'])) {
            $namaKsm = 'Semua';
        } else {
            $namaKsm = $this->laporan_ringkas_presensi_dokter_model->getKsmText($_GET['kodeKsm']);
        }

        $bulanText = bulanIndonesia(str_pad($_POST['bulan'], 2, '0', STR_PAD_LEFT));

        $data['judulLaporan'] = $this->judulLaporan;
        $data['namaKsm'] = $namaKsm;
        $data['bulan'] = $bulanText;
        $data['tahun'] = $_GET['tahun'];
        $data['lapDetail'] = $_GET['lapDetail'];
        $data['arrData'] = ($_GET['lapDetail'] == '0') ? $arrResume : $arrDetail;
        $data['ukuranKertas'] = !empty($_GET['ukuranKertas']) ? $_GET['ukuranKertas'] : PDF_PAGE_FORMAT;
        
        $data['namaKaUnit'] = 'ka unit';
        $data['nipKaUnit'] = 'nip unit';
        $data['namaPelaksanaPresensi'] = 'pelaksana';
        $data['nipPelaksanaPresensi'] = 'nip pelaksana';
        $this->load->view('sdm/view_pdf_ringkas_presensi_dokter', $data);
    }
    
}
