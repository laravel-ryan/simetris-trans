<?php

if (!function_exists('showDropdownReferensiPekerjaan')) {

    function showDropdownReferensiPekerjaan($tipe) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_pekerjaan = $ci->reg_rawat_inap_model->getAllPekerjaan();

        echo '<select name="pekerjaan' . $tipe . '" id="inputPekerjaan' . $tipe . '">';
        echo '<option value="">...</option>';
        //while ($row = oci_fetch_array($list_pekerjaan, OCI_RETURN_LOBS)) {
        foreach($list_pekerjaan->result_array() as $row){
            echo '<option value="' . $row['RPK_KODE'] . '">' . $row['RPK_NAMA'] . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownStatusPerkawinan')) {

    function showDropdownStatusPerkawinan() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_statusperkawinan = $ci->reg_rawat_inap_model->getAllStatusPerkawinan();

        echo '<select name="statusperkawinan" id="inputStatusperkawinan">';
        echo '<option value="">...</option>';
        //while ($row = oci_fetch_array($list_statusperkawinan, OCI_RETURN_LOBS)) {
        foreach($list_statusperkawinan->result_array() as $row){
            echo '<option value="' . $row['RMA_KODE'] . '">' . $row['RMA_NAMA'] . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownAgama')) {

    function showDropdownAgama() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_agama = $ci->reg_rawat_inap_model->getAllAgama();

        echo '<select name="agama" id="inputAgama">';
        echo '<option value="">...</option>';
        //while ($row = oci_fetch_array($list_agama, OCI_RETURN_LOBS)) {
        foreach($list_agama->result_array() as $row){
            echo '<option value="' . $row['RAG_KODE'] . '">' . $row['RAG_NAMA'] . '</option>';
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
        foreach ($list_pendidikan->result_array() as $row) {
        //while ($row = oci_fetch_array($list_pendidikan, OCI_RETURN_LOBS)) {
            echo '<option value="' . $row['RPE_KODE'] . '">' . $row['RPE_NAMA'] . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownJeniscarabayar')) {

    function showDropdownJeniscarabayar($str) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_jeniscarabayar = $ci->reg_rawat_inap_model->getAllJeniscarabayarJaminan();
        echo '<select name="jeniscarabayar' . $str . '[]"id="inputJeniscarabayar_' . $str . '" onchange="dynamicJeniscarabayar(this.id)" style="width: 45%;">';
        echo '<option value="">...</option>';
        while ($row = oci_fetch_array($list_jeniscarabayar, OCI_RETURN_LOBS)) {
            echo '<option value="' . $row['RCB_KODE'] . '">' . $row['RCB_NAMA'] . '</option>';
        }
        echo '</select>';
    }
}

//AKSI JENIS CARA BAYAR (TAB FASILITAS)
if (!function_exists('showDropdownJeniscarabayarFasilitas')) {

    function showDropdownJeniscarabayarFasilitas() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_jeniscarabayarfasilitas = $ci->reg_rawat_jalan_model->getAllJenisCaraBayarFasilitas();
        echo '<select name="jeniscarabayarFasilitas" id="inputJeniscarabayarFasilitas">';
        while ($row = oci_fetch_array($list_jeniscarabayarfasilitas, OCI_RETURN_LOBS)) {
            echo '<option value="' . $row['RCB_KODE'] . '">' . $row['RCB_NAMA'] . '</option>';
        }
        echo '</select>';
    }

}




if (!function_exists('showDropdownReferensiNegara')) {

    function showDropdownReferensiNegara() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_negara = $ci->reg_rawat_inap_model->getAllNegara();
        echo '<select name="negara" id="inputNegara">';
        echo '<option value="">...</option>';
        //while ($row = oci_fetch_array($list_negara, OCI_RETURN_LOBS)) {
        foreach($list_negara->result_array() as $row){
            echo '<option value="' . $row['RNE_KODE'] . '">' . $row['RNE_NAMA'] . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownReferensiPropinsi')) {

    function showDropdownReferensiPropinsi($tipe = "") {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_propinsi = $ci->reg_rawat_inap_model->getAllPropinsi();

        echo '<select name="propinsi' . $tipe . '" id="inputPropinsi' . $tipe . '">';
        echo '<option value="">...</option>';
        foreach ($list_propinsi->result_array() as $row) {
        //while ($row = oci_fetch_array($list_propinsi, OCI_RETURN_LOBS)) {
            echo '<option value="' . $row['RPR_KODE'] . '">' . $row['RPR_NAMA'] . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownReferensiKabupaten')) {

    function showDropdownReferensiKabupaten($tipe = "") {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_kab = $ci->reg_rawat_inap_model->getKabupatenByPropinsi('');
        echo '<select name="kabupaten' . $tipe . '" id="inputKabupaten' . $tipe . '">';
        echo '<option value="">...</option>';
        foreach ($list_kab->result() as $row){
            if (!empty($row->RKO_NAMA)) {
                echo '<option value="'.$row->RKO_KODE.'">'.$row->RKO_NAMA.'</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownReferensiKecamatan')) {

    function showDropdownReferensiKecamatan($tipe = "") {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        //$list_kec = $ci->reg_rawat_inap_model->getAllKecamatan();
        $list_kec = $ci->reg_rawat_inap_model->getKecamatanByKabupaten('');

        echo '<select name="kecamatan' . $tipe . '" id="inputKecamatan' . $tipe . '">';
        echo '<option value="">...</option>';
        foreach ($list_kec->result_array() as $row){
        //while ($row = oci_fetch_array($list_kec, OCI_RETURN_LOBS)) {
            if (!empty($row['RKC_NAMA'])) {
                echo '<option value="' . $row['RKC_KODE'] . '">' . $row['RKC_NAMA'] . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownReferensiKelurahan')) {

    function showDropdownReferensiKelurahan($tipe = "") {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        //$list_kec = $ci->reg_rawat_inap_model->getAllKelurahan();
        $list_kec = $ci->reg_rawat_inap_model->getKelurahanByKecamatan('');

        echo '<select name="kelurahan' . $tipe . '" id="inputKelurahan' . $tipe . '">';
        echo '<option value="">...</option>';
        //while ($row = oci_fetch_array($list_kec, OCI_RETURN_LOBS)) {
        foreach ($list_kec->result_array() as $row){
            if (!empty($row['RKL_NAMA'])) {
                echo '<option value="' . $row['RKL_KODE'] . '">' . $row['RKL_NAMA'] . '</option>';
            }
        }
        echo '</select>';
    }

}



if (!function_exists('showDropdownProsedurMasuk')) {

    function showDropdownProsedurMasuk() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_prosedurmasuk = $ci->reg_rawat_inap_model->getAllProsedurMasuk();

        echo '<select name="prosedurmasuk" id="inputProsedurMasuk">';
        echo '<option value="">...</option>';
        while ($row = oci_fetch_array($list_prosedurmasuk, OCI_RETURN_LOBS)) {
            echo '<option value="' . $row['RPM_KODE'] . '">' . $row['RPM_NAMA'] . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownCaraMasuk')) {

    function showDropdownCaraMasuk() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_caramasuk = $ci->reg_rawat_inap_model->getAllCaraMasuk();

        echo '<select name="caramasuk" id="inputCaraMasuk">';
        echo '<option value="">...</option>';
        while ($row = oci_fetch_array($list_caramasuk, OCI_RETURN_LOBS)) {
            echo '<option value="' . $row['RCM_KODE'] . '">' . $row['RCM_NAMA'] . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownSubpoliklinik')) {

    function showDropdownSubPoliklinik() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_subpoliklinik = $ci->reg_rawat_inap_model->getSubpoliklinikByPoliklinik('');

        echo '<select name="subpoliklinik" id="inputSubpoliklinik">';
        echo '<option value="">...</option>';
        while ($row = oci_fetch_array($list_subpoliklinik, OCI_RETURN_LOBS)) {
            if (!empty($row['MINS_NAMA'])) {
                echo '<option value="' . $row['MINS_KODE'] . '">' . $row['MINS_NAMA'] . '</option>';
            }
        }
        echo '</select>';
    }

}


if (!function_exists('showDropdownTitle')) {

    function showDropdownTitle() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_title = $ci->reg_rawat_inap_model->getAllTitle();

        echo '<select name="title" id="inputTitle" style="width: 55px;">';
        echo '<option value="">...</option>';
        //while ($row = oci_fetch_array($list_title, OCI_RETURN_LOBS)) {
        foreach($list_title->result_array() as $row){
            echo '<option value="' . $row['RTTL_KODE'] . '">' . $row['RTTL_NAMA'] . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownSmf')) {

    function showDropdownSmf($string) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_title = $ci->reg_rawat_inap_model->getAllSmf();

        echo '<select name="smf' . $string . '" id="inputSmf' . $string . '">';
        echo '<option value="">...</option>';
        while ($row = oci_fetch_array($list_title, OCI_RETURN_LOBS)) {
            echo '<option value="' . $row['MSMF_KODE'] . '">' . $row['MSMF_NAMA'] . '</option>';
        }
        echo '</select>';
    }

}


if (!function_exists('showDropdownKamar')) {

    function showDropdownKamar() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_title = $ci->reg_rawat_inap_model->getAllKamar();

        echo '<select name="kamar" id="inputKamar">';
        echo '<option value="">...</option>';
        while ($row = oci_fetch_array($list_title, OCI_RETURN_LOBS)) {
            echo '<option value="' . $row['MKRWT_KODE'] . '">' . $row['MKRWT_NAMA'] . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownKelasKamar')) {

    function showDropdownKelasKamar($attribute='name="kelas" id="inputKelas" class="input-small"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_title = $ci->reg_rawat_inap_model->getAllKelas();
        echo '<select '.$attribute.'>';
        echo '<option value="">...</option>';
        foreach ($list_title->result() as $row){
            $class = ($row->RKLS_IS_ALLOW_TITIP == 1) ? 'class="allow-titip"' : 'class="not-allow-titip"';
            echo '<option value="' . $row->RKLS_KODE . '" '.$class.'>' . $row->RKLS_NAMA. '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownTempatTidur')) {

    function showDropdownTempatTidur() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_title = $ci->reg_rawat_inap_model->getAllTempatTidur();

        echo '<select name="tempaTsidur" id="inputTempatTidur" class="input-small">';
        echo '<option value="">...</option>';
        while ($row = oci_fetch_array($list_title, OCI_RETURN_LOBS)) {
            echo '<option value="' . $row['MBRWT_KODE'] . '">' . $row['MBRWT_NO'] . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownNamaDokter')) {

    function showDropdownNamaDokter() {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list_title = $ci->reg_rawat_inap_model->getAllNamaDokter();

        echo '<select name="namaDokter" id="inputNamaDokter">';
        echo '<option value="">...</option>';
        while ($row = oci_fetch_array($list_title, OCI_RETURN_LOBS)) {
            echo '<option value="' . $row['MPG_KODE'] . '">' . $row['MPG_NAMA'] . '</option>';
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownPaketJaminan')) {

    function showDropdownPaketJaminan($str) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        // $list_title = $ci->reg_rawat_inap_model->getAllPaketJaminan();

        echo '<select nama="paketjaminan' . $str . '[]" id="inputPaketJaminan_' . $str . '">';
        echo '<option value="">...</option>';
        // while ($row = oci_fetch_array($list_title, OCI_RETURN_LOBS)) {
        // echo '<option value="'.$row['RTTL_KODE'].'">'.$row['RTTL_NAMA'].'</option>';
        // }
        echo '</select>';
    }

}

// AKSI STATUS PESERTA




if (!function_exists('showDropdownGolonganPeserta')) {

    function showDropdownGolonganPeserta($type) {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_jalan_model');
        $list_golonganpeserta = $ci->reg_rawat_inap_model->getAllGolonganPeserta();
        echo '<select name="golonganpeserta' . $type . '[]" id="inputGolonganPeserta_' . $type . '">';
        echo '<option value="">...</option>';
        while ($row = oci_fetch_array($list_golonganpeserta, OCI_RETURN_LOBS)) {
//            echo '<option value="' . $row['RGP_KODE'] . '">' . $row['RGP_NAMA'] . '</option>';
            echo '<option value="' . $row['RGP_KODE_ASKES'] . '">' . $row['RGP_NAMA'] . '</option>';
        }
        echo '</select>';
    }

}

//VIEW PEGAWAI PANGKAT (DOKTER)
if (!function_exists('showDropdownDokter')) {

    function showDropdownDokter($attribut = 'name="dokter" id="inputDokter"') {
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list = $ci->reg_rawat_inap_model->getAllNamaDokter();

        echo '<select '.$attribut.'>';
            echo '<option value="">...</option>';
            foreach ($list->result() as $row){
             echo '<option value="'.$row->MPG_KODE.'">'.$row->MPG_NAMA. '</option>';    
            }
        echo '</select>';
    }

}

/**
 * fungsi view ruang rawat
 */
if(!function_exists('showDropDownRuangRawat')){
    function showDropDownRuangRawat(){
        $ci = & get_instance();
        $ci->load->model('registrasi/reg_rawat_inap_model');
        $list = $ci->reg_rawat_inap_model->getAllRuangRawat();
        foreach ($list->result() as $row){
           echo '<option value="'.$row->MSR_KODE.'">'.$row->MSR_NAMA.'</option>'; 
        }
    }
}


if (!function_exists('jsonAlasanBatalWoLabuDarah')) {

	function jsonAlasanBatalWoLabuDarah($emptyFirstOpt = TRUE) {
		$ci = &get_instance();
		$ci->load->model('registrasi/reg_rawat_inap_model');

		$arrParams = array(
			'kodeJenisTransaksi' => JENIS_TRANSAKSI_LABU_DARAH // REF_JENIS_TRANSAKSI
		);
		$qry = $ci->reg_rawat_inap_model->dbGetDataAlasanBatalWoLabuDarah($arrParams);

		$options = array();

		if ($emptyFirstOpt) {
			$options[] = array(
				'id' => '',
				'text' => '...'
			);
		}

		if ($qry->num_rows() > 0) {
			foreach ($qry->result() as $row) {
				$options[] = array(
					'id' => $row->id,
					'text' => $row->text
				);
			}
		}
		
		echo json_encode($options);
	}

}

