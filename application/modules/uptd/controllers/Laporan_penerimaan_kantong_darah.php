<?php
/*
 * Wendy
 * 06-05-2021
 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_penerimaan_kantong_darah extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi'));
		$this->load->helper(array('uptd_helper'));
		$this->load->helper('pelayanan_irj_helper', 'menu_helper');
		$this->load->library('form_validation');
		$model = array('menu_model', 'uptd/laporan_penerimaan_kantong_darah_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index(){
		$this->data['pegawai_penerima'] = $this->laporan_penerimaan_kantong_darah_model->getPegawaiPenerima();
		$this->menu['active'] = 3;
		$this->render('uptd/view_laporan_penerimaan_kantong_darah', '', $this->menu);
	}

	public function cariKantongDarah(){
		if($this->input->post()){
			$postdata = $this->input->post();
			$dbResult = $this->laporan_penerimaan_kantong_darah_model->getKantongTerima($postdata);
			$response = array();
			if($dbResult->num_rows() > 0){
				foreach($dbResult->result() as $i => $row){
					$row->NO = ($i+1);
					$response[] = $row;
				}
			}
			echo json_encode($response);
			exit;
		}
	}

	function cariLaporan(){
		$data_array = array();
		$inputs = $this->input->post();
		$data = $this->laporan_penerimaan_kantong_darah_model->getKantongTerima($inputs);
		if ($data && $data->num_rows() > 0) {
			foreach ($data->result_array() as $val) {
				$data_array[] = array(
					'noKartu' => isset($val['mpd_no_kartu']) ? $val['mpd_no_kartu'] : '',
					'tgl_registrasi' => isset($val['tgl_reg']) ? $val['tgl_reg'] : '',
					'namaPendonor' => isset($val['mpd_nama_pendonor']) ? $val['mpd_nama_pendonor'] : '',
					'gender' => isset($val['mpd_gender']) ? $val['mpd_gender'] : '',
					'golonganDarah' => isset($val['goldar']) ? $val['goldar'] : '',
					'tglLahir' => isset($val['tgl_lahir']) ? $val['tgl_lahir'] : '',
					'umur' => isset($val['usia']) ? $val['usia'] : '',
					'alamat' => isset($val['alamat']) ? $val['alamat'] : '',
					'noTlp' => isset($val['mpd_notelp']) ? $val['mpd_notelp'] : '',
					'hb' => isset($val['hb']) ? $val['hb'] : '',
					'status_kantong' => isset($val['status_kantong']) ? $val['status_kantong'] : '',
					'ket_status_kantong' => isset($val['ket_status_kantong']) ? $val['ket_status_kantong'] : '',
					'bb' => isset($val['bb']) ? $val['bb'] : '',
					'status_donor' => isset($val['status_donor']) ? $val['status_donor'] : '',
					'status_terima' => isset($val['status_terima']) ? $val['status_terima'] : '',
					'ket_status_terima' => isset($val['ket_status_terima']) ? $val['ket_status_terima'] : '',
				);
			}
		}
		$allArray = array(
			'detail_data' => $data_array,
		);
		echo json_encode($allArray);
	}

	public function exportExcel() {
		$postdata = $this->input->post();
		$datakantong = $this->laporan_penerimaan_kantong_darah_model->getKantongTerima($postdata);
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
            	'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
            )
        );
        $header = array(
        	'NO.',
        	'NO. REGISTRASI PENERIMAAN',
        	'TANGGAL TERIMA',
        	'JAM',
        	'NO. BARCODE',
        	'NO. KANTONG',
        	'GOLONGAN DARAH',
        	'JENIS KOMPONEN DARAH',
        	'JENIS KANTONG',
        	'VOLUME DARAH',
        	'KONDISI KANTONG',
        	'SUHU KANTONG',
        	'PETUGAS PENERIMA'
        );

        $arr = array();
        $tanggal = '';
        if ($datakantong) {
        	$i = 1;
        	$x = 0;
        	$xx = $datakantong->result_array();
        	foreach($datakantong->result() as $row) {
        		$arr[$x] = array(
        			'NO' => $i,
        			'NO_REG_PENERIMAAN' => " ".$row->NO_REG_PENERIMAAN,
        			'TGL_PENERIMAAN_TGL' => $row->TGL_PENERIMAAN_TGL,
        			'TGL_PENERIMAAN_JAM' => $row->TGL_PENERIMAAN_JAM,
        			'NO_BARCODE' => $row->NO_BARCODE,
        			'NO_KANTONG' => $row->NO_KANTONG,
        			'GOLONGAN_DARAH_RHESUS' => $row->GOLONGAN_DARAH_RHESUS,
        			'JENIS_KOMPONEN' => $row->JENIS_KOMPONEN,
        			'JENIS_KANTONG' => $row->JENIS_KANTONG,
        			'VOLUME_DARAH' => $row->VOLUME_DARAH,
        			'KONDISI_KEMASAN_TERIMA' => $row->KONDISI_KEMASAN_TERIMA,
        			'SUHU_KEMASAN_TERIMA' => $row->SUHU_KEMASAN_TERIMA,
        			'NAMA_PEGAWAI_PENERIMA' => $row->NAMA_PEGAWAI_PENERIMA
        		);
        		$tanggal = $row->tanggalTerima;
        		$x++;
        		$i++;
        	}
        }
        $filename = "Laporan_Penerimaan_Labu_Darah_".$tanggal.".xls";
    	$this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);

    	$this->excel->getActiveSheet()->fromArray($header, NULL, 'A3');
       	$this->excel->getActiveSheet()->getStyle('A3:M3')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->fromArray($arr, NULL, 'A4');

    	$rangeBorder = 'A3:' . 'M' . ($x+3);
        $this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArrayBorder);
    	$rangeBorder2 = 'A4:' . 'L' . ($x+3);
        $this->excel->getActiveSheet()->getStyle($rangeBorder2)->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A1', 'LAPORAN PENERIMAAN LABU DARAH ' . $tanggal);
        $this->excel->setActiveSheetIndex(0)->mergeCells('A1:M1');
       	$this->excel->getActiveSheet()->getStyle('A1:M1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1:M1')->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A'.($x+5), 'tanggal download: ' . Date("d-m-Y h:m:s"));
        $this->excel->setActiveSheetIndex(0)->mergeCells('A'.($x+5).':C'.($x+5));
        $this->excel->getActiveSheet()->setCellValue('A'.($x+6), 'petugas download: ' . $this->session->userdata('fullname'));
        $this->excel->setActiveSheetIndex(0)->mergeCells('A'.($x+6).':C'.($x+6));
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
 * end of file laporan_penerimaan_labu_darah.php
 * location: /application/modules/uptd/controllers/
 */