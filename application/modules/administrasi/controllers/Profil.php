<?php

class profil extends My_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('administrasi/master_model');
        $this->load->model('administrasi/profil_model');
        $this->load->model('main/main_model');
        $this->load->model('sign/sign_model');
        $this->menu['top_menu'] = TRUE;
        $this->load->library('rest');
    }

    public function index() {
        $data['username'] = $this->session->userdata('username');
        $data['usergroupid'] = $this->session->userdata('usergroupid');
        $data['namalengkap'] = $this->session->userdata('namalengkap');
        $data['email'] = $this->session->userdata('email');

        $dt = $this->profil_model->getUserById($this->session->userdata('userid'));
        while ($row = oci_fetch_array($dt, OCI_RETURN_LOBS)) {
            $filters['MST_PEGAWAI_MPG_KODE'] = $row['MST_PEG_MPG_KODE'];
            $filters['MPDS_JENIS_AKUN'] = 2;
            $res_data_info = $this->sign_model->getAccountDS($filters);
            $data['adaTandaTangan'] = (!empty($res_data_info)) ? 'update_pin' : 'save_pin';
            $data['tanggal_terbit'] = (!empty($res_data_info->MPDS_TGL_TERBIT)) ? $res_data_info->MPDS_TGL_TERBIT : '-';
            $data['tanggal_kardaluasa'] = (!empty($res_data_info->MPDS_TGL_ED)) ? $res_data_info->MPDS_TGL_ED : '-';
            $data['MPDS_KODE'] = (!empty($res_data_info->MPDS_KODE)) ? $res_data_info->MPDS_KODE : '-';
            $data['namalengkap'] = (!empty($row['MU_NAMALENGKAP'])) ? $row['MU_NAMALENGKAP'] : '';
            $data['email'] = (!empty($row['MU_EMAIL'])) ? $row['MU_EMAIL'] : '';
            $data['password'] = '';
            $data['MPDS_ISAKTIF'] = (!empty($res_data_info->MPDS_ISAKTIF)) ? 'AKTIF' : '-';
            $data['kodePegawai'] = $row['MST_PEG_MPG_KODE'];
            $data['isaktif'] = (!empty($row['MU_ISAKTIF'])) ? $row['MU_ISAKTIF'] : '';
        }
        $this->render('administrasi/profil', $data, $this->menu);
    }

    public function updatepwd() {
        $res = array('status' => 0, 'message' => '');
        if (!empty($_POST['passwordbaru']) && !empty($_POST['passwordconfirm'])) {
            if ($_POST['passwordbaru'] == $_POST['passwordconfirm']) {
                // if ($_POST['passwordbaru'] == $_POST['passwordlama']) {
                // 	$res['message'] = 'Password baru tidak boleh sama dengan password lama.';
                // } else {
                //check if old password true
                $string = $this->main_model->login($this->session->userdata('username'), $this->encrypt->sha1($this->security->xss_clean($this->input->post('passwordlama'))));

                // index 0: true/false | index 1: userid | index 2: username | index 3: usergroup 
                $data = explode(',', $string);
                if ($data[0] == 'true') {
                    $data = $this->profil_model->updatePassword($this->session->userdata('userid'), $this->security->xss_clean($this->input->post('passwordbaru')));
                    if ($data == true) {
                        $res['status'] = 1;
                        $res['message'] = 'Password berhasil diperbarui.';
                    } else {
                        $res['message'] = 'Terjadi kesalahan saat proses menyimpan data. Harap menghubungi Administrator.';
                    }
                } else {
                    $res['message'] = 'Password lama yang Anda inputkan tidak sesuai.';
                }
                // }
            } else {
                $res['message'] = 'Konfirmasi password tidak sesuai. Silakan cek kembali data yang Anda inputkan.';
            }
        }
        echo json_encode($res);
    }

    public function save_pin() {
        $kodePegawai = $this->input->post('kodePegawai');
        $passwordPin = $this->input->post('passwordPin');
        $userId = $this->session->userdata('userid');
        $pegawai = $this->sign_model->dataPegawai($kodePegawai);

        $idProfilDs = 0;

        $data = $this->profil_model->checkUserPassword($this->session->userdata('userid'), sha1($this->security->xss_clean($this->input->post('passwordPin'))));
        if (count($data)>0) {
            $result['status'] = 0;
            $result['message'] = 'Passphrase Anda Sama Dengan Password Simetriss.';
        } else {
            if (!empty($pegawai) && !empty($pegawai->MPG_NOKTP)) {
                $newProfil = array(
                    'MST_PEGAWAI_MPG_KODE' => $pegawai->MPG_KODE,
                    'MPDS_NAMA_AKUN' => $pegawai->MPG_NAMA,
                    'MPDS_USERNAME' => $pegawai->MPG_NOKTP,
                    'MPDS_PASSWORD' => sha1($passwordPin),
                    'MPDS_EMAIL_TERDAFTAR' => $pegawai->MPG_EMAIL,
                    'MPDS_FILE_SCAN' => NULL,
                    'MPDS_TGL_TERBIT' => date('Y-m-d'),
                    'MPDS_TGL_ED' => date('Y-m-d', strtotime("+6 months", strtotime(date('Y-m-d')))),
                    'MPDS_ISAKTIF' => '1',
                    'MPDS_USERINSERT' => $userId,
                    'MPDS_USERUPDATE' => $userId,
                    'MPDS_JENIS_AKUN' => '2',
                    'MST_PEG_RESIDENT_MPRES_KODE' => NULL
                    );

                $idProfilDs = $this->sign_model->addAccount($newProfil);

                if ($idProfilDs) {
                    $result = array(
                        'status' => 1,
                        'message' => "Akun berhasil ditambahkan.",
                        'data' => $idProfilDs,
                        );
                } else {
                    $result = array(
                        'status' => 0,
                        'message' => "Proses gagal.",
                        'data' => '',
                        );
                }
            } else {
                $result = array(
                    'status' => 0,
                    'message' => "Sistem ini membutuhkan kelengkapan data nomer KTP Anda.<br>Saat ini data nomer KTP Anda belum terdaftar di sistem kami.<br>Silakan hubungi pihak SDM untuk memperbarui profil kepegawaian.",
                    'data' => '',
                    );
            }
        }
        echo json_encode($result);
    }

    public function update_pin() {
        $MPDS_KODE = $this->input->post('MPDS_KODE');
        $MST_PEGAWAI_MPG_KODE = $this->input->post('kodePegawai');
        $passwordPin = $this->input->post('passwordPin');
        $userId = $this->session->userdata('userid');

        $data = $this->profil_model->checkUserPassword($this->session->userdata('userid'), sha1($this->security->xss_clean($this->input->post('passwordPin'))));
        if (count($data)>0) {
            $result['status'] = 0;
            $result['message'] = 'Passphrase Anda Sama Dengan Password Simetriss.';
        } else {
            $objUpdateDS = array(
                'MPDS_KODE' => $MPDS_KODE,
                'MST_PEGAWAI_MPG_KODE' => $MST_PEGAWAI_MPG_KODE,
                'MPDS_PASSWORD' => sha1($passwordPin),
                'MPDS_USERUPDATE' => $userId
                );

            $idresult = $this->sign_model->updateAccount($objUpdateDS);

            if ($idresult) {
                $result = array(
                    'status' => 1,
                    'message' => "Akun berhasil diperbaharui.",
                    'data' => $idresult,
                    );
            } else {
                $result = array(
                    'status' => 0,
                    'message' => "Proses gagal.",
                    'data' => '',
                    );
            }
        }
        echo json_encode($result);
    }

    public function editpin() {
        if ($this->input->get('t')) {

            $token = explode("|", base64_decode(base64_decode($this->input->get('t'))));
            $params = array(
                'MST_PEGAWAI_MPG_KODE' => trim($token[0]),
                'MPDS_KODE' => trim($token[1])
            );
            $this->data['t'] = $this->input->get('t');
            $this->data['ds_account'] = $this->get_ws(SIMRS_DOMAIN . "/api/Sign_master/get_data_signature", $params);
            $this->data['available_no_contact'] = !empty($this->data['ds_account']['data']['NO_CONTANCT']) ? $this->maskMobileNumber($this->data['ds_account']['data']['NO_CONTANCT']) : '';
            $this->data['is_available_on_telegram'] = $this->checkUserTelegram($params['MST_PEGAWAI_MPG_KODE']);

            if ($this->session->userdata('verifiedEditPin') == 1) {
                $this->render('digital/view_form_editpin', $this->data);
                //$this->session->unset_userdata('verifiedEditPin');
            } else {
                $this->render('digital/view_confirm_editpin', $this->data);
            }
        }
    }

    public function sendcode($value = '') {
        $result = array('success' => 0, 'msg' => '');
        $data_user = $this->profil_model->get_by('MST_USER',"MU_USERID ='".$this->session->userdata('userid')."'", true,array(),0,0);
        $res_data_info = $this->profil_model->get_by('MST_PEGAWAI',"MPG_KODE ='".$data_user->MST_PEG_MPG_KODE."'", true,array(),0,0);
        $params = array(
            'MST_PEGAWAI_MPG_KODE' => !empty($data_user->MST_PEG_MPG_KODE)?$data_user->MST_PEG_MPG_KODE:'',
            'MPG_KODE' => !empty($data_user->MST_PEG_MPG_KODE)?$data_user->MST_PEG_MPG_KODE:'',
            'MPDS_KODE' => '',
            'MPG_HP' => !empty($res_data_info->MPG_HP2)?$res_data_info->MPG_HP2:''
        );

        if (empty($params['MST_PEGAWAI_MPG_KODE'])) {
            $result = array('success' => 0, 'msg' => 'Data pegawai tidak ditemukan. Silakan menghubungi bagian SDM untuk melengkapi data pegawai anda di sistem ini.');
        }else{
            $digits = 4;
            $resultSending = 0;
            $kodeVerifikasi = rand(pow(10, $digits - 1), pow(10, $digits) - 1);
            $params['code'] = $kodeVerifikasi;
            $params['message'] = "Gunakan kode ini untuk melanjutkan proses edit pin tanda tangan digital: $kodeVerifikasi";
            $via = $this->input->post('via');

            switch ($via) {
                case 1:
                $_is_available = $this->checkUserTelegram($params['MST_PEGAWAI_MPG_KODE']);
                if ($_is_available) {
                    $statusKirim = $this->kirimVerifikasiViaTelegram($params);
                    if ($statusKirim['status'] == 1) {
                        $result = array('success' => 1, 'msg' => 'Kode verifikasi telah terkirim ke akun telegram Anda. Silakan gunakan kode tersebut untuk melanjutkan proses.');
                    } else {
                        $result = array('success' => 0, 'msg' => 'Terjadi kesalahan saat pengiriman kode ke akun Telegram Anda. Silakan ulangi atau mencoba metode lain.');
                    }
                } else {
                    $result = array('success' => 0, 'msg' => 'Maaf, Anda terdeteksi tidak memiliki akun telegram pada bot '.AKUN_TELEGRAM_BOT.'. Silakan gunakan metode lain atau pastikan Anda memiliki akun di sana.');
                }

                break;

                case 2:

                if (empty($params['MPG_HP'])) {
                    $result = array('success' => 0, 'msg' => 'No Handphone Pegawai tidak ditemukan. ');
                }else{
                    $this->data['ds_account'] = $this->get_ws(SIMRS_DOMAIN . "/api/Sign_master/get_data_signature", $params);
                    $params['destination'] = !empty($this->data['ds_account']['data']['NO_CONTANCT']) ? $this->data['ds_account']['data']['NO_CONTANCT'] : '';

                    if ($params['destination']) {
                        $statusKirim = $this->kirimVerifikasiViaWhatsapp($params);
                        if ($statusKirim['status'] == 1) {
                            $result = array('success' => 1, 'msg' => 'Kode verifikasi terkirim ke nomer ' . $this->maskMobileNumber($params['destination']) . '. Tunggu beberapa saat dan silakan gunakan kode tersebut untuk melanjutkan proses.');
                        } else {
                            $result = array('success' => 0, 'msg' => 'Terjadi kesalahan saat pengiriman kode ke nomer Anda. Silakan ulangi atau mencoba metode lain.');
                        }
                    } else {
                        $result = array('success' => 0, 'msg' => 'Maaf, Anda terdeteksi tidak memiliki nomer tujuan.');
                    }
                }

                break;
            }

        }

        

        echo json_encode($result);
    }

    function maskMobileNumber($number) {
        $number = str_replace(array("+"), "", $number);
        return substr($number, 0, 4) . '******' . substr($number, -2);
    }

    public function checkUserTelegram($MPG_KODE) {
        $account_type = 'pegawai';
        $url = WS_TELEGRAM."api/info/check_account";
        Requests::register_autoloader();
        $headers = array(
            'Accept' => 'application/json',
            'http_user' => '',
            'http_pass' => ''
        );

        $options = array('nip' => WS_USER, 'handkey' => WS_PASSWORD);
        $post = array(
            'system_sender' => 'simetris.net digital signature',
            'account_type' => $account_type,
            'account_code' => $MPG_KODE
        );

        $request = Requests::post($url, $headers, $post);
        $result = json_decode($request->body, 1);

        if ($result['status']) {
            $available = 1;
        } else {
            $available = 0;
        }

        return $available;
    }

    public function kirimVerifikasiViaTelegram($data = array()) {

        $kodeVerifikasi = $data['code'];
        $pesan = $data['message'];
        $account_code = $data['MST_PEGAWAI_MPG_KODE'];
        $account_type = 'pegawai';
        $statusreply = array();

        $url = WS_TELEGRAM."api/push/otp";
        Requests::register_autoloader();
        $headers = array(
            'Accept' => 'application/json',
            'http_user' => '',
            'http_pass' => ''
        );

        $options = array('nip' => WS_USER, 'handkey' => WS_PASSWORD);
        $post = array(
            'system_sender' => 'simetris.net digital signature',
            'account_type' => $account_type,
            'account_code' => $account_code,
            'text' => $pesan
        );

        $request = Requests::post($url, $headers, $post);
        $result = json_decode($request->body, 1);
        $resultSending = 0;
        if ($request->success == 1 && $result['status'] == 'Success') {
            $model = array('profil/profil_model');
            $this->load->model($model);
            $this->profil_model->saveKodeVerifikasi($data, $kodeVerifikasi, '');
            $resultSending = 1;
        }

        $statusreply['status'] = $resultSending;
        $statusreply['message'] = !empty($result['message']) ? $result['message'] : '';

        return $statusreply;
    }

    public function verifcode(){
        $this->load->library('user_agent');
        $verifikasinumber = $this->input->post('verifikasinumber');
        $referrer = $this->agent->referrer();


        $model = array('profil/profil_model');
        $this->load->model($model);
        $userdata = array();
        $dt = $this->profil_model->getUserById($this->session->userdata('userid'));
        while ($row = oci_fetch_array($dt, OCI_RETURN_LOBS)) {
            $userdata['MPG_KODE'] = $row['MST_PEG_MPG_KODE'];
        }

        $dataVerifikasi = $this->profil_model->veriflogin($userdata,$verifikasinumber);
        
        if($dataVerifikasi==1){
            if(strpos($referrer,'editpin')!==false){
                $response['redirect'] = site_url('/digital/signature/editpin');
                $this->session->set_userdata('verifiedEditPin',1);
            }else{
                $response['redirect'] = site_url('/digital/signature/addpin');
                $this->session->set_userdata('verifiedAddPin',1);
            }
            $response['status'] = 1;
            $response['msg'] = 'Verifikasi berhasil, sesaat lagi Anda akan menuju halaman edit.';
        }else{
            $response['redirect'] = null;
            $response['status'] = 0;
            $response['msg'] = 'Verifikasi Gagal, Silakan ulangi proses!';
        }

        header('Content-Type: application/json');
        echo json_encode( $response );
        exit();
    }

    public function passphrase() {
        if (!empty($_POST['submit'])) {
            $respone_ws = $this->get_ws(SIMRS_DOMAIN . "/api/Sign_master/save_signature", $_POST);
        }
        $this->data['MPG_KODE'] = '2010';
        $this->data['respone_ws'] = $this->get_ws(SIMRS_DOMAIN . "/api/Sign_master/get_data_signature", array('MST_PEGAWAI_MPG_KODE' => $this->data['MPG_KODE']));

        $this->render('digital/view_form_passphrase', $this->data);
    }

    public function get_ws($url = '', $param = array()) {
        try {
            Requests::register_autoloader();
            $headers = array(
                'Accept' => 'application/json',
                'http_user' => WS_USER,
                'http_pass' => WS_PASSWORD
            );
            $options = array('nip' => WS_USER, 'handkey' => WS_PASSWORD);
            $post = $param;
            $request = Requests::post($url, $headers, $post);
            $result = json_decode($request->body, 1);
            return $result;
        } catch (Exception $e) {
            
        }
        return $result;
    }
}

?>