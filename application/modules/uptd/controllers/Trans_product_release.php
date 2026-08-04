<?php

/**
 * @author M Umar Al Hafidz
 * @since 22/03/2021
 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_product_release extends MY_Controller {

	private $kodeMapping = array();

	public function __construct() {
		parent::__construct();
		$model = array(
			'menu_model',
			'uptd/trans_hasil_skrinning_model',
			'uptd/trans_product_release_model',
			'uptd/trans_konfirmasi_darah_model',
			'uptd/trans_reg_donor_model',
			'uptd/pengiriman_komponen_ke_product_release_model',
			'uptd/trans_olah_darah_model',
			'uptd/trans_simpan_labu_model',
			'uptd/laporan_hasil_uji_saring_imltd_model'
		);
		$this->load->helper(array('uptd_helper'));
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->kode_mapping = array(
			'title_menu' => 'TRANSAKSI PRODUCT RELEASE'
		);
	}

	public function index() {
		$this->menu['active'] = 3;
		$data['kodeMapping'] = $this->kode_mapping;
		$data['namapegawai'] = $this->trans_reg_donor_model->dbGetNamaPegawai();
		$data['ketRelease'] = $this->trans_product_release_model->getKetRelease();

		$this->render('view_trans_product_release', $data, $this->menu, FALSE);
	}

	public function load_cari_data() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if ((!empty($_POST['inputNoBarcode'])|| !empty($_POST['inputNoKantong']))) {
			$response['valid'] = true;
			$param = array(
				'KODE_LABU' =>$_POST['inputNoBarcode'],
				'KODE_FISIK' =>$_POST['inputNoKantong'],
				'noBarcode'=>$_POST['inputNoBarcode'],
			);
			$singleParam = array('KODE_FISIK' =>$_POST['inputNoKantong']);
			$kodeLabuValues = [];
			$response['data']['pendonor'] = null;
			$response['data']['skrinning'] = null;
			$response['data']['history_skrinning_check'] = null;
			$response['data']['konfirmDarahAntibodi'] = null;
			$response['data']['kesSampleSkrining'] = null;
			$response['data']['detProductRelease'] = null;
			$response['data']['riwayatSkriningAntibodi'] = null;
			$response['data']['noKantongDarah'] = $_POST['inputNoKantong'];
			// search for kode fisik 
			$dataPartial = $this->pengiriman_komponen_ke_product_release_model->getPartialPenerimaanLabuDarah($param);
			// search kode labu asal 
			$dataLabuInduk = $this->trans_product_release_model->checkKodeIndukLabuDarah($param);	
			$dataLabuIndukdariFisik = $this->trans_product_release_model->checkKodeLabuIndukDarahDariKodeFisik($param);
			//set new kode labu & pengecekan keterkaitan no labu fisik dan kantong
			if ($dataPartial){
				// $response['data']['dataPartial'] =$dataPartial->result() ;
				foreach ($dataPartial->result() as $row => $value) {
					if (empty($_POST['inputNoKantong'])) {
						$param['KODE_FISIK'] =  $value->tpld_kode_fisik;
						$singleParam['KODE_FISIK'] =  $value->tpld_kode_fisik;
						$response['data']['noKantongDarah'] = $value->tpld_kode_fisik;
					} else {
						if ($_POST['inputNoKantong'] == $value->tpld_kode_fisik) {
							$param['KODE_FISIK'] =  $value->tpld_kode_fisik;
							$singleParam['KODE_FISIK'] =  $value->tpld_kode_fisik;
							$response['data']['noKantongDarah'] = $value->tpld_kode_fisik;
						} else {
							$response['valid'] = false;
							$response['msg'] = 'Inputan No Barcode bukan pasangan No Kantong';
						}
					}
					
				}
				
			}
			if ($dataLabuInduk){
				// $response['data']['dataLabuInduk'] =$dataLabuInduk ;
				foreach ($dataLabuInduk as $row => $value) {
					$singleParam['KODE_FISIK'] =  $value->kode_fisik_asal;
					$response['data']['noKantongDarah'] = $value->kode_fisik_asal;
				}
			}else if ($dataLabuIndukdariFisik){
				// $response['data']['dataLabuIndukdariFisik'] =$dataLabuIndukdariFisik ;
				foreach ($dataLabuIndukdariFisik as $row => $value) {
					$param['KODE_LABU'] = $value->kode_labu;
					
				}
			}
			
			$dataLabuAnakan = $this->trans_product_release_model->checkKodeAnakanLabuDarah($param);
			// $response['data']['dataLabuAnakan'] =$dataLabuAnakan ;
			if(!empty($_POST['inputNoKantong']) && empty($_POST['inputNoBarcode'])){
				if($dataLabuAnakan){
					foreach ($dataLabuAnakan as $row => $value) {
						$kodeLabuValues[] = "'" . $value->kode_labu . "'";
					}
					
					if($kodeLabuValues){
						$param['KUMPULAN_KODE_LABU'] = implode(",", $kodeLabuValues);
					}
				}
			}
			

			if (!empty($param['KODE_FISIK']) && $response['valid'] ){

				$dataResult = $this->trans_product_release_model->loadDataPendonor($param );			
				if ($dataResult) {			
					$response['data']['pendonor'] = $dataResult;
					if($dataResult[0]['no_kartu']){
						$no_kartu['no_kartu'] = $dataResult[0]['no_kartu'];
						$dataHistorySkrinning = $this->laporan_hasil_uji_saring_imltd_model->db_get_laporan($no_kartu );
						if ($dataHistorySkrinning) {

							$high_skrining_barcode = '';
							$screening_types = ['hbsag_skrining', 'hcv_skrining', 'hiv_skrining', 'sifilis_skrining', 'utrio_skrining'];
							foreach ($dataHistorySkrinning as $row) {
							    $isReactive = false;
							    foreach ($screening_types as $type) {
							        if ($row[$type] !== '-' && $row[$type] >= BATAS_MIN_UJI_IMLTD) {
							            $isReactive = true;
							            break;
							        }
							    }
							    if ($isReactive) {
							        $high_skrining_barcode .= $row['no_barcode'] . '; ';
							    }
							}
							
							$messages = null;
							if($high_skrining_barcode){
								$messages = 'Pendonor pernah mendapatkan hasil high skrining IMLTD pada donasi dengan no barcode '.$high_skrining_barcode;

							}
							$response['data']['history_skrinning_check'] =  $messages;					
							// $response['data']['history_skrinning'] = $dataHistorySkrinning;
						} 
					}
				}
				$dataSkrinning = $this->trans_hasil_skrinning_model->loadHasilSkrinningItem($singleParam );
				if ($dataSkrinning) {			
					$response['data']['skrinning'] = $dataSkrinning->result_array();
				} 

				$dataKonfirmDarahAntibodi = $this->trans_konfirmasi_darah_model->getDetTransKonfirmDarahForProductRelease($singleParam );
				// $response['data']['$dataKonfirmDarahAntibodi '] =$dataKonfirmDarahAntibodi ;
				if ($dataKonfirmDarahAntibodi) {			
					$refData = $this->trans_konfirmasi_darah_model->getRefUjiGolonganDarah();
					$response['data']['$refData '] =$refData ;
					$ref_lookup = [];
					if (is_array($refData) && !empty($refData)) {
					    foreach ($refData as $ref) {
					    	$ref_lookup[$ref->rgugd_kode] = $ref->rgugd_nama;
					    }
					}



					$i=0;
					foreach ($dataKonfirmDarahAntibodi as  $key =>  $item) {
						$dataKonfirmDarahAntibodi[$i]['antia_text'] = $ref_lookup[$item['antia']];	
						$dataKonfirmDarahAntibodi[$i]['antib_text'] = $ref_lookup[$item['antib']];	
						$dataKonfirmDarahAntibodi[$i]['antid_text'] = $ref_lookup[$item['antid']];	
						$dataKonfirmDarahAntibodi[$i]['anti_c_besar_text'] = $ref_lookup[$item['anti_c_besar']];	
						$dataKonfirmDarahAntibodi[$i]['anti_c_kecil_text'] = $ref_lookup[$item['anti_c_kecil']];	
						$dataKonfirmDarahAntibodi[$i]['anti_e_besar_text'] = $ref_lookup[$item['anti_e_besar']];		
						$dataKonfirmDarahAntibodi[$i]['anti_e_kecil_text'] = $ref_lookup[$item['anti_e_kecil']];		
						$dataKonfirmDarahAntibodi[$i]['anti_k_text'] = $ref_lookup[$item['anti_k']];		
						$dataKonfirmDarahAntibodi[$i]['rhctrl_text'] = $ref_lookup[$item['rhctrl']];	
						$dataKonfirmDarahAntibodi[$i]['cella1_text'] = $ref_lookup[$item['cella1']];	
						$dataKonfirmDarahAntibodi[$i]['cellb_text'] = $ref_lookup[$item['cellb']];		
						$dataKonfirmDarahAntibodi[$i]['s1_text'] = $ref_lookup[$item['s1']];	
						$dataKonfirmDarahAntibodi[$i]['s2_text'] = $ref_lookup[$item['s2']];	
						$dataKonfirmDarahAntibodi[$i]['s3_text'] = $ref_lookup[$item['s3']];	
						$i++;	
					}

					$response['data']['konfirmDarahAntibodi'] = $dataKonfirmDarahAntibodi;
				} 
				$dataRiwayatSkriningAntibodi = $this->trans_konfirmasi_darah_model->getRiwayatSkriningDarah($param);
				if ($dataRiwayatSkriningAntibodi) {			
					$response['data']['riwayatSkriningAntibodi'] = $dataRiwayatSkriningAntibodi;
				} 
				$dataKesSampleSkrining = $this->trans_product_release_model->getKesSampleSkrinning($singleParam);
				if ($dataKesSampleSkrining) {			
					$response['data']['kesSampleSkrining'] = $dataKesSampleSkrining;
				} 
				if($param['KUMPULAN_KODE_LABU']){
					$param['KODE_FISIK'] = null;
					$param['KODE_LABU'] = null;
				}
				$dataDetProductRelease = $this->trans_product_release_model->getPengirimanKomponenDarahDetail($param);
				if ($dataDetProductRelease) {			
					$response['data']['detProductRelease'] = $dataDetProductRelease;
				}
				$params = array(
						'KODE_LABU' =>$_POST['inputNoBarcode'],
						'barcodeKantongDarah' => $_POST['inputNoBarcode']
					);
				if ($_POST['inputNoBarcode']){
					$data = $this->trans_product_release_model->getDetailCetakLabelDarah($params);
					$response['data']['tes'] = $data;

					// $datas = $this->trans_olah_darah_model->dbGetDataKantongDarah($params);
					// $response['data']['testing'] =  $datas->row_array();
						
				}
			

			}	

 
		} else {
			$response['msg'] = 'Silahkan memasukkan kriteria pencarian';
		}
		echo json_encode($response);
	}

	public function save_data() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		$data = $this->input->post();
		if ($data) {
			$dataResult = $this->trans_product_release_model->saveData($data);
			if ($dataResult['sukses']) {
				// insert data to trans simpan labu darah
				foreach ($data['indexItem'] as $value) {
					$id = $data['idTransaksi'][$value];
					if (!empty($id)){
						$statusRelease = !empty($data['status'][$value]) ? $data['status'][$value] : '';
						$isReactive =  !empty($data['dataisReaktif'])? $data['dataisReaktif'] : 'false' ;
						$noBarcode = !empty($data['noBarcode'][$value]) ? $data['noBarcode'][$value] : '';
						$response['statusRelease'] =$statusRelease;
						$response['isReactive'] =$isReactive;
						if ($statusRelease=== '1'){
							$paramsDbGetDataLabuDarah = array(
								'cbCariBarcodeKantongDarah' => '1',
								'barcodeKantongDarah' => $noBarcode
							);
							$dataParams = $this->trans_simpan_labu_model->dbGetDataLabuDarah($paramsDbGetDataLabuDarah);
							$response['dataParams'] =$dataParams->row();
							$response['statusLabuDarahKode'] =$dataParams->row()->statusLabuDarahKode;
							$response['statusLokasiLabuDarahKode'] =$dataParams->row()->statusLokasiLabuDarahKode;
							if ($dataParams->row()->statusLabuDarahKode == '1' && intval($dataParams->row()->statusLokasiLabuDarahKode) < 3) {
								// if skrining tidak reaktif lanjutkan insert to simpan labu
								if ($isReactive=== 'false'){
									$output = $this->trans_simpan_labu_model->dbSimpanLabu($dataParams);
									$response['output'] =$output;
								}
							}else {
								$tglTerimaDarah = $dataParams->row()->tanggalTerima;
								$response['output'] = "Labu darah <b> $noBarcode </b> sudah disimpan pada tanggal $tglTerimaDarah.";
							}		
						}
					}
				}
				$response['valid'] = true;
				$response['input'] = $data;
				$response['sukses'] = $dataResult['sukses'];
				$response['msg'] = $dataResult['msg'];
				$response['id'] = $dataResult['id'];
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan no. kantong';
		}
		echo json_encode($response);
	}
	function cetakLabel() {
		$response = array(
			'status' => FALSE,
			'msg' => 'No. labu darah tidak ditemukan.'
		);

		$arrBarcodeKantongDarah = $this->input->post('arrBarcodeKantongDarah');

		if (!empty($arrBarcodeKantongDarah)) {

			$ip = $_SERVER['REMOTE_ADDR'];
			$kodeCetak = 'CETAK_LABEL_BESAR_LABU_DARAH_UPTD';

			$printer = $this->getKodePrinterByKodeCetakDok($ip, $kodeCetak, true);

			if ($printer) {

				$dataPrint = '';

				foreach ($arrBarcodeKantongDarah as $row) {
					$params = array(
						'KODE_LABU' => $row
					);

					$data = $this->trans_product_release_model->getDetailCetakLabelDarah($params);
					if ($data) {					
						$dataPrint .= $this->labelBesarOlahDarahTsc($data);
					}
				}
				// foreach ($arrBarcodeKantongDarah as $row) {
				// 	$params = array(
				// 		'barcodeKantongDarah' => $row
				// 	);

				// 	$data = $this->trans_olah_darah_model->dbGetDataKantongDarah($params);
				// 	if ($data->num_rows() > 0) {
				// 		$parsingData = $data->row_array();
				// 		$statusRelease = $this->trans_product_release_model->getDetKirimLabuDarah($params);
				// 		if ($statusRelease){
				// 			$parsingData['jenisRelease'] =$statusRelease[0]->JENIS_RELEASE;
				// 			$parsingData['volRelease'] =$statusRelease[0]->DTKLDU_VOLUME_VERIF;
				// 		}else{
				// 			$parsingData['jenisRelease'] = '';
				// 			$parsingData['volRelease'] = '';
				// 		}
				// 		if ($parsingData['statusPenerimaan']=== '2'){
				// 			$singleParam = array('KODE_FISIK' =>$parsingData['noKantongDarah']);
				// 			$dataResult = $this->trans_product_release_model->loadDataPendonor($singleParam );			
				// 			if ($dataResult) {			
				// 				$parsingData['golonganDarahRhesusNama'] = $dataResult[0]['GOLONGAN_DARAH_DROP'];
				// 			}
				// 		}							
				// 		$dataPrint .= $this->labelBesarOlahDarahTsc($parsingData);
				// 	// 	$dataPrint .= $this->labelBesarOlahDarahTsc($data->row_array());
				// 	}
				// }

				if (strlen($dataPrint) > 0) {
					$ret = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $dataPrint);
					if ($ret) {
						$response['status'] = TRUE;
						$response['msg'] = "Label labu darah berhasil dicetak";
					} else {
						$response['msg'] = "Terjadi kesalahan saat mengirim perintah cetak ke printer.";
					}
				} else {
					$response['msg'] = "Tidak ada data ditemukan untuk dicetak.";
				}
			} else {
				$response['msg'] = "Komputer yang digunakan (IP: $ip) belum terdaftar untuk melakukan cetak label.";
			}
		} else {
			$response['msg'] = "Kantong darah yang akan dicetak belum disimpan.";
		}

		echo json_encode($response);
	}
		// cetak label besar versi revisi
	function labelBesarOlahDarahTsc($params = array(), $qty = 1) {
		$content = '';

		$noKantongDarah = $params['KODE_FISIK'];
		$barcodeKantongDarah = $params['KODE_LABU'];
		$golonganDarahNama = $params['GOLDAR_RHESUS'];	
		$jenisDarahNama = $params['JENIS_DARAH_NAMA'];
		$tglJamTerima = $params['TGL_PENERIMAAN'];
		$tglJamOlah = $params['TGL_OLAH_DARAH'];
		$tglKadaluarsa = $params['TGL_KADALUARSA'];
		$volumeLabuDarah = !empty($params['VOL_RELEASE']) ? $params['VOL_RELEASE'] . ' ml' :'';
		$suhuSimpan = $params['SUHU_SIMPAN'];
		$jenisRelease = !empty($params['JENIS_RELEASE']) ? $params['JENIS_RELEASE'] :'';
		$isFractionation = !empty($params['FRACTIONATION']) ? $params['FRACTIONATION'] :'';
		// $noKantongDarah = $params['noKantongDarah'];
		// $barcodeKantongDarah = $params['barcodeKantongDarah'];
		// $golonganDarahNama = $params['golonganDarahRhesusNama'];
		// $jenisDarahNama = $params['jenisDarahNama'];
		// $tglJamTerima = $params['tanggalJamTerima'];
		// $tglJamOlah = $params['tanggalJamOlahDarah'];
		// $tglKadaluarsa = $params['tanggalKadaluarsa'];
		// // $volumeLabuDarah = !empty($params['volumeLabuDarahManual']) ? $params['volumeLabuDarahManual'] . ' ml' : $params['volumeLabuDarahTeks'];
		// $volumeLabuDarah = !empty($params['volRelease']) ? $params['volRelease'] . ' ml' :'';
		// // $namaPetugasAftap = $params['namaPetugasAftap'];
		// $suhuSimpan = $params['suhuSimpan'];
		// $jenisRelease = !empty($params['jenisRelease']) ? $params['jenisRelease'] :'';

		$content .= 'SIZE 75 mm,55 mm' . "\n"; //ukuran kertas
		$content .= 'DIRECTION 1' . "\n";
		$content .= 'CLS' . "\n";

		$content .= 'TEXT 20,30,"0",0,8,8,"' . 'No. Kantong:"' . "\n";
		$content .= 'TEXT 140,30,"0",0,12,12,"' . $noKantongDarah . '"' . "\n";
		$content .= 'BARCODE 20,60,"128",90,1,0,3,3,"' . $barcodeKantongDarah . '"' . "\n";
		$content .= 'TEXT 430,60,"0",0,8,8,"' . 'Gol, Rh. D: ' . '"' . "\n";
		$content .= 'TEXT 430,85,"0",0,20,20,"' . $golonganDarahNama . '"' . "\n";
		$content .= 'TEXT 400,150,"0",0,8,8,"' . 'Volume: ' . $volumeLabuDarah . '"' . "\n";
		$content .= 'TEXT 20,185,"0",0,8,8,"' . 'Tanggal Aftap"' . "\n";
		$content .= 'TEXT 170,185,"0",0,8,8,"' . ': ' . $tglJamTerima . '"' . "\n";
		$content .= 'TEXT 20,210,"0",0,8,8,"' . 'Tanggal Olah"' . "\n";
		$content .= 'TEXT 170,210,"0",0,8,8,"' . ': ' . $tglJamOlah . '"' . "\n";
		$content .= 'TEXT 20,235,"0",0,8,8,"' . 'Tanggal Exp."' . "\n";
		$content .= 'TEXT 170,235,"0",0,8,8,"' . ': ' . $tglKadaluarsa . '"' . "\n";
		$content .= 'TEXT 20,270,"0",0,8,8,"' . 'Jenis Darah"' . "\n";
		$content .= 'TEXT 170,270,"0",0,8,8,"' . ':"' . "\n";
		$content .= 'TEXT 185,270,"0",0,12,12,"' . $jenisDarahNama . '"' . "\n";
		$content .= 'TEXT 20,320,"0",0,8,8,"Darah non-reaktif terhadap:"' . "\n";
		$content .= 'TEXT 350,350,"0",0,18,18,"' . $jenisRelease . '"' . "\n";
		$content .= 'TEXT 350,400,"0",0,8,8,"' . $isFractionation . '"' . "\n";

		$refSkrining = $this->trans_olah_darah_model->dbGetRefSkrining();

		if ($refSkrining->num_rows() > 0) {

			$yPosInitJenisDarah = 325;
			$no = 1;
			foreach ($refSkrining->result() as $row) {
				// ganjil
				if ($no % 2 != 0) {
					$yPosInitJenisDarah += 20;
					$xPositionJenisDarah = 20;
				} else {
					$xPositionJenisDarah = 170;
				}
				$jenisDarahNama = $row->jenisDarahNama;
				$content .= 'TEXT ' . $xPositionJenisDarah . ',' . $yPosInitJenisDarah . ',"0",0,8,8,"' . $no . '. ' . $jenisDarahNama . '"' . "\n";

				$no++;
			}
		}

		$yPosInitJenisDarah += 40;

		$content .= 'TEXT 20,' . $yPosInitJenisDarah . ',"0",0,8,8,"Simpan pada Suhu"' . "\n";
		$content .= 'TEXT 170,' . $yPosInitJenisDarah . ',"0",0,8,8,"' . ':"' . "\n";
		$content .= 'TEXT 178,' . $yPosInitJenisDarah . ',"0",0,8,8," ' . $suhuSimpan . '"' . "\n";

		$content .= 'PRINT 1,' . $qty . "\n";

		return $content;
	}
	public function load_data_excel() {
		$this->load->library('excel');
		$response = array(
			'valid' => false,
			'fileName' =>'LAPORAN PRODUCT RELEASE.xls',
			'style' => array(
				'borders' => array(
					'allborders' => array(
						'style' => PHPExcel_Style_Border::BORDER_THIN
					)
				)
			),
			'data' => array(),
			'msg' => ''
		);
		$data = $this->input->post();
		if (!empty($data['kumpulanBarcode'])) {
			$response['valid'] = true;
			$param = array(
				'KUMPULAN_KODE_LABU' => $data['kumpulanBarcode'],
			);		
			$dataResult = $this->trans_product_release_model->getPengirimanKomponenDarahDetail($param);
			if ($dataResult) {
				foreach ($dataResult as $row => $value) {
					$durasi = '';
					if($value->TPLD_DURASI_AFTAP){
						$durasi = $value->TPLD_DURASI_AFTAP." menit";
					}
					$response['data'][] = array(
						($row + 1),
						$value->TGL_STATUS_RELEASE,
						$value->JAM_STATUS_RELEASE,
						$value->DTKLDU_KODE_LABU,
						$value->TPLD_KODE_FISIK,
						$value->GOLDAR_RHESUS,
						$value->TPLD_TGL_PENERIMAAN,
						$durasi,
						$value->TGL_OLAH_DARAH,				
						$value->RJDRH_NAMA,
						$value->DTKLDU_VOLUME_VERIF,
						$value->JENIS_RELEASE,
						$value->DTKLDU_KET_RELEASE,
						$value->PEGAWAI_RELEASE,
						$value->PEGAWAI_CEK,
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		$countData = count($response['data']);
		$this->excel->getActiveSheet()->setCellValue('A1', "UPTD ".RS_NAMA_CAPS."");
		$this->excel->getActiveSheet()->setCellValue('A2', "LAPORAN PRODUCT RELEASE");
		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:O1');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:O2');
		$this->excel->getActiveSheet()->getStyle('A1:O1')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A2:O2')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getStyle('A4:O4')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A4:O4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$rangeBorder = 'A4:' . 'O' . ($countData+4);
		$this->excel->getActiveSheet()->getStyle( $rangeBorder )->applyFromArray($response['style']);

		$this->excel->getActiveSheet()->setCellValue('A4', "No.");
		$this->excel->getActiveSheet()->setCellValue('B4', "Tanggal");
		$this->excel->getActiveSheet()->setCellValue('C4', "Jam");
		$this->excel->getActiveSheet()->setCellValue('D4', "No. Barcode");
		$this->excel->getActiveSheet()->setCellValue('E4', "No. Kantong");
		$this->excel->getActiveSheet()->setCellValue('F4', "Gol. Darah");
		$this->excel->getActiveSheet()->setCellValue('G4', "Tgl & Jam AFTAP");
		$this->excel->getActiveSheet()->setCellValue('H4', "Durasi AFTAP (menit)");
		$this->excel->getActiveSheet()->setCellValue('I4', "Tgl & Jam Olah");		
		$this->excel->getActiveSheet()->setCellValue('J4', "Jenis Komponen");
		$this->excel->getActiveSheet()->setCellValue('K4', "Volume (ml)");
		$this->excel->getActiveSheet()->setCellValue('L4', "Status");	
		$this->excel->getActiveSheet()->setCellValue('M4', "Alasan Hold/Reject");
		$this->excel->getActiveSheet()->setCellValue('N4', "Petugas Release");	
		$this->excel->getActiveSheet()->setCellValue('O4', "Dicek Oleh");

		$this->excel->getActiveSheet()->getStyle('A4:O4')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->fromArray($response['data'], NULL, 'A5');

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

	public function setDefaultVal() {
		$posts = $this->input->post();
		$defaultptgsRelease = '';
		if (isset($posts['defaultptgsRelease'])) {$defaultptgsRelease = $posts['defaultptgsRelease'];}
		$defaultptgsPengecek = '';
		if (isset($posts['defaultptgsPengecek'])) {$defaultptgsPengecek = $posts['defaultptgsPengecek'];}
		$defaultptgsMutu = '';
		if (isset($posts['defaultptgsMutu'])) {$defaultptgsMutu = $posts['defaultptgsMutu'];}
		$defaultDokterUptd = '';
		if (isset($posts['defaultDokterUptd'])) {$defaultDokterUptd = $posts['defaultDokterUptd'];}
		$sessDef = array(
			'defaultptgsRelease'=> $defaultptgsRelease,
			'defaultptgsPengecek' =>$defaultptgsPengecek,
			'defaultptgsMutu'=>$defaultptgsMutu,
			'defaultDokterUptd'=>$defaultDokterUptd,
		);
		$this->session->set_userdata($sessDef);

		return TRUE;
	}
}
