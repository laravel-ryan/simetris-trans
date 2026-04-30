<?php

if (!function_exists('showDropdownProduk')) {

    function showDropdownProduk() {
        $ci = & get_instance();
        $ci->load->model('master/mst_produk_model');
        $list_produk = $ci->mst_produk_model->getAllProduk();

        echo '<select name="parent" id="inputParent" class="">';
        echo '<option value="">...</option>';
        foreach ($list_produk->result() as $row) {
            echo '<option value="' . $row->MPRO_KODE . '">' . $row->MPRO_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownParent')) {

    function showDropdownParent($attribut = 'name="parent" id="inputParent"', $value = '') {

        $ci = & get_instance();
        $ci->load->model('master/mst_produk_model');
        $list_ins = $ci->mst_produk_model->getAllKategoriParent();

        echo '<select ' . $attribut . '>';
        echo '<option value="" selected>...</option>';
        foreach ($list_ins->result() as $row) {
            if ($row->MPRO_KODE == $value) {
                echo '<option value="' . $row->MPRO_KODE . '" selected>' . $row->MPRO_KODE .' - '. substr($row->MPRO_NAMA, 0, 40) . '</option>';
            } else {
                echo '<option value="' . $row->MPRO_KODE . '">' . $row->MPRO_KODE .' - '. substr($row->MPRO_NAMA, 0, 40) .'</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownKategori')) {

    function showDropdownKategori($attribut = 'name="pelayanan" id="pelayanan"', $value = '') {

        $ci = & get_instance();
        $ci->load->model('master/mst_produk_model');
        $list_ins = $ci->mst_produk_model->getAllKategoriPelayanan();

        echo '<select ' . $attribut . ' required>';
        echo '<option value="" selected>...</option>';
        foreach ($list_ins->result() as $row) {
            if ($row->RKPL_KODE == $value) {
                echo '<option value="' . $row->RKPL_KODE . '" selected>' . $row->RKPL_NAMA . '</option>';
            } else {
                echo '<option value="' . $row->RKPL_KODE . '">' . $row->RKPL_NAMA .'</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownTindakan')) {

    function showDropdownTindakan($attribut = 'name="tindakan" id="tindakan"', $value = '') {
        $ci = & get_instance();
        $ci->load->model('master/mst_produk_model');
        $list_ins = $ci->mst_produk_model->getAllKlasifikasiTindakan();

        echo '<select ' . $attribut . '>';
        echo '<option value="" selected>...</option>';
        foreach ($list_ins->result() as $row) {
            if ($row->RKTIND_KODE == $value) {
                echo '<option value="' . $row->RKTIND_KODE . '" selected>' . $row->RKTIND_NAMA . '</option>';
            } else {
                echo '<option value="' . $row->RKTIND_KODE . '">' . $row->RKTIND_NAMA .'</option>';
            }
        }
        echo '</select>';
    }
}

if (!function_exists('showDropdownTipeTindakan')) {

    function showDropdownTipeTindakan($attribut = 'name="tipeTindakan" id="tipeTindakan"', $value = '') {
        echo '<select ' . $attribut . '>';
        echo '<option value="">...</option>';
        $arrData = array(
            "1" => "Tindakan Bedah Operatif",
            "2" => "Tindakan Bedah Non Operatif",
            "3" => "Visite",
            "4" => "Penunjang",
            "5" => "Pendaftaran",
            "6" => "Pemeriksaan",
            "7" => "Penunjang lain",
            "8" => "Gas Medis",
            "9" => "Sewa Kamar",
            "10" => "Sterilisasi",
            "11" => "Anestesi",
            "12" => "Perawatan On Call",
            "99" => "Konsultasi Online"
        );
        $i = 1;
        while ($i < count($arrData)) {
            if ($i == $value) {
                echo '<option value="' . $i . '" selected>'. $arrData[$i] . '</option>';
            } else {
                echo '<option value="' . $i . '">' . $arrData[$i] . '</option>';
            }
            $i++;
        };
        echo '</select>';
    }

}

if (!function_exists('showDropdownFormasiTindakan1')) {

    function showDropdownFormasiTindakan1($attribut = 'name="formasiTindakan1[]" id="formasiTindakan1" ', $value = '') {
        $ci = & get_instance();
        $ci->load->model('master/mst_produk_model');
        $list_ins = $ci->mst_produk_model->getAllFormasiTindakan();
        echo '<select ' . $attribut . 'multiple="multiple" style="width:200px; height:85px;">';
        echo '<option value="">....</option>';
    
        foreach ($list_ins->result() as $row) {
            if ($row->RFTIND_KODE == $value) {   
                echo '<option value="' . $row->RFTIND_KODE . '" selected >' . $row->RFTIND_NAMA . '</option>';
            } else {
                echo '<option value="' . $row->RFTIND_KODE . '" >'. $row->RFTIND_NAMA .'</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownJenisKetenagakerjaan')) {

    function showDropdownJenisKetenagakerjaan($attribut = 'name="jenisKetenagaKerjaan" id="jenisKetenagaKerjaan"', $value = '') {
        $ci = & get_instance();
        $ci->load->model('master/mst_produk_model');
        $list_ins = $ci->mst_produk_model->getAllJenisKetenagaKerjaan();
        echo '<select ' . $attribut . '>';
        echo '<option value="">...</option>';
        foreach ($list_ins->result() as $row) {
            if ($row->RJKTK_KODE == $value) {
                echo '<option value="' . $row->RJKTK_KODE . '" selected>' . $row->RJKTK_NAMA . '</option>';
            } else {
                echo '<option value="' . $row->RJKTK_KODE . '">' . $row->RJKTK_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownWaktuTindakan')) {

    function showDropdownWaktuTindakan($attribut = 'name="waktuTindakan" id="waktuTindakan"', $value = '') {
        $ci = & get_instance();
        $ci->load->model('master/mst_produk_model');
        $list_ins = $ci->mst_produk_model->getAllJenisTindakanWaktu();

        echo '<select ' . $attribut . '>';
        echo '<option value="">...</option>';
        foreach ($list_ins->result() as $row) {
            if ($row->RWTIND_KODE == $value) {
                echo '<option value="' . $row->RWTIND_KODE . '" selected>'. $row->RWTIND_WAKTU_MULAI. ' - '. $row->RWTIND_WAKTU_SELESAI. '</option>';
            } else {
                echo '<option value="' . $row->RWTIND_KODE . '" >'. $row->RWTIND_WAKTU_MULAI. ' - '. $row->RWTIND_WAKTU_SELESAI. '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownKegiatanLogbook')) {

    function showDropdownKegiatanLogbook($attribut = 'name="kegiatanLogbook" id="kegiatanLogbook"', $value = '') {
        $ci = & get_instance();
        $ci->load->model('master/mst_produk_model');
        $list_ins = $ci->mst_produk_model->getAllKegiatanlogbook();

        echo '<select ' . $attribut . '>';
        echo '<option value="">...</option>';
        foreach ($list_ins->result() as $row) {
            if ($row->MKL_KODE == $value) {
                echo '<option value="' . $row->MKL_KODE . '" selected>'. $row->MKL_NAMA. '</option>';
            } else {
                echo '<option value="' . $row->MKL_KODE . '" >'. $row->MKL_NAMA. '</option>';
            }
        }
        echo '</select>';
    }
}

if (!function_exists('showDropdownKomponenTarif')) {

    function showDropdownKomponenTarif($attribut = 'name="komponenTarif" id="komponenTarif"', $value = '') {
        $ci = & get_instance();
        $ci->load->model('master/mst_produk_model');
        $list_ins = $ci->mst_produk_model->getAllkomponenTarif();

        echo '<select ' . $attribut . '>';
        echo '<option value="">...</option>';
        foreach ($list_ins->result() as $row) {
            if ($row->RKTINA_KODE == $value) {
                echo '<option value="' . $row->RKTINA_KODE . '" selected>'. $row->RKTINA_NAMA. '</option>';
            } else {
                echo '<option value="' . $row->RKTINA_KODE . '" >'. $row->RKTINA_NAMA. '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('writeArrayTreeProduk')) {

    function writeArrayTreeProduk($mainArr, $subArr, $lvl, $parent) {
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

                echo '<tr id="' . $subArr[$i]['kode'] . '" class="value color' . $lvl . '">';
                echo '<td>' . $tab . $subArr[$i]['kode'] . '</td>';
                echo '<td>' . $tab . $subArr[$i]['nama'] . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '<td>' . $subArr[$i]['pelayanan'] . '</td>';
                echo '<td>' . $subArr[$i]['tindakan'] . '</td>';
                // echo '<td>' . $tab .'<a href="#" name="nama" data-name="nama" data-type="text" data-pk="' . $subArr[$i]['kode'] . '" data-url="'.site_url("master/mst_produk/saveData")
                // 	.'" data-original-title="nama produk">' . $subArr[$i]['nama'] . '</a></td>';
                // echo '<td><a href="#" name="aktif" data-name="aktif" data-type="select" data-pk="' . $subArr[$i]['kode'] . '" data-url="'.site_url("master/mst_produk/saveData")
                // 	.'" data-value="' . $subArr[$i]['aktif'] . '" data-original-title="Aktif?">' . $isaktif . '</a></td>';
                // echo '<td><a href="#" name="pelayanan" data-name="pelayanan" data-type="select" data-pk="' . $subArr[$i]['kode'] . '" data-url="'.site_url("master/mst_produk/saveData")
                // 	.'" data-value="' . $subArr[$i]['kodepelayanan'] . '" data-original-title="pelayanan">' . $subArr[$i]['pelayanan'] . '</a></td>';
                // echo '<td><a href="#" name="tindakan" data-name="tindakan" data-type="select" data-pk="' . $subArr[$i]['kode'] . '" data-url="'.site_url("master/mst_produk/saveData")
                // 	.'" data-value="' . $subArr[$i]['kodetindakan'] . '" data-original-title="tindakan">' . $subArr[$i]['tindakan'] . '</a></td>';
                echo '</tr>';

                $childArr = getChildArray($mainArr, $subArr[$i]['kode']);
                if (sizeof($childArr) > 0) {
                    writeArrayTreeProduk($mainArr, $childArr, $lvl + 1, $subArr[$i]['kode']);
                }
            }
        }
    }

}

