<?php
 
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

	class laporan_info_masa_berlaku_spk_spkk extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $model = array('menu_model', 'sdm/laporan_info_masa_berlaku_spk_spkk_model', 'sdm/trans_penugasan_pegawai_model', 'sdm/laporan_ringkas_kehadiran_model', 'sdm/trans_status_shift_absensi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
	    $params = $this->input->post();
	    $data = array();

        $this->render('sdm/view_laporan_info_masa_berlaku_spk_spkk', $data, $this->menu, FALSE);
    }

    function loadDataMasaAktifSpk() {
	    $response = array(
		'status' => FALSE,
		'data' => array(),
		'numRows' => 0,
		'msg' => 'Parameter yang dikirim tidak valid.'
	    );
	    
		$params = $this->input->post();
		$data = $this->laporan_info_masa_berlaku_spk_spkk_model->dbGetDataMasaAktifSpk($params);
	    if($data->num_rows() > 0) {
			$response['status'] = TRUE;
			$response['data'] = $data->result_array();
			$response['numRows'] = $data->num_rows();
			$response['msg'] = '';
	    } else {
			$response['msg'] = 'Tidak ditemukan data untuk ditampilkan.';
	    }
	    echo json_encode($response);
    }
    
    function loadDataMasaAktifsip() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'numRows' => 0,
            'msg' => 'Parameter yang dikirim tidak valid.'
            );

        $postData = $this->input->post();
		$data = $this->laporan_info_masa_berlaku_str_dokter_model->dbGetDataMasaAktifSip($postData);

		if($data->num_rows() > 0) {
			$response['status'] = TRUE;
			$response['data'] = $data->result_array();
			$response['numRows'] = $data->num_rows();
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data untuk ditampilkan.';
			
		}
		echo json_encode($response);
    }

    function downloadExcel0() {
		$inputs = $this->input->post();
		$data ='';
		$nmaLaporan='';

		$data = $this->laporan_info_masa_berlaku_spk_spkk_model->dbGetDataMasaAktifSpk($inputs);
		$this->load->library('excel');
		$filename = "Laporan_info_masa_berlaku_SPK_SPKK ".$inputs['pilihanIjinSSK'].".xlsx";

		$styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$centerAlign = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			)
		);

		$headerStyle = array(
			'font' => array(
				'bold' => true,
				'size' => 11
			)
		);

		$this->excel->getActiveSheet()
				->getStyle('A4:H4')
				->getAlignment()
				->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$this->excel->getActiveSheet()
				->getStyle('A4:H4')
				->getAlignment()
				->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);   //NO
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);  //NIP
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(45);  //NAMA
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(30);  //PROFESI
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);  //KSM
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);  //TGL. AWAL
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);  //TGL. AKHIR
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);  //STATUS  AKTIF DATA
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);  //STATUS
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(25);  //SISA MASA<BR>AKTIF (HARI)
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(25);  //NO REKOMENDASI
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);  //TGL REKOMENDASI


		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:L1'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:L2'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:L3'); // mergeCell

		$this->excel->getActiveSheet()->getStyle('A1:L4')->applyFromArray($centerAlign);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN INFO MASA BERLAKU SPK/SPKK '.$inputs['pilihanIjinSSK']);
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', 'Data '.$inputs['periodeFilter'].' Bulan');
		// $this->excel->getActiveSheet()->setCellValueExplicit('A2', $tanggalRegistrasi1 . ' s/d ' . $tanggalRegistrasi2);
		// $this->excel->getActiveSheet()->setCellValueExplicit('A3', 'SDM - LAPORAN INFO MASA BERLAKU '.$nmaLaporan.' DOKTER');
		$this->excel->getActiveSheet()->setCellValueExplicit('A4', 'NO');
		$this->excel->getActiveSheet()->setCellValueExplicit('B4', 'NIP', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('C4', 'NAMA');
		$this->excel->getActiveSheet()->setCellValueExplicit('D4', 'PROFESI');
		$this->excel->getActiveSheet()->setCellValueExplicit('E4', 'KSM');
		$this->excel->getActiveSheet()->setCellValueExplicit('F4', 'TGL. AWAL', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('G4', 'TGL. AKHIR', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('H4', 'STATUS DATA');
		$this->excel->getActiveSheet()->setCellValueExplicit('I4', 'STATUS');
		$this->excel->getActiveSheet()->setCellValueExplicit('J4', 'SISA MASA AKTIF (HARI)');
		$this->excel->getActiveSheet()->setCellValueExplicit('K4', 'NO. REKOMENDASI');
		$this->excel->getActiveSheet()->setCellValueExplicit('L4', 'TGL. REKOMENDASI');
		$this->excel->getActiveSheet()->getStyle('A4:L4')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A4:L4')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A4:L4')->applyFromArray($headerStyle);
		$this->excel->getActiveSheet()->getStyle('A1:L3')->applyFromArray($headerStyle);

		$row = 4;

		if ($data) {
			$key = 0;
			$no=0;
			foreach ($data->result_array() as $val){
				$this->excel->getActiveSheet()->getStyle('B' . $row)->getNumberFormat()->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_TEXT );
				$this->excel->getActiveSheet()->getStyle('B' . $row)->getAlignment()->setWrapText(true);
				
				$row++;
				$no++;
				$rowBorder = $row + 1;
				// $nip= str_pad($val['nip'], 20, ' ', STR_PAD_BOTH);
				 
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $no);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $val['nip']." ", PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $val['nama']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $val['spesialis']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $val['smf']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $row, $val['tglAwal'], PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $row, $val['tglAkhir'], PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $row, $val['statusAktifData']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $row, $val['statusAktif']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $row, $val['sisaMasaAktif'],PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $row, $val['noRekomendasi'],PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $row, $val['tglRekomendasi'],PHPExcel_Cell_DataType::TYPE_STRING);
				
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':L' . $row)->applyFromArray($styleArray);
				$this->excel->getActiveSheet()->getStyle('A' . $row)->applyFromArray($centerAlign);
				$this->excel->getActiveSheet()->getStyle('F' . $row . ':G' . $row)->applyFromArray($centerAlign);

				$key++;
			}
			$addOnRow1 = $rowBorder + 1;
			$addOnRow2 = $rowBorder + 2;
			// // $this->excel->setActiveSheetIndex(0)->mergeCells('A' . $rowBorder . ':I' . $rowBorder); // mergeCell 
			// // $this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':I' . $rowBorder)->applyFromArray($styleArray);
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow1, 'Tanggal Download: ' . Date("d-m-Y h:m:s"));
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow2, 'Petugas: ' . $this->session->userdata('fullname'));
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($centerAlign);
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($headerStyle);
			$this->excel->getActiveSheet()->getStyle('C' . $rowBorder . ':H' . $rowBorder)->applyFromArray($centerAlign);
		}

		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
		header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
	}

	public function load_header(){
        $header = array(
            'NO.',
            'NIP',
            'NAMA',
            'PROFESI',
            'KSM',
            'TGL. AWAL',
            'TGL. AKHIR',
            'STATUS DATA',
			'STATUS',
			'SISA MASA AKTIF (HARI)',
			'NO. REKOMENDASI',
			'TGL. REKOMENDASI',
            );
        return $header;
    }

	public function downloadExcel(){
		$inputs = $this->input->post();
		$data ='';
		$nmaLaporan='';

        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );

		$data = $this->laporan_info_masa_berlaku_spk_spkk_model->dbGetDataMasaAktifSpk($inputs);

        if($data->num_rows() > 0){
            $result = $data->result();
            foreach ($result as $key => $row) {
                $response['data'][] = array(
                    ($key+1),
					' '.$row->nip.' ',
                    $row->nama,
                    $row->spesialis,
                    $row->smf,
                    $row->tglAwal,
                    $row->tglAkhir,
                    $row->statusAktifData,
                    $row->statusAktif,
                    $row->sisaMasaAktif,
                    $row->noRekomendasi,
                    $row->tglRekomendasi,
                );
            }
        }
        else {
            $response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
        }

        $addition_tittle = $inputs['pilihanIjinSSK'];
        if($inputs['periodeFilter'] == 'beluminput'){
        	$addition_tittle = 'BELUM_INPUT_DATA';
        }

        $response['header'] = $this->load_header();
		$response['header0'] =  array('');
        $response['header1'] =  array('','Tanggal Download: '.Date("d-m-Y h:m:s"));
		$response['header2'] =  array('','Petugas: '.$this->session->userdata('fullname'));

        array_unshift($response['data'], $response['header']);
		array_push($response['data'], $response['header0']);
		array_push($response['data'], $response['header1']);
		array_push($response['data'], $response['header2']);

        $fileName = "Laporan_info_masa_berlaku_SPK_SPKK_".$addition_tittle;
        $this->load->library('xlsx');

        $objWriter = new XLSXWriter();
        $objWriter->writeSheet($response['data'], "Sheet1", array());
        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
        header('Content-Disposition: attachment;filename="' . $fileName . '.xlsx"');
        header('Cache-Control: max-age=0'); //no cache
        echo $objWriter->writeToString();
        return TRUE;

    }

}

/*
 * End of file laporan_info_masa_berlaku_spk_spkk.php
 * Location: /application/modules/sdm/controllers
 */