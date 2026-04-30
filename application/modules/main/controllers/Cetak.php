<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Cetak extends MY_Controller {

	function __construct() {
		parent::__construct();
	}

	// kuda print 
	public function print_langsung($ip='', $namaprint=''){
		if (!$ip) {
			$ip = $_GET['ip'];
		}
		if (!$namaprint) {
			$namaprint = $_GET['printer'];
		}
		$string_print ="ini hasil print - server - dari IP printer $ip dengan nama share '$namaprint'  \n\n\n\n\n\n\n\n\n";
		$string_print .= chr(27) . chr(64);
		$string_print .= chr(29) . chr(86) . chr(1);
		$result ='';
		$result = $this->sendToPrinterEpsonLX($ip,$namaprint,$string_print);
		echo $result;
		die;
	}
}