<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_reward_punishment extends MY_Controller {
    public function __construct(){
        parent::__construct();
        $this->menu['top_menu'] = TRUE;
        $this->load->model('sdm/laporan_reward_punishment_model','model');
        $this->load->model('sdm/trans_penugasan_pegawai_model','trans_penugasan_pegawai_model');
        $this->arrbulan = array('01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember');
    }
    public function pelaporan_punishment(){

        $userId = $this->session->userdata('userid');
        $confidentialUser = $this->trans_penugasan_pegawai_model->getConfidentialUserBySJDPEG_ID('23');
        if(in_array($userId, $confidentialUser)) {
            $data = array();
            $data['arrbulan'] = $this->arrbulan;
            $data['current_bulan'] = date('m');
            $data['hukuman'] = $this->model->load_data_hukuman();
            $this->render('view_laporan_punishment', $data, $this->menu, FALSE);
        }
        else{
            show_error('Anda tidak diperkenankan membuka modul ini. Silahkan hubungi administrator untuk keterangan lebih lanjut.',401,'Ooppss...',$this->menu);
        }
    }

    public function load_data_punishment()
    {
        $response = array("status" => 0, "data" => array());
        if( isset($_POST) )
        {
            $params['jenis_hukuman'] = $_POST['inputJenisHukuman'];
            $params['tahun'] = $_POST['inputTahun'];

            $data = $this->model->load_data_punishment( $params );
            if( $data )
            {
                $item = array();
                foreach( $data as $row )
                {
                    $status = ($row['IS_BATAL'] == 0)? 'Aktif' : 'Batal';
                    $item[] = array(
                        'kode_pegawai' => $row['PESERTA_KODE'],
                        'nip' => $row['PESERTA_NIP'],
                        'nama' => $row['PESERTA_TEXT'],
                        'jabatan' => $row['JABATAN'],
                        'status' => $status,
                        'jenis_pelanggaran' => $row['JENIS_KONSEKUENSI_TEXT'],
                        'rencana_tindak_lanjut' => $row['JENIS_PEMBINAAN_TEXT'],
                        'keterangan' => $row['KETERANGAN']
                    );
                }
                $response = array("status" => 1, "data" => $item);
            }
        }
        echo json_encode($response);
        exit();
    }

    public function cetak_data_excel()
    {
        if( isset($_GET) )
        {
            $params['jenis_hukuman'] = $_GET['inputJenisHukuman'];
            $params['tahun'] = $_GET['inputTahun'];
            $filename = "PELAPORAN_PUNISHMENT.xls";

            $arr = array();
            $dataLaporan = array();
            $count = 0;

            $data = $this->model->load_data_punishment( $params );
            if( $data )
            {
                $i=0;
                foreach( $data as $row )
                {
                    $status = ($row['IS_BATAL'] == 0)? 'Aktif' : 'Batal';
                    $i++;
                    $arr[] = array(
                        'no' => $i,
                        'kode_pegawai' => $row['PESERTA_KODE'],
                        'nip' => $row['PESERTA_NIP'],
                        'nama' => $row['PESERTA_TEXT'],
                        'jabatan' => $row['JABATAN'],
                        'status' => $status,
                        'jenis_pelanggaran' => $row['JENIS_KONSEKUENSI_TEXT'],
                        'rencana_tindak_lanjut' => $row['JENIS_PEMBINAAN_TEXT'],
                        'keterangan' => $row['KETERANGAN']
                    );
                }
            }

            $count = (count($data)+6);

            $header = array(
                'NO',
                "ID PEGAWAI",
                "NIP",
                "NAMA PEGAWAI",
                "JABATAN",
                "STATUS",
                "JENIS PELANGGARAN",
                "RENCANA TINDAK LANJUT",
                "KETERANGAN"
            );

            $alphas = range('A', 'Z');
            $this->load->library('excel');

            $rangeBorder = 'A6:' . 'I' . ($count);
            $styleArray = array(
                'borders' => array(
                    'allborders' => array(
                        'style' => PHPExcel_Style_Border::BORDER_THIN
                    )
                )
            );
            for ($i = 1; $i <= 8; $i++) {
                $koordinatAbjad = $alphas[$i];
                $this->excel->getActiveSheet()->getColumnDimension($koordinatAbjad)->setAutoSize(true);
            }

            $title = 'PELAPORAN PUNISHMENT';

            $this->excel->getActiveSheet()->setCellValue('A1', $title);
            $this->excel->getActiveSheet()->setCellValue('A3', 'Tahun');
            $this->excel->getActiveSheet()->setCellValue('C3', ": ".$params['tahun']);
//            $this->excel->getActiveSheet()->setCellValue('A4', 'Satuan kerja');
//            $this->excel->getActiveSheet()->setCellValue('C4', ": ");

            $this->excel->getActiveSheet()->getStyle('A1:H1')->getFont()->setBold(true);
            //$this->excel->getActiveSheet()->getStyle('A6:H9')->getFont()->setBold(true);
            //$this->excel->getActiveSheet()->getStyle('A6:H9')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArray);
            $this->excel->getActiveSheet()->setTitle( 'PELAPORAN PUNISHMENT');
            $this->excel->getActiveSheet()->fromArray($header, NULL, 'A6');
            $this->excel->getActiveSheet()->fromArray($arr, NULL, 'A7');

            $indx = 7;
            foreach($arr as $el){
                $this->excel->getActiveSheet()->setCellValueExplicit('C'.$indx,$el['nip'],PHPExcel_Cell_DataType::TYPE_STRING);
                $indx++;
            }

            header('Set-Cookie: fileDownload=true; path=/');
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
            $objWriter->save('php://output');
            die;

        }

    }

    public function export_pdf_punishment(){
        $this->load->library('Pdf');
        $this->load->helper(
            array('application_helper', 'sys_helper')
        );
//        $no_order = $this->uri->segment(4);
        $params['jenis_hukuman'] = $_GET['inputJenisHukuman'];
        $params['tahun'] = $_GET['inputTahun'];

        $data['title'] = 'Laporan Punishment';
        $data['tahun'] = $params['tahun'];
        $data['rs'] = $this->model->get_all('MST_RS',true);
        $arr_data = $this->model->load_data_punishment( $params );
        if( $arr_data )
        {
            $item = array();
            $i = 0;
            foreach( $arr_data as $row )
            {
                $status = ($row['IS_BATAL'] == 0)? 'Aktif' : 'Batal';
                $i++;
                $item[] = array(
                    'no' => $i,
                    'kode_pegawai' => $row['PESERTA_KODE'],
                    'nip' => $row['PESERTA_NIP'],
                    'nama' => $row['PESERTA_TEXT'],
                    'jabatan' => $row['JABATAN'],
                    'status' => $status,
                    'jenis_pelanggaran' => $row['JENIS_KONSEKUENSI_TEXT'],
                    'rencana_tindak_lanjut' => $row['JENIS_PEMBINAAN_TEXT'],
                    'keterangan' => $row['KETERANGAN']
                );
            }
            $data['item'] = $item;
        }
        else{
            $data['item'] = array();
        }

        $this->load->view('sdm/pdf/view_laporan_punishment.php', $data);
    }

}

/*
 * End of file laporan_reward_punishment.php
 * Location: /application/modules/sdm/controllers
 */