<?php 

if (!function_exists('getUnitInstalasi')) {

	function getUnitInstalasi($ret_print = 'return', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('master/map_dokter_instalasi_model');
		$data = $ci->map_dokter_instalasi_model->get_by('MST_UNIT_INSTALASI', "MINS_ISAKTIF = 1", false, array('sortBy' => array('MINS_NAMA' => 'asc')));
		foreach ($data as $value) {
			$ret['assoc'][$value->MINS_KODE] = $value->MINS_NAMA.' - '.$value->MINS_KODE;
			$ret['array'][] = $value->MINS_NAMA.' - '.$value->MINS_KODE;
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}


if (!function_exists('getDivisiPelayanan')) {

	function getDivisiPelayanan($ret_print = 'return', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('master/map_dokter_divisi_model');
		$data = $ci->map_dokter_divisi_model->get_by('MST_DIVISI_PELAYANAN', "MDPLY_ISAKTIF = 1", false, array('sortBy' => array('MDPLY_NAMA' => 'asc')));
		foreach ($data as $value) {
			$ret['assoc'][$value->MDPLY_KODE] = $value->MDPLY_NAMA.' - '.$value->MDPLY_KODE;
			$ret['array'][] = $value->MDPLY_NAMA.' - '.$value->MDPLY_KODE;
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}


if (!function_exists('getKelas')) {

	function getKelas($ret_print = 'return', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('master/mst_tarif_model');
		$data = $ci->mst_tarif_model->get_by('REF_KELAS', "RKLS_ISAKTIF = 1", false, array('sortBy' => array('RKLS_KODE' => 'asc')));
		foreach ($data as $value) {
			$ret['assoc'][$value->RKLS_KODE] = $value->RKLS_NAMA.' - '.$value->RKLS_KODE;
			$ret['array'][] = $value->RKLS_NAMA.' - '.$value->RKLS_KODE;
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getFormasiTindakan')) {

	function getFormasiTindakan($ret_print = 'return', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('master/map_dokter_formasi_tindakan_model');
		$data = $ci->map_dokter_formasi_tindakan_model->get_by('REF_FORMASI_TINDAKAN', "RFTIND_ISAKTIF = 1", false, array('sortBy' => array('RFTIND_NAMA' => 'asc')));
		foreach ($data as $value) {
			$ret['assoc'][$value->RFTIND_KODE] = $value->RFTIND_NAMA.' - '.$value->RFTIND_KODE;
			$ret['array'][] = $value->RFTIND_NAMA.' - '.$value->RFTIND_KODE;
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getProduk')) {

	function getProduk($ret_print = 'return', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('master/map_unit_instalasi_produk_model');
		$data = $ci->map_unit_instalasi_produk_model->get_by('MST_PRODUK', "MPRO_ISAKTIF = 1", false, array('sortBy' => array('MPRO_NAMA' => 'asc')));
		foreach ($data as $value) {
			$ret['assoc'][$value->MPRO_KODE] = $value->MPRO_NAMA.' - '.$value->MPRO_KODE;
			$ret['array'][] = $value->MPRO_NAMA.' - '.$value->MPRO_KODE;
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getProdukByLevel')) {

	function getProdukByLevel($ret_print = 'return', $ret_type = 'array', $level = 3) {
		$ci = & get_instance();
		$ci->load->model('master/map_unit_instalasi_produk_model');
		switch ($level) {
			case 1:
				$kode_length = 2;
				break;
			case 2:
				$kode_length = 5;
				break;
			
			default:
				$kode_length = 9;
				break;
		}
		$data = $ci->map_unit_instalasi_produk_model->get_by('MST_PRODUK', "MPRO_ISAKTIF = 1 AND LENGTH(MPRO_KODE) = ".$kode_length, false, array('sortBy' => array('MPRO_NAMA' => 'asc')));
		foreach ($data as $value) {
			$ret['assoc'][$value->MPRO_KODE] = $value->MPRO_NAMA.' - '.$value->MPRO_KODE;
			$ret['array'][] = $value->MPRO_NAMA.' - '.$value->MPRO_KODE;
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getStatusKunjPasByKat')) {

	function getStatusKunjPasByKat($ret_print = 'return', $ret_type = 'array', $kategori = 1) {
		$ci = & get_instance();
		$ci->load->model('administrasi/status_kunj_pasien_model');
		$data = $ci->status_kunj_pasien_model->get_by('REF_STATUS_KUNJ_PASIEN', "RSKPAS_ISAKTIF = 1 AND RSKPAS_KATEGORI = '".$kategori."'", false, array('sortBy' => array('RSKPAS_NAMA' => 'asc')));
		foreach ($data as $value) {
			$ret['assoc'][$value->RSKPAS_KODE] = $value->RSKPAS_NAMA.' - '.$value->RSKPAS_KODE;
			$ret['array'][] = $value->RSKPAS_NAMA.' - '.$value->RSKPAS_KODE;
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('getSensusRuangRawatByTable')) {

	function getSensusRuangRawatByTable($ret_print = 'return', $ret_type = 'array', $table='MST_RUANG', $isAktif='MSR_ISAKTIF', $kode='MSR_KODE', $nama='MSR_NAMA', $first='kode') {
		$ci = & get_instance();
		$ci->load->model('administrasi/sensus_ruang_rawat_model');
		$data = $ci->sensus_ruang_rawat_model->get_by($table, $isAktif ." = 1", false, array('sortBy' => array($nama => 'asc')));
		if ($first == 'kode') {
			foreach ($data as $value) {
				$ret['assoc'][$value->$kode] = $value->$kode.' - '.$value->$nama;
				$ret['array'][] = $value->$kode.' - '.$value->$nama;
			}
		}elseif ($first == 'nama') {
			foreach ($data as $value) {
				$ret['assoc'][$value->$kode] = $value->$nama.' - '.$value->$kode;
				$ret['array'][] = $value->$nama.' - '.$value->$kode;
			}
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}

}


if (!function_exists('getAllKasir')) {

    function getAllKasir($ret_print = 'return', $ret_type = 'array', $aktif = '') {
        $ci = & get_instance();
        $ci->load->model('master/mst_kasir_model');
        $data = $ci->mst_kasir_model->get_all_kasir($aktif);
        $ret = array();
        $ret['assoc'][''] = '...';
        $ret['array'][] = '...';
        $ret['jenis'][] = '...';
        $ret['user'][] = '...';
        foreach ($data as $value) {
            $ret['assoc'][$value->MK_ID] = trim($value->MU_NAMALENGKAP) .' - '. trim($value->MU_USERNAME);
            $ret['array'][] = trim($value->MU_NAMALENGKAP) .' - '. trim($value->MU_USERNAME);
            $ret['jenis'][$value->MK_ID] = (trim($value->MK_JENIS) == '2') ? 'Kasir Bank' : 'Kasir RS';
            $ret['user'][$value->MK_ID] = $value->MU_USERID;
        }
        if($ret_print == 'echo') {
            echo json_encode($ret[$ret_type]);
        } else {
            return $ret[$ret_type];
        }
    }

}

if (!function_exists('getAllUser')) {

    function getAllUser($ret_print = 'return', $ret_type = 'array') {
        $ci = & get_instance();
        $ci->load->model('master/mst_kasir_model');
        $data = $ci->mst_kasir_model->get_all_user();
        $ret = array();
        foreach ($data as $value) {
            $ret['assoc'][$value->MU_USERID] = $value->MU_NAMALENGKAP .' - '. $value->MU_USERNAME;
            $ret['array'][] = $value->MU_NAMALENGKAP;
            $ret['username'][$value->MU_USERID] = $value->MU_USERNAME;
            $ret['namalengkap'][] = $value->MU_NAMALENGKAP .' - '. $value->MU_USERNAME;
            $ret['group'][$value->MU_USERID] = $value->MG_NAMEGROUP;
        }
        if($ret_print == 'echo') {
            echo json_encode($ret[$ret_type]);
        } else {
            return $ret[$ret_type];
        }
    }

}

if (!function_exists('getJenisKasir')) {

    function getJenisKasir($ret_print = 'return', $ret_type = 'array') {
        $ret = array();
        $ret['assoc'][1] = 'Kasir RS';
        $ret['assoc'][2] = 'Kasir Bank';
        $ret['array'][] = 'Kasir RS';
        $ret['array'][] = 'Kasir Bank';
        if($ret_print == 'echo') {
            echo json_encode($ret[$ret_type]);
        } else {
            return $ret[$ret_type];
        }
    }

}

if (!function_exists('getShiftKasir')) {

    function getShiftKasir($ret_print = 'return', $ret_type = 'array') {
        $ci = & get_instance();
        $ci->load->model('master/map_shift_kasir_model');
        $data = $ci->map_shift_kasir_model->get_all_shift();
        $ret = array();
        foreach ($data as $value) {
            $ret['assoc'][$value->RSK_KODE] = $value->RSK_NAMA;
            $ret['array'][] = $value->RSK_NAMA;
        }
        if($ret_print == 'echo') {
            echo json_encode($ret[$ret_type]);
        } else {
            return $ret[$ret_type];
        }
    }

}

if (!function_exists('getAllBank')) {

    function getAllBank($ret_print = 'return', $ret_type = 'array') {
        $ci = & get_instance();
        $ci->load->model('master/map_user_bank_model');
        $data = $ci->map_user_bank_model->get_all_bank();
        $ret = array();
        $ret['assoc'][''] = '...';
        $ret['array'][] = '...';
        foreach ($data as $value) {
            $ret['assoc'][$value->MBA_KODE] = trim($value->MBA_NAMA);
            $ret['array'][] = trim($value->MBA_NAMA);
        }
        if($ret_print == 'echo') {
            echo json_encode($ret[$ret_type]);
        } else {
            return $ret[$ret_type];
        }
    }

}

if (!function_exists('getTipeKartu')) {

    function getTipeKartu($ret_print = 'return', $ret_type = 'array') {
        $ret = array();
        $ret['assoc']['1'] = 'Kartu Debit';
        $ret['assoc']['2'] = 'Kartu Kredit';
        $ret['array'][] = 'Kartu Debit';
        $ret['array'][] = 'Kartu Kredit';
        if($ret_print == 'echo') {
            echo json_encode($ret[$ret_type]);
        } else {
            return $ret[$ret_type];
        }
    }

}



//master intalasi helper
if (!function_exists('showDropdownGudangBarangMedis')) {

    function showDropdownGudangBarangMedis($attribut = 'name="gudangBarangMedis" id="gudangBarangMedis"', $value = '') {

        $ci = & get_instance();
        $ci->load->model('master/mst_instalasi_model');
        $list_ins = $ci->mst_instalasi_model->getAllGudangBarangMedis();

        echo '<select ' . $attribut . '>';
        echo '<option value="" selected>...</option>';
        foreach ($list_ins->result() as $row) {
            if ($row->SGBRGM_KODE == $value) {
                echo '<option value="' . $row->SGBRGM_KODE . '" selected>' . $row->SGBRGM_NAMA . '</option>';
            } else {
                echo '<option value="' . $row->SGBRGM_KODE . '">' . $row->SGBRGM_NAMA .'</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownCaraBayarRCBKode')) {

    function showDropdownCaraBayarRCBKode($attribut = 'name="caraBayarRCBKode[]" id="caraBayarRCBKode" ', $value = '') {
        $ci = & get_instance();
        $ci->load->model('master/mst_instalasi_model');
        $list_ins = $ci->mst_instalasi_model->getAllCaraBayar();
        echo '<select ' . $attribut . 'multiple="multiple" style="height:85px;">';
        echo '<option value="">....</option>';
		$dat=["05.C4.01", "05.C5.01", "05.C6.01"];
        foreach ($list_ins->result() as $row) {
            if ($row->RCB_KODE == $value) {   
                echo '<option value="' . $row->RCB_KODE . '" selected >' . $row->RCB_NAMA . '</option>';
            } else {
                echo '<option value="' . $row->RCB_KODE . '" >'. $row->RCB_NAMA .'</option>';
            }
        }
        echo '</select>';
    }
}

if (!function_exists('showDropdownPegawaiMPGkodePJ')) {

    function showDropdownPegawaiMPGkodePJ($attribut = 'name="pegawaiMPGkodePJ" id="pegawaiMPGkodePJ" ', $value = '') {
        $ci = & get_instance();
        $ci->load->model('master/mst_instalasi_model');
        $list_ins = $ci->mst_instalasi_model->getAllPegawaiMPGkodePJ();
        echo '<select ' . $attribut . '>';
        echo '<option value="">....</option>';
    
        foreach ($list_ins->result() as $row) {
            if ($row->MPG_KODE == $value) {   
                echo '<option value="' . $row->MPG_KODE . '" selected >' . $row->MPG_GELAR_DEPAN .' '.$row->MPG_NAMA .' ' . $row->MPG_GELAR_BELAKANG .'</option>';
            } else {
                echo '<option value="' . $row->MPG_KODE . '" >' . $row->MPG_GELAR_DEPAN .' '.$row->MPG_NAMA .' ' . $row->MPG_GELAR_BELAKANG .'</option>';
            }
        }
        echo '</select>';
    }

}

if (!function_exists('showDropdownStatusCetakSKDP')) {

    function showDropdownStatusCetakSKDP($attribut = 'name="statusCetakSKDP" id="statusCetakSKDP"', $value = '') {
        echo '<select ' . $attribut . '>';
        echo '<option value="">...</option>';
        $arrData = array(
            "1" => "Per Kunjungan",
            "2" => "Per bulan kunjungan",
            "3" => "per 3 bulan kunjungan",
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

if (!function_exists('showDropdownStatusNoUrutTampil')) {

    function showDropdownStatusNoUrutTampil($attribut = 'name="statusNoUrutTampil" id="statusNoUrutTampil"', $value = '') {
        echo '<select ' . $attribut . ' >';
        echo '<option value="">...</option>';
        $arrData = array(
            "1" => "no urut poli",
            "2" => "no urut divisi",
            "3" => "no urut dokter",
            "4" => "per ruang periksa",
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

if (!function_exists('showDropdownStatusGantiDokterRSV')) {

    function showDropdownStatusGantiDokterRSV($attribut = 'name="statusGantiDokterRSV" id="statusGantiDokterRSV"', $value = '') {
        echo '<select ' . $attribut . '>';
        echo '<option value="">...</option>';
        $arrData = array(
            "1" => "otomatis diganti",
            "2" => "pasien batal",
            "3" => "konfirmasi ke pasien",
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



if (!function_exists('showDropdownKontainerFarGudangP')) {

    function showDropdownKontainerFarGudangP($attribut = 'id="parentGudang" name="parentGudang"', $value = '') {
        $ci = & get_instance();
        $ci->load->model('master/mst_kontainer_obt_farmasi_model');
        $list_ins = $ci->mst_kontainer_obt_farmasi_model->getAllParentGudangFar();
        echo '<select ' . $attribut . '>';
        echo '<option value="">....</option>';
        foreach ($list_ins->result() as $row) {
            if ($row->MPG_KODE == $value) {   
                echo '<option value="' . $row->SGBRGM_KODE . '" selected > [' . $row->SGBRGM_KODE .'] '.$row->SGBRGM_NAMA .'</option>';
            } else {
                echo '<option value="' . $row->SGBRGM_KODE . '" > [' . $row->SGBRGM_KODE .'] '.$row->SGBRGM_NAMA .'</option>';
            }
        }
        echo '</select>';
    }

}


?>