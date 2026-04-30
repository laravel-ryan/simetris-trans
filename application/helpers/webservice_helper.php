<?php 
/* Helper ini berisikan semua function yang dibutuhkan untuk webservice ke aplikasi external
 * initiated by Nanda W
 */

if (!function_exists('createTokenMMPIKemenkes')) {
	function createTokenMMPIKemenkes($params = array()) {
		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => MMPI_KEMKES_URL_WS.'/sss-sso/auth',
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS => array('username' => MMPI_KEMKES_USERNAME_WS,'password' => MMPI_KEMKES_PASSWORD_WS),
		));

		$response = curl_exec($curl);
		curl_close($curl);
		return json_decode($response);
	}
}

if (!function_exists('decryptAESGCMMMPIKemenkes')) {
	function decryptAESGCMMMPIKemenkes($cipher_message, $password) {
		require APPPATH . 'third_party'.DIRECTORY_SEPARATOR .'MMPI'.DIRECTORY_SEPARATOR .'autoload.php';
		
        $decoded_cipher_byte = base64_decode($cipher_message);
        $salt = substr($decoded_cipher_byte, 0, MMPI_KEMKES_SALT_LENGTH);
        $iv = substr($decoded_cipher_byte, MMPI_KEMKES_SALT_LENGTH, MMPI_KEMKES_IV_LENGTH);
        $encrypted_message_byte = substr($decoded_cipher_byte, MMPI_KEMKES_SALT_LENGTH + MMPI_KEMKES_IV_LENGTH, -MMPI_KEMKES_TAG_LENGTH);
        $tag = substr($decoded_cipher_byte, -MMPI_KEMKES_TAG_LENGTH);

        $secret = hash_pbkdf2('sha512', MMPI_KEMKES_PASSWORD_DECRYPT, $salt, MMPI_KEMKES_ITERATION_COUNT, MMPI_KEMKES_KEY_LENGTH, true);

        $cipher = new phpseclib3\Crypt\AES('gcm');
        $cipher->setKey($secret);
        $cipher->setNonce($iv);
        $cipher->setTag($tag);

        $decrypted_message_byte = $cipher->decrypt($encrypted_message_byte);
        return $decrypted_message_byte;
    }
}

if (!function_exists('validasiPesertaMMPIKemenkes')) {
	function validasiPesertaMMPIKemenkes($params = array()) {
		$token = createTokenMMPIKemenkes();

		$secretKeyMMPI = $params['key'];
		$noPesertaMMPI = $params['no_peserta'];

		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => MMPI_KEMKES_URL_WS."/rest/mmpi/validation?no_peserta=$noPesertaMMPI&key=$secretKeyMMPI",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'GET',
			CURLOPT_HTTPHEADER => array(
				'Authorization: Bearer '.$token->access_token,
			),
		));

		$response = curl_exec($curl);
		curl_close($curl);
		return json_decode($response);
	}
}

if (!function_exists('kirimHasilMMPIKemenkes')) {
	function kirimHasilMMPIKemenkes($params = array()) {

		$token = createTokenMMPIKemenkes();
		$params['file_upload'] = !empty($params['path_to_file']) ? new CURLFILE($params['path_to_file']) : '';
		
		$curl = curl_init();

		curl_setopt_array($curl, array(
		  CURLOPT_URL => MMPI_KEMKES_URL_WS."/rest/mmpi/posting",
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'POST',
		  CURLOPT_POSTFIELDS => $params,
		  CURLOPT_HTTPHEADER => array(
		    'Authorization: Bearer '.$token->access_token,
		  ),
		));

		$response = curl_exec($curl);
		curl_close($curl);
		return json_decode($response);
	}
}

if (!function_exists('logWSToDb')) {
	function logWSToDb($params = array()) {
		$ci = & get_instance();
		$ci->load->model('sys/sys_model');
		$ci->sys_model->saveWSLogToDb($params);
	}
}

if (!function_exists('generateHeaderWSBPJS')) {
	function generateHeaderWSBPJS($content_type = 'application/json', $method = '') {
		$time = time();
		$data = WS_BPJS_CUST_ID . '&' . $time;
		$signature = hash_hmac('sha256', $data, WS_BPJS_CUST_KEY, true);
		$encodedSignature = base64_encode($signature);

		$header = '';
		if (!empty($signature)) {
			if (!empty($method) && $method == 'delete') {
				$header = array(
					'Accept: application/json',
					'x-cons-id: ' . WS_BPJS_CUST_ID,
					'x-timestamp: ' . $time,
					'x-signature: ' . $encodedSignature,
					'Content-Type: ' . $content_type . '',
					'user_key: ' . WS_BPJS_USER_KEY
					);
			} else {
				$header = array(
					'Accept' => 'application/json',
					'x-cons-id' => WS_BPJS_CUST_ID,
					'x-timestamp' => $time,
					'x-signature' => $encodedSignature,
					'Content-Type' => $content_type,
					'user_key' => WS_BPJS_USER_KEY
					);
			}
		}
		return $header;
	}
}

if (!function_exists('generateHeaderWSApotekBPJS')) {
	function generateHeaderWSApotekBPJS($content_type = 'application/json', $method = '') {
		$time = time();
		$data = WS_BPJS_APOTEK_CUST_ID . '&' . $time;
		$signature = hash_hmac('sha256', $data, WS_BPJS_APOTEK_CUST_KEY, true);
		$encodedSignature = base64_encode($signature);

		$header = '';
		if (!empty($signature)) {
			if (!empty($method) && $method == 'delete') {
				$header = array(
//					'Accept: application/json',
					'X-cons-id: ' . WS_BPJS_APOTEK_CUST_ID,
					'X-Timestamp: ' . $time,
					'X-Signature: ' . $encodedSignature,
//					'Content-Type: ' . $content_type . '',
					'user_key: ' . WS_BPJS_APOTEK_USER_KEY
					);
			} else {
				$header = array(
					'Accept' => 'application/json',
					'X-cons-id' => WS_BPJS_APOTEK_CUST_ID,
					'X-Timestamp' => $time,
					'X-Signature' => $encodedSignature,
					'Content-Type' => $content_type,
					'user_key' => WS_BPJS_APOTEK_USER_KEY
					);
			}
		}
		return $header;
	}
}

if (!function_exists('updateWaktuAntrianBPJS')) {

	/* Parameters:
	 * (string) no_reg       : Nomor Registrasi Pasien, atau
	 * (string) tkpas_id     : ID Registrasi Pasien, atau
	 * (string) trsv_id      : ID Reservasi Pasien, atau
	 * (string) kode_booking : Nomor kodebooking pasien di WS BPJS.
	 * (number) task_id      : Kode Task Id (MANDATORY)
	 *                         1 (mulai waktu tunggu admisi), 
	 *                         2 (akhir waktu tunggu admisi/mulai waktu layan admisi), 
	 *                         3 (akhir waktu layan admisi/mulai waktu tunggu poli), 
	 *                         4 (akhir waktu tunggu poli/mulai waktu layan poli),  
	 *                         5 (akhir waktu layan poli/mulai waktu tunggu farmasi), 
	 *                         6 (akhir waktu tunggu farmasi/mulai waktu layan farmasi membuat obat), 
	 *                         7 (akhir waktu obat selesai dibuat),
	 *                         99 (tidak hadir/batal)
	 *
	 * Return:
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 * (array) params  : parameters input (untuk debugging jika error)
	 *
	 * Author: Nanda W
	 * Last Updated: 2022-02-02 11:35:55 AM
	 */
	function updateWaktuAntrianBPJS($params = array()) {
		date_default_timezone_set("Asia/Bangkok");
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
			'params' => array(),
		);

		$_allowed_task_id = array(
			1, //(mulai waktu tunggu admisi), 
			2, //(akhir waktu tunggu admisi/mulai waktu layan admisi), 
			3, //(akhir waktu layan admisi/mulai waktu tunggu poli), 
			4, //(akhir waktu tunggu poli/mulai waktu layan poli),  
			5, //(akhir waktu layan poli/mulai waktu tunggu farmasi), 
			6, //(akhir waktu tunggu farmasi/mulai waktu layan farmasi membuat obat), 
			7, //(akhir waktu obat selesai dibuat),
			99 //(tidak hadir/batal)
		);
		if (defined('WS_BPJS_ANTRIAN') && WS_BPJS_ANTRIAN != 'off') {
			$ci = & get_instance();
			if (defined('WS_BPJS_API')) {
				$urlWS = WS_BPJS_API.'antrean/updatewaktu';
				$custId = WS_BPJS_CUST_ID;
				$custKey = WS_BPJS_CUST_KEY;
				$ci->load->model('api/antrian_model');
				$ci->load->library('rest');
				Requests::register_autoloader();
				
				// get kode booking
				$kode_booking = '';
				if (!empty($params['kode_booking'])) {
					$kode_booking = $params['kode_booking'];
				} else if (!empty($params['no_reg']) || !empty($params['tkpas_id']) || !empty($params['trsv_id'])) {
					$kode_booking = $ci->antrian_model->getKodeBookingWSBPJS($params);
				}
				$params['kode_booking'] = $kode_booking;
				
				// get task id
				$task_id = 0;
				$continue_update = 1;
				if (isset($params['task_id']) && in_array($params['task_id'], $_allowed_task_id)) {
					$task_id = $params['task_id'];
				}
				if (in_array($task_id, array(6,7))) {
					//cek apakah task id 5 sudah ada
					$task_id_belum_terkirim = '';
					$found_task_id_5 = $found_task_id_6 = 0;
					$list_task_id_bpjs = listWaktuAntrianBPJS(array('kodebooking'=>$kode_booking));
					if (!empty($list_task_id_bpjs['data'])) {
						foreach ($list_task_id_bpjs['data'] as $ltibkey => $ltibval) {
							if ($ltibval->taskid == 5) {
								$found_task_id_5 = 1;
							}
							if ($ltibval->taskid == 6) {
								$found_task_id_6 = 1;
							}
						}
					}
					if ($task_id == 6 && $found_task_id_5 == 0) {
						$continue_update = 0;
						$task_id_belum_terkirim = '(task id 5)';
					}
					if ($task_id == 7 && $found_task_id_6 == 0) {
						$continue_update = 0;
						$task_id_belum_terkirim = '(task id 6)';
					}
				}
				if ($task_id == 3) {
					$param_tambah_antrean = $ci->antrian_model->getParamTambahAntreanWSBPJS($params);
					if (!empty($param_tambah_antrean)) {
						$tambah_antrian_ulang = tambahAntrianBPJS($param_tambah_antrean);
						$ret['param_antrian_ulang'] = $param_tambah_antrean;
						$ret['antrian_ulang'] = $tambah_antrian_ulang;
						sleep(1);
					}
				}

				if ($kode_booking && $task_id && $continue_update == 1) {
					$header = generateHeaderWSBPJS();
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$data = array(
								'kodebooking' => $kode_booking,
								'taskid' => $task_id,
								'waktu' => !empty($params['waktu']) ? $params['waktu'] : time() * 1000,
								'timeout' => WS_BPJS_TIMEOUT,
							);
							$request = Requests::post($urlWS, $header, json_encode($data));
							if (!empty($request->body)) {
								$response = json_decode($request->body);
								if (!empty($response->metadata->code) && $response->metadata->code == '200') {
									$ci->antrian_model->saveAntrolLogToDb($data);
								}
								$ret['status'] = 1;
								$ret['data'] = $response;
								$ret['parameter'] = $data;
								if (ENVIRONMENT != 'production') {
									$ret['params'] = $params;
								}
								$param_log = array(
									'tipe_request' => 'POST',
									'url' => $urlWS,
									'fungsi_server' => 'webservice_helper line '.__LINE__,
									'fungsi_client' => !empty($params['fungsi_client']) ? $params['fungsi_client'] : 'update waktu antrean',
									'parameter_kirim' => json_encode($data),
									'response' => json_encode($response),
									'tipe_ws' => 'antrian_bpjs',
									'no_reg' => !empty($params['no_reg']) ? $params['no_reg'] : null,
									'waktu' => !empty($data['waktu']) ? $data['waktu'] : null,
									'user' => 1,
								);
								logWSToDb($param_log);
								$header_yankes = array(
									'x-rs-id' => ID_RS_YANKES,
									'x-pass' => WS_PASS_YANKES,
									'x-timestamp' => time(),
								);
								try {
									$urlWSYankes = WS_URL_ANTREAN_YANKES.'/task';
									$request_yankes = Requests::post($urlWSYankes, $header_yankes, json_encode($data));
									if (!empty($request_yankes->body)) {
										$response_yankes = json_decode($request->body);
										$param_log_yankes = array(
											'tipe_request' => 'POST',
											'url' => $urlWSYankes,
											'fungsi_server' => 'webservice_helper line '.__LINE__,
											'fungsi_client' => 'yankes taskid',
											'parameter_kirim' => json_encode($data),
											'response' => json_encode($response_yankes),
											'tipe_ws' => 'antrian_yankes',
											'no_reg' => !empty($params['no_reg']) ? $params['no_reg'] : null,
											'waktu' => !empty($data['waktu']) ? $data['waktu'] : null,
											'user' => 1,
										);
										logWSToDb($param_log_yankes);
									}
								} catch (Exception $e) {}
							} else {
								$ret['msg'] = 'Tidak dapat response dari server BPJS! (bpjs)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service BPJS! (bpjs)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				} else {
					$ret['msg'] = ($continue_update == 0) ? 'Proses dihentikan karena task id sebelumnya '.$task_id_belum_terkirim.' belum terkirim' : 'Task ID atau Kode Booking tidak valid! (simetriss)';
					$ret['params'] = $params;
				}
			}

		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS BPJS Antrian disabled! (simetriss)';
			$ret['params'] = $params;
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}

}

if (!function_exists('tambahAntrianBPJS')) {
	/* Parameters:
	 * "kodebooking": "16032021A001",
	   "jenispasien": "JKN",
	   "nomorkartu": "00012345678",
	   "nik": "3212345678987654",
	   "nohp": "085635228888",
	   "kodepoli": "ANA",
	   "namapoli": "Anak",
	   "pasienbaru": 0,
	   "norm": "123345",
	   "tanggalperiksa": "2021-01-28",
	   "kodedokter": 12345,
	   "namadokter": "Dr. Hendra",
	   "jampraktek": "08:00-16:00",
	   "jeniskunjungan": 1,
	   "nomorreferensi": "0001R0040116A000001",
	   "nomorantrean": "A-12",
	   "angkaantrean": 12,
	   "estimasidilayani": 1615869169000,
	   "sisakuotajkn": 5,
	   "kuotajkn": 30,
	   "sisakuotanonjkn": 5,
	   "kuotanonjkn": 30,
	   "keterangan": "Peserta harap 30 menit lebih awal guna pencatatan administrasi."
	 * Author: Nova
	 * Last Updated: 2022-02-03 08:41:00 AM
	 */
	function tambahAntrianBPJS($params = array()) {
		date_default_timezone_set("Asia/Bangkok");
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
			'params' => array(),
		);
		if (defined('WS_BPJS_ANTRIAN') && WS_BPJS_ANTRIAN != 'off') {
			$ci = & get_instance();
			if (defined('WS_BPJS_API')) {
				$urlWS = WS_BPJS_API.'antrean/add';
				$custId = WS_BPJS_CUST_ID;
				$custKey = WS_BPJS_CUST_KEY;
				$ci->load->model('api/antrian_model');
				$ci->load->library('rest');
				Requests::register_autoloader();

				if (!empty($params)) {
					if (is_array($params)) {
						$params["jampraktek"] = !empty($params["jampraktek"]) ? $params["jampraktek"] : "08:00-16:00";
						// $params["pasienbaru"] = !empty($params["pasienbaru"]) ? intval($params["pasienbaru"]) : '';
						// $params["jeniskunjungan"] = !empty($params["jeniskunjungan"]) ? intval($params["jeniskunjungan"]) : '';
						// $params["angkaantrean"] = !empty($params["angkaantrean"]) ? intval($params["angkaantrean"]) : '';
						// $params["estimasidilayani"] = !empty($params["estimasidilayani"]) ? intval($params["estimasidilayani"]) : '';
						// $params["sisakuotajkn"] = !empty($params["sisakuotajkn"]) ? intval($params["sisakuotajkn"]) : '';
						// $params["kuotajkn"] = !empty($params["kuotajkn"]) ? intval($params["kuotajkn"]) : '';
						// $params["sisakuotanonjkn"] = !empty($params["sisakuotanonjkn"]) ? intval($params["sisakuotanonjkn"]) : '';
						// $params["kuotanonjkn"] = !empty($params["kuotanonjkn"]) ? intval($params["kuotanonjkn"]) : '';
						$data = $params;
					} else {
						$data = json_decode($params);
					}
					unset($data['internal']);
					$data = json_encode($data);

					$header = generateHeaderWSBPJS();
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$request = Requests::post($urlWS, $header, $data);
							if (!empty($request->body)) {
								$response = json_decode($request->body);
								if (!empty($response->metadata->code) && $response->metadata->code == '200') {
									$ci->antrian_model->saveAntrolLogToDb($params);
								} else if (!empty($response->metadata->code) && $response->metadata->code == '201') {
									// {"metadata":{"code":201,"message":"Rujukan nomor 1112R0010324B000132 sudah terbit SEP"}}
									$word = "sudah terbit SEP";
									if (strpos($response->metadata->message,$word) > -1){
										$data_decoded = json_decode($data,TRUE);
										$data_decoded["jeniskunjungan"] = 2; //rujukan internal
										$data = json_encode($data_decoded);
										$request = Requests::post($urlWS, $header, $data);
										if (!empty($request->body)) {
											$response = json_decode($request->body);
											if (!empty($response->metadata->code) && $response->metadata->code == '200') {
												$ci->antrian_model->saveAntrolLogToDb($data);
											}
										}
									}
								}
								$ret['status'] = 1;
								$ret['data'] = $response;
								$ret['parameter'] = $params;
								
								$param_log = array(
									'tipe_request' => 'POST',
									'url' => $urlWS,
									'fungsi_server' => !empty($params['internal']['fungsi_server'])? $params['internal']['fungsi_server']: 'webservice_helper line '.__LINE__,
									'fungsi_client' => !empty($params['internal']['fungsi_client']) ? $params['internal']['fungsi_client'] : 'tambah antrean',
									'parameter_kirim' => json_encode($params),
									'response' => json_encode($response),
									'user' => 1,
								);
								logWSToDb($param_log);
								$header_yankes = array(
									'x-rs-id' => ID_RS_YANKES,
									'x-pass' => WS_PASS_YANKES,
									'x-timestamp' => time(),
								);
								try {
									$urlWSYankes = WS_URL_ANTREAN_YANKES;
									$request_yankes = Requests::post($urlWSYankes, $header_yankes, $data);
									if (!empty($request_yankes->body)) {
										$response_yankes = json_decode($request_yankes->body);
										$param_log_yankes = array(
											'tipe_request' => 'POST',
											'url' => $urlWSYankes,
											'fungsi_server' => !empty($params['internal']['fungsi_server'])? $params['internal']['fungsi_server']: 'webservice_helper line '.__LINE__,
											'fungsi_client' => 'kodebooking yankes',
											'parameter_kirim' => json_encode($params),
											'response' => json_encode($response_yankes),
											'user' => 1,
										);
										logWSToDb($param_log_yankes);
									}
								} catch (Exception $e) {}
							} else {
								$ret['msg'] = 'Tidak dapat response dari server BPJS! (bpjs)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service BPJS! (bpjs)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				} else {
					$ret['msg'] = 'Parameter yang dikirim tidak valid! (simetriss)';
					$ret['params'] = $params;
				}
			}

		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS BPJS Antrian disabled! (simetriss)';
			$ret['params'] = $params;
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}

}

if (!function_exists('batalKodebookingBPJS')) {
	/* Parameters:
	 * "kodebooking": "16032021A001",
   	 * "keterangan": "Terjadi perubahan jadwal dokter, silahkan daftar kembali"
	 * Author: Nova
	 * Last Updated: 2022-03-23 10:22:00 AM
	 */
	function batalKodebookingBPJS($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
			'params' => array(),
		);
		if (defined('WS_BPJS_ANTRIAN') && WS_BPJS_ANTRIAN != 'off') {
			$ci = & get_instance();
			if (defined('WS_BPJS_API')) {
				$urlWS = WS_BPJS_API.'antrean/batal';
				$custId = WS_BPJS_CUST_ID;
				$custKey = WS_BPJS_CUST_KEY;
				$ci->load->library('rest');
				Requests::register_autoloader();

				if (!empty($params)) {
					if (is_array($params)) {
						$data = json_encode($params);
					} else {
						$data = $params;
					}
					$header = generateHeaderWSBPJS();
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$request = Requests::post($urlWS, $header, $data);
							if (!empty($request->body)) {
								$respon = json_decode($request->body);
								$ret['status'] = 1;
								$ret['data'] = $respon;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server BPJS! (bpjs)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service BPJS! (bpjs)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				} else {
					$ret['msg'] = 'Parameter yang dikirim tidak valid! (simetriss)';
					$ret['params'] = $params;
				}
			}

		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS BPJS Antrian disabled! (simetriss)';
			$ret['params'] = $params;
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}

if (!function_exists('listWaktuAntrianBPJS')) {
	/* Parameters:
	 * "kodebooking": "16032021A001"
	 * Author: Nova
	 * Last Updated: 2022-03-23 10:22:00 AM
	 */
	function listWaktuAntrianBPJS($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
			'params' => array(),
		);
		if (defined('WS_BPJS_ANTRIAN') && WS_BPJS_ANTRIAN != 'off') {
			$ci = & get_instance();
			if (defined('WS_BPJS_API')) {
				$urlWS = WS_BPJS_API.'antrean/getlisttask';
				$custId = WS_BPJS_CUST_ID;
				$custKey = WS_BPJS_CUST_KEY;
				$ci->load->library('rest');
				Requests::register_autoloader();

				if (!empty($params)) {
					if (is_array($params)) {
						$data = json_encode($params);
					} else {
						$data = $params;
					}
					$header = generateHeaderWSBPJS();
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$request = Requests::post($urlWS, $header, $data);
							if (!empty($request->body)) {
								$respon = json_decode($request->body);
								$list_task_id = $respon->response;
								$ret['status'] = 1;
								$ret['data'] = decryptLzstring($list_task_id,$header);
							} else {
								$ret['msg'] = 'Tidak dapat response dari server BPJS! (bpjs)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service BPJS! (bpjs)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				} else {
					$ret['msg'] = 'Parameter yang dikirim tidak valid! (simetriss)';
					$ret['params'] = $params;
				}
			}

		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS BPJS Antrian disabled! (simetriss)';
			$ret['params'] = $params;
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}

if (!function_exists('listKodeBookingAntrolBPJS')) {
	function listKodeBookingAntrolBPJS($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
			'params' => array(),
		);
		if (defined('WS_BPJS_ANTRIAN') && WS_BPJS_ANTRIAN != 'off') {
			$ci = & get_instance();
			if (defined('WS_BPJS_API')) {
				$tgl = !empty($params['tanggal']) ? $params['tanggal'] : date('Y-m-d');
				$urlWS = WS_BPJS_API.'antrean/pendaftaran/tanggal/'.$tgl;
				$custId = WS_BPJS_CUST_ID;
				$custKey = WS_BPJS_CUST_KEY;
				$ci->load->library('rest');
				Requests::register_autoloader();

				if (!empty($params)) {
					if (is_array($params)) {
						$data = json_encode($params);
					} else {
						$data = $params;
					}
					$header = generateHeaderWSBPJS();
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$request = Requests::get($urlWS, $header);
							if (!empty($request->body)) {
								$respon = json_decode($request->body);
								$list_task_id = $respon->response;
								$ret['status'] = 1;
								$ret['data'] = decryptLzstring($list_task_id,$header);
							} else {
								$ret['msg'] = 'Tidak dapat response dari server BPJS! (bpjs)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service BPJS! (bpjs)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				} else {
					$ret['msg'] = 'Parameter yang dikirim tidak valid! (simetriss)';
					$ret['params'] = $params;
				}
			}

		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS BPJS Antrian disabled! (simetriss)';
			$ret['params'] = $params;
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}

if (!function_exists('decryptLzstring')) {
	function decryptLzstring($encrypted_string='',$header='', $custId='', $custKey='') {
		include_once(APPPATH . "libraries/VclaimLzstring.php");
		$VclaimLzstring = new VclaimLzstring();
		if (!$custId) {
			$custId = WS_BPJS_CUST_ID;
		}
		if (!$custKey) {
			$custKey = WS_BPJS_CUST_KEY;
		}
		$decrypted = $VclaimLzstring->string_decrypt_lzstring($encrypted_string,$header,array('id'=>$custId,'key'=>$custKey));
		$decompressed = $VclaimLzstring->decompress_lzstring($decrypted);
		$decompressed = utf8_encode($decompressed);
		$decompressed_array = json_decode($decompressed);
		return $decompressed_array;
	}
}

/** Bridging Assessment Covid Kemenkes */

if (!function_exists('logSirsOnlineToDb')) {
	function logSirsOnlineToDb($params = array()) {
		$ci = & get_instance();
		$ci->load->model('api/bridging_ass_covid_model');
		$ci->bridging_ass_covid_model->saveSimrsOnlineLogToDb($params);
	}
}

if (!function_exists('getWsSirsOnline')) {

	function getWsSirsOnline($param) {

		$curl = curl_init();
		if(!isset($param['header'])){
			$param['header'] = array("Content-type: application/json");
		}
		if(!isset($param['method'])){
			$param['method'] = "POST";
		}
		curl_setopt($curl, CURLOPT_URL, $param['url']);
		curl_setopt($curl, CURLOPT_HEADER, false);
		curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $param['method']);
		if(!empty($param['data'])){
			curl_setopt($curl, CURLOPT_POSTFIELDS, $param['data']);
		}
		curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($curl, CURLOPT_HTTPHEADER, $param['header']);
		$result = json_decode(curl_exec($curl));

		return $result;
	}

}

if (!function_exists('getTokenSirsOnline')) {

	function getTokenSirsOnline() {
		$response = array('token' => array(), 'msg' => '');
		$get_token = getWsSirsOnline(array(
			'url' => SIRS_URL_V3."rslogin",
			'header' => array("Content-type: application/json"),
			'data' => json_encode(array("kode_rs" => SIRS_USER, "password" => SIRS_PASS_V3)),
			'method' => "POST"
		));
		if($get_token->status){
			$response['token'] = $get_token->data->access_token;
		}else{
			$response['msg'] = $get_token->message;
		}
		return $response;
	}

}

if (!function_exists('getRefPekerjaanSirsOnline')) {

	function getRefPekerjaanSirsOnline($online = true) {
		$default_data = array('1' => 'Dokter', '2' => 'Perawat', '3' => 'Nakes Lain', '4' => 'Non Kesehatan', '0' => 'Tidak teridentifikasi');
		$response = array('data' => array(), 'msg' => '');
		if ($online) {
			$get_token = getTokenSirsOnline();

			if(empty($get_token['token']) ){
				$response['msg'] = $get_token['msg'];
				$response['data'] = $default_data;
			}else{
				$get_referensi = getWsSirsOnline(array(
					'url' => SIRS_URL_V3."pekerjaan?page=1&limit=1000",
					'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token['token']),
					'data' => '',
					'method' => "GET"
				));
				if($get_referensi->status){
					foreach ($get_referensi->data as $key => $value) {
						$response['data'][$value->id] = $value->nama;
					}
				}else{
					$response['msg'] = $get_referensi->message;
					$response['data'] = $default_data;
				}
			}
		} else {
			$response['data'] = $default_data;
		}
		return $response;
	}

}

if (!function_exists('getRefSeverityLevelSirsOnline')) {

	function getRefSeverityLevelSirsOnline($online=true) {
		$default_data = array('1' => 'Ringan', '2' => 'Sedang', '3' => 'Berat');
		$response = array('data' => array(), 'msg' => '');
		if ($online) {
			$get_token = getTokenSirsOnline();
			if(empty($get_token['token'])){
				$response['msg'] = $get_token['msg'];
				$response['data'] = $default_data;
			}else{
				$get_referensi = getWsSirsOnline(array(
					'url' => SIRS_URL_V3."severitylevel?page=1&limit=1000",
					'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token['token']),
					'data' => '',
					'method' => "GET"
				));
				if($get_referensi->status){
					foreach ($get_referensi->data as $key => $value) {
						$response['data'][$value->id] = $value->nama;
					}
				}else{
					$response['msg'] = $get_referensi->message;
					$response['data'] = $default_data;
				}
			}
		} else {
			$response['data'] = $default_data;
		}
		
		return $response;
	}

}

if (!function_exists('getRefKelompokGejalaSirsOnline')) {

	function getRefKelompokGejalaSirsOnline($online=true) {
		$default_data = array(
			'1' => 'Tanpa Gejala',
			'2' => 'Bergejala, tanpa klinis pneumonia',
			'3' => 'Bergejala, dengan tanda klinis pneumonia',
			'4' => 'Bergejala, dengan tanda klinis pneumonia berat');

		$response = array('data' => array(), 'msg' => '');
		if ($online) {
			$get_token = getTokenSirsOnline();
			if (empty($get_token['token'])) {
				$response['msg'] = $get_token['msg'];
				$response['data'] = $default_data;
			} else {
				$get_referensi = getWsSirsOnline(array(
					'url' => SIRS_URL_V3."kelompokgejala?page=1&limit=1000",
					'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token['token']),
					'data' => '',
					'method' => "GET"
				));

				if (!$get_referensi->status) {
					$response['msg'] = $get_referensi->message;
					$response['data'] = $default_data;
				}else{
					foreach ($get_referensi->data as $key => $value) {
						$response['data'][$value->id] = $value->nama;
					}
				}
			}
		} else {
			$response['data'] = $default_data;
		}
		
		return $response;
	}
}

if (!function_exists('getRefAlatOksigenSirsOnline')) {

	function getRefAlatOksigenSirsOnline($online=true) {
		$default_data = array('0'=> 'Tanpa Alat Oksigen', '1' => 'Nasal Kanul', '2' => 'Simple Mask', '3' => 'HFNC', '4' => 'Ventilator');
		$response = array('data' => array(), 'msg' => '');
		if ($online) {
			$get_token = getTokenSirsOnline();
			if (empty($get_token['token'])) {
				$response['msg'] = $get_token['msg'];
				$response['data'] = $default_data;
			} else {
				$get_referensi = getWsSirsOnline(array(
					'url' => SIRS_URL_V3."alatoksigen?page=1&limit=1000",
					'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token['token']),
					'data' => '',
					'method' => "GET"
				));

				if (!$get_referensi->status) {
					$response['msg'] = $get_referensi->message;
					$response['data'] = $default_data;
				}else{
					foreach ($get_referensi->data as $key => $value) {
						$response['data']['0'] = 'Tanpa Alat Oksigen';
						$response['data'][$value->id] = $value->nama;
					}
				}
			}
		} else {
			$response['data'] = $default_data;
		}
		
		return $response;
	}
}

if (!function_exists('getRefKomorbidSirsOnline')) {

	function getRefKomorbidSirsOnline() {
		$response = array('data' => array(), 'msg' => '');
		$get_token = getTokenSirsOnline();

		if (empty($get_token['token'])) {
			$response['msg'] = $get_token['msg'];
		} else {
			$get_referensi = getWsSirsOnline(array(
				'url' => SIRS_URL_V3."komorbid?page=1&limit=1000",
				'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token['token']),
				'data' => '',
				'method' => "GET"
			));
			if($get_referensi->status){
				foreach ($get_referensi->data as $key => $value) {
					$response['data'][$value->id] = $value->nama;
				}
			}else{
				$response['msg'] = $get_referensi->message;
			}
		}

		return $response;
	}
}

if (!function_exists('getRefKomorbidCoInsidenSirsOnline')) {

	function getRefKomorbidCoinsidenSirsOnline() {
		$response = array('data' => array(), 'msg' => '');
		$get_token = getTokenSirsOnline();

		if (empty($get_token['token'])) {
			$response['msg'] = $get_token['msg'];
		} else {
			$get_referensi = getWsSirsOnline(array(
				'url' => SIRS_URL_V3."komorbidcoinsiden?page=1&limit=1000",
				'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token['token']),
				'data' => '',
				'method' => "GET"
			));
			if($get_referensi->status){
				foreach ($get_referensi->data as $key => $value) {
					$response['data'][$value->id] = $value->nama;
				}
			}else{
				$response['msg'] = $get_referensi->message;
			}
		}

		return $response;
	}
}

if (!function_exists('getRefTerapiSirsOnline')) {

	function getRefTerapiSirsOnline() {
		$response = array('data' => array(), 'msg' => '');
		$get_token = getTokenSirsOnline();

		if (empty($get_token['token'])) {
			$response['msg'] = $get_token['msg'];
		} else {
			$get_referensi = getWsSirsOnline(array(
				'url' => SIRS_URL_V3."terapi?page=1&limit=1000",
				'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token['token']),
				'data' => '',
				'method' => "GET"
			));
			if($get_referensi->status){
				foreach ($get_referensi->data as $key => $value) {
					$response['data'][$value->id] = $value->nama;
				}
			}else{
				$response['msg'] = $get_referensi->message;
			}
		}

		return $response;
	}
}

if (!function_exists('getBridgingAssCovidSirsOnline')) {

	function getBridgingAssCovidSirsOnline($params = array()) {
		$ci = & get_instance();
		$ci->load->model('api/bridging_ass_covid_model');
		$response = array(
			'status' => FALSE,
			'msg' => ''
		);

		if (!empty($params['norm'])) {
			$get_token = getWsSirsOnline(array(
				'url' => SIRS_URL_V3."rslogin",
				'header' => array("Content-type: application/json"),
				'data' => json_encode(array("kode_rs" => SIRS_USER, "password" => SIRS_PASS_V3)),
				'method' => "POST"
			));
			if($get_token->status){
				$post_laporan = getWsSirsOnline(array(
					'url' => SIRS_URL_V3."laporancovid19versi3?page=1&limit=1&noRM=" . $params['norm'],
					'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token->data->access_token),
					'method' => "GET"
				));
				if($post_laporan->status) {
					$transId = $post_laporan->data[0]->id;
					if(!empty($transId)) {
						$db_kirim = $ci->bridging_ass_covid_model->updateTglKirimAssesmentCovid(array('kode_kunjungan' => $params['kode_kunjungan'], 'transaction_id' => $transId));
						if($db_kirim){
							$response['msg'] .= 'Data transaction id berhasil diupdate.';
						}else{
							$response['msg'] .= 'Data transaction id gagal diupdate.';
						}
					}
				}
				$response['status'] = $post_laporan->status;
				$response['data_get'] = $post_laporan;
			}
		}

		return $response;
	}
}

if (!function_exists('sendBridgingAssCovidSirsOnline')) {

	function sendBridgingAssCovidSirsOnline($params = array()) {
		$ci = & get_instance();
		$ci->load->model('api/bridging_ass_covid_model');
		$response = array(
			'status' => FALSE,
			'msg' => ''
		);

		if (!empty($params['kode_kunjungan'])) {
			$db_ass = $ci->bridging_ass_covid_model->getAssesmentCovid($params);
			if($db_ass === FALSE) {
				$response['msg'] = 'Data Assesment Covid tidak ditemukan.';
			}else{
				foreach ($db_ass->result() as $key => $value) {
					if($value->STATUS_KIRIM){
						if (!empty($value->TRANSACTION_ID)) {
							$response['status'] = TRUE;
							$response['msg'] = 'Data bridging assesment covid sudah terkirim.';
						} else {
							getBridgingAssCovidSirsOnline($params);
						}
					}else{
						$get_token = getWsSirsOnline(array(
							'url' => SIRS_URL_V3."rslogin",
							'header' => array("Content-type: application/json"),
							'data' => json_encode(array("kode_rs" => SIRS_USER, "password" => SIRS_PASS_V3)),
							'method' => "POST"
						));

						if(!$get_token->status){
							$response['msg'] = $get_token->message;
						}else{
							if(!empty($value->KODE_GROUP_STATUS_PASIEN)){
								$jenisPasienId = '';
								$namaPasien = explode(" ", $value->NAMA_PASIEN);
								if($value->KODE_PELAYANAN == JNS_PLY_JALAN){
									$jenisPasienId = '1';
								}
								else if($value->KODE_PELAYANAN == JNS_PLY_DARURAT){
									$jenisPasienId = '2';
								}
								else if($value->KODE_PELAYANAN == JNS_PLY_INAP){
									$jenisPasienId = '3';
								}
								if (!empty($value->STATUS_ALAT_OKSIGEN) && $value->STATUS_ALAT_OKSIGEN != 0) {
									$statusAlatOksigen = $value->STATUS_ALAT_OKSIGEN;
								}
								else {
									$statusAlatOksigen = null;
								}

								$data_laporan = array(
									'kewarganegaraanId'=> $value->KODE_NEGARA_KEMENDAGRI,
									'nik'=> ($value->KODE_NEGARA_KEMENDAGRI == 'ID') ? $value->NO_IDENTITAS:'0',
									'noPassport'=> ($value->KODE_NEGARA_KEMENDAGRI != 'ID') ? $value->NO_IDENTITAS:null,
									'asalPasienId'=> '0',
									'noRM'=> $value->NORM,
									'namaLengkapPasien'=> $value->NAMA_PASIEN,
									'namaInisialPasien'=> $namaPasien[0],
									'tanggalLahir'=> $value->TGL_LAHIR,
									'email'=> $value->EMAIL,
									'noTelp'=> $value->NO_TELP,
									'jenisKelaminId'=> $value->JNS_KELAMIN,
									'domisiliKecamatanId'=> !empty($value->KODE_KECAMATAN_KEMENDAGRI) ? str_replace('.', '', $value->KODE_KECAMATAN_KEMENDAGRI) :'0',
									'domisiliKabKotaId'=> !empty($value->KODE_KABUPATEN_KEMENDAGRI) ? str_replace('.', '', $value->KODE_KABUPATEN_KEMENDAGRI):'0',
									'domisiliProvinsiId'=> !empty($value->KODE_PROPINSI_KEMENDAGRI) ? str_replace('.', '', $value->KODE_PROPINSI_KEMENDAGRI):'0',
									'pekerjaanId'=> $value->JENIS_FORMASI,
									'tanggalMasuk'=> $value->TGL_REG,
									'jenisPasienId'=> $jenisPasienId,
									'statusPasienId'=> $value->KODE_GROUP_STATUS_PASIEN,
									'varianCovidId'=> '0',
									'statusCoInsidenId'=> '0',
									'statusRawatId'=> !empty($value->KODE_KAMAR_KEMKES) ? $value->KODE_KAMAR_KEMKES: null,
									'alatOksigenId' => $statusAlatOksigen,
									'penyintasId' => $value->IS_PENYINTAS,
									'tanggalOnsetGejala' => $value->TGL_ONSET_GEJALA,
									'kelompokGejalaId' => !empty($value->KEL_GEJALA) ? str_replace('0', '', $value->KEL_GEJALA):'1',
									'gejala' => array(
										'demamId' => !empty($value->IS_DEMAM) ? $value->IS_DEMAM:'0',
										'batukId' => !empty($value->IS_BATUK) ? $value->IS_BATUK:'0',
										'pilekId' => !empty($value->IS_PILEK) ? $value->IS_PILEK:'0',
										'sakitTenggorokanId' => !empty($value->IS_SAKIT_TENGGOROKAN) ? $value->IS_SAKIT_TENGGOROKAN:'0',
										'sesakNapasId' => '0',
										'lemasId' => !empty($value->IS_LEMAS) ? $value->IS_LEMAS:'0',
										'nyeriOtotId' => !empty($value->IS_NYERI_OTOT) ? $value->IS_NYERI_OTOT:'0',
										'mualMuntahId' => !empty($value->IS_MUAL_MUNTAH) ? $value->IS_MUAL_MUNTAH:'0',
										'diareId' => !empty($value->IS_DIARE) ? $value->IS_DIARE:'0',
										'anosmiaId' => !empty($value->IS_ANOSMIA) ? $value->IS_ANOSMIA:'0',
										'napasCepatId' => !empty($value->IS_NAFAS_CEPAT) ? $value->IS_NAFAS_CEPAT:'0',
										'frekNapas30KaliPerMenitId' => !empty($value->IS_NAFAS_LEBIH_30) ? $value->IS_NAFAS_LEBIH_30:'0',
										'distresPernapasanBeratId' => !empty($value->IS_PERNAFASAN_BERAT) ? $value->IS_PERNAFASAN_BERAT:'0',
										'lainnyaId' => '0',
									));

								$post_laporan = getWsSirsOnline(array(
									'url' => SIRS_URL_V3."laporancovid19versi3",
									'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token->data->access_token),
									'data' => json_encode($data_laporan),
									'method' => "POST"
								));
								$response['raw'] = $data_laporan;
								$response['status'] = $post_laporan->status;
								$response['msg'] .= (!empty($post_laporan->status) ? 'Berhasil bridging assesment covid ':'Gagal bridging assesment covid ').$post_laporan->message.'<br>';
								if($post_laporan->status){
									$transaction_id = $post_laporan->data->id;

									$db_kirim = $ci->bridging_ass_covid_model->updateTglKirimAssesmentCovid(array(
										'kode_kunjungan' => $params['kode_kunjungan'],
										'transaction_id' => $transaction_id)
									);
									if($db_kirim){
										$response['msg'] .= 'Data kirim berhasil diubah.';
										$response['trans_id'] = $transaction_id;
									}else{
										$response['msg'] .= 'Data kirim gagal diubah.';
									}

									$data_log = array(
										'kode_kunjungan' => $params['kode_kunjungan'],
										'noreg' => $params['noreg'],
										'norm' => $params['norm'],
										'jenis_ws' => '0',
										'nama_fungsi' => 'create new assessment covid, webservice_helper line '.__LINE__,
										'url' => SIRS_URL_V3."laporancovid19versi3",
										'isi_ws' => json_encode($data_laporan),
										'response' => json_encode($post_laporan),
										'id_bridging' => $transaction_id,
										'id_transaction' => $transaction_id,
										'user' => 1
									);
									logSirsOnlineToDb($data_log);
								}
							}else{
								$response['msg'] .= 'Data tidak dikirim ke services SIRS.';
							}
						}
					}
				}
			}
		} else {
			$response['msg'] = 'kode kunjungan tidak ditemukan';
		}

		return $response;
	}

}

if (!function_exists('sendBridgingAssCovidSirsOnlineVaksinasi')) {

	function sendBridgingAssCovidSirsOnlineVaksinasi($params = array()) {
		$ci = & get_instance();
		$ci->load->model('api/bridging_ass_covid_model');
		$response = array(
			'status' => FALSE,
			'msg' => ''
		);

		$db_ass = $ci->bridging_ass_covid_model->getBridgingAssCovidId($params);
		if(!empty($db_ass->TRANS_ID)) {
			$get_token = getWsSirsOnline(array(
				'url' => SIRS_URL_V3."rslogin",
				'header' => array("Content-type: application/json"),
				'data' => json_encode(array("kode_rs" => SIRS_USER, "password" => SIRS_PASS_V3)),
				'method' => "POST"
			));
			if(!$get_token->status){
				$response['msg'] = $get_token->message;
			}else{
				$db_imunisasi = $ci->bridging_ass_covid_model->getTransImunisasi(array('norm' => $params['norm'], 'kode_kategori' => MPI_KATEGORI_IMUNISASI_COVID19));
				if($db_imunisasi === FALSE){
					$response['msg'] .= '(Vaksinasi) Tidak ada data untuk dikirim ke services SIRS.';
				}else{
					foreach ($db_imunisasi->result() as $key => $value) {

						$data_laporan = array(
							'laporanCovid19Versi3Id' => $db_ass->TRANS_ID,
							'dosisVaksinId' => $value->VAKSIN_KE,
							'jenisVaksinId'=> $value->KODE_PRODUK_IMUN
						);

						$post_laporan = getWsSirsOnline(array(
							'url' => SIRS_URL_V3."laporancovid19versi3vaksinasi",
							'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token->data->access_token),
							'data' => json_encode($data_laporan),
							'method' => "POST"
						));
						$response['status'] = $post_laporan->status;
						$response['msg'] .= (!empty($post_laporan->status) ? 'Berhasil bridging assesment covid vaksinasi ':'Gagal bridging assesment covid vaksinasi ').$post_laporan->message.'<br>';
						$response['trans_id'] = $db_ass->TRANS_ID;
						$response['raw'] = $data_laporan;
						$response['raw_response'] = $post_laporan;

						if($post_laporan->status){
							$db_kirim = $ci->bridging_ass_covid_model->updateTglKirimAssesmentCovid(array('kode_kunjungan' => $params['kode_kunjungan']));
							if($db_kirim){
								$response['msg'] .= '(Vaksinasi) Data kirim berhasil diubah.';
							}else{
								$response['msg'] .= '(Vaksinasi) Data kirim gagal diubah.';
							}

							$data_log = array(
								'kode_kunjungan' => $params['kode_kunjungan'],
								'noreg' => $params['noreg'],
								'norm' => $params['norm'],
								'jenis_ws' => '4',
								'nama_fungsi' => 'update data vaksinasi, webservice_helper line '.__LINE__,
								'url' => SIRS_URL_V3."laporancovid19versi3vaksinasi",
								'isi_ws' => json_encode($data_laporan),
								'response' => json_encode($post_laporan),
								'id_bridging' => $post_laporan->data->id,
								'id_transaction' => $db_ass->TRANS_ID,
								'user' => 1
							);
							logSirsOnlineToDb($data_log);
						}
					}
				}
			}
		}else{
			$response['msg'] .= '(Vaksinasi) Id Bridging tidak ditemukan.';
		}

		return $response;
	}
}

if (!function_exists('sendBridgingAssCovidSirsOnlineDiagnosa')) {

	function sendBridgingAssCovidSirsOnlineDiagnosa($params = array()) {
		$ci = & get_instance();
		$ci->load->model('api/bridging_ass_covid_model');
		$response = array(
			'status' => FALSE,
			'msg' => ''
		);

		$db_ass = $ci->bridging_ass_covid_model->getBridgingAssCovidId($params);
		if(!empty($db_ass->TRANS_ID)) {
			$get_token = getWsSirsOnline(array(
				'url' => SIRS_URL_V3."rslogin",
				'header' => array("Content-type: application/json"),
				'data' => json_encode(array("kode_rs" => SIRS_USER, "password" => SIRS_PASS_V3)),
				'method' => "POST"
			));
			if(!$get_token->status){
				$response['msg'] = $get_token->message;
			}else{

				$db_diagnosa = $ci->bridging_ass_covid_model->getDiagnosaPasien($params);
				if($db_diagnosa === FALSE){
					$response['msg'] .= '(Diagnosa) Tidak ada data untuk dikirim ke services SIRS.';
				}else{
					foreach ($db_diagnosa->result() as $key => $value) {

						$data_laporan = array(
							'laporanCovid19Versi3Id' => $db_ass->TRANS_ID,
							'diagnosaLevelId' => $value->DIAGNOSA_LEVEL,
							'diagnosaId' => $value->KODE_ICD10
						);

						$post_laporan = getWsSirsOnline(array(
							'url' => SIRS_URL_V3."laporancovid19versi3diagnosa",
							'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token->data->access_token),
							'data' => json_encode($data_laporan),
							'method' => "POST"
						));
						$response['status'] = $post_laporan->status;
						$response['msg'] .= (!empty($post_laporan->status) ? 'Berhasil bridging assesment covid diagnosa':'Gagal bridging assesment covid diagnosa').$post_laporan->message.'<br>';
						$response['raw'] = $data_laporan;
						$response['raw_responose'] = $post_laporan;

						if($post_laporan->status){
							$db_kirim = $ci->bridging_ass_covid_model->updateTglKirimAssesmentCovid($params);
							if($db_kirim){
								$response['msg'] .= 'Data kirim berhasil diubah.';
							}else{
								$response['msg'] .= 'Data kirim gagal diubah.';
							}

							$data_log = array(
								'kode_kunjungan' => $params['kode_kunjungan'],
								'noreg' => $params['noreg'],
								'norm' => $params['norm'],
								'jenis_ws' => '1',
								'nama_fungsi' => 'update data diagnosa, webservice_helper line '.__LINE__,
								'url' => SIRS_URL_V3."laporancovid19versi3diagnosa",
								'isi_ws' => json_encode($data_laporan),
								'response' => json_encode($post_laporan),
								'id_bridging' => $post_laporan->data->id,
								'id_transaction' => $db_ass->TRANS_ID,
								'user' => 1
							);
							logSirsOnlineToDb($data_log);
						}
					}
				}
			}
		}else{
			$response['msg'] .= '(Diagnosa) Id Bridging tidak ditemukan.';
		}

		return $response;
	}
}

if (!function_exists('sendBridgingAssCovidSirsOnlineKomorbid')) {

	function sendBridgingAssCovidSirsOnlineKomorbid($params = array()) {
		$ci = & get_instance();
		$ci->load->model('api/bridging_ass_covid_model');
		$response = array(
			'status' => FALSE,
			'msg' => ''
		);

		$db_ass = $ci->bridging_ass_covid_model->getBridgingAssCovidId($params);
		if(!empty($db_ass->TRANS_ID)) {
			$get_token = getWsSirsOnline(array(
				'url' => SIRS_URL_V3."rslogin",
				'header' => array("Content-type: application/json"),
				'data' => json_encode(array("kode_rs" => SIRS_USER, "password" => SIRS_PASS_V3)),
				'method' => "POST"
			));
			if(!$get_token->status){
				$response['msg'] = $get_token->message;
			}else{

				$db_komorbid = $ci->bridging_ass_covid_model->getKomorbidPasien($params);
				if($db_komorbid === FALSE){
					$response['msg'] .= '(Komorbid) Tidak ada data untuk dikirim ke services SIRS.';
				}else{
					foreach ($db_komorbid->result() as $key => $value) {

						$data_laporan = array(
							'laporanCovid19Versi3Id' => $db_ass->TRANS_ID,
                            'komorbidId' => $value->KODE_MICD10
						);

						$post_laporan = getWsSirsOnline(array(
							'url' => SIRS_URL_V3."laporancovid19versi3komorbid",
							'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token->data->access_token),
							'data' => json_encode($data_laporan),
							'method' => "POST"
						));
						$response['status'] = $post_laporan->status;
						$response['msg'] .= (!empty($post_laporan->status) ? 'Berhasil bridging assesment covid komorbid ':'Gagal bridging assesment covid komorbid ').$post_laporan->message.'<br>';
						$response['trans_id'] = $db_ass->TRANS_ID;
//						$response['raw'] = $data_laporan;
//						$response['raw_response'] = $post_laporan;

						if($post_laporan->status){
							$db_kirim = $ci->bridging_ass_covid_model->updateTglKirimAssesmentCovid($params);
							if($db_kirim){
								$response['msg'] .= '(Komorbid) Data kirim berhasil diubah.';
							}else{
								$response['msg'] .= '(Komorbid) Data kirim gagal diubah.';
							}

							$data_log = array(
								'kode_kunjungan' => $params['kode_kunjungan'],
								'noreg' => $params['noreg'],
								'norm' => $params['norm'],
								'jenis_ws' => '2',
								'nama_fungsi' => 'update data komorbid, webservice_helper line '.__LINE__,
								'url' => SIRS_URL_V3."laporancovid19versi3komorbid",
								'isi_ws' => json_encode($data_laporan),
								'response' => json_encode($post_laporan),
								'id_bridging' => $post_laporan->data->id,
								'id_transaction' => $db_ass->TRANS_ID,
								'user' => 1
							);
							logSirsOnlineToDb($data_log);
						}
					}
				}
			}
		}else{
			$response['msg'] .= '(Komorbid) Id Bridging tidak ditemukan.';
		}

		return $response;
	}
}

if (!function_exists('sendBridgingAssCovidSirsOnlineTerapi')) {

	function sendBridgingAssCovidSirsOnlineTerapi($params = array()) {
		$ci = & get_instance();
		$ci->load->model('api/bridging_ass_covid_model');
		$response = array(
			'status' => FALSE,
			'msg' => ''
		);

		$db_ass = $ci->bridging_ass_covid_model->getBridgingAssCovidId($params);
		if(!empty($db_ass->TRANS_ID)) {
			$get_token = getWsSirsOnline(array(
				'url' => SIRS_URL_V3."rslogin",
				'header' => array("Content-type: application/json"),
				'data' => json_encode(array("kode_rs" => SIRS_USER, "password" => SIRS_PASS_V3)),
				'method' => "POST"
			));
			if(!$get_token->status){
				$response['msg'] = $get_token->message;
			}else{

				$db_terapi = $ci->bridging_ass_covid_model->getTerapiPasien($params);
				if($db_terapi === FALSE){
					$response['msg'] .= '(Terapi) Tidak ada data untuk dikirim ke services SIRS.';
				}else{
					foreach ($db_terapi->result() as $key => $value) {

						$data_laporan = array(
							'laporanCovid19Versi3Id' => $db_ass->TRANS_ID,
							'terapiId' => $value->KODE_OBAT_KEMKES,
							'jumlahTerapi' => $value->JUMLAH_OBAT
						);

						$post_laporan = getWsSirsOnline(array(
							'url' => SIRS_URL_V3."laporancovid19versi3terapi",
							'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token->data->access_token),
							'data' => json_encode($data_laporan),
							'method' => "POST"
						));
						$response['status'] = $post_laporan->status;
						$response['msg'] .= (!empty($post_laporan->status) ? 'Berhasil bridging assesment covid terapi ':'Gagal bridging assesment covid terapi ').$post_laporan->message.'<br>';

						if($post_laporan->status){
							$db_kirim = $ci->bridging_ass_covid_model->updateTglKirimAssesmentCovid($params);
							if($db_kirim){
								$response['msg'] .= '(Terapi) Data kirim berhasil diubah.';
							}else{
								$response['msg'] .= '(Terapi) Data kirim gagal diubah.';
							}

							$data_log = array(
								'kode_kunjungan' => $params['kode_kunjungan'],
								'noreg' => $params['noreg'],
								'norm' => $params['norm'],
								'jenis_ws' => '3',
								'nama_fungsi' => 'update data vaksinasi, webservice_helper line '.__LINE__,
								'url' => SIRS_URL_V3."laporancovid19versi3terapi",
								'isi_ws' => json_encode($data_laporan),
								'response' => json_encode($post_laporan),
								'id_bridging' => $post_laporan->data->id,
								'id_transaction' => $db_ass->TRANS_ID,
								'user' => 1
							);
							logSirsOnlineToDb($data_log);
						}
					}
				}
			}
		}else{
			$response['msg'] .= '(Terapi) Id Bridging tidak ditemukan.';
		}

		return $response;
	}
}

if (!function_exists('sendBridgingAssCovidSirsOnlinePemeriksaanLab')) {

	function sendBridgingAssCovidSirsOnlinePemeriksaanLab($params) {
		$ci = & get_instance();
		$ci->load->model(array('api/bridging_ass_covid_model', 'pelayanan_penunjang/laporan_tindakan_covid_model'));
		$response = array(
			'status' => FALSE,
			'msg' => ''
		);

		$db_ass = $ci->bridging_ass_covid_model->getBridgingAssCovidId($params);
		if(!empty($db_ass->TRANS_ID)) {
			$get_token = getWsSirsOnline(array(
				'url' => SIRS_URL_V3."rslogin",
				'header' => array("Content-type: application/json"),
				'data' => json_encode(array("kode_rs" => SIRS_USER, "password" => SIRS_PASS_V3)),
				'method' => "POST"
			));
			if(!$get_token->status){
				$response['msg'] = $get_token->message;
			}
			else{
				$filter = array(
					'groupTindakan' => array('pcr', 'antigen', 'omicron'),
					'idKunjAsal' => $params['kode_kunjungan']
				);

				$db_lab = $ci->laporan_tindakan_covid_model->dataLaporan($filter);

				if($db_lab == NULL){
					$response['msg'] .= '(Lab) Tidak ada data untuk dikirim ke services SIRS.';
				}
				else{
					$arr_pcr = array('01.102.003',
						'01.105.003',
						'01.107.004',
						'01.12.1294',
						'01.12.1295',
						'01.12.1300');
					$arr_antigen = array('01.12.1333');
					$arr_omicron = array('01.12.1364');
					$jenisPemeriksaan = '';

					foreach ($db_lab as $key => $value) {
						$hasilLab = '0';
						if ($value['STATUS_HASIL'] == 'positif') {
							$hasilLab = '1';
						}

						if (in_array($value['KODE_TINDAKAN'], $arr_antigen)) {
							$jenisPemeriksaan = '1';
						}
						else if (in_array($value['KODE_TINDAKAN'], $arr_pcr)) {
							$jenisPemeriksaan = '2';
						}
						else if (in_array($value['KODE_TINDAKAN'], $arr_omicron)) {
							$jenisPemeriksaan = '3';
						}

						if (!empty($jenisPemeriksaan)) {
							$data_laporan = array(
								'laporanCovid19Versi3Id' => $db_ass->TRANS_ID,
								'jenisPemeriksaanLabId' => $jenisPemeriksaan,
								'hasilPemeriksaanLabId' => $hasilLab,
								'tanggalHasilPemeriksaanLab' => $value['TGL_VERIF_HASIL_BRIDGING']
							);

							$post_laporan = getWsSirsOnline(array(
								'url' => SIRS_URL_V3."laporancovid19versi3pemeriksaanlab",
								'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token->data->access_token),
								'data' => json_encode($data_laporan),
								'method' => "POST"
							));
							$response['status'] = $post_laporan->status;
							$response['msg'] .= (!empty($post_laporan->status) ? 'Berhasil bridging assesment covid pemeriksaan lab ':'Gagal bridging assesment covid pemeriksaan lab ').$post_laporan->message.'<br>';
							$response['trans_id'] = $db_ass->TRANS_ID;
//							$response['raw'] = $data_laporan;
//							$response['raw_response'] = $post_laporan;

							if($post_laporan->status){
								$db_kirim = $ci->bridging_ass_covid_model->updateTglKirimAssesmentCovid($params);
								if($db_kirim){
									$response['msg'] .= '(Lab) Data kirim berhasil diubah.';
								}else{
									$response['msg'] .= '(Lab) Data kirim gagal diubah.';
								}

								$data_log = array(
									'kode_kunjungan' => $params['kode_kunjungan'],
									'noreg' => $params['noreg'],
									'norm' => $params['norm'],
									'jenis_ws' => '5',
									'nama_fungsi' => 'update data pemeriksaan lab, webservice_helper line '.__LINE__,
									'url' => SIRS_URL_V3."laporancovid19versi3pemeriksaanlab",
									'isi_ws' => json_encode($data_laporan),
									'response' => json_encode($post_laporan),
									'id_bridging' => $post_laporan->data->id,
									'id_transaction' => $db_ass->TRANS_ID,
									'user' => 1
								);
								logSirsOnlineToDb($data_log);
							}
						}
					}
				}
			}
		}else{
			$response['msg'] .= ' (Lab) Id Bridging tidak ditemukan.';
		}

		return $response;
	}
}

if (!function_exists('sendBridgingAssCovidSirsOnlineStatusKeluar')) {

	function sendBridgingAssCovidSirsOnlineStatusKeluar($params = array()) {
		$ci = & get_instance();
		$ci->load->model('api/bridging_ass_covid_model');
		$response = array(
			'status' => FALSE,
			'msg' => ''
		);

		$db_ass = $ci->bridging_ass_covid_model->getBridgingAssCovidId($params);
		if(!empty($db_ass->TRANS_ID)) {
			$get_token = getWsSirsOnline(array(
				'url' => SIRS_URL_V3."rslogin",
				'header' => array("Content-type: application/json"),
				'data' => json_encode(array("kode_rs" => SIRS_USER, "password" => SIRS_PASS_V3)),
				'method' => "POST"
			));
			if(!$get_token->status){
				$response['msg'] = $get_token->message;
			}else{

				$db_status_keluar = $ci->bridging_ass_covid_model->getRegistrasiKeluar(array('kode_kunjungan' => $params['kode_kunjungan']));
				if($db_status_keluar){
					$response['msg'] .= '(Status Keluar) Tidak ada data untuk dikirim ke services SIRS.';
				}else{
					foreach ($db_status_keluar as $key => $value) {

						$data_laporan = array(
							'laporanCovid19Versi3Id' => $db_ass->TRANS_ID,
							'tanggalKeluar' => $value->TGL_KELUAR,
							'statusKeluarId' => $value->KODE_KEMKES,
							'penyebabKematianId' => null,
							'penyebabKematianLangsungId' => null,
							'statusPasienSaatMeninggalId' => null,
							'komorbidCoInsidenId' => null
						);

						$post_laporan = getWsSirsOnline(array(
							'url' => SIRS_URL_V3."laporancovid19versi3statuskeluar",
							'header' => array("Content-type: application/json", "Authorization: Bearer ".$get_token->data->access_token),
							'data' => json_encode($data_laporan),
							'method' => "POST"
						));
						$response['status'] = $post_laporan->status;
						$response['msg'] .= (!empty($post_laporan->status) ? 'Berhasil bridging assesment covid status keluar ':'Gagal bridging assesment covid status keluar ').$post_laporan->message.'<br>';
						$response['raw'] = $data_laporan;

						if($post_laporan->status){
							$db_kirim = $ci->bridging_ass_covid_model->updateTglKirimAssesmentCovid($params);
							if($db_kirim){
								$response['msg'] .= '(Status Keluar) Data kirim berhasil diubah.';
							}else{
								$response['msg'] .= '(Status Keluar) Data kirim gagal diubah.';
							}
						}

						$data_log = array(
							'kode_kunjungan' => $params['kode_kunjungan'],
							'noreg' => $params['noreg'],
							'norm' => $params['norm'],
							'jenis_ws' => '6',
							'nama_fungsi' => 'update data status keluar, webservice_helper line '.__LINE__,
							'url' => SIRS_URL_V3."laporancovid19versi3statuskeluar",
							'isi_ws' => json_encode($data_laporan),
							'response' => json_encode($post_laporan),
							'id_bridging' => $post_laporan->data->id,
							'id_transaction' => $db_ass->TRANS_ID,
							'user' => 1
						);
						logSirsOnlineToDb($data_log);
					}
				}
			}
		}else{
			$response['msg'] .= 'Id Bridging tidak ditemukan.';
		}

		return $response;
	}
}


if (!function_exists('apotekOnline')) {

	/* Parameters:
	 * (string) no_reg       : Nomor Registrasi Pasien, atau
	 * (string) tkpas_id     : ID Registrasi Pasien, atau
	 * (string) trsv_id      : ID Reservasi Pasien, atau
	 * (string) kode_booking : Nomor kodebooking pasien di WS BPJS.
	 * (number) task_id      : Kode Task Id (MANDATORY)
	 *                         1 (mulai waktu tunggu admisi), 
	 *                         2 (akhir waktu tunggu admisi/mulai waktu layan admisi), 
	 *                         3 (akhir waktu layan admisi/mulai waktu tunggu poli), 
	 *                         4 (akhir waktu tunggu poli/mulai waktu layan poli),  
	 *                         5 (akhir waktu layan poli/mulai waktu tunggu farmasi), 
	 *                         6 (akhir waktu tunggu farmasi/mulai waktu layan farmasi membuat obat), 
	 *                         7 (akhir waktu obat selesai dibuat),
	 *                         99 (tidak hadir/batal)
	 *
	 * Return:
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 * (array) params  : parameters input (untuk debugging jika error)
	 *
	 * Author: Nanda W
	 * Last Updated: 2022-02-02 11:35:55 AM
	 */
	function apotekOnline($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
			'params' => array(),
		);

		$_allowed_function = array(
			/***** Referensi *****/
			'ref_dpho' => array(
				'method' => 'get',
				'url' => 'referensi/dpho', // Daftar Obat DPHO
			),
			'ref_poli' => array(
				'method' => 'get',
				'url' => 'referensi/poli/'. @$params['data']['POLI_BPJS'], // Daftar Obat Poli
			),
			'ref_ppk' => array(
				'method' => 'get',
				'url' => 'referensi/ppk', // Pencarian data fasilitas kesehatan
			),
			'setting_apotek' => array(
				'method' => 'get',
				'url' => 'referensi/settingppk/read/'.WS_BPJS_APOTEK_KODE_PPK, // Lihat Setting Apotek
			),
			'ref_spesialistik' => array(
				'method' => 'get',
				'url' => 'referensi/spesialistik', // Pencarian data spesialistik
			),
			'ref_obat' => array(
				'method' => 'get',
				'url' => 'referensi/obat', // Pencarian obat
			),
			/***** Obat *****/
			'obatnonracikan' => array(
				'method' => 'post',
				'url' => 'obatnonracikan/v3/insert', // Simpan Obat Non Racikan
			),
			'obatracikan' => array(
				'method' => 'post',
				'url' => 'obatracikan/v3/insert', // Simpan Obat Racikan
			),
			/***** Pelayanan Obat *****/
			'hapus_pelayanan_obat' => array(
				'method' => 'delete',
				'url' => 'pelayanan/obat/hapus', // Hapus Pelayanan Obat			
			),
			'daftar_pelayanan_obat' => array(
				'method' => 'get',
				'url' => 'pelayanan/obat/daftar/'. @$params['data']['NO_SEP'], // Daftar Pelayanan Obat	perbaikan dari dokumentasi {Base URL}/{Service Name}/obat/daftar/{Parameter 1}		
			),
			'riwayat_pelayanan_obat' => array(
				'method' => 'get',
				'url' => 'riwayatobat/'. @$params['data']['tanggal_awal'] .'/'. @$params['data']['tanggal_akhir'] .'/'. @$params['data']['no_kartu'], // Riwayat Pelayanan Obat
			),
			/***** Resep *****/
			'resep' => array(
				'method' => 'post',
				'url' => 'sjpresep/v3/insert', // Simpan Resep
			),
			'hapus_resep' => array(
				'method' => 'delete',
				'url' => 'hapusresep', // Hapus Resep
			),
			'daftar_resep' => array(
				'method' => 'post',
				'url' => 'daftarresep', // Daftar Resep yang sudah tersimpan
			),
			/***** SEP *****/
			'cek_sep' => array(
				'method' => 'get',
				'url' => 'sep/'. @$params['data']['NO_SEP'], // Pengecekan SEP
			),
			/***** Monitoring *****/
			'data_klaim' => array(
				'method' => 'get',
				'url' => 'monitoring/klaim/'. @$params['data']['bulan'] .'/'. @$params['data']['tahun'] .'/'. @$params['data']['jenis_obat'] .'/'. @$params['data']['status'], // Pengecekan Data Klaim
			),
		);
		$api_method_url = $_allowed_function[$params['function']]['url'];
		if (defined('WS_BPJS_APOTEK') && WS_BPJS_APOTEK != 'off') {
			$ci = & get_instance();
			if (defined('WS_BPJS_APOTEK_URL') && $api_method_url) {
				if (isset($params['data'])) {
					$urlWS = WS_BPJS_APOTEK_URL.$api_method_url;
					$custId = WS_BPJS_APOTEK_CUST_ID;
					$custKey = WS_BPJS_APOTEK_CUST_KEY;

					$ci->load->library('rest');
					Requests::register_autoloader();
					
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$data = $params['data'];
							if ($_allowed_function[$params['function']]['method'] == 'get') { // GET
								$header = generateHeaderWSApotekBPJS();
								$request = Requests::get($urlWS, $header);
							} else if ($_allowed_function[$params['function']]['method'] == 'post') { // POST
								$header = generateHeaderWSApotekBPJS('Application/x-www-form-urlencoded');
								$request = Requests::post($urlWS, $header, json_encode($data));
							}
							else if ($_allowed_function[$params['function']]['method'] == 'delete'){
                                $header = generateHeaderWSApotekBPJS(null, 'delete');
//                                $request = Requests::delete($urlWS, $header, json_encode($data));

                                $curl = curl_init();

                                curl_setopt_array($curl, [
                                    CURLOPT_URL => $urlWS,
                                    CURLOPT_RETURNTRANSFER => true,
                                    CURLOPT_ENCODING => "",
                                    CURLOPT_MAXREDIRS => 10,
                                    CURLOPT_TIMEOUT => 30,
                                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                    CURLOPT_CUSTOMREQUEST => "DELETE",
                                    CURLOPT_POSTFIELDS => json_encode($data),
                                    CURLOPT_HTTPHEADER => $header,
                                ]);

                                $response = curl_exec($curl);
                                $err = curl_error($curl);

                                curl_close($curl);

                                if ($err) {
                                    $ret['status'] = 0;
                                    $ret['msg'] = $err;
                                } else {
                                    $ret['status'] = 1;
                                    $ret['data'] = json_decode($response);
                                }
//                                if (ENVIRONMENT != 'production') {
                                    $ret['params'] = $params;
//                                }
                                if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
                                    echo json_encode($ret);
                                }
                                else {
                                    return $ret;
                                }
                                exit();
							}
							$ret['status_code'] = $request->status_code;
							if (!empty($request->body)) {
								
								// $ret = json_decode($request->body);
								// echo "<pre>".print_r($ret->response,true)."</pre>";
								// exit();

								$response = json_decode($request->body);
								$ret['status'] = 1;
								if (!empty($response->response)) {
									// $response->response = decryptLzstring($response->response,$header,WS_BPJS_APOTEK_CUST_ID,WS_BPJS_APOTEK_CUST_KEY);
									$pr_decrypt['id'] = WS_BPJS_APOTEK_CUST_ID;
									$pr_decrypt['key'] = WS_BPJS_APOTEK_CUST_KEY;
									$encrypted_string = $response->response;

									include_once(APPPATH . "libraries/VclaimLzstring.php");
									$VclaimLzstring = new VclaimLzstring();
									$decrypted = $VclaimLzstring->string_decrypt_lzstring($encrypted_string, $header, $pr_decrypt);
									$decompressed = $VclaimLzstring->decompress_lzstring($decrypted);
									$decompressed_array = json_decode($decompressed);
									$response->response = $decompressed_array;
								}
								$ret['data'] = $response;

//								if (ENVIRONMENT != 'production') {
									$ret['params'] = $params;
//								}
								$param_log = array(
									'tipe_request' => strtoupper($_allowed_function[$params['function']]['method']),
									'url' => $urlWS,
									'fungsi_server' => 'webservice_helper@'.__FUNCTION__.' line '.__LINE__,
									'fungsi_client' => !empty($params['function']) ? $params['function'] : 'apotek_online',
									'parameter_kirim' => json_encode($data),
									'response' => json_encode($response),
									'tipe_ws' => 'apotek_online',
									'no_reg' => !empty($params['no_reg']) ? $params['no_reg'] : null,
									'waktu' => !empty($data['waktu']) ? $data['waktu'] : null,
									'user' => 1,
								);
								logWSToDb($param_log);
							} else {
								$ret['msg'] = 'Tidak dapat response dari server BPJS! (bpjs)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service BPJS! (bpjs)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				} else {
					$ret['msg'] = 'Parameter tidak valid! (simetriss)';
					$ret['params'] = $params;
				}
			}

		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS BPJS Apotek Online disabled! (simetriss)';
			$ret['params'] = $params;
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}


}

if (!function_exists('generateHeaderFHIR')) {
	/* 
	 * Return:
		{
		    "refresh_token_expires_in": "0",
		    "api_product_list": "[IHSv1]",
		    "api_product_list_json": [
		        "IHSv1"
		    ],
		    "organization_name": "ihs-1-339301",
		    "developer.email": "mufid.arifin@gmail.com",
		    "token_type": "BearerToken",
		    "issued_at": "1656488143863",
		    "client_id": "kFUsqiALMGwUbcd1YAPcraY1sOoyKHPdyYNAyXvzTR6h4Fuv",
		    "access_token": "iCtdkOzdxuy81CakvMJRNGzhcNY0",
		    "application_name": "1c2c4593-f831-4e29-8a92-9b3582392e30",
		    "scope": "",
		    "expires_in": "3599",
		    "refresh_count": "0",
		    "status": "approved"
		}
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Nova
	 * Last Updated: 2022-06-29 14:27:00
	 */
	function generateHeaderFHIR($params = array()) {
		$header_with_token = array('Content-Type' => 'application/json');

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			$ci = & get_instance();
			if (defined('WS_FHIR_AUTH_API')) {
				$urlWS = WS_FHIR_AUTH_API.'accesstoken?grant_type=client_credentials';
				$custId = WS_FHIR_CUST_ID;
				$custKey = WS_FHIR_CUST_KEY;
				$ci->load->library('rest');
				Requests::register_autoloader();
				try {
					$isUp = 0;
					

					if(!empty($params['isUp'])){
						$isUp = $params['isUp'];
					}else{
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
					} 
					if ($isUp) {
						$data = array(
							'client_id' => $custId,
							'client_secret' => $custKey,
						);
						$header = array('Content-Type' => 'application/x-www-form-urlencoded');
						$request = Requests::post($urlWS, $header, $data);
						if (!empty($request->body)) {
							$response = json_decode($request->body);
							$header_with_token['Authorization'] = 'Bearer ' . $response->access_token;
						}
					}
				} catch (Exception $e) {
					// $ret['msg'] = $e->getMessage();
				}
			}
		}
		return $header_with_token;
	}

}



if (!function_exists('fhirCreatePasien')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Nova
	 * Last Updated: 2022-06-29 14:27:00
	 */
	function fhirCreatePasien($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['resourceType'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API."Patient";
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES
							$payload = json_encode($params);
							//  Initiate curl
							$ch = curl_init();

							// Attach encoded JSON string to the POST fields
							curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['params'] = $params;
								$ret['url'] = $urlWS;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}

if (!function_exists('fhirPasienByNIK')) {
	/* 
	 * Return json :
		{ "entry": [ { "fullUrl": "https://fhir-poc.dto.kemkes.go.id/Patient/100000030009", "resource": { "_birthDate": { "extension": [ { "url": "http://hl7.org/fhir/StructureDefinition/patient-birthTime", "valueDateTime": "1944-11-17T15:39:00+07:00" } ] }, "active": true, "address": [ { "city": "#######", "country": "ID", "extension": [ { "extension": [ { "url": "province", "valueCode": "10" }, { "url": "city", "valueCode": "1010" }, { "url": "district", "valueCode": "1010101" }, { "url": "village", "valueCode": "1010101101" }, { "url": "rt", "valueCode": "1" }, { "url": "rw", "valueCode": "2" } ], "url": "https://fhir.kemkes.go.id/r4/StructureDefinition/AdministrativeCode" } ], "line": [ "### ##### ### ###### ##### ### #### ###### #### #### ## #### ### ########" ], "postalCode": "12950", "use": "home" } ], "birthDate": "1990-01-01", "communication": [ { "language": { "coding": [ { "code": "id", "display": "Indonesian", "system": "urn:ietf:bcp:47" } ], "text": "Indonesian" }, "preferred": true } ], "deceasedBoolean": false, "extension": [ { "url": "https://fhir.kemkes.go.id/r4/StructureDefinition/birthPlace", "valueAddress": { "city": "Jakarta", "country": "ID" } } ], "gender": "male", "id": "100000030009", "identifier": [ { "system": "https://fhir.kemkes.go.id/id/ihs-number", "use": "official", "value": "100000030009" }, { "system": "https://fhir.kemkes.go.id/id/nik", "use": "official", "value": "################" } ], "maritalStatus": { "coding": [ { "code": "M", "display": "Married", "system": "http://terminology.hl7.org/CodeSystem/v3-MaritalStatus" } ], "text": "Married" }, "meta": { "lastUpdated": "2022-06-13T16:50:39.368307+00:00", "profile": [ "https://fhir.kemkes.go.id/r4/StructureDefinition/Patient|4.0.1", "https://fhir.kemkes.go.id/r4/StructureDefinition/Patient" ], "versionId": "MTY1NTEzOTAzOTM2ODMwNzAwMA" }, "multipleBirthBoolean": false, "name": [ { "family": "Santoso", "given": [ "Budi" ], "suffix": [ "MSc" ], "text": "Budi Santoso", "use": "official" } ], "resourceType": "Patient", "telecom": [ { "system": "phone", "use": "mobile", "value": "###########" }, { "system": "email", "use": "home", "value": "####################" } ] }, "search": { "mode": "match" } } ], "resourceType": "Bundle", "total": 1, "type": "searchset" }

	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Nova
	 * Last Updated: 2022-06-29 14:27:00
	 */
	function fhirPasienByNIK($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['nik'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					// $params['nik'] = '3171022809990001';
					// $urlWS = WS_FHIR_API."Patient";s
					$urlWS = WS_FHIR_API."Patient?identifier=https://fhir.kemkes.go.id/id/nik|".$params['nik'];
					//$urlWS = WS_FHIR_API."Patient/199900030005";
					// $urlWS = WS_FHIR_API."Patient?given=eric&birthplace=jakarta";
					// $data = array('identifier'=>"https://fhir.kemkes.go.id/id/nik|".$params['nik']);
					 
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
							 
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES

							//  Initiate curl
							$ch = curl_init();

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$param_log = array(
						            'tipe_request' => 'GET',
						            'url' => $urlWS,
						            'fungsi_server' => 'webservice_helper line '.__LINE__,
						            'fungsi_client' => 'get patient by NIK SATUSEHAT',
						            'parameter_kirim' => json_encode($params),
						            'response' => json_encode($response),
						            'user' => 1,
						        );
						        logWSToDb($param_log);
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter NIK kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}

}

if (!function_exists('fhirPasienByID')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Nova
	 * Last Updated: 2022-06-29 14:27:00
	 */
	function fhirPasienByID($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['id'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					// $params['id'] = '100000030009';
					// $urlWS = WS_FHIR_API."Patient";s
					$urlWS = WS_FHIR_API."Patient/".$params['id'];
					//$urlWS = WS_FHIR_API."Patient/199900030005";
					// $urlWS = WS_FHIR_API."Patient?given=eric&birthplace=jakarta";
					// $data = array('identifier'=>"https://fhir.kemkes.go.id/id/nik|".$params['nik']);
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES

							//  Initiate curl
							$ch = curl_init();

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter NIK kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}

}

if (!function_exists('fhirPractitionerByNIK')) {
	/*
	 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Nova
	 * Last Updated: 2022-06-29 14:27:00
	 */
	function fhirPractitionerByNIK($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['nik'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					// $params['nik'] = '3171022809990001';
					// $urlWS = WS_FHIR_API."Patient";s
					$urlWS = WS_FHIR_API."Practitioner?identifier=https://fhir.kemkes.go.id/id/nik|".$params['nik'];
					//$urlWS = WS_FHIR_API."Patient/199900030005";
					// $urlWS = WS_FHIR_API."Patient?given=eric&birthplace=jakarta";
					// $data = array('identifier'=>"https://fhir.kemkes.go.id/id/nik|".$params['nik']);
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES

							//  Initiate curl
							$ch = curl_init();

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['url'] = $urlWS;
								$param_log = array(
						            'tipe_request' => 'GET',
						            'url' => $urlWS,
						            'fungsi_server' => 'webservice_helper line '.__LINE__,
						            'fungsi_client' => 'get practitioner by NIK SATUSEHAT',
						            'parameter_kirim' => json_encode($params),
						            'response' => json_encode($response),
						            'user' => 1,
						        );
						        logWSToDb($param_log);
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter NIK kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}

}

if (!function_exists('fhirEncounterUpdate')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Nova
	 * Last Updated: 2022-06-29 14:27:00
	 */
	function fhirEncounterUpdate($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {

			if (!empty($params['id'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API."Encounter/".$params['id'];
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {

							$params = array(
								"id" => $params['id'],
								"resourceType" => "Encounter",
								"status" => "arrived",
								"class" => array(
									"system" => TERM_HL7_V3_ACTCODE,
									"code" => "AMB",
									"display" => "ambulatory"
								),
								"subject" => array(
									"reference" => "Patient/".$params['id_pasien_ihs'],
									"display" => $params['nama_pasien']
								),
								"participant" => array(
									array(
										"type" => array(
											array(
												"coding" => array(
													array(
														"system" => TERM_HL7_V3_PARTICIPATIONTYPE,
														"code" => "ATND",
														"display" => "attender"
													)
												)
											)
										),
										"individual" => array(
											"reference" => "Practitioner/".$params['id_dokter_ihs']
										)
									)
								),
								"period" => array(
									"start" => $params['tgl_registrasi']
								),
								"location" => array(
									array(
										"location" => array(
											"reference" => "Location/".$params['id_lokasi_ihs'],
											"display" => $params['nama_lokasi_ihs']
										)
									)
								),
								"diagnosis" => $params['array_diagnosa'],
								"statusHistory" => array(
									array(
										"status" => "arrived",
										"period" => array(
											"start" => $params['tgl_registrasi']
										)
									),
									array(
										"status" => "finished",
										"period" => array(
											"start" => $params['tgl_keluar']
										)
									)
								),
							   "serviceProvider" => array(
							        "reference" =>"Organization/".WS_FHIR_ORGANIZATION_ID
							    )
							);

							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES
							$payload = json_encode($params);
							//  Initiate curl
							$ch = curl_init();

							curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');

							// Attach encoded JSON string to the POST fields
							curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['param'] = $params;
								$ret['url'] = $urlWS;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}

if (!function_exists('fhirEncounter')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Nova
	 * Last Updated: 2022-06-29 14:27:00
	 */
	function fhirEncounter($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		$params = array(
			"resourceType" => "Encounter",
			"status" => "arrived",
			"class" => array(
				"system" => TERM_HL7_V3_ACTCODE,
				"code" => "AMB",
				"display" => "ambulatory"
			),
			"subject" => array(
				"reference" => "Patient/".$params['id_pasien_ihs'],
				"display" => $params['nama_pasien']
			),
			"participant" => array(
				array(
					"type" => array(
						array(
							"coding" => array(
								array(
									"system" => TERM_HL7_V3_PARTICIPATIONTYPE,
									"code" => "ATND",
									"display" => "attender"
								)
							)
						)
					),
					"individual" => array(
						"reference" => "Practitioner/".$params['id_dokter_ihs']
					)
				)
			),
			"period" => array(
				"start" => $params['tgl_registrasi']
			),
			"location" => array(
				array(
					"location" => array(
						"reference" => "Location/".$params['id_lokasi_ihs'],
						"display" => $params['nama_lokasi_ihs']
					)
				)
			),
			"statusHistory" => array(
				array(
					"status" => "arrived",
					"period" => array(
						"start" => $params['tgl_registrasi']
					)
				),
				array(
					"status" => "finished",
					"period" => array(
						"start" => $params['tgl_keluar']
					)
				)
			),
		   "serviceProvider" => array(
		        "reference" =>"Organization/".WS_FHIR_ORGANIZATION_ID
		    )
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['resourceType'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API."Encounter";
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES
							$payload = json_encode($params);
							//  Initiate curl
							$ch = curl_init();

							// Attach encoded JSON string to the POST fields
							curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}

if (!function_exists('fhirCondition')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Nova
	 * Last Updated: 2022-06-29 14:27:00
	 */
	function fhirCondition($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		$params = array("resourceType"=>"Condition",
	       "clinicalStatus"=>array(
	          "coding"=>array(
	             array(
	                "system"=> TERM_HL7_CONDITION_CLINICAL,
	                "code"=>"active",
	                "display"=>"Active"
	             )
	          )
	       ),
	       "category"=>array(
	          array(
	             "coding"=>array(
	                array(
	                   "system"=>TERM_HL7_CONDITION_CATEGORY,
	                   "code"=>"encounter-diagnosis",
	                   "display"=>"Encounter Diagnosis"
	                )
	             )
	          )
	       ),
	       "code"=>array(
	          "coding"=>array(
	             array(
	                "system"=>TERM_ICD_10,
	                "code"=>!empty($params['kode']) ? $params['kode'] : '',
	                "display"=>!empty($params['penyakit']) ? $params['penyakit'] : ''
	             )
	          )
	       ),
	       "subject"=>array(
	          "reference"=>"Patient/".$params['id_pasien_ihs'],
	          "display"=>"Budi Santoso"
	       ),
	       "encounter"=>array(
	          "reference"=>"Encounter/".$params['id_encounter_ihs']
	       ));

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['resourceType'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API."Condition";
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES
							$payload = json_encode($params);
							//  Initiate curl
							$ch = curl_init();

							// Attach encoded JSON string to the POST fields
							curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['params'] = $params;
								$ret['url'] = $urlWS;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}

if (!function_exists('fhirBundle')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Nova
	 * Last Updated: 2022-06-29 14:27:00
	 */
	function fhirBundle($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['resourceType'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API;
					try {
					 
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES
							$payload = json_encode($params,JSON_UNESCAPED_SLASHES);
							//  Initiate curl
							$ch = curl_init();

							// Attach encoded JSON string to the POST fields
							curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['params'] = $params;
								$ret['url'] = $urlWS;
								$param_log = array(
						            'tipe_request' => 'POST',
						            'url' => $urlWS,
						            'fungsi_server' => 'webservice_helper line '.__LINE__,
						            'fungsi_client' => 'kirim bundle SATUSEHAT',
						            'parameter_kirim' => json_encode($params),
						            'response' => json_encode($response),
						            'is_save_clob' => 1,
						            'user' => 1,
						        );
						        logWSToDb($param_log);
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret,JSON_UNESCAPED_SLASHES);
		}
		else {
			return $ret;
		}
	}
}


if (!function_exists('fhirCreateOrganization')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Nova
	 * Last Updated: 2022-06-29 14:27:00
	 */
	function fhirCreateOrganization($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['resourceType'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API."Organization";
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES
							$payload = json_encode($params);
							//  Initiate curl
							$ch = curl_init();

							// Attach encoded JSON string to the POST fields
							curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['params'] = $params;
								$ret['url'] = $urlWS;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}


if (!function_exists('fhirCreateLocation')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Nova
	 * Last Updated: 2022-06-29 14:27:00
	 */
	function fhirCreateLocation($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['resourceType'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API."Location";
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES
							$payload = json_encode($params);
							//  Initiate curl
							$ch = curl_init();

							// Attach encoded JSON string to the POST fields
							curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['params'] = $params;
								$ret['url'] = $urlWS;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}


if (!function_exists('fhirPutLocation')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Nova
	 * Last Updated: 2023-10-30 15:00:00
	 */
	function fhirPutLocation($params = array(),$id="") {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['resourceType'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API."Location/".$id;
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES
							$payload = json_encode($params);
							//  Initiate curl
							$ch = curl_init();

							// Attach encoded JSON string to the POST fields
							curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
							
							curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['params'] = $params;
								$ret['url'] = $urlWS;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}


/// <<<KANKER 
if (!function_exists('episodeOfCareByID')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih 
	 * Last Updated: 2024-04-02
	 */
	function episodeOfCareByID($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			///
			$patientId = $params["patientId"];
			$organizationId = !empty($organizationId) ? "&organization=" . $params["organizationId"] : "";
			$status = "&status=" . !empty($status) ? $params["status"] : "";
	 
			if (!empty($patientId)) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API . "EpisodeOfCare?patient=$patientId&type=cancer$status$organizationId";
					 
					try {						 
						// $isUp = @get_headers($urlWS, 1);
						$isUp = 1;  ///zzz accesstoken
					 
						// if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1));
							// $header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES
 
							//  Initiate curl
							$ch = curl_init();

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						// } else {
						// 	$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						// }
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter ID IHS kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}


if (!function_exists('createEpisodeOfCare')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2024-04-02
	 */
	function createEpisodeOfCare($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);
	 
		$organizationId = WS_FHIR_ORGANIZATION_ID;
		$patientId = $params["patientId"];
		$patientName= $params["patientName"];
		$startDateTime= $params["startDateTime"]; ///startDateTime
		$eocId= $params["eocId"];
		$status= $params["status"];

		$newParam = array(
				"resourceType" => "EpisodeOfCare",
				"identifier" => array(
					array(
						"system" => "http://sys-ids.kemkes.go.id/episode-of-care/$organizationId",
						"value" => "$eocId"
					)
				),
				"status" => "$status",
				"statusHistory" => array(
					array(
						"status" => "$status",
						"period" => array(
							"start" => $startDateTime
						)
					)
				),
				"type" => array(
					array(
						"coding" => array(
							array(
								"system" => TERM_KEMKES_EPISODEOFCARE_TYPE,
								"code" => "cancer",
								"display" => "Cancer Management Care"
							)
						)
					)
				),
				"patient" => array(
					"reference" => "Patient/$patientId",
					"display" => $patientName
				),
				"managingOrganization" => array(
					"reference" => "Organization/$organizationId"
				),
				"period" => array(
					"start" => $startDateTime
				)
			);
 

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($newParam['resourceType'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API."EpisodeOfCare";
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES
							$payload = json_encode($newParam);
							//  Initiate curl
							$ch = curl_init();

							// Attach encoded JSON string to the POST fields
							curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['params'] = $params;
								$ret['url'] = $urlWS;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}


if (!function_exists('finishedEpisodeOfCare')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2024-04-02
	 */
	function finishedEpisodeOfCare($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		$episodeOfCareId = $params["episodeOfCareId"];

		$organizationId = WS_FHIR_ORGANIZATION_ID;
		$patientId = $params["patientId"];
		$patientName = $params["patientName"];
		$startDateTimeActive = $params["startDateTimeActive"];
		$endDateTimeActive = $params["endDateTimeActive"];
		$startDateTimeFinished = $params["startDateTimeFinished"];
		$endDateTimeFinished = $params["endDateTimeFinished"];
		$startDateTimePeriod = $params["startDateTimePeriod"];
		$endDateTimePeriod = $params["endDateTimePeriod"];

		$newParam = array(
			"resourceType" => "EpisodeOfCare",
			"id" => $episodeOfCareId,
			"identifier" => array(
				array(
					"system" => "http://sys-ids.kemkes.go.id/episode-of-care/$organizationId",
					"value" => "EOC998802"
				)
			),
			"status" => "finished",
			"statusHistory" => array(
				array(
					"status" => "active",
					"period" => array(
						"start" => $startDateTimeActive,
						"end" => $endDateTimeActive
					)
				),
				array(
					"status" => "finished",
					"period" => array(
						"start" => $startDateTimeFinished,
						"end" => $endDateTimeFinished
					)
				)
			),
			"type" => array(
				array(
					"coding" => array(
						array(
							"system" => TERM_KEMKES_EPISODEOFCARE_TYPE,
							"code" => "cancer",
							"display" => "Cancer Management Care"
						)
					)
				)
			),
			"patient" => array(
				"reference" => "Patient/$patientId",
				"display" => $patientName
			),
			"managingOrganization" => array(
				"reference" => "Organization/$organizationId"
			),
			"period" => array(
				"start" => $startDateTimePeriod,
				"end" => $endDateTimePeriod
			)
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['resourceType'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API."EpisodeOfCare";
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES
							$payload = json_encode($newParam);
							//  Initiate curl
							$ch = curl_init();

							// Attach encoded JSON string to the POST fields
							curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['params'] = $params;
								$ret['url'] = $urlWS;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}


if (!function_exists('patchEpisodeOfCareIdToEncounter')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2024-08-26
	 */
	function patchEpisodeOfCareIdToEncounter($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);


		$organizationId = WS_FHIR_ORGANIZATION_ID;
		$episodeOfCareId = $params["episodeOfCareId"];
		$encounterId = $params["encounterId"];
		$op = $params["op"];
	
		$newParam = array(
			array(
				"op" => "add",
				"path" => "/episodeOfCare",
				"value" => array(
					array(
						"reference" => "EpisodeOfCare/$episodeOfCareId"

					)
				),
			)
		);
		
		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($encounterId)) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API."Encounter/$encounterId";
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES
							$payload = json_encode($newParam);
													
							//  Initiate curl
							$ch = curl_init();

							curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');

							// Attach encoded JSON string to the POST fields
							curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json-patch+json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['params'] = $params;
								$ret['url'] = $urlWS;
								$ret['params_encode'] = $payload;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}

if (!function_exists('patchEpisodeOfCare')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2024-04-02
	 */
	function patchEpisodeOfCare($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);


		$organizationId = WS_FHIR_ORGANIZATION_ID;
		$episodeOfCareId = $params["episodeOfCareId"];
		$statusEocCanReg = $params["statusEocCanReg"];
	 
		$newParam = array(
			array(
				"op" => "replace",
				"path" => "/status",
				"value" => $statusEocCanReg,
			)
		);
		
		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($episodeOfCareId)) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API."EpisodeOfCare/$episodeOfCareId";
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES
							$payload = json_encode($newParam);
													
							//  Initiate curl
							$ch = curl_init();

							curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');

							// Attach encoded JSON string to the POST fields
							curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json-patch+json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['params'] = $params;
								$ret['url'] = $urlWS;
								$ret['params_encode'] = $payload;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}

if (!function_exists('patchKankerBasisDiagonis')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2024-06-07
	 */
	function patchKankerBasisDiagonis($params = array()) {
		
		$newParam = [];
		$newParam["requestType"] = $params["requestType"];
		$newParam["patientId"] = $params["patientId"];
		$newParam["patientName"] = $params["patientName"];
		$newParam["encounterId"] = $params["encounterId"];
		$newParam["recordedDate"] = $params["recordedDate"] . "+00:00";	
		$newParam["idUpdate"] = $params["idUpdate"];
		
		$diagnosaKode = $params["diagnosaKode"];
		$diagnosaDisplay = $params["diagnosaDisplay"];

		$inputBasisDiagonis = $params["inputBasisDiagonisKodeCanReg"];
		$inputBasisDiagonisDisplay = $params["inputBasisDiagonisDisplay"];
		
		$newParam["category"] = array(
			array(
				"coding" => array(
					array(
						"system" => TERM_HL7_CONDITION_CATEGORY,
						"code" => "encounter-diagnosis",
						"display" => "Encounter Diagnosis"
					)
				)
			)
		);

		$newParam["code"] = array(
			"coding" => array(
				array(
					"system" => TERM_ICD_10,
					"code" => "$diagnosaKode",
					"display" => "$diagnosaDisplay"
				),
			)
		);

		$newParam["evidence"] = array(
			array(
				"code" => array(array(
					"coding" => array(
						array(
							"system" => TERM_SNOMED,
							"code" => "$inputBasisDiagonis",
							"display" => "$inputBasisDiagonisDisplay",
						),
					),
				),
				),
			),
		);

 
		$ret = patchFhirKankerCondition($newParam);
		return $ret;		 
	}
}

if (!function_exists('patchKankerTopografiMorfologiPerilakuGrade')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2024-04-02
	 */
	function patchKankerTopografiMorfologiPerilakuGrade  ($params = array()) {
 
		$newParam = [];
		$newParam["requestType"] = $params["requestType"];
		$newParam["patientId"] = $params["patientId"];
		$newParam["patientName"] = $params["patientName"];
		$newParam["encounterId"] = $params["encounterId"];
		$newParam["recordedDate"] = $params["recordedDate"] . "+00:00";	
		$newParam["idUpdate"] = $params["idUpdate"];
		
		$topografiCode = $params["inputTopographyKodeCanReg"];
		$topografiDisplay = $params["inputTopographyDisplay"];
		
		$morfologiCode = $params["inputMorphologyKodeCanReg"];
		$morfologiDisplay = $params["inputMorphologyDisplay"];
		
		$perilakuCode = $params["inputBehaviorKodeCanReg"];
		$perilakuDisplay = $params["inputBehaviorDisplay"];
		
		$gradeCode = $params["inputGradeTumorKodeCanReg"];
		$gradeDisplay = $params["inputGradeTumorDisplay"];
		
		$newParam["category"] = array(
			array(
				"coding" => array(
					array(
						"system" => TERM_HL7_CONDITION_CATEGORY,
						"code" => "problem-list-item",
						"display" => "Problem List Item"
					)
				)
			)
		);

		$newParam["code"] = array(
			"coding" => array(
				array(
					"system" => TERM_KEMKES_ICDO_TOPOGRAPHY,
					"code" => "$topografiCode",
					"display" => "$topografiDisplay"
				),
				array(
					"system" => TERM_KEMKES_ICDO_MORPOLOGY,
					"code" => "$morfologiCode",
					"display" => "$morfologiDisplay"
				),
				array(
					"system" => TERM_SNOMED,
					"code" => "$perilakuCode",
					"display" => "$perilakuDisplay"
				)
			)
		);

		$newParam["stage"] = array(
			array(
				"summary" => array(
					"coding" => array(
						array(
							"system" => TERM_SNOMED,
							"code" => "$gradeCode",
							"display" => "$gradeDisplay"
						)
					)
				),
				"type" => array(
					"coding" => array(
						array(
							"system" => TERM_SNOMED,
							"code" => "370114008",
							"display" => "Histological grades"
						)
					)
				)
			)
		);

		$ret = patchFhirKankerCondition($newParam);
		return $ret;		 
	}
}

if (!function_exists('patchKankerTnmStadium')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2024-04-02
	 */
	function patchKankerTnmStadium($params = array()) {		
		$newParam = [];		
		$newParam["requestType"] = $params["requestType"];
		$newParam["patientId"] = $params["patientId"];
		$newParam["patientName"] = $params["patientName"];
		$newParam["encounterId"] = $params["encounterId"];
		$newParam["recordedDate"] = $params["recordedDate"] . "+00:00";	
		$newParam["idUpdate"] = $params["idUpdate"];

		$tCode = $params["inputTumorT"];
		// // // $tDisplay = $params["tDisplay"];
		
		$nCode = $params["inputNodesN"];
		// // // $nDisplay = $params["nDisplay"];
		
		$mCode = $params["inputMetastaseM"];
		// // // $mDisplay = $params["mDisplay"];
		
		$stadiumCode = $params["inputStadiumKodeCanReg"];
		$stadiumDisplay = $params["inputStadiumDisplay"];

		
		$newParam["category"] = array(
			array(
				"coding" => array(
					array(
						"system" => TERM_HL7_CONDITION_CATEGORY,
						"code" => "problem-list-item",
						"display" => "Problem List Item"
					)
				)
			)
		);

		$newParam["code"] = array(
			"coding" => array(
				array(
					"system" => TERM_KEMKES_MEDICATION_CANCER_T_CATEGORY,
					"code" => "$tCode",
					"display" => "$tCode"
				),
				array(
					"system" => TERM_KEMKES_MEDICATION_CANCER_N_CATEGORY,
					"code" => "$nCode",
					"display" => "$nCode"
				),
				array(
					"system" => TERM_KEMKES_MEDICATION_CANCER_M_CATEGORY,
					"code" => "$mCode",
					"display" => "$mCode"
				)
			)
		);

		$newParam["stage"] = array(
			array(
				"summary" => array(
					"coding" => array(
						array(
							"system" => TERM_SNOMED,
							"code" => "$stadiumCode",
							"display" => "$stadiumDisplay"
						)
					)
				),
				"type" => array(
					"coding" => array(
						array(
							"system" => TERM_SNOMED,
							"code" => "254292007",
							"display" => "Tumor staging"
						)
					)
				)
			)
		);
		
		$ret = patchFhirKankerCondition($newParam);
		return $ret;		 
	}
}

if (!function_exists('patchKankerPerluasanLateralitasMetastasis')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2024-04-02
	 */
	function patchKankerPerluasanLateralitasMetastasis($params = array()) {
		$newParam = [];
		$newParam["requestType"] = $params["requestType"];
		$newParam["patientId"] = $params["patientId"];
		$newParam["patientName"] = $params["patientName"];
		$newParam["encounterId"] = $params["encounterId"];
		$newParam["recordedDate"] = $params["recordedDate"] . "+00:00";
		$newParam["idUpdate"] = $params["idUpdate"];

		$perluasanCode = $params["inputPerluasanKodeCanReg"];
		$perluasanDisplay = $params["inputPerluasanKodeCanReg"];
		
		$inputLateralityCanReg = $params["inputLateralityCanReg"]; 
		 

		$newParam["category"] = array(
			array(
				"coding" => array(
					array(
						"system" => TERM_HL7_CONDITION_CATEGORY,
						"code" => "problem-list-item",
						"display" => "Problem List Item"
					)
				)
			)
		);

		$newParam["code"] = array(
			"coding" => array(
				array(
					"system" => TERM_SNOMED,
					"code" => "$perluasanCode",
					"display" => "$perluasanDisplay"
				)
			)
		);

		$lateralityCoding = [];
		foreach ($inputLateralityCanReg as $row) {
			array_push($lateralityCoding, array(				
				"system" => TERM_SNOMED,
				"code" => $row["code"],
				"display" => $row["display"]
			));
		}
		
		$newParam["bodySite"] = array(
			array(
				"coding" => $lateralityCoding
			)
		);

		$ret = patchFhirKankerCondition($newParam);
		return $ret;		 
	}
}

if (!function_exists('patchFhirKankerCondition')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2024-04-02
	 */
	function patchFhirKankerCondition($params = array()) {
 
		$patientId = $params["patientId"];
		$patientName = $params["patientName"];
		$encounterId = $params["encounterId"];
		$recordedDate = $params["recordedDate"];		 

		$newParam = array(
			"resourceType" => "Condition",
			"subject" => array(
				"reference" => "Patient/$patientId",
				"display" => $patientName
			),
			"encounter" => array(
				"reference" => "Encounter/$encounterId"
			),
			"recordedDate" => $recordedDate
		);

		
		if($params["isBatal"] == "1"){
			$newParam["verificationStatus"] = array(
				"coding" => array(
					array(
						"system" => TERM_HL7_CONDITION_VER_STATUS,
						"code" => "entered-in-error"
					)
				)
			);
		}else{
			$newParam["verificationStatus"] = array(
				"coding" => array(
					array(
						"system" => TERM_HL7_CONDITION_VER_STATUS,
						"code" => "confirmed"
					)
				)
			);
			$newParam["clinicalStatus"] = array(
				"coding" => array(
					array(
						"system" => TERM_HL7_CONDITION_CLINICAL,
						"code" => "active",
						"display" => "Active"
					)
				)
			);
		}

		if(!empty($params["category"])) $newParam["category"] = $params["category"];
		if(!empty($params["code"])) $newParam["code"] = $params["code"];
		if(!empty($params["stage"])) $newParam["stage"] = $params["stage"];		
		if(!empty($params["bodySite"])) $newParam["bodySite"] = $params["bodySite"]; 
		if(!empty($params["evidence"])) $newParam["evidence"] = $params["evidence"];

		$param = [];
		$param["idUpdate"] = $params["idUpdate"];
		$param["requestType"] = $params["requestType"];
		$param["resourceType"] = "Condition";
		$param["payload"] = $newParam;

		$ret = fhirSendResource($param); 
		// // //  pr(3881);
		return $ret;
	}
}

if (!function_exists('patchKankerTerapiServiceRequest')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2024-07-04
	 */
	function patchKankerTerapiServiceRequest($params = array()) {
 
		$patientId = $params["patientId"];
		$patientName = $params["patientName"];
		$encounterId = $params["encounterId"];
		
		$terapiSystem = $params["terapiSystem"]; //http://hl7.org/fhir/sid/icd-9-cm
		$terapiCode = $params["terapiCode"]; //"85.41"
		$terapiDisplay = $params["terapiDisplay"]; //"Unilateral simple mastectomy"
		$startDateYmd = $params["startDateYmd"];
		$endDateYmd = $params["endDateYmd"];
		$practitionerId = $params["practitionerId"];
		$practitionerName = $params["practitionerName"];
		$conditionId = $params["conditionId"];		

		$newParam = array(
			"resourceType" => "ServiceRequest",
            "identifier"=> array(
                array(
					"system" => "Patient/$patientId",
					"value" => "00001"
                )
            ),
			"status" => "active",
			"intent" => "original-order",
			"priority" => "routine",
            "category"=> array(
                array(
                    "coding"=> array(
                        array(
							"system" => TERM_SNOMED,
							"code" => "277132007",
							"display" => "Therapeutic procedure"
                        )
                    )
                )
            ),
			"code" => array(
				"coding" => array(
					array(
						"system" => $terapiSystem,
						"code" => $terapiCode,
						"display" => $terapiDisplay
					)
				)
			),
			"subject" => array(
				"reference" => "Patient/$patientId",
				"display" => $patientName
			),
			"encounter" => array(
				"reference" => "Encounter/$encounterId"
			),
			"occurrenceDateTime" => $startDateYmd, //"2023-11-13T08:30:00+00:00",
			"authoredOn" => $startDateYmd, //"2023-11-07T08:30:00+00:00",
			"requester" => array(
				"reference" =>  "Practitioner/$practitionerId",
				"display" => $practitionerName
			),
            "performer"=> array(
                array(
					"reference" =>  "Practitioner/$practitionerId",
					"display" => $practitionerName
                ),
            ),
            "reasonReference"=> array(
                array(
					"reference" =>  "Condition/$conditionId",
                ),
            ),
 
			// // // "reasonCode" => array(
			// // // 	"coding" => array(
			// // // 		array(
			// // // 			"system" => TERM_ICD_10,
			// // // 			"code" => "C50.2 xxx",
			// // // 			"display" => "Malignant neoplasm: Upper-inner quadrant of breast xxx"
			// // // 		)
			// // // 	)
			// // // ), 
 
		);
		
		$param = [];
		$param["resourceType"] = "ServiceRequest";
		$param["payload"] = $newParam;

		$ret = fhirSendResource($param); 
		
		return $ret;
	}
}

if (!function_exists('patchKankerTerapi')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2024-07-04
	 */
	function patchKankerTerapi($params = array()) {
 
		$patientId = $params["patientId"];
		$patientName = $params["patientName"];
		$encounterId = $params["encounterId"];
		
		$terapiSystem = $params["terapiSystem"]; //http://hl7.org/fhir/sid/icd-9-cm
		$terapiCode = $params["terapiCode"]; //"85.41"
		$terapiDisplay = $params["terapiDisplay"]; //"Unilateral simple mastectomy"
		$startDateYmd = $params["startDateYmd"];
		$endDateYmd = $params["endDateYmd"];
		$practitionerId = $params["practitionerId"];
		$practitionerName = $params["practitionerName"];	 
		$serviceRequestTindakan = $params["serviceRequestTindakan"];
		$note = $params["note"];
		$type = $params["requestType"];
		$status = $type == "delete" ? "not-done" : "completed"; ///https://satusehat.kemkes.go.id/platform/docs/id/terminology/standar-terminologi/ hal:77 
		$type = $type == "delete" ? "put" : $type;
 
		//
		$serviceRequest = patchKankerTerapiServiceRequest($params);	// baiknya ini realtime di perencanaan
		// // // pr($serviceRequest);
		$serviceRequestId = $serviceRequest["data"]->id;	// baiknya ini realtime di perencanaan
 
		if(empty($serviceRequestId)){
			return array (
				'status' => 0,
				'msg' => "patchKankerTerapiServiceRequest-" . $serviceRequest["data"]->issue[0]->code,
				'data' => $serviceRequest["data"],
				'serviceRequest' => $serviceRequest,
			);
		}

		$newParam = array(
			"resourceType" => "Procedure",
			"status" => $status,
			"category" => array(
				"coding" => array(
					array(
						"system" => TERM_SNOMED,
						"code" => "277132007",
						"display" => "Therapeutic procedure"
					)
				)
			),
			"code" => array(
				"coding" => array(
					array(
						"system" => $terapiSystem,
						"code" => $terapiCode,
						"display" => $terapiDisplay
					)
				)
			),
			"subject" => array(
				"reference" => "Patient/$patientId",
				"display" => $patientName
			),
			"encounter" => array(
				"reference" => "Encounter/$encounterId"
			),
			"performedPeriod" => array(
				"start" =>  $startDateYmd,
				"end" =>  $endDateYmd
			),
			"performer" => array(
				array(
					"actor" => array(
						"reference" => "Practitioner/$practitionerId",
						"display" => "$practitionerName"
					)
				)
			), 
			// // // "reasonCode" => array(
			// // // 	"coding" => array(
			// // // 		array(
			// // // 			"system" => TERM_ICD_10,
			// // // 			"code" => "C50.2 xxx",
			// // // 			"display" => "Malignant neoplasm: Upper-inner quadrant of breast xxx"
			// // // 		)
			// // // 	)
			// // // ),
			"basedOn" => array(
				array(
					"reference" =>  "ServiceRequest/$serviceRequestId",
				)
			),
			"note" => array(
				array(
					"text" => $pval->NOTE
				)
			),
 
		);

		$param = [];
		$param["requestType"] = $type;
		$param["resourceType"] = "Procedure";
		$param["payload"] = $newParam;
 
		$ret = fhirSendResource($param); 
 
		return $ret;
	}
}


if (!function_exists('fhirSendResource')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2024-06-07
	 */
	function fhirSendResource($params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);
  
		$resourceType = $params["resourceType"];
		$idUpdate = $params["idUpdate"];
		
		$queryStringIdUpdate = "";
		$requestType = "";
		if(empty($params["requestType"])){
			$requestType = "POST";
		}else{
			$requestType = $params["requestType"];
			if($requestType == "PUT" ){
				$queryStringIdUpdate = "/$idUpdate";
				$params["payload"]["id"] = $idUpdate;
			}
		}
 
		$payload = json_encode($params["payload"]);

		// if($resourceType == 'Procedure') pr($params["payload"]); zzz
 
		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($resourceType)) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API.$resourceType.$queryStringIdUpdate;
					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderFHIR(array('isUp' => 1)); ///$header = generateHeaderFHIR(); ES 
							//  Initiate curl
							$ch = curl_init();

							curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($requestType));

							// Attach encoded JSON string to the POST fields
							curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response CURLOPT_CUSTOMREQUEST
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							// Set the url
							curl_setopt($ch, CURLOPT_URL, $urlWS);

							// Execute
							$result=curl_exec($ch);

							// Closing
							curl_close($ch);

							// if($resourceType == 'Procedure') pr($urlWS);
							
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['params'] = $params;
								$ret['params_encode'] = $payload;
								$ret['url'] = $urlWS;
							   
							} else {
								$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service FHIR! (fhir)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}
 

/// KANKER>>>

/// <<<KFA 

if (!function_exists('generateHeaderKFA')) {
	/* 
	 * Return:
			{
				"refresh_token_expires_in": "0",
				"api_product_list": "[api-dev]",
				"api_product_list_json": [
					"api-dev"
				],
				"organization_name": "ihs-prod-1",
				"developer.email": "egihsugiatnapns@gmail.com",
				"token_type": "BearerToken",
				"issued_at": "1681441439931",
				"client_id": "Roy52xxg8XHydMrGEBhwr9ONpOU3VAxE4EX3yiRA1CyQM0hD",
				"access_token": "2AdHmjGiRbohxPNX2yAZV7ekuvVL",
				"application_name": "a8853fb7-9efc-4f6f-b321-aea435b77ac0",
				"scope": "",
				"expires_in": "3599",
				"refresh_count": "0",
				"status": "approved"
			}
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2023-04-14 10:53:00
	 */
	function generateHeaderKFA($params = array()) {
		$header_with_token = array('Content-Type' => 'application/json');

		if (defined('WS_KFA') && WS_KFA != 'off') {
			$ci = & get_instance();
			if (defined('WS_KFA_AUTH_API')) {
				$urlWS = WS_KFA_AUTH_API.'accesstoken?grant_type=client_credentials';
				$custId = WS_KFA_CUST_ID;
				$custKey = WS_KFA_CUST_KEY;
				$ci->load->library('rest');
				Requests::register_autoloader();
				try {
					$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
					if ($isUp) {
						$data = array(
							'client_id' => $custId,
							'client_secret' => $custKey,
						);
						$header = array('Content-Type' => 'application/x-www-form-urlencoded');
						$request = Requests::post($urlWS, $header, $data);
						if (!empty($request->body)) {
							$response = json_decode($request->body);
							$header_with_token['Authorization'] = 'Bearer ' . $response->access_token;
						}
					}
				} catch (Exception $e) {
					// $ret['msg'] = $e->getMessage();
				}
			}
		}
		return $header_with_token;
	}

}

if (!function_exists('kfaGetProducts')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2023-04-14 10:53:00
	 */
	function kfaGetProducts($querySearch) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);
		if (defined('WS_KFA') && WS_KFA != 'off') {
			if (!empty($querySearch)) {
				$ci = & get_instance();
				 
				if (defined('WS_KFA_API')) {
					$querySearch = preg_replace("/ /i", "%20", $querySearch);
					$urlWS = WS_KFA_API."/products/all?keyword=$querySearch&page=1&product_type=farmasi&size=100";

					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderKFA();
							// // // $payload = json_encode($params);
							//  Initiate curl
							$ch = curl_init();

							// // Attach encoded JSON string to the POST fields
						    curl_setopt($ch, CURLOPT_POSTFIELDS, []);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
							curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch); 
							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['querySearch'] = $querySearch;
								$ret['url'] = $urlWS;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server KFA! (kfa)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service KFA! (kfa)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS KFA disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}

if (!function_exists('kfaGetProductByKode')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2023-04-14 10:53:00
	 */
	function kfaGetProductByKode($querySearch) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);
		if (defined('WS_KFA') && WS_KFA != 'off') {
			if (!empty($querySearch)) {
				$ci = & get_instance();
				if (defined('WS_KFA_API')) {
					$urlWS = WS_KFA_API."/products?identifier=kfa&code=$querySearch";

					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderKFA();
							// // // $payload = json_encode($params);
							//  Initiate curl
							$ch = curl_init();

							// // Attach encoded JSON string to the POST fields
						    curl_setopt($ch, CURLOPT_POSTFIELDS, []);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
							curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch); 
							
							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['querySearch'] = $querySearch;
								$ret['url'] = $urlWS;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server KFA! (kfa)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service KFA! (kfa)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS KFA disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}

if (!function_exists('kfaGetProductAll')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: Egih
	 * Last Updated: 2023-04-14 10:53:00
	 */
	function kfaGetProductAll($param) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		); 
		$page = $param["page"];
		$size = $param["size"];
		$product_type = "farmasi";

		if (defined('WS_KFA') && WS_KFA != 'off') {
			if (!empty($param)) {
				$ci = & get_instance();
				if (defined('WS_KFA_API')) {
					$urlWS = WS_KFA_API."/products/all?page=$page&size=$size&product_type=$product_type";

					try {
						$isUp = @get_headers($urlWS, 1);
						$isUp = 1;
						if ($isUp) {
							$header = generateHeaderKFA();
							// // // $payload = json_encode($params);
							//  Initiate curl
							$ch = curl_init();

							// // Attach encoded JSON string to the POST fields
						    curl_setopt($ch, CURLOPT_POSTFIELDS, []);

							// Set The Response Format to Json
							curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

							// Disable SSL verification
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

							// Will return the response, if false it print the response
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

							curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
							curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");

							// Set the url
							curl_setopt($ch, CURLOPT_URL,$urlWS);

							// Execute
							$result=curl_exec($ch); 
							
							// Closing
							curl_close($ch);
							if (!empty($result)) {
								$ret['status'] = 1;
								$response = json_decode($result);
								$ret['data'] = $response;
								$ret['querySearch'] = $querySearch;
								$ret['url'] = $urlWS;
							} else {
								$ret['msg'] = 'Tidak dapat response dari server KFA! (kfa)';
							}
						} else {
							$ret['msg'] = 'Tidak terkoneksi ke service KFA! (kfa)';
						}
						
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS KFA disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}

if( !function_exists('generateHeaderHisPas') )
{
	function generateHeaderHisPas($content_type = 'application/json')
	{
		$time = time();

		$data = WS_BPJS_HISTORY_PASIEN_ID . '&' . $time;

		$signature = hash_hmac('sha256', $data, WS_BPJS_HISPAS_CUST_KEY, true);
		$encodedSignature = base64_encode($signature);

		$header = '';

		if (!empty($signature)) {
			$header = array(
				'X-cons-id' => WS_BPJS_HISTORY_PASIEN_ID,
				'X-Timestamp' => $time,
				'X-Signature' => $encodedSignature,
				'Content-Type' => $content_type,
				'user_key' => WS_BPJS_HISPAS_USER_KEY
			);
		}

		return $header;
	}
}

if ( !function_exists('getHistoryPasienBPJS')) {
	function getHistoryPasienBPJS($param='') {
		$ci = & get_instance();
		$ci->load->library('rest');
		Requests::register_autoloader();
		$resp = array('response' => '', 'message' => '');

		if (!empty($param)) {
			$data = array('param' => $param['no_peserta_bpjs'], 'kodedokter' => intval($param['kode_dokter']));

			$url = WS_BPJS_HISPAS_URL;
			$arrayRequestHistory = json_encode($data);
			$header_hispas = generateHeaderHisPas();
			$res = Requests::post($url, $header_hispas, $arrayRequestHistory);
			if ($res->body) {
				$decoded_res = json_decode($res->body);
				if ($decoded_res->metaData->code && $decoded_res->metaData->code = '200') {
					if ($decoded_res->response) {
						$hasil = decryptLzstring($decoded_res->response, $header_hispas, WS_BPJS_HISTORY_PASIEN_ID, WS_BPJS_HISPAS_CUST_KEY);
						$resp['response'] = $hasil;
					}

					if ($decoded_res->metaData->message && $decoded_res->metaData->message !== '') {
						$resp['message'] = $decoded_res->metaData->message;
					}
				} else {
					$resp['response'] = $decoded_res;
					$resp['message'] = !empty($decoded_res->metaData->message) ? $decoded_res->metaData->message : 'Request ke server BPJS gagal.';
				}
			} else {
				$resp['response'] = $res;
				$resp['message'] = 'Request ke server BPJS Gagal dilakukan.';
			}
		} else {
			$resp['message'] = 'Data tidak valid';
		}

		return $resp;
	}
}

if ( !function_exists('cekSEPPasienBPJS')) {
    function cekSEPPasienBPJS($no_sep='') {
        $ci = & get_instance();
        $ci->load->library('rest');
        Requests::register_autoloader();
        $resp = array('response' => '', 'message' => '');

        if (!empty($no_sep)) {

            $url = VCLAIM_BPJS_API_V2.'/SEP/'.$no_sep;
            $header_bpjs = generateHeaderWSBPJS();
            $res = Requests::get($url, $header_bpjs);
            if ($res->body) {
                $decoded_res = json_decode($res->body);
                if ($decoded_res->metaData->code && $decoded_res->metaData->code = '200') {
                    if ($decoded_res->response) {
                        $hasil = decryptLzstring($decoded_res->response, $header_bpjs, VCLAIM_BPJS_CUST_ID, VCLAIM_BPJS_CUST_KEY);
                        $resp['response'] = $hasil;
                    }

                    if ($decoded_res->metaData->message && $decoded_res->metaData->message !== '') {
                        $resp['message'] = $decoded_res->metaData->message;
                    }
                } else {
                    $resp['response'] = $decoded_res;
                    $resp['message'] = !empty($decoded_res->metaData->message) ? $decoded_res->metaData->message : 'Request ke server BPJS gagal.';
                }
            } else {
                $resp['response'] = $res;
                $resp['message'] = 'Request ke server BPJS Gagal dilakukan.';
            }
        } else {
            $resp['message'] = 'Data tidak valid';
        }

        return $resp;
    }
}

if( !function_exists('sendTelegramProsedurCito') ){
	function sendTelegramProsedurCito($msg) {
		$message = '';
		$valid = true;

		if (defined('SEND_TELEGRAM_CHANNEL_CODESTROKE') && SEND_TELEGRAM_CHANNEL_CODESTROKE) {
			/*
			 * post data :
				*  - text : isi pesan (required)
				*  - parse_mode : mode text {Markdown, HTML} (optional)
				*  - disable_web_page_preview : disable link preview {1, 0} (optional)
				*  - system_sender : sistem pengirim
		*/

			if (empty($msg)) {
				$valid = false;
				$message .= 'isi pesan tidak ditemukan';
			}

			if($valid) {
				$ci = & get_instance();
				$ci->load->library('rest');
				$postData = array(
					'text' => $msg,
					'parse_mode' => 'none',
					'disable_web_page_preview' => 0,
					'system_sender' => 'simetriss'
				);

				$url= WS_TELEGRAM."api/sardjito_stroke/broadcast_all";
				Requests::register_autoloader();
				$headers    = array(
					'Accept' => 'application/json',
					'http_user' => '' ,
					'http_pass' => ''
				);

				$request = Requests::post($url,$headers,$postData);
				$result =json_decode($request->body,1);
			} else {
				$result = array('status' => $valid, 'message' => $message);
			}
		} else {
			$result = array('status' => $valid, 'message' => $message);
		}

		return $result;
	}
}

if( !function_exists('sendTelegramMedisChannel') ){
	function sendTelegramMedisChannel($msg, $channelName) {
		$message = '';
		$valid = true;
		if (defined('SEND_TELEGRAM_CHANNEL_MEDIS') && SEND_TELEGRAM_CHANNEL_MEDIS) {
			/*
			 * post data :
				*  - text : isi pesan (required)
				*  - channel : nama channel (required)
				*  - parse_mode : mode text {Markdown, HTML} (optional)
				*  - disable_web_page_preview : disable link preview {1, 0} (optional)
				*  - system_sender : sistem pengirim
		*/

			if (empty($msg)) {
				$valid = false;
				$message .= 'isi pesan tidak ditemukan';
			}

			if($valid) {
				$ci = & get_instance();
				$ci->load->library('rest');
				$postData = array(
					'text' => $msg,
					'channel' => $channelName,
					'parse_mode' => 'none',
					'disable_web_page_preview' => 0,
					'system_sender' => 'simetriss'
				);

				$url= WS_TELEGRAM_MEDIS."api/push/send_to_channel";
				Requests::register_autoloader();
				$headers    = array(
					'Accept' => 'application/json',
					'http_user' => '' ,
					'http_pass' => ''
				);

				$request = Requests::post($url,$headers,$postData);
				$result =json_decode($request->body,1);
			} else {
				$result = array('status' => $valid, 'message' => $message);
			}
		} else {
			$result = array('status' => $valid, 'message' => $message);
		}

		return $result;
	}
}

if (!function_exists('fhirSendRadiologi')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: arif
	 * Last Updated: 2024-03-30 15:00:00
	 */
	function fhirSendRadiologi($service_name = "", $params = array()) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['resourceType'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API.$service_name;
					$ret['url'] = $urlWS;
					$ret['params'] = $params;
					try {
						$header = generateHeaderFHIR(array('isUp' => 1));
						$payload = json_encode($params);
						//  Initiate curl
						$ch = curl_init();

						// Attach encoded JSON string to the POST fields
						curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
						
						// Set The Response Format to Json
						curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

						// Disable SSL verification
						curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

						// Will return the response, if false it print the response
						curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

						// Set the url
						curl_setopt($ch, CURLOPT_URL,$urlWS);

						// Execute
						$result=curl_exec($ch);

						// Closing
						curl_close($ch);
						
						$ret['result'] = $result;
						if (!empty($result)) {
							$ret['status'] = 1;
							$response = json_decode($result);
							$ret['data'] = $response;
							$param_log = array(
					            'tipe_request' => 'POST',
					            'url' => $urlWS,
					            'fungsi_server' => 'webservice_helper line '.__LINE__,
					            'fungsi_client' => 'fhirSendRadiologi',
					            'parameter_kirim' => json_encode($params),
					            'response' => json_encode($response),
					            'user' => 1,
					        );
					        logWSToDb($param_log);
						} else {
							$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
						}
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}else {
			return $ret;
		}
	}
}

if (!function_exists('fhirSendRadiologiGet')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: arif
	 * Last Updated: 2024-03-26
	 */
	function fhirSendRadiologiGet($uri = "") {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($uri)) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					///ImagingStudy?identifier=http://sys-ids.kemkes.go.id/acsn/100025610|24021921003201
					$urlWS = WS_FHIR_API.$uri;
					$ret['url'] = $urlWS;
					try {
						$header = generateHeaderFHIR(array('isUp' => 1));
						//  Initiate curl 
						$ch = curl_init();

						// Set The Response Format to Json
						curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

						// Disable SSL verification
						curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

						// Will return the response, if false it print the response
						curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

						// Set the url
						curl_setopt($ch, CURLOPT_URL,$urlWS);

						// Execute
						$result=curl_exec($ch);

						// Closing
						curl_close($ch);
						if (!empty($result)) {
							$ret['status'] = 1;
							$response = json_decode($result);
							$ret['data'] = $response;
							$param_log = array(
					            'tipe_request' => 'GET',
					            'url' => $urlWS,
					            'fungsi_server' => 'webservice_helper line '.__LINE__,
					            'fungsi_client' => 'fhirSendRadiologiGet',
					            'parameter_kirim' => json_encode(array()),
					            'response' => json_encode($response),
					            'user' => 1,
					        );
					        logWSToDb($param_log);
						} else {
							$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
						}
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
if (!function_exists('fhirSendCoverage')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: HAFIDZ
	 * Last Updated: 2024-11-25 15:00:00
	 */
	function fhirSendCoverage($service_name = "", $params = array(), $noreg = null) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['resourceType'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API.$service_name;
					$ret['url'] = $urlWS;
					$ret['params'] = $params;
					try {
						$header = generateHeaderFHIR(array('isUp' => 1));
						$payload = json_encode($params);
						//  Initiate curl
						$ch = curl_init();

						// Attach encoded JSON string to the POST fields
						curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
						
						// Set The Response Format to Json
						curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

						// Disable SSL verification
						curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

						// Will return the response, if false it print the response
						curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

						// Set the url
						curl_setopt($ch, CURLOPT_URL,$urlWS);

						// Execute
						$result=curl_exec($ch);

						// Closing
						curl_close($ch);
						
						$ret['result'] = $result;
						if (!empty($result)) {
							$ret['status'] = 1;
							$response = json_decode($result);
							$ret['data'] = $response;
							$param_log = array(
					            'tipe_request' => 'POST',
					            'url' => $urlWS,
					            'fungsi_server' => 'webservice_helper line '.__LINE__,
					            'fungsi_client' => 'fhirSendCoverage',
					            'parameter_kirim' => json_encode($params),
					            'response' => json_encode($response),
					            'user' => 1,
					            'no_reg' => $noreg,
					        );
					        $dt = logWSToDb($param_log);
					        $ret['dt'] = $dt;
						} else {
							$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
						}
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}else {
			return $ret;
		}
	}
}
if (!function_exists('fhirSendAccount')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: HAFIDZ
	 * Last Updated: 2024-11-25 15:00:00
	 */
	function fhirSendAccount($service_name = "", $params = array(),$noreg = null) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['resourceType'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API.$service_name;
					$ret['url'] = $urlWS;
					$ret['params'] = $params;
					try {
						$header = generateHeaderFHIR(array('isUp' => 1));
						$payload = json_encode($params);
						//  Initiate curl
						$ch = curl_init();

						// Attach encoded JSON string to the POST fields
						curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
						
						// Set The Response Format to Json
						curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

						// Disable SSL verification
						curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

						// Will return the response, if false it print the response
						curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

						// Set the url
						curl_setopt($ch, CURLOPT_URL,$urlWS);

						// Execute
						$result=curl_exec($ch);

						// Closing
						curl_close($ch);
						
						$ret['result'] = $result;
						if (!empty($result)) {
							$ret['status'] = 1;
							$response = json_decode($result);
							$ret['data'] = $response;
							$param_log = array(
					            'tipe_request' => 'POST',
					            'url' => $urlWS,
					            'fungsi_server' => 'webservice_helper line '.__LINE__,
					            'fungsi_client' => 'fhirSendAccount',
					            'parameter_kirim' => json_encode($params),
					            'response' => json_encode($response),
					            'user' => 1,
					             'no_reg' => $noreg,
					        );
								logWSToDb($param_log);
						} else {
							$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
						}
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}else {
			return $ret;
		}
	}
}

if (!function_exists('fhirSendChargeItem')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: HAFIDZ
	 * Last Updated: 2024-11-25 15:00:00
	 */
	function fhirSendChargeItem($service_name = "", $params = array(), $types,$noreg = null) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['resourceType'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API.$service_name;
					$ret['url'] = $urlWS;
					$ret['params'] = $params;
					// try {
						$header = generateHeaderFHIR(array('isUp' => 1));
						$payload = json_encode($params);
						//  Initiate curl
						$ch = curl_init();

						// Attach encoded JSON string to the POST fields
						curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
						
						// Set The Response Format to Json
						curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

						// Disable SSL verification
						curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

						// Will return the response, if false it print the response
						curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

						// Set the url
						curl_setopt($ch, CURLOPT_URL,$urlWS);

						// Execute
						$result=curl_exec($ch);

						// Closing
						curl_close($ch);
						
						$ret['result'] = $result;
						if (!empty($result)) {
							$ret['status'] = 1;
							$response = json_decode($result);
							$ret['data'] = $response;
							$param_log = array(
					            'tipe_request' => 'POST',
					            'url' => $urlWS,
					            'fungsi_server' => 'webservice_helper line '.__LINE__,
					            'fungsi_client' => 'fhirSendChargeItem '.$types,
					            'parameter_kirim' => json_encode($params),
					            'response' => json_encode($response),
					            'user' => 1,
					            'no_reg' => $noreg,
					        );
					        $dt = logWSToDb($param_log);
					        $ret['dt'] = $dt;
						} else {
							$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
						}
					// } catch (Exception $e) {
						// $ret['msg'] = $e->getMessage();
					// }
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}else {
			return $ret;
		}
	}
}

if (!function_exists('fhirSendInvoice')) {
	/* 
	 * (int) status    : 1: sukses | 0: error
	 * (string) msg    : Pesan error
	 * (array) data    : return data (jika ada)
	 *
	 * Author: HAFIDZ
	 * Last Updated: 2024-11-25 15:00:00
	 */
	function fhirSendInvoice($service_name = "", $params = array(),$fhirSendInvoice = null) {
		$ret = array (
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);

		if (defined('WS_FHIR') && WS_FHIR != 'off') {
			if (!empty($params['resourceType'])) {
				$ci = & get_instance();
				if (defined('WS_FHIR_API')) {
					$urlWS = WS_FHIR_API.$service_name;
					$ret['url'] = $urlWS;
					$ret['params'] = $params;
					try {
						$header = generateHeaderFHIR(array('isUp' => 1));
						$payload = json_encode($params);
						//  Initiate curl
						$ch = curl_init();

						// Attach encoded JSON string to the POST fields
						curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
						
						// Set The Response Format to Json
						curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Authorization: '.$header['Authorization']));

						// Disable SSL verification
						curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

						// Will return the response, if false it print the response
						curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

						// Set the url
						curl_setopt($ch, CURLOPT_URL,$urlWS);

						// Execute
						$result=curl_exec($ch);

						// Closing
						curl_close($ch);
						
						$ret['result'] = $result;
						if (!empty($result)) {
							$ret['status'] = 1;
							$response = json_decode($result);
							$ret['data'] = $response;
							$param_log = array(
					            'tipe_request' => 'POST',
					            'url' => $urlWS,
					            'fungsi_server' => 'webservice_helper line '.__LINE__,
					            'fungsi_client' => 'fhirSendInvoice',
					            'parameter_kirim' => json_encode($params),
					            'response' => json_encode($response),
					            'user' => 1,
					            'no_reg' => $noreg,
					        );
								logWSToDb($param_log);
						} else {
							$ret['msg'] = 'Tidak dapat response dari server FHIR! (fhir)';
						}
					} catch (Exception $e) {
						$ret['msg'] = $e->getMessage();
					}
				}
			} else {
				$ret['msg'] = 'parameter kosong';
			}
		} else {
			$ret['status'] = 1;
			$ret['msg'] = 'Fitur WS FHIR disabled! (simetriss)';
		}
		
		if(!empty($params['output_type']) && $params['output_type'] == 'echo') {
			echo json_encode($ret);
		}else {
			return $ret;
		}
	}
}
}