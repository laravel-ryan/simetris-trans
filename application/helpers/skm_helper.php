<?php

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_registrasi_skm
 * @internal to load poliklinik
 * @since 4/25/2014
 * @return type
 */
if (!function_exists('showDropDownPoliklinikSkm')) {

    function showDropDownPoliklinikSkm($parent, $level, $kodeDefaultPoli) {
        $ci = & get_instance();
        $ci->load->model('rekam_medik/registrasi_skm_model');
        $data = $ci->registrasi_skm_model->loadPoliklinikSkm($parent, $level, $kodeDefaultPoli);
        $response = '';
        if ($data != FALSE) {
            $i = 0;
            foreach ($data->result() as $row) {
                $response .= '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
                $i++;
            }
            if ($i > 1) {
                echo '<option value="">...</option>' . $response;
            } else {
                echo $response;
            }
        } else {
            echo '<option value="">...</option>';
        }
    }

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_registrasi_skm
 * @internal load prosedur skm
 * @since 4/25/2014
 * @return type
 */
if (!function_exists('showDropDownProsedurMasukSkm')) {

    function showDropDownProsedurMasukSkm($exclude) {
        $ci = & get_instance();
        $ci->load->model('rekam_medik/registrasi_skm_model');
        $data = $ci->registrasi_skm_model->loadProsedurMasukSkm($exclude);
        if ($data != FALSE) {
            $response = '';
            $i = 0;
            foreach ($data->result() as $row) {
                $response .= '<option value="' . $row->RPM_KODE . '">' . $row->RPM_NAMA . '</option>';
                $i++;
            }
            if ($i > 1) {
                echo '<option value="">...</option>' . $response;
            } else {
                echo $response;
            }
        } else {
            echo '<option value="">...</option>';
        }
    }

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_registrasi_skm
 * @internal load jenis cara bayar
 * @since 4/25/2014
 * @return type
 */
if (!function_exists('showDropDownJenisCaraBayarFasilitasSkm')) {

    function showDropDownJenisCaraBayarFasilitasSkm($level = '') {
        $ci = & get_instance();
        $ci->load->model('rekam_medik/registrasi_skm_model');
        $data = $ci->registrasi_skm_model->loadJenisCaraBayarFasilitasSkm($level);
        if ($data != FALSE) {
            $response = '';
            $i = 0;
            foreach ($data->result() as $row) {
                $response .= '<option value="' . $row->RCB_KODE . '">' . $row->RCB_NAMA . '</option>';
                $i++;
            }
            if ($i > 1) {
                echo '<option value="">...</option>' . $response;
            } else {
                echo $response;
            }
        } else {
            echo '<option value="">...</option>';
        }
    }

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_tab_input_tindakan_skm
 * @internal load produk tindakan khusus skm
 * @since 5/30/2014
 * @return type
 */
if (!function_exists('showDropDownProdukTindakanSkm')) {

    function showDropDownProdukTindakanSkm() {
        $ci = & get_instance();
        $ci->load->model('rekam_medik/pelayanan_skm_model');
        $data = $ci->pelayanan_skm_model->loadProdukTindakanSkm();
        if ($data != FALSE) {
            $response = '';
            $i = 0;
            foreach ($data->result() as $row) {
                $response .= '<option value="' . $row->MPRO_KODE . '">' . $row->MPRO_NAMA . '</option>';
                $i++;
            }
            if ($i > 1) {
                echo '<option value="">...</option>' . $response;
            } else {
                echo $response;
            }
        } else {
            echo '<option value="">...</option>';
        }
    }

}
/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_tab_input_tindakan_skm
 * @internal load posisi pelaksana tindakan skm
 * @since 5/30/2014
 * @return type
 */
if (!function_exists('showDropDownPosisiPelaksanaSkm')) {

    function showDropDownPosisiPelaksanaSkm() {
        $ci = & get_instance();
        $ci->load->model('rekam_medik/pelayanan_skm_model');
        $data = $ci->pelayanan_skm_model->loadPosisiPelaksanaSkm();
        if ($data != FALSE) {
            $response = '';
            $i = 0;
            foreach ($data->result() as $row) {
                $response .= '<option value="' . $row->RFTIND_KODE . '">' . $row->RFTIND_NAMA . '</option>';
                $i++;
            }
            if ($i > 1) {
                echo '<option value="">...</option>' . $response;
            } else {
                echo $response;
            }
        } else {
            echo '<option value="">...</option>';
        }
    }

    /**
     * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
     * @global view_tab_input_proses_skm
     * @internal load smf skm
     * @since 6/17/2014
     * @return type
     */
    if (!function_exists('showDropDownSmfSkm')) {

        function showDropDownSmfSkm() {
            $ci = & get_instance();
            $ci->load->model('rekam_medik/pelayanan_skm_model');
            $data = $ci->pelayanan_skm_model->loadSmfSkm();
            if ($data != FALSE) {
                $response = '';
                $i = 0;
                foreach ($data->result() as $row) {
                    $response .= '<option value="' . $row->MSMF_KODE . '">' . $row->MSMF_NAMA . '</option>';
                    $i++;
                }
                if ($i > 1) {
                    echo '<option value="">...</option>' . $response;
                } else {
                    echo $response;
                }
            } else {
                echo '<option value="">...</option>';
            }
        }

    }

    /**
     * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
     * @global view_tab_input_proses_skm
     * @internal load smf skm
     * @since 6/17/2014
     * @return type
     */
    if (!function_exists('showDropDownDokterOperatorSkm')) {

        function showDropDownDokterOperatorSkm($param = '') {
            $ci = & get_instance();
            $ci->load->model('rekam_medik/pelayanan_skm_model');
            $data = $ci->pelayanan_skm_model->loadDokterOperatorSkm($param);
            if ($data != FALSE) {
                $response = '';
                $i = 0;
                foreach ($data->result() as $row) {
                    $response .= '<option value="' . $row->MPG_KODE . '">' . str_replace("'", "", $row->MPG_NAMA) . '</option>';
                    $i++;
                }
                if ($i > 1) {
                    echo '<option value="">...</option>' . $response;
                } else {
                    echo $response;
                }
            } else {
                echo '<option value="">...</option>';
            }
        }

    }

    /**
     * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
     * @global fungsi romawi
     * @internal load smf skm
     * @since 6/17/2014
     * @return type
     */
    function getRomawiFromNumber($n) {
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
    
    if(!function_exists('showDropdownRefJenisPermohonanSkm')) {
        function showDropdownRefJenisPermohonanSkm($attr = 'id="selectJenisPermohonanSkm" name="jenisPermohonanSkm"', $setDefaultOpt = '', $emptyFirstOpt = FALSE) {
            $ci = &get_instance();

            $ci->load->model('rekam_medik/pelayanan_skm_model');

            $data = $ci->pelayanan_skm_model->loadJenisPermohonanSkm();

            echo '<select '. $attr . '>';
            
            $options = '';
            if($emptyFirstOpt) {
                $options .= '<option value="">...</option>';
            }

            if($data) {
                foreach ($data->result() as $row) {
                    $selected = '';
                    if($setDefaultOpt == $row->RJPS_KODE) {
                        $selected = 'selected';
                    }
                    
                    $options .= '<option value="' . $row->RJPS_KODE . '" ' . $selected . '>' . $row->RJPS_NAMA . '</option>';
                }
            }
            
            echo $options;
            echo '</select>';
        }
    }
}

/*
 * End of file skm_helper.php
 * Location : /application/helpers/
 */