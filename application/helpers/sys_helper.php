<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// replacing default logging by nanda 2013/10/24
if ( ! function_exists('log_message_custom')) {
	function log_message_custom($level = 'error', $message = '', $php_error = FALSE, $custom_ext = 'log', $custom_dir = '', $custom_prefik = '') {
		static $_log;
		if (config_item('log_threshold') == 0) {
			return;
		}
		$_log =& load_class('Log');
		$_log->write_log($level, $message, $php_error, $custom_ext, $custom_dir, $custom_prefik);
	}
}

// send WA by nanda
if ( ! function_exists('send_via_wa')) {
	function send_via_wa($nohp = '', $message = '', $footer = TRUE, $type = 'async') {
		if ($footer) {
			$message .= "\n\nTerima kasih dan semoga sehat selalu. \n\n_Mohon tidak membalas pesan ini._ \n\n";
		}
		$clientId = '3'; // default clientId
		return simetris_wa($nohp, $message, null, $clientId, TRUE, 'sys_helper');

		// woowaa deprecated moved to cokwaa
		if ((ENVIRONMENT === 'production' && _ENABLE_WA) || (defined('TESTING_WA') && TESTING_WA === TRUE) ) {
			$quotes = array(
				"_Empat kali empat,_ \n_sama dengan enambelas._ \n_Walaupun anda sempat,_ \n_pesan ini tidak perlu dibalas._",
				"_Beli tempayan,_ \n_di Pasar Kranggan._ \n_Setelah bepergian,_ \n_jangan lupa cuci tangan._",
				"_Ingin mudik ke kampung ortu,_ \n_gagal gegara pandemi corona._ \n_Untuk sementara waktu,_ \n_di rumah aja ya._",
				"_Milea cemberut melulu,_ \n_karena Dilan diam saja._ \n_Kamu di rumah saja dulu,_ \n_biar kami yang bekerja._",
				"_Beli roda,_ \n_di Pasar Baru._ \n_Kami akan terus berdoa,_ \n_agar Anda sehat selalu._",

			);
			$rand_quote = array_rand($quotes);
			if ($footer) {
				$message .= "\n\nTerima kasih dan semoga sehat selalu. \n\n_Mohon tidak membalas pesan ini._ \n\n";
			}
			if (strpos($nohp, '0') == 0) {
				$nohp = '62' . substr($nohp, 1);
			}
			$data = array(
				"phone_number"=> $nohp,
				"message"	=> mb_convert_encoding($message, 'UTF-8', 'auto')
			);
			if ($type == 'sync') {
				$method = 'sendSync';
			}
			else if ($type == 'async_file'){
				$method = 'async_file';
			}
			else {
				$method = 'aSendSync';
			}
			if (defined('WEBHOOK_SEND_WA_URL') && $nohp && !empty($method)) {
				$url = WEBHOOK_SEND_WA_URL;
				$ch = curl_init($url.$method);
				curl_setopt($ch, CURLOPT_BUFFERSIZE, 84000);
				curl_setopt($ch, CURLOPT_POST, TRUE);
				curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_VERBOSE, TRUE);
				curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 0);
				curl_setopt($ch, CURLOPT_TIMEOUT, 360);
				if($res = curl_exec($ch) === false) {
					echo 'Curl error: ' . curl_error($ch);
					return false;
				} else {
					return $res;
				}
			}
			return false;
		} else {
			return null;
		}
	}

}

if ( ! function_exists('simetris_wa')) {
	/*
	17/09/2021
	NN add argument aplication
	 */
	function simetris_wa($noHp, $message = '', $fileOrImageUlr = '', $clientId = '1', $responseType = 'boolean', $application = "", $priority=0) {
		$valid = 1;
		$resMsg = '';
		$resStatus = 0;
		$ci = & get_instance();
		$ci->load->model('main/simetris_wa_model');
		$noHpAsli = $noHp;
		if(empty($noHp)){
			$resMsg .= 'No Hp harus Diisi';
			$valid = 0;
		}
		$noHp = trim($noHp);
		$noHp = preg_replace('/[^0-9]+/', '', $noHp);
		if (strpos($noHp, '0') === 0) {
			$noHp = '62' . substr($noHp, 1);
		}
		if (strpos($noHp, '62') !== 0) {
			$resMsg .= "No Hp tidak valid ($noHpAsli)";
			$valid = 0;
		}
		if(empty($message) && empty($fileOrImageUlr)){
			$resMsg .= 'Parameter message atau fileOrImageUlr harus diisi';
			$valid = 0;
		}
		if($valid == 1){
			$newWa = array(
                    'type' => '1',
                    'client_id' => $clientId,
                    'destination' => $noHp,
                    'messages' =>$message,
                    'file' =>  $fileOrImageUlr,
                    'status' => 0,
                    'Priority' => $priority, /* semakin tinggi nilai priority semakin tinggi prioritas terkirim*/
                    'insertDateTime' => date('Y-m-d H:i:s'),
                    'application' => $application
                );
			if ((ENVIRONMENT === 'production' && _ENABLE_WA) || (defined('TESTING_WA') && TESTING_WA === TRUE) ) {
				$resStatus = $ci->simetris_wa_model->addNew($newWa);
				if($resStatus == 0){
					$resMsg .= 'Gagal saat menambahkan ke Db Wa';
				}
			} else {
				$resStatus = 1;
				$resMsg .= 'WA tidak dikirim karena setting aplikasi! ('.ENVIRONMENT.')';
			}
		}
		if($responseType == 'boolean'){
			return $resStatus;
		}else{
			return array(
				'status' => $resStatus,
				'message' => $resMsg
			);
		}
	}
}

if ( ! function_exists('check_antrian_wa')) {
	/* params:
	 * (string) $noHp             : No HP tujuan
	 * (string) $applicationNote  : Catatan/Keterangan pesan whatsapp
	 *
	 * Return:
	 * (int) status       : 0: Tidak ada dokumen dalam antrian,
	 *                      1: Terdapat dokumen dalam antrian,
	 *                      2: Parameter tidak valid
	 * (string) message   : 0: Tidak terdapat dokumen dalam antrian
	 */
	function check_antrian_wa($noHp, $applicationNote) {

		$valid = 1;
		$resMsg = '';
		$resStatus = 0;
		$ci = & get_instance();
		$ci->load->model('main/simetris_wa_model');
		$noHpAsli = $noHp;
		if(empty($noHp)){
			$resMsg .= 'No Hp harus diisi';
			$valid = 0;
		}
		if (empty($applicationNote)){
			$resMsg .= 'Application note harus diisi';
			$valid = 0;
		}

		$noHp = trim($noHp);
		$noHp = preg_replace('/[^0-9]+/', '', $noHp);
		if (strpos($noHp, '0') === 0) {
			$noHp = '62' . substr($noHp, 1);
		}
		if (strpos($noHp, '62') !== 0) {
			$resMsg .= "No Hp tidak valid ($noHpAsli)";
			$valid = 0;
		}

		if($valid == 1){
			$params = array('no_hp' => $noHp, 'application' => $applicationNote);
			$resStatus = $ci->simetris_wa_model->checkSendedWa($params);
			if ($resStatus == 0) {
				$resMsg .= 'Tidak terdapat antrian pesan,';
			} else if($resStatus == 1) {
				$resMsg .= 'Pesan Whatsapp sudah dalam antrian untuk dikirim, harap menunggu pesan masuk.';
			} else if ($resStatus == 2) {
				$resMsg .= 'Parameter tidak valid.';
			}
		}

		return array(
			'status' => $resStatus,
			'message' => $resMsg
		);
	}
}

?>