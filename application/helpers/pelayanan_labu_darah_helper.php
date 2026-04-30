<?php

if (!function_exists('showDropdownMstProduk')) {

    function showDropdownMstProdukLabuDarah($attribute='name="produk" id="inputProduk"',$first_option='<option value="">...</option>') {
        $ci = & get_instance();
        $ci->load->model('pelayanan/pelayanan_labu_darah_model');
        $list_produk = $ci->pelayanan_labu_darah_model->getAllProdukLabuDarah();
        
        echo '<select '.$attribute.'>';
        echo $first_option;
        foreach ($list_produk as $lp) {
            echo '<option value="' . $lp->MPRO_KODE . '">' . $lp->MPRO_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownJenisDarah')) {

    function showDropdownJenisDarah($attribute='name="jenisdarah" id="inputJenisDarah"') {
        $ci = & get_instance();
        $ci->load->model('pelayanan/pelayanan_labu_darah_model');
        $list_jenis_darah = $ci->pelayanan_labu_darah_model->getAllJenisDarah();
        
        echo '<select '.$attribute.'>';
        echo '<option value="">...</option>';
        foreach ($list_jenis_darah as $row) {
            echo '<option value="' . $row->RJDRH_KODE . '">' . $row->RJDRH_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownJenisDarahOptionOnly')) {

    function showDropdownJenisDarahOptionOnly() {
        $ci = & get_instance();
        $ci->load->model('pelayanan/pelayanan_labu_darah_model');
        $list_jenis_darah = $ci->pelayanan_labu_darah_model->getAllJenisDarah();
        
        echo '<option value="">...</option>';
        foreach ($list_jenis_darah as $row) {
            echo '<option value="' . $row->RJDRH_KODE . '">' . $row->RJDRH_NAMA . '</option>';
        }
    }

}

if (!function_exists('showDropdownAllBedRawat')) {

    function showDropdownAllBedRawat($attribute='') {
        $ci = & get_instance();
        $ci->load->model('pelayanan/pelayanan_labu_darah_model');
        $list_bed = $ci->pelayanan_labu_darah_model->getAllBedRawat();
        
        echo '<select '.$attribute.'>';
        echo '<option value="">...</option>';
        foreach ($list_bed as $row) {
            echo '<option value="' . $row->MBRWT_KODE . '">' . $row->MBRWT_NO . '</option>';
        }
        echo '</select>';
    }

}

//COMBO JENIS PELAYANAN
if (!function_exists('showDropdownTujuanPoliklinikLabuDarah')) {

    function showDropdownTujuanPoliklinikLabuDarah($attribute='name="tujuanpoliklinik" id="inputTujuanPoliklinik"',$selected='') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_tujuanpoliklinik = $ci->reg_rawat_jalan_model->getAllTujuanPoliklinik();

        echo '<select '.$attribute.'>';
        echo '<option value="">...</option>';
        foreach ($list_tujuanpoliklinik->result() as $row) {
            if (!empty($selected) && $row->MINS_KODE == $selected) {
                $selected_value = "selected";
            }else{
                $selected_value = "";
            }
            echo '<option value="' . $row->MINS_KODE . '" '.$selected_value.'>' . $row->MINS_LABEL . '</option>';
        }
        echo '</select>';
    }

}