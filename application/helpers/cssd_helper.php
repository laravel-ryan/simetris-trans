<?php

if (!function_exists('mstUnit')) {

	function mstUnit($param = array()) {
		$ci = & get_instance();
		$ci->load->model('cssd/cssd_model');
		$data_result = $ci->cssd_model->loadMstUnit($param);
		if ($data_result) {
			return $data_result;
		} else {
			return array();
		}
	}

}

if (!function_exists('mstUnitInstalasi')) {

	function mstUnitInstalasi($param = array()) {
		$ci = & get_instance();
		$ci->load->model('cssd/cssd_model');
		$data_result = $ci->cssd_model->loadMstUnitInstalasi($param);
		if ($data_result) {
			return $data_result;
		} else {
			return array();
		}
	}

}

if (!function_exists('mstInstansiLuarCSSD')) {

	function mstInstansiLuarCSSD($param = array()) {
		$ci = & get_instance();
		$ci->load->model('cssd/cssd_model');
		$data_result = $ci->cssd_model->loadMstInstansiLuarCSSD($param);
		if ($data_result) {
			return $data_result;
		} else {
			return array();
		}
	}

}

if (!function_exists('jenisInstansiLuarCSSD')) {

	function jenisInstansiLuarCSSD($param = array()) {
		$ci = & get_instance();
		$ci->load->model('cssd/cssd_model');
		$data_result = $ci->cssd_model->loadJenisInstansiLuarCSSD($param);
		if ($data_result) {
			return $data_result;
		} else {
			return array();
		}
	}

}

if (!function_exists('pegawaiCSSD')) {

	function pegawaiCSSD($param = array()) {
		$ci = & get_instance();
		$ci->load->model('cssd/cssd_model');
		$data_result = $ci->cssd_model->loadPegawaiCSSD($param);
		if ($data_result) {
			return $data_result;
		} else {
			return array();
		}
	}

}

if (!function_exists('refWaktuAmbil')) {

	function refWaktuAmbil($param = array()) {
		$ci = & get_instance();
		$ci->load->model('cssd/cssd_model');
		$data_result = $ci->cssd_model->loadRefWaktuPengambilan($param);
		if ($data_result) {
			return $data_result;
		} else {
			return array();
		}
	}

}

if (!function_exists('mstInstrumentOperasi')) {

	function mstInstrumentOperasi($param = array()) {
		$ci = & get_instance();
		$ci->load->model('cssd/cssd_model');
		$data_result = $ci->cssd_model->loadMstInstrumentOperasi($param);
		if ($data_result) {
			return $data_result;
		} else {
			return array();
		}
	}

}

if (!function_exists('mstSetInstrumentAlat')) {

	function mstSetInstrumentAlat($param = array()) {
		$ci = & get_instance();
		$ci->load->model('cssd/cssd_model');
		$data_result = $ci->cssd_model->loadMstSetInstrumentAlat($param);
		if ($data_result) {
			return $data_result;
		} else {
			return array();
		}
	}

}

if (!function_exists('jenisAlat')) {

	function jenisAlat($param = array()) {
		$ci = & get_instance();
		$ci->load->model('cssd/cssd_model');
		return array(
			array('KODE' => '1', 'NAMA' => 'SET/SEPERANGKAT ALAT'),
			array('KODE' => '2', 'NAMA' => 'NON SET ALAT')
		);
	}

}

if (!function_exists('transUnit')) {

	function transUnit($param = array()) {
		$ci = & get_instance();
		$ci->load->model('cssd/cssd_model');
		$data_result = $ci->cssd_model->loadTransUnitPegawai($param);
		if ($data_result) {
			return $data_result;
		} else {
			return array();
		}
	}

}

if (!function_exists('refSatuanBarang')) {

	function refSatuanBarang($param = array()) {
		$ci = & get_instance();
		$ci->load->model('cssd/cssd_model');
		$data_result = $ci->cssd_model->loadRefSatuanBarang($param);
		if ($data_result) {
			return $data_result;
		} else {
			return array();
		}
	}

}

if (!function_exists('refMetodeSterilisasi')) {

	function refMetodeSterilisasi($param = array()) {
		$ci = & get_instance();
		$ci->load->model('cssd/cssd_model');
		$data_result = $ci->cssd_model->loadRefMetodeSterilisasi($param);
		if ($data_result) {
			return $data_result;
		} else {
			return array();
		}
	}

}

if (!function_exists('refBungkusSterilisasi')) {

	function refBungkusSterilisasi($param = array()) {
		$ci = & get_instance();
		$ci->load->model('cssd/cssd_model');
		$data_result = $ci->cssd_model->loadRefBungkusSterilisasi($param);
		if ($data_result) {
			return $data_result;
		} else {
			return array();
		}
	}

}


if (!function_exists('mstAsalSterilisasi')) {

	function mstAsalSterilisasi($param = array()) {
		$ci = & get_instance();
		$ci->load->model('cssd/cssd_model');
		$data_result = $ci->cssd_model->loadMstAsalSterilisasi($param);
		if ($data_result) {
			return $data_result;
		} else {
			return array();
		}
	}

}
