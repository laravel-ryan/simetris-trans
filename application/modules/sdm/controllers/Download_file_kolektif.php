<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Download_file_kolektif extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper', 'application_helper', 'all_registrasi_helper')); // all_registrasi_helper: untuk mengambil fungsi showDropdownAgama
		$model = array('sdm/trans_penugasan_pegawai_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index()
	{
		$y = urlencode('1588229036543_2020_02_19_14_41_24.pdf');
		echo "<a href ='".site_url('sdm/Download_file_kolektif/downloadFTPMultiple/').$y."'>TEST</a><br />";
		echo "<a href ='".site_url('sdm/Download_file_kolektif/downloadFTPMultiple/1618297490347_rsz_pdf.png')."'>TEST 2</a>";
	}

	public function downloadFTPMultiple($namaFile = '')
	{
		if($namaFile == ''){
			$arrayFile = array(
				'1588229036543_2020_02_19_14_41_24.pdf',
				'1618297490347_rsz_pdf'
			);
			$fileSetting = 'upload_skketenagakerjaan';
			foreach ($arrayFile as $key => $value) {
				downloadMultipleFromFTP($fileSetting, $value, $value);
			}
		}
		else{
			$fileSetting = 'upload_skketenagakerjaan';
			downloadMultipleFromFTP($fileSetting, $namaFile, $value);
		}
	}

	public function downloadZip()
	{
		$fileName = FCPATH.'uploads\temp_zip_sdm\myzipfile.zip';

		$y = realpath($_SERVER["DOCUMENT_ROOT"].'\simrs7\uploads\temp_zip_sdm\lake.jpg');
		$z = realpath($_SERVER["DOCUMENT_ROOT"].'\simrs7\uploads\temp_zip_sdm\lake.png');

		$x = '../';

		$y = 'lake.jpg';
		$z = 'lake.png';

		$files = array($y, $z);
		$result = $this->createZipArchive($files, $fileName);

		// header("Content-Disposition: attachment; filename=\"".$fileName."\"");
		// header("Content-Length: ".filesize($fileName));
		// readfile($fileName);

		header("Content-type: application/zip");
	    header("Content-Disposition: attachment; filename = $fileName");
	    header("Pragma: no-cache");
	    header("Expires: 0");
	    readfile("$fileName");

		unlink($fileName);
	}

	function createZipArchive($files = array(), $destination = '', $overwrite = false) {

		if(file_exists($destination) && !$overwrite) { return false; }

	   	$validFiles = array();
	   	if(is_array($files)) {
	      	foreach($files as $file) {
	         	if(file_exists($file)) {
	            	$validFiles[] = $file;
	        	}
	      	}
	   	}

	   	if(count($validFiles)) {
	      	$zip = new ZipArchive();
	      	if($zip->open($destination,$overwrite ? ZIPARCHIVE::OVERWRITE : ZIPARCHIVE::CREATE) == true) {
	         	foreach($validFiles as $file) {
	            	$zip->addFile($file,$file);
	         	}
	         	$zip->close();
	         	return file_exists($destination);
	      	}else{
	          	return false;
	      	}
	   	}else{
	      return false;
	   	}
	}
}