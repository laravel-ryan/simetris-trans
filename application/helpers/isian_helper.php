<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('isianGetIsianByKat')) {
	function isianGetIsianByKat($mkemr_kode=0,$params=array()) {
		$ci = & get_instance();
		$ci->load->model(array('general/isian_model'));
		$pasien = array();
		if (!empty($params)) {
			$ci->load->model(array('emr/emr_model'));
			$pasien = $ci->emr_model->getRegistrasiDetail($params);
			if ($pasien) {
				$pasien->NO_REG = $pasien->TKPAS_NOREG;
				$pasien->NO_RM = $pasien->TKPAS_NOMR;
			}
		}
		$tabs = $ci->isian_model->getIsianByKat($mkemr_kode, $formatted = true, $pasien);
		if (is_array($mkemr_kode)) {
			
		} else {
			$data = $tabs[$mkemr_kode];
			$data['params'] = $params;
			$data['pasien'] = $pasien;
			if (!empty($params['bootstrap3'])) {
				return $ci->load->view('general/content_isian_per_kategori_bs3', $data, true);
			} else {
				return $ci->load->view('general/content_isian_per_kategori', $data, true);
			}
			
		}
		
	}
}

if (!function_exists('isianJawabanToOptions')) {
	function isianJawabanToOptions($jawaban) {
		$options = array();
		foreach ($jawaban as $key => $value) {
			$options[$value['MKJ_KODE']] = $value['MKJ_NAMA'];
		}
		return $options;
	}
}

if (!function_exists('printSingleIsian')) {
	function printSingleIsian($mis_kode, $misArray,$params=array()) {
		$options=array();
		$html = '';
		$params['kode_isian'] = $mis_kode;
		$params['is_disabled'] = !empty($misArray['MIJ_IS_DISABLED']) ? true : false;
		if (in_array($misArray['MIS_TIPE_ISIAN'],array(4,9))) { // dropdown
			if (!empty($misArray['JAWABAN'])) {
				$options = isianJawabanToOptions($misArray['JAWABAN']);
			} else if (!empty($misArray['OPTIONS'])) {
				$options = $misArray['OPTIONS'];
			}
		}
		if (in_array($misArray['MIS_TIPE_ISIAN'],array(3,5)) && !empty($misArray['JAWABAN'])) { // checkbox / radio
			if (!empty($misArray['MIS_WIDTH_LEVEL']) && is_numeric($misArray['MIS_WIDTH_LEVEL'])) {
				$html .= '<div class="col-md-'.$misArray['MIS_WIDTH_LEVEL'].'">';
			}
			foreach ($misArray['JAWABAN'] as $k_j => $v_j) {
				$params['option_value'] = $v_j['MKJ_KODE'];
				$params['label'] = $v_j['MKJ_NAMA'];
				$params['kode_parent'] = $misArray['MIS_PARENT'];
				$attribute = "id=\"input_{$misArray['MIS_KODE']}\" name=\"isian[{$misArray['MIS_KODE']}][]\" ";
				if (!empty($v_j['MIJ_ENABLED_ENTRI'])) {
					$params['endis_input'] = true;
					$attribute .= ' data-enable-id="input_'.$v_j['MIJ_ENABLED_ENTRI'].'" ';
				}
				if (!empty($v_j['MIJ_DISABLED_ENTRI'])) {
					$params['endis_input'] = true;
					$attribute .= ' data-disable-id="input_'.$v_j['MIJ_DISABLED_ENTRI'].'" ';
				}
				if (!empty($v_j['MIJ_NULLIFIED_ENTRI'])) {
					$params['nulling_input'] = true;
					$attribute .= ' data-null-id="input_'.$v_j['MIJ_NULLIFIED_ENTRI'].'" ';
				}
				if ($misArray['MIS_TIPE_ISIAN'] == '5') { // checkbox
					$html .= isianGetHTMLByType($misArray['MIS_TIPE_ISIAN'],$attribute,$misArray['TIP_VALUE'],$options,false,$params);
				} else {
					$html .= isianGetHTMLByType($misArray['MIS_TIPE_ISIAN'],$attribute,$misArray['TIP_VALUE'],$options,false,$params);
				}
				
			}
			if (!empty($misArray['MIS_WIDTH_LEVEL']) && is_numeric($misArray['MIS_WIDTH_LEVEL'])) {
				$html .= '</div>';
			}
		} else {
			$params['label'] = $misArray['MIS_LABEL'];
			$params['jenis_input'] = $misArray['MIJ_JNS_INPUT']; // 1: numeric; 2: text
			$params['formula_jenis'] = $misArray['MIJ_JNS_FORMULA'];
			$params['formula_params'] = $misArray['MIJ_FIELD_PARAM'];
			$params['formula_output_element'] = $misArray['MIJ_FIELD_FORMULA'];
			$params['kode_parent'] = $misArray['MIS_PARENT'];
			$params['col_width'] = $misArray['MIS_WIDTH_LEVEL'];
			$attribute = "id=\"input_{$misArray['MIS_KODE']}\" name=\"isian[{$misArray['MIS_KODE']}]\" ";
			$html .= isianGetHTMLByType($misArray['MIS_TIPE_ISIAN'],$attribute,$misArray['TIP_VALUE'],$options,false,$params);
		}
		
		return $html;
	}
}

if (!function_exists('isianGetHTMLByType')) {
	// "1"=textbox, "2"=listbox, "3"=radiobox, "4"=combobox, "5"= checkbox, "6"=textarea
	/**
	 * convert parameter to html input form 
	 * by Nanda
	 * @param  integer $tipe_isian "1"=textbox, "2"=listbox, "3"=radiobox, "4"=combobox, "5"= checkbox, "6"=textarea, "7"=Tanggal, "8"= Jam, "9"=Select2 
	 * @param  string  $attribute  html tag attribute  like id, name, required, etc
	 * @param  string  $value      set initial value
	 * @param  array   $options    if the type is listbox/combobox, this array will be converted to their options
	 * @return string              input in html form
	 */
	function isianGetHTMLByType($tipe_isian=0,$attribute='',$value='',$options=array(),$checked=false,$params=array()) {
		$html = '';
		if (!empty($params['col_width']) && is_numeric($params['col_width'])) {
			$html .= '<div class="col-md-'.$params['col_width'].'">';
		}
		$readonly = '';
		if (!empty($params['is_disabled'])) {
			$readonly = ' readonly ';
		}
		$additional_classes = array();
		if (!empty($params['endis_input'])) {
			$additional_classes[] = 'this-endis-input';
		}
		if (!empty($params['nulling_input'])) {
			$additional_classes[] = 'this-nulling-input';
		}
		$data_attr = array();
		switch ($tipe_isian) {
			case 1:
				$input_type = 'text';
				if (!empty($params['jenis_input']) && $params['jenis_input'] == '1') {
					$input_type = 'number';
				}
				if (!empty($params['formula_jenis']) && $params['formula_jenis'] == '1') {
					$additional_classes[] = 'input-trigger-formula';
					if (!empty($params['formula_params'])) {
						$data_attr['formula-param'] = $params['formula_params'];
					}
					if (!empty($params['formula_output_element'])) {
						$data_attr['formula-output'] = $params['formula_output_element'];
					}
				}
				if (!empty($params['label']) && !empty($params['kode_parent'])) {
					$form = '<div class="input-group">';
					$form .= '<span class="input-group-addon">'.$params['label'].'</span>';
					$form .= '<input '.$readonly.' type="'.$input_type.'" '.$attribute.' class="form-control '.$params['form_kode'].' '.implode(' ', $additional_classes).'" value="'.$value.'" '.dataAttrToString($data_attr).'>';
					$form .= '</div>';
				} else {
					$form = '<input '.$readonly.' type="'.$input_type.'" '.$attribute.' class="form-control '.$params['form_kode'].' '.implode(' ', $additional_classes).'" value="'.$value.'" '.dataAttrToString($data_attr).'>';
				}
				
				break;

			case 2:
				$form = '<select '.$attribute.' class="form-control '.$params['form_kode'].' '.implode(' ', $additional_classes).'" value="'.$value.'" multiple="multiple">';
				foreach ($options as $val => $text) {
					if ($value == $val) {
						$form .= '<option value="'.$val.'" selected>'.$text.'</option>';
					} else {
						$form .= '<option value="'.$val.'">'.$text.'</option>';
					}
				}
				$form .= '</select>';
				break;

			case 3:
				// $form = '<label class="radio-inline">'; //dipakai jika dibutuhkan radio yang inline
				$form = '<div class="radio-inline"><label>';
				if ($value == $params['option_value']) {
					$form .= '<input '.$readonly.' type="radio" '.$attribute.' class="'.$params['form_kode'].' '.implode(' ', $additional_classes).'" value="'.$params['option_value'].'" checked>';
				} else {
					$form .= '<input '.$readonly.' type="radio" '.$attribute.' class="'.$params['form_kode'].' '.implode(' ', $additional_classes).'" value="'.$params['option_value'].'">';
				}
				$form .= ' '.$params['label'].'</label></div>';
				break;

			case 4:
				$form = '<select '.$attribute.' class="form-control '.$params['form_kode'].' '.implode(' ', $additional_classes).'" value="'.$value.'">';
				foreach ($options as $val => $text) {
					if ($value == $val) {
						$form .= '<option value="'.$val.'" selected>'.$text.'</option>';
					} else {
						$form .= '<option value="'.$val.'">'.$text.'</option>';
					}
				}
				$form .= '</select>';
				break;

			case 5:
				$form = '<label class="checkbox-inline">';
				// disable by nanda, untuk tidak menyimpan data yang unchecked
				// $form .= '<input '.$readonly.' type="hidden" '.$attribute.' class="'.$params['form_kode'].' '.implode(' ', $additional_classes).'" value="'.$params['option_value'].'">';
				if (in_array($params['option_value'], $value) && !empty($params['option_value'])) {
					$form .= '<input '.$readonly.' type="checkbox" '.$attribute.' class="'.$params['form_kode'].' '.implode(' ', $additional_classes).'" value="'.$params['option_value'].'" checked>';
				} else {
					$form .= '<input '.$readonly.' type="checkbox" '.$attribute.' class="'.$params['form_kode'].' '.implode(' ', $additional_classes).'" value="'.$params['option_value'].'">';
				}
				$form .= ' '.$params['label'].'</label>';
				break;
				
			case 6:
				if (!empty($params['label']) && !empty($params['kode_parent'])) {
					$form = '<div class="input-group">';
					$form .= '<span class="input-group-addon">'.$params['label'].'</span>';
					$form .= '<textarea '.$attribute.' class="form-control '.$params['form_kode'].' '.implode(' ', $additional_classes).'" >'.$value.'</textarea>';
					$form .= '</div>';
				} else {
					$form = '<textarea '.$attribute.' class="form-control '.$params['form_kode'].' '.implode(' ', $additional_classes).'" >'.$value.'</textarea>';
				}
				break;

			case 7:
				if (empty($value)) {
					$value = date('Y-m-d');
				}
				$form = '<input '.$readonly.' type="date" '.$attribute.' class="form-control '.$params['form_kode'].' '.implode(' ', $additional_classes).'" value="'.$value.'">';
				break;

			case 8:
				if (empty($value)) {
					$value = date('H:i');
				}
				$form = '<input '.$readonly.' type="time" '.$attribute.' class="form-control '.$params['form_kode'].' '.implode(' ', $additional_classes).'" value="'.$value.'">';
				break;

			case 9:
				$form = '<select '.$attribute.' class="select2 form-control '.$params['form_kode'].' '.implode(' ', $additional_classes).'" value="'.$value.'">';
				foreach ($options as $val => $text) {
					if ($value == $val) {
						$form .= '<option value="'.$val.'" selected>'.$text.'</option>';
					} else {
						$form .= '<option value="'.$val.'">'.$text.'</option>';
					}
				}
				$form .= '</select>';
				break;
			
			default:
				$form = '';
				break;
		}
		$html .= $form;
		if (!empty($params['col_width']) && is_numeric($params['col_width'])) {
			$html .= '</div>';
		}
		return $html;
	}
}



if (!function_exists('dataAttrToString')) {
	/**
	 * convert array to string data attribute
	 * by Nanda
	 * @param  array   $dataArray = array('key1' => val1, 'key2 => val2')
	 * @return string              data attribute format
	 */
	function dataAttrToString($dataArray=array()) {
		$data_attr = '';
		foreach ($dataArray as $key => $value) {
			$data_attr .= ' data-'.$key.'="'.$value.'" ';
		}
		return $data_attr;
	}
}


if (!function_exists('showDropdownDurasiOp')) {

	function showDropdownDurasiOp($params = array()) {
		$data = '<option value="">...</option>';
		$data .= '<option value="15">15 Menit</option>';
		$data .= '<option value="30">30 Menit</option>';
		$data .= '<option value="60">1 Jam</option>';
		$data .= '<option value="120">2 Jam</option>';

		if (empty($params) || !empty($params->is_fast_track)) {
			$data .= '<option value="180">3 Jam</option>';
			$data .= '<option value="240">4 Jam</option>';
			$data .= '<option value="300">5 Jam</option>';
			$data .= '<option value="360">6 Jam</option>';
		}

		return $data;
	}
}