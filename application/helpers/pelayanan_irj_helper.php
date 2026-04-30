<?php

if (!function_exists('showDropdownStatusBatal')) {
	/*
	 * membuat dropdown status batal
	 * nama = StatusBatal.$name
	 * value / selected diisi $value
	 * by Arif
	 */

	function showDropdownStatusBatal($name = '', $value = '', $disable = FALSE) {
		if ($disable != FALSE) {
			echo '<select name="statusBatal' . $name . '" class="classStatusBatalTindakan input-mini" disabled="">';
		} else {
			echo '<select name="statusBatal' . $name . '" class="classStatusBatalTindakan input-mini">';
		}

		if ($value != '') {
			if ($value == '0') {
				echo '<option value="0" selected >Tidak</option>';
				echo '<option value="1">Ya</option>';
			}
			if ($value == '1') {
				echo '<option value="0">Tidak</option>';
				echo '<option value="1" selected >Ya</option>';
			}
		} else {
			echo '<option value="0">Tidak</option>';
			echo '<option value="1">Ya</option>';
		}
		echo '</select>';
	}

	function showDropdownStatusBatal2($name = '', $value = '', $disable = FALSE, $params) {
		$respon = "";
		if ($value == '1') {
			$style = 'color: #cc0000';
		} else {
			$style = 'color: #000000';
		}

		if ($disable != FALSE) {

			$respon .= '<select params="statusBatal_' . $params . '" id="inputStatusBatal" style="' . $style . '"  name="statusBatal' . $name . '" class="input-mini" disabled="">';
		} else {
			$respon .= '<select params="statusBatal_' . $params . '" id="inputStatusBatal" style="' . $style . '" name="statusBatal' . $name . '" class="input-mini">';
		}

		if ($value != '') {
			if ($value == '0') {
				$respon .= '<option value="0" selected >Tidak</option>';
				$respon .= '<option value="1">Ya</option>';
			}
			if ($value == '1') {
				$respon .= '<option value="0">Tidak</option>';
				$respon .= '<option value="1" selected >Ya</option>';
			}
		} else {
			$respon .= '<option value="0">Tidak</option>';
			$respon .= '<option value="1">Ya</option>';
		}
		$respon .= '</select>';
		return $respon;
	}

}


//--------------------------helper pelayanan IRD-------------------------------
/**
 * helper sub poliklinik khusus pelayanan IRD
 */
if (!function_exists('showDropdownPoliklinikIRD')) {

	function showDropdownPoliklinikIRD() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_ird_model');
		$data = $ci->pelayanan_ird_model->getPoliklinikIrd();
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
		}
	}

}



//--------------------------------end helper pelayanan IRD---------------------
if (!function_exists('showDropdownAmbulan')) {
	/*
	 * mengembalikan data ambulan
	 */

	function showDropdownAmbulan() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/ambulan_model');
		$data = $ci->ambulan_model->getAmbulan();
		echo '<option value="">...</option>';
		foreach ($data as $row) {
			if (!empty($row->mambul_kode)) {
				echo '<option value="' . $row->mambul_kode . '">' . $row->mambul_nopol . '</option>';
			}
		}
	}

}

/**
 * fungsi view all jenis diagnosa
 */
if (!function_exists('showDropdownJenisDiagnosaAwal')) {

	function showDropdownJenisDiagnosaAwal($value = '') {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->get_JenisDiagnosaAwal();
		foreach ($data->result() as $row) {
			if ($value != '' && $value == $row->rjdiag_kode) {
				echo '<option value="' . $row->rjdiag_kode . '" selected>' . $row->rjdiag_nama . '</option>';
			} else {
				echo '<option value="' . $row->rjdiag_kode . '">' . $row->rjdiag_nama . '</option>';
			}
		}
	}

}

//fungsi combo pencarian nama tindakan
if (!function_exists('showNamaTindakan')) {

	function showNamaTindakan() {
		$kodePoli = '01';
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irj_model');
		$data = $ci->pelayanan_irj_model->get_showNamaTindakan($kodePoli);
		echo '<option value="" selected>...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->mpro_kode . '" >' . $row->mpro_nama . '</option>';
		}
	}

}

//fungsi get smf by kode pelayanan
if (!function_exists('showDropDownSmfByPoli')) {

	function showDropDownSmfByPoli($kodePoli = '') {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->showDropDownSmfByPoli($kodePoli);
		echo '<option value="" selected>...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->mpg_kode . '" >' . $row->mpg_nama . '</option>';
		}
	}

}


//fungsi ref penyebab sakit
if (!function_exists('showDropDownPenyebabSakit')) {

	function showDropDownPenyebabSakit() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getAllPenyebabSakit();
		echo '<option value="" selected>...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rps_kode . '" >' . $row->rps_nama . '</option>';
		}
	}

}

//fungsi ref tingkat gawat
if (!function_exists('showDropDownTingkatGawat')) {

	function showDropDownTingkatGawat() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_ird_model');
		$data = $ci->pelayanan_ird_model->getAllTingkatGawat();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			if (!empty($row->rtgwt_warna_font)) {
				echo '<option data-kode-background-rgb="' . $row->rtgwt_rgb . '" data-kode-font-rgb="' . $row->rtgwt_warna_font . '"  value="' . $row->rtgwt_kode . '" style="background-color:' . $row->rtgwt_rgb . '; color:' . $row->rtgwt_warna_font . ';">' . $row->rtgwt_nama . '</option>';
			} else {
				echo '<option data-kode-background-rgb="' . $row->rtgwt_rgb . '" data-kode-font-rgb="' . $row->rtgwt_warna_font . '" value="' . $row->rtgwt_kode . '" style="background-color:' . $row->rtgwt_rgb . ';">' . $row->rtgwt_nama . '</option>';
			}
		}
	}

}

//fungsi angka terbilang
if (!function_exists('terbilang')) {
	function terbilang($angka) {
		$angka = (float) $angka;
		$bilangan = array(
			'',
			'satu',
			'dua',
			'tiga',
			'empat',
			'lima',
			'enam',
			'tujuh',
			'delapan',
			'sembilan',
			'sepuluh',
			'sebelas'
		);
		if ($angka < 12) {
			return $bilangan[$angka];
		} else if ($angka < 20) {
			return $bilangan[$angka - 10] . ' belas';
		} else if ($angka < 100) {
			$hasil_bagi = (int) ($angka / 10);
			$hasil_mod = $angka % 10;
			return trim(sprintf('%s puluh %s', $bilangan[$hasil_bagi], $bilangan[$hasil_mod]));
		} else if ($angka < 200) {
			return sprintf('seratus %s', terbilang($angka - 100));
		} else if ($angka < 1000) {
			$hasil_bagi = (int) ($angka / 100);
			$hasil_mod = $angka % 100;
			return trim(sprintf('%s ratus %s', $bilangan[$hasil_bagi], terbilang($hasil_mod)));
		} else if ($angka < 2000) {
			return trim(sprintf('seribu %s', terbilang($angka - 1000)));
		} else if ($angka < 1000000) {
			$hasil_bagi = (int) ($angka / 1000); // karena hasilnya bisa ratusan jadi langsung digunakan rekursif
			$hasil_mod = $angka % 1000;
			return sprintf('%s ribu %s', terbilang($hasil_bagi), terbilang($hasil_mod));
		} else if ($angka < 1000000000) {

			// hasil bagi bisa satuan, belasan, ratusan jadi langsung kita gunakan rekursif
			$hasil_bagi = (int) ($angka / 1000000);
			$hasil_mod = $angka % 1000000;
			return trim(sprintf('%s juta %s', terbilang($hasil_bagi), terbilang($hasil_mod)));
		} else if ($angka < 1000000000000) {
			// bilangan 'milyaran'
			$hasil_bagi = (int) ($angka / 1000000000);
			$hasil_mod = fmod($angka, 1000000000);
			return trim(sprintf('%s milyar %s', terbilang($hasil_bagi), terbilang($hasil_mod)));
		} else if ($angka < 1000000000000000) {
			$hasil_bagi = $angka / 1000000000000;
			$hasil_mod = fmod($angka, 1000000000000);
			return trim(sprintf('%s triliun %s', terbilang($hasil_bagi), terbilang($hasil_mod)));
		} else {
			return 'not valid';
		}
	}
}

if (!function_exists('terbilang_en')) {
    function terbilang_en($num) {
        
	$ones = array(
            0 => "Zero",
            1 => "One",
            2 => "Two",
            3 => "Three",
            4 => "Four",
            5 => "Five",
            6 => "Six",
            7 => "Seven",
            8 => "Eight",
            9 => "Nine",
            10 => "Ten",
            11 => "Eleven",
            12 => "Twelve",
            13 => "Thirteen",
            14 => "Fourteen",
            15 => "Fifteen",
            16 => "Sixteen",
            17 => "Seventeen",
            18 => "Eighteen",
            19 => "Nineteen"
	);

	$tens = array( 
            0 => "Zero",
            1 => "Ten",
            2 => "Twenty",
            3 => "Thirty", 
            4 => "Forty", 
            5 => "Fifty", 
            6 => "Sixty", 
            7 => "Seventy", 
            8 => "Eighty", 
            9 => "Ninety" 
	); 

	$hundreds = array( 
            "Hundred", 
            "Thousand", 
            "Million", 
            "Billion", 
            "Trillion", 
            "Quardrillion" 
	); /*limit to quadrillion */
        
	$numform = number_format($num,2,".",","); 
	$num_arr = explode(".",$numform); 
	$wholenum = $num_arr[0]; 
	$decnum = $num_arr[1];
        
	$whole_arr = array_reverse(explode(",",$wholenum)); 
	krsort($whole_arr,1);
        
	$rettxt = ""; 
	foreach($whole_arr as $key => $i) {	
            while(substr($i,0,1) == "0") {
                $i = substr($i,1,5);
            }
            
            if($i < 20) { 
                $rettxt .= $ones[$i]; 
            } else if($i < 100) { 
                if(substr($i,0,1) != "0") {
                    $rettxt .= $tens[substr($i,0,1)]; 
                }
                if(substr($i,1,1) != "0") {
                    $rettxt .= " " . $ones[substr($i,1,1)];
                }
            } else {
                if(substr($i,0,1) != "0") {
                    $rettxt .= $ones[substr($i,0,1)]." " . $hundreds[0];
                }
                $cek = (int)substr($i,1,2);
                if ($cek < 20 && $cek != "0") {
                    $rettxt .= " " . $ones[$cek];
                } else {
                    if(substr($i,1,1) != "0") {
                        $rettxt .= " " . $tens[substr($i,1,1)];
                    }
                    if(substr($i,2,1) != "0") {
                        $rettxt .= " " . $ones[substr($i,2,1)];
                    }
                }
            }
            if($key > 0) { 
                $rettxt .= " " . $hundreds[$key]." "; 
            }
	} 
	
	if($decnum > 0) {
            $rettxt .= " and ";
            if($decnum < 20) {
                $rettxt .= $ones[$decnum];
            } else if($decnum < 100) {
                $rettxt .= $tens[substr($decnum,0,1)];
                $rettxt .= " " . $ones[substr($decnum,1,1)];
            }
	}

	return $rettxt;
    }
}

//fungsi ruang   operasi oka igd
if (!function_exists('showDropDownRuangOKA')) {

	function showDropDownRuangOKA() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getAllRuangOKA();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->msr_kode . '" unitInst="' . $row->mst_unit_instalasi_mins_kode . '">' . $row->msr_nama . '</option>';
		}
	}

	;
}

//fungsi ruang operasi irna (gbst)
if (!function_exists('showDropDownRuangOperasi')) {

	function showDropDownRuangOperasi($params = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getAllRuangOp($params);
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->msr_kode . '" unitInst="' . $row->mst_unit_instalasi_mins_kode . '" data-kode-unit="' . $row->mst_unit_inst_mins_kd_ref . '" >' . $row->msr_nama . '</option>';
		}
	}

}

//fungsi show posisi pelaksana tindakan operasi
if (!function_exists('showDropDownPosisiPelaksanaTindakan')) {

	function showDropDownPosisiPelaksanaTindakan() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getPosisiPelaksana();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rftind_kode . '">' . $row->rftind_nama . '</option>';
		}
	}

}

//fungsi show alat operasi
if (!function_exists('showDropDownAlatOperasi')) {

	function showDropDownAlatOperasi() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getAlatOperasi();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->mjopr_kode . '">' . $row->mjopr_nama . '</option>';
		}
	}

}

//fungsi perawat pelaksana operasi
if (!function_exists('showDropDownNamaPerawatOperasi')) {

	function showDropDownNamaPerawatOperasi() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getNamaPerawatOperasi();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->mpg_kode . '">' . str_replace("'", "", $row->mpg_nama) . '</option>';
		}
	}

}

//fungsi surat keterangan GCU
if (!function_exists('showDropDownPerawatOperasi')) {

	function showDropDownPerawatOperasi() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getPerawatOperasi();
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rjktk_kode . '">' . $row->rjktk_nama . '</option>';
		}
	}

}

//fungsi surat keterangan GCU
if (!function_exists('showDropDownSuratKetGCU')) {

	function showDropDownSuratKetGCU() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getJenisSuratGCU();
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rjsket_kode . '">' . $row->rjsket_nama . '</option>';
		}
	}

}


//FUNGSI DOKTER GCU
if (!function_exists('showDropDownDokterGCU')) {

	function showDropDownDokterGCU() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irj_model');
		$data = $ci->pelayanan_irj_model->load_data_dokter_gcu();
		if ($data) {
			if (count($data->result_array()) > 1) {
				echo '<option value="" >...</option>';
			}
			foreach ($data->result() as $row) {
				echo '<option value="' . $row->kode_pegawai . '">' . $row->nama_pegawai . '</option>';
			}
		} else {
			echo '<option value="" >...</option>';
		}
	}

}

//fungsi produk gas medis
if (!function_exists('showDropDownGasMedis')) {

	function showDropDownGasMedis() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getGasMedis();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->mpro_kode . '">' . $row->mpro_nama . '</option>';
		}
	}

}

//fungsi media kontras cathlab
if (!function_exists('showDropDownMediaKontrasCathlab')) {

	function showDropDownMediaKontrasCathlab() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getMediaKontrasCathlab();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->id . '">' . $row->text . '</option>';
		}
	}

}

//fungsi alasan batal khusus tindakan
if (!function_exists('showDropDownAlasanBatalTindakan')) {

	function showDropDownAlasanBatalTindakan() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getAlasanBatalTindakan();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rals_kode . '">' . $row->rals_nama . '</option>';
		}
	}

}

//fungsi dokter operastor
if (!function_exists('showDropDownDokterOperator')) {

	function showDropDownDokterOperator() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getDokterOperator();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->mpg_kode . '">' . str_replace("'", "", $row->mpg_nama) . ' ' . $row->mpg_gelar_depan . ' ' . $row->mpg_gelar_belakang . '</option>';
		}
	}

}


if (!function_exists('showDroDownAllSmf')) {

	function showDroDownAllSmf() {
		$ci = & get_instance();
		$ci->load->model('main/info_dokter_spesialis_model');
		$data = $ci->info_dokter_spesialis_model->loadAllSmf();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->msmf_kode . '">' . $row->msmf_nama . '</option>';
		}
	}

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global info_noextensi_ruang
 * @internal hierarchy mst unit instalasi
 * @since 4/1/2014
 * @return type
 */
if (!function_exists('showDroDownIntalasiHierarchy')) {

	function showDroDownIntalasiHierarchy() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data = $ci->global_pelayanan_model->loadInstalasiHierarchy();
		echo '<option value="">...</option>';
		if ($data != FALSE) {
			foreach ($data->result() as $row) {
				echo '<option value="' . $row->msu_kode . '">' . $row->msu_nama . '</option>';
			}
		}
	}

}


/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global info_noextensi_ruang
 * @internal hierarchy no extensi ruangan
 * @since 4/1/2014
 * @return type
 */
if (!function_exists('showDroDownNoExtensiHierarchy')) {

	function showDroDownNoExtensiHierarchy() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data = $ci->global_pelayanan_model->loadNoExtensiHierarchy();
		echo '<option value="">...</option>';
		if ($data != FALSE) {
			foreach ($data->result() as $row) {
				echo '<option value="' . $row->msu_kode . '">' . $row->minoer_nama_jabsat . '</option>';
			}
		}
	}

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global pelayanan/view_laporan_tindakan_per_produk, pelayanan/view_laporan_tindakan_harian_per_produk
 * @internal to load jenis pelayanan with session
 * @since 4/3/2014
 * @return type
 */
if (!function_exists('showDroDownJenisPelayananSession')) {

	function showDroDownJenisPelayananSession($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data_result = $ci->global_pelayanan_model->loadJenisPelayananSession($param);
		$i = 0;
		$data = '';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				echo '<option value="">...</option>' . $data;
			} else {
				echo $data;
			}
		} else {
			echo '<option value="">...</option>';
		}
	}

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_tab_dokter_penanggung_jawab
 * @internal to load dokter anestesi & operator
 * @since 4/23/2014
 * @return type
 */
if (!function_exists('showDropDownDokterOperatorAnestesi')) {

	function showDropDownDokterOperatorAnestesi() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getDokterOperatorAnestesi();
		echo '<option value="">...</option>';
		if ($data != FALSE) {
			foreach ($data->result() as $row) {
				echo '<option value="' . $row->mpg_kode . '">' . str_replace("'", "", $row->mpg_nama) . ' ' . $row->mpg_gelar_depan . ' ' . $row->mpg_gelar_belakang . '</option>';
			}
		}
	}

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_pasien_dirawat
 * @internal load general prosedure masuk
 * @since 5/8/2014
 * @return type
 */
if (!function_exists('showDropDownGeneralProsedurMasuk')) {

	function showDropDownGeneralProsedurMasuk() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data = $ci->global_pelayanan_model->loadGeneralProsedurMasuk();
		if ($data != FALSE) {
			$i = 0;
			$pm = '';
			foreach ($data->result() as $row) {
				$pm .= '<option value="' . $row->rpm_kode . '">' . $row->rpm_nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				echo '<option value="">...</option>' . $pm;
			} else {
				echo $pm;
			}
		} else {
			echo '<option value="">...</option>';
		}
	}

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_pasien_dirawat
 * @internal load all ruang rawat without session
 * @since 5/8/2014
 * @return type
 */
if (!function_exists('showDropDownAllRuangWithoutSession')) {

	function showDropDownAllRuangWithoutSession() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data = $ci->global_pelayanan_model->loadAllRuangWithoutSession();
		if ($data != FALSE) {
			$i = 0;
			$ruang = '';
			foreach ($data->result() as $row) {
				$ruang .= '<option value="' . $row->msr_kode . '">' . $row->msr_nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				echo '<option value="">...</option>' . $ruang;
			} else {
				echo $ruang;
			}
		} else {
			echo '<option value="">...</option>';
		}
	}

}


/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global global_pelayanan
 * @internal load data alasan batal tindakan
 * @since 5/12/2014
 * @return type
 */
if (!function_exists('showDropdownAlasanBatalKhususTindakan')) {

	function showDropdownAlasanBatalKhususTindakan($value = '') {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data = $ci->global_pelayanan_model->loadAlasanBatalTindakan();
		if ($data != FALSE) {
			$i = 0;
			$alasan = '';
			foreach ($data->result() as $row) {
				if ($value != '' && $value == $row->rals_kode) {
					$alasan .= '<option value="' . $row->rals_kode . '" selected >' . $row->rals_nama . '</option>';
				} else {
					$alasan .= '<option value="' . $row->rals_kode . '">' . $row->rals_nama . '</option>';
				}
				$i++;
			}
			if ($i > 1) {
				return '<option value="">...</option>' . $alasan;
			} else {
				return $alasan;
			}
		} else {
			return '<option value="">...</option>';
		}
	}

}


/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global pelayanan/view_laporan_pendapatan_irna_model, kasir/view_laporan_pendapatan_igd, kasir/view_laporan_pendapatan_igd_per_registrasi
 * @global pelayanan/view_laporan_akomodasi, pelayanan/laporan_pendapatan_irna,  pelayanan/laporan_pendapatan_irna_detail, askep/askep_rawat_inap 
 * @internal load data alasan batal tindakan
 * @since 5/14/2014
 * @return type
 */
if (!function_exists('showDropdownPoliklinikWithSession')) {

	function showDropdownPoliklinikWithSessionn($param = array('parent' => NULL, 'is_aktif' => FALSE)) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data = $ci->global_pelayanan_model->loadPoliklinikWithSession($param);
		if ($data != FALSE) {
			$i = 0;
			$poli = '';
			foreach ($data->result() as $row) {

				$poli .= '<option value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				return '<option value="">...</option>' . $poli;
			} else {
				return $poli;
			}
		} else {
			return '<option value="">...</option>';
		}
	}

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_laporan_akomodasi
 * @internal load kelas with flexibel parameter
 * @since 5/14/2014
 * @return type
 */
if (!function_exists('showDropdownKelasConfiguration')) {

	function showDropdownKelasConfiguration($param = '') {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$dataResult = $ci->global_pelayanan_model->loadKelasConfiguration($param);
		if ($dataResult != FALSE) {
			$i = 0;
			$data = '';
			foreach ($dataResult->result() as $row) {
				$data .= '<option value="' . $row->rkls_kode . '">' . $row->rkls_nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				return '<option value="">...</option>' . $data;
			} else {
				return $data;
			}
		} else {
			return '<option value="">...</option>';
		}
	}

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_tab_operasi
 * @internal to load dokter anestesi & operator
 * @since 4/23/2014
 * @return type
 */
if (!function_exists('showDropdownDokterFormasiWithConfiguration')) {

	function showDropdownDokterFormasiWithConfiguration($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$dataResult = $ci->global_pelayanan_model->loadDokterFormasiWithConfiguration($param);
		if ($dataResult != FALSE) {
			$i = 0;
			$data = '';
			foreach ($dataResult->result() as $row) {
				$data .= '<option value="' . $row->mpg_kode . '">' . str_replace("'", "", $row->mpg_nama) . '</option>';
				$i++;
			}
			if ($i > 1) {
				return '<option value="">...</option>' . $data;
			} else {
				return $data;
			}
		} else {
			return '<option value="">...</option>';
		}
	}

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_laporan_tindakan_harian_per_produk
 * @internal load posisi pelaksana with flexibel parameter
 * @since 7/16/2014
 * @return type
 */
if (!function_exists('showDropdownPosisiPelaksanaWithConfiguration')) {

	function showDropdownPosisiPelaksanaWithConfiguration($param = '') {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$dataResult = $ci->global_pelayanan_model->loadPosisiPelaksanaByMapping($param);
		if ($dataResult != FALSE) {
			$i = 0;
			$data = '';
			foreach ($dataResult->result() as $row) {
				$data .= '<option value="' . $row->rftind_kode . '">' . $row->rftind_nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				return '<option value="">...</option>' . $data;
			} else {
				return $data;
			}
		} else {
			return '<option value="">...</option>';
		}
	}

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_laporan_akomodasi
 * @internal load ref cara bayar with configuration
 * @since 7/21/2014
 * @return type
 */
if (!function_exists('showDropdownRefCaraBayarWithConfiguration')) {

	function showDropdownRefCaraBayarWithConfiguration($param = '') {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$dataResult = $ci->global_pelayanan_model->loadRefCaraBayarWithConfiguration($param);
		if ($dataResult != FALSE) {
			$i = 0;
			$data = '';
			foreach ($dataResult->result() as $row) {
				$data .= '<option value="' . $row->rcb_kode . '">' . $row->rcb_nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				return '<option value="">...</option>' . $data;
			} else {
				return $data;
			}
		} else {
			return '<option value="">...</option>';
		}
	}

}

if (!function_exists('getRefCaraBayarTree')) {

	function getRefCaraBayarTree($param = '') {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$db = $ci->global_pelayanan_model->getRefCaraBayarTree($param);

		$innerHtml = '<option value="">...</option>';
		if($db){
			foreach ($db->result() as $key => $value) {
				$innerHtml .= '<option value="' . $value->RCB_KODE . '">' . $value->RCB_NAMA . '</option>';
			}
		}
		return $innerHtml;
	}

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_tab_kondisi_akhir
 * @internal load mst ppkrs with configuration
 * @since 7/23/2014
 * @return type
 */
if (!function_exists('showDropdownMstPpkrsWithConfiguration')) {

	function showDropdownMstPpkrsWithConfiguration($param = '') {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$dataResult = $ci->global_pelayanan_model->loadMstPpkrsWithConfiguration($param);
		if ($dataResult != FALSE) {
			$i = 0;
			$data = '';
			foreach ($dataResult->result() as $row) {
				$data .= '<option value="' . $row->mppkrs_kode . '">' . $row->mppkrs_nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				return '<option value="">...</option>' . $data;
			} else {
				return $data;
			}
		} else {
			return '<option value="">...</option>';
		}
	}

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_tab_kondisi_akhir
 * @internal Hierarchy data poli ruang
 * @since 8/15/2014
 * @return type
 */
if (!function_exists('showDropdownHierarchyPoliRuang')) {

	function showDropdownHierarchyPoliRuang($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$dataResult = $ci->global_pelayanan_model->loadHierarchyPoliRuang($param);
		if ($dataResult != FALSE) {
			$i = 0;
			$data = '';
			foreach ($dataResult->result() as $row) {
				$data .= '<option value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				return '<option value="">...</option>' . $data;
			} else {
				return $data;
			}
		} else {
			return '<option value="">...</option>';
		}
	}

}


/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_laporan_kegawatan_igd
 * @internal flexible produk with instalasi poli/ruang
 * @since 8/28/2014
 * @return type
 */
if (!function_exists('showDropdownProdukWithPoliRuang')) {

	function showDropdownProdukWithPoliRuang($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$dataResult = $ci->global_pelayanan_model->loadAllProduk($param);
		if ($dataResult != FALSE) {
			$i = 0;
			$data = '';
			foreach ($dataResult->result() as $row) {
				$data .= '<option value="' . $row->mpro_kode . '">' . $row->mpro_nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				return '<option value="">...</option>' . $data;
			} else {
				return $data;
			}
		} else {
			return '<option value="">...</option>';
		}
	}

}

/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_pelayanan_ird
 * @internal load data smf flexibe condition
 * @since 9/9/2014
 * @return type
 */
if (!function_exists('showDropdownFlexibleSmf')) {

	function showDropdownFlexibleSmf($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$dataResult = $ci->global_pelayanan_model->data_flexible_smf($param);
		if ($dataResult) {
			$i = 0;
			$data = '';
			foreach ($dataResult->result() as $row) {
				$data .= '<option value="' . $row->msmf_kode . '">' . $row->msmf_nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				return '<option value="">...</option>' . $data;
			} else {
				return $data;
			}
		} else {
			return '<option value="">...</option>';
		}
	}

}

//fungsi ruang cath lab
if (!function_exists('showDropDownRuangCathLab')) {

	function showDropDownRuangCathLab($attributes = 'id="selectRuangWoCathLab" name="ruangWoCathLab" required', $defaultOpt = '', $useEmptyFirstOption = FALSE) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getAllRuangCathLab();

		echo '<select ' . $attributes . '>';

		if ($useEmptyFirstOption) {
			echo '<option value="">...</option>';
		}

		foreach ($data->result() as $row) {
			$selected = '';
			if ($row->MSR_KODE == $defaultOpt) {
				$selected = 'selected';
			}
			echo '<option value="' . $row->msr_kode . '" unitInst="' . $row->mst_unit_instalasi_mins_kode . '" ' . $selected . '>' . $row->msr_nama . '</option>';
		}
		echo '</select>';
	}

}


/**
 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
 * @global view_tab_kondisi_akhir
 * @internal load data smf flexibe condition
 * @since 9/9/2014
 * @return type
 */
if (!function_exists('show_ref_cara_keluar')) {

	function show_ref_cara_keluar($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');

		$data_result = $ci->global_pelayanan_model->load_all_ref_cara_keluar($param);
		if ($data_result) {
			$i = 0;
			$data = '';
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->kode . '" data-kode-status-rujukan="' . $row->kode_status_rujukan . '" data-is-meninggal="' . $row->is_meninggal . '" >' . $row->nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				return '<option value="">...</option>' . $data;
			} else {
				return $data;
			}
		} else {
			return '<option value="">...</option>';
		}
	}

}


/**
 * @author Esa Dwi Suryanta
 * @global view_operasi_oka
 * @internal fungsi untuk menampilkan data kelas
 * @since 1/15/2015
 * @return type
 */
if (!function_exists('show_referensi_kelas')) {

	function show_referensi_kelas($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');

		$data_result = $ci->global_pelayanan_model->load_general_referensi_kelas($param);
		if ($data_result) {
			$i = 0;
			$data = '';
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->kode . '">' . $row->nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				return '<option value="">...</option>' . $data;
			} else {
				return $data;
			}
		} else {
			return '<option value="">...</option>';
		}
	}

}


/**
 * @author Esa Dwi Suryanta
 * @global pelayanan/global_pelayanan
 * @internal fungsi untuk menampilkan status batal
 * @since 1/15/2015
 * @return type
 */
if (!function_exists('show_status_batal')) {

	function show_status_batal($param = array()) {
		$response = '';
		$data = array(
			array('kode' => '', 'nama' => '...'),
			array('kode' => '0', 'nama' => 'Tidak'),
			array('kode' => '1', 'nama' => 'Ya')
		);
		if (!isset($param['kode'])) {
			$param['kode'] = '';
		}
		foreach ($data as $row) {
			if (intval($row['kode']) == intval($param['kode'])) {
				$response .= '<option value="' . $row['kode'] . '" selected>' . $row['nama'] . '</option>';
			} else {
				$response .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
			}
		}
		return $response;
	}

}

/**
 * @author Esa Dwi Suryanta
 * @global pelayanan/global_pelayanan
 * @internal fungsi untuk menampilkan alasan
 * @since 1/15/2015
 * @return type
 */
if (!function_exists('show_referensi_alasan')) {

	function show_referensi_alasan($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data_result = $ci->global_pelayanan_model->load_general_ref_alasan($param);
		$response = '';
		if ($data_result) {
			if (!isset($param['kode'])) {
				$param['kode'] = '';
			}
			$response .= '<option value="">...</option>';
			foreach ($data_result->result() as $row) {
				if ($row->KODE == $param['kode']) {
					$response .= '<option value="' . $row->kode . '" selected>' . $row->nama . '</option>';
				} else {
					$response .= '<option value="' . $row->kode . '">' . $row->nama . '</option>';
				}
			}
		} else {
			$response .= '<option value="">...</option>';
		}
		return $response;
	}

}

/**
 * @author Esa Dwi Suryanta
 * @global pelayanan/view/view_operasi_oka
 * @internal fungsi untuk menampilkan data ruang oka
 * @since 3/3/2015
 * @return type
 */
if (!function_exists('show_master_ruang_oka')) {

	function show_master_ruang_oka($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_operasi_oka_model');
		$data_result = $ci->pelayanan_operasi_oka_model->loadMstRuang($param);
		if ($data_result) {
			$i = 0;
			$data = '';
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->kode . '">' . $row->nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				return '<option value="">...</option>' . $data;
			} else {
				return $data;
			}
		} else {
			return '<option value="">...</option>';
		}
	}

}

if (!function_exists('show_jenis_kasus')) {

	function show_jenis_kasus($param = array()) {
		$data = '<option value="">...</option>';
		$data .= '<option value="0">Lama</option>';
		$data .= '<option value="1">Baru</option>';
		return $data;
	}

}


/**
 * @author Esa Dwi Suryanta
 * @global view_pelayanan_irj, view_pelayanan_jadwal_cathlab
 * @internal info warna
 * @since 5/19/2015
 * @return type
 */
if (!function_exists('show_list_warna')) {

	function show_info_keterangan_warna($param = array()) {
		if ($param['position'] === 'horizontal') {
			$break_line = '&nbsp;&nbsp;';
		} else if ($param['position'] === 'vertikal') {
			$break_line = '<br><br>';
		} else {
			$break_line = '<br><br>';
		}
		$response = array(
			'batch_skor' => '<span style="padding:0 5px 0 5px;; background-color: #660099; "> &nbsp;</span>&nbsp;&nbsp;Batch Skor' . $break_line,
			'belum_bayar' => '<span style="padding:0 5px 0 5px;; background-color: #ff0000; "> &nbsp;</span>&nbsp;&nbsp;Belum Bayar' . $break_line,
			'checkout' => '<span style="padding:0 5px 0 5px;; background-color: #0000cc;"> &nbsp;</span>&nbsp;&nbsp;Registrasi Keluar' . $break_line,
			'kondisi_akhir' => '<span style="padding:0 5px 0 5px;; background-color: #0000cc;"> &nbsp;</span>&nbsp;&nbsp;Kondisi Akhir' . $break_line,
			'batal' => '<span style="padding:0 5px 0 5px;; background-color: #ff0000; "> &nbsp;</span>&nbsp;&nbsp;Batal' . $break_line,
			'lunas' => '<span style="padding:0 5px 0 5px;; background-color: #468847; "> &nbsp;</span>&nbsp;&nbsp;Bayar Pelunasan/Transfer' . $break_line,
			'stop_hari_rawat' => '<span style="padding:0 5px 0 5px;; background-color: #D2691E; "> &nbsp;</span>&nbsp;&nbsp;Stop Hari Rawat' . $break_line,
			'auto_charge' => '<span style="padding:0 5px 0 5px;; background-color: #3a87ad; "> &nbsp;</span>&nbsp;&nbsp;Auto Charge' . $break_line,
		);
		return $response;
	}

}

/**
 * @author Esa Dwi Suryanta
 * @global view_pelayanan_jadwal_operasi
 * @internal menampilkan referensi jenis operasi
 * @since 5/19/2015
 * @return type
 */
if (!function_exists('show_ref_jenis_operasi')) {

	function show_ref_jenis_operasi($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data_result = $ci->global_pelayanan_model->load_ref_jenis_operasi($param);
		if ($data_result) {
			$i = 0;
			$data = '';
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->kode . '">' . $row->nama . '</option>';
				$i++;
			}
			if ($i > 1) {
				echo '<option value="">...</option>' . $data;
			} else {
				echo $data;
			}
		} else {
			echo '<option value="">...</option>';
		}
	}

}

if (!function_exists('show_list_data_bulan')) {

	function show_list_data_bulan($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data_result = $ci->global_pelayanan_model->load_data_list_bulan($param);
		if ($data_result) {
			$i = 0;
			$current_month = date('m');
			$data = '';
			foreach ($data_result->result() as $row) {
				if ($row->KODE_BULAN == $current_month) {
					$data .= '<option value="' . $row->kode_bulan . '" selected>' . $row->nama_bulan . '</option>';
				} else {
					$data .= '<option value="' . $row->kode_bulan . '">' . $row->nama_bulan . '</option>';
				}
				$i++;
			}
			if ($i > 1) {
				echo '<option value="">...</option>' . $data;
			} else {
				echo $data;
			}
		} else {
			echo '<option value="">...</option>';
		}
	}

}

if (!function_exists('show_list_data_tahun')) {

	function show_list_data_tahun($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data_result = $ci->global_pelayanan_model->load_data_list_tahun($param);
		if ($data_result) {
			$i = 0;
			$current_years = date('Y');
			$data = '';
			foreach ($data_result->result() as $row) {
				if ($row->KODE_TAHUN == $current_years) {
					$data .= '<option value="' . $row->kode_tahun . '" selected>' . $row->kode_tahun . '</option>';
				} else {
					$data .= '<option value="' . $row->kode_tahun . '">' . $row->kode_tahun . '</option>';
				}
				$i++;
			}
			if ($i > 1) {
				echo '<option value="">...</option>' . $data;
			} else {
				echo $data;
			}
		} else {
			echo '<option value="">...</option>';
		}
	}

}

if (!function_exists('show_team_operasi')) {

	function show_team_operasi($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data_result = $ci->global_pelayanan_model->load_team_operasi($param);
		if ($data_result) {
			$i = 0;
			$data = '';
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->kode_formasi . '">' . $row->nama_formasi . '</option>';
				$i++;
			}
			if ($i > 1) {
				return '<option value="">...</option>' . $data;
			} else {
				return $data;
			}
		} else {
			return '<option value="">...</option>';
		}
	}

}

if (!function_exists('show_jenis_diagnosa')) {

	function show_jenis_diagnosa($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data_result = $ci->global_pelayanan_model->load_data_jenis_diagnosa($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->kode . '">' . $row->nama . '</option>';
			}
		}
		return $data;
	}

}


if (!function_exists('showDropdownUnitInstalasiWithoutSession')) {

	function showDropdownUnitInstalasiWithoutSession($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data_result = $ci->global_pelayanan_model->mst_unit_inst_without_session($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->kode_unit_instalasi . '">' . $row->nama_unit_instalasi . '</option>';
			}
		}
		return $data;
	}

}


if (!function_exists('showDropdownMstProdukInputTindakan')) {

	function showDropdownMstProdukInputTindakan($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data = '<option value="">...</option>';
		$data_result = $ci->global_pelayanan_model->load_general_produk_tindakan_pelayanan($param);
		$is_selected = FALSE;
		if ($data_result) {
			foreach ($data_result as $value) {
				if ($param['kode_produk'] == $value['KODE_PRODUK']) {
					$is_selected = TRUE;
					$data .= '<option value="' . $value['KODE_PRODUK'] . '" selected>' . $value['NAMA_PRODUK'] . '</option>';
				} else {
					$data .= '<option value="' . $value['KODE_PRODUK'] . '">' . $value['NAMA_PRODUK'] . '</option>';
				}
			}
		}
		if ($is_selected === FALSE) {
			$data = '<option value="' . $param['kode_produk'] . '" selected>' . $param['nama_produk'] . '</option>';
		}
		return $data;
	}

}


/**
 * @internal mengambil data semua ksm
 * @return array
 * @author tri adi
 * @since 18/10/2016
 */
if (!function_exists('getDataKsm')) {

	function getDataKsm() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/batch_skor_tindakan_model');
		$data = $ci->batch_skor_tindakan_model->dataKsm();

		$options[''] = 'Semua';
		if ($data != NULL) {
			foreach ($data as $row) {
				$options[$row->KODE] = $row->nama;
			}
		}

		return $options;
	}

}

/**
 * @internal mengambil data semua dokter
 * @return array
 * @author tri adi
 * @since 18/10/2016
 */
/**
 * @internal mengambil filter skor
 * @return array
 * @author tri adi
 * @since 18/10/2016
 */
if (!function_exists('getFilterSkor')) {

	function getFilterSkor($tipe = 'batch') {

		$options = array();
		$options['batch'][''] = 'Semua';
		$options['batch'][JENIS_BATCH_REGULER] = 'Reguler';
		$options['batch'][JENIS_BATCH_SUSULAN] = 'Susulan';
		$options['batch'][JENIS_BATCH_PAKET] = 'Paket';

		$options['batchOpt'][] = array('KODE'=>JENIS_BATCH_REGULER,'NAMA'=>'Reguler');
		$options['batchOpt'][] = array('KODE'=>JENIS_BATCH_SUSULAN,'NAMA'=>'Susulan');
		$options['batchOpt'][] = array('KODE'=>JENIS_BATCH_PAKET,'NAMA'=>'Paket');

		$options['statTind'][''] = 'Semua';
		$options['statTind'][STAT_TIND_REGULER] = 'Normal';
		$options['statTind'][STAT_TIND_FAST] = 'Fast Track';
                
		$options['statBatch'][STAT_BATCH_VERIF] = 'Verifikasi';
		$options['statBatch'][STAT_BATCH_ESTIMASI] = 'Estimasi';
		$options['statBatch'][STAT_BATCH_REKAP] = 'Rekap';

		$options['statTindLap'][STAT_TIND_BLM] = 'Belum dihitung / dilunasi';
		$options['statTindLap'][STAT_TIND_REGULER] = 'Reguler';
		$options['statTindLap'][STAT_TIND_FAST] = 'Fast Track';
		$options['statTindLap'][STAT_TIND_CITO] = 'CITO';
		$options['statTindLap'][STAT_TIND_PRIV] = 'Priviledge';
                
		$options['statTindRem'][STAT_TIND_REM_REG] = 'Reguler';
		$options['statTindRem'][STAT_TIND_REM_LJK] = 'LJK';
		$options['statTindRem'][STAT_TIND_REM_FAST] = 'Fast Track';
		$options['statTindRem'][STAT_TIND_REM_FEE] = 'Fee For Service';
		$options['statTindRem'][STAT_TIND_REM_SUS] = 'Susulan';
		$options['statTindRem'][STAT_TIND_REM_PAKET] = 'Paket';

		return $options[$tipe];
	}

}


if (!function_exists('refKunjunganUlang')) {

	function refKunjunganUlang() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irj_model');
		$data_result = $ci->pelayanan_irj_model->loadRefKunjunganUlang($param = array());
		if ($data_result) {
			return $data_result->result_array();
		} else {
			return array();
		}
	}
}

if (!function_exists('refAlasan')) {

	function refAlasan() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irj_model');
		$data_result = $ci->pelayanan_irj_model->loadRefAlasan($param = array());
		if ($data_result) {
			return $data_result->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('mstUnitInstalasiLevel')) {

	function mstUnitInstalasiLevel($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irj_model');
		$data_result = $ci->pelayanan_irj_model->loadMstUnitInstalasiLevel($param);
		if ($data_result) {
			return $data_result->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('refTindakanKunjunganUlang')) {

	function refTindakanKunjunganUlang($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irj_model');
		$data_result = $ci->pelayanan_irj_model->dbGetRefTindakanKunjunganUlang($param);
		if ($data_result->num_rows() > 0) {
			return $data_result->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('dropdownJenisKunjunganUlang')) {

	function dropdownJenisKunjunganUlang($attributes = 'id="selectJenisKunjunganUlang" name="jenisKunjunganUlang"', $defaultOpt = '', $emptyFirstOpt = TRUE, $params = array()) {
		$ci = &get_instance();
		$ci->load->model('pelayanan/laporan_jadwal_kunjungan_ulang_model');

		$qry = $ci->laporan_jadwal_kunjungan_ulang_model->db_get_jenis_kunjungan_ulang($params);

		$options = '';

		if ($emptyFirstOpt) {
			$options .= '<option value="">...</option>';
		}

		if ($qry) {
			foreach ($qry->result() as $row) {

				$selected = '';
				if (!empty($defaultOpt)) {
					if ($row->id == $defaultOpt) {
						$selected = 'selected';
					}
				}

				$options .= '<option value="' . $row->id . '" ' . $selected . '>' . $row->text . '</option>';
			}
		}

		echo '<select ' . $attributes . '>';
		echo $options;
		echo '</select>';
	}

}

if (!function_exists('jmlRefCetakDok')) {

	function jmlRefCetakDok($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irj_model');
		$jml_cetak = '1';
		$data_result = $ci->pelayanan_irj_model->loadRefCetakDok($param);
		if ($data_result) {
			$data = $data_result->row();
			$jml_cetak = $data->JML_CETAK;
		}
		return $jml_cetak;
	}

}

if (!function_exists('refJenisRujukanBalik')) {

	function refJenisRujukanBalik() {
		return array(
			array('kode' => '1', 'nama' => 'jawaban rujukan', 'checked' => 'checked'),
			array('kode' => '2', 'nama' => 'rujuk balik', 'checked' => ''),
			array('kode' => '3', 'nama' => 'rujuk ke faskes lain', 'checked' => '')
		);
	}

}

if (!function_exists('refStatusPengesahan')) {

	function refStatusPengesahan() {
		return array(
			array('kode' => '', 'nama' => 'Semua', 'checked' => 'checked'),
			array('kode' => '0', 'nama' => 'Belum CAP', 'checked' => 'checked'),
			array('kode' => '1', 'nama' => 'Sudah CAP', 'checked' => ''),
		);
	}

}

if (!function_exists('loadRefJenisDpjp')) {

	function loadRefJenisDpjp($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data_result = $ci->global_pelayanan_model->loadRefJenisDpjp($param);
		if ($data_result) {
			return $data_result->result_array();
		} else {
			return array();
		}
	}

}


if (!function_exists('showDropdownMstIdi')) {

	function showDropdownMstIdi($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data_result = $ci->global_pelayanan_model->loadMstIdi($param);

		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $value) {
				$is_selected = '';
				if ($param['kode'] == $value->KODE) {
					$is_selected = 'selected';
				}
				$data .= '<option value="' . $value->KODE . '"' . $is_selected . '>' . $value->NAMA . '</option>';
			}
		}
		return $data;
	}

}

/** Format No. (xx.xxxx,xx >> xxxxx.xx) */
if (!function_exists('formatNo')) {

	function formatNo($num) {
		$dec = str_replace('.', '', $num);
		return str_replace(',', '.', $dec);
	}

}

if (!function_exists('setJenisOperasi')) {

	function setJenisOperasi() {
		return array(
			array('kode' => '1', 'nama' => 'Operasi IBS'),
			array('kode' => '2', 'nama' => 'Operasi OK (IGD)'),
			array('kode' => '3', 'nama' => 'Operasi OK (ODC)'),
			array('kode' => '4', 'nama' => 'Operasi IBS (ODC)'),
		);
	}

}

if (!function_exists('generateNoSurat')) {

	function generateNoSurat($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		if (empty($param['modul_id'])) {
			$response['msg'] = 'Silahkan memasukkan variable: modul_id.';
		} else if (empty($param['kode_unit'])) {
			$response['msg'] = 'Silahkan memasukkan variable: kode_unit.';
		} else {
			$data = $ci->emr_model->generateNoSurat($param);
			if ($data) {
				$response['data'] = $data->row();
			} else {
				$response['msg'] = 'Silahkan melakukan setting terlebih dahulu di table: SET_NOMOR_SURAT_UNIT.';
			}
		}
		return $response;
	}

}

if (!function_exists('showDropdownRefStatusAnestesi')) {

	function showDropdownRefStatusAnestesi($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$data_result = $ci->global_pelayanan_model->loadRefStatusAnestesi($param);
		$data = '';
		if ($data_result) {
			foreach ($data_result->result() as $value) {
				$data .= '<option value="' . $value->KODE . '">' . $value->NAMA . '</option>';
			}
		}
		return $data;
	}

}

if (!function_exists('setJenisKunjunganLanjutan')) {

	function setJenisKunjunganLanjutan() {
		return array(
			array('kode' => '1', 'nama' => 'Kontrol Lanjutan', 'status_kontrol' => '1'),
			array('kode' => '2', 'nama' => 'Tindakan tanpa pemeriksaan dokter', 'status_kontrol' => '1'),
			array('kode' => '3', 'nama' => 'Tidak ada/Sudah Sembuh', 'status_kontrol' => '0'),
			array('kode' => '4', 'nama' => 'Kembali Hasil', 'status_kontrol' => '1')
		);
	}

}

if (!function_exists('openSocketMesinPresensi')) {

	function openSocketMesinPresensi($kode_unit = "") {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');

		$db_unit = $ci->global_pelayanan_model->getLocCodeUnit($kode_unit);
		if ($db_unit) {
			$db_unit = $db_unit->row();
			$db_mesin = $ci->global_pelayanan_model->getSerialNumberMesin(explode('|', $db_unit->KODE_LOKASI_MESIN));
			if ($db_mesin) {
				foreach ($db_mesin->result() as $value) {
					try {
						return json_decode(file_get_contents('http://' . IP_SERVER_ABS . ':' . PORT_SERVER_ABS . '/?sn=' . $value->SERIAL_NUMBER . '&ip=' . $value->KODE_LOKASI));
					} catch (Exception $e) {
						return $e->getMessage();
					}
				}
			} else {
				return 'Mesin absen tidak ditemukan.';
			}
		} else {
			return 'Loc code unit instalasi belum dimapping.';
		}
	}

}



if (!function_exists('getMstRuangOperasi')) {

	function getMstRuangOperasi($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_jadwal_operasi_model');
		$db = $ci->pelayanan_jadwal_operasi_model->getMstRuangOperasi($param);
		if ($db) {
			return $db->result_array();
		} else {
			return array();
		}
	}

}


if (!function_exists('getJnsSuratKeterangan')) {

	function getJnsSuratKeterangan($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$db = $ci->global_pelayanan_model->getJnsSuratKeterangan($param);
		if ($db) {
			return $db->result_array();
		} else {
			return array();
		}
	}

}


if (!function_exists('getRefHubKeluarga')) {

	function getRefHubKeluarga($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$db = $ci->global_pelayanan_model->getRefHubKeluarga($param);
		if ($db) {
			return $db->result_array();
		} else {
			return array();
		}
	}

}


if (!function_exists('getRefJenisDiagnosa')) {

	function getRefJenisDiagnosa($param = array()) {
		$ci = & get_instance();
		$ci->load->model('askep/monitoring_cetak_formulir_model');
		$db = $ci->monitoring_cetak_formulir_model->getRefJenisDiagnosa($param);
		if ($db) {
			return $db->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('getMapCaraKeluar')) {
	function getMapCaraKeluar($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$db = $ci->global_pelayanan_model->getMapCaraKeluar($param);
		if ($db) {
			return $db->result_array();
		} else {
			return array();
		}
	}
}

if (!function_exists('getMapKeadaanKeluar')) {
	function getMapKeadaanKeluar($param = array()) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$db = $ci->global_pelayanan_model->getMapKeadaanKeluar($param);
		if ($db) {
			return $db->result_array();
		} else {
			return array();
		}
	}
}

if (!function_exists('showDropdownRefStatusPasienCovid')) {

	function showDropdownRefStatusPasienCovid($param = array()) {
		$ci = & get_instance();
		$ci->load->model('emr/laporan_assessment_covid_model');
		$db = $ci->laporan_assessment_covid_model->loadRefStatusPasienCovid($param);
		$data = '<option value="">...</option>';
		if ($db) {
			foreach ($db as $value) {
				$data .= '<option value="' . $value->KODE . '">' . $value->NAMA . '</option>';
			}
		}
		return $data;
	}
}

if (!function_exists('showDropdownDurasiOp')) {

	function showDropdownDurasiOp($params = array()) {
		$data = '<option value="">...</option>';
		$data .= '<option value="15">15 Menit</option>';
		$data .= '<option value="30">30 Menit</option>';
		$data .= '<option value="60">1 Jam</option>';
		$data .= '<option value="120">2 Jam</option>';

		if (empty($params) || !empty($params->is_fast_track)) {
			$data .= '<option value="180">3 Jam</option>';
			$data .= '<option value="240">4 Jam</option>';
			$data .= '<option value="300">5 Jam</option>';
			$data .= '<option value="360">6 Jam</option>';
		}

		return $data;
	}
}
if (!function_exists('showDropdownJenisOp')) {
		// 0 Elektif
		// 1 Emergensi
		// 2 Resusitasi
		// 3 Urgensi
		// 4 Semi Urgensi

	function showDropdownJenisOp() {
		$data = '<option value="">...</option>';
		$data .= '<option value="2">Resusitasi</option>';
		$data .= '<option value="1">Emergensi</option>';
		$data .= '<option value="3">Urgensi</option>';
		$data .= '<option value="4">Semi Urgensi</option>';
		$data .= '<option value="0">Elektif</option>';

		return $data;
	}
}
if (!function_exists('showDropdownJenisCathlab')) {
		// 1 Emergensi
		// 0 Elektif

	function showDropdownJenisCathlab() {
		$data = '<option value="">...</option>';
		$data .= '<option value="1">Emergensi</option>';
		$data .= '<option value="0">Elektif</option>';

		return $data;
	}
}

//fungsi alasan batal khusus tindakan
if (!function_exists('showDropDownAlasanBatalOperasi')) {

	function showDropDownAlasanBatalOperasi() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getAlasanBatalOperasi();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rals_kode . '">' . $row->rals_nama . '</option>';
		}
	}

}


