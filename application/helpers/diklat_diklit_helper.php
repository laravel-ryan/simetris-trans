<?php

if (!function_exists('dropdownTahun')) {

    function dropdownTahun($attributes = 'id="selectTahun" name="tahun" class="input-small"', $options = array() , $defaultOpt = '') {
        $currentYear = date("Y");
		$addYear = 0;
		if(!empty($options['addYear'])) {
			$addYear = $options['addYear'];
			
			$currentYear += $addYear;
		}

        $optionTahun = '';
        for ($i = $currentYear; $i >= 2014; $i--) {

            $selected = '';
            if (!empty($defaultOpt)) {
                if ($i == $defaultOpt) {
                    $selected = 'selected';
                }
            }

            $optionTahun .= '<option value="' . $i . '" ' . $selected . '>' . $i . '</option>';
        }

        echo '<select ' . $attributes . '>';
        echo $optionTahun;
        echo '</select>';
    }

}


if (!function_exists('formatRealNumber')) {
	function formatRealNumber($data) {
		return str_replace('.', '', $data);
	}
}

if (!function_exists('dropdownBulan')) {

	function dropdownBulan($attributes = 'id="selectBulan" name="bulan" class="input-small"', $defaultOpt = '') {
		$ci = &get_instance();
		$qry = $ci->db->query("
                                WITH MONTH_COUNTER AS (
                                  SELECT LEVEL-1 AS CTR 
                                  FROM DUAL 
                                  CONNECT BY LEVEL <= 12
                                ) 
                                SELECT 
                                  TO_CHAR(ADD_MONTHS(TO_DATE('01/01/2015', 'DD/MM/YYYY'), CTR),'MONTH', 'nls_date_language=INDONESIAN') AS TEXT
                                  , CASE 
                                      WHEN CTR+1 < 10 THEN '0' || (CTR + 1)
                                      ELSE '' || (CTR + 1 )
                                    END AS VAL
                                FROM MONTH_COUNTER
                                ");

		$options = '';
		foreach ($qry->result() as $row) {

			$selected = '';
			if (!empty($defaultOpt)) {
				if ($row->VAL == $defaultOpt) {
					$selected = 'selected';
				}
			} else {
				if ($row->VAL == date('m')) {
					$selected = 'selected';
				}
			}
			$options .= '<option value="' . $row->VAL . '" ' . $selected . '>' . $row->TEXT . '</option>';
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('dropdownJenisKegiatanPelatihan')) {

	function dropdownJenisKegiatanPelatihan($attributes = 'id="selectJenisKegiatanPelatihan" name="jenisKegiatanPelatihan"', $defaultOpt = '', $emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('diklat_diklit/mst_jenis_keg_pelatihan_model');

		$qry = $ci->mst_jenis_keg_pelatihan_model->dbGetDataDropdown();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		foreach ($qry->result() as $row) {

			$selected = '';
			if (!empty($defaultOpt)) {
				if ($row->KODE == $defaultOpt) {
					$selected = 'selected';
				}
			}
			$options .= '<option value="' . $row->KODE . '" ' . $selected . '>' . $row->NAMA . '</option>';
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('dropdownBidangPelatihan')) {

	function dropdownBidangPelatihan($attributes = 'id="selectBidangPelatihan" name="bidangPelatihan"', $defaultOpt = '', $emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('diklat_diklit/mst_bidang_pelatihan_model');

		$qry = $ci->mst_bidang_pelatihan_model->dbGetDataDropdownBidang();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		foreach ($qry->result() as $row) {

			$selected = '';
			if (!empty($defaultOpt)) {
				if ($row->KODE == $defaultOpt) {
					$selected = 'selected';
				}
			}
			$options .= '<option value="' . $row->KODE . '" ' . $selected . '>' . $row->NAMA . '</option>';
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('dropdownJenisDiklat')) {

	function dropdownJenisDiklat($attributes = 'id="selectJenisDiklat" name="jenisDiklat"', $defaultOpt = '', $emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('diklat_diklit/mst_jenis_diklat_model');

		$qry = $ci->mst_jenis_diklat_model->dbGetDataDropdown();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		foreach ($qry->result() as $row) {

			$selected = '';
			if (!empty($defaultOpt)) {
				if ($row->KODE == $defaultOpt) {
					$selected = 'selected';
				}
			}
			$options .= '<option value="' . $row->KODE . '" ' . $selected . '>' . $row->NAMA . '</option>';
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('dropdownSumberDana')) {

	function dropdownSumberDana($attributes = 'id="selectSumberDana" name="sumberDana"', $defaultOpt = '', $emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('diklat_diklit/trans_pelatihan_pegawai_model');

		$qry = $ci->trans_pelatihan_pegawai_model->dbGetSumberDana();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		foreach ($qry->result() as $row) {

			$selected = '';
			if (!empty($defaultOpt)) {
				if ($row->KODE == $defaultOpt) {
					$selected = 'selected';
				}
			}
			$options .= '<option value="' . $row->KODE . '" ' . $selected . '>' . $row->NAMA . '</option>';
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('dropdownTemplateSertifikat')) {

	function dropdownTemplateSertifikat($attributes = 'id="selectTemplateSertifikat" name="templateSertifikat"', $defaultOpt = '', $emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('diklat_diklit/trans_pelatihan_model');

		$qry = $ci->trans_pelatihan_model->dbGetJenisSertifikat();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		} 

		foreach ($qry as $key => $row) {

			$selected = '';
			if (!empty($defaultOpt)) {
				if ($row['KODE'] == $defaultOpt) {
					$selected = 'selected';
				}
			}
			$options .= '<option value="' . $row['KODE'] . '" ' . $selected . '>' . $row['NAMA'] . '</option>';
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('dropdownJenisBiayaDiklat')) {

	function dropdownJenisBiayaDiklat($attributes = 'id="selectJenisBiaya" name="jenisBiaya"', $defaultOpt = '', $emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('diklat_diklit/trans_pelatihan_pegawai_model');

		$qry = $ci->trans_pelatihan_pegawai_model->dbGetJenisBiayaDiklat();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}
		if($qry){
			foreach ($qry->result() as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->RJBPD_KODE == $defaultOpt) {
						$selected = 'selected';
					}
				}
				$options .= '<option value="' . $row->RJBPD_KODE . '" ' . $selected . '>' . $row->RJBPD_NAMA . '</option>';
			}
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('dropdownKategoriPesertaDiklat')) {

	function dropdownKategoriPesertaDiklat($attributes = 'id="selectKategoriPesertaDiklat" name="kategoriPesertaDiklat"', $defaultOpt = '', $emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('diklat_diklit/trans_pelatihan_pegawai_model');

		$qry = $ci->trans_pelatihan_pegawai_model->dbGetDataDropdownKategoriPesertaDiklat();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		foreach ($qry->result() as $row) {

			$selected = '';
			if (!empty($defaultOpt)) {
				if ($row->KODE == $defaultOpt) {
					$selected = 'selected';
				}
			}
			$options .= '<option value="' . $row->KODE . '" ' . $selected . '>' . $row->NAMA . '</option>';
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('dropdownJenisBiayaPelatihan')) {

	function dropdownJenisBiayaPelatihan($attributes = 'id="selectJenisBiayaPelatihan" name="jenisBiayaPelatihan"', $defaultOpt = '', $emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('diklat_diklit/trans_pelatihan_pegawai_model');

		$qry = $ci->trans_pelatihan_pegawai_model->dbGetDataDropdownJenisBiaya();

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		foreach ($qry->result() as $row) {

			$selected = '';
			if (!empty($defaultOpt)) {
				if ($row->KODE == $defaultOpt) {
					$selected = 'selected';
				}
			}
			$options .= '<option value="' . $row->KODE . '" ' . $selected . '>' . $row->NAMA . '</option>';
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('dropdownJenisDokumenPelatihan')) {

	function dropdownJenisDokumenPelatihan($attributes = 'id="selectJenisDokumenPelatihan" name="jenisDokumenPelatihan"', $defaultOpt = '', $emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('diklat_diklit/trans_pelatihan_pegawai_model');

		$qry = $ci->trans_pelatihan_pegawai_model->dbGetDataDropdownJenisDokumenPelatihan(array('is_aktif' => 1));

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		if ($qry) {
			foreach ($qry->result() as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->KODE == $defaultOpt) {
						$selected = 'selected';
					}
				}
				$options .= '<option value="' . $row->KODE . '" ' . $selected . '>' . $row->NAMA . '</option>';
			}
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('dropdownSmf')) {

	function dropdownSmf($param = array()) {
		$ci = & get_instance();
		$ci->load->model('diklat_diklit/ppds_model');
		$data_result = $ci->ppds_model->loadMstSmf($param);
		$html = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$html .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $html;
	}

}

if (!function_exists('dropdownProdi')) {

	function dropdownProdi($param = array()) {
		$ci = & get_instance();
		$ci->load->model('diklat_diklit/ppds_model');
		$data_result = $ci->ppds_model->loadMstProdi($param);

		$html = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				if (isset($param['kode_prodi']) && $param['kode_prodi'] == $row->KODE) {
					$html .= '<option value="' . $row->KODE . '" selected>' . $row->NAMA . '</option>';
				} else {
					$html .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
				}
			}
		}
		echo $html;
	}

}

if (!function_exists('dropdownGrade')) {

	function dropdownGrade($param = array()) {
		$ci = & get_instance();
		$ci->load->model('diklat_diklit/ppds_model');
		$data_result = $ci->ppds_model->loadRefGrade($param);
		$html = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$html .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $html;
	}

}

if (!function_exists('numberToRoman')) {

	function numberToRoman($param = array()) {
		$result = "";
		$iromawi = array("", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X",
			20 => "XX", 30 => "XXX", 40 => "XL", 50 => "L", 60 => "LX",
			70 => "LXX", 80 => "LXXX", 90 => "XC", 100 => "C", 200 => "CC",
			300 => "CCC", 400 => "CD", 500 => "D", 600 => "DC",
			700 => "DCC", 800 => "DCCC",
			900 => "CM", 1000 => "M",
			2000 => "MM", 3000 => "MMM");
		if (array_key_exists($n, $iromawi)) {
			$result = $iromawi[$n];
		} elseif ($n >= 11 && $n <= 99) {
			$i = $n % 10;
			$result = $iromawi[$n - $i] . GetRomawiFromNumber($n % 10);
		} elseif ($n >= 101 && $n <= 999) {
			$i = $n % 100;
			$result = $iromawi[$n - $i] . GetRomawiFromNumber($n % 100);
		} else {
			$i = $n % 1000;
			$result = $iromawi[$n - $i] . GetRomawiFromNumber($n % 1000);
		}
		return $result;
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

if (!function_exists('getFileType')) {

	function getFileType($namaFile) {
		$fileType = strtolower(substr(strrchr($namaFile, "."), 1));

		return $fileType;
    }
    
}



/*
 * End of file diklat_diklit_helper.php 
 * Location : /application/helpers/
 */