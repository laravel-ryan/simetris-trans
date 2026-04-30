<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Monitoring_berkas_verif extends MY_Controller {

	public function __construct() {
		parent::__construct();
        $this->load->helper(array('sdm_helper', 'all_registrasi_helper'));
		$model = array('sdm/monitoring_berkas_verif_model', 'main_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
		$this->render('sdm/view_monitoring_berkas_verif', $data, $this->menu, FALSE);
	}

    public function loadKategoriSipSik() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Parameter yang dikirim tidak valid'
        );
        $inputDokter = array(
            'tipeNakes' => 'dokter',
            'count' => '1'
        );
        $dataDokter = $this->monitoring_berkas_verif_model->loadDataSipSik($inputDokter);
        $response['data'][0]['berkas'] = 'sipsik';
        $response['data'][0]['kategori'] = 'dokter';
        $response['data'][0]['kategoriText'] = 'Dokter';
        $response['data'][0]['jumlah'] = $dataDokter->row()->JUMLAH;
        $response['data'][0]['order'] = '3';
        $inputPerawat = array(
            'tipeNakes' => 'perawat',
            'count' => '1'
        );
        $dataPerawat = $this->monitoring_berkas_verif_model->loadDataSipSik($inputPerawat);
        $response['data'][1]['berkas'] = 'sipsik';
        $response['data'][1]['kategori'] = 'perawat';
        $response['data'][1]['kategoriText'] = 'Perawat';
        $response['data'][1]['jumlah'] = $dataPerawat->row()->JUMLAH;
        $response['data'][1]['order'] = '2';
        $inputNakesLain = array(
            'tipeNakes' => 'nakesLain',
            'count' => '1'
        );
        $dataNakesLain = $this->monitoring_berkas_verif_model->loadDataSipSik($inputNakesLain);
        $response['data'][2]['berkas'] = 'sipsik';
        $response['data'][2]['kategori'] = 'nakesLain';
        $response['data'][2]['kategoriText'] = 'Nakes Lain';
        $response['data'][2]['jumlah'] = $dataNakesLain->row()->JUMLAH;
        $response['data'][2]['order'] = '1';
        $response['status'] = TRUE;
        $response['msg'] = '';
        echo json_encode($response);
    }

    public function loadDataSipSik() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Parameter yang dikirim tidak valid'
        );
        $post = $this->input->post();
        if (!empty($post['tipeNakes'])) {
            $input = array(
                'tipeNakes' => $post['tipeNakes'],
                'count' => '0'
            );
            $data = $this->monitoring_berkas_verif_model->loadDataSipSik($input);
            $response['data'] = $data->result_array();
            if ($data->num_rows() > 0) {
                $response['msg'] = '';
            } else {
                $response['msg'] = 'Tidak ditemukan data';
            }
        }
        $response['status'] = TRUE;
        echo json_encode($response);
    }

    public function loadKategoriStr() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Parameter yang dikirim tidak valid'
        );
        $inputDokter = array(
            'tipeNakes' => 'dokter',
            'count' => '1'
        );
        $dataDokter = $this->monitoring_berkas_verif_model->loadDataStr($inputDokter);
        $response['data'][0]['berkas'] = 'str';
        $response['data'][0]['kategori'] = 'dokter';
        $response['data'][0]['kategoriText'] = 'Dokter';
        $response['data'][0]['jumlah'] = $dataDokter->row()->JUMLAH;
        $response['data'][0]['order'] = '3';
        $inputPerawat = array(
            'tipeNakes' => 'perawat',
            'count' => '1'
        );
        $dataPerawat = $this->monitoring_berkas_verif_model->loadDataStr($inputPerawat);
        $response['data'][1]['berkas'] = 'str';
        $response['data'][1]['kategori'] = 'perawat';
        $response['data'][1]['kategoriText'] = 'Perawat';
        $response['data'][1]['jumlah'] = $dataPerawat->row()->JUMLAH;
        $response['data'][1]['order'] = '2';
        $inputNakesLain = array(
            'tipeNakes' => 'nakesLain',
            'count' => '1'
        );
        $dataNakesLain = $this->monitoring_berkas_verif_model->loadDataStr($inputNakesLain);
        $response['data'][2]['berkas'] = 'str';
        $response['data'][2]['kategori'] = 'nakesLain';
        $response['data'][2]['kategoriText'] = 'Nakes Lain';
        $response['data'][2]['jumlah'] = $dataNakesLain->row()->JUMLAH;
        $response['data'][2]['order'] = '1';
        $response['status'] = TRUE;
        $response['msg'] = '';
        echo json_encode($response);
    }

    public function loadDataStr() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Parameter yang dikirim tidak valid'
        );
        $post = $this->input->post();
        if (!empty($post['tipeNakes'])) {
            $input = array(
                'tipeNakes' => $post['tipeNakes'],
                'count' => '0'
            );
            $data = $this->monitoring_berkas_verif_model->loadDataStr($input);
            $response['data'] = $data->result_array();
            if ($data->num_rows() > 0) {
                $response['msg'] = '';
            } else {
                $response['msg'] = 'Tidak ditemukan data';
            }
        }
        $response['status'] = TRUE;
        echo json_encode($response);
    }

    public function loadKategoriDataPendidikan() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Parameter yang dikirim tidak valid'
        );
        $jenjangPendidikan = $this->monitoring_berkas_verif_model->loadJenjangPendidikan();
        $data = array();
        foreach ($jenjangPendidikan->result() as $i=>$row) {
            $data[$i]['berkas'] = 'pendidikan';
            $data[$i]['kategori'] = $row->rpeKode;
            $data[$i]['kategoriText'] = $row->rpeText;
            $data[$i]['order'] = $row->rpeTingkat;
            $input = array(
                'rpeKode' => $row->rpeKode,
                'count' => '1'
            );
            $jumlah = $this->monitoring_berkas_verif_model->loadDataPendidikan($input);
            $data[$i]['jumlah'] = $jumlah->row()->JUMLAH;
        }
        $response['data'] = $data;
        $response['status'] = TRUE;
        $response['msg'] = '';
        echo json_encode($response);
    }

    public function loadDataPendidikan() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Parameter yang dikirim tidak valid'
        );
        $post = $this->input->post();
        if ($post['rpeKode'] != '') {
            $input = array(
                'rpeKode' => $post['rpeKode'],
                'count' => '0'
            );
            $data = $this->monitoring_berkas_verif_model->loadDataPendidikan($input);
            $response['data'] = $data->result_array();
            if ($data->num_rows() > 0) {
                $response['msg'] = '';
            } else {
                $response['msg'] = 'Tidak ditemukan data';
            }
        }
        $response['status'] = TRUE;
        echo json_encode($response);
    }

    public function exportExcel() {
        $input = $this->input->get();
        if($input['jenisBerkas'] == 'sipsik') {
            $this->exportExcelSipSik($input['kategoriBerkas']);
        } else if ($input['jenisBerkas'] == 'str') {
            $this->exportExcelStr($input['kategoriBerkas']);
        } else if ($input['jenisBerkas'] == 'pendidikan') {
            $this->exportExcelPendidikan($input['kategoriBerkas']);
        }
    }

    public function exportExcelSipSik($kategoriBerkas){
        $this->load->library('excel');
        $styleArrayBorder = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        $styleArrayAlignment = array(
            'alignment' => array(
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT
            )
        );
        $styleArrayAlignmentCenter = array(
            'alignment' => array(
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
            )
        );

        $header = array(
            'NO',
            'NIP',
            'NAMA',
            'SPESIALIS',
            'KSM',
            'TANGGAL AKHIR'
        );

        $filename = "Monitoring_Berkas_Verif_SIP-SIK.xls";

        $this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);

        $this->excel->getActiveSheet()->fromArray($header, NULL, 'A3');
        $this->excel->getActiveSheet()->getStyle('A3:F3')->getFont()->setBold(true);

        $input = array(
            'tipeNakes' => $kategoriBerkas,
            'count' => '0'
        );
        $data = $this->monitoring_berkas_verif_model->loadDataSipSik($input);
        $baris = 3;
        if($data->num_rows() > 0){
            $key = 0;
            foreach($data->result() as $i => $row){
                $baris++;
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $baris, $key + 1);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $baris, ' '.$row->nip, PHPExcel_Cell_DataType::TYPE_STRING);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $baris, $row->namaLengkap);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $baris, $row->spesialisText);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $baris, $row->smfText);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $baris, $row->tglAkhir);
                $key++;
            }
        }

        $rangeHeader = 'A3:F3';
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayAlignmentCenter);
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayBorder);
        $rangeData = 'A4:' . 'F' . ($baris);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayBorder);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A1', 'MONITORING BERKAS VERIF SIP / SIK');
        $this->excel->setActiveSheetIndex(0)->mergeCells('A1:F1');
        $this->excel->getActiveSheet()->getStyle('A1:F1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1:F1')->applyFromArray($styleArrayAlignmentCenter);

        $this->excel->getActiveSheet()->setCellValue('A' . ($baris+2), 'tanggal download: ' . Date("d-m-Y H:i:s"));
        $this->excel->setActiveSheetIndex(0)->mergeCells('A'.($baris+2).':C'.($baris+2));
        $this->excel->getActiveSheet()->setCellValue('A' . ($baris+3), 'petugas: ' . $this->session->userdata('fullname'));
        $this->excel->setActiveSheetIndex(0)->mergeCells('A'.($baris+3).':C'.($baris+3));

        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter->save('php://output');
        exit;
    }

    public function exportExcelStr($kategoriBerkas){
        $this->load->library('excel');
        $styleArrayBorder = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        $styleArrayAlignment = array(
            'alignment' => array(
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT
            )
        );
        $styleArrayAlignmentCenter = array(
            'alignment' => array(
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
            )
        );

        $header = array(
            'NO',
            'NIP',
            'NAMA',
            'SPESIALIS',
            'KSM',
            'TANGGAL AKHIR'
        );

        $filename = "Monitoring_Berkas_Verif_STR.xls";

        $this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);

        $this->excel->getActiveSheet()->fromArray($header, NULL, 'A3');
        $this->excel->getActiveSheet()->getStyle('A3:F3')->getFont()->setBold(true);

        $input = array(
            'tipeNakes' => $kategoriBerkas,
            'count' => '0'
        );
        $data = $this->monitoring_berkas_verif_model->loadDataStr($input);
        $baris = 3;
        if($data->num_rows() > 0){
            $key = 0;
            foreach($data->result() as $i => $row){
                $baris++;
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $baris, $key + 1);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $baris, ' '.$row->nip, PHPExcel_Cell_DataType::TYPE_STRING);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $baris, $row->namaLengkap);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $baris, $row->profesiSpesialis);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $baris, $row->ksm);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $baris, $row->tglAkhir);
                $key++;
            }
        }

        $rangeHeader = 'A3:F3';
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayAlignmentCenter);
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayBorder);
        $rangeData = 'A4:' . 'F' . ($baris);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayBorder);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A1', 'MONITORING BERKAS VERIF STR');
        $this->excel->setActiveSheetIndex(0)->mergeCells('A1:F1');
        $this->excel->getActiveSheet()->getStyle('A1:F1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1:F1')->applyFromArray($styleArrayAlignmentCenter);

        $this->excel->getActiveSheet()->setCellValue('A' . ($baris+2), 'tanggal download: ' . Date("d-m-Y H:i:s"));
        $this->excel->setActiveSheetIndex(0)->mergeCells('A'.($baris+2).':C'.($baris+2));
        $this->excel->getActiveSheet()->setCellValue('A' . ($baris+3), 'petugas: ' . $this->session->userdata('fullname'));
        $this->excel->setActiveSheetIndex(0)->mergeCells('A'.($baris+3).':C'.($baris+3));

        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter->save('php://output');
        exit;
    }

    public function exportExcelPendidikan($kategoriBerkas){
        $this->load->library('excel');
        $styleArrayBorder = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        $styleArrayAlignment = array(
            'alignment' => array(
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT
            )
        );
        $styleArrayAlignmentCenter = array(
            'alignment' => array(
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
            )
        );

        $header = array(
            'NO',
            'NIP',
            'NAMA',
            'JENJANG PENDIDIKAN',
            'TEMPAT PENDIDIKAN',
            'TANGGAL SELESAI',
            'NO. IJAZAH',
            'TANGGAL IJAZAH',
            'STATUS LULUS'
        );

        $filename = "Monitoring_Berkas_Verif_Pendidikan.xls";

        $this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);

        $this->excel->getActiveSheet()->fromArray($header, NULL, 'A3');
        $this->excel->getActiveSheet()->getStyle('A3:I3')->getFont()->setBold(true);

        $input = array(
            'rpeKode' => $kategoriBerkas,
            'count' => '0'
        );
        $data = $this->monitoring_berkas_verif_model->loadDataPendidikan($input);
        $baris = 3;
        if($data->num_rows() > 0){
            $key = 0;
            foreach($data->result() as $i => $row){
                $baris++;
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $baris, $key + 1);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $baris, ' '.$row->nip, PHPExcel_Cell_DataType::TYPE_STRING);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $baris, $row->nama);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $baris, $row->jenjangPendidikanText);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $baris, $row->tempatPendidikanText);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $baris, $row->tglSelesai);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $baris, $row->noIjazah);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $baris, $row->tglIjazah);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $baris, $row->isLulusText);
                $key++;
            }
        }

        $rangeHeader = 'A3:I3';
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayAlignmentCenter);
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayBorder);
        $rangeData = 'A4:' . 'I' . ($baris);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayBorder);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A1', 'MONITORING BERKAS VERIF PENDIDIKAN');
        $this->excel->setActiveSheetIndex(0)->mergeCells('A1:I1');
        $this->excel->getActiveSheet()->getStyle('A1:I1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1:I1')->applyFromArray($styleArrayAlignmentCenter);

        $this->excel->getActiveSheet()->setCellValue('A' . ($baris+2), 'tanggal download: ' . Date("d-m-Y H:i:s"));
        $this->excel->setActiveSheetIndex(0)->mergeCells('A'.($baris+2).':C'.($baris+2));
        $this->excel->getActiveSheet()->setCellValue('A' . ($baris+3), 'petugas: ' . $this->session->userdata('fullname'));
        $this->excel->setActiveSheetIndex(0)->mergeCells('A'.($baris+3).':C'.($baris+3));

        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter->save('php://output');
        exit;
    }
}

/*
 * Patrick
 * End of file monitoring_berkas_verif.php
 * Location: /application/modules/sdm/controllers
 */