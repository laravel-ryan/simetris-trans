<?php

function mc_encrypt($data, $strkey) {
		$key = hex2bin($strkey);

		$iv_size = openssl_cipher_iv_length("aes-256-cbc");
		$iv = openssl_random_pseudo_bytes($iv_size);

		$encrypted = openssl_encrypt($data, "aes-256-cbc", $key, OPENSSL_RAW_DATA, $iv);

		$signature = mb_substr(hash_hmac("sha256", $encrypted, $key, true), 0, 10, "8bit");

		$encoded = chunk_split(base64_encode($signature . $iv . $encrypted));

		return $encoded;
	}

function mc_decrypt($str, $strkey) {
	$key = hex2bin($strkey);

	$iv_size = openssl_cipher_iv_length("aes-256-cbc");

	$decoded = base64_decode($str);
	$signature = mb_substr($decoded, 0, 10, "8bit");
	$iv = mb_substr($decoded, 10, $iv_size, "8bit");
	$encrypted = mb_substr($decoded, $iv_size + 10, NULL, "8bit");

	$cals_signature = mb_substr(hash_hmac("sha256", $encrypted, $key, true), 0, 10, "8bit");

	if (!mc_compare($signature, $cals_signature)) {
		return "SIGNATURE_NOT_MATCH";
	}

	$decrypted = openssl_decrypt($encrypted, "aes-256-cbc", $key, OPENSSL_RAW_DATA, $iv);

	return $decrypted;
}

function mc_compare($a, $b) {
	if (strlen($a) !== strlen($b)) {
		return false;
	}
	$result = 0;
	for ($i = 0; $i < strlen($a); $i++) {
		$result |= ord($a[$i]) ^ ord($b[$i]);
	}
	return $result == 0;
}
?>