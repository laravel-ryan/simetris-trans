<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Main extends MY_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('main_model');
    }

    public function index() {
        $menu['top_menu'] = TRUE;
        $this->render('main', '', $menu);
    }

    public function login() {

        if (!(empty($_POST['username']))) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $string = $this->main_model->login($username, $password);
            
            // index 0: true/false | index 1: userid | index 2: username | index 3: usergroup 
            $data = explode(',', $string);
            if ($data[0] == 'false') {
                $this->session->set_flashdata('error', 'Login Belum Berhasil. Silakan Coba Lagi');
                redirect('main/login');
            } else {
				
                $userdata = array(
                    'userid' => $data[1],
                    'username' => $data[2],
                    'usergroupid' => $data[3]
                );
				
                $this->session->set_userdata($userdata);
                
                redirect('main');
            }
        }
        $this->render('login', '', '');
        auto_create_module_privileges();
    }
    
    function logout() {
        // Get session ID before destroying for file cleanup
        $session_id = $this->session->userdata('session_id') ?: session_id();

        // Destroy session (clears data and regenerates ID)
        $this->session->sess_destroy();

        // CRITICAL: Explicitly delete session file for cleanup
        // File session path from config
        $session_path = APPPATH . 'sessions/';
        $session_file = $session_path . 'ci_session_' . $session_id;

        // Delete file if exists
        if (file_exists($session_file)) {
            @unlink($session_file);
        }

        redirect('main/login');
    }
}