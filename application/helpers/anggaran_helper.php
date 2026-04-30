<?php

/**
 * @author Esa Dwi Suryanta
 * @since 06-08-2015
 * 27-08-2015  Tri Adi		Menambahkan getJenisBarang,dropdownKegiatanUnit,getMerkBarang,getSatBarang,getDataRS untuk menu usulan kegiatan
 * 21-09-2015  Tri Adi		Menambahkan dropdownPaketAnggaran,dropdownSatuanBarang untuk menu rencana kegiatan
 * 13-10-2015  Tri Adi		Menambahkan getRuangBarang untuk menu usulan kegiatan
 * 05-02-2016  Tri Adi		Menambahkan formatRealNumber,getDataKegiatanUnit,getDataPosisiPanitia untuk pokja painitia
 * 05-02-2016  Tri Adi		Menambahkan dropdownTransPengadaan untuk pokja painitia
 * 11-03-2016  Tri Adi		Menambahkan dropdownMstPPN untuk menu usulan kegiatan
 * 23-05-2016  Tri Adi		Menambahkan getTipeBarang untuk menu usulan kegiatan
 * 08-06-2016  Tri Adi		Menambahkan dropdownSatkerByUnitUser untuk menu usulan kegiatan
 * 21-02-2019  Tri Adi		Menambahkan konstanta untuk menu usulan kegiatan
 * 17-11-2021  Devita		Menambahkan getPabrikBarang
 * 26-11-2021  Devita       Penambahan periode harian pada konstanta periode_ambil_barang
 * 20-07-2022  Devita       Penambahan dropdownPPK (Mantis 5935)
 * 14-09-2022  Devita       Penambahan function getInformasiRS
 * 27-04-2023  Devita       Penambahan dropdownStatusKembaliSPA
 */
/**
 * @function menampilkan data master program anggaran
 * @file anggaran/
 * @param 
 * @return html
 */
if (!function_exists('dropdownMstProgramAnggaran')) {

	function dropdownMstProgramAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstProgramAnggaran($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE_PROGRAM . '" data-kode-lain="' . $row->KODE_LAIN_PROGRAM . '" data-kode-periode="' . $row->KODE_PERIODE . '" data-tahun-periode="' . $row->TAHUN_PERIODE . '"  data-nama-periode="' . $row->NAMA_PERIODE . '" >' . $row->KODE_NAMA_PROGRAM . ' (' . $row->TAHUN_PERIODE . ')</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data master kegiatan anggaran
 * @file anggaran/
 * @param 
 * @return html
 */
if (!function_exists('dropdownMstKegiatanAnggaran')) {

	function dropdownMstKegiatanAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstKegiatanAnggaran($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			if (!empty($param['view_nama'])) {
				if ($param['view_nama'] === 'nama_kegiatan') {
					foreach ($data_result->result() as $row) {
						$data .= '<option value="' . $row->KODE_KEGIATAN . '" data-kode-lain="' . $row->KODE_LAIN_KEGIATAN . '">' . $row->NAMA_KEGIATAN . '</option>';
					}
				}
			} else {
				foreach ($data_result->result() as $row) {
					$data .= '<option value="' . $row->KODE_KEGIATAN . '" data-kode-lain="' . $row->KODE_LAIN_KEGIATAN . '">' . $row->KODE_LAIN_NAMA_KEGIATAN . '</option>';
				}
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data master output anggaran
 * @file anggaran/
 * @param 
 * @return html
 */
if (!function_exists('dropdownMstOutputAnggaran')) {

	function dropdownMstOutputAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstOutputAnggaran($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE_OUTPUT . '" data-kode-lain="' . $row->KODE_LAIN_OUTPUT . '">' . $row->KODE_LAIN_NAMA_OUTPUT . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data master sub output anggaran
 * @file anggaran/
 * @param 
 * @return html
 */
if (!function_exists('dropdownMstSubOutputAnggaran')) {

	function dropdownMstSubOutputAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstSubOutputAnggaran($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE_SUB_OUTPUT . '" data-kode-lain="' . $row->KODE_LAIN_SUB_OUTPUT . '">' . $row->KODE_LAIN_NAMA_SUB_OUTPUT . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data master komponen anggaran
 * @file anggaran/
 * @param 
 * @return html
 */
if (!function_exists('dropdownMstKomponenAnggaran')) {

	function dropdownMstKomponenAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstKomponenAnggaran($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE_KOMPONEN . '" data-kode-lain="' . $row->KODE_LAIN_KOMPONEN . '">' . $row->KODE_LAIN_NAMA_KOMPONEN . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data master sub komponen anggaran
 * @file anggaran/
 * @param 
 * @return html
 */
if (!function_exists('dropdownMstSubKomponenAnggaran')) {

	function dropdownMstSubKomponenAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstSubKomponenAnggaran($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE_SUB_KOMPONEN . '" data-kode-lain="' . $row->KODE_LAIN_SUB_KOMPONEN . '">' . $row->KODE_LAIN_NAMA_SUB_KOMPONEN . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function Menampilkan dropdown data Group Akun Anggaran
 */
if (!function_exists('dropdownGroupAkunAnggaran')) {

	function dropdownGroupAkunAnggaran() {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadDataGroupAkunAnggaran();
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->KODE_NAMA . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function Menampilkan dropdown data Group Sumber Dana
 */
if (!function_exists('dropdownSumberDana')) {

	function dropdownSumberDana() {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadDataSumberDana();
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->KODE_NAMA . '</option>';
			}
		}
		echo $data;
	}

}


/**
 * @function Mengambil kode dari format Autocompplete Handsontable
 * @param  String $string String dari autocomplete Handsontable
 * @param  String $delimeter Delimeter pemisah Autocomplete
 */
if (!function_exists('getKodeFromAutocompleteHandsontable')) {

	function getKodeFromAutocompleteHandsontable($string, $delimeter = '~') {
		if (!$string)
			return FALSE;

		if (!strpos($string, $delimeter))
			return FALSE;

		list($kode, $nama) = explode(' ' . $delimeter . ' ', $string);
		return $kode;
	}

}


/**
 * FUngsi untuk ambil data Tipe Akun Anggaran
 * Karena tidak didimpan di DB maka dideklarasikan manual aja dengan berupa Array
 * Build : 18 Agustus 2015
 * Change log : 
 *     - 18/08/2015 First build  dengan  menggunakan data dummy. 
 */
if (!function_exists('getTipeAkunAnggaran')) {

	function getTipeAkunAnggaran($in_handsontable = false) {
		$arr_tipe_akun = array('I' => 'Induk', 'A' => 'Anak');
		$arr_tipe_akun_handsontable = array('I' => 'I ~ Induk', 'A' => 'A ~ Anak');
		if ($in_handsontable) {
			return $arr_tipe_akun_handsontable;
		}
		return $arr_tipe_akun;
	}

}

if (!function_exists('dropdownTipeAkunAnggaran')) {

	function dropdownTipeAkunAnggaran() {
		$get_tipe_akun = getTipeAkunAnggaran();
		$data = '<option value="">...</option>';
		foreach ($get_tipe_akun as $key => $val) {
			$data .= '<option value="' . $key . '">' . $val . '</option>';
		}
		echo $data;
	}

}


/**
 * @function menampilkan data list tahun
 * @file anggaran/view_periode_anggaran
 * @param tanggal_awal, tanggal_akhir
 * @return html
 */
if (!function_exists('dropdownListTahun')) {

	function dropdownListTahun($param = array()) {
		$tanggal_awal = 2013;
		$tanggal_akhir = date('Y', strtotime('+2 year'));
		if (!empty($param['tanggal_awal'])) {
			$tanggal_awal = $param['tanggal_awal'];
		}
		if (!empty($param['tanggal_awal'])) {
			$tanggal_akhir = $param['tanggal_akhir'];
		}
		echo '<option value="">...</option>';
		for ($a = $tanggal_awal; $a <= $tanggal_akhir; $a++) {
			echo '<option value="' . $a . '">' . $a . '</option>';
		}
	}

}

/**
 * @function menampilkan data periode anggaran
 * @file anggaran/view_periode_anggaran
 * @param  kode_periode, tahun_periode, nama_periode
 * @return html
 */
if (!function_exists('dropdownPeriodeAnggaran')) {

	function dropdownPeriodeAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadDataMstPeriodeAnggaran($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			$cnt = 0;
			$cntPeriode = sizeof($data_result->result());
			foreach ($data_result->result() as $row) {
				if ($param['select_last_periode'] == true){
					
					if ($param['current_year']){
						if ($row->TAHUN_PERIODE == $param['current_year']){
							$data .= '<option value="' . $row->KODE_PERIODE . '" data-tahun="' . $row->TAHUN_PERIODE . '" data-nama="' . $row->NAMA_PERIODE . '" selected>' . $row->NAMA_PERIODE . '</option>';	
						}else{
							$data .= '<option value="' . $row->KODE_PERIODE . '" data-tahun="' . $row->TAHUN_PERIODE . '" data-nama="' . $row->NAMA_PERIODE . '" >' . $row->NAMA_PERIODE . '</option>';					
						}
					}else{
						if ($cnt == $cntPeriode-1) {
							$data .= '<option value="' . $row->KODE_PERIODE . '" data-tahun="' . $row->TAHUN_PERIODE . '" data-nama="' . $row->NAMA_PERIODE . '" selected>' . $row->NAMA_PERIODE . '</option>';	
						}else{
							$data .= '<option value="' . $row->KODE_PERIODE . '" data-tahun="' . $row->TAHUN_PERIODE . '" data-nama="' . $row->NAMA_PERIODE . '" >' . $row->NAMA_PERIODE . '</option>';	
						}
						$cnt++;

					}
				}else{
					$data .= '<option value="' . $row->KODE_PERIODE . '" data-tahun="' . $row->TAHUN_PERIODE . '" data-nama="' . $row->NAMA_PERIODE . '" >' . $row->NAMA_PERIODE . '</option>';	
				}
				
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data sub alokasi anggaran
 * @file anggaran/view_periode_anggaran
 * @param  
 * @return html
 */
if (!function_exists('dropdownSubAlokasiAnggaran')) {

	function dropdownSubAlokasiAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadDataMstSubAlokasi($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			if (!empty($param['view'])) {
				if ($param['view'] === 'periode') {
					foreach ($data_result->result() as $row) {
						$data .= '<option value="' . $row->KODE_SUB_ALOKASI . '">' . $row->KODE_LAIN_KOMPONEN . '.' . $row->KODE_LAIN_SUB_KOMPONEN . '.' . $row->KODE_AKUN . '  ' . $row->NAMA_SUB_ALOKASI . ' (' . $row->NAMA_SUMBER_DANA . ')</option>';
					}
				}
			} else {
				foreach ($data_result->result() as $row) {
					$data .= '<option value="' . $row->KODE_SUB_ALOKASI . '">' . $row->NAMA_SUB_ALOKASI . '</option>';
				}
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data ref alasan
 * @file anggaran/view_periode_anggaran
 * @param  
 * @return html
 */
if (!function_exists('dropdownRefAlasan')) {

	function dropdownRefAlasan($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadDataRefAlasan($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE_ALASAN . '">' . $row->NAMA_ALASAN . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data master unit
 * @file anggaran/view_verifikasi_usulan_anggaran
 * @param  
 * @return html
 */
if (!function_exists('dropdownMstUnit')) {

	function dropdownMstUnit($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadDataMstUnit($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE_UNIT . '">' . $row->NAMA_UNIT . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data jenis barang
 * @file anggaran/view_usulan_kegiatan
 * @param  
 * @return json
 */
if (!function_exists('getJenisBarang')) {

	function getJenisBarang($ret_type) {
		$ci = & get_instance();
		$ci->load->model('anggaran/usulan_kegiatan_model');
		$data = $ci->usulan_kegiatan_model->loadDataKlasBarang();
		$ret = array();
		$ret['array'] = array();
		$ret['echo'] = array();
		foreach ($data as $value) {
			$ret['array'][$value->KODE] = $value->NAMA;
			$ret['echo'][] = $value->NAMA;
			$ret['jenis'][$value->KODE] = $value->JENIS;
		}

		if ($ret_type == 'array') {
			echo json_encode($ret['array']);
		} else if ($ret_type == 'jenis') {
			echo json_encode($ret['jenis']);
		} else if ($ret_type == 'ret') {
			return $ret['array'];
		} else {
			echo json_encode($ret['echo']);
		}
	}

}

/**
 * @function menampilkan data kegiatan unit
 * @file anggaran/view_usulan_kegiatan
 * @param  
 * @return json
 */
if (!function_exists('dropdownKegiatanUnit')) {

	function dropdownKegiatanUnit() {
		$ci = & get_instance();
		$ci->load->model('anggaran/usulan_kegiatan_model');
		$data = $ci->usulan_kegiatan_model->loadDataKegiatanUnit();
		$html = '<option value="" isAset="" jenisKeg="" klasifikasi=""> </option>';
		foreach ($data as $row) {
			$html .= '<option value="' . $row->KODE . '" isAset="' . $row->IS_KEG_ASET . '" jenisKeg="' . $row->JENIS . '" klasifikasi="' . $row->KLASIFIKASI . '">' . $row->NAMA . '</option>';
		}

		echo $html;
	}

}

/**
 * @function menampilkan data merk barang
 * @file anggaran/view_usulan_kegiatan
 * @param  
 * @return json
 */
if (!function_exists('getMerkBarang')) {

	function getMerkBarang($ret_type) {
		$ci = & get_instance();
		$ci->load->model('anggaran/usulan_kegiatan_model');
		$data = $ci->usulan_kegiatan_model->loadDataMerkBarang();
		$ret = array();
		$ret['array'] = array();
		$ret['echo'] = array();
		foreach ($data as $value) {
			$ret['array'][$value->KODE] = $value->NAMA;
			$ret['echo'][] = $value->NAMA;
		}
		if ($ret_type == 'array') {
			echo json_encode($ret['array']);
		} else {
			echo json_encode($ret['echo']);
		}
	}

}

/**
 * @function menampilkan data merk barang
 * @file anggaran/view_usulan_kegiatan
 * @param  
 * @return json
 */
if (!function_exists('getPabrikBarang')) {

	function getPabrikBarang($ret_type) {
		$ci = & get_instance();
		$ci->load->model('anggaran/usulan_kegiatan_model');
		$data = $ci->usulan_kegiatan_model->loadDataPabrikBarang();
		$ret = array();
		$ret['array'] = array();
		$ret['echo'] = array();
		foreach ($data as $value) {
			$ret['array'][$value->KODE] = $value->NAMA;
			$ret['echo'][] = $value->NAMA;
		}
		if ($ret_type == 'array') {
			echo json_encode($ret['array']);
		} else {
			echo json_encode($ret['echo']);
		}
	}

}

/**
 * @function menampilkan data satuan barang
 * @file anggaran/view_usulan_kegiatan
 * @param  
 * @return json
 */
if (!function_exists('getSatBarang')) {

	function getSatBarang($ret_type) {
		$ci = & get_instance();
		$ci->load->model('anggaran/usulan_kegiatan_model');
		$data = $ci->usulan_kegiatan_model->loadDataSatBarang();
		$ret = array();
		$ret['array'] = array();
		$ret['echo'] = array();
		$ret['array'][null] = '';	
		$ret['echo'][] = '';
		foreach ($data as $value) {
			$ret['array'][$value->KODE] = $value->NAMA;
			$ret['echo'][] = $value->NAMA;
		}
		if ($ret_type == 'array') {
			echo json_encode($ret['array']);
		} else {
			echo json_encode($ret['echo']);
		}
	}

}

/**
 * @function menampilkan data mst satuan barang
 * @file anggaran/view_rencana_pengadaan
 * @param  
 * @return json
 */
if (!function_exists('dropdownSatuanBarang')) {

	function dropdownSatuanBarang() {
		$ci = & get_instance();
		$ci->load->model('anggaran/usulan_kegiatan_model');
		$data_result = $ci->usulan_kegiatan_model->loadDataSatBarang();
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data mst satuan barang
 * @file anggaran/view_rencana_pengadaan
 * @param  
 * @return json
 */
if (!function_exists('dropdownPaketAnggaran')) {

	function dropdownPaketAnggaran() {
		$ci = & get_instance();
		$ci->load->model('anggaran/rencana_pengadaan_model');
		$data_result = $ci->rencana_pengadaan_model->loadDataPaketAnggaran();
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * <p>GET DATA RUMAH SAKIT</p>
 */
if (!function_exists('getDataRS')) {

	function getDataRS() {
		$dataRS = array();
		$ci = & get_instance();
		$ci->load->model('anggaran/usulan_kegiatan_model');
		$data = $ci->usulan_kegiatan_model->getDetDataRS();
		foreach ($data->result() as $row) {
			$dataRS['nama'] = !empty($row->MRS_NAMA) ? $row->MRS_NAMA : '';
			$dataRS['namaLengkap'] = !empty($row->MRS_NAMA) ? $row->MRS_NAMA : '';
			$dataRS['namaLengkap'] .= ' ' . (!empty($row->MRS_KOTA) ? $row->MRS_KOTA : '');
			$dataRS['kota'] = !empty($row->MRS_KOTA) ? $row->MRS_KOTA : '';
			$dataRS['alamat'] = !empty($row->MRS_ALAMAT) ? $row->MRS_ALAMAT : '';
			$dataRS['email'] = 'e-mail : ' . (!empty($row->MRS_EMAIL) ? $row->MRS_EMAIL : '');
			$dataRS['unit'] = !empty($row->MRS_NAMA_UNIT_ORG) ? $row->MRS_NAMA_UNIT_ORG : '';
			$dataRS['institusi'] = !empty($row->MRS_NAMA_INSTITUSI) ? $row->MRS_NAMA_INSTITUSI : '';
			$dataRS['telp'] = 'Telp. ' . (!empty($row->MRS_TELP1) ? $row->MRS_TELP1 : '-');
			$dataRS['faks'] = ' Faks. ' . (!empty($row->MRS_FAX1) ? $row->MRS_FAX1 : '');
			$dataRS['kontak'] = 'Telp. ' . (!empty($row->MRS_TELP1) ? $row->MRS_TELP1 : '-') . ' Faks. ' . (!empty($row->MRS_FAX1) ? $row->MRS_FAX1 : '');
			$dataRS['logo'] = !empty($row->MRS_FILE_LOGO) ? $row->MRS_FILE_LOGO : 'logo.png';
			$dataRS['npwp'] = !empty($row->MRS_NPWP) ? $row->MRS_NPWP : '';
		}
		return $dataRS;
	}

}

/**
 * @function menampilkan data master jenis kegiatan anggaran
 * @file anggaran/verifikasi_usulan_anggaran
 * @param 
 * @return html
 */
if (!function_exists('dropdownMstJenisKegiatanAnggaran')) {

	function dropdownMstJenisKegiatanAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstJenisKegiatan($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE_JENIS_KEGIATAN . '" >' . $row->NAMA_JENIS_KEGIATAN . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data master barang & non barang
 * @file anggaran/view_tab_verifikasi_usulan_barang
 * @param 
 * @return html
 */
if (!function_exists('dropdownMstBarangNonBarang')) {

	function dropdownMstBarangNonBarang($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstBarangNonBarang($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE_BARANG . '" data-kode-simak-barang="' . $row->KODE_SIMAK_BARANG . '" data-is-barang="' . $row->IS_BARANG . '" >' . $row->NAMA_BARANG . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data ruang barang
 * @file anggaran/view_usulan_kegiatan
 * @param  
 * @return json
 */
if (!function_exists('getRuangBarang')) {

	function getRuangBarang($ret_type) {
		$ci = & get_instance();
		$ci->load->model('anggaran/usulan_kegiatan_model');
		$data = $ci->usulan_kegiatan_model->loadDataMstRuang();
		$ret = array();
		$ret['array'] = array();
		$ret['echo'] = array();

		//special char
		$src = array('“', '”');
		$rep = array('"', '"');
		foreach ($data as $value) {
			$nama = str_replace($src, $rep, $value->NAMA);
			$ret['array'][$value->KODE] = $nama;
			$ret['echo'][] = $nama;
		}
		if ($ret_type == 'array') {
			echo json_encode($ret['array']);
		} else {
			echo json_encode($ret['echo']);
		}
	}

}

/**
 * @function menampilkan data konstanta usulan
 * @file anggaran/view_usulan_kegiatan
 * @param  
 * @return json
 */
if (!function_exists('getKonstantaUsulan')) {

	function getKonstantaUsulan($jenis, $ret_type) {
            
            $ret = array();
            
            $ret['peruntukan_aset']['array'][PERUNTUKAN_ASET_GANTI] = 'Penggantian';
            $ret['peruntukan_aset']['array'][PERUNTUKAN_ASET_TAMBAH] = 'Penambahan Layanan';
            $ret['peruntukan_aset']['array'][PERUNTUKAN_ASET_RUTIN] = 'Rutin';
            $ret['peruntukan_aset']['echo'][] = 'Penggantian';
            $ret['peruntukan_aset']['echo'][] = 'Penambahan Layanan';
            $ret['peruntukan_aset']['echo'][] = 'Rutin';
        
            $ret['periode_ambil_barang']['array'][PERIODE_AMBIL_BARANG_TAHUN] = 'Tahunan';
            $ret['periode_ambil_barang']['array'][PERIODE_AMBIL_BARANG_BULAN] = 'Bulanan';
            $ret['periode_ambil_barang']['array'][PERIODE_AMBIL_BARANG_TRIWULAN] = 'Triwulanan';
            $ret['periode_ambil_barang']['array'][PERIODE_AMBIL_BARANG_SEMESTER] = 'Semesteran';
            $ret['periode_ambil_barang']['array'][PERIODE_AMBIL_BARANG_HARIAN] = 'Harian';
            $ret['periode_ambil_barang']['echo'][] = 'Tahunan';
            $ret['periode_ambil_barang']['echo'][] = 'Bulanan';
            $ret['periode_ambil_barang']['echo'][] = 'Triwulanan';
            $ret['periode_ambil_barang']['echo'][] = 'Semesteran';
            $ret['periode_ambil_barang']['echo'][] = 'Harian';
        
            if ($ret_type == 'ret') {
                return $ret[$jenis]['array'];
            } else {
                echo json_encode($ret[$jenis][$ret_type]);
            }
            
	}

}

/**
 * @function menampilkan data menu klasifikasi anggaran
 * @file anggaran/view_klasifikasi_anggaran
 * @param 
 * @return html
 */
if (!function_exists('menuKlasifikasiAnggaran')) {

	function menuKlasifikasiAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$response = array();
		$data_result = $ci->global_anggaran_model->loadMenuKlasifikasiAnggaran($param);
		if ($data_result) {
			$response = $data_result;
		}
		return $response;
	}

}

if (!function_exists('dropdownKlasifikasiBarang')) {

	function dropdownKlasifikasiBarang() {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstBarangNonBarang($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE_BARANG . '" data-kode-simak-barang="' . $row->KODE_SIMAK_BARANG . '" data-is-barang="' . $row->IS_BARANG . '" >' . $row->NAMA_BARANG . '</option>';
			}
		}
		echo $data;
	}

}


/**
 * @function menampilkan data master barang & non barang
 * @file anggaran/view_tab_verifikasi_usulan_barang
 * @param kode, nama
 * @return html
 */
if (!function_exists('dropdownRefJenisPengadaan')) {

	function dropdownRefJenisPengadaan($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadRefJenisPengadaan($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '"data-kode-parent="'. $row->KODE_PARENT .'">' . $row->NAMA_HIERARCHY . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan satker per unit group
 * @file anggaran/view_usulan_kegiatan
 * @param 
 * @return html
 */
if (!function_exists('showDropdownSatkerByUnitGroup')) {

	function showDropdownSatkerByUnitGroup($attributes = 'name="satker" id="satker" style="width: 350px;"') {
		$ci = & get_instance();
		$ci->load->model(array('administrasi/instalasi_model', 'administrasi/master_model'));
		$isAdmin = $ci->session->userdata('isadmin');
		$userGroupId = $ci->session->userdata('usergroupid');
		$dataUser = $ci->master_model->Get_Group($userGroupId);
		$unitSatkerUser = $dataUser[0]->MST_UNIT_MSU_KODE;

		$list_ins = $ci->instalasi_model->getSatkerByUnitSatkerUser($unitSatkerUser, $isAdmin);

		echo '<select ' . $attributes . '>';
		if (!empty($list_ins)) {
			foreach ($list_ins as $row) {
				echo '<option value="' . $row['MSU_KODE'] . '">' . $row['MSU_NAMA'] . '</option>';
			}
		}
		echo '</select>';
	}

}

/**
 * @function menampilkan satker per unit user
 * @file anggaran/view_usulan_kegiatan
 * @param 
 * @return html
 */
if (!function_exists('dropdownSatkerByUnitUser')) {

	function dropdownSatkerByUnitUser($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/usulan_kegiatan_model');
		$data = '';
		$list = $ci->usulan_kegiatan_model->loadSatkerByUser($param);

		if (!empty($list)) {
			foreach ($list as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}

		echo $data;
	}

}

/**
 * @function menampilkan data master kelompok non barang
 * @file anggaran/view_mst_non_barang
 * @param kode, nama
 * @return html
 */
if (!function_exists('dropdownMstKelompokNonBarang')) {

	function dropdownMstKelompokNonBarang($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstKelompokNonBarang($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '" data-is-aktif="' . $row->IS_AKTIF . '" data-kode-nama="' . $row->KODE_NAMA . '" >' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data referensi satuan barang
 * @file anggaran/view_mst_non_barang
 * @param 
 * @return html
 */
if (!function_exists('dropdownRefSatuanBarang')) {

	function dropdownRefSatuanBarang($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadRefSatuanBarang($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '" data-kode-nama="' . $row->KODE_NAMA . '" >' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}


/**
 * @function menampilkan data master sumber dana
 * @file anggaran/view_rup
 * @param 
 * @return html
 */
if (!function_exists('dropdownMstSumberDana')) {

	function dropdownMstSumberDana($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstSumberDana($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data master sumber dana
 * @file anggaran/view_rup
 * @param 
 * @return html
 */
if (!function_exists('dropdownListBulan')) {

	function dropdownListBulan($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadListBulan($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '" data-no-urut="' . $row->NO_URUT . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data master paket anggaran
 * @file anggaran/view_rup
 * @param 
 * @return html
 */
if (!function_exists('dropdownPaketAnggaran')) {

	function dropdownPaketAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstPaketAnggaran($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}


/**
 * @function validasi server
 * @file anggaran/rup, 
 * @param 
 * @return html
 */
if (!function_exists('validate_server')) {

	function validate_server($required, & $valid, & $msg, $value, $label) {
		if ($required === 'required') {
			if (empty($value)) {
				$valid = false;
				$msg[] = 'Data tidak valid, silahkan melengkapi <u><b>' . $label . '</b></u><br><br>';
			}
		}
	}

}


/**
 * @function menampilkan data master barang
 * @file anggaran/view_rup
 * @param 
 * @return html
 */
if (!function_exists('dropdownMstBarang')) {

	function dropdownMstBarang($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstBarang($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data master non barang
 * @file anggaran/view_rup
 * @param 
 * @return html
 */
if (!function_exists('dropdownMstNonBarang')) {

	function dropdownMstNonBarang($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstNonBarang($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data transaksi rup
 * @file anggaran/view_surat_persetujuan
 * @param 
 * @return html
 */
if (!function_exists('dropdownTransRup')) {

	function dropdownTransRup($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadTransRup($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE_RUP . '">' . $row->NO_RUP . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data jenis dokumen
 * @file anggaran/view_usulan_kegiatan
 * @param 
 * @return html
 */
if (!function_exists('dropdownJenisFilePengadaan')) {

	function dropdownJenisFilePengadaan() {
		$ci = & get_instance();
		$ci->load->model('anggaran/usulan_kegiatan_model');
		$data_result = $ci->usulan_kegiatan_model->loadDataJenisFilePengadaan();
		$data = '';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}


/**
 * @function menampilkan data ref sub alokasi
 * @file anggaran/view_sp
 * @param 
 * @return html
 */
if (!function_exists('dropdownRefSubAlokasi')) {

	function dropdownRefSubAlokasi($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadDataRefSubAlokasi($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}

if (!function_exists('dropdownJmlLampiranBerkas')) {

	function dropdownJmlLampiranBerkas($max_lampiran = 10) {
		for ($min_lampiran = 0; $min_lampiran <= $max_lampiran; $min_lampiran++) {
			if ($min_lampiran === 0) {
				echo'<option value="">-</option>';
			} else {
				echo'<option value="' . $min_lampiran . '">' . $min_lampiran . ' Berkas</option>';
			}
		}
	}

}

if (!function_exists('dropdownMstTemplatePaket')) {

	function dropdownMstTemplatePaket($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstPaketTemplate($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}

if (!function_exists('dropdownRefPokjaPengadaan')) {

	function dropdownRefPokjaPengadaan($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadRefPokjaPengadaan($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * <p>FORMAT NO, HILANGKAN TITIK</p>
 */
if (!function_exists('formatRealNumber')) {

	function formatRealNumber($x) {
		return str_replace('.', '', $x);
	}

}

/**
 * <p>FORMAT NO, HILANGKAN TITIK</p>
 */
if (!function_exists('formatRealNumberUsulan')) {

	function formatRealNumberUsulan($x) {
		$x = str_replace('.', '', $x);
		return str_replace(',', '.', $x);
	}

}

/**
 * @function menampilkan data kegiatan unit
 * @file anggaran/view_pokja_pengadaan
 */
if (!function_exists('getDataKegiatanUnit')) {

	function getDataKegiatanUnit($ret_type = 'echo') {
		$ci = & get_instance();
		$ci->load->model('anggaran/usulan_kegiatan_model');
		$data = $ci->usulan_kegiatan_model->loadDataKegiatanUnit();
		$ret = array();
		$ret['array'] = array();
		$ret['echo'] = array();
		foreach ($data as $value) {
			$ret['array'][$value->KODE] = $value->NAMA;
			$ret['echo'][] = $value->NAMA;
		}
		if ($ret_type == 'array') {
			echo json_encode($ret['array']);
		} else {
			echo json_encode($ret['echo']);
		}
	}

}

/**
 * @function menampilkan data referensi posisi panitia
 * @file anggaran/view_pokja_pengadaan
 */
if (!function_exists('getDataPosisiPanitia')) {

	function getDataPosisiPanitia($ret_type = 'echo') {
		$ci = & get_instance();
		$ci->load->model('anggaran/pokja_pengadaan_model');
		$data = $ci->pokja_pengadaan_model->loadDataRefPosisi();
		$ret = array();
		$ret['array'] = array();
		$ret['echo'] = array();
		foreach ($data as $value) {
			$ret['array'][$value->KODE] = $value->NAMA;
			$ret['echo'][] = $value->NAMA;
		}
		if ($ret_type == 'array') {
			echo json_encode($ret['array']);
		} else {
			echo json_encode($ret['echo']);
		}
	}

}

/**
 * @function menampilkan data master pegawai
 * @file anggaran/view_pokja_pengadaan
 */
if (!function_exists('getDataPegawai')) {

	function getDataPegawai($ret_type = 'echo') {
		$ci = & get_instance();
		$ci->load->model('anggaran/pokja_pengadaan_model');
		$data = $ci->pokja_pengadaan_model->loadDataPegawai();
		$ret = array();
		$ret['array'] = array();
		$ret['echo'] = array();
		foreach ($data as $value) {
			$ret['array'][$value->KODE] = $value->NAMA;
			$ret['echo'][] = $value->NAMA;
		}
		if ($ret_type == 'array') {
			echo json_encode($ret['array']);
		} else {
			echo json_encode($ret['echo']);
		}
	}

}


if (!function_exists('dropdownMstSupplier')) {

	function dropdownMstSupplier($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadMstSupplier($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}


if (!function_exists('dropdownRefJenisFileDokPengadaan')) {

	function dropdownRefJenisFileDokPengadaan($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadRefJenisFileDokumen();
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}

if (!function_exists('dropdownRefKlasifikasiBarang')) {

	function dropdownRefKlasifikasiBarang($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadKlasifikasiBarang($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}

if (!function_exists('dropdownRefKlasifikasiKegUnitRs')) {

	function dropdownRefKlasifikasiKegUnitRs($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadRefKlasifikasiKegUnitRs($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}

if (!function_exists('dropdownRefSyaratKelengkapanBarang')) {

	function dropdownRefSyaratKelengkapanBarang($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadRefSyaratKelengkapanBarang($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data PPN
 * @file anggaran/view_usulan_kegiatan
 */
if (!function_exists('dropdownMstPPN')) {

	function dropdownMstPPN($showAll = false) {
		$ci = & get_instance();
		$ci->load->model('anggaran/usulan_kegiatan_model');
		$data_result = $ci->usulan_kegiatan_model->getMstPPN($showAll);
		$data = '<option value="0">---</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->PERSEN . '">' . $row->PERSEN . ' %</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data transaksi pengadaan
 * @file anggaran/view_trans_spk
 */
if (!function_exists('dropdownTransPengadaan')) {

    function dropdownTransPengadaan($tambah = false, $ret_type = 'echo') {
        $ci = & get_instance();
        $ci->load->model('anggaran/trans_spk_model');
        $data_result = $ci->trans_spk_model->getTransPengadaan($tambah);
        $data = '<option value="">...</option>';
        if ($data_result) {
            foreach ($data_result->result() as $row) {
                $data .= '<option value="' . $row->ID_TRANS . '">' . $row->NAMA_TRANS . '</option>';
            }
        }
        if ($ret_type == 'echo') {
            echo $data;
        } else if ($ret_type == 'ret') {
            return $data;
        }
        
    }

}

/**
 * @function menampilkan data tipe barang
 * @file anggaran/view_usulan_kegiatan
 */
if (!function_exists('getTipeBarang')) {

	function getTipeBarang($ret_type) {
		$ci = & get_instance();
		$ci->load->model('anggaran/usulan_kegiatan_model');
		$data = $ci->usulan_kegiatan_model->loadDataTipeBarang();
		$ret = array();
		$ret['array'] = array();
		$ret['echo'] = array();	
		$ret['array'][null] = '';	
		$ret['echo'][] = '';	
		foreach ($data as $value) {
			$ret['array'][$value->KODE] = $value->NAMA;
			$ret['echo'][] = $value->NAMA;
		}
		if ($ret_type == 'array') {
			echo json_encode($ret['array']);
		} else {
			echo json_encode($ret['echo']);
		}
	}

}


/**
 * @function menampilkan data usulan alokasi unit
 * @file anggaran/view_input_usulan_kebutuhan_anggaran
 * @param  kode_periode, perihal
 * @return html
 */
if (!function_exists('dropdownUsulanAlokasiUnit')) {

	function dropdownUsulanAlokasiUnit($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadTransUsulanAlokasiUnit($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '" >' . $row->PERIHAL . '</option>';
			}
		}
		echo $data;
	}

}


/**
 * @function menampilkan data usulan kebutuhan anggaran
 * @file anggaran/view_input_telaah_kebutuhan_anggaran
 * @param  kode_periode, perihal
 * @return html
 */
if (!function_exists('dropdownUsulanKebutuhanAnggaran')) {

	function dropdownUsulanKebutuhanAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadTransUsulanKebutuhanAnggaran($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '" >' . $row->USULAN . '</option>';
			}
		}
		echo $data;
	}

}

/**
 * @function menampilkan data telaah kebutuhan anggaran
 * @file anggaran/view_input_rup_kebutuhan_anggaran
 * @param  kode_periode, perihal
 * @return html
 */
if (!function_exists('dropdownTelaahKebutuhanAnggaran')) {

	function dropdownTelaahKebutuhanAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadTransTelaahKebutuhanAnggaran($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '" >' . $row->TELAAH . '</option>';
			}
		}
		echo $data;
	}
}


/**
 * @function menampilkan data Rup kebutuhan anggaran
 * @file anggaran/view_input_sp_kebutuhan_anggaran
 * @param  kode_periode, perihal
 * @return html
 */
if (!function_exists('dropdownRupKebutuhanAnggaran')) {

	function dropdownRupKebutuhanAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadTransRupKebutuhanAnggaran($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '" >' . $row->URAIAN . '</option>';
			}
		}
		echo $data;
	}
}


/**
 * @function menampilkan data SP kebutuhan anggaran
 * @file anggaran/view_input_hps_kebutuhan_anggaran
 * @param  kode_periode, perihal
 * @return html
 */
if (!function_exists('dropdownSpKebutuhanAnggaran')) {

	function dropdownSpKebutuhanAnggaran($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadTransSpKebutuhanAnggaran($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '" >' . $row->URAIAN . '</option>';
			}
		}
		echo $data;
	}
}

/**
 * @function menampilkan data PPK
 * @file anggaran/view_rup
 * @return html
 */
if (!function_exists('dropdownPPK')) {

	function dropdownPPK($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadPPK($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '" >' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}
}

/** Mengambil informasi Rumah Sakit. */
if (!function_exists('getInformasiRS')) {
    function getInformasiRS() {
        $ci = & get_instance();
        $ci->load->model('main/main_model');
        $dataRS = $ci->main_model->getDataRS();
        $data['nama'] = !empty($dataRS->MRS_NAMA) ? $dataRS->MRS_NAMA : '';
        $data['namaLengkap'] = !empty($dataRS->RS_NAMA_LONG) ? $dataRS->RS_NAMA_LONG : '';
        $data['namaUnitOrganisasi'] = !empty($dataRS->MRS_NAMA_UNIT_ORG) ? $dataRS->MRS_NAMA_UNIT_ORG : '';
        $data['namaInstitusi'] = !empty($dataRS->MRS_NAMA_INSTITUSI) ? $dataRS->MRS_NAMA_INSTITUSI : '';
        $data['kota'] = !empty($dataRS->MRS_KOTA) ? $dataRS->MRS_KOTA : '';
        $data['alamat'] = !empty($dataRS->MRS_ALAMAT) ? $dataRS->MRS_ALAMAT : '';
        $data['telp'] = !empty($dataRS->MRS_TELP1) ? $dataRS->MRS_TELP1 : '-';
        $data['fax'] = !empty($dataRS->MRS_FAX1) ? $dataRS->MRS_FAX1 : '';
        $data['logo'] = !empty($dataRS->MRS_FILE_LOGO) ? $dataRS->MRS_FILE_LOGO : 'logo.png';
        $data['website'] = !empty($dataRS->MRS_WEBSITE) ? $dataRS->MRS_WEBSITE : '';
        $data['email'] = !empty($dataRS->MRS_EMAIL) ? $dataRS->MRS_EMAIL : '';
        $data['npwp'] = !empty($dataRS->MRS_NPWP) ? $dataRS->MRS_NPWP : '';

        return $data;
    }
}

/**
 * @function menampilkan data ref status kembali SPA
 * @file anggaran/view_trans_revisi_sp
 * @return html
 */
if (!function_exists('dropdownStatusKembaliSPA')) {

	function dropdownStatusKembaliSPA($param = array()) {
		$ci = & get_instance();
		$ci->load->model('anggaran/global_anggaran_model');
		$data_result = $ci->global_anggaran_model->loadRefStatusKembali($param);
		$data = '<option value="">...</option>';
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data .= '<option value="' . $row->KODE . '" >' . $row->NAMA . '</option>';
			}
		}
		echo $data;
	}
}


if(!function_exists('get_mime_content_type')) {

    function get_mime_content_type($filename) {

        $mime_types = array(

            'txt' => 'text/plain',
            'htm' => 'text/html',
            'html' => 'text/html',
            'php' => 'text/html',
            'css' => 'text/css',
            'js' => 'application/javascript',
            'json' => 'application/json',
            'xml' => 'application/xml',
            'swf' => 'application/x-shockwave-flash',
            'flv' => 'video/x-flv',

            // images
            'png' => 'image/png',
            'jpe' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'jpg' => 'image/jpeg',
            'gif' => 'image/gif',
            'bmp' => 'image/bmp',
            'ico' => 'image/vnd.microsoft.icon',
            'tiff' => 'image/tiff',
            'tif' => 'image/tiff',
            'svg' => 'image/svg+xml',
            'svgz' => 'image/svg+xml',

            // archives
            'zip' => 'application/zip',
            'rar' => 'application/x-rar-compressed',
            'exe' => 'application/x-msdownload',
            'msi' => 'application/x-msdownload',
            'cab' => 'application/vnd.ms-cab-compressed',

            // audio/video
            'mp3' => 'audio/mpeg',
            'qt' => 'video/quicktime',
            'mov' => 'video/quicktime',

            // adobe
            'pdf' => 'application/pdf',
            'psd' => 'image/vnd.adobe.photoshop',
            'ai' => 'application/postscript',
            'eps' => 'application/postscript',
            'ps' => 'application/postscript',

            // ms office
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'rtf' => 'application/rtf',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',

            // open office
            'odt' => 'application/vnd.oasis.opendocument.text',
            'ods' => 'application/vnd.oasis.opendocument.spreadsheet',
        );
        $exploded = explode('.',$filename);
        $ext = strtolower(array_pop($exploded));

        if (!empty($exploded)) {
            if (array_key_exists($ext, $mime_types)) {
                return $mime_types[$ext];
            }
            elseif (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME);
                $mimetype = finfo_file($finfo, $filename);
                finfo_close($finfo);
                return $mimetype;
            }
            else {
                return 'application/octet-stream';
            }
        }
    }
}