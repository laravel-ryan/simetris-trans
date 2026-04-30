<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/**
 * @copyright	Copyright (c) 2014
 * @license		-
 * @link		-
 * @since		Version 1.0
 * @filesource
 */
// ------------------------------------------------------------------------

/**
 * Draw form from mapped data
 *
 * This function generate forms based on mapped data from tables
 *
 * @access	public
 * @param	string: modul ID
 * @param	bool: inculde jquery submit form (jq_submit_form.php)
 * @param	bool: custom button
 * @param	array : possible key params: 'simpan','ubah ','batal','beforeSimpan'
 * @param	array
 * @return	string: html
 */
if (!function_exists('drawFormX')) {

    function drawFormX($idModul = '', $includeJqSubmitForm = TRUE, $customButton = FALSE, $arrFuncCallBack = array(), $options = array()) {
        $ci = & get_instance();
        $ci->load->model(array('askep/askep_rawat_inap_model'));
        $tabs = $ci->askep_rawat_inap_model->getPrimaryTabs($idModul);
        $html = '';
        if ($tabs->num_rows() > 0) {
            if (!isset($options['showTabUtama'])) {
                $options['showTabUtama'] = TRUE;
            }
            if ($options['showTabUtama'] == TRUE) {
                $html .= '<ul id="ul_tab_utama" class="nav nav-tabs nav-well" style="display: inline-flex;">';
                $i = 0;
                foreach ($tabs->result() as $row) {
                    $html .= '<li class="' . ($i == 0 ? 'active' : '') . '"><a href="#tab_utama_' . $row->mtu_kode . '" id="lnk_tab_utama_' . $row->mtu_kode . '" data-smf="' . $row->mst_smf_msmf_kode . '" data-toggle="tab" style="text-align: center;" class="btn-info">' . $row->mtu_nama . '</a></li>';
                    $i++;
                }
                $html .= '</ul>';
            }

            $html .= '<div id="generatedFormContainer" class="tab-content">';
            $html .= '<form id="formHdDataPasien">';
            $html .= '<input type="hidden" id="hdTkpasId" name="hdTkpasId">';
            $html .= '<input type="hidden" id="hdTransRuangRawatId" name="hdTransRuangRawatId">';
            $html .= '<input type="hidden" id="hdNoReg" name="hdNoReg">';
            $html .= '<input type="hidden" id="hdNoMr" name="hdNoMr">';
            $html .= '<input type="hidden" id="hdKodeInstalasi" name="hdKodeInstalasi">';
            $html .= '<input type="hidden" id="hdKodeRuangRawat" name="hdKodeRuangRawat">';
            $html .= '<input type="hidden" id="hdKodeKamarRawat" name="hdKodeKamarRawat">';
            $html .= '<input type="hidden" id="hdKodeBedRawat" name="hdKodeBedRawat">';
            $html .= '</form>';

            $i = 0;

            foreach ($tabs->result() as $row) {
                $html .= '<div class="tab-pane' . ($i == 0 ? ' active' : '') . '" id="tab_utama_' . $row->mtu_kode . '">';
                $html .= '<form id="frm_' . $row->mtu_kode . '" style="margin-bottom: 0px;">';

                $html .= drawKategoriContent($row->mtu_kode);

                $html .= '<div class="row-fluid" style="text-align: center;">';
                $html .= '<hr>';
                $html .= '<div class="btn-group btn-tab-aksi-group" id="btnGroup_' . $row->mtu_kode . '">';
                $html .= '<button type="button" class="btn btn-tab-aksi btn-success" id="btnSimpan_' . $row->mtu_kode . '">Simpan</button>';
                if ($customButton == FALSE) {
                    $html .= '<button type="button" class="btn btn-tab-aksi btn-warning" id="btnUbah_' . $row->mtu_kode . '">Ubah</button>';
                    $html .= '<button type="button" class="btn btn-tab-aksi btn-danger" id="btnBatal_' . $row->mtu_kode . '">Batal</button>';
                }
                $html .= '</div>';
                $html .= '</div>';
                $html .= '</form>'; // end of form
                $html .= '</div>'; // end of div class tab-pane
                $i++;
            }
            $html .= '</div>'; // end of div class tab-content

            if ($includeJqSubmitForm == TRUE) {
                $data['arrFuncCallBack'] = $arrFuncCallBack;
                $ci->load->view('askep/jq_submit_form', $data);
            }
        }
        return $html;
    }

}

if (!function_exists('drawForm')) {

    function drawForm($idModul = '', $includeJqSubmitForm = TRUE, $customButton = FALSE, $arrFuncCallBack = array(), $options = array()) {
        $ci = & get_instance();
        $html = '';
        /**
         * cacheform
         * */
        $IS_CACHE_FORM_ISIAN = IS_CACHE_FORM_ISIAN;
        if(in_array($idModul, ARRAY_MODUL_EXCLUDE_CACHE_FORM_ISIAN)){
            $IS_CACHE_FORM_ISIAN = FALSE;
        }
        if($IS_CACHE_FORM_ISIAN == TRUE){
            $clearcacheform = 0;
            if($ci->input->get('clearcacheform')){
                $clearcacheform = 1;
            }
            $pathfile = FCPATH."tmp_mount/cache_form/";
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                $pathfile = str_replace('/', '\\', $pathfile);
            } else {
                $pathfile = str_replace('\\', '/', $pathfile);
            }

            $domain = isset($_SERVER['SERVER_NAME'])?$_SERVER['SERVER_NAME']:'';
            if(empty($domain)){
                $domain = isset($_SERVER['HTTP_HOST'])?$_SERVER['HTTP_HOST']:'';
            }
            $uri = !empty($_SERVER['REQUEST_URI'])?$_SERVER['REQUEST_URI']:'';
            $uri = substr($uri, 0, strpos($uri, "?"));
            $uri = str_replace("/","-",$uri);
            $filename = "form_".$idModul."_".$domain.$uri.".txt";
            $fullpath = $pathfile.$filename;
            
            if($clearcacheform == 0){
                $html = file_get_contents($fullpath);
            }
        }
        /**
         * end cacheform
         * */

        $panjang = strlen($html);
        if($panjang < 1){
            $ci->load->model(array('askep/askep_rawat_inap_model'));
            $tabs = $ci->askep_rawat_inap_model->getPrimaryTabs($idModul);
            $html = '';
            if ($tabs->num_rows() > 0) {
                if (!isset($options['showTabUtama'])) {
                    $options['showTabUtama'] = TRUE;
                }
                if ($options['showTabUtama'] == TRUE) {
                    $html .= '<ul id="ul_tab_utama" class="nav nav-tabs nav-well" style="display: inline-flex;">';
                    $i = 0;

                    foreach ($tabs->result() as $row) {
                        $html .= '<li class="' . ($i == 0 ? 'active' : '') . '"><a href="#tab_utama_' . $row->mtu_kode . '" id="lnk_tab_utama_' . $row->mtu_kode . '" data-smf="' . $row->mst_smf_msmf_kode . '" data-toggle="tab" style="text-align: center;" class="btn-info">' . $row->mtu_nama . '</a></li>';
                        $i++;
                    }
                    $html .= '</ul>';
                }

                $html .= '<div id="generatedFormContainer" class="tab-content">';
                $html .= '<form id="formHdDataPasien">';
                $html .= '<input type="hidden" id="hdTkpasId" name="hdTkpasId">';
                $html .= '<input type="hidden" id="hdTransRuangRawatId" name="hdTransRuangRawatId">';
                $html .= '<input type="hidden" id="hdNoReg" name="hdNoReg">';
                $html .= '<input type="hidden" id="hdNoMr" name="hdNoMr">';
                $html .= '<input type="hidden" id="hdKodeInstalasi" name="hdKodeInstalasi">';
                $html .= '<input type="hidden" id="hdKodeRuangRawat" name="hdKodeRuangRawat">';
                $html .= '<input type="hidden" id="hdKodeKamarRawat" name="hdKodeKamarRawat">';
                $html .= '<input type="hidden" id="hdKodeBedRawat" name="hdKodeBedRawat">';
                $html .= '<input type="hidden" id="hdTanggalReg" name="hdTanggalReg">';
                $html .= '<input type="hidden" id="hdJamReg" name="hdJamReg">';
                $html .= '</form>';

                $i = 0;

              //  pr($tabs->result());
                foreach ($tabs->result() as $row) {
                    $html .= '<div class="tab-pane' . ($i == 0 ? ' active' : '') . '" id="tab_utama_' . $row->mtu_kode . '">';
                    $html .= '<form id="frm_' . $row->mtu_kode . '" style="margin-bottom: 0px;">';
 
                    $html .= drawKategoriContent($row->mtu_kode);

                    // // // if($row->MTU_KODE == '0065'){
                    // // //     pr(drawKategoriContent($row->MTU_KODE));
                    // // // }
                       
                    $html .= '<div class="row-fluid" style="text-align: center;">';
                    $html .= '<hr>';
                    $html .= '<div class="btn-group btn-tab-aksi-group" id="btnGroup_' . $row->mtu_kode . '">';
                    $html .= '<button type="button" class="btn btn-tab-aksi btn-success" id="btnSimpan_' . $row->mtu_kode . '">Simpan</button>';
                    if ($customButton == FALSE) {
                        $html .= '<button type="button" class="btn btn-tab-aksi btn-warning" id="btnUbah_' . $row->mtu_kode . '">Ubah</button>';
                        $html .= '<button type="button" class="btn btn-tab-aksi btn-danger" id="btnBatal_' . $row->mtu_kode . '">Batal</button>';
                    }
                    $html .= '</div>';
                    $html .= '</div>';
                    $html .= '</form>'; // end of form
                    $html .= '</div>'; // end of div class tab-pane
                    $i++;
                }
                $html .= '</div>'; // end of div class tab-content
            }
            /**
             * cacheform
             * create file */
            if($IS_CACHE_FORM_ISIAN == TRUE){
                if (!file_exists($pathfile)) {
                    mkdir($pathfile, 0755, true);
                }
                file_put_contents($fullpath, $html);
            }
            /**end cacheform */
        }
        if ($includeJqSubmitForm == TRUE) {
            $data['arrFuncCallBack'] = $arrFuncCallBack;
            $ci->load->view('askep/jq_submit_form', $data);
        }
        return $html;
    }

}

// ------------------------------------------------------------------------

/**
 * array formatter
 *
 * This function turn data from tables to nested array parent-child format
 * involved tables:
 *
 * mst_tab_utama
 * mst_kategori_emr
 * mst_isian
 * map_isian_kategori
 * map_isian_jawaban
 * mst_kriteria_jawaban
 *
 * @access	public
 * @param	string: modul ID
 * @return	array
 */
if (!function_exists('buildMapDataToArray')) {

    function buildMapDataToArray($tabKode = '') {
        $ci = & get_instance();
        $ci->load->model(array('askep/askep_rawat_inap_model'));
        $content = $ci->askep_rawat_inap_model->getTabContent($tabKode);
        $arrContent = array();
        /*
         * ARRAY RULES:
         * 1. kategori may have sub_kategory, and sub_kategori (assumed) must be not have any subs of kategori anymore
         * 2. label may have sub_label, and sub_label (assumed) must be not have any subs of label anymore
         * 3. in label may have isi (array), and so do sub_label
         *
         */
        //echo '<pre>';
        if ($content->num_rows() > 0) {
            $result = $content->result_array();
            foreach ($result as $row) {

                if (!$row['MKEMR_PARENT']) {
                    $key1 = $row['MKEMR_KODE'];
                    if (empty($arrContent[$key1])) {
                        $arrContent[$row['MKEMR_KODE']] = array(
                            'MIK_NOURUT' => $row['MIK_NOURUT'],
                            'MKEMR_KODE' => $row['MKEMR_KODE'],
                            'MST_TAB_UTM_MTU_KODE' => $row['MST_TAB_UTM_MTU_KODE'],
                            'MKEMR_LABEL' => $row['MKEMR_LABEL'],
                            'MKEMR_PARENT' => $row['MKEMR_PARENT'],
                            'MKEMR_TINGKAT' => $row['MKEMR_TINGKAT'],
                            'MKEMR_NOURUT' => $row['MKEMR_NOURUT'],
                            'MKEMR_GENDER' => $row['MKEMR_GENDER'],
                            'MKEMR_JNS_USIA' => $row['MKEMR_JNS_USIA'],
                            'MKEMR_FORM_TEMPLATE' => $row['MKEMR_FORM_TEMPLATE'],
                            'MKEMR_NAMA_FILE' => $row['MKEMR_NAMA_FILE'],
                            'MKEMR_IS_INPUT_BERULANG' => $row['MKEMR_IS_INPUT_BERULANG'],
	                        'MST_SMF_MSMF_KODE' => $row['MST_SMF_MSMF_KODE'],
                        );
                    }

                    if (!$row['MIS_PARENT']) {
                        if ($row['MIS_KODE'] && empty($arrContent[$key1]['label'][$row['MIS_KODE']])) {
                            $arrContent[$key1]['label'][$row['MIS_KODE']] = array(
                                'MIS_KODE' => $row['MIS_KODE'],
                                'MIS_LABEL' => $row['MIS_LABEL'],
                                'MIS_TIPE_ISIAN' => $row['MIS_TIPE_ISIAN'],
                                'MIS_ALLOW_NULL' => $row['MIS_ALLOW_NULL'],
                                'MIS_IS_REF' => $row['MIS_IS_REF'],
                                'MIS_TABEL_REF' => $row['MIS_TABEL_REF'],
                                'MIS_PARENT' => $row['MIS_PARENT'],
                                'MIS_PREFIX_REF' => $row['MIS_PREFIX_REF'],
                                'MTU_KODE' => $tabKode,
                                'MKEMR_KODE' => $row['MKEMR_KODE'],
                                'MIJ_JNS_FORMULA' => $row['MIJ_JNS_FORMULA'],
                                'MIJ_FIELD_PARAM' => $row['MIJ_FIELD_PARAM'],
                                'MIJ_FIELD_FORMULA' => $row['MIJ_FIELD_FORMULA'],
                                'MIJ_IS_DISABLED' => $row['MIJ_IS_DISABLED'],
                                'MIJ_DISABLED_ENTRI' => $row['MIJ_DISABLED_ENTRI'],
                                'MIJ_ENABLED_ENTRI' => $row['MIJ_ENABLED_ENTRI'],
                                'MIJ_NULLIFIED_ENTRI' => $row['MIJ_NULLIFIED_ENTRI'],
                                'MIS_JNS_OUTPUT_FORMULA' => $row['MIS_JNS_OUTPUT_FORMULA'],
                                'MIS_TABEL_REF_PARENT' => $row['MIS_TABEL_REF_PARENT'],
                                'MIS_FIELD_PARENT' => $row['MIS_FIELD_PARENT'],
                                'MIS_PARENT_LINK' => $row['MIS_PARENT_LINK'],
                                'MIS_STATUS_LINK_CARI' => $row['MIS_STATUS_LINK_CARI'],
                                'MIS_FORMULA_LINK_CARI' => $row['MIS_FORMULA_LINK_CARI'],
								'MIS_JNS_INPUT' => $row['MIS_JNS_INPUT'],
	                            'MST_SMF_MSMF_KODE' => $row['MST_SMF_MSMF_KODE'],
                            );
                        }
                    } else {
                        if ($row['MIS_KODE'] && !empty($arrContent[$key1]['label'][$row['MIS_PARENT']])) {
                            $arrContent[$key1]['label'][$row['MIS_PARENT']]['sub_label'][$row['MIS_KODE']] = array(
                                'MIS_KODE' => $row['MIS_KODE'],
                                'MIS_LABEL' => $row['MIS_LABEL'],
                                'MIS_TIPE_ISIAN' => $row['MIS_TIPE_ISIAN'],
                                'MIS_ALLOW_NULL' => $row['MIS_ALLOW_NULL'],
                                'MIS_IS_REF' => $row['MIS_IS_REF'],
                                'MIS_TABEL_REF' => $row['MIS_TABEL_REF'],
                                'MIS_PARENT' => $row['MIS_PARENT'],
                                'MIS_PREFIX_REF' => $row['MIS_PREFIX_REF'],
                                'MTU_KODE' => $tabKode,
                                'MKEMR_KODE' => $row['MKEMR_KODE'],
                                'MIJ_JNS_FORMULA' => $row['MIJ_JNS_FORMULA'],
                                'MIJ_FIELD_PARAM' => $row['MIJ_FIELD_PARAM'],
                                'MIJ_FIELD_FORMULA' => $row['MIJ_FIELD_FORMULA'],
                                'MIJ_IS_DISABLED' => $row['MIJ_IS_DISABLED'],
                                'MIJ_DISABLED_ENTRI' => $row['MIJ_DISABLED_ENTRI'],
                                'MIJ_ENABLED_ENTRI' => $row['MIJ_ENABLED_ENTRI'],
                                'MIJ_NULLIFIED_ENTRI' => $row['MIJ_NULLIFIED_ENTRI'],
                                'MIS_JNS_OUTPUT_FORMULA' => $row['MIS_JNS_OUTPUT_FORMULA'],
                                'MIS_TABEL_REF_PARENT' => $row['MIS_TABEL_REF_PARENT'],
                                'MIS_FIELD_PARENT' => $row['MIS_FIELD_PARENT'],
                                'MIS_PARENT_LINK' => $row['MIS_PARENT_LINK'],
                                'MIS_STATUS_LINK_CARI' => $row['MIS_STATUS_LINK_CARI'],
                                'MIS_FORMULA_LINK_CARI' => $row['MIS_FORMULA_LINK_CARI'],
								'MIS_JNS_INPUT' => $row['MIS_JNS_INPUT'],
	                            'MST_SMF_MSMF_KODE' => $row['MST_SMF_MSMF_KODE'],
                            );
                        }
                    }

                    if ($row['MKJ_KODE'] && empty($arrContent[$key1]['label'][$row['MIS_KODE']]['isi'][$row['MKJ_KODE']])) {
                        $arrContent[$key1]['label'][$row['MIS_KODE']]['isi'][$row['MKJ_KODE']] = array(
                            'MKJ_KODE' => $row['MKJ_KODE'],
                            'MST_ISIAN_MIS_KODE_0' => $row['MST_ISIAN_MIS_KODE_0'],
                            'MST_KRIT_JAW_MKJ_KODE' => $row['MST_KRIT_JAW_MKJ_KODE'],
                            'MIJ_NOURUT' => $row['MIJ_NOURUT'],
                            'MKJ_NAMA' => $row['MKJ_NAMA'],
                            'MKJ_SKOR' => $row['MKJ_SKOR'],
                            'MIS_KODE' => $row['MIS_KODE'],
                            'MIS_LABEL' => $row['MIS_LABEL'],
                            'MIS_TIPE_ISIAN' => $row['MIS_TIPE_ISIAN'],
                            'MIS_ALLOW_NULL' => $row['MIS_ALLOW_NULL'],
                            'MIS_IS_REF' => $row['MIS_IS_REF'],
                            'MIS_TABEL_REF' => $row['MIS_TABEL_REF'],
                            'MIS_PARENT' => $row['MIS_PARENT'],
                            'MIS_PREFIX_REF' => $row['MIS_PREFIX_REF'],
                            'MIJ_JNS_FORMULA' => $row['MIJ_JNS_FORMULA'],
                            'MIJ_FIELD_PARAM' => $row['MIJ_FIELD_PARAM'],
                            'MIJ_FIELD_FORMULA' => $row['MIJ_FIELD_FORMULA'],
                            'MIJ_IS_DISABLED' => $row['MIJ_IS_DISABLED'],
                            'MIJ_DISABLED_ENTRI' => $row['MIJ_DISABLED_ENTRI'],
                            'MIJ_ENABLED_ENTRI' => $row['MIJ_ENABLED_ENTRI'],
                            'MIJ_NULLIFIED_ENTRI' => $row['MIJ_NULLIFIED_ENTRI'],
                            'MIS_JNS_OUTPUT_FORMULA' => $row['MIS_JNS_OUTPUT_FORMULA'],
                            'MIS_TABEL_REF_PARENT' => $row['MIS_TABEL_REF_PARENT'],
                            'MIS_FIELD_PARENT' => $row['MIS_FIELD_PARENT'],
                            'MIS_PARENT_LINK' => $row['MIS_PARENT_LINK'],
                            'MIS_STATUS_LINK_CARI' => $row['MIS_STATUS_LINK_CARI'],
                            'MIS_FORMULA_LINK_CARI' => $row['MIS_FORMULA_LINK_CARI'],
							'MIS_JNS_INPUT' => $row['MIS_JNS_INPUT'],
	                        'MST_SMF_MSMF_KODE' => $row['MST_SMF_MSMF_KODE'],
                        );
                    }
                } else {
                    $key1 = $row['MKEMR_PARENT'];
                    if (empty($arrContent[$key1]['sub_kategori'][$row['MKEMR_KODE']])) {
                        $arrContent[$key1]['sub_kategori'][$row['MKEMR_KODE']] = array(
                            'MIK_NOURUT' => $row['MIK_NOURUT'],
                            'MKEMR_KODE' => $row['MKEMR_KODE'],
                            'MST_TAB_UTM_MTU_KODE' => $row['MST_TAB_UTM_MTU_KODE'],
                            'MKEMR_LABEL' => $row['MKEMR_LABEL'],
                            'MKEMR_PARENT' => $row['MKEMR_PARENT'],
                            'MKEMR_TINGKAT' => $row['MKEMR_TINGKAT'],
                            'MKEMR_NOURUT' => $row['MKEMR_NOURUT'],
                            'MKEMR_GENDER' => $row['MKEMR_GENDER'],
                            'MKEMR_JNS_USIA' => $row['MKEMR_JNS_USIA'],
                            'MKEMR_FORM_TEMPLATE' => $row['MKEMR_FORM_TEMPLATE'],
                            'MKEMR_NAMA_FILE' => $row['MKEMR_NAMA_FILE'],
                            'MKEMR_IS_INPUT_BERULANG' => $row['MKEMR_IS_INPUT_BERULANG'],
	                        'MST_SMF_MSMF_KODE' => $row['MST_SMF_MSMF_KODE'],
                        );
                    }

                    if (!$row['MIS_PARENT']) {
                        if ($row['MIS_KODE'] && empty($arrContent[$key1]['sub_kategori'][$row['MKEMR_KODE']]['label'][$row['MIS_KODE']])) {
                            $arrContent[$key1]['sub_kategori'][$row['MKEMR_KODE']]['label'][$row['MIS_KODE']] = array(
                                'MIS_KODE' => $row['MIS_KODE'],
                                'MIS_LABEL' => $row['MIS_LABEL'],
                                'MIS_TIPE_ISIAN' => $row['MIS_TIPE_ISIAN'],
                                'MIS_ALLOW_NULL' => $row['MIS_ALLOW_NULL'],
                                'MIS_IS_REF' => $row['MIS_IS_REF'],
                                'MIS_TABEL_REF' => $row['MIS_TABEL_REF'],
                                'MIS_PARENT' => $row['MIS_PARENT'],
                                'MIS_PREFIX_REF' => $row['MIS_PREFIX_REF'],
                                'MTU_KODE' => $tabKode,
                                'MKEMR_KODE' => $row['MKEMR_KODE'],
                                'MIJ_JNS_FORMULA' => $row['MIJ_JNS_FORMULA'],
                                'MIJ_FIELD_PARAM' => $row['MIJ_FIELD_PARAM'],
                                'MIJ_FIELD_FORMULA' => $row['MIJ_FIELD_FORMULA'],
                                'MIJ_IS_DISABLED' => $row['MIJ_IS_DISABLED'],
                                'MIJ_DISABLED_ENTRI' => $row['MIJ_DISABLED_ENTRI'],
                                'MIJ_ENABLED_ENTRI' => $row['MIJ_ENABLED_ENTRI'],
                                'MIJ_NULLIFIED_ENTRI' => $row['MIJ_NULLIFIED_ENTRI'],
                                'MIS_JNS_OUTPUT_FORMULA' => $row['MIS_JNS_OUTPUT_FORMULA'],
                                'MIS_TABEL_REF_PARENT' => $row['MIS_TABEL_REF_PARENT'],
                                'MIS_FIELD_PARENT' => $row['MIS_FIELD_PARENT'],
                                'MIS_PARENT_LINK' => $row['MIS_PARENT_LINK'],
                                'MIS_STATUS_LINK_CARI' => $row['MIS_STATUS_LINK_CARI'],
                                'MIS_FORMULA_LINK_CARI' => $row['MIS_FORMULA_LINK_CARI'],
								'MIS_JNS_INPUT' => $row['MIS_JNS_INPUT'],
	                            'MST_SMF_MSMF_KODE' => $row['MST_SMF_MSMF_KODE'],
                            );
                        }
                    } else {
                        if ($row['MIS_KODE'] && !empty($arrContent[$key1]['sub_kategori'][$row['MKEMR_KODE']]['label'][$row['MIS_PARENT']])) {
                            $arrContent[$key1]['sub_kategori'][$row['MKEMR_KODE']]['label'][$row['MIS_PARENT']]['sub_label'][$row['MIS_KODE']] = array(
                                'MIS_KODE' => $row['MIS_KODE'],
                                'MIS_LABEL' => $row['MIS_LABEL'],
                                'MIS_TIPE_ISIAN' => $row['MIS_TIPE_ISIAN'],
                                'MIS_ALLOW_NULL' => $row['MIS_ALLOW_NULL'],
                                'MIS_IS_REF' => $row['MIS_IS_REF'],
                                'MIS_TABEL_REF' => $row['MIS_TABEL_REF'],
                                'MIS_PARENT' => $row['MIS_PARENT'],
                                'MIS_PREFIX_REF' => $row['MIS_PREFIX_REF'],
                                'MTU_KODE' => $tabKode,
                                'MKEMR_KODE' => $row['MKEMR_KODE'],
                                'MIJ_JNS_FORMULA' => $row['MIJ_JNS_FORMULA'],
                                'MIJ_FIELD_PARAM' => $row['MIJ_FIELD_PARAM'],
                                'MIJ_FIELD_FORMULA' => $row['MIJ_FIELD_FORMULA'],
                                'MIJ_IS_DISABLED' => $row['MIJ_IS_DISABLED'],
                                'MIJ_DISABLED_ENTRI' => $row['MIJ_DISABLED_ENTRI'],
                                'MIJ_ENABLED_ENTRI' => $row['MIJ_ENABLED_ENTRI'],
                                'MIJ_NULLIFIED_ENTRI' => $row['MIJ_NULLIFIED_ENTRI'],
                                'MIS_JNS_OUTPUT_FORMULA' => $row['MIS_JNS_OUTPUT_FORMULA'],
                                'MIS_TABEL_REF_PARENT' => $row['MIS_TABEL_REF_PARENT'],
                                'MIS_FIELD_PARENT' => $row['MIS_FIELD_PARENT'],
                                'MIS_PARENT_LINK' => $row['MIS_PARENT_LINK'],
                                'MIS_STATUS_LINK_CARI' => $row['MIS_STATUS_LINK_CARI'],
                                'MIS_FORMULA_LINK_CARI' => $row['MIS_FORMULA_LINK_CARI'],
								'MIS_JNS_INPUT' => $row['MIS_JNS_INPUT'],
	                            'MST_SMF_MSMF_KODE' => $row['MST_SMF_MSMF_KODE'],
                            );
                        }
                    }
                    if ($row['MKJ_KODE'] && empty($arrContent[$key1]['sub_kategori'][$row['MKEMR_KODE']]['label'][$row['MIS_KODE']]['isi'][$row['MKJ_KODE']])) {
                        $arrContent[$key1]['sub_kategori'][$row['MKEMR_KODE']]['label'][$row['MIS_KODE']]['isi'][$row['MKJ_KODE']] = array(
                            'MKJ_KODE' => $row['MKJ_KODE'],
                            'MST_ISIAN_MIS_KODE_0' => $row['MST_ISIAN_MIS_KODE_0'],
                            'MST_KRIT_JAW_MKJ_KODE' => $row['MST_KRIT_JAW_MKJ_KODE'],
                            'MIJ_NOURUT' => $row['MIJ_NOURUT'],
                            'MKJ_SKOR' => $row['MKJ_SKOR'],
                            'MKJ_NAMA' => $row['MKJ_NAMA'],
                            'MIS_KODE' => $row['MIS_KODE'],
                            'MIS_LABEL' => $row['MIS_LABEL'],
                            'MIS_TIPE_ISIAN' => $row['MIS_TIPE_ISIAN'],
                            'MIS_ALLOW_NULL' => $row['MIS_ALLOW_NULL'],
                            'MIS_IS_REF' => $row['MIS_IS_REF'],
                            'MIS_TABEL_REF' => $row['MIS_TABEL_REF'],
                            'MIS_PARENT' => $row['MIS_PARENT'],
                            'MIS_PREFIX_REF' => $row['MIS_PREFIX_REF'],
                            'MIJ_JNS_FORMULA' => $row['MIJ_JNS_FORMULA'],
                            'MIJ_FIELD_PARAM' => $row['MIJ_FIELD_PARAM'],
                            'MIJ_FIELD_FORMULA' => $row['MIJ_FIELD_FORMULA'],
                            'MIJ_IS_DISABLED' => $row['MIJ_IS_DISABLED'],
                            'MIJ_DISABLED_ENTRI' => $row['MIJ_DISABLED_ENTRI'],
                            'MIJ_ENABLED_ENTRI' => $row['MIJ_ENABLED_ENTRI'],
                            'MIJ_NULLIFIED_ENTRI' => $row['MIJ_NULLIFIED_ENTRI'],
                            'MIS_JNS_OUTPUT_FORMULA' => $row['MIS_JNS_OUTPUT_FORMULA'],
                            'MIS_TABEL_REF_PARENT' => $row['MIS_TABEL_REF_PARENT'],
                            'MIS_FIELD_PARENT' => $row['MIS_FIELD_PARENT'],
                            'MIS_PARENT_LINK' => $row['MIS_PARENT_LINK'],
                            'MIS_STATUS_LINK_CARI' => $row['MIS_STATUS_LINK_CARI'],
                            'MIS_FORMULA_LINK_CARI' => $row['MIS_FORMULA_LINK_CARI'],
							'MIS_JNS_INPUT' => $row['MIS_JNS_INPUT'],
	                        'MST_SMF_MSMF_KODE' => $row['MST_SMF_MSMF_KODE'],
                        );
                    }
                }
            }
        }
        /* echo '<pre>';
          print_r($arrContent);
          die; */
        return $arrContent;
    }

}
// ------------------------------------------------------------------------

/**
 * Tabs drawer
 *
 * This function creates div contents of primary tabs
 *
 * @access	public
 * @param	string: tab utama ID
 * @return	html
 */
if (!function_exists('drawKategoriContent')) {

    function drawKategoriContent($tabKode) {
        $ci = &get_instance();
        // get array data
        $arrContent = buildMapDataToArray($tabKode);

        $i = 0;
        $html = '';
        $html .= '<style>';
        $html .= '#generatedFormContainer .tab-pane table.fields-container {table-layout: fixed; width: 100%;}';
        $html .= '#generatedFormContainer .tab-pane table.fields-container td {min-height: 22px; line-height: 16px; vertical-align: top;}';
        $html .= '#generatedFormContainer .tab-pane table.fields-container td.fLabel {width: 120px;}';
        $html .= '#generatedFormContainer .tab-pane h4 {margin-top: 8px;}';
        $html .= '#generatedFormContainer .input-append {margin-bottom: 1px !important;}';
        $html .= '#generatedFormContainer .add-on {margin-top: 0px !important;}';
        $html .= '</style>';

        $html .= '<ul class="nav nav-tabs nav-well" style="display: inline-flex;">';
        foreach ($arrContent as $row) {
            $html .= '<li class="' . ($i == 0 ? 'active' : '') . ' tab_kode_' . $tabKode . '"><a href="#tab_kategori_' . $row['MKEMR_KODE'] . '" id="lnk_tab_kategori_' . $row['MKEMR_KODE'] . '" data-smf="' . $row['MST_SMF_MSMF_KODE'] . '" data-toggle="tab" style="text-align: center;" data-gender="' . $row['MKEMR_GENDER'] . '" data-jenis-usia="' . $row['MKEMR_JNS_USIA'] . '">' . $row['MKEMR_LABEL'] . ' </a></li>';
            $i++;

            if ($row['MKEMR_IS_INPUT_BERULANG'] == 1) {
                $html .= '<li class="link_for_next_' . $tabKode . '"></li>';
                $html .= '<li><a data-id-tab="' . $tabKode . '" class="tambah_tab_kategori"><i class="fa fa-plus"></i>&nbsp;Tambah</a></li>';
            }
        }
        $html .= '</ul>';
        $html .= '<div class="tab-content well">';
        $i = 0;
        
        foreach ($arrContent as $row) {
            $html .= '<div class="tab-pane' . ($i == 0 ? ' active' : '') . '" id="tab_kategori_' . $row['MKEMR_KODE'] . '" data-gender="' . $row['MKEMR_GENDER'] . '" data-jenis-usia="' . $row['MKEMR_JNS_USIA'] . '">';
            if ($row['MKEMR_FORM_TEMPLATE'] == 1) {


                if (!empty($row['sub_kategori'])) {
                    /*
                     * ARRAY LEVEL 1 HAVE SUB_KATEGORI(S)
                     */
                    $arrSubKategori = replaceArrKeys($row['sub_kategori']);
                    $countSubKategori = count($arrSubKategori);

                    for ($j = 0; $j < $countSubKategori; $j++) {
                        if ($arrSubKategori[$j]['MKEMR_FORM_TEMPLATE'] == 2) {
                            //table coming soon
                        } else if ($arrSubKategori[$j]['MKEMR_FORM_TEMPLATE'] == 3) {

                            if (!empty($arrSubKategori[$j]['MKEMR_NAMA_FILE'])) {
                                $arrLabel = array();
                                if (!empty($row['label'])) {
                                    $arrLabel = replaceArrKeys($row['label']);
                                }
                                $html .= $ci->load->view($arrSubKategori[$j]['MKEMR_NAMA_FILE'], array('label' => $arrLabel), TRUE);
                            }
                        } else {
                            if (!empty($arrSubKategori[$j]['label'])) {

                                $arrLabel = replaceArrKeys($arrSubKategori[$j]['label']);
                                $countLabel = count($arrLabel);
                                $setengah = ceil($countLabel / 2);
                                $html .= '<h4>' . $arrSubKategori[$j]['MKEMR_LABEL'] . '</h4>';
                                $html .= '<hr>';

                                $html .= '<div class="row-fluid">';
                                $html .= '<div class="span6">';
                                $html .= drawFieldsTable($arrLabel, 0, $setengah);
                                $html .= '</div>'; // end of class span6
                                /*
                                 * BEGIN OF RIGHT POSITIONED TABLE
                                 */
                                $html .= '<div class="span6">';
                                $html .= drawFieldsTable($arrLabel, $setengah, $countLabel);
                                $html .= '</div>'; // end of class span6

                                $html .= '</div>'; // end of class row-fluid
                            }
                        }
                    }
                    //$html .= '</div>';
                } else {
                    /*
                     * ARRAY LEVEL 1 HAVE NO SUB_KATEGORI
                     */
                    if (!empty($row['label'])) {
                        $arrLabel = replaceArrKeys($row['label']);
                        $countLabel = count($arrLabel);
                        $setengah = ceil($countLabel / 2);

                        $html .= '<h4>' . $row['MKEMR_LABEL'] . '</h4>';
                        $html .= '<hr>';
                        $html .= '<div class="row-fluid">';
                        /*
                         * BEGIN OF LEFT POSITIONED TABLE
                         */
                        $html .= '<div class="span6">';
                        $html .= drawFieldsTable($arrLabel, 0, $setengah);
                        $html .= '</div>'; // end of class span6
                        /*
                         * BEGIN OF RIGHT POSITIONED TABLE
                         */
                        $html .= '<div class="span6">';
                        $html .= drawFieldsTable($arrLabel, $setengah, $countLabel);
                        $html .= '</div>'; // end of class span6

                        $html .= '</div>'; // end of class row-fluid
                    }
                }
            } else if ($row['MKEMR_FORM_TEMPLATE'] == 2) {
                //
            } else if ($row['MKEMR_FORM_TEMPLATE'] == 3) {

                if (!empty($row['sub_kategori'])) {
                    $arrSubKategori = replaceArrKeys($row['sub_kategori']);
                    for ($i = 0; $i < count($arrSubKategori); $i++) {
                        if (!empty($arrSubKategori[$i]['MKEMR_NAMA_FILE'])) {

                            $html .= $ci->load->view($arrSubKategori[$i]['MKEMR_NAMA_FILE'], '', TRUE);
                        }
                    }
                } else {
                    if (!empty($row['MKEMR_NAMA_FILE'])) {
                        $arrLabel = array();
                        if (!empty($row['label'])) {
                            $arrLabel = replaceArrKeys($row['label']);
                        }
                        $html .= $ci->load->view($row['MKEMR_NAMA_FILE'], array('label' => $arrLabel), TRUE);
                    }
                }
            } else {
                //
            }
            $html .= '</div>'; // end of div tab-pane

            if ($row['MKEMR_IS_INPUT_BERULANG'] == 1) {
                $html .= '<div id="div_for_next_' . $tabKode . '"></div>'; // empty div used to replaced by new dynamic category tab.
            }

            $i++;
        }
        $html .= '</div>';
        return $html;
    }

}
// ------------------------------------------------------------------------

/**
 * array keys replacer
 *
 * This function replace keys of array to ordered number. start from 0
 *
 * @access  public
 * @param   array
 * @return  array
 */
if (!function_exists('replaceArrKeys')) {

    function replaceArrKeys($arrData = array()) {
        $keys = array();
        $countData = count($arrData);
        for ($i = 0; $i < $countData; $i++) {
            array_push($keys, $i);
        }
        return array_combine($keys, $arrData);
    }

}
// ------------------------------------------------------------------------

/**
 * Fields container drawer
 *
 * This function draw table to placing the input fields and styling the positions each of them
 *
 * @access	public
 * @param	array of data['label']
 * @return	html
 */
if (!function_exists('drawFieldsTable')) {

    function drawFieldsTable($arrMainLabel = array(), $iStart = 0, $iStop = 0, $tabNumber = 1) {

        $html = '';
        $html .= '<table class="fields-container">';
        $length = 0;

        for ($i = $iStart; $i < $iStop; $i++) {
            if (empty($arrMainLabel[$i]['sub_label'])) {
                if (!empty($arrMainLabel[$i]['MIS_LABEL']) && $length < strlen($arrMainLabel[$i]['MIS_LABEL'])) {
                    $length = strlen($arrMainLabel[$i]['MIS_LABEL']);
                }
            }
        }

        $attr = '';
        if ($length <= 20) {
            $attr = 'fLabel';
        }

        for ($i = $iStart; $i < $iStop; $i++) {
            $html .= '<tr>';
            if (!empty($arrMainLabel[$i]['sub_label'])) {
                $countSubLabel = count($arrMainLabel[$i]['sub_label']);
                $arrSubLabel = replaceArrKeys($arrMainLabel[$i]['sub_label']);
                $html .= '<td class="td_label">';
                $html .= $arrMainLabel[$i]['MIS_LABEL'];
                $html .= '</td>';
                $html .= '<td class="td_isian">';

                for ($j = 0; $j < $countSubLabel; $j++) {
                    if (empty($arrSubLabel[$j]['isi'])) {
                        //td untuk next sub label
                        if ($j > 0) {
                            $html .= '</tr>';
                            $html .= '<tr>';
                            $html .= '<td></td><td>';
                        }
                        $html .= $arrSubLabel[$j]['MIS_LABEL'] . '&nbsp;';
                    }
                    $html .= drawInputField($arrSubLabel[$j], $countSubLabel, $tabNumber);
                }
                $html .= '</td>';
            } else {
                $html .= '<td class="' . $attr . ' td_label">';
                $html .=!empty($arrMainLabel[$i]['MIS_LABEL']) ? $arrMainLabel[$i]['MIS_LABEL'] : '';
                $html .= '</td>';
                $html .= '<td class="td_isian">';
                $html .= drawInputField($arrMainLabel[$i], 1, $tabNumber);
                $html .= '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</table>';
        return $html;
    }

}
// ------------------------------------------------------------------------

/**
 * Fields input drawer
 *
 * This function determine the field input based on sent type's from array
 *
 * @access	public
 * @param	array of data['label']
 * @param	child counter
 * @return	html
 */
if (!function_exists('drawInputField')) {

    function drawInputField($arrLabel = array(), $countChildsLabel = 1, $tabNumber = 1) {
        /*
         * "1"=textbox, "2"=listbox, "3"=radiobox, "4"=combobox, "5"= checkbox, "6"=textarea, "7"=tanggal, "8"=jam, "9"=select2
         */
        $html = '';
        $kodeTab = !empty($arrLabel['MTU_KODE']) ? $arrLabel['MTU_KODE'] : NULL;
        $kodeKategori = !empty($arrLabel['MKEMR_KODE']) ? $arrLabel['MKEMR_KODE'] : NULL;
        $kodeIsian = !empty($arrLabel['MIS_KODE']) ? $arrLabel['MIS_KODE'] : NULL;
        //$label = $arrLabel['MIS_LABEL'];
        $tipeIsian = !empty($arrLabel['MIS_TIPE_ISIAN']) ? $arrLabel['MIS_TIPE_ISIAN'] : NULL;
        $allowNull = !empty($arrLabel['MIS_ALLOW_NULL']) ? $arrLabel['MIS_ALLOW_NULL'] : NULL;
        $isRef = $arrLabel['MIS_IS_REF'];
        $tabelPrefix = !empty($arrLabel['MIS_PREFIX_REF']) ? $arrLabel['MIS_PREFIX_REF'] : NULL;
        $tabelRef = !empty($arrLabel['MIS_TABEL_REF']) ? $arrLabel['MIS_TABEL_REF'] : NULL;
        $tabelRefParent = !empty($arrLabel['MIS_TABEL_REF_PARENT']) ? $arrLabel['MIS_TABEL_REF_PARENT'] : NULL;
        $fieldRefParent = !empty($arrLabel['MIS_FIELD_PARENT']) ? $arrLabel['MIS_FIELD_PARENT'] : NULL;
        $fieldParentLink = !empty($arrLabel['MIS_PARENT_LINK']) ? $arrLabel['MIS_PARENT_LINK'] : NULL;
        $fieldIsManualLinkSearch = !empty($arrLabel['MIS_STATUS_LINK_CARI']) ? intval($arrLabel['MIS_STATUS_LINK_CARI']) : 0;
        $fieldUrlLinkSearch = !empty($arrLabel['MIS_FORMULA_LINK_CARI']) ? $arrLabel['MIS_FORMULA_LINK_CARI'] : NULL;
        $jenisInputKarakter = !empty($arrLabel['MIS_JNS_INPUT']) ? $arrLabel['MIS_JNS_INPUT'] : NULL;
        $elmWidth = floor(100 / ($countChildsLabel * 2));
		$defaultMaxLength = 1000;

        /*
         *  posted data format: input_00001_00001_00001
         *
         * index 1 - kode tab utama
         * index 2 - kode kategori
         * index 3 - kode isian (label)
         * index 4 (jika ada) - kode jawaban
         * index 5 (jika ada - format tabel file) - baris ke, dalam tabel
         * index 6 (jika ada - format tabel file) - kolom ke, dalam tabel - mengacu ke ref_waktu_pemeriksaan
         * index 7 (jika ada) - sequence duplicated tab
         */

        //$elmName = $kodeTab . '_' . $kodeKategori . '_' . $kodeIsian . '_null_null_null_' . $tabNumber;
        $elmName = $kodeTab . '_' . $kodeKategori . '_' . $kodeIsian;
        $class = '';
        $isReadonly = !empty($arrLabel['MIJ_IS_DISABLED']) ? $arrLabel['MIJ_IS_DISABLED'] : '';

        $formulaType = $arrLabel['MIJ_JNS_FORMULA'];
        $formulaSource = $arrLabel['MIJ_FIELD_PARAM'];
        $formulaTarget = $arrLabel['MIJ_FIELD_FORMULA'];
        $formulaOutputType = !empty($arrLabel['MIS_JNS_OUTPUT_FORMULA']) ? $arrLabel['MIS_JNS_OUTPUT_FORMULA'] : '2'; // set default value to 2 [1: array 2: string]
        $resetField = $arrLabel['MIJ_NULLIFIED_ENTRI'];
        $disabledField = $arrLabel['MIJ_DISABLED_ENTRI'];
        $enabledField = $arrLabel['MIJ_ENABLED_ENTRI'];
        $alwaysDisabled = $arrLabel['MIJ_IS_DISABLED'];

        // check for the child of dropdown mis_kode
        $ci = & get_instance();
        $ci->load->model(array('askep/askep_rawat_inap_model'));

        $paramsDropdownTarget = array(
            'currentKodeIsian' => $kodeIsian
        );
        $optionTarget = $ci->askep_rawat_inap_model->dbGetKodeIsianTarget($paramsDropdownTarget);


        if ($countChildsLabel > 1) {
            $addStyle = 'width: ' . $elmWidth . '%;';
            $addStyle = 'float:right;';
        } else {
            $addStyle = '';
        }

        if ($allowNull == 1) {
            $required = '';
        } else {
            $required = 'required';
        }

        if ($isReadonly != 1) {
            $readonly = '';
        } else {
            $readonly = 'readonly';
        }

        if ($tipeIsian == 0) {
            $html .= '<span class="label-header"></span>';
        } else if ($tipeIsian == 10) {
            $html .= '<span class="label-header"></span>';
        } elseif ($tipeIsian == 2 || $tipeIsian == 4 || $tipeIsian == 6 || $tipeIsian == 9) {
            $ci = &get_instance();
            $ci->load->model('askep/askep_rawat_inap_model');
            if (!empty($isRef) && !empty($tabelRef)) {
                if ($tipeIsian != 9) {
                    $optionData = $ci->askep_rawat_inap_model->getOptRefData($tabelRef, $tabelPrefix);
                    $options = '<option value="">--</option>';
                    if ($optionData->num_rows() > 0) {
                        // ref parent kosong -> generate data dropdown
                        if (empty($tabelRefParent)) {

                            foreach ($optionData->result_array() as $row) {
                                $attrDataSkor = "";
                                if(isset($row['SKOR']) && $row['SKOR'] !== '') {
                                    $attrDataSkor = 'data-skor="' . $row['SKOR'] . '"';
                                }
                                $options .= '<option value="' . $row[$tabelPrefix . 'KODE'] . '" ' . $attrDataSkor . '>' . $row[$tabelPrefix . 'NAMA'] . '</option>';
                            }
                        }
                    }
                }
            } else {
                if (!empty($arrLabel['isi'])) {
                    $options = '';
                    foreach ($arrLabel['isi'] as $isiKey => $isiValue) {
                        $attrDataSkor = "";
                        if(isset($isiValue['MKJ_SKOR']) && $isiValue['MKJ_SKOR'] !== '') {
                            $attrDataSkor = 'data-skor="' . $isiValue['MKJ_SKOR'] . '"';
                        }
                        $options .= '<option value="' . $isiValue['MKJ_KODE'] . '" data-urutan="' . $isiValue['MIJ_NOURUT'] . '" ' . $attrDataSkor . '>' . $isiValue['MKJ_NAMA'] . '</option>';
                    }
                } else {
                    $options = '<option value="">--</option>';
                }
            }
            $dataParamsType = 1; // flag to detect formula params source type MIS_KODE || MKJ_KODE in QUERY
            if ($tipeIsian == 2) {
                $html .= '<select multiple="multiple" id="input_' . $elmName . '" name="ATFields[input_' . $elmName . ']" data-formula-type="' . $formulaType . '" data-formula-source="' . $formulaSource . '" data-formula-target="' . $formulaTarget . '" data-formula-output-type="' . $formulaOutputType . '" data-reset-field="' . $resetField . '" data-disabled-field="' . $disabledField . '" data-enabled-field="' . $enabledField . '" data-always-disabled="' . $alwaysDisabled . '" data-params-type="' . $dataParamsType . '" data-option-target-link="' . $optionTarget . '" style="' . $addStyle . '"' . $required . ' ' . $readonly . '>&nbsp;';
                $html .= $options;
                $html .= '</select>';
            } else if ($tipeIsian == 4) {
                $html .= '<select id="input_' . $elmName . '" name="ATFields[input_' . $elmName . ']" data-formula-type="' . $formulaType . '" data-formula-source="' . $formulaSource . '" data-formula-target="' . $formulaTarget . '" data-formula-output-type="' . $formulaOutputType . '" data-reset-field="' . $resetField . '" data-disabled-field="' . $disabledField . '" data-enabled-field="' . $enabledField . '" data-always-disabled="' . $alwaysDisabled . '" data-params-type="' . $dataParamsType . '" data-option-target-link="' . $optionTarget . '" style="' . $addStyle . '"' . $required . ' ' . $readonly . '>&nbsp;';
                $html .= $options;
                $html .= '</select>';
            } else if ($tipeIsian == 9) {
                if ($fieldIsManualLinkSearch == 0) {
                    $html .= '<select id="input_' . $elmName . '" name="ATFields[input_' . $elmName . ']" data-formula-type="' . $formulaType . '" data-formula-source="' . $formulaSource . '" data-formula-target="' . $formulaTarget . '" data-formula-output-type="' . $formulaOutputType . '" data-reset-field="' . $resetField . '" data-disabled-field="' . $disabledField . '" data-enabled-field="' . $enabledField . '" data-always-disabled="' . $alwaysDisabled . '" data-params-type="' . $dataParamsType . '" data-option-target-link="' . $optionTarget . '" style="' . $addStyle . '"' . $required . ' ' . $readonly . '>&nbsp;';
                    $options = '';
                    $optionData = $ci->askep_rawat_inap_model->runSelfFormulaQuery($kodeIsian);
                    if ($optionData->num_rows() > 0) {
                        foreach ($optionData->result_array() as $row) {
                            $options .= '<option value="' . $row['ID'] . '">' . $row['TEXT'] . '</option>';
                        }
                    }
                    $html .= $options;
                    $html .= '</select>';
                    $html .= '<script>';
                    $html .= "$(document).ready(function() { $('#input_" . $elmName . "').select2(); });";
                    $html .= '</script>';
                } else {
                    $addStyle .= " max-width:200px;";
                    $html .= '<input type="hidden" id="input_' . $elmName . '" name="ATFields[input_' . $elmName . ']" data-formula-type="' . $formulaType . '" data-formula-source="' . $formulaSource . '" data-formula-target="' . $formulaTarget . '" data-formula-output-type="' . $formulaOutputType . '" data-reset-field="' . $resetField . '" data-disabled-field="' . $disabledField . '" data-enabled-field="' . $enabledField . '" data-always-disabled="' . $alwaysDisabled . '" data-params-type="' . $dataParamsType . '" data-option-target-link="' . $optionTarget . '" style="' . $addStyle . '"' . $required . ' ' . $readonly . '>&nbsp;';
                    $html .= '<script>';
                    $html .= "$(document).ready(function() { $('#input_" . $elmName . "').select2({
                                minimumInputLength: 3,
                                ajax: {
                                    url: '" . site_url($fieldUrlLinkSearch) . "',
                                    dataType: 'json',
                                    data: function(term, page) {
                                        return {
                                            q: term
                                        };
                                    },
                                    results: function(data, page) {
                                        return {results: data};
                                    }
                                }
                            });
                            });";
                    $html .= '</script>';
                }
            } else {
                $addStyle .= ' resize: none;';
                $html .= '<textarea id="input_' . $elmName . '" name="ATFields[input_' . $elmName . ']" data-formula-type="' . $formulaType . '" data-formula-source="' . $formulaSource . '" data-formula-target="' . $formulaTarget . '" data-formula-output-type="' . $formulaOutputType . '" data-reset-field="' . $resetField . '" data-disabled-field="' . $disabledField . '" data-enabled-field="' . $enabledField . '" data-always-disabled="' . $alwaysDisabled . '" data-params-type="' . $dataParamsType . '" data-option-target="' . $optionTarget . '" style="' . $addStyle . '" maxlength="' . $defaultMaxLength . '" ' . $required . ' ' . $readonly . '></textarea>&nbsp;';
            }

            // add hidden field to each field
            $html .= '<input type="hidden" id="hidden_' . $elmName . '" name="ATFields[hidden_' . $elmName . ']" >';
        } else {
            if (!empty($arrLabel['isi'])) {
                $dataParamsType = 2; // flag to detect formula params source type MIS_KODE || MKJ_KODE in QUERY
                $countIsi = count($arrLabel['isi']);
                $arrIsi = replaceArrKeys($arrLabel['isi']);
                for ($i = 0; $i < $countIsi; $i++) {
                    $inputName = $elmName . '_' . $arrIsi[$i]['MKJ_KODE'];
                    switch ($arrIsi[$i]['MIS_TIPE_ISIAN']) {
                        case 1:
                            $type = 'text';
                            break;
                        case 3:
                            $type = 'radio';
                            $inputName = $elmName;
                            break;
                        case 5:
                            $type = 'checkbox';
                            break;
                        default:
                            $type = 'text';
                            break;
                    }
                    if ($arrIsi[$i]['MIS_ALLOW_NULL'] == 1) {
                        $required = '';
                    } else {
                        $required = 'required';
                    }

                    if (empty($arrIsi[$i]['MIS_IS_DISABLED']) || $arrIsi[$i]['MIS_IS_DISABLED'] != 1) {
                        $readonly = '';
                    } else {
                        $readonly = 'readonly';
                    }

                    $formulaOutputTypeSub = !empty($arrIsi[$i]['MIS_JNS_OUTPUT_FORMULA']) ? $arrIsi[$i]['MIS_JNS_OUTPUT_FORMULA'] : '2'; // set default value to 2 [1: array 2: string]

                    $html .= '<label style="float: left; padding-bottom: 4px;"><input type="' . $type . '" id="input_' . $elmName . '_' . $arrIsi[$i]['MKJ_KODE'] . '" name="ATFields[input_' . $inputName . ']" value="' . $arrIsi[$i]['MKJ_KODE'] . '" data-formula-type="' . $arrIsi[$i]['MIJ_JNS_FORMULA'] . '" data-formula-source="' . $arrIsi[$i]['MIJ_FIELD_PARAM'] . '" data-formula-target="' . $arrIsi[$i]['MIJ_FIELD_FORMULA'] . '" data-formula-output-type="' . $formulaOutputTypeSub . '" data-reset-field="' . $arrIsi[$i]['MIJ_NULLIFIED_ENTRI'] . '" data-disabled-field="' . $arrIsi[$i]['MIJ_DISABLED_ENTRI'] . '" data-enabled-field="' . $arrIsi[$i]['MIJ_ENABLED_ENTRI'] . '" data-always-disabled="' . $arrIsi[$i]['MIJ_IS_DISABLED'] . '" data-params-type="' . $dataParamsType . '" style="' . $addStyle . '"' . $required . ' ' . $readonly . '>&nbsp;' . $arrIsi[$i]['MKJ_NAMA'] . '&nbsp;&nbsp;&nbsp;</label>';

                    // add hidden field to each field
                    $html .= '<input type="hidden" id="hidden_' . $elmName . '_' . $arrIsi[$i]['MKJ_KODE'] . '" name="ATFields[hidden_' . $inputName . ']">';
                }
            } else {
                $dataParamsType = 1; // flag to detect formula params source type MIS_KODE || MKJ_KODE in QUERY
                switch ($tipeIsian) {
                    case 1:
                        $type = 'text';
                        break;
                    case 3:
                        $type = 'radio';
                        break;
                    case 5:
                        $type = 'checkbox';
                        break;
                    default:
                        $type = 'text';
                        break;
                }
                if ($tipeIsian == 7 || $tipeIsian == 8) {
                    $addStyle .= '';
                    // $addStyle .= 'top: 5px;';
                    $class .= 'input-small';

                    if ($tipeIsian == 7) {
                        $divDateClass = 'date';
                        $class .= ' date-masked';
                    } else {
                        $divDateClass = 'time';
                        $class .= ' time-masked';
                    }
                    $html .= '<div id="' . $divDateClass . '_' . $elmName . '" class="input-append ' . $divDateClass . '">';
                }
				
				// determine input elm (1) number OR (2) character by adding class to the elm (js inputmask purpose)
				if(!empty($jenisInputKarakter)) {
					if($jenisInputKarakter == '1') {
						$class .= ' at-input-number';
					}
				}

                $attrDataSkor = "";
                if(isset($arrLabel['MKJ_SKOR']) && $arrLabel['MKJ_SKOR'] !== '') {
                    $attrDataSkor = 'data-skor="' . $arrLabel['MKJ_SKOR'] . '"';
                }
                $html .= '<input type="' . $type . '" id="input_' . $elmName . '" class="' . $class . '" name="ATFields[input_' . $elmName . ']" data-formula-type="' . $arrLabel['MIJ_JNS_FORMULA'] . '" data-formula-source="' . $arrLabel['MIJ_FIELD_PARAM'] . '" data-formula-target="' . $arrLabel['MIJ_FIELD_FORMULA'] . '" data-formula-output-type="' . $formulaOutputType . '" data-reset-field="' . $arrLabel['MIJ_NULLIFIED_ENTRI'] . '" data-disabled-field="' . $arrLabel['MIJ_DISABLED_ENTRI'] . '" data-enabled-field="' . $arrLabel['MIJ_ENABLED_ENTRI'] . '" data-always-disabled="' . $arrLabel['MIJ_IS_DISABLED'] . '" data-params-type="' . $dataParamsType . '" ' . $attrDataSkor . ' style="' . $addStyle . '" maxlength="' . $defaultMaxLength . '" ' . $required . ' ' . $readonly . '>&nbsp;';
				
                if ($tipeIsian == 7 || $tipeIsian == 8) {
                    $html .= '<span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                              </span>
                            </div>';
                }

                // add hidden field to each field
                $html .= '<input type="hidden" id="hidden_' . $elmName . '" name="ATFields[hidden_' . $elmName . ']">';
            }
        }
        return $html;
    }

}
// ------------------------------------------------------------------------

/**
 * options for alasan batal
 *
 * This function return options for alasan batal dropdown by RALS_RJTRANS_KODE
 *
 * @access	public
 * @param	RALS_RJTRANS_KODE
 * @param	attributes for select element
 * @return	void
 */
if (!function_exists('showDropdownAlasanBatalByTransKode')) {

    function showDropdownAlasanBatalByTransKode($jnsTransKode = NULL, $attr = 'id="selectAlasanBatal" name="alasanBatal"') {
        $ci = & get_instance();
        $ci->load->model('askep/askep_rawat_inap_model');

        $dataAlasan = $ci->askep_rawat_inap_model->getAlasanBatalByJenisTransKode($jnsTransKode);
        $options = '';
        echo '<select ' . $attr . '>';
        if ($dataAlasan->num_rows() > 0) {
            foreach ($dataAlasan->result() as $row) {
                $options .= '<option value="' . $row->RALS_KODE . '">' . $row->RALS_NAMA . '</option>';
            }
        } else {
            $options = '<option value="">--data kosong--</option>';
        }
        echo $options;
        echo '</select>';
    }

}
// ------------------------------------------------------------------------

/**
 * load data from table: TRANS_ISIAN_PASIEN
 *
 * This function return array data in certain format by idKunjungan and kodeTabUtama
 *
 * @access	public
 * @param	idKunjungan
 * @param	kodeTabUtama
 * @return	array with index: success, dataIsian, dataStatusVerifikasi
 */
if (!function_exists('loadDataIsian')) {

    function loadDataIsian($idKunjungan, $kodeTabUtama = NULL) {
        $ci = &get_instance();
        $ci->load->model(array('askep/askep_rawat_inap_model'));

        $success = false;
        $dataIsian = array();
        $dataStatusVerifikasi = array();

        $retval = array(
            'success' => $success,
            'dataIsian' => $dataIsian,
            'dataStatusVerifikasi' => $dataStatusVerifikasi,
        );

        if (!empty($idKunjungan)) {

            $isian = $ci->askep_rawat_inap_model->getDataIsian($idKunjungan, $kodeTabUtama);
            if ($isian->num_rows() > 0) {

                $arrColsData = array();
                $tmpMisParent = NULL;
                $arrMapData = array();
                $i = 0;
                foreach ($isian->result() as $row) {
                    if ($row->TIP_URUTAN_ISIAN == NULL) {
                        $arrMapData['templateData'][] = array(
                            'isi' => $row->TIP_VALUE,
                            'kodeTabUtama' => $row->MTU_KODE,
                            'kodeKategori' => $row->MKEMR_KODE,
                            'kodeIsian' => $row->MIS_KODE,
                            'kodeJawaban' => $row->MKJ_KODE, // can be empty
                            'userUpdate' => $row->TIP_USERUPDATE,
                            'kodeSeqKategori' => $row->TIP_SEQ_KATEGORI,
                            'tipeIsian' => $row->MIS_TIPE_ISIAN
                        );
                    } else {
                        $misParent = $row->MIS_PARENT;
                        $misFormula = $row->MIS_FORMULA;
                        $optionsData = array();

                        if (!empty($misFormula)) {
                            $optionsData = $ci->askep_rawat_inap_model->runFormulaQueryResultArray($misFormula, array($row->TIP_URUTAN_ISIAN));
                        }

                        if ($tmpMisParent != $misParent) {
                            $i = 0;
                        }

                        if ($misParent != NULL && empty($arrColsData['tableData'][$misParent])) {
                            $arrColsData['tableData'][$misParent]['data'][$i][] = array(
                                'isi' => !empty($row->TIP_VALUE) ? $row->TIP_VALUE : '',
                                'kodeTabUtama' => $row->MTU_KODE,
                                'kodeKategori' => $row->MKEMR_KODE,
                                'kodeIsian' => $row->MIS_KODE,
                                'kodeJawaban' => $row->MKJ_KODE, // can be empty
                                'noUrut' => $row->TIP_URUTAN_ISIAN, // can be empty
                                'urutanHariRawat' => $row->RWP_URUTAN, // can be empty
                                'optionsData' => $optionsData, // can be empty
                                'userUpdate' => $row->TIP_USERUPDATE,
                                'kodeSeqKategori' => $row->TIP_SEQ_KATEGORI,
                                'tipeIsian' => $row->MIS_TIPE_ISIAN
                            );
                        }

                        if ($tmpMisParent == $misParent) {
                            //$arrColsData['tableData'][$misParent]['rows'] = intval($row->TIP_URUTAN_ISIAN) + 1;

                            if ($i != $row->TIP_URUTAN_ISIAN) {
                                $i = $row->TIP_URUTAN_ISIAN;
                            }
                            $arrColsData['tableData'][$misParent]['data'][$i][] = array(
                                'isi' => !empty($row->TIP_VALUE) ? $row->TIP_VALUE : '',
                                'kodeTabUtama' => $row->MTU_KODE,
                                'kodeKategori' => $row->MKEMR_KODE,
                                'kodeIsian' => $row->MIS_KODE,
                                'kodeJawaban' => $row->MKJ_KODE, // can be empty
                                'noUrut' => $row->TIP_URUTAN_ISIAN, // can be empty
                                'urutanHariRawat' => $row->RWP_URUTAN, // can be empty
                                'optionsData' => $optionsData, // can be empty
                                'userUpdate' => $row->TIP_USERUPDATE,
                                'kodeSeqKategori' => $row->TIP_SEQ_KATEGORI,
                                'tipeIsian' => $row->MIS_TIPE_ISIAN
                            );
                        } else {
                            $tmpMisParent = $misParent;
                        }
                    }
                }

                $dataIsian = array_merge($arrMapData, $arrColsData);
                $success = true;
            }

            /*
             * DATA VERIFIKASI
             */
            $statusVerifikasi = $ci->askep_rawat_inap_model->getDataStatusVerifikasi($idKunjungan);
            if ($statusVerifikasi->num_rows() > 0) {
                foreach ($statusVerifikasi->result() as $row) {
                    $dataStatusVerifikasi[] = array(
                        'kodeTabUtama' => $row->MST_TAB_UTM_MTU_KODE,
                        'userVerif' => $row->TVI_USER_VERIF,
                        'userVerifText' => $row->MPG_NAMA,
                        'tglVerif' => $row->TVI_TGL_VERIF,
                    );
                }
            }
            $retval = array(
                'success' => $success,
                'dataIsian' => $dataIsian,
                'dataStatusVerifikasi' => $dataStatusVerifikasi,
            );
        }
        return $retval;
    }

}

/**
 * to retrieve option text from table
 *
 * This function can be used to retrieve option text from table. rules: col[0]: primary key of table, col[1]: text to be retieved
 *
 * @access	public
 * @param	namaTabel
 * @param	kodeOpsi
 * @return	string/text
 */
if (!function_exists('getOptionTextByKodeTabel')) {

    function getOptionTextByKodeTabel($namaTabel, $kodeOpsi, $optIndexKolom = array('colNameKode' => '', 'colNameText' => '')) {
        $ci = & get_instance();

        $fields = $ci->db->list_fields($namaTabel); // get the columns from db with reverse direction at the output
        $countFields = count($fields);

        if (empty($optIndexKolom['colNameKode'])) {
            $kolomKode = $fields[$countFields - 1];
        } else {
            $kolomKode = $optIndexKolom['colNameKode'];
        }

        if (empty($optIndexKolom['colNameText'])) {
            $kolomNama = $fields[$countFields - 2];
        } else {
            $kolomNama = $optIndexKolom['colNameText'];
        }

        $ci->db->select($kolomKode);
        $ci->db->select($kolomNama);
        $result = $ci->db->get_where($namaTabel, array($kolomKode => $kodeOpsi));

        $strReturn = array($kolomNama => '');
        if ($result->num_rows() > 0) {
            $strReturn = $result->row_array();
        }

        return $strReturn[$kolomNama];
    }

}

/**
 * Tabs drawer
 *
 * This function creates the duplicate div contents of primary tabs and tab link
 *
 * @access  public
 * @param   string: tab utama ID
 * @return  array
 */
if (!function_exists('drawKategoriContentDuplicate')) {

    function drawKategoriContentDuplicate($tabKode, $tabNumber = '2') {
        $ci = &get_instance();
        // get array data
        $arrContent = buildMapDataToArray($tabKode);

        $i = 0;
        $html = '';
        foreach ($arrContent as $row) {
            $html .= '<li><a class="tab_kode_' . $tabKode . '" href="#tab_kategori_' . $row['MKEMR_KODE'] . '_' . $tabNumber . '" id="lnk_tab_kategori_' . $row['MKEMR_KODE'] . '_' . $tabNumber . '" data-toggle="tab" style="text-align: center;" data-gender="' . $row['MKEMR_GENDER'] . '" data-jenis-usia="' . $row['MKEMR_JNS_USIA'] . '">' . $row['MKEMR_LABEL'] . ' ' . $tabNumber . '</a></li>';
            $i++;

            if ($row['MKEMR_IS_INPUT_BERULANG'] == 1) {
                $html .= '<li class="link_for_next_' . $tabKode . '"></li>';
            }
        }
        $data['tablink'] = $html;

        $i = 0;
        $html = '';
        foreach ($arrContent as $row) {
            $html .= '<div class="tab-pane" id="tab_kategori_' . $row['MKEMR_KODE'] . '_' . $tabNumber . '" data-gender="' . $row['MKEMR_GENDER'] . '" data-jenis-usia="' . $row['MKEMR_JNS_USIA'] . '">';
            if ($row['MKEMR_FORM_TEMPLATE'] == 1) {


                if (!empty($row['sub_kategori'])) {
                    /*
                     * ARRAY LEVEL 1 HAVE SUB_KATEGORI(S)
                     */
                    $arrSubKategori = replaceArrKeys($row['sub_kategori']);
                    $countSubKategori = count($arrSubKategori);

                    for ($j = 0; $j < $countSubKategori; $j++) {
                        if ($arrSubKategori[$j]['MKEMR_FORM_TEMPLATE'] == 2) {
                            //table coming soon
                        } else if ($arrSubKategori[$j]['MKEMR_FORM_TEMPLATE'] == 3) {

                            if (!empty($arrSubKategori[$j]['MKEMR_NAMA_FILE'])) {
                                $arrLabel = array();
                                if (!empty($row['label'])) {
                                    $arrLabel = replaceArrKeys($row['label']);
                                }
                                $html .= $ci->load->view($arrSubKategori[$j]['MKEMR_NAMA_FILE'], array('label' => $arrLabel), TRUE);
                            }
                        } else {
                            if (!empty($arrSubKategori[$j]['label'])) {

                                $arrLabel = replaceArrKeys($arrSubKategori[$j]['label']);
                                $countLabel = count($arrLabel);
                                $setengah = ceil($countLabel / 2);
                                $html .= '<h4>' . $arrSubKategori[$j]['MKEMR_LABEL'] . ' ' . $tabNumber . '</h4>';
                                $html .= '<hr>';

                                $html .= '<div class="row-fluid">';
                                $html .= '<div class="span6">';
                                $html .= drawFieldsTable($arrLabel, 0, $setengah, $tabNumber);
                                $html .= '</div>'; // end of class span6
                                /*
                                 * BEGIN OF RIGHT POSITIONED TABLE
                                 */
                                $html .= '<div class="span6">';
                                $html .= drawFieldsTable($arrLabel, $setengah, $countLabel, $tabNumber);
                                $html .= '</div>'; // end of class span6

                                $html .= '</div>'; // end of class row-fluid
                            }
                        }
                    }
                    //$html .= '</div>';
                } else {
                    /*
                     * ARRAY LEVEL 1 HAVE NO SUB_KATEGORI
                     */
                    if (!empty($row['label'])) {
                        $arrLabel = replaceArrKeys($row['label']);
                        $countLabel = count($arrLabel);
                        $setengah = ceil($countLabel / 2);

                        $html .= '<h4>' . $row['MKEMR_LABEL'] . ' ' . $tabNumber . '</h4>';
                        $html .= '<hr>';
                        $html .= '<div class="row-fluid">';
                        /*
                         * BEGIN OF LEFT POSITIONED TABLE
                         */
                        $html .= '<div class="span6">';
                        $html .= drawFieldsTable($arrLabel, 0, $setengah, $tabNumber);
                        $html .= '</div>'; // end of class span6
                        /*
                         * BEGIN OF RIGHT POSITIONED TABLE
                         */
                        $html .= '<div class="span6">';
                        $html .= drawFieldsTable($arrLabel, $setengah, $countLabel, $tabNumber);
                        $html .= '</div>'; // end of class span6

                        $html .= '</div>'; // end of class row-fluid
                    }
                }
            } else if ($row['MKEMR_FORM_TEMPLATE'] == 2) {
                //
            } else if ($row['MKEMR_FORM_TEMPLATE'] == 3) {

                if (!empty($row['sub_kategori'])) {
                    $arrSubKategori = replaceArrKeys($row['sub_kategori']);
                    for ($i = 0; $i < count($arrSubKategori); $i++) {
                        if (!empty($arrSubKategori[$i]['MKEMR_NAMA_FILE'])) {

                            $html .= $ci->load->view($arrSubKategori[$i]['MKEMR_NAMA_FILE'], '', TRUE);
                        }
                    }
                } else {
                    if (!empty($row['MKEMR_NAMA_FILE'])) {
                        $arrLabel = array();
                        if (!empty($row['label'])) {
                            $arrLabel = replaceArrKeys($row['label']);
                        }
                        $html .= $ci->load->view($row['MKEMR_NAMA_FILE'], array('label' => $arrLabel), TRUE);
                    }
                }
            } else {
                //
            }
            $html .= '</div>'; // end of div tab-pane

            if ($row['MKEMR_IS_INPUT_BERULANG'] == 1) {
                $html .= '<div id="div_for_next_' . $tabKode . '"></div>'; // empty div used to replaced by new dynamic category tab.
            }

            $i++;
        }
        $html .= '</div>';
        $data['tab'] = $html;
        return $data;
    }

}

/**
 *
 * helper select elm ref_kesadaran
 *
 * @access	public
 * @param	attributes of select elm
 * @return	html
 */
if (!function_exists('dropdownKesadaran')) {
	function dropdownKesadaran($attributes = 'id="selectKesadaran" name="kesadaran"') {
        $ci = & get_instance();
        $ci->load->model('askep/askep_rawat_inap_model');
		$data = $ci->askep_rawat_inap_model->dbGetRefKesadaran();
		
		$html = '<select ' . $attributes . '>';
		$option = '';
		if($data->num_rows() > 0) {
			if($data->num_rows() > 1) {
				$option .= '<option value=""></option>';
			}
			
			foreach ($data->result() as $row) {
				$option .= '<option value="' . $row->id . '">' . $row->text . '</option>';
			}
		}
		
		$html .= $option;
		$html .= '</select>';
		
		echo $html;
	}
}

/**
 *
 * helper select elm ref_kesadaran
 *
 * @access	public
 * @param	attributes of select elm
 * @return	html
 */
if (!function_exists('dropdownDiagnosisKeperawatan')) {
	function dropdownDiagnosisKeperawatan($attributes = 'id="selectDiagnosisKeperawatan" name="diagnosisKeperawatan"') {
        $ci = & get_instance();
        $ci->load->model('askep/askep_rawat_inap_model');
		$data = $ci->askep_rawat_inap_model->dbGetRefDiagnosisKeperawatan();
		
		$html = '<select ' . $attributes . '>';
		$option = '';
		if($data->num_rows() > 0) {
			if($data->num_rows() > 1) {
				$option .= '<option value=""></option>';
			}
			
			foreach ($data->result() as $row) {
				$option .= '<option value="' . $row->id . '">' . $row->text . '</option>';
			}
		}
		
		$html .= $option;
		$html .= '</select>';
		
		echo $html;
	}
}

if (!function_exists('dropdownPenerimaEdukasiPasien')) {
	function dropdownPenerimaEdukasiPasien($attributes = 'id="penerimaEdukasiPasien" name="penerimaEdukasiPasien"', $setValue = '') {
	    $ci = & get_instance();
	    $ci->load->model('askep/askep_rawat_jalan_model');
	    $data = $ci->askep_rawat_jalan_model->dbGetRefPenerimaEdukasiPasien();

	    $html = '<select ' . $attributes . '>';
	    $option = '';
	    if($data->num_rows() > 0) {
		if($data->num_rows() > 1) {
			$option .= '<option value="">...</option>';

		}

		foreach ($data->result() as $row) {
		    $selected = '';
		    if(!empty($setValue)) {
			if($setValue == $row->id) {
			    $selected = 'selected';
			}
		    }
		    $option .= '<option value="' . $row->id . '" ' . $selected . '>' . $row->text . '</option>';
		}
	    }

	    $html .= $option;
	    $html .= '</select>';

	    echo $html;
	}
}

if (!function_exists('dropdownMetodeEdukasiPasien')) {
	function dropdownMetodeEdukasiPasien($attributes = 'id="metodeEdukasiPasien" name="metodeEdukasiPasien"', $setValue = '') {
	    $ci = & get_instance();
	    $ci->load->model('askep/askep_rawat_jalan_model');
	    $data = $ci->askep_rawat_jalan_model->dbGetRefMetodeEdukasiPasien();

	    $html = '<select ' . $attributes . '>';
	    $option = '';
	    if($data->num_rows() > 0) {
		if($data->num_rows() > 1) {
			$option .= '<option value="">...</option>';
		}

		foreach ($data->result() as $row) {
		    $selected = '';
		    if(!empty($setValue)) {
			if($setValue == $row->id) {
			    $selected = 'selected';
			}
		    }
		    $option .= '<option value="' . $row->id . '" ' . $selected . '>' . $row->text . '</option>';
		}
	    }

	    $html .= $option;
	    $html .= '</select>';

	    echo $html;
	}
}

if (!function_exists('dropdownFrekEdukasiPasien')) {
	function dropdownFrekEdukasiPasien($attributes = 'id="frekEdukasiPasien" name="frekEdukasiPasien"', $setValue = '') {
	    $ci = & get_instance();
	    $ci->load->model('askep/askep_rawat_jalan_model');
	    $data = $ci->askep_rawat_jalan_model->dbGetRefFrekEdukasiPasien();

	    $html = '<select ' . $attributes . '>';
	    $option = '';
	    if($data->num_rows() > 0) {
		if($data->num_rows() > 1) {
			$option .= '<option value="">...</option>';
		}

		foreach ($data->result() as $row) {
		    $selected = '';
		    if(!empty($setValue)) {
			if($setValue == $row->id) {
			    $selected = 'selected';
			}
		    }
		    $option .= '<option value="' . $row->id . '" ' . $selected . '>' . $row->text . '</option>';
		}
	    }

	    $html .= $option;
	    $html .= '</select>';

	    echo $html;
	}
}

if (!function_exists('dropdownResponEdukasiPasien')) {
	function dropdownResponEdukasiPasien($attributes = 'id="responEdukasiPasien" name="responEdukasiPasien"', $setValue = '') {
	    $ci = & get_instance();
	    $ci->load->model('askep/askep_rawat_jalan_model');
	    $data = $ci->askep_rawat_jalan_model->dbGetRefResponEdukasiPasien();

	    $html = '<select ' . $attributes . '>';
	    $option = '';
	    if($data->num_rows() > 0) {
		if($data->num_rows() > 1) {
			$option .= '<option value="">...</option>';
		}

		foreach ($data->result() as $row) {
		    $selected = '';
		    if(!empty($setValue)) {
			if($setValue == $row->id) {
			    $selected = 'selected';
			}
		    }
		    $option .= '<option value="' . $row->id . '" ' . $selected . '>' . $row->text . '</option>';
		}
	    }

	    $html .= $option;
	    $html .= '</select>';

	    echo $html;
	}
}

if (!function_exists('dropdownHubunganKeluarga')) {

    function dropdownHubunganKeluarga($attributes = '', $allowEmptyOpt = FALSE, $defaultOpt = '') {
        $ci = &get_instance();
        //var_dump($ci); die();
        $ci->load->model('sdm/askep_rawat_jalan_model');

        $qry = $ci->askep_rawat_jalan_model->getMstHubunganKeluarga();

        $options = '';

        if ($allowEmptyOpt) {
            $options .= '<option value="">...</option>';
        }

        foreach ($qry->result() as $row) {

            $selected = '';
            if (!empty($defaultOpt)) {
                if ($row->id == $defaultOpt) {
                    $selected = 'selected';
                }
            }
            $options .= '<option value="' . $row->id . '" ' . $selected . '>' . $row->text . '</option>';
        }
        echo '<select ' . $attributes . '>';
        echo $options;
        echo '</select>';
    }

}

if (!function_exists('getRefIndikatorMalNutrisi')) {

	function getRefIndikatorMalNutrisi($param = array()) {
		$ci = & get_instance();
		$ci->load->model('askep/askep_rawat_jalan_model');
		$db = $ci->askep_rawat_jalan_model->getRefIndikatorMalNutrisi($param);
		if ($db) {
			return $db->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('getMstDomainDiagnosaKprwt')) {

	function getMstDomainDiagnosaKprwt($param = array()) {
		$ci = & get_instance();
		$ci->load->model('askep/askep_rawat_jalan_model');
		$db = $ci->askep_rawat_jalan_model->getMstDomainDiagnosaKprwt($param);
		if ($db) {
			return $db->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('getMetodePengkajianJatuh')) {

	function getMetodePengkajianJatuh($param = array()) {
		$ci = & get_instance();
		$ci->load->model('askep/askep_rawat_jalan_model');
		$db = $ci->askep_rawat_inap_model->getMetodePengkajianJatuh($param);
		if ($db) {
			return $db->result_array();
		} else {
			return array();
		}
	}
}


if (!function_exists('getIndikatorBarthelIndex')) {

    function getIndikatorBarthelIndex() {
        $ci = & get_instance();
        $ci->load->model('askep/askep_rawat_inap_model');
        $db = $ci->askep_rawat_inap_model->getRefIndikatorBarthelIndex();
        if ($db) {
            return $db;
        } else {
            return array();
        }
    }
}

if (!function_exists('getMstPpa')) {

    function getMstPpa($param = array()) {
        $ci = & get_instance();
        $ci->load->model('askep/askep_rawat_jalan_model');
        $db = $ci->askep_rawat_jalan_model->getMstPpa($param);
        if ($db) {
            return $db;
        } else {
            return array();
        }
    }
}


if (!function_exists('showDropdownMonLepasArteriLine')) {

	function showDropdownMonLepasArteriLine() {
		$data = "<option value=''>...</option>";
		$data .= "<option value='1' data-menit='5'>5'</option>";
		$data .= "<option value='2' data-menit='10'>10'</option>";

		return $data;
	}
}

if (!function_exists('showDropdownMonLepasSheathStm')) {

	function showDropdownMonLepasSheathStm() {
		$data = "<option value=''>...</option>";
		$data .= "<option value='1' data-menit='5'>5'</option>";
		$data .= "<option value='2' data-menit='15'>10'</option>";
		$data .= "<option value='3' data-menit='30'>15'</option>";
		$data .= "<option value='4' data-menit='45'>15'</option>";
		$data .= "<option value='5' data-menit='60'>15'</option>";
		$data .= "<option value='6' data-menit='90'>30'</option>";
		$data .= "<option value='7' data-menit='120'>30'</option>";
		$data .= "<option value='8' data-menit='180'>1h</option>";
		$data .= "<option value='9' data-menit='240'>1h</option>";
		$data .= "<option value='10' data-menit='300'>1h</option>";
		$data .= "<option value='11' data-menit='360'>1h</option>";

		return $data;
	}
}

