<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_penerimaan_pengolahan extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi', 'pelayanan_irj', 'uptd'));
		$model = array('uptd/trans_reg_donor_model', 'uptd/trans_penerimaan_pengolahan_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
		$data['namapegawai'] = $this->trans_reg_donor_model->db_get_nama_pegawai();
		$this->render('uptd/view_trans_penerimaan_pengolahan', $data, $this->menu, FALSE);
	}

	public function exportExcel() {
		$datakantong = $this->trans_penerimaan_pengolahan_model->dbLoadKantongTerimaHariIni();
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
        	'NO. BARCODE',
        	'NO. KANTONG DARAH',
        	'PETUGAS PENERIMA',
        	'TANGGAL PENERIMAAN',
        	'JAM PENERIMAAN',
        	'GOLONGAN DARAH',
        	'JENIS KOMPONEN DARAH',
        	'JENIS KANTONG',
        	'VOLUME DARAH',
        	'KONDISI KANTONG',
        	'SUHU KANTONG'
        );
        $arr = array();
        $tanggal;
        if ($datakantong) {
        	$i = 1;
        	$x = 0;
        	$xx = $datakantong->result_array();
        	foreach($datakantong->result() as $row) {
        		$arr[$x] = array(
        			'no' => $i,
        			'noBarcode' => $row->noBarcode,
        			'noKantong' => $row->noKantong,
        			'namaPegawaiTerima' => $row->namaPegawaiTerima,
        			'tanggalTerima' => $row->tanggalTerima,
        			'jamTerima' => $row->jamTerima,
        			'namaGolonganDarah' => $row->namaGolonganDarah,
        			'namaJenisDarah' => $row->namaJenisDarah,
        			'namaJenisKantong' => $row->namaJenisKantong,
        			'namaVolumeLabu' => $row->namaVolumeLabu,
        			'namaKondisiKemasanTerima' => $row->namaKondisiKemasanTerima,
        			'suhuKemasanTerima' => $row->suhuKemasanTerima
        		);
        		$tanggal = $row->tanggalTerima;
        		$x++;
        		$i++;
        	}
        }
        $filename = "Laporan_Penerimaan_Kantong_Darah_".$tanggal.".xls";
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

    	$this->excel->getActiveSheet()->fromArray($header, NULL, 'A3');
       	$this->excel->getActiveSheet()->getStyle('A3:L3')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->fromArray($arr, NULL, 'A4');

    	$rangeBorder = 'A3:' . 'L' . ($x+3);
        $this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArrayBorder);
        $this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A1', 'LAPORAN PENERIMAAN KANTONG DARAH ' . $tanggal);
        $this->excel->setActiveSheetIndex(0)->mergeCells('A1:L1');
       	$this->excel->getActiveSheet()->getStyle('A1:L1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1:L1')->applyFromArray($styleArrayAlignment);

        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter->save('php://output');
        exit;
	}

	public function simpan() {
		$params = array(
			'barcode' => $_POST['barcode'],
			'kodePetugasTerima' => $_POST['kodePetugasTerima'],
			'kondisiTerima' => $_POST['kondisiTerima'],
			'suhuTerima' => $_POST['suhuTerima']
		);
		// $params2 = array(
		// 	'barcode' => '2103022600',
		// 	'kodePetugasTerima' => '11474',
		// 	'kondisiTerima' => '1',
		// 	'suhuTerima' => '29'
		// );
        $data = $this->trans_penerimaan_pengolahan_model->dbSimpan($params);
        echo json_encode($data);
        // echo json_encode($params);
	}

	public function update() {
		$params = array(
			'idKirim' => '20',
			'kodePetugasTerima' => '11474',
			'kondisiTerima' => '1',
			'suhuTerima' => '27'
		);
	}

	public function cariKantongKirim() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Silakan mengisi kriteria pencarian"
		);
		$post = $this->input->post();
		if(empty($post['cbCariTglKantongKirim']) && empty($post['cbCariBarcodeKantongKirim'])) {
			$response['msg'] = 'Silakan klik centang pada kolom yang akan digunakan untuk kunci pencarian.';
		} else if ((!empty($post['cbCariTglKantongKirim']) && (empty($post['tglAwal']) || empty($post['tglAkhir']))) || (!empty($post['cbCariBarcodeKantongKirim']) && empty($post['barcodeKantongKirim']))) {
			$response['msg'] = 'Silakan masukkan kriteria pencarian';
		} else {
			$data = $this->trans_penerimaan_pengolahan_model->dbLoadKantongKirim($post);
			if ($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
				$response['status'] = TRUE;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Tidak ditemukan data kantong kirim yang cocok dengan kriteria pencarian.';
			}
		}
		echo json_encode($response);
	}

	public function loadKantongTerimaHariIni() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Tidak ditemukan data kantong diterima hari ini."
		);
		$data = $this->trans_penerimaan_pengolahan_model->dbLoadKantongTerimaHariIni();
		if ($data->num_rows() > 0) {
			$response['data'] = $data->result_array();
			$response['status'] = TRUE;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data kantong diterima hari ini.';
		}
		echo json_encode($response);
	}

	public function loadDetailByIdKirim() {
		$idKirim = $_POST['idKirim'];
		$data = $this->trans_penerimaan_pengolahan_model->dbLoadDetailKirimByIdKirim($idKirim)->row();
		echo json_encode($data);
	}

	public function loadDetailByNoBarcode() {
		$noBarcode = $_POST['noBarcode'];
		$data = $this->trans_penerimaan_pengolahan_model->dbLoadDetailKirimBelumDiterimaByBarcode($noBarcode)->row();
		echo json_encode($data);
	}

	public function batalKantongByIdKirim() {
		$idKirim = $_POST['idKirim'];
		$data = $this->trans_penerimaan_pengolahan_model->dbBatal($idKirim);
		echo json_encode($data);
	}
}

/*
 * End of file Trans_penerimaan_pengolahan.php
 * Location: /application/modules/uptd/controllers
 */