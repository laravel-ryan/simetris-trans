<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_pegawai_mengisi_kontrak_kinerja extends MY_Controller{
	public function __construct() {
		parent::__construct();
        $this->load->helper(array('application_helper'));
		$models = array(
			'sdm/laporan_pegawai_mengisi_kontrak_kinerja_model',
			'sdm/trans_penugasan_pegawai_model'
		);
		$this->load->model($models);
		$this->menu['top_menu'] = TRUE;
		$this->menu['title'] = 'Laporan Pegawai Mengisi Kontrak Kinerja';
		$this->menu['bootstrap3'] = TRUE;
		$this->menu['bootstrap3_simplex'] = TRUE;
	}

    function index(){
        $data['menu'] = $this->menu;
        
        $this->render('sdm/view_laporan_pegawai_mengisi_kontrak_kinerja', $data, $this->menu, FALSE);
    }

    function getDt(){
		$draw = $this->input->post("draw");

        $param['filter_nama'] = $this->input->post("filter_nama");
        $param['filter_satker'] = $this->input->post("filter_satker");
        $param['filter_nip'] = $this->input->post("filter_nip");
        $param['filter_tahun'] = $this->input->post("filter_tahun");

		$param['start'] = $this->input->post("start");
		$param['length'] = $this->input->post("length");

		$response = array(
			"draw"=>$draw,
			"recordsTotal"=>0,
			"recordsFiltered"=>0,
			"data"=>array()
		);

        $data = $this->get('array', $param);
        // echo '<pre>';var_dump($data);echo '</pre>';die();
        if($data){
            unset($param['start']);
            unset($param['length']);
            $data_tanpa_paging = $this->get('array', $param);
            $jumlah_data_tanpa_paging = count($data_tanpa_paging);
            $response['recordsFiltered'] = $jumlah_data_tanpa_paging;
            $response['recordsTotal'] = $jumlah_data_tanpa_paging;

			$response['data'] = $data;
        }
        echo json_encode($response);
    }

    function get($return = 'json', $param = array()){
		$param['filter_nama'] = !empty($param['filter_nama'])?$param['filter_nama']:FALSE;
		$param['filter_satker'] = !empty($param['filter_satker'])?$param['filter_satker']:FALSE;
		$param['filter_nip'] = !empty($param['filter_nip'])?$param['filter_nip']:FALSE;
		$param['filter_tahun'] = !empty($param['filter_tahun'])?$param['filter_tahun']:FALSE;
		$param['start'] = (!empty($param['start'])|| $param['start'] === '0')?$param['start']:FALSE;
		$param['length'] = !empty($param['length'])?$param['length']:FALSE;

        if(!empty($param['filter_satker'])){
            $param['filter_satker'] = implode(',', $param['filter_satker']);
        }

		$data = $this->laporan_pegawai_mengisi_kontrak_kinerja_model->get($param);

		if($return == 'json'){
			if(!empty($data)){
				$response = array(
					'status'=> TRUE,
					'msg'=> '',
					'data'=> $data
				);
			}
			else{
				$response = array(
					'status'=> FALSE,
					'msg'=> 'Data tidak ditemukan.',
					'data'=> $data
				);
			}
			echo json_encode($response);
		}
		elseif($return == 'array'){
			return $data;
		}

	}

	function viewFile($id){
		$where = array('idTransUploadDokumen'=>$id);

		$file_db = $this->trans_penugasan_pegawai_model->getFileUploadDokumenById($where);
		
		if(!empty($file_db)){
				$file = $file_db['TUFP_LOKASI_FILE'].'/'.$file_db['TUFP_NAMA_FILE'];
				$mediaType = $this->getMediaType($file);
				$content = @getContentFileServer('upload_file_pegawai_sdm', $file, 'Content-Type: '. $mediaType);

				if(!$content) {
					echo 'File tidak ditemukan.';
				}
		}
		if(empty($file_db)){
			echo 'Belum ada file';
		}	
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

	function downloadExcel(){
        $param['filter_nama'] = $this->input->post("filter_nama");
		$param['filter_satker'] = $this->input->post("filter_satker");
		$param['filter_nip'] = $this->input->post("filter_nip");
		$param['filter_tahun'] = $this->input->post("filter_tahun");

		if(!empty($param['filter_satker'])){
            $param['filter_satker'] = implode(',', $param['filter_satker']);
        }

        $data = $this->laporan_pegawai_mengisi_kontrak_kinerja_model->get($param);

        $this->load->library('excel');
		$label_tahun = $param['filter_tahun'] != FALSE?"_".$param['filter_tahun']:'';
		$filename = "pegawai_mengisi_kontrak_kinerja".$label_tahun.".xls";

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
				->getStyle('A1:C1')
				->getAlignment()
				->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()
				->getStyle('A1:C1')
				->getAlignment()
				->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);   //NAMA
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);  //NIP
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(45);  //SATKER

        $this->excel->getActiveSheet()->setCellValueExplicit('A1', 'NAMA');
        $this->excel->getActiveSheet()->setCellValueExplicit('B1', 'NIP', PHPExcel_Cell_DataType::TYPE_STRING);
        $this->excel->getActiveSheet()->setCellValueExplicit('C1', 'SATKER');

        $this->excel->getActiveSheet()->getStyle('A1:C1')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A1:C1')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A1:C1')->applyFromArray($headerStyle);

        $row = 1;
		if ($data) {
			$key = 0;
			$no=0;
			foreach ($data as $val){
                $row++;
				$no++;
				$rowBorder = $row + 1;
				// $nip="'".$val['NIP'];
				$nip= str_pad($val['NIP'], 20, ' ', STR_PAD_BOTH);

                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $val['NAMA_LENGKAP']);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $nip);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $val['SATKER_TEXT']);

                $this->excel->getActiveSheet()->getStyle('A' . $row . ':C' . $row)->applyFromArray($styleArray);

                $key++;
            }

            $this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($centerAlign);
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($headerStyle);
			// $this->excel->getActiveSheet()->getStyle('C' . $rowBorder . ':I' . $rowBorder)->applyFromArray($centerAlign);

        }
        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter->save('php://output');
    }
}