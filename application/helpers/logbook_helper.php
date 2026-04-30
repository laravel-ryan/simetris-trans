<?php

if (!function_exists('showDropdownJenisPelayanan')) {
	/*
	 * mengembalikan pilihan instalasi yang ada (level 1)
	 */

	function showDropdownJenisPelayanan($value = '', $exclude = array('')) {
		$ci = & get_instance();
		$ci->load->model('logbook/logbook_perawat_model');
		$data = $ci->logbook_perawat_model->showDropdownJenisPelayananModel();
		$respon = '';
		$i = 0;
		foreach ($data as $row) {
			if (!in_array($row->MINS_KODE, $exclude)) {
				$i++;
				if ($value == $row->MINS_KODE) {
					$respon .= '<option value="' . $row->MINS_KODE . '" selected>' . $row->MINS_NAMA . '</option>';
				} else {
					$respon .= '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
				}
			}
		}
		if ($i > 1) {
			$respon = '<option value="">...</option>' . $respon;
		}
		return $respon;
	}

}


if (!function_exists('showDropdownStatusPembayaran')) {
	/*
	 * mengembalikan pilihan instalasi yang ada (level 1)
	 */

	function showDropdownStatusPembayaran($value = '', $ex = array('')) {
		$ci = & get_instance();
		$ci->load->model('logbook/logbook_perawat_model');
		$data = $ci->logbook_perawat_model->showDropdownStatusPembayaranModel();
		$respon = '';
		$i = 0;
		foreach ($data as $row) {
			if (!in_array($row->RSKPAS_KODE, $ex)) {
				$i++;
				if ($value == $row->RSKPAS_KODE) {
					$respon .= '<option value="' . $row->RSKPAS_KODE . '" selected>' . $row->RSKPAS_NAMA . '</option>';
				} else {
					$respon .= '<option value="' . $row->RSKPAS_KODE . '">' . $row->RSKPAS_NAMA . '</option>';
				}
			}
		}
		if ($i > 1) {
			$respon = '<option value="">...</option>' . $respon;
		}
		return $respon;
	}

}

if (!function_exists('show_drop_down_unit')) {

	function show_drop_down_unit($param = array()) {
		$string = '';
		$ci = & get_instance();
		$ci->load->model('logbook/logbook_iki_model');
		$data_result = $ci->logbook_iki_model->load_mst_unit($param);
		$string .= '<option>...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$string .= '<option value="' . $row->MSU_KODE . '">' . $row->MSU_NAMA . '</option>';
			}
		}
		return $string;
	}

}

if (!function_exists('show_drop_down_jab_fungsional')) {

	function show_drop_down_jab_fungsional() {
		$string = '';
		$ci = & get_instance();
		$ci->load->model('logbook/logbook_iki_model');
		$data_result = $ci->logbook_iki_model->load_ref_jabatan_fungsional();
		$string .= '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$string .= '<option value="' . $row->RJJABF_KODE . '">' . $row->RJJABF_NAMA . '</option>';
			}
		}
		return $string;
	}

}

if (!function_exists('show_drop_down_tahun')) {

	function show_drop_down_tahun($param = array()) {
		$ci = & get_instance();
		$ci->load->model('logbook/resume_iki_model');
		$data_result = $ci->resume_iki_model->loadListTahun($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->TAHUN . '" >' . $row->TAHUN . '</option>';
			}
		}
		return $data;
	}

}

if (!function_exists('show_drop_down_tahun2')) {

	function show_drop_down_tahun2($param = array()) {
		$ci = & get_instance();
		$ci->load->model('logbook/resume_iki_model');
		$data_result = $ci->resume_iki_model->loadListTahun($param);
		$data = '<option value="">Semua</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->TAHUN . '" >' . $row->TAHUN . '</option>';
			}
		}
		return $data;
	}

}

if (!function_exists('show_drop_down_bulan')) {

	function show_drop_down_bulan($param = array()) {
		$ci = & get_instance();
		$ci->load->model('logbook/resume_iki_model');
		$data_result = $ci->resume_iki_model->loadListBulan($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '" data-no-urut="' . $row->NO_URUT . '">' . $row->NAMA . '</option>';
			}
		}
		return $data;
	}

}

if (!function_exists('show_drop_down_alasan_batal_verifikasi')) {

	function show_drop_down_alasan_batal_verifikasi($param = array()) {
		$string = '';
		$ci = & get_instance();
		$ci->load->model('logbook/logbook_iki_model');
		$data_result = $ci->logbook_iki_model->load_alasan_batal_verifikasi($param);
		if ($data_result) {
			if ($data_result->num_rows > 1) {
				$string .= '<option value="">...</option>';
			}
			foreach ($data_result->result() as $row) {
				$string .= '<option value="' . $row->RALS_KODE . '">' . $row->RALS_NAMA . '</option>';
			}
		} else {
			$string = '<option value="">...</option>';
		}
		return $string;
	}

}

if (!function_exists('combo_grade')) {

	function combo_grade($param = array()) {
		$string = '';
		$ci = & get_instance();
		$ci->load->model('logbook/logbook_iki_model');
		$data_result = $ci->logbook_iki_model->load_ref_grade($param);
		if ($data_result) {
			$string .= '<option value="">...</option>';
			foreach ($data_result->result() as $row) {
				$string .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		} else {
			$string = '<option value="">...</option>';
		}
		return $string;
	}

}

if (!function_exists('show_drop_down_ref_status_pegawai')) {

	function show_drop_down_ref_status_pegawai($param = array()) {
		$string = '';
		$ci = & get_instance();
		$ci->load->model('logbook/resume_iki_model');
		$data_result = $ci->resume_iki_model->loadRefStatusPegawai($param);
		if ($data_result) {
			$string .= '<option value="">...</option>';
			foreach ($data_result->result() as $row) {
				$string .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		} else {
			$string = '<option value="">...</option>';
		}
		return $string;
	}

}

if (!function_exists('getDataLogbookByFn')) {

	/*
	*fnName accept mixed data types (string, array)
	*/
	function getDataLogbookByFn($fnName, $params = array(), $return = 'object') {
		$ci = & get_instance();
		$ci->load->model('logbook/global_logbook_model');

		$settings = $ci->global_logbook_model->getFunctionNameSetting($fnName);
		if ($settings) {
			$fnName = $settings->RFADL_NAMA;

			$data = $ci->global_logbook_model->$fnName($params);
			if($data->num_rows() > 0) {
				if($return == 'object') {
					return $data->result();
				} else {
					return $data->result_array();
				}
			} else {
				if($return == 'object') {
					return NULL;
				} else {
					return array();
				}
			}
		} else {
			return 'setting ref fungsi tidak ditemukan';
		}
	}

}
?>