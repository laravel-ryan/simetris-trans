<?php

require_once FCPATH . '/application/libraries/Rest.php';

/**
 * Description of Vclaim
 *
 * @author arbudt
 */
class Vclaim {

	var $urlVclaim = '';
	var $_custId = '';
	var $_custKey = '';
	// var $vclaimVersi = '1.1'; //1.1
	var $vclaimVersi = '2.0'; //2.0
	var $setTimeOut = 60;

	var $classdb;

	//put your code here
	function __construct() {
		Requests::register_autoloader();

		$this->urlVclaim = VCLAIM_BPJS_API;
		$this->_custId = VCLAIM_BPJS_CUST_ID;
		$this->_custKey = VCLAIM_BPJS_CUST_KEY;
		if($this->vclaimVersi == '2.0'){
			$this->urlVclaim = VCLAIM_BPJS_API_V2;
			$this->_custId = VCLAIM_BPJS_CUST_ID;
			$this->_custKey = VCLAIM_BPJS_CUST_KEY;
		}

		$this->classdb = & get_instance();
		$model = array('registrasi/generate_no_peserta_model', 'registrasi/reg_rawat_jalan_model');
		$this->classdb->load->model($model);
	}

	private function generateHeaderVclaim($content_type = 'Application/x-www-form-urlencoded') {
		date_default_timezone_set('UTC');
		$time = strval(time() - strtotime('1970-01-01 00:00:00'));
		$_custId = $this->_custId;
		$_custKey = $this->_custKey;
		$data = $_custId . '&' . $time;

		$signature = hash_hmac('sha256', $data, $_custKey, true);
		$encodedSignature = base64_encode($signature);

		$header = '';
		if (!empty($signature)) {
			$header = array(
				'Accept' => 'application/json',
				'X-cons-id' => $_custId,
				'X-Timestamp' => $time,
				'X-Signature' => $encodedSignature,
				'Content-Type' => $content_type,
				'user_key' => VCLAIM_BPJS_USER_KEY
			);
		}
		return $header;
	}

	private function decryptLzstring($encrypted_string='',$header=''){
		include_once(APPPATH . "libraries/VclaimLzstring.php");
		$VclaimLzstring = new VclaimLzstring();
		$decrypted = $VclaimLzstring->string_decrypt_lzstring($encrypted_string,$header);
		$decompressed = $VclaimLzstring->decompress_lzstring($decrypted);
		$decompressed_array = json_decode($decompressed);
		return $decompressed_array;
	}

	private function createSEPVclaim($dataSEP = array(), $noreg = '') {
		$message = '';
		$dataSep = NULL;
		$logProses = array();
		if (!empty($dataSEP)) {
			if (!empty($this->vclaimVersi)) {
				$url = $this->urlVclaim . 'SEP/' . $this->vclaimVersi . '/insert'; //-->SEP/1.1/insert
			} else {
				$url = $this->urlVclaim . 'SEP/insert';
			}
			$dataJsonSEP['request'] = $dataSEP;
			$jsonSEP = json_encode($dataJsonSEP);
			try {
				$header = $this->generateHeaderVclaim();
				$request = Rest::post($url, $header, $jsonSEP, array('timeout' => $this->setTimeOut));

				$logProses[]['request'] = $request;
				if (!empty($request->body)) {
					$isAdaSep = 0;
					$response = json_decode($request->body);
					if (!empty($response->response)) {
						if($this->vclaimVersi == '2.0'){
							$response->response = $this->decryptLzstring($response->response, $header);
						}
						$dataSep = $response->response;
						if(!empty($dataSep->sep)){
							$isAdaSep = 1;
						}
					}
					if($isAdaSep == 0){
						$messageC = !empty($response->metaData) && isset($response->metaData->code) ? $response->metaData->code : '';
						$messageM = !empty($response->metaData) && !empty($response->metaData->message) ? $response->metaData->message : 'Data SEP tidak ditemukan';
						$message = '(' . $messageC . ')-' . $messageM;
					}
				} else {
					$message = 'Tidak dapat response dari server Bpjs';
				}
				$this->logWSToDb(array(
					'tipe_request' => 'POST',
					'url' => $url,
					'fungsi_server' => 'createSEP Generate_no_peserta.php',
					'fungsi_client' => 'generate sep',
					'parameter_kirim' => $jsonSEP,
					'response' => json_encode($response),
					'user' => $this->session->userdata('userid')
				));
			} catch (Exception $ex) {
				$logProses[] = $ex->getMessage();
				$logProses[] = $ex->getTraceAsString();
				$message = 'Tidak terhubung dengan service BPJS. Hubungi Administrator';
				$this->logWSToDb(array(
					'tipe_request' => 'POST',
					'url' => $url,
					'fungsi_server' => 'createSEP Generate_no_peserta.php',
					'fungsi_client' => 'generate sep',
					'parameter_kirim' => $jsonSEP,
					'response' => $ex->getMessage(),
					'user' => $this->session->userdata('userid')
				));
			}
		} else {
			$message = 'Nomor peserta bpjs harus diisi';
		}
		return array(
			'data' => $dataSep,
			'message' => $message,
			'log' => $logProses
		);
	}

	protected function createSepUnixVClaim($dataSEP, $noReg, &$logProses) {
		$maxLoop = 3;
		$noSep = NULL;
		$tglSepBridging = NULL;
		$message = '';
		$reReq = TRUE;
		$i = 0;
		while (empty($noSep) && $i < $maxLoop && $reReq == TRUE) {
			$requestSEP = $this->createSEPVclaim($dataSEP, $noReg);
			$logProses[]['create_sep'] = $requestSEP;
			if (!empty($requestSEP['data'])) {
				if (!empty($requestSEP['data']->sep)) {
					$infoSEP = $requestSEP['data']->sep;
					$noSep = $infoSEP->noSep;
					$tglSepBridging = !empty($infoSEP->tglSep) ? strval($infoSEP->tglSep) : '';
					if ($this->generate_no_peserta_model->isExistSep($noSep) == TRUE) {
						$noSep = NULL;
					}
				} else {
					$reReq = FALSE;
					$message = !empty($requestSEP['message']) ? $requestSEP['message'] : 'Gagal request SEP';
				}
			} else {
				$reReq = FALSE;
				$message = !empty($requestSEP['message']) ? $requestSEP['message'] : 'Terjadi masalah saat request SEP';
			}
			$i++;
		}
		return array(
			'sep' => $noSep,
			'tglSep' => $tglSepBridging,
			'message' => $message
		);
	}

	public function getDataDpjpVclaim($params = array()) {
		$message = '';
		$dataList = NULL;
		$logProses = array();
		$urlGET = '';

		$pelayanan = !empty($params['pelayanan']) ? $params['pelayanan'] : '';
		$tanggal = !empty($params['tanggal']) ? $params['tanggal'] : date('Y-m-d');
		$spesialis = !empty($params['spesialis']) ? $params['spesialis'] : '';
		if (!empty($spesialis)) {
			$urlGET = $this->urlVclaim . 'referensi/dokter/pelayanan/' . $pelayanan . '/tglPelayanan/' . $tanggal . '/Spesialis' . '/' . $spesialis;
			try {
				$header = $this->generateHeaderVclaim();
				$request = Rest::get($urlGET, $header, array('timeout' => $this->setTimeOut));
				$logProses[]['request'] = $request;
				if (!empty($request->body)) {
					$response = json_decode($request->body);
					if (!empty($response->response)) {
						if($this->vclaimVersi == '2.0'){
							$response->response = $this->decryptLzstring($response->response, $header);
						}
						if (!empty($response->response->list)) {
							$dataList = $response->response->list;
						} else {
							$messageC = !empty($response->metaData) && isset($response->metaData->code) ? $response->metaData->code : '';
							$messageM = !empty($response->metaData) && !empty($response->metaData->message) ? $response->metaData->message : 'Rujukan tidak ditemukan';
							$message = '(' . $messageC . ')-' . $messageM;
						}
					} else {
						$messageC = !empty($response->metaData) && isset($response->metaData->code) ? $response->metaData->code : '';
						$messageM = !empty($response->metaData) && !empty($response->metaData->message) ? $response->metaData->message : 'Rujukan tidak ditemukan';
						$message = '(' . $messageC . ')-' . $messageM;
					}
				} else {
					$message = 'Tidak dapat response dari server Bpjs';
				}
			} catch (Exception $ex) {
				$logProses[] = $ex->getMessage();
				$logProses[] = $ex->getTraceAsString();
				$message = 'Tidak terhubung dengan service BPJS. Hubungi Administrator';
			}
		} else {
			$message = 'Nomor peserta bpjs harus diisi';
		}
		return array(
			'data' => $dataList,
			'message' => $message,
			'log' => $logProses,
			'url' => $urlGET
		);
	}

	public function getDataRujukanVclaim($params = array()) {
		$message = '';
		$dataRujukan = NULL;
		$logProses = array();
		$urlGET = '';

		$nomor = !empty($params['nomor']) ? $params['nomor'] : '';
		$jenis = !empty($params['jenis']) ? $params['jenis'] : 'noRujukan';
		if (!empty($nomor)) {
			switch ($jenis) {
				case 'nokep':
				$urlGET = $this->urlVclaim . 'Rujukan/RS/Peserta/' . $nomor;
				break;
				case 'rujukan':
				$urlGET = $this->urlVclaim . 'Rujukan/RS/' . $nomor;
				break;
				case 'nokepPcare':
				$urlGET = $this->urlVclaim . 'Rujukan/Peserta/' . $nomor;
				break;
				case 'rujukanPcare':
				$urlGET = $this->urlVclaim . 'Rujukan/' . $nomor;
				break;
				case 'nokepList':
				$urlGET = $this->urlVclaim . 'Rujukan/RS/List/Peserta/' . $nomor;
				break;
				case 'nokepListPcare':
				$urlGET = $this->urlVclaim . 'Rujukan/List/Peserta/' . $nomor;
				break;
			}
			try {
				$header = $this->generateHeaderVclaim();
				$request = Rest::get($urlGET, $header, array('timeout' => $this->setTimeOut));
				$logProses[]['request'] = $request;
				if (!empty($request->body)) {
					$response = json_decode($request->body);
					if (!empty($response->response)) {
						if($this->vclaimVersi == '2.0'){
							$response->response = $this->decryptLzstring($response->response, $header);
						}
						if (!empty($response->response->rujukan)) {
							$dataRujukan = $response->response->rujukan;
						} else {
							$messageC = !empty($response->metaData) && isset($response->metaData->code) ? $response->metaData->code : '';
							$messageM = !empty($response->metaData) && !empty($response->metaData->message) ? $response->metaData->message : 'Rujukan tidak ditemukan';
							$message = '(' . $messageC . ')-' . $messageM;
						}
					} else {
						$messageC = !empty($response->metaData) && isset($response->metaData->code) ? $response->metaData->code : '';
						$messageM = !empty($response->metaData) && !empty($response->metaData->message) ? $response->metaData->message : 'Rujukan tidak ditemukan';
						$message = '(' . $messageC . ')-' . $messageM;
					}
				} else {
					$message = 'Tidak dapat response dari server Bpjs';
				}
			} catch (Exception $ex) {
				$logProses[] = $ex->getMessage();
				$logProses[] = $ex->getTraceAsString();
				$message = 'Tidak terhubung dengan service BPJS. Hubungi Administrator';
			}
		} else {
			$message = 'Nomor rujukan/peserta bpjs harus diisi';
		}
		return array(
			'data' => $dataRujukan,
			'message' => $message,
			'log' => $logProses,
			'url' => $urlGET
		);
	}

	public function getDataSEPvclaim($noSep) {
		$data = array(
			'data' => NULL,
			'message' => NULL,
			'report' => ''
		);
		if (!empty($noSep)) {
			$header = $this->generateHeaderVclaim();
			$url = $this->urlVclaim . 'SEP/' . $noSep;
			try {
				$request = Requests::get($url, $header, array('timeout' => $this->setTimeOut));
				$data['report'] = $request;
				if (!empty($request->status_code)) {
					if ($request->status_code == '200') {
						if (!empty($request->body)) {
							$response = json_decode($request->body);
							if ($response->metaData->code == '200') {
								if (!empty($response->response)) {
									if($this->vclaimVersi == '2.0'){
										$response->response = $this->decryptLzstring($response->response, $header);
									}
									$jenisKelamin = strval($response->response->peserta->kelamin);
									$namaPasien = strval($response->response->peserta->nama);
									$noKartu = strval($response->response->peserta->noKartu);
									$noRm = strval($response->response->peserta->noMr);
									$noRujukan = strval($response->response->noRujukan);
									$tglLahir = strval($response->response->peserta->tglLahir);
									$tglPelayanan = strval($response->response->tglSep);
									$pelayanan = strval($response->response->jnsPelayanan);
									$kodePPK1 = ''; //strval($response->response->peserta->provUmum->kdProvider); //
									$namaPPK1 = ''; //strval($response->response->peserta->provUmum->nmProvider); //
									$jenisPeserta = strval($response->response->peserta->jnsPeserta);
									$poli = strval($response->response->poli);
									$noSep = strval($response->response->noSep);
									$data['data']['namaPasien'] = $namaPasien;
									$data['data']['noRm'] = $noRm;
									$data['data']['noKartu'] = $noKartu;
									$data['data']['tanggalLahir'] = $tglLahir;
									$data['data']['tanggalPelayanan'] = $tglPelayanan;
									$data['data']['noRujukan'] = $noRujukan;
									$data['data']['kodeJenisKelamin'] = $jenisKelamin;
									if (strtoupper($jenisKelamin) == 'L') {
										$data['data']['jenisKelamin'] = 'Laki-laki';
									} else {
										$data['data']['jenisKelamin'] = 'Perempuan';
									}
									$data['data']['kodePelayanan'] = '';
									$data['data']['jenisPelayanan'] = $pelayanan;
									$data['data']['kodePPK1'] = $kodePPK1;
									$data['data']['namaPPK1'] = $namaPPK1;
									$data['data']['jenisPeserta'] = $jenisPeserta;
									$data['data']['poli'] = $poli;
									$data['data']['noSep'] = $noSep;
									$data['data']['catatan'] = strval($response->response->catatan);
									$data['response'] = $response->response;
								} else {
									$data['message'] = !empty($response->metaData) && !empty($response->metaData->message) ? $response->metaData->message : 'No SEP tidak ditemukan';
								}
							} else {
								$data['message'] = !empty($response->metaData) && !empty($response->metaData->message) ? $response->metaData->message . '( ' . $response->metaData->code . ' )' : 'Data SEP tidak ditemukan';
							}
						} else {
							$data['message'] = 'Tidak ada response dari service BPJS. Hubungi Administrator';
						}
					} else {
						$data['message'] = 'No SEP salah';
					}
				} else {
					$data['message'] = 'Respons dari service BPJS tidak sesuai format. Hubungi Administrator';
				}
			} catch (Exception $exc) {
				$data['report'] .= $exc->getMessage();
				$data['report'] .= $exc->getTraceAsString();
				$data['message'] = 'Tidak terhubung dengan service BPJS. Hubungi Administrator';
			}
		} else {
			$data['message'] = 'No SEP kosong';
		}
		return $data;
	}

	public function createSEP(){

	}

	public function generate(){

		$noRujukanSep = '';
		$noRm = '';


		$updateRujukan = array();
		$poliRujukanAsal = '';
		$poliMapping = '';
		$asalRujukanSepPcare = '';

		$requestRujukan = $this->getDataRujukanVclaim(array('nomor' => $noRujukanSep, 'jenis' => 'rujukan'));
		$logProses[]['request_rujukan'] = $requestRujukan;
		if (empty($requestRujukan['data'])) {
			$requestRujukan = $this->getDataRujukanVclaim(array('nomor' => $noRujukanSep, 'jenis' => 'rujukanPcare'));
			$logProses[]['request_rujukan_pcare'] = $requestRujukan;
			if (empty($requestRujukan['data'])) {
				
			} else {
				$asalRujukanSepPcare = '1';
			}
		}

		$isRujukanInternalPascaIrna = 0;
		$kunjPascaIrna = NULL;
		if (empty($requestRujukan['data']) && !empty($noRujukanSep) && strpos($noRujukanSep, KODE_RS) >= 0) {
			$kunjPascaIrna = $this->generate_no_peserta_model->dataKunjSebelum(array('noRm' => $noRm, 'pelayanan' => JNS_PLY_INAP, 'dayBack' => 90,'SEP' => $noRujukanSep));
			if (!empty($kunjPascaIrna)) {
				$logProses[]['kunj_pasca_irna_sebelum'] = $kunjPascaIrna;
				$isRujukanInternalPascaIrna = 1;
				$tglRujukSep = $kunjPascaIrna->TGL_KUNJUNGAN;
				$updateRujukan['tglRujukan'] = $tglRujukSep;

				$kodePpkrs = KODE_RS;
				$asalRujukanSep = $this->main_model->jenisPpkrsVclaim($kodePpkrs);
				$updateRujukan['kodePpkrs'] = $kodePpkrs;

				$noRujukanSep = substr($kunjPascaIrna->NO_SEP, 0, 19);
				$updateRujukan['noRujukan'] = $noRujukanSep;
			}
		}

		if (!empty($requestRujukan['data']) || $isRujukanInternalPascaIrna == 1) {
			if($isRujukanInternalPascaIrna == 0){
				$rujukan = $requestRujukan['data'];
				if (!empty($rujukan->tglKunjungan)) {
					$tglRujukSep = $rujukan->tglKunjungan;
					$updateRujukan['tglRujukan'] = $tglRujukSep;
				}
				if (!empty($rujukan->provPerujuk) && !empty($rujukan->provPerujuk->kode)) {
					$kodePpkrs = $rujukan->provPerujuk->kode;
					$asalRujukanSep = $this->main_model->jenisPpkrsVclaim($kodePpkrs);
					$updateRujukan['kodePpkrs'] = $kodePpkrs;
				}
				if (!empty($rujukan->poliRujukan) && !empty($rujukan->poliRujukan->kode)) {
					$poliRujukanAsal = $rujukan->poliRujukan->kode;
				}
				if (!empty($rujukan->noKunjungan)) {
								//$noRujukanSep = $rujukan->noKunjungan;
								//$updateRujukan['noRujukan'] = $noRujukanSep;
				}
				if (!empty($rujukan->diagnosa) && !empty($rujukan->diagnosa->kode) && empty($diagnosa)) {
					$diagnosa = $rujukan->diagnosa->kode;
				}

				if (!empty($asalRujukanSepPcare)) {
								//$asalRujukanSep = $asalRujukanSepPcare;
				}
			}


			$jnsPelayananSEP = $this->main_model->mapPelayananAskes($jenisPelayanan);
			$klsRawatSEP = $this->main_model->mapKelasAskes($kelas);

			$penjamin = '2';
			$kolasiLaka = '';
			$statusPenyebabSakit = '0';
			$tglLaka = '';
			$ketLaka = '';
			$kodeLakaProv = '';
			$kodeLakaKab = '';
			$kodeLakaKec = '';
			if ($jenisPelayanan == JNS_PLY_JALAN) {
				$statusPenyebabSakit = '0';
				$penjamin = '2';
			} else {
				if ($penyebabSakit == '02') {
					$statusPenyebabSakit = '1';
					$penjamin = '1,2';
					$kolasiLaka = !empty($dataKunjungan->LOKASI_LAKA) ? $dataKunjungan->LOKASI_LAKA : '';
					$tglLaka = !empty($dataKunjungan->TGL_LAKA) ? $dataKunjungan->TGL_LAKA : '';
					$ketLaka = !empty($dataKunjungan->LOKASI_LAKA) ? $dataKunjungan->LOKASI_LAKA : '';
					$kodeLakaProv = '13';
					$kodeLakaKab = '0179';
					$kodeLakaKec = '2341';
				}
			}

			/**
			 * ambil dokter jaga by instalasi jika dokter residen atau tidak dapat dokter
			 * 
			 * */
			if ($dataKunjungan->IS_RESIDEN == '1' || empty($kodeDpjp) || empty($kodeDpjpBpjs)) {
				$poliMapping = $poliRujukanAsal;
				$dokterSpesialis = $this->generate_no_peserta_model->mapDokterSpesialis(array('instalasi' => $instalasi, 'spesialis' => $poliRujukanAsal, 'urutan' => 1));
				if (!empty($dokterSpesialis)) {
					$kodeDpjp = $dokterSpesialis->MST_PEGAWAI_MPG_KODE;
					$kodeDpjpBpjs = $dokterSpesialis->MDBPJS_KODE_BPJS;
					$logProses[]['maping_pdpjp_by_poli'] = $dokterSpesialis;
				}
			}

			if (empty($kodeDpjp) || empty($kodeDpjpBpjs)) {
				$poliMapping = $poliRujukanAsal;
				$requestDpjp = $this->getDataDpjpVclaim(array('pelayanan' => $jnsPelayananSEP, 'tanggal' => date('Y-m-d'), 'spesialis' => $poliRujukanAsal));
				$logProses[]['request_dpjp'] = $requestDpjp;
				if (!empty($requestDpjp['data'])) {
					$index = rand(0, (count($requestDpjp['data']) - 1));
					if (!empty($requestDpjp['data'][$index]) && !empty($requestDpjp['data'][$index]->kode)) {
						$kodeDpjpBpjs = $requestDpjp['data'][$index]->kode;
					}
				}
			}

			if ($jenisPelayanan == JNS_PLY_DARURAT) {
				$poliMapping = 'IGD';
			}else if ($jenisPelayanan == JNS_PLY_INAP) {
				$poliMapping = $this->main_model->mapSMFAskes($kodeSmfSep);
			}else{
				if(empty($poliMapping)){
					$poliMapping = $this->main_model->mapInstalasiAskes($instalasi, $kodeDpjp);
					$logProses[]['mapping_poli_instalasi_dpjp_param'] = $instalasi."#".$kodeDpjp;
					$logProses[]['mapping_poli_instalasi_dpjp'] = $poliMapping;
				}
			}
			$poliTujuanSEP = $poliMapping;
			$logProses[]['poliTujuan'] = $poliTujuanSEP;

			$dpjpLayan = $kodeDpjpBpjs;

			$noSuratKontrol = '';
			$dpjpSuratKontrol = '';

			$tujuanKunj = '0';
			$flagProcedure = '';
			$kdPenunjang = '';
			$assesmentPel = '';

			if ($jenisPelayanan == JNS_PLY_JALAN) {

			}
			if($poliTujuanSEP == 'HDL'){
				$tujuanKunj = '1';
				$flagProcedure = '1';
				$kdPenunjang = '12';
				$assesmentPel = '';
			}else{
				$tujuanKunj = '0';
				$flagProcedure = '';
				$kdPenunjang = '';
				$assesmentPel = '';
			}

			$isAdaKunjunganLainHariIni = 0;
			$isSuratKontrol = 0;
			$sepSuratKontrol = NULL;
			$poli_tujuan_kontrol = '';
			$sep_kunjungan_terakhir = NULL;
			if(!empty($kunjPascaIrna) && $isRujukanInternalPascaIrna == 1){
				$isSuratKontrol = 1;
				$sepSuratKontrol = $kunjPascaIrna->NO_SEP;
				$poli_tujuan_kontrol = $poliTujuanSEP;
			}else{
				$sep_kunjungan_terakhir = $this->reg_rawat_jalan_model->getKunjunganBPJSTerakhir(array('norm'=> $noRm,'no_rujukan'=> $noRujukanSep, 'not_noreg' => $noReg, 'result_list' => 1));
				$logProses[]['report_kunjungan_terakhir'] = $sep_kunjungan_terakhir;

				if(!empty($sep_kunjungan_terakhir)){
					$sep_kunj_end = $sep_kunjungan_terakhir[0];
					if ($sep_kunj_end->TGL_REGISTRASI == date('Y-m-d')) {
									$assesmentPel = '4'; //SEP baru akan sama dengan tadi
									$logProses[]['report_sep_sebelumnya_hari_ini_assesmen_4'] = $assesmentPel;
									$tujuanKunj = '2';
									$isAdaKunjunganLainHariIni = 1;
								}

								if($isAdaKunjunganLainHariIni == 0){
									$jumlahKunj = count($sep_kunjungan_terakhir);
									if($jumlahKunj > 1){
										$i = 0;
										while(($i < $jumlahKunj) && ($i < 10) && $isSuratKontrol == 0){/** 10 = nilai stop **/
											$sep_kunj_loop = $sep_kunjungan_terakhir[$i];

											if(!empty($sep_kunj_loop->SEP)){
												$sep_lop = $sep_kunj_loop->SEP;

												$dokterDpjpSepSebelum = '';
												$poliTujuanSepSebelum = '';
												$dataSepSebelum = $this->updateSEP(array('no_sep' => $sep_lop, 'modul_pengirim' => 'IRJ_LOKET', 'poli_tujuan_kontrol' => $poli_tujuan_kontrol));
												$logProses[]['report_sep_sebelumnya_'.$sep_lop] = $dataSepSebelum;
												if(!empty($dataSepSebelum)){
													$dokterDpjpSepSebelum = !empty($dataSepSebelum->kodeDPJP)?$dataSepSebelum->kodeDPJP:'';
													$poliTujuanSepSebelum = !empty($dataSepSebelum->kodePoli)?$dataSepSebelum->kodePoli:'';

													if(!empty($dokterDpjpSepSebelum) && !empty($poliTujuanSepSebelum) && ($poliTujuanSepSebelum == $poliTujuanSEP)){
														$isSuratKontrol = 1;
														$sepSuratKontrol = $sep_lop;
													}
												}
											}
											$i++;
										}
									}else{
										$isSuratKontrol = 1;
										$sepSuratKontrol = $sep_kunj_end->SEP;
									}
								}
							}

							if (!empty($sep_kunjungan_terakhir) && !empty($sep_kunjungan_terakhir->SEP)) {
								if ($sep_kunjungan_terakhir->TGL_REGISTRASI == date('Y-m-d')) {
									$assesmentPel = '4'; //SEP baru akan sama dengan tadi
									$logProses[]['report_sep_sebelumnya_hari_ini_assesmen_4'] = $assesmentPel;
									$tujuanKunj = '2';
								}else{
									$isSuratKontrol = 1;
									$sepSuratKontrol = $sep_kunjungan_terakhir->SEP;
								}
							}
						}
						if($isSuratKontrol == 1 && !empty($sepSuratKontrol)){
							$logProses[]['report_sep_sebelumnya_terpilih'] = $sepSuratKontrol;
							/**
							 * cek apakah poli tujuan sama dengan poli sebelumnya atau pasca rawat inap
							 * 
							 **/
							$dokterDpjpSepSebelum = '';
							$poliTujuanSepSebelum = '';
							$dataSepSebelum = $this->updateSEP(array('no_sep' => $sepSuratKontrol, 'modul_pengirim' => 'IRJ_LOKET', 'poli_tujuan_kontrol' => $poli_tujuan_kontrol));
							$logProses[]['report_sep_sebelumnya'] = $dataSepSebelum;
							if(!empty($dataSepSebelum)){
								$dokterDpjpSepSebelum = !empty($dataSepSebelum->kodeDPJP)?$dataSepSebelum->kodeDPJP:'';
								$poliTujuanSepSebelum = !empty($dataSepSebelum->kodePoli)?$dataSepSebelum->kodePoli:'';
							}
							if(!empty($dokterDpjpSepSebelum) && !empty($poliTujuanSepSebelum) && (($poliTujuanSepSebelum == $poliTujuanSEP) || $isRujukanInternalPascaIrna == 1)){
								$param_surat_kontrol = array(
									'sep' => $sepSuratKontrol,
									'kode_dokter_bpjs' => $dpjpLayan,
									'kode_poli_bpjs' => $poliTujuanSEP,
									'tgl_rencana_kontrol' => date('Y-m-d')
								);
								$logProses[]['report_insert_surat_kontrol_params'] = $param_surat_kontrol;
								$nomor_surat_kontrol_bpjs = $this->insertRencanaKontrolBPJS($param_surat_kontrol);
								$logProses[]['report_insert_surat_kontrol'] = $nomor_surat_kontrol_bpjs;
								$this->logWSToDb(array(
									'tipe_request' => 'GET',
									'url' => '',
									'fungsi_server' => 'insertRencanaKontrolBPJS reg_rawat_jalan.php line '.__LINE__,
									'fungsi_client' => 'insert rencana kontrol bpjs',
									'parameter_kirim' => json_encode($param_surat_kontrol),
									'response' => json_encode($nomor_surat_kontrol_bpjs),
									'user' => $this->session->userdata('userid'),
								));

								$arrMsgSuratKontrolReRun = array(
									"Dokter tidak ditemukan"
								);
								if(!empty($nomor_surat_kontrol_bpjs['message']) && in_array($nomor_surat_kontrol_bpjs['message'], $arrMsgSuratKontrolReRun)){
									$requestDpjp = $this->getDataDpjpVclaim(array('pelayanan' => $jnsPelayananSEP, 'tanggal' => date('Y-m-d'), 'spesialis' => $poliTujuanSEP));
									$logProses[]['request_dpjp'] = $requestDpjp;
									if (!empty($requestDpjp['data'])) {
										$index = rand(0, (count($requestDpjp['data']) - 1));
										if (!empty($requestDpjp['data'][$index]) && !empty($requestDpjp['data'][$index]->kode)) {
											$dpjpLayan = $requestDpjp['data'][$index]->kode;
										}
									}
									$param_surat_kontrol = array(
										'sep' => $sepSuratKontrol,
										'kode_dokter_bpjs' => $dpjpLayan,
										'kode_poli_bpjs' => $poliTujuanSEP,
										'tgl_rencana_kontrol' => date('Y-m-d')
									);

									$logProses[]['report_insert_surat_kontrol_params_2'] = $param_surat_kontrol;
									$nomor_surat_kontrol_bpjs = $this->insertRencanaKontrolBPJS($param_surat_kontrol);
									$logProses[]['report_insert_surat_kontrol_2'] = $nomor_surat_kontrol_bpjs;
									$this->logWSToDb(array(
										'tipe_request' => 'GET',
										'url' => '',
										'fungsi_server' => 'insertRencanaKontrolBPJS reg_rawat_jalan.php line '.__LINE__,
										'fungsi_client' => 'insert rencana kontrol bpjs',
										'parameter_kirim' => json_encode($param_surat_kontrol),
										'response' => json_encode($nomor_surat_kontrol_bpjs),
										'user' => $this->session->userdata('userid'),
									));
								}
								
								$arrMsgSuratKontrolStop = array(
									"Gagal simpan! Sudah Diterbitkan Rencana Kunjungan Kontrol Di Tanggal Yang Sama.",
									"Gagal simpan! Nomor SEP Sudah pernah digunakan!."
								);
								if(!empty($nomor_surat_kontrol_bpjs['message']) && in_array($nomor_surat_kontrol_bpjs['message'], $arrMsgSuratKontrolStop)){
									$no_surat_kontrol_dari_log = $this->reg_rawat_jalan_model->getLastSuratKontroldariLog(array('no_kartu_bpjs'=> $noKartu));
									$logProses[]['report_surat_kontrol_log'] = $no_surat_kontrol_dari_log;
									
									$noSuratKontrol = !empty($no_surat_kontrol_dari_log->NO_SURAT_KONTROL_BPJS) ? $no_surat_kontrol_dari_log->NO_SURAT_KONTROL_BPJS : '';
									$dpjpTujuanSuratKontrol = !empty($no_surat_kontrol_dari_log->KODE_DOKTER) ? $no_surat_kontrol_dari_log->KODE_DOKTER : '';
									$poliTujuanSuratKontrol = !empty($no_surat_kontrol_dari_log->KODE_POLI) ? $no_surat_kontrol_dari_log->KODE_POLI : '';

									$getListSuratKontrol = $this->getListSuratKontrolBPJS(array('noKartu' => $noKartu, 'modul_pengirim' => 'IRJ_LOKET'));
									$logProses[]['report_surat_kontrol_bpjs'] = $getListSuratKontrol;

									if(empty($noSuratKontrol)){
										$getListSuratKontrol = $this->getListSuratKontrolBPJS(array('noKartu' => $noKartu, 'modul_pengirim' => 'IRJ_LOKET'));
										$logProses[]['report_surat_kontrol_bpjs'] = $getListSuratKontrol;
										if(!empty($getListSuratKontrol['response']) && !empty($getListSuratKontrol['response'][0])) {
											$suratBpjs = $getListSuratKontrol['response'][0];

											$noSuratKontrol = !empty($suratBpjs->noSuratKontrol) ? $suratBpjs->noSuratKontrol : '';
											$dpjpTujuanSuratKontrol = $dpjpLayan;
											$poliTujuanSuratKontrol = $poliTujuanSEP;
										}
									}

									if($dpjpTujuanSuratKontrol != $dpjpLayan){
										/**
										 * updte surat kontrol
										 * */
										// $param_surat_kontrol = array(
										// 	'noSuratKontrol' => $noSuratKontrol,
										// 	'sep' => $sepSuratKontrol,
										// 	'kode_dokter_bpjs' => $dpjpLayan,
										// 	'kode_poli_bpjs' => $poliTujuanSEP,
										// 	'tgl_rencana_kontrol' => date('Y-m-d'),
										// 	'modul_pengirim' => 'IRJ_LOKET'
										// );

										// $logProses[]['report_insert_surat_kontrol_params_3'] = $param_surat_kontrol;
										// $nomor_surat_kontrol_bpjs = $this->insertRencanaKontrolBPJS($param_surat_kontrol);
										// $logProses[]['report_insert_surat_kontrol_3'] = $nomor_surat_kontrol_bpjs;
										// $this->logWSToDb(array(
										// 	'tipe_request' => 'GET',
										// 	'url' => '',
										// 	'fungsi_server' => 'insertRencanaKontrolBPJS reg_rawat_jalan.php line '.__LINE__,
										// 	'fungsi_client' => 'insert rencana kontrol bpjs',
										// 	'parameter_kirim' => json_encode($param_surat_kontrol),
										// 	'response' => json_encode($nomor_surat_kontrol_bpjs),
										// 	'user' => $this->session->userdata('userid'),
										// ));
									}
									if($poliTujuanSuratKontrol == $poliTujuanSEP){
										$dpjpLayan = $dpjpTujuanSuratKontrol;
									}
									$tujuanKunj = '2';
									$kdPenunjang = '';
									$assesmentPel = '5';
									$dpjpSuratKontrol = $dokterDpjpSepSebelum;
								} else {
									$noSuratKontrol = !empty($nomor_surat_kontrol_bpjs['response']->noSuratKontrol) ? $nomor_surat_kontrol_bpjs['response']->noSuratKontrol : '';
									// $dpjpLayan = $kodeDpjpBpjs;
									$tujuanKunj = '2';
									$kdPenunjang = '';
									$assesmentPel = '5';
									$dpjpSuratKontrol = $dokterDpjpSepSebelum;
								}
								if($isRujukanInternalPascaIrna == 1){
									$assesmentPel = '';
								}
							}else{
								if(!empty($sep_kunjungan_terakhir) && ($poliTujuanSepSebelum != $poliTujuanSEP)){
									$tujuanKunj = '2';
									$assesmentPel = '5';
								}
							}
						}

						if($isSuratKontrol == 0 && empty($sep_kunjungan_terakhir) ){
							$logProses[]['report_kunj_sebelumnya_null_tidak_kontrol'] = 1;

							if($poliTujuanSEP != $poliRujukanAsal){
								$logProses[]['report_poli_tujuan_beda_poli_asal_rujukan'] = 1;
								$poliTujuanSEP = $poliRujukanAsal;
								$requestDpjp = $this->getDataDpjpVclaim(array('pelayanan' => $jnsPelayananSEP, 'tanggal' => date('Y-m-d'), 'spesialis' => $poliTujuanSEP));
								$logProses[]['request_dpjp'] = $requestDpjp;
								if (!empty($requestDpjp['data'])) {
									$index = rand(0, (count($requestDpjp['data']) - 1));
									if (!empty($requestDpjp['data'][$index]) && !empty($requestDpjp['data'][$index]->kode)) {
										$dpjpLayan = $requestDpjp['data'][$index]->kode;
										$logProses[]['report_dpjp_acak_by_poli_rujukan_asal'] = 1;
									}
								}
							}
						}
						
						$dataSEP = array();
						$dataSEP['t_sep'] = array(
							'noKartu' => $noKartu,
							'tglSep' => $tglRegSep,
							'ppkPelayanan' => !empty($kodeRs) ? $kodeRs : '0',
							'jnsPelayanan' => $jnsPelayananSEP,
							'klsRawat' => $klsRawatSEP,
							'klsRawat' => array(
								'klsRawatHak' => $klsRawatSEP,
								'klsRawatNaik' => '',
								'pembiayaan' => '',
								'penanggungJawab' => ''
							),
							'noMR' => $noRm,
							'rujukan' => array(
								'asalRujukan' => $asalRujukanSep,
								'tglRujukan' => !empty($tglRujukSep) ? $tglRujukSep : '',
								'noRujukan' => str_pad($noRujukanSep, 19, '0', STR_PAD_LEFT),
								'ppkRujukan' => !empty($kodePpkrs) ? $kodePpkrs : '0',
							),
							'catatan' => $catatan,
							'diagAwal' => $diagnosa,
							'poli' => array(
								'tujuan' => $poliTujuanSEP,
								'eksekutif' => '0'
							),
							'cob' => array(
								'cob' => '0'
							),
							'katarak' => array(
								'katarak' => '0'
							),
							'jaminan' => array(
								'lakaLantas' => $statusPenyebabSakit,
								'noLP' => '',
								'penjamin' => array(
									'penjamin' => $penjamin,
									'tglKejadian' => $tglLaka,
									'keterangan' => $ketLaka,
									'suplesi' => array(
										'suplesi' => '0',
										'noSepSuplesi' => '',
										'lokasiLaka' => array(
											'kdPropinsi' => $kodeLakaProv,
											'kdKabupaten' => $kodeLakaKab,
											'kdKecamatan' => $kodeLakaKec
										)
									)
								)
							),
							'tujuanKunj' => $tujuanKunj,
							'flagProcedure' => $flagProcedure,
							'kdPenunjang' => $kdPenunjang,
							'assesmentPel' => $assesmentPel,
							'skdp' => array(
								'noSurat' => $noSuratKontrol,
								'kodeDPJP' => $dpjpSuratKontrol
							),
							'dpjpLayan' => $dpjpLayan,
							'noTelp' => $noTelp,
							'user' => RS_NAMA
						);

						$arrMsgStop = array(
							'(0)-Status : NON AKTIF KARNA PREMI',
							'(201)-Surat Rujukan ini Masa Berlaku Habis,Maksimal 3(tiga) bulan dari tanggal rujukan.Silahkan ke Faskes Perujuk Untuk Perbarui Rujukan',
							'(201)-No.Kartu Tidak Sama Dengan Data Rujukan'
						);
						$arrMsgPasca = array(
							'(201)-No.Rujukan Harus Diisi No.SEP Pasca Rawat Inap RS Setempat',
							'(201)-Asal rujukan Harus Diisi 2 (Rujukan Dari RS), karena pasien dari pasca rawat inap '
						);

						$arrMsgTujuanKunjungan = array(
							"(201)-tujuanKunj tidak sesuai"
						);
						$arrMsgAssementPel = array(
							"(201)-assesmentPel tidak sesuai"
						);
						$arrMsgDpjp = array(
							'(201)-Dokter DPJP Tidak Ada atau masa berlaku SIP sudah habis atau cek DPJP Spesialis/Subspesialis sebelumnya',
							'(201)-Spesialis atau SubSpesialis Tidak Dikenal',
							'(201)-Kode DPJP Tidak Sesuai (kodeDPJP terdapat kombinasi huruf), Merupakan Kunjungan ke 1"',
							'(201)-Kode DPJP Tidak Sesuai (kodeDPJP terdapat kombinasi huruf), Merupakan Kunjungan ke 2',
							'(201)-Kode DPJP Tidak Sesuai (kodeDPJP terdapat kombinasi huruf), Merupakan Kunjungan ke 3',
							"(201)-Dokter DPJP Layan Tidak Ada atau masa berlaku SIP sudah habis atau cek DPJP Spesialis-Subspesialis sebelumnya"
						);

						$arrMsgDpjpLayan = array(
							"(201)-Dokter DPJP Layan Tidak Ada atau masa berlaku SIP sudah habis atau cek DPJP Spesialis-Subspesialis sebelumnya",
							"(201)-dpjpLayan tidak sesuai dengan Poli Tujuan"
						);

						$arrMsgFlagProcedure = array(
							"(201)-flagProcedure tidak sesuai"
						);
						
						/*
						 * get data peserta
						 */
						$requestPeserta = $this->getDataPesertaVclaim(array('nomor' => $noKartu));
						$logProses[]['request_peserta'] = $requestPeserta;
						if (!empty($requestPeserta['data'])) {
							$dataPeserta = $requestPeserta['data'];
							$namaPeserta = !empty($dataPeserta->nama) ? str_replace("'", "''", $dataPeserta->nama) : '';
							$genderPeserta = !empty($dataPeserta->sex) ? $dataPeserta->sex : ''; /* L,P */
							$tglLahirPeserta = !empty($dataPeserta->tglLahir) ? $dataPeserta->tglLahir : ''; /* 1996-11-29 */
							$jenisPeserta = !empty($dataPeserta->jenisPeserta) && !empty($dataPeserta->jenisPeserta->keterangan) ? str_replace("'", "''", $dataPeserta->jenisPeserta->keterangan) : '';
							$kodePPkPeserta = !empty($dataPeserta->provUmum) && !empty($dataPeserta->provUmum->kdProvider) ? $dataPeserta->provUmum->kdProvider : '';
							$namaPPkPeserta = !empty($dataPeserta->provUmum) && !empty($dataPeserta->provUmum->nmProvider) ? $dataPeserta->provUmum->nmProvider : '';

							/*
							 * request SEP
							 */
							$logProses[]['data_create_sep'] = $dataSEP;
							$createSep = $this->createSepUnixVClaim($dataSEP, $noReg, $logProses);
							$logProses[]['report_create_sep'] = $createSep;

							$messageRe5 = !empty($createSep['message']) ? $createSep['message'] : '';
							if (empty($createSep['sep']) && !in_array($messageRe5, $arrMsgStop) && in_array($messageRe5, $arrMsgTujuanKunjungan)) {
								if($tujuanKunj == '0'){
									$tujuanKunj = '2';
								}else if($tujuanKunj == '2'){
									$tujuanKunj = '0';
								}
								$dataSEP['t_sep']['tujuanKunj'] = $tujuanKunj;

								/*
								 * re request SEP
								 */
								$logProses[]['data_create_sep_tujuanKunj'] = $dataSEP;
								$createSep = $this->createSepUnixVClaim($dataSEP, $noReg, $logProses);
								$logProses[]['report_create_sep_tujuanKunj'] = $createSep;
							}

							$messageRe6 = !empty($createSep['message']) ? $createSep['message'] : '';
							if (empty($createSep['sep']) && !in_array($messageRe6, $arrMsgStop) && in_array($messageRe6, $arrMsgAssementPel)) {
								if($assesmentPel == ''){
									$assesmentPel= '5';
								}else if($assesmentPel == '5'){
									$assesmentPel= '1';
								}else if($assesmentPel == '1'){
									$assesmentPel= '2';
								}
								$dataSEP['t_sep']['assesmentPel'] = $assesmentPel;

								/*
								 * re request SEP
								 */
								$logProses[]['data_create_sep_assesmentPel'.$assesmentPel] = $dataSEP;
								$createSep = $this->createSepUnixVClaim($dataSEP, $noReg, $logProses);
								$logProses[]['report_create_sep_assesmentPel'.$assesmentPel] = $createSep;
							}

							$messageRe7 = !empty($createSep['message']) ? $createSep['message'] : '';
							if (empty($createSep['sep']) && !in_array($messageRe7, $arrMsgStop) && in_array($messageRe7, $arrMsgAssementPel)) {
								if($assesmentPel == ''){
									$assesmentPel= '5';
								}else if($assesmentPel == '5'){
									$assesmentPel= '1';
								}else if($assesmentPel == '1'){
									$assesmentPel= '2';
								}
								$dataSEP['t_sep']['assesmentPel'] = $assesmentPel;

								/*
								 * re request SEP
								 */
								$logProses[]['data_create_sep_assesmentPel'.$assesmentPel] = $dataSEP;
								$createSep = $this->createSepUnixVClaim($dataSEP, $noReg, $logProses);
								$logProses[]['report_create_sep_assesmentPel'.$assesmentPel] = $createSep;
							}

							$messageRe8 = !empty($createSep['message']) ? $createSep['message'] : '';
							if (empty($createSep['sep']) && !in_array($messageRe8, $arrMsgStop) && in_array($messageRe8, $arrMsgAssementPel)) {
								if($assesmentPel == ''){
									$assesmentPel= '5';
								}else if($assesmentPel == '5'){
									$assesmentPel= '1';
								}else if($assesmentPel == '1'){
									$assesmentPel= '2';
								}
								$dataSEP['t_sep']['assesmentPel'] = $assesmentPel;

								/*
								 * re request SEP
								 */
								$logProses[]['data_create_sep_assesmentPel'.$assesmentPel] = $dataSEP;
								$createSep = $this->createSepUnixVClaim($dataSEP, $noReg, $logProses);
								$logProses[]['report_create_sep_assesmentPel'.$assesmentPel] = $createSep;
							}


							$messageReDpjpLayan1 = !empty($createSep['message']) ? $createSep['message'] : '';
							if (empty($createSep['sep']) && !in_array($messageReDpjpLayan1, $arrMsgStop) && in_array($messageReDpjpLayan1, $arrMsgDpjpLayan)) {
								$requestDpjp = $this->getDataDpjpVclaim(array('pelayanan' => $jnsPelayananSEP, 'tanggal' => date('Y-m-d'), 'spesialis' => $poliTujuanSEP));
								$logProses[]['request_dpjp'] = $requestDpjp;
								if (!empty($requestDpjp['data'])) {
									$index = rand(0, (count($requestDpjp['data']) - 1));
									if (!empty($requestDpjp['data'][$index]) && !empty($requestDpjp['data'][$index]->kode)) {
										$dpjpLayan = $requestDpjp['data'][$index]->kode;

										$dataSEP['t_sep']['dpjpLayan'] = $dpjpLayan;
										/*
										 * re request SEP
										 */
										$logProses[]['data_create_sep_dpjp_layan1'] = $dataSEP;
										$createSep = $this->createSepUnixVClaim($dataSEP, $noReg, $logProses);
										$logProses[]['report_create_sep_dpjp_layan1'] = $createSep;
									}
								}else{
									/** jika tidak dapat dpjp by poli, maka ganti polidengn poli rujukan dan dpjp random**/
									if (!empty($requestRujukan['data']) && $isRujukanInternalPascaIrna == 0) {
										if (!empty($rujukan->poliRujukan) && !empty($rujukan->poliRujukan->kode)) {
											$poliRujukanAsal = $rujukan->poliRujukan->kode;											
											if(!empty($poliRujukanAsal)){
												$requestDpjp = $this->getDataDpjpVclaim(array('pelayanan' => $jnsPelayananSEP, 'tanggal' => date('Y-m-d'), 'spesialis' => $poliRujukanAsal));
												$logProses[]['request_dpjp_poli_rujukan'] = $requestDpjp;
												if (!empty($requestDpjp['data'])) {
													$index = rand(0, (count($requestDpjp['data']) - 1));
													if (!empty($requestDpjp['data'][$index]) && !empty($requestDpjp['data'][$index]->kode)) {
														$dpjpLayan = $requestDpjp['data'][$index]->kode;

														$dataSEP['t_sep']['dpjpLayan'] = $dpjpLayan;
														$dataSEP['t_sep']['poli']['tujuan'] = $poliRujukanAsal;
														/*
														 * re request SEP
														 */
														$logProses[]['data_create_sep_dpjp_poli_asal'] = $dataSEP;
														$createSep = $this->createSepUnixVClaim($dataSEP, $noReg, $logProses);
														$logProses[]['report_create_sep_dpjp_poli_asal'] = $createSep;
													}
												}
											}
										}
									}
								}							
							}

							/*
							* '04.06.01', 'JKN PBI'
							* '04.06.02', 'JKN Non PBI'
							*/
							$jenisCaraBayar = '04.06.01';
							$ketemu = strpos(strtoupper($jenisPeserta),"APB");
							if($ketemu){
								$jenisCaraBayar = '04.06.01';
							}else{
								$jenisCaraBayar = '04.06.02';
							}
						} else {
							$message = !empty($requestPeserta['message']) ? $requestPeserta['message'] : 'Tidak ditemukan peserta dengna no kartu ' . $noKartu;
						}
					} else {
						$status = FALSE;
						$message = !empty($requestRujukan['message']) ? $requestRujukan['message'] : 'Data Rujukan tidak ditemukan' . $noRujukanSep;
					}

					/* update pesan gagal cara bayar */
					if ($status == FALSE) {
						$this->generate_no_peserta_model->updateDataCaraBayarSepGenerateGagal($idKunj, $idTransCaraBayar, $message);
					}
					/* end update pesan gagal cara bayar */

				}
				public function check_number($phone_no) {
					$dataRequest = array(
						"phone_number" =>$phone_no
					);
					$url = $this->url.'check_number';
					$request = $this->sendRequest($url, $dataRequest);
					if($request['status'] == 1){
						return strtolower($request['body']);
					}else{
						return '';
					}
				}

				public function send_message($phone_no, $message, $skip_link = 0, $priority = 1) {
					$dataRequest = array(
						"phone_number" => $phone_no,			
						"message" => $message,
						"priority" => $priority,
						"skip_link"	=> $skip_link 
					);
					$url = $this->url.'send_chat';
					$request = $this->sendRequest($url, $dataRequest);
					return $request;
				}

			}
