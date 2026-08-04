<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

	// ref -> http://lprng.sourceforge.net/distrib/resources/ppd/epson.htm
	public $_format_printer = array();
	public $modul_privileges = array(
		'add' => 0,
		'edit' => 0,
		'delete' => 0,
		'view' => 0
	);

	public $data = [];

	function __construct() {
			parent::__construct();

			// CRITICAL: Load session library first before any session operations
			$this->load->library('session');

			if($this->input->get('profiling')){
			 $this->output->enable_profiler(true);
			}

			$request_from_simetris_net = $this->input->post('request_from_simetris_net');
			if(!empty($request_from_simetris_net) && $request_from_simetris_net == 1){
			$this->userid = USER_SISTEM;
			$this->session->set_userdata('userid',$this->userid);
			}
			
			$this->userid = $this->session->userdata('userid');
			if (empty($this->userid)) {
				if ($this->input->is_ajax_request()) {
					$this->output->set_status_header(412);
					exit();
				}

				$url = uri_string();
				if(IS_SIMETRISS_ONLINE){
					redirect('main/login_form?url=' . $url);
				}else{
					redirect('main/login?url=' . $url);
				}
			}

			$current_module = $this->router->fetch_module();
			// deprecated
			// by nanda widyatama, hanya digunakan saat migrasi php version
			/*
			$simrs7modules = array('uptd','sdm','forensik','gizi','main','logbook','akuntansi','keuangan','diklat_diklit','farmasi','registrasi','master','referensi','api','general','sys','pelayanan_penunjang','telemedicine','kasir','pelayanan','emr','askep','register','mutu','anggaran','pno','administrasi','homecare','rekam_medik','monitoring_cetak','cetak_ulang','aset','master','informasi','mutu','keselamatan_kerja'
			);
			
			if (ENVIRONMENT == 'production') {
				if (!in_array($current_module, $simrs7modules) && !$this->input->is_ajax_request()) {
					$params = $_SERVER['query_string']?"?".$_SERVER['query_string']:'';
					//redirect('http://simrs.uti/index.php/'.$this->router->uri->uri_string.$params);
				}
			}
			*/
			$this->load->model(array('activity_model', 'administrasi/master_model', 'main/main_model'));
			$this->load->helper(array('url', 'application'));


			
			// :bof redirect server
			// deprecated
			// by nanda widyatama, untuk redirect server sesuai dengan seting aplikasinya
			// $url_server = $this->activity_model->get_server_application();
			// if(!$url_server) 
			//   $url_server = base_url(); 
			// else 
			//   $url_server = prep_url($url_server);
			// $this->session->set_userdata('url_server', $url_server);
			// $this->config->set_item('base_url',$url_server);
			// $current_url = prep_url($_SERVER['server_name'].$_SERVER['request_uri']);
			// $valid_url = current_url();
			// if ($current_url != $valid_url) {
			//   redirect($valid_url);
			// }
			// :eof redirect server


			$params = array(
				':paksi' => '',
				':pdata' => '',
				':puser' => '',
				':pmodul' => '',
				':paplikasi' => '',
				':pissukses' => ''
			);
			//$this->activity_model->add_activity($params);

			if (empty($this->userid)) {
				// $url = str_replace('/' . $this->config->item('index_page') . '/', '', $_SERVER['request_uri']);
				$length = strlen($this->config->item('index_page'));
				$url = substr($_SERVER['request_uri'], strpos($_SERVER['request_uri'], $this->config->item('index_page') . '/') + $length + 1);

				$modules = explode('/', $url);
				if ($this->input->is_ajax_request()) {
					$this->output->set_status_header(412);
				} else if (!empty($modules[0]) && $modules[0] == 'anjungan') {
					redirect('anjungan/login');
				} else {
					if ($this->input->is_ajax_request()) {
						// by nanda w, belum diuji
						// $this->output->set_status_header(412, 'session invalid');
					} else {
						if(IS_SIMETRISS_ONLINE){
							redirect('main/login_form?url=' . $url);
						}else{
							redirect('main/login?url=' . $url);
						}
					}
				}
			} else if ($this->session->userdata('isresiden') == 1 && empty($this->session->userdata('kode_smf'))) {
				$user = $this->main_model->get_by('mst_user', "mu_userid = '$this->userid'", true);
				if (!empty($user->mst_peg_res_mpres_kode)) {
						$residen = $this->main_model->get_by('mst_peg_resident', "mpres_kode = '$user->mst_peg_res_mpres_kode'", true);
						if(!empty($residen)){
							$this->session->set_userdata('fullname_pegawai', $residen->mpres_nama);
							$this->session->set_userdata('is_smf', '1');
							$this->session->set_userdata('kode_smf', $residen->mst_smf_msmf_kode);
						}
				}
			}
			
			$modul_list = $this->session->userdata('modul_list');

			if(empty($modul_list) ){
				/* jika $modul_list sudah ada dari session, tidak perlu dilakukan query ulang dari database : by arifby */
				// OPTIMIZED: Pass user group_id to only load accessible modules (115 vs 490 = 76% smaller session!)
				$user_group_id = $this->session->userdata('usergroupid');
				$modul_list = $this->activity_model->get_modul_id_url_all($user_group_id);
				$this->session->set_userdata('modul_list',$modul_list);
			} else {
			}

			$cek_mdul = null;
			if(!empty($modul_list)){
				$uri = str_replace($this->config->item('index_page'), '', $_SERVER['path_info'] ?? '' );
				$i = 0;
				while($cek_mdul == null && $i < count($modul_list)){
					$row_modul = $modul_list[$i];
					if(trim($row_modul->mm_action) == $uri){
					$cek_mdul = $row_modul;
					}
					$i++;
				}
			}
			// $cek_mdul = $this->activity_model->get_modul_id_by_url(str_replace($this->config->item('index_page'), '', $_SERVER['path_info']));
			$modul_online = '1';
			$modul_id = '';
			$modul_name = '';
			if(!empty($cek_mdul)){
				$modul_online = $cek_mdul->mm_isallow_online;
				$modul_id = $cek_mdul->mm_modulid;
				$modul_name = !empty($cek_mdul->mm_nama) ? $cek_mdul->mm_nama : '';
			}

			$privileges = $this->session->userdata('privileges');
			$usergrouplist = $this->session->userdata('usergrouplist');
			if (!empty($usergrouplist) && empty($privileges)) {
				/* jika $privileges sudah ada dari session, tidak perlu dilakukan query ulang dari database : by ardhitya */
				$privileges = '';
				$usergrouplist = array_values(array_unique($usergrouplist));
				foreach ($usergrouplist as $lgkey => $lgval) {
					$privileges .= $this->master_model->get_group_priveleges($lgval);
				}
				$this->session->set_userdata('privileges',$privileges);
			}

			$isadmin = 0;
			if ($this->session->userdata('isadmin') == 1) {
				$isadmin = 1;
			}
			if (ENVIRONMENT === 'production') {
				if(IS_SIMETRISS_ONLINE){
					
					if ((strpos($privileges, $modul_id.'_v') === false && $modul_id > 201  && !in_array($modul_id,array('212','3904','3905', '3906'))) || (strpos($privileges, $modul_id.'_v') === true && $modul_online != '1')) {

					$data_rs = $this->main_model->get_data_rs();
					$menu['logo_rs'] = !empty($data_rs->mrs_file_logo) ? $data_rs->mrs_file_logo : '';
					$menu['nama_rs'] = !empty($data_rs->mrs_nama) ? $data_rs->mrs_nama : '';
					$menu['alamat_rs'] = !empty($data_rs->mrs_alamat) ? $data_rs->mrs_alamat : '';
					$menu['website_rs'] = !empty($data_rs->mrs_website) ? $data_rs->mrs_website : '';
					show_error('anda tidak diperkenankan membuka modul ini. silahkan hubungi administrator untuk keterangan lebih lanjut.',401,'ooppss...',$menu);
					}
				} else {
					if (strpos($privileges, $modul_id.'_v') === false && $modul_id > 201  && !in_array($modul_id,array('212','3904','3905', '3906')) && !$isadmin) {
					$data_rs = $this->main_model->get_data_rs();
					$menu['logo_rs'] = !empty($data_rs->mrs_file_logo) ? $data_rs->mrs_file_logo : '';
					$menu['nama_rs'] = !empty($data_rs->mrs_nama) ? $data_rs->mrs_nama : '';
					$menu['alamat_rs'] = !empty($data_rs->mrs_alamat) ? $data_rs->mrs_alamat : '';
					$menu['website_rs'] = !empty($data_rs->mrs_website) ? $data_rs->mrs_website : '';
					show_error('anda tidak diperkenankan membuka modul ini. silahkan hubungi administrator untuk keterangan lebih lanjut.',401,'ooppss...',$menu);
					}
				}
			}
			
			$this->session->set_userdata('modulid', $modul_id);
			$this->session->set_userdata('modulname', $modul_name);
			$this->modul_privileges = get_modul_privileges($modul_id);
			

		// CRITICAL: Close session immediately after all reads/writes to minimize lock time
		// This allows concurrent AJAX requests to proceed without waiting
		// session_write_close();
			$this->_format_printer = array(
				'initialize' => chr(27) . chr(64),
				'clear_buffer' => chr(127),
				'underline' => chr(27) . chr(45) . chr(49),
				'nounderline' => chr(27) . chr(45) . chr(48),
				'bold' => chr(27) . chr(69),
				'nobold' => chr(27) . chr(70),
				'italic' => chr(27) . chr(52),
				'noitalic' => chr(27) . chr(53),
				'emphasized' => chr(27) . chr(69),
				'noemphasized' => chr(27) . chr(70),
				'left' => chr(27) . chr(97) . chr(0),
				'center' => chr(27) . chr(97) . chr(1),
				'right' => chr(27) . chr(97) . chr(2),
				'cpi15' => chr(27) . chr(103),
				'cpi12' => chr(27) . chr(77),
				'cpi10' => chr(27) . chr(80),
				'doublewidth' => chr(27) . chr(87) . chr(49),
				'nodoublewidth' => chr(27) . chr(87) . chr(48),
				'superscript' => chr(27) . chr(83) . chr(48),
				'subscript' => chr(27) . chr(83) . chr(49),
				'return' => chr(13),
				'linefeed' => chr(10),
				'formfeed' => chr(12)
			);
			if (defined('activity_log') && ACTIVITY_LOG && !$this->input->is_ajax_request()) {
				if (!defined('activity_log_users') || empty(ACTIVITY_LOG_USERS) || in_array($this->userid, ACTIVITY_LOG_USERS) ) {
					$urls = array(
					'user_id' => $this->userid,
					'user_name' => $this->session->userdata('username'),
					'full_name' => $this->session->userdata('fullname'),
					'path' => $_SERVER['path_info'],
					'client_ip' => $_SERVER['remote_addr'],
					'server_ip' => $_SERVER['server_addr'],
					);
					log_message_custom('log', json_encode($urls), false, 'csv', 'user_activities', $this->userid.'_');
				}
			}

			//$this->activity_model->update_last_activity($this->session->userdata('userid'));
			// $this->main_model->update_last_activity_time($this->session->userdata('userid'));
	}

	public function render($page = '', $data = '', $menu = array(), $jq_validate_req = false, $manual_link = true) {
		$css = '';
		$css_panel_heading = '';
		$navcolor = $this->session->userdata('navcolor');
		$color = $this->master_model->get_nav_color($navcolor);
		if (!empty($data['page']) && $data['page'] == 'home') {
		$color = NAVBAR_DEFAULT_COLOR;
		}
		$color = explode('|', $color ?? '');
		if (!empty($color[0]) && !empty($color[1])) {
		if (!empty($color[3])) {
			$fontcolor = '#' . $color[0];
			$from_color = '#' . $color[1];
			$mid_color = '#' . $color[2];
			$to_color = '#' . $color[3];
			
			$css_script ='
				background-image: -moz-linear-gradient(top, ' . $from_color . ', ' . $mid_color . ' 50%, ' . $to_color . ');
				background-image: -webkit-linear-gradient(top, ' . $from_color . ', ' . $mid_color . ' 50%, ' . $to_color . ');
				background-image: -o-linear-gradient(top, ' . $from_color . ', ' . $mid_color . ' 50%, ' . $to_color . ');
				background-image: linear-gradient(to bottom, ' . $from_color . ', ' . $mid_color . ' 50%, ' . $to_color . ');
			';

			$css = '#topmenu .navbar-inner.navbar-header {'.$css_script.'}';
			$css_panel_heading = '.panel-nav-color>.panel-heading {' . $css_script .'}';

		} else if (!empty($color[2])) {
			$fontcolor = '#' . $color[0];
			$from_color = '#' . $color[1];
			$to_color = '#' . $color[2];
			$css_script = '
			background-image: -moz-linear-gradient(top, ' . $from_color . ', ' . $to_color . ');
			background-image: -webkit-linear-gradient(top, ' . $from_color . ', ' . $to_color . ');
			background-image: linear-gradient(to bottom, ' . $from_color . ', ' . $to_color . ');
			';
			$css = '#topmenu .navbar-inner.navbar-header {'.$css_script.'}';
			$css_panel_heading = '.panel-nav-color>.panel-heading {' . $css_script .'}';
			
		} else {
			$fontcolor = '#' . $color[0];
			$from_color = '#' . $color[1];
			$css_script = '
			background: '.$from_color.';
			';
			$css = '#topmenu .navbar-inner.navbar-header {'.$css_script.'}';
			$css_panel_heading = '.panel-nav-color>.panel-heading {' . $css_script .'}';
		}

		$css .= '
			.navbar .nav > li > a {
			color: ' . $fontcolor . ' !important;
			}
		';
		$css_panel_heading .= '
			.title-nav-color {
			color: ' . $fontcolor . ' !important;
			}
		';
		
		}
	

		$data_rs = $this->main_model->get_data_rs();
		$menu['manual_link'] = $manual_link;
		$menu['logo_rs'] = !empty($data_rs->mrs_file_logo) ? $data_rs->mrs_file_logo : '';
		$menu['nama_rs'] = $fdata['nama_rs'] = !empty($data_rs->mrs_nama) ? $data_rs->mrs_nama : '';
		$menu['alamat_rs'] = $fdata['alamat_rs'] = !empty($data_rs->mrs_alamat) ? $data_rs->mrs_alamat : '';
		$menu['website_rs'] = $fdata['website_rs'] = !empty($data_rs->mrs_website) ? $data_rs->mrs_website : '';
		$menu['navcolorcss'] = $css;
		if (!empty($menu['bootstrap3'])) { $menu['panelheadingcolorcss'] = $css_panel_heading; }
		$menu['hide_ads'] = 1;
		$menu['jumbotron'] = $this->session->userdata('jumbotron');
		$menu['userid'] = $this->session->userdata('userid');
		$menu['username'] = $this->session->userdata('username');
		$menu['fullname'] = $this->session->userdata('fullname');
		$usergroupid = $this->session->userdata('usergroupid');
		$groupdata = $this->master_model->get_group($usergroupid);
		$menu['usergroup'] = $groupdata[0]->mg_namegroup;
		$menu['groupid'] = $this->session->userdata('usergroupid');
		$menu['grouplist'] = $this->session->userdata('usergrouplist');
		$menu['defaultappid'] = $this->session->userdata['defaultappid'];
		$menu['servertime'] = time();
		$fdata['bootstrap3'] = !empty($menu['bootstrap3']) ? $menu['bootstrap3'] : 0;
		$fdata['bootstrap3_simplex'] = !empty($menu['bootstrap3_simplex']) ? $menu['bootstrap3_simplex'] : 0;
		$fdata['news'] = $this->main_model->get_news();

		$this->main_model->get_default_identifier(); /* baris ini membuat aplikasi default identifier menjadi false, hal ini dilakukan karena sejak awal ternyata kita berjalan dengan default false. penambahan fungsi ini karena efek dari penghapusan fungsi load floating news. by : ard */

		/*
		// load news dipindah menjadi ajax untuk mengurangi load aplikasi.  ard

		$floating_news = $this->main_model->get_floating_news_tree();
		$fdata['floating_news'] = $floating_news;
		
		*/
		
		
		if(DISPLAY_FLOATING_SNARS){
			$floating_snars = $this->main_model->get_floating_news_tree(array('kode_parent'=>REF_PARENT_BERITA_SNARS));
			$fdata['floating_snars'] = $floating_snars;
		}

		if(DISPLAY_FLOATING_COVID){
			$floating_news = $this->main_model->get_floating_news_tree();
			$fdata['floating_news'] = $floating_news;
			if (!empty($floating_news['info covid-19'])) {
				$fdata['floating_covid'] = $floating_news['info covid-19'];
			}
		}
		


		$fdata['jq_validate_req'] = $jq_validate_req;
		$fdata['is_session_alive'] = (!empty($this->userid) && $this->userid > 0) ? 1 : 0;
		$fdata['total_days_password_changed'] = $this->master_model->get_diff_last_password_change($this->session->userdata('userid'));
		
		// php7: untuk menghandle parameter $data diisi string kosong by taufik
		// php7 fix by nanda untuk inisialisasi $data yang kosong
		if(!is_array($data)) {
			$data = array();
		}
		$data['modul_privileges'] = $this->modul_privileges;
		if (ENVIRONMENT == 'development') {
			$db_config = $this->main_model->ora_config();
			$menu['watermark'] = strtoupper($db_config['service_name']);
		}
		$fdata['custom_js_footer'] = $page.'_js';
		$urlfilefooter = explode('/', $page);
		$fdata['custom_js_footer_file'] = end($urlfilefooter).'_js';

		$this->load->view('header', $menu);
		//taufik was here
		//rev1 - $this dihilangkan karena $data dari controller reg_rawat_jalan ter-override oleh $data pada line
		//14 file ini, jika menggunakan $this->data. dikarenakan perbedaan dari ci v2 dan ci v3
		//rev2 - $this->data dan $data di merge 
		//   $this->load->view($page, $this->data);  
		//   $this->load->view($page, $data);

		// php7: untuk menghandle parameter $data diisi string kosong
		
		/** testing block akses ke modul dengan parent laporan  **/
		/* ditutup 2022-07-20 setelah rapat koordinasi
		if (date('ymd_his') > date('ymd').'080000' && date('ymd_his') < date('ymd').'120000' && $this->session->userdata('isadmin') !== 1) {
			$exclude_laporan = array(
				'registrasi/lap_reservasi_rawat_jalan',
				'pelayanan/laporan_realisasi_operasi_khusus',
				'kasir/lap_detail_setoran_kasir',
				'keuangan/lap_rekap_remun',
				// 'rekam_medik/lap_index_penyakit',
				'emr/monitoring_verifikasi_coding_emr',
				'kasir/lap_pasien_pulang_belum_lunas',
				// 'sdm/laporan_ringkas_kehadiran',
				// 'registrasi/laporan_pasien_masuk_keluar',
				// 'farmasi/laporan_pesanan_barang	',
				// 'registrasi/lap_reservasi_rawat_inap',
				// 'askep/monitoring_resep',
			);
			$url_laporan = $this->router->uri->uri_string;
			if (!in_array($url_laporan, $exclude_laporan)) {
				$cek_is_modul_laporan = $this->main_model->cek_is_modul_laporan($url_laporan);

				if ($cek_is_modul_laporan->is_laporan == 1) {
					show_error('mohon maaf untuk sementara akses modul laporan ditutup selama jam sibuk. (08.00 - 12.00 wib)',403,'forbidden',$menu);
				}
			}
		}
		*/
		// nn
		// message:  array_merge(): expected parameter 1 to be an array, null given
		
		$this->data = !empty($this->data) ? $this->data : array();
		$merged_data = is_array($data)? array_merge($this->data, $data): $this->data;
		$this->load->view($page, $merged_data);
		$fdata['sess_unlock_on_ajax'] = false;
		$modulid = $this->session->userdata('modulid');
		$modulname = $this->session->userdata('modulname');
		if ($modulname && defined('session_unlock_on_ajax_modul_prefix')) {
			foreach (SESSION_UNLOCK_ON_AJAX_MODUL_PREFIX  as $val) {
				if (strpos($modulname, $val) === 0) {
					$fdata['sess_unlock_on_ajax'] = true;
					break;
				}
			}
		}
		if ($modulid && defined('session_unlock_on_ajax_modul_id')) {
			if (in_array($modulid, SESSION_UNLOCK_ON_AJAX_MODUL_ID)) {
				$fdata['sess_unlock_on_ajax'] = true;
			}
		}
		$this->load->view('footer', $fdata);
	}

	public function log_activity($aksi = '', $data = '', $user = '', $modul = '', $aplikasi = '', $ip = '', $issukses = '', $return_id = '', $return_table = '') {
		if (defined('activity_log_db') && activity_log_db === true || in_array(strtolower($aksi), ACTIVITY_LOG_DB_ACTIONS_FORCED)) {
			// code...
		}
		$params = array(
		  ':paksi' => $aksi,
		  ':pmodul' => $modul,
		  ':paplikasi' => $aplikasi,
		  ':puser' => $user,
		  ':pipaddress' => $ip,
		  ':pissukses' => $issukses,
		  ':pretid' => $return_id,
		  ':prettable' => $return_table,
		  ':pdata' => $data,
		);
		// $this->activity_model->add_activity($params);
		log_message_custom('log', array($params), false, 'csv', 'activity', 'act');
	}

	public function log_to_db($aksi = '', $data = '', $modul = '', $aplikasi = '', $issukses = '1') {
		$params = array(
			'aksi' => $aksi,
			'data' => $data,
			'user' => $this->session->userdata('userid'),
			'modul' => $modul,
			'aplikasi' => $aplikasi,
			'ipaddress' => $_SERVER['remote_addr'],
			'issukses' => $issukses
		);
		$this->load->model('sys/sys_model');
		$this->sys_model->save_to_sys_log($params);
	}

	public function render_file($page = '', $data = '') {
		$this->load->view($page, $data);
	}

	public function send_to_printer_epson_lx($ipprinter, $printername, $content, $autofeed = true) {
		$data = $this->_format_printer['clear_buffer'];
		$data .= $this->_format_printer['initialize'];
		$data .= $content;
		if ($autofeed) {
			 $data .= $this->_format_printer['formfeed'];
		}
		// $data .= "\n";
		$ret = $this->send_to_network_printer($ipprinter, $printername, $data);
		return $ret;
	}

	public function send_to_network_printer_curl($ipprinter, $printername, $data, $ws_print_url = '') {
	 /*$headers = [
		 "x-cons-id: ",
		 "x-timestamp: ".$timestamp,
		 "x-signature: ".$signature,
		 "content-type: application/json",
		 "accept: application/json"
		];*/
		session_write_close();
		if (!$ws_print_url) {
			$ws_print_url = url_webservice_printer_pusat;
		}
		$data_post = array(
			'ipprinter' => $ipprinter,
			'printername' => $printername,
			'data' => "$data"
		);
		/* gunakan curl untuk mengakses/merequest alamat api */
		$curl = curl_init();
		curl_setopt($curl, curlopt_url, $ws_print_url);
		curl_setopt($curl, curlopt_header, false);
		/*curl_setopt($curl, curlopt_httpheader, $headers);*/
		curl_setopt($curl, curlopt_customrequest, "post");
		curl_setopt($curl, curlopt_followlocation, true);
		curl_setopt($curl, curlopt_postfields, $data_post);
		curl_setopt($curl, curlopt_returntransfer, true);
		$result = curl_exec($curl);
		curl_close($curl);
		return $result;
	}

	public function send_to_network_printer($ipprinter, $printername, $data) {
		$tmpdir = sys_get_temp_dir(); // ambil direktori temporary untuk simpan file.
		//$filename= 'ctk'.str_pad(mt_rand(1,99999),5,'0');
		$filename = $tmpdir . '/' . 'ctk' . str_pad(mt_rand(1, 99999), 5, '0'); // nama file temporary yang akan dicetak
		$handle = fopen($filename, 'w');
		//$file =  tempnam($tmpdir, $filename);  // nama file temporary yang akan dicetak
		//$handle = fopen($file, 'w');
		fwrite($handle, $data);

		$return = 0;

		if (defined('enable_webservice_printer_upf') && enable_webservice_printer_upf && strpos($ipprinter, segmen_ip_printer_upf) === 0) { 
			$return = $this->send_to_network_printer_curl($ipprinter, $printername, $data, url_webservice_printer_upf); // if smbclient return string biasanya error
			$object = array(
				'ipprinter' => $ipprinter,
				'printername' => $printername,
				'data'=>$data,
				'status'=>'upf',
				'response' => $return,
			);
			$this->db_log = $this->load->database('sessions',true);
			$this->db_log->insert('log_print',$object);
		} else if (app_server_os == 'linux') {
			 $res = shell_exec("smbclient //$ipprinter/$printername -u printer%123printer456 -c \"print $filename\"");  //ini hanya dilakukan jika di server
			if ($res) {
				/*
				disable print via php5 by coky
				
				$return = $this->send_to_network_printer_curl($ipprinter, $printername, $data); // if smbclient return string biasanya error
				$object = array(
				'ipprinter' => $ipprinter,
				'printername' => $printername,
				'data'=>$data,
				'status'=>'php5'
				);
				$this->db_log = $this->load->database('sessions',true);
				$this->db_log->insert('log_print',$object);
				*/
			} else {
				 /*
				 disable by coky. optimize mysql
				$object = array(
				'ipprinter' => $ipprinter,
				'printername' => $printername,
				'data'=>$data,
				'status'=>'php7'
				);
				$this->db_log = $this->load->database('sessions',true);
				$this->db_log->insert('log_print',$object);
				 */
					$return = 1; // smbclient return null saat sukses
			}
		} else { // server windows constant app_server_os
			$return = copy($filename, "\\\\$ipprinter\\$printername"); // lakukan cetak dari os windows
		}

		fclose($handle);
		unlink($filename);
		return $return;
	}

	public function get_ip_komputer_user($kode_cetak_dok) {
		$ip_komputer_user = $_SERVER['remote_addr'];

		$valid_ip = $this->activity_model->get_ip_komputer_user($ip_komputer_user, $kode_cetak_dok);
		return $valid_ip;
	}

	public function getKodePrinterByKodeCetakDok($ip_komputer_user, $kode_cetak_dok, $with_ip_printer = false, $jenis_kelamin = null, $usia = null){
		$this->get_kode_printer_by_kode_cetak_dok($ip_komputer_user, $kode_cetak_dok, $with_ip_printer, $jenis_kelamin, $usia);
	}

	public function get_kode_printer_by_kode_cetak_dok($ip_komputer_user, $kode_cetak_dok, $with_ip_printer = false, $jenis_kelamin = null, $usia = null) {
		$kode_printer = $this->activity_model->getKodePrinterByKodeCetakDok($ip_komputer_user, $kode_cetak_dok, $with_ip_printer, $jenis_kelamin, $usia);
		return $kode_printer;
	}

	 /*
	* @author nanda widyatama
	* @input $string mengandung code untuk format printer epson lx
	* @output $string berupa html jika $unformatted = false, berupa text jika $unformatted = true
	* @date 7 oktober 2014
	*/
	public function convert_epson_code_to_html($string, $unformatted = false) {
		if (!$unformatted) {
		$pattern = $replacement = array();
		$pattern[] = '/'.$this->_format_printer['bold'].'/'; $replacement[] = '<strong>';
		$pattern[] = '/'.$this->_format_printer['nobold'].'/'; $replacement[] = '</strong>';
		$pattern[] = '/'.$this->_format_printer['underline'].'/'; $replacement[] = '<u>';
		$pattern[] = '/'.$this->_format_printer['nounderline'].'/'; $replacement[] = '</u>';
		$pattern[] = '/'.$this->_format_printer['italic'].'/'; $replacement[] = '<em>';
		$pattern[] = '/'.$this->_format_printer['noitalic'].'/'; $replacement[] = '</em>';
		$string = preg_replace($pattern, $replacement, $string);
		}

		$pattern = $replacement = array();
		foreach ($this->_format_printer as $key => $value) {
		$value = str_replace(chr(0), '', $value);
		if (!in_array($key, array('return','linefeed'))) {
			$pattern[] = '/'.$value.'/'; $replacement[] = '';
		}
		}
		$pattern[] = '/'.chr(27).chr(67).chr(48).chr(8).'/'; $replacement[] = '';
		$pattern[] = '/'.chr(27).chr(65).chr(11).'/'; $replacement[] = '';
		$pattern[] = '/'.chr(27).chr(108).chr(3).'/'; $replacement[] = '';
		$pattern[] = '/'.chr(27).chr(33).chr(4).'/'; $replacement[] = '';
		$pattern[] = '/^[\x00-\x1f\x7f\x_a0]/u'; $replacement[] = '';
		$string = preg_replace($pattern, $replacement, $string);
		$string = trim($string);


		return $string;
	}

	 /*
	* @author nanda widyatama
	* @input $string berupa html output dari convert_epson_code_to_html()
	* @output $string mengandung code untuk format printer epson lx
	* @date 23 oktober 2015
	*/
	public function convert_html_to_epson_code($string) {
		$pattern = $replacement = array();
		$pattern[] = '/<strong>/'; $replacement[] = $this->_format_printer['bold'];
		$pattern[] = '/<\/strong>/'; $replacement[] = $this->_format_printer['nobold'];
		$pattern[] = '/<u>/'; $replacement[] = $this->_format_printer['underline'];
		$pattern[] = '/<\/u>/'; $replacement[] = $this->_format_printer['nounderline'];
		$pattern[] = '/<em>/'; $replacement[] = $this->_format_printer['italic'];
		$pattern[] = '/<\/em>/'; $replacement[] = $this->_format_printer['noitalic'];
		$pattern[] = '/<p class="lx-larger">/'; $replacement[] = $this->_format_printer['cpi10']; // chr(27) . chr(80)
		$pattern[] = '/<p class="lx-large">/'; $replacement[] = $this->_format_printer['cpi12']; // chr(27) . chr(77)
		$pattern[] = '/<p class="lx-medium">/'; $replacement[] = $this->_format_printer['cpi15']; // chr(27) . chr(103)
		$pattern[] = '/<p class="lx-condensed">/'; $replacement[] = chr(27).chr(33).chr(4); // font sempit 17 cpi
		$pattern[] = '/<p class="lx-emphasized">/'; $replacement[] = chr(27).chr(33).chr(8); 
		$pattern[] = '/<p class="lx-strike">/'; $replacement[] = chr(27).chr(33).chr(16); 
		$pattern[] = '/<p class="lx-wide">/'; $replacement[] = chr(27).chr(33).chr(32); 
		$pattern[] = '/<\/p>/'; $replacement[] = '';
		$string = preg_replace($pattern, $replacement, $string);
		$string = strip_tags($string);
		
		return $string;
	}

	// by nanda deprecated
	function load_controller($controller, $method = 'index') {
		list($module, $controllername) = explode('/', $controller);
		require_once(fcpath . apppath . 'modules/' . $module . '//controllers/' . $controllername . '.php');

		$controllername = ucfirst($controllername);
		$controller = new $controllername();

		return $this->controllername;
	}

	public function simpan_sjp_inhealth_my_con($param_post = array())
	{
		if(ENVIRONMENT != 'production'){
			$data['errorcode'] = '00';
			$unik = date('ymd_his');
			$provider = 'tes';
			$random_number = rand(0,9);
			$randomg_number2 = rand(0,9);
			$data['nosjp'] = $provider.$unik.$random_number.$randomg_number2; /*fake sep, dibuat karena simpan sjp inhealth dev sudah tidak tersedia*/
			//$data['nosjp'] = '1202r0011118x666666';
			return json_encode($data);
		}
		else{
			if(!empty($param_post)){
				$post = $param_post;
			}
			else{
				$post = $this->input->post();    
			}
			$post['nomormedicalreport'] = str_replace('.', '', $post['nomormedicalreport']);
			$post ['token'] = $this->get_inhealth_const('token');
			$post ['kodeprovider'] = INHEALTH_KODEPROVIDER;
			$post ['jenispelayanan'] = '3';
			$post ['username'] = '';
			$post ['informasitambahan'] = '';
			$post ['kodediagnosatambahan'] = '';
			$post ['kecelakaankerja'] = '0';
			$post ['kelasrawat'] = '';
			$post ['kodejenpelruangrawat'] = '';
			if($this->input->post('tanggalpelayanan')){
				 $tanggalpelayananpost = $this->input->post('tanggalpelayanan');
				 $tgl_pelayanan_exp = explode(' ', $tanggalpelayananpost);
				 $tanggalpelayanan = $this->ubah_format_tanggal($tgl_pelayanan_exp[0],'d-m-y','y-m-d');
			}
			else{
				$tanggalpelayanan = '';
			}
			if($this->input->post('tanggalasalrujukan')){
				$tanggalasalrujukanpost = $this->input->post('tanggalasalrujukan');
				$tanggalasalrujukan_exp = explode(' ', $tanggalasalrujukanpost);
				$tanggalasalrujukan = $this->ubah_format_tanggal($tanggalasalrujukan_exp[0],'d-m-y','y-m-d');
			}
			else{
					/*ketika tanggalasalrujukan null, berarti peserta datang tanpa rujukan, dan diisi sama dg tanggalpelayanan*/
					$tanggalasalrujukan = $tanggalpelayanan;
			}
			$post['tanggalpelayanan'] = $tanggalpelayanan;
			$post['tanggalasalrujukan'] = $tanggalasalrujukan;

			$post = json_encode($post);

			$url = $this->get_inhealth_const('api').'api/simpan_sjp';
						$header = array(
							'content-type' => 'application/json',
					);
			$header = array(
							'content-type' => 'application/json',
					);
					$request = requests::post($url, $header, $post);
			$ret = json_decode($request->body);
			return $ret;
		}
	}

	public function get_inhealth_const($jenis = '') {
		$ret = '';
		if($jenis == 'api'){
		$env = ENVIRONMENT;
		if(strtoupper($env) == 'development' || strtoupper($env) == 'testing'){
			$ret = INHEALTH_API_DEMO;
		}
		else{
			$ret = INHEALTH_API;
		}
		}
		if($jenis == 'token'){
		$env = ENVIRONMENT;
		if(strtoupper($env) == 'development' || strtoupper($env) == 'testing'){
			$ret = INHEALTH_TOKEN_DEMO;
		}
		else{
			$ret = INHEALTH_TOKEN;
		}
		}
		return $ret;
	}

	public function get_inhealth_poli_kode_my_con($mins_kode = '', $mpg_kode = '') {
		if($this->input->post('poli')){
			$mins_kode =  $this->input->post('poli');
		}
		if($this->input->post('mpg_kode')){
			$mpg_kode = $this->input->post('mpg_kode');
		}
		$poli = $this->main_model->map_instalasi_inhealth($mins_kode ,$mpg_kode);
		$data['poli'] = $poli;
		return $data;
	}
	
	/*fungsi mengconvert tanggal, e.g: $this->ubah_format_tanggal('12-25-2018', 'm-d-y', 'd-m-y')*/
	public function ubah_format_tanggal($tanggal, $format_asli, $format_hasil)
	{
		$date = date_time::create_from_format($format_asli, $tanggal);
		$result = $date->format($format_hasil);
		return $result;
	}

	public function generate_header_sep($content_type = 'application/json', $method = '')
	{
		// from application_helper
		$header = generate_header_sep($content_type, $method);
		return $header;
	}

	public function create_sep($data_sep = array(), $noreg = '', $param= array()) {
		$post = $param;
		$post['data_sep'] = $data_sep;
		$post['noreg'] = $noreg;
		$ret = create_sep($post);
		return $ret;
	}

	public function insert_rujukan_khusus($no_rujukan='')
	{
		$this->load->library('rest');
		requests::register_autoloader();
		$header = array('content-type' => 'application/x-www-form-urlencoded');
		$url = vclaim_bpjs_api . 'rujukan/khusus/insert';

		try {
			$response = requests::post($url, $header, $post);
			$ret = json_decode($response->body);
			$this->log_ws_to_db(array(
				'tipe_request' => 'get',
				'url' => $url_sep,
				'fungsi_server' => 'create_sep my_controller.php line '.__line__,
				'fungsi_client' => 'insert rujukan khusus',
				'parameter_kirim' => json_encode($post),
				'response' => json_encode($response),
				'user' => $this->session->userdata('userid'),
			));
			return $ret;
		} catch (exception $e) {
			return null;
		}
	}

	public function get_detail_sep($no_sep = '',$param=array())
	{
		$modul_pengirim = !empty($param['modul_pengirim']) ? $param['modul_pengirim'] : '';
		$this->load->library('rest');
		requests::register_autoloader();
		$url_ws_vclaim_active = (in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) ? vclaim_bpjs_api_v2 : vclaim_bpjs_api;
		$url_sep = $url_ws_vclaim_active.'sep/'.$no_sep;
		$is_up = @get_headers($url_sep);
		if (!empty($is_up)) {
			$header_vclaim = $this->generate_header_sep('application/x-www-form-urlencoded');
			$response = requests::get($url_sep, $header_vclaim);
			$ret = json_decode($response->body);

			if (vclaim_bpjs_version == 2 || in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) {
				if (!empty($ret->response)) {
					$ret->response = $this->decrypt_lzstring($ret->response,$header_vclaim);
				}
			}

			return $ret;
		} else {
			return null;
		}
	}

	public function hapus_sep($no_sep = '', $ppk = '', $no_pst = '')
	{
		$this->load->library('rest');
		requests::register_autoloader();

		$header_generated = $this->generate_header_sep('application/x-www-form-urlencoded');
		$data_sep['request']['t_sep'] = array(
			'no_sep' => $no_sep,
			'user' => $ppk
			);
		$array_request_sep = json_encode($data_sep);
		
		$url_delete = vclaim_bpjs_api.'sep/delete';

		$is_up = @get_headers($url_delete);
		if (!empty($is_up)) {
			$option = array(
				'type' => 'delete',
			);
			$request = requests::put($url_delete, $header_generated, $array_request_sep, $option);

			$response = json_decode($request->body);

			$is_sukses = ($response->meta_data->code == '200') ? 1 : 0;

			return true;
		} else {
			return false;
		}
	}

	public function hapus_sep_inhealth_my_con($no_sep = '', $alasanhapus='', $userid='')
	{
		$ret = true;
		try{
			$this->load->library('rest');
			requests::register_autoloader();
			$post = array(
				"token" => $this->get_inhealth_const('token'),
				"kodeprovider" => INHEALTH_KODEPROVIDER,
				"nosjp" => $no_sep,
				"alasanhapus" => $alasanhapus,
				"userid" => $userid
			);

			$post = json_encode($post);

			$url = $this->get_inhealth_const('api').'api/hapus_sjp';
			$header = array(
				'content-type' => 'application/json',
			);
			$request = requests::post($url, $header, $post);
		}
		catch(exception $e){
		$ret= false;
		}
		return $ret;
	}

	public function update_tgl_pulang_sep($tkpasid = '', $no_sep = '', $tgl_keluar = '', $ppk = '', $status_pulang = '5', $tanggal_meninggal = '', $no_surat_kematian = '')
	{
		$this->load->library('rest');
		requests::register_autoloader();

		$header_generated = $this->generate_header_sep('application/x-www-form-urlencoded');

		if (vclaim_bpjs_version == 2) {
			$url_update = vclaim_bpjs_api . 'sep/2.0/updtglplg';
			$data_sep['request']['t_sep'] = array(
				"no_sep" => $no_sep,
				"status_pulang" => $status_pulang,
				"no_surat_meninggal" => $no_surat_kematian,
				"tgl_meninggal" => $tanggal_meninggal,
				"tgl_pulang" => $tgl_keluar,
				"no_lp_manual" => "",
				"user" => $ppk
				);
		} else {
			$url_update = vclaim_bpjs_api . 'sep/updtglplg';
			$data_sep['request']['t_sep'] = array(
				'no_sep' => $no_sep,
				'tgl_pulang' => $tgl_keluar,
				'user' => $ppk
				);
		}
		$array_request_sep = json_encode($data_sep);

		$is_up = @get_headers($url_update);
		if (!empty($is_up)) {
			$request = requests::put($url_update, $header_generated, $array_request_sep);

			$response = json_decode($request->body);

			$this->log_ws_to_db(array(
				'tipe_request' => 'post',
				'url' => $url_update,
				'fungsi_server' => 'my_controller.php line '.__line__,
				'fungsi_client' => 'update tgl pulang bpjs',
				'parameter_kirim' => json_encode($data_sep),
				'response' => json_encode($response),
				'user' => $this->session->userdata('userid'),
			));

			$is_sukses = ($response->meta_data->code == '200') ? 1 : 0;

			/* cek sudah pernah diupdate apa belum */
			$this->db->where('tupbpjs_nosep', strtoupper($no_sep));
			$sql_cek = $this->db->get('trans_update_plg_bpjs')->row();

			if (!empty($sql_cek->tupbpjs_id)) {
				/* update data existing */
				$sql_update = "update trans_update_plg_bpjs
				set 
				tupbpjs_is_sukses = " . $is_sukses . ",
				tupbpjs_err_msg = '" . $response->meta_data->message . "', 
				tupbpjs_lastupdate = NOW(), 
				tupbpjs_userupdate =" . $this->session->userdata('userid') . " where tupbpjs_id = " . $sql_cek->tupbpjs_id;
				$this->db->query($sql_update);
			} else {
				/* insert data baru */
				$sql_insert = "insert into trans_update_plg_bpjs(
					tupbpjs_id
					,tr_kunj_pas_tkpas_id
					,tupbpjs_nosep
					,tupbpjs_is_sukses
					,tupbpjs_err_msg
					,tupbpjs_lastupdate
					,tupbpjs_userupdate
				)
				values (
				NEXTVAL('sc_trans_update_plg_bpjs')
				," . $tkpasid . "
				,'" . strtoupper($no_sep) . "'
				," . $is_sukses . "
				,'" . $response->meta_data->message . "'
				,NOW()
				," . $this->session->userdata('userid') . "
				)";
				$this->db->query($sql_insert);
			}

			return $response;
		} else {
			return(array('response' => '0', 'message' => 'tidak terkoneksi ke service bpjs'));
		}
	}

	public function get_no_kartu_bpjs($params, $nomor='',$history=false)
	{   
		$time = time();
		$this->load->library('rest');        
		include_once(apppath . "libraries/vclaim_lzstring.php");
		requests::register_autoloader();
		$ret = array();

		$instalasi = '';
		$jenis_identitas = !empty($_post['jenis_identitas']) ? $_POST['jenis_identitas'] : 'nokep';
		$cek_bridging = true;
		$modul_pengirim = !empty($params['modul_pengirim']) ? $params['modul_pengirim'] : '';

		if(is_array($params)) {
			if(!empty($params['instalasi'])) {
				$instalasi = $params['instalasi'];

			}

			if(!empty($params['nomor'])) {
				$nomor = $params['nomor'];

			} else {
				$ret = array('no_kartu' => null, 'response' => '0', 'message' => 'nomor identitas/kepesertaan harus diisi', 'data_peserta_lokal' => '0');

				return $ret;
			}

			if(isset($params['history'])) {
				$history = $params['history'];
			}

			if(isset($params['cek_bridging'])) {
				$cek_bridging = $params['cek_bridging'];
			}

			if(isset($params['jenis_identitas'])) {
				$jenis_identitas = $params['jenis_identitas']; // accepted keys: nokep, nik
			}
		}

		if($cek_bridging) {
			$is_bridging = $this->main_model->check_status_bridging($instalasi);

		} else {
			$is_bridging = true;
		}

		$data_peserta_lokal = $this->main_model->get_data_peserta_bpjs_lokal($nomor);
		$array_data_lokal = array();
		if (!empty($data_peserta_lokal)) {
			$array_data_lokal = array(
				"cob" => array("nm_asuransi" => "",
					"no_asuransi" => "",
					"tgl_tat" => "",
					"tgl_tmt" => ""
					),
				"hak_kelas" => array(
					"keterangan" => "",
					"kode" => ""
					),
				"informasi" => array("dinsos" => "",
					"no_sktm" => "",
					"prolanis_prb" => ""
					),
				"jenis_peserta" => array(
					"keterangan" => $data_peserta_lokal->tcbyr_nama_jns_peserta,
					"kode" => ""
					),
				"mr" => array(
					"no_mr" => $data_peserta_lokal->mpas_norm,
					"no_telepon" => $data_peserta_lokal->mpas_notelp,
					),
				"nama" => $data_peserta_lokal->tcbyr_namapst,
				"nik" => $data_peserta_lokal->mpas_noident,
				"no_kartu" => $data_peserta_lokal->tcbyr_nopst,
				"pisa" => "",
				"prov_umum" => array(
					"kd_provider" => $data_peserta_lokal->tcbyr_kode_ppk_i,
					"nm_provider" => $data_peserta_lokal->tcbyr_nama_ppk_i,
					),
				"sex" => $data_peserta_lokal->tcbyr_genderpst,
				"status_peserta" => array(
					"keterangan" => "aktif",
					"kode" => "0"
					),
				"tgl_cetak_kartu" => "",
				"tgl_lahir" => $data_peserta_lokal->tgl_lahir_pst,
				"tgl_tat" => "",
				"tgl_tmt" => "",
				"umur" => array(
					"umur_saat_pelayanan" => "",
					"umur_sekarang" => ""
				)
			);
		}

		if ($is_bridging == '1') {
			if (!empty($nomor)) {
				$url_ws_vclaim_active = (in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) ? vclaim_bpjs_api_v2 : vclaim_bpjs_api;

				switch ($jenis_identitas) {
					case 'nokep':
						$url_get = $url_ws_vclaim_active."peserta/nokartu/".$nomor."/tgl_sep/".date('y-m-d');
						break;
					case 'nik':
						$url_get = $url_ws_vclaim_active."peserta/nik/".$nomor."/tgl_sep/".date('y-m-d');
						break;
				}

				$is_up = @get_headers($url_get,1);
				if (!empty($is_up)) {
					$header_vclaim = $this->generate_header_sep();
					$request = requests::get($url_get, $header_vclaim);

					$askes_date = !empty($is_up['date']) ? date('d, d m y h:i:s e',strtotime($is_up['date'])) : '';
					$server_date = date('d, d m y h:i:s e',time());

					if (!empty($request->body)) {
						$response = json_decode($request->body);

						if (vclaim_bpjs_version == 2 || in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) {
							$response->response = $this->decrypt_lzstring($response->response,$header_vclaim);
						}
	
						if (!empty($response->response->peserta)) {
							$data = $response->response->peserta;
							
							$data->history = '';
							if (!empty($data->no_kartu) && $history) {
								$url_get_history = $url_ws_vclaim_active."rujukan/rs/peserta/".$data->no_kartu;
								$request_history = requests::get($url_get_history, $this->generate_header_sep());
								if (!empty($request_history->body)) {
									$response_history = json_decode($request_history->body);
									if (!empty($response_history->response)) {
										if (vclaim_bpjs_version == 2 || in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) {
											$response_history->response = $this->decrypt_lzstring($response_history->response,$header_vclaim);
										}
									}
									$data->history = !empty($response_history->response) ? $response_history->response : array();
								}
							}
						}else{
							//jika error dari bpjs bisa dibaca (meta_data selain 200), tidak perlu tambahkan 'data_peserta_lokal' => $array_data_lokal
							$data = array('no_kartu' => null, 'response' => $response, 'message' => !empty($response->meta_data->message) ? $response->meta_data->message : $response->meta_data->message, 'bpjs_date' => $askes_date, 'server_date' => $server_date);
						}
						$ret = $data;
					}else{
						$ret = array('no_kartu' => null, 'response' => '0', 'message' => null, 'bpjs_date' => $askes_date, 'server_date' => $server_date, 'data_peserta_lokal' => $array_data_lokal);
					}
				}else{
					$ret = array('no_kartu' => null, 'response' => '0', 'message' => 'tidak terkoneksi ke service bpjs', 'data_peserta_lokal' => $array_data_lokal);
				}
			}
		} else {
			$ret = array('no_kartu' => null, 'response' => '0', 'message' => 'sub poliklinik tidak terdaftar di service bpjs, tidak dapat menarik data dari server bpjs', 'data_peserta_lokal' => '0');
		}

		$ret_type = gettype($ret);
		if($ret_type == 'object') {
			$ret->time = $time;
		} else {
			$ret['time'] = $time;

		}

		return $ret;
	}

	public function cek_no_rujukan($no='',$type='nokep',$param=array())
	{
		$data_pcare = $this->cek_no_rujukan_pcare($no,$type);
		$data_faskes2 = $this->cek_no_rujukan_faskes2($no,$type);

		if (!empty($data_faskes2->no_kunjungan)) {
			$data = $data_faskes2;
			if (!empty($data_pcare->history)) {
				$data->history = array_merge($data_faskes2->history,$data_pcare->history);
			}
		} elseif (!empty($data_pcare->no_kunjungan)) {
			$data = $data_pcare;
		}

		if (!isset($param['is_skip_check_status_peserta'])) {
			$no_kartu_dari_response = !empty($data_pcare->peserta->no_kartu) ? $data_pcare->peserta->no_kartu : '';
			$no_kartu_dari_response = !empty($data_faskes2->peserta->no_kartu) ? $data_faskes2->peserta->no_kartu : $no_kartu_dari_response;
			$no_kartu_dari_response = ($type == 'nokep' && empty($no_kartu_dari_response)) ? $no : $no_kartu_dari_response;

			if (empty($data)) {
				$data = new \std_class();
				$data->message = 'data rujukan tidak ditemukan';
			}

			//cek kembali status peserta per hari ini
			$url_get_peserta = vclaim_bpjs_api_v2."peserta/nokartu/".$no_kartu_dari_response."/tgl_sep/".date('y-m-d');
			$header_vclaim = $this->generate_header_sep();

			// cek server
			$is_up = @get_headers($url_get_peserta,1);
			if (empty($is_up)) {
				return $data;
				exit;
			}
			
			$request_peserta = requests::get($url_get_peserta, $header_vclaim);
			if (!empty($request_peserta->body)) {
				$res_peserta = json_decode($request_peserta->body);
				if (!empty($res_peserta->response)) {
					$res_peserta->response = $this->decrypt_lzstring($res_peserta->response,$header_vclaim);
				}
				if (!empty($res_peserta->response->peserta)) {
					$data->peserta = $res_peserta->response->peserta;
					$data->skdp = $this->main_model->get_skdp_kunjungan_sebelumnya(array('no_rujukan'=>$no));
				}
			}
		}

		return $data;
	}

	public function cek_no_rujukan_faskes2($no='',$type='nokep',$param=array())
	{
		$post = $this->input->post();
		
		$no = !empty($post['no']) ? $post['no'] : $no;
		$type = !empty($post['type']) ? $post['type'] : $type;
		$modul_pengirim = !empty($param['modul_pengirim']) ? $param['modul_pengirim'] : '';
		$modul_pengirim = (empty($param['modul_pengirim']) && !empty($post['modul_pengirim'])) ? $post['modul_pengirim'] : '';
		$array_data_lokal = array();
		$url_ws_vclaim_active = (in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) ? vclaim_bpjs_api_v2 : vclaim_bpjs_api;

		if ($type == 'nokep') {
			$url_get = $url_ws_vclaim_active."rujukan/rs/list/peserta/".$no;
		} else {
			$url_get = $url_ws_vclaim_active."rujukan/rs/".$no;
		}
		
		$request = array();
		$data = array('no_kartu' => $no, 'response' => '0', 'message' => 'tidak terkoneksi ke service bpjs.');

		// cek server
		$is_up = @get_headers($url_get,1);
		if (empty($is_up)) {
			return $data;
			exit;
		}
			
		$header_vclaim = $this->generate_header_sep();
		try { $request = requests::get($url_get, $header_vclaim); } catch (exception $e) {}

		if (!empty($request->body)) {
			$res_rujukan = json_decode($request->body);
			if (!empty($res_rujukan->response)) {
				$res_rujukan->response = $this->decrypt_lzstring($res_rujukan->response,$header_vclaim);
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
				$data['message'] = !empty($res_rujukan->meta_data->message) ? $res_rujukan->meta_data->message : 'tidak terkoneksi dengan server bpjs....';
			}
		}
		return $data;
	}

	public function cek_no_rujukan_pcare($no='',$type='nokep',$param=array())
	{
		$post = $this->input->post();

		$no = !empty($post['no']) ? $post['no'] : $no;
		$type = !empty($post['type']) ? $post['type'] : $type;
		$modul_pengirim = !empty($param['modul_pengirim']) ? $param['modul_pengirim'] : '';
		$modul_pengirim = (empty($param['modul_pengirim']) && !empty($post['modul_pengirim'])) ? $post['modul_pengirim'] : '';
		$array_data_lokal = array();

		$url_ws_vclaim_active = (in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) ? vclaim_bpjs_api_v2 : vclaim_bpjs_api;

		if ($type == 'nokep') {
			$url_get = $url_ws_vclaim_active."rujukan/list/peserta/".$no;
		} else {
			$url_get = $url_ws_vclaim_active."rujukan/".$no;
		}

		$request = array();
		$data = array('no_kartu' => $no, 'response' => '0', 'message' => 'tidak terkoneksi ke service bpjs.');
		
		// cek server
		$is_up = @get_headers($url_get,1);
		if (empty($is_up)) {
			return $data;
			exit;
		}
		
		$header_vclaim = $this->generate_header_sep();
		try { $request = requests::get($url_get, $header_vclaim); } catch (exception $e) {}

		if (!empty($request->body)) {
			$res_rujukan = json_decode($request->body);
			if (!empty($res_rujukan->response)) {
				$res_rujukan->response = $this->decrypt_lzstring($res_rujukan->response,$header_vclaim);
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
				$data['message'] = !empty($res_rujukan->meta_data->message) ? $res_rujukan->meta_data->message : 'tidak terkoneksi dengan server bpjs....';
			}
		}
		return $data;
	}

	public function insert_rencana_kontrol_bpjs($param='') {
		// from application_helper
		$ret = insert_rencana_kontrol_bpjs($param);
		return $ret;
	}

	public function insert_spribpjs($param='') {
		$this->load->library('rest');
		requests::register_autoloader();
		$ret = array('response'=>'','message'=>'');
		if (!empty($param['no_kartu'])) {
			$modul_pengirim = !empty($param['modul_pengirim']) ? $param['modul_pengirim'] : '';
			$url_ws_vclaim_active = (in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) ? vclaim_bpjs_api_v2 : vclaim_bpjs_api;
			$data['request'] = array(
				"no_kartu" => $param['no_kartu'],
				"kode_dokter" => !empty($param['kode_dokter_bpjs']) ? $param['kode_dokter_bpjs'] : '',
				"poli_kontrol" => !empty($param['kode_poli_bpjs']) ? $param['kode_poli_bpjs'] : '',
				"tgl_rencana_kontrol" => !empty($param['tgl_rencana_kontrol']) ? $param['tgl_rencana_kontrol'] : '', //yyyy-mm-dd
				"user" => nama_rs,
			);
			$header_vclaim = $this->generate_header_sep('application/x-www-form-urlencoded');
			$array_request_sep = json_encode($data);
			$url = $url_ws_vclaim_active.'rencana_kontrol/insert_spri';
			$res = requests::post($url, $header_vclaim, $array_request_sep);
			$this->log_ws_to_db(array(
				'tipe_request' => 'post',
				'url' => $url,
				'fungsi_server' => 'insert_spribpjs my_controller.php line 1179',
				'fungsi_client' => 'insert spri',
				'parameter_kirim' => json_encode($data),
				'response' => json_encode($res),
				'user' => $this->session->userdata('userid'),
			));
			if (!empty($res->body)) {
				$decoded_res = json_decode($res->body);

				if (!empty($decoded_res->meta_data->code) && $decoded_res->meta_data->code == '200') {
					$decoded_res->response = $this->decrypt_lzstring($decoded_res->response,$header_vclaim);
					$ret['response'] = $decoded_res->response;
				} else {
					$ret['response'] = $decoded_res;
					$ret['message'] = !empty($decoded_res->meta_data->message) ? $decoded_res->meta_data->message : 'request ke server bpjs gagal';
				}
			} else {
				$ret['message'] = 'tidak terkoneksi dengan server bpjs...';
			}
		}
		return $ret;
	}

	public function pengajuan_fingerprint_sep($param='') {
		$this->load->library('rest');
		requests::register_autoloader();
		$ret = array('response'=>'','message'=>'');
		if (!empty($param['no_kartu'])) {
			$modul_pengirim = !empty($param['modul_pengirim']) ? $param['modul_pengirim'] : '';
			$url_ws_vclaim_active = (in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) ? vclaim_bpjs_api_v2 : vclaim_bpjs_api;
			$data['request']['t_sep'] = array(
				"no_kartu" => $param['no_kartu'],
				"tgl_sep"=> !empty($param['tgl_sep']) ? $param['tgl_sep'] : date('y-m-d'),
				"jns_pelayanan" => !empty($param['jenis_pelayanan']) ? $param['jenis_pelayanan'] : "2", //(1.r.inap 2.r.jalan)
				"jns_pengajuan" => "2", //(1. pengajuan backdate, 2. pengajuan finger print)
				"keterangan" => "sidik jari tidak dikenal",
				"user" => nama_rs,
			);
			$header_vclaim = $this->generate_header_sep('application/x-www-form-urlencoded');
			$array_request_sep = json_encode($data);
			$url = $url_ws_vclaim_active.'sep/pengajuan_sep';
			$res = requests::post($url, $header_vclaim, $array_request_sep);
			$this->log_ws_to_db(array(
				'tipe_request' => 'post',
				'url' => $url,
				'fungsi_server' => 'pengajuan_fingerprint_sep my_controller.php line '.__line__,
				'fungsi_client' => 'pengajuan fingerprint',
				'parameter_kirim' => json_encode($data),
				'response' => json_encode($res),
				'user' => $this->session->userdata('userid'),
			));
			if (!empty($res->body)) {
				$decoded_res = json_decode($res->body);

				if (!empty($decoded_res->meta_data->code) && $decoded_res->meta_data->code == '200') {
					$decoded_res->response = $this->decrypt_lzstring($decoded_res->response,$header_vclaim);
					$ret['response'] = $decoded_res->response;
				} else {
					$ret['response'] = $decoded_res;
					$ret['message'] = !empty($decoded_res->meta_data->message) ? $decoded_res->meta_data->message : 'request ke server bpjs gagal';
				}
			} else {
				$ret['message'] = 'tidak terkoneksi dengan server bpjs...';
			}
		}
		return $ret;
	}

	public function approval_fingerprint_sep($param='') {
		$this->load->library('rest');
		requests::register_autoloader();
		$ret = array('response'=>'','message'=>'');
		if (!empty($param['no_kartu'])) {
			$modul_pengirim = !empty($param['modul_pengirim']) ? $param['modul_pengirim'] : '';
			$url_ws_vclaim_active = (in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) ? vclaim_bpjs_api_v2 : vclaim_bpjs_api;
			$data['request']['t_sep'] = array(
				"no_kartu" => $param['no_kartu'],
				"tgl_sep" => !empty($param['tgl_sep']) ? $param['tgl_sep'] : date('y-m-d'),
				"jns_pelayanan" => !empty($param['jenis_pelayanan']) ? $param['jenis_pelayanan'] : "2", //(1.r.inap 2.r.jalan)
				"jns_pengajuan" => "2", //(1. pengajuan backdate, 2. pengajuan finger print)
				"keterangan" => "sidik jari tidak dikenal",
				"user" => nama_rs,
			);
			$header_vclaim = $this->generate_header_sep('application/x-www-form-urlencoded');
			$array_request_sep = json_encode($data);
			$url = $url_ws_vclaim_active.'sep/aproval_sep';
			$res = requests::post($url, $header_vclaim, $array_request_sep);
			$this->log_ws_to_db(array(
				'tipe_request' => 'post',
				'url' => $url,
				'fungsi_server' => 'approval_fingerprint_sep my_controller.php line ' . __line__,
				'fungsi_client' => 'approval fingerprint',
				'parameter_kirim' => json_encode($data),
				'response' => json_encode($res),
				'user' => $this->session->userdata('userid'),
			));
			if (!empty($res->body)) {
				$decoded_res = json_decode($res->body);

				if (!empty($decoded_res->meta_data->code) && $decoded_res->meta_data->code == '200') {
					$decoded_res->response = $this->decrypt_lzstring($decoded_res->response,$header_vclaim);
					$ret['response'] = $decoded_res->response;
				} else {
					$ret['response'] = $decoded_res;
					$ret['message'] = !empty($decoded_res->meta_data->message) ? $decoded_res->meta_data->message : 'request ke server bpjs gagal';
				}
			} else {
				$ret['message'] = 'tidak terkoneksi dengan server bpjs...';
			}
		}
		return $ret;
	}

	public function decrypt_lzstring($encrypted_string='',$header='')
	{
		// from application_helper
		$decompressed_array = decrypt_lzstring($encrypted_string, $header);
		return $decompressed_array;
	}

	public function get_bridging_dpjpbpjs($spesialisasi = '',$tgl='',$param=array())
	{
		$this->load->library('rest');
		requests::register_autoloader();
		$modul_pengirim = !empty($param['modul_pengirim']) ? $param['modul_pengirim'] : '';
		$tgl = !empty($tgl) ? $tgl : date('y-m-d');
		$url_ws_vclaim_active = (in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) ? vclaim_bpjs_api_v2 : vclaim_bpjs_api;
		$url = $url_ws_vclaim_active.'referensi/dokter/pelayanan/2/tgl_pelayanan/'.$tgl.'/spesialis/'.$spesialisasi;
		$is_up = @get_headers($url);
		if (!empty($is_up)) {

			$header_vclaim = $this->generate_header_sep('application/x-www-form-urlencoded');
			$response = requests::get($url, $header_vclaim);
			
			if (vclaim_bpjs_version == 2 || in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) {
				if (!empty($response->body)) {
					$decoded = json_decode($response->body);

					$decoded->response = $this->decrypt_lzstring($decoded->response,$header_vclaim);

					$response->body = json_encode($decoded);
				}
			}

			$ret = json_decode($response->body);

			$this->log_ws_to_db(array(
				'tipe_request' => 'get',
				'url' => $url,
				'fungsi_server' => 'get_bridging_dpjpbpjs my_controller.php line 1232',
				'fungsi_client' => 'get dokter spesialis bpjs',
				'parameter_kirim' => '',
				'response' => json_encode($response),
				'user' => $this->session->userdata('userid'),
			));
			return $ret;
		} else {
			return null;
		}
	}

	/** menyimpan log request dan respon webservice
	 * $params = array(
			'tipe_request' => '',
			'url' => '',
			'fungsi_server' => '',
			'fungsi_client' => '',
			'parameter_kirim' => '',
			'response' => '',
			'user' => '',
		);
	 * 
	 */
	public function log_ws_to_db($params = array()) {
		// from application_helper
		log_ws_to_db($params);
	}

	/*
	 * accepted parameters: 
	 * bulan. contoh: januari => 01
	 * tahun
	 * no_kartu
	 * format_filter --> 1: tanggal entri, 2: tanggal rencana kontrol
	 */
	public function get_list_surat_kontrol_bpjs($params = array()) {
		// from application_helper
		return get_list_surat_kontrol_bpjs($params);
	}

	public function get_poli_bpjs($params=array())
	{
		$modul_pengirim = !empty($params['modul_pengirim']) ? $params['modul_pengirim'] : '';
		$keyword = !empty($params['keyword']) ? $params['keyword'] : '';
		$this->load->library('rest');
		requests::register_autoloader();
		$url_ws_vclaim_active = (in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) ? vclaim_bpjs_api_v2 : vclaim_bpjs_api;
		$url = $url_ws_vclaim_active.'referensi/poli/'.$keyword;
		$is_up = @get_headers($url);
		if (!empty($is_up)) {
			$header_vclaim = $this->generate_header_sep('application/x-www-form-urlencoded');
			$response = requests::get($url, $header_vclaim);

			if (vclaim_bpjs_version == 2 || in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) {
				if (!empty($response->body)) {
					$decoded = json_decode($response->body);
					if(!empty($decoded->response)){
						$decoded->response = $this->decrypt_lzstring($decoded->response,$header_vclaim);
					}
					$response->body = json_encode($decoded);
				}
			}

			$ret = json_decode($response->body);
			return $ret;
		} else {
			return null;
		}
	}

	public function cek_status_fingerprint($no_kartu = '',$tgl_pelayanan = '')
	{
		$tgl_pelayanan = !empty($tgl_pelayanan) ? $tgl_pelayanan : date('y-m-d');
		$this->load->library('rest');
		requests::register_autoloader();
		$url_sep = vclaim_bpjs_api_v2.'sep/finger_print/peserta/'.$no_kartu.'/tgl_pelayanan/'.$tgl_pelayanan;
		$is_up = @get_headers($url_sep);
		if (!empty($is_up)) {
			$header_vclaim = $this->generate_header_sep('application/x-www-form-urlencoded');
			$response = requests::get($url_sep, $header_vclaim);
			$ret = json_decode($response->body);

			if (vclaim_bpjs_version == 2 || in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) {
				if (!empty($ret->response)) {
					$ret->response = $this->decrypt_lzstring($ret->response,$header_vclaim);
				}
			}

			return $ret;
		} else {
			return null;
		}
	}

	public function update_sep($params=array())
	{
		$log = array();
		$modul_pengirim = !empty($params['modul_pengirim']) ? $params['modul_pengirim'] : '';
		$poli_tujuan_kontrol = !empty($params['poli_tujuan_kontrol']) ? $params['poli_tujuan_kontrol'] : '';
		$no_sep = !empty($params['no_sep']) ? $params['no_sep'] : '';
		$ret = (object) array();
		$this->load->library('rest');
		requests::register_autoloader();
		$url_ws_vclaim_active = (in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) ? vclaim_bpjs_api_v2 : vclaim_bpjs_api;
		$url_sep = $url_ws_vclaim_active.'/sep/2.0/update';
		$is_up = @get_headers($url_sep);
		if (!empty($is_up)) {
			$old_sep = $this->get_detail_sep($no_sep);
			$log[]['res_detail_sep'] = $old_sep;
			if (!empty($old_sep)) {
				$this->load->model('registrasi/reg_rawat_jalan_model');
				$old_sep = $old_sep->response;
				$poli_tujuan_sep = '';
				if(!empty($old_sep->poli)){
					$arr_poli = explode("/", $old_sep->poli);
					$arr_poli2 = explode("&", $arr_poli[0]);
					$poli_key = trim($arr_poli2[0]);
					$req_poli_tujuan_sep = $this->get_poli_bpjs(array('keyword'=>$poli_key,'modul_pengirim'=>$modul_pengirim));
					$log[]['key_poli'] = $poli_key;
					$log[]['res_poli_by_key'] = $req_poli_tujuan_sep;
					$array_poli_tujuan_sep = $req_poli_tujuan_sep->response->poli;
					if (!empty($array_poli_tujuan_sep)) {
						foreach ($array_poli_tujuan_sep as $ptskey => $ptsval) {
							if (($ptsval->nama) == ($old_sep->poli)){
								$poli_tujuan_sep = $ptsval->kode;
								$log[]['poli_tujuan'] = $poli_tujuan_sep;
								break;
							}
						}
					}
				}else{
					$poli_tujuan_sep = $poli_tujuan_kontrol;
					$log[]['poli_tujuan_from_param'] = $poli_tujuan_sep;
				}
				
				if (!empty($old_sep->dpjp->kd_dpjp)) {
					$ret->kode_dpjp = $old_sep->dpjp->kd_dpjp;
					$ret->kode_poli = $poli_tujuan_sep;
				} else {
					if (!empty($poli_tujuan_sep)) {
						$dokter_bridging_bpjs = $this->get_bridging_dpjpbpjs($poli_tujuan_sep,'',array('modul_pengirim'=>$modul_pengirim));
						$log[]['res_dokter_bpjs'] = $dokter_bridging_bpjs;
						$pasien = $this->reg_rawat_jalan_model->get_param_update_sep(array('no_sep'=>$no_sep));
						if(!empty($dokter_bridging_bpjs) && !empty($dokter_bridging_bpjs->response) && !empty($dokter_bridging_bpjs->response->list)){
							$dokter = $dokter_bridging_bpjs->response->list;
							$dokter = $dokter[array_rand($dokter)];
						}

						if (!empty($dokter) && !empty($dokter->kode)) {
							$data_sep['request']['t_sep'] = array(
								"no_sep"=>$no_sep,
								"kls_rawat"=>array(
									"kls_rawat_hak"=>!empty($old_sep->kls_rawat->kls_rawat_hak) ? $old_sep->kls_rawat->kls_rawat_hak : "",
									"kls_rawat_naik"=>!empty($old_sep->kls_rawat->kls_rawat_naik) ? $old_sep->kls_rawat->kls_rawat_naik : "",
									"pembiayaan"=>!empty($old_sep->kls_rawat->pembiayaan) ? $old_sep->kls_rawat->pembiayaan : "",
									"penanggung_jawab"=>!empty($old_sep->kls_rawat->penanggung_jawab) ? $old_sep->kls_rawat->penanggung_jawab : "",
								),
								"no_mr"=>$old_sep->peserta->no_mr,
								"catatan"=>"",
								"diag_awal"=>$pasien->diagnosa_awal,
								"poli"=>array(
									"tujuan"=>$poli_tujuan_sep,
									"eksekutif"=>"0"
								),
								"cob"=>array(
									"cob"=>"0"
								),
								"katarak"=>array(
									"katarak"=>"0"
								),
								"jaminan"=>array(
									"laka_lantas"=>!empty($old_sep->kd_status_kecelakaan) ? $old_sep->kd_status_kecelakaan : "0",
									"penjamin"=>array(
										"tgl_kejadian"=>!empty($old_sep->lokasi_kejadian->tgl_kejadian) ? $old_sep->lokasi_kejadian->tgl_kejadian : "",
										"keterangan"=>"",
										"suplesi"=>array(
											"suplesi"=>"0",
											"no_sep_suplesi"=>"",
											"lokasi_laka"=>array(
												"kd_propinsi"=>!empty($old_sep->lokasi_kejadian->kd_prop) ? $old_sep->lokasi_kejadian->kd_prop : "",
												"kd_kabupaten"=>!empty($old_sep->lokasi_kejadian->kd_kab) ? $old_sep->lokasi_kejadian->kd_kab : "",
												"kd_kecamatan"=>!empty($old_sep->lokasi_kejadian->kd_kec) ? $old_sep->lokasi_kejadian->kd_kec : ""
											)
										)
									)
								),
								"dpjp_layan"=>$dokter->kode,
								"no_telp"=>$pasien->nohp,
								"user"=>rs_nama
							);
							$log[]['update_sep'] = $data_sep;
							$header_vclaim = $this->generate_header_sep('application/x-www-form-urlencoded');
							$response = requests::put($url_sep, $header_vclaim, json_encode($data_sep));
							$log[]['res_update_sep'] = $response;
							$ret = json_decode($response->body);
							$ret->kode_dpjp = $dokter->kode;
							$ret->kode_poli = $poli_tujuan_sep;
						}
					}
				}
			}

			if (vclaim_bpjs_version == 2 || in_array($modul_pengirim, module_yg_sudah_vclaim_v2)) {
				if (!empty($ret->response)) {
					$ret->response = $this->decrypt_lzstring($ret->response,$header_vclaim);
				}
			}

			$ret->log = $log;
			return $ret;
		} else {
			return null;
		}
	}
}

?>
