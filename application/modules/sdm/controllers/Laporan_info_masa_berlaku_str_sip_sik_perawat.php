<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_info_masa_berlaku_str_sip_sik_perawat extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $model = array('menu_model', 'sdm/laporan_info_masa_berlaku_str_dokter_model', 'sdm/trans_penugasan_pegawai_model', 'sdm/laporan_ringkas_kehadiran_model', 'sdm/trans_status_shift_absensi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        // $data[] = $this->previlage;
	    $params = $this->input->post();
	    // $data = $this->trans_penugasan_pegawai_model->dbGetDataMasaAktifStr($params);
	    $data = array();

        $this->render('sdm/view_laporan_info_masa_berlaku_str_perawat', $data, $this->menu, FALSE);
    }

    function loadDataMasaAktifStr() {
	    $response = array(
		'status' => FALSE,
		'data' => array(),
		'numRows' => 0,
		'msg' => 'Parameter yang dikirim tidak valid.'
	    );
	    
		$params = $this->input->post();
		$data = $this->laporan_info_masa_berlaku_str_dokter_model->dbGetDataMasaAktifStr($params);
		// var_dump($data->result_array());
		// exit();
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
        // if (!empty($postData)) {
            // SELECT DATA
            $data = $this->laporan_info_masa_berlaku_str_dokter_model->dbGetDataMasaAktifSip($postData);
            // var_dump($data->result_array());
            // exit();
            if($data->num_rows() > 0) {
                $response['status'] = TRUE;
                $response['data'] = $data->result_array();
                $response['numRows'] = $data->num_rows();
                $response['msg'] = '';
                
            } else {
                $response['msg'] = 'Tidak ditemukan data untuk ditampilkan.';
                
            }

            // $arrData = array();
            // $jumlahData = $data->num_rows();
            // if($jumlahData >0) {
            //     $arrData = $data->result_array();
            // }

            // $retval = array(
            //         'data' => $arrData,
            //         'jumlahData' => $jumlahData,
            // );
            echo json_encode($response);
        // }
    }

    function downloadExcel() {
		$inputs = $this->input->post();
		$data ='';
		$nmaLaporan='';
		if($inputs['tipeLaporan'] == 2){
			$data = $this->laporan_info_masa_berlaku_str_dokter_model->dbGetDataMasaAktifSip($inputs);
			$nmaLaporan='SIP/SIK';
		}else{
			$data = $this->laporan_info_masa_berlaku_str_dokter_model->dbGetDataMasaAktifStr($inputs);
			$nmaLaporan='STR';
		}
		$this->load->library('excel');
		$filename = "Laporan_info_masa_berlaku_STR_SIP_SIK_perawat.xls";

		if($inputs['periodeFilter'] == 'beluminput'){
			$sub_title_excel = 'BELUM INPUT DATA';
		}
		else{
			$sub_title_excel = 'Data '.$inputs['periodeFilter'].' Bulan';
		}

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
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);  //STATUS
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(25);  //SISA MASA<BR>AKTIF (HARI)


		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:H1'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:H2'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:H3'); // mergeCell

		$this->excel->getActiveSheet()->getStyle('A1:H4')->applyFromArray($centerAlign);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN INFO MASA BERLAKU '.$nmaLaporan.' PERAWAT');
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', $sub_title_excel);
		// $this->excel->getActiveSheet()->setCellValueExplicit('A2', $tanggalRegistrasi1 . ' s/d ' . $tanggalRegistrasi2);
		// $this->excel->getActiveSheet()->setCellValueExplicit('A3', 'SDM - LAPORAN INFO MASA BERLAKU '.$nmaLaporan.' PERAWAT');
		$this->excel->getActiveSheet()->setCellValueExplicit('A4', 'NO');
		$this->excel->getActiveSheet()->setCellValueExplicit('B4', 'NIP', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('C4', 'NAMA');
		$this->excel->getActiveSheet()->setCellValueExplicit('D4', 'PROFESI');
		$this->excel->getActiveSheet()->setCellValueExplicit('E4', 'KSM');
		$this->excel->getActiveSheet()->setCellValueExplicit('F4', 'TGL. AWAL', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('G4', 'TGL. AKHIR', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('H4', 'STATUS');
		$this->excel->getActiveSheet()->setCellValueExplicit('I4', 'SISA MASA AKTIF (HARI)');
		$this->excel->getActiveSheet()->getStyle('A4:I4')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A4:I4')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A4:I4')->applyFromArray($headerStyle);
		$this->excel->getActiveSheet()->getStyle('A1:I3')->applyFromArray($headerStyle);

		// var_dump($inputs['tipeLaporan']);
		// exit();
		
		$row = 4;
		// var_dump($data);
		// exit();
		if ($data) {
			$key = 0;
			$no=0;
			foreach ($data->result_array() as $val){
			// while ($val = oci_fetch_assoc($data)) {
			// while ($val = $data->result_array()) {
				$row++;
				$no++;
				$rowBorder = $row + 1;
				// $nip="'".$val['nip'];
				$nip= str_pad($val['nip'], 20, ' ', STR_PAD_BOTH);
				 
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $no);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $nip, PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $val['nama']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $val['spesialis']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $val['smf']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $row, $val['tglAwal'], PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $row, $val['tglAkhir'], PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $row, $val['statusAktif']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $row, $val['sisaMasaAktif'],PHPExcel_Cell_DataType::TYPE_STRING);
				
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':I' . $row)->applyFromArray($styleArray);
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

	public function getFileType($namaFile) {
		$fileType = strtolower(substr(strrchr($namaFile, "."), 1));

		return $fileType;
	}

	public function getMediaType($namaFile) {
		$fileType = $this->getFileType($namaFile);
		if ($fileType == 'gif' || $fileType == 'png' || $fileType == 'jpg' || $fileType == 'jpeg') {
			$mediaType = "image/$fileType";
		} else {
			$mediaType = "application/$fileType";
		}

		return $mediaType;
	}

	function downloadSingleFile() {
		$post = $this->input->post();

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'mainPath' => '',
			'tipeLaporan' => ''
		);

		if (!empty($post['idTrans'])) {

			if($post['tipeLaporan'] == 2) {
				// $data = $this->laporan_info_masa_berlaku_str_dokter_model->dbGetDataMasaAktifSip($post);
				$data = $this->trans_penugasan_pegawai_model->getDataSipDokterByParams($post);
				if($data->num_rows() > 0) {
					$row = $data->row_array();
				}

				$ftpVarName = 'upload_sip_dokter_sdm';
				$tipeLaporan = 'sik_perawat';
			}else{
				// $data = $this->laporan_info_masa_berlaku_str_dokter_model->dbGetDataMasaAktifStr($post);
				$paramsGetStr = array(
					'TSTRP_ID' => $post['idTrans']
				);
				$data = $this->trans_penugasan_pegawai_model->getFileStr($paramsGetStr);
				$row = $data;

				$ftpVarName = 'upload_str';
				$tipeLaporan = 'str_perawat';
			}

			$subfolderNamaDetailJenisNaker = (!empty($post['detailJenisNaker']) && !empty($post['namaDetailJenisNaker']))? $post['namaDetailJenisNaker'] :'';
			$pathSubfolderNamaDetailJenisNaker = !empty($subfolderNamaDetailJenisNaker)? $subfolderNamaDetailJenisNaker . '/' :'';

			if(empty($pathSubfolderNamaDetailJenisNaker)) {
				$pathSubfolderNamaDetailJenisNaker = $row['NAMA_JENIS_NAKER']. '/';
			}

			$getMilliseconds = round(microtime(TRUE) * 1000);
			$mainPath = !empty($post['mainPath'])? $post['mainPath']: FCPATH . "/tmp_mount/{$getMilliseconds}_{$tipeLaporan}";
			$path = "{$mainPath}/{$pathSubfolderNamaDetailJenisNaker}";

			if ($data) {
				if($post['tipeLaporan'] == '2') {
					$namaFile = $row['TSD_FILE'];
				} else if($post['tipeLaporan'] == '1') {
					$namaFile = $row['TSTRP_FILE'];

				} else {
					$namaFile = '';
				}
				if (!is_dir($path)) {
					// dir doesn't exist, make it
					mkdir($path, 0777, true);
				}

				if ($namaFile) {
					$mediaData = @getContentFileServer($ftpVarName, $namaFile, 'base64');
					
					$namaParentUnit = str_replace(array("'", '"', "/"), "", $row['NAMA_PARENT_UNIT']);
					$namaPegawai = str_replace(array("'", '"'), "", $row['NAMA_PEGAWAI']);
					$namaFile = "{$namaParentUnit} - {$namaPegawai} - $namaFile";

					$file = $path . $namaFile;
					

					file_put_contents($file, base64_decode($mediaData));
					$response['status'] = TRUE;
					$response['msg'] = "File berhasil diunduh.";
				} else {
					$response['msg'] = 'Belum ada file yang di<i>upload.<i>';
				}

				$response['mainPath'] = $mainPath;
				$response['tipeLaporan'] = $tipeLaporan;
			} else {
				$response['msg'] = 'Data transaksi tidak ditemukan berdasarkan parameter yang dikirimkan.';
			}
		}

		echo json_encode($response);
	}


}

/*
 * End of file Laporan_info_masa_berlaku_str_sip_sik_dokter.php
 * Location: /application/modules/sdm/controllers
 */