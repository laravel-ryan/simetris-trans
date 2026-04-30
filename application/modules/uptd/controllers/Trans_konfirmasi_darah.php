<?php

/**
 * @author M Umar Al Hafidz
 * @since 29/03/2021
 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class trans_konfirmasi_darah extends MY_Controller {

	private $kodeMapping = array();

	public function __construct() {
		parent::__construct();
		$model = array(
			'menu_model',
			'uptd/trans_hasil_skrinning_model',
			'uptd/trans_konfirmasi_darah_model',
			'uptd/trans_uji_serasi_model',
			'uptd/trans_reg_donor_model'
		);
		$this->load->helper(array('uptd_helper'));
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->kode_mapping = array(
			'title_menu' => 'TRANSAKSI KONFIRMASI GOLONGAN DARAH DAN SKRINNING ANTIBODI DONOR'
		);
	}

	public function index() {
		$this->menu['active'] = 3;
		$data['kodeMapping'] = $this->kode_mapping;
		$data['namapegawai'] = $this->trans_reg_donor_model->dbGetNamaPegawai();
		$data['refUjiGoldar'] = $this->trans_uji_serasi_model->dbGetDataGradeUjiGolDarah();
		$data['refAlasanBatal'] = $this->trans_konfirmasi_darah_model->getRefAlasanForKonfirmDarah();
		$data['dropdown_alat_uptd'] = $this->trans_hasil_skrinning_model->loadAlatUPTD('3');
		$this->render('view_trans_konfirmasi_darah', $data, $this->menu, FALSE);
	}
	public function save_data() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => '',
			'id'=> ''
		);
		if (!empty($_POST['inputNoRegister'])) {

			$response['valid'] = true;
			$dataResult = $this->trans_konfirmasi_darah_model->saveData($this->input->post());
			if ($dataResult) {
				$response['sukses'] = $dataResult['sukses'];
				$response['msg'] = $dataResult['msg'];
				$response['id'] = $dataResult['id'];
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan no. Registrasi Pemeriksaan';
		}
		echo json_encode($response);
	}
	public function batal_transaksi() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => '',
			'id'=> ''
		);
		if (!empty($_POST['inputHiddenIdTransaksi'])) {
			$checkIDExist = $this->trans_konfirmasi_darah_model->getTransKonfirmDarahAntibodiById($this->input->post());
			if ($checkIDExist){
				$response['valid'] = true;
				$dataResult = $this->trans_konfirmasi_darah_model->saveBatalTransaksi($this->input->post());
				if ($dataResult) {
					$response['sukses'] = $dataResult['sukses'];
					$response['msg'] = $dataResult['msg'];
					$response['id'] = $dataResult['id'];
				} else {
					$response['msg'] = 'Data gagal dibatalkan';				
				}
			}else{
				$response['msg'] = 'Transaksi belum tersimpan, pembatalan sukses secara otomatis';
			}
			
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}
	function getPartialSkriningDarah(){
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['noBarcode'])||!empty($_POST['kumpulanBarcode'])) {
			$param = array(
				'noBarcode' => $_POST['noBarcode'],
				'kumpulanBarcode' => $_POST['kumpulanBarcode'],
			);
			// get data riwayat skrining and data donor
			$dataResult = $this->trans_konfirmasi_darah_model->getRiwayatSkriningDarah($param);
			$dataDonor = $this->trans_konfirmasi_darah_model->getPartialDataDonor($param);
			if (($dataResult !== FALSE) && ($dataDonor !== FALSE)){
				// combine data
				$combined = array();
				$nokartu = array_column($dataResult, 'no_kartu_donor');
				$riwayat = array_column($dataResult, 'riwayat_skrining');
				$i=0;
				foreach ($dataDonor as  $key => $item) {
					$combined[$i]['kode_fisik']=$item->kode_fisik;
					$combined[$i]['kode_labu']=$item->kode_labu;
					$combined[$i]['no_kartu_donor']=$item->no_kartu_donor;
					$index = array_search($item->no_kartu_donor, $nokartu);
					$combined[$i]['riwayat_skrining']=$riwayat[$index];					
					$i++;				 
				}
				$response['valid'] = true;
				$response['data'] =$combined;
			}else{
				$response['data'] = null;
				$response['msg'] = 'Error pada pengambilan data';
			}
			
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan barcode lain';
		}
		echo json_encode($response);
	}
	public function generateTransactionID(){
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);		
		$response['valid'] = true;
		$dataResult = $this->trans_konfirmasi_darah_model->generateKodeRegistrasiKonfirmasi();
		if ($dataResult) {
			$response['data'] = $dataResult;
		} else {
			$response['msg'] = 'Data tidak ditemukan';
		}		
		echo json_encode($response);
	}
	public function loadDetKonfirmDarah(){
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['inputNoRegister'])) {
			$response['valid'] = true;
			$dataResult = $this->trans_konfirmasi_darah_model->getDetTransKonfirmDarah($this->input->post());
			if ($dataResult) {
				$kodelabu = array_column($dataResult, 'kode_labu');
				$list = array();
				foreach ($kodelabu as $key => $val) {
				    $list[$key] = "'".$val."'";
				}
				$ListKodeLabu = implode(', ', $list);
				$param = array(
					'kumpulanBarcode' => $ListKodeLabu,
				);
				$dataKonfirmasiDarah = $this->trans_konfirmasi_darah_model->getRiwayatSkriningDarah($param);
				$nokartu = array_column($dataKonfirmasiDarah, 'no_kartu_donor');
				$riwayat = array_column($dataKonfirmasiDarah, 'riwayat_skrining');
				if ($dataKonfirmasiDarah){
				foreach ($dataResult as $key => $item) {
					$index = array_search($item['no_kartu_donor'], $nokartu);
					if ($index !== false && isset($riwayat[$index])) {
						$dataResult[$key]['riwayat_skrining'] = $riwayat[$index];
					} else {
						$dataResult[$key]['riwayat_skrining'] = 'BELUM ADA';
					}
				}

				$response['data'] = $dataResult;
			}else{
					$response['data'] = $dataResult;
				}
				
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}
	public function loadKonfirmDarahAntibodi(){
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['id']) || (!empty($_POST['inputTglAwalPeriksa']) && !empty($_POST['inputTglAkhirPeriksa'])) || !empty($_POST['noRegister']) || !empty($_POST['noBarcodeCari']) ) {
			$response['valid'] = true;
			$dataResult = $this->trans_konfirmasi_darah_model->getTransKonfirmDarahAntibodi($this->input->post());
			if ($dataResult) {
				$response['data'] = $dataResult->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}
	public function loadPenerimaanLabuDarah(){
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['inputListTglAwal'])&&!empty($_POST['inputListTglAkhir'])||
				!empty($_POST['inputListNoBarcode']) || !empty($_POST['inputListNoKartuDonor']) || !empty($_POST['inputListNamaDonor']) ||
				!empty($_POST['inputListAlamatDonor'])) {
			$response['valid'] = true;
			$dataResult = $this->trans_konfirmasi_darah_model->loadDataPenerimaanLabuDarah($this->input->post());
			if ($dataResult) {
				$response['data'] = $dataResult->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Masukkan Parameter Pencarian, untuk melanjutkan';
		}
		echo json_encode($response);
	}
	public function setDefaultVal() {
		$posts = $this->input->post();

		$defaultReagensia = '';
		if (isset($posts['reagensiaDefaultKonfDarah'])) { $defaultReagensia = $posts['reagensiaDefaultKonfDarah'];}
		$defaultTanggalReagensia = '';
		if (isset($posts['tanggalReagensiaKonfDarah'])) {$defaultTanggalReagensia = $posts['tanggalReagensiaKonfDarah'];}
		$defaultAlat = '';
		if (isset($posts['inputDefaultAlatKonfDarah'])) {$defaultAlat = $posts['inputDefaultAlatKonfDarah'];}
		$defaultDiperiksaOleh = '';
		if (isset($posts['selectDiperiksaOlehPtgsKonfDarah'])) {$defaultDiperiksaOleh = $posts['selectDiperiksaOlehPtgsKonfDarah'];}
		$defaultDicekOleh = '';
		if (isset($posts['selectDiCekOlehPtgsKonfDarah'])) {$defaultDicekOleh = $posts['selectDiCekOlehPtgsKonfDarah'];}
		$sessDef = array(
			'defaultReagensiaKonfDarah' => $defaultReagensia,
			'defaultTanggalReagensiaKonfDarah' => $defaultTanggalReagensia,
			'defaultAlatKonfDarah' => $defaultAlat,
			'defaultDiperiksaOlehKonfDarah' =>$defaultDiperiksaOleh,
			'defaultDicekOlehKonfDarah'=>$defaultDicekOleh,
		);
		$this->session->set_userdata($sessDef);

		return TRUE;
	}
	public function load_data_excel() {
		$this->load->library('excel');
		$response = array(
			'valid' => false,
			'fileName' =>'LAPORAN TRANSAKSI KONFIRMASI GOLDAR DAN SKRINNING ANTIBODI.xls',
			'style' => array(
				'borders' => array(
					'allborders' => array(
						'style' => PHPExcel_Style_Border::BORDER_THIN
					)
				)
			),
			'data' => array(),
			'header' => array(),
			'msg' => ''
		);
		if (!empty($_GET['inputNoRegister'])) {
			$response['valid'] = true;
			$param = array(
				'inputNoRegister' => $_GET['inputNoRegister'],
			);
			$dataHeader = $this->trans_konfirmasi_darah_model->getTransKonfirmDarahAntibodi($param);
			if($dataHeader){
				$response['header'] = $dataHeader->result();
			}			
			
			$dataResult = $this->trans_konfirmasi_darah_model->getDetTransKonfirmDarah($param);
			if ($dataResult) {
				$kodelabu = array_column($dataResult, 'KODE_LABU');
				$list = array();
				foreach ($kodelabu as $key => $val) {
				    $list[$key] = "'".$val."'";
				}
				$ListKodeLabu = implode(', ', $list);
				$params = array(
					'kumpulanBarcode' => $ListKodeLabu,
				);
				$dataKonfirmasiDarah = $this->trans_konfirmasi_darah_model->getRiwayatSkriningDarah($params);
				$nokartu = array_column($dataKonfirmasiDarah, 'NO_KARTU_DONOR');
				$riwayat = array_column($dataKonfirmasiDarah, 'RIWAYAT_SKRINING');
				if ($dataKonfirmasiDarah){
					$i=0;
					foreach ($dataResult as  $key =>  $item) {
						$index = array_search($item['NO_KARTU_DONOR'], $nokartu);
						$dataResult[$i]['RIWAYAT_SKRINING'] = $riwayat[$index];	
						$response['data'][] = array(
							($key + 1),
							$dataResult[$i]['KODE_LABU'],
							$dataResult[$i]['KODE_FISIK'],
							$dataResult[$i]['RIWAYAT_SKRINING'],
							$dataResult[$i]['ANTIA_TEXT'],
							$dataResult[$i]['ANTIB_TEXT'],
							$dataResult[$i]['ANTID_TEXT'],
							$dataResult[$i]['CELLA1_TEXT'],
							$dataResult[$i]['CELLB_TEXT'],
							$dataResult[$i]['S1_TEXT'],
							$dataResult[$i]['S2_TEXT'],
							$dataResult[$i]['RHCTRL_TEXT'],
							$dataResult[$i]['KES_GOLDAR'],
							$dataResult[$i]['KES_RHESUS'],
							$dataResult[$i]['KES_ANTIBODI'],
						);
						$i++;	
					}
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		$countData = count($response['data']);
		$this->excel->getActiveSheet()->setCellValue('A1', "UPTD ".RS_NAMA_CAPS."");
		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:O1');
		$this->excel->getActiveSheet()->getStyle('A1:O1')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->setCellValue('A2', "LAPORAN KONFIRMASI GOLONGAN DARAH DAN SKRINNING ANTIBODI DONOR");
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:O2');
		$this->excel->getActiveSheet()->getStyle('A2:O2')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:C3');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A4:C4');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A5:C5');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A6:C6');
		$this->excel->getActiveSheet()->setCellValue('A3', "Tanggal & Jam Pemeriksaan");
		$this->excel->getActiveSheet()->setCellValue('A4', "No. Registrasi Pemeriksaan");
		$this->excel->getActiveSheet()->setCellValue('A5', "Diperiksa Oleh");
		$this->excel->getActiveSheet()->setCellValue('A6', "Dicek Oleh");
		$this->excel->getActiveSheet()->setCellValue('D3', $response['header'][0]->TGL_PEMERIKSAAN);
		$this->excel->getActiveSheet()->setCellValue('D4', $response['header'][0]->NO_PEMERIKSAAN);
		$this->excel->getActiveSheet()->setCellValue('D5', $response['header'][0]->NAMA_PEGAWAI_PERIKSA);
		$this->excel->getActiveSheet()->setCellValue('D6', $response['header'][0]->NAMA_PEGAWAI_CEK);
		$this->excel->getActiveSheet()->getStyle('D4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$this->excel->getActiveSheet()->getStyle('D4')->getNumberFormat()->setFormatCode('0');
		$this->excel->setActiveSheetIndex(0)->mergeCells('F3:H3');
		$this->excel->setActiveSheetIndex(0)->mergeCells('F4:H4');
		$this->excel->setActiveSheetIndex(0)->mergeCells('F5:H5');
		$this->excel->setActiveSheetIndex(0)->mergeCells('I3:K3');
		$this->excel->setActiveSheetIndex(0)->mergeCells('I4:K4');
		$this->excel->setActiveSheetIndex(0)->mergeCells('I5:K5');
		$this->excel->getActiveSheet()->setCellValue('F3', "Nama Alat");
		$this->excel->getActiveSheet()->setCellValue('F4', "No. Lot Reagensia");
		$this->excel->getActiveSheet()->setCellValue('F5', "Tanggal Exp. Reagensia");
		$this->excel->getActiveSheet()->setCellValue('I3', $response['header'][0]->NAMA_ALAT);
		$this->excel->getActiveSheet()->setCellValue('I4', $response['header'][0]->NO_LOT_REAGENT);
		$this->excel->getActiveSheet()->setCellValue('I5', $response['header'][0]->TGL_EXP_REAGENT);
		$this->excel->getActiveSheet()->getStyle('I4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		$this->excel->getActiveSheet()->getStyle('A8:O8')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A8:O8')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$rangeBorder = 'A8:' . 'O' . ($countData+8);
		$this->excel->getActiveSheet()->getStyle( $rangeBorder )->applyFromArray($response['style']);

		$this->excel->getActiveSheet()->setCellValue('A8', "NO");
		$this->excel->getActiveSheet()->setCellValue('B8', "No Barcode");
		$this->excel->getActiveSheet()->setCellValue('C8', "No Kantong");
		$this->excel->getActiveSheet()->setCellValue('D8', "Riwayat Skrining Antibodi");
		$this->excel->getActiveSheet()->setCellValue('E8', "Anti A");
		$this->excel->getActiveSheet()->setCellValue('F8', "Anti B");
		$this->excel->getActiveSheet()->setCellValue('G8', "Anti D");
		$this->excel->getActiveSheet()->setCellValue('H8', "RH CTRL");
		$this->excel->getActiveSheet()->setCellValue('I8', "Cell A1");
		$this->excel->getActiveSheet()->setCellValue('J8', "Cell B");	
		$this->excel->getActiveSheet()->setCellValue('K8', "S1");
		$this->excel->getActiveSheet()->setCellValue('L8', "S2");
		$this->excel->getActiveSheet()->setCellValue('M8', "Kesimpulan Gol. Darah");
		$this->excel->getActiveSheet()->setCellValue('N8', "Kesimpulan Rhesus");
		$this->excel->getActiveSheet()->setCellValue('O8', "Kesimpulan Skrining Anti Bodi");

		$this->excel->getActiveSheet()->getStyle('A8:O8')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->fromArray($response['data'], NULL, 'A9');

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
		
		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="' . $response['fileName'] . '"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
		die;
	}

}
