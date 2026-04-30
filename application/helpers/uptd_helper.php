<?php

if (!function_exists('dropdownMstUptd')) {

	function dropdownMstUptd($attributes = 'id="selectUptd" name="uptd"', $defaultOpt = '', $emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('uptd/trans_periksa_darah_model');

		$qry = $ci->trans_periksa_darah_model->dbGetDataDropdownUptd();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		if ($qry) {
			foreach ($qry->result() as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->id == $defaultOpt) {
						$selected = 'selected';
					}
				}

				$optionData = '';
				if (!empty($row->propinsiKode)) {
					$optionData .= ' data-kode-propinsi="' . $row->propinsiKode . '"';
				}

				if (!empty($row->kotaKode)) {
					$optionData .= ' data-kode-kota="' . $row->kotaKode . '"';
				}

				$options .= '<option value="' . $row->id . '"' . $optionData . ' ' . $selected . '>' . $row->text . '</option>';
			}
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('jsonJenisDarah')) {

	function jsonJenisDarah($emptyFirstOpt = TRUE, $filterByColumns = array()) {
		$ci = &get_instance();
		$ci->load->model('uptd/trans_periksa_darah_model');

		$qry = $ci->trans_periksa_darah_model->dbGetDataDropdownJenisDarah($filterByColumns);

		$options = array();

		if ($emptyFirstOpt) {
			$options[] = array(
				'id' => '',
				'text' => '...'
			);
		}

		if ($qry) {
			foreach ($qry->result() as $row) {
				$options[] = array(
					'id' => $row->id,
					'text' => $row->text
				);
			}
		}
		echo json_encode($options);
	}

}

if (!function_exists('dropdownJenisDarah')) {

	function dropdownJenisDarah($attributes = 'id="selectJenisDarah" name="jenisDarah"', $defaultOpt = '', $emptyFirstOpt = TRUE, $filterByColumns = array()) {
		$ci = &get_instance();
		$ci->load->model('uptd/trans_periksa_darah_model');

		$qry = $ci->trans_periksa_darah_model->dbGetDataDropdownJenisDarah($filterByColumns);

		$options = array();

		if ($qry) {
			foreach ($qry->result() as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->id == $defaultOpt) {
						$selected = 'selected';
					}
				}

				$options[] = '<option value="' . $row->id . '" ' . $selected . '>' . $row->text . '</option>';
			}
		}

		if (count($options) > 1 || $emptyFirstOpt) {
			$firstOption = '<option value="">...</option>';

			array_unshift($options, $firstOption);
		}

		echo '<select ' . $attributes . '>';
		echo implode("", $options);
		echo '</select>';
	}

}

if (!function_exists('dropdownDokterUptd')) {

	function dropdownDokterUptd($attributes = 'id="selectDokterUptd" name="dokterUptd"', $defaultOpt = '', $emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('uptd/trans_periksa_darah_model');

		$qry = $ci->trans_periksa_darah_model->dbGetDataDokterUptd();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		if ($qry) {
			foreach ($qry->result() as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->id == $defaultOpt) {
						$selected = 'selected';
					}
				}

				$options .= '<option value="' . $row->id . '" ' . $selected . '>' . $row->text . '</option>';
			}
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('dropdownVolumeLabuDarah')) {

	function dropdownVolumeLabuDarah($attributes = 'id="selectVolumeLabuDarah" name="volumeLabuDarah"', $defaultOpt = '', $emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('uptd/trans_aftap_model');

		$qry = $ci->trans_aftap_model->dbGetDataVolumeLabuDarah();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		if ($qry) {
			foreach ($qry->result() as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->id == $defaultOpt) {
						$selected = 'selected';
					}
				} else {
					if ($row->isdefault) {
						$selected = 'selected';
					}
				}

				$options .= '<option value="' . $row->id . '" ' . $selected . '>' . $row->text . '</option>';
			}
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('dropdownRuangSimpanDarah')) {

	function dropdownRuangSimpanDarah($attributes = 'id="selectRuangSimpanDarah" name="ruangSimpanDarah"', $defaultOpt = '', $emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('uptd/trans_aftap_model');

		$qry = $ci->trans_aftap_model->dbGetDataRuangSimpanDarah();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		if ($qry) {
			foreach ($qry->result() as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->id == $defaultOpt) {
						$selected = 'selected';
					}
				} else {
					if ($row->isDefault) {
						$selected = 'selected';
					}
				}

				$options .= '<option value="' . $row->id . '" ' . $selected . '>' . $row->text . '</option>';
			}
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('jsonJenisKantongDarah')) {

	function jsonJenisKantongDarah($emptyFirstOpt = TRUE, $filterByColumns = array()) {
		$ci = &get_instance();
		$ci->load->model('uptd/trans_aftap_model');

		$qry = $ci->trans_aftap_model->dbGetDataJenisKantongDarah();

		$options = array();

		if ($emptyFirstOpt) {
			$options[] = array(
				'id' => '',
				'text' => '...'
			);
		}

		if ($qry) {
			foreach ($qry->result() as $row) {
				$options[] = array(
					'id' => $row->id,
					'text' => $row->text
				);
			}
		}
		echo json_encode($options);
	}

}

if (!function_exists('dropdownJenisKantongDarah')) {

	function dropdownJenisKantongDarah($attributes = 'id="selectJenisKantongDarah" name="jenisKantongDarah"', $defaultOpt = '', $emptyFirstOpt = TRUE, $return= FALSE) {
		$ci = &get_instance();
		$ci->load->model('uptd/trans_aftap_model');

		$qry = $ci->trans_aftap_model->dbGetDataJenisKantongDarah();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		if ($qry) {
			foreach ($qry->result() as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->id == $defaultOpt) {
						$selected = 'selected';
					}
				} else {
					if ($row->isdefault) {
						$selected = 'selected';
					}
				}

				$options .= '<option value="' . $row->id . '" ' . $selected . '>' . $row->text . '</option>';
			}
		}
		if ($return) {
			return '<select ' . $attributes . '>'.$options.'</select>';
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

/** Show DropDown Poliklini by Parent. */
if (!function_exists('showDropdownPoliklinikByParent')) {

	function showDropdownPoliklinikByParent($parentId, $firstText = '-- ALL --') {
		$ci = & get_instance();
		$ci->load->model('uptd/trans_distribusi_model');
		$list = $ci->trans_distribusi_model->getPoliklinikByParent($parentId);

		$html = '<option value="">' . $firstText . '</option>';
		foreach ($list->result() as $row) {
			if (!empty($row->mins_nama)) {
				$html .= '<option value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
			}
		}
		return $html;
	}

}

/** Show DropDown Poliklini by Level. */
if (!function_exists('showDropdownPoliklinikByLelvel')) {

	function showDropdownPoliklinikByLevel($level = '3', $firstText = '-- ALL --') {
		$ci = & get_instance();
		$ci->load->model('uptd/trans_distribusi_model');
		$list = $ci->trans_distribusi_model->getPoliklinikByLvl($level);
		$html = '<option value="">' . $firstText . '</option>';
		foreach ($list->result() as $row) {
			if (!empty($row->MINS_NAMA)) {
				$html .= '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
			}
		}
		return $html;
	}

}

/** Show DropDown Kamar by Ruang. */
if (!function_exists('showDropdownKamarByRuang')) {

	function showDropdownKamarByRuang($ruang, $firstText = '-- ALL --') {
		$ci = & get_instance();
		$ci->load->model('uptd/trans_distribusi_model');
		$data = $ci->trans_distribusi_model->getKamarByRuang($ruang);
		echo '<option value="">' . $firstText . '</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->mkrwt_kode . '">' . $row->mkrwt_nama . '</option>';
		}
	}

}

/** Format to Real Number. */
if (!function_exists('formatRealNumber')) {

	function formatRealNumber($data) {
		return str_replace('.', '', $data);
	}

}

if (!function_exists('jsonGolonganDarah')) {

	function jsonGolonganDarah($emptyFirstOpt = TRUE, $exclude = array()) {
		$ci = &get_instance();
		$ci->load->model('uptd/trans_periksa_darah_model');

		$qry = $ci->trans_periksa_darah_model->dbGetAllGolongandarah($exclude);

		$options = array();

		if ($emptyFirstOpt) {
			$options[] = array(
				'id' => '',
				'text' => '...'
			);
		}

		if ($qry) {
			foreach ($qry->result() as $row) {
				$options[] = array(
					'id' => $row->id,
					'text' => $row->text
				);
			}
		}
		echo json_encode($options);
	}

}

if (!function_exists('jsonGolonganDarahRhesus')) {

	function jsonGolonganDarahRhesus($emptyFirstOpt = TRUE, $exclude = array()) {
		$ci = &get_instance();
		$ci->load->model('uptd/trans_periksa_darah_model');

		$qry = $ci->trans_periksa_darah_model->dbGetAllGolongandarah($exclude);

		$options = array();

		if ($emptyFirstOpt) {
			$options[] = array(
				'id' => '',
				'text' => '...'
			);
		}

		if ($qry) {
			foreach ($qry->result() as $row) {
				if($row->text == 'TIDAK TAHU'){
					$options[] = array(
						'id' => $row->id,
						'text' => $row->text,
						'rhesus_kode' => "0"
					);
				}else{
					$options[] = array(
						'id' => $row->id,
						'text' => $row->text." (+)",
						'rhesus_kode' => "1"
					);
					$options[] = array(
						'id' => $row->id,
						'text' => $row->text." (-)",
						'rhesus_kode' => "0"
					);
				}
			}
		}
		echo json_encode($options);
	}

}

if (!function_exists('dropdownAlasanDitolakUptd')) {

	function dropdownAlasanDitolakUptd($attributes = 'id="selectJenisKantongDarah" name="jenisKantongDarah"', $defaultOpt = '', $emptyFirstOpt = TRUE, $settings = array()) {
		$ci = & get_instance();
		$ci->load->model('uptd/trans_aftap_model');
		$qry = $ci->trans_aftap_model->dbGetRefAlasanDitolakUptd($settings);

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		if ($qry->num_rows() > 0) {
			foreach ($qry->result() as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->id == $defaultOpt) {
						$selected = 'selected';
					}
				}

				$options .= '<option value="' . $row->id . '" ' . $selected . '>' . $row->text . '</option>';
			}
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('dropdownAlasanCekalUptd')) {

	function dropdownAlasanCekalUptd($attributes = 'id="selectAlasanCekal" name="selectAlasanCekal"', $defaultOpt = '', $emptyFirstOpt = TRUE, $settings = array()) {
		$ci = & get_instance();
		$ci->load->model('uptd/trans_aftap_model');
		$qry = $ci->trans_aftap_model->dbGetRefAlasanCekal($settings);

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		if ($qry->num_rows() > 0) {
			foreach ($qry->result() as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->id == $defaultOpt) {
						$selected = 'selected';
					}
				}

				$options .= '<option value="' . $row->id . '" ' . $selected . ' data-iscekalpermanen="' .$row->isCekalPermanen. '" data-lamacekal="'.$row->lamaCekal.'">' . $row->text . '</option>';
			}
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

//if (!function_exists('mapStatusSteril')) {

	function mapStatusSteril($param = array()) {
		return array(
			array('KODE' => '1', 'NAMA' => 'SKRINING'),
			array('KODE' => '2', 'NAMA' => 'SKRINING ULANG')
		);
	}

//}

if (!function_exists('dropdownKelompokDonorDarah')) {

	function dropdownKelompokDonorDarah($attributes = 'id="selectKelompokDonorDarah" name="kelompokDonorDarah"', $defaultOpt = '', $emptyFirstOpt = TRUE, $params = array()) {
		$ci = &get_instance();
		$ci->load->model('uptd/trans_periksa_darah_model');

		$qry = $ci->trans_periksa_darah_model->dbGetAllKelompokDonorDarah($params);

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		if ($qry) {
			foreach ($qry->result() as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->id == $defaultOpt) {
						$selected = 'selected';
					}
				}

				$options .= '<option value="' . $row->id . '" ' . $selected . '>' . $row->text . '</option>';
			}
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}


if (!function_exists('jsonPegawaiUptd')) {

	function jsonPegawaiUptd($emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('uptd/trans_uji_serasi_model');

		$qry = $ci->trans_uji_serasi_model->dbGetAllPegawaiUptd();

		$options = array();
		if ($emptyFirstOpt) {
			$options[] = array(
				'id' => '',
				'text' => '...'
			);
		}

		if ($qry->num_rows() > 0) {
			$options = array_merge($options, $qry->result_array());
		}
		echo json_encode($options);
	}

}

if (!function_exists('buildFormattedArrAssoc')) {

	function buildFormattedArrAssoc($qryResource) {
		$options = array();

		if ($qryResource->num_rows()) {
			foreach ($qryResource->result() as $row) {
				$options[] = array(
					'id' => $row->id,
					'text' => $row->text
				);
			}
		}

		return $options;
	}

}

if (!function_exists('dropdownPegawaiUptd')) {

	function dropdownPegawaiUptd($attributes = 'id="selectPegawaiUptd" name="pegawaiUptd"', $defaultOpt = '', $emptyFirstOpt = TRUE, $params = array()) {
		$ci = &get_instance();
		$ci->load->model('uptd/trans_uji_serasi_model');

		// $qry = $ci->trans_uji_serasi_model->dbGetAllPegawaiUptd($params);
		$qry = $ci->trans_uji_serasi_model->dbGetAllPegawaiUptdFromTransUji($params);

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		if ($qry) {
			foreach ($qry->result() as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->id == $defaultOpt) {
						$selected = 'selected';
					}
				}

				$options .= '<option value="' . $row->id . '" ' . $selected . '>' . $row->text . '</option>';
			}
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}
}

if (!function_exists('showDropdownGolongandarah')) {

    function showDropdownGolongandarah($attribute = 'name="golongandarah" id="inputGolongandarah" class="input"',$defaultOpt = '', $emptyFirstOpt = TRUE, $return= FALSE) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_golongandarah = $ci->reg_rawat_jalan_model->getAllGolongandarah();

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_golongandarah->result() as $row) {
            echo '<option value="' . $row->rgd_kode . '">' . $row->rgd_nama . '</option>';
        }
        echo '</select>';
    }
}

if (!function_exists('dropdownGolonganDarah')) {

	function dropdownGolonganDarah($attributes = 'id="GolonganDarah" name="GolonganDarah"', $defaultOpt = '', $emptyFirstOpt = TRUE, $return= FALSE) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $qry = $ci->trans_simpan_pmi_model->getAllGolongandarah();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		if ($qry) {
			foreach ($qry->result() as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->rgd_kode == $defaultOpt) {
						$selected = 'selected';
					}
				} else {
					if (!empty($row->rgd_default)) {
						$selected = 'selected';
					}
				}

				$options .= '<option value="' . $row->rgd_kode . '" ' . $selected . '>' . $row->rgd_nama . '</option>';
			}
		}
		if ($return) {
			return '<select ' . $attributes . '>'.$options.'</select>';
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}
}

if (!function_exists('showDropdownJenisDarah')) {
	function showDropdownJenisDarah($attributes = 'id="selectJenisDarah" name="jenisDarah"', $defaultOpt = '', $emptyFirstOpt = TRUE, $return= FALSE) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_labu_darah_model');
		$qry = $ci->pelayanan_labu_darah_model->getAllJenisDarah();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		if ($qry) {

			foreach ($qry as $key => $row) {
								$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->RJDRH_KODE == $defaultOpt) {
						$selected = 'selected';
					}
				} 
				$options .= '<option value="' . $row->RJDRH_KODE . '" ' . $selected . '>' . $row->RJDRH_NAMA . '</option>';
			}
		}
		if ($return) {
			return '<select ' . $attributes . '>'.$options.'</select>';
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}
}

if (!function_exists('radioRhesus')) {

	function radioRhesus($attributes = 'name=rhesus"', $value = "1", $return= FALSE) {
		$var = '';
				if ($value == "1") {
					$var .= '<input type="radio" '.$attributes.' value="'.$value.'" checked/>(+)';
					$var .= '<input type="radio" '.$attributes.' value="0"/>(-)';
				} else {
					$var .= '<input type="radio" '.$attributes.' value="1"/>(+)';
					$var .='<input type="radio" '.$attributes.' value="0" checked/>(-)';
				}
				return $var;
	}
}

if (!function_exists('get_ref_provinsi')) {

	function get_ref_provinsi($ret_print = 'echo', $ret_type = 'array') {
		$ci = & get_instance();
		$db = $ci->load->database('postgre', true);
		$qry = $db->select('rpr_kode, rpr_nama')
				->from('ref_propinsi')
				->where('rpr_isaktif', '1')
				->order_by('rpr_nama', 'asc')
				->get();
		$ret = array('assoc' => array(), 'array' => array());
		if ($qry && $qry->num_rows() > 0) {
			foreach ($qry->result() as $value) {
				$ret['assoc'][$value->rpr_kode] = $value->rpr_nama;
				$ret['array'][] = $value->rpr_nama;
			}
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}
}

if (!function_exists('get_ref_kabupaten')) {

	function get_ref_kabupaten($param = array(), $ret_print = 'echo', $ret_type = 'array') {
		$ci = & get_instance();
		$db = $ci->load->database('postgre', true);
		$db->select('rko_kode, rko_nama')
			->from('ref_kotakab')
			->where('rko_isaktif', '1');
		if (!empty($param) && !empty($param['kode_provinsi'])) {
			$db->where('ref_propinsi_rpr_kode', $param['kode_provinsi']);
		}
		$db->order_by('rko_nama', 'asc');
		$qry = $db->get();
		$ret = array('assoc' => array(), 'array' => array());
		if ($qry && $qry->num_rows() > 0) {
			foreach ($qry->result() as $value) {
				$ret['assoc'][$value->rko_kode] = $value->rko_nama;
				$ret['array'][] = $value->rko_nama;
			}
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}
}

if (!function_exists('dropdownMstKantongDarah')) {

	function dropdownMstKantongDarah($attributes = 'id="kodeKantongDarah" name="kodeKantongDarah"', $defaultOpt = '', $emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('uptd/trans_aftap_model');

		$data = $ci->trans_aftap_model->dbGetMstKantongDarah();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		if ($data) {
			foreach ($data as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row['mkld_kode'] == $defaultOpt) {
						$selected = 'selected';
					}
				}

				$optionData = '';
				if (!empty($row['rald_nama'])) {
					$optionData .= ' data-nama-antikoagulan="' . $row['rald_nama'] . '"';
				}

				$options .= '<option value="' . $row['mkld_kode'] . '"' . $optionData . ' ' . $selected . '>' . $row['mkld_nama_barang'] . '</option>';
			}
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('dropdownJenisPelayananOption')) {
	/*
	 * mengembalikan pilihan instalasi yang ada (level 1)
	 */

	function dropdownJenisPelayananOption($value = '', $exclude = array('')) {
		$ci = & get_instance();
		$ci->load->model('uptd/laporan_uji_pra_transfusi_model');
		$data = $ci->laporan_uji_pra_transfusi_model->dbGetJenisPelayanan();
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

	if (!function_exists('showDropdownJenisPelayananVersiOption')) {
		/*
		 * mengembalikan pilihan instalasi yang ada (level 1)
		 */

		function showDropdownJenisPelayananVersiOption($value = '', $exclude = array('')) {
			$ci = & get_instance();
			$ci->load->model('pelayanan/ambulan_model');
			$data = $ci->ambulan_model->getJenisPelayanan();
			$respon = '';
			$i = 0;

			if (is_array($data) || is_object($data)) {
				foreach ($data as $row) {
					if (!in_array($row->mins_kode, $exclude)) {
						$i++;
						if ($value == $row->mins_kode) {
							$respon .= '<option value="' . $row->mins_kode . '" selected>' . $row->mins_nama . '</option>';
						} else {
							$respon .= '<option value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
						}
					}
				}
			}

			if ($i > 1) {
				$respon = '<option value="">...</option>' . $respon;
			}
			return $respon;
		}

	}

/**
 * @internal mengambil data semua ksm
 * @return array
 * @author tri adi
 * @since 18/10/2016
 */
if (!function_exists('getDataKsm')) {

	function getDataKsm() {
		$ci = & get_instance();
		$ci->load->model('uptd/trans_permintaan_model');
		$data = $ci->trans_permintaan_model->dataKsm();

		$options[''] = 'Semua';
		if ($data != NULL) {
			foreach ($data as $row) {
				$options[$row->kode] = $row->nama;
			}
		}

		return $options;
	}

}

/**
 * @internal mengambil data semua dokter
 * @return array
 * @author tri adi
 * @since 18/10/2016
 */
if (!function_exists('getDataDokter')) {

	function getDataDokter($ksm = '', $firstText = 'Semua') {
		$ci = & get_instance();
		$db = $ci->load->database('postgre', true);

		$db->distinct();
		$db->select("mpg.mpg_kode as kode, trim(initcap(mpg.mpg_nama)||' '||mpg.mpg_gelar_depan||' '||mpg.mpg_gelar_belakang) as nama", FALSE);
		$db->from('mst_smf ms');
		$db->join('mst_pegawai mpg', 'mpg.mst_smf_msmf_kode = ms.msmf_kode', 'inner');
		$db->where('ms.msmf_isaktif', '1');
		$db->where('mpg.mpg_isaktif', '1');
		if (!empty($ksm)) {
			$db->where('ms.msmf_kode', $ksm);
		}
		$db->order_by('nama', 'asc');
		$query = $db->get();
		$data = $query->num_rows() > 0 ? $query->result() : NULL;

		$options[''] = $firstText;
		if ($data != NULL) {
			foreach ($data as $row) {
				$options[$row->kode] = $row->nama;
			}
		}

		return $options;
	}

}

/**
 * @internal mengambil data semua dokter
 * @return array
 * @author tri adi
 * @since 18/10/2016
 */
if (!function_exists('getDataDokterDpjp')) {

	function getDataDokterDpjp($ksm = '', $firstText = 'Semua') {
		$ci = & get_instance();
		$ci->load->model('uptd/trans_permintaan_model');
		$data = $ci->trans_permintaan_model->dataDokterByKsm($ksm = '');

		$options[''] = $firstText;
		if ($data != NULL) {
			foreach ($data as $row) {
				$options[$row->kode] = $row->nama;
			}
		}

		return $options;
	}

}

/*
 * End of file uptd_helper.php
 * Location : /application/helpers/
 */
