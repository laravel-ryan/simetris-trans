<?php

if (!function_exists('showDropdownRefKelas')) {

    function showDropdownRefKelas($attribute = 'name="refkelas" id="inputRefKelas"') {
        $ci = & get_instance();
        $ci->load->model('master/mst_ruang_model');
        $list_refkelas = $ci->mst_ruang_model->getAllRefKelas();

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_refkelas->result() as $row) {
            echo '<option value="' . $row->RKLS_KODE . '">' . $row->RKLS_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownRefRuang')) {

    function showDropdownRefRuang($attribute = 'name="refruang" id="inputRefRuang"') {
        $ci = & get_instance();
        $ci->load->model('master/mst_ruang_model');
        $list_refruang = $ci->mst_ruang_model->getAllRefRuang();

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_refruang->result() as $row) {
            echo '<option value="' . $row->MSR_KODE . '">' . $row->MSR_NAMA . '</option>';
        }
        echo '</select>';
    }

}
function showDropdownFormasiTindakan($attribut = 'name="formasiTindakan" id="formasiTindakan"', $value = '') {
    $ci = & get_instance();
    $ci->load->model('master/mst_produk_model');
    $list_ins = $ci->mst_produk_model->getAllFormasiTindakan();
    echo '<select ' . $attribut . '>';
    echo '<option value="">...</option>';
    foreach ($list_ins->result() as $row) {
        if ($row->RFTIND_KODE == $value) {
            echo '<option value="' . $row->RFTIND_KODE . '" selected>' . $row->RFTIND_NAMA . '</option>';
        } else {
            echo '<option value="' . $row->RFTIND_KODE . '">' . $row->RFTIND_NAMA . '</option>';
        }
    }
    echo '</select>';
}


if (!function_exists('showDropdownRefCaraBayar')) {

    function showDropdownRefCaraBayar($param = array('kode_level' => '1')) {
        $ci = & get_instance();
        $ci->load->model('master/mst_ruang_model');
        $data_result = $ci->mst_ruang_model->loadDataRefCaraBayar($param);
        $option = "";
        if ($data_result) {
            $option .= '<option value="">...</option>';
            foreach ($data_result->result() as $row) {
                $option .= '<option value="' . $row->KODE_CARA_BAYAR . '">' . $row->NAMA_CARA_BAYAR . '</option>';
            }
        } else {
            $option .= '<option value="">...</option>';
        }
        echo $option;
    }

}


if (!function_exists('showDropdownREFKelasLain')) {

    function showDropdownREFKelasLain($attribut = 'name="inputREFKelasLain[]" id="inputREFKelasLain" ', $value = '') {
        $ci = & get_instance();
        $ci->load->model('master/mst_ruang_model');
        $list_ins = $ci->mst_ruang_model->getAllRefKelas();
        echo '<select '.$attribut.' multiple="multiple" style="width:200px; height:75px;">';
        echo '<option value="">....</option>';
    
        foreach ($list_ins->result() as $row) {
            if ($row->RKLS_KODE == $value) {   
                echo '<option value="' . $row->RKLS_KODE . '" selected >' . $row->RKLS_NAMA . '</option>';
            } else {
                echo '<option value="' . $row->RKLS_KODE . '" >'. $row->RKLS_NAMA .'</option>';
            }
        }
        echo '</select>';
    }
}

if (!function_exists('showDropdownMultiSMF')) {

    function showDropdownMultiSMF($attribut = 'name="inputMultiSMF[]" id="inputMultiSMF" ', $value = '') {
        $ci = & get_instance();
        $ci->load->model('master/mst_ruang_model');
        $list_ins = $ci->mst_ruang_model->getAllMultiSMF();
        echo '<select '.$attribut.'>';
        echo '<option value="">....</option>';
    
        foreach ($list_ins->result() as $row) {
            if ($row->MSMF_KODE == $value) {   
                echo '<option value="' . $row->MSMF_KODE . '" selected >' . $row->MSMF_NAMA . '</option>';
            } else {
                echo '<option value="' . $row->MSMF_KODE . '" >'. $row->MSMF_NAMA .'</option>';
            }
        }
        echo '</select>';
    }
}

if (!function_exists('showDropdownFungsiRuang')) {

    function showDropdownFungsiRuang($attribut = 'name="fungsiRuang" id="fungsiRuang"', $value = '') {
        $ci = & get_instance();
        $ci->load->model('master/mst_ruang_model');
        $list_ins = $ci->mst_ruang_model->getAllFungsiRuang();

        echo '<select ' . $attribut . '>';
        echo '<option value="" selected>...</option>';
        foreach ($list_ins->result() as $row) {
            if ($row->RFR_KODE == $value) {
                echo '<option value="' . $row->RFR_KODE . '" selected>' . $row->RFR_NAMA . '</option>';
            } else {
                echo '<option value="' . $row->RFR_KODE . '">' . $row->RFR_NAMA .'</option>';
            }
        }
        echo '</select>';
    }
}

if (!function_exists('showDropdownRefStatusInaktif')) {

    function showDropdownRefStatusInaktif($attribut = 'name="statusinaktifKamar" id="statusinaktifKamar"', $value = '') {
        $ci = & get_instance();
        $ci->load->model('master/mst_ruang_model');
        $list_ins = $ci->mst_ruang_model->getAllRefStatusInAktif();

        echo '<select ' . $attribut . '>';
        echo '<option value="" selected>...</option>';
        foreach ($list_ins->result() as $row) {
            if ($row->RSIN_KODE == $value) {
                echo '<option value="' . $row->RSIN_KODE . '" selected>' . $row->RSIN_NAMA . '</option>';
            } else {
                echo '<option value="' . $row->RSIN_KODE . '">' . $row->RSIN_NAMA .'</option>';
            }
        }
        echo '</select>';
    }
}

//HELPER BED
if(! function_exists('showDropdownKamarRawatBed')){
    function showDropdownKamarRawatBed($attribute='name="kamarrawatBed" id="inputKamarRawatBed"', $value = ''){
        $ci = & get_instance();
        $ci->load->model('master/mst_ruang_model');
        $list_kamarrawat = $ci->mst_ruang_model->getAllKamarRawat();

        echo '<select '.$attribute.'>'; 
        echo '<option >...</option>';
        foreach ($list_kamarrawat->result() as $row) {
            if ($row->MKRWT_KODE == $value) {
                echo '<option value="'.$row->MKRWT_KODE.'" selected>'.$row->NAMA.'</option>';
            } else {
                echo '<option value="'.$row->MKRWT_KODE.'">'.$row->NAMA.'</option>';
            }
        }
        echo '</select>';
    }
}

//helper for mst ruang
if (!function_exists('showDropdownUnitInstalasiRuang')) {

	function showDropdownUnitInstalasiRuang($attribut = 'name="UnitInstalasi" id="UnitInstalasi"', $value = '') {
       
        $ci = & get_instance();
        $ci->load->model('master/mst_ruang_model');
        $list_ins = $ci->mst_ruang_model->getAllUnitInstalasi();

        echo '<select ' . $attribut . ' required>';
        echo '<option value="" selected>...</option>';
        foreach ($list_ins->result() as $row) {
            if ($row->MINS_KODE == $value) {
                echo '<option value="' . $row->MINS_KODE . '" selected>' . $row->MINS_NAMA . ' - '.$row->MINS_KODE .'</option>';
            } else {
                echo '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . ' - '.$row->MINS_KODE .'</option>';
            }
        }
        echo '</select>';
       
		
	}

}


if (!function_exists('showDropdownSatker2Ruang')) {

	function showDropdownSatker2Ruang($attributes = 'name="satker" id="satker"', $value = '') {
		$ci = & get_instance();
		$ci->load->model('administrasi/instalasi_model');
		$list_ins = $ci->instalasi_model->getAllSatker();

		echo '<select ' . $attributes . '>';
		echo '<option >-- ALL --</option>';
		foreach ($list_ins as $key => $value) {
			if ($value['KODE'] == $value) {
				echo '<option value="' . $value['KODE'] . '" selected>' . $value['NAME'] . '</option>';
			} else {
				echo '<option value="' . $value['KODE'] . '">' . $value['NAME'] .'</option>';
			}
		}
		echo '</select>';
	}

}

if (!function_exists('showDropdownJnsKmrKesRuang')) {

	function showDropdownJnsKmrKesRuang($attribut = 'name="jnsKmrKesRuang" id="jnsKmrKesRuang"', $value = '') {
       
        $ci = & get_instance();
        $ci->load->model('master/mst_ruang_model');
        $list_ins = $ci->mst_ruang_model->getRefJnsKamar();

        echo '<select ' . $attribut . ' >';
        echo '<option value="" selected>...</option>';
        foreach ($list_ins->result() as $row) {
            if ($row->RJKK_KODE == $value) {
                echo '<option value="' . $row->RJKK_KODE . '" selected>' .$row->RJKK_NAMA. '</option>';
            } else {
                echo '<option value="' . $row->RJKK_KODE . '">' .$row->RJKK_NAMA. '</option>';
            }
        }
        echo '</select>';
       
		
	}

}

