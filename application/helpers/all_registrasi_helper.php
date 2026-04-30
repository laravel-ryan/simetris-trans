<?php

//COMBO TITLE/ALIAS
if (!function_exists('showDropdownTitle')) {

    function showDropdownTitle($attribute = 'name="title" id="inputTitle" style="width: 55px;" data-placement="top"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_title = $ci->reg_rawat_jalan_model->getAllTitle();

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_title->result() as $row) {
            echo '<option value="' . $row->RTTL_KODE . '" data-gender="' . $row->RTTL_GENDER . '">' . $row->RTTL_NAMA . '</option>';
        }
        echo '</select>';
    }

}

//COMBO STATUS PERKAWINAN
if (!function_exists('showDropdownStatusPerkawinan')) {

    function showDropdownStatusPerkawinan($attributes = 'name="statusperkawinan" id="inputStatusperkawinan" class="input"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_statusperkawinan = $ci->reg_rawat_jalan_model->getAllStatusPerkawinan();

        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';
        foreach ($list_statusperkawinan->result() as $row) {
            echo '<option value="' . $row->RMA_KODE . '">' . $row->RMA_NAMA . '</option>';
        }
        echo '</select>';
    }

}

//COMBO AGAMA
if (!function_exists('showDropdownAgama')) {

    function showDropdownAgama($attributes = 'name="agama" id="inputAgama" class="input"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_agama = $ci->reg_rawat_jalan_model->getAllAgama();
        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';
        foreach ($list_agama->result() as $row) {
            echo '<option value="' . $row->rag_kode . '">' . $row->rag_nama . '</option>';
        }
        echo '</select>';
    }

}


// //COMBO TYPE THALASSEMIA
if (!function_exists('showDropdownTypeThalassemia')) {

    function showDropdownTypeThalassemia($attributes = 'name="typeThalassemia" id="inputTypeThalassemia" class="input"') {
        $ci = & get_instance();
        $ci->load->model('register/trans_thalassemia_model');
        $list = $ci->trans_thalassemia_model->getAllType();

        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';
        foreach ($list->result() as $row) {
            echo '<option value="' . $row->rtt_kode . '">' . $row->rtt_nama . '</option>';
        }
        echo '</select>';
    }
}


if (!function_exists('showDropdownTypeTransfusiThalassemia')) {

    function showDropdownTypeTransfusiThalassemia($attributes = 'name="typeThalassemia" id="inputTypeThalassemia" class="input"') {
        $ci = & get_instance();
        $ci->load->model('register/trans_thalassemia_model');
        $list = $ci->trans_thalassemia_model->getAllTransferThalassemia();

        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';
        foreach ($list->result() as $row) {
            echo '<option value="' . $row->RTTT_KODE . '">' . $row->RTTT_NAMA . '</option>';
        }
        echo '</select>';
    }
}



if (!function_exists('showDropdownChelatingAgen')) {

    function showDropdownChelatingAgen($attributes = 'name="typeThalassemia" id="inputTypeThalassemia" class="input"') {
        $ci = & get_instance();
        $ci->load->model('register/trans_thalassemia_model');
        $list = $ci->trans_thalassemia_model->getAllChelatingAgen();

        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';
        foreach ($list->result() as $row) {
            echo '<option value="' . $row->RCAT_KODE . '">' . $row->RCAT_NAMA . '</option>';
        }
        echo '</select>';
    }
}

//COMBO TYPE THALASSEMIA
if (!function_exists('showDropdownMethodDiagnosisThalassemia')) {

    function showDropdownMethodDiagnosisThalassemia($attributes = 'name="methodDiagnosisThalassemia" id="inputmethodDiagnosisThalassemia" class="input"') {
        $ci = & get_instance();
        $ci->load->model('register/trans_thalassemia_model');
        $list = $ci->trans_thalassemia_model->getAllMethod();

        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';
        foreach ($list->result() as $row) {
            echo '<option value="' . $row->RMDT_KODE . '">' . $row->RMDT_NAMA . '</option>';
        }
        echo '</select>';
    }
}

//COMBO GOLONGAN DARAH
if (!function_exists('showDropdownGolongandarah')) {

    function showDropdownGolongandarah($attribute = 'name="golongandarah" id="inputGolongandarah" class="input"') {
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

//COMBO NEGARA
if (!function_exists('showDropdownReferensiNegara')) {

    function showDropdownReferensiNegara($attribute = 'name="negara" id="inputNegara"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_negara = $ci->reg_rawat_jalan_model->getAllNegara();

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_negara->result() as $row) {
            echo '<option value="' . $row->rne_kode . '">' . $row->rne_nama . '</option>';
        }
        echo '</select>';
    }

}

//COMBO PROPINSI
if (!function_exists('showDropdownReferensiPropinsi')) {

    function showDropdownReferensiPropinsi($attribute = 'id="inputPropinsi" name="propinsi" class="input" ', $selected = "") {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_propinsi = $ci->reg_rawat_jalan_model->getAllPropinsi();

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_propinsi->result() as $row) {
            if (!empty($selected) && $row->rpr_kode == $selected) {
                $selected_value = "selected";
            } else {
                $selected_value = "";
            }
            echo '<option value="' . $row->rpr_kode . '" ' . $selected_value . '>' . $row->rpr_nama . '</option>';
        }
        echo '</select>';
    }

}

//COMBO KABUPATEN
if (!function_exists('showDropdownReferensiKabupaten')) {

    function showDropdownReferensiKabupaten($attribute = 'id="inputKabupaten" name="kabupaten"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_kab = $ci->reg_rawat_jalan_model->getAllKabupaten();

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_kab->result() as $row) {
            if (!empty($row->rko_nama)) {
                echo '<option value="' . $row->rko_kode . '">' . $row->rko_nama . '</option>';
            }
        }
        echo '</select>';
    }

}

//COMBO KECAMATAN 
if (!function_exists('showDropdownReferensiKecamatan')) {

    function showDropdownReferensiKecamatan($attribute = 'id="inputKecamatan" name="kecamatan"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_kec = $ci->reg_rawat_jalan_model->getKelurahanByKecamatan('');

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_kec->result() as $row) {
            if (!empty($row->rkc_nama)) {
                echo '<option value="' . $row->rkc_kode . '">' . $row->rkc_nama . '</option>';
            }
        }
        echo '</select>';
    }

}

//COMBO KELURAHAN
if (!function_exists('showDropdownReferensiKelurahan')) {

    function showDropdownReferensiKelurahan($attribute = 'id="inputKelurahan" name="kelurahan"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_kec = $ci->reg_rawat_jalan_model->getKecamatanByKabupaten('');

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_kec->result() as $row) {
            if (!empty($row->rkl_nama)) {
                echo '<option value="' . $row->rkl_kode . '">' . $row->rkl_nama . '</option>';
            }
        }
        echo '</select>';
    }

}

//COMBO SUKU
if (!function_exists('showDropdownReferensiSuku')) {

    function showDropdownReferensiSuku($attribute = 'name="suku" id="inputSuku"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_suku = $ci->reg_rawat_jalan_model->getAllSuku();

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_suku->result() as $row) {
            echo '<option value="' . $row->rsuku_kode . '">' . $row->rsuku_nama . '</option>';
        }
        echo '</select>';
    }

}



//COMBO PEKERJAAN
if (!function_exists('showDropdownReferensiPekerjaan')) {

    function showDropdownReferensiPekerjaan($attributes = 'name="pekerjaan" id="inputPekerjaan"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_pekerjaan = $ci->reg_rawat_inap_model->getAllPekerjaan();

        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';
        foreach ($list_pekerjaan->result() as $row) {
            echo '<option value="' . $row->rpk_kode . '">' . $row->rpk_nama . '</option>';
        }
        echo '</select>';
    }

}

//COMBO PENDIDIKAN
if (!function_exists('showDropdownPendidikan')) {

    function showDropdownPendidikan($attributes = 'name="pendidikan" id="inputPendidikan"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_pendidikan = $ci->reg_rawat_inap_model->getAllPendidikan();

        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';
        foreach ($list_pendidikan->result() as $row) {
            echo '<option value="' . $row->rpe_kode . '">' . $row->rpe_nama . '</option>';
        }
        echo '</select>';
    }

}

//COMBO PROSEDUR MASUK
if (!function_exists('showDropdownProsedurMasuk')) {

    function showDropdownProsedurMasuk($unit_instalasi = '', $attribute = 'name="prosedurmasuk" id="inputProsedurMasuk"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_prosedurmasuk = $ci->reg_rawat_jalan_model->getAllProsedurMasuk($unit_instalasi);

        echo '<select ' . $attribute . '>';
//        echo '<option value="">...</option>';
        foreach ($list_prosedurmasuk->result() as $row) {
            echo '<option value="' . $row->rpm_kode . '">' . $row->rpm_nama . '</option>';
        }
        echo '</select>';
    }
}

//COMBO CARA RESERVASI
if (!function_exists('showDropdownCaraReservasi')) {

    function showDropdownCaraReservasi($attribute = 'name="caraReservasi" id="inputCaraReservasi"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reservasi_model');
        $list_carareservasi = $ci->reservasi_model->getCaraReservasi();

        echo '<select ' . $attribute . '>';
        foreach ($list_carareservasi->result() as $row) {
            echo '<option value="' . $row->rcr_kode . '">' . $row->rcr_nama . '</option>';
        }
        echo '</select>';
    }
}

//COMBO BAGIAN/SMF
//if (!function_exists('showDropdownSmf')) {
//
//    function showDropdownSmf($string='', $attribute ='') {
//        $ci = & get_instance();
//        $ci->load->model('registrasi/reg_rawat_inap_model');
//        $list_title = $ci->reg_rawat_inap_model->getAllSmf();
//
//        echo '<select name="smf' . $string . '" id="inputSmf' . $string . '" '.$attribute.'>';
//        echo '<option value="">...</option>';
//        foreach ($list_title->result() as $row) {
//            echo '<option value="' . $row->MSMF_KODE . '">' . $row->MSMF_NAMA . '</option>';
//        }
//        echo '</select>';
//    }
//
//}
//COMBO JENIS PELAYANAN
if (!function_exists('showDropdownTujuanPoliklinik')) {

    function showDropdownTujuanPoliklinik($attribute = 'name="tujuanpoliklinik" id="inputTujuanPoliklinik"', $selected = '') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_tujuanpoliklinik = $ci->reg_rawat_jalan_model->getAllTujuanPoliklinik();

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_tujuanpoliklinik->result() as $row) {
            if (!empty($selected) && $row->mins_kode == $selected) {
                $selected_value = "selected";
            } else {
                $selected_value = "";
            }
            echo '<option value="' . $row->mins_kode . '" ' . $selected_value . '>' . $row->mins_nama . '</option>';
        }
        echo '</select>';
    }

}

//COMBO POLIKLINIK

if (!function_exists('showDropdownSubpoliklinik')) {

    function showDropdownSubPoliklinik($attribute = 'name="subpoliklinik" id="inputSubpoliklinik"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_subpoliklinik = $ci->reg_rawat_jalan_model->getSubpoliklinikByPoliklinik('');

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_subpoliklinik->result() as $row) {
            if (!empty($row->mins_nama)) {
                echo '<option value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
            }
        }
        echo '</select>';
    }

}

//COMBO JENIS CARA BAYAR
if (!function_exists('showDropdownJeniscarabayar')) {

    function showDropdownJeniscarabayar() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_jeniscarabayar = $ci->reg_rawat_jalan_model->getAllJeniscarabayar();

        echo '<select name="jeniscarabayar" id="inputJeniscarabayar">';
        echo '<option value="">...</option>';
        foreach ($list_jeniscarabayar->result() as $row) {
            echo '<option value="' . $row->rcb_kode . '">' . $row->rcb_nama . '</option>';
        }
        echo '</select>';
    }

}
//combo suku
if (!function_exists('showDropdownReferensiSuku')) {

    function showDropdownReferensiSuku($attribut = 'name="suku" id="inputSuku"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_suku = $ci->reg_rawat_inap_model->getAllSuku();

        echo '<select ' . $attribut . '>';
        echo '<option value="">...</option>';
        foreach ($list_suku->result() as $row) {
            echo '<option value="' . $row->rsuku_kode . '">' . $row->rsuku_nama . '</option>';
        }
        echo '</select>';
    }

}

//combo bahasa
if (!function_exists('showDropdownBahasa')) {

    function showDropdownBahasa($attribut = 'name="bahasa" id="inputBahasa"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_bahasa = $ci->reg_rawat_inap_model->getAllBahasa();
        echo '<select ' . $attribut . '>';
        echo '<option value="">...</option>';
        foreach ($list_bahasa->result() as $row) {
            echo '<option value="' . $row->rbhs_kode . '">' . $row->rbhs_nama . '</option>';
        }
        echo '</select>';
    }

}
//hubungan peserta
if (!function_exists('showDropdownHubPeserta')) {

    // $unitInstalasi --> dua digit:: IRJ: 01 |
    function showDropdownHubPeserta($attribut = 'name="hubPeserta" id="inputHubPeserta"', $unitInstalasi = '') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_title = $ci->reg_rawat_jalan_model->getAllHubPeserta($unitInstalasi);
        echo '<select ' . $attribut . '>';
        echo '<option value="">...</option>';
        foreach ($list_title->result() as $row) {
            echo '<option value="' . $row->rhpst_kode . '">' . $row->rhpst_nama . '</option>';
        }
        echo '</select>';
    }

}
//hubungan keluarga
if (!function_exists('showDropdownHubKeluarga')) {

    function showDropdownHubKeluarga($attribut = 'name="hubKeluarga" id="inputHubKeluarga"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_title = $ci->reg_rawat_inap_model->getAllHubKeluarga();
        echo '<select ' . $attribut . '>';
        echo '<option value="">...</option>';
        foreach ($list_title->result() as $row) {
            echo '<option value="' . $row->rhk_kode . '">' . $row->rhk_nama . '</option>';
        }
        echo '</select>';
    }

}
//jenis pegawai
if (!function_exists('showDropdownJenisPegawai')) {

    function showDropdownJenisPegawai($attribut = 'name="jenispegawai" id="inputJenisPegawai" ') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_jenispegawai = $ci->reg_rawat_inap_model->getAllJenisPegawai();
        echo '<select ' . $attribut . '>';
        echo '<option value="">...</option>';
        foreach ($list_jenispegawai->result() as $row) {
            echo '<option value="' . $row->rjpg_kode . '">' . $row->rjpg_nama . '</option>';
        }
        echo '</select>';
    }

}
//golongan pegawai fasilitas
if (!function_exists('showDropdownGolonganPegawai')) {

    // $unitInstalasi --> dua digit:: IRJ: 01 |
    function showDropdownGolonganPegawai($attribut = 'name="golonganpegawai" id="inputGolonganPegawai"', $unitInstalasi = '') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_golonganpegawai = $ci->reg_rawat_jalan_model->getAllGolonganPegawai($unitInstalasi);
        echo '<select ' . $attribut . '>';
        echo '<option value="">...</option>';
        foreach ($list_golonganpegawai->result() as $row) {
            echo '<option value="' . $row->rgpg_kode . '">' . $row->rgpg_nama . '</option>';
        }
        echo '</select>';
    }

}

//AKSI CARA BAYAR (TAB JAMINAN) | root / level 1
if (!function_exists('showDropdownCaraBayarJaminan')) {

    function showDropdownCaraBayarJaminan($attribute = 'name="caraBayarJaminan" id="inputCaraBayarJaminan" style="width: 45%;"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_jeniscarabayar = $ci->reg_rawat_jalan_model->getAllJeniscarabayarJaminan();

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_jeniscarabayar->result() as $row) {
            echo '<option value="' . $row->rcb_kode . '">' . $row->rcb_nama . '</option>';
        }
        echo '</select>';
    }

}

// CARA BAYAR DEFAULT ENTRI
if (!function_exists('showDropdownCaraBayarJaminanDefault')) {

    function showDropdownCaraBayarJaminanDefault($attribute = 'name="caraBayarJaminanDefault" id="inputCaraBayarJaminanDefault"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_jeniscarabayar = $ci->reg_rawat_jalan_model->getAllJeniscarabayarJaminan();

        echo '<select ' . $attribute . '>';
        echo '<option value="'.getKonstantaString('kode_cara_bayar_umum').'">Umum</option>';
        foreach ($list_jeniscarabayar->result() as $row) {
            echo '<option value="' . $row->rcb_kode . '">' . $row->rcb_nama . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownPaketJaminan')) {

    function showDropdownPaketJaminan($attribute = 'name="paketjaminan" id="inputPaketJaminan"') {
        echo '<select ' . $attribute . ' >';
        echo '<option value="">...</option>';
        echo '</select>';
    }

}

// AKSI STATUS PESERTA
if (!function_exists('showDropdownStatusPeserta')) {

    function showDropdownStatusPeserta($attributes = 'name="statuspeserta" id="inputStatusPeserta"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_statuspeserta = $ci->reg_rawat_jalan_model->getAllStatusPeserta();
        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';
        foreach ($list_statuspeserta->result() as $row) {
            echo '<option value="' . $row->rhpst_kode . '" class="' . $row->rhpst_kode_bpjs . '">' . $row->rhpst_nama . '</option>';
        }
        echo '</select>';
    }

}

// AKSI GOLONGAN PESERTA
if (!function_exists('showDropdownGolonganPeserta')) {

    // $unitInstalasi --> dua digit:: IRJ: 01 |
    function showDropdownGolonganPeserta($unitInstalasi = '', $attributes = 'name="golonganpeserta" id="inputGolonganPeserta"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_golonganpeserta = $ci->reg_rawat_jalan_model->getAllGolonganPeserta($unitInstalasi);
        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';
        foreach ($list_golonganpeserta->result() as $row) {
            echo '<option value="' . $row->rgp_kode . '">' . $row->rgp_nama . '</option>';
        }
        echo '</select>';
    }

}

//AKSI JENIS CARA BAYAR (TAB FASILITAS)
if (!function_exists('showDropdownJeniscarabayarFasilitas')) {

    function showDropdownJeniscarabayarFasilitas($attribut = 'name="jeniscarabayarfasilitas" id="inputJeniscarabayarFasilitas"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_jeniscarabayarfasilitas = $ci->reg_rawat_jalan_model->getAllJeniscarabayarFasilitas();
        echo '<select ' . $attribut . '  >';
        foreach ($list_jeniscarabayarfasilitas->result() as $row) {
            echo '<option value="' . $row->rcb_kode . '">' . $row->rcb_nama . '</option>';
        }
        echo '</select>';
    }

}

//VIEW PEGAWAI PANGKAT (DOKTER)
if (!function_exists('showDropdownDokter')) {

    function showDropdownDokter($attribute = 'name="dokter" id="inputDokter"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list = $ci->reg_rawat_jalan_model->getDokter();
        $gelarDepan = '';
        $gelarBelakang = '';
        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list->result() as $row) {
            if (!empty($row->mpg_gelar_depan)) {
                $gelarDepan = $row->mpg_gelar_depan . '. ';
            }
            if (!empty($row->mpg_gelar_belakang)) {
                $gelarBelakang = ', ' . $row->mpg_gelar_belakang;
            }
            echo '<option value="' . $row->mpg_kode . '">' . $gelarDepan . $row->mpg_nama . $gelarBelakang . '</option>';
        }
        echo '</select>';
    }
}

//VIEW PEGAWAI PANGKAT (DOKTER)
if (!function_exists('showDropdownDokterUGD')) {

    function showDropdownDokterUGD($attribute = 'name="dokter" id="inputDokter"', $instalasi = '03') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_ugd_model');
        $list = $ci->reg_ugd_model->getDokterUGD($instalasi);
        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list as $row) {
            $gelarDepan = '';
            $gelarBelakang = '';
            if (!empty($row->mpg_gelar_depan)) {
                $gelarDepan = $row->mpg_gelar_depan . ' ';
            }
            if (!empty($row->mpg_gelar_belakang)) {
                $gelarBelakang = ', ' . $row->mpg_gelar_belakang;
            }
            echo '<option value="' . $row->mpg_kode . '" data-status-sip="'.$row->status_sip.'">' . $row->mpg_nama . (!empty($gelarDepan) ? ', ' . $gelarDepan : '') . (!empty($gelarBelakang) ? ', ' . $gelarBelakang : '') . '</option>';
        }
        echo '</select>';
    }

}

//AKSI PENYEBAB MASUK UGD
if (!function_exists('showDropdownPenyebabMasuk')) {

    function showDropdownPenyebabMasuk($type, $attribute = '') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_ugd_model');
        $list_penyebabsakit = $ci->reg_ugd_model->getAllPenyebabSakit();
        if (!empty($attribute)) {
            echo '<select ' . $attribute . '>';
        } else {
            echo '<select name="penyebabsakit' . $type . '" id="inputPenyebabSakit' . $type . '" required>';
        }
        echo '<option value="">...</option>';
        foreach ($list_penyebabsakit->result() as $row) {
            echo '<option value="' . $row->rps_kode . '">' . $row->rps_nama . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownCaraMasuk')) {

    function showDropdownCaraMasuk($attribute = 'id="inputCaraMasuk" name="caraMasuk"',$params = array()) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_caramasuk = $ci->reg_rawat_jalan_model->getAllCaraMasuk($params);
        echo '<select ' . $attribute . ' required>';
        foreach ($list_caramasuk->result() as $row) {
            $selected = '';
            if (isset($row->mkpas_is_default) && $row->mkpas_is_default == '1') {
                $selected = 'selected="selected"';
            }

            echo '<option data-isirujukan="' . $row->mkpas_isi_rujukan . '" value="' . $row->rcm_kode . '"' . $selected . '>' . $row->rcm_nama . '</option>';
        }
        echo '</select>';
    }
}

if (!function_exists('showDropdownSubPelayanan')) {

    function showDropdownSubPelayanan($attributes = 'id="inputSubPelayanan" name="subpelayanan"', $selectedValue = '', $exclude = array('-')) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_subpoliklinik = $ci->reg_rawat_inap_model->getSubPelayananByParent($exclude);
        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';
        foreach ($list_subpoliklinik->result() as $row) {
            $selected = '';
            if (!empty($row->mins_nama)) {
                if ($selectedValue == $row->mins_kode) {
                    $selected = 'selected';
                }
                echo '<option ' . $selected . ' class="' . $row->is_titip . ' ' . $row->is_fast_track . '" value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownJeniscarabayarIrna')) {

    function showDropdownJeniscarabayarIrna($str) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_jeniscarabayar = $ci->reg_rawat_inap_model->getAllJeniscarabayarJaminan();
        echo '<select name="jeniscarabayar[]"id="inputJeniscarabayar_' . $str . '" onchange="dynamicJeniscarabayar(this.id)" style="width: 45%;">';
        echo '<option value="">...</option>';
        foreach ($list_jeniscarabayar->result() as $row) {
            echo '<option value="' . $row->rcb_kode . '">' . $row->rcb_nama . '</option>';
        }
        echo '</select>';
    }

}
if (!function_exists('showDropdownStatusPesertaIrna')) {

    function showDropdownStatusPesertaIrna($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_statuspeserta = $ci->reg_rawat_inap_model->getAllStatusPeserta();
        echo '<select name="statuspeserta[]" id="inputStatusPeserta_' . $type . '" required="" >';
        echo '<option value="">...</option>';
        foreach ($list_statuspeserta->result() as $row) {
            echo '<option value="' . $row->rhpst_kode . '">' . $row->rhpst_nama . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownGolonganPesertaIrna')) {

    function showDropdownGolonganPesertaIrna($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_golonganpeserta = $ci->reg_rawat_inap_model->getAllGolonganPeserta();
        echo '<select name="golonganpeserta[]" id="inputGolonganPeserta_' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list_golonganpeserta->result() as $row) {
            echo '<option value="' . $row->rgp_kode . '">' . $row->rgp_nama . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownKelasKamar')) {

    function showDropdownKelasKamar($attribute = 'name="kelas" id="inputKelas" style="width:100px;"', $params = array()) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_title = $ci->reg_rawat_inap_model->getAllKelas($params);
        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_title->result() as $row) {
            $class = ($row->rkls_is_allow_titip == 1) ? 'class="allow-titip"' : 'class="not-allow-titip"';
            echo '<option value="' . $row->rkls_kode . '" '. $class .'>' . $row->rkls_nama . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropDownRuangRawat')) {

    function showDropDownRuangRawat() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list = $ci->reg_rawat_inap_model->getAllRuangRawat();
        echo '<option value="">...</option>';
        foreach ($list->result() as $row) {
            echo '<option value="' . $row->msr_kode . '">' . $row->msr_nama . '</option>';
        }
    }

}

if (!function_exists('showDropDownRefCaraByar')) {

    function showDropDownRefCaraByar() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list = $ci->reg_rawat_inap_model->getCaraBayar();
        foreach ($list->result() as $row) {
            echo '<option value="' . $row->rcb_kode . '">' . $row->rcb_nama . '</option>';
        }
    }

}


if (!function_exists('showDropDownRefCaraByar1')) {

    function showDropDownRefCaraByar1() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list = $ci->reg_rawat_inap_model->getCaraBayar1();
        foreach ($list->result() as $row) {
            echo '<option value="' . $row->rcb_kode . '">' . $row->rcb_nama . '</option>';
        }
    }

}


//AKSI SUB POLIKLINIK RAWAT JALAN
if (!function_exists('showDropdownJenisPelayananRawatJalan')) {

    function showDropdownJenisPelayananRawatJalan($attribute = 'name="RawatJalan" id="inputRawatJalan"', $selectedValue = '') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_rawatjalan = $ci->reg_rawat_jalan_model->getAllRawatJalan();
        echo '<select ' . $attribute . '>';
        echo '<option value="">--Semua Poliklinik--</option>';
        foreach ($list_rawatjalan->result() as $row) {
            $selected = '';
            if ($selectedValue == $row->mins_kode) {
                $selected = 'selected';
            }
            echo '<option ' . $selected . ' value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
        }
        echo '</select>';
    }

}

//AKSI JENIS CARA BAYAR UMUM (ALL)
if (!function_exists('showDropdownJenisCaraBayarUmum')) {

    function showDropdownJenisCaraBayarUmum($attribute = 'name="JenisCaraBayarUmum" id="inputJenisCaraBayarUmum"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_JenisCaraBayarUmum = $ci->reg_rawat_jalan_model->getAllJenisCaraBayarUmum();
        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_JenisCaraBayarUmum->result() as $row) {
            echo '<option value="' . $row->rcb_kode . '">' . $row->rcb_nama . '</option>';
        }
        echo '</select>';
    }

}

//COMBO DINAMSI POLIKLINIK BY JENIS BELAYANAN
if (!function_exists('showDropdownpoliklinikNotRequired')) {

    function showDropdownPoliklinikNotRequired($str) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_subpoliklinik = $ci->reg_rawat_jalan_model->getPoliklinikByJenisPelayananReport('');

        echo '<select name="poliklinik' . $str . '" id="inputPoliklinik' . $str . '">';
        echo '<option value="">...</option>';
        foreach ($list_subpoliklinik->result() as $row) {
            if (!empty($row->mins_nama)) {
                echo '<option value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownpoliklinik')) {

    function showDropdownPoliklinik($idJenisPelayanan = '', $attribute = 'name="poliklinik" id="inputPoliklinik"', $selected = '') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');

        $string = $ci->session->userdata('group_unit');

        $arr = explode('#', $string);

        for ($i = 0; $i < count($arr); $i++) {
            $kodeKlinik[$i] = substr($arr[$i], 0, 4);
        }

        $groupUnit = array_unique($kodeKlinik);
        $list_subpoliklinik = $ci->reg_rawat_jalan_model->getPoliklinikByJenisPelayanan($idJenisPelayanan, $groupUnit);

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_subpoliklinik->result() as $row) {
            $attr = '';
            if (!empty($row->mins_nama)) {
                if (!empty($selected) && $selected == $row->mins_kode) {
                    $attr = 'selected="selected"';
                }
                echo '<option value="' . $row->mins_kode . '" '. $attr .'>' . $row->mins_nama . '</option>';
            }
        }
        echo '</select>';
    }

}

//AKSI PEMERIKSAAN
if (!function_exists('showDropdownPemeriksaan')) {

    function showDropdownPemeriksaan($attribute = 'name="pemeriksaan" id="inputPemeriksaan"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_pemeriksaan = $ci->reg_rawat_jalan_model->getAllPemeriksaan();

        echo '<select ' . $attribute . '>';
        foreach ($list_pemeriksaan->result() as $row) {
            echo '<option value="' . $row->mppr_id . '">' . $row->mppr_nama . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownSmfDmy')) {

    function showDropdownSmfDmy($attribute = 'name="smf" id="inputSmf"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_smf = $ci->reg_rawat_jalan_model->getSmfDmy();
        echo '<select ' . $attribute . '>';
        foreach ($list_smf->result() as $row) {
            echo '<option value="' . $row->mpg_kode . '" title="' . $row->mst_smf_msmf_kode . '">' . $row->mpg_nama . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropDownRefCaraKeluar')) {

    function showDropDownRefCaraKeluar() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list = $ci->reg_rawat_inap_model->getCaraKeluar();
        echo '<option value="">...</option>';
        foreach ($list as $row) {
            echo '<option data-status-rujukan="'.$row->rck_status_rujukan.'" value="' . $row->rck_kode . '">' . $row->rck_nama . '</option>';
        }
    }

}

if (!function_exists('showDropDownRefKeadaanKeluar')) {

    function showDropDownRefKeadaanKeluar() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list = $ci->reg_rawat_inap_model->getKeadaanKeluar();
        echo '<option>...</option>';
        foreach ($list->result() as $row) {
            echo '<option value="' . $row->rkk_kode . '">' . $row->rkk_nama . '</option>';
        }
    }

}

//COMBO MENAMPILKAN DAFTAR IRNA
if (!function_exists('showDropdownIrna')) {

    function showDropdownIrna() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_irna = $ci->reg_rawat_jalan_model->getAllIrna();

        echo '<select name="irna" id="inputIrna">';
        echo '<option value="">...</option>';
        foreach ($list_irna->result() as $row) {
            if (!empty($row->mins_nama)) {
                echo '<option value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('getKelasPelayananByCaraBayar')) {

    function getKelasPelayananByCaraBayar($instalasi = '', $caraBayar = '', $jnsCaraBayar = '', $paketJaminan = '') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');

        $qry = $ci->reg_rawat_jalan_model->getKelasTarifWithText($instalasi, $caraBayar, $jnsCaraBayar, $paketJaminan);
        $kelasTarif = NULL;
        //$kelasTarifText = '';

        if ($qry !== FALSE) {
            $row = $qry->row();
            $kelasTarif = $row->rkls_kode;
            // $kelasTarifText = $row->RKLS_NAMA;
        }
        /* $data = array(
          'kelasTarif' => $kelasTarif,
          'kelasTarifText' => $kelasTarifText
          ); */
        return $kelasTarif;
    }

}

if (!function_exists('showDropdownKelasTarif')) {

    function showDropdownKelasTarif($attribute = 'name="selectKelasTarif" id="selectKelasTarif"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');


        $kelasTarif = $ci->reg_rawat_jalan_model->getAllKelasTarif();

        echo '<select ' . $attribute . '>';

        if ($kelasTarif->num_rows() > 0) {
            foreach ($kelasTarif->result() as $row) {
                echo '<option value="' . $row->rkls_kode . '">' . $row->rkls_nama . '</option>';
            }
        } else {
            echo '<option value=""> -- Data Kosong -- </option>';
        }
        echo '</select>';
    }

}

/*
 * mengembalikan dropdown kantor polisi
 */
if (!function_exists('showDropdownKantorPolisi')) {

    function showDropdownKantorPolisi($attribut = 'name="kantorPolisi" id="inputKantorPolisi"') {
        $ci = & get_instance();
        $ci->load->model('forensik/reg_forensik_model');
        $dataKantorPolisi = $ci->reg_forensik_model->dataKantorPolisi();
        echo '<select ' . $attribut . '>';
        echo '<option value="">...</option>';
        if ($dataKantorPolisi != NULL) {
            foreach ($dataKantorPolisi as $row) {
                echo '<option value="' . $row->mkpol_kode . '">' . $row->mkpol_nama . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownInstalasiDivisi')) {

    function showDropdownInstalasiDivisi($attribute = 'name="divisi" id="inputInstalasiDivisi"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $dataSubPoli = $ci->reg_rawat_jalan_model->getListInstalasiDivisi();
        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        if ($dataSubPoli != NULL) {
            foreach ($dataSubPoli as $row) {
                echo '<option value="' . $row->kode . '" data-kode-poliklinik="' . $row->kode_poliklinik . '" data-kode-divisi-jkn="' . $row->kode_divisi_jkn . '" data-kode-parent-poliklinik="' . $row->kode_parent_poliklinik . '" data-max-reg-reservasi="' . $row->max_reg_reservasi . '">' . $row->text . '</option>';
            }
        }
        echo '</select>';
    }

}

/*
 * menampilkan dropdown semua subpoliklinik (level 3)
 */
if (!function_exists('showDropdownAllSubPoliklinik')) {

    function showDropdownAllSubPoliklinik($attribute = 'name="subPoliklinikAll" id="subPoliklinikAll"') {
        $ci = & get_instance();
        $ci->load->model('forensik/reg_forensik_model');
        $dataSubPoli = $ci->reg_forensik_model->dataAllSubPoliklinik();

        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        if ($dataSubPoli != NULL) {
            foreach ($dataSubPoli as $row) {
                echo '<option value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownPoliIRD')) {

    function showDropdownPoliIRD($attribute = 'name="poliklinik" id="inputPoliklinik"',$child_class = '') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_ugd_model');

        $string = $ci->session->userdata('group_unit');
        $default = $ci->session->userdata('defaultSubJenisPelayanan');

        $groupUnit = explode('#', $string);

        $idJenisPelayanan = '03';
        $list_subpoliklinik = $ci->reg_ugd_model->getAllPoliIRD($idJenisPelayanan, $groupUnit);
        echo '<select ' . $attribute . '>';
        echo '<option value="">...</option>';
        foreach ($list_subpoliklinik->result() as $row) {
            if (!empty($row->mins_nama)) {
                $selected = ($row->mins_kode == $default) ? 'selected="selected"' : '';
                echo '<option value="' . $row->mins_kode . '" ' . $selected . ' class="' . $child_class . $row->mins_parent . '">' . $row->mins_nama . '</option>';
            }
        }
        echo '</select>';
    }

}