<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Monitoring_labu_dimusnahkan extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi', 'pelayanan_irj', 'uptd'));
		$model = array('uptd/monitoring_labu_dimusnahkan_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}
	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
		$this->render('uptd/view_monitoring_labu_dimusnahkan', $data, $this->menu, FALSE);
	}
	public function load_labu() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid',
			'draw' => intval($post['draw']),
			'recordsTotal' => 0,
			'recordsFiltered' => 0,
		);
		if ((!empty($post['cbCariTglLabuMusnah']) && !empty($post['tglAwal']) && !empty($post['tglAkhir'])) OR !empty($post['cbCariTglHariIni']) OR (!empty($post['cbCariKomponenDarah']) && !empty($post['selectCariKomponenDarah'])) OR (!empty($post['cbCariNoKantong']) && !empty($post['inputCariNoKantong'])) OR (!empty($post['cbCariNoBarcode']) && !empty($post['inputCariNoBarcode'])) OR !empty($post['cbCariGagalAftap']) OR !empty($post['cbCariGagalPengolahan']) OR !empty($post['cbCariRejectProductRelease']) OR !empty($post['cbCariMusnahPenyimpanan'])) {
			$data = $this->monitoring_labu_dimusnahkan_model->load_data($post);
			if ($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
				$response['status'] = TRUE;
				$response['msg'] = '';
				unset($post['start']);
				unset($post['length']);
				$post = array_merge($post, array('sql_count' => TRUE));
				$data = $this->monitoring_labu_dimusnahkan_model->load_data($post);
				$response['recordsTotal'] = $data->row()->total_rows;
				$response['recordsFiltered'] = $data->row()->total_rows;
			} else {
				$response['msg'] = 'Tidak ditemukan data untuk ditampilkan.';
			}
		}
		echo json_encode($response);
	}
	public function export_excel() {
		$input = $this->input->get();
		if ((!empty($input['cbCariTglLabuMusnah']) && !empty($input['tglAwal']) && !empty($input['tglAkhir'])) OR !empty($input['cbCariTglHariIni']) OR (!empty($input['cbCariKomponenDarah']) && !empty($input['selectCariKomponenDarah'])) OR (!empty($input['cbCariNoKantong']) && !empty($input['inputCariNoKantong'])) OR (!empty($input['cbCariNoBarcode']) && !empty($input['inputCariNoBarcode'])) OR !empty($input['cbCariGagalAftap']) OR !empty($input['cbCariGagalPengolahan']) OR !empty($input['cbCariRejectProductRelease']) OR !empty($input['cbCariMusnahPenyimpanan'])) {
			unset($input['start']);
			unset($input['length']);
			$data = $this->monitoring_labu_dimusnahkan_model->load_data($input);
		}
		$this->load->library('excel');
		$style_array_border = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);
		$style_array_alignment = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
			)
		);
		$header = array(
			'NO.',
			'NO. BARCODE',
			'NO. KANTONG DARAH',
			'GOLONGAN DARAH',
			'JENIS DARAH',
			'TANGGAL AFTAP',
			'KETERANGAN',
			'TANGGAL DIMUSNAHKAN',
			'ALASAN',
			'PETUGAS'
		);
		$arr = array();
		if ($data) {
			$i = 1;
			$x = 0;
			foreach($data->result() as $row) {
				$arr[$x] = array(
					'no' => $i,
					'no_barcode' => $row->no_barcode,
					'no_kantong' => $row->no_kantong,
					'gol_darah' => $row->gol_darah,
					'jenis_darah' => $row->jenis_darah_str,
					'tgl_aftap' => $row->tgl_aftap,
					'keterangan' => $row->keterangan,
					'tgl_musnah_str' => $row->tgl_musnah_str,
					'alasan' => $row->alasan,
					'petugas_nama' => $row->petugas_nama
				);
				$x++;
				$i++;
			}
		}
		$filename = 'Daftar_Labu_Darah_Dimusnahkan.xls';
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

		$this->excel->getActiveSheet()->fromArray($header, NULL, 'A3');
	   	$this->excel->getActiveSheet()->getStyle('A3:J3')->getFont()->setBold(true);

	   	$this->excel->getActiveSheet()->fromArray($arr, NULL, 'A4');

	   	$range_border = 'A3:' . 'J' . ($x + 3);
		$this->excel->getActiveSheet()->getStyle($range_border)->applyFromArray($style_array_border);
		$this->excel->getActiveSheet()->getStyle($range_border)->applyFromArray($style_array_alignment);

		$this->excel->getActiveSheet()->setCellValue('A1', 'DAFTAR LABU DARAH DIMUSNAHKAN');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:J1');
	   	$this->excel->getActiveSheet()->getStyle('A1:J1')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A1:J1')->applyFromArray($style_array_alignment);

		$this->excel->getActiveSheet()->setCellValue('A' . ($x + 5), 'tanggal download: ' . Date('d-m-Y H:i:s'));
		$this->excel->setActiveSheetIndex(0)->mergeCells('A'.($x + 5).':C'.($x + 5));
		$this->excel->getActiveSheet()->setCellValue('A' . ($x + 6), 'petugas: ' . $this->session->userdata('fullname'));
		$this->excel->setActiveSheetIndex(0)->mergeCells('A'.($x + 6).':C'.($x + 6));

		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');
		$obj_writer = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$obj_writer->save('php://output');
		exit;
	}
}