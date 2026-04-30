<?php

if (!function_exists('showDropdownCaraBayar')) {

    function showDropdownCaraBayar() {
        $ci = & get_instance();
        $ci->load->model('referensi/ref_cara_bayar_model');
        $list_carabayar = $ci->ref_cara_bayar_model->getAllCaraBayar();

        echo '<select name="showcarabayar" id="inputCara" class="">';
        echo '<option value="0" selected>...</option>';
        while ($row = oci_fetch_array($list_carabayar, OCI_RETURN_LOBS)) {
            echo '<option value="' . $row['RCB_KODE'] . '">' . $row['RCB_NAMA'] . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('writeArrayTreeCaraBayar')) {

    function writeArrayTreeCaraBayar($mainArr, $subArr, $lvl, $parent) {
        for ($i = 0; $i < sizeof($subArr); $i++) {
            if ($subArr[$i]['parent'] == $parent) {
                $tab = '';
                for ($j = 1; $j < $lvl; $j++) {
                    $tab = $tab . '&nbsp;&nbsp;&nbsp;&nbsp;';
                }

                if ($subArr[$i]['aktif'] == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                if ($subArr[$i]['level'] == '1') {
                    $level = 'Cara Bayar';
                } elseif ($subArr[$i]['level'] == '2') {
                    $level = 'Jenis Cara Bayar';
                } elseif ($subArr[$i]['level'] == '3') {
                    $level = 'Paket Jaminan';
                } else {
                    $level = '';
                }
                if ($subArr[$i]['group'] == '1') {
                    $group = 'Umum';
                } elseif ($subArr[$i]['group'] == '2') {
                    $group = 'Fasilitas';
                } elseif ($subArr[$i]['group'] == '3') {
                    $group = 'Jaminan';
                } else {
                    $group = '';
                }
                // untuk status diakui jaminan
                if ($subArr[$i]['statusDiakui'] == '1') {
                    $statusDiakui = 'Dari tanggal registrasi';
                } elseif ($subArr[$i]['statusDiakui'] == '2') {
                    $statusDiakui = 'Dari tanggal pelayanan';
                } else {
                    $statusDiakui = '-';
                }
                // untuk status hitung jaminan
                if ($subArr[$i]['statusHitung'] == '1') {
                    $statusHitung = 'Dari Total Tagihan';
                } elseif ($subArr[$i]['statusHitung'] == '2') {
                    $statusHitung = 'Dari selisih Tagihan';
                } else {
                    $statusHitung = '-';
                }
                // untuk status hitung jaminan
                if ($subArr[$i]['TipeJmn'] == '0') {
                    $TipeJmn = 'Tidak Dijamin';
                } elseif ($subArr[$i]['TipeJmn'] == '1') {
                    $TipeJmn = 'Paket BPJS';
                } elseif ($subArr[$i]['TipeJmn'] == '2') {
                    $TipeJmn = 'Paket RS';
                } elseif ($subArr[$i]['TipeJmn'] == '3') {
                    $TipeJmn = 'Maksimal Jaminan';
                } else {
                    $TipeJmn = '-';
                }
                echo '<tr id="' . $subArr[$i]['kode'] . '" class="value">';
                echo '<td>' . $tab . $subArr[$i]['kode'] . '</td>';
                echo '<td>' . $tab . $subArr[$i]['nama'] . '</td>';
                echo '<td>' . $group . '</td>';
                echo '<td>' . $level . '</td>';
                echo '<td>' . $statusDiakui . '</td>';
                echo '<td>' . $statusHitung . '</td>';
                echo '<td>' . $TipeJmn . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';

                $childArr = getChildArray($mainArr, $subArr[$i]['kode']);
                if (sizeof($childArr) > 0) {
                    writeArrayTreeCaraBayar($mainArr, $childArr, $lvl + 1, $subArr[$i]['kode']);
                }
            }
        }
    }

}