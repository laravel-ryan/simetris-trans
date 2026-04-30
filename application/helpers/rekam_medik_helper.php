<?php

if (!function_exists('dataRs')) {

	function dataRs() {
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
		$dataInfoRs = $ci->reg_penunjang_model->dataInfoRS();

		$namaRs = '';
		$kota = '';
		$alamat = '';
		$kontak = '';

		if ($dataInfoRs) {
			/*
			 * POSSIBLE VALUE FROM MODEL:
			 * MRS_NAMA,
			 * MRS_ALAMAT,
			 * MRS_TELP1,
			 * MRS_FAX1,
			 * MRS_KOTA
			 */
			$namaRs = $dataInfoRs->MRS_NAMA;
			$alamat = $dataInfoRs->MRS_ALAMAT;
			if ($dataInfoRs->MRS_KOTA) {
				$alamat .= ' ' . $dataInfoRs->MRS_KOTA;
			}
			if ($dataInfoRs->MRS_TELP1) {
				$kontak .= 'Telp. ' . $dataInfoRs->MRS_TELP1;
			}

			if ($dataInfoRs->MRS_FAX1) {
				$kontak .= ', Fax. ' . $dataInfoRs->MRS_FAX1;
			}

			$kota = $dataInfoRs->MRS_KOTA;
		}

		return array(
			'namaRs' => $namaRs,
			'kota' => $kota,
			'alamat' => $alamat,
			'kontak' => $kontak
		);
	}

}

if (!function_exists('dataRefJenisBerkasRm')) {

	function dataRefJenisBerkasRm($param = array()) {
		$ci = & get_instance();
		$ci->load->model('rekam_medik/input_scan_berkas_rm_model');
		$data_result = $ci->input_scan_berkas_rm_model->loadRefJenisBerkasRm($param = array());
		if ($data_result) {
			return $data_result->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('dataRefJenisBerkasNonRm')) {

	function dataRefJenisBerkasNonRm($param = array()) {
		$ci = & get_instance();
		$ci->load->model('rekam_medik/input_scan_berkas_non_rm_model');
		$data_result = $ci->input_scan_berkas_non_rm_model->loadRefJenisBerkasNonRm($param = array());
		if ($data_result) {
			return $data_result->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('getFileType')) {

	function getFileType($namaFile) {
		$fileType = strtolower(substr(strrchr($namaFile, "."), 1));

		return $fileType;
	}

}
if (!function_exists('getMediaType')) {

	function getMediaType($namaFile) {
		$fileType = getFileType($namaFile);
		if ($fileType == 'gif' || $fileType == 'png' || $fileType == 'jpg' || $fileType == 'jpeg') {
			$mediaType = "image/$fileType";
		} else {
			$mediaType = "application/$fileType";
		}

		return $mediaType;
	}

}

if (!function_exists('getUrlContent')) {

	function getUrlContent($fileSetting, $fullPathFile) {
		$setting = getSettingFileSharingServer($fileSetting);
		if (!empty($setting)) {
			$ip = $setting['SFSSERV_LOKASI_SERVER'];
			$user = $setting['SFSSERV_USERNAME'];
			$pass = $setting['SFSSERV_PASSWORD'];
			$port = $setting['SFSSERV_PORT'];
			$dir_ftp = $setting['SFSSERV_FOLDER'];
			$url = 'ftp://';
			if (!empty($user) && !empty($pass)) {
				$url .= $user . ':' . $pass . '@';
			}
			if (!empty($ip)) {
				$url .= $ip;
			}
			if (!empty($port)) {
				$url .= ':' . $port;
			}
			if (!empty($dir_ftp)) {
				$url .= '/' . $dir_ftp;
			}
			$url .= '/' . $fullPathFile;

			return $url;
		} else {
			return FALSE;
		}
	}

}
/*
 * End of file rekam_medik_helper.php
 * Location : /application/helpers/
 */