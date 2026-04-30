<?php

if (!function_exists('dropdownBentukRambut')) {

    function dropdownBentukRambut($attributes = 'id="selectBentukRambut" name="bentukRambut"', $selected = '') {
        $ci = & get_instance();
        $ci->load->model('sdm/mst_pegawai_model');
        $data = $ci->mst_pegawai_model->getAllBentukRambut();

        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                if (!empty($selected) && $row->RBR_KODE == $selected) {
                    $selected_value = "selected";
                } else {
                    $selected_value = "";
                }
                echo '<option value="' . $row->RBR_KODE . '" '.$selected_value.'>' . $row->RBR_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownBentukMuka')) {

    function dropdownBentukMuka($attributes = 'id="selectBentukMuka" name="bentukMuka"', $selected = '') {
        $ci = & get_instance();
        $ci->load->model('sdm/mst_pegawai_model');
        $data = $ci->mst_pegawai_model->getAllBentukMuka();

        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                if (!empty($selected) && $row->RBM_KODE == $selected) {
                    $selected_value = "selected";
                } else {
                    $selected_value = "";
                }
                echo '<option value="' . $row->RBM_KODE . '" '.$selected_value.'>' . $row->RBM_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownWarnaKulit')) {

    function dropdownWarnaKulit($attributes = 'id="selectWarnaKulit" name="warnaKulit"', $selected = '') {
        $ci = & get_instance();
        $ci->load->model('sdm/mst_pegawai_model');
        $data = $ci->mst_pegawai_model->getAllWarnaKulit();

        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                if (!empty($selected) && $row->RWK_KODE == $selected) {
                    $selected_value = "selected";
                } else {
                    $selected_value = "";
                }
                echo '<option value="' . $row->RWK_KODE . '" '.$selected_value.'>' . $row->RWK_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownStatusPegawai')) {

    function dropdownStatusPegawai($attributes = 'id="selectStatusPegawai" name="statusPegawai"', $arrParams = array()) {
        $ci = & get_instance();
        $ci->load->model('sdm/mst_pegawai_model');
        $data = $ci->mst_pegawai_model->getAllStatusPegawai($arrParams);

        echo '<select ' . $attributes . '>';

        if ($data->num_rows() > 0) {
			if($data->num_rows() > 1) {
				echo '<option value="">...</option>';
			}
			
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RJPG_KODE . '">' . $row->RJPG_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownSubTipePegawai')) {

    function dropdownSubTipePegawai($jenis_tenaga, $selected = '', $attr = 'id="selectSubTipePegawai" name="subTipePegawai"') {
        $attr_selected = '';
        $attr_selected11 = '';
        $attr_selected12 = '';
        $attr_selected13 = '';
        $attr_selected14 = '';
        $attr_selected21 = '';

        if($selected == '1.1' ){
            $attr_selected11  = 'selected';
        }
        elseif($selected == '1.2' ){
            $attr_selected12  = 'selected';
        }
        elseif($selected == '1.3' ){
            $attr_selected13  = 'selected';
        }
        elseif($selected == '1.4' ){
            $attr_selected14  = 'selected';
        }
        elseif($selected == '2.1' ){
            $attr_selected21  = 'selected';
        }
        else{
            $attr_selected = 'selected';
        }

        echo '<select ' . $attr . '>';
        if($jenis_tenaga == '1'){
            echo '<option value="" '.$attr_selected.'>...</option>';
            echo '<option value="1.1" '.$attr_selected11.'>Dokter</option>';
            echo '<option value="1.2" '.$attr_selected12.'>Perawat/Bidan</option>';
            echo '<option value="1.3" '.$attr_selected13.'>Nakes Lain</option>';
            echo '<option value="1.4" '.$attr_selected14.'>Penunjang Medis</option>';
        }
        else{
            echo '<option value="" '.$attr_selected.'>...</option>';
            echo '<option value="2.1" '.$attr_selected21.'>Non Medis</option>';
        }
        echo '</select>';
    }

}


if (!function_exists('dropdownJenisFasilitasPegawai')) {

    function dropdownJenisFasilitasPegawai($attributes = 'id="selectJenisFasilitasPegawai" name="jenisFasilitasPegawai"') {
        $ci = & get_instance();
        $ci->load->model('sdm/mst_pegawai_model');
        $data = $ci->mst_pegawai_model->getJenisFasilitasPegawai();

        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RJPG_KODE . '">' . $row->RJPG_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownJenisShift')) {

    function dropdownJenisShift($attributes = 'id="selectJenisShift" name="jenisShift"', $empyFirstOpt = FALSE) {
        $ci = & get_instance();
        $ci->load->model('sdm/trans_status_shift_absensi_model');
        $data = $ci->trans_status_shift_absensi_model->getAllJenisShift();

        echo '<select ' . $attributes . '>';
        if (!$empyFirstOpt) {
            echo '<option value="">...</option>';
        }

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RJS_KODE . '">' . $row->RJS_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownJenisTengaKerja')) {

    function dropdownJenisTengaKerja($attributes = 'id="selectJenisTenagaKerja" name="jenisTenagaKerja"', $empyFirstOpt = FALSE) {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->getAllJenisTenagaKerja();

        echo '<select ' . $attributes . '>';
        if (!$empyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RJKTK_KODE . '">' . $row->RJKTK_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownJenisPelatihan')) {

    function dropdownJenisPelatihan($attributes = 'id="jenisPelatihan" name="jenisPelatihan"', $empyFirstOpt = FALSE) {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->getAllJenisPelatihan();

        echo '<select ' . $attributes . '>';
        if (!$empyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RJKP_KODE . '">' . $row->RJKP_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownKeteranganJabatan')) {

    function dropdownKeteranganJabatan($attributes = 'id="selectKeteranganJabatanJabFungsional" name="keteranganJabatanJabFungsional"', $empyFirstOpt = FALSE) {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->getAllKeteranganJabatan();

        echo '<select ' . $attributes . '>';
        if (!$empyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RJKSJ_KODE . '">' . $row->RJKSJ_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownAllSmf')) {

    function dropdownAllSmf($attributes = 'id="idSmf" name="namaSmf"', $empyFirstOpt = FALSE) {
        $ci = &get_instance();
        $ci->load->model('sdm/mst_pegawai_model');
        $data = $ci->mst_pegawai_model->getAllSmf();

        echo '<select ' . $attributes . '>';
        if (!$empyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->MSMF_KODE . '">' . $row->MSMF_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownAllJenisDokterSpesialis')) {

    function dropdownAllJenisDokterSpesialis($attributes = 'id="idJenisDokterSpesialis" name="jenisDokterSpesialis"', $empyFirstOpt = FALSE) {
        $ci = &get_instance();
        $ci->load->model('sdm/mst_pegawai_model');
        $data = $ci->mst_pegawai_model->getAllJenisDokterSpesialis();

        echo '<select ' . $attributes . '>';
        if (!$empyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RPPS_KODE . '">' . $row->RPPS_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownRefJenisPenilaianKinerja')) {

    function dropdownRefJenisPenilaianKinerja($attributes = 'id="jenis_penilaian_kinerja" name="jenis_penilaian_kinerja"', $empyFirstOpt = FALSE) {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->getRefJenisPenilaianKinerja();

        echo '<select ' . $attributes . '>';
        if (!$empyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RJPKP_KODE . '" data-jenis_waktu="'.$row->RJPKP_JENIS_WAKTU.'">' . $row->RJPKP_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownLevelPerawat')) {

    function dropdownLevelPerawat($attributes = 'id="idLevelPerawatKetenagakerjaan" name="levelPerawatKetenagakerjaan"', $empyFirstOpt = FALSE) {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->getLevelPerawat();

        echo '<select ' . $attributes . '>';
        if (!$empyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RLPKP_KODE . '">' . $row->RLPKP_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownCorpGrade')) {

    function dropdownCorpGrade($attributes = 'id="selectCorpGrade" name="corpGrade"', $emptyFirstOpt = FALSE) {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->getAllRefCorpGrade();

        echo '<select ' . $attributes . '>';
        if (!$emptyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RCG_KODE . '">' . $row->RCG_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownJenisJabatanFungsional')) {

    function dropdownJenisJabatanFungsional($attributes = 'id="selectJenisJabatanFungsional" name="jenisJabatanFungsional"', $emptyFirstOpt = FALSE, $additional_where_string = '') {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->getAllRefJenisJabatanFungsional($additional_where_string);

        echo '<select ' . $attributes . '>';
        if (!$emptyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RJJABF_KODE . '">' . $row->RJJABF_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownJenisJabatanFungsionalKemenkes')) {

    function dropdownJenisJabatanFungsionalKemenkes($attributes = 'id="selectJenisJabatanFungsionalKemenkes" name="jenisJabatanFungsionalKemenkes"', $emptyFirstOpt = FALSE) {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->getAllRefJenisJabatanFungsionalKemenkes();

        echo '<select ' . $attributes . '>';
        if (!$emptyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RJJABF_KODE . '">' . $row->RJJABF_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownGolonganPegawaiByLevel')) {

    function dropdownGolonganPegawaiByLevel($attributes = 'id="selectGolonganPegawai" name="golonganPegawai"', $emptyFirstOpt = FALSE, $params = array('level' => array())) {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->getGolonganPegawaiByLevel($params);

        echo '<select ' . $attributes . '>';
        if (!$emptyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RGPG_KODE . '">' . $row->RGPG_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (function_exists('dropdownDivisiPelayanan')) {

    function dropdownDivisiPelayanan($attributes = 'id="selectDivisiPelayanan" name="divisiPelayanan"', $emptyFirstOpt = FALSE, $params = array()) {
        $ci = &get_instance();
        $ci->load->model('sdm/mst_koef_iki');
        $data = $ci->mst_koef_iki->getDivisiPelayanan();

        echo '<select ' . $attributes . '>';
        if (!$emptyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RGPG_KODE . '">' . $row->RGPG_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownRefAlasan')) {

    function dropdownRefAlasan($attributes = 'id="selectRefAlasan" name="refAlasan"', $allowEmptyOpt = FALSE, $arrJenisTransaksi = array()) {
        $ci = & get_instance();
        $ci->load->model('sdm/ubah_data_pegawai_model');
        $data = $ci->ubah_data_pegawai_model->getRefAlasan($arrJenisTransaksi);

        echo '<select ' . $attributes . '>';

        if ($allowEmptyOpt) {
            echo '<option value="">...</option>';
        }

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RALS_KODE . '">' . $row->RALS_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownRefAlasanCuti')) {

    function dropdownRefAlasanCuti($attributes = 'id="selectRefAlasanCuti" name="refAlasanCuti"', $allowEmptyOpt = FALSE) {
        $ci = & get_instance();
        $ci->load->model('sdm/trans_approval_cuti_model');
        $data = $ci->trans_approval_cuti_model->getRefAlasanCuti();

        echo '<select ' . $attributes . '>';

        if ($allowEmptyOpt) {
            echo '<option value="">...</option>';
        }

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RAC_KODE . '">' . $row->RAC_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownRefJenisCuti')) {

    function dropdownRefJenisCuti($attributes = 'id="selectRefJenisCuti" name="refJenisCuti"', $params = array()) {
        $ci = & get_instance();
        $ci->load->model('sdm/trans_approval_cuti_model');
        $data = $ci->trans_approval_cuti_model->getRefJenisCuti();
	
        echo '<select ' . $attributes . '>';

        if (!empty($params['emptyFirstOption'])) {
	    $emptyFirstOptionText = '...';
	    
	    if(!empty($params['emptyFirstOptionText'])) {
		$emptyFirstOptionText = $params['emptyFirstOptionText'];
	    }
	    echo '<option value="">' . $emptyFirstOptionText . '</option>';
        }

        if ($data->num_rows() > 0) {
            $dataAttr = '';
            foreach ($data->result() as $row) {
                $dataAttr = 'data-lampiran-required="' . $row->LAMPIRAN_REQUIRED . '"';
                $dataAttr .= 'data-sip-dokter-required="' . $row->SIP_DOKTER_REQUIRED . '"';
                echo '<option value="' . $row->RSA_KODE . '"' . $dataAttr . '>' . $row->RSA_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('msuKodeArrToStr')) {

    function msuKodeArrToStr($msuKode) {

        // versi 1: belum membaca HIST_UBAH_MST_UNIT
        // if (is_array($msuKode)) {
		// 	$msuKode = "'" . implode("', '", $msuKode) . "'";
        // } else {
        //     $msuKode = "'" . $msuKode . "'";
        // }

        // return $msuKode;

        // versi 2: membaca HIST_UBAH_MST_UNIT
        $ci = & get_instance();
        $ci->load->model('sdm/laporan_ringkas_kehadiran_model');
        $msuKode = $ci->laporan_ringkas_kehadiran_model->msuKodeArrToStr($msuKode);

        return $msuKode;

    }

}

if (!function_exists('dropdownTahun')) {

    function dropdownTahun($attributes = 'id="selectTahun" name="tahun" class="input-small"', $options = array() , $defaultOpt = '') {
	$startYear = 2014;
	if(!empty($options['startYear'])) {
	    $startYear = $options['startYear'];
	}
	
        $currentYear = date("Y");
	$addYear = 0;
	if(!empty($options['addYear'])) {
		$addYear = $options['addYear'];

		$currentYear += $addYear;
	}
	
        $optionTahun = '';
        for ($i = $currentYear; $i >= $startYear; $i--) {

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

if (!function_exists('dropdownRefJenisPegawai')) {

    function dropdownRefJenisPegawai($attributes = 'id="selectJenisPegawai" name="jenisPegawai" class="input-small"', $allowEmptyOpt = FALSE, $defaultOpt = '') {
        $ci = &get_instance();

        $ci->load->model('sdm/mst_pegawai_residen_model');
        $qry = $ci->mst_pegawai_residen_model->getAllRefJenisPegawai();

        $options = '';

        if ($allowEmptyOpt) {
            $options .= '<option value="">...</option>';
        }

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

if (!function_exists('showDropDownPerguruanTinggi')) {

    function showDropDownPerguruanTinggi($attributes = 'id="selectPerguruanTinggi" name="perguruanTinggi" ', $allowEmptyOpt = FALSE, $defaultOpt = '') {
        $ci = &get_instance();
        $ci->load->model('sdm/mst_pegawai_residen_model');
        $qry = $ci->mst_pegawai_residen_model->getMstPerguruanTinggi();

        $options = '';

        if ($allowEmptyOpt) {
            $options .= '<option value="">...</option>';
        }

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

if (!function_exists('showDropDownPerguruanTinggiRiwayatPendidikan')) {

    function showDropDownPerguruanTinggiRiwayatPendidikan($attributes = 'id="selectPerguruanTinggi" name="perguruanTinggi" ', $allowEmptyOpt = FALSE, $defaultOpt = '') {
        $ci = &get_instance();
        //var_dump($ci); die();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');

        $qry = $ci->trans_penugasan_pegawai_model->getMstPerguruanTinggi();

        $options = '';

        if ($allowEmptyOpt) {
            $options .= '<option value="">...</option>';
        }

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

if (!function_exists('dropdownTimKredensialPegawai')) {

    function dropdownTimKredensialPegawai($attributes = 'id="selectTimKredensialPegawai" name="timKredensialPegawai" ', $allowEmptyOpt = FALSE, $defaultOpt = '') {
        $ci = &get_instance();
        //var_dump($ci); die();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');

        $qry = $ci->trans_penugasan_pegawai_model->getMstTimKredensialPegawai();

        $options = '';

        if ($allowEmptyOpt) {
            $options .= '<option value="">...</option>';
        }

        foreach ($qry->result() as $row) {

            $selected = '';
            if (!empty($defaultOpt)) {
                if ($row->VAL == $defaultOpt) {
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

if (!function_exists('dropdownRuangKredensialPegawai')) {

    function dropdownRuangKredensialPegawai($attributes = 'id="selectRuangKredensialPegawai" name="ruangKredensialPegawai" ', $allowEmptyOpt = FALSE, $defaultOpt = '') {
        $ci = &get_instance();
        //var_dump($ci); die();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');

        $qry = $ci->trans_penugasan_pegawai_model->getRuangKredensialPegawai();

        $options = '';

        if ($allowEmptyOpt) {
            $options .= '<option value="">...</option>';
        }

        foreach ($qry->result() as $row) {

            $selected = '';
            if (!empty($defaultOpt)) {
                if ($row->VAL == $defaultOpt) {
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

if (!function_exists('showDropdownHubunganKeluarga')) {

    function showDropdownHubunganKeluarga($attributes = '', $allowEmptyOpt = FALSE, $defaultOpt = '') {
        $ci = &get_instance();
        //var_dump($ci); die();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');

        $qry = $ci->trans_penugasan_pegawai_model->getMstHubunganKeluarga();

        $options = '';

        if ($allowEmptyOpt) {
            $options .= '<option value="">...</option>';
        }

        foreach ($qry->result() as $row) {

            $selected = '';
            if (!empty($defaultOpt)) {
                if ($row->VAL == $defaultOpt) {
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

if (!function_exists('showDropdownAgama')) {

    function showDropdownAgama($attributes = '', $allowEmptyOpt = FALSE, $defaultOpt = '') {
        $ci = &get_instance();
        //var_dump($ci); die();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');

        $qry = $ci->trans_penugasan_pegawai_model->getMstAgama();

        $options = '';

        if ($allowEmptyOpt) {
            $options .= '<option value="">...</option>';
        }

        foreach ($qry->result() as $row) {

            $selected = '';
            if (!empty($defaultOpt)) {
                if ($row->VAL == $defaultOpt) {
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

if (!function_exists('showDropdownPekerjaan')) {

    function showDropdownPekerjaan($attributes = '', $allowEmptyOpt = FALSE, $defaultOpt = '') {
        $ci = &get_instance();
        //var_dump($ci); die();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');

        $qry = $ci->trans_penugasan_pegawai_model->getRefPekerjaan();

        $options = '';

        if ($allowEmptyOpt) {
            $options .= '<option value="">...</option>';
        }

        foreach ($qry->result() as $row) {

            $selected = '';
            if (!empty($defaultOpt)) {
                if ($row->VAL == $defaultOpt) {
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

if (!function_exists('showDropdownMarital')) {

    function showDropdownMarital($attributes = '', $allowEmptyOpt = FALSE, $defaultOpt = '') {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');

        $qry = $ci->trans_penugasan_pegawai_model->getMstMarital();

        $options = '';

        if ($allowEmptyOpt) {
            $options .= '<option value="">...</option>';
        }

        foreach ($qry->result() as $row) {

            $selected = '';
            if (!empty($defaultOpt)) {
                if ($row->VAL == $defaultOpt) {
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

if (!function_exists('dropdownVaksinCovid')) {

    function dropdownVaksinCovid($attributes = '', $allowEmptyOpt = FALSE, $defaultOpt = '') {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');

        $qry = $ci->trans_penugasan_pegawai_model->getVaksinCovid();

        $options = '';

        if ($allowEmptyOpt) {
            $options .= '<option value="">...</option>';
        }

        foreach ($qry->result() as $row) {

            $selected = '';
            if (!empty($defaultOpt)) {
                if ($row->VAL == $defaultOpt) {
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

if (!function_exists('dropdownPenyakitKomorbid')) {

    function dropdownPenyakitKomorbid($attributes = '', $allowEmptyOpt = FALSE, $defaultOpt = '') {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');

        $qry = $ci->trans_penugasan_pegawai_model->getPenyakitKomorbid();

        $options = '';

        if ($allowEmptyOpt) {
            $options .= '<option value="">...</option>';
        }

        foreach ($qry->result() as $row) {

            $selected = '';
            if (!empty($defaultOpt)) {
                if ($row->VAL == $defaultOpt) {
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

if (!function_exists('showDropdownGoldar')) {

    function showDropdownGoldar($attributes = '', $allowEmptyOpt = FALSE, $defaultOpt = '') {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');

        $qry = $ci->trans_penugasan_pegawai_model->getMstGoldar();

        $options = '';

        if ($allowEmptyOpt) {
            $options .= '<option value="">...</option>';
        }

        foreach ($qry->result() as $row) {

            $selected = '';
            if (!empty($defaultOpt)) {
                if ($row->VAL == $defaultOpt) {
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

if (!function_exists('showDropdownNegara')) {

    function showDropdownNegara($attributes = '', $allowEmptyOpt = FALSE, $defaultOpt = '') {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');

        $qry = $ci->trans_penugasan_pegawai_model->getMstNegara();

        $options = '';

        if ($allowEmptyOpt) {
            $options .= '<option value="">...</option>';
        }

        foreach ($qry->result() as $row) {

            $selected = '';
            if (!empty($defaultOpt)) {
                if ($row->VAL == $defaultOpt) {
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


if (!function_exists('dropdownInstalasi')) {

    function dropdownInstalasi($attributes = 'id="selectInstalasi" name="instalasi" style="width: 350px;"') {
        $ci = & get_instance();
        $ci->load->model(array('sdm/mst_pegawai_residen_model'));

        $instalasi = $ci->mst_pegawai_residen_model->getInstalasi();

        echo '<select ' . $attributes . '>';
        if (!empty($instalasi)) {
            foreach ($instalasi as $row) {
                echo '<option value="' . $row['MINS_KODE'] . '">' . $row['MINS_NAMA'] . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownJenisSuratTugas')) {

    function dropdownJenisSuratTugas($attributes = 'id="selectJenisSuratTugas" name="jenisSuratTugas" style="width: 350px;"') {
        $ci = & get_instance();
        $ci->load->model(array('sdm/trans_surat_tugas_model'));

        $data = $ci->trans_surat_tugas_model->dbGetDataJenisSuratTugas();

        echo '<select ' . $attributes . '>';
        if ($data) {
            foreach ($data->result_array() as $row) {
                echo '<option value="' . $row['ID'] . '" data-is-pelatihan="' . $row['IS_PELATIHAN'] . '">' . $row['TEXT'] . '</option>';
            }
        }
        echo '</select>';
    }
}

if (!function_exists('dropdownPropinsi')) {

    function dropdownPropinsi($attributes = 'id="propinsi" name="propinsi" style="width: 350px;"') {
        $ci = & get_instance();
        $ci->load->model(array('sdm/trans_surat_tugas_model'));

        $data = $ci->trans_surat_tugas_model->dbGetDataPropinsi();

        echo '<select ' . $attributes . '>';
        if ($data) {
                echo '<option value="">-</option>';
            foreach ($data->result_array() as $row) {
                echo '<option value="' . $row['ID'] . '">' . $row['TEXT'] . '</option>';
            }
        }
        echo '</select>';
    }
}

if (!function_exists('dataRs')) {

    function dataRs() {
        $ci = & get_instance();
        $ci->load->model('sdm/trans_approval_cuti_model');
        $dataInfoRs = $ci->trans_approval_cuti_model->dataInfoRS();

        $namaRs = '';
        $kota = '';
        $alamat = '';
        $kontak = '';
        $email = '';
        $laman = '';

        if ($dataInfoRs) {
            /*
             * POSSIBLE VALUE FROM MODEL:
             * MRS_NAMA,
             * MRS_ALAMAT,
             * MRS_TELP1,
             * MRS_FAX1,
             * MRS_KOTA,
             * MRS_EMAIL,
             * MRS_WEBSITE
             */
            $namaRs = $dataInfoRs->MRS_NAMA;
            $alamat = $dataInfoRs->MRS_ALAMAT;
            if ($dataInfoRs->MRS_KOTA) {
                $alamat .= ' ' . $dataInfoRs->MRS_KOTA;
            }
            if ($dataInfoRs->MRS_TELP1) {
                $kontak .= 'Telp. ' . $dataInfoRs->MRS_TELP1;
            }

            if ($dataInfoRs->MRS_FAX1) {
                $kontak .= ', Fax. ' . $dataInfoRs->MRS_FAX1;
            }

            $kota = $dataInfoRs->MRS_KOTA;
            $email = $dataInfoRs->MRS_EMAIL;
            $laman = $dataInfoRs->MRS_WEBSITE;
        }

        return array(
            'namaRs' => $namaRs,
            'kota' => $kota,
            'alamat' => $alamat,
            'kontak' => $kontak,
            'email' => $email,
            'laman' => $laman
        );
    }

}

if (!function_exists('dropdownJenisJabatanStruktural')) {

    function dropdownJenisJabatanStruktural($attributes = 'id="selectJenisJabatanStruktural" name="jenisJabatanStruktural"', $emptyFirstOpt = FALSE) {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->dbGetAllRefJenisJabatanStruktural();

		$options = "";
        if (!$emptyFirstOpt) {
            $options = '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
			$tmpOpt = "";
			$countOpt = 1;
            foreach ($data->result() as $row) {
                $tmpOpt .= '<option value="' . $row->RJJABS_KODE . '">' . $row->RJJABS_NAMA . '</option>';
				
				$countOpt++;
            }
			
			// jika data opsi lebih dari satu, sertakan opsi kosong (jika $emptyFirstOpt diset FALSE)
			if($countOpt > 1) {
				$options .= $tmpOpt;
			} else {
				// data opsi hanya satu, hilangkan opsi kosong (jika $emptyFirstOpt diset FALSE)
				$options = $tmpOpt;
			}
        }
        echo '<select ' . $attributes . '>';
		echo $options;
        echo '</select>';
    }

}
if (!function_exists('dropdownRefPendidikan')) {

    function dropdownRefPendidikan($attributes = 'name="refPendidikan" id="selectRefPendidikan"', $emptyFirstOpt = FALSE) {

        $ci = & get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $list_ref_pendidikan = $ci->trans_penugasan_pegawai_model->getRefPendidikan();

        
        $options = "";
        if ($emptyFirstOpt) {
            $options .= '<option value="">...</option>';
        }
        if (!empty($list_ref_pendidikan)) {
            foreach ($list_ref_pendidikan as $row) {
                /*data-tingkat mengacu pada tabel REF_PENDIDIKAN digunakan untuk mengisi form asal tempat pendidikan*/
                $options .= '<option data-tingkat="'.$row['RPE_TINGKAT'].'" value="' . $row['RPE_KODE'] . '">' . $row['RPE_NAMA'] . '</option>';
            }
        }
        echo '<select ' . $attributes . '>';
        echo $options;
        echo '</select>';
    }

}

if (!function_exists('dropdownRefNonaktifPegawai')) {

    function dropdownRefNonaktifPegawai($attributes = 'name="alasanPenonaktifan" id="selectAlasanPenonaktifan"', $emptyFirstOpt = FALSE) {

        $ci = & get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $list_ref_nonaktif_peg = $ci->trans_penugasan_pegawai_model->getRefNonaktifPegawai();

        
        $options = "";
        if ($emptyFirstOpt) {
            $options .= '<option value="">...</option>';
        }
        if (!empty($list_ref_nonaktif_peg)) {
            foreach ($list_ref_nonaktif_peg as $row) {
                /*data-tingkat mengacu pada tabel REF_PENDIDIKAN digunakan untuk mengisi form asal tempat pendidikan*/
                $options .= '<option value="' . $row['RNP_KODE'] . '">' . $row['RNP_NAMA'] . '</option>';
            }
        }
        echo '<select ' . $attributes . '>';
        echo $options;
        echo '</select>';
    }

}

/*fungsi untuk menggantikan array_column yang baru avail di php 5.5 >*/
if (! function_exists('array_column')) {
    function array_column(array $input, $columnKey, $indexKey = null) {
        $array = array();
        foreach ($input as $value) {
            if ( !array_key_exists($columnKey, $value)) {
                trigger_error("Key \"$columnKey\" does not exist in array");
                return false;
            }
            if (is_null($indexKey)) {
                $array[] = $value[$columnKey];
            }
            else {
                if ( !array_key_exists($indexKey, $value)) {
                    trigger_error("Key \"$indexKey\" does not exist in array");
                    return false;
                }
                if ( ! is_scalar($value[$indexKey])) {
                    trigger_error("Key \"$indexKey\" does not contain scalar value");
                    return false;
                }
                $array[$value[$indexKey]] = $value[$columnKey];
            }
        }
        return $array;
    }
}

if (!function_exists('dropdownKategoriPenghargaan')) {

    function dropdownKategoriPenghargaan($attributes = 'id="selectKategoriPenghargaan" name="refKategoriPenghargaan"', $selected = '') {
        $ci = & get_instance();
        $ci->load->model('sdm/trans_penghargaan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->dbGetKategoriPenghargaan();

        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                if (!empty($selected) && $row->RKPENG_KODE == $selected) {
                    $selected_value = "selected";
                } else {
                    $selected_value = "";
                }
                echo '<option value="' . $row->RKPENG_KODE . '" '.$selected_value.'>' . $row->RKPENG_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownPenghargaan')) {

    function dropdownPenghargaan($attributes = 'id="selectPenghargaan" name="refPenghargaan"', $selected = '') {
        $ci = & get_instance();
        $ci->load->model('sdm/trans_penghargaan_pegawai_model');
        $data = $ci->trans_penghargaan_pegawai_model->getRefPenghargaan();

        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                if (!empty($selected) && $row->RJPENG_KODE == $selected) {
                    $selected_value = "selected";
                } else {
                    $selected_value = "";
                }
                echo '<option value="' . $row->RJPENG_KODE . '" '.$selected_value.'>' . $row->RJPENG_NAMA . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownJenisFileUploadDokumen')) {

    function dropdownJenisFileUploadDokumen($attributes = 'id="selectJenisFileUploadDokumen" name="JenisFileUploadDokumen"', $empyFirstOpt = TRUE, $emptyFirstOptText = '...') {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->getJenisFileUploadDokumen();

        echo '<select ' . $attributes . '>';
        if ($empyFirstOpt) {
            echo '<option value="">'.$emptyFirstOptText.'</option>';
        }
        if (!empty($data)) {
            foreach ($data as $key => $value) {
                echo '<option value="' . $value['RJFUP_KODE'] . '">' . $value['RJFUP_NAMA'] . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('getFileType')) {

	function getFileType($namaFile) {
		$fileType = strtolower(substr(strrchr($namaFile, "."), 1));

		return $fileType;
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

if (!function_exists('dropdownRefStatusPegawai')) {

    function dropdownRefStatusPegawai($attributes = 'id="refStatusPegawai" name="refStatusPegawai"') {
        $ci = & get_instance();
        $ci->load->model('sdm/laporan_ringkas_kehadiran_model');
        $data = $ci->laporan_ringkas_kehadiran_model->dbGetRefStatusPegawai();

        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RJPG_KODE . '" data-is-outsource="' . $row->RSPG_IS_OUTSOURCHING . '">' . $row->RJPG_NAMA . '</option>';
            }
        }
        echo '</select>';
    }
}

if (!function_exists('dropdownJenisPembinaanPegawai')) {

    function dropdownJenisPembinaanPegawai($attributes = 'id="jenisPembinaanPegawai" name="jenisPembinaanPegawai"', $empyFirstOpt = FALSE) {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->getAllJenisPembinaanPegawai();

        echo '<select ' . $attributes . '>';
        if (!$empyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RJPEM_KODE . '">' . $row->RJPEM_NAMA . '</option>';
            }
        }
        echo '</select>';
    }
}

if (!function_exists('dropdownJenisKonsekuensiPembinaanPegawai')) {

    function dropdownJenisKonsekuensiPembinaanPegawai($attributes = 'id="jenisKonsekuensiPembinaanPegawai" name="jenisKonsekuensiPembinaanPegawai"', $empyFirstOpt = FALSE) {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->getAllJenisKonsekuensiPembinaanPegawai();

        echo '<select ' . $attributes . '>';
        if (!$empyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->RJKONS_KODE . '">' . $row->RJKONS_NAMA . '</option>';
            }
        }
        echo '</select>';
    }
}

if (!function_exists('dropdownJenisFileSKSDM')) {

    function dropdownJenisFileSKSDM($attributes = 'id="jenisFileSkSdm" name="jenisFileSkSdm"', $emptyFirstOpt = TRUE) {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        $data = $ci->trans_penugasan_pegawai_model->getJenisFileSkSdm();

        echo '<select ' . $attributes . '>';
        if ($emptyFirstOpt) {
            echo '<option value="">...</option>';
        }
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->id . '">' . $row->text . '</option>';
            }
        }
        echo '</select>';
    }
}

if (!function_exists('getDataTenagaKerjaPegawai')) {

    function getDataTenagaKerjaByKodePegawai($mpg_kode) {
        $ci = &get_instance();
        $ci->load->model('sdm/trans_penugasan_pegawai_model');
        return $ci->trans_penugasan_pegawai_model->getRefTenagaKerjaPegawai($mpg_kode);
    }
}

if (!function_exists('dropdownKfk')) {

    function dropdownKfk($attributes = 'id="kfk" name="kfk"', $arrParams = array()) {
        $ci = & get_instance();
        $ci->load->model('sdm/laporan_info_masa_berlaku_spk_spkk_model');
        $data = $ci->laporan_info_masa_berlaku_spk_spkk_model->dbGetMstKfk($arrParams);

        echo '<select ' . $attributes . '>';

        if ($data->num_rows() > 0) {
            if($data->num_rows() > 1) {
                if(!(isset($arrParams['emptyFirstOpt']) && $arrParams['emptyFirstOpt'] == FALSE)) {
                    echo '<option value="">...</option>';
                }
            }
            
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->KODE_KFK . '">' . $row->NAMA_KFK . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownKelompokJabFung')) {

    function dropdownKelompokJabFung($attributes = 'id="kfk" name="kfk"', $arrParams = array()) {
        $ci = & get_instance();
        $ci->load->model('sdm/laporan_info_masa_berlaku_spk_spkk_model');
        $data = $ci->laporan_info_masa_berlaku_spk_spkk_model->dbGetMstKfk($arrParams);

        echo '<select ' . $attributes . '>';

        if ($data->num_rows() > 0) {
            if($data->num_rows() > 1) {
                if(!(isset($arrParams['emptyFirstOpt']) && $arrParams['emptyFirstOpt'] == FALSE)) {
                    echo '<option value="">...</option>';
                }
            }
            
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->KODE_KFK . '">' . $row->NAMA_KFK . '</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('rrmdir')) {
    function rrmdir($dir) { 
        if (is_dir($dir)) { 
            $objects = scandir($dir);
            foreach ($objects as $object) { 
                if ($object != "." && $object != "..") { 
                    if (is_dir($dir. DIRECTORY_SEPARATOR .$object) && !is_link($dir."/".$object)) {
                        rrmdir($dir. DIRECTORY_SEPARATOR .$object);
                    } else {
                        unlink($dir. DIRECTORY_SEPARATOR .$object); 
                    }
                }
            }
            rmdir($dir); 
        } 
    }
}

if (!function_exists('dropdownKategoriPenilaianAkhlak')) {

    function dropdownKategoriPenilaianAkhlak($attributes = 'id="kategori_penilaian" name="kategori_penilaian"') {
        $ci = & get_instance();
        $ci->load->model('sdm/trans_penilaian_akhlak_peg_model');
        $data = $ci->trans_penilaian_akhlak_peg_model->getKatPenilaianAkhlak();

        echo '<select ' . $attributes . '>';

        if ($data) {
            echo '<option value="" selected>Semua Kategori</option>';
            foreach ($data AS $key => $value) {
                echo '<option value="' . $value['KATEGORI'] . '">' . $value['KATEGORI_TEXT'] . '</option>';
            }
        }
        echo '</select>';
    }

}


/*
 * End of file sdm_helper.php
 * Location : /application/helpers/
 */