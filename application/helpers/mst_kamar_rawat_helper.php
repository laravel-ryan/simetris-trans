<?php

if (!function_exists('showDropdownRefKelas')) {

    function showDropdownRefKelas($attribute = 'name="refkelas" id="inputRefKelas"') {
        $ci = & get_instance();
        $ci->load->model('master/mst_kmr_rawat_model');
        $list_refkelas = $ci->mst_kmr_rawat_model->getAllRefKelas();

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
        $ci->load->model('master/mst_kmr_rawat_model');
        $list_refruang = $ci->mst_kmr_rawat_model->getAllRefRuang();

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_refruang->result() as $row) {
            echo '<option value="' . $row->MSR_KODE . '">' . $row->MSR_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownRefStatusInaktif')) {

    function showDropdownRefStatusInaktif() {
        $ci = & get_instance();
        $ci->load->model('master/mst_kmr_rawat_model');
        $list_refstatusinaktif = $ci->mst_kmr_rawat_model->getAllRefStatusInAktif();

        echo '<select name="refstatusinaktif" id="inputRefStatusInaktif">';
        echo '<option value="0">...</option>';
        while ($row = oci_fetch_array($list_refstatusinaktif, OCI_RETURN_LOBS)) {
            if ($row['RSIN_KODE'] != 0) {
                echo '<option value="' . $row['RSIN_KODE'] . '">' . $row['RSIN_NAMA'] . '</option>';
            }
        }
        echo '</select>';
    }

}


if (!function_exists('showDropdownRefCaraBayar')) {

    function showDropdownRefCaraBayar($param = array('kode_level' => '1')) {
        $ci = & get_instance();
        $ci->load->model('master/mst_kmr_rawat_model');
        $data_result = $ci->mst_kmr_rawat_model->loadDataRefCaraBayar($param);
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