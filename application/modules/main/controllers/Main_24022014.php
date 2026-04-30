<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Main extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->helper(array('url', 'application'));
        $this->load->model(array('main_model','administrasi/master_model'));
    }
	public function create_menu() {
		autoCreateModulePrivileges();
	}

    public function login() {

        if (!(empty($_POST['username']))) {
            $username = $this->security->xss_clean($this->input->post('username'));
            $password = $this->security->xss_clean($this->input->post('password'));
            $password = $this->encrypt->sha1($password);
 //           $username = $_POST['username'];
//            $password = $_POST['password'];

            $string = $this->main_model->login($username, $password);

            // index 0: true/false | index 1: userid | index 2: username | index 3: usergroup 
            $data = explode(',', $string);
            if ($data[0] == 'false') {
                $this->session->set_flashdata('error', 'Login Belum Berhasil. Silakan Coba Lagi');
                //redirect('main/login');
                /* Proses login diganti menggunakan ajax*/
                echo 2;
            } else {

                //get privileges
                $privileges = $this->master_model->Get_Group_Priveleges($data[3]);

                $app_default = $this->master_model->Get_Group($data[3]);

                $unit_default = !empty($app_default[0]->MST_INSTALASI_MINS_KODE_DEF) ? $app_default[0]->MST_INSTALASI_MINS_KODE_DEF : '';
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
                //set session
                $userdata = array(
                    'userid' => $data[1],
                    'username' => $data[2],
                    'usergroupid' => $data[3],
                    'fullname' => $data[4],
                    'islock' => 'false',
                    'defaultappid' => $app_default[0]->MST_APPLICATION_MA_ID,
                    'group_unit' => $app_default[0]->MST_INSTALASI_MINS_KODE,
                    'privileges' => $privileges,
                    'isadmin' => $isadmin,
                    'unit_default' => $unit_default,
                    'level_default' => $level_default
                );
                $this->session->set_userdata($userdata);
                
                //redirect('administrasi/mst');
                /* Proses login diganti menggunakan ajax*/
                echo 1;
            }
        }else{
        $menu['hide_ads'] = 1;
        $this->load->view('header',$menu);
        $this->load->view('login');
        $this->load->view('footer');
        }
        //autoCreateModulePrivileges();
    }

    function relogin() {
        $inputs = $this->input->post();
        $res = $this->main_model->relogin($inputs['reuserid'], $inputs['repassword']);
        echo json_encode($res);
    }

    function setlock($lock = false) {
        $is_lock = $this->input->post('is_lock');
        if(!$is_lock) {
            $is_lock = $lock;
        }
        $this->session->set_userdata(array('islock' => $is_lock));
        echo json_encode($is_lock);
    }

    function logout() {
        $this->session->sess_destroy();
        redirect('main/login');
    }

    function setheader() {
        if ($this->session->userdata('jumbotron') == '') {
            $this->session->set_userdata(array('jumbotron' => 'hide'));
        } else {
            $this->session->set_userdata(array('jumbotron' => ''));
        }
    }

    function setApplicationMenu() {
        if (!empty($_POST['id']) && !empty($_POST['status'])) {
            if ($_POST['status'] == 'close') {
                $this->session->set_userdata(array($_POST['id'] => 'hide'));
            } elseif ($_POST['status'] == 'open') {
                $this->session->set_userdata(array($_POST['id'] => 'default'));
            }
        }
    }

    function setNavColor() {
        if (!empty($_POST['id'])) {
            $navcolor = $this->session->userdata('navcolor');
            if ($navcolor != $_POST['id']) {
                $this->session->set_userdata(array('navcolor' => $_POST['id']));
            }
        }
    }

    function cekPrinter() {
        $params = array(
            ':ipaddr' => $_SERVER['REMOTE_ADDR'],
            ':retval' => ''
        );
        $cek = $this->main_model->cekPrinter($params);

        echo $cek;
    }

    function sockOpen() {
        $fp = fsockopen("192.168.100.99", 6969, $errno, $errstr, 30);
//        $data="stuff=test\r\n";
//$data=urlencode($data);
        if (!$fp) {
            echo "ERROR: $errno - $errstr<br />\n";
        } else {
            $out = 'bla bla bla blabla blabla blabla blabla blabla blabla blabla bla';
//            $out = "POST /script.php HTTP/1.0\r\n";
//    $out .= "Host: www.webste.com\r\n";
//    $out .= 'Content-Type: application/x-www-form-urlencoded\r\n';
//    $out .= 'Content-Length: ' . strlen($data) . '\r\n\r\n';
//    $out .= "Connection: Close\r\n\r\n";
    fwrite($fp, $out);
    while (!feof($fp)) {
        echo fgets($fp, 128);
    }
    fclose($fp);
        }
    }

    public function setmodul($appID=''){
        $this->session->set_userdata(array('defaultappid'=>$appID));
        redirect('administrasi/mst');
    }
    
    public function listPrinterByIpUser() {
//        $ip = $_SERVER['REMOTE_ADDR'];
        $ip = '192.168.200.99';
        $this->db->where('SPRINTA_IPUSER', $ip);
        $this->db->join('MST_KODE_CETAK','SET_PRINTER_AUTO.MST_KD_CETAK_MKCTK_KODE=MST_KODE_CETAK.MKCTK_KODE');
        $data = $this->db->get('SET_PRINTER_AUTO');
        
        if($data->num_rows() > 0) {
            echo 'List Printer By IP User: <br/>';
            $i = 1;
            foreach ($data->result() as $row) {
                echo $i++. '. '. $row->MKCTK_NAMA_VAR. '<br/>';
            }
        }
    }

    function getSessionTimeLeft() {
        $ci = & get_instance();
        $SessTimeLeft    = 0;
        $SessExpTime     = $ci->config->config["sess_expiration"];
        $CurrTime        = time();
        $lastActivity = $this->session->userdata['last_activity'];
        $SessTimeLeft = ($SessExpTime - ($CurrTime - $lastActivity))*1000;
        echo $SessTimeLeft;
    }

    function sessionKeepAlive() {
        $this->load->library('session');
        $this->session->set_userdata(array('last_activity'=>time()));
        if(isset($this->session->userdata["userid"])) echo '1';
        else echo '';
    } 
	
	public function getSJP(){
        //NoKartu,No MR, tgl Registrasi, PPK perujuk, tanggal rujukan, no rujukan, kode diagnosa, kode ruang rawat, kode kelas rawat, catatan
        $data=array('0000172015929','45464598','2013-11-06 00:00:00.000','12010901','2013-11-05 00:00:00.000','12345','I10','010101','047', 'Test');
        generateSJP($data);
    }

    public function newsfeed(){
        $news = $this->main_model->getNews();
        if (!empty($news)) {
            $xml = '<?xml version="1.0" encoding="utf-8" ?>';
            $xml .= '<newslist title="Latest News">';
            $category = array('red','green','blue','yellow');
            foreach ($news as $row) {
                $rand_keys = array_rand($category, 2);
                if (!empty($row->TBRS_LINK)) {
                    $link = $row->TBRS_LINK;
                }else{
                    $link = 'javascript:void(0)';
                }
                if (!empty($row->TBRS_USERUPDATE)) {
                    $user = $this->main_model->getUser($row->TBRS_USERUPDATE);
                    $user = ucwords(strtolower($user->MU_USERNAME));
                }else{
                    $user = 'Admin';
                }
                $xml .= '<news category="'.$category[$rand_keys[0]].'" url="'.$link.'" date="'.$row->TANGGALUPDATE.'">';
                $xml .= '<headline>'.$row->TBRS_JUDUL_BERITA.'</headline>';
                $xml .= '<detail>'.$row->TBRS_RINGKASAN.'</detail>';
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
        echo date('d-m-Y h:i:s',1385765113);
    }
}