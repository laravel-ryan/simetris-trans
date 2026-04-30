<?php

if (!function_exists('qrcodeEncrypt')) {

	function qrcodeEncrypt($string) {
		$ci = & get_instance();
		$ci->load->library('rest');
		Requests::register_autoloader();
		$dataRequest['string_json'] = $string;
		$dataEncrypt = '';
		try {
			$url = WS_DOMAIN . 'crypt/qrcode/encrypt';
			$request = Requests::post($url, array('Accept' => 'application/json'), $dataRequest);
			if ($request->status_code == 200) {
				if (!empty($request->body)) {
					$body = $request->body;
					if (json_decode($body)) {
						$res = json_decode($body);
						if (!empty($res->status) && $res->status == '1') {
							$dataEncrypt = !empty($res->data) ? $res->data : '';
						} else {
							$message = !empty($res->msg) ? $res->msg : 'gagal decrypt';
						}
					} else {
						$message = 'format json salah ' . $body;
					}
				} else {
					$message = 'Tidak ada response dari service';
				}
			} else {
				$message = 'gagal request code ' . $request->status_code;
			}
		} catch (Exception $exc) {
			$message = $exc->getMessage();
		}
		return $dataEncrypt;
	}

}

if (!function_exists('qrcodeDecrypt')) {

	function qrcodeDecrypt($encrypted) {
		$ci = & get_instance();
		$ci->load->library('rest');
		Requests::register_autoloader();
		$dataRequest['string_encripted'] = $encrypted;
		$dataDecrypt = '';
		try {
			$url = WS_DOMAIN . 'crypt/qrcode/decrypt';
			$request = Requests::post($url, array('Accept' => 'application/json'), $dataRequest);
			if ($request->status_code == 200) {
				if (!empty($request->body)) {
					$body = $request->body;
					if (json_decode($body)) {
						$res = json_decode($body);
						if (!empty($res->status) && $res->status == '1') {
							$dataDecrypt = !empty($res->data) ? $res->data : '';
						} else {
							$message = !empty($res->msg) ? $res->msg : 'gagal decrypt';
						}
					} else {
						$message = 'format json salah ' . $body;
					}
				} else {
					$message = 'Tidak ada response dari service';
				}
			} else {
				$message = 'gagal request code ' . $request->status_code;
			}
		} catch (Exception $exc) {
			$message = $exc->getMessage();
		}
		return $dataDecrypt;
	}

}

if (!function_exists('qrcodeGenerate')) {

	function qrcodeGenerate($string) {
		$ci = & get_instance();
		$ci->load->library('ciqrcode');
		$encrypted = qrcodeEncrypt($string);
		$params['data'] = $encrypted;
		header("Content-Type: image/png");
		$ci->ciqrcode->generate($params);
	}

}

if (!function_exists('qrcodeGenerateBase64')) {

	function qrcodeGenerateBase64($string) {
		$ci = & get_instance();
		$ci->load->library('ciqrcode');
		$encrypted = qrcodeEncrypt($string);
		$params['data'] = $encrypted;
		$params['base64'] = TRUE;
		$img = $ci->ciqrcode->generate($params);
		return 'data:image/png;base64,' . $img;
	}

}