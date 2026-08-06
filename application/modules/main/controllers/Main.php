<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Main extends CI_Controller {
	var $access_trial_captcha = 0;
	var $access_trial_user = 0;
	var $access_trial_pwd = 0;

	var $max_access_trial_captcha = LOGIN_MAX_TRY_CAPTCHA;
	var $max_access_trial_user = LOGIN_MAX_TRY_USER;
	var $max_access_trial_pwd = LOGIN_MAX_TRY_PWD;
	var $message_trial = '';

	var $access_denied = 0;
	var $access_denied_reset_time = LOGIN_RESET_TIME;

	var $otp_max_try = LOGIN_OTP_MAX_TRY;
	var $otp_timeout = LOGIN_OTP_TIMEOUT;
	var $otp_max_resend = LOGIN_OTP_MAX_RESEND;

	function __construct() {
		parent::__construct();
		$this->load->library('session');
		$this->load->library('form_validation');
		$this->load->helper(array('url', 'application'));
		$this->load->model(array('main_model','administrasi/master_model'));
		

	}
	public function create_menu() {
	  auto_create_module_privileges();
  }

  public function validate($kode){
   $this->session->sess_destroy();
   $kode_pgw = substr(base64_decode($kode),0,4);

   $url = $this->input->get('url', true);
   $qry = $this->db->query("select mu_username, mu_password, mpg_nama,mpg_nip,mpg_foto from mst_pegawai a left join mst_user b on b.mst_peg_mpg_kode = a.mpg_kode where mpg_kode='".$kode_pgw."' ");
   $dt = $qry->row();
//echo "select mu_username, mu_password, mpg_nama,mpg_nip,mpg_foto from mst_pegawai a left join mst_user b on b.mst_peg_mpg_kode = a.mpg_kode where mpg_kode='".$kode_pgw."' ";
//print_r(array('url' => $url,'mpg_kode' => $kode_pgw, 'nama' => $dt->mpg_nama, 'nip' => $dt->mpg_nip, 'username' => $dt->mu_username, 'password' => $dt->mu_password )); exit;
//  echo 'ok';
   $menu['hide_ads'] = 1;
   $menu['bootstrap3'] = 1;
   $this->load->view('header',$menu);
   $this->load->view('main/validate',array('url' => $url,'mpg_kode' => $kode_pgw, 'nama' => $dt->mpg_nama, 'nip' => $dt->mpg_nip,'role'=>$qry, 'username' => $dt->mu_username, 'password' => $dt->mu_password ));
   $this->load->view('footer');
}

	public function login_form() {    
		$user_id = $this->session->userdata('userid');
		$url = $this->input->get('url', true);
		if(!IS_SIMETRISS_ONLINE){
			redirect('main/login?url=' . $url);
		}
		if (!empty($user_id)) {
			redirect('main/info_rs');
		} else {
			$this->check_access();
			$data = array();
			$data['form_action'] = site_url('main/login_process');
			$data['captcha_img'] = $this->create_captcha_image();
			$data['message_trial'] = $this->message_trial;
			$data['access_denied'] = $this->access_denied;
			$data['url'] = '';
			$menu['hide_ads'] = 1;
			$menu['bootstrap3'] = 1;
			$this->load->view('header_online_login',$menu);
			$this->load->view('login_online', $data);
			$this->load->view('footer_online_login');
		}
	}

	private function create_captcha_image(){
		$this->load->helper('captcha');
		$img_path = 'tmp_mount/captcha/';
		$vals = array(
			'img_path' => $img_path,
			'img_url' => base_url('tmp_mount/captcha'),
			'word_length' => 5,
			'font_size' => 50,
			'pool' => 'abcdefghjklmnprstuvwxz23456789'
		);
		$cap = create_captcha($vals);
		if($cap){
			$this->session->set_userdata('captcha_login', $cap['word']);
			$base64 = base64_encode(file_get_contents($img_path.$cap['filename']));
			$img = '<img src="data:image/jpg;base64,'.$base64.'" class="img img-responsive" style="height:50px;" alt="kode keamanan" />';
			return $img;
		}else{
			return '';
		}
	}

	private function check_access(){
		if(!empty($this->session->userdata('access_trial_captcha'))){
			$this->access_trial_captcha = $this->session->userdata('access_trial_captcha');
			$this->message_trial .= "kesalahan kode keamanan ".$this->access_trial_captcha." dari ".$this->max_access_trial_captcha." kali<br>";
		}
		if(!empty($this->session->userdata('access_trial_user'))){
			$this->access_trial_user = $this->session->userdata('access_trial_user');
			$this->message_trial .= "kesalahan akun  ".$this->access_trial_user." dari ".$this->max_access_trial_user." kali<br>";
		}
		if(!empty($this->session->userdata('access_trial_pwd'))){
			$this->access_trial_pwd = $this->session->userdata('access_trial_pwd');
			$this->message_trial .= "kesalahan user/password  ".$this->access_trial_pwd." dari ".$this->max_access_trial_pwd." kali<br>";
		}           
		if(($this->access_trial_captcha >= $this->max_access_trial_captcha) || ($this->access_trial_user >= $this->max_access_trial_user) || ($this->access_trial_pwd >= $this->max_access_trial_pwd)){
			$access_denied_time = 0;
			if(!empty($this->session->userdata('access_denied_time'))){
				$access_denied_time = $this->session->userdata('access_denied_time');
				$diff = time() - $access_denied_time;
				if($diff > $this->access_denied_reset_time){
					$this->access_denied = 0;
					$this->message_trial = '';
					$this->session->unset_userdata('access_trial_captcha');
					$this->session->unset_userdata('access_trial_user');
					$this->session->unset_userdata('access_trial_pwd');
					$this->session->unset_userdata('access_denied_time');
				}else{
					$this->access_denied = 1;
					$this->session->set_flashdata('message', 'akses di tolak !<br>reset dalam '.$this->waiting_time($this->access_denied_reset_time - $diff));
				}
			}else{
				$this->access_denied = 1;
				$this->session->set_userdata('access_denied_time', time());
				$this->session->set_flashdata('message', 'akses di tolak !<br>reset dalam '.$this->waiting_time($this->access_denied_reset_time));
			}
		}
	}

	private function waiting_time($second = 0){
		$msg = '';
		$hours = floor($second / 3600);
		$minutes = floor(($second / 60) % 60);
		$seconds = $second % 60;
		if($hours){
			$msg .= $hours." jam ";
		}
		if($minutes){
			$msg .= $minutes." menit ";
		}
		if($seconds){
			$msg .= $seconds." detik ";
		}
		return trim($msg);
	}

	public function login_otp($is_resend = '0') {
		$user_id = $this->session->userdata('userid');
		if (!empty($user_id)) {
			redirect('main/info_rs');
		}
		if(empty($is_resend)){
			$is_resend = $this->input->get('resendotp');
		}
		$otp_userid = $this->session->userdata('otp_userid');
		$otp_hp = $this->session->userdata('otp_hp');
		if (!empty($otp_userid)) {
			$otp_kode_input = $this->security->xss_clean($this->input->post('otpcode'));
			$otp_kode_ses = $this->session->userdata('otp_code');

			if(!empty($otp_kode_input) && !empty($otp_kode_ses)){
				$otp_time = $this->session->userdata('otp_time');
				$diff = time() - $otp_time;
				if($diff > $this->otp_timeout){
					/**
					 * unset session otp
					 * */
					$this->session->unset_userdata('otp_trial');
					$this->session->unset_userdata('otp_count_resend');
					$this->session->unset_userdata('otp_code');
					$this->session->unset_userdata('otp_time');
					$this->session->unset_userdata('otp_userid');
					$this->session->unset_userdata('otp_hp');
					$this->session->unset_userdata('otp_user');

					$this->session->set_flashdata('message', 'otp expired');
					redirect('main/login_form');
				}
				if(strtoupper($otp_kode_ses) == strtoupper($otp_kode_input)){
					$this->session->unset_userdata('otp_trial');
					$this->session->unset_userdata('otp_count_resend');
					$this->session->unset_userdata('otp_code');
					$this->session->unset_userdata('otp_time');

					$otp_user = $this->session->userdata('otp_user');
					$data_user = explode(',', $otp_user);
					$this->set_privilege($data_user);
					$this->session->set_flashdata('message', 'hore login berhasil, ambil previllages');
					redirect('main/info_rs');
				}else{
					$otp_count_try = 0;
					if(!empty($this->session->userdata('otp_trial'))){
						$otp_count_try = $this->session->userdata('otp_trial');
					}
					$this->session->set_userdata('otp_trial', $otp_count_try+1);
					if($otp_count_try > $this->otp_max_try){
						/**
						 * unset session otp
						 * */
						$this->session->unset_userdata('otp_trial');
						$this->session->unset_userdata('otp_count_resend');
						$this->session->unset_userdata('otp_code');
						$this->session->unset_userdata('otp_time');
						$this->session->unset_userdata('otp_userid');
						$this->session->unset_userdata('otp_hp');
						$this->session->unset_userdata('otp_user');

						$this->session->set_flashdata('message', 'kesempatan mencoba otp telah habis');
						redirect('main/login_form');
					}else{
						$this->session->set_flashdata('message', 'kode otp yang dimasukan salah');
						redirect('main/login_otp');
					}
				}
			}else{            
				if($is_resend == '1'){
					$otp_count_send = 0;
					if(!empty($this->session->userdata('otp_count_resend'))){
						$otp_count_send = $this->session->userdata('otp_count_resend');
					}
					if($otp_count_send > $this->otp_max_resend){
						/**
						 * unset session otp
						 * */
						$this->session->unset_userdata('otp_trial');
						$this->session->unset_userdata('otp_count_resend');
						$this->session->unset_userdata('otp_code');
						$this->session->unset_userdata('otp_time');
						$this->session->unset_userdata('otp_userid');
						$this->session->unset_userdata('otp_hp');
						$this->session->unset_userdata('otp_user');

						$this->session->set_flashdata('message', 'kesempatan kirim otp telah habis');
						redirect('main/login_form');
					}
					$otp_kode = strtoupper(generate_kode_unix(5));
					
					$this->session->set_userdata('otp_count_resend', $otp_count_send+1);
					$this->session->set_userdata('otp_code', $otp_kode);
					$this->session->set_userdata('otp_time', time());
					
					$textotp = "anda terdeteksi login pada sistem simetris. untuk dapat melanjutkan proses tersebut, silakan menggunakan kode otp berikut: ".$otp_kode;
					$send = simetris_wa($otp_hp, $textotp, '', LOGIN_OTP_CLIENT_ID, '', 'simetris_online',10);
					redirect('main/login_otp');
				}
				$otp_kode_ses = $this->session->userdata('otp_code');
				$otp_time = $this->session->userdata('otp_time');
				$diff = time() - $otp_time;

				$expired = $this->otp_timeout - $diff;
				if($expired <= 0){
					$expired = 0;
				}

				$message =  'silakan masukan kode otp yang kami kirim ke nomer '.$this->mask_mobile_no($otp_hp);
				$message .=  '<div class="timer pull-right" data-seconds-left="'.$expired.'"></div>';
				$data = array();
				$data['form_action'] = site_url('main/login_otp');
				$data['message'] = $message;
				$data['otp_expired'] = $expired;
				$data['url'] = '';
				$menu['bootstrap3'] = 1;
				$menu['hide_ads'] = 1;
				if($expired==0){
					redirect('/');
				}
				$this->load->view('header_online_login',$menu);
				$this->load->view('login_otp', $data);
				$this->load->view('footer_online_login');
			}        
		} else {
			redirect('main/login_form');
		}
	}

	public function login_totp() {
		$user_id = $this->session->userdata('userid');
		if (!empty($user_id)) {
			redirect('main/info_rs');
		}
		$otp_secret = $this->session->userdata('otp_secret');
		if (!empty($otp_secret)) {
			$otp_kode_input = $this->security->xss_clean($this->input->post('otpcode'));        

			if(!empty($otp_kode_input)){
				$this->load->library('totp');
			
				$digits = 6;
				$period = 30;
				$offset = 0;
				$algo = 'sha1';

				$otp_time = $this->session->userdata('otp_time');
				$diff = time() - $otp_time;
				if($diff > $this->otp_timeout){
					/**
					 * unset session otp
					 * */
					$this->session->unset_userdata('otp_trial');
					$this->session->unset_userdata('otp_count_resend');
					$this->session->unset_userdata('otp_code');
					$this->session->unset_userdata('otp_time');
					$this->session->unset_userdata('otp_userid');
					$this->session->unset_userdata('otp_hp');
					$this->session->unset_userdata('otp_user');
					$this->session->unset_userdata('otp_secret');

					$this->session->set_flashdata('message', 'totp expired');
					if(IS_SIMETRISS_ONLINE){
						redirect('main/login_form');    
					}else{
						redirect('main/login');
					}
				}
				if(totp::verif_otp($otp_kode_input, $otp_secret, $digits, $period, $algo, 1)){
					$this->session->unset_userdata('otp_trial');
					$this->session->unset_userdata('otp_count_resend');
					$this->session->unset_userdata('otp_code');
					$this->session->unset_userdata('otp_time');
					$this->session->unset_userdata('otp_secret');

					$otp_user = $this->session->userdata('otp_user');
					$data_user = explode(',', $otp_user);
					$this->set_privilege($data_user);
					$this->session->set_flashdata('message', 'hore login berhasil, ambil previllages');
					redirect('main/info_rs');
				}else{
					$otp_count_try = 0;
					if(!empty($this->session->userdata('otp_trial'))){
						$otp_count_try = $this->session->userdata('otp_trial');
					}
					$this->session->set_userdata('otp_trial', $otp_count_try+1);
					if($otp_count_try > $this->otp_max_try){
						/**
						 * unset session otp
						 * */
						$this->session->unset_userdata('otp_trial');
						$this->session->unset_userdata('otp_count_resend');
						$this->session->unset_userdata('otp_code');
						$this->session->unset_userdata('otp_time');
						$this->session->unset_userdata('otp_userid');
						$this->session->unset_userdata('otp_hp');
						$this->session->unset_userdata('otp_user');
						$this->session->unset_userdata('otp_secret');

						$this->session->set_flashdata('message', 'kesempatan mencoba totp telah habis');
						if(IS_SIMETRISS_ONLINE){
							redirect('main/login_form');    
						}else{
							redirect('main/login');
						}
					}else{
						$this->session->set_flashdata('message', 'kode totp yang dimasukan salah');
						redirect('main/login_totp');
					}
				}
			}else{            
				$otp_time = $this->session->userdata('otp_time');
				$diff = time() - $otp_time;

				$expired = $this->otp_timeout - $diff;
				if($expired <= 0){
					$expired = 0;
				}

				$message =  'silakan masukan kode totp dari aplikasi eprens';
				$message .=  '<div class="timer pull-right" data-seconds-left="'.$expired.'"></div>';
				$data = array();
				$data['form_action'] = site_url('main/login_totp');
				$data['message'] = $message;
				$data['otp_expired'] = $expired;
				$data['url'] = '';
				$menu['bootstrap3'] = 1;
				$menu['hide_ads'] = 1;
				if($expired==0){
					redirect('/');
				}
				$this->load->view('header_online_login',$menu);
				$this->load->view('login_totp', $data);
				$this->load->view('footer_online_login');
			}        
		} else {
			$this->session->set_flashdata('message', 'anda belum mengaktifkan totp pada aplikasi eprens');
			if(IS_SIMETRISS_ONLINE){
				redirect('main/login_form');    
			}else{
				redirect('main/login');
			}
		}
	}

	function mask_mobile_no($number){
		$number = str_replace(array("+"),"",$number);
		return substr($number, 0, 4) . '******' . substr($number, -2);
	}

	function set_privilege($data){
		/**
		 * 
		 * set user data session
		 * 
		 * */
		$app_default = $this->master_model->get_group($data[3]);
		$user_data = $this->master_model->get_user($data[1]);
		$is_dokter = false;
		if (!empty($user_data->mst_peg_mpg_kode)) {
			$is_dokter = $this->master_model->is_dokter($user_data->mst_peg_mpg_kode);
		}
		/*cek finger */
		// $data_finger = $this->setting_finger_model->get_finger($user_data->mst_peg_mpg_kode, true);
		// $has_finger = false;
		// $link_finger = "";
		// $link_verif = "";
		// $security_finger ='';
		// // $finger_login_callback ='';
		// if(!empty($data_finger) && count($data_finger)>0){
		// 	$security_finger=md5(rand()) ; /* use for verification finger print*/
		// 	$has_finger = true;
		// 	$link_finger = "finspot:fingerspot_ver;".base64_encode(site_url("/main/verifikasi?user_id=".$user_data->mst_peg_mpg_kode."&s=".$security_finger));
		// 	if($data_finger[0]['is_dokter']=== '1'){
		// 		$link_verif =  "finspot:fingerspot_ver;".base64_encode(site_url("/main/verifikasi_aksi?user_id=".$user_data->mst_peg_mpg_kode."&s=verif_action"));
		// 	}

		// 		// $finger_login_callback = site_url($url);
		// 	$tmp_userid = $data[1];
		// 	if(login_finger_user){
		// 		$data[1] =''; //aktifasi untuk force login dengan finger device				
		// 	}
			
		// }
		/*end cek finger */

		/* block ambil data semua group dari user login*/
		$group_unit_all_data = $this->master_model->get_all_group_id_by_user_id($data[1]);
		$string_unit_all = "";
		foreach ($group_unit_all_data as $key => $value) {
			$string_unit_all.=$value['mst_instalasi_mins_kode']."#";
		}
		$group_unit_all = substr($string_unit_all, 0, -1);
		/* end block */


		$unit_default = !empty($app_default[0]->mst_instalasi_mins_kode_def) ? $app_default[0]->mst_instalasi_mins_kode_def : '';
		$level_default = strlen($unit_default);
		switch ($level_default) {
			case '2':
			$level_default = 1;
			break;

			case '4':
			$level_default = 2;
			break;

			case '6':
			$level_default = 3;
			break;
			default:
			$level_default = '';
			break;
		}

		if ($data[3] == 116) {
			$isadmin = 1;
		}else{
			$isadmin = 0;
		}

			//get privileges
			// $list_group = $this->master_model->get_user($data[1]); 
		if (!empty($user_data->group_list)) {
			foreach ($user_data->group_list as $key => $value) {
				$usergrouplist[] = $value['id'];
			}
		}

		$privileges = '';
		foreach ($user_data->group_list as $lgkey => $lgval) {
			$privileges .= $this->master_model->get_group_priveleges($lgval['id']);
		}
		

			//set session
		$userdata = array(
			'userid' => $data[1],
			'username' => $data[2],
			'usergroupid' => $data[3],
			'usergrouplist' => $usergrouplist,
			'fullname' => !empty($data[4]) ? str_replace('#', ',', $data[4]) : '',
			'isdokter' => $is_dokter ? 1 : 0,
			'isresiden' => !empty($data[5]) ? $data[5] : '',
			'usernik' => !empty($data[6]) ? $data[6] : '',
			'fullname_pegawai' => !empty($data[7]) ? $data[7] : '',
			'islock' => 'false',
			'defaultappid' => $app_default[0]->mst_application_ma_id,
			'group_unit' => $app_default[0]->mst_instalasi_mins_kode,
			'group_all_unit' => $group_unit_all?$group_unit_all:'',
			'privileges' => $privileges,
			'isadmin' => $isadmin,
			'unit_default' => $unit_default,
			'level_default' => $level_default,
			'unit_satker_group' => $app_default[0]->mst_unit_msu_kode,
			'unit_satker_user' => $user_data->mst_unit_user,
			'from_anjungan' => $from_anjungan,
			'is_smf' => $user_data->is_smf,
			'kode_smf' => $user_data->kode_smf,
			'has_finger' => $has_finger,
			'login_finger' => false,
			'link_finger' => $link_finger,
			'link_verif' =>$link_verif,
			'tmp_userid' => $tmp_userid,
			'security_finger' => $security_finger,
			'afterlogin' => 1,
			// 'finger_login_callback' => $finger_login_callback
		);

		//pr($userdata);

		$this->session->set_userdata($userdata);
		
			//update ip dan last_activity
		$this->main_model->update_last_login($data[1]);
	}

	public function login_process() {
		$this->check_access();
		if($this->access_denied == 1){
			redirect('main/login_form');
		}

		$data = array();
		$data['form_action'] = site_url('main/login_process');     

		$this->form_validation->set_rules('username', 'username', 'required');
		$this->form_validation->set_rules('password', 'password', 'required');
		$this->form_validation->set_rules('security_key', 'kode keamanan', 'required');
		if ($this->form_validation->run() == true) {
			$input_security_key = $this->security->xss_clean($this->input->post('security_key'));
			$captcha = $this->session->userdata('captcha_login');
			if(strtoupper($input_security_key) == strtoupper($captcha)){
				$this->session->set_userdata('access_trial_captcha', 0);
				$this->session->unset_userdata('captcha_login');
				$username = $this->security->xss_clean($this->input->post('username'));
				$password_str = $this->security->xss_clean($this->input->post('password'));
				$password = $this->encryption->sha1($password_str);

				$string = $this->main_model->login($username, $password);

				// index 0: true/false | index 1: userid | index 2: username | index 3: usergroup
				$data = explode(',', $string);
				if (!empty($data[7]) && $data[8] == '0') {
					$this->session->set_userdata('access_trial_pwd', $this->access_trial_pwd+1);
					$this->session->set_flashdata('message', 'login belum berhasil. status pegawai sudah tidak aktif');
					redirect('main/login_form');
				} else if ($data[0] == 'false') {
					$this->session->set_userdata('access_trial_pwd', $this->access_trial_pwd+1);
					$this->session->set_flashdata('message', 'login belum berhasil. silakan coba lagi');
					redirect('main/login_form');
				} else {
					$this->session->unset_userdata('access_trial_captcha');
					$this->session->unset_userdata('access_trial_user');
					$this->session->unset_userdata('access_trial_pwd');
					$this->session->unset_userdata('access_denied_time');

					$this->session->set_flashdata('message_success', 'login berhasil');
					$user_id = $data[1];
					$access_online = $this->main_model->check_access_online($user_id);
					if($access_online){
						$user = $this->main_model->get_by('mst_user', "mu_userid = '$user_id'", true);
						if($user && empty($user->mu_new_password)){
							$this->load->model('administrasi/profil_model');
							$this->profil_model->update_new_password($data[1], $password_str);
						}
						$no_hp = null;                    
						$pegawai = $this->main_model->get_by('mst_pegawai', "mpg_kode = '$user->mst_peg_mpg_kode'", true);
						if(!empty($pegawai)){
							$no_hp = $pegawai->mpg_hp;
						}else{
							$residen = $this->main_model->get_by('mst_peg_resident', "mpres_kode = '$user->mst_peg_res_mpres_kode'", true);    
							if(!empty($residen)){
								$no_hp = $residen->mpres_nohp;
							}
						}
						
						if(login_otp_tipe == 'totp'){
							$secret = null;
							if(!empty($pegawai)){
								$where_auth = array(
									'mst_pegawai_mpg_kode' => $pegawai->mpg_kode,
									'man_nip' => $pegawai->mpg_nip,
									'man_is_daftar' => '1',
									'man_is_batal' => '0'
								);
								$auth = $this->main_model->get_by('mst_autentifikasi_android', $where_auth, true);    
								$secret = !empty($auth) && !empty($auth->man_secret_key_totp)?$auth->man_secret_key_totp:null;
							}else if(!empty($residen)){
								$where_auth = array(
									'mst_peg_resident_mpres_kode' => $residen->mpres_kode,
									'man_is_daftar' => '1',
									'man_is_batal' => '0'
								);
								$auth = $this->main_model->get_by('mst_autentifikasi_android', $where_auth, true);    
								$secret = !empty($auth) && !empty($auth->man_secret_key_totp)?$auth->man_secret_key_totp:null;
							}
							$tmp_user = array(
								'otp_userid' => $user_id,
								'otp_hp' => $no_hp,
								'otp_user' => $string,
								'otp_secret' => $secret,
								'otp_time' => time()
							);
							$this->session->set_userdata($tmp_user);
							redirect('main/login_totp');    
						}else{
							$tmp_user = array(
								'otp_userid' => $user_id,
								'otp_hp' => $no_hp,
								'otp_user' => $string
							);
							$this->session->set_userdata($tmp_user);
							redirect('main/login_otp?resendotp=1');    
						}
					}else{
						$this->session->set_flashdata('message', 'akun anda tidak diizinkan mengakses sistem ini.');
						redirect('main/login_form');
					}
				}
			}else{
				$this->session->set_userdata('access_trial_captcha', $this->access_trial_captcha+1);
				$this->session->set_flashdata('message', 'kode keamanan salah, pastikan anda memasukan kode yang benar.');
				redirect('main/login_form');
			}
		} else {
			$data['captcha_img'] = $this->create_captcha_image();
			$data['message_trial'] = $this->message_trial;
			$data['access_denied'] = $this->access_denied;
			$data['url'] = $url;
			$menu['hide_ads'] = 1;
			$this->load->view('header_online_login',$menu);
			$this->load->view('login_online', $data);
			$this->load->view('footer_online_login');
		}
	}

	public function login() {
		$url = $this->input->get('url', true);
		if(IS_SIMETRISS_ONLINE){
			redirect('main/login_form?url=' . $url);
		}

		/**
		 * cek login khusus
		 * 
		 * */
		if(RESTRICTED_DOMAIN == true){
			$server_domain = isset($_SERVER['server_name'])?$_SERVER['server_name']:'';
			if(empty($server_domain)){
				$server_domain = isset($_SERVER['http_host'])?$_SERVER['http_host']:'';
			}
			$ip_client = isset($_SERVER['remote_addr'])?$_SERVER['remote_addr']:'';
			$arr_domain_simetris = LIST_DOMAIN_SIMETRIS;
			$arr_ip_dev = LIST_IP_DEV;

			if(!in_array($server_domain, $arr_domain_simetris)){
				$is_local = 0;
				if (is_array($arr_ip_dev)) {
					$i = 0;
					while($i < count($arr_ip_dev) && $is_local == 0){
						if(strpos('ip'.$ip_client, $arr_ip_dev[$i]) > 0){
							$is_local = 1;
						}
						$i++;
					}
					if($is_local == 0){
						header("location: ".REDIRECT_DEFAULT_DOMAIN);
						exit();
					}
				}
			}
		}

		$this->userid = $this->session->userdata('userid');

		$from_anjungan = !empty($_POST['from_anjungan']) ? $_POST['from_anjungan'] : 0;

		if (empty($this->userid)) {
			if (!(empty($_POST['username']))) {
				$url = $this->security->xss_clean($this->input->post('url'));
				$username = $this->security->xss_clean($this->input->post('username'));
				$password = $this->security->xss_clean($this->input->post('password'));
				$password = $this->encryption->sha1($password);
				/*echo $username."-".$password."-".strlen($password);*/
				$string = $this->main_model->login($username, $password);
// pr($string);exit;
				/*index 0: true/false | index 1: userid | index 2: username | index 3: usergroup*/
				$data = explode(',', $string);

				// -- Auto-provisioning: jika tidak ditemukan di DB lokal, cek External API --
				if ($data[0] === 'false') {
					$this->load->library('keycloak_oidc');
					if ($this->keycloak_oidc->is_enabled()) {
						$password_str = $this->security->xss_clean($this->input->post('password'));
						$ext_user = $this->keycloak_oidc->get_user_from_external_api($username, '', $password_str);
						if ($ext_user !== FALSE && ($ext_user['is_aktif'] ?? '1') !== '0') {
							$email = !empty($ext_user['email']) ? $ext_user['email'] : ($username . '@rs.id');
							$ext_user['email']       = $email;
							$ext_user['group_id']    = $this->keycloak_oidc->get_default_group_id();
							$ext_user['mu_password'] = $password; // sha1 agar re-login berhasil
							// Buat akun di Keycloak (boleh gagal, user tetap bisa login lokal)
							$this->keycloak_oidc->admin_create_user($ext_user, $password_str);
							// Insert ke DB lokal
							$new_id = $this->main_model->insert_sso_user($ext_user);
							if ($new_id !== FALSE) {
								// Re-login dengan credential yang sama
								$string = $this->main_model->login($username, $password);
								$data   = explode(',', $string);
								log_message('info', 'login: auto-provisioning berhasil untuk user=' . $username);
							}
						}
					}
				}
				// ---------------------------------------------------------------------

			if(config_item('single_active_login') && config_item('sess_driver')=='database'){
				if(empty($_POST['logout_user_aktif'])){
					$user_aktif = $this->check_user_aktif($data,$this->input->ip_address());
					if(!empty($user_aktif)){
						echo json_encode(array('status' => 3,'url' => '', 'tampilkan_konfirmasi_login'=>1,'jumlah_user_yg_aktif'=>count($user_aktif)));
						return;
					}
				}else if($_POST['logout_user_aktif']==1){
					$this->delete_others($data,$this->input->ip_address());
				}
			}

				if (!empty($data[7]) && $data[8] == '0') {
					$error_message = 'login belum berhasil. status pegawai sudah tidak aktif';
					$this->session->set_flashdata('error', $error_message);
					echo json_encode(array('status' => 2,'url' => $url,'message'=>$error_message));
				} else if ($data[0] == 'false') {
					$this->session->set_flashdata('error', 'login belum berhasil. silakan coba lagi');
					/* proses login diganti menggunakan ajax*/
					echo json_encode(array('status' => 2,'url' => $url,'data'=>$data));
				} else {
					$app_default = $this->master_model->get_group($data[3]);
					$user_data = $this->master_model->get_user($data[1]);
					if($user_data && $user_data->is_new_encrypt == '0'){
						$this->load->model('administrasi/profil_model');
						$this->profil_model->updateNewPassword($data[1], $this->security->xss_clean($this->input->post('password')));
					}
					/*cek finger */
					// $data_finger = $this->setting_finger_model->get_finger($user_data->mst_peg_mpg_kode, true);
					// $has_finger = false;
					// $link_finger = "";
					// $link_verif = "";
					// $security_finger ='';
					// // $finger_login_callback ='';
					// if(!empty($data_finger) && count($data_finger)>0){
					// 	$security_finger=md5(rand()) ; /* use for verification finger print*/
					// 	// $has_finger = true;  //aktifasi untuk force login dengan finger device
					// 	$link_finger = "finspot:fingerspot_ver;".base64_encode(site_url("/main/verifikasi?user_id=".$user_data->mst_peg_mpg_kode."&s=".$security_finger));
					// 	// if($data_finger[0]['is_dokter']=== '1'){
					// 		$link_verif =  "finspot:fingerspot_ver;".base64_encode(site_url("/main/verifikasi_aksi?user_id=".$user_data->mst_peg_mpg_kode."&s=verif_action"));
					// 	// }

					// 		// $finger_login_callback = site_url($url);
					// 	$tmp_userid = $data[1];
					// 	if(LOGIN_FINGER_USER){
					// 		$data[1] =''; //aktifasi untuk force login dengan finger device
					// 	}
					// }
					/*end cek finger */

					$two_auth = 0;
					//cek status otp
					// if(defined('LOGIN_OTP_RSS_AKTIF')){
					// 	$tipe_otp = LOGIN_OTP_RSS_AKTIF;

					// 	if($tipe_otp == 'totp'){
					// 		$two_auth = 1;
					// 		$secret = null;
					// 		$user_id =  $data[1];
					// 		$kode_pagawai = $user_data->mst_peg_mpg_kode;
					// 		$is_residen = $user_data->mu_is_resident;
					// 		$kode_residen = $user_data->mst_peg_res_mpres_kode;
					// 		if(!empty($kode_pagawai) && $is_residen != '1'){
					// 			$where_auth = array(
					// 				'mst_pegawai_mpg_kode' => $kode_pagawai,
					// 				'man_is_daftar' => '1',
					// 				'man_is_batal' => '0'
					// 			);
					// 			$auth = $this->main_model->get_by('mst_autentifikasi_android', $where_auth, true);    
					// 			$secret = !empty($auth) && !empty($auth->man_secret_key_totp)?$auth->man_secret_key_totp:null;
					// 		}else if(!empty($kode_residen) && $is_residen == '1'){
					// 			$where_auth = array(
					// 				'mst_peg_resident_mpres_kode' => $$kode_residen,
					// 				'man_is_daftar' => '1',
					// 				'man_is_batal' => '0'
					// 			);
					// 			$auth = $this->main_model->get_by('mst_autentifikasi_android', $where_auth, true);    
					// 			$secret = !empty($auth) && !empty($auth->man_secret_key_totp)?$auth->man_secret_key_totp:null;
					// 		}
					// 		$tmp_user = array(
					// 			'otp_userid' => $user_id,
					// 			'otp_hp' => '',
					// 			'otp_user' => $string,
					// 			'otp_secret' => $secret,
					// 			'otp_time' => time()
					// 		);
					// 		$this->session->set_userdata($tmp_user);
					// 		$url = site_url('main/login_totp');
					// 		echo json_encode(array('status' => 1,'url' => $url, 'is_smf' => $user_data->is_smf, 'kode_smf' => $user_data->kode_smf,'has_finger'=>$has_finger,'link_finger'=>$link_finger));
					// 	}


					// }
					if($two_auth == 0){
						$this->set_privilege($data);
						/* proses login diganti menggunakan ajax*/
						echo json_encode(array('status' => 1,'url' => $url, 'is_smf' => $user_data->is_smf, 'kode_smf' => $user_data->kode_smf,'has_finger'=>$has_finger,'link_finger'=>$link_finger));
					}
				}
			}else{
				if(IS_SIMETRISS_ONLINE){
					$data['form_action'] = site_url('main/login_process');
					$data['captcha_img'] = $this->create_captcha_image();
					$data['message_trial'] = $this->message_trial;
					$data['access_denied'] = $this->access_denied;
					$data['url'] = '';
				}
				$menu['hide_ads'] = 1;
				$menu['bootstrap3'] = 1;
				$this->config->load('keycloak', TRUE);
				$sso_enabled = $this->config->item('keycloak_enabled', 'keycloak');
				$this->load->view('header',$menu);
				$this->load->view('login_form',array('url' => $url, 'sso_enabled' => $sso_enabled));
				$this->load->view('footer');
			}
				//auto_create_module_privileges();
		}
		else {
				// redirect('administrasi/mst');
			if ($url) {
				redirect($url);
			} else {
				$is_from_anjungan = $this->session->userdata('from_anjungan');
				if ($is_from_anjungan) {
					redirect('jasa_pelayanan/anjungan');
				} else {
					redirect('main/info_rs');
				}
			}

		}
	}

	function relogin() {
		$inputs = $this->input->post();
		$res = $this->main_model->relogin($inputs['reuserid'], $inputs['repassword']);
		echo json_encode($res);
	}

	function set_residen_session() {
		$inputs = $this->input->post();
		try {
			$userdata = array(
				'nama_residen' => $inputs['nama_residen'],
				'mpg_kode_dpjp' => $inputs['mpg_kode_dpjp'],
				'mpg_nama_dpjp' => $inputs['mpg_nama_dpjp'],
			);
			$this->session->set_userdata($userdata);
			echo json_encode(1);
		} catch (exception $e) {
			echo json_encode(0);
		}
	}

	function setlock($lock = false) {
		$is_lock = $this->input->post('is_lock');
		if(!$is_lock) {
			$is_lock = $lock;
		}
		$is_lock = false;
		//$this->session->set_userdata(array('islock' => $is_lock));
		echo json_encode($is_lock);
	}

	function logout() {
		$is_from_anjungan = $this->session->userdata('from_anjungan');
		$is_sso = $this->session->userdata('sso_login');
		$sso_refresh_token = $this->session->userdata('sso_refresh_token');
		$url = $this->input->get('url', true);
		$this->session->sess_destroy();

		// Logout dari Keycloak via server-side API
		if ($is_sso && !empty($sso_refresh_token)) {
			$this->load->library('keycloak_oidc');
			$this->keycloak_oidc->server_logout($sso_refresh_token);
		}

		if ($is_from_anjungan) {
			redirect('anjungan');
		} else {
			if(IS_SIMETRISS_ONLINE){
				redirect('main/login_form?url=' . $url);
			}else{
				redirect('main/login?url=' . $url);
			}
		}
	}

	// -------------------------------------------------------------------------
	// SSO Activation ? untuk user yang belum punya akun di Keycloak
	// -------------------------------------------------------------------------

	/**
	 * Tampilkan form aktivasi SSO (input username + password external system).
	 */
	public function sso_activate() {
		$this->load->library('keycloak_oidc');

		if (!$this->keycloak_oidc->is_enabled()) {
			$this->session->set_flashdata('error', 'SSO belum diaktifkan.');
			redirect('main/login_form');
			return;
		}

		$data = array(
			'error'   => $this->session->flashdata('error'),
			'success' => $this->session->flashdata('success'),
		);

		$menu['hide_ads']   = 1;
		$menu['bootstrap3'] = 1;
		$this->load->view('header', $menu);
		$this->load->view('main/sso_activate', $data);
		$this->load->view('footer');
	}

	/**
	 * Proses form aktivasi SSO.
	 * 1. Verifikasi username + password ke External API
	 * 2. Buat akun user di Keycloak (Admin API)
	 * 3. Insert mst_pegawai + mst_user di DB lokal
	 * 4. Redirect ke Keycloak OIDC login
	 */
	public function sso_activate_process() {
		$this->load->library('keycloak_oidc');

		if (!$this->keycloak_oidc->is_enabled()) {
			$this->session->set_flashdata('error', 'SSO belum diaktifkan.');
			redirect('main/login_form');
			return;
		}

		$username = $this->input->post('username', TRUE);
		$password = $this->input->post('password', TRUE);

		if (empty($username) || empty($password)) {
			$this->session->set_flashdata('error', 'Username dan password wajib diisi.');
			redirect('main/sso_activate');
			return;
		}

		// -- 1. Verifikasi ke External API dengan kredensial user --------------
		$ext_user = $this->keycloak_oidc->get_user_from_external_api($username, '', $password);

		if ($ext_user === FALSE) {
			$this->session->set_flashdata('error', 'Username atau password tidak valid. Pastikan menggunakan kredensial sistem kepegawaian.');
			redirect('main/sso_activate');
			return;
		}

		if ($ext_user['is_aktif'] === '0') {
			$this->session->set_flashdata('error', 'Akun pegawai sudah tidak aktif. Hubungi administrator.');
			redirect('main/sso_activate');
			return;
		}

		// Isi email dari external API jika kosong
		$email = !empty($ext_user['email']) ? $ext_user['email'] : ($username . '@rs.id');

		// -- 2. Buat akun di Keycloak (Admin API) ------------------------------
		$keycloak_uuid = $this->keycloak_oidc->admin_create_user($ext_user, $password);

		if ($keycloak_uuid === FALSE) {
			log_message('error', 'sso_activate_process: gagal buat user Keycloak untuk ' . $username);
			$this->session->set_flashdata('error', 'Gagal membuat akun SSO di server. Hubungi administrator.');
			redirect('main/sso_activate');
			return;
		}

		// -- 3. Insert ke DB lokal jika belum ada ------------------------------
		$existing = $this->main_model->login_by_email($email);
		if (explode(',', $existing)[0] === 'false') {
			$ext_user['email']    = $email;
			$ext_user['group_id'] = $this->keycloak_oidc->get_default_group_id();
			$new_id = $this->main_model->insert_sso_user($ext_user);

			if ($new_id === FALSE) {
				log_message('error', 'sso_activate_process: gagal insert DB lokal untuk ' . $username);
				$this->session->set_flashdata('error', 'Akun SSO berhasil dibuat namun gagal menyimpan ke sistem lokal. Hubungi administrator.');
				redirect('main/sso_activate');
				return;
			}

			// Simpan app_local_user_id sebagai atribut Keycloak
			$this->keycloak_oidc->admin_update_user_attributes(
				$keycloak_uuid,
				array('app_local_user_id' => array((string) $new_id))
			);

			log_message('info', 'sso_activate_process: user ' . $username . ' berhasil di-provisioning, mu_userid=' . $new_id);
		} else {
			log_message('info', 'sso_activate_process: user ' . $email . ' sudah ada di DB lokal, skip insert.');
		}

		// -- 4. Redirect ke Keycloak OIDC login --------------------------------
		$this->session->set_flashdata('success', 'Akun SSO berhasil diaktifkan! Silakan login dengan username dan password Anda.');
		$redirect_uri = site_url('main/sso_callback');
		$auth_url     = $this->keycloak_oidc->get_auth_url($redirect_uri);
		redirect($auth_url);
	}

	/**
	 * SSO Login - redirect ke Keycloak
	 */
	public function sso_login() {
		$this->load->library('keycloak_oidc');

		if (!$this->keycloak_oidc->is_enabled()) {
			$this->session->set_flashdata('error', 'SSO belum diaktifkan.');
			redirect('main/login');
			return;
		}

		$redirect_uri = site_url('main/sso_callback');
		$auth_url = $this->keycloak_oidc->get_auth_url($redirect_uri);
		redirect($auth_url);
	}

	/**
	 * SSO Callback - dipanggil oleh Keycloak setelah autentikasi
	 */
	public function sso_callback() {
		$this->load->library('keycloak_oidc');

		// Cek error dari Keycloak
		$error = $this->input->get('error', TRUE);
		if (!empty($error)) {
			$error_desc = $this->input->get('error_description', TRUE);
			log_message('error', 'Keycloak SSO error: ' . $error . ' - ' . $error_desc);
			$this->session->set_flashdata('error', 'Login SSO gagal: ' . (!empty($error_desc) ? $error_desc : $error));
			redirect('main/login');
			return;
		}

		// Validasi state (CSRF protection)
		$state = $this->input->get('state', TRUE);
		if (!$this->keycloak_oidc->validate_state($state)) {
			log_message('error', 'Keycloak SSO: invalid state parameter');
			$this->session->set_flashdata('error', 'Login SSO gagal: sesi tidak valid. Silakan coba lagi.');
			redirect('main/login');
			return;
		}

		// Ambil authorization code
		$code = $this->input->get('code', TRUE);
		if (empty($code)) {
			log_message('error', 'Keycloak SSO: no authorization code received');
			$this->session->set_flashdata('error', 'Login SSO gagal: kode otorisasi tidak diterima.');
			redirect('main/login');
			return;
		}

		// Exchange code untuk tokens
		$redirect_uri = site_url('main/sso_callback');
		$tokens = $this->keycloak_oidc->exchange_code($code, $redirect_uri);
		if ($tokens === FALSE) {
			$this->session->set_flashdata('error', 'Login SSO gagal: tidak dapat memverifikasi dengan server SSO.');
			redirect('main/login');
			return;
		}

		// Ambil email dari userinfo endpoint (primary)
		$email = NULL;
		$userinfo = $this->keycloak_oidc->get_userinfo($tokens['access_token']);
		if ($userinfo !== FALSE && !empty($userinfo['email'])) {
			$email = $userinfo['email'];
		}

		// Fallback: decode id_token
		if (empty($email) && !empty($tokens['id_token'])) {
			$claims = $this->keycloak_oidc->decode_id_token($tokens['id_token']);
			if ($claims !== FALSE && !empty($claims['email'])) {
				$email = $claims['email'];
			}
		}

		if (empty($email)) {
			log_message('error', 'Keycloak SSO: no email found in userinfo or id_token');
			$this->session->set_flashdata('error', 'Login SSO gagal: email tidak ditemukan dari server SSO.');
			redirect('main/login');
			return;
		}

		// -- Cek user di database lokal berdasarkan email ----------------------
		$string = $this->main_model->login_by_email($email);
		$data   = explode(',', $string);

		if ($data[0] == 'false') {
			// -- User TIDAK ditemukan di DB lokal ? coba External API ----------
			log_message('info', 'SSO callback: user ' . $email . ' tidak ada di DB lokal, cek External API.');

			// preferred_username dari Keycloak dipakai sebagai userName ke external API
			$keycloak_username = !empty($userinfo['preferred_username'])
				? $userinfo['preferred_username']
				: $email;

			$ext_user = $this->keycloak_oidc->get_user_from_external_api($keycloak_username, $email);

			if ($ext_user === FALSE) {
				log_message('error', 'SSO callback: user ' . $keycloak_username . ' tidak ditemukan di External API.');
				$this->session->set_flashdata('error',
					'Login SSO gagal: akun dengan email ' . htmlspecialchars($email) .
					' tidak ditemukan. Hubungi administrator.');
				redirect('main/login');
				return;
			}

			// Fallback nama dari Keycloak jika external API tidak memberikan
			if (empty($ext_user['nama_lengkap']) && !empty($userinfo['name'])) {
				$ext_user['nama_lengkap'] = $userinfo['name'];
			}
			$ext_user['email'] = $email;

			// Pakai default group jika External API tidak memberikan group_id
			if (empty($ext_user['group_id'])) {
				$ext_user['group_id'] = $this->keycloak_oidc->get_default_group_id();
			}

			// -- Insert ke DB lokal ---------------------------------------------
			$new_userid = $this->main_model->insert_sso_user($ext_user);

			if ($new_userid === FALSE) {
				log_message('error', 'SSO callback: gagal insert user SSO baru untuk email ' . $email);
				$this->session->set_flashdata('error',
					'Login SSO gagal: tidak dapat membuat akun lokal. Hubungi administrator.');
				redirect('main/login');
				return;
			}

			log_message('info', 'SSO callback: user ' . $email . ' berhasil di-provisioning, mu_userid=' . $new_userid);

			// -- Update atribut user di Keycloak (Admin API) --------------------
			// Simpan app_local_user_id sebagai atribut di Keycloak agar lookup
			// berikutnya bisa menggunakan sub ? local_id tanpa External API.
			if (!empty($userinfo['sub'])) {
				$updated = $this->keycloak_oidc->admin_update_user_attributes(
					$userinfo['sub'],
					array('app_local_user_id' => array((string) $new_userid))
				);
				if (!$updated) {
					// Non-fatal: user sudah masuk, hanya atribut Keycloak yang gagal disimpan
					log_message('error', 'SSO callback: gagal update atribut Keycloak untuk sub=' . $userinfo['sub']);
				}
			}

			// Ambil ulang data user yang baru di-insert untuk login
			$string = $this->main_model->login_by_email($email);
			$data   = explode(',', $string);

			if ($data[0] == 'false') {
				log_message('error', 'SSO callback: user baru tidak ditemukan setelah insert, email=' . $email);
				$this->session->set_flashdata('error',
					'Login SSO gagal: akun berhasil dibuat namun tidak dapat dimuat. Coba login kembali.');
				redirect('main/login');
				return;
			}
		}

		// -- Cek status pegawai aktif -------------------------------------------
		if (!empty($data[7]) && $data[8] == '0') {
			$this->session->set_flashdata('error', 'Login SSO belum berhasil. Status pegawai sudah tidak aktif.');
			redirect('main/login');
			return;
		}

		// -- Set privilege (session) ? sama seperti login biasa -----------------
		$this->set_privilege($data);

		// Tandai sebagai SSO login (untuk logout via Keycloak)
		$this->session->set_userdata('sso_login', true);
		if (!empty($tokens['refresh_token'])) {
			$this->session->set_userdata('sso_refresh_token', $tokens['refresh_token']);
		}

		redirect('main/info_rs');
	}

	function logout_ajax()
	{
		session_start();
		$is_from_anjungan = $this->session->userdata('from_anjungan');
		$is_sso = $this->session->userdata('sso_login');
		$sso_refresh_token = $this->session->userdata('sso_refresh_token');
		$username_login = $this->session->userdata('username');
		$_SESSION=array();
		$this->session->sess_destroy();

		// Logout dari Keycloak via server-side API
		if ($is_sso && !empty($sso_refresh_token)) {
			$this->load->library('keycloak_oidc');
			$this->keycloak_oidc->server_logout($sso_refresh_token);
		}

		$response  = array(
			'success'=>false,
			'redirect'=>'',
			'msg' =>'proses logout gagal',
			'waktu' => date('d-m-y h:i:s')
		);

		if ($is_from_anjungan) {
			$response['success']= true;
			$response['redirect']= site_url('anjungan');
			$response['msg']= 'proses logout berhasil dilakukan.';
		} else {
			if($this->session->userdata('username') ==''){
				$response['success']= true;
				$response['username']= $username_login;
				$response['redirect']= site_url('main/login');
				$response['msg']= 'proses logout berhasil dilakukan.';
			}else{
				$response['success']= false;
				$response['redirect']= '';
				$response['msg']= 'proses logout gagal.';
			}
		}

		echo json_encode($response);
	}

	function logoutforsavetheworld(){
		/*
		note : 
		fungsi ini hanya akan digunakan pada masa transisi php5 ke php7.
		tujuannya agar ketika logout dari php5 maka akan otomatis php7 juga logout, begitu juga sebaliknya.
		
		jangan lupa setelah semua termigrasi fungsi ini di disable
		
		rule : 
		simrs.uti logout akan memanggil simteris.rss logout
		begitu juga sebaliknya.
		*/
		$turnback = $_GET['turnback']?$_GET['turnback']:0;
		if($turnback){
			$this->session->sess_destroy();
			if(!empty($_GET['site'])){
				redirect($_GET['site']);
			}else{
				redirect("http://simrs.uti");
			}
		}else{
			$logout_website_yang_lain = "http://simrs.uti/index.php/main/logoutforsavetheworld?turnback=1&site=".site_url();
			redirect($logout_website_yang_lain);
		}
	}

	function setheader() {
		if ($this->session->userdata('jumbotron') == '') {
			$this->session->set_userdata(array('jumbotron' => 'hide'));
		} else {
			$this->session->set_userdata(array('jumbotron' => ''));
		}
	}

	function set_application_menu() {
		if (!empty($_POST['id']) && !empty($_POST['status'])) {
			if ($_POST['status'] == 'close') {
				$this->session->set_userdata(array($_POST['id'] => 'hide'));
			} elseif ($_POST['status'] == 'open') {
				// $this->session->set_userdata(array($_POST['id'] => 'default'));
				$this->session->set_userdata(array('nav_menu_31' => 'default'));
			}
		}
	}

	function set_nav_color() {
		session_write_close();
		if (!empty($_POST['id'])) {
			$navcolor = $this->session->userdata('navcolor');
			if ($navcolor != $_POST['id']) {
				$this->session->set_userdata(array('navcolor' => $_POST['id']));
			}
		}
	}

	function cek_printer() {
		$params = array(
			':ipaddr' => $_SERVER['remote_addr'],
			':retval' => ''
		);
		$cek = $this->main_model->cek_printer($params);

		echo $cek;
	}

	function sock_open() {
		$fp = fsockopen("192.168.100.99", 6969, $errno, $errstr, 30);
//        $data="stuff=test\r\n";
//$data=urlencode($data);
		if (!$fp) {
			echo "error: $errno - $errstr<br />\n";
		} else {
			$out = 'bla bla bla blabla blabla blabla blabla blabla blabla blabla bla';
//            $out = "post /script.php http/1.0\r\n";
//    $out .= "host: www.webste.com\r\n";
//    $out .= 'content-type: application/x-www-form-urlencoded\r\n';
//    $out .= 'content-length: ' . strlen($data) . '\r\n\r\n';
//    $out .= "connection: close\r\n\r\n";
			fwrite($fp, $out);
			while (!feof($fp)) {
				echo fgets($fp, 128);
			}
			fclose($fp);
		}
	}

	public function setmodul($app_id=''){
		$this->session->set_userdata(array('defaultappid'=>$app_id));
		// redirect('administrasi/mst');
		redirect('main/info_rs');
	}

	public function list_printer_by_ip_user() {
//        $ip = $_SERVER['remote_addr'];
		$ip = '';
		$this->db->where('sprinta_ipuser', $ip);
		$this->db->join('mst_kode_cetak','set_printer_auto.mst_kd_cetak_mkctk_kode=mst_kode_cetak.mkctk_kode');
		$data = $this->db->get('set_printer_auto');

		if($data->num_rows() > 0) {
			echo 'list printer by ip user: <br/>';
			$i = 1;
			foreach ($data->result() as $row) {
				echo $i++. '. '. $row->mkctk_nama_var. '<br/>';
			}
		}
	}

	function get_session_time_left() {
		$ci = & get_instance();
		$sess_time_left    = 0;
		$sess_exp_time     = $ci->config->config["sess_expiration"];
		$curr_time        = time();
		$last_activity = $this->session->userdata['last_activity'];
		$sess_time_left = ($sess_exp_time - ($curr_time - $last_activity))*1000;
		echo $sess_time_left;
	}

	function session_keep_alive() {
		$this->load->library('session');
		$this->session->set_userdata(array('last_activity'=>time()));
		if(isset($this->session->userdata["userid"])) echo '1';
		else echo '';
	}

	public function get_sjp(){
		//no_kartu,no mr, tgl registrasi, ppk perujuk, tanggal rujukan, no rujukan, kode diagnosa, kode ruang rawat, kode kelas rawat, catatan
		$data=array('0000172015929','45464598','2013-11-06 00:00:00.000','12010901','2013-11-05 00:00:00.000','12345','i10','010101','047', 'test');
		generate_sjp($data);
	}

	public function newsfeed(){
		$news = $this->main_model->get_news();
		if (!empty($news)) {
			$xml = '<?xml version="1.0" encoding="utf-8" ?>';
			$xml .= '<newslist title="latest news">';
			$category = array('red','green','blue','yellow');
			foreach ($news as $row) {
				$rand_keys = array_rand($category, 2);
				if (!empty($row->tbrs_link)) {
					$link = $row->tbrs_link;
				}else{
					$link = 'javascript:void(0)';
				}
				if (!empty($row->tbrs_userupdate)) {
					$user = $this->main_model->get_user($row->tbrs_userupdate);
					$user = ucwords(strtolower($user->mu_username));
				}else{
					$user = 'admin';
				}
				$xml .= '<news category="'.$category[$rand_keys[0]].'" url="'.$link.'" date="'.$row->tanggalupdate.'">';
				$xml .= '<headline>'.$row->tbrs_judul_berita.'</headline>';
				$xml .= '<detail>'.$row->tbrs_ringkasan.'</detail>';
				$xml .= '<by>'.$user.'</by>';
				$xml .= '</news>';
			}
			$xml .= '</newslist>';
			print_r($xml);
		}
	}

	public function phpinfo()
	{
		echo phpinfo();
	}

	public function jam()
	{
		// echo date('d-m-y h:i:s',1385765113)."\n";
		echo date("y-m-d h:i:s a t")."<br>";
		echo time()."<br>";
		echo date("y-m-d h:i:s a t",time())."<br>";
	}

	public function rebatch_berkas_mr(){
		// $sql = "select
		//             tkp.tkpas_id,
		//             tkp.tkpas_nomr,
		//             tkp.tkpas_noreg,
		//             tkp.mst_unit_instalasi_mins_kode,
		//             tkp.tkpas_userinsert,
		//             to_char(tkp.tkpas_tgl_reg,'dd-mm-yyyy hh24:mi:ss') as tglreg
		//         from trans_kunj_pasien tkp
		//         where
		//         to_char(tkp.tkpas_tgl_reg,'yyyymmdd hh24:mi') >= '20140227 00:00'
		//         and to_char(tkp.tkpas_tgl_reg,'yyyymmdd hh24:mi') <= '20140227 07:23'
		//         and tkp.ref_jenis_pelayanan_rjply_kode = '01' --irj
		//         order by tkp.tkpas_tgl_reg desc";
		$sql = "select
		tkp.tkpas_id,
		tkp.tkpas_nomr,
		tkp.tkpas_noreg,
		tkp.mst_unit_instalasi_mins_kode,
		tkp.tkpas_userinsert,
		to_char(tkp.tkpas_tgl_reg,'dd-mm-yyyy hh24:mi:ss') as tglreg
		from trans_kunj_pasien tkp
		where
		tkp.tkpas_nomr in (
			'01673041',
			'01615777',
			'00256480',
			'00867835',
			'00531545')
		and to_char(tkp.tkpas_tgl_reg,'yyyymmdd hh24:mi') >= '20140227 00:00'
		and tkp.mst_unit_instalasi_mins_kode = '011201'
		and tkp.ref_jenis_pelayanan_rjply_kode = '01' --irj
		order by tkp.tkpas_tgl_reg desc";
		$kunj = $this->db->query($sql)->result();
		foreach ($kunj as $k) {
			$sql2 = "var my_var varchar2 <br>
			call simrslive.f_rebatch_berkas_mr (".$k->tkpas_id.", '".$k->tkpas_nomr."', '".$k->tkpas_noreg."', '".$k->mst_unit_instalasi_mins_kode."', ".$k->tkpas_userinsert.",'".$k->tglreg."') into :my_var;";
			echo $sql2;
			echo "<br><br>";
		}
	}

	public function document($folder_name=''){
		$data = array(
			'msg' => '',
			'files' => array()
		);
		$basedir = base_url('assets/files');
		if ($folder_name) {
			$basedir = rtrim($basedir,'/').'/'.trim($folder_name).'/';
		}
		$files = json_decode(file_get_contents($basedir.'config_files.js'));
		if ($files) {
			foreach ($files as &$file) {
				$file->link = $basedir.$file->filename.'.'.$file->filetype;
			}
			$data['files'] = $files;
		} else {
			$data['msg'] = 'format file config tidak valid, cek validitas json format di http://jsonlint.com/';
		}

		$menu['active'] = 1;
		$menu['hide_ads'] = 1;
		$this->load->view('header',$menu);
		$this->load->view('main/view_document',$data);
		$this->load->view('footer');
	}

	public function verifikasi(){
		$time_limit_reg = "35";
		$time_limit_ver = "30";
		$mpg_kode = $_GET['user_id'];
		$s = $_GET['s'];
		$fun_proses_verifikasi = site_url('main/proses_verifikasi_finger');
		$fun_getac = site_url('main/getac');

		$data_finger = $this->setting_finger_model->get_finger($mpg_kode);
		foreach ($data_finger as $key => $value) {
		 echo $mpg_kode.";".$value['mfp_template'].";security_key;".$time_limit_ver.";".$fun_proses_verifikasi.";".$fun_getac.";".$s;
	 }
 }

	public function proses_verifikasi_finger(){

		if (isset($_POST['ver_pas']) && !empty($_POST['ver_pas'])) {

			$data       = explode(";",$_POST['ver_pas']); 
			$mpg_kode   = $data[0];
			$v_stamp     = $data[1];
			$time       = $data[2];
			$sn         = $data[3];
			$s = $data[4];
			$finger_data = $this->setting_finger_model->get_finger($mpg_kode);
			$device     = $this->setting_mesin_finger_model->get_device_finger_by_sn($sn);

			$salt = md5($sn.$finger_data[0]['mfp_template'].$device[0]['verif_code'].$time.$mpg_kode.$device[0]['v_key']);

			if (strtoupper($v_stamp) == strtoupper($salt)) {
				$user_data = $this->setting_finger_model->get_user_id_by_mpg_kode($mpg_kode);
				$array = array(
					'userid' =>  $user_data[0]->mu_userid
						// 'userid' => 756
				);

				$this->session->set_userdata($array);
				echo site_url('main/verifikasi_login_finger?s='.$s);
			} else {
				echo site_url('main/verifikasi_login_finger_failed');
			}
		}
	}

	public function getac(){
		if (isset($_GET['vc']) && !empty($_GET['vc'])) {
			$data_devices = $this->setting_mesin_finger_model->get_device_finger_by_vc($_GET['vc']);
			if($data_devices){
				echo $data_devices[0]['active_code'].$data_devices[0]['sn'];
			}
		}
	}

	public function verifikasi_login_finger(){ 
		if($_GET['s']){
			$data['verif'] = false;
			$data['msg'] = "verifikasi gagal. anda tidak dapat melanjutkan proses login. silakan tutup jendela ini dan ulangi proses login di jendela sebelumnya.";
			$s=$_GET['s'];
			if($s == $this->session->userdata('security_finger')){
				$array = array(
					'userid' => $this->session->userdata('tmp_userid'),
					'login_finger' => true
				);
				$this->session->set_userdata($array);
				$data['verif'] = true;
					// $data['finger_login_callback'] = $this->session->userdata('finger_login_callback');
				$data['msg'] = "verifikasi berhasil... <br>terima kasih dan selamat bekerja.<br><br><small><p>sesaat lagi halaman ini akan refresh otomatis<p></small>";
			}
		}
		$menu['hide_ads'] = 1;
		$this->load->view('header',$menu);
		$this->load->view('verifikasi_login_finger',$data);
		$this->load->view('footer');
	}

	public function check_finger_login(){
		if($this->session->userdata('login_finger')){
			$url = $this->security->xss_clean($this->input->post('url'));
			echo json_encode(array('status' => 1,'url' => site_url($url)));
		}
	}
	public function register(){
		if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
			$time_limit_reg = "20";
			$mpg_kode = $_GET['user_id'];
			$data = "".$mpg_kode.";security_key;".$time_limit_reg.";".site_url('main/process_register').";".site_url('main/getac')."";
			echo $data ;
		}
	}

	function check_user_aktif($data=array(),$exclude_ip_addrress =  null){
		$user_aktif = $this->main_model->get_others_session($data,$exclude_ip_addrress);
		if(!empty($user_aktif)){
			return $user_aktif;
		}
	}

	function delete_others($data=array(),$exclude_ip_addrress = null){
		$response = $this->main_model->delete_others_session($data,$exclude_ip_addrress);
		
		/*send push notification for other sessions*/
		$data_notif = array(
			"method" => "single_active_login",
			"username"=>$data[2],
			"judul" => "login di perangkat lain",
			"isi" => "<i class='fa fa-2x fa-frown-o'></i><br><br>anda ter-logout dari perangkat ini karena user anda telah login di perangkat lain pada ".date("d-m-y h:i:s").".<br>(ip:".$exclude_ip_addrress.")",
			"ip_login"=>$exclude_ip_addrress,
		);
		$ch = curl_init();
		$url = websocket_server_api."/send_push?";
		if(!empty($data_notif)){
			$url .= http_build_query($data_notif);
		}
		curl_setopt($ch, curlopt_url, $url);
		curl_setopt($ch, curlopt_returntransfer, true);
		$server_output = curl_exec($ch);
		curl_close ($ch);
		return $server_output;
		
	}
	public function register_finger_only(){
		if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
			$time_limit_reg = "20";
			$mpg_kode =$_GET['user_id'];
			$general_salt = "simetris";
			$data = "".$general_salt.";security_key;".$time_limit_reg.";".site_url('main/process_register_finger_only/'.$mpg_kode).";".site_url('main/getac').";$mpg_kode";
			echo $data ;
		}
	}

	public function check_process(){
		$result = array(
			'status' => false,
			'msg' => ''
		);   
		$user_name = $this->security->xss_clean($_POST['params']);
		$result['data'] = $this->session->userdata();
		if ($user_name == $this->session->userdata('username')) {       
			$result['status'] = true;
			$result['msg'] = '';              
		}
		header('content-type: application/json');
		echo json_encode($result);
	}
	public function fingergenerator(){
		$result = array(
			'status' => false,
			'msg' => ''
		);
		$user_name = $this->security->xss_clean($_POST['user_name']);
		$pegawai = $this->main_model->get_user_by_username($user_name);
		if(!empty($pegawai)){
			if($pegawai->mst_peg_mpg_kode){
				$peg = $this->setting_finger_model->get_user_finger($pegawai->mst_peg_mpg_kode);
				$result['dt'] = $pegawai;
				$result['data'] = $peg;
				if(!empty($peg)){
					if($peg[0]->is_finger == '1'){
						$result['status'] = true;                    
						$result['finger'] ="finspot:fingerspot_ver;".base64_encode(site_url("/main/verification_finger_login?user_id=".$pegawai->mst_peg_mpg_kode."&user_name=".$user_name."&s=verif_action"));
					}
				}
			
			}
		}
		header('content-type: application/json');
		echo json_encode($result);
	}
	public function proccess(){ 
		if($_GET['sc']){
			$param['verif'] = false;
		
			$s=$_GET['sc'];
			$decode = base64_decode($s);
			$this->load->library('encrypt');
			$decrypted_data = $this->encryption->decode($decode);
			date_default_timezone_set("asia/jakarta");
			$hidden_data = explode ("-", $decrypted_data); 
			$compare_date = explode("-",date("y-m-d-h-i"));
			$param['msg'] = "verifikasi gagal ".$hidden_data[0].". anda tidak dapat (".$s.") melanjutkan (".date("y-m-d-h-i").")proses".$hidden_data[1]." login. silakan  (".$key.") tutup jendela ini dan ulangi proses login di jendela sebelumnya.";
			// $data['msg'] = ;
			if( ($hidden_data[1]==$compare_date[0]) && ($hidden_data[2]==$compare_date[1]) && ($hidden_data[3]==$compare_date[2]) && ($hidden_data[4]==$compare_date[3]) && ($hidden_data[5]==$compare_date[4])){

				$pegawai = $this->main_model->get_user_by_username($hidden_data[6]);
				$string = $this->main_model->login($pegawai->mu_username, $pegawai->mu_password);
				// index 0: true/false | index 1: userid | index 2: username | index 3: usergroup
				$data = explode(',', $string);

				if (!empty($data[7]) && $data[8] == '0') {
					$param['msg'] = 'login belum berhasil. status pegawai sudah tidak aktif';
					$param['verif'] = false;
				} else if ($data[0] == 'true') {
					
					$app_default = $this->master_model->get_group($data[3]);
					$user_data = $this->master_model->get_user($data[1]);
					/*cek finger */
					$data_finger = $this->setting_finger_model->get_finger($user_data->mst_peg_mpg_kode, true);
					$has_finger = false;
					$link_finger = "";
					$link_verif = "";
					$security_finger ='';
					// $finger_login_callback ='';
					if(!empty($data_finger) && count($data_finger)>0){
						$security_finger=md5(rand()) ; /* use for verification finger print*/
						$has_finger = true;
						$link_finger = "finspot:fingerspot_ver;".base64_encode(site_url("/main/verifikasi?user_id=".$user_data->mst_peg_mpg_kode."&s=".$security_finger));
						// if($data_finger[0]['is_dokter']=== '1'){
							$link_verif =  "finspot:fingerspot_ver;".base64_encode(site_url("/main/verifikasi_aksi?user_id=".$user_data->mst_peg_mpg_kode."&s=verif_action"));
						// }

							// $finger_login_callback = site_url($url);
						$tmp_userid = $data[1];
						// $data[1] ='';
					}
					/*end cek finger */

					/* block ambil data semua group dari user login*/
					$group_unit_all_data = $this->master_model->get_all_group_id_by_user_id($data[1]);
					$string_unit_all = "";
					foreach ($group_unit_all_data as $key => $value) {
						$string_unit_all.=$value['mst_instalasi_mins_kode']."#";
					}
					$group_unit_all = substr($string_unit_all, 0, -1);
					/* end block */


					$unit_default = !empty($app_default[0]->mst_instalasi_mins_kode_def) ? $app_default[0]->mst_instalasi_mins_kode_def : '';
					$level_default = strlen($unit_default);
					switch ($level_default) {
						case '2':
						$level_default = 1;
						break;

						case '4':
						$level_default = 2;
						break;

						case '6':
						$level_default = 3;
						break;
						default:
						$level_default = '';
						break;
					}

					if ($data[3] == 116) {
						$isadmin = 1;
					}else{
						$isadmin = 0;
					}

						//get privileges
						// $list_group = $this->master_model->get_user($data[1]); 
					if (!empty($user_data->group_list)) {
						foreach ($user_data->group_list as $key => $value) {
							$usergrouplist[] = $value['id'];
						}
					}

					$privileges = '';
					foreach ($user_data->group_list as $lgkey => $lgval) {
						$privileges .= $this->master_model->get_group_priveleges($lgval['id']);
					}

						//set session
					$userdata = array(
						'userid' => $data[1],
						'username' => $data[2],
						'usergroupid' => $data[3],
						'usergrouplist' => $usergrouplist,
						'fullname' => !empty($data[4]) ? str_replace('#', ',', $data[4]) : '',
						'isresiden' => !empty($data[5]) ? $data[5] : '',
						'usernik' => !empty($data[6]) ? $data[6] : '',
						'fullname_pegawai' => !empty($data[7]) ? $data[7] : '',
						'islock' => 'false',
						'defaultappid' => $app_default[0]->mst_application_ma_id,
						'group_unit' => $app_default[0]->mst_instalasi_mins_kode,
						'group_all_unit' => $group_unit_all?$group_unit_all:'',
						'privileges' => $privileges,
						'isadmin' => $isadmin,
						'unit_default' => $unit_default,
						'level_default' => $level_default,
						'unit_satker_group' => $app_default[0]->mst_unit_msu_kode,
						'unit_satker_user' => $user_data->mst_unit_user,
						'from_anjungan' => $from_anjungan,
						'is_smf' => $user_data->is_smf,
						'kode_smf' => $user_data->kode_smf,
						'has_finger' => $has_finger,
						'login_finger' => false,
						'link_finger' => $link_finger,
						'link_verif' =>$link_verif,
						'tmp_userid' => $tmp_userid,
						'security_finger' => $security_finger,
						'status_pegawai' => !isset($data[8]) ? $data[8] : '',
						// 'finger_login_callback' => $finger_login_callback
					);
					$this->load->library('session');
					$this->session->set_userdata($userdata);
					
					//update ip dan last_activity
					// $this->main_model->update_last_login($data[1]);
					// redirect(site_url());
					$param['msg'] = "".$this->session->userdata('fullname')."  verifikasi berhasil... <br>terima kasih dan selamat bekerja.<br><br><small><p>sesaat lagi halaman ini akan refresh otomatis<p></small>";
					$user_id = $this->session->userdata('userid');
					if (!empty($user_id)) {
						$param['verif'] = true;
					} 
				}
			}       
		}
		$menu['hide_ads'] = 1;
		$this->load->view('header',$menu);
		$this->load->view('verifikasi_login_finger',$param);
		$this->load->view('footer');
	
	}
	public function verification_finger_login(){
		$time_limit_reg = "35";
		$time_limit_ver = "10";
		$mpg_kode = $_GET['user_id'];
		$user_name = $_GET['user_name'];
		$s = $_GET['s'];    
		$data_finger = $this->setting_finger_model->get_finger($mpg_kode);
		foreach ($data_finger as $key => $value) {
		echo $mpg_kode.";".$value['mfp_template'].";security_key;".$time_limit_ver.";".site_url('main/process_verification_finger_login').";".site_url('main/getac').";".$user_name."";
	}
	}
	public function process_verification_finger_login(){

		if (isset($_POST['ver_pas']) && !empty($_POST['ver_pas'])) {

			$data       = explode(";",$_POST['ver_pas']); 
			$mpg_kode   = $data[0];
			$v_stamp     = $data[1];
			$time       = $data[2];
			$sn         = $data[3];
			$user_name  = $data[4];
			$finger_data = $this->setting_finger_model->get_finger($mpg_kode);
			$device     = $this->setting_mesin_finger_model->get_device_finger_by_sn($sn);

			$salt = md5($sn.$finger_data[0]['mfp_template'].$device[0]['verif_code'].$time.$mpg_kode.$device[0]['v_key']);
			if (strtoupper($v_stamp) == strtoupper($salt)) {
				$this->load->library('encrypt');
				date_default_timezone_set("asia/jakarta");
				$string = ''.$mpg_kode.'-'.date("y-m-d-h-i").'-'.$user_name.'';
				$encrypted_data = $this->encryption->encode($string);
				$encode = base64_encode($encrypted_data);
				echo site_url('main/proccess?sc='.$encode.'');
			}
		}
	}
	public function process_register(){
		if (isset($_POST['reg_temp']) && !empty($_POST['reg_temp'])) {            
			//$data = "".$mpg_kode.";security_key;".$time_limit_reg.";".site_url('main/process_register').";".site_url('main/getac')."";
			$data       = explode(";",$_POST['reg_temp']);
			$v_stamp     = $data[0];
			$sn         = $data[1];
			$mpg_kode   = $data[2];
			$reg_temp    = $data[3];
			$device =  $this->setting_mesin_finger_model->get_device_finger_by_sn($sn);
			if ($device){
				$salt = md5($device[0]['active_code'].$device[0]['v_key'].$reg_temp.$sn.$mpg_kode);
				if (strtoupper($v_stamp) == strtoupper($salt)) {
					$data_finger = $this->setting_finger_model->check_countfinger($mpg_kode);
					$f_count = $data_finger[0]->f_count;                    
					if ($f_count == 0 || $f_count == null || $f_count == 1) {
						$peg = $this->setting_finger_model->get_user_finger($mpg_kode);
						if ($peg){
							$params = array(
								'handkey' => $peg[0]->mpg_handkey,
								'mpg_kode' => $mpg_kode,
								'template' =>  $reg_temp,
								'user_id' =>  1,
								'is_aktif' => 1
							);
							if ($f_count == 1){ $params['mfp_kode'] = $peg[0]->mfp_kode ;}
							$insert = $this->setting_finger_model->db_simpan($params);
							if ($insert['status']) {       
								$res['result'] = true;  
								echo json_encode($res);
							} else {
								$res['server'] = "error insert registration data!";
								echo json_encode($res);
							}
						}else{
						$res['result'] = false;
						$res['server'] = "error get data pegawai";
						echo json_encode($res);
					}
				} else {
					$res['result'] = false;
					$res['server'] = "template already exist.";
					echo json_encode($res);
				}                    
						// echo "empty";                    
			} else {                    
				$msg = "parameter invalid..";
						// echo site_url("/main/messages?msg=".$msg."");
				echo json_encode($msg);
			}
		}else{
			$msg = "device not found..";
					// echo  site_url("main/messages?msg=".$msg."");
			echo json_encode($msg);
		}       
	}

	}


	public function process_register_finger_only(){
		if (isset($_POST['reg_temp']) && !empty($_POST['reg_temp'])) {            

			//$data = "".$mpg_kode.";security_key;".$time_limit_reg.";".site_url('main/process_register').";".site_url('main/getac')."";
			//$data = "".$general_salt.";security_key;".$time_limit_reg.";".site_url('main/process_register').";".site_url('main/getac').";$mpg_kode";
			$data       = explode(";",$_POST['reg_temp']);
			$v_stamp     = $data[0];
			$sn         = $data[1];
			$general_salt   = $data[2];
			$mpg_kode   = $data[7];
			$reg_temp    = $data[3];
			$device =  $this->setting_mesin_finger_model->get_device_finger_by_sn($sn);
		
			if ($device){
				$salt = md5($device[0]['active_code'].$device[0]['v_key'].$reg_temp.$sn.$general_salt);

				//if (strtoupper($v_stamp) == strtoupper($salt)) {
				//$mfip_kode = $this->ora_get_guid();

				$object = array(
					"mfip_kode" => time(),
					"mst_pegawai_mpg_kode" => $mpg_kode,
					"mfip_handkey" => "3268",
					"mfip_template" => $reg_temp,
					"mfip_isaktif" => "1",
					"mfip_userinsert" => "775",
					"mfip_userupdate" => "",
					"mfip_is_verif" => "1",
					"data_identity" => $v_stamp
				);
				$this->db->insert('mst_finger_identitas_pegawai', $object);
				// echo "<pre>"; print_r($_POST['reg_temp']); echo "</pre>"; die;
				//echo "<pre>"; print_r($object); echo "</pre>"; die;
				echo "empty";                    
			//  } else {                    
			//     $msg = "parameter invalid..";
			//     /*echo site_url("/main/messages?msg=".$msg."");*/
			//     echo json_encode($msg);
			// }
		}else{
			$msg = "device not found..";
					// echo  site_url("main/messages?msg=".$msg."");
			echo json_encode($msg);
		}       
	}

	}
	public function verifikasi_aksi(){
		$time_limit_reg = "35";
		$time_limit_ver = "10";
		$mpg_kode = $_GET['user_id'];
		$s = $_GET['s'];    
		$data_finger = $this->setting_finger_model->get_finger($mpg_kode);
		foreach ($data_finger as $key => $value) {
		echo $mpg_kode.";".$value['mfp_template'].";security_key;".$time_limit_ver.";".site_url('main/proses_verifikasi_aksi').";".site_url('main/getac').";".$s."";
	}
	}
	public function proses_verifikasi_aksi(){

		if (isset($_POST['ver_pas']) && !empty($_POST['ver_pas'])) {

			$data       = explode(";",$_POST['ver_pas']); 
			$mpg_kode   = $data[0];
			$v_stamp     = $data[1];
			$time       = $data[2];
			$sn         = $data[3];
			$s          = $data[4];
			$finger_data = $this->setting_finger_model->get_finger($mpg_kode);
			$device     = $this->setting_mesin_finger_model->get_device_finger_by_sn($sn);

			$salt = md5($sn.$finger_data[0]['mfp_template'].$device[0]['verif_code'].$time.$mpg_kode.$device[0]['v_key']);
			if (strtoupper($v_stamp) == strtoupper($salt)) {
				$this->setting_finger_model->db_simpan(array('is_verification'=>1,'is_verif'=>1,'mpg_kode'=>$mpg_kode));
			}
		}
	}
	// fingerprint pasien
	public function register_fin_pasien(){
		if (isset($_GET['norm']) && !empty($_GET['norm'])) {
			$time_limit_reg = "60";
			$norm = $_GET['norm'];
			$data = "".$norm.";security_key;".$time_limit_reg.";".site_url('main/process_register_pasien').";".site_url('main/getac')."";
			echo $data ;
		}
	}

	public function process_register_pasien(){
		$this->load->model("registrasi/reg_finger_model");
		if (isset($_POST['reg_temp']) && !empty($_POST['reg_temp'])) {            
			$data       = explode(";",$_POST['reg_temp']);
			$v_stamp     = $data[0];
			$sn         = $data[1];
			$norm       = $data[2];
			$reg_temp    = $data[3];
			$device     =  $this->setting_mesin_finger_model->get_device_finger_by_sn($sn);
			if ($device){
				$salt = md5($device[0]['active_code'].$device[0]['v_key'].$reg_temp.$sn.$norm);
				if (strtoupper($v_stamp) == strtoupper($salt)) {
					$data_finger = $this->reg_finger_model->check_countfinger($norm);
					$f_count = $data_finger[0]->f_count;                    
					if ($f_count == 0 || $f_count == null || $f_count == 1) {                
						$params = array(
							'norm' => $norm,
							'template' =>  $reg_temp
						);
						$insert = $this->reg_finger_model->db_simpan($params);
						if ($insert['status']) {       
							$res['result'] = true;  
							echo json_encode($res);
						} else {
							$res['server'] = "error insert registration data!";
							echo json_encode($res);
						}                    
					} else {
						$res['result'] = false;
						$res['server'] = "template already exist.";
						echo json_encode($res);
					}                    
						// echo "empty";                    
				} else {                    
					$msg = "parameter invalid..";
						// echo site_url("/main/messages?msg=".$msg."");
					echo json_encode($msg);
				}
			}else{
				$msg = "device not found..";
					// echo  site_url("main/messages?msg=".$msg."");
				echo json_encode($msg);
			}       
		}

	}
		// fingerprint keluarga pasien
	public function register_fin_keluarga_pasien(){
		if (isset($_GET['mkpasid']) && !empty($_GET['mkpasid'])) {
			$time_limit_reg = "60";
			$mkpasid = $_GET['mkpasid'];
			$data = "".$mkpasid.";security_key;".$time_limit_reg.";".site_url('main/process_register_keluarga_pasien').";".site_url('main/getac')."";
			echo $data ;
		}
	}

	public function process_register_keluarga_pasien(){
		$this->load->model("registrasi/reg_finger_model");
		if (isset($_POST['reg_temp']) && !empty($_POST['reg_temp'])) {            
			$data       = explode(";",$_POST['reg_temp']);
			$v_stamp     = $data[0];
			$sn         = $data[1];
			$mkpasid     = $data[2];
			$reg_temp    = $data[3];
			$device     =  $this->setting_mesin_finger_model->get_device_finger_by_sn($sn);
			if ($device){
				$salt = md5($device[0]['active_code'].$device[0]['v_key'].$reg_temp.$sn.$mkpasid);
				if (strtoupper($v_stamp) == strtoupper($salt)) {
					$data_finger = $this->reg_finger_model->check_countfinger_keluarga($mkpasid);
					$f_count = $data_finger[0]->f_count;                    
					if ($f_count == 0 || $f_count == null || $f_count == 1) {                
						$params = array(
							'mkpasid' => $mkpasid,
							'template' =>  $reg_temp
						);
						$insert = $this->reg_finger_model->db_simpan_keluarga($params);
						if ($insert['status']) {       
							$res['result'] = true;  
							echo json_encode($res);
						} else {
							$res['server'] = "error insert registration data!";
							echo json_encode($res);
						}                    
					} else {
						$res['result'] = false;
						$res['server'] = "template already exist.";
						echo json_encode($res);
					}                    
						// echo "empty";                    
				} else {                    
					$msg = "parameter invalid..";
						// echo site_url("/main/messages?msg=".$msg."");
					echo json_encode($msg);
				}
			}else{
				$msg = "device not found..";
					// echo  site_url("main/messages?msg=".$msg."");
				echo json_encode($msg);
			}       
		}

	}

	public function verifikasi_finger_general_consent(){
		$time_limit_ver = "10";
		$params = $_GET;
		$s = $_GET['s'];
		$data_finger = $this->setting_finger_model->get_finger_general_consent($params);

		$string = $data_finger['kode_user'].";".$data_finger['template'].";security_key;".$time_limit_ver.";".site_url('main/proses_verifikasi_finger_general_consent').";".site_url('main/getac').";".$s."";

		$this->db->set('sldb_time','sysdate',false);
		$this->db->set('sldb_spname','finger tgc');
		$this->db->set('sldb_error',$string);
		$this->db->set('sldb_id','sec_syslogdb.nextval', false);
		$this->db->insert('sys_log_db');

		echo $string;
	}
	
	public function proses_verifikasi_finger_general_consent(){
		$this->db->set('sldb_time','sysdate',false);
		$this->db->set('sldb_spname','finger tgc');
		$this->db->set('sldb_error',json_encode($_POST));
		$this->db->set('sldb_id','sec_syslogdb.nextval', false);
		$this->db->insert('sys_log_db');
		if (isset($_POST['ver_pas']) && !empty($_POST['ver_pas'])) {
			$data       = explode(";",$_POST['ver_pas']); 
			$kode_user  = $data[0];
			$v_stamp     = $data[1];
			$time       = $data[2];
			$sn         = $data[3];
			$s          = $data[4];

			$arr_s      = explode("_", $s);
			$tgc_id     = !empty($arr_s[0]) ? $arr_s[0] : '';
			$tipe       = !empty($arr_s[1]) ? $arr_s[1] : '';

			$params 	= (!empty($tipe) && $tipe == 'pasien') ? array('norm'=>$kode_user) : array('mkpas_kode'=>$kode_user);
			$finger_data = $this->setting_finger_model->get_finger_general_consent($params);
			$device     = $this->setting_mesin_finger_model->get_device_finger_by_sn($sn);

			$salt = md5($sn.$finger_data['template'].$device[0]['verif_code'].$time.$kode_user.$device[0]['v_key']);
			if (strtoupper($v_stamp) == strtoupper($salt)) {
				if (!empty($tgc_id)) {
					$this->setting_finger_model->signing_general_consent(array('tgc_id'=>$tgc_id,'is_pasien'=>(!empty($tipe) && $tipe == 'pasien') ? 1 : 0));

					$url = 'http://10.100.254.80/main/bridging_open/send_pdf_general_consent/'.base64_encode($tgc_id);
					$this->load->library('rest');
					requests::register_autoloader();
					$send_wa_general_consent = requests::get($url, null, null);
				}
			}
		}
	}

	public function get_hari_libur_nasional() {
		$result = array(
			'status' => 1,
			'msg' => '',
			'data' => array(),
		);
		$params = $this->input->post();
		$data = $this->master_model->get_hari_libur_nasional($params);
		if ($data) {
			foreach ($data as $key => $value) {
				$result['data'][] = array(
					'date' => $value->tanggal,
					'note' => array($value->keterangan),
					'libur' => 'oye,'
				);
			}
		}
		header('content-type: application/json');
		echo json_encode($result);
	}

	public function tanggal()
	{
		echo date('y/m/d h:i:s');
	}

    public function login_with_finger()
    {
        $result['status'] = true;                    
        $result['finger'] ="finspot:fingerspot_ver;".base64_encode(site_url("/main/proses_login_with_finger"));
                
    header('content-type: application/json');
    echo json_encode($result);

        // if (isset($_GET['action']) && !empty($_GET['action'])) {
        //     $time_limit_reg = "20";
        //     $data = "percobaan_login;security_key;".$time_limit_reg.";".site_url('main/proses_login_with_finger').";".site_url('main/getac')."";
        //     echo $data ;
        // }
        
    }

     public function proses_login_with_finger(){

        $time_limit_reg = "35";
        $time_limit_ver = "10";
        // $mpg_kode = $_GET['user_id'];
        // $user_name = $_GET['user_name'];
        // $s = $_GET['s'];    
        // $data_finger = $this->setting_finger_model->get_finger($mpg_kode);
        // foreach ($data_finger as $key => $value) {
         echo $time_limit_ver.";".$time_limit_ver.";security_key;".$time_limit_ver.";".site_url('main/process_login_verification').";".site_url('main/getac').";".$time_limit_ver."";
        // }
    }

    public function process_login_verification(){

    //if (isset($_POST['ver_pas']) && !empty($_POST['ver_pas'])) {
        echo site_url('main/proccess?sc=qq');
        //redirect('main/login_form');

        // $data       = explode(";",$_POST['ver_pas']); 
        // $mpg_kode   = $data[0];
        // $v_stamp     = $data[1];
        // $time       = $data[2];
        // $sn         = $data[3];
        // $user_name  = $data[4];
        // $finger_data = $this->setting_finger_model->get_finger($mpg_kode);
        // $device     = $this->setting_mesin_finger_model->get_device_finger_by_sn($sn);

        // $salt = md5($sn.$finger_data[0]['mfp_template'].$device[0]['verif_code'].$time.$mpg_kode.$device[0]['v_key']);
        // if (strtoupper($v_stamp) == strtoupper($salt)) {
        //     $this->load->library('encrypt');
        //     date_default_timezone_set("asia/jakarta");
        //     $string = ''.$mpg_kode.'-'.date("y-m-d-h-i").'-'.$user_name.'';
        //     $encrypted_data = $this->encryption->encode($string);
        //     $encode = base64_encode($encrypted_data);
        //     echo site_url('main/proccess?sc='.$encode.'');
        // }
    //}
	}

	public function get_debug_query()
	{
		$filename = "query".date('Ymd').".log";
		$file_path = FCPATH . "logs/" . $filename;
		$queries = $this->parse_file($file_path);
		$select = '#235fb9';
		$and = $on = $join = $$left = $where = $from = $select;

		foreach($queries as $i=>$query) {
			$bg = ($i % 2 == 0) ? '#d3ecffff' : '#bcc9e7ff';
			$query = str_replace('select', "<span style='color: $select; font-weight: bold;'>SELECT</span>", $query);
			$query = str_replace('from', "<span style='color: $from; font-weight: bold;'>FROM</span>", $query);
			$query = str_replace('where', "<span style='color: $where; font-weight: bold;'>WHERE</span>", $query);
			$query = str_replace('left', "<span style='color: $left; font-weight: bold;'>LEFT</span>", $query);
			$query = str_replace('join', "<span style='color: $join; font-weight: bold;'>JOIN</span>", $query);
			$query = str_replace('inner', "<span style='color: $join; font-weight: bold;'>JOIN</span>", $query);
			$query = str_replace(' on ', "<span style='color: $on; font-weight: bold;'> ON </span>", $query);
			$query = str_replace(' and ', "<span style='color: $on; font-weight: bold;'> AND </span>", $query);
			$query = str_replace('update ', "<span style='color: $on; font-weight: bold;'> UPDATE </span>", $query);

			echo "<pre style='background-color: $bg; padding: 10px; border: 1px solid #ccc;'>" . $query . "</pre>";
		}

	}

	protected function parse_file($file_path)
    {
        if (!file_exists($file_path)) {
            return ['error' => "File tidak ditemukan: $file_path"];
        }

        $content = file_get_contents($file_path);
        return $this->extract_queries($content);
    }

    /**
     * Extract semua PGSQL QUERY[...] dari sebuah string
     */
    protected function extract_queries($text)
    {
        $regex = '/PGSQL_QUERY\[\s*(.*?)\s*\]/s';
		preg_match_all($regex, $text, $matches);

        if ( $matches ) {
            // Bersihkan hasil
            return array_map(function ($q) {
                return trim($q);
            }, $matches[1]);
        }

        return [];
    }

	public function generate_group()
	{
		$params = array(
			'mg_namegroup' => 'Administrator',
			'mg_ketgroup' => 'Administrator Sistem',
			'mg_lastupdate' => date('Y-m-d H:i:s'),
			'mg_userupdate' => '1',
			'mg_is_allow_register' => '1',
			'mg_id'	=> '1',
			);
		if( $this->db->insert('mst_group', $params) ){
			echo "sukses";
		} else {
			echo "gagal";
		}
	}

	public function generate_user()
	{
		 $params = array(
				'mu_userid' => '1',
                'mu_username' => 'sistem',
                'mu_namalengkap' => 'Sistem Administrator',
                'mst_group_mg_id' => '1',
                'mu_isaktif' => '1',
                'mu_islogin' => '0',
                'mu_userupdate' => '1',
                'mst_unit_msu_kode' => '',
                'mu_email' => 'admin@simuptd.net'
            );

			$params['mst_peg_mpg_kode'] = null;
			$params['mst_peg_res_mpres_kode'] = null;
			$params['mu_is_resident'] = '0';

			$params['mu_password'] = $this->encryption->sha1('admin123!');
			$params['mu_new_password'] = password_hash($this->security->xss_clean('admin123!'), PASSWORD_BCRYPT, array('cost' => 13));

			if( $this->db->insert('mst_user', $params) ){

				$usergroup = array(
					'mst_user_mu_id' => '1',
					'mst_grup_mg_id' => '1',
					'mgu_isaktif' => '1',
					'mgu_userupdate' => '1',
					'mgu_lastupdate' => date('Y-m-d H:i:s')
				);

				$this->db->insert('mst_user_grup', $usergroup);

				echo "sukses";
			} else {
				echo "gagal";
			}

	}

}
