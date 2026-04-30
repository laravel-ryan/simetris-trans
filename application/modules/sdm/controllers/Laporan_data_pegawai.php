<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_data_pegawai extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $model = array('menu_model', 'sdm/laporan_data_pegawai_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        //windows = \
        //unix = /
        if(APP_SERVER_OS == 'WINDOWS') {
            $this->_DS = '\\';
        } else {
            $this->_DS = '/';
        }
    }
    public function index()
    {
        $data = array();
    	$this->render('sdm/view_laporan_data_pegawai', $data, $this->menu, FALSE);
    }
    public function loadLaporan($format = 'json')
    {
        $jenis_pilihan = $this->input->post('jenis_pilihan');
    	$status = $this->input->post('status');
    	$satker = $this->input->post('satker');

    	$response = array('data'=>array());
    	// if(!$status){
    	// 	$response['msg'] = 'filter status harus dipilih.';
    	// }
    	// elseif(!$satker){
        if($jenis_pilihan == 'nyontreng' && !$satker){ 
			$response['msg'] = 'filter satker harus dipilih.';
    	}else{
            if($jenis_pilihan == 'semua'){
                $satker = '';
            }
            else{
                $satker = implode(',', $satker);
            }
            $data = $this->laporan_data_pegawai_model->loadLaporan($status, $satker, $mpg_kode = '', $status_aktif = '1');
            if($data){
                $response = array('msg'=>'',
                                'data'=>$data);
            }
            else{
                $response['msg'] = 'Data berdasarkan kata kunci tidak ditemukan.';
            }
    	}

        if($format == 'json'){
            echo json_encode($response);
        }
        elseif($format == 'array'){
            return $response;
        }
        else{
            $response = array('msg'=>'Format balikan tidak terdefinisi. Cek ulang request.',
                                'data'=>array());
             echo json_encode($response);
        }
    }
    public function printLaporanPdfAllFilterResult()
    {
        if (!empty($_GET['satker'])) {
            $satker = $_GET['satker'];
            $status = $_GET['status'];
            $ukuranKertas = !empty($_GET['ukuranKertas']) ? $_GET['ukuranKertas'] : PDF_PAGE_FORMAT;

            $data['arrNamaUnit'] = $this->laporan_data_pegawai_model->getArrNamaUnitByArrId($satker);
            $data['statusText'] = '';
            if($status){
                $data['statusText'] = $this->laporan_data_pegawai_model->getStatusTextById($status);
            }

            $data['ukuranKertas'] = $ukuranKertas;
            $satkerInQuery = implode(',', $satker);
            $data['dataLaporanPegawai'] = $this->laporan_data_pegawai_model->loadLaporan($status, $satkerInQuery);

            $this->load->view('sdm/view_pdf_laporan_data_pegawai', $data);
        }

    }

    public function previewRiwayat()
    {
        if (!empty($_GET['kode_baris'])) {
            $mpg_kode = $_GET['kode_baris'];
            $data = $this->laporan_data_pegawai_model->loadLaporan('','',$mpg_kode);
                    //echo "<pre>"; var_dump($data); die();
            if($data){
                $data = $data[0];
                if($data['TKGB_MASA_KERJA']){
                    $intMasaJabatan = intval($data['TKGB_MASA_KERJA']);
                    if($intMasaJabatan >= 12){
                        $data['jumlahTahun']  = floor($intMasaJabatan / 12);
                        $data['jumlahBulan'] = $intMasaJabatan % 12;
                    }
                    else{
                        $data['jumlahTahun'] = 0;
                        $data['jumlahBulan'] = $intMasaJabatan;
                    }
                    $data['MASA_KERJA_TEXT'] = $data['jumlahTahun'].' Tahun '.$data['jumlahBulan'].' Bulan';
                }
                else{
                    $data['MASA_KERJA_TEXT'] = '';
                }

                //TABEL RIWAYAT
                //keluarga pegawai
                $data['riwayatKeluargaPegawai'] = $this->laporan_data_pegawai_model->riwayatKeluargaPegawaiByMpgKode($mpg_kode);
                //riwayat pendidikan
                $data['riwayatPendidikan'] = $this->laporan_data_pegawai_model->riwayatPendidikanByMpgKode($mpg_kode);
                //riwayat pendidikan
                $data['riwayatKetenagakerjaan'] = $this->laporan_data_pegawai_model->riwayatKetenagakerjaanByMpgKode($mpg_kode);  
                //riwayat jabatan fungsional
                $data['riwayatJabatan'] = $this->laporan_data_pegawai_model->jabatanByMpgKode($mpg_kode);
                //riwayat golongan
                $data['riwayatGolongan'] = $this->laporan_data_pegawai_model->riwayatGolonganByMpgKode($mpg_kode);  
                //riwayat SIP SIK
                $data['riwayatSipSIk'] = $this->laporan_data_pegawai_model->riwayatSipSIkByMpgKode($mpg_kode);  
                //riwayat STR
                $data['riwayatStr'] = $this->laporan_data_pegawai_model->riwayatStrByMpgKode($mpg_kode);    
                //riwayat penghargaan
                $data['riwayatPenghargaan'] = $this->laporan_data_pegawai_model->riwayatPenghargaanByMpgKode($mpg_kode); 
                //riwayat penugasan
                $data['riwayatPenugasan'] = $this->laporan_data_pegawai_model->riwayatPenugasanByMpgKode($mpg_kode);
                //riwayat pelatihan
                $data['riwayatPelatihan'] = $this->laporan_data_pegawai_model->riwayatPelatihanByMpgKode($mpg_kode);
                //riwayat penilaian
                $riwayatPenilaian = $this->laporan_data_pegawai_model->riwayatPenilaianByMpgKode($mpg_kode);
                $data['riwayatPenilaian'] = $this->brewingPenilaianKinerja($riwayatPenilaian);
                //riwayat KGB
                $data['riwayatKgb'] = $this->laporan_data_pegawai_model->riwayatKgbByMpgKode($mpg_kode);
                //riwayat perubahan status
                $data['riwayatPerubahanStatus'] = $this->laporan_data_pegawai_model->riwayatPerubahanStatusByMpgKode($mpg_kode);

                //EOL TABEL RIWAYAT
            }
            $x = $this->laporan_data_pegawai_model->getFotoPegawai($mpg_kode);
            if($x->MPG_FOTO){
                $data['foto'] = $x->MPG_FOTO->load();
            }
            else{
                $data['foto'] = file_get_contents(base_url('assets/img/foto_default.jpg'));
            }

            //echo '<pre>'; var_dump($data); die();
            // $data['foto'] = file_get_contents( imagepng(imagecreatefromstring($imageLob)));
            $this->load->view('sdm/view_pdf_laporan_data_pegawai_personal', $data);
        }
    }

    public function brewingPenilaianKinerja($historyPenilaianKinerja)
    {
        foreach ($historyPenilaianKinerja as $key => $value) {
            $bulanInterval = '';

            if($value['tgl_mulai'] != '' AND $value['tgl_selesai'] != ''){
                $tgl_mulai = explode('-', $value['tgl_mulai']);
                $tgl_selesai = explode('-', $value['tgl_selesai']);

                $tgl_mulai_rev = $tgl_mulai[2].'-'.$tgl_mulai[1].'-'.$tgl_mulai[0];
                $tgl_selesai_rev = $tgl_selesai[2].'-'.$tgl_selesai[1].'-'.$tgl_selesai[0];

                $start = strtotime($tgl_mulai_rev);
                $end = strtotime($tgl_selesai_rev);
                $datediff = $start - $end;

                $numberOfDay = round($datediff / (60 * 60 * 24));

                // if($numberOfDay <= 31){
                //  $substr = substr($tgl_mulai[1], 0, 1);
                //  if($substr == '0'){
                //      $bulanInterval = substr($tgl_mulai[1], 1, 1);
                //  }
                //  else{
                //      $bulanInterval = $tgl_mulai[1]  
                //  }
                //  $tahunInterval = $tgl_mulai[2];
                //  $historyPenilaianKinerja[$key]['interval'] = $bulanInterval;
                //  $historyPenilaianKinerja[$key]['tahunInterval'] = $tahunInterval;
                // }
                // elseif ($numberOfDay <= 31) {
                    
                // }
                
                if($value['jenis_waktu_penilaian_kinerja'] == '1'){
                    $substr = substr($tgl_mulai[1], 0, 1);
                    if($substr == '0'){
                        $bulanInterval = substr($tgl_mulai[1], 1, 1);
                    }
                    else{
                        $bulanInterval = $tgl_mulai[1]; 
                    }
                    $tahunInterval = $tgl_mulai[2];
                    $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = $bulanInterval;
                    $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = $tahunInterval;

                    $arrBulan = array(
                        '1'=> 'Januari',
                        '2'=> 'Februari',
                        '3'=> 'Maret',
                        '4'=> 'April',
                        '5'=> 'Mei',
                        '6'=> 'Juni',
                        '7'=> 'Juli',
                        '8'=> 'Agustus',
                        '9'=> 'September',
                        '10'=> 'Oktober',
                        '11'=> 'November',
                        '12'=> 'Desember',
                    );

                    $bulanIntervalText = $arrBulan[$bulanInterval];
                    $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = $bulanIntervalText.' ('.$tahunInterval.')';
                }
                elseif($value['jenis_waktu_penilaian_kinerja'] == '2'){
                    $substr = substr($tgl_mulai[1], 0, 1);
                    if($substr == '0'){
                        $bulan = substr($tgl_mulai[1], 1, 1);
                    }
                    else{
                        $bulan = $tgl_mulai[1]; 
                    }

                    if($bulan == '1'){
                        $bulanInterval = 'triwulan1';
                    }
                    elseif ($bulan == '4') {
                        $bulanInterval = 'triwulan2';
                    }
                    elseif ($bulan == '7') {
                        $bulanInterval = 'triwulan3';
                    }
                    elseif ($bulan == '10') {
                        $bulanInterval = 'triwulan4';
                    }



                    if($bulanInterval != ''){
                        $tahunInterval = $tgl_mulai[2];
                        $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = $bulanInterval;
                        $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = $tahunInterval;

                        $arrBulan = array(
                            'triwulan1' => 'Triwulan 1',
                            'triwulan2' => 'Triwulan 2',
                            'triwulan3' => 'Triwulan 3',
                            'triwulan4' => 'Triwulan 4',
                        );
                        $bulanIntervalText = $arrBulan[$bulanInterval];
                        $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = $bulanIntervalText.' ('.$tahunInterval.')';
                    }
                    else{
                        $response = array(
                            'status' => FALSE,
                            'msg' => 'Tanggal mulai penilaian terdapat ketidaktepatan karena tidak sesuai interval triwulan. Mohon hubungi administrator untuk penulusuran kesalahan lebih lanjut.',
                            'data' => array()
                        );
                        break;
                    }
                }
                elseif($value['jenis_waktu_penilaian_kinerja'] == '3'){
                    $substr = substr($tgl_mulai[1], 0, 1);
                    if($substr == '0'){
                        $bulan = substr($tgl_mulai[1], 1, 1);
                    }
                    else{
                        $bulan = $tgl_mulai[1]; 
                    }

                    if($bulan == '1'){
                        $bulanInterval = 'semester1';
                    }
                    elseif ($bulan == '7') {
                        $bulanInterval = 'semester2';
                    }

                    if($bulanInterval != ''){
                        $tahunInterval = $tgl_mulai[2];
                        $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = $bulanInterval;
                        $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = $tahunInterval;

                        $arrBulan = array(
                            'semester1' => 'Semester 1',
                            'semester2' => 'Semester 2',
                        );
                        $bulanIntervalText = $arrBulan[$bulanInterval];
                        $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = $bulanIntervalText.' ('.$tahunInterval.')';
                    }
                    else{
                            $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = '-';
                            $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = '-';
                            $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = '-';
                    }
                }
                elseif ($value['jenis_waktu_penilaian_kinerja'] == '4') {
                    $tahunInterval = $tgl_mulai[2];
                    $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = 'tahunan';
                    $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = $tahunInterval;
                    $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = 'Tahunan ('.$tahunInterval.')';
                }

            }
            else{
                $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = '-';
                $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = '-';
                $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = '-';
            }
        }
        return $historyPenilaianKinerja;
    }

    public function exportExcel(){
        $satker = $this->input->post('satker');
        $status = $this->input->post('status');
        $is_data_pegawai = $this->input->post('is_data_pegawai');
        $is_data_pelatihan = $this->input->post('is_data_pelatihan');

        $_POST['satker'] = $satker;

        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
            );


        
        $this->load->library('excel');
        $filename = "laporan_data_pegawai.xls";

        $data = $this->loadLaporan('array');

        if($data['data']){

            $data_mpg_kode = array();
            foreach ($data['data'] as $key => $value) {
                $data_mpg_kode[] = $value['MPG_KODE'];
                $arrForExcel[$key]['MPG_KODE'] = $value['MPG_KODE'];
                $arrForExcel[$key]['JENIS_TENAGA'] = $value['JENIS_TENAGA'];
                $arrForExcel[$key]['KELOMPOK_KETENAGAKERJAAN'] = $value['KELOMPOK_KETENAGAKERJAAN'];
                $arrForExcel[$key]['TIPE_PEGAWAI_TEXT'] = $value['TIPE_PEGAWAI_TEXT'];
                $arrForExcel[$key]['NIP_BARU'] = $value['NIP_BARU'].' ';
                $arrForExcel[$key]['NIP_LAMA'] = $value['NIP_LAMA'].' ';
                $arrForExcel[$key]['GELAR_DEPAN'] = $value['GELAR_DEPAN'];
                $arrForExcel[$key]['NAMA'] = $value['NAMA'];
                $arrForExcel[$key]['GELAR_BELAKANG'] = $value['GELAR_BELAKANG'];
                $arrForExcel[$key]['STATUS'] = $value['STATUS'];
                $arrForExcel[$key]['ESELON'] = $value['ESELON'];
                $arrForExcel[$key]['GOLONGAN'] = $value['GOLONGAN'];
                $arrForExcel[$key]['TMT_KP'] = $value['TMT_KP'];
                $arrForExcel[$key]['TMT_CPNS'] = $value['TMT_CPNS'];
                $arrForExcel[$key]['TMT_PNS'] = $value['TMT_PNS'];
                $arrForExcel[$key]['TGL_AWAL_MASUK_RS'] = $value['TGL_AWAL_MASUK_RS'];
                $arrForExcel[$key]['TMT_TETAP'] = $value['TMT_TETAP'];
                $arrForExcel[$key]['TMT_PINDAH'] = $value['TMT_PINDAH'];
                $arrForExcel[$key]['STRATA'] = $value['STRATA'];
                $arrForExcel[$key]['PENDIDIKAN'] = ($value['JURUSAN'] != '')?$value['JURUSAN']:$value['PENDIDIKAN'];
                $arrForExcel[$key]['NAMA_JABATAN_SIMKA'] = $value['NAMA_JABATAN_SIMKA'];
                $arrForExcel[$key]['NAMA_JABATAN_RS'] = $value['NAMA_JABATAN_RS'];
                $arrForExcel[$key]['NAMA_JABATAN_STRUKTURAL'] = $value['NAMA_JABATAN_STRUKTURAL'];
                $arrForExcel[$key]['NAMA_JABATAN_FUNGSIONAL'] = $value['NAMA_JABATAN_FUNGSIONAL'];
                $arrForExcel[$key]['NAMA_JABATAN_PELAKSANA'] = $value['NAMA_JABATAN_PELAKSANA'];
                $arrForExcel[$key]['SATKER'] = $value['SATKER'];
                $arrForExcel[$key]['LOKASI'] = $value['LOKASI'];
                $arrForExcel[$key]['DIREKTORAT'] = $value['DIREKTORAT'];
                $arrForExcel[$key]['NO_KARPEG'] = $value['NO_KARPEG'];
                $arrForExcel[$key]['EMAIL'] = $value['EMAIL'];
                $arrForExcel[$key]['NOKTP'] = $value['NOKTP'].' ';
                $arrForExcel[$key]['HP'] = ' ' . $value['HP'];
                $arrForExcel[$key]['ALAMAT'] = $value['ALAMAT'];
                $arrForExcel[$key]['TGL_LAHIR'] = $value['TGL_LAHIR'];
                $arrForExcel[$key]['TMP_LAHIR'] = $value['TMP_LAHIR'];
                $arrForExcel[$key]['AGAMA'] = $value['AGAMA'];
                $arrForExcel[$key]['JENIS_KELAMIN'] = $value['JENIS_KELAMIN'];
                $arrForExcel[$key]['NO_SK_SPK'] = str_replace(array('='), '', $value['NO_SK_SPK']);
                $arrForExcel[$key]['TGL_AWAL_SPK'] = $value['TGL_AWAL_SPK'];
                $arrForExcel[$key]['TGL_AKHIR_SPK'] = $value['TGL_AKHIR_SPK'];
                $arrForExcel[$key]['NOSK_STR'] = $value['NOSK_STR'].' ';
                $arrForExcel[$key]['TGL_AWAL_STR'] = $value['TGL_AWAL_STR'];
                $arrForExcel[$key]['TGL_AKHIR_STR'] = $value['TGL_AKHIR_STR'];
                $arrForExcel[$key]['NOSK_SIP'] = $value['NOSK_SIP'];
                $arrForExcel[$key]['TGL_AWAL_SIP'] = $value['TGL_AWAL_SIP'];
                $arrForExcel[$key]['TGL_AKHIR_SIP'] = $value['TGL_AKHIR_SIP'];
                $arrForExcel[$key]['STATUS_PERKAWINAN'] = $value['STATUS_PERKAWINAN'];
                $arrForExcel[$key]['TGL_MENIKAH'] = $value['TGL_MENIKAH'];
                $arrForExcel[$key]['JML_ANAK'] = $value['JML_ANAK'];
                $arrForExcel[$key]['SUAMI_OR_ISTRI'] = $value['SUAMI_OR_ISTRI'];
                $arrForExcel[$key]['NAMA_SUAMI_ISTRI'] = $value['NAMA_SUAMI_ISTRI'];
                $arrForExcel[$key]['TGL_LAHIR_SUAMI_ISTRI'] = $value['TGL_LAHIR_SUAMI_ISTRI'];
                $arrForExcel[$key]['PEKERJAAN_SUAMI_ISTRI'] = $value['PEKERJAAN_SUAMI_ISTRI'];
                $arrForExcel[$key]['USIA_PEGAWAI'] = $value['USIA_PEGAWAI'];
                $arrForExcel[$key]['RANGE_UMUR_PEGAWAI'] = $value['RANGE_UMUR_PEGAWAI'];
                $arrForExcel[$key]['HANDKEY'] = $value['HANDKEY'].' ';
                $arrForExcel[$key]['GOLDAR_TEXT'] = $value['GOLDAR_TEXT'].' ';

            }

            if(!$satker){
                $arrNamaUnit = array('Seluruh '. NAMA_RS);
            }
            else{
                $arrNamaUnit = $this->laporan_data_pegawai_model->getArrNamaUnitByArrId($satker);
            }
            //$status = $this->laporan_data_pegawai_model->getStatusTextById($status);

            $namaUnit = implode(' | ', $arrNamaUnit);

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
            $today = date('d-m-Y');
            $expToday = explode('-', $today);
            $bulan = $expToday[1];
            $bulanText = $arrBulan[$bulan];
            $tgl = $expToday[0].' '.$bulanText.' '.$expToday[2];

            $dataRs = dataRs();

            if($is_data_pegawai == 'true'){
                $this->excel->getActiveSheet()->setCellValue('A1', $dataRs['namaRs'])->mergeCells('A1:BA1');
                $this->excel->getActiveSheet()->setCellValue('A2', $dataRs['alamat'])->mergeCells('A2:BA2');
                $this->excel->getActiveSheet()->setCellValue('A3', $dataRs['kontak'])->mergeCells('A3:BA3');
                $this->excel->getActiveSheet()->setCellValue('A5', 'LAPORAN DATA PEGAWAI')->mergeCells('A5:BA5');
                $this->excel->getActiveSheet()->setCellValue('A6', 'Satker : ' . $namaUnit)->mergeCells('A6:BA6');
                $this->excel->getActiveSheet()->setCellValue('A7', 'Per Tgl : '.$tgl)->mergeCells('A7:BA7');

                $this->excel->getActiveSheet()->setCellValue('A9', 'KODE PEGAWAI');
                $this->excel->getActiveSheet()->setCellValue('B9', 'JENIS TENAGA (REMUN)');
                $this->excel->getActiveSheet()->setCellValue('C9', 'KELOMPOK KETENAGAKERJAAN');
                $this->excel->getActiveSheet()->setCellValue('D9', 'TIPE PEGAWAI');
                $this->excel->getActiveSheet()->setCellValue('E9', 'NIP BARU');
                $this->excel->getActiveSheet()->setCellValue('F9', 'NIP LAMA');
                $this->excel->getActiveSheet()->setCellValue('G9', 'GELAR DEPAN');
                $this->excel->getActiveSheet()->setCellValue('H9', 'NAMA');
                $this->excel->getActiveSheet()->setCellValue('I9', 'GELAR BELAKANG');
                $this->excel->getActiveSheet()->setCellValue('J9', 'STATUS');
                $this->excel->getActiveSheet()->setCellValue('K9', 'ESELON');
                $this->excel->getActiveSheet()->setCellValue('L9', 'GOLONGAN');
                $this->excel->getActiveSheet()->setCellValue('M9', 'TMT KP');
                $this->excel->getActiveSheet()->setCellValue('N9', 'TMT CPNS');
                $this->excel->getActiveSheet()->setCellValue('O9', 'TMT PNS');
                $this->excel->getActiveSheet()->setCellValue('P9', 'TMT MASUK RS');
                $this->excel->getActiveSheet()->setCellValue('Q9', 'TMT_TETAP');
                $this->excel->getActiveSheet()->setCellValue('R9', 'TMT_PINDAH');
                $this->excel->getActiveSheet()->setCellValue('S9', 'STRATA');
                $this->excel->getActiveSheet()->setCellValue('T9', 'PENDIDIKAN');
                $this->excel->getActiveSheet()->setCellValue('U9', 'JABATAN SIMKA (KEMENKES)');
                $this->excel->getActiveSheet()->setCellValue('V9', 'JABATAN RS');
                $this->excel->getActiveSheet()->setCellValue('W9', 'JABATAN STRUKTURAL');
                $this->excel->getActiveSheet()->setCellValue('X9', 'JABATAN FUNGSIONAL');
                $this->excel->getActiveSheet()->setCellValue('Y9', 'JABATAN PELAKSANA');
                $this->excel->getActiveSheet()->setCellValue('Z9', 'SATUAN KERJA BARU');
                $this->excel->getActiveSheet()->setCellValue('AA9', 'LOKASI (SUB)');
                $this->excel->getActiveSheet()->setCellValue('AB9', 'DIREKTORAT');
                $this->excel->getActiveSheet()->setCellValue('AC9', 'NO KARPEG');
                $this->excel->getActiveSheet()->setCellValue('AD9', 'EMAIL');
                $this->excel->getActiveSheet()->setCellValue('AE9', 'NIK');
                $this->excel->getActiveSheet()->setCellValue('AF9', 'NO HP');
                $this->excel->getActiveSheet()->setCellValue('AG9', 'ALAMAT RUMAH');
                $this->excel->getActiveSheet()->setCellValue('AH9', 'TANGGAL LAHIR');
                $this->excel->getActiveSheet()->setCellValue('AI9', 'TEMPAT LAHIR');
                $this->excel->getActiveSheet()->setCellValue('AJ9', 'AGAMA');
                $this->excel->getActiveSheet()->setCellValue('AK9', 'JENIS KELAMIN');
                $this->excel->getActiveSheet()->setCellValue('AL9', 'NO SK SPK');
                $this->excel->getActiveSheet()->setCellValue('AM9', 'TGL AWAL SPK');
                $this->excel->getActiveSheet()->setCellValue('AN9', 'TGL AKHIR SPK');
                $this->excel->getActiveSheet()->setCellValue('AO9', 'NO STR'.' ');
                $this->excel->getActiveSheet()->setCellValue('AP9', 'TGL TERBIT STR');
                $this->excel->getActiveSheet()->setCellValue('AQ9', 'TGL HABIS STR');
                $this->excel->getActiveSheet()->setCellValue('AR9', 'NO SIP'.' ');
                $this->excel->getActiveSheet()->setCellValue('AS9', 'TGL TERBIT SIP');
                $this->excel->getActiveSheet()->setCellValue('AT9', 'TGL HABIS SIP');
                $this->excel->getActiveSheet()->setCellValue('AU9', 'STATUS PERKAWINAN');
                $this->excel->getActiveSheet()->setCellValue('AV9', 'TGL PERKAWINAN');
                $this->excel->getActiveSheet()->setCellValue('AW9', 'JML ANAK');
                $this->excel->getActiveSheet()->setCellValue('AX9', 'ISTRI / SUAMI');
                $this->excel->getActiveSheet()->setCellValue('AY9', 'NAMA ISTRI / SUAMI');
                $this->excel->getActiveSheet()->setCellValue('AZ9', 'TGL LAHIR ISTRI / SUAMI');
                $this->excel->getActiveSheet()->setCellValue('BA9', 'PEKERJAAN');
                $this->excel->getActiveSheet()->setCellValue('BB9', 'USIA PEGAWAI');
                $this->excel->getActiveSheet()->setCellValue('BC9', 'RENTANG USIA PEGAWAI');
                $this->excel->getActiveSheet()->setCellValue('BD9', 'HANDKEY');
                $this->excel->getActiveSheet()->setCellValue('BE9', 'GOLDAR');
                $this->excel->getActiveSheet()->fromArray($arrForExcel, NULL, 'A10');
                $this->excel->getActiveSheet()->getStyle('A1:BE1')->getFont()->setBold(true);
                $this->excel->getActiveSheet()->getStyle('A9:BE9')->getFont()->setBold(true);
                // $this->excel->getActiveSheet()->getStyle('A7:K7')->getFont()->setBold(true);
                // for ($col = 'A'; $col !== 'T'; $col++) {
                //     $this->excel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
                // }

                $range = array('A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','AA','AB','AC','AD','AE','AF','AG','AH','AI','AJ','AK','AL','AM','AN','AO','AP','AQ','AR','AS','AT','AU','AV','AW','AX','AY','AZ','BA','BB','BC','BD','BE');

                foreach($range as $columnID) {
                    $this->excel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                }
                $this->excel->getActiveSheet()->getStyle('A1:BE3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                $this->excel->getActiveSheet()->getStyle('A9:BE9')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            }
            if($is_data_pelatihan == 'true'){
                unset($arrForExcel);

                $data_pelatihan = array();

                $data_pelatihan = $this->laporan_data_pegawai_model->dataPelatihanByArrMpgKode($data_mpg_kode);  

                //echo '<pre>'; var_dump($data_pelatihan); echo '</pre>'; die();

                $arrForExcelPelatihan = array();
                foreach ($data_pelatihan as $key => $value) {
                    $arrForExcelPelatihan[$key]['NAMA_PEGAWAI'] = $value['namaPegawai'];
                    $arrForExcelPelatihan[$key]['NIP_PEGAWAI'] = $value['nipPegawai'].' ';
                    $arrForExcelPelatihan[$key]['NAMA_PELATIHAN'] = $value['namaPelatihan'];
                    $arrForExcelPelatihan[$key]['URAIAN_PELATIHAN'] = $value['uraianPelatihan'];
                    $arrForExcelPelatihan[$key]['TGL_AWAL'] = $value['tglAwalPelatihan'];
                    $arrForExcelPelatihan[$key]['TGL_AKHIR'] = $value['tglAkhirPelatihan'];
                    $arrForExcelPelatihan[$key]['JENIS_PELATIHAN'] = $value['textJenisPelatihan'];
                    $arrForExcelPelatihan[$key]['PENYELENGGARA'] = $value['namaPenyelenggaraPelatihan'];
                    $arrForExcelPelatihan[$key]['LOKASI'] = $value['lokasiPelatihan'];
                    $arrForExcelPelatihan[$key]['JML_JAM'] = $value['jumlahJamPelatihan'];
                    $arrForExcelPelatihan[$key]['SUMBER_DATA'] = $value['sumberData'];
                    //$arrForExcelPelatihan[$key]['STATUS_VERIF'] = $value['verifStatus'];
                }    


                if($is_data_pegawai == 'true'){
                    // Add new sheet
                    $this->excel->createSheet(1); //Setting index when creating
                    $this->excel->setActiveSheetIndex(1);    
                }
                
                $this->excel->getActiveSheet()->setTitle('PELATIHAN');

                $this->excel->getActiveSheet()->setCellValue('A1', $dataRs['namaRs'])->mergeCells('A1:J1');
                $this->excel->getActiveSheet()->setCellValue('A2', $dataRs['alamat'])->mergeCells('A2:J2');
                $this->excel->getActiveSheet()->setCellValue('A3', $dataRs['kontak'])->mergeCells('A3:J3');
                $this->excel->getActiveSheet()->setCellValue('A5', 'LAPORAN DATA PEGAWAI')->mergeCells('A5:J5');
                $this->excel->getActiveSheet()->setCellValue('A6', 'Satker : ' . $namaUnit)->mergeCells('A6:J6');
                $this->excel->getActiveSheet()->setCellValue('A7', 'Per Tgl : '.$tgl)->mergeCells('A7:J7');

                $this->excel->getActiveSheet()->setCellValue('A9', 'NAMA PEGAWAI');
                $this->excel->getActiveSheet()->setCellValue('B9', 'NIP PEGAWAI');
                $this->excel->getActiveSheet()->setCellValue('C9', 'NAMA PELATIHAN');
                $this->excel->getActiveSheet()->setCellValue('D9', 'URAIAN PELATIHAN');
                $this->excel->getActiveSheet()->setCellValue('E9', 'TGL AWAL');
                $this->excel->getActiveSheet()->setCellValue('F9', 'TGL AKHIR');
                $this->excel->getActiveSheet()->setCellValue('G9', 'JENIS PELATIHAN');
                $this->excel->getActiveSheet()->setCellValue('H9', 'PENYELENGGARA');
                $this->excel->getActiveSheet()->setCellValue('I9', 'LOKASI');
                $this->excel->getActiveSheet()->setCellValue('J9', 'JML JAM');
                $this->excel->getActiveSheet()->setCellValue('K9', 'SUMBER DATA');
                //$this->excel->getActiveSheet()->setCellValue('K9', 'STATUS VERIF');
                $this->excel->getActiveSheet()->fromArray($arrForExcelPelatihan, NULL, 'A10');
                $this->excel->getActiveSheet()->getStyle('A1:K1')->getFont()->setBold(true);
                $this->excel->getActiveSheet()->getStyle('A9:K9')->getFont()->setBold(true);

                $range = array('A','B','C','D','E','F','G','H','I','J','K');

                foreach($range as $columnID) {
                    $this->excel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                }

                $this->excel->getActiveSheet()->getStyle('A1:K3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                $this->excel->getActiveSheet()->getStyle('A9:K9')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

                
            }

            $this->excel->setActiveSheetIndex(0);

            header('Set-Cookie: fileDownload=true; path=/');
            header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
            header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
            header('Cache-Control: max-age=0'); //no cache
            //$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
            $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel2007');
            $objWriter->save('php://output');
        }
        else {
            $response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
        }

        
    }
    public function testing()
    {
        $x = $this->laporan_data_pegawai_model->getFotoPegawai('15494');
        $imageLob = $x->MPG_FOTO->load();
        header("content-type: image/png");
        echo file_get_contents( imagepng(imagecreatefromstring($imageLob)));

    }
    public function getInstalasi()
    {
        $this->load->model('administrasi/instalasi_model');
        $list_ins = $this->instalasi_model->getAllSatkerTree();
        $arr_kode_ins = array();
        foreach ($list_ins as $key => $value) {
            $arr_kode_ins[] = $value['MSU_KODE'];
        }
        $return = array('data'=>$arr_kode_ins);
        echo json_encode($return);
    }
    public function rekapDataPegawai()
    {
        $kode_inst = $this->input->post('kode_inst');
        $status = $this->input->post('status');
        $tmpname = $this->input->post('tmpname');
        $tmpnamePelatihan = $this->input->post('tmpnamePelatihan');
        $is_data_pegawai = $this->input->post('is_data_pegawai');
        $is_data_pelatihan = $this->input->post('is_data_pelatihan');

        $tgl = date('d-m-Y');

        $exp_tgl = explode('-', $tgl);

        $arrBulan = array(
            '01'=> 'Januari',
            '02'=> 'Februari',
            '03'=> 'Maret',
            '04'=> 'April',
            '05'=> 'Mei',
            '06'=> 'Juni',
            '07'=> 'Juli',
            '08'=> 'Agustus',
            '09'=> 'September',
            '10'=> 'Oktober',
            '11'=> 'November',
            '12'=> 'Desember',
        );

        $tgl_indo = $exp_tgl[0].' '.$arrBulan[$exp_tgl[1]].' '.$exp_tgl[2];

        $_POST['jenis_pilihan'] = 'nyontreng';
        $_POST['satker'] = array($kode_inst);

        $data = $this->loadLaporan('array');

        $arrForExcel = array();
        if($data['data']){
            $data_mpg_kode = array();
            foreach ($data['data'] as $key => $value) {
                if(!empty($value['JURUSAN'])){
                    $PENDIDIKAN = $value['JURUSAN'];
                }
                elseif(!empty($value['PENDIDIKAN'])){
                    $PENDIDIKAN = $value['PENDIDIKAN'];
                }
                else{
                    $PENDIDIKAN = '-';
                }

                $data_mpg_kode[] = $value['MPG_KODE'];
                $barisExcel = array();
                $barisExcel[] = $value['MPG_KODE']?$value['MPG_KODE']:'-';
                $barisExcel[] = $value['JENIS_TENAGA']?$value['JENIS_TENAGA']:'-';
                $barisExcel[] = $value['KELOMPOK_KETENAGAKERJAAN']?$value['KELOMPOK_KETENAGAKERJAAN']:'-';
                $barisExcel[] = $value['TIPE_PEGAWAI_TEXT']?$value['TIPE_PEGAWAI_TEXT']:'-';
                $barisExcel[] = $value['NIP_BARU']?$value['NIP_BARU']:'-';
                $barisExcel[] = $value['NIP_LAMA']?$value['NIP_LAMA']:'-'.' ';
                $barisExcel[] = $value['GELAR_DEPAN']?$value['GELAR_DEPAN']:'-';
                $barisExcel[] = $value['NAMA']?$value['NAMA']:'-';
                $barisExcel[] = $value['GELAR_BELAKANG']?$value['GELAR_BELAKANG']:'-';
                $barisExcel[] = $value['STATUS']?$value['STATUS']:'-';
                $barisExcel[] = $value['ESELON']?$value['ESELON']:'-';
                $barisExcel[] = $value['GOLONGAN']?$value['GOLONGAN']:'-';
                $barisExcel[] = $value['TMT_KP']?$value['TMT_KP']:'-';
                $barisExcel[] = $value['TMT_CPNS']?$value['TMT_CPNS']:'-';
                $barisExcel[] = $value['TMT_PNS']?$value['TMT_PNS']:'-';
                $barisExcel[] = $value['TGL_AWAL_MASUK_RS']?$value['TGL_AWAL_MASUK_RS']:'-';
                $barisExcel[] = $value['TMT_TETAP']?$value['TMT_TETAP']:'-';
                $barisExcel[] = $value['TMT_PINDAH']?$value['TMT_PINDAH']:'-';
                $barisExcel[] = $value['STRATA']?$value['STRATA']:'-';
                $barisExcel[] = $PENDIDIKAN;
                $barisExcel[] = $value['NAMA_JABATAN_SIMKA']?$value['NAMA_JABATAN_SIMKA']:'-';
                $barisExcel[] = $value['NAMA_JABATAN_RS']?$value['NAMA_JABATAN_RS']:'-';
                $barisExcel[] = $value['NAMA_JABATAN_STRUKTURAL']?$value['NAMA_JABATAN_STRUKTURAL']:'-';
                $barisExcel[] = $value['NAMA_JABATAN_FUNGSIONAL']?$value['NAMA_JABATAN_FUNGSIONAL']:'-';
                $barisExcel[] = $value['NAMA_JABATAN_PELAKSANA']?$value['NAMA_JABATAN_PELAKSANA']:'-';
                $barisExcel[] = $value['SATKER']?$value['SATKER']:'-';
                $barisExcel[] = $value['LOKASI']?$value['LOKASI']:'-';
                $barisExcel[] = $value['DIREKTORAT']?$value['DIREKTORAT']:'-';
                $barisExcel[] = $value['NO_KARPEG']?$value['NO_KARPEG']:'-';
                $barisExcel[] = $value['EMAIL']?$value['EMAIL']:'-';
                $barisExcel[] = $value['NOKTP']?$value['NOKTP']:'-'.' ';
                $barisExcel[] = $value['HP']?$value['HP']:'-';
                $barisExcel[] = $value['ALAMAT']?str_replace(array("\r", "\n"), ' ', trim($value['ALAMAT'])):'-';
                $barisExcel[] = $value['TGL_LAHIR']?$value['TGL_LAHIR']:'-';
                $barisExcel[] = $value['TMP_LAHIR']?$value['TMP_LAHIR']:'-';
                $barisExcel[] = $value['AGAMA']?$value['AGAMA']:'-';
                $barisExcel[] = $value['JENIS_KELAMIN']?$value['JENIS_KELAMIN']:'-';
                $barisExcel[] = $value['NO_SK_SPK']?$value['NO_SK_SPK']:'-'.' ';
                $barisExcel[] = $value['TGL_AWAL_SPK']?$value['TGL_AWAL_SPK']:'-';
                $barisExcel[] = $value['TGL_AKHIR_SPK']?$value['TGL_AKHIR_SPK']:'-';
                $barisExcel[] = $value['NOSK_STR']?$value['NOSK_STR']:'-'.' ';
                $barisExcel[] = $value['TGL_AWAL_STR']?$value['TGL_AWAL_STR']:'-';
                $barisExcel[] = $value['TGL_AKHIR_STR']?$value['TGL_AKHIR_STR']:'-';
                $barisExcel[] = $value['NOSK_SIP']?$value['NOSK_SIP']:'-';
                $barisExcel[] = $value['TGL_AWAL_SIP']?$value['TGL_AWAL_SIP']:'-';
                $barisExcel[] = $value['TGL_AKHIR_SIP']?$value['TGL_AKHIR_SIP']:'-';
                $barisExcel[] = $value['STATUS_PERKAWINAN']?$value['STATUS_PERKAWINAN']:'-';
                $barisExcel[] = $value['TGL_MENIKAH']?$value['TGL_MENIKAH']:'-';
                $barisExcel[] = $value['JML_ANAK']?$value['JML_ANAK']:'-';
                $barisExcel[] = $value['SUAMI_OR_ISTRI']?$value['SUAMI_OR_ISTRI']:'-';
                $barisExcel[] = $value['NAMA_SUAMI_ISTRI']?$value['NAMA_SUAMI_ISTRI']:'-';
                $barisExcel[] = $value['TGL_LAHIR_SUAMI_ISTRI']?$value['TGL_LAHIR_SUAMI_ISTRI']:'-';
                $barisExcel[] = $value['PEKERJAAN_SUAMI_ISTRI']?$value['PEKERJAAN_SUAMI_ISTRI']:'-';
                $barisExcel[] = $value['USIA_PEGAWAI']?$value['USIA_PEGAWAI']:'-';
                $barisExcel[] = $value['RANGE_UMUR_PEGAWAI']?$value['RANGE_UMUR_PEGAWAI']:'-';
                $barisExcel[] = $value['HANDKEY']?$value['HANDKEY']:'-';
                $barisExcel[] = $value['GOLDAR_TEXT']?$value['GOLDAR_TEXT']:'-';

                $arrForExcel[] = $barisExcel; 
            }
        }

        if($is_data_pegawai == 'true'){
            if(!($tmpname)){
                $tmpname = 'ldp'.time().'_'.rand(0, 9).'_'.rand(0, 9);
                $header = array(
                    array('LAPORAN DATA PEGAWAI'),
                    array('Per Tgl : '.$tgl_indo),
                    array(''),
                    array('KODE PEGAWAI','JENIS TENAGA (REMUN)','KELOMPOK KETENAGAKERJAAN','TIPE PEGAWAI','NIP BARU','NIP LAMA','GELAR DEPAN','NAMA','GELAR BELAKANG','STATUS','ESELON','GOLONGAN','TMT KP','TMT CPNS','TMT PNS','TMT MASUK RS','TMT_TETAP','TMT_PINDAH','STRATA','PENDIDIKAN','JABATAN SIMKA (KEMENKES)','JABATAN RS','JABATAN STRUKTURAL','JABATAN FUNGSIONAL','JABATAN PELAKSANA',
                    'SATUAN KERJA BARU','LOKASI (SUB)','DIREKTORAT','NO KARPEG','EMAIL','NIK','NO HP','ALAMAT RUMAH','TANGGAL LAHIR','EMPAT LAHIR','AGAMA','JENIS KELAMIN','NO SK SPK','TGL AWAL SPK','TGL AKHIR SPK','NO STR','TGL TERBIT STR','TGL HABIS STR','NO SIP','TGL TERBIT SIP','TGL HABIS SIP','STATUS PERKAWINAN','TGL PERKAWINAN','JML ANAK','ISTRI / SUAMI','NAMA ISTRI / SUAMI','TGL LAHIR ISTRI / SUAMI','PEKERJAAN','USIA PEGAWAI','RENTANG USIA PEGAWAI','HANDKEY', 'GOLDAR')
                    );

                // $outputfile = FCPATH.'tmp_mount'.$this->_DS.'sdm'.$this->_DS.$tmpname.'.csv';
                $outputfile = FCPATH.'tmp_mount'.$this->_DS.$tmpname.'.csv';
                $fp = fopen($outputfile, 'w');
                foreach ($header as $fields) {
                    fputcsv($fp, $fields, ";");
                }
                fclose($fp);
            }
            else{
                // $outputfile = FCPATH.'tmp_mount'.$this->_DS.'sdm'.$this->_DS.$tmpname.'.csv';
                $outputfile = FCPATH.'tmp_mount'.$this->_DS.$tmpname.'.csv';
            }

            $fp = fopen($outputfile, 'a');
            if ($arrForExcel) {
                foreach ($arrForExcel as $fields) {
                    fputcsv($fp, $fields, ";");
                }
            }
            fclose($fp);
        }
        
        if($is_data_pelatihan == 'true'){
            if(!($tmpnamePelatihan)){
                $tmpnamePelatihan = 'PELATIHAN_'.time().'_'.rand(0, 9).'_'.rand(0, 9);
                $header = array(
                    array('LAPORAN PELATIHAN PEGAWAI'),
                    array('Per Tgl : '.$tgl_indo),
                    array(''),
                    array('NAMA PEGAWAI','NIP PEGAWAI','NAMA PELATIHAN','URAIAN PELATIHAN','TGL AWAL','TGL AKHIR','JENIS PELATIHAN','PENYELENGGARA','LOKASI','JML JAM','SUMBER DATA')
                    );

                // $outputfile = FCPATH.'tmp_mount'.$this->_DS.'sdm'.$this->_DS.$tmpnamePelatihan.'.csv';
                $outputfile = FCPATH.'tmp_mount'.$this->_DS.$tmpnamePelatihan.'.csv';
                $fp = fopen($outputfile, 'w');
                foreach ($header as $fields) {
                    fputcsv($fp, $fields, ";");
                }
                fclose($fp);
            }
            else{
                $outputfile = FCPATH.'tmp_mount'.$this->_DS.$tmpnamePelatihan.'.csv';
            }


            $data_pelatihan = array();

            $data_pelatihan = $this->laporan_data_pegawai_model->dataPelatihanByArrMpgKode($data_mpg_kode);  

            //echo '<pre>'; var_dump($data_pelatihan); echo '</pre>'; die();

            $arrForExcelPelatihan = array();
            foreach ($data_pelatihan as $key => $value){
                $barisExcel = array();
                $barisExcel[] = $value['namaPegawai'];
                $barisExcel[] = $value['nipPegawai'];
                $barisExcel[] = $value['namaPelatihan'];
                $barisExcel[] = $value['uraianPelatihan'];
                $barisExcel[] = $value['tglAwalPelatihan'];
                $barisExcel[] = $value['tglAkhirPelatihan'];
                $barisExcel[] = $value['textJenisPelatihan'];
                $barisExcel[] = $value['namaPenyelenggaraPelatihan'];
                $barisExcel[] = $value['lokasiPelatihan'];
                $barisExcel[] = $value['jumlahJamPelatihan'];
                $barisExcel[] = $value['sumberData'];
                $arrForExcelPelatihan[] = $barisExcel;
            } 

            $fp = fopen($outputfile, 'a');
            if ($arrForExcelPelatihan) {
                foreach ($arrForExcelPelatihan as $fields) {
                    fputcsv($fp, $fields, ";");
                }
            }
            fclose($fp);
        }

//echo '<pre>'; var_dump($arrForExcelPelatihan); echo '</pre>'; die();
        $res = array(
                'status' => 1, 
                'msg' => '',
                'tmpname' => $tmpname,
                'fileurl' => base_url('tmp_mount'.$this->_DS.$tmpname.'.csv'),
                'tmpnamePelatihan' => $tmpnamePelatihan,
                'fileurlPelatihan' => base_url('tmp_mount'.$this->_DS.$tmpnamePelatihan.'.csv')
                );

        header('Access-Control-Allow-Origin: *');  
        header('Access-Control-Allow-Methods: GET, PUT, POST, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Content-Range, Content-Disposition, Content-Description, Origin');
        header("Content-Type: application/json; charset=utf-8");
        
        echo json_encode($res);
    }
    public function delete_tmp() {
        $tmpname = $this->input->post('tmpname');
        unlink(FCPATH.'tmp_mount'.$this->_DS.$tmpname);
        header('Content-Type: application/json');
        echo json_encode(array('status'=>1));
    }
}