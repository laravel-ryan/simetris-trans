<?php 

if (!function_exists('refStatusResep')) {

	function refStatusResep($kode_status) {
		switch ($kode_status) {
			case '0':
				$text = 'sedang diproses';
				break;
			
			case '1':
				$text = 'sudah diambil';
				break;
			
			case '2':
				$text = 'sudah selesai diproses';
				break;
			case '3':
				$text = 'butuh konfirmasi';
				break;
			
			default:
				$text = 'status tidak valid';
				break;
		}

		return $text;
	}

}

if (!function_exists('namaJenisTransFarmasi')) {

	function namaJenisTransFarmasi($kode) {
		$ci = & get_instance();
		$ci->load->model('farmasi/farmasi_model');
		$data = $ci->farmasi_model->get_by('REF_JENIS_TRANS_FARMASI', "RJTFAR_KODE = '$kode'", true);
		if ($data) {
			return $data->RJTFAR_NAMA;
		} else {
			return '';
		}
	}

}


if (!function_exists('getGudangByUser')) {

	function getGudangByUser($userid) {
		$ci = & get_instance();
		$ci->load->model('referensi/set_gudang_barang_medis');
		$listGudang = $ci->set_gudang_barang_medis->get_gudang_barang_medis_by_userid($userid);
		return $listGudang;
	}

}

if (!function_exists('getMarginTamb')) {

	function getMarginTamb($ret_print = 'return', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('farmasi/farmasi_model');
		$allMargin = $ci->farmasi_model->get_by('REF_JENIS_MARGIN', "RJM_ISAKTIF = 1", false, array('sortBy' => array('RJM_NAMA' => 'asc')));
		if ($allMargin) {
			foreach ($allMargin as $value) {
				$ret['assoc'][$value->RJM_KODE] = $value->RJM_NAMA;
				$ret['array'][] = $value->RJM_NAMA;
			}
		} else {
			$ret['assoc'] = array();
			$ret['array'] = array();
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getSignaAturan')) {

	function getSignaAturan($ret_print = 'return', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('farmasi/farmasi_model');
		$signaAturan = $ci->farmasi_model->get_by('REF_KET_BARANG_MEDIS', "RKTBM_ISAKTIF = 1 AND RKTBM_JENIS = 'UDD'", false, array('sortBy' => array('RKTBM_KODE' => 'asc')));
		if ($signaAturan) {
			foreach ($signaAturan as $value) {
				$ret['assoc'][$value->RKTBM_KODE] = $value->RKTBM_NAMA;
				$ret['array'][] = $value->RKTBM_NAMA;
			}
		} else {
			$ret['assoc'] = array();
			$ret['array'] = array();
		}
		
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getSignaJam')) {

	function getSignaJam($ret_print = 'return', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('farmasi/farmasi_model');
		$signaJam = $ci->farmasi_model->get_by('REF_KET_BARANG_MEDIS', "RKTBM_ISAKTIF = 1 AND RKTBM_JENIS = 'JAM_UDD'", false, array('sortBy' => array('RKTBM_KODE' => 'asc')));
		if ($signaJam) {
			foreach ($signaJam as $value) {
				$ret['assoc'][$value->RKTBM_KODE] = $value->RKTBM_NAMA;
				$ret['array'][] = $value->RKTBM_NAMA;
			}
		} else {
			$ret['assoc'] = array();
			$ret['array'] = array();
		}
		
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getKamusResep')) {

	function getKamusResep($ret_print = 'return', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('farmasi/farmasi_model');
		$data = $ci->farmasi_model->get_by('MST_KAMUS_RESEP', "MKR_ISAKTIF = 1", false, array('sortBy' => array('LOWER(MKR_SINGKATAN)' => 'asc','LOWER(MKR_NAMA_LATIN)' => 'asc')));
		if ($data) {
			foreach ($data as $value) {
				if ($value->MKR_SINGKATAN) {
					$ret['assoc'][$value->MKR_KODE] = $value->MKR_SINGKATAN;
					$ret['array'][] = $value->MKR_SINGKATAN;
				}
				if ($value->MKR_NAMA_LATIN) {
					$ret['array'][] = $value->MKR_NAMA_LATIN.' ~ '.$value->MKR_NAMA;
				} else if($value->MKR_NAMA) {
					$ret['array'][] = $value->MKR_NAMA;
				}
			}
		} else {
			$ret['assoc'] = array();
			$ret['array'] = array();
		}
		
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		} else {
			return $ret[$ret_type];
		}
	}
}

if (!function_exists('getAturanPakai')) {

	function getAturanPakai($ret_print = 'return', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('farmasi/farmasi_model');
		$atPakai = $ci->farmasi_model->get_by('REF_ATURAN_PAKAI', "RAP_ISAKTIF = 1", false, array('sortBy' => array('RAP_NAMA' => 'asc')));
		if ($atPakai) {
			foreach ($atPakai as $value) {
				$ret['assoc'][$value->RAP_KODE] = $value->RAP_NAMA;
				$ret['array'][] = $value->RAP_NAMA;
			}
		} else {
			$ret['assoc'] = array();
			$ret['array'] = array();
		}
		
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getCaraPakai')) {

	function getCaraPakai($ret_print = 'return', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('farmasi/farmasi_model');
		$caraPakai = $ci->farmasi_model->get_by('REF_CARA_PAKAI', "RCP_ISAKTIF = 1", false, array('sortBy' => array('RCP_NAMA' => 'asc')));
		if ($caraPakai) {
			foreach ($caraPakai as $value) {
				$ret['assoc'][$value->RCP_KODE] = trim($value->RCP_NAMA);
				$ret['array'][] = trim($value->RCP_NAMA);
			}
		} else {
			$ret['assoc'] = array();
			$ret['array'] = array();
		}
		
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getHariPemberian')) {

	function getHariPemberian($ret_print = 'return', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('farmasi/farmasi_model');
		$data = $ci->farmasi_model->get_by('REF_HARI_PEMBERIAN_OBAT', "RHPO_ISAKTIF = 1", false, array('sortBy' => array('RHPO_NAMA' => 'asc')));
		if ($data) {
			foreach ($data as $value) {
				$ret['assoc'][$value->RHPO_KODE] = trim($value->RHPO_NAMA);
				$ret['array'][] = trim($value->RHPO_NAMA);
			}
		} else {
			$ret['assoc'] = array();
			$ret['array'] = array();
		}
		
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getStatusObat')) {

	function getStatusObat($ret_print = 'return', $ret_type = 'array') {
			$ret['assoc']['1'] = trim('Baik');
			$ret['assoc']['2'] = trim('Tidak Baik');
			$ret['array']['0'] = trim('Baik');
			$ret['array']['1'] = trim('Tidak Baik');
		
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getStatusDijamin')) {

	function getStatusDijamin($ret_print = 'return', $ret_type = 'array') {
		$ret['assoc'] = array(
			'1' => '',
			'2' => 'Dijamin',
			'3' => 'Tidak Dijamin'
			);
		$ret['array'] = array('','Dijamin','Tidak Dijamin');
		
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getTipeTemplateResep')) {

	function getTipeTemplateResep($ret_print = 'return', $ret_type = 'array') {
		$ret['assoc'] = array(
			'0' => 'FIXED',
			'1' => 'FLEXIBLE'
			);
		$ret['array'] = array('FIXED','FLEXIBLE');
		$ret['combined'] = array('0 ~ FIXED','1 ~ FLEXIBLE');
		
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getAllDepoFarmasi')) {

	function getAllDepoFarmasi($ret_print = 'return', $ret_type = 'array') {
		$ret = getAllGudangBrgMedis(true,'return', $ret_type);
		if($ret_print == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}

}

if (!function_exists('getAllGudangBrgMedis')) {

	function getAllGudangBrgMedis($is_layan_only = false, $ret_print = 'return', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('farmasi/farmasi_model');
		$where = "SGBRGM_ISAKTIF = 1";
		if ($is_layan_only) {
			$where .= " AND SGBRGM_IS_LAYAN = 1";
		}
		$data = $ci->farmasi_model->get_by('SET_GUDANG_BARANG_MEDIS', $where, false, array('sortBy' => array('SGBRGM_NAMA' => 'asc')));
		if ($data) {
			foreach ($data as $value) {
				$ret['assoc'][$value->MST_UNIT_INSTALASI_MINS_KODE] = $value->SGBRGM_NAMA.' - '.$value->SGBRGM_KODE;
				$ret['array'][] = $value->SGBRGM_NAMA.' - '.$value->SGBRGM_KODE;
			}
		} else {
			$ret['assoc'] = array();
			$ret['array'] = array();
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getSatuanDosis')) {

	function getSatuanDosis($ret_print = 'return') {
		$ret = array(
			'ml',
			'mg',
			'gr',
			'mcg',
			'unit'
			);
		if($ret_print == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}


if (!function_exists('getSignaSatuanObat')) {

	function getSignaSatuanObat($ret_print = 'return') {
		$ret = array();
		$ci = & get_instance();
		$ci->load->model('farmasi/farmasi_model');
		$data = $ci->farmasi_model->get_by('REF_SIGNA_RESEP_OBAT', 'RSRO_SAKTIF = 1', false, array('sortBy' => array('RSRO_NAMA' => 'asc')));
		if ($data) {
			foreach ($data as $row) {
				$ret[] = $row->RSRO_NAMA;
			}
		}
		if($ret_print == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}

if (!function_exists('getTindakLanjut')) {

	function getTindakLanjut($ret_print = 'return') {
		$signaSatuan = array(
			'Lanjutkan aturan pakai sama',
			'Lanjutkan aturan pakai baru',
			'Stop',
			'Tunda',
			'ObatBaru'
			);
		$ret = $signaSatuan;
		if($ret_print == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}
}

if (!function_exists('getSuhuEDSitostatika')) {

	function getSuhuEDSitostatika($ret_print = 'return') {
		$ci = & get_instance();
		$ci->load->model('farmasi/farmasi_model');
		$ci->load->helper('application_helper');
		$data = $ci->farmasi_model->get_by('REF_SUHU_ED_SITOSTATIKA', "RSES_ISAKTIF = 1", false, array('sortBy' => array('RSES_RANGE_AWAL' => 'asc', 'RSES_RANGE_AKHIR' => 'asc', 'RSES_SATUAN_RANGE' => 'asc', 'RSES_SATUAN' => 'desc', 'RSES_ED' => 'asc')));
		if ($data) {
			$temp_id = '';
			foreach ($data as $value) {
				if ($temp_id != ($value->RSES_RANGE_AWAL.'_'.$value->RSES_RANGE_AKHIR)) {
					$temp_id = ($value->RSES_RANGE_AWAL.'_'.$value->RSES_RANGE_AKHIR.'_'.$value->RSES_SATUAN_RANGE);
				}
				$ret[$temp_id]['range_awal'] = $value->RSES_RANGE_AWAL;
				$ret[$temp_id]['range_akhir'] = $value->RSES_RANGE_AKHIR;
				$ret[$temp_id]['range_satuan'] = $value->RSES_SATUAN_RANGE;
				$ret[$temp_id]['range_text'] = $value->RSES_RANGE_AWAL.'-'.$value->RSES_RANGE_AKHIR.' '.$value->RSES_SATUAN_RANGE;
				$ret[$temp_id]['ed'][$value->RSES_KODE] = array(
					'value' => $value->RSES_ED,
					'sat' => $value->RSES_SATUAN,
					'satuan' => getNamaWaktu($value->RSES_SATUAN),
					'keterangan' => $value->RSES_KETERANGAN_ED,
					'ket_lain' => $value->RSES_KETERANGAN_LAIN
					);
			}
		} else {
			$ret = array();
		}
		
		if($ret_print == 'echo') {
			echo json_encode($ret);
		}
		else {
			return $ret;
		}
	}

}

if (!function_exists('fStdevSquare')) {

	function fStdevSquare($x, $mean) {
		return pow($x - $mean,2);
	}

}

if (!function_exists('fStdev')) {

	function fStdev($array) {
		return sqrt(array_sum(array_map("fStdevSquare", $array, array_fill(0,count($array), (array_sum($array) / count($array)) ) ) ) / (count($array)-1) );
	}

}

if (!function_exists('fStdevNanda')) {

	function fStdevNanda($a) {
		$n = count($a);
		if ($n === 0) {
		    trigger_error("The array has zero elements", E_USER_WARNING);
		    return false;
		}
		if ($sample && $n === 1) {
		    trigger_error("The array has only 1 element", E_USER_WARNING);
		    return false;
		}
		$mean = array_sum($a) / $n;
		$carry = 0.0;
		foreach ($a as $val) {
		    $d = ((double) $val) - $mean;
		    $carry += $d * $d;
		};
		--$n;
		return sqrt($carry / $n);
	}

}