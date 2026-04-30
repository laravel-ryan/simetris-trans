<?php

if (!function_exists('showDropdownReferensiPekerjaan')) {

    function showDropdownReferensiPekerjaan($tipe) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_pekerjaan = $ci->reg_rawat_inap_model->getAllPekerjaan();

        echo '<select name="pekerjaan' . $tipe . '" id="inputPekerjaan' . $tipe . '">';
        echo '<option value="">...</option>';
        foreach ($list_pekerjaan->result() as $row) {
            echo '<option value="' . $row->RPK_KODE . '">' . $row->RPK_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownPendidikan')) {

    function showDropdownPendidikan($tipe) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_pendidikan = $ci->reg_rawat_inap_model->getAllPendidikan();

        echo '<select name="pendidikan' . $tipe . '" id="inputPendidikan' . $tipe . '">';
        echo '<option value="">...</option>';
        foreach ($list_pendidikan->result() as $row) {
            echo '<option value="' . $row->RPE_KODE . '">' . $row->RPE_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownStatusPerkawinan')) {

    function showDropdownStatusPerkawinan() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_statusperkawinan = $ci->reg_rawat_jalan_model->getAllStatusPerkawinan();

        echo '<select name="statusperkawinan" id="inputStatusperkawinan" class="input-small" required>';
        echo '<option value="">...</option>';
        foreach ($list_statusperkawinan->result() as $row) {
            echo '<option value="' . $row->RMA_KODE . '">' . $row->RMA_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownAgama')) {

    function showDropdownAgama() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_agama = $ci->reg_rawat_jalan_model->getAllAgama();

        echo '<select name="agama" id="inputAgama" class="input-small" required>';
        echo '<option value="">...</option>';
        foreach ($list_agama->result() as $row) {
            echo '<option value="' . $row->RAG_KODE . '">' . $row->RAG_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownGolongandarah')) {

    function showDropdownGolongandarah() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_golongandarah = $ci->reg_rawat_jalan_model->getAllGolongandarah();

        echo '<select name="golongandarah" id="inputGolongandarah" class="input-small" required>';
        foreach ($list_golongandarah->result() as $row) {
            echo '<option value="' . $row->RGD_KODE . '">' . $row->RGD_NAMA . '</option>';
        }
        echo '</select>';
    }

}


//AKSI JENIS CARA BAYAR UMUM (ALL)
if (!function_exists('showDropdownJenisCaraBayarUmum')) {

    function showDropdownJenisCaraBayarUmum($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_JenisCaraBayarUmum = $ci->reg_rawat_jalan_model->getAllJenisCaraBayarUmum();
        echo '<select name="JenisCaraBayarUmum' . $type . '" id="InputJenisCaraBayarUmum' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list_JenisCaraBayarUmum->result() as $row) {
            echo '<option value="' . $row->RCB_KODE . '">' . $row->RCB_NAMA . '</option>';
        }
        echo '</select>';
    }

}

//AKSI CARA BAYAR (TAB JAMINAN) | root / level 1
if (!function_exists('showDropdownCaraBayarJaminan')) {

    function showDropdownCaraBayarJaminan() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_jeniscarabayar = $ci->reg_rawat_jalan_model->getAllJeniscarabayarJaminan();

        echo '<select name="caraBayarJaminan" id="inputCaraBayarJaminan" style="width: 45%;">'; 
        echo '<option value="">...</option>';
        foreach ($list_jeniscarabayar->result() as $row) {
            echo '<option value="' . $row->RCB_KODE . '">' . $row->RCB_NAMA . '</option>';
        }
        echo '</select>';
    }

}

//AKSI JENIS CARA BAYAR (TAB FASILITAS)
if (!function_exists('showDropdownJeniscarabayarFasilitas')) {

    function showDropdownJeniscarabayarFasilitas() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_jeniscarabayarfasilitas = $ci->reg_rawat_jalan_model->getAllJeniscarabayarFasilitas();
        echo '<select name="jeniscarabayarfasilitas" id="inputJeniscarabayarFasilitas">';
        foreach ($list_jeniscarabayarfasilitas->result() as $row) {
            echo '<option value="' . $row->RCB_KODE . '">' . $row->RCB_NAMA . '</option>';
        }
        echo '</select>';
    }

}


if (!function_exists('showDropdownBahasa')) {

    function showDropdownBahasa() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_bahasa = $ci->reg_rawat_jalan_model->getAllBahasa();

        echo '<select name="bahasa" id="inputBahasa">';
        echo '<option value="">...</option>';
        foreach ($list_bahasa->result() as $row) {
            echo '<option value="' . $row->RBHS_KODE . '">' . $row->RBHS_NAMA . '</option>';
        }
        echo '</select>';
    }

}


if (!function_exists('showDropdownReferensiNegara')) {

    function showDropdownReferensiNegara() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_negara = $ci->reg_rawat_jalan_model->getAllNegara();

        echo '<select name="negara" id="inputNegara" required>';
        echo '<option value="">...</option>';
        foreach ($list_negara->result() as $row) {
            echo '<option value="' . $row->RNE_KODE . '">' . $row->RNE_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownReferensiPropinsi')) {

    function showDropdownReferensiPropinsi($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_propinsi = $ci->reg_rawat_jalan_model->getAllPropinsi();
        echo '<select name="propinsi' . $type . '" id="inputPropinsi' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list_propinsi->result() as $row) {
            echo '<option value="' . $row->RPR_KODE . '">' . $row->RPR_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownReferensiKabupaten')) {

    function showDropdownReferensiKabupaten($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_kab = $ci->reg_rawat_jalan_model->getKabupatenByPropinsi('');
        echo '<select name="kabupaten' . $type . '" id="inputKabupaten' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list_kab->result() as $row) {
            if (!empty($row->RKO_NAMA)) {
                echo '<option value="' . $row->RKO_KODE . '">' . $row->RKO_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownReferensiKecamatan')) {

    function showDropdownReferensiKecamatan($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_kec = $ci->reg_rawat_jalan_model->getKelurahanByKecamatan('');
        echo '<select name="kecamatan' . $type . '" id="inputKecamatan' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list_kec->result() as $row) {
            if (!empty($row->RKC_NAMA)) {
                echo '<option value="' . $row->RKC_KODE . '">' . $row->RKC_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownReferensiKelurahan')) {

    function showDropdownReferensiKelurahan($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_kec = $ci->reg_rawat_jalan_model->getKecamatanByKabupaten('');
        echo '<select name="kelurahan' . $type . '" id="inputKelurahan' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list_kec->result() as $row) {
            if (!empty($row->RKL_NAMA)) {
                echo '<option value="' . $row->RKL_KODE . '">' . $row->RKL_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownReferensiSuku')) {

    function showDropdownReferensiSuku() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_suku = $ci->reg_rawat_jalan_model->getAllSuku();

        echo '<select name="suku" id="inputSuku">';
        echo '<option value="">...</option>';
        foreach ($list_suku->result() as $row) {
            echo '<option value="' . $row->RSUKU_KODE . '">' . $row->RSUKU_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownProsedurMasuk')) {

    function showDropdownProsedurMasuk() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_prosedurmasuk = $ci->reg_rawat_jalan_model->getAllProsedurMasuk();

        echo '<select name="prosedurmasuk" id="inputProsedurMasuk" required>';
        echo '<option value="">...</option>';
        foreach ($list_prosedurmasuk->result() as $row) {
            echo '<option value="' . $row->RPM_KODE . '">' . $row->RPM_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownCaraMasuk')) {

    function showDropdownCaraMasuk() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_caramasuk = $ci->reg_rawat_jalan_model->getAllCaraMasuk();

        echo '<select name="caramasuk" id="inputCaraMasuk" required>';
        echo '<option value="">...</option>';
        foreach ($list_caramasuk->result() as $row) {
            echo '<option value="' . $row->RCM_KODE . '">' . $row->RCM_NAMA . '</option>';
        }
        echo '</select>';
    }

}

//AKSI KHUSUS REG RAWAT JALAN
if (!function_exists('showDropdownTujuanPoliklinik')) {

    function showDropdownTujuanPoliklinik($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_tujuanpoliklinik = $ci->reg_rawat_jalan_model->getAllTujuanPoliklinik();
        echo '<select name="tujuanpoliklinik' . $type . '" id="inputTujuanPoliklinik' . $type . '">';
        foreach ($list_tujuanpoliklinik->result() as $row) {
            if (($row->MINS_KODE = '01') AND ($row->MINS_PARENT = '0')) {
                echo '<option value="' . $row->MINS_KODE . '" selected>' . $row->MINS_NAMA . '</option>';
            } else {
                echo '<option value="' . $row->MINS_KODE . '" >' . $row->MINS_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

//-------------------------------------------------------------------------------------------------------------------------------------
//AKSI SUB POLIKLINIK RAWAT JALAN
if (!function_exists('showDropdownJenisPelayananRawatJalan')) {

    function showDropdownJenisPelayananRawatJalan($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_rawatjalan = $ci->reg_rawat_jalan_model->getAllRawatJalan();
        echo '<select name="RawatJalan' . $type . '" id="inputRawatJalan' . $type . '">';
        echo '<option value="">--Semua Poliklinik--</option>';
        foreach ($list_rawatjalan->result() as $row) {
            echo '<option value="' . $row->MINS_KODE . '" selected>' . $row->MINS_NAMA . '</option>';
        }
        echo '</select>';
    }

}

//COMBO DINAMSI POLIKLINIK BY JENIS BELAYANAN
if (!function_exists('showDropdownpoliklinik')) {

    function showDropdownPoliklinik($str) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_subpoliklinik = $ci->reg_rawat_jalan_model->getPoliklinikByJenisPelayanan();

        echo '<select name="poliklinik' . $str . '" id="inputPoliklinik' . $str . '" required>';
        echo '<option value="">...</option>';
        foreach ($list_subpoliklinik->result() as $row) {
            if (!empty($row->MINS_NAMA)) {
                echo '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

//AKSI DINAMIS SUB POLIKLINIK BY POLIKLINIK
if (!function_exists('showDropdownSubPoliklinik')) {

    function showDropdownSubPoliklinik($str) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_subpoliklinik = $ci->reg_rawat_jalan_model->getSubPoliklinikByPoliklinik('');

        echo '<select name="subpoliklinik' . $str . '" id="inputSubPoliklinik' . $str . '" required>';
        foreach ($list_subpoliklinik->result() as $row) {
            if (!empty($row->MINS_NAMA)) {
                echo '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownTitle')) {

    function showDropdownTitle() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_title = $ci->reg_rawat_jalan_model->getAllTitle();

        echo '<select name="title" id="inputTitle" style="width: 55px;" data-placement="top">';
        echo '<option value="">...</option>';
        foreach ($list_title->result() as $row) {
            echo '<option value="' . $row->RTTL_KODE . '">' . $row->RTTL_NAMA . '</option>';
        }
        echo '</select>';
    }

}


if (!function_exists('showDropdownJenisPelayanan')) {

    function showDropdownJenisPelayanan($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_jenispelayanan = $ci->reg_rawat_jalan_model->getAllJenisPelayanan();
        echo '<select name="jenispelayanan' . $type . '" id="inputJenisPelayanan' . $type . '">';
        foreach ($list_jenispelayanan->result() as $row) {
            echo '<option value="' . $row->MINS_KODE . '" selected>' . $row->MINS_NAMA . '</option>';
        }
        echo '</select>';
    }

}



if (!function_exists('showDropdownSmf')) {

    function showDropdownSmf($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_smf = $ci->reg_rawat_jalan_model->getAllSmf();
        echo '<select name="smf' . $type . '" id="inputSmf' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list_smf->result() as $row) {
            echo '<option value="' . $row->MSMF_KODE . '">' . $row->MSMF_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownSmfDmy')) {

    function showDropdownSmfDmy($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_smf = $ci->reg_rawat_jalan_model->getSmfDmy();
        echo '<select name="smf' . $type . '" id="inputSmf' . $type . '">';
        foreach ($list_smf->result() as $row) {
            echo '<option value="' . $row->MPG_KODE . '" title="' . $row->MST_SMF_MSMF_KODE . '">' . $row->MPG_NAMA . '</option>';
        }
        echo '</select>';
    }

}

//VIEW PEGAWAI PANGKAT (DOKTER)
if (!function_exists('showDropdownDokter')) {

    function showDropdownDokter($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list = $ci->reg_rawat_jalan_model->getDokter();
        $gelarDepan = '';
        $gelarBelakang = '';
        echo '<select name="dokter' . $type . '" id="inputDokter' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list->result() as $row) {
            if(!empty($row->MPG_GELAR_DEPAN)) {
                $gelarDepan = $row->MPG_GELAR_DEPAN.'. ';
            }
            if(!empty($row->MPG_GELAR_BELAKANG)) {
                $gelarBelakang = ', '.$row->MPG_GELAR_BELAKANG;
            }
            echo '<option value="' . $row->MPG_KODE . '">' .$gelarDepan. $row->MPG_NAMA .$gelarBelakang. '</option>';
        }
        echo '</select>';
    }

}

// AKSI STATUS PESERTA
if (!function_exists('showDropdownStatusPeserta')) {

    function showDropdownStatusPeserta($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_statuspeserta = $ci->reg_rawat_jalan_model->getAllStatusPeserta();
        echo '<select name="statuspeserta' . $type . '" id="inputStatusPeserta' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list_statuspeserta->result() as $row) {
            echo '<option value="' . $row->RHPST_KODE . '">' . $row->RHPST_NAMA . '</option>';
        }
        echo '</select>';
    }

}

// AKSI GOLONGAN PESERTA
if (!function_exists('showDropdownGolonganPeserta')) {

    function showDropdownGolonganPeserta($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_golonganpeserta = $ci->reg_rawat_jalan_model->getAllGolonganPeserta();
        echo '<select name="golonganpeserta' . $type . '" id="inputGolonganPeserta' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list_golonganpeserta->result() as $row) {
//			echo '<option value="'.$row->RGP_KODE.'">'.$row->RGP_NAMA.'</option>';
            echo '<option value="' . $row->RGP_KODE_ASKES . '">' . $row->RGP_NAMA . '</option>';
        }
        echo '</select>';
    }

}

//AKSI GOLONGAN PEGAWAI
if (!function_exists('showDropdownGolonganPegawai')) {

    function showDropdownGolonganPegawai($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_golonganpegawai = $ci->reg_rawat_jalan_model->getGolonganPegawaiLevel0();
        echo '<select name="golonganpegawai' . $type . '" id="inputGolonganPegawai' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list_golonganpegawai->result() as $row) {
            echo '<option value="' . $row->RGPG_KODE . '">' . $row->RGPG_NAMA . '</option>';
        }
        echo '</select>';
    }

}

//AKSI PEMERIKSAAN
if (!function_exists('showDropdownPemeriksaan')) {

    function showDropdownPemeriksaan() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_pemeriksaan = $ci->reg_rawat_jalan_model->getAllPemeriksaan();

        echo '<select name="pemeriksaan" id="inputPemeriksaan" required data-placement="top">';
        foreach ($list_pemeriksaan->result() as $row) {
            echo '<option value="' . $row->MPPR_ID . '">' . $row->MPPR_NAMA . '</option>';
        }
        echo '</select>';
    }

}

//AKSI HUBUNGAN PESERTA
if (!function_exists('showDropdownHubPeserta')) {

    function showDropdownHubPeserta($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_title = $ci->reg_rawat_jalan_model->getAllHubPeserta();
        echo '<select name="hubpeserta' . $type . '" id="inputHubPeserta' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list_title->result() as $row) {
            echo '<option value="' . $row->RHPST_KODE . '">' . $row->RHPST_NAMA . '</option>';
        }
        echo '</select>';
    }

}

//AKSI HUBUNGAN KELUARGA
if (!function_exists('showDropdownHubKeluarga')) {

    function showDropdownHubKeluarga($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_title = $ci->reg_rawat_jalan_model->getAllHubKeluarga();
        echo '<select name="hubkeluarga' . $type . '" id="inputHubKeluarga' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list_title->result() as $row) {
            echo '<option value="' . $row->RHK_KODE . '">' . $row->RHK_NAMA . '</option>';
        }
        echo '</select>';
    }

}

//AKSI PENYEBAB MASUK UGD
if (!function_exists('showDropdownPenyebabMasuk')) {

    function showDropdownPenyebabMasuk($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_penyebabsakit = $ci->reg_ugd_model->getAllPenyebabSakit();
        echo '<select name="penyebabsakit' . $type . '" id="inputPenyebabSakit' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list_penyebabsakit->result() as $row) {
            echo '<option value="' . $row->RPS_KODE . '">' . $row->RPS_NAMA . '</option>';
        }
        echo '</select>';
    }

}

//AKSI NAMA PEMERIKSAAN
if (!function_exists('showDropdownNamaPemeriksa')) {

    function showDropdownNamaPemeriksaan() {
        echo '<select nama="namapemeriksaan" id="inputNamaPemeriksaan" >';
        echo '<option value="">...</option>';
        echo '</select>';
    }

}

//AKSI JENIS PEGAWAI
if (!function_exists('showDropdownJenisPegawai')) {

    function showDropdownJenisPegawai($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_ugd_model');
        $list_jenispegawai = $ci->reg_ugd_model->getAllJenisPegawai();
        echo '<select name="jenispegawai' . $type . '" id="inputJenisPegawai' . $type . '">';
        echo '<option value="">...</option>';
        foreach ($list_jenispegawai->result() as $row) {
            echo '<option value="' . $row->RJPG_KODE . '">' . $row->RJPG_NAMA . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownPaketJaminan')) {

    function showDropdownPaketJaminan($attribute = 'name="paketjaminan" id="inputPaketJaminan"') {
        echo '<select '.$attribute.' >';
        echo '<option value="">...</option>';
        echo '</select>';
    }

}

// end of file