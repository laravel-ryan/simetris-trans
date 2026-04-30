<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_riwayat_pegawai extends MY_Controller {

	public function __construct() {
		parent::__construct();
        $this->load->helper(array('sdm_helper', 'all_registrasi_helper'));
		$model = array('sdm/laporan_riwayat_pegawai_model', 'main_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
		$this->render('sdm/view_laporan_riwayat_pegawai', $data, $this->menu, FALSE);
	}

	public function loadDataPegawaiByUnit() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Parameter yang dikirim tidak valid.'
        );
        $post = $this->input->post();
        $unit = $post['unit'];
        $status = $post['status'];
        if (!empty($unit)) {
            $data = $this->laporan_riwayat_pegawai_model->loadPegawaiByMstUnit($unit, $status);
            $response['data'] = $data->result_array();
            if ($data->num_rows() > 0) {
                $response['msg'] = '';
            } else {
                $response['msg'] = 'Tidak ditemukan pegawai.';
            }
	        $response['status'] = TRUE;
        }
        echo json_encode($response);
	}

	public function getIdentitasPribadi() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
        $post = $this->input->post();
        $unit = $post['unit'];
        $statusPegawai = $post['statusPegawai'];
        $kodePegawai = $post['kodePegawai'];
        if(!empty($unit) AND $unit != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadIdentitasPribadi($unit, $statusPegawai, $kodePegawai);
			$response['data'] = $data->result_array();
	        if ($data->num_rows() > 0) {
	            $response['msg'] = '';
	        } else {
	            $response['msg'] = 'Tidak ditemukan pegawai.';
	        }
	        $response['status'] = TRUE;
        }
		echo json_encode($response);
	}

	public function getKepegawaian() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
        $post = $this->input->post();
        $unit = $post['unit'];
        $statusPegawai = $post['statusPegawai'];
        $kodePegawai = $post['kodePegawai'];
        if(!empty($unit) AND $unit != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadKepegawaian($unit, $statusPegawai, $kodePegawai);
			$response['data'] = $data->result_array();
	        if ($data->num_rows() > 0) {
	            $response['msg'] = '';
	        } else {
	            $response['msg'] = 'Tidak ditemukan pegawai.';
	        }
	        $response['status'] = TRUE;
        }
		echo json_encode($response);
	}

	public function getTempatKerja() {
        $response = array(
        	'status' => FALSE,
        	'data' => array(),
        	'msg' => 'Parameter yang dikirim tidak valid.'
        );
        $post = $this->input->post();
        $unit = $post['unit'];
        $statusPegawai = $post['statusPegawai'];
        $kodePegawai = $post['kodePegawai'];
        if(!empty($unit) AND $unit!= '') {
        	$tempatKerja = $this->laporan_riwayat_pegawai_model->loadTempatKerja($unit, $statusPegawai, $kodePegawai);
        	$temp = array(
        		'id' => '',
        		'nip' => '',
        		'kodePegawai' => '',
        		'namaPegawai' => '',
        		'tglTugasUnitKerja' => '',
        		'tglTmt' => '',
        		'Direktorat' => '',
        		'Satker' => '',
        		'SubBagian' => '',
        		'unitKerja' => ''
        	);
        	foreach ($tempatKerja->result() as $i=>$row) {
        		$data[$i] = $temp;
        		$data[$i]['id'] = $row->id;
        		$data[$i]['nip'] = $row->nip;
        		$data[$i]['kodePegawai'] = $row->kodePegawai;
        		$data[$i]['namaPegawai'] = $row->namaPegawai;
        		$data[$i]['tglTugasUnitKerja'] = $row->tglTugasUnitKerja;
        		$data[$i]['tglTmt'] = $row->tglTmt;
        		if ($row->jenisUnit == 'Direktorat') {
        			$data[$i]['Direktorat'] = $row->namaUnit;
        		} else if ($row->jenisUnit == 'Satker' OR $row->jenisUnit == 'Instalasi') {
        			$data[$i]['Satker'] = $row->namaUnit;
        		} else if ($row->jenisUnit == 'Sub Bagian (satker)' OR $row->jenisUnit == 'Sub Bagian (instalasi)') {
        			$data[$i]['SubBagian'] = $row->namaUnit;
        		}
        		$data[$i]['unitKerja'] = $row->unitKerja;
        	}
        	$response['data'] = $data;
	        if ($data) {
	            $response['msg'] = '';
	        } else {
	            $response['msg'] = 'Tidak ditemukan pegawai.';
	        }
	        $response['status'] = TRUE;
        }
        echo json_encode($response);
	}

	public function getDiklatTeknis() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Mohon pilih pegawai terlebih dahulu.'
		);
        $post = $this->input->post();
        $kodePegawai = $post['kodePegawai'];
        if(!empty($kodePegawai) AND $kodePegawai != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadDiklatTeknis($kodePegawai);
			$response['data'] = $data->result_array();
	        if ($data->num_rows() > 0) {
	            $response['msg'] = '';
	        } else {
	            $response['msg'] = 'Tidak ditemukan pegawai.';
	        }
	        $response['status'] = TRUE;
        }
		echo json_encode($response);
	}

	public function getPenghargaan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
        $post = $this->input->post();
        $kodePegawai = $post['kodePegawai'];
        if(!empty($kodePegawai) AND $kodePegawai != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadPenghargaan($kodePegawai);
			$response['data'] = $data->result_array();
	        if ($data->num_rows() > 0) {
	            $response['msg'] = '';
	        } else {
	            $response['msg'] = 'Tidak ditemukan pegawai.';
	        }
	        $response['status'] = TRUE;
        }
		echo json_encode($response);
	}

	public function getSuamiIstri() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
        $post = $this->input->post();
        $kodePegawai = $post['kodePegawai'];
        if(!empty($kodePegawai) AND $kodePegawai != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadSuamiIstri($kodePegawai);
			$response['data'] = $data->result_array();
	        if ($data->num_rows() > 0) {
	            $response['msg'] = '';
	        } else {
	            $response['msg'] = 'Tidak ditemukan pegawai.';
	        }
	        $response['status'] = TRUE;
        }
		echo json_encode($response);
	}

	public function getKgb() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
        $post = $this->input->post();
        $kodePegawai = $post['kodePegawai'];
        if(!empty($kodePegawai) AND $kodePegawai != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadKgb($kodePegawai);
			$response['data'] = $data->result_array();
	        if ($data->num_rows() > 0) {
	            $response['msg'] = '';
	        } else {
	            $response['msg'] = 'Tidak ditemukan pegawai.';
	        }
	        $response['status'] = TRUE;
        }
		echo json_encode($response);
	}

	public function getKinerja() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
        $post = $this->input->post();
        $kodePegawai = $post['kodePegawai'];
        if(!empty($kodePegawai) AND $kodePegawai != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadKinerja($kodePegawai);
			$response['data'] = $data->result_array();
	        if ($data->num_rows() > 0) {
	            $response['msg'] = '';
	        } else {
	            $response['msg'] = 'Tidak ditemukan pegawai.';
	        }
	        $response['status'] = TRUE;
        }
		echo json_encode($response);
	}

    public function exportExcelIdentitasPribadi(){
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
        	'No.',
            'NIP/NRP Baru',
            'No. Kartu Pegawai',
            'NIK',
            'NPWP',
            'Email',
            'Nama',
            'Gelar Depan',
            'Gelar Belakang',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Agama',
            'Status Perkawinan',
            'Alamat',
            'RT',
            'RW',
            'Kelurahan',
            'Kecamatan',
            'Kabupaten',
            'Propinsi',
            'Kode Pos',
            'Telp',
            'Kontak Darurat',
        );

        $filename = "Laporan_Identitas_Pegawai.xls";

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
        $this->excel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('S')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('T')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('U')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('V')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('W')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('X')->setAutoSize(true);

        $this->excel->getActiveSheet()->fromArray($header, NULL, 'A3');
        $this->excel->getActiveSheet()->getStyle('A3:X3')->getFont()->setBold(true);

        $input = $this->input->get();
        $unit = $input['unit'];
        $statusPegawai = $input['statusPegawai'];
        $kodePegawai = $input['kodePegawai'];
        if(!empty($unit) AND $unit != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadIdentitasPribadi($unit, $statusPegawai, $kodePegawai);
		}
        $baris = 3;
        if($data->num_rows() > 0){
            $key = 0;
            foreach($data->result() as $i => $row){
                $baris++;
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $baris, $key + 1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $baris, ' '. $row->nip);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $baris, ' '. $row->noKartuPegawai);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $baris, ' '. $row->nik);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $baris, ' '. $row->npwp);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $baris, $row->email);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $baris, $row->nama);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $baris, $row->gelarDepan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $baris, $row->gelarBelakang);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $baris, $row->jenisKelamin);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $baris, $row->tempatLahir);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $baris, $row->tanggalLahir);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $baris, $row->agama);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(13, $baris, $row->marital);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(14, $baris, $row->alamat);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(15, $baris, $row->rt);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(16, $baris, $row->rw);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(17, $baris, $row->kelurahan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(18, $baris, $row->kecamatan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(19, $baris, $row->kabupaten);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(20, $baris, $row->propinsi);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(21, $baris, $row->kodepos);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(22, $baris, ' '. $row->hp);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(23, $baris, $row->kontakDarurat);
                $key++;
            }
        }

        $rangeHeader = 'A3:X3';
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayAlignmentCenter);
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayBorder);
        $rangeData = 'A4:' . 'X' . ($baris);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayBorder);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A1', 'LAPORAN IDENTITAS PEGAWAI');
        $this->excel->setActiveSheetIndex(0)->mergeCells('A1:X1');
        $this->excel->getActiveSheet()->getStyle('A1:X1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1:X1')->applyFromArray($styleArrayAlignmentCenter);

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

    public function exportExcelKepegawaian(){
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
        	'No.',
            'NIP',
            'Nama',
            'Pendidikan Diangkat',
            'TMT CPNS',
            'TMT PNS',
            'TMT Masuk RS',
            'Status Kepegawaian',
            'Status Tugas Belajar',
            'Golongan Terakhir',
            'TMT Golongan Terakhir',
            'Masa Kerja Golongan',
            'TMT KGB Terakhir',
            'Satuan Kerja',
        );

        $filename = "Laporan_Kepegawaian.xls";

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
        $this->excel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);

        $this->excel->getActiveSheet()->fromArray($header, NULL, 'A3');
        $this->excel->getActiveSheet()->getStyle('A3:N3')->getFont()->setBold(true);

        $input = $this->input->get();
        $unit = $input['unit'];
        $statusPegawai = $input['statusPegawai'];
        $kodePegawai = $input['kodePegawai'];
        if(!empty($unit) AND $unit != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadKepegawaian($unit, $statusPegawai, $kodePegawai);
		}
        $baris = 3;
        if($data->num_rows() > 0){
            $key = 0;
            foreach($data->result() as $i => $row){
                $baris++;
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $baris, $key + 1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $baris, ' '. $row->nip);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $baris, $row->namaPegawai);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $baris, $row->pendidikanDiangkat);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $baris, $row->tmtCpns);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $baris, $row->tmtPns);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $baris, $row->tanggalMasuk);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $baris, $row->statusPegawai);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $baris, $row->statusTubel);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $baris, $row->golongan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $baris, $row->tmtGolongan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $baris, $row->masaKerjaGolongan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $baris, $row->tmtKgbTerakhir);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(13, $baris, $row->satker);
                $key++;
            }
        }

        $rangeHeader = 'A3:N3';
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayAlignmentCenter);
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayBorder);
        $rangeData = 'A4:' . 'N' . ($baris);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayBorder);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A1', 'LAPORAN KEPEGAWAIAN');
        $this->excel->setActiveSheetIndex(0)->mergeCells('A1:N1');
        $this->excel->getActiveSheet()->getStyle('A1:N1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1:N1')->applyFromArray($styleArrayAlignmentCenter);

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

    public function exportExcelTempatKerja(){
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
        	'No.',
            'NIP',
            'NAMA',
            'Tgl. Tugas di Unit Kerja',
            'TMT Jabatan',
            'Direktorat',
            'Satuan Kerja',
            'Sub Satuan Kerja',
            'Unit Kerja',
        );

        $filename = "Laporan_Tempat_Kerja.xls";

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
        $this->excel->getActiveSheet()->getStyle('A3:X3')->getFont()->setBold(true);

        $input = $this->input->get();
        $unit = $input['unit'];
        $statusPegawai = $input['statusPegawai'];
        $kodePegawai = $input['kodePegawai'];
        if(!empty($unit) AND $unit != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadTempatKerja($unit, $statusPegawai, $kodePegawai);
		}
        $baris = 3;
        if($data->num_rows() > 0){
            $key = 0;
            foreach($data->result() as $i => $row){
                $baris++;
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $baris, ' '. $row->nip);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $baris, $row->namaPegawai);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $baris, $row->tglTugasUnitKerja);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $baris, $row->tglTmt);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $baris, $row->Direktorat);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $baris, $row->Satker);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $baris, $row->SubBagian);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $baris, $row->unitKerja);
                $key++;
            }
        }

        $rangeHeader = 'A3:I3';
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayAlignmentCenter);
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayBorder);
        $rangeData = 'A4:' . 'I' . ($baris);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayBorder);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A1', 'LAPORAN TEMPAT KERJA');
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

    public function exportExcelDiklatTeknis(){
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
        	'No.',
            'NIP Lama',
            'NIP Baru',
            'Nama',
            'Kategori',
            'Nama Pelatihan',
            'Lembaga Pelaksana',
            'Negara Pelaksana',
            'Jenis Pelatihan',
            'Tahun Sertifikat',
            'Jam',
        );

        $filename = "Laporan_Diklat_Teknis.xls";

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

        $this->excel->getActiveSheet()->fromArray($header, NULL, 'A3');
        $this->excel->getActiveSheet()->getStyle('A3:K3')->getFont()->setBold(true);

        $input = $this->input->get();
        $kodePegawai = $input['kodePegawai'];
        if(!empty($kodePegawai) AND $kodePegawai != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadDiklatTeknis($kodePegawai);
		}
        $baris = 3;
        if($data->num_rows() > 0){
            $key = 0;
            foreach($data->result() as $i => $row){
                $baris++;
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $baris, $key + 1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $baris, ' '. $row->nipLama);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $baris, ' '. $row->nipBaru);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $baris, $row->namaPegawai);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $baris, $row->kategori);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $baris, $row->namaPelatihan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $baris, $row->penyelenggara);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $baris, $row->negara);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $baris, $row->jenisPelatihan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $baris, $row->tahunSertifikat);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $baris, $row->jumlahJam);
                $key++;
            }
        }

        $rangeHeader = 'A3:K3';
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayAlignmentCenter);
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayBorder);
        $rangeData = 'A4:' . 'K' . ($baris);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayBorder);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A1', 'LAPORAN DIKLAT TEKNIS');
        $this->excel->setActiveSheetIndex(0)->mergeCells('A1:K1');
        $this->excel->getActiveSheet()->getStyle('A1:K1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1:K1')->applyFromArray($styleArrayAlignmentCenter);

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

    public function exportExcelPenghargaan(){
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
        	'No.',
            'NIP Lama',
            'NIP Baru',
            'Nama',
            'Instansi Pelaksana',
            'Jenis Penghargaan',
            'Tanda Jasa',
            'No. SK',
            'Tanggal SK',
            'Keterangan',
        );

        $filename = "Laporan_Penghargaan.xls";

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

        $input = $this->input->get();
        $kodePegawai = $input['kodePegawai'];
        if(!empty($kodePegawai) AND $kodePegawai != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadPenghargaan($kodePegawai);
		}
        $baris = 3;
        if($data->num_rows() > 0){
            $key = 0;
            foreach($data->result() as $i => $row){
                $baris++;
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $baris, $key + 1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $baris, ' '. $row->nipLama);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $baris, ' '. $row->nipBaru);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $baris, $row->namaPegawai);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $baris, $row->namaPelaksana);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $baris, $row->jenisPenghargaan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $baris, $row->tandaJasa);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $baris, $row->noSk);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $baris, $row->tglSk);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $baris, $row->ket);
                $key++;
            }
        }

        $rangeHeader = 'A3:J3';
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayAlignmentCenter);
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayBorder);
        $rangeData = 'A4:' . 'J' . ($baris);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayBorder);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A1', 'LAPORAN PENGHARGAAN');
        $this->excel->setActiveSheetIndex(0)->mergeCells('A1:J1');
        $this->excel->getActiveSheet()->getStyle('A1:J1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1:J1')->applyFromArray($styleArrayAlignmentCenter);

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

    public function exportExcelSuamiIstri(){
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
        	'No.',
            'NIP Lama',
            'NIP Baru',
            'Nama',
            'Jenis Kelamin',
            'Status Menikah',
            'No. Karis / Karsu',
            'Nama Suami / Istri',
            'NIK Suami / Istri',
            'Tempat Lahir',
            'Tanggal Lahir',
            'No. Akte Pernikahan',
            'Alamat Suami / Istri',
            'HP Suami / Istri',
            'Pekerjaan',
            'NIP Suami / Istri',
        );

        $filename = "Laporan_Suami_Istri.xls";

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
        $this->excel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);

        $this->excel->getActiveSheet()->fromArray($header, NULL, 'A3');
        $this->excel->getActiveSheet()->getStyle('A3:P3')->getFont()->setBold(true);

        $input = $this->input->get();
        $kodePegawai = $input['kodePegawai'];
        if(!empty($kodePegawai) AND $kodePegawai != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadSuamiIstri($kodePegawai);
		}
        $baris = 3;
        if($data->num_rows() > 0){
            $key = 0;
            foreach($data->result() as $i => $row){
                $baris++;
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $baris, $key + 1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $baris, ' '. $row->nipLama);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $baris, ' '. $row->nipBaru);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $baris, $row->namaPegawai);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $baris, $row->jenisKelamin);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $baris, $row->marital);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $baris, $row->noKarisKarsu);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $baris, $row->namaPasangan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $baris, $row->nikPasangan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $baris, $row->tempatLahirPasangan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $baris, $row->tanggalLahirPasangan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $baris, $row->noAktaPernikahan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $baris, $row->alamatPasangan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(13, $baris, ' '. $row->hpPasangan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(14, $baris, $row->pekerjaanPasangan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(15, $baris, ' '. $row->nipPasangan);
                $key++;
            }
        }

        $rangeHeader = 'A3:P3';
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayAlignmentCenter);
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayBorder);
        $rangeData = 'A4:' . 'P' . ($baris);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayBorder);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A1', 'LAPORAN SUAMI ISTRI');
        $this->excel->setActiveSheetIndex(0)->mergeCells('A1:P1');
        $this->excel->getActiveSheet()->getStyle('A1:P1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1:P1')->applyFromArray($styleArrayAlignmentCenter);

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

    public function exportExcelKgb(){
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
        	'No.',
            'NIP Lama',
            'NIP Baru',
            'Nama',
            'Jabatan',
            'Eselon',
            'No. SK',
            'Tanggal SK',
            'TMT Jabatan',
            'Tanggal Masuk Unit',
            'PAK',
            'Tanggal PAK',
            'Instansi Bekerja',
            'Organisasi Kerja',
            'Satuan Kerja',
            'Satuan Organisasi',
        );

        $filename = "Laporan_KGB.xls";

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
        $this->excel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);

        $this->excel->getActiveSheet()->fromArray($header, NULL, 'A3');
        $this->excel->getActiveSheet()->getStyle('A3:P3')->getFont()->setBold(true);

        $input = $this->input->get();
        $kodePegawai = $input['kodePegawai'];
        if(!empty($kodePegawai) AND $kodePegawai != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadKgb($kodePegawai);
		}
        $baris = 3;
        if($data->num_rows() > 0){
            $key = 0;
            foreach($data->result() as $i => $row){
                $baris++;
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $baris, $key + 1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $baris, ' '. $row->nipLama);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $baris, ' '. $row->nipBaru);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $baris, $row->namaPegawai);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $baris, $row->jabatan);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $baris, $row->eselon);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $baris, $row->noSk);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $baris, $row->tanggalSk);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $baris, $row->tanggalTmt);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $baris, $row->tanggalMasukUnit);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $baris, $row->pak);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $baris, $row->tanggalPak);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $baris, $row->instansiBekerja);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(13, $baris, $row->organisasiKerja);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(14, $baris, $row->satuanKerja);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(15, $baris, $row->satuanOrganisasi);
                $key++;
            }
        }

        $rangeHeader = 'A3:P3';
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayAlignmentCenter);
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayBorder);
        $rangeData = 'A4:' . 'P' . ($baris);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayBorder);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A1', 'LAPORAN KGB');
        $this->excel->setActiveSheetIndex(0)->mergeCells('A1:P1');
        $this->excel->getActiveSheet()->getStyle('A1:P1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1:P1')->applyFromArray($styleArrayAlignmentCenter);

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

    public function exportExcelKinerja(){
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
        	'No.',
            'NIP Lama',
            'NIP Baru',
            'Nama',
            'Jenis',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Nilai',
        );

        $filename = "Laporan_Kinerja.xls";

        $this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);

        $this->excel->getActiveSheet()->fromArray($header, NULL, 'A3');
        $this->excel->getActiveSheet()->getStyle('A3:H3')->getFont()->setBold(true);

        $input = $this->input->get();
        $kodePegawai = $input['kodePegawai'];
        if(!empty($kodePegawai) AND $kodePegawai != '') {
			$data = $this->laporan_riwayat_pegawai_model->loadKinerja($kodePegawai);
		}
        $baris = 3;
        if($data->num_rows() > 0){
            $key = 0;
            foreach($data->result() as $i => $row){
                $baris++;
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $baris, $key + 1);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $baris, $row->nipLama);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $baris, $row->nipBaru);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $baris, $row->namaPegawai);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $baris, $row->jenis);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $baris, $row->mulai);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $baris, $row->akhir);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $baris, $row->nilai);
                $key++;
            }
        }

        $rangeHeader = 'A3:H3';
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayAlignmentCenter);
        $this->excel->getActiveSheet()->getStyle($rangeHeader)->applyFromArray($styleArrayBorder);
        $rangeData = 'A4:' . 'H' . ($baris);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayBorder);
        $this->excel->getActiveSheet()->getStyle($rangeData)->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A1', 'LAPORAN KINERJA');
        $this->excel->setActiveSheetIndex(0)->mergeCells('A1:H1');
        $this->excel->getActiveSheet()->getStyle('A1:H1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1:H1')->applyFromArray($styleArrayAlignmentCenter);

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
 * End of file laporan_riwayat_pegawai.php
 * Location: /application/modules/sdm/controllers
 */