<?php

function get_ip_jasper() {
	$ipnya = "10.100.254.200:8080";
	return $ipnya;
}

if (!function_exists('generate_sjp')) {

	function generate_sjp($data) {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		//ambil peserta berdasar no kartu
		$get_ws_pst = $ci->application_model->get_ws('get_no_pst');
		$url = $get_ws_pst->result_array[0]['swsserv_alamat_server'];
		$fungsi = $get_ws_pst->result_array[0]['swsserv_fungsi_3party'];
		$hasil = $url . $fungsi . '?no_ka=' . $data[0];
		if (is_null($hasil)) {
			echo "gagal ambil no peserta dari server";
			return '0';
		} else {
			//ambil generate sjp
			$get_ws_generate_sjp = $ci->application_model->get_ws('generate_sjp');
			$url = $get_ws_generate_sjp->result_array[0]['swsserv_alamat_server'];
			$fungsi = $get_ws_generate_sjp->result_array[0]['swsserv_fungsi_3party'];
			$no_sjp = generate_no_sjp($url, $fungsi, $data[0], $data[1], $data[2], $data[3], $data[4], $data[5], $data[6], $data[7], $data[8], $hasil, $data[9]);
			if (is_null($no_sjp->return)) {
				echo "gagal ambil no sjp dari server";
				return '0';
			} else {
				print_r($no_sjp);
				die();
				return $no_sjp;
			}
		}
	}

}

if (!function_exists('get_no_kartu_url')) {

	function get_no_kartu_url($no) {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');

		$get_ws_pst = $ci->application_model->get_ws('get_no_pst');
		$url = $get_ws_pst->result_array[0]['swsserv_alamat_server'];
		$url = 'http://10.100.254.20:8081/w_serv/';
		$fungsi = $get_ws_pst->result_array[0]['swsserv_fungsi_3party'];
		$ws = $url . $fungsi . '?no_ka=' . $no;
		return $ws;
	}

}

/* if (!function_exists('get_no_kartu_ws')) {

	function get_no_kartu_ws($no) {
	$ci = & get_instance();
	$ci->load->model('administrasi/application_model');

	$get_ws_pst = $ci->application_model->get_ws('get_no_pst');
	$url = $get_ws_pst->result_array[0]['swsserv_alamat_server'];
	$fungsi = $get_ws_pst->result_array[0]['swsserv_fungsi_3party'];
	$ws=$url.$fungsi.'?no_ka='.$no;
	return $ws;
	/*
	$client = new soapclient($url);
	$param = array('no_ka' => $no);
	$response = $client->$fungsi($param);
	if (is_null($hasil->return)) {
	echo "gagal ambil no peserta dari server";
	return '0';
	} else{
	return $response;
	}

	}

	} */

if (!function_exists('generate_no_sjp')) {

	function generate_no_sjp($no, $no_mr, $tgl_reg, $ppk_rujuk, $tgl_rujuk, $no_rujuk, $kd_diag, $mins_kode, $kd_kamar, $hasil, $cat_khusus) {
		/* ambil nama web service */
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		//ambil ws get_no_sjp
		$get_ws_generate_sjp = $ci->application_model->get_ws('generate_sjp');
		$url = $get_ws_generate_sjp->result_array[0]['swsserv_alamat_server'];
		$fungsi = $get_ws_generate_sjp->result_array[0]['swsserv_fungsi_3party'];
		// ambil data ppk rs
		$get_kode_rs = $ci->application_model->get_ppkrs();
		$kode_rs = $get_kode_rs->result_array[0]['mrs_kode'];
		$r_rwt = '';
		$kls_rwt = '';
		//$data_peserta=get_no_kartu($no);
		if ($mins_kode == '') {
			echo "kode instalasi belum terkirim";
		} else {
			//ambil data tingkat pelayanan
			$get_tk_ply_askes = $ci->application_model->map_tk_ply_askes(substr($mins_kode, 0, 2));
			$tk_ply = $get_tk_ply_askes->result_array[0]['mtrsas_tkply_askes'];
			//ambil data poli
			$get_poli_askes = $ci->application_model->map_poli_askes($mins_kode);
			$kd_poli = $get_poli_askes->result_array[0]['mprsas_poli_askes'];
			if ($tk_ply == '3') {
				if ($kd_kamar == '') {
					echo "kode ruang rawat atau kamr rawat belum dikirim belum terkirim";
				} else {
					//ambil mapping ruang rawat dan kelas rawat askes
					$get_ruang_kelas_askes = $ci->application_model->map_ruang_kelas_askes($kd_kamar);
					$r_rwt = $get_ruang_kelas_askes->result_array[0]['mrrsas_rrawat_askes'];
					$kls_rwt = $get_ruang_kelas_askes->result_array[0]['mkrsas_kdklsrwt_askes'];
				}
			} else {
				$r_rwt = '';
				$kls_rwt = '';
			}
		}
		//ambil username
		$id_user = $ci->session->userdata('username');
		$tgl_lahir = $hasil->return->item[4] . '00';
		$tgl_reg_pst = $tgl_reg . ' 00:00:00.000';
		$tgl_rujuk_pst = $tgl_rujuk . ' 00:00:00.000';
		$catt_khusus = $cat_khusus;
		if (is_null($no_mr) or $no_mr == '') {
			$no_mr = '-';
		}
		/* parameter generate sjp 
			jns_pel_sjp (3,4) ==> tingkat pelayanan ==> 3 (rawat jalan)
			jns_sjp (0,1) ==> jenis sjp (0) ==> 0
			no_ka_baru ==> no kartu peserta ==> 0000172015929
			flag_ka (0,1) ==> flag kartu peserta (1) ==> 1
			pisa_pst ==> status pisa peserta (berdasar kartu) ==> p
			nm_pst ==> nama peserta (berdasar kartu) ==> sjamsul arifin
			tgl_lhr_pst ==> tanggal lahir peserta (berdasar kartu) ==> 05/10/1973
			jk_pst ==> jenis kelamin peserta (berdasar kartu) ==> l
			mr_pst ==> medical report peserta (berdasar kartu) ==> 43434
			tgl_sjp ==> tanggal sjp (tanggal create sjp saat registrasi) ==> 05/10/2013
			tgl_rujuk_awal ==> tanggal rujukan  dari ppk ==> 04/10/2013
			no_rujukan ==> no rujukan dari ppk ==> 1111
			ppk_pst ==> kode ppk dari kartu ==> 12010901
			kd_poli (kode rs) ==> kode poli saat registrasi ==> ans
			kd_diagnosa ==> kode diagnosa saat registrasi ==> i10
			ruang_rwt ==> ruang rawat saat registrasi
			kls_rwt ==> kelas rawat saat registrasi
			catt_khusus ==> datatan khusus
			id_user ==> id user
			kode_ppk ==> kode ppk rs ==> 1202r001
		 */
		$client = new soapclient($url);
		$param = array('jns_pel_sjp' => $tk_ply, 'jns_sjp' => '0', 'no_ka_baru' => $no,
			'flag_ka' => '1', 'pisa_pst' => $hasil->return->item[1], 'nm_pst' => $hasil->return->item[2],
			'tgl_lhr_pst' => $tgl_lahir, 'jk_pst' => $hasil->return->item[3],
			'mr_pst' => $no_mr, 'tgl_sjp' => $tgl_reg_pst, 'tgl_rujuk_awal' => $tgl_rujuk_pst, 'no_rujukan' => $no_rujuk,
			'ppk_pst' => $ppk_rujuk, 'kd_poli' => $kd_poli, 'kd_diagnosa' => $kd_diag, 'ruang_rwt' => $r_rwt,
			'kls_rwt' => $kls_rwt, 'catt_khusus' => $catt_khusus, 'id_user' => $id_user, 'kode_ppk' => $kode_rs);
		print_r($param);
		die();
		$response = $client->$wsFunc($param);
		return $response;
	}

}

// 23-jan-13 00:00:00 
if (!function_exists('orcl_timeto_date')) {

	function orcl_timeto_date($date) {
		$arr = explode(' ', $date);
		$tgl = $arr[0];
		$tgl = explode('-', $tgl);
		$day = $tgl[0];
		$month = $tgl[1];
		$year = $tgl[2];

		$arr_bulan = array('jan' => '01', 'feb' => '02', 'mar' => '03',
			'apr' => '04', 'may' => '05', 'jun' => '06', 'jul' => '07', 'aug' => '08',
			'sep' => '09', 'oct' => '10', 'nov' => '11', 'dec' => '12');
		return $day . "-" . $arr_bulan[$month] . "-20" . $year;
	}

}

if (!function_exists('date_indonesia')) {

	function date_indonesia($date) {
		$arr = explode('-', $date);
		$tgl = $arr[0];
		$bulan = $arr[1];
		$tahun = $arr[2];

		$arr_bulan = array('jan' => 'januari', 'feb' => 'februari', 'mar' => 'maret',
			'apr' => 'april', 'may' => 'mei', 'jun' => 'juni', 'jul' => 'juli', 'aug' => 'agustus',
			'sep' => 'september', 'oct' => 'oktober', 'nov' => 'november', 'dec' => 'desember');
		return $tgl . "-" . $arr_bulan[$bulan] . "-" . $tahun;
	}

}

//12-02-2013
if (!function_exists('date_indonesia_lable')) {

	function date_indonesia_lable($date) {
		$arr = explode('-', $date);
		$tgl = $arr[0];
		$bulan = $arr[1];
		$tahun = $arr[2];

		$arr_bulan = array('01' => 'januari', '02' => 'februari', '03' => 'maret',
			'04' => 'april', '05' => 'mei', '06' => 'juni', '07' => 'juli', '08' => 'agustus',
			'09' => 'september', '10' => 'oktober', '11' => 'november', '12' => 'desember');
		return $tgl . " " . $arr_bulan[$bulan] . " " . $tahun;
	}

}

/* membuat tanggal seperti inggris */
if (!function_exists('date_inggris_lable')) {

	function date_inggris_lable($date) {
		$arr = explode('-', $date);
		$tgl = $arr[0];
		$bulan = $arr[1];
		$tahun = $arr[2];

		$arr_bulan = array('01' => 'january', '02' => 'february', '03' => 'march',
			'04' => 'april', '05' => 'may', '06' => 'june', '07' => 'july', '08' => 'august',
			'09' => 'september', '10' => 'october', '11' => 'november', '12' => 'december');
		return $tgl . " " . $arr_bulan[$bulan] . " " . $tahun;
	}

}


if (!function_exists('get_day_indonesian')) {

	function get_day_indonesian($date) {
		$arr = explode('-', $date);
		$tgl = $arr[0];
		$bulan = $arr[1];
		$tahun = $arr[2];
		$today = date('n', strtotime($tahun . '/' . $bulan . '/' . $tgl));

		$arr_hari = array(1 => 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu');
		return $arr_hari[$today];
	}

}

if (!function_exists('get_month_en')) {

	function get_month_en($kode_bulan) {
		$kode_bulan = intval($kode_bulan);
		settype($kode_bulan, 'string');

		$dt_bulan = array('1' => 'january', '2' => 'february', '3' => 'march',
			'4' => 'april', '5' => 'may', '6' => 'june', '7' => 'july', '8' => 'august',
			'9' => 'september', '10' => 'october', '11' => 'november', '12' => 'december');
		return $dt_bulan[$kode_bulan];
	}

}

if (!function_exists('bulan_indonesia')) {

	function bulan_indonesia($bulan) {
		$bulan = intval($bulan);
		settype($bulan, 'string');
		$arr_bulan = array('1' => 'januari', '2' => 'februari', '3' => 'maret',
			'4' => 'april', '5' => 'mei', '6' => 'juni', '7' => 'juli', '8' => 'agustus',
			'9' => 'september', '10' => 'oktober', '11' => 'november', '12' => 'desember');
		return $arr_bulan[$bulan];
	}

}

if (!function_exists('array_bulan_indonesia')) {

	function array_bulan_indonesia($ret_print = 'return', $ret_type = 'assoc') {
		$bulan = array('01' => 'januari', '02' => 'februari', '03' => 'maret',
			'04' => 'april', '05' => 'mei', '06' => 'juni', '07' => 'juli', '08' => 'agustus',
			'09' => 'september', '10' => 'oktober', '11' => 'november', '12' => 'desember');
		$ret['array'] = array_values($bulan);
		$ret['assoc'] = $bulan;
		if ($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		} else {
			return $ret[$ret_type];
		}
	}

}

if (!function_exists('date_international')) {

	function date_international($date) {
		$arr = explode('-', str_replace('/', '-', $date));
		$tgl = $arr[0];
		$bulan = strtoupper($arr[1]);
		$tahun = $arr[2];

		$arr_bulan = array('januari' => 'jan', 'februari' => 'feb', 'maret' => 'mar',
			'april' => 'apr', 'mei' => 'may', 'juni' => 'jun', 'july' => 'jul', 'agustus' => 'aug',
			'september' => 'sep', 'oktober' => 'oct', 'november' => 'nov', 'desember' => 'des');

		$arr_bulan_angka = array('01' => 'jan', '02' => 'feb', '03' => 'mar',
			'04' => 'apr', '05' => 'may', '06' => 'jun', '07' => 'jul', '08' => 'aug',
			'09' => 'sep', '10' => 'oct', '11' => 'nov', '12' => 'dec');

		if (substr($bulan, 0, 1) == '0' || substr($bulan, 0, 1) == '1') {
			return $tgl . "-" . $arr_bulan_angka[$bulan] . "-" . substr($tahun, 2, 2);
		} else {
			return $tgl . "-" . $arr_bulan[$bulan] . "-" . $tahun;
		}
	}

}
/*
 * reverse date from dd-mm-yyyy format to yyyy-mm-dd
 * 
 */
if (!function_exists('date_reverse')) {

	function date_reverse($date, $separator = '-') {
		$d = substr($date, 0, 2);
		$m = substr($date, 3, 2);
		$y = substr($date, 6, 4);

		return $y . $separator . $m . $separator . $d;
	}

}

if (!function_exists('format_uang_ke_db')) {

	function format_uang_ke_db($num) {
		$num = str_replace('.', '', $num);
		$num = str_replace(',', '.', $num);
		return $num;
	}

}


if (!function_exists('tglsekarang')) {

	function tglsekarang() {
		$today = date("d-m-y");
		return $today;
	}

}

if (!function_exists('jamsekarang')) {

	function jamsekarang() {
		$jam = date("h:i:s");
		return $jam;
	}

}

if (!function_exists('show_dropdown_ply_gedung')) {

	function show_dropdown_ply_gedung() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_ply_gedung();

		echo '<select name="ply_gedung" id="ply_gedung">';
		echo '<option value="">...</option>';
		foreach ($data as $gedung) {
			echo '<option value="' . $gedung->mpge_kode . '">' . $gedung->mpge_nama . '</option>';
		}
		echo '</select>';
	}

}

if (!function_exists('show_dropdown_instalasi')) {

	function show_dropdown_instalasi($attribute = 'name="instalasi" id="instalasi"', $default_value = '0', $default_name = '-- all --', $params = array()) {
		$ci = & get_instance();
		$ci->load->model('administrasi/instalasi_model');
		$list_ins = $ci->instalasi_model->getAll($params);

		$tree = build_tree($list_ins);

		echo '<select ' . $attribute . '>';
		echo '<option value="' . $default_value . '">' . $default_name . '</option>';
		print_tree($tree);
		echo '</select>';
	}

}

if (!function_exists('show_dropdown_instalasi_exclude_level3')) {

	function show_dropdown_instalasi_exclude_level3() {
		$ci = & get_instance();
		$ci->load->model('administrasi/instalasi_model');
		$list_ins = $ci->instalasi_model->get_all_except_lev3();

		$tree = build_tree($list_ins);

		echo '<select name="instalasi" id="instalasi">';
		echo '<option value="0">...</option>';
		print_tree($tree);
		echo '</select>';
	}

}

if (!function_exists('show_dropdown_satker')) {

	function show_dropdown_satker($attributes = 'name="satker" id="satker"', $default_value = '0', $default_name = '-- all --') {
		$ci = & get_instance();
		$ci->load->model('administrasi/instalasi_model');
		$list_ins = $ci->instalasi_model->getAllSatker();

		echo '<select ' . $attributes . '>';
		echo '<option value="' . $default_value . '">' . $default_name . '</option>';
		foreach ($list_ins as $key => $value) {
			echo '<option value="' . $value['kode'] . '">' . $value['name'] . '</option>';
		}
		echo '</select>';
	}

}

if (!function_exists('show_multi_select_instalasi')) {

	function show_multi_select_instalasi() {
		$ci = & get_instance();
		$ci->load->model('administrasi/instalasi_model');
		$list_ins = $ci->instalasi_model->get_all();

		$tree = build_tree($list_ins);
		$return = '<div id="main_ul"><ul><li><input type="checkbox" id="all"/> <span id="expand">select all</span></li>';
		$return .= print_tree_multi($tree);
		$return .= '</ul></div>';

		return $return;
	}

}

function build_tree_multi(array $data, $parent = 0) {
	$tree = array();
	foreach ($data as $d) {
		if ($d['parent'] == $parent) {
			$children = build_tree_multi($data, $d['id']);
			// set a trivial key
			if (!empty($children)) {
				$d['_children'] = $children;
			}
			$tree[] = $d;
		}
	}
	return $tree;
}

function build_checkbox_tree_bonsai_js(array $data, $parent = 0) {
	$tree = array();
	foreach ($data as $d) {
		if ($d['parent'] == $parent) {
			$children = build_checkbox_tree_bonsai_js($data, $d['value']);
			// set a trivial key
			if (!empty($children)) {
				$d['child'] = $children;
			} else {
				$d['child'] = '';
			}
			$tree[] = $d;
		}
	}
	return $tree;
}

function print_tree_multi($tree, $p = 0) {
	$return = '';
	foreach ($tree as $i => $t) {
		if (strlen($t['id']) == 6) {
			$return .= '<li><input type="checkbox" name="' . $t['id'] . '" class="canine" id="" /> <span>' . $t['name'] . ' - ' . $t['id'] . '</span></li>';
		}
		if (isset($t['_children'])) {
			//if ($t['parent'] == $p) { $return .= '<option>' . $t['name'] . '</option>'; }
			$return .= '<li class="parent-list" style="cursor: pointer;"><input type="checkbox" name="' . $t['id'] . '" id="" class="canine parent" /> <span>' . $t['name'] . ' - ' . $t['id'] . '</span> <i class="icon-caret-down"></i><ul>';
			$return .= print_tree_multi($t['_children'], $t['parent']);
			$return .= '</ul>';
		}
	}
	return $return;
}

function build_tree(array $data, $parent = 0) {
	$tree = array();
	foreach ($data as $d) {
		if ($d['parent'] == $parent) {
			$children = build_tree($data, $d['id']);
			// set a trivial key
			if (!empty($children)) {
				$d['_children'] = $children;
			}
			$tree[] = $d;
		}
	}
	return $tree;
}

function print_tree($tree, $r = 0, $p = 0) {
	$dash = '';
	foreach ($tree as $i => $t) {
		if (strlen($t['parent']) == 1) {
			$dash = '';
		}
		if (strlen($t['parent']) == 2) {
			$dash = '&nbsp&nbsp&nbsp-&nbsp';
		}
		if (strlen($t['parent']) == 4) {
			$dash = '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp-&nbsp';
		}
		//$dash = ($t['parent'] == 0) ? '&nbsp' : str_repeat('&nbsp&nbsp&nbsp-', $r) . '&nbsp&nbsp';
		//printf("\t<option value='%d'>%s%s</option>\n", $t['id'], $dash, $t['name'] . ' - ' . $t['id']);
		echo '<option value="' . $t['id'] . '">' . $dash . $t['name'] . ' - ' . $t['id'] . '</option>';
		if ($t['parent'] == $p) {
			// reset $r
			$r = 0;
		}
		if (isset($t['_children'])) {
			print_tree($t['_children'], $r + 1, $t['parent']);
		}
	}
}

if (!function_exists('show_dropdown_application')) {

	function show_dropdown_application() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$list_app = $ci->application_model->get_all();

		echo '<select name="application" id="application">';
		echo '<option value="">...</option>';
		foreach ($list_app as $row) {
			echo '<option value="' . $row->ma_id . '">' . $row->ma_nama . '</option>';
		}
		echo '</select>';
	}

}

if (!function_exists('auto_create_module_privileges')) {

	function auto_create_module_privileges($params = array()) {

		//get modul
		$ci = & get_instance();
		$ci->db->select('mm_modulid, mm_nama');
		$ci->db->from('mst_modul');
		if (!empty($params['modulid'])) {
			$ci->db->where('mm_modulid', $params['modulid']);
		}
		if (!empty($params['limit'])) {
			$ci->db->limit($params['limit']);
			$ci->db->order_by('mm_modulid', 'desc');
		}
		$modul = $ci->db->get()->result();

		//get last mp_id
		$ci->db->select('mp_id');
		$ci->db->from('mst_privileges');
		$ci->db->order_by('mp_id', 'desc');
		$latestmp = $ci->db->get()->row();


		if (!empty($latestmp)) {
			$latestmpid = $latestmp->mp_id;
		} else {
			$latestmpid = 0;
		}
		/* caution, uncomment then execute this code below will effect on mst_privileges, trans_priviliges, trans_action */

		$count = count($modul);

		for ($i = 0; $i < $count; $i++) {
			$latestmpid++;
			$check = $ci->db->select('mp_id')->from('mst_privileges')->where("upper(substr(trim(mp_nama), 1, 1)) = 'A'", NULL, FALSE)->where('mst_modul_mm_id', $modul[$i]->mm_modulid)->get()->result();
			if (empty($check)) {
				$ci->db->insert('mst_privileges', array('mp_id' => $latestmpid, 'mp_nama' => 'a ' . $modul[$i]->mm_nama . '-' . $modul[$i]->mm_modulid, 'mst_modul_mm_id' => $modul[$i]->mm_modulid));
				$latestmpid++;
			}
			$check = $ci->db->select('mp_id')->from('mst_privileges')->where("upper(substr(trim(mp_nama), 1, 1)) = 'E'", NULL, FALSE)->where('mst_modul_mm_id', $modul[$i]->mm_modulid)->get()->result();
			if (empty($check)) {
				$ci->db->insert('mst_privileges', array('mp_id' => $latestmpid, 'mp_nama' => 'e ' . $modul[$i]->mm_nama . '-' . $modul[$i]->mm_modulid, 'mst_modul_mm_id' => $modul[$i]->mm_modulid));
				$latestmpid++;
			}
			$check = $ci->db->select('mp_id')->from('mst_privileges')->where("upper(substr(trim(mp_nama), 1, 1)) = 'D'", NULL, FALSE)->where('mst_modul_mm_id', $modul[$i]->mm_modulid)->get()->result();
			if (empty($check)) {
				$ci->db->insert('mst_privileges', array('mp_id' => $latestmpid, 'mp_nama' => 'd ' . $modul[$i]->mm_nama . '-' . $modul[$i]->mm_modulid, 'mst_modul_mm_id' => $modul[$i]->mm_modulid));
				$latestmpid++;
			}
			$check = $ci->db->select('mp_id')->from('mst_privileges')->where("upper(substr(trim(mp_nama), 1, 1)) = 'V'", NULL, FALSE)->where('mst_modul_mm_id', $modul[$i]->mm_modulid)->get()->result();
			if (empty($check)) {
				$ci->db->insert('mst_privileges', array('mp_id' => $latestmpid, 'mp_nama' => 'v ' . $modul[$i]->mm_nama . '-' . $modul[$i]->mm_modulid, 'mst_modul_mm_id' => $modul[$i]->mm_modulid));
				$latestmpid++;
			}
			$check = $ci->db->select('mp_id')->from('mst_privileges')->where("upper(substr(trim(mp_nama), 1, 1)) = 'P'", NULL, FALSE)->where('mst_modul_mm_id', $modul[$i]->mm_modulid)->get()->result();
			if (empty($check)) {
				$ci->db->insert('mst_privileges', array('mp_id' => $latestmpid, 'mp_nama' => 'p ' . $modul[$i]->mm_nama . '-' . $modul[$i]->mm_modulid, 'mst_modul_mm_id' => $modul[$i]->mm_modulid));
				$latestmpid++;
			}
			$check = $ci->db->select('mp_id')->from('mst_privileges')->where("upper(substr(trim(mp_nama), 1, 1)) = 'O'", NULL, FALSE)->where('mst_modul_mm_id', $modul[$i]->mm_modulid)->get()->result();
			if (empty($check)) {
				$ci->db->insert('mst_privileges', array('mp_id' => $latestmpid, 'mp_nama' => 'o ' . $modul[$i]->mm_nama . '-' . $modul[$i]->mm_modulid, 'mst_modul_mm_id' => $modul[$i]->mm_modulid));
				$latestmpid++;
			}
			$check = $ci->db->select('mp_id')->from('mst_privileges')->where("upper(substr(trim(mp_nama), 1, 1)) = 'N'", NULL, FALSE)->where('mst_modul_mm_id', $modul[$i]->mm_modulid)->get()->result();
			if (empty($check)) {
				$ci->db->insert('mst_privileges', array('mp_id' => $latestmpid, 'mp_nama' => 'n ' . $modul[$i]->mm_nama . '-' . $modul[$i]->mm_modulid, 'mst_modul_mm_id' => $modul[$i]->mm_modulid));
				$latestmpid++;
			}
		}
	}

}

if (!function_exists('show_dropdown_list_group')) {

	function show_dropdown_list_group($group_id = '', $attribute = 'name="group" id="input_grup"') {
		$ci = & get_instance();
		$ci->load->model('administrasi/master_model');
		$list_group = $ci->master_model->list_group();

		if (!empty($list_group)) {
			echo '<select ' . $attribute . ' required>';
			echo '<option value="">...</option>';
			foreach ($list_group as $lg) {
				if ($lg->mg_id == $group_id) {
					echo '<option value="' . $lg->mg_id . '" selected=selected>' . $lg->mg_namegroup . '</option>';
				} else {
					echo '<option value="' . $lg->mg_id . '">' . $lg->mg_namegroup . '</option>';
				}
			}
			echo '</select>';
		}
	}

}

if (!function_exists('show_dropdown_pegawai')) {

	function show_dropdown_pegawai($attribute = 'name="pegawai" id="input_pegawai"', $mpg_id = "") {
		$ci = & get_instance();
		$ci->load->model('administrasi/master_model');
		$list_pegawai = $ci->master_model->list_pegawai();

		if (!empty($list_pegawai)) {
			echo '<select ' . $attribute . '>';
			echo '<option value=""></option>';
			foreach ($list_pegawai as $lp) {
				if ($lp->mpg_kode == $mpg_id) {
					echo '<option value="' . $lp->mpg_kode . '" selected>' . $lp->mpg_nip . ' - ' . $lp->mpg_nama . '</option>';
				} else {
					echo '<option value="' . $lp->mpg_kode . '">' . $lp->mpg_nip . ' - ' . $lp->mpg_nama . '</option>';
				}
			}
			echo '</select>';
		}
	}

}

if (!function_exists('show_dropdown_list_unit')) {

	function show_dropdown_list_unit() {
		$ci = & get_instance();
		$ci->load->model('administrasi/master_model');
		$list_unit = $ci->master_model->list_unit();

		if (!empty($list_unit)) {
			echo '<select name="unit" id="input_unit" required>';
			echo '<option value="">...</option>';
			foreach ($list_unit as $lu) {
				echo '<option value="' . $lu->msu_kode . '">' . $lu->msu_nama . '</option>';
			}
			echo '</select>';
		}
	}

}

if (!function_exists('get_list_modul')) {

	function get_list_modul($id_app) {
		$ci = & get_instance();
		$ci->load->model('administrasi/master_model');
		$list_modul = $ci->master_model->list_modul($id_app);

		return $list_modul;
	}

}

if (!function_exists('get_list_sub_modul')) {

	function get_list_sub_modul($id_modul) {
		$ci = & get_instance();
		$ci->load->model('administrasi/master_model');
		$list_submodul = $ci->master_model->list_sub_modul($id_modul);

		return $list_submodul;
	}

}


if (!function_exists('get_postgre_error')) {

	function get_postgre_error($param) {
		$code = '';
		$message = '';

		if (is_array($param)) {
			$code = isset($param['code']) ? strtoupper(trim((string) $param['code'])) : '';
			$message = isset($param['message']) ? trim((string) $param['message']) : '';
		} elseif (is_object($param)) {
			$code = isset($param->code) ? strtoupper(trim((string) $param->code)) : '';
			$message = isset($param->message) ? trim((string) $param->message) : '';
		} else {
			$message = trim((string) $param);
		}

		if (empty($code) && preg_match('/SQLSTATE(?:\[|[^A-Z0-9]+)([A-Z0-9]{5})/i', $message, $matches)) {
			$code = strtoupper($matches[1]);
		}

		$normalizedMessage = strtolower($message);
		if (empty($code)) {
			if (strpos($normalizedMessage, 'duplicate key value violates unique constraint') !== FALSE) {
				$code = '23505';
			} elseif (strpos($normalizedMessage, 'violates foreign key constraint') !== FALSE) {
				$code = '23503';
			} elseif (strpos($normalizedMessage, 'violates not-null constraint') !== FALSE) {
				$code = '23502';
			} elseif (strpos($normalizedMessage, 'violates check constraint') !== FALSE) {
				$code = '23514';
			} elseif (strpos($normalizedMessage, 'value too long for type') !== FALSE) {
				$code = '22001';
			} elseif (strpos($normalizedMessage, 'invalid input syntax') !== FALSE) {
				$code = '22P02';
			} elseif (strpos($normalizedMessage, 'deadlock detected') !== FALSE) {
				$code = '40P01';
			}
		}

		switch ($code) {
			case '23505':
				return 'Data belum disimpan karena kode atau data unik sudah digunakan. err_pg_' . $code;
			case '23503':
				return 'Data belum dapat diproses karena masih berhubungan dengan data lain. err_pg_' . $code;
			case '23502':
				return 'Data belum disimpan karena terdapat isian wajib yang kosong. err_pg_' . $code;
			case '23514':
				return 'Data belum disimpan karena tidak memenuhi ketentuan data. err_pg_' . $code;
			case '22001':
				return 'Data belum disimpan karena panjang isian melebihi batas yang ditentukan. err_pg_' . $code;
			case '22P02':
				return 'Data belum disimpan karena format isian tidak valid. err_pg_' . $code;
			case '40001':
				return 'Data gagal diproses karena terjadi konflik transaksi. Silakan ulangi proses. err_pg_' . $code;
			case '40P01':
				return 'Data gagal diproses karena terjadi deadlock. Silakan ulangi proses. err_pg_' . $code;
			case '42501':
				return 'Data gagal diproses karena pengguna tidak memiliki hak akses database. err_pg_' . $code;
			case '42P01':
				return 'Data gagal diproses karena tabel database tidak ditemukan. err_pg_' . $code;
			case '42703':
				return 'Data gagal diproses karena kolom database tidak ditemukan. err_pg_' . $code;
			case '42883':
				return 'Data gagal diproses karena fungsi database tidak ditemukan. err_pg_' . $code;
			default:
				return 'Terjadi kesalahan pada database PostgreSQL. err_pg_' . (!empty($code) ? $code : 'unknown');
		}
	}

}


if (!function_exists('show_dropdown_kelas')) {

	function show_dropdown_kelas() {
		$ci = & get_instance();
		$ci->load->model('master/mst_tarif_model');
		$list_kelas = $ci->mst_tarif_model->get_all_kelas();

		echo '<select name="kelas" id="input_kelas">';
		echo '<option value="0">...</option>';
		while ($row = oci_fetch_array($list_kelas, OCI_RETURN_LOBS)) {
			echo '<option value="' . $row['rkls_kode'] . '">' . $row['rkls_nama'] . '</option>';
		}
		echo '</select>';
	}

}

if (!function_exists('show_dropdown_jenis_kelas')) {

	function show_dropdown_jenis_kelas() {
		$ci = & get_instance();
		$ci->load->model('master/mst_tarif_model');
		$list_jenis_kelas = $ci->mst_tarif_model->get_all_jenis_kelas();

		echo '<select name="jenis_kelas" id="input_jenis_kelas">';
		echo '<option value="">...</option>';
		while ($row = oci_fetch_array($list_jenis_kelas, OCI_RETURN_LOBS)) {
			echo '<option value="' . $row['jkl_kode'] . '">' . $row['jkl_nama'] . '</option>';
		}
		echo '</select>';
	}

}

if (!function_exists('show_dropdown_master_produk')) {

	function show_dropdown_master_produk() {
		$ci = & get_instance();
		$ci->load->model('master/mst_tarif_model');
		$list_produk = $ci->mst_tarif_model->get_all_produk();

		echo '<select name="produk" id="input_produk">';
		echo '<option value="">...</option>';
		while ($row = oci_fetch_array($list_produk, OCI_RETURN_LOBS)) {
			echo '<option value="' . $row['mpro_kode'] . '">' . $row['mpro_nama'] . '</option>';
		}
		echo '</select>';
	}

}

if (!function_exists('show_dropdown_master_ruang')) {

	function show_dropdown_master_ruang() {
		$ci = & get_instance();
		$ci->load->model('master/map_rek_unit_model');
		$list = $ci->map_rek_unit_model->get_all_ruang();

		echo '<select name="ruang" id="input_ruang">';
		echo '<option value="">...</option>';
		foreach ($list->result() as $row) {
			echo '<option value="' . $row->msr_kode . '">' . $row->msr_nama . '</option>';
		}
		echo '</select>';
	}

}

if (!function_exists('show_dropdown_master_rekening')) {

	function show_dropdown_master_rekening($mand = false) {
		$ci = & get_instance();
		$ci->load->model('master/map_rek_unit_model');
		$list = $ci->map_rek_unit_model->get_all_rekening();

		$str = '';
		if ($mand) {
			$str = ' required';
		}
		echo '<select name="rekening" id="input_rekening" ' . $str . '>';
		echo '<option value="">...</option>';
		foreach ($list->result() as $row) {
			echo '<option value="' . $row->mrek_kode . '">' . $row->mrek_norek . ' - ' . $row->mrek_nama_pemilik . '</option>';
		}
		echo '</select>';
	}

}

if (!function_exists('get_child_array')) {

	function get_child_array($arr, $parent) {
		$re_arr = array();
		$idx = 0;
		for ($j = 0; $j < sizeof($arr); $j++) {
			if (strcmp($arr[$j]['parent'], $parent) == 0) {
				$re_arr[$idx] = $arr[$j];
				$idx++;
			}
		}
		return $re_arr;
	}

}

if (!function_exists('show_dropdown_kode_bank')) {

	function show_dropdown_kode_bank() {
		$ci = & get_instance();
		$ci->load->model('master/mst_bank_model');
		$list = $ci->mst_bank_model->get_mst_bank();

		echo '<select name="kode_bank" id="input_kode_bank">';
		echo '<option value="">...</option>';
		while ($row = oci_fetch_array($list, OCI_RETURN_LOBS)) {
			echo '<option value="' . $row['mba_kode'] . '">' . $row['mba_nama'] . '</option>';
		}
		echo '</select>';
	}

}

if (!function_exists('check_priviledge')) {

	function check_priviledge($mm_id, $btn) {
		$ci = & get_instance();
		$ci->load->model('main/main_model');
		$chk = $ci->main_model->get_priviledge($mm_id, $btn);
		return $chk;
	}

}

if (!function_exists('show_dropdown_alasan_batal')) {
	/*
	 * membuat dropdown alasan batal
	 * nama = alasan_batal.$name
	 * value / selected diisi $value
	 * by arif
	 */

	function show_dropdown_alasan_batal($name, $value = '', $disable = false) {
		/*		 * **
		 * akan dihapus pake yang show_dropdown_alasan_batal3 saja
		 * 
		 */
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$list_ins = $ci->application_model->get_alasan_batal();

		if ($disable != false) {
			echo '<select class="input-small" name="alasan_batal' . $name . '" disabled="">';
		} else {
			echo '<select class="input-small" name="alasan_batal' . $name . '">';
		}
		echo '<option value="">...</option>';
		foreach ($list_ins as $row) {
			if ($value != '' && $value == $row->rals_kode) {
				echo '<option value="' . $row->rals_kode . '" selected >' . $row->rals_nama . '</option>';
			} else {
				echo '<option value="' . $row->rals_kode . '">' . $row->rals_nama . '</option>';
			}
		}
		echo '</select>';
	}

	function show_dropdown_alasan_batal2($name, $value = '', $disable = false) {
		/*		 * **
		 * akan dihapus pake yang show_dropdown_alasan_batal3 saja
		 * 
		 */
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$list_ins = $ci->application_model->get_alasan_batal();
		$respon = "";
		if ($disable != false) {
			$respon .= '<select class="input-small" name="alasan_batal' . $name . '" disabled="">';
		} else {
			$respon .='<select class="input-small" name="alasan_batal' . $name . '">';
		}
		$respon .= '<option value="">...</option>';

		foreach ($list_ins as $row) {
			if ($value != '' && $value == $row->rals_kode) {
				$respon .= '<option value="' . $row->rals_kode . '" selected >' . $row->rals_nama . '</option>';
			} else {
				$respon .='<option value="' . $row->rals_kode . '">' . $row->rals_nama . '</option>';
			}
		}
		$respon .= '</select>';
		return $respon;
	}

}

if (!function_exists('show_dropdown_alasan_batal3')) {

	function show_dropdown_alasan_batal3($value = '') {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$list_ins = $ci->application_model->get_alasan_batal();
		$respon = '<option value="">...</option>';
		foreach ($list_ins as $row) {
			if ($value != '' && $value == $row->rals_kode) {
				$respon .= '<option value="' . $row->rals_kode . '" selected >' . $row->rals_nama . '</option>';
			} else {
				$respon .= '<option value="' . $row->rals_kode . '">' . $row->rals_nama . '</option>';
			}
		}
		return $respon;
	}

}

/**
 * fungsi view all dokter
 */
if (!function_exists('show_dropdown_all_dokter')) {

	function show_dropdown_all_dokter($value = '') {
		$ci = & get_instance();
		$ci->load->model('registrasi/reg_rawat_jalan_model');
		$list = $ci->reg_rawat_jalan_model->get_dokter();
		$gelar_depan = '';
		$gelar_belakang = '';
		echo '<option value="">...</option>';
		foreach ($list->result() as $row) {
			if (!empty($row->mpg_gelar_depan)) {
				$gelar_depan = $row->mpg_gelar_depan . '. ';
			}
			if (!empty($row->mpg_gelar_belakang)) {
				$gelar_belakang = ', ' . $row->mpg_gelar_belakang;
			}

			if ($value != '' && $value == $row->mpg_kode) {
				echo '<option value="' . $row->mpg_kode . '" selected>' . $gelar_depan . $row->mpg_nama . $gelar_belakang . '</option>';
			} else {
				echo '<option value="' . $row->mpg_kode . '">' . $gelar_depan . $row->mpg_nama . $gelar_belakang . '</option>';
			}
		}
	}

}

/**
 * fungsi view all penyebab sakit
 */
if (!function_exists('show_dropdown_all_penyebab_sakit')) {

	function show_dropdown_all_penyebab_sakit() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$list = $ci->application_model->get_all_penyebab_sakit();
		echo '<option value="">...</option>';
		while ($row = oci_fetch_array($list, OCI_RETURN_LOBS)) {
			echo '<option value="' . $row['rps_kode'] . '">' . $row['rps_nama'] . '</option>';
		}
	}

}

/**
 * fungsi view all tingkat gawat
 */
if (!function_exists('show_dropdown_all_tingkat_gawat')) {

	function show_dropdown_all_tingkat_gawat() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_all_tingkat_gawat();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rtgwt_kode . '">' . $row->rtgwt_nama . '</option>';
		}
	}

}

if (!function_exists('show_drop_down_dpjp')) {

	function show_drop_down_dpjp($value = '', $params = '', $echoing = true) {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->emr_model->get_data_dpjp($params);
		$str = '<option value="">...</option>';
		foreach ($data->result() as $row) {
			if ($value != '' && $value == $row->rjpjd_kode) {
				$str .= '<option value="' . $row->rjpjd_kode . '" selected>' . $row->rjpjd_nama . '</option>';
			} else {
				$str .= '<option value="' . $row->rjpjd_kode . '">' . $row->rjpjd_nama . '</option>';
			}
		}
		if ($echoing) {
			echo $str;
		} else {
			return $str;
		}
	}

}

if (!function_exists('show_master_dokter')) {

	function show_master_dokter($value = '', $params = '', $echoer = true) {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->emr_model->show_master_dokter_model($params);
		$str = '<option value="">...</option>';
		foreach ($data->result() as $row) {
			if ($value != '' && $value == $row->mpg_kode) {
				$str .= '<option value="' . $row->mpg_kode . '" selected>' . addslashes($row->mpg_nama) . '</option>';
			} else {
				$str .= '<option value="' . $row->mpg_kode . '">' . addslashes($row->mpg_nama) . '</option>';
			}
		}
		if ($echoer) {
			echo $str;
		} else {
			return $str;
		}
	}

}

/**
 * fungsi view all jenis diagnosa
 */
if (!function_exists('show_dropdown_all_jenis_diagnosa')) {

	function show_dropdown_all_jenis_diagnosa($value = '', $params = '') {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_all_jenis_diagnosa($params);
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			if ($value != '' && $value == $row->rjdiag_kode) {
				echo '<option value="' . $row->rjdiag_kode . '" selected>' . $row->rjdiag_nama . '</option>';
			} else {
				echo '<option value="' . $row->rjdiag_kode . '">' . $row->rjdiag_nama . '</option>';
			}
		}
	}

}

/**
 * fungsi view all jenis diagnosa
 */
if (!function_exists('options_jenis_diagnosa_by_kelompok')) {

	function options_jenis_diagnosa_by_kelompok($kelompok, $value = '') {
		$ci = & get_instance();
		$ci->load->model('emr/input_diagnosa_jmn_model');
		$data = $ci->input_diagnosa_jmn_model->data_jenis_diagnosa_by_kelompok_diagnosa($kelompok);
		echo '<option value="">...</option>';
		if ($data != null) {
			foreach ($data as $row) {
				if ($value != '' && $value == $row->kode_jenis_diagnosa) {
					echo '<option value="' . $row->kode_jenis_diagnosa . '" data-group="' . $row->kode_group . '" data-no-urut="' . $row->no_urut . '" selected>' . $row->nama_jenis_diagnosa . '</option>';
				} else {
					echo '<option value="' . $row->kode_jenis_diagnosa . '" data-group="' . $row->kode_group . '" data-no-urut="' . $row->no_urut . '">' . $row->nama_jenis_diagnosa . '</option>';
				}
			}
		}
	}

}

if (!function_exists('option_jenis_diagnosa_morfologi')) {

	function option_jenis_diagnosa_morfologi($value) {
		$ci = & get_instance();
		$ci->load->model('rekam_medik/emr_morfologi_model');
		$data = $ci->emr_morfologi_model->load_jenis_morfologi_model();
		echo '<option value="">...</option>';
		if ($data != null) {
			foreach ($data->result() as $row) {
				if ($value != '' && $value == $row->rjdiag_kode) {
					echo '<option value="' . $row->rjdiag_kode . '" selected>' . $row->rjdiag_nama . '</option>';
				} else {
					echo '<option value="' . $row->rjdiag_kode . '">' . $row->rjdiag_nama . '</option>';
				}
			}
		}
	}

}

if (!function_exists('show_dropdown_all_diagnosa_meninggal')) {

	function show_dropdown_all_diagnosa_meninggal($value = '', $params = '') {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_all_jenis_diagnosa_meninggal($params);
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			if ($value != '' && $value == $row->rjdiag_kode) {
				echo '<option value="' . $row->rjdiag_kode . '" selected>' . $row->rjdiag_nama . '</option>';
			} else {
				echo '<option value="' . $row->rjdiag_kode . '">' . $row->rjdiag_nama . '</option>';
			}
		}
	}

}

if (!function_exists('show_dropdown_all_jenis_tindakan')) {

	function show_dropdown_all_jenis_tindakan($value = '', $params = '') {
		$ci = & get_instance();
		$ci->load->model('emr/emr_model');
		$data = $ci->emr_model->get_all_jenis_tindakan($params);
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			if ($value != '' && $value == $row->rjtind_kode) {
				echo '<option value="' . $row->rjtind_kode . '" data-no-urut="' . $row->rjtind_no_urut . '" selected>' . $row->rjtind_nama . '</option>';
			} else {
				echo '<option value="' . $row->rjtind_kode . '" data-no-urut="' . $row->rjtind_no_urut . '">' . $row->rjtind_nama . '</option>';
			}
		}
	}

}

/**
 * fungsi view all jenis kasus
 */
if (!function_exists('show_dropdown_all_jenis_kasus')) {

	function show_dropdown_all_jenis_kasus() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_all_jenis_kasus();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rjks_kode . '">' . $row->rjks_nama . '</option>';
		}
	}

}

/**
 * fungsi onset kontraksi
 */
if (!function_exists('option_onset_kontraksi')) {

	function option_onset_kontraksi() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_all_onset_kontraksi();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<input type="radio" id="rad_onset_kontraksi_' . $row->rok_kode . '" name="rad_onset_kontraksi" value="' . $row->rok_kode . '">' . $row->rok_nama . '<br>';
		}
	}

}

/**
 * fungsi cara melahirkan
 */
if (!function_exists('show_dropdown_all_cara_melahirkan')) {

	function show_dropdown_all_cara_melahirkan() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_all_cara_melahirkan();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rcmlahir_kode . '">' . $row->rcmlahir_nama . '</option>';
		}
	}

}

/**
 * fungsi komplikasi melahirkan
 */
if (!function_exists('show_dropdown_all_komplikasi_melahirkan')) {

	function show_dropdown_all_komplikasi_melahirkan() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_all_komplikasi_melahirkan();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rkmlahir_kode . '">' . $row->rkmlahir_nama . '</option>';
		}
	}

}

/**
 * fungsi kematian perinatal
 */
if (!function_exists('show_dropdown_all_kematian_perinatal')) {

	function show_dropdown_all_kematian_perinatal() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_all_kematian_perinatal();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rkperi_kode . '">' . $row->rkperi_nama . '</option>';
		}
	}

}

/**
 * fungsi sebab meninggal
 */
if (!function_exists('show_dropdown_all_sebab_meninggal')) {

	function show_dropdown_all_sebab_meninggal() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_all_sebab_meninggal();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rsm_kode . '">' . $row->rsm_nama . '</option>';
		}
	}

}

/**
 * fungsi penyebab infeksi
 */
if (!function_exists('show_dropdown_all_penyebab_infeksi')) {

	function show_dropdown_all_penyebab_infeksi() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_all_penyebab_infeksi();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rpi_kode . '">' . $row->rpi_nama . '</option>';
		}
	}

}

/**
 * fungsi penyebab ketunaan
 */
if (!function_exists('show_dropdown_all_penyebab_ketunaan')) {

	function show_dropdown_all_penyebab_ketunaan() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_all_penyebab_ketunaan();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rsktuna_kode . '">' . $row->rsktuna_nama . '</option>';
		}
	}

}

/**
 * fungsi keadaan lahir
 */
if (!function_exists('show_dropdown_all_keadaan_lahir')) {

	function show_dropdown_all_keadaan_lahir() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_all_penyebab_keadaan_lahir();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rkl_kode . '">' . $row->rkl_nama . '</option>';
		}
	}

}

/**
 * fungsi letak posisi bayi
 */
if (!function_exists('option_letak_posisi_bayi')) {

	function option_letak_posisi_bayi() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_all_letak_posisi_bayi();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<input type="radio" id="rad_letak_posisi_bayi_' . $row->rlpb_kode . '" name="rad_letak_posisi_bayi" value="' . $row->rlpb_kode . '">' . $row->rlpb_nama . '&nbsp;&nbsp;';
		}
	}

}

if (!function_exists('show_dropdown_all_jenis_ketunaan')) {

	function show_dropdown_all_jenis_ketunaan() {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_all_jenis_ketunaan();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->rjtuna_kode . '">' . $row->rjtuna_nama . '</option>';
		}
	}

}


if (!function_exists('show_dropdown_posisi_pelayanan')) {
	/*
	 * membuat dropdown posisi_pelaksana
	 * berdasarkan kode jenis pelayanan ($jenis_pelayanan)
	 * nama = posisi_pelaksana.$name
	 * value / selected diisi $value
	 * by arif
	 */

	function show_dropdown_posisi_pelaksana($name, $jenis_pelayanan, $value = '', $prop = '') {
		echo '<select name="posisi_pelaksana' . $name . '" id="posisi_pelaksana' . $name . '" ' . $prop . '>';
		echo '<option value="">...</option>';
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$list_ins = $ci->application_model->get_posisi_pelaksana($jenis_pelayanan);
		foreach ($list_ins->result() as $row) {
			if ($value != '' && $value == $row->rftind_kode) {
				echo '<option value="' . $row->rftind_kode . '" selected >' . $row->rftind_nama . '</option>';
			} else {
				echo '<option value="' . $row->rftind_kode . '">' . $row->rftind_nama . '</option>';
			}
		}
		echo '</select>';
	}

}


if (!function_exists('show_dropdown_nama_pelaksana')) {
	/*
	 * membuat dropdown nama_pelaksana
	 * berdasarkan kode posisi pelaksana ($posisi_pelaksana)
	 * nama = posisi_pelaksana.$name
	 * value / selected diisi $value
	 * by arif
	 */

	function show_dropdown_nama_pelaksana($name, $posisi_pelaksana, $value = '', $prop = '', $kode_smf = '') {
		echo '<select name="nama_pelaksana' . $name . '" id="nama_pelaksana' . $name . '" ' . $prop . '>';
		echo '<option value="">...</option>';
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$list_ins = $ci->application_model->get_nama_pelaksana_by_posisi_pelaksana($posisi_pelaksana, $kode_smf);
		foreach ($list_ins->result() as $row) {
			if ($value != '' && $value == $row->mpg_kode) {
				echo '<option value="' . $row->mpg_kode . '" selected >' . $row->mpg_nama . ' ' . $row->mpg_gelar_depan . ' ' . $row->mpg_gelar_belakang . '</option>';
			} else {
				echo '<option value="' . $row->mpg_kode . '">' . $row->mpg_nama . ' ' . $row->mpg_gelar_depan . ' ' . $row->mpg_gelar_belakang . '</option>';
			}
		}
		echo '</select>';
	}

}

if (!function_exists('show_dropdown_nama_tindakan')) {
	/*
	 * membuat dropdown nama_pelaksana
	 * berdasarkan kode posisi pelaksana ($posisi_pelaksana)
	 * nama = posisi_pelaksana.$name
	 * value / selected diisi $value
	 * by arif
	 */

	function show_dropdown_nama_tindakan($name, $jenis_pelayanan, $value = '', $prop = '') {
		echo '<select class="input-medium" name="nama_tindakan' . $name . '" id="nama_tindakan' . $name . '" ' . $prop . '>';
		echo '<option value="">...</option>';
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$list_ins = $ci->application_model->get_nama_tindakan_by_jenis_pelayanan($jenis_pelayanan);
		foreach ($list_ins->result() as $row) {
			if ($value != '' && $value == $row->mpro_kode) {
				echo '<option value="' . $row->mpro_kode . '" selected >' . $row->mpro_nama . '</option>';
			} else {
				echo '<option value="' . $row->mpro_kode . '">' . $row->mpro_nama . '</option>';
			}
		}
		echo '</select>';
	}

}


if (!function_exists('get_klasifikasi_tindakan')) {
	/*
	 * mengembalikan nama klasifikasi dari tindakan
	 * input = kode tindakan
	 * output = string nama tindakan
	 * by arif
	 */

	function get_klasifikasi_tindakan($kode) {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$list_ins = $ci->application_model->get_klasifikasi_tindakan_by_tindakan($kode);
		$row = $list_ins->row();
		echo $row->rktind_nama;
	}

}

if (!function_exists('get_tarif_tindakan')) {
	/*
	 * mengembalikan tarif dari tindakan
	 * input = kode tindakan
	 * output = string string tarif
	 * by arif
	 */

	function get_tarif_tindakan($produk, $is_wna, $is_cito, $kelas, $waktu) {
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
		$list_ins = $ci->reg_penunjang_model->get_tarif_produk($produk, $is_wna, $is_cito, $kelas, $waktu);
		if ($list_ins != null) {
			echo json_encode($list_ins);
		} else {
			echo '';
		}
	}

}

if (!function_exists('get_kondisi_akhir')) {
	/*
	 * mengembalikan data kondisi akhir
	 * input = kode instalasi instalasai 
	 * input = value untuk menset pilihan terpilih
	 * output = string string options
	 * by arif
	 */

	function get_kondisi_akhir($instalasai = '', $value = '') {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_kondisi_akhir($instalasai);
		$opt = '<option value="">...</option>';
		if ($data != null) {
			foreach ($data as $row) {
				if ($row->rkon_kode == $value) {
					$opt .= '<option value="' . $row->rkon_kode . '" selected>' . $row->rkon_nama . '</option>';
				} else {
					$opt .= '<option value="' . $row->rkon_kode . '">' . $row->rkon_nama . '</option>';
				}
			}
		}
		return $opt;
	}

}


if (!function_exists('get_status_kondisi')) {
	/*
	 * mengembalikan kode status kondisi akhir berdasarkan kode kondisi akhir
	 * input = kode kondisi akhir
	 * output = kode statsu (rkon_status)
	 * by arif
	 */

	function get_status_kondisi($kode_kondisi) {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_status_kondisi($kode_kondisi);
		if ($data != null) {
			return $data->rkon_status;
		} else {
			return null;
		}
	}

}

function print_out($msg, $ip) {
	$fp = fsockopen($ip, 6969, $errno, $errstr, 30);
	if (!$fp) {
		return "error: $errno - $errstr<br />\n";
	} else {
		$out = $msg;
		fwrite($fp, $out);
		while (!feof($fp)) {
			echo fgets($fp, 128);
		}
		fclose($fp);
		return true;
	}
}

if (!function_exists('selisih_tanggal')) {

	function selisih_tanggal($tgl1, $tgl2) {
		date_DEFAULT_TIMEZONE_set(DEFAULT_TIMEZONE);
		$selisih = strtotime($tgl2) - strtotime($tgl1);
		$hari = $selisih / (60 * 60 * 24);
		return $hari;
	}

}

if (!function_exists('get_konstanta')) {

	/*
	 * $nama_var -- berdasarkan nilai field sktbl_nama_var
	 * tabel: set_konstanta_tabel
	 */

	function get_konstanta($nama_var) {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$const_val = $ci->application_model->get_konstanta_tabel($nama_var);

		if ($const_val->num_rows() > 0) {
			$row = $const_val->row();
			$value = explode('|', $row->sktbl_value);

			// $value returned in array form
			return $value;
		} else {
			return 0;
		}
	}

}

if (!function_exists('show_dropdown_instalasi_penunjang_tujuan')) {
	/*
	 * mengambil dropdown instalasi_penunjang_tujuan
	 * mengembalikan option
	 */

	function show_dropdown_instalasi_penunjang_tujuan($value = '') {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->get_instalasi_penunjang_tujuan();
		$opt = '<option value="">...</option>';
		if ($data != null) {
			foreach ($data as $row) {
				if ($row->mins_kode == $value) {
					$opt .= '<option value="' . $row->mins_kode . '" selected>' . $row->mins_nama . '</option>';
				} else {
					$opt .= '<option value="' . $row->mins_kode . '">' . $row->mins_nama . '</option>';
				}
			}
		}
		return $opt;
	}

}

if (!function_exists('get_next_id')) {

	function get_next_id($table, $col_pk) {
		$ci = & get_instance();
		$qry = $ci->db->query("select max(to_number(" . $col_pk . ")) " . $col_pk . " from " . $table);


		$next_id = 1;
		if ($qry->row()->$col_pk != null && $qry->num_rows() > 0) {
			$next_id = $qry->row()->$col_pk + 1;
		}
		return $next_id;
	}

}

if (!function_exists('get_id_val')) {

	function get_id_val($table, $col_pk) {
		$ci = & get_instance();
		$ci->db->select_max($col_pk);
		$qry = $ci->db->get($table);


		if ($qry->row()->$col_pk != null && $qry->num_rows() > 0) {
			$next_id = $qry->row()->$col_pk;
		}
		return $next_id;
	}

}


if (!function_exists('send_to_printer')) {

	/*
	 * @param1 : tipe cetak sesuai tabel mst_kode_cetak
	 * @param2 : data string
	 */

	function send_to_printer($nama_var_cetak = '', $string_data = '') {
		$ci = & get_instance();

		$ip_user = $_SERVER['remote_addr'];
		$ci->db->select('*');
		$ci->db->from('set_printer_auto');
		$ci->db->where('sprinta_ipuser', $ip_user);
		$ci->db->join('mst_kode_cetak', 'set_printer_auto.mst_kd_cetak_mkctk_kode = mst_kode_cetak.mkctk_kode');
		$ci->db->join('ref_printer', 'set_printer_auto.ref_printer_rprint_kode = ref_printer.rprint_kode');
		$ci->db->where('mkctk_nama_var', $nama_var_cetak);
		$qry = $ci->db->get();

		if ($qry->num_rows() > 0) {

			$print = print_out($string_data, $qry->row()->rprint_ipaddr);

			if ($print === true) {
				echo 'proses cetak berhasil dilakukan';
			} else {
				echo $print;
			}
		} else {
			echo 'komputer dengan ip: <b>' . $ip_user . '</b> tidak mempunyai hak mencetak';
		}
	}

}


if (!function_exists('show_dropdown_smf')) {

	function show_dropdown_smf($string = '', $attribute = '', $selected_val = '') {
		$ci = & get_instance();
		//$ci->load->model('registrasi/reg_rawat_inap_model');
		$list_title = $ci->application_model->get_smf();

		echo '<select name="smf' . $string . '" id="input_smf' . $string . '" ' . $attribute . '>';
		echo '<option value="">...</option>';
		foreach ($list_title->result() as $row) {
			if ($row->msmf_kode === $selected_val) {
				$selected = 'selected';
			} else {
				$selected = '';
			}
			echo '<option value="' . $row->msmf_kode . '" ' . $selected . ' class="input_smf ' . $row->msmf_kode . '">' . $row->msmf_nama . '</option>';
		}
		echo '</select>';
	}

}

if (!function_exists('cari_nama_instalasi_by_kode')) {

	function cari_nama_instalasi_by_kode($kode) {
		$ci = & get_instance();
		$mins_label = '';
		$ci->load->model('referensi/set_printer_auto_model');
		$mins_nama = $ci->set_printer_auto_model->get_nama_instalasi($kode);
		if($mins_nama){
			$mins_nama  = $mins_nama->result_array();
			$mins_label = $mins_nama[0]['mins_label'];
		}
		return $mins_label;
	}

}

/*
 * mengembalikan option status pembayaran
 * digunakan untuk form pencarian pasien kunjungan
 */
if (!function_exists('option_status_bayar_pencarian_pasien')) {

	function option_status_bayar_pencarian_pasien() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/ambulan_model');
		$data = $ci->ambulan_model->getOptionStatusBayarPencarian();
		$respon = '';
		if ($data != null) {
			$i = 0;
			foreach ($data as $row) {
				$i++;
				$respon .= '<option value="' . $row->rskpas_kode . '">' . $row->rskpas_nama . '</option>';
			}
			if ($i > 1) {
				$respon = '<option value="">...</option>' . $respon;
			}
		} else {
			$respon = '<option value="">...</option>';
		}
		return $respon;
	}

}


/*
 * mengembalikan option status pelayanan
 * digunakan untuk form pencarian pasien kunjungan
 */
if (!function_exists('option_status_pelayanan_pencarian_pasien')) {

	function option_status_pelayanan_pencarian_pasien() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/ambulan_model');
		$data = $ci->ambulan_model->getOptionStatusPelayananPencarian();
		$respon = '';
		if ($data != null) {
			$i = 0;
			foreach ($data as $row) {
				$i++;
				$respon .= '<option value="' . $row->rskpas_kode . '">' . $row->rskpas_nama . '</option>';
			}
			if ($i > 1) {
				$respon = '<option value="">...</option>' . $respon;
			}
		} else {
			$respon = '<option value="">...</option>';
		}
		return $respon;
	}

}

/*
 * mengembalikan option kelas
 * digunakan untuk list permintaan mutasi
 */
if (!function_exists('option_kelas')) {

	function option_kelas() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/permintaan_mutasi_pasien_model');
		$data = $ci->permintaan_mutasi_pasien_model->load_kelas('aktif')->result();
		$respon = '';
		if ($data != null) {
			$i = 0;
			foreach ($data as $row) {
				$i++;
				$respon .= '<option value="' . $row->kode_kelas . '">' . $row->nama_kelas . '</option>';
			}
			if ($i > 1) {
				$respon = '<option value="">...</option>' . $respon;
			}
		} else {
			$respon = '<option value="">...</option>';
		}
		return $respon;
	}

}

/*
 * memvalidasi panjang no rm (harus 8 digit)
 */
if (!function_exists('format_rm_delapan_digit')) {

	function format_rm_delapan_digit($rm) {
		if (strlen($rm) < 8) {
			return format_rm_delapan_digit('0' . $rm);
		} else {
			return $rm;
		}
	}

}

/*
 * membuat format separator no rm
 *
 * 2019/04/30 mod by nanda, add $separator parameter
 */
if (!function_exists('set_rm_separator')) {

	function set_rm_separator($rm, $separator = '.') {
		$new_rm = format_rm_delapan_digit($rm);
		return substr($new_rm, 0, 2) . $separator . substr($new_rm, 2, 2) . $separator . substr($new_rm, 4, 2) . $separator . substr($new_rm, 6, 2);
	}

}

/*
 * membuat format separator no registrasi
 *
 * 2019/04/30 mod by nanda, add $separator parameter
 */
if (!function_exists('set_no_reg_separator')) {

	function set_no_reg_separator($no_reg, $separator = '-') {
		return substr($no_reg, 0, 2) . $separator . substr($no_reg, 2, 2) . $separator . substr($no_reg, 4, 2) . $separator . substr($no_reg, 6, 12) . $separator . substr($no_reg, 18, 3);
	}

}

/*
 * mengembalikan umur (tahun) dari tanggal lahir
 * $tgl_lahir = 19/09/2010
 */
if (!function_exists('get_umur_form_tgl_lahir')) {

	function get_umur_form_tgl_lahir($tgl_lahir) {
		$tahun_lahir = substr($tgl_lahir, 6, 4);
		$tahun_sekarang = date('y');
		return intval($tahun_sekarang) - intval($tahun_lahir);
	}

}

/*
 * mengembalikan pagi/siang/sore/malam dari integer jam
 * (int) $jam
 * by nanda
 */
if (!function_exists('get_masa_hari')) {

	function get_masa_hari($jam) {
		$jam = (int) abs($jam);
		if ($jam < 1 || $jam > 18) {
			$hari = 'malam';
		} elseif ($jam > 16) {
			$hari = 'sore';
		} elseif ($jam > 10) {
			$hari = 'siang';
		} else {
			$hari = 'pagi';
		}
		return $hari;
	}

}

/*
 * return (string) umur sesuai format
 * (string) $tgl
 * (string) $format_tgl dalam date() php format
 * (string) $format_output {$t: tahun, $b: bulan, $h hari}
 * by nanda
 */
if (!function_exists('hitung_umur')) {

	function hitung_umur($tgl, $format_tgl='d/m/y', $format_umur='$t th $b bl $h hr') {
		$tgl_date = DateTime::createFromFormat($format_tgl, $tgl);
		$now = new DateTime();
		$interval = $now->diff($tgl_date);
		$umur_thn = $interval->y;
		$umur_bln = $interval->m;
		$umur_hr = $interval->d;
		$output = str_replace(array('$t', '$b', '$h'), array($umur_thn, $umur_bln, $umur_hr), $format_umur);
		return $output;
	}

}

/*
 * mengembalikan selisih hari hingga hari ini
 * (string) $date in php date format
 * by nanda modified from arif's algorithm
 */
if (!function_exists('get_date_ago')) {

	function get_date_ago($date_prev, $prefix='', $suffix='yang lalu') {
		$str_result = '';
		$today = date('y-m-d');

		if ($prefix) {
			$str_result = $prefix.' ';
		}
		if ($date_prev == $today) {
			$str_result .= "hari ini";
		} else {
			$diff = abs(strtotime($today) - strtotime($date_prev));
			$years = floor($diff / (365*60*60*24));
			$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
			$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
			if ($years) {
				$str_result .= $years. " tahun ";
			}
			if ($months) {
				$str_result .= $months. " bulan ";
			}
			if ($days) {
				$str_result .= $days. " hari ";
			}
			$str_result .= $suffix;
		}
		return trim($str_result);
	}

}

/*
 * mengembalikan nama waktu dari char date type
 * (char) $df
 * by nanda
 */
if (!function_exists('get_nama_waktu')) {

	function get_nama_waktu($df) {
		$df = strtolower($df);
		$ret = 'tidak terdefinisi';
		switch ($df) {
			case 't': $ret = 'menit';
				break;
			case 'h': $ret = 'jam';
				break;
			case 'd': $ret = 'hari';
				break;
			case 'w': $ret = 'minggu';
				break;
			case 'm': $ret = 'bulan';
				break;
			case 'y': $ret = 'tahun';
				break;

			default: $ret = 'tidak terdefinisi';
				break;
		}
		return $ret;
	}

}

/*
 * mengembalikan value master setting general
 */
if (!function_exists('get_status_setting_general')) {

	function get_status_setting_general($message = '') {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_status_setting_general($message);
		return $data;
	}

}

if (!function_exists('get_map_golongan_askes')) {

	function get_map_golongan_askes($golongan = '') {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$data = $ci->application_model->get_map_golongan_askes($golongan);
		return $data;
	}

}

if (!function_exists('show_dropdown_sopir_ambulan')) {
	/*
	 * membuat dropdown nama_pelaksana
	 * berdasarkan kode posisi pelaksana ($posisi_pelaksana)
	 * nama = posisi_pelaksana.$name
	 * value / selected diisi $value
	 * by arif
	 */

	function show_dropdown_sopir_ambulan($attribute = 'name="sopir_ambulan" id="sopir_ambulan"', $value = '') {

		$ci = & get_instance();
		$ci->load->model('pelayanan/ambulan_model');
		$data_sopir = $ci->ambulan_model->data_sopir_ambulan();
		echo '<select ' . $attribute . '>';
		if ($data_sopir != null) {
			if (count($data_sopir) > 1) {
				echo '<option value="">...</option>';
			}
			foreach ($data_sopir as $row) {
				if ($row->msambul_kode == $value) {
					echo '<option value="' . $row->msambul_kode . '" selected >' . $row->msambul_nama . '</option>';
				} else {
					echo '<option value="' . $row->msambul_kode . '">' . $row->msambul_nama . '</option>';
				}
			}
		} else {
			echo '<option value="">...</option>';
		}
		echo '</select>';
	}

}

if (!function_exists('current_month_roman')) {

	function current_month_roman() {
		$ci = & get_instance();

		// n : numeric representation of a month, without leading zeros    1 through 12
		$current_month = date('n');

		$array_rom = array(
			'1' => 'i',
			'2' => 'ii',
			'3' => 'iii',
			'4' => 'iv',
			'5' => 'v',
			'6' => 'vi',
			'7' => 'vii',
			'8' => 'viii',
			'9' => 'ix',
			'10' => 'x',
			'11' => 'xi',
			'12' => 'xii'
		);
		return $array_rom[$current_month];
	}

}

if (!function_exists('get_printer_kode_by_ip_and_kode_cetak')) {
	/*
	 * $nama_var_tbl_konstanta: nilai dari sktbl_nama_var di tabel set_konstanta_tabel 
	 * return value dari model: ref_printer_rprint_kode | null
	 */

	function get_printer_kode_by_ip_and_kode_cetak($ip, $nama_var_tbl_konstanta) {
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
		$kode_printer = $ci->reg_penunjang_model->get_printer_kode_by_ip_and_kode_cetak($ip, $nama_var_tbl_konstanta);

		return $kode_printer;
	}

}

if (!function_exists('cek_auto_print_by_ip_and_kode_doc')) {
	/*
	 * $nama_var_tbl_konstanta: nilai dari sktbl_nama_var di tabel set_konstanta_tabel 
	 * return value dari model: true | false | null
	 */

	function cek_auto_print_by_ip_and_kode_doc($ip, $nama_var_tbl_konstanta, $sub_instalasi = '') {
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
		$auto_job_list = $ci->reg_penunjang_model->cek_auto_print_by_ip_and_kode_doc($ip, $nama_var_tbl_konstanta);

		return $auto_job_list;
	}

}

if (!function_exists('show_dropdown_dokter_like_kode_pelayanan')) {

	function show_dropdown_dokter_like_kode_pelayanan($attributes = 'id="select_nama_dokter" name="nama_dokter"', $id_pelayanan = '') {
		$ci = & get_instance();
		$ci->load->model('registrasi/reg_rawat_inap_model');
		$data = $ci->reg_rawat_inap_model->get_dokter_by_sub_pelayanan($id_pelayanan);
		echo '<select ' . $attributes . '>';
		echo '<option value="">...</option>';
		if ($data->num_rows() > 0) {
			// $gelar_depan = '';

			foreach ($data->result() as $row) {
				$gelar_belakang = '';
				/* if (!empty($row->mpg_gelar_depan)) {
					$gelar_depan = $row->mpg_gelar_depan . '&nbsp';
					} */
				if (!empty($row->mpg_gelar_belakang)) {
					$gelar_belakang = ', ' . $row->mpg_gelar_belakang;
				}
				/* echo '<option value="' . $row->mpg_kode . '">' . $gelar_depan . $row->mpg_nama . $gelar_belakang; */
				echo '<option value="' . $row->mpg_kode . '">' . $row->mpg_nama . $gelar_belakang;
			}
		}
		echo '</select>';
	}

}

if (!function_exists('get_konstanta_poli')) {

	/* mengembalikan array kode poliklinik dari set konstanta yang berisi sub poliklinik (040102|040301) -> array(0401,0403)
	 * $nama_var -- berdasarkan nilai field sktbl_nama_var
	 * tabel: set_konstanta_tabel
	 * 
	 */

	function get_konstanta_poli($nama_var) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/ambulan_model');
		return $ci->ambulan_model->get_konstanta_poli($nama_var);
	}

}

if (!function_exists('get_konstanta_string')) {

	/* pengembalian string kode
	 * $nama_var -- berdasarkan nilai field sktbl_nama_var
	 * tabel: set_konstanta_tabel
	 */

	function get_konstanta_string($nama_var) {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$const_val = $ci->application_model->get_konstanta_tabel($nama_var);
		if ($const_val->num_rows() > 0) {
			$row = $const_val->row();
			if ($row->sktbl_value != null) {
				return str_replace('|', ',', $row->sktbl_value);
			} else {
				return "''";
			}
		} else {
			return "''";
		}
	}

}

if (!function_exists('get_konstanta_string_quote')) {

	/* pengembalian string kode
	 * $nama_var -- berdasarkan nilai field sktbl_nama_var
	 * tabel: set_konstanta_tabel
	 * ex = '12.3','123.2'
	 */

	function get_konstanta_string_quote($nama_var) {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		$const_val = $ci->application_model->get_konstanta_tabel($nama_var);
		if ($const_val->num_rows() > 0) {
			$row = $const_val->row();
			if ($row->sktbl_value != null) {
				return "'" . str_replace('|', "','", $row->sktbl_value) . "'";
			} else {
				return "''";
			}
		} else {
			return "''";
		}
	}

}

if (!function_exists('terbilang_decimal')) {

	//fungsi angka terbilang
	function terbilang_decimal($angka) {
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
		if ($angka < 1) {
			if ($angka == 0.5) {
				return 'setengah';
			} else {
				return '';
			}
		} else if ($angka < 12) {
			$satuan = floor($angka);
			$hasil_mod = fmod($angka, $satuan);
			return trim(sprintf('%s %s', $bilangan[$satuan], terbilang_decimal($hasil_mod)));
		} else if ($angka < 20) {
			$satuan = floor($angka);
			$hasil_mod = fmod($angka, $satuan);
			return trim(sprintf('%s %s', $bilangan[$satuan - 10] . ' belas', terbilang_decimal($hasil_mod)));
		} else if ($angka < 100) {
			$hasil_bagi = (int) ($angka / 10);
			$hasil_mod = $angka % 10;
			return trim(sprintf('%s puluh %s', $bilangan[$hasil_bagi], $bilangan[$hasil_mod]));
		} else if ($angka < 200) {
			return sprintf('seratus %s', terbilang_decimal($angka - 100));
		} else if ($angka < 1000) {
			$hasil_bagi = (int) ($angka / 100);
			$hasil_mod = $angka % 100;
			return trim(sprintf('%s ratus %s', $bilangan[$hasil_bagi], terbilang_decimal($hasil_mod)));
		} else if ($angka < 2000) {
			return trim(sprintf('seribu %s', terbilang_decimal($angka - 1000)));
		} else if ($angka < 1000000) {
			$hasil_bagi = (int) ($angka / 1000); // karena hasilnya bisa ratusan jadi langsung digunakan rekursif
			$hasil_mod = $angka % 1000;
			return sprintf('%s ribu %s', terbilang_decimal($hasil_bagi), terbilang_decimal($hasil_mod));
		} else if ($angka < 1000000000) {
			// hasil bagi bisa satuan, belasan, ratusan jadi langsung kita gunakan rekursif
			$hasil_bagi = (int) ($angka / 1000000);
			$hasil_mod = $angka % 1000000;
			return trim(sprintf('%s juta %s', terbilang_decimal($hasil_bagi), terbilang_decimal($hasil_mod)));
		} else if ($angka < 1000000000000) {
			// bilangan 'milyaran'
			$hasil_bagi = (int) ($angka / 1000000000);
			$hasil_mod = fmod($angka, 1000000000);
			return trim(sprintf('%s milyar %s', terbilang_decimal($hasil_bagi), terbilang_decimal($hasil_mod)));
		} else if ($angka < 1000000000000000) {
			$hasil_bagi = $angka / 1000000000000;
			$hasil_mod = fmod($angka, 1000000000000);
			return trim(sprintf('%s triliun %s', terbilang_decimal($hasil_bagi), terbilang_decimal($hasil_mod)));
		} else {
			return 'not valid';
		}
	}

}

if (!function_exists('build_tree_by_user_privilege')) {

	function build_tree_by_user_privilege(array $data, $parent = 0) {
		$ci = & get_instance();
		$tree = array();
		$user_privileges = $ci->session->userdata('unit_satker_user');
		$arr_user_privileges = explode('#', $user_privileges);
		foreach ($data as $d) {
			if ($d['parent'] == '') {
				$tree[] = $d;
			}
			if (in_array($d['id'], $arr_user_privileges)) {
				if ($d['parent'] == $parent) {
					$children = build_tree($data, $d['id']);
					// set a trivial key
					if (!empty($children)) {
						$d['_children'] = $children;
					}
					$tree[] = $d;
				}
			}
		}
		return $tree;
	}

}

if (!function_exists('show_dropdown_satker_by_user_privilege')) {

	function show_dropdown_satker_by_user_privilege($attributes = 'name="satker" id="satker" style="width: 350px;"', $allow_null_first_opt = false) {
		$ci = & get_instance();
		$ci->load->model(array('administrasi/instalasi_model', 'administrasi/master_model'));
		$is_admin = $ci->session->userdata('isadmin');
		$user_id = $ci->session->userdata('userid');
		$data_user = $ci->master_model->get_user($user_id);

		$unit_satker_user = $data_user->mst_unit_user;

		$list_ins = $ci->instalasi_model->get_satker_by_unit_satker_user($unit_satker_user, $is_admin);

		echo '<select ' . $attributes . '>';

		if ($allow_null_first_opt) {
			echo '<option value="">...</option>';
		}

		if (!empty($list_ins)) {
			foreach ($list_ins as $row) {
				$opt_attr = '';
				if($row['enabled_status'] == '0') {
					$opt_attr = 'disabled';
				}
				echo '<option value="' . $row['msu_kode'] . '" ' . $opt_attr . '>' . $row['msu_nama'] . '</option>';
			}
		}
		echo '</select>';
	}

}

if (!function_exists('show_multi_select_unit')) {

	function show_multi_select_unit() {
		$ci = & get_instance();
		$ci->load->model('administrasi/instalasi_model');
		$list_ins = $ci->instalasi_model->get_all_satker();

		$tree = build_tree($list_ins);
		$filtered_data = array($tree[0]);
		$return = '<div id="main_ul_satker"><ul><li><input type="checkbox" id="all_satker"/> <span id="expand_satker">select all</span></li>';
		$return .= print_tree_multi_unit($filtered_data);
		$return .= '</ul></div>';

		echo $return;
	}

}

if (!function_exists('print_tree_multi_unit')) {

	function print_tree_multi_unit($tree, $p = 0) {
		$return = '';
		foreach ($tree as $i => $t) {
			$return .= '<li class="parent-list" style="cursor: pointer;"><input type="checkbox" name="' . $t['id'] . '" id="" class="canine parent"/> <span>' . $t['name'] . ' - ' . $t['id'] . '</span><i class="icon-caret-down"></i>';

			if (isset($t['_children'])) {
				$return .= '<ul>';
				$return .= print_tree_multi_unit($t['_children'], $t['parent']);
				$return .= '</ul>';
			}
		}
		return $return;
	}

}

if (!function_exists('show_multi_select_unit_by_privilege')) {

	function show_multi_select_unit_by_privilege($user_privilege = null) {
		$ci = & get_instance();
		$ci->load->model('administrasi/instalasi_model');
		$list_ins = $ci->instalasi_model->getAllSatker();

		$tree = build_tree($list_ins);
		$filtered_data = array($tree[0]);
		$return = '<div id="main_ul_satker"><ul><li><input type="checkbox" id="all_satker"/> <span id="expand_satker">select all</span></li>';
		$return .= print_tree_multi_unit_by_privilege($filtered_data, $user_privilege);
		$return .= '</ul></div>';

		echo $return;
	}

}

if (!function_exists('print_tree_multi_unit_by_privilege')) {

	function print_tree_multi_unit_by_privilege($tree, $user_privileges = null, $p = 0) {
		$return = '';
		foreach ($tree as $i => $t) {
			$add_style = '';
			if ($user_privileges != null) {
				$arr_user_privileges = explode('#', $user_privileges);
				if (!in_array($t['id'], $arr_user_privileges)) {
					$add_style = 'display: none;';
				}
			}
			$return .= '<li class="parent-list" style="cursor: pointer;"><input type="checkbox" name="' . $t['id'] . '" id="" class="canine parent" style="' . $add_style . '"/> <span style="' . $add_style . '">' . $t['name'] . ' - ' . $t['id'] . '</span><i class="icon-caret-down" style="' . $add_style . '"></i>';

			if (isset($t['_children'])) {
				$return .= '<ul>';
				$return .= print_tree_multi_unit_by_privilege($t['_children'], $user_privileges, $t['parent']);
				$return .= '</ul>';
			}
		}
		return $return;
	}

}

/*
 * mengambalikan jumlah hari backdate unit instalasi
 */
if (!function_exists('jumlah_hari_back_date_instalasi')) {

	function jumlah_hari_back_date_instalasi($instalasi) {
		$ci = & get_instance();
		$ci->load->model('forensik/reg_forensik_model');
		$jumlah = $ci->reg_forensik_model->jumlah_back_date_instalasi($instalasi);
		return $jumlah;
	}

}

if (!function_exists('show_dropdown_jenis_cara_bayar_inacbg')) {
	/*
	 * membuat dropdown jenis cara bayar inacbg
	 * value / selected diisi $value
	 */

	function show_dropdown_jenis_cara_bayar_inacbg($attribute = 'name="jenis_cara_bayar" id="jenis_cara_bayar"', $value = '') {

		$ci = & get_instance();
		$ci->load->model('emr/input_diagnosa_jmn_model');
		$data_option = $ci->input_diagnosa_jmn_model->data_cara_bayar_inacbg();
		echo '<select ' . $attribute . '>';
		if ($data_option != null) {
			if (count($data_option) > 1) {
				echo '<option value="">...</option>';
			}
			foreach ($data_option as $row) {
				if ($row->kode == $value) {
					echo '<option value="' . $row->kode . '" selected >' . $row->nama . '</option>';
				} else {
					echo '<option value="' . $row->kode . '">' . $row->nama . '</option>';
				}
			}
		} else {
			echo '<option value="">...</option>';
		}
		echo '</select>';
	}

}

if (!function_exists('show_dropdown_jenis_cara_bayar_kode_inacbg')) {
	/*
	 * membuat dropdown jenis cara bayar inacbg dengan kode inacbg
	 * value / selected diisi $value
	 */

	function show_dropdown_jenis_cara_bayar_kode_inacbg($attribute = 'name="jenis_cara_bayar" id="jenis_cara_bayar"', $value = '') {

		$ci = & get_instance();
		$ci->load->model('emr/input_diagnosa_jmn_model');
		$data_option = $ci->input_diagnosa_jmn_model->data_cara_bayar_inacbg();
		echo '<select ' . $attribute . '>';
		if ($data_option != null) {
			if (count($data_option) > 1) {
				echo '<option value="">...</option>';
			}
			foreach ($data_option as $row) {
				if ($row->kode_inacbg == $value) {
					echo '<option value="' . $row->kode_inacbg . '" selected >' . $row->nama . '</option>';
				} else {
					echo '<option value="' . $row->kode_inacbg . '">' . $row->nama . '</option>';
				}
			}
		} else {
			echo '<option value="">...</option>';
		}
		echo '</select>';
	}

}

if (!function_exists('show_dropdown_jenis_cara_bayar_kode_inacbg5')) {
	/*
	 * membuat dropdown jenis cara bayar inacbg dengan kode inacbg
	 * value / selected diisi $value
	 */

	function show_dropdown_jenis_cara_bayar_kode_inacbg5($attribute = 'name="jenis_cara_bayar" id="jenis_cara_bayar"', $value = '') {

		$ci = & get_instance();
		$ci->load->model('emr/input_diagnosa_jmn_model');
		$data_option = $ci->input_diagnosa_jmn_model->data_cara_bayar_inacbg();
		echo '<select ' . $attribute . '>';
		if ($data_option != null) {
			if (count($data_option) > 1) {
				echo '<option value="">...</option>';
			}
			foreach ($data_option as $row) {
				if ($row->kode_inacbg_5 == $value) {
					echo '<option value="' . $row->kode_inacbg_5 . '" selected >' . $row->nama . '</option>';
				} else {
					echo '<option value="' . $row->kode_inacbg_5 . '">' . $row->nama . '</option>';
				}
			}
		} else {
			echo '<option value="">...</option>';
		}
		echo '</select>';
	}

}

if (!function_exists('show_dropdown_kelas_perawatan_inacbg')) {
	/*
	 * membuat dropdown kelas perawatan inacbg
	 * value / selected diisi $value
	 */

	function show_dropdown_kelas_perawatan_inacbg($attribute = 'name="kelas_perawatan" id="kelas_perawatan"', $value = '') {

		$ci = & get_instance();
		$ci->load->model('kasir/input_hasil_inacbg_model');
		$data_option = $ci->input_hasil_inacbg_model->data_kelas_perawatan_inacbg();
		echo '<select ' . $attribute . '>';
		if ($data_option != null) {
			if (count($data_option) > 1) {
				echo '<option value="">...</option>';
			}
			foreach ($data_option as $row) {
				if ($row->kode == $value) {
					echo '<option value="' . $row->kode . '" selected >' . $row->nama . '</option>';
				} else {
					echo '<option value="' . $row->kode . '">' . $row->nama . '</option>';
				}
			}
		} else {
			echo '<option value="">...</option>';
		}
		echo '</select>';
	}

}

//view pegawai pangkat (dokter)
if (!function_exists('show_dropdown_dokter')) {

	function show_dropdown_dokter($attribut = 'name="dokter" id="input_dokter"') {
		$ci = & get_instance();
		$ci->load->model('registrasi/reg_rawat_inap_model');
		$list = $ci->reg_rawat_inap_model->get_all_nama_dokter();

		echo '<select ' . $attribut . '>';
		echo '<option value="">...</option>';
		foreach ($list->result() as $row) {
			echo '<option value="' . $row->mpg_kode . '">' . $row->mpg_nama . '</option>';
		}
		echo '</select>';
	}

}


if (!function_exists('update_ruang_rawat_lab_penunjang')) {

	function update_ruang_rawat_lab_penunjang($id_kunj = '', $user_id = '') {
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
		$result = array(
			'status' => false,
			'message' => null
		);
		if (!empty($id_kunj)) {
			if ($ci->reg_penunjang_model->is_di_rujukan_lab_penunjang($id_kunj) == true) {
				$data_mutasi = $ci->reg_penunjang_model->data_mutasi_ruang_rawat_terakhir_by_id_kunj($id_kunj);
				if ($data_mutasi != null) {
					$no_rm = !empty($data_mutasi->no_rm) ? $data_mutasi->no_rm : '';
					$no_reg_asal = !empty($data_mutasi->no_reg_asal) ? $data_mutasi->no_reg_asal : '';
					$nama_pasien = !empty($data_mutasi->nama_pasien) ? $data_mutasi->nama_pasien : '';
					$tanggal_lahir = !empty($data_mutasi->tgl_lahir) ? $data_mutasi->tgl_lahir : '00000000';
					$jk = !empty($data_mutasi->jk) ? $data_mutasi->jk : 'm';
					$kode_instalasi_awal = !empty($data_mutasi->kode_ruang) ? $data_mutasi->kode_ruang : '';
					$nama_instalasi_awal = !empty($data_mutasi->nama_ruang) ? $data_mutasi->nama_ruang : '';
					$kode_dokter = !empty($data_mutasi->kode_dokter) ? $data_mutasi->kode_dokter : '';
					$g_depan = '';
					if (!empty($data_mutasi->gelar_depan)) {
						$g_depan = $data_mutasi->gelar_depan . ' ';
					}
					$g_belakang = '';
					if (!empty($data_mutasi->gelar_belakang)) {
						$g_belakang = ' ' . $data_mutasi->gelar_belakang;
					}
					$nama_dokter = '';
					if (!empty($data_mutasi->nama_dokter)) {
						$nama_dokter = $g_depan . $data_mutasi->nama_dokter . $g_belakang;
					}
					$header_alat_rs = $ci->reg_penunjang_model->nama_rs();
					$time_save = date('ymdhis') . '0000';
					$string_format = '';
					$string_format .= 'msh|^~\&|simetris|' . $header_alat_rs . '|cit5k|laboratory|||adt^a02|' . $time_save . '||||er||er|' . "\n";
					$string_format .= 'pid|||' . $no_rm . '||' . $nama_pasien . '^' . $nama_pasien . '||' . $tanggal_lahir . '|' . $jk . '|' . "\n";
					$string_format .= 'pv1|||' . $kode_instalasi_awal . '^^^' . $nama_instalasi_awal . '||||' . $kode_dokter . '^' . $nama_dokter . '|||||||||||||' . "\n";

					$file_name = "transfer_patient" . date('ymd') . $no_rm . '.txt';

					$setting = $ci->reg_penunjang_model->get_file_sharing('kirim_order_lis');
					if ($setting != null) {
						$ip = $setting->ip_ftp;
						$user = $setting->user_ftp;
						$pass = $setting->pass_ftp;
						$port = $setting->port_ftp;
						$dir_ftp = $setting->dir_ftp;
						$dir_local = 'document_lis/' . $setting->dir_lokal . '/' . $file_name;
						$path_local = 'document_lis/' . $setting->dir_lokal . '/';
						//create directory jika belum ada
						if (!file_exists('document_lis/' . $setting->dir_lokal . '')) {
							mkdir('document_lis/' . $setting->dir_lokal . '', 0777, true);
						}
						//write file lokal
						$handle = fopen($dir_local, 'w');
						if (fwrite($handle, $string_format)) {
							chmod($dir_local, 0777);
							fclose($handle);
							//insert log file
							$data_log = array(
								'tfslis_nama_file' => $file_name,
								'tfslis_jenis' => '6',
								'tfslis_status' => '2',
								'tfslis_lokasi_file' => $path_local,
								'tfslis_userupdate' => $user_id,
								'trans_kunj_pasien_tkpas_id' => $id_kunj,
								'tfslis_noreg' => $no_reg_asal,
								'tfslis_nomr' => $no_rm
							);
							$resutl_log = $ci->reg_penunjang_model->log_file_sharing_by_file_name($data_log, $file_name);
							if ($resutl_log['status'] == true) {
								//copy to ftp 
								$send_ftp = send_to_ftp($ip, $user, $pass, $port, $dir_ftp, $file_name, $dir_local);
								if ($send_ftp['status'] == true) {
									$result['status'] = true;
									$result['message'] = $send_ftp['message'];
									//update status terkirim
									$data_log = array(
										'tfslis_jenis' => '6',
										'tfslis_status' => '1',
										'tfslis_userupdate' => $user_id,
										'trans_kunj_pasien_tkpas_id' => $id_kunj
									);
									$resutl_log = $ci->reg_penunjang_model->log_file_sharing_by_file_name($data_log, $file_name);
									$result['backup'] = backup_local_file_lis('backup_pasien_lis', $file_name, $dir_local);
								} else {
									$result['status'] = false;
									$result['message'] = $send_ftp['message'];
								}
							} else {
								$result['status'] = false;
								$result['message'] = 'bermasalah saat insert log file';
							}
						} else {
							fclose($handle);
							$result['status'] = false;
							$result['message'] = 'bermasalah saat create file lokal';
						}
					} else {
						$result['status'] = false;
						$result['message'] = 'seting file sharing tidak ditemukan';
					}
				} else {
					$result['status'] = false;
					$result['message'] = 'data mutasi tidak ditemukan';
				}
			} else {
				$result['status'] = true;
				$result['message'] = 'tidak ada kunjungan lab penunjang';
			}
		} else {
			$result['status'] = false;
			$result['message'] = 'identitas kunjungan kosong';
		}
		return $result;
	}

}

/*
 * proses upload file ke server ftp
 */
if (!function_exists('send_to_ftp')) {

	function send_to_ftp($ip, $user, $pass, $port, $dir_ftp, $file_name, $local_file, $delete_local_file = false, $is_multi_dir = false, $is_text_file = true) {
		$result = array();
		$connection = @ftp_connect($ip, $port);
		if (!$connection) {
			$result['status'] = false;
			$result['message'] = "connection attempt failed!";
		} else {
			$login = @ftp_login($connection, $user, $pass);
			$is_close = false;

			if (!$login) {
				$result['status'] = false;
				$result['message'] = "login attempt failed!";
			} else {
				ftp_pasv($connection, true);
				if ($is_text_file) {
					$mode_ftp = FTP_ASCII;
				} else {
					$mode_ftp = FTP_BINARY;
				}
				$status_create_directory = true;
				if (!empty($dir_ftp)) {
					/*
					 * create directory
					 */
					if ($is_multi_dir == true) {
						if (ftp_directory_exists_or_create_multiple($connection, $dir_ftp) == false) {
							$status_create_directory = false;
							$result['status'] = false;
							$result['message'] = "error while creating $dir_ftp";
						}
					} else {
						if (ftp_directory_exists_or_create($connection, $dir_ftp) == false) {
							$status_create_directory = false;
							$result['status'] = false;
							$result['message'] = "error while creating $dir_ftp";
						}
					}
				}
				if ($status_create_directory == true) {
					if (!empty($dir_ftp)) {
						$remote_file = $dir_ftp . '/' . $file_name;
					} else {
						$remote_file = $file_name;
					}
					$upload = @ftp_put($connection, $remote_file, $local_file, $mode_ftp);
					if (!$upload) {
						$result['status'] = false;
						$result['message'] = "upload failed!";
					} else {
						@ftp_close($connection);
						$is_close = true;
						$result['status'] = true;
						$result['message'] = "upload success";
						if ($delete_local_file == true) {
							$result['message'] = "upload success and source file deleted";
							@unlink($local_file);
						} else {
							$result['message'] = "upload success";
						}
					}
				}
			}
			if ($is_close == false) {
				@ftp_close($connection);
			}
		}
		return $result;
	}

}

if( !function_exists('remove_from_ftp') ){
	function remove_from_ftp( $setting_name, $file_to_delete , $directory_to_delete)
	{
		$setting 	= get_setting_file_sharing_server($setting_name);
		$ip 		= $setting['sfsserv_lokasi_server'];
		$user 		= $setting['sfsserv_username'];
		$pass 		= $setting['sfsserv_password'];
		$port 		= $setting['sfsserv_port'];
		$dir_ftp 	= $setting['sfsserv_folder'];

		$connection = @ftp_connect($ip, $port);
		if( !$connection ){return array("status" => 0, "msg" => "not connected to ftp");}

		$login = @ftp_login($connection, $user, $pass);
		if( !$login ){return array("status" => 0, "msg" => "failed login to ftp");}


		$full_path_file = $dir_ftp . "/" . $file_to_delete;
		$filesize = @ftp_size($connection, $full_path_file);
		if ($filesize != -1) {
			$del_file = @ftp_delete($connection, $full_path_file);
			if (!$del_file) {
				return array("status" => 0, "msg" => "failed delete file");
			}				
		}

		// $full_path_directory ="ftp://$user:$pass@$ip/".$directory_to_delete;
		// $dir_exist = @is_dir($full_path_directory);
		// if ($dir_exist) {
			if (!empty($directory_to_delete)) {
				$rm_dir = @ftp_rmdir($connection, $directory_to_delete);
				if (!$rm_dir) {
					return array("status" => 0, "msg" => "failed delete directory");
				}
			}
		// }

		return array("status" => 1, "msg" => "success delete file");
	}
}

/*
 * proses check file exist ke server ftp
 */
if( !function_exists('check_file_exist_ftp') ){
	function check_file_exist_ftp($setting_name, $fullpath)
	{
		$result = array();
		$setting 	= get_setting_file_sharing_server($setting_name);
		$ip 		= $setting['sfsserv_lokasi_server'];
		$user 		= $setting['sfsserv_username'];
		$pass 		= $setting['sfsserv_password'];
		$port 		= $setting['sfsserv_port'];
		$dir_ftp 	= $setting['sfsserv_folder'];

		$connection = @ftp_connect($ip);
		if( !$connection ){
			return array("status" => 0, "msg" => "not connected to ftp");
		}

		$login = @ftp_login($connection, $user, $pass);
		if( !$login ){
			return array("status" => 0, "msg" => "failed login to ftp");
		}
		
		$folder_file = dirname($fullpath);
		$file_name = basename($fullpath);
		// $folder_file = "rekam_medik/scan_berkas_klaim/201912120021/1202r0011219v010307";
		// $folder_file = "rekam_medik/scan_berkas_klaim/201912120021/1202r0011219v010307";
		$list_folder = @ftp_nlist($connection, $folder_file);
		// print_r('data list folder : ');
		// print_r($list_folder);
		if (in_array($fullpath, $list_folder)) {
			return  array("status" => 1, "msg" => "file ditemukan");
		}else{
			return array("status" => 0, "msg" => "file tidak ditemukan");
		};

	}
}


/*
 * cek exists dir ftp
 */
if (!function_exists('ftp_directory_exists_or_create')) {

	function ftp_directory_exists_or_create($ftp, $dir) {
		$status = true;
		// get the current working directory 
		$origin = @ftp_pwd($ftp);
		// attempt to change directory, suppress errors 
		if (@ftp_chdir($ftp, $dir)) {
			// if the directory exists, set back to origin 
			@ftp_chdir($ftp, $origin);
		} else {
			//create directory
			$create_dir = @ftp_mkdir($ftp, $dir);
			if (!$create_dir) {
				$status = false;
			}
		}
		return $status;
	}

}

/*
 * cek exists multiple dir ftp 
 */
if (!function_exists('ftp_directory_exists_or_create_multiple')) {

	function ftp_directory_exists_or_create_multiple($ftp, $dir) {
		$arr_path = explode('/', $dir);
		$status = true;
		$i = 0;
		while (($i < count($arr_path)) && ($status == true)) {
			$str_path = '';
			$j = 0;
			while (($j <= $i) && ($status == true)) {
				if ($str_path == '') {
					$str_path .= $arr_path[$j];
				} else {
					$str_path .= '/' . $arr_path[$j];
				}

				$status = ftp_directory_exists_or_create($ftp, $str_path);

				$j++;
			}
			$i++;
		}
		return $status;
	}

}


/*
 * proses update data pasien lab penunjang
 */
if (!function_exists('update_data_pasien_lab_penunjang')) {

	function update_data_pasien_lab_penunjang($no_rm = '', $user_id = '') {
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
		$result = array(
			'status' => false,
			'message' => null
		);
		if (!empty($no_rm)) {
			if ($ci->reg_penunjang_model->is_kunjungan_lab_penunjang_by_no_rm($no_rm) == true) {
				$data_update = $ci->reg_penunjang_model->data_pasien_by_no_rm($no_rm);
				if ($data_update != null) {
					$no_rm = !empty($data_update->no_rm) ? $data_update->no_rm : '';
					$nama_pasien = !empty($data_update->nama_pasien) ? $data_update->nama_pasien : '';
					$tanggal_lahir = !empty($data_update->tgl_lahir) ? $data_update->tgl_lahir : '00000000';
					$jk = !empty($data_update->jk) ? $data_update->jk : 'm';
					$alamat = !empty($data_update->alamat_rt) ? $data_update->alamat_rt : '';
					$propinsi = !empty($data_update->nama_propinsi) ? $data_update->nama_propinsi : '';
					$kota = !empty($data_update->nama_kotakab) ? $data_update->nama_kotakab : '';
					$kecamatan = !empty($data_update->nama_kecamatan) ? $data_update->nama_kecamatan : '';
					$kelurahan = !empty($data_update->nama_kelurahan) ? $data_update->nama_kelurahan : '';
					$header_alat_rs = $ci->reg_penunjang_model->nama_rs();
					$time_save = date('ymdhis') . '0000';
					$string_format = '';
					$string_format .= 'msh|^~\&|simetris|' . $header_alat_rs . '|cit5k|laboratory|||adt^a08|' . $time_save . '|||1||er||er|' . "\n";
					$string_format .= 'pid|||' . $no_rm . '||' . $nama_pasien . '^' . $nama_pasien . '||' . $tanggal_lahir . '|' . $jk . '|||' . $alamat . '^' . $kelurahan . '^' . $kecamatan . '^' . $kota . '^' . $propinsi . '|' . "\n";
					$string_format .= 'in1||||' . "\n";

					$file_name = "update_patient" . date('ymd') . $no_rm . '.pat';

					$setting = $ci->reg_penunjang_model->get_file_sharing('kirim_order_lis');
					if ($setting != null) {
						$ip = $setting->ip_ftp;
						$user = $setting->user_ftp;
						$pass = $setting->pass_ftp;
						$port = $setting->port_ftp;
						$dir_ftp = $setting->dir_ftp;
						$dir_local = 'document_lis/' . $setting->dir_lokal . '/' . $file_name;
						$path_local = 'document_lis/' . $setting->dir_lokal . '/';
						//create directory jika belum ada
						if (!file_exists('document_lis/' . $setting->dir_lokal . '')) {
							mkdir('document_lis/' . $setting->dir_lokal . '', 0777, true);
						}
						//write file lokal
						$handle = fopen($dir_local, 'w');
						if (fwrite($handle, $string_format)) {
							chmod($dir_local, 0777);
							fclose($handle);
							//insert log file
							$data_log = array(
								'tfslis_nama_file' => $file_name,
								'tfslis_jenis' => '5',
								'tfslis_status' => '2',
								'tfslis_lokasi_file' => $path_local,
								'tfslis_userupdate' => $user_id,
								'trans_kunj_pasien_tkpas_id' => null,
								'tfslis_noreg' => null,
								'tfslis_nomr' => $no_rm
							);
							$resutl_log = $ci->reg_penunjang_model->log_file_sharing_by_file_name($data_log, $file_name);
							if ($resutl_log['status'] == true) {
								//copy to ftp 
								$send_ftp = send_to_ftp($ip, $user, $pass, $port, $dir_ftp, $file_name, $dir_local);
								if ($send_ftp['status'] == true) {
									$result['status'] = true;
									$result['message'] = $send_ftp['message'];
									//update status terkirim
									$data_log = array(
										'tfslis_jenis' => '5',
										'tfslis_status' => '1',
										'tfslis_userupdate' => $user_id,
										'trans_kunj_pasien_tkpas_id' => null
									);
									$resutl_log = $ci->reg_penunjang_model->log_file_sharing_by_file_name($data_log, $file_name);
									$result['backup'] = backup_local_file_lis('backup_pasien_lis', $file_name, $dir_local);
								} else {
									$result['status'] = false;
									$result['message'] = $send_ftp['message'];
								}
							} else {
								$result['status'] = false;
								$result['message'] = 'bermasalah saat insert log file';
							}
						} else {
							fclose($handle);
							$result['status'] = false;
							$result['message'] = 'bermasalah saat create file lokal';
						}
					} else {
						$result['status'] = false;
						$result['message'] = 'seting file sharing tidak ditemukan';
					}
				} else {
					$result['status'] = false;
					$result['message'] = 'data mutasi tidak ditemukan';
				}
			} else {
				$result['status'] = true;
				$result['message'] = 'tidak ada kunjungan lab penunjang';
			}
		} else {
			$result['status'] = false;
			$result['message'] = 'identitas kunjungan kosong';
		}
		return $result;
	}

}

if (!function_exists('backup_local_file_lis')) {

	function backup_local_file_lis($function_name, $file_name, $local_file) {
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
		$response = array(
			'status' => false,
			'message' => null
		);
		$setting = $ci->reg_penunjang_model->get_file_sharing($function_name);
		if ($setting != null) {
			$ip = $setting->ip_ftp;
			$user = $setting->user_ftp;
			$pass = $setting->pass_ftp;
			$port = $setting->port_ftp;
			$dir_ftp = $setting->dir_ftp;
			$add_dir = date("ymd");
			if ($function_name == 'backup_order_lis') {
				$add_dir = date("ymd");
			} else if ($function_name == 'backup_pasien_lis') {
				$add_dir = date("ym");
			}
			$dir_ftp = $dir_ftp . '/' . $add_dir;
			$send_ftp = send_to_ftp($ip, $user, $pass, $port, $dir_ftp, $file_name, $local_file, true);
			if ($send_ftp['status'] == true) {
				$response['status'] = true;
				$response['message'] = $send_ftp['message'];
			} else {
				$response['status'] = false;
				$response['message'] = $send_ftp['message'];
			}
		}
		return $response;
	}

}

/*
 * proses create file untuk koneksi alat
 */
if (!function_exists('create_file_to_alat_by_id_kunj')) {

	function create_file_to_alat_by_id_kunj($id_kunj = '', $userid = '') {
		$result = array(
			'status' => false,
			'message' => null
		);
		if (!empty($id_kunj)) {
			$ci = & get_instance();
			$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
			$no_reg = null;
			$data_kunjungan = $ci->reg_penunjang_model->data_koneksi_alat($id_kunj);
			if ($data_kunjungan != null) {
				$header_alat_rs = $ci->reg_penunjang_model->nama_rs();
				$time_save = date('ymdhis') . '0000';
				$no_rm = !empty($data_kunjungan->no_rm) ? $data_kunjungan->no_rm : '';
				$no_reg = !empty($data_kunjungan->no_reg) ? $data_kunjungan->no_reg : '';
				$nama_pasien = !empty($data_kunjungan->nama_pasien) ? $data_kunjungan->nama_pasien : '';
				$tanggal_lahir = !empty($data_kunjungan->tgl_lahir) ? $data_kunjungan->tgl_lahir : '00000000';
				$jk = !empty($data_kunjungan->jk) ? $data_kunjungan->jk : 'm';
				$alamat = !empty($data_kunjungan->alamat_rt) ? $data_kunjungan->alamat_rt : '';
				$propinsi = !empty($data_kunjungan->nama_propinsi) ? $data_kunjungan->nama_propinsi : '';
				$kota = !empty($data_kunjungan->nama_kotakab) ? $data_kunjungan->nama_kotakab : '';
				$kecamatan = !empty($data_kunjungan->nama_kecamatan) ? $data_kunjungan->nama_kecamatan : '';
				$kelurahan = !empty($data_kunjungan->nama_kelurahan) ? $data_kunjungan->nama_kelurahan : '';
				$kode_instalasi_awal = !empty($data_kunjungan->kode_instalasi_asal) ? $data_kunjungan->kode_instalasi_asal : '';
				$nama_instalasi_awal = !empty($data_kunjungan->nama_instalasi_asal) ? $data_kunjungan->nama_instalasi_asal : '';
				$kode_dokter = !empty($data_kunjungan->kode_dokter) ? $data_kunjungan->kode_dokter : '';
				$g_depan = '';
				if (!empty($data_kunjungan->gelar_depan)) {
					$g_depan = $data_kunjungan->gelar_depan . ' ';
				}
				$g_belakang = '';
				if (!empty($data_kunjungan->gelar_belakang)) {
					$g_belakang = ' ' . $data_kunjungan->gelar_belakang;
				}
				$nama_dokter = '';
				if (!empty($data_kunjungan->nama_dokter)) {
					$nama_dokter = $g_depan . $data_kunjungan->nama_dokter . $g_belakang;
				}
				$kode_instalasi_penunjang = !empty($data_kunjungan->kode_instalasi_penunjang) ? $data_kunjungan->kode_instalasi_penunjang : '';
				$nama_instalasi_penunjang = !empty($data_kunjungan->nama_instalasi_penunjang) ? $data_kunjungan->nama_instalasi_penunjang : '';

				$data_detail_tindakan = $ci->reg_penunjang_model->data_detail_koneksi_alat($id_kunj);
				if ($data_detail_tindakan != null) {
					$string_format = '';
					$string_format .= 'msh|^~\&|simetris|' . $header_alat_rs . '|cit5k|laboratory|||orm^o01|' . $time_save . '|||||er|er|' . "\n";
					$string_format .= 'pid|||' . $no_rm . '||' . $nama_pasien . '^' . $nama_pasien . '||' . $tanggal_lahir . '|' . $jk . '|||' . $alamat . '^' . $kelurahan . '^' . $kecamatan . '^' . $kota . '^' . $propinsi . '||' . "\n";
					$string_format .= 'pv1|||' . $kode_instalasi_awal . '^^^' . $nama_instalasi_awal . '||||' . $kode_dokter . '^' . $nama_dokter . '||||||||||||' . $no_reg . '|' . "\n";
					$sample_id_asli = '';
					$sample_idrs = '';
					$i = 1;
					$string_detail = '';
					foreach ($data_detail_tindakan as $row) {
						$kode_tindakan = $row->kode_produk;
						$is_cito = $row->is_cito;
						$sample_id_asli = $row->sample_id;
						if (!empty($row->sample_rs)) {
							$sample_idrs = $row->sample_rs;
						}
						$string_detail .= 'obr|' . $i . '|||' . $kode_tindakan . '|||' . $time_save . '|||' . $is_cito . '|a' . "\n";
						$i++;
					}
					$sample_id = $sample_id_asli;
					$string_format .= 'orc|nw|' . $sample_id . '|||||||' . $time_save . '|' . $kode_instalasi_penunjang . '^' . $nama_instalasi_penunjang . '|||||01||' . "\n";

					$string_format .= $string_detail;

					$arr_sample = explode('a', $sample_id_asli);
					$file_name = "new" . date('y') . $arr_sample[0] . '.txt';

					$setting = $ci->reg_penunjang_model->get_file_sharing('kirim_order_lis');
					if ($setting != null) {
						$ip = $setting->ip_ftp;
						$user = $setting->user_ftp;
						$pass = $setting->pass_ftp;
						$port = $setting->port_ftp;
						$dir_ftp = $setting->dir_ftp;
						$dir_local = 'document_lis/' . $setting->dir_lokal . '/' . $file_name;
						$path_local = 'document_lis/' . $setting->dir_lokal . '/';
						//create directory jika belum ada
						if (!file_exists('document_lis/' . $setting->dir_lokal . '')) {
							mkdir('document_lis/' . $setting->dir_lokal . '', 0777, true);
						}
						//write file lokal
						$handle = fopen($dir_local, 'w');
						if (fwrite($handle, $string_format)) {
							chmod($dir_local, 0777);
							fclose($handle);
							//insert log file
							$data_log = array(
								'tfslis_nama_file' => $file_name,
								'tfslis_jenis' => '1',
								'tfslis_status' => '2',
								'tfslis_lokasi_file' => $path_local,
								'tfslis_userupdate' => $userid,
								'trans_kunj_pasien_tkpas_id' => $id_kunj,
								'tfslis_noreg' => $no_reg,
								'tfslis_nomr' => $no_rm
							);
							$resutl_log = $ci->reg_penunjang_model->log_file_sharing($data_log);
							if ($resutl_log['status'] == true) {
								//copy to ftp
								$send_ftp = send_to_ftp($ip, $user, $pass, $port, $dir_ftp, $file_name, $dir_local);
								if ($send_ftp['status'] == true) {
									$result['status'] = true;
									$result['message'] = $send_ftp['message'];
									//update status terkirim
									$data_log = array(
										'tfslis_jenis' => '1',
										'tfslis_status' => '1',
										'tfslis_userupdate' => $userid,
										'trans_kunj_pasien_tkpas_id' => $id_kunj
									);
									$resutl_log = $ci->reg_penunjang_model->log_file_sharing($data_log);
									$ci->reg_penunjang_model->update_tgl_kirim_penunjang($id_kunj);
									$result['backup'] = backup_local_file_lis('backup_order_lis', $file_name, $dir_local);
								} else {
									$result['status'] = false;
									$result['message'] = $send_ftp['message'];
								}
							} else {
								$result['status'] = false;
								$result['message'] = 'bermasalah saat insert log file';
							}
						} else {
							fclose($handle);
							$result['status'] = false;
							$result['message'] = 'bermasalah saat create file lokal';
						}
					} else {
						$result['status'] = false;
						$result['message'] = 'seting file sharing tidak ditemukan';
					}
				} else {
					$result['status'] = false;
					$result['message'] = 'tidak ada data tindakan';
				}
			} else {
				$result['status'] = false;
				$result['message'] = 'data kunjungan tidak ditemukan';
			}
		} else {
			$result['status'] = false;
			$result['message'] = 'identitas kunjungan kosong';
		}
		return $result;
	}

}

/*
 * proses update file untuk koneksi alat
 */
if (!function_exists('update_file_to_alat_by_id_kunj')) {

	function update_file_to_alat_by_id_kunj($id_kunj = '', $userid = '') {
		$result = array(
			'status' => false,
			'message' => null
		);
		if (!empty($id_kunj)) {
			$ci = & get_instance();
			$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
			$no_reg = null;
			$data_kunjungan = $ci->reg_penunjang_model->data_koneksi_alat($id_kunj);
			if ($data_kunjungan != null) {
				$header_alat_rs = $ci->reg_penunjang_model->nama_rs();
				$time_save = date('ymdhis') . '0000';
				$no_rm = !empty($data_kunjungan->no_rm) ? $data_kunjungan->no_rm : '';
				$no_reg = !empty($data_kunjungan->no_reg) ? $data_kunjungan->no_reg : '';
				$nama_pasien = !empty($data_kunjungan->nama_pasien) ? $data_kunjungan->nama_pasien : '';
				$tanggal_lahir = !empty($data_kunjungan->tgl_lahir) ? $data_kunjungan->tgl_lahir : '00000000';
				$jk = !empty($data_kunjungan->jk) ? $data_kunjungan->jk : 'm';
				$alamat = !empty($data_kunjungan->alamat_rt) ? $data_kunjungan->alamat_rt : '';
				$propinsi = !empty($data_kunjungan->nama_propinsi) ? $data_kunjungan->nama_propinsi : '';
				$kota = !empty($data_kunjungan->nama_kotakab) ? $data_kunjungan->nama_kotakab : '';
				$kecamatan = !empty($data_kunjungan->nama_kecamatan) ? $data_kunjungan->nama_kecamatan : '';
				$kelurahan = !empty($data_kunjungan->nama_kelurahan) ? $data_kunjungan->nama_kelurahan : '';
				$kode_instalasi_awal = !empty($data_kunjungan->kode_instalasi_asal) ? $data_kunjungan->kode_instalasi_asal : '';
				$nama_instalasi_awal = !empty($data_kunjungan->nama_instalasi_asal) ? $data_kunjungan->nama_instalasi_asal : '';
				$kode_dokter = !empty($data_kunjungan->kode_dokter) ? $data_kunjungan->kode_dokter : '';
				$g_depan = '';
				if (!empty($data_kunjungan->gelar_depan)) {
					$g_depan = $data_kunjungan->gelar_depan . ' ';
				}
				$g_belakang = '';
				if (!empty($data_kunjungan->gelar_belakang)) {
					$g_belakang = ' ' . $data_kunjungan->gelar_belakang;
				}
				$nama_dokter = '';
				if (!empty($data_kunjungan->nama_dokter)) {
					$nama_dokter = $g_depan . $data_kunjungan->nama_dokter . $g_belakang;
				}
				$kode_instalasi_penunjang = !empty($data_kunjungan->kode_instalasi_penunjang) ? $data_kunjungan->kode_instalasi_penunjang : '';
				$nama_instalasi_penunjang = !empty($data_kunjungan->nama_instalasi_penunjang) ? $data_kunjungan->nama_instalasi_penunjang : '';

				$data_detail_tindakan = $ci->reg_penunjang_model->data_detail_koneksi_alat($id_kunj);
				if ($data_detail_tindakan != null) {
					$string_format = '';
					$string_format .= 'msh|^~\&|simetris|' . $header_alat_rs . '|cit5k|laboratory|||orm^o01|' . $time_save . '||||er||er|' . "\n"; //ok
					$string_format .= 'pid|||' . $no_rm . '||' . $nama_pasien . '^' . $nama_pasien . '||' . $tanggal_lahir . '|' . $jk . '|||' . $alamat . '^' . $kelurahan . '^' . $kecamatan . '^' . $kota . '^' . $propinsi . '||' . "\n";
					$string_format .= 'pv1|||' . $kode_instalasi_awal . '^^^' . $nama_instalasi_awal . '||||' . $kode_dokter . '^' . $nama_dokter . '||||||||||||' . $no_reg . '|' . "\n";
					$sample_id_asli = '';
					$sample_idrs = '';
					$i = 1;
					$string_detail = '';
					foreach ($data_detail_tindakan as $row) {
						$kode_tindakan = $row->kode_produk;
						$is_cito = $row->is_cito;
						$sample_id_asli = $row->sample_id;
						if (!empty($row->sample_rs)) {
							$sample_idrs = $row->sample_rs;
						}
						$string_detail .= 'obr|' . $i . '|||' . $kode_tindakan . '|||' . $time_save . '|||' . $is_cito . '|r' . "\n"; //ok
						$i++;
					}
					$sample_id = $sample_id_asli;
					$string_format .= 'orc|xo|' . $sample_id . '|||||||' . $time_save . '|' . $kode_instalasi_penunjang . '^' . $nama_instalasi_penunjang . '|||||01||' . "\n";

					$string_format .= $string_detail;

					$arr_sample = explode('a', $sample_id_asli);
					$file_name = "replace" . date('y') . $arr_sample[0] . '.txt';

					$setting = $ci->reg_penunjang_model->get_file_sharing('kirim_order_lis');
					if ($setting != null) {
						$ip = $setting->ip_ftp;
						$user = $setting->user_ftp;
						$pass = $setting->pass_ftp;
						$port = $setting->port_ftp;
						$dir_ftp = $setting->dir_ftp;
						$dir_local = 'document_lis/' . $setting->dir_lokal . '/' . $file_name;
						$path_local = 'document_lis/' . $setting->dir_lokal . '/';
						//create directory jika belum ada
						if (!file_exists('document_lis/' . $setting->dir_lokal . '')) {
							mkdir('document_lis/' . $setting->dir_lokal . '', 0777, true);
						}
						//write file lokal
						$handle = fopen($dir_local, 'w');
						if (fwrite($handle, $string_format)) {
							chmod($dir_local, 0777);
							fclose($handle);
							//insert log file
							$data_log = array(
								'tfslis_nama_file' => $file_name,
								'tfslis_jenis' => '3',
								'tfslis_status' => '2',
								'tfslis_lokasi_file' => $path_local,
								'tfslis_userupdate' => $userid,
								'trans_kunj_pasien_tkpas_id' => $id_kunj,
								'tfslis_noreg' => $no_reg,
								'tfslis_nomr' => $no_rm
							);
							$resutl_log = $ci->reg_penunjang_model->log_file_sharing($data_log);
							if ($resutl_log['status'] == true) {
								//copy to ftp
								$send_ftp = send_to_ftp($ip, $user, $pass, $port, $dir_ftp, $file_name, $dir_local);
								if ($send_ftp['status'] == true) {
									$result['status'] = true;
									$result['message'] = $send_ftp['message'];
									//update status terkirim
									$data_log = array(
										'tfslis_jenis' => '3',
										'tfslis_status' => '1',
										'tfslis_userupdate' => $userid,
										'trans_kunj_pasien_tkpas_id' => $id_kunj
									);
									$resutl_log = $ci->reg_penunjang_model->log_file_sharing($data_log);
									$ci->reg_penunjang_model->update_tgl_kirim_penunjang($id_kunj);
									$result['backup'] = backup_local_file_lis('backup_order_lis', $file_name, $dir_local);
								} else {
									$result['status'] = false;
									$result['message'] = $send_ftp['message'];
								}
							} else {
								$result['status'] = false;
								$result['message'] = 'bermasalah saat insert log file';
							}
						} else {
							fclose($handle);
							$result['status'] = false;
							$result['message'] = 'bermasalah saat create file lokal';
						}
					} else {
						$result['status'] = false;
						$result['message'] = 'seting file sharing tidak ditemukan';
					}
				} else {
					$result['status'] = false;
					$result['message'] = 'tidak ada data tindakan';
				}
			} else {
				$result['status'] = false;
				$result['message'] = 'data kunjungan tidak ditemukan';
			}
		} else {
			$result['status'] = false;
			$result['message'] = 'identitas kunjungan kosong';
		}
		return $result;
	}

}

/*
 * proses batal request file untuk koneksi alat
 */
if (!function_exists('delete_file_to_alat_by_id_kunj')) {

	function delete_file_to_alat_by_id_kunj($id_kunj = '', $userid = '') {
		$result = array(
			'status' => false,
			'message' => null
		);
		if (!empty($id_kunj)) {
			$ci = & get_instance();
			$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
			$no_reg = null;
			$data_kunjungan = $ci->reg_penunjang_model->data_koneksi_alat($id_kunj);
			if ($data_kunjungan != null) {
				$header_alat_rs = $ci->reg_penunjang_model->nama_rs();
				$time_save = date('ymdhis') . '0000';
				$no_rm = !empty($data_kunjungan->no_rm) ? $data_kunjungan->no_rm : '';
				$no_reg = !empty($data_kunjungan->no_reg) ? $data_kunjungan->no_reg : '';
				$nama_pasien = !empty($data_kunjungan->nama_pasien) ? $data_kunjungan->nama_pasien : '';
				$tanggal_lahir = !empty($data_kunjungan->tgl_lahir) ? $data_kunjungan->tgl_lahir : '00000000';
				$jk = !empty($data_kunjungan->jk) ? $data_kunjungan->jk : 'm';
				$alamat = !empty($data_kunjungan->alamat_rt) ? $data_kunjungan->alamat_rt : '';
				$propinsi = !empty($data_kunjungan->nama_propinsi) ? $data_kunjungan->nama_propinsi : '';
				$kota = !empty($data_kunjungan->nama_kotakab) ? $data_kunjungan->nama_kotakab : '';
				$kecamatan = !empty($data_kunjungan->nama_kecamatan) ? $data_kunjungan->nama_kecamatan : '';
				$kelurahan = !empty($data_kunjungan->nama_kelurahan) ? $data_kunjungan->nama_kelurahan : '';
				$kode_instalasi_awal = !empty($data_kunjungan->kode_instalasi_asal) ? $data_kunjungan->kode_instalasi_asal : '';
				$nama_instalasi_awal = !empty($data_kunjungan->nama_instalasi_asal) ? $data_kunjungan->nama_instalasi_asal : '';
				$kode_dokter = !empty($data_kunjungan->kode_dokter) ? $data_kunjungan->kode_dokter : '';
				$g_depan = '';
				if (!empty($data_kunjungan->gelar_depan)) {
					$g_depan = $data_kunjungan->gelar_depan . ' ';
				}
				$g_belakang = '';
				if (!empty($data_kunjungan->gelar_belakang)) {
					$g_belakang = ' ' . $data_kunjungan->gelar_belakang;
				}
				$nama_dokter = '';
				if (!empty($data_kunjungan->nama_dokter)) {
					$nama_dokter = $g_depan . $data_kunjungan->nama_dokter . $g_belakang;
				}
				$kode_instalasi_penunjang = !empty($data_kunjungan->kode_instalasi_penunjang) ? $data_kunjungan->kode_instalasi_penunjang : '';
				$nama_instalasi_penunjang = !empty($data_kunjungan->nama_instalasi_penunjang) ? $data_kunjungan->nama_instalasi_penunjang : '';

				$data_detail_tindakan = $ci->reg_penunjang_model->data_detail_koneksi_alat($id_kunj);
				if ($data_detail_tindakan != null) {
					$string_format = '';
					$string_format .= 'msh|^~\&|simetris|' . $header_alat_rs . '|cit5k|laboratory|||orm^o01|' . $time_save . '||||er||er|' . "\n"; //ok
					$string_format .= 'pid|||' . $no_rm . '||' . $nama_pasien . '^' . $nama_pasien . '||' . $tanggal_lahir . '|' . $jk . '|||' . $alamat . '^' . $kelurahan . '^' . $kecamatan . '^' . $kota . '^' . $propinsi . '||' . "\n";
					$string_format .= 'pv1|||' . $kode_instalasi_awal . '^^^' . $nama_instalasi_awal . '||||' . $kode_dokter . '^' . $nama_dokter . '||||||||||||' . $no_reg . '|' . "\n";
					$sample_id_asli = '';
					$sample_idrs = '';
					$i = 1;
					$string_detail = '';
					foreach ($data_detail_tindakan as $row) {
						$kode_tindakan = $row->kode_produk;
						$is_cito = $row->is_cito;
						$sample_id_asli = $row->sample_id;
						if (!empty($row->sample_rs)) {
							$sample_idrs = $row->sample_rs;
						}
						$string_detail .= 'obr|' . $i . '|||' . $kode_tindakan . '|||' . $time_save . '|||' . $is_cito . '|r' . "\n"; //ok
						$i++;
					}
					$sample_id = $sample_id_asli;
					$string_format .= 'orc|ca|' . $sample_id . '|||||||' . $time_save . '|' . $kode_instalasi_penunjang . '^' . $nama_instalasi_penunjang . '|||||01||' . "\n";

					$string_format .= $string_detail;

					$arr_sample = explode('a', $sample_id_asli);
					$file_name = "delete" . date('y') . $arr_sample[0] . '.txt';

					$setting = $ci->reg_penunjang_model->get_file_sharing('kirim_order_lis');
					if ($setting != null) {
						$ip = $setting->ip_ftp;
						$user = $setting->user_ftp;
						$pass = $setting->pass_ftp;
						$port = $setting->port_ftp;
						$dir_ftp = $setting->dir_ftp;
						$dir_local = 'document_lis/' . $setting->dir_lokal . '/' . $file_name;
						$path_local = 'document_lis/' . $setting->dir_lokal . '/';
						//create directory jika belum ada
						if (!file_exists('document_lis/' . $setting->dir_lokal . '')) {
							mkdir('document_lis/' . $setting->dir_lokal . '', 0777, true);
						}
						//write file lokal
						$handle = fopen($dir_local, 'w');
						if (fwrite($handle, $string_format)) {
							chmod($dir_local, 0777);
							fclose($handle);
							//insert log file
							$data_log = array(
								'tfslis_nama_file' => $file_name,
								'tfslis_jenis' => '4',
								'tfslis_status' => '2',
								'tfslis_lokasi_file' => $path_local,
								'tfslis_userupdate' => $userid,
								'trans_kunj_pasien_tkpas_id' => $id_kunj,
								'tfslis_noreg' => $no_reg,
								'tfslis_nomr' => $no_rm
							);
							$resutl_log = $ci->reg_penunjang_model->log_file_sharing($data_log);
							if ($resutl_log['status'] == true) {
								//copy to ftp
								$send_ftp = send_to_ftp($ip, $user, $pass, $port, $dir_ftp, $file_name, $dir_local);
								if ($send_ftp['status'] == true) {
									$result['status'] = true;
									$result['message'] = $send_ftp['message'];
									//update status terkirim
									$data_log = array(
										'tfslis_jenis' => '4',
										'tfslis_status' => '1',
										'tfslis_userupdate' => $userid,
										'trans_kunj_pasien_tkpas_id' => $id_kunj
									);
									$resutl_log = $ci->reg_penunjang_model->log_file_sharing($data_log);
									$result['backup'] = backup_local_file_lis('backup_order_lis', $file_name, $dir_local);
								} else {
									$result['status'] = false;
									$result['message'] = $send_ftp['message'];
								}
							} else {
								$result['status'] = false;
								$result['message'] = 'bermasalah saat insert log file';
							}
						} else {
							fclose($handle);
							$result['status'] = false;
							$result['message'] = 'bermasalah saat create file lokal';
						}
					} else {
						$result['status'] = false;
						$result['message'] = 'seting file sharing tidak ditemukan';
					}
				} else {
					$result['status'] = false;
					$result['message'] = 'tidak ada data tindakan';
				}
			} else {
				$result['status'] = false;
				$result['message'] = 'data kunjungan tidak ditemukan';
			}
		} else {
			$result['status'] = false;
			$result['message'] = 'identitas kunjungan kosong';
		}
		return $result;
	}

}


if (!function_exists('get_pengumuman')) {

	function get_pengumuman() {
		$ci = & get_instance();
		$ci->load->model('administrasi/info_system_model');
		$list = $ci->info_system_model->get_display_pengumuman();

		if ($list->num_rows() > 0) {

			foreach ($list->result() as $row) {
				echo '
				<div id="top_notif" class="alert ' . $row->tprs_warna . '" title="klik untuk menghilangkan notifikasi ini">
				<button type="button" class="close">&times;</button>';
				echo '<h5 id="judul_top_notif">' . $row->tprs_judul . '</h5>
					<p id="teks_top_notif">' . $row->tprs_isi . '
					</p>';
				echo '</div>';
			}
		}
	}

}

/* fungsi untuk mendapatkan data gambar/simbol untuk cetak etiket label tsc
 * diubah ke db dari fungsi sebelumnya get_tsc_data_from_json()
 * @author: nanda 
 */
if (!function_exists('get_tsc_data_from_db')) {

	function get_tsc_data_from_db($nama) {
		try {
			$ci = & get_instance();
			$ci->load->model('main_model');
			$tsc = $ci->main_model->get_by('set_tsc_image', "stsci_nama = '$nama'", true);
			$imagedata = array();
			if ($tsc) {
				$datastring = '';
				$imagedata['width'] = $tsc->stsci_width;
				$imagedata['tscwidth'] = $tsc->stsci_tscwidth;
				$imagedata['height'] = $tsc->stsci_height;
				$imagedata['datapixel'] = json_decode($tsc->stsci_datapixel->load());
				foreach ($imagedata['datapixel'] as $color) {
					$datastring .= chr($color);
				}
				unset($imagedata['datapixel']);
				$imagedata['datastring'] = $datastring;
				return $imagedata;
			}
		} catch (exception $e) {
			return false;
		}
		return false;
	}

}

/* fungsi untuk mendapatkan data gambar/simbol untuk cetak etiket label tsc
 * $filename harus exist di direktori assets/
 * @author: nanda 
 */
if (!function_exists('get_tsc_data_from_json')) {

	function get_tsc_data_from_json($filename) {
		try {
			$basedir = base_url('assets/img/symbols');
			$filename = rtrim($basedir, '/') . '/' . ltrim($filename);
			$tsc = json_decode(file_get_contents($filename));
			if ($tsc) {
				$datastring = '';
				$imagedata['width'] = $tsc->width;
				$imagedata['tscwidth'] = $tsc->tscwidth;
				$imagedata['height'] = $tsc->height;
				foreach ($tsc->datapixel as $color) {
					$datastring .= chr($color);
				}
				$imagedata['datastring'] = $datastring;
				return $imagedata;
			}
		} catch (exception $e) {
			return false;
		}
		return false;
	}

}

if (!function_exists('hitung_imt')) {

	/**
	 * menghitung nilai indeks massa tubuh (imt)
	 * @param  integer $bb berat badan dalam kg
	 * @param  integer $tb tinggi badan dalam cm
	 * @return decimal(2)  imt dalam kg/m²
	 * @author nanda widyatama <me@nandaabiz.com>
	 */
	function hitung_imt($bb, $tb) {
		$tb = $tb / 100;
		return round($bb / pow(($tb), 2), 2);
	}

}

if (!function_exists('get_klasifikasi_imt')) {

	/**
	 * digunakan untuk mendapatkan klasifikasi dari index massa tubuh sesuai http://en.wikipedia.org/wiki/body_mass_index
	 * @param  float  $imt  indeks massa tubuh
	 * @param  string $lang output language
	 * @return string       klasifikasi indeks massa tubuh
	 * @author nanda widyatama <me@nandaabiz.com>
	 */
	function get_klasifikasi_imt($imt, $lang = 'id') {
		$klasifikasi = array(
			array('batas' => 16, 'id' => 'sangat kurus', 'en' => 'severely underweight'),
			array('batas' => 18.5, 'id' => 'kurus', 'en' => 'underweight'),
			array('batas' => 25, 'id' => 'ideal', 'en' => 'normal'),
			array('batas' => 30, 'id' => 'gemuk', 'en' => 'overweight'),
			array('batas' => 35, 'id' => 'obesitas level i', 'en' => 'obese class i'),
			array('batas' => 40, 'id' => 'obesitas level ii', 'en' => 'obese class ii'),
			array('batas' => 200, 'id' => 'obesitas level iii', 'en' => 'obese class iii'),
		);
		$klas = $klasifikasi[0];
		foreach ($klasifikasi as $elem) {
			if ($imt < $elem['batas']) {
				$klas = $elem;
				break;
			}
		}
		return $klas[$lang];
	}

}

if (!function_exists('ref_jenis_dokter')) {

	function ref_jenis_dokter($mdui_jenis) {
		switch ($mdui_jenis) {
			case '1':
				$text = 'dokter spesialis';
				break;

			case '2':
				$text = 'dokter konsulen';
				break;

			default:
				$text = 'lain-lain';
				break;
		}

		return $text;
	}

}

if (!function_exists('get_modul_privileges')) {

	function get_modul_privileges($modul_id) {
		$ci = & get_instance();
		$privileges = $ci->session->userdata('privileges');
		$res = array(
			'add' => 0,
			'edit' => 0,
			'delete' => 0,
			'view' => 0
		);
		preg_match_all("/(\d)_" . $modul_id . "_([aedv]+)#/s", trim($privileges, '#') . '#', $set);
		if (!empty($set[0])) {
			$res = array(
				'add' => in_array('a', $set[2]) ? : 0,
				'edit' => in_array('e', $set[2]) ? : 0,
				'delete' => in_array('d', $set[2]) ? : 0,
				'view' => in_array('v', $set[2]) ? : 0
			);
		}
		return $res;
	}

}

if (!function_exists('pr')) {

	function pr($str, $die = true) {
		if ($str) {
			if (is_object($str) || is_array($str)) {
				echo "<pre>" . print_r($str, true) . "</pre>";
			} else {
				echo "<pre>$str</pre>";
			}
		}

		if ($die) {
			echo "---------------------------------------- die ----------------------------------------";
			die();
		}
	}

}

if (!function_exists('rupiah')) {

	function rupiah($num, $with_rp = true) {
		$rp = "";
		if ($with_rp) {
			$rp .= "rp ";
		}
		if ($num < 0) {
			$rp .= '(' . number_format(abs($num), 2, ',', '.') . ')';
		} else {
			$rp .= number_format($num, 2, ',', '.');
		}
		return $rp;
	}

}

if (!function_exists('hide_phone_number')) {
    function hide_phone_number($phone) {
        $times=strlen(trim(substr($phone,2,6)));
        $star='';
        for ($i=0; $i <$times ; $i++) {
            $star.='*';
        }
            
        $result=str_replace(substr($phone, 2,6), $star, $phone);
        return $result;
    }
}

if (!function_exists('get_konstanta_cetak')) {
	/*
	 * $nama_var -- berdasarkan nilai field skctk_nama_kons
	 * tabel: set_konstanta_cetak
	 */

	function get_konstanta_cetak($nama_var) {
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/pelayanan_penunjang_model');
		$const_val = $ci->pelayanan_penunjang_model->get_konstanta_cetak_by_nama_kons($nama_var);
		$arr = array();
		if ($const_val != null) {
			$arr = explode('|', $const_val);
			// $value returned in array form
			return $arr;
		} else {
			return $arr;
		}
	}

}

if (!function_exists('show_drop_down_all_unit_farmasi')) {

	//drop down untuk menampilkan dropdown semua gudang- ber-value - mst unit instalasi - ardhitya was here
	function show_drop_down_all_unit_farmasi() {
		$ci = & get_instance();
		$ci->load->model('farmasi/farmasi_model');
		$where = "sgbrgm_isaktif = 1";
		$data = $ci->farmasi_model->get_by('set_gudang_barang_medis', $where, false, array('sort_by' => array('sgbrgm_nama' => 'asc')));
		return $data;
	}

}


/**
 * @author esa dwi suryanta
 * @global logbook_iki
 * @internal load data user previleges
 * @since 11/11/2014
 * @return type
 */
if (!function_exists('privilages')) {

	function privilages($param = array()) {
		$ci = & get_instance();
		$ci->load->model('main/main_model');
		$data_result = $ci->main_model->privilages($param);
		return $data_result;
	}

}

/*
 * mengembalikan previllage (hak akses) modul berdasarkan group user
 * previlage database (bukan session)
 * @author arif budi
 * @since 19/08/2015
 * @return type
 */
if (!function_exists('privilages_db')) {

	function privilages_db($modul_id, $group_id) {
		$response = array(
			'view' => false,
			'add' => false,
			'edit' => false,
			'delete' => false,
			'cetak' => false,
			'validasi' => false,
			'batal_validasi' => false
		);
		$ci = & get_instance();
		$ci->load->model('administrasi/master_model');
		//server db privileges
		$privileges_db = $ci->master_model->get_group_priveleges($group_id);

		//variable privileges
		$privileges_view = strtolower($modul_id . '_v');
		$privileges_add = strtolower($modul_id . '_a');
		$privileges_edit = strtolower($modul_id . '_e');
		$privileges_delete = strtolower($modul_id . '_d');
		$privileges_cetak = strtolower($modul_id . '_p');
		$privileges_validasi = strtolower($modul_id . '_o');
		$privileges_batal_validasi = strtolower($modul_id . '_n');

		$privileges = explode('#', $privileges_db);
		foreach ($privileges as $key => $value) {
			$explode_privileges = explode('_', $privileges[$key]);
			if (!empty($explode_privileges[1]) && !empty($explode_privileges[2])) {
				//session view
				if (strtolower($explode_privileges[1] . '_' . $explode_privileges[2]) == $privileges_view) {
					$response['view'] = true;
				}
				//session add
				if (strtolower($explode_privileges[1] . '_' . $explode_privileges[2]) == $privileges_add) {
					$response['add'] = true;
				}
				//session edit
				if (strtolower($explode_privileges[1] . '_' . $explode_privileges[2]) == $privileges_edit) {
					$response['edit'] = true;
				}
				//session delete
				if (strtolower($explode_privileges[1] . '_' . $explode_privileges[2]) == $privileges_delete) {
					$response['delete'] = true;
				}
				//session cetak
				if (strtolower($explode_privileges[1] . '_' . $explode_privileges[2]) == $privileges_cetak) {
					$response['cetak'] = true;
				}
				//session validasi
				if (strtolower($explode_privileges[1] . '_' . $explode_privileges[2]) == $privileges_validasi) {
					$response['validasi'] = true;
				}
				//session batal validasi
				if (strtolower($explode_privileges[1] . '_' . $explode_privileges[2]) == $privileges_batal_validasi) {
					$response['batal_validasi'] = true;
				}

				//complete true (break)
				if (!in_array(false, $response) === true) {
					break;
				}
			}
		}
		return $response;
	}

}

if (!function_exists('grid_btn_antrian')) {

	function grid_btn_antrian($param = array(), $use_loket_name = false, $use_box_desc = true, $use_loket_desc = false) {

		$pieces = count($param['data']);
		
		if ($pieces % 3 == 0) {
			$param['column'] = 3;
			$param['span'] = 4;
		} else if ($pieces % 2 == 0) {
			$param['column'] = 2;
			$param['span'] = 6;
		} else {
			$param['column'] = 1;
			$param['span'] = 12;
		}

		$span = !empty($param['span']) ? 'span' . $param['span'] : 'span2';
		$margin_span = '';
		$button = '<div style="width:80%;margin:auto;">';
		$button .= '<div class="row-fluid">';
		$button .= $margin_span;

		$total = count($param['data']);
		$break = 1;
		foreach ($param['data'] as $key => $value) {
			if (!empty($value->kode_jenis) && $value->kode_jenis != '-') {
				$button .= '<div class="' . $span . ' center zoom">';
				$button .= '<div id="container_button">';
				$button .= '<div id="hole">';
				$button .= '<div id="button" class="next_counter ' . $value->kode_jenis . '" data-jenis="' . $value->kode_jenis . '" data-loket="' . $value->kode_loket . '">';
				if (strlen($value->kode_jenis) > 7) {
					$button .= '<div id="triangle"><span class="long-text">' . $value->kode_jenis . '</span>';
				} else {
					$button .= '<div id="triangle">' . $value->kode_jenis;
				}
				if (!empty($param['hand_icon']) && $param['hand_icon']) {
					$button .= '<div class="bend">';
					$button .= '</div>';
					$button .= '<img class="hand" src="' . base_url('assets/img') . '/one_finger_tap_black.png">';
				} else {
					$button .= '<div class="bend">';

					if ($use_loket_desc) {
						$text = $value->deskripsi;
					}else if ($use_loket_name) {
						$text = $value->nama_loket;
					} else {
						$text = 'loket ' . $value->kode_loket;
					}

					$length = strlen($text);
					$start = round((35 - ($length * 2)) / 2);
					$j = 35 + 1 - $start;
					for ($i = 0; $i < $length; $i++) {
						$j = $j - 2;
						$button .= '<span class="char' . $j . '">' . $text[$i] . '</span>';
					}

					$button .= '</div>';
				}
				$button .= '</div>';
				$button .= '</div>';
				$button .= '</div>';
				$button .= '</div>';
				if ($use_box_desc) {
					$button .= !empty($value->keterangan) ? '<div class="well info-box warning">'.$value->keterangan.'</div>' : '';
				}
				if (!empty($param['hand_icon']) && $param['hand_icon']) {
					if ($use_loket_desc) {
						$button .= '<br><h1>' . $value->deskripsi . '</h1>';
					} elseif ($use_loket_name) {
						$button .= '<br><h1>' . $value->nama_loket . '</h1>';
					} else {
						$button .= '<br><h1>loket ' . $value->kode_loket . '</h1>';
					}
				}
				$button .= '</div>';

				if (($break % $param['column'] == 0)) {
					$button .= '</div>';
					$button .= '<div class="row-fluid">';
				}
				$break++;
			}
		}
		$button .= '</div>';
		$button .= '</div>';

		return $button;
	}

}

if (!function_exists('grid_btn_antrian_v1')) {

	function grid_btn_antrian_v1($param = array()) {
		$span = !empty($param['span']) ? 'span' . $param['span'] : 'span2';

		$jumlah = 0;
		foreach ($param['data'] as $key => $value) {
			if (!empty($value->kode_jenis) && $value->kode_jenis != '-') {
				$jumlah++;
			};
		}

		$sisa = 0;
		if ($jumlah > 0 && 12 % $jumlah == 0) { //column genap
			$column = round(12 / $jumlah);
			$sisa = 6 - $jumlah; //6 column with span2
		}

		//hitung span kanan kiri
		$span_sisa = 'span' . $sisa;

		$button = '<div class="row-fluid">';
		$button .= '<div class="' . $span_sisa . '"></div>';

		$total = count($param['data']);
		$break = 1;
		foreach ($param['data'] as $key => $value) {
			if (!empty($value->kode_jenis) && $value->kode_jenis != '-') {
				$button .= '<div class="' . $span . ' center zoom">';
				$button .= '<span id="last_' . $value->kode_loket . '" class="last_counter">&nbsp;</span>';
				$button .= '<div id="container_button">';
				$button .= '<div id="hole">';
				$button .= '<div id="button" class="next_counter" data-jenis="' . $value->kode_jenis . '" data-loket="' . $value->kode_loket . '">';
				$button .= '<div id="triangle">' . $value->kode_loket;
				$button .= '<div class="bend">';

				$text = $value->kode_jenis;
				$length = strlen($text);
				$start = round((35 - ($length * 2)) / 2);
				$j = 35 + 1 - $start;
				for ($i = 0; $i < $length; $i++) {
					$j = $j - 2;
					$button .= '<span class="char' . $j . '">' . $text[$i] . '</span>';
				}

				$button .= '</div>';
				$button .= '</div>';
				$button .= '</div>';
				$button .= '</div>';
				$button .= '</div>';
				$button .= '</div>';

				if (($break % $param['column'] == 0)) {
					$button .= '<div class="' . $span_sisa . '"></div>';
					$button .= '</div>';
					$button .= '<div class="row-fluid">';
					$button .= '<div class="' . $span_sisa . '"></div>';
				}
				$break++;
			}
		}
		$button .= '</div>';
		return $button;
	}

}

if (!function_exists('grid_btn_antrian_rectangle')) {

	function grid_btn_antrian_rectangle($param = array()) {
		$span = !empty($param['span']) ? 'span' . $param['span'] : 'span2';

		$button = '<div class="row-fluid">';
		$button .= '<div class="span1"></div>';

		$urutan = 1;
		foreach ($param['data'] as $key => $value) {
			$color = (!empty($value->status_dokter) && $value->status_dokter == 1) ? 'blue' : 'red';
			$button .= '<div class="' . $span . ' center zoom">';
			$button .= '<div class="border-button">';

			$button .= '<a href="#" class="button ' . $color . ' next_counter" data-name="' . $value->nama_dokter . '" data-code="' . $value->kode_panggil . '" data-kode-dokter="' . $value->kode_dokter . '"><span class="big">' . $value->kode_panggil . '</span><span id="last_' . $value->kode_dokter . '" class="last_counter">&nbsp;</span><br>' . $value->nama_dokter . '</a>  ';

			$button .= '</div>';
			$button .= '</div>';

			if (($urutan % $param['column'] == 0)) {
				$button .= '<div class="span1"></div>';
				$button .= '</div>';
				$button .= '<div class="clear"></div>';
				$button .= '<div class="row-fluid">';
				$button .= '<div class="span1"></div>';
			}
			$urutan++;
		}
		$button .= '</div>';
		return $button;
	}

}

if (!function_exists('grid_btn_antrian_rectangle_v2')) {

	function grid_btn_antrian_rectangle_v2($param = array()) {
		$span = !empty($param['span']) ? 'span' . $param['span'] : 'span2';

		$jumlah = 0;
		foreach ($param['data'] as $key => $value) {
			if (!empty($value->kode_jenis) && $value->kode_jenis != '-') {
				$jumlah++;
			};
		}

		$sisa = 0;
		if ($jumlah > 0 && 12 % $jumlah == 0) { //column genap
			$column = round(12 / $jumlah);
			$sisa = 6 - $jumlah; //6 column with span2
		}

		//hitung span kanan kiri
		$span_sisa = 'span' . $sisa;

		$button = '<div class="row-fluid">';

		$button .= '<div class="' . $span_sisa . '"></div>';
		$urutan = 1;
		foreach ($param['data'] as $key => $value) {
			if (!empty($value->kode_jenis) && $value->kode_jenis != '-') {
				$color = (!empty($value->kode_jenis) && $value->kode_jenis != '-') ? 'blue' : 'red';
				$button .= '<div class="' . $span . ' center zoom">';
				$button .= '<div class="border-button">';

				$button .= '<a href="#" class="button ' . $color . ' next_counter" data-jenis="' . $value->kode_jenis . '" data-loket="' . $value->kode_loket . '"><span class="big">loket ' . $value->kode_loket . '</span><br>' . $value->kode_jenis . '</a>  ';

				$button .= '</div>';
				$button .= '</div>';

				if (($urutan % $jumlah == 0)) {
					$button .= '<div class="' . $span_sisa . '"></div>';
					$button .= '</div>';
					$button .= '<div class="clear"></div>';
					$button .= '<div class="row-fluid">';
					$button .= '<div class="' . $span_sisa . '"></div>';
				}
				$urutan++;
			}
		}
		$button .= '</div>';
		return $button;
	}

}


if (!function_exists('get_options_tahun_fixed')) {

	function get_options_tahun_fixed($curyear = null) {
		if (!$curyear) {
			$curyear = date('y');
		}
		$startyear = START_YEAR;
		$endyear = date('y');
		for ($i = $startyear; $i <= $endyear; $i++) {
			$selected = $curyear == $i ? ' selected' : '';
			echo '<option value="' . $i . '"' . $selected . '>' . $i . '</option>';
		}
	}

}

if (!function_exists('number_to_alfabet')) {

	function number_to_alfabet($number) {
		$alfabet = array(1 => 'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z');
		/*
		 * output :
		 * 1 -> a
		 * 26 -> z
		 * 27 -> aa
		 * 52 -> az
		 * 53 -> ba
		 * 
		 * analisa :
		 * $number
		 * huruf terakhir($n) -> $number mode 26 / 0 = 26 -> $hasil_mod
		 * huruf ($n-1) -> ($number-$hasil_mod) / 26,  -> bulatkan keatas
		 */
		$number = intval($number);
		if ($number > 0) {
			if ($number > 26) {
				$mod_number = $number % 26;
				if ($mod_number == 0) {
					$mod_number = 26;
				}
				$number = ceil(($number - $mod_number) / 26);
				return number_to_alfabet($number) . '' . $alfabet[$mod_number];
			} else {
				return $alfabet[$number];
			}
		}
	}

}


if (!function_exists('pop_up_notification')) {

	function pop_up_notification() {
		$ci = & get_instance();
		$ci->load->model('master/mst_notifikasi_model');

		$modulename = $ci->uri->segment(1);
		$uri_string = "/" . $ci->uri->uri_string();

		$query = $ci->db->query("select mm_modulid as modulid from mst_modul where trim(mm_action)  = '$uri_string'");


		if ($query->num_rows() > 0) {
			$result = $query->row();
			$module_id = $result->modulid;
			$group_id = $ci->session->userdata('usergroupid');

			$params['module_id'] = $ci->session->userdata('usergroupid');
			$params['module_id'] = $module_id;
			$params['group_id'] = $group_id;

			$data = $ci->mst_notifikasi_model->get_data_notifikasi($params);

			if ($data->num_rows() > 0) {
				$result = $data->row();
				$params = json_encode($result);

				$expired = ((int) $result->expired > 0) ? (int) $result->expired : 10;
				$time_expired = (1000 * 60 * $expired);

				$varname = array();
				if (!empty($result->var_name)) {
					if (strpos($result->var_name, ',')) {
						$explode = explode(',', $result->var_name);
						foreach ($explode as $exp) {
							if (strpos($exp, '|')) {
								list($name, $type) = explode('|', $exp);
								$varname[] = array('type' => $type, 'name' => $name);
							}
						}
					} else {
						list($name, $type) = explode('|', $result->var_name);
						$varname[] = array('type' => $type, 'name' => $name);
					}
				}

				$var = json_encode($varname);
				$data = array('group_id' => $group_id, 'module_id' => $module_id, 'params' => $params, 'expired' => $time_expired, 'varname' => $var);
				$ci->load->view('master/view_global_notifikasi', $data);
			}
		}
	}

}

if (!function_exists('pop_up_all_notification')) {
	function pop_up_all_notification(){
		$ci = & get_instance();
		$ci->load->model('master/mst_notifikasi_model');

		$db_query = $ci->mst_notifikasi_model->get_data_notifikasi( array("all_unit" => 1) );
		if($db_query->num_rows() > 0 && $ci->session->userdata('isadmin') == 1){
			$ci->load->view('master/view_all_notifikasi');
		}
	}
}


if (!function_exists('pop_up_sisrute')) {
	function pop_up_sisrute(){
		$ci = & get_instance();
		$user_id = $ci->session->userdata('userid');
		$privileges = privilages(array('modul_id' => '695'));
		if($ci->session->userdata('isadmin') != 1 && !empty($user_id) && $privileges['view'] == true){
			$ci->load->view('master/view_notif_sisruti');
		}
	}
}

// n_n notifikasi ke admisi untuk verifikasi data pasien yg rujuk ke irna
// 11/07/2022

if (!function_exists('popup_pasien_rujuk_irna_belum_verifikasi')) {
	function popup_pasien_rujuk_irna_belum_verifikasi(){
		$ci = & get_instance();
		$user_id = $ci->session->userdata('userid');
		$privileges = privilages(array('modul_id' => '681'));
		if(!empty($user_id) && $privileges['view'] == true){
			$ci->load->view('master/view_notif_pasien_rujuk_irna_belum_verif');
		}
	}
}


/**
 * var description (mulia)
 * $option_additional = array(array('opt_value'=>'opt_text'), array('opt_value'=>'opt_text'));
 * @var array
 **/
if (!function_exists('show_dropdown_satker_tree')) {

	function show_dropdown_satker_tree($attributes = 'name="satker" id="satker"', $option_additional = array(), $option_additional_pos = 'before', $empty_first_option = false) {
		$ci = & get_instance();
		$ci->load->model('administrasi/instalasi_model');
		$list_ins = $ci->instalasi_model->get_all_satker_tree();

		echo '<select ' . $attributes . '>';
		if($empty_first_option){
			echo '<option value=""> --pilih satker -- </option>';
		}

		if($option_additional_pos == 'before'){
			foreach ($option_additional as $key => $value) {
				$opt_value = array_keys($value);
				echo '<option value="' . $opt_value[0] . '">' . $value[$opt_value[0]] . '</option>';
			}
		}
		if (!empty($list_ins)) {
			foreach ($list_ins as $row) {
				echo '<option value="' . $row['msu_kode'] . '">' . $row['msu_nama'] . '</option>';
			}
		}
		if($option_additional_pos != 'before'){
			foreach ($option_additional as $key => $value) {
				$opt_value = array_keys($value);
				echo '<option value="' . $opt_value . '">' . $value[$opt_value] . '</option>';
			}
		}

		echo '</select>';
	}

}

if (!function_exists('get_mst_bidang_pelatihan_tree_helper')) {

	function get_mst_bidang_pelatihan_tree_helper() {
		$ci = & get_instance();
		$ci->load->model('sdm/trans_penugasan_pegawai_model');
		$list_mbidpel = $ci->trans_penugasan_pegawai_model->get_mst_bidang_pelatihan_tree();

		return $list_mbidpel;
	}

}



if (!function_exists('number_to_roman')) {

	/**
	 * convert number to roman
	 * by nanda widyatama
	 * @param  {integer/string}   $num   number
	 * @return {string}                 roman number
	 */
	function number_to_roman($num) {
		if (is_numeric( $num ) && floor( $num ) != $num) {
			return $num; // if any decimal
		}
		$num = (int) $num;
		if ($num < 1 || $num >= 4000) {
			return $num;
		}

		$result = '';
		$ref = array('m', 'cm', 'd', 'cd', 'c', 'xc', 'l', 'xl', 'x', 'ix', 'v', 'iv', 'i');
		$xis = array(1000, 900, 500, 400, 100, 90, 50, 40, 10, 9, 5, 4, 1);

		for ($i = 0; $i < sizeof($ref); $i++) {
			while ($num >= $xis[$i]) {
				$result .= $ref[$i];
				$num -= $xis[$i];
			}
		}
		return $result;
	}

}

if (!function_exists('data_info_rs')) {

	function data_info_rs() {
		$ci = & get_instance();
		$ci->load->model('pelayanan_penunjang/reg_penunjang_model');
		return $ci->reg_penunjang_model->data_info_rs();
	}

}

if (!function_exists('get_user_satker')) {

	function get_user_satker() {
		$ci = & get_instance();
		$satkers = array();
		//#[unit_satker_group] => 0502#050201#050202
		//#[unit_satker_user] => 0502#050201#050202

		$satker_group = array();
		if ($ci->session->userdata('unit_satker_group')) {
			$satker_group = explode("#", $ci->session->userdata('unit_satker_group'));
			foreach ($satker_group as $group) {
				if ($group) {
					array_push($satkers, $group);
				}
			}
		}

		$satker_user = array();
		if ($ci->session->userdata('unit_satker_user')) {
			$satker_user = explode("#", $ci->session->userdata('unit_satker_user'));
			foreach ($satker_user as $user) {
				if ($user) {
					array_push($satkers, $user);
				}
			}
		}

		return $satkers;
	}

}

if (!function_exists('css_table_prepend')) {

	function css_table_prepend() {
		$css = "#table-prepend{margin-top:8px;width:100%;border-collapse:separate;border-spacing:1px}#table-prepend td.td-title{width:35%;padding:5px 10px;background:#eee;border:1px solid #ccc;margin-bottom:5px;border-top-left-radius:3px;border-bottom-left-radius:3px;-moz-border-top-left-radius:3px;-moz-border-bottom-left-radius:3px;-webkit-border-top-left-radius:3px;-webkit-border-bottom-left-radius:3px;text-align:right}#table-prepend td.td-content{width:65%}#table-prepend td.td-content input[type=password],#table-prepend td.td-content input[type=number],#table-prepend td.td-content input[type=text],#table-prepend td.td-content input[type=number],#table-prepend td.td-content select,#table-prepend td.td-content textarea{border-radius:0!important;-moz-border-radius:0!important;-webkit-border-radius:0!important;min-width:200px;width:98%;height:26px;text-align:left;border:1px solid #aaa;background-color:#fff;background-image:-webkit-gradient(linear,left bottom,left top,color-stop(0,#eee),color-stop(.5,#fff));background-image:-webkit-linear-gradient(center bottom,#eee 0,#fff 50%);background-image:-moz-linear-gradient(center bottom,#eee 0,#fff 50%);background-image:-o-linear-gradient(bottom,#eee 0,#fff 50%);background-image:-ms-linear-gradient(top,#fff 0,#eee 50%);filter:progid: dx_image_transform.microsoft.gradient(start_colorstr='#ffffff', end_colorstr='#eeeeee', gradient_type=0);background-image:linear-gradient(top,#fff 0,#eee 50%)}#table-prepend td.td-content input[type=password],#table-prepend td.td-content input[type=text]{height:17px;width:98% !important;}#table-prepend .input-datepicker{width:0!important;min-width:82px!important}#table-prepend td.td-content .select2-container .select2-choice{border-radius:0!important;-moz-border-radius:0!important;-webkit-border-radius:0!important width:98%!important}#table-prepend .input-select2, .inputselect2{width:99.6% !important;}#table-prepend .mandatory{color:red;content:'*';font-weight:700;padding-left:2px}.modal-no-rounded{border-radius:0!important;-moz-border-radius:0!important;-webkit-border-radius:0!important}.btn-group>.btn:first-child,.btn-group>.btn:last-child{margin-left:0;border-radius:0!important}.btn{font-size:11px!important;border-radius:0!important;-moz-border-radius:0!important;-webkit-border-radius:0!important;margin-right:2px}.badge,.label{border-radius:0!important;-moz-border-radius:0!important;-webkit-border-radius:0!important;padding:2px 8px;text-transform:uppercase}[class*=\"icon-\"],[class^=icon-]{margin-top:0!important}#table-prepend .btn-danger,#table-prepend .btn-info, #table-prepend .btn-primary,#table-prepend .btn-success,#table-prepend .btn-warning{background-image:none!important}#table-prepend .input-append, #table-prepend .input-prepend{margin-bottom:0px !important}#table-prepend .add-on, #table-prepend .add-on{ border:1px solid #aaaaaa !important;padding:7px 5px !important;margin-top:0px !important}";
		return $css;
	}

}

if (!function_exists('init_bootstrap_table')) {

	function init_bootstrap_table($version = 1) {
		$html = "";
		if ($version == 1) {
			$html .= '<link rel="stylesheet" type="text/css" href="' . base_url() . 'assets/js/loading/jquery.loading.min.css">';
			$html .= '<link rel="stylesheet" type="text/css" href="' . base_url() . 'assets/js/bootstrap-table/bootstrap-table.css">';
			$html .= '<script type="text/javascript" src="' . base_url() . 'assets/js/bootstrap-table/bootstrap-table.js"></script>';
			$html .= '<script type="text/javascript" src="' . base_url() . 'assets/js/bootstrap-table/bootstrap-table-en-us.js"></script>';
			$html .= '<script type="text/javascript" src="' . base_url() . 'assets/js/loading/jquery.loading.min.js"></script>';
		} else {
			$html .= '<link rel="stylesheet" type="text/css" href="' . base_url('assets/js/bootstrap-table2/bootstrap-table.css') . '">';
			$html .= '<script type="text/javascript" src="' . base_url('assets/js/bootstrap-table2/bootstrap-table.js') . '"></script>';
			$html .= '<script type="text/javascript" src="' . base_url('assets/js/bootstrap-table2/locale/bootstrap-table-id-id.js') . '"></script>';
		}
		return $html;
	}

}

if (!function_exists('load_js')) {

	function load_js($location) {
		$output = "";
		if (is_array($location)) {
			foreach ((array) $location as $file) {
				$output .="<script type=\"text/javascript\" src=\"" . base_url() . $file . "\"></script>\n";
			}
		} else {
			$output .="<script type=\"text/javascript\" src=\"" . base_url() . $location . "\"></script>\n";
		}
		return $output;
	}

}

if (!function_exists('load_css')) {

	function load_css($location) {
		$output = "";
		if (is_array($location)) {
			foreach ((array) $location as $file) {
				$output .="<link rel=\"stylesheet\" type=\"text/css\" href=\"" . base_url() . $file . "\">\n";
			}
		} else {
			$output .="<link rel=\"stylesheet\" type=\"text/css\" href=\"" . base_url() . $location . "\">\n";
		}
		return $output;
	}

}

if (!function_exists('get_nearest_bussiness_day')) {

	function get_nearest_bussiness_day($count = 1) {
		$today = date('y-m-d');
		// $today = date('y-m-d',strtotime("+1 days"));

		$date[0] = date('d-m-y');
		for ($i = 1; $i < $count; $i++) {
			$date[$i] = date('d-m-y', strtotime($today . ' +' . ($i) . ' weekday'));
		}
		return $date;
	}

}

if (!function_exists('send_sms')) {

	function send_sms($no_tujuan, $pesan, $tgl_kirim = "") {
		if (IS_SMS_GATEWAY === '0') {
			return true;
		} else if ($no_tujuan && $pesan) {
			$ci = & get_instance();
			$query_settings = $ci->db->query("select ssg.ssmsgw_ip,ssg.ssmsgw_dbname,ssg.ssmsgw_username,ssg.ssmsgw_pass from set_sms_gateway ssg where ssmsgw_isaktif = '1' and ssmsgw_dbname = 'unlimited' order by ssg.ssmsgw_id asc");
			if ($query_settings->num_rows() > 0) {
				$settings = $query_settings->row();
				$db_sms['hostname'] = $settings->ssmsgw_ip;
				$db_sms['username'] = $settings->ssmsgw_username;
				$db_sms['password'] = $settings->ssmsgw_pass;
				$db_sms['database'] = $settings->ssmsgw_dbname;
				$db_sms['dbdriver'] = 'mysql';
				$db_sms['dbprefix'] = '';
				$db_sms['pconnect'] = true;
				$db_sms['db_debug'] = true;
				$db_sms['cache_on'] = false;
				$db_sms['cachedir'] = '';
				$db_sms['char_set'] = 'utf8';
				$db_sms['dbcollat'] = 'utf8_general_ci';
				$db_sms['swap_pre'] = '';
				$db_sms['autoinit'] = true;
				$db_sms['stricton'] = false;
				$db = $ci->load->database($db_sms, true);

				$status = true;
				$jml_pesan = ceil(strlen($pesan) / 153);
				if ($jml_pesan > 1) {
					$arr_pesan = str_split($pesan, 153);
					$i = 0;
					while ($i < count($arr_pesan) && $status == true) {
						$udh = '050003a7' . sprintf("%02s", $jml_pesan) . sprintf("%02s", ($i + 1));
						if ($i == 0) {
							if ($tgl_kirim) {
								$db->set('sending_date_time', $tgl_kirim);
							}
							$db->set('destination_number', $no_tujuan);
							$db->set('udh', $udh);
							$db->set('text_decoded', $arr_pesan[$i]);
							$db->set('multi_part', 'true');
							$db->insert('outbox');
							if ($db->affected_rows() < 1) {
								$status = false;
								$message = 'request multi gagal';
							} else {
								$id_trans_sms = $db->insert_id();
							}
						} else {
							$db->set('udh', $udh);
							$db->set('text_decoded', $arr_pesan[$i]);
							$db->set('id', $id_trans_sms);
							$db->set('sequence_position', ($i + 1));
							$db->insert('outbox_multipart');
							if ($db->affected_rows() < 1) {
								$status = false;
								$message = 'request multi gagal';
							}
						}

						$i++;
					}

					if ($db->trans_status() === false || $status === false) {
						$db->trans_rollback();
						$status = false;
						$message = 'request multi gagal';
					} else {
						$db->trans_commit();
						$status = true;
						$message = 'request multi terkirim';
					}
				} else {
					$db->set("destination_number", $no_tujuan, true);
					$db->set("text_decoded", $pesan, true);
					$db->insert("outbox");
					if ($db->affected_rows() > 0) {
						$status = true;
						$message = 'request terkirim';
					} else {
						$status = false;
						$message = 'request gagal';
					}
				}
			} else {
				$status = false;
				$message = 'tidak ada server sms';
			}
		} else {
			$status = false;
			$message = "nomor tujuan dan pesan harus diisi";
		}
		$response = array("status" => $status, "text" => $message);
		return $response;
	}

}

if (!function_exists('get_registrasi_date')) {

	function get_registrasi_date($noreg, $oracleformat = 'dd-mm-yyyy') {
		$ci = & get_instance();
		$ret = '';

		$ci->db->select("to_char(tkpas_tgl_reg,'" . $oracleformat . "') as tgl_reg", false);
		$ci->db->where('tkpas_noreg', $noreg);
		$ci->db->where('tkpas_isbatal', '0');
		$res = $ci->db->get('trans_kunj_pasien')->row();
		if (!empty($res->tgl_reg)) {
			$ret = $res->tgl_reg;
		}
		return $ret;
	}

}


if (!function_exists('get_person_name')) {
	/*
	 * mengambil nama orang dengan batasan maksimal karekter
	 * exp :
	 * nama = 'siti yumrotun by.'
	 * max_length = 10
	 * return 'siti y'
	 */

	function get_person_name($max_length, $nama, $gelar_depan = '', $gelar_belakang = '') {
		$str_nama = preg_replace('/\s+/', ' ', $nama);
		$arr_nama = explode(' ', $str_nama);

		$panjang_karakter = $max_length;
		if (!empty($gelar_depan)) {
			$panjang_karakter = $panjang_karakter - (strlen($gelar_depan));
		}
		if (!empty($gelar_belakang)) {
			$panjang_karakter = $panjang_karakter - (strlen($gelar_belakang));
		}
		$get_nama = '';

		$i = 0;
		$panjang_terambil = 0;
		$status_selesei = false;
		while ($i < count($arr_nama) && $status_selesei == false) {
			if ($i == 0) {
				$get_nama .= $arr_nama[$i];
				$panjang_terambil = strlen($get_nama);
			} else {
				$panjang_terambil = strlen($get_nama);
				if ((strlen($get_nama) + strlen($arr_nama[$i]) + 1) <= $panjang_karakter) {
					$get_nama .= ' ' . $arr_nama[$i];
				} else {
					if ((strlen($get_nama) + 2) <= $panjang_karakter) {
						$get_nama .= ' ' . substr($arr_nama[$i], 0, 1);
					}
					$status_selesei = true;
				}
			}
			$i++;
		}
		if (!empty($gelar_depan)) {
			$get_nama = $gelar_depan . ' ' . $get_nama;
		}
		if (!empty($gelar_belakang)) {
			$get_nama = $get_nama . ' ' . $gelar_belakang;
		}
		return $get_nama;
	}

}

if (!function_exists('get_setting_file_sharing_server')) {

	/*
	 * tabel: set_file_sharing_server
	 * 
	 * columns:
	 * sfsserv_kode
	 * sfsserv_nama_fungsi
	 * sfsserv_lokasi_server
	 * sfsserv_lokasi_lokal
	 * sfsserv_username
	 * sfsserv_password
	 * sfsserv_isaktif
	 * sfsserv_lastupdate
	 * sfsserv_userupdate
	 * sfsserv_folder
	 * sfsserv_port
	 * mst_vendor_app_mva_kode
	 * sfsserv_kode
	 * 
	 * return array
	 */

	function get_setting_file_sharing_server($key_name, $type_key = 'nama_var') {
		$ci = & get_instance();
		$ci->load->model('administrasi/application_model');
		if($type_key == 'kode_var'){
			$data = $ci->application_model->db_get_setting_file_sharing_server_by_code($key_name);
		}else{
			$data = $ci->application_model->db_get_setting_file_sharing_server($key_name);
		}

		return $data; // array
	}

}

if (!function_exists('generate_kode_unix')) {

	/*
	 * return string code
	 */

	function generate_kode_unix($panjang = 1) {
		$characters = 'abcdefghijklmnopqrstuvwxyz0123456789';
		$string = '';
		$max = strlen($characters) - 1;
		for ($i = 0; $i < $panjang; $i++) {
			$string .= $characters[mt_rand(0, $max)];
		}
		return $string;
	}

}

if (!function_exists('get_content_file_server')) {
	/*
	 * $file_setting = setting name file sharing
	 * $full_path_file = full path file on server file
	 * $header = {
	 * 		html:return header {content-type: image/png}
	 * 		base64:return string base64
	 * }
	 * $type_setting = 'nama_var', 'kode_var'
	 */

	function get_content_file_server($file_setting, $full_path_file, $header = 'content-type: image/png', $type_setting = 'nama_var') {
		$setting = get_setting_file_sharing_server($file_setting, $type_setting);
			if (!empty($setting)) {
				$ip = $setting['sfsserv_lokasi_server'];
				$user = $setting['sfsserv_username'];
				$pass = $setting['sfsserv_password'];
				$port = $setting['sfsserv_port'];
				$dir_ftp = $setting['sfsserv_folder'];
				$url = 'ftp://';
				if(!empty($user) && !empty($pass)){
					$url .= $user.':'.$pass.'@';
				}
				if(!empty($ip)){
					$url .= $ip;
				}
				if(!empty($port)){
					$url .= ':'.$port;
				}
				$remote_file = '';
				if(!empty($dir_ftp)){
					$remote_file .= $dir_ftp.'/';
				}
				$url .= '/'.$remote_file;
				$remote_file .= $full_path_file;			
				//$local_file = FCPATH.'assets/tmp/'.$full_path_file;

				$conn_id = ftp_connect($ip);

				// login with username and password
				$login_result = ftp_login($conn_id, $user, $pass);
				ftp_pasv($conn_id, true);
				// try to download $server_file and save to $local_file
				
				ob_start();
				$ftp = ftp_get($conn_id, 'php://output', $remote_file, FTP_BINARY);
				if ($ftp) {
					$img = ob_get_contents();
				}
				else {
					echo "there was a problem getting ftp file";
					//exit();
				}
				ob_end_clean();
				
				// close the connection
				ftp_close($conn_id);
				
				if($header == 'base64'){
					$code64 = base64_encode($img);
					return $code64;
				}
				else if($header == 'raw_image'){
					return $img;
				}
				else{
					header($header);
					echo $img;
				}
			}else{
				if($header == 'base64'){
					return null;
				}else{
					echo '';
				}
			}
	}
}

if( !function_exists('get_file_server') )
{
	function get_file_server( $setting_name, $path_file )
	{
		$image_ext = array("jpg","png","gif","jpeg");
		$extension = end(explode(".", $path_file));

		if( in_array($extension, $image_ext) )
		{
			get_content_file_server( $setting_name, $path_file, $header = 'content-type: image/png' );
		}
		else
		{
			$setting 	= get_setting_file_sharing_server($setting_name);
			$ip 		= $setting['sfsserv_lokasi_server'];
			$user 		= $setting['sfsserv_username'];
			$pass 		= $setting['sfsserv_password'];
			$port 		= $setting['sfsserv_port'];
			$dir_ftp 	= $setting['sfsserv_folder'];
			$url 		= 'ftp://';

			if(!empty($user) && !empty($pass)){
				$url .= $user.':'.$pass.'@';
			}
			if(!empty($ip)){
				$url .= $ip;
			}
			if(!empty($port)){
				$url .= ':'.$port;
			}
			if(!empty($dir_ftp)){
				$url .= '/'.$dir_ftp;
			}
			$url .= '/'.$path_file;
			try{
				$file = file_get_contents($url);
				echo $file;
			}catch(exception $e){
				echo "file not found";
			}
		}
	}
}

if( !function_exists('ftp_delete_file_server') ){
	function ftp_delete_file_server( $setting_name, $file_to_delete )
	{
		$setting 	= get_setting_file_sharing_server($setting_name);
		$ip 		= $setting['sfsserv_lokasi_server'];
		$user 		= $setting['sfsserv_username'];
		$pass 		= $setting['sfsserv_password'];
		$port 		= $setting['sfsserv_port'];
		$dir_ftp 	= $setting['sfsserv_folder'];

		$connection = @ftp_connect($ip, $port);
		if( !$connection ){return array("status" => 0, "msg" => "not connected to ftp");}

		$login = @ftp_login($connection, $user, $pass);
		if( !$login ){return array("status" => 0, "msg" => "failed login to ftp");}

		$full_path_file = $dir_ftp . "/" . $file_to_delete;
		if (@ftp_delete($connection, $full_path_file)) {
			return array("status" => 1, "msg" => "success delete file");
		}else{
			return array("status" => 0, "msg" => "failled delete file");
		}
	}
}


if( !function_exists('pegawai_has_telegram') ){
	function pegawai_has_telegram($mpg_kode, $account_type ='pegawai'){
		// $this->load->library('rest');
		$url= WS_TELEGRAM."api/info/check_account";
		requests::register_autoloader();
		$headers    = array(
			'accept' => 'application/json',
			'http_user' => '' ,
			'http_pass' => ''
		);

		$post_data = array(
			'system_sender'=> 'simetriss',
			'account_type'=> $account_type,
			'account_code'=> $mpg_kode
		);

		$request = requests::post($url,$headers,$post_data);
		$result =json_decode($request->body,1);

		if(sizeof($result['data'])>0){
			$available = 1;
		}else{
			$available = 0;
		}

		return $available;
	}
}

if( !function_exists('send_telegram') ){
	/**
	 * 
	 * mpg_kode = kode pegawi, atau kode residen, atau kode maping unit
	 * account_type = pegawai, residen, unit
	 * 
	 * */
	function send_telegram($mpg_kode, $msg, $account_type ='pegawai', $params = array()){
		$ci = & get_instance();
		$ci->load->library('rest');
		$post_data = array(
			'parse_mode' => 'none', //mode text {markdown, html} (optional) default 'none'
			'disable_web_page_preview' => 0,
			'system_sender' => 'simetriss',
			'req_lang' => 'id'
		);

		$post_data['account_code'] = $mpg_kode;
		$post_data['account_type'] = $account_type;
		$post_data['text'] = $msg;
		if (!empty($params['parse_mode']) && in_array($params['parse_mode'], array('none','markdown','html'))) {
			$post_data['parse_mode'] = $params['parse_mode'];
		}
		if (!empty($params['system_sender'])) {
			$post_data['system_sender'] = $params['system_sender'];
		}
		if (!empty($params['disable_web_page_preview'])) {
			$post_data['disable_web_page_preview'] = $params['disable_web_page_preview'];
		}
		if (!empty($params['req_lang']) && in_array($params['req_lang'], array('id','en'))) {
			$post_data['req_lang'] = $params['req_lang'];
		}
		
		$check_account = pegawai_has_telegram($mpg_kode, $account_type);
		if ($check_account) {
			$url= WS_TELEGRAM."api/push/message";
			requests::register_autoloader();
			$headers    = array(
				'accept' => 'application/json',
				'http_user' => '' ,
				'http_pass' => ''
			);

			$request = requests::post($url,$headers,$post_data);
			$result =json_decode($request->body,1);

			// if($request->success == 1 && $result['status']=='success'){
			// 	$this->verifikasi_user_model->save_kode_verifikasi($userdata,$kode_verifikasi,json_encode($this->session->all_userdata()));
			// 	$result_sending = 1;
			// }

			return $result;
		} else {
			return array(
				'status' => 0, 
				'data' => $post_data,
				'msg' => 'pegawai tidak terdaftar di telegram'
			);
		}
	}
}

if( !function_exists('get_data_dokter') ){
	function get_data_dokter( $selected ){
		$ci =& get_instance();
		$query = $ci->db->query("select 
			distinct 
			mpg.mpg_kode as kode_dokter,
			trim(mpg.mpg_gelar_depan||' '||initcap(mpg.mpg_nama)||' '||mpg.mpg_gelar_belakang) as nama_dokter,
			mpg.mpg_nama
		from mst_pegawai mpg
		left join map_formasi_dkt mfd on mfd.mst_pegawai_mpg_kode = mpg.mpg_kode
		left join ref_formasi_tindakan rft on rft.rftind_kode = mfd.ref_formasi_tind_rftind_kode
		where rft.rftind_kode in ('01','02') and nvl(mpg.mpg_isaktif,0) = 1 order by mpg.mpg_nama asc");

		$html_options = '<option value="">...</option>';
		foreach($query->result() as $row){
			$html_options .= '<option value="' .$row->kode_dokter. '">' .$row->nama_dokter. '</option>';
		}
		return $html_options;
	}
}


if (!function_exists('show_dropdown_instalasi_by_params')) {

	function show_dropdown_instalasi_by_params($attribute = 'name="instalasi" id="instalasi"', $params = array()) {
				
			
		$ci = & get_instance();
		$ci->load->model('administrasi/instalasi_model');
		$list_ins = $ci->instalasi_model->get_all($params);

		$tree = build_tree($list_ins);

		echo '<select ' . $attribute . '>';
				
				// set first option
				if(!empty($params['empty_first_option'])) {
					$default_value = '0';
					$default_name = '-- all --';
					
					echo '<option value="' . $default_value . '">' . $default_name . '</option>';
				}
		print_tree($tree);
		echo '</select>';
	}

}

if( !function_exists('generate_letters') )
{
	function generate_letters( $last = "aaa", $start = "a", $index = 1 ){
		$letters = array();

		$i = $index;
		while ($start !== $last) {
			$letters[$i] = $start++;
			$i++;
		}
		$letters[] = $last;
		return $letters;
	}
}

if (!function_exists('show_dropdown_kategori_file')) {

	function show_dropdown_kategori_file($attributes = 'name="kategori_file" id="kategori_file"') {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$list_ins = $ci->global_pelayanan_model->ref_kategory_file();

		echo '<select ' . $attributes . '>';
		if (!empty($list_ins)) {
			if(count($list_ins) > 1){
				echo '<option value="">...</option>';
			}
			foreach ($list_ins as $row) {
				echo '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
			}
		}
		echo '</select>';
	}

}
if (!function_exists('show_dropdown_kategori_file_kode2')) {

	function show_dropdown_kategori_file_kode2($attributes = 'name="kategori_file" id="kategori_file"') {
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');
		$list_ins = $ci->global_pelayanan_model->ref_kategory_file_kode2();

		echo '<select ' . $attributes . '>';
		if (!empty($list_ins)) {
			if(count($list_ins) > 1){
				echo '<option value="">...</option>';
			}
			foreach ($list_ins as $row) {
				echo '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
			}
		}
		echo '</select>';
	}

}

if (!function_exists('ws_get_p12_digital_sign')) {
	/* example
	 * data => 
	 * kode_account: 2(kode_account_digsign), 
	 * kode_profil: 2009(kode_pegawai)
	 * pin:fa92c3321aa5b75262b545f02d3fc30a058171b3
	 */

	function ws_get_p12_digital_sign($data = array()) {
		$response = array(
			'status' => 0,
			'data' => array(),
			'msg' => ''
		);

		$ci = & get_instance();
		$ci->load->library('rest');
		requests::register_autoloader();
		$url = WS_DOMAIN . 'services/digital_sign_services/auth_p12';
		$header = array(
			'accept' => 'application/json',
			'http_user' => WS_USER,
			'http_pass' => WS_PASSWORD
		);
		$request = requests::post($url, $header, $data);
		if ($request->success) {
			if (!empty($request->body)) {
				$service = json_decode($request->body);
				$response['status'] = $service->status;
				$response['msg'] = $service->msg;
				$response['data'] = $service->data;
			} else {
				$response['msg'] = 'tidak ada response service.';
			}
		} else {
			$code = !empty($request->status_code) ? $request->status_code : '';
			$response['msg'] = 'gagal request service ' . $code . '.';
		}

		return $response;
	}

}

if (!function_exists('ws_get_dokumen_digital_sign')) {
	/* example
	 * data => 
	 * kode_ketegori_dokumen, 
	 * kode_satker, 
	 * nama_file, 
	 * nama_file_sign, 
	 * kode_account, 
	 * kode_profil
	 * 
	 */

	function ws_get_dokumen_digital_sign($data = array()) {
		$response = array(
			'status' => 0,
			'data' => array(),
			'msg' => ''
		);

		$ci = & get_instance();
		$ci->load->library('rest');
		requests::register_autoloader();
		$url = WS_DOMAIN . 'services/digital_sign_services/get_dokumen_digital';
		$header = array(
			'accept' => 'application/json',
			'http_user' => WS_USER,
			'http_pass' => WS_PASSWORD
		);
		$request = requests::post($url, $header, $data);
		if ($request->success) {
			if (!empty($request->body)) {
				$service = json_decode($request->body);
				$response['status'] = $service->status;
				$response['msg'] = $service->msg;
				$response['data'] = $service->data;
			} else {
				$response['msg'] = 'tidak ada response service.';
			}
		} else {
			$code = !empty($request->status_code) ? $request->status_code : '';
			$response['msg'] = 'gagal request service ' . $code . '.';
		}

		return $response;
	}

}

if (!function_exists('ws_get_file_dokumen_digital_sign')) {

	/*
	 * example
	 * lokasi_file: 201309198908051056
	 * nama_file: (sign)resume_medis_020101201900028113001.pdf
	 */

	function ws_get_file_dokumen_digital_sign($lokasi_file, $nama_file) {
		if (empty($lokasi_file)) {
			echo 'data tidak valid, parameter lokasi file kosong.';
		} else if (empty($nama_file)) {
			echo 'data tidak valid, parameter nama file kosong.';
		} else {
			$server = get_setting_file_sharing_server('upload_digital_sign');
			$url = 'ftp://' . $server['sfsserv_username'] . ':' . $server['sfsserv_password'] . '@' . $server['sfsserv_lokasi_server'] . '/' . $server['sfsserv_folder'] . '/' . $lokasi_file . '/' . $nama_file;
			$check_file_exist = fopen($url, "r");
			if (empty($check_file_exist)) {
				echo 'file ' . $nama_file . ' tidak ditemukan.';
			} else {
				header("content-type: application/pdf");
				echo file_get_contents($url);
			}
		}
	}

}

if (!function_exists('ws_create_dokumen_digital_sign')) {


	function ws_create_dokumen_digital_sign($data = array()) {
		$response = array(
			'status' => 0,
			'msg' => ''
		);

		$ci = & get_instance();
		$ci->load->library('rest');
		requests::register_autoloader();
		$url = WS_DOMAIN . 'services/digital_sign_services/simpan_upload_dokumen';
		$header = array(
			'accept' => 'application/json',
			'http_user' => WS_USER,
			'http_pass' => WS_PASSWORD
		);
		$request = requests::post($url, $header, $data);
		if ($request->success) {
			if (!empty($request->body)) {
				$service = json_decode($request->body);
				$response['status'] = $service->status;
				$response['msg'] = $service->msg;
			} else {
				$response['msg'] = 'tidak ada response service.';
			}
		} else {
			$code = !empty($request->status_code) ? $request->status_code : '';
			$response['msg'] = 'gagal request service ' . $code . '.';
		}

		return $response;
	}

}

if (!function_exists('ws_create_file_dokumen_digital_sign')) {
	/*
	 * example
	 * data => 
	 * kode_profil:2(kode_account_digsign), 
	 * dir_pdf:/digsign/file/201309198908051056/, 
	 * file_pdf:resume_medis_020101201900028113001.pdf,
	 * pin: sha1(123456)
	 */

	function ws_create_file_dokumen_digital_sign($data = array()) {
		$response = array(
			'status' => 0,
			'msg' => ''
		);

		$ci = & get_instance();
		$ci->load->library('rest');
		requests::register_autoloader();
		$header = array(
			'accept' => 'application/json',
			'content-type' => 'application/json',
			'http_user' => WS_USER,
			'http_pass' => WS_PASSWORD
		);

		$request = requests::post(WS_DIGITAL_SIGNATURE, $header, json_encode($data));
		if ($request->status_code != 200) {
			$response['msg'] = 'gagal request service ' . $request->status_code . '.';
		} else if ($request->success != 1) {
			$response['msg'] = 'gagal create file.';
		} else {
			$response['status'] = $request->success;
			$response['msg'] = 'berhasil create file.';
		}

		return $response;
	}

}

if (!function_exists('digital_sign')) {

	/*
	 * example
	 * pegawai => kode_account:2(kode_account_digsign), kode_profil:2009(kode_pegawai)
	 * dokumen => file_name:resume_medis_020101201900028113001.pdf
	 */

	function digital_sign($pegawai = array(), $dokumen = array()) {
		$response = array(
			'status' => 0,
			'msg' => ''
		);

		$ci = & get_instance();
		$ci->load->model('emr/emr_model');
		$pin = !empty($pegawai['pin']) ? sha1($pegawai['pin']) : '';
		$p12 = ws_get_p12_digital_sign(array(
			'kode_account' => !empty($pegawai['kode_account']) ? $pegawai['kode_account'] : '',
			'kode_profil' => !empty($pegawai['kode_profil']) ? $pegawai['kode_profil'] : '',
			'pin' => $pin
		));
		$server = get_setting_file_sharing_server('upload_digital_sign');
		$connection = @ftp_connect($server['sfsserv_lokasi_server'], $server['sfsserv_port']);
		$login = @ftp_login($connection, $server['sfsserv_username'], $server['sfsserv_password']);

		if (empty($connection)) {
			$response['msg'] = 'gagal koneksi ke server upload file.';
		} else if (empty($login)) {
			$response['msg'] = 'gagal koneksi login ke server upload file.';
		} else if (empty($p12['status'])) {
			$response['msg'] = $p12['msg'];
		} else if (empty($p12['data'])) {
			$response['msg'] = 'dpjp belum mempunyai account digital signature, silahkan menghubungi adminitrator it.';
		} else {
			$date = date('y:m:d h:i:s');
			$file_path = $server['sfsserv_folder'] . '/' . $p12['data'][0]->nip;
			$file_source = FCPATH . 'uploads/digsign/' . $dokumen['file_name'];

			$send_ftp = send_to_ftp($server['sfsserv_lokasi_server'], $server['sfsserv_username'], $server['sfsserv_password'], $server['sfsserv_port'], $file_path, $dokumen['file_name'], $file_source, false, false, false);
			if (empty($send_ftp['status'])) {
				$response['msg'] = $send_ftp['message'];
			} else {
				$create_sign = ws_create_file_dokumen_digital_sign(array(
					'kode_profil' => $p12['data'][0]->kode_account,
					'dir_pdf' => '/digsign/file/' . $p12['data'][0]->nip . '/',
					'file_pdf' => $dokumen['file_name'],
					'pin' => $pin
				));
				if ($create_sign['status'] !== true) {
					$response['msg'] = $create_sign['msg'];
				} else {
					$sign = ws_create_dokumen_digital_sign(array(
						'ref_kat_dok_dig_rjdd_kode' => '1',
						'tdd_nama_dokumen' => $dokumen['file_name'],
						'tdd_jenis_dokumen' => '1',
						'tdd_tanggal_awal_dok' => $date,
						'tdd_kode_satker_sumber' => $p12['data'][0]->kode_satker,
						'tdd_nama_satker_sumber' => $p12['data'][0]->nama_satker,
						'tdd_kode_profil' => $p12['data'][0]->kode_profil,
						'mst_profil_ds_mpds_id' => $p12['data'][0]->kode_account,
						'tdd_is_approve_dok' => '1',
						'tdd_tanggal_approve_dok' => $date,
						'tdd_file_dok_awal' => $dokumen['file_name'],
						'tdd_file_dok_akhir' => '(sign)' . $dokumen['file_name'],
						'tdd_location' => $p12['data'][0]->nip,
						'tdd_insertdate' => $date,
						'tdd_userinsert' => $p12['data'][0]->kode_account,
						'tdd_lastupdate' => $date,
						'tdd_userupdate' => $p12['data'][0]->kode_account,
						'tdd_dok_id' => 'rss' . date('y') . date('m') . rand(0, 9) . rand(0, 9) . rand(0, 9)
					));
					if (!empty($sign['status'])) {
						$response['status'] = $sign['status'];
						$response['msg'] = 'digital signature berhasil disimpan.';
					} else {
						$response['msg'] = 'digital signature gagal disimpan.';
					}
				}
			}
		}

		@unlink('./uploads/digsign/' . $dokumen['file_name']);
		@ftp_close($connection);
		return $response;
	}

}



if (!function_exists('tree_to_html')) {

	function tree_to_html($tree, $combined = false) {
		$ol = '<ol class="bonsai">';
		if (!empty($tree)) {
			foreach ($tree as $i => &$val) {
				$key = !is_numeric($i) ? $i : '';
				$attr = $btn = $addclass = '';
				if (!empty($val) && is_array($val)) {
					if (isset($val['id'])) {
						$attr .= ' data-id="' . $val['id'] . '"';
						unset($val['id']);
					}
					if (isset($val['nomor'])) {
						$attr .= ' data-nomor="' . $val['nomor'] . '"';
						unset($val['nomor']);
					}
					if (isset($val['tipe'])) {
						$attr .= ' data-tipe="' . $val['tipe'] . '"';
						unset($val['tipe']);
					}
					if (isset($val['kat_id'])) {
						$attr .= ' data-kat-id="' . $val['kat_id'] . '"';
						unset($val['kat_id']);
					}
					if (isset($val['url'])) {
						$attr .= ' data-url="' . $val['url'] . '"';
						unset($val['url']);
					}
					if (isset($val['status'])) {
						$attr .= ' data-status="' . $val['status'] . '"';
						unset($val['status']);
					}
					if (isset($val['click'])) {
						$attr .= ' data-click="' . $val['click'] . '"';
						unset($val['click']);
					}
					if (isset($val['title'])) {
						$attr .= ' title="' . $val['title'] . '"';
						unset($val['title']);
					}
					if (isset($val['class'])) {
						$addclass .= ' '. $val['class'];
						unset($val['class']);
					}
				}
				if (is_array($val) && count($val)) {
					if ($combined && isset($val[0]) && isset($val[0]['text'])) {
						$key = '<strong>' . $key . '</strong>';
						$ol .= '<li class="last-children ' . $addclass . '" ' . $attr . '><span class="branch">' . $key . ':&nbsp;';
						foreach ($val as $row) {
							if (!empty($row['text'])) {
								$ol .= '<span data-id="' . $row['id'] . '">' . $row['text'] . '&semi;&nbsp;</span>';
							}
						}
						$ol .= '</span></li>';
					} else if (isset($val['text'])) {
						$key = '<strong>' . $key . '</strong>';
						$ol .= '<li class="last-children ' . $addclass . '" ' . $attr . '><span class="branch">' . $key . ':&nbsp;' . $val['text'] . '</span></li>';
					} else {
						$ol .= '<li' . $attr . '><span class="branch">' . $key . '</span>' . tree_to_html($val, $combined) . '</li>';
					}
				} else if ($i == 'text') {
					$ol .= '<li class="last-children ' . $addclass . '" ' . $attr . '><span class="branch">' . $val . '</span></li>';
				} else if (empty($val) && $i !== 'id' && $i !== 'kat_id' && $i !== 'url') {
					$ol .= '<li class="last-children ' . $addclass . '" ' . $attr . '><span class="branch">' . $key . '</span></li>';
				} else if (!empty($val) && !in_array($i, array('id', 'nomor', 'tipe', 'kat_id', 'url'))) {
					if ($val == null)
						$val = '';
					$key = '<strong>' . $key . '</strong>';
					$ol .= '<li class="last-children ' . $addclass . '" ' . $attr . '><span class="branch">' . $key . ':&nbsp;' . $val . '</span></li>';
				}
			}
		}
		$ol .= '</ol>';
		return $ol;
	}

}

if (!function_exists('site_url_real')) {

	function site_url_real($uri = '') {
		$server_domain  = 'http://';
		$server_domain .= !empty($_SERVER['http_host']) ? $_SERVER['http_host'] : $_SERVER['server_name'];
		$server_domain .="/";
		$ci = & get_instance();
		if ($uri == '')
		{
			return $server_domain.$ci->config->item('index_page');
		}

		if ($ci->config->item('enable_query_strings') == false)
		{
			$suffix = ($ci->config->item('url_suffix') == false) ? '' : $ci->config->item('url_suffix');
			if (is_array($uri))
			{
				$uri = implode('/', $uri);
			}
			$uri_string = trim($uri, '/');
			return $server_domain.$ci->config->slash_item('index_page').$uri_string.$suffix;
		}
		else
		{
			if (is_array($uri))
			{
				$i = 0;
				$str = '';
				foreach ($uri as $key => $val)
				{
					$prefix = ($i == 0) ? '' : '&';
					$str .= $prefix.$key.'='.$val;
					$i++;
				}
				$uri = $str;
			}
			return $server_domain.$ci->config->item('index_page').'?'.$uri;
		}
	}
}


if (!function_exists('is_seting_presensi')) {

	function is_seting_presensi() {
		$ip = $_SERVER['remote_addr'];
		if (IS_ABSEN_QRCODE == 1) {
			$ci = & get_instance();
			$ci->load->model('api/absen_model');
			$mesin = $ci->absen_model->ref_mesin($ip);
			if($mesin){
				return 1;
			}else{
				return 0;
			}
		}else{
			return 0;
		}		
	}

}

if (!function_exists('data_seting_presensi')) {

	function data_seting_presensi($tipe = 'presensi', $params = array()) {

		$ip = $_SERVER['remote_addr'];
		if (IS_ABSEN_QRCODE == 1) {
			$ci = & get_instance();
			$ci->load->model('api/absen_model');
			$mesin = $ci->absen_model->ref_mesin($ip, $tipe, $params);
			if($mesin){
				$data = array(
					'l_code' => !empty($mesin->rmpre_loc_code)?$mesin->rmpre_loc_code:'',
					'r_no' => !empty($mesin->rmpre_remote_no)?$mesin->rmpre_remote_no:'',
					'i_code' => !empty($mesin->mins_kode)?$mesin->mins_kode:'',
					'timestamp' => time(),
					'instalasi' => !empty($mesin->mins_nama)?$mesin->mins_nama:'',
					'type_load' => QRCODE_TYPE_LOAD
				);
				return $data;
			}else{
				return array();
			}
		}else{
			return array();
		}		
	}
}


//helper for instalasi 2&3 survei mutu
if (!function_exists('show_dropdown_unit_instalasi23mutu')) {

	function show_dropdown_unit_instalasi23mutu($attribut = 'name="unit_instalasi" id="unit_instalasi"', $value = '') {

		$ci = & get_instance();
		$ci->load->model('mutu/laporan_survey_kepuasan_pelanggan_model');
		$list_ins = $ci->laporan_survey_kepuasan_pelanggan_model->get_all_unit_instalasi();

		echo '<select ' . $attribut . ' required>';
		echo '<option value="" selected>...</option>';
		foreach ($list_ins->result() as $row) {
			if ($row->mins_kode == $value) {
				echo '<option value="' . $row->mins_kode . '" selected>' . $row->mins_nama . '</option>';
			} else {
				echo '<option value="' . $row->mins_kode . '">' . $row->mins_nama .'</option>';
			}
		}
		echo '</select>';
	}

}
if (!function_exists('get_data_konstanta_cetak')) {

	function get_data_konstanta_cetak($nama_konstanta = '') {
		$response = array(
			'jabatan' => '',
			'nama' => '',
			'nip' => '',
		);
				
		$ci = & get_instance();
		$ci->load->model('administrasi/instalasi_model');
		$data = $ci->instalasi_model->get_data_konstanta_cetak($nama_konstanta);

		if ($data->num_rows() > 0) {
			$row = $data->row();
			
			$kode_pegawai = $data->value_kons;
			$is_ni_p = $row->is_nip;
			$response['jabatan'] = $row->label_kons;

			$nama_pegawai = '';
			if (!empty($kode_pegawai)) {
				$data_pegawai = $ci->instalasi_model->get_data_pegawai_by_kode($kode_pegawai);
				if ($data_pegawai->num_rows() > 0) {
					$row_pegawai = $data_pegawai->row();

					$nama_pegawai = $row_pegawai->nama_pegawai;

					if ($is_ni_p == '1') {
						$response['nip'] = $row_pegawai->nip;
					}
				}
			} else {
				$nama_pegawai = $row->value_kons;
			}
			
			$response['nama'] = $nama_pegawai;

		}

		return $response;
	}
}

if( !function_exists('get_session_group_all_mst_unit') ){
	function get_session_group_all_mst_unit( $params = array(), $return = 'array' ){
		$ci = & get_instance();
		$ci->load->model('pelayanan/global_pelayanan_model');

		$list_data_unit = array();
		$optiont_data_unit = "";

		$data_unit = $ci->global_pelayanan_model->get_session_group_all_mst_unit( $params );
		if($data_unit != false && $data_unit->num_rows() > 0){
			foreach($data_unit->result() as $row){
				$list_data_unit[] = $row;
				$optiont_data_unit .= '<option value="' .$row->kode_unit. '">' .$row->nama_unit. '</option>';
			}
		}

		if($return == 'array'){
			return $list_data_unit;
		}elseif($return == 'option'){
			return $optiont_data_unit;
		}

	}
}

if (!function_exists('get_ref_kategorti_dokumen_digital')) {

	function get_ref_kategorti_dokumen_digital($param = array()) {
		$ci = & get_instance();
		$ci->load->model('emr/emr_model');
		$db = $ci->emr_model->get_ref_kategorti_dokumen_digital($param);
		if ($db) {
			if($db->num_rows == 1){
				return $db->row();
			}else{
				return $db->result();
			}
		} else {
			return array();
		}
	}

}

if (!function_exists('get_dokumen_digital')) {

	function get_dokumen_digital($param = array()) {
		$ci = & get_instance();
		$ci->load->model('emr/emr_model');
		$db = $ci->emr_model->get_dokumen_digital($param);
		if ($db) {
			return $db->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('generate_token_digital_sign')) {

	function generate_token_digital_sign($kode_kategori_dokumen = '', $id_data= '') {
		return sha1($kode_kategori_dokumen.$id_data.time());
	}

}

if (!function_exists('url_qrcode_digital_sign')) {

	function url_qrcode_digital_sign($token = '', $tipe = 'private') {
		$url = '';
		if($tipe == 'private'){
			$url .= URL_DIGITAL_SIGN.'/verif/'.$token;
		}else if($tipe == 'public'){
			$url .= URL_DIGITAL_SIGN.'/download/'.$token;
		} else {
			$url = '';
		}
		return $url;
	}

}

if (!function_exists('get_qr_code_with_logo')) {

	function get_qr_code_with_logo($content = '', $foreground_color = array(0, 0, 0)) {
		$ci = & get_instance();
		$ci->load->library('ciqrcode');

		$logo_path = FCPATH . 'assets'.DIRECTORY_SEPARATOR.'img'.DIRECTORY_SEPARATOR.'qrcode-logo.png';
		$qrcode_name = FCPATH.'tmp_mount'.DIRECTORY_SEPARATOR.sha1($content).'.png';
		$qrcode_base64 = $ci->ciqrcode->generate(array('data' => $content, 'base64' => true, 'size' => '3', 'white' => $foreground_color));
		$qrcode_content = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $qrcode_base64));
		file_put_contents($qrcode_name, $qrcode_content);	

		$qr = imagecreatefrompng($qrcode_name);
		$logo = imagecreatefromstring(file_get_contents($logo_path));
		imagecolortransparent($logo , imagecolorallocatealpha($logo , 255, 250, 250, 75));
		imagealphablending($logo , false);
		imagesavealpha($logo , true);

		$qr_width = imagesx($qr);
		$qr_height = imagesy($qr);
		$logo_width = imagesx($logo);
		$logo_height = imagesy($logo);

		$logo_qr_width = $qr_width/8;
		$scale = $logo_width/$logo_qr_width;
		$logo_qr_height = $logo_height/$scale;

		imagecopyresampled($qr, $logo, $qr_width/2.3, $qr_height/2.3, 0, 0, $logo_qr_width, $logo_qr_height, $logo_width, $logo_height);
		imagepng($qr, $qrcode_name);

		$type = pathinfo($qrcode_name, PATHINFO_EXTENSION);
		$data = file_get_contents($qrcode_name);
		$base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
		unlink($qrcode_name);
		return $base64;
	}

}

if (!function_exists('get_header_bpjs')) {

	function get_header_bpjs($content_type = 'application/json', $method = '') {
		$time = time();
		$data = VCLAIM_BPJS_CUST_ID . '&' . $time;
		$header = '';
		$signature = hash_hmac('sha256', $data, VCLAIM_BPJS_CUST_KEY, true);
		$encoded_signature = base64_encode($signature);

		if (!empty($signature)) {
			if (!empty($method) && $method == 'delete') {
				$header = array(
					'accept: application/json',
					'x-cons-id: ' . VCLAIM_BPJS_CUST_ID,
					'x-timestamp: ' . $time,
					'x-signature: ' . $encoded_signature,
					'content-type: ' . $content_type . '',
					'user_key: ' . VCLAIM_BPJS_USER_KEY
					);
			} else {
				$header = array(
					'accept' => 'application/json',
					'x-cons-id' => VCLAIM_BPJS_CUST_ID,
					'x-timestamp' => $time,
					'x-signature' => $encoded_signature,
					'content-type' => $content_type,
					'user_key' => VCLAIM_BPJS_USER_KEY
					);
			}
		}

		return $header;
	}

}

if (!function_exists('get_map_dokter_bpjs')) {

	function get_map_dokter_bpjs($param = array()) {
		$ci = & get_instance();
		$ci->load->model('emr/emr_model');
		$db = $ci->emr_model->get_map_dokter_bpjs($param);
		if ($db) {
			return $db->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('get_map_poli_bpjs')) {

	function get_map_poli_bpjs($param = array()) {
		$ci = & get_instance();
		$ci->load->model('emr/emr_model');
		$db = $ci->emr_model->get_map_poli_bpjs($param);
		if ($db) {
			return $db->result_array();
		} else {
			return array();
		}
	}

}

if (!function_exists('create_surat_kontrol_bpjs')) {

	function create_surat_kontrol_bpjs($param = array()) {
		$ci = & get_instance();
		// $ci->load->library('rest');
		// requests::register_autoloader();

		$ret = array('response'=>'','message'=>'');
		if (!empty($param['sep'])) {
			$modul_pengirim = !empty($param['modul_pengirim']) ? $param['modul_pengirim'] : '';
			$url_ws_vclaim_active = (in_array($modul_pengirim, MODULE_YG_SUDAH_VCLAIM_V2)) ? VCLAIM_BPJS_API_V2 : VCLAIM_BPJS_API;
			$data['request'] = array(
				"no_sep" => $param['sep'],
				"kode_dokter" => !empty($param['kode_dokter_bpjs']) ? $param['kode_dokter_bpjs'] : '',
				"poli_kontrol" => !empty($param['kode_poli_bpjs']) ? $param['kode_poli_bpjs'] : '',
				"tgl_rencana_kontrol" => !empty($param['tgl_rencana_kontrol']) ? $param['tgl_rencana_kontrol'] : '', //yyyy-mm-dd
				"user" => NAMA_RS,
			);
			$header_vclaim = get_header_bpjs('application/x-www-form-urlencoded');

			$array_request_sep = json_encode($data);
			if(!empty($param['no_surat_kontrol'])){
				$data['request']['no_surat_kontrol'] = $param['no_surat_kontrol'];
				$url = $url_ws_vclaim_active.'rencana_kontrol/update';
				// $res = requests::put($url, $header_vclaim, $array_request_sep);
				$params = array(
					'type' => 'put',
					'url' => $url,
					'header' => $header_vclaim,
					'data' => $array_request_sep,
					'convert_header' => true
				);

				$res = curl_native($params);
			}else{
				$url = $url_ws_vclaim_active.'rencana_kontrol/insert';  
				// $res = requests::post($url, $header_vclaim, $array_request_sep);
				$params = array(
					'type' => 'post',
					'url' => $url,
					'header' => $header_vclaim,
					'data' => $array_request_sep,
					'convert_header' => true
				);

				$res = curl_native($params);
			}
			if (!empty($res->body)) {
				$decoded_res = json_decode($res->body);
				if (!empty($decoded_res->metaData->code) && $decoded_res->metaData->code == '200') {
					$decoded_res->response = decryptLzstring($decoded_res->response,$header_vclaim);
					$ret['response'] = $decoded_res->response;
				} else {
					$ret['message'] = !empty($decoded_res->metaData->message) ? $decoded_res->metaData->message : 'Request ke server BPJS gagal';
				}
			} else {
				$ret['message'] = 'tidak terkoneksi dengan server bpjs...';
			}
		}
		return $ret;
	}

}

if (!function_exists('delete_surat_kontrol_bpjs')) {

	function delete_surat_kontrol_bpjs($param = array()) {
		$ci = & get_instance();
		// $ci->load->library('rest');
		// requests::register_autoloader();

		$ret = array('response'=>'','message'=>'');
		if (empty($param['no_surat_kontrol'])) {
			$response['msg'] = 'parameter no. surat kontrol kosong.';
		}else{
			$modul_pengirim = !empty($param['modul_pengirim']) ? $param['modul_pengirim'] : '';
			$url_ws_vclaim_active = (in_array($modul_pengirim, MODULE_YG_SUDAH_VCLAIM_V2)) ? VCLAIM_BPJS_API_V2 : VCLAIM_BPJS_API;
			$data['request']['t_suratkontrol'] = array(
			'no_surat_kontrol' => $param['no_surat_kontrol'],
			'user' => NAMA_RS
			);
			$header_vclaim = get_header_bpjs('application/x-www-form-urlencoded');
			$array_request_sep = json_encode($data);
			$url = $url_ws_vclaim_active.'rencana_kontrol/delete';
			// $res = requests::delete($url, $header_vclaim, $array_request_sep);
			$params = array(
				'type' => 'delete',
				'url' => $url,
				'header' => $header_vclaim,
				'data' => $array_request_sep,
				'convert_header' => true
			);

			$res = curl_native($params);
			if (!empty($res->body)) {
				$decoded_res = json_decode($res->body);
				if (!empty($decoded_res->metaData->code) && $decoded_res->metaData->code == '200') {
					$decoded_res->response = decryptLzstring($decoded_res->response,$header_vclaim);
					$ret['response'] = $decoded_res->response;
				} else {
					$ret['message'] = !empty($decoded_res->metaData->message) ? $decoded_res->metaData->message : 'Request ke server BPJS gagal.';
				}
			} else {
				$ret['message'] = 'tidak terkoneksi dengan server bpjs.';
			}
		}
		return $ret;
	}
}

/**
 * creating date collection between two dates
 *
 * <code>
 * <?php
 * # example 1
 * date_range("2014-01-01", "2014-01-20", "+1 day", "m/d/y");
 *
 * # example 2. you can use even time
 * date_range("01:00:00", "23:00:00", "+1 hour", "h:i:s");
 * </code>
 *
 * @author ali oygur <alioygur@gmail.com>
 * @param string since any date, time or datetime format
 * @param string until any date, time or datetime format
 * @param string step
 * @param string date of output format
 * @return array
 */
if (!function_exists('f_date_range')) {
	function f_date_range($first, $last, $step = '+1 day', $output_format = 'y/m/d' ) {

		$dates = array();
		$current = strtotime($first);
		$last = strtotime($last);

		while( $current <= $last ) {

			$dates[] = date($output_format, $current);
			$current = strtotime($step, $current);
		}

		return $dates;
	}
}

/**
 * replace special character with its equivalent of ascii character.
 * unfortunately it does not work with ř, ž, ť, ň, ů, ě, č, ď
 * improvement needed.
 */
if (!function_exists('un_accent')) {
	function un_accent($string)
	{
		return preg_replace('~&([a-z]{1,2})(?:acute|cedil|circ|grave|lig|orn|ring|slash|th|tilde|uml|caron);~i', '$1', htmlentities($string, ENT_COMPAT, 'utf-8'));
	}
}

if( !function_exists('encrypt_string') )
{
	function encrypt_string($plain_text, $password = 'ouzs_ph0dq8', $iv_len = 16)
	{
	   $plain_text .= "\2008a";
	   $n = strlen($plain_text);
	   if ($n % 16) $plain_text .= str_repeat("\0", 16 - ($n % 16));
	   $i = 0;
	   $enc_text = get_random_code($iv_len);
	   $iv = substr($password ^ $enc_text, 0, 512);
	   while ($i < $n) {
		   $block = substr($plain_text, $i, 16) ^ pack('h*', md5($iv));
		   $enc_text .= $block;
		   $iv = substr($block . $iv, 0, 512) ^ $password;
		   $i += 16;
	   }
	   return base64_encode($enc_text);
	}
}

if( !function_exists('decrypt_string') )
{
	function decrypt_string($enc_text, $password = 'ouzs_ph0dq8', $iv_len = 16)
	{
	   $enc_text = base64_decode($enc_text);
	   $n = strlen($enc_text);
	   $i = $iv_len;
	   $plain_text = '';
	   $iv = substr($password ^ substr($enc_text, 0, $iv_len), 0, 512);
	   while ($i < $n) {
		   $block = substr($enc_text, $i, 16);
		   $plain_text .= $block ^ pack('h*', md5($iv));
		   $iv = substr($block . $iv, 0, 512) ^ $password;
		   $i += 16;
	   }
	   return preg_replace('/\\2008a\\x00*$/', '', $plain_text);
	}
}

if( !function_exists('get_random_code') )
{
	function get_random_code($iv_len)
	{
	   $iv = '';
	   while ($iv_len-- > 0) {
		   $iv .= chr(mt_rand() & 0xff);
	   }
	   return $iv;
	}
}

if( !function_exists('validate_date') )
{
	function validate_date($date_string, $format = 'y/m/d'){
		$d = DateTime::createFromFormat($format, $date_string);
		return $d && $d->format($format) === $date_string;
	}
}

# n_n 
# 06/06/2023
# adopted from modules/api/controllers/email.php

if( !function_exists('send_email') )
{
	function send_email( $params )
	{
		$valid = true;
		if (empty($params['to'])) {
			$valid = false;
			$response['message'][] = 'Email tujuan harus diisi!';
		}
		if (empty($params['subject'])) {
			$valid = false;
			$response['message'][] = 'Subject email tidak boleh kosong!';
		}
		if (empty($params['source'])) {
			$valid = false;
			$response['message'][] = 'Asal aplikasi harus diisi!';
		}

		if ( $valid )  {
			$curl = curl_init();

			curl_setopt_array($curl, array(
				CURLOPT_URL => _EMAIL_KIRIMEMAIL_URL,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_SSL_VERIFYPEER  => false,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => array(
					'from' => _EMAIL_KIRIMEMAIL_FROM,
					'from_name' => _EMAIL_KIRIMEMAIL_FROM_NAME,
					'to' => $params['to'],
					'subject' => trim($params['subject']),
					'text' => empty($params['is_html']) ? $params['content'] : '',
					'html' => !empty($params['is_html']) ? $params['content'] : '',
					'tags' => !empty($params['source']) ? strtolower($params['source']) : '',
					'headers[Reply-To]' => !empty($params['reply_to']) ? array($params['reply_to']) : '',
				),
				CURLOPT_USERPWD => 'api' . ':' . _EMAIL_KIRIMEMAIL_API,
				CURLOPT_HTTPHEADER => array(
					'domain: '._EMAIL_KIRIMEMAIL_DOMAIN
				),
			));

			$email = curl_exec($curl);
			if (curl_errno($curl)) {
				$response['status'] = 0;
				$response['message'] = curl_error($curl);
			} else {
				$email = json_decode($email);
				if (!$email->error) {
					$response['status'] = 1;
				} else {
					$response['status'] = 0;
				}
				$response['message'] = $email->message;
				$response['data'] = $email;
			}
			curl_close($curl);
			$response['metadata'] = array('status_code'=> 200, 'message'=> 'Your email has been sent via api.simetris.net.');
		} else {
			$response['parameters'] = $params;
			$response['metadata'] = array('status_code'=> 400, 'message'=> 'Parameter doesn\'t fulfill requirements');
		}

		return $response;
	}
}

if( !function_exists('replace_template') )
{
	function replace_template ( $content,$data = array(), $debug = false )
	{
		$regex	= '#\[(.*?)\]#is';
		preg_match_all( $regex, $content, $match );

		if ( $debug )
		{
			echo "hasil parsing:<br><pre>";
			print_r( $match );
			echo "</pre>";
		}

		$replace	= array();
		foreach( $match[1] as $val)
		{			
			if ( isset($data[$val]) ){
				$replace[]	= $data[$val];
			}else{
				$replace[]	= $val;
			}
		}

		$pattern	= array();
		foreach( $match[1] as $val){
			$pattern[]	= "#\[$val\]#";
		}
		$content	= preg_replace( $pattern, $replace, $content );

		return $content;
	}
}

if( !function_exists('generate_header_sep') )
{
	function generate_header_sep($content_type = 'application/json', $method = '')
	{
		$time = time();

		$data = VCLAIM_BPJS_CUST_ID . '&' . $time;

		$signature = hash_hmac('sha256', $data, VCLAIM_BPJS_CUST_KEY, true);
		$encoded_signature = base64_encode($signature);

		$header = '';

		if (!empty($signature)) {
			if (!empty($method) && $method == 'delete') {
				$header = array(
					'accept: application/json',
					'x-cons-id: ' . VCLAIM_BPJS_CUST_ID,
					'x-timestamp: ' . $time,
					'x-signature: ' . $encoded_signature,
					'content-type: ' . $content_type . '',
					'user_key: ' . VCLAIM_BPJS_USER_KEY
					);
			} else {
				$header = array(
					'accept' => 'application/json',
					'x-cons-id' => VCLAIM_BPJS_CUST_ID,
					'x-timestamp' => $time,
					'x-signature' => $encoded_signature,
					'content-type' => $content_type,
					'user_key' => VCLAIM_BPJS_USER_KEY
					);
			}
		}

		return $header;
	}
}

if( !function_exists('log_ws_to_db') )
{
	function log_ws_to_db($params = array()) {
		$ci = & get_instance();

		$ci->load->model('sys/sys_model');
		$ci->sys_model->save_ws_log_to_db($params);
	}
}

if( !function_exists('decryptLzstring') )
{
	function decryptLzstring($encrypted_string='',$header='', $custId='', $custKey='') {
		include_once(APPPATH . "libraries/VclaimLzstring.php");
		$VclaimLzstring = new VclaimLzstring();
		if (!$custId) {
			$custId = VCLAIM_BPJS_CUST_ID;
		}
		if (!$custKey) {
			$custKey = VCLAIM_BPJS_CUST_KEY;
		}
		
		$decrypted = $VclaimLzstring->string_decrypt_lzstring($encrypted_string,$header,array('id'=>$custId,'key'=>$custKey));
		$decompressed = $VclaimLzstring->decompress_lzstring($decrypted);
		$decompressed = utf8_encode($decompressed);
		$decompressed_array = json_decode($decompressed);
		return $decompressed_array;
	}
}

if( !function_exists('insert_rencana_kontrol_bpjs') )
{
	function insert_rencana_kontrol_bpjs($param='') {
		$ci = & get_instance();
		// $ci->load->library('rest');
		// requests::register_autoloader();
		$ret = array('response'=>'','message'=>'');
		if (!empty($param['sep'])) {
			$modul_pengirim = !empty($param['modul_pengirim']) ? $param['modul_pengirim'] : '';
			$url_ws_vclaim_active = (in_array($modul_pengirim, MODULE_YG_SUDAH_VCLAIM_V2)) ? VCLAIM_BPJS_API_V2 : VCLAIM_BPJS_API;
			$data['request'] = array(
				"no_sep" => $param['sep'],
				"kode_dokter" => !empty($param['kode_dokter_bpjs']) ? $param['kode_dokter_bpjs'] : '',
				"poli_kontrol" => !empty($param['kode_poli_bpjs']) ? $param['kode_poli_bpjs'] : '',
				"tgl_rencana_kontrol" => !empty($param['tgl_rencana_kontrol']) ? $param['tgl_rencana_kontrol'] : '', //yyyy-mm-dd
				"user" => NAMA_RS,
			);
			$header_vclaim = generate_header_sep('application/x-www-form-urlencoded');
			$array_request_sep = json_encode($data);
			if(!empty($param['no_surat_kontrol'])){
				$data['request']['no_surat_kontrol'] = $param['no_surat_kontrol'];
				$array_request_sep = json_encode($data);
				
				$url = $url_ws_vclaim_active.'rencana_kontrol/update';
				// $res = requests::put($url, $header_vclaim, $array_request_sep);
				$params = array(
					'type' => 'put',
					'url' => $url,
					'header' => $header_vclaim,
					'data' => $array_request_sep,
					'convert_header' => true
				);

				$res = curl_native($params);
			}else{
				$url = $url_ws_vclaim_active.'rencana_kontrol/insert';  
				// $res = requests::post($url, $header_vclaim, $array_request_sep);
				$params = array(
					'type' => 'post',
					'url' => $url,
					'header' => $header_vclaim,
					'data' => $array_request_sep,
					'convert_header' => true
				);

				$res = curl_native($params);
			}
			$ret['log'][] = $url;
			if (!empty($res->body)) {
				$decoded_res = json_decode($res->body);

				if (!empty($decoded_res->metaData->code) && $decoded_res->metaData->code == '200') {
					if (empty($decoded_res->response->noSuratKontrol)) {
						$decoded_res->response = decryptLzstring($decoded_res->response,$header_vclaim);
					}
					$ret['response'] = $decoded_res->response;
				} else {
					$ret['response'] = $decoded_res;
					$ret['message'] = !empty($decoded_res->metaData->message) ? $decoded_res->metaData->message : 'Request ke server BPJS gagal';
				}
			} else {
				$ret['message'] = 'tidak terkoneksi dengan server bpjs...';
			}
			log_ws_to_db(array(
				'tipe_request' => 'post',
				'url' => $url,
				'fungsi_server' => 'my_controller.php line '.__line__,
				'fungsi_client' => 'insert rencana kontrol bpjs',
				'parameter_kirim' => json_encode($array_request_sep),
				'response' => json_encode($ret),
				'user' => $ci->session->userdata('userid'),
			));
		}
		return $ret;
	}
}

if( !function_exists('cek_no_rujukan_pcare') )
{
	function cek_no_rujukan_pcare($no='',$type='nokep',$param=array()) {
        $array_data_lokal = array();

        if ($type == 'nokep') {
            $url_get = VCLAIM_BPJS_API_V2."rujukan/list/peserta/".$no;
        } else {
            $url_get = VCLAIM_BPJS_API_V2."rujukan/".$no;
        }

        $request = array();
        $data = array('no_kartu' => $no, 'response' => '0', 'message' => 'tidak terkoneksi ke service bpjs.');
        
        // cek server
        $is_up = @get_headers($url_get,1);
        if (empty($is_up)) {
            return $data;
            exit;
        }
        
        $header_vclaim = generate_header_sep();
        try { 
			$ci = & get_instance();
        	// $ci->load->library('rest');
        	// requests::register_autoloader();
			// $request = requests::get($url_get, $header_vclaim);
			$array_request_sep = array();
			$params = array(
					'type' => 'get',
					'url' => $url_get,
					'header' => $header_vclaim,
					'data' => $array_request_sep,
					'convert_header' => true
				);

			$request = curl_native($params);
		} catch (exception $e) {}

        if (!empty($request->body)) {
            $res_rujukan = json_decode($request->body);
            if (!empty($res_rujukan->response)) {
            	$res_rujukan->response = decryptLzstring($res_rujukan->response,$header_vclaim);
            }
            
            if (!empty($res_rujukan->response->rujukan)) { //jika ada rujukan
                if (is_array($res_rujukan->response->rujukan)) {
                    $data = $res_rujukan->response->rujukan[0];
                    $data->history = json_decode(json_encode($res_rujukan->response->rujukan), true);
                } else {
                    $data = $res_rujukan->response->rujukan;
                }
                $data->faskes = 1;
            } else {
                $data['message'] = !empty($res_rujukan->metaData->message) ? $res_rujukan->metaData->message : 'Tidak terkoneksi dengan server BPJS....';
            }
        }
        return $data;
    }
}

if( !function_exists('cek_no_rujukan_faskes2') )
{
	function cek_no_rujukan_faskes2($no='',$type='nokep',$param=array()) {
        $array_data_lokal = array();

        if ($type == 'nokep') {
            $url_get = VCLAIM_BPJS_API_V2."rujukan/rs/list/peserta/".$no;
        } else {
            $url_get = VCLAIM_BPJS_API_V2."rujukan/rs/".$no;
        }

        $request = array();
        $data = array('no_kartu' => $no, 'response' => '0', 'message' => 'tidak terkoneksi ke service bpjs.');
        
        // cek server
        $is_up = @get_headers($url_get,1);
        if (empty($is_up)) {
            return $data;
            exit;
        }
        
        $header_vclaim = generate_header_sep();
        try { 
	$ci = & get_instance();
        // $ci->load->library('rest');
        // requests::register_autoloader();
        // $request = requests::get($url_get, $header_vclaim); 
        $params = array(
					'type' => 'get',
					'url' => $url_get,
					'header' => $header_vclaim,
					'data' => '',
					'convert_header' => true
				);

		$request = curl_native($params);

		} catch (exception $e) {}

        if (!empty($request->body)) {
            $res_rujukan = json_decode($request->body);
            if (!empty($res_rujukan->response)) {
            	$res_rujukan->response = decryptLzstring($res_rujukan->response,$header_vclaim);
            }
            
            if (!empty($res_rujukan->response->rujukan)) { //jika ada rujukan
                if (is_array($res_rujukan->response->rujukan)) {
                    $data = $res_rujukan->response->rujukan[0];
                    $data->history = json_decode(json_encode($res_rujukan->response->rujukan), true);
                } else {
                    $data = $res_rujukan->response->rujukan;
                }
                $data->faskes = 2;
            } else {
                $data['message'] = !empty($res_rujukan->metaData->message) ? $res_rujukan->metaData->message : 'Tidak terkoneksi dengan server BPJS....';
            }
        }
        return $data;
    }
}

if( !function_exists('get_history_surat_kontrol') )
{
	function get_history_surat_kontrol($no='',$param=array()) {
        $array_data_lokal = array();

        $url_get = 'https://apijkn.bpjs-kesehatan.go.id/vclaim-rest/rencana_kontrol/list_rencana_kontrol/bulan/'.date('m').'/tahun/'.date('y').'/nokartu/'.$no.'/filter/2';

        $request = array();
        $data = array('no_kartu' => $no, 'response' => '0', 'message' => 'tidak terkoneksi ke service bpjs.');
        
        // cek server
        $is_up = @get_headers($url_get,1);
        if (empty($is_up)) {
            return $data;
            exit;
        }
        
        $header_vclaim = generate_header_sep();
        try { 
        	// $request = requests::get($url_get, $header_vclaim);
        	$params = array(
					'type' => 'get',
					'url' => $url_get,
					'header' => $header_vclaim,
					'data' => '',
					'convert_header' => true
				);

			$request = curl_native($params);
        } catch (exception $e) {}

        if (!empty($request->body)) {
            $res_rujukan = json_decode($request->body);
            if (!empty($res_rujukan->response)) {
            	$res_rujukan->response = decryptLzstring($res_rujukan->response,$header_vclaim);
            }
            
            if (!empty($res_rujukan->response->list)) {
            	$data = $res_rujukan->response->list;
            } else {
                $data['message'] = !empty($res_rujukan->metaData->message) ? $res_rujukan->metaData->message : 'Tidak terkoneksi dengan server BPJS....';
            }
        }
        return $data;
    }
}

if( !function_exists('send_antrean_bpj_sparam_sep') )
{
	function send_antrean_bpj_sparam_sep($param='') {
        $ci = & get_instance();
		$ci->load->helper('webservice');
		$ci->load->model('registrasi/reg_rawat_jalan_model');
		// $ci->load->library('rest');
		// requests::register_autoloader();

        $res = $ci->reg_rawat_jalan_model->get_param_tambah_antrean_online_sebelum_create_sep($param);

        if (!empty($param['rujukan']['no_rujukan'])) {
			$rujukan = cek_no_rujukan_pcare($param['rujukan']['no_rujukan'],'norujukan');
        }

		//{1 (rujukan fktp), 2 (rujukan internal), 3 (kontrol), 4 (rujukan antar rs)}
		$jenis_kunjungan_antrean = (!empty($rujukan->faskes) && $rujukan->faskes == '1') ? 1 : 4;
		$jenis_kunjungan_antrean = !empty($param['skdp']['no_surat']) ? 3 : $jenis_kunjungan_antrean;

		$no_mr = !empty($param['no_mr']) ? $param['no_mr'] : '';
		$kode_poli_rs = !empty($param['data_rs']['kode_poli']) ? $param['data_rs']['kode_poli'] : '';
		$nik = !empty($param['data_rs']['nik']) ? $param['data_rs']['nik'] : '';
		$kodebooking = !empty($param['data_rs']['kodebooking']) ? $param['data_rs']['kodebooking'] : '';
		$tgl_periksa = !empty($param['tgl_sep']) ? $param['tgl_sep'] : date('y-m-d');
		$ret = array();

		if (!empty($no_mr)) {
			$kodebooking = !empty($kodebooking) ? $kodebooking : substr(str_replace('-', '', $tgl_periksa), 2) . $kode_poli_rs.$no_mr;
			$kodebooking = !empty($res->kode_booking) ? $res->kode_booking : $kodebooking;

			$param_antrean = array(
				"kodebooking" => $kodebooking,
				"jenispasien" => !empty($param['rujukan']['no_rujukan']) ? 'jkn' : 'non jkn',
				"nomorkartu" => !empty($param['no_kartu']) ? $param['no_kartu'] : '',
				"nik" => !empty($res->nik_pasien) ? $res->nik_pasien : $nik,
				"nohp" => (!empty($param['no_telp']) && $param['no_telp'] !== '-') ? $param['no_telp'] : '0000000000',
				"kodepoli" => !empty($param['poli']['tujuan']) ? $param['poli']['tujuan'] : '',
				"namapoli" => !empty($res->namapoli) ? $res->namapoli : '-',
				"pasienbaru" => !empty($param['no_mr']) ? 0 : 1,
				"norm" => !empty($param['no_mr']) ? $param['no_mr'] : '',
				"tanggalperiksa" => !empty($param['tgl_sep']) ? $param['tgl_sep'] : '',
				"kodedokter" => !empty($param['dpjp_layan']) ? $param['dpjp_layan'] : '',
				"namadokter" => !empty($res->namadokter) ? $res->namadokter : '',
				"jampraktek" => !empty($res->jampraktek) ? $res->jampraktek : '08:00-16:00',
				"jeniskunjungan" => $jenis_kunjungan_antrean,
				"nomorreferensi" => !empty($param['skdp']['no_surat']) ? $param['skdp']['no_surat'] : $param['rujukan']['no_rujukan'],
				"nomorantrean" => !empty($res->nomorantrean) ? $res->nomorantrean : '',
				"angkaantrean" => !empty($res->nomorantrean) ? intval($res->nomorantrean) : '',
				"estimasidilayani" => !empty($res->estimasidilayani) ? ($res->estimasidilayani + 3600000) : '',
				"sisakuotajkn" => (!empty($res->sisakuotajkn) && $res->sisakuotajkn > 0) ? $res->sisakuotajkn : 0,
				"kuotajkn" => !empty($res->kuotajkn) ? $res->kuotajkn : 0,
				"sisakuotanonjkn" => (!empty($res->sisakuotanonjkn) && $res->sisakuotanonjkn > 0) ? $res->sisakuotanonjkn : 0,
				"kuotanonjkn" => !empty($res->kuotanonjkn) ? $res->kuotanonjkn : 0,
				"keterangan" => "peserta harap 30 menit lebih awal guna pencatatan administrasi.",
				"internal" => !empty($param['internal'])? $param['internal']: array()
			);
			
			$ret = tambah_antrian_bpjs($param_antrean);
		}

		return $ret;
    }
}

if( !function_exists('date_to_miliseconds') )
{
	function date_to_miliseconds($date="") {
		$d = DateTime::createFromFormat(
		    'y-m-d h:i:s',
		    $date,
			new DateTimeZone(DEFAULT_TIMEZONE)
		);

		if ($d === false) {
		    die("incorrect date string");
		} else {
		    $second = $d->getTimestamp();
		    $milliseconds = $second * 1000;
		    return $milliseconds;
		}
	}
}

if( !function_exists('curl_native') )
{
	function curl_native($params=array()){
		// $params = array(
		// 	'type' => 'get',
		// 	'url' => '',
		// 	'header' => array(),
		// 	'data' => '',
		// 	'convert_header' => true
		// );

		$header = !empty($params['header']) ? $params['header'] : '';
		if (!empty($params['header']) && $params['convert_header']) {
			$header = array();
			foreach ($params['header'] as $key => $val) {
				$header[] = $key.':'.$val;
			}
		}
		$curl = curl_init();
		$response = new stdClass();

		$options = array(
			CURLOPT_URL => $params['url'],
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => $params['type'],
			CURLOPT_HTTPHEADER => $header,
		);

		if (!empty($params['data'])) {
			$options[CURLOPT_POSTFIELDS] = $params['data'];
		}

		curl_setopt_array($curl, $options);

		$response->body = curl_exec($curl);

		curl_close($curl);

		return $response;
    }
}

if( !function_exists('create_sep') )
{
	function create_sep($param='') {
		$ret = array("meta_data"=>array("code"=>"201","message"=>"terjadi kesalahan sistem"),"response"=>null);
		$ret = json_decode(json_encode($ret), false);
		if (DISABLE_CREATE_SEP_VCLAIM) {
			$ret['message'] = 'silakan hubungi administrator untuk mengaktifkan fitur cetak sep';
			return $ret;
			exit;
		}
        $ci = & get_instance();
		// $ci->load->library('rest');
		$ci->load->helper('webservice_helper');
		// requests::register_autoloader();

        $data_sep = (!empty($param['data_sep'])) ? $param['data_sep'] : '';
        $noreg = (!empty($param['noreg'])) ? $param['noreg'] : '';
        $userid = (!empty($param['userid'])) ? $param['userid'] : 1;
        $url_sep = VCLAIM_BPJS_API_V2.'sep/2.0/insert';
        $data_json_sep['request'] = !empty($data_sep['data']) ? $data_sep['data'] : '';
        $json_sep = json_encode($data_json_sep);

        $antrol = send_antrean_bpj_sparam_sep($data_sep['data']['t_sep']);

        try {
            $header_vclaim = generate_header_sep('application/x-www-form-urlencoded');
            // $response = requests::post($url_sep, $header_vclaim, $json_sep);
            $params = array(
					'type' => 'post',
					'url' => $url_sep,
					'header' => $header_vclaim,
					'data' => $json_sep,
					'convert_header' => true
				);

			$response = curl_native($params);

            if (!empty($response->body)) {
                $decoded_res = json_decode($response->body);
                $decoded_res->response = decryptLzstring($decoded_res->response,$header_vclaim);
                $response->body = $decoded_res;
            }
            log_ws_to_db(array(
                'tipe_request' => 'post',
                'url' => $url_sep,
                'fungsi_server' => 'create_sep application_helper line '.__line__,
                'fungsi_client' => 'create_sep',
                'parameter_kirim' => $json_sep,
                'response' => json_encode($response),
                'user' => $userid,
            ));

            $ret = $response->body;
        } catch (exception $e) {
            log_ws_to_db(array(
                'tipe_request' => 'post',
                'url' => $url_sep,
                'fungsi_server' => 'create_sep application_helper line '.__line__,
                'fungsi_client' => 'create_sep error',
                'parameter_kirim' => $json_sep,
                'response' => json_encode($e),
                'user' => $userid,
            ));
            $ret = array("metaData"=>array("code"=>"201","message"=>"Terjadi kesalahan sistem"),"response"=>null);
        }
        return $ret;
    }
}

if( !function_exists('build_data_sepbpjs') )
{
	function build_data_sepbpjs($params=array())
	{
		$log = array();
		if (!empty($params['data_sep'])) {
			$no_kartu = $params['data_sep']['data']['t_sep']['no_kartu'];
			$no_rujukan = $params['data_sep']['data']['t_sep']['rujukan']['no_rujukan'];
			$poli_tujuan_sep = $params['data_sep']['data']['t_sep']['poli']['tujuan'];
			$dpjp_layan = $params['data_sep']['data']['t_sep']['dpjp_layan'];
		}

		if (!empty($no_kartu) && !empty($no_rujukan)) {
			//cek history sep terbit 2 bulan ke belakang yang menggunakan nomor rujukan yang dipakai hari ini
			$sep_surat_kontrol = '';
			$no_surat_kontrol = '';
			$sep_dengan_rujukan_sama_hari_ini = '';
			$get_list_sep = get_list_sepbpjs(array('no_kartu'=>$no_kartu));
			if (!empty($get_list_sep['response'])) {
				foreach ($get_list_sep['response'] as $key => $val) {
					if ($val->ppk_pelayanan == MPPKRS_NAMA_BPJS) {
						if ($val->no_rujukan == $no_rujukan && $val->tgl_sep == date('y-m-d')) {
							$sep_dengan_rujukan_sama_hari_ini = $val;
						}
						if ($val->no_rujukan == $no_rujukan && $val->poli_tuj_sep == $poli_tujuan_sep && $val->tgl_sep != date('y-m-d')) {
							$sep_surat_kontrol = $val->no_sep;
							$log[] = 'dapat sep lampau';
							break;
						}
					}
				}
			}

			if (!empty($sep_surat_kontrol)) {
				//jika nomor rujukan sudah pernah terbit sep, cari surkonnya
				if (empty($no_surat_kontrol)){
					$params_get_surkon_bulan_ini = array(
						'no_kartu' => $no_kartu,
						'modul_pengirim' => 'irj_loket',
						'bulan' => date('m'),
						'tahun' => date('y'),
						'format_filter' => '2'
					);
					$get_list_surat_kontrol = $this->get_list_surat_kontrol_bpjs($params_get_surkon_bulan_ini);

					if (!empty($get_list_surat_kontrol['response'])) {
						foreach ($get_list_surat_kontrol['response'] as $key => $val) {
							if ($val->no_sep_asal_kontrol == $sep_surat_kontrol) {
								$no_surat_kontrol = !empty($val->no_surat_kontrol) ? $val->no_surat_kontrol : '';
								$dpjp_tujuan_surat_kontrol = !empty($val->kode_dokter) ? $val->kode_dokter : '';
								$poli_tujuan_surat_kontrol = $poli_tujuan_sep;
								$tgl_surat_kontrol = !empty($val->tgl_rencana_kontrol) ? $val->tgl_rencana_kontrol : '';
								$log[] = 'dapat surkon bulan ini';
								break;
							}
						}
					}
				}

				if (empty($no_surat_kontrol)){
					$params_get_surkon_bulan_depan = array(
						'no_kartu' => $no_kartu,
						'modul_pengirim' => 'irj_loket',
						'bulan' => date("m", strtotime("+1 month", strtotime(date('y-m-01')))),
						'tahun' => date("y", strtotime("+1 month", time())),
						'format_filter' => '2'
					);
					$get_list_surat_kontrol = $this->get_list_surat_kontrol_bpjs($params_get_surkon_bulan_depan);

					if (!empty($get_list_surat_kontrol['response'])) {
						foreach ($get_list_surat_kontrol['response'] as $key => $val) {
							if ($val->no_sep_asal_kontrol == $sep_surat_kontrol) {
								$no_surat_kontrol = !empty($val->no_surat_kontrol) ? $val->no_surat_kontrol : '';
								$dpjp_tujuan_surat_kontrol = !empty($val->kode_dokter) ? $val->kode_dokter : '';
								$poli_tujuan_surat_kontrol = $poli_tujuan_sep;
								$tgl_surat_kontrol = !empty($val->tgl_rencana_kontrol) ? $val->tgl_rencana_kontrol : '';
								$log[] = 'dapat surkon bulan depan';
								break;
							}
						}
					}
				}

				if (empty($no_surat_kontrol)){
					$params_get_surkon_bulan_depan = array(
						'no_kartu' => $no_kartu,
						'modul_pengirim' => 'irj_loket',
						'bulan' => date("m", strtotime("-1 month", strtotime(date('y-m-01')))),
						'tahun' => date("y", strtotime("-1 month", time())),
						'format_filter' => '2'
					);
					$get_list_surat_kontrol = $this->get_list_surat_kontrol_bpjs($params_get_surkon_bulan_depan);

					if (!empty($get_list_surat_kontrol['response'])) {
						foreach ($get_list_surat_kontrol['response'] as $key => $val) {
							if ($val->no_sep_asal_kontrol == $sep_surat_kontrol) {
								$no_surat_kontrol = !empty($val->no_surat_kontrol) ? $val->no_surat_kontrol : '';
								$dpjp_tujuan_surat_kontrol = !empty($val->kode_dokter) ? $val->kode_dokter : '';
								$poli_tujuan_surat_kontrol = $poli_tujuan_sep;
								$tgl_surat_kontrol = !empty($val->tgl_rencana_kontrol) ? $val->tgl_rencana_kontrol : '';
								$log[] = 'dapat surkon bulan kemarin';
								break;
							}
						}
					}
				}

				if (empty($no_surat_kontrol)){
					//jika nomor rujukan sudah terbit sep (bukan kunjungan pertama) dan surkon belum ada, buatkan surkon
					if (empty($dpjp_layan)) {
						$dokter_bridging_bpjs = $this->get_bridging_dpjpbpjs($poli_tujuan_sep,'',array('modul_pengirim'=>'irj_loket'));
						$this->log_ws_to_db(array(
							'tipe_request' => 'get',
							'url' => '',
							'fungsi_server' => 'get_bridging_dpjpbpjs reg_rawat_jalan.php line '.__line__,
							'fungsi_client' => 'get dokter spesialis bpjs',
							'parameter_kirim' => json_encode($poli_tujuan_sep),
							'response' => json_encode($dokter_bridging_bpjs),
							'user' => $this->session->userdata('userid'),
						));
						if (!empty($dokter_bridging_bpjs->meta_data->code) && $dokter_bridging_bpjs->meta_data->code == '200') {
							$dokter = !empty($dokter_bridging_bpjs->response->list) ? $dokter_bridging_bpjs->response->list : '';
							$dokter = $dokter[array_rand($dokter)];
							$dpjp_layan = $params['data_sep']['data']['t_sep']['dpjp_layan'] = $dokter->kode;
						}
					}
				}

				if (!empty($no_surat_kontrol)){
					if ($tgl_surat_kontrol != date('y-m-d')){
						/**
						 * update surat kontrol
						 * */
						$param_surat_kontrol = array(
							'no_surat_kontrol' => $no_surat_kontrol,
							'sep' => $sep_surat_kontrol,
							'kode_dokter_bpjs' => $dpjp_layan,
							'kode_poli_bpjs' => $poli_tujuan_sep,
							'tgl_rencana_kontrol' => date('y-m-d'),
							'modul_pengirim' => 'irj_loket'
						);

						$nomor_surat_kontrol_bpjs = $this->insert_rencana_kontrol_bpjs($param_surat_kontrol);
						$this->log_ws_to_db(array(
							'tipe_request' => 'get',
							'url' => '',
							'fungsi_server' => 'insert_rencana_kontrol_bpjs reg_rawat_jalan.php line '.__line__,
							'fungsi_client' => 'update rencana kontrol bpjs',
							'parameter_kirim' => json_encode($param_surat_kontrol),
							'response' => json_encode($nomor_surat_kontrol_bpjs),
							'user' => $this->session->userdata('userid'),
						));
					}

					$params['data_sep']['data']['t_sep']['tujuan_kunj'] = 2;
					$params['data_sep']['data']['t_sep']['skdp']['no_surat'] = $no_surat_kontrol;
					$params['data_sep']['data']['t_sep']['skdp']['kode_dpjp'] = $dpjp_tujuan_surat_kontrol;
					$params['data_sep']['data']['t_sep']['dpjp_layan'] = $dpjp_tujuan_surat_kontrol;
				} else {
					/**
					 * insert surat kontrol
					 * */
					$param_surat_kontrol = array(
						'sep' => $sep_surat_kontrol,
						'kode_dokter_bpjs' => $dpjp_layan,
						'kode_poli_bpjs' => $poli_tujuan_sep,
						'tgl_rencana_kontrol' => date('y-m-d'),
						'modul_pengirim' => 'irj_loket'
					);

					$nomor_surat_kontrol_bpjs = $this->insert_rencana_kontrol_bpjs($param_surat_kontrol);
					$this->log_ws_to_db(array(
						'tipe_request' => 'get',
						'url' => '',
						'fungsi_server' => 'insert_rencana_kontrol_bpjs reg_rawat_jalan.php line '.__line__,
						'fungsi_client' => 'insert rencana kontrol bpjs',
						'parameter_kirim' => json_encode($param_surat_kontrol),
						'response' => json_encode($nomor_surat_kontrol_bpjs),
						'user' => $this->session->userdata('userid'),
					));

					$params['data_sep']['data']['t_sep']['tujuan_kunj'] = 2;
					$params['data_sep']['data']['t_sep']['skdp']['no_surat'] = !empty($nomor_surat_kontrol_bpjs['response']->no_surat_kontrol) ? $nomor_surat_kontrol_bpjs['response']->no_surat_kontrol : '';
					$params['data_sep']['data']['t_sep']['skdp']['kode_dpjp'] = $dpjp_layan;
				}

				if (!empty($params['kode_poli_perujuk_bpjs']) && $params['kode_poli_perujuk_bpjs'] !== $poli_tujuan_sep) {
					// jika poli rujukan dan poli tujuan berbeda
					// cari kunjungan terakhir dengan no rujukan yang sama
					if (!empty($sep_dengan_rujukan_sama_hari_ini)) {
						$params['data_sep']['data']['t_sep']['assesment_pel'] = "4"; //sep baru akan sama dengan kemarin
					} else {
						$params['data_sep']['data']['t_sep']['assesment_pel'] = "2"; //sep baru
					}
				} else {
					$params['data_sep']['data']['t_sep']['assesment_pel'] = "2"; //sep baru
				}
			} else {				
				$params['data_sep']['data']['t_sep']['tujuan_kunj'] = 0;
				$params['data_sep']['data']['t_sep']['skdp']['no_surat'] = '';
				$params['data_sep']['data']['t_sep']['skdp']['kode_dpjp'] = '';
			}

			$params['log'] = $log;
		}
		$ret = !empty($params['data_sep']) ? $params['data_sep'] : $params;
		return $ret;
	}
}

if(!function_exists('get_list_sepbpjs')) {
    function get_list_sepbpjs($params = array()) {
		$ci = & get_instance();
        // $ci->load->library('rest');
        // requests::register_autoloader();
        $ret = array(
            'response'=> null,
            'message'=> 'parameter yang dikirim tidak valid!'
        );
        if (!empty($params['no_kartu'])) {
            $modul_pengirim = !empty($params['modul_pengirim']) ? $params['modul_pengirim'] : '';
            $url_ws_vclaim_active = (in_array($modul_pengirim, MODULE_YG_SUDAH_VCLAIM_V2)) ? VCLAIM_BPJS_API_V2 : VCLAIM_BPJS_API;

            $tanggal_awal = date("y-m-d", strtotime("-2 month", time()));
            $tanggal_awal = !empty($param['tgl_awal']) ? $param['tgl_awal'] : $tanggal_awal;
            $tanggal_akhir = date("y-m-d");

            $no_kartu = $params['no_kartu'];

            $url = $url_ws_vclaim_active. "/monitoring/histori_pelayanan/no_kartu/$no_kartu/tgl_mulai/$tanggal_awal/tgl_akhir/$tanggal_akhir";
            $is_up = @get_headers($url);
            
            if (!empty($is_up)) {

                $header_vclaim = generate_header_sep('application/x-www-form-urlencoded');
                // $response = requests::get($url, $header_vclaim);

				$params = array(
					'type' => 'get',
					'url' => $url,
					'header' => $header_vclaim,
					'data' => '',
					'convert_header' => true
				);

				$response = curl_native($params);
                
                if (vclaim_bpjs_version == 2 || in_array($modul_pengirim, MODULE_YG_SUDAH_VCLAIM_V2)) {
                    if (!empty($response->body)) {
                        $decoded = json_decode($response->body);

                        $decoded->response = decrypt_lzstring($decoded->response,$header_vclaim);
                        $response->body = json_encode($decoded);
                    }
                }
                $decoded_res = json_decode($response->body);

                if (!empty($decoded_res->meta_data->code) && $decoded_res->meta_data->code == '200') {
                    $ret['response'] = $decoded_res->response->histori;
                    $ret['message'] = "";
                } else {
                    $ret['response'] = $decoded_res;
                    $ret['message'] = !empty($decoded_res->meta_data->message) ? $decoded_res->meta_data->message : 'request ke server bpjs gagal';
                }
            } else {
                $ret['message'] = 'tidak terkoneksi dengan server bpjs.';
            }

            $userid = (!empty($param['userid'])) ? $param['userid'] : 1;

            log_ws_to_db(array(
                'tipe_request' => 'get',
                'url' => $url,
                'fungsi_server' => 'get_list_surat_kontrol_bpjs application_helper line '.__line__,
                'fungsi_client' => 'get_list_surat_kontrol_bpjs',
                'parameter_kirim' => json_encode($params),
                'response' => json_encode($ret),
                'user' => $userid,
            ));
        }
        return $ret;
    }
}

if(!function_exists('get_list_surat_kontrol_bpjs')) {
    function get_list_surat_kontrol_bpjs($params = array()) {
		$ci = & get_instance();
        // $ci->load->library('rest');
        // requests::register_autoloader();
        $ret = array(
            'response'=> null,
            'message'=> 'parameter yang dikirim tidak valid!'
        );
        if (!empty($params['no_kartu'])) {
            $modul_pengirim = !empty($params['modul_pengirim']) ? $params['modul_pengirim'] : '';
            $url_ws_vclaim_active = (in_array($modul_pengirim, MODULE_YG_SUDAH_VCLAIM_V2)) ? VCLAIM_BPJS_API_V2 : VCLAIM_BPJS_API;

            // settin up params
            $bulan = !empty($params['bulan'])? $params['bulan']: date("m");
            $tahun = !empty($params['tahun'])? $params['tahun']: date("y");
            $no_kartu = $params['no_kartu'];
            $format_filter = !empty($params['format_filter'])? $params['format_filter']: '2'; //1: tanggal entri, 2: tanggal rencana kontrol

            $url = $url_ws_vclaim_active. "rencana_kontrol/list_rencana_kontrol/bulan/$bulan/tahun/$tahun/nokartu/$no_kartu/filter/$format_filter";
            $is_up = @get_headers($url);
            
            if (!empty($is_up)) {

                $header_vclaim = generate_header_sep('application/x-www-form-urlencoded');
                // $response = requests::get($url, $header_vclaim);

                $params = array(
					'type' => 'get',
					'url' => $url,
					'header' => $header_vclaim,
					'data' => '',
					'convert_header' => true
				);

				$response = curl_native($params);
                
                if (vclaim_bpjs_version == 2 || in_array($modul_pengirim, MODULE_YG_SUDAH_VCLAIM_V2)) {
                    if (!empty($response->body)) {
                        $decoded = json_decode($response->body);

                        $decoded->response = decrypt_lzstring($decoded->response,$header_vclaim);

                        $response->body = json_encode($decoded);
                    }
                }

                $decoded_res = json_decode($response->body);

                if (!empty($decoded_res->meta_data->code) && $decoded_res->meta_data->code == '200') {
                    $ret['response'] = $decoded_res->response->list;
                    $ret['message'] = "";
                } else {
                    $ret['response'] = $decoded_res;
                    $ret['message'] = !empty($decoded_res->meta_data->message) ? $decoded_res->meta_data->message : 'request ke server bpjs gagal';
                }
            } else {
                $ret['message'] = 'tidak terkoneksi dengan server bpjs.';
            }

            $userid = (!empty($param['userid'])) ? $param['userid'] : 1;

            log_ws_to_db(array(
                'tipe_request' => 'get',
                'url' => $url,
                'fungsi_server' => 'get_list_surat_kontrol_bpjs application_helper line '.__line__,
                'fungsi_client' => 'get_list_surat_kontrol_bpjs',
                'parameter_kirim' => json_encode($params),
                'response' => json_encode($ret),
                'user' => $userid,
            ));
        }
        return $ret;
    }
}

if(!function_exists('get_detail_surat_kontrol_bpjs')) {
    function get_detail_surat_kontrol_bpjs($params = array()) {
		$ci = & get_instance();
        // $ci->load->library('rest');
        // requests::register_autoloader();
        $ret = array(
            'response'=> null,
            'message'=> 'parameter yang dikirim tidak valid!'
        );
        if (!empty($params['no_surkon'])) {
            $modul_pengirim = !empty($params['modul_pengirim']) ? $params['modul_pengirim'] : '';
            $url_ws_vclaim_active = (in_array($modul_pengirim, MODULE_YG_SUDAH_VCLAIM_V2)) ? VCLAIM_BPJS_API_V2 : VCLAIM_BPJS_API;

            $url = $url_ws_vclaim_active. "rencana_kontrol/no_surat_kontrol/".$params['no_surkon'];
            $is_up = @get_headers($url);
            
            if (!empty($is_up)) {

                $header_vclaim = generate_header_sep('application/x-www-form-urlencoded');
                // $response = requests::get($url, $header_vclaim);
                $params = array(
					'type' => 'get',
					'url' => $url,
					'header' => $header_vclaim,
					'data' => '',
					'convert_header' => true
				);
				$response = curl_native($params);
                
                if (vclaim_bpjs_version == 2 || in_array($modul_pengirim, MODULE_YG_SUDAH_VCLAIM_V2)) {
                    if (!empty($response->body)) {
                        $decoded = json_decode($response->body);

                        $decoded->response = decrypt_lzstring($decoded->response,$header_vclaim);

                        $response->body = json_encode($decoded);
                    }
                }

                $decoded_res = json_decode($response->body);

                if (!empty($decoded_res->meta_data->code) && $decoded_res->meta_data->code == '200') {
                    $ret['response'] = $decoded_res->response;
                    $ret['message'] = "";
                } else {
                    $ret['response'] = $decoded_res;
                    $ret['message'] = !empty($decoded_res->meta_data->message) ? $decoded_res->meta_data->message : 'request ke server bpjs gagal';
                }
            } else {
                $ret['message'] = 'tidak terkoneksi dengan server bpjs.';
            }

            $userid = (!empty($param['userid'])) ? $param['userid'] : 1;

            log_ws_to_db(array(
                'tipe_request' => 'get',
                'url' => $url,
                'fungsi_server' => 'get_detail_surat_kontrol_bpjs application_helper line '.__line__,
                'fungsi_client' => 'get_detail_surat_kontrol_bpjs',
                'parameter_kirim' => json_encode($params),
                'response' => json_encode($ret),
                'user' => $userid,
            ));
        }
        return $ret;
    }
}

if( !function_exists('cek_sep') )
{
	function cek_sep($nomor=''){
		$ci = & get_instance();
		// $ci->load->library('rest');
		// requests::register_autoloader();

		$ret = array("meta_data"=>array("code"=>"201","message"=>"terjadi kesalahan sistem"),"response"=>null);
        if (!empty($nomor)) {
        	$url_get = VCLAIM_BPJS_API."sep/".$nomor;

            $header_vclaim = generate_header_sep();
            // $request = requests::get($url_get, $header_vclaim);
            $params = array(
					'type' => 'get',
					'url' => $url_get,
					'header' => $header_vclaim,
					'data' => '',
					'convert_header' => true
				);

			$request = curl_native($params);
            if (!empty($request->body)) {
                $ret = json_decode($request->body);
                if (!empty($ret->response)) {
                    $ret->response = decrypt_lzstring($ret->response,$header_vclaim);
                }
            }
        }
        return $ret;
    }
}

if (!function_exists('get_ref_agama')) {
	function get_ref_agama($ret_print = 'echo', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('emr/emr_model');
		$list_agama = $ci->emr_model->get_by('ref_agama', "rag_isaktif = '1'", false, array('sort_by' => array('rag_nourut' => 'asc')));
		if ($list_agama) {
			foreach ($list_agama as $value) {
				$ret['assoc'][$value->rag_kode] = $value->rag_nama;
				$ret['array'][] = $value->rag_nama;
			}
		} else {
			$ret['assoc'] = array();
			$ret['array'] = array();
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}
}

if (!function_exists('get_ref_pekerjaan')) {
	function get_ref_pekerjaan($ret_print = 'echo', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('emr/emr_model');
		$list_pekerjaan = $ci->emr_model->get_by('ref_pekerjaan', "rpk_isaktif = '1'", false, array('sort_by' => array('rpk_nourut' => 'asc')));
		if ($list_pekerjaan) {
			foreach ($list_pekerjaan as $value) {
				$ret['assoc'][$value->rpk_kode] = $value->rpk_nama;
				$ret['array'][] = $value->rpk_nama;
			}
		} else {
			$ret['assoc'] = array();
			$ret['array'] = array();
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}
}

if (!function_exists('get_ref_provinsi')) {
    function get_ref_provinsi($ret_print = 'echo', $ret_type = 'array') {
        $ci = & get_instance();
        $db = $ci->load->database('postgre', true);
        $qry = $db->select('rpr_kode, rpr_nama')
                  ->from('ref_propinsi')
                  ->where('rpr_isaktif', '1')
                  ->order_by('rpr_nama', 'asc')
                  ->get();
        $ret = array('assoc' => array(), 'array' => array());
        if ($qry && $qry->num_rows() > 0) {
            foreach ($qry->result() as $value) {
                $ret['assoc'][$value->rpr_kode] = $value->rpr_nama;
                $ret['array'][] = $value->rpr_nama;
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

if (!function_exists('get_ref_kabupaten')) {
    function get_ref_kabupaten($param = array(), $ret_print = 'echo', $ret_type = 'array') {
        $ci = & get_instance();
        $db = $ci->load->database('postgre', true);
        $db->select('rko_kode, rko_nama')
           ->from('ref_kotakab')
           ->where('rko_isaktif', '1');
        if (!empty($param) && !empty($param['kode_provinsi'])) {
            $db->where('ref_propinsi_rpr_kode', $param['kode_provinsi']);
        }
        $db->order_by('rko_nama', 'asc');
        $qry = $db->get();
        $ret = array('assoc' => array(), 'array' => array());
        if ($qry && $qry->num_rows() > 0) {
            foreach ($qry->result() as $value) {
                $ret['assoc'][$value->rko_kode] = $value->rko_nama;
                $ret['array'][] = $value->rko_nama;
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

if (!function_exists('get_ref_kecamatan')) {
	function get_ref_kecamatan($param = array(), $ret_print = 'echo', $ret_type = 'array') {
		$ci = & get_instance();
		$ci->load->model('emr/emr_model');
		$where = "rkc_isaktif = '1'";
		if (!empty($param)) {
			if (!empty($param['kode_kabupaten'])) {
				$where .= " and ref_kotakab_rko_kode = '" . $param['kode_kabupaten'] . "'";
			}
		}
		$list_kecamatan = $ci->emr_model->get_by('ref_kecamatan', $where, false);
		if ($list_kecamatan) {
			foreach ($list_kecamatan as $value) {
				$ret['assoc'][$value->rkc_kode] = $value->rkc_nama;
				$ret['array'][] = $value->rkc_nama;
			}
		} else {
			$ret['assoc'] = array();
			$ret['array'] = array();
		}
		if($ret_print == 'echo') {
			echo json_encode($ret[$ret_type]);
		}
		else {
			return $ret[$ret_type];
		}
	}
}

if (!function_exists('send_push_fcm_notif_single')) {
	function send_push_fcm_notif_single($fcm_token, $title, $message, $deeplink = null, $id = null, $action = null) {
		return send_push_fcm_notif($fcm_token, $title, $message, $deeplink, $id, $action);
	}
}

if (!function_exists('send_push_fcm_notif_multi')) {
	function send_push_fcm_notif_multi($registration_ids, $title, $message, $deeplink = null, $id = null, $action = null) {
		return send_push_fcm_notif($registration_ids, $title, $message, $deeplink, $id, $action);
	}
}

if (!function_exists('send_push_fcm_notif')) {
	function send_push_fcm_notif($fcm_token, $title, $message, $deeplink = null, $id = null, $action = null) {  
	/**
	 * sample deeplink
	 * 
		e-sign deeplink : 
		- list eprens://esign
		- details :eprens://esign?id={id_esign}&link={link_url}
	 * 
	 * */

		$result = array();
		$url = eprens_fcm_notif_url;
		$header = [
			'authorization: '.eprens_fcm_notif_auth,
			'content-type: application/json'
		];

		$notification = [
			'title' =>$title,
			'body' => $message
		];

		$extra_notification_data = [
			"title" =>$title,
			"body" => $message,
			"message" => $notification,
			"id" => $id,
			'action' => $action,
			"deeplink" => $deeplink
		];

		if(!empty($fcm_token)){
			if(is_array($fcm_token)){
				$fcm_notification = [
					'registration_ids' => $fcm_token,
					'notification' => $notification,
					'data' => $extra_notification_data
				];
			}else{
				$fcm_notification = [
					'to' => $fcm_token,
					'notification' => $notification,
					'data' => $extra_notification_data
				];	
			}

			try {
				$ch = curl_init();
				curl_setopt($ch, CURLOPT_URL, $url);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
				curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
				curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'post');
				curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcm_notification));
				curl_setopt($ch, CURLOPT_HTTPHEADER, $header);

				$result['response'] = curl_exec($ch);    
				curl_close($ch);
			} catch (exception $e) {
				$result['error'] = $e->get_message();
				$result['message'] = 'failed';
			}	
		}else{
			$result['message'] = 'empty to token';
		}
		
		return $result;
	}
}

if (!function_exists('get_fcm_token_pegawai')) {
	function get_fcm_token_pegawai($kode, $is_residen = 0){
		$ci = & get_instance();
		$ci->load->model('main_model');

		$auth = null;
		if(!empty($kode) && $is_residen == 0){
			$where_auth = array(
				'mst_pegawai_mpg_kode' => $kode,
				'man_is_daftar' => '1',
				'man_is_batal' => '0'
			);
			$auth = $ci->main_model->get_by('mst_autentifikasi_android', $where_auth, true);    
		}else if(!empty($kode) && $is_residen == 1){
			$where_auth = array(
				'mst_peg_resident_mpres_kode' => $kode,
				'man_is_daftar' => '1',
				'man_is_batal' => '0'
			);
			$auth = $ci->main_model->get_by('mst_autentifikasi_android', $where_auth, true);    
		}
		$fcm_token = !empty($auth) && !empty($auth->man_fcm_token)?$auth->man_fcm_token:'';
		return $fcm_token;
	}
}

if (!function_exists('get_data_fcm_token_pegawai')) {
	function get_data_fcm_token_pegawai($kode, $is_residen = 0){
		$ci = & get_instance();
		$ci->load->model('main_model');

		$auth = null;
		if(!empty($kode) && $is_residen == 0){
			$where_auth = array(
				'mst_pegawai_mpg_kode' => $kode,
				'man_is_daftar' => '1',
				'man_is_batal' => '0'
			);
			$auth = $ci->main_model->get_by('mst_autentifikasi_android', $where_auth, true);    
		}else if(!empty($kode) && $is_residen == 1){
			$where_auth = array(
				'mst_peg_resident_mpres_kode' => $kode,
				'man_is_daftar' => '1',
				'man_is_batal' => '0'
			);
			$auth = $ci->main_model->get_by('mst_autentifikasi_android', $where_auth, true);    
		}
		return $auth;
	}
}

if (!function_exists('guidv4')) {
	function guidv4($data = null) {
	    // generate 16 bytes (128 bits) of random data or use the data passed into the function.
	    $data = $data ?? random_bytes(16);
	    assert(strlen($data) == 16);

	    // set version to 0100
	    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
	    // set bits 6-7 to 10
	    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

	    // output the 36 character uuid.
	    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
	}
}

if (!function_exists('send_push_notif_fcm_eprens')) {
	function send_push_notif_fcm_eprens($data_pegawai = array(), $title = '', $body_message = '', $kategory = '', $notif_type = '1', $deeplink = null, $link_url = null, $emergency = 0) {
	/**
	 * $data_pegawai = array(
	 * 	array('kode' => '1010', 'is_residen' => '0'),
	 *  array('kode' => '1020', 'is_residen' => '1'),
	 * );
	 * 
	 * kategory -> diambil data kategori di db simetris_aut kategori notifikasi
	 * tipe_notif -> 1=notif saja, 2= notif dengan deeplink, 3= notif dengna ulr open webview
	 * 
		e-sign deeplink : 
		- list eprens://esign
		- details :eprens://esign?id={id_esign}&link={link_url}
	 * 
	 * untuk deeplink atau ulr silahkan koordinasi dengan programmer android
	 * 
	 * */

		$result = array();
		if(is_server_training != '1'){
			if(!empty($data_pegawai) && is_array($data_pegawai)){
				$data_notif_code = array();
				$fcm_tokens = array();
				$ci = & get_instance();
				$ci->load->model('api/app_mobile_model');
				
				foreach ($data_pegawai as $pegawai) {
					$kode_pegawai = isset($pegawai['kode'])?$pegawai['kode']:'';
					$is_residen = isset($pegawai['is_residen'])?$pegawai['is_residen']:'0';
					$tipe_pegawai = "pegawai";
					if($is_residen == '1'){
						$tipe_pegawai = "residen";
					}
					$data_token = get_data_fcm_token_pegawai($kode_pegawai, $is_residen);
					$fcm_token = null;
					$platform = null;
					if(!empty($data_token)){
						$fcm_token = !empty($data_token) && !empty($data_token->man_fcm_token)?$data_token->man_fcm_token:'';
						$platform = !empty($data_token) && !empty($data_token->man_platform)?$data_token->man_platform:'';
					}
					if(!empty($fcm_token)){
						$fcm_tokens[] = $fcm_token;
						try {
							$notif_code = guidv4();
							$new_notif = array(
								'notif_code' => $notif_code,
								'notif_app_code' => eprens_app_code,
								'notif_notifcat_code' => $kategory,
								'notif_destination' => $fcm_token,
								'notif_title' => $title,
								'notif_body' => $body_message,
								'notif_type' => $notif_type,
								'notif_deeplink' => $deeplink,
								'notif_url' => $link_url,
								// 'notif_read' => '',
								// 'notif_read_datetime' => '',
								// 'notif_saved' => '',
								// 'notif_delete' => '',
								// 'notif_delete_datetime' => '',
								'notif_account_id' => $kode_pegawai,
								'notif_account_type' => $tipe_pegawai,
								'notif_emergency' => $emergency,
								'notif_platform' => $platform
							);
							$ci->app_mobile_model->add_notifikasi($new_notif);

							$data_notif_code[] = $notif_code;

						} catch (exception $e) {
							$result['log'][] = $e->get_message();
						}
					}else{
						$result['data_pegawai'][$kode_pegawai] = "tidak ditemukan token fcm";
					}
				}

				if(!empty($data_notif_code)){
					$result['log'][] = $data_notif_code;

					try {
						$url = ws_push_notif_fcm."/services/notifikasi_sender/send_notif";

						$new_post_data = array(
							'notif_codes' => $data_notif_code
						);

						$ch = curl_init($url);

						curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
						curl_setopt($ch, CURLOPT_POST, true);
						curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($new_post_data));
						curl_setopt($ch, CURLOPT_HTTPHEADER, array(
						    "accept: application/json"
						));

						$response = curl_exec($ch);
						if (curl_errno($ch)) {
							$result['log'][] = $curl_error($ch);
						} else {
						    $http_code = curl_getinfo($ch, curlinfo_http_code);

						    $result['log'][] = ($http_code === 200) ? 'berhasil push' : 'gagal push';
						}
						
						curl_close($ch);
					} catch (exception $e) {
						$result['log'][] = $e->get_message();
						$result['message'] = 'failed';
					}
				}
			}else{
				$result['message'] = 'empty data';
			}
			$result['log'][] = $data_pegawai;
		}else{
			$result['message'] = 'tidak kirim notif kecuali server production';
		}
		return $result;
	}
}

if(!function_exists('is_roman_numeral')) {
	function is_roman_numeral($s) {
		// regular expression to match valid roman numerals
		$roman_numeral_pattern = "/^m{0,4}(cm|cd|d?c{0,3})(xc|xl|l?x{0,3})(ix|iv|v?i{0,3})$/";
		return preg_match($roman_numeral_pattern, strtoupper($s)) === 1;
	}
}

if(!function_exists('initcap_addr')) {
	function initcap_addr($string = "") {
		if(empty($string)) {
			return "";
		}

		$words = explode(' ', $string);

		foreach ($words as &$word) {
			if (is_roman_numeral($word)) {
				$word = strtoupper($word);
			}
		}
		return implode(' ', $words);
	}
}
if(!function_exists('format_to_several_digit')) {
	/**
	 * mengubah format titik menjadi koma, support max number of decimal digit
	 *
	 * @param float $nilai_terformat nilai yang akan diformat
	 * @param boolean $dengan_useless_nol apakah akan menambahkan nol dibelakang koma untuk memenuhi $jumlah_digit
	 * @param boolean $not_only_float ketika $dengan_useless_nol = true maka bisa diterapkan hanya ke type float saja
	 * @param integer $jumlah_digit jumlah digit setelah koma
	 * @return string nilai yang telah diformat
	 */
	function format_to_several_digit($nilai_terformat, $dengan_useless_nol = true, $not_only_float= true, $jumlah_digit = 3) {
		if($dengan_useless_nol){
			if($not_only_float){
				return number_format($nilai_terformat, $jumlah_digit, ',', '');
			}else{
				$is_float_nilai_terformat = filter_var($nilai_terformat, filter_validate_float);
				if($is_float_nilai_terformat){
					return number_format($nilai_terformat, $jumlah_digit, ',', '');
				}
				else{
					return $nilai_terformat;
				}
			}
		}
		else{
			// round ke 3 desimal jika ada lebih dari 3 desimal
			// fungsi round akan membulatkan angka ke desimal terdekat yang ditentukan.
			// misal: 12.34567 menjadi 12.346
			//        12.3 menjadi 12.3
			//        12.34 menjadi 12.34
			//        12.0 menjadi 12
			$rounded = round($nilai_terformat, $jumlah_digit);

			// konversi ke string untuk mencari jumlah desimal aktual setelah pembulatan
			$parts = explode('.', (string)$rounded);
			$decimal_digits = isset($parts[1]) ? strlen($parts[1]) : 0;

			// tentukan jumlah desimal untuk number_format
			// jika jumlah desimal setelah round <= 2, gunakan jumlah desimal tersebut.
			// jika > 2 (artinya 3, karena kita round ke 3), gunakan 3.
			$final_decimals = min($jumlah_digit, $decimal_digits);

			// format dengan number_format
			return number_format($rounded, $final_decimals, ',', '');
		}
	}
}	
